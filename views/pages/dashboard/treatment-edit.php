<?php

$page_current = 'treatments';
$page_panel   = false;
$treatments   = require __DIR__ . '/../../../includes/dashboard-treatments-data.php';
$treatment_id = is_string($_GET['id'] ?? null) ? $_GET['id'] : '';
$is_new       = $treatment_id === '';
$treatment    = null;
foreach ($treatments as $item) {
  if ($item['id'] === $treatment_id) {
    $treatment = $item;
    break;
  }
}
$treatment_found  = $is_new || $treatment !== null;
$is_published     = ($treatment['status'] ?? 'draft') === 'published';
$page_title       = $is_new ? 'Create Treatment' : 'Edit Treatment';
$page_description = 'Manage this treatment page and how it appears in search results. '
  . ($is_published ? 'This treatment is live on the website.' : 'Drafts stay hidden until you publish.');
if (!$treatment_found) {
  http_response_code(404);
}

$doctors         = require __DIR__ . '/../../../includes/doctors-data.php';
$treatment_page  = $treatment['page'] ?? [];
$lines           = static fn (array $items): string => implode("\n", $items);
$meta_title_max  = 60;
$meta_desc_max   = 160;
$type_options    = array_map(
  static fn (string $type): array => ['value' => $type, 'label' => $type],
  ['Medication', 'In-clinic procedure', 'Surgical procedure'],
);
$related_options = array_values(array_filter(
  $treatments,
  static fn (array $item): bool => $item['id'] !== $treatment_id,
));

// Toolbar breadcrumbs: back to Treatments, then this treatment's ID (or the create title). The page renders
// its own h1; in create mode the breadcrumb already names the page, so the h1 is screen-reader only.
$page_app_title   = false;
$page_breadcrumbs = [
  ['label' => 'Treatments', 'href' => asset_url('dashboard/treatments/')],
  ['label' => $is_new ? $page_title : ($treatment['id'] ?? 'Not Found')],
];

// Field helpers. Each field is [component, config]; repeaters submit page[section][list][index][key].
$text_field = static fn (string $id, string $name, string $label, string $value, array $extra = []): array => [
  'forms/field',
  array_merge(['id' => 'treatment-' . $id, 'name' => $name, 'label' => $label, 'value' => $value], $extra),
];
$page_field = static fn (string $id, string $name, string $label, string $value, array $extra = []): array
  => $text_field($id, 'page' . $name, $label, $value, $extra);
$intro_field = static fn (string $id, string $section): array => $page_field(
  $id . '-body',
  '[' . $section . '][body]',
  'Introduction',
  $treatment_page[$section]['body'] ?? '',
  ['type' => 'textarea', 'rows' => 2],
);
$list_field = static fn (string $id, string $name, string $label, array $items): array => $page_field(
  $id,
  $name,
  $label,
  $lines($items),
  ['type' => 'textarea', 'rows' => 3, 'numbered_list' => true, 'helper' => 'One point per line.'],
);
$text_pair = [
  ['key' => 'title', 'label' => 'Title'],
  ['key' => 'text', 'label' => 'Description', 'type' => 'textarea', 'rows' => 2, 'wide' => true],
];

// A form section renders its fields in order; $content replaces the field list for custom markup.
$section = static fn (string $id, string $title, array $fields, string $description = ''): array => [
  'id'          => 'treatment-section-' . $id,
  'title'       => $title,
  'description' => $description,
  'content'     => static function () use ($fields): void {
    ?>
    <div class="form-fields grid min-w-0 gap-5">
      <?php foreach ($fields as $field): ?>
        <?php if (is_callable($field)): ?>
          <?php $field(); ?>
        <?php else: ?>
          <?php component($field[0], $field[1]); ?>
        <?php endif; ?>
      <?php endforeach; ?>
    </div>
    <?php
  },
];
$editor_card = static fn (string $title, string $description, array $sections): array => [
  'title'        => $title,
  'description'  => $description,
  'class'        => 'ring-tone-200',
  'size'         => 'medium',
  'content_wrap' => false,
  'content'      => static function () use ($sections): void {
    ?>
    <div class="form-sections grid min-w-0 divide-y divide-tone-200">
      <?php foreach ($sections as $form_section): ?>
        <?php component('forms/form-section', $form_section); ?>
      <?php endforeach; ?>
    </div>
    <?php
  },
];

