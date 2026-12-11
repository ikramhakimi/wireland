<?php

/**
 * Dashboard navigation data, shared by the sidebar (links) and the layout (topbar page icon).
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
  [
    'title' => t('dashboard.nav.system.title'),
    'links' => [
      ['label' => t('dashboard.nav.system.ui_overview'), 'href' => asset_url('dashboard/ui-overview/'), 'current' => ['ui-overview']],
      [
        'label'   => t('dashboard.nav.system.datatable_base'),
        'href'    => asset_url('dashboard/datatable-base/'),
        'current' => ['datatable-base'],
      ],
      [
        'label'   => t('dashboard.nav.system.datatable_thumbnail'),
        'href'    => asset_url('dashboard/datatable-thumbnail/'),
        'current' => ['datatable-thumbnail'],
      ],
      [
        'label'   => t('dashboard.nav.system.workflow_list'),
        'href'    => asset_url('dashboard/workflow-list/'),
        'current' => ['workflow-list'],
      ],
      [
        'label'   => t('dashboard.nav.system.workflow_list_sidebar'),
        'href'    => asset_url('dashboard/workflow-list-sidebar/'),
        'current' => ['workflow-list-sidebar'],
      ],
    ],
  ],
  [
    'title' => t('dashboard.nav.flows.title'),
    'links' => [
      [
        'label'   => t('dashboard.nav.flows.assessment'),
        'href'    => asset_url('dashboard/flow-assessment/'),
        'current' => ['flow-assessment'],
      ],
      [
        'label'   => t('dashboard.nav.flows.operations'),
        'href'    => asset_url('dashboard/flow-dashboard-operations/'),
        'current' => ['flow-dashboard-operations'],
      ],
      [
        'label'   => t('dashboard.nav.flows.follow_ups'),
        'href'    => asset_url('dashboard/flow-follow-ups/'),
        'current' => ['flow-follow-ups'],
      ],
      [
        'label'   => t('dashboard.nav.flows.client_journey'),
        'href'    => asset_url('dashboard/flow-client-journey/'),
        'current' => ['flow-client-journey'],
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
