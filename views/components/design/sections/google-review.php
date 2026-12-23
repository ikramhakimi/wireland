<section id="design-google-review" aria-labelledby="design-google-review-title"
  class="design-section py-10 border-t border-line scroll-mt-6 js-component-design-section">
  <?php component('components/design/section-header', [
    'id'          => 'design-google-review',
    'title'       => 'Google Review',
    'description' => 'Social-proof summary of Google Reviews. Mockup with placeholder data; layouts under '
                   . 'exploration.',
    'sources'     => ['views/components/google-review.php'],
  ]); ?>
  <div class="section-content grid gap-8 mt-8">
    <?php foreach (['stacked' => 'Stacked', 'inline' => 'Inline', 'badge' => 'Badge', 'seal' => 'Seal'] as $design_variant => $design_title): ?>
      <div class="section-demo grid gap-6 p-8 rounded-control border border-line bg-surface js-component-design-demo">
        <h3 class="section-demo-title text-xl font-semibold color-strong">
          <?= e($design_title); ?>
        </h3>
        <?php component('google-review', ['variant' => $design_variant]); ?>
      </div>
    <?php endforeach; ?>
  </div>
</section>
