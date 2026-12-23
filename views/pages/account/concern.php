<?php

/**
 * Page: Concern check-in
 * Purpose: The client tells their doctor about a new worry (side effects, worse shedding, no progress) at any
 *          time after their assessment has a decision. It reopens their assessment as a Concern round in the
 *          doctor's Open queue, or joins the round already open.
 * Structure: Quiz focus header; photo step (at least 2); check-in question steps (includes/checkin-data.php); the
 *            last step adds an optional note and posts the form (assets/js/assessment-quiz.js with
 *            config.submit), photos included. Unavailable state before the first decision, or while a Concern is
 *            already with the doctor.
 * Data: includes/assessments-state.php (concern: can_start, is_open, error; handles the concern_submit POST),
 *       the live /account client only. Flow: docs/flow-assessment.md → Target model.
 */

$page_title       = 'Tell Your Doctor | RR HairClinic';
$page_description = 'Share a new concern about your hair treatment with your doctor.';
$page_current     = 'account';

$assessments = require __DIR__ . '/../../../includes/assessments-state.php';
require __DIR__ . '/../../../includes/checkin-data.php';

$concern       = $assessments['concern'];
$exit_href     = asset_url('account');
$questions     = $checkin_questions;
$last_question = end($checkin_questions)['id'];
$steps_total   = count($questions) + 1;

$concern_config = [
  'storageKey' => 'rr-hair-concern',
  'total'      => $steps_total,
  'routes'     => ['account' => $exit_href, 'exit' => $exit_href],
  'submit'     => true,
];
$concern_header = [
  'back_href'     => $exit_href,
  'step_label'    => 'Step 1 of ' . $steps_total,
  'percent'       => 0,
  'whatsapp_href' => 'https://wa.me/601116741858?text='
    . rawurlencode('Hi RR HairClinic, I have a question about my hair treatment.'),
  'exit_href'     => $exit_href,
  'exit_label'    => 'Exit',
];
$continue_button = [
  'element' => 'button',
  'size'    => 'large',
  'color'   => 'primary',
  'class'   => 'quiz-next w-full',
  'js_hook' => 'js-quiz-next',
];
$note_field = [
  'id'        => 'concern-client-note',
  'name'      => 'client_note',
  'label'     => 'Anything else your doctor should know? (optional)',
  'type'      => 'textarea',
  'rows'      => 4,
  'maxlength' => $assessments['config']['rules']['text_max'],
  'helper'    => 'For example, when it started or what you’ve changed.',
];
$unavailable_state = [
  'id'      => 'concern-unavailable-title',
  'title'   => $concern['is_open'] ? 'Your concern is with our doctor' : 'Your doctor hasn’t reviewed you yet',
  'text'    => $concern['is_open']
    ? 'We’ll message you on WhatsApp once your doctor has reviewed it, usually within 24 hours.'
    : 'You can share a concern once your doctor has reviewed your assessment. Until then, message us on WhatsApp.',
  'icon'    => $concern['is_open'] ? 'time-line' : 'dossier-line',
  'actions' => [[
    'label' => 'Back to My Account',
    'href'  => $exit_href,
    'size'  => 'large',
    'color' => 'primary',
    'class' => 'concern-unavailable-back w-full sm:w-auto',
  ]],
  'class'   => 'concern-unavailable w-full max-w-lg mx-auto',
];
?>
<?php if (!$concern['can_start']): ?>
  <div class="quiz concern flex flex-col min-h-dvh bg-surface-muted">
    <?php component('navbar-quiz', array_merge($concern_header, ['step_label' => ''])); ?>
    <div class="quiz-body flex-1 px-4 pt-6 pb-16 sm:pt-12">
      <?php component('empty-state', $unavailable_state); ?>
    </div>
  </div>
  <?php return; ?>
