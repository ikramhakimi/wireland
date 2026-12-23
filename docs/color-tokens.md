# Color Tokens

Semantic color tokens sit on top of the raw palettes (`tone-*`, `blue-*`, `emerald-*`, `amber-*`, `red-*`).
Markup and component CSS use the token names, so a palette or shade change happens in one place:
`assets/css/foundations.css`.

Tokens are defined in `@theme` as `--color-<name>`, so Tailwind generates `bg-<name>`, `border-<name>`,
`divide-<name>`, `ring-<name>`, `outline-<name>`, `fill-<name>` and `stroke-<name>`.

Text color keeps the existing `color-*` utilities (`color-strong`, `color-primary`, `color-positive`, ...).
They now read from the tokens below.

Out of scope: dark mode, `prototypes/`.

---

## Naming

Names describe the role, not the place. `tone-100` is the dashboard page and also the consumer card, so
`surface-muted` fits both; `page` or `card` would fit neither.

| Suffix           | Role                                      |
|------------------|-------------------------------------------|
| `surface`        | Background of an area                     |
| `line`           | Border, divider, ring                     |
| `-subtle`        | One step lighter than the default         |
| `-strong`        | One step darker than the default          |
| `-inverse`       | Used on a dark surface                    |
| `-ink`           | Text and icons in that color              |
| `-hover`         | Hover state of a solid fill               |
| `-pressed`       | Active (pressed) state of a solid fill    |
| (no suffix)      | Solid fill (primary button, solid badge)  |

---

## Neutral

| Token             | Value            | Role                                                        |
|-------------------|------------------|-------------------------------------------------------------|
| `surface`         | `white`          | Consumer page; dashboard panels, cards, forms, tables       |
| `surface-subtle`  | `tone-50`        | Read-only fields, upload areas, nested blocks in a panel    |
| `surface-muted`   | `tone-100`       | Dashboard page; consumer cards and sections; hover rows     |
| `surface-inverse` | `tone-800`       | Dark sections, dark buttons, tooltips, sent chat bubbles    |
| `surface-inverse-strong` | `tone-900` | Darker controls: app mark, dark CTAs, inverse demo panels |
| `surface-media`   | `tone-950`       | Video and image frames before media loads                   |
| `overlay`         | `tone-950` / 50% | Modal and drawer backdrops (`bg-overlay/50`)                |
| `line-subtle`     | `tone-100`       | Table row borders and dividers inside dense tables          |
| `line`            | `tone-200`       | Card borders, dividers, section borders                     |
| `line-strong`     | `tone-300`       | Input and control borders                                   |
| `line-inverse`    | `tone-800`       | Borders on dark surfaces, and borders of `surface-inverse`  |
| `selected`        | `tone-900`       | Selected, done and progress states: fill and border         |

---

## Primary (brand, also used for info)

| Token                  | Value      | Role                                          |
|------------------------|------------|-----------------------------------------------|
| `primary`              | `blue-600` | Primary button fill, solid badge, form focus  |
| `primary-hover`        | `blue-700` | Primary button hover                          |
| `primary-pressed`      | `blue-800` | Primary button pressed, link hover            |
| `primary-ink`          | `blue-700` | Text and icons (`color-primary`)              |
| `primary-light`        | `blue-500` | Primary button gradient start, light marks    |
| `primary-dark`         | `blue-900` | Primary button pressed gradient end           |
| `primary-inverse`      | `blue-400` | Focus border and ring on dark surfaces        |
| `primary-surface`      | `blue-50`  | Info alert and badge background, selected bg  |
| `primary-line-subtle`  | `blue-100` | Info alert border                             |
| `primary-line`         | `blue-200` | Info badge border                             |

## Status: positive, warning, negative

Same set for each. `<s>` is `positive` (emerald), `warning` (amber) or `negative` (red).

| Token              | Shade | Role                                         |
|--------------------|-------|----------------------------------------------|
| `<s>`              | 600   | Solid badge, progress bars, status dots      |
| `<s>-ink`          | 700   | Text and icons (`color-positive`, ...)       |
| `<s>-surface`      | 50    | Alert and badge background                   |
| `<s>-line-subtle`  | 100   | Alert border                                 |
| `<s>-line`         | 200   | Badge border, comparison marks               |

## Focus

| Token           | Value       | Role                                      |
|-----------------|-------------|-------------------------------------------|
| `focus`         | `blue-800`  | Focus outline on light surfaces           |
| `focus-inverse` | `white`     | Focus outline on dark surfaces            |

## Chart

| Token     | Value         | Role                                            |
|-----------|---------------|-------------------------------------------------|
| `chart-1` | `tone-800`    | Highlighted series or selected bar              |
| `chart-2` | `tone-400`    | Base series and default bars                    |
| `chart-3` | `blue-600`    | Third series                                    |
| `chart-4` | `amber-500`   | Fourth series                                   |
| `chart-5` | `emerald-600` | Fifth series                                    |

Gridlines use `line`. Pair colors with labels or a legend; do not rely on color alone.

---

## Exceptions (stay raw)

- `pink-*`, `orange-*`, `violet-*`: decorative only.
- Decorative gradients (`from-*`, `via-*`, `to-*`) in hero and promo art.
- `tone-*` fills that are not surfaces or lines: skeletons, progress tracks, avatar and image placeholders,
  illustration parts, `tone-400`–`tone-700` fills. Divider strokes drawn as elements use `bg-line` or
  `bg-line-strong` (see Dividers in `/design`).
- `tone-400`–`tone-700` borders (hover borders, dashed placeholders, borders on dark sections).
- `tone-*` with opacity other than `tone-950` (`bg-tone-800/50` labels on media); `tone-950/<n>` is `overlay`.
- Gradient stops in `tone-*` (dark button gradient).
- Preview tools on dark chrome (`preview-switcher`): `emerald-400` status dot and icon.
- Opacity tints of white and black on media (`bg-white/10`, `ring-white/20`, `bg-black/15`).
- `text-white`: out of scope; text keeps its current utilities.

