<?php

/**
 * Component: App finder elsewhere
 * Purpose: On a list page filtered by the finder, show which other record types also match the search, so a search
 *          that started in the wrong list is one click from the right one.
 * Structure: nav.app-finder-elsewhere (a slim row under the toolbars): lead text, a list of match-count links (one
 *            per type, to the Search page on that type), then a link to every result.
 * Data: query (the search), items (list of ['label' => '2 clients', 'href']), all_href (Search page for every type).
 */
$query    = $query ?? '';
$items    = $items ?? [];
$all_href = $all_href ?? '';

if ($query === '' || $items === []) {
  return;
}
?>
<nav aria-label="Other matches"
  class="app-finder-elsewhere flex flex-wrap items-center gap-x-3 gap-y-1 px-5 py-2 text-sm
    bg-white border-b border-tone-200 color-muted">
  <span class="app-finder-elsewhere-lead">“<?= e($query); ?>” also matches</span>
  <ul class="app-finder-elsewhere-list flex flex-wrap items-center gap-x-3 gap-y-1">
    <?php foreach ($items as $item): ?>
      <li>
        <a href="<?= e($item['href']); ?>"
          class="app-finder-elsewhere-link color-strong underline-offset-2
            hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-800">
          <?= e($item['label']); ?>
        </a>
      </li>
    <?php endforeach; ?>
  </ul>
  <?php if ($all_href !== ''): ?>
    <a href="<?= e($all_href); ?>"
      class="app-finder-elsewhere-all color-primary underline-offset-2
        hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-800">
      See all results
    </a>
  <?php endif; ?>
</nav>
