<?php

/**
 * Component: Queue row
 * Purpose: One assessment in the doctor review queue: who, what they reported, where it stands, next action.
 * Structure: Client, reported changes and health flags, status with date, action.
 *            Stacks on small containers. The datatable shows client, a fixed update icon slot with tooltips
 *            (Replied, pending consultation only) at the end of the identity column, reported changes with renewal
 *            details, short context (muted onset or renewal change) and health flags, then action in a fixed-width slot. Reported changes start at 40% of the desktop row.
 *            Phones: client, concern and claiming doctor (All Active) 2px apart; the footer starts with the update
 *            labels and ends with age and action.
 *            Text aligns with the avatar and action button on its first line.
 *            Unclaimed rows post a self-claim form.
 * Data: item (row view data from views/pages/dashboard/workflow-list.php: record, client, status, changes,
 *       duration, context (e.g. 'Onset <6m', 'Since last plan better'), flags, age, heat, asked_age, asked_heat, date_label, date_value, date_hint, action ('claim', 'review', 'view'), review_href,
 *       doctor (claiming doctor, 'You' for the signed-in doctor, '' when unclaimed),
 *       consult (badge text for a pending consultation, or ''), renewal (Renewal label, or '')),
 *       The datatable name links to the assessment (reply_href for Review rows, else review_href).
 *       token, action_url, datatable (optional, adds an Updates badge column),
 *       flags_id (optional, unique disclosure panel ID for a datatable row),
 *       updates_id (optional, unique ID prefix for the row's update tooltips),
 *       show_doctor (optional, datatable only: claiming doctor's name before the action, as in All Active),
 *       show_release (optional, datatable only: a fixed Release (X) icon slot before the action, as in Mine; the
 *       button and its confirm modal (dashboard/assessment-release) render when item can_release).
 */
$item       = $item ?? [];
$token      = $token ?? '';
$action_url = $action_url ?? '';
$record     = $item['record'];
$name       = $item['client']['name'];
$renewal    = $item['renewal'] ?? '';
$changes    = $renewal === '' ? $item['changes'] : $renewal . ' : ' . $item['changes'];
$context    = trim($item['context'] ?? '');
$row_style  = ($datatable ?? false)
  ? 'group/row bg-white hover:bg-tone-50 ring-1 ring-tone-200 rounded-md mt-1'
  : 'border-t border-dashed border-tone-200 first:border-t-0 first:rounded-t-md last:rounded-b-md';
// Update icons mark what changed (client reply, pending consultation); the group heading already gives the status.
// Replied uses the Workflow Brief sidebar icon (Client Replies).
$update_icons = [
  'replied' => ['chat-history-line', 'text-blue-600 bg-blue-50'],
  'clinic'  => ['map-pin-2-line', 'color-warning bg-amber-100'],
  'video'   => ['vidicon-line', 'color-warning bg-amber-100'],
];
$updates = [];
if ($datatable ?? false) {
  if ($record['replied']) {
    $updates['replied'] = ['label' => 'Replied', 'tone' => 'info'];
  }
  if (($item['consult'] ?? '') !== '') {
    $consult_mode = $record['consultation']['mode'] ?? 'consult';
    $updates[$consult_mode] = ['label' => $item['consult'], 'tone' => 'attention'];
  }
}

// Waiting age: since submission for open cases, since the doctor's question for cases awaiting the client.
$is_awaiting      = $record['status'] === 'awaiting';
$age_label        = $is_awaiting ? ($item['asked_age'] ?? '') : $item['age'];
$age_heat         = $is_awaiting ? ($item['asked_heat'] ?? '') : $item['heat'];
$shows_age        = ($datatable ?? false) && $age_label !== ''
  && in_array($record['status'], ['new', 'in_review', 'awaiting'], true);
$has_flags_toggle = isset($flags_id) && $item['flags'] !== [];
$shows_doctor     = ($datatable ?? false) && ($show_doctor ?? false);
$shows_release    = ($datatable ?? false) && ($show_release ?? false);
$release_id       = 'assessment-release-' . $record['id'];
// Reviewed plan waiting for its consultation, e.g. "Video Call Pending"; phones show it in the footer.
$consult_label    = ($datatable ?? false) ? ($item['consult'] ?? '') : '';
// Name opens the assessment, like Review: at the latest client reply when there is one to read.
$open_href        = $item['action'] === 'review' && ($item['reply_href'] ?? '') !== ''
  ? $item['reply_href'] : $item['review_href'];
