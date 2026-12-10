<?php

/**
 * Component: Queue note
 * Purpose: Preview an Operations note or patient check-in in a follow-up queue card.
 * Structure: Handover label and a two-line excerpt.
 * Data: label and note (strings).
 */
if ($note === '') {
  return;
}
?>
<div class="queue-note px-4 py-3 rounded-md bg-tone-100">
  <p class="queue-note-label text-xs color-muted"><?= e(rtrim($label, ':')); ?></p>
  <p class="queue-note-text line-clamp-2 mt-1 text-base whitespace-pre-line color-strong"><?= e(
    trim($note),
  ); ?></p>
</div>
