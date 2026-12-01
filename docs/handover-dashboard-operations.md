# Handover: Dashboard operations (complete the flow)

Fix the findings in `docs/audit-dashboard-operations.md` so the dashboard flow
Products → Orders → Follow-ups → Doctor → Assessments → Patients agrees with itself in one session.
Read the audit first. Each task names its finding (F1–F10); the audit has the reproduce steps and evidence lines.

A separate reviewer checks the result against this file, so tick each task's **Done when** literally and report as
described in section 5.

## 1. Rules (keep them)

- Same rules as `docs/handover-orders.md` section 1: read `AGENTS.md` and the design/convention/copy docs before
  markup or copy; **PHP 7.4** syntax only, `php -l` every touched file, check `/Applications/MAMP/logs/php_error.log`;
  no builds or lint; only Tailwind classes already in `assets/build/app.css`; no new CSS/JS files or dependencies.
- Session demo only, no database. Keep the `includes/<name>-data.php` (seed) / `includes/<name>-state.php`
  (session, lookups, POST) split. Shared decisions are pure functions guarded by `function_exists`.
- **One rule, one place.** When a form button and its POST handler need the same decision (eligibility, status),
  both call the same function. Never copy a rule into a second state file.
- Formatting: 2 spaces, aligned `=` / `=>`, 100–120 char lines, trailing commas in multiline arrays.
- Copy follows `docs/copywriting-dashboard.md` (staff) and `docs/copywriting.md` (patient pages).
- Each phase ships on its own. Don't start a phase until the previous one passes review.

## 2. Decisions

All decisions were confirmed by the owner on 1 Dec 2026.

| # | Finding | Decision | State |
|---|---|---|---|
| D1 | F1 | A refill placement is valid when its approved prescription is not stopped and `valid_until` ≥ today. Reaching the refill limit **through that approval** stays valid. Placement never changes `used` | Locked |
| D2 | F2 | Product rules that drive operations (`requirement`, `status`, follow-up interval, reminder) are stored in the PHP session. The browser editor may keep `sessionStorage` for display-only fields | Locked |
| D3 | F4 | The Doctors roster shows the **patient's doctor** (longitudinal, from the directory). The assessment's claiming doctor is the **case owner** and shows only on the assessment and patient page, labelled "Reviewing doctor" | Locked |
| D4 | F5 | Renewal with no source prescription for the product still creates the assessment, with `source_prescription` empty and a "No earlier prescription found for this product" note for the doctor. The patient is never blocked | Locked |
| D5 | F6, F7 | The demo account patient is **PT-2001**. Add PT-2001 to the staff patient directory seed. Shop checkout writes a session order for PT-2001. Prescription purchase through the shop stays out of scope (refills keep using Place Refill Order) | Locked |
| D6 | F8 | `suggest` is **display-only** for staff: a badge and line on the chain. No staff task, no public-quiz rewrite | Locked |
| D7 | F9 | Doctor profile edits save to the session (`$_SESSION['doctors']`) and every doctor surface reads the merged list | Locked |
| D8 | F10 | Orders/Follow-ups reset also restores `used` of the prescriptions those follow-ups approved, from the assessments seed. Other assessment work is kept | Locked |

## 3. Tasks

### Phase 1 — Prescription placement and renewal (F1, F5, F10)

#### T1. Revalidate the prescription at refill placement (F1, P0)

- Add one pure function, e.g. `follow_up_refill_placement(array $record, ?array $prescription, string $today): array`
  returning `['eligible' => bool, 'reason' => string]`. It resolves the prescription by the record's saved
  `refill_prescription_id` **and** checks that it belongs to the record's patient and product (D1).
- `$refill_order_status` uses it, so the row and drawer only show **Place Refill Order** when the handler would
  accept it. The `refill_order` POST handler calls the same function before writing.
- Rejected placement: no order, negative flash with an action, e.g. "RX-2990 was stopped on 1 Dec 2026. Send a
  renewal link instead." / "RX-2990 expired on … . Send a renewal link instead."
