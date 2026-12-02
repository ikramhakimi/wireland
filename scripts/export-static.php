<?php

declare(strict_types=1);

$project_root = dirname(__DIR__);
$dist_root    = $project_root . '/dist';

function fail_export(string $message): never
{
  fwrite(STDERR, $message . PHP_EOL);
  exit(1);
}

function ensure_directory(string $directory): void
{
  if (is_dir($directory)) {
    return;
  }

  if (!mkdir($directory, 0755, true) && !is_dir($directory)) {
    fail_export('Unable to create directory: ' . $directory);
  }
}

function delete_directory_contents(string $directory): void
{
  if (!is_dir($directory)) {
    return;
  }

  $items = scandir($directory);
  if ($items === false) {
    fail_export('Unable to read directory: ' . $directory);
  }

  foreach ($items as $item) {
    if ($item === '.' || $item === '..') {
      continue;
    }

    $path = $directory . '/' . $item;

    if (is_dir($path)) {
      delete_directory_contents($path);

      if (!rmdir($path)) {
        fail_export('Unable to remove directory: ' . $path);
      }

      continue;
    }

    if (!unlink($path)) {
      fail_export('Unable to remove file: ' . $path);
    }
  }
}

function copy_path(string $source, string $destination): void
{
  if (is_dir($source)) {
    ensure_directory($destination);

    $items = scandir($source);
    if ($items === false) {
      fail_export('Unable to read asset directory: ' . $source);
    }

    foreach ($items as $item) {
      if ($item === '.' || $item === '..' || strpos($item, '.') === 0) {
        continue;
      }

      copy_path($source . '/' . $item, $destination . '/' . $item);
    }

    return;
  }

  if (!is_file($source)) {
    fail_export('Missing asset for static export: ' . $source);
  }

  ensure_directory(dirname($destination));

  if (!copy($source, $destination)) {
    fail_export('Unable to copy asset: ' . $source);
  }
}

// Each route renders in its own PHP process, like a real request, so `require_once` data files and
// globals do not leak between pages.
function render_route(string $project_root, string $request_path, array $query = []): string
{
  $command = [PHP_BINARY, __FILE__, '--render', $request_path, json_encode($query)];
  $pipes   = [];
  $process = proc_open($command, [1 => ['pipe', 'w'], 2 => ['pipe', 'w']], $pipes, $project_root);

  if (!is_resource($process)) {
    fail_export('Unable to start render process: ' . $request_path);
  }

  $html   = stream_get_contents($pipes[1]);
  $errors = stream_get_contents($pipes[2]);
  fclose($pipes[1]);
  fclose($pipes[2]);
  $exit_code = proc_close($process);

  if ($errors !== '') {
    fwrite(STDERR, $errors);
  }

  if ($exit_code !== 0 || !is_string($html)) {
    fail_export('Static route failed to render: ' . $request_path);
  }

  // Redirect-only pages (header + exit) print nothing; vercel.json handles their redirect.
  if ($html === '') {
    fwrite(STDERR, 'Skipped route with no HTML (redirect-only?): ' . $request_path . PHP_EOL);
  }

  return $html;
}

// Render worker: `php export-static.php --render <path> <query-json>` prints one page to STDOUT.
if (($argv[1] ?? '') === '--render') {
  $_GET                      = json_decode($argv[3] ?? '[]', true) ?: [];
  $_SERVER['REQUEST_URI']    = $argv[2] ?? '/';
  $_SERVER['SCRIPT_NAME']    = '/index.php';
  $_SERVER['REQUEST_METHOD'] = 'GET';

  include $project_root . '/index.php';
  exit(0);
}

ensure_directory($dist_root);
delete_directory_contents($dist_root);

$pages_root = $project_root . '/views/pages';
$page_files = new RecursiveIteratorIterator(
  new RecursiveDirectoryIterator($pages_root, FilesystemIterator::SKIP_DOTS),
);

$pages = [
  '/' => $dist_root . '/index.html',
];

foreach ($page_files as $page_file) {
  if (!$page_file->isFile() || $page_file->getExtension() !== 'php') {
    continue;
  }

  $page_name = substr($page_file->getPathname(), strlen($pages_root) + 1, -4);
  if ($page_name === 'home' || $page_name === '404') {
    continue;
  }

  $pages['/' . $page_name] = $dist_root . '/' . $page_name . '.html';
}

// Dynamic route: /shop/<slug>/ renders shop-category.php for each product category.
foreach (require $project_root . '/includes/dashboard-product-categories-data.php' as $category) {
  $category_slug = $category['slug'] ?? '';
  if ($category_slug === '') {
    continue;
  }

  $pages['/shop/' . $category_slug] = $dist_root . '/shop/' . $category_slug . '.html';
}

$pages['/404'] = $dist_root . '/404.html';

// Prototype: pages in a preview group (includes/preview-states.php) also render every non-default ?state=
// to dist/__preview/state-<key>/. vercel.json rewrites any ?state=<key> request to these files.
$preview_groups = require $project_root . '/includes/preview-states.php';
$preview_pages  = [];

foreach (array_keys($pages) as $request_path) {
  foreach ($preview_groups as $preview_group) {
    $in_group = array_filter(
      $preview_group['routes'],
      static fn (string $route): bool => $request_path === $route || strpos($request_path, $route . '/') === 0,
    );
    if ($in_group === []) {
      continue;
    }

    foreach (array_keys($preview_group['states']) as $preview_state) {
      if ($preview_state === $preview_group['default']) {
        continue;
      }

      $preview_pages[] = [
        'request_path' => $request_path,
        'query'        => ['state' => $preview_state],
        'output_path'  => $dist_root . '/__preview/state-' . $preview_state . $request_path . '.html',
      ];
    }
  }
}

foreach ($pages as $request_path => $output_path) {
  $html = render_route($project_root, $request_path);
  if ($html === '') {
    continue;
  }


  ensure_directory(dirname($output_path));

  if (file_put_contents($output_path, $html) === false) {
    fail_export('Unable to write static page: ' . $output_path);
  }
}

foreach ($preview_pages as $preview_page) {
  $html = render_route($project_root, $preview_page['request_path'], $preview_page['query']);
  if ($html === '') {
    continue;
  }


  ensure_directory(dirname($preview_page['output_path']));

  if (file_put_contents($preview_page['output_path'], $html) === false) {
    fail_export('Unable to write static page: ' . $preview_page['output_path']);
  }
}

copy_path($project_root . '/assets', $dist_root . '/assets');

fwrite(STDOUT, 'Exported static site to dist/.' . PHP_EOL);
