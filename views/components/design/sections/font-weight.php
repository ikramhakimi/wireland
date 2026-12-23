<section id="design-font-weight" aria-labelledby="design-font-weight-title"
  class="design-section py-10 border-t border-line scroll-mt-6 js-component-design-section">
  <?php component('components/design/section-header', [
    'id'          => 'design-font-weight',
    'title'       => 'Font Weight',
    'description' => 'Choose font weight independently of size. Use regular for reading, medium for labels and '
                   . 'headings, and heavier weights for deliberate emphasis.',
    'sources'     => ['assets/css/app.css'],
  ]); ?>
  <div class="section-content grid gap-8 mt-8">
    <div class="section-demo grid gap-6 p-8 rounded-control border border-line bg-surface js-component-design-demo">
      <header class="section-demo-header">
        <h3 class="section-demo-title text-xl font-semibold color-strong">Weight Scale</h3>
        <p class="section-demo-description max-w-3xl mt-2 leading-relaxed color-default">
          Use regular (400) for reading and input values, and medium (500) for labels, buttons, and metrics.
          Use semibold (600) for section headings or selected emphasis, and bold (700) for deliberate emphasis.
          Font weight stays independent of size and does not change automatically by viewport.
        </p>
      </header>
      <div class="weight-specimens grid gap-6
        sm:grid-cols-2
        lg:grid-cols-4">
        <div class="weight-specimen">
          <p class="weight-sample text-title-sm font-normal color-strong">Aa / Poppins</p>
          <p class="weight-label mt-2">Regular / 400</p>
          <code class="weight-code block mt-1 text-xs color-default">font-normal</code>
        </div>
        <div class="weight-specimen">
          <p class="weight-sample text-title-sm font-medium color-strong">Aa / Poppins</p>
          <p class="weight-label mt-2">Medium / 500</p>
          <code class="weight-code block mt-1 text-xs color-default">font-medium</code>
        </div>
        <div class="weight-specimen">
          <p class="weight-sample text-title-sm font-semibold color-strong">Aa / Poppins</p>
          <p class="weight-label mt-2">Semibold / 600</p>
          <code class="weight-code block mt-1 text-xs color-default">font-semibold</code>
        </div>
        <div class="weight-specimen">
          <p class="weight-sample text-title-sm font-bold color-strong">Aa / Poppins</p>
          <p class="weight-label mt-2">Bold / 700</p>
          <code class="weight-code block mt-1 text-xs color-default">font-bold</code>
        </div>
      </div>
    </div>
  </div>
</section>
