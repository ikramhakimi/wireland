<?php

/**
 * Page: Dashboard client record
 * Purpose: One client across the operations loop: record, orders, follow-ups, assessments and prescriptions.
 * Structure: Flush, full-width page; two columns from lg, at least the viewport tall. Left (fixed width, border on its
 *            right; content sticky from lg): header (the back link, to the page in ?from= when it is a known dashboard
 *            page, else Clients, renders in the dashboard topbar), the client header (48px avatar, name, "30 years old,
 *            born <date> · Client since <month year>" without the parts not recorded, assessment badge, ID), Contact
 *            (phone, email as links, address, postcode, district, state) as facts rows, rows without a value skipped;
 *            everything else lives in the cards. Right (fills the rest, content centred at max-w-3xl): compact cards,
 *            Clinic always first, then those with data first, then empty ones; priority order within each: Assessment
 *            (the client's one assessment: a case overview, the newest round's answers as one plain paragraph via
 *            dashboard/assessment-story, then its rounds, current first, with reason, date, plan version, doctor and
 *            status; Review/View link), Follow-ups (latest record per order and product, open first by urgency, then
 *            done: order, team or done by, due or recorded date, badge, Open in Follow-ups), Check-ins
 *            (dashboard/assessment-checkins: the client's self check-ins with answers, newest first), Prescriptions
 *            (every prescription on the assessment, usable first, then newest: ID, status, items with dosage, plan
 *            version, issued, valid until, refills, source assessment link), Orders (newest first: ID, placed, items,
 *            total, delivery, View), Clinic (visits, last visit, note; at the top); empty text when there are none.
 * Data: includes/dashboard-clients-state.php (client), includes/assessments-state.php, includes/orders-state.php
 *       and its follow-ups session (all read only). ?id=<client id>, ?from= (set by client_url()).
 *       Flow: docs/flow-dashboard-operations.md.
 */

$page_title       = 'Client Details';
$page_description = 'Read-only client record.';
$page_current     = 'clients';
$page_flush       = true;
$page_full_width  = true;
$directory        = require __DIR__ . '/../../../includes/dashboard-clients-state.php';
$client_id        = is_string($_GET['id'] ?? null) ? $_GET['id'] : '';
$selected_client  = null;

foreach ($directory['clients'] as $record) {
  if ($record['id'] === $client_id) {
    $selected_client = $record;
    break;
  }
}

if ($selected_client === null) {
  http_response_code(404);
}

// Back to the dashboard page that opened this one (`from`, set by client_url()), or to Clients.
$back_pages = [
  'dashboard/clients/'   => 'Back to Clients',
  'dashboard/orders/'     => 'Back to Orders',
  'dashboard/order/'      => 'Back to Order',
  'dashboard/assessment/' => 'Back to Assessment',
  'dashboard/doctor/'     => 'Back to Doctor',
  'dashboard/follow-ups/' => 'Back to Follow-ups',
];
$from        = is_string($_GET['from'] ?? null) ? $_GET['from'] : '';
$from_path   = rtrim((string) parse_url($from, PHP_URL_PATH), '/');
$back_button = [
  'label' => 'Back to Clients',
  'href'  => asset_url('dashboard/clients/'),
  'color' => 'default',
];

foreach ($back_pages as $path => $label) {
  if (parse_url($from, PHP_URL_HOST) === null && $from_path === rtrim(asset_url($path), '/')) {
    $back_button = ['label' => $label, 'href' => $from] + $back_button;
    break;
  }
}

// App layout heading: the client's name. The sidebar card keeps the photo, meta and status.
$page_heading    = $selected_client['name'] ?? 'Client Not Found';
$page_heading_id = 'client-title';

// Back + breadcrumb topbar: (Back) (Page Icon) Client > CL-1001. No finder, no Register Client.
$page_topbar = [
  'back'        => ['label' => $back_button['label'], 'href' => $back_button['href']],
  'search'      => [],
  'breadcrumbs' => [
    ['label' => 'Client', 'href' => asset_url('dashboard/clients/')],
    ['label' => $selected_client['id'] ?? 'Not Found'],
  ],
  'actions'     => [],
];

