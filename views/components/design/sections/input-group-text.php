<?php

$input_group_text_examples = [
  [
    'id' => 'group-text-select', 'label' => 'With Dropdown', 'before' => 'RM', 'placeholder' => '0.00',
    'select' => [
      'id' => 'group-text-select-percent', 'label' => 'Discount Percentage', 'name' => 'demo_discount_percent',
      'value' => '',
      'options' => [
        ['value' => '', 'label' => 'Custom'],
        ['value' => '5', 'label' => '5%'],
        ['value' => '10', 'label' => '10%'],
        ['value' => '15', 'label' => '15%'],
        ['value' => '20', 'label' => '20%'],
      ],
    ],
  ],
  ['id' => 'group-text-before', 'label' => 'Before', 'before' => 'RM', 'placeholder' => '0.00', 'inputmode' => 'decimal'],
  ['id' => 'group-text-after', 'label' => 'After', 'after' => 'kg', 'placeholder' => '0', 'inputmode' => 'decimal'],
  ['id' => 'group-text-combined', 'label' => 'Combined', 'before' => 'RM', 'after' => 'RM 150.00', 'placeholder' => '0.00', 'inputmode' => 'decimal'],
];

?>
<section id="design-input-group-text" aria-labelledby="design-input-group-text-title"
  class="design-section py-10 border-t border-line scroll-mt-6 js-component-design-section">
  <?php component('components/design/section-header', [
    'id'          => 'design-input-group-text',
    'title'       => 'Input Group Text',
    'description' => 'Keep currency, units or reference values visible before or after an input. The surrounding '
                   . 'text cannot be edited.',
    'sources'     => ['views/components/forms/input-group.php'],
  ]); ?>
  <div class="section-content grid gap-8 mt-8">
    <div class="section-demo grid min-w-0 gap-8 p-8 rounded-control border border-line bg-surface-muted
      js-component-design-demo">
      <?php foreach ($input_group_text_examples as $example): ?>
        <div class="input-group-example min-w-0 max-w-xl">
          <?php component('forms/input-group', $example); ?>
        </div>
      <?php endforeach; ?>
      <p class="section-demo-note max-w-3xl leading-relaxed color-default">
        Set <code>before</code> for a prefix, <code>after</code> for a suffix, or both for combined.
        Only the input value is submitted; text stays visible while typing. Use short affixes.
        Add <code>'size' => 'small'</code> for a 32px group.
      </p>
    </div>
    <div class="section-demo grid gap-6 grid min-w-0 gap-8 p-8 rounded-control border border-line bg-surface-muted
      js-component-design-demo">
      <h3 class="section-demo-title text-xl font-semibold color-strong">Small (32 px)</h3>
      <?php foreach ($input_group_text_examples as $example): ?>
        <?php

        $example['id']   .= '-small';
        $example['size']  = 'small';

        if (isset($example['select'])) {
          $example['select']['id'] .= '-small';
        }

        ?>
        <div class="input-group-example min-w-0 max-w-xl">
          <?php component('forms/input-group', $example); ?>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
