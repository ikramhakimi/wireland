<?php

/**
 * Page: Account overview (simplified)
 * Purpose: Where clients land. Assessment first, then one card per product order: delivery, the WhatsApp
 *          follow-up, a once-only self check-in, the doctor's summary and the next refill.
 * Structure: Assessment states (new, pending, needs_info, plan_ready) render the full version's page
 *            (views/pages/account/full.php) unchanged. From the first order on: account layout; greeting; flash;
 *            active cards (latest order per product: 4-stage tracker, status, delivery timeline or supply,
 *            doctor summary, facts, actions); past orders (older orders and stopped products) as muted cards below, always shown.
 * Data: includes/follow-ups-state.php (session demo follow-ups shared with /dashboard/follow-ups),
 *       includes/account-data.php (client, nav; mapped to its on_treatment data). Sample client CL-2001.
 * Preview: the 'overview' group in includes/preview-states.php. 'live' (default) reads the session; the
 *          other follow-up states show a fixed sample with two archived past orders. care_* states show a client
 *          without an assessment: care product cards, the assessment offer on top, and on the card after a
 *          check-in with little progress or a doctor handover.
 * Combined: care_shipped_pending, care_shipped_needs_info, care_done_plan_ready show the assessment status
 *           (account/assessment-status) above a "Your orders" heading and the cards.
 * Full version: /account/full (internal reference, not in the nav).
 */

$preview = preview_state('overview');

if (in_array($preview, ['new', 'pending', 'needs_info', 'plan_ready'], true)) {
  $account_preview_state  = $preview;
  $overview_preview_group = 'overview';
  require __DIR__ . '/account/full.php';
  return;
}

$page_title       = 'My Account | RR HairClinic';
$page_description = 'Track your hair treatment, follow-ups and refills.';
$page_current     = 'account';

// Care buyer who then sends an assessment: assessment status on top (account/assessment-status, data from the
// full version in embed mode), their orders below. preview state => [assessment state, card sample].
$combined_states = [
  'care_shipped_pending'    => ['pending', 'care_shipped'],
  'care_shipped_needs_info' => ['needs_info', 'care_shipped'],
  'care_done_plan_ready'    => ['plan_ready', 'care_done'],
];
$status_view = null;
$mode_title  = '';

// Live: the client's latest assessment from the dashboard session shows above their orders, in the same
// combined layout. Read in its own scope so the state file's variables stay out of this page.
if ($preview === 'live') {
  $account_live_assessment = (static function (): ?array {
    $assessments = require __DIR__ . '/../../includes/assessments-state.php';
    $config      = $assessments['config'];
    $own         = array_filter(
      $assessments['records'],
      static fn (array $record): bool => $record['client_id'] === $config['account_client'],
    );

    if ($own === []) {
      return null;
    }

    // Newest first; a renewal sent today sorts above an assessment from the same day by its higher ID.
    usort(
      $own,
      static fn (array $a, array $b): int => [$b['submitted'], $b['id']] <=> [$a['submitted'], $a['id']],
    );
    $record   = $own[0];
    $question = end($record['thread']) ?: [];
    // The client's own answer a doctor question is about (ticked in the dashboard); '' if general.
    // "<question ID>:<option>" is one chosen option; a plain question ID is the whole answer.
    $answer_of = static function (string $about) use ($assessments, $record): string {
      [$question_id, $option] = array_pad(explode(':', $about, 2), 2, null);
      $question               = $assessments['questions'][$question_id] ?? null;

      if ($question === null) {
        return '';
      }

      return implode(', ', assessment_answer_labels($question, $option ?? ($record['answers'][$question_id] ?? [])));
    };
    // Questions in one round, one bubble each. Rounds saved before items existed have one question;
    // about: the client's answers the question refers to (one ID or a list).
    $items_of  = static fn (array $round): array => array_map(static fn (array $item): array => [
      'about' => array_values(array_filter(array_map($answer_of, (array) ($item['about'] ?? [])))),
      'text'  => $item['text'],
      'photo' => !empty($item['photo']),
    ], $round['items'] ?? [['about' => (array) ($round['about'] ?? []), 'text' => $round['question']]]);
    // The doctor's plan products: prescription items or recommended products. Sample products only for plans
    // saved without items.
    $samples  = [
      'prescription' => ['PR-006', 'PR-002'],
      'basic'        => $quiz_default_products ?? ['PR-005', 'PR-004'],
      'consultation' => [],
    ];
    // A stopped prescription leaves the plan: its items can't be ordered, the recommended products stay.
    $rx       = $record['prescription'];
    $stopped  = $rx !== null && assessment_prescription_status($rx, $assessments['today']) === 'stopped';
    $saved    = array_values(array_unique(array_merge(
      $rx !== null && !$stopped ? array_column($rx['items'], 'product_id') : [],
      $record['products'],
    )));
    $products = $saved !== [] || $stopped ? [$record['decision'] => $saved] + $samples : $samples;
    // A consultation the client still has to book (Clinic Visit or Video Call); its outcome replaces the note.
    $consult  = $record['consultation'] ?? null;
    $is_done  = ($consult['status'] ?? '') === 'done';

    return [
      'id'             => $record['id'],
      'status'         => [
        'new'          => 'pending',
        'in_review'    => 'pending',
        'awaiting'     => 'needs_info',
        'reviewed'     => 'plan_ready',
        'not_suitable' => 'not_suitable',
      ][$record['status']],
      'submitted_on'   => assessment_label_date($record['submitted']),
      'decided_on'     => assessment_label_date($record['decided_on']),
      'doctor'         => $assessments['doctors'][$record['doctor'] ?? '']['name'] ?? '',
      'asked_at'       => assessment_label_date($question['asked_on'] ?? ''),
      'message'        => $record['status'] === 'awaiting' ? ($question['question'] ?? '') : $record['message'],
      'message_items'  => $record['status'] === 'awaiting' && $question !== [] ? $items_of($question) : [],
      'plan'           => [
        'product_ids' => $products[$record['decision']] ?? [],
        'note'        => $is_done ? $consult['message'] : $record['message'],
      ],
      'consultation'   => $consult !== null && !$is_done ? [
        'label' => 'Book a ' . $config['consultation']['modes'][$consult['mode']],
        'text'  => $config['consultation']['whatsapp'][$consult['mode']],
      ] : null,
      // Stopped prescription: ID, date and the doctor's reason; renew_url while a renewal can be sent.
      'stopped'        => $stopped ? [
        'id'        => $rx['id'],
        'date'      => assessment_label_date($rx['stopped_on']),
        'reason'    => $rx['stop_reason'],
        'renew_url' => $assessments['renewal']['can_start'] ? $assessments['renewal']['url'] : '',
      ] : null,
      'answers'        => array_map(static fn ($answer): array => (array) $answer, $record['answers']),
      'flags'          => [],
      'follow_ups'     => [],
      // Answered rounds, oldest first. The open question (Awaiting Client) is 'message' instead.
      'thread_history' => array_values(array_map(static fn (array $round): array => [
        'question'   => $round['question'],
        'items'      => $items_of($round),
        'asked_at'   => assessment_label_date($round['asked_on']),
        'reply'      => $round['reply'],
        'replied_at' => assessment_label_date($round['replied_on']),
        'photos'     => $round['reply_photos'] ?? 0,
      ], array_filter(
        $record['thread'],
        static fn (array $round): bool => $round['reply'] !== '' || ($round['reply_photos'] ?? 0) > 0,
      ))),
      'reply_url'      => asset_url('account/'),
      'reply_token'    => $assessments['token'],
    ];
  })();

  if ($account_live_assessment !== null) {
    // account-data.php has no not_suitable sample; build on pending and let the live status replace it.
    $live_status = $account_live_assessment['status'];
    $combined_states['live'] = [$live_status === 'not_suitable' ? 'pending' : $live_status, 'live'];
  }
}

