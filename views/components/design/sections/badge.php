<?php

// Badge, Description List, Timeline, Alert, Progress and Empty State demos. Examples mix contexts (website,
// client, doctor, operations, admin) because these components are shared across all of them.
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
    'note'  => 'The same tone means the same thing on every screen: review queue, dispatch, stock and client account.',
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
    'note'  => 'Match the badge height to the line height of the text beside it. Small (20px) is the default '
      . 'and sits on a text-base line in tables, lists and cards. Medium (24px) sits beside text-lg labels, '
      . 'page headers and summary rows. Large (28px) sits beside text-xl headings and in filter rows.',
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
      ['label' => 'Next refill', 'icon' => 'arrow-right-line', 'icon_position' => 'trailing'],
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
      ['label' => 'Expired', 'tone' => 'negative', 'icon' => 'close-line', 'icon_only' => true],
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


$design_badge_rules = [
  'do'   => [
    'Use a badge for a read-only status or category.',
    'Start with neutral outline; add a tone only when the status carries meaning.',
    'Use solid for counts.',
    'Keep the label to one or two words that name the status.',
  ],
  'dont' => [
    'Make a badge clickable; use a button or link.',
    'Use a badge for a selection or applied filter; use a chip.',
    'Rely on the tone alone to say what the status is.',
  ],
];
?>
<section id="design-badges" aria-labelledby="design-badges-title"
  class="design-section py-10 border-t border-line scroll-mt-6 js-component-design-section">
  <?php component('components/design/section-header', [
    'id'          => 'design-badges',
    'title'       => 'Badges',
    'description' => 'Use badges for short category or status labels. Keep the wording brief and make the meaning '
                   . 'clear without relying on color: the label always names the status, and an icon can support '
                   . 'it. Outline is the default; Solid is for counts and labels that must stand out. Every badge '
                   . 'uses rounded-control corners. Small is the default; Medium, Large, trailing icons and '
                   . 'icon-only badges are opt-in.',
    'sources'     => ['views/components/badge.php'],
  ]); ?>
  <div class="section-content grid gap-8 mt-8">
    <?php foreach ($design_badge_examples as $design_example): ?>
      <div class="section-demo grid gap-6 p-8 rounded-control border border-line bg-surface js-component-design-demo">
        <h3 class="section-demo-title text-xl font-semibold color-strong">
          <?= e($design_example['title']); ?>
        </h3>
        <div class="section-demo-row flex flex-wrap items-center gap-3">
          <?php foreach ($design_example['items'] as $design_badge): ?>
            <?php component('badge', $design_badge); ?>
          <?php endforeach; ?>
        </div>
        <p class="section-demo-note max-w-3xl leading-relaxed color-default"><?= e($design_example['note']); ?></p>
      </div>
    <?php endforeach; ?>
    <div class="section-demo grid gap-6 p-8 rounded-control border border-line bg-surface js-component-design-demo">
      <h3 class="section-demo-title text-xl font-semibold color-strong">Do &amp; Don&rsquo;t</h3>
      <?php component('components/design/guide-rules', $design_badge_rules); ?>
    </div>
  </div>
</section>
