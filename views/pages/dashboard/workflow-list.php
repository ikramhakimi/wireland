<?php

/**
 * Page: Workflow List
 * Purpose: Alternate doctor review queue for claiming and reviewing assessments.
 * Structure: Header and claim status, then view tabs based on Assessments: Mine views (Mine, Pending Consult),
 *            a divider, then Team views (Open, All Active, Reviewed) aligned to the end of the row.
 *            Mine groups rows under Patient Replies, In Review and Awaiting Patient headings.
 *            All Active and Reviewed group rows by status; All Active also lists active cases per doctor.
 *            Activity (last tab) lists team events from the last reviewed_days days, grouped by day.
 * Data: includes/assessments-state.php (session demo records, claim POST handling).
 * Flow and rules: docs/flow-assessment.md.
 */

$page_title            = t('dashboard.nav.system.workflow_list');
$page_current          = 'workflow-list';
$assessment_queue_path = 'dashboard/workflow-list/';

$assessments = require __DIR__ . '/../../../includes/assessments-state.php';
$config      = $assessments['config'];

// Workflow List headline: patient replies to the doctor, then Open and its oldest New case. Falls back to the
// page description when neither applies.
$queue_summary = [];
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
  $queue_summary[] = $summary_replies . ($summary_replies === 1 ? ' patient replied' : ' patients replied');
}
if ($summary_open > 0) {
  $oldest_wait     = $summary_waits === [] ? null : max($summary_waits);
  $queue_summary[] = $summary_open . ' open'
    . ($oldest_wait === null ? '' : ($oldest_wait <= 0
      ? ', the oldest submitted today'
      : ', the oldest waiting ' . $oldest_wait . ($oldest_wait === 1 ? ' day' : ' days')));
}
$reset_button = [
  'label' => 'Reset Demo',
  'href'  => $assessments['queue_url'] . '?reset=1',
  'color' => 'default',
];
$page_header = [
  'title'       => $page_title,
  'title_id'    => 'assessments-title',
  'description' => $queue_summary !== []
    ? implode(' · ', $queue_summary) . '.'
    : 'Claim new patient assessments and follow up on cases in review.',
  'actions'     => [$reset_button],
];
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
$mine_groups  = [
  'replies'  => 'Patient Replies',
  'review'   => 'In Review',
  'awaiting' => 'Awaiting Patient',
];
$status_views = ['all', 'reviewed'];

// Mine group for one of the signed-in doctor's cases (Assessments' Mine views). Assessments' Patient Replies,
// In Review and Awaiting Patient merge into the Mine tab; Pending Consult keeps its own tab.
$mine_group = static function (array $record): string {
  if ($record['status'] === 'awaiting') {
    return 'awaiting';
  }
  if (assessment_consultation_pending($record)) {
    return 'consults';
  }

  return $record['replied'] ? 'replies' : 'review';
};

$view_rows = array_fill_keys(array_keys($views), []);
$view_rows['open']     = $assessments['queue']['unclaimed'];
$view_rows['all']      = $assessments['queue']['all'];
$view_rows['reviewed'] = $assessments['queue']['reviewed'];
$mine_rows = array_fill_keys(array_keys($mine_groups), []);
foreach ($assessments['queue']['mine'] as $record) {
  $group_key = $mine_group($record);
  if ($group_key === 'consults') {
    $view_rows['consults'][] = $record;
    continue;
  }
  $mine_rows[$group_key][] = $record;
}
$view_rows['mine'] = array_merge(...array_values($mine_rows));

// Activity: team events (submitted, claimed, released, patient replied, decided) from the last reviewed_days days,
// newest first, grouped by day, each with its time of day. Built from each round's dates and times, not an event
// log: events at the same minute follow the case order (decided, replied, released, claimed, submitted), and a case
// released and claimed again shows only its latest claim.
$activity_cut   = assessment_date($assessments['today'], -$config['rules']['reviewed_days']);
$activity_empty = 'No activity in the last ' . $config['rules']['reviewed_days'] . ' days.';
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
  $patient = [
    'name' => $assessments['patients'][$record['patient_id']]['name'] ?? $record['patient_id'],
    'href' => ($assessments['review_url'])($record['id']),
  ];

  // Each event: date, time ('H:i' or ''), rank (order at the same time), text before and after the patient's name.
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
        'date'    => $date,
        'time'    => $time,
        'rank'    => $rank,
        'before'  => $before,
        'after'   => $after,
        'patient' => $patient,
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

