<?php

/**
 * Component: Design layering legend
 * Purpose: Caption under a layering example in /design that lists each layer's surface, border, radius and
 *          spacing.
 * Structure: <figcaption> with the title, the caption text and a table of layers, outside in. Use inside a <figure>.
 * Data: title (plain text), caption (plain text),
 *       layers (list of [name, surface, border, radius, space]; 'none' renders as a dash).
 */
$title   = $title ?? '';
$caption = $caption ?? '';
$layers  = $layers ?? [];

?>
<figcaption class="layering-legend grid gap-3">
  <div class="grid gap-1">
    <p class="font-semibold color-strong"><?= e($title); ?></p>
    <p class="text-sm leading-normal color-default"><?= e($caption); ?></p>
  </div>
  <table class="layering-legend-table w-full text-xs text-left">
    <thead class="color-muted">
      <tr class="border-b border-line">
        <th scope="col" class="py-2 pr-2 font-medium">Layer</th>
        <th scope="col" class="py-2 pr-2 font-medium">Surface</th>
        <th scope="col" class="py-2 pr-2 font-medium">Border</th>
        <th scope="col" class="py-2 pr-2 font-medium">Radius</th>
        <th scope="col" class="py-2 font-medium">Space</th>
      </tr>
    </thead>
    <tbody class="divide-y divide-line-subtle">
      <?php foreach ($layers as $layer_index => $layer): ?>
        <tr>
          <th scope="row" class="py-2 pr-2 font-medium color-strong">
            <span class="inline-block mr-1 tabular-nums color-muted"><?= e((string) ($layer_index + 1)); ?></span>
            <?= e($layer[0]); ?>
          </th>
          <?php foreach (array_slice($layer, 1) as $layer_value): ?>
            <td class="py-2 pr-2 color-default last:pr-0">
              <?php if ($layer_value === 'none'): ?>
                <span class="color-muted">&ndash;</span>
              <?php else: ?>
                <code><?= e($layer_value); ?></code>
              <?php endif; ?>
            </td>
          <?php endforeach; ?>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</figcaption>
