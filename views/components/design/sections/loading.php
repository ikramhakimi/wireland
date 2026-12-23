<?php

$design_loading_button = [
  'label'   => 'Saving Changes',
  'element' => 'button',
  'loading' => true,
];

?>
<section id="design-loading" aria-labelledby="design-loading-title"
  class="design-section py-10 border-t border-line scroll-mt-6 js-component-design-section">
  <?php component('components/design/section-header', [
    'id'          => 'design-loading',
    'title'       => 'Loading',
    'description' => 'Show loading feedback while content or an action is in progress. Keep a visible text label, '
                   . 'and respect reduced-motion preferences.',
    'sources'     => ['views/pages/design.php'],
  ]); ?>
  <div class="section-content grid gap-8 mt-8">
    <div class="section-demo grid gap-6 p-8 rounded-control border border-line bg-surface js-component-design-demo">
      <h3 class="section-demo-title text-xl font-semibold color-strong">Spinner</h3>
      <div role="status" class="loading flex items-center gap-3">
        <?php svg('loading-spinner', 'loading-icon size-5 shrink-0 color-primary motion-safe:animate-spin'); ?>
        <p class="loading-label color-default">Loading content…</p>
      </div>
    </div>
    <div class="section-demo grid gap-6 p-8 rounded-control border border-line bg-surface js-component-design-demo">
      <h3 class="section-demo-title text-xl font-semibold color-strong">Skeleton</h3>
      <div role="status" class="loading">
        <span class="loading-label sr-only">Loading content…</span>
        <div aria-hidden="true" class="skeleton grid gap-3 max-w-sm motion-safe:animate-pulse">
          <div class="skeleton-line w-1/2 h-5 rounded-control bg-tone-300"></div>
          <div class="skeleton-line h-3 rounded-control bg-tone-200"></div>
          <div class="skeleton-line w-3/4 h-3 rounded-control bg-tone-200"></div>
          <div class="skeleton-block h-24 rounded-control bg-tone-200"></div>
        </div>
      </div>
    </div>
    <div class="section-demo grid gap-6 p-8 rounded-control border border-line bg-surface js-component-design-demo">
      <h3 class="section-demo-title text-xl font-semibold color-strong">Loading Button</h3>
      <div class="loading-example">
        <?php component('button', $design_loading_button); ?>
      </div>
    </div>
  </div>
</section>
