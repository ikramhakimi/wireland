<?php

/**
 * Component: Assessment check-ins
 * Purpose: The patient's self check-ins (from /account/treatment/checkin), so staff can see how earlier
 *          treatment went and what the doctor decided about it.
 * Structure: List, newest first: product, order and date, outcome and refill badges, then the answers
 *            (one line per question, as saved in the follow-up note). When the check-in opened a doctor record
 *            (refill request or clinical review), a footer below a divider: its state or decision badge and
 *            meta, and an optional action. Empty text when
 *            there are none.
 * Data: checkins (list of product, order, date, outcome (badge config), refill, lines, and optional
 *       decision (badge, text) and action (button config)).
 *       Built by follow_up_checkins() in includes/follow-ups-state.php; used on the assessment review (which adds
 *       action) and the patient record (views/pages/dashboard/patient.php, read only).
 */
$checkins = $checkins ?? [];
?>
<?php if ($checkins === []): ?>
  <p class="assessment-checkins-empty text-sm text-pretty color-muted">
    No check-ins yet. They show here after the patient checks in from their account.
  </p>
<?php else: ?>
  <ol class="assessment-checkins grid gap-4" role="list">
    <?php foreach ($checkins as $checkin): ?>
      <?php
      $decision = $checkin['decision'] ?? [];
      $action   = $checkin['action'] ?? [];
      ?>
      <li class="assessment-checkin p-4 rounded-lg bg-gray-50">
        <div class="assessment-checkin-header flex flex-wrap items-start justify-between gap-2">
          <div class="assessment-checkin-heading min-w-0">
            <h4 class="assessment-checkin-product text-sm font-medium color-strong"><?= e($checkin['product']); ?></h4>
            <p class="assessment-checkin-meta mt-1 text-xs color-muted">
              <?= e($checkin['order']); ?> · <?= e($checkin['date']); ?>
            </p>
          </div>
          <div class="assessment-checkin-badges flex flex-wrap gap-1">
            <?php component('badge', $checkin['outcome']); ?>
            <?php if ($checkin['refill'] !== ''): ?>
              <?php component('badge', ['label' => $checkin['refill']]); ?>
            <?php endif; ?>
          </div>
        </div>
        <ul class="assessment-checkin-answers grid gap-1 mt-3" role="list">
          <?php foreach ($checkin['lines'] as $line): ?>
            <li class="assessment-checkin-answer text-sm text-pretty color-default"><?= e($line); ?></li>
          <?php endforeach; ?>
        </ul>
        <?php if ($decision !== [] || $action !== []): ?>
          <div class="assessment-checkin-decision flex flex-wrap items-center justify-between gap-2 mt-4 pt-4 border-t
            border-gray-200">
            <?php if ($decision !== []): ?>
              <div class="assessment-checkin-decision-details flex flex-wrap items-center gap-2 min-w-0">
                <?php component('badge', $decision['badge']); ?>
                <?php if ($decision['text'] !== ''): ?>
                  <p class="assessment-checkin-decision-text text-xs color-muted"><?= e($decision['text']); ?></p>
                <?php endif; ?>
              </div>
            <?php endif; ?>
            <?php if ($action !== []): ?>
              <?php component('button', $action); ?>
            <?php endif; ?>
          </div>
        <?php endif; ?>
      </li>
    <?php endforeach; ?>
  </ol>
<?php endif; ?>
