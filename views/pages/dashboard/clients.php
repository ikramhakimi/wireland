<?php

$page_title        = 'Clients';
$page_description  = 'Client directory and follow-up overview.';
$page_current      = 'clients';
$page_flush        = true;
$page_full_width   = true;
$directory         = require __DIR__ . '/../../../includes/dashboard-clients-state.php';
$registered        = $_SESSION['dashboard_client_registered'] ?? false;
unset($_SESSION['dashboard_client_registered']);

// Default topbar (title, finder, Register Client); the title labels the page section and the finder keeps the
// current search, since it is the only client search on this page.
$page_topbar = [
  'title'    => $page_title,
  'title_id' => 'clients-title',
  'search'   => [
    'action' => asset_url('dashboard/clients/'),
    'field'  => [
      'id'          => 'dashboard-menu-search',
      'name'        => 'q',
      'label'       => 'Search Clients',
      'placeholder' => 'Search name, ID, email or phone',
      'value'       => $directory['query'],
    ],
  ],
];
$page_header = [
  'title'    => $page_title,
  'title_id' => 'clients-title',
  'actions'  => [
    ['label' => 'Register Client', 'href' => asset_url('dashboard/client-register/'), 'color' => 'primary'],
  ],
];

$assessment_views = [
  ['value' => '',               'label' => 'All'],
  ['value' => 'Pending Review', 'label' => 'Pending Review'],
  ['value' => 'Reviewed',       'label' => 'Reviewed'],
  ['value' => 'Not Submitted',  'label' => 'Not Submitted'],
];
// Assessment views sit in the layout subtoolbar, which stays put while the table scrolls.
$page_tabs        = [
  'id'            => 'clients-views',
  'label'         => 'Assessment views',
  'mode'          => 'links',
  'active'        => 'all',
  'count_variant' => 'plain',
  'items'         => [],
];
foreach ($assessment_views as $view) {
  $view_key = $view['value'] === '' ? 'all' : strtolower(str_replace(' ', '-', $view['value']));

  $page_tabs['items'][$view_key] = [
    'label' => $view['label'],
    'href'  => $directory['page_url'](1, ['assessment' => $view['value']]),
    'count' => $directory['counts']['assessment'][$view['value']] ?? 0,
  ];
  if ($directory['assessment'] === $view['value']) {
    $page_tabs['active'] = $view_key;
  }
}

// Gender shows as a small coloured icon beside the name; the sr-only label carries it for screen readers.
$sex_icons        = [
  'male'   => ['icon' => 'men-line',   'class' => 'text-blue-600', 'label' => 'Male'],
  'female' => ['icon' => 'women-line', 'class' => 'text-pink-500', 'label' => 'Female'],
];
// Assessment as coloured text, not a badge. Desktop shows Not Submitted as a muted dash; mobile records name it
// in muted text.
$status_colors    = [
  'Pending Review' => 'color-warning',
  'Reviewed'       => 'color-positive',
  'Not Submitted'  => 'color-muted',
];
// Cells pad themselves instead of using a gap, so the column dividers sit centred between columns.
// Doctor and Treatment show only on wide tables (desktop); narrower tables keep the core three columns.
// Desktop rows drop the phone to give names room; the finder still searches it.
// Treatment tells doctors what the client is on and ops what to refill, without opening the client page.
$cell_class       = 'items-center px-3';
$columns          = [
  'Client'         => 'flex flex-1 min-w-0',
  'Doctor'         => 'hidden w-40 shrink-0 @5xl:flex',
  'Treatment'      => 'hidden w-40 shrink-0 @5xl:flex',
  'Next Follow-up' => 'flex w-40 shrink-0',
  'Assessment'     => 'flex w-40 shrink-0',
];
$pagination       = [
  'label'        => 'Client pagination',
  'size'         => 'small',
  'guide_note'   => $directory['total'] > 0
    ? sprintf('Showing %d-%d of %d', $directory['first'], $directory['last'], $directory['total'])
    : '',
  'current_page' => $directory['page_number'],
  'total_pages'  => $directory['page_count'],
  'page_url'     => static fn (int $page): string => $directory['page_url']($page) . '#clients-table',
];
$client_url      = asset_url('dashboard/client/');
$id_link_class    = 'data-table-reference shrink-0 tabular-nums color-muted hover:underline hover:color-strong '
  . 'focus-visible:outline-2 focus-visible:outline-blue-800';
