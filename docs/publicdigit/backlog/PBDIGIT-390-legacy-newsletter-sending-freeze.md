# PBDIGIT-390 — Freeze the legacy newsletter's sending (COM-04)

**Status:** DONE (implemented and verified 2026-11-18; Principal acceptance separate) · **Context:** legacy Newsletter (`app/Services`, `app/Jobs`) · **Kind:** Principal decision enforcement

**Decisions:** D-310 (freeze new sends until COM-03 / U-3 is settled and resumption is authorised), D-312 (enforce in code; queued sends stop).

## Acceptance criteria

| # | Criterion | Evidence |
|---|---|---|
| 1 | Frozen by default; a missing setting means frozen | `NewsletterSendingFreezeTest::test_the_freeze_is_on_by_default…` |
| 2 | Send refused (422); the draft is kept; no recipients, no job; audit `blocked_by_freeze` | `…test_sending_a_draft_is_refused…` |
| 3 | A queued campaign does not start; it stays `queued`, recipients `pending`; audit `held_by_freeze` | `…test_a_campaign_already_queued…` |
| 4 | A batch in progress sends nothing; recipients stay `pending`; the campaign is not marked failed | `…test_a_batch_in_progress…` |
| 5 | Lifting the flag restores the previous behaviour | `…test_when_the_freeze_is_lifted…` and the existing sending tests (explicitly unfrozen) |
| 6 | Unsubscribe still works while frozen | `NewsletterUnsubscribeTest` token tests run with the freeze ON |
| 6b | Transactional email unaffected; an explicit `true` also blocks | `…test_transactional_email_is_not_affected…`, `…test_an_explicitly_frozen_setting…` (added 2026-11-18) |
| 7 | No regression | newsletter tests: 72, failing exactly the 15 pre-existing `NewsletterAudienceSegmentationTest` failures; Architecture suite: 375, the 4 known Election failures |

**Open questions (guide 11):** stopping an actively sending batch per email; whether the setting may be lifted outside the test environment.

**Not in scope:** the new Newsletter context (S6); deleting or migrating any record; the frontend Send button (Session B, optional); resuming legacy sending.

**Pre-existing, not caused here:** the 15 `NewsletterAudienceSegmentationTest` failures (e.g. a null `actor_user_id` in `newsletter_audit_logs`) fail identically without this change. They are a candidate for their own story.

**Guide:** `developer_guide/newsletter/11-com-04-sending-freeze.md`.
