<?php

/**
 * Helper: Live patient summary
 * Purpose: Patient values read from the stage states instead of the directory seed, so the Patients list and
 *          drawer, the patient page and the Doctors pages agree with the queues.
 * Structure: loads the assessments, orders and follow-ups states once (read only) and returns
 *            callable(string $patient_id): array. Require it in its own scope.
 * Data: assessment (Pending Review | Reviewed | Not Submitted, mapping in docs/flow-assessment.md), assessment_detail
 *       (status · ID · submitted), treatment, reviewing_doctor (claiming doctor of the latest assessment, '' when
 *       unclaimed), next_follow_up (Y-m-d of the earliest open follow-up, or null), follow_up_status (Overdue | Due |
 *       Upcoming | Not Scheduled), progress, purchase, purchase_date, purchase_total, purchase_status.
 */

$live_assessments = (static fn (bool $assessment_read_only): array => require __DIR__ . '/assessments-state.php')(true);
$live_orders      = (static fn (bool $orders_read_only): array => require __DIR__ . '/orders-state.php')(true);
$live_follow_ups  = ($live_orders['follow_ups'])();
$live_row_item    = (static fn (array $follow_ups) => require __DIR__ . '/follow-up-item.php')($live_follow_ups);

return static function (string $patient_id) use (
  $live_assessments,
  $live_orders,
  $live_follow_ups,
  $live_row_item
): array {
  $config       = $live_assessments['config'];
  $today        = $live_follow_ups['today'];
  $product_name = static fn (string $id): string => $live_assessments['products'][$id]['name'] ?? $id;
  $rx_status    = static fn (array $record): string => assessment_prescription_status(
    $record['prescription'],
    $live_assessments['today'],
  );
  $directory_status = [
    'new'          => 'Pending Review',
    'in_review'    => 'Pending Review',
    'awaiting'     => 'Pending Review',
    'reviewed'     => 'Reviewed',
    'not_suitable' => 'Reviewed',
  ];

  // Assessments: the latest one, and the treatment it gave (a prescription that can still be ordered, else the
  // latest reviewed care plan).
  $own = array_values(array_filter(
    $live_assessments['records'],
    static fn (array $record): bool => $record['patient_id'] === $patient_id,
  ));
  usort($own, static fn (array $a, array $b): int => strcmp($b['submitted'], $a['submitted']));

  $latest  = $own[0] ?? null;
  $current = array_values(array_filter(
    $own,
    static fn (array $record): bool => ($record['prescription'] ?? null) !== null
      && in_array($rx_status($record), ['ready', 'active'], true),
  ))[0] ?? null;
  $planned = array_values(array_filter(
    $own,
    static fn (array $record): bool => $record['status'] === 'reviewed',
  ))[0] ?? null;

  if ($current !== null) {
    $treatment = implode(' · ', [
      implode(', ', array_map(
        static fn (array $item): string => $product_name($item['product_id']),
        $current['prescription']['items'],
      )),
      $current['prescription']['id'],
      $config['prescription']['statuses'][$rx_status($current)]['label'],
    ]);
  } elseif ($planned !== null) {
    $treatment = assessment_plan_label($planned, $config) . ' · ' . $planned['id'];
  } else {
    $treatment = 'No treatment recorded';
  }

  // Follow-ups: the earliest open record (always the current record of its chain) and the latest outcome.
  $records  = array_filter(
    $live_follow_ups['records'],
    static fn (array $record): bool => $record['patient_id'] === $patient_id,
  );
  $open     = array_filter($records, static fn (array $record): bool => $record['outcome'] === '');
  $recorded = array_filter($records, static fn (array $record): bool => $record['outcome'] !== '');
  usort($open, static fn (array $a, array $b): int => [$a['due'], $a['id']] <=> [$b['due'], $b['id']]);
  usort($recorded, static fn (array $a, array $b): int => [$b['done_on'], $b['id']] <=> [$a['done_on'], $a['id']]);

  $next      = $open[0] ?? null;
  $last      = $recorded[0] ?? null;
  $last_item = $last !== null ? $live_row_item($last) : null;

  // Orders: the newest order.
  $order      = array_values($live_orders['by_patient'][$patient_id] ?? [])[0] ?? null;
  $item_names = static fn (array $order): string => implode(', ', array_map(
    static fn (array $item): string => $live_orders['products'][$item['product_id']]['name'] ?? $item['product_id'],
    $order['items'],
  ));

  return [
    'assessment'        => $latest === null ? 'Not Submitted' : $directory_status[$latest['status']],
    'assessment_detail' => $latest === null ? 'Not Submitted' : implode(' · ', [
      $config['statuses'][$latest['status']]['label'],
      $latest['id'],
      'Submitted ' . assessment_label_date($latest['submitted']),
    ]),
    'treatment'         => $treatment,
    'reviewing_doctor'  => $live_assessments['doctors'][$latest['doctor'] ?? '']['name'] ?? '',
    'next_follow_up'    => $next !== null ? $next['due'] : null,
    'follow_up_status'  => $next === null ? 'Not Scheduled'
      : ($next['due'] < $today ? 'Overdue' : ($next['due'] === $today ? 'Due' : 'Upcoming')),
    'progress'          => $last_item === null ? 'No follow-up recorded yet.' : implode(' · ', [
      $last_item['outcome']['label'],
      $last_item['product']['name'],
      follow_up_label_date($last['done_on']),
    ]),
    'purchase'          => $order !== null ? $item_names($order) : 'No orders yet',
    'purchase_date'     => $order !== null ? ($live_orders['label_date'])($order['placed']) : '',
    'purchase_total'    => $order !== null ? ($live_orders['label_total'])($live_orders['totals'][$order['id']]) : '',
    'purchase_status'   => $order !== null ? $live_orders['delivery_badges'][$order['delivery']]['label'] : '',
  ];
};
