# PBDIGIT-398: boundary guards for the Forum journey (S4, S5 and S6 entry criteria)

**Status:** PROPOSED · not authorised (its own status: NEW) *(status line normalised by PDGE, 2026-12-14, on the Principal's instruction "fix the status lines now"; the story's own text below is unchanged)*

**Status:** NEW (created 2026-11-20) · **Context:** architecture (Membership ↔ Organisation; Deliberation, Communication) · **Kind:** architecture guard (test) · **Not authorised.**
**Found by:** the Geographic Membership Forum delivery and architecture fitness review, finding **AF-05** (`docs/publicdigit/architecture/reviews/2026-11-20-geographic-membership-forum-delivery-and-architecture-fitness-review.md` §8).

## Why

The accepted Context Map (Strategic DDD Baseline v1.1 §5; D-210 §4) says:
- **Organisation** consumes Membership's C1 events and C2 `CoverageKnownAt`;
- **Deliberation and Communication never read Membership**, directly or through its tables.

Today's guards encode this only partly:
1. **Too strict for Organisation.** `tests/Architecture/MembershipLedgerIsolationTest.php` forbids any reference to `App\Contexts\Membership\…\Organisational` or the `org_membership_*` tables outside Membership. Organisation's accepted import of `CoverageKnownAt` will fail it. `CoverageKnownAt` is also not under a `PublishedLanguage` namespace and not in `tests/Architecture/baselines/published-language.json`, so the A-3 ratchet will fail it too.
2. **Too loose for Deliberation and Communication.** A-1 and A-2 forbid `App\Models\…` only in Domain and Application. A future `app/Contexts/Deliberation/Infrastructure` or `app/Contexts/Communication/Infrastructure` adapter could read the **legacy** `members` table or `App\Models\Member`, which the legacy newsletter does today (`app/Services/NewsletterService.php:139-169`).

No consumer exists yet, so nothing is broken. The point is that **the first test of S4, S5 and S6 must be the guard**, not a later fix.

## Scope (proposal; each part inside its own slice's EP-01 plan)

> **Pointer (D-490, 2026-12-03):** the Principal chose **least privilege** for the S4-entry exception below: only the **specific authorised Organisation adapter path** (the one implementing `MembershipCoveragePort`, named when K-4 is planned) may reference C2's published types and `CoverageKnownAt`, **not** all of `app/Contexts/Organisation/**`. See `docs/plans/20261203-1320-mem12-membership-standing-read-tactical-plan.md` §8. The scope text below is updated when this item is planned; nothing is implemented.

- **S4 entry:** a narrow, named exception: only `app/Contexts/Organisation/**` may reference the C1/C2 published types and the `CoverageKnownAt` query, and nothing else under `Membership\…\Organisational`; the exact types listed in `published-language.json`. Planted cases: Organisation importing `CoverageKnownAt` passes; Organisation importing `Member` fails; Deliberation importing `CoverageKnownAt` fails.
- **S5 and S6 entry:** a guard that `app/Contexts/Deliberation/**` and `app/Contexts/Communication/**` reference no `App\Contexts\Membership\…`, no `App\Models\Member`, no `members` or `org_membership_*` table names, in **any** layer. Planted cases for each pattern.
- RED first (planted cases fail), then the guard green on the real tree.

## Not in scope

Any change to legacy code; any change to the accepted direction rules.

## Traceability

AF-05 · D-210 §4 · D-214 §5 · blueprint §9 (the planned "never read Membership" test) · guide `developer_guide/architecture/03_forum_journey_contract_chain.md`.
