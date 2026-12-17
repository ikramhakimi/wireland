<?php

/**
 * Page: Dashboard follow-ups
 * Purpose: Queue of clients to contact after delivery, for operations and doctors, browsed by timing and team.
 * Structure: Sidebar (from lg) or Browse Queue disclosure: search, views (Action Needed, Upcoming, Completed), team
 *            links, Reset Demo. Content: view title, count and active filters, follow-up cards grouped by timing,
 *            then one drawer per listed follow-up with its history and the record form.
 * Data: includes/follow-ups-state.php (session demo records, rules, POST handling), includes/follow-up-item.php.
 *       ?view=<action|upcoming|completed>, ?team=<ops|doctor>, ?q=<name, follow-up, client or order ID>,
 *       ?order=<OD-#####> (from Orders, the client record and assessments; completed history is not limited to
 *       14 days, and the first view with follow-ups opens when no view is given).
 */

$page_title       = 'Follow-ups';
$page_description = 'Clients to contact after delivery.';
$page_current     = 'follow-ups';
$page_subtitle    = 'Contact clients after delivery and record each follow-up.';
$page_flush       = true;

$views = [
  'action'    => [
    'label'  => 'Action Needed',
    'icon'   => 'time-line',
    'groups' => ['overdue' => 'Overdue', 'due' => 'Due Today'],
    'empty'  => 'No follow-ups need action.',
  ],
  'upcoming'  => [
    'label'  => 'Upcoming',
    'icon'   => 'calendar-line',
    'groups' => ['upcoming' => 'Upcoming'],
    'empty'  => 'No upcoming follow-ups.',
  ],
  'completed' => [
    'label'  => 'Completed',
    'icon'   => 'checkbox-circle-line',
    'groups' => ['completed' => 'Completed'],
    'empty'  => 'No follow-ups completed in the last 14 days.',
  ],
];
$teams = ['' => 'All Teams', 'ops' => 'Operations', 'doctor' => 'Doctor'];

$view_query = (string) filter_input(INPUT_GET, 'view');
$view_query = isset($views[$view_query]) ? $view_query : '';
$query      = trim((string) filter_input(INPUT_GET, 'q'));

$follow_up_order_filter  = true;
$follow_up_refill_orders = true;
$follow_up_queue_params  = array_filter(['view' => $view_query === 'action' ? '' : $view_query, 'q' => $query], 'strlen');
$follow_ups              = require __DIR__ . '/../../../includes/follow-ups-state.php';
$row_item                = require __DIR__ . '/../../../includes/follow-up-item.php';
$queue_path              = asset_url('dashboard/follow-ups/');
$active_team             = $follow_ups['team'];
$order_filter            = $follow_ups['order_filter'];
$queue                   = $follow_ups['queue'];
$view_counts             = [
  'action'    => count($queue['overdue']) + count($queue['due']),
  'upcoming'  => count($queue['upcoming']),
  'completed' => count($queue['completed']),
];

// Default view: Action Needed; for one order, the first view that has its follow-ups.
$view_key = $view_query !== '' ? $view_query : 'action';
if ($view_query === '' && $order_filter !== '' && $view_counts['action'] === 0) {
  $view_key = array_keys(array_filter($view_counts))[0] ?? 'action';
}
$active_view = $views[$view_key];

$queue_href = static function (string $view, string $team, string $search, string $order = '') use ($queue_path): string {
  $params = array_filter([
    'view'  => $view === 'action' ? '' : $view,
    'team'  => $team,
    'q'     => $search,
    'order' => $order,
  ], 'strlen');

  return $queue_path . ($params === [] ? '' : '?' . http_build_query($params));
};

