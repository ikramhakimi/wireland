# Handover: App layout (`layout-app.php`)

Date: 2026-12-17. Status: **complete, uncommitted.**
- `layout-app.php` is the only layout for `/dashboard/`. `/doctor/` redirects to `/dashboard/assessments/`.
- `layout-dashboard.php` and the sidebar shell were removed.
- All 13 tasks below are done.
- What is left: "Follow-ups after cutover" at the end.

## What exists now

2026-12-19: the app shell is `.app-core` only; the old dark-header layout (`.app-legacy`) and `views/components/app/navigation.php`
were removed. The shell has a sidebar (grouped links from `includes/app-nav.php`) and a main frame: toolbar (optional
breadcrumbs and the page h1, finder, page actions and Create menu), an optional subtoolbar (tabs row), then
`<main id="app-content">`, which scrolls on its own. The heading band (`app-header`) with subtitle and avatar was
removed on 2026-12-19: `$page_subtitle`, `$page_avatar` and the `description`/`avatar` keys of `$page_header` are
gone; `$page_app_header` is now `$page_app_title`; list pages set `$page_full_width`. History below describes the earlier dark-header layout.
Content renders below it, on a white panel by default, on `bg-surface-muted`. `/dashboard/assessments/` runs the full Workflow List
without a panel.

Routing: [index.php](../index.php) sends `dashboard` and `dashboard/*` to `layout-app.php`; `doctor` redirects to `dashboard/assessments/`.

### Files

| File | Role |
|---|---|
| `layout-app.php` | Layout. Reads page vars, renders header + `<main id="app-content">` |
| `includes/dashboard-scripts.php` | Head scripts: shared ones plus per-page ones keyed by `$page_current` |
| `includes/dashboard-nav.php` | Nav links (source of truth). `includes/app-nav.php` flattens and adapts them |
| `includes/app-nav.php` | Nav data: links, Create menu, finder (every type). Layout adds `page_current` |
| `includes/finder.php` | Finder types, searchable text per type (shared with the list pages), result rows, search, counts, exact ID |
| `views/components/app/finder*.php` | `finder` (toolbar form + suggestions listbox), `finder-results` (page and listbox modes), `finder-elsewhere` (other matches row) |
| `views/pages/dashboard/search.php` | Search page (`/dashboard/search/`) and the finder's `?format=suggest` suggestions |
| `assets/js/app-finder.js` | Live suggestions: combobox on the finder input |
| `views/pages/dashboard/assessments.php` | Workflow List in the app layout (moved from `views/pages/doctor.php`). One view per URL (`?view=`) |
| `includes/workflow-list-data.php` | Shared Workflow List data (summary, views, sections, workload, activity) |
| `views/components/dashboard/workflow-view.php` | One assessment queue view (flat list, or headed sections + workload) |
| `views/components/dashboard/workflow-activity.php` | Activity view |
| `views/pages/dashboard/follow-ups.php` | Follow-ups queue in the same pattern: header tabs, nav finder, team filter (underline `tabs` in `$page_tabs_aside`) |
| `views/components/dashboard/queue-list.php`, `queue-sections.php` | Shared queue datatable list and headed sections (see [Queue components](queue-components.md)) |
| `views/components/app/record.php` | Record page frame (`$page_fit`): side column + `app/content-tabs`. Client, Assessment review, Staff member |
| `views/components/app/record-header.php` | Side column header: photo, h1, meta, badges, note, actions, extra slot |
| `views/components/app/content-tabs.php` | Scroll tabs band + dotted card panel (`assets/js/scroll-tabs.js`) |

**Rule (2026-12-21): record pages use `app/record`.** A page about one record (a side column about it, its cards
on the right) renders `component('app/record', ...)` and passes data and slots (`side`, `header.extra`, `after`).
Shell classes are `app-record-*` and `app-content-tabs-*` only: no page-prefixed copies (`client-side`,
`assessment-tabs`, `staff-sidebar`...). Page-prefixed classes are for content unique to that page (e.g.
`assessment-pad`). A spacing or style change to the frame goes into the component, never into one page.

