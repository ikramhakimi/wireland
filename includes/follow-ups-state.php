<?php

/**
 * State: Follow-ups (demo)
 * Purpose: Follow-up records for the current browser session, the rules that close one record and open the
 *          next, and the lists the dashboard queues and client account read. They share the session.
 * Structure: helpers (dates, WhatsApp, rules), session store seeded from includes/follow-ups-data.php,
 *            POST handler (Post/Redirect/Get), lookups.
 * Rules: Going Well closes the chain. Needs Doctor from Operations opens a doctor follow-up due today; from the
 *        doctor it opens another doctor review after 7, 14 or 30 days. No Reply opens a retry with the same team
 *        after retry_days, up to max_attempts; the last one closes the chain.
 * Self check-in: the client's answers close the due record (or follow Going Well on a prescription). Stopped,
 *        worse or side effects hand over to the doctor; a prescription refill also goes to the doctor to approve
 *        (request 'refill'). Approve Refill needs the client's prescription for the product with orders left;
 *        it uses one order of the prescription (session store of includes/assessments-state.php). When the
 *        prescription is stopped, expired or used up, Needs Renewal closes the request instead (note required;
 *        the client summary defaults to the renewal text). Stopping a prescription closes its open requests.
 * Data: returns config, products, today, records (id => record), queue (team and order filters, groups, completed),
 *       team_counts (team key, '' for all => group => size, order filter only), token, flash, treatment_flash, chains (client id => current record per order and product, by parent
 *       link (follow_up_chain_latest), newest delivery first),
 *       prescription_of (callable: client ID, product ID, optional prescription ID => prescription view data).
 *       refill_order_status (callable: record and product => eligibility and existing refill order for the chain).
 *       Read-only callers can set $follow_up_read_only to preserve the active queue and its messages.
 *       Dashboard variants can supply $follow_up_queue_path and $follow_up_queue_params for form redirects.
 *       Staff queues set $follow_up_refill_orders to accept the demo refill order POST.
 *       Assessment reviews set $follow_up_refill_client to scope decisions and feedback to doctor records opened
 *       by that client's self check-ins, and $follow_up_refill_assessment for where each can be decided
 *       (can_decide: callable record => bool, the rule the handler enforces).
 */

if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

$follow_up_doctor = (require __DIR__ . '/doctors-data.php')['rujhan']['name'];
require_once __DIR__ . '/dashboard-products-rules.php';
$products         = dashboard_products_live();
$timezone         = new DateTimeZone('Asia/Kuala_Lumpur');
$today            = (new DateTimeImmutable('today', $timezone))->format('Y-m-d');
$read_only        = $follow_up_read_only ?? false;
$refill_client   = $follow_up_refill_client ?? null;
$refill_source    = $follow_up_refill_assessment ?? null;
$decision_flash   = $refill_client === null ? 'follow_ups_flash' : 'assessment_refill_flash';
$reset_demo       = !$read_only && $refill_client === null && isset($_GET['reset']);
[, $follow_up_config, $seed_date] = (static fn (bool $reset_demo, string $today): array =>
  require __DIR__ . '/orders-follow-ups-session.php')($reset_demo, $today);

$directory_clients = array_merge(
  require __DIR__ . '/dashboard-clients-data.php',
  $_SESSION['dashboard_clients'] ?? [],
);
foreach ($directory_clients as $client) {
  $follow_up_config['clients'][$client['id']] ??= ['name' => $client['name'], 'phone' => $client['phone']];
}

if (!function_exists('follow_up_date')) {
  function follow_up_date(string $date, int $days): string
  {
    return (new DateTimeImmutable($date))->modify(($days >= 0 ? '+' : '') . $days . ' days')->format('Y-m-d');
  }
}

if (!function_exists('follow_up_days_between')) {
  function follow_up_days_between(string $from, string $to): int
  {
    return (int) (new DateTimeImmutable($from))->diff(new DateTimeImmutable($to))->format('%r%a');
  }
}

if (!function_exists('follow_up_label_date')) {
  function follow_up_label_date(string $date): string
  {
    return (new DateTimeImmutable($date))->format('j M Y');
  }
}

if (!function_exists('follow_up_interval')) {
  /**
   * Days from delivery to the first follow-up: the product's own interval, or the clinic default.
   */
  function follow_up_interval(array $product, int $default): int
  {
    $is_custom = ($product['follow_up'] ?? '') === 'Product-specific Interval'
      && (int) ($product['interval'] ?? 0) > 0;

    return $is_custom ? (int) $product['interval'] : $default;
  }
}

if (!function_exists('follow_up_absolute_url')) {
  function follow_up_absolute_url(string $path): string
  {
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host   = preg_replace('/[^a-z0-9.:-]/i', '', $_SERVER['HTTP_HOST'] ?? 'localhost');

    return $scheme . '://' . $host . $path;
  }
}

if (!function_exists('follow_up_whatsapp')) {
  /**
   * wa.me link with a prefilled message. Malaysian numbers starting with 0 get the 60 country code.
   */
  function follow_up_whatsapp(string $phone, string $text): string
  {
    $digits = preg_replace('/\D/', '', $phone);
    $digits = substr($digits, 0, 1) === '0' ? '6' . $digits : $digits;

    return 'https://wa.me/' . $digits . '?text=' . rawurlencode($text);
  }
}