if (isset($combined_states[$preview])) {
  [$account_preview_state, $card_state] = $combined_states[$preview];
  $account_embed = true;
  require __DIR__ . '/account/full.php';
  $mode_title = $mode_titles[$mode];
  $preview    = $card_state;
  unset($account_embed);
}

// Care-product states: a client who bought care products without an assessment (account data maps to 'new').
$is_care_preview = strpos($preview, 'care_') === 0;
$account_preview_state ??= $is_care_preview ? 'new' : 'on_treatment';
require __DIR__ . '/../../includes/assessment-quiz-data.php';
$account    = require __DIR__ . '/../../includes/account-data.php';
$follow_ups = require __DIR__ . '/../../includes/follow-ups-state.php';
$client_id  = 'CL-2001';
$today      = $follow_ups['today'];
$rules      = $follow_ups['config']['rules'];

// Preview states: one fixed sample product per state; 'live' reads the session chains.
$sample      = static fn (array $changes): array => array_merge([
  'id'            => 'FU-PREVIEW',
  'client_id'     => $client_id,
  'order_id'      => 'OD-10531',
  'product_id'    => 'PR-006',
  'journey_start' => follow_up_date($today, -83),
  'delivered'     => follow_up_date($today, -23),
  'cycle'         => 3,
  'attempt'       => 1,
  'team'          => 'ops',
  'due'           => $today,
  'outcome'       => '',
  'refill'        => '',
  'summary'       => '',
  'done_on'       => '',
  'source'        => '',
  'delivery'      => null,
], $changes);
// Order on its way: no delivery date or follow-up yet. status: packed | shipped.
$in_transit  = static fn (string $status): array => [
  'delivered' => '',
  'due'       => '',
  'delivery'  => [
    'status'   => $status,
    'placed'   => follow_up_date($today, -1),
    'shipped'  => $status === 'shipped' ? $today : '',
    'arriving' => follow_up_date($today, 2),
    'courier'  => 'J&T Express',
    'tracking' => $status === 'shipped' ? 'JT6012349876' : '',
  ],
];
$doctor_note = 'Shedding in month 3 is expected. Keep applying twice a day, and tell us if the itch comes back.';
// Older orders of the sample product, shown under Past orders.
$past_samples = [
  $sample([
    'order_id'  => 'OD-09980',
    'delivered' => follow_up_date($today, -83),
    'cycle'     => 1,
    'outcome'   => 'ok',
    'refill'    => 'yes',
    'done_on'   => follow_up_date($today, -60),
  ]),
  $sample([
    'order_id'  => 'OD-10240',
    'delivered' => follow_up_date($today, -53),
    'cycle'     => 2,
    'outcome'   => 'ok',
    'refill'    => 'yes',
    'done_on'   => follow_up_date($today, -30),
    'summary'   => 'Your scalp looks healthy. Keep applying twice a day.',
  ]),
];
$samples     = [
  'packed'     => [$sample($in_transit('packed'))],
  'shipped'    => [$sample($in_transit('shipped'))],
  'upcoming'   => [$sample(['delivered' => follow_up_date($today, -16), 'due' => follow_up_date($today, 7)])],
  'contacting' => [$sample([])],
  'retrying'   => [$sample(['attempt' => 2, 'due' => follow_up_date($today, 1)])],
  'doctor'     => [$sample(['team' => 'doctor', 'due' => follow_up_date($today, 13), 'summary' => $doctor_note])],
  'done'       => [$sample(['outcome' => 'ok', 'refill' => 'yes', 'done_on' => $today, 'summary' => $doctor_note])],
  'done_care'  => [$sample([
    'product_id'    => 'PR-002',
    'journey_start' => follow_up_date($today, -25),
    'delivered'     => follow_up_date($today, -25),
    'cycle'         => 1,
    'outcome'       => 'ok',
    'refill'        => 'later',
    'done_on'       => follow_up_date($today, -2),
  ])],
  'closed'     => [$sample(['attempt' => 3, 'outcome' => 'no_response', 'done_on' => $today])],
  'renewal'    => [$sample([
    'team'    => 'doctor',
    'request' => 'refill',
    'outcome' => 'renewal',
    'done_on' => $today,
    'summary' => $follow_ups['config']['outcomes']['renewal']['summary'],
  ])],
  'stopped'    => [$sample(['outcome' => 'ok', 'refill' => 'stop', 'done_on' => $today])],
];
// No assessment: the same loop with a care product (first order, no prescription).
$care          = static fn (array $changes): array => $sample(array_merge([
  'order_id'      => 'OD-10560',
  'product_id'    => 'PR-002',
  'journey_start' => follow_up_date($today, -23),
  'delivered'     => follow_up_date($today, -23),
  'cycle'         => 1,
], $changes));
$care_transit  = static fn (string $status): array => array_merge($in_transit($status), [
  'journey_start' => follow_up_date($today, 2),
]);
$samples      += [
  'care_shipped'    => [$care($care_transit('shipped'))],
  'care_upcoming'   => [$care(['delivered' => follow_up_date($today, -16), 'due' => follow_up_date($today, 7)])],
  'care_contacting' => [$care([])],
  'care_doctor'     => [$care(['team' => 'doctor', 'source' => '', 'parent_id' => ''])],
  'care_done'       => [$care(['outcome' => 'ok', 'refill' => 'later', 'done_on' => $today, 'source' => 'self',
    'suggest' => true])],
];
$chains = isset($samples[$preview])
  ? array_merge($samples[$preview], $preview === 'done_care' || $is_care_preview ? [] : $past_samples)
  : ($follow_ups['chains'][$client_id] ?? []);

