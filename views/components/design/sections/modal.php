<?php

$design_modal_cancel = [
  'label'   => 'Cancel',
  'element' => 'button',
  'color'   => 'default',
  'js_hook' => 'js-component-modal-close',
];

$design_modal_continue = [
  'label'   => 'Continue',
  'element' => 'button',
  'color'   => 'primary',
  'js_hook' => 'js-component-modal-close',
];

$design_modal = [
  'id'          => 'design-review-modal',
  'title'       => 'Review before continuing',
  'description' => 'Check the details before taking the next step.',
  'content'     => static function (): void {
    ?>
    <p class="modal-message text-pretty">
      Use this space for a short summary or a decision. Both actions close this demonstration; no data is submitted.
    </p>
    <?php
  },
  'actions'     => static function () use ($design_modal_cancel, $design_modal_continue): void {
    component('button', $design_modal_cancel);
    component('button', $design_modal_continue);
  },
];


$design_modal_rules = [
  'do'   => [
    'Use a modal for a short review or a decision.',
    'Write a title that names the decision.',
    'Put Cancel before the main action, and close the modal when either is chosen.',
  ],
  'dont' => [
    'Put long forms or reading content in a modal; use a page or a drawer.',
    'Open a modal on page load or over another dialog.',
  ],
];
?>
<section id="design-modal" aria-labelledby="design-modal-title"
  class="design-section py-10 border-t border-line scroll-mt-6 js-component-design-section">
  <?php component('components/design/section-header', [
    'id'          => 'design-modal',
    'title'       => 'Modal',
    'description' => 'Use a centered modal for a short review or decision. One size, with a maximum width of '
                   . '32rem. Close with the close button, Cancel, Escape, or the backdrop; focus returns to the '
                   . 'opening control. Longer content scrolls while the header and optional footer stay visible. '
                   . 'Open one dialog at a time.',
    'sources'     => ['views/components/modal.php', 'assets/js/modal.js'],
  ]); ?>
  <div class="section-content grid gap-8 mt-8">
    <div class="section-demo p-8 rounded-control border border-line bg-surface-muted js-component-design-demo">
      <button type="button" aria-haspopup="dialog" aria-controls="design-review-modal"
        class="modal-trigger button button-medium button-default js-component-modal-open">
        <span class="button-label">Open Modal</span>
      </button>
      <?php component('modal', $design_modal); ?>
    </div>
    <div class="section-demo grid gap-6 p-8 rounded-control border border-line bg-surface js-component-design-demo">
      <h3 class="section-demo-title text-xl font-semibold color-strong">Do &amp; Don&rsquo;t</h3>
      <?php component('components/design/guide-rules', $design_modal_rules); ?>
    </div>
  </div>
</section>
