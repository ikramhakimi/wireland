<?php

// Link demos: variants (how the underline shows), semantic colors, combinations, then usage patterns.
$design_link_variants = [
  [
    'label' => 'Browse All Products',
    'class' => 'link',
    'note'  => 'Default. Underline on hover.',
  ],
  [
    'label' => 'Read the Delivery Policy',
    'class' => 'link link-underline',
    'note'  => 'Underline at rest, for links in running text.',
  ],
  [
    'label' => 'Meet Our Doctors',
    'class' => 'link link-animated',
    'note'  => 'Underline draws in on hover, for marketing pages.',
  ],
];

$design_link_tones = [
  [
    'label' => 'View Order Details',
    'class' => 'link',
    'note'  => 'Primary (default). Most links.',
  ],
  [
    'label' => 'Privacy Policy',
    'class' => 'link link-neutral',
    'note'  => 'Neutral. Footer, legal and secondary links.',
  ],
  [
    'label' => 'Download Receipt',
    'class' => 'link link-positive',
    'note'  => 'Positive. Next step after a success.',
  ],
  [
    'label' => 'Update Your Address',
    'class' => 'link link-warning',
    'note'  => 'Warning. Fix something before it blocks.',
  ],
  [
    'label' => 'Cancel Order',
    'class' => 'link link-negative',
    'note'  => 'Negative. Leads to a destructive action.',
  ],
];

$design_link_status_boxes = [
  [
    'box'    => 'border-positive-line-subtle bg-positive-surface',
    'before' => 'Payment received.',
    'label'  => 'Download receipt',
    'class'  => 'link link-positive link-underline font-medium',
  ],
  [
    'box'    => 'border-warning-line-subtle bg-warning-surface',
    'before' => 'Your address is missing a postcode.',
    'label'  => 'Update address',
    'class'  => 'link link-warning link-underline font-medium',
  ],
  [
    'box'    => 'border-negative-line-subtle bg-negative-surface',
    'before' => 'Your card was declined.',
    'label'  => 'Try another card',
    'class'  => 'link link-negative link-underline font-medium',
  ],
];
?>
<section id="design-links" aria-labelledby="design-links-title" class="section border-t border-line">
  <?php component('components/design/section-header', [
    'id'          => 'design-links',
    'title'       => 'Links',
    'description' => 'Use links to navigate to another page or section. Name the destination clearly. A link '
                   . 'is one class plus up to two modifiers: a variant for how the underline shows, and a '
                   . 'semantic color for what the link means. Primary with an underline on hover is the default.',
    'sources'     => ['assets/css/components/link.css'],
  ]); ?>
  <div class="section-content grid gap-10 mt-6 leading-relaxed">
    <div class="section-demo p-10 text-base rounded-control border border-line bg-surface">
      <h3 class="section-demo-title -ml-5 -mt-5 mb-10 text-xl font-semibold color-strong">Variants</h3>
      <p class="foundation-description">
        Pick how the underline shows. Variants work with every semantic color.
      </p>
      <ul class="link-demo-list grid gap-6 mt-5 sm:grid-cols-3">
        <?php foreach ($design_link_variants as $item): ?>
          <li class="link-demo-item">
            <a href="#design-links" class="<?= e($item['class']); ?>"><?= e($item['label']); ?></a>
            <code class="color-code block mt-1 text-xs color-muted"><?= e($item['class']); ?></code>
            <p class="mt-1 text-sm color-muted"><?= e($item['note']); ?></p>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
    <div class="section-demo p-10 text-base rounded-control border border-line bg-surface">
      <h3 class="section-demo-title -ml-5 -mt-5 mb-10 text-xl font-semibold color-strong">Semantic Colors</h3>
      <p class="foundation-description">
        Color says what the link leads to. Use a status color only when the link belongs to a message in that
        tone, such as a warning or an error. Never use color alone to mark a link inside text.
      </p>
      <ul class="link-demo-list grid gap-6 mt-5 sm:grid-cols-3">
        <?php foreach ($design_link_tones as $item): ?>
          <li class="link-demo-item">
            <a href="#design-links" class="<?= e($item['class']); ?>"><?= e($item['label']); ?></a>
            <code class="color-code block mt-1 text-xs color-muted"><?= e($item['class']); ?></code>
            <p class="mt-1 text-sm color-muted"><?= e($item['note']); ?></p>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
    <div class="section-demo p-10 text-base rounded-control border border-line bg-surface">
      <h3 class="section-demo-title -ml-5 -mt-5 mb-10 text-xl font-semibold color-strong">Color With Variant</h3>
      <p class="foundation-description">
        Inside a status message, match the link color to the message and keep it underlined so it reads as a
        link on the tinted surface.
      </p>
      <div class="link-demo-stack grid gap-3 mt-5">
        <?php foreach ($design_link_status_boxes as $item): ?>
          <div>
            <p class="px-5 py-4 text-sm rounded-control border color-default <?= e($item['box']); ?>">
              <?= e($item['before']); ?>
              <a href="#design-links" class="<?= e($item['class']); ?>"><?= e($item['label']); ?></a>
            </p>
            <code class="color-code block mt-1 text-xs color-muted"><?= e($item['class']); ?></code>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
    <div class="section-demo p-10 text-base rounded-control border border-line bg-surface">
      <h3 class="section-demo-title -ml-5 -mt-5 mb-10 text-xl font-semibold color-strong">Standalone Link</h3>
      <p class="foundation-description">
        A link on its own, such as Browse All or View All. Underline appears on hover only.
      </p>
      <a href="#design-buttons" class="link inline-block mt-5">
        Explore Buttons
      </a>
      <code class="color-code block mt-1 text-xs color-muted">link</code>
    </div>
    <div class="section-demo p-10 text-base rounded-control border border-line bg-surface">
      <h3 class="section-demo-title -ml-5 -mt-5 mb-10 text-xl font-semibold color-strong">Link in a Sentence</h3>
      <p class="foundation-description">
        Same style inside text. Add font-medium so the link stands apart from the sentence around it.
      </p>
      <p class="link-sample mt-5 color-muted">
        Still have a question?
        <a href="#design-buttons" class="link font-medium">Ask on WhatsApp</a>
      </p>
      <code class="color-code block mt-1 text-xs color-muted">link font-medium</code>
    </div>
    <div class="section-demo p-10 text-base rounded-control border border-line bg-surface">
      <h3 class="section-demo-title -ml-5 -mt-5 mb-10 text-xl font-semibold color-strong">Subtle Link</h3>
      <p class="foundation-description">
        For a link repeated on every row of a list, such as Review in a queue. Dark text at rest, blue with an
        underline on hover. Touch screens have no hover, so it stays blue there.
      </p>
      <a href="#design-buttons" class="link link-subtle inline-flex items-center gap-0.5 mt-5 font-medium">
        Review
        <?php svg('arrow-right-s-line', 'size-4'); ?>
      </a>
      <code class="color-code block mt-1 text-xs color-muted">link link-subtle</code>
    </div>
  </div>
</section>
