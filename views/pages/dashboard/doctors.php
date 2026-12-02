<?php

require_once __DIR__ . '/../../../includes/doctors.php';

$page_title       = 'Doctors';
$page_description = 'Manage doctor profiles shown on the website and the patients they look after.';
$page_current     = 'doctors';
$doctors          = require __DIR__ . '/../../../includes/doctors-data.php';
$patients         = (static fn (): array => require __DIR__
  . '/../../../includes/dashboard-patients-state.php')()['patients'];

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

$filtered_doctors = array_filter($doctors, static function (array $doctor) use ($query, $status): bool {
  $matches_query = $query === ''
    || stripos($doctor['name'], $query) !== false
    || stripos($doctor['role'], $query) !== false
    || stripos($doctor['registration'], $query) !== false;

  return $matches_query && ($status === '' || ($doctor['status'] ?? 'published') === $status);
});
if ($sort !== '') {
  uasort($filtered_doctors, static fn (array $left, array $right): int =>
    strcasecmp($left['name'], $right['name']) * ($sort === 'asc' ? 1 : -1)
  );
}

$page_size    = 10;
$total_rows   = count($filtered_doctors);
$total_pages  = (int) ceil($total_rows / $page_size);
$current_page = filter_var($_GET['page'] ?? null, FILTER_VALIDATE_INT) ?: 1;
$current_page = max(1, min($current_page, $total_pages));

$offset     = ($current_page - 1) * $page_size;
$page_rows  = array_slice($filtered_doctors, $offset, $page_size, true);
$pagination = [
  'label'        => 'Doctor pagination',
  'guide_note'   => $total_rows > 0
    ? sprintf('Showing %d-%d of %d', $offset + 1, $offset + count($page_rows), $total_rows)
    : '',
  'current_page' => $current_page,
  'total_pages'  => $total_pages,
  'page_url'     => static fn (int $page): string =>
    '?' . http_build_query($filter_args + ['page' => $page]) . '#doctors-table',
];

