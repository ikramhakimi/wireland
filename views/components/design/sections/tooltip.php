<?php

$design_tooltip_examples = [
  ['id' => 'design-tooltip-text', 'label' => 'Normal Text', 'text' => 'Supporting information', 'trigger' => 'text'],
  ['id' => 'design-tooltip-icon', 'label' => 'More Information', 'text' => 'View the record details before making changes.',
    'trigger' => 'icon', 'icon' => 'information-line'],
  ['id' => 'design-tooltip-label', 'label' => 'Label', 'text' => 'View record'],
  ['id' => 'design-tooltip-description', 'label' => 'Multiline',
    'text' => 'View the record details before making changes.'],
  ['id' => 'design-tooltip-right', 'label' => 'Right', 'text' => 'Supporting information', 'placement' => 'right'],
  ['id' => 'design-tooltip-bottom', 'label' => 'Bottom', 'text' => 'Supporting information', 'placement' => 'bottom'],
  ['id' => 'design-tooltip-left', 'label' => 'Left', 'text' => 'Supporting information', 'placement' => 'left'],
];

?>
<section id="design-tooltip" aria-labelledby="design-tooltip-title"
  class="design-section py-10 border-t border-line scroll-mt-6 js-component-design-section">
  <?php component('components/design/section-header', [
    'id'          => 'design-tooltip',
    'title'       => 'Tooltip',
    'description' => 'Desktop only: hover or focus a control for a short label or multiline explanation. Label and '
                   . 'Multiline open above the trigger and adjust when space is limited. Press Escape to dismiss. '
                   . 'Keep essential information visible on the page; use a popover for longer or interactive '
                   . 'content.',
    'sources'     => ['views/components/tooltip.php', 'assets/js/overlays.js'],
  ]); ?>
  <div class="section-content grid gap-8 mt-8">
    <div class="section-demo flex flex-wrap items-center gap-4 p-8 rounded-control border border-line bg-surface-muted
      js-component-design-demo">
      <?php foreach ($design_tooltip_examples as $tooltip_config): ?>
        <?php component('tooltip', $tooltip_config); ?>
      <?php endforeach; ?>
    </div>
  </div>
</section>
