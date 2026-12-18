<?php

$page_title       = 'Product Categories';
$page_description = 'Manage categories used in the product catalogue.';
$page_current     = 'products';
$page_flush       = true;
require __DIR__ . '/../../../includes/dashboard-products-state.php';

$category_totals = array_count_values(array_column($products, 'category'));
// Search-ready when the category has a slug and a description to use as its meta description.
$is_search_ready = static fn (array $category): bool => ($category['slug'] ?? '') !== ''
  && (($category['meta_description'] ?? '') !== '' || ($category['description'] ?? '') !== '');

$page_header = [
  'title'       => $page_title,
  'title_id'    => 'categories-title',
  'description' => $page_description,
  'actions'     => [
    ['label' => 'Create Category', 'href' => asset_url('dashboard/product-category-edit/'), 'color' => 'primary'],
  ],
];

// Same table frame as the Products page: cells pad themselves so the column dividers sit centred.
$cell_class = 'items-center px-3';
// Every column is left aligned; only Actions sits right so the Edit link lines up at the row's end.
$columns    = [
  'Category'   => 'flex flex-1 min-w-0',
  'URL Slug'   => 'flex w-48 shrink-0',
  'Products'   => 'flex w-24 shrink-0',
  'Search'     => 'flex w-40 shrink-0',
  'Visibility' => 'flex w-40 shrink-0',
  'Actions'    => 'flex w-20 shrink-0 justify-end text-right',
];
$link_class = 'data-table-link hover:underline focus-visible:outline-2 focus-visible:outline-blue-800';
$edit_class = 'data-table-action font-medium color-default hover:underline hover:color-strong '
  . 'focus-visible:outline-2 focus-visible:outline-blue-800';

