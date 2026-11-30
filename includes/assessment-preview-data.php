<?php

/**
 * Data: Assessment review preview states (prototype)
 * Purpose: Sample fields that replace a record's workflow fields for ?state= on /dashboard/assessment, so
 *          reviewers can see every review state on any case. The answers, patient and photos stay the record's own.
 * Structure: state key (includes/preview-states.php 'assessment') => fields merged over the record.
 *            Dates are day offsets from today, like the seed data.
 * Data (in scope): $record (session record), $today (Y-m-d), $signed_in (demo doctor ID).
 * Used by: views/pages/dashboard/assessment.php (GET only).
 */

$preview_date     = static fn (int $offset): string => assessment_date($today, $offset);
$preview_question = [
  'question'     => 'When did you first notice the change?',
  'about'        => [],
  'asked_on'     => $preview_date(-3),
  'reply'        => '',
  'reply_photos' => 0,
  'replied_on'   => '',
];
$preview_blank    = [
  'status'       => 'new',
  'doctor'       => null,
  'claimed_on'   => '',
  'released_by'  => null,
  'released_on'  => '',
  'asked_on'     => '',
  'replied'      => false,
  'decided_on'   => '',
  'decision'     => '',
  'message'      => '',
  'prescription' => null,
  'products'     => [],
  'consultation' => null,
  'thread'       => [],
  'notes'        => [],
];
$preview_claimed  = ['status' => 'in_review', 'doctor' => $signed_in, 'claimed_on' => $preview_date(-4)];
$preview_plan     = array_merge($preview_claimed, [
  'status'       => 'reviewed',
  'decided_on'   => $preview_date(-2),
  'decision'     => 'consultation',
  'message'      => 'Please book a consultation so we can review your assessment together.',
  'consultation' => ['mode' => 'clinic', 'status' => 'pending', 'done_on' => '', 'message' => ''],
]);

return array_map(static fn (array $fields): array => array_merge($preview_blank, $fields), [
  'new'          => [],
  'in_review'    => $preview_claimed,
  'awaiting'     => ['status' => 'awaiting', 'asked_on' => $preview_date(-3), 'thread' => [$preview_question]]
    + $preview_claimed,
  'replied'      => [
    'asked_on' => $preview_date(-3),
    'replied'  => true,
    'thread'   => [
      ['reply' => 'I first noticed it three months ago.', 'replied_on' => $preview_date(-1)] + $preview_question,
    ],
  ] + $preview_claimed,
  'other_doctor' => ['doctor' => 'safwan', 'claimed_on' => $preview_date(-2)] + $preview_claimed,
  'pending'      => $preview_plan,
  'done'         => [
    'consultation' => [
      'mode'    => 'clinic',
      'status'  => 'done',
      'done_on' => $today,
      'message' => 'Your scalp looks healthy. Start Minoxidil 5% twice a day and wash with the shampoo. Shedding '
        . 'often eases once stress settles. Check in after 8 weeks.',
    ],
    'prescription' => assessment_prescription(
      $record['id'],
      $today,
      [['product_id' => 'PRD-006', 'dosage' => '1 ml on a dry scalp, twice a day.', 'supply_days' => 30]],
      5,
      6,
    ),
    'products'     => ['PRD-002'],
  ] + $preview_plan,
  'not_suitable' => [
    'status'     => 'not_suitable',
    'decided_on' => $preview_date(-2),
    'message'    => 'Please book an in-person assessment so we can examine your scalp.',
  ] + $preview_claimed,
]);
