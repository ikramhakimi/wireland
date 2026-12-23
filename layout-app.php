<?php

/**
 * Layout: App
 * Purpose: Render the app pages under /dashboard/.
 * Structure: Document head, then the app shell (.app-core), one viewport tall: the sidebar navigation on the left
 *            and the main frame (.app-main) on the right. The frame stacks the toolbar (optional breadcrumbs and
 *            the page h1; finder; page actions and Create menu), the optional subtoolbar (tabs row) and the main
 *            content landmark, which scrolls on its own. Demo nav after the shell.
 * Data: $page_title, $page_current and the rendered page $content from index.php.
 *       Optional page variables:
 *       - $page_breadcrumbs: breadcrumbs items at the start of the toolbar; none by default.
 *       - $page_heading (h1 text), $page_heading_id (h1 id for aria-labelledby), $page_heading_hook (JS hook on
 *         the h1).
 *       - $page_description: meta description only.
 *       - $page_actions: button configs, small by default, in the toolbar before the Create menu.
 *       - $page_tabs: tabs config in links mode, in the subtoolbar.
 *       - $page_tabs_aside: tabs config at the end of the subtoolbar, e.g. a filter that scopes the
 *         views. It shows even when $page_tabs is empty.
 *       - $page_filters: a GET filter form at the end of the subtoolbar, so it stays put while the content
 *         scrolls: action, label (form name), hidden (name => value, empty values skipped) and fields
 *         (forms/field configs, small selects). Selects submit on change (assets/js/ui-overview-table.js).
 *       Dashboard configs fill what the page leaves unset, in this order:
 *       - $page_header (dashboard/header): title, title_id, title_hook, actions.
 *       - $page_topbar (dashboard topbar): title, title_id, actions.
 *       - $page_finder: the toolbar finder (views/components/app/finder.php). scope (finder type key from
 *         includes/finder.php) makes the finder filter that type's list page; value keeps the current search.
 *         Without a scope the finder searches every type on the Search page. With a scope and a search, a row
 *         under the toolbars links to the other types that also match (app/finder-elsewhere).
 *       The layout renders the page h1 in the toolbar, so pages do not render their own (unless $page_app_title
 *       is false).
 *       Layout flags: $page_flush (no content padding); $page_panel (default true): white content area, false
 *       for pages designed for a toned background (tone-50); $page_app_title (default true): false drops the
 *       toolbar h1, and the page then renders its own; $page_full_width: content spans the frame (tables);
 *       $page_fit: the page fills the content area and scrolls its own regions (no padding, no centred width).
 *       Other pages share one centred width (max-w-6xl).
 *       Navigation comes from includes/app-nav.php. Scripts come from includes/dashboard-scripts.php.
 */

require_once __DIR__ . '/includes/finder.php';

// $page_nav_current marks a nav link when it differs from $page_current.
$app_nav           = (require __DIR__ . '/includes/app-nav.php')
  + ['page_current' => $page_nav_current ?? $page_current ?? ''];
