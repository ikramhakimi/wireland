<?php

/**
 * Page: Dashboard assessments
 * Purpose: Default doctor review queue. Doctors find work by what it is waiting on, then claim or review it.
 * Structure: Claim status; sidebar | content. Sidebar (from lg): Mine views (Patient Replies, In Review,
 *            Awaiting Patient, Pending Consult, then a Follow-ups link to the doctor's follow-up queue), Team views (Open, All Active, Reviewed) and Active by Owner
 *            (filters All Active). Below lg the sidebar collapses into a Browse Queue disclosure above the content.
 *            Sidebar and disclosure start with the finder and end with Reset Demo.
 *            Content: view title (page h1), count, then dashboard/queue-card cards
 *            grouped by status.
 * Data: includes/assessments-state.php (session demo records, claim POST handling).
 *       includes/follow-ups-state.php (doctor follow-ups overdue or due today, read only).
 *       ?view=<view key>, ?owner=<doctor key|unclaimed> (All Active only),
 *       ?q=<name or ID> (searches active and all decided cases; no sidebar item is current),
 *       ?case=<assessment ID> (set by the claim redirect; opens the view that holds the claimed case).
 * Flow and rules: docs/flow-assessment.md.
 */

$page_title   = t('dashboard.nav.clinical.assessments');
$page_current = 'workflow-brief';

$assessments = require __DIR__ . '/../../../includes/assessments-state.php';
$row_item    = require __DIR__ . '/../../../includes/assessment-item.php';
$config      = $assessments['config'];
$queue       = $assessments['queue'];
$signed_in   = $assessments['signed_in'];
$queue_url   = $assessments['queue_url'];
$view_key    = (string) filter_input(INPUT_GET, 'view');
$owner_key   = (string) filter_input(INPUT_GET, 'owner');
$query       = trim((string) filter_input(INPUT_GET, 'q'));
$case_id     = (string) filter_input(INPUT_GET, 'case');

$views = [
  'replies'  => ['label' => 'Patient Replies', 'icon' => 'chat-history-line', 'empty' => 'No patient replies to review.'],
  'review'   => ['label' => 'In Review', 'icon' => 'file-copy-line', 'empty' => 'No assessments in review.'],
  'waiting'  => [
    'label' => 'Awaiting Patient',
    'icon'  => 'time-line',
    'empty' => 'No assessments awaiting a patient reply.',
  ],
  'consults' => ['label' => 'Pending Consult', 'icon' => 'calendar-line', 'empty' => 'No pending consultations.'],
  'open'     => ['label' => 'Open', 'icon' => 'stack-line', 'empty' => 'No assessments available to claim.'],
  'all'      => ['label' => 'All Active', 'icon' => 'dashboard-line', 'empty' => 'No active assessments.'],
  'reviewed' => [
    'label' => 'Reviewed',
    'icon'  => 'checkbox-circle-line',
    'empty' => 'No assessments reviewed in the last ' . $config['rules']['reviewed_days'] . ' days.',
  ],
];
$nav_sections = [
  'mine' => ['label' => 'Mine', 'views' => ['replies', 'review', 'waiting', 'consults']],
  'team' => ['label' => 'Team', 'views' => ['open', 'all', 'reviewed']],
];

// Doctor follow-ups (Needs Doctor, refill approvals) live in the follow-up queue. Mine links there with the
// overdue and due-today count. Read in its own scope so the follow-ups state variables stay out of this page.
$doctor_follow_ups = (static function (): array {
  $follow_ups = require __DIR__ . '/../../../includes/follow-ups-state.php';
  $is_doctor  = static fn (array $record): bool => $record['team'] === 'doctor';

  return [
    'label' => 'Follow-ups',
    'icon'  => 'loop-right-line',
    'href'  => asset_url('dashboard/follow-ups/') . '?team=doctor',
    'count' => count(array_filter(
      array_merge($follow_ups['queue']['overdue'], $follow_ups['queue']['due']),
      $is_doctor,
    )),
  ];
})();
$nav_links = ['mine' => [$doctor_follow_ups]];

// Mine view for one of the signed-in doctor's cases.
$mine_view = static function (array $record): string {
  if ($record['status'] === 'awaiting') {
    return 'waiting';
  }
  if (assessment_consultation_pending($record)) {
    return 'consults';
  }

  return $record['replied'] ? 'replies' : 'review';
};

$view_rows = array_fill_keys(array_keys($views), []);
$view_rows['open']     = $queue['unclaimed'];
$view_rows['all']      = $queue['all'];
$view_rows['reviewed'] = $queue['reviewed'];
foreach ($queue['mine'] as $record) {
  $view_rows[$mine_view($record)][] = $record;
}
$view_counts = array_map('count', $view_rows);

