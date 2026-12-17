<?php

/**
 * Component: Assessment queue sections
 * Purpose: Show an assessment queue grouped under headings with counts.
 * Structure: A heading and assessment list for each populated group.
 * Data: sections (rows keyed by heading), list (assessment-queue-list props except rows).
 */

?>
<?php foreach ($sections as $section_label => $section_rows): ?>
  <section class="assessments-group mt-5 pt-5 border-t border-dashed border-tone-300 
    first:border-0 first:mt-0 first:pt-0" aria-label="<?= e($section_label); ?>">
    <h2 class="assessments-group-title flex items-baseline gap-2 pb-2
      font-semibold color-strong leading-tight">
      <?= e($section_label); ?>
      <span class="assessments-group-count font-normal tabular-nums color-muted">
        <?php $group_count = count($section_rows); ?>
        <?= $group_count; ?><span class="sr-only"><?= $group_count === 1 ? ' assessment' : ' assessments'; ?></span>
      </span>
    </h2>
    <div class="assessments-panel">
      <?php component('dashboard/assessment-queue-list', $list + ['rows' => $section_rows]); ?>
    </div>
  </section>
<?php endforeach; ?>
