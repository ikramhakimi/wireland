<?php

$page_title       = 'Register Patient';
$page_description = 'Register a patient from the dashboard.';
$page_current     = 'patients';
$registration     = require __DIR__ . '/../../../includes/dashboard-patient-registration-state.php';
$patient_fields   = [
  ['name' => 'name', 'label' => 'Full Name', 'autocomplete' => 'name', 'maxlength' => 150],
  ['name' => 'email', 'label' => 'Email Address', 'type' => 'email', 'autocomplete' => 'email', 'maxlength' => 254],
  ['name' => 'phone', 'label' => 'Phone Number', 'autocomplete' => 'tel', 'maxlength' => 30],
];
$sex_options  = [
  ['value' => 'male',   'label' => 'Male'],
  ['value' => 'female', 'label' => 'Female'],
];
$patient_card = [
  'title'   => 'Patient Information',
  'content' => static function () use ($patient_fields, $sex_options, $registration): void {
    $sex_error = $registration['errors']['sex'] ?? '';
    ?>
    <div class="patient-fields grid min-w-0 gap-6">
      <?php foreach ($patient_fields as $field): ?>
        <?php component('forms/field', array_merge($field, [
          'id'       => 'patient-' . $field['name'],
          'value'    => $registration['values'][$field['name']],
          'error'    => $registration['errors'][$field['name']] ?? '',
          'required' => true,
        ])); ?>
        <?php if ($field['name'] === 'name'): ?>
          <fieldset class="patient-sex field min-w-0"
            <?php if ($sex_error !== ''): ?>aria-describedby="patient-sex-error"<?php endif; ?>>
            <legend class="field-label mb-2">Sex <span class="field-required">Required</span></legend>
            <div class="patient-sex-options flex flex-wrap gap-x-6 gap-y-3">
              <?php foreach ($sex_options as $option): ?>
                <?php component('forms/choice', [
                  'id'       => 'patient-sex-' . $option['value'],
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
              <p id="patient-sex-error" class="field-help field-error"><?= e($sex_error); ?></p>
            <?php endif; ?>
          </fieldset>
        <?php endif; ?>
      <?php endforeach; ?>
    </div>
    <?php
  },
];
$submit_button = [
  'label'   => 'Register Patient',
  'element' => 'button',
  'type'    => 'submit',
  'color'   => 'primary',
];
$cancel_button = [
  'label' => 'Cancel',
  'href'  => asset_url('dashboard/patients/'),
  'color' => 'default',
];

?>
<section class="section min-w-0 py-0!" aria-labelledby="register-patient-title">
  <header class="section-header">
    <h1 id="register-patient-title" class="section-title text-3xl font-medium color-strong">Register Patient</h1>
    <p class="section-description mt-2 text-base color-muted">
      Add the patient’s details to create their record.
    </p>
  </header>
  <form action="<?= e(asset_url('dashboard/patient-register/')); ?>" method="post"
    class="patient-registration grid min-w-0 max-w-2xl gap-6 mt-6">
    <input type="hidden" name="token" value="<?= e($registration['token']); ?>">
    <?php if ($registration['errors'] !== []): ?>
      <p role="alert" class="patient-error text-base color-negative">
        <?= e($registration['errors']['form'] ?? 'Patient was not registered. Check the highlighted fields and try again.'); ?>
      </p>
    <?php endif; ?>
    <?php component('card', $patient_card); ?>
    <footer class="patient-actions flex flex-wrap items-center gap-3">
      <?php component('button', $submit_button); ?>
      <?php component('button', $cancel_button); ?>
    </footer>
  </form>
</section>
