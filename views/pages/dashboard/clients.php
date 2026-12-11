<?php

$page_title        = 'Clients';
$page_description  = 'Client directory and follow-up overview.';
$page_current      = 'clients';
$page_flush        = true;
$page_fit_viewport = true;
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
  'title'       => $page_title,
  'title_id'    => 'clients-title',
  'description' => 'Find client records and keep track of follow-ups.',
  'actions'     => [
    ['label' => 'Register Client', 'href' => asset_url('dashboard/client-register/'), 'color' => 'primary'],
  ],
];

$assessment_views = [
  ['value' => '',               'label' => 'All'],
  ['value' => 'Pending Review', 'label' => 'Pending Review'],
  ['value' => 'Reviewed',       'label' => 'Reviewed'],
  ['value' => 'Not Submitted',  'label' => 'Not Submitted'],
];
$follow_up_field  = [
  'id'           => 'clients-follow-up',
  'type'         => 'select',
  'size'         => 'small',
  'name'         => 'follow_up',
  'label'        => 'Follow-up',
  'label_hidden' => true,
  'value'        => $directory['follow_up'],
  'options'      => [
    ['value' => '',              'label' => 'All Follow-ups'],
    ['value' => 'Due',           'label' => 'Due Today'],
    ['value' => 'Overdue',       'label' => 'Overdue'],
    ['value' => 'Upcoming',      'label' => 'Upcoming'],
    ['value' => 'Not Scheduled', 'label' => 'Not Scheduled'],
  ],
];
$view_class       = 'data-table-view flex items-center gap-1 min-h-8 leading-8 px-2.5 text-base whitespace-nowrap rounded-md '
  . 'focus-visible:outline-2 focus-visible:outline-blue-800';
$view_states      = [
  'current' => 'bg-tone-100 color-strong ring-1 ring-inset ring-tone-300',
  'default' => 'color-default hover:bg-tone-100 hover:color-strong',
];

