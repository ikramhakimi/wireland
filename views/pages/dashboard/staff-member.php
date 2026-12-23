<?php

/**
 * Page: Dashboard staff member
 * Purpose: One staff member's account, roles and dashboard access; for doctors also their public profile, the
 *          clients assigned to them and the website pages that show them.
 * Structure: Fit page ($page_fit) in the app/record frame, as Client Details. Left: app/record-header (48px
 *            photo, h1 name, roles and email, account status), then Account (roles, email, phone, added) and, for
 *            doctors, Doctor Profile (website title, MMC registration, qualifications, website status) and Summary
 *            (clients, pending review, next follow-up, treatment pages) as titled facts sections. Right:
 *            app/content-tabs with compact cards, those with data first: Access (every area, on or off) and, for
 *            doctors, Clients and Related Content. The toolbar carries the breadcrumbs and Edit Staff.
 * Data: includes/staff-data.php (staff member), includes/doctors-data.php (doctor profile via doctor_id),
 *       includes/dashboard-clients-state.php (clients, read only), includes/dashboard-treatments-data.php.
 *       ?id=<staff id>.
 */

require_once __DIR__ . '/../../../includes/doctors.php';
require_once __DIR__ . '/../../../includes/staff.php';

$page_current    = 'staff';
// The page fills the content area: the side column and the cards scroll on their own; it renders its own h1
// (side header) and the toolbar shows the breadcrumbs.
$page_fit        = true;
$page_app_title  = false;
$staff           = require __DIR__ . '/../../../includes/staff-data.php';
$doctors         = require __DIR__ . '/../../../includes/doctors-data.php';
$staff_id        = is_string($_GET['id'] ?? null) ? $_GET['id'] : '';
$member          = $staff[$staff_id] ?? null;
$doctor_id       = $member['doctor_id'] ?? '';
$doctor          = in_array('doctor', $member['roles'] ?? [], true) ? ($doctors[$doctor_id] ?? null) : null;
// Clients with their live assessment status and next follow-up, so the roster agrees with the queues.
$clients         = $doctor !== null ? (static fn (): array => require __DIR__
  . '/../../../includes/dashboard-clients-state.php')()['clients'] : [];
$treatments      = $doctor !== null ? require __DIR__ . '/../../../includes/dashboard-treatments-data.php' : [];
$page_title      = $member['name'] ?? 'Staff Not Found';
$staff_url       = asset_url('dashboard/staff/');
if ($member === null) {
  http_response_code(404);
}

// Toolbar breadcrumbs: back to Staff, then this member's name.
$page_breadcrumbs = [
  ['label' => 'Staff', 'href' => $staff_url],
  ['label' => $member['name'] ?? 'Not Found'],
];

// Topbar: Edit Staff as the page action. The finder searches every type (layout default).
$page_topbar = [
  'actions' => $member === null ? [] : [
    [
      'label' => 'Edit Staff',
      'href'  => asset_url('dashboard/staff-edit/') . '?id=' . rawurlencode($staff_id),
      'color' => 'default',
    ],
  ],
];

$staff_statuses   = [
  'active'   => ['label' => 'Active',   'tone' => 'positive'],
  'invited'  => ['label' => 'Invited',  'tone' => 'attention'],
  'disabled' => ['label' => 'Disabled', 'tone' => 'neutral'],
];
$role_label       = $member !== null ? implode(' · ', staff_role_labels($member['roles'])) : '';
$is_published     = ($doctor['status'] ?? 'draft') === 'published';
$doctor_clients  = $doctor !== null ? doctor_clients($clients, $doctor_id) : [];
$doctor_pages     = $doctor !== null ? doctor_treatments($treatments, $doctor_id) : [];
$pending_count    = count(array_filter(
  $doctor_clients,
  static fn (array $client): bool => $client['assessment'] === 'Pending Review',
));
$today            = (new DateTimeImmutable('today', new DateTimeZone('Asia/Kuala_Lumpur')))->format('Y-m-d');
$follow_up_dates  = array_filter(
  array_column($doctor_clients, 'next_follow_up'),
  static fn (?string $date): bool => $date !== null && $date >= $today,
);
$next_follow_up   = $follow_up_dates !== [] ? min($follow_up_dates) : null;
$format_date      = static fn (?string $date): string => $date ? (new DateTimeImmutable($date))->format('j M Y') : '—';
$assessment_tones = ['Pending Review' => 'attention', 'Reviewed' => 'positive', 'Not Submitted' => 'neutral'];