// Default view: patient replies, then In Review; Open while the doctor has no cases. A claim opens its case's view.
if (!isset($views[$view_key])) {
  $view_key = $view_counts['replies'] > 0 ? 'replies' : 'review';
  if ($queue['mine'] === [] && $view_counts['open'] > 0) {
    $view_key = 'open';
  }
  $claimed = $assessments['records'][$case_id] ?? null;
  if ($claimed !== null && $claimed['doctor'] === $signed_in) {
    $view_key = $mine_view($claimed);
  }
}

// Active by Owner: You first, other doctors with active cases, then Unclaimed.
$owner_counts = array_count_values(array_map(
  static fn (array $record): string => $record['doctor'] ?? 'unclaimed',
  $queue['all'],
));
$owners = [$signed_in => 'You'];
foreach ($assessments['doctors'] as $doctor_key => $doctor) {
  if ($doctor_key !== $signed_in && isset($owner_counts[$doctor_key])) {
    $owners[$doctor_key] = $doctor['name'];
  }
}
$owners['unclaimed'] = 'Unclaimed';
$owner_key           = $view_key === 'all' && isset($owners[$owner_key]) ? $owner_key : '';

$view_href = static function (string $view, string $owner = '') use ($queue_url): string {
  return $queue_url . '?' . http_build_query(array_filter(['view' => $view, 'owner' => $owner]));
};

// Search covers every active case and every decided case, also those older than the Reviewed window.
// View and owner stay in the URL for Clear Search.
$is_search    = $query !== '';
$decided_rows = array_filter(
  $assessments['records'],
  static fn (array $record): bool => in_array($record['status'], ['reviewed', 'not_suitable'], true),
);
usort($decided_rows, static fn (array $a, array $b): int => strcmp($b['decided_on'], $a['decided_on']));
$pool_rows = $is_search
  ? array_values(array_column(array_merge($queue['all'], $decided_rows), null, 'id'))
  : $view_rows[$view_key];
$rows      = array_values(array_filter($pool_rows, static function (array $record) use (
  $is_search,
  $owner_key,
  $query,
  $assessments
): bool {
  if (!$is_search) {
    return $owner_key === '' || ($record['doctor'] ?? 'unclaimed') === $owner_key;
  }
  $name = $assessments['patients'][$record['patient_id']]['name'] ?? '';

  return stripos(implode(' ', [$name, $record['id'], $record['patient_id']]), $query) !== false;
}));

$rows_by_status = [];
foreach ($rows as $record) {
  $rows_by_status[$record['status']][] = $record;
}
$status_groups = array_intersect_key($config['statuses'], $rows_by_status);
// Mine views hold one status each and Open is almost all New, so they skip the status headings.
$shows_status  = $is_search || in_array($view_key, ['all', 'reviewed'], true);

$content_title = $owner_key === '' ? $views[$view_key]['label'] : $views['all']['label'] . ' · ' . $owners[$owner_key];
if ($is_search) {
  $content_title = 'Results for “' . $query . '”';
}
$row_count     = count($rows);

$reset_button = [
  'label' => 'Reset Demo',
  'href'  => $queue_url . '?reset=1',
  'color' => 'default',
  'size'  => 'small',
];
$search_field = [
  'variant'      => 'finder',
  'size'         => 'small',
  'name'         => 'q',
  'label'        => 'Search name or ID',
  'label_hidden' => true,
  'placeholder'  => 'Search name or ID',
  'value'        => $query,
];

// Sidebar finder: searches every listed case; view and owner come back with Clear Search.
// Rendered in the aside and the mobile disclosure.
$render_search = static function (string $id_prefix) use ($queue_url, $view_key, $owner_key, $search_field): void {
  ?>
  <form method="get" action="<?= e($queue_url); ?>" class="workflow-brief-search mb-6" role="search">
    <input type="hidden" name="view" value="<?= e($view_key); ?>">
    <?php if ($owner_key !== ''): ?>
      <input type="hidden" name="owner" value="<?= e($owner_key); ?>">
    <?php endif; ?>
    <?php component('forms/input-group', ['id' => $id_prefix . '-search'] + $search_field); ?>
  </form>
  <?php
};
$render_reset = static function () use ($reset_button): void {
  ?>
  <div class="workflow-brief-reset mt-6 px-3">
    <?php component('button', $reset_button); ?>
  </div>
  <?php
};

