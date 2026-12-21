<?php

/**
 * Helper: Finder
 * Purpose: The app-wide search behind the toolbar finder (views/components/app/finder.php) and the Search page
 *          (/dashboard/search/). One place for what each record type matches on, so the list pages and the finder
 *          return the same records for the same search.
 * Structure: finder_types() (types in display order), finder_text_*() (searchable text per type, also used by the
 *            list pages), finder_matches(), finder_records() (result rows per type, read-only, built once per
 *            request), finder_search(), finder_counts(), finder_exact(), finder_prefix_type(), finder_query().
 * Data: a result row is type, id, title, meta (list of strings), badge (badge config or []), href, text
 *       (searchable text). Records load read-only from the same session states as their pages.
 */

require_once __DIR__ . '/staff.php';

// Types in display order. list: the type's list page, which filters by ?q=; prefix: record ID prefix ('' for none).
function finder_types(): array
{
  return [
    'clients'     => [
      'label'       => 'Clients',
      'one'         => 'client',
      'many'        => 'clients',
      'list'        => 'dashboard/clients/',
      'prefix'      => 'CL-',
      'placeholder' => 'Search name, ID, email or phone',
    ],
    'assessments' => [
      'label'       => 'Assessments',
      'one'         => 'assessment',
      'many'        => 'assessments',
      'list'        => 'dashboard/assessments/',
      'prefix'      => 'AS-',
      'placeholder' => 'Search name or ID',
    ],
    'follow_ups'  => [
      'label'       => 'Follow-ups',
      'one'         => 'follow-up',
      'many'        => 'follow-ups',
      'list'        => 'dashboard/follow-ups/',
      'prefix'      => 'FU-',
      'placeholder' => 'Search name or ID',
    ],
    'staff'       => [
      'label'       => 'Staff',
      'one'         => 'staff member',
      'many'        => 'staff',
      'list'        => 'dashboard/staff/',
      'prefix'      => '',
      'placeholder' => 'Search name, email or role',
    ],
    'orders'      => [
      'label'       => 'Orders',
      'one'         => 'order',
      'many'        => 'orders',
      'list'        => 'dashboard/orders/',
      'prefix'      => 'OD-',
      'placeholder' => 'Search order ID or client',
    ],
    'products'    => [
      'label'       => 'Products',
      'one'         => 'product',
      'many'        => 'products',
      'list'        => 'dashboard/products/',
      'prefix'      => 'PR-',
      'placeholder' => 'Search name or SKU',
    ],
    'treatments'  => [
      'label'       => 'Treatments',
      'one'         => 'treatment',
      'many'        => 'treatments',
      'list'        => 'dashboard/treatments/',
      'prefix'      => 'TRT-',
      'placeholder' => 'Search name or URL slug',
    ],
  ];
}

// The ?q= search text, trimmed and capped like the list pages.
function finder_query(): string
{
  return is_string($_GET['q'] ?? null) ? trim(substr($_GET['q'], 0, 150)) : '';
}

// The type's list page, filtered by the search.
function finder_list_url(string $type, string $query = ''): string
{
  $url = asset_url(finder_types()[$type]['list']);

  return $query === '' ? $url : $url . '?' . http_build_query(['q' => $query]);
}

// The Search page, for every type or one.
function finder_search_url(string $query = '', string $type = ''): string
{
  $params = array_filter(['q' => $query, 'type' => $type], 'strlen');

  return asset_url('dashboard/search/') . ($params === [] ? '' : '?' . http_build_query($params));
}

// "1 client", "3 clients".
function finder_count_label(string $type, int $count): string
{
  $names = finder_types()[$type];

  return $count . ' ' . ($count === 1 ? $names['one'] : $names['many']);
}

function finder_matches(string $text, string $query): bool
{
  return $query === '' || stripos($text, $query) !== false;
}

// Searchable text per type. The list pages and the finder both match on these.
function finder_text_client(array $client): string
{
  return implode(' ', [$client['id'], $client['name'], $client['email'], $client['phone']]);
}

function finder_text_assessment(array $record, string $client_name): string
{
  return implode(' ', [$client_name, $record['id'], $record['client_id']]);
}

function finder_text_follow_up(array $record, string $client_name): string
{
  return implode(' ', [$client_name, $record['id'], $record['client_id'], $record['order_id']]);
}

function finder_text_staff(array $member): string
{
  return implode(' ', array_merge([$member['name'], $member['email']], staff_role_labels($member['roles'])));
}

function finder_text_order(array $order, string $client_name): string
{
  return implode(' ', [$order['id'], $client_name]);
}

function finder_text_product(array $product): string
{
  return implode(' ', [$product['name'], $product['sku']]);
}

function finder_text_treatment(array $treatment): string
{
  return implode(' ', [$treatment['name'], $treatment['slug']]);
}

