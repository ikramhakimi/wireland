<?php

$design_card = [
  'title'       => 'Related Information',
  'description' => 'A shared card with a header, content, and an action.',
  'content'     => static function () {
    echo '<p class="card-text leading-relaxed color-default">'
      . 'Keep supporting details together in the card content area.'
      . '</p>';
  },
  'actions'     => static function () {
    component('button', [
      'label'   => 'Explore Buttons',
      'href'    => '#design-buttons',
    ]);
  },
];


$design_card_rules = [
  'do'   => [
    'Use a card for a unit with its own name or action, or one repeated in a list.',
    'Use compact in dense dashboard columns and medium in form sections.',
    'Keep cards flat; add shadow-raised only for lifted tiles such as summary cards.',
  ],
  'dont' => [
    'Box a single item that has no action of its own.',
    'Mix boxed and unboxed items in one repeated list.',
    'Nest a card inside another card, or raise a card inside a shadowed layer.',
  ],
];
?>
<section id="design-cards" aria-labelledby="design-cards-title"
  class="design-section py-10 border-t border-line scroll-mt-6 js-component-design-section">
  <?php component('components/design/section-header', [
    'id'          => 'design-cards',
    'title'       => 'Cards',
    'description' => 'Use cards to group related information. Give each card a clear heading and keep its '
                   . 'supporting content together. The shared component supports a header, content, and optional '
                   . 'actions.',
    'sources'     => ['views/components/card.php'],
  ]); ?>
  <div class="section-content grid gap-8 mt-8">
    <div class="section-demo grid gap-6 p-8 rounded-control border border-line bg-surface js-component-design-demo">
      <h3 class="section-demo-title text-xl font-semibold color-strong">Content Card</h3>
      <?php component('card', $design_card); ?>
    </div>
    <div class="section-demo grid gap-6 p-8 rounded-control border border-line bg-surface js-component-design-demo">
      <header class="section-demo-header">
        <h3 class="section-demo-title text-xl font-semibold color-strong">Compact Card</h3>
        <p class="section-demo-description max-w-3xl mt-2 leading-relaxed color-default">
          Set <code>size: 'compact'</code> for 16px padding in dense dashboard columns, such as the client record.
        </p>
      </header>
      <?php component('card', ['size' => 'compact'] + $design_card); ?>
    </div>
    <div class="section-demo grid gap-6 p-8 rounded-control border border-line bg-surface js-component-design-demo">
      <header class="section-demo-header">
        <h3 class="section-demo-title text-xl font-semibold color-strong">Medium Card</h3>
        <p class="section-demo-description max-w-3xl mt-2 leading-relaxed color-default">
          Set <code>size: 'medium'</code> for 20px padding in form sections, such as the dashboard edit pages.
        </p>
      </header>
      <?php component('card', ['size' => 'medium'] + $design_card); ?>
    </div>
    <div class="section-demo grid gap-6 p-8 rounded-control border border-line bg-surface js-component-design-demo">
      <header class="section-demo-header">
        <h3 class="section-demo-title text-xl font-semibold color-strong">Small Radius Card</h3>
        <p class="section-demo-description max-w-3xl mt-2 leading-relaxed color-default">
          Set <code>radius: 'small'</code> for rounded-control, such as the compact cards in the staff record.
        </p>
      </header>
      <?php component('card', ['size' => 'compact', 'radius' => 'small'] + $design_card); ?>
    </div>
    <div class="section-demo grid gap-6 p-8 rounded-control border border-line bg-surface js-component-design-demo">
      <header class="section-demo-header">
        <h3 class="section-demo-title text-xl font-semibold color-strong">Raised Card</h3>
        <p class="section-demo-description max-w-3xl mt-2 leading-relaxed color-default">
          Cards are flat by default. Pass <code>class: 'shadow-raised'</code> to lift a card off the page, such as
          dashboard summary tiles. Do not raise a card inside another shadowed layer.
        </p>
      </header>
      <?php component('card', ['class' => 'shadow-raised'] + $design_card); ?>
    </div>
    <div class="section-demo grid gap-6 p-8 rounded-control border border-line bg-surface js-component-design-demo">
      <h3 class="section-demo-title text-xl font-semibold color-strong">Do &amp; Don&rsquo;t</h3>
      <?php component('components/design/guide-rules', $design_card_rules); ?>
    </div>
  </div>
</section>