**Rule (2026-12-21): one finder on every app page.** The toolbar finder (`app/finder`) is on every page,
including record pages. It searches clients, assessments, follow-ups, staff, orders, products and treatments
(`includes/finder.php`).
- No scope (default): Enter opens the Search page (`/dashboard/search/?q=`). An exact record ID (e.g.
  `OD-10531`) opens the record; a search that starts with an ID prefix (`CL-`, `AS-`, `FU-`, `OD-`, `PR-`,
  `TRT-`) opens on that type's tab. Tabs: All (5 rows per type, View all) and one per type (every row, Open in
  the list page).
- List pages set `$page_finder = ['scope' => <type>, 'value' => $query]`: Enter filters that list (so `q`
  still combines with the page filters), and a row under the toolbars (`app/finder-elsewhere`) links to the
  other types that also match.
- Suggestions (from 2 characters, every type, up to 3 rows each, the scope first) come from
  `/dashboard/search/?format=suggest`, rendered by `app/finder-results` in listbox mode. Arrow keys move,
  Enter opens, Escape closes. Without JS the form submits as before.
- A list page's search must match on the same `finder_text_*()` as the finder, so both return the same
  records. Follow-ups have no page per record: a result opens the queue searched for its ID.
- Every staff role sees every type (decision 2026-12-21).

2026-12-18: `/dashboard/follow-ups/` moved from the `queue-page` sidebar shell to the Assessments pattern
(`$page_tabs`, `$page_topbar['search']`, `$page_actions`, `$page_panel = false`). The `workflow-list` and
`workflow-list-sidebar` demo pages were removed; their URLs redirect to `/dashboard/assessments/`
(`$retired_routes` in `index.php`).

### Page contract (variables a page sets for `layout-app.php`)

- `$page_title`, `$page_current`: required, same as the dashboard.
- `$page_heading`: renders as `<h1>`. Defaults to `$page_header['title']`, then `$page_topbar['title']`, then
  `$page_title`.
- `$page_heading_id`: optional `<h1>` id for `aria-labelledby`. Defaults to `title_id` from the header, then
  from the topbar.
- `$page_heading_hook`: optional JS hook on the `<h1>`. Defaults to `$page_header['title_hook']`.
- `$page_avatar`: optional thumbnail config beside the heading. Defaults to `$page_header['avatar']`.
- `$page_subtitle`: optional visible text under the `<h1>`. Defaults to `$page_header['description']`.
- `$page_description`: `<meta name="description">` only, as in the dashboard layout.
- `$page_actions`: button configs, `small` by default. Defaults to `actions` from the header, then from the
  topbar.
- `$page_tabs`: tabs config in `mode => links`, default tone, at the bottom of the heading band (white).
- `$page_tabs_aside`: tabs config at the end of the tabs row (from `md`; wraps below the tabs on narrow
  screens), e.g. a filter that scopes the views. It shows even when `$page_tabs` is empty.
- The layout renders the page `<h1>`. Pages do not render their own. View titles inside a page use `<h2>`.
- `$page_header` (the `dashboard/header` config) fills the heading variables above when the page leaves them
  unset.
- `$page_finder` (2026-12-21): `scope` (finder type key) makes the finder filter that type's list page;
  `value` keeps the current search. Without it the finder searches every type. `$page_topbar['search']` was
  removed.
- `$page_topbar` (dashboard config) fills the variables above when the page leaves them unset.
  - The topbar default (Clients title, clients finder, Register Client) is not carried over.
  - `$page_breadcrumbs` (2026-12-19): optional breadcrumbs items at the start of the toolbar (`size => medium`).
    None by default. `$page_back` stays removed.
