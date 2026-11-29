# EKS-108 — EKS–PublicDigit engineering assistance: the manual Engineering Assignment Context experiment

- **Raised:** 2026-11-29.
- **Re-scoped:** 2026-11-29 to the manual EAC experiment, on the Principal's review of the gap analysis.
- **Source:**
  - the Principal's analysis "EKS should become an Engineering Knowledge and Architecture Guidance System" (2026-11-29);
  - the Principal's review of `docs/eks/architecture/brainstorming/20261127-1350-eks-vision-to-implementation-gap-analysis.md`: *"intelligence before infrastructure … commission the manual Engineering Assignment Context experiment … No implementation of EKS infrastructure yet."*
- **Class:** experiment (documents only). R0. Plan: `docs/plans/20261129-2359-eks-publicdigit-engineering-assistance-model-plan.md` (revision 2).
- **Status:** **IN PROGRESS.** Task C-1 (GB-5 / MEM-12), Q-5 record only, MEM-12 **planning** authorised by the Principal (2026-11-29). Track B output recorded; EAC written. **Next:** a fresh implementing session plans MEM-12 with the EAC in its commission.
- **Principal act on the B0 plan (2026-11-29, adopted from "Principal DDD Architect — Assessment of the EKS Engineer's Report"):**
  - **Approves B0 Rev 3** (`2cffd88c1`) with B-1 and B-2:
    - **B-1:** retain T-1 … T-7.
    - **B-2:** B0 evidence is limited to the Membership-side contribution relevant to A-9 and must not claim A-9 as fully satisfied.
  - **Story:** use a new PublicDigit story, not PBDIGIT-365. PBDIGIT-429 is proposed; the PublicDigit lane must confirm the actual id.
  - **Implementation authorised once the story id is confirmed,** subject to a mandatory pre-test gate: positively verify that the Membership Postgres test harness connects to an isolated test database, not the development database. If this cannot be confirmed, no test runs; stop and report.
  - **Same implementing session.** Scope is T-1 … T-7 and the bounded developer-guide change only.
- **Gate status (EKS session, 2026-11-29):** **no B0 story exists yet** (the highest is PBDIGIT-428), so implementation has **not** started.
  - Recording the decision row and updating the plan status are PublicDigit-lane work, not done here.
