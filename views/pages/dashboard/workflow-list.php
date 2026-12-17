<?php

/**
 * Page: Workflow List
 * Purpose: Alternate doctor review queue for claiming and reviewing assessments.
 * Structure: Header and claim status, then view tabs based on Assessments: Mine views (Mine, Pending Consult),
 *            a divider, then Team views (Open, All Active, Reviewed) aligned to the end of the row.
 *            Mine groups rows under Client Replies, In Review and Awaiting Client headings.
 *            All Active and Reviewed group rows by status; All Active also lists active cases per doctor.
 *            Activity (last tab) lists team events from the last reviewed_days days, grouped by day.
 * Data: includes/assessments-state.php (session demo records, claim POST handling),
 *       includes/workflow-list-data.php (views, workload, Activity, headline summary).
 * Flow and rules: docs/flow-assessment.md.
 */

$page_title            = t('dashboard.nav.system.workflow_list');
$page_current          = 'workflow-list';
$assessment_queue_path = 'dashboard/workflow-list/';

$assessments = require __DIR__ . '/../../../includes/assessments-state.php';
$workflow    = (static function () use ($assessments): array {
  return require __DIR__ . '/../../../includes/workflow-list-data.php';
})();

$reset_button = [
  'label' => 'Reset Demo',
  'href'  => $assessments['queue_url'] . '?reset=1',
  'color' => 'default',
];
$page_header  = [
  'title'       => $page_title,
  'title_id'    => 'assessments-title',
  'description' => $workflow['summary'] !== ''
    ? $workflow['summary']
    : 'Claim new client assessments and follow up on cases in review.',
  'actions'     => [$reset_button],
];
$queue_list   = $workflow['queue_list'] + ['id_prefix' => 'workflow'];
$queue_tabs   = [
  'id'               => 'workflow-queue',
  'label'            => 'Review queue views',
  'active'           => $workflow['active_view'],
  'variant'          => 'underline',
  'count_variant'    => 'plain',
  'split_at_divider' => true,
  'items'            => [],
];

foreach ($workflow['views'] as $view_key => $view) {
  $queue_tabs['items'][$view_key] = [
    'label'          => $view['label'],
    'count'          => count($view['rows']),
    'divider_before' => $view_key === 'open',
    'content'        => static function () use ($queue_list, $view, $view_key, $workflow): void {
      component('dashboard/workflow-view', [
        'view_key' => $view_key,
        'view'     => $view,
        'list'     => $queue_list,
        'workload' => $workflow['workload'],
      ]);
    },
  ];
}

$queue_tabs['items']['activity'] = [
  'label'   => 'Activity',
  'content' => static function () use ($workflow): void {
    component('dashboard/workflow-activity', [
      'days'  => $workflow['activity_days'],
      'empty' => $workflow['activity_empty'],
    ]);
  },
];
?>
<section class="section-assessments" aria-labelledby="assessments-title">

  <?php if ($assessments['flash'] !== null): ?>
    <?php component('alert', [
      'tone'   => $assessments['flash']['tone'],
      'title'  => $assessments['flash']['title'],
      'role'   => $assessments['flash']['tone'] === 'negative' ? 'alert' : 'status',
      'action' => ($assessments['flash']['review_href'] ?? '') !== ''
        ? ['label' => 'Review', 'href' => $assessments['flash']['review_href'], 'color' => 'default', 'size' => 'small']
        : [],
      'class'  => 'assessments-notice mt-6',
    ]); ?>
  <?php endif; ?>

  <div class="assessments @container mt-6">
    <?php component('tabs', $queue_tabs); ?>
  </div>
</section>
