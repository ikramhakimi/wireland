# Radius Tokens

Corner radii are named by role, the same way [color-tokens.md](color-tokens.md) names colors. Markup and component
CSS use the role names, so a radius change for a brand happens in one place: `assets/css/foundations.css`.

Tokens are defined in `@theme` as `--radius-<role>`, so Tailwind generates `rounded-<role>` together with the side
and corner variants (`rounded-t-surface`, `rounded-tl-inset`) and every state and breakpoint prefix.

Out of scope: `prototypes/`.

---

## Tokens

| Token | Class | Value | Role |
|---|---|---|---|
| `--radius-mark` | `rounded-mark` | `xs` 2px | Status squares and tiny markers |
| `--radius-inset` | `rounded-inset` | `sm` 4px | Items inside a panel (menu items), small thumbnails, inline highlights, bubble tails |
| `--radius-control` | `rounded-control` | `md` 6px | Button, input, select, checkbox, tab item, badge, alert, small card |
| `--radius-panel` | `rounded-panel` | `lg` 8px | Card, modal, dropdown, tooltip, drawer panel, table card |
| `--radius-surface` | `rounded-surface` | `xl` 12px | Public and account feature cards, empty state, chat bubble, bottom drawer, auth card, promo modal |

**12px is the ceiling.** No token goes above `surface`. Do not add `2xl` or `3xl` back without asking.

Pills and circles keep `rounded-full` (pill button, chip, switch, radio, avatar, dot). That is a shape, not a size,
so the ceiling does not apply and it gets no token. `rounded-none` and `rounded-t-none` resets stay as they are.

## Nesting

The inner radius is one step below the outer one: `surface` → `panel` → `control` → `inset`. Examples: a `control`
icon box inside a `panel` card, `control` items inside a `panel` segmented track, `inset` menu items inside a
`panel` dropdown.

## Size-driven radius

Component contracts stay the same; only the classes behind them changed.

- `thumbnail`: 24/32 `inset`, 40–64 `control`, 80/full `panel`.
- `card` prop `radius`: `'default'` gives `rounded-panel`, `'small'` gives `rounded-control`.
- `badge` prop `radius`: `'full'` gives `rounded-full`, `'md'` gives `rounded-control`.

---

## Migration map

Applies to every side and corner variant (`t`, `b`, `l`, `r`, `tl`, `tr`, `bl`, `br`, `s`, `e`, ...) and to every
state and breakpoint prefix.

| From | To |
|---|---|
| `rounded-xs` | `rounded-mark` |
| `rounded-sm`, bare `rounded` | `rounded-inset` |
| `rounded-md` | `rounded-control` |
| `rounded-lg` | `rounded-panel` |
| `rounded-xl`, `rounded-2xl`, `rounded-3xl` | `rounded-surface` |

## Visual changes from the migration

Everything else maps to the same value it had. These moved down to the 12px ceiling:

| File | Was |
|---|---|
| `views/components/dashboard/assessment-thread.php` (3 chat bubbles) | `rounded-2xl` 16px |
| `views/components/account/doctor-thread.php` (3 chat bubbles) | `rounded-2xl` 16px |
| `views/components/chat-composer.php` | `rounded-2xl` 16px |
| `views/components/drawer.php` (bottom drawer) | `rounded-t-2xl` 16px |
| `views/components/auth/layout.php` | `rounded-2xl` 16px |
| `views/components/preview-switcher.php` | `rounded-2xl` 16px |
| `views/pages/shop-category.php` | `rounded-2xl` 16px |
| `views/components/design/sections/font-color.php` | `rounded-2xl` 16px |
| `views/components/modal-assesment-promo.php` | `rounded-3xl` 24px |
| `views/pages/gallery.php` | `rounded-3xl` 24px |

## Exceptions (stay raw)

| Where | Class | Why it stays |
|---|---|---|
| `assets/css/components/button-getstart.css` | `border-radius: 9999px` | A pill, same as `rounded-full` |
| `assets/css/components/media-comparison.css` | `border-radius: 0` | A reset |
| Everywhere | `rounded-full`, `rounded-none`, `rounded-t-none` | Shape and resets, not sizes |

The chat bubbles in `views/sections/home-shop-2.php` were first listed as one-offs (R4). They use the same shape as
the thread bubbles (`surface` with an `inset` tail), so they moved to tokens with no visual change.
