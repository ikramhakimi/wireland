<?php

/**
 * State: Orders (demo)
 * Purpose: Session orders, Operations delivery updates and live follow-up lookups.
 * Data: orders indexed by ID, by_patient and by_product indexes (newest first), totals in RM,
 *       a lazy follow-up session reader and delivery form state for the order detail.
 *       Only the detail page passes $orders_detail_id. Read-only callers never handle delivery POSTs.
 */

if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

require_once __DIR__ . '/dashboard-products-rules.php';

$today      = (new DateTimeImmutable('today', new DateTimeZone('Asia/Kuala_Lumpur')))->format('Y-m-d');
$reset_demo = empty($orders_read_only) && ($_GET['reset'] ?? '') === '1';
[$order_seed, $follow_up_config, $seed_date] = (static fn (bool $reset_demo, string $today): array =>
  require __DIR__ . '/orders-follow-ups-session.php')($reset_demo, $today);

if (!isset($_SESSION['orders'])) {
  $_SESSION['orders'] = [];
  $seed_day = new DateTimeImmutable($seed_date);

  foreach ($order_seed as $order) {
    foreach (['placed', 'packing', 'shipped', 'delivered'] as $key) {
      if ($order[$key] !== '') {
        $order[$key] = $seed_day->modify(sprintf('%+d days', $order[$key]))->format('Y-m-d');
      }
    }
    $_SESSION['orders'][$order['id']] = $order;
  }
}

$follow_ups = static function (): array {
  static $state = null;
  if ($state === null) {
    $follow_up_read_only = true;
    $state = require __DIR__ . '/follow-ups-state.php';
  }

  return $state;
};

$couriers       = array_values(array_unique(array_filter(array_column($order_seed, 'courier'))));
$detail_id      = $orders_detail_id ?? '';
$delivery_token = '';
$delivery_flash = null;

if (empty($orders_read_only) && isset($_SESSION['orders'][$detail_id])) {
  $_SESSION['orders_delivery_token'] ??= bin2hex(random_bytes(32));
  $delivery_token = $_SESSION['orders_delivery_token'];

  if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && isset($_POST['delivery_action'])) {
    $post   = static fn (string $key): string => is_string($_POST[$key] ?? null) ? $_POST[$key] : '';
    $order  = $_SESSION['orders'][$detail_id];
    $action = $post('delivery_action');
    $ship   = $action === 'ship';
    $input  = ['date' => $post('date'), 'courier' => $post('courier'), 'tracking' => $post('tracking')];
    $errors = [];
    $title  = '';

    if (!hash_equals($delivery_token, $post('token'))) {
      $title = 'This form has expired. Try again.';
    } elseif (!in_array($action, ['ship', 'deliver'], true)
      || $order['delivery'] !== ($ship ? 'packing' : 'shipped')) {
      $title = 'Delivery status has changed. Check the timeline for the current status.';
    } else {
      if ($ship && !in_array($input['courier'], $couriers, true)) {
        $errors['courier'] = 'Choose a courier.';
      }
      if ($ship && !preg_match('/^[A-Za-z0-9]{1,40}$/D', $input['tracking'])) {
        $errors['tracking'] = $input['tracking'] === '' ? 'Enter a tracking number.'
          : 'Use up to 40 letters and digits.';
      }

      $date = preg_match('/^\d{4}-\d{2}-\d{2}$/D', $input['date'])
        ? DateTimeImmutable::createFromFormat('!Y-m-d', $input['date']) : false;
      if ($date === false || $date->format('Y-m-d') !== $input['date']) {
        $errors['date'] = 'Enter a valid date.';
      } elseif ($input['date'] > $today) {
        $errors['date'] = 'Choose today or an earlier date.';
      } elseif ($input['date'] < ($ship ? $order['placed'] : $order['shipped'])) {
        $errors['date'] = $ship ? 'Choose the placed date or later.' : 'Choose the shipped date or later.';
      }
    }

    $saved = $title === '' && $errors === [];
    if ($saved && $ship) {
      $order['delivery'] = 'shipped';
      $order['shipped']  = $input['date'];
      $order['courier']  = $input['courier'];
      $order['tracking'] = $input['tracking'];
      $title             = $detail_id . ' marked as shipped.';
    } elseif ($saved) {
      $order['delivery']  = 'delivered';
      $order['delivered'] = $input['date'];
      $fu_state           = $follow_ups();
      $records            = $fu_state['records'];
      $rules              = $fu_state['config']['rules'];
      $new_due_dates      = [];

      foreach ($order['items'] as $item) {
        $record = follow_up_open_for_delivery($records, $order, $item, $fu_state['products'], $rules);
        if ($record !== null) {
          $records[$record['id']] = $record;
          $new_due_dates[] = $record['due'];
        }
      }

      $_SESSION['follow_ups'] = $records;
      $title = $detail_id . ' delivered.';
      if ($new_due_dates !== []) {
        $title .= ' First follow-up due ' . follow_up_label_date(min($new_due_dates)) . '.';
      }
    }

    if ($saved) {
      $_SESSION['orders'][$detail_id] = $order;
    }
    $_SESSION['orders_delivery_flash'][$detail_id] = [
      'title'  => $title === '' ? 'Delivery update could not be saved. Check the fields below.' : $title,
      'tone'   => $saved ? 'positive' : 'negative',
      'role'   => $saved ? 'status' : 'alert',
      'old'    => $errors === [] ? [] : $input,
      'errors' => $errors,
    ];

    header('Location: ' . asset_url('dashboard/order/') . '?id=' . rawurlencode($detail_id), true, 303);
    exit;
  }

  $delivery_flash = $_SESSION['orders_delivery_flash'][$detail_id] ?? null;
  unset($_SESSION['orders_delivery_flash'][$detail_id]);
}