$render_navigation = static function (string $id_prefix) use (
  $nav_sections,
  $nav_links,
  $views,
  $view_counts,
  $view_key,
  $owner_key,
  $owners,
  $owner_counts,
  $view_href,
  $queue,
  $is_search
): void {
  $link_class = 'workflow-brief-link flex items-center gap-2 min-h-7 px-3 rounded-md text-sm color-default
    hover:bg-gray-100 hover:color-strong
    focus-visible:outline-2 focus-visible:outline-blue-800
    aria-[current=page]:bg-gray-100 aria-[current=page]:font-medium aria-[current=page]:color-strong';
  ?>
  <nav class="workflow-brief-nav grid gap-6" aria-label="Review queue sections">
    <?php foreach ($nav_sections as $section_key => $section): ?>
      <div class="workflow-brief-group">
        <h2 id="<?= e($id_prefix . '-' . $section_key); ?>"
          class="workflow-brief-group-title flex justify-between gap-2 px-3 text-xs uppercase color-muted">
          <?= e($section['label']); ?>
          <?php if ($section_key === 'mine'): ?>
            <span class="workflow-brief-group-meta normal-case tabular-nums"><?= count($queue['mine']); ?> assigned</span>
          <?php endif; ?>
        </h2>
        <ul class="workflow-brief-items grid gap-0.5 mt-2" role="list"
          aria-labelledby="<?= e($id_prefix . '-' . $section_key); ?>">
          <?php foreach ($section['views'] as $key): ?>
            <li class="workflow-brief-item">
              <a href="<?= e($view_href($key)); ?>" class="<?= $link_class; ?>"
                <?= !$is_search && $key === $view_key && $owner_key === '' ? 'aria-current="page"' : ''; ?>>
                <?php svg($views[$key]['icon'], 'workflow-brief-icon opacity-50 size-4 shrink-0'); ?>
                <span class="workflow-brief-label min-w-0 flex-1 truncate"><?= e($views[$key]['label']); ?></span>
                <span class="workflow-brief-count tabular-nums color-muted"><?= $view_counts[$key]; ?></span>
              </a>
            </li>
          <?php endforeach; ?>
          <?php foreach ($nav_links[$section_key] ?? [] as $link): ?>
            <li class="workflow-brief-item">
              <a href="<?= e($link['href']); ?>" class="<?= $link_class; ?>">
                <?php svg($link['icon'], 'workflow-brief-icon opacity-50 size-4 shrink-0'); ?>
                <span class="workflow-brief-label min-w-0 flex-1 truncate"><?= e($link['label']); ?></span>
                <span class="workflow-brief-count tabular-nums color-muted"><?= $link['count']; ?></span>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endforeach; ?>

    <div class="workflow-brief-group">
      <h2 id="<?= e($id_prefix . '-owners'); ?>" class="workflow-brief-group-title px-3 text-xs uppercase color-muted">
        Active by Owner
      </h2>
      <ul class="workflow-brief-owners grid gap-0.5 mt-2" role="list" aria-labelledby="<?= e($id_prefix . '-owners'); ?>">
        <?php foreach ($owners as $key => $label): ?>
          <?php
          $count   = $owner_counts[$key] ?? 0;
          $percent = (int) round($count / max(1, $view_counts['all']) * 100);
          ?>
          <li class="workflow-brief-owner">
            <a href="<?= e($view_href('all', $key)); ?>"
              class="workflow-brief-owner-link grid gap-1.5 px-3 py-2 rounded-md text-sm color-default
                hover:bg-gray-100 hover:color-strong
                focus-visible:outline-2 focus-visible:outline-blue-800
                aria-[current=page]:bg-gray-100 aria-[current=page]:font-medium aria-[current=page]:color-strong"
              <?= !$is_search && $owner_key === $key ? 'aria-current="page"' : ''; ?>>
              <span class="workflow-brief-owner-row flex justify-between gap-2">
                <span class="workflow-brief-owner-name min-w-0 truncate"><?= e($label); ?></span>
                <span class="workflow-brief-owner-count tabular-nums color-muted"><?= $count; ?></span>
              </span>
              <span class="workflow-brief-owner-bar relative block h-1 rounded-full overflow-hidden bg-gray-200"
                aria-hidden="true">
                <span class="workflow-brief-owner-fill absolute inset-y-0 left-0 rounded-full bg-gray-900"
                  style="width: <?= $percent; ?>%"></span>
              </span>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </nav>
  <?php
};

$render_rows = static function (array $group_rows) use ($assessments, $row_item, $view_key): void {
  $is_mine = in_array($view_key, ['replies', 'review', 'waiting', 'consults'], true);
  ?>
  <ul class="assessments-list queue-cards grid gap-3" role="list">
    <?php foreach ($group_rows as $record): ?>
      <?php component('dashboard/queue-card', [
        'layout'     => 'assessment',
        'item'       => $row_item($record),
        'token'      => $assessments['token'],
        'action_url' => $assessments['queue_url'],
        'release_id' => $is_mine ? 'workflow-brief-release-' . $record['id'] : '',
      ]); ?>
    <?php endforeach; ?>
  </ul>
  <?php
};

