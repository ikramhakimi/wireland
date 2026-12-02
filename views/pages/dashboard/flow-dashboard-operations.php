<?php

require_once __DIR__ . '/../../../includes/flow-docs.php';

$page_title       = 'Operations Flow';
$page_description = 'Diagram from docs/flow-dashboard-operations.md. Select a blue step to open its screen.';
$page_current     = 'flow-dashboard-operations';
$page_full_width  = true;

$page_header = [
  'title'       => $page_title,
  'title_id'    => $page_current . '-title',
  'description' => $page_description,
];

// Diagram node id => demo screen. Nodes missing from the diagram are skipped.
$flow_links = [
  'basic'          => 'dashboard/products/',
  'rx_product'     => 'dashboard/products/',
  'order'          => 'dashboard/orders/',
  'delivered'      => 'dashboard/orders/',
  'ops'            => 'dashboard/follow-ups/',
  'doctor_fu'      => 'dashboard/follow-ups/',
  'refill_request' => 'dashboard/follow-ups/',
  'new_assessment' => 'dashboard/assessments/?view=open',
  'care_plan'      => 'dashboard/assessments/?view=reviewed',
  'renewal'        => 'account/renewal/',
];

$flow_diagrams = flow_doc_diagrams('flow-dashboard-operations.md');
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
