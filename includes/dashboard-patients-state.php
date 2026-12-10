<?php

/**
 * State: Patients directory
 * Purpose: Directory rows for /dashboard/patients, the patient page and the Doctors pages, with filters and
 *          pagination. Demo registrations share the directory for the current browser session.
 * Data: patients (seed + registrations, merged with the live summary), rows, row_groups, filters, counts (per
 *       filter value, keyed by filter), pagination. page_url(page, changes) takes optional query overrides.
 */
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

$patients = array_merge(
  array_values($_SESSION['dashboard_patients'] ?? []),
  require __DIR__ . '/dashboard-patients-data.php',
);
$query    = is_string($_GET['q'] ?? null) ? trim(substr($_GET['q'], 0, 150)) : '';
$assessment = is_string($_GET['assessment'] ?? null) ? $_GET['assessment'] : '';
$follow_up  = is_string($_GET['follow_up'] ?? null) ? $_GET['follow_up'] : '';
$group_by   = ($_GET['group_by'] ?? 'follow_up') === 'none' ? 'none' : 'follow_up';
$per_page   = in_array($_GET['per_page'] ?? '', ['5', '10', '15', '25'], true) ? (int) $_GET['per_page'] : 15;

if (!in_array($assessment, ['Pending Review', 'Reviewed', 'Not Submitted'], true)) {
  $assessment = '';
}
if (!in_array($follow_up, ['Due', 'Overdue', 'Upcoming', 'Not Scheduled'], true)) {
  $follow_up = '';
}

// Assessment status, next follow-up and the other care values come from the live stages
// (includes/dashboard-patients-live.php); the directory seed keeps identity, contact and the patient's doctor.
$patient_live = (static fn (): callable => require __DIR__ . '/dashboard-patients-live.php')();
foreach ($patients as &$patient) {
  $patient = array_merge($patient, $patient_live($patient['id']));
}
unset($patient);

$matches = static function (array $patient, string $assessment, string $follow_up) use ($query): bool {
  $searchable = implode(' ', [$patient['id'], $patient['name'], $patient['email'], $patient['phone']]);
  return ($query === '' || stripos($searchable, $query) !== false)
    && ($assessment === '' || $patient['assessment'] === $assessment)
    && ($follow_up === '' || $patient['follow_up_status'] === $follow_up);
};
$matched = array_values(array_filter($patients, static function (array $patient) use (
  $matches,
  $assessment,
  $follow_up
): bool {
  return $matches($patient, $assessment, $follow_up);
}));

// Filter counts: each filter counts against the search and the other filter, so a count is what its link shows.
$assessment_counts = ['' => 0, 'Pending Review' => 0, 'Reviewed' => 0, 'Not Submitted' => 0];
$follow_up_counts  = ['' => 0, 'Due' => 0, 'Overdue' => 0, 'Upcoming' => 0, 'Not Scheduled' => 0];
foreach ($patients as $patient) {
  if ($matches($patient, '', $follow_up)) {
    $assessment_counts['']++;
    $assessment_counts[$patient['assessment']] = ($assessment_counts[$patient['assessment']] ?? 0) + 1;
  }
  if ($matches($patient, $assessment, '')) {
    $follow_up_counts['']++;
    $follow_up_counts[$patient['follow_up_status']] = ($follow_up_counts[$patient['follow_up_status']] ?? 0) + 1;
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
  return asset_url('dashboard/patients/') . '?' . http_build_query(array_merge([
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
foreach ($rows as $row_order => $patient) {
  $row_groups[$patient['follow_up_status']][$row_order] = $patient;
}

return [
  'group_by'    => $group_by,
  'row_groups'  => $row_groups,
  'patients'    => $patients,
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
