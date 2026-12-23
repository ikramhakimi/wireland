<?php

// One entry per elevation role in docs/shadow-tokens.md. The specimen markup for each key sits below.
$design_shadow_roles = [
  'raised'   => [
    'label' => 'Raised',
    'code'  => 'shadow-raised ring-1 ring-line',
    'use'   => 'Sits on the page, one step up: card, dashboard tile, active segmented tab, selected choice.',
  ],
  'overlay'  => [
    'label' => 'Overlay',
    'code'  => 'shadow-overlay border border-line',
    'use'   => 'Opens over content from a trigger: dropdown, navbar menu, tooltip, popover.',
  ],
  'floating' => [
    'label' => 'Floating',
    'code'  => 'shadow-floating',
    'use'   => 'Fixed or draggable over any content, with no backdrop: WhatsApp button, toggles, comparison handle.',
  ],
  'modal'    => [
    'label' => 'Modal',
    'code'  => 'shadow-modal',
    'use'   => 'Takes focus above a backdrop: modal, drawer, mobile nav panel, sheet.',
  ],
  'sticky'   => [
    'label' => 'Sticky',
    'code'  => 'shadow-sticky',
    'use'   => 'Upward shadow on a footer that content scrolls behind, such as a drawer or sheet footer.',
  ],
];

$design_shadow_menu_items = [
  ['label' => 'Edit',       'icon' => 'edit-line'],
  ['label' => 'Reschedule', 'icon' => 'calendar-line'],
  ['label' => 'Delete',     'icon' => 'delete-bin-line'],
];

$design_shadow_cart_items = [
  ['name' => 'Hair serum', 'price' => 'RM 120'],
  ['name' => 'Tablets',    'price' => 'RM 90'],
  ['name' => 'Shampoo',    'price' => 'RM 30'],
];

$design_shadow_steps = [
  [
    'title' => 'Name the layer',
    'text'  => 'Pick the role from what the element does, not from how deep it should look. A menu is overlay, '
             . 'a dialog is modal. Five roles is the ceiling.',
  ],
  [
    'title' => 'Pair with a line',
    'text'  => 'Raised and overlay sit white on white, so they keep ring-1 ring-line or border border-line. '
             . 'The line draws the edge; the shadow only adds depth.',
  ],
  [
    'title' => 'One shadow per stack',
    'text'  => 'Elements inside a raised card or a modal get no shadow of their own. Group them with space, '
             . 'dividers or fill.',
  ],
  [
    'title' => 'Leave it on hover',
    'text'  => 'Elevation marks the layer, not interaction. Hover changes the background or border; focus uses '
             . 'the outline.',
  ],
];

$design_shadow_rules = [
  'do'   => [
    'Use shadow-<role> tokens; the tint and depth come from foundations.css.',
    'Keep ring-1 ring-line or border border-line on raised and overlay elements.',
    'Add ring-1 ring-white/10 to a dark element on a dark page so its edge shows.',
    'Use shadow-sticky on a footer that content scrolls behind.',
    'Reset with shadow-none when a parent component already draws the layer.',
  ],
  'dont' => [
    'Use raw shadow-sm, shadow-lg, shadow-xl or arbitrary shadow-[...] values.',
    'Step up a role on hover, such as raised to overlay on a clickable card.',
    'Put a shadow on an element inside a shadowed card or modal.',
    'Use box-shadow to draw a divider. Lines use border and line tokens.',
    'Recolor a shadow with shadow-tone-* to make it stronger. Pick the next role instead.',
  ],
];

