<?php

// Tiers and roles mirror docs/motion-tokens.md. Classes stay literal so Tailwind can find them.
$design_motion_tiers = [
  [
    'label' => 'Fast',
    'code'  => 'duration-fast · 150ms',
    'use'   => 'Hover, press, toggle thumb, chevron, overlay exit.',
    'mover' => 'duration-fast',
  ],
  [
    'label' => 'Base',
    'code'  => 'duration-base · 200ms',
    'use'   => 'Dropdown and modal enter, fades, backdrop, card reveal, panel exit.',
    'mover' => 'duration-base',
  ],
  [
    'label' => 'Slow',
    'code'  => 'duration-slow · 300ms',
    'use'   => 'Drawer, sheet and mobile nav enter, carousel slide, progress ring. The ceiling for UI motion.',
    'mover' => 'duration-slow',
  ],
];

// points: cubic-bezier x1, y1, x2, y2, drawn as the curve beside each track.
$design_motion_eases = [
  [
    'label'  => 'Enter',
    'code'   => 'ease-enter',
    'use'    => 'Something arrives: drawer, sheet, mobile nav, dropdown, modal.',
    'points' => [0.2, 0, 0, 1],
    'mover'  => 'ease-enter',
  ],
  [
    'label'  => 'Exit',
    'code'   => 'ease-exit',
    'use'    => 'Something leaves: the same overlays on close, one tier faster.',
    'points' => [0.4, 0, 1, 1],
    'mover'  => 'ease-exit',
  ],
  [
    'label'  => 'Move',
    'code'   => 'ease-move',
    'use'    => 'Something already on screen moves: carousel, gallery, switch thumb, progress ring.',
    'points' => [0.4, 0, 0.2, 1],
    'mover'  => 'ease-move',
  ],
  [
    'label'  => 'Out',
    'code'   => 'ease-out',
    'use'    => 'Hover color, fades, press and small reveals. Tailwind default.',
    'points' => [0, 0, 0.2, 1],
    'mover'  => 'ease-out',
  ],
];

$design_motion_recipes = [
  'hover'    => ['label' => 'Hover', 'code' => 'transition-colors (fast, ease-out)'],
  'press'    => ['label' => 'Press', 'code' => 'scale 0.96 · fast ease-out · button.css'],
  'chevron'  => ['label' => 'Chevron', 'code' => 'transition-transform duration-fast ease-out'],
  'switch'   => ['label' => 'Switch', 'code' => 'thumb translate · fast · cross-fade when reduced'],
  'dropdown' => ['label' => 'Dropdown', 'code' => 'opacity + translate-y-1 · base enter, fast exit'],
  'modal'    => ['label' => 'Modal', 'code' => 'opacity + scale 0.96 · base enter, fast exit'],
  'drawer'   => ['label' => 'Drawer', 'code' => 'translate from edge · slow enter, base exit'],
];

$design_motion_switch = [
  'id'    => 'design-motion-switch',
  'label' => 'Email reminders',
  'type'  => 'switch',
  'name'  => 'design-motion-switch',
];

$design_motion_steps = [
  [
    'title' => 'Ask if it should move',
    'text'  => 'Motion explains a change: where something came from or went. Tab switches, filtering, typing '
             . 'and focus moves change instantly.',
  ],
  [
    'title' => 'Pick the tier by distance',
    'text'  => 'Fast for small feedback on the spot, base for overlays near their trigger, slow for panels that '
             . 'cross the screen. 300ms is the ceiling.',
  ],
  [
    'title' => 'Pick the curve by direction',
    'text'  => 'Enter for arrivals, exit for departures, move for things already on screen, ease-out for color '
             . 'and fades. Exit runs one tier faster than enter.',
  ],
  [
    'title' => 'Plan the reduced version',
    'text'  => 'Under reduced motion, movement turns into an opacity change or none. Color fades stay. Smooth '
             . 'scrolling becomes instant.',
  ],
];

