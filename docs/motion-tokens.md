# Motion Tokens

Motion is named by tier (how long) and role (which curve), the same way [shadow-tokens.md](shadow-tokens.md) names
depth. Markup and component CSS use the token names, so timing changes happen in one place:
`assets/css/foundations.css`.

Tokens are defined in `@theme`. `--transition-duration-<tier>` generates `duration-<tier>`, `--ease-<role>`
generates `ease-<role>`. Component CSS reads the same variables: `var(--transition-duration-slow)`,
`var(--ease-enter)`.

Out of scope: `prototypes/`.

---

## Tokens

### Duration

| Token | Class | Value | Use |
|---|---|---|---|
| `--transition-duration-fast` | `duration-fast` | 150ms | Hover, press, toggle thumb, chevron, overlay exit |
| `--transition-duration-base` | `duration-base` | 200ms | Dropdown and modal enter, fades, backdrop, card reveal, panel exit |
| `--transition-duration-slow` | `duration-slow` | 300ms | Drawer, sheet and mobile nav enter, carousel and gallery slide, progress ring |

Bare `transition-*` utilities default to `fast` (`--default-transition-duration`), so `transition-colors` alone
is correct for hover. Write `duration-fast` only when it sits next to other motion classes for clarity.

300ms is the ceiling for UI motion. Longer timings are choreography (Get Started button, how-it-works flow,
marquee) and stay local to that component.

### Easing

| Token | Class | Curve | Use |
|---|---|---|---|
| `--ease-enter` | `ease-enter` | `cubic-bezier(0.2, 0, 0, 1)` | Something arrives: drawer, sheet, mobile nav, dropdown, modal |
| `--ease-exit` | `ease-exit` | `cubic-bezier(0.4, 0, 1, 1)` | Something leaves: the same overlays on close |
| `--ease-move` | `ease-move` | `cubic-bezier(0.4, 0, 0.2, 1)` | Something already on screen moves: carousel, gallery, switch thumb, progress ring |
| Tailwind `ease-out` | `ease-out` | `cubic-bezier(0, 0, 0.2, 1)` | Hover color, fades, press, small reveals |

Never use `ease-in` for an entrance or `linear` for UI (linear stays for the marquee loop and spinners).

## Recipes

| Element | Property | Enter | Exit | Reduced motion |
|---|---|---|---|---|
| Hover (color, background, border) | `transition-colors` | `fast` `ease-out` | same | Keep; a color fade is not movement |
| Press (`button`, icon buttons, options) | `scale: 0.96` | `fast` `ease-out` | same | Off |
| Chevron (collapse, select, menu) | `rotate` | `fast` `ease-out` | same | Off |
| Switch thumb | `translate` | `fast` `ease-move` | same | Cross-fade (as `forms.css` does) |
| Tooltip | none | Instant | Instant | Instant |
| Dropdown, popover | `opacity` + `translate-y-1` (or `scale` 0.96 from the trigger side) | `base` `ease-enter` | `fast` `ease-exit` | Opacity only |
| Modal | `opacity` + `scale` 0.96 → 1 | `base` `ease-enter` | `fast` `ease-exit` | Opacity only |
| Backdrop | `opacity` | `base` `ease-out` | `fast` `ease-out` | Keep |
| Drawer, sheet, mobile nav | `translate` from its edge | `slow` `ease-enter` | `base` `ease-exit` | Opacity only |
| Card reveal (hover actions) | `opacity` + `translate` | `base` `ease-out` | same | Opacity only |
| Carousel, gallery slide | `translate` / smooth scroll | `slow` `ease-move` | same | Instant |
| Progress ring, meter | `stroke-dashoffset`, `width` via `scale-x` | `slow` `ease-move` | same | Instant |
| Spinner | `animate-spin` | — | — | Hide the spinner, keep the label (as `button.css` does) |

## Rules

- **Animate only `transform`, `translate`, `scale`, `rotate`, `opacity` and colors.** No `transition-all`, no
  width, height, max-width or margin. Name the properties: `transition-transform`, `transition-[opacity,translate]`.
- **Exit is one tier faster than enter.** People wait for things to arrive, not to leave.
- **Same element, same timing.** Every drawer uses the drawer recipe; every dropdown uses the dropdown recipe,
  whether it is a component or a navbar menu.
- **No motion on keyboard-driven or high-frequency changes:** tab switches, list filtering, typing, focus moves.
- **Interruptible.** Use CSS transitions, not keyframes, for anything that can be toggled mid-way (open, close,
  hover), so a reversal starts from where it is.
- **JS timers match the token.** A `setTimeout` that waits for a close transition reads the duration from CSS
  (`getComputedStyle(el).transitionDuration`) or uses the same tier value, and is `0` under reduced motion.

## Reduced motion

One pattern per layer:

