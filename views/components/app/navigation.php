<?php

/**
 * Component: App navigation
 * Purpose: Provide horizontal navigation for an app layout.
 * Structure: Brand, primary links, then actions at the end: optional Create menu and optional finder.
 * Data: nav_label, brand (href, label, mark), links (href, label, current: list of page_current values),
 *       create (dropdown config, small button by default; empty to hide the menu),
 *       search (action, field: forms/input-group config; empty to hide the finder) and page_current.
 *       Load assets/js/overlays.js for the Create menu.
 */
$create = $create ?? [];
$search = $search ?? [];

?>
<nav aria-label="<?= e($nav_label); ?>" class="app-nav flex flex-wrap items-center gap-x-3 gap-y-1 px-4 py-2 md:px-0  ">
  <a href="<?= e($brand['href']); ?>" aria-label="<?= e($brand['label']); ?>"
    class="app-nav-brand hidden! inline-flex shrink-0 items-center min-h-10 text-lg color-strong
      focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
    <span class="app-nav-mark flex-center w-10 aspect-square font-semibold rounded-md bg-tone-900 text-white">
      <?= e($brand['mark']); ?>
    </span>
  </a>
  <ul class="nav order-last flex items-center w-full min-w-0 overflow-x-auto
    sm:order-none sm:w-auto">
    <?php foreach ($links as $link): ?>
      <li class="nav-item shrink-0 pl-3 ml-3 border-l border-tone-800 first:ml-0 first:pl-0 first:border-0">
        <a href="<?= e($link['href']); ?>" <?= in_array($page_current, $link['current'], true) ? 'aria-current="page"' : ''; ?>
          class="nav-link flex items-center leading-4 text-base whitespace-nowrap rounded-md color-invert-muted
             hover:text-white focus-visible:outline-2 focus-visible:outline-white
            aria-[current=page]:text-white aria-[current=page]:font-medium">
          <?= e($link['label']); ?>
        </a>
      </li>
    <?php endforeach; ?>
  </ul>
  <?php if ($create !== [] || $search !== []): ?>
    <div class="app-nav-actions flex flex-1 items-center justify-end gap-2 min-w-0 ml-auto sm:flex-none">
      <?php if ($create !== []): ?>
        <?php component('dropdown', $create + ['size' => 'small']); ?>
      <?php endif; ?>
      <?php if ($search !== []): ?>
        <form method="get" action="<?= e($search['action'] ?? ''); ?>" role="search"
          class="app-nav-search flex-1 min-w-0 sm:flex-none sm:w-60">
          <?php component('forms/input-group', [
            'variant'      => 'finder',
            'size'         => 'small',
            'label_hidden' => true,
          ] + ($search['field'] ?? [])); ?>
        </form>
      <?php endif; ?>
    </div>
  <?php endif; ?>
</nav>
