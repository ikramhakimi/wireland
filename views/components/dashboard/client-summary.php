<?php

/**
 * Component: Client summary
 * Purpose: Read-only demo summary for the Clients preview drawer.
 * Structure: Most important first: assessment and treatment, next follow-up and progress, latest purchase and
 *            clinic history, then contact details.
 * Data: client (directory row with the live summary: assessment_detail, reviewing_doctor, next_follow_up as
 *       Y-m-d or null, follow_up_status).
 */
$client        = $client ?? [];
$next_date     = $client['next_follow_up'] ?? null;
$status_labels = ['Due' => 'Due Today'];
$summary_items = array_values(array_filter([
  ['label' => 'Assessment Status', 'value' => $client['assessment_detail'] ?? $client['assessment']],
  // Case owner of the latest assessment; the client's doctor is on the Doctors roster.
  ($client['reviewing_doctor'] ?? '') !== ''
    ? ['label' => 'Reviewing Doctor', 'value' => $client['reviewing_doctor']] : null,
  ['label' => 'Current Treatment', 'value' => $client['treatment']],
  [
    'label' => 'Next Follow-up',
    'value' => ($next_date !== null ? (new DateTimeImmutable($next_date))->format('j M Y') : 'No date set')
      . ' · ' . ($status_labels[$client['follow_up_status']] ?? $client['follow_up_status']),
  ],
  ['label' => 'Progress', 'value' => $client['progress']],
  [
    'label' => 'Latest Purchase',
    'value' => $client['purchase_date'] === '' ? $client['purchase']
      : $client['purchase_date'] . ' · ' . $client['purchase']
        . ' · ' . $client['purchase_total'] . ' · ' . $client['purchase_status'],
  ],
  [
    'label' => 'Clinic History',
    'value' => ($client['last_visit'] !== null ? $client['last_visit'] . ' · ' : '') . $client['clinic_note'],
  ],
  ['label' => 'Email Address', 'value' => $client['email']],
  ['label' => 'Phone Number', 'value' => $client['phone']],
]));

?>
<dl class="client-details grid gap-6">
  <?php foreach ($summary_items as $item): ?>
    <div class="client-detail min-w-0">
      <dt class="client-label text-xs color-muted"><?= e($item['label']); ?></dt>
      <dd class="client-value mt-1 text-base leading-relaxed color-strong wrap-anywhere">
        <?= e($item['value']); ?>
      </dd>
    </div>
  <?php endforeach; ?>
</dl>