$page_header = [
  'title'       => $page_title,
  'title_id'    => 'doctors-title',
  'description' => $page_description,
  'actions'     => [
    ['label' => 'Add Doctor', 'href' => asset_url('dashboard/doctor-edit/'), 'color' => 'primary'],
  ],
];
$search = [
  'id'           => 'doctors-search',
  'variant'      => 'finder',
  'name'         => 'q',
  'label'        => 'Search Doctors',
  'label_hidden' => true,
  'placeholder'  => 'Search name, role or MMC number',
  'value'        => $query,
];
$status_options = [['value' => '', 'label' => 'All Statuses']];
foreach ($statuses as $value => $badge) {
  $status_options[] = ['value' => $value, 'label' => $badge['label']];
}
$status_field = [
  'id'           => 'doctors-status',
  'type'         => 'select',
  'name'         => 'status',
  'label'        => 'Status',
  'label_hidden' => true,
  'value'        => $status,
  'options'      => $status_options,
];
$sort_field = [
  'id'           => 'doctors-sort',
  'type'         => 'select',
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

$columns = [
  'Doctor'   => 'flex-1 min-w-0',
  'Role'     => 'w-44 shrink-0 text-right',
  'Patients' => 'w-20 shrink-0 text-right',
  'Status'   => 'w-28 shrink-0 text-right',
  'Actions'  => 'w-24 shrink-0 text-right',
];
$doctor_url = asset_url('dashboard/doctor/');
$edit_url   = asset_url('dashboard/doctor-edit/');
?>
<section class="section section-doctors min-w-0 py-0!" aria-labelledby="doctors-title">
  <?php component('dashboard/header', $page_header); ?>

  <div id="doctors-table" class="data-table @container text-sm js-component-ui-overview-table">
    <form method="get" aria-label="Filter doctors" class="data-table-toolbar grid gap-2 mb-3
      sm:flex sm:items-center sm:justify-between js-component-ui-overview-filters">
      <div class="data-table-search min-w-0 sm:flex-1 sm:max-w-lg">
        <?php component('forms/input-group', $search); ?>
      </div>
      <div class="data-table-filters grid grid-cols-2 gap-2 min-w-0">
        <?php component('forms/field', $status_field); ?>
        <?php component('forms/field', $sort_field); ?>
      </div>
    </form>

    <div class="data-table-header hidden @3xl:flex bg-tone-100 rounded-md">
      <div class="data-table-header-row flex items-center gap-6 w-full px-4 py-3 text-xs font-medium color-muted">
        <div class="data-table-heading flex shrink-0 justify-center w-5">
          <?php component('forms/choice', [
            'id'           => 'doctors-select-all',
            'label'        => 'Select all doctors on this page',
            'label_hidden' => true,
            'disabled'     => $page_rows === [],
            'js_hook'      => 'js-component-ui-overview-select-all',
          ]); ?>
        </div>
        <div aria-hidden="true" class="data-table-headings hidden gap-6 flex-1 min-w-0 @3xl:flex">
          <?php foreach ($columns as $label => $class): ?>
            <span class="data-table-heading <?= e($class); ?>"><?= e($label); ?></span>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <?php if ($page_rows === []): ?>
      <p class="data-table-empty px-4 py-4 color-muted">No matching doctors. Try a different search or filter.</p>
    <?php endif; ?>

    <ul class="data-table-list" role="list">
      <?php $index = 0; ?>
      <?php foreach ($page_rows as $doctor_id => $doctor): ?>
        <?php
        $name          = $doctor['name'];
        $registration  = $doctor['registration'] ?: 'MMC not set';
        $badge         = $statuses[$doctor['status'] ?? 'published'] ?? $statuses['published'];
        $patient_count = count(doctor_patients($patients, $doctor_id));
        $view_href     = $doctor_url . '?id=' . rawurlencode($doctor_id);
        $edit_href     = $edit_url . '?id=' . rawurlencode($doctor_id);
        $thumbnail     = [
          'type'  => 'avatar',
          'size'  => '64',
          'src'   => $doctor['image'] ?? '',
          'class' => 'shrink-0',
        ];
        $actions       = [
          ['key' => 'view', 'label' => 'View Doctor', 'icon' => 'eye-line',  'href' => $view_href],
          ['key' => 'edit', 'label' => 'Edit Doctor', 'icon' => 'edit-line', 'href' => $edit_href],
        ];
        $actions_menu  = [
          'id'         => 'doctors-actions-' . $doctor_id,
          'label'      => 'More Actions',
          'aria_label' => 'More Actions: ' . $name,
          'trigger'    => 'icon',
          'size'       => 'small',
          'align'      => 'end',
          'groups'     => [['items' => $actions]],
        ];
        ?>
        <li class="data-table-row">
          <div class="data-table-record<?= $index === 0 ? '' : ' mt-3'; ?> grid gap-2 p-4
            rounded-lg border border-tone-200 bg-white @3xl:hidden">
            <div class="data-table-heading flex items-start justify-between gap-3">
              <div class="data-table-identity flex items-center gap-3 min-w-0">
                <?php component('thumbnail', $thumbnail); ?>
                <div class="data-table-identity-content min-w-0">
                  <p class="data-table-name font-medium color-strong wrap-anywhere"><?= e($name); ?></p>
                  <p class="data-table-reference mt-0.5 text-sm color-muted wrap-anywhere"><?= e($registration); ?></p>
                </div>
              </div>
              <?php component('dropdown', $actions_menu); ?>
            </div>
            <div class="data-table-meta flex flex-wrap items-end gap-2 pt-2">
              <p class="data-table-reference flex flex-wrap items-center gap-3 min-w-0 text-xs color-muted">
                <?php component('badge', $badge); ?>
                <?= e($doctor['role']); ?>
              </p>
              <p class="data-table-amount ml-auto font-medium tabular-nums color-strong">
                <?= e($patient_count . ($patient_count === 1 ? ' patient' : ' patients')); ?>
              </p>
            </div>
          </div>

          <div class="data-table-columns hidden items-center gap-6 min-w-0 px-4 py-4
            <?= $index === 0 ? '' : 'border-t border-tone-100'; ?> hover:bg-tone-50 @3xl:flex">
            <div class="data-table-cell data-table-cell-selection hidden shrink-0 justify-center w-5 @3xl:flex">
              <?php component('forms/choice', [
                'id'           => 'doctors-select-' . $doctor_id,
                'label'        => 'Select doctor ' . $name,
                'type'         => 'checkbox',
                'value'        => $doctor_id,
                'label_hidden' => true,
                'js_hook'      => 'js-component-ui-overview-select-row',
              ]); ?>
            </div>
            <div class="data-table-content hidden gap-6 flex-1 min-w-0 @3xl:flex @3xl:items-center">
              <div class="data-table-cell data-table-cell-doctor flex items-center gap-3 <?= $columns['Doctor']; ?>">
                <?php component('thumbnail', $thumbnail); ?>
                <div class="data-table-identity min-w-0">
                  <h4 class="data-table-name font-medium color-strong wrap-anywhere">
                    <a href="<?= e($view_href); ?>"
                      class="data-table-link hover:underline focus-visible:outline-2 focus-visible:outline-blue-800">
                      <?= e($name); ?>
                    </a>
                  </h4>
                  <p class="data-table-reference mt-0.5 text-sm color-muted"><?= e($registration); ?></p>
                </div>
              </div>
              <div class="data-table-cell data-table-cell-role <?= $columns['Role']; ?>">
                <p class="data-table-label sr-only">Role</p>
                <p class="data-table-value color-default"><?= e($doctor['role']); ?></p>
              </div>
              <div class="data-table-cell data-table-cell-patients <?= $columns['Patients']; ?>">
                <p class="data-table-label sr-only">Patients</p>
                <p class="data-table-value font-medium tabular-nums color-strong"><?= e($patient_count); ?></p>
              </div>
              <div class="data-table-cell data-table-cell-status <?= $columns['Status']; ?>">
                <p class="data-table-label sr-only">Status</p>
                <?php component('badge', $badge); ?>
              </div>
              <div class="data-table-cell data-table-cell-actions flex items-center justify-end gap-1
                <?= $columns['Actions']; ?>">
                <?php foreach ($actions as $action): ?>
                  <?php component('tooltip', [
                    'id'              => 'doctors-tooltip-' . $action['key'] . '-' . $doctor_id,
                    'label'           => $action['label'],
                    'text'            => $action['label'],
                    'trigger_content' => static function () use ($action, $name): void {
                      component('button', [
                        'label'      => $action['label'],
                        'href'       => $action['href'],
                        'size'       => 'small',
                        'variant'    => 'icon-only',
                        'icon'       => $action['icon'],
                        'color'      => 'default',
                        'aria_label' => $action['label'] . ': ' . $name,
                      ]);
                    },
                  ]); ?>
                <?php endforeach; ?>
              </div>
            </div>
          </div>
        </li>
        <?php $index++; ?>
      <?php endforeach; ?>
    </ul>
  </div>
  <div class="data-table-footer py-6 border-t border-tone-100">
    <?php component('pagination', $pagination); ?>
  </div>
</section>
