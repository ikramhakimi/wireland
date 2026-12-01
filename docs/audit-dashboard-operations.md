# Dashboard operations flow audit

**1 December 2026 · Wireland localhost · session demo**

The first fix should close the gap between prescription approval and order placement. A doctor can stop a
prescription and see a success message while Operations still sees a refill order action. Two other issues affect
daily work even within the demo. Saving a product interval does not change delivery scheduling, and the same
patient can appear finished on their record and pending on a doctor's list.

## Coverage and evidence

Reviewed Products, Orders, Patients, Follow-ups, Assessments and Doctors, including the patient-facing entry
and exit points that staff depend on. The baseline was the [operations flow](flow-dashboard-operations.md),
[assessment flow](flow-assessment.md) and [patient journey](patient-journey-simple.md).
The findings below use seed IDs so another reviewer can repeat the journeys in a fresh session.
Generated IDs and dates depend on the session.

| Handoff and owner | Action and observed result | Evidence |
|---|---|---|
| Product → Orders, Operations | Opened PRD-003 and its filtered order list. Both included RR-10618. Editing its interval and delivering that order exposed finding 2. | HTTP and browser |
| Orders → Follow-ups, Operations | Shipped RR-10618 with courier and tracking, then delivered it. It opened one chain for the product despite quantity two. Delivering the two-product RR-10619 opened FU-3032 and FU-3033. Resubmitting delivery returned a status-changed message and the queue still had two forms. | HTTP forms |
| Operations → doctor → closure | On the RR-10618 chain, Needs Doctor created a doctor record. Review Again with 14 days created its successor. Going Well + Stopping closed it. Third No Reply on FU-2995 left no open form for RR-10477. The handler supports 7, 14 and 30 days and earlier No Reply retries. | HTTP forms and handler |
| Completed Basic follow-up → refill → delivery | Placed a demo refill from FU-3027. A second placement returned the existing order ID. Shipping and delivering the refill opened a new follow-up on that order. | HTTP forms |
| Prescription check-in → doctor → order or renewal | FU-3011 approval moved RX-2990 usage from 1/5 to 2/5. A valid placement produced a Packing order linked to RX-2990. In a separate session the PT-2001 self check-in on FU-3001 created Needs Approval. Needs Renewal exposed Send Renewal Link. | HTTP forms and synthetic photo fixtures |
| Renewal → assessment → care plan | Submitted the PT-2001 renewal, found AS-3133 by ID in the queue, claimed it and issued RX-3133 with a Video Call. The review displayed the saved consultation outcome. Findings 5 and 7 cover the source and destination of that renewal. | HTTP forms |
| Assessments → Patients → Doctors | Claimed AS-3002, released and reclaimed it, asked a question, added a demo reply, then recorded Not Suitable. Compared PT-1004 on all three surfaces in the same session. | HTTP forms |
| Patient → stage records | PT-1002 showed RR-10618. PT-1009 linked to the correct order-filtered follow-up queue, but the patient card and the queue disagreed on the latest attempt. | Rendered HTML |
| Doctors → profile | Edited the existing Safwan profile, selected Save Changes and reloaded. The original name returned. | Browser |
| Shop → checkout → order confirmation | Submitted a one-unit Basic order and compared the receipt, Orders list and account history. The confirmation used a fixed two-product example. | HTTP forms and source |

## Prioritized findings and implementation tasks

P0 indicates the first blocker for relying on the prescription workflow. P1 affects an operational handoff.
P2 covers secondary functionality, demo consistency or a product decision. Effort is a recommended **model
reasoning setting**. Tickets that introduce real identity, storage or payments need separate implementation estimates.

### 1. P0 · Revalidate the specific approved prescription at placement

- **Reproduce.** In a fresh session, approve FU-3011 on RR-10388, then stop RX-2990 from AS-2990 with a reason.
  The assessment confirmed that refills had stopped. Reloading the order-filtered Follow-ups queue still
  rendered Place Refill Order (Demo). The placement handler accepts the saved approval ID and writes an order
  without looking up the prescription again. The stale action was observed live. The write path after stop and
  the calendar-expiry variant were verified by source inspection.
- [ ] Resolve the approved prescription, patient and product again at placement. Reject a stop or an elapsed
  validity date with an actionable result. Use the same eligibility decision for the form and handler.
  Preserve the final valid approval when approval itself consumed the last use. A second placement must
  return the existing order, and placement must never consume another use.
- **Owner / dependency.** Follow-ups + Orders + Assessments. Can ship independently. Codex Astra, high.
  Evidence in `includes/follow-ups-state.php:418`, `includes/follow-ups-state.php:464`,
  `includes/follow-ups-state.php:576` and `includes/assessments-state.php:122`.

### 2. P1 · Make saved product rules reach delivery scheduling