// Rows by their 'rank' (lowest first), keeping the incoming order within a rank (PHP 7 usort is not stable).
$client_sort_by_rank = static function (array $rows): array {
  $ranks = array_column($rows, 'rank');
  $order = array_keys($rows);

  array_multisort($ranks, SORT_ASC, $order, SORT_ASC, $rows);

  return $rows;
};

// The client's one assessment as its rounds (current first) and every prescription issued on it, newest first.
// Read in its own scope so the assessments state (and the variables its seed files set, such as $client_id) stays
// out of this function.
$load_assessments = static function (string $client_id) use ($client_sort_by_rank): array {
  $assessments = (static fn (): array => require __DIR__ . '/../../../includes/assessments-state.php')();
  $config      = $assessments['config'];
  $record      = $assessments['records'][assessment_of_client($assessments['records'], $client_id)] ?? null;

  if ($record === null) {
    return ['assessment' => null, 'rounds' => [], 'prescriptions' => [], 'story' => null];
  }

  $product_name = static fn (string $id): string => $assessments['products'][$id]['name'] ?? $id;
  $doctor_name  = static fn (?string $id): string => $assessments['doctors'][$id ?? '']['name'] ?? '';
  $rounds       = array_reverse(array_merge($record['rounds'], [$record]));
  // Deciding doctor per plan version, for the prescription it issued.
  $plan_doctors = array_column($rounds, 'doctor', 'plan_version');

  // Sort rank per status: usable prescriptions first, then ended ones.
  $status_ranks  = ['ready' => 0, 'active' => 0, 'expired' => 1, 'stopped' => 2];
  $prescriptions = array_map(static function (array $rx) use ($assessments, $config, $product_name, $doctor_name,
    $plan_doctors, $record, $status_ranks): array {
    $status = assessment_prescription_status($rx, $assessments['today']);

    return [
      'rank'       => $status_ranks[$status] ?? 3,
      'id'         => $rx['id'],
      'status'     => $config['prescription']['statuses'][$status],
      'items'      => array_map(static fn (array $item): array => [
        'name'   => $product_name($item['product_id']),
        'detail' => $item['dosage'] . ' ' . $item['supply_days'] . ' days per order.',
      ], $rx['items']),
      'facts'      => [
        ['label' => 'Plan', 'value' => 'v' . $rx['plan_version']],
        ['label' => 'Issued', 'value' => assessment_label_date($rx['issued_on'])],
        ['label' => 'Valid Until', 'value' => assessment_label_date($rx['valid_until'])],
        ['label' => 'Orders', 'value' => ($rx['used'] ?? 0) . ' of ' . $rx['refills'] . ' used'],
        ['label' => 'Doctor', 'value' => $doctor_name($plan_doctors[$rx['plan_version']] ?? null)],
        ['label' => 'Stopped', 'value' => assessment_label_date($rx['stopped_on'] ?? '')],
        ['label' => 'Reason', 'value' => $rx['stop_reason'] ?? ''],
      ],
      'assessment' => $record['id'],
      'href'       => ($assessments['review_url'])($record['id']),
    ];
  }, array_reverse(array_values($record['prescriptions'])));
  $prescriptions = $client_sort_by_rank($prescriptions);

  $round_rows = array_map(static fn (array $round): array => [
    'title'   => 'Round ' . $round['round'] . ' · ' . $config['round_reasons'][$round['round_reason']],
    'meta'    => implode(' · ', array_filter([
      'Submitted ' . assessment_label_date($round['submitted']),
      $round['status'] === 'reviewed' ? 'Plan v' . $round['plan_version'] . ' · ' . assessment_plan_label(
        $round + ['prescription' => $record['prescriptions'][$round['prescription_id']] ?? null],
        $config,
      ) : '',
      $doctor_name($round['doctor']),
    ])),
    'status'  => $config['statuses'][$round['status']],
    'current' => $round['round'] === $record['round'],
  ], $rounds);

  // Case overview: the newest round's quiz answers as one plain paragraph (dashboard/assessment-story), no ticking
  // or flags. Rounds without answers (a check-in renewal) fall back to the round before.
  $answered = array_values(array_filter($rounds, static fn (array $round): bool => ($round['answers'] ?? []) !== []));
  $answers  = $answered[0]['answers'] ?? [];
  $items    = [];
  foreach ($assessments['questions'] as $question_id => $question) {
    if (!array_key_exists($question_id, $answers)) {
      continue;
    }

    $values = (array) $answers[$question_id];
    foreach (assessment_answer_labels($question, $values) as $position => $label) {
      $items[] = [
        'id'    => $question_id . ':' . $values[$position],
        'group' => $config['answer_labels'][$question_id]['group'] ?? 'health',
        'short' => $config['answer_labels'][$question_id]['short'] ?? $question['title'],
        'label' => $question['title'],
        'value' => $label,
        'flag'  => '',
      ];
    }
  }
  $story = $items === [] ? null : [
    'items'     => $items,
    'templates' => $config['story_templates'],
    'profile'   => implode(', ', array_column(array_filter(
      $items,
      static fn (array $item): bool => $item['group'] === 'profile',
    ), 'value')),
  ];

  return [
    'story'         => $story,
    'assessment'    => [
      'id'      => $record['id'],
      'href'    => ($assessments['review_url'])($record['id']),
      'is_done' => !assessment_is_open($record),
    ],
    'rounds'        => $round_rows,
    'prescriptions' => $prescriptions,
  ];
};

