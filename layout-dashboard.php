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
  <link rel="stylesheet" href="<?= asset_url('assets/build/app.css'); ?>?v=<?= filemtime(__DIR__ . '/assets/build/app.css'); ?>">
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
<body class="dashboard-body min-h-screen font-sans text-sm bg-white color-default tracking-tight">
  <a href="#dashboard-content" class="dashboard-skip sr-only
    focus:fixed focus:top-4 focus:left-4 focus:z-50 focus:w-auto focus:h-auto focus:p-3 focus:bg-white focus:color-strong focus:not-sr-only">Skip to content</a>
  <?php
  // Pages set $page_full_width = true to drop the centred content width (e.g. wide flow diagrams).
  $page_width_class = empty($page_full_width) ? 'max-w-6xl' : '';
  ?>
  <div class="dashboard-shell min-h-screen">
    <aside class="dashboard-sidebar hidden lg:fixed lg:inset-y-0 lg:left-0 lg:w-64 lg:block lg:overflow-y-auto sm:border-r border-tone-200">
      <?php component('components/dashboard/sidebar', ['page_current' => $page_nav_current ?? $page_current ?? '']); ?>
    </aside>
    <main id="dashboard-content" tabindex="-1" class="dashboard-main min-w-0 lg:ml-64">
      <div class="dashboard-menu hidden px-4 py-5 md:px-8 bg-tone-900 border-b border-tone-200">
        <div class="flex items-center justify-start gap-1 max-w-6xl mx-auto font-medium text-white px-6">
          <div class="bg-tone-100 size-6 rounded-md mr-3"></div>
          <div class="px-3 py-2 hover:bg-white/5 rounded-md flex items-center gap-2 leading-4">
            <span aria-hidden="true" class="icon size-4 shrink-0 rounded-sm bg-tone-600"></span>
            <span>Overview</span>
          </div>
          <div class="px-3 py-2 hover:bg-white/5 rounded-md flex items-center gap-2 leading-4">
            <span aria-hidden="true" class="icon size-4 shrink-0 rounded-sm bg-tone-600"></span>
            <span>Assessment</span>
          </div>
          <div class="px-3 py-2 hover:bg-white/5 rounded-md flex items-center gap-2 leading-4">
            <span aria-hidden="true" class="icon size-4 shrink-0 rounded-sm bg-tone-600"></span>
            <span>Follow Ups</span>
          </div>
          <div class="px-3 py-2 hover:bg-white/5 rounded-md flex items-center gap-2 leading-4">
            <span aria-hidden="true" class="icon size-4 shrink-0 rounded-sm bg-tone-600"></span>
            <span>Patients</span>
          </div>
          <div class="px-3 py-2 hover:bg-white/5 rounded-md flex items-center gap-2 leading-4">
            <span aria-hidden="true" class="icon size-4 shrink-0 rounded-sm bg-tone-600"></span>
            <span>Orders</span>
          </div>
        </div>
      </div>
      <div class="dashboard-menu hidden! bg-white px-4 py-4 md:px-8 border-b border-tone-200">
        <div class="lg:hidden">
        <?php component('components/dashboard/menu-toggle'); ?>
        </div>
        <div class="flex items-center justify-start gap-1 <?= $page_width_class; ?> mx-auto  px-6">
          <!-- <div class="bg-tone-100 size-6 rounded-md mr-3"></div> -->
          <div class="font-medium color-strong">Datatable Base</div>
          <div class="flex-center"><?php svg('arrow-right-s-line', 'assessment-open-icon size-4 color-muted'); ?></div>
          <div>Use this layout for records identified by text, such as orders.</div>
        </div>
      </div>
      <div class="dashboard-page w-full <?= $page_width_class; ?> mx-auto px-4 py-6 md:p-6">
        <?= $content ?? ''; ?>
      </div>
    </main>
  </div>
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
