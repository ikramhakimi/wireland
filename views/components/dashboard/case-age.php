<?php

/**
 * Component: Case age
 * Purpose: Show how long a case has waited (assessments) or how close it is to due (follow-ups).
 * Structure: Age above the decorative urgency bar, or inline with the bar on the left.
 * Data: age (display label), heat_level (calm, warm, late or critical), inline (optional),
 *       sr_suffix (screen reader text after the label; default ' waiting', '' when the label says it all).
 */
// Heat bar fill and age text per waiting level. The age text always carries the meaning, not the colour.
$heat_styles = [
  'calm'     => ['bar' => 'w-1/4 bg-slate-400', 'text' => 'color-strong'],
  'warm'     => ['bar' => 'w-1/2 bg-amber-400', 'text' => 'color-strong'],
  'late'     => ['bar' => 'w-3/4 bg-amber-600', 'text' => 'color-warning'],
  'critical' => ['bar' => 'w-full bg-red-600', 'text' => 'color-negative'],
];
$heat      = $heat_styles[$heat_level ?? ''] ?? null;
$sr_suffix = $sr_suffix ?? ' waiting';

if ($heat === null) {
  return;
}
?>
<span class="case-row-age <?= ($inline ?? false) ? 'flex flex-row-reverse items-center' : 'grid justify-items-end'; ?>
  gap-2 shrink-0 text-sm font-semibold tabular-nums
  <?= $heat['text']; ?>">
  <span><?= e($age); ?><?php if ($sr_suffix !== ''): ?><span class="sr-only"><?= e($sr_suffix); ?></span><?php endif; ?></span>
  <span class="case-row-heat block w-7 h-1 rounded-full bg-slate-200 overflow-hidden" aria-hidden="true">
    <span class="case-row-heat-fill block h-full rounded-full <?= $heat['bar']; ?>"></span>
  </span>
</span>
