<?php

/**
 * Component: Assessment card
 * Purpose: One assessment in the Workflow Brief queue: who, who holds it, the question thread, the outcome.
 * Structure: Card as a flush wrapper only; the markup inside is this component's own.
 *            Body (p-4): gender avatar (thumbnail sm) beside patient name and ID with claiming doctor, case age, then the original question (muted)
 *            and patient replies, unlabelled in one quote (only when the case has a thread).
 *            Footer: reported changes with the health flags always listed below, and decision with its date
 *            (once decided), then Release (when item can_release) and the assessment action.
 *            Patient name (same destination as Review), Release and Review are subtle links that turn link blue
 *            while the card is hovered (group/row).
 * Data: item (assessment-item.php), token, action_url (queue POST target),
 *       release_id (optional unique dialog ID; renders Release and its confirm modal when item can_release).
 */
$item       = $item ?? [];
$token      = $token ?? '';
$action_url = $action_url ?? '';
$release_id = $release_id ?? '';
$record     = $item['record'];
$name       = $item['patient']['name'];
$renewal    = $item['renewal'] ?? '';
$changes    = $renewal === '' ? $item['changes'] : $renewal . ' : ' . $item['changes'];
$context    = trim($item['context'] ?? '');
$assignee   = $item['doctor'];

$avatar     = assessment_avatar($record, '40', 'assessment-card-avatar shrink-0');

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
$open_href     = $item['action'] === 'review' && ($item['reply_href'] ?? '') !== ''
  ? $item['reply_href'] : $item['review_href'];
// Text-link actions pull in (-my-1.5) so their 32px tap targets sit in one 20px text line; the solid Claim
// button keeps its normal box.
$actions_class = $item['action'] === 'claim' ? '' : ' -my-1.5';
$action        = [
  'item'         => $item,
  'token'        => $token,
  'action_url'   => $action_url,
  'action_color' => 'secondary',
  'link'         => true,
];
?>
<li class="assessment-card-item">
  <?php component('card', [
    // group/row: the patient name and assessment-action links turn blue on card hover through group-hover/row.
    'class'         => 'assessment-card group/row',
    'content_flush' => true,
    'content'       => static function () use (
      $name,
      $avatar,
      $open_href,
      $record,
      $assignee,
      $shows_age,
      $age_label,
      $age_heat,
      $question,
      $replies,
      $changes,
      $context,
      $flags,
      $decision,
      $decided_on,
      $shows_release,
      $release_id,
      $action,
      $actions_class
    ): void {
      ?>
      <div class="assessment-card-body p-4 pb-0">
        <div class="assessment-card-header flex items-start justify-between gap-4">
          <div class="assessment-card-identity flex items-center gap-3 min-w-0">
            <?php component('thumbnail', $avatar); ?>
            <div class="assessment-card-identity-text min-w-0">
              <h3 class="assessment-card-name text-base font-semibold color-strong truncate" title="<?= e($name); ?>">
                <a href="<?= e($open_href); ?>"
                  class="assessment-card-link link link-subtle group-hover/row:text-blue-700"><?= e($name); ?></a>
              </h3>
              <p class="assessment-card-meta text-xs color-muted truncate">
                <?= e($record['id']); ?><?php if ($assignee !== ''): ?>
                  · <span class="sr-only">Doctor: </span><?= e($assignee); ?>
                <?php endif; ?>
              </p>
            </div>
          </div>
          <?php if ($shows_age): ?>
            <?php component('dashboard/case-age', [
              'age'        => $age_label,
              'heat_level' => $age_heat,
              'inline'     => true,
            ]); ?>
          <?php endif; ?>
        </div>
        <?php if ($question !== ''): ?>
          <div class="assessment-card-thread mt-4 py-2 px-3 bg-slate-100 rounded-md">
            <div class="assessment-card-quote grid gap-1">
              <p class="assessment-card-question text-xs text-pretty color-muted">
                <span class="sr-only">Question: </span><?= e($question); ?>
              </p>
              <?php foreach ($replies as $reply): ?>
                <p class="assessment-card-reply text-base font-medium text-pretty color-strong">
                  <span class="sr-only">Patient reply: </span><?= e($reply); ?>
                </p>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endif; ?>
      </div>
      <div class="assessment-card-footer flex flex-wrap items-end justify-between gap-x-4 gap-y-3 px-4 pb-4 mt-4">
        <div class="assessment-card-outcome min-w-0">
          <p class="assessment-changes text-sm leading-5 text-pretty color-strong">
            <?= e($changes); ?><?php if ($context !== ''): ?>.
              <span class="assessment-context color-muted"><?= e($context); ?></span>
            <?php endif; ?>
          </p>
          <?php if ($flags !== []): ?>
            <ul class="assessment-flags my-1 pl-8 leading-6 list-[square] color-muted border-l border-slate-300"
              role="list">
              <?php foreach ($flags as $flag): ?>
                <li><?= e($flag); ?></li>
              <?php endforeach; ?>
            </ul>
          <?php endif; ?>
          <?php if ($decision !== ''): ?>
            <p class="assessment-card-decision mt-4 text-sm color-muted">
              <span class="sr-only">Decision: </span><?= e($decision); ?><?php if ($decided_on !== ''): ?>
                · <?= e($decided_on); ?>
              <?php endif; ?>
            </p>
          <?php endif; ?>
        </div>
        <div class="assessment-card-actions flex items-center gap-4<?= $actions_class; ?> ml-auto shrink-0">
          <?php if ($shows_release): ?>
            <button type="button" aria-controls="<?= e($release_id); ?>"
              aria-label="<?= e('Release assessment for ' . $name); ?>"
              class="assessment-card-release link link-subtle min-h-8 text-sm font-medium cursor-pointer
                group-hover/row:text-blue-700 js-component-modal-open">
              Release
            </button>
          <?php endif; ?>
          <?php component('dashboard/assessment-action', $action); ?>
        </div>
      </div>
      <?php
    },
  ]); ?>
  <?php if ($shows_release): ?>
    <?php component('dashboard/assessment-release', [
      'id'         => $release_id,
      'item'       => $item,
      'token'      => $token,
      'action_url' => $action_url,
    ]); ?>
  <?php endif; ?>
</li>