$flags_count      = count($item['flags']);
$flags_label      = $flags_count . ($flags_count === 1 ? ' health flag' : ' health flags');
$action = [
  'item'         => $item,
  'token'        => $token,
  'action_url'   => $action_url,
  'action_color' => ($datatable ?? false) ? 'secondary' : 'primary',
  // Workflow List: Review and View as text links, so Claim is the only button in the list.
  'link'         => $datatable ?? false,
];
?>
<li class="queue-row <?= e($row_style); ?>">
  <div class="queue-row-content grid <?= ($datatable ?? false) ? 'gap-y-0.5' : 'gap-4'; ?> min-w-0 pt-4 pb-2 md:py-1 px-4
    @3xl:flex @3xl:items-start">
    <?php if ($datatable ?? false): ?>
      <div class="queue-row-identity flex items-start gap-4 min-w-0 @3xl:basis-1/3 @3xl:shrink-0">
        <div class="queue-row-client flex items-start gap-2 min-w-0 flex-1 @3xl:mt-2">
          <?php // Gender icon only (no avatar box): hidden on phones so the name gets the room. ?>
          <?php $gender = assessment_avatar($record, '32'); ?>
          <span class="queue-row-gender hidden shrink-0 @3xl:flex" aria-hidden="true">
            <?php svg($gender['icon'] ?? 'user-line', 'size-4 ' . ($gender['icon_class'] ?? 'color-muted')); ?>
          </span>
          <div class="queue-row-details min-w-0">
            <h3 class="queue-row-name text-base font-medium leading-4 color-strong truncate"
              title="<?= e($name); ?>">
              <a href="<?= e($open_href); ?>" class="queue-row-name-link link link-subtle"><?= e($name); ?></a>
            </h3>
            <div class="queue-row-reference text-xs color-muted mt-2 hidden">
              <span><?= e($record['id']); ?> · <?= e($record['client_id']); ?></span>
            </div>
          </div>
          <?php if (isset($updates['replied'])): ?>
            <?php // Phones: Replied beside the name; desktop uses the update icon slot. ?>
            <span class="queue-row-replied shrink-0 ml-auto text-xs leading-5 color-muted @3xl:hidden">
              <?= e($updates['replied']['label']); ?>
            </span>
          <?php endif; ?>
        </div>
        <?php // Desktop update slot (icons with tooltips); phones show the labels in the footer instead. ?>
        <div class="queue-row-badges hidden flex-wrap items-start shrink-0 gap-1 min-w-6 mt-1 pr-4 @3xl:flex">
          <?php foreach ($updates as $key => $badge): ?>
            <?php if (!isset($updates_id, $update_icons[$key])): ?>
              <?php component('badge', $badge); ?>
              <?php continue; ?>
            <?php endif; ?>
            <?php [$icon, $colors] = $update_icons[$key]; ?>
            <?php // Replied shows the latest reply, so the doctor can choose which reply to open first. ?>
            <?php $tooltip_text = $key === 'replied' && ($item['reply_note'] ?? '') !== ''
              ? $item['reply_note'] : $badge['label']; ?>
            <div class="queue-row-update-tooltip flex">
              <?php component('tooltip', [
                'id'              => $updates_id . '-' . $key,
                'label'           => $badge['label'],
                'text'            => $tooltip_text,
                'trigger_content' => static function () use ($icon, $colors, $badge): void {
                  ?>
                  <span tabindex="0"
                    class="tooltip-trigger queue-row-update-icon flex-center size-6 rounded-full <?= e($colors); ?>
                      focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-800
                      js-component-tooltip-trigger">
                    <?php svg($icon, 'size-4'); ?>
                    <span class="sr-only"><?= e($badge['label']); ?></span>
                  </span>
                  <?php
                },
              ]); ?>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="queue-row-review grid gap-x-4 gap-y-2 min-w-0 @3xl:flex @3xl:items-start @3xl:flex-1">
    <?php else: ?>
      <div class="queue-row-client min-w-0 @3xl:flex-1">
        <div class="queue-row-reference text-xs color-muted">
          <span><?= e($record['id']); ?> · <?= e($record['client_id']); ?></span>
        </div>
        <h3 class="queue-row-name mt-1 text-base font-medium color-strong wrap-anywhere"><?= e($name); ?></h3>
        <?php $photo_count = $record['photos']; ?>
        <?php $photo_label = $photo_count . ($photo_count === 1 ? ' photo' : ' photos'); ?>
        <p class="queue-row-photos mt-1 text-xs color-muted"><?= e($photo_label); ?></p>
      </div>
    <?php endif; ?>
    <div class="queue-row-concern min-w-0<?= ($datatable ?? false) ? ' @3xl:mt-1.5' : ''; ?> @3xl:flex-1">
      <?php if ($datatable ?? false): ?>
        <?php if ($has_flags_toggle): ?>
          <?php component('tooltip', [
            'id'              => $flags_id . '-tooltip',
            'label'           => $flags_label,
            'text'            => $flags_label,
            'trigger_content' => static function () use ($flags_id, $changes, $context, $flags_count): void {
              ?>
              <button type="button" aria-expanded="false" aria-controls="<?= e($flags_id); ?>"
                class="queue-row-changes group inline-block
                  text-left align-top text-base font-normal leading-5 text-pretty color-default cursor-pointer
                  focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-800
                  js-component-toggle-collapse js-component-tooltip-trigger">
                <?php // Inline chevron and count follow the last word when the reported changes wrap. ?>
                <span><?= e($changes); ?><?= $context !== '' ? '.' : ''; ?></span><?php if ($context !== ''): ?>
                  <span class="queue-row-context color-muted"><?= e($context); ?></span><?php endif; ?><span
                  class="queue-row-chevron-wrap inline-flex-center gap-0.5 h-5 ml-1
                  pl-0.5 pr-1.5 align-top rounded-full hover:bg-tone-200 color-muted js-component-tooltip-anchor">
                  <?php svg('arrow-right-s-line', 'queue-row-chevron size-4 group-aria-[expanded=true]:rotate-90'); ?>
                  <span class="queue-row-flags-count text-xs tabular-nums">+<?= $flags_count; ?></span>
                </span>
              </button>
              <?php
            },
          ]); ?>
        <?php else: ?>
          <p class="queue-row-changes text-base font-normal leading-5 text-pretty color-default">
            <?= e($changes); ?><?php if ($context !== ''): ?>.
              <span class="queue-row-context color-muted"><?= e($context); ?></span>
            <?php endif; ?>
          </p>
        <?php endif; ?>
        <?php if ($item['flags'] !== []): ?>
          <ul <?php if ($has_flags_toggle): ?>id="<?= e($flags_id); ?>" hidden<?php endif; ?>
            class="queue-row-flags my-1 pl-8 leading-5 list-[square] color-default border-l border-tone-300"
            role="list">
            <?php foreach ($item['flags'] as $flag): ?>
              <li><?= e($flag); ?></li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
        <?php if ($consult_label !== '' && $item['doctor'] !== ''): ?>
          <?php // Phones: who reviewed the plan, above the consultation footer. ?>
          <p class="queue-row-reviewer mt-2 text-xs color-muted truncate @3xl:hidden">
            Reviewed by <?= e($item['doctor']); ?>
          </p>
        <?php elseif ($shows_doctor && $item['doctor'] !== ''): ?>
          <?php // Phones: claiming doctor under the concern; desktop uses the doctor slot before the action. ?>
          <p class="queue-row-doctor-line mt-0.5 text-xs color-muted truncate @3xl:hidden">
            <span class="sr-only">Doctor: </span><?= e($item['doctor']); ?>
          </p>
        <?php endif; ?>
      <?php else: ?>
        <p class="queue-row-changes font-medium text-base text-pretty color-strong"><?= e($item['changes']); ?></p>
        <p class="queue-row-duration mt-0.5 text-xs color-muted"><?= e($item['duration']); ?></p>
        <?php if ($item['flags'] !== []): ?>
          <div class="queue-row-flags flex flex-wrap gap-1 mt-2">
            <?php foreach ($item['flags'] as $flag): ?>
              <?php component('badge', ['label' => $flag, 'tone' => 'attention']); ?>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      <?php endif; ?>
    </div>
    <?php if (!($datatable ?? false)): ?>
      <div class="queue-row-status min-w-0 @3xl:w-36 @3xl:shrink-0">
        <div class="queue-row-badges flex flex-wrap gap-1">
          <?php component('badge', $item['status']); ?>
          <?php if ($record['replied']): ?>
            <?php component('badge', ['label' => 'Client Replied', 'tone' => 'info', 'variant' => 'solid']); ?>
          <?php endif; ?>
          <?php if ($renewal !== ''): ?>
            <?php component('badge', ['label' => $renewal, 'tone' => 'info']); ?>
          <?php endif; ?>
          <?php if (($item['consult'] ?? '') !== ''): ?>
            <?php component('badge', ['label' => $item['consult'], 'tone' => 'attention']); ?>
          <?php endif; ?>
        </div>
        <p class="queue-row-label mt-2 text-xs color-muted"><?= e($item['date_label']); ?></p>
        <p class="queue-row-date mt-1 text-xs font-medium tabular-nums color-strong">
          <?= e($item['date_value']); ?>
        </p>
        <?php if ($item['date_hint'] !== ''): ?>
          <p class="queue-row-hint mt-1 text-xs color-muted"><?= e($item['date_hint']); ?></p>
        <?php endif; ?>
      </div>
    <?php endif; ?>
    <div class="queue-row-actions flex flex-wrap items-center gap-3 @3xl:justify-end @3xl:shrink-0
      <?= ($datatable ?? false) ? 'justify-end @3xl:flex-nowrap' : '@3xl:w-60'; ?>
      <?= ($datatable ?? false) ? 'mt-1.5 pt-2 border-t border-tone-200 @3xl:mt-0 @3xl:pt-0 @3xl:border-t-0' : ''; ?>">
      <?php // Phones: age or pending consultation on the left; mr-auto pushes Release and the action to the end. ?>
      <?php if ($consult_label !== ''): ?>
        <p class="queue-row-consult mr-auto text-base font-medium color-warning @3xl:hidden">
          <?= e($consult_label); ?>
        </p>
      <?php endif; ?>
      <?php if ($shows_age): ?>
        <div class="queue-row-age <?= ($datatable ?? false) ? 'mr-auto @3xl:mr-0' : ''; ?>">
          <?php component('dashboard/queue-age', [
            'age'        => $age_label,
            'heat_level' => $age_heat,
            'inline'     => true,
          ]); ?>
        </div>
      <?php endif; ?>
      <?php // Unclaimed rows skip the doctor slot, so the age sits beside Claim. ?>
      <?php if ($shows_doctor && $item['doctor'] !== ''): ?>
        <span class="queue-row-doctor hidden justify-end w-28 shrink-0 text-xs color-muted @3xl:flex"
          title="<?= e($item['doctor']); ?>">
          <span class="queue-row-doctor-name truncate"><span class="sr-only">Doctor: </span><?= e($item['doctor']); ?></span>
        </span>
      <?php endif; ?>
      <?php if ($datatable ?? false): ?>
        <?php if ($shows_release): ?>
          <?php // Fixed slot before the action, so the age, Release and action columns stay aligned. ?>
          <div class="queue-row-release-slot hidden justify-end w-8 shrink-0 @3xl:flex">
            <?php if ($item['can_release']): ?>
              <?php component('tooltip', [
                'id'              => $release_id . '-tooltip',
                'label'           => 'Release',
                'text'            => 'Release',
                'trigger_content' => static function () use ($release_id, $name): void {
                  component('button', [
                    'label'         => 'Release',
                    'element'       => 'button',
                    'size'          => 'small',
                    'variant'       => 'icon-only',
                    'icon'          => 'close-line',
                    'color'         => 'ghost',
                    'aria_label'    => 'Release assessment for ' . $name,
                    'aria_controls' => $release_id,
                    'js_hook'       => 'js-component-modal-open',
                  ]);
                },
              ]); ?>
            <?php endif; ?>
          </div>
        <?php endif; ?>
        <?php if ($shows_release && $item['can_release']): ?>
          <?php // Phones: Release as a text link beside the action; the X slot above is desktop only. ?>
          <button type="button" aria-controls="<?= e($release_id); ?>"
            aria-label="<?= e('Release assessment for ' . $name); ?>"
            class="queue-row-release link text-base font-medium @3xl:hidden js-component-modal-open">
            Release
          </button>
        <?php endif; ?>
        <?php // Fixed slot: Claim, Review and View differ in width; keeps the age and doctor columns aligned. ?>
        <?php // With Release, the slot fits the action so the X sits beside it at the row end. ?>
        <div class="queue-row-action-slot flex justify-end <?= $shows_release ? 'w-auto' : 'w-20'; ?> shrink-0">
          <?php component('dashboard/queue-action', $action); ?>
        </div>
      <?php else: ?>
        <?php component('dashboard/queue-action', $action); ?>
      <?php endif; ?>
    </div>
    <?php if ($datatable ?? false): ?>
      </div>
    <?php endif; ?>
  </div>
  <?php if ($shows_release): ?>
    <?php component('dashboard/assessment-release', [
      'id'         => $release_id,
      'item'       => $item,
      'token'      => $token,
      'action_url' => $action_url,
    ]); ?>
  <?php endif; ?>
</li>
