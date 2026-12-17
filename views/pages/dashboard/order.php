<?php

$page_title   = 'Order Details';
$page_current = 'orders';
$order_id     = is_string($_GET['id'] ?? null) ? $_GET['id'] : '';
$order_state  = (static fn (string $orders_detail_id): array =>
  require __DIR__ . '/../../../includes/orders-state.php')($order_id);
$order        = $order_state['orders'][$order_id] ?? null;

if ($order === null) {
  http_response_code(404);
}

$page_header = [
  'title'       => $order['id'] ?? 'Order Not Found',
  'title_id'    => 'order-title',
  'description' => $order === null ? 'Return to Orders and select another order.' : '',
  'actions'     => [
    ['label' => 'Back to Orders', 'href' => asset_url('dashboard/orders/'), 'color' => 'default'],
  ],
];
// App layout: the back link sits in the trail above the heading instead of a header button.
$page_back    = ['label' => 'Back to Orders', 'href' => asset_url('dashboard/orders/')];
$page_actions = [];

if ($order !== null) {
  $client_id   = $order['client_id'];
  $label_date  = $order_state['label_date'];
  $label_total = $order_state['label_total'];
  $follow_ups  = ($order_state['follow_ups'])();
  $fu_config   = $follow_ups['config'];
  $delivery    = $order_state['delivery_badges'][$order['delivery']];
  $sources     = ['shop' => 'Shop', 'care_plan' => 'Care Plan', 'refill' => 'Refill'];
  $summary     = [
    [
      'label' => 'Client',
      'value' => $order_state['clients'][$client_id]['name'],
      'href'  => isset($order_state['directory'][$client_id]) ? client_url($client_id) : '',
    ],
    ['label' => 'Placed', 'value' => $label_date($order['placed'])],
    ['label' => 'Total', 'value' => $label_total($order_state['totals'][$order_id])],
    ['label' => 'Source', 'value' => $sources[$order['source']]],
  ];

  $timeline = [];
  foreach (['placed' => 'Placed', 'packing' => 'Packing', 'shipped' => 'Shipped', 'delivered' => 'Delivered']
    as $key => $label) {
    $timeline[] = [
      'title' => $label,
      'text'  => $order[$key] === '' ? 'Pending' : $label_date($order[$key]),
      'done'  => $order[$key] !== '',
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
  $ship_to_card    = [
    'title'   => 'Ship To',
    'content' => static function () use ($order_state, $client_id, $client, $ship_to): void {
      if ($ship_to === []) {
        ?>
        <p class="order-ship-to-empty text-base text-pretty color-muted">No delivery address recorded.</p>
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
      'href'         => asset_url('dashboard/product/') . '?id=' . rawurlencode($product_id),
      'prescription' => $rx_id === '' ? null : ($follow_ups['prescription_of'])($client_id, $product_id, $rx_id),
      'history'      => ($order_state['chain'])($order, $product_id),
    ];
  }

  $follow_ups_url = asset_url('dashboard/follow-ups/') . '?order=' . rawurlencode($order_id);
  $link_classes   = 'underline decoration-tone-300 underline-offset-4 wrap-anywhere hover:decoration-current '
    . 'focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-800';

  $summary_card = [
    'title'   => 'Summary',
    'content' => static function () use ($summary): void {
      component('facts', ['items' => $summary]);
    },
  ];
  $items_card = [
    'title'   => 'Items',
    'content' => static function () use ($items, $label_total, $link_classes): void {
      ?>
      <ul class="order-items grid divide-y divide-tone-200" role="list">
        <?php foreach ($items as $item): ?>
          <?php $rx = $item['prescription']; ?>
          <li class="order-item grid gap-3 py-4 first:pt-0 last:pb-0">
            <h4 class="order-product text-base font-medium color-strong">
              <a href="<?= e($item['href']); ?>" class="order-product-link <?= e($link_classes); ?>">
                <?= e($item['name']); ?>
              </a>
            </h4>
            <?php component('facts', [
              'layout' => 'inline',
              'items'  => [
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
          </li>
        <?php endforeach; ?>
      </ul>
      <?php
    },
  ];
  $delivery_card = [
    'title'   => 'Delivery Timeline',
    'content' => static function () use ($delivery, $timeline, $shipment, $order, $delivery_form): void {
      ?>
      <div class="order-delivery grid gap-5">
        <div class="order-delivery-status"><?php component('badge', $delivery); ?></div>
        <?php component('timeline', ['size' => 'compact', 'items' => $timeline]); ?>
        <?php if ($order['tracking'] !== ''): ?>
          <?php component('facts', ['items' => $shipment, 'class' => 'order-shipment-facts wrap-anywhere']); ?>
        <?php endif; ?>
        <?php if ($delivery_form !== null): ?>
          <?php $date = $delivery_form['date']; ?>
          <form id="<?= e($delivery_form['id']); ?>" action="<?= e($delivery_form['url']); ?>" method="post" novalidate
            class="order-update-form grid gap-4 pt-4 border-t border-tone-200">
            <input type="hidden" name="token" value="<?= e($delivery_form['token']); ?>">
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
                <?= $date['error'] !== '' ? 'aria-invalid="true" aria-describedby="order-delivery-date-error"' : ''; ?>
                class="field-control field-input">
              <?php if ($date['error'] !== ''): ?>
                <p id="order-delivery-date-error" class="field-help field-error"><?= e($date['error']); ?></p>
              <?php endif; ?>
            </div>
            <div class="order-update-actions grid gap-2">
              <?php if ($delivery_form['action'] === 'deliver'): ?>
                <p class="order-update-note text-base color-muted">Opens the first follow-up for each item.</p>
              <?php endif; ?>
              <?php component('button', $delivery_form['button']); ?>
            </div>
          </form>
        <?php endif; ?>
      </div>
      <?php
    },
  ];
  $follow_ups_card = [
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
              <ol class="order-attempts grid divide-y divide-tone-200">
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
                      <p class="order-attempt-note mt-1 text-base color-strong whitespace-pre-line wrap-anywhere">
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
}
?>
<section class="section-order" aria-labelledby="order-title">
  <?php if ($order !== null): ?>
    <?php if ($delivery_flash !== null): ?>
      <?php component('alert', $delivery_flash); ?>
    <?php endif; ?>
    <div class="order-layout grid min-w-0 items-start gap-6 mt-10 xl:grid-cols-3">
      <div class="order-content grid min-w-0 gap-6 xl:col-span-2">
        <?php component('card', $summary_card); ?>
        <?php component('card', $items_card); ?>
        <?php component('card', $follow_ups_card); ?>
      </div>
      <aside class="order-shipment grid min-w-0 gap-6" aria-label="Delivery">
        <?php component('card', $ship_to_card); ?>
        <?php component('card', $delivery_card); ?>
      </aside>
    </div>
    <?php if ($order_delivery_confirmation): ?>
      <?php component('modal', [
        'id'      => 'order-confirm-delivery',
        'title'   => 'Mark ' . $order_id . ' as delivered?',
        'content' => static function (): void {
          ?>
          <p class="order-confirm-note">This delivery update cannot be undone.</p>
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
