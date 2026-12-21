<?php

/**
 * Component: App record
 * Purpose: The frame of a record page (client, assessment, staff member) on a fit page ($page_fit): a side column
 *          about the record and the record's cards behind scroll tabs. One frame, so record pages stay alike.
 * Structure: section.app-record (stacked and scrolling as one below lg; from lg two columns that scroll on their
 *            own) > .app-record-side (lg:w-100, border on its right, divided) with app/record-header, the side slot,
 *            then facts sections (.app-record-section p-5: h2 title, visible or sr-only, and compact facts rows);
 *            then app/content-tabs when the record exists; then the after slot (drawers, modals).
 * Data: header (app/record-header config; its title_id labels the section), side (callable|null, after the header:
 *       render its own .app-record-section), sections (list of ['id' => h2 id, 'title' => string,
 *       'items' => facts items, 'title_hidden' => bool]; sections without items are skipped),
 *       tabs (app/content-tabs config: id, label, sections; [] for none), after (callable|null).
 */
$header   = $header ?? [];
$side     = $side ?? null;
$sections = $sections ?? [];
$tabs     = $tabs ?? [];
$after    = $after ?? null;
?>
<section class="app-record flex-1 flex flex-col min-w-0 min-h-0 overflow-y-auto lg:flex-row lg:overflow-hidden"
  aria-labelledby="<?= e($header['title_id'] ?? ''); ?>">
  <div class="app-record-side shrink-0 border-b border-tone-200 divide-y divide-tone-200
    lg:w-100 lg:border-r lg:border-b-0 lg:overflow-y-auto">
    <?php component('app/record-header', $header); ?>
    <?php if (is_callable($side)): ?>
      <?php $side(); ?>
    <?php endif; ?>
    <?php foreach ($sections as $section): ?>
      <?php if ($section['items'] !== []): ?>
        <?php $title_class = !empty($section['title_hidden']) ? 'sr-only' : 'mb-3 text-sm color-muted'; ?>
        <section class="app-record-section p-5" aria-labelledby="<?= e($section['id']); ?>">
          <h2 id="<?= e($section['id']); ?>" class="app-record-section-title <?= $title_class; ?>">
            <?= e($section['title']); ?>
          </h2>
          <?php component('facts', [
            'layout'      => 'rows',
            'label_width' => 'third',
            'size'        => 'compact',
            'dividers'    => false,
            'value_tone'  => 'default',
            'items'       => $section['items'],
          ]); ?>
        </section>
      <?php endif; ?>
    <?php endforeach; ?>
  </div>
  <?php if ($tabs !== []): ?>
    <?php component('app/content-tabs', $tabs); ?>
  <?php endif; ?>
  <?php if (is_callable($after)): ?>
    <?php $after(); ?>
  <?php endif; ?>
</section>
