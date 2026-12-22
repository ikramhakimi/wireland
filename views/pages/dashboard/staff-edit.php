<?php

/**
 * Page: Dashboard staff registration (prototype)
 * Purpose: Add a staff member or edit one: account details, roles, dashboard access and, for doctors, the
 *          public profile shown on the website.
 * Structure: Form with one card of three form sections: Account, Role & Access (role checkboxes, access
 *            switches) and Doctor Profile (shown while the Doctor role is ticked). Footer with
 *            Add Staff / Save Changes and Cancel.
 * Data: includes/staff-data.php (staff), includes/doctors-data.php (doctor profile via doctor_id),
 *       role presets from includes/staff.php. ?id=<staff id>; no id adds a new staff member.
 * JS: assets/js/staff-access.js (.js-staff-access form, .js-staff-role checkboxes, .js-staff-area switches,
 *     #staff-doctor-profile panel).
 */

require_once __DIR__ . '/../../../includes/staff.php';

$page_current     = 'staff';
$page_panel       = false;
$staff            = require __DIR__ . '/../../../includes/staff-data.php';
$doctors          = require __DIR__ . '/../../../includes/doctors-data.php';
$staff_id         = is_string($_GET['id'] ?? null) ? $_GET['id'] : '';
$is_new           = $staff_id === '';
$member           = $staff[$staff_id] ?? null;
$member_found     = $is_new || $member !== null;
$page_title       = $is_new ? 'Add Staff' : 'Edit Staff';
$page_description = 'Account details, roles and dashboard access for a staff member.';
if (!$member_found) {
  http_response_code(404);
}

$roles          = staff_roles();
$access_areas   = staff_access_areas();
$member_roles   = $member['roles'] ?? [];
$member_access  = $member['access'] ?? [];
$doctor         = $doctors[$member['doctor_id'] ?? ''] ?? null;
$is_doctor      = in_array('doctor', $member_roles, true);
$status_options = [
  ['value' => 'active', 'label' => 'Active'],
  ['value' => 'invited', 'label' => 'Invited'],
  ['value' => 'disabled', 'label' => 'Disabled'],
];
$website_status = [
  ['value' => 'draft', 'label' => 'Draft'],
  ['value' => 'published', 'label' => 'Published'],
];
// Role presets for staff-access.js: ticking or clearing a role resets the switches to the union of these.
$role_presets   = array_map(static fn (array $role): array => $role['access'], $roles);
$cancel_href    = $is_new
  ? asset_url('dashboard/staff/')
  : asset_url('dashboard/staff-member/') . '?id=' . rawurlencode($staff_id);

$page_header = [
  'title'    => $member_found ? $page_title : 'Staff Not Found',
  'title_id' => 'staff-title',
];
// Toolbar breadcrumbs name the page; the page keeps a screen-reader h1 for its section label.
$page_app_title   = false;
$page_breadcrumbs = [['label' => 'Staff', 'href' => asset_url('dashboard/staff/')]];
if ($is_new) {
  $page_breadcrumbs[] = ['label' => $page_title];
} elseif ($member_found) {
  $page_breadcrumbs[] = ['label' => $member['name'], 'href' => $cancel_href];
  $page_breadcrumbs[] = ['label' => 'Edit'];
} else {
  $page_breadcrumbs[] = ['label' => 'Not Found'];
}

