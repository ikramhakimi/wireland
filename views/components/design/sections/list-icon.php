<?php

$design_list_icon_examples = [
  [
    'title' => 'Default',
    'note'  => 'Keep it to 3 short points. Stacks centred on mobile, one row from sm.',
    'data'  => [
      'items' => [
        ['icon' => 'time-line',     'text' => 'Free delivery in 1–2 working days'],
        ['icon' => 'box-3-line',    'text' => 'Discreet, unmarked packaging'],
        ['icon' => 'whatsapp-line', 'text' => 'Follow-up on WhatsApp'],
      ],
    ],
  ],
];

?>
<section id="design-list-icon" aria-labelledby="design-list-icon-title"
  class="design-section py-10 border-t border-line scroll-mt-6 js-component-design-section">
  <?php component('components/design/section-header', [
    'id'          => 'design-list-icon',
    'title'       => 'List Icon',
    'description' => 'Use an icon list for a short row of reassurance points below a section, such as delivery, '
                   . 'privacy or follow-ups. Each point is an icon and one line of text. For label–value data, use '
                   . 'a description list.',
    'sources'     => ['views/components/list-icon.php'],
  ]); ?>
  <div class="section-content grid gap-8 mt-8">
    <?php foreach ($design_list_icon_examples as $design_example): ?>
      <div class="section-demo grid gap-6 p-8 rounded-control border border-line bg-surface js-component-design-demo">
        <h3 class="section-demo-title text-xl font-semibold color-strong">
          <?= e($design_example['title']); ?>
        </h3>
        <?php component('list-icon', $design_example['data']); ?>
        <p class="section-demo-note max-w-3xl leading-relaxed color-default"><?= e($design_example['note']); ?></p>
      </div>
    <?php endforeach; ?>
  </div>
</section>
