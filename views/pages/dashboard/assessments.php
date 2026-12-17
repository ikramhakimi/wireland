<?php

/**
 * Page: Dashboard assessments
 * Purpose: Default doctor review queue. Doctors find work by what it is waiting on, then claim or review it.
 * Structure: Claim status; sidebar | content. Sidebar (from lg): Mine views (Client Replies, In Review,
 *            Awaiting Client, Pending Consult, then a Follow-ups link to the doctor's follow-up queue), Team views (Open, All Active, Reviewed) and Active by Owner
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
$page_flush   = true;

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
  'replies'  => ['label' => 'Client Replies', 'icon' => 'chat-history-line', 'empty' => 'No client replies to review.'],
  'review'   => ['label' => 'In Review', 'icon' => 'file-copy-line', 'empty' => 'No assessments in review.'],
  'waiting'  => [
    'label' => 'Awaiting Client',
    'icon'  => 'time-line',
    'empty' => 'No assessments awaiting a client reply.',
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

// Default view: client replies, then In Review; Open while the doctor has no cases. A claim opens its case's view.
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
    $owners[$doctor_key] = doctor_short_name($assessments['doctors'], $doctor_key);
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
  $name = $assessments['clients'][$record['client_id']]['name'] ?? '';

  return stripos(implode(' ', [$name, $record['id'], $record['client_id']]), $query) !== false;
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

$nav_groups = [];
foreach ($nav_sections as $section_key => $section) {
  $links = [];
  foreach ($section['views'] as $key) {
    $links[] = [
      'label'   => $views[$key]['label'],
      'icon'    => $views[$key]['icon'],
      'href'    => $view_href($key),
      'count'   => $view_counts[$key],
      'current' => !$is_search && $key === $view_key && $owner_key === '',
    ];
  }
  $nav_groups[$section_key] = [
    'label' => $section['label'],
    'links' => array_merge($links, $nav_links[$section_key] ?? []),
  ];
}
$nav_groups['mine']['meta'] = count($queue['mine']) . ' assigned';

$owner_links = [];
foreach ($owners as $key => $label) {
  $count = $owner_counts[$key] ?? 0;
  $owner_links[] = [
    'label'    => $label,
    'href'     => $view_href('all', $key),
    'count'    => $count,
    'current'  => !$is_search && $owner_key === $key,
    'progress' => (int) round($count / max(1, $view_counts['all']) * 100),
  ];
}
$nav_groups['owners'] = ['label' => 'Active by Owner', 'links' => $owner_links];

$clear_search = ['label' => 'Clear Search', 'href' => $view_href($view_key, $owner_key)];
$meta         = $is_search && $rows !== [] ? [$clear_search] : [];
$empty        = null;
if ($rows === []) {
  $empty = ['label' => $views[$view_key]['empty']];
  if ($is_search && $pool_rows !== []) {
    $empty = ['label' => 'No assessments match “' . $query . '”.', 'action' => $clear_search];
  } elseif ($view_key !== 'open' && $view_counts['open'] > 0) {
    $empty['action'] = ['label' => 'Browse Open', 'href' => $view_href('open')];
  }
}

$notice = $assessments['flash'];
if ($notice !== null && ($notice['review_href'] ?? '') !== '') {
  $notice['action'] = ['label' => 'Review', 'href' => $notice['review_href'], 'color' => 'default', 'size' => 'small'];
}

$render_rows = static function (array $group_rows) use ($assessments, $row_item, $view_key): void {
  $is_mine = in_array($view_key, ['replies', 'review', 'waiting', 'consults'], true);
  ?>
  <ul class="queue-cards grid gap-3" role="list">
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

$render_results = static function () use (
  $rows,
  $shows_status,
  $render_rows,
  $status_groups,
  $rows_by_status,
  $is_search,
  $view_key
): void {
  if (!$shows_status) {
    ?>
    <div class="queue-group-content"><?php $render_rows($rows); ?></div>
    <?php
    return;
  }
  ?>
  <div class="queue-groups">
    <?php foreach ($status_groups as $status_key => $status): ?>
      <?php
      $is_consult   = !$is_search && $view_key === 'all' && $status_key === 'reviewed';
      $status_label = $is_consult ? 'Pending Consult' : $status['label'];
      $group_count  = count($rows_by_status[$status_key]);
      ?>
      <section class="queue-group mt-8 first:mt-0" aria-label="<?= e($status_label); ?>">
        <h3 class="queue-group-title flex items-baseline gap-2 pb-4 pt-3
          text-lg font-semibold color-strong">
          <?= e($status_label); ?>
          <span class="queue-group-count text-base font-normal tabular-nums color-muted">
            <?= $group_count; ?><?= $group_count === 1 ? ' assessment' : ' assessments'; ?>
          </span>
        </h3>
        <div class="queue-group-content"><?php $render_rows($rows_by_status[$status_key]); ?></div>
      </section>
    <?php endforeach; ?>
  </div>
  <?php
};

component('dashboard/queue-page', [
  'id'                => 'workflow-brief',
  'title'             => $content_title,
  'title_level'       => 2,
  'count_label'       => $row_count . ($row_count === 1 ? ' assessment' : ' assessments'),
  'sidebar_label'     => 'Review queue',
  'nav_label'         => 'Review queue sections',
  'nav_groups'        => $nav_groups,
  'search_url'        => $queue_url,
  'search_params'     => array_filter(['view' => $view_key, 'owner' => $owner_key], 'strlen'),
  'query'             => $query,
  'notice'            => $notice,
  'meta'              => $meta,
  'empty'             => $empty,
  'render_results'    => $render_results,
  'inline_heading'    => true,
  'content_container' => true,
]);
