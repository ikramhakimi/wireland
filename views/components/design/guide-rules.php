<?php

/**
 * Component: Design guide rules
 * Purpose: Side-by-side "Do" and "Don't" lists for a /design foundation or component section.
 * Structure: Two columns from sm; each item has a check (do) or cross (don't) icon. No outer margin: place it in
 *            a grid demo (gap-6), usually the last demo of a section, titled "Do &amp; Don&rsquo;t".
 * Data: do (list of plain-text rules), dont (list of plain-text rules).
 */
$rule_groups = [
  'do'   => $do ?? [],
  'dont' => $dont ?? [],
];

?>
<div class="guide-rules grid gap-6 sm:grid-cols-2">
  <?php foreach ($rule_groups as $rule_type => $rules): ?>
    <div class="guide-rule-group">
      <h4 class="guide-rule-title font-medium color-strong"><?= $rule_type === 'do' ? 'Do' : 'Don&rsquo;t'; ?></h4>
      <ul class="guide-rule-list grid gap-2 mt-3">
        <?php foreach ($rules as $rule): ?>
          <li class="guide-rule flex items-start gap-2 text-sm color-default">
            <?php if ($rule_type === 'do'): ?>
              <?php svg('checkbox-circle-line', 'size-5 shrink-0 color-positive'); ?>
            <?php else: ?>
              <?php svg('close-line', 'size-5 shrink-0 color-negative'); ?>
            <?php endif; ?>
            <span><?= e($rule); ?></span>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endforeach; ?>
</div>
