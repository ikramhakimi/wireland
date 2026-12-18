<?php

/**
 * Workflow List data: queue views, Activity and the headline summary for the doctor review queue.
 * Used by the dashboard Workflow List page and the app doctor page.
 * Requires $assessments (includes/assessments-state.php) in scope; call it inside a function to keep scope clean.
 * Optional $query in scope: search text (client name, assessment ID or client ID).
 * Returns: summary (headline text, '' when nothing applies), views (key => label, empty, rows, sections),
 *          search (a view like those in views, for $query; null without a query),
 *          workload (All Active cases per doctor), activity_days, activity_empty, active_view (default view key),
 *          queue_list (row_item, token, action_url for dashboard/workflow-view; pages add id_prefix).
 */

$config = $assessments['config'];

// Headline: client replies to the doctor, then Open and its oldest New case.
$queue_summary   = [];
$summary_replies = count(array_filter(
  $assessments['queue']['mine'],
  static fn (array $record): bool => $record['replied'],
));
$summary_open    = count($assessments['queue']['unclaimed']);
$summary_waits   = array_map(
  static fn (array $record): int => assessment_days_between($record['submitted'], $assessments['today']),
  array_filter($assessments['queue']['unclaimed'], static fn (array $record): bool => $record['status'] === 'new'),
);

if ($summary_replies > 0) {
  $queue_summary[] = $summary_replies . ($summary_replies === 1 ? ' client replied' : ' clients replied');
}
if ($summary_open > 0) {
  $oldest_wait     = $summary_waits === [] ? null : max($summary_waits);
  $queue_summary[] = $summary_open . ' open'
    . ($oldest_wait === null ? '' : ($oldest_wait <= 0
      ? ', the oldest submitted today'
      : ', the oldest waiting ' . $oldest_wait . ($oldest_wait === 1 ? ' day' : ' days')));
}

$views = [
  'mine'     => ['label' => 'Mine', 'empty' => 'No assessments in review. Claim one from Open.'],
  'consults' => ['label' => 'Pending Consult', 'empty' => 'No pending consultations.'],
  'open'     => ['label' => 'Open', 'empty' => 'No assessments available to claim.'],
  'all'      => ['label' => 'All Active', 'empty' => 'No active assessments.'],
  'reviewed' => [
    'label' => 'Reviewed',
    'empty' => 'No assessments reviewed in the last ' . $config['rules']['reviewed_days'] . ' days.',
  ],
];
$status_views = ['all', 'reviewed'];
$mine_queue   = require __DIR__ . '/assessment-mine-queue.php';
$view_rows    = [
  'mine'     => array_merge(...array_values($mine_queue['sections'])),
  'consults' => $mine_queue['consults'],
  'open'     => $assessments['queue']['unclaimed'],
  'all'      => $assessments['queue']['all'],
  'reviewed' => $assessments['queue']['reviewed'],
];

// Headed sections: Mine by Mine group, All Active and Reviewed by status. Other views list rows without headings.
foreach ($views as $view_key => $view) {
  $rows_by_status = [];
  foreach ($view_rows[$view_key] as $record) {
    $rows_by_status[$record['status']][] = $record;
  }

  $sections = $view_key === 'mine' ? $mine_queue['sections'] : [];
  if (in_array($view_key, $status_views, true)) {
    foreach (array_intersect_key($config['statuses'], $rows_by_status) as $status_key => $status) {
      $status_label            = $view_key === 'all' && $status_key === 'reviewed' ? 'Pending Consult' : $status['label'];
      $sections[$status_label] = $rows_by_status[$status_key];
    }
  }

  $views[$view_key] += [
    'rows'     => $view_rows[$view_key],
    'sections' => array_filter($sections),
  ];
}

// Search: every active case and every decided case, also those older than the Reviewed window, matched on client
// name, assessment ID or client ID. Headed by status; decided cases newest first.
$search_query = trim($query ?? '');
$search_view  = null;
if ($search_query !== '') {
  $decided_rows = array_filter(
    $assessments['records'],
    static fn (array $record): bool => in_array($record['status'], ['reviewed', 'not_suitable'], true),
  );
  usort($decided_rows, static fn (array $a, array $b): int => strcmp($b['decided_on'], $a['decided_on']));
  $search_pool  = array_column(array_merge($assessments['queue']['all'], $decided_rows), null, 'id');
  $search_rows  = array_values(array_filter($search_pool, static function (array $record) use (
    $assessments,
    $search_query
  ): bool {
    $name = $assessments['clients'][$record['client_id']]['name'] ?? '';

    return stripos(implode(' ', [$name, $record['id'], $record['client_id']]), $search_query) !== false;
  }));

  $search_by_status = [];
  foreach ($search_rows as $record) {
    $search_by_status[$record['status']][] = $record;
  }
  $search_sections = [];
  foreach (array_intersect_key($config['statuses'], $search_by_status) as $status_key => $status) {
    $search_sections[$status['label']] = $search_by_status[$status_key];
  }

  $search_view = [
    'label'    => 'Results for “' . $search_query . '”',
    'empty'    => 'No assessments match “' . $search_query . '”. Try another name or ID.',
    'rows'     => $search_rows,
    'sections' => $search_sections,
  ];
}

