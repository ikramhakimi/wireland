# Handover: Workflow List UI/UX (desktop and mobile)

> Superseded (2026-12-18). `/dashboard/workflow-list/` and `/dashboard/workflow-list-sidebar/` were removed and
> redirect to `/dashboard/assessments/`, which runs the Workflow List in the app layout. The `?queue=` key on the
> review page was removed with them. See [handover-app-layout.md](handover-app-layout.md) and
> [queue-components.md](queue-components.md). The notes below are kept for history.

For the next thread. The task continues the UI/UX review of `/dashboard/workflow-list/`. Rating now: **8.5 / 10**.
Goal of the next thread: raise it on desktop and mobile without overbuilding.

## 1. Working rules (from the user, keep them)

- Reply in **mixed Bahasa Malaysia + English**.
- **Change code only on an explicit "buat"** (or "run build"). Questions ("kenapa?", "OK ke?", "boleh tak?") get
  answers and proposals only.
- **"Jangan assume"**: ask about unclear rules with `AskUserQuestion` and ready-made options. The user dislikes
  typing long answers.
- Every suggestion states **doctor task → action it enables → visual cost**, with a before/after ASCII row.
  No extreme swings. Ratings must be honest; don't overclaim.
- Max ~3 screenshots per review. Prefer `evaluate_script` measurements and `take_snapshot` (save to a file,
  grep it, delete it).
- **PHP 7.4**: no `match`, `?->`, PHP 8 syntax. After edits run `php -l` and check
  `/Applications/MAMP/logs/php_error.log` (24 lines, all old; any new line is ours).
- AGENTS.md:
  - Change notice before any CSS/JS.
  - No new dependencies.
  - 2-space indent, aligned `=` / `=>`, 100–120 char lines.
  - JS hooks last in `class`.
  - Design system (`/design`) is the source of truth.
- **Builds**: never run `npm run build:css` unless the user says so in that request. The auto-mode classifier
  blocked a build that wasn't explicitly asked for. Before using a Tailwind class, grep `assets/build/app.css`.
  It may be minified (1 line, pattern `.class{`) or unminified (pattern `.class {`). `build:css` minifies;
  the committed file is unminified (`watch:css`).
- The dark ☰ button bottom-left is the **demo nav** (`views/components/demo-nav.php`), not product UI. Don't pad
  product pages for it.

## 2. Product goal and locked decisions

- Workflow List is available at `/dashboard/workflow-list/`. The default Assessments queue is at
  `/dashboard/assessments/` (`/doctor/` redirects there).
- Goal:
  - Claim cases easily, with no overlap between doctors.
  - Manage your own cases.
  - See an overview of all cases.
- 2–5 doctors.
- Tabs: **Mine · Open · Reviewed · All Active**.
  - The default tab is Mine when it has cases, else Open.
  - "Reviewed" was renamed from "All Reviewed" so the tabs fit at 360px.
  - No tab dropdown (rejected: it hides the counts).
- All Active: every active case from all doctors, grouped by status.
  - Opens with a workload line: `You 19 · Dr Safwan Jamael 8 · Open 7`.
  - The claiming doctor is shown in a slot before the action on desktop, and under the concern on phones.
- **Release**:
  - Who and when: the claiming doctor, any time before a decision.
  - Where: the ⋯ menu on Mine rows (desktop only), plus a button on the review page.
  - Confirmed in a modal. Notes stay with the case.
  - Status: In Review → New. Awaiting stays Awaiting, unclaimed, in Open.
  - The review page shows "Released by … · date" until the case is claimed again.
- Claim flash: "Assessment claimed for <patient>. It's now in Mine." with a **Review** button.
- Lost claim: "Dr X claimed this assessment first. Choose another from Open."
- Claiming your own case again: "You already claimed this assessment. It's in Mine."
- The review page opened from the list keeps `?queue=workflow-list`, so the sidebar
  highlight (`$page_nav_current`) and the forms all return to the list. `$page_current` stays `assessments`
  because it loads `assessment-ask.js`.
- Update icons only mark a patient reply or a pending consult; the group heading gives the status.
- Awaiting time bar is kept.

## 3. Current row design

```
Desktop (48px, columns aligned)
[avatar] Patient Name   (icon)  Concern › +1                 ━ 7d  [Dr name]  Review ›  ⋮
                                                                  (All Active) (subtle)  (ghost, Mine only)

Mobile (~98–138px)
Patient Name
Concern › +1                 ← 2px gaps (gap-y-0.5); › +1 follows the last word
Dr Safwan Jamael             ← All Active only, text-xs muted
(Replied)          ━ 7d  Review ›    ← 8px above; labels left (mr-auto), age + action right
```

