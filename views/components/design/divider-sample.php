<?php

/**
 * Component: Design divider sample
 * Purpose: One side of a divider example in /design → Dividers, built from real UI elements.
 * Structure: A small row or stack for the given divider type. Render it inside an inert wrapper: it is a
 *            picture of spacing, not something to use.
 * Data: type ('Block' | 'Rows' | 'Items' | 'Columns' | 'Inline' | 'Section'), slot (0 = before the line,
 *       1 = after it).
 */
$type = $type ?? 'Rows';
$slot = ($slot ?? 0) === 1 ? 1 : 0;

$rows    = [
  ['name' => 'Aina',  'badge' => ['label' => 'Paid', 'tone' => 'positive']],
  ['name' => 'Farid', 'badge' => ['label' => 'Due', 'tone' => 'attention']],
];
$items   = ['Upload photos', 'Doctor review'];
$columns = [
  ['label' => 'Orders',  'value' => '128'],
  ['label' => 'Refills', 'value' => '42'],
];
$inline  = [
  ['label' => 'Edit',   'icon' => 'edit-line'],
  ['label' => 'Delete', 'icon' => 'delete-bin-line'],
];
$section = [
  ['title' => 'Treatments', 'meta' => '4 plans'],
  ['title' => 'Doctors',    'meta' => '6 doctors'],
];

?>
<?php if ($type === 'Block'): ?>
  <?php if ($slot === 0): ?>
    <div class="flex items-center justify-between gap-3">
      <span class="text-sm color-default">Subtotal</span>
      <span class="text-sm tabular-nums color-strong">RM 210</span>
    </div>
  <?php else: ?>
    <div class="flex items-center justify-between gap-3">
      <span class="font-medium tabular-nums color-strong">RM 240</span>
      <?php component('button', ['label' => 'Pay', 'color' => 'primary', 'size' => 'xs', 'static' => true]); ?>
    </div>
  <?php endif; ?>
<?php elseif ($type === 'Rows'): ?>
  <div class="flex items-center gap-2">
    <?php component('thumbnail', ['type' => 'avatar', 'size' => '24', 'class' => 'shrink-0']); ?>
    <span class="min-w-0 text-sm font-medium color-strong truncate"><?= e($rows[$slot]['name']); ?></span>
    <?php component('badge', $rows[$slot]['badge'] + ['class' => 'ml-auto']); ?>
  </div>
<?php elseif ($type === 'Items'): ?>
  <div class="flex items-center gap-2">
    <?php svg('checkbox-circle-line', 'size-4 shrink-0 color-positive'); ?>
    <span class="text-sm color-strong"><?= e($items[$slot]); ?></span>
  </div>
<?php elseif ($type === 'Columns'): ?>
  <div class="min-w-0">
    <p class="text-xs color-muted"><?= e($columns[$slot]['label']); ?></p>
    <p class="text-lg font-medium tabular-nums color-strong"><?= e($columns[$slot]['value']); ?></p>
  </div>
<?php elseif ($type === 'Inline'): ?>
  <?php component('button', [
    'label'  => $inline[$slot]['label'],
    'icon'   => $inline[$slot]['icon'],
    'color'  => 'ghost',
    'size'   => 'xs',
    'static' => true,
  ]); ?>
<?php else: ?>
  <div>
    <p class="text-sm font-semibold color-strong"><?= e($section[$slot]['title']); ?></p>
    <p class="text-xs color-muted"><?= e($section[$slot]['meta']); ?></p>
  </div>
<?php endif; ?>
