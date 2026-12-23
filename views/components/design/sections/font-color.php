<section id="design-font-color" aria-labelledby="design-font-color-title"
  class="design-section py-10 border-t border-line scroll-mt-6 js-component-design-section">
  <?php component('components/design/section-header', [
    'id'          => 'design-font-color',
    'title'       => 'Font Color',
    'description' => 'Choose text colors by role and surface. Keep headings, body text, and supporting details '
                   . 'distinct, and pair status colors with clear messages.',
    'sources'     => ['assets/css/foundations.css'],
  ]); ?>
  <div class="section-content grid gap-8 mt-8">
    <div class="section-demo grid gap-6 p-8 rounded-control border border-line bg-surface js-component-design-demo">
      <h3 class="section-demo-title text-xl font-semibold color-strong">Light Surface</h3>
      <div class="section-demo-body">
        <p class="color-sample font-medium color-strong">Heading, name, price, navigation</p>
        <code class="color-code block mt-1 text-xs color-muted">color-strong / tone-900</code>
        <p class="color-sample mt-4 color-default">Body text and primary descriptions</p>
        <code class="color-code block mt-1 text-xs color-muted">color-default / tone-700</code>
        <p class="color-sample mt-4 color-muted">Metadata, helper text, and disclaimers</p>
        <code class="color-code block mt-1 text-xs color-muted">color-muted / tone-500</code>
      </div>
    </div>
    <div class="section-demo grid gap-6 p-8 rounded-control border border-line bg-surface js-component-design-demo">
      <h3 class="section-demo-title text-xl font-semibold color-strong">Dark Surface</h3>
      <div class="color-surface p-6 rounded-surface bg-surface-inverse">
        <p class="color-sample font-medium color-invert-strong">Heading and primary emphasis</p>
        <code class="color-code block mt-1 text-xs color-invert-muted">color-invert-strong / white</code>
        <p class="color-sample mt-4 color-invert-default">Questions, answers, and body text</p>
        <code class="color-code block mt-1 text-xs color-invert-muted">color-invert-default / tone-300</code>
        <p class="color-sample mt-4 color-invert-muted">Speaker labels and supporting notes</p>
        <code class="color-code block mt-1 text-xs color-invert-muted">color-invert-muted / tone-400</code>
      </div>
    </div>
    <div class="section-demo grid gap-6 p-8 rounded-control border border-line bg-surface js-component-design-demo">
      <h3 class="section-demo-title text-xl font-semibold color-strong">Accent Colors</h3>
      <div class="section-demo-body">
        <p class="color-sample color-primary">Text links and primary emphasis</p>
        <code class="color-code block mt-1 text-xs color-muted">color-primary / blue-700</code>

        <p class="color-sample mt-4 color-positive">Your changes have been saved.</p>
        <code class="color-code block mt-1 text-xs color-muted">color-positive / emerald-700</code>
        <p class="color-sample mt-4 color-warning">Your session will expire in 5 minutes.</p>
        <code class="color-code block mt-1 text-xs color-muted">color-warning / amber-700</code>
        <p class="color-sample mt-4 color-negative">Enter a valid email address.</p>
        <code class="color-code block mt-1 text-xs color-muted">color-negative / red-700</code>
      </div>
    </div>
  </div>
</section>
