# Handover: Dashboard Orders (build)

Build the missing Orders stage of the dashboard: Products → **Orders** → Follow-ups → Assessments.
Flow, handoffs and gaps: `docs/flow-dashboard-operations.md`. Read it first; this file only lists the work.

A separate reviewer checks the result against this file, so tick each task's **Done when** literally and report as
described in section 5.

## 1. Rules (keep them)

- Read `AGENTS.md`, `docs/design-reference.md`, `docs/conventions-classes.md`, `docs/conventions-icons.md` and
  `docs/copywriting-dashboard.md` before writing markup or copy.
- **PHP 7.4**: no `match`, `?->`, named arguments, union types or other PHP 8 syntax. Run `php -l` on every
  PHP file you touch and check `/Applications/MAMP/logs/php_error.log` for new lines.
- **No builds**: never run `npm run build:css` or any build/lint. Before using a Tailwind class, grep
  `assets/build/app.css` for it; use only classes that already exist there.
- **No new CSS or JS files, no new dependencies.** Reuse dashboard components (`views/components/dashboard/`,
  `component(...)`). If something truly can't be built without CSS/JS, stop and list it under "Needs approval"
  in your report instead of adding it.
- Session demo only, no database. Follow the existing data/state split: `includes/<name>-data.php` (seed) and
  `includes/<name>-state.php` (session, lookups, POST).
- Formatting: 2 spaces, aligned `=` / `=>`, 100–120 char lines, trailing commas in multiline arrays.
- Don't rename or reorder unrelated classes, array values or files. Don't touch the uncommitted work already in
  the tree (`assessment.php`, `assessments-state.php`, `layout-dashboard.php`, `workflow-list-sidebar.php`)
  beyond what a task below needs.
- Mockup content must be complete and realistic (Malaysian names, RM prices, real dates from day offsets). No
  "Lorem", "TBD" or placeholder rows.

## 2. Data decisions (locked)

- Order IDs already exist as `order_id` on follow-up records in `includes/follow-ups-data.php` (24 unique `RR-#####`
  IDs). **Every one of them must exist as an order**, with the same patient and product. Don't change follow-up
  seed data.
- Add a few orders with **no follow-up yet** (packing or on the way) so every delivery status shows.
- Dates are day offsets from today, like the follow-ups seed (`delivered => -83`).
- One order can hold several items; follow-up chains stay one per `order_id` + `product_id`.
- Prescription items on an order point at the prescription they used (`prescription_id`, e.g. `RX-2990`); Basic
  items don't.
- The chain for an order comes from the follow-ups session (`$chain_of` / `chains` in
  `includes/follow-ups-state.php`), not from a copy in the orders data.

Suggested order fields (adjust if the code shows a better fit, and say why):

| Field | Meaning |
|---|---|
| `id` | `RR-#####` |
| `patient_id` | `PT-####`, must exist in the follow-ups or patients data |
| `items` | List of `product_id`, `qty`, `price`, `prescription_id` (`''` for Basic) |
| `placed`, `delivered` | Day offsets; `delivered` is `''` until delivered |
| `delivery` | `packing`, `shipped` or `delivered` |
| `courier`, `tracking` | Shown once shipped |
| `cycle` | Order number for this product (matches the follow-up `cycle`) |
| `source` | `shop`, `care_plan` or `refill` |

## 3. Tasks

### T1. Orders data and state

- Add `includes/orders-data.php` (seed) and `includes/orders-state.php` (session store, reset with `?reset=1`,
  lookups: by ID, by patient, by product; total; follow-up chain per item).
- **Done when**: all 24 `RR-` IDs from the follow-ups seed resolve to an order with the same patient and product;
  `php -l` passes; a small check script (in your report, not committed) prints any mismatch and prints none.

### T2. Orders list (`/dashboard/orders`)

- `views/pages/dashboard/orders.php`, `$page_current = 'orders'`.
- **Layout: the `datatable-base` pattern** (`/dashboard/datatable-base/`, rendered by `$render_overview_table` in
  `views/pages/dashboard/ui-overview.php`). It is not a component: copy its `data-table-*` markup (toolbar, header,
  rows, mobile expandable record, pagination) into `orders.php`. Don't extract a shared component and don't
  change `ui-overview.php`.
- Columns: Order (ID above patient name) · Items (product name × qty, Rx badge for prescription items) · Placed ·
  Delivery (badge) · Follow-up (status of the latest chain, e.g. "Due today", "With doctor", "Done"; "—" before
  delivery) · Total (RM) · Actions (**View** only).