- **Reproduce.** On PRD-003 set Product-specific Interval to 9 days and reminder to 1, then save. Reopening the
  editor showed 9. In the same browser, ship RR-10618 and confirm delivery on 1 Dec. The flash said
  “First follow-up due 24 Dec 2026.” The saved rule implies 10 Dec. The editor writes browser sessionStorage.
  Delivery reads the PHP catalogue. Requirement edits have the same storage split by inspection.
- [ ] Give the editor and operational readers a common product source. Verify a saved interval on a subsequent
  delivery, the 23-day fallback, and agreement on Basic versus Prescription Required. Preserve historical
  order item snapshots. Clarify the “Use Category Default” label while the implementation uses a clinic default.
- **Owner / dependency.** Products + Orders. Settle product rule storage before checkout integration.
  Codex Astra, high. Evidence in `assets/js/products.js:925`, `includes/follow-ups-state.php:32`,
  `includes/follow-ups-state.php:331` and `includes/follow-ups-data.php:43`.

### 3. P1 · Use the latest contact attempt on patient records

- **Reproduce.** Open PT-1009 and follow the RR-10614 card into Follow-ups. The card shows the parent's No Reply.
  The queue shows FU-3025 as an upcoming second attempt. Its parent FU-3029 has a larger numeric ID. The shared
  chain summary picks the largest ID, which can also affect which open dates are available to a summary.
- [ ] Select the terminal record through the parent relationship. Verify retry, doctor escalation, closure
  and independent products in the same order. Patient, queue and account summaries should agree on the active
  attempt and due date for a given chain.
- **Owner / dependency.** Follow-ups. Fix before reusing these summaries in directories. Codex Sol, medium.
  Evidence in `includes/follow-ups-state.php:751` and `includes/follow-ups-data.php:442`.

### 4. P1 · Bring patient and doctor summaries into sync with the queues

- **Reproduce.** Record Not Suitable on AS-3002 after claiming it. PT-1004's detail immediately shows that
  decision. Its Patients list entry still reads Pending Review, and Safwan's patient table still shows Pending
  Review. The documented directory mapping for a final Not Suitable decision is Reviewed. Both summaries
  currently use directory fields. The doctor's pending count and next follow-up also use those fields.
- [ ] Reuse a live patient summary for directory filters, preview drawer, doctor rows and totals. Verify a
  decision removes the patient from Pending Review, and a new or completed follow-up updates the due grouping.
  Keep the detailed decision on the patient page.
- **Decision.** The directory assigns PT-1004 to Safwan while Rujhan can claim the assessment. Is the roster
  showing the longitudinal patient doctor or the current case owner? If both matter, label each relationship
  explicitly. Keep the shared doctor follow-up queue and the assessment self-claim rules distinct.
- **Owner / dependency.** Patients + Doctors + Assessments. Depends on finding 3 for follow-up dates and the
  roster decision for ownership. Codex Astra, high. Evidence in `includes/dashboard-patients-state.php:8`,
  `views/pages/dashboard/doctor.php:7`, `includes/doctors.php:36` and `docs/flow-assessment.md:96`.

### 5. P1 · Carry the originating refill into a renewal

- **Reproduce.** The demo patient's FU-3001 concerns PRD-006 on RR-10531. Submit a self check-in requesting a
  refill, record Needs Renewal and complete the linked renewal form. The new AS-3133 points to AS-2950 /
  RX-2950, covering PRD-008. The link passes no request ID and the renewal handler picks the patient's latest
  prescription across all products. The order seed references RX-2948 for PRD-006. The demo data therefore
  also exposes a missing-source case.
- [ ] Carry the selected request through renewal, resolve its patient, product and source, and define the next
  step when the source is missing. Verify two prescriptions for different products and repeated submission.
  A reviewer should be able to trace the renewal to the request that prompted it.
- **Owner / dependency.** Follow-ups + Assessments. Agree missing-source behavior first. Codex Astra, high.
  Evidence in `includes/follow-ups-state.php:151`, `includes/assessments-state.php:306`,
  `includes/assessments-state.php:357` and `includes/assessments-data.php:148`.

### 6. P1 for end-to-end commerce · Connect checkout, confirmation and order history

- **Reproduce.** Buy one PRD-001 at RM 68. Checkout accepts the order. Order Received shows the fixed reference
  RR-10482 and RM 264, including two units of a different product. Checkout saved a generated reference to
  store_order, the confirmation builds a sample order, dashboard Orders reads a separate store, and account
  history reads sample records. The sample reference already appearing in account history can mask the gap.
- [ ] Decide whether this milestone includes a session-backed patient purchase. If included, create one order
  with a patient ID and item/price snapshots, then use that ID for the receipt, dashboard and account.
  Repeated confirmation must not duplicate it. Verify a subsequent delivery starts the follow-up chain.
  Test amount units explicitly. Store totals use cents and dashboard order prices use RM.
- [ ] Cover the prescription purchase entry point. The shop currently accepts active, in-stock Basic products.
  A valid care plan or approved refill needs a purchase path that preserves the prescription reference and
  applies the placement rules in finding 1.