// Search and visibility show as colored text, in the badge's text shade for the same tone. Both states are
// rendered and toggled with hidden, so assets/js/products.js can redraw a row from browser-saved changes.
$render_search = static function (bool $search_ready): void {
  ?>
  <span <?= $search_ready ? '' : 'hidden'; ?>
    class="category-search font-normal text-emerald-600 js-component-categories-search-ready">Ready</span>
  <span <?= $search_ready ? 'hidden' : ''; ?>
    class="category-search font-normal text-amber-600 js-component-categories-search-missing">Missing Description</span>
  <?php
};
$render_visibility = static function (bool $is_hidden): void {
  ?>
  <span <?= $is_hidden ? 'hidden' : ''; ?>
    class="category-visibility font-normal color-default js-component-categories-visible">Indexed</span>
  <span <?= $is_hidden ? '' : 'hidden'; ?>
    class="category-visibility font-normal color-default js-component-categories-hidden">Hidden from Search</span>
  <?php
};
?>
<section class="@container min-w-0" aria-labelledby="categories-title">
  <div id="categories-table" class="data-table @container text-base">
    <div class="data-table-toolbar flex flex-wrap items-center justify-between gap-x-4 gap-y-3 mx-5 my-2">
      <p role="status" class="category-count min-h-8 leading-8 color-muted js-component-categories-count">
        <?= count($product_categories); ?> categories
      </p>
    </div>

    <?php // The page scrolls in the window; the column header sticks to the top of the viewport from lg. ?>
    <div class="data-table-scroll">
      <div class="data-table-header hidden @3xl:flex lg:sticky lg:top-0 lg:z-1 bg-tone-50 border-y border-tone-200">
        <div class="data-table-header-row flex items-center w-full px-2 text-sm font-medium color-muted">
          <div aria-hidden="true" class="data-table-headings hidden flex-1 min-w-0 divide-x divide-tone-200 @3xl:flex">
            <?php foreach ($columns as $label => $class): ?>
              <span class="data-table-heading <?= e($cell_class . ' py-2 ' . $class); ?>"><?= e($label); ?></span>
            <?php endforeach; ?>
          </div>
        </div>
      </div>

      <ul class="data-table-list grid gap-3 px-4 pb-4 @3xl:block @3xl:px-0 @3xl:pb-0 @3xl:divide-y @3xl:divide-tone-200
        js-component-categories-list" role="list">
        <?php foreach ($product_categories as $category): ?>
          <?php
          $search_ready = $is_search_ready($category);
          $is_hidden    = (bool) ($category['noindex'] ?? false);
          $total        = $category_totals[$category['name']] ?? 0;
          $edit_href    = asset_url('dashboard/product-category-edit/') . '?id=' . rawurlencode($category['id']);
          $edit_label   = 'Edit Category: ' . $category['name'];
          ?>
          <li class="data-table-row">
            <div class="data-table-record grid gap-2 p-4 rounded-lg border border-tone-200 bg-white @3xl:hidden">
              <div class="data-table-heading flex items-start justify-between gap-3">
                <div class="data-table-identity-content min-w-0">
                  <p class="data-table-name font-medium color-strong wrap-anywhere js-component-categories-name">
                    <?= e($category['name']); ?>
                  </p>
                  <p class="data-table-reference mt-0.5 text-base color-muted wrap-anywhere js-component-categories-slug">
                    <?= e($category['slug'] ?? ''); ?>
                  </p>
                </div>
                <a href="<?= e($edit_href); ?>" aria-label="<?= e($edit_label); ?>"
                  class="<?= $edit_class; ?> js-component-categories-edit">Edit</a>
              </div>
              <div class="data-table-meta flex flex-wrap items-end gap-2 pt-2">
                <p class="data-table-reference flex flex-wrap items-center gap-3 min-w-0 text-xs color-muted">
                  <?php $render_search($search_ready); ?>
                  <?php $render_visibility($is_hidden); ?>
                </p>
                <p class="data-table-amount ml-auto tabular-nums color-muted">
                  <span class="font-medium color-strong js-component-categories-total"><?= $total; ?></span> products
                </p>
              </div>
            </div>

            <div class="data-table-columns hidden min-w-0 px-2 hover:bg-tone-50 @3xl:flex">
              <div class="data-table-content hidden flex-1 min-w-0 min-h-10 divide-x divide-tone-200 @3xl:flex">
                <div class="data-table-cell data-table-cell-category <?= $cell_class; ?> <?= $columns['Category']; ?>">
                  <h4 class="data-table-name min-w-0 font-medium color-strong wrap-anywhere">
                    <a href="<?= e($edit_href); ?>"
                      class="<?= $link_class; ?> js-component-categories-name">
                      <?= e($category['name']); ?>
                    </a>
                  </h4>
                </div>
                <div class="data-table-cell data-table-cell-slug <?= $cell_class; ?> <?= $columns['URL Slug']; ?>">
                  <p class="data-table-label sr-only">URL Slug</p>
                  <p class="data-table-reference color-muted truncate js-component-categories-slug">
                    <?= e($category['slug'] ?? ''); ?>
                  </p>
                </div>
                <div class="data-table-cell data-table-cell-total <?= $cell_class; ?> <?= $columns['Products']; ?>">
                  <p class="data-table-label sr-only">Products</p>
                  <p class="data-table-value tabular-nums js-component-categories-total"><?= $total; ?></p>
                </div>
                <div class="data-table-cell data-table-cell-search <?= $cell_class; ?> <?= $columns['Search']; ?>">
                  <p class="data-table-label sr-only">Search</p>
                  <?php $render_search($search_ready); ?>
                </div>
                <div class="data-table-cell data-table-cell-visibility <?= $cell_class; ?> <?= $columns['Visibility']; ?>">
                  <p class="data-table-label sr-only">Visibility</p>
                  <?php $render_visibility($is_hidden); ?>
                </div>
                <div class="data-table-cell data-table-cell-actions <?= $cell_class; ?> <?= $columns['Actions']; ?>">
                  <a href="<?= e($edit_href); ?>" aria-label="<?= e($edit_label); ?>"
                    class="<?= $edit_class; ?> js-component-categories-edit">Edit</a>
                </div>
              </div>
            </div>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
</section>
