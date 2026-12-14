# PBDIGIT-422: Reissuing the founding registrar's code after it expires unredeemed

**Status:** PROPOSED · not analysed; not authorised (its own status) *(status line normalised by PDGE, 2026-12-14, on the Principal's instruction "fix the status lines now"; the story's own text below is unchanged)*

**Status:** NEW (created 2026-11-27 by Session A, from the S-6c-1 review's observation S6c1-13) · `NOT_ANALYSED` · **Not authorised; outside D-433.** · **Contexts:** Platform (founding step 6), Identity (bootstrap reissue) · **Kind:** story (follow-up)

## What was observed
Founding step 6 (S-6c-1) delivers the registrar's one-time code once and marks it delivered. Repeating the step afterwards sends nothing.

If that code then **expires unredeemed** (the 14-day window, D-199), step 6 never reissues it. The registrar has no way to sign in, and there is no recorded path to give them a new code.

## Why it matters
I-TDD-02 §9.3 allows a **deliberate reissue** while no bootstrap claim has been redeemed and the organisation is still `provisioning`. It needs a new op id, and the counterparty resubmits the address (B2). S-6c-1 has no way to request a deliberate reissue after a delivery.

## Scope (to be planned)
A deliberate, explicitly requested reissue of the founding registrar's code, under the §9.3 conditions. It might be an explicit option on the founding step, recorded in the step log.

## Not in scope
- Production (D-244 (4), D-428).
- An ordinary claim after `operational` (P-A, `manage-claims`).

**Traceability:** S-6c-1 review `docs/publicdigit/architecture/reviews/2026-11-27-pbdigit419-s6c1-independent-implementation-review.md` (S6c1-13) · I-TDD-02 §9.3 · D-199, D-433 · PBDIGIT-419.
