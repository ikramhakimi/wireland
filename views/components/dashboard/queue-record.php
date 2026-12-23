<?php

/**
 * Component: Queue record
 * Purpose: Drawer content for one follow-up: earlier attempts, then the form that records the outcome.
 * Structure: Facts; Prescription (prescription products: ID, status, items, orders used, valid until, link to
 *            the assessment); History list (oldest first); for an open follow-up, a POST form with outcome and
 *            refill radios, doctor-only next review and client summary, and an internal note. A prescription
 *            refill request (item is_request) offers Approve Refill or Review Again instead, with no refill radios;
 *            Approve Refill is disabled when the prescription is missing, used up, expired or stopped. The submit
 *            button sits in the drawer footer and joins the form by its id.
 * Data: item (view data from includes/follow-up-item.php), history (records of the same chain),
 *       config (includes/follow-ups-data.php), token, action (form URL), form_id.
 */
$item      = $item ?? [];
$history   = $history ?? [];
$config    = $config ?? [];
$record    = $item['record'];
$is_open   = $record['outcome'] === '';
$is_doctor = $record['team'] === 'doctor';
$past      = array_values(array_filter($history, static fn (array $entry): bool => $entry['outcome'] !== ''));
$field_id  = static fn (string $name): string => 'follow-up-' . $record['id'] . '-' . $name;

$is_request   = $item['is_request'] ?? false;
$prescription = $item['prescription'] ?? null;
$source_rx    = $item['source_rx'] ?? null;
$can_approve  = $prescription !== null && $prescription['can_approve'];

$outcome_label  = static fn (array $outcome, string $team): string => $team === 'doctor'
  ? ($outcome['doctor_label'] ?? $outcome['label']) : $outcome['label'];
// Refill request: Approve Refill (Going Well with Wants Refill), Review Again or Needs Renewal. Needs Renewal is
// for refill requests only; it can be chosen when Approve Refill can't.
$outcome_labels = $is_request
  ? [
    'ok'      => $config['approval']['approve'],
    'issue'   => $outcome_label($config['outcomes']['issue'], 'doctor'),
    'renewal' => $config['outcomes']['renewal']['label'],
  ]
  : array_map(
    static fn (array $outcome): string => $outcome_label($outcome, $record['team']),
    array_filter($config['outcomes'], static fn (array $outcome): bool => empty($outcome['request_only'])),
  );
$is_disabled    = static fn (string $value): bool => $is_request
  && (($value === 'ok' && !$can_approve) || ($value === 'renewal' && $can_approve));
$history_badge  = static fn (array $entry): array => ($entry['request'] ?? '') === 'refill' && $entry['outcome'] === 'ok'
  ? $config['approval']['approved']
  : [
    'label' => $outcome_label($config['outcomes'][$entry['outcome']], $entry['team']),
    'tone'  => $config['outcomes'][$entry['outcome']]['tone'],
  ];
$rx_notice      = !$is_request || $can_approve ? '' : ($prescription === null
  ? 'No prescription covers this product. Review again, or ask the client to submit an assessment.'
  : 'Prescription ' . $prescription['prescription']['id']
    . ($prescription['status'] === 'stopped' ? ' was stopped' : ' has no orders left or has expired')
    . '. The client needs a renewal before another refill. Choose Needs Renewal to close this request.');
