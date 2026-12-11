<?php

/**
 * Component: Queue action
 * Purpose: Claim a queue item or open its review.
 * Structure: Claim form with token and record ID, or link to the assessment.
 * Data: item (assessment-item.php), token and action_url (queue POST target),
 *       action_color (optional, defaults to primary for Claim and Review),
 *       link (optional; true renders Review and View as a subtle text link with a chevron, so Claim stays the only
 *       button; it turns link blue while its group/row ancestor is hovered; Review uses item reply_href when set),
 *       subtle (optional, default true; false with link renders Claim, Review and View as plain blue text links,
 *       with no chevron and no button).
 */
$name         = $item['client']['name'];
$action_color = $action_color ?? 'primary';
$link         = $link ?? false;
$subtle       = $subtle ?? true;
$plain_link   = $link && !$subtle;

if ($item['action'] === 'claim'):
  ?>
  <form action="<?= e($action_url); ?>" method="post" class="queue-action-claim">
    <input type="hidden" name="token" value="<?= e($token); ?>">
    <input type="hidden" name="action" value="claim">
    <input type="hidden" name="assessment_id" value="<?= e($item['record']['id']); ?>">
    <?php if ($plain_link): ?>
      <button type="submit" aria-label="<?= e('Claim assessment for ' . $name); ?>"
        class="queue-action-claim-link link text-base font-medium">Claim</button>
    <?php else: ?>
      <?php component('button', [
        'label'      => 'Claim',
        'element'    => 'button',
        'type'       => 'submit',
        'size'       => 'small',
        'color'      => $action_color,
        'aria_label' => 'Claim assessment for ' . $name,
      ]); ?>
    <?php endif; ?>
  </form>
<?php else:
  $is_review = $item['action'] === 'review';
  $label     = $is_review ? 'Review' : 'View';
  $aria      = ($is_review ? 'Review assessment for ' : 'View assessment for ') . $name;

  if ($link):
    // Review opens at the latest client reply when there is one to read.
    $href = $is_review && ($item['reply_href'] ?? '') !== '' ? $item['reply_href'] : $item['review_href'];

    if ($plain_link):
      ?>
      <a href="<?= e($href); ?>" aria-label="<?= e($aria); ?>"
        class="queue-action-open link text-base font-medium"><?= e($label); ?></a>
      <?php
      return;
    endif;
    ?>
    <a href="<?= e($href); ?>" aria-label="<?= e($aria); ?>"
      class="queue-action-open link link-subtle inline-flex items-center gap-0.5 min-h-8 leading-8 -mr-1 text-base font-medium
        group-hover/row:text-blue-700">
      <?= e($label); ?>
      <?php svg('arrow-right-s-line', 'queue-action-open-icon size-4'); ?>
    </a>
    <?php
    return;
  endif;

  component('button', [
    'label'      => $label,
    'href'       => $item['review_href'],
    'size'       => 'small',
    'color'      => $is_review ? $action_color : 'default',
    'aria_label' => $aria,
  ]);
endif;
