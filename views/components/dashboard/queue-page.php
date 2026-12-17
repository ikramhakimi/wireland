<?php

/**
 * Component: Dashboard queue page
 * Purpose: Share the responsive navigation and content shell across dashboard queues.
 * Structure: Desktop sidebar and mobile disclosure, then alert, heading, and queue results.
 * Data: id, title, count_label, sidebar_label, nav_label, nav_groups, search_url, search_params, query,
 *       notice, meta, empty, render_results, inline_heading, content_container,
 *       title_level (1 by default; 2 when the layout renders the page h1, e.g. the app layout).
 *       nav_groups are keyed by ID suffix, with a label, optional meta and links. Links have a label, href,
 *       and optional current, icon, count and progress values. An empty state takes precedence over render_results.
 */

$title_id     = $id . '-title';
$title_level  = ($title_level ?? 1) === 2 ? 2 : 1;
$title_class  = 'queue-title text-2xl font-semibold color-strong';
$search_field = [
  'variant'      => 'finder',
  'size'         => 'small',
  'name'         => 'q',
  'label'        => 'Search name or ID',
  'label_hidden' => true,
  'placeholder'  => 'Search name or ID',
  'value'        => $query,
];
$reset_button = [
  'label' => 'Reset Demo',
  'href'  => $search_url . '?reset=1',
  'color' => 'default',
  'size'  => 'small',
];

$link_class = 'queue-link flex items-center gap-2 min-h-7 px-3 text-base rounded-md color-default
  hover:bg-tone-100 hover:color-strong
  focus-visible:outline-2 focus-visible:outline-blue-800
  aria-[current=page]:bg-tone-100 aria-[current=page]:font-medium aria-[current=page]:color-strong';
$owner_link_class = 'queue-owner-link grid gap-1.5 px-3 py-2 text-base rounded-md color-default
  hover:bg-tone-100 hover:color-strong
  focus-visible:outline-2 focus-visible:outline-blue-800
  aria-[current=page]:bg-tone-100 aria-[current=page]:font-medium aria-[current=page]:color-strong';

$render_navigation = static function (string $prefix) use (
  $search_url,
  $search_params,
  $search_field,
  $nav_label,
  $nav_groups,
  $reset_button,
  $link_class,
  $owner_link_class
): void {
  ?>
  <form method="get" action="<?= e($search_url); ?>" class="queue-search mb-6" role="search">
    <?php foreach ($search_params as $name => $value): ?>
      <input type="hidden" name="<?= e($name); ?>" value="<?= e($value); ?>">
    <?php endforeach; ?>
    <?php component('forms/input-group', ['id' => $prefix . '-search'] + $search_field); ?>
  </form>

  <nav class="queue-nav grid gap-6" aria-label="<?= e($nav_label); ?>">
    <?php foreach ($nav_groups as $key => $group): ?>
      <?php $group_id = $prefix . '-' . $key; ?>
      <div class="queue-nav-group">
        <h2 id="<?= e($group_id); ?>" class="queue-nav-title flex justify-between gap-2 px-3 text-xs uppercase color-muted">
          <?= e($group['label']); ?>
          <?php if (isset($group['meta'])): ?>
            <span class="queue-nav-meta normal-case tabular-nums"><?= e($group['meta']); ?></span>
          <?php endif; ?>
        </h2>
        <ul class="queue-links grid gap-0.5 mt-2" role="list" aria-labelledby="<?= e($group_id); ?>">
          <?php foreach ($group['links'] as $link): ?>
            <li class="queue-item">
              <a href="<?= e($link['href']); ?>"
                class="<?= e(isset($link['progress']) ? $owner_link_class : $link_class); ?>"
                <?= !empty($link['current']) ? 'aria-current="page"' : ''; ?>>
                <?php if (isset($link['progress'])): ?>
                  <span class="queue-owner-row flex justify-between gap-2">
                    <span class="queue-owner-name min-w-0 truncate"><?= e($link['label']); ?></span>
                    <span class="queue-count tabular-nums color-muted"><?= $link['count']; ?></span>
                  </span>
                  <span class="queue-owner-bar relative block h-1 rounded-full overflow-hidden bg-tone-200"
                    aria-hidden="true">
                    <span class="queue-owner-fill absolute inset-y-0 left-0 rounded-full bg-tone-900"
                  style="width: <?= (int) $link['progress']; ?>%"></span>
                  </span>
                <?php else: ?>
                  <?php if (isset($link['icon'])): ?>
                    <?php svg($link['icon'], 'queue-icon size-4 shrink-0 opacity-50'); ?>
                  <?php endif; ?>
                  <span class="queue-name min-w-0 flex-1 truncate"><?= e($link['label']); ?></span>
                  <?php if (isset($link['count'])): ?>
                    <span class="queue-count tabular-nums color-muted"><?= $link['count']; ?></span>
                  <?php endif; ?>
                <?php endif; ?>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endforeach; ?>
  </nav>

  <div class="queue-reset mt-6 px-3">
    <?php component('button', $reset_button); ?>
  </div>
  <?php
};