- An existing `refill_order` on the chain still wins: replay returns "Refill order RR-… is already placed."
- **Done when**:
  - FU-3011 approved → RX-2990 stopped from AS-2990 → the queue row shows no Place Refill Order; a replayed POST
    creates no order and shows the stopped message.
  - Same with `valid_until` moved to yesterday in the session → expired message, no order.
  - A prescription at `used = refills - 1`: Approve Refill (now `used = refills`) → Place Refill Order succeeds;
    `used` unchanged by placement.
  - Second placement returns the existing order ID; `used` is unchanged.
  - Basic refill placement (FU-3027) still works.

#### T2. Carry the originating refill into a renewal (F5)

- **Send Renewal Link** passes the follow-up ID (`?from=FU-####`). The renewal form keeps it in a hidden field.
- The renewal handler resolves the follow-up → patient, product and the prescription for **that product**
  (`assessment_prescription_for` with the product ID), not the patient's latest prescription. Save the follow-up ID
  on the new assessment (`source_follow_up`) and show it on the assessment review as a link back to the chain.
- Missing source prescription: D4.
- Resubmitting the same renewal (same follow-up) returns the existing assessment instead of a second one.
- **Done when**:
  - PT-2001 FU-3001 (PRD-006, RR-10531) → Needs Renewal → renewal submitted → the new assessment's product is
    PRD-006 and its source is the PRD-006 prescription (or the D4 note if none exists in the seed), never RX-2950 / PRD-008.
  - A patient with prescriptions for two products: renewing from each follow-up links to the matching prescription.
  - Resubmitting creates no second assessment.
  - The assessment review links to the follow-up that prompted it.

#### T3. Reset restores prescription usage (F10)

- Orders/Follow-ups reset (`includes/orders-follow-ups-session.php`) restores `used` on every prescription that a
  follow-up approval touched, from the assessments seed (D8). Nothing else in `$_SESSION['assessments']` changes.
- **Done when**: Approve FU-3011 (2 of 5) → Place Refill Order → Reset Demo → Approve FU-3011 again → flash says
  2 of 5. An assessment claimed or decided before the reset keeps its state.

### Phase 2 — Timing and summaries (F2, F3, F4)

#### T4. Product rules reach delivery scheduling (F2)

- Product save also writes the operational fields (D2) to `$_SESSION['product_rules']` (keyed by product ID) through
  a POST to the products state. This touches `assets/js/products.js`: send a **change notice** listing the lines
  before editing.
- Add one reader, e.g. `dashboard_products_live()`, that merges seed + session rules. `follow-ups-state.php`,
  `orders-state.php`, `orders-refill.php` and the product pages read it instead of `dashboard-products-data.php`
  directly where they need interval, reminder, requirement or status.
- Order items keep their stored snapshot (price, requirement at order time). Only new deliveries use the new rule.
- Relabel **Use Category Default** to what it does today: "Use Clinic Default (23 days)" (value from the rules).
- **Done when**:
  - PRD-003 interval 9, reminder 1 → save → ship and deliver RR-10618 today → flash "First follow-up due"
    today + 9 days.
  - Switching back to the default → next delivery uses 23 days.
  - Changing a product to Prescription Required shows the Rx badge on new refill orders only; RR-10618's items
    are unchanged.
  - Product detail, editor and delivery agree after a reload.

#### T5. Chain summary uses the latest attempt by parent link (F3)

- Replace the "largest `FU-` number" pick in the `$chains` loop (`includes/follow-ups-state.php` ~line 751) with a
  pure function that returns the chain's terminal record: the one no other record in the chain names as
  `parent_id`. Reuse it wherever a single "current" record per chain is needed (`follow-ups-data.php` ~line 442).
- **Done when**: PT-1009 RR-10614 on the patient page shows FU-3025 (upcoming second attempt) with the same due date
  as the queue. Retry, doctor escalation, closed chains and two products on one order each show the same record
  on patient page, queue and account.

#### T6. Patients and Doctors read live summaries (F4)

