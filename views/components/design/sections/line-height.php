<?php

// Line box classes stay literal so Tailwind can find them.
$design_ui_line_heights = [
  ['size' => 'text-xs',   'font' => '10px', 'line' => '16px', 'use' => 'Badges, metadata, helper text'],
  ['size' => 'text-sm',   'font' => '12px', 'line' => '16px', 'use' => 'Labels, navigation, compact rows'],
  ['size' => 'text-base', 'font' => '14px', 'line' => '20px', 'use' => 'Default text, buttons, inputs, rows'],
  ['size' => 'text-lg',   'font' => '16px', 'line' => '24px', 'use' => 'Emphasised labels, large buttons'],
  ['size' => 'text-xl',   'font' => '20px', 'line' => '28px', 'use' => 'Headings inside components'],
  ['size' => 'text-2xl',  'font' => '24px', 'line' => '32px', 'use' => 'Stat values'],
];

$design_reading_line_heights = [
  [
    'label'  => 'Normal',
    'code'   => 'leading-normal',
    'metric' => '1.5 · 14px text on a 21px line',
    'usage'  => 'Any text that wraps: descriptions, helper text, notes, chat bubbles.',
    'class'  => 'leading-normal',
  ],
  [
    'label'  => 'Relaxed',
    'code'   => 'leading-relaxed',
    'metric' => '1.625 · 14px text on a 22.75px line',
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

$design_line_height_steps = [
  [
    'title' => 'UI text: add nothing',
    'text'  => 'Labels, buttons, rows, badges and headings take the line height from their size. It sits on '
             . 'the 4px grid, so a 14px label in a 40px control is a 20px line with 10px padding.',
  ],
  [
    'title' => 'Text that wraps: add a ratio',
    'text'  => 'Descriptions, notes and messages that can run to more than one line get leading-normal. '
             . 'Long reading text gets leading-relaxed.',
  ],
  [
    'title' => 'Big numbers: tighten',
    'text'  => 'Stat values and display numbers on a single line use leading-tight with tabular-nums.',
  ],
  [
    'title' => 'Leave tracking to the layout',
    'text'  => 'The app and design layouts set tracking-tight on the body; the public site sets -2%. '
             . 'Add tracking-wide only to short uppercase labels.',
  ],
];

$design_line_height_rules = [
  'do'   => [
    'Let the size set the line height for UI text: labels, buttons, rows, badges, headings.',
    'Add leading-normal to text that wraps, leading-relaxed to long reading text.',
    'Use leading-tight only for stat values and display numbers.',
    'Use tracking-wide only with uppercase text-xs labels.',
  ],
  'dont' => [
    'Hardcode leading-4, leading-5 or text-sm/4 to fit text into a control. The size already sits on the grid; '
      . 'a fixed line box belongs in the control CSS (button.css, forms.css) only.',
    'Leave a wrapping description on the UI line height. Lines crowd after the second line.',
    'Use leading-tight on paragraphs.',
    'Add tracking to sentence-case text, or use arbitrary tracking such as tracking-[2px].',
  ],
];

?>
<section id="design-line-height" aria-labelledby="design-line-height-title"
  class="design-section py-10 border-t border-line scroll-mt-6 js-component-design-section">
  <?php component('components/design/section-header', [
    'id'          => 'design-line-height',
    'title'       => 'Line Height',
    'description' => 'UI text sits on a 4px grid that comes with each size, so controls and rows line up without '
                   . 'overrides. Text that wraps opts in to a reading ratio.',
    'sources'     => ['assets/css/foundations.css', 'docs/handover-spacing-line-height.md'],
  ]); ?>
  <div class="section-content grid gap-8 mt-8">
    <div class="section-demo grid gap-6 p-8 rounded-control border border-line bg-surface js-component-design-demo">
      <header class="section-demo-header">
        <h3 class="section-demo-title text-xl font-semibold color-strong">UI Line Height</h3>
        <p class="section-demo-description max-w-3xl mt-2 leading-relaxed color-default">
          Every size utility sets a line height on the 4px grid. The tinted box below each sample is its line box.
        </p>
      </header>
      <div class="type-specimens divide-y divide-line">
        <?php foreach ($design_ui_line_heights as $design_ui_line): ?>
          <div class="type-specimen grid gap-4 py-5
            md:grid-cols-3">
            <div class="type-details min-w-0">
              <code class="type-code block font-medium color-strong"><?= e($design_ui_line['size']); ?></code>
              <p class="type-metrics mt-1 text-xs color-muted">
                <?= e($design_ui_line['font']); ?> / <?= e($design_ui_line['line']); ?>
              </p>
              <p class="type-usage mt-1 text-sm"><?= e($design_ui_line['use']); ?></p>
            </div>
            <div class="type-sample
              md:col-span-2">
              <span class="inline-block <?= $design_ui_line['size']; ?> bg-primary-surface color-strong">
                Book your consultation
              </span>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="section-demo grid gap-6 p-8 rounded-control border border-line bg-surface js-component-design-demo">
      <h3 class="section-demo-title text-xl font-semibold color-strong">Reading Text</h3>
      <div class="type-specimens divide-y divide-line">
        <?php foreach ($design_reading_line_heights as $design_line_height): ?>
          <div class="type-specimen grid gap-4 py-6
            md:grid-cols-3">
            <div class="type-details min-w-0">
              <p class="type-label font-medium color-strong"><?= e($design_line_height['label']); ?></p>
              <p class="type-metrics mt-2 text-xs color-muted"><?= e($design_line_height['metric']); ?></p>
              <p class="type-usage mt-2 leading-normal"><?= e($design_line_height['usage']); ?></p>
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

    <div class="section-demo grid gap-6 p-8 rounded-control border border-line bg-surface js-component-design-demo">
      <h3 class="section-demo-title text-xl font-semibold color-strong">Letter Spacing</h3>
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

    <div class="section-demo grid gap-6 p-8 rounded-control border border-line bg-surface js-component-design-demo">
      <h3 class="section-demo-title text-xl font-semibold color-strong">Applying Line Height</h3>
      <?php component('components/design/guide-steps', ['steps' => $design_line_height_steps]); ?>
    </div>

    <div class="section-demo grid gap-6 p-8 rounded-control border border-line bg-surface js-component-design-demo">
      <h3 class="section-demo-title text-xl font-semibold color-strong">
        Do &amp; Don&rsquo;t
      </h3>
      <div class="guide-pairs grid gap-6">
        <div class="guide-pair grid gap-4 sm:grid-cols-2">
          <figure class="guide-example">
            <div class="guide-example-stage p-6 rounded-control bg-surface-muted">
              <p class="max-w-md leading-normal color-default text-pretty">
                Your doctor reviewed your photos and adjusted the plan. Keep using the serum every night and
                send new photos in four weeks.
              </p>
            </div>
            <?php component('components/design/guide-caption', [
              'type' => 'do',
              'text' => 'leading-normal on a description that wraps.',
            ]); ?>
          </figure>
          <figure class="guide-example">
            <div class="guide-example-stage p-6 rounded-control bg-surface-muted">
              <p class="max-w-md color-default text-pretty">
                Your doctor reviewed your photos and adjusted the plan. Keep using the serum every night and
                send new photos in four weeks.
              </p>
            </div>
            <?php component('components/design/guide-caption', [
              'type' => 'dont',
              'text' => 'the UI line height on wrapping text. It is built for single lines.',
            ]); ?>
          </figure>
        </div>

        <div class="guide-pair grid gap-4 sm:grid-cols-2">
          <figure class="guide-example">
            <div class="guide-example-stage p-6 rounded-control bg-surface-muted">
              <p class="max-w-md leading-relaxed color-default text-pretty">
                Your doctor reviewed your photos and adjusted the plan. Keep using the serum every night and
                send new photos in four weeks.
              </p>
            </div>
            <?php component('components/design/guide-caption', [
              'type' => 'do',
              'text' => 'leading-relaxed and text-pretty for long reading text.',
            ]); ?>
          </figure>
          <figure class="guide-example">
            <div class="guide-example-stage p-6 rounded-control bg-surface-muted">
              <p class="max-w-md leading-tight tracking-wide color-default">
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
      <?php component('components/design/guide-rules', $design_line_height_rules); ?>
    </div>
  </div>
</section>