<?php endif; ?>
<div class="quiz concern flex flex-col min-h-dvh bg-surface-muted js-component-quiz" data-quiz-page="quiz"
  data-quiz-config="<?= e(json_encode($concern_config)); ?>">
  <?php component('navbar-quiz', $concern_header); ?>

  <div class="quiz-body flex-1 px-4 pt-6 pb-16 sm:pt-12">
    <form action="<?= e($concern['url']); ?>" method="post" enctype="multipart/form-data"
      class="quiz-form w-full max-w-lg mx-auto js-quiz-form" novalidate>
      <input type="hidden" name="token" value="<?= e($assessments['token']); ?>">
      <input type="hidden" name="action" value="concern_submit">

      <?php if ($concern['error'] !== ''): ?>
        <?php component('alert', [
          'tone'  => 'negative',
          'title' => $concern['error'],
          'role'  => 'alert',
          'class' => 'concern-error mb-8',
        ]); ?>
      <?php endif; ?>

      <fieldset class="quiz-step js-quiz-step" data-question="photos" data-type="photos" data-required="true"
        data-min="<?= e($checkin_photo_min); ?>" aria-describedby="concern-photos-help">
        <legend class="quiz-step-title text-title-md font-semibold text-pretty color-strong" tabindex="-1">
          What’s worrying you?
        </legend>
        <p id="concern-photos-help" class="quiz-step-help mt-2 leading-normal text-pretty color-muted">
          Start with at least <?= e($checkin_photo_min); ?> photos of your scalp, from the same angles as before,
          so your doctor can compare them. Then a few short questions.
        </p>

        <div class="checkin-photos grid gap-3 mt-8">
          <?php foreach ($checkin_photos as $photo_key => $photo): ?>
            <?php $photo_id = 'concern-photo-' . $photo_key; ?>
            <label for="<?= e($photo_id); ?>"
              class="checkin-photo quiz-option group flex items-center gap-4 min-h-20 p-3 pr-5 rounded-surface border
                border-line bg-surface cursor-pointer transition-colors
                hover:border-line-strong hover:bg-surface-subtle
                has-[[data-filled]]:border-line-inverse
                has-focus-visible:outline-2 has-focus-visible:outline-offset-2 has-focus-visible:outline-focus">
              <input id="<?= e($photo_id); ?>" type="file" accept="image/*" name="<?= e($photo_key); ?>"
                class="checkin-photo-control sr-only js-quiz-input">
              <span class="checkin-photo-thumb relative shrink-0 flex-center size-14 rounded-panel overflow-hidden
                bg-surface-muted color-muted" aria-hidden="true">
                <?php svg('image-add-line', 'size-6'); ?>
                <img class="absolute inset-0 size-full object-cover js-quiz-photo-preview" alt="" hidden>
              </span>
              <span class="checkin-photo-text grid gap-0.5 min-w-0">
                <span class="font-medium color-strong"><?= e($photo['label']); ?></span>
                <span class="text-pretty leading-normal color-muted"><?= e($photo['hint']); ?></span>
              </span>
              <span class="checkin-photo-status shrink-0 flex-center size-6 ml-auto
                rounded-control border border-line-strong bg-surface text-white transition-colors
                group-has-[[data-filled]]:border-line-inverse group-has-[[data-filled]]:bg-surface-inverse"
                aria-hidden="true">
                <?php svg('check-line', 'size-4 opacity-0 group-has-[[data-filled]]:opacity-100'); ?>
              </span>
            </label>
          <?php endforeach; ?>
        </div>

        <p class="checkin-photos-note mt-4 leading-normal text-pretty color-muted">
          Only your doctor sees your photos.
        </p>
        <div class="quiz-step-actions mt-10">
          <?php component('button', array_merge($continue_button, ['label' => 'Continue', 'disabled' => true])); ?>
        </div>
      </fieldset>

      <?php foreach ($questions as $question): ?>
        <?php
        $is_multiple  = $question['type'] === 'multiple';
        $exclusive    = $question['exclusive'] ?? [];
        $question_id  = 'concern-question-' . $question['id'];
        $control_type = $is_multiple ? 'checkbox' : 'radio';
        $input_name   = $question['id'] . ($is_multiple ? '[]' : '');
        ?>
        <fieldset class="quiz-step js-quiz-step" data-question="<?= e($question['id']); ?>"
          data-type="<?= e($question['type']); ?>" data-required="<?= $question['required'] ? 'true' : 'false'; ?>"
          <?php if ($question['helper'] !== ''): ?>aria-describedby="<?= e($question_id); ?>-help"<?php endif; ?>
          hidden>
          <legend class="quiz-step-title text-title-md font-semibold text-pretty color-strong" tabindex="-1">
            <?= e($question['title']); ?>
          </legend>
          <?php if ($question['helper'] !== ''): ?>
            <p id="<?= e($question_id); ?>-help" class="quiz-step-help mt-2 color-muted">
              <?= e($question['helper']); ?>
            </p>
          <?php endif; ?>

          <div class="quiz-options flex flex-col gap-3 mt-8">
            <?php foreach ($question['options'] as $option): ?>
              <?php $option_id = $question_id . '-' . $option['value']; ?>
              <label for="<?= e($option_id); ?>"
                class="quiz-option group flex items-center justify-between gap-4 min-h-16 px-5 py-4 font-medium
                  rounded-surface border border-line bg-surface color-strong cursor-pointer transition-colors
                  hover:border-line-strong hover:bg-surface-subtle
                  has-checked:border-line-inverse has-checked:bg-surface-subtle
                  has-focus-visible:outline-2 has-focus-visible:outline-offset-2 has-focus-visible:outline-focus">
                <input id="<?= e($option_id); ?>" type="<?= $control_type; ?>" name="<?= e($input_name); ?>"
                  value="<?= e($option['value']); ?>" class="quiz-option-control sr-only js-quiz-input"
                  <?php if (in_array($option['value'], $exclusive, true)): ?>data-exclusive="true"<?php endif; ?>>
                <span class="quiz-option-label"><?= e($option['label']); ?></span>
                <?php if ($is_multiple): ?>
                  <span class="quiz-option-box shrink-0 flex-center size-6 rounded-control border border-line-strong
                    bg-surface text-white transition-colors
                    group-has-checked:border-line-inverse group-has-checked:bg-surface-inverse" aria-hidden="true">
                    <?php svg('check-line', 'size-4 opacity-0 group-has-checked:opacity-100'); ?>
                  </span>
                <?php else: ?>
                  <?php svg('arrow-right-s-line', 'quiz-option-icon shrink-0 size-5 color-muted'); ?>
                <?php endif; ?>
              </label>
            <?php endforeach; ?>
          </div>

          <?php if ($question['id'] === $last_question): ?>
            <?php // Optional note on the last step; the quiz script only checks the options above. ?>
            <div class="concern-note mt-8">
              <?php component('forms/field', $note_field); ?>
            </div>
          <?php endif; ?>

          <?php if ($is_multiple): ?>
            <div class="quiz-step-actions mt-10">
              <?php component('button', array_merge($continue_button, [
                'label'    => $question['id'] === $last_question ? 'Send to My Doctor' : 'Continue',
                'disabled' => $question['required'],
              ])); ?>
            </div>
          <?php endif; ?>
        </fieldset>
      <?php endforeach; ?>
    </form>
  </div>
</div>
<script src="<?= asset_url('assets/js/drawer.js'); ?>?v=<?= filemtime(__DIR__ . '/../../../assets/js/drawer.js'); ?>"
  defer></script>
<script src="<?= asset_url('assets/js/assessment-quiz.js'); ?>?v=<?= filemtime(__DIR__ . '/../../../assets/js/assessment-quiz.js'); ?>"
  defer></script>
