# DESIGN.md

Compact design system brief for agents. It condenses `/design` (about 1.2 MB rendered) into what is needed to build
UI. `/design` and its source components stay the source of truth; this file is the index into them.

## Reading order

1. Read this file first. It covers most UI work on its own.
2. For a component's exact markup or a demo you want to copy, open only its section file:
   `views/components/design/sections/<file>.php` (the `Demo` column below).
3. For a component's full contract, read the docblock at the top of its source in `views/components/`.
   A component not listed here: search `includes/design-sections.php`; with no demo, read its source and an
   existing call site.
4. Open a deep doc only when the task touches that topic: [color](docs/color-tokens.md),
   [radius](docs/radius-tokens.md), [shadow](docs/shadow-tokens.md), [motion](docs/motion-tokens.md),
   [classes, spacing, grouping, dividers](docs/conventions-classes.md), [icons](docs/conventions-icons.md),
   [maintaining /design](docs/design-reference.md).

Do not fetch or render `http://localhost/wireland/design`, and do not read every section file. Verify a single
section with `curl` and a targeted `grep` when needed.

---

## Surfaces and layering

| Context | Page | Panel / card | Nested block |
|---|---|---|---|
| Consumer (public, account) | `bg-surface` | `bg-surface-muted` | — |
| Dashboard (client, doctor, admin) | `bg-surface-muted` | `bg-surface border border-line` | `bg-surface-subtle` |
| Dark section | `bg-surface-inverse` + `color-invert-*` text | add `ring-1 ring-white/10` for edges | — |

- Step in one layer at a time. Each layer in changes the surface and drops one radius role and one padding tier.
- At most three boxes deep: page, panel, block. Inside a block, group with space or dividers only.
- Status tint boxes: `bg-<s>-surface border border-<s>-line-subtle` with `color-<s>` title
  (`<s>` = `primary`, `positive`, `warning`, `negative`).

## Color

Semantic tokens only; raw palettes live in `assets/css/foundations.css`.

| Role | Tokens |
|---|---|
| Surfaces | `surface`, `surface-subtle`, `surface-muted`, `surface-inverse`, `surface-inverse-strong`, `surface-media`, `overlay` (`bg-overlay/50`) |
| Lines | `line-subtle` (dense table rows), `line` (cards, dividers), `line-strong` (inputs, controls), `line-inverse` |
| Selected / done / progress | `selected` (fill and border) |
| Primary (brand and info) | `primary`, `-hover`, `-pressed`, `-ink`, `-light`, `-dark`, `-inverse`, `-surface`, `-line-subtle`, `-line` |
| Status | `positive`, `warning`, `negative`, each with `-ink`, `-surface`, `-line-subtle`, `-line` |
| Focus | `outline-focus`; `outline-focus-inverse` on dark |
| Chart | `chart-1` highlight … `chart-5`; gridlines `line`; always pair with labels or a legend |

Text color uses `color-*` utilities:

| Light surface | Dark surface | Use |
|---|---|---|
| `color-strong` | `color-invert-strong` | Headings, names, prices, navigation |
| `color-default` | `color-invert-default` | Body text |
| `color-muted` | `color-invert-muted` | Metadata, helper text, disclaimers |
| `color-primary`, `color-positive`, `color-warning`, `color-negative` | — | Links, emphasis, status messages |

