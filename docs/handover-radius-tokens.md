# Handover: Radius tokens

Date: 2026-12-23. Status: **done.** R1–R5 approved by the user on 2026-12-23; T0–T5 committed on
`feat/semantic-color-tokens`. The spec, map and exceptions now live in [radius-tokens.md](radius-tokens.md).

Goal: name corner radii by role, the same way [color-tokens.md](color-tokens.md) names colors, so a brand change
edits one place instead of 600 class names. Scope: default UI, components and sections for Public and Dashboard.
Out of scope: `prototypes/`.

## What exists now

- The scale is Tailwind's default: `--radius-xs` 2px, `sm` 4px, `md` 6px, `lg` 8px, `xl` 12px, `2xl` 16px,
  `3xl` 24px. `assets/css/foundations.css` has no radius tokens and no role names.
- `/design` → Borders & Radius ([borders.php](../views/components/design/sections/borders.php)) documents only
  three shapes: Control `rounded-md`, Panel `rounded-lg`, Pill `rounded-full`.
- Raw `border-radius` in CSS is limited to `button-getstart.css` (`9999px`, a pill) and `media-comparison.css` (`0`, a reset).

### Usage (views, includes, layouts, component CSS, JS)

| Class | Uses | Files | Where it shows up |
|---|---:|---:|---|
| `rounded-md` | 228 | 100 | Button, input, select, alert, badge, tab item, pagination, list-thumb, small card |
| `rounded-lg` | 152 | 89 | Card (default), modal, dropdown panel, tooltip, drawer panel, segmented tabs |
| `rounded-full` | 90 | 43 | Pill button, chip, switch, radio, avatar, dot, carousel |
| `rounded-xl` | 54 | 31 | Public and account only: feature cards, how-it-works, account pages, empty state, navbar-quiz |
| `rounded-sm` | 25 | 12 | Dropdown items, thumbnail 24/32, breadcrumbs, comparison, toggle-collapse, hero details |
| `rounded-2xl` | 11 | 7 | Chat bubbles (assessment-thread, doctor-thread, chat-composer), bottom drawer, auth layout |
| `rounded` | 5 | 5 | Same 4px as `sm`. home-shop-2, auth/intro, assessment-workflow highlight, gallery, design tabs |
| `rounded-xs` | 2 | 2 | Status squares (tabs marker, orders table) |
| `rounded-3xl` | 2 | 2 | modal-assesment-promo, gallery |
| Side variants | ~25 | ~10 | Chat bubble tails `rounded-tl-sm`/`tr-sm`, bottom drawer `rounded-t-2xl`, queue-row, drawer-cart, summary-card |

The counts include 3 hits inside comments (`button.css`, `overlays.js`, `progress.php`). They are not classes.

### Size-driven radius

- [thumbnail.php](../views/components/thumbnail.php) steps up the radius with size: 24/32 `sm`, 40–64 `md`, 80/full `lg`.
- [card.php](../views/components/card.php) has a `radius` prop: `'default'` gives `rounded-lg`, `'small'` gives `rounded-md`.

Keep these contracts. Only the values behind them change to tokens.

## Findings

1. **The roles are already consistent.** Controls use `md`, panels use `lg` and pills use `full`, in most places.
   This task is mostly renaming, not cleanup.
2. **Public uses a softer radius than Dashboard.** `rounded-xl` appears almost only on public and account pages.
   It is a separate role ("feature card"), not drift.
3. **The bare `rounded` duplicates `rounded-sm`.** Both are 4px. Its 5 uses should become the same token as `sm`.
4. **No rule for nested radius.** Cards contain `rounded-md` icon boxes, and segmented tabs put `md` items inside an
   `lg` track. That works today, but it is not written down.
5. **One-off decoration.** home-shop-2 (`tr-xl`, `b-xl`, `br-sm`), gallery and marquee are compositions, not roles.
6. **Radius above 12px.** 14 places use `2xl` (16px) or `3xl` (24px). The user caps radius at 12px, so these move
   down to `rounded-surface`. This is the only visual change in the task.

## Proposal

Tailwind v4 creates `rounded-<name>` from `--radius-<name>` in `@theme`, so role tokens work with side variants
(`rounded-t-sheet`) and with breakpoints. Add one `@theme` block to `foundations.css` after the color block. Each token
aliases a value from the scale, so every value stays the same as today:

| Token | Class | Value | Role |
|---|---|---|---|
| `--radius-mark` | `rounded-mark` | `xs` 2px | Status squares and tiny markers |
| `--radius-inset` | `rounded-inset` | `sm` 4px | Items inside a panel (menu items), small thumbnails, inline highlights, bubble tails |
| `--radius-control` | `rounded-control` | `md` 6px | Button, input, select, checkbox, tab item, badge, alert, small card |
| `--radius-panel` | `rounded-panel` | `lg` 8px | Card, modal, dropdown, tooltip, drawer, table card |
| `--radius-surface` | `rounded-surface` | `xl` 12px | Public and account feature cards, empty state, chat bubble, bottom drawer, auth card, promo modal |

