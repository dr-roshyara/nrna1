# PBDIGIT-419: S-6 — the founding registrar's first sign-in (I-6 bootstrap and Platform founding step 6) and the calendar-recording authority (D-416), for the synthetic pilot organisation

**Status:** IN PROGRESS · S-6 founding prerequisites: S-6c-2a accepted (D-437) and merged; S-6c-2b (the founding command) deferred (D-436) *(status line normalised by PDGE, 2026-12-14, on the Principal's instruction "fix the status lines now"; the story's own text below is unchanged)*

**Status:** NEW (created 2026-11-27 by Session A) · `NEEDS_TACTICAL_DESIGN` · **The EP-01 plan is authorised (D-427, D-428 (9)); code is NOT authorised** until the Principal approves that plan. · **Contexts:** Identity (bootstrap claim; owner), Platform (founding step 6), Organisation (calendar facts; D-416 recording authority), Governance (the founding decision as the source of authority) · **Kind:** story (first working journey; master plan rev 4, D-411, slice S-6; register row FWJ-S6)

## Business need
- **The founding registrar's first sign-in:** to found a party or association on PublicDigit, its founding registrar must be able to sign in for the first time and bind their account to the organisation's person reference.
- **The organisation's calendar:** the founding registrar (or the authority D-416 names) must be able to record the organisation's time zone and established existence. Until that happens, the organisation has no "today" (P2, D-424), so no newsletter can be sent (S-7) and no forum act can be dated.
- **Development and test only, on the synthetic pilot organisation** ("PublicDigit Synthetic Pilot", D-427). Production needs a real pilot (D-428 (7)).

## Rules to protect
- **One bootstrap per organisation for its lifetime** (INV-CLM-2).
- **A bootstrap claim binds identity only.** It confers no constitutional authority; the registrar's authority comes from the recorded founding decision (D-148, D-196, D-385).
- **No Platform staff or contact is an authority source** (D-1a, D-167, D-175, D-193 R-B).
- **The D-428 safeguards (1)–(8)**, including a one-time-code delivery path for development and test that cannot be enabled in production.
- **The calendar** is the organisation database's clock (D-418). There is no UTC or server-date fallback (D-239).

## Scope (to be fixed by the plan)
- **I-6:** issue and redeem the bootstrap claim (I-TDD-02 rev 12 §9; D-198 … D-200).
- **Platform founding step 6.**
- **D-416:** the `CalendarAuthority` and the recording acts for time zone and established existence.
- **The synthetic pilot seed or fixture**, labelled per D-428 (1).

## Not in scope
- A real pilot organisation or production;
- the general B-T1 / B-T2 rule;
- I-7 (claim-first registration);
- P3b (PBDIGIT-418);
- S-2b, S-3, S-4, S-5 and S-7.

## Done when
- The EP-01 plan is approved, including its risk tier from `npm run engineering-path:classify`.
- Each slice goes RED → GREEN in a worktree, with an independent review, the Principal's acceptance and a merge with main-tree verification.
- A developer guide exists for each slice, plus administrator instructions for creating the synthetic pilot in development and test.

## Progress
- [x] DB-4 resolved (D-427); safeguards recorded (D-428)
- [x] EP-03 readiness review and discovery (risk tier R2)
- [x] EP-01 plan Rev 1 written: `docs/plans/20261127-1730-s6-founding-registrar-bootstrap-and-calendar-authority-plan.md`. It splits the work into S-6a (I-6 in Identity), S-6d (redemption page), GB-1, S-6c (founding step 6) and S-6e (CalendarAuthority).
- [x] Plan approved (**D-429**): S-6a and S-6d authorised; GB-1 planning authorised; S-6c, S-6e and Q-1 in Rev 2
- [x] S-6a **implemented and tested** in worktree branch `identity/s6a-i6-bootstrap-claim`, commit `2417ce763`:
  - 16 PostgreSQL tests (77 Identity PostgreSQL tests in total) plus unit and architecture tests; two planted faults caught;
  - tested-code hash `01a3b4b1…`, matching the committed code;
  - guide `identity/06`; evidence `docs/publicdigit/identity/evidence/2026-11-27-pbdigit419-s6a/`.
