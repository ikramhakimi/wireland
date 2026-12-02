<?php

$page_title       = 'Patients';
$page_description = 'Patient directory and follow-up overview.';
$page_current     = 'patients';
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
  'name'         => 'q',
  'label'        => 'Search Patients',
  'label_hidden' => true,
  'placeholder'  => 'Search name, ID, email or phone',
  'value'        => $directory['query'],
];
$assessment_field = [
  'id'           => 'patients-assessment',
  'type'         => 'select',
  'name'         => 'assessment',
  'label'        => 'Assessment',
  'label_hidden' => true,
  'value'        => $directory['assessment'],
  'options'      => [
    ['value' => '',               'label' => 'All Assessments'],
    ['value' => 'Pending Review', 'label' => 'Pending Review'],
    ['value' => 'Reviewed',       'label' => 'Reviewed'],
    ['value' => 'Not Submitted',  'label' => 'Not Submitted'],
  ],
];
$follow_up_field = [
  'id'           => 'patients-follow-up',
  'type'         => 'select',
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

$assessment_tones = [
  'Pending Review' => 'attention',
  'Reviewed'       => 'positive',
  'Not Submitted'  => 'neutral',
];
$columns          = [
  'Patient'        => 'flex-1 min-w-0',
  'Next Follow-up' => 'w-32 shrink-0 text-right',
  'Purchases'      => 'w-24 shrink-0 text-right',
  'Assessment'     => 'w-32 shrink-0 text-right',
  'Actions'        => 'w-32 shrink-0 text-right',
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
<section class="section section-patients min-w-0 py-0!" aria-labelledby="patients-title">
  <?php component('dashboard/header', $page_header); ?>
  <?php if ($registered): ?>
    <p role="status" class="section-status mb-4 text-sm color-strong">Patient registered.</p>
  <?php endif; ?>

  <div id="patients-table" class="data-table @container text-sm js-component-ui-overview-table">
    <form method="get" action="<?= asset_url('dashboard/patients/'); ?>" aria-label="Filter patients"
      class="data-table-toolbar grid gap-2 mb-3 sm:flex sm:items-center sm:justify-between
      js-component-ui-overview-filters">
      <input type="hidden" name="per_page" value="<?= e($directory['per_page']); ?>">
      <div class="data-table-search min-w-0 sm:flex-1 sm:max-w-lg">
        <?php component('forms/input-group', $search); ?>
      </div>
      <div class="data-table-filters grid grid-cols-2 gap-2 min-w-0">
        <?php component('forms/field', $assessment_field); ?>
        <?php component('forms/field', $follow_up_field); ?>
      </div>
    </form>

    <div class="data-table-header hidden @3xl:flex bg-tone-100 rounded-md">
      <div class="data-table-header-row flex items-center gap-6 w-full px-4 py-3 text-xs font-medium color-muted">
        <div class="data-table-heading flex shrink-0 justify-center w-5">
          <?php component('forms/choice', [
            'id'           => 'patients-select-all',
            'label'        => 'Select all patients on this page',
            'label_hidden' => true,
            'disabled'     => $directory['rows'] === [],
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

    <?php if ($directory['rows'] === []): ?>
      <p class="data-table-empty px-4 py-4 color-muted">No matching patients. Try a different search or filter.</p>
    <?php endif; ?>

    <ul class="data-table-list" role="list">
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
        $purchases       = $patient['products_purchased'];
        $thumbnail       = [
          'type'  => 'avatar',
          'size'  => '64',
          'class' => 'shrink-0',
        ];
        $more_menu       = [
          'id'         => 'patients-actions-' . $patient['id'],
          'label'      => 'More Actions',
          'aria_label' => 'More Actions: ' . $name,
          'trigger'    => 'icon',
          'size'       => 'small',
          'align'      => 'end',
          'groups'     => [
            ['items' => [['label' => 'Schedule Follow-up'], ['label' => 'Archive Patient']]],
            ['items' => [['label' => 'Delete', 'destructive' => true]]],
          ],
        ];
        // Mobile records have no icon buttons, so their menu also carries View and Edit.
        $record_menu     = array_replace($more_menu, [
          'id'     => 'patients-record-actions-' . $patient['id'],
          'groups' => [
            ['items' => [
              ['label' => 'View Patient', 'icon' => 'eye-line', 'href' => $view_href],
              ['label' => 'Edit Patient', 'icon' => 'edit-line'],
            ]],
            ...$more_menu['groups'],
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
                  <p class="data-table-reference mt-0.5 text-sm color-muted wrap-anywhere"><?= e($patient['id']); ?></p>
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
              <p class="data-table-amount ml-auto font-medium tabular-nums color-strong">
                <?= e($purchases . ($purchases === 1 ? ' purchase' : ' purchases')); ?>
              </p>
            </div>
          </div>

          <div class="data-table-columns hidden items-center gap-6 min-w-0 px-4 py-4
            <?= $index === 0 ? '' : 'border-t border-tone-100'; ?> hover:bg-tone-50 @3xl:flex">
            <div class="data-table-cell data-table-cell-selection hidden shrink-0 justify-center w-5 @3xl:flex">
              <?php component('forms/choice', [
                'id'           => 'patients-select-' . $patient['id'],
                'label'        => 'Select patient ' . $name,
                'type'         => 'checkbox',
                'value'        => $patient['id'],
                'label_hidden' => true,
                'js_hook'      => 'js-component-ui-overview-select-row',
              ]); ?>
            </div>
            <div class="data-table-content hidden gap-6 flex-1 min-w-0 @3xl:flex @3xl:items-center">
              <div class="data-table-cell data-table-cell-patient flex items-center gap-3 <?= $columns['Patient']; ?>">
                <?php component('thumbnail', $thumbnail); ?>
                <div class="data-table-identity min-w-0">
                  <h4 class="data-table-name font-medium color-strong wrap-anywhere">
                    <a href="<?= e($view_href); ?>"
                      class="data-table-link hover:underline focus-visible:outline-2 focus-visible:outline-blue-800">
                      <?= e($name); ?>
                    </a>
                  </h4>
                  <p class="data-table-reference mt-0.5 text-sm color-muted"><?= e($patient['id']); ?></p>
                </div>
              </div>
              <div class="data-table-cell data-table-cell-follow-up <?= $columns['Next Follow-up']; ?>">
                <p class="data-table-label sr-only">Next Follow-up</p>
                <p class="data-table-value tabular-nums <?= e($follow_up_color); ?>"><?= e($follow_up_date); ?></p>
              </div>
              <div class="data-table-cell data-table-cell-purchases <?= $columns['Purchases']; ?>">
                <p class="data-table-label sr-only">Purchases</p>
                <p class="data-table-value font-medium tabular-nums color-strong"><?= e($purchases); ?></p>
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
                <?php component('tooltip', [
                  'id'              => 'patients-tooltip-edit-' . $patient['id'],
                  'label'           => 'Edit Patient',
                  'text'            => 'Edit Patient',
                  'trigger_content' => static function () use ($name): void {
                    component('button', [
                      'label'      => 'Edit Patient',
                      'element'    => 'button',
                      'size'       => 'small',
                      'variant'    => 'icon-only',
                      'icon'       => 'edit-line',
                      'color'      => 'default',
                      'aria_label' => 'Edit Patient: ' . $name,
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
  <div class="data-table-footer py-6 border-t border-tone-100">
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