if (!function_exists('follow_up_message')) {
  /**
   * Prefilled WhatsApp text for an open follow-up. Attempt and team change the wording; the order number sets
   * what to expect at this point of the hair growth journey.
   */
  function follow_up_message(array $record, string $first_name, string $product_name, string $doctor): string
  {
    if ($record['team'] === 'doctor') {
      return 'Hi ' . $first_name . ', this is ' . $doctor . ' from RR HairClinic. Our team told me about your '
        . $product_name . '. Could you tell me how your scalp has been this week?';
    }

    if ($record['attempt'] > 1) {
      return 'Hi ' . $first_name . ', RR HairClinic here again. We’d like to know how your ' . $product_name
        . ' is going. Reply when it suits you.';
    }

    $expectations = [
      1 => 'Some extra shedding in the first weeks can be normal.',
      2 => 'Changes are often still hard to see at this point.',
    ];

    return 'Hi ' . $first_name . ', this is RR HairClinic. How is your ' . $product_name . ' going so far? '
      . ($expectations[$record['cycle']] ?? 'Most people see changes after 3 to 6 months.')
      . ' Let us know if you’ve noticed any side effects, and whether you’d like your next supply.';
  }
}

if (!function_exists('follow_up_refill_message')) {
  /**
   * Prefilled WhatsApp text with the refill link. Prescription products go through a check-in first,
   * because the doctor approves every prescription refill; once approved, the link goes to the product.
   */
  function follow_up_refill_message(string $first_name, array $product, bool $approved = false): string
  {
    if ($approved) {
      return 'Hi ' . $first_name . ', your doctor approved your next ' . $product['name'] . '. Order it here: '
        . follow_up_absolute_url(asset_url('product/?id=' . rawurlencode($product['id'])));
    }

    if (($product['requirement'] ?? '') === 'Prescription Required') {
      return 'Hi ' . $first_name . ', before your next ' . $product['name'] . ', please complete a short check-in '
        . 'so your doctor can approve the refill: ' . follow_up_absolute_url(asset_url('account'));
    }

    return 'Hi ' . $first_name . ', here is the link to reorder your ' . $product['name'] . ': '
      . follow_up_absolute_url(asset_url('product/?id=' . rawurlencode($product['id'])));
  }
}

if (!function_exists('follow_up_renewal_message')) {
  /**
   * Prefilled WhatsApp text with the renewal link, for a refill request closed as Needs Renewal. The link carries
   * the follow-up ID, so the renewal covers that product and order.
   */
  function follow_up_renewal_message(string $first_name, array $product, string $follow_up_id): string
  {
    return 'Hi ' . $first_name . ', your doctor can’t approve another ' . $product['name'] . ' on your current '
      . 'prescription. Please renew it here, so your doctor can review your treatment: '
      . follow_up_absolute_url(asset_url('account/renewal') . '?from=' . rawurlencode($follow_up_id));
  }
}

if (!function_exists('follow_up_close_requests')) {
  /**
   * Closes a client's open refill requests for the given products as Needs Renewal. Used when a doctor stops
   * the prescription that covers them. Returns how many were closed.
   */
  function follow_up_close_requests(
    array &$records,
    string $client_id,
    array $product_ids,
    array $entry,
    string $today
  ): int {
    $closed = 0;

    foreach ($records as $id => $record) {
      $is_match = $record['client_id'] === $client_id && $record['outcome'] === ''
        && ($record['request'] ?? '') === 'refill' && in_array($record['product_id'], $product_ids, true);

      if (!$is_match) {
        continue;
      }

      $records[$id] = array_merge($record, $entry, ['outcome' => 'renewal', 'refill' => '', 'done_on' => $today]);
      $closed++;
    }

    return $closed;
  }
}

if (!function_exists('follow_up_close')) {
  /**
   * Closes an open record with the recorded outcome and returns [closed record, next record or null].
   * $input holds a validated outcome, refill, review_days, note and summary.
   */
  function follow_up_close(array $record, array $input, string $today, array $rules, string $next_id): array
  {
    $closed = array_merge($record, [
      'outcome' => $input['outcome'],
      'refill'  => $input['outcome'] === 'ok' ? $input['refill'] : '',
      'note'    => $input['note'],
      'summary' => $input['summary'],
      'done_by' => $input['done_by'],
      'done_on' => $today,
    ]);
    $next = [
      'id'            => $next_id,
      'parent_id'     => $record['id'],
      'client_id'     => $record['client_id'],
      'order_id'      => $record['order_id'],
      'product_id'    => $record['product_id'],
      'journey_start' => $record['journey_start'],
      'delivered'     => $record['delivered'],
      'cycle'         => $record['cycle'],
    ];

    if ($input['outcome'] === 'issue') {
      $is_doctor = $record['team'] === 'doctor';

      return [$closed, $next + [
        'attempt' => 1,
        'team'    => 'doctor',
        'due'     => $is_doctor ? follow_up_date($today, $input['review_days']) : $today,
        // Review Again on a refill request keeps it a refill request.
        'request' => $is_doctor ? ($record['request'] ?? '') : '',
      ]];
    }

    if ($input['outcome'] === 'no_response' && $record['attempt'] < $rules['max_attempts']) {
      return [$closed, $next + [
        'attempt' => $record['attempt'] + 1,
        'team'    => $record['team'],
        'due'     => follow_up_date($today, $rules['retry_days']),
      ]];
    }

    return [$closed, null];
  }
}

if (!function_exists('follow_up_self_outcome')) {
  /**
   * Outcome of a client's self check-in: stopped, worse or any side effect goes to the doctor.
   */
  function follow_up_self_outcome(array $answers): string
  {
    $is_issue = ($answers['usage'][0] ?? '') === 'stopped'
      || ($answers['change'][0] ?? '') === 'worse'
      || ($answers['side_effects'] ?? []) !== ['none'];

    return $is_issue ? 'issue' : 'ok';
  }
}

