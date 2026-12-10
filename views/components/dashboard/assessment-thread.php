<?php

/**
 * Component: Assessment thread
 * Purpose: The doctor's questions on one assessment and the patient's replies, oldest first, as a chat.
 * Structure: Ordered list of messages. Each round is the doctor's message on the right (dark bubbles, one per
 *            question, the answers it is about as badges above), then the patient's reply on the left (light
 *            bubble with avatar) or a dashed "No reply yet" bubble. Mirrors account/doctor-thread from the
 *            doctor's side.
 * Data: thread (list of question, items (about, text, photo), about (question IDs), asked_on, reply, reply_photos,
 *       replied_on), doctor_name, patient_name (default 'Patient'),
 *       answers (question ID => short, value; the answers a question is about show as badges),
 *       reply_anchor (optional id for the latest reply, the target of a "Read reply" link).
 */
$thread       = $thread ?? [];
$doctor_name  = $doctor_name ?? '';
$patient_name = ($patient_name ?? '') !== '' ? $patient_name : 'Patient';
$answers      = $answers ?? [];
$reply_anchor = $reply_anchor ?? '';

// Latest round with a reply; its reply message carries reply_anchor.
$latest_reply = null;
foreach ($thread as $index => $entry) {
  if ($entry['reply'] !== '') {
    $latest_reply = $index;
  }
}

// Questions in one round. Rounds saved before items existed have one question; about may be one ID or a list.
$round_items = static fn (array $entry): array => $entry['items'] ?? [[
  'about' => (array) ($entry['about'] ?? []),
  'text'  => $entry['question'],
]];

if ($thread === []) {
  return;
}
?>
<ol class="assessment-thread grid gap-5" role="list">
  <?php foreach ($thread as $index => $entry): ?>
    <li class="assessment-thread-message assessment-thread-message-doctor flex justify-end">
      <div class="assessment-thread-content flex flex-col items-end min-w-0 max-w-lg">
        <p class="assessment-thread-meta text-xs color-muted">
          <span class="font-medium color-strong"><?= e($doctor_name !== '' ? $doctor_name : 'Doctor'); ?></span>
          · <?= e(assessment_label_date($entry['asked_on'])); ?>
        </p>
        <?php foreach ($round_items($entry) as $item): ?>
          <?php
          $abouts = array_values(array_filter(
            (array) ($item['about'] ?? []),
            static fn ($id): bool => isset($answers[$id]),
          ));
          ?>
          <?php if ($abouts !== []): ?>
            <ul class="assessment-thread-abouts flex flex-wrap justify-end gap-1 mt-2" role="list" aria-label="About">
              <?php foreach ($abouts as $about_id): ?>
                <li>
                  <?php component('badge', [
                    'label' => $answers[$about_id]['short'] . ' · ' . $answers[$about_id]['value'],
                  ]); ?>
                </li>
              <?php endforeach; ?>
            </ul>
          <?php endif; ?>
          <p class="assessment-thread-bubble mt-1 px-4 py-3 rounded-2xl rounded-tr-sm bg-tone-800 text-base
            text-pretty whitespace-pre-line color-invert-strong"><?= e($item['text']); ?></p>
          <?php if (!empty($item['photo'])): ?>
            <p class="assessment-thread-photo flex items-center gap-1 mt-1 text-xs color-muted">
              <?php svg('image-line', 'size-3.5'); ?>
              Photo requested
            </p>
          <?php endif; ?>
        <?php endforeach; ?>
      </div>
    </li>
    <?php // The anchor sits on the reply, so "Read reply" lands on the patient's words. ?>
    <li<?= $reply_anchor !== '' && $index === $latest_reply ? ' id="' . e($reply_anchor) . '"' : ''; ?>
      class="assessment-thread-message assessment-thread-message-patient scroll-mt-6 flex gap-3">
      <?php component('thumbnail', ['type' => 'avatar', 'size' => '32', 'class' => 'assessment-thread-avatar shrink-0']); ?>
      <div class="assessment-thread-content flex flex-col items-start min-w-0 max-w-lg">
        <?php if ($entry['reply'] !== ''): ?>
          <p class="assessment-thread-meta text-xs color-muted">
            <span class="font-medium color-strong"><?= e($patient_name); ?></span>
            · <?= e(assessment_label_date($entry['replied_on'])); ?>
          </p>
          <p class="assessment-thread-bubble mt-1 px-4 py-3 rounded-2xl rounded-tl-sm bg-tone-100 text-base
            text-pretty whitespace-pre-line color-strong"><?= e($entry['reply']); ?></p>
          <?php if (($entry['reply_photos'] ?? 0) > 0): ?>
            <p class="assessment-thread-photos flex items-center gap-1 mt-1 text-xs color-muted">
              <?php svg('image-line', 'size-3.5'); ?>
              <?= e($entry['reply_photos'] . ($entry['reply_photos'] === 1 ? ' photo' : ' photos')); ?> attached
              (not stored in the demo)
            </p>
          <?php endif; ?>
        <?php else: ?>
          <p class="assessment-thread-meta text-xs color-muted">
            <span class="font-medium color-strong"><?= e($patient_name); ?></span>
          </p>
          <p class="assessment-thread-pending mt-1 px-4 py-3 rounded-2xl rounded-tl-sm border border-dashed
            border-tone-300 text-base color-muted">No reply yet.</p>
        <?php endif; ?>
      </div>
    </li>
  <?php endforeach; ?>
</ol>
