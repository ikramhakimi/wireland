<?php

$design_alert_examples = [
  [
    'title' => 'Single Line',
    'note'  => 'Title only. Use for short confirmations and notices that need no explanation.',
    'items' => [
      ['tone' => 'neutral', 'title' => 'No changes since the last review.'],
      ['tone' => 'info', 'title' => 'Results update every 5 minutes.'],
      ['tone' => 'attention', 'title' => '3 orders are waiting for dispatch.'],
      ['tone' => 'positive', 'title' => 'Changes saved.'],
      ['tone' => 'negative', 'title' => 'Payment failed. Ask the client to try another card.'],
    ],
  ],
  [
    'title' => 'With Description',
    'note'  => 'Add a description when the title needs a reason or a next step.',
    'items' => [
      [
        'tone'  => 'info',
        'title' => 'Scheduled maintenance tonight',
        'text'  => 'The dashboard is read-only from 11:00 pm to 12:00 am.',
      ],
      [
        'tone'  => 'negative',
        'title' => 'Changes not saved',
        'text'  => 'Check your connection and try saving again.',
      ],
    ],
  ],
  [
    'title' => 'With Action',
    'note'  => 'Add one action only when there is one clear next step.',
    'items' => [
      [
        'tone'   => 'attention',
        'title'  => '12 products are low on stock',
        'text'   => 'Restock them before they sell out.',
        'action' => ['label' => 'Review Stock', 'href' => '#design-alerts', 'size' => 'small', 'color' => 'default'],
      ],
      [
        'tone'   => 'attention',
        'title'  => 'Your supply runs out in 2 days',
        'text'   => 'Order your refill now so you don’t miss a day.',
        'action' => ['label' => 'Order Refill', 'href' => '#design-alerts', 'size' => 'small', 'color' => 'primary'],
      ],
    ],
  ],
  [
    'title' => 'With Link',
    'note'  => 'Add a link for a reference that helps but is not the main next step. The link takes the alert’s '
             . 'tone. Use a link or an action, not both.',
    'items' => [
      [
        'tone'  => 'info',
        'title' => 'Prices now include SST.',
        'link'  => ['label' => 'See what changed', 'href' => '#design-alerts'],
      ],
      [
        'tone'  => 'negative',
        'title' => 'Payment failed',
        'text'  => 'The card was declined. Ask the client to update their card.',
        'link'  => ['label' => 'View invoice', 'href' => '#design-alerts'],
      ],
    ],
  ],
  [
    'title' => 'Dismissible',
    'note'  => 'Let people close alerts that only inform. The alert comes back on the next page load. Keep errors '
             . 'and warnings on screen until they are fixed.',
    'items' => [
      [
        'tone'        => 'info',
        'title'       => 'Results update every 5 minutes.',
        'dismissible' => true,
      ],
      [
        'tone'        => 'positive',
        'title'       => 'Your clinic profile is live',
        'text'        => 'Clients can now find you in the doctor directory.',
        'dismissible' => true,
      ],
    ],
  ],
];


$design_alert_rules = [
  'do'   => [
    'Use an alert for important information, confirmations and errors.',
    'Say what happened and what to do next when something fails.',
    'Omit the text when the title says it all.',
    'Add role="status" or role="alert" only to alerts that appear after a person acts.',
    'Let people dismiss alerts that only inform.',
  ],
  'dont' => [
    'Give an alert that is on the page from load a live role.',
    'Stack several alerts in one place; combine them into one message.',
    'Use an alert for promotions or decoration.',
    'Make errors dismissible, or pair a link with an action in one alert.',
  ],
];
?>
<section id="design-alerts" aria-labelledby="design-alerts-title"
  class="design-section py-10 border-t border-line scroll-mt-6 js-component-design-section">
  <?php component('components/design/section-header', [
    'id'          => 'design-alerts',
    'title'       => 'Alerts',
    'description' => 'Use alerts for important information, confirmations, and errors. Pair a clear heading with a '
                   . 'short message and explain the next step when something fails. Use a single line when the '
                   . 'title says it all. Use role="status" or role="alert" only for alerts that appear after a '
                   . 'user action.',
    'sources'     => ['views/components/alert.php'],
  ]); ?>
  <div class="section-content grid gap-8 mt-8">
    <?php foreach ($design_alert_examples as $design_example): ?>
      <div class="section-demo grid gap-6 p-8 rounded-control border border-line bg-surface js-component-design-demo">
        <h3 class="section-demo-title text-xl font-semibold color-strong">
          <?= e($design_example['title']); ?>
        </h3>
        <div class="section-demo-stack grid gap-3">
          <?php foreach ($design_example['items'] as $design_alert): ?>
            <?php component('alert', $design_alert); ?>
          <?php endforeach; ?>
        </div>
        <p class="section-demo-note max-w-3xl leading-relaxed color-default"><?= e($design_example['note']); ?></p>
      </div>
    <?php endforeach; ?>
    <div class="section-demo grid gap-6 p-8 rounded-control border border-line bg-surface js-component-design-demo">
      <h3 class="section-demo-title text-xl font-semibold color-strong">Do &amp; Don&rsquo;t</h3>
      <?php component('components/design/guide-rules', $design_alert_rules); ?>
    </div>
  </div>
</section>
