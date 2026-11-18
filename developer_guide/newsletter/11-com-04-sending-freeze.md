# 11 — COM-04: the legacy sending freeze (D-310)

**Decision (2026-11-18, D-310).** No **new** newsletter publication is sent through this legacy Newsletter until the legal basis, consent and retention (COM-03 / U-3) are clarified **and** the Principal authorises resumption or replacement.
- Subscribers, consent history, templates, drafts, sent messages and archives are kept untouched.
- Transactional and service emails, and unsubscribe handling, are **not** covered.
- This is a freeze, not a retirement.

> **Current state (D-312, PBDIGIT-390): ENFORCED IN CODE, frozen by default.** Sending is refused, and campaigns already queued or in progress stop. See **Administrator instructions** below: workers must be restarted after deployment, or the old code keeps sending.

## How sending works today (inspected 2026-11-18)

| Step | Where | What happens |
|---|---|---|
| 1 | `PATCH /organisations/{org}/newsletters/{id}/send` → `OrganisationNewsletterController::send` | authorises access, then calls the service |
| 2 | `NewsletterService::dispatch()` | only from `draft`. It creates the `pending` recipients, sets status `queued`, writes an audit entry, and queues `DispatchNewsletterBatchJob` on `emails-normal` |
| 3 | `DispatchNewsletterBatchJob` | `queued` → `processing`; chunks the pending recipients and queues `SendNewsletterBatchJob` per chunk |
| 4 | `SendNewsletterBatchJob` | at the start of each batch: stops if the newsletter is cancelled or failed, and checks the per-campaign kill switch (guide 06). Then `Mail::to(...)->send(...)` per recipient |

- **There is no automatic scheduler.** `scheduled_for` exists on the model, but no console schedule reads it. Every send starts with step 1.
- **The kill switch (guide 06) is not a freeze.** It cancels **one** campaign automatically on a failure rate above 20 %, and marks it `failed`, which would misrepresent a frozen campaign.

## Enforcement (implemented, D-312)

| Where | Behaviour while frozen |
|---|---|
| `config/newsletter.php` → `legacy_sending_frozen` | `(bool) env('NEWSLETTER_LEGACY_SENDING_FROZEN', true)`: **frozen unless explicitly set to false** |
| `App\Services\LegacyNewsletterFreeze::isActive()` | fail-closed: anything other than an explicit `false` (including a missing key) means frozen |
| `NewsletterService::dispatch()` | after the draft check: writes the audit entry `blocked_by_freeze`, then throws `InvalidNewsletterStateException(LegacyNewsletterFreeze::MESSAGE)`. The controller answers **422** with the message. The draft, its recipients (none are created) and the queue are untouched |
| `DispatchNewsletterBatchJob` | a `queued` campaign does not start: the status stays `queued`, recipients stay `pending`, audit `held_by_freeze`. **Nothing resumes automatically** |
| `SendNewsletterBatchJob` | a batch in progress sends nothing: recipients stay `pending` (they document what was not sent); the campaign is **not** marked `failed` |

**Untouched:** unsubscribe (tested while frozen), bounce handling, all other mail, the queues and the mail configuration.

### Testing

```bash
php vendor/bin/phpunit tests/Feature/Organisation/NewsletterSendingFreezeTest.php
```

5 tests, written first. They failed first: 4 failures, because sending still happened. The existing sending tests (batch, dispatch, kill switch, segmentation, the two dispatch cases of unsubscribe) now say explicitly `config(['newsletter.legacy_sending_frozen' => false])`, because they describe sending once it is authorised again.

## Administrator instructions

1. **Deploy as usual, then rebuild the configuration cache** if it is cached: `php artisan config:cache`. No migration is needed.
2. **Restart the queue workers:** `php artisan queue:restart`. **This is essential:** a running worker keeps the old job code and would still send batches already in the queue.
3. **Do not set `NEWSLETTER_LEGACY_SENDING_FROZEN`** (or set it to `true`). Leaving it unset means frozen.
4. **Check:** `php artisan tinker --execute="dump(App\Services\LegacyNewsletterFreeze::isActive());"` must print `true`.
5. **Campaigns already queued** stay `queued` with `pending` recipients. Do **not** reset or delete them. What happens to them when sending is authorised again is a later decision.
6. **Lifting the freeze** (`NEWSLETTER_LEGACY_SENDING_FROZEN=false`, then `config:cache` and `queue:restart`) needs the Principal's explicit written authorisation first (D-310).

**Traceability:** D-310 · D-312 · COM-03 · COM-04 · U-3 · register COM-04 · PBDIGIT-390.
