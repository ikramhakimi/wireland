<?php

/**
 * Page: Workflow List
 * Purpose: Alternate doctor review queue for claiming and reviewing assessments.
 * Structure: Header and claim status, then Mine, Open, Reviewed and All Active tabs grouped by status.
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
$groups = [
  'unclaimed' => ['label' => 'Unclaimed', 'empty' => 'No new assessments to claim.'],
  'mine'      => ['label' => 'Mine', 'empty' => 'No assessments in review. Claim one from Unclaimed.'],
  'reviewed'  => [
    'label' => 'Reviewed',
    'empty' => 'No assessments reviewed in the last ' . $config['rules']['reviewed_days'] . ' days.',
  ],
];

$row_item     = require __DIR__ . '/../../../includes/assessment-item.php';
$render_group = static function (array $group_rows, string $empty, string $tab_key = '') use (
  $assessments,
  $row_item
): void {
  ?>
  <?php if ($group_rows === []): ?>
    <p class="assessments-empty p-4 text-sm color-muted"><?= e($empty); ?></p>
  <?php else: ?>
    <div aria-hidden="true" class="data-table-header hidden px-4 py-3
      text-xs font-medium color-muted border-b border-slate-200">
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
        <?php component('dashboard/assessment-row', [
          'item'         => $row_item($record),
          'token'        => $assessments['token'],
          'action_url'   => $assessments['queue_url'],
          'datatable'    => true,
          'show_doctor'  => $tab_key === 'all',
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
  'id'            => 'workflow-queue',
  'label'         => 'Assessment status',
  // Workflow List opens on Mine while the doctor has cases, otherwise on Open to claim one.
  'active'        => $assessments['queue']['mine'] !== [] ? 'mine' : 'unclaimed',
  'variant'       => 'underline',
  'count_variant' => 'plain',
  'items'         => [],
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
      : ($doctor_key === '' ? 'Open' : ($assessments['doctors'][$doctor_key]['name'] ?? $doctor_key)),
    'count' => $count,
  ];
}

$tab_groups = [
  'mine'      => $groups['mine'],
  'unclaimed' => array_replace($groups['unclaimed'], ['label' => 'Open']),
  'reviewed'  => $groups['reviewed'],
  'all'       => ['label' => 'All Active', 'empty' => 'No active assessments. New ones appear in Open.'],
];
foreach ($tab_groups as $group_key => $group) {
  $group_rows     = $assessments['queue'][$group_key];
  $rows_by_status = [];
  foreach ($group_rows as $record) {
    $rows_by_status[$record['status']][] = $record;
  }

  $status_groups = array_intersect_key($config['statuses'], $rows_by_status);
  $queue_tabs['items'][$group_key] = [
    'label'          => $group['label'],
    'count'          => count($group_rows),
    'divider_before' => $group_key === 'unclaimed',
    'content'        => static function () use (
      $render_group,
      $rows_by_status,
      $status_groups,
      $group,
      $group_key,
      $workload
    ): void {
      if ($status_groups === []) {
        ?>
        <div class="assessments-panel mt-2 rounded-lg bg-white">
          <?php $render_group([], $group['empty']); ?>
        </div>
        <?php
        return;
      }
      ?>
      <?php if ($group_key === 'all'): ?>
        <ul class="assessments-workload flex flex-wrap gap-x-4 gap-y-1 px-4 pb-2 text-sm color-muted" role="list"
          aria-label="Active assessments by doctor">
          <?php foreach ($workload as $entry): ?>
            <li class="assessments-workload-item">
              <?= e($entry['label']); ?>
              <span class="assessments-workload-count font-medium tabular-nums color-strong"><?= $entry['count']; ?></span>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
      <?php foreach ($status_groups as $status_key => $status): ?>
        <?php $status_label = in_array($group_key, ['mine', 'all'], true) && $status_key === 'reviewed'
          ? 'Pending Consult' : $status['label']; ?>
        <section class="assessments-group mt-8 first:mt-0" aria-label="<?= e($status_label); ?>">
          <h2 class="assessments-group-title flex items-baseline gap-2 pb-4 pt-3 px-4
            text-base font-semibold color-strong">
            <?= e($status_label); ?>
            <span class="assessments-group-count text-sm font-normal tabular-nums color-muted">
              <?php $group_count = count($rows_by_status[$status_key]); ?>
              <?= $group_count; ?><span class="sr-only"><?= $group_count === 1 ? ' assessment' : ' assessments'; ?></span>
            </span>
          </h2>
          <div class="assessments-panel">
            <?php $render_group($rows_by_status[$status_key], $group['empty'], $group_key); ?>
          </div>
        </section>
      <?php endforeach; ?>
      <?php
    },
  ];
}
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
