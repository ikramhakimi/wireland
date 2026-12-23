<?php

$design_drawer = [
  'id'          => 'design-preview-drawer',
  'title'       => 'Preview',
  'description' => 'A brief summary before opening the full record.',
  'content'     => static function (): void {
    ?>
    <section aria-labelledby="drawer-summary-title">
      <h3 id="drawer-summary-title" class="section-title text-base font-medium color-strong">Record Summary</h3>
      <p class="section-description mt-3 leading-relaxed">
        Show the information someone needs to decide their next step. Keep the full history on the details page.
      </p>
      <dl class="record-details grid gap-5 mt-6">
        <div class="record-detail">
          <dt class="record-label text-xs color-muted">Status</dt>
          <dd class="record-value mt-1 color-strong">Awaiting review</dd>
        </div>
        <div class="record-detail">
          <dt class="record-label text-xs color-muted">Next Step</dt>
          <dd class="record-value mt-1 color-strong">Review the record and schedule a follow-up.</dd>
        </div>
      </dl>
    </section>
    <?php
  },
  'actions'     => static function (): void {
    ?>
    <button type="button" class="drawer-dismiss button button-medium button-default js-component-drawer-close">
      <span class="button-label">Close Preview</span>
    </button>
    <?php
  },
];


$design_drawer_rules = [
  'do'   => [
    'Use a drawer for a preview or supporting details while the page stays in place.',
    'Keep the header and any footer actions visible while the content scrolls.',
  ],
  'dont' => [
    'Use a drawer for a decision that must block the flow; use a modal.',
    'Move the main task of a page into a drawer.',
    'Open a drawer over another dialog.',
  ],
];
?>
<section id="design-drawer" aria-labelledby="design-drawer-title"
  class="design-section py-10 border-t border-line scroll-mt-6 js-component-design-section">
  <?php component('components/design/section-header', [
    'id'          => 'design-drawer',
    'title'       => 'Drawer',
    'description' => 'Use a right-side drawer for a short preview while keeping the current page in place. The '
                   . 'header and optional footer stay visible while longer content scrolls. Close with the close '
                   . 'button, Escape, or the backdrop. Focus returns to the opening control.',
    'sources'     => ['views/components/drawer.php', 'assets/js/drawer.js'],
  ]); ?>
  <div class="section-content grid gap-8 mt-8">
    <div class="section-demo p-8 rounded-control border border-line bg-surface-muted js-component-design-demo">
      <button type="button" aria-haspopup="dialog" aria-controls="design-preview-drawer"
        class="drawer-trigger button button-medium button-default js-component-drawer-open">
        <span class="button-label">Open Preview</span>
      </button>
      <?php component('drawer', $design_drawer); ?>
    </div>
    <div class="section-demo grid gap-6 p-8 rounded-control border border-line bg-surface js-component-design-demo">
      <h3 class="section-demo-title text-xl font-semibold color-strong">Do &amp; Don&rsquo;t</h3>
      <?php component('components/design/guide-rules', $design_drawer_rules); ?>
    </div>
  </div>
</section>
