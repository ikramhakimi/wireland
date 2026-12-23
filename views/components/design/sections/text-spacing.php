<?php

$design_line_heights = [
  [
    'label'  => 'Default',
    'code'   => 'no class',
    'metric' => '1.5 for text-xs to text-base · 1.25–1.3 for titles',
    'usage'  => 'Most text. The size utility already sets a readable line height.',
    'class'  => '',
  ],
  [
    'label'  => 'Relaxed',
    'code'   => 'leading-relaxed',
    'metric' => '1.625',
    'usage'  => 'Long reading text: articles, plan notes, doctor replies, section descriptions.',
    'class'  => 'leading-relaxed',
  ],
  [
    'label'  => 'Tight',
    'code'   => 'leading-tight',
    'metric' => '1.25',
    'usage'  => 'Stat values and large display numbers on one line. Never on paragraphs.',
    'class'  => 'leading-tight',
  ],
];

$design_text_spacing_steps = [
  [
    'title' => 'Keep the default line height',
    'text'  => 'Size utilities set the line height. Add leading-relaxed only for long reading text and '
             . 'leading-tight only for large numbers.',
  ],
  [
    'title' => 'Leave tracking to the layout',
    'text'  => 'The app and design layouts set tracking-tight on the body; the public site sets -2%. '
             . 'Add tracking-wide only to short uppercase labels.',
  ],
  [
    'title' => 'Space text by relation',
    'text'  => 'A label and its value sit mt-1 apart, a heading and its description mt-2. Content after a '
             . 'heading block starts mt-4 to mt-6. Separate groups with gap-8 on the parent.',
  ],
  [
    'title' => 'Limit the line length',
    'text'  => 'Cap paragraphs at max-w-2xl or max-w-3xl and add text-pretty so lines do not end on one word. '
             . 'Short headings can use text-balance.',
  ],
];

$design_text_spacing_rules = [
  'do'   => [
    'Let the size utility set the line height.',
    'Use leading-relaxed for long reading text and leading-tight for stat values.',
    'Use tracking-wide only with uppercase text-xs labels.',
    'Keep related text close (mt-1, mt-2) and separate groups clearly (mt-6, gap-8).',
    'Cap paragraphs at max-w-2xl or max-w-3xl and add text-pretty.',
  ],
  'dont' => [
    'Use leading-4 or leading-5 on text to fix alignment. Align with flex; keep fixed line boxes for controls.',
    'Use leading-tight on paragraphs.',
    'Add tracking to sentence-case text, or use arbitrary tracking such as tracking-[2px].',
    'Use the same gap between a heading and its text as between two sections.',
    'Let paragraphs run the full width of a wide container.',
  ],
];

