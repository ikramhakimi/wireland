<?php

/**
 * Component: Assessment decision
 * Purpose: The claiming doctor's final decision on an assessment in review, or the consultation outcome after a
 *          plan with a clinic visit or video call. Asking the client is not a decision; pass ask to offer it
 *          beside the decisions (dashboard/assessment-ask), or render it with the questions.
 * Structure: form 'decide': underline tabs (Care Plan, Ask Client when ask is set, Not Suitable), one POST form
 *            per tab with only its own fields and submit button. form 'outcome': the Care Plan form without Consultation
 *            (action consult_outcome).
 *            Care Plan: one bordered group of switched parts, each a row with its title, a short meta line and
 *            a switch on the right; a part shows its fields only while its switch is on (CSS :has, no JS):
 *            Prescription (ticked products open Dosage and Days per Order (input group, "days" suffix) beside each other, prefilled from the
 *            product's rx_dosage and rx_supply_days; then Orders Allowed and Valid For (select);
 *            left out of the outcome form when the plan already has a prescription), Recommended Products
 *            (Find a Product filter over a scrolling list of basic products with prices), Consultation
 *            (Consultation Type select: Clinic Visit or Video Call; decide only); then the message for the client.
 *            Footer: live summary of the plan parts, Preview (modal with Client Sees: the message, items and
 *            booking button) and Save; assets/js/assessment-preview.js fills the summary and the preview and
 *            filters the products.
 *            The plan type is derived from the parts.
 *            Not Suitable: message for the client. Without ask, each decide submit points to Questions.
 *            After a rejected submit, the form (and tab) that was sent opens with its input. Load assets/js/tabs.js.
 *            Sized for the review pad's left column: small tabs, fields, input groups and buttons.
 * Data: record, config (includes/assessments-data.php), products (catalog by ID), old (last rejected input),
 *       token, action (form URL), form ('decide' | 'outcome'; default 'decide'),
 *       ask (callable rendering the ask form, decide only; optional), doctor_name (Client Sees sender; optional).
 */
$record   = $record ?? [];
$config   = $config ?? [];
$old      = $old ?? [];
$token    = $token ?? '';
$action   = $action ?? '';
$products = $products ?? [];
$form        = ($form ?? 'decide') === 'outcome' ? 'outcome' : 'decide';
$ask         = $form === 'decide' && isset($ask) && is_callable($ask) ? $ask : null;
$doctor_name = $doctor_name ?? '';
$text_max    = $config['rules']['text_max'];
$rx_rules    = $config['prescription'];
$active      = [
  'not_suitable' => 'not_suitable',
  'ask'          => $ask !== null ? 'ask' : 'plan',
][$old['outcome'] ?? ''] ?? 'plan';
$old_for  = static fn (string $outcome, string $key): string => ($old['outcome'] ?? '') === $outcome
  ? (string) ($old[$key] ?? '') : '';

// The Care Plan form posts outcome 'plan' (decide) or 'consult_outcome'. Lists, switches and per-product values
// come back from a rejected submit of that form; null when nothing was sent.
$plan_outcome = $form === 'outcome' ? 'consult_outcome' : 'plan';
$is_old_plan  = ($old['outcome'] ?? '') === $plan_outcome;
$old_on       = static fn (string $key): bool => $is_old_plan && !empty($old[$key]);
$old_list     = static fn (string $key): array => $is_old_plan ? (array) ($old[$key] ?? []) : [];
$old_value    = static fn (string $key, string $product_id): ?string => $is_old_plan && isset($old[$key][$product_id])
  ? (string) $old[$key][$product_id] : null;
$old_or       = static fn (string $key, string $default): string => $old_for($plan_outcome, $key) !== ''
  ? $old_for($plan_outcome, $key) : $default;

