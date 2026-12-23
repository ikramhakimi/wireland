# Handover: Spacing system and UI line height

Date: 2026-12-23. Status: **done.** S1–S4 approved 2026-12-23; T1–T5 committed on `feat/semantic-color-tokens`.

Goal: one structured way to pick spacing (vertical and horizontal, between text, UI elements and media) and a
base-4 line height for UI text, so components stop hardcoding `leading-*`. Scope: default UI, components and
sections for Public and Dashboard. Out of scope: `prototypes/`.

## What exists now

### Spacing

Tailwind's default spacing unit is 4px (`--spacing: 0.25rem`); the project does not override it. Usage outside
`/design` (top values):

| Utility | Most used |
|---|---|
| `gap` | `3` 198, `2` 183, `4` 128, `1` 76, `5` 41, `6` 34, `1.5` 27, `0.5` 21, `8` 20, `10` 13 |
| `mt` | `1` 114, `2` 91, `6` 79, `4` 79, `3` 76, `5` 70, `10` 57, `8` 55, `0.5` 36 |
| `p` / `px` / `py` | `p-4` 46, `p-5` 42, `px-4` 88, `px-3` 86, `px-5` 59, `py-2` 81, `py-3` 66, `py-4` 58 |

- Every integer step is on the 4px grid. Half steps (`0.5`, `1.5`, `2.5`, `3.5`) are 2px off it: 21 `gap-0.5`,
  27 `gap-1.5`, 36 `mt-0.5`, 12 `py-3.5`, 12 `py-1.5`.
- There is no written rule for which step to use, so the same relation gets different values (a heading and its
  description sit `mt-1`, `mt-2` or `mt-3` apart).
- Media next to text is mostly `gap-3` for 32–48px thumbnails and avatars, and `gap-4` for 64px. Not written down.
- `space-y-*` has 12 uses; everything else uses `gap` or margins.

### Line height

- Size utilities carry a ratio: `text-xs`/`sm`/`base` 1.5, `lg` 1.556, `xl` 1.4, titles 1.25–1.3.
- With the dense scale (base 14px, sm 12px, xs 10px) the line boxes fall off the 4px grid: 14 × 1.5 = 21px,
  12 × 1.5 = 18px, 10 × 1.5 = 15px, 16 × 1.556 = 24.9px, title-sm 20 × 1.3 = 26px.
- Components fix this by hand: 53 fixed `leading-*` (`leading-5` 14, `leading-4` 10, `leading-12` 6,
  `leading-14` 4, `leading-6`/`7`/`8` 12, `leading-[18px]` 1), including `button.css` (`leading-5`, `leading-8`,
  `leading-6`) and `forms.css` (`leading-5`).

## Proposal

### 1. UI line height on the 4px grid (S1)

Make the size utilities default to a base-4 line box, set once in `foundations.css` next to the dense scale.
Reading text opts in to a ratio.

| Size | Font | UI line height (default) | Was |
|---|---|---|---|
| `text-xs` | 10px | 16px | 15px |
| `text-sm` | 12px | 16px | 18px |
| `text-base` | 14px | 20px | 21px |
| `text-lg` | 16px | 24px | 24.9px |
| `text-xl` | 20px | 28px | 28px |
| `text-2xl` | 24px | 32px | 32px |
| `text-3xl` | 30px | 36px | 36px |
| `text-4xl` | 36px | 40px | 40px |
| `text-title-sm` | 20 / 24px | 28 / 32px | 26 / 31.2px |
| `text-title-md` | 28 / 36px | 36 / 44px | 35 / 45px |
| `text-title-lg` | 36 / 44px | 44 / 52px | 45 / 55px |

Reading text (paragraphs of more than two lines) keeps three ratio options:

| Class | Ratio | Use |
|---|---|---|
| `leading-normal` | 1.5 | Default for reading text: descriptions, helper text that wraps, notes |
| `leading-relaxed` | 1.625 | Long reading text: articles, doctor replies, plan notes |
| `leading-tight` | 1.25 | Stat values and display numbers only |

Result: a 14px label in a 40px control is a 20px line box with 10px padding, a 12px badge is 16px with 4px
padding, and fixed `leading-*` can go from components.

### 2. Spacing by relation (S2)

Keep Tailwind's numeric scale; no new tokens. Pick the step by how closely two things relate. The same tiers apply
vertically (`mt`, `gap-y`) and horizontally (`gap-x`, `ml`).

| Tier | Step | px | Vertical | Horizontal |
|---|---|---|---|---|
| Attached | `1` | 4 | Label and value, eyebrow and heading | Icon and text in xs/sm controls (badge, chip) |
| Close | `2` | 8 | Heading and its description; field label and input | Icon and text at base size; buttons in a group; chips in a row |
| Related | `3` | 12 | Rows in a compact list; description and inline actions | Media 32–48px and its text; toolbar items |
| Group | `4` | 16 | Fields in a form; content after a heading block | Media 64px+ and its text; columns in a dense row |
| Block | `6` | 24 | Cards in a grid; heading block and the content below it | Cards in a grid; sidebar and content |
| Region | `8`–`10` | 32–40 | Groups within a page section | Page columns |
| Section | `15`–`20` | 60–80 | `.section` padding only | — |

