<?php

/**
 * Component: Queue card
 * Purpose: Share the patient card layout across assessment and follow-up queues.
 * Structure: List item with a card, patient heading, optional status, details, and a metadata/action footer.
 * Data: layout (assessment or follow-up), item from the queue formatter, and optional assessment
 *       token, action_url, and release_id. For standalone examples, pass patient_name, patient_sex, patient_href, record_id,
 *       case_age or outcome (component props), details, metadata, actions, and optional after_card (callbacks).
 *       The metadata callback renders any content after the record ID, including its separator.
 */
$is_assessment = $layout === 'assessment';

if (isset($item)) {
  $record       = $item['record'];
  $record_id    = $record['id'];
  $patient_name = $item['patient']['name'];

  if ($is_assessment) {
    $token       = $token ?? '';
    $action_url  = $action_url ?? '';
    $release_id  = $release_id ?? '';
    $renewal     = $item['renewal'] ?? '';
    $changes     = $renewal === '' ? $item['changes'] : $renewal . ' : ' . $item['changes'];
    $context     = trim($item['context'] ?? '');
    $assignee    = $item['doctor'];
    $patient_sex = $record['answers']['sex'] ?? '';

    // Waiting age: since submission for open cases, since the doctor's question for cases awaiting the patient.
    $is_awaiting = $record['status'] === 'awaiting';
    $age_label   = $is_awaiting ? ($item['asked_age'] ?? '') : $item['age'];
    $age_heat    = $is_awaiting ? ($item['asked_heat'] ?? '') : $item['heat'];
    $shows_age   = $age_label !== '' && in_array($record['status'], ['new', 'in_review', 'awaiting'], true);

    // Decision: the reviewed plan or Not Suitable; '' while undecided, so the line is left out.
    $decision = $item['decision'] ?? '';
    if ($decision === '' && $record['status'] === 'not_suitable') {
      $decision = $item['status']['label'];
    }
    // Decision date for decided cases, e.g. "Decided 27 Nov 2026" (item date_label and date_value).
    $decided_on = $decision !== '' ? $item['date_label'] . ' ' . $item['date_value'] : '';

    $thread   = $record['thread'] ?? [];
    $question = $thread[0]['question'] ?? '';
    $replies  = array_values(array_filter(array_column($thread, 'reply'), static fn ($reply): bool => $reply !== ''));

    $flags         = $item['flags'];
    $shows_release = $release_id !== '' && !empty($item['can_release']);
    // Patient name opens the same page as Review (the latest reply when there is one), else the assessment.
    $patient_href  = $item['action'] === 'review' && ($item['reply_href'] ?? '') !== ''
      ? $item['reply_href'] : $item['review_href'];
    $action        = [
      'item'         => $item,
      'token'        => $token,
      'action_url'   => $action_url,
      'link'         => true,
      'subtle'       => false,
    ];
    $case_age      = $shows_age ? ['age' => $age_label, 'heat_level' => $age_heat] : [];

    $details  = static function () use ($question, $replies, $changes, $context, $flags, $decision, $decided_on): void {
      component('dashboard/queue-thread', ['question' => $question, 'replies' => $replies]);
      ?>
      <div class="queue-details mt-2 min-w-0">
        <p class="queue-changes text-base leading-5 text-pretty color-strong">
          <?= e($changes); ?><?php if ($context !== ''): ?>.
            <span class="queue-context color-muted"><?= e($context); ?></span>
          <?php endif; ?>
        </p>
        <?php if ($flags !== []): ?>
          <ul class="queue-flags my-1 pl-8 leading-6 list-[square] color-muted border-l border-tone-300"
            role="list">
            <?php foreach ($flags as $flag): ?>
              <li><?= e($flag); ?></li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
        <?php if ($decision !== ''): ?>
          <p class="queue-decision mt-4 text-base color-muted">
            <span class="sr-only">Decision: </span><?= e($decision); ?><?php if ($decided_on !== ''): ?>
              · <?= e($decided_on); ?>
            <?php endif; ?>
          </p>
        <?php endif; ?>
      </div>
      <?php
    };
    $metadata = static function () use ($assignee): void {
      if ($assignee !== ''):
        ?>
        · <span class="sr-only">Doctor: </span><?= e($assignee); ?>
        <?php
      endif;
    };
    $actions  = static function () use ($shows_release, $release_id, $patient_name, $action): void {
      if ($shows_release):
        ?>
        <button type="button" aria-controls="<?= e($release_id); ?>"
          aria-label="<?= e('Release assessment for ' . $patient_name); ?>"
          class="queue-action-release link text-base font-medium js-component-modal-open">
          Release
        </button>
        <?php
      endif;
      component('dashboard/queue-action', $action);
    };
    $after_card = $shows_release ? static function () use ($release_id, $item, $token, $action_url): void {
      component('dashboard/assessment-release', [
        'id'         => $release_id,
        'item'       => $item,
        'token'      => $token,
        'action_url' => $action_url,
      ]);
    } : null;
  } else {
    $is_open       = $record['outcome'] === '';
    $action_label  = $is_open ? ($item['is_request'] ? 'Review Refill' : 'Record') : 'View';
    $is_renewal    = $item['renewal_href'] !== '';
    $contact_href  = $is_open && !$item['is_request'] ? $item['whatsapp_href']
      : ($is_renewal ? $item['renewal_href'] : $item['refill_href']);
    $contact_label = $is_open ? 'WhatsApp' : ($is_renewal ? 'Send Renewal Link' : 'Send Refill Link');
    $drawer_aria   = $action_label . ' for ' . $patient_name . ' (' . $record['id'] . ')';
    $case_age      = $is_open ? [
      'age'        => $item['due_age'],
      'heat_level' => $item['due_heat'],
      'sr_suffix'  => $item['due_age_sr'],
    ] : [];
    $patient_sex   = $item['patient']['sex'] ?? '';
    $patient_href  = $item['patient_href'];
    $outcome       = $is_open ? [] : $item['outcome'];

    $details  = static function () use ($item, $record): void {
      ?>
      <div class="queue-details">
        <div class="queue-product flex items-start gap-3">
          <div class="queue-product-thumbnail size-10 bg-tone-200 rounded-md"></div>
          <div class="queue-product-details">
            <p class="queue-product-name text-base color-strong"><?= e($item['product']['name']); ?></p>
            <p class="queue-product-order mt-0.5 text-xs color-muted">
              <a href="<?= e($item['order_href']); ?>"
                class="queue-order-link underline decoration-tone-300 underline-offset-4
                  hover:decoration-current focus-visible:outline-2 focus-visible:outline-offset-2
                  focus-visible:outline-blue-800"><?= e($record['order_id']); ?></a> ·
              Order <?= e($record['cycle']); ?> · Delivered <?= e(follow_up_label_date($record['delivered'])); ?>
            </p>
          </div>
        </div>
        <?php if ($item['source_rx'] !== null): ?>
          <p class="queue-source mt-1 text-xs color-muted">
            <a href="<?= e($item['source_rx']['href']); ?>"
              class="queue-source-link underline decoration-tone-300 underline-offset-4
                hover:decoration-current focus-visible:outline-2 focus-visible:outline-offset-2
                focus-visible:outline-blue-800">Assessment <?= e($item['source_rx']['assessment_id']); ?></a>
          </p>
        <?php endif; ?>
      </div>

      <div class="queue-badges flex flex-wrap gap-1">
        <?php component('badge', $item['team'] + ['radius' => 'md']); ?>
        <?php if ($record['attempt'] > 1): ?>
          <?php component('badge', [
            'label'  => 'Attempt ' . $record['attempt'] . ' of ' . $item['max_attempts'],
            'tone'   => $record['attempt'] >= $item['max_attempts'] ? 'attention' : 'neutral',
            'radius' => 'md',
          ]); ?>
        <?php endif; ?>
        <?php if ($item['is_self']): ?>
          <?php component('badge', ['label' => 'Self Check-in', 'radius' => 'md']); ?>
        <?php endif; ?>
        <?php if ($item['is_prescription']): ?>
          <?php component('badge', ['label' => 'Prescription', 'radius' => 'md']); ?>
        <?php endif; ?>
        <?php if ($item['approval'] !== []): ?>
          <?php component('badge', $item['approval']); ?>
        <?php endif; ?>
      </div>
      <?php
      component('dashboard/queue-note', [
        'label' => $item['handover_label'],
        'note'  => $item['handover_note'],
      ]);
    };
    $metadata = static function () use ($record): void {
      ?>
      · <?= e($record['patient_id']); ?>
      <?php
    };
    $actions = static function () use (
      $item,
      $contact_href,
      $contact_label,
      $action_label,
      $drawer_aria,
      $patient_name
    ): void {
      if ($contact_href !== ''):
        ?>
        <a href="<?= e($contact_href); ?>" aria-label="<?= e($contact_label . ' for ' . $patient_name); ?>"
          class="queue-contact link text-base font-medium"><?= e($contact_label); ?></a>
        <?php
      endif;
      component('dashboard/queue-refill-order', ['item' => $item]);
      ?>
      <button type="button" aria-controls="<?= e($item['drawer_id']); ?>" aria-label="<?= e($drawer_aria); ?>"
        class="queue-drawer-open link text-base font-medium js-component-drawer-open"><?= e($action_label); ?></button>
      <?php
    };
  }
}