?>
<section id="design-text-spacing" aria-labelledby="design-text-spacing-title" class="section border-t border-line">
  <?php component('components/design/section-header', [
    'id'          => 'design-text-spacing',
    'title'       => 'Text Spacing',
    'description' => 'Line height, letter spacing and the space between text blocks. Keep the defaults from the '
                   . 'size utilities and the layout, and use spacing to show which text belongs together.',
    'sources'     => ['assets/css/foundations.css', 'layout.php', 'layout-app.php'],
  ]); ?>
  <div class="section-content grid gap-10 mt-6 leading-relaxed">
    <div class="section-demo p-10 text-base rounded-control border border-line bg-surface">
      <h3 class="section-demo-title -ml-5 -mt-5 mb-10 text-xl font-semibold color-strong">Line Height</h3>
      <div class="type-specimens divide-y divide-line">
        <?php foreach ($design_line_heights as $design_line_height): ?>
          <div class="type-specimen grid gap-4 py-6
            md:grid-cols-3">
            <div class="type-details min-w-0">
              <p class="type-label font-medium color-strong"><?= e($design_line_height['label']); ?></p>
              <p class="type-metrics mt-2 text-xs color-muted"><?= e($design_line_height['metric']); ?></p>
              <p class="type-usage mt-2"><?= e($design_line_height['usage']); ?></p>
              <code class="type-code block mt-3 text-xs color-default"><?= e($design_line_height['code']); ?></code>
            </div>
            <?php if ($design_line_height['class'] === 'leading-tight'): ?>
              <p class="type-sample text-3xl font-medium leading-tight tabular-nums color-strong
                md:col-span-2">RM 12,480</p>
            <?php else: ?>
              <p class="type-sample max-w-2xl color-default <?= $design_line_height['class']; ?>
                md:col-span-2">
                Your doctor reviewed your photos and adjusted the plan. Keep using the serum every night and take
                one tablet each morning. Send new photos in four weeks so we can check your progress.
              </p>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="section-demo p-10 text-base rounded-control border border-line bg-surface">
      <h3 class="section-demo-title -ml-5 -mt-5 mb-10 text-xl font-semibold color-strong">Letter Spacing</h3>
      <div class="type-specimens divide-y divide-line">
        <div class="type-specimen grid gap-4 py-6
          md:grid-cols-3">
          <div class="type-details min-w-0">
            <p class="type-label font-medium color-strong">Body</p>
            <p class="type-metrics mt-2 text-xs color-muted">-0.025em app · -2% public site</p>
            <p class="type-usage mt-2">Set once on the body by the layout. Do not repeat it on elements.</p>
            <code class="type-code block mt-3 text-xs color-default">tracking-tight (layout-app.php)</code>
          </div>
          <p class="type-sample color-strong
            md:col-span-2">Care that fits your life.</p>
        </div>
        <div class="type-specimen grid gap-4 py-6
          md:grid-cols-3">
          <div class="type-details min-w-0">
            <p class="type-label font-medium color-strong">Uppercase label</p>
            <p class="type-metrics mt-2 text-xs color-muted">0.025em</p>
            <p class="type-usage mt-2">Short eyebrows and group titles in capitals. Opens up the letters.</p>
            <code class="type-code block mt-3 text-xs color-default">text-xs font-medium uppercase tracking-wide</code>
          </div>
          <p class="type-sample text-xs font-medium uppercase tracking-wide color-muted
            md:col-span-2">Your routine</p>
        </div>
      </div>
    </div>

    <div class="section-demo p-10 text-base rounded-control border border-line bg-surface">
      <h3 class="section-demo-title -ml-5 -mt-5 mb-10 text-xl font-semibold color-strong">Text Rhythm</h3>
      <div class="text-rhythm grid gap-8 md:grid-cols-2">
        <div class="text-rhythm-sample p-6 rounded-panel border border-line">
          <p class="text-xs font-medium uppercase tracking-wide color-muted">Plan</p>
          <h4 class="mt-1 text-xl font-semibold color-strong">Hair loss plan</h4>
          <p class="mt-2 max-w-2xl color-default text-pretty">
            Two products, reviewed by your doctor every eight weeks.
          </p>
          <div class="grid gap-1 mt-6">
            <p class="text-sm color-muted">Next review</p>
            <p class="font-medium color-strong">14 February 2027</p>
          </div>
        </div>
        <dl class="text-rhythm-legend grid content-start gap-3 text-sm">
          <div class="flex gap-3"><dt class="w-16 shrink-0 font-mono color-strong">mt-1</dt>
            <dd class="color-default">Label and value, eyebrow and heading</dd></div>
          <div class="flex gap-3"><dt class="w-16 shrink-0 font-mono color-strong">mt-2</dt>
            <dd class="color-default">Heading and its description</dd></div>
          <div class="flex gap-3"><dt class="w-16 shrink-0 font-mono color-strong">mt-4–6</dt>
            <dd class="color-default">Heading block and the content below it</dd></div>
          <div class="flex gap-3"><dt class="w-16 shrink-0 font-mono color-strong">gap-8</dt>
            <dd class="color-default">Between groups; set on the parent grid</dd></div>
        </dl>
      </div>
    </div>

    <div class="section-demo p-10 text-base rounded-control border border-line bg-surface">
      <h3 class="section-demo-title -ml-5 -mt-5 mb-10 text-xl font-semibold color-strong">Applying Text Spacing</h3>
      <?php component('components/design/guide-steps', ['steps' => $design_text_spacing_steps]); ?>
    </div>

    <div class="section-demo p-10 text-base rounded-control border border-line bg-surface">
      <h3 class="section-demo-title -ml-5 -mt-5 mb-10 text-xl font-semibold color-strong">
        Do &amp; Don&rsquo;t
      </h3>
      <div class="guide-pairs grid gap-6">
        <div class="guide-pair grid gap-4 sm:grid-cols-2">
          <figure class="guide-example">
            <div class="guide-example-stage p-6 rounded-control bg-surface-muted">
              <p class="font-semibold color-strong">Delivery</p>
              <p class="mt-1 text-sm color-default">Arrives in 2 to 3 working days.</p>
              <p class="mt-6 font-semibold color-strong">Payment</p>
              <p class="mt-1 text-sm color-default">Card, FPX or e-wallet.</p>
            </div>
            <?php component('components/design/guide-caption', [
              'type' => 'do',
              'text' => 'small gaps inside a group, a larger gap between groups.',
            ]); ?>
          </figure>
          <figure class="guide-example">
            <div class="guide-example-stage p-6 rounded-control bg-surface-muted">
              <p class="font-semibold color-strong">Delivery</p>
              <p class="mt-4 text-sm color-default">Arrives in 2 to 3 working days.</p>
              <p class="mt-4 font-semibold color-strong">Payment</p>
              <p class="mt-4 text-sm color-default">Card, FPX or e-wallet.</p>
            </div>
            <?php component('components/design/guide-caption', [
              'type' => 'dont',
              'text' => 'equal gaps everywhere. Nothing shows which text belongs to which heading.',
            ]); ?>
          </figure>
        </div>

        <div class="guide-pair grid gap-4 sm:grid-cols-2">
          <figure class="guide-example">
            <div class="guide-example-stage p-6 rounded-control bg-surface-muted">
              <p class="max-w-2xl leading-relaxed color-default text-pretty">
                Your doctor reviewed your photos and adjusted the plan. Keep using the serum every night and
                send new photos in four weeks.
              </p>
            </div>
            <?php component('components/design/guide-caption', [
              'type' => 'do',
              'text' => 'leading-relaxed and text-pretty for reading text.',
            ]); ?>
          </figure>
          <figure class="guide-example">
            <div class="guide-example-stage p-6 rounded-control bg-surface-muted">
              <p class="leading-tight tracking-wide color-default">
                Your doctor reviewed your photos and adjusted the plan. Keep using the serum every night and
                send new photos in four weeks.
              </p>
            </div>
            <?php component('components/design/guide-caption', [
              'type' => 'dont',
              'text' => 'leading-tight and extra tracking on a paragraph. Lines crowd and words spread.',
            ]); ?>
          </figure>
        </div>
      </div>
      <?php component('components/design/guide-rules', $design_text_spacing_rules); ?>
    </div>
  </div>
</section>
