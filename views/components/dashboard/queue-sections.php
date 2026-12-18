<?php

/**
 * Component: Queue sections
 * Purpose: Show a dashboard queue grouped under headings with counts.
 * Structure: A heading with its count, then a queue list, for each populated group.
 * Data: sections (rows keyed by heading), noun (singular and plural count label for screen readers,
 *       e.g. ['assessment', 'assessments']), list (queue-list props except rows).
 */

?>
<?php foreach ($sections as $section_label => $section_rows): ?>
  <section class="queue-group mt-5 pt-5 border-t border-dashed border-tone-300
    first:border-0 first:mt-0 first:pt-0" aria-label="<?= e($section_label); ?>">
    <h2 class="queue-group-title flex items-baseline gap-2 pb-2
      font-semibold color-strong leading-tight">
      <?= e($section_label); ?>
      <span class="queue-group-count font-normal tabular-nums color-muted">
        <?php $group_count = count($section_rows); ?>
        <?= $group_count; ?><span class="sr-only"> <?= e($group_count === 1 ? $noun[0] : $noun[1]); ?></span>
      </span>
    </h2>
    <div class="queue-panel">
      <?php component('dashboard/queue-list', $list + ['rows' => $section_rows]); ?>
    </div>
  </section>
<?php endforeach; ?>