- Layout flags: `$page_flush`, `$page_panel` (white content area; false = `bg-surface-subtle`), `$page_app_header`,
  `$page_fit` (2026-12-19: the page fills the content area and scrolls its own regions, e.g. Client Details).
  Other pages use the same centred width (`max-w-6xl`);
  `$page_full_width` was removed on 2026-12-17. Pages scroll inside `<main>` (2026-12-19; before that, in the window). `$page_fit_viewport` was removed
  on 2026-12-17 (no page locks to the viewport or scrolls an inner region).

### Component extensions added (all documented in their doc blocks and demos)

- **tabs**
  - `tone => inverse`: underline only, for dark surfaces. Uses `tabs-inverse` in `assets/css/components/tabs.css`.
  - `mode => links`: `<nav>` of `<a aria-current>`, supports dividers and `split_at_divider`.
- **forms/input-group**: `tone => inverse`, finder only, utilities only (no CSS).
- **breadcrumbs**: `tone => inverse` for dark surfaces, utilities only.
- **dashboard/queue-page**: `title_level` (1 or 2). Removed on 2026-12-18 with the Follow-ups move.
- **dropdown**
  - `trigger_icon`: replaces the chevron, e.g. `add-line`.
  - `trigger_class`: extra classes on the trigger. Create uses `focus-visible:outline-white`.

### Decisions made

- Type scale: body has `app-body text-base` (14px base), so shared components match the dashboard.
- The Create menu label is "Create", following docs/copywriting-dashboard.md. Groups:
  - Clinical: Client, Staff (→ staff-edit)
  - Catalog: Product, Treatment, Category
- Create trigger uses `secondary` (tone-800), matching the inverse finder. The user asked for something like
  tone-600. A lighter button color would need new CSS in `button.css` and user approval.
- Settings is a regular nav link after Treatments.
- Nav: links come from `includes/dashboard-nav.php` (task 5). Overview → `dashboard/`; Assessments → `dashboard/assessments/`.
- Tab counts use `color-muted` (3.75:1 on tone-900). The user chose this knowingly.
- Workflow view panels have no `bg-surface`: rows are white cards on the tone-100 page (`$page_panel = false`).
  Other pages get the white content panel by default (task 8).

### Deferred by the user (do not touch unless asked)

- Fonts: the inline `<style>` `.font-sans` and the Google Fonts link are experimental.
- Nav class names (`nav`, `nav-item`, `nav-link`), `hidden!` brand, `px-4 md:px-0`. To become a component later.
- Mobile layout: the user has a separate plan.
- Reset Demo button (white `default` in the dark header): minor, later.

### Open items in the app layout

1. A claim from Open redirects to Mine (`doctor/?case=`), not back to Open.

## Verification habits used

- Pages are checked with `curl` against `http://localhost/wireland/...` and `/Applications/MAMP/logs/php_error.log`.
  No screenshots.
- Refactors are checked with an HTML diff before and after, normalized for whitespace, using a cookie jar and
  `?reset=1` for deterministic demo state.
- Flows are checked by POSTing real forms (claim, release) with the session token.
- The CSS build is never run by the agent. The user runs it; check `assets/build/app.css` for new classes.
- PHP 7 on MAMP: no `match`, no `?->`. Arrow functions are fine.

## Next task: `layout-app.php` as default for the dashboard

Gap today: `layout-dashboard.php` provides these, and `layout-app.php` does not yet:

- per-page scripts (~15, keyed by `$page_current`)
- the topbar (`$topbar`: back, breadcrumbs, icon, search, actions)
- `$page_width_class` / `$page_padding_class` / `$page_fit_class` / `$main_fit_class`
- the full sidebar nav (`includes/dashboard-nav.php`: 9 links; see the audit below)
- skip link, `<meta description>`, demo-nav, the mobile drawer

### Tasklist

**Phase 1: Audit and layout parity (no routing change yet)**

