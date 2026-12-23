<?php

/**
 * Component: Timeline
 * Purpose: Numbered (or icon) steps joined by a dashed connector line.
 * Structure: <ol> of steps. Default size: mobile vertical rail (dot left, text right, vertical line between dots);
 *            desktop (lg) one column per step, horizontal line between dots. Compact size: vertical rail at
 *            every width, smaller dots and body-size titles, for steps inside content (cards, panels, pages).
 *            Compact inline: compact on mobile, one column per step from lg with a horizontal line between dots.
 * Data: items (title, text, done (optional bool: filled dot with a check),
 *       current (optional bool: the step in progress; amber dot, announced as current),
 *       icon (optional svg name shown in the dot instead of the number),
 *       meta (optional short text above the title, e.g. a timeframe; replaces the visible step label),
 *       gap (optional, compact only: short time to the next step, e.g. "+2d", shown on the connector line));
 *       size ('default' | 'compact');
 *       inline (bool, compact only: steps side by side from lg);
 *       start (first step number, default 1; continues numbering in a shortened list);
 *       alignment ('left' | 'center', desktop only, default size or compact inline; default 'left');
 *       label (screen-reader prefix, default 'Step'); show_label (bool: show "<label> <number>" above the title);
 *       dot ('outline' default | 'muted': soft filled dot, regular-weight label);
 *       inset (bool, default size only: extra padding on the steps from lg; both sides when centred,
 *       right side only when left-aligned);
 *       class (extra classes on the wrapper).
 */
$items       = $items ?? [];
$size        = ($size ?? 'default') === 'compact' ? 'compact' : 'default';
$start       = max(1, (int) ($start ?? 1));
$alignment   = ($alignment ?? 'left') === 'center' ? 'center' : 'left';
$label       = $label ?? 'Step';
$show_label  = !empty($show_label);
$class       = $class ?? '';
$inline      = !empty($inline) && $size === 'compact';
$is_muted    = ($dot ?? 'outline') === 'muted';
$dot_idle    = $is_muted
  ? 'border-line-subtle bg-surface-muted color-strong'
  : 'border-tone-500 bg-surface color-strong';
$label_class = $is_muted ? 'font-normal' : 'font-medium';
$inset_class = !empty($inset) && $size === 'default' ? ($alignment === 'center' ? ' lg:px-20' : ' lg:pr-40') : '';
$columns     = [
  2 => 'lg:grid-cols-2',
  3 => 'lg:grid-cols-3',
  4 => 'lg:grid-cols-4',
  5 => 'lg:grid-cols-5',
];
$cols_class  = $columns[count($items)] ?? 'lg:grid-cols-4';
$align_class = $alignment === 'center'
  ? 'lg:flex lg:flex-col lg:items-center lg:text-center lg:not-last:after:left-1/2 lg:not-last:after:-right-[calc(50%+2rem)]'
  : 'lg:block lg:not-last:after:left-12 lg:not-last:after:-right-8';
$styles      = [
  'default' => [
    'list'  => 'gap-8 ' . $cols_class,
    'step'  => 'gap-x-4 ' . $align_class . '
      not-last:after:top-12 not-last:after:-bottom-8 not-last:after:left-6
      lg:not-last:after:top-6 lg:not-last:after:bottom-auto lg:not-last:after:border-l-0 lg:not-last:after:border-t',
    'dot'   => 'size-12 text-lg rounded-panel',
    'body'  => 'pt-3 lg:pt-0',
    'title' => 'text-xl font-semibold lg:mt-6',
    'text'  => 'max-w-64 mt-2' . ($alignment === 'center' ? ' lg:mx-auto' : ''),
  ],
  'compact' => [
    'list'  => 'gap-5',
    'step'  => 'gap-x-3 not-last:after:top-8 not-last:after:-bottom-5 not-last:after:left-4',
    'dot'   => 'size-8 text-sm rounded-control',
    'body'  => 'pt-1.5',
    'title' => 'text-sm font-semibold',
    'text'  => 'max-w-lg mt-0.5',
  ],
];
$style = $styles[$size];
if ($inline) {
  $style['list'] .= ' lg:gap-6 ' . $cols_class;
  $style['step'] .= ($alignment === 'center'
    ? ' lg:flex-col lg:items-center lg:text-center lg:not-last:after:left-1/2
      lg:not-last:after:-right-[calc(50%+1.5rem)]'
    : ' lg:block lg:not-last:after:left-8 lg:not-last:after:-right-6')
    . ' lg:not-last:after:top-4 lg:not-last:after:bottom-auto lg:not-last:after:border-l-0 lg:not-last:after:border-t';
  $style['body'] .= ' lg:pt-3';
  $style['text'] .= $alignment === 'center' ? ' lg:mx-auto' : '';
}
$gap_class = $inline ? ' lg:left-auto lg:-right-3 lg:top-4 lg:bottom-auto lg:translate-x-1/2 lg:-translate-y-1/2' : '';

