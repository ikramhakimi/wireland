<?php

/**
 * Layout: App
 * Purpose: Render the app pages under /dashboard/.
 * Structure: Document head, skip link, header (navigation, page heading with optional avatar and actions,
 *            optional tabs row), main content landmark and the demo nav.
 * Data: $page_title, $page_current and the rendered page $content from index.php.
 *       Optional page variables:
 *       - $page_heading (h1 text), $page_heading_id (h1 id for aria-labelledby), $page_heading_hook (JS hook on
 *         the h1), $page_avatar (thumbnail config beside the heading), $page_subtitle (visible text under it).
 *       - $page_description: meta description only.
 *       - $page_actions: button configs, small by default.
 *       - $page_tabs: tabs config in links mode; default tone, as the heading band is light (tone-200).
 *       - $page_tabs_aside: tabs config at the end of the tabs row, e.g. a filter that scopes the
 *         views (wraps below them on narrow screens). It shows even when $page_tabs is empty.
 *       Dashboard configs fill what the page leaves unset, in this order:
 *       - $page_header (dashboard/header): title, title_id, title_hook, avatar, description → subtitle, actions.
 *       - $page_topbar (dashboard topbar): title, title_id, actions, search → the nav finder.
 *       The layout renders the page h1, so pages do not render their own (unless $page_app_header is false).
 *       Layout flags: $page_flush; $page_panel (default true): content on a white panel, false for pages designed
 *       for the tone-100 page; $page_app_header (default true): false drops the heading band, and the page then
 *       renders its own h1. Every page uses the same centred width (max-w-6xl).
 *       Navigation comes from includes/app-nav.php. Scripts come from includes/dashboard-scripts.php.
 */

// $page_nav_current marks a nav link when it differs from $page_current.
$app_nav           = (require __DIR__ . '/includes/app-nav.php')
  + ['page_current' => $page_nav_current ?? $page_current ?? ''];
