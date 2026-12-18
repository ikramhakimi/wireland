<?php

/**
 * Page: Dashboard staff
 * Purpose: Everyone with a dashboard account: their roles, how many areas they can open and account status.
 * Structure: Data table (status views, sort, search in the topbar finder) with View and Edit Staff actions.
 * Data: includes/staff-data.php, includes/doctors-data.php (photo for staff with the Doctor role),
 *       roles and access areas from includes/staff.php. ?q, ?status, ?sort, ?page.
 */

require_once __DIR__ . '/../../../includes/staff.php';

$page_title        = 'Staff';
$page_description  = 'Manage staff accounts, roles and dashboard access.';
$page_current      = 'staff';
$page_subtitle     = 'Manage staff accounts, roles and dashboard access.';
$page_flush        = true;
$staff             = require __DIR__ . '/../../../includes/staff-data.php';
$doctors           = require __DIR__ . '/../../../includes/doctors-data.php';
$area_total        = count(staff_access_areas());

$statuses = [
  'active'   => ['label' => 'Active',   'tone' => 'positive'],
  'invited'  => ['label' => 'Invited',  'tone' => 'attention'],
  'disabled' => ['label' => 'Disabled', 'tone' => 'neutral'],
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

// Topbar: the title labels the page section, the finder searches staff and Add Staff replaces Register Client.
$page_topbar = [
  'title'    => $page_title,
  'title_id' => 'staff-title',
  'search'   => [
    'action' => asset_url('dashboard/staff/'),
    'field'  => [
      'id'          => 'dashboard-menu-search',
      'name'        => 'q',
      'label'       => 'Search Staff',
      'placeholder' => 'Search name, email or role',
      'value'       => $query,
    ],
  ],
  'actions'  => [
    ['label' => 'Add Staff', 'href' => asset_url('dashboard/staff-edit/'), 'color' => 'primary'],
  ],
];

// Status counts follow the search only, so each view shows how many staff it would list.
$matched_staff = array_filter($staff, static fn (array $member): bool => $query === ''
  || stripos($member['name'], $query) !== false
  || stripos($member['email'], $query) !== false
  || stripos(implode(' ', staff_role_labels($member['roles'])), $query) !== false);
$status_counts = ['' => count($matched_staff)];
foreach ($matched_staff as $member) {
  $status_counts[$member['status']] = ($status_counts[$member['status']] ?? 0) + 1;
}

$filtered_staff = array_filter($matched_staff, static fn (array $member): bool =>
  $status === '' || $member['status'] === $status);
if ($sort !== '') {
  uasort($filtered_staff, static fn (array $left, array $right): int =>
    strcasecmp($left['name'], $right['name']) * ($sort === 'asc' ? 1 : -1)
  );
}

$page_size    = 20;
$total_rows   = count($filtered_staff);
$total_pages  = (int) ceil($total_rows / $page_size);
$current_page = filter_var($_GET['page'] ?? null, FILTER_VALIDATE_INT) ?: 1;
$current_page = max(1, min($current_page, $total_pages));

$offset     = ($current_page - 1) * $page_size;
$page_rows  = array_slice($filtered_staff, $offset, $page_size, true);
$pagination = [
  'label'        => 'Staff pagination',
  'size'         => 'small',
  'guide_note'   => $total_rows > 0
    ? sprintf('Showing %d-%d of %d', $offset + 1, $offset + count($page_rows), $total_rows)
    : '',
  'current_page' => $current_page,
  'total_pages'  => $total_pages,
  'page_url'     => static fn (int $page): string => $page_url($page) . '#staff-table',
];

$status_views = [['value' => '', 'label' => 'All']];
foreach ($statuses as $value => $badge) {
  $status_views[] = ['value' => $value, 'label' => $badge['label']];
}
$sort_field  = [
  'id'           => 'staff-sort',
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
// Email shows only on wide tables (desktop); narrower tables keep the core columns.
$cell_class = 'items-center px-3';
$columns    = [
  'Staff'   => 'flex flex-1 min-w-0',
  'Role'    => 'flex w-44 shrink-0',
  'Email'   => 'hidden w-56 shrink-0 @5xl:flex',
  'Access'  => 'flex w-28 shrink-0',
  'Status'  => 'flex w-28 shrink-0',
  'Actions' => 'flex w-24 shrink-0 justify-end text-right',
];
$member_url = asset_url('dashboard/staff-member/');
$edit_url   = asset_url('dashboard/staff-edit/');
?>
<section class="@container min-w-0" aria-labelledby="staff-title">
  <div id="staff-table"
    class="data-table @container text-base js-component-ui-overview-table">
    <div class="data-table-toolbar flex flex-wrap items-center justify-between gap-x-4 gap-y-3 mx-5 my-2">
      <nav aria-label="Status views" class="data-table-views min-w-0 max-w-full overflow-x-auto">
        <ul class="data-table-view-list flex gap-1" role="list">
          <?php foreach ($status_views as $view): ?>
            <?php
            $is_current = $status === $view['value'];
            $view_url   = $page_url(1, ['status' => $view['value']]) . '#staff-table';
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

      <form method="get" action="<?= asset_url('dashboard/staff/'); ?>" aria-label="Filter staff"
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

    <?php // The page scrolls in the window; the column header sticks to the top of the viewport from lg. ?>
    <div class="data-table-scroll">
      <div class="data-table-header hidden @3xl:flex lg:sticky lg:top-0 lg:z-1 bg-tone-50 border-y border-tone-200">
        <div class="data-table-header-row flex items-center w-full px-2 text-sm font-medium color-muted">
          <div aria-hidden="true" class="data-table-headings hidden flex-1 min-w-0 divide-x divide-tone-200 @3xl:flex">
            <?php foreach ($columns as $label => $class): ?>
              <span class="data-table-heading <?= e($cell_class . ' py-2 ' . $class); ?>"><?= e($label); ?></span>
            <?php endforeach; ?>
          </div>
        </div>
      </div>

      <?php if ($page_rows === []): ?>
        <p class="data-table-empty px-4 py-4 color-muted md:px-6">No matching staff. Try a different search or filter.</p>
      <?php endif; ?>

      <ul class="data-table-list px-4 @3xl:px-0 @3xl:divide-y @3xl:divide-tone-200" role="list">
        <?php $index = 0; ?>
        <?php foreach ($page_rows as $staff_id => $member): ?>
          <?php
          $name         = $member['name'];
          $role_label   = implode(' · ', staff_role_labels($member['roles']));
          $access_count = count(staff_access_labels($member['access']));
          $access_label = $access_count === $area_total ? 'All areas' : $access_count . ' of ' . $area_total;
          $badge        = $statuses[$member['status']] ?? $statuses['active'];
          $view_href    = $member_url . '?id=' . rawurlencode($staff_id);
          $edit_href    = $edit_url . '?id=' . rawurlencode($staff_id);
          $thumbnail    = [
            'type'  => 'avatar',
            'size'  => '24',
            'src'   => $doctors[$member['doctor_id'] ?? '']['image'] ?? '',
            'class' => 'shrink-0',
          ];
          $edit_item     = ['label' => 'Edit Staff', 'icon' => 'edit-line', 'href' => $edit_href];
          $more_menu     = [
            'id'            => 'staff-actions-' . $staff_id,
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
            'id'     => 'staff-record-actions-' . $staff_id,
            'groups' => [
              ['items' => [['label' => 'View Staff', 'icon' => 'eye-line', 'href' => $view_href], $edit_item]],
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
                      <?= e($member['email']); ?>
                    </p>
                  </div>
                </div>
                <?php component('dropdown', $record_menu); ?>
              </div>
              <div class="data-table-meta flex flex-wrap items-end gap-2 pt-2">
                <p class="data-table-reference flex flex-wrap items-center gap-3 min-w-0 text-xs color-muted">
                  <?php component('badge', $badge); ?>
                  <?= e($role_label); ?>
                </p>
                <p class="data-table-amount ml-auto font-medium tabular-nums color-strong">
                  <?= e($access_label); ?>
                </p>
              </div>
            </div>

            <div class="data-table-columns hidden min-w-0 px-2 hover:bg-tone-50 @3xl:flex">
              <div class="data-table-content hidden flex-1 min-w-0 min-h-10 divide-x divide-tone-200 @3xl:flex">
                <div class="data-table-cell data-table-cell-staff gap-3 <?= $cell_class; ?> <?= $columns['Staff']; ?>">
                  <?php component('thumbnail', $thumbnail); ?>
                  <h4 class="data-table-name min-w-0 font-medium color-strong wrap-anywhere">
                    <a href="<?= e($view_href); ?>"
                      class="data-table-link hover:underline focus-visible:outline-2 focus-visible:outline-blue-800">
                      <?= e($name); ?>
                    </a>
                  </h4>
                </div>
                <div class="data-table-cell data-table-cell-role <?= $cell_class; ?> <?= $columns['Role']; ?>">
                  <p class="data-table-label sr-only">Role</p>
                  <p class="data-table-value truncate"><?= e($role_label); ?></p>
                </div>
                <div class="data-table-cell data-table-cell-email <?= $cell_class; ?> <?= $columns['Email']; ?>">
                  <p class="data-table-label sr-only">Email</p>
                  <p class="data-table-reference truncate color-muted"><?= e($member['email']); ?></p>
                </div>
                <div class="data-table-cell data-table-cell-access <?= $cell_class; ?> <?= $columns['Access']; ?>">
                  <p class="data-table-label sr-only">Access</p>
                  <p class="data-table-value tabular-nums"><?= e($access_label); ?></p>
                </div>
                <div class="data-table-cell data-table-cell-status <?= $cell_class; ?> <?= $columns['Status']; ?>">
                  <p class="data-table-label sr-only">Status</p>
                  <?php component('badge', $badge); ?>
                </div>
                <div class="data-table-cell data-table-cell-actions <?= $cell_class; ?> <?= $columns['Actions']; ?>">
                  <?php component('tooltip', [
                    'id'              => 'staff-tooltip-view-' . $staff_id,
                    'label'           => 'View Staff',
                    'text'            => 'View Staff',
                    'trigger_content' => static function () use ($name, $view_href): void {
                      component('button', [
                        'label'      => 'View Staff',
                        'href'       => $view_href,
                        'size'       => 'small',
                        'variant'    => 'icon-only',
                        'icon'       => 'eye-line',
                        'color'      => 'ghost',
                        'aria_label' => 'View Staff: ' . $name,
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
