<?php

/**
 * State: Assessments (session demo)
 * Purpose: Assessment records for the current browser session, the doctor actions and the queue groups for
 *          /dashboard/assessments, /dashboard/workflow-list and /dashboard/assessment.
 * Structure: helpers (dates, answer labels), session store seeded from includes/assessments-data.php,
 *            POST actions (PRG redirect; back to the review page adds ?tab= for its tab): claim, release (claiming
 *            doctor, before a decision: In Review → New, Awaiting Patient stays Awaiting; unclaimed), decide (ask; plan: any of prescription items, recommended
 *            products and a consultation; not_suitable), consult_outcome (after the consultation: optional
 *            prescription and products, message), note, demo_reply, patient_reply, stop (any doctor ends a
 *            ready or active prescription with a reason);
 *            concern_submit (from /account/concern: reopens the account patient's assessment as a Concern round,
 *            or joins its open round; one open Concern at a time; errors go back in concern_error);
 *            renewal_submit (from /account/renewal: reopens the account patient's assessment as a Renewal round, or
 *            joins its open round, from a Needs Renewal follow-up (from, once per follow-up, even with no earlier
 *            prescription for its product) or when their latest prescription has expired or been stopped; errors
 *            go back to the page in renewal_error)
 *            (from /account; 422 on error, no flash);
 *            queue groups (unclaimed, mine (also reviewed plans with a pending consultation), reviewed,
 *            all (every active case from all doctors: New, In Review, Awaiting Patient, pending consultation)).
 * Data: returns config, records, queue, patients, doctors, questions (quiz questions by ID), products (catalog by
 *       ID), signed_in, today, token, flash, queue_url, review_url (callable: assessment ID => URL), old (last
 *       rejected decide input). One record per patient: id, patient_id, created, answers (latest), notes,
 *       prescriptions (by ID: id, plan_version, issued_on, valid_until, refills, used, seed_used, items
 *       (product_id, dosage, supply_days) and, once stopped, stopped_on, stopped_by and stop_reason), rounds
 *       (earlier rounds, oldest first) and the current round's fields (assessment_round_blank: round,
 *       round_reason, status, doctor, previous_doctor, plan_version, prescription_id, products, consultation,
 *       renewal_of (prescription ID), source_follow_up, source_order, renewal_product, checkin, photos, thread,
 *       joined, times (event times of day: submitted, claimed, released, decided; thread entries keep replied_at),
 *       …). Seeded rounds get demo times (assessment_demo_clock); actions record the current time. prescription is the current round's own prescription or null (assessment_sync).
 *       consultation is mode (clinic | video), status (pending | done), done_on and message (outcome), or null.
 *       Also returns renewal (for /account/renewal: assessment_id, from, product_id, previous [assessment ID,
 *       prescription] or null, existing, can_start, is_open, error, url) and renewal_for (callable: follow-up ID
 *       => the same context without error), and concern (assessment_id, can_start, is_open, joins, url,
 *       error).
 * Flow and rules: docs/flow-assessment.md.
 */

if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