if (!function_exists('follow_up_self_note')) {
  /**
   * Staff note from the check-in answers: "Photos: N", then one "Question answer" line per question. The
   * structured answers are kept on the record too (checkin, photos) for the check-in cards.
   */
  function follow_up_self_note(array $answers, array $questions, int $photo_count): string
  {
    $lines = ['Photos: ' . $photo_count];

    foreach ($questions as $question) {
      $labels  = array_column($question['options'], 'label', 'value');
      $chosen  = array_map(
        static fn (string $value): string => $labels[$value] ?? $value,
        $answers[$question['id']] ?? [],
      );
      $lines[] = $question['title'] . ' ' . implode(', ', $chosen);
    }

    return implode("\n", $lines);
  }
}

if (!function_exists('follow_up_checkin_of')) {
  /**
   * The self check-in that opened a doctor record: its parent, or the parent of the unbroken run of doctor
   * records above it (Review Again and No Reply successors). Null for any other record. $records is keyed by ID.
   */
  function follow_up_checkin_of(array $records, array $record): ?array
  {
    if ($record['team'] !== 'doctor') {
      return null;
    }

    $parent = $records[$record['parent_id']] ?? null;
    for ($depth = 0; $parent !== null && $parent['team'] === 'doctor' && $depth < 20; $depth++) {
      $parent = $records[$parent['parent_id']] ?? null;
    }

    return $parent !== null && ($parent['source'] ?? '') === 'self' ? $parent : null;
  }
}

if (!function_exists('follow_up_checkins')) {
  /**
   * A client's self check-ins (/account/treatment/checkin), newest first, shaped for
   * dashboard/assessment-checkins. $follow_ups is this file's returned state; $questions are the check-in
   * questions (includes/checkin-data.php), which label the saved answers.
   * Each check-in carries the doctor record it opened (follow_up_checkin_of; the latest in its run) as request,
   * its kind ('refill' for a prescription refill request, 'review' for a clinical review) and its state as
   * decision: Needs Approval or the due timing while open, then the decision with the doctor and date.
   */
  function follow_up_checkins(array $follow_ups, string $client_id, array $questions): array
  {
    $config   = $follow_ups['config'];
    $outcomes = $config['outcomes'];
    $today    = $follow_ups['today'];
    $records  = array_column($follow_ups['records'], null, 'id');
    $own      = array_filter(
      $records,
      static fn (array $entry): bool => $entry['client_id'] === $client_id && ($entry['source'] ?? '') === 'self',
    );
    $opened   = [];

    foreach ($records as $record) {
      $checkin = $record['client_id'] === $client_id ? follow_up_checkin_of($records, $record) : null;
      if ($checkin !== null) {
        $opened[$checkin['id']][$record['id']] = $record;
      }
    }

    // The latest record of each run: the one no other record in the run continues.
    $requests = array_map(static function (array $run): array {
      $parents = array_column($run, 'parent_id');
      $leaves  = array_filter($run, static fn (array $record): bool => !in_array($record['id'], $parents, true));

      return array_values($leaves)[0] ?? end($run);
    }, $opened);

    usort($own, static fn (array $a, array $b): int => [$b['done_on'], $b['id']] <=> [$a['done_on'], $a['id']]);

    $decision = static function (?array $request) use ($config, $outcomes, $today): array {
      if ($request === null) {
        return [];
      }

      if ($request['outcome'] === '') {
        $timing = $request['due'] < $today ? ['label' => 'Overdue', 'tone' => 'attention']
          : ($request['due'] === $today ? ['label' => 'Due Today', 'tone' => 'info']
            : ['label' => 'Upcoming', 'tone' => 'neutral']);

        return [
          'badge' => ($request['request'] ?? '') === 'refill' ? $config['approval']['pending'] : $timing,
          'text'  => 'Doctor · Due ' . follow_up_label_date($request['due']),
        ];
      }

      $outcome = $outcomes[$request['outcome']] ?? [];

      return [
        'badge' => ($request['request'] ?? '') === 'refill' && $request['outcome'] === 'ok'
          ? $config['approval']['approved'] : [
            'label' => $outcome['doctor_label'] ?? $outcome['label'] ?? '',
            'tone'  => $outcome['tone'] ?? 'neutral',
          ],
        'text'  => implode(' · ', array_filter([
          $request['done_by'],
          $request['done_on'] !== '' ? follow_up_label_date($request['done_on']) : '',
          $request['refill_prescription_id'] ?? '',
        ], 'strlen')),
      ];
    };

    // The client sends the angles in this order.
    $photo_views = ['Top', 'Front', 'Parting'];
    // One row per question, in question order: its title and the chosen option labels.
    $answers     = static function (array $checkin) use ($questions): array {
      return array_map(static function (array $question) use ($checkin): array {
        $labels = array_column($question['options'], 'label', 'value');

        return [
          'label' => $question['title'],
          'value' => implode(', ', array_map(
            static fn (string $value): string => $labels[$value] ?? $value,
            (array) ($checkin[$question['id']] ?? []),
          )),
        ];
      }, $questions);
    };

    return array_map(static fn (array $entry): array => [
      'answers'  => $answers($entry['checkin'] ?? []),
      'photos'   => array_slice($photo_views, 0, (int) ($entry['photos'] ?? 0)),
      'id'       => $entry['id'],
      'request'  => $requests[$entry['id']] ?? null,
      'kind'     => isset($requests[$entry['id']])
        ? (($requests[$entry['id']]['request'] ?? '') === 'refill' ? 'refill' : 'review') : '',
      'decision' => $decision($requests[$entry['id']] ?? null),
      'product'  => $follow_ups['products'][$entry['product_id']]['name'] ?? $entry['product_id'],
      'order'    => $entry['order_id'] . ' · Order ' . $entry['cycle'],
      'date'     => follow_up_label_date($entry['done_on']),
      'outcome'  => [
        'label' => $outcomes[$entry['outcome']]['label'] ?? '',
        'tone'  => $outcomes[$entry['outcome']]['tone'] ?? 'neutral',
      ],
      'refill'   => $config['refills'][$entry['refill']] ?? '',
    ], array_values($own));
  }
}

