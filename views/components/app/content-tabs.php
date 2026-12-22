<?php

/**
 * Component: App content tabs
 * Purpose: The right-hand region of a fit page ($page_fit): a tabs band that stays put while the cards below
 *          scroll, each tab jumping to its card. assets/js/scroll-tabs.js marks the card in view.
 * Structure: .app-content-tabs (flex column, fills the rest of the row) > .app-content-tabs-bar (h-11 band with
 *            the tabs component in links mode) + .app-content-tabs-body (dotted tone-50 panel that scrolls from lg;
 *            below lg the page scrolls) > .app-content-tabs-list (compact cards, centred at max-w-2xl, with end
 *            space so the last cards can scroll to the top and their tab can become active). With one section
 *            there is nothing to jump to: no bar and no end space.
 * Data: id (anchor prefix: cards are "<id>-<section id>", the tabs "<id>-tabs"), label (tabs aria-label),
 *       sections (list of ['id' => string, 'label' => string, 'card' => card component config]).
 */
$id       = $id ?? 'app-content-card';
$label    = $label ?? '';
$sections = array_values($sections ?? []);

if ($sections === []) {
  return;
}

$has_bar   = count($sections) > 1;
$tab_items = [];
foreach ($sections as $section) {
  $tab_items[$section['id']] = [
    'label' => $section['label'],
    'href'  => '#' . $id . '-' . $section['id'],
  ];
}
$tabs = [
  'id'     => $id . '-tabs',
  'label'  => $label,
  'mode'   => 'links',
  'active' => $sections[0]['id'],
  'items'  => $tab_items,
];
?>
<div class="app-content-tabs flex-1 flex flex-col min-w-0 lg:min-h-0 js-component-scroll-tabs">
  <?php if ($has_bar): ?>
    <div class="app-content-tabs-bar flex items-end h-11 px-5 border-b border-line
      [&_.tabs-list]:shadow-none [&_.tabs-trigger]:font-normal">
      <div class="-mb-px min-w-0">
        <?php component('tabs', $tabs); ?>
      </div>
    </div>
  <?php endif; ?>
  <div class="app-content-tabs-body flex-1 p-5 bg-surface-subtle
    bg-[radial-gradient(circle,var(--color-tone-200)_1px,transparent_1px)] bg-size-[12px_12px]
    lg:min-h-0 lg:overflow-auto
    js-component-scroll-tabs-body">
    <div class="app-content-tabs-list grid gap-4 max-w-2xl mx-auto">
      <?php foreach ($sections as $section): ?>
        <div id="<?= e($id . '-' . $section['id']); ?>" class="scroll-mt-5">
          <?php component('card', $section['card'] + ['size' => 'compact']); ?>
        </div>
      <?php endforeach; ?>
      <?php if ($has_bar): ?>
        <div class="h-130" aria-hidden="true"></div>
      <?php endif; ?>
    </div>
  </div>
</div>