?>
<section class="section section-workflow-brief py-0!" aria-labelledby="workflow-brief-title">
  <div class="workflow-brief lg:flex lg:gap-8 lg:min-h-dvh lg:-my-6">
    <aside class="workflow-brief-sidebar hidden lg:block md:w-70 lg:w-80 lg:py-6 lg:pr-6 shrink-0 lg:border-r lg:border-gray-200"
      aria-label="Review queue">
      <div class="workflow-brief-sidebar-inner lg:sticky lg:top-6">
        <?php $render_search('workflow-brief-nav'); ?>
        <?php $render_navigation('workflow-brief-nav'); ?>
        <?php $render_reset(); ?>
      </div>
    </aside>

    <details class="workflow-brief-disclosure group mb-6 rounded-lg border border-gray-200 bg-white lg:hidden">
      <summary class="workflow-brief-summary flex items-center justify-between gap-2 min-h-11 px-4
        text-sm font-medium color-strong cursor-pointer list-none
        focus-visible:outline-2 focus-visible:outline-blue-800 [&::-webkit-details-marker]:hidden">
        Browse Queue
        <?php svg('arrow-down-s-line', 'workflow-brief-indicator size-4 shrink-0 group-open:rotate-180'); ?>
      </summary>
      <div class="workflow-brief-disclosure-panel px-1 pb-4">
        <?php $render_search('workflow-brief-menu'); ?>
        <?php $render_navigation('workflow-brief-menu'); ?>
        <?php $render_reset(); ?>
      </div>
    </details>

    <div class="workflow-brief-content @container min-w-0 flex-1 lg:py-6">
      <?php if ($assessments['flash'] !== null): ?>
        <?php component('alert', [
          'tone'   => $assessments['flash']['tone'],
          'title'  => $assessments['flash']['title'],
          'role'   => $assessments['flash']['tone'] === 'negative' ? 'alert' : 'status',
          'action' => ($assessments['flash']['review_href'] ?? '') !== ''
            ? ['label' => 'Review', 'href' => $assessments['flash']['review_href'], 'color' => 'default', 'size' => 'small']
            : [],
          'class'  => 'workflow-brief-notice mb-6',
        ]); ?>
      <?php endif; ?>
      <header class="workflow-brief-content-header mb-6">
        <div class="workflow-brief-heading min-w-0 flex items-baseline gap-4">
          <h1 id="workflow-brief-title" class="workflow-brief-title text-2xl font-semibold color-strong">
            <?= e($content_title); ?>
          </h1>
          <p class="workflow-brief-meta mt-1 text-sm color-muted">
            <?= $row_count; ?> <?= $row_count === 1 ? 'assessment' : 'assessments'; ?>
            <?php if ($is_search && $rows !== []): ?>
              · <a href="<?= e($view_href($view_key, $owner_key)); ?>"
                class="workflow-brief-clear link font-medium">Clear Search</a>
            <?php endif; ?>
          </p>
        </div>
      </header>

      <?php if ($rows === []): ?>
        <div class="workflow-brief-empty p-4 rounded-lg bg-white text-sm color-muted">
          <?php if ($query !== '' && $pool_rows !== []): ?>
            <p class="workflow-brief-empty-text">No assessments match “<?= e($query); ?>”.</p>
            <a href="<?= e($view_href($view_key, $owner_key)); ?>"
              class="workflow-brief-empty-link inline-block mt-2 font-medium color-strong underline">Clear Search</a>
          <?php else: ?>
            <p class="workflow-brief-empty-text"><?= e($views[$view_key]['empty']); ?></p>
            <?php if ($view_key !== 'open' && $view_counts['open'] > 0): ?>
              <a href="<?= e($view_href('open')); ?>"
                class="workflow-brief-empty-link inline-block mt-2 font-medium color-strong underline">Browse Open</a>
            <?php endif; ?>
          <?php endif; ?>
        </div>
      <?php elseif (!$shows_status): ?>
        <div class="assessments-panel"><?php $render_rows($rows); ?></div>
      <?php else: ?>
        <div class="assessments-groups">
          <?php foreach ($status_groups as $status_key => $status): ?>
            <?php
            $is_consult   = !$is_search && $view_key === 'all' && $status_key === 'reviewed';
            $status_label = $is_consult ? 'Pending Consult' : $status['label'];
            $group_count  = count($rows_by_status[$status_key]);
            ?>
            <section class="assessments-group mt-8 first:mt-0" aria-label="<?= e($status_label); ?>">
              <h3 class="assessments-group-title flex items-baseline gap-2 pb-4 pt-3
                text-base font-semibold color-strong">
                <?= e($status_label); ?>
                <span class="assessments-group-count text-sm font-normal tabular-nums color-muted">
                  <?= $group_count; ?><?= $group_count === 1 ? ' assessment' : ' assessments'; ?>
                </span>
              </h3>
              <div class="assessments-panel"><?php $render_rows($rows_by_status[$status_key]); ?></div>
            </section>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>