$review_field  = [
  'id'      => $field_id('review'),
  'name'    => 'review_days',
  'label'   => 'Next Review',
  'type'    => 'select',
  'helper'  => 'Only for Review Again.',
  'options' => array_merge(
    [['value' => '', 'label' => 'Choose']],
    array_map(
      static fn (int $days): array => ['value' => $days, 'label' => 'In ' . $days . ' days'],
      $config['reviews'],
    ),
  ),
];
$note_field    = [
  'id'        => $field_id('note'),
  'name'      => 'note',
  'label'     => 'Internal Note',
  'type'      => 'textarea',
  'rows'      => 3,
  'maxlength' => 500,
  'helper'    => $is_request ? 'Staff only. Required for Review Again and Needs Renewal.'
    : ($is_doctor ? 'Staff only.' : 'Staff only. Required for Needs Doctor.'),
];
$summary_field = [
  'id'        => $field_id('summary'),
  'name'      => 'summary',
  'label'     => 'Summary for Client',
  'type'      => 'textarea',
  'rows'      => 3,
  'maxlength' => 500,
  'helper'    => $is_request
    ? 'Shown in the client’s account. For Needs Renewal, leave empty to use the standard renewal note.'
    : 'Shown in the client’s account.',
];
?>
<div class="queue-record grid gap-8">
  <?php component('facts', [
    'layout' => 'rows',
    'items'  => [
      ['label' => 'Client', 'value' => $record['client_id'], 'href' => $item['client_href']],
      ['label' => 'Product', 'value' => $item['product']['name']],
      [
        'label' => 'Order',
        'value' => $record['order_id'] . ' · Order ' . $record['cycle'],
        'href'  => $item['order_href'],
      ],
      [
        'label' => 'Source Assessment',
        'value' => $source_rx['assessment_id'] ?? '',
        'href'  => $source_rx['href'] ?? '',
      ],
      ['label' => 'Delivered', 'value' => follow_up_label_date($record['delivered'])],
      ['label' => 'On Treatment Since', 'value' => follow_up_label_date($record['journey_start'])],
      ['label' => 'Phone', 'value' => $item['client']['phone']],
    ],
  ]); ?>

  <?php if ($prescription !== null || $is_request): ?>
    <section class="queue-record-prescription" aria-labelledby="<?= e($field_id('prescription')); ?>">
      <h3 id="<?= e($field_id('prescription')); ?>" class="queue-record-prescription-title text-base font-medium
        color-strong">
        Prescription
      </h3>
      <?php if ($prescription === null): ?>
        <p class="queue-record-prescription-empty mt-3 text-base leading-normal text-pretty color-muted">
          No prescription on record for this product.
        </p>
      <?php else: ?>
        <div class="queue-record-prescription-card grid gap-3 mt-3 p-3 rounded-panel bg-surface-subtle">
          <div class="queue-record-prescription-header flex flex-wrap items-center justify-between gap-2">
            <p class="queue-record-prescription-id text-base font-medium tabular-nums color-strong">
              <?= e($prescription['prescription']['id']); ?>
            </p>
            <?php component('badge', $prescription['badge']); ?>
          </div>
          <ul class="queue-record-prescription-items grid gap-2" role="list">
            <?php foreach ($prescription['prescription']['items'] as $rx_item): ?>
              <li class="queue-record-prescription-item text-base">
                <span class="font-medium color-strong">
                  <?= e($prescription['products'][$rx_item['product_id']]['name'] ?? $rx_item['product_id']); ?>
                </span>
                <span class="block mt-0.5 text-sm leading-normal text-pretty color-muted">
                  <?= e($rx_item['dosage'] . ' ' . $rx_item['supply_days'] . ' days per order.'); ?>
                </span>
              </li>
            <?php endforeach; ?>
          </ul>
          <?php component('facts', [
            'layout' => 'inline',
            'items'  => [
              ['label' => 'Orders', 'value' => ($prescription['prescription']['used'] ?? 0) . ' of '
                . $prescription['prescription']['refills'] . ' used'],
              ['label' => 'Valid Until', 'value' => follow_up_label_date($prescription['prescription']['valid_until'])],
            ],
          ]); ?>
          <div class="queue-record-prescription-actions flex">
            <?php component('button', [
              'label'      => 'View ' . $prescription['assessment_id'],
              'href'       => $prescription['href'],
              'size'       => 'small',
              'color'      => 'default',
              'aria_label' => 'View assessment ' . $prescription['assessment_id'],
            ]); ?>
          </div>
        </div>
      <?php endif; ?>
      <?php if ($rx_notice !== ''): ?>
        <?php component('alert', [
          'tone'  => 'attention',
          'title' => $rx_notice,
          'class' => 'queue-record-prescription-notice mt-3',
        ]); ?>
      <?php endif; ?>
    </section>
  <?php endif; ?>

  <?php if ($past !== []): ?>
    <section class="queue-record-history" aria-labelledby="<?= e($field_id('history')); ?>">
      <h3 id="<?= e($field_id('history')); ?>" class="queue-record-history-title text-base font-medium color-strong">
        History
      </h3>
      <ol class="queue-record-history-list grid gap-3 mt-3" role="list">
        <?php foreach ($past as $entry): ?>
          <li class="queue-record-history-item p-3 rounded-panel bg-surface-subtle">
            <p class="queue-record-history-meta flex flex-wrap items-center gap-2 text-sm color-muted">
              <?php component('badge', $history_badge($entry)); ?>
              <span><?= e(follow_up_label_date($entry['done_on'])); ?> · <?= e($entry['done_by']); ?></span>
            </p>
            <?php if ($entry['note'] !== ''): ?>
              <p class="queue-record-history-note mt-2 text-base leading-normal text-pretty whitespace-pre-line color-default"><?= e($entry['note']); ?></p>
            <?php endif; ?>
            <?php if ($entry['summary'] !== ''): ?>
              <p class="queue-record-history-summary mt-2 text-base leading-normal text-pretty color-default">
                <span class="color-muted">For client:</span> <?= e($entry['summary']); ?>
              </p>
            <?php endif; ?>
            <?php if ($entry['refill'] !== ''): ?>
              <p class="queue-record-history-refill mt-2 text-sm color-muted">
                Refill: <?= e($config['refills'][$entry['refill']]); ?>
              </p>
            <?php endif; ?>
          </li>
        <?php endforeach; ?>
      </ol>
    </section>
  <?php endif; ?>

  <?php if ($is_open): ?>
    <form id="<?= e($form_id); ?>" action="<?= e($action); ?>" method="post" class="queue-record-form grid gap-6">
      <input type="hidden" name="token" value="<?= e($token); ?>">
      <input type="hidden" name="follow_up_id" value="<?= e($record['id']); ?>">

      <fieldset class="queue-record-fieldset">
        <legend class="field-label mb-2"><?= $is_request ? 'Decision' : 'Outcome'; ?></legend>
        <div class="queue-record-choices flex flex-col items-start gap-1">
          <?php foreach ($outcome_labels as $value => $label): ?>
            <?php component('forms/choice', [
              'id'       => $field_id('outcome-' . $value),
              'type'     => 'radio',
              'name'     => 'outcome',
              'value'    => $value,
              'label'    => $label,
              'disabled' => $is_disabled($value),
            ]); ?>
          <?php endforeach; ?>
        </div>
      </fieldset>

      <?php if (!$is_request): ?>
        <fieldset class="queue-record-fieldset" aria-describedby="<?= e($field_id('refill-helper')); ?>">
          <legend class="field-label mb-2">Refill</legend>
          <div class="queue-record-choices flex flex-col items-start gap-1">
            <?php foreach ($config['refills'] as $value => $label): ?>
              <?php component('forms/choice', [
                'id'    => $field_id('refill-' . $value),
                'type'  => 'radio',
                'name'  => 'refill',
                'value' => $value,
                'label' => $label,
              ]); ?>
            <?php endforeach; ?>
          </div>
          <p id="<?= e($field_id('refill-helper')); ?>" class="queue-record-helper mt-2 text-sm text-pretty color-muted">
            Only for Going Well.
            <?= $item['is_prescription'] ? 'Prescription refills need a check-in and doctor approval.' : ''; ?>
          </p>
        </fieldset>
      <?php endif; ?>

      <?php if ($is_doctor): ?>
        <?php component('forms/field', $review_field); ?>
      <?php endif; ?>
      <?php component('forms/field', $note_field); ?>
      <?php if ($is_doctor): ?>
        <?php component('forms/field', $summary_field); ?>
      <?php endif; ?>
    </form>
  <?php endif; ?>
</div>