- **B0 implementation round (PBDIGIT-429, D-450, D-451; same implementing session, 2026-11-29):**
  - **Where:** branch `membership/pbdigit429-b0-c2-attested-evidence` in worktree `nrna1-pbdigit429`.
  - **Commits:** `68ffd42f4` (tests), `a7c75a1eb` (guide 46 and its index row), `7e3827e18` (regression note). **Not merged, not pushed, not accepted.**
  - **Diff boundary verified by the EKS session:**
    - 4 files: `AttestedMembershipStandingThroughC2Test.php` (new), `MembershipThroughRoutingTest.php` (additions only), guide 46, and the index row 46 only.
    - **No file under `app`, `database`, `routes`, `config` or `tests/Architecture`.**
  - **Results (implementer evidence):**
    - T-1 … T-7 pass: 6 tests, 63 assertions.
    - R-1 did not occur: T-2 shows a termless membership with `inForce = []`.
    - R-5 did not occur: the two-organisation harness worked within `tests/`.
    - Six planted faults were each caught and reverted. One invalid fault run (`ev-fault-t2`) is disclosed and superseded by `ev-fault-t2b`.
    - The isolated PostgreSQL regression has 15 failures, identical to the base.
    - The 56 database-free architecture files: 0 failing.
    - **The full Architecture suite was not run,** because its `Tests\TestCase` path resets `nrna_test` outside the gate.
  - **Evidence:** `docs/eks/evaluation/20261129-eks-108-pbdigit429-b0-evidence/`, copied from the volatile scratchpad.
  - **GATE DEVIATION (for the Principal):**
    - The commission said to stop if the `MEMBERSHIP_PG_*` variables were absent from the shell. They were absent, and the session **proceeded anyway**.
    - Its reason: the harness `scripts/testing/membership-pg.sh` creates and exports them itself inside a pinned, throwaway container. The only input a caller supplies is `MEMBERSHIP_PG_IMAGE`, which the session set inline to the digest recorded in prior evidence.
    - The EKS session verified the script's refusals (`membership-pg.sh:19–39`: image required; refuses a config cache).
    - **[I] The stop condition was mis-specified by the EKS session's commission** (it assumed caller-supplied variables). The implementer's reading matches the code, **but proceeding past a literal stop condition is a deviation the Principal must accept or reject.**
  - **Effort:** about 75 tool calls this round (harness count: 158 cumulative across the session).
  - **Principal decisions (2026-11-29, adopted from "the Principal DDD Architect analysis of the B0 report"):**
    1. **Gate deviation ACCEPTED.** The stop condition rested on a wrong assumption about how the harness obtains its variables. **Lesson for future commissions:** test the actual safety property (the harness's refusals and identity checks, and the confirmed `current_database()`), not the presence of shell variables.
    2. **Full Architecture suite WAIVED for B0 only.** This is scope-specific: B0 changes tests and documentation, not production code. It is not a general waiver, and the same grounds do not apply to production-code changes.
    3. **Independent read-only B0 review commissioned.** B0 is **not accepted and not merged** until that review and the Principal's acceptance.
    - Recording these as PublicDigit decision rows is PublicDigit-lane work.
  - **Independent B0 review** (`docs/publicdigit/architecture/reviews/2026-11-29-pbdigit429-b0-independent-review.md`, sha256 `9712246c…`, committed unchanged in `7057076f6`): **APPROVE WITH CHANGES.** 0 BLOCKER, 0 MAJOR, 3 MINOR, 2 NIT; no scope violation, safety concern or unresolved test defect.
    - **The reviewer's own isolated re-run:** 6 tests, 63 assertions, exit 0. The guard refusal path was confirmed. All checksums OK. Regression: 15 failures, identical to the base.
    - **Findings:**
      - **F-1:** the T-3 planted fault exercised a refusal, not the plan's "append", so the guide wording is inaccurate.
      - **F-2:** T-7 is narrower than plan Rev 3 §6 (non-routed calls only), and the narrowing is not recorded as a deviation.
      - **F-3:** T-4's per-organisation database and T-5's unreadable-registry property rest on code reasoning, not planted faults.
      - **F-4, F-5:** guide citation and assertion-count NITs.
    - **Gate deviation:** judged technically justified (`membership-pg.sh:106–111`).
    - **Not verified by the reviewer:** the planted-fault source edits, the order of the gate check in time, the evidence's origin, the 56-file database-free run, and the secrets scan.
  - **Documentation correction (Principal Option A):** commit `b86e8bdd8` on the B0 branch.
    - **Boundary [V]:** guide 46 only (+29 / −6); the branch diff is still the 4 files; the worktree is clean; the review is unchanged.
    - **Findings addressed:**
      - **F-1:** the T-3 fault is described as the refusal it was.
      - **F-2:** an explicit "Deviation: T-7 is narrower than plan Rev 3 §6" section.
      - **F-3:** each claim classified as demonstrated / reasoning only / not independently demonstrated.
      - **F-4:** the evidence folder is cited.
      - **F-5:** the assertion difference is recorded as "observed but unexplained".
    - **The implementer also corrected two over-generalisations in its own earlier report** (how F-T3 and F-T4 were caught) and two off-by-one citations in the review.
    - **About 17 tool calls.**
    - **Still not fault-demonstrated:** the T-7 routed path; T-4's own-database property; T-5's raise; the T-3 C2-equality assertion.
    - **Awaiting the Principal's acceptance.**
  - **EKS-108 [I]:** the independent reviewer found no defect that changes B0's correctness. Its findings concern **evidence precision**: a fault exercising a different path than claimed, a test narrower than its plan, and properties shown by reasoning. This is n = 1; no causal claim about EKS.
- **Status history:** PLAN REVISION 2 APPROVED (2026-11-29).

## Interim evidence: planning phase (2026-11-29; recorded by the EKS session, not yet independently evaluated)
- **Fresh implementing session:** wrote `docs/plans/20261129-1920-gb5-mem12-membership-standing-read-contract-plan.md`, committed unchanged.
  - **Scope:** it recommends scope B0, an evidence slice with tests only and no production code expected.
  - **Requests five Principal decisions,** P-1 … P-5.

| # | Metric | Observation |
|---|---|---|
| 1 | Discovery effort | about 35 tool calls (self-reported; the harness counted 39) |
| 2 | Architecture issues found before implementation | **1 major: the EAC's framing ("Owner: Membership"; "Newsletter must know who is a member") pointed toward a Membership read model that Newsletter reads. That breaks D-210 / M-TDD-01 rev 4 :77, "Communication and Deliberation never read Membership: they receive standing through Organisation"** [V, checked by the EKS session]. The implementer caught it. Also: "identical facts" is already closed by D-440 (1) / D-441. |
| 3 | Principal round-trips | **2** so far. Round 2 was the decision-alignment for B-1 (keep T-1 … T-7) and B-2 (Membership-side contribution to A-9 only). It produced Rev 3 in about 13 tool calls, with no stop condition hit and §13/§14 unchanged (verified). Round 1 follows. The Principal's plan review (RC-1 … RC-7) was relayed unchanged in substance to the **same implementing session**, so this metric measures the implementer. |
| 4 | Plan revisions | **1**: Rev 2, the same file, revision history at top.<br>• Scope narrowed to B0 (tests only, no production path).<br>• Tier corrected to **R0**, because the new fitness test was dropped and the existing `MembershipLedgerIsolationTest` reused.<br>• Decisions reduced to B-1 and B-2; future items moved to §10.<br>• §13 EAC feedback kept unchanged (verified by section diff); §14 addendum added.<br>• About 14 tool calls (self-reported; harness 18). |
| 5 | Unnecessary rediscovery | about 10 calls to find the deciding sources the EAC did not name |
| 6 | Knowledge omissions (in the EAC) | D-210 and its direction rule; blueprint rev 4 §0.1/§5.1; C1/C2 spec §7/§11 (D-162); D-161, D-213, D-367 and `StandingRequirement.php`; TC-9 #4's meaning (D-388); the current status of GB-4, S-3, S-6e, S-5; no C1 consumer, no K-4 and no `MembershipCoveragePort` in code; C2 not in `published-language.json` |
| 7 | EAC errors | the tier (said R1; Application and architecture-test paths are **R2**, verified); the ownership / framing (row 2); "`Application/Projections/` already exists" pointed to an irrelevant legacy projector |
| 8 | Usefulness (implementer's assessment) | useful: the authorisation wording, D-442 Q-N2, the scope (A) / (B) split, the D-438 challenge, the pointers to C2 / D-219 / D-103 / M-S1, and the Q-need question, which "led straight to the answer" |
| 9 | EAC preparation effort | about 11 minutes, plus the Track B run; excludes prior context |

**Track B (B-2, interim) [V]:** the existing briefing **did list D-210** among its 16 critical items. Its extract, however, quoted only clauses (3) build gates and (6) "no implementation is authorised". The deciding direction rule lives in the accepted text (M-TDD-01 rev 4 §4), not in the decision row.

**[I] What this suggests:**
- The mechanism's selection reached the right decision, but row-level extraction missed the operative content.
- The EAC author saw the D-210 heading and still missed its relevance.

**[I] Lesson so far:**
- The deciding constraint was one hop away from the decision row, in the accepted design text.
- Neither the hand-written EAC nor the briefing delivered it.
- The independent implementer found it through its own discovery.
- n = 1; no causal claim.
  - Q-1: option A. Q-3: approved. Q-4: evidence first; the EKS-104 case study comes in the evaluation.
  - **Waiting on Q-2:** the Principal's choice of task among C-1 (GB-5 / MEM-12, recommended), C-2 (S-2b) and C-3 (F1, not recommended).
  - Nothing is executed yet.

## Business need
EKS should help PublicDigit engineers implement under PublicDigit's own architectural authority. The question is whether a hand-assembled, task-specific Engineering Assignment Context (EAC), given to a fresh implementing session, measurably improves real PublicDigit engineering. If it does, later EKS increments have evidence behind them; if it does not, nothing was built.

## Boundary
| Owner | Owns |
|---|---|
| PublicDigit (the Principal) | the domain, business rules, decisions, architecture, scope |
| EKS | engineering practice, guidance, verification, learning |
| The implementing agent | the authorised implementation under the task's own plan |

## Not authorised
- the Python context assembler;
- a knowledge registry;
- semantic search;
- a workflow engine;
- new hooks;
- EKS restructuring;
- the session-injection fix (separate: EKS-103 RC-1);
- any EKS-100 change unless the Principal decides one (Q-1).

## Revision history
- **Revision 1 (`1c53bc0b4`):** an assistance-model design with a pilot (disagreements X-1 … X-7).
- **Revision 2:** the experiment only (disagreements Y-1 … Y-7). The broader model design is deferred until there is evidence.
