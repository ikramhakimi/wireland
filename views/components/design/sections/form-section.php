<?php

$design_form_sections = [
  [
    'id'          => 'design-form-section-contact',
    'title'       => 'Contact',
    'description' => 'How the clinic reaches the client.',
    'fields'      => [
      ['id' => 'design-form-section-email', 'label' => 'Email Address', 'type' => 'email'],
      ['id' => 'design-form-section-phone', 'label' => 'Phone Number', 'placeholder' => '+60 12 345 6789'],
    ],
  ],
  [
    'id'          => 'design-form-section-address',
    'title'       => 'Address',
    'description' => '',
    'fields'      => [
      ['id' => 'design-form-section-street', 'label' => 'Street Address', 'wide' => true],
      ['id' => 'design-form-section-city', 'label' => 'City'],
      ['id' => 'design-form-section-postcode', 'label' => 'Postcode'],
    ],
  ],
];
$design_form_card = [
  'class'        => 'ring-line',
  'content_wrap' => false,
  'content'      => static function () use ($design_form_sections): void {
    ?>
    <div class="form-sections grid min-w-0 divide-y divide-line">
      <?php foreach ($design_form_sections as $section): ?>
        <?php component('forms/form-section', [
          'id'          => $section['id'],
          'title'       => $section['title'],
          'description' => $section['description'],
          'content'     => static function () use ($section): void {
            ?>
            <div class="form-fields grid min-w-0 gap-5 sm:grid-cols-2">
              <?php foreach ($section['fields'] as $field): ?>
                <div class="form-field min-w-0<?= !empty($field['wide']) ? ' sm:col-span-2' : ''; ?>">
                  <?php component('forms/field', $field); ?>
                </div>
              <?php endforeach; ?>
            </div>
            <?php
          },
        ]); ?>
      <?php endforeach; ?>
    </div>
    <?php
  },
];

?>
<section id="design-form-section" aria-labelledby="design-form-section-title"
  class="design-section py-10 border-t border-line scroll-mt-6 js-component-design-section">
  <?php component('components/design/section-header', [
    'id'          => 'design-form-section',
    'title'       => 'Form Section',
    'description' => 'Group related fields under a heading. From `lg`, the heading and optional description take '
                   . 'the first third and the fields take two thirds; below `lg` they stack. Put several sections '
                   . "in one card (`'content_wrap' => false`) inside `form-sections` with `divide-y divide-line`, "
                   . 'and wrap fields in a `form-fields` grid. Used in '
                   . '`views/pages/dashboard/client-register.php`.',
    'sources'     => ['views/components/forms/form-section.php'],
  ]); ?>
  <div class="section-content grid gap-8 mt-8">
    <div class="section-demo p-8 rounded-control border border-line bg-surface-muted js-component-design-demo">
      <?php component('card', $design_form_card); ?>
    </div>
  </div>
</section>
