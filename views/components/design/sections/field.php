<?php

$design_fields = [
  'design-name' => [
    'id'          => 'design-name',
    'label'       => 'Full name',
    'placeholder' => 'Enter your name',
    'helper'      => 'Use the name shown on your profile.',
  ],
  'design-reference' => [
    'id'       => 'design-reference',
    'label'    => 'Account reference',
    'value'    => 'Unavailable',
    'disabled' => true,
  ],
];

$design_select = [
  'type'    => 'select',
  'label'   => 'Status',
  'options' => [
    ['value' => '', 'label' => 'Status'],
    ['value' => 'active', 'label' => 'Active'],
    ['value' => 'archived', 'label' => 'Archived'],
  ],
];
$design_select_sizes = [
  'default' => 'Default (40 px)',
  'small'   => 'Small (32 px)',
];

?>
<section id="design-form-states" aria-labelledby="design-form-states-title"
  class="design-section py-10 border-t border-line scroll-mt-6 js-component-design-section">
  <?php component('components/design/section-header', [
    'id'          => 'design-form-states',
    'title'       => 'Fields',
    'description' => 'Pair each form control with a clear label. Add helper text when guidance is needed, mark '
                   . 'required fields, and explain how to fix errors beside the affected control.',
    'sources'     => ['views/components/forms/field.php'],
  ]); ?>
  <div class="section-content grid gap-8 mt-8">
    <div class="section-demo grid gap-6 p-8 rounded-control border border-line bg-surface js-component-design-demo">
      <h3 class="section-demo-title text-xl font-semibold color-strong">Field Structure</h3>
      <div class="form-examples grid gap-6 md:grid-cols-2">
        <div class="form-example">
          <h4 class="form-example-title mb-3 font-medium color-default">Label &amp; Helper Text</h4>
          <?php component('forms/field', $design_fields['design-name']); ?>
        </div>
        <div class="form-example">
          <h4 class="form-example-title mb-3 font-medium color-default">Disabled Field</h4>
          <?php component('forms/field', $design_fields['design-reference']); ?>
        </div>
      </div>
      <p class="section-demo-note max-w-3xl leading-relaxed color-default">
        These are independent state specimens, not a submitted form. Error messages are static examples; runtime
        validation and backend integration are not implemented on this reference page.
      </p>
    </div>
    <div class="section-demo grid gap-6 p-8 rounded-control border border-line bg-surface js-component-design-demo">
      <header class="section-demo-header">
        <h3 class="section-demo-title text-xl font-semibold color-strong">Select Sizes</h3>
        <p class="section-demo-description max-w-3xl mt-2 leading-relaxed color-default">
          Pass <code>'size' => 'small'</code> for selects in compact toolbars.
        </p>
      </header>
      <div class="form-examples grid gap-6 md:grid-cols-2">
        <?php foreach ($design_select_sizes as $size => $size_label): ?>
          <div class="form-example">
            <h4 class="form-example-title mb-3 font-medium color-default"><?= e($size_label); ?></h4>
            <?php component('forms/field', array_replace($design_select, [
              'id'           => 'design-select-' . $size,
              'size'         => $size,
              'label_hidden' => true,
            ])); ?>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>
