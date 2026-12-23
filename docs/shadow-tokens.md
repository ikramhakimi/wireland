# Shadow Tokens

Shadows are named by elevation role, the same way [radius-tokens.md](radius-tokens.md) names corners. Markup and
component CSS use the role names, so a depth change happens in one place: `assets/css/foundations.css`.

Tokens are defined in `@theme` as `--shadow-<role>`, so Tailwind generates `shadow-<role>` with every state and
breakpoint prefix. Each token has two layers, a tight key shadow and a soft ambient one, both tinted with
`tone-900`. A shadow color utility (`shadow-white/10`) still overrides the tint when needed.

Out of scope: `prototypes/`.

---

## Tokens

| Token | Class | Role | Examples |
|---|---|---|---|
| `--shadow-raised` | `shadow-raised` | Sits on the page, one step up | Opted-in card, dashboard tile, active segmented tab, selected image choice, chat bubble |
| `--shadow-overlay` | `shadow-overlay` | Opens over content, anchored to a trigger | Dropdown, navbar menu, tooltip, popover |
| `--shadow-floating` | `shadow-floating` | Fixed or draggable over any content, no backdrop | WhatsApp button, demo/preview toggles, media comparison handle |
| `--shadow-modal` | `shadow-modal` | Takes focus above a backdrop | Modal, drawer, mobile nav panel, sheet |
| `--shadow-sticky` | `shadow-sticky` | Upward shadow under content that scrolls behind it | Sticky footer in a drawer or sheet |

Five roles is the ceiling. Do not add a level between two roles; pick the role that matches what the element does.

## Rules

- **Shadow follows layer, not interaction.** Do not step up a role on hover or focus. Hover uses background or
  border; focus uses the outline.
- **Pairing.** `raised` and `overlay` always pair with a line (`ring-1 ring-line` or `border border-line`): white
  on white needs the edge, the shadow only adds depth. `floating` and `modal` stand on their own.
- **One shadow per stack.** Elements inside a raised card or a modal get no shadow of their own. Group them with
  space, dividers or fill (see Grouping in [conventions-classes.md](conventions-classes.md)).
- **Inverse surfaces.** On a dark page, add `ring-1 ring-white/10` so the edge shows; keep the same token.
- **Not a shadow.** Inset lines (`box-shadow: inset 0 -1px 0 ...`) are dividers and use line tokens. Decorative
  halos (auth intro rings) are artwork, not elevation, and stay as one-off values.
- **Cards are flat by default.** `card` draws `ring-1 ring-line` only; pass `class => 'shadow-raised'` where a
  card should lift off the page (dashboard tiles). The shadow is optional, never required.
- `shadow-none` resets stay as they are.

---

## Migration map

| From | To |
|---|---|
| `shadow-xs`, `shadow-sm`, `shadow-sm shadow-tone-800/5` | `shadow-raised` |
| `shadow-md`, `shadow-lg` on menus and popovers | `shadow-overlay` |
| `shadow-lg`, `shadow-xl` on fixed toggles and handles, with or without `shadow-tone-900/*` | `shadow-floating` |
| `shadow-xl`, `shadow-2xl` on dialogs, drawers and panels | `shadow-modal` |
| `shadow-[0_-4px_16px_rgba(0,0,0,0.08)]` | `shadow-sticky` |

## Call sites (migrated 2026-12-23)

| File | Was | Now |
|---|---|---|
| `views/components/card.php` | `shadow-md--shadow-tone-800/5` (typo, rendered nothing) | Removed; card stays flat, shadow is opt-in |
| `views/components/dashboard/driver-card.php`, `sales-chart.php` | `ring-1 ring-line shadow-sm shadow-tone-800/5` | `shadow-raised` (ring comes from `card`) |
| `views/components/dashboard/summary-card.php`, `product-spotlight.php` | `shadow-sm` | `shadow-raised` |
| `views/sections/how-it-works-alt.php` (×4), `home-shop-2.php` (×5), `home-hero-5.php` | `shadow-sm` | `shadow-raised` |
| `assets/css/components/tabs.css` active trigger, `forms.css` image choice | `shadow-sm` | `shadow-raised` |
| `views/components/navbar.php` (×3 menus) | `shadow-lg` | `shadow-overlay` |
| `views/components/preview-switcher.php` popover | `shadow-xl` | `shadow-overlay` |
| `views/components/dropdown.php`, `tooltip.php` | none | `shadow-overlay` |
| `views/components/preview-switcher.php` toggle, `demo-nav.php` toggle, `views/pages/gallery.php` backdrop bar | `shadow-lg` | `shadow-floating` |
| `views/components/button-whatsapp.php` | `shadow-xl shadow-tone-900/40` | `shadow-floating` |
| `views/components/media-comparison.php` handle | `shadow-lg shadow-tone-900/50` | `shadow-floating` (ring kept) |
| `views/components/navbar.php` mobile panel, `drawer-cart.php` panel, `demo-nav.php` drawer | `shadow-xl` | `shadow-modal` |
| `views/components/modal.php`, `drawer.php` | none | `shadow-modal` |
| `views/components/drawer-cart.php` footer | `shadow-[0_-4px_16px_rgba(0,0,0,0.08)]` | `shadow-sticky` |
| `assets/css/components/tabs.css` list line | `inset 0 -1px 0 var(--color-tone-200)` | `var(--color-line)` (same value; divider, not elevation) |
| `views/components/auth/intro.php` | halo rings | Kept (decorative exception) |
