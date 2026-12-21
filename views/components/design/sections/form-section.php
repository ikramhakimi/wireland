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
  'class'        => 'ring-tone-200',
  'content_wrap' => false,
  'content'      => static function () use ($design_form_sections): void {
    ?>
    <div class="form-sections grid min-w-0 divide-y divide-tone-200">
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
<section id="design-form-section" aria-labelledby="design-form-section-title" class="section border-t border-tone-200">
  <header class="section-header">
    <h2 id="design-form-section-title" class="section-title text-title-md font-semibold color-strong">Form Section</h2>
    <p class="section-description mt-3 text-sm leading-relaxed">
      Group related fields under a heading. From <code>lg</code>, the heading and optional description take the
      first third and the fields take two thirds; below <code>lg</code> they stack. Put several sections in one
      card (<code>'content_wrap' => false</code>) inside <code>form-sections</code> with
      <code>divide-y divide-tone-200</code>. Wrap fields in a <code>form-fields</code> grid. The Address section
      shows a section without a description.
    </p>
    <p class="section-source mt-3 text-sm">
      Source: <code>views/components/forms/form-section.php</code>. Used in
      <code>views/pages/dashboard/client-register.php</code>.
    </p>
  </header>
  <div class="section-content mt-6">
    <div class="section-demo p-5 rounded-md border border-tone-200 bg-tone-100
      sm:p-10">
      <?php component('card', $design_form_card); ?>
    </div>
  </div>
</section>