// Assessment offer: always shown below the cards while the client has no assessment (not dismissible).
// Same parts as the full version's 'new' state under a section heading: How it works steps, start button,
// inline facts.
$has_assessment   = $account['assessments'] !== [];
$review_time      = $account['assessment']['review_time'];
$assessment_offer = $has_assessment ? [] : [
  'steps'   => [
    ['title' => 'Answer a few questions', 'text' => 'About your hair, scalp and health. It takes about 3 minutes.'],
    ['title' => 'A doctor reviews them', 'text' => 'Usually within ' . $review_time . '. No clinic visit needed.'],
    ['title' => 'Get your plan', 'text' => 'Treatment that suits you, delivered to your door.'],
  ],
  'button'  => [
    'label' => 'Start Your Assessment',
    'href'  => $quiz_routes['start'],
    'size'  => 'large',
    'color' => 'primary',
    'class' => 'account-start w-full sm:w-auto',
  ],
  'facts'   => [
    ['label' => 'Takes', 'value' => 'About 3 minutes'],
    ['label' => 'Doctor review', 'value' => 'Within ' . $review_time],
    ['label' => 'Cost', 'value' => 'Free to start'],
  ],
];

// Popular everyday care under the offer (same section as the full version's 'new' state), server-rendered from
// the quiz defaults and leaving out products the client already has.
$bought_ids    = array_column($chains, 'product_id');
$popular_cards = $has_assessment ? [] : array_values(array_map(
  static fn (array $item): array => [
    'name'       => $item['name'],
    'href'       => asset_url('product/?id=' . rawurlencode($item['id'])),
    'pill'       => $item['category'] ?? '',
    'price'      => $item['price'],
    'base_price' => $item['base_price'] ?? 0,
  ],
  array_filter(array_map(
    static fn (string $id): ?array => in_array($id, $bought_ids, true) ? null : ($follow_ups['products'][$id] ?? null),
    $quiz_default_products,
  )),
));

