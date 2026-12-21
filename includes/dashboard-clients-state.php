<?php

/**
 * State: Clients directory
 * Purpose: Directory rows for /dashboard/clients, the client page and the Doctors pages, with filters and
 *          pagination. Demo registrations share the directory for the current browser session.
 * Data: clients (seed + registrations, merged with the live summary), rows, filters, counts (per
 *       filter value, keyed by filter), pagination. page_url(page, changes) takes optional query overrides.
 */
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

$clients = array_merge(
  array_values($_SESSION['dashboard_clients'] ?? []),
  require __DIR__ . '/dashboard-clients-data.php',
);
$query      = is_string($_GET['q'] ?? null) ? trim(substr($_GET['q'], 0, 150)) : '';
$assessment = is_string($_GET['assessment'] ?? null) ? $_GET['assessment'] : '';
$per_page   = in_array($_GET['per_page'] ?? '', ['5', '10', '15', '20', '25'], true) ? (int) $_GET['per_page'] : 20;

if (!in_array($assessment, ['Pending Review', 'Reviewed', 'Not Submitted'], true)) {
  $assessment = '';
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

$matches = static function (array $client, string $assessment) use ($query): bool {
  $searchable = implode(' ', [$client['id'], $client['name'], $client['email'], $client['phone']]);
  return ($query === '' || stripos($searchable, $query) !== false)
    && ($assessment === '' || $client['assessment'] === $assessment);
};
$matched = array_values(array_filter(
  $clients,
  static fn (array $client): bool => $matches($client, $assessment),
));

// Assessment counts follow the search, so a count is what its link shows.
$assessment_counts = ['' => 0, 'Pending Review' => 0, 'Reviewed' => 0, 'Not Submitted' => 0];
foreach ($clients as $client) {
  if ($matches($client, '')) {
    $assessment_counts['']++;
    $assessment_counts[$client['assessment']] = ($assessment_counts[$client['assessment']] ?? 0) + 1;
  }
}

$total       = count($matched);
$page_count  = max(1, (int) ceil($total / $per_page));
$page_number = filter_var($_GET['page'] ?? 1, FILTER_VALIDATE_INT);
$page_number = min($page_count, max(1, $page_number ?: 1));
$page_url    = static function (int $page, array $changes = []) use (
  $query,
  $assessment,
  $per_page
): string {
  return asset_url('dashboard/clients/') . '?' . http_build_query(array_merge([
    'q'          => $query,
    'assessment' => $assessment,
    'per_page'   => $per_page,
    'page'       => $page,
  ], $changes));
};

$rows = array_slice($matched, ($page_number - 1) * $per_page, $per_page);

return [
  'clients'     => $clients,
  'rows'        => $rows,
  'query'       => $query,
  'assessment'  => $assessment,
  'counts'      => ['assessment' => $assessment_counts],
  'per_page'    => $per_page,
  'total'       => $total,
  'page_number' => $page_number,
  'page_count'  => $page_count,
  'first'       => $total === 0 ? 0 : ($page_number - 1) * $per_page + 1,
  'last'        => min($page_number * $per_page, $total),
  'page_url'    => $page_url,
];
