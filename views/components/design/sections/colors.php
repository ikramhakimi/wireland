<?php

// Swatch classes stay literal so Tailwind can find them. Tokens live in assets/css/foundations.css;
// roles and the migration map are in docs/color-tokens.md.
$design_neutral_colors = [
  ['name' => 'surface · white', 'class' => 'border border-line bg-surface', 'code' => 'bg-surface',
    'role' => 'Consumer page; dashboard panels, cards, forms, and tables'],
  ['name' => 'surface-subtle · zinc 50', 'class' => 'border border-line bg-surface-subtle',
    'code' => 'bg-surface-subtle', 'role' => 'Read-only fields and upload areas'],
  ['name' => 'surface-muted · zinc 100', 'class' => 'bg-surface-muted', 'code' => 'bg-surface-muted',
    'role' => 'Dashboard page; consumer cards and sections; hover'],
  ['name' => 'surface-inverse · zinc 800', 'class' => 'bg-surface-inverse', 'code' => 'bg-surface-inverse',
    'role' => 'Dark sections, dark buttons, and tooltips'],
  ['name' => 'surface-inverse-strong · zinc 900', 'class' => 'bg-surface-inverse-strong',
    'code' => 'bg-surface-inverse-strong', 'role' => 'Darker controls and inverse panels'],
  ['name' => 'surface-media · zinc 950', 'class' => 'bg-surface-media', 'code' => 'bg-surface-media',
    'role' => 'Video and image frames before media loads'],
  ['name' => 'line-subtle · zinc 100', 'class' => 'bg-line-subtle', 'code' => 'border-line-subtle',
    'role' => 'Row borders in dense tables'],
  ['name' => 'line · zinc 200', 'class' => 'bg-line', 'code' => 'border-line', 'role' => 'Dividers and card borders'],
  ['name' => 'line-strong · zinc 300', 'class' => 'bg-line-strong', 'code' => 'border-line-strong',
    'role' => 'Input and control borders'],
  ['name' => 'line-inverse · zinc 800', 'class' => 'bg-line-inverse', 'code' => 'border-line-inverse',
    'role' => 'Borders on dark surfaces'],
  ['name' => 'selected · zinc 900', 'class' => 'bg-selected', 'code' => 'bg-selected border-selected',
    'role' => 'Selected, done, and progress states'],
  ['name' => 'overlay · zinc 950', 'class' => 'bg-overlay/50', 'code' => 'bg-overlay/50',
    'role' => 'Modal and drawer backdrops'],
];

$design_action_colors = [
  ['name' => 'primary · blue 600', 'class' => 'bg-primary', 'code' => 'bg-primary',
    'role' => 'Primary buttons and form focus'],
  ['name' => 'primary-hover · blue 700', 'class' => 'bg-primary-hover', 'code' => 'bg-primary-hover',
    'role' => 'Button hover'],
  ['name' => 'primary-pressed · blue 800', 'class' => 'bg-primary-pressed', 'code' => 'bg-primary-pressed',
    'role' => 'Button pressed and link hover'],
  ['name' => 'primary-light · blue 500', 'class' => 'bg-primary-light', 'code' => 'from-primary-light',
    'role' => 'Primary button gradient start'],
  ['name' => 'primary-dark · blue 900', 'class' => 'bg-primary-dark', 'code' => 'to-primary-dark',
    'role' => 'Pressed gradient end'],
  ['name' => 'primary-inverse · blue 400', 'class' => 'bg-primary-inverse', 'code' => 'border-primary-inverse',
    'role' => 'Focus border on dark surfaces'],
  ['name' => 'focus · blue 800', 'class' => 'bg-focus', 'code' => 'outline-focus',
    'role' => 'Focus outlines on light surfaces'],
  ['name' => 'focus-inverse · white', 'class' => 'border border-line bg-focus-inverse',
    'code' => 'outline-focus-inverse', 'role' => 'Focus outlines on dark surfaces'],
];

