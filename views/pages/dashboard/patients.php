<?php

$page_title       = 'Patients';
$page_description = 'Patient directory and follow-up overview.';
$page_current     = 'patients';
$page_flush       = true;
$directory        = require __DIR__ . '/../../../includes/dashboard-patients-state.php';
$registered       = $_SESSION['dashboard_patient_registered'] ?? false;
unset($_SESSION['dashboard_patient_registered']);

$page_header = [
  'title'       => $page_title,
  'title_id'    => 'patients-title',
  'description' => 'Find patient records and keep track of follow-ups.',
  'actions'     => [
    ['label' => 'Register Patient', 'href' => asset_url('dashboard/patient-register/'), 'color' => 'primary'],
  ],
];

$search = [
  'id'           => 'patients-search',
  'variant'      => 'finder',
  'size'         => 'small',
  'name'         => 'q',
  'label'        => 'Search Patients',
  'label_hidden' => true,
  'placeholder'  => 'Search name, ID, email or phone',
  'value'        => $directory['query'],
];
$assessment_views = [
  ['value' => '',               'label' => 'All'],
  ['value' => 'Pending Review', 'label' => 'Pending Review'],
  ['value' => 'Reviewed',       'label' => 'Reviewed'],
  ['value' => 'Not Submitted',  'label' => 'Not Submitted'],
];
$follow_up_field  = [
  'id'           => 'patients-follow-up',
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

$assessment_tones = [
  'Pending Review' => 'attention',
  'Reviewed'       => 'positive',
  'Not Submitted'  => 'neutral',
];
$columns          = [
  'ID'             => 'w-20 shrink-0',
  'Patient'        => 'flex-1 min-w-0',
  'Next Follow-up' => 'w-40 shrink-0 text-right',
  'Assessment'     => 'w-40 shrink-0 text-right',
  'Actions'        => 'w-20 shrink-0 text-right',
];
$pagination       = [
  'label'        => 'Patient pagination',
  'guide_note'   => $directory['total'] > 0
    ? sprintf('Showing %d-%d of %d', $directory['first'], $directory['last'], $directory['total'])
    : '',
  'current_page' => $directory['page_number'],
  'total_pages'  => $directory['page_count'],
  'page_url'     => static fn (int $page): string => $directory['page_url']($page) . '#patients-table',
];
$patient_url      = asset_url('dashboard/patient/');
?>
<section class="@container min-w-0" aria-labelledby="patients-title">
  <?php // component('dashboard/header', $page_header); ?>
  <?php if ($registered): ?>
    <p role="status" class="section-status mb-4 px-4 text-base color-strong md:px-6">Patient registered.</p>
  <?php endif; ?>

  <div id="patients-table" class="data-table @container text-base js-component-ui-overview-table">
    <div class="data-table-toolbar flex flex-wrap items-center justify-between gap-x-4 gap-y-3 my-3 px-4">
      <nav aria-label="Assessment views" class="data-table-views min-w-0 max-w-full overflow-x-auto">
        <ul class="data-table-view-list flex gap-1" role="list">
          <?php foreach ($assessment_views as $view): ?>
            <?php
            $is_current = $directory['assessment'] === $view['value'];
            $view_url   = $directory['page_url'](1, ['assessment' => $view['value']]) . '#patients-table';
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

      <form method="get" action="<?= asset_url('dashboard/patients/'); ?>" aria-label="Filter patients"
        class="data-table-filters flex gap-2 w-full min-w-0 sm:w-auto js-component-ui-overview-filters">
        <input type="hidden" name="per_page" value="<?= e($directory['per_page']); ?>">
        <?php if ($directory['assessment'] !== ''): ?>
          <input type="hidden" name="assessment" value="<?= e($directory['assessment']); ?>">
        <?php endif; ?>
        <div class="data-table-search flex-1 min-w-0">
          <?php component('forms/input-group', $search); ?>
        </div>
        <div class="data-table-filter shrink-0">
          <?php component('forms/field', $follow_up_field); ?>
        </div>
      </form>
    </div>

    <div class="data-table-header hidden @3xl:flex bg-tone-50 border-b border-tone-200">
      <div class="data-table-header-row flex items-center gap-6 w-full px-4 py-2 text-sm font-medium color-muted">
        <div aria-hidden="true" class="data-table-headings hidden gap-6 flex-1 min-w-0 @3xl:flex">
          <?php foreach ($columns as $label => $class): ?>
            <span class="data-table-heading <?= e($class); ?>"><?= e($label); ?></span>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <?php if ($directory['rows'] === []): ?>
      <p class="data-table-empty px-4 py-4 color-muted md:px-6">No matching patients. Try a different search or filter.</p>
    <?php endif; ?>

    <ul class="data-table-list px-4 @3xl:px-0 @3xl:divide-y @3xl:divide-tone-100" role="list">
      <?php foreach ($directory['rows'] as $index => $patient): ?>
        <?php
        $name            = $patient['name'];
        $view_href       = $patient_url . '?id=' . rawurlencode($patient['id']);
        $badge           = ['label' => $patient['assessment'], 'tone' => $assessment_tones[$patient['assessment']] ?? 'neutral'];
        $follow_up_date  = $patient['next_follow_up'] !== null
          ? (new DateTimeImmutable($patient['next_follow_up']))->format('j M Y')
          : 'Not scheduled';
        $follow_up_color = $patient['next_follow_up'] === null ? 'color-muted'
          : ($patient['follow_up_status'] === 'Overdue' ? 'color-negative' : 'color-default');
        $thumbnail       = patient_avatar($patient['sex'] ?? '', '24', 'shrink-0');
        $edit_item       = ['label' => 'Edit Patient', 'icon' => 'edit-line'];
        $more_groups     = [
          ['items' => [['label' => 'Schedule Follow-up'], ['label' => 'Archive Patient']]],
          ['items' => [['label' => 'Delete', 'destructive' => true]]],
        ];
        $more_menu       = [
          'id'         => 'patients-actions-' . $patient['id'],
          'label'      => 'More Actions',
          'aria_label' => 'More Actions: ' . $name,
          'trigger'    => 'icon',
          'size'       => 'small',
          'align'      => 'end',
          'groups'     => [['items' => [$edit_item]], ...$more_groups],
        ];
        // Mobile records have no icon buttons, so their menu also carries View.
        $record_menu     = array_replace($more_menu, [
          'id'     => 'patients-record-actions-' . $patient['id'],
          'groups' => [
            ['items' => [['label' => 'View Patient', 'icon' => 'eye-line', 'href' => $view_href], $edit_item]],
            ...$more_groups,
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
                  <p class="data-table-reference mt-0.5 text-base color-muted wrap-anywhere"><?= e($patient['id']); ?></p>
                </div>
              </div>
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

          <div class="data-table-columns hidden items-center gap-6 min-w-0 px-4 py-2 hover:bg-tone-50 @3xl:flex">
            <div class="data-table-content hidden gap-6 flex-1 min-w-0 @3xl:flex @3xl:items-center">
              <div class="data-table-cell data-table-cell-id <?= $columns['ID']; ?>">
                <p class="data-table-label sr-only">ID</p>
                <p class="data-table-reference tabular-nums color-muted"><?= e($patient['id']); ?></p>
              </div>
              <div class="data-table-cell data-table-cell-patient flex items-center gap-3 <?= $columns['Patient']; ?>">
                <?php component('thumbnail', $thumbnail); ?>
                <h4 class="data-table-name min-w-0 font-medium color-strong wrap-anywhere">
                  <a href="<?= e($view_href); ?>"
                    class="data-table-link hover:underline focus-visible:outline-2 focus-visible:outline-blue-800">
                    <?= e($name); ?>
                  </a>
                </h4>
              </div>
              <div class="data-table-cell data-table-cell-follow-up <?= $columns['Next Follow-up']; ?>">
                <p class="data-table-label sr-only">Next Follow-up</p>
                <p class="data-table-value tabular-nums <?= e($follow_up_color); ?>"><?= e($follow_up_date); ?></p>
              </div>
              <div class="data-table-cell data-table-cell-assessment <?= $columns['Assessment']; ?>">
                <p class="data-table-label sr-only">Assessment</p>
                <?php component('badge', $badge); ?>
              </div>
              <div class="data-table-cell data-table-cell-actions flex items-center justify-end gap-1
                <?= $columns['Actions']; ?>">
                <?php component('tooltip', [
                  'id'              => 'patients-tooltip-view-' . $patient['id'],
                  'label'           => 'View Patient',
                  'text'            => 'View Patient',
                  'trigger_content' => static function () use ($patient, $name, $view_href): void {
                    component('button', [
                      'label'         => 'View Patient',
                      'href'          => $view_href,
                      'size'          => 'small',
                      'variant'       => 'icon-only',
                      'icon'          => 'eye-line',
                      'color'         => 'default',
                      'aria_label'    => 'View Patient: ' . $name,
                      'aria_controls' => 'preview-' . $patient['id'],
                      'js_hook'       => 'js-component-patients-preview',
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
  <div class="data-table-footer px-4 py-6 border-t border-tone-100 md:px-6">
    <?php component('pagination', $pagination); ?>
  </div>
</section>
<?php foreach ($directory['rows'] as $patient): ?>
  <?php component('drawer', [
    'id'          => 'preview-' . $patient['id'],
    'title'       => $patient['name'],
    'description' => $patient['id'],
    'content'     => static function () use ($patient): void {
      component('dashboard/patient-summary', ['patient' => $patient]);
    },
    'actions'     => static function () use ($patient): void {
      component('button', [
        'label' => 'View Full Patient Details',
        'href'  => asset_url('dashboard/patient/') . '?id=' . rawurlencode($patient['id']),
      ]);
    },
  ]); ?>
<?php endforeach; ?>