1. ~~Audit every `views/pages/dashboard/*.php` page.~~ Done 2026-12-17. See "Audit: dashboard pages" below.
2. ~~Move per-page script loading into a shared include.~~ Done 2026-12-17.
   - `includes/dashboard-scripts.php` renders every head script for both layouts. `demo-nav.js` stays in
     `layout-dashboard.php` until task 6.
   - Layouts can add always-needed scripts with `$layout_scripts`. `layout-app.php` passes `['overlays']` for
     the Create menu. `doctor` is in the include's modal pages.
   - The 30 dashboard pages are unchanged (normalized HTML diff).
   - `/doctor/` now also loads the dashboard global scripts. It has no console errors, and the Create dropdown
     and the modals work.
3. ~~Support `$page_width_class`, `$page_padding_class` and `$page_fit_class` in `layout-app.php`.~~
   Done 2026-12-17.
   - The layout reads the same page flags as the dashboard: `$page_full_width`, `$page_flush` and
     `$page_fit_viewport`.
   - Full width dropped `max-w-6xl` from both the header and `<main>`. Removed later on 2026-12-17: every page
     now uses the fixed width.
   - Flush drops all `<main>` padding.
   - Fit locks the body to the viewport from lg (`lg:flex lg:flex-col lg:h-dvh`). `<main>` then fills the rest
     (`lg:flex-1 lg:min-h-0`).
   - Flush pages were built for the white dashboard panel, so check their own padding on tone-100 in Phase 2.
4. ~~Map `$topbar` onto the app header.~~ Done 2026-12-17 (see the page contract above).
   - Mapped: title, title_id, actions, and search, which feeds the nav finder.
   - `$page_subtitle` was split from `$page_description`. `views/pages/dashboard/assessments.php` now uses `$page_subtitle`.
   - The `<meta description>` part of task 6 is also done.
   - Back and breadcrumbs: the user chose `breadcrumbs` `tone => inverse` (utilities only, demo in `/design`).
     Back is a text link with an arrow in the same row, before the crumbs. It is not an icon button, so no
     new button color was needed.
5. ~~Build the nav from `includes/dashboard-nav.php`.~~ Done 2026-12-17.
   - `includes/app-nav.php` flattens Overview, the group links and Settings, in the dashboard order. Doctors is
     now in the nav, and Clients comes before Follow-ups.
   - `$link_changes` (keyed by dashboard href) keeps the app's targets: Assessments → `doctor/` (also current
     on `doctor`), and Follow-ups → `?team=doctor`.
   - `current` is now a list. `app/navigation` uses `in_array`, and the layout passes
     `$page_nav_current ?? $page_current`.
   - Checked on every page: the right link is current. Pages not in the nav (flows, ui-overview, workflow-list)
     have no current link, as in the sidebar.
   - The 9 links plus Create and the finder fit in one row at 1152px: the links end at 691px and the actions
     take 337px. Below about 1080px the actions wrap; mobile is the user's separate plan.
6. ~~Add the skip link and demo-nav.~~ Done 2026-12-17. (`<meta description>` was done in task 4.)
   - The skip link, the first focusable element, goes to `<main id="app-content" tabindex="-1">`.
   - The demo-nav markup and script follow the other layouts.
   - Phase 1 is complete.

**Phase 2: Switch and migrate**

7. ~~Add a temporary switch in `index.php`.~~ Done 2026-12-17, ahead of task 5 at the user's request.
   - `?layout=app` renders `dashboard/*` URLs in `layout-app.php` for the rest of the session
     (`$_SESSION['dashboard_layout']`). `?layout=dashboard` switches back.
   - All 30 pages return 200 in the app layout, and the default layout is unchanged.
   - 25 pages show two `<h1>` until task 9.