| Where | Pattern |
|---|---|
| Component CSS | Put movement inside `@media (prefers-reduced-motion: no-preference) { ... }`. Outside it, keep only the opacity version. (`button.css`, `drawer.css`, `forms.css`.) |
| Markup utilities | Add `motion-reduce:transition-none` (and `motion-reduce:transform-none` when a state transform remains) to every `transition-transform`, `transition-[...translate]` or `active:scale-*`. `transition-colors` needs nothing. |
| JS | `matchMedia('(prefers-reduced-motion: reduce)')`: use `behavior: 'instant'` for scrolling, skip `element.animate()`, and set close timers to `0`. |

---

## Migration map

| From | To |
|---|---|
| `duration-150`, `duration-100` (UI) | `duration-fast` |
| `duration-200` | `duration-base` |
| `duration-300` | `duration-slow` |
| `ease-[cubic-bezier(0.2,0,0,1)]`, `cubic-bezier(0.2, 0, 0, 1)` in CSS | `ease-enter`, `var(--ease-enter)` |
| `ease-out` on a sliding panel, carousel or gallery | `ease-enter` (panel) or `ease-move` (slide) |
| `ease-out` on hover, fade or reveal | Keep |
| `transition-all` | Named properties |
| `active:scale-98` | `active:scale-96` (matches `button`) |
| `100ms`, `150ms`, `200ms`, `300ms` in component CSS | `var(--transition-duration-*)` |

## Decisions (2026-12-23)

- **Panels take 300ms to enter.** `drawer.css` moves from 200ms to the drawer recipe (`slow` enter, `base` exit),
  matching the mobile nav and cart drawer.
- **Modal and dropdown get enter and exit motion** using the recipes above. Tooltip stays instant.
- **Get Started button** keeps its 400/600ms staged entrance as a documented exception; its curve
  `cubic-bezier(0.22, 1, 0.36, 1)` stays local.

## Call sites (audit 2026-12-23)

| File | Now | To |
|---|---|---|
| `assets/css/components/drawer.css` | 100/200ms, `cubic-bezier(0.2,0,0,1)`, `ease-out` | Drawer recipe with `var(--…)` tokens |
| `assets/css/components/button.css:261` | `scale 150ms ease-out` | `var(--transition-duration-fast)` |
| `assets/css/components/forms.css:203,214` | `duration-150 ease-out` | `duration-fast ease-move` (thumb), `duration-fast ease-out` (fade) |
| `views/components/navbar.php:19` | `duration-300 ease-out` (mobile header slide) | `duration-slow ease-enter` |
| `views/components/navbar.php:130`, `drawer-cart.php:43` | backdrop `duration-200 ease-out` | `duration-base ease-out` |
| `views/components/navbar.php:139`, `drawer-cart.php:51` | `duration-300 ease-[cubic-bezier(0.2,0,0,1)]` | `duration-slow ease-enter` |
| `views/components/navbar.php` (×3 desktop chevrons) | `transition-transform`, no reduced motion | Add `motion-reduce:transition-none` |
| `assets/js/app.js:170` | navbar dropdown `duration-150 ease-out`, 150ms timer | Dropdown recipe; timer from the token |
| `views/components/dropdown.php`, `modal.php` | none | Dropdown and modal recipes |
| `views/components/button-whatsapp.php:20` | `transition-all duration-300 ease-out` | Named properties, `duration-base ease-out` |
| `views/components/card-product.php`, `card-treatment.php` | `duration-200/300 ease-out` | `duration-base ease-out` (reveal, hover), `duration-slow ease-move` (image zoom) |
| `views/components/carousel.php`, `gallery.php`, `views/pages/product*.php` | `duration-300 ease-out` | `duration-slow ease-move` |
| `views/components/navbar-quiz.php:80` | ring `duration-300 ease-out` | `duration-slow ease-move` |
| `views/sections/how-it-works.php` | `duration-150/300 ease-out` | `duration-fast` / `duration-slow`, keep `ease-out` on color |
| `views/components/dashboard/*`, `google-review.php`, `shop-routine.php`, `assessment-story.php` | `duration-150` | `duration-fast` (or drop; it is the default) |
| `views/components/preview-switcher.php:41`, `account/assessment-answers.php:58`, `drawer-cart.php:223` | chevron, no reduced motion | Add `motion-reduce:transition-none` |
| `views/sections/home-shop-2.php:191` | `active:scale-98` | `active:scale-96` |
| `assets/js/home-hero-quiz-2.js:80,120`, `home-hero-quiz-3.js:127` | `behavior: 'smooth'` always | `'instant'` under reduced motion |
| `assets/css/components/button-getstart.css` | 400/600ms, local curve | Keep (exception) |
| `assets/js/marquee.js`, `present-how-it-work.js` | linear loop, 7000/1000ms flow | Keep (choreography, already respects reduced motion) |
