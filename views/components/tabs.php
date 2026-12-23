<?php

/**
 * Component: Tabs
 * Purpose: Switch related content panels without navigating away from the page.
 * Structure: Horizontally scrolling triggers with optional icons and count badges, and linked panels.
 * Data: id (unique per instance), label (accessible group name), items (keyed label/title/description arrays),
 *       items may set icon_before and icon_after (registered SVG names) and count (integer, including zero).
 *       items may set marker (background utility, e.g. bg-warning) for a decorative square before the label,
 *       so the tabs double as a legend for status squares elsewhere on the page.
 *       items may set divider_before to add a decorative divider before a tab in panels mode.
 *       split_at_divider (optional, panels mode) aligns tabs after the divider to the end of the row.
 *       full_width (optional) stretches the row to its container and gives every tab the same width.
 *       items may set content (callable) to render their own panel markup instead of title/description,
 *       e.g. form fields; tabs.js opens the panel holding the first invalid control on submit.
 *       variant (underline default, segmented, pill), size (default 40px/14px, small 32px/12px), active.
 *       tone (default, inverse) — inverse is underline-only, for triggers on a dark surface (e.g. tone-900);
 *       panel content keeps default colors, so pair inverse with controls mode or panels on a light surface.
 *       count_variant (solid default, plain for muted counts without a background).
 *       mode (panels default, controls, links), js_hook (controls and links); controls emit data-value and
 *       aria-pressed.
 *       Links with js_hook emit data-value (the item key), and a plain count gets the {js_hook}-count hook, so a
 *       script can redraw counts.
 *       Controls mode renders no panels and leaves behavior to the caller.
 *       Links mode renders a nav of links (items need href; the active item gets aria-current="page") and no
 *       panels; the page renders the active view. Links support divider_before and split_at_divider.
 *       Load assets/js/tabs.js for automatic activation and arrow/Home/End keyboard navigation.
 */
$mode    = in_array($mode ?? '', ['controls', 'links'], true) ? $mode : 'panels';
$js_hook = $js_hook ?? '';
$id      = $id ?? '';
$label   = $label ?? 'Content views';
$items   = $items ?? [];
$variant = in_array($variant ?? '', ['underline', 'segmented', 'pill'], true) ? $variant : 'underline';
$size    = ($size ?? 'default') === 'small' ? 'small' : 'default';
$active  = array_key_exists($active ?? '', $items) ? $active : array_key_first($items);
$tone    = ($tone ?? 'default') === 'inverse' && $variant === 'underline' ? 'inverse' : 'default';
$split_at_divider = $split_at_divider ?? false;
$full_width       = $full_width ?? false;
$list_width       = $split_at_divider || $full_width ? ' w-full' : '';
$trigger_width    = $full_width ? ' flex-1' : '';
$tone_class       = $tone === 'inverse' ? ' tabs-inverse' : '';

if ($id === '' || $items === []) {
  return;
}

$count_variant = $count_variant ?? 'solid';
$link_hook     = $js_hook !== '' && $mode === 'links' ? ' ' . $js_hook : '';
$count_hook    = $js_hook !== '' && $mode !== 'panels' ? ' ' . $js_hook . '-count' : '';
$render_trigger = static function (array $item) use ($count_variant, $count_hook): void {
  $icon_before = $item['icon_before'] ?? '';
  $icon_after  = $item['icon_after'] ?? '';
  $marker      = $item['marker'] ?? '';
  $count       = $item['count'] ?? null;
  $plain_count = $count !== null && $count_variant === 'plain';

  if ($icon_before === '' && $icon_after === '' && $marker === '' && $count === null) {
    echo e($item['label']);
    return;
  }
  ?>
  <span class="tabs-trigger-content flex items-center <?= $plain_count ? 'gap-2' : 'gap-1.5'; ?>">
    <?php if ($icon_before !== ''): ?>
      <?php svg($icon_before, 'tabs-icon size-4 shrink-0'); ?>
    <?php endif; ?>
    <?php if ($marker !== ''): ?>
      <span aria-hidden="true" class="tabs-marker size-2 shrink-0 rounded-mark <?= e($marker); ?>"></span>
    <?php endif; ?>
    <span class="tabs-label"><?= e($item['label']); ?></span>
    <?php if ($icon_after !== ''): ?>
      <?php svg($icon_after, 'tabs-icon size-4 shrink-0'); ?>
    <?php endif; ?>
    <?php if ($plain_count): ?>
      <span class="tabs-count font-normal color-muted<?= e($count_hook); ?>"><?= e($count); ?></span>
    <?php elseif ($count !== null): ?>
      <?php component('badge', ['label' => $count, 'variant' => 'solid']); ?>
    <?php endif; ?>
  </span>
  <?php
};

