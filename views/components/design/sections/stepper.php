<?php

$design_steppers = [
  [
    'title' => 'Default (min 1)',
    'data'  => ['id' => 'design-stepper-default', 'name' => 'quantity', 'label' => 'Quantity'],
  ],
  [
    'title' => 'Min & Max (1–5)',
    'data'  => [
      'id'     => 'design-stepper-range',
      'label'  => 'Quantity',
      'value'  => 5,
      'max'    => 5,
      'helper' => 'Maximum 5 per order.',
    ],
  ],
  [
    'title' => 'Disabled',
    'data'  => ['id' => 'design-stepper-disabled', 'label' => 'Quantity', 'value' => 2, 'disabled' => true],
  ],
  [
    'title' => 'Large (48px)',
    'data'  => ['id' => 'design-stepper-large', 'label' => 'Quantity', 'size' => 'large'],
  ],
];

?>
<section id="design-stepper" aria-labelledby="design-stepper-title"
  class="design-section py-10 border-t border-line scroll-mt-6 js-component-design-section">
  <?php component('components/design/section-header', [
    'id'          => 'design-stepper',
    'title'       => 'Stepper',
    'description' => 'Change a small whole number, such as quantity, with minus and plus buttons. The value can '
                   . 'also be typed. Minimum defaults to 1; buttons disable at the limits. Two sizes match button '
                   . "heights: medium 40px (default) and large 48px (`'size' => 'large'`), for use beside a large "
                   . 'button.',
    'sources'     => ['views/components/forms/stepper.php', 'assets/js/stepper.js'],
  ]); ?>
  <div class="section-content grid gap-8 mt-8">
    <div class="section-demo p-8 rounded-control border border-line bg-surface-muted js-component-design-demo">
      <div class="form-examples grid gap-6 md:grid-cols-2 lg:grid-cols-4">
        <?php foreach ($design_steppers as $stepper): ?>
          <div class="form-example">
            <h4 class="form-example-title mb-3 font-medium color-default"><?= e($stepper['title']); ?></h4>
            <?php component('forms/stepper', $stepper['data']); ?>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>
