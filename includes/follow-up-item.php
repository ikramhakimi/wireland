<?php

/**
 * Follow-up queue view data shared by the row, card and drawer.
 * Returns a record formatter using the loaded $follow_ups state.
 */
$config   = $follow_ups['config'];
$products = $follow_ups['products'];
$today    = $follow_ups['today'];

// Row view data, so the row and drawer components only format.
return static function (array $record) use ($follow_ups, $config, $products, $today): array {
  $patient    = $config['patients'][$record['patient_id']];
  $product    = $products[$record['product_id']];
  $first_name = explode(' ', $patient['name'])[0];
  $days_late  = follow_up_days_between($record['due'], $today);
  $parent     = $follow_ups['records'][$record['parent_id']] ?? null;
  $can_refill = $record['outcome'] === 'ok' && in_array($record['refill'], ['yes', 'later'], true);
  $outcome    = $config['outcomes'][$record['outcome']] ?? [];
  $is_request = $record['request'] === 'refill';
  $is_rx      = ($product['requirement'] ?? '') === 'Prescription Required';
  $approved   = $is_request && $record['outcome'] === 'ok';

  return [
    'record'          => $record,
    'patient'         => $patient,
    'product'         => $product,
    'is_prescription' => $is_rx,
    // Prescription refill request: Needs Approval while open, Refill Approved once approved.
    'is_request'      => $is_request,
    'approval'        => $is_request && $record['outcome'] === '' ? $config['approval']['pending'] : [],
    'prescription'    => $is_rx
      ? ($follow_ups['prescription_of'])($record['patient_id'], $record['product_id']) : null,
    'team'            => $config['teams'][$record['team']],
    'outcome'         => $outcome === [] ? [] : ($approved ? $config['approval']['approved'] : [
      'label' => $record['team'] === 'doctor' ? ($outcome['doctor_label'] ?? $outcome['label']) : $outcome['label'],
      'tone'  => $outcome['tone'],
    ]),
    'refill'          => $config['refills'][$record['refill']] ?? '',
    'max_attempts'    => $config['rules']['max_attempts'],
    'due_label'       => follow_up_label_date($record['due']),
    'due_hint'        => $days_late > 0 ? $days_late . ($days_late === 1 ? ' day' : ' days') . ' overdue'
      : ($days_late < 0 ? 'In ' . -$days_late . (-$days_late === 1 ? ' day' : ' days') : ''),
    'due_color'       => $days_late > 0 ? 'color-negative' : ($days_late === 0 ? 'color-primary' : 'color-strong'),
    'handover_note'   => $record['team'] === 'doctor' && $parent !== null && $parent['team'] === 'ops'
      ? $parent['note'] : '',
    'handover_label'  => ($parent['source'] ?? '') === 'self' ? 'Patient check-in:' : 'Operations note:',
    'is_self'         => ($record['source'] ?? '') === 'self',
    'whatsapp_href'   => follow_up_whatsapp(
      $patient['phone'],
      follow_up_message($record, $first_name, $product['name'], $follow_ups['doctor']),
    ),
    'refill_href'     => $can_refill
      ? follow_up_whatsapp($patient['phone'], follow_up_refill_message($first_name, $product, $approved)) : '',
    'renewal_href'    => $record['outcome'] === 'renewal'
      ? follow_up_whatsapp($patient['phone'], follow_up_renewal_message($first_name, $product)) : '',
    'drawer_id'       => 'follow-up-' . $record['id'],
  ];
};
