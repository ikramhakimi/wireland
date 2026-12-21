<?php

/**
 * Additional demo assessments for the workflow queue, including two active cases claimed by another doctor.
 * Dates are relative to the seed date. One assessment per client: each case has its own demo client (CL-1101 to
 * CL-1132, fictional, listed in includes/dashboard-clients-data.php). AS-3100 has two rounds: a used-up
 * prescription (orders OD-08410 and OD-08720), then a renewal waiting in Open.
 * Returns clients (directory records by ID) and records.
 */

$claimed = ['doctor' => 'rujhan', 'claimed_on' => -4];
$question = [
  'about'    => ['changes'],
  'question' => 'When did you first notice the change?',
  'asked_on' => -3,
];
$reviewed = $claimed + [
  'status'     => 'reviewed',
  'decided_on' => -2,
  'decision'   => 'consultation',
  'message'    => 'Please book a consultation so we can review your assessment together.',
];

$scenarios = [
  ['status' => 'new'],
  $claimed + ['status' => 'in_review'],
  $claimed + [
    'status'   => 'in_review',
    'asked_on' => -3,
    'replied'  => true,
    'thread'   => [$question + ['reply' => 'I first noticed it three months ago.', 'replied_on' => -1]],
  ],
  $claimed + [
    'status'   => 'awaiting',
    'asked_on' => -3,
    'thread'   => [$question],
  ],
  $reviewed + ['consultation' => ['mode' => 'video', 'status' => 'pending']],
  $reviewed + ['consultation' => ['mode' => 'clinic', 'status' => 'pending']],
  ['doctor' => 'safwan'] + $reviewed + ['consultation' => ['mode' => 'video', 'status' => 'pending']],
  ['doctor' => 'safwan'] + $reviewed + ['consultation' => ['mode' => 'clinic', 'status' => 'pending']],
  [
    'decision' => 'basic',
    'message'  => 'See the care plan for the recommended products.',
    'products' => ['PR-002'],
  ] + $reviewed,
  [
    'status'   => 'not_suitable',
    'decision' => '',
    'message'  => 'Please book an in-person assessment so we can examine your scalp.',
  ] + $reviewed,
];

$answer_sets = [
  ['changes' => ['shedding'], 'duration' => 'under-6m', 'health' => ['stress']],
  ['changes' => ['crown'], 'duration' => '1-3y', 'health' => ['none']],
  ['changes' => ['patches'], 'duration' => '6-12m', 'health' => ['thyroid']],
];
// Demo clients in case order: CL-1101 onwards, from the Clients directory (the sex answer follows the client, so
// the card avatar matches).
$clients = array_filter(
  array_column(require __DIR__ . '/dashboard-clients-data.php', null, 'id'),
  static fn (string $id): bool => $id >= 'CL-1101' && $id <= 'CL-1132',
  ARRAY_FILTER_USE_KEY,
);
$client_ids = array_keys($clients);
$records    = [];
foreach ($scenarios as $scenario) {
  foreach ($answer_sets as $index => $answers) {
    $offset    = count($records);
    $client_id = $client_ids[$offset];
    $records[] = $scenario + [
      'id'        => 'AS-' . (3101 + $offset),
      'client_id' => $client_id,
      'submitted' => -5 - $index,
      'answers'   => $answers + [
        'sex'      => $clients[$client_id]['sex'],
        'age'      => '25-34',
        'progress' => 'slow',
        'family'   => ['none'],
        'scalp'    => ['normal'],
        'tried'    => ['none'],
        'goal'     => 'regrow',
      ],
      'photos'     => $index + 1,
    ];
  }
}

// AS-3100: round 1 prescribed in the past, both orders used (OD-08410, OD-08720 in includes/orders-data.php);
// round 2 is a renewal in Open, outside the Reviewed queue's history window.
$records[0] = [
  'id'           => 'AS-3100',
  'rounds'       => [
    [
      'submitted'    => -250,
      'status'       => 'reviewed',
      'doctor'       => 'safwan',
      'claimed_on'   => -249,
      'decided_on'   => -248,
      'decision'     => 'prescription',
      'photos'       => 3,
      'prescription' => [
        'items'        => [
          ['product_id' => 'PR-006', 'dosage' => '1 ml on a dry scalp, twice a day.', 'supply_days' => 30],
        ],
        'refills'      => 2,
        'valid_months' => 6,
        'used'         => 2,
      ],
    ],
  ],
  'round_reason' => 'renewal',
  'renewal_of'   => 'RX-3100',
  'checkin'      => [
    'usage'        => 'directed',
    'change'       => 'better',
    'shedding'     => 'less',
    'side_effects' => ['none'],
  ],
] + $records[0];

// Active cases claimed by another doctor, so All Active shows who holds each case.
$other_doctor = ['doctor' => 'safwan', 'claimed_on' => -2];
$other_cases  = [
  'AS-3131' => $other_doctor + ['status' => 'in_review'],
  'AS-3132' => $other_doctor + [
    'status'   => 'awaiting',
    'asked_on' => -1,
    'thread'   => [['asked_on' => -1] + $question],
  ],
];
// Answers, submitted date and photos come from the second and third New cases.
$other_base = [$records[1], $records[2]];
foreach (array_keys($other_cases) as $index => $id) {
  $client_id                = $client_ids[count($records)];
  $record                   = ['id' => $id, 'client_id' => $client_id] + $other_cases[$id] + $other_base[$index];
  $record['answers']['sex'] = $clients[$client_id]['sex'];
  $records[]                = $record;
}

return ['clients' => $clients, 'records' => $records];