// Active: the latest order of each product, unless stopped. Archived: older orders and stopped products.
$latest_cycle = [];
foreach ($chains as $chain) {
  $latest_cycle[$chain['product_id']] = max($latest_cycle[$chain['product_id']] ?? 0, $chain['cycle']);
}
$is_archived = static fn (array $chain): bool => $chain['cycle'] < $latest_cycle[$chain['product_id']]
  || ($chain['outcome'] === 'ok' && $chain['refill'] === 'stop');
$active      = array_values(array_filter($chains, static fn (array $chain): bool => !$is_archived($chain)));
$archived    = array_values(array_filter($chains, $is_archived));
usort(
  $archived,
  static fn (array $a, array $b): int => [$a['product_id'], $b['cycle']] <=> [$b['product_id'], $a['cycle']],
);

// Refill request closed as Needs Renewal: Renew Prescription while a renewal can be sent, then a note while the
// doctor reviews it. The 'renewal' preview always offers it. Read in its own scope so the state file's variables
// stay out of this page.
$renewal_state = $preview === 'renewal'
  ? null
  : (static fn (): array => require __DIR__ . '/../../includes/assessments-state.php')();
// Renewal for one chain: started from its Needs Renewal follow-up, so the doctor sees which product and order it
// came from.
$renewal_of    = static function (array $record) use ($renewal_state): array {
  return $renewal_state === null
    ? ['can_start' => true, 'is_open' => false, 'url' => asset_url('account/renewal')]
    : ($renewal_state['renewal_for'])($record['id']);
};
// Concern check-in (live only, the session client): Tell Your Doctor once their assessment has a decision, or a
// note while a Concern is with the doctor. [] hides the callout.
$concern       = $preview === 'live' && $renewal_state !== null ? $renewal_state['concern'] : null;
$concern_entry = $concern === null || (!$concern['can_start'] && !$concern['is_open']) ? [] : [
  'text'   => $concern['is_open']
    ? 'Your doctor is reviewing what you sent. They’ll message you on WhatsApp, usually within 24 hours.'
    : 'Side effects, more shedding or no change? Tell your doctor and they’ll review your treatment.',
  'button' => $concern['can_start'] ? [
    'label' => 'Tell Your Doctor',
    'href'  => $concern['url'],
    'color' => 'default',
    'class' => 'account-concern-button w-full sm:w-auto',
  ] : null,
];
$renewal_text  = static fn (array $renewal): string => $renewal['is_open']
  ? 'Thanks for sending your renewal. Your doctor will review it and message you on WhatsApp.'
  : ($renewal['can_start']
    ? 'Your doctor needs to review your treatment before another order. Renewing takes a few minutes: '
      . '4 questions and 3 photos.'
    : 'Your doctor has reviewed your renewal. See your plan for what to order next.');

$clinic_whatsapp = 'https://wa.me/601116741858?text=';
$statuses        = [
  'packed'      => ['label' => 'Preparing your order', 'icon' => 'box-3-line', 'tone' => 'neutral'],
  'shipped'     => ['label' => 'On the way', 'icon' => 'box-3-line', 'tone' => 'info'],
  'upcoming'    => ['label' => 'Follow-up soon', 'icon' => 'calendar-line', 'tone' => 'neutral'],
  'contacting'  => ['label' => 'Follow-up today', 'icon' => 'whatsapp-line', 'tone' => 'info'],
  'retrying'    => ['label' => 'Waiting for your reply', 'icon' => 'whatsapp-line', 'tone' => 'attention'],
  'doctor'      => ['label' => 'With your doctor', 'icon' => 'shield-check-line', 'tone' => 'info'],
  'done'        => ['label' => 'Follow-up done', 'icon' => 'checkbox-circle-line', 'tone' => 'positive'],
  'unreachable' => ['label' => 'Follow-up closed', 'icon' => 'time-line', 'tone' => 'neutral'],
  'stopped'     => ['label' => 'Stopped', 'icon' => 'time-line', 'tone' => 'neutral'],
  'renewal'     => ['label' => 'Renew your prescription', 'icon' => 'loop-right-line', 'tone' => 'attention'],
];

// Client-facing status of a product, from the latest record of its follow-up chain.
$status_key = static function (array $record) use ($today, $rules): string {
  if (($record['delivery'] ?? null) !== null) {
    return $record['delivery']['status'];
  }
  if ($record['outcome'] === '') {
    if ($record['team'] === 'doctor') {
      return 'doctor';
    }
    if ($record['attempt'] > 1) {
      return 'retrying';
    }

    return $record['due'] > $today ? 'upcoming' : 'contacting';
  }
  if ($record['outcome'] === 'no_response') {
    return 'unreachable';
  }

  if ($record['outcome'] === 'renewal') {
    return 'renewal';
  }

  return $record['refill'] === 'stop' ? 'stopped' : 'done';
};
$status_text = static function (string $status, array $record) use ($renewal_text, $renewal_of): string {
  $delivery = $record['delivery'] ?? [];
  $texts    = [
    'packed'      => 'We’re packing your order. You’ll get tracking details once it ships.',
    'shipped'     => 'Arriving ' . follow_up_label_date($delivery['arriving'] ?? $record['due']) . ' by '
      . ($delivery['courier'] ?? '') . '. After it arrives, we’ll message you on WhatsApp about a week before '
      . 'the supply runs out.',
    'upcoming'    => 'We’ll message you on WhatsApp around ' . follow_up_label_date($record['due'])
      . ' to ask how it’s going, about a week before this supply runs out.',
    'contacting'  => 'We’ll message you on WhatsApp today to ask how it’s going.',
    'retrying'    => 'We tried to reach you on WhatsApp. Reply when it suits you, so we can check how it’s going.',
    'doctor'      => 'Your doctor will message you on WhatsApp about how your treatment is going.',
    'done'        => 'Thanks for telling us how it’s going.',
    'unreachable' => 'We couldn’t reach you on WhatsApp. Message us any time if you have questions.',
    'stopped'     => 'You told us you’re stopping this product. Message us if you’d like to start again.',
    'renewal'     => $status === 'renewal' ? $renewal_text($renewal_of($record)) : '',
  ];

  return $texts[$status];
};

