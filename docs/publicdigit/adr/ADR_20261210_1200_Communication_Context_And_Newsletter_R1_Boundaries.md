# ADR: Communication as a new bounded context, and the boundaries of Newsletter R1

**Status: ACCEPTED by the Principal on 2026-12-10 (D-548)** — with the plan `docs/plans/20261210-0815-s7-newsletter-r1-plan.md` Rev 2.4.1. Development and test only; no real sending; no production entry point.

**Story:** PBDIGIT-446 (S-7 Newsletter R1), under the epic PBDIGIT-406. **Plan reviews:** Rev 1 REVISE → Rev 2 verified with observations → Rev 2.1 accept with conditions → Rev 2.3 accept with conditions → Rev 2.4 verified with observations (`docs/publicdigit/architecture/reviews/2026-12-10-s7-newsletter-r1-plan-*`).

> **What this ADR decides, in one line:** *Newsletter R1 is built in a new Communication bounded context that consumes only other contexts' published Application contracts through its own ports and adapters, takes its time from Organisation, its authority and participation rule from Governance, its audience and contacts from Organisation, and never reads Membership.*

## 1 · Context
- The minimum capability: founded organisation → attested register import (S-5) → in-force members (PBDIGIT-445, D-546) → **Newsletter R1** → root Forum.
- **No Communication context exists.** The legacy newsletter (`app/Services/NewsletterService.php` and its controller, jobs and tables) reads `members` and `users` directly, sends to the login address, authorises by the admin role, and is frozen (D-310, D-312, D-331). It contradicts D-210 / CR-02:37 and D-354, and is not reused.
- R1's scope is fixed by D-351 (3) and its temporal contract by D-367.

## 2 · Decision
1. **A new bounded context, Communication** (`app/Contexts/Communication`), owns series (a local operational record), issues, the send snapshot, delivery records and per-series opt-outs. It enters `docs/knowledge/schema/bounded-contexts.yaml`.
2. **Dependencies only on published Application contracts**, each imported **only by a Communication Infrastructure adapter** behind a Communication-owned port:
   - Organisation: K-4 `MembersOfScopeAsAt` (the audience at τ), `OrganisationCalendarQuery` (`localDateAt`; **`now()`, to be added by O-1**), `PersonContactQuery` (contact at delivery);
   - Governance: **primitive-typed published entries for K-5 (`sendNewsletter`) and K-7, and the authority answer(s) for series operations, to be published by G-1** — never a Governance Domain type (D-408).
3. **Communication never reads Membership** (D-210, CR-02:37), the login address (`users`, D-354, D-179) or the legacy newsletter. **The first test of the context is a boundary guard** enforcing this (`tests/Architecture/CommunicationBoundaryTest.php`, slice C-0).
4. **Time:** one τ per send from Organisation's published `now()` (D-418 (3): Organisation's clock adapter is the single reader of an organisation's "now"); d = `localDateAt(τ)`.
5. **Authority:** sending is authorised by K-5 `sendNewsletter` at send time (D-367); **which Governance answer authorises establishing, drafting and closing a series is decided in G-1** (D-300 option B undecided; D-60; blueprint §5.1 step 1). Communication never creates or changes a designation.
6. **Audience:** K-4's members at τ, filtered by Governance's K-7 rule at d (after D-368 F5/F6 are resolved by Governance), minus per-series opt-outs; frozen in a snapshot that holds **no address**. A refusal is never an empty audience.
7. **Delivery** (plan §4.4): the contact read at delivery (T-4); claims that update the delivery row (`FOR UPDATE SKIP LOCKED`; no double claim); an opt-out linearised with the claim by a namespaced advisory lock; no external call inside a transaction; compare-and-set writes; **`outcome-unknown` for an uncertain provider outcome, never retried automatically and never success**; no exactly-once claim.
8. **Amendments of ARB-accepted designs, for R1 (decided by the Principal at ARB level, D-548):**
   - **Q-4:** D-216 (2), blueprint T4-4 and M-TDD-01 rev 4 delivery-protocol rows 3 and 9 — the snapshot keeps no contact reference; the delivery uses `PersonContactQuery::contactFor(organisation, personRef)` and records `(personRef, state, reason, times)` only;
   - **Q-15:** M-TDD-01 rev 4 rows 4–6 — the state `outcome-unknown`; retry narrowed to `failed` (bounded); `outcome-unknown` not resumed; **blueprint T4-5 ("accepted never resent") kept**. Accepted risk: a delivery may be lost rather than duplicated, until the provider's idempotency exists (D-210 (4)).
9. **Production restrictions (Q-14):** no HTTP route, controller, command, job, scheduler, logger or exception reporter; a `.test`-only development mail adapter and a refusing default (Q-8); synthetic data only (D-427/D-428, D-489).

## 3 · Consequences
- **Prerequisite stories in other contexts**, each with its own plan, review and GO, before C-2: **G-1** (Governance; proposed PBDIGIT-447) and **O-1** (Organisation: an additive published `now()`).
- **Published-language growth** (A-3, D-408): only Application `Published`/`PublishedLanguage` types are listed, per slice.
- **A-9** is re-proved on the consumer side by S-7's end-to-end test; it stays partly open (the Membership half of PBDIGIT-398; D-546).
- **Production** stays blocked: PBDIGIT-444, counsel (D-158, D-353), the provider's idempotency [EXT].

## 4 · Alternatives considered (rejected)
- Extending the legacy newsletter — contradicts D-210, D-354; frozen.
- Reading K-5/K-7 with Governance Domain types, or amending D-408 — rejected (Q-12 (b)).
- A Communication-owned database-clock reader (Q-1 (a)) — rejected in favour of D-418's single reader.
- Authorising every series operation with `sendNewsletter` (Q-13 (a)) — rejected (D-300).
- Following the accepted retry text (every non-accepted record) without provider idempotency (Q-15 (b)) — rejected for R1 (duplicates).

**Traceability:** D-548 · D-547 · D-546 · D-351 (3), D-367, D-418, D-408, D-300, D-60, D-361, D-362, D-368, D-347, D-161, D-213, D-151, D-354, D-179, D-210, D-216, D-489, D-491, D-427, D-428 · M-TDD-01 rev 4 · CR-01, CR-02 · PBDIGIT-406, PBDIGIT-446, PBDIGIT-398, PBDIGIT-444.
