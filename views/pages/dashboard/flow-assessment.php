<?php

require_once __DIR__ . '/../../../includes/flow-docs.php';

$page_title       = 'Assessment Flow';
$page_description = 'Diagrams from docs/flow-assessment.md. Select a blue step to open its screen.';
$page_current     = 'flow-assessment';
$page_full_width  = true;

$page_header = [
  'title'       => $page_title,
  'title_id'    => $page_current . '-title',
  'description' => $page_description,
];

// Diagram node id => demo screen. Nodes missing from a diagram are skipped.
$flow_links = [
  'submit'        => 'account/renewal/',
  'quiz'          => 'assessment-quiz/',
  'new'           => 'dashboard/assessments/?view=open',
  'reopened'      => 'dashboard/assessments/?view=open',
  'awaiting_open' => 'dashboard/assessments/?view=open',
  'in_review'     => 'dashboard/assessments/?view=review',
  'awaiting'      => 'dashboard/assessments/?view=waiting',
  'consult'       => 'dashboard/assessments/?view=consults',
  'reviewed'      => 'dashboard/assessments/?view=reviewed',
  'reviewed_done' => 'dashboard/assessments/?view=reviewed',
  'not_suitable'  => 'dashboard/assessments/?view=reviewed',
  'rx'            => 'account/prescriptions/',
  'order'         => 'dashboard/orders/',
  'follow_ups'    => 'dashboard/follow-ups/',
  'checkin'       => 'account/checkin/',
];

$flow_diagrams = flow_doc_diagrams('flow-assessment.md');
?>
<section class="flow-page" aria-labelledby="<?= e($page_header['title_id']); ?>">
  <?php component('dashboard/header', $page_header); ?>

  <div class="flow-list grid gap-6">
    <?php foreach ($flow_diagrams as $diagram): ?>
      <?php component('dashboard/flow-diagram', [
        'title'  => $diagram['title'],
        'source' => flow_diagram_links($diagram['source'], $flow_links),
      ]); ?>
    <?php endforeach; ?>
  </div>
</section>