// Card view data, so the markup only formats.
$cards = array_map(static function (array $record) use (
  $has_assessment,
  $quiz_routes,
  $follow_ups,
  $rules,
  $today,
  $statuses,
  $status_key,
  $status_text,
  $clinic_whatsapp,
  $renewal_of
): array {
  $product         = $follow_ups['products'][$record['product_id']];
  $status          = $status_key($record);
  $is_prescription = ($product['requirement'] ?? '') === 'Prescription Required';
  $chain           = $record['id'] === 'FU-PREVIEW' ? [$record] : ($follow_ups['history'])($record);
  $summaries       = array_filter(array_column($chain, 'summary'));
  $can_check_in    = follow_up_can_check_in($record, $chain, $product, $today);
  $has_check_in    = in_array('self', array_column($chain, 'source'), true);
  $parent          = array_column($chain, null, 'id')[$record['parent_id'] ?? ''] ?? [];
  $days_used       = min($rules['supply_days'], max(0, follow_up_days_between($record['delivered'], $today)));
  $can_refill      = in_array($status, ['done', 'unreachable'], true);
  $delivery        = $record['delivery'] ?? null;
  // Offer an assessment on a care product when the check-in showed little progress or the doctor is involved.
  $offer_text      = !$has_assessment && !$is_prescription
    && (in_array(true, array_column($chain, 'suggest'), true) || $status === 'doctor')
    ? 'Care products may not be enough on their own. A doctor can recommend treatment that suits you.'
    : '';
  $short           = static fn (string $date): string => (new DateTimeImmutable($date))->format('j M');
  $placed          = $delivery['placed'] ?? follow_up_date($record['delivered'], -2);

  // Same four-stage tracker as the Overview: Ordered, Delivery, Follow-up, Refill.
  $follow_up_notes = [
    'upcoming'    => 'On ' . ($record['due'] !== '' ? $short($record['due']) : ''),
    'contacting'  => 'Today',
    'retrying'    => 'Reply on WhatsApp',
    'doctor'      => 'With your doctor',
    'done'        => 'Done ' . ($record['done_on'] !== '' ? $short($record['done_on']) : ''),
    'unreachable' => 'Closed',
    'stopped'     => 'Done ' . ($record['done_on'] !== '' ? $short($record['done_on']) : ''),
    'renewal'     => 'Done ' . ($record['done_on'] !== '' ? $short($record['done_on']) : ''),
  ];
  $tracker = [
    'stages'    => [
      ['label' => 'Ordered', 'note' => 'Placed ' . $short($placed)],
      ['label' => 'Delivery', 'note' => [
        'packed'  => 'Packing',
        'shipped' => 'Arriving ' . ($delivery !== null ? $short($delivery['arriving']) : ''),
      ][$status] ?? 'Delivered ' . ($record['delivered'] !== '' ? $short($record['delivered']) : '')],
      ['label' => 'Follow-up', 'note' => $follow_up_notes[$status] ?? ''],
      ['label' => 'Refill', 'note' => [
        'done'        => $is_prescription ? 'Check-in first' : 'Ready to order',
        'unreachable' => $is_prescription ? 'Check-in first' : 'Ready to order',
        'stopped'     => 'Stopped',
        'renewal'     => 'Renew first',
      ][$status] ?? ''],
    ],
    'active'    => in_array($status, ['packed', 'shipped'], true) ? 1
      : (in_array($status, ['done', 'unreachable', 'stopped', 'renewal'], true) ? 3 : 2),
    'icon'      => $statuses[$status]['icon'],
    'attention' => in_array($status, ['retrying', 'renewal'], true),
    'class'     => 'treatment-tracker mt-6',
  ];
  $delivery_steps = $delivery === null ? [] : [
    ['title' => 'Order placed', 'text' => $short($delivery['placed']), 'done' => true],
    ['title' => 'Packed', 'text' => $delivery['status'] === 'shipped' ? $short($delivery['placed']) : 'Today',
      'done' => $delivery['status'] === 'shipped'],
    ['title' => 'On the way', 'text' => $delivery['shipped'] !== '' ? $short($delivery['shipped']) : 'Next',
      'done' => $delivery['shipped'] !== ''],
    ['title' => 'Delivered', 'text' => 'Expected ' . $short($delivery['arriving']), 'done' => false],
  ];

  return [
    'id'          => 'treatment-' . $record['order_id'] . '-' . $record['product_id'],
    'product'     => $product,
    'status'      => $statuses[$status],
    'text'        => $status === 'doctor' && ($parent['source'] ?? '') === 'self'
      ? 'Your doctor is reviewing your check-in and will message you on WhatsApp.'
      : $status_text($status, $record),
    'journey'     => ($delivery !== null && $record['cycle'] === 1 ? 'Starting your treatment'
      : 'Month ' . (intdiv(max(0, follow_up_days_between($record['journey_start'], $today)), 30) + 1)
        . ' of your treatment') . ' · Order ' . $record['cycle'],
    'summary'     => $summaries === [] ? '' : end($summaries),
    'tracker'     => $tracker,
    'delivery'    => $delivery_steps,
    'refill_text' => $can_check_in && $can_refill && $is_prescription
      ? 'For your next supply, complete a short check-in. Your doctor approves the refill after reviewing it.'
      : '',
    'supply'      => $delivery !== null ? null : [
      'label'      => 'Supply',
      'value'      => $days_used,
      'max'        => $rules['supply_days'],
      'value_text' => ($rules['supply_days'] - $days_used) . ' days left',
      'tone'       => $rules['supply_days'] - $days_used <= 7 ? 'attention' : 'default',
      'class'      => 'treatment-supply mt-6',
    ],
    'facts'       => $delivery !== null ? [
      ['label' => 'Order', 'value' => $record['order_id']],
      ['label' => 'Courier', 'value' => $delivery['courier']],
      ['label' => 'Tracking', 'value' => $delivery['tracking']],
    ] : [
      ['label' => 'Delivered', 'value' => follow_up_label_date($record['delivered'])],
      $record['outcome'] === ''
        ? ['label' => 'Next Follow-up', 'value' => follow_up_label_date($record['due'])]
        : ['label' => 'Followed Up', 'value' => follow_up_label_date($record['done_on'])],
      ['label' => 'Order', 'value' => $record['order_id']],
    ],
    // Check-in first when it's open (once per order); a prescription refill is orderable after the doctor
    // reviewed a check-in; care products can be reordered any time after the follow-up. Needs Renewal: Renew
    // Prescription while a renewal can be sent.
    'refill'      => $status === 'renewal' ? ($renewal_of($record)['can_start'] ? [
      'label' => 'Renew Prescription',
      'href'  => $renewal_of($record)['url'],
      'color' => 'primary',
      'class' => 'treatment-renew w-full sm:w-auto',
    ] : null) : ($can_check_in ? [
      'label' => $can_refill ? 'Start Check-in' : 'Share How It’s Going',
      'href'  => asset_url('account/treatment/checkin') . '?id=' . rawurlencode($record['id']),
      'color' => 'primary',
      'class' => 'treatment-checkin w-full sm:w-auto',
    ] : ($can_refill && (!$is_prescription || $has_check_in) ? [
      'label' => 'Order Refill',
      'href'  => asset_url('product/?id=' . rawurlencode($product['id'])),
      'color' => 'primary',
      'class' => 'treatment-refill w-full sm:w-auto',
    ] : null)),
    'offer_text'  => $offer_text,
    'offer'       => $offer_text === '' ? null : [
      'label' => 'Start Assessment',
      'href'  => $quiz_routes['start'],
      'color' => 'default',
      'class' => 'treatment-offer w-full sm:w-auto',
    ],
    'message'     => [
      'label'         => 'Message Us',
      'href'          => $clinic_whatsapp . rawurlencode('Hi RR HairClinic, I have a question about my '
        . $product['name'] . '.'),
      'color'         => 'default',
      'icon'          => 'whatsapp-line',
      'icon_position' => 'start',
      'class'         => 'treatment-message w-full sm:w-auto',
    ],
  ];
}, $active);

