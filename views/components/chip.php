<?php

/**
 * Component: Chip
 * Purpose: A short, removable selection inside a form, such as the answers a question is about or an applied
 *          filter. For read-only status or category labels use the badge component.
 * Structure: Static chips render a <span>. Removable chips render one native button (label and × in a zinc-200
 *            circle); pressing it removes the selection, so the whole chip is the hit area (32px tall, like
 *            button-small).
 * Data: label (required), size (xs/sm/default: text-xs/text-sm/text-base, default 'default'),
 *       removable (bool, default false), remove_label (accessible name of the remove button;
 *       defaults to "Remove <label>"), value (button value, optional), js_hook (behavior hook on the button),
 *       class (extra classes on the root).
 *       Removing is the caller's behavior: listen for clicks on the js_hook and update the related control.
 *       Render inside a list (<li>) when there are several chips.
 */
$label        = $label ?? '';
$size         = $size ?? 'default';
$size         = in_array($size, ['xs', 'sm', 'default'], true) ? $size : 'default';
$removable    = $removable ?? false;
$remove_label = $remove_label ?? ('Remove ' . $label);
$value        = $value ?? '';
$js_hook      = $js_hook ?? '';
$class        = $class ?? '';

$size_classes = [
  'xs'      => 'text-xs',
  'sm'      => 'text-sm',
  'default' => 'text-base',
];

$chip_class = implode(' ', array_filter([
  'chip',
  $removable ? 'chip-removable' : '',
  $class,
  'inline-flex items-center gap-2 min-h-8 max-w-full',
  $size_classes[$size],
  'font-medium text-left rounded-full',
  // Removable: the × circle (20px) sits 6px from the edge, like the top and bottom inset in a 32px chip.
  $removable ? 'pl-3 pr-1.5' : 'px-3',
  'border border-line-strong bg-surface color-strong',
  $removable ? 'cursor-pointer transition-colors hover:bg-surface-muted' : '',
  $removable ? 'focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-focus' : '',
  $removable ? $js_hook : '',
]));

if ($label === '') {
  return;
}
?>
<?php if ($removable): ?>
<button type="button" class="<?= e($chip_class); ?>" aria-label="<?= e($remove_label); ?>"
  <?php if ($value !== ''): ?>value="<?= e($value); ?>"<?php endif; ?>>
  <span class="chip-label min-w-0 leading-normal text-pretty"><?= e($label); ?></span>
  <span class="chip-icon flex-center shrink-0 size-5 rounded-full bg-tone-200" aria-hidden="true">
    <?php svg('close-line', 'size-3.5'); ?>
  </span>
</button>
<?php else: ?>
<span class="<?= e($chip_class); ?>">
  <span class="chip-label min-w-0 leading-normal text-pretty"><?= e($label); ?></span>
</span>
<?php endif; ?>
