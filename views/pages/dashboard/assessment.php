<?php

/**
 * Page: Dashboard assessment review
 * Purpose: One assessment: what the client answered, their photos and history, and the doctor's decision.
 * Structure: Back link, header (IDs), status badges, flash. Below, two columns from lg:
 *            Main: Renewal (renewals only), Check-ins (each card ends with the doctor record it opened: Review
 *            Refill or Review Check-in opens the queue drawer where $follow_ups['can_decide'] allows, else Review on
 *            AS-… or Open in Follow-ups; a decided refill links to Follow-ups, as does the flash after it), then one
 *            card: Conversation (only when asked), a dashed divider, and Case Details (dashboard/assessment-story:
 *            the answers as one paragraph,
 *            each phrase ticks into Ask the Client; flags as alerts; then Photos: the previous round's on a
 *            renewal or concern, whose own photos sit in its Check-in). Then Client History (View Client Record; collapsed), Internal Notes (Add Note
 *            for the claiming doctor; collapsed) and All Answers (every question in full; collapsed).
 *            Pad (right sidebar from lg, top to bottom of the screen with a left border, no card; on mobile between
 *            that card and Client History): the one task the case allows now:
 *            unclaimed (Claim; New, or Awaiting Client after a release, with "Released by" until claimed),
 *            claimed by another doctor (read only), awaiting client (the question and Add Demo Reply), in review
 *            by the signed-in doctor (Care Plan / Ask Client / Not Suitable; Client Sees opens from Preview in
 *            the plan footer), decided (summary, then Consultation Outcome while it is pending). Release sits in
 *            the pad's actions for the claiming doctor's undecided case (confirm modal, dashboard/assessment-release).
 *            Case summary at the bottom of the pad: a headline saying what the case needs now, and a compact
 *            timeline (done steps checked; date and meta; days between steps on the line; the open step last).
 *            Summary: a ready or active prescription has Stop Prescription (modal with a reason, any doctor);
 *            a stopped one shows the date, doctor and reason.
 *            Prototype: ?state= (includes/preview-states.php 'assessment') overlays sample workflow fields on GET
 *            (includes/assessment-preview-data.php); forms still post to the live record. Preview switcher last.
 * Data: includes/assessments-state.php (session demo records, POST actions). ?id=<assessment id>.
 *       Optional ?queue keeps the return link and review forms tied to the originating queue.
 *       includes/checkin-data.php (renewal check-in questions).
 *       includes/follow-ups-state.php (self check-ins and refill decisions).
 * Flow and rules: docs/flow-assessment.md.
 */

// $page_current loads the review scripts; $page_nav_current marks the sidebar link.
$page_current     = 'assessments';
$page_flush       = true;
$list_queues      = [
  'workflow-list'         => 'dashboard.nav.system.workflow_list',
  'workflow-list-sidebar' => 'dashboard.nav.system.workflow_list_sidebar',
];
$queue_key        = is_string($_GET['queue'] ?? null) ? $_GET['queue'] : '';
$from_list        = $queue_key === 'doctor' || isset($list_queues[$queue_key]);
$page_nav_current = $from_list && $queue_key !== 'doctor' ? $queue_key : 'assessments';
$queue_label      = $queue_key === 'doctor'
  ? 'Doctor Dashboard'
  : t($list_queues[$queue_key] ?? 'dashboard.nav.clinical.assessments');

if ($queue_key === 'doctor') {
  $assessment_queue_path = 'doctor/';
} elseif ($from_list) {
  $assessment_queue_path = 'dashboard/' . $queue_key . '/';
}

$assessments = require __DIR__ . '/../../../includes/assessments-state.php';
require __DIR__ . '/../../../includes/checkin-data.php';
$config      = $assessments['config'];
$questions   = $assessments['questions'];
$record_id   = is_string($_GET['id'] ?? null) ? $_GET['id'] : '';
$record      = $assessments['records'][$record_id] ?? null;

if ($record === null) {
  http_response_code(404);
}

// Prototype: ?state= previews a review state with sample workflow fields on GET, without touching the session.
$preview_key = $record !== null && ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET' ? preview_state('assessment') : 'live';

if ($record !== null && $preview_key !== 'live') {
  $preview_records = (static fn (array $record, string $today, string $signed_in): array
    => require __DIR__ . '/../../../includes/assessment-preview-data.php')(
      $record,
      $assessments['today'],
      $assessments['signed_in'],
    );
  $record          = array_merge($record, $preview_records[$preview_key]);
}

$client      = $record !== null ? ($assessments['clients'][$record['client_id']] ?? []) : [];
// Purchases and treatment come from the live orders and assessments (includes/dashboard-clients-live.php), not the
// directory seed, so this panel agrees with the client page and the Clients list.
if ($record !== null) {
  $client_live = (static fn (): callable => require __DIR__ . '/../../../includes/dashboard-clients-live.php')();
  $client      = array_merge($client, $client_live($record['client_id']));
}
$client_name = $client['name'] ?? ($record['client_id'] ?? '');
// Client record link, only for clients in the Clients directory (the Workflow List demo clients are not listed).
$client_ids  = array_column(require __DIR__ . '/../../../includes/dashboard-clients-data.php', 'id');
$client_url  = $record !== null && in_array($record['client_id'], $client_ids, true)
  ? client_url($record['client_id'])
  : '';
$doctor_name  = $record !== null ? ($assessments['doctors'][$record['doctor'] ?? '']['name'] ?? '') : '';
$is_mine      = $record !== null && $record['doctor'] === $assessments['signed_in'];
$is_done      = $record !== null && in_array($record['status'], ['reviewed', 'not_suitable'], true);
// Unclaimed: New, or Awaiting Client after the claiming doctor released it.
$is_open      = $record !== null && $record['doctor'] === null
  && in_array($record['status'], ['new', 'awaiting'], true);
// Row view data for Release (can_release) and the "Released by" line. The closure keeps the formatter's setup
// variables ($config, $questions, $today) out of this page's scope.
$release_item = $record !== null
  ? (static fn (array $assessments) => require __DIR__ . '/../../../includes/assessment-item.php')($assessments)($record)
  : ['can_release' => false, 'released' => ''];
$token        = $assessments['token'];
$action_url   = $record !== null ? ($assessments['review_url'])($record['id']) : '';

$page_title       = $record !== null ? $client_name . ' · Assessment' : 'Assessment Not Found';
$page_description = 'Assessment review.';

$page_header = [
  'title'       => $record !== null ? $client_name : 'Assessment Not Found',
  'title_id'    => 'assessment-title',
  'description' => $record !== null
    ? $record['id'] . ' · ' . $record['client_id'] . ' · Submitted ' . assessment_label_date($record['submitted'])
    : 'This assessment is unavailable. Go back to ' . $queue_label . ' and choose another.',
];
if ($record !== null) {
  $page_header['avatar'] = assessment_avatar($record, '64');
}

// Hidden fields shared by the small action forms (claim, demo reply).
$action_form = static function (string $action, array $button) use ($record, $token, $action_url): void {
  ?>
  <form action="<?= e($action_url); ?>" method="post" class="assessment-action">
    <input type="hidden" name="token" value="<?= e($token); ?>">
    <input type="hidden" name="action" value="<?= e($action); ?>">
    <input type="hidden" name="return" value="review">
    <input type="hidden" name="assessment_id" value="<?= e($record['id']); ?>">
    <?php component('button', $button + ['element' => 'button', 'type' => 'submit']); ?>
  </form>
  <?php
};

$answer_items   = [];
$chip_labels    = [];
$about_labels   = [];
$history_items  = [];
$photo_views    = [];
$decision_pad   = [];
$checkins       = [];
$checkin_reviews = [];
$ask_note       = '';
$can_ask        = false;
$notes_card     = [];
$stop_modal     = null;
$headline       = ['title' => '', 'text' => ''];
$timeline_steps = [];
$timeline_items = [];

// Answers as one paragraph (dashboard/assessment-story), templates in includes/assessments-data.php.
$story_templates = $config['story_templates'];

$plan_groups     = [];
$plan_follow_ups = null;
$consultation    = null;
$consult_value   = '';
$renewal_view    = null;
$photo_sets      = [];
$round_items     = [];
$rounds_card     = [];
$round_label     = '';
$previous_name   = '';

