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

1. **A submission enters Open.** A New assessment has no doctor. A later quiz or renewal from the same patient
   reopens their assessment as a new round (Target model). In the demo, seeded records and the
   `/account/renewal` form create assessments; the storefront quiz is not connected. A renewal carries
   the profile and hair answers of the assessment it renews and asks Health, the four check-in questions
   and three photos again.
2. **A doctor claims it.** Claim moves it to In Review in that doctor's Mine. The first claim wins; a
   losing claim names the doctor who got there first. The claiming doctor can release an undecided case
   back to Open with a confirm modal. Notes and questions stay with the case.
3. **The doctor reviews and decides.** The review page shows the answers as a story with flagged
   options, photos, patient history, the patient's check-ins and internal notes. A check-in that asked
   for a prescription refill can be decided only on the assessment that issued that prescription. A
   check-in that opened a clinical review can be decided on any of the patient's assessments for a
   prescription product, or on one that recommends a care product ([Follow-ups](flow-follow-ups.md),
   step 5). The pad offers one task at a time. While In Review the claiming doctor can:
   - **Ask Patient**: one question per round, optionally about specific answers and with a photo
     request. The case waits for the reply, then returns to In Review with the same doctor. A reply to a
     released case returns it to New.
   - **Record Care Plan**: any mix of Prescription, Recommended Products and Consultation (Clinic Visit
     or Video Call), with a message for the patient. Prescription issues `RX-<assessment number>` on save.
   - **Not Suitable**: a message for the patient, who is pointed to WhatsApp or a clinic visit.
4. **A consultation stays with the plan's doctor.** The patient books on WhatsApp. The case stays in
   that doctor's Pending Consult until they record the outcome, which can add products and, only if none
   was issued, a prescription.
5. **The patient sees it on `/account`.** The demo patient (PT-2001, AS-2950) shares the session store.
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
  Workflow List adds an **Activity** tab: submitted, claimed, released, patient replied and decided events
  from the last 14 days, newest first, grouped by day, each with its time ("2:05 PM"). It reads each round's
  dates and `times` (actions record the current time; seeded rounds get stable demo times in case order),
  not an event log, so a case released and claimed again shows only its latest claim.
- **Search** covers listed cases by patient name, assessment ID or patient ID.
- The Workflow List and Workflow List Sidebar prototypes read the same state and return to their own
  queue through `?queue=`.

## Target model: one assessment per patient

Agreed 2026-12-02. Core built 2026-12-02 (see Build status below); it replaces the current flow above where
they differ, and the gaps and decisions below that depend on several assessments per patient fall away.

A patient has one assessment. It is their clinical case: quiz answers, review rounds, care plans,
prescriptions, check-ins and notes all sit on it. After the first review the patient talks to the case
through check-ins. A check-in that needs a doctor reopens the same assessment instead of creating a new one.

```mermaid
flowchart TD
  quiz[Patient submits quiz] --> new[New · Open]
  new -->|Doctor claims| in_review[In Review · Mine]
  in_review -->|Ask Patient| awaiting[Awaiting Patient]
  awaiting -->|Patient replies| in_review
  in_review -->|Record Care Plan| reviewed[Reviewed · Plan vN]
  in_review -->|Not Suitable| not_suitable[Not Suitable]
  reviewed --> checkin[Patient checks in]
  checkin -->|Progress, going well| reviewed
  checkin -->|Concern or Renewal| reopened[New · Open, with round reason]
  not_suitable -->|Patient returns| reopened
  reopened -->|Doctor claims| in_review
```

1. **One assessment per patient.** The first quiz creates it. A later quiz from the same patient adds a
   new answer set to the same assessment and reopens it with the reason Returning.
2. **Work happens in review rounds.** A round runs from Open to a decision. Each round has a reason:
   New Patient, Concern, Renewal or Returning. The queue card shows the reason, and the timeline groups
   events by round. Claim, release, Ask Patient, consultation and ownership rules apply within each round
   as in the current flow.
3. **A reopened assessment goes to Open.** Any doctor can claim it. The card and review page show the
   doctor who decided the previous round, for continuity.
4. **Care plans are versioned.** Each decision saves Plan v1, v2 and so on. The latest is the current plan;
   `/account` shows only that one, and earlier plans stay on the timeline. Plan v1's prescription keeps
   `RX-<assessment number>` (so existing orders still match); later plans add the version, for example
   `RX-2950-2`.
5. **Check-ins have three types.**

   | Check-in | Patient starts it | Result |
   |---|---|---|
   | Progress | When a follow-up contact is due, as today ([Follow-ups](flow-follow-ups.md), step 4) | Follow-up rules decide it. Going Well stays on the timeline and does not reopen the assessment |
   | Concern | Any time from Treatment, while the assessment is Reviewed or Not Suitable | Reopens the assessment with the reason Concern |
   | Renewal | From the renewal link after Needs Renewal, or from Treatment when the prescription has expired or been stopped | Reopens the assessment with the reason Renewal |

6. **Renewal is a check-in, not a second quiz.** The renewal form asks the Health questions again,
   because medicines and conditions change. Progress questions and photos come from the check-in that led
   to Needs Renewal. When there is no such check-in from the last 14 days, the form asks them too.