// Assessments a search covers: every active case, then every decided case (newest first), also those older than
// the Reviewed window. Shared with the Assessments queue search (includes/workflow-list-data.php).
function finder_assessment_pool(array $assessments): array
{
  $decided = array_filter(
    $assessments['records'],
    static fn (array $record): bool => in_array($record['status'], ['reviewed', 'not_suitable'], true),
  );
  usort($decided, static fn (array $a, array $b): int => strcmp($b['decided_on'], $a['decided_on']));

  return array_values(array_column(array_merge($assessments['queue']['all'], $decided), null, 'id'));
}

// Result rows for one type, built once per request.
function finder_records(string $type): array
{
  static $cache = [];

  if (!isset($cache[$type])) {
    $builders     = [
      'clients'     => 'finder_records_clients',
      'assessments' => 'finder_records_assessments',
      'follow_ups'  => 'finder_records_follow_ups',
      'staff'       => 'finder_records_staff',
      'orders'      => 'finder_records_orders',
      'products'    => 'finder_records_products',
      'treatments'  => 'finder_records_treatments',
    ];
    $cache[$type] = isset($builders[$type]) ? $builders[$type]() : [];
  }

  return $cache[$type];
}

function finder_records_clients(): array
{
  $directory = (static fn (): array => require __DIR__ . '/dashboard-clients-state.php')();

  return array_map(static fn (array $client): array => [
    'type'  => 'clients',
    'id'    => $client['id'],
    'title' => $client['name'],
    'meta'  => [$client['id'], $client['phone']],
    'badge' => [],
    'href'  => client_url($client['id']),
    'text'  => finder_text_client($client),
  ], $directory['clients']);
}

function finder_records_assessments(): array
{
  $assessments = (static fn (bool $assessment_read_only): array => require __DIR__ . '/assessments-state.php')(true);
  $statuses    = $assessments['config']['statuses'];

  return array_map(static function (array $record) use ($assessments, $statuses): array {
    $client_name = $assessments['clients'][$record['client_id']]['name'] ?? $record['client_id'];
    $doctor      = doctor_short_name($assessments['doctors'], $record['doctor'] ?? null);
    $status      = $statuses[$record['status']] ?? null;

    return [
      'type'  => 'assessments',
      'id'    => $record['id'],
      'title' => $client_name,
      'meta'  => array_values(array_filter([$record['id'], $doctor])),
      'badge' => $status === null ? [] : ['label' => $status['label'], 'tone' => $status['tone']],
      'href'  => ($assessments['review_url'])($record['id']),
      'text'  => finder_text_assessment($record, $client_name),
    ];
  }, finder_assessment_pool($assessments));
}

// Follow-ups in the queue (open, and completed in the last 14 days), as the queue search lists them. The queue has
// no page per follow-up, so a row opens the queue searched for its ID.
function finder_records_follow_ups(): array
{
  $follow_ups = (static fn (bool $follow_up_read_only): array => require __DIR__ . '/follow-ups-state.php')(true);
  $groups     = [
    'overdue'   => ['label' => 'Overdue', 'tone' => 'negative'],
    'due'       => ['label' => 'Due Today', 'tone' => 'attention'],
    'upcoming'  => ['label' => 'Upcoming', 'tone' => 'info'],
    'completed' => ['label' => 'Completed', 'tone' => 'positive'],
  ];
  $rows       = [];
  foreach ($groups as $group_key => $badge) {
    foreach ($follow_ups['queue'][$group_key] as $record) {
      $client_name = $follow_ups['config']['clients'][$record['client_id']]['name'] ?? $record['client_id'];
      $rows[]      = [
        'type'  => 'follow_ups',
        'id'    => $record['id'],
        'title' => $client_name,
        'meta'  => [$record['id'], $record['order_id'], 'Due ' . follow_up_label_date($record['due'])],
        'badge' => $badge,
        'href'  => finder_list_url('follow_ups', $record['id']),
        'text'  => finder_text_follow_up($record, $client_name),
      ];
    }
  }

  return $rows;
}

function finder_records_staff(): array
{
  $statuses = [
    'active'   => ['label' => 'Active', 'tone' => 'positive'],
    'invited'  => ['label' => 'Invited', 'tone' => 'attention'],
    'disabled' => ['label' => 'Disabled', 'tone' => 'neutral'],
  ];
  $rows     = [];
  foreach (require __DIR__ . '/staff-data.php' as $staff_id => $member) {
    $rows[] = [
      'type'  => 'staff',
      'id'    => (string) $staff_id,
      'title' => $member['name'],
      'meta'  => [implode(', ', staff_role_labels($member['roles'])), $member['email']],
      'badge' => $statuses[$member['status']] ?? [],
      'href'  => asset_url('dashboard/staff-member/') . '?id=' . rawurlencode((string) $staff_id),
      'text'  => finder_text_staff($member),
    ];
  }

  return $rows;
}

