<?php

require_once __DIR__ . '/../../../includes/flow-docs.php';

$page_title       = 'Patient Journey Flow';
$page_description = 'Diagrams from the patient journey docs. Select a blue step to open its screen.';
$page_current     = 'flow-patient-journey';
$page_full_width  = true;

$page_header = [
  'title'       => $page_title,
  'title_id'    => $page_current . '-title',
  'description' => $page_description,
];

// Each doc with its diagram node id => demo screen. Nodes missing from a diagram are skipped.
$flow_docs = [
  [
    'file'        => 'patient-journey-simple.md',
    'description' => 'Simple journey on /account, from docs/patient-journey-simple.md.',
    'links'       => [
      'purchase'         => 'account/?state=packed',
      'delivered'        => 'account/?state=upcoming',
      'follow_up_ops'    => 'account/?state=contacting',
      'follow_up_doctor' => 'account/?state=doctor',
      'refill'           => 'account/?state=done',
      'checkin'          => 'account/treatment/checkin/',
      'doctor_approval'  => 'dashboard/follow-ups/?team=doctor',
    ],
  ],
  [
    'file'        => 'patient-journey.md',
    'description' => 'Full journey on /account/full, from docs/patient-journey.md. Dotted steps are not built.',
    'links'       => [
      'new'            => 'account/full/?state=new',
      'pending'        => 'account/full/?state=pending',
      'needs_info'     => 'account/full/?state=needs_info',
      'plan_ready'     => 'account/full/?state=plan_ready',
      'ordered'        => 'account/full/?state=ordered',
      'received'       => 'account/full/?state=received',
      'on_treatment'   => 'account/full/?state=on_treatment',
      'checkin_due'    => 'account/full/?state=checkin_due',
      'checkin_review' => 'account/full/?state=checkin_review',
      'plan_updated'   => 'account/full/?state=plan_updated',
    ],
  ],
];
?>
<section class="flow-page" aria-labelledby="<?= e($page_header['title_id']); ?>">
  <?php component('dashboard/header', $page_header); ?>

  <div class="flow-list grid gap-6">
    <?php foreach ($flow_docs as $flow_doc): ?>
      <?php foreach (flow_doc_diagrams($flow_doc['file']) as $diagram): ?>
        <?php component('dashboard/flow-diagram', [
          'title'       => $diagram['title'],
          'description' => $flow_doc['description'],
          'source'      => flow_diagram_links($diagram['source'], $flow_doc['links']),
        ]); ?>
      <?php endforeach; ?>
    <?php endforeach; ?>
  </div>
</section>
