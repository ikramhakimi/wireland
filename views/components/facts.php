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
 *       text_size ('inherit' | 'small' | 'xs'; default 'inherit': the list follows its parent; 'small' sets
 *       text-sm, 'xs' sets text-xs).
 *       value_tone ('strong' | 'default'; default 'strong': color-strong on the value, 'default' sets
 *       color-default for quieter values).
 *       Grid only: value_size ('default' | 'large'; 'large' sets text-lg on the value).
 *       Rows only: size ('compact' | 'default' | 'comfortable' | 'spacious'), dividers (bool; default true),
 *       value_align ('left' | 'right'),
 *       label_width ('half' | 'third'; default 'half': 'third' gives the value two of three columns).
 */
$items   = array_values(array_filter(
  $items ?? [],
  static fn (array $item): bool => ($item['label'] ?? '') !== '' && (string) ($item['value'] ?? '') !== '',
));
$layout  = in_array($layout ?? '', ['inline', 'grid', 'rows'], true) ? $layout : 'grid';
$columns = ($columns ?? 2) === 3 ? 'sm:grid-cols-3' : 'sm:grid-cols-2';
$class   = $class ?? '';
$row_padding = ['compact' => 'py-1', 'default' => 'py-1.5', 'comfortable' => 'py-2', 'spacious' => 'py-3'];
$row_pad     = $row_padding[$size ?? 'default'] ?? $row_padding['default'];
$row_dividers = ($dividers ?? true) ? ' divide-y divide-dashed divide-tone-200' : '';
$value_align = ($value_align ?? 'left') === 'right' ? ' text-right' : '';
$text_sizes  = ['inherit' => '', 'small' => ' text-sm', 'xs' => ' text-xs'];
$list_text   = $text_sizes[$text_size ?? 'inherit'] ?? '';
$grid_value_size = ($value_size ?? 'default') === 'large' ? ' text-lg' : '';
$value_color     = ($value_tone ?? 'strong') === 'default' ? 'color-default' : 'color-strong';
$label_third     = ($label_width ?? 'half') === 'third';
$rows_columns    = $label_third ? 'grid-cols-3' : 'grid-cols-2';
$rows_value_span = $label_third ? ' col-span-2' : '';
$styles  = [
  'inline' => [
    'list'  => 'flex flex-wrap gap-x-6 gap-y-1' . $list_text,
    'item'  => 'flex gap-1',
    'label' => 'color-muted',
    'value' => 'font-medium ' . $value_color,
  ],
  'grid'   => [
    'list'  => 'grid gap-4 ' . $columns . $list_text,
    'item'  => 'min-w-0',
    'label' => 'color-muted',
    'value' => 'mt-1' . $grid_value_size . ' font-medium text-pretty ' . $value_color,
  ],
  'rows'   => [
    'list'  => 'grid' . $list_text . $row_dividers,
    'item'  => 'grid ' . $rows_columns . ' items-baseline gap-4 ' . $row_pad,
    'label' => 'color-muted',
    'value' => 'text-pretty ' . $value_color . $rows_value_span . $value_align,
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
