<?php

$page_title        = 'Orders';
$page_current      = 'orders';
$page_flush        = true;
$page_fit_viewport = true;
$order_state       = (static fn (): array => require __DIR__ . '/../../../includes/orders-state.php')();

$params = [];
foreach (['q', 'delivery', 'prescription', 'sort', 'product'] as $key) {
  $params[$key] = is_string($_GET[$key] ?? null) ? $_GET[$key] : '';
}
$query       = trim(substr($params['q'], 0, 150));
$delivery    = isset($order_state['delivery_badges'][$params['delivery']]) ? $params['delivery'] : '';
$rx_only     = $params['prescription'] === '1';
$oldest      = $params['sort'] === 'oldest';
$product_id  = preg_match('/^(?:PR-\d+|NEW-[a-z0-9-]+)$/iD', $params['product']) === 1 ? $params['product'] : '';
$orders      = $product_id === '' ? $order_state['orders'] : ($order_state['by_product'][$product_id] ?? []);
$filter_args = array_filter([
  'q'            => $query,
  'delivery'     => $delivery,
  'prescription' => $rx_only ? '1' : '',
  'sort'         => $oldest ? 'oldest' : '',
  'product'      => $product_id,
], static fn (string $value): bool => $value !== '');
$page_url    = static fn (int $page, array $overrides = []): string =>
  '?' . http_build_query(array_filter(
    array_replace($filter_args, $overrides, ['page' => $page]),
    static fn ($value): bool => $value !== ''
  ));
$clear_product = $page_url(1, ['product' => '']) . '#orders-table';
$product_label = $order_state['products'][$product_id]['name'] ?? $product_id;

// Topbar: the title labels the page section and the finder searches orders; Orders has no create action.
$page_topbar = [
  'title'    => $page_title,
  'title_id' => 'orders-title',
  'search'   => [
    'action' => asset_url('dashboard/orders/'),
    'field'  => [
      'id'          => 'dashboard-menu-search',
      'name'        => 'q',
      'label'       => 'Search Orders',
      'placeholder' => 'Search order ID or client',
      'value'       => $query,
    ],
  ],
  'actions'  => [],
];

// Delivery counts follow the search, product and Rx filters, so each view shows how many orders it would list.
$matched_orders = array_values(array_filter($orders, static function (array $order) use (
  $order_state,
  $query,
  $rx_only
): bool {
  $client = $order_state['clients'][$order['client_id']];
  return ($query === '' || stripos($order['id'], $query) !== false || stripos($client['name'], $query) !== false)
    && (!$rx_only || array_filter(array_column($order['items'], 'prescription_id')) !== []);
}));
$delivery_counts = ['' => count($matched_orders)];
foreach ($matched_orders as $order) {
  $delivery_counts[$order['delivery']] = ($delivery_counts[$order['delivery']] ?? 0) + 1;
}

$filtered_orders = array_values(array_filter($matched_orders, static fn (array $order): bool =>
  $delivery === '' || $order['delivery'] === $delivery));
if ($oldest) {
  $filtered_orders = array_reverse($filtered_orders);
}

$page_size    = 20;
$total_rows   = count($filtered_orders);
$total_pages  = (int) ceil($total_rows / $page_size);
$current_page = filter_var($_GET['page'] ?? null, FILTER_VALIDATE_INT) ?: 1;
$current_page = max(1, min($current_page, $total_pages));

$offset     = ($current_page - 1) * $page_size;
$page_rows  = array_slice($filtered_orders, $offset, $page_size);
$pagination = [
  'label'        => 'Order pagination',
  'size'         => 'small',
  'guide_note'   => $total_rows > 0
    ? sprintf('Showing %d-%d of %d', $offset + 1, $offset + count($page_rows), $total_rows)
    : '',
  'current_page' => $current_page,
  'total_pages'  => $total_pages,
  'page_url'     => static fn (int $page): string => $page_url($page) . '#orders-table',
];

$delivery_views = [['value' => '', 'label' => 'All']];
foreach ($order_state['delivery_badges'] as $key => $badge) {
  $delivery_views[] = ['value' => $key, 'label' => $badge['label']];
}
// Selects auto-submit through the table hook, so Prescription Only is a select rather than a switch.
$prescription_field = [
  'id'           => 'orders-prescription',
  'type'         => 'select',
  'size'         => 'small',
  'name'         => 'prescription',
  'label'        => 'Prescription',
  'label_hidden' => true,
  'value'        => $rx_only ? '1' : '',
  'options'      => [
    ['value' => '',  'label' => 'All Items'],
    ['value' => '1', 'label' => 'Prescription Only'],
  ],
];
$sort_field         = [
  'id'           => 'orders-sort',
  'type'         => 'select',
  'size'         => 'small',
  'name'         => 'sort',
  'label'        => 'Sort by Placed Date',
  'label_hidden' => true,
  'value'        => $oldest ? 'oldest' : '',
  'options'      => [
    ['value' => '',       'label' => 'Newest First'],
    ['value' => 'oldest', 'label' => 'Oldest First'],
  ],
];
$view_class         = 'data-table-view flex items-center gap-1 min-h-8 leading-8 px-2.5 text-base whitespace-nowrap '
  . 'rounded-md focus-visible:outline-2 focus-visible:outline-blue-800';
