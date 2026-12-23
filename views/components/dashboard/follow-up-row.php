<?php

/**
 * Component: Follow-up row
 * Purpose: One follow-up in the Follow-ups queue datatable: who to contact, about what, when, and the next step.
 * Structure: Client and follow-up ID; product (Rx mark for a prescription item) with order details, badges,
 *            refill order controls and the handover note; then due timing (open) or outcome (completed), and one
 *            action line with the contact link and the drawer action split by a divider.
 *            From the @3xl container the parts sit in columns, with the actions in a fixed-width slot so rows align;
 *            below it they stack and the actions become a footer.
 * Data: item (from includes/follow-up-item.php; drawer_id names the dashboard/queue-drawer this row opens),
 *       show_team (optional, shows the Doctor team badge; Operations rows never show one; the page turns it off
 *       when one team is selected).
 */
$show_team        = $show_team ?? true;
$record           = $item['record'];
$name             = $item['client']['name'];
$is_open          = $record['outcome'] === '';
$is_renewal       = $item['renewal_href'] !== '';
$action_label     = $is_open ? ($item['is_request'] ? 'Review Refill' : 'Record') : 'View';
// Open contacts message the client; completed records send the refill or renewal link when there is one.
$contact_href     = $is_open && !$item['is_request'] ? $item['whatsapp_href']
  : ($is_renewal ? $item['renewal_href'] : $item['refill_href']);
$contact_label    = $is_open ? 'WhatsApp' : ($is_renewal ? 'Send Renewal Link' : 'Send Refill Link');
$refill_order     = $item['refill_order'];
$has_refill_order = $refill_order['href'] !== '' || $refill_order['eligible'] || $refill_order['label'] !== '';
$gender           = client_avatar($item['client']['sex'] ?? '', '24');
$link_class       = 'underline decoration-tone-300 underline-offset-4
  hover:decoration-current
  focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-focus';
$badges           = [];
// Operations is the default owner, so only Doctor rows carry a team badge.
if ($show_team && $record['team'] !== 'ops') {
  $badges[] = $item['team'];
}
if ($record['attempt'] > 1) {
  $badges[] = [
    'label' => 'Attempt ' . $record['attempt'] . ' of ' . $item['max_attempts'],
    'tone'  => $record['attempt'] >= $item['max_attempts'] ? 'attention' : 'neutral',
  ];
}
if ($item['is_self']) {
  $badges[] = ['label' => 'Self Check-in'];
}
if ($item['approval'] !== []) {
  $badges[] = $item['approval'];
}

