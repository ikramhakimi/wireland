# Follow-ups Flow

The [Follow-ups queue](http://localhost/wireland/dashboard/follow-ups/) coordinates post-delivery contact,
doctor review and repeat orders. This document covers the current session demo and defines the changes
needed across Orders, Treatment, Assessments and checkout.

## Current flow

```mermaid
flowchart TD
  delivered[Order delivered] -->|"+ product interval or 23 d default"| ops[Operations follow-up]
  ops -->|"No Reply (attempt 1–2), + 3 d"| ops
  ops -->|"No Reply (attempt 3)"| chain_ended[Chain ended, no reply]
  ops -->|"Needs Doctor + note"| doctor_review["Doctor review · due today"]
  ops -->|Going Well| going_well["Going Well: Wants Refill, Not Yet or Stopping"]
  ops -.->|"Contact due or overdue"| checkin[Client self check-in]
  chain_ended -.->|Client checks in| checkin
  checkin -->|"Stopped, worse or side effects"| doctor_review
  checkin -->|"Prescription refill, no issue"| needs_approval["Doctor · Needs Approval"]
  doctor_review -->|"Review Again (7/14/30 d)"| doctor_review
  doctor_review -->|"No Reply (attempt 1–2), + 3 d"| doctor_review
  doctor_review -->|Going Well| going_well
  needs_approval -->|"Review Again (7/14/30 d), request kept"| needs_approval
  needs_approval -->|"Approve Refill, 1 prescription use"| approved[Refill approved]
  needs_approval -->|"Needs Renewal + note"| renewal_link[Send Renewal Link]
  going_well -->|"Prescription, refill pending"| checkin
  going_well -->|"Basic, Wants Refill or Not Yet"| refill_order["Place Refill Order (Demo)"]
  going_well -->|Stopping| chain_closed[Chain closed]
  approved --> refill_order
  refill_order -->|"Packing, then delivered: new chain, cycle + 1"| delivered
  renewal_link --> renewal[Renewal form]
  renewal --> assessments[Assessments queue]
```

1. **Delivery opens the chain.** Operations marks a Packing order Shipped, then confirms delivery.
   Delivery creates one Operations record per distinct order and product, regardless of quantity.
   The first due date is delivery plus the positive product-specific interval or the 23-day clinic
   default. A retry or escalation stays on the same order and product. A delivered refill starts a
   new chain.
2. **Staff triage the queue.** The queue works like Assessments, in Kuala Lumpur time. Header tabs hold
   the views Action Needed (Overdue and Due Today sections), Upcoming and Completed, with counts; the
   subtitle counts overdue and due-today follow-ups. A team filter (underline tabs: All Teams, Operations,
   Doctors) sits at the end of the tabs row, with each team's count for the active view. The toolbar finder searches the client name, follow-up ID, client ID or order
   ID across every view and team (`finder_text_follow_up()` in `includes/finder.php`, shared with the app-wide
   finder, whose follow-up results open this queue searched for the follow-up ID). Results replace the tabs, grouped by timing, with Clear Search in the
   header; the team filter still narrows them. An `?order=` link from Orders, the client record or an
   assessment pins the queue to one order, opens the first view with its follow-ups and shows the full
   completed history; Show All Follow-ups in the header clears it. Otherwise Completed shows the last 14
   days. Each row links the client, its order and, for a prescription item, its assessment, and shows the
   due timing or outcome, the contact link and Record, Review Refill or View. That opens the drawer with
   the contact history, internal notes and any client summaries. `/dashboard/follow-ups-alt/` redirects
   here with its query string.
3. **Staff contact the client and save an outcome.** WhatsApp opens a prefilled message. Staff send it
   outside the app and separately save the outcome. Each save closes that record and creates a
   successor when required. An Operations handoff can move out of view while the Operations filter
   remains selected.
4. **The client can also check in through Treatment.** The check-in is allowed once per chain when
   an Operations contact is due or overdue, after Going Well with a prescription refill still
   pending, or after the chain ends with No Reply. It requires the configured answers, a refill
   choice and at least two photos. The dashboard receives the answers and photo count. Stopped use,
   worsening or reported side effects create a doctor review due today. A prescription refill
   requested without a flagged issue creates a doctor record labelled Needs Approval.
5. **Doctors can decide check-ins from Assessment.** Each self check-in under Check-ins ends with the
   doctor record it opened, following Review Again and No Reply successors to the latest one. A refill
   request shows Needs Approval while open. A clinical review (worse, side effects, stopped) shows its due
   timing. A decided record shows the decision with the doctor and date. The action opens the same drawer
   as the Follow-ups queue: Review Refill or Review Check-in. Where it can be decided
   (`can_decide`, enforced by the handler):

   | Doctor record | Assessments that can decide it | Elsewhere |
   |---|---|---|
   | Refill request | The one that issued the covering prescription | Review on AS-… |
   | Clinical review, prescription product | Any of the client's assessments, since it is urgent | — |
   | Clinical review, care product | One whose care plan recommends the product | Open in Follow-ups |

   The pad's Follow-ups row for that record opens the same drawer. Save Decision returns to the assessment
   and updates the shared follow-up record. After Approve Refill or Needs Renewal, the flash and the
   check-in offer Open in Follow-ups (`?order=`), where Completed holds the refill link, refill order and
   renewal link. Doctor records not opened by a check-in (Needs Doctor from Operations) stay in the queue.
   The client record shows the same check-ins and decisions, read only.

### Outcome and handoff

| Owner and action | Result in the current demo |
|---|---|
| Operations or Doctor · **Going Well** | Closes the record with Wants Refill, Not Yet or Stopping. Basic products with Wants Refill or Not Yet qualify for the refill action on a terminal record. Ordinary Going Well alone does not approve a prescription refill. |
| Operations · **Needs Doctor** | Requires an internal note. Opens a Doctor record due today with the handoff context. |
| Doctor · **Review Again** | Requires an internal note and a 7-, 14- or 30-day interval. Opens a Doctor successor. This preserves a pending refill request when the decision is made from Needs Approval. |
| Operations or Doctor · **No Reply** | For a regular contact, opens another attempt with the same team in three days. Attempt three closes the chain. The Needs Approval decision form does not offer No Reply. |
| Doctor · **Approve Refill** | Requires an eligible covering prescription. Saves its ID on the approval and counts one prescription use immediately. The completed record can offer Send Refill Link and Place Refill Order (Demo). |
| Doctor · **Needs Renewal** | Available when the refill cannot be approved. Requires an internal note and has a default client summary. Completed offers Send Renewal Link with the originating follow-up ID. If a doctor stops the latest covering prescription, open refill requests for its affected products close as Needs Renewal. |

### Refill and renewal

- **Demo order placement.** The Completed action creates a Packing order and links it back to the chain.
  A repeated placement returns the existing order. For a prescription item, the shared queue and POST
  eligibility logic checks the exact approved prescription for coverage, stop status and date validity.
  An approval that used the final allowance can still be placed while the prescription remains valid.
  Placement does not debit another use.
- **Client purchase.** The refill WhatsApp link and Treatment button route to a product page. That
  storefront checkout currently saves its own receipt payload. The dashboard demo placement is the
  path that creates the operational refill order.
- **Renewal.** The linked renewal route resolves the originating follow-up for the account client,
  scopes the form to its product, and allows one submission per originating follow-up. It can open
  without a covering prescription. The submission goes to the Assessments queue for review.
- **Demo state.** Orders, Follow-ups and Assessments depend on the current browser session. Reset Demo
  clears Orders and Follow-ups together and restores the usage baseline for prescriptions touched by
  those approvals. Treat the seeded WhatsApp links and client records as demo data.

### Target: one assessment per client

Agreed 2026-12-02. Renewal reopening, the Concern check-in (`/account/concern`), `can_decide` and refill usage
are built; the Health-only renewal is not. See [Assessment flow, Target model](flow-assessment.md#target-model-one-assessment-per-client).

- **Check-ins become the only way back to a doctor.** Progress keeps the rules in step 4. A Concern
  check-in can be sent any time from Treatment and reopens the assessment. A Renewal check-in replaces the
  renewal submission and reopens the assessment with the reason Renewal, instead of creating a new one.
- **Every doctor record is decided on the client's one assessment.** The `can_decide` table in step 5
  collapses to a single row, and Review on AS-… always points to the same assessment.
- **Renewal reuses the latest check-in.** After Needs Renewal, the renewal form asks Health only and
  takes progress answers and photos from that check-in. Without a check-in from the last 14 days, it asks
  them too. A second renewal while the assessment is open joins the open round.

### Check-in routing

Where each check-in goes, as built. Progress check-ins stay in Follow-ups; Concern and Renewal check-ins
go to the client's one assessment. Rules: step 4 above and
[Assessment flow, Target model](flow-assessment.md#target-model-one-assessment-per-client).

```mermaid
flowchart TD
  start[Client on /account] --> type{Which check-in?}
  type -->|"Contact due, refill pending after Going Well, or chain ended with No Reply"| progress[Progress check-in]
  type -->|"Any time after a decision"| concern[Concern check-in]
  type -->|"Renewal link after Needs Renewal"| renewal[Renewal check-in]

  progress --> progress_answer{"Stopped, worse or side effects?"}
  progress_answer -->|Yes| doctor_review["Doctor review · due today"]
  progress_answer -->|"No, prescription refill wanted"| needs_approval["Doctor · Needs Approval"]
  progress_answer -->|"No, no prescription refill"| going_well[Going Well, record closed]
  going_well -.->|"Care product, little progress"| suggest[Assessment offer on the card]
  doctor_review --> decide["Doctor decides in Follow-ups or the assessment's Check-ins"]
  needs_approval --> decide

  concern --> is_open{Assessment open?}
  renewal --> is_open
  is_open -->|No| reopen["Reopens the assessment: New · Open, reason Concern or Renewal"]
  is_open -->|Yes| join["Joins the open round, shown like a client reply"]
```

## Gaps and proposed changes

P0 blocks use as a real prescription refill workflow. P1 can lose or misroute work. P2 improves
operational clarity. These are implementation proposals with acceptance criteria.

| Priority | Gap | Proposed change and acceptance criteria |
|---|---|---|
| P0 | **Client checkout is disconnected from refill approval and fulfilment.** Treatment shows Order Refill after any self check-in that ends in a qualifying display state. The button does not verify a saved approval. The storefront checkout does not consume that approval or write the dashboard order. | Derive the Treatment CTA from the same eligibility rules as the queue. Carry a client-bound refill approval through checkout and revalidate it server-side against the client, product, exact prescription, validity and existing order. Define reservation and release for abandoned approvals, since approval currently counts a use. Verify unapproved, expired and stopped cases, the final valid allowance, repeated checkout, and that one valid purchase appears in Orders with exactly one usage debit. |
| P0 | **Client and staff access are demo-scoped.** A Team filter changes visibility, and the refill handler acts on a session token and record state. Production needs real actor and client ownership. | Authorize staff actions by capability and queue ownership and authorize client check-in, renewal and purchase against the signed-in client on every write. Keep actor IDs and timestamps in durable history. Verify cross-client requests and Operations attempts to record a doctor-only decision are rejected. |
| P1 | **A completed contact can still have outstanding work.** Unplaced approvals and unsent renewal links disappear from the default Completed view after 14 days. Opening WhatsApp leaves no recorded handoff. | Surface pending refill and renewal work until it is placed, handed off or resolved. Give staff a way to record that an external message was sent without assuming that opening WhatsApp sends it. Link directly to a new doctor record from the handoff confirmation. Verify an unresolved record remains discoverable on day 15. |
| P1 | **Some refill intents are lost at clinical review.** A check-in with both a clinical issue and Wants Refill creates a regular doctor task. The successor has no refill request, and the one-check-in guard prevents the client from reopening it by submitting again. An approved refill blocked later at placement has a reason label but no renewal transition from that completed approval. | Preserve refill intent separately from the clinical outcome. After review, give the doctor an explicit way to approve, defer or request renewal. For a blocked unplaced approval, expose a renewal path that retains the chain context. Verify clinical issue plus Wants Refill, Review Again, and stop or expiry between approval and placement. |
| P1 | **Client summaries can select a closed parent as the latest attempt.** The shared summary uses the largest numeric ID. On OD-10614, open attempt FU-3025 points to closed parent FU-3029, which has the larger ID. | Use the terminal record in the parent chain for all summaries. Verify the client detail and queue agree on the attempt, status and due date for OD-10614, and cover escalation, retries and multi-product deliveries. |
| P1 | **Saved product timing does not drive delivery scheduling.** The Products editor saves to browser sessionStorage while delivery reads the PHP product catalogue. | Use shared persisted product rules for the editor and delivery scheduling. Preserve existing due dates unless staff explicitly reschedule them. Verify that changing a custom interval to nine days applies on the next delivery and that the 23-day default still works. |
| P1 | **Renewal provenance and deduplication stop at the originating follow-up ID.** The linked form finds a covering prescription for the product at open time. Separate follow-ups for the same product can each start their own renewal. | Store the prescription evaluated when Needs Renewal is recorded, where available. Decide how equivalent unresolved renewals should merge for the same client and product or prescription. Verify the form keeps its product context when another prescription exists, handles a missing source and points repeat submissions to the existing assessment. |
| P2 | **Not Yet closes contact but can still offer immediate placement for a Basic product.** There is no date to revisit that choice. Queue validation also redirects back to the list, so staff have to reopen the drawer after an error. | Define whether Not Yet means the client can buy now or wants a later reminder. If a reminder is intended, capture its date and keep placement tied to explicit intent. Preserve the active drawer, entered values and error focus on rejection. Verify invalid outcomes leave the record unchanged and can be corrected in place. |

## Decisions

| Topic | Decision |
|---|---|
| One assessment per client | Agreed 2026-12-02. Check-ins (Progress, Concern, Renewal) reopen the client's one assessment instead of creating new ones. Resolves the renewal deduplication part of the P1 renewal provenance gap. Same decision in [Assessment flow](flow-assessment.md) |
| Queue layout | Built 2026-12-01. The `follow-ups-alt` layout (views sidebar, team links, search) replaced the old grouped list at `/dashboard/follow-ups/`, with the `?order=` filter kept. `follow-ups-alt` redirects to it. Same decision in [Assessment flow](flow-assessment.md). Replaced 2026-12-18 by the Assessments pattern: header tabs, nav finder, segmented team filter and datatable rows ([Queue components](queue-components.md)) |

## Verification and source map

Read-only HTTP requests to the [queue](http://localhost/wireland/dashboard/follow-ups/) and its query variants
returned HTTP 200. A fresh session rendered 6 Overdue, 7 Due Today, 6 Upcoming and 11 Completed. The Doctor
filter rendered four open items due or overdue. OD-10614 showed one Upcoming attempt and one Completed
entry. OD-10388 showed a due refill request and one Completed entry. A well-formed unknown order
(OD-99999) showed empty groups with the same generic due-today message. After the queue layout change
(2026-12-01), the default view showed 13 in Action Needed, OD-10614 opened on Upcoming, and OD-99999
showed “No follow-ups for order OD-99999.” with Show All Follow-ups.

The transitions and gaps above were traced in the current working tree. POST actions, external messages
and browser interactions were outside this verification. The earlier operations audit records separate
walkthroughs, and its original findings about stopped-prescription placement and missing renewal context
should be read alongside the current implementation. [Operations audit](audit-dashboard-operations.md)

- Queue, handlers and drawer: [page](../views/pages/dashboard/follow-ups.php),
  [state](../includes/follow-ups-state.php), [row data](../includes/follow-up-item.php),
  [row](../views/components/dashboard/follow-up-row.php), [drawer](../views/components/dashboard/queue-drawer.php).
- Delivery and demo reset: [orders state](../includes/orders-state.php),
  [shared session](../includes/orders-follow-ups-session.php), [follow-up rules and fixtures](../includes/follow-ups-data.php).
- Client and clinical handoffs: [Treatment](../views/pages/account.php), [renewal](../views/pages/account/renewal.php),
  [assessment state](../includes/assessments-state.php), [checkout](../views/pages/checkout.php).
