<?php

// Space and line classes stay literal so Tailwind can find them. 'space' is the gap on each side of the line.
$design_divider_densities = [
  'compact' => ['label' => 'Compact', 'use' => 'Dense dashboard tables and lists, drawers, compact cards (p-4).'],
  'default' => ['label' => 'Default', 'use' => 'Most dashboard and account screens, default cards (p-6).'],
  'comfort' => ['label' => 'Comfort', 'use' => 'Public pages, short summaries, marketing sections.'],
];

$design_divider_types = [
  [
    'type'      => 'Block',
    'code'      => 'mt-N pt-N border-t border-line',
    'use'       => 'Splits a card or panel into parts: summary and totals, details and actions. Inside a card, '
                 . 'N matches the card padding.',
    'axis'      => 'vertical',
    'line'      => 'h-px bg-line',
    'densities' => [
      'compact' => ['value' => 'mt-4 pt-4 · 16px', 'space' => 'h-4'],
      'default' => ['value' => 'mt-6 pt-6 · 24px', 'space' => 'h-6'],
      'comfort' => ['value' => 'mt-8 pt-8 · 32px', 'space' => 'h-8'],
    ],
  ],
  [
    'type'      => 'Rows',
    'code'      => 'divide-y divide-line on the parent, py-N on each row',
    'use'       => 'Lists of equal rows: orders, settings, line items.',
    'axis'      => 'vertical',
    'line'      => 'h-px bg-line',
    'densities' => [
      'compact' => ['value' => 'py-2 · 8px', 'space' => 'h-2'],
      'default' => ['value' => 'py-3 · 12px', 'space' => 'h-3'],
      'comfort' => ['value' => 'py-4 · 16px', 'space' => 'h-4'],
    ],
  ],
  [
    'type'      => 'Items',
    'code'      => 'divide-y divide-dashed divide-line on the parent, py-N on each item',
    'use'       => 'Items inside one group: steps, answers, repeater items. Quieter than a solid row line.',
    'axis'      => 'vertical',
    'line'      => 'border-t border-dashed border-line',
    'densities' => [
      'compact' => ['value' => 'py-2 · 8px', 'space' => 'h-2'],
      'default' => ['value' => 'py-3 · 12px', 'space' => 'h-3'],
      'comfort' => ['value' => 'py-4 · 16px', 'space' => 'h-4'],
    ],
  ],
  [
    'type'      => 'Columns',
    'code'      => 'divide-x divide-line on the parent, px-N on each column',
    'use'       => 'Side-by-side panels and stat groups.',
    'axis'      => 'horizontal',
    'line'      => 'w-px self-stretch bg-line',
    'densities' => [
      'compact' => ['value' => 'px-3 · 12px', 'space' => 'w-3 self-stretch'],
      'default' => ['value' => 'px-4 · 16px', 'space' => 'w-4 self-stretch'],
      'comfort' => ['value' => 'px-6 · 24px', 'space' => 'w-6 self-stretch'],
    ],
  ],
  [
    'type'      => 'Inline',
    'code'      => '<span aria-hidden="true" class="w-px h-4 bg-line"></span> as an item in a gap-N row',
    'use'       => 'Between actions or metadata in one row. h-4 next to xs/sm text, h-5 next to base text.',
    'axis'      => 'horizontal',
    'line'      => 'w-px h-4 bg-line',
    'densities' => [
      'compact' => ['value' => 'gap-2 · 8px', 'space' => 'w-2 h-4'],
      'default' => ['value' => 'gap-3 · 12px', 'space' => 'w-3 h-4'],
      'comfort' => ['value' => 'gap-4 · 16px', 'space' => 'w-4 h-4'],
    ],
  ],
  [
    'type'      => 'Section',
    'code'      => '.section border-t border-line (py-15, sm:py-20)',
    'use'       => 'Between page sections. .section uses default on mobile and comfort from sm.',
    'axis'      => 'vertical',
    'line'      => 'h-px bg-line',
    'densities' => [
      'compact' => ['value' => 'py-10 · 40px', 'space' => 'h-10'],
      'default' => ['value' => 'py-15 · 60px', 'space' => 'h-15'],
      'comfort' => ['value' => 'py-20 · 80px', 'space' => 'h-20'],
    ],
  ],
];