// Details
$basics_section = $section('basics', 'Basic Information', [
  $text_field('name', 'name', 'Treatment Name', $treatment['name'] ?? '', [
    'required'    => true,
    'placeholder' => 'PRP Hair Treatment',
  ]),
  $text_field('slug', 'slug', 'URL Slug', $treatment['slug'] ?? '', [
    'required'    => true,
    'placeholder' => 'prp-hair-treatment',
    'helper'      => 'Use lowercase letters, numbers and hyphens.',
  ]),
  $text_field('type', 'type', 'Type', $treatment['type'] ?? 'In-clinic procedure', [
    'type'    => 'select',
    'options' => $type_options,
  ]),
  $text_field('summary', 'summary', 'Summary', $treatment['summary'] ?? '', [
    'type'        => 'textarea',
    'rows'        => 2,
    'placeholder' => 'Your own platelets to support hair growth.',
    'helper'      => 'Shown on treatment cards.',
  ]),
], 'The name and summary also fill the page title, subtitle and search result when those are empty.');

$photo_section = $section('photo', 'Treatment Photo', [
  $text_field('image', 'treatment_image', 'Photo', $treatment['image'] ?? '', [
    'type'     => 'image',
    'accept'   => 'image/jpeg,image/png,image/webp',
    'max_size' => 1048576,
  ]),
  $text_field('image-alt', 'image_alt', 'Photo Description', $treatment['image_alt'] ?? '', [
    'placeholder' => 'Describe what the photo shows',
    'helper'      => 'Read aloud by screen readers. Required when a photo is added.',
  ]),
], '1 image · JPEG, PNG or WebP · 1 MB.');

$related_section = $section('related', 'Other Treatments', [
  static function () use ($related_options, $treatment_page): void {
    $related_ids = $treatment_page['related'] ?? [];
    ?>
    <fieldset class="treatment-choices field min-w-0">
      <legend class="field-label sr-only">Other Treatments</legend>
      <div class="treatment-options grid gap-1 md:grid-cols-2">
        <?php foreach ($related_options as $option): ?>
          <?php component('forms/choice', [
            'id'      => 'treatment-related-' . strtolower($option['id']),
            'name'    => 'page[related][]',
            'value'   => $option['id'],
            'label'   => $option['name'] . ($option['status'] === 'draft' ? ' (Draft)' : ''),
            'checked' => in_array($option['id'], $related_ids, true),
          ]); ?>
        <?php endforeach; ?>
      </div>
    </fieldset>
    <?php
  },
], 'Shown at the end of the page.');

$seo_section = $section('seo', 'Search Appearance', [
  $text_field('meta-title', 'meta_title', 'Meta Title', $treatment['meta_title'] ?? '', [
    'maxlength'   => $meta_title_max,
    'placeholder' => 'Uses the treatment name',
    'helper'      => 'Up to ' . $meta_title_max . ' characters.',
  ]),
  $text_field('meta-description', 'meta_description', 'Meta Description', $treatment['meta_description'] ?? '', [
    'type'        => 'textarea',
    'rows'        => 3,
    'maxlength'   => $meta_desc_max,
    'placeholder' => 'Uses the summary',
    'helper'      => 'Up to ' . $meta_desc_max . ' characters.',
  ]),
], 'Leave empty to use the treatment name and summary.');

// Page content
$intro_section = $section('intro', 'Page Intro', [
  $page_field('intro-topic', '[intro][topic]', 'Topic', $treatment_page['intro']['topic'] ?? '', [
    'placeholder' => 'Hair Transplant',
    'helper'      => 'Short label above the page title.',
  ]),
  $page_field('intro-title', '[intro][title]', 'Page Title', $treatment_page['intro']['title'] ?? '', [
    'placeholder' => 'Uses the treatment name',
  ]),
  $page_field('intro-subtitle', '[intro][subtitle]', 'Subtitle', $treatment_page['intro']['subtitle'] ?? '', [
    'type'        => 'textarea',
    'rows'        => 2,
    'placeholder' => 'Uses the summary',
  ]),
], 'Top of the treatment page.');

$suitability_section = $section('suitability', 'Suitability', [
  $intro_field('suitability', 'suitability'),
  $list_field('suitability-suits', '[suitability][suits]', 'Recommended For',
    $treatment_page['suitability']['suits'] ?? []),
  $list_field('suitability-other', '[suitability][other]', 'Requires Assessment',
    $treatment_page['suitability']['other'] ?? []),
], 'Who the treatment suits, and who needs a doctor’s review first.');

$benefits_section = $section('benefits', 'Benefits', [
  $intro_field('benefits', 'benefits'),
  ['forms/repeater', [
    'id'         => 'treatment-benefits',
    'name'       => 'page[benefits][items]',
    'legend'     => 'Benefits',
    'item_label' => 'Benefit',
    'fields'     => $text_pair,
    'items'      => $treatment_page['benefits']['items'] ?? [],
  ]],
], 'Shown when at least one benefit is added.');