// The client's orders (newest first) and follow-up chains (current record per order and product, newest delivery
// first), read only.
$load_orders = static function (string $client_id) use ($client_sort_by_rank): array {
  $order_state = (static fn (bool $orders_read_only): array => require __DIR__
    . '/../../../includes/orders-state.php')(true);
  $follow_ups  = ($order_state['follow_ups'])();
  require __DIR__ . '/../../../includes/checkin-data.php';
  $row_item    = (static fn (array $follow_ups) => require __DIR__
    . '/../../../includes/follow-up-item.php')($follow_ups);
  $today       = $follow_ups['today'];
  $own_orders  = $order_state['by_client'][$client_id] ?? [];
  $chains      = $follow_ups['chains'][$client_id] ?? [];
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

  // Sort rank: overdue, due today, upcoming, then done.
  $follow_up_rows = array_map(static function (array $record) use ($row_item, $timing, $today): array {
    $item    = $row_item($record);
    $is_open = $record['outcome'] === '';
    $rank    = !$is_open ? 3 : ($record['due'] < $today ? 0 : ($record['due'] === $today ? 1 : 2));

    return [
      'rank'    => $rank,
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

  return [
    'orders'     => $orders,
    'follow_ups' => $client_sort_by_rank($follow_up_rows),
    'checkins'   => follow_up_checkins($follow_ups, $client_id, $checkin_questions),
  ];
};

$client_records       = $selected_client !== null
  ? $load_assessments($selected_client['id'])
  : ['assessment' => null, 'rounds' => [], 'prescriptions' => [], 'story' => null];
$client_activity      = $selected_client !== null
  ? $load_orders($selected_client['id'])
  : ['orders' => [], 'follow_ups' => [], 'checkins' => []];
$client_assessment    = $client_records['assessment'];
$client_rounds        = $client_records['rounds'];
$client_prescriptions = $client_records['prescriptions'];
$client_story         = $client_records['story'];
$client_orders        = $client_activity['orders'];
$client_follow_ups    = $client_activity['follow_ups'];
$client_checkins      = $client_activity['checkins'];

$orders_card = [
  'size'    => 'compact',
  'title'   => 'Orders',
  'content' => static function () use ($client_orders): void {
    if ($client_orders === []) {
      ?>
      <p class="client-orders-empty text-base text-pretty color-muted">No orders yet.</p>
      <?php
      return;
    }
    ?>
    <ol class="client-orders grid gap-3" role="list">
      <?php foreach ($client_orders as $item): ?>
        <li class="client-order flex flex-wrap items-center justify-between gap-3 p-4 rounded-lg bg-tone-50">
          <div class="client-order-heading min-w-0">
            <p class="client-order-id text-base font-medium tabular-nums color-strong"><?= e($item['id']); ?></p>
            <p class="client-order-meta mt-1 text-xs color-muted"><?= e($item['meta']); ?></p>
          </div>
          <div class="client-order-actions flex items-center gap-2">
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
  'size'    => 'compact',
  'title'   => 'Follow-ups',
  'content' => static function () use ($client_follow_ups): void {
    if ($client_follow_ups === []) {
      ?>
      <p class="client-follow-ups-empty text-base text-pretty color-muted">
        No follow-ups yet. They open after an order is delivered.
      </p>
      <?php
      return;
    }
    ?>
    <ol class="client-follow-ups grid gap-3" role="list">
      <?php foreach ($client_follow_ups as $item): ?>
        <li class="client-follow-up flex flex-wrap items-center justify-between gap-3 p-4 rounded-lg bg-tone-50">
          <div class="client-follow-up-heading min-w-0">
            <p class="client-follow-up-product text-base font-medium color-strong"><?= e($item['product']); ?></p>
            <p class="client-follow-up-meta mt-1 text-xs color-muted"><?= e($item['meta']); ?></p>
          </div>
          <div class="client-follow-up-actions flex items-center gap-2">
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
$checkins_card = [
  'size'    => 'compact',
  'title'   => 'Check-ins',
  'content' => static function () use ($client_checkins): void {
    component('dashboard/assessment-checkins', ['checkins' => $client_checkins]);
  },
];
$assessments_card = [
  'size'    => 'compact',
  'title'   => $client_assessment !== null ? 'Assessment ' . $client_assessment['id'] : 'Assessment',
  'actions' => $client_assessment === null ? null : static function () use ($client_assessment): void {
    component('button', [
      'label'      => $client_assessment['is_done'] ? 'View' : 'Review',
      'href'       => $client_assessment['href'],
      'size'       => 'small',
      'color'      => 'default',
      'aria_label' => ($client_assessment['is_done'] ? 'View assessment ' : 'Review assessment ')
        . $client_assessment['id'],
    ]);
  },
  'content' => static function () use ($client_rounds, $client_story): void {
    if ($client_rounds === []) {
      ?>
      <p class="client-assessments-empty text-base text-pretty color-muted">No assessment submitted.</p>
      <?php
      return;
    }

    if ($client_story !== null) {
      component('dashboard/assessment-story', $client_story + ['ask_form' => '', 'hint' => '']);
    }
    ?>
    <ol class="client-assessments grid gap-3 <?= $client_story !== null ? 'mt-4' : ''; ?>" role="list">
      <?php foreach ($client_rounds as $item): ?>
        <li class="client-assessment flex flex-wrap items-center justify-between gap-3 p-4 rounded-lg bg-tone-50">
          <div class="client-assessment-heading min-w-0">
            <p class="client-assessment-id text-base font-medium color-strong"><?= e($item['title']); ?></p>
            <p class="client-assessment-meta mt-1 text-xs color-muted"><?= e($item['meta']); ?></p>
          </div>
          <div class="client-assessment-actions flex items-center gap-2">
            <?php if ($item['current']): ?>
              <span class="client-assessment-current text-xs color-muted">Current</span>
            <?php endif; ?>
            <?php component('badge', $item['status']); ?>
          </div>
        </li>
      <?php endforeach; ?>
    </ol>
    <?php
  },
];
$prescriptions_card = [
  'size'    => 'compact',
  'title'   => 'Prescriptions',
  'content' => static function () use ($client_prescriptions): void {
    if ($client_prescriptions === []) {
      ?>
      <p class="client-prescriptions-empty text-base text-pretty color-muted">
        No prescriptions. They’re issued with a Prescription care plan on an assessment.
      </p>
      <?php
      return;
    }
    ?>
    <ol class="client-prescriptions grid gap-3" role="list">
      <?php foreach ($client_prescriptions as $item): ?>
        <li class="client-prescription grid gap-3 p-4 rounded-lg bg-tone-50">
          <div class="client-prescription-header flex flex-wrap items-center justify-between gap-2">
            <p class="client-prescription-id text-base font-medium tabular-nums color-strong"><?= e($item['id']); ?></p>
            <?php component('badge', $item['status']); ?>
          </div>
          <ul class="client-prescription-items grid gap-2" role="list">
            <?php foreach ($item['items'] as $product): ?>
              <li class="client-prescription-item text-base">
                <span class="font-medium color-strong"><?= e($product['name']); ?></span>
                <span class="block mt-0.5 text-xs text-pretty color-muted"><?= e($product['detail']); ?></span>
              </li>
            <?php endforeach; ?>
          </ul>
          <?php component('facts', ['layout' => 'inline', 'items' => $item['facts']]); ?>
          <div class="client-prescription-actions flex">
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

// Sidebar keeps only who the client is and how to reach them: header (name, age, client since) and contact.
// Clinic history, assessment, treatment, follow-ups and orders live in the cards on the right.
$last_visit       = $selected_client['last_visit'] ?? null;
$malaysia_states  = require __DIR__ . '/../../../includes/malaysia-states.php';
$client_today     = new DateTimeImmutable('today', new DateTimeZone('Asia/Kuala_Lumpur'));
$label_date       = static fn (string $date): string => $date !== ''
  ? (new DateTimeImmutable($date))->format('j M Y')
  : '';
// Address as street and city, then postcode, district and state on their own rows. Empty when not recorded.
$address          = $selected_client['address'] ?? null;
$address_rows     = $address === null ? [] : [
  ['label' => 'Address', 'value' => $address['street'] . ', ' . $address['city']],
  ['label' => 'Postcode', 'value' => $address['postcode']],
  ['label' => 'District', 'value' => $address['district'] ?? ''],
  ['label' => 'State', 'value' => $malaysia_states[$address['state']] ?? ''],
];
$date_of_birth    = (string) ($selected_client['date_of_birth'] ?? '');
$age              = $date_of_birth !== '' ? (new DateTimeImmutable($date_of_birth))->diff($client_today)->y : null;
$sidebar_contact  = $selected_client === null ? [] : [
  [
    'label' => 'Phone',
    'value' => $selected_client['phone'],
    'href'  => 'tel:' . preg_replace('/[^0-9+]/', '', $selected_client['phone']),
  ],
  [
    'label' => 'Email',
    'value' => $selected_client['email'],
    'href'  => 'mailto:' . $selected_client['email'],
  ],
  ...$address_rows,
];
$sidebar_sections = [
  ['id' => 'client-contact-title', 'title' => 'Contact', 'items' => $sidebar_contact],
];
// Header line under the name: "30 years old, born 14 Dec 1995 · Client since Oct 2026". Either part is left out
// when not recorded.
$registered_on    = (string) ($selected_client['registered_on'] ?? '');
$client_meta      = array_filter([
  'age'   => $age !== null ? [
    'text'       => $age . ' years old, born ',
    'date'       => $date_of_birth,
    'date_label' => $label_date($date_of_birth),
  ] : null,
  'since' => $registered_on !== '' ? [
    'text'       => 'Client since ',
    'date'       => $registered_on,
    'date_label' => (new DateTimeImmutable($registered_on))->format('M Y'),
  ] : null,
]);
// Clinic history: visits, last visit and the clinic's note. Empty text until the first visit.
$clinic_visits    = (int) ($selected_client['clinic_visits'] ?? 0);
$clinic_facts     = [
  ['label' => 'Visits', 'value' => (string) $clinic_visits],
  ['label' => 'Last Visit', 'value' => $label_date((string) $last_visit)],
  ['label' => 'Note', 'value' => $selected_client['clinic_note'] ?? ''],
];
$clinic_card      = [
  'size'    => 'compact',
  'title'   => 'Clinic',
  'content' => static function () use ($clinic_visits, $clinic_facts): void {
    if ($clinic_visits === 0) {
      ?>
      <p class="client-clinic-empty text-base text-pretty color-muted">No clinic visits yet.</p>
      <?php
      return;
    }

    component('facts', ['layout' => 'grid', 'columns' => 3, 'items' => $clinic_facts]);
  },
];
// Assessment status badge under the name, same labels and tones as the Clients list.
$assessment_tones = [
  'Pending Review' => 'attention',
  'Reviewed'       => 'positive',
  'Not Submitted'  => 'neutral',
];
$status_badge     = $selected_client === null ? null : [
  'label' => $selected_client['assessment'],
  'tone'  => $assessment_tones[$selected_client['assessment']] ?? 'neutral',
];
// Gender avatar, same as the Clients list; matches the photo slot on the doctor profile.
$photo            = client_avatar($selected_client['sex'] ?? '', '48', 'client-photo shrink-0 mb-3');

// Right column: Clinic always first, then cards with data, then empty ones; priority order within each group.
$activity_cards = [
  ['card' => $assessments_card, 'has_data' => $client_rounds !== []],
  ['card' => $follow_ups_card, 'has_data' => $client_follow_ups !== []],
  ['card' => $checkins_card, 'has_data' => $client_checkins !== []],
  ['card' => $prescriptions_card, 'has_data' => $client_prescriptions !== []],
  ['card' => $orders_card, 'has_data' => $client_orders !== []],
];
$activity_cards = array_merge(
  [['card' => $clinic_card]],
  array_filter($activity_cards, static fn (array $item): bool => $item['has_data']),
  array_filter($activity_cards, static fn (array $item): bool => !$item['has_data']),
);

?>
<section class="client-page lg:flex"
  aria-labelledby="client-title">
  <div class="client-sidebar min-w-0 lg:w-100 lg:shrink-0 lg:border-r lg:border-tone-200">
    <?php // Sticky with a small top offset (top-2.5) while the cards scroll. ?>
    <div class="client-sidebar-inner lg:sticky lg:top-2.5">
      <div class="client-sidebar-header p-4">
        <header class="section-header">
          <?php if ($selected_client !== null): ?>
            <?php component('thumbnail', $photo); ?>
          <?php endif; ?>
          <?php if ($client_meta !== []): ?>
            <p class="client-meta mt-1 text-sm text-pretty color-muted">
              <?php foreach (array_values($client_meta) as $index => $part): ?>
                <?php if ($index > 0): ?>
                  <span class="client-meta-divider" aria-hidden="true">·</span>
                <?php endif; ?>
                <span class="client-meta-item"><?= e($part['text']); ?><time datetime="<?= e($part['date']); ?>"><?=
                  e($part['date_label']);
                ?></time></span>
              <?php endforeach; ?>
            </p>
          <?php endif; ?>
          <?php if ($status_badge !== null): ?>
            <div class="client-status mt-3">
              <?php component('badge', $status_badge); ?>
            </div>
          <?php endif; ?>
          <p class="section-description <?= $status_badge !== null ? 'mt-2' : ''; ?> text-sm color-muted">
            <?= e($selected_client !== null
              ? $selected_client['id'] . ' · Client record'
              : 'This client record is unavailable.'); ?>
          </p>
        </header>
      </div>
      <?php foreach ($sidebar_sections as $sidebar_section): ?>
        <?php if ($sidebar_section['items'] !== []): ?>
          <section class="client-sidebar-section p-4"
            aria-labelledby="<?= e($sidebar_section['id']); ?>">
            <div id="<?= e($sidebar_section['id']); ?>" class="hidden client-sidebar-title text-sm color-muted">
              <?= e($sidebar_section['title']); ?>
            </div>
            <?php component('facts', [
              'layout'      => 'rows',
              'text_size'   => 'inherit',
              'label_width' => 'third',
              'size'        => 'compact',
              'dividers'    => false,
              'items'       => $sidebar_section['items'],
            ]); ?>
          </section>
        <?php endif; ?>
      <?php endforeach; ?>
    </div>
  </div>
  <?php if ($selected_client !== null): ?>
    <div class="client-main flex-1 min-w-0 p-4 border-t border-tone-200 lg:border-t-0">
      <div class="client-activity grid gap-4 max-w-3xl mx-auto">
        <?php foreach ($activity_cards as $activity_card): ?>
          <?php component('card', $activity_card['card']); ?>
        <?php endforeach; ?>
      </div>
    </div>
  <?php endif; ?>
</section>