- Review / View use `link link-subtle`:
  - Hover devices: dark at rest, blue when the row is hovered (`group/row` + `group-hover/row:text-blue-700`),
    underline when the link itself is hovered.
  - Touch screens: always blue.
- Claim is the only button (solid).
- ⋯ uses the new button color `ghost`, via the dropdown option `trigger_color`. It is hidden on phones, where
  Release is done from the review page.
- Flags tooltip ("1 health flag") points at the "› +1" chip and opens only on hovering it
  (`.js-component-tooltip-anchor`). Keyboard focus on the button still opens it.
- Avatar is hidden on phones. Name is `truncate` with a `title`.

## 4. Files touched (uncommitted)

| Area | Files |
|---|---|
| State and rules | `includes/assessments-state.php` (release, claim errors, queue `all`, `workflow-list` queue key), `includes/assessment-item.php` (`can_release`, `released`, `doctor`, `action`), `includes/workflow-assessments-demo.php` (seed AS-3131/3132 for Dr Safwan) |
| Pages | `views/pages/dashboard/workflow-list.php` (tabs, workload line, group counts, flash Review button), `views/pages/dashboard/assessment.php` (review page: Release, released line, `?queue=workflow-list`) |
| Row components | `views/components/dashboard/queue-row.php`, `queue-action.php` (`link` option), `assessment-release.php` (modal) |
| Design system | `button.php` + `button.css` (`ghost`), `dropdown.php` (`trigger_color`, item `modal`), `link.css` (`link-subtle`), `tabs.css` (underline gap 12px below 640px), `tooltip.php` + `assets/js/overlays.js` (anchor), `/design` demos for Buttons, Links and Dropdown |
| Layout and docs | `layout-dashboard.php` (`$page_nav_current`, modal.js on workflow-list), `docs/flow-assessment.md` |

Other modified files in `git status` predate this work. Leave them alone.

## 5. Verified

- Browser: Chrome DevTools MCP, page id 2.
- Mobile: `emulate` at `390x844x2,mobile,touch` and `360x780x2,mobile,touch`. Clear the emulation afterwards.
- Desktop: 1440px.
- Results:
  - Release from ⋯ and from the review page. A forced POST by another doctor is rejected.
  - Lost-claim copy. Claim flash with the Review button.
  - No horizontal scroll at 390 and 360. All four tabs fit at 360.
  - All Active footer on one line on phones.
  - Desktop rows 48px with aligned columns.
  - Subtle link: rest, row hover and link hover. Ghost ⋯: rest, hover and open.
  - Tooltip anchor, keyboard focus, and the other tooltips unchanged.
  - No console errors. No new PHP log lines.
- To test hover on an element without a snapshot uid, dispatch `new PointerEvent('pointerenter', { pointerType:
  'mouse' })` on it.
- Demo state lives in the session. `?reset=1` (Reset Demo) restores it.

## 6. Not done yet: candidates for the next thread

1. **Test patient reply on a released Awaiting case.** It should become New in Open. This is the only untested
   path in the claim/release flow; if it breaks, a case can disappear from every tab. The path runs via
   `/account` (`client_reply` action). The user said "nanti dulu", so ask first.
2. **Stale list.** A list left open shows cases another doctor already claimed; Claim then fails gracefully.
   Idea: a small "Updated 2 min ago · Refresh" line. The user hasn't decided whether 2–5 doctors need it.
3. **Review page (`/dashboard/assessment/?id=…&queue=workflow-list`)** has had no full desktop/mobile UI review
   in this thread, only checks for overflow, Back and Release. It is the doctor's main working screen after
   Claim, so it is the likeliest place to gain rating.
   **Partly done** (rated 8/10 desktop and mobile). A "Read reply" link beside "Patient Replied" opens the Review
   tab at the latest question round (`#assessment-reply-latest`, via `reply_anchor` on `assessment-thread`).
   Back now has `mb-6` like the Patient page. Not reviewed yet: Outcome tab (Decision card, 674px) and
   Patient tab in depth.
4. **Done**: the row's "Replied" badge is now `outline` (info), so the age heat bar leads the scan. The review
   page's "Patient Replied" header badge stays solid.
5. **Ghost ⋯ open + hovered**: the fill is slightly lighter than when open and not hovered. Minor.
6. Beyond about 9, the next gains should come from real doctors using it, not more UI polish. Say so instead of
   inventing changes.

## 7. Suggested first step

Re-measure Workflow List at 1440 / 390 / 360 (one screenshot each at most), then give an honest rating per
viewport with 2–4 task-based suggestions. Wait for "buat".
