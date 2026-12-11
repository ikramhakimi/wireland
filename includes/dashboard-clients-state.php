<?php

/**
 * State: Clients directory
 * Purpose: Directory rows for /dashboard/clients, the client page and the Doctors pages, with filters and
 *          pagination. Demo registrations share the directory for the current browser session.
 * Data: clients (seed + registrations, merged with the live summary), rows, row_groups, filters, counts (per
 *       filter value, keyed by filter), pagination. page_url(page, changes) takes optional query overrides.
 */
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

$clients = array_merge(
  array_values($_SESSION['dashboard_clients'] ?? []),
  require __DIR__ . '/dashboard-clients-data.php',
);
$query    = is_string($_GET['q'] ?? null) ? trim(substr($_GET['q'], 0, 150)) : '';
$assessment = is_string($_GET['assessment'] ?? null) ? $_GET['assessment'] : '';
$follow_up  = is_string($_GET['follow_up'] ?? null) ? $_GET['follow_up'] : '';
$group_by   = ($_GET['group_by'] ?? 'follow_up') === 'none' ? 'none' : 'follow_up';
$per_page   = in_array($_GET['per_page'] ?? '', ['5', '10', '15', '20', '25'], true) ? (int) $_GET['per_page'] : 20;

if (!in_array($assessment, ['Pending Review', 'Reviewed', 'Not Submitted'], true)) {
  $assessment = '';
}
if (!in_array($follow_up, ['Due', 'Overdue', 'Upcoming', 'Not Scheduled'], true)) {
  $follow_up = '';
}

// Assessment status, next follow-up and the other care values come from the live stages
// (includes/dashboard-clients-live.php); the directory seed keeps identity, contact and the client's doctor.
$client_live = (static fn (): callable => require __DIR__ . '/dashboard-clients-live.php')();
foreach ($clients as &$client) {
  $client = array_merge($client, $client_live($client['id']));
  // A doctor is assigned only once an assessment is submitted, so drop the seed doctor when the live stages have none.
  if ($client['assessment'] === 'Not Submitted') {
    $client['doctor'] = null;
  }
}
unset($client);

$matches = static function (array $client, string $assessment, string $follow_up) use ($query): bool {
  $searchable = implode(' ', [$client['id'], $client['name'], $client['email'], $client['phone']]);
  return ($query === '' || stripos($searchable, $query) !== false)
    && ($assessment === '' || $client['assessment'] === $assessment)
    && ($follow_up === '' || $client['follow_up_status'] === $follow_up);
};
$matched = array_values(array_filter($clients, static function (array $client) use (
  $matches,
  $assessment,
  $follow_up
): bool {
  return $matches($client, $assessment, $follow_up);
}));

// Filter counts: each filter counts against the search and the other filter, so a count is what its link shows.
$assessment_counts = ['' => 0, 'Pending Review' => 0, 'Reviewed' => 0, 'Not Submitted' => 0];
$follow_up_counts  = ['' => 0, 'Due' => 0, 'Overdue' => 0, 'Upcoming' => 0, 'Not Scheduled' => 0];
foreach ($clients as $client) {
  if ($matches($client, '', $follow_up)) {
    $assessment_counts['']++;
    $assessment_counts[$client['assessment']] = ($assessment_counts[$client['assessment']] ?? 0) + 1;
  }
  if ($matches($client, $assessment, '')) {
    $follow_up_counts['']++;
    $follow_up_counts[$client['follow_up_status']] = ($follow_up_counts[$client['follow_up_status']] ?? 0) + 1;
  }
}

$total       = count($matched);
$page_count  = max(1, (int) ceil($total / $per_page));
$page_number = filter_var($_GET['page'] ?? 1, FILTER_VALIDATE_INT);
$page_number = min($page_count, max(1, $page_number ?: 1));
$page_url    = static function (int $page, array $changes = []) use (
  $query,
  $assessment,
  $follow_up,
  $per_page,
  $group_by
): string {
  return asset_url('dashboard/clients/') . '?' . http_build_query(array_merge([
    'q'          => $query,
    'assessment' => $assessment,
    'follow_up'  => $follow_up,
    'per_page'   => $per_page,
    'page'       => $page,
    'group_by'   => $group_by,
  ], $changes));
};

$rows = array_slice($matched, ($page_number - 1) * $per_page, $per_page);
$row_groups = ['Overdue' => [], 'Due' => [], 'Upcoming' => [], 'Not Scheduled' => []];
foreach ($rows as $row_order => $client) {
  $row_groups[$client['follow_up_status']][$row_order] = $client;
}

return [
  'group_by'    => $group_by,
  'row_groups'  => $row_groups,
  'clients'     => $clients,
  'rows'        => $rows,
  'query'       => $query,
  'assessment'  => $assessment,
  'follow_up'   => $follow_up,
  'counts'      => ['assessment' => $assessment_counts, 'follow_up' => $follow_up_counts],
  'per_page'    => $per_page,
  'total'       => $total,
  'page_number' => $page_number,
  'page_count'  => $page_count,
  'first'       => $total === 0 ? 0 : ($page_number - 1) * $per_page + 1,
  'last'        => min($page_number * $per_page, $total),
  'page_url'    => $page_url,
];
