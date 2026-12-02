<?php

/**
 * Page: Dashboard follow-ups
 * Purpose: Queue of patients to contact after delivery, for operations and doctors, browsed by timing and team.
 * Structure: Sidebar (from lg) or Browse Queue disclosure: search, views (Action Needed, Upcoming, Completed), team
 *            links, Reset Demo. Content: view title, count and active filters, follow-up cards grouped by timing,
 *            then one drawer per listed follow-up with its history and the record form.
 * Data: includes/follow-ups-state.php (session demo records, rules, POST handling), includes/follow-up-item.php.
 *       ?view=<action|upcoming|completed>, ?team=<ops|doctor>, ?q=<name, follow-up, patient or order ID>,
 *       ?order=<RR-#####> (from Orders, the patient record and assessments; completed history is not limited to
 *       14 days, and the first view with follow-ups opens when no view is given).
 */

$page_title       = 'Follow-ups';
$page_description = 'Patients to contact after delivery.';
$page_current     = 'follow-ups';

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
    $patient     = $follow_ups['config']['patients'][$record['patient_id']];
    $search_text = implode(' ', [$patient['name'], $record['id'], $record['patient_id'], $record['order_id']]);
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

$search_field = [
  'variant'      => 'finder',
  'size'         => 'small',
  'name'         => 'q',
  'label'        => 'Search name or ID',
  'label_hidden' => true,
  'placeholder'  => 'Search name or ID',
  'value'        => $query,
];
$reset_button = [
  'label' => 'Reset Demo',
  'href'  => $queue_path . '?reset=1',
  'color' => 'default',
  'size'  => 'small',
];
$link_class = 'queue-link flex items-center gap-2 min-h-7 px-3 text-sm rounded-md color-default
  hover:bg-gray-100 hover:color-strong
  focus-visible:outline-2 focus-visible:outline-blue-800
  aria-[current=page]:bg-gray-100 aria-[current=page]:font-medium aria-[current=page]:color-strong';

