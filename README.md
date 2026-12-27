# Laravel Bug Tracker AI: Screenshot Triage Sketch

A Laravel sketch that uploads a bug screenshot, asks a vision model for priority, component, and draft steps to reproduce, and saves an open ticket.

Write-up with honest limits: https://muhammadrauf.com/laravel-bug-tracker-ai-screenshot-triage/

## Honest scope first

This is a sketch, not a bug tracker ready for a real team. Do not upload real customer screenshots until authentication, private storage, human review, and a ticket workflow exist.

- The board does not exist. Livewire is declared but no component or Blade view is committed. The index action loads every ticket into a missing view. There is no Kanban board, table, pagination, search, filter, ticket detail, status change, assignment, comment, edit, close, reopen, notification, or integration. Status is written as Open and can never change through the application.
- Both routes are public. There is no authentication, authorisation, team or project scope, rate limit, captcha, quota, or processing budget. A guest report is assigned to user 1, so attribution is false and a stranger can spend storage and model money. The index loads all tickets with no tenant scope.
- Screenshots are stored on the public disk before triage. There is no private quarantine, signed access, redaction, retention, delete flow, orphan cleanup, content scan, or provider notice. Screenshots can contain customer data, internal URLs, and tokens, and the original stays public even though a resized copy goes to the model.
- Intake captures one image up to about 10 MB and an optional 500 character comment. There is no URL, environment, release, browser, device, account role, goal, expected result, actual result, frequency, workaround, console or network error, log, or video field.
- Steps to reproduce are guessed from a still image. The model cannot see the path, account, test data, or expected behaviour, so generated steps are a draft hypothesis, not verified instructions. There is no reporter review or edit step before the ticket is saved.
- Priority is guessed from visual severity with no severity rubric, affected user impact, workaround, release context, or service level target. Severity, priority, and visual prominence are merged. Component is free text with no project taxonomy, ownership map, or allowlist. Duplicate detection does not exist.
- Mock mode is the default when the key is missing. It returns Medium priority, UI/UX component, and mock steps for every screenshot. The steps say mock, but the ticket is saved as a real open ticket and success is announced. An empty key does not select mock mode.
- Model output is not schema validated. Invalid JSON decodes to null and returning it from an array typed method can raise a type error that the exception handler does not catch. Priority and component values are saved as returned. Provider exception messages are stored as steps to reproduce. The comment and screenshot text are untrusted prompt input with no injection boundary.
- Triage is synchronous in the upload request. There is no queue, progress, retry, duplicate submission guard, idempotency, usage record, cost ceiling, or cleanup when ticket creation fails after storage.
- Image resizing down to 1080 by 1080 at JPEG quality 70 is a sensible cost control, but dense error text can become illegible. There is no crop, zoom region, OCR pass, or original resolution option. The vision model name is hardcoded to an older preview model.
- The Laravel shell is missing: no artisan, bootstrap, configuration, environment example, migrations, base controller, user model, views, factory, lockfile, or tests. The front controller references a bootstrap file that is not committed.

## What is in the code

- BugController with index and store actions.
- VisionTriage service with mock and live vision paths and image resizing.
- BugTicket model with user, screenshot path, comment, priority, component, steps, and status fields.
- Web routes for the board index and bug store.
- Requirements document describing the intended tracker.

## Installation

The committed code cannot assemble until the missing Laravel shell, authentication, migrations, views, and environment example are added, or the classes are copied into an existing Laravel application. The intended local flow is:

```bash
git clone https://github.com/muhammadrauf786/Laravel-Bug-Tracker-AI.git
cd Laravel-Bug-Tracker-AI
composer install
```

Keep uploads private and authenticated before any real screenshot is stored. Fixture screenshots only during development.

## Configuration

Environment variable names referenced by the code and README:

- `OPENAI_API_KEY`

No environment example or boot time validation is committed. The key is read directly from the environment with mock as the default. The vision model name is hardcoded with no timeout, retry, usage record, or cost ceiling configuration.

## Testing

No test suite is committed. Before real use, add fixture screenshot tests covering authenticated team access, quotas, private storage, redaction, structured intake, draft review, severity rubric, duplicate suggestions, invalid model JSON, empty choices, provider failure, double submit, orphan cleanup, board workflow, and mock mode labelling.

Dependencies, Laravel, screenshot upload, and vision model were not run in the 27 December 2026 check. This README is based on a static trace of the committed source.

## Build order

1. Assemble the Laravel shell with authentication, teams, projects, migrations, views, environment example, lockfile, and tests.
2. Require permission before upload, with quotas, private storage, signed access, redaction, retention, and delete flows.
3. Capture structured intake facts, then let the model draft with confidence and evidence for reporter review.
4. Define severity and priority separately, route components from a taxonomy, and suggest duplicate merges to a human.
5. Validate model output, queue triage with retries and uniqueness, and build the board workflow with assignment, comments, filters, and audit history.
6. Label mock mode in the interface and keep sample drafts out of the real backlog.

## Contributing

See [CONTRIBUTING.md](CONTRIBUTING.md). Fixture screenshots only in issues and tests, never real customer evidence.

## License

MIT, see [LICENSE](LICENSE).