`5` (20px) stays for card padding (`medium`) and the container gutter; do not use it for relations.

Padding follows the component, not the tiers: card `p-6` / `p-5` / `p-4` by size, controls by their CSS.

#### Media and text

| Media | Gap | Align |
|---|---|---|
| Icon 16–20px | `gap-2` (`gap-1` in xs/sm controls) | `items-center`; `items-start` with `mt-0.5` on the icon if the text wraps |
| Thumbnail or avatar 24px | `gap-2` | `items-center` |
| Thumbnail or avatar 32–48px | `gap-3` | `items-center` for 1–2 lines, `items-start` when the text can be taller than the media |
| Thumbnail or avatar 64px+ | `gap-4` | `items-start` |

#### Mechanics

- Siblings in a stack: `gap` on the parent (`grid gap-*` or `flex flex-col gap-*`), not margins on each child.
- One-off relation inside a block: `mt-*` on the lower element. No `mb-*` for spacing between siblings.
- No `space-y-*`/`space-x-*` in new markup.

### 3. Half steps (S3)

`0.5`, `1.5`, `2.5`, `3.5` are off the 4px grid. Allowed only for optical alignment inside a component (an icon
`mt-0.5` next to wrapping text, a 6px icon gap inside a badge or chip). Never for layout between elements. Existing
uses are not migrated now; they are fixed when touched.

### 4. Where it lives in `/design` (S4)

- **Spacing & Layout** (`spacing.php`): rewrite around the tiers above, with the media table, vertical and
  horizontal examples, the Text Rhythm block (moved from Text Spacing), steps and do & don't.
- **Text Spacing** (`text-spacing.php`): rename to **Line Height**, show the UI line heights and the three reading
  ratios, keep Letter Spacing, steps and do & don't.
- Docs: a Spacing and Line height section in `conventions-classes.md`, and a pointer in `design-reference.md`.

## Decisions to approve

- **S1: UI line height.** Base-4 line heights become the size defaults (table above); reading text adds
  `leading-normal` or `leading-relaxed`. Visual change: single lines move by 1–2px (`text-sm` 18 → 16,
  `text-base` 21 → 20, `text-xs` 15 → 16), and paragraphs without a `leading-*` class get tighter until they
  get one. The alternative is to keep the ratios and write `text-sm/4`, `text-base/5` in each UI element, which
  is the hardcoding this task wants to remove.
- **S2: spacing tiers on the numeric scale**, no named tokens. The alternative is named tokens (`gap-close`,
  `mt-group`, ...) with a migration like radius; more consistent, but it touches about 1,500 classes and the
  numbers are already base-4.
- **S3: half steps** only for optical alignment inside components; no migration now.
- **S4: `/design` structure** as above.

## Tasks after approval

| Task | Scope |
|---|---|
| T1 | `foundations.css`: base-4 line heights for `.app-body`/`.site-body` and title tokens (change notice) |
| T2 | Add `leading-normal` or `leading-relaxed` to paragraphs that wrap: section descriptions, notes, helper text, chat bubbles, card descriptions |
| T3 | Remove fixed `leading-*` that now equal the default (`button.css`, `forms.css`, views); keep the ones that set a control line box on purpose |
| T4 | `/design`: Spacing & Layout and Line Height sections, conventions-classes, design-reference |
| T5 | Verification: `php -l`, curl every page, `php_error.log`, grep for fixed `leading-*` left, list of half steps left |

## Result (2026-12-23)

- T1: base-4 line heights on `.app-body, .site-body` in `foundations.css` (prototypes keep Tailwind's ratios).
- T2: `leading-normal` added to 196 wrapping text elements (and `product-paragraph` in `products.js`), so they
  keep the 1.5 line height they had.
- T3: 11 fixed `leading-*` removed where they equalled the new default.
- T4: `/design` Spacing & Layout rewritten; Text Spacing renamed to Line Height; Font Size metrics updated;
  conventions-classes and design-reference updated.
- T5: `php -l` clean, 75 requests (every page plus detail pages with an id) return 200 or the expected
  redirect, no new `php_error.log` entries, every new class present in the build.

### Left as is (fix when touched)

| What | Count | Why it stays |
|---|---:|---|
| Fixed `leading-*` | 45 | Control line boxes (`button.css`, `forms.css`), row heights (`leading-12`, `leading-14`), deliberately tight names (`leading-4`), one `leading-[18px]` |
| `text-lg/7`, `text-xs/4` shorthand | 3 | Same reason; review when the component is touched |
| Half steps (`0.5`, `1.5`, `2.5`, `3.5`) | 148 | S3: no migration now |
| `space-y-*` | 12 | Replace with `gap` when touched |

