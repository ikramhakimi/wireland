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

// Layers are listed outside in, matching the nesting in each example below.
// Each layer: [name, surface, border, radius, space]; 'none' renders as a dash.
$design_layering_examples = [
  'dashboard' => [
    'title'   => 'Dashboard panel',
    'caption' => 'Zinc page, white panel, subtle block. Each step in drops one radius role and one padding tier.',
    'layers'  => [
      ['Page',    'bg-surface-muted',  'none',        'none',            'p-5'],
      ['Panel',   'bg-surface',        'border-line', 'rounded-panel',   'p-5'],
      ['Block',   'bg-surface-subtle', 'border-line', 'rounded-control', 'p-4'],
      ['Content', 'none',              'none',        'rounded-inset',   'gap-3'],
    ],
  ],
  'consumer'  => [
    'title'   => 'Consumer feature card',
    'caption' => 'White page, zinc card, white panel. No borders: the surface changes at every layer, so each edge '
               . 'already shows. Chips stay rounded-full at any depth.',
    'layers'  => [
      ['Page',  'bg-surface',       'none', 'none',            'p-5'],
      ['Card',  'bg-surface-muted', 'none', 'rounded-surface', 'p-6'],
      ['Panel', 'bg-surface',       'none', 'rounded-panel',   'p-4'],
      ['Rows',  'none',             'none', 'rounded-inset',   'gap-3'],
    ],
  ],
  'menu'      => [
    'title'   => 'Dropdown menu',
    'caption' => 'A tight panel: p-1 leaves almost no gap, so items take rounded-inset to sit parallel to the edge.',
    'layers'  => [
      ['Page',  'bg-surface-muted', 'none',        'none',          'p-5'],
      ['Panel', 'bg-surface',       'border-line', 'rounded-panel', 'p-1'],
      ['Item',  'bg-surface-muted', 'none',        'rounded-inset', 'px-3 py-2'],
    ],
  ],
];

$design_layering_rows = [
  ['name' => 'Gentle Cleanser', 'meta' => '150 ml', 'price' => 'RM 65'],
  ['name' => 'Barrier Cream',   'meta' => '50 ml',  'price' => 'RM 89'],
];

$design_layering_menu = [
  ['label' => 'View order',    'icon' => 'eye-line',       'active' => false],
  ['label' => 'Edit delivery', 'icon' => 'edit-line',      'active' => true],
  ['label' => 'Copy order ID', 'icon' => 'file-copy-line', 'active' => false],
];

// Grouping ladder, weakest signal first. Each step renders through components/design/grouping-sample.
$design_grouping_steps = [
  [
    'type'  => 'space',
    'title' => 'Space',
    'when'  => 'The default. The gap inside a group is at least one tier smaller than the gap between groups.',
    'code'  => 'gap-3 inside, gap-6 between',
  ],
  [
    'type'  => 'heading',
    'title' => 'Heading',
    'when'  => 'Two or more groups hold the same kind of item, and people scan them by name.',
    'code'  => 'text-sm font-semibold color-strong',
  ],
  [
    'type'  => 'divider',
    'title' => 'Divider',
    'when'  => 'Groups of equal weight sit side by side and the gap alone does not split them.',
    'code'  => 'divide-y divide-line, py-5 on each group',
  ],
  [
    'type'  => 'fill',
    'title' => 'Fill',
    'when'  => 'One group is a different kind of content: a summary, read-only details or the selected item. '
             . 'It has no action of its own.',
    'code'  => 'p-4 rounded-control border border-line bg-surface-subtle',
  ],
  [
    'type'  => 'border',
    'title' => 'Border box',
    'when'  => 'Each group stands alone: it has its own name and action, or it repeats in a list or grid.',
    'code'  => 'p-5 rounded-panel border border-line bg-surface',
  ],
];

