<?php

/**
 * Helper: Staff
 * Purpose: Roles, access areas and lookups for the dashboard Staff pages (includes/staff-data.php).
 * Structure: staff_roles() and staff_access_areas() define the options in display order;
 *            staff_role_access() gives the default access for a set of roles (the union of each role's preset);
 *            staff_role_labels() and staff_access_labels() turn stored keys into labels.
 * Data: role keys (owner, doctor, operations); access keys match the dashboard areas in the navigation, plus
 *       sales (revenue reporting on Overview). Operations has no sales access by default.
 */

// Roles in display order, each with its default access.
function staff_roles(): array
{
  return [
    'owner'      => [
      'label'  => 'Owner',
      'access' => [
        'overview',
        'assessments',
        'clients',
        'follow_ups',
        'orders',
        'products',
        'treatments',
        'sales',
        'staff',
        'settings',
      ],
    ],
    'doctor'     => [
      'label'  => 'Doctor',
      'access' => ['overview', 'assessments', 'clients', 'follow_ups', 'treatments'],
    ],
    'operations' => [
      'label'  => 'Operations',
      'access' => ['overview', 'clients', 'follow_ups', 'orders', 'products', 'treatments'],
    ],
  ];
}

// Dashboard areas a staff member can open, in navigation order.
function staff_access_areas(): array
{
  return [
    'overview'    => 'Overview',
    'assessments' => 'Assessments',
    'clients'     => 'Clients',
    'follow_ups'  => 'Follow-ups',
    'orders'      => 'Orders',
    'products'    => 'Products',
    'treatments'  => 'Treatments',
    'sales'       => 'Sales Reports',
    'staff'       => 'Staff',
    'settings'    => 'Settings',
  ];
}

// Default access for the given roles: every area any of them opens, in area order.
function staff_role_access(array $role_keys): array
{
  $roles  = staff_roles();
  $access = [];
  foreach ($role_keys as $role_key) {
    $access = array_merge($access, $roles[$role_key]['access'] ?? []);
  }

  return array_values(array_intersect(array_keys(staff_access_areas()), $access));
}

// Role labels in role order. Unknown keys are skipped.
function staff_role_labels(array $role_keys): array
{
  $labels = [];
  foreach (staff_roles() as $key => $role) {
    if (in_array($key, $role_keys, true)) {
      $labels[] = $role['label'];
    }
  }

  return $labels;
}

// Access labels in area order. Unknown keys are skipped.
function staff_access_labels(array $access_keys): array
{
  return array_values(array_intersect_key(staff_access_areas(), array_flip($access_keys)));
}
