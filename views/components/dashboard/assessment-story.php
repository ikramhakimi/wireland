<?php

/**
 * Component: Assessment story
 * Purpose: The client's answers read as one short paragraph, so the doctor takes in the case at a glance; each
 *          answer is a phrase the doctor can tick to ask about it.
 * Structure: One paragraph: the profile (sex, age; plain text, not tickable) as its opening sentence, then
 *            the answers built from story templates in quiz order (questions without a template, such as Profile,
 *            are left out). Each chosen option is a phrase: with ask_form set, a label wrapping a visually hidden
 *            checkbox (.js-assessment-ask-about, form = ask_form, value = option ID) that assets/js/assessment-ask.js
 *            turns into a chip in Ask the Client; otherwise plain text. Flagged options have a wavy amber underline
 *            and an attention alert below with the flag text. Hint line under the paragraph.
 * Data: items (one per chosen option, in quiz order: id ("<question ID>:<option value>"), short, label (full
 *       question), value, flag (text; '' when not flagged), selected (bool)),
 *       templates (question ID => before, after: text around the answer; the first answer and answers after
 *       before text keep their capital letter), ask_form (form ID; '' for plain text), hint (text; optional),
 *       profile (text, e.g. "Female, 25–34"; optional; a full stop is added).
 */
$items     = $items ?? [];
$templates = $templates ?? [];
$ask_form  = $ask_form ?? '';
$hint      = $hint ?? '';
$profile   = $profile ?? '';

// Options grouped by question, keeping quiz order; only questions with a template.
$questions = [];
foreach ($items as $item) {
  $question_id = strtok($item['id'], ':');
  if (isset($templates[$question_id])) {
    $questions[$question_id][] = $item;
  }
}

$flagged   = array_values(array_filter($items, static fn (array $item): bool => $item['flag'] !== ''));
$lowercase = static fn (string $text): string => mb_strtolower(mb_substr($text, 0, 1)) . mb_substr($text, 1);

if ($questions === []) {
  return;
}
?>
<div class="assessment-story grid gap-4">
  <p class="assessment-story-text text-lg/7 text-pretty color-default max-w-2xl">
    <?php if ($profile !== ''): ?>
      <span class="assessment-story-profile"><?= e($profile); ?>.</span>
    <?php endif; ?>
    <?php $position = 0; ?>
    <?php foreach ($questions as $question_id => $options): ?>
      <?php
      $template = $templates[$question_id];
      $keep_cap = $position === 0 || $template['before'] !== '';
      $position++;
      ?>
      <?= e($template['before']); ?><?php foreach ($options as $index => $option): ?><?= $index > 0 ? ', ' : ''; ?><?php
        $text  = $keep_cap && $index === 0 ? $option['value'] : $lowercase($option['value']);
        $flag  = $option['flag'] !== ''
          ? ' underline decoration-wavy decoration-warning decoration-1 underline-offset-[6px]' : '';
        ?><?php if ($ask_form !== ''): ?><label
          class="assessment-story-phrase relative inline px-1 py-0.5 color-strong bg-surface-subtle border-b
            border-dashed border-line-strong cursor-pointer transition-colors duration-150 ease-out<?= $flag; ?>
            hover:bg-surface-muted
            has-checked:border-solid has-checked:border-primary has-checked:bg-primary-surface has-checked:color-primary
            has-focus-visible:outline-2 has-focus-visible:outline-offset-2 has-focus-visible:outline-focus"
          title="<?= e($option['short'] . ': ' . $option['label']); ?>"><input
            type="checkbox" class="peer sr-only js-assessment-ask-about" form="<?= e($ask_form); ?>"
            value="<?= e($option['id']); ?>" <?= !empty($option['selected']) ? 'checked' : ''; ?>><span
            class="hidden font-semibold peer-checked:inline" aria-hidden="true">✓ </span><?= e($text); ?></label><?php
        else: ?><span class="assessment-story-phrase color-strong<?= $flag; ?>"
          title="<?= e($option['short'] . ': ' . $option['label']); ?>"><?= e($text); ?></span><?php
        endif; ?><?php endforeach; ?><?= e($template['after']); ?>
    <?php endforeach; ?>
  </p>

  <?php if ($hint !== ''): ?>
    <p class="assessment-story-hint text-sm leading-normal text-pretty color-muted"><?= e($hint); ?></p>
  <?php endif; ?>

  <?php foreach ($flagged as $item): ?>
    <?php component('alert', [
      'tone'  => 'attention',
      'title' => $item['short'] . ': ' . $item['value'],
      'text'  => $item['flag'],
      'class' => 'assessment-story-flag',
    ]); ?>
  <?php endforeach; ?>
</div>
