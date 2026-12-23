<?php

/**
 * Component: Assessment release
 * Purpose: Confirm modal for the claiming doctor to release an undecided assessment back to Open.
 * Structure: Modal with what happens to the case, then Cancel and a release form (token, record ID, return).
 *            Triggers live with the caller: an element with .js-component-modal-open and aria-controls set to id.
 * Data: id (unique dialog ID), item (assessment-item.php), token, action_url (POST target),
 *       return (optional, 'review' to come back to the review page; defaults to the queue).
 */
$id         = $id ?? '';
$item       = $item ?? [];
$token      = $token ?? '';
$action_url = $action_url ?? '';
$return     = $return ?? '';

if ($id === '' || $item === [] || empty($item['can_release'])) {
  return;
}

$record      = $item['record'];
$is_awaiting = $record['status'] === 'awaiting';
$outcome     = $is_awaiting
  ? 'It goes back to Open, still waiting for the client’s reply. The doctor who claims it gets the reply.'
  : 'It goes back to Open as New, for any doctor to claim.';

component('modal', [
  'id'      => $id,
  'title'   => 'Release the assessment for ' . $item['client']['name'] . '?',
  'content' => static function () use ($outcome): void {
    ?>
    <p class="assessment-release-text leading-normal text-pretty color-default">
      <?= e($outcome); ?> Your notes stay with the case.
    </p>
    <?php
  },
  'actions' => static function () use ($record, $token, $action_url, $return): void {
    ?>
    <form action="<?= e($action_url); ?>" method="post"
      class="assessment-release-form flex flex-wrap items-center justify-end gap-2">
      <input type="hidden" name="token" value="<?= e($token); ?>">
      <input type="hidden" name="action" value="release">
      <input type="hidden" name="assessment_id" value="<?= e($record['id']); ?>">
      <?php if ($return !== ''): ?>
        <input type="hidden" name="return" value="<?= e($return); ?>">
      <?php endif; ?>
      <?php component('button', [
        'label'   => 'Cancel',
        'element' => 'button',
        'color'   => 'default',
        'js_hook' => 'js-component-modal-close',
      ]); ?>
      <?php component('button', [
        'label'   => 'Release Assessment',
        'element' => 'button',
        'type'    => 'submit',
        'color'   => 'primary',
      ]); ?>
    </form>
    <?php
  },
]);
