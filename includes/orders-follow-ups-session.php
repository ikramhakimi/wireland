<?php

/**
 * Session setup shared by Orders and Follow-ups.
 * A reset or seed change invalidates both stores before either page takes a snapshot.
 * Data: expects $reset_demo and $today (Y-m-d); returns both seeds and their shared date.
 */
$order_seed        = (static fn (): array => require __DIR__ . '/orders-data.php')();
$follow_up_config  = (static fn (): array => require __DIR__ . '/follow-ups-data.php')();
$order_version     = md5(serialize($order_seed));
$follow_up_version = md5(serialize($follow_up_config['records']));

if ($reset_demo
  || ($_SESSION['orders_seed'] ?? $order_version) !== $order_version
  || ($_SESSION['follow_ups_seed'] ?? $follow_up_version) !== $follow_up_version) {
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
