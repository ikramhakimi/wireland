<?php

/**
 * Page: Gallery
 * Purpose: One canvas that shows the shared components working together, laid out in four columns.
 * Structure: Stage (rounded canvas) holding four columns of cards, plus a fixed switch that sets the stage
 *            background to tone-100 or white. The switch script is inline and only used on this page.
 * Data: Static demo data in the PHP block below.
 */

$page_title       = 'Gallery';
$page_description = 'The shared components, side by side.';
$page_current     = 'gallery';

// Stage backgrounds the switch can apply. The first one is the default.
$backdrops = [
  ['label' => 'Tone', 'class' => 'bg-surface-muted'],
  ['label' => 'White', 'class' => 'bg-surface'],
];

$tone_swatches = [
  ['name' => 'tone-50', 'class' => 'bg-tone-50'],
  ['name' => 'tone-100', 'class' => 'bg-tone-100'],
  ['name' => 'tone-200', 'class' => 'bg-tone-200'],
  ['name' => 'tone-300', 'class' => 'bg-tone-300'],
  ['name' => 'tone-400', 'class' => 'bg-tone-400'],
  ['name' => 'tone-500', 'class' => 'bg-tone-500'],
  ['name' => 'tone-600', 'class' => 'bg-tone-600'],
  ['name' => 'tone-700', 'class' => 'bg-tone-700'],
  ['name' => 'tone-800', 'class' => 'bg-tone-800'],
  ['name' => 'tone-900', 'class' => 'bg-tone-900'],
];

$icon_buttons = [
  ['label' => 'Copy', 'icon' => 'file-copy-line'],
  ['label' => 'Information', 'icon' => 'information-line'],
  ['label' => 'Delete', 'icon' => 'delete-bin-line'],
  ['label' => 'Share', 'icon' => 'share-line'],
  ['label' => 'Cart', 'icon' => 'shopping-bag-4-line'],
  ['label' => 'More actions', 'icon' => 'more-2-fill'],
  ['label' => 'Refresh', 'icon' => 'loop-right-line'],
  ['label' => 'Add', 'icon' => 'add-line'],
  ['label' => 'Remove', 'icon' => 'subtract-line'],
  ['label' => 'Previous', 'icon' => 'arrow-left-line'],
  ['label' => 'Next', 'icon' => 'arrow-right-line'],
  ['label' => 'Confirm', 'icon' => 'check-line'],
  ['label' => 'Expand', 'icon' => 'arrow-down-s-line'],
  ['label' => 'Forward', 'icon' => 'arrow-right-s-line'],
  ['label' => 'Search', 'icon' => 'search-line'],
  ['label' => 'Settings', 'icon' => 'settings-3-line'],
];

$plan_tabs = [
  'plan' => [
    'label'       => 'Plan',
    'title'       => 'Six-month plan',
    'description' => 'Minoxidil twice a day, a weekly scalp treatment and a review every eight weeks.',
  ],
  'products' => [
    'label'       => 'Products',
    'title'       => 'In your routine',
    'description' => 'Scalp Tonic, Gentle Shampoo and Daily Supplement. Refill reminders arrive by WhatsApp.',
  ],
  'notes' => [
    'label'       => 'Notes',
    'title'       => 'From your doctor',
    'description' => 'Shedding is normal in weeks 4 to 8. Keep the routine going and send a check-in photo.',
  ],
];

$secret_fields = [
  ['name' => 'Clinic ID', 'value' => 'RR-KL-0042'],
  ['name' => 'Delivery', 'value' => 'J&T Express'],
  ['name' => 'Payment', 'value' => 'FPX · Maybank'],
];

$checkin_weeks = [
  ['label' => 'W1', 'a' => 'h-14', 'b' => 'h-6'],
  ['label' => 'W2', 'a' => 'h-28', 'b' => 'h-16'],
  ['label' => 'W3', 'a' => 'h-20', 'b' => 'h-10'],
  ['label' => 'W4', 'a' => 'h-8', 'b' => 'h-14'],
  ['label' => 'W5', 'a' => 'h-16', 'b' => 'h-12'],
  ['label' => 'W6', 'a' => 'h-18', 'b' => 'h-12'],
];

$role_options = [
  ['value' => 'doctor', 'label' => 'Doctor'],
  ['value' => 'ops', 'label' => 'Operations'],
  ['value' => 'owner', 'label' => 'Owner'],
];