$design_chart_colors = [
  ['name' => 'chart-1 · zinc 800', 'class' => 'bg-chart-1', 'code' => 'bg-chart-1',
    'role' => 'Highlighted series or selected bar'],
  ['name' => 'chart-2 · zinc 400', 'class' => 'bg-chart-2', 'code' => 'bg-chart-2', 'role' => 'Base series and bars'],
  ['name' => 'chart-3 · blue 600', 'class' => 'bg-chart-3', 'code' => 'bg-chart-3', 'role' => 'Third series'],
  ['name' => 'chart-4 · amber 500', 'class' => 'bg-chart-4', 'code' => 'bg-chart-4', 'role' => 'Fourth series'],
  ['name' => 'chart-5 · emerald 600', 'class' => 'bg-chart-5', 'code' => 'bg-chart-5', 'role' => 'Fifth series'],
];

$design_status_tones = [
  [
    'title'  => 'Info',
    'note'   => 'Neutral updates and guidance. Info uses the primary tokens.',
    'colors' => [
      ['name' => 'primary-surface · blue 50', 'class' => 'border border-line bg-primary-surface',
        'code' => 'bg-primary-surface', 'role' => 'Badge and alert background'],
      ['name' => 'primary-line-subtle · blue 100', 'class' => 'border border-line bg-primary-line-subtle',
        'code' => 'border-primary-line-subtle', 'role' => 'Alert border'],
      ['name' => 'primary-line · blue 200', 'class' => 'bg-primary-line', 'code' => 'border-primary-line',
        'role' => 'Badge border'],
      ['name' => 'primary · blue 600', 'class' => 'bg-primary', 'code' => 'bg-primary', 'role' => 'Solid badge'],
      ['name' => 'primary-ink · blue 700', 'class' => 'bg-primary-ink', 'code' => 'color-primary',
        'role' => 'Text and icons'],
    ],
  ],
  [
    'title'  => 'Positive',
    'note'   => 'Success, approvals, and positive changes.',
    'colors' => [
      ['name' => 'positive-surface · emerald 50', 'class' => 'border border-line bg-positive-surface',
        'code' => 'bg-positive-surface', 'role' => 'Badge and alert background'],
      ['name' => 'positive-line-subtle · emerald 100', 'class' => 'border border-line bg-positive-line-subtle',
        'code' => 'border-positive-line-subtle', 'role' => 'Alert border'],
      ['name' => 'positive-line · emerald 200', 'class' => 'bg-positive-line', 'code' => 'border-positive-line',
        'role' => 'Badge border and comparison marks'],
      ['name' => 'positive · emerald 600', 'class' => 'bg-positive', 'code' => 'bg-positive',
        'role' => 'Solid badge and status dots'],
      ['name' => 'positive-ink · emerald 700', 'class' => 'bg-positive-ink', 'code' => 'color-positive',
        'role' => 'Text and icons'],
    ],
  ],
  [
    'title'  => 'Attention',
    'note'   => 'Items that need a look or an action soon.',
    'colors' => [
      ['name' => 'warning-surface · amber 50', 'class' => 'border border-line bg-warning-surface',
        'code' => 'bg-warning-surface', 'role' => 'Badge and alert background'],
      ['name' => 'warning-line-subtle · amber 100', 'class' => 'border border-line bg-warning-line-subtle',
        'code' => 'border-warning-line-subtle', 'role' => 'Alert border'],
      ['name' => 'warning-line · amber 200', 'class' => 'bg-warning-line', 'code' => 'border-warning-line',
        'role' => 'Badge border'],
      ['name' => 'warning · amber 600', 'class' => 'bg-warning', 'code' => 'bg-warning',
        'role' => 'Solid badge and progress bars'],
      ['name' => 'warning-ink · amber 700', 'class' => 'bg-warning-ink', 'code' => 'color-warning',
        'role' => 'Text and icons'],
    ],
  ],
  [
    'title'  => 'Negative',
    'note'   => 'Errors, rejections, and negative changes.',
    'colors' => [
      ['name' => 'negative-surface · red 50', 'class' => 'border border-line bg-negative-surface',
        'code' => 'bg-negative-surface', 'role' => 'Badge and alert background'],
      ['name' => 'negative-line-subtle · red 100', 'class' => 'border border-line bg-negative-line-subtle',
        'code' => 'border-negative-line-subtle', 'role' => 'Alert border'],
      ['name' => 'negative-line · red 200', 'class' => 'bg-negative-line', 'code' => 'border-negative-line',
        'role' => 'Badge border and comparison marks'],
      ['name' => 'negative · red 600', 'class' => 'bg-negative', 'code' => 'bg-negative', 'role' => 'Solid badge'],
      ['name' => 'negative-ink · red 700', 'class' => 'bg-negative-ink', 'code' => 'color-negative',
        'role' => 'Text and icons'],
    ],
  ],
];