if (!function_exists('follow_up_can_check_in')) {
  /**
   * A client can check in once per chain: when the operations follow-up is due or overdue, after Going Well
   * with a prescription refill still to approve, or after we couldn't reach them.
   */
  function follow_up_can_check_in(array $latest, array $chain, array $product, string $today): bool
  {
    if (in_array('self', array_column($chain, 'source'), true) || ($latest['delivery'] ?? null) !== null) {
      return false;
    }

    $is_due    = $latest['outcome'] === '' && $latest['team'] === 'ops' && $latest['due'] <= $today;
    $is_refill = $latest['outcome'] === 'ok' && in_array($latest['refill'], ['yes', 'later'], true)
      && ($product['requirement'] ?? '') === 'Prescription Required';

    $is_closed = $latest['outcome'] === 'no_response';

    return $is_due || $is_refill || $is_closed;
  }
}

if (!function_exists('follow_up_refill_placement')) {
  /**
   * Whether an approved prescription refill can still become an order. $prescription is the prescription saved on
   * the approval, looked up again for the record's client and product (null when it no longer covers them).
   * Stopped or past valid_until blocks placement. Reaching the refill limit through this approval doesn't, and
   * placement never uses another order. Returns eligible, reason (flash text) and label (short row text).
   */
  function follow_up_refill_placement(string $prescription_id, ?array $prescription, string $today): array
  {
    $renewal = ' The client needs a renewal before another order.';

    if ($prescription === null) {
      return [
        'eligible' => false,
        'reason'   => 'Prescription ' . $prescription_id . ' no longer covers this product.' . $renewal,
        'label'    => $prescription_id . ' unavailable · Needs renewal',
      ];
    }

    if (($prescription['stopped_on'] ?? '') !== '') {
      return [
        'eligible' => false,
        'reason'   => 'Prescription ' . $prescription_id . ' was stopped on '
          . follow_up_label_date($prescription['stopped_on']) . '.' . $renewal,
        'label'    => $prescription_id . ' stopped · Needs renewal',
      ];
    }

    if ($prescription['valid_until'] < $today) {
      return [
        'eligible' => false,
        'reason'   => 'Prescription ' . $prescription_id . ' expired on '
          . follow_up_label_date($prescription['valid_until']) . '.' . $renewal,
        'label'    => $prescription_id . ' expired · Needs renewal',
      ];
    }

    return ['eligible' => true, 'reason' => '', 'label' => ''];
  }
}

if (!function_exists('follow_up_chain_latest')) {
  /**
   * The current record of one chain (same order and product): the record no other record in the chain names as
   * its parent. IDs don't follow attempt order in the seed, so the highest ID is only a tie-break.
   */
  function follow_up_chain_latest(array $chain): ?array
  {
    $parents = array_column($chain, 'parent_id');
    $latest  = null;

    foreach ($chain as $record) {
      if (in_array($record['id'], $parents, true)) {
        continue;
      }
      if ($latest === null || (int) substr($record['id'], 3) > (int) substr($latest['id'], 3)) {
        $latest = $record;
      }
    }

    return $latest;
  }
}

if (!function_exists('follow_up_blank')) {
  // Defaults for open records, including staff source and optional client check-in indicators.
  function follow_up_blank(): array
  {
    return [
      'outcome'                => '',
      'refill'                 => '',
      'note'                   => '',
      'summary'                => '',
      'done_by'                => '',
      'source'                 => '',
      'suggest'                => false,
      'request'                => '',
      'refill_order'           => '',
      'refill_prescription_id' => '',
      // Self check-ins only: answers keyed by question ID (option values) and the number of photos sent.
      'checkin'                => [],
      'photos'                 => 0,
    ];
  }
}

if (!function_exists('follow_up_next_record_id')) {
  function follow_up_next_record_id(array $records): string
  {
    $numbers = array_map(static fn (string $id): int => (int) substr($id, 3), array_keys($records));

    return 'FU-' . ($numbers === [] ? 1 : max($numbers) + 1);
  }
}

if (!function_exists('follow_up_open_for_delivery')) {
  /** Build the first Operations attempt, or return null when the order and product already have a chain. */
  function follow_up_open_for_delivery(array $records, array $order, array $item, array $products, array $rules): ?array
  {
    $product_id    = $item['product_id'];
    $journey_start = null;

    foreach ($records as $record) {
      if ($record['product_id'] !== $product_id) {
        continue;
      }
      if ($record['order_id'] === $order['id']) {
        return null;
      }
      if ($record['client_id'] === $order['client_id']
        && ($journey_start === null || $record['journey_start'] < $journey_start)) {
        $journey_start = $record['journey_start'];
      }
    }

    return [
      'id'            => follow_up_next_record_id($records),
      'parent_id'     => '',
      'client_id'     => $order['client_id'],
      'order_id'      => $order['id'],
      'product_id'    => $product_id,
      'delivered'     => $order['delivered'],
      'cycle'         => $item['cycle'],
      'journey_start' => $journey_start ?? $order['delivered'],
      'attempt'       => 1,
      'team'          => 'ops',
      'due'           => follow_up_date(
        $order['delivered'],
        follow_up_interval($products[$product_id] ?? [], $rules['default_interval']),
      ),
      'done_on'       => '',
    ] + follow_up_blank();
  }
}

