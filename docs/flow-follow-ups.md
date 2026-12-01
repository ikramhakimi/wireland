# Follow-ups Flow

The [Follow-ups queue](http://localhost/wireland/dashboard/follow-ups/) coordinates post-delivery contact,
doctor review and repeat orders. This document covers the current session demo and defines the changes
needed across Orders, Treatment, Assessments and checkout.

## Current flow

1. **Delivery opens the chain.** Operations marks a Packing order Shipped, then confirms delivery.
   Delivery creates one Operations record per distinct order and product, regardless of quantity.
   The first due date is delivery plus the positive product-specific interval or the 23-day clinic
   default. A retry or escalation stays on the same order and product. A delivered refill starts a
   new chain.
2. **Staff triage the queue.** A sidebar (Browse Queue on mobile) holds search, the views Action
   Needed (Overdue and Due Today), Upcoming and Completed, team links and Reset Demo, in Kuala Lumpur
   time. Search matches the patient name, follow-up ID, patient ID or order ID. An `?order=` link from
   Orders, the patient record or an assessment pins the queue to one order, opens the first view with its
   follow-ups and shows the full completed history; Show All Follow-ups clears it. Otherwise Completed
   shows the last 14 days. Each card links its order and, for a prescription item, its assessment. The
   drawer shows contact history, internal notes and any patient summaries. `/dashboard/follow-ups-alt/`
   redirects here with its query string.
3. **Staff contact the patient and save an outcome.** WhatsApp opens a prefilled message. Staff send it
   outside the app and separately save the outcome. Each save closes that record and creates a
   successor when required. An Operations handoff can move out of view while the Operations filter
   remains selected.
4. **The patient can also check in through Treatment.** The check-in is allowed once per chain when
   an Operations contact is due or overdue, after Going Well with a prescription refill still
   pending, or after the chain ends with No Reply. It requires the configured answers, a refill
   choice and at least two photos. The dashboard receives the answers and photo count. Stopped use,
   worsening or reported side effects create a doctor review due today. A prescription refill
   requested without a flagged issue creates a doctor record labelled Needs Approval.

### Outcome and handoff

| Owner and action | Result in the current demo |
|---|---|
| Operations or Doctor · **Going Well** | Closes the record with Wants Refill, Not Yet or Stopping. Basic products with Wants Refill or Not Yet qualify for the refill action on a terminal record. Ordinary Going Well alone does not approve a prescription refill. |
| Operations · **Needs Doctor** | Requires an internal note. Opens a Doctor record due today with the handoff context. |
| Doctor · **Review Again** | Requires an internal note and a 7-, 14- or 30-day interval. Opens a Doctor successor. This preserves a pending refill request when the decision is made from Needs Approval. |
| Operations or Doctor · **No Reply** | For a regular contact, opens another attempt with the same team in three days. Attempt three closes the chain. The Needs Approval decision form does not offer No Reply. |
| Doctor · **Approve Refill** | Requires an eligible covering prescription. Saves its ID on the approval and counts one prescription use immediately. The completed record can offer Send Refill Link and Place Refill Order (Demo). |
| Doctor · **Needs Renewal** | Available when the refill cannot be approved. Requires an internal note and has a default patient summary. Completed offers Send Renewal Link with the originating follow-up ID. If a doctor stops the latest covering prescription, open refill requests for its affected products close as Needs Renewal. |

### Refill and renewal

- **Demo order placement.** The Completed action creates a Packing order and links it back to the chain.
  A repeated placement returns the existing order. For a prescription item, the shared queue and POST
  eligibility logic checks the exact approved prescription for coverage, stop status and date validity.
  An approval that used the final allowance can still be placed while the prescription remains valid.
  Placement does not debit another use.
- **Patient purchase.** The refill WhatsApp link and Treatment button route to a product page. That
  storefront checkout currently saves its own receipt payload. The dashboard demo placement is the
  path that creates the operational refill order.
- **Renewal.** The linked renewal route resolves the originating follow-up for the account patient,
  scopes the form to its product, and allows one submission per originating follow-up. It can open
  without a covering prescription. The submission goes to the Assessments queue for review.
- **Demo state.** Orders, Follow-ups and Assessments depend on the current browser session. Reset Demo
  clears Orders and Follow-ups together and restores the usage baseline for prescriptions touched by
  those approvals. Treat the seeded WhatsApp links and patient records as demo data.

## Gaps and proposed changes

P0 blocks use as a real prescription refill workflow. P1 can lose or misroute work. P2 improves
operational clarity. These are implementation proposals with acceptance criteria.

| Priority | Gap | Proposed change and acceptance criteria |
|---|---|---|
| P0 | **Patient checkout is disconnected from refill approval and fulfilment.** Treatment shows Order Refill after any self check-in that ends in a qualifying display state. The button does not verify a saved approval. The storefront checkout does not consume that approval or write the dashboard order. | Derive the Treatment CTA from the same eligibility rules as the queue. Carry a patient-bound refill approval through checkout and revalidate it server-side against the patient, product, exact prescription, validity and existing order. Define reservation and release for abandoned approvals, since approval currently counts a use. Verify unapproved, expired and stopped cases, the final valid allowance, repeated checkout, and that one valid purchase appears in Orders with exactly one usage debit. |
| P0 | **Patient and staff access are demo-scoped.** A Team filter changes visibility, and the refill handler acts on a session token and record state. Production needs real actor and patient ownership. | Authorize staff actions by capability and queue ownership and authorize patient check-in, renewal and purchase against the signed-in patient on every write. Keep actor IDs and timestamps in durable history. Verify cross-patient requests and Operations attempts to record a doctor-only decision are rejected. |
| P1 | **A completed contact can still have outstanding work.** Unplaced approvals and unsent renewal links disappear from the default Completed view after 14 days. Opening WhatsApp leaves no recorded handoff. | Surface pending refill and renewal work until it is placed, handed off or resolved. Give staff a way to record that an external message was sent without assuming that opening WhatsApp sends it. Link directly to a new doctor record from the handoff confirmation. Verify an unresolved record remains discoverable on day 15. |
| P1 | **Some refill intents are lost at clinical review.** A check-in with both a clinical issue and Wants Refill creates a regular doctor task. The successor has no refill request, and the one-check-in guard prevents the patient from reopening it by submitting again. An approved refill blocked later at placement has a reason label but no renewal transition from that completed approval. | Preserve refill intent separately from the clinical outcome. After review, give the doctor an explicit way to approve, defer or request renewal. For a blocked unplaced approval, expose a renewal path that retains the chain context. Verify clinical issue plus Wants Refill, Review Again, and stop or expiry between approval and placement. |
| P1 | **Patient summaries can select a closed parent as the latest attempt.** The shared summary uses the largest numeric ID. On RR-10614, open attempt FU-3025 points to closed parent FU-3029, which has the larger ID. | Use the terminal record in the parent chain for all summaries. Verify the patient detail and queue agree on the attempt, status and due date for RR-10614, and cover escalation, retries and multi-product deliveries. |
| P1 | **Saved product timing does not drive delivery scheduling.** The Products editor saves to browser sessionStorage while delivery reads the PHP product catalogue. | Use shared persisted product rules for the editor and delivery scheduling. Preserve existing due dates unless staff explicitly reschedule them. Verify that changing a custom interval to nine days applies on the next delivery and that the 23-day default still works. |
| P1 | **Renewal provenance and deduplication stop at the originating follow-up ID.** The linked form finds a covering prescription for the product at open time. Separate follow-ups for the same product can each start their own renewal. | Store the prescription evaluated when Needs Renewal is recorded, where available. Decide how equivalent unresolved renewals should merge for the same patient and product or prescription. Verify the form keeps its product context when another prescription exists, handles a missing source and points repeat submissions to the existing assessment. |
| P2 | **Not Yet closes contact but can still offer immediate placement for a Basic product.** There is no date to revisit that choice. Queue validation also redirects back to the list, so staff have to reopen the drawer after an error. | Define whether Not Yet means the patient can buy now or wants a later reminder. If a reminder is intended, capture its date and keep placement tied to explicit intent. Preserve the active drawer, entered values and error focus on rejection. Verify invalid outcomes leave the record unchanged and can be corrected in place. |

## Decisions

| Topic | Decision |
|---|---|
| Queue layout | Built 2026-12-01. The `follow-ups-alt` layout (views sidebar, team links, search) replaced the old grouped list at `/dashboard/follow-ups/`, with the `?order=` filter kept. `follow-ups-alt` redirects to it. Same decision in [Assessment flow](flow-assessment.md) |

## Verification and source map

Read-only HTTP requests to the [queue](http://localhost/wireland/dashboard/follow-ups/) and its query variants
returned HTTP 200. A fresh session rendered 6 Overdue, 7 Due Today, 6 Upcoming and 11 Completed. The Doctor
filter rendered four open items due or overdue. RR-10614 showed one Upcoming attempt and one Completed
entry. RR-10388 showed a due refill request and one Completed entry. A well-formed unknown order
(RR-99999) showed empty groups with the same generic due-today message. After the queue layout change
(2026-12-01), the default view showed 13 in Action Needed, RR-10614 opened on Upcoming, and RR-99999
showed “No follow-ups for order RR-99999.” with Show All Follow-ups.

The transitions and gaps above were traced in the current working tree. POST actions, external messages
and browser interactions were outside this verification. The earlier operations audit records separate
walkthroughs, and its original findings about stopped-prescription placement and missing renewal context
should be read alongside the current implementation. [Operations audit](audit-dashboard-operations.md)

- Queue, handlers and drawer: [page](../views/pages/dashboard/follow-ups.php),
  [state](../includes/follow-ups-state.php), [row data](../includes/follow-up-item.php),
  [card](../views/components/dashboard/follow-up-card.php), [drawer](../views/components/dashboard/follow-up-drawer.php).
- Delivery and demo reset: [orders state](../includes/orders-state.php),
  [shared session](../includes/orders-follow-ups-session.php), [follow-up rules and fixtures](../includes/follow-ups-data.php).
- Patient and clinical handoffs: [Treatment](../views/pages/account.php), [renewal](../views/pages/account/renewal.php),
  [assessment state](../includes/assessments-state.php), [checkout](../views/pages/checkout.php).
