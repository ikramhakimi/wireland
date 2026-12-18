<?php

/**
 * Component: Queue list
 * Purpose: Render a dashboard queue as datatable rows, shared by the assessment and follow-up queues.
 * Structure: Optional header row (hidden from assistive tech), then one row per entry, or an empty state.
 * Data: rows (entries, passed one at a time to render_row), empty (empty-state text),
 *       render_row (callback that renders one row's <li>), header (optional callback for the column headings).
 */
$header = $header ?? null;

?>
<?php if ($rows === []): ?>
  <p class="queue-empty p-4 text-base color-muted"><?= e($empty); ?></p>
<?php else: ?>
  <?php if ($header !== null): ?>
    <?php $header(); ?>
  <?php endif; ?>
  <ul class="queue-list data-table-list" role="list">
    <?php foreach ($rows as $row): ?>
      <?php $render_row($row); ?>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>