$view_states        = [
  'current' => 'bg-tone-100 color-strong ring-1 ring-inset ring-tone-300',
  'default' => 'color-default hover:bg-tone-100 hover:color-strong',
];

// Cells pad themselves instead of using a gap, so the column dividers sit centred between columns.
$cell_class = 'items-center px-3';
$columns    = [
  'Order'       => 'flex flex-1 min-w-0',
  'Total Items' => 'flex w-40 shrink-0',
  'Placed'      => 'flex w-40 shrink-0',
  'Delivery'    => 'flex w-40 shrink-0',
  'Total'       => 'flex w-40 shrink-0',
];
// Status square before the client name, in the badge's text shade for the same tone; the Delivery badge carries
// the label, so the square is decorative.
$status_squares = [
  'neutral'   => 'bg-tone-600',
  'info'      => 'bg-blue-600',
  'attention' => 'bg-amber-600',
  'positive'  => 'bg-emerald-600',
  'negative'  => 'bg-red-600',
];
// Delivery label shows as colored text (column and mobile card), in the same shade as the square.
$status_texts = [
  'neutral'   => 'color-default',
  'info'      => 'text-blue-600',
  'attention' => 'text-amber-600',
  'positive'  => 'text-emerald-600',
  'negative'  => 'text-red-600',
];
$order_url    = asset_url('dashboard/order/');
$link_class    = 'data-table-link hover:underline focus-visible:outline-2 focus-visible:outline-blue-800';
$id_link_class = 'data-table-reference shrink-0 tabular-nums color-muted hover:underline hover:color-strong '
  . 'focus-visible:outline-2 focus-visible:outline-blue-800';
