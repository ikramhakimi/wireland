<?php

// Demo follow-ups in the shape of includes/follow-up-item.php; links stay on /design and no drawer opens.
$design_follow_up_base = [
  'record'          => [
    'id'        => 'FU-2031',
    'client_id' => 'CL-1003',
    'order_id'  => 'OD-10412',
    'cycle'     => 2,
    'attempt'   => 1,
    'outcome'   => '',
    'team'      => 'ops',
  ],
  'client'          => ['name' => 'Daniel Tan Jun Wei', 'sex' => 'male'],
  'client_href'     => '#design-queue-row',
  'product'         => ['name' => 'Minoxidil 5% Solution'],
  'order_href'      => '#design-queue-row',
  'source_rx'       => null,
  'team'            => ['label' => 'Operations', 'tone' => 'neutral'],
  'max_attempts'    => 3,
  'is_self'         => false,
  'is_prescription' => false,
  'is_request'      => false,
  'approval'        => [],
  'outcome'         => [],
  'handover_label'  => 'Operations note:',
  'handover_note'   => '',
  'delivered_label' => '14 Nov 2026',
  'due_age'         => '3d',
  'due_heat'        => 'critical',
  'due_age_sr'      => ' overdue',
  'whatsapp_href'   => '#design-queue-row',
  'refill_href'     => '',
  'renewal_href'    => '',
  'refill_order'    => ['id' => '', 'href' => '', 'eligible' => false, 'label' => '', 'action' => '', 'token' => ''],
  'drawer_id'       => 'design-follow-up-drawer',
];
$design_follow_up_rows = [
  // Operations contact, second attempt, overdue.
  array_replace_recursive($design_follow_up_base, ['record' => ['attempt' => 2]]),
  // Doctor refill request from a client check-in, due today, with the check-in excerpt.
  array_replace_recursive($design_follow_up_base, [
    'record'          => ['id' => 'FU-2044', 'client_id' => 'CL-2001', 'order_id' => 'OD-10398', 'team' => 'doctor'],
    'client'          => ['name' => 'Aisyah Rahman', 'sex' => 'female'],
    'product'         => ['name' => 'Finasteride 1 mg Tablets'],
    'source_rx'       => ['href' => '#design-queue-row', 'assessment_id' => 'AS-1042'],
    'team'            => ['label' => 'Doctor', 'tone' => 'neutral'],
    'is_self'         => true,
    'is_prescription' => true,
    'is_request'      => true,
    'approval'        => ['label' => 'Needs Approval', 'tone' => 'attention'],
    'handover_label'  => 'Client check-in:',
    'handover_note'   => 'Less shedding since last month. No side effects. Would like the next refill.',
    'due_age'         => 'Today',
    'due_heat'        => 'warm',
    'due_age_sr'      => '',
  ]),
  // Completed with Going Well and a refill to place.
  array_replace_recursive($design_follow_up_base, [
    'record'       => ['id' => 'FU-1987', 'outcome' => 'ok'],
    'outcome'      => ['label' => 'Going Well', 'tone' => 'positive'],
    'refill_href'  => '#design-queue-row',
    'refill_order' => ['eligible' => true, 'action' => '#design-queue-row'],
  ]),
];

?>
<section id="design-queue-row" aria-labelledby="design-queue-row-title"
  class="design-section py-10 border-t border-line scroll-mt-6 js-component-design-section">
  <?php component('components/design/section-header', [
    'id'          => 'design-queue-row',
    'title'       => 'Queue Row',
    'description' => 'Use queue rows for dashboard work queues on the tone-100 page. Each row is a white card: '
                   . 'client, the work item, then timing and actions in a fixed-width slot so rows align. Rows '
                   . 'stack below a 48rem container. Group rows with Queue Sections (heading and count) or list '
                   . 'them flat with Queue List. Shown: follow-up rows (overdue, refill request, completed).',
    'sources'     => [
      'views/components/dashboard/follow-up-row.php',
      'views/components/dashboard/queue-list.php',
      'views/components/dashboard/queue-sections.php',
      'views/components/dashboard/queue-row.php (assessments)',
    ],
  ]); ?>
  <div class="section-content grid gap-8 mt-8">
    <div class="section-demo grid gap-6 p-8 rounded-control border border-line bg-surface-muted @container
      js-component-design-demo">
      <h3 class="section-demo-title text-xl font-semibold color-strong">Follow-up</h3>
      <?php component('dashboard/queue-sections', [
        'sections' => ['Action Needed' => array_slice($design_follow_up_rows, 0, 2)],
        'noun'     => ['follow-up', 'follow-ups'],
        'list'     => [
          'empty'      => '',
          'render_row' => static function (array $item): void {
            component('dashboard/follow-up-row', ['item' => $item]);
          },
        ],
      ]); ?>
      <div class="queue-panel">
        <?php component('dashboard/queue-list', [
          'rows'       => array_slice($design_follow_up_rows, 2),
          'empty'      => '',
          'render_row' => static function (array $item): void {
            component('dashboard/follow-up-row', ['item' => $item, 'show_team' => false]);
          },
        ]); ?>
      </div>
    </div>
  </div>
</section>
