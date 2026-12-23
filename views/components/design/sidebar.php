<?php

/**
 * Component: Design sidebar
 * Purpose: Links to documented /design sections and lists the items that are not documented yet.
 * Structure: Reference title, section count, grouped section links (the visible section is marked by
 *            assets/js/design.js with aria-current="true"), then one "Not documented yet" list.
 * Data: Navigation groups from includes/design-sections.php; null targets indicate undocumented items.
 *       Rendered twice by layout-design.php (desktop aside and mobile drawer), so it sets no element ids.
 */
$navigation_groups = require __DIR__ . '/../../../includes/design-sections.php';

$documented_groups = [];
$pending_items     = [];
foreach ($navigation_groups as $group_label => $group_items) {
  foreach ($group_items as $item) {
    if ($item['target'] === null) {
      $pending_items[] = $item['label'];
      continue;
    }
    $documented_groups[$group_label][] = $item;
  }
}
$documented_count = array_sum(array_map('count', $documented_groups));

?>
<div class="sidebar-content flex flex-col gap-8 px-3 py-5">
  <header class="sidebar-header px-2">
    <a href="<?= asset_url('design'); ?>" class="sidebar-brand inline-flex items-center min-h-11 text-lg font-medium color-strong
      focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-focus">Design Reference</a>
    <p class="sidebar-description text-sm color-muted"><?= e((string) $documented_count); ?> documented sections</p>
  </header>
  <nav aria-label="Design sections" class="sidebar-navigation flex flex-col gap-5 js-component-design-nav">
    <?php foreach ($documented_groups as $group_label => $group_items): ?>
      <div class="sidebar-group">
        <p aria-hidden="true" class="sidebar-group-title px-2 text-sm color-muted"><?= e($group_label); ?></p>
        <ul aria-label="<?= e($group_label); ?>" class="sidebar-items grid mt-2">
          <?php foreach ($group_items as $item): ?>
            <li class="sidebar-item">
              <a href="#<?= e($item['target']); ?>"
                class="sidebar-link flex items-center px-2 leading-6 rounded-control color-default
                  hover:bg-tone-200 hover:color-strong
                  focus-visible:outline-2 focus-visible:outline-focus
                  aria-[current=true]:bg-tone-200 aria-[current=true]:font-medium aria-[current=true]:color-strong">
                <?= e($item['label']); ?>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endforeach; ?>
    <?php if ($pending_items !== []): ?>
      <div class="sidebar-group sidebar-group-pending">
        <p aria-hidden="true" class="sidebar-group-title px-2 text-sm color-muted">Not documented yet</p>
        <ul aria-label="Not documented yet" class="sidebar-items grid mt-2">
          <?php foreach ($pending_items as $pending_label): ?>
            <li class="sidebar-item sidebar-unavailable px-2 leading-6 color-muted"><?= e($pending_label); ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>
  </nav>
</div>