?>
<section class="@container min-w-0 lg:flex lg:flex-col lg:flex-1 lg:min-h-0" aria-labelledby="orders-title">
  <div id="orders-table"
    class="data-table @container text-base lg:flex lg:flex-col lg:flex-1 lg:min-h-0 js-component-ui-overview-table">
    <div class="data-table-toolbar flex flex-wrap items-center justify-between gap-x-4 gap-y-3 mx-4 my-2">
      <nav aria-label="Delivery views" class="data-table-views min-w-0 max-w-full overflow-x-auto">
        <ul class="data-table-view-list flex gap-1" role="list">
          <?php foreach ($delivery_views as $view): ?>
            <?php
            $is_current = $delivery === $view['value'];
            $view_url   = $page_url(1, ['delivery' => $view['value']]) . '#orders-table';
            $view_count = $delivery_counts[$view['value']] ?? 0;
            ?>
            <li>
              <a href="<?= e($view_url); ?>" <?= $is_current ? 'aria-current="page"' : ''; ?>
                class="<?= e($view_class . ' ' . $view_states[$is_current ? 'current' : 'default']); ?>">
                <?= e($view['label']); ?>
                <span class="data-table-view-count font-normal tabular-nums color-muted"><?= e($view_count); ?></span>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
      </nav>

      <form method="get" action="<?= asset_url('dashboard/orders/'); ?>" aria-label="Filter orders"
        class="data-table-filters flex flex-wrap items-center gap-2 w-full min-w-0 sm:w-auto
          js-component-ui-overview-filters">
        <?php // The navigation finder owns the search; keep it, the delivery view and product when a filter changes. ?>
        <?php foreach (['q' => $query, 'delivery' => $delivery, 'product' => $product_id] as $name => $value): ?>
          <?php if ($value !== ''): ?>
            <input type="hidden" name="<?= e($name); ?>" value="<?= e($value); ?>">
          <?php endif; ?>
        <?php endforeach; ?>
        <?php if ($product_id !== ''): ?>
          <p class="data-table-product-filter text-base color-muted">
            Product: <?= e($product_label); ?> ·
            <a href="<?= e($clear_product); ?>" class="data-table-clear underline decoration-tone-300 underline-offset-4
              hover:decoration-current focus-visible:outline-2 focus-visible:outline-offset-2
              focus-visible:outline-blue-800">Clear</a>
          </p>
        <?php endif; ?>
        <div class="data-table-filter shrink-0">
          <?php component('forms/field', $prescription_field); ?>
        </div>
        <div class="data-table-filter shrink-0">
          <?php component('forms/field', $sort_field); ?>
        </div>
      </form>
    </div>

    <?php // From lg the panel fits the viewport, so the list scrolls here and the column header sticks to its top. ?>
    <div tabindex="0" role="region" aria-label="Order list"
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

      <?php if ($page_rows === []): ?>
        <p class="data-table-empty px-4 py-4 color-muted md:px-6">No matching orders. Try a different search or filter.</p>
      <?php endif; ?>

      <ul class="data-table-list px-4 @3xl:px-0 @3xl:divide-y @3xl:divide-tone-200" role="list">
        <?php foreach ($page_rows as $index => $order): ?>
          <?php
          $id          = $order['id'];
          $order_href  = $order_url . '?id=' . rawurlencode($id);
          $client      = $order_state['clients'][$order['client_id']]['name'];
          $client_href = isset($order_state['directory'][$order['client_id']]) ? client_url($order['client_id']) : '';
          $placed      = (new DateTimeImmutable($order['placed']))->format('M j');
          $total_items = array_sum(array_column($order['items'], 'qty'));
          $badge       = $order_state['delivery_badges'][$order['delivery']];
          // Same format as label_total, split so the currency can be muted.
          $total       = number_format($order_state['totals'][$id], 2);
          ?>
          <li class="data-table-row">
            <div class="data-table-record<?= $index === 0 ? '' : ' mt-3'; ?> grid gap-2 p-4
              rounded-lg border border-tone-200 bg-white @3xl:hidden">
              <p class="data-table-name font-medium color-strong wrap-anywhere">
                <?php if ($client_href !== ''): ?>
                  <a href="<?= e($client_href); ?>" class="<?= $link_class; ?>"><?= e($client); ?></a>
                <?php else: ?>
                  <?= e($client); ?>
                <?php endif; ?>
              </p>
              <p class="data-table-item-count tabular-nums color-muted">
                <?= e($total_items); ?> <?= $total_items === 1 ? 'item' : 'items'; ?>
              </p>
              <div class="data-table-meta flex flex-wrap items-end gap-2 pt-2">
                <p class="data-table-reference flex flex-wrap items-center gap-3 min-w-0 text-xs color-muted">
                  <span class="data-table-status font-medium
                    <?= $status_texts[$badge['tone'] ?? 'neutral'] ?? $status_texts['neutral']; ?>">
                    <?= e($badge['label']); ?>
                  </span>
                  <a href="<?= e($order_href); ?>" class="<?= $link_class; ?> tabular-nums"><?= e($id); ?></a>
                  <time datetime="<?= e($order['placed']); ?>"><?= e($placed); ?></time>
                </p>
                <p class="data-table-amount ml-auto font-medium tabular-nums color-strong">
                  <span class="data-table-currency font-normal color-muted">RM</span> <?= e($total); ?>
                </p>
              </div>
            </div>

            <div class="data-table-columns hidden min-w-0 px-1 hover:bg-tone-50 @3xl:flex">
              <div class="data-table-content hidden flex-1 min-w-0 min-h-10 divide-x divide-tone-200 @3xl:flex">
                <?php // Order ID, status square and client name share one cell, like the Clients table. ?>
                <div class="data-table-cell data-table-cell-order gap-2 <?= $cell_class; ?> <?= $columns['Order']; ?>">
                  <a href="<?= e($order_href); ?>" class="<?= e($id_link_class); ?>"><?= e($id); ?></a>
                  <span aria-hidden="true" class="data-table-status-square size-2 shrink-0 rounded-xs
                    <?= $status_squares[$badge['tone'] ?? 'neutral'] ?? $status_squares['neutral']; ?>"></span>
                  <p class="data-table-name min-w-0 font-medium color-strong wrap-anywhere">
                    <?php if ($client_href !== ''): ?>
                      <a href="<?= e($client_href); ?>" class="<?= $link_class; ?>"><?= e($client); ?></a>
                    <?php else: ?>
                      <?= e($client); ?>
                    <?php endif; ?>
                  </p>
                </div>
                <div class="data-table-cell data-table-cell-item-count <?= $cell_class; ?> <?= $columns['Total Items']; ?>">
                  <p class="data-table-label sr-only">Total Items</p>
                  <p class="data-table-value tabular-nums"><?= e($total_items); ?></p>
                </div>
                <div class="data-table-cell data-table-cell-date <?= $cell_class; ?> <?= $columns['Placed']; ?>">
                  <p class="data-table-label sr-only">Placed</p>
                  <time datetime="<?= e($order['placed']); ?>" class="data-table-value tabular-nums color-default">
                    <?= e($placed); ?>
                  </time>
                </div>
                <div class="data-table-cell data-table-cell-status <?= $cell_class; ?> <?= $columns['Delivery']; ?>">
                  <p class="data-table-label sr-only">Delivery</p>
                  <p class="data-table-value font-medium
                    <?= $status_texts[$badge['tone'] ?? 'neutral'] ?? $status_texts['neutral']; ?>">
                    <?= e($badge['label']); ?>
                  </p>
                </div>
                <div class="data-table-cell data-table-cell-amount <?= $cell_class; ?> <?= $columns['Total']; ?>">
                  <p class="data-table-label sr-only">Total</p>
                  <p class="data-table-value font-medium tabular-nums color-strong">
                    <span class="data-table-currency font-normal color-muted">RM</span> <?= e($total); ?>
                  </p>
                </div>
              </div>
            </div>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
  <div class="data-table-footer shrink-0 p-4 border-t border-tone-200">
    <?php component('pagination', $pagination); ?>
  </div>
</section>