$access_areas  = staff_access_areas();
$access_card   = [
  'size'        => 'compact',
  'radius'      => 'small',
  'title'       => 'Access',
  'description' => 'Areas this person can open in the dashboard.',
  'content'     => static function () use ($member, $access_areas): void {
    $items = [];
    foreach ($access_areas as $area_key => $area_label) {
      $items[] = ['label' => $area_label, 'value' => in_array($area_key, $member['access'], true) ? 'On' : 'Off'];
    }
    component('facts', [
      'layout'      => 'rows',
      'items'       => $items,
      'value_align' => 'right',
    ]);
  },
];
$clients_card  = [
  'size'        => 'compact',
  'radius'      => 'small',
  'title'       => 'Clients',
  // Roster: the client's doctor from the directory. Any doctor can claim an assessment; that reviewing doctor shows
  // on the assessment and the client page.
  'description' => 'Clients assigned to this doctor. Any doctor can review their assessments.',
  'content'     => static function () use ($doctor_clients, $assessment_tones, $format_date): void {
    if ($doctor_clients === []) {
      ?>
      <p class="doctor-clients-empty text-base leading-normal text-pretty color-muted">
        No clients assigned. They appear here once their assessment is assigned to this doctor.
      </p>
      <?php
      return;
    }
    ?>
    <ol class="doctor-clients grid gap-1" role="list">
      <?php foreach ($doctor_clients as $client): ?>
        <?php
        // Meta in the client page's "a · b · c" style; dates the client doesn't have are left out.
        $client_meta = implode(' · ', array_filter([
          $client['id'],
          $client['last_visit'] !== null ? 'Last visit ' . $format_date($client['last_visit']) : '',
          $client['next_follow_up'] !== null ? 'Next follow-up ' . $format_date($client['next_follow_up']) : '',
        ]));
        ?>
        <li class="doctor-client flex flex-wrap items-center justify-between gap-3 p-4
          rounded-control bg-surface-muted">
          <div class="doctor-client-heading min-w-0">
            <p class="doctor-client-name text-base font-medium color-strong"><?= e($client['name']); ?></p>
            <p class="doctor-client-meta mt-1 text-sm color-muted"><?= e($client_meta); ?></p>
          </div>
          <div class="doctor-client-actions flex items-center gap-2">
            <?php component('badge', [
              'label' => $client['assessment'],
              'tone'  => $assessment_tones[$client['assessment']] ?? 'neutral',
            ]); ?>
            <?php component('button', [
              'label'      => 'View',
              'href'       => client_url($client['id']),
              'size'       => 'small',
              'color'      => 'default',
              'aria_label' => 'View client ' . $client['name'],
            ]); ?>
          </div>
        </li>
      <?php endforeach; ?>
    </ol>
    <?php
  },
];
$content_card  = [
  'size'        => 'compact',
  'radius'      => 'small',
  'title'       => 'Related Content',
  'description' => $is_published ? 'Pages that show this doctor.' : 'Draft profiles are hidden from these pages.',
  'content'     => static function () use ($doctor_pages): void {
    ?>
    <ol class="doctor-content grid gap-1" role="list">
      <li class="doctor-content-item p-4 rounded-control bg-surface-muted">
        <p class="doctor-content-title text-base font-medium color-strong">Homepage</p>
        <p class="doctor-content-meta mt-1 text-sm color-muted">Our Doctors section, all published doctors</p>
      </li>
      <?php foreach ($doctor_pages as $treatment): ?>
        <?php $treatment_published = $treatment['status'] === 'published'; ?>
        <li class="doctor-content-item flex flex-wrap items-center justify-between gap-3 p-4 rounded-control
          bg-surface-muted">
          <div class="doctor-content-heading min-w-0">
            <p class="doctor-content-title text-base font-medium color-strong"><?= e($treatment['name']); ?></p>
            <p class="doctor-content-meta mt-1 text-sm color-muted">Treatment page</p>
          </div>
          <div class="doctor-content-actions flex items-center gap-2">
            <?php component('badge', [
              'label' => $treatment_published ? 'Published' : 'Draft',
              'tone'  => $treatment_published ? 'positive' : 'neutral',
            ]); ?>
            <?php component('button', [
              'label'      => 'Edit Treatment',
              'size'       => 'small',
              'color'      => 'default',
              'href'       => asset_url('dashboard/treatment-edit/') . '?id=' . $treatment['id'],
              'aria_label' => 'Edit Treatment: ' . $treatment['name'],
            ]); ?>
          </div>
        </li>
      <?php endforeach; ?>
    </ol>
    <?php if ($doctor_pages === []): ?>
      <p class="doctor-content-empty mt-3 text-base leading-normal text-pretty color-muted">
        Not on any treatment page yet. Add this doctor in Treatments › Doctors.
      </p>
    <?php endif; ?>
    <?php
  },
];

