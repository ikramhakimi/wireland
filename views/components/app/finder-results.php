<?php

/**
 * Component: App finder results
 * Purpose: Finder matches grouped by record type, on the Search page and in the toolbar finder's suggestions.
 * Structure: mode page: one section per type (h2 with the match count, an optional more link) holding a bordered
 *            list of row links: title, meta line and status badge.
 *            mode listbox: the children of the finder's listbox (views/components/app/finder.php): one group per
 *            type (hidden heading names it), each row an option link, then an optional group of footer links. With
 *            no rows it renders one disabled option with the empty text.
 * Data: groups (list of: type, label, total, rows (finder result rows from includes/finder.php), more_href,
 *       more_label), mode ('page' | 'listbox'; default 'page'), id_prefix (ids for headings and options),
 *       footer (listbox only: list of ['label', 'href']), empty (listbox only: text when no group has rows).
 */
$groups    = array_values(array_filter($groups ?? [], static fn (array $group): bool => $group['rows'] !== []));
$mode      = ($mode ?? 'page') === 'listbox' ? 'listbox' : 'page';
$id_prefix = $id_prefix ?? 'finder';
$footer    = $footer ?? [];
$empty     = $empty ?? '';
$option    = 0;
?>
<?php if ($mode === 'listbox'): ?>
  <?php if ($groups === [] && $empty !== ''): ?>
    <div role="option" aria-disabled="true" aria-selected="false" class="app-finder-empty px-3 py-2 color-muted">
      <?= e($empty); ?>
    </div>
  <?php endif; ?>
  <?php foreach ($groups as $group_index => $group): ?>
    <div role="group" aria-labelledby="<?= e($id_prefix . '-' . $group['type']); ?>"
      class="app-finder-group <?= $group_index > 0 ? '-mx-1 mt-1 px-1 pt-1 border-t border-line' : ''; ?>">
      <p id="<?= e($id_prefix . '-' . $group['type']); ?>" aria-hidden="true"
        class="app-finder-group-title px-3 pt-2 pb-1 text-sm color-muted"><?= e($group['label']); ?></p>
      <?php foreach ($group['rows'] as $row): ?>
        <a id="<?= e($id_prefix . '-option-' . ++$option); ?>" href="<?= e($row['href']); ?>" role="option"
          aria-selected="false" tabindex="-1" data-finder-result
          class="app-finder-option flex items-center gap-3 min-h-9 px-3 py-1.5 rounded-inset color-strong
            hover:bg-surface-muted aria-selected:bg-surface-muted">
          <span class="app-finder-option-text grid flex-1 min-w-0">
            <span class="app-finder-option-title truncate"><?= e($row['title']); ?></span>
            <?php if ($row['meta'] !== []): ?>
              <span class="app-finder-option-meta truncate text-sm color-muted">
                <?= e(implode(' · ', $row['meta'])); ?>
              </span>
            <?php endif; ?>
          </span>
          <?php if ($row['badge'] !== []): ?>
            <?php component('badge', $row['badge'] + ['class' => 'app-finder-option-badge shrink-0']); ?>
          <?php endif; ?>
        </a>
      <?php endforeach; ?>
    </div>
  <?php endforeach; ?>
  <?php if ($footer !== []): ?>
    <div role="group" aria-label="More results"
      class="app-finder-footer
        <?= $groups !== [] || $empty !== '' ? '-mx-1 mt-1 px-1 pt-1 border-t border-line' : ''; ?>">
      <?php foreach ($footer as $link): ?>
        <a id="<?= e($id_prefix . '-option-' . ++$option); ?>" href="<?= e($link['href']); ?>" role="option"
          aria-selected="false" tabindex="-1"
          class="app-finder-option app-finder-more flex items-center gap-3 min-h-7 px-3 py-1 rounded-inset color-strong
            hover:bg-surface-muted aria-selected:bg-surface-muted">
          <?php svg('search-line', 'app-finder-more-icon size-4 shrink-0 color-muted'); ?>
          <span class="app-finder-more-label min-w-0 truncate"><?= e($link['label']); ?></span>
        </a>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
<?php else: ?>
  <div class="app-finder-results grid gap-8">
    <?php foreach ($groups as $group): ?>
      <section aria-labelledby="<?= e($id_prefix . '-' . $group['type']); ?>" class="app-finder-group grid gap-3">
        <div class="app-finder-group-header flex items-center justify-between gap-4">
          <h2 id="<?= e($id_prefix . '-' . $group['type']); ?>"
            class="app-finder-group-title flex items-center gap-2 text-base font-semibold color-strong">
            <?= e($group['label']); ?>
            <span class="app-finder-group-count font-normal tabular-nums color-muted"><?= e($group['total']); ?></span>
          </h2>
          <?php if (($group['more_href'] ?? '') !== ''): ?>
            <a href="<?= e($group['more_href']); ?>"
              class="app-finder-group-more text-sm color-primary underline-offset-2
                hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-focus">
              <?= e($group['more_label']); ?>
            </a>
          <?php endif; ?>
        </div>
        <ul class="app-finder-list divide-y divide-line rounded-panel border border-line overflow-hidden">
          <?php foreach ($group['rows'] as $row): ?>
            <li>
              <a href="<?= e($row['href']); ?>"
                class="app-finder-row flex items-center gap-4 px-4 py-3 color-strong
                  hover:bg-surface-subtle focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-focus">
                <span class="app-finder-row-text grid flex-1 min-w-0">
                  <span class="app-finder-row-title truncate font-medium"><?= e($row['title']); ?></span>
                  <?php if ($row['meta'] !== []): ?>
                    <span class="app-finder-row-meta truncate text-sm color-muted">
                      <?= e(implode(' · ', $row['meta'])); ?>
                    </span>
                  <?php endif; ?>
                </span>
                <?php if ($row['badge'] !== []): ?>
                  <?php component('badge', $row['badge'] + ['class' => 'app-finder-row-badge shrink-0']); ?>
                <?php endif; ?>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
      </section>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