**12px is the ceiling.** No token goes above `--radius-surface`. Do not add `2xl` or `3xl` back without asking.

Pill and circle shapes stay `rounded-full`. That is a shape, not a size, so the cap does not apply and it gets no token.

### Visual changes (16px or 24px → 12px)

| File | Class now |
|---|---|
| `views/components/dashboard/assessment-thread.php` (3) | `rounded-2xl` |
| `views/components/account/doctor-thread.php` (3) | `rounded-2xl` |
| `views/components/chat-composer.php` | `rounded-2xl` |
| `views/components/drawer.php` | `rounded-t-2xl` |
| `views/components/auth/layout.php` | `rounded-2xl` |
| `views/components/preview-switcher.php` | `rounded-2xl` |
| `views/pages/shop-category.php` | `rounded-2xl` |
| `views/components/design/sections/font-color.php` | `rounded-2xl` |
| `views/components/modal-assesment-promo.php` | `rounded-3xl` |
| `views/pages/gallery.php` | `rounded-3xl` |

Nesting rule for `docs/conventions-classes.md`: inner radius is one step below outer (panel → control → inset).

## Decisions (approved 2026-12-23)

- **R1: names.** `mark / inset / control / panel / surface`. Check that `rounded-surface` does not clash with an
  existing class before T0.
- **R2: Public vs Dashboard.** `surface` (xl) stays a separate role from `panel` (lg).
- **R3: the bare `rounded`.** Move its 5 uses to `rounded-inset`. No visual change, because both are 4px.
- **R4: one-offs.** Keep home-shop-2, gallery's raw-scale display, `button-getstart.css` and `media-comparison.css`
  raw, and list them as exceptions. Radius above 12px is not an exception (see R5).
- **R5: 12px cap.** Every `2xl` and `3xl` use, side variants included, moves to `rounded-surface`.

## Tasks

R1–R5 are approved, so run T0–T5 in one go with no pause. One commit per task.

| Task | Scope | Model / effort |
|---|---|---|
| T0 | Add the spec to `docs/radius-tokens.md`, or as a section in `color-tokens.md`, and the `@theme` block in `foundations.css` | Opus / medium |
| T1 | Core components and `assets/css/components/*.css`: button, forms, tabs, card, alert, badge, dropdown, modal, drawer, tooltip, thumbnail, pagination, list-thumb, empty-state | Sonnet / medium |
| T2 | Dashboard and app: `views/components/dashboard`, `views/components/app`, `views/pages/dashboard`, `layout-app.php` | Sonnet / medium |
| T3 | Public: `views/components` (the rest), `views/sections`, `views/pages`, `layout.php` | Sonnet / medium |
| T4 | `/design`: rewrite `borders.php` to show every role token and its value, and update demos that print radius classes. Docs: conventions-classes (colors and radius) and design-reference | Sonnet / low |
| T5 | Verification (below) and a list of what stays raw | Sonnet / low |

The color migration scripts in the scratchpad (`migrate.py`, `longlines.py`, `wrap.py`) can be reused with a radius
mapping, but the scratchpad may already have been cleared. The mapping is `xs` → `mark`, `sm` and bare `rounded` →
`inset`, `md` → `control`, `lg` → `panel`, `xl`/`2xl`/`3xl` → `surface`, including side and state variants. Role tokens are longer names, so rewrap any line that goes past 120 characters.

## Verification

- `php -l` on every changed PHP file.
- curl every demo page (`http://localhost/wireland/…`) and check for 200 and no PHP errors. Check `php_error.log`
  for new entries.
- grep: no `rounded-(xs|sm|md|lg|xl|2xl|3xl)` and no bare `rounded` left outside the listed exceptions.
- Build check: every `rounded-<role>` class that is used appears in `assets/build/app.css`, except `@apply`-only
  ones. The user's watcher builds; never run the build yourself.
- `prototypes/` diff is empty.
- No screenshots. The user checks visually.

## Constraints

- AGENTS.md rules: 2 spaces, aligned `=`/`=>`, 100–120 characters per line, class order from `conventions-classes.md`.
- MAMP runs PHP 7: no `match`, no `?->`.
- New CSS needs a change notice. The `@theme` block is new CSS.
- Do not create a branch without asking. The color branch `feat/semantic-color-tokens` is not pushed yet, so ask
  whether radius goes on that branch or on a new one.
- Commits have no Claude attribution.
