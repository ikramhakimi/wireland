<?php

/**
 * Page: Dashboard assessments
 * Purpose: Workflow List review queue in the app layout: claim, release and follow up on assessments.
 * Structure: Header tabs (layout) link to one view per URL (?view=); the page renders the flash notice and the
 *            active view: Mine, Pending Consult, Open, All Active, Reviewed or Activity.
 *            The navigation finder searches assessments (?q=): results replace the view and the tabs, grouped by
 *            status, with Clear Search in the header actions.
 * Data: includes/assessments-state.php (session demo records, claim POST handling),
 *       includes/workflow-list-data.php (views, search, workload, Activity, headline summary).
 * Flow and rules: docs/flow-assessment.md.
 */

$page_title   = t('dashboard.nav.clinical.assessments');
$page_current = 'assessments';
// Designed for the tone-100 page: rows are white cards, so no content panel.
$page_panel   = false;

$assessments = require __DIR__ . '/../../../includes/assessments-state.php';
$query       = trim((string) filter_input(INPUT_GET, 'q'));
$workflow    = (static function () use ($assessments, $query): array {
  return require __DIR__ . '/../../../includes/workflow-list-data.php';
})();
$search_view = $workflow['search'];

$view_keys   = array_merge(array_keys($workflow['views']), ['activity']);
$active_view = in_array($_GET['view'] ?? '', $view_keys, true) ? $_GET['view'] : $workflow['active_view'];
$view_url    = static fn (string $view_key): string => $assessments['queue_url'] . '?view=' . rawurlencode($view_key);
$active_list = $workflow['views'][$active_view] ?? null;
if ($search_view !== null) {
  $active_view = 'search';
  $active_list = $search_view;
}

// The navigation finder searches this queue and keeps the current search.
$page_topbar = [
  'search' => [
    'action' => $assessments['queue_url'],
    'field'  => [
      'name'        => 'q',
      'label'       => 'Search Assessments',
      'placeholder' => 'Search name or ID',
      'value'       => $query,
    ],
  ],
];

$page_subtitle    = $workflow['summary'] !== ''
  ? $workflow['summary']
  : 'Claim new client assessments and follow up on cases in review.';
$page_actions     = [
  [
    'label' => 'Reset Demo',
    'href'  => $assessments['queue_url'] . '?reset=1',
    'color' => 'default',
  ],
];
$page_tabs        = [
  'id'               => 'assessments-queue',
  'label'            => 'Review queue views',
  'mode'             => 'links',
  'tone'             => 'inverse',
  'active'           => $active_view,
  'count_variant'    => 'plain',
  'split_at_divider' => true,
  'items'            => [],
];

foreach ($workflow['views'] as $view_key => $view) {
  $page_tabs['items'][$view_key] = [
    'label'          => $view['label'],
    'href'           => $view_url($view_key),
    'count'          => count($view['rows']),
    'divider_before' => $view_key === 'open',
  ];
}
$page_tabs['items']['activity'] = [
  'label' => 'Activity',
  'href'  => $view_url('activity'),
];

// Search results stand in for the views: the heading names the search, the tabs give way to Clear Search.
if ($search_view !== null) {
  $result_count  = count($search_view['rows']);
  $page_heading  = $search_view['label'];
  $page_subtitle = $result_count . ($result_count === 1 ? ' assessment' : ' assessments');
  $page_tabs     = [];
  array_unshift($page_actions, [
    'label' => 'Clear Search',
    'href'  => $assessments['queue_url'],
    'color' => 'default',
  ]);
}

$queue_list = $workflow['queue_list'] + ['id_prefix' => 'assessments'];

?>
<?php if ($assessments['flash'] !== null): ?>
  <?php component('alert', [
    'tone'   => $assessments['flash']['tone'],
    'title'  => $assessments['flash']['title'],
    'role'   => $assessments['flash']['tone'] === 'negative' ? 'alert' : 'status',
    'action' => ($assessments['flash']['review_href'] ?? '') !== ''
      ? ['label' => 'Review', 'href' => $assessments['flash']['review_href'], 'color' => 'default', 'size' => 'small']
      : [],
    'class'  => 'assessments-notice mb-6',
  ]); ?>
<?php endif; ?>
<div class="assessments @container">
  <?php if ($active_view === 'activity'): ?>
    <?php component('dashboard/workflow-activity', [
      'days'  => $workflow['activity_days'],
      'empty' => $workflow['activity_empty'],
    ]); ?>
  <?php else: ?>
    <?php component('dashboard/workflow-view', [
      'view_key' => $active_view,
      'view'     => $active_list,
      'list'     => $queue_list,
      'workload' => $workflow['workload'],
    ]); ?>
  <?php endif; ?>
</div>