8. Migrate pages in batches (simple lists → tables → editors → review pages). For each page, curl both layouts,
   diff `<main>` content, and check `php_error.log`. Done 2026-12-17.
   - `<main>` diff, all 30 pages: identical apart from the removed headings and the queue `<h2>`.
   - DOM audit at 1440×900, all pages: no horizontal overflow.
   - Content lines up with the header at 1152px.
   - Fixed: fit pages (the 5 lists) collapsed `<main>` to width 0, because `mx-auto` sits in a flex body.
     `<main>` now has `w-full`. Tables scroll inside, and pagination stays visible.
   - The `product-category-edit` console error ("reading 'querySelector'" in `file-upload.js` via
     `products.js:100`) happens in both layouts. It already existed and is left as it is.
   - Classes left over from the dashboard, harmless in the app layout:
     - `lg:min-h-[calc(100dvh-1.25rem-3.0625rem)]` on client and doctor
     - `lg:top-2.5` sticky on client
     - `lg:min-h-dvh` on the queue, settings and assessment pages
   - Surface, decided by the user: a white content panel by default.
     - `$page_panel`, default `true`, wraps the content in `.app-panel` (`bg-surface border border-line
       rounded-md overflow-clip`). `overflow-clip` keeps the corners without breaking sticky elements.
     - The page padding (`px-4 py-5 md:p-5`, dropped when flush) moved into the panel, as in `dashboard-page`.
       `<main>` keeps the gutter plus `py-6`.
     - Fit pages flex the panel too.
     - `views/pages/dashboard/assessments.php` sets `$page_panel = false`, because the Workflow List is designed for tone-100.
   - Verified at 1440×900 on all pages:
     - the panel lines up with the header (1152px; 1408px plus a 16px gutter when full width)
     - no horizontal overflow
     - fit pages are exactly the viewport, with the table scrolling inside
     - the client sidebar stays sticky
     - the dashboard layout output is unchanged
   - Left as they are:
     - `settings` and `workflow-list-sidebar` have `lg:min-h-dvh` sidebars, so they scroll a little past the
       viewport (the panel is 902px tall under the header).
     - Remove that class when they are restyled.
9. ~~Remove duplicate page headers where the layout now renders the `<h1>`.~~ Done 2026-12-17.
   Every page has exactly one `<h1>` in both layouts.
   - `index.php` picks the layout before the page renders, and exposes `$page_layout`.
   - The 16 `dashboard/header` calls are wrapped in `if (($page_layout ?? '') !== 'app')`. The layout maps
     `$page_header` instead.
   - Pages whose own `<h1>` is the page identity skip that `<h1>` in the app layout and set `$page_heading_id`
     (and `$page_heading` where needed):
     - `client-register`, `assessment-workflow`
     - `client`: the client's name; the card keeps the photo, meta and status
     - `doctor`
   - View titles inside a page become `<h2>` in the app layout, and the layout `<h1>` is the page name:
     - `queue-page` has new data `title_level` (1 or 2), used by `assessments` and `follow-ups`.
     - `workflow-list-sidebar` has an inline `<h1>`/`<h2>` branch.
   - Small fixes:
     - `settings` sets `$page_heading` to "Store Settings" (the section label alone was unclear).
     - `order` moves "Back to Orders" from a header button to `$page_back`.
   - `clients`: its header call is commented out, but `$page_header` still exists. So the app layout shows its
     subtitle and Register Client, matching the dashboard topbar default.
   - Checked in the app layout:
     - one `<h1>` per page
     - no new duplicate ids
     - `aria-labelledby` targets resolve
     - no console errors on assessment, product, follow-ups, settings and order
   - The dashboard layout output is unchanged.
   - These issues already exist in the dashboard and are left as they are:
     - Overview `aria-labelledby="business-title"` has no target.
     - `treatment-edit` has duplicate ids (`treatment-benefits`, …).
   - At cutover (task 12): delete the `$page_layout !== 'app'` branches, the `<h1>` branches and
     `dashboard/header`.
10. Point `/doctor/` nav links and Create items at pages that now render in the app layout.

