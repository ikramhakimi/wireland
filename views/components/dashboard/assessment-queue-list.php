<?php

/**
 * Component: Assessment queue list
 * Purpose: Render assessments in the Workflow List row format.
 * Structure: One queue row per assessment, or an empty state.
 * Data: rows, row_item (record formatter), view, token, action_url, id_prefix, empty (empty-state text).
 */

?>
<?php if ($rows === []): ?>
  <p class="assessments-empty p-4 text-base color-muted"><?= e($empty); ?></p>
<?php else: ?>
  <div aria-hidden="true" class="data-table-header hidden px-4 py-3
    text-xs font-medium color-muted border-b border-tone-200">
    <div class="data-table-heading-group flex gap-4 min-w-0 basis-2/5 shrink-0">
      <span class="data-table-heading w-3/4 shrink-0">Client</span>
      <span class="data-table-heading w-6 shrink-0">Updates</span>
    </div>
    <div class="data-table-heading-group flex flex-1 gap-4 min-w-0">
      <span class="data-table-heading min-w-0 flex-1">Reported Changes</span>
      <span class="data-table-heading shrink-0 text-end">Action</span>
    </div>
  </div>
  <ul class="assessments-list data-table-list" role="list">
    <?php foreach ($rows as $record): ?>
      <?php component('dashboard/queue-row', [
        'item'         => $row_item($record),
        'token'        => $token,
        'action_url'   => $action_url,
        'datatable'    => true,
        'show_doctor'  => in_array($view, ['all', 'search'], true),
        // Release applies to In Review and Awaiting Client cases only, so Pending Consult skips the menu slot.
        'show_release' => $view === 'mine',
        'flags_id'     => $id_prefix . '-flags-' . $view . '-' . $record['id'],
        'updates_id'   => $id_prefix . '-updates-' . $view . '-' . $record['id'],
      ]); ?>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>
