<?php

/**
 * Component: Assessment timeline
 * Purpose: How long each step of an assessment took, and how long the open step has waited, on one line.
 * Structure: Ordered list that scrolls sideways on narrow screens. Each step: dot on a line, label, date, optional
 *            meta (doctor, plan), and the gap to the next step ("+2d", "Same day") above the line. The open step
 *            (what the case waits for now) has a hollow dot and a dashed line leading to it; its tone colors the
 *            dot and meta when the wait passes the clinic's waiting days.
 * Data: steps (list of label, date, meta (optional), gap (to the next step; '' for none), open (bool),
 *       tone ('' | 'attention' | 'negative')), label (accessible list name; default 'Case timeline'),
 *       class (extra classes).
 */
$steps = $steps ?? [];
$label = $label ?? 'Case timeline';
$class = $class ?? '';
$tones = [
  ''          => ['dot' => 'border-tone-400 bg-surface', 'meta' => 'color-muted'],
  'attention' => ['dot' => 'border-warning bg-warning-surface', 'meta' => 'font-medium color-warning'],
  'negative'  => ['dot' => 'border-negative bg-negative-surface', 'meta' => 'font-medium color-negative'],
];

if ($steps === []) {
  return;
}
?>
<div class="assessment-timeline overflow-x-auto<?= $class !== '' ? ' ' . e($class) : ''; ?>">
  <ol class="assessment-timeline-list flex min-w-max pt-5 pb-1" role="list" aria-label="<?= e($label); ?>">
    <?php foreach ($steps as $index => $step): ?>
      <?php
      $is_open = !empty($step['open']);
      $is_last = $index === count($steps) - 1;
      $next    = $steps[$index + 1] ?? null;
      $tone    = $tones[$step['tone'] ?? ''] ?? $tones[''];
      ?>
      <li class="assessment-timeline-step relative w-36 pr-4 pt-5">
        <?php if (!$is_last): ?>
          <span class="assessment-timeline-line absolute top-1.25 left-0 right-0 border-t-2
            <?= !empty($next['open']) ? 'border-dashed border-line-strong' : 'border-solid border-selected'; ?>"
            aria-hidden="true"></span>
        <?php endif; ?>
        <span class="assessment-timeline-dot absolute top-0 left-0 size-3 rounded-full border-2
          <?= $is_open ? $tone['dot'] : 'border-selected bg-selected'; ?>" aria-hidden="true"></span>
        <span class="assessment-timeline-label block text-base font-medium color-strong"><?= e($step['label']); ?></span>
        <span class="assessment-timeline-date block font-mono text-sm tabular-nums color-muted">
          <?= e($step['date']); ?>
        </span>
        <?php if (($step['meta'] ?? '') !== ''): ?>
          <span class="assessment-timeline-meta block text-sm <?= $is_open ? $tone['meta'] : 'color-default'; ?>">
            <?= e($step['meta']); ?>
          </span>
        <?php endif; ?>
        <?php // After the step's text in reading order; drawn above the line leading to the next step. ?>
        <?php if (!$is_last && ($step['gap'] ?? '') !== ''): ?>
          <span class="assessment-timeline-gap absolute -top-4 left-1/2 font-mono text-sm tabular-nums
            color-muted"><span class="sr-only">Next step after </span><?= e($step['gap']); ?></span>
        <?php endif; ?>
      </li>
    <?php endforeach; ?>
  </ol>
</div>
