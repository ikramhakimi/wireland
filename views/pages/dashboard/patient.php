<?php

/**
 * Page: Dashboard patient record
 * Purpose: One patient across the operations loop: record, orders, follow-ups, assessments and prescriptions.
 * Structure: Back link (to the page in ?from= when it is a known dashboard page, else Patients), header,
 *            Patient Record card (contact from the directory; assessment, treatment, next follow-up, progress
 *            and latest purchase from the live stages), Orders card (newest
 *            first: ID, placed, items, total, delivery, View), Follow-ups card (latest record per order and
 *            product: order, team or done by, due or recorded date, badge, Open in Follow-ups), Assessments card
 *            (newest first: ID, date, status, care plan, doctor, Review/View link), Prescriptions card (newest
 *            first: ID, status, items with dosage, issued, valid until, refills, source assessment link); empty
 *            text when there are none.
 * Data: includes/dashboard-patients-state.php (patient), includes/assessments-state.php, includes/orders-state.php
 *       and its follow-ups session (all read only). ?id=<patient id>, ?from= (set by patient_url()).
 *       Flow: docs/flow-dashboard-operations.md.
 */

$page_title       = 'Patient Details';
$page_description = 'Read-only patient record.';
$page_current     = 'patients';
$directory        = require __DIR__ . '/../../../includes/dashboard-patients-state.php';
$patient_id       = is_string($_GET['id'] ?? null) ? $_GET['id'] : '';
$selected_patient = null;

foreach ($directory['patients'] as $record) {
  if ($record['id'] === $patient_id) {
    $selected_patient = $record;
    break;
  }
}

if ($selected_patient === null) {
  http_response_code(404);
}

// Back to the dashboard page that opened this one (`from`, set by patient_url()), or to Patients.
$back_pages = [
  'dashboard/patients/'       => 'Back to Patients',
  'dashboard/orders/'         => 'Back to Orders',
  'dashboard/order/'          => 'Back to Order',
  'dashboard/assessment/'     => 'Back to Assessment',
  'dashboard/doctor/'         => 'Back to Doctor',
  'dashboard/follow-ups/'     => 'Back to Follow-ups',
  'dashboard/follow-ups-alt/' => 'Back to Follow-ups',
];
$from        = is_string($_GET['from'] ?? null) ? $_GET['from'] : '';
$from_path   = rtrim((string) parse_url($from, PHP_URL_PATH), '/');
$back_button = [
  'label' => 'Back to Patients',
  'href'  => asset_url('dashboard/patients/'),
  'color' => 'default',
];

foreach ($back_pages as $path => $label) {
  if (parse_url($from, PHP_URL_HOST) === null && $from_path === rtrim(asset_url($path), '/')) {
    $back_button = ['label' => $label, 'href' => $from] + $back_button;
    break;
  }
}