No raw `blue/emerald/amber/red`. `pink/orange/violet` are decorative only. Raw `tone-*` only for skeletons,
progress tracks, placeholders and illustration (full list: [color-tokens.md](docs/color-tokens.md#exceptions-stay-raw)).

## Typography

Font: Poppins (`font-sans`). The site and app use a dense scale (`.app-body`, `.site-body`).

| Token | Size | Use |
|---|---|---|
| `text-title-lg` / `-md` / `-sm` | responsive, grows at `md` | Page and section headings only |
| `text-2xl`–`text-4xl` | — | Stat values, with `leading-tight tabular-nums` |
| `text-xl`, `text-lg` (16px) | — | Headings inside cards, modals, drawers |
| `text-base` (14px) | default | Body, controls; inherit it, do not add the class |
| `text-sm` (12px) | — | Supporting text |
| `text-xs` (10px) | — | Metadata, badges, helper text; never sentences people must read |

- Weight is explicit and separate from size: `font-normal` reading and input values, `font-medium` labels,
  buttons, metrics, `font-semibold` section headings and selected emphasis, `font-bold` deliberate emphasis.
- Hierarchy = size + weight + color. At most three sizes per component. No arbitrary `text-[..px]`.
- Line height comes with the size (4px grid). Add `leading-normal` for wrapping text, `leading-relaxed` for long
  reading text, `leading-tight` for stats. No `leading-4`/`leading-5` or `text-sm/4` in views.
- `tracking-wide` only on uppercase `text-xs` labels.

## Spacing

4px scale; pick the step by relation. The same tier applies vertically and horizontally.

| Tier | Step | Use |
|---|---|---|
| Attached | `1` | Label and value, eyebrow and heading, icon and text in badges |
| Close | `2` | Heading and description, label and input, buttons in a row, icon and text |
| Related | `3` | Compact list rows, 32–48px media and its text, toolbar items |
| Group | `4` | Form fields, content after a heading block, 64px+ media and its text |
| Block | `6` | Cards in a grid, heading block and the content below |
| Region | `8`–`10` | Groups within a section, page columns |
| Section | `15`–`20` | `.section` padding only |

- `gap` on the parent. `mt-*` only for one-offs; no `mb-*` between siblings; no `space-y-*`.
- The gap between groups is at least one tier larger than inside them. Box padding ≥ the gap inside it.
- `5` (20px) is for card padding and the `.container` gutter. Half steps only for optical alignment.

## Grouping and dividers

Use the weakest signal that works: space → heading → divider → fill → border box. One signal per edge.
Demos: `grouping` (layering examples, grouping ladder) and `dividers`.

- Fill: `p-4 rounded-control border border-line bg-surface-subtle` (summary, read-only details).
- Border box: `component('card', ...)` for a unit with its own name or action, or repeated in a list.
- Box only two or more items or something with its own action. Repeated items: all boxed or none.
- Dividers: block `border-t border-line mt-N pt-N`; rows `divide-y divide-line` + `py-N`; columns
  `divide-x divide-line` + `px-N`; inline `<span aria-hidden="true" class="w-px h-4 bg-line">`.
  Density per screen: compact `4/2/3`, default `6/3/4`, comfort `8/4/6` (block/rows/columns).
- No `gap` with `divide-*`. 2px lines only for selected states.

## Radius, shadow, motion

| Radius | Value | Use |
|---|---|---|
| `rounded-mark` | 2px | Status squares, tiny markers |
| `rounded-inset` | 4px | Menu items, small thumbnails, highlights |
| `rounded-control` | 6px | Button, input, select, tab item, badge, alert, small card |
| `rounded-panel` | 8px | Card, modal, dropdown, tooltip, drawer panel |
| `rounded-surface` | 12px (ceiling) | Public feature cards, empty state, chat bubble, auth card |
| `rounded-full` | shape | Pills, chips, switches, radios, avatars, dots |

Nested radius goes one step down. Never `rounded-sm/md/lg/xl/2xl`.

| Shadow | Use | Pair with |
|---|---|---|
| `shadow-raised` | Lifted card or tile, active segmented tab | `ring-1 ring-line` or `border border-line` |
| `shadow-overlay` | Dropdown, tooltip, popover, navbar menu | a line |
| `shadow-floating` | Fixed or draggable controls, no backdrop | — |
| `shadow-modal` | Modal, drawer, sheet | — |
| `shadow-sticky` | Sticky footer over scrolling content | — |

Cards are flat by default. No shadow change on hover or focus. One shadow per stack.

| Motion | Value | Use |
|---|---|---|
| `duration-fast` | 150ms | Hover, press, chevron, overlay exit (default for bare `transition-*`) |
| `duration-base` | 200ms | Dropdown and modal enter, fades, backdrop |
| `duration-slow` | 300ms (ceiling) | Drawer, sheet, mobile nav enter, carousel |
| `ease-enter` / `ease-exit` / `ease-move` / `ease-out` | — | Arrive / leave / move on screen / hover and fades |

Animate only transform, opacity and colors (no `transition-all`). Exit one tier faster than enter. No motion on
tab switches, filtering or typing. Add `motion-reduce:transition-none` to movement utilities.

## Icons

`svg('icon-name', 'classes')`; icons are registered in `includes/svg.php` (Remix Icon). Check the registry before
adding one ([conventions-icons.md](docs/conventions-icons.md)). Icons inherit text color and support a label,
never replace it.

---

## Components

Groups follow the `/design` sidebar. Render with `component('<name>', [...])` from `includes/functions.php`. Use documented options only; never override
a component's typography, padding, radius or colors. Options in **bold** are the usual choices.

### Actions

| Component | Options | Use | Demo |
|---|---|---|---|
| `button` | size `xs` 28 / `small` 32 / **`medium`** 40 / `large` 48; color **`secondary`** (dark fill), `primary` (blue, main action), `default` (outline), `ghost` (quiet row action), `gradient-*`; variant `pill`, `icon-only` (needs icon + label); `icon`, `icon_position`; `element` `a`/`button`; `loading`, `disabled` | Actions and CTA links | `button` |
| Link (classes) | `link` + variant (default, `link-underline` mid-sentence/legal, `link-animated` marketing, `link-subtle` per-row) + color (primary, `link-neutral`, status only inside that tone); a prompt line + link ("Already have an account? Log in") keeps `link font-medium` | Text links | `link` |

### Text Inputs

| Component | Options | Use | Demo |
|---|---|---|---|
| `forms/field` | type `text/email/password/number/textarea/select/image`; size **`default`** 40 / `small` 32; `helper`, `error`, `label_hidden`, layout `stacked`/`inline`, width `full`/`xs`; `numbered_list` | Any text control | `field`, `input`, `textarea`, `select` |
| `forms/input-group` | `before`/`after` affixes, `select`, `button_label`; variant `finder`; size default/small; tone `inverse` (finder only) | Input with affixes or a submit | `input-group`, `input-group-text` |
| `forms/stepper` | `min`, `max`, `step`; size `medium` 40 / `large` 48 | Quantity | `stepper` |
| `forms/file-upload` | `accept`, `max_files`, `max_size` | Multi-image upload | `file-upload` |

### Selection

| Component | Options | Use | Demo |
|---|---|---|---|
| `forms/choice` | type `checkbox/radio/switch`; `image` (image-card radio); size `default`/`large`; `label_hidden` | Choices; parent sets the layout | `checkbox`, `radio`, `switch`, `image-choices` |
| `chip` | size `xs/sm/default`; `removable` | Selections or applied filters in a form (not status) | `chip` |

### Form Layout

| Component | Options | Use | Demo |
|---|---|---|---|
| `forms/form-section` | `id`, `title`, `description`, `content` | Labelled field group, 1/3 + 2/3 from `lg`; several in one card with `form-sections divide-y divide-line` | `form-section` |
| `forms/repeater` | `fields`, `items`, `min`, `max`, size default/small | Ordered list of small records | `repeater` |

### Data Display

| Component | Options | Use | Demo |
|---|---|---|---|
| `card` | `title`, `description`, `header_icon`, `content`, `actions` (callables); size **`default`** 24px / `medium` 20px (form sections) / `compact` 16px (dense columns); radius `default`/`small`; `content_wrap`, `content_flush`, `actions_flush` | Standalone unit; flat, add `class => 'shadow-raised'` to lift | `card` |
| `card-product` (+ `-horizontal`, `-compare`, `-cycle`, `-testimonial`, `-treatment`) | `name`, `href`, `image`, `price`, `base_price`, `pill`, `cart` | Shop and marketing cards; product grid: `shop-grid` in `views/pages/shop.php` | `card-patterns` |
| `facts` | layout `inline`/**`grid`**/`rows`; `columns` 2/3; `text_size`, `value_tone` | Label–value pairs | `facts` |
| `badge` | tone **`neutral`**/`info`/`attention`/`positive`/`negative`; variant **`outline`**/`solid` (counts); size **`sm`** 20 / `md` 24 / `lg` 28; `icon`, `icon_only`, `count` | Read-only status or category | `badge` |
| `thumbnail` | type `avatar`/**`product`**; size `24/32/40/48/64/80/full`; `src`, `icon`, `label` | Avatars and product images | `thumbnail` |
| `list-icon` | `items` (icon, text); alignment `center`/`left` | Reassurance points | `list-icon` |
| `list-thumb` | `title`, `items`, `action` or `count`, columns 1/2 | Linked rows with thumbnails | `list-thumb` |
| `timeline` | `items` (`done`, `current`, `icon`, `meta`); size `default`/`compact`, `inline`; `dot` | Numbered steps | `timeline` |

### Navigation

| Component | Options | Use | Demo |
|---|---|---|---|
| `tabs` | variant **`underline`**/`segmented`/`pill`; size default 40 / small 32; mode **`panels`**/`controls`/`links`; item `icon_before`, `count`, `marker`, `divider_before`; `full_width`; tone `inverse` | Switch related panels or views | `tabs` |
| `toggle-collapse` | `controls`, `expanded`; variant `plain`/`filled`; icon `chevron`/`chevron-circle`/`chevron-box`/`plus`; size, `label_size` | Disclosure | `toggle-collapse` |
| `breadcrumbs` | `items`; size `small`/`medium`; tone `inverse` | Hierarchy | `breadcrumbs` |
| `pagination` | `current_page`, `total_pages`, `page_url`; size medium/small | Paged lists | `pagination` |

### Feedback

| Component | Options | Use | Demo |
|---|---|---|---|
| `alert` | tone `neutral`/**`info`**/`attention`/`positive`/`negative`; `text` (omit for one line); `action` (button config) or `link` (`label`, `href`; tone color); `dismissible` (info only, not errors); `role` only after a user action | Important messages | `alert` |
| `progress` | `value`, `max`, `value_text`; tone `default`/`attention` | Progress bars | `progress` |
| `empty-state` | `id`, `title`, `text`, `icon`, up to two `actions` | Empty list or page | `empty-state` |
| Loading | `button` `loading`; skeletons with `tone-*` fills | Busy states | `loading` |

### Overlays

| Component | Options | Use | Demo |
|---|---|---|---|
| `modal` | `id`, `title`, `description`, `content`, `actions`; trigger `.js-component-modal-open` + `aria-controls` | Short review or decision | `modal` |
| `drawer` | same as modal; position **`right`**/`bottom` | Previews and supporting details | `drawer` |
| `dropdown` | `groups` (items: `icon`, `href`, `destructive`, `modal`); placement, align; trigger `button/text/icon`; `trigger_color` | Action menus | `dropdown` |
| `tooltip` | `text`, placement, trigger `button/text/icon` | Desktop-only supporting text; never essential info | `tooltip` |

### Dashboard

| Component | Options | Use | Demo |
|---|---|---|---|
| `dashboard/header` | `title`, `description`, `actions` (button configs), `avatar` | App page heading; pass as `$page_header` to `layout-app.php` | `dashboard-header` |
| `dashboard/queue-list`, `dashboard/queue-sections`, `dashboard/follow-up-row` | see [queue-components.md](docs/queue-components.md) | Queue rows | `queue-row` |

### Marketing

| Component | Options | Use | Demo |
|---|---|---|---|
| `google-review` | variant `stacked`/`inline`/`badge`/`seal` | Social proof | `google-review` |
| `marquee` | `render_items`, `speed`, `autoplay`, `fades` | Scrolling tracks | `marquee` |
| `headline` | `title`, `title_size` small/large, `is_page_title`, alignment, `topic`, `subtitle`, `actions` | Public section headings | `views/pages/shop.php` |

### Not documented yet

Sidebar, Header, Toasts, Forms & Validation, Data Tables, Dashboard Summary. Ask before inventing a pattern; propose
the smallest extension first.

---

## Keeping this file in sync

Update DESIGN.md in the same change when any of these change:

- A token in `assets/css/foundations.css` (or its deep doc in `docs/*-tokens.md`).
- A component's options (its `Data:` docblock) or a demo file name.
- A section added to or removed from `includes/design-sections.php`.

Keep entries to one line of options; the docblock holds the full contract.
