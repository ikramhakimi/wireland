<?php

/**
 * Component: Design guide steps
 * Purpose: Numbered "how to apply" steps for a /design foundation section.
 * Structure: <ol> grid, two columns from sm; each step has a number, a title and a short text.
 * Data: steps (list of ['title' => string, 'text' => string], plain text).
 */
$steps = $steps ?? [];

?>
<ol class="guide-steps grid gap-6 sm:grid-cols-2">
  <?php foreach ($steps as $step_index => $step): ?>
    <li class="guide-step flex gap-4">
      <span class="guide-step-number flex-center shrink-0 size-8 text-sm font-semibold
        rounded-full bg-surface-muted color-strong"><?= $step_index + 1; ?></span>
      <div class="guide-step-content min-w-0">
        <h4 class="guide-step-title font-medium color-strong"><?= e($step['title']); ?></h4>
        <p class="guide-step-text mt-1 text-sm color-default"><?= e($step['text']); ?></p>
      </div>
    </li>
  <?php endforeach; ?>
</ol>
