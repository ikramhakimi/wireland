<?php

/**
 * Component: Follow-up card
 * Purpose: Show who needs follow-up, the due date or outcome, and the available actions.
 * Structure: Patient and avatar, due case age and date (right-aligned), product with order link and source assessment (prescription items), badges,
 *            optional handover preview, drawer and contact actions.
 * Data: item from includes/follow-up-item.php.
 */
$record        = $item['record'];
$name          = $item['patient']['name'];
$avatar        = patient_avatar($item['patient']['sex'] ?? '', '40', 'card-patient-avatar shrink-0');
$is_open       = $record['outcome'] === '';
$action_label  = $is_open ? ($item['is_request'] ? 'Review Refill' : 'Record') : 'View';
$is_renewal    = $item['renewal_href'] !== '';
$contact_href  = $is_open && !$item['is_request'] ? $item['whatsapp_href']
  : ($is_renewal ? $item['renewal_href'] : $item['refill_href']);
$contact_label = $is_open ? 'WhatsApp' : ($is_renewal ? 'Send Renewal Link' : 'Send Refill Link');
$drawer_button = [
  'label'         => $action_label,
  'element'       => 'button',
  'size'          => 'small',
  'color'         => $is_open ? 'primary' : 'default',
  'aria_label'    => $action_label . ' for ' . $name . ' (' . $record['id'] . ')',
  'aria_controls' => $item['drawer_id'],
  'js_hook'       => 'js-component-drawer-open',
];
?>
<li class="follow-up-card-item">
  <?php component('card', [
    'class'         => 'card-follow-up',
    'content_flush' => true,
    'content'       => static function () use (
      $item,
      $record,
      $name,
      $avatar,
      $is_open,
      $contact_href,
      $contact_label,
      $drawer_button
    ): void {
      ?>
      <div class="card-body grid gap-3 p-4">
        <header class="card-summary flex flex-wrap items-start justify-between gap-2">
          <div class="card-patient flex items-center gap-3 min-w-0">
            <?php component('thumbnail', $avatar); ?>
            <div class="card-patient-info min-w-0">
              <h3 class="card-patient-name text-base font-semibold color-strong wrap-anywhere">
                <?php if ($item['patient_href'] !== ''): ?>
                  <a href="<?= e($item['patient_href']); ?>"
                    class="card-patient-link hover:underline focus-visible:outline-2 focus-visible:outline-blue-800">
                    <?= e($name); ?>
                  </a>
                <?php else: ?>
                  <?= e($name); ?>
                <?php endif; ?>
              </h3>
              <p class="card-patient-meta text-xs color-muted">
                <?= e($record['id']); ?> · <?= e($record['patient_id']); ?>
              </p>
            </div>
          </div>
          <div class="card-status">
            <?php if ($is_open): ?>
              <div class="card-due grid justify-items-end gap-1 text-right">
                <?php component('dashboard/case-age', [
                  'age'        => $item['due_age'],
                  'heat_level' => $item['due_heat'],
                  'inline'     => true,
                  'sr_suffix'  => $item['due_age_sr'],
                ]); ?>
                <p class="card-date text-xs color-muted">
                  <time datetime="<?= e($record['due']); ?>"><?= e($item['due_label']); ?></time>
                </p>
              </div>
            <?php else: ?>
              <?php component('badge', $item['outcome']); ?>
              <p class="card-date mt-1 text-xs color-muted">
                <?= e(follow_up_label_date($record['done_on'])); ?>
                <?= $item['refill'] !== '' ? '· ' . e($item['refill']) : ''; ?>
              </p>
            <?php endif; ?>
          </div>
        </header>

        <div class="card-details">
          <p class="card-product text-sm color-strong"><?= e($item['product']['name']); ?></p>
          <p class="card-order mt-1 text-xs color-muted">
            <a href="<?= e($item['order_href']); ?>"
              class="card-order-link underline decoration-slate-300 underline-offset-4
                hover:decoration-current focus-visible:outline-2 focus-visible:outline-offset-2
                focus-visible:outline-blue-800"><?= e($record['order_id']); ?></a> ·
            Order <?= e($record['cycle']); ?> · Delivered <?= e(follow_up_label_date($record['delivered'])); ?>
          </p>
          <?php if ($item['source_rx'] !== null): ?>
            <p class="card-assessment mt-1 text-xs color-muted">
              <a href="<?= e($item['source_rx']['href']); ?>"
                class="card-assessment-link underline decoration-slate-300 underline-offset-4
                  hover:decoration-current focus-visible:outline-2 focus-visible:outline-offset-2
                  focus-visible:outline-blue-800">Assessment <?= e($item['source_rx']['assessment_id']); ?></a>
            </p>
          <?php endif; ?>
        </div>

        <?php if ($item['handover_note'] !== ''): ?>
          <div class="card-note px-4 py-3 rounded-md bg-slate-100">
            <p class="card-note-label text-xs color-muted"><?= e(rtrim($item['handover_label'], ':')); ?></p>
            <p class="card-note-text line-clamp-2 mt-1 text-sm whitespace-pre-line color-strong"><?= e(
              trim($item['handover_note']),
            ); ?></p>
          </div>
        <?php endif; ?>

        <div class="card-footer flex flex-wrap items-center justify-between gap-3">
          <div class="card-badges flex flex-wrap gap-1">
            <?php component('badge', $item['team']); ?>
            <?php if ($record['attempt'] > 1): ?>
              <?php component('badge', ['label' => 'Attempt ' . $record['attempt'] . ' of ' . $item['max_attempts']]); ?>
            <?php endif; ?>
            <?php if ($item['is_self']): ?>
              <?php component('badge', ['label' => 'Self Check-in', 'tone' => 'info']); ?>
            <?php endif; ?>
            <?php if ($item['is_prescription']): ?>
              <?php component('badge', ['label' => 'Prescription']); ?>
            <?php endif; ?>
            <?php if ($item['approval'] !== []): ?>
              <?php component('badge', $item['approval']); ?>
            <?php endif; ?>
          </div>
          <div class="card-controls flex flex-wrap items-center gap-2 ml-auto">
            <?php if ($contact_href !== ''): ?>
              <?php component('button', [
                'label'         => $contact_label,
                'href'          => $contact_href,
                'size'          => 'small',
                'color'         => 'default',
                'icon'          => 'whatsapp-line',
                'icon_position' => 'start',
                'aria_label'    => $contact_label . ' for ' . $name,
              ]); ?>
            <?php endif; ?>
            <?php component('dashboard/follow-up-refill-order', ['item' => $item]); ?>
            <?php component('button', $drawer_button); ?>
          </div>
        </div>
      </div>
      <?php
    },
  ]); ?>
</li>
