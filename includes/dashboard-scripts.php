<?php

/**
 * Dashboard scripts for the document <head> of layout-app.php.
 * Purpose: load the scripts every dashboard page uses, plus the scripts the current page needs.
 * Structure: builds an ordered list of script names, then renders each name once (deferred, versioned by mtime).
 * Data (from the including scope):
 *   $page_current                 picks the page scripts.
 *   $order_delivery_confirmation  loads the modal on the order page.
 *   $refill_reviews               loads the drawer.
 *   $products, $product_categories, $products_token  catalogue JSON for the products page.
 *   $layout_scripts               optional script names the layout always needs (e.g. its navigation menus).
 */
$script_page          = $page_current ?? '';
$script_root          = dirname(__DIR__);
$overlay_pages        = [
  'assessments',
  'clients',
  'products',
  'treatments',
  'workflow-list',
  'workflow-list-sidebar',
];
$modal_pages          = ['assessments', 'workflow-list', 'workflow-list-sidebar'];
$overview_table_pages = [
  'ui-overview',
  'datatable-base',
  'datatable-thumbnail',
  'clients',
  'orders',
  'products',
  'staff',
  'treatments',
];
$tabs_pages           = ['assessments', 'treatments', 'ui-overview', 'workflow-list'];

$scripts = array_merge(['toggle-collapse', 'file-upload', 'image-field'], $layout_scripts ?? []);
if ($script_page === 'assessment-workflow') {
  $scripts[] = 'workflow-review';
}
if ($script_page === 'products') {
  array_push($scripts, 'products', 'modal');
}
if (in_array($script_page, $overlay_pages, true)) {
  $scripts[] = 'overlays';
}
if (!empty($order_delivery_confirmation) || in_array($script_page, $modal_pages, true)) {
  $scripts[] = 'modal';
}
if (strpos($script_page, 'flow-') === 0) {
  array_push($scripts, 'mermaid', 'flow-diagram');
}
if (!empty($refill_reviews) || $script_page === 'follow-ups') {
  $scripts[] = 'drawer';
}
if (in_array($script_page, $overview_table_pages, true)) {
  $scripts[] = 'ui-overview-table';
}
if (in_array($script_page, $tabs_pages, true)) {
  $scripts[] = 'tabs';
}
if ($script_page === 'assessments') {
  array_push($scripts, 'assessment-ask', 'assessment-preview');
}
if ($script_page === 'treatments') {
  $scripts[] = 'repeater';
}
if ($script_page === 'staff') {
  $scripts[] = 'staff-access';
}
$scripts = array_unique(array_merge($scripts, ['list-field', 'sales-chart', 'product-spotlight']));

?>
<?php foreach ($scripts as $script): ?>
  <?php if ($script === 'mermaid'): ?>
    <script src="<?= asset_url('assets/vendor/mermaid/mermaid.min.js'); ?>" defer></script>
    <?php continue; ?>
  <?php endif; ?>
  <?php if ($script === 'products'): ?>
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
  <?php endif; ?>
  <?php $script_path = 'assets/js/' . $script . '.js'; ?>
  <script src="<?= asset_url($script_path); ?>?v=<?= filemtime($script_root . '/' . $script_path); ?>" defer></script>
<?php endforeach; ?>
