<?php

error_reporting(E_ALL);
$debug_mode   = getenv('APP_DEBUG') === '1';
ini_set('display_errors', $debug_mode ? '1' : '0');
ini_set('log_errors', '1');

require_once __DIR__ . '/includes/functions.php';

$request_path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$request_path = is_string($request_path) ? $request_path : '/';

$base_path = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
if ($base_path !== '' && $base_path !== '/' && strpos($request_path, $base_path) === 0) {
  $request_path = substr($request_path, strlen($base_path));
}

$uri = trim($request_path, '/');
if ($uri === '') {
  $uri = 'home';
}

// Retired routes: redirect with the query string.
$retired_routes = [
  'dashboard/workflow-brief'        => 'dashboard/assessments/',
  'dashboard/workflow-list'         => 'dashboard/assessments/',
  'dashboard/workflow-list-sidebar' => 'dashboard/assessments/',
  'doctor'                          => 'dashboard/assessments/',
  'dashboard/follow-ups-alt'        => 'dashboard/follow-ups/',
  'dashboard/patients'              => 'dashboard/clients/',
  'dashboard/patient'               => 'dashboard/client/',
  'dashboard/patient-register'      => 'dashboard/client-register/',
  'dashboard/flow-patient-journey'  => 'dashboard/flow-client-journey/',
  'dashboard/doctors'               => 'dashboard/staff/',
  'dashboard/doctor'                => 'dashboard/staff-member/',
  'dashboard/doctor-edit'           => 'dashboard/staff-edit/',
];
$retired_route = $retired_routes[strtolower($uri)] ?? '';
if ($retired_route !== '') {
  $query    = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_QUERY);
  $location = asset_url($retired_route) . (is_string($query) && $query !== '' ? '?' . $query : '');
  $method   = $_SERVER['REQUEST_METHOD'] ?? 'GET';
  $status   = in_array($method, ['GET', 'HEAD'], true) ? 308 : 307;

  header('Location: ' . $location, true, $status);
  exit;
}

$pages_root    = realpath(__DIR__ . '/views/pages');
$route         = '';
$is_valid_route = preg_match('/^[a-z0-9\/-]+$/i', $uri) === 1 && strpos($uri, '..') === false;

if ($is_valid_route && $pages_root !== false) {
  $candidate = realpath($pages_root . '/' . $uri . '.php');
  $is_in_pages_directory = is_string($candidate) && strpos($candidate, $pages_root . DIRECTORY_SEPARATOR) === 0;

  if ($is_in_pages_directory && is_file($candidate)) {
    $route = $candidate;
  }
}

// Dynamic route: /shop/<slug>/ renders a public category page.
$route_params = [];
if ($route === '' && preg_match('/^shop\/([a-z0-9]+(?:-[a-z0-9]+)*)$/', $uri, $route_match) === 1) {
  $route                = $pages_root . '/shop-category.php';
  $route_params['slug'] = $route_match[1];
}

// Layout for the route: design reference, app (dashboard pages) or the public site.
$is_app_route = $uri === 'dashboard' || strpos($uri, 'dashboard/') === 0;
if ($uri === 'design') {
  $layout_file = 'layout-design.php';
} elseif ($is_app_route) {
  $layout_file = 'layout-app.php';
} else {
  $layout_file = 'layout.php';
}

ob_start();
if ($route !== '') {
  include $route;
} else {
  http_response_code(404);
  include __DIR__ . '/views/pages/404.php';
}
$content = ob_get_clean();

include __DIR__ . '/' . $layout_file;