- Orders are read-only: no Refund action, no row checkboxes, no bulk actions.
- Toolbar: search (order ID or patient), delivery status filter (All · Packing · On the Way · Delivered),
  Prescription only switch, sort by date. Default: newest first. Server-side `GET`, like the datatable demo.
- Pagination: 10 per page (same helper logic as the demo), keeping filters in the page links.
- Empty result: the demo's "No matching rows." pattern, with copy from `docs/copywriting-dashboard.md`.
- **Done when**: page renders at 360px and desktop with no horizontal scroll; the mobile record summary expands;
  every seed order is reachable via pagination; each filter and the sort change the list.

### T3. Order detail (`/dashboard/order?id=RR-#####`)

- `views/pages/dashboard/order.php`, `$page_current = 'orders'`, 404 state for an unknown ID (same as
  `product.php`).
- Sections:
  - Summary: patient (link to `/dashboard/patient?id=` when the patient exists there), placed, total, source.
  - Items: product (link to `/dashboard/product?id=`), qty, price, prescription (ID, status, link to its
    assessment review via `prescription_of` / `assessment_prescription_for()`).
  - Delivery timeline: Placed → Packing → Shipped → Delivered with dates, courier and tracking.
  - Follow-ups: per item, the chain from the follow-ups session (attempt, team, outcome, refill, done by, date,
    note) with **Open in Follow-ups**.
- **Done when**: RR-10531 (Aisyah, prescription) and one Basic order both show a full page; links to patient,
  product, assessment and follow-ups all resolve (no `#`).

### T4. Follow-ups deep link

- Follow-ups has no way to open one order today. Add the smallest extension: a `?order=RR-#####` filter on
  `/dashboard/follow-ups` (keep `team` working alongside it), with a visible "Showing order RR-… · Clear" line.
- **Done when**: **Open in Follow-ups** from T3 shows only that order's rows; Clear returns to the full queue;
  existing team filter and Record drawer still work.

### T5. Product → its orders

- On `/dashboard/product?id=`, add a **Recent Orders** card (latest 5: order ID, patient, date, delivery
  status) with **View All Orders** linking to `/dashboard/orders?product=PRD-###`. Support that `product`
  filter in T2 (shown as a "Product: … · Clear" line above the table).
- **Done when**: PRD-006 shows its orders; a product with no orders shows a short empty state
  (`directory-empty` component if it fits).

### T6. Follow-up row → order (and assessment)

- In `follow-up-row.php` / `follow-up-drawer.php`, make the order number link to the order detail. For
  prescription rows, add the source assessment link (closes the "Follow-up row → assessment" gap).
- **Done when**: every follow-up row's order links to an existing order page.

### T7. Navigation and demo list

- `views/components/dashboard/sidebar.php`: Orders `href` → `asset_url('dashboard/orders/')`,
  `current` → `['orders']`. Don't reorder the nav.
- `includes/demo-pages.php`: add `dashboard/orders` and `dashboard/order` (`query => 'id=RR-10531'`) after
  `dashboard/follow-ups`.
- **Done when**: sidebar highlights Orders on both pages; demo nav opens both.

### T8. Docs

- `docs/flow-dashboard-operations.md`: update the Orders bullet, Stages, Handoffs and Gaps statuses to match what
  you built; add a Changelog line. Leave "Refill order opens the next chain" and "`suggest` visible to staff" as ❌
  (out of scope).
- **Done when**: no row in that file claims ✅ for something not built.

### T9. Delivery updates by Operations (Packing → On the Way → Delivered)

Added after T1–T8. Decision (locked): Operations update delivery by hand on the order detail. There is no courier
or shop webhook. Delivered is the handoff that opens the follow-up chain, so this task closes the
"Order → Follow-up: seed data only" gap in `docs/flow-dashboard-operations.md`.

**Actions on `/dashboard/order?id=`**, next to the delivery timeline, one at a time:

| Status | Action | Fields | Result |
|---|---|---|---|
| Packing | **Mark as Shipped** | Courier (select from the couriers already in the seed), tracking number (required, letters and digits, max 40), shipped date (default today) | Status On the Way; timeline, courier and tracking filled |
| On the Way | **Mark as Delivered** | Delivered date (default today) | Status Delivered; first follow-up opens for every item |
| Delivered | None | — | — |

