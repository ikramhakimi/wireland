<?php

$design_divider_types = [
  [
    'type'    => 'Section',
    'code'    => '.section border-t border-line',
    'spacing' => 'Section padding (py-15, sm:py-20) on both sides',
    'use'     => 'Between page sections.',
  ],
  [
    'type'    => 'Block',
    'code'    => 'mt-N pt-N border-t border-line',
    'spacing' => 'Equal above and below. Inside a card: the card padding (p-6 → 6). Outside: block 6 or region 8',
    'use'     => 'Splits a card or panel into parts: summary and totals, details and actions.',
  ],
  [
    'type'    => 'Rows',
    'code'    => 'divide-y divide-line + py-N on each row',
    'spacing' => 'Rows py-2 (compact), py-3 (default) or py-4 (roomy); never gap with divide',
    'use'     => 'Lists of equal rows: orders, settings, line items.',
  ],
  [
    'type'    => 'Items',
    'code'    => 'divide-y divide-dashed divide-line',
    'spacing' => 'Same row padding as Rows',
    'use'     => 'Items inside one group: steps, answers, repeater items. Quieter than a solid row line.',
  ],
  [
    'type'    => 'Columns',
    'code'    => 'divide-x divide-line + px-N on each column',
    'spacing' => 'Equal on both sides of the line: group 4 or block 6',
    'use'     => 'Side-by-side panels and stat groups.',
  ],
  [
    'type'    => 'Inline',
    'code'    => '<span aria-hidden="true" class="w-px h-4 bg-line"></span>',
    'spacing' => 'The row gap on both sides (gap-2 or gap-3); height matches the text line: h-4 for xs/sm, h-5 base',
    'use'     => 'Between actions or metadata in one row.',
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
    'Use dashed dividers for items inside one group, solid for rows and blocks.',
    'Match an inline separator to the text height and the row gap.',
  ],
  'dont' => [
    'Add a divider where a gap already separates the groups. Use one or the other.',
    'Combine gap with divide-y; the line ends up off-centre.',
    'Let the last row draw a border inside a bordered card. The two lines double up.',
    'Use border-b-2 or border-t-2 to separate content. 2px lines mark the selected tab or state.',
    'Draw a line with an empty div between blocks. Put the border on the block.',
  ],
];

?>
<section id="design-dividers" aria-labelledby="design-dividers-title" class="section border-t border-line">
  <?php component('components/design/section-header', [
    'id'          => 'design-dividers',
    'title'       => 'Dividers',
    'description' => 'Use a divider when space alone does not show where one part ends. Draw it from the parent, '
                   . 'keep the space on both sides equal, and pick the weight by level.',
    'sources'     => ['assets/css/foundations.css', 'docs/conventions-classes.md'],
  ]); ?>
  <div class="section-content grid gap-10 mt-6 leading-relaxed">
    <div class="section-demo p-10 text-base rounded-control border border-line bg-surface">
      <h3 class="section-demo-title -ml-5 -mt-5 mb-10 text-xl font-semibold color-strong">Divider Types</h3>
      <div class="type-specimens divide-y divide-line">
        <?php foreach ($design_divider_types as $design_divider): ?>
          <div class="type-specimen grid gap-4 py-5
            md:grid-cols-3">
            <p class="type-label font-medium color-strong"><?= e($design_divider['type']); ?></p>
            <div class="type-details min-w-0
              md:col-span-2">
              <code class="type-code block text-xs color-strong break-words"><?= e($design_divider['code']); ?></code>
              <p class="mt-2 text-sm leading-normal color-default"><?= e($design_divider['spacing']); ?></p>
              <p class="mt-1 text-sm leading-normal color-muted"><?= e($design_divider['use']); ?></p>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="section-demo p-10 text-base rounded-control border border-line bg-surface">
      <h3 class="section-demo-title -ml-5 -mt-5 mb-10 text-xl font-semibold color-strong">Horizontal</h3>
      <div class="divider-examples grid gap-8 md:grid-cols-2">
        <figure class="divider-example">
          <div class="p-6 rounded-panel border border-line bg-surface">
            <p class="font-medium color-strong">Order summary</p>
            <p class="mt-1 text-sm color-muted">3 items</p>
            <div class="flex justify-between gap-4 mt-6 pt-6 border-t border-line">
              <p class="font-medium color-strong">Total</p>
              <p class="font-medium tabular-nums color-strong">RM 240</p>
            </div>
          </div>
          <figcaption class="mt-3 text-sm leading-normal color-default">
            Block in a <code>p-6</code> card: <code>mt-6 pt-6 border-t border-line</code>.
          </figcaption>
        </figure>
        <figure class="divider-example">
          <ul class="px-6 rounded-panel border border-line bg-surface divide-y divide-line">
            <li class="flex justify-between gap-4 py-3">
              <span>Hair serum</span><span class="tabular-nums">RM 120</span>
            </li>
            <li class="flex justify-between gap-4 py-3">
              <span>Tablets</span><span class="tabular-nums">RM 90</span>
            </li>
            <li class="flex justify-between gap-4 py-3">
              <span>Delivery</span><span class="tabular-nums">RM 30</span>
            </li>
          </ul>
          <figcaption class="mt-3 text-sm leading-normal color-default">
            Rows: <code>divide-y divide-line</code> on the list, <code>py-3</code> on each row. The card border
            closes the list, so the rows draw no outer line.
          </figcaption>
        </figure>
        <figure class="divider-example">
          <ol class="px-6 rounded-panel border border-line bg-surface divide-y divide-dashed divide-line">
            <li class="py-3"><p class="font-medium color-strong">Upload photos</p></li>
            <li class="py-3"><p class="font-medium color-strong">Answer the questions</p></li>
            <li class="py-3"><p class="font-medium color-strong">Doctor review</p></li>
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

    <div class="section-demo p-10 text-base rounded-control border border-line bg-surface">
      <h3 class="section-demo-title -ml-5 -mt-5 mb-10 text-xl font-semibold color-strong">Vertical</h3>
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
          <div class="flex items-center gap-3 p-5 rounded-panel border border-line bg-surface text-sm">
            <span class="color-default">Edit</span>
            <span aria-hidden="true" class="w-px h-4 bg-line"></span>
            <span class="color-default">Duplicate</span>
            <span aria-hidden="true" class="w-px h-4 bg-line"></span>
            <span class="color-negative">Delete</span>
          </div>
          <figcaption class="mt-3 text-sm leading-normal color-default">
            Inline: <code>w-px h-4 bg-line</code> as an item in the row, so the row gap sits on both sides.
          </figcaption>
        </figure>
      </div>
    </div>

    <div class="section-demo p-10 text-base rounded-control border border-line bg-surface">
      <h3 class="section-demo-title -ml-5 -mt-5 mb-10 text-xl font-semibold color-strong">Applying Dividers</h3>
      <?php component('components/design/guide-steps', ['steps' => $design_divider_steps]); ?>
    </div>

    <div class="section-demo p-10 text-base rounded-control border border-line bg-surface">
      <h3 class="section-demo-title -ml-5 -mt-5 mb-10 text-xl font-semibold color-strong">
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