$account_section = [
  'id'          => 'staff-section-account',
  'title'       => 'Account',
  'description' => 'Sign-in details and how this person appears in the dashboard.',
  'content'     => static function () use ($member, $is_new, $status_options): void {
    ?>
    <div class="form-fields grid min-w-0 gap-5 sm:grid-cols-2">
      <div class="staff-field min-w-0 sm:col-span-2">
        <?php component('forms/field', [
          'id'           => 'staff-name',
          'name'         => 'name',
          'label'        => 'Full Name',
          'value'        => $member['name'] ?? '',
          'required'     => true,
          'autocomplete' => 'off',
          'placeholder'  => 'Nur Aina Sofea',
        ]); ?>
      </div>
      <?php component('forms/field', [
        'id'          => 'staff-short-name',
        'name'        => 'short_name',
        'label'       => 'Short Name',
        'value'       => $member['short_name'] ?? '',
        'required'    => true,
        'placeholder' => 'Aina',
        'helper'      => 'Shown in queues, tables and other tight spaces in the dashboard.',
      ]); ?>
      <?php component('forms/field', [
        'id'           => 'staff-phone',
        'name'         => 'phone',
        'label'        => 'Phone',
        'value'        => $member['phone'] ?? '',
        'autocomplete' => 'off',
        'placeholder'  => '+60 12-345 6789',
      ]); ?>
      <?php component('forms/field', [
        'id'           => 'staff-email',
        'name'         => 'email',
        'label'        => 'Email',
        'type'         => 'email',
        'value'        => $member['email'] ?? '',
        'required'     => true,
        'autocomplete' => 'off',
        'placeholder'  => 'name@example.com',
        'helper'       => 'Used to sign in to the dashboard.',
      ]); ?>
      <?php component('forms/field', [
        'id'      => 'staff-status',
        'name'    => 'status',
        'label'   => 'Status',
        'type'    => 'select',
        'value'   => $member['status'] ?? ($is_new ? 'invited' : 'active'),
        'options' => $status_options,
        'helper'  => 'Disabled staff cannot sign in.',
      ]); ?>
    </div>
    <?php
  },
];

$access_section = [
  'id'          => 'staff-section-access',
  'title'       => 'Role & Access',
  'description' => 'What this person can do in the dashboard.',
  'content'     => static function () use ($roles, $access_areas, $member_roles, $member_access): void {
    ?>
    <div class="form-fields grid min-w-0 gap-5">
      <fieldset class="staff-roles field min-w-0" aria-describedby="staff-roles-help">
        <legend class="field-label mb-2">Roles</legend>
        <div class="staff-role-options flex flex-wrap gap-x-5 gap-y-3">
          <?php foreach ($roles as $role_key => $role): ?>
            <?php component('forms/choice', [
              'id'      => 'staff-role-' . $role_key,
              'name'    => 'roles[]',
              'value'   => $role_key,
              'label'   => $role['label'],
              'checked' => in_array($role_key, $member_roles, true),
              'js_hook' => 'js-staff-role',
            ]); ?>
          <?php endforeach; ?>
        </div>
        <p id="staff-roles-help" class="field-help">
          Pick one or more. Changing roles resets access to the role defaults.
        </p>
      </fieldset>
      <fieldset class="staff-access field min-w-0" aria-describedby="staff-access-help">
        <legend class="field-label mb-2">Access</legend>
        <div class="staff-access-options grid gap-3 sm:grid-cols-2">
          <?php foreach ($access_areas as $area_key => $area_label): ?>
            <?php component('forms/choice', [
              'id'      => 'staff-access-' . $area_key,
              'type'    => 'switch',
              'name'    => 'access[]',
              'value'   => $area_key,
              'label'   => $area_label,
              'checked' => in_array($area_key, $member_access, true),
              'js_hook' => 'js-staff-area',
            ]); ?>
          <?php endforeach; ?>
        </div>
        <p id="staff-access-help" class="field-help">Areas this person can open in the dashboard.</p>
      </fieldset>
    </div>
    <?php
  },
];