if (!function_exists('assessment_date')) {
  function assessment_date(string $today, int $offset): string
  {
    return (new DateTimeImmutable($today))->modify(($offset >= 0 ? '+' : '') . $offset . ' days')->format('Y-m-d');
  }

  function assessment_days_between(string $from, string $to): int
  {
    return (int) (new DateTimeImmutable($from))->diff(new DateTimeImmutable($to))->format('%r%a');
  }

  function assessment_label_date(string $date): string
  {
    return $date === '' ? '' : (new DateTimeImmutable($date))->format('j M Y');
  }

  function assessment_days_ago(int $days): string
  {
    if ($days <= 0) {
      return 'Today';
    }

    return $days === 1 ? '1 day ago' : $days . ' days ago';
  }

  // Demo times for one seeded round, in event order. Returns a callable: date ('' for none) => 'H:i' or ''. The first
  // event of a day lands between 08:30 and 17:30; a later event on the same day comes 15–105 minutes after the
  // previous one. Today's times never pass $now ('H:i'). $key makes the times stable across resets.
  function assessment_demo_clock(string $key, string $today, string $now): callable
  {
    $state = ['date' => '', 'minutes' => 0, 'step' => 0];
    $limit = (int) substr($now, 0, 2) * 60 + (int) substr($now, 3, 2);

    return static function (string $date) use (&$state, $key, $today, $limit): string {
      if ($date === '') {
        return '';
      }
      $seed     = crc32($key . '#' . $state['step']++);
      $same_day = $date === $state['date'];
      $minutes  = $same_day ? $state['minutes'] + 15 + $seed % 91 : 8 * 60 + 30 + $seed % (9 * 60 + 1);
      $ceiling  = $date === $today ? max($limit, $same_day ? $state['minutes'] : 0) : 23 * 60 + 59;
      $minutes  = min($minutes, $ceiling);
      $state    = ['date' => $date, 'minutes' => $minutes, 'step' => $state['step']];

      return sprintf('%02d:%02d', intdiv($minutes, 60), $minutes % 60);
    };
  }

  // Answer labels for one question; an answer may be one value or a list.
  function assessment_answer_labels(array $question, $answer): array
  {
    $options = array_column($question['options'] ?? [], 'label', 'value');

    return array_map(static fn (string $value): string => $options[$value] ?? $value, (array) $answer);
  }

  // Thumbnail config for the patient's avatar: gender icon from the sex answer (blue men, pink women);
  // an unknown answer keeps the default avatar icon.
  function assessment_avatar(array $record, string $size, string $class = ''): array
  {
    return patient_avatar($record['answers']['sex'] ?? '', $size, $class);
  }

  // A prescription, issued with a care plan. The ID follows the assessment number and the plan version: Plan v1
  // is RX-2990, Plan v2 is RX-2990-2. refills: orders allowed, including the first. used: orders placed or refills
  // approved so far. seed_used: the used count Reset Demo restores (0 for one issued in the session).
  function assessment_prescription(
    string $assessment_id,
    string $issued_on,
    array $items,
    int $refills,
    int $months,
    int $used = 0,
    int $plan_version = 1
  ): array {
    return [
      'id'           => 'RX-' . preg_replace('/^AS-/', '', $assessment_id)
        . ($plan_version > 1 ? '-' . $plan_version : ''),
      'plan_version' => $plan_version,
      'issued_on'    => $issued_on,
      'valid_until'  => (new DateTimeImmutable($issued_on))->modify('+' . $months . ' months')->format('Y-m-d'),
      'refills'      => $refills,
      'used'         => $used,
      'seed_used'    => $used,
      'items'        => $items,
    ];
  }

  // Fields of one review round. The assessment keeps id, patient_id, created, answers (latest), notes,
  // prescriptions (every prescription issued on it, by ID) and rounds (earlier rounds, oldest first); the current
  // round sits at the top level. round_reason: new (first quiz), concern, renewal or returning (a later quiz).
  // joined: check-ins sent while the round was open. renewal_of: the prescription ID being renewed.
  function assessment_round_blank(): array
  {
    return [
      'round'            => 1,
      'round_reason'     => 'new',
      'submitted'        => '',
      'status'           => 'new',
      'doctor'           => null,
      'previous_doctor'  => null,
      'claimed_on'       => '',
      'released_by'      => null,
      'released_on'      => '',
      'asked_on'         => '',
      'replied'          => false,
      'decided_on'       => '',
      // Time of day ('H:i') of the round's events: submitted, claimed, released, decided. Missing when unknown.
      'times'            => [],
      'decision'         => '',
      'message'          => '',
      'plan_version'     => 0,
      'prescription_id'  => '',
      'products'         => [],
      'consultation'     => null,
      'renewal_of'       => '',
      'source_follow_up' => '',
      'source_order'     => '',
      'renewal_product'  => '',
      'checkin'          => [],
      // Concern round: what the patient wrote about their concern ('' when they left it blank).
      'patient_note'     => '',
      'photos'           => 0,
      'thread'           => [],
      'joined'           => [],
    ];
  }

  // The current round's prescription as prescription (null when its plan has none or it is undecided), so views
  // read the round's plan in one place. Call after any change to prescriptions or prescription_id.
  function assessment_sync(array $record): array
  {
    $record['prescription'] = $record['prescriptions'][$record['prescription_id']] ?? null;

    return $record;
  }

  // Open: a doctor still has work on the current round (undecided, or a consultation waiting for its outcome).
  function assessment_is_open(array $record): bool
  {
    return in_array($record['status'], ['new', 'in_review', 'awaiting'], true)
      || assessment_consultation_pending($record);
  }

  function assessment_next_plan_version(array $record): int
  {
    return max(array_merge([$record['plan_version']], array_column($record['rounds'], 'plan_version'))) + 1;
  }

  // The latest decided care plan: the current round once Reviewed, else the newest earlier Reviewed round. Its
  // prescription is resolved from prescriptions. null before the first plan.
  function assessment_current_plan(array $record): ?array
  {
    $rounds = array_merge($record['rounds'], [$record]);

    foreach (array_reverse($rounds) as $round) {
      if ($round['status'] === 'reviewed') {
        return array_merge($round, [
          'prescription' => $record['prescriptions'][$round['prescription_id']] ?? null,
        ]);
      }
    }

    return null;
  }

  // Starts a new round on a decided assessment: the current round moves to rounds (with the answers it was decided
  // on) and a blank round opens in New with $reason. The last deciding doctor shows as previous_doctor. $round
  // sets fields of the new round (checkin, photos, renewal source).
  function assessment_reopen(array $record, string $reason, string $today, array $round = []): array
  {
    $round_keys = array_keys(assessment_round_blank());
    $archived   = array_intersect_key($record, array_flip($round_keys)) + ['answers' => $record['answers']];

    $record['rounds'][] = $archived;

    return assessment_sync(array_merge($record, assessment_round_blank(), [
      'round'           => $record['round'] + 1,
      'round_reason'    => $reason,
      'submitted'       => $today,
      'previous_doctor' => $record['doctor'] ?? $record['previous_doctor'],
    ], $round));
  }

  // A new prescription replaces the patient's earlier ones for the same products: any still Ready or Active that
  // covers one of its products is stopped with the reason "Replaced by RX-…".
  function assessment_replace_prescriptions(array $record, array $prescription, string $doctor, string $today): array
  {
    $product_ids = array_column($prescription['items'], 'product_id');

    foreach ($record['prescriptions'] as $id => $earlier) {
      $is_live = in_array(assessment_prescription_status($earlier, $today), ['ready', 'active'], true);
      $overlap = array_intersect($product_ids, array_column($earlier['items'], 'product_id')) !== [];

      if ($id !== $prescription['id'] && $is_live && $overlap) {
        $record['prescriptions'][$id] = array_merge($earlier, [
          'stopped_on'  => $today,
          'stopped_by'  => $doctor,
          'stop_reason' => 'Replaced by ' . $prescription['id'],
        ]);
      }
    }

    $record['prescriptions'][$prescription['id']] = $prescription;

    return $record;
  }

  // The patient's one assessment ID, or '' before their first quiz.
  function assessment_of_patient(array $records, string $patient_id): string
  {
    foreach ($records as $record) {
      if ($record['patient_id'] === $patient_id) {
        return $record['id'];
      }
    }

    return '';
  }

  // Every renewal on an assessment, current round last: the rounds opened by one and the renewals that joined an
  // open round. Each has source_follow_up and round.
  function assessment_renewals(array $record): array
  {
    $renewals = [];

    foreach (array_merge($record['rounds'], [$record]) as $round) {
      if ($round['round_reason'] === 'renewal') {
        $renewals[] = ['source_follow_up' => $round['source_follow_up'], 'round' => $round['round']];
      }

      foreach ($round['joined'] ?? [] as $joined) {
        if ($joined['reason'] === 'renewal') {
          $renewals[] = ['source_follow_up' => $joined['source_follow_up'], 'round' => $round['round']];
        }
      }
    }

    return $renewals;
  }

  // Plan type from its parts: prescription items first, then recommended products, then a consultation alone.
  function assessment_plan_decision(?array $prescription, array $products, ?array $consultation): string
  {
    if ($prescription !== null) {
      return 'prescription';
    }

    return $products !== [] ? 'basic' : ($consultation !== null ? 'consultation' : '');
  }

  // "Prescription + Products + Video Call": the parts of a reviewed plan.
  function assessment_plan_label(array $record, array $config): string
  {
    $parts = array_filter([
      $record['prescription'] !== null ? $config['plan_parts']['prescription'] : '',
      $record['products'] !== [] ? $config['plan_parts']['products'] : '',
      $config['consultation']['modes'][$record['consultation']['mode'] ?? ''] ?? '',
    ]);

    return $parts !== [] ? implode(' + ', $parts) : ($config['decisions'][$record['decision']] ?? '');
  }

  function assessment_consultation_pending(array $record): bool
  {
    return ($record['consultation']['status'] ?? '') === 'pending';
  }

  // stopped: ended early by a doctor. expired: past valid_until or every order used. active: ordered at least
  // once. ready: not ordered yet.
  function assessment_prescription_status(array $prescription, string $today): string
  {
    $used = $prescription['used'] ?? 0;

    if (($prescription['stopped_on'] ?? '') !== '') {
      return 'stopped';
    }

    if ($prescription['valid_until'] < $today || $used >= $prescription['refills']) {
      return 'expired';
    }

    return $used > 0 ? 'active' : 'ready';
  }

  // The patient's latest covering prescription, or a specific historical prescription for an order.
  function assessment_prescription_for(
    array $records,
    string $patient_id,
    string $product_id = '',
    string $prescription_id = ''
  ): ?array {
    $found = null;

    foreach ($records as $record) {
      if ($record['patient_id'] !== $patient_id) {
        continue;
      }

      foreach ($record['prescriptions'] as $prescription) {
        $covers = ($prescription_id === '' || $prescription['id'] === $prescription_id)
          && ($product_id === '' || in_array($product_id, array_column($prescription['items'], 'product_id'), true));

        if ($covers && ($found === null || [$prescription['issued_on'], $prescription['plan_version']]
          > [$found[1]['issued_on'], $found[1]['plan_version']])) {
          $found = [$record['id'], $prescription];
        }
      }
    }

    return $found;
  }

  // What a renewal can start from. With a follow-up ID ($from, a refill request closed as Needs Renewal for this
  // patient): that follow-up's product and the patient's prescription for it (null when none exists: the renewal
  // still opens), once per follow-up. Without one: the patient's latest prescription, once it has expired or been
  // stopped and no renewal is waiting on the open round. A renewal sent while the assessment is open joins that
  // round. Returns assessment_id, from, product_id, previous ([assessment ID, prescription] or null), existing
  // (assessment ID when this renewal was sent already), is_open (that renewal is still being reviewed) and
  // can_start.
  function assessment_renewal_context(
    array $records,
    string $patient_id,
    string $from,
    ?array $follow_up,
    string $today
  ): array {
    $assessment_id = assessment_of_patient($records, $patient_id);
    $record        = $records[$assessment_id] ?? null;
    $is_open       = $record !== null && assessment_is_open($record);
    $renewals      = $record !== null ? assessment_renewals($record) : [];
    $base          = ['assessment_id' => $assessment_id];

    if ($from === '') {
      $previous = assessment_prescription_for($records, $patient_id);
      $pending  = $is_open && in_array($record['round'], array_column($renewals, 'round'), true);

      return $base + [
        'from'       => '',
        'product_id' => '',
        'previous'   => $previous,
        'existing'   => $pending ? $assessment_id : '',
        'is_open'    => $pending,
        'can_start'  => $record !== null && $previous !== null && !$pending
          && in_array(assessment_prescription_status($previous[1], $today), ['expired', 'stopped'], true),
      ];
    }

    $is_valid   = $record !== null && $follow_up !== null && $follow_up['patient_id'] === $patient_id
      && $follow_up['outcome'] === 'renewal';
    $product_id = $is_valid ? $follow_up['product_id'] : '';
    $sent       = array_values(array_filter(
      $renewals,
      static fn (array $renewal): bool => $renewal['source_follow_up'] === $from,
    ));

    return $base + [
      'from'       => $is_valid ? $from : '',
      'product_id' => $product_id,
      'previous'   => $is_valid ? assessment_prescription_for($records, $patient_id, $product_id) : null,
      'existing'   => $sent !== [] ? $assessment_id : '',
      'is_open'    => $sent !== [] && $is_open && end($sent)['round'] === $record['round'],
      'can_start'  => $is_valid && $sent === [],
    ];
  }

  // What a Concern check-in can do for a patient. Open to anyone whose assessment has had a decision (Reviewed or
  // Not Suitable, in this round or an earlier one). One open Concern at a time: while the open round already has
  // one, the patient is told it is with the doctor. Sent while another round is open, it joins that round.
  // Returns assessment_id, can_start, is_open (a Concern is waiting for the doctor) and joins (it would join).
  function assessment_concern_context(array $records, string $patient_id): array
  {
    $assessment_id = assessment_of_patient($records, $patient_id);
    $record        = $records[$assessment_id] ?? null;
    $is_decided    = $record !== null && (in_array($record['status'], ['reviewed', 'not_suitable'], true)
      || array_intersect(array_column($record['rounds'], 'status'), ['reviewed', 'not_suitable']) !== []);
    $is_open       = $record !== null && assessment_is_open($record);
    $is_pending    = $is_open && ($record['round_reason'] === 'concern'
      || in_array('concern', array_column($record['joined'], 'reason'), true));

    return [
      'assessment_id' => $assessment_id,
      'can_start'     => $is_decided && !$is_pending,
      'is_open'       => $is_pending,
      'joins'         => $is_open && !$is_pending,
    ];
  }

  // After a stop: closes the patient's open refill requests (follow-ups session, seeded on first use) for the
  // products this prescription covers as their latest prescription, as Needs Renewal with the stop reason.
  // $records already holds the stopped prescription. Returns how many were closed.
  function assessment_close_refill_requests(
    array $records,
    array $record,
    array $prescription,
    string $doctor,
    string $today
  ): int {
    $product_ids = array_values(array_filter(
      array_column($prescription['items'], 'product_id'),
      static fn (string $product_id): bool
        => (assessment_prescription_for($records, $record['patient_id'], $product_id)[1]['id'] ?? '')
          === $prescription['id'],
    ));

    if ($product_ids === []) {
      return 0;
    }

    $follow_ups = (static fn (): array => require __DIR__ . '/follow-ups-state.php')();

    return follow_up_close_requests($_SESSION['follow_ups'], $record['patient_id'], $product_ids, [
      'note'    => 'Prescription ' . $prescription['id'] . ' stopped: ' . $prescription['stop_reason'],
      'summary' => $follow_ups['config']['outcomes']['renewal']['summary'],
      'done_by' => $doctor,
    ], $today);
  }
}

