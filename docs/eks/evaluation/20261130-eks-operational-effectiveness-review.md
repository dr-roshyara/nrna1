# EKS Architecture Operational Effectiveness Review — audit report (read-only)

**Date:** 2026-11-30. **Repository HEAD:** `b2a5c8db4` (branch `election-flow-updated`). **Auditor:** an independent read-only subagent. It is not independent of the model family that built EKS.

**Labels:**
- [V] verified by me, by running something or reading the code.
- [D] documented: stated by a source and not re-executed.
- [I] interpretation.
- [H] hypothesis.
- [U] unknown.

**Repository state:** no repository file was written. LCOM4 and briefing output went to `/tmp/claude-1891886374/obs/`. `lcom4.jsonl` and `briefing.jsonl` in the repository are unchanged. Running the suites created `__pycache__` directories, which are gitignored build artefacts.

**Not run:** the auto-mode classifier blocked two more runs of the PostToolUse LCOM4 hook (`claude-code-trigger.sh`) after my first run. I did not retry. That one link is reported [D]/[I].

---

## 1. Architecture baseline and authoritative source register

| Source | Status (verbatim or summarised) | What it says about EKS |
|---|---|---|
| ADR-AIP-01 (Baseline v1.0) | Accepted, Chief ARB 2026-07-08 | Platform contexts BC-1…6 and CAP-01…13. The word "EKS" does not appear. |
| ADR-AIP-02 (Product Primacy) | Accepted | "exists solely to improve delivery of PublicDigit". It conflicts with EKS product independence (SR-1). The AIP-02 amendment that DEC-1 called for is not on record [V: grep]. |
| ADR-AIP-03 (BC-7) | Accepted 2026-08-17 | CAP-14 orchestration (AST-015/016). ADR-C2/C3/C4/C5/C7 are open. **ADR-C4 is the knowledge-system boundary**: where EKS sits relative to the platform is undecided. |
| KOS-ARCH-BASELINE-002 (Capability Map v2) | Accepted, PO/ARB 2026-08-17 | CAP-03 knowledge curation "not built". CAP-05 "convention only". CAP-06 tripwires live. CAP-07/08/09 partial. **CAP-10/12 drafting and coaching (decision support) only "by reference" (frozen templates).** CAP-11 review "not built". |
| ADR-AIP-LOG R-101 | Accepted 2026-11-27 | EKS is product-independent. PKS (`pks/`) supplies the product inputs. It permits no hooks, CI, blocking, or EKS-60…65. |
| **EKS DEC-1** (`docs/eks/…/20261127-1930-eks-dec-1-proposal.md`) | **APPROVED WITH AMENDMENTS A–E, Principal, 2026-11-27** | **The operative EKS architecture.** Its requirements SR-1…9, FR-1…13 and NFR-1…7 were accepted as working requirements. The target capability is the Engineering Briefing (§7). **The minimum briefing v1 has 12 elements (§7.4).** Gap handling is in §7.5. Enforcement: L1 guidance only; L2 is candidate properties only (§10). DEC-1 states there is "no NLP; task text never interpreted" (§7.2). |
| FR-1…13 (`…20261127-1800-…requirements-and-ddd-validation.md` §5) | accepted as working requirements through DEC-1 §5 | This review's reference model. FR-10 reads: "a touched class's LCOM4 (with trend) appears at plan time with the reason it matters". |
| KOS-LCOM4-CONTRACT-001 plus the conformance-method ruling | PO/ARB, 2026-08-16 (D-1…D-4); OQ-4 ADOPTED [D] | The normative authority is the contract plus the expected evidence. |
| Six-role operating model | ADOPTED 2026-08-19 | Includes the "Governance Engineer" role. **"role ≠ capability ≠ agent"**: adopting the role establishes no EKS capability. |
| Engineering_Platform_Reference_Architecture.md | **DRAFT** | Describes the `engineering/` governance platform, not EKS. Lists **"Code metrics · trigger: operational need" as DEFERRED** and says there is no workflow engine. |
| Engineering_Decision_Model.md | **DRAFT** | Decision index (placement, artefact type, standards, qualification). **It has no "is a new decision or ADR required?" decision.** |
| Engineering_Platform_Knowledge_Metamodel.md | **CANDIDATE, not adopted** | — |
| ES-001…006, STANDARDS_INDEX | **PROPOSED** | — |
| Engineering Execution Protocol | Adopted · STABLE | The lifecycle: plan → review → approve → implement → verify. |
| `.claude/CLAUDE.md` EKS-77 / EKS-85 sections | instruction text in force (L1, authorised by S3.4) | Risk tier and briefing steps at planning. |
| EKS-109 Round 1 Rev 3 | accepted baseline anatomy | Used as the inventory. |

**Baseline gaps for the Principal:**

