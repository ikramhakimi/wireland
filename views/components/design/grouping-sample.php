<?php

/**
 * Component: Design grouping sample
 * Purpose: One step of the grouping ladder in /design → Borders & Radius. Every step shows the same two groups
 *          (delivery and payment), so the only change between steps is the grouping signal.
 * Structure: A zinc stage with a white panel (space, heading, divider, fill) or two white panels (border).
 *            Render it inside an inert wrapper: it is a picture of grouping, not something to use.
 * Data: type ('space' | 'heading' | 'divider' | 'fill' | 'border'; default 'space').
 */
$types = ['space', 'heading', 'divider', 'fill', 'border'];
$type  = in_array($type ?? '', $types, true) ? $type : 'space';

$groups = [
  [
    'title' => 'Delivery',
    'items' => [
      ['label' => 'Recipient', 'value' => 'Aina Rahman'],
      ['label' => 'Phone',     'value' => '012-345 6789'],
    ],
  ],
  [
    'title' => 'Payment',
    'items' => [
      ['label' => 'Method', 'value' => 'FPX'],
      ['label' => 'Total',  'value' => 'RM 240'],
    ],
  ],
];

$facts = [
  'layout'    => 'grid',
  'columns'   => 2,
  'text_size' => 'small',
];

$titled = $type !== 'space';

?>
<div class="grouping-stage p-5 rounded-control bg-surface-muted">
  <?php if ($type === 'border'): ?>
    <div class="grid gap-6">
      <?php foreach ($groups as $group): ?>
        <div class="grouping-box grid gap-3 p-5 rounded-panel border border-line bg-surface">
          <div class="flex items-center justify-between gap-3">
            <p class="text-sm font-semibold color-strong"><?= e($group['title']); ?></p>
            <?php component('button', [
              'label'  => 'Edit',
              'icon'   => 'edit-line',
              'color'  => 'ghost',
              'size'   => 'xs',
              'static' => true,
            ]); ?>
          </div>
          <?php component('facts', $facts + ['items' => $group['items']]); ?>
        </div>
      <?php endforeach; ?>
    </div>
  <?php else: ?>
    <div class="grouping-panel grid p-5 rounded-panel border border-line bg-surface
      <?= $type === 'divider' ? 'divide-y divide-line' : 'gap-6'; ?>">
      <?php foreach ($groups as $group_index => $group): ?>
        <?php
        $group_class = 'grouping-group grid gap-3';
        if ($type === 'divider') {
          $group_class .= ' py-5 first:pt-0 last:pb-0';
        }
        if ($type === 'fill' && $group_index === 1) {
          $group_class .= ' p-4 rounded-control border border-line bg-surface-subtle';
        }
        ?>
        <div class="<?= $group_class; ?>">
          <?php if ($titled): ?>
            <p class="text-sm font-semibold color-strong"><?= e($group['title']); ?></p>
          <?php endif; ?>
          <?php component('facts', $facts + ['items' => $group['items']]); ?>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>
