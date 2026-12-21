<?php

/**
 * App navigation data for layout-app.php, on every app page.
 * Returns: nav_label, brand, sections (title, links: label, href, current: page_current values, icon),
 *          create (dropdown config), search (app/finder config for every type: action, label, placeholder,
 *          suggest_url; a page's $page_finder scope narrows it in the layout); the layout adds page_current.
 * Sections come from includes/dashboard-nav.php (Work, Records, Admin), with the app's own targets
 * applied by dashboard href.
 */
$dashboard_nav = require __DIR__ . '/dashboard-nav.php';
$link_changes  = [
  asset_url('dashboard/follow-ups/') => ['href' => asset_url('dashboard/follow-ups/') . '?team=doctor'],
];
$nav_sections  = $dashboard_nav['groups'];
$app_sections  = array_map(static function (array $section) use ($link_changes): array {
  $section['links'] = array_map(static function (array $link) use ($link_changes): array {
    $change = $link_changes[$link['href']] ?? [];

    return [
      'label'   => $link['label'],
      'href'    => $change['href'] ?? $link['href'],
      'current' => array_merge($change['current'] ?? [], $link['current']),
      'icon'    => $link['icon'] ?? '',
    ];
  }, $section['links']);

  return $section;
}, $nav_sections);

return [
  'nav_label' => t('dashboard.nav.label'),
  'brand'     => [
    'href'  => asset_url('dashboard/'),
    'label' => t('dashboard.brand.home_label'),
    'mark'  => t('dashboard.brand.mark'),
  ],
  'sections'  => $app_sections,
  'create'    => [
    'id'            => 'app-create-menu',
    'label'         => 'Create',
    'trigger_icon'  => 'add-line',
    'trigger_color' => 'default',
    'groups'        => [
      [
        'label' => 'Clinical',
        'items' => [
          ['label' => 'Client', 'href' => asset_url('dashboard/client-register/')],
          ['label' => 'Staff', 'href' => asset_url('dashboard/staff-edit/')],
        ],
      ],
      [
        'label' => 'Catalog',
        'items' => [
          ['label' => 'Product', 'href' => asset_url('dashboard/product-edit/')],
          ['label' => 'Treatment', 'href' => asset_url('dashboard/treatment-edit/')],
          ['label' => 'Category', 'href' => asset_url('dashboard/product-category-edit/')],
        ],
      ],
    ],
  ],
  'search'    => [
    'id'          => 'app-finder',
    'action'      => asset_url('dashboard/search/'),
    'label'       => 'Search',
    'placeholder' => 'Search clients, orders, products and more',
    'suggest_url' => asset_url('dashboard/search/'),
  ],
];
