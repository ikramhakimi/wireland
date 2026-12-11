<?php

/**
 * Page: Dashboard client registration
 * Purpose: Create a client record from the dashboard.
 * Structure: Topbar (back to Clients, breadcrumbs), title, error alert after a failed submit, Client card
 *            (name, sex), Contact card (email, phone), submit and cancel actions.
 * Data: includes/dashboard-client-registration-state.php (values, errors, token). On success the state
 *       redirects to Clients, which shows "Client registered."
 */
$page_title       = 'Register Client';
$page_description = 'Register a client from the dashboard.';
$page_current     = 'clients';
$registration     = require __DIR__ . '/../../../includes/dashboard-client-registration-state.php';
$clients_url      = asset_url('dashboard/clients/');

// Back + breadcrumb topbar: no finder, and no Register Client action on its own page.
$page_topbar = [
  'back'        => ['label' => 'Back to Clients', 'href' => $clients_url],
  'search'      => [],
  'breadcrumbs' => [
    ['label' => 'Clients', 'href' => $clients_url],
    ['label' => $page_title],
  ],
  'actions'     => [],
];

$client_fields = [
  ['name' => 'name', 'label' => 'Full Name', 'autocomplete' => 'name', 'maxlength' => 150],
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
$sex_options = [
  ['value' => 'male',   'label' => 'Male'],
  ['value' => 'female', 'label' => 'Female'],
];

// Required text fields with the submitted value and its error.
$render_fields = static function (array $fields) use ($registration): void {
  foreach ($fields as $field) {
    component('forms/field', array_merge($field, [
      'id'       => 'client-' . $field['name'],
      'value'    => $registration['values'][$field['name']],
      'error'    => $registration['errors'][$field['name']] ?? '',
      'required' => true,
    ]));
  }
};

$client_card = [
  'title'   => 'Client',
  'content' => static function () use ($client_fields, $sex_options, $registration, $render_fields): void {
    $sex_error = $registration['errors']['sex'] ?? '';
    ?>
    <div class="client-fields grid min-w-0 gap-6">
      <?php $render_fields($client_fields); ?>
      <fieldset class="client-sex field min-w-0"
        <?php if ($sex_error !== ''): ?>aria-describedby="client-sex-error"<?php endif; ?>>
        <legend class="field-label mb-2">Sex <span class="field-required">Required</span></legend>
        <div class="client-sex-options flex flex-wrap gap-x-6 gap-y-3">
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
$contact_card = [
  'title'   => 'Contact',
  'content' => static function () use ($contact_fields, $render_fields): void {
    ?>
    <div class="client-fields grid min-w-0 gap-6">
      <?php $render_fields($contact_fields); ?>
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
<section class="section min-w-0 py-0!" aria-labelledby="register-client-title">
  <header class="section-header">
    <h1 id="register-client-title" class="section-title text-xl font-medium color-strong">Register Client</h1>
  </header>
  <form action="<?= e(asset_url('dashboard/client-register/')); ?>" method="post"
    class="client-registration grid min-w-0 max-w-2xl gap-4 mt-6">
    <input type="hidden" name="token" value="<?= e($registration['token']); ?>">
    <?php if ($registration['errors'] !== []): ?>
      <?php component('alert', $error_alert); ?>
    <?php endif; ?>
    <?php component('card', $client_card); ?>
    <?php component('card', $contact_card); ?>
    <footer class="client-actions flex flex-wrap items-center gap-3 py-4">
      <?php component('button', $submit_button); ?>
      <?php component('button', $cancel_button); ?>
    </footer>
  </form>
</section>