$follow_up_blank = follow_up_blank();

// Seed after shared session setup. First records get their due date from the interval rule.
if (!isset($_SESSION['follow_ups'])) {
  $_SESSION['follow_ups'] = [];

  foreach ($follow_up_config['records'] as $seed) {
    $record = array_merge($follow_up_blank, $seed);

    foreach (['journey_start', 'delivered', 'due', 'done_on'] as $key) {
      if (isset($seed[$key])) {
        $record[$key] = follow_up_date($seed_date, $seed[$key]);
      }
    }

    $record['due']     ??= follow_up_date(
      $record['delivered'],
      follow_up_interval($products[$record['product_id']] ?? [], $follow_up_config['rules']['default_interval']),
    );
    $record['done_on'] ??= '';

    $_SESSION['follow_ups'][$record['id']] = $record;
  }
}

if (!isset($_SESSION['follow_ups_token'])) {
  $_SESSION['follow_ups_token'] = bin2hex(random_bytes(32));
}

$records        = &$_SESSION['follow_ups'];
$team           = in_array($_GET['team'] ?? '', ['ops', 'doctor'], true) ? $_GET['team'] : '';
$order_query    = $_GET['order'] ?? '';
$order_filter   = !empty($follow_up_order_filter) && is_string($order_query)
  && preg_match('/^OD-\d{5}$/D', $order_query) === 1 ? $order_query : '';
$queue_params   = ($follow_up_queue_params ?? []) + array_filter([
  'team'  => $team,
  'order' => $order_filter,
]);
$queue_url      = asset_url($follow_up_queue_path ?? 'dashboard/follow-ups/')
  . ($queue_params !== [] ? '?' . http_build_query($queue_params) : '');
$team_names     = ['ops' => 'Operations team', 'doctor' => $follow_up_doctor];
$chain_of       = static fn (array $records, array $record): array => array_values(array_filter(
  $records,
  static fn (array $item): bool => $item['order_id'] === $record['order_id']
    && $item['product_id'] === $record['product_id'],
));

// The client's prescription for a product, from the assessments session (seeded on first use): assessment ID,
// prescription, status (ready, active, expired, stopped), status badge, review URL and whether a refill can be approved.
$prescription_of = static function (string $client_id, string $product_id, string $prescription_id = '')
  use ($read_only, $reset_demo, $refill_client): ?array {
  static $assessments = null;
  $assessments ??= (static fn (bool $assessment_read_only): array => require __DIR__ . '/assessments-state.php')(
    $read_only || $reset_demo || $refill_client !== null,
  );

  $found = assessment_prescription_for($_SESSION['assessments'], $client_id, $product_id, $prescription_id);

  if ($found === null) {
    return null;
  }

  [$assessment_id, $prescription] = $found;
  $status = assessment_prescription_status($prescription, $assessments['today']);

  return [
    'assessment_id' => $assessment_id,
    'prescription'  => $prescription,
    'status'        => $status,
    'badge'         => $assessments['config']['prescription']['statuses'][$status],
    'href'          => ($assessments['review_url'])($assessment_id),
    'can_approve'   => in_array($status, ['ready', 'active'], true),
    'products'      => $assessments['products'],
  ];
};

// Where an assessment review can decide a doctor record opened by a self check-in: on the client's one assessment
// ($refill_source belongs to $refill_client), while the record is open. Outside an assessment review (no source)
// every record passes.
$can_decide = static function (array $record) use (&$records, $refill_client, $refill_source): bool {
  if ($refill_source === null) {
    return true;
  }

  return $record['client_id'] === $refill_client && $record['outcome'] === ''
    && follow_up_checkin_of($records, $record) !== null;
};

// Refill order for a chain: the order already placed, whether one can be placed now, and why not (reason for the
// flash, label for the row) when an approved prescription refill is no longer placeable. The queue button and the
// refill_order POST both read this.
$refill_order_status = static function (array $record, array $product) use (
  &$records,
  $chain_of,
  $prescription_of,
  $today
): array {
  $chain    = $chain_of($records, $record);
  $order_id = '';
  foreach ($chain as $entry) {
    if (($entry['refill_order'] ?? '') !== '') {
      $order_id = $entry['refill_order'];
      break;
    }
  }

  $is_rx     = ($product['requirement'] ?? '') === 'Prescription Required';
  $closed    = $record['outcome'] === 'ok' && in_array($record['refill'], ['yes', 'later'], true)
    && !in_array($record['id'], array_column($chain, 'parent_id'), true);
  $rx_id     = $record['request'] === 'refill' ? ($record['refill_prescription_id'] ?? '') : '';
  $placement = ['eligible' => !$is_rx, 'reason' => '', 'label' => ''];

  if ($closed && $is_rx && $rx_id !== '' && $order_id === '') {
    $found     = $prescription_of($record['client_id'], $record['product_id'], $rx_id);
    $placement = follow_up_refill_placement($rx_id, $found['prescription'] ?? null, $today);
  }

  return [
    'id'       => $order_id,
    'eligible' => $closed && $placement['eligible'],
    'reason'   => $placement['reason'],
    'label'    => $placement['label'],
  ];
};

