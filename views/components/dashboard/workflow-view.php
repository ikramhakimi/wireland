<?php

/**
 * Component: Workflow view
 * Purpose: Render one Workflow List queue view (Mine, Pending Consult, Open, All Active, Reviewed or search
 *          results).
 * Structure: A flat assessment list when the view has no headed sections; otherwise headed sections,
 *            with the per-doctor workload line first in All Active. Rows are dashboard/queue-row datatable rows
 *            inside dashboard/queue-list.
 * Data: view_key, view (empty, rows, sections from includes/workflow-list-data.php),
 *       list (row_item, token, action_url, id_prefix), workload (label, count; All Active only).
 */
$workload   = $workload ?? [];
$queue_list = [
  'empty'      => $view['empty'],
  'header'     => static function (): void {
    ?>
    <div aria-hidden="true" class="data-table-header hidden px-4 py-3
      text-sm font-medium color-muted border-b border-tone-200">
      <div class="data-table-heading-group flex gap-4 min-w-0 basis-2/5 shrink-0">
        <span class="data-table-heading w-3/4 shrink-0">Client</span>
        <span class="data-table-heading w-6 shrink-0">Updates</span>
      </div>
      <div class="data-table-heading-group flex flex-1 gap-4 min-w-0">
        <span class="data-table-heading min-w-0 flex-1">Reported Changes</span>
        <span class="data-table-heading shrink-0 text-end">Action</span>
      </div>
    </div>
    <?php
  },
  'render_row' => static function (array $record) use ($list, $view_key): void {
    component('dashboard/queue-row', [
      'item'         => ($list['row_item'])($record),
      'token'        => $list['token'],
      'action_url'   => $list['action_url'],
      'datatable'    => true,
      'show_doctor'  => in_array($view_key, ['all', 'search'], true),
      // Release applies to In Review and Awaiting Client cases only, so Pending Consult skips the menu slot.
      'show_release' => $view_key === 'mine',
      'flags_id'     => $list['id_prefix'] . '-flags-' . $view_key . '-' . $record['id'],
      'updates_id'   => $list['id_prefix'] . '-updates-' . $view_key . '-' . $record['id'],
    ]);
  },
];

?>
<?php if ($view['sections'] === []): ?>
  <?php // Pending Consult holds one status and Open is almost all New, so they skip the headings. ?>
  <div class="assessments-panel rounded-lg">
    <?php component('dashboard/queue-list', $queue_list + ['rows' => $view['rows']]); ?>
  </div>
<?php else: ?>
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
  <?php component('dashboard/queue-sections', [
    'sections' => $view['sections'],
    'noun'     => ['assessment', 'assessments'],
    'list'     => $queue_list,
  ]); ?>
<?php endif; ?>