$active_products = static fn (string $requirement): array => array_filter(
  $products,
  static fn (array $product): bool => $product['requirement'] === $requirement && $product['status'] === 'Active',
);
$rx_products     = $active_products('Prescription Required');
$basic_products  = $active_products('Basic');
$has_rx          = ($record['prescription'] ?? null) !== null;
$show_rx         = $form === 'decide' || !$has_rx;
$money           = static fn (float $amount): string => 'RM ' . number_format($amount, 2);
$refills_field   = [
  'id'    => 'assessment-rx-refills',
  'name'  => 'refills',
  'label' => 'Orders Allowed',
  'type'  => 'number',
  'size'  => 'small',
  'min'   => 1,
  'max'   => $rx_rules['refills_max'],
  'value' => $old_or('refills', (string) $rx_rules['refills_default']),
];
$months_field    = [
  'id'      => 'assessment-rx-months',
  'name'    => 'valid_months',
  'label'   => 'Valid For',
  'type'    => 'select',
  'size'    => 'small',
  'value'   => $old_or('valid_months', (string) $rx_rules['months_default']),
  'options' => array_map(
    static fn (int $months): array => ['value' => (string) $months, 'label' => $months . ' months'],
    $rx_rules['months'],
  ),
];
$product_filter_field = [
  'id'           => 'assessment-product-filter',
  'label'        => 'Find a Product',
  'size'         => 'small',
  'placeholder'  => 'Shampoo, serum, duo…',
  'autocomplete' => 'off',
];
$plan_message_field       = [
  'id'        => 'assessment-plan-message',
  'name'      => 'message',
  'label'     => 'Message for Client',
  'type'      => 'textarea',
  'size'      => 'small',
  'rows'      => 3,
  'maxlength' => $text_max,
  'value'     => $old_for($plan_outcome, 'message'),
  'helper'    => $form === 'outcome'
    ? 'Shown in the client’s account.'
    : 'Shown in the client’s account.',
];
$unsuitable_message_field = [
  'id'        => 'assessment-unsuitable-message',
  'name'      => 'message',
  'label'     => 'Message for Client',
  'type'      => 'textarea',
  'size'      => 'small',
  'rows'      => 4,
  'maxlength' => $text_max,
  'value'     => $old_for('not_suitable', 'message'),
  'helper'    => 'Why online care doesn’t suit them and the next step, such as a clinic visit. Shown in the '
    . 'client’s account.',
];

// Hidden fields shared by the forms.
$hidden_fields = static function (string $form_action, string $outcome) use ($token, $record): void {
  ?>
  <input type="hidden" name="token" value="<?= e($token); ?>">
  <input type="hidden" name="action" value="<?= e($form_action); ?>">
  <input type="hidden" name="outcome" value="<?= e($outcome); ?>">
  <input type="hidden" name="return" value="review">
  <input type="hidden" name="assessment_id" value="<?= e($record['id']); ?>">
  <?php
};

// A plan part's header row: title and meta on the left (also toggling the switch), the switch on the right.
// The visible text is hidden from assistive tech so the switch keeps its plain name.
$section_switch = static function (string $id, string $name, string $label, string $meta) use ($old_on): void {
  ?>
  <div class="assessment-plan-part-head flex items-center justify-between gap-3 min-h-14 px-4 py-3">
    <label for="<?= e($id); ?>" class="assessment-plan-part-text grid flex-1 min-w-0 cursor-pointer"
      aria-hidden="true">
      <span class="assessment-plan-part-label text-base font-semibold color-strong"><?= e($label); ?></span>
      <span class="assessment-plan-part-meta text-sm color-muted"><?= e($meta); ?></span>
    </label>
    <?php component('forms/choice', [
      'id'           => $id,
      'type'         => 'switch',
      'name'         => $name,
      'value'        => '1',
      'label'        => $label,
      'label_hidden' => true,
      'checked'      => $old_on($name),
    ]); ?>
  </div>
  <?php
};

// Note under each decide submit when there is no Ask Client tab.
$close_helper = $ask === null ? 'To ask the client something first, use Questions.' : '';

// Client Sees: what the client's account shows once the plan is saved, opened from Preview in the footer.
// assessment-preview.js fills it from the form and unhides it.
$plan_preview = static function () use ($doctor_name): void {
  ?>
  <div class="assessment-preview grid gap-2 p-4 rounded-panel border border-dashed border-line-strong bg-surface-subtle
    js-assessment-preview" aria-live="polite" hidden>
    <?php if ($doctor_name !== ''): ?>
      <p class="assessment-preview-from text-sm color-muted">From <?= e($doctor_name); ?></p>
    <?php endif; ?>
    <p class="assessment-preview-message text-base leading-normal text-pretty whitespace-pre-line color-strong
      js-assessment-preview-message" data-empty="Your message shows here."></p>
    <ul class="assessment-preview-items grid divide-y divide-line text-base js-assessment-preview-items"
      role="list" hidden></ul>
    <span class="assessment-preview-cta flex items-center justify-center min-h-9 rounded-panel bg-surface-inverse-strong
      text-sm font-medium color-invert-strong js-assessment-preview-cta" hidden></span>
  </div>
  <?php
};