7. **A check-in while the assessment is open joins the current round.** It does not reopen it again. The
   card shows it like a patient reply, and the doctor who has claimed the round sees it in Mine.
8. **Not Suitable and Closed are not final.** The patient can return through a Concern check-in or the
   quiz, which reopens the assessment.

### Decided

Agreed 2026-12-02.

| Topic | Decision |
|---|---|
| Scope | One assessment per patient while the clinic treats hair only. If another condition is added, it becomes one per patient per condition |
| Replacing a prescription | A new prescription stops the patient's earlier Ready or Active prescriptions that share a product, with the reason Replaced by `RX-…` |
| Concern limit | One open Concern at a time. A second one joins the open round |
| Seed data | One record per patient. Demo stories: AS-2950 (PT-2001, the `/account` patient: expired Plan v1, Returning round in Open), AS-2984 (PT-1011: Plan v1 care products, Concern round in Open with a patient note), AS-2992 (PT-1006: expired RX-2992, Renewal round decided as Plan v2 with a pending video call), AS-3100 (expired RX-3100, Renewal round in Open). Workflow demo cases each have their own demo patient (PT-1101 onwards) |

### Build status

Built 2026-12-02:

- **State.** `includes/assessments-state.php` keeps one record per patient: the current round at the top
  level, `rounds` (earlier rounds), and `prescriptions` (every prescription by ID; `prescription` is the
  current round's own). Helpers: `assessment_reopen`, `assessment_current_plan`,
  `assessment_replace_prescriptions`, `assessment_of_patient`, `assessment_is_open`.
- **Care plan versions.** Record Care Plan saves the next plan version and replaces earlier prescriptions for
  the same products. Stop takes an optional `prescription_id`.
- **Renewal.** `/account/renewal` reopens the assessment with the reason Renewal, or joins the open round
  (`joined`). Health replaces the earlier answer.
- **Follow-ups.** Refill approval writes `used` to `prescriptions`; Reset Demo restores each prescription's
  `seed_used`. `can_decide` allows any open check-in record of the assessment's patient.
- **Queue and review page.** Cards show the round reason badge and "Last reviewed by" while unclaimed. The
  review page shows "Renewal · Round 3", the previous doctor, a Renewal or Concern card with the check-in, the
  previous round's photos to compare, and Earlier Rounds (plan version, prescription status, Current Plan).
- **Patient page.** One Assessment card listing its rounds and one Prescriptions card for all its
  prescriptions.
- **Concern check-in.** `/account` (live) shows "Something not right?" with Tell Your Doctor once the
  assessment has a decision. `/account/concern` asks for at least 2 photos, the check-in questions and an
  optional note, then reopens the assessment as a Concern round or joins the open round. While a Concern is
  with the doctor, the callout and the page say so. The review page shows the note under From the patient.

Not built yet:

- **Renewal reuses the latest check-in.** The renewal form still asks the check-in questions and photos every
  time.
- **Earlier-round prescriptions.** Stop Prescription on the review page covers the current round's own
  prescription only. An earlier round's still-active prescription shows in Earlier Rounds without a Stop
  action.
- **`/account` during a later round.** Treatment shows the open round as pending and hides the current plan
  until the new round is decided.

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
| P1 | **Two doctors can decide for one patient.** Open listed AS-3001 and AS-3101 (a renewal) for PT-1001. | Resolved 2026-12-02 by the target model: one assessment per patient, so a renewal reopens the patient's assessment (AS-3100 shows it as Renewal · Round 2). |
| P2 | **Replies are sorted and aged by submission date.** Patient Replies cards show days since the quiz, not since the reply, so a reply from today looks the same as one from last week. | Age and sort replied cases by the reply date. Verify a reply added today shows Today and sorts after an older reply. |
| P2 | **Not Suitable has no reason.** It saves only the message, so the clinic cannot see why patients are turned away. | Add the required reason from Decisions next to the message. Verify the reason shows on the review page and in Reviewed, and not on `/account`. |
| P2 | **The demo patient has no record link.** PT-2001 is only in `includes/assessments-data.php`, so View Patient Record is hidden on AS-2950. Overview's View Assessments link is `#`. | Add PT-2001 to the Patients directory and point View Assessments at the queue. Verify AS-2950 links to the patient record and Overview opens the queue. |
| P2 | **Default dosage and supply cannot be edited.** `rx_dosage` and `rx_supply_days` prefill the Care Plan form but exist only in `includes/dashboard-products-data.php`. | Add both fields to the product edit form for Prescription Required products. Verify a change prefills the next care plan and leaves issued prescriptions unchanged. |

## Decisions

Agreed 2026-12-01. Not built yet unless marked Built. They set the target for the gaps above.

| Topic | Decision |
|---|---|
| Pending consultation | The plan's doctor can hand it over to another doctor at any time. After 3 days without an outcome, any doctor can take it over. Handover and takeover show on the timeline |
| No reply | One reminder on day 3. On day 14 the case closes with a reason and leaves Mine. The patient sees a message on `/account` and can restart easily |
| Duplicate assessment | Replaced 2026-12-02. One assessment per patient; a later quiz, Concern or Renewal reopens it (see Target model) |
| One assessment per patient | Agreed and core built 2026-12-02. Check-ins carry progress, concerns and renewals. A reopened assessment goes to Open and shows the previous round's doctor. Care plans are versioned |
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
