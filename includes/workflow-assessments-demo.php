<?php

/**
 * Additional demo assessments for the workflow queue, including two active cases claimed by another doctor.
 * Dates are relative to the seed date. One assessment per patient: each case has its own demo patient (PT-1101
 * onwards, fictional, not in the Patients directory). AS-3100 has two rounds: an expired prescription, then a
 * renewal waiting in Open.
 * Returns patients (by ID, same fields as includes/assessments-data.php patients) and records.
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
    'products' => ['PRD-002'],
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
// Demo patients in case order: name and sex (the sex answer follows the patient, so the card avatar matches).
$people = [
  ['Haziq Iskandar bin Roslan', 'male'],
  ['Kelvin Ong Wei Jie', 'male'],
  ['Nurul Huda binti Kamarudin', 'female'],
  ['Suresh Nair Gopal', 'male'],
  ['Tan Mei Xuan', 'female'],
  ['Faris Aiman bin Zulkifli', 'male'],
  ['Priya Devi Subramaniam', 'female'],
  ['Lim Jia Hao', 'male'],
  ['Syafiqah binti Mohd Nor', 'female'],
  ['Hafizuddin bin Ismail', 'male'],
  ['Grace Chong Hui Min', 'female'],
  ['Arif Hakimi bin Yusof', 'male'],
  ['Kavitha Ramasamy', 'female'],
  ['Marcus Teoh Kah Seng', 'male'],
  ['Aina Batrisyia binti Azlan', 'female'],
  ['Zulhilmi bin Abdul Aziz', 'male'],
  ['Joanne Yap Siew Ling', 'female'],
  ['Vikram Pillai Menon', 'male'],
  ['Hidayah binti Salleh', 'female'],
  ['Ng Chee Keong', 'male'],
  ['Irdina Sofea binti Rahim', 'female'],
  ['Shahrul Nizam bin Othman', 'male'],
  ['Rachel Goh Pei Shan', 'female'],
  ['Ganesh Murugan', 'male'],
  ['Balqis binti Mohd Shukri', 'female'],
  ['Wong Kar Lok', 'male'],
  ['Farhana binti Abdullah', 'female'],
  ['Adrian Chew Zhi Yang', 'male'],
  ['Deepa Lakshmi Naidu', 'female'],
  ['Khairul Anuar bin Hassan', 'male'],
  ['Elaine Koh Shu Fen', 'female'],
  ['Danial Haikal bin Fauzi', 'male'],
];
$patients = [];
foreach ($people as $index => [$name, $sex]) {
  $id            = 'PT-' . (1101 + $index);
  $patients[$id] = [
    'id'                 => $id,
    'name'               => $name,
    'sex'                => $sex,
    'email'              => '',
    'phone'              => '',
    'last_visit'         => '',
    'clinic_visits'      => 0,
    'treatment'          => '',
    'purchase'           => '',
    'purchase_date'      => '',
    'products_purchased' => 0,
  ];
}
$patient_ids = array_keys($patients);
$records     = [];
foreach ($scenarios as $scenario) {
  foreach ($answer_sets as $index => $answers) {
    $offset     = count($records);
    $patient_id = $patient_ids[$offset];
    $records[]  = $scenario + [
      'id'         => 'AS-' . (3101 + $offset),
      'patient_id' => $patient_id,
      'submitted'  => -5 - $index,
      'answers'    => $answers + [
        'sex'      => $patients[$patient_id]['sex'],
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

// AS-3100: round 1 prescribed in the past (all orders used); round 2 is a renewal in Open, outside the Reviewed
// queue's history window.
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
          ['product_id' => 'PRD-006', 'dosage' => '1 ml on a dry scalp, twice a day.', 'supply_days' => 30],
        ],
        'refills'      => 5,
        'valid_months' => 6,
        'used'         => 5,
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
  $patient_id               = $patient_ids[count($records)];
  $record                   = ['id' => $id, 'patient_id' => $patient_id] + $other_cases[$id] + $other_base[$index];
  $record['answers']['sex'] = $patients[$patient_id]['sex'];
  $records[]                = $record;
}

return ['patients' => $patients, 'records' => $records];
