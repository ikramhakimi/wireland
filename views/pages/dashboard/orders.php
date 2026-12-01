<?php

$page_title   = 'Orders';
$page_current = 'orders';
$order_state  = (static fn (): array => require __DIR__ . '/../../../includes/orders-state.php')();

$params = [];
foreach (['q', 'delivery', 'prescription', 'sort', 'product'] as $key) {
  $params[$key] = is_string($_GET[$key] ?? null) ? $_GET[$key] : '';
}
$query       = trim(substr($params['q'], 0, 150));
$delivery    = isset($order_state['delivery_badges'][$params['delivery']]) ? $params['delivery'] : '';
$rx_only     = $params['prescription'] === '1';
$oldest      = $params['sort'] === 'oldest';
$product_id  = preg_match('/^(?:PRD-\d+|NEW-[a-z0-9-]+)$/iD', $params['product']) === 1 ? $params['product'] : '';
$orders      = $product_id === '' ? $order_state['orders'] : ($order_state['by_product'][$product_id] ?? []);
$filter_args = array_filter([
  'q'            => $query,
  'delivery'     => $delivery,
  'prescription' => $rx_only ? '1' : '',
  'sort'         => $oldest ? 'oldest' : '',
  'product'      => $product_id,
], static fn (string $value): bool => $value !== '');
$without_product = array_diff_key($filter_args, ['product' => true]);
$clear_product   = asset_url('dashboard/orders/')
  . ($without_product === [] ? '' : '?' . http_build_query($without_product));
$product_label   = $order_state['products'][$product_id]['name'] ?? $product_id;

$filtered_orders = array_values(array_filter($orders, static function (array $order) use (
  $order_state,
  $query,
  $delivery,
  $rx_only
): bool {
  $patient = $order_state['patients'][$order['patient_id']];
  return ($query === '' || stripos($order['id'], $query) !== false || stripos($patient['name'], $query) !== false)
    && ($delivery === '' || $order['delivery'] === $delivery)
    && (!$rx_only || array_filter(array_column($order['items'], 'prescription_id')) !== []);
}));
if ($oldest) {
  $filtered_orders = array_reverse($filtered_orders);
}

$page_size    = 10;
$total_rows   = count($filtered_orders);
$total_pages  = (int) ceil($total_rows / $page_size);
$current_page = filter_var($_GET['page'] ?? null, FILTER_VALIDATE_INT) ?: 1;
$current_page = max(1, min($current_page, $total_pages));

$offset     = ($current_page - 1) * $page_size;
$page_rows  = array_slice($filtered_orders, $offset, $page_size);
$pagination = [
  'label'        => 'Order pagination',
  'guide_note'   => $total_rows > 0
    ? sprintf('Showing %d-%d of %d', $offset + 1, $offset + count($page_rows), $total_rows)
    : '',
  'current_page' => $current_page,
  'total_pages'  => $total_pages,
  'page_url'     => static fn (int $page): string =>
    '?' . http_build_query($filter_args + ['page' => $page]) . '#orders-table',
];

$page_header = ['title' => $page_title, 'title_id' => 'orders-title'];
$order_url   = asset_url('dashboard/order/');
$search      = [
  'id'           => 'orders-search',
  'variant'      => 'finder',
  'name'         => 'q',
  'label'        => 'Search Orders',
  'label_hidden' => true,
  'placeholder'  => 'Search order ID or patient',
  'value'        => $query,
];
$delivery_options = [['value' => '', 'label' => 'All']];
foreach ($order_state['delivery_badges'] as $key => $badge) {
  $delivery_options[] = ['value' => $key, 'label' => $badge['label']];
}
$delivery_field = [
  'id'           => 'orders-delivery',
  'type'         => 'select',
  'name'         => 'delivery',
  'label'        => 'Delivery Status',
  'label_hidden' => true,
  'value'        => $delivery,
  'options'      => $delivery_options,
];
$sort_field = [
  'id'           => 'orders-sort',
  'type'         => 'select',
  'name'         => 'sort',
  'label'        => 'Sort by Placed Date',
  'label_hidden' => true,
  'value'        => $oldest ? 'oldest' : '',
  'options'      => [
    ['value' => '', 'label' => 'Newest First'],
    ['value' => 'oldest', 'label' => 'Oldest First'],
  ],
];
$rx_switch = [
  'id'      => 'orders-prescription',
  'type'    => 'switch',
  'name'    => 'prescription',
  'label'   => 'Prescription Only',
  'value'   => '1',
  'checked' => $rx_only,
];
$filter_button = ['label' => 'Filter', 'element' => 'button', 'type' => 'submit', 'color' => 'default'];