$orders = $_SESSION['orders'];
uasort($orders, static fn (array $a, array $b): int => [$b['placed'], $b['id']] <=> [$a['placed'], $a['id']]);

$by_patient = [];
$by_product = [];
$totals     = [];
foreach ($orders as $id => $order) {
  $by_patient[$order['patient_id']][$id] = $order;
  $totals[$id] = 0;

  foreach ($order['items'] as $item) {
    $by_product[$item['product_id']][$id] = $order;
    $totals[$id] += $item['qty'] * $item['price'];
  }
}

$directory = array_column(
  array_merge(array_values($_SESSION['dashboard_patients'] ?? []), require __DIR__ . '/dashboard-patients-data.php'),
  null,
  'id',
);
$chain = static function (array $order, string $product_id) use ($follow_ups): array {
  $state = $follow_ups();
  foreach ($state['chains'][$order['patient_id']] ?? [] as $record) {
    if ($record['order_id'] !== $order['id'] || $record['product_id'] !== $product_id) {
      continue;
    }

    // IDs for some seeded retries predate their parents. Follow the parent links in contact order.
    $attempts = ($state['history'])($record);
    $children = array_column($attempts, null, 'parent_id');
    $history  = [];
    for ($parent = ''; isset($children[$parent]); $parent = $entry['id']) {
      $entry = $children[$parent];
      $history[] = $entry;
      unset($children[$parent]);
    }

    return $history;
  }

  return [];
};

return [
  'orders'          => $orders,
  'by_patient'      => $by_patient,
  'by_product'      => $by_product,
  'totals'          => $totals,
  'patients'        => $directory + $follow_up_config['patients'],
  'directory'       => $directory,
  'products'        => dashboard_products_live(),
  'today'           => $today,
  'couriers'        => $couriers,
  'delivery_token'  => $delivery_token,
  'delivery_flash'  => $delivery_flash,
  'delivery_badges' => [
    'packing'   => ['label' => 'Packing', 'tone' => 'neutral'],
    'shipped'   => ['label' => 'On the Way', 'tone' => 'info'],
    'delivered' => ['label' => 'Delivered', 'tone' => 'positive'],
  ],
  'label_date'      => static fn (string $date): string => (new DateTimeImmutable($date))->format('j M Y'),
  'label_total'     => static fn (float $amount): string => 'RM ' . number_format($amount, 2),
  'follow_ups'      => $follow_ups,
  'chain'           => $chain,
];
