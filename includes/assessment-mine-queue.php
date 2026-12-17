<?php

// Keep the signed-in doctor's queue order within each group. Pending consultations have their own view.
$sections = [
  'Client Replies'  => [],
  'In Review'       => [],
  'Awaiting Client' => [],
];
$consults = [];

foreach ($assessments['queue']['mine'] as $record) {
  if ($record['status'] === 'awaiting') {
    $sections['Awaiting Client'][] = $record;
  } elseif (assessment_consultation_pending($record)) {
    $consults[] = $record;
  } else {
    $group = $record['replied'] ? 'Client Replies' : 'In Review';
    $sections[$group][] = $record;
  }
}

return ['sections' => array_filter($sections), 'consults' => $consults];
