<?php

// Bar widths stay literal so Tailwind can find them.
$design_spacing_tiers = [
  [
    'tier'       => 'Attached',
    'step'       => '1',
    'px'         => '4px',
    'bar'        => 'w-1',
    'vertical'   => 'Label and value; eyebrow and heading',
    'horizontal' => 'Icon and text in badges and chips',
  ],
  [
    'tier'       => 'Close',
    'step'       => '2',
    'px'         => '8px',
    'bar'        => 'w-2',
    'vertical'   => 'Heading and its description; field label and input',
    'horizontal' => 'Icon and text; buttons in a group; chips in a row',
  ],
  [
    'tier'       => 'Related',
    'step'       => '3',
    'px'         => '12px',
    'bar'        => 'w-3',
    'vertical'   => 'Rows in a compact list; description and inline actions',
    'horizontal' => 'Media 32–48px and its text; toolbar items',
  ],
  [
    'tier'       => 'Group',
    'step'       => '4',
    'px'         => '16px',
    'bar'        => 'w-4',
    'vertical'   => 'Fields in a form; content after a heading block',
    'horizontal' => 'Media 64px+ and its text; columns in a dense row',
  ],
  [
    'tier'       => 'Block',
    'step'       => '6',
    'px'         => '24px',
    'bar'        => 'w-6',
    'vertical'   => 'Cards in a grid; heading block and the content below',
    'horizontal' => 'Cards in a grid; sidebar and content',
  ],
  [
    'tier'       => 'Region',
    'step'       => '8–10',
    'px'         => '32–40px',
    'bar'        => 'w-10',
    'vertical'   => 'Groups within a page section',
    'horizontal' => 'Page columns',
  ],
  [
    'tier'       => 'Section',
    'step'       => '15–20',
    'px'         => '60–80px',
    'bar'        => 'w-20',
    'vertical'   => 'Section padding (.section) only',
    'horizontal' => '—',
  ],
];

$design_media_gaps = [
  ['media' => 'Icon 16–20px',             'gap' => 'gap-2', 'note' => 'gap-1 inside badges and chips', 'size' => ''],
  ['media' => 'Thumbnail or avatar 24px', 'gap' => 'gap-2', 'note' => 'items-center',                  'size' => '24'],
  ['media' => 'Thumbnail or avatar 40px', 'gap' => 'gap-3', 'note' => '32–48px; items-center for 1–2 lines',
    'size' => '40'],
  ['media' => 'Thumbnail or avatar 64px', 'gap' => 'gap-4', 'note' => '64px and up; items-start',     'size' => '64'],
];

$design_spacing_steps = [
  [
    'title' => 'Name the relation',
    'text'  => 'Ask how closely the two things belong together: attached, close, related, group, block, '
             . 'region or section. The tier gives the step.',
  ],
  [
    'title' => 'Use the same step both ways',
    'text'  => 'A tier is the same number vertically and horizontally: two close items are 8px apart whether '
             . 'they stack or sit in a row.',
  ],
  [
    'title' => 'Space from the parent',
    'text'  => 'Stacks and rows get gap on the parent (grid or flex). Use mt-* on the lower element only for a '
             . 'one-off inside a block. No mb-* between siblings, no space-y-*.',
  ],
  [
    'title' => 'Step up between groups',
    'text'  => 'The gap between groups is at least one tier larger than the gap inside them, so the grouping '
             . 'reads without borders.',
  ],
];

$design_spacing_rules = [
  'do'   => [
    'Pick the step by relation: attached 1, close 2, related 3, group 4, block 6, region 8–10.',
    'Use the same tier for the same relation, vertically and horizontally.',
    'Put gap on the parent for stacks and rows; use mt-* only for a one-off.',
    'Size the media gap by the media: icon and 24px gap-2, 32–48px gap-3, 64px and up gap-4.',
    'Use items-start when the text can grow taller than the media.',
  ],
  'dont' => [
    'Use half steps (0.5, 1.5, 2.5, 3.5) between elements. They are for optical alignment inside a component.',
    'Use mb-* between siblings, or space-y-* and space-x-* in new markup.',
    'Use the same gap inside a group as between groups.',
    'Use 5 (20px) for a relation. It is for card padding and the container gutter.',
    'Mix gap and margins in the same stack.',
  ],
];

