<?php

/**
 * Component: Dashboard Topbar
 * Purpose: Page bar at the top of the dashboard panel: where you are, a finder, and the page's main actions.
 * Structure: Lead (optional back button, page icon, then title or breadcrumbs), optional centred search form,
 *            optional button actions.
 *            With search the bar is three equal columns so the finder stays centred; without it the lead and
 *            actions sit at either end.
 * Data: title, title_id (lets a page section use the title as its aria-labelledby target),
 *       icon (svg name; the layout passes the current sidebar link's icon, none when empty),
 *       back (button config: label, href; renders an icon-only back button before the page icon),
 *       breadcrumbs (breadcrumbs items; replace the title, the last item is the current page; combine with back),
 *       search (action, field: forms/input-group config; empty to hide the finder),
 *       actions (button configs, small by default), width_class (matches the page content width).
 *       Variants: default (title, finder, actions), no finder (search => []), back, breadcrumb, back + breadcrumb.
 */
$title       = $title ?? '';
$title_id    = $title_id ?? '';
$icon        = $icon ?? '';
$back        = $back ?? [];
$breadcrumbs = $breadcrumbs ?? [];
$search      = $search ?? [];
$actions     = $actions ?? [];
$width_class = $width_class ?? '';
$bar_class   = $search !== []
  ? 'grid grid-cols-3 items-center gap-1'
  : 'flex items-center justify-between gap-4';

?>
<div class="dashboard-topbar <?= $bar_class; ?> <?= e($width_class); ?>">
  <div class="dashboard-topbar-lead flex items-center justify-start gap-2 min-w-0">
    <?php if ($back !== []): ?>
      <?php component('button', [
        'variant'       => 'icon-only',
        'icon'          => 'arrow-left-line',
        'icon_position' => 'start',
        'size'          => 'small',
        'color'         => 'ghost',
        'class'         => 'dashboard-topbar-back -ml-2',
      ] + $back); ?>
    <?php endif; ?>
    <?php if ($icon !== ''): ?>
      <?php svg($icon, 'dashboard-topbar-icon opacity-50 size-4 shrink-0'); ?>
    <?php endif; ?>
    <?php if ($breadcrumbs !== []): ?>
      <?php component('breadcrumbs', ['items' => $breadcrumbs, 'size' => 'medium']); ?>
    <?php else: ?>
      <div <?php if ($title_id !== ''): ?>id="<?= e($title_id); ?>"<?php endif; ?>
        class="dashboard-topbar-title font-semibold color-strong leading-4 truncate"><?= e($title); ?></div>
    <?php endif; ?>
  </div>
  <?php if ($search !== []): ?>
    <form method="get" action="<?= e($search['action'] ?? ''); ?>" role="search"
      class="dashboard-menu-search flex-center">
      <div class="w-full max-w-sm">
        <?php component('components/forms/input-group', [
          'variant'      => 'finder',
          'size'         => 'small',
          'label_hidden' => true,
        ] + ($search['field'] ?? [])); ?>
      </div>
    </form>
  <?php endif; ?>
  <div class="dashboard-menu-actions flex items-center justify-end gap-2">
    <?php foreach ($actions as $action): ?>
      <?php component('components/button', $action + ['size' => 'small']); ?>
    <?php endforeach; ?>
  </div>
</div>
