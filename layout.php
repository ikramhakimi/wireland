<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($page_title ?? 'Landers', ENT_QUOTES, 'UTF-8'); ?></title>
  <?php if (!empty($page_description)): ?>
    <meta name="description" content="<?= e($page_description); ?>">
  <?php endif; ?>
  <?php // Optional SEO tags: pages opt in with $page_canonical, $page_robots, $page_image, $page_schema. ?>
  <?php if (!empty($page_robots)): ?>
    <meta name="robots" content="<?= e($page_robots); ?>">
  <?php endif; ?>
  <?php if (!empty($page_canonical)): ?>
    <link rel="canonical" href="<?= e($page_canonical); ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?= e($page_canonical); ?>">
    <meta property="og:title" content="<?= e($page_title ?? ''); ?>">
    <?php if (!empty($page_description)): ?>
      <meta property="og:description" content="<?= e($page_description); ?>">
    <?php endif; ?>
  <?php endif; ?>
  <?php if (!empty($page_image)): ?>
    <meta property="og:image" content="<?= e($page_image); ?>">
    <meta name="twitter:card" content="summary_large_image">
  <?php endif; ?>
  <?php if (!empty($page_schema)): ?>
    <script type="application/ld+json"><?= json_encode($page_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG); ?></script>
  <?php endif; ?>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= asset_url('assets/build/app.css'); ?>?v=<?= filemtime(__DIR__ . '/assets/build/app.css'); ?>">
  <script src="<?= asset_url('assets/js/toggle-collapse.js'); ?>?v=<?= filemtime(__DIR__ . '/assets/js/toggle-collapse.js'); ?>" defer></script>
  <script src="<?= asset_url('assets/js/alert.js'); ?>?v=<?= filemtime(__DIR__ . '/assets/js/alert.js'); ?>" defer></script>
  <script src="<?= asset_url('assets/js/list-field.js'); ?>?v=<?= filemtime(__DIR__ . '/assets/js/list-field.js'); ?>" defer></script>
  <script src="<?= asset_url('assets/js/stepper.js'); ?>?v=<?= filemtime(__DIR__ . '/assets/js/stepper.js'); ?>" defer></script>
  <script src="<?= asset_url('assets/js/overlays.js'); ?>?v=<?= filemtime(__DIR__ . '/assets/js/overlays.js'); ?>" defer></script>
  <script src="<?= asset_url('assets/js/app.js'); ?>?v=<?= filemtime(__DIR__ . '/assets/js/app.js'); ?>" defer></script>
  <script src="<?= asset_url('assets/js/marquee.js'); ?>?v=<?= filemtime(__DIR__ . '/assets/js/marquee.js'); ?>" defer></script>
  <script src="<?= asset_url('assets/js/present-how-it-work.js'); ?>?v=<?= filemtime(__DIR__ . '/assets/js/present-how-it-work.js'); ?>" defer></script>
  <script src="<?= asset_url('assets/js/product-sticky.js'); ?>?v=<?= filemtime(__DIR__ . '/assets/js/product-sticky.js'); ?>" defer></script>
  <script src="<?= asset_url('assets/js/product-share.js'); ?>?v=<?= filemtime(__DIR__ . '/assets/js/product-share.js'); ?>" defer></script>
  <script src="<?= asset_url('assets/js/modal.js'); ?>?v=<?= filemtime(__DIR__ . '/assets/js/modal.js'); ?>" defer></script>
  <script src="<?= asset_url('assets/js/gallery.js'); ?>?v=<?= filemtime(__DIR__ . '/assets/js/gallery.js'); ?>" defer></script>
</head>
<body class="site-body text-base color-default tracking-[-2%]">
  <main>
    <?= $content ?? ''; ?>
  </main>
  <?php // component('modal-assesment-promo'); ?>
  <?php component('components/demo-nav', ['uri' => $uri ?? '']); ?>
  <script src="<?= asset_url('assets/js/demo-nav.js'); ?>?v=<?= filemtime(__DIR__ . '/assets/js/demo-nav.js'); ?>" defer></script>
</body>
</html>
