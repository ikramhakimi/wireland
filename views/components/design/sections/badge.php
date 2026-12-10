<?php

// Badge, Description List, Timeline, Alert, Progress and Empty State demos. Examples mix contexts (website,
// patient, doctor, operations, admin) because these components are shared across all of them.
$design_badge_examples = [
  [
    'title' => 'Outline Tones',
    'note'  => 'Neutral for drafts, waiting or inactive. Info for in progress. Attention when someone needs to act. '
      . 'Positive for done, approved or active. Negative for failed, expired or cancelled.',
    'items' => [
      ['label' => 'Draft', 'tone' => 'neutral'],
      ['label' => 'In progress', 'tone' => 'info'],
      ['label' => 'Due soon', 'tone' => 'attention'],
      ['label' => 'Approved', 'tone' => 'positive'],
      ['label' => 'Cancelled', 'tone' => 'negative'],
    ],
  ],
  [
    'title' => 'Solid Tones',
    'note'  => 'Use solid badges sparingly, for counts and labels that must stand out in dense lists and tables.',
    'items' => [
      ['label' => 'New', 'tone' => 'neutral', 'variant' => 'solid'],
      ['label' => 'Live', 'tone' => 'info', 'variant' => 'solid'],
      ['label' => '3 overdue', 'tone' => 'attention', 'variant' => 'solid'],
      ['label' => 'Paid', 'tone' => 'positive', 'variant' => 'solid'],
      ['label' => 'Failed', 'tone' => 'negative', 'variant' => 'solid'],
    ],
  ],
  [
    'title' => 'Status With Icon',
    'note'  => 'The same tone means the same thing on every screen: review queue, dispatch, stock and patient account.',
    'items' => [
      ['label' => 'Awaiting review', 'tone' => 'neutral', 'icon' => 'time-line'],
      ['label' => 'Packing', 'tone' => 'info', 'icon' => 'box-3-line'],
      ['label' => 'Low stock', 'tone' => 'attention', 'icon' => 'error-warning-line'],
      ['label' => 'Prescription sent', 'tone' => 'positive', 'icon' => 'checkbox-circle-line'],
      ['label' => 'Expired', 'tone' => 'negative', 'icon' => 'close-line'],
    ],
  ],
  [
    'title' => 'Sizes',
    'note'  => 'Small (text-xs) is the default for tables, lists and cards. Medium (text-sm) sits beside '
      . 'text-sm headings, page headers and summary rows. Large (text-base) is for filter rows and other '
      . 'badges that sit in text-base content. Match the size of the text around the badge.',
    'items' => [
      ['label' => 'Approved', 'tone' => 'positive'],
      ['label' => 'Approved', 'tone' => 'positive', 'size' => 'md'],
      ['label' => 'Packing', 'tone' => 'info', 'icon' => 'box-3-line'],
      ['label' => 'Packing', 'tone' => 'info', 'icon' => 'box-3-line', 'size' => 'md'],
      ['label' => '3 overdue', 'tone' => 'attention', 'variant' => 'solid'],
      ['label' => '3 overdue', 'tone' => 'attention', 'variant' => 'solid', 'size' => 'md'],
      ['label' => 'Approved', 'tone' => 'positive', 'size' => 'lg'],
      ['label' => 'Packing', 'tone' => 'info', 'icon' => 'box-3-line', 'size' => 'lg'],
      ['label' => '3 overdue', 'tone' => 'attention', 'variant' => 'solid', 'size' => 'lg'],
    ],
  ],
  [
    'title' => 'Radius',
    'note'  => 'Full (pill) is the default for status. Use md for categories, tags and attributes, so they '
      . 'read differently from status when both appear on one row. Keep one radius per role on a screen.',
    'items' => [
      ['label' => 'Awaiting review', 'tone' => 'neutral', 'icon' => 'time-line'],
      ['label' => 'Skin care', 'radius' => 'md'],
      ['label' => 'Subscription', 'tone' => 'info', 'radius' => 'md'],
      ['label' => 'Bestseller', 'tone' => 'attention', 'radius' => 'md', 'icon' => 'star-s-fill'],
      ['label' => 'In stock', 'tone' => 'positive', 'radius' => 'md', 'size' => 'md'],
      ['label' => 'New', 'tone' => 'info', 'variant' => 'solid', 'radius' => 'md'],
    ],
  ],
  [
    'title' => 'With Count',
    'note'  => 'A count after the label shows how many items the label covers, such as a filter option. '
      . 'Wrap the badge in a link or button when it filters; the badge itself stays a label.',
    'items' => [
      ['label' => 'All Assessments', 'count' => 24],
      ['label' => 'Pending Review', 'count' => 6],
      ['label' => 'Reviewed', 'count' => 15],
      ['label' => 'Due Today', 'count' => 3, 'size' => 'md'],
    ],
  ],
  [
    'title' => 'Icon Position',
    'note'  => 'Leading icons support the status. Trailing icons hint at direction or what comes next, '
      . 'such as an external link or a next step. A badge is not a button: keep actions on buttons and links.',
    'items' => [
      ['label' => 'Prescription sent', 'tone' => 'positive', 'icon' => 'checkbox-circle-line'],
      ['label' => 'Shipped', 'tone' => 'info', 'icon' => 'arrow-right-up-line', 'icon_position' => 'trailing'],
      ['label' => 'Next refill', 'icon' => 'arrow-right-line', 'icon_position' => 'trailing', 'radius' => 'md'],
      [
        'label'         => 'Ready to ship',
        'tone'          => 'positive',
        'icon'          => 'arrow-right-line',
        'icon_position' => 'trailing',
        'size'          => 'md',
      ],
    ],
  ],
  [
    'title' => 'Icon Only',
    'note'  => 'Use only in tight columns where a header or legend already explains the icon. The label '
      . 'stays as screen reader text. When space allows, show the label instead.',
    'items' => [
      ['label' => 'Awaiting review', 'tone' => 'neutral', 'icon' => 'time-line', 'icon_only' => true],
      ['label' => 'Packing', 'tone' => 'info', 'icon' => 'box-3-line', 'icon_only' => true],
      ['label' => 'Low stock', 'tone' => 'attention', 'icon' => 'error-warning-line', 'icon_only' => true],
      ['label' => 'Approved', 'tone' => 'positive', 'icon' => 'check-line', 'icon_only' => true],
      ['label' => 'Expired', 'tone' => 'negative', 'icon' => 'close-line', 'icon_only' => true, 'radius' => 'md'],
      [
        'label'     => 'Approved',
        'tone'      => 'positive',
        'variant'   => 'solid',
        'icon'      => 'check-line',
        'icon_only' => true,
        'size'      => 'md',
      ],
    ],
  ],
];

