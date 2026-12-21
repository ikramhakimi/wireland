<?php

$page_title        = 'Orders';
$page_current      = 'orders';
$page_flush        = true;
$page_full_width   = true;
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
// Status square before the client name, in the badge's text shade for the same tone; the Delivery badge carries
// the label, so the square is decorative. The delivery views reuse it as a legend; All has no square.
$status_squares = [
  'neutral'   => 'bg-tone-600',
  'info'      => 'bg-blue-600',
  'attention' => 'bg-amber-600',
  'positive'  => 'bg-emerald-600',
  'negative'  => 'bg-red-600',
];
// Views sit in the layout subtoolbar, which stays put while the table scrolls.
$page_tabs          = [
  'id'            => 'orders-views',
  'label'         => 'Delivery views',
  'mode'          => 'links',
  'active'        => 'all',
  'count_variant' => 'plain',
  'items'         => [],
];
foreach ($delivery_views as $view) {
  $view_key  = $view['value'] === '' ? 'all' : $view['value'];
  $view_tone = $order_state['delivery_badges'][$view['value']]['tone'] ?? '';

  $page_tabs['items'][$view_key] = [
    'label'  => $view['label'],
    'href'   => $page_url(1, ['delivery' => $view['value']]),
    'count'  => $delivery_counts[$view['value']] ?? 0,
    'marker' => $status_squares[$view_tone] ?? '',
  ];
  if ($delivery === $view['value']) {
    $page_tabs['active'] = $view_key;
  }
}

// Filters sit at the end of the subtoolbar; the navigation finder owns the search, so keep it, the delivery
// view and product when a filter changes.
$page_filters = [
  'action' => asset_url('dashboard/orders/'),
  'label'  => 'Filter orders',
  'hidden' => [
    'q'        => $query,
    'delivery' => $delivery,
    'product'  => $product_id,
  ],
  'fields' => [
    $prescription_field,
    $sort_field,
  ],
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
<section class="@container min-w-0" aria-labelledby="orders-title">
  <div id="orders-table"
    class="data-table @container text-base js-component-ui-overview-table">
    <?php if ($product_id !== ''): ?>
      <p class="data-table-product-filter mx-5 my-2 text-base color-muted">
        Product: <?= e($product_label); ?> ·
        <a href="<?= e($clear_product); ?>" class="data-table-clear underline decoration-tone-300 underline-offset-4
          hover:decoration-current focus-visible:outline-2 focus-visible:outline-offset-2
          focus-visible:outline-blue-800">Clear</a>
      </p>
    <?php endif; ?>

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
                  <span class="data-table-status font-normal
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

            <div class="data-table-columns hidden min-w-0 px-2 hover:bg-tone-50 @3xl:flex">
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
                  <p class="data-table-value font-normal
                    <?= $status_texts[$badge['tone'] ?? 'neutral'] ?? $status_texts['neutral']; ?>">
                    <?= e($badge['label']); ?>
                  </p>
                </div>
                <div class="data-table-cell data-table-cell-amount <?= $cell_class; ?> <?= $columns['Total']; ?>">
                  <p class="data-table-label sr-only">Total</p>
                  <p class="data-table-value tabular-nums color-strong">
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
