<?php

require_once __DIR__ . '/../../../includes/doctors.php';

$page_title        = 'Doctors';
$page_description  = 'Manage doctor profiles shown on the website and the clients they look after.';
$page_current      = 'doctors';
$page_flush        = true;
$page_fit_viewport = true;
$doctors           = require __DIR__ . '/../../../includes/doctors-data.php';
$clients           = (static fn (): array => require __DIR__
  . '/../../../includes/dashboard-clients-state.php')()['clients'];

$statuses = [
  'published' => ['label' => 'Published', 'tone' => 'positive'],
  'draft'     => ['label' => 'Draft',     'tone' => 'neutral'],
];

$params = [];
foreach (['q', 'status', 'sort'] as $key) {
  $params[$key] = is_string($_GET[$key] ?? null) ? $_GET[$key] : '';
}
$query       = trim(substr($params['q'], 0, 150));
$status      = isset($statuses[$params['status']]) ? $params['status'] : '';
$sort        = in_array($params['sort'], ['asc', 'desc'], true) ? $params['sort'] : '';
$filter_args = array_filter([
  'q'      => $query,
  'status' => $status,
  'sort'   => $sort,
], static fn (string $value): bool => $value !== '');
$page_url    = static fn (int $page, array $overrides = []): string =>
  '?' . http_build_query(array_filter(
    array_replace($filter_args, $overrides, ['page' => $page]),
    static fn ($value): bool => $value !== ''
  ));

// Topbar: the title labels the page section, the finder searches doctors and Add Doctor replaces Register Client.
$page_topbar = [
  'title'    => $page_title,
  'title_id' => 'doctors-title',
  'search'   => [
    'action' => asset_url('dashboard/doctors/'),
    'field'  => [
      'id'          => 'dashboard-menu-search',
      'name'        => 'q',
      'label'       => 'Search Doctors',
      'placeholder' => 'Search name, role or MMC number',
      'value'       => $query,
    ],
  ],
  'actions'  => [
    ['label' => 'Add Doctor', 'href' => asset_url('dashboard/doctor-edit/'), 'color' => 'primary'],
  ],
];

// Status counts follow the search only, so each view shows how many doctors it would list.
$matched_doctors = array_filter($doctors, static fn (array $doctor): bool => $query === ''
  || stripos($doctor['name'], $query) !== false
  || stripos($doctor['role'], $query) !== false
  || stripos($doctor['registration'], $query) !== false);
$status_counts   = ['' => count($matched_doctors)];
foreach ($matched_doctors as $doctor) {
  $doctor_status                 = $doctor['status'] ?? 'published';
  $status_counts[$doctor_status] = ($status_counts[$doctor_status] ?? 0) + 1;
}

$filtered_doctors = array_filter($matched_doctors, static fn (array $doctor): bool =>
  $status === '' || ($doctor['status'] ?? 'published') === $status);
if ($sort !== '') {
  uasort($filtered_doctors, static fn (array $left, array $right): int =>
    strcasecmp($left['name'], $right['name']) * ($sort === 'asc' ? 1 : -1)
  );
}

$page_size    = 20;
$total_rows   = count($filtered_doctors);
$total_pages  = (int) ceil($total_rows / $page_size);
$current_page = filter_var($_GET['page'] ?? null, FILTER_VALIDATE_INT) ?: 1;
$current_page = max(1, min($current_page, $total_pages));

$offset     = ($current_page - 1) * $page_size;
$page_rows  = array_slice($filtered_doctors, $offset, $page_size, true);
$pagination = [
  'label'        => 'Doctor pagination',
  'size'         => 'small',
  'guide_note'   => $total_rows > 0
    ? sprintf('Showing %d-%d of %d', $offset + 1, $offset + count($page_rows), $total_rows)
    : '',
  'current_page' => $current_page,
  'total_pages'  => $total_pages,
  'page_url'     => static fn (int $page): string => $page_url($page) . '#doctors-table',
];

$status_views = [['value' => '', 'label' => 'All']];
foreach ($statuses as $value => $badge) {
  $status_views[] = ['value' => $value, 'label' => $badge['label']];
}
$sort_field  = [
  'id'           => 'doctors-sort',
  'type'         => 'select',
  'size'         => 'small',
  'name'         => 'sort',
  'label'        => 'Sort by Name',
  'label_hidden' => true,
  'value'        => $sort,
  'options'      => [
    ['value' => '',     'label' => 'Sort'],
    ['value' => 'asc',  'label' => 'Name A–Z'],
    ['value' => 'desc', 'label' => 'Name Z–A'],
  ],
];
$view_class  = 'data-table-view flex items-center gap-1 min-h-8 leading-8 px-2.5 text-base whitespace-nowrap rounded-md '
  . 'focus-visible:outline-2 focus-visible:outline-blue-800';