// The patient's assessments and the prescriptions issued with them, newest first. Read in its own scope so the
// assessments state (and the variables its seed files set, such as $patient_id) stays out of this function.
$load_assessments = static function (string $patient_id): array {
  $assessments = (static fn (): array => require __DIR__ . '/../../../includes/assessments-state.php')();
  $config      = $assessments['config'];
  $own         = array_filter(
    $assessments['records'],
    static fn (array $record): bool => $record['patient_id'] === $patient_id,
  );

  usort($own, static fn (array $a, array $b): int => strcmp($b['submitted'], $a['submitted']));

  $product_name  = static fn (string $id): string => $assessments['products'][$id]['name'] ?? $id;
  $rx_status     = static fn (array $record): string => assessment_prescription_status(
    $record['prescription'],
    $assessments['today'],
  );
  $prescriptions = array_map(static fn (array $record): array => [
    'id'         => $record['prescription']['id'],
    'status'     => $config['prescription']['statuses'][$rx_status($record)],
    'items'      => array_map(static fn (array $item): array => [
      'name'   => $product_name($item['product_id']),
      'detail' => $item['dosage'] . ' ' . $item['supply_days'] . ' days per order.',
    ], $record['prescription']['items']),
    'facts'      => [
      ['label' => 'Issued', 'value' => assessment_label_date($record['prescription']['issued_on'])],
      ['label' => 'Valid Until', 'value' => assessment_label_date($record['prescription']['valid_until'])],
      ['label' => 'Orders', 'value' => ($record['prescription']['used'] ?? 0) . ' of '
        . $record['prescription']['refills'] . ' used'],
      ['label' => 'Doctor', 'value' => $assessments['doctors'][$record['doctor'] ?? '']['name'] ?? ''],
      ['label' => 'Stopped', 'value' => assessment_label_date($record['prescription']['stopped_on'] ?? '')],
      ['label' => 'Reason', 'value' => $record['prescription']['stop_reason'] ?? ''],
    ],
    'assessment' => $record['id'],
    'href'       => ($assessments['review_url'])($record['id']),
  ], array_values(array_filter($own, static fn (array $record): bool => ($record['prescription'] ?? null) !== null)));

  $rows = array_map(static fn (array $record): array => [
    'id'      => $record['id'],
    'meta'    => 'Submitted ' . assessment_label_date($record['submitted']),
    'status'  => $config['statuses'][$record['status']],
    'plan'    => $record['status'] === 'reviewed' ? assessment_plan_label($record, $config) : '',
    'doctor'  => $assessments['doctors'][$record['doctor'] ?? '']['name'] ?? '',
    'href'    => ($assessments['review_url'])($record['id']),
    'is_done' => in_array($record['status'], ['reviewed', 'not_suitable'], true),
  ], $own);

  // Patient Record values: the latest assessment, and the treatment it gave (a prescription that can still be
  // ordered, else the latest reviewed care plan).
  $latest  = $own[0] ?? null;
  $current = array_values(array_filter(
    $own,
    static fn (array $record): bool => ($record['prescription'] ?? null) !== null
      && in_array($rx_status($record), ['ready', 'active'], true),
  ))[0] ?? null;
  $planned = array_values(array_filter(
    $own,
    static fn (array $record): bool => $record['status'] === 'reviewed',
  ))[0] ?? null;

  if ($current !== null) {
    $treatment = implode(' · ', [
      implode(', ', array_map(
        static fn (array $item): string => $product_name($item['product_id']),
        $current['prescription']['items'],
      )),
      $current['prescription']['id'],
      $config['prescription']['statuses'][$rx_status($current)]['label'],
    ]);
  } elseif ($planned !== null) {
    $treatment = assessment_plan_label($planned, $config) . ' · ' . $planned['id'];
  } else {
    $treatment = 'No treatment recorded';
  }

  return [
    'assessments'   => $rows,
    'prescriptions' => $prescriptions,
    'summary'       => [
      'assessment' => $latest === null ? 'Not Submitted' : implode(' · ', [
        $config['statuses'][$latest['status']]['label'],
        $latest['id'],
        'Submitted ' . assessment_label_date($latest['submitted']),
      ]),
      'treatment'  => $treatment,
    ],
  ];
};

