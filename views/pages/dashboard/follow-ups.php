<?php

/**
 * Page: Dashboard follow-ups
 * Purpose: Queue of clients to contact after delivery, for operations and doctors, browsed by timing and team.
 * Structure: Header tabs (layout) link to one view per URL (?view=): Action Needed (Overdue and Due Today
 *            sections), Upcoming and Completed. The team filter (underline tabs with counts for the active view)
 *            sits at the end of the same row ($page_tabs_aside). The page renders the flash notice, the
 *            follow-up rows (dashboard/follow-up-row in dashboard/queue-list), then one drawer per listed
 *            follow-up with its history and the record form.
 *            The navigation finder searches follow-ups (?q=): results replace the views and the view tabs,
 *            grouped by timing, with Clear Search in the header actions. The team filter stays, without counts.
 * Data: includes/follow-ups-state.php (session demo records, rules, POST handling), includes/follow-up-item.php.
 *       ?view=<action|upcoming|completed>, ?team=<ops|doctor>, ?q=<name, follow-up, client or order ID>,
 *       ?order=<OD-#####> (from Orders, the client record and assessments; completed history is not limited to
 *       14 days, and the first view with follow-ups opens when no view is given).
 * Flow and rules: docs/flow-follow-ups.md.
 */

$page_title       = 'Follow-ups';
$page_description = 'Clients to contact after delivery.';
$page_current     = 'follow-ups';
// Designed for the tone-100 page, like Assessments: rows are white cards, so no content panel.
$page_panel       = false;

$views  = [
  'action'    => [
    'label'  => 'Action Needed',
    'groups' => ['overdue', 'due'],
    'empty'  => 'No follow-ups need action.',
  ],
  'upcoming'  => [
    'label'  => 'Upcoming',
    'groups' => ['upcoming'],
    'empty'  => 'No upcoming follow-ups.',
  ],
  'completed' => [
    'label'  => 'Completed',
    'groups' => ['completed'],
    'empty'  => 'No follow-ups completed in the last 14 days.',
  ],
];
$groups = ['overdue' => 'Overdue', 'due' => 'Due Today', 'upcoming' => 'Upcoming', 'completed' => 'Completed'];
$teams  = ['' => 'All Teams', 'ops' => 'Operations', 'doctor' => 'Doctors'];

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
$is_search               = $query !== '';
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

// Rows grouped by timing: the active view's groups, or every group for a search.
$items_by_group = [];
foreach ($is_search ? array_keys($groups) : $active_view['groups'] as $group_key) {
  foreach ($queue[$group_key] as $record) {
    $client      = $follow_ups['config']['clients'][$record['client_id']];
    $search_text = implode(' ', [$client['name'], $record['id'], $record['client_id'], $record['order_id']]);
    if (!$is_search || stripos($search_text, $query) !== false) {
      $items_by_group[$groups[$group_key]][] = $row_item($record);
    }
  }
}
$items    = array_merge([], ...array_values($items_by_group));
// Action Needed and search results are headed by timing; Upcoming and Completed hold one group each.
$sections = $is_search || $view_key === 'action' ? $items_by_group : [];

$empty_label = $active_view['empty'];
if ($order_filter !== '') {
  $empty_label = array_sum($view_counts) === 0
    ? 'No follow-ups for order ' . $order_filter . '.'
    : 'No follow-ups in ' . $active_view['label'] . ' for order ' . $order_filter . '.';
}
if ($is_search) {
  $empty_label = 'No follow-ups match “' . $query . '”. Try another name or ID.';
}

// The navigation finder searches this queue and keeps the current search.
$page_topbar = [
  'search' => [
    'action' => $queue_path,
    'field'  => [
      'name'        => 'q',
      'label'       => 'Search Follow-ups',
      'placeholder' => 'Search name or ID',
      'value'       => $query,
    ],
  ],
];

$page_subtitle = 'Contact clients after delivery and record each follow-up.';
$page_actions  = [
  [
    'label' => 'Reset Demo',
    'href'  => $queue_path . '?reset=1',
    'color' => 'default',
  ],
];
if ($order_filter !== '') {
  $page_subtitle = 'Showing order ' . $order_filter . '.';
  array_unshift($page_actions, [
    'label' => 'Show All Follow-ups',
    'href'  => $queue_href($view_key, $active_team, $query),
    'color' => 'default',
  ]);
}

$page_tabs = [
  'id'            => 'follow-ups-queue',
  'label'         => 'Follow-up queue views',
  'mode'          => 'links',
  'active'        => $view_key,
  'count_variant' => 'plain',
  'items'         => [],
];
foreach ($views as $key => $view) {
  $page_tabs['items'][$key] = [
    'label' => $view['label'],
    'href'  => $queue_href($key, $active_team, '', $order_filter),
    'count' => $view_counts[$key],
  ];
}

// Search results stand in for the views: the heading names the search, the tabs give way to Clear Search.
if ($is_search) {
  $page_heading = 'Results for “' . $query . '”';
  $page_tabs    = [];
  array_unshift($page_actions, [
    'label' => 'Clear Search',
    'href'  => $queue_href($view_key, $active_team, '', $order_filter),
    'color' => 'default',
  ]);
}

// Team filter at the end of the header tabs row; counts follow the active view (none for search results).
$page_tabs_aside = [
  'id'            => 'follow-ups-team',
  'label'         => 'Team',
  'mode'          => 'links',
  'active'        => $active_team,
  'count_variant' => 'plain',
  'items'         => [],
];
foreach ($teams as $key => $label) {
  $page_tabs_aside['items'][$key] = [
    'label' => $label,
    'href'  => $queue_href($view_key, $key, $query, $order_filter),
  ];
  if (!$is_search) {
    $team_group_counts                       = $follow_ups['team_counts'][$key];
    $page_tabs_aside['items'][$key]['count'] = array_sum(array_intersect_key(
      $team_group_counts,
      array_flip($active_view['groups']),
    ));
  }
}

$queue_list = [
  'empty'      => $empty_label,
  'render_row' => static function (array $item) use ($active_team): void {
    component('dashboard/follow-up-row', ['item' => $item, 'show_team' => $active_team === '']);
  },
];

?>
<?php if ($follow_ups['flash'] !== null): ?>
  <?php component('alert', [
    'role'  => $follow_ups['flash']['tone'] === 'negative' ? 'alert' : 'status',
    'class' => 'follow-ups-notice mb-6',
  ] + $follow_ups['flash']); ?>
<?php endif; ?>
<div class="follow-ups @container">
  <?php if ($sections !== []): ?>
    <?php component('dashboard/queue-sections', [
      'sections' => $sections,
      'noun'     => ['follow-up', 'follow-ups'],
      'list'     => $queue_list,
    ]); ?>
  <?php else: ?>
    <div class="follow-ups-panel rounded-lg">
      <?php component('dashboard/queue-list', $queue_list + ['rows' => $items]); ?>
    </div>
  <?php endif; ?>
</div>
<?php foreach ($items as $item): ?>
  <?php component('dashboard/queue-drawer', ['item' => $item, 'follow_ups' => $follow_ups]); ?>
<?php endforeach; ?>
