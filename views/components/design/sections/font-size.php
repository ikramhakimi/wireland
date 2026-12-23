<?php

$design_font_size_steps = [
  [
    'title' => 'Start from the role',
    'text'  => 'Page and section headings use a title token. Headings inside a card, modal or drawer use text-xl '
             . 'or text-lg. Reading text inherits text-base, supporting text uses text-sm, metadata text-xs.',
  ],
  [
    'title' => 'Let the size set the line height',
    'text'  => 'Every size utility brings a line height on the 4px grid. Add leading-normal or leading-relaxed '
             . 'only for reading text that wraps. See Line Height.',
  ],
  [
    'title' => 'Build hierarchy with size, weight and color',
    'text'  => 'Pair the size with an explicit weight and a text color: a heading is strong and medium or '
             . 'semibold, body is default, metadata is muted. Size alone is a weak signal.',
  ],
  [
    'title' => 'Stay on the scale',
    'text'  => 'The site and the app use the dense scale (base 14px). Pick the nearest token instead of an '
             . 'arbitrary size; text-xs already is 10px.',
  ],
];

$design_font_size_rules = [
  'do'   => [
    'Use text-title-lg, -md or -sm for page and section headings.',
    'Use text-xl or text-lg for headings inside cards, modals and drawers.',
    'Let body text inherit text-base; add the class only when the parent sets another size.',
    'Use text-2xl to text-4xl only for stat values, with leading-tight and tabular-nums.',
  ],
  'dont' => [
    'Use arbitrary sizes such as text-[10px] or text-[40px]. Use the nearest token.',
    'Put a title token inside a card, modal or drawer.',
    'Mix more than three sizes in one component.',
    'Use text-xs for sentences people must read. Keep it for metadata, badges and helper text.',
  ],
];