function finder_records_orders(): array
{
  $order_state = (static fn (bool $orders_read_only): array => require __DIR__ . '/orders-state.php')(true);

  return array_map(static function (array $order) use ($order_state): array {
    $client_name = $order_state['clients'][$order['client_id']]['name'] ?? $order['client_id'];

    return [
      'type'  => 'orders',
      'id'    => $order['id'],
      'title' => $order['id'],
      'meta'  => [$client_name, 'Placed ' . ($order_state['label_date'])($order['placed'])],
      'badge' => $order_state['delivery_badges'][$order['delivery']] ?? [],
      'href'  => asset_url('dashboard/order/') . '?id=' . rawurlencode($order['id']),
      'text'  => finder_text_order($order, $client_name),
    ];
  }, array_values($order_state['orders']));
}

function finder_records_products(): array
{
  require_once __DIR__ . '/dashboard-products-rules.php';
  $statuses = [
    'Active'   => 'positive',
    'Draft'    => 'neutral',
    'Archived' => 'neutral',
  ];

  return array_map(static fn (array $product): array => [
    'type'  => 'products',
    'id'    => $product['id'],
    'title' => $product['name'],
    'meta'  => array_values(array_filter([$product['sku'], $product['category'] ?? ''])),
    'badge' => ['label' => $product['status'], 'tone' => $statuses[$product['status']] ?? 'neutral'],
    'href'  => asset_url('dashboard/product/') . '?id=' . rawurlencode($product['id']),
    'text'  => finder_text_product($product),
  ], array_values(dashboard_products_live()));
}

function finder_records_treatments(): array
{
  $statuses = [
    'published' => ['label' => 'Published', 'tone' => 'positive'],
    'draft'     => ['label' => 'Draft', 'tone' => 'neutral'],
  ];

  return array_map(static fn (array $treatment): array => [
    'type'  => 'treatments',
    'id'    => $treatment['id'],
    'title' => $treatment['name'],
    'meta'  => [$treatment['type'], $treatment['slug']],
    'badge' => $statuses[$treatment['status']] ?? [],
    'href'  => asset_url('dashboard/treatment-edit/') . '?id=' . rawurlencode($treatment['id']),
    'text'  => finder_text_treatment($treatment),
  ], require __DIR__ . '/dashboard-treatments-data.php');
}

// Matching rows of one type: an exact ID first, then IDs and titles that start with the search, then the rest, each
// in the type's own order (PHP 7 usort is not stable, so rank with array_multisort).
function finder_type_matches(string $type, string $query): array
{
  if ($query === '') {
    return [];
  }

  $rows = array_values(array_filter(
    finder_records($type),
    static fn (array $row): bool => finder_matches($row['text'], $query),
  ));
  if ($rows === []) {
    return [];
  }

  $ranks = array_map(static function (array $row) use ($query): int {
    if (strcasecmp($row['id'], $query) === 0) {
      return 0;
    }

    return stripos($row['id'], $query) === 0 || stripos($row['title'], $query) === 0 ? 1 : 2;
  }, $rows);
  $order = array_keys($rows);
  array_multisort($ranks, SORT_ASC, $order, SORT_ASC, $rows);

  return $rows;
}

// Matches per type, in display order: type => label, total, rows (all matches), list_href (the list page searched).
// $types limits the search to those types.
function finder_search(string $query, array $types = []): array
{
  $results = [];
  foreach (finder_types() as $type => $config) {
    if ($types !== [] && !in_array($type, $types, true)) {
      continue;
    }

    $rows           = finder_type_matches($type, $query);
    $results[$type] = [
      'type'      => $type,
      'label'     => $config['label'],
      'total'     => count($rows),
      'rows'      => $rows,
      'list_href' => finder_list_url($type, $query),
    ];
  }

  return $results;
}

// Match counts for every type except $except, only types with matches: type => count.
function finder_counts(string $query, string $except = ''): array
{
  $types  = array_values(array_diff(array_keys(finder_types()), [$except]));
  $counts = array_map(static fn (array $group): int => $group['total'], finder_search($query, $types));

  return array_filter($counts);
}

// The type whose ID prefix the search starts with (e.g. "OD-" or "od-106" → orders), or ''.
function finder_prefix_type(string $query): string
{
  foreach (finder_types() as $type => $config) {
    if ($config['prefix'] !== '' && stripos($query, $config['prefix']) === 0) {
      return $type;
    }
  }

  return '';
}

// The record page for a search that is one record's exact ID, or ''.
function finder_exact(string $query): string
{
  $type = finder_prefix_type($query);
  if ($type === '') {
    return '';
  }

  foreach (finder_records($type) as $row) {
    if (strcasecmp($row['id'], $query) === 0) {
      return $row['href'];
    }
  }

  return '';
}
