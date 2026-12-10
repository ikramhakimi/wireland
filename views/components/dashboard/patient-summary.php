<?php

/**
 * Component: Patient summary
 * Purpose: Read-only demo summary shared by the preview drawer and patient profile.
 * Structure: Contact details followed by assessment, treatment, follow-up and recent history.
 * Data: patient (directory row with the live summary: assessment_detail, reviewing_doctor, next_follow_up as
 *       Y-m-d or null, follow_up_status).
 */
$patient       = $patient ?? [];
$next_date     = $patient['next_follow_up'] ?? null;
$status_labels = ['Due' => 'Due Today'];
$summary_items = array_values(array_filter([
  ['label' => 'Email Address', 'value' => $patient['email']],
  ['label' => 'Phone Number', 'value' => $patient['phone']],
  ['label' => 'Assessment Status', 'value' => $patient['assessment_detail'] ?? $patient['assessment']],
  // Case owner of the latest assessment; the patient's doctor is on the Doctors roster.
  ($patient['reviewing_doctor'] ?? '') !== ''
    ? ['label' => 'Reviewing Doctor', 'value' => $patient['reviewing_doctor']] : null,
  ['label' => 'Current Treatment', 'value' => $patient['treatment']],
  [
    'label' => 'Next Follow-up',
    'value' => ($next_date !== null ? (new DateTimeImmutable($next_date))->format('j M Y') : 'No date set')
      . ' · ' . ($status_labels[$patient['follow_up_status']] ?? $patient['follow_up_status']),
  ],
  ['label' => 'Progress', 'value' => $patient['progress']],
  [
    'label' => 'Clinic History',
    'value' => ($patient['last_visit'] !== null ? $patient['last_visit'] . ' · ' : '') . $patient['clinic_note'],
  ],
  [
    'label' => 'Latest Purchase',
    'value' => $patient['purchase_date'] === '' ? $patient['purchase']
      : $patient['purchase_date'] . ' · ' . $patient['purchase']
        . ' · ' . $patient['purchase_total'] . ' · ' . $patient['purchase_status'],
  ],
]));

?>
<dl class="patient-details grid gap-6">
  <?php foreach ($summary_items as $item): ?>
    <div class="patient-detail min-w-0">
      <dt class="patient-label text-xs color-muted"><?= e($item['label']); ?></dt>
      <dd class="patient-value mt-1 text-base leading-relaxed color-strong wrap-anywhere">
        <?= e($item['value']); ?>
      </dd>
    </div>
  <?php endforeach; ?>
</dl>
