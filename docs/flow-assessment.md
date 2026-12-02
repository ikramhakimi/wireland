# Assessment Flow

The [Assessments queue](http://localhost/wireland/dashboard/assessments/) is where doctors claim a submitted
hair assessment, ask the patient questions and record a decision: a care plan or Not Suitable. This document
covers the current session demo and the changes needed before it can run as a real clinical workflow. The
work after an order (check-ins, refills, renewal links) is in [Follow-ups](flow-follow-ups.md).

When a status, rule or transition here changes, update this file in the same commit. The earlier
build log for this flow is in git history.

## Current flow

```mermaid
flowchart TD
  submit[Patient submits quiz or renewal] --> new[New · Open]
  new -->|Doctor claims| in_review[In Review · Mine]
  in_review -->|Ask Patient| awaiting[Awaiting Patient]
  awaiting -->|Patient replies| in_review
  in_review -->|Release| new
  awaiting -->|Release| awaiting_open[Awaiting Patient · Open]
  awaiting_open -->|Patient replies| new
  awaiting_open -->|Doctor claims| awaiting
  in_review -->|Record Care Plan| reviewed[Reviewed]
  in_review -->|Not Suitable| not_suitable[Not Suitable]
  reviewed -->|Consultation on| consult[Pending Consult · Mine]
  consult -->|Record Consultation Outcome| reviewed_done[Reviewed, consultation done]
  reviewed -->|Prescription on| rx[Prescription Ready]
  reviewed_done --> order[Patient orders]
  rx --> order
  order --> follow_ups[Follow-ups]
  follow_ups -->|Needs Renewal, stop or expiry| submit
```

1. **A submission enters Open.** A New assessment has no doctor. In the demo, seeded records and the
   `/account/renewal` form create assessments; the storefront quiz is not connected. A renewal carries
   the profile and hair answers of the assessment it renews and asks Health, the four check-in questions
   and three photos again.
2. **A doctor claims it.** Claim moves it to In Review in that doctor's Mine. The first claim wins; a
   losing claim names the doctor who got there first. The claiming doctor can release an undecided case
   back to Open with a confirm modal. Notes and questions stay with the case.
3. **The doctor reviews and decides.** The review page shows the answers as a story with flagged
   options, photos, patient history, the patient's check-ins and internal notes. The pad offers one task
   at a time. While In Review the claiming doctor can:
   - **Ask Patient**: one question per round, optionally about specific answers and with a photo
     request. The case waits for the reply, then returns to In Review with the same doctor. A reply to a
     released case returns it to New.
   - **Record Care Plan**: any mix of Prescription, Recommended Products and Consultation (Clinic Visit
     or Video Call), with a message for the patient. Prescription issues `RX-<assessment number>` on save.
   - **Not Suitable**: a message for the patient, who is pointed to WhatsApp or a clinic visit.
4. **A consultation stays with the plan's doctor.** The patient books on WhatsApp. The case stays in
   that doctor's Pending Consult until they record the outcome, which can add products and, only if none
   was issued, a prescription.
5. **The patient sees it on `/account`.** The demo patient (PT-2001, AS-3004) shares the session store.
   She sees the open question and replies in place, then sees the plan, the booking button or the
   Not Suitable advice.
6. **After the order, Follow-ups take over.** Refill approvals, Needs Renewal and Stop Prescription
   are described in [Follow-ups](flow-follow-ups.md). Any doctor can stop a Ready or Active prescription
   from its review page, which closes its open refill requests as Needs Renewal.

### Statuses

| Status | Owner | Queue view | Patient state (`/account`) | Next |
|---|---|---|---|---|
| New | Any doctor | Open | `pending` | Claim |
| In Review | Claiming doctor | Mine · In Review or Patient Replies | `pending` | Ask, Care Plan, Not Suitable, Release |
| Awaiting Patient | Patient | Mine · Awaiting Patient (Open after a release) | `needs_info` | Reply, Release |
| Reviewed, consultation pending | Plan's doctor | Mine · Pending Consult | `plan_ready` with booking button | Record Consultation Outcome |
| Reviewed | — | Reviewed (last 14 days) | `plan_ready` | Order, then Follow-ups |
| Not Suitable | — | Reviewed (last 14 days) | `not_suitable` (live only) | WhatsApp or clinic visit |

### Rules

| Rule | Current behaviour |
|---|---|
| Ownership | Only the claiming doctor can ask, decide, add notes, release or record a consultation outcome |
| Release | Before a decision only. In Review returns to New; Awaiting Patient stays Awaiting, unclaimed, in Open |
| Questions | No limit on rounds. One question per round. Asking and deciding only while In Review |
| Decision | Final. One care plan or Not Suitable per assessment; no edit or undo after save |
| Care plan | At least one part and a message. Prescription: one or more items with dosage and 1–180 days per order, 1–12 orders allowed, valid 3, 6 or 12 months. Products: at least one active Basic product. Consultation: Clinic Visit or Video Call |
| Consultation outcome | Message required; products optional; prescription only when the plan has none |
| Prescription | No edits after issue. Any doctor can stop it with a reason shown to the patient |
| Internal notes | Staff only, never shown to the patient |
| Stored `decision` | Derived for older views: prescription, else basic, else consultation |

### Queue views

- **Mine**: Patient Replies, In Review, Awaiting Patient and Pending Consult, plus a link to doctor
  Follow-ups. The page opens on Patient Replies when there are any, then In Review; a doctor with no
  cases opens on Open.
- **Team**: Open (New and released Awaiting Patient, oldest first), All Active (every active case,
  filterable by owner, with a workload line) and Reviewed (decisions from the last 14 days).
- **Search** covers listed cases by patient name, assessment ID or patient ID.
- The Workflow List and Workflow List Sidebar prototypes read the same state and return to their own
  queue through `?queue=`.

## Gaps and proposed changes

The dashboard is a session demo, so sign-in, durable storage, real uploads and real notifications are out
of scope. The storefront quiz is also out of scope: seeded records and renewals stand in for new
submissions. The gaps below are about the flow itself.

P1 leaves a case stuck or a loop unfinished. P2 makes the queue harder to read or links to the wrong place.

| Priority | Gap | Proposed change and acceptance criteria |
|---|---|---|
| P1 | **A Ready prescription never becomes Active.** `/account/prescriptions` reads sample data from `includes/account-data.php`, not the session. Checkout does not know about the prescription, so only seeded `used` counts and approved refills move it. | Show the live prescription on `/account/prescriptions` for PT-2001. Add a demo order step that counts one use, like Place Refill Order in Follow-ups. Verify a new Ready prescription shows on `/account` and becomes Active after one order, and a stopped one cannot be ordered. |
| P1 | **Pending consultations depend on one doctor.** Only the plan's doctor can record the outcome. Release ends at the decision, and Pending Consult cards show no age. The demo doctor holds 7. | Show days since the plan on Pending Consult cards and in All Active. Add Hand Over for the plan's doctor and Take Over for any doctor after 3 days (see Decisions). Verify another doctor can record the outcome after a takeover, and the timeline shows who handed over or took over. |
| P1 | **A consultation can only end with a plan.** The outcome form adds products or a prescription. It has no way to record that the patient did not attend or was found unsuitable, so those cases stay in Pending Consult. | Add a result to the outcome form: Plan Confirmed, Not Suitable (with a reason, see Decisions) or Did Not Attend. Verify each one closes Pending Consult and shows the right state on `/account`. |
| P1 | **Awaiting Patient never ends.** There is no reminder or close, so an unanswered case stays in Mine and holds the doctor's claim. | Add the day-3 reminder and day-14 close from Decisions, with a Closed status, a reason on the timeline and a restart link on `/account`. Verify a case asked 14 days ago leaves Mine and the patient sees how to start again. |
| P1 | **A saved decision cannot be corrected.** A wrong product, wrong consultation type or mistaken Not Suitable stays as saved. The only fix is to stop a prescription and wait for a renewal. | Add Amend Plan for the deciding doctor. It records the previous plan on the timeline and replaces what `/account` shows. A prescription change still stops the old one and issues a new one. Verify the timeline shows both versions and `/account` shows only the current plan. |
| P1 | **Two doctors can decide for one patient.** Open lists AS-3001 and AS-3101 (a renewal) for PT-1001. Nothing on the card or review page shows the other case. | Show the patient's other open cases on the card and review page, and confirm a second claim (see Decisions). Verify claiming AS-3101 while AS-3001 is In Review shows the other case and its doctor first. |
| P2 | **Replies are sorted and aged by submission date.** Patient Replies cards show days since the quiz, not since the reply, so a reply from today looks the same as one from last week. | Age and sort replied cases by the reply date. Verify a reply added today shows Today and sorts after an older reply. |
| P2 | **Not Suitable has no reason.** It saves only the message, so the clinic cannot see why patients are turned away. | Add the required reason from Decisions next to the message. Verify the reason shows on the review page and in Reviewed, and not on `/account`. |
| P2 | **The demo patient has no record link.** PT-2001 is only in `includes/assessments-data.php`, so View Patient Record is hidden on AS-3004. Overview's View Assessments link is `#`. | Add PT-2001 to the Patients directory and point View Assessments at the queue. Verify AS-3004 links to the patient record and Overview opens the queue. |
| P2 | **Default dosage and supply cannot be edited.** `rx_dosage` and `rx_supply_days` prefill the Care Plan form but exist only in `includes/dashboard-products-data.php`. | Add both fields to the product edit form for Prescription Required products. Verify a change prefills the next care plan and leaves issued prescriptions unchanged. |

## Decisions

Agreed 2026-12-01. Not built yet unless marked Built. They set the target for the gaps above.

| Topic | Decision |
|---|---|
| Pending consultation | The plan's doctor can hand it over to another doctor at any time. After 3 days without an outcome, any doctor can take it over. Handover and takeover show on the timeline |
| No reply | One reminder on day 3. On day 14 the case closes with a reason and leaves Mine. The patient sees a message on `/account` and can restart easily |
| Duplicate assessment | A new quiz always creates a new case. The card and review page show the patient's other open cases, and a second claim asks the doctor to confirm |
| Not Suitable reason | Required reason: Needs In-Person Exam, Medical Condition, Outside Scope or Other. The message stays free text. The reason is for staff only |
| Follow-ups page | Built 2026-12-01. The `follow-ups-alt` layout now lives at `/dashboard/follow-ups/` with the `?order=` filter. The Mine Follow-ups link, the review page follow-up list and a renewal's source order all open it; `follow-ups-alt` redirects there |

## Verification and source map

Read-only requests to the [queue](http://localhost/wireland/dashboard/assessments/) after Reset Demo
returned HTTP 200. The fresh session showed Mine 19 (Patient Replies 4, In Review 4, Awaiting Patient 4,
Pending Consult 7), Open 7, All Active 34 (You 19, Dr Safwan Jamael 8, Unclaimed 7) and Reviewed 14.
Open listed AS-3001 and AS-3101 for the same patient. POST actions, the review page pad states and
`/account` replies were traced in code, not clicked through.

- Queue and review: [queue page](../views/pages/dashboard/assessments.php),
  [review page](../views/pages/dashboard/assessment.php),
  [Workflow List](../views/pages/dashboard/workflow-list.php).
- State and handlers: [assessments state](../includes/assessments-state.php) (claim, release, decide,
  consultation outcome, stop, patient reply, renewal submit, queue groups),
  [seed and rules](../includes/assessments-data.php), [card data](../includes/assessment-item.php).
- Components: [queue card](../views/components/dashboard/queue-card.php),
  [decision pad](../views/components/dashboard/assessment-decision.php),
  [story](../views/components/dashboard/assessment-story.php),
  [thread](../views/components/dashboard/assessment-thread.php),
  [timeline](../views/components/dashboard/assessment-timeline.php),
  [release](../views/components/dashboard/assessment-release.php).
- Patient side: [`/account`](../views/pages/account.php), [renewal](../views/pages/account/renewal.php),
  [quiz register](../views/pages/assessment-quiz-register.php).
- Related: [Follow-ups flow](flow-follow-ups.md), [Operations audit](audit-dashboard-operations.md).