- [x] S-6a independent review: **ACCEPT WITH CHANGES**, no blocker; 2 major findings (S6a-1: the production-lock guard is too weak; S6a-2: the races do not isolate `BootstrapSlot`), 6 minor and 4 nits. Report: `docs/publicdigit/architecture/reviews/2026-11-27-pbdigit419-s6a-independent-implementation-review.md`
- [x] S-6a findings followed up (the Principal's go, 2026-11-27) in commit `8bda23ab8`:
  - **S6a-1:** the guard scans every direct store call and every second binding, with planted-bypass fixtures;
  - **S6a-2:** races with another reference plus an `$afterLocks` seam. Planted faults F3b (a second bootstrap claim) and F4 (a `40P01` deadlock) are now caught;
  - **S6a-5:** the refused-reissue test; **S6a-9:** the 14-day window is pinned;
  - **S6a-3, -4, -6, -8, -10 … -12** are recorded.

  Identity PostgreSQL 81 OK; unit + guards 49 OK; worktree Architecture shows only the 72 baseline connection errors.
- [x] **S-6a DONE:** accepted (**D-430**), merged (`98256ccb8`, `--no-ff`, no conflict) and verified in the main tree:
  - Architecture against the database: 421 tests, only the 4 known PBDIGIT-358 failures;
  - Identity + Platform unit 227 OK; Identity + Platform PostgreSQL 219 OK (evidence `23`).
- [x] GB-1 plan approved and implementation authorised (**D-431**, story PBDIGIT-420). **GB-1 DONE** (D-432, merge `ff7adc131`)
- [x] **Plan Rev 2 written** (§14 of the S-6 plan): S-6c-1 (founding step 6), S-6c-2 (synthetic-pilot command), S-6e-1 (published `FoundingRegistrarQuery` + the Organisation adapter), S-6e-2 (the registrar's calendar page). Decisions asked: Q-1, Q-4 … Q-8. **Not approved; no S-6c or S-6e code authorised**
- [x] Rev 2 **approved (D-433)**; S-6c-1 authorised
- [x] S-6c-1 sub-steps 1–4 implemented test-first on branch `platform/s6c1-founding-step-6` (worktree `../nrna1-s6c1`, base `7cacda7e2`):

  | Sub-step | Commit | What |
  |---|---|---|
  | 1 | `6e0522d9d` | the application sequence |
  | 2 | `7bb568f24` | code delivery and the synthetic gate |
  | 2b | `c984e6774` | the git-ignored code directory |
  | 3 | `e81743258` | the step log |
  | 4 | `64dcb8e03` | the cross-context adapters, the `--founding-records` mode, the end-to-end test, 11 baselined import exceptions, guide `platform/16` |

  **Tests:**
  - end-to-end 4 OK; regression Platform + Identity + Governance PostgreSQL 323 OK;
  - unit 630 OK; worktree Architecture: no failures;
  - planted faults F1 … F7 caught.
- [x] S-6c-1 sub-step 5: evidence `docs/publicdigit/platform/evidence/2026-11-27-pbdigit419-s6c1/` (commit `9b64e6a57`; tested-code hash `bfe48b8c…`); plan, status, roadmap and session log updated
- [x] S-6c-1 closeout strengthened (`1f4961686`), per the Principal DDD Architect's directive:
  - **evidence `25`:** tested = committed (no code change after `64dcb8e03`; the hash recomputed equal); limitation stated: no pre-commit hash for sub-steps 1–4;
  - **guide-warning disposition:** `database`, genuine, answered by `developer_guide/database/08`; `knowledgeos`, another session's EKS work, not this slice.
- [x] S-6c-1 independent review: **ACCEPT WITH CHANGES**, no blocker. Report: `docs/publicdigit/architecture/reviews/2026-11-27-pbdigit419-s6c1-independent-implementation-review.md`. Findings:
  - **majors:** S6c1-1 (two concurrent runs can leave only a revoked code marked delivered) and S6c1-2 (a crash between delivery and markDelivered, then redemption, makes step 6 refuse for ever);
  - **minors:** 7; **nits:** 3;
  - **observation S6c1-13** moved to **PBDIGIT-422** (reissue after an unredeemed expiry).
- [x] S-6c-1 findings fixed (the Principal's go), branch commit `b304d778d`, evidence 26–35, tested-code hash `cbd946f8…` equal to the committed code:
  - S6c1-1: one founding run per organisation (advisory lock; a second run refused at once); S6c1-2: settles once the registrar has redeemed;
  - all minors and nits fixed, except S6c1-10's structured error line (stated limitation); S6c1-5's three differences recorded in plan §14.6a for the Principal;
  - PostgreSQL: end-to-end 8, Identity adapter 4, regression 330 passed; planted faults P1 … P3 caught.
- [x] **S-6c-1 ACCEPTED (D-434)**, merged `b93c5fe7e`, main-tree verified (evidence 36: unit 243, Architecture only the 4 PBDIGIT-358 failures, PostgreSQL 331 OK). The story stays open: S-6c-2, S-6d, S-6e-1, S-6e-2 remain.
- [ ] S-6c-2, S-6e-1, S-6e-2 (each needs its own go)
- [x] GB-1 plan written: `docs/plans/20261127-1900-gb1-governance-filed-documents-plan.md` (story PBDIGIT-420); awaiting approval
- [x] S-6d implemented test-first (plan §15; branch `identity/s6d-redeem-claim-page`, `91463fe1c`; evidence `docs/publicdigit/identity/evidence/2026-11-27-pbdigit419-s6d/` 01–09; tested-code hash `57db6d53…` = committed)
- [x] S-6d independent review: **ACCEPT WITH CHANGES**, no blocker (8 minor, 3 nits, 6 observations). Report: `docs/publicdigit/architecture/reviews/2026-11-27-pbdigit419-s6d-independent-implementation-review.md`. The reviewer agrees with §15.3 (one neutral message). Observations S6d-14 (timing header) and S6d-15 (client key behind a proxy) moved to **PBDIGIT-423**.
- [x] S-6d findings fixed (the Principal's go), branch commit `36d06d484`, evidence 10–15; three §15.4 deviations recorded in plan §15.9 (S6d-6); PostgreSQL Identity + Platform 252 OK; planted faults R1 … R4 caught
- [x] **S-6d ACCEPTED (D-435)**, merged `58a0aee18`, main-tree verified (evidence 16: unit 243, Architecture only the 4 PBDIGIT-358 failures, PostgreSQL 252 OK). The story stays open: S-6c-2, S-6e-1, S-6e-2 remain.
- [x] S-6c-2 gate decided (**D-436**): split. **S-6c-2a** (the integrated A-2 evidence: step 6 → redeem on the S-6d page → R bound to the registrar's Person; test code only) implemented on branch `platform/s6c2a-a2-end-to-end-evidence` (`af87e477c`, evidence `docs/publicdigit/platform/evidence/2026-11-27-pbdigit419-s6c2a/`); PostgreSQL Platform + Identity 253 OK; planted fault A1 caught. **S-6c-2b** (the command) deferred.
- [x] **S-6c-2a ACCEPTED (D-437)**, merged `639032214`, main-tree verified (evidence 05: PostgreSQL Platform + Identity 253 OK); worktree and branch removed after the merge check. **A-2 (the founding registrar's first sign-in) is met for the synthetic pilot, with integrated evidence.**
- [ ] Remaining in this story: S-6c-2b (deferred, D-436 (2)), S-6e-1, S-6e-2. Next by D-436 (3): the minimum Membership capability gate.
- [ ] Implementation (needs the approved plan)

**Traceability:** D-148, D-196, D-198 … D-200, D-244, D-385, D-411, D-416, D-418, D-423, D-427, D-428 · PBDIGIT-406 (the newsletter epic, which depends on this) · register row FWJ-S6.

## S-6e (added 2026-11-29; D-442 step 3)
- **Scope narrowed (D-449):** S-6e-1 (`FoundingRegistrarQuery`, the Organisation `CalendarAuthority` adapter and binding, the absence guard replaced) **plus the time zone only**, proven end to end by a test. S-6e-2's page and the established-existence flow are deferred to S-6c-2b.
- **Inventory:** `docs/publicdigit/architecture/reviews/2026-11-29-s6e-canonical-discovery-inventory.md` (`386e879d1`): `today()` already exists; S-6e is the recording authority.
- **Tactical design:** `docs/plans/20261129-1516-s6e-calendar-recording-authority-tactical-design-plan.md` — **APPROVED Rev 2.1 (D-452)** (R2): Q-E1 … Q-E5, D-S1 (extract the founding-registrar rule), D-S2 (propagate failures) decided as recommended. **Implementation authorised** (dev/test, test-first, `../nrna1-s6e`; stop for acceptance). Reviews: Rev 1 `docs/publicdigit/architecture/reviews/2026-11-29-pbdigit419-s6e-plan-independent-review.md` (APPROVE WITH CHANGES); Rev 2 validation `docs/publicdigit/architecture/reviews/2026-11-29-pbdigit419-s6e-plan-rev2-independent-validation.md` (APPROVE WITH CHANGES; applied in Rev 2.1).
- [x] Inventory · [x] scope (D-449) · [x] plan Rev 1 · [x] independent plan review · [x] plan Rev 2 · [x] independent validation · [x] plan Rev 2.1 · [x] the Principal's answers and approval (D-452) · [x] implementation test-first (branch `organisation/s6e-calendar-recording-authority`, `bc25f21dd` … `e67978498`; 19 planted faults caught; isolation gate verified) · [x] independent implementation review: ACCEPT WITH CHANGES (`docs/publicdigit/architecture/reviews/2026-11-30-pbdigit419-s6e-independent-implementation-review.md`) · [x] findings fixed test-first (D-453; S6EI-3 accepted and disclosed) · [x] **accepted (D-454)** · [x] **merged `555742730`, main-tree verified** (evidence 10: unit and Architecture at baseline; Organisation PostgreSQL 65 OK; full suite only PBDIGIT-432's 15 pre-existing). **S-6e DONE.** Worktree `../nrna1-s6e` and branch kept until removal is authorised.