if (!$read_only && $refill_client === null && ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST'
  && ($_POST['action'] ?? '') === 'refill_order') {
  $post    = static fn (string $key): string => is_string($_POST[$key] ?? null) ? $_POST[$key] : '';
  $record  = $records[$post('follow_up_id')] ?? null;
  $product = $products[$record['product_id'] ?? ''] ?? null;
  $flash   = ['tone' => 'negative', 'title' => 'This follow-up is unavailable for a refill order. Check its outcome.'];

  if (!hash_equals($_SESSION['follow_ups_token'], $post('token'))) {
    $flash['title'] = 'This form has expired. Reload the page and try again.';
  } elseif (empty($follow_up_refill_orders)) {
    $flash['title'] = 'Refill orders can only be placed from the follow-up queue.';
  } elseif ($record !== null && $product !== null) {
    $status = $refill_order_status($record, $product);
    if ($status['id'] !== '') {
      $flash['title'] = 'Refill order ' . $status['id'] . ' is already placed.';
    } elseif ($status['reason'] !== '') {
      $flash['title'] = $status['reason'];
    } elseif ($status['eligible']) {
      // Demo stand-in for the client buying the refill. Approval already counted the prescription use.
      require_once __DIR__ . '/orders-refill.php';
      $orders = (static fn (bool $orders_read_only): array => require __DIR__ . '/orders-state.php')(true)['orders'];
      $order  = order_build_refill($orders, $record, $product, $record['refill_prescription_id'] ?? '', $today);
      $_SESSION['orders'][$order['id']] = $order;
      $records[$record['id']]['refill_order'] = $order['id'];
      $client    = $follow_up_config['clients'][$record['client_id']];
      $first_name = explode(' ', $client['name'])[0];
      $flash = [
        'tone'   => 'positive',
        'title'  => 'Refill order ' . $order['id'] . ' placed for ' . $first_name
          . '. Mark it shipped from the order.',
        'action' => [
          'label' => 'View Order',
          'href'  => asset_url('dashboard/order/') . '?id=' . rawurlencode($order['id']),
          'color' => 'default',
          'size'  => 'small',
        ],
      ];
    }
  }

  $_SESSION['follow_ups_flash'] = $flash;
  header('Location: ' . $queue_url, true, 303);
  exit;
}

if (!$read_only && ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && isset($_POST['follow_up_id'])) {
  $post   = static fn (string $key): string => is_string($_POST[$key] ?? null) ? trim($_POST[$key]) : '';
  $record = $records[$post('follow_up_id')] ?? null;
  $input  = [
    'outcome'     => $post('outcome'),
    // Approve Refill is Going Well with Wants Refill.
    'refill'      => ($record['request'] ?? '') === 'refill' ? 'yes' : $post('refill'),
    'review_days' => (int) $post('review_days'),
    'note'        => substr($post('note'), 0, 500),
    'summary'     => substr($post('summary'), 0, 500),
  ];
  $error  = '';

  // Approve Refill: the client's prescription for the product must have orders left and be in date.
  $refill_error = static function (array $record) use ($prescription_of, $follow_up_config, $products): string {
    $found = $prescription_of($record['client_id'], $record['product_id']);

    if ($found === null) {
      return 'No prescription covers ' . $products[$record['product_id']]['name']
        . ' for this client. Ask them to submit an assessment.';
    }

    if (!$found['can_approve']) {
      return 'Prescription ' . $found['prescription']['id']
        . ($found['status'] === 'stopped' ? ' was stopped' : ' has no orders left or has expired')
        . '. The client needs a renewal.';
    }

    return '';
  };

  if (!hash_equals($_SESSION['follow_ups_token'], $post('token'))) {
    $error = 'This form has expired. Reload the page and try again.';
  } elseif ($refill_client !== null && $record !== null && $record['outcome'] === ''
    && ($record['client_id'] !== $refill_client || !$can_decide($record))) {
    $error = 'This follow-up can’t be decided from this assessment.';
  } elseif ($record === null || $record['outcome'] !== '') {
    $error = 'This follow-up is already recorded. Check Completed for the result.';
  } elseif (!isset($follow_up_config['outcomes'][$input['outcome']])
    || ($record['request'] !== 'refill' && $input['outcome'] === 'renewal')) {
    $error = 'The outcome is missing. Choose an outcome.';
  } elseif ($record['request'] === 'refill' && !in_array($input['outcome'], ['ok', 'issue', 'renewal'], true)) {
    $error = 'The decision is missing. Approve the refill, review again or mark it Needs Renewal.';
  } elseif ($record['request'] === 'refill' && $input['outcome'] === 'ok'
    && ($rx_error = $refill_error($record)) !== '') {
    $error = $rx_error;
  } elseif ($input['outcome'] === 'renewal' && $refill_error($record) === '') {
    $error = 'The prescription still covers this refill. Approve it or review again.';
  } elseif ($input['outcome'] === 'renewal' && $input['note'] === '') {
    $error = 'The note is missing. Say why the client needs a renewal.';
  } elseif ($input['outcome'] === 'ok' && !isset($follow_up_config['refills'][$input['refill']])) {
    $error = 'The refill choice is missing. Choose one when the follow-up is going well.';
  } elseif ($input['outcome'] === 'issue' && $input['note'] === '') {
    $error = 'The note is missing. Describe the issue so the doctor has context.';
  } elseif ($input['outcome'] === 'issue' && $record['team'] === 'doctor'
    && !in_array($input['review_days'], $follow_up_config['reviews'], true)) {
    $error = 'The next review is missing. Choose when to review again.';
  }

  if ($error === '') {
    $input['done_by'] = $team_names[$record['team']];
    $input['summary'] = $record['team'] === 'doctor' && $input['outcome'] !== 'no_response' ? $input['summary'] : '';
    if ($input['outcome'] === 'renewal' && $input['summary'] === '') {
      $input['summary'] = $follow_up_config['outcomes']['renewal']['summary'];
    }
    $next_id          = follow_up_next_record_id($records);

    [$closed, $next] = follow_up_close($record, $input, $today, $follow_up_config['rules'], $next_id);
    $records[$closed['id']] = $closed;
    $approved        = null;

    // Approved refill: one more order of the prescription.
    if ($record['request'] === 'refill' && $input['outcome'] === 'ok') {
      $approved = $prescription_of($record['client_id'], $record['product_id']);
      $records[$closed['id']]['refill_prescription_id'] = $approved['prescription']['id'];
      $_SESSION['assessments'][$approved['assessment_id']]['prescriptions'][$approved['prescription']['id']]['used']
        = ($approved['prescription']['used'] ?? 0) + 1;
    }

    if ($next !== null) {
      $records[$next['id']] = $next + $follow_up_blank + ['done_on' => ''];
    }

    if ($approved !== null) {
      $message = 'Refill approved. ' . $approved['prescription']['id'] . ': '
        . (($approved['prescription']['used'] ?? 0) + 1) . ' of ' . $approved['prescription']['refills']
        . ' orders used.';
    } elseif ($input['outcome'] === 'renewal') {
      $message = 'Marked Needs Renewal. Send the renewal link from Completed.';
    } elseif ($next === null) {
      $message = $input['outcome'] === 'no_response'
        ? 'No reply after ' . $record['attempt'] . ' attempts. Follow-up closed.'
        : 'Follow-up recorded.';
    } elseif ($next['team'] !== $record['team']) {
      $message = 'Handed over to the doctor. Due today.';
    } elseif ($input['outcome'] === 'issue') {
      $message = 'Follow-up recorded. Next review on ' . follow_up_label_date($next['due']) . '.';
    } else {
      $message = 'No reply recorded. Next attempt on ' . follow_up_label_date($next['due']) . '.';
    }

    $_SESSION[$decision_flash] = ['tone' => 'positive', 'title' => $message];
    // From an assessment, the next step (refill link, order or renewal link) is in the queue's Completed view.
    if ($refill_client !== null && $record['request'] === 'refill'
      && in_array($input['outcome'], ['ok', 'renewal'], true)) {
      $_SESSION[$decision_flash]['action'] = [
        'label' => 'Open in Follow-ups',
        'href'  => asset_url('dashboard/follow-ups/') . '?order=' . rawurlencode($record['order_id']),
        'size'  => 'small',
        'color' => 'default',
      ];
    }
  } else {
    $_SESSION[$decision_flash] = ['tone' => 'negative', 'title' => $error];
  }

  header('Location: ' . $queue_url, true, 303);
  exit;
}

