<?php

$design_radius_roles = [
  ['label' => 'Mark',    'class' => 'rounded-mark',    'value' => '2px',  'use' => 'Status squares, markers'],
  ['label' => 'Inset',   'class' => 'rounded-inset',   'value' => '4px',  'use' => 'Menu items, bubble tails'],
  ['label' => 'Control', 'class' => 'rounded-control', 'value' => '6px',  'use' => 'Button, input, badge, alert'],
  ['label' => 'Panel',   'class' => 'rounded-panel',   'value' => '8px',  'use' => 'Card, modal, dropdown, drawer'],
  ['label' => 'Surface', 'class' => 'rounded-surface', 'value' => '12px', 'use' => 'Feature card, chat bubble'],
  ['label' => 'Pill',    'class' => 'rounded-full',    'value' => 'full', 'use' => 'Chip, switch, avatar, dot'],
];

?>
<section id="design-borders" aria-labelledby="design-borders-title" class="section border-t border-line">
  <?php component('components/design/section-header', [
    'id'          => 'design-borders',
    'title'       => 'Borders & Radius',
    'description' => 'Use borders to define edges and pick the corner radius by role, never by size. '
                   . '12px (surface) is the largest radius; pills and circles use rounded-full. '
                   . 'Nested elements go one step down: surface, panel, control, inset.',
    'sources'     => ['assets/css/foundations.css', 'docs/radius-tokens.md'],
  ]); ?>
  <div class="section-content grid gap-10 mt-6 leading-relaxed">
    <div class="section-demo p-10 text-base rounded-control border border-line bg-surface">
      <h3 class="section-demo-title -ml-5 -mt-5 mb-10 text-title-sm font-semibold color-strong">
        Borders &amp; Radius
      </h3>
      <div class="shape-examples grid grid-cols-2 gap-6 sm:grid-cols-3 lg:grid-cols-6">
        <?php foreach ($design_radius_roles as $design_radius): ?>
          <div class="shape-example">
            <span class="shape-sample flex items-center justify-center h-16 px-4 font-medium color-strong
              <?= $design_radius['class']; ?> border border-line-strong"><?= e($design_radius['label']); ?></span>
            <code class="shape-code block mt-3 text-xs color-strong"><?= e($design_radius['class']); ?></code>
            <p class="shape-value mt-1 text-xs color-muted"><?= e($design_radius['value']); ?></p>
            <p class="shape-use mt-1 text-xs color-muted"><?= e($design_radius['use']); ?></p>
          </div>
        <?php endforeach; ?>
      </div>
      <code class="shape-code block mt-8 text-xs color-muted">border border-line-strong</code>
    </div>
  </div>
</section>
