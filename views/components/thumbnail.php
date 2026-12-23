<?php

/**
 * Component: Thumbnail
 * Purpose: One consistent square for avatars and product photos, so every list, card and row shares
 *          the same shape, tone and icon scale.
 * Structure: <span> rounded-square box (1:1, bg-tone-200; radius steps up with size). With src it shows the photo
 *            (avatar: cover, product: contain); without src it shows a centered SVG icon in color-muted.
 *            Decorative by default (aria-hidden); pass a label to expose it as an image.
 * Data: type ('avatar' | 'product'; default 'product'),
 *       size ('24' | '32' | '40' | '48' | '64' | '80' | 'full'; default '64'), the box size in px,
 *       src (asset path or absolute/data URL, optional; empty shows the placeholder icon),
 *       label (accessible name, optional), class (extra classes, e.g. shrink-0),
 *       hover (bool; default false): darkens to bg-tone-300 while the parent link/card with `group` is hovered.
 *       icon (registered svg name, optional; replaces the placeholder icon, e.g. 'men-line'),
 *       icon_class (extra icon classes, optional, e.g. a text color).
 *       Sizes: the number is the box in px; full fills the parent width (grid cards).
 */
$type  = ($type ?? 'product') === 'avatar' ? 'avatar' : 'product';
$hover = ($hover ?? false) === true;
$src   = $src ?? '';
// Asset paths go through asset_url(); absolute, root-relative and data URLs are used as given.
$src   = $src !== '' && preg_match('#^(https?:|data:|/)#', $src) !== 1 ? asset_url($src) : $src;
$fits  = [
  'avatar'  => 'object-cover',
  'product' => 'object-contain',
];
$label = $label ?? '';
$class = $class ?? '';
$icons = [
  'avatar'  => 'user-line',
  'product' => 'image-line',
];
$icon       = ($icon ?? '') !== '' ? $icon : $icons[$type];
$icon_class = ($icon_class ?? '') !== '' ? ' ' . $icon_class : '';
$sizes = [
  '24'   => ['box' => 'size-6',  'icon' => 'size-3.5', 'radius' => 'rounded-inset'],
  '32'   => ['box' => 'size-8',  'icon' => 'size-4',   'radius' => 'rounded-inset'],
  '40'   => ['box' => 'size-10', 'icon' => 'size-5',   'radius' => 'rounded-control'],
  '48'   => ['box' => 'size-12', 'icon' => 'size-5',   'radius' => 'rounded-control'],
  '64'   => ['box' => 'size-16', 'icon' => 'size-5',   'radius' => 'rounded-control'],
  '80'   => ['box' => 'size-20', 'icon' => 'size-5',   'radius' => 'rounded-panel'],
  'full' => ['box' => 'w-full',  'icon' => 'size-5',   'radius' => 'rounded-panel'],
];
$size  = (string) ($size ?? '');
$size  = isset($sizes[$size]) ? $size : '64';
$a11y  = $label !== '' ? 'role="img" aria-label="' . e($label) . '"' : 'aria-hidden="true"';
?>
<span class="thumbnail thumbnail-<?= $type; ?> thumbnail-<?= $size; ?> flex-center aspect-square <?= $sizes[$size]['box']; ?>
  relative overflow-hidden <?= $sizes[$size]['radius']; ?> bg-tone-200 color-muted<?= $hover ? ' transition-colors group-hover:bg-tone-300' : ''; ?><?= $class !== '' ? ' ' . e($class) : ''; ?>" <?= $a11y; ?>>
  <?php if ($src !== ''): ?>
    <img src="<?= e($src); ?>" alt="" width="96" height="96" loading="lazy"
      class="thumbnail-image absolute inset-0 size-full <?= $fits[$type]; ?>">
  <?php else: ?>
    <?php svg($icon, 'thumbnail-icon ' . $sizes[$size]['icon'] . $icon_class); ?>
  <?php endif; ?>
</span>