$render_divider = static function (array $item) use ($split_at_divider): void {
  if (!($item['divider_before'] ?? false)) {
    return;
  }
  ?>
  <span aria-hidden="true"
    class="tabs-divider w-px self-center h-3<?= $split_at_divider ? ' shrink-0 ml-auto' : ''; ?> bg-line-strong">
  </span>
  <?php
};

?>
<?php if ($mode === 'links'): ?>
<nav aria-label="<?= e($label); ?>" class="tabs tabs-<?= e($variant); ?> tabs-<?= e($size); ?><?= $tone_class; ?> min-w-0">
  <div class="tabs-list<?= $list_width; ?>">
    <?php foreach ($items as $item_key => $item): ?>
      <?php $render_divider($item); ?>
      <a id="<?= e($id . '-link-' . $item_key); ?>" href="<?= e($item['href'] ?? ''); ?>"
        <?= $item_key === $active ? 'aria-current="page"' : ''; ?>
        <?= $link_hook !== '' ? 'data-value="' . e($item_key) . '"' : ''; ?>
        class="tabs-trigger<?= $trigger_width; ?> inline-flex items-center<?= e($link_hook); ?>"><?php
        $render_trigger($item); ?></a>
    <?php endforeach; ?>
  </div>
</nav>
<?php elseif ($mode === 'controls'): ?>
<div class="tabs tabs-<?= e($variant); ?> tabs-<?= e($size); ?><?= $tone_class; ?> min-w-0">
  <div role="group" aria-label="<?= e($label); ?>" class="tabs-list<?= $list_width; ?>">
    <?php foreach ($items as $item_key => $item): ?>
      <button id="<?= e($id . '-control-' . $item_key); ?>" type="button"
        data-value="<?= e($item_key); ?>" aria-pressed="<?= $item_key === $active ? 'true' : 'false'; ?>"
        class="tabs-trigger<?= $trigger_width; ?> <?= e($js_hook); ?>"><?php $render_trigger($item); ?></button>
    <?php endforeach; ?>
  </div>
</div>
<?php else: ?>
<div class="tabs tabs-<?= e($variant); ?> tabs-<?= e($size); ?><?= $tone_class; ?> min-w-0 js-component-tabs">
  <div role="tablist" aria-label="<?= e($label); ?>" class="tabs-list<?= $list_width; ?>">
    <?php foreach ($items as $item_key => $item): ?>
      <?php $render_divider($item); ?>
      <button id="<?= e($id . '-tab-' . $item_key); ?>" type="button" role="tab"
        aria-controls="<?= e($id . '-panel-' . $item_key); ?>"
        aria-selected="<?= $item_key === $active ? 'true' : 'false'; ?>"
        tabindex="<?= $item_key === $active ? '0' : '-1'; ?>" class="tabs-trigger<?= $trigger_width; ?>">
        <?php $render_trigger($item); ?>
      </button>
    <?php endforeach; ?>
  </div>
  <?php foreach ($items as $item_key => $item): ?>
    <div id="<?= e($id . '-panel-' . $item_key); ?>" role="tabpanel"
      aria-labelledby="<?= e($id . '-tab-' . $item_key); ?>" tabindex="0"
      <?= $item_key !== $active ? 'hidden' : ''; ?> class="tabs-panel">
      <?php if (is_callable($item['content'] ?? null)): ?>
        <?php $item['content'](); ?>
      <?php else: ?>
        <h4 class="tabs-title text-sm font-medium color-strong"><?= e($item['title']); ?></h4>
        <p class="tabs-description mt-2 text-sm leading-relaxed color-default"><?= e($item['description']); ?></p>
      <?php endif; ?>
    </div>
  <?php endforeach; ?>
</div>
<?php endif; ?>
