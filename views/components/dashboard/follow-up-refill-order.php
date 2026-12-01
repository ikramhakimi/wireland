<?php

/**
 * Component: Follow-up refill order
 * Purpose: Simulate patient checkout or open the order already placed for the chain. An approved prescription
 *          refill that can no longer be placed (stopped or expired) shows why instead.
 * Data: item from follow-up-item.php, including the action URL and token for queue forms, and label when blocked.
 */
$refill_order = $item['refill_order'];
?>
<?php if ($refill_order['href'] !== ''): ?>
  <?php component('button', [
    'label' => 'Refill order ' . $refill_order['id'],
    'href'  => $refill_order['href'],
    'color' => 'default',
    'size'  => 'small',
  ]); ?>
<?php elseif ($refill_order['eligible']): ?>
  <form method="post" action="<?= e($refill_order['action']); ?>" class="follow-up-refill-order">
    <input type="hidden" name="token" value="<?= e($refill_order['token']); ?>">
    <input type="hidden" name="follow_up_id" value="<?= e($item['record']['id']); ?>">
    <?php component('button', [
      'label'   => 'Place Refill Order (Demo)',
      'element' => 'button',
      'type'    => 'submit',
      'name'    => 'action',
      'value'   => 'refill_order',
      'color'   => 'default',
      'size'    => 'small',
    ]); ?>
  </form>
<?php elseif ($refill_order['label'] !== ''): ?>
  <p class="follow-up-refill-blocked text-xs text-pretty color-muted"><?= e($refill_order['label']); ?></p>
<?php endif; ?>