$order_facts = [
  ['label' => 'Order', 'value' => 'ORD-2041'],
  ['label' => 'Placed', 'value' => '22 Dec 2026'],
  ['label' => 'Items', 'value' => '3'],
  ['label' => 'Total', 'value' => 'RM 428.00'],
];

?>
<div class="gallery min-h-screen p-5 bg-surface font-sans color-default">
  <h1 class="sr-only">Gallery</h1>
  <div
    class="gallery-stage grid gap-5 p-5 rounded-surface <?= e($backdrops[0]['class']); ?>
      md:grid-cols-2
      lg:grid-cols-4
      js-component-backdrop-stage">

    <div class="gallery-column flex flex-col gap-5 min-w-0">
      <?php component('card', [
        'title'       => 'Tone scale',
        'description' => 'Neutral steps used for surfaces, borders and text.',
        'content'     => function () use ($tone_swatches) {
          ?>
          <ul class="gallery-swatches grid grid-cols-5 gap-3">
            <?php foreach ($tone_swatches as $swatch): ?>
              <li class="gallery-swatch min-w-0">
                <span class="gallery-swatch-chip block aspect-square rounded-control ring-1 ring-line <?= e($swatch['class']); ?>"></span>
                <span class="gallery-swatch-name block mt-1 text-xs truncate color-muted"><?= e($swatch['name']); ?></span>
              </li>
            <?php endforeach; ?>
          </ul>
          <?php
        },
      ]); ?>

      <?php component('card', [
        'content' => function () {
          ?>
          <p class="gallery-eyebrow text-xs font-medium uppercase color-muted">Hair care</p>
          <h2 class="gallery-title mt-2 text-2xl font-semibold leading-tight text-pretty color-strong">
            Care that follows your hair's rhythm.
          </h2>
          <p class="gallery-text mt-3 leading-relaxed text-pretty color-muted">
            A calm routine, reviewed by your doctor, keeps the plan simple enough to follow every day.
          </p>
          <p class="gallery-text mt-3 leading-relaxed text-pretty color-muted">
            Start with a short assessment and we will match you to a treatment.
          </p>
          <div class="gallery-actions mt-5">
            <?php component('button', [
              'label' => 'Start assessment',
              'href'  => asset_url('assessment/'),
              'color' => 'secondary',
              'class' => 'w-full',
            ]); ?>
          </div>
          <?php
        },
      ]); ?>

      <?php component('card', [
        'title'   => 'Your plan',
        'content' => function () use ($plan_tabs) {
          component('tabs', [
            'id'      => 'gallery-plan',
            'label'   => 'Plan details',
            'variant' => 'segmented',
            'size'    => 'small',
            'items'   => $plan_tabs,
          ]);
        },
      ]); ?>
    </div>

    <div class="gallery-column flex flex-col gap-5 min-w-0">
      <?php component('card', [
        'content' => function () use ($icon_buttons) {
          ?>
          <ul class="gallery-icons grid grid-cols-4 gap-3">
            <?php foreach ($icon_buttons as $icon_button): ?>
              <li class="flex justify-center">
                <?php component('button', [
                  'element' => 'button',
                  'label'   => $icon_button['label'],
                  'icon'    => $icon_button['icon'],
                  'variant' => 'icon-only',
                  'color'   => 'secondary',
                  'size'    => 'medium',
                ]); ?>
              </li>
            <?php endforeach; ?>
          </ul>
          <?php
        },
      ]); ?>

      <?php component('card', [
        'title'       => 'Contact preferences',
        'description' => 'How the clinic should reach you about your plan.',
        'content'     => function () {
          ?>
          <div class="gallery-form grid gap-4">
            <?php component('forms/field', [
              'id'           => 'gallery-name',
              'label'        => 'Name',
              'placeholder'  => 'Aisyah Rahman',
              'autocomplete' => 'name',
            ]); ?>
            <?php component('forms/field', [
              'id'          => 'gallery-message',
              'label'       => 'Message',
              'type'        => 'textarea',
              'rows'        => 3,
              'placeholder' => 'Anything your doctor should know?',
            ]); ?>
            <fieldset class="gallery-choices grid gap-2">
              <legend class="sr-only">Notifications</legend>
              <?php component('forms/choice', [
                'id'      => 'gallery-whatsapp',
                'label'   => 'WhatsApp reminders',
                'type'    => 'checkbox',
                'name'    => 'notify[]',
                'value'   => 'whatsapp',
                'checked' => true,
              ]); ?>
              <?php component('forms/choice', [
                'id'    => 'gallery-email',
                'label' => 'Email updates',
                'type'  => 'checkbox',
                'name'  => 'notify[]',
                'value' => 'email',
              ]); ?>
            </fieldset>
            <fieldset class="gallery-choices flex flex-wrap gap-x-6 gap-y-3">
              <legend class="sr-only">Visit type</legend>
              <?php component('forms/choice', [
                'id'      => 'gallery-visit-clinic',
                'label'   => 'Clinic',
                'type'    => 'radio',
                'name'    => 'visit',
                'value'   => 'clinic',
                'checked' => true,
              ]); ?>
              <?php component('forms/choice', [
                'id'    => 'gallery-visit-video',
                'label' => 'Video call',
                'type'  => 'radio',
                'name'  => 'visit',
                'value' => 'video',
              ]); ?>
            </fieldset>
            <?php component('forms/choice', [
              'id'      => 'gallery-autorenew',
              'label'   => 'Renew my plan automatically',
              'type'    => 'switch',
              'name'    => 'autorenew',
              'checked' => true,
            ]); ?>
          </div>
          <?php
        },
      ]); ?>

      <?php component('card', [
        'content' => function () {
          ?>
          <div class="gallery-badges flex flex-wrap gap-2">
            <?php component('badge', ['label' => 'Neutral']); ?>
            <?php component('badge', ['label' => 'Info', 'tone' => 'info']); ?>
            <?php component('badge', ['label' => 'Pending', 'tone' => 'attention']); ?>
            <?php component('badge', ['label' => 'Active', 'tone' => 'positive']); ?>
            <?php component('badge', ['label' => 'Overdue', 'tone' => 'negative']); ?>
            <?php component('badge', ['label' => 'New', 'tone' => 'info', 'variant' => 'solid']); ?>
          </div>
          <div class="gallery-buttons flex flex-wrap gap-2 mt-5">
            <?php component('button', ['label' => 'Primary', 'color' => 'primary']); ?>
            <?php component('button', ['label' => 'Secondary', 'color' => 'secondary']); ?>
            <?php component('button', ['label' => 'Ghost', 'color' => 'ghost']); ?>
          </div>
          <?php
        },
      ]); ?>
    </div>

    <div class="gallery-column flex flex-col gap-5 min-w-0">
      <?php component('card', [
        'title'       => 'Order details',
        'description' => 'Delivery and payment for this order.',
        'content'     => function () use ($secret_fields) {
          ?>
          <ul class="gallery-rows grid gap-2">
            <?php foreach ($secret_fields as $secret_field): ?>
              <li class="gallery-row flex items-center justify-between gap-4 px-3 py-2
                rounded-control ring-1 ring-line">
                <span class="gallery-row-label font-medium color-strong"><?= e($secret_field['name']); ?></span>
                <span class="gallery-row-value truncate color-muted"><?= e($secret_field['value']); ?></span>
              </li>
            <?php endforeach; ?>
          </ul>
          <?php
        },
        'actions'     => function () {
          component('button', ['label' => 'Edit', 'size' => 'small']);
          component('button', ['label' => 'Dispatch', 'size' => 'small', 'color' => 'primary', 'class' => 'ml-auto']);
        },
      ]); ?>

      <?php component('card', [
        'title'       => 'Weekly check-ins',
        'description' => 'Photos sent and reviewed over the last six weeks.',
        'content'     => function () use ($checkin_weeks) {
          ?>
          <ul class="gallery-bars flex items-end justify-between gap-3 h-32" role="img"
            aria-label="Photos sent and reviewed per week, weeks 1 to 6">
            <?php foreach ($checkin_weeks as $week): ?>
              <li class="gallery-bar flex flex-col justify-end items-center gap-2 flex-1 h-full" aria-hidden="true">
                <span class="flex items-end gap-1 w-full">
                  <span class="flex-1 rounded-inset bg-tone-300 <?= e($week['a']); ?>"></span>
                  <span class="flex-1 rounded-inset bg-tone-600 <?= e($week['b']); ?>"></span>
                </span>
                <span class="text-xs color-muted"><?= e($week['label']); ?></span>
              </li>
            <?php endforeach; ?>
          </ul>
          <p class="gallery-legend flex gap-4 mt-4 text-xs color-muted">
            <span class="flex items-center gap-1.5">
              <span class="size-2 rounded-inset bg-tone-300"></span>Sent
            </span>
            <span class="flex items-center gap-1.5">
              <span class="size-2 rounded-inset bg-tone-600"></span>Reviewed
            </span>
          </p>
          <?php
        },
        'actions'       => function () {
          component('button', [
            'label' => 'View report',
            'color' => 'primary',
            'class' => 'w-full',
          ]);
        },
        'actions_flush' => true,
      ]); ?>

      <?php component('card', [
        'title'       => 'Invite team',
        'description' => 'Add staff to your clinic workspace.',
        'content'     => function () use ($role_options) {
          ?>
          <div class="gallery-form grid gap-4">
            <?php component('forms/field', [
              'id'           => 'gallery-invite-email',
              'label'        => 'Email',
              'type'         => 'email',
              'placeholder'  => 'doctor@clinic.my',
              'autocomplete' => 'email',
            ]); ?>
            <?php component('forms/field', [
              'id'      => 'gallery-invite-role',
              'label'   => 'Role',
              'type'    => 'select',
              'value'   => 'doctor',
              'options' => $role_options,
            ]); ?>
          </div>
          <?php
        },
        'actions'     => function () {
          component('button', ['label' => 'Send invite', 'color' => 'primary']);
        },
      ]); ?>
    </div>

    <div class="gallery-column flex flex-col gap-5 min-w-0">
      <?php component('card', [
        'title'   => 'Treatment progress',
        'content' => function () {
          ?>
          <div class="gallery-progress grid gap-5">
            <?php component('progress', ['label' => 'Treatment days', 'value' => 84, 'max' => 180, 'value_text' => '84 of 180']); ?>
            <?php component('progress', ['label' => 'Check-ins sent', 'value' => 5, 'max' => 6, 'value_text' => '5 of 6']); ?>
            <?php component('progress', ['label' => 'Scalp Tonic left', 'value' => 12, 'max' => 100, 'value_text' => '12%', 'tone' => 'attention']); ?>
          </div>
          <?php
        },
      ]); ?>

      <?php component('card', [
        'title'   => 'Order summary',
        'content' => function () use ($order_facts) {
          component('facts', [
            'items'       => $order_facts,
            'layout'      => 'rows',
            'text_size'   => 'small',
            'value_align' => 'right',
          ]);
        },
      ]); ?>

      <?php component('alert', [
        'tone'  => 'attention',
        'title' => '3 orders are waiting for dispatch.',
        'text'  => 'Orders paid before 3 pm ship the same day.',
      ]); ?>

      <?php component('alert', [
        'tone'  => 'positive',
        'title' => 'Changes saved.',
      ]); ?>

      <?php component('empty-state', [
        'id'      => 'gallery-empty-title',
        'icon'    => 'calendar-line',
        'title'   => 'No follow-ups today',
        'text'    => 'Invite a client to book their next review.',
        'actions' => [
          ['label' => 'Invite client', 'color' => 'secondary', 'size' => 'small'],
        ],
      ]); ?>
    </div>
  </div>

  <div class="gallery-backdrop fixed bottom-4 right-4 z-[60] flex gap-1 p-1 rounded-panel bg-surface-inverse-strong
    shadow-floating"
    role="group" aria-label="Stage background">
    <?php foreach ($backdrops as $index => $backdrop): ?>
      <button type="button" aria-pressed="<?= $index === 0 ? 'true' : 'false'; ?>"
        data-class="<?= e($backdrop['class']); ?>"
        class="gallery-backdrop-option px-3 py-1.5 font-medium rounded-control text-tone-300
          hover:text-white
          focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-focus
          aria-pressed:bg-tone-700 aria-pressed:text-white
          js-component-backdrop-option">
        <?= e($backdrop['label']); ?>
      </button>
    <?php endforeach; ?>
  </div>
</div>
<script>
  // Gallery: set the stage background from the switch.
  // Hooks: .js-component-backdrop-stage (the stage), .js-component-backdrop-option[data-class] (one per background).
  (function () {
    var stage = document.querySelector('.js-component-backdrop-stage');
    var options = document.querySelectorAll('.js-component-backdrop-option');
    if (!stage || !options.length) {
      return;
    }

    var classes = Array.prototype.map.call(options, function (option) {
      return option.getAttribute('data-class');
    });

    options.forEach(function (option) {
      option.addEventListener('click', function () {
        classes.forEach(function (name) {
          stage.classList.remove(name);
        });
        stage.classList.add(option.getAttribute('data-class'));
        options.forEach(function (other) {
          other.setAttribute('aria-pressed', other === option ? 'true' : 'false');
        });
      });
    });
  })();
</script>
