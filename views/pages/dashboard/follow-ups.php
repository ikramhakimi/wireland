<?php

/**
 * Page: Dashboard follow-ups
 * Purpose: Queue of patients to contact after delivery, for operations and doctors.
 * Structure: Header; team and order filters; recorded-outcome status; Overdue, Due Today, Upcoming and Completed groups;
 *            one drawer per follow-up with its history and the record form. A prescription refill request
 *            (Needs Approval) shows the patient's prescription and Approve Refill or Review Again.
 * Data: includes/follow-ups-state.php (session demo records, rules, POST handling).
 */

$page_title       = 'Follow-ups';
$page_description = 'Patients to contact after delivery.';
$page_current     = 'follow-ups';

$follow_up_order_filter  = true;
$follow_up_refill_orders = true;
$follow_ups              = require __DIR__ . '/../../../includes/follow-ups-state.php';
$order_filter            = $follow_ups['order_filter'];
$follow_ups_url         = asset_url('dashboard/follow-ups/');

$page_header = [
  'title'    => $page_title,
  'title_id' => 'follow-ups-title',
];
$team_field = [
  'id'      => 'follow-ups-team',
  'name'    => 'team',
  'label'   => 'Team',
  'type'    => 'select',
  'value'   => $follow_ups['team'],
  'options' => [
    ['value' => '', 'label' => 'All Teams'],
    ['value' => 'ops', 'label' => 'Operations'],
    ['value' => 'doctor', 'label' => 'Doctor'],
  ],
];
$filter_button = [
  'label'   => 'Filter',
  'element' => 'button',
  'type'    => 'submit',
  'color'   => 'default',
];
$reset_button = [
  'label' => 'Reset Demo',
  'href'  => asset_url('dashboard/follow-ups/') . '?reset=1',
  'color' => 'default',
];
$groups = [
  'overdue'   => 'Overdue',
  'due'       => 'Due Today',
  'upcoming'  => 'Upcoming',
  'completed' => 'Completed',
];

$row_item   = require __DIR__ . '/../../../includes/follow-up-item.php';
$open_count = count($follow_ups['queue']['overdue']) + count($follow_ups['queue']['due']);
?>
<section class="section section-follow-ups py-0!" aria-labelledby="follow-ups-title">
  <?php component('dashboard/header', $page_header); ?>

  <form action="<?= e($follow_ups_url); ?>" method="get"
    class="filter flex flex-wrap items-end gap-3 mt-10">
    <?php if ($order_filter !== ''): ?>
      <input type="hidden" name="order" value="<?= e($order_filter); ?>">
    <?php endif; ?>
    <div class="filter-field w-48">
      <?php component('forms/field', $team_field); ?>
    </div>
    <?php component('button', $filter_button); ?>
    <div class="filter-reset ml-auto">
      <?php component('button', $reset_button); ?>
    </div>
  </form>

  <?php if ($order_filter !== ''): ?>
    <p class="follow-ups-filter mt-3 text-sm color-muted">
      Showing order <?= e($order_filter); ?> ·
      <a href="<?= e($follow_ups_url); ?>" class="follow-ups-clear underline decoration-slate-300 underline-offset-4
        hover:decoration-current focus-visible:outline-2 focus-visible:outline-offset-2
        focus-visible:outline-blue-800">Clear</a>
    </p>
  <?php endif; ?>

  <?php if ($follow_ups['flash'] !== null): ?>
    <?php component('alert', [
      'tone'   => $follow_ups['flash']['tone'],
      'title'  => $follow_ups['flash']['title'],
      'action' => $follow_ups['flash']['action'] ?? [],
      'role'   => $follow_ups['flash']['tone'] === 'negative' ? 'alert' : 'status',
      'class'  => 'follow-ups-notice mt-6',
    ]); ?>
  <?php endif; ?>

  <p class="follow-ups-count mt-6 text-sm color-muted">
    <?= e($open_count === 0 ? 'No follow-ups due today.' : $open_count . ' to contact today.'); ?>
    Follow-ups start a week before a supply runs out.
  </p>

  <div class="follow-ups @container mt-6">
    <?php foreach ($groups as $group_key => $group_label): ?>
      <?php
      $group_rows = $follow_ups['queue'][$group_key];
      $panel_id   = 'follow-ups-' . $group_key;
      ?>
      <section class="follow-ups-group mt-5 first:mt-0" aria-label="<?= e($group_label); ?>">
        <?php component('toggle-collapse', [
          'variant'     => 'filled',
          'label'       => $group_label,
          'controls'    => $panel_id,
          'count_label' => count($group_rows) . (count($group_rows) === 1 ? ' follow-up' : ' follow-ups'),
          'expanded'    => $group_rows !== [],
        ]); ?>
        <div id="<?= e($panel_id); ?>" class="follow-ups-panel mt-2 rounded-lg bg-white"
          <?= $group_rows === [] ? 'hidden' : ''; ?>>
          <ul class="follow-ups-list" role="list">
            <?php foreach ($group_rows as $record): ?>
              <?php component('dashboard/follow-up-row', ['item' => $row_item($record)]); ?>
            <?php endforeach; ?>
          </ul>
        </div>
      </section>
    <?php endforeach; ?>
  </div>
</section>
<?php foreach ($groups as $group_key => $group_label): ?>
  <?php foreach ($follow_ups['queue'][$group_key] as $record): ?>
    <?php component('dashboard/follow-up-drawer', ['item' => $row_item($record), 'follow_ups' => $follow_ups]); ?>
  <?php endforeach; ?>
<?php endforeach; ?>
