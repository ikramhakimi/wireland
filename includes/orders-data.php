<?php

/**
 * Data: Orders (demo)
 * Purpose: Order and delivery snapshots for dashboard operations.
 * Structure: Order rows hold day offsets, a delivery status and one or more item snapshots in RM.
 *            Cycle belongs to each product. Follow-up attempts live in the follow-ups session.
 */

// Single-item delivered orders: ID, patient, product, unit price, delivery offset, and optional cycle and Rx.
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
  [$id, $patient_id, $product_id, $price, $delivered] = $row;
  $cycle = $row[5] ?? 1;
  $rx    = $row[6] ?? '';

  $orders[] = [
    'id'         => $id,
    'patient_id' => $patient_id,
    'items'      => [$item($product_id, $price, 1, $cycle, $rx)],
    'placed'     => $delivered - 2,
    'packing'    => $delivered - 2,
    'shipped'    => $delivered - 1,
    'delivered'  => $delivered,
    'delivery'   => 'delivered',
    'courier'    => 'J&T Express',
    'tracking'   => 'JT60123' . substr($id, 3),
    'source'     => $cycle > 1 ? 'refill' : ($rx !== '' ? 'care_plan' : 'shop'),
  ];
}

return array_merge($orders, [
  // The shampoo arrived first. The order is delivered when the last item arrives.
  [
    'id'         => 'RR-10531',
    'patient_id' => 'PT-2001',
    'items'      => [$item('PRD-006', 128, 1, 3, 'RX-2948'), $item('PRD-002', 78)],
    'placed'     => -27,
    'packing'    => -27,
    'shipped'    => -26,
    'delivered'  => -23,
    'delivery'   => 'delivered',
    'courier'    => 'J&T Express',
    'tracking'   => 'JT6012349876',
    'source'     => 'refill',
  ],
  [
    'id'         => 'RR-10618',
    'patient_id' => 'PT-1002',
    'items'      => [$item('PRD-003', 72, 2)],
    'placed'     => 0,
    'packing'    => 0,
    'shipped'    => '',
    'delivered'  => '',
    'delivery'   => 'packing',
    'courier'    => '',
    'tracking'   => '',
    'source'     => 'shop',
  ],
  [
    'id'         => 'RR-10619',
    'patient_id' => 'PT-1007',
    'items'      => [$item('PRD-002', 78), $item('PRD-005', 118)],
    'placed'     => -2,
    'packing'    => -2,
    'shipped'    => -1,
    'delivered'  => '',
    'delivery'   => 'shipped',
    'courier'    => 'Pos Laju',
    'tracking'   => 'PL608771232MY',
    'source'     => 'shop',
  ],
  [
    'id'         => 'RR-10620',
    'patient_id' => 'PT-1001',
    'items'      => [$item('PRD-009', 88)],
    'placed'     => -1,
    'packing'    => -1,
    'shipped'    => '',
    'delivered'  => '',
    'delivery'   => 'packing',
    'courier'    => '',
    'tracking'   => '',
    'source'     => 'shop',
  ],
]);
