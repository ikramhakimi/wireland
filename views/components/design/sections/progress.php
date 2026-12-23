<?php

$design_progress_examples = [
  [
    'title' => 'Default',
    'note'  => 'Example: a doctor’s review queue for the day.',
    'data'  => ['label' => 'Reviews today', 'value' => 18, 'max' => 30, 'value_text' => '18 of 30 done'],
  ],
  [
    'title' => 'Attention',
    'note'  => 'Switch to Attention when someone needs to act soon. Example: stock running low.',
    'data'  => [
      'label'      => 'Hair Density Tonic stock',
      'value'      => 4,
      'max'        => 50,
      'value_text' => '4 units left',
      'tone'       => 'attention',
    ],
  ],
  [
    'title' => 'Client Treatment',
    'note'  => 'Example: days into a treatment supply on the client account.',
    'data'  => ['label' => 'Day 18 of 30', 'value' => 18, 'max' => 30, 'value_text' => '12 days of supply left'],
  ],
];

?>
<section id="design-progress" aria-labelledby="design-progress-title"
  class="design-section py-10 border-t border-line scroll-mt-6 js-component-design-section">
  <?php component('components/design/section-header', [
    'id'          => 'design-progress',
    'title'       => 'Progress',
    'description' => 'Use a progress bar to show how far along something is, such as a review queue, stock level, '
                   . 'setup or treatment days. Keep the value in text beside the bar. Switch to Attention when '
                   . 'someone needs to act soon.',
    'sources'     => ['views/components/progress.php'],
  ]); ?>
  <div class="section-content grid gap-8 mt-8">
    <?php foreach ($design_progress_examples as $design_example): ?>
      <div class="section-demo grid gap-6 p-8 rounded-control border border-line bg-surface js-component-design-demo">
        <h3 class="section-demo-title text-xl font-semibold color-strong">
          <?= e($design_example['title']); ?>
        </h3>
        <?php component('progress', $design_example['data']); ?>
        <p class="section-demo-note max-w-3xl leading-relaxed color-default"><?= e($design_example['note']); ?></p>
      </div>
    <?php endforeach; ?>
  </div>
</section>
