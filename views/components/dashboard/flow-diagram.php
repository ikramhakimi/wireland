<?php

/**
 * Component: Dashboard Flow Diagram
 * Purpose: Shows one Mermaid diagram from a flow doc in a card, for walking the team through a flow.
 * Structure: Card with the doc heading as title, then a horizontally scrollable diagram.
 * Data: title (doc heading), description (optional), source (Mermaid text, links already added).
 *       Rendered by assets/js/flow-diagram.js through .js-component-flow-diagram.
 */
$title       = $title ?? '';
$description = $description ?? '';
$source      = $source ?? '';

component('card', [
  'title'       => $title,
  'description' => $description,
  'class'       => 'flow-diagram',
  'content'     => static function () use ($source): void {
    ?>
    <div class="flow-diagram-scroll overflow-x-auto">
      <pre class="flow-diagram-source mermaid w-max mx-auto text-xs color-muted js-component-flow-diagram"><?= e($source); ?></pre>
    </div>
    <?php
  },
]);
