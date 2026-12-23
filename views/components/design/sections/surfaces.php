<?php

$design_surfaces = [
  ['label' => 'Zinc 100', 'class' => 'border border-line bg-surface-muted', 'code' => 'bg-surface-muted',
    'note' => 'Dashboard page background. Consumer cards and sections.', 'invert' => false],
  ['label' => 'White', 'class' => 'border border-line bg-surface', 'code' => 'bg-surface border-line',
    'note' => 'Consumer page background. Dashboard cards, forms, and tables.', 'invert' => false],
  ['label' => 'Subtle', 'class' => 'border border-line bg-surface-subtle', 'code' => 'bg-surface-subtle',
    'note' => 'Read-only fields and upload areas inside a panel.', 'invert' => false],
  ['label' => 'Dark', 'class' => 'bg-surface-inverse', 'code' => 'bg-surface-inverse',
    'note' => 'Dark sections. Pair with color-invert-* text.', 'invert' => true],
  ['label' => 'Media', 'class' => 'bg-surface-media', 'code' => 'bg-surface-media',
    'note' => 'Video and image frames before media loads.', 'invert' => true],
];

// Layers are listed outside in; each one renders inside the previous layer.
$design_layering = [
  [
    'title'  => 'Consumer Pages',
    'note'   => 'Website and client-facing pages. The page is white; cards and sections step down to zinc 100.',
    'layers' => [
      ['label' => 'Page', 'class' => 'border border-line bg-surface', 'code' => 'bg-surface'],
      ['label' => 'Card or section', 'class' => 'bg-surface-muted', 'code' => 'bg-surface-muted'],
    ],
  ],
  [
    'title'  => 'Dashboard Pages',
    'note'   => 'Client, Doctor, and Admin dashboards. The page is zinc 100; panels sit on top in white.',
    'layers' => [
      ['label' => 'Page', 'class' => 'border border-line bg-surface-muted', 'code' => 'bg-surface-muted'],
      ['label' => 'Panel', 'class' => 'border border-line bg-surface', 'code' => 'bg-surface'],
      ['label' => 'Subtle', 'class' => 'border border-line bg-surface-subtle', 'code' => 'bg-surface-subtle'],
    ],
  ],
];

$design_status_surfaces = [
  ['label' => 'Info', 'class' => 'border border-primary-line-subtle bg-primary-surface',
    'title' => 'color-primary', 'code' => 'bg-primary-surface border-primary-line-subtle'],
  ['label' => 'Positive', 'class' => 'border border-positive-line-subtle bg-positive-surface',
    'title' => 'color-positive', 'code' => 'bg-positive-surface border-positive-line-subtle'],
  ['label' => 'Attention', 'class' => 'border border-warning-line-subtle bg-warning-surface',
    'title' => 'color-warning', 'code' => 'bg-warning-surface border-warning-line-subtle'],
  ['label' => 'Negative', 'class' => 'border border-negative-line-subtle bg-negative-surface',
    'title' => 'color-negative', 'code' => 'bg-negative-surface border-negative-line-subtle'],
];