$design_color_steps = [
  [
    'title' => 'Pick the surface first',
    'text'  => 'Public pages sit on surface, the dashboard on surface-muted. Cards and panels take the other one, '
             . 'so they stand off the page. Dark blocks use surface-inverse.',
  ],
  [
    'title' => 'Add lines by weight',
    'text'  => 'line for card borders and dividers, line-strong for inputs and controls, line-subtle for rows in '
             . 'dense tables, line-inverse on dark surfaces.',
  ],
  [
    'title' => 'Match text to the surface',
    'text'  => 'On light surfaces use color-strong, color-default and color-muted. On surface-inverse switch to '
             . 'color-invert-strong, -default and -muted. See Font Color.',
  ],
  [
    'title' => 'Keep primary and status for meaning',
    'text'  => 'Primary marks actions, links and focus. Status colors mark state and always come with a label '
             . 'or icon; use the badge and alert components to combine them.',
  ],
];

$design_color_rules = [
  'do'   => [
    'Use the semantic tokens: bg-surface-*, border-line-*, color-* and the status tokens.',
    'Use primary only for actions, links, selection and focus.',
    'Pair every status color with a label or an icon.',
    'Use color-invert-* text on surface-inverse.',
    'Use the badge and alert components for status instead of combining tokens by hand.',
  ],
  'dont' => [
    'Use raw shades such as bg-zinc-100, text-blue-600 or border-tone-200. Raw tone-* is only for the '
      . 'exceptions in docs/color-tokens.md (skeletons, tracks, placeholders).',
    'Use status colors for decoration or brand accents.',
    'Use color-muted for content that matters on surface-muted; it falls under 4.5:1 contrast there.',
    'Use pink, orange or violet outside decorative art.',
  ],
];

