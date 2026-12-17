<?php

/**
 * App navigation data for layout-app.php (passed to views/components/app/navigation.php), on every app page.
 * Returns: nav_label, brand, links (label, href, current: page_current values), create (dropdown config),
 *          search; the layout adds page_current.
 * Links come from includes/dashboard-nav.php (Overview, group links, Settings), flattened in order, with the
 * app's own targets applied by dashboard href.
 */
$workflow_url  = asset_url('doctor/');
$dashboard_nav = require __DIR__ . '/dashboard-nav.php';
$link_changes  = [
  // Assessments opens the Workflow List, which runs at /doctor/.
  asset_url('dashboard/assessments/') => ['href' => $workflow_url, 'current' => ['doctor']],
  asset_url('dashboard/follow-ups/')  => ['href' => asset_url('dashboard/follow-ups/') . '?team=doctor'],
];
$nav_links     = array_merge([$dashboard_nav['overview']], ...array_column($dashboard_nav['groups'], 'links'));
$nav_links[]   = $dashboard_nav['settings'];
$app_links     = array_map(static function (array $link) use ($link_changes): array {
  $change = $link_changes[$link['href']] ?? [];

  return [
    'label'   => $link['label'],
    'href'    => $change['href'] ?? $link['href'],
    'current' => array_merge($change['current'] ?? [], $link['current']),
  ];
}, $nav_links);

return [
  'nav_label'  => t('dashboard.nav.label'),
  'brand'      => [
    'href'  => asset_url('dashboard/'),
    'label' => t('dashboard.brand.home_label'),
    'mark'  => t('dashboard.brand.mark'),
  ],
  'links'      => $app_links,
  'create'     => [
    'id'            => 'app-create-menu',
    'label'         => 'Create',
    'trigger_icon'  => 'add-line',
    // Secondary (tone-800) matches the inverse finder; the default outline (tone-800) disappears on tone-900.
    'trigger_color' => 'secondary',
    'trigger_class' => 'focus-visible:outline-white',
    'groups'        => [
      [
        'label' => 'Clinical',
        'items' => [
          ['label' => 'Client', 'href' => asset_url('dashboard/client-register/')],
          ['label' => 'Team Member', 'href' => asset_url('dashboard/doctor-edit/')],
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
  'search'     => [
    'action' => asset_url('dashboard/clients/'),
    'field'  => [
      'tone'        => 'inverse',
      'id'          => 'doctor-nav-search',
      'name'        => 'q',
      'label'       => 'Search Clients',
      'placeholder' => 'Search clients',
    ],
  ],
];
