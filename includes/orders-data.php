<?php

/**
 * Data: Orders (demo)
 * Purpose: Order and delivery snapshots for dashboard operations.
 * Structure: Order rows hold day offsets, a delivery status and one or more item snapshots in RM.
 *            Cycle belongs to each product. Follow-up attempts live in the follow-ups session.
 */

// Single-item delivered orders: ID, client, product, unit price, delivery offset, and optional cycle and Rx.
// Every Rx order links the prescription it was placed on (includes/assessments-data.php and
// includes/workflow-assessments-demo.php); the prescription's used count is the number of its orders.
$delivered_orders = [
  ['OD-08410', 'CL-1101', 'PR-006', 128, -245, 1, 'RX-3100'],
  ['OD-08720', 'CL-1101', 'PR-006', 128, -215, 2, 'RX-3100'],
  ['OD-09870', 'CL-1006', 'PR-006', 128, -95, 1, 'RX-2992'],
  ['OD-10120', 'CL-1006', 'PR-006', 128, -65, 2, 'RX-2992'],
  ['OD-10420', 'CL-1006', 'PR-006', 128, -35, 3, 'RX-2992'],
  ['OD-10180', 'CL-1004', 'PR-008', 108, -54, 1, 'RX-3002'],
  ['OD-09980', 'CL-2001', 'PR-006', 128, -83, 1, 'RX-2950'],
  ['OD-10240', 'CL-2001', 'PR-006', 128, -53, 2, 'RX-2950'],
  ['OD-10477', 'CL-1003', 'PR-007', 148, -32, 1, 'RX-2946'],
  ['OD-10490', 'CL-1004', 'PR-008', 108, -24, 2, 'RX-3002'],
  ['OD-10388', 'CL-1005', 'PR-006', 128, -28, 1, 'RX-2990'],
  ['OD-10512', 'CL-1005', 'PR-004', 98, -19],
  ['OD-10601', 'CL-1006', 'PR-001', 68, -35],
  ['OD-10602', 'CL-1007', 'PR-003', 72, -27],
  ['OD-10603', 'CL-1008', 'PR-004', 98, -26],
  ['OD-10604', 'CL-1009', 'PR-005', 118, -24],
  ['OD-10605', 'CL-1010', 'PR-002', 78, -25],
  ['OD-10606', 'CL-1011', 'PR-009', 88, -23],
  ['OD-10607', 'CL-1012', 'PR-010', 85, -23],
  ['OD-10608', 'CL-1013', 'PR-011', 65, -23],
  ['OD-10609', 'CL-1014', 'PR-004', 98, -23],
  ['OD-10610', 'CL-1015', 'PR-002', 78, -22],
  ['OD-10611', 'CL-1006', 'PR-003', 72, -21],
  ['OD-10612', 'CL-1007', 'PR-001', 68, -27],
  ['OD-10613', 'CL-1008', 'PR-005', 118, -18],
  ['OD-10614', 'CL-1009', 'PR-009', 88, -24],
  ['OD-10615', 'CL-1011', 'PR-012', 92, -36],
  ['OD-10616', 'CL-1012', 'PR-001', 68, -38],
  ['OD-10617', 'CL-1013', 'PR-003', 72, -27],
  ['OD-10621', 'CL-1001', 'PR-004', 98, -17],
  ['OD-10622', 'CL-1002', 'PR-010', 85, -16],
  ['OD-10623', 'CL-1003', 'PR-001', 68, -15],
  ['OD-10624', 'CL-1004', 'PR-011', 65, -15],
  ['OD-10625', 'CL-1010', 'PR-005', 118, -14],
  ['OD-10626', 'CL-1014', 'PR-002', 78, -13],
  ['OD-10627', 'CL-1015', 'PR-009', 88, -12],
  ['OD-10628', 'CL-1006', 'PR-012', 92, -11],
  ['OD-10629', 'CL-1008', 'PR-003', 72, -10],
  ['OD-10630', 'CL-1011', 'PR-001', 68, -9],
  ['OD-10631', 'CL-1012', 'PR-004', 98, -8],
  ['OD-10632', 'CL-1009', 'PR-010', 85, -7],
];