?>
<section id="design-colors" aria-labelledby="design-colors-title"
  class="design-section py-10 border-t border-line scroll-mt-6 js-component-design-section">
  <?php component('components/design/section-header', [
    'id'          => 'design-colors',
    'title'       => 'Colors',
    'description' => 'Choose colors by purpose: backgrounds, text, actions, and messages. Pair status colors with '
                   . 'clear text so meaning does not depend on color alone.',
    'sources'     => ['assets/css/foundations.css', 'views/components/badge.php', 'views/components/alert.php'],
  ]); ?>
  <div class="section-content grid gap-8 mt-8">
    <div class="section-demo grid gap-6 p-8 rounded-control border border-line bg-surface js-component-design-demo">
      <header class="section-demo-header">
        <h3 class="section-demo-title text-xl font-semibold color-strong">Neutral Palette</h3>
        <p class="section-demo-description max-w-3xl mt-2 leading-relaxed color-default">
          Surfaces and lines. Use the code label as the class reference; never the raw zinc shade.
        </p>
      </header>
      <div class="color-swatches grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-6">
        <?php foreach ($design_neutral_colors as $color) : ?>
          <div class="swatch">
            <div class="swatch-color h-20 rounded-surface <?= e($color['class']); ?>"></div>
            <p class="swatch-name mt-3 font-medium color-strong"><?= e($color['name']); ?></p>
            <p class="swatch-role mt-1 text-xs"><?= e($color['role']); ?></p>
            <code class="swatch-code block mt-1 text-xs color-muted"><?= e($color['code']); ?></code>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
    <div class="section-demo grid gap-6 p-8 rounded-control border border-line bg-surface js-component-design-demo">
      <h3 class="section-demo-title text-xl font-semibold color-strong">Action Palette</h3>
      <div class="color-swatches grid grid-cols-2 gap-3 sm:grid-cols-3">
        <?php foreach ($design_action_colors as $color) : ?>
          <div class="swatch">
            <div class="swatch-color h-20 rounded-surface <?= e($color['class']); ?>"></div>
            <p class="swatch-name mt-3 font-medium color-strong"><?= e($color['name']); ?></p>
            <p class="swatch-role mt-1 text-xs"><?= e($color['role']); ?></p>
            <code class="swatch-code block mt-1 text-xs color-muted"><?= e($color['code']); ?></code>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
    <div class="section-demo grid gap-6 p-8 rounded-control border border-line bg-surface js-component-design-demo">
      <h3 class="section-demo-title text-xl font-semibold color-strong">Status Palette</h3>
      <div class="status-tones grid gap-8">
        <?php foreach ($design_status_tones as $tone) : ?>
          <div class="status-tone">
            <h4 class="status-tone-title font-semibold color-strong"><?= e($tone['title']); ?></h4>
            <p class="status-tone-note mt-1 text-xs"><?= e($tone['note']); ?></p>
            <div class="color-swatches grid grid-cols-2 gap-3 mt-4 sm:grid-cols-3 lg:grid-cols-5">
              <?php foreach ($tone['colors'] as $color) : ?>
                <div class="swatch">
                  <div class="swatch-color h-20 rounded-surface <?= e($color['class']); ?>"></div>
                  <p class="swatch-name mt-3 font-medium color-strong"><?= e($color['name']); ?></p>
                  <p class="swatch-role mt-1 text-xs"><?= e($color['role']); ?></p>
                  <code class="swatch-code block mt-1 text-xs color-muted"><?= e($color['code']); ?></code>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
      <p class="section-demo-note max-w-3xl leading-relaxed color-default">
        Use the badge and alert components instead of combining these tokens by hand. For status text on light
        surfaces, use color-primary, color-positive, color-warning, or color-negative.
      </p>
    </div>
    <div class="section-demo grid gap-6 p-8 rounded-control border border-line bg-surface js-component-design-demo">
      <h3 class="section-demo-title text-xl font-semibold color-strong">Chart Palette</h3>
      <div class="color-swatches grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-5">
        <?php foreach ($design_chart_colors as $color) : ?>
          <div class="swatch">
            <div class="swatch-color h-20 rounded-surface <?= e($color['class']); ?>"></div>
            <p class="swatch-name mt-3 font-medium color-strong"><?= e($color['name']); ?></p>
            <p class="swatch-role mt-1 text-xs"><?= e($color['role']); ?></p>
            <code class="swatch-code block mt-1 text-xs color-muted"><?= e($color['code']); ?></code>
          </div>
        <?php endforeach; ?>
      </div>
      <p class="section-demo-note max-w-3xl leading-relaxed color-default">
        Gridlines use border-line. Pair series colors with labels or a legend.
      </p>
    </div>
    <div class="section-demo grid gap-6 p-8 rounded-control border border-line bg-surface js-component-design-demo">
      <h3 class="section-demo-title text-xl font-semibold color-strong">Applying Color</h3>
      <?php component('components/design/guide-steps', ['steps' => $design_color_steps]); ?>
    </div>

    <div class="section-demo grid gap-6 p-8 rounded-control border border-line bg-surface js-component-design-demo">
      <h3 class="section-demo-title text-xl font-semibold color-strong">
        Do &amp; Don&rsquo;t
      </h3>
      <div class="guide-pairs grid gap-6">
        <div class="guide-pair grid gap-4 sm:grid-cols-2">
          <figure class="guide-example">
            <div class="guide-example-stage flex flex-wrap items-center gap-2 p-6 rounded-control bg-surface-muted">
              <?php component('badge', ['label' => 'Approved', 'tone' => 'positive', 'icon' => 'check-line']); ?>
              <?php component('badge', ['label' => 'Needs review', 'tone' => 'attention']); ?>
              <?php component('badge', ['label' => 'Rejected', 'tone' => 'negative', 'icon' => 'close-line']); ?>
            </div>
            <?php component('components/design/guide-caption', [
              'type' => 'do',
              'text' => 'status color with a label, from the badge component.',
            ]); ?>
          </figure>
          <figure class="guide-example">
            <div aria-hidden="true" class="guide-example-stage flex items-center gap-3 p-6 rounded-control
              bg-surface-muted">
              <span class="size-3 rounded-full bg-positive"></span>
              <span class="size-3 rounded-full bg-warning"></span>
              <span class="size-3 rounded-full bg-negative"></span>
            </div>
            <?php component('components/design/guide-caption', [
              'type' => 'dont',
              'text' => 'color as the only cue. People who cannot tell the dots apart lose the meaning.',
            ]); ?>
          </figure>
        </div>

        <div class="guide-pair grid gap-4 sm:grid-cols-2">
          <figure class="guide-example">
            <div class="guide-example-stage p-6 rounded-control bg-surface-inverse">
              <p class="font-medium color-invert-strong">Your doctor replied</p>
              <p class="mt-1 color-invert-default">Open the thread to read the new plan.</p>
            </div>
            <?php component('components/design/guide-caption', [
              'type' => 'do',
              'text' => 'color-invert-* text on surface-inverse.',
            ]); ?>
          </figure>
          <figure class="guide-example">
            <div class="guide-example-stage p-6 rounded-control bg-surface-inverse">
              <p class="font-medium color-strong">Your doctor replied</p>
              <p class="mt-1 color-default">Open the thread to read the new plan.</p>
            </div>
            <?php component('components/design/guide-caption', [
              'type' => 'dont',
              'text' => 'light-surface text colors on a dark surface. The text disappears.',
            ]); ?>
          </figure>
        </div>

        <div class="guide-pair grid gap-4 sm:grid-cols-2">
          <figure class="guide-example">
            <div class="guide-example-stage p-6 rounded-control bg-surface-muted">
              <div class="flex items-center justify-between gap-4 p-4 rounded-panel border border-line bg-surface">
                <p class="font-medium color-strong">Refill due in 5 days</p>
                <?php component('button', ['label' => 'Reorder', 'color' => 'primary', 'size' => 'small']); ?>
              </div>
            </div>
            <?php component('components/design/guide-caption', [
              'type' => 'do',
              'text' => 'primary on the one action that matters.',
            ]); ?>
          </figure>
          <figure class="guide-example">
            <div class="guide-example-stage p-6 rounded-control bg-surface-muted">
              <div class="flex items-center justify-between gap-4 p-4 rounded-panel border border-line bg-surface">
                <p class="font-medium color-primary">Refill due in 5 days</p>
                <span class="text-sm font-medium color-positive">Reorder</span>
              </div>
            </div>
            <?php component('components/design/guide-caption', [
              'type' => 'dont',
              'text' => 'a primary heading and a green action. Color stops telling people what they can click.',
            ]); ?>
          </figure>
        </div>
      </div>
      <?php component('components/design/guide-rules', $design_color_rules); ?>
    </div>
  </div>
</section>