$design_layering_rules = [
  'do'   => [
    'Change the surface at every layer: zinc and white alternate, subtle only inside a white panel.',
    'Drop one radius role and one padding tier per layer: panel p-5, block p-4, rows gap-3.',
    'Give dashboard panels and subtle blocks border-line. Consumer layers change surface, so they need none.',
    'Group with the weakest signal that works, and move up the ladder one step at a time.',
    'Give repeated items the same treatment: all boxed or none.',
    'Keep 2 to 7 items in a group, and keep the padding of a box at least the gap inside it.',
  ],
  'dont' => [
    'Nest white on white without a border or a subtle step. The layers merge.',
    'Combine a divider, a border and a fill on the same edge. One signal per boundary.',
    'Box a single line of text. A box needs two or more items or its own action.',
    'Go deeper than three boxes (page, panel, block). Inside a block, use space or dividers.',
    'Indent a group without a reason. Its content shares the left edge with its heading.',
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
      <h3 class="section-demo-title -ml-5 -mt-5 mb-10 text-xl font-semibold color-strong">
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

    <div class="section-demo p-10 text-base rounded-control border border-line bg-surface">
      <h3 class="section-demo-title -ml-5 -mt-5 mb-10 text-xl font-semibold color-strong">Applying Radius</h3>
      <?php component('components/design/guide-steps', ['steps' => $design_radius_steps]); ?>
    </div>

    <div class="section-demo p-10 text-base rounded-control border border-line bg-surface">
      <h3 class="section-demo-title -ml-5 -mt-5 mb-10 text-xl font-semibold color-strong">
        Layering &amp; Grouping
      </h3>
      <p class="foundation-description">
        Surface, border, radius and padding move together. Each layer in changes the surface, drops one radius role
        and drops one padding tier, so the corners stay parallel and every level reads as one step deeper.
      </p>
      <div class="layering-examples grid mt-6 divide-y divide-line">
        <figure class="layering-example grid items-start gap-6 py-8 first:pt-0 last:pb-0 lg:grid-cols-2 lg:gap-10">
          <div class="layering-stage p-5 rounded-control bg-surface-muted">
            <div class="layering-panel grid gap-6 p-5 rounded-panel border border-line bg-surface">
              <div class="flex items-start justify-between gap-3">
                <div class="grid gap-1">
                  <p class="font-semibold color-strong">Order #W-2041</p>
                  <p class="text-sm color-muted">Placed 21 Dec</p>
                </div>
                <?php component('badge', ['label' => 'Packing', 'tone' => 'attention']); ?>
              </div>
              <div class="layering-block flex items-center gap-3 p-4 rounded-control border border-line
                bg-surface-subtle">
                <?php component('thumbnail', ['size' => '32', 'class' => 'shrink-0']); ?>
                <div class="flex-1 min-w-0">
                  <p class="text-sm font-medium color-strong">Barrier Cream</p>
                  <p class="text-sm color-muted">50 ml, qty 1</p>
                </div>
                <span class="text-sm tabular-nums color-strong">RM 89</span>
              </div>
              <div class="flex justify-end gap-2">
                <?php component('button', ['label' => 'Print label', 'size' => 'small']); ?>
                <?php component('button', ['label' => 'Mark shipped', 'color' => 'primary', 'size' => 'small']); ?>
              </div>
            </div>
          </div>
          <?php component('components/design/layering-legend', $design_layering_examples['dashboard']); ?>
        </figure>

        <figure class="layering-example grid items-start gap-6 py-8 first:pt-0 last:pb-0 lg:grid-cols-2 lg:gap-10">
          <div class="layering-stage p-5 rounded-control border border-line bg-surface">
            <div class="layering-card grid gap-6 p-6 rounded-surface bg-surface-muted">
              <div class="grid gap-2">
                <p class="text-lg font-semibold color-strong">Your dry skin routine</p>
                <div class="flex flex-wrap gap-2">
                  <span class="px-3 py-1 text-sm rounded-full border border-line-strong bg-surface">Morning</span>
                  <span class="px-3 py-1 text-sm rounded-full border border-line-strong bg-surface">Night</span>
                </div>
              </div>
              <ul class="layering-panel grid gap-3 p-4 rounded-panel bg-surface">
                <?php foreach ($design_layering_rows as $design_layering_row): ?>
                  <li class="flex items-center gap-3">
                    <?php component('thumbnail', ['size' => '32', 'class' => 'shrink-0']); ?>
                    <div class="flex-1 min-w-0">
                      <p class="text-sm font-medium color-strong"><?= e($design_layering_row['name']); ?></p>
                      <p class="text-sm color-muted"><?= e($design_layering_row['meta']); ?></p>
                    </div>
                    <span class="text-sm tabular-nums color-strong"><?= e($design_layering_row['price']); ?></span>
                  </li>
                <?php endforeach; ?>
              </ul>
              <?php component('button', [
                'label' => 'Add routine to cart',
                'color' => 'primary',
                'class' => 'w-full',
              ]); ?>
            </div>
          </div>
          <?php component('components/design/layering-legend', $design_layering_examples['consumer']); ?>
        </figure>

        <figure class="layering-example grid items-start gap-6 py-8 first:pt-0 last:pb-0 lg:grid-cols-2 lg:gap-10">
          <div aria-hidden="true" class="layering-stage p-5 rounded-control bg-surface-muted">
            <ul class="layering-panel grid w-56 p-1 rounded-panel border border-line bg-surface">
              <?php foreach ($design_layering_menu as $design_menu_item): ?>
                <li class="flex items-center gap-2 px-3 py-2 text-sm rounded-inset color-strong
                  <?= $design_menu_item['active'] ? 'bg-surface-muted' : ''; ?>">
                  <?php svg($design_menu_item['icon'], 'size-4 shrink-0 color-muted'); ?>
                  <?= e($design_menu_item['label']); ?>
                </li>
              <?php endforeach; ?>
              <li class="mt-1 pt-1 border-t border-line">
                <span class="flex items-center gap-2 px-3 py-2 text-sm rounded-inset color-negative">
                  <?php svg('delete-bin-line', 'size-4 shrink-0'); ?>
                  Cancel order
                </span>
              </li>
            </ul>
          </div>
          <?php component('components/design/layering-legend', $design_layering_examples['menu']); ?>
        </figure>
      </div>

      <div class="grouping-ladder grid gap-6 mt-10 pt-10 border-t border-line">
        <div class="grid gap-2">
          <h4 class="text-lg font-semibold color-strong">Grouping Ladder</h4>
          <p class="foundation-description">
            The same two groups, five ways. Start at space and move up one step only when the step below does not
            show which items belong together.
          </p>
        </div>
        <ol class="grouping-steps grid divide-y divide-line">
          <?php foreach ($design_grouping_steps as $design_step_index => $design_grouping_step): ?>
            <li class="grouping-step grid items-start gap-6 py-8 first:pt-0 last:pb-0 lg:grid-cols-2 lg:gap-10">
              <div inert>
                <?php component('components/design/grouping-sample', ['type' => $design_grouping_step['type']]); ?>
              </div>
              <div class="grouping-step-text grid gap-2">
                <p class="font-semibold color-strong">
                  <span class="mr-1 tabular-nums color-muted"><?= e((string) ($design_step_index + 1)); ?></span>
                  <?= e($design_grouping_step['title']); ?>
                </p>
                <p class="text-sm leading-normal color-default"><?= e($design_grouping_step['when']); ?></p>
                <code class="text-xs color-muted"><?= e($design_grouping_step['code']); ?></code>
              </div>
            </li>
          <?php endforeach; ?>
        </ol>
      </div>

      <div class="guide-pairs grid gap-6 mt-10">
        <div class="guide-pair grid gap-4 sm:grid-cols-2">
          <figure class="guide-example">
            <div aria-hidden="true" class="guide-example-stage h-40 p-6 rounded-control bg-surface-muted">
              <div class="grid h-full p-4 rounded-panel border border-line bg-surface divide-y divide-line">
                <div class="grid content-center gap-2 pb-3">
                  <span class="h-3 w-20 rounded-inset bg-tone-200"></span>
                  <span class="h-3 w-32 rounded-inset bg-tone-200"></span>
                </div>
                <div class="grid content-center gap-2 pt-3">
                  <span class="h-3 w-20 rounded-inset bg-tone-200"></span>
                  <span class="h-3 w-32 rounded-inset bg-tone-200"></span>
                </div>
              </div>
            </div>
            <?php component('components/design/guide-caption', [
              'type' => 'do',
              'text' => 'one signal per boundary. A divider alone splits the two groups.',
            ]); ?>
          </figure>
          <figure class="guide-example">
            <div aria-hidden="true" class="guide-example-stage h-40 p-6 rounded-control bg-surface-muted">
              <div class="grid h-full p-2 rounded-panel border border-line bg-surface divide-y divide-line-strong">
                <div class="grid content-center gap-2 mb-2 p-2 rounded-control border border-line bg-surface-subtle">
                  <span class="h-3 w-20 rounded-inset bg-tone-200"></span>
                  <span class="h-3 w-32 rounded-inset bg-tone-200"></span>
                </div>
                <div class="grid content-center gap-2 mt-2 p-2 rounded-control border border-line bg-surface-subtle">
                  <span class="h-3 w-20 rounded-inset bg-tone-200"></span>
                  <span class="h-3 w-32 rounded-inset bg-tone-200"></span>
                </div>
              </div>
            </div>
            <?php component('components/design/guide-caption', [
              'type' => 'dont',
              'text' => 'a divider, a border and a fill on the same edge. Three signals say one thing.',
            ]); ?>
          </figure>
        </div>

        <div class="guide-pair grid gap-4 sm:grid-cols-2">
          <figure class="guide-example">
            <div class="guide-example-stage h-40 p-6 rounded-control bg-surface-muted">
              <div class="grid content-center gap-1 h-full p-4 rounded-panel border border-line bg-surface">
                <p class="text-sm font-semibold color-strong">Delivery</p>
                <p class="text-sm color-default">Arrives in 2 to 3 working days.</p>
              </div>
            </div>
            <?php component('components/design/guide-caption', [
              'type' => 'do',
              'text' => 'a single line sits on the panel with its heading.',
            ]); ?>
          </figure>
          <figure class="guide-example">
            <div class="guide-example-stage h-40 p-6 rounded-control bg-surface-muted">
              <div class="grid content-center gap-2 h-full p-4 rounded-panel border border-line bg-surface">
                <p class="text-sm font-semibold color-strong">Delivery</p>
                <p class="px-3 py-2 text-sm rounded-control border border-line bg-surface-subtle color-default">
                  Arrives in 2 to 3 working days.
                </p>
              </div>
            </div>
            <?php component('components/design/guide-caption', [
              'type' => 'dont',
              'text' => 'a box around one line of text. It groups nothing.',
            ]); ?>
          </figure>
        </div>

        <div class="guide-pair grid gap-4 sm:grid-cols-2">
          <figure class="guide-example">
            <div aria-hidden="true" class="guide-example-stage h-40 p-6 rounded-control bg-surface-muted">
              <div class="h-full p-3 rounded-panel border border-line bg-surface">
                <div class="grid h-full px-3 rounded-control border border-line bg-surface-subtle divide-y
                  divide-line">
                  <span class="flex items-center"><span class="h-3 w-28 rounded-inset bg-tone-200"></span></span>
                  <span class="flex items-center"><span class="h-3 w-20 rounded-inset bg-tone-200"></span></span>
                </div>
              </div>
            </div>
            <?php component('components/design/guide-caption', [
              'type' => 'do',
              'text' => 'page, panel, block. Inside the block, rows split with dividers.',
            ]); ?>
          </figure>
          <figure class="guide-example">
            <div aria-hidden="true" class="guide-example-stage h-40 p-6 rounded-control bg-surface-muted">
              <div class="h-full p-2 rounded-panel border border-line bg-surface">
                <div class="h-full p-2 rounded-control border border-line bg-surface-subtle">
                  <div class="h-full p-2 rounded-inset border border-line bg-surface">
                    <div class="flex items-center h-full px-2 rounded-mark border border-line bg-surface-subtle">
                      <span class="h-3 w-20 rounded-inset bg-tone-200"></span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <?php component('components/design/guide-caption', [
              'type' => 'dont',
              'text' => 'boxes four and five deep. The content shrinks and the edges crowd it.',
            ]); ?>
          </figure>
        </div>
      </div>

      <?php component('components/design/guide-rules', $design_layering_rules); ?>
    </div>

    <div class="section-demo p-10 text-base rounded-control border border-line bg-surface">
      <h3 class="section-demo-title -ml-5 -mt-5 mb-10 text-xl font-semibold color-strong">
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
