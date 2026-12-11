<?php

/**
 * Page: Dashboard doctor profile
 * Purpose: One doctor's profile, the clients assigned to them and the website pages that show them.
 * Structure: Flush, full-width page; two columns from lg, at least the viewport tall (same layout as the client
 *            record). Left (fixed width, border on its right): header (photo, name, website status, role and MMC
 *            number), Profile (role, MMC registration, qualifications) and Summary (clients, pending review, next
 *            follow-up, treatment pages) as facts rows. Right (content centred at max-w-3xl): compact cards, those
 *            with data first: Clients (assessment badge, last visit, next follow-up, View) and Related Content
 *            (homepage and treatment pages, Edit Treatment). The topbar carries Back, breadcrumbs and Edit Doctor.
 * Data: includes/doctors-data.php (doctor), includes/dashboard-clients-state.php (clients, read only),
 *       includes/dashboard-treatments-data.php. ?id=<doctor id>.
 */

require_once __DIR__ . '/../../../includes/doctors.php';

$page_current    = 'doctors';
$page_flush      = true;
$page_full_width = true;
$doctors         = require __DIR__ . '/../../../includes/doctors-data.php';
// Clients with their live assessment status and next follow-up, so the roster agrees with the queues.
$clients        = (static fn (): array => require __DIR__
  . '/../../../includes/dashboard-clients-state.php')()['clients'];
$treatments      = require __DIR__ . '/../../../includes/dashboard-treatments-data.php';
$doctor_id       = is_string($_GET['id'] ?? null) ? $_GET['id'] : '';
$doctor          = $doctors[$doctor_id] ?? null;
$page_title      = $doctor['name'] ?? 'Doctor Not Found';
$doctors_url     = asset_url('dashboard/doctors/');
if ($doctor === null) {
  http_response_code(404);
}

// Back + breadcrumb topbar: (Back) (Page Icon) Doctor > Dr Rujhan. No finder; Edit Doctor as the page action.
$page_topbar = [
  'back'        => ['label' => 'Back to Doctors', 'href' => $doctors_url],
  'search'      => [],
  'breadcrumbs' => [
    ['label' => 'Doctor', 'href' => $doctors_url],
    ['label' => $doctor !== null ? doctor_short_name($doctors, $doctor_id) : 'Not Found'],
  ],
  'actions'     => $doctor === null ? [] : [
    [
      'label' => 'Edit Doctor',
      'href'  => asset_url('dashboard/doctor-edit/') . '?id=' . rawurlencode($doctor_id),
      'color' => 'default',
    ],
  ],
];

$is_published     = ($doctor['status'] ?? 'published') === 'published';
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

