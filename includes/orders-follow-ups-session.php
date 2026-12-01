<?php

/**
 * Session setup shared by Orders and Follow-ups.
 * A reset or seed change invalidates both stores before either page takes a snapshot. It also gives back the
 * prescription orders this session's refill approvals used (seed value, or 0 for a prescription issued in the
 * session), so the same walkthrough repeats. Other assessment work stays.
 * Data: expects $reset_demo and $today (Y-m-d); returns both seeds and their shared date.
 */
$order_seed        = (static fn (): array => require __DIR__ . '/orders-data.php')();
$follow_up_config  = (static fn (): array => require __DIR__ . '/follow-ups-data.php')();
$order_version     = md5(serialize($order_seed));
$follow_up_version = md5(serialize($follow_up_config['records']));

if (!function_exists('orders_follow_ups_restore_prescription_use')) {
  /** Set used back to its seed value on every assessment prescription a follow-up approval counted. */
  function orders_follow_ups_restore_prescription_use(array $assessments, array $follow_ups): array
  {
    $approved = array_values(array_filter(array_unique(array_column($follow_ups, 'refill_prescription_id'))));

    if ($approved === []) {
      return $assessments;
    }

    $seeds     = array_merge(
      (static fn (): array => require __DIR__ . '/assessments-data.php')()['records'],
      (static fn (): array => require __DIR__ . '/workflow-assessments-demo.php')(),
    );
    $seed_used = [];
    foreach ($seeds as $seed) {
      if (isset($seed['prescription'])) {
        $seed_used['RX-' . preg_replace('/^AS-/', '', $seed['id'])] = $seed['prescription']['used'] ?? 0;
      }
    }

    foreach ($assessments as $id => $record) {
      $prescription_id = $record['prescription']['id'] ?? '';
      if (in_array($prescription_id, $approved, true)) {
        $assessments[$id]['prescription']['used'] = $seed_used[$prescription_id] ?? 0;
      }
    }

    return $assessments;
  }
}

if ($reset_demo
  || ($_SESSION['orders_seed'] ?? $order_version) !== $order_version
  || ($_SESSION['follow_ups_seed'] ?? $follow_up_version) !== $follow_up_version) {
  if (isset($_SESSION['assessments'], $_SESSION['follow_ups'])) {
    $_SESSION['assessments'] = orders_follow_ups_restore_prescription_use(
      $_SESSION['assessments'],
      $_SESSION['follow_ups'],
    );
  }

  unset(
    $_SESSION['orders'],
    $_SESSION['orders_delivery_token'],
    $_SESSION['orders_delivery_flash'],
    $_SESSION['follow_ups'],
    $_SESSION['follow_ups_token'],
    $_SESSION['follow_ups_flash'],
    $_SESSION['treatment_flash'],
    $_SESSION['orders_follow_ups_seed_date']
  );
}

$_SESSION['orders_seed']                 = $order_version;
$_SESSION['follow_ups_seed']             = $follow_up_version;
$_SESSION['orders_follow_ups_seed_date'] ??= $today;

return [$order_seed, $follow_up_config, $_SESSION['orders_follow_ups_seed_date']];
