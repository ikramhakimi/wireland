<?php

/**
 * Component: Product directory row
 * Purpose: One product in the Products data table: identity, SKU, category, price, stock, status and actions.
 * Structure: <li> with a mobile record card and a desktop row whose cells follow the page's column classes.
 *            Status and Rx badges are all rendered and toggled with hidden, so assets/js/products.js can
 *            redraw a row from browser-saved catalogue changes and clone it for browser-created products.
 * Data: item (product record), columns (column label => width classes), cell_class (shared cell classes),
 *       hidden (bool; true when the first render filters the row out).
 */
$columns     = $columns ?? [];
$cell_class  = $cell_class ?? '';
$hidden      = !empty($hidden);
$stock       = $item['stock'] ?? null;
$threshold   = $item['restock_threshold'] ?? null;
$restock     = $item['status'] !== 'Archived' && is_int($stock) && is_int($threshold) && $stock <= $threshold;
$is_rx       = $item['requirement'] === 'Prescription Required';
$view_href   = asset_url('dashboard/product/') . '?id=' . rawurlencode($item['id']);
$edit_href   = asset_url('dashboard/product-edit/') . '?id=' . rawurlencode($item['id']);
$stock_label = is_int($stock) ? $stock . ' units' : 'Not Set';
$price       = 'RM ' . number_format((float) $item['price'], 2);
$thumbnail   = ['size' => '24', 'src' => $item['image'] ?? '', 'class' => 'shrink-0'];
$statuses    = [
  'Active'   => 'positive',
  'Draft'    => 'attention',
  'Archived' => 'neutral',
];
$edit_item   = ['label' => 'Edit Product', 'icon' => 'edit-line', 'href' => $edit_href];
$stock_item  = ['label' => 'Update Stock', 'href' => $edit_href . '#product-stock'];
$more_menu   = [
  'id'            => 'products-actions-' . $item['id'],
  'label'         => 'More Actions',
  'aria_label'    => 'More Actions: ' . $item['name'],
  'trigger'       => 'icon',
  'trigger_color' => 'ghost',
  'size'          => 'small',
  'align'         => 'end',
  'groups'        => [['items' => [$edit_item, $stock_item]]],
];
// Mobile records have no icon buttons, so their menu also carries View.
$record_menu = array_replace($more_menu, [
  'id'     => 'products-record-actions-' . $item['id'],
  'groups' => [
    ['items' => [['label' => 'View Product', 'icon' => 'eye-line', 'href' => $view_href], $edit_item, $stock_item]],
  ],
]);

$render_status = static function () use ($statuses, $item): void {
  foreach ($statuses as $status => $tone) {
    ?>
    <span <?= $item['status'] === $status ? '' : 'hidden'; ?>
      class="product-status js-component-products-status-<?= e(strtolower($status)); ?>">
      <?php component('badge', ['label' => $status, 'tone' => $tone]); ?>
    </span>
    <?php
  }
};
$render_rx = static function () use ($is_rx): void {
  ?>
  <span <?= $is_rx ? '' : 'hidden'; ?> class="product-rx shrink-0 js-component-products-rx">
    <?php component('badge', ['label' => 'Rx', 'tone' => 'info']); ?>
  </span>
  <?php
};
$render_stock = static function () use ($stock_label, $restock, $stock): void {
  ?>
  <span class="product-stock tabular-nums js-component-products-stock"><?= e($stock_label); ?></span>
  <span <?= $restock ? '' : 'hidden'; ?> class="product-restock text-xs color-negative js-component-products-restock">
    <?= $stock === 0 ? 'Out of Stock' : 'Restock Needed'; ?>
  </span>
  <?php
};

