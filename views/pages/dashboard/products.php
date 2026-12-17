<?php

$page_title        = 'Products';
$page_description  = 'Manage the product catalogue and prescription requirements.';
$page_current      = 'products';
$page_flush        = true;
$page_fit_viewport = true;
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
$view_class         = 'data-table-view flex items-center gap-1 min-h-8 leading-8 px-2.5 text-base whitespace-nowrap '
  . 'rounded-md focus-visible:outline-2 focus-visible:outline-blue-800';
$view_states        = [
  'current' => 'bg-tone-100 color-strong ring-1 ring-inset ring-tone-300',
  'default' => 'color-default hover:bg-tone-100 hover:color-strong',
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
<section class="@container min-w-0 lg:flex lg:flex-col lg:flex-1 lg:min-h-0" aria-labelledby="products-title">
  <div id="products-table"
    class="data-table @container text-base lg:flex lg:flex-col lg:flex-1 lg:min-h-0
      js-component-ui-overview-table js-component-products-filters">
    <div class="data-table-toolbar flex flex-wrap items-center justify-between gap-x-4 gap-y-3 mx-4 my-2">
      <nav aria-label="Product views" class="data-table-views min-w-0 max-w-full overflow-x-auto">
        <ul class="data-table-view-list flex gap-1" role="list">
          <?php foreach ($product_views as $value => $label): ?>
            <?php $is_current = $view === $value; ?>
            <li>
              <a href="<?= e($page_url(1, ['view' => $value]) . '#products-table'); ?>"
                <?= $is_current ? 'aria-current="page"' : ''; ?> data-view="<?= e($value); ?>"
                class="<?= e($view_class . ' ' . $view_states[$is_current ? 'current' : 'default']); ?>
                  js-component-products-filter-view">
                <?= e($label); ?>
                <span class="data-table-view-count font-normal tabular-nums color-muted
                  js-component-products-filter-view-count">
                  <?= e($view_counts[$value] ?? 0); ?>
                </span>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
      </nav>

      <form method="get" action="<?= asset_url('dashboard/products/'); ?>" aria-label="Filter products"
        class="data-table-filters flex gap-2 w-full min-w-0 sm:w-auto js-component-ui-overview-filters">
        <?php // The navigation finder owns the search; keep it and the view when a filter changes. ?>
        <?php foreach (['q' => $query, 'view' => $view] as $name => $value): ?>
          <?php if ($value !== ''): ?>
            <input type="hidden" name="<?= e($name); ?>" value="<?= e($value); ?>">
          <?php endif; ?>
        <?php endforeach; ?>
        <div class="data-table-filter shrink-0">
          <?php component('forms/field', $category_field); ?>
        </div>
        <div class="data-table-filter shrink-0">
          <?php component('forms/field', $prescription_field); ?>
        </div>
      </form>
    </div>

    <?php // From lg the panel fits the viewport, so the list scrolls here and the column header sticks to its top. ?>
    <div tabindex="0" role="region" aria-label="Product list"
      class="data-table-scroll lg:relative lg:flex-1 lg:min-h-0 lg:overflow-y-auto lg:overscroll-contain
        focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-blue-800">
      <div class="data-table-header hidden @3xl:flex lg:sticky lg:top-0 lg:z-1 bg-tone-50 border-y border-tone-200">
        <div class="data-table-header-row flex items-center w-full px-1 text-sm font-medium color-muted">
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