// Past order rows: muted, one line each, details on open.
$date_label = static fn (string $date): string => $date !== '' ? follow_up_label_date($date) : '';
$past_rows  = array_map(static function (array $record) use ($follow_ups, $statuses, $status_key, $date_label): array {
  $chain     = $record['id'] === 'FU-PREVIEW' ? [$record] : ($follow_ups['history'])($record);
  $summaries = array_filter(array_column($chain, 'summary'));
  $status    = $status_key($record);

  return [
    'id'      => 'past-' . $record['order_id'] . '-' . $record['product_id'],
    'title'   => $follow_ups['products'][$record['product_id']]['name'] . ' · Order ' . $record['cycle'],
    'status'  => $statuses[$status]['label']
      . ($record['done_on'] !== '' ? ' · ' . follow_up_label_date($record['done_on']) : ''),
    'facts'   => [
      ['label' => 'Order', 'value' => $record['order_id']],
      ['label' => 'Delivered', 'value' => $date_label($record['delivered'])],
      ['label' => 'Followed Up', 'value' => $date_label($record['done_on'])],
      ['label' => 'Refill', 'value' => $follow_ups['config']['refills'][$record['refill']] ?? ''],
    ],
    'summary' => $summaries === [] ? '' : end($summaries),
  ];
}, $archived);