// Default tab: Mine; Open while the doctor has no cases.
$active_view = 'mine';
if ($assessments['queue']['mine'] === [] && $view_rows['open'] !== []) {
  $active_view = 'open';
}

$row_item     = require __DIR__ . '/../../../includes/assessment-item.php';
$render_group = static function (array $group_rows, string $empty, string $tab_key = '') use (
  $assessments,
  $row_item
): void {
  ?>
  <?php if ($group_rows === []): ?>
    <p class="assessments-empty p-4 text-base color-muted"><?= e($empty); ?></p>
  <?php else: ?>
    <div aria-hidden="true" class="data-table-header hidden px-4 py-3
      text-xs font-medium color-muted border-b border-tone-200">
      <div class="data-table-heading-group flex gap-4 min-w-0 basis-2/5 shrink-0">
        <span class="data-table-heading w-3/4 shrink-0">Patient</span>
        <span class="data-table-heading w-6 shrink-0">Updates</span>
      </div>
      <div class="data-table-heading-group flex flex-1 gap-4 min-w-0">
        <span class="data-table-heading min-w-0 flex-1">Reported Changes</span>
        <span class="data-table-heading shrink-0 text-end">Action</span>
      </div>
    </div>
    <ul class="assessments-list data-table-list" role="list">
      <?php foreach ($group_rows as $record): ?>
        <?php component('dashboard/queue-row', [
          'item'         => $row_item($record),
          'token'        => $assessments['token'],
          'action_url'   => $assessments['queue_url'],
          'datatable'    => true,
          'show_doctor'  => $tab_key === 'all',
          // Release applies to In Review and Awaiting Patient cases only, so Pending Consult skips the menu slot.
          'show_release' => $tab_key === 'mine',
          'flags_id'     => 'workflow-flags-' . $tab_key . '-' . $record['id'],
          'updates_id'   => 'workflow-updates-' . $tab_key . '-' . $record['id'],
        ]); ?>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>
  <?php
};

$queue_tabs = [
  'id'               => 'workflow-queue',
  'label'            => 'Review queue views',
  'active'           => $active_view,
  'variant'          => 'underline',
  'count_variant'    => 'plain',
  'split_at_divider' => true,
  'items'            => [],
];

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

