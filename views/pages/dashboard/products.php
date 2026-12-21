<?php

$page_title        = 'Products';
$page_description  = 'Manage the product catalogue and prescription requirements.';
$page_current      = 'products';
$page_flush        = true;
$page_full_width   = true;
require __DIR__ . '/../../../includes/dashboard-products-state.php';

// Filters live in the URL. This first render applies them to the seed catalogue; assets/js/products.js then
// re-applies them over browser-saved changes and browser-created products, and redraws counts and pagination.
$params = [];
foreach (['q', 'view', 'category', 'prescription'] as $key) {
  $params[$key] = is_string($_GET[$key] ?? null) ? $_GET[$key] : '';
}
$product_views = [
  ''         => 'All',
  'restock'  => 'Needs Restock',
  'active'   => 'In Stock',
  'inactive' => 'Draft & Archived',
];
$query       = trim(substr($params['q'], 0, 150));
$view        = isset($product_views[$params['view']]) ? $params['view'] : '';
$category    = in_array($params['category'], $categories, true) ? $params['category'] : '';
$rx_only     = $params['prescription'] === '1';
$filter_args = array_filter([
  'q'            => $query,
  'view'         => $view,
  'category'     => $category,
  'prescription' => $rx_only ? '1' : '',
], static fn (string $value): bool => $value !== '');
$page_url    = static fn (int $page, array $overrides = []): string =>
  '?' . http_build_query(array_filter(
    array_replace($filter_args, $overrides, ['page' => $page]),
    static fn ($value): bool => $value !== ''
  ));

// Topbar: the title labels the page section, the finder searches products, and the catalogue actions sit right.
$page_topbar = [
  'title'    => $page_title,
  'title_id' => 'products-title',
  'search'   => [
    'action' => asset_url('dashboard/products/'),
    'field'  => [
      'id'          => 'dashboard-menu-search',
      'name'        => 'q',
      'label'       => 'Search Products',
      'placeholder' => 'Search name or SKU',
      'value'       => $query,
    ],
  ],
  'actions'  => [
    ['label' => 'Categories', 'href' => asset_url('dashboard/product-categories/'), 'color' => 'default'],
    ['label' => 'Create Product', 'href' => asset_url('dashboard/product-edit/'), 'color' => 'primary'],
  ],
];

// Same view rule as products.js: Draft and Archived first, then stock at or under its restock threshold.
$product_view = static function (array $item): string {
  $stock     = $item['stock'] ?? null;
  $threshold = $item['restock_threshold'] ?? null;

  if ($item['status'] !== 'Active') {
    return 'inactive';
  }

  return is_int($stock) && is_int($threshold) && $stock <= $threshold ? 'restock' : 'active';
};

// View counts follow the search, category and prescription filters, so each view shows how many it would list.
$matched_ids = [];
$view_counts = ['' => 0];
foreach ($products as $item) {
  $matches = ($query === '' || stripos($item['name'] . ' ' . $item['sku'], $query) !== false)
    && ($category === '' || $item['category'] === $category)
    && (!$rx_only || $item['requirement'] === 'Prescription Required');

  if (!$matches) {
    continue;
  }

  $item_view               = $product_view($item);
  $view_counts['']        += 1;
  $view_counts[$item_view] = ($view_counts[$item_view] ?? 0) + 1;
  if ($view === '' || $item_view === $view) {
    $matched_ids[] = $item['id'];
  }
}

$page_size    = 20;
$total_rows   = count($matched_ids);
$total_pages  = (int) ceil($total_rows / $page_size);
$current_page = filter_var($_GET['page'] ?? null, FILTER_VALIDATE_INT) ?: 1;
$current_page = max(1, min($current_page, $total_pages));
$offset       = ($current_page - 1) * $page_size;
$page_ids     = array_flip(array_slice($matched_ids, $offset, $page_size));
$pagination   = [
  'label'        => 'Product pagination',
  'size'         => 'small',
  'guide_note'   => $total_rows > 0
    ? sprintf('Showing %d-%d of %d', $offset + 1, $offset + count($page_ids), $total_rows)
    : '',
  'current_page' => $current_page,
  'total_pages'  => $total_pages,
  'page_url'     => static fn (int $page): string => $page_url($page) . '#products-table',
];

