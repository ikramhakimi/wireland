<section id="design-font-family" aria-labelledby="design-font-family-title"
  class="design-section py-10 border-t border-line scroll-mt-6 js-component-design-section">
  <?php component('components/design/section-header', [
    'id'          => 'design-font-family',
    'title'       => 'Font Family',
    'description' => 'Use Poppins as the shared font family across the website and dashboards. Apply font-sans to '
                   . 'keep text consistent.',
    'sources'     => ['assets/css/app.css'],
  ]); ?>
  <div class="section-content grid gap-8 mt-8">
    <div class="section-demo grid gap-6 p-8 rounded-control border border-line bg-surface js-component-design-demo">
      <h3 class="section-demo-title text-xl font-semibold color-strong">Poppins</h3>
      <div class="font-specimen">
        <p class="font-sample font-sans">ABCDEFGHIJKLMNOPQRSTUVWXYZ</p>
        <p class="font-sample font-sans">abcdefghijklmnopqrstuvwxyz</p>
        <p class="font-sample font-sans">0123456789</p>
        <code class="font-code block mt-4 text-xs color-muted">font-sans / Poppins</code>
      </div>
    </div>
  </div>
</section>
