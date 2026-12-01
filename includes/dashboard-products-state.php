<?php

/**
 * State: Dashboard products
 * Purpose: Catalogue and lookups for the product pages. Saved operational rules (includes/dashboard-products-rules.php)
 *          are applied over the seed, so the pages, delivery scheduling and the shop agree.
 * POST: action product_rules from the product editor (assets/js/products.js, fetch): saves requirement, status
 *       and follow-up timing for a seed product to the session. Answers 204, or 422 with a JSON error.
 *       Other editor fields stay in the browser's sessionStorage.
 */

if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

require_once __DIR__ . '/dashboard-products-rules.php';

$products   = array_values(dashboard_products_live());
$product_id = is_string($_GET['id'] ?? null) ? $_GET['id'] : '';
$product    = null;
foreach ($products as $item) {
  if ($item['id'] === $product_id) {
    $product = $item;
    break;
  }
}
$product_categories = require __DIR__ . '/dashboard-product-categories-data.php';
$categories         = array_column($product_categories, 'name');
$requirements = ['Basic', 'Prescription Required'];
$statuses     = ['Draft', 'Active', 'Archived'];

if (!isset($_SESSION['products_token'])) {
  $_SESSION['products_token'] = bin2hex(random_bytes(32));
}
$products_token = $_SESSION['products_token'];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && ($_POST['action'] ?? '') === 'product_rules') {
  $rule_id = is_string($_POST['id'] ?? null) ? $_POST['id'] : '';
  $rules   = dashboard_product_rules_input($_POST, $requirements, $statuses);
  $error   = '';

  if (!hash_equals($products_token, is_string($_POST['token'] ?? null) ? $_POST['token'] : '')) {
    $error = 'This form has expired. Reload the page and try again.';
  } elseif (!in_array($rule_id, array_column($products, 'id'), true)) {
    $error = 'This product is unavailable. Reload the page and try again.';
  } elseif ($rules === null) {
    $error = 'Some product rules are invalid. Check the requirement, status and follow-up timing.';
  }

  if ($error !== '') {
    http_response_code(422);
    header('Content-Type: application/json');
    echo json_encode(['error' => $error]);
    exit;
  }

  $_SESSION['product_rules'][$rule_id] = $rules;
  http_response_code(204);
  exit;
}

// Browser-created products use the same view shell; their values are supplied by session state.
if ($product === null && preg_match('/^NEW-[a-z0-9-]+$/i', $product_id)) {
  $product = array_fill_keys(array_keys($products[0]), '');
  $product['id'] = $product_id;
  $product['image'] = $products[0]['image'];
}