$item_class    = $is_assessment ? 'queue-entry min-w-0' : 'queue-entry';
$card_class    = $is_assessment ? 'queue-card group/row' : 'queue-card';
$layout_class  = $is_assessment ? 'p-4' : 'grid gap-3 p-4';
$header_class  = $is_assessment ? 'gap-3' : 'flex-wrap gap-2';
$name_class    = $is_assessment ? 'leading-6 truncate' : 'wrap-anywhere';
$link_class    = $is_assessment ? 'link link-subtle group-hover/row:text-blue-700'
  : 'hover:underline focus-visible:outline-2 focus-visible:outline-blue-800';
$status_class  = $is_assessment ? 'shrink-0' : '';
$footer_class  = $is_assessment ? 'gap-x-4 gap-y-3 pt-4' : 'gap-3';
$meta_class    = $is_assessment ? 'truncate' : '';
$actions_class = $is_assessment ? 'shrink-0' : 'flex-wrap';
$patient_href  = $patient_href ?? '';
$case_age      = $case_age ?? [];
$outcome       = $outcome ?? [];
$after_card    = $after_card ?? null;

$avatar       = patient_avatar($patient_sex ?? '', '24');
$avatar_icon  = $avatar['icon'] ?? 'user-line';
$avatar_class = 'queue-patient-icon size-4 shrink-0 ' . ($avatar['icon_class'] ?? 'color-muted');
?>
<li class="<?= e($item_class); ?>">
  <?php component('card', [
    'class'        => $card_class,
    'content_wrap' => false,
    'content'      => static function () use (
      $is_assessment,
      $layout_class,
      $header_class,
      $name_class,
      $link_class,
      $status_class,
      $footer_class,
      $meta_class,
      $actions_class,
      $patient_name,
      $patient_href,
      $avatar_icon,
      $avatar_class,
      $case_age,
      $outcome,
      $record_id,
      $details,
      $metadata,
      $actions
    ): void {
      ?>
      <div class="queue-layout <?= e($layout_class); ?>">
        <header class="queue-header flex items-start justify-between <?= e($header_class); ?>">
          <div class="queue-patient flex items-center gap-2 min-w-0">
            <?php svg($avatar_icon, $avatar_class); ?>
            <h3 class="queue-patient-name min-w-0 text-lg font-semibold color-strong <?= e($name_class); ?>"
              <?php if ($is_assessment): ?>title="<?= e($patient_name); ?>"<?php endif; ?>>
              <?php if ($patient_href !== ''): ?>
                <a href="<?= e($patient_href); ?>"
                  class="queue-title-link <?= e($link_class); ?>"><?= e($patient_name); ?></a>
              <?php else: ?>
                <?= e($patient_name); ?>
              <?php endif; ?>
            </h3>
          </div>
          <?php if ($case_age !== [] || $outcome !== []): ?>
            <div class="queue-status <?= e($status_class); ?>">
              <?php if ($case_age !== []): ?>
                <?php component('dashboard/queue-age', $case_age + ['inline' => true]); ?>
              <?php else: ?>
                <?php component('badge', $outcome); ?>
              <?php endif; ?>
            </div>
          <?php endif; ?>
        </header>
        <?php $details(); ?>
        <footer class="queue-footer flex flex-wrap items-center justify-between <?= e($footer_class); ?>">
          <p class="queue-meta min-w-0 text-xs color-muted <?= e($meta_class); ?>">
            <?= e($record_id); ?><?php $metadata(); ?>
          </p>
          <div class="queue-actions flex items-center gap-4 ml-auto <?= e($actions_class); ?>">
            <?php $actions(); ?>
          </div>
        </footer>
      </div>
      <?php
    },
  ]); ?>
  <?php if ($after_card !== null): ?>
    <?php $after_card(); ?>
  <?php endif; ?>
</li>