?>
<section id="design-spacing" aria-labelledby="design-spacing-title"
  class="design-section py-10 border-t border-line scroll-mt-6 js-component-design-section">
  <?php component('components/design/section-header', [
    'id'          => 'design-spacing',
    'title'       => 'Spacing & Layout',
    'description' => 'Pick spacing by how closely things relate, on the 4px scale. The same tiers apply between '
                   . 'text, between UI elements and between media and text, vertically and horizontally.',
    'sources'     => ['assets/css/foundations.css', 'docs/handover-spacing-line-height.md'],
  ]); ?>
  <div class="section-content grid gap-8 mt-8">
    <div class="section-demo grid gap-6 p-8 rounded-control border border-line bg-surface js-component-design-demo">
      <h3 class="section-demo-title text-xl font-semibold color-strong">Spacing Tiers</h3>
      <div class="spacing-tiers overflow-x-auto">
        <table class="w-full min-w-2xl text-left">
          <thead class="text-sm color-muted">
            <tr class="border-b border-line">
              <th scope="col" class="py-3 pr-4 font-medium">Tier</th>
              <th scope="col" class="py-3 pr-4 font-medium">Step</th>
              <th scope="col" class="py-3 pr-4 font-medium">Size</th>
              <th scope="col" class="py-3 pr-4 font-medium">Vertical</th>
              <th scope="col" class="py-3 font-medium">Horizontal</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-line">
            <?php foreach ($design_spacing_tiers as $design_tier): ?>
              <tr class="align-top">
                <th scope="row" class="py-3 pr-4 font-medium color-strong"><?= e($design_tier['tier']); ?></th>
                <td class="py-3 pr-4"><code class="color-strong"><?= e($design_tier['step']); ?></code></td>
                <td class="py-3 pr-4">
                  <div class="flex items-center gap-3">
                    <span aria-hidden="true" class="h-4 <?= $design_tier['bar']; ?> bg-primary-line"></span>
                    <span class="text-sm color-muted"><?= e($design_tier['px']); ?></span>
                  </div>
                </td>
                <td class="py-3 pr-4 color-default"><?= e($design_tier['vertical']); ?></td>
                <td class="py-3 color-default"><?= e($design_tier['horizontal']); ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <p class="section-demo-note max-w-3xl leading-relaxed color-default">
        5 (20px) is kept for card padding (medium) and the container gutter. Padding follows the component: card
        p-6, p-5 or p-4 by size; controls by their CSS.
      </p>
    </div>

    <div class="section-demo grid gap-6 p-8 rounded-control border border-line bg-surface js-component-design-demo">
      <h3 class="section-demo-title text-xl font-semibold color-strong">Text Rhythm</h3>
      <div class="text-rhythm grid gap-8 md:grid-cols-2">
        <div class="text-rhythm-sample p-6 rounded-panel border border-line">
          <p class="text-xs font-medium uppercase tracking-wide color-muted">Plan</p>
          <h4 class="mt-1 text-xl font-semibold color-strong">Hair loss plan</h4>
          <p class="mt-2 max-w-2xl leading-normal color-default text-pretty">
            Two products, reviewed by your doctor every eight weeks.
          </p>
          <div class="grid gap-1 mt-6">
            <p class="text-sm color-muted">Next review</p>
            <p class="font-medium color-strong">14 February 2027</p>
          </div>
        </div>
        <dl class="text-rhythm-legend grid content-start gap-3 text-sm">
          <div class="flex gap-3"><dt class="w-16 shrink-0 font-mono color-strong">mt-1</dt>
            <dd class="color-default">Attached: eyebrow and heading, label and value</dd></div>
          <div class="flex gap-3"><dt class="w-16 shrink-0 font-mono color-strong">mt-2</dt>
            <dd class="color-default">Close: heading and its description</dd></div>
          <div class="flex gap-3"><dt class="w-16 shrink-0 font-mono color-strong">mt-4–6</dt>
            <dd class="color-default">Group or block: heading block and the content below it</dd></div>
          <div class="flex gap-3"><dt class="w-16 shrink-0 font-mono color-strong">gap-8</dt>
            <dd class="color-default">Region: between groups, set on the parent grid</dd></div>
        </dl>
      </div>
    </div>

    <div class="section-demo grid gap-6 p-8 rounded-control border border-line bg-surface js-component-design-demo">
      <h3 class="section-demo-title text-xl font-semibold color-strong">UI Elements</h3>
      <div class="spacing-ui grid gap-8 md:grid-cols-2">
        <div class="spacing-ui-example">
          <div class="grid gap-4 p-6 rounded-panel border border-line">
            <div class="grid gap-2">
              <span class="text-sm font-medium color-strong">Full name</span>
              <span class="h-10 rounded-control border border-line-strong bg-surface"></span>
            </div>
            <div class="grid gap-2">
              <span class="text-sm font-medium color-strong">Phone number</span>
              <span class="h-10 rounded-control border border-line-strong bg-surface"></span>
            </div>
          </div>
          <p class="mt-3 text-sm leading-normal color-default">
            Vertical: label and input <code>gap-2</code> (close), fields <code>gap-4</code> (group).
          </p>
        </div>
        <div class="spacing-ui-example">
          <div class="grid gap-4 p-6 rounded-panel border border-line">
            <div class="flex flex-wrap gap-2">
              <?php component('chip', ['label' => 'Hair loss']); ?>
              <?php component('chip', ['label' => 'Acne']); ?>
              <?php component('chip', ['label' => 'Weight']); ?>
            </div>
            <div class="flex flex-wrap gap-2">
              <?php component('button', ['label' => 'Cancel', 'size' => 'small']); ?>
              <?php component('button', ['label' => 'Save changes', 'color' => 'primary', 'size' => 'small']); ?>
            </div>
          </div>
          <p class="mt-3 text-sm leading-normal color-default">
            Horizontal: chips and buttons in a row <code>gap-2</code> (close); the two rows <code>gap-4</code>
            (group).
          </p>
        </div>
      </div>
    </div>

    <div class="section-demo grid gap-6 p-8 rounded-control border border-line bg-surface js-component-design-demo">
      <h3 class="section-demo-title text-xl font-semibold color-strong">Media and Text</h3>
      <div class="spacing-media grid gap-6 sm:grid-cols-2">
        <?php foreach ($design_media_gaps as $design_media): ?>
          <div class="spacing-media-example">
            <div class="flex <?= $design_media['size'] === '64' ? 'items-start' : 'items-center'; ?>
              <?= $design_media['gap']; ?> p-4 rounded-panel border border-line">
              <?php if ($design_media['size'] === ''): ?>
                <?php svg('calendar-line', 'size-5 shrink-0 color-muted'); ?>
              <?php else: ?>
                <?php component('thumbnail', [
                  'type'  => 'avatar',
                  'size'  => $design_media['size'],
                  'class' => 'shrink-0',
                ]); ?>
              <?php endif; ?>
              <div class="min-w-0">
                <p class="font-medium color-strong">Dr Rujhan</p>
                <p class="text-sm color-muted">Replied 2 hours ago</p>
              </div>
            </div>
            <p class="mt-3 text-sm color-default">
              <?= e($design_media['media']); ?> · <code class="color-strong"><?= e($design_media['gap']); ?></code>
            </p>
            <p class="mt-1 text-sm color-muted"><?= e($design_media['note']); ?></p>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="section-demo grid gap-6 p-8 rounded-control border border-line bg-surface js-component-design-demo">
      <h3 class="section-demo-title text-xl font-semibold color-strong">Container</h3>
      <div class="section-demo-body">
        <div class="layout-preview py-5 rounded-control border border-line bg-surface">
          <div class="layout-container container">
            <div class="layout-content p-5 rounded-control bg-surface-muted">
              <p class="layout-label font-medium color-strong">Aligned Content</p>
              <p class="layout-description mt-2 leading-relaxed color-default">
                The container stays centered and fills the available space up to its maximum width.
              </p>
            </div>
          </div>
        </div>
        <code class="layout-code block mt-4 text-xs color-muted">container / mx-auto max-w-6xl px-5 lg:px-0</code>
      </div>
    </div>

    <div class="section-demo grid gap-6 p-8 rounded-control border border-line bg-surface js-component-design-demo">
      <h3 class="section-demo-title text-xl font-semibold color-strong">Applying Spacing</h3>
      <?php component('components/design/guide-steps', ['steps' => $design_spacing_steps]); ?>
    </div>

    <div class="section-demo grid gap-6 p-8 rounded-control border border-line bg-surface js-component-design-demo">
      <h3 class="section-demo-title text-xl font-semibold color-strong">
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
              'text' => 'attached inside a group, block between groups.',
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
              <div class="flex items-center gap-3 p-4 rounded-panel border border-line bg-surface">
                <?php component('thumbnail', ['type' => 'avatar', 'size' => '40', 'class' => 'shrink-0']); ?>
                <div class="min-w-0">
                  <p class="font-medium color-strong">Dr Rujhan</p>
                  <p class="text-sm color-muted">Replied 2 hours ago</p>
                </div>
              </div>
            </div>
            <?php component('components/design/guide-caption', [
              'type' => 'do',
              'text' => 'gap-3 next to a 40px avatar, text centred on it.',
            ]); ?>
          </figure>
          <figure class="guide-example">
            <div class="guide-example-stage p-6 rounded-control bg-surface-muted">
              <div class="flex items-start gap-8 p-4 rounded-panel border border-line bg-surface">
                <?php component('thumbnail', ['type' => 'avatar', 'size' => '40', 'class' => 'shrink-0']); ?>
                <div class="min-w-0">
                  <p class="font-medium color-strong">Dr Rujhan</p>
                  <p class="text-sm color-muted">Replied 2 hours ago</p>
                </div>
              </div>
            </div>
            <?php component('components/design/guide-caption', [
              'type' => 'dont',
              'text' => 'a region gap next to an avatar. The name no longer reads as the avatar’s label.',
            ]); ?>
          </figure>
        </div>
      </div>
      <?php component('components/design/guide-rules', $design_spacing_rules); ?>
    </div>
  </div>
</section>
