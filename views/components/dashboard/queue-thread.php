<?php

/**
 * Component: Queue thread
 * Purpose: Preview the first question and patient replies in an assessment queue card.
 * Structure: Question and replies in one panel with screen-reader labels.
 * Data: question (string), replies (list of strings).
 */
if ($question === '') {
  return;
}
?>
<div class="queue-thread mt-2 py-2 px-3 bg-gray-100 rounded-md">
  <div class="queue-thread-quote grid gap-1">
    <p class="queue-thread-question text-xs text-pretty color-muted">
      <span class="sr-only">Question: </span><?= e($question); ?>
    </p>
    <?php foreach ($replies as $reply): ?>
      <p class="queue-thread-reply text-base font-medium text-pretty color-strong">
        <span class="sr-only">Patient reply: </span><?= e($reply); ?>
      </p>
    <?php endforeach; ?>
  </div>
</div>