- **BG-1. The Governance Engineer mandate lives in the barred folder.** `.claude/skills/role-governance-engineer/SKILL.md` scopes the role to "the KnowledgeOS theory lane (`docs/knowledgeos/knowlegeos_manual_theory_20261018/`)". Its mandate text is in that folder, which I did not open. No document outside it defines a Governance Engineer *for product work*. The five responsibilities (detect / assess / recommend / assist / verify) appear in no accepted record I could read. **They are the Principal's current vision, that is, new scope.** Partial documented anchors exist:
  - DEC-1 §7.4 items 3, 6, 7 and 11;
  - DEC-1 §7.5 (gap handling);
  - DEC-1 §10 L2 (candidate);
  - FR-4, FR-5, FR-13;
  - EKS-60 (change-contract reconciliation, BACKLOG);
  - CAP-10/12 (templates).
- **BG-2. Two baseline documents disagree on code metrics.** The DRAFT Reference Architecture defers "code metrics". The approved DEC-1 accepts SR-4/FR-10 (LCOM4 delivery). They describe different scopes (the `engineering/` platform vs EKS), and ADR-C4 (the boundary between them) is open.
- **BG-3. The rest of the baseline is DRAFT, CANDIDATE or PROPOSED.** Only DEC-1, the ADR-AIP set, the BASELINE-002/003 acceptances, R-101 and the LCOM4 contract are accepted. "Accepted EKS architecture" therefore means essentially **DEC-1 plus FR-1…13 plus R-101**.

## 2. Capability-to-implementation traceability matrix

| Req / capability | Mechanism (location) | Status class | Ran it? | Finding class |
|---|---|---|---|---|
| FR-5 risk-tier process selection | `eks_path.py classify` + `pks/engineering-path/risk_rules.yaml` (17 rules; calibration 74/74) | IMPLEMENTED AND VERIFIED (mechanism); consumed in practice | yes: 382 pytest pass; rules check 74/74 | **execution defect (new, [V]): a directory argument fails open.** `app/Services/Voting` → R1 (rule says R3). `app/Policies` → R1 (R3). `app/Contexts/Membership/Domain` → R1 (R2). See §6 RC-A. |
| FR-1/FR-2/FR-4 briefing (DEC-1 §7) | `eks_path.py briefing`; one package (Membership pilot, NOT authoritative) | IMPLEMENTED BUT NOT EFFECTIVENESS-VERIFIED; applicable to 1 of about 15 contexts | yes: delivered for Membership; `MISSING_PACKAGE` for Governance; `UNRESOLVED_PATH` for `app/Contexts/Election` | context defect (one package); delivery defect (Markdown drops verification refs, see §6 RC-C) |
| DEC-1 §7.4 item 3 (tier/process in the briefing) | EKS-84 | PLANNED, not authorised | — | implementation incomplete (authorisation-gated) |
| DEC-1 §7.4 item 9 (verification requirements) | package `test_refs` (10 architecture tests) | present in the JSON; **absent from the Markdown the CLAUDE.md instructs agents to use** | yes | delivery defect [V] |
| §7.4 items 10/11 (evidence, human-authority points) | none found | not implemented | — | implementation incomplete |
| FR-3 method knowledge | CLAUDE.md, DDD/discipline reminder hooks | live: CLAUDE.md in full; reminders once per day, main checkout only | static | trigger defect (worktree-blind; EKS-103 C-3) |
| FR-6 step order (RED before GREEN) | L1 text plus `discipline-gate-reminder.sh` | L1 only, as DEC-1 decided | — | aligned with the accepted L1 level |
| FR-7/FR-8 gates and verdicts | 72 `tests/Architecture` fitness functions, deptrac, phpstan via `composer merge-gate` in CI (push/PR); `pre-push` runs `verify.sh` (design only) | IMPLEMENTED; **runs only on push**: 217 local commits are unpushed [V] | not run (DB-free tests were not in scope) | trigger/orchestration defect (gates tied to push; DEC-1 RC-3) |
| FR-9 independent review | practice (fresh subagents) | operating, with **no EKS input** (0 of 47 briefs, EKS-103 §20 [D]) | — | integration defect (EKS-103 Slice 1 designed; Gate 2 pending) |
| FR-10 LCOM4 | `Lcom4Collector.php` (A), `lcom4_collector.py` (B), Cohesion `Lcom4.php` + `AnalyseCohesion` (C) | **IMPLEMENTED (the calculation works); delivery chain broken.** See §3b. | yes | interpretation, delivery, trigger and decision-blocked defects |
| FR-11 PKS grows with the product | EP-02 item (6) "knowledge impact" (proposed); the package's `reviewed_at 4d165e7d9` | PROPOSED; the package is not maintained per change | — | implementation incomplete / curation |
| FR-12 learning loop | recommendation → outcome → assessment scripts | IMPLEMENTED BUT DISCONNECTED: one cycle (2026-08-04); `outcomes.jsonl` has 1 row | file dates checked | trigger defect |
| FR-13 stop and ask | R3 tier ("human approval required"); briefing refusals ("invent nothing") | IMPLEMENTED; L1 | yes | aligned |
| Plan-line check (EKS-85) | `briefing-reminder` hook (PreToolUse ExitPlanMode/Write) | IMPLEMENTED; checks only the format and existence of the `Engineering briefing:` line | code read | aligned (L1) |
| Principle registry | `principles.yaml` (97 lessons) + validator | IMPLEMENTED BUT DISCONNECTED: **no consumer reads it** (not the briefing, not any hook); 50 homes "planned", 23 homed on EKS-60/61/62 (BACKLOG/BLOCKED) | yes: valid; summary run | integration defect / implementation incomplete |
| Commit record rule | `scripts/knowledgeos/governance/commit_rule` (40 tests pass) | IMPLEMENTED BUT DISCONNECTED: no `.husky/commit-msg`; **its grammar `type(<session-uuid>):` matches 0 of the last 200 commits**, which follow the `(PBDIGIT-nn)` convention in CLAUDE.md | tests run | architecture deviation from the in-force commit convention (or abandoned; no record either way) [U] |
| DB-safety guard (CAP-09) | `db-safety-check.sh` + `db_safety_check.py` | IMPLEMENTED AND VERIFIED (EKS-104 accepted; live block observed [D]) | yes: 101 tests pass | aligned |
| Knowledge lint/graph (EKP) | `knowledge-lint.php`; CI only on `docs/knowledge/**` | operational but dormant: 37 governed docs pass; portal last changed 2026-09-12 | yes | context defect (scope) |
| Structural profile (Identifier/Reference/Vocabulary integrity) | `scripts/lib/EngineeringKnowledge` via `knowledge-lint --profile=structural` | EXPERIMENTAL / research-lane: mostly INCONCLUSIVE on EKS documents | yes | not product-relevant |
| doc-placement | `doc-placement.php` | operational (12 uses, EKS-103) | yes | aligned; `docs/eks` is not a ruled root |
| Session injection (CAP-01; platform, not EKS) | `inject-context.sh`: MEMORY + CONTEXT* = 994,977 B | live; about 2 KB preview reaches the model [D, EKS-103 §20] | size checked | delivery defect (BC-6) |
| Placement guard / Stop reminders | exit 1; `systemMessage` | live; user-facing only [D] | — | delivery defect |
| Context-map completeness | `tests/Architecture/BoundedContextMapCompletenessTest.php` (PBDIGIT-434, today) | IMPLEMENTED (product fitness function); detects a new `app/Contexts/*` folder | not run | aligned; product-owned |