$empty_state = [
  'id'      => 'account-empty-title',
  'title'   => 'Nothing active right now',
  'text'    => 'When you order again, your delivery, follow-ups and refills show here.',
  'icon'    => 'progress-4-line',
  'actions' => [[
    'label' => 'Shop Products',
    'href'  => asset_url('shop'),
    'size'  => 'large',
    'color' => 'default',
    'class' => 'account-treatment-shop w-full sm:w-auto',
  ]],
  'class'   => 'account-empty mt-8',
];

$account_layout = [
  'nav'           => $account['nav'],
  'current'       => 'overview',
  'preview_group' => 'overview',
  'content'       => static function () use (
    $cards,
    $past_rows,
    $empty_state,
    $follow_ups,
    $account,
    $assessment_offer,
    $popular_cards,
    $status_view,
    $mode_title,
    $concern_entry
  ): void {
    $flash = $follow_ups['treatment_flash'];
    ?>
    <div class="account-treatment">
      <header class="account-header">
        <p class="account-topic font-medium color-muted">My account</p>
        <h1 class="account-title mt-2 text-title-md font-semibold text-pretty color-strong">
          <?php if ($mode_title !== ''): ?>
            <?= e($mode_title); ?>
          <?php else: ?>
            Hi <?= e($account['client']['first_name']); ?>, here’s how your treatment is going
          <?php endif; ?>
        </h1>
        <p class="account-description mt-2 max-w-lg leading-normal text-pretty color-muted">
          Hair growth takes months. We check in on WhatsApp before each supply runs out, so you can keep going
          without a gap.
        </p>
      </header>

      <?php if ($flash !== null): ?>
        <?php component('alert', [
          'tone'  => $flash['tone'],
          'title' => $flash['title'],
          'role'  => $flash['tone'] === 'negative' ? 'alert' : 'status',
          'class' => 'account-notice mt-8',
        ]); ?>
      <?php endif; ?>

      <?php if ($concern_entry !== []): ?>
        <section class="account-concern flex flex-col gap-4 mt-8 p-5 rounded-surface border border-line bg-surface
          sm:flex-row sm:items-center sm:justify-between sm:p-6" aria-labelledby="account-concern-title">
          <div class="account-concern-text">
            <h2 id="account-concern-title" class="account-concern-title font-semibold color-strong">
              Something not right?
            </h2>
            <p class="account-concern-description mt-1 max-w-lg leading-normal text-pretty color-muted">
              <?= e($concern_entry['text']); ?>
            </p>
          </div>
          <?php if ($concern_entry['button'] !== null): ?>
            <?php component('button', $concern_entry['button']); ?>
          <?php endif; ?>
        </section>
      <?php endif; ?>

      <?php if ($status_view !== null): ?>
        <div class="account-layout grid gap-10 mt-10">
          <?php component('account/assessment-status', $status_view); ?>
          <?php component('account/section-heading', ['id' => 'account-orders-title', 'title' => 'Your orders']); ?>
        </div>
      <?php endif; ?>

      <?php if ($cards === []): ?>
        <?php component('empty-state', $empty_state); ?>
      <?php else: ?>
        <ul class="account-treatment-list grid gap-4 mt-8" role="list">
          <?php foreach ($cards as $card): ?>
            <li class="account-treatment-item">
              <article class="treatment rounded-surface border border-line bg-surface p-5 sm:p-6"
                aria-labelledby="<?= e($card['id']); ?>">
                <div class="treatment-header flex flex-wrap items-start justify-between gap-3">
                  <div class="treatment-heading">
                    <h2 id="<?= e($card['id']); ?>" class="treatment-title text-title-sm font-semibold color-strong">
                      <?= e($card['product']['name']); ?>
                    </h2>
                    <p class="treatment-journey mt-1 color-muted"><?= e($card['journey']); ?></p>
                  </div>
                  <?php component('account/status-pill', $card['status']); ?>
                </div>

                <?php component('account/status-tracker', $card['tracker']); ?>

                <p class="treatment-text mt-6 leading-normal text-pretty color-default"><?= e($card['text']); ?></p>

                <?php if ($card['summary'] !== ''): ?>
                  <figure class="treatment-summary mt-4 p-4 rounded-panel bg-surface-subtle">
                    <figcaption class="treatment-summary-author text-xs color-muted">
                      From <?= e($follow_ups['doctor']); ?>
                    </figcaption>
                    <blockquote class="treatment-summary-text mt-1 leading-normal text-pretty color-strong">
                      <?= e($card['summary']); ?>
                    </blockquote>
                  </figure>
                <?php endif; ?>

                <?php if ($card['delivery'] !== []): ?>
                  <?php component('timeline', [
                    'items' => $card['delivery'],
                    'size'  => 'compact',
                    'class' => 'treatment-delivery mt-6',
                  ]); ?>
                <?php endif; ?>

                <?php if ($card['supply'] !== null): ?>
                  <?php component('progress', $card['supply']); ?>
                <?php endif; ?>

                <?php component('facts', [
                  'items'     => $card['facts'],
                  'columns'   => 3,
                  'text_size' => 'small',
                  'class'     => 'treatment-meta mt-6 pt-5 border-t border-line-subtle',
                ]); ?>

                <?php if ($card['offer'] !== null): ?>
                  <div class="treatment-offer-box flex flex-col gap-3 mt-6 p-4 rounded-panel bg-surface-subtle
                    sm:flex-row sm:items-center sm:justify-between">
                    <p class="treatment-offer-text leading-normal text-pretty
                      color-strong"><?= e($card['offer_text']); ?></p>
                    <?php component('button', $card['offer']); ?>
                  </div>
                <?php endif; ?>

                <div class="treatment-actions flex flex-col gap-3 mt-6 sm:flex-row sm:items-center">
                  <?php if ($card['refill'] !== null): ?>
                    <?php component('button', $card['refill']); ?>
                  <?php endif; ?>
                  <?php component('button', $card['message']); ?>
                  <?php if ($card['refill_text'] !== ''): ?>
                    <p class="treatment-hint leading-normal text-pretty color-muted"><?= e($card['refill_text']); ?></p>
                  <?php endif; ?>
                </div>
              </article>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>

      <?php if ($assessment_offer !== []): ?>
        <section class="account-section account-status account-offer grid gap-6 mt-10"
          aria-labelledby="account-offer-title">
          <?php component('account/section-heading', [
            'id'    => 'account-offer-title',
            'title' => 'Doctor-reviewed treatment',
          ]); ?>

          <div class="account-status-body grid gap-10">
            <div class="account-status-header">
              <h3 class="account-status-title text-title-sm font-semibold text-pretty color-strong">
                Want a doctor to look at your hair?
              </h3>
              <p class="account-status-text mt-2 max-w-lg leading-normal text-pretty color-default">
                Tell us about your hair and a doctor will recommend what suits you.
              </p>
            </div>
            <?php component('timeline', [
              'items' => $assessment_offer['steps'],
              'size'  => 'compact',
              'class' => 'account-steps',
            ]); ?>
            <div class="account-status-actions flex flex-col gap-2 sm:flex-row">
              <?php component('button', $assessment_offer['button']); ?>
            </div>
          </div>

          <?php component('facts', [
            'items'     => $assessment_offer['facts'],
            'layout'    => 'inline',
            'text_size' => 'xs',
            'class'     => 'account-status-facts pt-4 border-t border-dashed border-line-strong',
          ]); ?>
        </section>
      <?php endif; ?>

      <?php if ($popular_cards !== []): ?>
        <section class="account-section account-products mt-10" aria-labelledby="account-products-title">
          <?php component('account/section-heading', [
            'id'    => 'account-products-title',
            'title' => 'Popular everyday care',
          ]); ?>
          <p class="account-section-text mt-4 leading-normal text-pretty
            color-muted">No assessment needed for these.</p>
          <ul class="account-products-list grid grid-cols-2 gap-x-4 gap-y-2 mt-5 sm:grid-cols-3" role="list">
            <?php foreach ($popular_cards as $popular_card): ?>
              <li class="account-products-item grid">
                <?php component('card-product', $popular_card); ?>
              </li>
            <?php endforeach; ?>
          </ul>
        </section>
      <?php endif; ?>

      <?php if ($past_rows !== []): ?>
        <ul class="treatment-past-list grid gap-4 mt-4" role="list" aria-label="Past orders">
          <?php foreach ($past_rows as $row): ?>
            <li class="treatment-past-item">
              <article class="treatment treatment-past rounded-surface border border-line bg-surface-subtle p-5 sm:p-6"
                aria-labelledby="<?= e($row['id']); ?>">
                <div class="treatment-header flex flex-wrap items-start justify-between gap-3">
                  <h2 id="<?= e($row['id']); ?>" class="treatment-title font-semibold color-muted">
                    <?= e($row['title']); ?>
                  </h2>
                  <?php component('account/status-pill', ['label' => 'Past order', 'icon' => 'time-line']); ?>
                </div>
                <p class="treatment-past-status mt-2 color-muted"><?= e($row['status']); ?></p>
                <?php if ($row['summary'] !== ''): ?>
                  <p class="treatment-past-summary-text mt-2 leading-normal text-pretty color-muted">
                    <?= e($follow_ups['doctor']); ?>: <?= e($row['summary']); ?>
                  </p>
                <?php endif; ?>
                <?php component('facts', [
                  'items'     => $row['facts'],
                  'layout'    => 'inline',
                  'text_size' => 'xs',
                  'class'     => 'treatment-meta mt-4 pt-4 border-t border-line',
                ]); ?>
              </article>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </div>
    <?php
  },
];

component('account/layout', $account_layout);
?>
<script src="<?= asset_url('assets/js/drawer.js'); ?>?v=<?= filemtime(__DIR__ . '/../../assets/js/drawer.js'); ?>" defer></script>
<?php if ($status_view !== null): ?>
  <script src="<?= asset_url('assets/js/chat-composer.js'); ?>?v=<?= filemtime(__DIR__ . '/../../assets/js/chat-composer.js'); ?>"
    defer></script>
  <script src="<?= asset_url('assets/js/account-reply.js'); ?>?v=<?= filemtime(__DIR__ . '/../../assets/js/account-reply.js'); ?>"
    defer></script>
<?php endif; ?>