// Reuse the follow-up decision handler for this client and return to this assessment after saving.
$follow_ups_state = static function () use ($record, $from_list, $queue_key, $preview_key): array {
  static $state = null;
  $state ??= (static function () use ($record, $from_list, $queue_key, $preview_key): array {
    $follow_up_queue_path        = 'dashboard/assessment/';
    $follow_up_queue_params      = ['id' => $record['id']] + ($from_list ? ['queue' => $queue_key] : []);
    $follow_up_refill_client     = $record['client_id'];
    $follow_up_refill_assessment = $record['id'];
    $follow_up_read_only         = $preview_key !== 'live';

    return require __DIR__ . '/../../../includes/follow-ups-state.php';
  })();

  return $state;
};

// Care plan follow-ups: for each plan product, the latest record of its newest follow-up chain. href opens the
// follow-up queue on the client (search by client ID) in the view that holds their most urgent follow-up.
$load_follow_ups = static function (string $client_id, array $product_ids) use ($follow_ups_state): array {
  $follow_ups = $follow_ups_state();
  $row_item   = (static fn (array $follow_ups) => require __DIR__ . '/../../../includes/follow-up-item.php')($follow_ups);
  $chains     = $follow_ups['chains'][$client_id] ?? [];
  $products   = $follow_ups['products'];
  $items      = [];

  foreach ($product_ids as $product_id) {
    $latest = array_values(array_filter(
      $chains,
      static fn (array $record): bool => $record['product_id'] === $product_id,
    ))[0] ?? null;

    if ($latest === null) {
      $items[] = [
        'id'     => '',
        'name'   => $products[$product_id]['name'] ?? $product_id,
        'detail' => 'No follow-ups for this product yet.',
        'badge'  => [],
      ];
      continue;
    }

    $item    = $row_item($latest);
    $is_open = $latest['outcome'] === '';
    $timing  = $latest['due'] < $follow_ups['today'] ? ['label' => 'Overdue', 'tone' => 'attention']
      : ($latest['due'] === $follow_ups['today'] ? ['label' => 'Due Today', 'tone' => 'info']
        : ['label' => 'Upcoming', 'tone' => 'neutral']);

    $items[] = [
      'id'     => $latest['id'],
      'name'   => $item['product']['name'],
      'detail' => implode(' · ', array_filter([
        'Order ' . $latest['cycle'],
        $is_open ? $item['team']['label'] : $latest['done_by'],
        $is_open ? 'Due ' . $item['due_label'] : follow_up_label_date($latest['done_on']),
        $is_open ? $item['due_hint'] : $item['refill'],
      ], 'strlen')),
      'badge'  => $is_open ? ($item['approval'] !== [] ? $item['approval'] : $timing) : $item['outcome'],
    ];
  }

  $open = array_filter(
    $follow_ups['records'],
    static fn (array $record): bool => $record['client_id'] === $client_id && $record['outcome'] === '',
  );
  $view = $open === [] ? 'completed' : 'upcoming';
  foreach ($open as $record) {
    if ($record['due'] <= $follow_ups['today']) {
      $view = 'action';
    }
  }

  return [
    'items' => $items,
    'href'  => asset_url('dashboard/follow-ups/') . '?' . http_build_query(array_filter([
      'view' => $view === 'action' ? '' : $view,
      'q'    => $client_id,
    ], 'strlen')),
  ];
};