// The topbar default (Clients title, clients finder, Register Client) is not carried over: the toolbar
// finder (every type) and the Create menu cover it.
$header            = $page_header ?? [];
$topbar            = $page_topbar ?? [];
$page_breadcrumbs  = $page_breadcrumbs ?? [];
$page_heading      = $page_heading ?? ($header['title'] ?? ($topbar['title'] ?? ($page_title ?? '')));
$page_heading_id   = $page_heading_id ?? ($header['title_id'] ?? ($topbar['title_id'] ?? ''));
$page_heading_hook = $page_heading_hook ?? ($header['title_hook'] ?? '');
$page_description  = $page_description ?? '';
$page_actions      = $page_actions ?? ($header['actions'] ?? ($topbar['actions'] ?? []));
$page_tabs         = $page_tabs ?? [];
$page_tabs_aside   = $page_tabs_aside ?? [];
$page_filters      = $page_filters ?? [];
// Toolbar finder: every type by default; a page scope (a list filtered by q) targets that list instead, while the
// suggestions still cover every type.
$finder_types = finder_types();
$page_finder  = $page_finder ?? [];
$finder_scope = isset($finder_types[$page_finder['scope'] ?? '']) ? $page_finder['scope'] : '';
$finder_value = (string) ($page_finder['value'] ?? '');
$finder       = $app_nav['search'] + ['value' => $finder_value, 'scope' => $finder_scope, 'class' => 'mx-10'];
if ($finder_scope !== '') {
  $finder = array_merge($finder, [
    'action'      => finder_list_url($finder_scope),
    'label'       => 'Search ' . $finder_types[$finder_scope]['label'],
    'placeholder' => $finder_types[$finder_scope]['placeholder'],
  ]);
}
// Other types that also match a scoped search, as links to the Search page on that type.
$finder_elsewhere = [];
if ($finder_scope !== '' && $finder_value !== '') {
  foreach (finder_counts($finder_value, $finder_scope) as $type_key => $count) {
    $finder_elsewhere[] = [
      'label' => finder_count_label($type_key, $count),
      'href'  => finder_search_url($finder_value, $type_key),
    ];
  }
}
// The Create menu is a dropdown on every page; scroll-tabs links in-page tabs to a scrolling region; app-finder
// gives the toolbar finder its live suggestions.
$layout_scripts = ['overlays', 'scroll-tabs', 'app-finder'];
// Layout flags set by pages:
// - $page_flush drops the content padding; the page pads its own inner elements.
// - $page_panel (default true) gives a white content area. Pages designed for a toned background (e.g. the
//   Assessments queue) set it to false.
// - $page_app_title (default true) renders the page h1 in the toolbar. Pages that head their own content
//   (e.g. Order Details) set it to false and render the h1 themselves.
// - $page_full_width drops the centred width so tables span the frame (list pages).
// - $page_fit hands the whole content area to the page, which scrolls its own regions (e.g. Client Details).
$page_panel         = $page_panel ?? true;
$page_app_title     = $page_app_title ?? true;
$page_fit           = !empty($page_fit);
$page_width_class   = !empty($page_full_width) ? '' : 'max-w-6xl mx-auto';
$page_padding_class = !empty($page_flush) ? '' : ($page_panel ? 'px-6 py-5' : 'px-6 pt-5 pb-50');
$content_class      = $page_fit
  ? 'flex overflow-hidden bg-surface'
  : 'overflow-auto ' . ($page_panel ? 'bg-surface' : 'bg-surface-subtle');

?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($page_title ?? 'Dashboard'); ?></title>
  <?php if ($page_description !== ''): ?>
    <meta name="description" content="<?= e($page_description); ?>">
  <?php endif; ?>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Outfit:wght@100..900&family=Stack+Sans+Text:wght@200..700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    .font-sans { font-family: 'Rubik';}
  </style>
  <link rel="stylesheet" href="<?= asset_url('assets/build/app.css'); ?>?v=<?= filemtime(__DIR__ . '/assets/build/app.css'); ?>">
  <?php include __DIR__ . '/includes/dashboard-scripts.php'; ?>
