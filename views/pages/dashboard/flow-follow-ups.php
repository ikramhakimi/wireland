<?php

require_once __DIR__ . '/../../../includes/flow-docs.php';

$page_title       = 'Follow-ups Flow';
$page_description = 'Diagrams from docs/flow-follow-ups.md. Select a blue step to open its screen.';
$page_current     = 'flow-follow-ups';
$page_full_width  = true;

$page_header = [
  'title'       => $page_title,
  'title_id'    => $page_current . '-title',
  'description' => $page_description,
];

// Diagram node id => demo screen. Nodes missing from the diagram are skipped.
$flow_links = [
  'delivered'      => 'dashboard/orders/',
  'ops'            => 'dashboard/follow-ups/?team=ops',
  'chain_ended'    => 'dashboard/follow-ups/?view=completed',
  'doctor_review'  => 'dashboard/follow-ups/?team=doctor',
  'needs_approval' => 'dashboard/follow-ups/?team=doctor',
  'going_well'     => 'dashboard/follow-ups/?view=completed',
  'chain_closed'   => 'dashboard/follow-ups/?view=completed',
  'approved'       => 'dashboard/follow-ups/?view=completed',
  'refill_order'   => 'dashboard/follow-ups/?view=completed',
  'checkin'        => 'account/treatment/checkin/',
  'renewal_link'   => 'dashboard/follow-ups/?view=completed',
  'renewal'        => 'account/renewal/',
  'assessments'    => 'dashboard/assessments/?view=open',
  // Check-in routing
  'start'          => 'account/',
  'progress'       => 'account/treatment/checkin/',
  'concern'        => 'account/concern/',
  'decide'         => 'dashboard/follow-ups/?team=doctor',
  'reopen'         => 'dashboard/assessments/?view=open',
  'join'           => 'dashboard/assessments/?view=replies',
];

$flow_diagrams = flow_doc_diagrams('flow-follow-ups.md');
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