?>
<section id="design-surfaces" aria-labelledby="design-surfaces-title"
  class="design-section py-10 border-t border-line scroll-mt-6 js-component-design-section">
  <?php component('components/design/section-header', [
    'id'          => 'design-surfaces',
    'title'       => 'Surfaces',
    'description' => 'Use surfaces to separate the page background from controls and panels. Keep related content '
                   . 'on the same surface, and step up one layer at a time: page, then panel, then subtle.',
    'source_note' => 'Tailwind utilities',
    'sources'     => ['views/components/alert.php', 'views/components/navbar.php'],
  ]); ?>
  <div class="section-content grid gap-8 mt-8">
    <div class="section-demo grid gap-6 p-8 rounded-control border border-line bg-surface js-component-design-demo">
      <h3 class="section-demo-title text-xl font-semibold color-strong">Surface Backgrounds</h3>
      <div class="surface-examples grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        <?php foreach ($design_surfaces as $surface) : ?>
          <div class="surface-sample p-5 rounded-control <?= e($surface['class']); ?>">
            <p class="surface-label font-medium <?= $surface['invert'] ? 'color-invert-strong' : 'color-strong'; ?>">
              <?= e($surface['label']); ?>
            </p>
            <p class="surface-note mt-1 <?= $surface['invert'] ? 'color-invert-default' : 'color-default'; ?>">
              <?= e($surface['note']); ?>
            </p>
            <code class="surface-code block mt-2 text-xs <?= $surface['invert'] ? 'color-invert-muted' : 'color-muted'; ?>">
              <?= e($surface['code']); ?>
            </code>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
    <div class="section-demo grid gap-6 p-8 rounded-control border border-line bg-surface js-component-design-demo">
      <header class="section-demo-header">
        <h3 class="section-demo-title text-xl font-semibold color-strong">Layering</h3>
        <p class="section-demo-description max-w-3xl mt-2 leading-relaxed color-default">
          Consumer and dashboard pages start from opposite backgrounds. Each layer sits inside the one before it,
          and the same text colors work on every layer.
        </p>
      </header>
      <div class="surface-layering grid gap-6 lg:grid-cols-2">
        <?php foreach ($design_layering as $context) : ?>
          <div class="surface-context">
            <h4 class="surface-context-title font-semibold color-strong"><?= e($context['title']); ?></h4>
            <p class="surface-context-note mt-1 text-xs"><?= e($context['note']); ?></p>
            <div class="surface-context-demo mt-4">
              <?php foreach ($context['layers'] as $layer) : ?>
                <div class="surface-layer mt-3 p-5 rounded-control first:mt-0 <?= e($layer['class']); ?>">
                  <p class="surface-layer-label text-xs font-medium color-muted">
                    <?= e($layer['label']); ?> · <code><?= e($layer['code']); ?></code>
                  </p>
                  <p class="surface-layer-text mt-3 text-base font-semibold color-strong">Your treatment plan</p>
                  <p class="surface-layer-text mt-1 color-default">
                    Follow your routine daily for best results.
                  </p>
                  <p class="surface-layer-text mt-1 text-xs color-muted">Updated 2 days ago</p>
                  <a href="#design-links" class="link inline-block mt-1">See full plan</a>
              <?php endforeach; ?>
              <?php foreach ($context['layers'] as $layer) : ?>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
      <p class="section-demo-note max-w-3xl leading-relaxed color-default">
        On bg-surface-muted, color-muted is about 4.4:1, just under the 4.5:1 minimum for small text. Use it there
        for non-essential labels only; use color-default for anything the user must read.
      </p>
    </div>
    <div class="section-demo grid gap-6 p-8 rounded-control border border-line bg-surface js-component-design-demo">
      <header class="section-demo-header">
        <h3 class="section-demo-title text-xl font-semibold color-strong">Overlay</h3>
        <p class="section-demo-description max-w-3xl mt-2 leading-relaxed color-default">
          Dims and lightly blurs the page behind drawers, menus, and modals. Use the same overlay everywhere. On a
          <code>&lt;dialog&gt;</code>, add the <code>backdrop:</code> prefix to both classes.
        </p>
      </header>
      <div class="surface-overlay-demo relative p-5 rounded-control border border-line bg-surface overflow-hidden">
        <p class="surface-label font-medium color-strong">Page content</p>
        <p class="surface-note mt-1 color-default">Content behind the overlay stays visible but inactive.</p>
        <div class="surface-overlay absolute inset-0 flex items-end p-5 bg-overlay/50 backdrop-blur-xs">
          <code class="surface-code text-xs color-invert-strong">bg-overlay/50 backdrop-blur-xs</code>
        </div>
      </div>
    </div>
    <div class="section-demo grid gap-6 p-8 rounded-control border border-line bg-surface js-component-design-demo">
      <header class="section-demo-header">
        <h3 class="section-demo-title text-xl font-semibold color-strong">Status Surfaces</h3>
        <p class="section-demo-description max-w-3xl mt-2 leading-relaxed color-default">
          Tinted surfaces for messages. Use the alert or badge component rather than these classes directly.
        </p>
      </header>
      <div class="surface-examples grid gap-6 sm:grid-cols-2">
        <?php foreach ($design_status_surfaces as $surface) : ?>
          <div class="surface-sample p-5 rounded-control <?= e($surface['class']); ?>">
            <p class="surface-label font-medium <?= e($surface['title']); ?>"><?= e($surface['label']); ?></p>
            <code class="surface-code block mt-2 text-xs color-muted"><?= e($surface['code']); ?></code>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>