$design_divider_steps = [
  [
    'title' => 'Try spacing first',
    'text'  => 'If a larger gap already separates two groups, stop there. Add a divider only when space alone '
             . 'does not show where one part ends, or when rows repeat.',
  ],
  [
    'title' => 'Draw it from the parent',
    'text'  => 'Repeating rows and columns get divide-y or divide-x on the parent. A single split gets border-t '
             . 'on the block below it. No empty elements to draw a line.',
  ],
  [
    'title' => 'Space both sides equally',
    'text'  => 'The line sits in the middle: mt-N pt-N for a block, py-N on every row, px-N on every column. '
             . 'Inside a card, N is the card padding.',
  ],
  [
    'title' => 'Pick one density',
    'text'  => 'Compact for dense dashboard lists and compact cards, default for most screens, comfort for public '
             . 'pages. Every divider on a screen uses the same density.',
  ],
  [
    'title' => 'Pick the weight by level',
    'text'  => 'line for most dividers, line-subtle for rows in dense tables, dashed for items inside a group, '
             . 'line-inverse on dark surfaces. Thicker lines are for selected states only.',
  ],
];

$design_divider_rules = [
  'do'   => [
    'Use divide-y or divide-x on the parent for repeating rows and columns.',
    'Keep the space equal on both sides of the line (mt-N pt-N, py-N, px-N).',
    'Inside a card, use the card padding as the space around a block divider.',
    'Keep one density (compact, default or comfort) for every divider on a screen.',
    'Use dashed dividers for items inside one group, solid for rows and blocks.',
    'Match an inline separator to the text height and the row gap.',
  ],
  'dont' => [
    'Add a divider where a gap already separates the groups. Use one or the other.',
    'Combine gap with divide-y; the line ends up off-centre.',
    'Mix densities in one list or card, such as py-2 rows under a mt-8 pt-8 block.',
    'Let the last row draw a border inside a bordered card. The two lines double up.',
    'Use border-b-2 or border-t-2 to separate content. 2px lines mark the selected tab or state.',
    'Draw a line with an empty div between blocks. Put the border on the block.',
  ],
];

$design_divider_line_items = [
  ['name' => 'Hair serum', 'meta' => '30 ml · Monthly', 'price' => 'RM 120'],
  ['name' => 'Tablets',    'meta' => '30 tablets',       'price' => 'RM 90'],
  ['name' => 'Shampoo',    'meta' => '200 ml',           'price' => 'RM 30'],
];

$design_divider_steps_list = [
  ['label' => 'Upload photos',        'icon' => 'checkbox-circle-line', 'tone' => 'color-positive',
    'badge' => ['label' => 'Done', 'tone' => 'positive']],
  ['label' => 'Answer the questions', 'icon' => 'checkbox-circle-line', 'tone' => 'color-positive',
    'badge' => ['label' => 'Done', 'tone' => 'positive']],
  ['label' => 'Doctor review',        'icon' => 'time-line',            'tone' => 'color-muted',
    'badge' => ['label' => 'Waiting', 'tone' => 'attention']],
];