if ($record !== null) {
  // Ask the Client: claiming doctor, In Review only. Rows come back after a rejected submit.
  $can_ask  = $is_mine && $record['status'] === 'in_review';
  // Why Ask is missing, when the signed-in doctor could ask later.
  $ask_note = [
    'new'      => 'Claim this assessment to ask about an answer.',
    'awaiting' => $is_mine ? 'Waiting for the client’s reply. You can ask again once they reply.' : '',
  ][$record['status']] ?? '';
  $ticked   = $can_ask && ($assessments['old']['outcome'] ?? '') === 'ask'
    ? (array) ($assessments['old']['about'] ?? []) : [];

  // One row per chosen option, so each option of a multiple-choice answer can be asked about on its own.
  // Row IDs are "<question ID>:<option value>". A question asked about as a whole (older rounds, plain question
  // ID) marks every row of that question.
  $about_labels = [];

  foreach ($questions as $question_id => $question) {
    if (!array_key_exists($question_id, $record['answers'])) {
      continue;
    }

    $answer_values = (array) $record['answers'][$question_id];
    $answer_meta   = $config['answer_labels'][$question_id] ?? ['short' => $question['title'], 'group' => 'health'];
    $option_labels = assessment_answer_labels($question, $answer_values);

    $about_labels[$question_id] = ['short' => $answer_meta['short'], 'value' => implode(', ', $option_labels)];

    foreach ($answer_values as $position => $answer_value) {
      $row_id = $question_id . ':' . $answer_value;
      $asked  = array_keys(array_filter(
        $record['thread'],
        static fn (array $entry): bool => array_intersect(
          [$row_id, $question_id],
          (array) ($entry['about'] ?? []),
        ) !== [],
      ));

      $about_labels[$row_id]  = ['short' => $answer_meta['short'], 'value' => $option_labels[$position]];
      $answer_items[$row_id] = [
        'id'       => $row_id,
        'group'    => $answer_meta['group'],
        'short'    => $answer_meta['short'],
        'label'    => $question['title'],
        'value'    => $option_labels[$position],
        // Options to check first (flags in includes/assessments-data.php): tooltip text, or '' when not flagged.
        'flag'     => $config['flags'][$row_id] ?? '',
        'asked'    => array_map(static fn (int $index): int => $index + 1, $asked),
        'selected' => in_array($row_id, $ticked, true),
      ];
    }
  }

  // Chip labels for Ask the Client: "Short · option".
  $chip_labels  = array_map(static fn (array $item): string => $item['short'] . ' · ' . $item['value'], $answer_items);
  $client_phone = $client['phone'] ?? '';
  $client_email = $client['email'] ?? '';
  $history_items = [
    [
      'label' => 'Phone',
      'value' => $client_phone,
      'href'  => $client_phone !== '' ? 'tel:' . preg_replace('/[^0-9+]/', '', $client_phone) : '',
    ],
    ['label' => 'Email', 'value' => $client_email, 'href' => $client_email !== '' ? 'mailto:' . $client_email : ''],
    // purchase_date is already a label (live summary).
    [
      'label' => 'Last Purchase',
      'value' => trim(($client['purchase'] ?? '') . ' · ' . ($client['purchase_date'] ?? ''), ' ·'),
    ],
    // Skipped at 0: Last Purchase already reads "No orders yet".
    ['label' => 'Products Purchased', 'value' => ($client['products_purchased'] ?? 0) > 0
      ? (string) $client['products_purchased'] : ''],
    ['label' => 'Clinic Visits', 'value' => (string) ($client['clinic_visits'] ?? '')],
    ['label' => 'Last Visit', 'value' => assessment_label_date($client['last_visit'] ?? '')],
    ['label' => 'Treatment', 'value' => $client['treatment'] ?? ''],
  ];
  $photo_views   = array_slice($config['photo_views'], 0, $record['photos']);
  $photo_sets    = [['label' => '', 'views' => $photo_views]];

  // Renewal or Concern round: the prescription being renewed, the check-in answers, and the previous round's
  // photos to compare.
  $previous_round = end($record['rounds']) ?: null;
  // Header: why a later round opened ("Renewal · Round 2") and who decided the round before it.
  $round_label    = $record['round'] > 1
    ? $config['round_reasons'][$record['round_reason']] . ' · Round ' . $record['round'] : '';
  $previous_name  = $assessments['doctors'][$record['previous_doctor'] ?? '']['name'] ?? '';
  if (in_array($record['round_reason'], ['renewal', 'concern'], true)) {
    $previous_rx  = $record['prescriptions'][$record['renewal_of']] ?? null;
    $source_id    = $record['source_follow_up'];
    $is_renewal   = $record['round_reason'] === 'renewal';
    $renewal_view = [
      'title'         => $config['round_reasons'][$record['round_reason']],
      // No earlier prescription covered the follow-up's product: reviewed like a first prescription.
      'missing_note'  => $is_renewal && $previous_rx === null ? 'No earlier prescription found for '
        . ($assessments['products'][$record['renewal_product']]['name'] ?? 'this product')
        . '. Review it as a new prescription.' : '',
      // The Needs Renewal follow-up that prompted it, in its order-filtered queue.
      'source'        => $source_id === '' ? [] : [
        'id'    => $source_id,
        'order' => $record['source_order'],
        'href'  => asset_url('dashboard/follow-ups/') . '?order=' . rawurlencode($record['source_order']),
      ],
      'prescription'  => $previous_rx === null ? [] : [
        'id'    => $previous_rx['id'],
        'items' => array_map(static fn (array $item): array => [
          'name'   => $assessments['products'][$item['product_id']]['name'] ?? $item['product_id'],
          'detail' => $item['dosage'] . ' ' . $item['supply_days'] . ' days per order.',
        ], $previous_rx['items']),
        'facts' => [
          ['label' => 'Issued', 'value' => assessment_label_date($previous_rx['issued_on'])],
          ['label' => 'Valid Until', 'value' => assessment_label_date($previous_rx['valid_until'])],
          ['label' => 'Orders', 'value' => ($previous_rx['used'] ?? 0) . ' of ' . $previous_rx['refills'] . ' used'],
        ],
      ],
      'checkin'       => array_map(static fn (array $question): array => [
        'label' => $question['title'],
        'value' => implode(', ', assessment_answer_labels($question, $record['checkin'][$question['id']] ?? [])),
      ], $checkin_questions),
      'note'          => $is_renewal ? 'Health was answered again for this renewal. The other answers are from the '
        . 'first quiz.' : '',
      // Concern: what the client wrote, '' when they left it blank.
      'client_note'  => $record['client_note'] ?? '',
      // Photos sent with this check-in; Case Details keeps the previous round's.
      'photos'        => $photo_views,
    ];
  }

  // A Renewal or Concern round shows its photos in the check-in, so Case Details keeps the previous round's.
  // Another later round compares its photos with the previous round's.
  if ($previous_round !== null && $renewal_view !== null) {
    $photo_sets = [[
      'label' => 'Round ' . $previous_round['round'] . ' · ' . assessment_label_date($previous_round['submitted']),
      'views' => array_slice($config['photo_views'], 0, $previous_round['photos']),
    ]];
  } elseif ($previous_round !== null && $record['photos'] > 0) {
    $photo_sets = [
      ['label' => 'Round ' . $record['round'] . ' · ' . assessment_label_date($record['submitted']), 'views' => $photo_views],
      [
        'label' => 'Round ' . $previous_round['round'] . ' · ' . assessment_label_date($previous_round['submitted']),
        'views' => array_slice($config['photo_views'], 0, $previous_round['photos']),
      ],
    ];
  }

  // Earlier rounds, newest first: why each opened, the decision (plan version and parts, or Not Suitable), the
  // deciding doctor and the round's prescription with its status now.
  $round_items = array_map(static function (array $round) use ($record, $assessments, $config): array {
    $round_rx = $record['prescriptions'][$round['prescription_id']] ?? null;
    $plan     = $round['status'] === 'reviewed'
      ? 'Plan v' . $round['plan_version'] . ' · ' . assessment_plan_label($round + ['prescription' => $round_rx], $config)
      : $config['statuses'][$round['status']]['label'];

    return [
      'title'  => 'Round ' . $round['round'] . ' · ' . $config['round_reasons'][$round['round_reason']],
      'meta'   => implode(' · ', array_filter([
        'Submitted ' . assessment_label_date($round['submitted']),
        $round['decided_on'] !== '' ? 'Decided ' . assessment_label_date($round['decided_on']) : '',
        $assessments['doctors'][$round['doctor'] ?? '']['name'] ?? '',
      ])),
      'plan'   => $plan,
      'rx'     => $round_rx === null ? null : [
        'id'     => $round_rx['id'],
        'status' => $config['prescription']['statuses'][
          assessment_prescription_status($round_rx, $assessments['today'])
        ],
      ],
      'message' => $round['message'],
      // The plan in effect while a later round is undecided.
      'current' => $record['status'] !== 'reviewed'
        && (assessment_current_plan($record)['round'] ?? 0) === $round['round'],
    ];
  }, array_reverse($record['rounds']));
  $follow_ups    = $follow_ups_state();
  $checkins      = follow_up_checkins($follow_ups, $record['client_id'], $checkin_questions);
  $refill_notice = $follow_ups['flash'];
  // Each check-in ends with the doctor record it opened. While it is open: Review Refill or Review Check-in opens
  // the queue drawer in place where this assessment can decide it ($follow_ups['can_decide']; the href is the
  // no-JS fallback), otherwise a refill links to its prescription's assessment and a review to the queue. Once
  // a refill is decided: Open in Follow-ups, where the refill link, refill order or renewal link is sent.
  $review_item = (static fn (array $follow_ups) => require __DIR__
    . '/../../../includes/follow-up-item.php')($follow_ups);
  $queue_link  = static fn (array $request, string $product): array => [
    'label'      => 'Open in Follow-ups',
    'href'       => asset_url('dashboard/follow-ups/') . '?order=' . rawurlencode($request['order_id']),
    'size'       => 'small',
    'color'      => 'default',
    'aria_label' => 'Open ' . $product . ' (' . $request['order_id'] . ') in Follow-ups',
  ];
  $checkins    = array_map(static function (array $checkin) use (
    $follow_ups,
    $preview_key,
    $review_item,
    $queue_link,
    &$checkin_reviews
  ): array {
    $request = $checkin['request'];
    if ($request === null) {
      return $checkin;
    }

    if ($request['outcome'] !== '') {
      return $checkin + ['action' => $checkin['kind'] === 'refill'
        ? $queue_link($request, $checkin['product']) : []];
    }

    if ($preview_key !== 'live') {
      return $checkin;
    }

    $item = $review_item($request);
    if (!($follow_ups['can_decide'])($request)) {
      $source_id = $item['prescription']['assessment_id'] ?? '';

      return $checkin + ['action' => $checkin['kind'] === 'refill' && $source_id !== '' ? [
        'label' => 'Review on ' . $source_id,
        'href'  => $item['prescription']['href'],
        'size'  => 'small',
        'color' => 'default',
      ] : $queue_link($request, $checkin['product'])];
    }

    $label                           = $checkin['kind'] === 'refill' ? 'Review Refill' : 'Review Check-in';
    $checkin_reviews[$request['id']] = $item + ['button' => [
      'label'         => $label,
      'href'          => asset_url('dashboard/follow-ups/') . '?' . http_build_query(['q' => $request['id']]
        + ($request['due'] > $follow_ups['today'] ? ['view' => 'upcoming'] : [])),
      'size'          => 'small',
      'color'         => 'default',
      'aria_label'    => $label . ' for ' . $checkin['product'] . ' (' . $request['order_id'] . ')',
      'aria_controls' => $item['drawer_id'],
      'js_hook'       => 'js-component-drawer-open',
    ]];

    return $checkin + ['action' => $checkin_reviews[$request['id']]['button']];
  }, $checkins);

  // Saved care plan parts: the prescription (items with dosage and supply, then status, refills and validity)
  // and the recommended products. Both can be on one plan.
  $prescription = $record['prescription'] ?? null;
  $product_name = static fn (string $id): string => $assessments['products'][$id]['name'] ?? $id;
  $consultation = $record['consultation'] ?? null;
  $plan_groups  = [];
  $stop_modal   = null;

  if ($prescription !== null) {
    $rx_status     = assessment_prescription_status($prescription, $assessments['today']);
    $can_stop      = in_array($rx_status, ['ready', 'active'], true);
    $plan_groups[] = [
      'label' => 'Prescription ' . $prescription['id'],
      'items' => array_map(static fn (array $item): array => [
        'name'   => $product_name($item['product_id']),
        'detail' => $item['dosage'] . ' ' . $item['supply_days'] . ' days per order.',
      ], $prescription['items']),
      'facts' => [
        ['label' => 'Status', 'value' => $config['prescription']['statuses'][$rx_status]['label']],
        ['label' => 'Orders', 'value' => ($prescription['used'] ?? 0) . ' of ' . $prescription['refills'] . ' used'],
        ['label' => 'Valid Until', 'value' => assessment_label_date($prescription['valid_until'])],
        ['label' => 'Stopped', 'value' => $rx_status === 'stopped'
          ? assessment_label_date($prescription['stopped_on']) . ' · '
            . ($assessments['doctors'][$prescription['stopped_by']]['name'] ?? $prescription['stopped_by'])
          : ''],
        ['label' => 'Reason', 'value' => $prescription['stop_reason'] ?? ''],
      ],
      // Any doctor can stop a ready or active prescription from the summary (modal below).
      'stop'  => $can_stop ? [
        'label'         => 'Stop Prescription',
        'element'       => 'button',
        'size'          => 'small',
        'color'         => 'default',
        'class'         => 'assessment-plan-stop',
        'aria_controls' => 'assessment-stop-modal',
        'js_hook'       => 'js-component-modal-open',
      ] : null,
    ];
  }

  // Follow-ups of the plan's products (prescription items, then recommended products) once the plan is issued.
  $plan_product_ids = array_values(array_unique(array_merge(
    $prescription !== null ? array_column($prescription['items'], 'product_id') : [],
    $record['products'],
  )));
  $plan_follow_ups  = $record['status'] === 'reviewed' && $plan_product_ids !== []
    ? $load_follow_ups($record['client_id'], $plan_product_ids) : null;

  // Stop Prescription: no edits after issue, so the doctor stops it with a reason and issues a new plan in a
  // later round. The reason is shown to the client.
  if ($prescription !== null && $can_stop) {
    $stop_reason    = ($assessments['old']['action'] ?? '') === 'stop' ? ($assessments['old']['stop_reason'] ?? '') : '';
    // Open refill requests for this prescription's products close as Needs Renewal on stop; the modal says so.
    $rx_product_ids = array_column($prescription['items'], 'product_id');
    $waiting_count  = count(array_filter(
      $follow_ups_state()['records'],
      static fn (array $entry): bool => $entry['client_id'] === $record['client_id'] && $entry['outcome'] === ''
        && ($entry['request'] ?? '') === 'refill' && in_array($entry['product_id'], $rx_product_ids, true),
    ));
    $waiting_notice = $waiting_count === 0 ? '' : (strtok($client_name, ' ') ?: 'This client') . ' has '
      . $waiting_count . ($waiting_count === 1 ? ' refill request' : ' refill requests')
      . ' waiting for approval. Stopping closes ' . ($waiting_count === 1 ? 'it' : 'them')
      . ' as Needs Renewal, with your reason as the note.';
    $stop_modal     = [
      'id'          => 'assessment-stop-modal',
      'title'       => 'Stop Prescription ' . $prescription['id'],
      'description' => 'The client can’t order refills once it’s stopped. To change the dose, issue a new plan '
        . 'when the client checks in or renews.',
      'content'     => static function () use (
        $record,
        $token,
        $action_url,
        $config,
        $stop_reason,
        $waiting_notice
      ): void {
        if ($waiting_notice !== '') {
          component('alert', [
            'tone'  => 'attention',
            'title' => $waiting_notice,
            'class' => 'assessment-stop-notice mb-4',
          ]);
        }
        ?>
        <form id="assessment-stop-form" action="<?= e($action_url); ?>" method="post" class="assessment-stop-form">
          <input type="hidden" name="token" value="<?= e($token); ?>">
          <input type="hidden" name="action" value="stop">
          <input type="hidden" name="return" value="review">
          <input type="hidden" name="assessment_id" value="<?= e($record['id']); ?>">
          <?php component('forms/field', [
            'id'        => 'assessment-stop-reason',
            'name'      => 'stop_reason',
            'label'     => 'Reason',
            'type'      => 'textarea',
            'rows'      => 3,
            'maxlength' => $config['rules']['text_max'],
            'required'  => true,
            'value'     => $stop_reason,
            'helper'    => 'Why you’re stopping it and what happens next. Shown in the client’s account.',
          ]); ?>
        </form>
        <?php
      },
      'actions'     => static function (): void {
        component('button', [
          'label'   => 'Cancel',
          'element' => 'button',
          'color'   => 'default',
          'class'   => 'assessment-stop-cancel',
          'js_hook' => 'js-component-modal-close',
        ]);
        component('button', [
          'label'   => 'Stop Prescription',
          'element' => 'button',
          'type'    => 'submit',
          'form'    => 'assessment-stop-form',
          'color'   => 'primary',
          'class'   => 'assessment-stop-submit',
        ]);
      },
    ];
  }

  if (($record['products'] ?? []) !== []) {
    $plan_groups[] = [
      'label' => 'Recommended products',
      'items' => array_map(
        static fn (string $id): array => ['name' => $product_name($id), 'detail' => ''],
        $record['products'],
      ),
      'facts' => [],
    ];
  }

  // Consultation: mode, then Pending or the date the outcome was recorded.
  $consult_value = $consultation !== null
    ? $config['consultation']['modes'][$consultation['mode']] . ' · ' . (assessment_consultation_pending($record)
      ? 'Pending' : 'Done ' . assessment_label_date($consultation['done_on']))
    : '';
  // Ask the Client, offered in the pad beside the decisions while the signed-in doctor's case is In Review.
  $ask_form = static function () use ($record, $assessments, $config, $token, $action_url, $chip_labels): void {
    component('dashboard/assessment-ask', [
      'record'   => $record,
      'token'    => $token,
      'action'   => $action_url,
      'old'      => $assessments['old'],
      'text_max' => $config['rules']['text_max'],
      'answers'  => $chip_labels,
    ]);
  };
  // Pad: the one task this state allows. The title names it.
  $pad_title = 'Decision';
  if ($is_open) {
    $pad_title = 'Next Step';
  } elseif ($is_done) {
    $pad_title = $record['status'] === 'reviewed' ? 'Care Plan' : 'Outcome';
  } elseif ($is_mine && $record['status'] === 'awaiting') {
    $pad_title = 'Question Sent';
  }
  $decision_pad = [
    'title'   => $pad_title,
    'actions' => $release_item['can_release'] ? static function (): void {
      component('button', [
        'label'         => 'Release Case',
        'element'       => 'button',
        'size'          => 'small',
        'color'         => 'default',
        'aria_controls' => 'assessment-release',
        'js_hook'       => 'js-component-modal-open',
      ]);
    } : null,
    'content' => static function () use ($record, $config, $assessments, $doctor_name, $is_mine, $is_done,
      $is_open, $release_item, $action_form, $token, $action_url, $plan_groups, $plan_follow_ups, $consultation,
      $consult_value, $ask_form, $checkin_reviews): void {
      if ($is_done) {
        component('facts', [
          'layout' => 'rows',
          'items'  => [
            ['label' => 'Outcome', 'value' => $config['statuses'][$record['status']]['label']],
            ['label' => 'Care Plan', 'value' => $record['status'] === 'reviewed'
              ? assessment_plan_label($record, $config) : ''],
            ['label' => 'Consultation', 'value' => $consult_value],
            ['label' => 'Decided', 'value' => assessment_label_date($record['decided_on'])],
            ['label' => 'Doctor', 'value' => $doctor_name],
          ],
        ]);
        foreach ($plan_groups as $group) {
          ?>
          <div class="assessment-plan-summary mt-4">
            <p class="assessment-plan-summary-label text-xs color-muted"><?= e($group['label']); ?></p>
            <ul class="assessment-plan-summary-list grid gap-2 mt-2" role="list">
              <?php foreach ($group['items'] as $item): ?>
                <li class="assessment-plan-summary-item text-base">
                  <span class="font-medium color-strong"><?= e($item['name']); ?></span>
                  <?php if ($item['detail'] !== ''): ?>
                    <span class="block mt-0.5 text-xs text-pretty color-muted"><?= e($item['detail']); ?></span>
                  <?php endif; ?>
                </li>
              <?php endforeach; ?>
            </ul>
            <?php if ($group['facts'] !== []): ?>
              <?php component('facts', ['layout' => 'rows', 'class' => 'mt-3', 'items' => $group['facts']]); ?>
            <?php endif; ?>
            <?php if (($group['stop'] ?? null) !== null): ?>
              <div class="assessment-plan-summary-actions mt-3">
                <?php component('button', $group['stop']); ?>
              </div>
            <?php endif; ?>
          </div>
          <?php
        }
        if ($plan_follow_ups !== null) {
          ?>
          <div class="assessment-follow-ups mt-4">
            <p class="assessment-follow-ups-label text-xs color-muted">Follow-ups</p>
            <ul class="assessment-follow-ups-list grid gap-3 mt-2" role="list">
              <?php foreach ($plan_follow_ups['items'] as $item): ?>
                <li class="assessment-follow-ups-item flex items-start justify-between gap-2 text-base">
                  <span class="min-w-0">
                    <span class="font-medium color-strong"><?= e($item['name']); ?></span>
                    <span class="block mt-0.5 text-xs text-pretty color-muted"><?= e($item['detail']); ?></span>
                  </span>
                  <?php if ($item['badge'] !== []): ?>
                    <?php component('badge', $item['badge'] + ['class' => 'shrink-0']); ?>
                  <?php endif; ?>
                </li>
                <?php if (isset($checkin_reviews[$item['id']])): ?>
                  <li class="assessment-follow-ups-review -mt-1">
                    <?php component('button', $checkin_reviews[$item['id']]['button']); ?>
                  </li>
                <?php endif; ?>
              <?php endforeach; ?>
            </ul>
            <div class="assessment-follow-ups-actions mt-3">
              <?php component('button', [
                'label' => 'View Follow-ups',
                'href'  => $plan_follow_ups['href'],
                'size'  => 'small',
                'color' => 'default',
              ]); ?>
            </div>
          </div>
          <?php
        }
        $messages = array_filter([
          'Message for client'  => $record['message'],
          'Consultation outcome' => $consultation['message'] ?? '',
        ]);
        foreach ($messages as $message_label => $message_text) {
          ?>
          <div class="assessment-message mt-4 p-3 rounded-lg bg-tone-50">
            <p class="assessment-message-label text-xs color-muted"><?= e($message_label); ?></p>
            <p class="assessment-message-text mt-1 text-base text-pretty whitespace-pre-line color-strong"><?= e($message_text); ?></p>
          </div>
          <?php
        }
        if ($is_mine && assessment_consultation_pending($record)) {
          ?>
          <div class="assessment-outcome grid gap-4 mt-6 pt-6 border-t border-dashed border-tone-300">
            <div class="assessment-outcome-header">
              <h4 class="assessment-outcome-title text-lg font-semibold color-strong">Consultation Outcome</h4>
              <p class="assessment-outcome-text mt-1 text-base text-pretty color-default">
                After the <?= e(strtolower($config['consultation']['modes'][$consultation['mode']])); ?>, record what
                you found. Add a prescription or products if the client needs them.
              </p>
            </div>
            <?php component('dashboard/assessment-decision', [
              'record'      => $record,
              'config'      => $config,
              'products'    => $assessments['products'],
              'old'         => $assessments['old'],
              'token'       => $token,
              'action'      => $action_url,
              'form'        => 'outcome',
              'doctor_name' => $doctor_name,
            ]); ?>
          </div>
          <?php
        }
        return;
      }

      if ($is_open) {
        ?>
        <p class="assessment-decision-text text-base text-pretty color-default">
          <?= $record['status'] === 'awaiting'
            ? 'Not claimed yet. The client hasn’t replied to the last question. Claim it to get their reply and decide.'
            : 'Not claimed yet. Claim it to review and decide.'; ?>
        </p>
        <?php if ($release_item['released'] !== ''): ?>
          <p class="assessment-released mt-1 text-xs color-muted"><?= e($release_item['released']); ?></p>
        <?php endif; ?>
        <div class="assessment-decision-actions mt-4">
          <?php $action_form('claim', ['label' => 'Claim Assessment', 'color' => 'primary']); ?>
        </div>
        <?php
        return;
      }

      if (!$is_mine) {
        ?>
        <p class="assessment-decision-text text-base text-pretty color-default">
          Claimed by <?= e($doctor_name); ?>. Only they can decide on this assessment.
        </p>
        <?php
        return;
      }

      if ($record['status'] === 'awaiting') {
        $last_round = $record['thread'] !== [] ? $record['thread'][count($record['thread']) - 1] : null;
        ?>
        <?php if ($last_round !== null): ?>
          <div class="assessment-waiting p-3 rounded-lg bg-tone-50">
            <p class="assessment-waiting-question text-base text-pretty whitespace-pre-line color-strong">
              <?= e($last_round['question']); ?>
            </p>
            <p class="assessment-waiting-date mt-1 font-mono text-xs tabular-nums color-muted">
              Asked <?= e(assessment_label_date($last_round['asked_on'])); ?>
            </p>
          </div>
        <?php endif; ?>
        <p class="assessment-decision-text mt-4 text-base text-pretty color-default">
          You can decide once the client replies.
        </p>
        <div class="assessment-decision-actions mt-4">
          <?php $action_form('demo_reply', ['label' => 'Add Demo Reply', 'color' => 'default']); ?>
          <p class="assessment-decision-helper mt-2 text-xs text-pretty color-muted">
            Demo only. Stands in for the client’s reply from their account.
          </p>
        </div>
        <?php
        return;
      }

      component('dashboard/assessment-decision', [
        'record'      => $record,
        'config'      => $config,
        'products'    => $assessments['products'],
        'old'         => $assessments['old'],
        'token'       => $token,
        'action'      => $action_url,
        'ask'         => $ask_form,
        'doctor_name' => $doctor_name,
      ]);
    },
  ];
  // Internal notes, collapsed by default; open again when a rejected note comes back for fixing.
  $notes_open  = ($assessments['old']['action'] ?? '') === 'note';
  $notes_count = count($record['notes']);
  $notes_card  = [
    'content_flush' => true,
    'content'       => static function () use (
      $record, $config, $assessments, $is_mine, $token, $action_url, $notes_open, $notes_count
    ): void {
      ?>
      <h3 class="assessment-notes-heading text-lg color-strong">
        <?php component('toggle-collapse', [
          'label'       => 'Internal Notes',
          'controls'    => 'assessment-notes-panel',
          'expanded'    => $notes_open,
          'count_label' => $notes_count > 0 ? $notes_count . ($notes_count === 1 ? ' note' : ' notes') : '',
        ]); ?>
      </h3>
      <div id="assessment-notes-panel"<?= $notes_open ? '' : ' hidden'; ?> class="assessment-notes-panel pt-3">
        <?php component('dashboard/assessment-notes', [
          'notes'    => $record['notes'],
          'doctors'  => $assessments['doctors'],
          'can_add'  => $is_mine,
          'record'   => $record,
          'token'    => $token,
          'action'   => $action_url,
          'old'      => $assessments['old'],
          'text_max' => $config['rules']['text_max'],
        ]); ?>
      </div>
      <?php
    },
  ];
  // Photo placeholders: one tile per view, labelled. Used by the check-in and Case Details.
  $render_photos = static function (array $views): void {
    ?>
    <ul class="assessment-photos grid grid-cols-3 gap-3" role="list">
      <?php foreach ($views as $view): ?>
        <li class="assessment-photo grid gap-2">
          <div class="assessment-photo-frame flex-center aspect-square rounded-lg bg-tone-200 color-muted">
            <?php svg('image-line', 'size-6'); ?>
          </div>
          <p class="assessment-photo-label text-xs color-muted"><?= e($view); ?></p>
        </li>
      <?php endforeach; ?>
    </ul>
    <?php
  };
  $renewal_card = $renewal_view === null ? [] : [
    'title'   => $renewal_view['title'],
    'content' => static function () use ($renewal_view, $render_photos, $record): void {
      ?>
      <div class="assessment-renewal grid gap-6">
        <?php if ($renewal_view['source'] !== []): ?>
          <div class="assessment-renewal-source flex flex-wrap items-center justify-between gap-2">
            <p class="assessment-renewal-source-text text-base text-pretty color-muted">
              Requested from follow-up <?= e($renewal_view['source']['id']); ?>
              on <?= e($renewal_view['source']['order']); ?>.
            </p>
            <?php component('button', [
              'label'      => 'View Follow-up',
              'href'       => $renewal_view['source']['href'],
              'size'       => 'small',
              'color'      => 'default',
              'aria_label' => 'View follow-up ' . $renewal_view['source']['id'],
            ]); ?>
          </div>
        <?php endif; ?>
        <?php if ($renewal_view['missing_note'] !== ''): ?>
          <?php component('alert', [
            'tone'  => 'attention',
            'title' => $renewal_view['missing_note'],
            'class' => 'assessment-renewal-missing',
          ]); ?>
        <?php endif; ?>
        <?php if ($renewal_view['prescription'] !== []): ?>
          <div class="assessment-renewal-prescription grid gap-3 p-4 rounded-lg bg-tone-50">
            <p class="assessment-renewal-id text-base font-medium tabular-nums color-strong">
              Renewing <?= e($renewal_view['prescription']['id']); ?>
            </p>
            <ul class="assessment-renewal-items grid gap-2" role="list">
              <?php foreach ($renewal_view['prescription']['items'] as $item): ?>
                <li class="assessment-renewal-item text-base">
                  <span class="font-medium color-strong"><?= e($item['name']); ?></span>
                  <span class="block mt-0.5 text-xs text-pretty color-muted"><?= e($item['detail']); ?></span>
                </li>
              <?php endforeach; ?>
            </ul>
            <?php component('facts', ['layout' => 'inline', 'items' => $renewal_view['prescription']['facts']]); ?>
          </div>
        <?php endif; ?>
        <?php if ($renewal_view['client_note'] !== ''): ?>
          <div class="assessment-renewal-client-note">
            <p class="assessment-renewal-client-text text-lg/7 text-pretty color-strong max-w-2xl">
              <?= e($renewal_view['client_note']); ?>
            </p>
          </div>
        <?php endif; ?>
        <div class="assessment-renewal-checkin">
          <h4 class="assessment-renewal-title text-base font-medium color-strong">Check-in</h4>
          <?php component('facts', [
            'layout' => 'rows',
            'class'  => 'mt-2',
            'items'  => $renewal_view['checkin'],
          ]); ?>
          <?php if ($renewal_view['photos'] !== []): ?>
            <p class="assessment-photo-set-label mt-4 mb-2 text-xs font-medium color-default">
              Photos · <?= e(assessment_label_date($record['submitted'])); ?>
            </p>
            <?php $render_photos($renewal_view['photos']); ?>
          <?php endif; ?>
        </div>
        <?php if ($renewal_view['note'] !== ''): ?>
          <p class="assessment-renewal-note text-xs text-pretty color-muted"><?= e($renewal_view['note']); ?></p>
        <?php endif; ?>
      </div>
      <?php
    },
  ];
  // Every answer with its full question, collapsed by default (the story above covers the review).
  // Ticking happens in the story, so no checkboxes here.
  $answers_card = [
    'content_flush' => true,
    'content'       => static function () use ($answer_items, $config): void {
      ?>
      <h3 class="assessment-all-answers-heading text-lg color-strong">
        <?php component('toggle-collapse', [
          'label'    => 'All Answers',
          'controls' => 'assessment-all-answers',
          'expanded' => false,
        ]); ?>
      </h3>
      <div id="assessment-all-answers" hidden class="assessment-all-answers-panel pt-3">
        <?php component('dashboard/assessment-answers', [
          'groups'   => $config['answer_groups'],
          'items'    => array_values($answer_items),
          'ask_form' => '',
        ]); ?>
      </div>
      <?php
    },
  ];
  // Profile answers (sex, age), which the story leaves out; the story opens with them.
  $profile_label = implode(', ', array_column(array_filter(
    $answer_items,
    static fn (array $item): bool => $item['group'] === 'profile',
  ), 'value'));
  // Questions and Answers in one card: the conversation first (only when there is one), then the answers as one
  // paragraph with the photos below. The hint says how to ask, or why asking isn't available.
  $story_card = [
    'content' => static function () use (
      $answer_items, $story_templates, $can_ask, $ask_note, $photo_sets, $record, $doctor_name, $about_labels,
      $client_name, $profile_label, $render_photos
    ): void {
      if ($record['thread'] !== []) {
        ?>
        <section class="assessment-questions mb-6 p-6 bg-tone-50 rounded-md"
          aria-labelledby="assessment-questions-title">
          <h3 id="assessment-questions-title" class="hidden assessment-section-title mb-4 text-lg font-medium color-strong">
            Conversation
          </h3>
          <?php component('dashboard/assessment-thread', [
            'thread'       => $record['thread'],
            'doctor_name'  => $doctor_name,
            'client_name'  => $client_name,
            'answers'      => $about_labels,
            'reply_anchor' => 'assessment-reply-latest',
          ]); ?>
        </section>
        <?php
      }
      ?>
      <h3 class="assessment-section-title mb-4 text-lg font-semibold color-strong">Case Details</h3>
      <?php
      component('dashboard/assessment-story', [
        'items'     => array_values($answer_items),
        'templates' => $story_templates,
        'ask_form'  => $can_ask ? 'assessment-ask' : '',
        'hint'      => $can_ask ? 'Tick a phrase to ask the client about it.' : $ask_note,
        'profile'   => $profile_label,
      ]);
      ?>
      <div class="assessment-photo-sets grid gap-6 mt-6">
        <?php foreach ($photo_sets as $set): ?>
          <div class="assessment-photo-set">
            <?php if ($set['label'] !== ''): ?>
              <p class="assessment-photo-set-label mb-2 text-xs font-medium color-default">
                <?= e($set['label']); ?>
              </p>
            <?php endif; ?>
            <?php $render_photos($set['views']); ?>
          </div>
        <?php endforeach; ?>
      </div>
      <p class="assessment-photos-note mt-4 text-xs text-pretty color-muted">
        Photo previews aren’t stored in the demo.
      </p>
      <?php
    },
  ];
  // Client history, collapsed by default; the record link sits inside the panel.
  $history_card = [
    'content_flush' => true,
    'content'       => static function () use ($history_items, $client_url): void {
      ?>
      <h3 class="assessment-history-heading text-lg color-strong">
        <?php component('toggle-collapse', [
          'label'    => 'Client History',
          'controls' => 'assessment-history-panel',
          'expanded' => false,
        ]); ?>
      </h3>
      <div id="assessment-history-panel" hidden class="assessment-history-panel pt-3">
        <?php component('facts', ['layout' => 'grid', 'items' => $history_items]); ?>
        <?php if ($client_url !== ''): ?>
          <div class="assessment-section-actions flex flex-wrap items-center gap-2 mt-4">
            <?php component('button', [
              'label' => 'View Client Record',
              'href'  => $client_url,
              'size'  => 'small',
              'color' => 'default',
            ]); ?>
          </div>
        <?php endif; ?>
      </div>
      <?php
    },
  ];
  // Earlier rounds of this assessment, collapsed by default.
  $rounds_card = $round_items === [] ? [] : [
    'content_flush' => true,
    'content'       => static function () use ($round_items): void {
      ?>
      <h3 class="assessment-rounds-heading text-lg font-semibold color-strong">
        <?php component('toggle-collapse', [
          'label'    => 'Earlier Rounds (' . count($round_items) . ')',
          'controls' => 'assessment-rounds-panel',
          'expanded' => false,
        ]); ?>
      </h3>
      <div id="assessment-rounds-panel" hidden class="assessment-rounds-panel pt-3">
        <ol class="assessment-rounds grid gap-3" role="list">
          <?php foreach ($round_items as $round): ?>
            <li class="assessment-round grid gap-1 p-4 rounded-lg bg-tone-50">
              <div class="assessment-round-header flex flex-wrap items-center gap-2">
                <p class="assessment-round-title text-base font-medium color-strong"><?= e($round['title']); ?></p>
                <?php if ($round['current']): ?>
                  <?php component('badge', ['label' => 'Current Plan', 'tone' => 'positive']); ?>
                <?php endif; ?>
              </div>
              <p class="assessment-round-meta text-xs color-muted"><?= e($round['meta']); ?></p>
              <p class="assessment-round-plan mt-1 text-base color-default"><?= e($round['plan']); ?></p>
              <?php if ($round['rx'] !== null): ?>
                <div class="assessment-round-rx flex flex-wrap items-center gap-2 text-xs tabular-nums color-muted">
                  <?= e($round['rx']['id']); ?>
                  <?php component('badge', $round['rx']['status']); ?>
                </div>
              <?php endif; ?>
              <?php if ($round['message'] !== ''): ?>
                <p class="assessment-round-message mt-1 text-xs text-pretty color-muted"><?= e($round['message']); ?></p>
              <?php endif; ?>
            </li>
          <?php endforeach; ?>
        </ol>
      </div>
      <?php
    },
  ];
  $checkins_card = $checkins === [] && $refill_notice === null ? [] : [
    'title'   => 'Check-ins',
    'content' => static function () use ($checkins, $refill_notice): void {
      ?>
      <div class="assessment-checkin-content grid gap-4">
        <?php if ($refill_notice !== null): ?>
          <?php component('alert', $refill_notice + [
            'role' => $refill_notice['tone'] === 'negative' ? 'alert' : 'status',
          ]); ?>
        <?php endif; ?>
        <?php component('dashboard/assessment-checkins', ['checkins' => $checkins]); ?>
      </div>
      <?php
    },
  ];

  // Content blocks render as plain sections (no card chrome), split by a top divider. Takes the same keys as the
  // card arrays above: title, content, actions, content_flush (the block draws its own toggle heading).
  $render_section = static function (array $section): void {
    $title   = $section['title'] ?? '';
    $flush   = $section['content_flush'] ?? false;
    $actions = $section['actions'] ?? null;
    ?>
    <section class="assessment-section <?= $flush ? 'py-4 first:pt-0' : 'py-6 first:pt-0'; ?> border-t border-tone-200 first:border-0">
      <?php if ($title !== ''): ?>
        <h3 class="assessment-section-title mb-4 text-lg font-semibold color-warning"><?= e($title); ?></h3>
      <?php endif; ?>
      <?php $section['content'](); ?>
      <?php if (is_callable($actions)): ?>
        <div class="assessment-section-actions flex flex-wrap items-center gap-2 mt-4"><?php $actions(); ?></div>
      <?php endif; ?>
    </section>
    <?php
  };

  $show_notes = $record['notes'] !== [] || $is_mine;

  // Header: the assessment and client IDs.
  $page_header['description'] = $record['id'] . ' · ' . $record['client_id'];

  // Case summary. Days count from the session's today; the clinic's waiting days tone the open step.
  $today      = $assessments['today'];
  $first_name = strtok($client_name, ' ') ?: 'The client';
  $waiting    = $config['rules']['waiting_days'];
  $since      = static fn (string $date): int => max(0, assessment_days_between($date, $today));
  $days_label = static fn (int $days): string => $days . ($days === 1 ? ' day' : ' days');
  $ago        = static fn (string $date): string => lcfirst(assessment_days_ago($since($date)));
  $heat_tone  = static function (int $days) use ($waiting): string {
    if ($days >= $waiting['late']) {
      return 'negative';
    }

    return $days >= $waiting['warm'] ? 'attention' : '';
  };
  $open_days  = $since($record['submitted']);
  $flag_count = count(array_filter($answer_items, static fn (array $item): bool => $item['flag'] !== ''));
  $last_round = $record['thread'] !== [] ? $record['thread'][count($record['thread']) - 1] : null;
  $mode_label = $consultation !== null ? ($config['consultation']['modes'][$consultation['mode']] ?? '') : '';
  $is_pending = $consultation !== null && assessment_consultation_pending($record);

  // Headline: what the case needs now, then when and who.
  if ($is_open && $record['status'] === 'awaiting') {
    $headline = [
      'title' => 'Waiting for ' . $first_name . '’s reply. Nobody has claimed it.',
      'text'  => $release_item['released'] !== '' ? $release_item['released'] . '.'
        : 'Asked ' . assessment_label_date($record['asked_on']) . '.',
    ];
  } elseif ($is_open) {
    $headline = [
      'title' => 'Open ' . $days_label($open_days) . ($open_days >= $waiting['late'] ? ', running late' : '')
        . '. Claim it to start the review.',
      'text'  => $release_item['released'] !== '' ? $release_item['released'] . '.'
        : 'Submitted ' . assessment_label_date($record['submitted']) . '. Not claimed yet.',
    ];
  } elseif (!$is_done && !$is_mine) {
    $headline = [
      'title' => 'Claimed by ' . $doctor_name . '. Only they can decide.',
      'text'  => 'Claimed ' . assessment_label_date($record['claimed_on']) . ' · open ' . $days_label($open_days) . '.',
    ];
  } elseif ($record['status'] === 'awaiting') {
    $headline = [
      'title' => 'Waiting for ' . $first_name . '’s reply.',
      'text'  => 'Asked ' . $ago($record['asked_on']) . '. The case comes back to you when they reply.',
    ];
  } elseif ($record['status'] === 'in_review' && $record['replied'] && ($last_round['replied_on'] ?? '') !== '') {
    $headline = [
      'title' => $first_name . ' replied ' . $ago($last_round['replied_on']) . '. Read the reply, then decide.',
      'text'  => 'Open ' . $days_label($open_days) . ' since submitted.',
    ];
  } elseif ($record['status'] === 'in_review') {
    $headline = [
      'title' => 'Yours to decide.' . ($flag_count > 0
        ? ' ' . $flag_count . ($flag_count === 1 ? ' answer' : ' answers') . ' to check first.' : ''),
      'text'  => 'Claimed ' . assessment_label_date($record['claimed_on']) . ' · open ' . $days_label($open_days) . '.',
    ];
  } elseif ($record['status'] === 'not_suitable') {
    $headline = [
      'title' => 'Not suitable for online care. ' . $first_name . ' is referred to the clinic.',
      'text'  => 'Decided ' . assessment_label_date($record['decided_on']) . ' by ' . $doctor_name . '.',
    ];
  } elseif ($is_pending) {
    $headline = [
      'title' => $mode_label . ' pending. ' . ($is_mine
        ? 'Record what you found once ' . $first_name . ' is seen.'
        : $doctor_name . ' records the outcome.'),
      'text'  => 'Plan sent ' . assessment_label_date($record['decided_on']) . ' · ' . $ago($record['decided_on']) . '.',
    ];
  } elseif ($consultation !== null) {
    $headline = [
      'title' => 'Outcome saved. The plan is in ' . $first_name . '’s account.',
      'text'  => $mode_label . ' outcome ' . assessment_label_date($consultation['done_on']) . ' · ' . $doctor_name . '.',
    ];
  } else {
    $headline = [
      'title' => 'The plan is in ' . $first_name . '’s account.',
      'text'  => 'Decided ' . assessment_label_date($record['decided_on']) . ' by ' . $doctor_name . '.',
    ];
  }

  // Timeline: recorded steps in date order (ties keep this order), then the step the case waits for now.
  $doctor_of = static fn (?string $id): string => $assessments['doctors'][$id ?? '']['name'] ?? '';
  $events    = [['label' => 'Submitted', 'date' => $record['submitted'], 'meta' => '']];

  if ($record['claimed_on'] !== '') {
    $events[] = ['label' => 'Claimed', 'date' => $record['claimed_on'], 'meta' => $doctor_name];
  }
  if (($record['released_on'] ?? '') !== '') {
    $events[] = ['label' => 'Released', 'date' => $record['released_on'], 'meta' => $doctor_of($record['released_by'])];
  }
  foreach ($record['thread'] as $round_index => $round) {
    $events[] = ['label' => 'Asked Client', 'date' => $round['asked_on'], 'meta' => 'Q' . ($round_index + 1)];
    if ($round['replied_on'] !== '') {
      $events[] = ['label' => 'Client Replied', 'date' => $round['replied_on'], 'meta' => 'Q' . ($round_index + 1)];
    }
  }
  if ($record['decided_on'] !== '') {
    $events[] = $record['status'] === 'not_suitable'
      ? ['label' => 'Not Suitable', 'date' => $record['decided_on'], 'meta' => 'Referred to clinic']
      : ['label' => 'Care Plan', 'date' => $record['decided_on'], 'meta' => assessment_plan_label($record, $config)];
  }
  if ($consultation !== null && ($consultation['done_on'] ?? '') !== '') {
    $events[] = ['label' => $mode_label . ' Outcome', 'date' => $consultation['done_on'], 'meta' => ''];
  }
  if (($prescription['stopped_on'] ?? '') !== '') {
    $events[] = [
      'label' => 'Prescription Stopped',
      'date'  => $prescription['stopped_on'],
      'meta'  => $doctor_of($prescription['stopped_by'] ?? null),
    ];
  }

  $event_order = array_keys($events);
  array_multisort(array_column($events, 'date'), SORT_ASC, $event_order, SORT_ASC, $events);

  $open_step = null;
  if ($record['status'] === 'new') {
    $open_step = ['label' => 'Claim', 'meta' => 'Open ' . $days_label($open_days), 'tone' => $heat_tone($open_days)];
  } elseif ($record['status'] === 'in_review') {
    $open_step = ['label' => 'Decision', 'meta' => 'Open ' . $days_label($open_days), 'tone' => $heat_tone($open_days)];
  } elseif ($record['status'] === 'awaiting') {
    $asked_days = $since($record['asked_on']);
    $open_step  = [
      'label' => 'Client Reply',
      'meta'  => 'Waiting ' . $days_label($asked_days),
      'tone'  => $heat_tone($asked_days),
    ];
  } elseif ($is_pending) {
    $open_step = [
      'label' => $mode_label . ' Outcome',
      'meta'  => 'Pending ' . $days_label($since($record['decided_on'])),
      'tone'  => '',
    ];
  }

  $gap_label = static function (string $from, string $to): string {
    $days = assessment_days_between($from, $to);

    return $days <= 0 ? 'Same day' : '+' . $days . 'd';
  };
  $step_dates = array_merge(array_column($events, 'date'), $open_step !== null ? [$today] : []);
  foreach ($events as $index => $event) {
    $timeline_steps[] = [
      'label' => $event['label'],
      'date'  => assessment_label_date($event['date']),
      'meta'  => $event['meta'],
      'gap'   => isset($step_dates[$index + 1]) ? $gap_label($event['date'], $step_dates[$index + 1]) : '',
    ];
  }
  if ($open_step !== null) {
    $timeline_steps[] = $open_step + ['date' => 'Today', 'gap' => '', 'open' => true];
  }
  // Compact timeline in the pad: each step's date and meta; the gap to the next step sits on the line.
  foreach ($timeline_steps as $step) {
    $timeline_items[] = [
      'title' => $step['label'],
      'text'  => implode(' · ', array_filter([$step['date'], $step['meta'] ?? ''], 'strlen')),
      'gap'   => $step['gap'],
      'done'  => empty($step['open']),
    ];
  }
}
?>
<section class="assessment assessment-review px-4 py-6 md:p-6 lg:grid lg:grid-cols-[minmax(0,1fr)_26rem]
  lg:grid-rows-[repeat(3,auto)_1fr] lg:min-h-dvh lg:py-0 lg:pl-0" aria-labelledby="assessment-title">
  <?php // Content column surface: white, runs to the sidebar edge, border on the pad side. ?>
  <div class="assessment-content-surface hidden lg:block lg:col-start-1 lg:row-start-1 lg:row-span-4
    border-r border-tone-200" aria-hidden="true"></div>
  <div class="assessment-top lg:col-start-1 lg:row-start-1 lg:px-6 lg:pt-6">
    <a href="<?= e($assessments['queue_url']); ?>" class="assessment-back link inline-block mb-4 text-base font-medium">
      Back to <?= e($queue_label); ?>
    </a>
    <?php if ($record !== null): ?>
      <div class="assessment-badges flex flex-wrap items-center gap-2 mb-3">
        <?php component('badge', $config['statuses'][$record['status']]); ?>
        <?php if ($round_label !== ''): ?>
          <?php component('badge', ['label' => $round_label, 'tone' => 'info']); ?>
        <?php endif; ?>
        <?php if ($record['replied']): ?>
          <?php component('badge', ['label' => 'Client Replied', 'tone' => 'info', 'variant' => 'solid']); ?>
          <a href="#assessment-reply-latest"
            class="assessment-reply-link link inline-flex items-center min-h-8 text-xs font-medium">Read reply</a>
        <?php endif; ?>
        <?php if ($doctor_name !== ''): ?>
          <span class="assessment-owner text-xs color-muted">
            <?= e(($is_done ? 'Decided by ' : ($is_mine ? 'Claimed by you · ' : 'Claimed by ')) . $doctor_name); ?>
          </span>
        <?php elseif ($previous_name !== ''): ?>
          <span class="assessment-previous text-xs color-muted">Last reviewed by <?= e($previous_name); ?></span>
        <?php endif; ?>
      </div>
    <?php endif; ?>

    <?php if ($record !== null): ?>
      <?php component('dashboard/assessment-release', [
        'id'         => 'assessment-release',
        'item'       => $release_item,
        'token'      => $token,
        'action_url' => $action_url,
        'return'     => 'review',
      ]); ?>

      <?php if ($assessments['flash'] !== null): ?>
        <?php component('alert', [
          'tone'  => $assessments['flash']['tone'],
          'title' => $assessments['flash']['title'],
          'role'  => $assessments['flash']['tone'] === 'negative' ? 'alert' : 'status',
          'class' => 'assessment-notice mt-6',
        ]); ?>
      <?php endif; ?>
    <?php endif; ?>
  </div>

  <?php if ($record !== null): ?>
    <div class="assessment-main lg:col-start-1 lg:row-start-2 lg:px-6">
      <?php if ($renewal_card !== []): ?>
        <?php $render_section($renewal_card); ?>
      <?php endif; ?>
      <?php if ($checkins_card !== []): ?>
        <?php $render_section($checkins_card); ?>
      <?php endif; ?>
      <?php $render_section($story_card); ?>
    </div>

    <aside class="assessment-pad py-6 border-t border-tone-200 lg:col-start-2 lg:row-start-1 lg:row-span-4 lg:pl-6
      lg:border-t-0" aria-labelledby="assessment-pad-title">
      <h2 id="assessment-pad-title" class="assessment-pad-title text-lg font-medium color-strong">
        <?= e($decision_pad['title']); ?>
      </h2>
      <div class="assessment-pad-content mt-6"><?php $decision_pad['content'](); ?></div>
      <?php if (is_callable($decision_pad['actions'])): ?>
        <div class="assessment-pad-actions flex flex-wrap items-center gap-2 mt-6 pt-6 border-t border-tone-200">
          <?php $decision_pad['actions'](); ?>
        </div>
      <?php endif; ?>

      <div class="assessment-summary mt-8 pt-6 border-t border-tone-200">
        <p class="assessment-headline text-lg font-medium text-balance color-strong"><?= e($headline['title']); ?></p>
        <p class="assessment-headline-text mt-1 text-base text-pretty color-default"><?= e($headline['text']); ?></p>
        <?php component('timeline', [
          'items' => $timeline_items,
          'size'  => 'compact',
          'class' => 'assessment-timeline mt-6',
        ]); ?>
      </div>
    </aside>

    <div class="assessment-details lg:col-start-1 lg:row-start-3 lg:px-6 lg:pb-6">
      <?php if ($rounds_card !== []): ?>
        <?php $render_section($rounds_card); ?>
      <?php endif; ?>
      <?php $render_section($history_card); ?>
      <?php if ($show_notes): ?>
        <?php $render_section($notes_card); ?>
      <?php endif; ?>
      <?php $render_section($answers_card); ?>
    </div>

    <?php foreach ($checkin_reviews as $item): ?>
      <?php component('dashboard/queue-drawer', ['item' => $item, 'follow_ups' => $follow_ups]); ?>
    <?php endforeach; ?>

    <?php if ($stop_modal !== null): ?>
      <?php component('modal', $stop_modal); ?>
    <?php endif; ?>
  <?php endif; ?>
</section>

<?php if ($record !== null): ?>
  <?php component('preview-switcher', ['group' => 'assessment']); ?>
<?php endif; ?>