$clients_card = [
  'size'        => 'compact',
  'title'       => 'Clients',
  // Roster: the client's doctor from the directory. Any doctor can claim an assessment; that reviewing doctor shows
  // on the assessment and the client page.
  'description' => 'Clients assigned to this doctor. Any doctor can review their assessments.',
  'content'     => static function () use ($doctor_clients, $assessment_tones, $format_date): void {
    if ($doctor_clients === []) {
      ?>
      <p class="doctor-clients-empty text-base text-pretty color-muted">
        No clients assigned. They appear here once their assessment is assigned to this doctor.
      </p>
      <?php
      return;
    }
    ?>
    <ol class="doctor-clients grid gap-3" role="list">
      <?php foreach ($doctor_clients as $client): ?>
        <?php
        // Meta in the client page's "a · b · c" style; dates the client doesn't have are left out.
        $client_meta = implode(' · ', array_filter([
          $client['id'],
          $client['last_visit'] !== null ? 'Last visit ' . $format_date($client['last_visit']) : '',
          $client['next_follow_up'] !== null ? 'Next follow-up ' . $format_date($client['next_follow_up']) : '',
        ]));
        ?>
        <li class="doctor-client flex flex-wrap items-center justify-between gap-3 p-4 rounded-lg bg-tone-50">
          <div class="doctor-client-heading min-w-0">
            <p class="doctor-client-name text-base font-medium color-strong"><?= e($client['name']); ?></p>
            <p class="doctor-client-meta mt-1 text-xs color-muted"><?= e($client_meta); ?></p>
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
  'title'       => 'Related Content',
  'description' => $is_published ? 'Pages that show this doctor.' : 'Draft profiles are hidden from these pages.',
  'content'     => static function () use ($doctor_pages): void {
    ?>
    <ol class="doctor-content grid gap-3" role="list">
      <li class="doctor-content-item p-4 rounded-lg bg-tone-50">
        <p class="doctor-content-title text-base font-medium color-strong">Homepage</p>
        <p class="doctor-content-meta mt-1 text-xs color-muted">Our Doctors section, all published doctors</p>
      </li>
      <?php foreach ($doctor_pages as $treatment): ?>
        <?php $treatment_published = $treatment['status'] === 'published'; ?>
        <li class="doctor-content-item flex flex-wrap items-center justify-between gap-3 p-4 rounded-lg bg-tone-50">
          <div class="doctor-content-heading min-w-0">
            <p class="doctor-content-title text-base font-medium color-strong"><?= e($treatment['name']); ?></p>
            <p class="doctor-content-meta mt-1 text-xs color-muted">Treatment page</p>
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
      <p class="doctor-content-empty mt-3 text-base text-pretty color-muted">
        Not on any treatment page yet. Add this doctor in Treatments › Doctors.
      </p>
    <?php endif; ?>
    <?php
  },
];

// Sidebar: profile details and roster summary; the lists live in the cards on the right.
$sidebar_profile  = $doctor === null ? [] : [
  ['label' => 'Role', 'value' => $doctor['role']],
  ['label' => 'MMC Registration', 'value' => $doctor['registration'] ?: 'Not set'],
  ['label' => 'Qualifications', 'value' => implode(' · ', $doctor['qualifications']) ?: 'Not set'],
];
$sidebar_summary  = $doctor === null ? [] : [
  ['label' => 'Clients', 'value' => (string) count($doctor_clients)],
  ['label' => 'Pending Review', 'value' => (string) $pending_count],
  ['label' => 'Next Follow-up', 'value' => $format_date($next_follow_up)],
  ['label' => 'Treatment Pages', 'value' => (string) count($doctor_pages)],
];
$sidebar_sections = [
  ['id' => 'doctor-profile-title', 'title' => 'Profile', 'items' => $sidebar_profile],
  ['id' => 'doctor-summary-title', 'title' => 'Summary', 'items' => $sidebar_summary],
];
// Website status badge under the name, same labels and tones as the Doctors list.
$status_badge     = $doctor === null ? null : [
  'label' => $is_published ? 'Published' : 'Draft',
  'tone'  => $is_published ? 'positive' : 'neutral',
];
$photo            = [
  'type'  => 'avatar',
  'size'  => '64',
  'src'   => $doctor['image'] ?? '',
  'label' => ($doctor['image'] ?? '') !== '' ? ($doctor['image_alt'] ?? '') : 'No photo added',
  'class' => 'doctor-photo shrink-0 mb-4',
];

// Right column: cards with data first, then empty ones; priority order within each group.
$activity_cards = [
  ['card' => $clients_card, 'has_data' => $doctor_clients !== []],
  ['card' => $content_card, 'has_data' => true],
];
$activity_cards = array_merge(
  array_filter($activity_cards, static fn (array $item): bool => $item['has_data']),
  array_filter($activity_cards, static fn (array $item): bool => !$item['has_data']),
);

?>
<?php // Min height: dashboard-main (100dvh - 1.25rem) minus the 49px menu, so the sidebar border reaches the bottom. ?>
<section class="section doctor-page py-0! lg:flex lg:min-h-[calc(100dvh-1.25rem-3.0625rem)]"
  aria-labelledby="doctor-title">
  <div class="doctor-sidebar min-w-0 lg:w-100 lg:shrink-0 lg:border-r lg:border-tone-200">
    <div class="doctor-sidebar-header px-4 py-6 md:p-6">
      <header class="section-header">
        <?php if ($doctor !== null): ?>
          <?php component('thumbnail', $photo); ?>
        <?php endif; ?>
        <h1 id="doctor-title" class="section-title text-xl font-medium color-strong">
          <?= e($page_title); ?>
        </h1>
        <?php if ($status_badge !== null): ?>
          <div class="doctor-status mt-2">
            <?php component('badge', $status_badge); ?>
          </div>
        <?php endif; ?>
        <p class="section-description <?= $status_badge !== null ? 'mt-2' : ''; ?> text-sm color-muted">
          <?= e($doctor !== null
            ? trim($doctor['role'] . ($doctor['registration'] !== '' ? ' · ' . $doctor['registration'] : ''))
            : 'This doctor profile is unavailable.'); ?>
        </p>
      </header>
    </div>
    <?php foreach ($sidebar_sections as $sidebar_section): ?>
      <?php if ($sidebar_section['items'] !== []): ?>
        <section class="doctor-sidebar-section px-4 py-6 border-t border-tone-200 md:p-6"
          aria-labelledby="<?= e($sidebar_section['id']); ?>">
          <h2 id="<?= e($sidebar_section['id']); ?>" class="doctor-sidebar-title text-sm color-muted">
            <?= e($sidebar_section['title']); ?>
          </h2>
          <?php component('facts', [
            'layout' => 'rows',
            'items'  => $sidebar_section['items'],
            'class'  => 'mt-3',
          ]); ?>
        </section>
      <?php endif; ?>
    <?php endforeach; ?>
  </div>
  <?php if ($doctor !== null): ?>
    <div class="doctor-main flex-1 min-w-0 px-4 py-6 border-t border-tone-200 md:p-6 lg:border-t-0">
      <div class="doctor-activity grid gap-4 max-w-3xl mx-auto">
        <?php foreach ($activity_cards as $activity_card): ?>
          <?php component('card', $activity_card['card']); ?>
        <?php endforeach; ?>
      </div>
    </div>
  <?php endif; ?>
</section>
