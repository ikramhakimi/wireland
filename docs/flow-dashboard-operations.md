# Dashboard Operations Flow

How a product moves through the dashboard after a sale: Products → Orders → Follow-ups → Assessments. Ops-first:
the order starts the loop, and the doctor's assessment comes in when a follow-up needs it. For the doctor's side
before the first order, see `docs/flow-assessment.md`. Follow-up rules in detail: `docs/patient-journey-simple.md`.

- Products: `/dashboard/products` (`views/pages/dashboard/products.php`), data in
  `includes/dashboard-products-data.php`
- Orders: `/dashboard/orders` and `/dashboard/order?id=`, with demo records from
  `includes/orders-data.php` and manual delivery updates in `includes/orders-state.php`
- Follow-ups: `/dashboard/follow-ups` (`views/pages/dashboard/follow-ups.php`), state in
  `includes/follow-ups-state.php`
- Assessments: `/dashboard/assessments/` (`views/pages/dashboard/assessments.php`), review at
  `/dashboard/assessment?id=`, state in `includes/assessments-state.php`
- Patient: `/dashboard/patient?id=` (`views/pages/dashboard/patient.php`), read-only view of one patient across
  every stage: Patient Record (live values from `includes/dashboard-patients-live.php`), Orders, Follow-ups,
  Assessments and Prescriptions
- Patients and Doctors: the directory rows (`includes/dashboard-patients-state.php`) carry the same live summary.
  The Doctors roster lists the patient's doctor from the directory. Any doctor can claim an assessment; that
  reviewing doctor shows on the assessment and the patient page
- When a stage, link or rule here changes, update this file in the same commit.

Status: ✅ built · ⚠️ partial · ❌ missing

---

## Flow

```mermaid
flowchart TD
  subgraph products[Products]
    basic[Basic product]
    rx_product[Prescription Required product]
  end

  subgraph orders[Orders]
    order[Order placed]
    delivered[Delivered]
  end

  subgraph follow_ups[Follow-ups]
    ops[Ops follow-up]
    doctor_fu[Doctor follow-up]
    refill_request[Refill request: Needs Approval]
    closed[Chain closed]
    ended[Chain ended, no refill]
  end

  subgraph assessments[Assessments]
    new_assessment[New assessment]
    care_plan[Care Plan + Prescription]
    renewal[Renewal assessment]
  end

  basic --> order
  rx_product -->|needs a prescription| care_plan
  care_plan --> order
  order --> delivered
  delivered -->|"+ interval (23 d default)"| ops

  ops -->|Going Well| closed
  ops -->|Needs Doctor| doctor_fu
  ops -->|"No Reply (< 3)"| ops
  ops -->|"No Reply (3rd)"| ended
  doctor_fu -->|"Review Again (7/14/30 d)"| doctor_fu
  doctor_fu -->|Going Well| closed

  closed -->|"Basic, Wants Refill or Not Yet: Place Refill Order (Demo)"| order
  closed -->|Stopping| ended
  closed -->|"Prescription: check-in"| refill_request
  refill_request -->|"Approve Refill, then Place Refill Order (Demo)"| order
  refill_request -->|"Needs Renewal (stopped, expired, used up)"| renewal
  renewal --> care_plan

  ops -.->|"care product, little progress (suggest)"| new_assessment
  new_assessment --> care_plan
```

Read it top to bottom: a product is sold, the order is delivered, the follow-up chain starts from the delivery
date, and an assessment is only needed when the product is prescription-controlled, the prescription can no
longer cover a refill, or a care product isn't working.

Operations mark orders shipped and delivered from the order detail. Delivery opens the first follow-up for
each item. Staff can simulate a refill purchase from a completed follow-up. Real checkout does not write orders.

---

## Stages

| # | Stage | Page | What staff do | Hands off to | Status |
|---|---|---|---|---|---|
| 1 | Product | Products | Set `requirement` (Basic or Prescription Required), status and `follow_up` interval. Saved to the session (`includes/dashboard-products-rules.php`), so delivery, refills and the shop read them | Order | ✅ |
| 2 | Order | Orders | Browse orders and manually mark them shipped or delivered | First Operations follow-up per item on delivery | ✅ |
| 3 | Follow-up (ops) | Follow-ups | WhatsApp the patient, record Going Well, Needs Doctor or No Reply | Doctor follow-up, refill or close | ✅ |
| 4 | Follow-up (doctor) | Follow-ups | Review, record Going Well or Review Again; approve refills | Order (refill) or renewal | ✅ |
| 5 | Assessment | Assessments | Review, record a Care Plan (prescription, products, consultation) | Order (seed data until checkout writes orders) | ⚠️ |

---

## Handoffs