// Client self check-in from /account/treatment/checkin. FU-PREVIEW is the page's preview sample: nothing saved.
if (!$read_only && $refill_client === null && ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST'
  && isset($_POST['checkin_id'])) {
  require __DIR__ . '/checkin-data.php';

  $treatment_url = asset_url('account');
  $checkin_id    = is_string($_POST['checkin_id']) ? $_POST['checkin_id'] : '';
  $latest        = $records[$checkin_id] ?? null;
  $product       = $products[$latest['product_id'] ?? ''] ?? [];
  $chain         = $latest !== null ? $chain_of($records, $latest) : [];
  $is_latest     = $latest !== null && !in_array($checkin_id, array_column($chain, 'parent_id'), true);
  $answers       = [];
  $photo_count   = count(array_filter(
    $_FILES,
    static fn ($file): bool => is_array($file) && ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK,
  ));

  foreach ($checkin_questions as $question) {
    $values = (array) ($_POST[$question['id']] ?? []);
    $valid  = array_column($question['options'], 'value');
    $answers[$question['id']] = array_values(array_intersect(array_filter($values, 'is_string'), $valid));
  }
  $refill = is_string($_POST['refill'] ?? null) && isset($follow_up_config['refills'][$_POST['refill']])
    ? $_POST['refill'] : '';

  if ($checkin_id === 'FU-PREVIEW') {
    header('Location: ' . $treatment_url . '?state=doctor', true, 303);
    exit;
  }

  $is_complete = $photo_count >= $checkin_photo_min && $refill !== ''
    && count(array_filter($answers)) === count($checkin_questions);

  if (!hash_equals($_SESSION['follow_ups_token'], is_string($_POST['token'] ?? null) ? $_POST['token'] : '')) {
    $_SESSION['treatment_flash'] = ['tone' => 'negative', 'title' => 'This check-in has expired. Start it again.'];
  } elseif (!$is_latest || !follow_up_can_check_in($latest, $chain, $product, $today)) {
    $_SESSION['treatment_flash'] = ['tone' => 'neutral', 'title' => 'You’ve already sent this check-in.'];
  } elseif (!$is_complete) {
    $_SESSION['treatment_flash'] = [
      'tone'  => 'negative',
      'title' => 'Some answers or photos were missing. Start the check-in again.',
    ];
  } else {
    $outcome = follow_up_self_outcome($answers);
    $entry   = [
      'outcome' => $outcome,
      'refill'  => $outcome === 'ok' ? $refill : '',
      'note'    => follow_up_self_note($answers, $checkin_questions, $photo_count),
      'checkin' => $answers,
      'photos'  => $photo_count,
      'summary' => '',
      'done_by' => 'Client (self check-in)',
      'done_on' => $today,
      'source'  => 'self',
      // Care product with little progress: /account offers an assessment on the card.
      'suggest' => ($product['requirement'] ?? '') !== 'Prescription Required'
        && (in_array($answers['change'][0] ?? '', ['same', 'worse'], true)
          || ($answers['shedding'][0] ?? '') === 'more'),
    ];
    // Due or overdue: the check-in closes the open record. After Going Well: it is a new record in the chain.
    $self = $latest['outcome'] === '' ? array_merge($latest, $entry) : array_merge($latest, $entry, [
      'id'        => follow_up_next_record_id($records),
      'parent_id' => $latest['id'],
      'attempt'   => 1,
      'team'      => 'ops',
      'due'       => $today,
    ]);
    $records[$self['id']] = $self;

    $is_prescription = ($product['requirement'] ?? '') === 'Prescription Required';
    $needs_doctor    = $outcome === 'issue' || ($is_prescription && $refill === 'yes');

    if ($needs_doctor) {
      $doctor_id = follow_up_next_record_id($records);
      $records[$doctor_id] = [
        // A prescription refill with no issue waits for the doctor's approval.
        'request' => $outcome === 'ok' ? 'refill' : '',
      ] + $follow_up_blank + [
        'id'            => $doctor_id,
        'parent_id'     => $self['id'],
        'client_id'     => $self['client_id'],
        'order_id'      => $self['order_id'],
        'product_id'    => $self['product_id'],
        'journey_start' => $self['journey_start'],
        'delivered'     => $self['delivered'],
        'cycle'         => $self['cycle'],
        'attempt'       => 1,
        'team'          => 'doctor',
        'due'           => $today,
        'done_on'       => '',
      ];
    }

    $_SESSION['treatment_flash'] = ['tone' => 'positive', 'title' => $outcome === 'issue'
      ? 'Thanks. Your doctor will review your answers and message you on WhatsApp.'
      : ($needs_doctor
        ? 'Thanks. Your doctor will review your check-in before approving your refill.'
        : 'Thanks for telling us how it’s going.')];
  }

  header('Location: ' . $treatment_url, true, 303);
  exit;
}

