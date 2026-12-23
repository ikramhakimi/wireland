<?php

/**
 * Component: Preview switcher (prototype only)
 * Purpose: Lets reviewers switch a mockup page between its states without editing URLs.
 * Structure: Floating <details> at the bottom centre; the summary shows the current state and the panel lists
 *            every state as a link to the same page with ?state=. Other query parameters (such as ?id=) stay.
 * Data: group (key in includes/preview-states.php). Render once per page, after the page content.
 */
$group  = $group ?? '';
$config = preview_groups()[$group] ?? null;

if ($config === null || ($config['states'] ?? []) === []) {
  return;
}

$current       = preview_state($group);
$page_path     = strtok($_SERVER['REQUEST_URI'] ?? '/', '?');
$current_label = $config['states'][$current]['label'] ?? '';
// Link to a state, keeping the page's other query parameters (e.g. the record ID).
$state_href    = static function (string $key) use ($group, $page_path): string {
  $others = array_diff_key($_GET, ['state' => true]);
  $state  = preview_query($group, $key);
  $query  = $others === [] ? '' : http_build_query($others);

  if ($query === '') {
    return $page_path . $state;
  }

  return $page_path . ($state === '' ? '?' . $query : $state . '&' . $query);
};
?>
<details class="preview-switcher group fixed bottom-4 left-1/2 z-50 -translate-x-1/2">
  <summary class="preview-switcher-toggle flex items-center gap-2 py-2 pl-3 pr-2.5 text-xs font-medium
    rounded-full bg-surface-inverse-strong shadow-floating ring-1 ring-white/10 color-invert-strong list-none cursor-pointer
    hover:bg-surface-inverse">
    <span class="preview-switcher-dot size-2 rounded-full bg-emerald-400" aria-hidden="true"></span>
    <span class="preview-switcher-label">
      <span class="color-muted">Preview:</span> <?= e($current_label); ?>
    </span>
    <?php svg('arrow-down-s-line', 'size-4 color-muted rotate-180 transition-transform group-open:rotate-0'); ?>
  </summary>
  <div class="preview-switcher-panel absolute bottom-full left-1/2 w-64 max-w-[calc(100vw-2rem)] mb-2 p-1.5
    rounded-surface bg-surface-inverse-strong shadow-overlay ring-1 ring-white/10 -translate-x-1/2">
    <p class="preview-switcher-title px-2.5 pt-1.5 pb-2 text-xs color-muted">
      Prototype · <?= e($config['title'] ?? 'Page state'); ?>
    </p>
    <ul class="preview-switcher-list grid gap-0.5" role="list">
      <?php foreach ($config['states'] as $key => $state): ?>
        <?php $is_current = $key === $current; ?>
        <li class="preview-switcher-item">
          <a href="<?= e($state_href($key)); ?>"
            class="preview-switcher-link flex items-center justify-between gap-3 px-2.5 py-2 rounded-surface
              <?= $is_current ? 'bg-white/10' : 'hover:bg-white/5'; ?>"
            <?= $is_current ? 'aria-current="page"' : ''; ?>>
            <span class="preview-switcher-text">
              <span class="block text-sm font-medium color-invert-strong"><?= e($state['label']); ?></span>
              <?php if (($state['text'] ?? '') !== ''): ?>
                <span class="block text-xs color-muted"><?= e($state['text']); ?></span>
              <?php endif; ?>
            </span>
            <?php if ($is_current): ?>
              <?php svg('checkbox-circle-line', 'size-4 shrink-0 text-emerald-400'); ?>
            <?php endif; ?>
          </a>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</details>
