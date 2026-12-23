<?php

/**
 * Component: Design section header
 * Purpose: Group eyebrow, title, usage guidance, and source files for one /design reference section.
 * Structure: Group label (from includes/design-sections.php), h2 (id "<id>-title", referenced by the section's
 *            aria-labelledby), description, source line.
 * Data: id (section id, must match the registry target), title, description (plain text; `backticks` render as
 *       code), sources (file paths, shown as code), source_note (optional plain text shown before the sources).
 */
$id          = $id ?? '';
$title       = $title ?? '';
$description = $description ?? '';
$sources     = $sources ?? [];
$source_note = $source_note ?? null;

$design_groups = require __DIR__ . '/../../../includes/design-sections.php';
$group_label   = '';
foreach ($design_groups as $design_group_label => $design_group_items) {
  if (in_array($id, array_column($design_group_items, 'target'), true)) {
    $group_label = $design_group_label;
    break;
  }
}

$description_html = preg_replace('/`([^`]+)`/', '<code>$1</code>', e($description));

$source_items = array_map(static function (string $source): string {
  return '<code>' . e($source) . '</code>';
}, $sources);
if ($source_note !== null) {
  array_unshift($source_items, e($source_note));
}

?>
<header class="section-header max-w-3xl">
  <?php if ($group_label !== ''): ?>
    <p class="section-group text-sm font-medium color-muted"><?= e($group_label); ?></p>
  <?php endif; ?>
  <h2 id="<?= e($id); ?>-title" class="section-title mt-1 text-title-md font-semibold color-strong">
    <?= e($title); ?>
  </h2>
  <?php if ($description !== ''): ?>
    <p class="section-description mt-3 leading-relaxed text-pretty"><?= $description_html; ?></p>
  <?php endif; ?>
  <?php if ($source_items !== []): ?>
    <p class="section-source mt-3 text-sm color-muted">Source: <?= implode(', ', $source_items); ?></p>
  <?php endif; ?>
</header>