$columns = [
  'Order'     => 'w-28 shrink-0',
  'Items'     => 'flex-1 min-w-0',
  'Placed'    => 'w-24 shrink-0 text-right',
  'Delivery'  => 'w-24 shrink-0 text-right',
  'Follow-up' => 'w-24 shrink-0 text-right',
  'Total'     => 'w-24 shrink-0 text-right',
  'Actions'   => 'w-20 shrink-0 text-right',
];

$render_items = static function (array $items) use ($order_state): void {
  ?>
  <ul class="data-table-items grid gap-1" role="list">
    <?php foreach ($items as $item): ?>
      <li class="data-table-item flex flex-wrap items-center gap-1">
        <span class="data-table-product wrap-anywhere">
          <?= e($order_state['products'][$item['product_id']]['name']); ?> × <?= e($item['qty']); ?>
        </span>
        <?php if ($item['prescription_id'] !== ''): ?>
          <?php component('badge', ['label' => 'Rx', 'tone' => 'info']); ?>
        <?php endif; ?>
      </li>
    <?php endforeach; ?>
  </ul>
  <?php
};

$follow_ups = ($order_state['follow_ups'])();
$follow_up_status = static function (array $order) use ($order_state, $follow_ups): string {
  if ($order['delivery'] !== 'delivered') {
    return '—';
  }

  $latest = null;
  foreach ($order['items'] as $item) {
    $history = ($order_state['chain'])($order, $item['product_id']);
    $record  = follow_up_chain_latest($history);
    if ($record !== null && ($latest === null || $record['delivered'] > $latest['delivered'])) {
      $latest = $record;
    }
  }

  if ($latest === null) {
    return '—';
  }
  if ($latest['outcome'] !== '') {
    return 'Done';
  }
  if ($latest['team'] === 'doctor') {
    return 'With doctor';
  }

  return $latest['due'] < $follow_ups['today'] ? 'Overdue'
    : ($latest['due'] === $follow_ups['today'] ? 'Due today' : 'Upcoming');
};
?>
<section class="section section-orders py-0!" aria-labelledby="orders-title">
  <?php component('dashboard/header', $page_header); ?>

  <div id="orders-table" class="data-table @container text-sm">
    <form method="get" aria-label="Filter orders" class="data-table-toolbar grid gap-2 mb-3
      sm:flex sm:flex-wrap sm:items-center sm:justify-between">
      <?php if ($product_id !== ''): ?>
        <input type="hidden" name="product" value="<?= e($product_id); ?>">
      <?php endif; ?>
      <div class="data-table-search min-w-0 sm:flex-1 sm:max-w-lg">
        <?php component('forms/input-group', $search); ?>
      </div>
      <div class="data-table-filters grid grid-cols-2 gap-2 min-w-0">
        <?php component('forms/field', $delivery_field); ?>
        <?php component('forms/field', $sort_field); ?>
      </div>
      <div class="data-table-filter-actions flex flex-wrap items-center justify-between gap-3">
        <?php component('forms/choice', $rx_switch); ?>
        <?php component('button', $filter_button); ?>
      </div>
    </form>

    <?php if ($product_id !== ''): ?>
      <p class="data-table-product-filter mb-3 text-sm color-muted">
        Product: <?= e($product_label); ?> ·
        <a href="<?= e($clear_product); ?>" class="data-table-clear underline decoration-slate-300 underline-offset-4
          hover:decoration-current focus-visible:outline-2 focus-visible:outline-offset-2
          focus-visible:outline-blue-800">Clear</a>
      </p>
    <?php endif; ?>

    <div class="data-table-header hidden @3xl:flex">
      <div class="data-table-header-row flex items-center gap-4 w-full px-4 py-3 text-xs font-medium color-muted
        border-b border-slate-200">
        <?php foreach ($columns as $label => $class): ?>
          <span aria-hidden="true" class="data-table-heading <?= e($class); ?>"><?= e($label); ?></span>
        <?php endforeach; ?>
      </div>
    </div>

    <?php if ($page_rows === []): ?>
      <p class="data-table-empty px-4 py-4 color-muted">No matching orders. Try a different search or filter.</p>
    <?php endif; ?>

    <ul class="data-table-list" role="list">
      <?php foreach ($page_rows as $index => $order): ?>
        <?php
        $id           = $order['id'];
        $patient      = $order_state['patients'][$order['patient_id']]['name'];
        $patient_href = isset($order_state['directory'][$order['patient_id']]) ? patient_url($order['patient_id']) : '';
        $placed       = ($order_state['label_date'])($order['placed']);
        $badge        = $order_state['delivery_badges'][$order['delivery']];
        $status       = $follow_up_status($order);
        $total        = ($order_state['label_total'])($order_state['totals'][$id]);
        $view_button  = [
          'label'      => 'View',
          'aria_label' => 'View order ' . $id,
          'href'       => $order_url . '?id=' . rawurlencode($id),
          'color'      => 'default',
          'size'       => 'small',
        ];
        ?>
        <li class="data-table-row">
          <details class="data-table-record group<?= $index === 0 ? '' : ' mt-3'; ?> p-4
            rounded-lg border border-slate-200 bg-white @3xl:hidden">
            <summary class="data-table-summary grid gap-2 cursor-pointer list-none
              focus-visible:outline-2 focus-visible:outline-blue-800 [&::-webkit-details-marker]:hidden">
              <span class="data-table-identity flex items-start justify-between gap-3">
                <span class="data-table-identity-content grid min-w-0">
                  <span class="data-table-reference font-medium tabular-nums color-strong"><?= e($id); ?></span>
                  <span class="data-table-name color-muted wrap-anywhere"><?= e($patient); ?></span>
                </span>
                <?php svg('arrow-down-s-line', 'data-table-indicator size-4 shrink-0 group-open:rotate-180'); ?>
              </span>
              <span class="data-table-meta flex flex-wrap items-center gap-2">
                <?php component('badge', $badge); ?>
                <span class="data-table-amount ml-auto font-medium tabular-nums color-strong"><?= e($total); ?></span>
              </span>
            </summary>
            <div class="data-table-content grid gap-3 mt-3 pt-3 border-t border-slate-100">
              <div class="data-table-cell data-table-cell-items">
                <p class="data-table-label mb-3 text-xs color-muted">Items</p>
                <?php $render_items($order['items']); ?>
              </div>
              <?php component('facts', [
                'layout' => 'inline',
                'items'  => [
                  ['label' => 'Patient', 'value' => $patient, 'href' => $patient_href],
                  ['label' => 'Placed', 'value' => $placed],
                  ['label' => 'Follow-up', 'value' => $status],
                ],
              ]); ?>
              <div class="data-table-actions flex justify-end">
                <?php component('button', $view_button); ?>
              </div>
            </div>
          </details>

          <div class="data-table-columns hidden items-center gap-4 min-w-0 px-4 py-4
            <?= $index === 0 ? '' : 'border-t border-slate-100'; ?> hover:bg-slate-50 @3xl:flex">
            <div class="data-table-cell data-table-cell-order <?= $columns['Order']; ?>">
              <p class="data-table-label sr-only">Order</p>
              <p class="data-table-reference font-medium tabular-nums color-strong"><?= e($id); ?></p>
              <p class="data-table-name mt-1 color-muted wrap-anywhere">
                <?php if ($patient_href !== ''): ?>
                  <a href="<?= e($patient_href); ?>"
                    class="data-table-link hover:underline focus-visible:outline-2 focus-visible:outline-blue-800">
                    <?= e($patient); ?>
                  </a>
                <?php else: ?>
                  <?= e($patient); ?>
                <?php endif; ?>
              </p>
            </div>
            <div class="data-table-cell data-table-cell-items <?= $columns['Items']; ?>">
              <p class="data-table-label sr-only">Items</p>
              <?php $render_items($order['items']); ?>
            </div>
            <div class="data-table-cell data-table-cell-date <?= $columns['Placed']; ?>">
              <p class="data-table-label sr-only">Placed</p>
              <time datetime="<?= e($order['placed']); ?>" class="data-table-value tabular-nums">
                <?= e($placed); ?>
              </time>
            </div>
            <div class="data-table-cell data-table-cell-status <?= $columns['Delivery']; ?>">
              <p class="data-table-label sr-only">Delivery</p>
              <?php component('badge', $badge); ?>
            </div>
            <div class="data-table-cell data-table-cell-follow-up <?= $columns['Follow-up']; ?>">
              <p class="data-table-label sr-only">Follow-up</p>
              <p class="data-table-value"><?= e($status); ?></p>
            </div>
            <div class="data-table-cell data-table-cell-amount <?= $columns['Total']; ?>">
              <p class="data-table-label sr-only">Total</p>
              <p class="data-table-value font-medium tabular-nums color-strong"><?= e($total); ?></p>
            </div>
            <div class="data-table-cell data-table-cell-actions <?= $columns['Actions']; ?>">
              <?php component('button', $view_button); ?>
            </div>
          </div>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
  <div class="data-table-footer py-6 border-t border-slate-100">
    <?php component('pagination', $pagination); ?>
  </div>
</section>