## 3. Operational execution maps

### 3a. Briefing (knowledge delivery)
| Step | Mechanism | State |
|---|---|---|
| Trigger | CLAUDE.md L1 instruction at planning; the reminder hook if the plan line is missing | exists / accessible / **manual** |
| Input | the agent supplies `--package --path/--context --task` | executable; the path must be inside a mapped `code_path` of exactly one context |
| Data acquisition | schema YAML + package + git (EKS-110 verbatim check) | works [V] |
| Processing | deterministic resolution; refusal on any doubt | works [V]; the task text is ignored (same 16 items for "rename a variable" and "add a payment gateway") |
| Output | 16 critical items, 1 conflict (K-1), 6 gaps | **context-level, not task-level**: PBDIGIT-209 found 13 of 16 irrelevant [D] |
| Delivery | agent stdout; JSONL log (gitignored) | reaches the agent [V]; **the human sees only the plan line** (S-5 observation) |
| Actionable | partly. The D-331 extract omitted its permissive clause in PBDIGIT-209 [D]. Verification refs are dropped in Markdown [V]. | weak |
| Failure behaviour | fail-closed refusals (exit 1) | good |
| Verified by | 382 tests; 17 production runs since 2026-11-27: 9 delivered (all Membership), 8 refusals; `agent_use` "not observed" in 17/17 [V] | effectiveness unverified |

### 3b. LCOM4 chain (Principal clarification 1)
The claim "the LCOM4 capability is implemented and can calculate" is **confirmed**:
- I ran pipeline A on the whole of `app/`: 2,478 files, **2,071 classes**, a few seconds.
- 10/10 conformance tests and 187/187 Cohesion tests pass.
- `observe.php` computed User = 27 in 55 ms.

