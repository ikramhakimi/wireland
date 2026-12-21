<?php

/**
 * Page: Dashboard search
 * Purpose: Results for the toolbar finder across clients, assessments, follow-ups, staff, orders, products and
 *          treatments, and the finder's live suggestions.
 * Structure: Type tabs in the subtoolbar (All, then one per type, with match counts), then the results
 *            (dashboard/app/finder-results): on All, up to 5 rows per type with a link to that type's tab; on a type
 *            tab, every match with a link to the type's list page (where its filters apply). Empty states for no
 *            search and no matches.
 * Behavior: a search that is one record's exact ID (e.g. OD-10531) opens that record. A search that starts with an
 *           ID prefix (e.g. OD-) opens on that type's tab when it has matches.
 *           ?format=suggest returns only the listbox children for assets/js/app-finder.js (up to 3 rows per type,
 *           the scope type first, then links to filter the scope's list and to every result).
 * Data: includes/finder.php. ?q=<search>, ?type=<all|type key>, ?format=suggest, ?scope=<type key>.
 */

require_once __DIR__ . '/../../../includes/finder.php';

$page_title       = 'Search';
$page_description = 'Search clients, assessments, follow-ups, staff, orders, products and treatments.';
$page_current     = 'search';

$finder_types = finder_types();
$query        = finder_query();
$type_param   = is_string($_GET['type'] ?? null) ? $_GET['type'] : '';
$type         = $type_param === 'all' || isset($finder_types[$type_param]) ? $type_param : '';

// Suggestions for the toolbar finder: listbox children only, no layout.
if (($_GET['format'] ?? '') === 'suggest') {
  $scope   = is_string($_GET['scope'] ?? null) && isset($finder_types[$_GET['scope']]) ? $_GET['scope'] : '';
  $results = $query === '' ? [] : finder_search($query);
  if ($scope !== '' && isset($results[$scope])) {
    $results = [$scope => $results[$scope]] + $results;
  }
  // Footer links only when something matches: filter the scope's list, then every result.
  $footer = [];
  if (array_sum(array_column($results, 'total')) > 0) {
    if ($scope !== '') {
      $footer[] = [
        'label' => 'Filter ' . $finder_types[$scope]['label'] . ' by “' . $query . '”',
        'href'  => finder_list_url($scope, $query),
      ];
    }
    $footer[] = ['label' => 'See all results for “' . $query . '”', 'href' => finder_search_url($query, 'all')];
  }

  header('Content-Type: text/html; charset=utf-8');
  header('Cache-Control: no-store');
  if ($query !== '') {
    component('app/finder-results', [
      'mode'      => 'listbox',
      'id_prefix' => 'app-finder',
      'groups'    => array_map(
        static fn (array $group): array => ['rows' => array_slice($group['rows'], 0, 3)] + $group,
        array_values($results),
      ),
      'footer'    => $footer,
      'empty'     => 'No matches for “' . $query . '”.',
    ]);
  }
  exit;
}

// An exact record ID opens the record.
$exact_href = $type === '' && $query !== '' ? finder_exact($query) : '';
if ($exact_href !== '') {
  header('Location: ' . $exact_href, true, 302);
  exit;
}

$results     = $query === '' ? [] : finder_search($query);
$total       = array_sum(array_column($results, 'total'));
$prefix_type = finder_prefix_type($query);
if ($type === '') {
  $type = $prefix_type !== '' && ($results[$prefix_type]['total'] ?? 0) > 0 ? $prefix_type : 'all';
}

// The finder keeps the search; with no scope it searches every type again.
$page_finder = ['value' => $query];

// Type tabs: All, then every type with its match count, so an empty type is visible as 0.
if ($query !== '') {
  $page_tabs = [
    'id'            => 'search-types',
    'label'         => 'Result types',
    'mode'          => 'links',
    'active'        => $type,
    'count_variant' => 'plain',
    'items'         => ['all' => ['label' => 'All', 'href' => finder_search_url($query, 'all'), 'count' => $total]],
  ];
  foreach ($results as $type_key => $group) {
    $page_tabs['items'][$type_key] = [
      'label' => $group['label'],
      'href'  => finder_search_url($query, $type_key),
      'count' => $group['total'],
    ];
  }
}

// All: the first rows of each type, linking to the type's tab. One type: every row, linking to its list page.
$groups = [];
foreach ($results as $type_key => $group) {
  if ($type === 'all') {
    $groups[] = [
      'rows'       => array_slice($group['rows'], 0, 5),
      'more_href'  => $group['total'] > 5 ? finder_search_url($query, $type_key) : '',
      'more_label' => 'View all ' . finder_count_label($type_key, $group['total']),
    ] + $group;
  } elseif ($type === $type_key) {
    $groups[] = [
      'more_href'  => $group['list_href'],
      'more_label' => 'Open in ' . $group['label'],
    ] + $group;
  }
}
$type_label = $type === 'all' ? '' : $finder_types[$type]['many'];

$empty = [];
if ($query === '') {
  $empty = [
    'id'    => 'search-empty-title',
    'icon'  => 'search-line',
    'title' => 'Search Records',
    'text'  => 'Find clients, assessments, follow-ups, staff, orders, products and treatments by name or ID.',
  ];
} elseif (array_sum(array_column($groups, 'total')) === 0) {
  $empty = [
    'id'    => 'search-empty-title',
    'icon'  => 'search-line',
    'title' => $type_label === ''
      ? 'No results for “' . $query . '”'
      : 'No ' . $type_label . ' match “' . $query . '”',
    'text'  => 'Check the spelling, or search by ID, email or phone.',
  ];
}

?>
<div class="search max-w-3xl mx-auto">
  <?php if ($empty !== []): ?>
    <?php component('empty-state', $empty); ?>
  <?php else: ?>
    <?php component('app/finder-results', ['groups' => $groups, 'id_prefix' => 'search']); ?>
  <?php endif; ?>
</div>