- Needs T5 and D3.
- One function builds a live patient summary (status, next follow-up, pending review) from the assessments,
  follow-ups and orders states. The patient page already does this: extract it instead of writing a second one.
- Patients list filters, the preview drawer, doctor patient rows and doctor totals use that summary. The seed
  directory keeps only identity and doctor assignment.
- Doctor pages label the relationship (D3): roster "Patient's doctor"; the reviewing doctor only on the case.
- **Done when**:
  - AS-3002 claimed → Not Suitable → PT-1004 shows Reviewed in the Patients list, drawer and Safwan's table;
    Safwan's pending count drops by one.
  - A new follow-up or a completed one moves the patient's next follow-up in the list and on the doctor page.
  - `docs/flow-assessment.md` and `docs/flow-dashboard-operations.md` mention the roster rule.

### Phase 3 — Patient identity and commerce (F6, F7)

Start only after D5 is confirmed.

#### T7. Staff can open the demo patient (F7)

- Add PT-2001 to `includes/dashboard-patients-data.php` with the account's name and phone (D5).
- `/account/prescriptions` reads PT-2001's prescriptions from the assessments session (the same lookup the
  dashboard uses), keeping the account sample only for fields the session doesn't have.
- **Done when**:
  - RX-3133 issued on the renewal appears in the account Prescriptions list with its status; stopping it shows
    Stopped there.
  - Staff open PT-2001 from the order, follow-up and assessment, and the back link returns to each origin.

#### T8. Checkout writes one real session order (F6)

- Checkout creates one order in `$_SESSION['orders']` for PT-2001: next `RR-` ID, items with `product_id`, `qty`,
  price snapshot in **RM** (convert from store cents once, in one function), `source` `shop`, `delivery` `packing`.
- Order Received, dashboard Orders and `/account/orders` read that order by its ID. Reloading the confirmation
  doesn't create a second order.
- Shop still sells Basic products only (D5).
- **Done when**:
  - Buy 1 × PRD-001 → Order Received shows the new ID and RM 68.00 → the same order in dashboard Orders and
    account history.
  - Reload confirmation → still one order.
  - Ship → Deliver from the dashboard → a new follow-up chain for PT-2001.

### Phase 4 — Secondary (F8, F9)

#### T9. Staff see the assessment offer (F8)

- Display-only (D6): a chain whose record has `suggest` shows an "Assessment offered" badge and a line on the
  follow-up row, drawer and patient page. Once the patient has an assessment, it reads "Assessment started" with
  the ID.
- **Done when**: a Basic chain with `suggest` shows the badge on all three surfaces; it changes once an assessment
  exists for that patient.

#### T10. Doctor profile save works (F9)

- D7: Edit Doctor posts to a `doctors-state.php` handler (POST → redirect → GET, flash via `alert`). Fix the
  `method="dialog"` form. `doctor.php`, the Doctors directory and `doctor_profiles()` callers read the merged list.
- **Done when**: change Safwan's name → Save Changes → reload → the new name on the detail page and directory;
  validation errors keep entered values.

## 4. Out of scope

- Real sign-in, multiple staff sessions, payments, external messaging, courier tracking.
- Prescription purchase through the shop (D5).
- Rewriting the public quiz or its local registration (D6).
- A staff task queue for assessment offers (D6).
- Visual or accessibility audit.

## 5. Report (for the reviewer)

1. Files added / changed, one line each.
2. Commands run and their output (`php -l …`, `tail` of `php_error.log`, any curl/Playwright walkthrough).
3. Each task: done / partial / skipped, with every **Done when** line and how it was checked.
4. Decisions you followed, and any you had to interpret.
5. **Needs approval**: CSS/JS you wanted but didn't add.
6. Files you changed that this spec didn't name, and why.
7. Docs: `docs/flow-dashboard-operations.md` Gaps and Handoffs rows updated per shipped task, plus a Changelog line.
   Qualify the Product "Set interval" and Patient "live values" claims until T4 and T6 ship.
