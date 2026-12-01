<?php

/**
 * Component: Assessment action
 * Purpose: Claim a queue item or open its review.
 * Structure: Claim form with token and record ID, or link to the assessment.
 * Data: item (assessment-item.php), token and action_url (queue POST target),
 *       action_color (optional, defaults to primary for Claim and Review),
 *       link (optional; true renders Review and View as a subtle text link with a chevron, so Claim stays the only
 *       button; it turns link blue while its group/row ancestor is hovered; Review uses item reply_href when set).
 */
$name         = $item['patient']['name'];
$action_color = $action_color ?? 'primary';
$link         = $link ?? false;

if ($item['action'] === 'claim'):
  ?>
  <form action="<?= e($action_url); ?>" method="post" class="assessment-claim">
    <input type="hidden" name="token" value="<?= e($token); ?>">
    <input type="hidden" name="action" value="claim">
    <input type="hidden" name="assessment_id" value="<?= e($item['record']['id']); ?>">
    <?php component('button', [
      'label'      => 'Claim',
      'element'    => 'button',
      'type'       => 'submit',
      'size'       => 'small',
      'color'      => $action_color,
      'aria_label' => 'Claim assessment for ' . $name,
    ]); ?>
  </form>
<?php else:
  $is_review = $item['action'] === 'review';
  $label     = $is_review ? 'Review' : 'View';
  $aria      = ($is_review ? 'Review assessment for ' : 'View assessment for ') . $name;

  if ($link):
    // Review opens at the latest patient reply when there is one to read.
    $href = $is_review && ($item['reply_href'] ?? '') !== '' ? $item['reply_href'] : $item['review_href'];
    ?>
    <a href="<?= e($href); ?>" aria-label="<?= e($aria); ?>"
      class="assessment-open link link-subtle inline-flex items-center gap-0.5 min-h-8 -mr-1 text-sm font-medium
        group-hover/row:text-blue-700">
      <?= e($label); ?>
      <?php svg('arrow-right-s-line', 'assessment-open-icon size-4'); ?>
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
