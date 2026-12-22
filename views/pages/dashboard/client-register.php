<?php

/**
 * Page: Dashboard client registration
 * Purpose: Create a client record from the dashboard.
 * Structure: Title, error alert after a failed submit, one card with divided sections: Client
 *            (name, date of birth, sex), Contact (email, phone), Address (street, city, district,
 *            postcode, state; district optional), submit and cancel actions.
 * Data: includes/dashboard-client-registration-state.php (values, errors, token). On success the state
 *       redirects to Clients, which shows "Client registered."
 */
$page_title       = 'Register Client';
$page_heading_id  = 'register-client-title';
$page_description = 'Register a client from the dashboard.';
$page_current     = 'clients';
$page_panel       = false;
$registration     = require __DIR__ . '/../../../includes/dashboard-client-registration-state.php';
$malaysia_states  = require __DIR__ . '/../../../includes/malaysia-states.php';
$clients_url      = asset_url('dashboard/clients/');
// Toolbar breadcrumbs name the page; the page keeps a screen-reader h1 for its section label.
$page_app_title   = false;
$page_breadcrumbs = [
  ['label' => 'Clients', 'href' => $clients_url],
  ['label' => $page_title],
];

// No Register Client action on its own page. The finder searches every type (layout default).
$page_topbar = [
  'actions' => [],
];

$client_fields = [
  ['name' => 'name', 'label' => 'Full Name', 'autocomplete' => 'name', 'maxlength' => 150],
  [
    'name'         => 'date_of_birth',
    'label'        => 'Date of Birth',
    'autocomplete' => 'bday',
    'maxlength'    => 10,
    'placeholder'  => 'DD/MM/YYYY',
  ],
];
$contact_fields = [
  ['name' => 'email', 'label' => 'Email Address', 'type' => 'email', 'autocomplete' => 'email', 'maxlength' => 254],
  [
    'name'         => 'phone',
    'label'        => 'Phone Number',
    'autocomplete' => 'tel',
    'maxlength'    => 30,
    'placeholder'  => '+60 12 345 6789',
  ],
];
$address_fields = [
  [
    'name'         => 'street',
    'label'        => 'Street Address',
    'autocomplete' => 'street-address',
    'maxlength'    => 200,
    'wide'         => true,
  ],
  ['name' => 'city', 'label' => 'City', 'autocomplete' => 'address-level2', 'maxlength' => 100],
  ['name' => 'district', 'label' => 'District', 'maxlength' => 100, 'required' => false],
  ['name' => 'postcode', 'label' => 'Postcode', 'autocomplete' => 'postal-code', 'maxlength' => 5],
  [
    'name'    => 'state',
    'label'   => 'State',
    'type'    => 'select',
    'options' => array_merge(
      [['value' => '', 'label' => 'Select a state']],
      array_map(
        static fn (string $value, string $label): array => ['value' => $value, 'label' => $label],
        array_keys($malaysia_states),
        $malaysia_states,
      ),
    ),
  ],
];
$sex_options = [
  ['value' => 'male',   'label' => 'Male'],
  ['value' => 'female', 'label' => 'Female'],
];

// Fields with the submitted value and its error; required unless the field sets 'required' => false.
// 'wide' fields span both columns of a two-column grid.
$render_fields = static function (array $fields) use ($registration): void {
  foreach ($fields as $field) {
    ?>
    <div class="client-field min-w-0<?= !empty($field['wide']) ? ' sm:col-span-2' : ''; ?>">
      <?php component('forms/field', array_merge($field, [
        'id'       => 'client-' . $field['name'],
        'value'    => $registration['values'][$field['name']],
        'error'    => $registration['errors'][$field['name']] ?? '',
        'required' => $field['required'] ?? true,
      ])); ?>
    </div>
    <?php
  }
};

$client_section = [
  'id'          => 'client-section-client',
  'title'       => 'Client',
  'description' => 'Identity details for the client record.',
  'content'     => static function () use ($client_fields, $sex_options, $registration, $render_fields): void {
    $sex_error = $registration['errors']['sex'] ?? '';
    ?>
    <div class="form-fields grid min-w-0 gap-5 sm:grid-cols-2">
      <?php $render_fields($client_fields); ?>
      <fieldset class="client-sex field min-w-0 sm:col-span-2"
        <?php if ($sex_error !== ''): ?>aria-describedby="client-sex-error"<?php endif; ?>>
        <legend class="field-label mb-2">Sex <span class="field-required">Required</span></legend>
        <div class="client-sex-options flex flex-wrap gap-x-5 gap-y-3">
          <?php foreach ($sex_options as $option): ?>
            <?php component('forms/choice', [
              'id'       => 'client-sex-' . $option['value'],
              'name'     => 'sex',
              'type'     => 'radio',
              'value'    => $option['value'],
              'label'    => $option['label'],
              'checked'  => $registration['values']['sex'] === $option['value'],
              'required' => true,
            ]); ?>
          <?php endforeach; ?>
        </div>
        <?php if ($sex_error !== ''): ?>
          <p id="client-sex-error" class="field-help field-error"><?= e($sex_error); ?></p>
        <?php endif; ?>
      </fieldset>
    </div>
    <?php
  },
];
$contact_section = [
  'id'          => 'client-section-contact',
  'title'       => 'Contact',
  'description' => 'How the clinic reaches the client.',
  'content'     => static function () use ($contact_fields, $render_fields): void {
    ?>
    <div class="form-fields grid min-w-0 gap-5 sm:grid-cols-2">
      <?php $render_fields($contact_fields); ?>
    </div>
    <?php
  },
];
$address_section = [
  'id'          => 'client-section-address',
  'title'       => 'Address',
  'description' => 'Where orders are delivered. District is optional.',
  'content'     => static function () use ($address_fields, $render_fields): void {
    ?>
    <div class="form-fields grid min-w-0 gap-5 sm:grid-cols-2">
      <?php $render_fields($address_fields); ?>
    </div>
    <?php
  },
];
$form_sections = [$client_section, $contact_section, $address_section];
$registration_card = [
  'class'        => 'ring-tone-200',
  'content_wrap' => false,
  'content'      => static function () use ($form_sections): void {
    ?>
    <div class="form-sections grid min-w-0 divide-y divide-tone-200">
      <?php foreach ($form_sections as $form_section): ?>
        <?php component('forms/form-section', $form_section); ?>
      <?php endforeach; ?>
    </div>
    <?php
  },
];
$error_alert = [
  'title' => $registration['errors']['form'] ?? 'Client was not registered. Fix the highlighted fields and try again.',
  'tone'  => 'negative',
  'role'  => 'alert',
];
$submit_button = [
  'label'   => 'Register Client',
  'element' => 'button',
  'type'    => 'submit',
  'color'   => 'primary',
];
$cancel_button = [
  'label' => 'Cancel',
  'href'  => $clients_url,
  'color' => 'default',
];

?>
<section class="min-w-0" aria-labelledby="register-client-title">
  <h1 id="register-client-title" class="register-client-title sr-only"><?= e($page_title); ?></h1>
  <form action="<?= e(asset_url('dashboard/client-register/')); ?>" method="post"
    class="client-registration grid min-w-0 gap-4">
    <input type="hidden" name="token" value="<?= e($registration['token']); ?>">
    <?php if ($registration['errors'] !== []): ?>
      <?php component('alert', $error_alert); ?>
    <?php endif; ?>
    <?php component('card', $registration_card); ?>
    <footer class="client-actions flex flex-wrap items-center gap-3 py-4">
      <?php component('button', $submit_button); ?>
      <?php component('button', $cancel_button); ?>
    </footer>
  </form>
</section>