$design_motion_rules = [
  'do'   => [
    'Use duration-fast, duration-base, duration-slow and the ease-* tokens; CSS reads the same variables.',
    'Name the properties: transition-colors, transition-transform, transition-[opacity,translate].',
    'Animate transform, translate, scale, rotate, opacity and colors only.',
    'Give every transform transition motion-reduce:transition-none, or an opacity fallback in component CSS.',
    'Use the same recipe for the same element: every drawer, every dropdown.',
    'Match JS close timers to the token, and set them to 0 under reduced motion.',
  ],
  'dont' => [
    'Use transition-all, raw duration-300 or arbitrary ease-[cubic-bezier(...)] values.',
    'Animate width, height, max-width or margin.',
    'Go past 300ms for UI. Longer timing is choreography and stays local to one component.',
    'Animate tab switches, filtering, typing or tooltips.',
    'Use ease-in for an entrance or linear for UI movement.',
    'Scroll smoothly without checking prefers-reduced-motion.',
  ],
];

?>
<section id="design-motion" aria-labelledby="design-motion-title"
  class="design-section py-10 border-t border-line scroll-mt-6 js-component-design-section">
  <?php component('components/design/section-header', [
    'id'          => 'design-motion',
    'title'       => 'Motion',
    'description' => 'Motion shows where something came from or went. Pick the tier by distance and the curve by '
                   . 'direction, keep it under 300ms, and plan the reduced-motion version first.',
    'sources'     => ['assets/css/foundations.css', 'docs/motion-tokens.md'],
  ]); ?>
  <div class="section-content grid gap-8 mt-8">
    <div class="section-demo grid gap-6 p-8 rounded-control border border-line bg-surface
      js-component-design-demo js-component-design-motion"
      data-open="false">
      <header class="section-demo-header flex-split gap-4">
        <h3 class="section-demo-title text-xl font-semibold color-strong">Duration Tiers</h3>
        <?php component('button', [
          'label'         => 'Play',
          'element'       => 'button',
          'size'          => 'small',
          'icon'          => 'play-fill',
          'icon_position' => 'start',
          'js_hook'       => 'js-component-design-motion-toggle',
        ]); ?>
      </header>
      <div class="type-specimens divide-y divide-line">
        <?php foreach ($design_motion_tiers as $design_tier): ?>
          <div class="type-specimen grid gap-6 py-6 first:pt-0 last:pb-0
            lg:grid-cols-4">
            <div class="type-details min-w-0">
              <p class="type-label font-medium color-strong"><?= e($design_tier['label']); ?></p>
              <code class="type-code block mt-2 text-xs color-strong"><?= e($design_tier['code']); ?></code>
              <p class="type-usage mt-2 text-sm leading-normal color-muted"><?= e($design_tier['use']); ?></p>
            </div>
            <div aria-hidden="true" class="motion-track self-center p-1 rounded-control bg-surface-muted
              lg:col-span-3">
              <span class="motion-mover block w-[calc(100%-2rem)] transition-transform ease-enter
                <?= $design_tier['mover']; ?>
                motion-reduce:transition-none
                [[data-open=true]_&]:translate-x-full">
                <span class="block size-8 rounded-inset bg-primary"></span>
              </span>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="section-demo grid gap-6 p-8 rounded-control border border-line bg-surface
      js-component-design-demo js-component-design-motion"
      data-open="false">
      <header class="section-demo-header flex-split gap-4">
        <h3 class="section-demo-title text-xl font-semibold color-strong">Easing Roles</h3>
        <?php component('button', [
          'label'         => 'Play',
          'element'       => 'button',
          'size'          => 'small',
          'icon'          => 'play-fill',
          'icon_position' => 'start',
          'js_hook'       => 'js-component-design-motion-toggle',
        ]); ?>
      </header>
      <p class="section-demo-note max-w-3xl leading-relaxed color-default">
        Every track runs at <code>duration-slow</code> so the curves can be compared.
      </p>
      <div class="type-specimens divide-y divide-line">
        <?php foreach ($design_motion_eases as $design_ease): ?>
          <?php
          [$x1, $y1, $x2, $y2] = $design_ease['points'];
          $design_curve = sprintf(
            'M0 40 C%s %s %s %s 40 0',
            $x1 * 40,
            40 - $y1 * 40,
            $x2 * 40,
            40 - $y2 * 40
          );
          ?>
          <div class="type-specimen grid gap-6 py-6 first:pt-0 last:pb-0
            lg:grid-cols-4">
            <div class="type-details flex gap-4 min-w-0">
              <svg aria-hidden="true" viewBox="-2 -2 44 44" class="motion-curve shrink-0 size-12 overflow-visible">
                <rect x="0" y="0" width="40" height="40" rx="2" class="fill-surface-subtle stroke-line"/>
                <path d="<?= e($design_curve); ?>" fill="none" stroke-width="2" stroke-linecap="round"
                  class="stroke-primary"/>
              </svg>
              <div class="min-w-0">
                <p class="type-label font-medium color-strong"><?= e($design_ease['label']); ?></p>
                <code class="type-code block mt-2 text-xs color-strong"><?= e($design_ease['code']); ?></code>
                <p class="type-usage mt-2 text-sm leading-normal color-muted"><?= e($design_ease['use']); ?></p>
              </div>
            </div>
            <div aria-hidden="true" class="motion-track self-center p-1 rounded-control bg-surface-muted
              lg:col-span-3">
              <span class="motion-mover block w-[calc(100%-2rem)] transition-transform duration-slow
                <?= $design_ease['mover']; ?>
                motion-reduce:transition-none
                [[data-open=true]_&]:translate-x-full">
                <span class="block size-8 rounded-inset bg-primary"></span>
              </span>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="section-demo grid gap-6 p-8 rounded-control border border-line bg-surface js-component-design-demo">
      <header class="section-demo-header">
        <h3 class="section-demo-title text-xl font-semibold color-strong">Recipes</h3>
        <p class="section-demo-description max-w-3xl mt-2 leading-relaxed color-default">
          Live versions of the common recipes. Overlays enter on the base or slow tier and leave one tier faster.
          With reduced motion on, they fade instead of moving.
        </p>
      </header>
      <div class="motion-recipes grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        <?php foreach ($design_motion_recipes as $design_recipe_key => $design_recipe): ?>
          <?php $design_recipe_toggle = in_array($design_recipe_key, ['dropdown', 'modal', 'drawer'], true); ?>
          <figure class="motion-recipe flex flex-col<?= $design_recipe_toggle ? ' js-component-design-motion' : ''; ?>"
            <?= $design_recipe_toggle ? 'data-open="false"' : ''; ?>>
            <div class="motion-stage relative flex-center h-48 p-6 rounded-panel bg-surface-subtle overflow-hidden">
              <?php if ($design_recipe_key === 'hover'): ?>
                <ul class="w-full max-w-56 p-1 rounded-panel ring-1 ring-line bg-surface">
                  <li><a href="#design-motion" class="block px-3 py-2 rounded-inset color-default transition-colors
                    hover:bg-surface-muted hover:color-strong">Orders</a></li>
                  <li><a href="#design-motion" class="block px-3 py-2 rounded-inset color-default transition-colors
                    hover:bg-surface-muted hover:color-strong">Clients</a></li>
                </ul>
              <?php elseif ($design_recipe_key === 'press'): ?>
                <?php component('button', [
                  'label'   => 'Press and hold',
                  'element' => 'button',
                  'color'   => 'primary',
                ]); ?>
              <?php elseif ($design_recipe_key === 'chevron'): ?>
                <details class="group w-full max-w-56 rounded-panel ring-1 ring-line bg-surface">
                  <summary class="flex-split gap-3 px-4 py-3 font-medium color-strong list-none cursor-pointer
                    [&::-webkit-details-marker]:hidden">
                    Delivery
                    <?php svg('arrow-down-s-line', 'size-5 color-muted transition-transform duration-fast ease-out '
                      . 'group-open:rotate-180 motion-reduce:transition-none'); ?>
                  </summary>
                  <p class="px-4 pb-3 text-sm color-muted">2 to 3 working days</p>
                </details>
              <?php elseif ($design_recipe_key === 'switch'): ?>
                <?php component('forms/choice', $design_motion_switch); ?>
              <?php elseif ($design_recipe_key === 'dropdown'): ?>
                <div aria-hidden="true" class="flex flex-col items-end gap-2 w-full max-w-48 self-start">
                  <span class="flex-center size-8 rounded-control border border-line bg-surface color-strong">
                    <?php svg('more-2-fill', 'size-4'); ?>
                  </span>
                  <ul class="w-full p-1 rounded-panel border border-line bg-surface shadow-overlay
                    opacity-0 translate-y-1 transition-[opacity,translate] duration-fast ease-exit
                    motion-reduce:translate-y-0
                    [[data-open=true]_&]:opacity-100 [[data-open=true]_&]:translate-y-0
                    [[data-open=true]_&]:duration-base [[data-open=true]_&]:ease-enter">
                    <li class="px-3 py-2 text-sm rounded-inset color-default">Edit</li>
                    <li class="px-3 py-2 text-sm rounded-inset color-default">Reschedule</li>
                  </ul>
                </div>
              <?php elseif ($design_recipe_key === 'modal'): ?>
                <div aria-hidden="true" class="absolute inset-0 flex-center p-6">
                  <span class="absolute inset-0 bg-overlay/50 opacity-0 transition-opacity duration-fast ease-out
                    [[data-open=true]_&]:opacity-100 [[data-open=true]_&]:duration-base"></span>
                  <div class="relative w-full max-w-48 p-4 rounded-panel bg-surface shadow-modal
                    opacity-0 scale-96 transition-[opacity,scale] duration-fast ease-exit
                    motion-reduce:scale-100
                    [[data-open=true]_&]:opacity-100 [[data-open=true]_&]:scale-100
                    [[data-open=true]_&]:duration-base [[data-open=true]_&]:ease-enter">
                    <p class="font-medium color-strong">Cancel order?</p>
                    <p class="mt-1 text-sm color-muted">The client gets a refund.</p>
                  </div>
                </div>
              <?php else: ?>
                <div aria-hidden="true" class="absolute inset-0">
                  <span class="absolute inset-0 bg-overlay/50 opacity-0 transition-opacity duration-base ease-out
                    [[data-open=true]_&]:opacity-100"></span>
                  <div class="absolute inset-y-0 right-0 w-3/5 p-4 bg-surface shadow-modal
                    translate-x-full transition-[opacity,translate] duration-base ease-exit
                    motion-reduce:translate-x-0 motion-reduce:opacity-0
                    [[data-open=true]_&]:translate-x-0 [[data-open=true]_&]:opacity-100
                    [[data-open=true]_&]:duration-slow [[data-open=true]_&]:ease-enter">
                    <p class="font-medium color-strong">Cart</p>
                    <span class="block h-2 mt-4 rounded-inset bg-line"></span>
                    <span class="block h-2 w-2/3 mt-3 rounded-inset bg-line-subtle"></span>
                  </div>
                </div>
              <?php endif; ?>
            </div>
            <figcaption class="flex items-start justify-between gap-3 mt-3">
              <div class="min-w-0">
                <p class="font-medium color-strong"><?= e($design_recipe['label']); ?></p>
                <code class="block mt-1 text-xs color-muted"><?= e($design_recipe['code']); ?></code>
              </div>
              <?php if ($design_recipe_toggle): ?>
                <?php component('button', [
                  'label'      => 'Toggle',
                  'aria_label' => 'Toggle ' . strtolower($design_recipe['label']) . ' demo',
                  'element'    => 'button',
                  'size'       => 'xs',
                  'js_hook'    => 'js-component-design-motion-toggle',
                ]); ?>
              <?php endif; ?>
            </figcaption>
          </figure>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="section-demo grid gap-6 p-8 rounded-control border border-line bg-surface js-component-design-demo">
      <h3 class="section-demo-title text-xl font-semibold color-strong">Applying Motion</h3>
      <?php component('components/design/guide-steps', ['steps' => $design_motion_steps]); ?>
    </div>

    <div class="section-demo grid gap-6 p-8 rounded-control border border-line bg-surface js-component-design-demo">
      <h3 class="section-demo-title text-xl font-semibold color-strong">
        Do &amp; Don&rsquo;t
      </h3>
      <?php component('components/design/guide-rules', $design_motion_rules); ?>
    </div>
  </div>
</section>