// The patient's orders (newest first) and follow-up chains (latest record per order and product, newest delivery
// first), read only. Also the Patient Record values: next open follow-up, latest recorded outcome, latest order.
$load_orders = static function (string $patient_id): array {
  $order_state = (static fn (bool $orders_read_only): array => require __DIR__
    . '/../../../includes/orders-state.php')(true);
  $follow_ups  = ($order_state['follow_ups'])();
  $row_item    = (static fn (array $follow_ups) => require __DIR__
    . '/../../../includes/follow-up-item.php')($follow_ups);
  $today       = $follow_ups['today'];
  $own_orders  = $order_state['by_patient'][$patient_id] ?? [];
  $chains      = $follow_ups['chains'][$patient_id] ?? [];
  $item_names  = static fn (array $order): string => implode(', ', array_map(
    static fn (array $item): string => $order_state['products'][$item['product_id']]['name'] ?? $item['product_id'],
    $order['items'],
  ));
  $timing      = static fn (string $due): array => $due < $today ? ['label' => 'Overdue', 'tone' => 'attention']
    : ($due === $today ? ['label' => 'Due Today', 'tone' => 'info'] : ['label' => 'Upcoming', 'tone' => 'neutral']);

  $orders = array_map(static fn (array $order): array => [
    'id'    => $order['id'],
    'meta'  => implode(' · ', [
      'Placed ' . ($order_state['label_date'])($order['placed']),
      $item_names($order),
      ($order_state['label_total'])($order_state['totals'][$order['id']]),
    ]),
    'badge' => $order_state['delivery_badges'][$order['delivery']],
    'href'  => asset_url('dashboard/order/') . '?id=' . rawurlencode($order['id']),
  ], array_values($own_orders));

  $follow_up_rows = array_map(static function (array $record) use ($row_item, $timing): array {
    $item    = $row_item($record);
    $is_open = $record['outcome'] === '';

    return [
      'product' => $item['product']['name'],
      'meta'    => implode(' · ', array_filter([
        $record['order_id'] . ' · Order ' . $record['cycle'],
        $is_open ? $item['team']['label'] : $record['done_by'],
        $is_open ? 'Due ' . $item['due_label'] : follow_up_label_date($record['done_on']),
        $is_open ? $item['due_hint'] : $item['refill'],
      ], 'strlen')),
      'badge'   => $is_open ? ($item['approval'] !== [] ? $item['approval'] : $timing($record['due']))
        : $item['outcome'],
      'href'    => asset_url('dashboard/follow-ups/') . '?order=' . rawurlencode($record['order_id']),
    ];
  }, $chains);

  $patient_records = array_filter(
    $follow_ups['records'],
    static fn (array $record): bool => $record['patient_id'] === $patient_id,
  );
  $open     = array_filter($patient_records, static fn (array $record): bool => $record['outcome'] === '');
  $recorded = array_filter($patient_records, static fn (array $record): bool => $record['outcome'] !== '');
  usort($open, static fn (array $a, array $b): int => [$a['due'], $a['id']] <=> [$b['due'], $b['id']]);
  usort($recorded, static fn (array $a, array $b): int => [$b['done_on'], $b['id']] <=> [$a['done_on'], $a['id']]);

  $next_record   = $open[0] ?? null;
  $last_record   = $recorded[0] ?? null;
  $last_item     = $last_record !== null ? $row_item($last_record) : null;
  $latest_order  = array_values($own_orders)[0] ?? null;

  return [
    'orders'     => $orders,
    'follow_ups' => $follow_up_rows,
    'summary'    => [
      'next_follow_up'   => $next_record !== null ? follow_up_label_date($next_record['due']) : null,
      'follow_up_status' => $next_record !== null ? $timing($next_record['due'])['label'] : 'Not Scheduled',
      'progress'         => $last_item === null ? 'No follow-up recorded yet.' : implode(' · ', [
        $last_item['outcome']['label'],
        $last_item['product']['name'],
        follow_up_label_date($last_record['done_on']),
      ]),
      'purchase'         => $latest_order !== null ? $item_names($latest_order) : 'No orders yet',
      'purchase_date'    => $latest_order !== null ? ($order_state['label_date'])($latest_order['placed']) : '',
      'purchase_total'   => $latest_order !== null
        ? ($order_state['label_total'])($order_state['totals'][$latest_order['id']]) : '',
      'purchase_status'  => $latest_order !== null
        ? $order_state['delivery_badges'][$latest_order['delivery']]['label'] : '',
    ],
  ];
};

$patient_records       = $selected_patient !== null
  ? $load_assessments($selected_patient['id'])
  : ['assessments' => [], 'prescriptions' => [], 'summary' => []];