$category_field     = [
  'id'           => 'products-category',
  'type'         => 'select',
  'size'         => 'small',
  'name'         => 'category',
  'label'        => 'Category',
  'label_hidden' => true,
  'value'        => $category,
  'options'      => array_merge(
    [['value' => '', 'label' => 'All Categories']],
    array_map(static fn (string $name): array => ['value' => $name, 'label' => $name], $categories)
  ),
];
$prescription_field = [
  'id'           => 'products-prescription',
  'type'         => 'select',
  'size'         => 'small',
  'name'         => 'prescription',
  'label'        => 'Requirement',
  'label_hidden' => true,
  'value'        => $rx_only ? '1' : '',
  'options'      => [
    ['value' => '',  'label' => 'All Requirements'],
    ['value' => '1', 'label' => 'Prescription Required'],
  ],
];
// Views sit in the layout subtoolbar, which stays put while the table scrolls. The hook lets
// assets/js/products.js redraw the counts.
$page_tabs          = [
  'id'            => 'products-views',
  'label'         => 'Product views',
  'mode'          => 'links',
  'active'        => $view === '' ? 'all' : $view,
  'count_variant' => 'plain',
  'js_hook'       => 'js-component-products-filter-view',
  'items'         => [],
];
foreach ($product_views as $value => $label) {
  $page_tabs['items'][$value === '' ? 'all' : $value] = [
    'label' => $label,
    'href'  => $page_url(1, ['view' => $value]),
    'count' => $view_counts[$value] ?? 0,
  ];
}

// Filters sit at the end of the subtoolbar; the navigation finder owns the search, so keep it and the view
// when a filter changes.
$page_filters = [
  'action' => asset_url('dashboard/products/'),
  'label'  => 'Filter products',
  'hidden' => [
    'q'    => $query,
    'view' => $view,
  ],
  'fields' => [
    $category_field,
    $prescription_field,
  ],
];

// Cells pad themselves instead of using a gap, so the column dividers sit centred between columns.
// Category shows only on wide tables (desktop); narrower tables keep the core columns.
$cell_class = 'items-center px-3';
// Every column is left aligned; only Actions sits right so the Edit link lines up at the row's end.
$columns    = [
  'SKU'      => 'flex w-24 shrink-0',
  'Product'  => 'flex flex-1 min-w-0',
  'Category' => 'hidden w-40 shrink-0 @5xl:flex',
  'Price'    => 'flex w-28 shrink-0',
  'Stock'    => 'flex w-44 shrink-0',
  'Status'   => 'flex w-28 shrink-0',
  'Actions'  => 'flex w-20 shrink-0 justify-end text-right',
];
?>
<section class="@container min-w-0" aria-labelledby="products-title">
  <div id="products-table"
    class="data-table @container text-base js-component-ui-overview-table js-component-products-filters">
    <?php // The page scrolls in the window; the column header sticks to the top of the viewport from lg. ?>
    <div class="data-table-scroll">
      <div class="data-table-header hidden @3xl:flex lg:sticky lg:top-0 lg:z-1 bg-tone-50 border-b border-tone-200">
        <div class="data-table-header-row flex items-center w-full px-2 text-sm font-medium color-muted">
          <div aria-hidden="true" class="data-table-headings hidden flex-1 min-w-0 divide-x divide-tone-200 @3xl:flex">
            <?php foreach ($columns as $label => $class): ?>
              <span class="data-table-heading <?= e($cell_class . ' py-2 ' . $class); ?>"><?= e($label); ?></span>
            <?php endforeach; ?>
          </div>
        </div>
      </div>

      <p <?= $total_rows > 0 ? 'hidden' : ''; ?>
        class="data-table-empty px-4 py-4 color-muted md:px-6 js-component-products-empty">
        No matching products. Try a different name, SKU or filter.
      </p>

      <?php // Hidden rows stay in the page so products.js can filter and page browser-saved changes. ?>
      <ul class="data-table-list grid gap-3 px-4 @3xl:block @3xl:px-0 @3xl:divide-y @3xl:divide-tone-200
        js-component-products-list" role="list">
        <?php foreach ($products as $item): ?>
          <?php component('dashboard/product-row', [
            'item'       => $item,
            'columns'    => $columns,
            'cell_class' => $cell_class,
            'hidden'     => !isset($page_ids[$item['id']]),
          ]); ?>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
  <div class="data-table-footer shrink-0 p-4 border-t border-tone-200 js-component-products-pagination">
    <?php component('pagination', $pagination); ?>
  </div>
</section>