// Open shop orders: ID, client, items [product, unit price, qty, optional cycle], placed offset, delivery status,
// and for shipped orders the courier and tracking number.
$open_orders = [
  ['OD-10633', 'CL-1013', [['PR-002', 78, 1], ['PR-011', 65, 1, 2]], -5, 'shipped', 'J&T Express', 'JT6012310633'],
  ['OD-10634', 'CL-1005', [['PR-009', 88, 2]], -5, 'shipped', 'Pos Laju', 'PL608771634MY'],
  ['OD-10635', 'CL-1001', [['PR-012', 92, 1]], -4, 'shipped', 'J&T Express', 'JT6012310635'],
  ['OD-10636', 'CL-1015', [['PR-001', 68, 1], ['PR-003', 72, 1]], -4, 'shipped', 'Pos Laju', 'PL608771636MY'],
  ['OD-10637', 'CL-1004', [['PR-005', 118, 1]], -3, 'shipped', 'J&T Express', 'JT6012310637'],
  ['OD-10638', 'CL-1010', [['PR-004', 98, 1]], -3, 'shipped', 'Pos Laju', 'PL608771638MY'],
  ['OD-10639', 'CL-1003', [['PR-010', 85, 1], ['PR-002', 78, 1]], -2, 'packing'],
  ['OD-10640', 'CL-1012', [['PR-011', 65, 3]], -1, 'packing'],
  ['OD-10641', 'CL-1006', [['PR-009', 88, 1]], -1, 'packing'],
  ['OD-10642', 'CL-1014', [['PR-003', 72, 1], ['PR-012', 92, 1]], 0, 'packing'],
  ['OD-10643', 'CL-1008', [['PR-001', 68, 2]], 0, 'packing'],
];

$item = static fn (string $product_id, int $price, int $qty = 1, int $cycle = 1, string $rx = ''): array => [
  'product_id'      => $product_id,
  'qty'             => $qty,
  'price'           => $price,
  'prescription_id' => $rx,
  'cycle'           => $cycle,
];

$orders = [];
foreach ($delivered_orders as $row) {
  [$id, $client_id, $product_id, $price, $delivered] = $row;
  $cycle = $row[5] ?? 1;
  $rx    = $row[6] ?? '';

  $orders[] = [
    'id'        => $id,
    'client_id' => $client_id,
    'items'     => [$item($product_id, $price, 1, $cycle, $rx)],
    'placed'    => $delivered - 2,
    'packing'   => $delivered - 2,
    'shipped'   => $delivered - 1,
    'delivered' => $delivered,
    'delivery'  => 'delivered',
    'courier'   => 'J&T Express',
    'tracking'  => 'JT60123' . substr($id, 3),
    'source'    => $cycle > 1 ? 'refill' : ($rx !== '' ? 'care_plan' : 'shop'),
  ];
}

foreach ($open_orders as $row) {
  [$id, $client_id, $items, $placed, $delivery] = $row;
  $shipped = $delivery === 'shipped';

  $orders[] = [
    'id'        => $id,
    'client_id' => $client_id,
    'items'     => array_map(
      static fn (array $line): array => $item($line[0], $line[1], $line[2], $line[3] ?? 1),
      $items,
    ),
    'placed'    => $placed,
    'packing'   => $placed,
    'shipped'   => $shipped ? $placed + 1 : '',
    'delivered' => '',
    'delivery'  => $delivery,
    'courier'   => $row[5] ?? '',
    'tracking'  => $row[6] ?? '',
    'source'    => 'shop',
  ];
}

return array_merge($orders, [
  // The shampoo arrived first. The order is delivered when the last item arrives.
  [
    'id'        => 'OD-10531',
    'client_id' => 'CL-2001',
    'items'     => [$item('PR-006', 128, 1, 3, 'RX-2950'), $item('PR-002', 78)],
    'placed'    => -27,
    'packing'   => -27,
    'shipped'   => -26,
    'delivered' => -23,
    'delivery'  => 'delivered',
    'courier'   => 'J&T Express',
    'tracking'  => 'JT6012349876',
    'source'    => 'refill',
  ],
  [
    'id'        => 'OD-10618',
    'client_id' => 'CL-1002',
    'items'     => [$item('PR-003', 72, 2)],
    'placed'    => 0,
    'packing'   => 0,
    'shipped'   => '',
    'delivered' => '',
    'delivery'  => 'packing',
    'courier'   => '',
    'tracking'  => '',
    'source'    => 'shop',
  ],
  [
    'id'        => 'OD-10619',
    'client_id' => 'CL-1007',
    'items'     => [$item('PR-002', 78), $item('PR-005', 118)],
    'placed'    => -2,
    'packing'   => -2,
    'shipped'   => -1,
    'delivered' => '',
    'delivery'  => 'shipped',
    'courier'   => 'Pos Laju',
    'tracking'  => 'PL608771232MY',
    'source'    => 'shop',
  ],
  [
    'id'        => 'OD-10620',
    'client_id' => 'CL-1001',
    'items'     => [$item('PR-009', 88)],
    'placed'    => -1,
    'packing'   => -1,
    'shipped'   => '',
    'delivered' => '',
    'delivery'  => 'packing',
    'courier'   => '',
    'tracking'  => '',
    'source'    => 'shop',
  ],
]);