?>
<section id="design-font-size" aria-labelledby="design-font-size-title"
  class="design-section py-10 border-t border-line scroll-mt-6 js-component-design-section">
  <?php component('components/design/section-header', [
    'id'          => 'design-font-size',
    'title'       => 'Font Size',
    'description' => 'Choose a size that matches the role of the text. Use a responsive title when a heading '
                   . 'should grow on desktop; use a fixed size when the text sits inside a component with a fixed '
                   . 'layout.',
    'sources'     => ['assets/css/foundations.css'],
  ]); ?>
  <div class="section-content grid gap-8 mt-8">
    <div class="section-demo grid gap-6 p-8 rounded-control border border-line bg-surface js-component-design-demo">
      <header class="section-demo-header">
        <h3 class="section-demo-title text-xl font-semibold color-strong">Responsive Titles</h3>
        <p class="section-demo-description max-w-3xl mt-2 leading-relaxed color-default">
          Title tokens switch size at md, so one class covers mobile and desktop. Use them for page, section, and
          content headings. Each size utility includes its line-height; keep font weight separate.
        </p>
      </header>
      <div class="type-specimens divide-y divide-line">
        <div class="type-specimen grid gap-4 py-6
          md:grid-cols-3">
          <div class="type-details min-w-0">
            <p class="type-label font-medium color-strong">Title / Large</p>
            <p class="type-metrics mt-2 text-xs color-muted">36px / 44px · Line height 44px / 52px</p>
            <p class="type-usage mt-2">
              Hero and single-page titles.
            </p>
            <code class="type-code block mt-3 text-xs color-default break-words">text-title-lg font-medium</code>
          </div>
          <p class="type-sample text-title-lg font-medium color-strong
            md:col-span-2">Care starts here.</p>
        </div>
        <div class="type-specimen grid gap-4 py-6
          md:grid-cols-3">
          <div class="type-details min-w-0">
            <p class="type-label font-medium color-strong">Title / Medium</p>
            <p class="type-metrics mt-2 text-xs color-muted">28px / 36px · Line height 36px / 44px</p>
            <p class="type-usage mt-2">
              Section headings and consultation banners. The default headline variant uses this token.
            </p>
            <code class="type-code block mt-3 text-xs color-default break-words">text-title-md font-medium</code>
          </div>
          <p class="type-sample text-title-md font-medium color-strong
            md:col-span-2">Care that fits your life.</p>
        </div>
        <div class="type-specimen grid gap-4 py-6
          md:grid-cols-3">
          <div class="type-details min-w-0">
            <p class="type-label font-medium color-strong">Title / Small</p>
            <p class="type-metrics mt-2 text-xs color-muted">20px / 24px · Line height 28px / 32px</p>
            <p class="type-usage mt-2">
              Subheadings, testimonial quotes, and assessment titles. For headings inside fixed-size
              components, use text-xl.
            </p>
            <code class="type-code block mt-3 text-xs color-default break-words">text-title-sm font-medium</code>
          </div>
          <p class="type-sample text-title-sm font-medium color-strong
            md:col-span-2">Your next chapter starts here.</p>
        </div>
      </div>
    </div>

    <div class="section-demo grid gap-6 p-8 rounded-control border border-line bg-surface js-component-design-demo">
      <header class="section-demo-header">
        <h3 class="section-demo-title text-xl font-semibold color-strong">Fixed Sizes</h3>
        <p class="section-demo-description max-w-3xl mt-2 leading-relaxed color-default">
          Fixed sizes stay the same at every breakpoint. The site and the app use a denser scale than Tailwind's
          default: base is 14px, sm 12px, xs 10px and lg 16px. Use text-xl and text-lg for component headings and
          emphasised labels. Body text inherits text-base; there is no text-body token. Line heights sit on the 4px
          grid; see Line Height for reading text.
        </p>
      </header>
      <div class="type-specimens divide-y divide-line">
        <div class="type-specimen grid gap-4 py-6
          md:grid-cols-3">
          <div class="type-details min-w-0">
            <p class="type-label font-medium color-strong">X-Large</p>
            <p class="type-metrics mt-2 text-xs color-muted">20px · Line height 28px</p>
            <p class="type-usage mt-2">
              Headings inside fixed-size components: timeline steps, drawers, modals, and report cards.
            </p>
            <code class="type-code block mt-3 text-xs color-default break-words">text-xl font-semibold</code>
          </div>
          <p class="type-sample text-xl font-semibold color-strong
            md:col-span-2">Book your consultation.</p>
        </div>
        <div class="type-specimen grid gap-4 py-6
          md:grid-cols-3">
          <div class="type-details min-w-0">
            <p class="type-label font-medium color-strong">Large</p>
            <p class="type-metrics mt-2 text-xs color-muted">16px · Line height 24px</p>
            <p class="type-usage mt-2">
              Emphasised labels, step numbers, brand marks, and lead text in fixed containers.
            </p>
            <code class="type-code block mt-3 text-xs color-default break-words">text-lg font-medium</code>
          </div>
          <p class="type-sample text-lg font-medium color-strong
            md:col-span-2">Step 1</p>
        </div>
        <div class="type-specimen grid gap-4 py-6
          md:grid-cols-3">
          <div class="type-details min-w-0">
            <p class="type-label font-medium color-strong">Body / Default</p>
            <p class="type-metrics mt-2 text-xs color-muted">14px · Line height 20px</p>
            <p class="type-usage mt-2">
              Reading content and compact titles. Inherit 14px where the parent already provides it;
              use text-base when an explicit size is needed.
            </p>
            <code class="type-code block mt-3 text-xs color-default break-words">text-base font-normal</code>
          </div>
          <p class="type-sample text-base font-normal color-strong
            md:col-span-2">Find the information you need in one place.</p>
        </div>
        <div class="type-specimen grid gap-4 py-6
          md:grid-cols-3">
          <div class="type-details min-w-0">
            <p class="type-label font-medium color-strong">Small</p>
            <p class="type-metrics mt-2 text-xs color-muted">12px · Line height 16px</p>
            <p class="type-usage mt-2">
              Supporting descriptions, navigation, field labels, and compact interface text.
            </p>
            <code class="type-code block mt-3 text-xs color-default break-words">text-sm font-normal</code>
          </div>
          <p class="type-sample text-sm font-normal color-strong
            md:col-span-2">Additional information about your account.</p>
        </div>
        <div class="type-specimen grid gap-4 py-6
          md:grid-cols-3">
          <div class="type-details min-w-0">
            <p class="type-label font-medium color-strong">X-Small</p>
            <p class="type-metrics mt-2 text-xs color-muted">10px · Line height 16px</p>
            <p class="type-usage mt-2">
              Metadata, badges, helper text, and short supporting notes.
            </p>
            <code class="type-code block mt-3 text-xs color-default break-words">text-xs font-normal</code>
          </div>
          <p class="type-sample text-xs font-normal color-strong
            md:col-span-2">Additional product details.</p>
        </div>
      </div>
    </div>

    <div class="section-demo grid gap-6 p-8 rounded-control border border-line bg-surface js-component-design-demo">
      <h3 class="section-demo-title text-xl font-semibold color-strong">Choosing a Size</h3>
      <?php component('components/design/guide-steps', ['steps' => $design_font_size_steps]); ?>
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
                <p class="text-xs color-muted">Plan · Updated 2 days ago</p>
                <p class="mt-1 text-xl font-semibold color-strong">Hair loss plan</p>
                <p class="mt-2 color-default">Take one tablet each morning and apply the serum at night.</p>
              </div>
            </div>
            <?php component('components/design/guide-caption', [
              'type' => 'do',
              'text' => 'text-xl heading, inherited body, text-xs metadata. Weight and color carry the rest.',
            ]); ?>
          </figure>
          <figure class="guide-example">
            <div class="guide-example-stage p-6 rounded-control bg-surface-muted">
              <div class="p-5 rounded-panel border border-line bg-surface">
                <p class="text-sm color-muted">Plan · Updated 2 days ago</p>
                <p class="mt-1 text-title-md font-semibold color-strong">Hair loss plan</p>
                <p class="mt-2 text-lg color-default">Take one tablet each morning and apply the serum at night.</p>
              </div>
            </div>
            <?php component('components/design/guide-caption', [
              'type' => 'dont',
              'text' => 'a title token and text-lg body inside a card. The card shouts and stops fitting.',
            ]); ?>
          </figure>
        </div>

        <div class="guide-pair grid gap-4 sm:grid-cols-2">
          <figure class="guide-example">
            <div class="guide-example-stage p-6 rounded-control bg-surface-muted">
              <div class="p-5 rounded-panel border border-line bg-surface">
                <p class="text-sm color-default">Orders this week</p>
                <p class="mt-1 text-3xl font-medium leading-tight tabular-nums color-strong">1,284</p>
                <p class="mt-1 text-xs color-muted">12% more than last week</p>
              </div>
            </div>
            <?php component('components/design/guide-caption', [
              'type' => 'do',
              'text' => 'a large size for one stat value, with leading-tight and tabular-nums.',
            ]); ?>
          </figure>
          <figure class="guide-example">
            <div class="guide-example-stage p-6 rounded-control bg-surface-muted">
              <div class="p-5 rounded-panel border border-line bg-surface">
                <p class="text-xs color-muted">
                  Your prescription is ready. Book a follow-up with your doctor before you finish the last
                  bottle so your treatment does not stop.
                </p>
              </div>
            </div>
            <?php component('components/design/guide-caption', [
              'type' => 'dont',
              'text' => 'text-xs for a message people must read. Use body size.',
            ]); ?>
          </figure>
        </div>
      </div>
      <?php component('components/design/guide-rules', $design_font_size_rules); ?>
    </div>
  </div>
</section>
