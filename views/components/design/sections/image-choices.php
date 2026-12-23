<?php

$assessment_choices = [
  [
    'id'    => 'design-assessment-temples',
    'type'  => 'radio',
    'name'  => 'design_assessment',
    'value' => 'temples',
    'label' => 'Temples',
    'image' => asset_url('assets/images/bald/bald-temples.svg'),
  ],
  [
    'id'      => 'design-assessment-crown',
    'type'    => 'radio',
    'name'    => 'design_assessment',
    'value'   => 'temples-crown',
    'label'   => 'Temples & Crown',
    'image'   => asset_url('assets/images/bald/bald-temples-crown.svg'),
    'checked' => true,
  ],
];

?>
<section id="design-image-choices" aria-labelledby="design-image-choices-title"
  class="design-section py-10 border-t border-line scroll-mt-6 js-component-design-section">
  <?php component('components/design/section-header', [
    'id'          => 'design-image-choices',
    'title'       => 'Image Choices',
    'description' => 'Use image choices when illustrations help explain the options. Pair each image with a clear '
                   . 'label and allow one selection per group.',
    'sources'     => ['views/components/forms/choice.php'],
  ]); ?>
  <div class="section-content grid gap-8 mt-8">
    <div class="section-demo grid gap-6 p-8 rounded-control border border-line bg-surface js-component-design-demo">
      <h3 class="section-demo-title text-xl font-semibold color-strong">Image Choices</h3>
      <fieldset class="choice-group">
        <legend class="choice-title sr-only">Image radio choices</legend>
        <div class="choice-options grid grid-cols-2 gap-2.5 max-w-80">
          <?php foreach ($assessment_choices as $assessment_choice): ?>
            <div class="choice-example min-w-0">
              <p class="choice-example-label mb-3 font-medium color-default">
                <?= ($assessment_choice['checked'] ?? false) ? 'Selected' : 'Unselected'; ?>
              </p>
              <?php component('forms/choice', $assessment_choice); ?>
            </div>
          <?php endforeach; ?>
        </div>
      </fieldset>
      <p class="section-demo-note max-w-3xl leading-relaxed color-default">
        Image choices retain the assessment’s zinc selection and focus styling.
      </p>
    </div>
  </div>
</section>
