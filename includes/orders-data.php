<?php

/**
 * Data: Orders (demo)
 * Purpose: Order and delivery snapshots for dashboard operations.
 * Structure: Order rows hold day offsets, a delivery status and one or more item snapshots in RM.
 *            Cycle belongs to each product. Follow-up attempts live in the follow-ups session.
 */

// Single-item delivered orders: ID, client, product, unit price, delivery offset, and optional cycle and Rx.
$delivered_orders = [
  ['RR-09980', 'PT-2001', 'PRD-006', 128, -83, 1, 'RX-2948'],
  ['RR-10240', 'PT-2001', 'PRD-006', 128, -53, 2, 'RX-2948'],
  ['RR-10477', 'PT-1003', 'PRD-007', 148, -32, 1, 'RX-2946'],
  ['RR-10490', 'PT-1004', 'PRD-008', 108, -24, 2, 'RX-2947'],
  ['RR-10388', 'PT-1005', 'PRD-006', 128, -28, 1, 'RX-2990'],
  ['RR-10512', 'PT-1005', 'PRD-004', 98, -19],
  ['RR-10601', 'PT-1006', 'PRD-001', 68, -35],
  ['RR-10602', 'PT-1007', 'PRD-003', 72, -27],
  ['RR-10603', 'PT-1008', 'PRD-004', 98, -26],
  ['RR-10604', 'PT-1009', 'PRD-005', 118, -24],
  ['RR-10605', 'PT-1010', 'PRD-002', 78, -25],
  ['RR-10606', 'PT-1011', 'PRD-009', 88, -23],
  ['RR-10607', 'PT-1012', 'PRD-010', 85, -23],
  ['RR-10608', 'PT-1013', 'PRD-011', 65, -23],
  ['RR-10609', 'PT-1014', 'PRD-004', 98, -23],
  ['RR-10610', 'PT-1015', 'PRD-002', 78, -22],
  ['RR-10611', 'PT-1006', 'PRD-003', 72, -21],
  ['RR-10612', 'PT-1007', 'PRD-001', 68, -27],
  ['RR-10613', 'PT-1008', 'PRD-005', 118, -18],
  ['RR-10614', 'PT-1009', 'PRD-009', 88, -24],
  ['RR-10615', 'PT-1011', 'PRD-012', 92, -36],
  ['RR-10616', 'PT-1012', 'PRD-001', 68, -38],
  ['RR-10617', 'PT-1013', 'PRD-003', 72, -27],
  ['RR-10621', 'PT-1001', 'PRD-004', 98, -17],
  ['RR-10622', 'PT-1002', 'PRD-010', 85, -16],
  ['RR-10623', 'PT-1003', 'PRD-001', 68, -15],
  ['RR-10624', 'PT-1004', 'PRD-011', 65, -15],
  ['RR-10625', 'PT-1010', 'PRD-005', 118, -14],
  ['RR-10626', 'PT-1014', 'PRD-002', 78, -13],
  ['RR-10627', 'PT-1015', 'PRD-009', 88, -12],
  ['RR-10628', 'PT-1006', 'PRD-012', 92, -11],
  ['RR-10629', 'PT-1008', 'PRD-003', 72, -10],
  ['RR-10630', 'PT-1011', 'PRD-001', 68, -9],
  ['RR-10631', 'PT-1012', 'PRD-004', 98, -8],
  ['RR-10632', 'PT-1009', 'PRD-010', 85, -7],
];

// Open shop orders: ID, client, items [product, unit price, qty], placed offset, delivery status, and for
// shipped orders the courier and tracking number.
$open_orders = [
  ['RR-10633', 'PT-1013', [['PRD-002', 78, 1], ['PRD-011', 65, 1]], -5, 'shipped', 'J&T Express', 'JT6012310633'],
  ['RR-10634', 'PT-1005', [['PRD-009', 88, 2]], -5, 'shipped', 'Pos Laju', 'PL608771634MY'],
  ['RR-10635', 'PT-1001', [['PRD-012', 92, 1]], -4, 'shipped', 'J&T Express', 'JT6012310635'],
  ['RR-10636', 'PT-1015', [['PRD-001', 68, 1], ['PRD-003', 72, 1]], -4, 'shipped', 'Pos Laju', 'PL608771636MY'],
  ['RR-10637', 'PT-1004', [['PRD-005', 118, 1]], -3, 'shipped', 'J&T Express', 'JT6012310637'],
  ['RR-10638', 'PT-1010', [['PRD-004', 98, 1]], -3, 'shipped', 'Pos Laju', 'PL608771638MY'],
  ['RR-10639', 'PT-1003', [['PRD-010', 85, 1], ['PRD-002', 78, 1]], -2, 'packing'],
  ['RR-10640', 'PT-1012', [['PRD-011', 65, 3]], -1, 'packing'],
  ['RR-10641', 'PT-1006', [['PRD-009', 88, 1]], -1, 'packing'],
  ['RR-10642', 'PT-1014', [['PRD-003', 72, 1], ['PRD-012', 92, 1]], 0, 'packing'],
  ['RR-10643', 'PT-1008', [['PRD-001', 68, 2]], 0, 'packing'],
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
    'items'     => array_map(static fn (array $line): array => $item($line[0], $line[1], $line[2]), $items),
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
    'id'        => 'RR-10531',
    'client_id' => 'PT-2001',
    'items'     => [$item('PRD-006', 128, 1, 3, 'RX-2948'), $item('PRD-002', 78)],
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
    'id'        => 'RR-10618',
    'client_id' => 'PT-1002',
    'items'     => [$item('PRD-003', 72, 2)],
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
    'id'        => 'RR-10619',
    'client_id' => 'PT-1007',
    'items'     => [$item('PRD-002', 78), $item('PRD-005', 118)],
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
    'id'        => 'RR-10620',
    'client_id' => 'PT-1001',
    'items'     => [$item('PRD-009', 88)],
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