?>
<li class="queue-row group/row bg-surface ring-1 ring-line-strong rounded-control mt-1 hover:bg-surface-subtle">
  <div class="queue-row-content grid gap-y-2 min-w-0 px-4 pt-4 pb-2
    @3xl:flex @3xl:items-start @3xl:gap-4 @3xl:py-3">
    <div class="queue-row-identity flex items-start gap-2 min-w-0 @3xl:basis-1/4 @3xl:shrink-0">
      <span class="queue-row-gender hidden shrink-0 mt-0.5 @3xl:flex" aria-hidden="true">
        <?php svg($gender['icon'] ?? 'user-line', 'size-4 ' . ($gender['icon_class'] ?? 'color-muted')); ?>
      </span>
      <div class="queue-row-details min-w-0">
        <h3 class="queue-row-name font-medium leading-5 color-strong truncate" title="<?= e($name); ?>">
          <?php if ($item['client_href'] !== ''): ?>
            <a href="<?= e($item['client_href']); ?>" class="queue-row-name-link link link-subtle"><?= e($name); ?></a>
          <?php else: ?>
            <?= e($name); ?>
          <?php endif; ?>
        </h3>
        <p class="queue-row-reference mt-1 text-sm color-muted">
          <?= e($record['id']); ?> · <?= e($record['client_id']); ?>
        </p>
      </div>
    </div>
    <div class="queue-row-product grid gap-2 min-w-0 @3xl:flex-1">
      <div class="queue-row-product-details min-w-0">
        <p class="queue-row-product-name leading-5 color-default">
          <?= e($item['product']['name']); ?><?php if ($item['is_prescription']): ?><sup
            class="queue-row-rx ml-0.5 text-sm font-normal color-primary"><span aria-hidden="true">Rx</span><span
            class="sr-only"> (prescription)</span></sup><?php endif; ?>
        </p>
        <p class="queue-row-order mt-1 text-sm color-muted">
          <a href="<?= e($item['order_href']); ?>" class="queue-row-order-link <?= $link_class; ?>"><?= e(
            $record['order_id'],
          ); ?></a>
          · Order <?= e($record['cycle']); ?> · Delivered <?= e($item['delivered_label']); ?>
          <?php if ($item['source_rx'] !== null): ?>
            · <a href="<?= e($item['source_rx']['href']); ?>" class="queue-row-source-link <?= $link_class; ?>">
              Assessment <?= e($item['source_rx']['assessment_id']); ?></a>
          <?php endif; ?>
        </p>
      </div>
      <?php if ($badges !== []): ?>
        <div class="queue-row-badges flex flex-wrap gap-1">
          <?php foreach ($badges as $badge): ?>
            <?php component('badge', $badge + ['radius' => 'md']); ?>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
      <?php if ($item['handover_note'] !== ''): ?>
        <div class="queue-row-note pl-3 border-l border-line-strong">
          <p class="queue-row-note-label text-sm color-muted"><?= e($item['handover_label']); ?></p>
          <p class="queue-row-note-text leading-5 line-clamp-2 whitespace-pre-line color-default"><?= e(
            trim($item['handover_note']),
          ); ?></p>
        </div>
      <?php endif; ?>
      <?php // Refill order controls sit with the product, so the action slot keeps one width. ?>
      <?php if ($has_refill_order): ?>
        <div class="queue-row-refill">
          <?php component('dashboard/queue-refill-order', ['item' => $item]); ?>
        </div>
      <?php endif; ?>
    </div>
    <div class="queue-row-actions flex flex-wrap items-center gap-x-4 gap-y-2 mt-1 pt-2 border-t border-line
      @3xl:flex-nowrap @3xl:items-start @3xl:w-60 @3xl:shrink-0 @3xl:mt-0 @3xl:pt-0 @3xl:border-t-0">
      <?php // From @3xl open rows hold the age in a fixed right-aligned column, so ages line up across rows. ?>
      <div class="queue-row-status mr-auto<?= $is_open ? ' @3xl:flex @3xl:justify-end @3xl:w-20 @3xl:mr-0' : ''; ?>">
        <?php if ($is_open): ?>
          <?php component('dashboard/queue-age', [
            'age'        => $item['due_age'],
            'heat_level' => $item['due_heat'],
            'sr_suffix'  => $item['due_age_sr'],
            'inline'     => true,
          ]); ?>
        <?php elseif ($item['outcome'] !== []): ?>
          <?php component('badge', $item['outcome']); ?>
        <?php endif; ?>
      </div>
      <?php // One action line: the contact link, a divider, then the drawer action, right-aligned. ?>
      <div class="queue-row-action-slot flex items-center gap-3 shrink-0 @3xl:ml-auto">
        <?php if ($contact_href !== ''): ?>
          <a href="<?= e($contact_href); ?>" aria-label="<?= e($contact_label . ' for ' . $name); ?>"
            class="queue-row-contact link"><?= e($contact_label); ?></a>
          <span class="queue-row-action-divider w-px h-4 bg-tone-200" aria-hidden="true"></span>
        <?php endif; ?>
        <button type="button" aria-controls="<?= e($item['drawer_id']); ?>"
          aria-label="<?= e($action_label . ' for ' . $name . ' (' . $record['id'] . ')'); ?>"
          class="queue-row-drawer-open link js-component-drawer-open"><?= e($action_label); ?></button>
      </div>
    </div>
  </div>
</li>