?>
<section id="design-badges" aria-labelledby="design-badges-title" class="section border-t border-tone-200">
  <?php component('components/design/section-header', [
    'id'          => 'design-badges',
    'title'       => 'Badges',
    'description' => 'Use badges for short category or status labels. Keep the wording brief and make the '
                   . 'meaning clear without relying on color: the label always names the status, and an icon '
                   . 'can support it. Outline is the default; Solid is for counts and labels that must stand '
                   . 'out. Small and full radius are the defaults; Medium, md radius, trailing icons and '
                   . 'icon-only badges are opt-in.',
    'sources'     => ['views/components/badge.php'],
  ]); ?>
  <div class="section-content grid gap-10 mt-6 text-sm leading-relaxed">
    <?php foreach ($design_badge_examples as $design_example): ?>
      <div class="section-demo p-10 text-base rounded-md border border-tone-200 bg-white">
        <h3 class="section-demo-title -ml-5 -mt-5 mb-10 text-title-sm font-semibold color-strong">
          <?= e($design_example['title']); ?>
        </h3>
        <div class="section-demo-row flex flex-wrap items-center gap-3">
          <?php foreach ($design_example['items'] as $design_badge): ?>
            <?php component('badge', $design_badge); ?>
          <?php endforeach; ?>
        </div>
        <p class="section-demo-note mt-6 text-sm color-default"><?= e($design_example['note']); ?></p>
      </div>
    <?php endforeach; ?>
  </div>
</section>