?>
<section class="section-queue" aria-labelledby="<?= e($title_id); ?>">
  <div class="queue px-4 py-6 md:p-6 lg:flex lg:gap-8 lg:min-h-dvh lg:py-0">
    <aside class="queue-sidebar hidden lg:block lg:w-80 lg:shrink-0 lg:py-6 lg:pr-6 lg:border-r lg:border-tone-200"
      aria-label="<?= e($sidebar_label); ?>">
      <div class="queue-sidebar-inner lg:sticky lg:top-6">
        <?php $render_navigation($id . '-nav'); ?>
      </div>
    </aside>

    <details class="queue-disclosure group mb-6 rounded-lg border border-tone-200 bg-white lg:hidden">
      <summary class="queue-summary flex items-center justify-between gap-2 min-h-11 px-4
        text-base font-medium color-strong cursor-pointer list-none
        focus-visible:outline-2 focus-visible:outline-blue-800 [&::-webkit-details-marker]:hidden">
        Browse Queue
        <?php svg('arrow-down-s-line', 'queue-indicator size-4 shrink-0 group-open:rotate-180'); ?>
      </summary>
      <div class="queue-disclosure-panel px-1 pb-4">
        <?php $render_navigation($id . '-menu'); ?>
      </div>
    </details>

    <div class="queue-content <?= !empty($content_container) ? '@container ' : ''; ?>min-w-0 flex-1 lg:py-6">
      <?php if (isset($notice)): ?>
        <?php component('alert', [
          'role'  => $notice['tone'] === 'negative' ? 'alert' : 'status',
          'class' => 'queue-notice mb-6',
        ] + $notice); ?>
      <?php endif; ?>

      <header class="queue-page-header <?= !empty($inline_heading) ? 'flex min-w-0 items-baseline gap-4 mb-6' : 'mb-4'; ?>">
        <?php if ($title_level === 2): ?>
          <h2 id="<?= e($title_id); ?>" class="<?= $title_class; ?>">
            <?= e($title); ?>
          </h2>
        <?php else: ?>
          <h1 id="<?= e($title_id); ?>" class="<?= $title_class; ?>">
            <?= e($title); ?>
          </h1>
        <?php endif; ?>
        <p class="queue-page-meta mt-1 text-base color-muted">
          <?= e($count_label); ?>
          <?php foreach ($meta as $entry): ?>
            ·
            <?php if (isset($entry['href'])): ?>
              <a href="<?= e($entry['href']); ?>" class="queue-clear link font-medium"><?= e($entry['label']); ?></a>
            <?php else: ?>
              <?= e($entry['label']); ?>
            <?php endif; ?>
          <?php endforeach; ?>
        </p>
      </header>

      <?php if (isset($empty)): ?>
        <div class="queue-empty p-4 text-base rounded-lg bg-white color-muted">
          <p class="queue-empty-text"><?= e($empty['label']); ?></p>
          <?php if (isset($empty['action'])): ?>
            <a href="<?= e($empty['action']['href']); ?>"
              class="queue-empty-link inline-block mt-2 font-medium color-strong underline">
              <?= e($empty['action']['label']); ?>
            </a>
          <?php endif; ?>
        </div>
      <?php else: ?>
        <?php $render_results(); ?>
      <?php endif; ?>
    </div>
  </div>
</section>