require_once __DIR__ . '/dashboard-products-rules.php';
require_once __DIR__ . '/doctors.php';
$assessment_config = require __DIR__ . '/assessments-data.php';
require __DIR__ . '/assessment-quiz-data.php';

$today       = (new DateTimeImmutable('today', new DateTimeZone('Asia/Kuala_Lumpur')))->format('Y-m-d');
$now_time    = (new DateTimeImmutable('now', new DateTimeZone('Asia/Kuala_Lumpur')))->format('H:i');
$signed_in   = $assessment_config['signed_in'];
$queue_path  = $assessment_queue_path ?? 'dashboard/assessments/';
$queue_url   = asset_url($queue_path);
// Alternate queues carry their origin through review links and forms.
$queue_keys  = [
  'dashboard/workflow-list/'         => 'workflow-list',
  'dashboard/workflow-list-sidebar/' => 'workflow-list-sidebar',
];
$queue_query = isset($queue_keys[$queue_path]) ? '&queue=' . $queue_keys[$queue_path] : '';
$review_url  = static fn (string $id): string => asset_url('dashboard/assessment/')
  . '?id=' . rawurlencode($id) . $queue_query;
$doctors     = require __DIR__ . '/doctors-data.php';
$patients    = array_merge(
  array_column(require __DIR__ . '/dashboard-patients-data.php', null, 'id'),
  $assessment_config['patients'],
);
$questions   = array_column($quiz_questions, null, 'id');
$products    = dashboard_products_live();
// Products a care plan can include: active prescription items (Prescription), active basic items (Basic).
$plan_products = static fn (string $requirement): array => array_filter(
  $products,
  static fn (array $product): bool => $product['requirement'] === $requirement && $product['status'] === 'Active',
);