$steps_section = $section('steps', 'How It Works', [
  ['forms/repeater', [
    'id'         => 'treatment-steps',
    'name'       => 'page[steps][items]',
    'legend'     => 'Steps',
    'item_label' => 'Step',
    'fields'     => $text_pair,
    'items'      => $treatment_page['steps']['items'] ?? [],
  ]],
], 'List the steps in the order clients go through them.');

$timeline_section = $section('timeline', 'Recovery & Progress', [
  ['forms/repeater', [
    'id'         => 'treatment-timeline',
    'name'       => 'page[timeline][items]',
    'legend'     => 'Stages',
    'item_label' => 'Stage',
    'fields'     => [
      ['key' => 'meta', 'label' => 'Timeframe', 'placeholder' => 'Days 1–7'],
      ['key' => 'title', 'label' => 'Title'],
      ['key' => 'text', 'label' => 'Description', 'type' => 'textarea', 'rows' => 2, 'wide' => true],
    ],
    'items'      => $treatment_page['timeline']['items'] ?? [],
  ]],
], 'What clients can expect at each stage after treatment.');

$risks_section = $section('risks', 'Possible Side Effects', [
  $intro_field('risks', 'risks'),
  $list_field('risks-common', '[risks][common]', 'Common', $treatment_page['risks']['common'] ?? []),
  $list_field('risks-rare', '[risks][rare]', 'Less Common', $treatment_page['risks']['rare'] ?? []),
], 'Shown when at least one side effect is listed.');

// Pricing & doctors
$pricing_section = $section('pricing', 'Pricing', [
  $page_field('summary-price', '[summary][price]', 'Starting Price', $treatment_page['summary']['price'] ?? '', [
    'placeholder' => 'Uses the first price tier',
    'helper'      => 'Shown beside the page content, e.g. From RM 9,000.',
  ]),
  $intro_field('pricing', 'pricing'),
  ['forms/repeater', [
    'id'         => 'treatment-tiers',
    'name'       => 'page[pricing][tiers]',
    'legend'     => 'Price Tiers',
    'item_label' => 'Tier',
    'fields'     => [
      ['key' => 'label', 'label' => 'Option', 'placeholder' => 'Up to 1,500 grafts'],
      ['key' => 'price', 'label' => 'Price', 'placeholder' => 'RM 9,000'],
    ],
    'items'      => $treatment_page['pricing']['tiers'] ?? [],
  ]],
  ['forms/repeater', [
    'id'         => 'treatment-included',
    'name'       => 'page[pricing][included]',
    'legend'     => 'What’s Included',
    'item_label' => 'Item',
    'fields'     => $text_pair,
    'items'      => $treatment_page['pricing']['included'] ?? [],
  ]],
  $page_field('pricing-note', '[pricing][note]', 'Note', $treatment_page['pricing']['note'] ?? '', [
    'type' => 'textarea',
    'rows' => 2,
  ]),
], 'List the cheapest tier first.');

$facts_section = $section('facts', 'Key Facts', [
  ['forms/repeater', [
    'id'         => 'treatment-facts',
    'name'       => 'page[summary][facts]',
    'legend'     => 'Key Facts',
    'item_label' => 'Fact',
    'fields'     => [
      ['key' => 'label', 'label' => 'Label', 'placeholder' => 'Procedure'],
      ['key' => 'value', 'label' => 'Value', 'placeholder' => '6–8 hours'],
    ],
    'items'      => $treatment_page['summary']['facts'] ?? [],
  ]],
  $page_field('summary-note', '[summary][note]', 'Note', $treatment_page['summary']['note'] ?? '', [
    'type'   => 'textarea',
    'rows'   => 2,
    'helper' => 'Shown below the actions.',
  ]),
], 'Shown beside the page content, with the starting price.');

$doctors_section = $section('doctors', 'Doctors', [
  $intro_field('doctors', 'doctors'),
  static function () use ($doctors, $treatment_page): void {
    $doctor_ids = $treatment_page['doctors']['ids'] ?? [];
    ?>
    <fieldset aria-describedby="treatment-doctors-help" class="treatment-choices field min-w-0">
      <legend class="field-label mb-2">Doctors on This Page</legend>
      <div class="treatment-options grid gap-3">
        <?php foreach ($doctors as $doctor_key => $doctor): ?>
          <?php component('forms/choice', [
            'id'      => 'treatment-doctor-' . $doctor_key,
            'name'    => 'page[doctors][ids][]',
            'value'   => $doctor_key,
            'label'   => $doctor['name'] . ' · ' . $doctor['role']
              . (($doctor['status'] ?? 'published') === 'draft' ? ' (Draft)' : ''),
            'checked' => in_array($doctor_key, $doctor_ids, true),
          ]); ?>
        <?php endforeach; ?>
      </div>
      <p id="treatment-doctors-help" class="field-help">
        Draft doctors are hidden from the website. Profiles are edited in Staff.
      </p>
    </fieldset>
    <?php
  },
], 'Doctors who provide this treatment.');