// Gender shows as a small coloured icon beside the name; the sr-only label carries it for screen readers.
$sex_icons        = [
  'male'   => ['icon' => 'men-line',   'class' => 'text-blue-600', 'label' => 'Male'],
  'female' => ['icon' => 'women-line', 'class' => 'text-pink-500', 'label' => 'Female'],
];
$assessment_tones = [
  'Pending Review' => 'attention',
  'Reviewed'       => 'positive',
  'Not Submitted'  => 'neutral',
];
// Cells pad themselves instead of using a gap, so the column dividers sit centred between columns.
// Phone and Doctor show only on wide tables (desktop); narrower tables keep the core five columns.
$cell_class       = 'items-center px-3';
$columns          = [
  'Client'        => 'flex flex-1 min-w-0',
  'Phone'          => 'hidden w-40 shrink-0 @5xl:flex',
  'Doctor'         => 'hidden w-40 shrink-0 @5xl:flex',
  'Next Follow-up' => 'flex w-40 shrink-0',
  'Assessment'     => 'flex w-40 shrink-0',
  'Actions'        => 'flex w-24 shrink-0 justify-end text-right',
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
<section class="@container min-w-0 lg:flex lg:flex-col lg:flex-1 lg:min-h-0" aria-labelledby="clients-title">
  <?php // component('dashboard/header', $page_header); ?>
  <?php if ($registered): ?>
    <p role="status" class="section-status mb-4 px-4 text-base color-strong md:px-6">Client registered.</p>
  <?php endif; ?>

  <div id="clients-table"
    class="data-table @container text-base lg:flex lg:flex-col lg:flex-1 lg:min-h-0 js-component-ui-overview-table">
    <div class="data-table-toolbar flex flex-wrap items-center justify-between gap-x-4 gap-y-3 mx-4 my-2">
      <nav aria-label="Assessment views" class="data-table-views min-w-0 max-w-full overflow-x-auto">
        <ul class="data-table-view-list flex gap-1" role="list">
          <?php foreach ($assessment_views as $view): ?>
            <?php
            $is_current = $directory['assessment'] === $view['value'];
            $view_url   = $directory['page_url'](1, ['assessment' => $view['value']]) . '#clients-table';
            $view_count = $directory['counts']['assessment'][$view['value']] ?? 0;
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

      <form method="get" action="<?= asset_url('dashboard/clients/'); ?>" aria-label="Filter clients"
        class="data-table-filters flex gap-2 w-full min-w-0 sm:w-auto js-component-ui-overview-filters">
        <?php // The topbar finder owns the search; keep it and the assessment view when the follow-up filter changes. ?>
        <?php if ($directory['query'] !== ''): ?>
          <input type="hidden" name="q" value="<?= e($directory['query']); ?>">
        <?php endif; ?>
        <input type="hidden" name="per_page" value="<?= e($directory['per_page']); ?>">
        <?php if ($directory['assessment'] !== ''): ?>
          <input type="hidden" name="assessment" value="<?= e($directory['assessment']); ?>">
        <?php endif; ?>
        <div class="data-table-filter shrink-0">
          <?php component('forms/field', $follow_up_field); ?>
        </div>
      </form>
    </div>

    <?php // From lg the panel fits the viewport, so the list scrolls here and the column header sticks to its top. ?>
    <div tabindex="0" role="region" aria-label="Client list"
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

      <?php if ($directory['rows'] === []): ?>
        <p class="data-table-empty px-4 py-4 color-muted md:px-6">No matching clients. Try a different search or filter.</p>
      <?php endif; ?>

      <ul class="data-table-list px-4 @3xl:px-0 @3xl:divide-y @3xl:divide-tone-200" role="list">
        <?php foreach ($directory['rows'] as $index => $client): ?>
          <?php
          $name            = $client['name'];
          $view_href       = $client_url . '?id=' . rawurlencode($client['id']);
          $badge           = ['label' => $client['assessment'], 'tone' => $assessment_tones[$client['assessment']] ?? 'neutral'];
          $follow_up_date  = $client['next_follow_up'] !== null
            ? (new DateTimeImmutable($client['next_follow_up']))->format('j M Y')
            : 'Not scheduled';
          $follow_up_color = $client['next_follow_up'] === null ? 'color-muted'
            : ($client['follow_up_status'] === 'Overdue' ? 'color-negative' : 'color-default');
          $doctor_name     = $doctors[$client['doctor'] ?? '']['short_name'] ?? '';
          $sex_icon        = $sex_icons[$client['sex'] ?? ''] ?? null;
          $edit_item       = ['label' => 'Edit Client', 'icon' => 'edit-line'];
          $more_groups     = [
            ['items' => [['label' => 'Schedule Follow-up'], ['label' => 'Archive Client']]],
            ['items' => [['label' => 'Delete', 'destructive' => true]]],
          ];
          $more_menu       = [
            'id'            => 'clients-actions-' . $client['id'],
            'label'         => 'More Actions',
            'aria_label'    => 'More Actions: ' . $name,
            'trigger'       => 'icon',
            'trigger_color' => 'ghost',
            'size'          => 'small',
            'align'         => 'end',
            'groups'        => [['items' => [$edit_item]], ...$more_groups],
          ];
          // Mobile records have no icon buttons, so their menu also carries View.
          $record_menu     = array_replace($more_menu, [
            'id'     => 'clients-record-actions-' . $client['id'],
            'groups' => [
              ['items' => [['label' => 'View Client', 'icon' => 'eye-line', 'href' => $view_href], $edit_item]],
              ...$more_groups,
            ],
          ]);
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
                <p class="data-table-reference flex flex-wrap items-center gap-3 min-w-0 text-xs color-muted">
                  <?php component('badge', $badge); ?>
                  <span class="data-table-follow-up">
                    Follow-up <time class="font-medium tabular-nums <?= e($follow_up_color); ?>"><?= e($follow_up_date); ?></time>
                  </span>
                </p>
              </div>
            </div>

            <div class="data-table-columns hidden min-w-0 px-1 hover:bg-tone-50 @3xl:flex">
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
                <div class="data-table-cell data-table-cell-phone <?= $cell_class; ?> <?= $columns['Phone']; ?>">
                  <p class="data-table-label sr-only">Phone</p>
                  <p class="data-table-value tabular-nums whitespace-nowrap"><?= e($client['phone']); ?></p>
                </div>
                <div class="data-table-cell data-table-cell-doctor <?= $cell_class; ?> <?= $columns['Doctor']; ?>">
                  <p class="data-table-label sr-only">Doctor</p>
                  <?php if ($doctor_name !== ''): ?>
                    <p class="data-table-value truncate"><?= e($doctor_name); ?></p>
                  <?php else: ?>
                    <p class="data-table-value color-muted">
                      <span aria-hidden="true">&mdash;</span><span class="sr-only">Not assigned</span>
                    </p>
                  <?php endif; ?>
                </div>
                <div class="data-table-cell data-table-cell-follow-up <?= $cell_class; ?> <?= $columns['Next Follow-up']; ?>">
                  <p class="data-table-label sr-only">Next Follow-up</p>
                  <?php if ($client['next_follow_up'] !== null): ?>
                    <p class="data-table-value tabular-nums <?= e($follow_up_color); ?>"><?= e($follow_up_date); ?></p>
                  <?php else: ?>
                    <p class="data-table-value color-muted">
                      <span aria-hidden="true">&mdash;</span><span class="sr-only">Not scheduled</span>
                    </p>
                  <?php endif; ?>
                </div>
                <div class="data-table-cell data-table-cell-assessment <?= $cell_class; ?> <?= $columns['Assessment']; ?>">
                  <p class="data-table-label sr-only">Assessment</p>
                  <?php component('badge', $badge); ?>
                </div>
                <div class="data-table-cell data-table-cell-actions <?= $cell_class; ?> <?= $columns['Actions']; ?>">
                  <?php component('tooltip', [
                    'id'              => 'clients-tooltip-view-' . $client['id'],
                    'label'           => 'View Client',
                    'text'            => 'View Client',
                    'trigger_content' => static function () use ($client, $name, $view_href): void {
                      component('button', [
                        'label'         => 'View Client',
                        'href'          => $view_href,
                        'size'          => 'small',
                        'variant'       => 'icon-only',
                        'icon'          => 'eye-line',
                        'color'         => 'ghost',
                        'aria_label'    => 'View Client: ' . $name,
                        'aria_controls' => 'preview-' . $client['id'],
                        'js_hook'       => 'js-component-clients-preview',
                      ]);
                    },
                  ]); ?>
                  <?php component('dropdown', $more_menu); ?>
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
<?php foreach ($directory['rows'] as $client): ?>
  <?php component('drawer', [
    'id'          => 'preview-' . $client['id'],
    'title'       => $client['name'],
    'description' => $client['id'],
    'content'     => static function () use ($client): void {
      component('dashboard/client-summary', ['client' => $client]);
    },
    'actions'     => static function () use ($client): void {
      component('button', [
        'label' => 'View Full Client Details',
        'href'  => asset_url('dashboard/client/') . '?id=' . rawurlencode($client['id']),
      ]);
    },
  ]); ?>
<?php endforeach; ?>