// Sidebar: account, doctor profile and roster summary; the lists live in the cards on the right.
$sidebar_account  = $member === null ? [] : [
  ['label' => 'Role', 'value' => $role_label],
  ['label' => 'Email', 'value' => $member['email'], 'href' => 'mailto:' . $member['email']],
  ['label' => 'Phone', 'value' => $member['phone'] ?: 'Not set'],
  ['label' => 'Added', 'value' => $format_date($member['added'])],
];
$sidebar_profile  = $doctor === null ? [] : [
  ['label' => 'Website Title', 'value' => $doctor['role'] ?: 'Not set'],
  ['label' => 'MMC Registration', 'value' => $doctor['registration'] ?: 'Not set'],
  ['label' => 'Qualifications', 'value' => implode(' · ', $doctor['qualifications']) ?: 'Not set'],
  ['label' => 'Website Status', 'value' => $is_published ? 'Published' : 'Draft'],
];
$sidebar_summary  = $doctor === null ? [] : [
  ['label' => 'Clients', 'value' => (string) count($doctor_clients)],
  ['label' => 'Pending Review', 'value' => (string) $pending_count],
  ['label' => 'Next Follow-up', 'value' => $format_date($next_follow_up)],
  ['label' => 'Treatment Pages', 'value' => (string) count($doctor_pages)],
];
$sidebar_sections = [
  ['id' => 'staff-account-title', 'title' => 'Account', 'items' => $sidebar_account],
  ['id' => 'staff-doctor-title', 'title' => 'Doctor Profile', 'items' => $sidebar_profile],
  ['id' => 'staff-summary-title', 'title' => 'Summary', 'items' => $sidebar_summary],
];
// Account status badge under the photo, same labels and tones as the Staff list.
$status_badge     = $member === null ? null : ($staff_statuses[$member['status']] ?? $staff_statuses['active']);
$photo            = [
  'type'  => 'avatar',
  'size'  => '48',
  'src'   => $doctor['image'] ?? '',
  'label' => ($doctor['image'] ?? '') !== '' ? ($doctor['image_alt'] ?? '') : 'No photo added',
];

// Right column: cards with data first, then empty ones; priority order within each group. Doctor cards only
// for staff with the Doctor role.
$activity_cards = [['id' => 'access', 'label' => 'Access', 'card' => $access_card, 'has_data' => true]];
if ($doctor !== null) {
  $activity_cards[] = [
    'id'       => 'clients',
    'label'    => 'Clients',
    'card'     => $clients_card,
    'has_data' => $doctor_clients !== [],
  ];
  $activity_cards[] = ['id' => 'content', 'label' => 'Related Content', 'card' => $content_card, 'has_data' => true];
}
$activity_cards = array_merge(
  array_filter($activity_cards, static fn (array $item): bool => $item['has_data']),
  array_filter($activity_cards, static fn (array $item): bool => !$item['has_data']),
);

// Record frame: header and the facts sections on the left, the cards behind scroll tabs on the right.
$record_view = [
  'header'   => [
    'title'    => $member['name'] ?? 'Staff Not Found',
    'title_id' => 'staff-title',
    'photo'    => $member !== null ? $photo : [],
    'meta'     => $member !== null ? [['text' => $role_label . ' · ' . $member['email']]] : [],
    'badges'   => $status_badge !== null ? [$status_badge] : [],
    'missing'  => $member === null ? 'This staff member is unavailable.' : '',
  ],
  'sections' => $sidebar_sections,
  'tabs'     => $member === null ? [] : [
    'id'       => 'staff-card',
    'label'    => 'Staff details',
    'sections' => $activity_cards,
  ],
];
?>
<?php component('app/record', $record_view); ?>
