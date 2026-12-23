<?php

$page_title       = 'UI Design Guideline';
$page_description = 'Shared visual foundations and components for the website and dashboards.';
$page_current     = 'design';

// Section order and files come from the registry; each section lives in views/components/design/sections/.
$design_sections = require __DIR__ . '/../../includes/design-sections.php';

?>
<div class="design-page font-sans color-default">
  <div class="design-container">
    <header class="design-header max-w-3xl pt-5 pb-10">
      <p class="design-eyebrow text-sm font-medium color-muted">Wireland</p>
      <h1 class="design-title mt-1 text-title-lg font-semibold text-pretty color-strong">Design Reference</h1>
      <p class="design-description mt-3 leading-relaxed text-pretty">
        Tokens, components and usage rules for the website and the Client, Doctor and Admin dashboards.
        Each section shows the supported sizes, variants and states, with the source file to reuse.
      </p>
    </header>

    <?php foreach ($design_sections as $design_group): ?>
      <?php foreach ($design_group as $design_section): ?>
        <?php if ($design_section['file'] !== null): ?>
          <?php component('components/design/sections/' . $design_section['file']); ?>
        <?php endif; ?>
      <?php endforeach; ?>
    <?php endforeach; ?>
  </div>
</div>
