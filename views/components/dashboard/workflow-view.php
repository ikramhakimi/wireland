<?php

/**
 * Component: Workflow view
 * Purpose: Render one Workflow List queue view (Mine, Pending Consult, Open, All Active, Reviewed or search
 *          results).
 * Structure: A flat assessment list when the view has no headed sections; otherwise headed sections,
 *            with the per-doctor workload line first in All Active.
 * Data: view_key, view (empty, rows, sections from includes/workflow-list-data.php),
 *       list (assessment-queue-list props except empty, view and rows), workload (label, count; All Active only).
 */
$workload = $workload ?? [];
$list     = $list + ['empty' => $view['empty'], 'view' => $view_key];

?>
<?php if ($view['sections'] === []): ?>
  <?php // Pending Consult holds one status and Open is almost all New, so they skip the headings. ?>
  <div class="assessments-panel mt-2 rounded-lg">
    <?php component('dashboard/assessment-queue-list', $list + ['rows' => $view['rows']]); ?>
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
  <?php component('dashboard/assessment-queue-sections', ['sections' => $view['sections'], 'list' => $list]); ?>
<?php endif; ?>