- Dates can't be in the future or before the previous step (shipped ≥ placed, delivered ≥ shipped).
- Mark as Delivered can't be undone in the demo. Say so next to the button ("Opens the first follow-up for each
  item."). If the dashboard already has a confirm modal pattern that needs no new JS (e.g. the assessment
  Release modal), reuse it; otherwise a plain submit with that line is enough.
- POST is handled in `includes/orders-state.php`, only when `$orders_read_only` is not set. Use a session token
  like Follow-ups, then redirect back to the order (POST → redirect → GET) with a flash shown through the
  `alert` component. Errors keep the entered values and show the message by the field. Copy follows
  `docs/copywriting-dashboard.md` (e.g. "RR-10620 marked as shipped.", "RR-10620 delivered. First follow-up due
  24 Dec 2026.").
- Remove "Read-only" from the doc headers of `orders-data.php` and `orders-state.php`.

**Opening the follow-up chain** (Mark as Delivered), one new record per order item in `$_SESSION['follow_ups']`:

| Field | Value |
|---|---|
| `id` | Next `FU-` ID, same rule as `$next_record_id` in `follow-ups-state.php` |
| `parent_id` | `''` |
| `patient_id`, `order_id`, `product_id` | From the order and item |
| `delivered` | The delivered date |
| `cycle` | The item's `cycle` |
| `journey_start` | Earliest `journey_start` of the patient's existing chains for that product, else the delivered date |
| `attempt`, `team` | `1`, `ops` |
| `due` | `delivered` + `follow_up_interval($product, rules.default_interval)` |
| Other fields | `$follow_up_blank` |

- Put the record-building logic in `includes/follow-ups-state.php` as a pure function (inputs: records, order,
  item, products, rules → new record), guarded by `function_exists` like the others. `orders-state.php` calls it
  and writes the result. Don't copy follow-up rules into Orders.
- Skip an item if a record with the same `order_id` + `product_id` already exists (double submit, back button).

**Patients missing from Follow-ups (will crash otherwise)**: RR-10618 (PT-1002) and RR-10620 (PT-1001) belong
to patients that aren't in `follow-ups-data.php` `patients`. `includes/follow-up-item.php:15` and
`views/pages/dashboard/follow-ups-alt.php:60` read `$config['patients'][...]` with no fallback. Make
`follow-ups-state.php` fill missing patient IDs from the patient directory (`dashboard-patients-data.php` plus
`$_SESSION['dashboard_patients']`): name and phone. The directory has no `sex`, so the avatar must fall back to a
neutral one without notices. Don't change the follow-ups seed.

**Keep resets in sync**: a delivered order without its chain (or a chain whose order went back to Packing) is a
broken demo. `?reset=1` on Orders and **Reset Demo** on Follow-ups each reset both sessions, and a reseed of
either (seed data changed) clears the other so it reseeds too.

- **Done when**:
  - RR-10620: Mark as Shipped → On the Way with courier and tracking; Mark as Delivered → Delivered. The order's
    Follow-ups section shows a new ops record due on delivered + interval.
  - That record appears on `/dashboard/follow-ups` (Upcoming) with the PT-1001 patient's name from the directory; WhatsApp and the Record drawer
    work; `/dashboard/follow-ups-alt` and `/dashboard/patient?id=PT-1001` render it with no notices.
  - RR-10619 (two items) → Delivered opens two chains.
  - Resubmitting the Delivered POST adds no second chain.
  - Empty tracking, a future date, or delivered before shipped → error, nothing changes.
  - Reset on either page returns RR-10620 to Packing and removes the added chain.
  - Orders list, product Recent Orders and the patient page show the new status without other changes.
  - `docs/flow-dashboard-operations.md`: Order → Follow-up handoff and the Stages row updated; Changelog line.

### T10. Refill order closes the loop

Added after T9 (merged). Today a refill stops at Send Refill Link: no order is created, so the next follow-up
chain only exists in seed data. T10 creates the refill order; T9's Ship → Deliver then opens the next chain.
This is the last required task for the flow. Everything else in `docs/flow-dashboard-operations.md` → Gaps
stays backlog.

**Decision (locked)**: checkout doesn't write orders, and `/account` doesn't read them. So the patient placing
the refill is simulated in the dashboard, like the assessment `demo_reply` action ("Demo only: stands in for the
patient's answer"). The button is clearly marked as a demo stand-in.

**Where**: every follow-up row and drawer that shows **Send Refill Link** (`refill_href` in
`includes/follow-up-item.php`) also gets **Place Refill Order** (demo). That covers:

| Product | When the button shows |
|---|---|
| Prescription Required | Refill request approved (Refill Approved) |
| Basic | Chain closed Going Well with Wants Refill or Not Yet |

Needs Renewal, Stopping, open records and prescription rows without an approval: no button.

**What it creates** (one new order in `$_SESSION['orders']`):

| Field | Value |
|---|---|
| `id` | Next `RR-#####` (highest existing + 1) |
| `patient_id` | From the follow-up record |
| `items` | One item: the record's product, `qty` 1, `price` from `dashboard-products-data.php`, `cycle` = the record's `cycle` + 1, `prescription_id` = the approved prescription's ID for Prescription Required, else `''` |
| `placed`, `packing` | Today |
| `shipped`, `delivered`, `courier`, `tracking` | `''` |
| `delivery`, `source` | `packing`, `refill` |

- **Don't touch the prescription's `used`.** Approve Refill already adds one (`follow-ups-state.php:514`). The
  order uses that approval.
- **One refill order per chain**: store the new order ID on the follow-up record (new field `refill_order`, `''`
  by default in `$follow_up_blank`). When it's set, the row and drawer show "Refill order RR-…" linking to the
  order instead of the button. A replayed POST creates nothing.
- POST action `refill_order` on `/dashboard/follow-ups`, handled in `includes/follow-ups-state.php` with its
  existing token, POST → redirect → GET, and the existing flash. Keep the current `team` and `order` filters in
  the redirect.
- Build the order in a pure function (inputs: orders, record, product, prescription ID, today → new order),
  guarded by `function_exists`, in a place both states can load without a circular `require`
  (`orders-state.php` already loads `follow-ups-state.php` read-only). Don't copy order rules into Follow-ups.
- Flash: "Refill order RR-10621 placed for Arjun. Mark it shipped from the order." with a **View Order** link
  (copy per `docs/copywriting-dashboard.md`).
- After that, nothing new: T9's Mark as Shipped → Mark as Delivered opens the next chain with the item's
  `cycle` and the earliest `journey_start` of that product.

- **Done when**:
  - Arjun, FU-3011 (RX-2990 refill request on RR-10388, cycle 1): Approve Refill → **Place Refill Order** → new
    order in Packing, PRD-006 × 1, `cycle` 2, `prescription_id` RX-2990, source Refill. RX-2990 `used` is
    the same before and after Place Refill Order.
  - That order: Mark as Shipped → Mark as Delivered → a new ops chain with that cycle and Arjun's original
    `journey_start`, visible in Follow-ups, the order, the patient page and the product's Recent Orders.
  - Basic: FU-3027 (PT-1012, PRD-001, Wants Refill, cycle 1) → Place Refill Order → order with cycle 2 and no
    `prescription_id`, then the same Ship → Deliver → next chain. FU-3026 (Not Yet) also shows the button.
  - Clicking or replaying the POST again creates no second order; the row shows the "Refill order RR-…" link.
  - Aisyah's, Daniel's and Siti's prescription rows (no prescription, Approve disabled) never show the button.
  - Reset on Orders or Follow-ups removes the refill order, the `refill_order` value and any chain it opened.
  - Docs: in `docs/flow-dashboard-operations.md`, Handoffs "Follow-up → Order (Basic)" and "Refill request →
    Order" and Gaps "Refill order opens the next chain" updated (✅ for the demo stand-in, with a note that real
    checkout doesn't write orders); same gap line in `docs/patient-journey-simple.md`; Changelog lines.

## 4. Out of scope

- Creating, editing, cancelling or refunding orders. Delivery status is the only thing Operations can change
  (T9). The only order Operations create is the demo refill order (T10).
- Real checkout writing orders; `/account` Order Refill creating an order; `/account` reading order status.
- Moving a delivery status back (e.g. Delivered → On the Way).
- A refill order opening the next follow-up chain.
- Showing `suggest` to staff.
- Payments, invoices, stock deduction, real courier tracking.

## 5. Report (for the reviewer)

End with:

1. Files added / changed, one line each on what changed.
2. Commands run and their output (`php -l …`, the T1 check script, `tail` of `php_error.log`).
3. URLs to open: orders list, two order details (prescription and Basic), follow-ups with `?order=`, PRD-006.
4. Each task T1–T10: done / partial / skipped, with the reason for anything not done. For T9 and T10, list each
   **Done when** line with what you did to check it.
7. Any file you changed that this spec didn't ask for, and why. Don't leave changes out of the report.
5. **Needs approval**: any CSS/JS you wanted but didn't add.
6. Assumptions you made where this file was unclear.