// The topbar default (Clients title, clients finder, Register Client) is not carried over: the navigation
// finder and the Create menu cover it.
$header            = $page_header ?? [];
$topbar            = $page_topbar ?? [];
$page_heading      = $page_heading ?? ($header['title'] ?? ($topbar['title'] ?? ($page_title ?? '')));
$page_heading_id   = $page_heading_id ?? ($header['title_id'] ?? ($topbar['title_id'] ?? ''));
$page_heading_hook = $page_heading_hook ?? ($header['title_hook'] ?? '');
$page_avatar       = $page_avatar ?? ($header['avatar'] ?? []);
$page_subtitle     = $page_subtitle ?? ($header['description'] ?? '');
$page_description  = $page_description ?? '';
$page_actions      = $page_actions ?? ($header['actions'] ?? ($topbar['actions'] ?? []));
$page_tabs         = $page_tabs ?? [];
$page_tabs_aside   = $page_tabs_aside ?? [];
// A page finder (e.g. a list filtered by q) replaces the navigation finder's target, label and value.
if (!empty($topbar['search']) && $app_nav['search'] !== []) {
  $app_nav['search'] = [
    'action' => $topbar['search']['action'] ?? $app_nav['search']['action'],
    'field'  => ['tone' => 'inverse', 'id' => $app_nav['search']['field']['id']]
      + ($topbar['search']['field'] ?? [])
      + $app_nav['search']['field'],
  ];
}
// The Create menu in the navigation is a dropdown on every page.
$layout_scripts = ['overlays'];
// Every page shares one centred width (max-w-6xl) for the header and <main>, with a gutter below xl.
// Layout flags set by pages:
// - $page_flush drops the content padding; the page pads its own inner elements.
// - $page_panel (default true) puts the content on a white panel, as in the dashboard. Pages designed for the
//   tone-100 page (e.g. the Assessments queue) set it to false.
// - $page_app_header (default true) renders the heading band (h1, actions, tabs). Pages that head their own
//   content (e.g. Order Details) set it to false and render the h1 themselves.
// overflow-clip keeps edge-to-edge content inside the rounded corners without breaking sticky elements.
$page_panel         = $page_panel ?? true;
$page_app_header    = $page_app_header ?? true;
$page_padding_class = empty($page_flush) ? 'px-4 py-5 md:p-5' : '';
$main_padding_class = $page_panel
  ? 'px-4 xl:px-0 py-5'
  : (empty($page_flush) ? 'px-4 xl:px-0 pt-5 pb-50' : '');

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
<body class="app-body min-h-dvh font-sans tracking-tight bg-tone-200 text-base color-default">
  <a href="#app-content" class="app-skip sr-only
    focus:fixed focus:top-4 focus:left-4 focus:z-50 focus:w-auto focus:h-auto focus:p-3 focus:bg-white focus:color-strong focus:not-sr-only">Skip to content</a>
  <header class="app-top bg-tone-900">
    <div class="max-w-6xl mx-auto px-4 xl:px-0">
      <?php component('app/navigation', $app_nav); ?>
    </div>
  </header>
  <?php if ($page_app_header): ?>
  <header class="app-header bg-tone-200">
    <div class="max-w-6xl mx-auto px-4 xl:px-0">
      <div class="app-headline flex flex-wrap items-end justify-between gap-4 pt-10 pb-5">
        <div class="app-headline-text min-w-0">
          <div class="app-heading flex items-center gap-4 min-w-0">
            <?php if ($page_avatar !== []): ?>
              <?php component('thumbnail', ['class' => trim('app-avatar shrink-0 ' . ($page_avatar['class'] ?? ''))]
                + $page_avatar); ?>
            <?php endif; ?>
            <div class="app-heading-text min-w-0">
              <h1 <?php if ($page_heading_id !== ''): ?>id="<?= e($page_heading_id); ?>"<?php endif; ?>
                class="app-title text-2xl font-semibold color-strong leading-9 wrap-anywhere
                  <?= e($page_heading_hook); ?>"><?= e($page_heading); ?></h1>
              <?php if ($page_subtitle !== ''): ?>
                <p class="app-subtitle leading-5 color-muted mt-0.5"><?= e($page_subtitle); ?></p>
              <?php endif; ?>
            </div>
          </div>
        </div>
        <?php if ($page_actions !== []): ?>
          <div class="app-headline-actions flex items-center gap-2">
            <?php foreach ($page_actions as $action): ?>
              <?php component('button', $action + ['size' => 'small']); ?>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
      <?php if ($page_tabs !== [] || $page_tabs_aside !== []): ?>
        <div class="app-tabs flex flex-wrap items-center gap-x-6 gap-y-3 mb-5 border-b border-tone-300">
          <?php if ($page_tabs !== []): ?>
            <?php component('tabs', $page_tabs); ?>
          <?php endif; ?>
          <?php if ($page_tabs_aside !== []): ?>
            <div class="app-tabs-aside min-w-0 md:ml-auto">
              <?php component('tabs', $page_tabs_aside); ?>
            </div>
          <?php endif; ?>
        </div>
      <?php endif; ?>
    </div>
  </header>
  <?php endif; ?>
  <main id="app-content" tabindex="-1"
    class="app-main w-full max-w-6xl mx-auto <?= $main_padding_class; ?>">
    <?php if ($page_panel): ?>
      <div class="app-panel min-w-0 bg-white border border-tone-300 rounded-lg overflow-clip -mx-3 md:mx-0
        <?= $page_padding_class; ?>">
        <?= $content ?? ''; ?>
      </div>
    <?php else: ?>
      <?= $content ?? ''; ?>
    <?php endif; ?>
  </main>
  <?php component('components/demo-nav', ['uri' => $uri ?? '']); ?>
  <script src="<?= asset_url('assets/js/demo-nav.js'); ?>?v=<?= filemtime(__DIR__ . '/assets/js/demo-nav.js'); ?>" defer></script>
</body>
</html>
