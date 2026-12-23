<?php

$button_sizes = [
  'xs'     => 'Size : Extra Small (28px)',
  'small'  => 'Size : Small (32px)',
  'medium' => 'Size : Medium (40px) - Default',
  'large'  => 'Size : Large (48px)',
];

$button_colors = [
  'default'            => 'Button Default',
  'primary'            => 'Button Primary',
  'secondary'          => 'Button Secondary',
  'ghost'              => 'Button Ghost',
  'gradient-default'   => 'Button Gradient Default',
  'gradient-primary'   => 'Button Gradient Primary',
  'gradient-secondary' => 'Button Gradient Secondary',
];

$button_examples = [
  'text' => [
    'label'   => 'Button',
    'element' => 'button',
  ],
  'leading' => [
    'label'         => 'Button',
    'element'       => 'button',
    'icon'          => 'check-line',
    'icon_position' => 'start',
  ],
  'trailing' => [
    'label'   => 'Button',
    'href'    => '#design-form-states',
    'icon'    => 'arrow-right-line',
  ],
  'pill' => [
    'variant' => 'pill',
    'label' => 'Button',
    'href'  => '#design-form-states',
  ],
  'disabled' => [
    'label'    => 'Button',
    'element'  => 'button',
    'disabled' => true,
  ],
  'loading' => [
    'label'   => 'Button',
    'element' => 'button',
    'loading' => true,
  ],
];

$button_icon_examples = [
  [
    'label'   => 'View Client',
    'element' => 'button',
    'variant' => 'icon-only',
    'icon'    => 'eye-line',
  ],
  [
    'label'   => 'Edit Client',
    'element' => 'button',
    'variant' => 'icon-only',
    'icon'    => 'edit-line',
  ],
  [
    'label'   => 'More Actions',
    'element' => 'button',
    'variant' => 'icon-only',
    'icon'    => 'more-2-fill',
  ],
];


$design_button_rules = [
  'do'   => [
    'Use one primary button for the main action in a view; use secondary or default for the rest.',
    'Set element to a with an href for navigation, and button for actions on the page.',
    'Give icon-only buttons a label; it becomes the accessible name and the native tooltip.',
    'Use loading while an action runs; it keeps the label and the width.',
  ],
  'dont' => [
    'Place two primary buttons side by side.',
    'Use ghost for a main action; it is for quiet row actions.',
    'Override button padding, radius, colors or font size with extra classes.',
    'Disable a button without saying nearby what the person needs to do.',
  ],
];
?>
<section id="design-buttons" aria-labelledby="design-buttons-title"
  class="design-section py-10 border-t border-line scroll-mt-6 js-component-design-section">
  <?php component('components/design/section-header', [
    'id'          => 'design-buttons',
    'title'       => 'Buttons',
    'description' => 'Use buttons to perform actions. Choose a size, color, and icon treatment that suits the '
                   . 'action, and show when a button is disabled or loading.',
    'sources'     => ['views/components/button.php'],
  ]); ?>
  <div class="section-content grid gap-8 mt-8">
    <?php foreach ($button_colors as $button_color => $button_color_label): ?>
      <section class="section-demo grid gap-6 p-8 rounded-control border border-line bg-surface
        js-component-design-demo">
        <h3 class="section-demo-title text-xl font-semibold color-strong"><?= e($button_color_label); ?></h3>
        <div class="button-sizes grid gap-10">
          <?php foreach ($button_sizes as $button_size => $button_size_label): ?>
            <section class="button-size" aria-label="<?= e($button_color_label . ' / ' . $button_size_label); ?>">
              <h4 class="button-size-title font-medium color-default"><?= e($button_size_label); ?></h4>
              <div class="button-examples flex flex-wrap items-center gap-4 mt-3">
                <?php foreach ($button_examples as $button_example): ?>
                  <?php component('button', array_merge($button_example, [
                    'size'  => $button_size,
                    'color' => $button_color,
                  ])); ?>
                <?php endforeach; ?>
              </div>
            </section>
          <?php endforeach; ?>
        </div>
      </section>
    <?php endforeach; ?>
    <section class="section-demo grid gap-6 p-8 rounded-control border border-line bg-surface js-component-design-demo">
      <header class="section-demo-header">
        <h3 class="section-demo-title text-xl font-semibold color-strong">Button Icon</h3>
        <p class="section-demo-description max-w-3xl mt-2 leading-relaxed color-default">
          Use the icon-only variant with an icon and a descriptive label. The label stays available to
          screen readers and appears as a native tooltip.
        </p>
      </header>
      <div class="button-sizes grid gap-10">
        <?php foreach ($button_sizes as $button_size => $button_size_label): ?>
          <section class="button-size" aria-label="<?= e('Button Icon / ' . $button_size_label); ?>">
            <h4 class="button-size-title font-medium color-default"><?= e($button_size_label); ?></h4>
            <div class="button-examples flex flex-wrap items-center gap-4 mt-3">
              <?php foreach ($button_colors as $button_color => $button_color_label): ?>
                <div class="button-group flex items-center gap-2" role="group" aria-label="<?= e($button_color_label); ?>">
                  <?php foreach ($button_icon_examples as $button_example): ?>
                    <?php component('button', array_merge($button_example, [
                      'size'  => $button_size,
                      'color' => $button_color,
                    ])); ?>
                  <?php endforeach; ?>
                </div>
              <?php endforeach; ?>
            </div>
          </section>
        <?php endforeach; ?>
      </div>
    </section>
    <div class="section-demo grid gap-6 p-8 rounded-control border border-line bg-surface js-component-design-demo">
      <h3 class="section-demo-title text-xl font-semibold color-strong">Do &amp; Don&rsquo;t</h3>
      <?php component('components/design/guide-rules', $design_button_rules); ?>
    </div>
  </div>
</section>