| Link | Verdict | Evidence |
|---|---|---|
| 1. A developer or agent creates or modifies a class | — | — |
| 2a. Trigger: PostToolUse `claude-code-trigger.sh` | **works for main-checkout edits only** | [V code] it strips `getcwd()` of the main checkout and accepts only `app/*.php`. An edit in a worktree (`nrna1-s3`, `-s5`, …, where product code is written) is silently skipped. [V run] a payload naming the logical path `/home/nab-raj…/nrna1/…`, which differs from PHP's physical `getcwd()`, also produced no output. **[H]** a symlinked project path would silence the hook; which path the harness passes is [U]. |
| 2b. Trigger: git post-commit (Husky) | works where Husky runs | [V] `.husky/post-commit` → `observe.php --source=commit` on added or modified `app/*.php` |
| 2c. Trigger at plan time (FR-10 acceptance: "appears at plan time") | **missing** | EKS-86 PLANNED/DEFERRED; no plan-time invocation exists |
| 2d. Cohesion capability (pipeline C) | **missing** | no CLI or hook; callers are tests only [V grep] |
| 3. Class identification and source input | works | [V] per-file AST parse; class names returned |
| 4. Calculation | **works** | [V] as above. **Caveat:** the canonical decision is pending (EKS-101 P-1…P-6). Pipeline C differs on 6 of 273 classes; P-2 (closure rule) changes Election from 32 to 36 [D]. |
| 5. Interpretation and guidance | **broken** | Rule R1 (`recommendation-rules.yaml`) surfaces LCOM4 only when it is **> 20**. The threshold is unratified (EKS-74 Q5; EKS-101 §K "no threshold"). [V] **only 4 of 2,071 classes (0.19%) exceed it.** 829 classes have LCOM4 > 1. The output is a scalar with generic text: no clusters, no trend, no "why it matters" (FR-10). For 99.8% of classes nothing is produced. |
| 6. Delivery to the developer at the right time | **broken** | PostToolUse plain stdout does not reach the model [D: hooks docs; EKS-103 §20 observed 77 activations, delivery not observed]. Post-commit stdout reaches the agent only when it commits through Bash **and** R1 fires. Nothing is persisted on either path (ephemeral by design); `lcom4.jsonl` holds 2 rows, the last on 2026-08-03 [V]. No briefing integration (EKS-86). Plan time, where FR-10 requires it, is not served at all. |
| 7. Usable engineering feedback | **missing** | 0 manual LCOM4 uses in transcripts (EKS-103 §20 [D]); 0 consumption records |

**Where it breaks:**
- **Primary break, links 5 and 6:** an unratified threshold filter, then a channel the model does not read, at the wrong time (edit and commit, not plan).
- **Secondary break, link 2:** the edit trigger is blind to worktrees.
- **Gating:** the repair is blocked on the Principal's EKS-101 decision (P-1…P-6), which the LV fixes precede.
- **No new LCOM4 implementation is needed.**
- **Classification:** delivery defect + interpretation/configuration defect (the threshold) + trigger defect + decision-blocked. **Not an architecture deficiency:** FR-10 defines a deliverable behaviour, and the computation exists.

### 3c. Fitness functions and verification
- **Chain:**
  - architecture tests (72), deptrac, phpstan;
  - trigger: a developer runs the tests, or CI (`merge-gate`) on push or PR;
  - output: test failures, which reach the agent when it runs them.
- **Broken link:** CI fires only on push, and 217 commits are unpushed [V]. `pre-push` runs only the design gate. No per-commit local architecture gate exists (pre-commit = lint-staged, which always exits 0).
- **Effectiveness:** EKS-1425 and DEC-1 call this "the strongest part" [D]; I did not re-run it.
- **EKS link missing:** the briefing knows the relevant fitness tests (`test_refs`) but does not show them in Markdown. The GB-5 plan (line 288) records that the assignment context failed to point to the existing `MembershipLedgerIsolationTest`, which nearly produced a duplicate test.

### 3d. Governance Engineer mechanisms: see §5G.

## 4. Capability effectiveness assessment
| Capability | Demonstrated | Unverified | Ineffective / not operating |
|---|---|---|---|
| Risk classifier | **yes:** 28 activations, tiers cited in 14 of 20 plans (EKS-103 §20 [D]); R3 → Principal gate | correctness on directory input (now shown defective) | — |
| Briefing | modest governance recall: D-331 (PBDIGIT-209: about 36% generous / 10% strict; 13 of 16 items noise) [D] | any outcome improvement (EKS-100 cohort 0 of 10 entered) | for 14 of 15 contexts (refusal) |
| Briefing reminder | — | whether it changed any plan | — |
| DB-safety guard | blocks (live block, EKS-104) | — | — |
| Fitness tests | yes (catch violations; product-owned) | — | delayed CI |
| LCOM4 | calculation only | — | delivery: ineffective |
| Edit-time reminders | — | value (0 mentions after delivery) | in worktrees |
| Principles registry, commit_rule, learning loop, Cohesion C, structural lint | — | — | not operating in product work |