$plan_form = static function () use ($form, $action, $hidden_fields, $plan_outcome, $section_switch,
  $show_rx, $has_rx, $record, $config, $rx_products, $basic_products, $old_list, $old_value, $old_for, $rx_rules,
  $money, $refills_field, $months_field, $product_filter_field, $plan_message_field, $plan_preview,
  $close_helper): void {
  $preview_modal_id = 'assessment-preview-modal-' . $form;
  $consult_field    = [
    'id'      => 'assessment-consult',
    'name'    => 'consult_mode',
    'label'   => 'Consultation Type',
    'type'    => 'select',
    'size'    => 'small',
    'value'   => $old_for($plan_outcome, 'consult_mode'),
    'options' => array_merge(
      [['value' => '', 'label' => 'Choose a consultation']],
      array_map(
        static fn (string $value, string $label): array => ['value' => $value, 'label' => $label],
        array_keys($config['consultation']['modes']),
        $config['consultation']['modes'],
      ),
    ),
  ];
  ?>
  <form action="<?= e($action); ?>" method="post" class="assessment-decision-form group/plan grid gap-6">
    <?php $hidden_fields($form === 'outcome' ? 'consult_outcome' : 'decide', $plan_outcome); ?>
    <div class="assessment-plan-sections bg-surface grid rounded-control border border-line-strong divide-y
      divide-line-strong">
      <?php if ($show_rx): ?>
        <div class="assessment-plan-section grid">
          <?php $section_switch('assessment-plan-rx', 'rx', 'Prescription', 'Items, dosage and refills'); ?>
          <div class="assessment-plan-items hidden gap-3 px-4 pb-4 group-has-[#assessment-plan-rx:checked]/plan:grid">
            <ul class="assessment-plan-list grid divide-y divide-dashed divide-line" role="list"
              aria-label="Prescription items">
              <?php foreach ($rx_products as $product_id => $product): ?>
                <?php
                $rx_dosage = $old_value('rx_dosage', $product_id) ?? ($product['rx_dosage'] ?? '');
                $rx_supply = $old_value('rx_supply', $product_id) ?? (string) ($product['rx_supply_days'] ?? '');
                ?>
                <li class="assessment-plan-item group/item grid">
                  <div class="assessment-plan-item-row flex items-center gap-2 min-h-10">
                    <?php component('forms/choice', [
                      'id'      => 'assessment-rx-' . $product_id,
                      'name'    => 'rx_items[]',
                      'value'   => $product_id,
                      'label'   => $product['name'],
                      'checked' => in_array($product_id, $old_list('rx_items'), true),
                    ]); ?>
                    <span class="assessment-plan-item-meta text-sm color-muted"><?= e($product['size']); ?></span>
                  </div>
                  <div class="assessment-plan-item-fields hidden grid-cols-[minmax(0,1fr)_8rem] items-end gap-2 pb-3 pl-8
                    group-has-[:checked]/item:grid">
                    <?php component('forms/field', [
                      'id'        => 'assessment-rx-dosage-' . $product_id,
                      'name'      => 'rx_dosage[' . $product_id . ']',
                      'label'     => 'Dosage',
                      'size'      => 'small',
                      'maxlength' => $rx_rules['dosage_max'],
                      'value'     => $rx_dosage,
                    ]); ?>
                    <?php component('forms/input-group', [
                      'id'        => 'assessment-rx-supply-' . $product_id,
                      'name'      => 'rx_supply[' . $product_id . ']',
                      'label'     => 'Days per Order',
                      'size'      => 'small',
                      'value'     => $rx_supply,
                      'after'     => 'days',
                      'inputmode' => 'numeric',
                    ]); ?>
                  </div>
                </li>
              <?php endforeach; ?>
            </ul>
            <div class="assessment-plan-terms grid grid-cols-[7rem_minmax(0,1fr)] gap-3">
              <?php component('forms/field', $refills_field); ?>
              <?php component('forms/field', $months_field); ?>
            </div>
            <p class="assessment-decision-helper text-sm leading-normal text-pretty color-muted">
              Includes the first order. Each refill needs a check-in and approval.
            </p>
          </div>
        </div>
      <?php elseif ($has_rx): ?>
        <p class="assessment-plan-section px-4 py-4 text-sm leading-normal text-pretty color-muted">
          Prescription <?= e($record['prescription']['id']); ?> is already issued with this plan.
        </p>
      <?php endif; ?>

      <div class="assessment-plan-section grid">
        <?php $section_switch('assessment-plan-products', 'with_products', 'Recommended Products',
          'Shown with the plan'); ?>
        <div class="assessment-plan-products hidden gap-3 px-4 pb-4
          group-has-[#assessment-plan-products:checked]/plan:grid js-assessment-product-finder">
          <?php component('forms/field', $product_filter_field); ?>
          <ul class="assessment-plan-choices grid max-h-56 overflow-y-auto px-3 rounded-control border border-line
            divide-y divide-line" role="list" aria-label="Recommended products">
            <?php foreach ($basic_products as $product_id => $product): ?>
              <li class="assessment-plan-product flex items-center justify-between gap-3 min-h-10
                js-assessment-product" data-name="<?= e(strtolower($product['name'])); ?>">
                <?php component('forms/choice', [
                  'id'      => 'assessment-product-' . $product_id,
                  'name'    => 'products[]',
                  'value'   => $product_id,
                  'label'   => $product['name'],
                  'checked' => in_array($product_id, $old_list('products'), true),
                ]); ?>
                <span class="assessment-plan-product-price shrink-0 text-sm tabular-nums color-muted">
                  <?= e($money((float) $product['price'])); ?>
                </span>
              </li>
            <?php endforeach; ?>
          </ul>
          <p class="assessment-plan-products-empty text-base color-default js-assessment-product-empty" hidden>
            No product matches. Try another word.
          </p>
          <p class="assessment-decision-helper text-sm leading-normal text-pretty color-muted">
            The client can buy these any time. No dosage or refills.
          </p>
        </div>
      </div>

      <?php if ($form === 'decide'): ?>
        <div class="assessment-plan-section grid">
          <?php $section_switch('assessment-plan-consultation', 'consultation', 'Consultation',
            'Booked on WhatsApp'); ?>
          <div class="assessment-plan-consultation hidden gap-3 px-4 pb-4
            group-has-[#assessment-plan-consultation:checked]/plan:grid">
            <?php component('forms/field', $consult_field); ?>
            <p class="assessment-decision-helper text-sm leading-normal text-pretty color-muted">
              Record the outcome here afterwards.
            </p>
          </div>
        </div>
      <?php endif; ?>
    </div>
    <?php component('forms/field', $plan_message_field); ?>
    <div class="assessment-decision-footer grid gap-3 pt-4 border-t border-line">
      <p class="assessment-decision-summary text-sm leading-normal text-pretty color-strong js-assessment-plan-summary"
        aria-live="polite" hidden></p>
      <div class="assessment-decision-actions flex gap-2">
        <?php component('button', [
          'label'         => 'Preview',
          'element'       => 'button',
          'type'          => 'button',
          'size'          => 'small',
          'color'         => 'default',
          'aria_controls' => $preview_modal_id,
          'js_hook'       => 'js-component-modal-open',
        ]); ?>
        <?php component('button', [
          'label'   => $form === 'outcome' ? 'Save Outcome' : 'Save Care Plan',
          'element' => 'button',
          'type'    => 'submit',
          'size'    => 'small',
          'color'   => 'primary',
          'class'   => 'flex-1',
        ]); ?>
      </div>
      <?php if ($form === 'decide' && $close_helper !== ''): ?>
        <p class="assessment-decision-helper text-sm leading-normal text-pretty
          color-muted"><?= e($close_helper); ?></p>
      <?php endif; ?>
    </div>
    <?php component('modal', [
      'id'          => $preview_modal_id,
      'title'       => 'Client Sees',
      'description' => 'What the client’s account shows once you save.',
      'content'     => $plan_preview,
    ]); ?>
  </form>
  <?php
};

$tab_items = [
  'plan'         => [
    'label'   => 'Care Plan',
    'content' => $plan_form,
  ],
  'ask'          => [
    'label'   => 'Ask Client',
    'content' => $ask,
  ],
  'not_suitable' => [
    'label'   => 'Not Suitable',
    'content' => static function () use ($action, $hidden_fields, $unsuitable_message_field, $close_helper): void {
      ?>
      <form action="<?= e($action); ?>" method="post" class="assessment-decision-form grid gap-6">
        <?php $hidden_fields('decide', 'not_suitable'); ?>
        <?php component('forms/field', $unsuitable_message_field); ?>
        <div class="assessment-decision-footer grid gap-3">
          <div class="assessment-decision-actions flex">
            <?php component('button', [
              'label'   => 'Mark as Not Suitable',
              'element' => 'button',
              'type'    => 'submit',
              'size'    => 'small',
              'color'   => 'primary',
              'class'   => 'w-full',
            ]); ?>
          </div>
          <?php if ($close_helper !== ''): ?>
            <p class="assessment-decision-helper text-sm leading-normal text-pretty
              color-muted"><?= e($close_helper); ?></p>
          <?php endif; ?>
        </div>
      </form>
      <?php
    },
  ],
];
if ($ask === null) {
  unset($tab_items['ask']);
}
?>
<div class="assessment-decision grid gap-4">
  <?php if ($form === 'outcome'): ?>
    <?php $plan_form(); ?>
  <?php else: ?>
    <?php component('tabs', [
      'id'     => 'assessment-decision',
      'label'  => 'Decision',
      'size'   => 'small',
      'items'  => $tab_items,
      'active' => $active,
    ]); ?>
  <?php endif; ?>
</div>
