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
 *       size ('sm' = text-xs | 'md' = text-sm | 'lg' = text-base; default 'sm'),
 *       radius ('full' | 'md'; default 'full'), icon (registered SVG name, optional),
 *       icon_position ('leading' | 'trailing'; default 'leading'), icon_only (bool; needs icon; default false),
 *       count (int|string, optional; shown after the label in regular weight, for filter counts; muted on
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
    'neutral'   => 'ring-1 ring-inset ring-tone-200 bg-tone-50 color-default',
    'info'      => 'ring-1 ring-inset ring-blue-200 bg-blue-50 text-blue-600',
    'attention' => 'ring-1 ring-inset ring-amber-200 bg-amber-50 text-amber-600',
    'positive'  => 'ring-1 ring-inset ring-emerald-200 bg-emerald-50 text-emerald-600',
    'negative'  => 'ring-1 ring-inset ring-red-200 bg-red-50 text-red-600',
  ],
  'solid'   => [
    'neutral'   => 'bg-tone-600 text-white',
    'info'      => 'bg-blue-600 text-white',
    'attention' => 'bg-amber-600 text-white',
    'positive'  => 'bg-emerald-600 text-white',
    'negative'  => 'bg-red-600 text-white',
  ],
];
// Heights stay on a 4px grid: sm 24px, md 28px, lg 32px. The inset ring draws the outline without adding height.
// Icon-only padding and icon size add up to the same height, so text and icon-only badges line up in one row.
// Leading and trailing icons pull 2px into the side padding so the icon side looks as balanced as the text side.
$sizes         = [
  'sm' => [
    'box'       => 'px-2.5 py-1',
    'text'      => 'text-xs leading-4',
    'icon'      => 'size-4',
    'icon_only' => 'p-1',
    'only_icon' => 'size-4',
  ],
  'md' => [
    'box'       => 'px-3 py-1',
    'text'      => 'text-sm leading-5',
    'icon'      => 'size-4',
    'icon_only' => 'p-1.5',
    'only_icon' => 'size-4',
  ],
  'lg' => [
    'box'       => 'px-3.5 py-1',
    'text'      => 'text-base leading-6',
    'icon'      => 'size-5',
    'icon_only' => 'p-1.5',
    'only_icon' => 'size-5',
  ],
];
$radii         = [
  'full' => 'rounded-full',
  'md'   => 'rounded-md',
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
  <?= $sizes[$size]['text']; ?> font-medium <?= $radii[$radius]; ?> <?= $tones[$variant][$tone]; ?>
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
      <span class="badge-count ml-0.5 font-normal tabular-nums<?= $variant === 'outline' ? ' color-muted' : ''; ?>">
        <?= e($count); ?>
      </span>
    <?php endif; ?>
    <?php if ($icon !== '' && $icon_position === 'trailing'): ?>
      <?php svg($icon, $icon_class . ' -mr-0.5'); ?>
    <?php endif; ?>
  <?php endif; ?>
</span>
