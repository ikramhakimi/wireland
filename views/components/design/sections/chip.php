<?php

// Chip demos: short selections inside a form. Badges stay for read-only status.
$design_chip_examples = [
  [
    'title' => 'Sizes',
    'note'  => 'size sets the label text: xs (text-xs), sm (text-sm) or default (text-base). Every size keeps '
      . 'the 32px height.',
    'items' => [
      ['label' => 'Hair Care', 'size' => 'xs', 'removable' => true],
      ['label' => 'Hair Care', 'size' => 'sm', 'removable' => true],
      ['label' => 'Hair Care', 'removable' => true],
    ],
  ],
  [
    'title' => 'Removable',
    'note'  => 'One button per chip: the whole chip removes the selection and is as tall as a small button (32px). '
      . 'Name the action for screen readers with remove_label. The caller updates the related control, for '
      . 'example unticking an answer.',
    'items' => [
      ['label' => 'Scalp · Itchy, Flaky', 'removable' => true, 'remove_label' => 'Remove Scalp'],
      ['label' => 'Onset · Less than 6 months ago', 'removable' => true, 'remove_label' => 'Remove Onset'],
      ['label' => 'Hair Care', 'removable' => true],
    ],
  ],
  [
    'title' => 'Static',
    'note'  => 'A selection shown without an action, such as a summary of chosen filters. For status, use a badge.',
    'items' => [
      ['label' => 'Prescription'],
      ['label' => 'Delivered this week'],
    ],
  ],
];

?>
<section id="design-chips" aria-labelledby="design-chips-title"
  class="design-section py-10 border-t border-line scroll-mt-6 js-component-design-section">
  <?php component('components/design/section-header', [
    'id'          => 'design-chips',
    'title'       => 'Chips',
    'description' => 'Use chips for short selections inside a form, such as the answers a doctor’s question is '
                   . 'about or an applied filter. A removable chip is one button that removes its selection. Show '
                   . 'several chips in a wrapping list. For read-only status or category labels, use a badge '
                   . 'instead.',
    'sources'     => ['views/components/chip.php'],
  ]); ?>
  <div class="section-content grid gap-8 mt-8">
    <?php foreach ($design_chip_examples as $design_example): ?>
      <div class="section-demo grid gap-6 p-8 rounded-control border border-line bg-surface js-component-design-demo">
        <h3 class="section-demo-title text-xl font-semibold color-strong">
          <?= e($design_example['title']); ?>
        </h3>
        <ul class="section-demo-row flex flex-wrap gap-2" role="list">
          <?php foreach ($design_example['items'] as $design_chip): ?>
            <li><?php component('chip', $design_chip); ?></li>
          <?php endforeach; ?>
        </ul>
        <p class="section-demo-note max-w-3xl leading-relaxed color-default"><?= e($design_example['note']); ?></p>
      </div>
    <?php endforeach; ?>
  </div>
</section>
