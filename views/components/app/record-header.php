<?php

/**
 * Component: App record header
 * Purpose: The head of a record page's side column (client, assessment, staff member): who the record is about,
 *          its status and the quick ways to reach them.
 * Structure: header.app-record-header (grid, gap-5, p-5): photo (thumbnail), .app-record-heading (h1 title, meta line
 *            with dates in <time>, badges, note, missing text), .app-record-actions (small default buttons, icon
 *            first, muted icons), then the optional extra slot (e.g. a modal and a flash alert).
 * Data: title, title_id (h1 id, the page section's aria-labelledby), photo (thumbnail config, [] for none),
 *       meta (list of ['text' => string, 'date' => Y-m-d, 'date_label' => string]; date optional), badges (list of
 *       badge configs), note (small muted line), missing (text when the record is unavailable), actions (list of
 *       button configs), extra (callable|null, rendered last).
 */
$title    = $title ?? '';
$title_id = $title_id ?? '';
$photo    = $photo ?? [];
$meta     = array_values($meta ?? []);
$badges   = $badges ?? [];
$note     = $note ?? '';
$missing  = $missing ?? '';
$actions  = $actions ?? [];
$extra    = $extra ?? null;
?>
<header class="app-record-header grid gap-5 p-5">
  <?php if ($photo !== []): ?>
    <?php component('thumbnail', array_merge($photo, ['class' => 'app-record-photo shrink-0'])); ?>
  <?php endif; ?>
  <div class="app-record-heading">
    <h1 id="<?= e($title_id); ?>" class="app-record-title text-lg font-semibold color-strong wrap-anywhere">
      <?= e($title); ?>
    </h1>
    <?php if ($meta !== []): ?>
      <p class="app-record-meta text-sm leading-normal text-pretty color-muted">
        <?php foreach ($meta as $index => $part): ?>
          <?php if ($index > 0): ?>
            <span class="app-record-meta-divider" aria-hidden="true">·</span>
          <?php endif; ?>
          <span class="app-record-meta-item"><?= e($part['text']); ?><?php if (($part['date'] ?? '') !== ''): ?><time
            datetime="<?= e($part['date']); ?>"><?= e($part['date_label']); ?></time><?php endif; ?></span>
        <?php endforeach; ?>
      </p>
    <?php endif; ?>
    <?php if ($badges !== []): ?>
      <div class="app-record-badges flex flex-wrap items-center gap-2 mt-2">
        <?php foreach ($badges as $badge): ?>
          <?php component('badge', $badge); ?>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
    <?php if ($note !== ''): ?>
      <p class="app-record-note mt-2 text-xs leading-normal color-muted"><?= e($note); ?></p>
    <?php endif; ?>
    <?php if ($missing !== ''): ?>
      <p class="app-record-missing text-sm color-muted"><?= e($missing); ?></p>
    <?php endif; ?>
  </div>
  <?php if ($actions !== []): ?>
    <div class="app-record-actions flex items-center gap-1">
      <?php foreach ($actions as $action): ?>
        <?php component('button', $action + [
          'size'          => 'small',
          'color'         => 'default',
          'class'         => '[&_.button-icon]:color-muted',
          'icon_position' => 'start',
        ]); ?>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
  <?php if (is_callable($extra)): ?>
    <?php $extra(); ?>
  <?php endif; ?>
</header>