---

## Migration map

Applies to every variant prefix (`hover:`, `focus-visible:`, `checked:`, `group-hover:`, ...) and opacity
suffix (`/50`).

### Neutral

| From                                   | To                        |
|----------------------------------------|---------------------------|
| `bg-white`                             | `bg-surface`              |
| `bg-tone-50`                           | `bg-surface-subtle`       |
| `bg-tone-100`                          | `bg-surface-muted`        |
| `bg-tone-800`                          | `bg-surface-inverse`      |
| `bg-tone-900` (dark control)           | `bg-surface-inverse-strong` |
| `bg-tone-900` (selected, done, progress) | `bg-selected`           |
| `bg-tone-950` (media frame)            | `bg-surface-media`        |
| `bg-tone-950/<n>` (backdrop)           | `bg-overlay/<n>`          |
| `border-tone-100`, `divide-tone-100`   | `border-line-subtle`, ... |
| `border-tone-200`, `divide-tone-200`, `ring-tone-200` | `border-line`, ... |
| `border-tone-300`, `divide-tone-300`, `ring-tone-300` | `border-line-strong`, ... |
| `border-tone-800`                      | `border-line-inverse`     |
| `border-tone-900`                      | `border-selected`         |

`bg-tone-900` is judged per use: selected, done and progress states use `selected`, everything else uses
`surface-inverse-strong`. Unclear cases keep `tone-*` and go in the list at the end of this file.

### Primary and status

| From                        | To                              |
|-----------------------------|---------------------------------|
| `*-blue-600`                | `*-primary`                     |
| `bg-blue-700` (hover)       | `bg-primary-hover`              |
| `bg-blue-800` (pressed)     | `bg-primary-pressed`            |
| `text-blue-700`             | `color-primary`                 |
| `text-blue-600`             | see D1                          |
| `bg-blue-50`                | `bg-primary-surface`            |
| `border-blue-100`           | `border-primary-line-subtle`    |
| `border-blue-200`           | `border-primary-line`           |
| `ring-blue-600/<n>`         | `ring-primary/<n>`              |
| `*-blue-500`                | `*-primary-light`               |
| `*-blue-400` (on dark)      | `*-primary-inverse`             |
| `to-blue-900`               | `to-primary-dark`               |
| `bg-<status>-100`           | `bg-<s>-surface`                |
| `bg-<status>-200` (marks)   | `bg-<s>-line`                   |
| `text-<hue>-500/600/700`    | `color-<s>` (D1)                |
| same pattern for emerald → `positive`, amber → `warning`, red → `negative` | |

Off-scale shades (`blue-400`, `blue-500`, `amber-400`, `emerald-400`, ...): map to the nearest role if the
visual change is invisible; otherwise keep and list below.

### Focus

| From                                                        | To                     |
|-------------------------------------------------------------|------------------------|
| `outline-blue-800`, `outline-tone-950`, `outline-tone-900`, | `outline-focus`        |
| `outline-tone-800`, `outline-blue-700`, `outline-blue-600`, |                        |
| `outline-tone-700` (focus states)                           |                        |
| `outline-amber-800`, `outline-tone-600` (focus states)      |                        |
| `outline-white` (focus on dark)                             | `outline-focus-inverse`|

---

## Decisions

Decided 2026-12-23: D1, D2 and D3 approved as proposed.

- **D1. Status text shade.** Badges use 600 text on a 50 background. Amber 600 on amber 50 is about 3.1:1
  and emerald 600 on emerald 50 about 3.5:1, both under the 4.5:1 AA minimum for small text. Proposal: all
  status text uses `-ink` (700). Small visual change: badge text one shade darker.
- **D2. Focus color.** Seven focus colors today: `blue-800` (61 uses), `tone-950` (33), `tone-900` (16),
  and `tone-800`, `blue-700`, `blue-600`, `tone-700` in button and form CSS. Proposal: one `focus` token,
  `blue-800`. Visual change on every control that used a neutral focus outline.
- **D3. Neutral fills.** `tone-*` fills that are not surfaces or lines stay raw (see Exceptions).

---

## Visual changes from the migration

Everything else maps to the same value it had.

- D1: status text in badges and inline status labels moves from 600 to 700 (`color-*`).
- D2: every focus outline is `blue-800`; neutral focus outlines (zinc 600–950) and blue 600/700 change.
- Underline tabs: the active border moves from zinc 800 to `selected` (zinc 900).
- Queue row "clinic" and "video" icon chips: `amber-100` to `warning-surface` (amber 50), matching "replied".

## Unresolved uses

Kept raw on purpose; revisit if a token is added for the role.

| Where | Class | Why it stays |
|---|---|---|
| `views/components/dashboard/queue-age.php` | `bg-amber-400` (warm bar) | Lighter than `warning` on purpose: warm < late |
| `views/components/timeline.php` | `border-amber-400` (current dot) | No 400 status token |
| `assets/js/flow-diagram.js` | Mermaid hex theme colors | Mermaid needs parseable colors; tokens are oklch |
| `assets/js/present-how-it-work.js`, `assets/js/app.js` | `text-tone-400/500/800` | Text is out of scope; use `color-*` when touched |
| `views/pages/gallery.php`, `views/pages/product-3.php` | `text-tone-300` | Same as above |
| Hover fills on `surface-muted` (13 uses) | `hover:bg-tone-200` | Token candidate: `surface-muted-hover` |
| `views/pages/gallery.php` | `bg-tone-*` swatches | The swatches show the raw scale |
