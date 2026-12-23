<?php

$design_dropdown_items = [
  ['label' => 'View Record', 'icon' => 'eye-line', 'href' => '#design-cards'],
  ['label' => 'Edit Record', 'icon' => 'edit-line'],
  ['label' => 'Download Record', 'icon' => 'download-line', 'disabled' => true],
];

$design_dropdown_examples = [
  ['id' => 'design-dropdown-text', 'label' => 'Text Trigger', 'trigger' => 'text', 'groups' => [
    ['items' => $design_dropdown_items],
  ]],
  ['id' => 'design-dropdown-basic', 'label' => 'Basic', 'groups' => [
    ['items' => [
      ['label' => 'View Record', 'href' => '#design-cards'],
      ['label' => 'Edit Record'],
    ]],
  ]],
  ['id' => 'design-dropdown-icons', 'label' => 'With Icons', 'groups' => [
    ['items' => $design_dropdown_items],
  ]],
  ['id' => 'design-dropdown-grouped', 'label' => 'Grouped', 'groups' => [
    ['label' => 'Record', 'items' => $design_dropdown_items],
    ['label' => 'Manage', 'items' => [
      ['label' => 'Delete Record', 'icon' => 'delete-bin-line', 'destructive' => true],
    ]],
  ]],
  ['id' => 'design-dropdown-up', 'label' => 'Dropup', 'placement' => 'up', 'groups' => [
    ['items' => $design_dropdown_items],
  ]],
  ['id' => 'design-dropdown-end', 'label' => 'Align Right', 'align' => 'end', 'groups' => [
    ['items' => $design_dropdown_items],
  ]],
  ['id' => 'design-dropdown-trigger-icon', 'label' => 'Create', 'trigger_icon' => 'add-line', 'groups' => [
    ['items' => [
      ['label' => 'Product', 'href' => '#design-dropdown'],
      ['label' => 'Client', 'href' => '#design-dropdown'],
    ]],
  ]],
  ['id' => 'design-dropdown-modal', 'label' => 'Opens Modal', 'groups' => [
    ['items' => [
      ['label' => 'Review Changes', 'icon' => 'eye-line', 'modal' => 'design-review-modal'],
    ]],
  ]],
];

?>
<section id="design-dropdown" aria-labelledby="design-dropdown-title"
  class="design-section py-10 border-t border-line scroll-mt-6 js-component-design-section">
  <?php component('components/design/section-header', [
    'id'          => 'design-dropdown',
    'title'       => 'Dropdown',
    'description' => 'Use dropdowns for actions and links; use Select for form values. Opens below or above the '
                   . 'trigger, with automatic fallback when space is limited. Arrow keys, Home and End navigate; '
                   . 'Escape closes the menu and returns focus. Set `trigger_icon` to replace the chevron, such as '
                   . '`add-line` for a Create menu. Demo actions only report your selection.',
    'sources'     => ['views/components/dropdown.php', 'assets/js/overlays.js'],
  ]); ?>
  <div class="section-content grid gap-8 mt-8">
    <div class="section-demo flex flex-wrap items-center gap-4 p-8 rounded-control border border-line bg-surface-muted
      js-component-design-demo">
      <?php foreach ($design_dropdown_examples as $dropdown_config): ?>
        <?php component('dropdown', $dropdown_config); ?>
      <?php endforeach; ?>
    </div>
    <p role="status" class="section-status mt-3 color-muted js-component-design-dropdown-status">No action selected.</p>
  </div>
</section>
