<?php

/**
 * Component: Design guide caption
 * Purpose: "Do" or "Don't" caption under a visual example in a /design foundation section.
 * Structure: <figcaption> with a check or cross icon, the bold verdict and the text. Use inside a <figure>.
 * Data: type ('do' | 'dont'; default 'do'), text (plain text).
 */
$type = ($type ?? 'do') === 'dont' ? 'dont' : 'do';
$text = $text ?? '';

?>
<figcaption class="guide-caption flex items-start gap-2 mt-3 text-sm color-default">
  <?php if ($type === 'do'): ?>
    <?php svg('checkbox-circle-line', 'size-5 shrink-0 color-positive'); ?>
    <span><strong class="font-medium color-strong">Do:</strong> <?= e($text); ?></span>
  <?php else: ?>
    <?php svg('close-line', 'size-5 shrink-0 color-negative'); ?>
    <span><strong class="font-medium color-strong">Don&rsquo;t:</strong> <?= e($text); ?></span>
  <?php endif; ?>
</figcaption>