**Phase 3: Cutover and cleanup (approved by the user: "proceed until done")**

10. ~~Point `/doctor/` links at pages in the app layout.~~ Done 2026-12-17 by the cutover.
    - Nav label and brand are now app-wide (`dashboard.nav.label`, `dashboard.brand.home_label`).
11. ~~Route `dashboard/*` to `layout-app.php` by default.~~ Done 2026-12-17.
    - No fallback round. At the user's request, it went straight to cleanup.
    - The `?layout=` session switch and `$page_layout` were removed.
12. ~~Remove `layout-dashboard.php` and the dashboard shell.~~ Done 2026-12-17.
    - Deleted:
      - `layout-dashboard.php`
      - `views/components/dashboard/{sidebar,menu-toggle,topbar}.php`
      - the "Dashboard Topbar" design section and its registry entry
      - `assets/js/dashboard.js`, whose hooks only existed in the removed shell
    - Its `<script>` tags in `layout-design.php` and `dashboard-scripts.php` were removed too.
    - Removed the `@source "../../layout-dashboard.php"` line from `assets/css/app.css`.
    - The shell had no component CSS of its own (utilities only).
    - Pages:
      - The 16 `dashboard/header` calls and the `<h1>` branches are gone.
      - `queue-page` gets `title_level => 2`.
      - `workflow-list-sidebar` renders an `<h2>`.
      - `client` and `doctor` lost the min-height tied to the dashboard frame.
    - Kept: `dashboard/header`. `layout-design.php` and the design reference use it, and pages still pass its
      config as `$page_header`.
    - Kept: `$page_topbar`, as page config that the layout maps. Renaming it would touch every page for no
      behavior change.
    - Not touched: `dist/`, a committed static export. It still references the old files until it is
      regenerated.
13. ~~Rename `dashboard-body`.~~ Done 2026-12-17.
    - It is now `app-body` (`foundations.css`, `button.css`, `forms.css`, `tabs.css`, and the app and design
      layouts). The rename changed no rules.
    - The user's watcher rebuilt `assets/build/app.css`: 0 `dashboard-body`, 5 `app-body`.
    - Computed sizes are still 13px.

Final check (2026-12-17):
- All 31 app pages render in `layout-app.php`, each with one `<h1>`, and with no PHP errors.
- Public pages and `/design` return 200.
- No console errors on the sampled pages, apart from the existing `product-category-edit` error.

### Follow-ups after cutover

These items already existed or were deferred by the user. They were not done here:
- Mobile: no drawer. The nav scrolls horizontally, and below about 1080px the actions wrap (the user has a
  separate plan).
- The sidebar account menu (profile and log out links, both `#`) has no place in the app header yet.
- Existing bugs:
  - `product-edit` logs an "Array to string conversion" notice in `e()`.
  - The `product-category-edit` console error (`file-upload.js` via `products.js:100`).
  - Overview `aria-labelledby="business-title"` has no target.
  - `treatment-edit` has duplicate ids.
  - `overlays.js` is missing on `datatable-*`, `doctors` and `ui-overview` (audit finding 6).
- `lg:min-h-dvh` sidebars on settings and assessment scroll a little past the viewport.
- `$page_topbar` and `$page_header` could later become the app variables directly (`$page_heading` and so on).

### Audit: dashboard pages (Phase 1, task 1)

Snapshot from 2026-12-17. Later changes: `follow-ups` uses the app header and tabs (no `queue-page`), and
`workflow-list` and `workflow-list-sidebar` were removed (2026-12-18).

Method: every page was fetched with `curl` (cookie jar, `?reset=1`). Scripts were compared against the
`js-component-*` hooks in the rendered HTML. `php_error.log` was checked after each fetch.

Scripts loaded on every dashboard page (not listed per row): `toggle-collapse`, `file-upload`, `image-field`,
`list-field`, `dashboard`, `sales-chart`, `product-spotlight`, `demo-nav`.

