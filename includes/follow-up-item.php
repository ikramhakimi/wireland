<?php

/**
 * Follow-up queue view data shared by the row, card and drawer.
 * Returns a record formatter using the loaded $follow_ups state.
 */
$config   = $follow_ups['config'];
$products = $follow_ups['products'];
$today    = $follow_ups['today'];
// Clients with a dashboard client page (the Workflow List demo clients are not in the directory).
$directory_ids = array_column(
  array_merge(array_values($_SESSION['dashboard_clients'] ?? []), require __DIR__ . '/dashboard-clients-data.php'),
  'id',
);

// Row view data, so the row and drawer components only format.
return static function (array $record) use ($follow_ups, $config, $products, $today, $directory_ids): array {
  static $order_state = null;

  $client    = $config['clients'][$record['client_id']];
  $product    = $products[$record['product_id']];
  $first_name = explode(' ', $client['name'])[0];
  $days_late  = follow_up_days_between($record['due'], $today);
  $parent     = $follow_ups['records'][$record['parent_id']] ?? null;
  $outcome    = $config['outcomes'][$record['outcome']] ?? [];
  $is_request = $record['request'] === 'refill';
  $is_rx      = ($product['requirement'] ?? '') === 'Prescription Required';
  $approved   = $is_request && $record['outcome'] === 'ok';
  $prescription = null;
  $source_rx    = null;
  $refill_order = ($follow_ups['refill_order_status'])($record, $product);
  $refill_order += [
    'href'   => $refill_order['id'] !== ''
      ? asset_url('dashboard/order/') . '?id=' . rawurlencode($refill_order['id']) : '',
    'action' => $follow_ups['queue_url'],
    'token'  => $follow_ups['token'],
  ];

  if ($is_rx) {
    $order_state  ??= (static fn (bool $orders_read_only): array => require __DIR__ . '/orders-state.php')(true);
    $order_items   = $order_state['orders'][$record['order_id']]['items'] ?? [];
    $rx_id         = array_column($order_items, 'prescription_id', 'product_id')[$record['product_id']] ?? '';
    $prescription = ($follow_ups['prescription_of'])($record['client_id'], $record['product_id']);
    if ($rx_id !== '') {
      $source_rx = ($prescription['prescription']['id'] ?? '') === $rx_id ? $prescription
        : ($follow_ups['prescription_of'])($record['client_id'], $record['product_id'], $rx_id);
    }
  }

  return [
    'record'          => $record,
    'client'         => $client,
    'client_href'    => in_array($record['client_id'], $directory_ids, true)
      ? client_url($record['client_id']) : '',
    'product'         => $product,
    'order_href'      => asset_url('dashboard/order/') . '?id=' . rawurlencode($record['order_id']),
    'is_prescription' => $is_rx,
    // Prescription refill request: Needs Approval while open, Refill Approved once approved.
    'is_request'      => $is_request,
    'approval'        => $is_request && $record['outcome'] === '' ? $config['approval']['pending'] : [],
    'prescription'    => $prescription,
    'source_rx'       => $source_rx,
    'team'            => $config['teams'][$record['team']],
    'outcome'         => $outcome === [] ? [] : ($approved ? $config['approval']['approved'] : [
      'label' => $record['team'] === 'doctor' ? ($outcome['doctor_label'] ?? $outcome['label']) : $outcome['label'],
      'tone'  => $outcome['tone'],
    ]),
    'refill'          => $config['refills'][$record['refill']] ?? '',
    'max_attempts'    => $config['rules']['max_attempts'],
    'delivered_label' => follow_up_label_date($record['delivered']),
    'due_label'       => follow_up_label_date($record['due']),
    'due_hint'        => $days_late > 0 ? $days_late . ($days_late === 1 ? ' day' : ' days') . ' overdue'
      : ($days_late < 0 ? 'In ' . -$days_late . (-$days_late === 1 ? ' day' : ' days') : ''),
    'due_color'       => $days_late > 0 ? 'color-negative' : ($days_late === 0 ? 'color-primary' : 'color-strong'),
    // Case age for the card: overdue in the short form used by assessments (6d), otherwise the hint.
    'due_age'         => $days_late > 0 ? $days_late . 'd' : ($days_late < 0 ? 'In ' . -$days_late . 'd' : 'Today'),
    'due_age_sr'      => $days_late > 0 ? ' overdue' : '',
    // Case age heat for the card: fills as the due date nears (4+ days calm, 2–3 warm, tomorrow and today late),
    // then overdue critical.
    'due_heat'        => $days_late > 0 ? 'critical'
      : ($days_late >= -1 ? 'late' : ($days_late >= -3 ? 'warm' : 'calm')),
    'handover_note'   => $record['team'] === 'doctor' && $parent !== null && $parent['team'] === 'ops'
      ? $parent['note'] : '',
    'handover_label'  => ($parent['source'] ?? '') === 'self' ? 'Client check-in:' : 'Operations note:',
    'is_self'         => ($record['source'] ?? '') === 'self',
    'whatsapp_href'   => follow_up_whatsapp(
      $client['phone'],
      follow_up_message($record, $first_name, $product['name'], $follow_ups['doctor']),
    ),
    'refill_order'    => $refill_order,
    'refill_href'     => $refill_order['eligible']
      ? follow_up_whatsapp($client['phone'], follow_up_refill_message($first_name, $product, $approved)) : '',
    'renewal_href'    => $record['outcome'] === 'renewal'
      ? follow_up_whatsapp($client['phone'], follow_up_renewal_message($first_name, $product, $record['id'])) : '',
    'drawer_id'       => 'follow-up-' . $record['id'],
  ];
};
