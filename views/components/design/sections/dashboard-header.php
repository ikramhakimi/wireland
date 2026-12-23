<?php

$design_dashboard_header = [
  'title'       => 'Products',
  'title_id'    => 'design-dashboard-header-example',
  'description' => 'Manage products and keep track of stock that needs restocking.',
  'actions'     => [
    ['label' => 'Categories', 'href' => asset_url('dashboard/product-categories/'), 'color' => 'default'],
    ['label' => 'Create Product', 'href' => asset_url('dashboard/product-edit/'), 'color' => 'primary'],
  ],
];
$design_dashboard_header_avatar = [
  'title'       => 'Aisyah Rahman',
  'title_id'    => 'design-dashboard-header-avatar-example',
  'description' => 'AS-3109 · CL-2041 · 34 years',
  'avatar'      => ['type' => 'avatar', 'size' => '64', 'icon' => 'women-line', 'icon_class' => 'text-pink-500'],
];

?>
<section id="design-dashboard-header" aria-labelledby="design-dashboard-header-title"
  class="design-section py-10 border-t border-line scroll-mt-6 js-component-design-section">
  <?php component('components/design/section-header', [
    'id'          => 'design-dashboard-header',
    'title'       => 'Dashboard Header',
    'description' => 'Use one page title with optional description and button actions. Pass `avatar` (thumbnail '
                   . 'config) for record pages about a person.',
    'sources'     => ['views/components/dashboard/header.php'],
  ]); ?>
  <div class="section-content grid gap-8 mt-8">
    <div class="section-demo p-8 rounded-control border border-line bg-surface-muted js-component-design-demo">
      <?php component('dashboard/header', $design_dashboard_header); ?>
    </div>
    <div class="section-demo p-8 rounded-control border border-line bg-surface-muted js-component-design-demo">
      <?php component('dashboard/header', $design_dashboard_header_avatar); ?>
    </div>
  </div>
</section>
