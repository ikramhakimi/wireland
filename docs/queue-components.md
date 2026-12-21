# Dashboard Queue Components

All paths below are relative to `views/components/dashboard/`. Both queue pages,
[Assessments](../views/pages/dashboard/assessments.php) and [Follow-ups](../views/pages/dashboard/follow-ups.php),
use the app layout the same way:
- views as header tabs (`$page_tabs`, `mode => links`, `tone => inverse`, plain counts)
- search in the toolbar finder (`$page_finder` with the queue's `scope`); results replace the views and tabs,
  with Clear Search in `$page_actions`. The finder's suggestions and the row under the toolbars cover the other
  types (see the finder rule in [handover-app-layout.md](handover-app-layout.md))
- `$page_panel = false`: rows are white cards on the tone-100 page

Rows render through `queue-list` (flat) or `queue-sections` (headed groups with counts). Each queue has its own
row component. Follow-ups also has a team filter: the `tabs` component (underline, `mode => links`)
in the layout's `$page_tabs_aside`, at the end of the header tabs row.

Queue-specific classes use the `queue-` prefix, for example `.queue-row-name`, `.queue-group-title`
and `.queue-age-heat`. None of them has a CSS rule; all styling is Tailwind utilities.

| Component | Direct callers | Where it renders |
|---|---|---|
| `queue-list.php` | `workflow-view.php`, `queue-sections.php`, Follow-ups, Queue Row demo | A flat list of rows (`render_row` callback, optional `header`), or the empty state |
| `queue-sections.php` | `workflow-view.php`, Follow-ups, Queue Row demo | Headed groups with counts (`noun` for the screen reader count) |
| `workflow-view.php` | Assessments | One assessment view: builds the `queue-row` list, sections and the All Active workload |
| `queue-row.php` | `workflow-view.php` | Assessment row (claim, review, release, updates, health flags) |
| `follow-up-row.php` | Follow-ups, Queue Row demo | Follow-up row (client, product and order, due or outcome, contact and drawer action) |
| `queue-age.php` | `queue-row.php`, `follow-up-row.php` | Waiting age (assessments) or due timing (follow-ups) with the heat bar |
| `queue-action.php` | `queue-row.php` | Claim, Review and View |
| `queue-drawer.php` | Follow-ups, [Assessment detail](../views/pages/dashboard/assessment.php) | Follow-up record drawer |
| `queue-record.php` | `queue-drawer.php` | Follow-up history and outcome form inside the drawer |
| `queue-refill-order.php` | `follow-up-row.php`, `queue-drawer.php` | Refill order controls in the row and drawer |

`queue-row.php` and Assessment detail also call `assessment-release.php` (the Release confirmation modal).
Assessment detail renders the full conversation, staff notes and check-in history with its assessment
components.

The `/design` Queue Row section (`views/components/design/sections/queue-row.php`) shows the follow-up row
in `queue-sections` and `queue-list`.

## Adding a queue

1. Write a row component that renders one `<li>` (see `follow-up-row.php`): a white card on tone-100, columns
   from the `@3xl` container, and the actions in a fixed-width slot so rows align.
2. In the page, pass `queue-list` or `queue-sections` a `render_row` callback that calls the row component.
3. Set the page variables listed above, so the header, tabs and finder match the other queues.