?>
<section id="design-dividers" aria-labelledby="design-dividers-title"
  class="design-section py-10 border-t border-line scroll-mt-6 js-component-design-section">
  <?php component('components/design/section-header', [
    'id'          => 'design-dividers',
    'title'       => 'Dividers',
    'description' => 'Use a divider when space alone does not show where one part ends. Draw it from the parent, '
                   . 'keep the space on both sides equal, and pick the weight by level.',
    'sources'     => ['assets/css/foundations.css', 'docs/conventions-classes.md'],
  ]); ?>
  <div class="section-content grid gap-8 mt-8">
    <div class="section-demo grid gap-6 p-8 rounded-control border border-line bg-surface js-component-design-demo">
      <h3 class="section-demo-title text-xl font-semibold color-strong">Divider Types</h3>
      <div class="divider-densities grid gap-4 sm:grid-cols-3">
        <?php foreach ($design_divider_densities as $design_density): ?>
          <div class="divider-density p-4 rounded-panel bg-surface-subtle">
            <p class="font-medium color-strong"><?= e($design_density['label']); ?></p>
            <p class="mt-1 text-sm leading-normal color-default"><?= e($design_density['use']); ?></p>
          </div>
        <?php endforeach; ?>
      </div>
      <p class="divider-legend flex items-center gap-2 text-sm color-default">
        <span aria-hidden="true" class="size-4 rounded-inset bg-primary-surface"></span>
        Space on each side of the line. Keep one density per screen.
      </p>

      <div class="type-specimens divide-y divide-line">
        <?php foreach ($design_divider_types as $design_divider): ?>
          <div class="type-specimen grid gap-6 py-8
            lg:grid-cols-4">
            <div class="type-details min-w-0">
              <p class="type-label font-medium color-strong"><?= e($design_divider['type']); ?></p>
              <code class="type-code block mt-2 text-xs color-strong break-words">
                <?= e($design_divider['code']); ?>
              </code>
              <p class="type-usage mt-2 text-sm leading-normal color-muted"><?= e($design_divider['use']); ?></p>
            </div>
            <div inert class="divider-visuals grid gap-4 sm:grid-cols-3
              lg:col-span-3">
              <?php foreach ($design_divider['densities'] as $design_density_key => $design_density): ?>
                <div class="divider-visual">
                  <?php if ($design_divider['axis'] === 'vertical'): ?>
                    <div class="flex flex-col px-4 py-3 rounded-panel border border-line bg-surface">
                      <?php component('components/design/divider-sample', [
                        'type' => $design_divider['type'],
                        'slot' => 0,
                      ]); ?>
                      <span class="block <?= $design_density['space']; ?> bg-primary-surface"></span>
                      <span class="block <?= $design_divider['line']; ?>"></span>
                      <span class="block <?= $design_density['space']; ?> bg-primary-surface"></span>
                      <?php component('components/design/divider-sample', [
                        'type' => $design_divider['type'],
                        'slot' => 1,
                      ]); ?>
                    </div>
                  <?php else: ?>
                    <div class="flex items-center h-16 px-4 rounded-panel border border-line bg-surface">
                      <?php component('components/design/divider-sample', [
                        'type' => $design_divider['type'],
                        'slot' => 0,
                      ]); ?>
                      <span class="<?= $design_density['space']; ?> bg-primary-surface"></span>
                      <span class="<?= $design_divider['line']; ?>"></span>
                      <span class="<?= $design_density['space']; ?> bg-primary-surface"></span>
                      <?php component('components/design/divider-sample', [
                        'type' => $design_divider['type'],
                        'slot' => 1,
                      ]); ?>
                    </div>
                  <?php endif; ?>
                  <p class="mt-2 text-sm font-medium color-strong">
                    <?= e($design_divider_densities[$design_density_key]['label']); ?>
                  </p>
                  <code class="block mt-1 text-xs color-muted"><?= e($design_density['value']); ?></code>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="section-demo grid gap-6 p-8 rounded-control border border-line bg-surface js-component-design-demo">
      <h3 class="section-demo-title text-xl font-semibold color-strong">Horizontal</h3>
      <div class="divider-examples grid gap-8 md:grid-cols-2">
        <figure class="divider-example">
          <div class="p-6 rounded-panel border border-line bg-surface">
            <div class="flex items-center gap-3">
              <?php component('thumbnail', ['size' => '40', 'class' => 'shrink-0']); ?>
              <div class="min-w-0">
                <p class="font-medium color-strong">Order summary</p>
                <p class="text-sm color-muted">3 items</p>
              </div>
            </div>
            <div class="flex items-center justify-between gap-4 mt-6 pt-6 border-t border-line">
              <p class="font-medium tabular-nums color-strong">RM 240</p>
              <?php component('button', ['label' => 'Checkout', 'color' => 'primary', 'size' => 'small']); ?>
            </div>
          </div>
          <figcaption class="mt-3 text-sm leading-normal color-default">
            Block in a <code>p-6</code> card: <code>mt-6 pt-6 border-t border-line</code>.
          </figcaption>
        </figure>
        <figure class="divider-example">
          <ul class="px-6 rounded-panel border border-line bg-surface divide-y divide-line">
            <?php foreach ($design_divider_line_items as $design_line_item): ?>
              <li class="flex items-center gap-3 py-3">
                <?php component('thumbnail', ['size' => '40', 'class' => 'shrink-0']); ?>
                <div class="flex-1 min-w-0">
                  <p class="font-medium color-strong"><?= e($design_line_item['name']); ?></p>
                  <p class="text-sm color-muted"><?= e($design_line_item['meta']); ?></p>
                </div>
                <span class="tabular-nums color-strong"><?= e($design_line_item['price']); ?></span>
              </li>
            <?php endforeach; ?>
          </ul>
          <figcaption class="mt-3 text-sm leading-normal color-default">
            Rows: <code>divide-y divide-line</code> on the list, <code>py-3</code> on each row. The card border
            closes the list, so the rows draw no outer line.
          </figcaption>
        </figure>
        <figure class="divider-example">
          <ol class="px-6 rounded-panel border border-line bg-surface divide-y divide-dashed divide-line">
            <?php foreach ($design_divider_steps_list as $design_step_item): ?>
              <li class="flex items-center gap-2 py-3">
                <?php svg($design_step_item['icon'], 'size-5 shrink-0 ' . $design_step_item['tone']); ?>
                <span class="flex-1 min-w-0 color-strong"><?= e($design_step_item['label']); ?></span>
                <?php component('badge', $design_step_item['badge']); ?>
              </li>
            <?php endforeach; ?>
          </ol>
          <figcaption class="mt-3 text-sm leading-normal color-default">
            Items in one group: <code>divide-dashed</code>, same row padding.
          </figcaption>
        </figure>
        <figure class="divider-example">
          <div class="p-6 rounded-panel border border-line bg-surface">
            <div class="flex items-center gap-3">
              <span aria-hidden="true" class="flex-1 h-px bg-line"></span>
              <span class="text-sm color-muted">or</span>
              <span aria-hidden="true" class="flex-1 h-px bg-line"></span>
            </div>
          </div>
          <figcaption class="mt-3 text-sm leading-normal color-default">
            Labelled divider: two <code>h-px bg-line</code> lines with <code>gap-3</code> around the label.
          </figcaption>
        </figure>
      </div>
    </div>

    <div class="section-demo grid gap-6 p-8 rounded-control border border-line bg-surface js-component-design-demo">
      <h3 class="section-demo-title text-xl font-semibold color-strong">Vertical</h3>
      <div class="divider-examples grid gap-8 md:grid-cols-2">
        <figure class="divider-example">
          <div class="grid grid-cols-3 py-5 rounded-panel border border-line bg-surface divide-x divide-line">
            <div class="px-5"><p class="text-sm color-muted">Orders</p><p class="mt-1 text-xl font-medium">128</p></div>
            <div class="px-5"><p class="text-sm color-muted">Refills</p><p class="mt-1 text-xl font-medium">42</p></div>
            <div class="px-5"><p class="text-sm color-muted">Reviews</p><p class="mt-1 text-xl font-medium">9</p></div>
          </div>
          <figcaption class="mt-3 text-sm leading-normal color-default">
            Columns: <code>divide-x divide-line</code> on the parent, the same <code>px-N</code> on each column.
          </figcaption>
        </figure>
        <figure class="divider-example">
          <div class="flex items-center gap-3 p-5 rounded-panel border border-line bg-surface">
            <?php component('button', [
              'label' => 'Edit',
              'icon'  => 'edit-line',
              'color' => 'ghost',
              'size'  => 'xs',
            ]); ?>
            <span aria-hidden="true" class="w-px h-4 bg-line"></span>
            <?php component('button', ['label' => 'Duplicate', 'color' => 'ghost', 'size' => 'xs']); ?>
            <span aria-hidden="true" class="w-px h-4 bg-line"></span>
            <?php component('button', [
              'label' => 'Delete',
              'icon'  => 'delete-bin-line',
              'color' => 'ghost',
              'size'  => 'xs',
            ]); ?>
          </div>
          <figcaption class="mt-3 text-sm leading-normal color-default">
            Inline: <code>w-px h-4 bg-line</code> as an item in the row, so the row gap sits on both sides.
          </figcaption>
        </figure>
      </div>
    </div>

    <div class="section-demo grid gap-6 p-8 rounded-control border border-line bg-surface js-component-design-demo">
      <h3 class="section-demo-title text-xl font-semibold color-strong">Applying Dividers</h3>
      <?php component('components/design/guide-steps', ['steps' => $design_divider_steps]); ?>
    </div>

    <div class="section-demo grid gap-6 p-8 rounded-control border border-line bg-surface js-component-design-demo">
      <h3 class="section-demo-title text-xl font-semibold color-strong">
        Do &amp; Don&rsquo;t
      </h3>
      <div class="guide-pairs grid gap-6">
        <div class="guide-pair grid gap-4 sm:grid-cols-2">
          <figure class="guide-example">
            <div class="guide-example-stage p-6 rounded-control bg-surface-muted">
              <div class="p-5 rounded-panel border border-line bg-surface">
                <p class="font-medium color-strong">Delivery</p>
                <p class="mt-1 text-sm color-muted">2 to 3 working days</p>
                <div class="mt-5 pt-5 border-t border-line">
                  <p class="font-medium color-strong">Payment</p>
                  <p class="mt-1 text-sm color-muted">Card or FPX</p>
                </div>
              </div>
            </div>
            <?php component('components/design/guide-caption', [
              'type' => 'do',
              'text' => 'the same space above and below the line: mt-5 pt-5 in a p-5 card.',
            ]); ?>
          </figure>
          <figure class="guide-example">
            <div class="guide-example-stage p-6 rounded-control bg-surface-muted">
              <div class="p-5 rounded-panel border border-line bg-surface">
                <p class="font-medium color-strong">Delivery</p>
                <p class="mt-1 text-sm color-muted">2 to 3 working days</p>
                <div class="mt-8 pt-2 border-t border-line">
                  <p class="font-medium color-strong">Payment</p>
                  <p class="mt-1 text-sm color-muted">Card or FPX</p>
                </div>
              </div>
            </div>
            <?php component('components/design/guide-caption', [
              'type' => 'dont',
              'text' => 'uneven space. The line sticks to the block below and loses its middle position.',
            ]); ?>
          </figure>
        </div>

        <div class="guide-pair grid gap-4 sm:grid-cols-2">
          <figure class="guide-example">
            <div class="guide-example-stage p-6 rounded-control bg-surface-muted">
              <ul class="px-5 rounded-panel border border-line bg-surface divide-y divide-line">
                <li class="py-3">Hair serum</li>
                <li class="py-3">Tablets</li>
              </ul>
            </div>
            <?php component('components/design/guide-caption', [
              'type' => 'do',
              'text' => 'divide-y between rows; the card border closes the list.',
            ]); ?>
          </figure>
          <figure class="guide-example">
            <div class="guide-example-stage p-6 rounded-control bg-surface-muted">
              <ul class="grid gap-3 px-5 rounded-panel border border-line bg-surface">
                <li class="py-3 border-b border-line">Hair serum</li>
                <li class="py-3 border-b border-line">Tablets</li>
              </ul>
            </div>
            <?php component('components/design/guide-caption', [
              'type' => 'dont',
              'text' => 'a gap with row borders, and a last line against the card border. Lines sit off-centre '
                      . 'and double up.',
            ]); ?>
          </figure>
        </div>
      </div>
      <?php component('components/design/guide-rules', $design_divider_rules); ?>
    </div>
  </div>
</section>
