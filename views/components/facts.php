<?php

/**
 * Component: Facts (description list)
 * Purpose: Label–value pairs such as IDs, dates, owners and totals.
 * Structure: <dl> in one of three layouts:
 *   inline  compact wrapping row of "Label: value" (status footers).
 *   grid    label above value, 2 or 3 columns from sm (card metadata).
 *   rows    label and value side by side, dashed dividers (asides and summaries).
 * Data: items (list of label, value, href optional: renders the value as a link, e.g. mailto:/tel:), layout ('inline' | 'grid' | 'rows'; default 'grid'),
 *       columns (2 | 3, grid only; default 2), class (extra classes). Items with an empty value are skipped.
 *       Grid only: value_size ('default' | 'large').
 *       Rows only: size ('default' | 'comfortable' | 'spacious'), value_align ('left' | 'right'),
 *       text_size ('small' | 'inherit'; default 'small': 'inherit' drops text-sm so the list follows its parent).
 */
$items   = array_values(array_filter(
  $items ?? [],
  static fn (array $item): bool => ($item['label'] ?? '') !== '' && (string) ($item['value'] ?? '') !== '',
));
$layout  = in_array($layout ?? '', ['inline', 'grid', 'rows'], true) ? $layout : 'grid';
$columns = ($columns ?? 2) === 3 ? 'sm:grid-cols-3' : 'sm:grid-cols-2';
$class   = $class ?? '';
$row_padding = ['default' => 'py-1.5', 'comfortable' => 'py-2', 'spacious' => 'py-3'];
$row_pad     = $row_padding[$size ?? 'default'] ?? $row_padding['default'];
$value_align = ($value_align ?? 'left') === 'right' ? ' text-right' : '';
$rows_text   = ($text_size ?? 'small') === 'inherit' ? '' : ' text-sm';
$grid_value_size = ($value_size ?? 'default') === 'large' ? 'text-lg' : 'text-sm';
$styles  = [
  'inline' => [
    'list'  => 'flex flex-wrap gap-x-6 gap-y-1 text-xs',
    'item'  => 'flex gap-1',
    'label' => 'color-muted',
    'value' => 'font-medium color-strong',
  ],
  'grid'   => [
    'list'  => 'grid gap-4 ' . $columns,
    'item'  => 'min-w-0',
    'label' => 'text-sm color-muted',
    'value' => 'mt-1 ' . $grid_value_size . ' font-medium text-pretty color-strong',
  ],
  'rows'   => [
    'list'  => 'grid' . $rows_text . ' divide-y divide-dashed divide-tone-300',
    'item'  => 'grid grid-cols-2 items-baseline gap-4 ' . $row_pad,
    'label' => 'color-muted',
    'value' => 'text-pretty color-strong' . $value_align,
  ],
];
$style = $styles[$layout];

if ($items === []) {
  return;
}
?>
<dl class="facts facts-<?= e($layout); ?> <?= $style['list']; ?><?= $class !== '' ? ' ' . e($class) : ''; ?>">
  <?php foreach ($items as $item): ?>
    <div class="facts-item <?= $style['item']; ?>">
      <dt class="facts-label <?= $style['label']; ?>"><?= e($item['label']); ?><?= $layout === 'inline' ? ':' : ''; ?></dt>
      <dd class="facts-value <?= $style['value']; ?>">
        <?php if (($item['href'] ?? '') !== ''): ?>
          <a href="<?= e($item['href']); ?>"
            class="facts-link underline decoration-tone-300 underline-offset-4 wrap-anywhere hover:decoration-current
              focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-800"><?= e($item['value']); ?></a>
        <?php else: ?>
          <?= e($item['value']); ?>
        <?php endif; ?>
      </dd>
    </div>
  <?php endforeach; ?>
</dl>