$doctor_section = [
  'id'          => 'staff-section-doctor',
  'title'       => 'Doctor Profile',
  'description' => 'Shown on the homepage and treatment pages.',
  'content'     => static function () use ($doctor, $website_status): void {
    ?>
    <div class="form-fields grid min-w-0 gap-5 sm:grid-cols-2">
      <div class="staff-field min-w-0 sm:col-span-2">
        <?php component('forms/field', [
          'id'          => 'staff-doctor-role',
          'name'        => 'doctor_role',
          'label'       => 'Website Title',
          'value'       => $doctor['role'] ?? '',
          'placeholder' => 'Lead Hair Specialist',
        ]); ?>
      </div>
      <?php component('forms/field', [
        'id'          => 'staff-doctor-registration',
        'name'        => 'registration',
        'label'       => 'MMC Registration',
        'value'       => $doctor['registration'] ?? '',
        'placeholder' => 'MMC No. 00000',
      ]); ?>
      <?php component('forms/field', [
        'id'      => 'staff-doctor-status',
        'name'    => 'website_status',
        'label'   => 'Website Status',
        'type'    => 'select',
        'value'   => $doctor['status'] ?? 'draft',
        'options' => $website_status,
        'helper'  => 'Draft profiles are hidden from the website.',
      ]); ?>
      <div class="staff-field min-w-0 sm:col-span-2">
        <?php component('forms/field', [
          'id'            => 'staff-doctor-qualifications',
          'name'          => 'qualifications',
          'label'         => 'Qualifications',
          'type'          => 'textarea',
          'rows'          => 2,
          'value'         => implode("\n", $doctor['qualifications'] ?? []),
          'numbered_list' => true,
          'helper'        => 'One qualification per line, in the order shown.',
        ]); ?>
      </div>
      <div class="staff-field min-w-0 sm:col-span-2">
        <?php component('forms/field', [
          'id'       => 'staff-doctor-image',
          'type'     => 'image',
          'name'     => 'doctor_image',
          'label'    => 'Photo',
          'value'    => $doctor['image'] ?? '',
          'accept'   => 'image/jpeg,image/png,image/webp',
          'max_size' => 1048576,
          'helper'   => '1 image · JPEG, PNG or WebP · 1 MB.',
        ]); ?>
      </div>
      <div class="staff-field min-w-0 sm:col-span-2">
        <?php component('forms/field', [
          'id'          => 'staff-doctor-image-alt',
          'name'        => 'image_alt',
          'label'       => 'Photo Description',
          'value'       => $doctor['image_alt'] ?? '',
          'placeholder' => 'Describe what the photo shows',
          'helper'      => 'Read aloud by screen readers. Required when a photo is added.',
        ]); ?>
      </div>
    </div>
    <?php
  },
];
// The doctor section sits in #staff-doctor-profile so staff-access.js can hide it with the Doctor role.
$staff_card = [
  'class'        => 'ring-tone-200',
  'content_wrap' => false,
  'content'      => static function () use ($account_section, $access_section, $doctor_section, $is_doctor): void {
    ?>
    <div class="form-sections grid min-w-0 divide-y divide-tone-200">
      <?php component('forms/form-section', $account_section); ?>
      <?php component('forms/form-section', $access_section); ?>
      <div id="staff-doctor-profile" class="staff-doctor-profile min-w-0" <?= $is_doctor ? '' : 'hidden'; ?>>
        <?php component('forms/form-section', $doctor_section); ?>
      </div>
    </div>
    <?php
  },
];

?>
<section class="min-w-0" aria-labelledby="staff-title">
  <h1 id="staff-title" class="staff-edit-title sr-only"><?= e($page_header['title']); ?></h1>
  <?php if ($member_found): ?>
    <form method="dialog" data-staff-id="<?= e($staff_id); ?>"
      data-role-presets="<?= e(json_encode($role_presets)); ?>"
      class="staff-editor grid min-w-0 gap-4 js-staff-access">
      <?php component('card', $staff_card); ?>
      <footer class="staff-actions flex flex-wrap items-center gap-3 py-4">
        <?php component('button', [
          'label'   => $is_new ? 'Add Staff' : 'Save Changes',
          'element' => 'button',
          'type'    => 'submit',
          'color'   => 'primary',
        ]); ?>
        <?php component('button', [
          'label' => 'Cancel',
          'href'  => $cancel_href,
          'color' => 'default',
        ]); ?>
      </footer>
    </form>
  <?php endif; ?>
</section>