$view_states = [
  'current' => 'bg-tone-100 color-strong ring-1 ring-inset ring-tone-300',
  'default' => 'color-default hover:bg-tone-100 hover:color-strong',
];

// Cells pad themselves instead of using a gap, so the column dividers sit centred between columns.
// Role shows only on wide tables (desktop); narrower tables keep the core columns.
$cell_class = 'items-center px-3';
$columns    = [
  'Doctor'   => 'flex flex-1 min-w-0',
  'MMC No.'  => 'flex w-32 shrink-0',
  'Role'     => 'hidden w-48 shrink-0 @5xl:flex',
  'Clients' => 'flex w-24 shrink-0',
  'Status'   => 'flex w-32 shrink-0',
  'Actions'  => 'flex w-24 shrink-0 justify-end text-right',
];
$doctor_url = asset_url('dashboard/doctor/');
$edit_url   = asset_url('dashboard/doctor-edit/');
?>
<section class="@container min-w-0 lg:flex lg:flex-col lg:flex-1 lg:min-h-0" aria-labelledby="doctors-title">
  <div id="doctors-table"
    class="data-table @container text-base lg:flex lg:flex-col lg:flex-1 lg:min-h-0 js-component-ui-overview-table">
    <div class="data-table-toolbar flex flex-wrap items-center justify-between gap-x-4 gap-y-3 mx-4 my-2">
      <nav aria-label="Status views" class="data-table-views min-w-0 max-w-full overflow-x-auto">
        <ul class="data-table-view-list flex gap-1" role="list">
          <?php foreach ($status_views as $view): ?>
            <?php
            $is_current = $status === $view['value'];
            $view_url   = $page_url(1, ['status' => $view['value']]) . '#doctors-table';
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

      <form method="get" action="<?= asset_url('dashboard/doctors/'); ?>" aria-label="Filter doctors"
        class="data-table-filters flex gap-2 w-full min-w-0 sm:w-auto js-component-ui-overview-filters">
        <?php // The navigation finder owns the search; keep it and the status view when the sort changes. ?>
        <?php if ($query !== ''): ?>
          <input type="hidden" name="q" value="<?= e($query); ?>">
        <?php endif; ?>
        <?php if ($status !== ''): ?>
          <input type="hidden" name="status" value="<?= e($status); ?>">
        <?php endif; ?>
        <div class="data-table-filter shrink-0">
          <?php component('forms/field', $sort_field); ?>
        </div>
      </form>
    </div>

    <?php // From lg the panel fits the viewport, so the list scrolls here and the column header sticks to its top. ?>
    <div tabindex="0" role="region" aria-label="Doctor list"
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
        <p class="data-table-empty px-4 py-4 color-muted md:px-6">No matching doctors. Try a different search or filter.</p>
      <?php endif; ?>

      <ul class="data-table-list px-4 @3xl:px-0 @3xl:divide-y @3xl:divide-tone-200" role="list">
        <?php $index = 0; ?>
        <?php foreach ($page_rows as $doctor_id => $doctor): ?>
          <?php
          $name         = $doctor['name'];
          $registration = $doctor['registration'] ?? '';
          $badge        = $statuses[$doctor['status'] ?? 'published'] ?? $statuses['published'];
          $client_count = count(doctor_clients($clients, $doctor_id));
          $view_href    = $doctor_url . '?id=' . rawurlencode($doctor_id);
          $edit_href    = $edit_url . '?id=' . rawurlencode($doctor_id);
          $thumbnail    = [
            'type'  => 'avatar',
            'size'  => '24',
            'src'   => $doctor['image'] ?? '',
            'class' => 'shrink-0',
          ];
          $edit_item     = ['label' => 'Edit Doctor', 'icon' => 'edit-line', 'href' => $edit_href];
          $more_menu     = [
            'id'            => 'doctors-actions-' . $doctor_id,
            'label'         => 'More Actions',
            'aria_label'    => 'More Actions: ' . $name,
            'trigger'       => 'icon',
            'trigger_color' => 'ghost',
            'size'          => 'small',
            'align'         => 'end',
            'groups'        => [['items' => [$edit_item]]],
          ];
          // Mobile records have no icon buttons, so their menu also carries View.
          $record_menu   = array_replace($more_menu, [
            'id'     => 'doctors-record-actions-' . $doctor_id,
            'groups' => [
              ['items' => [['label' => 'View Doctor', 'icon' => 'eye-line', 'href' => $view_href], $edit_item]],
            ],
          ]);
          ?>
          <li class="data-table-row">
            <div class="data-table-record<?= $index === 0 ? '' : ' mt-3'; ?> grid gap-2 p-4
              rounded-lg border border-tone-200 bg-white @3xl:hidden">
              <div class="data-table-heading flex items-start justify-between gap-3">
                <div class="data-table-identity flex items-center gap-3 min-w-0">
                  <?php component('thumbnail', $thumbnail); ?>
                  <div class="data-table-identity-content min-w-0">
                    <p class="data-table-name font-medium color-strong wrap-anywhere"><?= e($name); ?></p>
                    <p class="data-table-reference mt-0.5 text-base color-muted wrap-anywhere">
                      <?= e($registration !== '' ? $registration : 'MMC not set'); ?>
                    </p>
                  </div>
                </div>
                <?php component('dropdown', $record_menu); ?>
              </div>
              <div class="data-table-meta flex flex-wrap items-end gap-2 pt-2">
                <p class="data-table-reference flex flex-wrap items-center gap-3 min-w-0 text-xs color-muted">
                  <?php component('badge', $badge); ?>
                  <?= e($doctor['role']); ?>
                </p>
                <p class="data-table-amount ml-auto font-medium tabular-nums color-strong">
                  <?= e($client_count . ($client_count === 1 ? ' client' : ' clients')); ?>
                </p>
              </div>
            </div>

            <div class="data-table-columns hidden min-w-0 px-1 hover:bg-tone-50 @3xl:flex">
              <div class="data-table-content hidden flex-1 min-w-0 min-h-10 divide-x divide-tone-200 @3xl:flex">
                <div class="data-table-cell data-table-cell-doctor gap-3 <?= $cell_class; ?> <?= $columns['Doctor']; ?>">
                  <?php component('thumbnail', $thumbnail); ?>
                  <h4 class="data-table-name min-w-0 color-strong wrap-anywhere">
                    <a href="<?= e($view_href); ?>"
                      class="data-table-link hover:underline focus-visible:outline-2 focus-visible:outline-blue-800">
                      <?= e($name); ?>
                    </a>
                  </h4>
                </div>
                <div class="data-table-cell data-table-cell-registration <?= $cell_class; ?> <?= $columns['MMC No.']; ?>">
                  <p class="data-table-label sr-only">MMC No.</p>
                  <?php if ($registration !== ''): ?>
                    <p class="data-table-reference tabular-nums color-muted"><?= e($registration); ?></p>
                  <?php else: ?>
                    <p class="data-table-value color-muted">
                      <span aria-hidden="true">&mdash;</span><span class="sr-only">Not set</span>
                    </p>
                  <?php endif; ?>
                </div>
                <div class="data-table-cell data-table-cell-role <?= $cell_class; ?> <?= $columns['Role']; ?>">
                  <p class="data-table-label sr-only">Role</p>
                  <p class="data-table-value truncate"><?= e($doctor['role']); ?></p>
                </div>
                <div class="data-table-cell data-table-cell-clients <?= $cell_class; ?> <?= $columns['Clients']; ?>">
                  <p class="data-table-label sr-only">Clients</p>
                  <p class="data-table-value tabular-nums"><?= e($client_count); ?></p>
                </div>
                <div class="data-table-cell data-table-cell-status <?= $cell_class; ?> <?= $columns['Status']; ?>">
                  <p class="data-table-label sr-only">Status</p>
                  <?php component('badge', $badge); ?>
                </div>
                <div class="data-table-cell data-table-cell-actions <?= $cell_class; ?> <?= $columns['Actions']; ?>">
                  <?php component('tooltip', [
                    'id'              => 'doctors-tooltip-view-' . $doctor_id,
                    'label'           => 'View Doctor',
                    'text'            => 'View Doctor',
                    'trigger_content' => static function () use ($name, $view_href): void {
                      component('button', [
                        'label'      => 'View Doctor',
                        'href'       => $view_href,
                        'size'       => 'small',
                        'variant'    => 'icon-only',
                        'icon'       => 'eye-line',
                        'color'      => 'ghost',
                        'aria_label' => 'View Doctor: ' . $name,
                      ]);
                    },
                  ]); ?>
                  <?php component('dropdown', $more_menu); ?>
                </div>
              </div>
            </div>
          </li>
          <?php $index++; ?>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
  <div class="data-table-footer shrink-0 p-4 border-t border-tone-200">
    <?php component('pagination', $pagination); ?>
  </div>
</section>
