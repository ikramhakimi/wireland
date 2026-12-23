# Design Reference (`/design`)

The `/design` page is the source of truth for foundations and components. Each documented component has one
demo file that shows its supported sizes, variants, and states, plus guidance on when to use it.

## Map

| What | Where |
|---|---|
| Section order, sidebar groups, file names | `includes/design-sections.php` |
| One section's data and demo markup | `views/components/design/sections/<file>.php` |
| Section header (title, guidance, sources) | `views/components/design/section-header.php` |
| Sidebar (reads the registry) | `views/components/design/sidebar.php` |
| Page (loops the registry) | `views/pages/design.php` |

Section files are named after the component they document: `components/badge.php` →
`design/sections/badge.php`. Foundations use their topic name (`colors`, `font-size`, `spacing`).

## Using the reference for new UI

| Component | Read first |
|---|---|
| Button | `views/components/design/sections/button.php` (`$button_sizes`, `$button_colors`) |
| Dashboard Header | `views/components/design/sections/dashboard-header.php` (`component('dashboard/header', ...)`) |
| Card | `views/components/design/sections/card.php` (`component('card', ...)`). `size`: `default` (24px padding), `medium` (20px, dashboard form sections), `compact` (16px, dense dashboard columns). |
| Dashboard Queue Row | [Queue components](queue-components.md) and the Queue Row demo in `queue-row.php` (`dashboard/queue-list`, `dashboard/queue-sections`, `dashboard/follow-up-row`) |
| Form Field | `views/components/design/sections/field.php` (`component('forms/field', ...)`) |
| Form Section | `views/components/design/sections/form-section.php` (`component('forms/form-section', ...)`). Heading 1/3, fields 2/3 from `lg`; group sections in one card with `form-sections divide-y divide-line`. |
| Description List | `views/components/design/sections/facts.php` (`component('facts', ...)`). Rows default to `text-sm`; pass `text_size => 'inherit'` to follow the parent. |
| Headline | `views/components/headline.php` and `views/pages/shop.php` (`component('headline', ...)`) |
| Link | `views/components/design/sections/link.php`. `link` + one variant + one color. Variant: default (underline on hover), `link-underline` (link sits mid-sentence or in legal text, so color alone does not mark it), `link-animated` (marketing pages only), `link-subtle` (repeated on every list row). Color: default primary; `link-neutral` (footer, legal); `link-positive`, `link-warning`, `link-negative` only inside a message of that tone. A prompt line followed by a link ("Already have an account? Log in") keeps `link font-medium`. |
| Product Card / Grid | Demo `card.php` (`component('card-product', ...)`). For the grid, see `shop-grid` in `views/pages/shop.php`. |

1. Start with the relevant index entry. For unlisted components, search `includes/design-sections.php`.
   If there is no demo, check the source and an existing call site.
2. Read the relevant demo header for usage guidance and examples for supported sizes and variants.
3. Build with `component(...)` using only documented options. Do not invent a variant or override its
   typography, padding, radius, or colors.
   For colors, use the semantic tokens in [color-tokens.md](color-tokens.md), not raw palette shades.
   For corners, use the radius roles in [radius-tokens.md](radius-tokens.md) (`rounded-control`, `rounded-panel`,
   ...), not `rounded-md`/`rounded-lg`. 12px (`rounded-surface`) is the largest radius.
   For spacing and line height, follow the tiers in Spacing & Layout and the rules in Line Height
   (summary in [conventions-classes.md](conventions-classes.md)).
4. If a pattern is missing, propose the smallest extension before implementing it (see AGENTS.md).

Items with `'target' => null` in the registry are not documented yet: Shadows, Motion, Sidebar, Header,
Toasts, Forms & Validation, Data Tables, Dashboard Summary. Ask before inventing a pattern for these.

## Updating a section

When a component's API, variants, or behavior change, update its section file in the same change.
Update an index entry in the same change if its file path, search term, or example location changes.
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

?>
<section id="design-badges" aria-labelledby="design-badges-title" class="section border-t border-line">
  <?php component('components/design/section-header', [
    'id'          => 'design-badges',
    'title'       => 'Badges',
    'description' => 'Use badges for short category or status labels.',
    'sources'     => ['views/components/badge.php'],
  ]); ?>
  <div class="section-content grid gap-10 mt-6 text-sm leading-relaxed">
    <div class="section-demo p-10 text-base rounded-md border border-line bg-surface-muted">
      <h3 class="section-demo-title -ml-5 -mt-5 mb-10 text-title-sm font-semibold color-strong">Outline</h3>
      <!-- demo -->
    </div>
  </div>
</section>
```

- The section `id` must match the registry `target`; the header `id` builds `<id>-title` for `aria-labelledby`.
- `section-header` data: `id`, `title`, `description` (plain text), `sources` (paths, shown as code),
  optional `source_note` (plain text before the sources, such as "Tailwind utilities").
- Keep `.section`, `.section-content`, and `.section-demo` as static markup, with the classes shown above.

## Known inconsistencies

Some sections still use their original header markup instead of `section-header`, because their
classes differ (`color-muted` sources, `·` separators, or `<code>` in the description): input-group,
input-group-text, stepper, file-upload, toggle-collapse, dashboard-header, modal, drawer, dropdown,
tooltip, marquee. Use `section-header` for new sections; do not copy these headers.
