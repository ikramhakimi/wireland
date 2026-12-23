<?php

$design_fields = [
  'state-select' => [
    'id'      => 'state-select',
    'label'   => 'How should we contact you?',
    'type'    => 'select',
    'options' => [
      [
        'value' => '',
        'label' => 'Choose a preference',
      ],
      [
        'value' => 'email',
        'label' => 'Email',
      ],
      [
        'value' => 'phone',
        'label' => 'Phone',
      ],
    ],
  ],
  'state-selected' => [
    'id'      => 'state-selected',
    'label'   => 'How should we contact you?',
    'type'    => 'select',
    'value'   => 'email',
    'options' => [
      [
        'value' => '',
        'label' => 'Choose a preference',
      ],
      [
        'value' => 'email',
        'label' => 'Email',
      ],
      [
        'value' => 'phone',
        'label' => 'Phone',
      ],
    ],
  ],
  'state-select-disabled' => [
    'id'       => 'state-select-disabled',
    'label'    => 'Contact preference',
    'type'     => 'select',
    'disabled' => true,
    'value'    => 'email',
    'options'  => [
      [
        'value' => '',
        'label' => 'Choose a preference',
      ],
      [
        'value' => 'email',
        'label' => 'Email',
      ],
      [
        'value' => 'phone',
        'label' => 'Phone',
      ],
    ],
  ],
  'state-select-error' => [
    'id'       => 'state-select-error',
    'label'    => 'Contact preference',
    'type'     => 'select',
    'required' => true,
    'error'    => 'Choose a contact preference.',
    'options'  => [
      [
        'value' => '',
        'label' => 'Choose a preference',
      ],
      [
        'value' => 'email',
        'label' => 'Email',
      ],
      [
        'value' => 'phone',
        'label' => 'Phone',
      ],
    ],
  ],
];


$design_select_rules = [
  'do'   => [
    'Use a select for one form value from a list.',
    'Start with a prompt option, such as Choose a preference, until a value is chosen.',
    'Use radios instead when there are only a few options and all of them should stay visible.',
  ],
  'dont' => [
    'Use a select for actions or navigation; use a dropdown.',
    'Preselect a value the person has not confirmed.',
  ],
];
?>
<section id="design-select" aria-labelledby="design-select-title"
  class="design-section py-10 border-t border-line scroll-mt-6 js-component-design-section">
  <?php component('components/design/section-header', [
    'id'          => 'design-select',
    'title'       => 'Select',
    'description' => 'Use selects to choose one value from a list. Show a clear prompt before a choice is made and '
                   . 'keep the selected value visible.',
    'sources'     => ['views/components/forms/field.php'],
  ]); ?>
  <div class="section-content grid gap-8 mt-8">
    <div class="section-demo grid gap-6 p-8 rounded-control border border-line bg-surface js-component-design-demo">
      <h3 class="section-demo-title text-xl font-semibold color-strong">Select States</h3>
      <div class="form-examples grid gap-6 md:grid-cols-2">
        <div class="form-example">
          <h4 class="form-example-title mb-3 font-medium color-default">Empty Prompt</h4>
          <?php component('forms/field', $design_fields['state-select']); ?>
        </div>
        <div class="form-example">
          <h4 class="form-example-title mb-3 font-medium color-default">Selected</h4>
          <?php component('forms/field', $design_fields['state-selected']); ?>
        </div>
        <div class="form-example">
          <h4 class="form-example-title mb-3 font-medium color-default">Disabled</h4>
          <?php component('forms/field', $design_fields['state-select-disabled']); ?>
        </div>
        <div class="form-example">
          <h4 class="form-example-title mb-3 font-medium color-default">Error</h4>
          <?php component('forms/field', $design_fields['state-select-error']); ?>
        </div>
        <div class="form-example">
          <h4 class="form-example-title mb-3 font-medium color-default">Small (32px)</h4>
          <?php component('forms/field', array_merge($design_fields['state-selected'], [
            'id'   => 'state-selected-small',
            'size' => 'small',
          ])); ?>
        </div>
      </div>
    </div>
    <div class="section-demo grid gap-6 p-8 rounded-control border border-line bg-surface js-component-design-demo">
      <h3 class="section-demo-title text-xl font-semibold color-strong">Do &amp; Don&rsquo;t</h3>
      <?php component('components/design/guide-rules', $design_select_rules); ?>
    </div>
  </div>
</section>
