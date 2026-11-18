# 11 — COM-04: the legacy sending freeze (D-310)

**Decision (2026-11-18, D-310).** No **new** newsletter publication is sent through this legacy Newsletter until the legal basis, consent and retention (COM-03 / U-3) are clarified **and** the Principal authorises resumption or replacement.
- Subscribers, consent history, templates, drafts, sent messages and archives are kept untouched.
- Transactional and service emails, and unsubscribe handling, are **not** covered.
- This is a freeze, not a retirement.

> **Current state: the freeze is DECIDED but NOT ENFORCED in code.** Until a code guard is authorised, the freeze is procedural: an organisation administrator can still press **Send**. Do not send legacy newsletters.

## How sending works today (inspected 2026-11-18)

| Step | Where | What happens |
|---|---|---|
| 1 | `PATCH /organisations/{org}/newsletters/{id}/send` → `OrganisationNewsletterController::send` | authorises access, then calls the service |
| 2 | `NewsletterService::dispatch()` | only from `draft`. It creates the `pending` recipients, sets status `queued`, writes an audit entry, and queues `DispatchNewsletterBatchJob` on `emails-normal` |
| 3 | `DispatchNewsletterBatchJob` | `queued` → `processing`; chunks the pending recipients and queues `SendNewsletterBatchJob` per chunk |
| 4 | `SendNewsletterBatchJob` | at the start of each batch: stops if the newsletter is cancelled or failed, and checks the per-campaign kill switch (guide 06). Then `Mail::to(...)->send(...)` per recipient |

- **There is no automatic scheduler.** `scheduled_for` exists on the model, but no console schedule reads it. Every send starts with step 1.
- **The kill switch (guide 06) is not a freeze.** It cancels **one** campaign automatically on a failure rate above 20 %, and marks it `failed`, which would misrepresent a frozen campaign.

## Proposed enforcement (not implemented; needs the Principal's go)

1. **One flag, fail-closed:** `newsletter.legacy_sending_frozen`, default **true** in code (a missing environment value means frozen). Lifting it is an administrator act, done only after the Principal authorises it.
2. **Guard at the only entry point:** `NewsletterService::dispatch()` refuses while frozen. The draft is kept, an audit entry is written, and the controller shows the reason.
3. **Guard at batch start** (only if the Principal decides that in-flight campaigns stop): `DispatchNewsletterBatchJob` and `SendNewsletterBatchJob` return without sending. Recipients stay `pending` and the status is not set to `failed`, so the record stays truthful.
4. **Untouched:** unsubscribe (`NewsletterUnsubscribeController`), bounce handling, all transactional mail, the queues and the mail configuration.
5. **Tests first:**
   - send is refused while frozen, and nothing is queued (`Queue::fake`);
   - a batch sends nothing while frozen (`Mail::fake`);
   - unsubscribe still works;
   - lifting the flag restores the current behaviour.
6. **Frontend:** the Send button could show the freeze. That is Session B's legacy screen, and optional.

**Traceability:** D-310 · COM-03 · COM-04 · U-3 · register COM-04.