?>
<section id="design-shadows" aria-labelledby="design-shadows-title"
  class="design-section py-10 border-t border-line scroll-mt-6 js-component-design-section">
  <?php component('components/design/section-header', [
    'id'          => 'design-shadows',
    'title'       => 'Shadows',
    'description' => 'Shadows mark how far an element sits above the page. Pick the role from what the element '
                   . 'does, pair raised and overlay with a line, and keep one shadow per stack.',
    'sources'     => ['assets/css/foundations.css', 'docs/shadow-tokens.md'],
  ]); ?>
  <div class="section-content grid gap-8 mt-8">
    <div class="section-demo grid gap-6 p-8 rounded-control border border-line bg-surface js-component-design-demo">
      <h3 class="section-demo-title text-xl font-semibold color-strong">Elevation Roles</h3>
      <div class="type-specimens divide-y divide-line">
        <?php foreach ($design_shadow_roles as $design_role_key => $design_role): ?>
          <div class="type-specimen grid gap-6 py-8 first:pt-0 last:pb-0
            lg:grid-cols-4">
            <div class="type-details min-w-0">
              <p class="type-label font-medium color-strong"><?= e($design_role['label']); ?></p>
              <code class="type-code block mt-2 text-xs color-strong wrap-break-word">
                <?= e($design_role['code']); ?>
              </code>
              <p class="type-usage mt-2 text-sm leading-normal color-muted"><?= e($design_role['use']); ?></p>
            </div>
            <div inert class="shadow-stage relative flex-center min-h-52 p-6 rounded-panel bg-surface-subtle
              overflow-hidden
              lg:col-span-3">
              <?php if ($design_role_key === 'raised'): ?>
                <div class="grid w-full max-w-sm gap-4 sm:grid-cols-2">
                  <div class="p-4 rounded-panel ring-1 ring-line bg-surface shadow-raised">
                    <p class="text-sm color-muted">Next review</p>
                    <p class="mt-1 text-xl font-medium color-strong">14 Jan</p>
                  </div>
                  <div class="p-4 rounded-panel ring-1 ring-line bg-surface shadow-raised">
                    <p class="text-sm color-muted">Refills due</p>
                    <p class="mt-1 text-xl font-medium tabular-nums color-strong">3</p>
                  </div>
                </div>
              <?php elseif ($design_role_key === 'overlay'): ?>
                <div class="flex flex-col items-end gap-2 w-full max-w-56">
                  <span class="flex-center size-8 rounded-control border border-line bg-surface color-strong">
                    <?php svg('more-2-fill', 'size-4'); ?>
                  </span>
                  <ul class="w-full p-1 rounded-panel border border-line bg-surface shadow-overlay">
                    <?php foreach ($design_shadow_menu_items as $design_menu_item): ?>
                      <li class="flex items-center gap-2 px-3 py-2 text-sm rounded-inset color-default">
                        <?php svg($design_menu_item['icon'], 'size-4 color-muted'); ?>
                        <?= e($design_menu_item['label']); ?>
                      </li>
                    <?php endforeach; ?>
                  </ul>
                </div>
              <?php elseif ($design_role_key === 'floating'): ?>
                <div class="relative w-full max-w-sm p-5 rounded-panel ring-1 ring-line bg-surface">
                  <span class="block h-2 w-2/3 rounded-inset bg-line"></span>
                  <span class="block h-2 mt-3 rounded-inset bg-line-subtle"></span>
                  <span class="block h-2 w-5/6 mt-3 rounded-inset bg-line-subtle"></span>
                  <span class="block h-2 w-1/2 mt-3 rounded-inset bg-line-subtle"></span>
                  <span class="absolute -bottom-4 -right-4 flex-center size-12 rounded-full bg-surface color-strong
                    shadow-floating">
                    <?php svg('whatsapp-line', 'size-6'); ?>
                  </span>
                </div>
              <?php elseif ($design_role_key === 'modal'): ?>
                <span aria-hidden="true" class="absolute inset-0 bg-overlay/50"></span>
                <div class="relative w-full max-w-64 p-5 rounded-panel bg-surface shadow-modal">
                  <p class="font-medium color-strong">Cancel this order?</p>
                  <p class="mt-1 text-sm leading-normal color-muted">The client gets a refund in 3 to 5 days.</p>
                  <div class="flex justify-end gap-2 mt-4">
                    <?php component('button', ['label' => 'Keep', 'color' => 'secondary', 'size' => 'small']); ?>
                    <?php component('button', ['label' => 'Cancel order', 'color' => 'primary', 'size' => 'small']); ?>
                  </div>
                </div>
              <?php else: ?>
                <div class="flex flex-col w-full max-w-64 rounded-panel ring-1 ring-line bg-surface overflow-hidden">
                  <ul class="px-4 divide-y divide-line">
                    <?php foreach ($design_shadow_cart_items as $design_cart_item): ?>
                      <li class="flex-split gap-3 py-3 text-sm">
                        <span class="color-strong"><?= e($design_cart_item['name']); ?></span>
                        <span class="tabular-nums color-default"><?= e($design_cart_item['price']); ?></span>
                      </li>
                    <?php endforeach; ?>
                  </ul>
                  <div class="relative flex-split gap-3 p-4 bg-surface shadow-sticky">
                    <p class="font-medium tabular-nums color-strong">RM 240</p>
                    <?php component('button', ['label' => 'Checkout', 'color' => 'primary', 'size' => 'small']); ?>
                  </div>
                </div>
              <?php endif; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="section-demo grid gap-6 p-8 rounded-control border border-line bg-surface js-component-design-demo">
      <h3 class="section-demo-title text-xl font-semibold color-strong">Applying Shadows</h3>
      <?php component('components/design/guide-steps', ['steps' => $design_shadow_steps]); ?>
    </div>

    <div class="section-demo grid gap-6 p-8 rounded-control border border-line bg-surface js-component-design-demo">
      <h3 class="section-demo-title text-xl font-semibold color-strong">
        Do &amp; Don&rsquo;t
      </h3>
      <div class="guide-pairs grid gap-6">
        <div class="guide-pair grid gap-4 sm:grid-cols-2">
          <figure class="guide-example">
            <div inert class="guide-example-stage p-6 rounded-control bg-surface">
              <div class="p-5 rounded-panel ring-1 ring-line bg-surface shadow-raised">
                <p class="font-medium color-strong">Delivery</p>
                <p class="mt-1 text-sm color-muted">2 to 3 working days</p>
              </div>
            </div>
            <?php component('components/design/guide-caption', [
              'type' => 'do',
              'text' => 'a line with the raised shadow, so the card edge shows on a white page.',
            ]); ?>
          </figure>
          <figure class="guide-example">
            <div inert class="guide-example-stage p-6 rounded-control bg-surface">
              <div class="p-5 rounded-panel bg-surface shadow-raised">
                <p class="font-medium color-strong">Delivery</p>
                <p class="mt-1 text-sm color-muted">2 to 3 working days</p>
              </div>
            </div>
            <?php component('components/design/guide-caption', [
              'type' => 'dont',
              'text' => 'the shadow alone. White on white, the card edge fades out.',
            ]); ?>
          </figure>
        </div>

        <div class="guide-pair grid gap-4 sm:grid-cols-2">
          <figure class="guide-example">
            <div inert class="guide-example-stage p-6 rounded-control bg-surface-muted">
              <div class="p-5 rounded-panel ring-1 ring-line bg-surface shadow-raised">
                <p class="font-medium color-strong">Order summary</p>
                <div class="grid gap-2 mt-4 p-4 text-sm rounded-control bg-surface-subtle">
                  <p class="flex-split"><span class="color-muted">Items</span><span class="color-strong">3</span></p>
                  <p class="flex-split">
                    <span class="color-muted">Total</span><span class="color-strong">RM 240</span>
                  </p>
                </div>
              </div>
            </div>
            <?php component('components/design/guide-caption', [
              'type' => 'do',
              'text' => 'one shadow on the card. Group the details inside with fill.',
            ]); ?>
          </figure>
          <figure class="guide-example">
            <div inert class="guide-example-stage p-6 rounded-control bg-surface-muted">
              <div class="p-5 rounded-panel ring-1 ring-line bg-surface shadow-raised">
                <p class="font-medium color-strong">Order summary</p>
                <div class="grid gap-2 mt-4 p-4 text-sm rounded-control ring-1 ring-line bg-surface shadow-overlay">
                  <p class="flex-split"><span class="color-muted">Items</span><span class="color-strong">3</span></p>
                  <p class="flex-split">
                    <span class="color-muted">Total</span><span class="color-strong">RM 240</span>
                  </p>
                </div>
              </div>
            </div>
            <?php component('components/design/guide-caption', [
              'type' => 'dont',
              'text' => 'a shadow inside a shadowed card. The details look like a menu that opened.',
            ]); ?>
          </figure>
        </div>

        <div class="guide-pair grid gap-4 sm:grid-cols-2">
          <figure class="guide-example">
            <div inert class="guide-example-stage flex-center p-6 rounded-control bg-surface-inverse">
              <span class="flex items-center gap-2 px-4 py-2 text-sm rounded-full ring-1 ring-white/10
                bg-surface-inverse-strong color-invert-strong shadow-floating">
                <?php svg('more-2-fill', 'size-4'); ?>
                Preview
              </span>
            </div>
            <?php component('components/design/guide-caption', [
              'type' => 'do',
              'text' => 'ring-1 ring-white/10 on a dark element over a dark page, with the same token.',
            ]); ?>
          </figure>
          <figure class="guide-example">
            <div inert class="guide-example-stage flex-center p-6 rounded-control bg-surface-inverse">
              <span class="flex items-center gap-2 px-4 py-2 text-sm rounded-full
                bg-surface-inverse-strong color-invert-strong shadow-floating shadow-tone-950/80">
                <?php svg('more-2-fill', 'size-4'); ?>
                Preview
              </span>
            </div>
            <?php component('components/design/guide-caption', [
              'type' => 'dont',
              'text' => 'a darker shadow color to fix it. A dark shadow does not show on a dark page.',
            ]); ?>
          </figure>
        </div>
      </div>
      <?php component('components/design/guide-rules', $design_shadow_rules); ?>
    </div>
  </div>
</section>