Legend:
- Topbar: `default` means the page sets no `$page_topbar`. It gets title "Clients", the clients finder and
  Register Client.
- Layout flags: `flush` = `$page_flush`, `fit` = `$page_fit_viewport` (`full` = `$page_full_width` was removed).
- Heading:
  - `header` = renders `dashboard/header` (an `<h1>`).
  - `own h1` = custom `<h1>` markup.
  - `queue-page` = the `<h1>` comes from `dashboard/queue-page`.
  - `none` = no `<h1>`. The section's `aria-labelledby` points at the topbar title `<div>`.

| Page | `page_current` | Topbar | Layout flags | Heading | Page scripts (needed) | Notes |
|---|---|---|---|---|---|---|
| `dashboard.php` (Overview) | `dashboard` | default | — | header | — | Uses the global `sales-chart` and `product-spotlight` |
| `assessment-workflow` | `assessment-workflow` | default | — | own h1 | `workflow-review` | |
| `assessment` | `assessments` (+ `$page_nav_current`) | default | flush | header + avatar | `assessment-ask`, `assessment-preview`, `tabs`, `modal`, `overlays` | Ask/preview/tabs/modal hooks depend on state |
| `client-register` | `clients` | back + breadcrumbs, finder (every type, 2026-12-21), no actions | — | own h1 | — | `overlays` and `ui-overview-table` loaded, not used |
| `client` | `clients` | back + breadcrumbs, finder (every type, 2026-12-21), no actions | flush | own h1 | — | Same unused scripts as client-register |
| `clients` | `clients` | title + finder | flush, fit | none | `overlays`, `ui-overview-table` | Header call is commented out |
| `datatable-base` | `datatable-base` | default | — | header (via ui-overview) | `ui-overview-table`, **`overlays` missing** | |
| `datatable-thumbnail` | `datatable-thumbnail` | default | — | header (via ui-overview) | `ui-overview-table`, **`overlays` missing** | |
| `flow-*` (4 pages) | `flow-*` | default | — | header | `mermaid`, `flow-diagram` | |
| `follow-ups` | `follow-ups` | default | flush | queue-page | `drawer` | |
| `order` | `orders` | default | — | header + actions | `modal` when shipped | Uses `$order_delivery_confirmation`. `ui-overview-table` loaded, not used |
| `orders` | `orders` | title + finder | flush, fit | none | `ui-overview-table` | |
| `product-categories` | `products` | default | — | header + actions | `products` (+ JSON data) | `modal`, `overlays`, `ui-overview-table` loaded, not used |
| `product-category-edit` | `products` | default | — | header + `title_hook` | `products` | Same unused scripts. JS renames the title |
| `product-edit` | `products` | default | — | header | `products`, `overlays` | **PHP notice** (see finding 7) |
| `product` | `products` | default | — | header + actions + `title_hook` | `products`, `modal` | JS renames the title |
| `products` | `products` | title + finder + 2 actions | flush, fit | none | `products`, `overlays`, `ui-overview-table` | `modal` loaded, not used |
| `settings` | `settings` | default | flush | header (nested) | — | The header sits inside the settings sidebar column, not at the top |
| `staff` | `staff` | title + finder + Add Staff | flush, fit | none | `ui-overview-table`, `staff-access`, **`overlays` missing** | Was `doctors` (renamed 2026-12-17) |
| `staff-edit` | `staff` | default | — | header | `staff-access` | `ui-overview-table` loaded, not used. Was `doctor-edit` |
| `staff-member` | `staff` | back + breadcrumbs + Edit Staff | flush | own h1 | — | `ui-overview-table`, `staff-access` loaded, not used. Was `doctor` |
| `treatment-edit` | `treatments` | default | — | header | `repeater`, `tabs`, `overlays` | |
| `treatments` | `treatments` | title + finder + Create | flush, fit | none | `overlays`, `ui-overview-table` | `repeater` and `tabs` loaded, not used |
| `ui-overview` | `ui-overview` | default | — | header | `tabs`, `ui-overview-table`, **`overlays` missing** | |
| `workflow-list-sidebar` | `workflow-list-sidebar` | default | flush | own h1 | `modal`, `overlays` | |
| `workflow-list` | `workflow-list` | default | — | header + actions | `modal`, `overlays`, `tabs` | |

