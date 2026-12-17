<?php

$page_title        = 'Treatments';
$page_description  = 'Manage treatments shown on the website.';
$page_current      = 'treatments';
$page_flush        = true;
$page_fit_viewport = true;
$treatments        = require __DIR__ . '/../../../includes/dashboard-treatments-data.php';

$params = [];
foreach (['q', 'status', 'type'] as $key) {
  $params[$key] = is_string($_GET[$key] ?? null) ? $_GET[$key] : '';
}
$statuses    = [
  'published' => ['label' => 'Published', 'tone' => 'positive'],
  'draft'     => ['label' => 'Draft', 'tone' => 'neutral'],
];
$types       = array_values(array_unique(array_column($treatments, 'type')));
$query       = trim(substr($params['q'], 0, 150));
$status      = isset($statuses[$params['status']]) ? $params['status'] : '';
$type        = in_array($params['type'], $types, true) ? $params['type'] : '';
$filter_args = array_filter([
  'q'      => $query,
  'status' => $status,
  'type'   => $type,
], static fn (string $value): bool => $value !== '');
$page_url    = static fn (int $page, array $overrides = []): string =>
  '?' . http_build_query(array_filter(
    array_replace($filter_args, $overrides, ['page' => $page]),
    static fn ($value): bool => $value !== ''
  ));

// Topbar: the title labels the page section, the finder searches treatments and Create Treatment sits right.
$page_topbar = [
  'title'    => $page_title,
  'title_id' => 'treatments-title',
  'search'   => [
    'action' => asset_url('dashboard/treatments/'),
    'field'  => [
      'id'          => 'dashboard-menu-search',
      'name'        => 'q',
      'label'       => 'Search Treatments',
      'placeholder' => 'Search name or URL slug',
      'value'       => $query,
    ],
  ],
  'actions'  => [
    ['label' => 'Create Treatment', 'href' => asset_url('dashboard/treatment-edit/'), 'color' => 'primary'],
  ],
];

// Status counts follow the search and type filter, so each view shows how many treatments it would list.
$matched_treatments = array_values(array_filter($treatments, static fn (array $treatment): bool =>
  ($query === ''
    || stripos($treatment['name'], $query) !== false
    || stripos($treatment['slug'], $query) !== false)
  && ($type === '' || $treatment['type'] === $type)));
$status_counts      = ['' => count($matched_treatments)];
foreach ($matched_treatments as $treatment) {
  $status_counts[$treatment['status']] = ($status_counts[$treatment['status']] ?? 0) + 1;
}
$filtered_treatments = array_values(array_filter($matched_treatments, static fn (array $treatment): bool =>
  $status === '' || $treatment['status'] === $status));

$page_size    = 20;
$total_rows   = count($filtered_treatments);
$total_pages  = (int) ceil($total_rows / $page_size);
$current_page = filter_var($_GET['page'] ?? null, FILTER_VALIDATE_INT) ?: 1;
$current_page = max(1, min($current_page, $total_pages));

$offset     = ($current_page - 1) * $page_size;
$page_rows  = array_slice($filtered_treatments, $offset, $page_size);
$pagination = [
  'label'        => 'Treatment pagination',
  'size'         => 'small',
  'guide_note'   => $total_rows > 0
    ? sprintf('Showing %d-%d of %d', $offset + 1, $offset + count($page_rows), $total_rows)
    : '',
  'current_page' => $current_page,
  'total_pages'  => $total_pages,
  'page_url'     => static fn (int $page): string => $page_url($page) . '#treatments-table',
];

$status_views = [['value' => '', 'label' => 'All']];
foreach ($statuses as $value => $badge) {
  $status_views[] = ['value' => $value, 'label' => $badge['label']];
}
$type_field  = [
  'id'           => 'treatments-type',
  'type'         => 'select',
  'size'         => 'small',
  'name'         => 'type',
  'label'        => 'Type',
  'label_hidden' => true,
  'value'        => $type,
  'options'      => array_merge(
    [['value' => '', 'label' => 'All Types']],
    array_map(static fn (string $name): array => ['value' => $name, 'label' => $name], $types)
  ),
];
$view_class  = 'data-table-view flex items-center gap-1 min-h-8 leading-8 px-2.5 text-base whitespace-nowrap rounded-md '
  . 'focus-visible:outline-2 focus-visible:outline-blue-800';