| From → To | Trigger | Rule | Status |
|---|---|---|---|
| Product → Order | Staff view a product | Recent Orders links to details and the product's filtered order list | ✅ |
| Product → Order | Patient buys | Basic: any time. Prescription Required: only with a Ready or Active prescription | ⚠️ Order placement is seed data |
| Order → Follow-up | Staff open Follow-ups from an order | The queue shows records for that order and keeps the team filter available | ✅ |
| Order → Follow-up | Operations mark the order delivered | Opens one Operations chain per item, due on the delivered date plus the product interval or the 23-day clinic default | ✅ |
| Follow-up row → Order | Staff select the order ID | Opens the original order detail | ✅ |
| Ops → Doctor follow-up | Needs Doctor, or a self check-in that is worse or has side effects | Doctor record due today | ✅ |
| Follow-up → Order (Basic) | Going Well + Wants Refill or Not Yet | Place Refill Order (Demo) creates a Packing order. Delivery opens the next chain (`cycle` + 1) | ✅ Demo stand-in |
| Follow-up → Refill request | Prescription check-in with Wants Refill | Doctor record with `request: 'refill'` (Needs Approval) | ✅ |
| Refill request → Order | Approve Refill, then Place Refill Order (Demo) | Approval counts one prescription use. Placement checks the approved prescription again (`follow_up_refill_placement`): stopped or past its date blocks it with a reason; reaching the limit through that approval doesn't. Placement never counts another use. Delivery opens the next chain | ✅ Demo stand-in |
| Refill request → Assessment | Needs Renewal | The renewal link carries the follow-up (`/account/renewal?from=FU-…`). The `renewal` assessment covers that follow-up's product, links back to it, and opens once per follow-up. With no earlier prescription for the product, it still opens with a note for the doctor | ✅ |
| Follow-up → Assessment (care product) | Self check-in shows little progress (`suggest`) | `/account` offers Start Assessment; not shown in the dashboard | ⚠️ Patient side only |
| Assessment → Follow-ups | Care plan issued | Review pad lists the plan products' latest chains, with View Follow-ups. A latest record that this assessment can decide from Check-ins also gets Review Refill or Review Check-in (same drawer) | ✅ |
| Check-in → Doctor decision (Assessment) | Self check-in opened a refill request or clinical review | The check-in card shows the record's state and opens the queue drawer where `can_decide` allows (handler enforces it): refill on the issuing assessment; clinical review on any assessment for a prescription product, or on one recommending a care product. Open in Follow-ups once a refill is decided | ✅ |
| Follow-up → Assessment | Refill request | Drawer shows the prescription with a link to its assessment | ✅ |
| Follow-up row → Assessment | Any prescription row | Row links to the assessment that issued the order item's prescription | ✅ |
| Patient → Order | Staff open a patient | Orders card lists the patient's orders, newest first, with delivery status and View | ✅ |
| Patient → Follow-up | Staff open a patient | Follow-ups card shows the current record per order and product (by parent link, `follow_up_chain_latest`); Open in Follow-ups filters the queue by order | ✅ |
| Patient → Check-ins | Staff open a patient | Check-ins card lists the patient's self check-ins, newest first, with outcome, refill choice, answers and the refill request's decision (`follow_up_checkins`, shared with the assessment review); read only | ✅ |
| Patient → Assessment | Staff open a patient | Assessments and Prescriptions cards link to each review | ✅ |
| Order, Assessment, Doctor → Patient | Staff select the patient | Opens the patient page | ✅ |
| Follow-up, Orders list → Patient | Staff select the patient | Names in rows and cards, and the drawer's Patient row, open the patient page. The demo `/account` patient has no patient page | ✅ |
| Patient → back | Staff select the back link | Returns to the dashboard page that opened the patient (`from`, set by `patient_url()`), with its filters; Patients otherwise | ✅ |

---

## Gaps

| Item | Status | Notes |
|---|---|---|
| Orders list (`/dashboard/orders`) | ✅ | Search, filters, sort, pagination and order details |
| Order detail | ✅ | Items, source prescription, delivery timeline, manual delivery updates and follow-up history per item |
| Product → its orders | ✅ | Recent Orders card and a product-filtered order list |
| Order → follow-up chain | ✅ | Session history on the order and a link to its filtered queue |
| Real checkout writes orders | ❌ | `cart.php` and `checkout.php` don't write `$_SESSION['orders']`, and `/account` doesn't read them. New orders are seed data; Place Refill Order (Demo) stands in for refills |
| Prescription checked again at refill placement | ✅ | Queue button and POST share `follow_up_refill_placement`. Orders/Follow-ups reset restores the prescription uses those approvals counted |
| Refill order opens the next chain | ✅ | Place Refill Order (Demo) creates the order. Delivery opens the next chain. Real checkout does not write orders |
| Follow-up row → assessment | ✅ | Prescription rows link to the assessment that issued the order item's prescription |
| `suggest` visible to staff | ❌ | Ops can't see that a care-product patient was offered an assessment |
| Patient page reads every stage | ✅ | Patient Record takes assessment, treatment, next follow-up, progress and latest purchase from the stage states |
| Patients list and drawer read live stages | ✅ | Filters, drawer, doctor rows and totals read `includes/dashboard-patients-live.php`; the seed keeps identity, contact and the patient's doctor |
| Patient page back link keeps its origin | ✅ | Back to Order, Orders, Assessment, Doctor or Follow-ups, with filters; Patients otherwise |
| Follow-ups, Orders list → patient | ✅ | Names link to the patient page (rows, cards, drawer, orders list) |

---

## Changelog

- 2026-12-01: First version.
- 2026-12-01: Added read-only Orders pages, recent orders on product details and links to follow-ups and source
  assessments.
- 2026-12-01: Patient page reads live stage values and adds Orders and Follow-ups cards; removed its draft notice.
  Fixed its Assessments card showing another patient's records.
- 2026-12-01: Operations can mark orders shipped and delivered. Delivery opens the first follow-up per item,
  and Orders and Follow-ups share a demo reset.
- 2026-12-01: Added demo refill placement for eligible Basic and approved prescription follow-ups. Delivery
  opens the next chain.
- 2026-12-01: Flow shows chains that end without a refill (third No Reply, Stopping). Assessment → Order marked
  partial; added the checkout and refill-placement prescription gaps. Follow-ups and the Orders list link
  patient names, and the patient page back link returns to the page that opened it.
- 2026-12-01: Refill placement checks the approved prescription again; reset restores its uses. Renewal links carry
  the follow-up, so the renewal covers that product. Product rules save to the session and reach delivery,
  refills and the shop. Chains pick their current record by parent link. Patients and Doctors read the live
  patient summary (`docs/handover-dashboard-operations.md` T1–T6).