// Activity: team events (submitted, claimed, released, client replied, decided) from the last reviewed_days days,
// newest first, grouped by day, each with its time of day. Built from each round's dates and times, not an event
// log: events at the same minute follow the case order (decided, replied, released, claimed, submitted), and a case
// released and claimed again shows only its latest claim.
$activity_cut    = assessment_date($assessments['today'], -$config['rules']['reviewed_days']);
$activity_empty  = 'No activity in the last ' . $config['rules']['reviewed_days'] . ' days.';
$activity_doctor = static function (?string $doctor_key, bool $is_subject = true) use ($assessments): string {
  if ($doctor_key === $assessments['signed_in']) {
    return $is_subject ? 'You' : 'you';
  }

  return doctor_short_name($assessments['doctors'], $doctor_key) ?: ($is_subject ? 'A doctor' : 'a doctor');
};
$submitted_verbs = [
  'new'       => 'submitted an assessment',
  'returning' => 'submitted a new assessment',
  'renewal'   => 'sent a Renewal check-in',
  'concern'   => 'sent a Concern check-in',
];
$activity = [];
foreach ($assessments['records'] as $record) {
  $client = [
    'name' => $assessments['clients'][$record['client_id']]['name'] ?? $record['client_id'],
    'href' => ($assessments['review_url'])($record['id']),
  ];

  // Each event: date, time ('H:i' or ''), rank (order at the same time), text before and after the client's name.
  foreach (array_merge($record['rounds'], [$record]) as $round) {
    $doctor = $round['doctor'] ?? null;
    $times  = $round['times'] ?? [];
    $events = [
      [
        $round['submitted'],
        $times['submitted'] ?? '',
        0,
        '',
        ' ' . ($submitted_verbs[$round['round_reason']] ?? $submitted_verbs['new']),
      ],
      [$round['claimed_on'], $times['claimed'] ?? '', 1, $activity_doctor($doctor) . ' claimed ', ''],
      [
        $round['released_on'],
        $times['released'] ?? '',
        2,
        $activity_doctor($round['released_by'] ?? null) . ' released ',
        '',
      ],
    ];
    if ($round['status'] === 'reviewed') {
      $events[] = [$round['decided_on'], $times['decided'] ?? '', 4, $activity_doctor($doctor) . ' sent a care plan to ', ''];
    }
    if ($round['status'] === 'not_suitable') {
      $events[] = [$round['decided_on'], $times['decided'] ?? '', 4, $activity_doctor($doctor) . ' marked ', ' not suitable'];
    }
    foreach ($round['thread'] as $entry) {
      $replied_to = $doctor === null ? '' : ' to ' . $activity_doctor($doctor, false);
      $events[]   = [$entry['replied_on'], $entry['replied_at'] ?? '', 3, '', ' replied' . $replied_to];
    }

    foreach ($events as [$date, $time, $rank, $before, $after]) {
      if ($date === '' || $date < $activity_cut) {
        continue;
      }
      $activity[] = [
        'date'   => $date,
        'time'   => $time,
        'rank'   => $rank,
        'before' => $before,
        'after'  => $after,
        'client' => $client,
      ];
    }
  }
}
usort($activity, static fn (array $a, array $b): int => [$b['date'], $b['time'], $b['rank']]
  <=> [$a['date'], $a['time'], $a['rank']]);
$activity_days = [];
foreach ($activity as $event) {
  $days_ago = assessment_days_between($event['date'], $assessments['today']);
  $day      = $days_ago <= 0 ? 'Today' : ($days_ago === 1 ? 'Yesterday' : assessment_label_date($event['date']));

  // 12-hour clock for the time column, e.g. "2:05 PM".
  $activity_days[$day][] = $event + [
    'time_label' => $event['time'] === '' ? '' : (new DateTimeImmutable($event['time']))->format('g:i A'),
  ];
}

// All Active workload: active cases per doctor (You first, then most cases), then Open (unclaimed).
$workload_counts = array_count_values(array_map(
  static fn (array $record): string => $record['doctor'] ?? '',
  $assessments['queue']['all'],
));
uksort($workload_counts, static function (string $a, string $b) use ($workload_counts, $assessments): int {
  $rank = static fn (string $key): int => $key === $assessments['signed_in'] ? 0 : ($key === '' ? 2 : 1);

  return [$rank($a), $workload_counts[$b]] <=> [$rank($b), $workload_counts[$a]];
});
$workload = [];
foreach ($workload_counts as $doctor_key => $count) {
  $workload[] = [
    'label' => $doctor_key === $assessments['signed_in']
      ? 'You'
      : ($doctor_key === '' ? 'Open' : (doctor_short_name($assessments['doctors'], $doctor_key) ?: $doctor_key)),
    'count' => $count,
  ];
}

// Default view: Mine; Open while the doctor has no cases.
$active_view = 'mine';
if ($assessments['queue']['mine'] === [] && $view_rows['open'] !== []) {
  $active_view = 'open';
}

return [
  'summary'        => $queue_summary === [] ? '' : implode(' · ', $queue_summary) . '.',
  'views'          => $views,
  'search'         => $search_view,
  'workload'       => $workload,
  'activity_days'  => $activity_days,
  'activity_empty' => $activity_empty,
  'active_view'    => $active_view,
  'queue_list'     => [
    'row_item'   => require __DIR__ . '/assessment-item.php',
    'token'      => $assessments['token'],
    'action_url' => $assessments['queue_url'],
  ],
];
