<?php

$design_topbar_search  = [
  'action' => asset_url('dashboard/clients/'),
  'field'  => [
    'name'        => 'q',
    'label'       => 'Search Clients',
    'placeholder' => 'Search clients',
  ],
];
$design_topbar_actions = [
  ['label' => 'Register Client', 'href' => asset_url('dashboard/client-register/'), 'color' => 'primary'],
];
$design_topbar_examples = [
  [
    'title'  => 'Default',
    'config' => [
      'title'   => 'Clients',
      'icon'    => 'group-line',
      'search'  => ['field' => ['id' => 'design-topbar-search-default']] + $design_topbar_search,
      'actions' => $design_topbar_actions,
    ],
  ],
  [
    'title'  => 'No Finder',
    'config' => [
      'title'   => 'Orders',
      'icon'    => 'bill-line',
      'actions' => [['label' => 'Export Orders', 'href' => '#', 'color' => 'default']],
    ],
  ],
  [
    'title'  => 'Back Button',
    'config' => [
      'title'  => 'Client Details',
      'icon'   => 'group-line',
      'back'   => ['label' => 'Back to Clients', 'href' => asset_url('dashboard/clients/')],
      'search' => ['field' => ['id' => 'design-topbar-search-back']] + $design_topbar_search,
    ],
  ],
  [
    'title'  => 'Breadcrumb',
    'config' => [
      'icon'        => 'box-3-line',
      'breadcrumbs' => [
        ['label' => 'Products', 'href' => asset_url('dashboard/products/')],
        ['label' => 'Categories', 'href' => asset_url('dashboard/product-categories/')],
        ['label' => 'Edit Category'],
      ],
      'actions'     => [['label' => 'Save Category', 'element' => 'button', 'color' => 'primary']],
    ],
  ],
  [
    'title'  => 'Back + Breadcrumb',
    'config' => [
      'icon'        => 'group-line',
      'back'        => ['label' => 'Back to Clients', 'href' => asset_url('dashboard/clients/')],
      'breadcrumbs' => [
        ['label' => 'Client', 'href' => asset_url('dashboard/clients/')],
        ['label' => 'PT-1001'],
      ],
      'search'      => ['field' => ['id' => 'design-topbar-search-crumb']] + $design_topbar_search,
    ],
  ],
];

?>
<section id="design-dashboard-topbar" aria-labelledby="design-dashboard-topbar-title"
  class="section border-t border-tone-200">
  <?php component('components/design/section-header', [
    'id'          => 'design-dashboard-topbar',
    'title'       => 'Dashboard Topbar',
    'description' => 'Use the topbar for where you are, a client finder and the page\'s main actions. '
                   . 'Pages set $page_topbar; keys they set replace the layout defaults.',
    'sources'     => ['views/components/dashboard/topbar.php', 'layout-dashboard.php'],
  ]); ?>
  <div class="section-content grid gap-10 mt-6 text-sm leading-relaxed">
    <?php foreach ($design_topbar_examples as $example): ?>
      <div class="section-demo p-10 text-base rounded-md border border-tone-200 bg-tone-100">
        <h3 class="section-demo-title -ml-5 -mt-5 mb-10 text-title-sm font-semibold color-strong">
          <?= e($example['title']); ?>
        </h3>
        <div class="px-4 py-2 rounded-md border border-tone-200 bg-white">
          <?php component('dashboard/topbar', $example['config']); ?>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>
