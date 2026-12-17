<?php

// Demo registration only: validate client, contact and address details and retain records in the current session.
// Date of birth is entered as DD/MM/YYYY and stored as Y-m-d; address uses the includes/account-data.php shape.
$directory       = require __DIR__ . '/dashboard-clients-state.php';
$malaysia_states = require __DIR__ . '/malaysia-states.php';
$today           = new DateTimeImmutable('today', new DateTimeZone('Asia/Kuala_Lumpur'));
$values          = [
  'name'          => '',
  'date_of_birth' => '',
  'sex'           => '',
  'email'         => '',
  'phone'         => '',
  'street'        => '',
  'city'          => '',
  'district'      => '',
  'postcode'      => '',
  'state'         => '',
];
$errors          = [];

if (!isset($_SESSION['dashboard_client_token'])) {
  $_SESSION['dashboard_client_token'] = bin2hex(random_bytes(32));
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
  foreach ($values as $key => $value) {
    $values[$key] = is_string($_POST[$key] ?? null) ? trim($_POST[$key]) : '';
  }

  $token = is_string($_POST['token'] ?? null) ? $_POST['token'] : '';
  if (!hash_equals($_SESSION['dashboard_client_token'], $token)) {
    $errors['form'] = 'This form has expired. Reload the page and try again.';
  }
  if ($values['name'] === '' || strlen($values['name']) > 150) {
    $errors['name'] = 'Enter a client name of up to 150 characters.';
  }
  $birth_date = DateTimeImmutable::createFromFormat('!d/m/Y', $values['date_of_birth']);
  if ($birth_date === false || $birth_date->format('d/m/Y') !== $values['date_of_birth']
    || $birth_date > $today || $birth_date->diff($today)->y > 120) {
    $errors['date_of_birth'] = 'Enter a past date of birth as DD/MM/YYYY.';
  }
  if (!in_array($values['sex'], ['male', 'female'], true)) {
    $errors['sex'] = 'Select the client’s sex.';
  }
  if (strlen($values['email']) > 254 || !filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Enter a valid email address.';
  }
  if (!preg_match('/^\+?[0-9 ()-]{7,30}$/', $values['phone'])
    || strlen(preg_replace('/\D/', '', $values['phone'])) < 7) {
    $errors['phone'] = 'Enter a valid phone number, including the area or country code.';
  }
  if ($values['street'] === '' || strlen($values['street']) > 200) {
    $errors['street'] = 'Enter a street address of up to 200 characters.';
  }
  if ($values['city'] === '' || strlen($values['city']) > 100) {
    $errors['city'] = 'Enter a city of up to 100 characters.';
  }
  if (strlen($values['district']) > 100) {
    $errors['district'] = 'Enter a district of up to 100 characters.';
  }
  if (!preg_match('/^[0-9]{5}$/', $values['postcode'])) {
    $errors['postcode'] = 'Enter a 5-digit postcode.';
  }
  if (!array_key_exists($values['state'], $malaysia_states)) {
    $errors['state'] = 'Select a state.';
  }
  foreach ($directory['clients'] as $client) {
    if (strcasecmp($client['email'], $values['email']) === 0) {
      $errors['email'] = 'This email is already registered. Find the client in Clients.';
      break;
    }
  }

  if ($errors === []) {
    $client_id = 'CL-' . strtoupper(bin2hex(random_bytes(4)));
    $_SESSION['dashboard_clients'][$client_id] = [
      'id'            => $client_id,
      'name'          => $values['name'],
      'sex'           => $values['sex'],
      'email'         => $values['email'],
      'phone'         => $values['phone'],
      'date_of_birth' => $birth_date->format('Y-m-d'),
      'registered_on' => $today->format('Y-m-d'),
      'address'       => [
        'street'   => $values['street'],
        'city'     => $values['city'],
        'postcode' => $values['postcode'],
        'district' => $values['district'],
        'state'    => $values['state'],
      ],
      'last_visit'    => null,
      'clinic_visits' => 0,
      'clinic_note'   => 'No clinic visit recorded.',
    ];
    $_SESSION['dashboard_client_registered'] = true;
    header('Location: ' . asset_url('dashboard/clients/'), true, 303);
    exit;
  }
}

return [
  'values' => $values,
  'errors' => $errors,
  'token'  => $_SESSION['dashboard_client_token'],
];