#### Findings

1. **The nav has 9 links, not ~18.**
   - `includes/dashboard-nav.php` holds Overview, Assessments, Clients, Follow-ups, Doctors, Orders, Products,
     Treatments and Settings. Dev pages (System, Flows) live in demo-nav.
   - `includes/app-nav.php` already has 8 of them. Only Doctors is missing.
   - The two files use different `current` keys:
     - app-nav: one string, e.g. `overview` or `doctor`.
     - dashboard-nav: an array, e.g. `['dashboard']` or `['assessments']`, plus
       `$page_nav_current`.
   - Task 5 is therefore mostly about current-matching, not fitting links.
2. **21 of 30 pages use the default topbar.**
   - It shows the title "Clients" on every page, the clients finder and Register Client.
   - It works as a global finder plus a global action. The app nav finder and the Create menu already cover both.
   - Only 5 list pages (clients, doctors, orders, products, treatments) set a page-scoped finder with `value`.
3. **The 5 list pages have no `<h1>`.**
   - Their `<section aria-labelledby>` points at the topbar title `<div>` (`clients-title`, `orders-title`, …).
   - The app `<h1>` fixes this, but the layout needs a heading id (e.g. `$page_heading_id`). Otherwise the
     pages must change their `aria-labelledby`.
4. **Duplicate headings in the app layout:**
   - 17 pages render `dashboard/header`.
   - 5 render their own `<h1>`.
   - 2 get one from `queue-page`.
   - Special cases for task 9:
     - avatar: `assessment`
     - `title_hook` for live JS renaming: `product`, `product-category-edit`
     - header nested in a column: `settings`
     - header buttons: `order`, `product`, `product-categories`, `workflow-list`
5. **`$page_description` has two meanings.**
   - `layout-dashboard.php` uses it only for `<meta description>`.
   - `layout-app.php` renders it visibly.
   - Some pages set meta-only text that should not become a subtitle, e.g. "Read-only client record." or
     "Assessment review.".
   - **Decided 2026-12-17: split it.** `$page_description` becomes meta only, in both layouts. A new variable
     (e.g. `$page_subtitle`) holds the visible subtitle under the app `<h1>`. Implement it in task 4/6 and move
     `views/pages/dashboard/assessments.php` to the new variable.
6. **Script gaps and dead conditions** (they exist before this work and are not fixed here):
   - `overlays.js` is missing on `datatable-base`, `datatable-thumbnail`, `doctors` and `ui-overview`, which
     render dropdown and tooltip hooks.
   - `$refill_reviews` is set by no page, so its `drawer.js` condition is dead.
   - Several pages load scripts they do not use, because the conditions are keyed by `page_current` and detail
     pages share their list page's key.
   - For task 2, keep the output identical first and fix the gaps in a separate step.
7. **PHP notice:** `dashboard/product-edit/?id=PR-001` logs "Array to string conversion" in `e()`
   (`includes/functions.php:6`). It was already logged on 2026-12-11.

### Recommended model and effort

| Phase | Model | Effort | Why |
|---|---|---|---|
| 1 (audit, parity, nav proposal) | Opus 5.5 | high | Cross-cutting decisions, many files, needs judgment |
| 2 (per-page migration) | Sonnet 5.5 | medium | Repetitive once the pattern and checks are set |
| 3 (cutover, cleanup) | Opus 5.5 | medium | Deleting shared code needs care, but scope is clear |