$view_states = [
  'current' => 'bg-tone-100 color-strong ring-1 ring-inset ring-tone-300',
  'default' => 'color-default hover:bg-tone-100 hover:color-strong',
];

// Cells pad themselves instead of using a gap, so the column dividers sit centred between columns.
// URL Slug shows only on wide tables (desktop); narrower tables keep the core columns.
$cell_class = 'items-center px-3';
$columns    = [
  'Treatment' => 'flex flex-1 min-w-0',
  'Type'      => 'flex w-44 shrink-0',
  'URL Slug'  => 'hidden w-64 shrink-0 @5xl:flex',
  'Status'    => 'flex w-32 shrink-0',
  'Actions'   => 'flex w-24 shrink-0 justify-end text-right',
];
$edit_url   = asset_url('dashboard/treatment-edit/');
?>
<section class="@container min-w-0 lg:flex lg:flex-col lg:flex-1 lg:min-h-0" aria-labelledby="treatments-title">
  <div id="treatments-table"
    class="data-table @container text-base lg:flex lg:flex-col lg:flex-1 lg:min-h-0 js-component-ui-overview-table">
    <div class="data-table-toolbar flex flex-wrap items-center justify-between gap-x-4 gap-y-3 mx-4 my-2">
      <nav aria-label="Status views" class="data-table-views min-w-0 max-w-full overflow-x-auto">
        <ul class="data-table-view-list flex gap-1" role="list">
          <?php foreach ($status_views as $view): ?>
            <?php
            $is_current = $status === $view['value'];
            $view_url   = $page_url(1, ['status' => $view['value']]) . '#treatments-table';
            $view_count = $status_counts[$view['value']] ?? 0;
            ?>
            <li>
              <a href="<?= e($view_url); ?>" <?= $is_current ? 'aria-current="page"' : ''; ?>
                class="<?= e($view_class . ' ' . $view_states[$is_current ? 'current' : 'default']); ?>">
                <?= e($view['label']); ?>
                <span class="data-table-view-count font-normal tabular-nums color-muted"><?= e($view_count); ?></span>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
      </nav>

      <form method="get" action="<?= asset_url('dashboard/treatments/'); ?>" aria-label="Filter treatments"
        class="data-table-filters flex gap-2 w-full min-w-0 sm:w-auto js-component-ui-overview-filters">
        <?php // The navigation finder owns the search; keep it and the status view when the type filter changes. ?>
        <?php foreach (['q' => $query, 'status' => $status] as $name => $value): ?>
          <?php if ($value !== ''): ?>
            <input type="hidden" name="<?= e($name); ?>" value="<?= e($value); ?>">
          <?php endif; ?>
        <?php endforeach; ?>
        <div class="data-table-filter shrink-0">
          <?php component('forms/field', $type_field); ?>
        </div>
      </form>
    </div>

    <?php // From lg the panel fits the viewport, so the list scrolls here and the column header sticks to its top. ?>
    <div tabindex="0" role="region" aria-label="Treatment list"
      class="data-table-scroll lg:relative lg:flex-1 lg:min-h-0 lg:overflow-y-auto lg:overscroll-contain
        focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-blue-800">
      <div class="data-table-header hidden @3xl:flex lg:sticky lg:top-0 lg:z-1 bg-tone-50 border-y border-tone-200">
        <div class="data-table-header-row flex items-center w-full px-1 text-sm font-medium color-muted">
          <div aria-hidden="true" class="data-table-headings hidden flex-1 min-w-0 divide-x divide-tone-200 @3xl:flex">
            <?php foreach ($columns as $label => $class): ?>
              <span class="data-table-heading <?= e($cell_class . ' py-2 ' . $class); ?>"><?= e($label); ?></span>
            <?php endforeach; ?>
          </div>
        </div>
      </div>

      <?php if ($page_rows === []): ?>
        <p class="data-table-empty px-4 py-4 color-muted md:px-6">No matching treatments. Try a different search or filter.</p>
      <?php endif; ?>

      <ul class="data-table-list px-4 @3xl:px-0 @3xl:divide-y @3xl:divide-tone-200" role="list">
        <?php foreach ($page_rows as $index => $treatment): ?>
          <?php
          $name        = $treatment['name'];
          $badge       = $statuses[$treatment['status']] ?? $statuses['draft'];
          $edit_href   = $edit_url . '?id=' . rawurlencode($treatment['id']);
          $thumbnail   = ['size' => '24', 'src' => $treatment['image'] ?? '', 'class' => 'shrink-0'];
          $edit_button = [
            'label'      => 'Edit Treatment',
            'href'       => $edit_href,
            'size'       => 'small',
            'variant'    => 'icon-only',
            'icon'       => 'edit-line',
            'color'      => 'ghost',
            'aria_label' => 'Edit Treatment: ' . $name,
          ];
          ?>
          <li class="data-table-row">
            <div class="data-table-record<?= $index === 0 ? '' : ' mt-3'; ?> grid gap-2 p-4
              rounded-lg border border-tone-200 bg-white @3xl:hidden">
              <div class="data-table-heading flex items-start justify-between gap-3">
                <div class="data-table-identity flex items-center gap-3 min-w-0">
                  <?php component('thumbnail', ['size' => '40'] + $thumbnail); ?>
                  <div class="data-table-identity-content min-w-0">
                    <p class="data-table-name font-medium color-strong wrap-anywhere"><?= e($name); ?></p>
                    <p class="data-table-reference mt-0.5 text-base color-muted wrap-anywhere">
                      <?= e($treatment['slug']); ?>
                    </p>
                  </div>
                </div>
                <?php component('button', $edit_button); ?>
              </div>
              <div class="data-table-meta flex flex-wrap items-end gap-2 pt-2">
                <p class="data-table-reference flex flex-wrap items-center gap-3 min-w-0 text-xs color-muted">
                  <?php component('badge', $badge); ?>
                  <?= e($treatment['type']); ?>
                </p>
              </div>
            </div>

            <div class="data-table-columns hidden min-w-0 px-1 hover:bg-tone-50 @3xl:flex">
              <div class="data-table-content hidden flex-1 min-w-0 min-h-10 divide-x divide-tone-200 @3xl:flex">
                <div class="data-table-cell data-table-cell-treatment gap-3 <?= $cell_class; ?> <?= $columns['Treatment']; ?>">
                  <?php component('thumbnail', $thumbnail); ?>
                  <h4 class="data-table-name min-w-0 font-medium color-strong wrap-anywhere">
                    <a href="<?= e($edit_href); ?>"
                      class="data-table-link hover:underline focus-visible:outline-2 focus-visible:outline-blue-800">
                      <?= e($name); ?>
                    </a>
                  </h4>
                </div>
                <div class="data-table-cell data-table-cell-type <?= $cell_class; ?> <?= $columns['Type']; ?>">
                  <p class="data-table-label sr-only">Type</p>
                  <p class="data-table-value truncate"><?= e($treatment['type']); ?></p>
                </div>
                <div class="data-table-cell data-table-cell-slug <?= $cell_class; ?> <?= $columns['URL Slug']; ?>">
                  <p class="data-table-label sr-only">URL Slug</p>
                  <p class="data-table-reference color-muted truncate"><?= e($treatment['slug']); ?></p>
                </div>
                <div class="data-table-cell data-table-cell-status <?= $cell_class; ?> <?= $columns['Status']; ?>">
                  <p class="data-table-label sr-only">Status</p>
                  <?php component('badge', $badge); ?>
                </div>
                <div class="data-table-cell data-table-cell-actions <?= $cell_class; ?> <?= $columns['Actions']; ?>">
                  <?php component('tooltip', [
                    'id'              => 'treatments-tooltip-edit-' . $treatment['id'],
                    'label'           => 'Edit Treatment',
                    'text'            => 'Edit Treatment',
                    'trigger_content' => static function () use ($edit_button): void {
                      component('button', $edit_button);
                    },
                  ]); ?>
                </div>
              </div>
            </div>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
  <div class="data-table-footer shrink-0 p-4 border-t border-tone-200">
    <?php component('pagination', $pagination); ?>
  </div>
</section>
