<?php

/**
 * Component: Alert
 * Purpose: Important information, warnings, confirmations and errors, with an optional next step.
 * Structure: Tinted box with a border (stays visible in forced-colors mode): decorative icon, title, optional text,
 *            optional action button below the text, optional dismiss button at the end.
 *            Without text it is a single-line alert. The link follows the text (or the title) in the tone's link color.
 *            Dismissing hides the alert for this page view only (assets/js/alert.js); nothing is saved.
 * Data: title, text (optional; omit for a single-line alert),
 *       tone ('neutral' | 'info' | 'attention' | 'positive' | 'negative'; default 'info'),
 *       icon (registered SVG name; defaults per tone), action (button component config, optional),
 *       link (['label' => '', 'href' => ''], optional; a secondary reference, use it or action, not both),
 *       dismissible (bool; default false; for information only, keep errors until they are fixed),
 *       role ('' | 'status' | 'alert'; only for alerts that appear after a user action), class (extra classes).
 */
$title       = $title ?? '';
$text        = $text ?? '';
$action      = $action ?? [];
$link        = $link ?? [];
$dismissible = !empty($dismissible);
$class       = $class ?? '';
$role        = in_array($role ?? '', ['status', 'alert'], true) ? $role : '';
$tones       = [
  'neutral' => [
    'box'   => 'border-line-subtle bg-surface-subtle',
    'title' => 'color-strong',
    'icon'  => 'information-line',
    'link'  => 'link link-neutral',
  ],
  'info' => [
    'box'   => 'border-primary-line-subtle bg-primary-surface',
    'title' => 'color-primary',
    'icon'  => 'information-line',
    'link'  => 'link',
  ],
  'attention' => [
    'box'   => 'border-warning-line-subtle bg-warning-surface',
    'title' => 'color-warning',
    'icon'  => 'error-warning-line',
    'link'  => 'link link-warning',
  ],
  'positive' => [
    'box'   => 'border-positive-line-subtle bg-positive-surface',
    'title' => 'color-positive',
    'icon'  => 'checkbox-circle-line',
    'link'  => 'link link-positive',
  ],
  'negative' => [
    'box'   => 'border-negative-line-subtle bg-negative-surface',
    'title' => 'color-negative',
    'icon'  => 'close-line',
    'link'  => 'link link-negative',
  ],
];
$tone     = isset($tones[$tone ?? '']) ? $tone : 'info';
$style    = $tones[$tone];
$icon     = $icon ?? $style['icon'];
$has_link = !empty($link['label']) && !empty($link['href']);

if ($title === '') {
  return;
}
?>
<div class="alert alert-<?= e($tone); ?> flex items-start gap-3 px-5 py-4 rounded-control border <?= $style['box']; ?><?= $class !== '' ? ' ' . e($class) : ''; ?>"
  <?= $role !== '' ? 'role="' . $role . '"' : ''; ?>>
  <?php svg($icon, 'alert-icon size-5 shrink-0 ' . $style['title']); ?>
  <div class="alert-content flex-1 min-w-0">
    <p class="alert-title font-medium <?= $style['title']; ?>">
      <?= e($title); ?>
      <?php if ($has_link && $text === ''): ?>
        <a href="<?= e($link['href']); ?>" class="alert-link <?= $style['link']; ?> link-underline font-medium">
          <?= e($link['label']); ?>
        </a>
      <?php endif; ?>
    </p>
    <?php if ($text !== ''): ?>
      <p class="alert-description mt-1 leading-relaxed text-pretty color-default">
        <?= e($text); ?>
        <?php if ($has_link): ?>
          <a href="<?= e($link['href']); ?>" class="alert-link <?= $style['link']; ?> link-underline font-medium">
            <?= e($link['label']); ?>
          </a>
        <?php endif; ?>
      </p>
    <?php endif; ?>
    <?php if ($action !== []): ?>
      <div class="alert-action mt-4">
        <?php component('button', $action); ?>
      </div>
    <?php endif; ?>
  </div>
  <?php if ($dismissible): ?>
    <button type="button" aria-label="Dismiss alert"
      class="alert-dismiss flex shrink-0 items-center justify-center size-8 -my-1.5 -mr-2 rounded-panel color-strong
        cursor-pointer hover:bg-surface-muted active:bg-tone-200 focus-visible:outline-2 focus-visible:outline-offset-2
        focus-visible:outline-focus js-component-alert-dismiss">
      <?php svg('close-line', 'alert-dismiss-icon size-5'); ?>
    </button>
  <?php endif; ?>
</div>