$patient_activity      = $selected_patient !== null
  ? $load_orders($selected_patient['id'])
  : ['orders' => [], 'follow_ups' => [], 'summary' => []];
$patient_assessments   = $patient_records['assessments'];
$patient_prescriptions = $patient_records['prescriptions'];
$patient_orders        = $patient_activity['orders'];
$patient_follow_ups    = $patient_activity['follow_ups'];

// Patient Record reads the live stage values over the directory's demo summary.
if ($selected_patient !== null) {
  $selected_patient = array_merge($selected_patient, $patient_records['summary'], $patient_activity['summary']);
}

$record_card = $selected_patient !== null ? [
  'title'   => 'Patient Record',
  'content' => static function () use ($selected_patient): void {
    component('dashboard/patient-summary', ['patient' => $selected_patient]);
  },
] : null;

$orders_card = [
  'title'   => 'Orders',
  'content' => static function () use ($patient_orders): void {
    if ($patient_orders === []) {
      ?>
      <p class="patient-orders-empty text-sm text-pretty color-muted">No orders yet.</p>
      <?php
      return;
    }
    ?>
    <ol class="patient-orders grid gap-3" role="list">
      <?php foreach ($patient_orders as $item): ?>
        <li class="patient-order flex flex-wrap items-center justify-between gap-3 p-4 rounded-lg bg-slate-50">
          <div class="patient-order-heading min-w-0">
            <p class="patient-order-id text-sm font-medium tabular-nums color-strong"><?= e($item['id']); ?></p>
            <p class="patient-order-meta mt-1 text-xs color-muted"><?= e($item['meta']); ?></p>
          </div>
          <div class="patient-order-actions flex items-center gap-2">
            <?php component('badge', $item['badge']); ?>
            <?php component('button', [
              'label'      => 'View',
              'href'       => $item['href'],
              'size'       => 'small',
              'color'      => 'default',
              'aria_label' => 'View order ' . $item['id'],
            ]); ?>
          </div>
        </li>
      <?php endforeach; ?>
    </ol>
    <?php
  },
];
$follow_ups_card = [
  'title'   => 'Follow-ups',
  'content' => static function () use ($patient_follow_ups): void {
    if ($patient_follow_ups === []) {
      ?>
      <p class="patient-follow-ups-empty text-sm text-pretty color-muted">
        No follow-ups yet. They open after an order is delivered.
      </p>
      <?php
      return;
    }
    ?>
    <ol class="patient-follow-ups grid gap-3" role="list">
      <?php foreach ($patient_follow_ups as $item): ?>
        <li class="patient-follow-up flex flex-wrap items-center justify-between gap-3 p-4 rounded-lg bg-slate-50">
          <div class="patient-follow-up-heading min-w-0">
            <p class="patient-follow-up-product text-sm font-medium color-strong"><?= e($item['product']); ?></p>
            <p class="patient-follow-up-meta mt-1 text-xs color-muted"><?= e($item['meta']); ?></p>
          </div>
          <div class="patient-follow-up-actions flex items-center gap-2">
            <?php component('badge', $item['badge']); ?>
            <?php component('button', [
              'label'      => 'Open in Follow-ups',
              'href'       => $item['href'],
              'size'       => 'small',
              'color'      => 'default',
              'aria_label' => 'Open ' . $item['product'] . ' follow-ups',
            ]); ?>
          </div>
        </li>
      <?php endforeach; ?>
    </ol>
    <?php
  },
];
$assessments_card    = [
  'title'   => 'Assessments',
  'content' => static function () use ($patient_assessments): void {
    if ($patient_assessments === []) {
      ?>
      <p class="patient-assessments-empty text-sm text-pretty color-muted">No assessments submitted.</p>
      <?php
      return;
    }
    ?>
    <ol class="patient-assessments grid gap-3" role="list">
      <?php foreach ($patient_assessments as $item): ?>
        <li class="patient-assessment flex flex-wrap items-center justify-between gap-3 p-4 rounded-lg bg-slate-50">
          <div class="patient-assessment-heading min-w-0">
            <p class="patient-assessment-id text-sm font-medium tabular-nums color-strong"><?= e($item['id']); ?></p>
            <p class="patient-assessment-meta mt-1 text-xs color-muted">
              <?= e(implode(' · ', array_filter([$item['meta'], $item['plan'], $item['doctor']]))); ?>
            </p>
          </div>
          <div class="patient-assessment-actions flex items-center gap-2">
            <?php component('badge', $item['status']); ?>
            <?php component('button', [
              'label'      => $item['is_done'] ? 'View' : 'Review',
              'href'       => $item['href'],
              'size'       => 'small',
              'color'      => 'default',
              'aria_label' => ($item['is_done'] ? 'View assessment ' : 'Review assessment ') . $item['id'],
            ]); ?>
          </div>
        </li>
      <?php endforeach; ?>
    </ol>
    <?php
  },
];
$prescriptions_card = [
  'title'   => 'Prescriptions',
  'content' => static function () use ($patient_prescriptions): void {
    if ($patient_prescriptions === []) {
      ?>
      <p class="patient-prescriptions-empty text-sm text-pretty color-muted">
        No prescriptions. They’re issued with a Prescription care plan on an assessment.
      </p>
      <?php
      return;
    }
    ?>
    <ol class="patient-prescriptions grid gap-3" role="list">
      <?php foreach ($patient_prescriptions as $item): ?>
        <li class="patient-prescription grid gap-3 p-4 rounded-lg bg-slate-50">
          <div class="patient-prescription-header flex flex-wrap items-center justify-between gap-2">
            <p class="patient-prescription-id text-sm font-medium tabular-nums color-strong"><?= e($item['id']); ?></p>
            <?php component('badge', $item['status']); ?>
          </div>
          <ul class="patient-prescription-items grid gap-2" role="list">
            <?php foreach ($item['items'] as $product): ?>
              <li class="patient-prescription-item text-sm">
                <span class="font-medium color-strong"><?= e($product['name']); ?></span>
                <span class="block mt-0.5 text-xs text-pretty color-muted"><?= e($product['detail']); ?></span>
              </li>
            <?php endforeach; ?>
          </ul>
          <?php component('facts', ['layout' => 'inline', 'items' => $item['facts']]); ?>
          <div class="patient-prescription-actions flex">
            <?php component('button', [
              'label'      => 'View ' . $item['assessment'],
              'href'       => $item['href'],
              'size'       => 'small',
              'color'      => 'default',
              'aria_label' => 'View assessment ' . $item['assessment'] . ' for ' . $item['id'],
            ]); ?>
          </div>
        </li>
      <?php endforeach; ?>
    </ol>
    <?php
  },
];

?>
<section class="section py-0!" aria-labelledby="patient-title">
  <div class="section-actions mb-6">
    <?php component('button', $back_button); ?>
  </div>
  <header class="section-header">
    <h1 id="patient-title" class="section-title text-3xl font-medium color-strong">
      <?= e($selected_patient['name'] ?? 'Patient Not Found'); ?>
    </h1>
    <p class="section-description mt-2 text-sm color-muted">
      <?= e($selected_patient !== null ? $selected_patient['id'] . ' · Patient record' : 'This patient record is unavailable.'); ?>
    </p>
  </header>
  <?php if ($selected_patient !== null): ?>
    <div class="section-content grid gap-4 mt-6">
      <?php component('card', $record_card); ?>
      <?php component('card', $orders_card); ?>
      <?php component('card', $follow_ups_card); ?>
      <?php component('card', $assessments_card); ?>
      <?php component('card', $prescriptions_card); ?>
    </div>
  <?php endif; ?>
</section>
