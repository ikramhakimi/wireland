<?php

$design_radius_roles = [
  ['label' => 'Mark',    'class' => 'rounded-mark',    'value' => '2px',  'use' => 'Status squares, markers'],
  ['label' => 'Inset',   'class' => 'rounded-inset',   'value' => '4px',  'use' => 'Menu items, bubble tails'],
  ['label' => 'Control', 'class' => 'rounded-control', 'value' => '6px',  'use' => 'Button, input, badge, alert'],
  ['label' => 'Panel',   'class' => 'rounded-panel',   'value' => '8px',  'use' => 'Card, modal, dropdown, drawer'],
  ['label' => 'Surface', 'class' => 'rounded-surface', 'value' => '12px', 'use' => 'Feature card, chat bubble'],
  ['label' => 'Pill',    'class' => 'rounded-full',    'value' => 'full', 'use' => 'Chip, switch, avatar, dot'],
];

$design_radius_steps = [
  [
    'title' => 'Name the role',
    'text'  => 'Ask what the element is, not how round it should look. A button is a control, a card is a panel, '
             . 'a public feature card or chat bubble is a surface.',
  ],
  [
    'title' => 'Check the parent',
    'text'  => 'Inside a rounded container, go one step down: surface, panel, control, inset. '
             . 'A control in a panel, a menu item (inset) in a dropdown (panel).',
  ],
  [
    'title' => 'Use the component prop',
    'text'  => 'Components that change radius with size already do it: card radius (default or small), '
             . 'thumbnail size. Set the prop instead of adding a class.',
  ],
  [
    'title' => 'Keep the role on every side',
    'text'  => 'Side and corner variants use the same names: rounded-t-surface for a bottom drawer, '
             . 'rounded-surface with rounded-tr-inset for a bubble tail.',
  ],
];

$design_radius_rules = [
  'do'   => [
    'Pick rounded-mark, -inset, -control, -panel or -surface by role.',
    'Go one step down for each nested level.',
    'Use rounded-full only for pills and circles: chips, switches, avatars, dots.',
    'Set the card radius or thumbnail size prop instead of overriding the class.',
  ],
  'dont' => [
    'Use raw rounded, rounded-sm, -md, -lg or -xl. They bypass the tokens.',
    'Go above 12px. There is no rounded-2xl or rounded-3xl.',
    'Give a nested element the same or a larger radius than its parent.',
    'Put rounded-full on cards, panels or other large containers.',
  ],
];

?>
<section id="design-borders" aria-labelledby="design-borders-title"
  class="design-section py-10 border-t border-line scroll-mt-6 js-component-design-section">
  <?php component('components/design/section-header', [
    'id'          => 'design-borders',
    'title'       => 'Borders & Radius',
    'description' => 'Use borders to define edges and pick the corner radius by role, never by size. 12px '
                   . '(surface) is the largest radius; pills and circles use rounded-full. Nested elements go one '
                   . 'step down: surface, panel, control, inset.',
    'sources'     => ['assets/css/foundations.css', 'docs/radius-tokens.md'],
  ]); ?>
  <div class="section-content grid gap-8 mt-8">
    <div class="section-demo grid gap-6 p-8 rounded-control border border-line bg-surface js-component-design-demo">
      <h3 class="section-demo-title text-xl font-semibold color-strong">
        Borders &amp; Radius
      </h3>
      <div class="section-demo-body">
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

    <div class="section-demo grid gap-6 p-8 rounded-control border border-line bg-surface js-component-design-demo">
      <h3 class="section-demo-title text-xl font-semibold color-strong">Applying Radius</h3>
      <?php component('components/design/guide-steps', ['steps' => $design_radius_steps]); ?>
    </div>

    <div class="section-demo grid gap-6 p-8 rounded-control border border-line bg-surface js-component-design-demo">
      <h3 class="section-demo-title text-xl font-semibold color-strong">
        Do &amp; Don&rsquo;t
      </h3>
      <div class="guide-pairs grid gap-6">
        <div class="guide-pair grid gap-4 sm:grid-cols-2">
          <figure class="guide-example">
            <div aria-hidden="true"
              class="guide-example-stage flex items-center h-32 p-6 rounded-control bg-surface-muted">
              <div class="guide-example-panel flex items-center gap-3 w-full p-3 rounded-panel border border-line
                bg-surface">
                <span class="size-10 rounded-control bg-tone-200"></span>
                <span class="h-3 w-24 rounded-inset bg-tone-200"></span>
              </div>
            </div>
            <?php component('components/design/guide-caption', [
              'type' => 'do',
              'text' => 'panel, then control, then inset.',
            ]); ?>
          </figure>
          <figure class="guide-example">
            <div aria-hidden="true"
              class="guide-example-stage flex items-center h-32 p-6 rounded-control bg-surface-muted">
              <div class="guide-example-panel flex items-center gap-3 w-full p-1 rounded-panel border border-line
                bg-surface">
                <span class="h-14 w-full rounded-surface bg-tone-200"></span>
              </div>
            </div>
            <?php component('components/design/guide-caption', [
              'type' => 'dont',
              'text' => 'a surface inside a panel. The inner corners bulge past the outer ones.',
            ]); ?>
          </figure>
        </div>

        <div class="guide-pair grid gap-4 sm:grid-cols-2">
          <figure class="guide-example">
            <div class="guide-example-stage flex items-center gap-2 h-32 p-6 rounded-control bg-surface-muted">
              <span class="px-3 py-1 text-sm rounded-full border border-line-strong bg-surface">Skin care</span>
              <span class="px-3 py-1 text-sm rounded-full border border-line-strong bg-surface">Hair care</span>
            </div>
            <?php component('components/design/guide-caption', [
              'type' => 'do',
              'text' => 'rounded-full for chips and pills.',
            ]); ?>
          </figure>
          <figure class="guide-example">
            <div class="guide-example-stage flex items-center h-32 p-6 rounded-control bg-surface-muted">
              <div class="w-full px-6 py-4 rounded-full border border-line bg-surface">
                <p class="text-sm font-medium color-strong">Order summary</p>
                <p class="text-sm color-muted">3 items, RM 240</p>
              </div>
            </div>
            <?php component('components/design/guide-caption', [
              'type' => 'dont',
              'text' => 'rounded-full on a card. Use rounded-panel.',
            ]); ?>
          </figure>
        </div>
      </div>

      <?php component('components/design/guide-rules', $design_radius_rules); ?>
    </div>
  </div>
</section>