if ($items === []) {
  return;
}
?>
<div class="timeline timeline-<?= $size; ?><?= $class !== '' ? ' ' . e($class) : ''; ?>">
  <ol class="timeline-steps grid <?= $style['list'] . $inset_class; ?>">
    <?php foreach ($items as $index => $item): ?>
      <?php
      $number  = $start + $index;
      $is_done = !empty($item['done']);
      $is_now  = !$is_done && !empty($item['current']);
      $icon    = $item['icon'] ?? '';
      $meta    = $item['meta'] ?? '';
      $gap     = $size === 'compact' && $index < count($items) - 1 ? ($item['gap'] ?? '') : '';
      ?>
      <li class="timeline-step relative flex <?= $style['step']; ?>
        not-last:after:absolute not-last:after:border-l not-last:after:border-dashed not-last:after:border-line-strong
        not-last:after:content-['']">
        <span class="timeline-dot relative z-1 flex-center shrink-0 font-medium border <?= $style['dot']; ?>
          <?= $is_done ? 'border-selected bg-selected text-white'
            : ($is_now ? 'border-amber-400 bg-warning-surface color-warning' : $dot_idle); ?>"
          aria-hidden="true">
          <?php if ($is_done): ?>
            <?php svg('check-line', $size === 'compact' ? 'size-4' : 'size-5'); ?>
          <?php elseif ($icon !== ''): ?>
            <?php svg($icon, $size === 'compact' ? 'size-4' : 'size-5'); ?>
          <?php else: ?>
            <?= $number; ?>
          <?php endif; ?>
        </span>
        <div class="timeline-body flex-1 min-w-0 <?= $style['body']; ?>">
          <h3 class="timeline-title <?= $style['title']; ?> color-strong">
            <?php if ($meta !== ''): ?>
              <span class="sr-only"><?= e($label); ?> <?= $number; ?>: </span>
              <span class="timeline-label block mb-1 text-xs <?= $label_class; ?> color-muted">
                <?= e($meta); ?><span class="sr-only">, </span>
              </span>
            <?php elseif ($show_label): ?>
              <span class="timeline-label block mb-1 text-xs <?= $label_class; ?> color-muted">
                <?= e($label); ?> <?= $number; ?><span class="sr-only">: </span>
              </span>
            <?php else: ?>
              <span class="sr-only"><?= e($label); ?> <?= $number; ?>: </span>
            <?php endif; ?>
            <?= e($item['title'] ?? ''); ?>
            <?php if ($is_done): ?>
              <span class="sr-only"> (done)</span>
            <?php elseif ($is_now): ?>
              <span class="sr-only"> (current)</span>
            <?php endif; ?>
          </h3>
          <?php if (($item['text'] ?? '') !== ''): ?>
            <p class="timeline-text <?= $style['text']; ?> text-sm leading-normal text-pretty
              color-muted"><?= e($item['text']); ?></p>
          <?php endif; ?>
        </div>
        <?php if ($gap !== ''): ?>
          <span class="timeline-gap absolute z-1 left-4 -bottom-2.5 -translate-x-1/2 translate-y-1/2<?= $gap_class; ?>
            px-1.5 rounded-full font-mono text-xs/4 tabular-nums whitespace-nowrap bg-surface ring-1 ring-line color-muted">
            <span class="sr-only">Next step after </span><?= e($gap); ?>
          </span>
        <?php endif; ?>
      </li>
    <?php endforeach; ?>
  </ol>
</div>
