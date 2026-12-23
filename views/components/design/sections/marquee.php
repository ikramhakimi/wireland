<?php

$highlight_widths = ['w-48', 'w-80', 'w-56', 'w-96', 'w-64', 'w-72'];

$design_marquees = [
  [
    'id'              => 'design-marquee-highlights',
    'label'           => 'Sample highlights',
    'class'           => '-mx-5 [&_.marquee-controls]:px-5',
    'autoplay_mobile' => false,
    'render_items'    => function () use ($highlight_widths): void {
      ?>
      <?php foreach ($highlight_widths as $item_index => $item_width): ?>
        <article class="card flex items-end <?= e($item_width); ?> h-64 p-5 rounded-surface bg-tone-200">
          <h3 class="card-title font-medium color-strong">Highlight <?= e($item_index + 1); ?></h3>
        </article>
      <?php endforeach; ?>
      <?php
    },
  ],
  [
    'id'              => 'design-marquee-testimonials',
    'label'           => 'Sample testimonials',
    'speed'           => 40,
    'autoplay_mobile' => true,
    'fades'           => true,
    'render_items'    => function (): void {
      ?>
      <?php for ($item_index = 1; $item_index <= 6; $item_index++): ?>
        <article class="card flex flex-col justify-between gap-6 w-80 min-h-48 p-5 rounded-panel border border-line bg-surface">
          <p class="card-text color-default">Sample testimonial content for reviewing the scrolling layout.</p>
          <p class="card-label text-xs font-medium color-muted">Sample <?= e($item_index); ?></p>
        </article>
      <?php endfor; ?>
      <?php
    },
  ],
];

?>
<section id="design-marquee" aria-labelledby="design-marquee-title"
  class="design-section py-10 border-t border-line scroll-mt-6 js-component-design-section">
  <?php component('components/design/section-header', [
    'id'          => 'design-marquee',
    'title'       => 'Marquee',
    'description' => 'Highlights scroll manually on mobile and autoplay on desktop; testimonials autoplay on both. '
                   . 'Pause stops autoplay and Previous and Next browse items. Hover and keyboard focus pause '
                   . 'motion; reduced-motion preferences use manual scrolling.',
    'sources'     => ['views/components/marquee.php', 'assets/js/marquee.js'],
  ]); ?>
  <div class="section-content grid gap-8 mt-8">
    <?php foreach ($design_marquees as $marquee_config): ?>
      <div class="section-demo grid gap-6 min-w-0 p-8 rounded-control border border-line bg-surface-muted
        js-component-design-demo">
        <h3 class="section-demo-title text-xl font-semibold color-strong">
          <?= e($marquee_config['label']); ?>
        </h3>
        <?php component('marquee', $marquee_config); ?>
      </div>
    <?php endforeach; ?>
  </div>
</section>
