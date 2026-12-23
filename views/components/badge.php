<?php

/**
 * Component: Badge
 * Purpose: Short category or status label.
 * Structure: <span> with an optional decorative icon; the label carries the meaning, so color is never the only cue.
 *            Outline: tinted background with an inset ring. Solid: white text on a filled tone, for counts and
 *            labels that must stand out. The ring takes no space, so both variants share one size.
 *            Icon only: the label moves to visually hidden text, so screen readers still announce it.
 * Data: label, tone ('neutral' | 'info' | 'attention' | 'positive' | 'negative'; default 'neutral'),
 *       variant ('outline' | 'solid'; default 'outline'),
 *       size ('sm' = 20px, text-sm | 'md' = 24px, text-sm | 'lg' = 28px, text-base; default 'sm'),
 *       radius ('full' | 'md'; default 'full'), icon (registered SVG name, optional),
 *       icon_position ('leading' | 'trailing'; default 'leading'), icon_only (bool; needs icon; default false),
 *       count (int|string, optional; shown after the label with tabular numbers, for filter counts; muted on
 *       outline, label color on solid so it keeps contrast),
 *       class (extra classes).
 */
$label         = $label ?? '';
$icon          = $icon ?? '';
$class         = $class ?? '';
$variant       = ($variant ?? 'outline') === 'solid' ? 'solid' : 'outline';
$size          = in_array($size ?? '', ['sm', 'md', 'lg'], true) ? $size : 'sm';
$radius        = ($radius ?? 'full') === 'md' ? 'md' : 'full';
$icon_position = ($icon_position ?? 'leading') === 'trailing' ? 'trailing' : 'leading';
$icon_only     = !empty($icon_only) && $icon !== '';
$count         = isset($count) && !$icon_only ? (string) $count : '';
// Solid tones use shades that keep white text at 4.5:1 or more.
$tones         = [
  'outline' => [
    'neutral'   => 'ring-1 ring-inset ring-line bg-surface-subtle color-default',
    'info'      => 'ring-1 ring-inset ring-primary-line bg-primary-surface color-primary',
    'attention' => 'ring-1 ring-inset ring-warning-line bg-warning-surface color-warning',
    'positive'  => 'ring-1 ring-inset ring-positive-line bg-positive-surface color-positive',
    'negative'  => 'ring-1 ring-inset ring-negative-line bg-negative-surface color-negative',
  ],
  'solid'   => [
    'neutral'   => 'bg-tone-600 text-white',
    'info'      => 'bg-primary text-white',
    'attention' => 'bg-warning text-white',
    'positive'  => 'bg-positive text-white',
    'negative'  => 'bg-negative text-white',
  ],
];
// Heights match the line height of the text beside the badge: sm 20px (text-base line), md 24px (text-lg line),
// lg 28px (text-xl line). Side padding stays on the 4px grid. The inset ring draws the outline without adding height.
// Icon-only padding and icon size add up to the same height, so text and icon-only badges line up in one row.
// Leading and trailing icons pull 2px into the side padding so the icon side looks as balanced as the text side.
$sizes         = [
  'sm' => [
    'box'       => 'px-2 py-0.5',
    'text'      => 'text-sm leading-4',
    'icon'      => 'size-4',
    'icon_only' => 'p-0.5',
    'only_icon' => 'size-4',
  ],
  'md' => [
    'box'       => 'px-3 py-1',
    'text'      => 'text-sm leading-4',
    'icon'      => 'size-4',
    'icon_only' => 'p-1',
    'only_icon' => 'size-4',
  ],
  'lg' => [
    'box'       => 'px-3 py-1',
    'text'      => 'text-base leading-5',
    'icon'      => 'size-5',
    'icon_only' => 'p-1',
    'only_icon' => 'size-5',
  ],
];
$radii         = [
  'full' => 'rounded-full',
  'md'   => 'rounded-control',
];
$tone          = isset($tones['outline'][$tone ?? '']) ? $tone : 'neutral';
$padding       = $icon_only ? $sizes[$size]['icon_only'] : $sizes[$size]['box'];
$icon_size     = $icon_only ? $sizes[$size]['only_icon'] : $sizes[$size]['icon'];
$icon_class    = 'badge-icon ' . $icon_size . ' shrink-0';

if ($label === '') {
  return;
}
?>
<span class="badge badge-<?= $variant; ?> badge-<?= e($tone); ?> inline-flex items-center gap-1 <?= $padding; ?>
  <?= $sizes[$size]['text']; ?> font-normal whitespace-nowrap <?= $radii[$radius]; ?> <?= $tones[$variant][$tone]; ?>
  <?= e($class); ?>">
  <?php if ($icon_only): ?>
    <?php svg($icon, $icon_class); ?>
    <span class="sr-only"><?= e($label); ?></span>
  <?php else: ?>
    <?php if ($icon !== '' && $icon_position === 'leading'): ?>
      <?php svg($icon, $icon_class . ' -ml-0.5'); ?>
    <?php endif; ?>
    <?= e($label); ?>
    <?php if ($count !== ''): ?>
      <span class="badge-count ml-0.5 tabular-nums<?= $variant === 'outline' ? ' color-muted' : ''; ?>">
        <?= e($count); ?>
      </span>
    <?php endif; ?>
    <?php if ($icon !== '' && $icon_position === 'trailing'): ?>
      <?php svg($icon, $icon_class . ' -mr-0.5'); ?>
    <?php endif; ?>
  <?php endif; ?>
</span>
