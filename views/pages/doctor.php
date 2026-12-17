<?php

/**
 * Page: Doctor assessments (app)
 * Purpose: Workflow List review queue in the app layout: claim, release and follow up on assessments.
 * Structure: Header tabs (layout) link to one view per URL (?view=); the page renders the flash notice and the
 *            active view: Mine, Pending Consult, Open, All Active, Reviewed or Activity.
 * Data: includes/assessments-state.php (session demo records, claim POST handling),
 *       includes/workflow-list-data.php (views, workload, Activity, headline summary).
 * Flow and rules: docs/flow-assessment.md.
 */

$page_title            = t('dashboard.nav.clinical.assessments');
$page_current          = 'doctor';
// Designed for the tone-100 page: rows are white cards, so no content panel.
$page_panel            = false;
$assessment_queue_path = 'doctor/';

$assessments = require __DIR__ . '/../../includes/assessments-state.php';
$workflow    = (static function () use ($assessments): array {
  return require __DIR__ . '/../../includes/workflow-list-data.php';
})();

$view_keys   = array_merge(array_keys($workflow['views']), ['activity']);
$active_view = in_array($_GET['view'] ?? '', $view_keys, true) ? $_GET['view'] : $workflow['active_view'];
$view_url    = static fn (string $view_key): string => $assessments['queue_url'] . '?view=' . rawurlencode($view_key);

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
  'id'               => 'doctor-queue',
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

$queue_list = $workflow['queue_list'] + ['id_prefix' => 'doctor'];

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
      'view'     => $workflow['views'][$active_view],
      'list'     => $queue_list,
      'workload' => $workflow['workload'],
    ]); ?>
  <?php endif; ?>
</div>
