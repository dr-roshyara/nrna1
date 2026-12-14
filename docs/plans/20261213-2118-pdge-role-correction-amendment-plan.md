# PublicDigit role correction: one bounded amendment (role-review F-1, F-6, F-7, F-8; consistency with D-577 … D-579), EP-01 plan, Rev 1.3

- **Status 2026-12-14 (PDGE; status only, the content is unchanged):** independent review **RV-20261214-02 returned REVISE AND RESUBMIT** (MAJOR: RV2-F01 D-579 F-5 not implemented; RV2-F02 the Build Authorisation test does not encode D-579's eight elements; RV2-F04 stale activation status in the agent and skill files. Also F03, F05 … F13, F15). **Referrals P-1 … P-7 and Q-3 are with the Principal.** No revision until the Principal has ruled. This plan stays PROPOSED; nothing in it is authorised.
- **Rev 1.3 (2026-12-14, PDGE):** **Q-1 decided as D-585 and Q-2 as D-586** (register §11.363); D-581 recorded (design vs slice plan, which C-4 implements). C-5 follows D-585; a new **C-10** (commit-ownership rule in the index working cycle, with a contract test) follows D-586. The essential questions are now closed. The plan is ready for the Principal's review commission.
- **Rev 1.2 (2026-12-13, PDGE, editorial; before any review):** Q-1 states what R3 adds beyond a Build Authorisation; Q-2 names the commit-capable roles and excludes the read-only PD-Reviewer. Prompted by the Principal's reviewer's "Principal review: PublicDigit status and next actions". That review's note on a stale `test_t19` name was already resolved in Rev 1.1.
- **Rev 1.1 (2026-12-13, PDGE, editorial; before any review):** C-7 and its test now reuse the existing "Eight different states, never merged" model in `docs/publicdigit/DEVELOPMENT-STATUS.md` (canonical discovery: no second progress vocabulary), adding only the journey level. Q-1's recommendation is aligned with the Principal's reviewer's tier table ("R0 routine controls and automated checks"). Both changes were prompted by the reviewer's "Principal Architecture and Implementation Review" (conversation-borne).
- **Status: PROPOSED.** Prepared by PDGE under the Stage 3 act `docs/publicdigit/governance/2026-12-13-role-activation-act-PDGE-stage3b.md` (amendment 1). **Planning only.** Nothing in this plan is approved, and no file named in §4 has been changed.
- **Decision basis:** D-580 (one bounded amendment, PDGE plans it), D-577 (Session A implementer only), D-579 (Build Authorisation, slice-plan ownership, PD-Reviewer, tier-scaled review).
- **Story:** none applies (role governance). Commits carry "no story applies".
- **Engineering briefing: skipped — not a product change (role documents, role assets and contract tests; no bounded-context production code).**
- **Next:** independent PD-Reviewer review commissioned by the Principal (Rule A), then a separate Build Authorisation. Then PD-Implementation-Engineer applies it test-first.

## 1. Objective

Make the four role documents state what the Principal has actually ruled, so that each role can act without reading the session log:
- who records decisions;
- what a GO must contain;
- who writes the slice plan;
- who reviews, and how deeply;
- where technology versions come from;
- how progress is reported.

**Business reason:** the roles exist to deliver Membership → Newsletter → Forum (D-423). This amendment is housekeeping. It must not delay MEM-07 (D-576).

## 2. Background and verified defects

Every item below was found in the repository by PDGE on 2026-12-13. It is labelled *verified* unless stated otherwise.

| # | Defect | Evidence | Ruling it serves |
|---|---|---|---|
| V-1 | The four role documents still say "NOT registered. NOT activated. NOT operative." in their headers, although all four activation acts are issued | `pdge.md:3`, `pd-architect.md:3`, `pd-reviewer.md:3`, `pd-implementation-engineer.md:3`. Only `00_index.md` was corrected (`f71b8d739`) | F-1 (D-580) |
| V-2 | The stack line is stale: *"Laravel 11 · PHP 8.2"* | `pd-implementation-engineer.md:10`, `00_index.md:29`. `composer.json`: `laravel/framework ^12.0`, `php ^8.3`. CI uses `php-version` `8.3` in four places and `8.2` in one | F-6 (D-580). The CI split itself is **PBDIGIT-452**, out of scope |
| V-3 | The Build Authorisation row lists four elements; D-579 rules eight | `00_index.md:75` | F-3 (D-579) |
| V-4 | Slice-plan ownership is not stated in any role document | grep `slice plan` over `docs/publicdigit/roles/`: no hit | F-4 (D-579) |
| V-5 | Review depth by risk tier is not stated. Only the classifier's tiers appear, for PDGE's own proposals | `pdge.md:95` | F-5, tier-scaled (D-579) |
| V-6 | PDGE §5 "Three stages" and §6 "Working interpretation" are still marked PROPOSED / "pending the Principal's confirmation". §6 says PDGE may write "when the Principal asks", which contradicts the act-per-stage model | `pdge.md:100`, `pdge.md:114–119` | F-8 (D-580), D-578 |
| V-7 | No business-journey progress model. `pdge.md:127` states only that the journey is not an implementation sequence | `pdge.md:127` | F-7 (D-580) |
| V-8 | Session A's role is not stated in the role documents (implementer only) | no hit for "Session A" as PD-Implementation-Engineer in `pd-implementation-engineer.md` | D-577 |

**Not verifiable (stated):** the full texts of role-review F-1 … F-8 are not in the repository (register §11.362). F-1 "role corrections" is therefore planned as V-1 and V-8 only. Any further F-1 content must come from the Principal.

## 3. Scope

**In:** the edits in §4 to the five role documents, and only where a contract test or a skill or agent must stay consistent with them.

**Out:**
- registry entries;
- new roles or a fifth agent;
- D-214, D-351 and the bounded-context model;
- PBDIGIT-452 (CI PHP versions);
- `CLAUDE.md` (it also says Laravel 11 / PHP 8.2; separate authority);
- any product code;
- KnowledgeOS, EKS and PKS files.

## 4. Proposed changes (exact files)

| # | File | Change | Fixes |
|---|---|---|---|
| C-1 | `docs/publicdigit/roles/pdge.md`, `pd-architect.md`, `pd-reviewer.md`, `pd-implementation-engineer.md` (line 3) | Add a current-status note above the historical line, as in `00_index.md` (`f71b8d739`): activated 2026-12-13, pointer to each act. **Preserve the historical line.** | V-1 |
| C-2 | `pd-implementation-engineer.md:10`, `00_index.md:29` | Replace the version list with: "**Stack: authoritative sources are `composer.json`, `package.json` and the CI workflows; this document states no versions.**" Name PBDIGIT-452 as the open CI split | V-2 |
| C-3 | `00_index.md:75` (six-acts table) | The Build Authorisation row lists the eight D-579 elements and adds "traceable to one recorded Principal decision; approval of a design is not a GO" | V-3 |
| C-4 | `pd-implementation-engineer.md`, `pd-architect.md` | Implementer: "writes the slice plan from an accepted design; never approves it". Architect: "confirms the slice plan's design coverage (invariants, aggregates, context ownership, contracts, layering)". Cite D-579 | V-4 |
| C-5 | `00_index.md` (working cycle) and `pd-reviewer.md` | A review-depth table by tier: **R0** routine controls and automated checks · **R1** PD-Reviewer light review · **R2** full PD-Reviewer review of plan and implementation · **R3** full review plus Principal approval before implementation. *The R0/R1 depths are PDGE's proposal (Q-1)* | V-5 |
| C-6 | `pdge.md` §5, §6 | Remove "PROPOSED" from §5 (the stage model is in use through four acts). Replace §6 with: the record surface is whatever a recorded Stage 3 act enumerates (today `…-stage3b.md`); commits by explicit paths after ownership inspection; never push. Cite D-578 | V-6 |
| C-7 | `pdge.md` (reporting) | Journey progress model: PDGE reports each capability (Membership, Newsletter, Forum) in the **existing eight states of `docs/publicdigit/DEVELOPMENT-STATUS.md`** ("Eight different states, never merged"; pointer, not a copy), plus one level they lack: **journey verified end to end** (an organisation completes the journey). "A class or API is not a capability" | V-7 |
| C-8 | `pd-implementation-engineer.md` | "Session A operates as PD-Implementation-Engineer (D-577)" | V-8 |
| C-9 | `.claude/agents/pdge.md`, `.claude/skills/role-pdge/SKILL.md` | **Only if** C-6 leaves them inconsistent: the skill's "in Stage 1: write no file" stays; add one line saying that Stage 3 writes follow the recorded act. No tool change to the agent (it stays read-only) | consistency |
| C-10 | `docs/publicdigit/roles/00_index.md` (working cycle) | **Commit ownership (D-586):** every commit-capable role inspects its staged diff, commits explicit paths only, never another session's lines; a blocked commit is not routed around. PD-Reviewer is excluded (read-only). New test `RoleFamilyConsistencyTest::test_f8_commit_ownership_rule_is_stated` (RED today: no such rule in the index) | D-586 |

**Disagreement recorded: KnowledgeOS/EKS material is not removed wholesale.** The instruction asks for "removal of irrelevant KnowledgeOS/EKS-specific material". What exists is of two kinds:
- **scope exclusions**, for example *"Not KnowledgeOS, EKS, PKS"* in `00_index.md:16`;
- **provenance lines** ("Modelled on … `eks` repository"), already marked "precedent, never authority".

Both are relevant, and the first is pinned by `PdgeContractTest::test_t13` (it asserts `KnowledgeOS` appears in the index). Removing it would turn a passing guard RED for no business gain. **Proposed:** keep both kinds, and remove nothing unless the reviewer names a specific line that lends EKS authority.

## 5. TDD: tests first

The amendment changes governing documents, so each ruling gets a contract assertion written **before** the edit. The assertion must fail on the current text (genuine RED: an assertion failure, not a missing-file or parse error).

| Test (new, in the existing suites) | Asserts | RED today because |
|---|---|---|
| `PdImplementationContractTest::test_i10_stack_versions_come_from_configuration` | role doc names `composer.json` and `package.json`; matches no `/Laravel \d+|PHP 8\.\d/` | V-2 |
| `RoleFamilyConsistencyTest::test_f7_role_headers_point_to_their_activation_act` | each role doc names its `…role-activation-act-…md` path | V-1 |
| `PdgeContractTest::test_t17_build_authorisation_has_the_eight_elements` | index row names base commit, file scope, risk tier, test plan, design revision, plan revision, permitted operations, one Principal decision | V-3 |
| `PdImplementationContractTest::test_i11_implementer_writes_but_never_approves_the_slice_plan` + `PdArchitectContractTest::test_a10_architect_confirms_coverage` | the two sentences, citing D-579 | V-4 |
| `PdReviewerContractTest::test_r10_review_depth_by_tier` | `R0` … `R3` each with a depth | V-5 |
| `PdgeContractTest::test_t18_no_pending_working_interpretation` | `pdge.md` has no "pending the Principal's confirmation"; names a Stage 3 act path | V-6 |
| `PdgeContractTest::test_t19_journey_progress_points_to_the_status_states` | `pdge.md` names `DEVELOPMENT-STATUS.md` as the state vocabulary and contains "journey verified"; no second state list | V-7 |

**Regression:** all five existing suites stay GREEN (today: Pdge 25, PdArchitect 9, PdImplementation 9, PdReviewer 8, RoleFamily 6 test methods, counted by PDGE, not run). T7 (paths resolve) and T8 (D-numbers resolve) cover every new citation.

**Planted faults (each must turn a test RED, then be reverted):** reinsert "PHP 8.2"; drop "base commit" from the GO row; restore "pending the Principal's confirmation"; delete one tier row.

**Run by the implementer**, not by PDGE: PDGE's command class excludes test runners (`pdge.md` §5). The suites run in the implementer's worktree, never against the development database (they are file-reading tests).

## 6. Risk tier

`npm run engineering-path:classify` on the intended paths (run by PDGE, 2026-12-13): **R2 (plan required, EP-01)**.
- `tests/Architecture/PdgeContractTest.php`: R2.
- `.claude/agents/pdge.md` and `.claude/skills/role-pdge/SKILL.md`: R1.
- The five role documents: R0.

The other three test suites were not separately classified; they lie under the same `tests/Architecture/**` rule (R2).

## 7. Design decisions

- **One amendment, independently verifiable changes** (D-580): one test per ruling, so a reviewer can accept or reject each C-n separately.
- **Historical lines preserved** (as at `f71b8d739`): status corrections are added above, never rewritten.
- **Versions by reference**, not by value (F-6): no version number can go stale in a role document again.

## 8. Risks

- **Shared worktree:** other sessions hold uncommitted work, including in `DEVELOPMENT-STATUS.md`. The implementer stages explicit paths only and inspects the staged diff for ownership.
- **Regex brittleness:** contract tests on prose can pin wording. Assertions target the ruled elements, not whole sentences (as T16 already guards against copied normative text).
- **Scope creep into a role redesign:** the reviewer should refuse any C-n not traceable to V-1 … V-8.

## 9. Open questions for the Principal

| # | Question | Class | Recommendation |
|---|---|---|---|
| Q-1 | Review depth for **R0** and **R1** (D-579 says "tier-scaled" without defining depths) | essential | R0 routine controls and automated checks, no PD-Reviewer review; R1 a light PD-Reviewer review; R2 full; R3 full plus your approval before implementation. **What R3 adds (Rev 1.2):** every implementation already needs your Build Authorisation (D-579). R3 additionally needs **your approval of the reviewed slice plan itself and your explicit acceptance of the named risk**, recorded as a decision, before the Build Authorisation can be issued (`.claude/CLAUDE.md` EKS-77: "R3 EP-01 plan and human (Principal) approval before implementation") |
| Q-2 | Make the **commit-ownership check** (inspect the staged diff, explicit paths, no other session's lines) a rule for **every commit-capable role** (PDGE under a Stage 3 act, PD-Architect, PD-Implementation-Engineer)? **PD-Reviewer is read-only and commits nothing**, so the rule binds it only if its mandate ever changes (Rev 1.2). It is the reviewer's recommendation, not yet your decision | essential (it would add a rule) | Yes. Add it to the index working cycle as C-10, with a contract test |
| Q-3 | Does role-review F-1 contain anything beyond V-1 and V-8? | optional | If yes, name it; otherwise F-1 = V-1 + V-8 |
| Q-4 | KnowledgeOS/EKS lines: keep the scope exclusions and provenance lines (§4)? | optional | Keep |

## 10. Review requirement (for the Principal's commission)

**Artefacts:** this plan at its committed revision; the five role documents; the five contract suites; register §11.362.

**Questions for the reviewer:**
1. Does each C-n trace to a ruling, and does any go beyond it?
2. Is each new test a genuine RED on today's text?
3. Does C-6 widen PDGE's authority beyond D-578?
4. Is the KnowledgeOS/EKS disagreement sound?

**Reviewer:** PD-Reviewer, top-level session, reporting directly to the Principal (Rule A).

## 11. Task checklist and progress

- [x] Verify defects against the repository (V-1 … V-8)
- [x] Classify risk (R2)
- [x] Principal: Q-1 (D-585), Q-2 (D-586). Q-3 and Q-4 (optional) remain open; the reviewer may comment on them
- [ ] Principal commissions PD-Reviewer
- [ ] Revision after review, if needed
- [ ] Principal: Build Authorisation (the eight D-579 elements)
- [ ] PD-Implementation-Engineer: RED → GREEN → planted faults → regression → evidence
- [ ] PD-Reviewer: implementation review → Principal acceptance

## Traceability

D-577 … D-580 (register §11.362) · Stage 3 act `…-PDGE-stage3b.md` · handover `docs/publicdigit/governance/2026-12-13-session-a-to-pdge-governance-handover.md` §4 items 10–11 · the Principal's reviewer's review "Principal Review — PublicDigit Session A Report" (conversation-borne).