$flash           = $read_only ? null : ($_SESSION[$decision_flash] ?? null);
$treatment_flash = $read_only || $refill_client !== null ? null : ($_SESSION['treatment_flash'] ?? null);
if (!$read_only) {
  unset($_SESSION[$decision_flash]);
  if ($refill_client === null) {
    unset($_SESSION['treatment_flash']);
  }
}

// History of a chain, oldest first: every record of the same order and product.
$history = static fn (array $record): array => $chain_of($records, $record);

$queue       = ['overdue' => [], 'due' => [], 'upcoming' => [], 'completed' => []];
// Group sizes per team ('' = all teams), ignoring the team filter so the team filter can show its counts.
$team_counts = array_fill_keys(['', 'ops', 'doctor'], array_fill_keys(array_keys($queue), 0));
foreach ($records as $record) {
  if ($order_filter !== '' && $record['order_id'] !== $order_filter) {
    continue;
  }

  $group = 'completed';
  if ($record['outcome'] !== '') {
    if ($order_filter === '' && follow_up_days_between($record['done_on'], $today) > 14) {
      continue;
    }
  } else {
    $group = $record['due'] < $today ? 'overdue' : ($record['due'] === $today ? 'due' : 'upcoming');
  }

  $team_counts[''][$group]++;
  $team_counts[$record['team']][$group]++;
  if ($team === '' || $record['team'] === $team) {
    $queue[$group][] = $record;
  }
}

foreach (['overdue', 'due', 'upcoming'] as $group) {
  usort($queue[$group], static fn (array $a, array $b): int => [$a['due'], $a['id']] <=> [$b['due'], $b['id']]);
}
usort(
  $queue['completed'],
  static fn (array $a, array $b): int => [$b['done_on'], $b['id']] <=> [$a['done_on'], $a['id']],
);

// Current record per product chain for each client (follow_up_chain_latest), newest delivery first.
$chain_records = [];
foreach ($records as $record) {
  $chain_records[$record['client_id']][$record['order_id'] . ':' . $record['product_id']][] = $record;
}
$chains = [];
foreach ($chain_records as $client_id => $client_chains) {
  $chains[$client_id] = array_values(array_map('follow_up_chain_latest', $client_chains));
}
foreach ($chains as &$client_chains) {
  usort(
    $client_chains,
    static fn (array $a, array $b): int => [$b['delivered'], $a['id']] <=> [$a['delivered'], $b['id']],
  );
}
unset($client_chains);

return [
  'config'              => $follow_up_config,
  'doctor'              => $follow_up_doctor,
  'products'            => $products,
  'today'               => $today,
  'records'             => $records,
  'history'             => $history,
  'team'                => $team,
  'order_filter'        => $order_filter,
  'queue'               => $queue,
  'team_counts'         => $team_counts,
  'queue_url'           => $queue_url,
  'token'               => $_SESSION['follow_ups_token'],
  'flash'               => $flash,
  'treatment_flash'     => $treatment_flash,
  'chains'              => $chains,
  'prescription_of'     => $prescription_of,
  'can_decide'          => $can_decide,
  'refill_order_status' => $refill_order_status,
];
