<?php

/**
 * Dashboard navigation data: the source of the app layout links (includes/app-nav.php).
 * Returns: overview (link), groups (title, links), settings (link).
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
    'title' => t('dashboard.nav.clinical.title'),
    'links' => [
      [
        'label'   => t('dashboard.nav.clinical.assessments'),
        'href'    => asset_url('dashboard/assessments/'),
        'current' => ['assessments', 'workflow-brief'],
        'icon'    => 'survey-line',
      ],
      [
        'label'   => t('dashboard.nav.clinical.clients'),
        'href'    => asset_url('dashboard/clients/'),
        'current' => ['clients'],
        'icon'    => 'group-line',
      ],
      [
        'label'   => t('dashboard.nav.clinical.follow_ups'),
        'href'    => asset_url('dashboard/follow-ups/'),
        'current' => ['follow-ups'],
        'icon'    => 'calendar-check-line',
      ],
      [
        'label'   => t('dashboard.nav.clinical.doctors'),
        'href'    => asset_url('dashboard/doctors/'),
        'current' => ['doctors'],
        'icon'    => 'stethoscope-line',
      ],
    ],
  ],
  [
    'title' => t('dashboard.nav.commerce.title'),
    'links' => [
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
];
$nav_settings = [
  'label'   => t('dashboard.nav.settings'),
  'href'    => asset_url('dashboard/settings/'),
  'current' => ['settings'],
  'icon'    => 'settings-3-line',
];

return [
  'overview' => $nav_overview,
  'groups'   => $nav_groups,
  'settings' => $nav_settings,
];
