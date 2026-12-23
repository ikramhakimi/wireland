# Design Reference (`/design`)

The `/design` page is the source of truth for foundations and components. Each documented component has one
demo file that shows its supported sizes, variants, and states, plus guidance on when to use it.

For building UI, start with [DESIGN.md](../DESIGN.md), the compact summary of tokens and component options.
This file covers how `/design` is structured and how to maintain it.

## Map

| What | Where |
|---|---|
| Section order, sidebar groups, file names | `includes/design-sections.php` |
| One section's data and demo markup | `views/components/design/sections/<file>.php` |
| Section header (group, title, guidance, sources) | `views/components/design/section-header.php` |
| Do and Don't lists | `views/components/design/guide-rules.php` |
| Mobile drawer, scrollspy, demo anchors | `assets/js/design.js` |
| Sidebar (reads the registry) | `views/components/design/sidebar.php` |
| Page (loops the registry) | `views/pages/design.php` |

Section files are named after the component they document: `components/badge.php` →
`design/sections/badge.php`. Foundations use their topic name (`colors`, `font-size`, `spacing`).

## Undocumented items

Items with `'target' => null` in the registry have no section yet. The current list lives in
[DESIGN.md](../DESIGN.md) under "Not documented yet". When one gets a section, remove it from that list.

## Updating a section

When a component's API, variants, or behavior change, update its section file and its row in
[DESIGN.md](../DESIGN.md) in the same change.
If a section file is renamed, update its `Demo` entry in DESIGN.md too.
Keep demo data in the PHP block at the top of that file; `component()` isolates scope, so a section cannot
read variables from `design.php` or from another section.

## Adding a section

1. Add an entry to the right group in `includes/design-sections.php`:
   `['label' => 'Badges', 'target' => 'design-badges', 'file' => 'badge']`.
   The entry's position sets both the sidebar order and the page order.
2. Create `views/components/design/sections/<file>.php` following this pattern:

```php
<?php

$badge_examples = [
  // demo data
];

$design_badge_rules = [
  'do'   => ['...'],
  'dont' => ['...'],
];

?>
<section id="design-badges" aria-labelledby="design-badges-title"
  class="design-section py-10 border-t border-line scroll-mt-6 js-component-design-section">
  <?php component('components/design/section-header', [
    'id'          => 'design-badges',
    'title'       => 'Badges',
    'description' => 'Use badges for short category or status labels. Set `tone` for meaning.',
    'sources'     => ['views/components/badge.php'],
  ]); ?>
  <div class="section-content grid gap-8 mt-8">
    <div class="section-demo grid gap-6 p-8 rounded-control border border-line bg-surface js-component-design-demo">
      <h3 class="section-demo-title text-xl font-semibold color-strong">Outline</h3>
      <!-- demo blocks: direct children, no mt-* or mb-* -->
    </div>
    <div class="section-demo grid gap-6 p-8 rounded-control border border-line bg-surface js-component-design-demo">
      <h3 class="section-demo-title text-xl font-semibold color-strong">Do &amp; Don&rsquo;t</h3>
      <?php component('components/design/guide-rules', $design_badge_rules); ?>
    </div>
  </div>
</section>
```

- The section `id` must match the registry `target`; the header `id` builds `<id>-title` for `aria-labelledby`.
- `section-header` data: `id`, `title`, `description` (plain text; `` `backticks` `` render as code), `sources`
  (paths, shown as code), optional `source_note` (plain text before the sources, such as "Tailwind utilities").
  The group eyebrow comes from the registry, so it needs no data.
- Keep `.design-section`, `.section-content`, and `.section-demo` as static markup, with the classes shown above.

## Section anatomy

Every section uses the same parts, so spacing comes from `gap` on the parent, never from margins between siblings.

| Part | Classes |
|---|---|
| Section | `design-section py-10 border-t border-line scroll-mt-6 js-component-design-section` (not `.section`: its marketing padding is unlayered and cannot be overridden) |
| Content | `section-content grid gap-8 mt-8` |
| Demo box | `section-demo grid gap-6 p-8 rounded-control border border-line bg-surface js-component-design-demo`; use `bg-surface-muted` when the demo shows white surfaces (cards, form sections, queue rows, headers) |
| Demo without a title | Same box without `grid gap-6`, or with its own layout (`flex flex-wrap items-center gap-4`) |
| Demo title | `<h3 class="section-demo-title text-xl font-semibold color-strong">` as the first child |
| Title with description | `<header class="section-demo-header">` with the h3 and `<p class="section-demo-description max-w-3xl mt-2 leading-relaxed color-default">` |
| Note after the demo | `section-demo-note max-w-3xl leading-relaxed color-default` (sentences never use `text-xs`) |
| Body | `<div class="section-demo-body">` only when inline pairs (a sample and its `code`) would otherwise become separate grid items |
| Guidance | Last demo, titled Do &amp; Don&rsquo;t, rendering `components/design/guide-rules` |

`assets/js/design.js` gives each demo an id (`<section id>-<title slug>`) and links its title, so a variant can be
shared by URL. It also marks the visible section in the sidebar with `aria-current="true"`.
