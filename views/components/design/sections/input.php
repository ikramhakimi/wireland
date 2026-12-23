<?php

$design_fields = [
  'state-default' => [
    'id'          => 'state-default',
    'label'       => 'Full name',
    'value'       => '',
    'placeholder' => 'Enter your name',
    'required'    => true,
    'helper'      => 'Start with an empty field.',
  ],
  'state-filled' => [
    'id'    => 'state-filled',
    'label' => 'Full name',
    'value' => 'Alex Morgan',
  ],
  'state-readonly' => [
    'id'       => 'state-readonly',
    'label'    => 'Account reference',
    'value'    => 'REF-001',
    'readonly' => true,
    'helper'   => 'Visible and selectable, but cannot be edited.',
  ],
  'state-disabled' => [
    'id'       => 'state-disabled',
    'label'    => 'Account reference',
    'value'    => 'Unavailable',
    'disabled' => true,
    'helper'   => 'Not editable or included in form submission.',
  ],
  'state-email' => [
    'id'       => 'state-email',
    'label'    => 'Email address',
    'type'     => 'email',
    'value'    => 'alex@',
    'required' => true,
    'error'    => 'Enter a valid email address.',
  ],
  'state-password' => [
    'id'           => 'state-password',
    'label'        => 'Password',
    'type'         => 'password',
    'value'        => '',
    'placeholder'  => 'Enter your password',
    'autocomplete' => 'new-password',
    'required'     => true,
    'helper'       => 'Demo only; password requirements are not defined here.',
  ],
  'state-password-error' => [
    'id'       => 'state-password-error',
    'label'    => 'Password',
    'type'     => 'password',
    'value'    => '',
    'required' => true,
    'error'    => 'Enter your password.',
  ],
];


$design_input_rules = [
  'do'   => [
    'Give every field a visible label; use label_hidden only when the context names it, such as a finder.',
    'Put format hints in helper text, not in the placeholder.',
    'Show the error under the field and say how to fix it.',
    'Use the small size only in compact toolbars and filters.',
  ],
  'dont' => [
    'Use the placeholder as the label.',
    'Mix default and small fields in one form.',
    'Write raw input markup; render forms/field.',
  ],
];
?>
<section id="design-input" aria-labelledby="design-input-title"
  class="design-section py-10 border-t border-line scroll-mt-6 js-component-design-section">
  <?php component('components/design/section-header', [
    'id'          => 'design-input',
    'title'       => 'Input',
    'description' => 'Use inputs for short, single-line values such as names, email addresses, and passwords. Keep '
                   . 'filled, read-only, disabled, and error states easy to distinguish.',
    'sources'     => ['views/components/forms/field.php'],
  ]); ?>
  <div class="section-content grid gap-8 mt-8">
    <div class="section-demo grid gap-6 p-8 rounded-control border border-line bg-surface js-component-design-demo">
      <h3 class="section-demo-title text-xl font-semibold color-strong">Input States</h3>
      <div class="form-examples grid gap-6 md:grid-cols-2">
        <div class="form-example">
          <h4 class="form-example-title mb-3 font-medium color-default">Default &amp; Required</h4>
          <?php component('forms/field', $design_fields['state-default']); ?>
        </div>
        <div class="form-example">
          <h4 class="form-example-title mb-3 font-medium color-default">Filled</h4>
          <?php component('forms/field', $design_fields['state-filled']); ?>
        </div>
        <div class="form-example">
          <h4 class="form-example-title mb-3 font-medium color-default">Read-only</h4>
          <?php component('forms/field', $design_fields['state-readonly']); ?>
        </div>
        <div class="form-example">
          <h4 class="form-example-title mb-3 font-medium color-default">Disabled</h4>
          <?php component('forms/field', $design_fields['state-disabled']); ?>
        </div>
        <div class="form-example">
          <h4 class="form-example-title mb-3 font-medium color-default">Email Error</h4>
          <?php component('forms/field', $design_fields['state-email']); ?>
        </div>
        <div class="form-example">
          <h4 class="form-example-title mb-3 font-medium color-default">Password</h4>
          <?php component('forms/field', $design_fields['state-password']); ?>
        </div>
        <div class="form-example">
          <h4 class="form-example-title mb-3 font-medium color-default">Password Error</h4>
          <?php component('forms/field', $design_fields['state-password-error']); ?>
        </div>
        <div class="form-example">
          <h4 class="form-example-title mb-3 font-medium color-default">Small (32px)</h4>
          <?php component('forms/field', array_merge($design_fields['state-filled'], [
            'id'   => 'state-filled-small',
            'size' => 'small',
          ])); ?>
        </div>
      </div>
    </div>
    <div class="section-demo grid gap-6 p-8 rounded-control border border-line bg-surface js-component-design-demo">
      <h3 class="section-demo-title text-xl font-semibold color-strong">Do &amp; Don&rsquo;t</h3>
      <?php component('components/design/guide-rules', $design_input_rules); ?>
    </div>
  </div>
</section>