- **Owner / dependency.** Store + Orders. Depends on patient identity, catalogue rules and prescription
  eligibility. Codex Astra, high. Evidence in `includes/store.php:38`, `views/pages/checkout.php:68`,
  `views/pages/order-received.php:5` and `views/pages/account/orders.php:16`.

### 7. P1 for the patient handoff · Surface the issued prescription and the demo patient's record

- **Reproduce.** Issue RX-3133 on the renewal. The assessment review shows the issued ID. In the same session
  the dedicated account Prescriptions list omits it. That page reads account sample data. PT-2001 also lives
  outside the staff Patients directory, leaving staff without the usual patient-detail link for the account
  used to exercise the live renewal.
- [ ] Resolve the same patient and prescription records on both sides. Accept when the patient can open the
  new prescription and see its status after a stop, and staff can open the corresponding patient from the
  order, follow-up and assessment without losing their return context.
- **Owner / dependency.** Patients + Assessments. Agree the identity mapping with finding 6.
  Codex Sol, medium after the mapping is defined. Evidence in `views/pages/account/prescriptions.php:17`,
  `views/pages/dashboard/patient.php:22` and `includes/assessments-data.php:34`.

### 8. P2 · Make the care-product assessment offer traceable

- **Source finding.** Little progress on a Basic product can set suggest. The account card offers Start
  Assessment while the patient has no assessment. Staff lack an equivalent signal. Following the initial
  public quiz also crosses a separate demo boundary. Its registration step saves local browser state and
  redirects to the account, while renewal already writes a server-side assessment.
- [ ] Decide whether the offer needs staff awareness only or an owned task. Show the offer and its status on
  the appropriate chain. If initial intake is in scope, completion should create one linked New assessment
  visible to staff, preserve its patient identity, and retire the outstanding offer.
- **Owner / dependency.** Follow-ups + Assessments. Depends on intake and identity scope. Codex Astra, high
  for the handoff, Sol, medium for a display-only decision. Evidence in `includes/follow-ups-state.php:675`,
  `views/pages/account.php:438` and `assets/js/assessment-quiz.js:222`.

### 9. P2 · Make doctor profile save behavior explicit

- **Reproduce.** Open Edit Doctor for Safwan, change the name, select Save Changes and reload. The old value
  returns. The editor uses a dialog-method form outside a dialog. The detail page reloads seed data.
- [ ] Decide whether profile management is part of the demo. If editable, save and reopen the same ID and
  verify directory/detail agreement. If view-only, remove the misleading save action. Profile publication
  and assignment of clinical work are separate decisions.
- **Owner / dependency.** Doctors. Independent of the roster calculation. Codex Sol, medium.
  Evidence in `views/pages/dashboard/doctor-edit.php:113` and `views/pages/dashboard/doctor.php:6`.

### 10. P2 · Reset refill usage consistently in demo sessions

- **Reproduce.** Approve FU-3011 and place its demo order. Reset Follow-ups. The request reopens and the
  demo order disappears. Approving that same seeded request again reports 3 of 5 uses, where the first
  approval reported 2 of 5. The shared Orders/Follow-ups reset leaves the assessment usage behind.
- [ ] Define reset scope for the linked approval, order and prescription use. After reset the same walkthrough
  should reproduce the same usage total. Preserve unrelated assessment work if reset is limited to Operations.
- **Owner / dependency.** Orders + Follow-ups + Assessments. Coordinate with finding 1. Codex Sol, medium.
  Evidence in `includes/orders-follow-ups-session.php:13` and `includes/follow-ups-state.php:576`.

## Delivery order and verification limits

1. Fix prescription placement and renewal context (1, 5). Retest an active approval, a stopped approval,
   calendar expiry and the final allowed use. Run the reset regression (10) in a fresh session.
2. Repair product timing and latest-attempt selection (2, 3). Then use those results to align patient and
   doctor summaries (4). These tasks improve the current dashboard independently of real checkout.
3. Decide the patient identity and purchase scope. Connect checkout and the account prescription list (6, 7).
   Decide ownership of the assessment offer and whether the doctor editor should persist changes (8, 9).
4. Update the operations handoff table alongside each shipped change. In particular, qualify its current
   Product “Set interval” and Patient “live values” claims, and document the Doctors roster rule.

Verification used localhost GETs, normal form submissions with session tokens, repeat delivery and refill
submissions, synthetic check-in/renewal images and isolated headless Chrome sessions for product and doctor
edits. Commands included `python3` for HTTP walkthroughs and `node` with the existing Playwright installation
for browser interactions. No build, lint or dependency installation was needed. The elapsed-date refill case,
the 7- and 30-day doctor review variants, public quiz completion and staff visibility of suggest were traced
in source. Real multi-user sign-in, concurrent staff sessions, external messaging, payment processing and a
visual/accessibility audit were outside this session-demo review.