$return_urls = [
  'queue'   => $queue_url,
  'account' => asset_url('account/'),
];

// Seed new sessions and restore missing demo records. Offsets in the seed become dates.
$read_only     = $assessment_read_only ?? false;
// Own scope: the demo file sets its own $patients and $records.
$workflow_demo = (static fn (): array => require __DIR__ . '/workflow-assessments-demo.php')();
$patients      = array_merge($patients, $workflow_demo['patients']);
$seed_records  = array_merge($assessment_config['records'], $workflow_demo['records']);
// The schema tag reseeds sessions stored before a record field was added (times: event times of day).
$seed_version  = md5(serialize($seed_records) . 'schema:times');

if (!isset($_SESSION['assessments']) || (!$read_only && isset($_GET['reset']))
  || ($_SESSION['assessments_seed'] ?? '') !== $seed_version) {
  $_SESSION['assessments']      = [];
  $_SESSION['assessments_seed'] = $seed_version;
}

// One seeded round: offsets become dates; a Reviewed round gets the next plan version and, with a prescription,
// issues it on its decision date. Returns [round, prescription or null].
$seed_round = static function (array $seed, string $assessment_id, int $number, int $plan_version) use (
  $today,
  $now_time
): array {
  $blank = assessment_round_blank();
  $round = array_merge($blank, array_intersect_key($seed, $blank), ['round' => $number]);

  foreach (['submitted', 'claimed_on', 'asked_on', 'decided_on'] as $key) {
    if (isset($seed[$key])) {
      $round[$key] = assessment_date($today, $seed[$key]);
    }
  }

  if (isset($seed['consultation'])) {
    $round['consultation'] = ['done_on' => '', 'message' => ''] + $seed['consultation'];
  }

  $round['thread'] = array_map(static fn (array $entry): array => [
    'question'     => $entry['question'],
    'about'        => array_values(array_filter((array) ($entry['about'] ?? []))),
    'asked_on'     => assessment_date($today, $entry['asked_on']),
    'reply'        => $entry['reply'] ?? '',
    'reply_photos' => 0,
    'replied_on'   => isset($entry['replied_on']) ? assessment_date($today, $entry['replied_on']) : '',
  ], $round['thread']);

  // Demo event times in case order: submitted, claimed, each question and reply, decided.
  $clock     = assessment_demo_clock($assessment_id . '-' . $number, $today, $now_time);
  $submitted = $clock($round['submitted']);
  $claimed   = $clock($round['claimed_on']);
  foreach ($round['thread'] as $index => $entry) {
    $clock($entry['asked_on']);
    $round['thread'][$index]['replied_at'] = $clock($entry['replied_on']);
  }
  $round['times'] = array_filter([
    'submitted' => $submitted,
    'claimed'   => $claimed,
    'decided'   => $clock($round['decided_on']),
  ]);

  $prescription = null;
  if ($round['status'] === 'reviewed') {
    $round['plan_version'] = $plan_version;
  }
  if (isset($seed['prescription'])) {
    $prescription = assessment_prescription(
      $assessment_id,
      $round['decided_on'],
      $seed['prescription']['items'],
      $seed['prescription']['refills'],
      $seed['prescription']['valid_months'],
      $seed['prescription']['used'] ?? 0,
      $plan_version,
    );
    $round['prescription_id'] = $prescription['id'];
  }

  return [$round, $prescription];
};

foreach ($seed_records as $seed) {
  if (isset($_SESSION['assessments'][$seed['id']])) {
    continue;
  }

  // Earlier rounds first, then the current round (the seed's top level).
  $record = [
    'id'            => $seed['id'],
    'patient_id'    => $seed['patient_id'],
    'created'       => '',
    'answers'       => $seed['answers'],
    'notes'         => [],
    'prescriptions' => [],
    'rounds'        => [],
  ];
  $round_seeds = array_merge($seed['rounds'] ?? [], [$seed]);
  $plan_count  = 0;
  $previous    = null;

  foreach ($round_seeds as $index => $round_seed) {
    $plan_count += ($round_seed['status'] ?? 'new') === 'reviewed' ? 1 : 0;
    [$round, $prescription] = $seed_round($round_seed, $seed['id'], $index + 1, $plan_count);
    $round['previous_doctor'] = $previous;
    $previous                 = $round['doctor'] ?? $previous;

    if ($prescription !== null) {
      $record['prescriptions'][$prescription['id']] = $prescription;
    }

    if ($index < count($round_seeds) - 1) {
      $record['rounds'][] = $round + ['answers' => $round_seed['answers'] ?? $seed['answers']];
    } else {
      $record = array_merge($record, $round);
    }
  }

  $record['created'] = $record['rounds'][0]['submitted'] ?? $record['submitted'];
  $record['notes']   = array_map(static fn (array $note): array => [
    'text' => $note['text'],
    'on'   => assessment_date($today, $note['on']),
    'by'   => $record['doctor'],
  ], $seed['notes'] ?? []);

  $_SESSION['assessments'][$record['id']] = assessment_sync($record);
}

// Prescription changes from other pages (refill approvals) write to prescriptions; keep each round's copy current.
foreach ($_SESSION['assessments'] as $id => $record) {
  $_SESSION['assessments'][$id] = assessment_sync($record);
}

if (!isset($_SESSION['assessments_token'])) {
  $_SESSION['assessments_token'] = bin2hex(random_bytes(32));
}

$records = &$_SESSION['assessments'];

// Renewal for the account patient. From a Needs Renewal follow-up (?from=FU-####, kept in the form): that
// follow-up's product, once per follow-up. Otherwise: their latest prescription once it has expired or been
// stopped and no renewal is open. renewal_for builds the same context for any follow-up ID.
$renewal_patient = $assessment_config['account_patient'];
$renewal_url     = static fn (string $from = ''): string => asset_url('account/renewal')
  . ($from !== '' ? '?from=' . rawurlencode($from) : '');
$renewal_for     = static function (string $from) use (&$records, $renewal_patient, $today, $renewal_url): array {
  $from    = preg_match('/^FU-\d+$/D', $from) === 1 ? $from : '';
  $context = assessment_renewal_context(
    $records,
    $renewal_patient,
    $from,
    $from !== '' ? ($_SESSION['follow_ups'][$from] ?? null) : null,
    $today,
  );

  return $context + ['url' => $renewal_url($context['from'])];
};
$renewal_query   = $_POST['from'] ?? $_GET['from'] ?? '';
$renewal         = $renewal_for(is_string($renewal_query) ? $renewal_query : '');

