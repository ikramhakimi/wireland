<?php

/**
 * Helper: Product rules (session demo)
 * Purpose: The product fields that drive operations (requirement, status and follow-up timing), saved from the
 *          product editor to the PHP session and applied over the catalogue seed for every operational reader:
 *          delivery scheduling, refill orders, care plans, the shop and the product pages.
 * Structure: dashboard_product_rule_fields(), dashboard_products_live(), dashboard_product_rules_input().
 * Data: $_SESSION['product_rules'] (product ID => requirement, status, follow_up, interval, reminder). Order items
 *       keep their own snapshot (price, prescription_id), so a saved rule only changes later orders and deliveries.
 */

if (!function_exists('dashboard_products_live')) {
  function dashboard_product_rule_fields(): array
  {
    return ['requirement', 'status', 'follow_up', 'interval', 'reminder'];
  }

  // Catalogue seed with the session's saved rules applied, keyed by product ID, in seed order.
  function dashboard_products_live(): array
  {
    $products = array_column(require __DIR__ . '/dashboard-products-data.php', null, 'id');

    foreach ($_SESSION['product_rules'] ?? [] as $product_id => $rules) {
      if (isset($products[$product_id])) {
        $products[$product_id] = array_merge($products[$product_id], $rules);
      }
    }

    return $products;
  }

  // Validated rules from the editor's POST, or null when a value is invalid. A custom interval needs whole days of
  // 1 or more and a reminder from 0 to the interval; the clinic default clears both.
  function dashboard_product_rules_input(array $input, array $requirements, array $statuses): ?array
  {
    $value  = static fn (string $key): string => is_string($input[$key] ?? null) ? trim($input[$key]) : '';
    $rules  = [
      'requirement' => $value('requirement'),
      'status'      => $value('status'),
      'follow_up'   => $value('follow_up'),
      'interval'    => '',
      'reminder'    => '',
    ];
    $custom = $rules['follow_up'] === 'Product-specific Interval';

    if (!in_array($rules['requirement'], $requirements, true) || !in_array($rules['status'], $statuses, true)
      || !in_array($rules['follow_up'], ['Use Category Default', 'Product-specific Interval'], true)) {
      return null;
    }

    if ($custom) {
      $interval = $value('interval');
      $reminder = $value('reminder');
      if (preg_match('/^[1-9]\d{0,3}$/D', $interval) !== 1 || preg_match('/^\d{1,4}$/D', $reminder) !== 1
        || (int) $reminder > (int) $interval) {
        return null;
      }
      $rules['interval'] = (int) $interval;
      $rules['reminder'] = (int) $reminder;
    }

    return $rules;
  }
}
