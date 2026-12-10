<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($page_title ?? 'Dashboard'); ?></title>
  <?php if (!empty($page_description)): ?>
    <meta name="description" content="<?= e($page_description); ?>">
  <?php endif; ?>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Stack+Sans+Text:wght@200..700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= asset_url('assets/build/app.css'); ?>?v=<?= filemtime(__DIR__ . '/assets/build/app.css'); ?>">
  <style>
    .font-sans { font-family: 'Inter','Stack Sans Text';}
  </style>
  <script src="<?= asset_url('assets/js/toggle-collapse.js'); ?>?v=<?= filemtime(__DIR__ . '/assets/js/toggle-collapse.js'); ?>" defer></script>
  <script src="<?= asset_url('assets/js/file-upload.js'); ?>?v=<?= filemtime(__DIR__ . '/assets/js/file-upload.js'); ?>" defer></script>
  <script src="<?= asset_url('assets/js/image-field.js'); ?>?v=<?= filemtime(__DIR__ . '/assets/js/image-field.js'); ?>" defer></script>
  <?php if (($page_current ?? '') === 'assessment-workflow'): ?>
    <script src="<?= asset_url('assets/js/workflow-review.js'); ?>?v=<?= filemtime(__DIR__ . '/assets/js/workflow-review.js'); ?>" defer></script>
  <?php endif; ?>
  <?php if (($page_current ?? '') === 'products'): ?>
    <script id="product-catalogue-data" type="application/json"><?= json_encode([
      'products' => array_map(static function ($item) {
        $item['image'] = asset_url($item['image']);
        if (isset($item['images'])) {
          $item['images'] = array_map(static fn ($image) => asset_url($image), $item['images']);
        }
        return $item;
      }, $products),
      'categories' => $product_categories,
      'categories_url' => asset_url('dashboard/product-categories/'),
      'category_edit_url' => asset_url('dashboard/product-category-edit/'),
      'detail_url'  => asset_url('dashboard/product/'),
      'edit_url'    => asset_url('dashboard/product-edit/'),
      // Operational rules (requirement, status, follow-up timing) are saved to the PHP session here.
      'rules_url'   => asset_url('dashboard/product-edit/'),
      'rules_token' => $products_token ?? '',
    ], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?></script>
    <script src="<?= asset_url('assets/js/products.js'); ?>?v=<?= filemtime(__DIR__ . '/assets/js/products.js'); ?>" defer></script>
    <script src="<?= asset_url('assets/js/modal.js'); ?>?v=<?= filemtime(__DIR__ . '/assets/js/modal.js'); ?>" defer></script>
  <?php endif; ?>
  <?php if (in_array($page_current ?? '', ['assessments', 'patients', 'products', 'treatments', 'workflow-list', 'workflow-list-sidebar', 'workflow-brief'], true)): ?>
    <script src="<?= asset_url('assets/js/overlays.js'); ?>?v=<?= filemtime(__DIR__ . '/assets/js/overlays.js'); ?>" defer></script>
  <?php endif; ?>
  <?php if (!empty($order_delivery_confirmation)
    || in_array($page_current ?? '', ['assessments', 'workflow-list', 'workflow-list-sidebar', 'workflow-brief'], true)): ?>
    <script src="<?= asset_url('assets/js/modal.js'); ?>?v=<?= filemtime(__DIR__ . '/assets/js/modal.js'); ?>" defer></script>
  <?php endif; ?>
  <?php if (strpos($page_current ?? '', 'flow-') === 0): ?>
    <script src="<?= asset_url('assets/vendor/mermaid/mermaid.min.js'); ?>" defer></script>
    <script src="<?= asset_url('assets/js/flow-diagram.js'); ?>?v=<?= filemtime(__DIR__ . '/assets/js/flow-diagram.js'); ?>" defer></script>
  <?php endif; ?>
  <?php if (($page_current ?? '') === 'patients'): ?>
    <script src="<?= asset_url('assets/js/patients.js'); ?>?v=<?= filemtime(__DIR__ . '/assets/js/patients.js'); ?>" defer></script>
  <?php endif; ?>
  <?php if (!empty($refill_reviews) || in_array($page_current ?? '', ['patients', 'follow-ups'], true)): ?>
    <script src="<?= asset_url('assets/js/drawer.js'); ?>?v=<?= filemtime(__DIR__ . '/assets/js/drawer.js'); ?>" defer></script>
  <?php endif; ?>
  <?php if (in_array($page_current ?? '', ['ui-overview', 'datatable-base', 'datatable-thumbnail', 'patients'], true)): ?>
    <script src="<?= asset_url('assets/js/ui-overview-table.js'); ?>?v=<?= filemtime(__DIR__ . '/assets/js/ui-overview-table.js'); ?>" defer></script>
  <?php endif; ?>
  <?php if (in_array($page_current ?? '', ['assessments', 'treatments', 'ui-overview', 'workflow-list'], true)): ?>
    <script src="<?= asset_url('assets/js/tabs.js'); ?>?v=<?= filemtime(__DIR__ . '/assets/js/tabs.js'); ?>" defer></script>
  <?php endif; ?>
  <?php if (($page_current ?? '') === 'assessments'): ?>
    <script src="<?= asset_url('assets/js/assessment-ask.js'); ?>?v=<?= filemtime(__DIR__ . '/assets/js/assessment-ask.js'); ?>" defer></script>
    <script src="<?= asset_url('assets/js/assessment-preview.js'); ?>?v=<?= filemtime(__DIR__ . '/assets/js/assessment-preview.js'); ?>" defer></script>
  <?php endif; ?>
  <?php if (($page_current ?? '') === 'treatments'): ?>
    <script src="<?= asset_url('assets/js/repeater.js'); ?>?v=<?= filemtime(__DIR__ . '/assets/js/repeater.js'); ?>" defer></script>
  <?php endif; ?>
  <script src="<?= asset_url('assets/js/list-field.js'); ?>?v=<?= filemtime(__DIR__ . '/assets/js/list-field.js'); ?>" defer></script>
  <script src="<?= asset_url('assets/js/dashboard.js'); ?>?v=<?= filemtime(__DIR__ . '/assets/js/dashboard.js'); ?>" defer></script>
  <script src="<?= asset_url('assets/js/sales-chart.js'); ?>?v=<?= filemtime(__DIR__ . '/assets/js/sales-chart.js'); ?>" defer></script>
  <script src="<?= asset_url('assets/js/product-spotlight.js'); ?>?v=<?= filemtime(__DIR__ . '/assets/js/product-spotlight.js'); ?>" defer></script>
</head>
<body class="dashboard-body min-h-dvh font-sans text-base bg-white color-default tracking-tight lg:bg-tone-100 antialiased">
  <a href="#dashboard-content" class="dashboard-skip sr-only
    focus:fixed focus:top-4 focus:left-4 focus:z-50 focus:w-auto focus:h-auto focus:p-3 focus:bg-white focus:color-strong focus:not-sr-only">Skip to content</a>
  <?php
  // Pages set $page_full_width = true to drop the centred content width (e.g. wide flow diagrams).
  // Pages set $page_flush = true to drop the default page padding and pad their own inner elements
  // (e.g. full-width tables, sidebar layouts that run edge to edge).
  $page_width_class   = empty($page_full_width) ? 'max-w-8xl' : '';
  $page_padding_class = empty($page_flush) ? 'px-4 py-6 md:p-6' : '';
  ?>
  <div class="dashboard-shell min-h-dvh">
    <aside class="dashboard-sidebar hidden lg:border-r lg:border-tone-200 lg:fixed lg:inset-y-0 lg:left-0 lg:w-64 lg:block lg:overflow-y-auto">
      <?php component('components/dashboard/sidebar', ['page_current' => $page_nav_current ?? $page_current ?? '']); ?>
    </aside>
    <?php // Below lg the panel is full-bleed; from lg it insets as a rounded panel and the page keeps window scroll. ?>
    <main id="dashboard-content" tabindex="-1"
      class="dashboard-main min-w-0 lg:min-h-[calc(100dvh-1.25rem)] lg:ml-64 bg-white">
      <div class="dashboard-menu px-4 py-2 border-b border-tone-200">
        <div class="lg:hidden">
        <?php component('components/dashboard/menu-toggle'); ?>
        </div>
        <div class="grid grid-cols-3 items-center gap-1 <?= $page_width_class; ?>">
          <div class="flex items-center justify-start gap-2">
            <div class="size-4 bg-tone-200"></div>
            <div class="font-semibold color-strong text-lg">Patients</div>
          </div>
          <form method="get" action="<?= asset_url('dashboard/patients/'); ?>" role="search"
            class="dashboard-menu-search flex-center">
            <div class="w-full max-w-sm">
              <?php component('components/forms/input-group', [
                'id'           => 'dashboard-menu-search',
                'variant'      => 'finder',
                'size'         => 'small',
                'name'         => 'q',
                'label'        => 'Search Patients',
                'label_hidden' => true,
                'placeholder'  => 'Search patients',
              ]); ?>
            </div>
          </form>
          <div class="dashboard-menu-actions flex items-center justify-end">
            <?php component('components/button', [
              'label' => 'Register Patient',
              'href'  => asset_url('dashboard/patient-register/'),
              'size'  => 'small',
              'color' => 'primary',
            ]); ?>
          </div>
        </div>
      </div>
      <div class="dashboard-page w-full <?= $page_width_class; ?> <?= $page_padding_class; ?>">
        <?= $content ?? ''; ?>
      </div>
    </main>
  </div>
  <?php
  // Fixed frame masks the panel at the viewport edges so it keeps rounded corners while the window scrolls.
  // - Window scroll is kept on purpose (native scroll restoration and keyboard scroll); do not make the panel a scroller.
  // - The frame sits at z-10: sticky elements inside the panel need top-2.5 or more to clear the top bar.
  // - Frame colour lives in three places: body lg:bg-*, the two bars, and the four corner gradients.
  ?>
  <!-- <div class="dashboard-frame hidden pointer-events-none fixed inset-0 z-10 lg:block" aria-hidden="true">
    <div class="dashboard-frame-bar absolute inset-x-0 top-0 h-2.5 bg-tone-100"></div>
    <div class="dashboard-frame-bar absolute inset-x-0 bottom-0 h-2.5 bg-tone-100"></div>
    <div class="dashboard-frame-corner absolute top-2.5 left-64 size-2
      bg-[radial-gradient(circle_at_100%_100%,transparent_0.5rem,var(--color-tone-100)_calc(0.5rem+0.5px))]"></div>
    <div class="dashboard-frame-corner absolute top-2.5 right-2.5 size-2
      bg-[radial-gradient(circle_at_0_100%,transparent_0.5rem,var(--color-tone-100)_calc(0.5rem+0.5px))]"></div>
    <div class="dashboard-frame-corner absolute bottom-2.5 left-64 size-2
      bg-[radial-gradient(circle_at_100%_0,transparent_0.5rem,var(--color-tone-100)_calc(0.5rem+0.5px))]"></div>
    <div class="dashboard-frame-corner absolute right-2.5 bottom-2.5 size-2
      bg-[radial-gradient(circle_at_0_0,transparent_0.5rem,var(--color-tone-100)_calc(0.5rem+0.5px))]"></div>
    <div class="dashboard-frame-outline absolute top-2.5 right-2.5 bottom-2.5 left-64 rounded-lg border border-tone-200 shadow-lg shadow-tone-900/5"></div>
  </div> -->
  <dialog id="dashboard-navigation" aria-label="Dashboard navigation"
    class="dashboard-drawer fixed inset-y-0 left-0 w-72 max-w-[calc(100%-2rem)] h-dvh max-h-none m-0 border-0 bg-tone-100 overflow-y-auto
      backdrop:bg-tone-800/30 js-component-dashboard-drawer">
    <div class="drawer-content flex flex-col min-h-full">
    <div class="drawer-controls flex justify-end px-3 pt-3">
      <button type="button" aria-label="Close navigation"
        class="drawer-close flex items-center justify-center size-11 rounded-lg color-strong
          hover:bg-tone-200 focus-visible:outline-2 focus-visible:outline-blue-800 js-component-dashboard-close">
        <?php svg('close-line', 'drawer-icon size-5'); ?>
      </button>
    </div>
    <?php component('components/dashboard/sidebar', ['page_current' => $page_nav_current ?? $page_current ?? '']); ?>
    </div>
  </dialog>
  <?php component('components/demo-nav', ['uri' => $uri ?? '']); ?>
  <script src="<?= asset_url('assets/js/demo-nav.js'); ?>?v=<?= filemtime(__DIR__ . '/assets/js/demo-nav.js'); ?>" defer></script>
</body>
</html>
