# PBDIGIT-429: GB-5 / MEM-12 B0 — evidence that C2 reports attested memberships correctly (Membership side only)

**Status:** ✅ **DONE** — accepted (D-456), merged `9229c4afd`, main-tree verified (2026-11-30); Membership-side contribution to A-9 only, A-9 not satisfied · created 2026-11-29 by Session A (PublicDigit lane) · **Context:** Membership (owner; tests and evidence only) · **Implementing session:** the EKS-108 implementing session (the Principal's act: "same implementing session") · **Minimum journey:** Membership → Newsletter → root Forum (D-423).

**Not PBDIGIT-365.** PBDIGIT-365 belongs to M-S1 ("My membership", scope A of MEM-12), which is not part of B0 (plan §10 F-4).

## Why
The newsletter (S-7) will send to members in standing. By the accepted direction rule, standing reaches Communication **only through Organisation** (CR-02:37, D-161; M-TDD-01 rev 4 :76–77, D-210); Membership's whole part is to state its facts through its published reads C1/C2. Members enter through S-4 `RecordAttestedMembership` (D-441), but **no existing test reads C2 over a membership recorded by S-4** (plan §2.3). B0 supplies that evidence — the **Membership-side contribution relevant to A-9 only** (master plan A-9, MP:35).

## What (scope — exactly the approved plan)
**Plan:** `docs/plans/20261129-1920-gb5-mem12-membership-standing-read-contract-plan.md`, **Rev 3** (committed `2cffd88c1`), approved with B-1 and B-2 (D-450).

A tests-and-evidence slice against the **existing** Membership C2 `CoverageKnownAt` contract:

| # | Test (plan §6) | Property |
|---|---|---|
| T-1 | attested member: C2 at τ₁ gives `seq 1`, `coverage [[e, null)]`, `inForce [[e, u)]`, `suspended []`; at τ₀ before recording, `seq 0`, empty | facts correct; "as known at τ" |
| T-2 | termless attested member (`initialTermUntil = null`): `coverage [[e, null)]`, **`inForce []`** (`Admit.php`:10–11). **A different result is a stop and escalation (D-390 / D-346), not a B0 fix** | D-390; D-442 Q-N3 |
| T-3 | identical row → `membership_already_recorded`; different term → `membership_held_different_facts`; C2 item unchanged | D-388, D-440 (1) |
| T-4 | two routed organisations: no cross-reading; CROSS_ORGANISATION refusal; mirror image | tenant isolation (RULE 9; D-111, D-164) |
| T-5 | an organisation holding attested facts that is not registry-routable → SOURCE_NOT_LEDGER; a registry that cannot answer raises (K-5). **Retained (B-1)** | D-160, D-219 (1) |
| T-6 | **no new test**: run `tests/Architecture/MembershipLedgerIsolationTest.php` **unchanged**, including its planted-fault self-test, and record the result | no second Membership authority (D-103; CR-02:37; spec :120) |
| T-7 | `org_membership_facts` and `MembershipCoverageResolved` outbox rows equal before and after the C2 calls | C2 is read-only |

Each of T-1 … T-5 and T-7 is a characterisation test over existing code; its ability to fail is shown by the **planted fault** named in plan §6, reverted before commit and recorded in the evidence.

**Paths (plan §4, classifier R0):**
- `tests/Feature/Contexts/Membership/Organisational/AttestedMembershipStandingThroughC2Test.php`;
- `tests/Feature/Contexts/Platform/MembershipThroughRoutingTest.php` — only by addition, only if T-4/T-5 reuse its routing harness;
- **developer guide (bounded change):** `developer_guide/membership/46_mem12_b0_c2_over_attested_memberships.md` and its row in `developer_guide/membership/00_index.md`.

## Boundaries (B-1, B-2 — must be preserved)
- **B-1:** T-1 … T-7 are all retained, T-5 included. Tests only, against the existing contract.
- **B-2:** the evidence is **only the Membership-side contribution relevant to A-9**. **This story never claims A-9 is satisfied**; its consumer side (Organisation K-4, then Communication) lies outside it.
- No production code. No change to the C2 (or C1) contract. No new Membership read model, store or second authority (DD-1). No new architecture test.
- No weakening of `MembershipLedgerIsolationTest`, tenancy or any organisation-isolation protection.
- D-210 direction rule preserved: Communication and Deliberation never read Membership; standing is obtained through Organisation.
- **Out of scope:** K-4 `MembersOfScopeAsAt` and `MembershipCoveragePort`, any Organisation standing projection; M-S1; S-2b, S-5, S-6e, S-7, Newsletter; listing C2 in `published-language.json`; UI, migrations, production.
- **Open risks are not resolved here** (plan §12: R-1 … R-5, notably R-2, the isolation guard colliding with a future K-4 consumer).
- **Stop rule (plan §3):** a test that can pass only through a production change, a new architecture, a contract change or a separate Principal decision is stopped and reported with a revised plan.

## Gates before any test runs
1. **Mandatory database-isolation gate (the Principal's act, 2026-11-29):** before the first test run, **positively verify** that the Membership PostgreSQL harness (`scripts/testing/membership-pg.sh`) connects to an isolated test database and not the development database. **If this cannot be confirmed, no test runs: stop and report.** The verification is recorded in the evidence.
2. **Sequencing — resolved (D-451, 2026-11-29):** B0 may run before S-5 (plan §10 F-1), for this story only. D-442's order for the actual MEM-12 standing work is unchanged; S-5 is not authorised by it.

## Acceptance criteria (plan §6 "Done when")
- [ ] Database-isolation gate verified and recorded before the first test run.
- [ ] T-1 … T-5 and T-7 GREEN; every planted fault caught and recorded, then reverted.
- [ ] T-6: `MembershipLedgerIsolationTest` GREEN, unchanged (diff shows no change to it).
- [ ] Architecture suite: no new failure beyond PBDIGIT-358's four (A-12).
- [ ] No production file, migration or contract file in the diff.
- [ ] Developer guide 46 written and indexed.
- [ ] Evidence states the B-2 boundary: Membership-side contribution to A-9 only.
- [ ] Independent review held.
- [ ] The Principal accepts. Engineering does not accept its own work.

## Progress
- [x] Plan Rev 1 → Rev 3 by the EKS-108 implementing session (`189f4508c`, `ca2dbbb1c`, `2cffd88c1`).
- [x] The Principal approved Rev 3 with B-1 and B-2 (2026-11-29; evidence EKS-108 commit `2a538ea57`) — recorded as **D-450**.
- [x] Story created (this file), Session A.
- [x] Sequencing question (Discrepancies 1) answered by the Principal: **D-451**, B0 may run before S-5.
- [x] Implementation by the EKS-108 implementing session (`68ffd42f4`, `a7c75a1eb`, `7e3827e18`); gate deviation accepted (EKS-108 `36971c764`).
- [x] Independent review APPROVE WITH CHANGES (`docs/publicdigit/architecture/reviews/2026-11-29-pbdigit429-b0-independent-review.md`); evidence corrected (`b86e8bdd8`).
- [x] **Accepted (D-456)**; merged `9229c4afd`; main-tree verified (`docs/publicdigit/membership/evidence/2026-11-30-pbdigit429-b0-main-tree/`: 815 tests, the 6 B0 tests pass, only PBDIGIT-432's 15 pre-existing failures).
- [ ] **Follow-up:** the guide-46 row in `developer_guide/membership/00_index.md`, once another session commits its guide-44 row there (D-456 (2)).

## Discrepancies recorded at creation (not resolved here)
1. **Sequencing.** The approval says implementation is authorised once the story id is confirmed; plan Rev 3 §8 says B0 runs after S-5 and an earlier run needs its own decision (F-1). The act does not say whether it also decides F-1. **Resolved by D-451 (2026-11-29): B0 may run before S-5.**
2. **Guide index.** `developer_guide/membership/00_index.md` carries another session's uncommitted guide-44 row (and the guide-45 row is still pending, CONTEXT-publicdigit). The guide-46 row must not sweep that change into a B0 commit.

**Traceability:** D-450 (records the Principal's act) · D-451 (sequencing F-1) · plan Rev 3 `2cffd88c1` · EKS-108 `2a538ea57` · D-442, D-210, D-161, D-162, D-440, D-441, D-390 · master plan A-9 (MP:35), GB-5 (MP:71) · roadmap FWJ-GB5.
