<?php

if (!function_exists('flow_doc_diagrams')) {
  /**
   * Reads the ```mermaid blocks from a Markdown file in docs/, so flow pages render the diagrams
   * the docs already hold instead of a copy.
   * Returns a list of ['title' => nearest heading above the block, 'source' => diagram text].
   */
  function flow_doc_diagrams(string $doc_file): array
  {
    $doc_path = __DIR__ . '/../docs/' . basename($doc_file);
    if (!is_file($doc_path)) {
      return [];
    }

    $lines    = preg_split('/\R/', (string) file_get_contents($doc_path));
    $diagrams = [];
    $heading  = '';
    $source   = null;

    foreach ($lines as $line) {
      if ($source !== null) {
        if (trim($line) === '```') {
          $diagrams[] = ['title' => $heading, 'source' => implode("\n", $source)];
          $source     = null;
          continue;
        }

        $source[] = $line;
        continue;
      }

      if (trim($line) === '```mermaid') {
        $source = [];
        continue;
      }

      if (preg_match('/^#{1,6}\s+(.+)$/', $line, $match) === 1) {
        $heading = trim($match[1]);
      }
    }

    return $diagrams;
  }
}

if (!function_exists('flow_diagram_links')) {
  /**
   * Adds Mermaid click lines that open demo screens from diagram nodes, and marks those nodes as linked.
   * $links maps node id => router path with optional query, e.g. 'dashboard/assessments/?view=open'.
   * Only nodes defined in the diagram get a link, so one map can serve several diagrams.
   */
  function flow_diagram_links(string $source, array $links): string
  {
    $lines  = [];
    $linked = [];
    // Drop node and edge label text, so a lowercase word in a label is not read as a node id.
    $ids_only = preg_replace(['/\[[^\]]*\]|\([^)]*\)|\{[^}]*\}/', '/\|[^|]*\|/'], ' ', $source);

    foreach ($links as $node_id => $path) {
      // A node id stands alone: after line start, a space or an arrow, and before a space or arrow.
      if (preg_match('/(^|[\s>])' . preg_quote($node_id, '/') . '(?=[\s\-\.]|$)/m', $ids_only) !== 1) {
        continue;
      }

      $lines[]  = '  click ' . $node_id . ' "' . asset_url($path) . '"';
      $linked[] = $node_id;
    }

    if ($linked === []) {
      return $source;
    }

    $lines[] = '  classDef linked fill:#eff6ff,stroke:#1e40af,color:#1e3a8a,cursor:pointer';
    $lines[] = '  class ' . implode(',', $linked) . ' linked';

    return $source . "\n" . implode("\n", $lines);
  }
}