</head>
<?php // app-body applies the app type scale (13px base; assets/css/foundations.css). ?>
<body class="app-body h-dvh w-full overflow-hidden font-sans tracking-tight bg-surface-muted text-base color-default">
  <?php // Scrollbars hidden in the shell; regions still scroll by wheel, touch and keyboard. ?>
  <div class="app-core flex h-full w-full [&_*]:[scrollbar-width:none] [&_*::-webkit-scrollbar]:hidden">
    <nav aria-label="<?= e($app_nav['nav_label']); ?>" class="app-side w-55 shrink-0 flex flex-col gap-4 overflow-y-auto p-3">
      <a href="<?= e($app_nav['brand']['href']); ?>" aria-label="<?= e($app_nav['brand']['label']); ?>"
        class="app-side-brand flex items-center gap-2 px-2 py-1 rounded-control color-strong
          focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-focus">
        <span class="app-side-mark flex-center size-8 font-semibold
          rounded-control bg-surface-inverse-strong text-white">
          <?= e($app_nav['brand']['mark']); ?>
        </span>
      </a>
      <?php foreach ($app_nav['sections'] as $side_section): ?>
        <?php // Groups are split by dividers; a group title stays as the list's accessible name. ?>
        <div class="app-side-group border-t border-line pt-4 first-of-type:border-t-0 first-of-type:pt-0">
          <ul <?php if ($side_section['title'] !== ''): ?>aria-label="<?= e($side_section['title']); ?>"<?php endif; ?>
            class="app-side-list grid">
            <?php foreach ($side_section['links'] as $side_link): ?>
              <li>
                <a href="<?= e($side_link['href']); ?>"
                  <?= in_array($app_nav['page_current'], $side_link['current'], true) ? 'aria-current="page"' : ''; ?>
                  class="app-side-link flex items-center gap-2 h-7 px-2 rounded-control color-default
                    hover:bg-tone-200 focus-visible:outline-2 focus-visible:outline-focus
                    aria-[current=page]:bg-tone-200 aria-[current=page]:color-strong">
                  <?php if ($side_link['icon'] !== ''): ?>
                    <?php svg($side_link['icon'], 'size-4 shrink-0 opacity-50'); ?>
                  <?php endif; ?>
                  <?= e($side_link['label']); ?>
                </a>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endforeach; ?>
    </nav>
    <div class="app-main border border-line flex-1 flex flex-col min-w-0 rounded-panel overflow-hidden m-2 ml-0">
      <div class="app-toolbar bg-surface border-b border-line grid grid-cols-3 items-center gap-4 py-2 px-5">
        <div class="app-toolbar-start flex items-center gap-3 min-w-0
          [&_.breadcrumbs-link]:color-strong [&_.breadcrumbs-current]:font-normal">
          <?php if ($page_breadcrumbs !== []): ?>
            <?php component('breadcrumbs', ['size' => 'medium', 'items' => $page_breadcrumbs]); ?>
          <?php endif; ?>
          <?php if ($page_app_title): ?>
            <h1 <?php if ($page_heading_id !== ''): ?>id="<?= e($page_heading_id); ?>"<?php endif; ?>
              class="app-title min-w-0 truncate text-base leading-4 color-strong
                <?= e($page_heading_hook); ?>"><?= e($page_heading); ?></h1>
          <?php endif; ?>
        </div>
        <div class="app-toolbar-center min-w-0">
          <?php component('app/finder', $finder); ?>
        </div>
        <div class="app-toolbar-end flex items-center justify-end gap-2">
          <?php foreach ($page_actions as $action): ?>
            <?php component('button', $action + ['size' => 'small']); ?>
          <?php endforeach; ?>
          <?php component('dropdown', ['align' => 'end', 'size' => 'small'] + $app_nav['create']); ?>
        </div>
      </div>
      <?php if ($page_tabs !== [] || $page_tabs_aside !== [] || $page_filters !== []): ?>
        <div class="app-subtoolbar flex items-end gap-x-6 h-11 px-5 bg-surface border-b border-line
          [&_.tabs-list]:shadow-none [&_.tabs-trigger]:font-normal">
          <?php if ($page_tabs !== []): ?>
            <div class="app-tabs -mb-px min-w-0">
              <?php component('tabs', $page_tabs); ?>
            </div>
          <?php endif; ?>
          <?php if ($page_tabs_aside !== []): ?>
            <div class="app-tabs-aside -mb-px min-w-0 ml-auto">
              <?php component('tabs', $page_tabs_aside); ?>
            </div>
          <?php endif; ?>
          <?php if ($page_filters !== []): ?>
            <form method="get" action="<?= e($page_filters['action']); ?>" aria-label="<?= e($page_filters['label']); ?>"
              class="app-filters flex items-center gap-2 shrink-0 self-center ml-auto js-component-ui-overview-filters">
              <?php foreach ($page_filters['hidden'] ?? [] as $name => $value): ?>
                <?php if ($value !== ''): ?>
                  <input type="hidden" name="<?= e($name); ?>" value="<?= e($value); ?>">
                <?php endif; ?>
              <?php endforeach; ?>
              <?php foreach ($page_filters['fields'] ?? [] as $field): ?>
                <div class="app-filter shrink-0">
                  <?php component('forms/field', $field); ?>
                </div>
              <?php endforeach; ?>
            </form>
          <?php endif; ?>
        </div>
      <?php endif; ?>
      <?php component('app/finder-elsewhere', [
        'query'    => $finder_value,
        'items'    => $finder_elsewhere,
        'all_href' => finder_search_url($finder_value, 'all'),
      ]); ?>
      <main id="app-content" tabindex="-1" class="app-content relative flex-1 min-h-0 <?= $content_class; ?>">
        <?php if ($page_fit): ?>
          <?= $content ?? ''; ?>
        <?php else: ?>
          <div class="app-page <?= $page_width_class; ?> <?= $page_padding_class; ?>">
            <?= $content ?? ''; ?>
          </div>
        <?php endif; ?>
      </main>
    </div>
  </div>
  <?php component('components/demo-nav', ['uri' => $uri ?? '']); ?>
  <script src="<?= asset_url('assets/js/demo-nav.js'); ?>?v=<?= filemtime(__DIR__ . '/assets/js/demo-nav.js'); ?>" defer></script>
</body>
</html>
