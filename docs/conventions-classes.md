# Class Conventions

Read before writing or editing markup. Apply to new or requested markup only; do not rename or reorder
unrelated existing classes.

## Descriptive Class Names

Simplified BEM-inspired, short local names. No strict BEM (`__`, `--`).

### Base Components and Variants
- Name generic UI components by role: `card`, `field`, `modal`.
- Add a variant only for a meaningful distinction. Include base and variant: `card card-summary`.
- Name parts after the base: `card-content`, `card-label`, `card-value`, `card-action`.
  Avoid `summary-content`, `summary-card-content`, `card-summary-content`.

### Entities and Collections
- Entity components use entity names: `patient`, `client-name`, `order-status`.
- Entity-specific card: `card card-client`. `card-*` for structure, `client-*` for entity details.
- Collections by local role/contents: `patients`, `flow-presents`.

### Sections and Nested Components
- Section roots use `section`; parts use `section-header`, `section-banner`, `section-subheader`.
- Nested components start their own scope: a field in a card uses `field-label`, not `card-field-label`.
- Do not repeat page names, filenames, variants, or ancestor chains.
- Avoid standalone `title`, `content`, `image`; use the nearest component prefix.

### Coverage
- Give sections and primary structural elements a descriptive class (wrappers, headers, titles, content,
  images, prices, controls, actions). They may be reused and need no CSS rule.

## Tailwind Class Order

descriptive → position → layout → size → spacing → typography → appearance → behavior/motion →
states → responsive → JS hooks.

- Position: `relative`, `absolute`, inset, z-index.
- Layout: `flex`, `grid`, direction, alignment, gap.
- Size: width, height, min/max, aspect ratio.
- Spacing: margin, padding.
- Typography: alignment, family, size, weight, line height, tracking.
- Appearance: radius, border, background, text color, shadow.
- Behavior/motion: overflow, cursor, transitions, duration, easing.
- Keep related utilities together (`px-5 py-4`, `border border-line`).
- Same order inside state and responsive groups.

## Multiline Class Attributes

Short attributes stay on one line. Long ones:
- Base classes first (descriptive first).
- State variants on their own line (`hover:`, `focus-visible:`, `disabled:`).
- One line per breakpoint: `sm`, `md`, `lg`, `xl`, `2xl`. Combined variants stay on their breakpoint line
  (`md:hover:bg-surface-muted`).
- JS hooks on the final line.
- Indent continuation lines 2 spaces beyond the line containing `class`.

```html
<button
  class="button button-primary flex items-center gap-2 px-4 py-2
    hover:bg-primary-hover
    md:px-5
    js-form-submit"
>
```

## Colors

Use the semantic tokens from `assets/css/foundations.css`; roles and the full map are in
[color-tokens.md](color-tokens.md).

- Surfaces: `bg-surface`, `bg-surface-subtle`, `bg-surface-muted`, `bg-surface-inverse`, `bg-surface-media`,
  `bg-overlay/<n>`.
- Lines: `border-line-subtle`, `border-line`, `border-line-strong`, `border-line-selected`,
  `border-line-inverse` (also `divide-*` and `ring-*`).
- Primary and status: `primary`, `positive`, `warning`, `negative`, each with `-surface`, `-line-subtle`,
  `-line`, `-ink`; primary adds `-hover` and `-pressed`.
- Focus: `outline-focus`, or `outline-focus-inverse` on dark surfaces.
- Text: `color-*` utilities (`color-strong`, `color-primary`, ...).
- Raw `tone-*` only for the exceptions in color-tokens.md (skeletons, tracks, placeholders, illustration).
  No raw `blue/emerald/amber/red`; `pink/orange/violet` are decorative only.

## Radius

Use the role tokens from `assets/css/foundations.css`; roles, values and exceptions are in
[radius-tokens.md](radius-tokens.md).

- `rounded-mark` 2px, `rounded-inset` 4px, `rounded-control` 6px, `rounded-panel` 8px, `rounded-surface` 12px.
- Side and corner variants use the same names: `rounded-t-surface`, `rounded-tl-inset`.
- Pills and circles: `rounded-full`. Nothing goes above 12px; no `rounded-2xl` or `rounded-3xl`.
- No raw `rounded`, `rounded-xs` … `rounded-xl`.
- Nested radius goes one step down: surface → panel → control → inset.

## Spacing

Pick the step by relation, on the 4px scale; the same tier applies vertically and horizontally.
Full guide: `/design` → Spacing & Layout.

