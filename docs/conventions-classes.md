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
