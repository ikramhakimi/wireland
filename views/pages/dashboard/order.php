<?php

$page_title       = 'Order Details';
$page_current     = 'orders';
$page_flush       = true;
$page_app_title   = false;
$order_id         = is_string($_GET['id'] ?? null) ? $_GET['id'] : '';
$order_state      = (static fn (string $orders_detail_id): array =>
  require __DIR__ . '/../../../includes/orders-state.php')($order_id);
$order            = $order_state['orders'][$order_id] ?? null;

if ($order === null) {
  http_response_code(404);
}

// Toolbar breadcrumbs: back to Orders, then this order's ID.
$page_breadcrumbs = [
  ['label' => 'Orders', 'href' => asset_url('dashboard/orders/')],
  ['label' => $order['id'] ?? 'Not Found'],
];

// The page heads its own panel (h1, meta line and delivery); the layout h1 is off ($page_app_title).
$order_heading = $order['id'] ?? 'Order Not Found';
$order_meta    = [];

if ($order !== null) {
  $client_id   = $order['client_id'];
  $label_date  = $order_state['label_date'];
  $label_total = $order_state['label_total'];
  $follow_ups  = ($order_state['follow_ups'])();
  $fu_config   = $follow_ups['config'];
  $order_meta  = [
    [
      'label' => 'Client',
      'value' => $order_state['clients'][$client_id]['name'],
      'href'  => isset($order_state['directory'][$client_id]) ? client_url($client_id) : '',
    ],
    ['label' => 'Placed', 'value' => $label_date($order['placed'])],
    ['label' => 'Total', 'value' => $label_total($order_state['totals'][$order_id])],
  ];

  // Delivery Timeline: the order's delivery status is the current step (amber clock) until the order is delivered;
  // steps before it are done and steps after it are pending.
  $timeline       = [];
  $timeline_steps = ['placed' => 'Placed', 'packing' => 'Packing', 'shipped' => 'Shipped', 'delivered' => 'Delivered'];
  $current_step   = $order['delivery'] === 'delivered' ? '' : $order['delivery'];
  $before_current = true;
  foreach ($timeline_steps as $key => $label) {
    $is_current     = $key === $current_step;
    $before_current = $before_current && !$is_current;
    $timeline[]     = [
      'title'   => $label,
      'text'    => $order[$key] === '' ? 'Pending' : $label_date($order[$key]),
      'done'    => $before_current,
      'icon'    => $is_current ? 'time-line' : '',
      'current' => $is_current,
    ];
  }
  // Ship To: the client's address from the Clients directory, as label lines. The district line is left out when it
  // repeats the city (Kuala Lumpur, Kuala Lumpur).
  $client          = $order_state['directory'][$client_id] ?? [];
  $address         = $client['address'] ?? null;
  $malaysia_states = require __DIR__ . '/../../../includes/malaysia-states.php';
  $ship_to         = $address === null ? [] : array_values(array_filter([
    $address['street'],
    $address['postcode'] . ' ' . $address['city'],
    implode(', ', array_filter([
      ($address['district'] ?? '') !== $address['city'] ? ($address['district'] ?? '') : '',
      $malaysia_states[$address['state']] ?? '',
    ], 'strlen')),
  ], 'strlen'));
  $ship_to_section = [
    'id'      => 'order-ship-to',
    'title'   => 'Ship To',
    'content' => static function () use ($order_state, $client_id, $client, $ship_to): void {
      if ($ship_to === []) {
        ?>
        <p class="order-ship-to-empty text-base leading-normal text-pretty
          color-muted">No delivery address recorded.</p>
        <?php
        return;
      }
      ?>
      <address class="order-ship-to grid gap-1 text-base not-italic color-default">
        <span class="order-ship-to-name font-medium color-strong">
          <?= e($order_state['clients'][$client_id]['name']); ?>
        </span>
        <?php foreach ($ship_to as $line): ?>
          <span class="order-ship-to-line"><?= e($line); ?></span>
        <?php endforeach; ?>
        <?php if (($client['phone'] ?? '') !== ''): ?>
          <a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $client['phone'])); ?>"
            class="order-ship-to-phone mt-2 tabular-nums color-strong underline-offset-4 hover:underline">
            <?= e($client['phone']); ?>
          </a>
        <?php endif; ?>
      </address>
      <?php
    },
  ];
  $shipment = [
    ['label' => 'Courier', 'value' => $order['courier']],
    ['label' => 'Tracking Number', 'value' => $order['tracking']],
  ];

  $delivery_flash              = $order_state['delivery_flash'];
  $order_delivery_confirmation = $order['delivery'] === 'shipped';
  $delivery_form               = null;
  if ($order['delivery'] !== 'delivered') {
    $ship     = $order['delivery'] === 'packing';
    $old      = $delivery_flash['old'] ?? [];
    $errors   = $delivery_flash['errors'] ?? [];
    $couriers = array_map(
      static fn (string $courier): array => ['value' => $courier, 'label' => $courier],
      $order_state['couriers'],
    );
    $delivery_form = [
      'id'       => 'order-delivery-update',
      'url'      => asset_url('dashboard/order/') . '?id=' . rawurlencode($order_id),
      'token'    => $order_state['delivery_token'],
      'action'   => $ship ? 'ship' : 'deliver',
      'date'     => [
        'label' => $ship ? 'Shipped Date' : 'Delivered Date',
        'value' => $old['date'] ?? $order_state['today'],
        'min'   => $ship ? $order['placed'] : $order['shipped'],
        'max'   => $order_state['today'],
        'error' => $errors['date'] ?? '',
      ],
      'courier'  => [
        'id'       => 'order-courier',
        'name'     => 'courier',
        'type'     => 'select',
        'label'    => 'Courier',
        'required' => true,
        'value'    => $old['courier'] ?? '',
        'options'  => array_merge([['value' => '', 'label' => 'Choose a courier']], $couriers),
        'error'    => $errors['courier'] ?? '',
      ],
      'tracking' => [
        'id'        => 'order-tracking',
        'name'      => 'tracking',
        'label'     => 'Tracking Number',
        'required'  => true,
        'maxlength' => 40,
        'value'     => $old['tracking'] ?? '',
        'error'     => $errors['tracking'] ?? '',
      ],
      'button'   => $ship
        ? [
          'label'   => 'Mark as Shipped',
          'element' => 'button',
          'type'    => 'submit',
          'color'   => 'primary',
          'name'    => 'delivery_action',
          'value'   => 'ship',
        ]
        : [
          'label'         => 'Mark as Delivered',
          'element'       => 'button',
          // Enter in the date field also opens confirmation. Only Confirm Delivery sends the action.
          'type'          => 'submit',
          'color'         => 'primary',
          'aria_controls' => 'order-confirm-delivery',
          'js_hook'       => 'js-component-modal-open',
        ],
    ];
  }

  $items = [];
  foreach ($order['items'] as $item) {
    $product_id = $item['product_id'];
    $rx_id      = $item['prescription_id'];
    $items[]    = $item + [
      'name'         => $order_state['products'][$product_id]['name'],
      'image'        => $order_state['products'][$product_id]['image'] ?? '',
      'href'         => asset_url('dashboard/product/') . '?id=' . rawurlencode($product_id),
      'prescription' => $rx_id === '' ? null : ($follow_ups['prescription_of'])($client_id, $product_id, $rx_id),
      'history'      => ($order_state['chain'])($order, $product_id),
    ];
  }

  $follow_ups_url = asset_url('dashboard/follow-ups/') . '?order=' . rawurlencode($order_id);
  $link_classes   = 'underline decoration-tone-300 underline-offset-4 wrap-anywhere hover:decoration-current '
    . 'focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-focus';

  $items_section = [
    'id'      => 'order-items',
    'title'   => 'Items',
    'content' => static function () use ($items, $label_total, $link_classes): void {
      ?>
      <ul class="order-items grid divide-y divide-line" role="list">
        <?php foreach ($items as $item): ?>
          <?php $rx = $item['prescription']; ?>
          <li class="order-item flex items-start gap-4 py-4 first:pt-0 last:pb-0">
            <?php component('thumbnail', [
              'size'  => '48',
              'src'   => $item['image'],
              'class' => 'order-thumbnail shrink-0',
            ]); ?>
            <div class="order-item-body grid flex-1 min-w-0 gap-1">
              <h4 class="order-product text-base font-medium color-strong">
                <a href="<?= e($item['href']); ?>" class="order-product-link <?= e($link_classes); ?>">
                  <?= e($item['name']); ?>
                </a>
              </h4>
              <?php component('facts', [
                'layout'    => 'inline',
                'text_size' => 'small',
                'items'     => [
                  ['label' => 'Quantity', 'value' => $item['qty']],
                  ['label' => 'Unit Price', 'value' => $label_total($item['price'])],
                ],
              ]); ?>
              <?php if ($item['prescription_id'] !== ''): ?>
                <div class="order-prescription flex flex-wrap items-center gap-2 text-base">
                  <?php if ($rx !== null): ?>
                    <a href="<?= e($rx['href']); ?>" class="order-prescription-link <?= e($link_classes); ?>">
                      <?= e($item['prescription_id']); ?> · <?= e($rx['assessment_id']); ?>
                    </a>
                    <?php component('badge', $rx['badge']); ?>
                  <?php else: ?>
                    <span class="order-prescription-id"><?= e($item['prescription_id']); ?></span>
                    <?php component('badge', ['label' => 'Record unavailable']); ?>
                  <?php endif; ?>
                </div>
              <?php endif; ?>
            </div>
          </li>
        <?php endforeach; ?>
      </ul>
      <?php
    },
  ];
  // Delivery: rendered in the panel header under the meta line, without a section title.
  $delivery_content = static function () use ($timeline, $shipment, $order, $delivery_form): void {
    ?>
    <div class="order-delivery grid gap-5">
      <div class="order-timeline py-10 rounded-control bg-surface-muted">
        <?php component('timeline', [
          'size'      => 'compact',
          'inline'    => true,
          'alignment' => 'center',
          'items'     => $timeline,
        ]); ?>
      </div>
      <?php if ($order['tracking'] !== ''): ?>
        <?php component('facts', ['items' => $shipment, 'class' => 'order-shipment-facts wrap-anywhere']); ?>
      <?php endif; ?>
      <?php if ($delivery_form !== null): ?>
        <?php $date = $delivery_form['date']; ?>
        <form id="<?= e($delivery_form['id']); ?>" action="<?= e($delivery_form['url']); ?>" method="post" novalidate
          class="order-update-form grid gap-4">
          <input type="hidden" name="token" value="<?= e($delivery_form['token']); ?>">
          <div class="order-update-fields grid gap-4 md:grid-cols-3">
            <?php if ($delivery_form['action'] === 'ship'): ?>
              <?php component('forms/field', $delivery_form['courier']); ?>
              <?php component('forms/field', $delivery_form['tracking']); ?>
            <?php endif; ?>
            <div class="field">
              <label for="order-delivery-date" class="field-label">
                <?= e($date['label']); ?> <span class="field-required">Required</span>
              </label>
              <input id="order-delivery-date" type="date" name="date" value="<?= e($date['value']); ?>"
                min="<?= e($date['min']); ?>" max="<?= e($date['max']); ?>" required
                <?= $date['error'] !== ''
                  ? 'aria-invalid="true" aria-describedby="order-delivery-date-error"'
                  : ''; ?>
                class="field-control field-input">
              <?php if ($date['error'] !== ''): ?>
                <p id="order-delivery-date-error" class="field-help field-error"><?= e($date['error']); ?></p>
              <?php endif; ?>
            </div>
          </div>
          <div class="order-update-actions grid gap-2">
            <?php if ($delivery_form['action'] === 'deliver'): ?>
              <p class="order-update-note text-base leading-normal
                color-muted">Opens the first follow-up for each item.</p>
            <?php endif; ?>
            <?php component('button', $delivery_form['button']); ?>
          </div>
        </form>
      <?php endif; ?>
    </div>
    <?php
  };
  $follow_ups_section = [
    'id'      => 'order-follow-ups',
    'title'   => 'Follow-ups',
    'content' => static function () use ($items, $fu_config, $label_date, $follow_ups_url): void {
      ?>
      <div class="order-chains grid gap-6">
        <?php foreach ($items as $item): ?>
          <section class="order-chain grid gap-3">
            <div class="order-chain-header flex flex-wrap items-center justify-between gap-2">
              <h4 class="order-chain-title text-base font-medium color-strong"><?= e($item['name']); ?></h4>
              <?php if ($item['history'] !== []): ?>
                <?php component('button', [
                  'label' => 'Open in Follow-ups',
                  'href'  => $follow_ups_url,
                  'color' => 'default',
                  'size'  => 'small',
                ]); ?>
              <?php endif; ?>
            </div>
            <?php if ($item['history'] === []): ?>
              <p class="order-chain-empty text-base color-muted">No follow-ups yet.</p>
            <?php else: ?>
              <ol class="order-attempts grid divide-y divide-line">
                <?php foreach ($item['history'] as $attempt): ?>
                  <?php
                  $recorded  = $attempt['outcome'] !== '';
                  $is_refill = $attempt['request'] === 'refill';
                  $outcome   = $fu_config['outcomes'][$attempt['outcome']] ?? [];
                  $label     = $attempt['team'] === 'doctor' ? ($outcome['doctor_label'] ?? $outcome['label'] ?? '')
                    : ($outcome['label'] ?? '');
                  if ($is_refill && $attempt['outcome'] === 'ok') {
                    $label = $fu_config['approval']['approved']['label'];
                  } elseif (!$recorded) {
                    $label = $is_refill ? $fu_config['approval']['pending']['label'] : 'Pending';
                  }
                  ?>
                  <li class="order-attempt py-4 first:pt-0 last:pb-0">
                    <?php component('facts', [
                      'layout'  => 'grid',
                      'columns' => 3,
                      'items'   => [
                        ['label' => 'Attempt', 'value' => $attempt['attempt']],
                        ['label' => 'Team', 'value' => $fu_config['teams'][$attempt['team']]['label']],
                        ['label' => 'Outcome', 'value' => $label],
                        ['label' => 'Refill', 'value' => $fu_config['refills'][$attempt['refill']] ?? '—'],
                        ['label' => 'Done By', 'value' => $attempt['done_by'] ?: '—'],
                        [
                          'label' => $recorded ? 'Recorded' : 'Due',
                          'value' => $label_date($recorded ? $attempt['done_on'] : $attempt['due']),
                        ],
                      ],
                    ]); ?>
                    <?php if ($attempt['note'] !== ''): ?>
                      <p class="order-attempt-label mt-4 text-base color-muted">Note</p>
                      <p class="order-attempt-note mt-1 text-base leading-normal color-strong whitespace-pre-line
                        wrap-anywhere">
                        <?= e($attempt['note']); ?>
                      </p>
                    <?php endif; ?>
                  </li>
                <?php endforeach; ?>
              </ol>
            <?php endif; ?>
          </section>
        <?php endforeach; ?>
      </div>
      <?php
    },
  ];
  // Section rows: a row of two sits side by side from md with a vertical divider.
  $order_rows = [
    [$ship_to_section, $items_section],
    [$follow_ups_section],
  ];
}
?>
<section class="section-order grid min-w-0 divide-y divide-line" aria-labelledby="order-title">
  <header class="order-header grid min-w-0 gap-5 p-5">
    <div class="order-heading grid gap-1">
      <h1 id="order-title" class="order-title text-2xl font-semibold color-strong leading-7 wrap-anywhere">
        <?= e($order_heading); ?>
      </h1>
      <?php if ($order === null): ?>
        <p class="order-meta leading-5 color-muted mt-1">Return to Orders and select another order.</p>
      <?php else: ?>
        <p class="order-meta leading-5 color-muted mt-1">
          <?php foreach ($order_meta as $index => $meta): ?>
            <?php if ($index > 0): ?><span aria-hidden="true"> · </span><?php endif; ?>
            <span class="order-meta-item"><?= e($meta['label']); ?>:
              <?php if (($meta['href'] ?? '') !== ''): ?>
                <a href="<?= e($meta['href']); ?>" class="order-meta-link color-strong <?= e($link_classes); ?>">
                  <?= e($meta['value']); ?></a>
              <?php else: ?>
                <span class="tabular-nums color-strong"><?= e($meta['value']); ?></span>
              <?php endif; ?>
            </span>
          <?php endforeach; ?>
        </p>
      <?php endif; ?>
    </div>
    <?php if ($order !== null): ?>
      <?php $delivery_content(); ?>
    <?php endif; ?>
  </header>
  <?php if ($order !== null): ?>
    <?php if ($delivery_flash !== null): ?>
      <div class="order-flash p-5"><?php component('alert', $delivery_flash); ?></div>
    <?php endif; ?>
    <div class="order-content grid min-w-0 divide-y divide-line">
      <?php foreach ($order_rows as $row): ?>
        <div class="order-row grid min-w-0 divide-y divide-line
          <?= count($row) > 1 ? 'md:grid-cols-2 md:divide-y-0 md:divide-x' : ''; ?>">
          <?php foreach ($row as $section): ?>
            <section id="<?= e($section['id']); ?>" class="order-section grid content-start min-w-0 gap-4 p-5"
              aria-labelledby="<?= e($section['id']); ?>-title">
              <h3 id="<?= e($section['id']); ?>-title"
                class="order-section-title text-base font-semibold color-strong">
                <?= e($section['title']); ?>
              </h3>
              <?php $section['content'](); ?>
            </section>
          <?php endforeach; ?>
        </div>
      <?php endforeach; ?>
    </div>
    <?php if ($order_delivery_confirmation): ?>
      <?php component('modal', [
        'id'      => 'order-confirm-delivery',
        'title'   => 'Mark ' . $order_id . ' as delivered?',
        'content' => static function (): void {
          ?>
          <p class="order-confirm-note leading-normal">This delivery update cannot be undone.</p>
          <?php
        },
        'actions' => static function () use ($delivery_form): void {
          component('button', [
            'label'   => 'Cancel',
            'element' => 'button',
            'color'   => 'default',
            'js_hook' => 'js-component-modal-close',
          ]);
          component('button', [
            'label'   => 'Confirm Delivery',
            'element' => 'button',
            'type'    => 'submit',
            'color'   => 'primary',
            'form'    => $delivery_form['id'],
            'name'    => 'delivery_action',
            'value'   => 'deliver',
          ]);
        },
      ]); ?>
    <?php endif; ?>
  <?php endif; ?>
</section>