| Tier | Step | Use |
|---|---|---|
| Attached | `1` (4px) | Label and value, eyebrow and heading, icon and text in badges and chips |
| Close | `2` (8px) | Heading and description, field label and input, buttons or chips in a row, icon and text |
| Related | `3` (12px) | Compact list rows, media 32–48px and its text, toolbar items |
| Group | `4` (16px) | Form fields, content after a heading block, media 64px+ and its text |
| Block | `6` (24px) | Cards in a grid, heading block and the content below |
| Region | `8`–`10` | Groups within a section, page columns |
| Section | `15`–`20` | `.section` padding only |

- Stacks and rows: `gap` on the parent. `mt-*` only for a one-off; no `mb-*` between siblings; no `space-y-*`.
- The gap between groups is at least one tier larger than the gap inside them.
- Half steps (`0.5`, `1.5`, `2.5`, `3.5`) only for optical alignment inside a component.
- `5` (20px) is for card padding and the container gutter, not for relations.

## Grouping

Full guide: `/design` → Borders & Radius → Layering & Grouping. Group with the weakest signal that works;
move up one step only when the step below does not show which items belong together.

| Step | Signal | Use when | Classes |
|---|---|---|---|
| 1 | Space | Default | Gap inside at least one tier below the gap between (`gap-3` in, `gap-6` between) |
| 2 | Heading | Two or more groups of the same kind of item, scanned by name | `text-sm font-semibold color-strong` |
| 3 | Divider | Groups of equal weight side by side; the gap alone does not split them | See Dividers |
| 4 | Fill | A different kind of content: summary, read-only details, selected item; no action of its own | `p-4 rounded-control border border-line bg-surface-subtle` in a white panel |
| 5 | Border box | A unit that stands alone: own name and action, or repeated in a list or grid | `card` / `p-5 rounded-panel border border-line bg-surface` |

- One signal per boundary: never a divider, a border and a fill on the same edge. A heading may pair with space.
- A box (fill or border) needs two or more items or its own action. Do not box a single line of text.
- At most three boxes deep: page, panel, block. Inside a block, group with space or dividers only.
- Repeated items get the same treatment: all boxed or none.
- Keep 2–7 items in a group; split larger ones with headings or dividers.
- Padding of a box is at least the gap inside it (`p-4` with `gap-3`).
- A group's content shares the left edge with its heading; no indent without a reason.
- Each layer in changes the surface and drops one radius role and one padding tier (surfaces: `/design` →
  Surfaces; radius: [radius-tokens.md](radius-tokens.md)).

## Line Height

- UI text takes its line height from the size (4px grid): xs/sm 16px, base 20px, lg 24px, xl 28px. Add nothing.
- Text that wraps: `leading-normal`; long reading text: `leading-relaxed`; stat values: `leading-tight`.
- No `leading-4`/`leading-5` or `text-sm/4` in views to fit a control; fixed line boxes live in control CSS.
- Tracking comes from the layout; `tracking-wide` only on uppercase `text-xs` labels.

## Dividers

Full guide: `/design` → Dividers. Try spacing first; add a line only when space alone does not show the split.

Pick one density per screen: **compact** (dense dashboard lists, drawers, compact cards), **default** (most
dashboard and account screens, default cards), **comfort** (public pages, short summaries).

| Type | Classes | Compact | Default | Comfort |
|---|---|---|---|---|
| Block | `border-t border-line` on the lower block, `mt-N pt-N` | `4` | `6` | `8` |
| Rows | `divide-y divide-line` on the parent, `py-N` on each row | `2` | `3` | `4` |
| Items in a group | `divide-y divide-dashed divide-line`, `py-N` | `2` | `3` | `4` |
| Columns | `divide-x divide-line` on the parent, `px-N` on each column | `3` | `4` | `6` |
| Inline | `<span aria-hidden="true" class="w-px h-4 bg-line">` in a `gap-N` row | `2` | `3` | `4` |
| Section | `.section border-t border-line` (`py-15 sm:py-20`) | `10` | `15` | `20` |

- Inside a card, a block divider uses the card padding (`p-4` → `mt-4 pt-4`, `p-5` → `mt-5 pt-5`).
- Inline separators: `h-4` next to xs/sm text, `h-5` next to base text.
- Weight: `line` by default, `line-subtle` for dense table rows, `line-inverse` on dark surfaces.
- No `gap` together with `divide-*`; no row border against a bordered card edge; no empty elements as lines
  (except labelled and inline separators); 2px lines only for selected states.