foreach ($views as $view_key => $view) {
  $group_rows     = $view_rows[$view_key];
  $rows_by_status = [];
  foreach ($group_rows as $record) {
    $rows_by_status[$record['status']][] = $record;
  }

  // Headed sections: Mine by Mine group, All Active and Reviewed by status. Other tabs list rows without headings.
  $sections = [];
  if ($view_key === 'mine') {
    foreach ($mine_groups as $mine_key => $mine_label) {
      $sections[$mine_label] = $mine_rows[$mine_key];
    }
  }
  if (in_array($view_key, $status_views, true)) {
    foreach (array_intersect_key($config['statuses'], $rows_by_status) as $status_key => $status) {
      $status_label            = $view_key === 'all' && $status_key === 'reviewed' ? 'Pending Consult' : $status['label'];
      $sections[$status_label] = $rows_by_status[$status_key];
    }
  }
  $sections = array_filter($sections);

  $queue_tabs['items'][$view_key] = [
    'label'          => $view['label'],
    'count'          => count($group_rows),
    'divider_before' => $view_key === 'open',
    'content'        => static function () use (
      $render_group,
      $group_rows,
      $sections,
      $view,
      $view_key,
      $workload
    ): void {
      // Pending Consult holds one status and Open is almost all New, so they skip the headings.
      if ($sections === []) {
        ?>
        <div class="assessments-panel mt-2 rounded-lg bg-white">
          <?php $render_group($group_rows, $view['empty'], $view_key); ?>
        </div>
        <?php
        return;
      }
      ?>
      <?php if ($view_key === 'all'): ?>
        <ul class="assessments-workload flex flex-wrap gap-x-4 gap-y-1 px-4 pb-2 text-base color-muted" role="list"
          aria-label="Active assessments by doctor">
          <?php foreach ($workload as $entry): ?>
            <li class="assessments-workload-item">
              <?= e($entry['label']); ?>
              <span class="assessments-workload-count font-medium tabular-nums color-strong"><?= $entry['count']; ?></span>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
      <?php foreach ($sections as $section_label => $section_rows): ?>
        <section class="assessments-group mt-8 first:mt-0" aria-label="<?= e($section_label); ?>">
          <h2 class="assessments-group-title flex items-baseline gap-2 pb-2 pt-3
            text-lg font-semibold color-strong">
            <?= e($section_label); ?>
            <span class="assessments-group-count text-base font-normal tabular-nums color-muted">
              <?php $group_count = count($section_rows); ?>
              <?= $group_count; ?><span class="sr-only"><?= $group_count === 1 ? ' assessment' : ' assessments'; ?></span>
            </span>
          </h2>
          <div class="assessments-panel">
            <?php $render_group($section_rows, $view['empty'], $view_key); ?>
          </div>
        </section>
      <?php endforeach; ?>
      <?php
    },
  ];
}

$queue_tabs['items']['activity'] = [
  'label'   => 'Activity',
  'content' => static function () use ($activity_days, $activity_empty): void {
    if ($activity_days === []) {
      ?>
      <div class="assessments-panel mt-2 rounded-lg bg-white">
        <p class="assessments-empty p-4 text-base color-muted"><?= e($activity_empty); ?></p>
      </div>
      <?php
      return;
    }
    ?>
    <?php foreach ($activity_days as $day_label => $day_events): ?>
      <section class="activity-day mt-8 first:mt-0" aria-label="<?= e($day_label); ?>">
        <h2 class="activity-day-title pb-2 pt-3 text-lg font-semibold color-strong"><?= e($day_label); ?></h2>
        <ul class="activity-list divide-y divide-tone-200 rounded-lg bg-white" role="list">
          <?php foreach ($day_events as $event): ?>
            <li class="activity-item flex gap-4 px-4 py-3 text-base">
              <?php if ($event['time'] !== ''): ?>
                <time class="activity-time w-20 shrink-0 tabular-nums color-muted"
                  datetime="<?= e($event['date'] . 'T' . $event['time']); ?>"><?= e($event['time_label']); ?></time>
              <?php else: ?>
                <span class="activity-time w-20 shrink-0 color-muted" aria-hidden="true">–</span>
              <?php endif; ?>
              <p class="activity-text min-w-0 flex-1 color-default">
                <?= e($event['before']); ?><a class="activity-patient link link-subtle font-medium"
                  href="<?= e($event['patient']['href']); ?>"><?= e($event['patient']['name']); ?></a><?= e($event['after']); ?>
              </p>
            </li>
          <?php endforeach; ?>
        </ul>
      </section>
    <?php endforeach; ?>
    <?php
  },
];
?>
<section class="section section-assessments py-0!" aria-labelledby="assessments-title">
  <?php component('dashboard/header', $page_header); ?>

  <?php if ($assessments['flash'] !== null): ?>
    <?php component('alert', [
      'tone'   => $assessments['flash']['tone'],
      'title'  => $assessments['flash']['title'],
      'role'   => $assessments['flash']['tone'] === 'negative' ? 'alert' : 'status',
      'action' => ($assessments['flash']['review_href'] ?? '') !== ''
        ? ['label' => 'Review', 'href' => $assessments['flash']['review_href'], 'color' => 'default', 'size' => 'small']
        : [],
      'class'  => 'assessments-notice mt-6',
    ]); ?>
  <?php endif; ?>

  <div class="assessments @container mt-6">
    <?php component('tabs', $queue_tabs); ?>
  </div>
</section>
