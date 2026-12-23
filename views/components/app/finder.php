<?php

/**
 * Component: App finder
 * Purpose: The toolbar search on every app page. Without a scope it searches every record type on the Search page;
 *          on a list page it filters that list, and its suggestions still cover every type.
 * Structure: form[role=search] (GET, q) with the small finder input group, a listbox panel for live suggestions
 *            (filled by assets/js/app-finder.js from the Search page's suggestions) and a polite status line.
 *            Without JS the form submits as a plain search.
 * Data: id (input id), action (form target), label (input label, visually hidden), placeholder, value,
 *       scope (finder type key from includes/finder.php, '' for every type), suggest_url (Search page URL),
 *       class (extra classes for the form, e.g. spacing in the toolbar).
 */
$id          = $id ?? 'app-finder';
$action      = $action ?? '';
$label       = $label ?? 'Search';
$placeholder = $placeholder ?? '';
$value       = $value ?? '';
$scope       = $scope ?? '';
$suggest_url = $suggest_url ?? '';
$class       = $class ?? '';

if ($action === '') {
  return;
}
?>
<form method="get" action="<?= e($action); ?>" role="search"
  <?php if ($suggest_url !== ''): ?>data-suggest-url="<?= e($suggest_url); ?>"<?php endif; ?>
  <?php if ($scope !== ''): ?>data-scope="<?= e($scope); ?>"<?php endif; ?>
  class="app-finder relative <?= e($class); ?> js-component-app-finder">
  <?php component('forms/input-group', [
    'id'           => $id,
    'name'         => 'q',
    'label'        => $label,
    'placeholder'  => $placeholder,
    'value'        => $value,
    'variant'      => 'finder',
    'size'         => 'small',
    'label_hidden' => true,
  ]); ?>
  <div id="<?= e($id); ?>-listbox" role="listbox" aria-label="Suggestions" hidden
    class="app-finder-panel absolute left-1/2 top-full z-30
      w-[min(34rem,calc(100vw-2rem))] max-h-[calc(100dvh-6rem)] mt-2 p-1 -translate-x-1/2
      rounded-panel border border-line bg-surface color-default overflow-y-auto overscroll-contain
      js-component-app-finder-panel"></div>
  <p role="status" class="app-finder-status sr-only js-component-app-finder-status"></p>
</form>