$items_by_group = [];
foreach ($active_view['groups'] as $key => $label) {
  foreach ($queue[$key] as $record) {
    $client      = $follow_ups['config']['clients'][$record['client_id']];
    $search_text = implode(' ', [$client['name'], $record['id'], $record['client_id'], $record['order_id']]);
    if ($query === '' || stripos($search_text, $query) !== false) {
      $items_by_group[$key][] = $row_item($record);
    }
  }
}
$row_count   = array_sum(array_map('count', $items_by_group));
$count_label = $row_count . ($row_count === 1 ? ' follow-up' : ' follow-ups');
$empty_label = $active_view['empty'];
if ($order_filter !== '') {
  $empty_label = array_sum($view_counts) === 0
    ? 'No follow-ups for order ' . $order_filter . '.'
    : 'No follow-ups in ' . $active_view['label'] . ' for order ' . $order_filter . '.';
}
if ($query !== '') {
  $empty_label = 'No follow-ups match this search.';
}

$view_links = [];
foreach ($views as $key => $view) {
  $view_links[] = [
    'label'   => $view['label'],
    'icon'    => $view['icon'],
    'href'    => $queue_href($key, $active_team, $query, $order_filter),
    'count'   => $view_counts[$key],
    'current' => $key === $view_key,
  ];
}
$team_links = [];
foreach ($teams as $key => $label) {
  $team_links[] = [
    'label'   => $label,
    'href'    => $queue_href($view_key, $key, $query, $order_filter),
    'current' => $key === $active_team,
  ];
}
$nav_groups = [
  'views' => ['label' => 'Queue', 'links' => $view_links],
  'teams' => ['label' => 'Team', 'links' => $team_links],
];

$meta = [];
if ($active_team !== '') {
  $meta[] = ['label' => $teams[$active_team]];
}
if ($order_filter !== '') {
  $meta[] = ['label' => 'Showing order ' . $order_filter];
  $meta[] = ['label' => 'Show All Follow-ups', 'href' => $queue_href($view_key, $active_team, $query)];
}
if ($query !== '') {
  $meta[] = ['label' => 'Matching “' . $query . '”'];
  $meta[] = ['label' => 'Clear Search', 'href' => $queue_href($view_key, $active_team, '', $order_filter)];
}

$render_results = static function () use ($items_by_group, $active_view, $view_key): void {
  ?>
  <div class="queue-groups grid gap-6">
    <?php foreach ($items_by_group as $key => $items): ?>
      <section class="queue-group" aria-label="<?= e($active_view['groups'][$key]); ?>">
        <?php if ($view_key === 'action'): ?>
          <h2 class="queue-group-title flex items-baseline gap-2 mb-3 text-lg font-semibold color-strong">
            <?= e($active_view['groups'][$key]); ?>
            <span class="queue-group-count text-base font-normal tabular-nums color-muted"><?= count($items); ?></span>
          </h2>
        <?php endif; ?>
        <ul class="queue-cards grid gap-3" role="list">
          <?php foreach ($items as $item): ?>
            <?php component('dashboard/queue-card', [
              'layout' => 'follow-up',
              'item'   => $item,
            ]); ?>
          <?php endforeach; ?>
        </ul>
      </section>
    <?php endforeach; ?>
  </div>
  <?php
};

component('dashboard/queue-page', [
  'id'             => 'follow-ups',
  'title'          => $active_view['label'],
  'title_level'    => 2,
  'count_label'    => $count_label,
  'sidebar_label'  => 'Follow-up queue',
  'nav_label'      => 'Follow-up queue views and teams',
  'nav_groups'     => $nav_groups,
  'search_url'     => $queue_path,
  'search_params'  => array_filter([
    'view'  => $view_key === 'action' ? '' : $view_key,
    'team'  => $active_team,
    'order' => $order_filter,
  ], 'strlen'),
  'query'          => $query,
  'notice'         => $follow_ups['flash'],
  'meta'           => $meta,
  'empty'          => $items_by_group === [] ? ['label' => $empty_label] : null,
  'render_results' => $render_results,
]);
?>
<?php foreach ($items_by_group as $items): ?>
  <?php foreach ($items as $item): ?>
    <?php component('dashboard/queue-drawer', ['item' => $item, 'follow_ups' => $follow_ups]); ?>
  <?php endforeach; ?>
<?php endforeach; ?>