?>
<li <?= $hidden ? 'hidden' : ''; ?> data-product-id="<?= e($item['id']); ?>"
  class="data-table-row js-component-products-row">
  <div class="data-table-record grid gap-2 p-4 rounded-lg border border-tone-200 bg-white @3xl:hidden">
    <div class="data-table-heading flex items-start justify-between gap-3">
      <div class="data-table-identity flex items-center gap-3 min-w-0">
        <?php component('thumbnail', ['size' => '40'] + $thumbnail); ?>
        <div class="data-table-identity-content min-w-0">
          <p class="data-table-name flex flex-wrap items-center gap-2 font-medium color-strong wrap-anywhere">
            <span class="js-component-products-name"><?= e($item['name']); ?></span>
            <?php $render_rx(); ?>
          </p>
          <p class="data-table-reference mt-0.5 text-base color-muted wrap-anywhere">
            <span class="js-component-products-sku"><?= e($item['sku']); ?></span> ·
            <span class="js-component-products-category"><?= e($item['category']); ?></span>
          </p>
        </div>
      </div>
      <?php component('dropdown', $record_menu); ?>
    </div>
    <div class="data-table-meta flex flex-wrap items-end gap-2 pt-2">
      <p class="data-table-reference flex flex-wrap items-center gap-3 min-w-0 text-xs color-muted">
        <?php $render_status(); ?>
        <?php $render_stock(); ?>
      </p>
      <p class="data-table-amount ml-auto font-medium tabular-nums color-strong js-component-products-price">
        <?= e($price); ?>
      </p>
    </div>
  </div>

  <div class="data-table-columns hidden min-w-0 px-1 hover:bg-tone-50 @3xl:flex">
    <div class="data-table-content hidden flex-1 min-w-0 min-h-10 divide-x divide-tone-200 @3xl:flex">
      <div class="data-table-cell data-table-cell-product gap-3 <?= $cell_class; ?> <?= $columns['Product']; ?>">
        <?php component('thumbnail', $thumbnail); ?>
        <h4 class="data-table-name min-w-0 font-medium color-strong wrap-anywhere">
          <a href="<?= e($view_href); ?>"
            class="data-table-link hover:underline focus-visible:outline-2 focus-visible:outline-blue-800
              js-component-products-name"><?= e($item['name']); ?></a>
        </h4>
        <?php $render_rx(); ?>
      </div>
      <div class="data-table-cell data-table-cell-sku <?= $cell_class; ?> <?= $columns['SKU']; ?>">
        <p class="data-table-label sr-only">SKU</p>
        <p class="data-table-reference tabular-nums color-muted truncate js-component-products-sku">
          <?= e($item['sku']); ?>
        </p>
      </div>
      <div class="data-table-cell data-table-cell-category <?= $cell_class; ?> <?= $columns['Category']; ?>">
        <p class="data-table-label sr-only">Category</p>
        <p class="data-table-value truncate js-component-products-category"><?= e($item['category']); ?></p>
      </div>
      <div class="data-table-cell data-table-cell-amount <?= $cell_class; ?> <?= $columns['Price']; ?>">
        <p class="data-table-label sr-only">Price</p>
        <p class="data-table-value tabular-nums color-strong js-component-products-price"><?= e($price); ?></p>
      </div>
      <div class="data-table-cell data-table-cell-stock gap-2 <?= $cell_class; ?> <?= $columns['Stock']; ?>">
        <p class="data-table-label sr-only">Stock</p>
        <?php $render_stock(); ?>
      </div>
      <div class="data-table-cell data-table-cell-status <?= $cell_class; ?> <?= $columns['Status']; ?>">
        <p class="data-table-label sr-only">Status</p>
        <?php $render_status(); ?>
      </div>
      <div class="data-table-cell data-table-cell-actions <?= $cell_class; ?> <?= $columns['Actions']; ?>">
        <?php component('tooltip', [
          'id'              => 'products-tooltip-view-' . $item['id'],
          'label'           => 'View Product',
          'text'            => 'View Product',
          'trigger_content' => static function () use ($item, $view_href): void {
            component('button', [
              'label'      => 'View Product',
              'href'       => $view_href,
              'size'       => 'small',
              'variant'    => 'icon-only',
              'icon'       => 'eye-line',
              'color'      => 'ghost',
              'aria_label' => 'View Product: ' . $item['name'],
            ]);
          },
        ]); ?>
        <?php component('dropdown', $more_menu); ?>
      </div>
    </div>
  </div>
</li>
