<?php

$design_facts_examples = [
  [
    'title' => 'Inline',
    'note'  => 'Compact row under a heading or status block, such as a client summary in the review queue.',
    'data'  => [
      'layout' => 'inline',
      'items'  => [
        ['label' => 'Client ID', 'value' => 'P-20431'],
        ['label' => 'Age', 'value' => '32'],
        ['label' => 'Last review', 'value' => '20 Nov 2026'],
      ],
    ],
  ],
  [
    'title' => 'Inline (Small Text)',
    'note'  => 'Every layout inherits the parent text size. Set text_size to small for  or xs for text-xs.',
    'data'  => [
      'layout'    => 'inline',
      'text_size' => 'small',
      'items'     => [
        ['label' => 'Quantity', 'value' => '2'],
        ['label' => 'Unit Price', 'value' => 'RM 68.00'],
      ],
    ],
  ],
  [
    'title' => 'Grid (Contact Links)',
    'note'  => 'Pass href to make a value a link, such as mailto: and tel: on a client record.',
    'data'  => [
      'layout' => 'grid',
      'items'  => [
        ['label' => 'Phone', 'value' => '+60 12-345 6789', 'href' => 'tel:+60123456789'],
        ['label' => 'Email', 'value' => 'aina.rahman@example.com', 'href' => 'mailto:aina.rahman@example.com'],
      ],
    ],
  ],
  [
    'title' => 'Grid (3 Columns)',
    'note'  => 'Card metadata, such as an order. One column on mobile, 2 or 3 columns from sm.',
    'data'  => [
      'layout'  => 'grid',
      'columns' => 3,
      'items'   => [
        ['label' => 'Order', 'value' => 'OD-10531'],
        ['label' => 'Courier', 'value' => 'J&T Express'],
        ['label' => 'Tracking', 'value' => 'JT6012349876'],
      ],
    ],
  ],
  [
    'title' => 'Rows',
    'note'  => 'Asides and summaries, such as a product record. Label and value side by side.',
    'data'  => [
      'layout' => 'rows',
      'class'  => 'max-w-sm',
      'items'  => [
        ['label' => 'SKU', 'value' => 'HC-TON-100'],
        ['label' => 'Stock', 'value' => '42 units'],
        ['label' => 'Category', 'value' => 'Scalp Care'],
      ],
    ],
  ],
  [
    'title' => 'Rows (Comfortable, Values Right)',
    'note'  => 'Summary sidebars, such as treatment key facts. More row padding and right-aligned values.',
    'data'  => [
      'layout'      => 'rows',
      'size'        => 'comfortable',
      'value_align' => 'right',
      'class'       => 'max-w-sm',
      'items'       => [
        ['label' => 'Procedure', 'value' => '6–8 hours'],
        ['label' => 'Anaesthesia', 'value' => 'Local'],
        ['label' => 'Back to Desk Work', 'value' => '3–5 days'],
      ],
    ],
  ],
  [
    'title' => 'Rows (Compact, No Dividers)',
    'note'  => 'Use compact rows and set dividers to false for grouped facts such as the client record sidebar. '
             . 'Rows inherit the parent text size; set text_size to small for .',
    'data'  => [
      'layout'    => 'rows',
      'size'      => 'compact',
      'dividers'  => false,
      'class'     => 'max-w-sm',
      'items'     => [
        ['label' => 'Phone', 'value' => '+60 12-345 6789', 'href' => 'tel:+60123456789'],
        ['label' => 'Email', 'value' => 'aina.rahman@example.com', 'href' => 'mailto:aina.rahman@example.com'],
        ['label' => 'Last visit', 'value' => '20 Nov 2026'],
      ],
    ],
  ],
  [
    'title' => 'Rows (Default Value Tone)',
    'note'  => 'Values use color-strong by default. Set value_tone to default for quieter values in dense records, '
             . 'such as the client record.',
    'data'  => [
      'layout'     => 'rows',
      'value_tone' => 'default',
      'class'      => 'max-w-sm',
      'items'      => [
        ['label' => 'Plan', 'value' => 'v2'],
        ['label' => 'Issued', 'value' => '20 Nov 2026'],
        ['label' => 'Doctor', 'value' => 'Dr. Rujhan'],
      ],
    ],
  ],
  [
    'title' => 'Rows (Label Third)',
    'note'  => 'Set label_width to third when values run longer than labels, such as emails and addresses. '
             . 'The value takes two of three columns.',
    'data'  => [
      'layout'      => 'rows',
      'label_width' => 'third',
      'class'       => 'max-w-sm',
      'items'       => [
        ['label' => 'Email', 'value' => 'aina.rahman@example.com', 'href' => 'mailto:aina.rahman@example.com'],
        ['label' => 'Address', 'value' => '12, Jalan Setia Prima U13/S, Setia Alam'],
        ['label' => 'State', 'value' => 'Selangor'],
      ],
    ],
  ],
];

?>
<section id="design-facts" aria-labelledby="design-facts-title"
  class="design-section py-10 border-t border-line scroll-mt-6 js-component-design-section">
  <?php component('components/design/section-header', [
    'id'          => 'design-facts',
    'title'       => 'Description List',
    'description' => 'Use a description list for label–value pairs such as order numbers, dates and names. Pick '
                   . 'one layout per context and keep labels short. Empty values are skipped.',
    'sources'     => ['views/components/facts.php'],
  ]); ?>
  <div class="section-content grid gap-8 mt-8">
    <?php foreach ($design_facts_examples as $design_example): ?>
      <div class="section-demo grid gap-6 p-8 rounded-control border border-line bg-surface js-component-design-demo">
        <h3 class="section-demo-title text-xl font-semibold color-strong">
          <?= e($design_example['title']); ?>
        </h3>
        <?php component('facts', $design_example['data']); ?>
        <p class="section-demo-note max-w-3xl leading-relaxed color-default"><?= e($design_example['note']); ?></p>
      </div>
    <?php endforeach; ?>
  </div>
</section>
