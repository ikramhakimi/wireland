<?php

/**
 * Component: Product directory row
 * Purpose: One product in the Products data table: identity, SKU, category, price, stock, status and actions.
 * Structure: <li> with a mobile record card and a desktop row whose cells follow the page's column classes.
 *            Status labels and the Rx superscript (as in the follow-up row) are all rendered and toggled with hidden, so
 *            assets/js/products.js can redraw a row from browser-saved catalogue changes and clone it for
 *            browser-created products. The desktop row ends with a text Edit link; mobile records keep the menu.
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
// Amount only; the RM prefix renders as a muted span beside it, like the Orders table.
$price       = number_format((float) $item['price'], 2);
$thumbnail   = ['size' => '24', 'src' => $item['image'] ?? '', 'class' => 'shrink-0'];
// Status shows as colored text, in the badge's text shade for the same tone.
$statuses    = [
  'Active'   => 'text-emerald-600',
  'Draft'    => 'text-amber-600',
  'Archived' => 'color-muted',
];
// Draft and Archived names take the status color at normal weight; otherwise low or zero stock marks the name red.
// Mirrored in assets/js/products.js (nameClasses).
$name_class  = $item['status'] !== 'Active'
  ? ' font-normal ' . ($statuses[$item['status']] ?? '')
  : ($restock ? ' color-negative' : '');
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
  foreach ($statuses as $status => $text_class) {
    ?>
    <span <?= $item['status'] === $status ? '' : 'hidden'; ?>
      class="product-status font-normal <?= $text_class; ?> js-component-products-status-<?= e(strtolower($status)); ?>">
      <?= e($status); ?>
    </span>
    <?php
  }
};
$render_rx = static function () use ($is_rx): void {
  ?><sup <?= $is_rx ? '' : 'hidden'; ?> class="product-rx ml-0.5 text-sm font-normal color-primary js-component-products-rx"><span
    aria-hidden="true">Rx</span><span class="sr-only"> (prescription)</span></sup><?php
};
// Low stock turns the count red; the restock label stays for screen readers so color is not the only cue.
$render_stock = static function () use ($stock_label, $restock, $stock): void {
  ?>
  <span class="product-stock tabular-nums<?= $restock ? ' color-negative' : ''; ?> js-component-products-stock">
    <?= e($stock_label); ?>
  </span>
  <span <?= $restock ? '' : 'hidden'; ?> class="product-restock sr-only js-component-products-restock">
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
          <p class="data-table-name font-medium color-strong wrap-anywhere">
            <span class="<?= ltrim($name_class); ?> js-component-products-name"><?= e($item['name']); ?></span><?php
            $render_rx(); ?>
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
      <p class="data-table-reference flex flex-wrap items-center gap-3 min-w-0 text-sm color-muted">
        <?php $render_status(); ?>
        <?php $render_stock(); ?>
      </p>
      <p class="data-table-amount ml-auto font-medium tabular-nums color-strong">
        <span class="data-table-currency font-normal color-muted">RM</span>
        <span class="js-component-products-price"><?= e($price); ?></span>
      </p>
    </div>
  </div>

  <div class="data-table-columns hidden min-w-0 px-2 hover:bg-tone-50 @3xl:flex">
    <div class="data-table-content hidden flex-1 min-w-0 min-h-10 divide-x divide-tone-200 @3xl:flex">
      <div class="data-table-cell data-table-cell-sku <?= $cell_class; ?> <?= $columns['SKU']; ?>">
        <p class="data-table-label sr-only">SKU</p>
        <?php // Mouse shortcut to the product; keyboard and screen readers use the name link in the next cell. ?>
        <p class="data-table-reference tabular-nums color-muted truncate">
          <a href="<?= e($view_href); ?>" tabindex="-1"
            class="data-table-link hover:color-strong js-component-products-sku"><?= e($item['sku']); ?></a>
        </p>
      </div>
      <div class="data-table-cell data-table-cell-product gap-3 <?= $cell_class; ?> <?= $columns['Product']; ?>">
        <?php component('thumbnail', $thumbnail); ?>
        <h4 class="data-table-name min-w-0 font-medium color-strong wrap-anywhere">
          <a href="<?= e($view_href); ?>"
            class="data-table-link hover:underline focus-visible:outline-2 focus-visible:outline-blue-800
              <?= $name_class; ?> js-component-products-name"><?= e($item['name']); ?></a><?php $render_rx(); ?>
        </h4>
      </div>
      <div class="data-table-cell data-table-cell-category <?= $cell_class; ?> <?= $columns['Category']; ?>">
        <p class="data-table-label sr-only">Category</p>
        <p class="data-table-value truncate js-component-products-category"><?= e($item['category']); ?></p>
      </div>
      <div class="data-table-cell data-table-cell-amount <?= $cell_class; ?> <?= $columns['Price']; ?>">
        <p class="data-table-label sr-only">Price</p>
        <p class="data-table-value tabular-nums color-strong">
          <span class="data-table-currency font-normal color-muted">RM</span>
          <span class="js-component-products-price"><?= e($price); ?></span>
        </p>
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
        <a href="<?= e($edit_href); ?>" aria-label="<?= e('Edit Product: ' . $item['name']); ?>"
          class="data-table-action font-medium color-default hover:underline hover:color-strong
            focus-visible:outline-2 focus-visible:outline-blue-800">Edit</a>
      </div>
    </div>
  </div>
</li>
