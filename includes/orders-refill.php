<?php

if (!function_exists('order_build_refill')) {
  /** Build a Packing order from a completed follow-up with a refill decision. */
  function order_build_refill(
    array $orders,
    array $record,
    array $product,
    string $prescription_id,
    string $today
  ): array {
    $highest = 0;
    foreach ($orders as $order) {
      $highest = max($highest, (int) substr($order['id'], 3));
    }

    return [
      'id'         => sprintf('RR-%05d', $highest + 1),
      'patient_id' => $record['patient_id'],
      'items'      => [[
        'product_id'      => $record['product_id'],
        'qty'             => 1,
        'price'           => $product['price'],
        'prescription_id' => $prescription_id,
        'cycle'           => $record['cycle'] + 1,
      ]],
      'placed'     => $today,
      'packing'    => $today,
      'shipped'    => '',
      'delivered'  => '',
      'courier'    => '',
      'tracking'   => '',
      'delivery'   => 'packing',
      'source'     => 'refill',
    ];
  }
}