## 5. Real-session evidence assessment (no generalisation beyond n)
- **PBDIGIT-209 (one pilot):**
  - knowledge delivery is narrow;
  - path scoping refused the files actually changed (1 of 4–5 production files covered);
  - the extract dropped D-331's permissive "Allowed: … critical defect fixes" clause, which the reader recovered only from the source;
  - EKS contributed nothing to the technical defects, which carried most of the risk.
- **S-5 / PBDIGIT-433 (one session):**
  - the Organisation briefing was refused (no package);
  - the Membership briefing was redundant with the D-388/D-392 citations already in the plan;
  - test-first came from CLAUDE.md, not EKS;
  - "no EKS output has reached me" during Step 3.2.
  - **Consistent with mechanisms:** there is no per-step EKS trigger, and edit-time hooks do not fire for worktree paths (S-5 lives in `nrna1-s5`) [V from code; the worktree's use in that step is [I]].
  - Both S-5 briefings are in the main checkout's log [V], so they ran from main.
- **GB-5 (EKS-108):** the manual assignment context told the implementer that "Membership app paths come out **R1**". The implementer's plan (line 266) caught this as wrong (Application = R2). **My reproduction explains the cause [V]:** EKS-108 Track B ran `classify` on *directories* (`app/Contexts/Membership/Domain` etc.), which fail open to R1. The plan corrected the symptom without naming the cause.
- **EKS-103 transcripts [D]:**
  - the classifier is the only capability with clear consumption;
  - 77 observe-trigger activations with no observed delivery;
  - session injection arrives as a 2 KB preview;
  - 0 of 47 review briefs had EKS input.

**Channel boundary question (Principal clarification 2), settled from the accepted architecture:**
- **Channel 1 (requested briefings):** EKS by design (DEC-1 §7).
- **Channel 2 (CLAUDE.md text):** the EKS-77 (tier) and EKS-85 (briefing step) sections **are EKS's intended L1 delivery mechanism**. DEC-1 §10: "L1 guidance … the instruction text is part of S3", authorised as S3.4. The rest of CLAUDE.md is not EKS, including TDD/test-first, the Operating Loop, and layer and DDD rules. **The developer's attribution of test-first to "not EKS" is correct.** The risk-tier line in the S-5 plan *is* an EKS contribution that the developer's report did not count.
- **Channel 3 (hooks):** the `briefing-reminder` hook is EKS (EKS-85). The **SessionStart injection is CAP-01 / BC-6, a platform capability, not EKS.** EKS's relation to the platform is open (ADR-C4; EKS-109 Q-R2-1). The discipline and DDD reminders are CAP-06 (BC-2), also not EKS.
- **How the assessment changes:**
  - **Counting channel 2:** EKS's demonstrated governance contribution is the risk-tier gate (R2 plan; R3 Principal approval), its one clearly consumed capability.
  - **Not counting it:** EKS's contribution narrows to briefings (modest recall, one context).
- **Is the attribution gap a delivery defect?** DEC-1 §8 names the consumer as "agent **and human**". Delivery to the human is intended but implemented only as the plan line. Neither the CLAUDE.md L1 text nor the briefing makes the agent disclose to the human. **This is a delivery defect: STRONGLY SUPPORTED, n = 1** (an interim human instruction now covers it).

## 5G. EKS as Governance Engineer (mandatory domain; reported separately)
**Framing:**
- The five responsibilities are **new scope** against the documented intention (BG-1), except the documented anchors in BG-1.
- Interpreting governance situations from developer *intent* is excluded by DEC-1 §7.2 (deterministic; task text never interpreted). **This is a design boundary for the Principal, not a defect.**

**Existing guards mapped, with their reach:**

| Responsibility | Existing mechanism | What it detects, when, how the developer learns | Gap vs documented intent | Gap vs new vision |
|---|---|---|---|---|
| **Detect** (from artefacts) | **Classifier** (on demand at planning; manual) | Paths, deterministically:<br>• `composer.json`, `package.json`, `config/**`, `routes/**`, migrations → R2;<br>• auth/policies, tenant guards, voting, CI, `.husky`, `risk_rules.yaml` → R3;<br>• `docs/adr/**` → R0.<br>Prints a tier to the agent [V]. **"Paths say WHERE, never WHAT."** It does not distinguish "new dependency" from "edited manifest", or "new context folder" from an edit in an existing one (`app/Contexts/NewContext/Domain/Foo.php` → R2, same as any domain file) [V]. **It fails open on directories** [V]. It records no activation. | FR-5 met at L1, apart from the directory defect | no "governance situation" output (ADR needed, deviation) |
| | `BoundedContextMapCompletenessTest` (PBDIGIT-434) | new or unmapped `app/Contexts/*` folder; when tests or CI run | product-owned, aligned | — |
| | Fitness tests: `published-language.json` baseline, boundary and purity tests, deptrac | contract and boundary drift against *encoded* decisions; test or CI time | product-owned | — |
| | DB-safety hook; project-knowledge guard | destructive DB commands; writes to global memory; PreToolUse; exit-2 reason reaches the model | aligned | — |
| | Discipline and DDD reminders | the *creation* of new test or production files; PreToolUse, once per day, main checkout only | trigger defect | — |
| | **None** | new dependency *entries*, data-ownership changes, security-relevant diffs, divergence of a diff from the plan's declared paths | EKS-60 change-contract reconciliation BACKLOG; DEC-1 L2(a) "briefing scope covers the changed paths" **candidate, not authorised** | new scope |
| **Assess** | Briefing: authority "as the source states it"; package-authored conflicts (static K-1); `superseded_by` field | **no assessment of a change against decisions**; conflicts are not computed for the change | FR-4 partial; DEC-1 L2(d) "no cited decision superseded since" candidate only | the categories already-permitted / ADR proposal / amendment / deviation / must-not-proceed: **none implemented** |
| **Recommend** | Tier → process: R2 "plan required"; R3 "human approval required" | the only executable governance recommendation | DEC-1 §7.5 gap table (escalate, obtain decision, stop on conflict) exists **as prose the agent applies** | "ADR needed / not needed": none |
| **ADR timing** | EP-01/EP-03 plan gates; the Operating Loop "Finding → Architecture Decision → RED"; the R3 gate | defined in text; manual; at planning; not intrusive; **no artefact trigger tells the developer an ADR is due** | documented as process only | new scope |
| **Assist** | CAP-10/12 "frozen templates by reference" (AST-011) | **documentation-only** | aligned with accepted state | new scope |
| **Verify** | Fitness tests (encoded decisions); `briefing-reminder` (plan-line format and id existence; UNKNOWN_ID; REFUSAL_RECORDED); `commit_rule` (disconnected); EKS-103 Slice 1 "decision evidence to review" (designed, Gate 2 pending) | Verified violations exist only where a decision was encoded as a test. **No mechanism lists the decisions applicable to a change, checks plan obligations against the implementation, or detects undocumented deviations.** | EKS-60, EKS-84 and Slice 1 are planned or blocked | new scope |
| **Authority integrity** | Strong and explicit [V]:<br>• briefing notices ("critical ≠ authority", "absent ≠ inapplicable", conflicts never resolved);<br>• `commit_rule` boundary (conforms ≠ authorised);<br>• principles ("home exists ≠ implemented");<br>• risk rules ("where, not what");<br>• R3 Principal approval;<br>• EKS-62 "trusted approval channel" BLOCKED. | **Residual risks:**<br>(a) a non-authoritative pilot package presents "PROPOSED discovery evidence" items under "Critical items";<br>(b) extracts can omit permissive clauses (D-331, PBDIGIT-209);<br>(c) a recorded briefing line can be read as "governance done" (the EKS-85 caveat states it is not). | aligned | — |

**Effectiveness:**
- Timing is right for the tier (planning).
- Governance knowledge is absent at review and verification (0 of 47 briefs).
- Interruption is low (L1).
- No unnecessary ADRs were observed.
- Recommendation and decision were kept separate in every output I ran.

## 6. Root-cause findings
| # | Root cause | Evidence (cause → effect) | Confidence | Class |
|---|---|---|---|---|
| **RC-A** | The classifier's glob matching treats a directory argument as a literal path: `app/Contexts/*/Domain/**` does not match `app/Contexts/Membership/Domain`, so only `app/**` (R1) applies. There is no refusal or warning. | [V] repro (4 directories under-tiered, two of them R3 → R1) → EKS-108 Track B output R1 → the assignment context's "Membership paths come out R1" → the GB-5 plan had to correct it. The same class of defect as EKS-75 (absolute paths). | **CONFIRMED** | execution defect |
| **RC-B** | The LCOM4 delivery uses an **unratified threshold filter** and **channels the model does not read**, at edit and commit time instead of plan time. | [V] 4 of 2,071 classes pass R1; [V] advisory only on `⚠`; [D] PostToolUse stdout is not model-facing; EKS-86 deferred → "implemented but not usable" | **CONFIRMED** (threshold, trigger timing); **STRONGLY SUPPORTED** (channel, [D] plus transcripts) | delivery + configuration + trigger defect; decision-blocked (EKS-101) |
| **RC-C** | The instructed briefing format (Markdown) renders only some fields. `test_refs`, `authoritative_sources` and `external_dependencies` are JSON-only, and the output carries no notice that they were left out. | [V] renderer code; [V] JSON contains `test_refs`, Markdown does not; CLAUDE.md prescribes `--format markdown` → DEC-1 §7.4 item 9 does not reach the agent; GB-5 missed an existing guard | **CONFIRMED** (mechanism); effect STRONGLY SUPPORTED (n = 1) | delivery defect |
| **RC-D** | **Knowledge supply is the limiting factor:** one non-authoritative package, context-level (not task-level) content, maintained by hand. | [V] 8 of 17 runs refused; 14 of 15 contexts unpackaged; [D] 13 of 16 items noise in PBDIGIT-209 → low recall and refusal of the files actually changed | **STRONGLY SUPPORTED** | context defect (PKS curation; FR-11 incomplete). Responsibility: product PKS / curation, not the EKS mechanism. |
| **RC-E** | Hook and git adapters are bound to the main checkout's paths, while product work happens in worktrees. | [V code] `getcwd()` stripping; [D] EKS-103 C-2 (test presence missed 37 of 40 worktree commits) and C-3; consistent with S-5 "no EKS output" | **CONFIRMED** (mechanism), magnitude [I] | configuration-environment / trigger defect |
| **RC-F** | Disconnected implementations: no consumer or trigger was built for the principles registry, `commit_rule`, Cohesion C or the learning loop. | [V] no callers or wiring; `commit_rule` grammar matches 0 of 200 commits | **CONFIRMED** | integration defect / implementation incomplete |
| **RC-G** | Gates are tied to an operational act (push) that happens irregularly. | [V] 217 unpushed commits; CI on push/PR only | **CONFIRMED** (state); effect [I] | trigger/orchestration defect (DEC-1 RC-3 persists) |
| **RC-H** | Human visibility of EKS influence: the consumer "agent and human" (DEC-1 §8) is served only through the plan line. | S-5 observation (the human "had to ask") | **STRONGLY SUPPORTED** (n = 1) | delivery defect |
| **RC-I** | There are no activation or consumption records: `agent_use` is "not observed" in 17/17, and the classifier writes no log. | [V] | **CONFIRMED** | observability (effectiveness unmeasurable) |

I found **no evidence that the accepted architecture (DEC-1, FR-1…13) cannot deliver its intended behaviour**. No finding is classed as an architecture deficiency. The Governance Engineer gaps are **new scope**, not deficiencies.

## 7. Systemic findings (evidence-backed)
- **S-1. Mechanisms are verified in isolation, not end to end against real inputs and consumers.** This explains RC-A (test inputs are files; real callers pass directories), RC-B, RC-C (the renderer is unit-tested; the instructed format is not checked against DEC-1 §7.4), RC-E, and EKS-103 C-6 (the DB hook). Each suite passes (382 / 187 / 101 / 40), yet each chain breaks at the boundary between the mechanism and its invocation or delivery.
- **S-2. Delivery and trigger, not computation, are where capabilities fail.** Every computation I ran works: LCOM4, briefing, classifier, lint, placement. Most broken links are links 5–7 of the chain (RC-B, RC-C, RC-E, RC-H). This is consistent with EKS-103's diagnosis, which this audit corroborates with new instances (RC-A, RC-C, the threshold 0.19%).
- **S-3. Governance-relevant knowledge is encoded either as fitness tests (operative) or as prose (manual).** EKS's own governance outputs stop at the tier, so detection, assessment and verification exist only where the product encoded a decision as a test.
- **S-4. Decision gating:** several repairs wait on Principal decisions (EKS-101 P-1…6; EKS-84/86; Slice 1 Gate 2; ADR-C4). The pending decisions, not missing code, hold the chain still.

## 8. Prioritised recommendations (repair before new; none implemented)
1. **RC-A (repairs implementation):** make `classify` refuse, or expand, directory arguments. The existing fail-closed refusal pattern from EKS-75 can be reused. Add calibration rows for directories. Note the EKS-108 R1 statement as caused by this.
2. **RC-C (repairs context/delivery):** render `test_refs` and `authoritative_sources` in Markdown, or state in the Markdown which fields are omitted. Alternatively, change the CLAUDE.md L1 line to JSON. Either way, delivers DEC-1 §7.4 item 9 at no new capability cost.
3. **LCOM4 (repairs configuration and delivery; decision first):**
   - (a) the Principal decides EKS-101 (P-1…P-6);
   - (b) retire the threshold-20 filter as a delivery gate. It is unratified and suppresses 99.8%; this is consistent with "no threshold" (EKS-74, EKS-101 §K);
   - (c) deliver through a channel the model reads (agent-run CLI at plan time = EKS-86 as scoped).
   - **No new LCOM4 implementation.**
4. **RC-E (repairs configuration):** make the path-relativisation in the hook adapters worktree-aware (git toplevel of the file, not of the script).
5. **RC-H (repairs delivery):** add one L1 sentence: disclose EKS outputs (id, outcome, authority, use) to the human. This promotes the interim practice once the Principal accepts it.
6. **RC-I (repairs observability):** give the classifier a run log like the briefing's, so consumption can be measured (EKS-100 depends on it).
7. **RC-G (workflow):** decide whether `composer merge-gate` (or the architecture suite) runs locally before commit or push; today it runs only in CI on push.
8. **RC-D (curation):** package supply is a PKS decision (EKS-99 Q1). Do not widen the briefing engine until packages exist.
9. **Disconnected items:** decide keep or retire for `commit_rule` (it conflicts with the in-force commit convention) and the principles registry (no consumer). Wire nothing until a consumer is named.

**Do NOT build:**
- a new LCOM4 engine;
- NLP or intent-based governance detection (excluded by DEC-1 §7.2);
- new registries;
- blocking enforcement (L3, unauthorised);
- the Governance Engineer's assess, recommend or verify functions, before the repairs above and an explicit scope decision.

## 9. Principal decision brief
**Today:**
- EKS is a deterministic, product-independent toolset: classifier, briefing, rule and principle validators, briefing-reminder hook.
- It sits beside older observation tooling (LCOM4, test presence) and platform hooks.
- Its **one demonstrably consumed capability** is the risk tier (channel 2, CLAUDE.md L1), which feeds EP-01 and the R3 Principal gate.

**Intended (DEC-1):** an Engineering Briefing that prepares the agent with authoritative knowledge, tier and process, constraints, verification requirements, evidence and authority points (12 elements), plus usable measurements (FR-10). It stays at L1.

**What it has:** the computations work and are well tested. The briefing delivers elements 1, 2, 4, 6, 7, 8 and 12 for one context.

**Missing:**
- elements 3, 9 (in Markdown), 10 and 11;
- packages for about 14 contexts;
- LCOM4 delivery;
- consumption evidence;
- any governance assessment or verification of a change.

**Why it is not effective enough:** it is not under-designed. The causes are:
- delivery and trigger breaks (RC-B, C, E, H);
- one input-handling defect (RC-A);
- unsupplied product knowledge (RC-D);
- decisions pending.

**Responsibility for each weakness:**

| Weakness | Where responsibility belongs |
|---|---|
| RC-A | EKS mechanism |
| RC-B | EKS/observation mechanism + Principal decision (EKS-101) |
| RC-C | EKS mechanism / integration (CLAUDE.md format) |
| RC-D | product PKS / curation |
| RC-E | integration / environment |
| RC-F | EKS curation (keep or retire) |
| RC-G | developer workflow |
| RC-H | integration (L1 text) |
| RC-I | EKS mechanism |
| Governance Engineer functions | new scope (Principal) |

**Decisions needing the Principal:**
1. Authorise the repairs in §8 items 1–2 and 4–6 (small, repair-only).
2. Decide EKS-101 P-1…P-6, then EKS-86 scope, including dropping the threshold-20 gate.
3. Whether channel 2 (the EKS-sourced CLAUDE.md L1 text) counts as EKS delivery for EKS-100 measurement. The architecture says yes (DEC-1 §10).
4. Whether the "active governance companion" (detect / assess / recommend / assist / verify) becomes EKS scope. It is **new scope**. It requires:
   - (a) a documented mandate outside the barred folder (BG-1);
   - (b) acceptance that only artefact-based detection is deterministic;
   - (c) sequencing after EKS-60 (change contract) and DEC-1 L2, which are already documented candidates.
5. Keep or retire `commit_rule` and the principles registry.
6. Resolve BG-2 (code metrics deferred in the DRAFT Reference Architecture vs FR-10 accepted in DEC-1), together with ADR-C4.

**Key files:**
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/scripts/knowledgeos/governance/engineering_path/domain/paths.py` (RC-A)
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/scripts/knowledgeos/governance/engineering_path/adapters/briefing_output.py` (`render_markdown`, RC-C)
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/scripts/observations/recommendation-rules.yaml` (R1 threshold 20)
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/.claude/scripts/claude-code-trigger.sh` (RC-B, RC-E)
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/scripts/observations/git-hooks/post-commit`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/pks/engineering-path/risk_rules.yaml`
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/eks/architecture/brainstorming/20261127-1930-eks-dec-1-proposal.md` (baseline)
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/eks/evaluation/20261129-eks-108-track-b-existing-mechanism-output.md` (RC-A occurrence)
- `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/plans/20261129-1920-gb5-mem12-membership-standing-read-contract-plan.md` (lines 266, 288)

**Limits:**
- The PostToolUse hook was not run end to end (permission denied after my first attempt).
- CI run history was not queried.
- Transcript-based counts are taken from EKS-103 [D], not re-measured.
- Both real sessions are n = 1.