// Results & FAQs
$results_section = $section('results', 'Results', [
  $page_field('results-title', '[results][title]', 'Section Title', $treatment_page['results']['title'] ?? ''),
  $page_field('results-subtitle', '[results][subtitle]', 'Subtitle', $treatment_page['results']['subtitle'] ?? '', [
    'type' => 'textarea',
    'rows' => 2,
  ]),
  ['forms/repeater', [
    'id'         => 'treatment-cases',
    'name'       => 'page[results][cases]',
    'legend'     => 'Cases',
    'helper'     => 'Photos: JPEG, PNG or WebP · 1 MB each.',
    'item_label' => 'Case',
    'fields'     => [
      ['key' => 'title', 'label' => 'Area Treated', 'placeholder' => 'Frontal Hairline', 'wide' => true],
      ['key' => 'treatment', 'label' => 'Treatment', 'placeholder' => 'Around 2,500 grafts'],
      ['key' => 'timeframe', 'label' => 'Timeframe', 'placeholder' => '12 months'],
      ['key' => 'before', 'label' => 'Before Photo', 'type' => 'image', 'max_size' => 1048576, 'wide' => true],
      ['key' => 'after', 'label' => 'After Photo', 'type' => 'image', 'max_size' => 1048576, 'wide' => true],
    ],
    'items'      => $treatment_page['results']['cases'] ?? [],
  ]],
], 'Before and after cases, shown after the page content.');

$faqs_section = $section('faqs', 'FAQs', [
  ['forms/repeater', [
    'id'         => 'treatment-faqs',
    'name'       => 'page[faqs][items]',
    'legend'     => 'Questions',
    'item_label' => 'FAQ',
    'fields'     => [
      ['key' => 'question', 'label' => 'Question', 'wide' => true],
      ['key' => 'answer', 'label' => 'Answer', 'type' => 'textarea', 'rows' => 3, 'wide' => true],
    ],
    'items'      => $treatment_page['faqs']['items'] ?? [],
  ]],
], 'Questions clients often ask before booking.');

$editor_cards = [
  $editor_card('Details', '', [$basics_section, $photo_section, $related_section, $seo_section]),
  $editor_card('Page Content', 'Empty sections are hidden on the website.', [
    $intro_section,
    $suitability_section,
    $benefits_section,
    $steps_section,
    $timeline_section,
    $risks_section,
  ]),
  $editor_card('Pricing & Doctors', '', [$pricing_section, $facts_section, $doctors_section]),
  $editor_card('Results & FAQs', '', [$results_section, $faqs_section]),
];

// Status is set by the submit button: the primary action publishes, the secondary keeps or returns to draft.
$primary_action = [
  'label'   => $is_published ? 'Save Changes' : 'Publish',
  'element' => 'button',
  'type'    => 'submit',
  'name'    => 'status',
  'value'   => 'published',
  'color'   => 'primary',
];
$draft_action   = [
  'label'   => $is_published ? 'Unpublish' : 'Save Draft',
  'element' => 'button',
  'type'    => 'submit',
  'name'    => 'status',
  'value'   => 'draft',
  'color'   => 'default',
];
$cancel_action  = [
  'label' => 'Cancel',
  'href'  => asset_url('dashboard/treatments/'),
  'color' => 'default',
];

?>
<section class="min-w-0" aria-labelledby="treatment-title">
  <h1 id="treatment-title" class="treatment-title text-lg font-semibold color-strong wrap-anywhere<?= $is_new ? ' sr-only' : ''; ?>">
    <?= e($treatment_found ? $page_title : 'Treatment Not Found'); ?>
  </h1>
  <?php if (!$treatment_found): ?>
    <p class="treatment-missing mt-1 color-muted">Return to Treatments and select another treatment.</p>
  <?php endif; ?>
  <?php if ($treatment_found): ?>
    <form method="dialog" data-treatment-id="<?= e($treatment_id); ?>"
      class="treatment-editor grid min-w-0 gap-4<?= $is_new ? '' : ' mt-5'; ?>">
      <?php foreach ($editor_cards as $editor_card_config): ?>
        <?php component('card', $editor_card_config); ?>
      <?php endforeach; ?>
      <footer class="treatment-actions flex flex-wrap items-center gap-3 py-4">
        <?php component('button', $primary_action); ?>
        <?php component('button', $draft_action); ?>
        <?php component('button', $cancel_action); ?>
      </footer>
    </form>
  <?php endif; ?>
</section>