$doctors          = require __DIR__ . '/../../../includes/doctors-data.php';
?>
<section class="@container min-w-0" aria-labelledby="clients-title">
  <?php if ($registered): ?>
    <p role="status" class="section-status mb-4 px-4 text-base color-strong md:px-6">Client registered.</p>
  <?php endif; ?>

  <div id="clients-table"
    class="data-table @container text-base">
    <?php // The page scrolls in the window; the column header sticks to the top of the viewport from lg. ?>
    <div class="data-table-scroll">
      <div class="data-table-header hidden @3xl:flex lg:sticky lg:top-0 lg:z-1 bg-tone-50 border-b border-tone-200">
        <div class="data-table-header-row flex items-center w-full px-2 text-sm font-medium color-muted">
          <div aria-hidden="true" class="data-table-headings hidden flex-1 min-w-0 divide-x divide-tone-200 @3xl:flex">
            <?php foreach ($columns as $label => $class): ?>
              <span class="data-table-heading <?= e($cell_class . ' py-2 ' . $class); ?>"><?= e($label); ?></span>
            <?php endforeach; ?>
          </div>
        </div>
      </div>

      <?php if ($directory['rows'] === []): ?>
        <p class="data-table-empty px-4 py-4 color-muted md:px-6">No matching clients. Try a different search or filter.</p>
      <?php endif; ?>

      <ul class="data-table-list px-4 @3xl:px-0 @3xl:divide-y @3xl:divide-tone-200" role="list">
        <?php foreach ($directory['rows'] as $index => $client): ?>
          <?php
          $name            = $client['name'];
          $view_href       = $client_url . '?id=' . rawurlencode($client['id']);
          $status_color    = $status_colors[$client['assessment']] ?? 'color-default';
          $follow_up_date  = $client['next_follow_up'] !== null
            ? (new DateTimeImmutable($client['next_follow_up']))->format('M j')
            : 'Not scheduled';
          $follow_up_color = $client['next_follow_up'] === null ? 'color-muted'
            : ($client['follow_up_status'] === 'Overdue' ? 'color-negative' : 'color-default');
          $doctor_name     = $doctors[$client['doctor'] ?? '']['short_name'] ?? '';
          $treatment       = $client['treatment'] === 'No treatment recorded' ? '' : $client['treatment'];
          $sex_icon        = $sex_icons[$client['sex'] ?? ''] ?? null;
          $record_menu     = [
            'id'            => 'clients-record-actions-' . $client['id'],
            'label'         => 'More Actions',
            'aria_label'    => 'More Actions: ' . $name,
            'trigger'       => 'icon',
            'trigger_color' => 'ghost',
            'size'          => 'small',
            'align'         => 'end',
            'groups'        => [
              [
                'items' => [
                  ['label' => 'View Client', 'icon' => 'eye-line', 'href' => $view_href],
                  ['label' => 'Edit Client', 'icon' => 'edit-line'],
                ],
              ],
              ['items' => [['label' => 'Schedule Follow-up'], ['label' => 'Archive Client']]],
              ['items' => [['label' => 'Delete', 'destructive' => true]]],
            ],
          ];
          ?>
          <li class="data-table-row">
            <div class="data-table-record<?= $index === 0 ? '' : ' mt-3'; ?> grid gap-2 p-4
              rounded-lg border border-tone-200 bg-white @3xl:hidden">
              <div class="data-table-heading flex items-start justify-between gap-3">
                <p class="data-table-identity flex items-center gap-2 min-w-0">
                  <a href="<?= e($view_href); ?>" class="<?= e($id_link_class); ?>"><?= e($client['id']); ?></a>
                  <?php if ($sex_icon !== null): ?>
                    <?php svg($sex_icon['icon'], 'data-table-sex size-4 shrink-0 ' . $sex_icon['class']); ?>
                    <span class="sr-only"><?= e($sex_icon['label']); ?></span>
                  <?php endif; ?>
                  <span class="data-table-name min-w-0 font-medium color-strong wrap-anywhere"><?= e($name); ?></span>
                </p>
                <?php component('dropdown', $record_menu); ?>
              </div>
              <div class="data-table-meta flex flex-wrap items-end gap-2 pt-2">
                <p class="data-table-reference flex flex-wrap items-center gap-3 min-w-0 text-sm color-muted">
                  <span class="data-table-status <?= e($status_color); ?>"><?= e($client['assessment']); ?></span>
                  <?php if ($client['next_follow_up'] !== null): ?>
                    <span class="data-table-follow-up">
                      Follow-up <time class="tabular-nums <?= e($follow_up_color); ?>"><?= e($follow_up_date); ?></time>
                    </span>
                  <?php endif; ?>
                </p>
              </div>
            </div>

            <div class="data-table-columns hidden min-w-0 px-2 hover:bg-tone-50 @3xl:flex">
              <div class="data-table-content hidden flex-1 min-w-0 min-h-10 divide-x divide-tone-200 @3xl:flex">
                <div class="data-table-cell data-table-cell-client gap-2 <?= $cell_class; ?> <?= $columns['Client']; ?>">
                  <a href="<?= e($view_href); ?>" class="<?= e($id_link_class); ?>"><?= e($client['id']); ?></a>
                  <?php if ($sex_icon !== null): ?>
                    <?php svg($sex_icon['icon'], 'data-table-sex size-4 shrink-0 ' . $sex_icon['class']); ?>
                    <span class="sr-only"><?= e($sex_icon['label']); ?></span>
                  <?php endif; ?>
                  <h4 class="data-table-name min-w-0 font-medium color-strong wrap-anywhere">
                    <a href="<?= e($view_href); ?>"
                      class="data-table-link hover:underline focus-visible:outline-2 focus-visible:outline-blue-800">
                      <?= e($name); ?>
                    </a>
                  </h4>
                </div>
                <div class="data-table-cell data-table-cell-doctor <?= $cell_class; ?> <?= $columns['Doctor']; ?>">
                  <p class="data-table-label sr-only">Doctor</p>
                  <?php if ($doctor_name !== ''): ?>
                    <p class="data-table-value truncate"><?= e($doctor_name); ?></p>
                  <?php else: ?>
                    <p class="data-table-value font-light color-muted">
                      <span aria-hidden="true">&mdash;</span><span class="sr-only">Not assigned</span>
                    </p>
                  <?php endif; ?>
                </div>
                <div class="data-table-cell data-table-cell-treatment <?= $cell_class; ?> <?= $columns['Treatment']; ?>">
                  <p class="data-table-label sr-only">Treatment</p>
                  <?php if ($treatment !== ''): ?>
                    <p class="data-table-value min-w-0 truncate" title="<?= e($treatment); ?>"><?= e($treatment); ?></p>
                  <?php else: ?>
                    <p class="data-table-value font-light color-muted">
                      <span aria-hidden="true">&mdash;</span><span class="sr-only">No treatment recorded</span>
                    </p>
                  <?php endif; ?>
                </div>
                <div class="data-table-cell data-table-cell-follow-up <?= $cell_class; ?> <?= $columns['Next Follow-up']; ?>">
                  <p class="data-table-label sr-only">Next Follow-up</p>
                  <?php if ($client['next_follow_up'] !== null): ?>
                    <p class="data-table-value tabular-nums <?= e($follow_up_color); ?>"><?= e($follow_up_date); ?></p>
                  <?php else: ?>
                    <p class="data-table-value font-light color-muted">
                      <span aria-hidden="true">&mdash;</span><span class="sr-only">Not scheduled</span>
                    </p>
                  <?php endif; ?>
                </div>
                <div class="data-table-cell data-table-cell-assessment <?= $cell_class; ?> <?= $columns['Assessment']; ?>">
                  <p class="data-table-label sr-only">Assessment</p>
                  <?php if ($client['assessment'] !== 'Not Submitted'): ?>
                    <p class="data-table-value whitespace-nowrap <?= e($status_color); ?>"><?= e($client['assessment']); ?></p>
                  <?php else: ?>
                    <p class="data-table-value font-light color-muted">
                      <span aria-hidden="true">&mdash;</span><span class="sr-only">Not submitted</span>
                    </p>
                  <?php endif; ?>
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
