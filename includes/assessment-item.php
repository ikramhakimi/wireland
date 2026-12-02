<?php

/**
 * Prepare assessment display data for the queue rows and Workflow Board cards.
 * Returns a formatter for records in the supplied assessment state.
 */
$config    = $assessments['config'];
$questions = $assessments['questions'];
$today     = $assessments['today'];

require __DIR__ . '/checkin-data.php';

return static function (array $record) use (
  $assessments,
  $config,
  $questions,
  $today,
  $checkin_questions
): array {
  $status  = $config['statuses'][$record['status']];
  $is_done = in_array($record['status'], ['reviewed', 'not_suitable'], true);
  $changes = assessment_answer_labels($questions['changes'], $record['answers']['changes'] ?? []);
  $flags   = assessment_answer_labels(
    $questions['health'],
    array_diff((array) ($record['answers']['health'] ?? []), ['none']),
  );
  $rounds  = count($record['thread']);
  // Short onset for the Workflow List row, e.g. "6–12m".
  $onset_labels = [
    'under-6m' => '<6m',
    '6-12m'    => '6–12m',
    '1-3y'     => '1–3y',
    'over-3y'  => '3y+',
  ];
  // Round reason. A Renewal or Concern round reports the patient's check-in answers instead of the quiz.
  $reason        = $record['round_reason'];
  $is_renewal    = $reason === 'renewal';
  $is_checkin    = in_array($reason, ['renewal', 'concern'], true);
  $checkin_label = static function (string $question_id) use ($record, $checkin_questions): string {
    $question = array_column($checkin_questions, null, 'id')[$question_id];

    return implode(', ', assessment_answer_labels($question, $record['checkin'][$question_id] ?? []));
  };
  // Concern: the side effects reported ("Side effects: itchy scalp, redness or irritation"), else the change.
  $side_effects    = array_diff((array) ($record['checkin']['side_effects'] ?? []), ['none']);
  $concern_summary = $side_effects !== []
    ? 'Side effects: ' . mb_strtolower(implode(', ', assessment_answer_labels(
      array_column($checkin_questions, null, 'id')['side_effects'],
      $side_effects,
    )))
    : 'Hair ' . mb_strtolower($checkin_label('change')) . ', shedding ' . mb_strtolower($checkin_label('shedding'));
  $doctor      = doctor_short_name($assessments['doctors'], $record['doctor'] ?? null);
  $is_mine     = ($record['doctor'] ?? '') === $assessments['signed_in'];
  // Unclaimed: New, or Awaiting Patient after the claiming doctor released it.
  $is_open     = ($record['doctor'] ?? null) === null && in_array($record['status'], ['new', 'awaiting'], true);
  $released_by = doctor_short_name($assessments['doctors'], $record['released_by'] ?? null);
  $previous    = doctor_short_name($assessments['doctors'], $record['previous_doctor'] ?? null);
  $waiting     = assessment_days_between($record['submitted'], $today);
  $waiting_days = $config['rules']['waiting_days'];
  // Heat level for a number of days waited, shared by submitted age and patient reply age.
  $heat_of = static function (int $days) use ($waiting_days): string {
    if ($days >= $waiting_days['critical']) {
      return 'critical';
    }
    if ($days >= $waiting_days['late']) {
      return 'late';
    }

    return $days >= $waiting_days['warm'] ? 'warm' : 'calm';
  };
  $heat = $heat_of($waiting);
  // Days since the doctor's question, for cases awaiting the patient.
  $asked = $record['status'] === 'awaiting' && !empty($record['asked_on'])
    ? assessment_days_between($record['asked_on'], $today)
    : null;
  // Latest patient reply while the case shows Replied, for the row tooltip and the link to it.
  $replies      = array_values(array_filter(
    $record['thread'],
    static fn (array $entry): bool => ($entry['reply'] ?? '') !== '',
  ));
  $latest_reply = $record['replied'] && $replies !== [] ? end($replies) : null;
  $reply_note   = '';
  if ($latest_reply !== null) {
    $reply_days = ($latest_reply['replied_on'] ?? '') !== ''
      ? assessment_days_between($latest_reply['replied_on'], $today)
      : null;
    $reply_when = $reply_days === null ? '' : ' ' . lcfirst(assessment_days_ago($reply_days));
    $reply_note = 'Replied' . $reply_when . ': “' . mb_strimwidth($latest_reply['reply'], 0, 120, '…') . '”';
  }

  $decision = $record['status'] === 'reviewed' ? assessment_plan_label($record, $config) : '';
  if ($is_done) {
    $date_label = 'Decided';
    $date_value = assessment_label_date($record['decided_on']);
    $date_hint  = trim(($decision !== '' ? $decision . ' · ' : '') . $doctor);
  } elseif ($record['status'] === 'awaiting') {
    $date_label = 'Asked';
    $date_value = assessment_label_date($record['asked_on']);
    $date_hint  = assessment_days_ago(assessment_days_between($record['asked_on'], $today))
      . ($rounds > 1 ? ' · Question ' . $rounds : '');
  } else {
    $date_label = 'Submitted';
    $date_value = assessment_label_date($record['submitted']);
    $date_hint  = $waiting > 0 ? 'Waiting ' . $waiting . ($waiting === 1 ? ' day' : ' days') : 'Today';
  }

  return [
    'record'      => $record,
    'patient'     => $assessments['patients'][$record['patient_id']] ?? ['name' => $record['patient_id']],
    'status'      => $status,
    'changes'     => $is_renewal
      ? 'Renewing ' . ($record['renewal_of'] !== '' ? $record['renewal_of']
        : $assessments['products'][$record['renewal_product']]['name'] ?? 'treatment')
      : ($reason === 'concern' ? $concern_summary : implode(', ', $changes)),
    'duration'    => $is_checkin
      ? 'Since last plan: ' . lcfirst($checkin_label('change'))
      : 'Noticed '
        . lcfirst(assessment_answer_labels($questions['duration'], $record['answers']['duration'] ?? '')[0] ?? ''),
    // Short context for the Workflow List row: "Onset <6m", or "Since last plan better" for a Renewal or Concern
    // round; an unclaimed later round adds who decided the last one.
    'context'     => ($is_checkin
      ? 'Since last plan ' . lcfirst($checkin_label('change'))
      : 'Onset ' . ($onset_labels[$record['answers']['duration'] ?? ''] ?? ''))
      . ($is_open && $previous !== '' ? ' · Last reviewed by ' . $previous : ''),
    // Round reason badge (Concern, Renewal, Returning; '' for a first round), before the reported changes.
    'renewal'     => $reason !== 'new' ? $config['round_reasons'][$reason] : '',
    // Doctor who decided the previous round, '' for a first round.
    'previous'    => $previous,
    'flags'       => array_values($flags),
    'age'         => $waiting <= 0 ? 'Today' : $waiting . 'd',
    'heat'        => $heat,
    // Age and heat since the doctor asked the patient, or '' when not awaiting a reply.
    'asked_age'   => $asked === null ? '' : ($asked <= 0 ? 'Today' : $asked . 'd'),
    'asked_heat'  => $asked === null ? '' : $heat_of($asked),
    'date_label'  => $date_label,
    'date_value'  => $date_value,
    'date_hint'   => $date_hint,
    // Plan label once reviewed, e.g. "Prescription + Video Call", or '' while undecided or not suitable.
    'decision'    => $decision,
    // Another doctor's active case is read only, so it opens as View.
    'action'      => $is_open ? 'claim'
      : ($is_mine && (!$is_done || assessment_consultation_pending($record)) ? 'review' : 'view'),
    // Claiming doctor for active cases: "You" for the signed-in doctor, '' when unclaimed.
    'doctor'      => $is_open ? '' : ($is_mine ? 'You' : $doctor),
    // The claiming doctor can release an undecided case back to Open.
    'can_release' => $is_mine && in_array($record['status'], ['in_review', 'awaiting'], true),
    // "Released by Dr … · 29 Nov 2026" while the case is unclaimed after a release, or ''.
    'released'    => $is_open && $released_by !== ''
      ? 'Released by ' . $released_by . ' · ' . assessment_label_date($record['released_on'] ?? '') : '',
    // Reviewed plan waiting for its consultation outcome, e.g. "Video Call Pending".
    'consult'     => assessment_consultation_pending($record)
      ? $config['consultation']['modes'][$record['consultation']['mode']] . ' Pending' : '',
    'review_href' => ($assessments['review_url'])($record['id']),
    // Review page opened at the latest reply (Review tab), or '' when the case has no reply to read.
    'reply_href'  => $latest_reply !== null
      ? ($assessments['review_url'])($record['id']) . '&tab=review#assessment-reply-latest' : '',
    // Tooltip text for the Replied update, e.g. 'Replied 1 day ago: “…”', or '' without a reply.
    'reply_note'  => $reply_note,
  ];
};
