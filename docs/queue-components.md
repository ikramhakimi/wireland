# Dashboard Queue Components

All paths below are relative to `views/components/dashboard/`. Both queue pages use `queue-page` for the
responsive sidebar, search, navigation, heading and empty state. Each page supplies its own filters and
result groups, and calls `queue-card` with a formatted `item` and a `layout` of `assessment` or `follow-up`.

Queue-specific classes use the `queue-` prefix, for example `.queue-patient-name`, `.queue-thread-reply`
and `.queue-note-text`.

| Component | Direct callers | Where it renders |
|---|---|---|
| `queue-page.php` | [Assessments](../views/pages/dashboard/assessments.php), [Follow-ups](../views/pages/dashboard/follow-ups.php) | Dashboard queue page shell |
| `queue-card.php` | [Assessments](../views/pages/dashboard/assessments.php), [Follow-ups](../views/pages/dashboard/follow-ups.php), [Card demo](../views/components/design/sections/card.php) | Both queue pages and `/design` |
| `queue-thread.php` | `queue-card.php` (assessment), Card demo | Question and reply preview in the assessment queue card |
| `queue-note.php` | `queue-card.php` (follow-up), Card demo | Handover preview in the follow-up queue card |
| `queue-age.php` | `queue-card.php`, `queue-row.php` | Both queue cards and Workflow List rows |
| `queue-action.php` | `queue-card.php` (assessment), `queue-row.php` | Claim, Review and View |
| `queue-row.php` | [Workflow List](../views/pages/dashboard/workflow-list.php), [Workflow List Sidebar](../views/pages/dashboard/workflow-list-sidebar.php) | Assessment list rows |
| `queue-drawer.php` | Follow-ups, Assessment detail | Follow-up record drawer |
| `queue-record.php` | `queue-drawer.php` | Follow-up history and outcome form inside the drawer |
| `queue-refill-order.php` | `queue-card.php` (follow-up), `queue-drawer.php` | Refill order controls in the card and drawer |

Both assessment queues also call `assessment-release.php` from their cards or rows. [Assessment detail](../views/pages/dashboard/assessment.php)
uses that same confirmation modal and renders the full conversation, staff notes and check-in history with its assessment components.
