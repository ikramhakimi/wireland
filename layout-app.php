<?php

/**
 * Layout: App
 * Purpose: Render the app pages: /dashboard/ and /doctor/.
 * Structure: Document head, skip link, header (navigation, trail, page heading with optional avatar and actions,
 *            optional tabs), main content landmark and the demo nav.
 * Data: $page_title, $page_current and the rendered page $content from index.php.
 *       Optional page variables:
 *       - $page_heading (h1 text), $page_heading_id (h1 id for aria-labelledby), $page_heading_hook (JS hook on
 *         the h1), $page_avatar (thumbnail config beside the heading), $page_subtitle (visible text under it).
 *       - $page_description: meta description only.
 *       - $page_actions: button configs, small by default.
 *       - $page_back (label, href) and $page_breadcrumbs (breadcrumbs items): a trail above the heading.
 *       - $page_tabs: tabs config; links mode with tone inverse suits the dark header.
 *       Dashboard configs fill what the page leaves unset, in this order:
 *       - $page_header (dashboard/header): title, title_id, title_hook, avatar, description → subtitle, actions.
 *       - $page_topbar (dashboard topbar): title, title_id, actions, back, breadcrumbs, search → the nav finder.
 *       The layout renders the page h1, so pages do not render their own.
 *       Layout flags: $page_full_width, $page_flush, $page_fit_viewport.
 *       $page_panel (default true): content on a white panel; false for pages designed for the tone-100 page.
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
$page_back         = $page_back ?? ($topbar['back'] ?? []);
$page_breadcrumbs  = $page_breadcrumbs ?? ($topbar['breadcrumbs'] ?? []);
$page_tabs         = $page_tabs ?? [];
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
$layout_scripts   = ['overlays'];
// Layout flags set by pages:
// - $page_full_width drops the centred width (header and content keep a gutter).
// - $page_flush drops the content padding; the page pads its own inner elements.
// - $page_fit_viewport locks the page to the viewport from lg, so an inner region scrolls instead of the window.
// $page_panel (default true) puts the content on a white panel, as in the dashboard. Pages designed for the
// tone-100 page (e.g. the Workflow List at /doctor/) set it to false.
// overflow-clip keeps edge-to-edge content inside the rounded corners without breaking sticky elements.
$page_panel         = $page_panel ?? true;
$page_width_class   = empty($page_full_width) ? 'max-w-6xl' : '';
$page_gutter_class  = empty($page_full_width) ? 'px-4 xl:px-0' : 'px-4';
$page_padding_class = empty($page_flush) ? 'px-4 py-6 md:p-6' : '';
$main_padding_class = $page_panel
  ? $page_gutter_class . ' py-6'
  : (empty($page_flush) ? $page_gutter_class . ' pt-10 pb-50' : '');
$body_fit_class     = empty($page_fit_viewport) ? '' : 'lg:flex lg:flex-col lg:h-dvh';
$page_fit_class     = empty($page_fit_viewport) ? '' : 'lg:flex lg:flex-col lg:flex-1 lg:min-h-0';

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
  <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Outfit:wght@100..900&family=Stack+Sans+Text:wght@200..700&display=swap" rel="stylesheet">
  <style>
    .font-sans { font-family: 'Inter','Stack Sans Text';}
  </style>
  <link rel="stylesheet" href="<?= asset_url('assets/build/app.css'); ?>?v=<?= filemtime(__DIR__ . '/assets/build/app.css'); ?>">
  <?php include __DIR__ . '/includes/dashboard-scripts.php'; ?>
</head>
<?php // app-body applies the app type scale (13px base; assets/css/foundations.css). ?>
<body class="app-body min-h-dvh font-sans tracking-tight bg-tone-100 text-base color-default
  <?= $body_fit_class; ?>">
  <a href="#app-content" class="app-skip sr-only
    focus:fixed focus:top-4 focus:left-4 focus:z-50 focus:w-auto focus:h-auto focus:p-3 focus:bg-white focus:color-strong focus:not-sr-only">Skip to content</a>
  <header class="app-top pt-2 bg-tone-900">
    <div class="<?= $page_width_class; ?> mx-auto <?= $page_gutter_class; ?>">
      <?php component('app/navigation', $app_nav); ?>
      <div class="app-headline flex flex-wrap items-end justify-between gap-4 pb-5 pt-10">
        <div class="app-headline-text min-w-0">
          <?php if ($page_back !== [] || $page_breadcrumbs !== []): ?>
            <div class="app-trail flex flex-wrap items-center gap-x-4 gap-y-1 mb-2">
              <?php if ($page_back !== []): ?>
                <a href="<?= e($page_back['href']); ?>"
                  class="app-back inline-flex items-center gap-1 text-xs rounded-sm color-invert-muted
                    hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                  <?php svg('arrow-left-line', 'app-back-icon size-4 shrink-0'); ?>
                  <?= e($page_back['label']); ?>
                </a>
              <?php endif; ?>
              <?php component('breadcrumbs', ['items' => $page_breadcrumbs, 'tone' => 'inverse']); ?>
            </div>
          <?php endif; ?>
          <div class="app-heading flex items-center gap-4 min-w-0">
            <?php if ($page_avatar !== []): ?>
              <?php component('thumbnail', ['class' => trim('app-avatar shrink-0 ' . ($page_avatar['class'] ?? ''))]
                + $page_avatar); ?>
            <?php endif; ?>
            <div class="app-heading-text min-w-0">
              <h1 <?php if ($page_heading_id !== ''): ?>id="<?= e($page_heading_id); ?>"<?php endif; ?>
                class="app-title text-3xl font-medium color-invert-strong leading-10 wrap-anywhere
                  <?= e($page_heading_hook); ?>"><?= e($page_heading); ?></h1>
              <?php if ($page_subtitle !== ''): ?>
                <p class="app-subtitle leading-5 color-invert-muted mt-0.5"><?= e($page_subtitle); ?></p>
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
      <?php if ($page_tabs !== []): ?>
        <div class="app-tabs">
          <?php component('tabs', $page_tabs); ?>
        </div>
      <?php endif; ?>
    </div>
  </header>
  <main id="app-content" tabindex="-1"
    class="app-main w-full mx-auto <?= $page_width_class; ?> <?= $main_padding_class; ?> <?= $page_fit_class; ?>">
    <?php if ($page_panel): ?>
      <div class="app-panel min-w-0 bg-white border border-tone-200 rounded-md overflow-clip
        <?= $page_padding_class; ?> <?= $page_fit_class; ?>">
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