if (!$read_only && ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && ($_POST['action'] ?? '') === 'renewal_submit') {
  require __DIR__ . '/checkin-data.php';

  $renewal_questions = array_merge($checkin_questions, [$questions['health']]);
  $renewal_answers   = [];
  $photo_count       = count(array_filter(
    array_keys($assessment_config['renewal']['photos']),
    static fn (string $key): bool => ($_FILES[$key]['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK,
  ));

  foreach ($renewal_questions as $question) {
    $values = array_values(array_intersect(
      array_filter((array) ($_POST[$question['id']] ?? []), 'is_string'),
      array_column($question['options'], 'value'),
    ));
    $renewal_answers[$question['id']] = $question['type'] === 'multiple' ? $values : array_slice($values, 0, 1);
  }

  $token_ok          = hash_equals(
    $_SESSION['assessments_token'],
    is_string($_POST['token'] ?? null) ? $_POST['token'] : '',
  );

  if (!$token_ok) {
    $_SESSION['renewal_error'] = 'This form has expired. Start your renewal again.';
  } elseif ($renewal['existing'] !== '') {
    // Sent already for this follow-up: back to the account, no second renewal.
    $_SESSION['treatment_flash'] = [
      'tone'  => 'neutral',
      'title' => 'You’ve already sent this renewal. Your doctor will message you on WhatsApp.',
    ];

    header('Location: ' . asset_url('account/'), true, 303);
    exit;
  } elseif (!$renewal['can_start']) {
    $_SESSION['renewal_error'] = 'Your renewal isn’t open. You may have sent it already.';
  } elseif ($photo_count < count($assessment_config['renewal']['photos'])
    || count(array_filter($renewal_answers)) !== count($renewal_questions)) {
    $_SESSION['renewal_error'] = 'Some answers or photos were missing. Start your renewal again.';
  } else {
    // The renewal reopens the patient's one assessment (round reason Renewal), or joins its open round. Health is
    // answered again and replaces the earlier answer; profile and hair answers stay.
    $follow_up = $renewal['from'] !== '' ? $_SESSION['follow_ups'][$renewal['from']] : null;
    $record    = $records[$renewal['assessment_id']];
    $source    = [
      'renewal_of'       => $renewal['previous'][1]['id'] ?? '',
      'source_follow_up' => $renewal['from'],
      'source_order'     => $follow_up['order_id'] ?? '',
      'renewal_product'  => $renewal['product_id'],
      'checkin'          => array_diff_key($renewal_answers, ['health' => true]),
      'photos'           => $photo_count,
    ];

    $record['answers']['health'] = $renewal_answers['health'];
    if (assessment_is_open($record)) {
      $record['joined'][] = $source + ['reason' => 'renewal', 'submitted' => $today];
      $record['replied']  = $record['replied'] || $record['status'] === 'in_review';
    } else {
      $record = assessment_reopen($record, 'renewal', $today, $source + ['times' => ['submitted' => $now_time]]);
    }
    $records[$record['id']] = $record;
    $_SESSION['treatment_flash'] = [
      'tone'  => 'positive',
      'title' => 'Thanks. Your doctor will review your renewal, usually within 24 hours.',
    ];

    header('Location: ' . asset_url('account/'), true, 303);
    exit;
  }

  header('Location: ' . $renewal['url'], true, 303);
  exit;
}

// Concern check-in for the account patient (/account/concern): photos, the check-in questions and an optional
// note. It reopens their assessment as a Concern round, or joins the open round.
$concern = assessment_concern_context($records, $renewal_patient) + ['url' => asset_url('account/concern')];

if (!$read_only && ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && ($_POST['action'] ?? '') === 'concern_submit') {
  require __DIR__ . '/checkin-data.php';

  $concern_answers = [];
  $photo_count     = count(array_filter(
    array_keys($checkin_photos),
    static fn (string $key): bool => ($_FILES[$key]['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK,
  ));
  foreach ($checkin_questions as $question) {
    $values = array_values(array_intersect(
      array_filter((array) ($_POST[$question['id']] ?? []), 'is_string'),
      array_column($question['options'], 'value'),
    ));
    $concern_answers[$question['id']] = $question['type'] === 'multiple' ? $values : array_slice($values, 0, 1);
  }
  $concern_note = is_string($_POST['patient_note'] ?? null)
    ? mb_substr(trim($_POST['patient_note']), 0, $assessment_config['rules']['text_max']) : '';
  $token_ok     = hash_equals(
    $_SESSION['assessments_token'],
    is_string($_POST['token'] ?? null) ? $_POST['token'] : '',
  );

  if (!$token_ok) {
    $_SESSION['concern_error'] = 'This form has expired. Start again.';
  } elseif (!$concern['can_start']) {
    $_SESSION['treatment_flash'] = [
      'tone'  => 'neutral',
      'title' => 'Your doctor is already reviewing your concern. They’ll message you on WhatsApp.',
    ];

    header('Location: ' . asset_url('account/'), true, 303);
    exit;
  } elseif ($photo_count < $checkin_photo_min || count(array_filter($concern_answers)) !== count($checkin_questions)) {
    $_SESSION['concern_error'] = 'Some answers or photos were missing. Start again.';
  } else {
    $record = $records[$concern['assessment_id']];
    $round  = ['checkin' => $concern_answers, 'patient_note' => $concern_note, 'photos' => $photo_count];

    if ($concern['joins']) {
      $record['joined'][] = $round + ['reason' => 'concern', 'submitted' => $today, 'source_follow_up' => ''];
      $record['replied']  = $record['replied'] || $record['status'] === 'in_review';
    } else {
      $record = assessment_reopen($record, 'concern', $today, $round + ['times' => ['submitted' => $now_time]]);
    }
    $records[$record['id']]      = $record;
    $_SESSION['treatment_flash'] = [
      'tone'  => 'positive',
      'title' => 'Thanks. Your doctor will review your concern, usually within 24 hours.',
    ];

    header('Location: ' . asset_url('account/'), true, 303);
    exit;
  }

  header('Location: ' . $concern['url'], true, 303);
  exit;
}

if (!$read_only && ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && isset($_POST['assessment_id'])) {
  $post     = static fn (string $key): string => is_string($_POST[$key] ?? null) ? trim($_POST[$key]) : '';
  $text_max = $assessment_config['rules']['text_max'];
  $rx_rules = $assessment_config['prescription'];
  $record   = $records[$post('assessment_id')] ?? null;
  $action   = $post('action');
  $input    = [
    'outcome'       => $post('outcome'),
    'question'      => mb_substr($post('question'), 0, $text_max),
    'message'       => mb_substr($post('message'), 0, $text_max),
    'note'          => mb_substr($post('note'), 0, $text_max),
    'stop_reason'   => mb_substr($post('stop_reason'), 0, $text_max),
    // Ask the Patient: the answers the question is about ([] for a general question), as "<question ID>:<option>"
    // for one chosen option or a plain question ID for the whole answer; then Request Photo.
    'about'         => array_values(array_unique(array_filter(
      (array) ($_POST['about'] ?? []),
      static function ($id) use ($questions, $record): bool {
        if (!is_string($id)) {
          return false;
        }

        [$question_id, $option] = array_pad(explode(':', $id, 2), 2, null);

        return isset($questions[$question_id])
          && ($option === null || in_array($option, (array) ($record['answers'][$question_id] ?? []), true));
      },
    ))),
    'photo'         => $post('photo') === '1',
    // Care Plan items. Prescription: ticked products with dosage and supply (keyed by product ID), refills and
    // validity. Basic Products Only: recommended products. Unticked rows are ignored.
    'rx_items'      => array_values(array_intersect(
      array_keys($plan_products('Prescription Required')),
      array_filter((array) ($_POST['rx_items'] ?? []), 'is_string'),
    )),
    'rx_dosage'     => array_map(
      static fn ($value): string => is_string($value) ? mb_substr(trim($value), 0, $rx_rules['dosage_max']) : '',
      (array) ($_POST['rx_dosage'] ?? []),
    ),
    'rx_supply'     => array_map(
      static fn ($value): string => is_string($value) ? trim($value) : '',
      (array) ($_POST['rx_supply'] ?? []),
    ),
    // Care Plan switches: which parts the plan has. Consultation: Clinic Visit or Video Call.
    'rx'            => $post('rx') === '1',
    'with_products' => $post('with_products') === '1',
    'consultation'  => $post('consultation') === '1',
    'consult_mode'  => $post('consult_mode'),
    'refills'       => $post('refills'),
    'valid_months'  => $post('valid_months'),
    'products'      => array_values(array_intersect(
      array_keys($plan_products('Basic')),
      array_filter((array) ($_POST['products'] ?? []), 'is_string'),
    )),
  ];
  $is_mine  = $record !== null && $record['doctor'] === $signed_in;
  $error    = '';
  $message  = '';

  // Prescription care plan: at least one item, each with a dosage and a supply, then refills and validity.
  $plan_rx_error = static function (array $input) use ($rx_rules, $products): string {
    if ($input['rx_items'] === []) {
      return 'No prescription items chosen. Choose at least one product.';
    }

    foreach ($input['rx_items'] as $product_id) {
      $name   = $products[$product_id]['name'];
      $supply = filter_var($input['rx_supply'][$product_id] ?? '', FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1, 'max_range' => $rx_rules['supply_max']],
      ]);

      if (($input['rx_dosage'][$product_id] ?? '') === '') {
        return 'The dosage for ' . $name . ' is missing. Write how the patient should use it.';
      }

      if ($supply === false) {
        return 'The supply for ' . $name . ' is missing. Enter 1 to ' . $rx_rules['supply_max'] . ' days per order.';
      }
    }

    $refills = filter_var($input['refills'], FILTER_VALIDATE_INT, [
      'options' => ['min_range' => 1, 'max_range' => $rx_rules['refills_max']],
    ]);

    if ($refills === false) {
      return 'The refills are missing. Enter 1 to ' . $rx_rules['refills_max'] . ' orders.';
    }

    if (!in_array((int) $input['valid_months'], $rx_rules['months'], true)) {
      return 'The validity is missing. Choose how long the prescription lasts.';
    }

    return '';
  };

  // Care Plan parts. The care plan needs at least one part; the consultation outcome may add none.
  $plan_error = static function (array $input, bool $with_consultation) use (
    $plan_rx_error,
    $assessment_config
  ): string {
    $has_consultation = $with_consultation && $input['consultation'];

    if ($with_consultation && !$input['rx'] && !$input['with_products'] && !$has_consultation) {
      return 'The care plan is empty. Turn on Prescription, Recommended Products or Consultation.';
    }

    if ($input['rx'] && ($rx_error = $plan_rx_error($input)) !== '') {
      return $rx_error;
    }

    if ($input['with_products'] && $input['products'] === []) {
      return 'No products chosen. Choose at least one recommended product, or turn Recommended Products off.';
    }

    if ($has_consultation && !isset($assessment_config['consultation']['modes'][$input['consult_mode']])) {
      return 'The consultation type is missing. Choose Clinic Visit or Video Call.';
    }

    return '';
  };

  // The prescription from a valid Care Plan input for a plan version, or null when Prescription is off.
  $plan_prescription = static function (array $input, string $assessment_id, int $plan_version) use ($today): ?array {
    if (!$input['rx']) {
      return null;
    }

    return assessment_prescription(
      $assessment_id,
      $today,
      array_map(static fn (string $product_id): array => [
        'product_id'  => $product_id,
        'dosage'      => $input['rx_dosage'][$product_id],
        'supply_days' => (int) $input['rx_supply'][$product_id],
      ], $input['rx_items']),
      (int) $input['refills'],
      (int) $input['valid_months'],
      0,
      $plan_version,
    );
  };
  // Adds a new prescription to the assessment as the round's own, replacing earlier ones for its products.
  $issue_prescription = static function (array $record, ?array $prescription) use ($signed_in, $today): array {
    if ($prescription === null) {
      return $record;
    }

    $record                    = assessment_replace_prescriptions($record, $prescription, $signed_in, $today);
    $record['prescription_id'] = $prescription['id'];

    return assessment_sync($record);
  };

  if (!hash_equals($_SESSION['assessments_token'], $post('token'))) {
    $error = 'This form has expired. Reload the page and try again.';
  } elseif ($record === null) {
    $error = 'This assessment could not be found. Go back to Assessments and choose another.';
  } elseif ($action === 'claim') {
    // Unclaimed: New, or Awaiting Patient after a release (it stays Awaiting until the patient replies).
    if ($record['doctor'] !== null || !in_array($record['status'], ['new', 'awaiting'], true)) {
      // Name the doctor who got there first and point back to Open.
      $claimed_by = doctor_short_name($doctors, $record['doctor'] ?? null);
      $taken_by   = $claimed_by !== ''
        ? $claimed_by . ' claimed this assessment first.'
        : 'Another doctor has already claimed this assessment.';
      $error      = $record['doctor'] === $signed_in
        ? 'You already claimed this assessment. It’s in Mine.'
        : $taken_by . ' Choose another from Open.';
    } else {
      $record  = array_merge($record, [
        'status'      => $record['status'] === 'new' ? 'in_review' : $record['status'],
        'doctor'      => $signed_in,
        'claimed_on'  => $today,
        'released_by' => null,
        'released_on' => '',
        'times'       => array_merge($record['times'] ?? [], ['claimed' => $now_time, 'released' => '']),
      ]);
      $message = 'Assessment claimed for ' . ($patients[$record['patient_id']]['name'] ?? $record['patient_id'])
        . '. It’s now in Mine.';
      // Queue flash: a Review button straight to the case just claimed.
      $flash_review = $review_url($record['id']);
    }
  } elseif ($action === 'release') {
    // Claiming doctor, before a decision. Notes and the question thread stay with the case.
    if (!$is_mine || !in_array($record['status'], ['in_review', 'awaiting'], true)) {
      $error = 'Only the doctor who claimed this assessment can release it, before a decision.';
    } else {
      $record  = array_merge($record, [
        'status'      => $record['status'] === 'awaiting' ? 'awaiting' : 'new',
        'doctor'      => null,
        'claimed_on'  => '',
        'released_by' => $signed_in,
        'released_on' => $today,
        'times'       => array_merge($record['times'] ?? [], ['claimed' => '', 'released' => $now_time]),
      ]);
      $message = 'Assessment released. It’s back in Open for any doctor to claim.';
    }
  } elseif ($action === 'patient_reply') {
    // From /account (assets/js/account-reply.js). Photos are counted, not stored.
    $last   = array_key_last($record['thread']);
    $photos = max(0, min(4, (int) $post('photos')));

    if ($record['patient_id'] !== $assessment_config['account_patient'] || $record['status'] !== 'awaiting'
      || $last === null) {
      $error = 'This assessment isn’t waiting for your reply.';
    } elseif ($input['message'] === '' && $photos === 0) {
      $error = 'Your reply is empty. Write a message or add a photo.';
    } else {
      $record['thread'][$last] = array_merge($record['thread'][$last], [
        'reply'        => $input['message'],
        'reply_photos' => $photos,
        'replied_on'   => $today,
        'replied_at'   => $now_time,
      ]);
      // A released case has no doctor: the reply returns it to New for any doctor to claim.
      $record = array_merge($record, [
        'status'  => $record['doctor'] === null ? 'new' : 'in_review',
        'replied' => true,
      ]);
    }
  } elseif ($action === 'note') {
    if (!$is_mine) {
      $error = 'Only the doctor who claimed this assessment can add notes.';
    } elseif ($input['note'] === '') {
      $error = 'The note is empty. Write a note, then add it.';
    } else {
      $record['notes'][] = ['text' => $input['note'], 'on' => $today, 'by' => $signed_in];
      $message           = 'Note added.';
    }

    if ($error !== '') {
      $_SESSION['assessments_old'] = $input + ['action' => $action];
    }
  } elseif ($action === 'demo_reply') {
    $last = array_key_last($record['thread']);

    if (!$is_mine || $record['status'] !== 'awaiting' || $last === null) {
      $error = 'This assessment isn’t waiting for a reply.';
    } else {
      $record['thread'][$last]['reply']      = $assessment_config['demo_reply'];
      $record['thread'][$last]['replied_on'] = $today;
      $record['thread'][$last]['replied_at'] = $now_time;
      $record  = array_merge($record, ['status' => 'in_review', 'replied' => true]);
      $message = 'Demo reply added. The assessment is back in review.';
    }
  } elseif ($action === 'decide') {
    if (!$is_mine) {
      $error = 'Only the doctor who claimed this assessment can decide on it.';
    } elseif ($record['status'] === 'awaiting') {
      $error = 'This assessment is waiting for the patient’s reply. Decide once they reply.';
    } elseif ($record['status'] !== 'in_review') {
      $error = 'A decision is already recorded for this assessment.';
    } elseif (!isset($assessment_config['outcomes'][$input['outcome']])) {
      $error = 'The decision is missing. Choose Ask Patient, Record Care Plan or Not Suitable.';
    } elseif ($input['outcome'] === 'ask' && $input['question'] === '') {
      $error = 'The question is missing. Write what you need from the patient.';
    } elseif ($input['outcome'] === 'plan') {
      $error = $plan_error($input, true);
    }

    if ($error === '' && $input['outcome'] !== 'ask' && $input['message'] === '') {
      $error = 'The message for the patient is missing. Explain the decision and the next step.';
    }

    if ($error === '') {
      if ($input['note'] !== '') {
        $record['notes'][] = ['text' => $input['note'], 'on' => $today, 'by' => $signed_in];
      }

      if ($input['outcome'] === 'ask') {
        // One question per round, about any number of answers; items keeps the shape thread views read.
        $record['thread'][] = [
          'question'     => $input['question'],
          'items'        => [['about' => $input['about'], 'text' => $input['question'], 'photo' => $input['photo']]],
          'about'        => $input['about'],
          'asked_on'     => $today,
          'reply'        => '',
          'reply_photos' => 0,
          'replied_on'   => '',
          'replied_at'   => '',
        ];
        $record  = array_merge($record, ['status' => 'awaiting', 'asked_on' => $today, 'replied' => false]);
        $message = 'Question sent. The assessment waits for the patient’s reply.';
      } else {
        $is_plan      = $input['outcome'] === 'plan';
        $plan_version = $is_plan ? assessment_next_plan_version($record) : 0;
        $prescription = $is_plan ? $plan_prescription($input, $record['id'], $plan_version) : null;
        $products     = $is_plan && $input['with_products'] ? $input['products'] : [];
        $consultation = $is_plan && $input['consultation']
          ? ['mode' => $input['consult_mode'], 'status' => 'pending', 'done_on' => '', 'message' => '']
          : null;
        $record       = $issue_prescription(array_merge($record, [
          'status'       => $is_plan ? 'reviewed' : 'not_suitable',
          'decision'     => $is_plan ? assessment_plan_decision($prescription, $products, $consultation) : '',
          'message'      => $input['message'],
          'decided_on'   => $today,
          'times'        => array_merge($record['times'] ?? [], ['decided' => $now_time]),
          'replied'      => false,
          'plan_version' => $plan_version,
          'products'     => $products,
          'consultation' => $consultation,
        ]), $prescription);
        $message      = $is_plan ? 'Care plan recorded as Plan v' . $plan_version . '.' : 'Marked as not suitable.';
      }
    } else {
      $_SESSION['assessments_old'] = $input + ['action' => $action];
    }
  } elseif ($action === 'consult_outcome') {
    // After the clinic visit or video call: the same plan parts without a consultation, all optional. A
    // prescription can be added only when the plan has none yet.
    if (!$is_mine) {
      $error = 'Only the doctor who recorded this care plan can record the consultation outcome.';
    } elseif ($record['status'] !== 'reviewed' || !assessment_consultation_pending($record)) {
      $error = 'This assessment has no consultation waiting for an outcome.';
    } elseif ($input['rx'] && $record['prescription'] !== null) {
      $error = 'Prescription ' . $record['prescription']['id'] . ' is already issued for this assessment.';
    } else {
      $error = $plan_error($input, false);
    }

    if ($error === '' && $input['message'] === '') {
      $error = 'The message for the patient is missing. Explain the outcome and the next step.';
    }

    if ($error === '') {
      $new_rx       = $record['prescription'] === null
        ? $plan_prescription($input, $record['id'], $record['plan_version'])
        : null;
      $products     = array_values(array_unique(array_merge(
        $record['products'],
        $input['with_products'] ? $input['products'] : [],
      )));
      $consultation = array_merge($record['consultation'], [
        'status'  => 'done',
        'done_on' => $today,
        'message' => $input['message'],
      ]);
      $record       = $issue_prescription(array_merge($record, [
        'products'     => $products,
        'consultation' => $consultation,
        'decision'     => assessment_plan_decision($record['prescription'] ?? $new_rx, $products, $consultation),
      ]), $new_rx);
      $message      = 'Consultation outcome recorded.';
    } else {
      $_SESSION['assessments_old'] = $input + ['action' => $action];
    }
  } elseif ($action === 'stop') {
    // Any doctor can stop an issued prescription (prescription_id, default the round's own); no edits after issue,
    // so a new plan follows in a new round.
    $rx_id     = $post('prescription_id') !== '' ? $post('prescription_id') : $record['prescription_id'];
    $stopping  = $record['prescriptions'][$rx_id] ?? null;
    $rx_status = $stopping !== null ? assessment_prescription_status($stopping, $today) : '';

    if (!in_array($rx_status, ['ready', 'active'], true)) {
      $error = 'This prescription can’t be stopped. It has already ended.';
    } elseif ($input['stop_reason'] === '') {
      $error = 'The reason is missing. Write why you’re stopping this prescription.';
      $_SESSION['assessments_old'] = $input + ['action' => $action];
    } else {
      $stopping = array_merge($stopping, [
        'stopped_on'  => $today,
        'stopped_by'  => $signed_in,
        'stop_reason' => $input['stop_reason'],
      ]);
      $record['prescriptions'][$rx_id] = $stopping;
      $record  = assessment_sync($record);
      $message = 'Prescription ' . $rx_id . ' stopped. No more refills can be ordered.';

      // Open refill requests this prescription covered close as Needs Renewal, with the stop reason as the note.
      $closed_requests = assessment_close_refill_requests(
        array_merge($records, [$record['id'] => $record]),
        $record,
        $stopping,
        $doctors[$signed_in]['name'] ?? $signed_in,
        $today,
      );
      if ($closed_requests > 0) {
        $message .= ' ' . $closed_requests . ($closed_requests === 1 ? ' refill request' : ' refill requests')
          . ' closed as Needs Renewal.';
      }
    }
  } else {
    $error = 'This action isn’t available. Reload the page and try again.';
  }

  if ($error === '') {
    $records[$record['id']] = $record;
  }

  // Patient replies post in the background from /account; the dashboard flash is for staff actions only.
  if ($action !== 'patient_reply') {
    $_SESSION['assessments_flash'] = $error === ''
      ? ['tone' => 'positive', 'title' => $message, 'review_href' => $flash_review ?? '']
      : ['tone' => 'negative', 'title' => $error];
  } elseif ($error !== '') {
    http_response_code(422);
    exit;
  }

  // Review page: reopen the tab holding the form just used (Review: ask, demo reply; Patient: note; else Outcome).
  $is_ask     = $action === 'demo_reply' || ($action === 'decide' && $input['outcome'] === 'ask');
  $review_tab = $is_ask ? 'review' : ($action === 'note' ? 'patient' : 'outcome');
  $return     = $post('return') === 'review' && $record !== null
    ? $review_url($record['id']) . '&tab=' . $review_tab
    : ($return_urls[$post('return')] ?? $queue_url);
  // Claimed from a queue: ?case= lets Assessments select the view containing the claimed case.
  if ($action === 'claim' && $error === '' && $return === $queue_url) {
    $return .= '?case=' . rawurlencode($record['id']);
  }

  header('Location: ' . $return, true, 303);
  exit;
}

$flash         = $read_only ? null : ($_SESSION['assessments_flash'] ?? null);
$old           = $read_only ? [] : ($_SESSION['assessments_old'] ?? []);
$renewal_error = $read_only ? '' : ($_SESSION['renewal_error'] ?? '');
$concern_error = $read_only ? '' : ($_SESSION['concern_error'] ?? '');
if (!$read_only) {
  unset($_SESSION['assessments_flash'], $_SESSION['assessments_old'], $_SESSION['renewal_error'],
    $_SESSION['concern_error']);
}

// Unclaimed: New, and Awaiting Patient cases released by their doctor; oldest first. Mine: patient replies, then In Review (oldest first), then Awaiting Patient, then
// reviewed plans waiting for a consultation outcome.
// Reviewed: decided within the window, newest first, all doctors.
// All: every active case from all doctors (also in the groups above), oldest first.
$queue       = ['unclaimed' => [], 'mine' => [], 'reviewed' => [], 'all' => []];
$mine_rank    = static function (array $record): int {
  if ($record['replied']) {
    return 0;
  }

  return ['awaiting' => 2, 'reviewed' => 3][$record['status']] ?? 1;
};
$reviewed_cut = assessment_date($today, -$assessment_config['rules']['reviewed_days']);

foreach ($records as $record) {
  if (in_array($record['status'], ['new', 'in_review', 'awaiting'], true) || assessment_consultation_pending($record)) {
    $queue['all'][] = $record;
  }
  if ($record['status'] === 'new' || ($record['status'] === 'awaiting' && $record['doctor'] === null)) {
    $queue['unclaimed'][] = $record;
  } elseif ($record['doctor'] === $signed_in && (in_array($record['status'], ['in_review', 'awaiting'], true)
    || assessment_consultation_pending($record))) {
    $queue['mine'][] = $record;
  } elseif (in_array($record['status'], ['reviewed', 'not_suitable'], true) && $record['decided_on'] >= $reviewed_cut) {
    $queue['reviewed'][] = $record;
  }
}

usort($queue['unclaimed'], static fn (array $a, array $b): int => strcmp($a['submitted'], $b['submitted']));
usort($queue['mine'], static fn (array $a, array $b): int => [$mine_rank($a), $a['submitted']]
  <=> [$mine_rank($b), $b['submitted']]);
usort($queue['all'], static fn (array $a, array $b): int => strcmp($a['submitted'], $b['submitted']));
usort($queue['reviewed'], static fn (array $a, array $b): int => strcmp($b['decided_on'], $a['decided_on']));

return [
  'config'      => $assessment_config,
  'records'     => $records,
  'queue'       => $queue,
  'patients'    => $patients,
  'doctors'     => $doctors,
  'questions'   => $questions,
  'products'    => $products,
  'signed_in'   => $signed_in,
  'today'       => $today,
  'token'       => $_SESSION['assessments_token'],
  'flash'       => $flash,
  'queue_url'   => $queue_url,
  'review_url'  => $review_url,
  'old'         => $old,
  'renewal'     => $renewal + ['error' => $renewal_error],
  'renewal_for' => $renewal_for,
  'concern'     => $concern + ['error' => $concern_error],
];