$render_navigation = static function (string $id_prefix) use (
  $queue_path,
  $queue_href,
  $views,
  $teams,
  $view_counts,
  $view_key,
  $active_team,
  $order_filter,
  $query,
  $search_field,
  $reset_button,
  $link_class
): void {
  ?>
  <form method="get" action="<?= e($queue_path); ?>" class="queue-search mb-6" role="search">
    <?php if ($view_key !== 'action'): ?>
      <input type="hidden" name="view" value="<?= e($view_key); ?>">
    <?php endif; ?>
    <?php if ($active_team !== ''): ?>
      <input type="hidden" name="team" value="<?= e($active_team); ?>">
    <?php endif; ?>
    <?php if ($order_filter !== ''): ?>
      <input type="hidden" name="order" value="<?= e($order_filter); ?>">
    <?php endif; ?>
    <?php component('forms/input-group', ['id' => $id_prefix . '-search'] + $search_field); ?>
  </form>
  <nav class="queue-nav grid gap-6" aria-label="Follow-up queue views and teams">
    <div class="queue-group">
      <h2 id="<?= e($id_prefix . '-views'); ?>" class="queue-label px-3 text-xs uppercase color-muted">Queue</h2>
      <ul class="queue-links grid gap-0.5 mt-2" role="list" aria-labelledby="<?= e($id_prefix . '-views'); ?>">
        <?php foreach ($views as $key => $view): ?>
          <li class="queue-item">
            <a href="<?= e($queue_href($key, $active_team, $query, $order_filter)); ?>" class="<?= e($link_class); ?>"
              <?= $key === $view_key ? 'aria-current="page"' : ''; ?>>
              <?php svg($view['icon'], 'queue-icon size-4 shrink-0 opacity-50'); ?>
              <span class="queue-name min-w-0 flex-1"><?= e($view['label']); ?></span>
              <span class="queue-count tabular-nums color-muted"><?= $view_counts[$key]; ?></span>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
    <div class="queue-group">
      <h2 id="<?= e($id_prefix . '-teams'); ?>" class="queue-label px-3 text-xs uppercase color-muted">Team</h2>
      <ul class="queue-links grid gap-0.5 mt-2" role="list" aria-labelledby="<?= e($id_prefix . '-teams'); ?>">
        <?php foreach ($teams as $key => $team_label): ?>
          <li class="queue-item">
            <a href="<?= e($queue_href($view_key, $key, $query, $order_filter)); ?>" class="<?= e($link_class); ?>"
              <?= $key === $active_team ? 'aria-current="page"' : ''; ?>>
              <?= e($team_label); ?>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </nav>
  <div class="queue-reset mt-6 px-3">
    <?php component('button', $reset_button); ?>
  </div>
  <?php
};
?>
<section class="section section-follow-ups py-0!" aria-labelledby="follow-ups-title">
  <div class="follow-up-queue lg:flex lg:gap-8 lg:min-h-dvh lg:-my-6">
    <aside class="queue-sidebar hidden lg:block lg:w-80 lg:shrink-0 lg:py-6 lg:pr-6 lg:border-r lg:border-gray-200"
      aria-label="Follow-up queue">
      <div class="queue-sidebar-inner lg:sticky lg:top-6">
        <?php $render_navigation('follow-ups-nav'); ?>
      </div>
    </aside>

    <details class="queue-disclosure group mb-6 rounded-lg border border-gray-200 bg-white lg:hidden">
      <summary class="queue-summary flex items-center justify-between gap-2 min-h-11 px-4
        text-sm font-medium color-strong cursor-pointer list-none
        focus-visible:outline-2 focus-visible:outline-blue-800 [&::-webkit-details-marker]:hidden">
        Browse Queue
        <?php svg('arrow-down-s-line', 'queue-indicator size-4 shrink-0 group-open:rotate-180'); ?>
      </summary>
      <div class="queue-panel px-1 pb-4">
        <?php $render_navigation('follow-ups-menu'); ?>
      </div>
    </details>

    <div class="queue-content min-w-0 flex-1 lg:py-6">
      <?php if ($follow_ups['flash'] !== null): ?>
        <?php component('alert', [
          'tone'   => $follow_ups['flash']['tone'],
          'title'  => $follow_ups['flash']['title'],
          'action' => $follow_ups['flash']['action'] ?? [],
          'role'   => $follow_ups['flash']['tone'] === 'negative' ? 'alert' : 'status',
          'class'  => 'queue-notice mb-6',
        ]); ?>
      <?php endif; ?>

      <header class="queue-header mb-4">
        <h1 id="follow-ups-title" class="queue-title text-2xl font-semibold color-strong">
          <?= e($active_view['label']); ?>
        </h1>
        <p class="queue-meta mt-1 text-sm color-muted">
          <?= e($count_label); ?>
          <?php if ($active_team !== ''): ?> · <?= e($teams[$active_team]); ?><?php endif; ?>
          <?php if ($order_filter !== ''): ?>
            · Showing order <?= e($order_filter); ?>
            · <a href="<?= e($queue_href($view_key, $active_team, $query)); ?>" class="queue-clear link font-medium">
              Show All Follow-ups
            </a>
          <?php endif; ?>
          <?php if ($query !== ''): ?>
            · Matching “<?= e($query); ?>”
            · <a href="<?= e($queue_href($view_key, $active_team, '', $order_filter)); ?>"
              class="queue-clear link font-medium">
              Clear Search
            </a>
          <?php endif; ?>
        </p>
      </header>

      <?php if ($items_by_group === []): ?>
        <p class="queue-empty p-4 text-sm rounded-lg bg-white color-muted"><?= e($empty_label); ?></p>
      <?php else: ?>
        <div class="queue-groups grid gap-6">
          <?php foreach ($items_by_group as $key => $items): ?>
            <section class="queue-group" aria-label="<?= e($active_view['groups'][$key]); ?>">
              <?php if ($view_key === 'action'): ?>
                <h2 class="queue-group-title flex items-baseline gap-2 mb-3 text-base font-semibold color-strong">
                  <?= e($active_view['groups'][$key]); ?>
                  <span class="queue-group-count text-sm font-normal tabular-nums color-muted"><?= count($items); ?></span>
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
      <?php endif; ?>
    </div>
  </div>
</section>
<?php foreach ($items_by_group as $items): ?>
  <?php foreach ($items as $item): ?>
    <?php component('dashboard/queue-drawer', ['item' => $item, 'follow_ups' => $follow_ups]); ?>
  <?php endforeach; ?>
<?php endforeach; ?>
