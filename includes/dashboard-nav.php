<?php

/**
 * Dashboard navigation data: the source of the app layout links (includes/app-nav.php).
 * Returns: groups (title, links): Work (Overview first), Records, Admin.
 *          Link: label, href, current (page_current values that mark it current), optional icon.
 */
$nav_overview = [
  'label'   => t('dashboard.nav.overview'),
  'href'    => asset_url('dashboard/'),
  'current' => ['dashboard'],
  'icon'    => 'dashboard-line',
];
$nav_groups   = [
  [
    'title' => t('dashboard.nav.groups.work'),
    'links' => [
      $nav_overview,
      [
        'label'   => t('dashboard.nav.clinical.assessments'),
        'href'    => asset_url('dashboard/assessments/'),
        'current' => ['assessments'],
        'icon'    => 'survey-line',
      ],
      [
        'label'   => t('dashboard.nav.clinical.follow_ups'),
        'href'    => asset_url('dashboard/follow-ups/'),
        'current' => ['follow-ups'],
        'icon'    => 'calendar-check-line',
      ],
    ],
  ],
  [
    'title' => t('dashboard.nav.groups.records'),
    'links' => [
      [
        'label'   => t('dashboard.nav.clinical.clients'),
        'href'    => asset_url('dashboard/clients/'),
        'current' => ['clients'],
        'icon'    => 'group-line',
      ],
      [
        'label'   => t('dashboard.nav.commerce.orders'),
        'href'    => asset_url('dashboard/orders/'),
        'current' => ['orders'],
        'icon'    => 'bill-line',
      ],
      [
        'label'   => t('dashboard.nav.commerce.products'),
        'href'    => asset_url('dashboard/products/'),
        'current' => ['products'],
        'icon'    => 'box-3-line',
      ],
      [
        'label'   => t('dashboard.nav.commerce.treatments'),
        'href'    => asset_url('dashboard/treatments/'),
        'current' => ['treatments'],
        'icon'    => 'capsule-line',
      ],
    ],
  ],
  [
    'title' => t('dashboard.nav.groups.admin'),
    'links' => [
      [
        'label'   => t('dashboard.nav.clinical.staff'),
        'href'    => asset_url('dashboard/staff/'),
        'current' => ['staff'],
        'icon'    => 'team-line',
      ],
      [
        'label'   => t('dashboard.nav.settings'),
        'href'    => asset_url('dashboard/settings/'),
        'current' => ['settings'],
        'icon'    => 'settings-3-line',
      ],
    ],
  ],
];

return [
  'groups' => $nav_groups,
];
