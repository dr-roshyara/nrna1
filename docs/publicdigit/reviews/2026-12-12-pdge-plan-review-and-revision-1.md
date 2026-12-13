# Review — PDGE role plan: self-review and independent review, with dispositions

**Subject:** `docs/plans/20261212-2125-publicdigit-delivery-governance-engineer-role-plan.md` (Rev 1, PROPOSED)
**Date:** 2026-12-12 21:32 UTC · **Baseline:** `election-flow-updated` @ `141b2822e`
**Reviewers:** (1) the plan's author — **self-review, not verification** · (2) an independent adversarial reviewer with no part in authoring
**Document type:** review record. It decides nothing; it records findings, their dispositions, and what Rev 2 must change. Every decision proposal it reaches is marked PROPOSED.

---

## 1 · Verdict

**REVISE.** Both reviews reached this independently.

The plan's **diagnosis** survived independent scrutiny: the D-315 name collision, the existing adopted Governance Engineer role, ES-005.4, the operating-model status and the script line counts were all checked and found accurate. The plan's **step order and safety claims** did not survive.

Three defects are blocking:

| # | Defect | Why blocking |
|---|---|---|
| **B1** | The plan creates `.claude/agents/pdge.md` with **no registry entry and no registration step** | The registry-first rule is BINDING and guide 01 is unambiguous: *"A `.claude` file that has no registry entry should not exist."* Step order must invert. |
| **B2** | "Stage 1 is read-only **by tool restriction**" is **false** | The agent holds `Bash`. `Bash` writes. The plan's only mitigation for unauthorised writes does not exist, and its own test (T4) cannot detect that. |
| **B3** | PDGE's "who should act" would be a **second answer** beside `AST-018` | The session-completion protocol says the recommended next actor "MUST be drawn from the estate's declared role vocabulary … it MUST NOT coin a role". PDGE is not in that vocabulary, and the plan gives it a next-actor duty in prose — the exact divergence the plan's own D2 exists to prevent. |

**Nine further MAJOR findings** are recorded below and all are accepted in substance.

---

## 2 · Dispositions

`A` = accepted · `A(c)` = accepted with a correction of the finding · `P` = partly accepted, partly rejected (reason given) · `R` = rejected

| # | Severity | Finding | Disposition | Where fixed |
|---|---|---|---|---|
| R-1 | CRITICAL | Registry-first is binding; no registry entry, no step 0 | **A** | Rev 2 step 0 |
| R-2 | CRITICAL | Nearest component `CMP-006` is `deferred` for want of evidenced need; five questions unanswered | **P** — see §3.1 | Rev 2 §5 DD-9, EP-03 row |
| R-3 | CRITICAL | `Bash` is a write path; T4 gives false assurance | **A** | Rev 2 DD-6, T4′, risk table |
| R-4 | MAJOR | PDGE not in the declared role vocabulary; next actor must come from `AST-018` | **A** | Rev 2 DD-10, T14 |
| R-5 | MAJOR | New severity/gate vocabulary presented as reuse | **A** | Rev 2 A7/A8, DD-11 |
| R-6 | MAJOR | Fourteen prohibitions adopted from an uncommitted external proposal | **A** | Rev 2 step 0a, A6 |
| R-7 | MAJOR | Test count inconsistent (12 vs 13); batch RED repeats a recorded deviation | **A** | Rev 2 §7 |
| R-8 | MAJOR | The central mechanism (checklist → `BLOCKED`) is untested | **A** | Rev 2 T15 |
| R-9 | MAJOR | Several of T1–T13 ill-defined or trivially satisfiable | **P** — see §3.2 | Rev 2 §7 |
| R-10 | MAJOR | Scope self-contradiction (§1 "whole product" vs A9 "minimum capability") | **A** | Rev 2 §1 |
| R-11 | MAJOR | EKS-85 skip invoked while OQ-3 sets the Session A charter aside | **A** | Rev 2 OQ-3 (blocking before GO) |
| R-12 | MAJOR | EP-01-Light form absent; EP-03 DDD and Architecture rows unanswered | **A** | Rev 2 §0, §5 |
| R-13 | MAJOR | D2's delegation principle not enforced by any test | **A** | Rev 2 T14 |
| R-14 | MODERATE | Tier record contains an ellipsis path, so it is not reproducible | **A** | Rev 2 §0 |
| R-15 | MODERATE | "The register carries `SUPERSEDED`" is false (0 occurrences) | **A** | Rev 2 §5 DD-5 |
| R-16 | MODERATE | The register "disclaims its own authority" | **P** — see §3.3 | Rev 2 §5 DD-5 |
| R-17 | MODERATE | D-315 characterisation overstated; new name still close | **P** — see §3.4 | Rev 2 D1, T2 |
| R-18 | MODERATE | Review independence is unenforceable (`REVIEW_INDEPENDENCE_POLICY` §22 placeholder) | **A** | Rev 2 DD-8, risk table |
| R-19 | MODERATE | Stage 1 report has no disposition owner; evidence dir is gitignored | **A** | Rev 2 §6, step 5 |
| R-20 | MODERATE | A subagent definition is not a human-facing entry point | **A** | Rev 2 OQ-6 (blocking before GO) |
| R-21 | MODERATE | Test vehicle/home mis-described; file-scanning tests live in `tests/Architecture` | **A** | Rev 2 §7 |
| R-22 | MODERATE | Pre-enumerated Stage 3 write surface is a standing permission | **A** | Rev 2 DD-12 |
| R-23 | MINOR | D-315 requires the product role "always in full" | **A** | Rev 2 D1 |
| R-24 | MINOR | Evidence location gitignored | **A** | Rev 2 §7 |
| R-25 | OBSERVATION | The commission itself is not recorded | **A** | Rev 2 step −1 |
| R-26 | OBSERVATION | Developer-guide area/number undetermined | **A** | Rev 2 §6 |
| R-27 | MODERATE | Missing risks (status-row collision, no read-path restriction, etc.) | **A** | Rev 2 §9 |

---

## 3 · Where I do not agree with the independent reviewer

Recording these because a review that accepts everything is not a review.

### 3.1 · R-2 — the deferral is *touched*, not reversed (P)

The reviewer holds that PDGE "is an implementation of the deferred review capability" and therefore "reverses a recorded deferral". Half of that is right and half is not.

- `CAP-11` *Adversarial Review Support* is "produce attempt-to-reject analyses, evidence-cited findings, and certification **recommendations**" (`engineering/architecture/baseline/Phase-02.5-Certification-Plan.md:48`). PDGE's conformance duty does land in that shape — **R-2 is right to that extent.**
- But PDGE's *intake, classification, requirements-engineering and business-analysis* duties are `CAP-05`/`CAP-06` territory, realized by `CMP-004 workflow_engine` (`status: adopted`), not `CMP-006`. `CMP-006 review_engine` is `deferred # PB-004 reviews are human; automation waits for evidenced recurring need` (`registry.yaml:86-92`).

So PDGE is **not** purely a review automation and does not *reverse* the deferral — it **crosses into** a deferred capability, which requires an evidenced recurring need to be recorded or the scope narrowed. That is the correction, and it is stricter than "state the capability": it means the plan must either (a) narrow PDGE so it does not automate review, or (b) record the evidence that lifts `CMP-006`'s deferral, with the Principal's authority. I have taken (a)+question, not (b) by implication.

### 3.2 · R-9 — three of the thirteen are sound (P)

Accepted for T4 (false assurance — see R-3), T6, T7, T9, T10, T11, T12. **Rejected** for:

- **T5** — the reviewer calls a substring test "trivially satisfiable" because it "does not prevent full duplication alongside the pointer, which is the real risk". That is a criticism of a *missing* test, not of T5. T5 asks one question (is it a pointer at all?); duplication needs its own test, which Rev 2 adds as **T16**. Keeping T5 and adding T16 is strictly better than replacing one weak check with one stronger one.
- **T9** — "a test cannot distinguish an enumerated list of paths from a permission phrase without a schema". It can, if the schema is defined: Rev 2 defines it (a fenced `yaml` block, key `stage3_write_surface`, a list of repo-relative paths, each resolving). The finding is right that Rev 1 did not define it.
- **T1** — "Mechanically checkable only if the header fields are enumerated". Correct, and that is a fix to the test, not a defect of the idea.

### 3.3 · R-16 — the register does not disclaim its own authority (P)

The reviewer quotes the register's opening status — *"PROPOSED discovery evidence. Not accepted, not ratified."* — and concludes that PDGE's ground truth "is an unstructured, self-disclaiming discovery record".

That quote is present, but it is **superseded inside the same file** by the note the reviewer did not reach:

> "**Note (2026-12-03, D-496, §11.293):** the status line above, and the §11 status line, describe this record **as it was opened on 8–9 November 2026**. They are not the current authority of its rows: **each row governs at the status it states itself**."

So the register **is** row-authoritative. What is actually missing — and this part of R-16 is right and important — is that the row *status vocabulary* is prose, not machine-readable, and supersession is recorded in prose (R-15: zero `SUPERSEDED` tokens). A test can therefore verify **citation existence** but not **current validity**.

Corrected correction, adopted: DD-5 defines PDGE's decision sources explicitly (the register, the ADR directory, `DEVELOPMENT-STATUS.md`) and records the limitation that no mechanism answers "is this currently valid?" — which is the same limitation already recorded as F-8 in `2026-08-23-KOS-OPERATING-MODEL-001-AUTHORIZATION-DECISION.md`.

### 3.4 · R-17 — right to downgrade, wrong to treat it as settled by the downgrade (P)

The reviewer is correct that D-315 distinguishes the product role from the *KnowledgeOS process role* and does not reserve the words "Governance Engineer". My "BLOCKING" was too strong, and I accept the downgrade to MAJOR.

I reject the implication that the risk is thereby small. The reviewer's own R-27 identifies where it bites: the plan adds a row to the very file — `DEVELOPMENT-STATUS.md` — whose line 90 already describes the **PublicDigit Governance Engineer** product role. The collision is not in the abstract; it appears at the exact place the human reads status. Rev 2 therefore keeps the Principal's chosen name (PDGE, decided 2026-12-12) and adds a *behavioural* disambiguation test, not a citation test.

---

## 4 · What the reviews confirmed as correct

Checked and found accurate in Rev 1: the D-315 quote and its location (§11.171, line 2044) · PL-14 / PBDIGIT-360 at `DEVELOPMENT-STATUS.md:90` · all four script line counts (394 / 441 / 703 / 844) · `gates.authorized_to_act` in `session-bootstrap.php` · the four `WorkflowEngine` contract suites · `SESSION-COMPLETION-HANDOFF-PROTOCOL.md` v1.1 ADOPTED · the 14-phase Operating Loop · operating model §2–§5 quotes · L1–L3 adopted 2026-08-23 **and** authorized for future use by a separate act · D-557 next free (register `:3442`) · the R1/R0 classifier outputs for the two runnable paths · `docs/publicdigit/governance/` and `tests/Unit/Governance/` exist · the Engineering briefing line's form.

Two of these resolved open questions outright:

- **My earlier question — does the registry bind `.claude/agents/*.md`? — is answered by the estate, not by inference.** `developer_guide/ai_platform/01_registry_first_workflow.md:5` — *"any `.claude` artifact"*; `:16` — *"A `.claude` file that has no registry entry should not exist."* `00_ai_engineering_architecture.md:79` lists among things never to do: *"start by creating agents"* and *"add runtime assets without registry entries"*. **Agents are registry assets.** The three existing unregistered agent files are a **pre-existing gap** that Rev 2 must record (it does not repair them).
- **A7/A8's vocabulary and the prohibitions are new rule text, not reuse.** `00_ai_engineering_architecture.md:79` also forbids *"add rules without evidence"* and *"treat reviewer praise or suggestions as governance"*. Rev 2 records the external proposal as a committed input and marks the adopted content as PROPOSED pending the plan's approval.

---

## 5 · What Rev 2 must contain

1. **Step −1** — record the commission itself (who, when, what was asked). The authority for the work currently rests on a conversation with no repository record.
2. **Step 0** — commit the external proposal as an input record; register the agent as an `AST-nnn` with the five-question trace, `adoption: planned`; review and approve the registry entry. No artifact before this.
3. **Name the capability explicitly** — `CAP-05`/`CAP-06` under `CMP-004` for intake and discipline; and a recorded answer on `CAP-11`/`CMP-006`: narrow PDGE so it does not automate review, or bring evidence that lifts the deferral.
4. **Correct the read-only claim** — Stage 1 is read-only *behaviourally*; `Bash` is a residual write path and is stated as such.
5. **Bind PDGE to the declared role vocabulary** (`Governance`), and make `AST-018` the sole source of the next actor.
6. **Stop claiming vocabulary reuse** — declare the severity/gate vocabulary as new, with its home.
7. **Answer EP-03**, including *"which ADR governs this change"*, and present the **EP-01-Light form verbatim**.
8. **Redesign the contract tests** (T1–T18) and place them where the repository puts file-scanning tests.
9. **Close OQ-3 before GO** and correct the briefing line if this is not Session A work.

---

## 6 · Decisions this record returns to the Principal

| # | Decision | Why it cannot be inferred |
|---|---|---|
| **P-1** | Is this work **Session A**, or a separate Principal commission? | It determines the briefing line, the CONTEXT file, and whether the charter needs amending (OQ-3, R-11) |
| **P-2** | How is PDGE **reached**? A subagent is consulted by a parent session; the human never addresses it directly (R-20) | The Principal's requirement is a human-facing governance voice; the proposed vehicle may not deliver that |
| **P-3** | `CAP-11`/`CMP-006`: narrow PDGE so it does not automate review, or record the evidenced need that lifts the deferral? | Reversing a recorded deferral is the Principal's or ARB's act (R-2) |
| **P-4** | Approve the new severity/gate vocabulary, or direct the existing review conventions instead | New rule text needs a home and an authority (R-5) |

---

## 7 · Second review — external architecture review (2026-12-12): dispositions

A third review, external to this session, examined the Rev 1 plan and the working transcript. It is recorded here rather than in a second file: **one review home.**

### 7.1 · Its genuine contribution

The external review supplied **architecture authority this session had not consulted**: the ratified Strategic DDD Baseline (D-214), the supersession of `context-map.md`, the 13-context set, K-4, and the D-266 delivery order. That is a real gap in Rev 1 and Rev 2 is the better for it. Verified before adoption:

| External claim | Verified? | Evidence |
|---|---|---|
| The current strategic authority is `publicdigit-strategic-ddd-baseline.md`, ratified by D-214 | **Yes** | D-214, register §11.113 (line 1466): "revision 4, is RATIFIED … ratified text: `…/publicdigit-strategic-ddd-baseline.md` at `8e74bb6dc…`" |
| `context-map.md` is superseded | **Yes** | D-214 §4: "`context-map.md` superseded (before `614e1bf0c…`, after `83fef6a48…`)" |
| 13 canonical bounded contexts including Finance | **Yes** | baseline table, lines 83–95: Identity · Platform · Reference Geography · Organisation · Membership · Governance · Deliberation · Communication · Contestation · Adjudication · Election · Voting · Finance |
| Newsletter/Forum consume Organisation's published contracts, incl. K-4 | **Yes** | `publicdigit-hexagonal-ddd-baseline.md:63`: "consumed through contracts: belonging (**K-4**), authority (K-5), participation rule (K-7)" |
| A later decision may supersede the D-266 order | **Yes — and it does** | `implementation-roadmap.md:52,59`: "**Accepted order: D-351** (2026-11-23, Option C), amending D-266 … *(Superseded order, D-266, 2026-11-16)*" |

### 7.2 · Premises of the external review that are superseded (do not act on them)

These are not disagreements about judgement; the repository moved after the transcript it read.

| External premise | Current state |
|---|---|
| "that review was still running" | Completed. This record exists; the plan is at Rev 2 |
| "12 tests versus 13 tests" inconsistency | Rev 2 specifies **18** tests, consistently |
| "the plan still lists OQ-4 as open … do not ask the Principal to repeat a decision" | Already resolved: PDGE is adopted; OQ-4 is gone. Open items are now P-1 … P-5 |
| "Have the revised plan presented for **EP-01-Light** approval" | **The tier is R2, so EP-01 full applies.** Its own classifier snapshot (R1/R0/R0) predates moving the test to `tests/Architecture`, which raises the tier. EP-01-Light would *understate* the required gate |

### 7.3 · Accepted — new findings (N-1 … N-6)

| # | Finding | Disposition | Where |
|---|---|---|---|
| **N-1** | Do **not** hard-code the EKS-85 briefing line into the permanent PublicDigit mandate; point to the session-completion protocol | **Accepted** — Rev 2's T12 was a category error: it made a programme-status fact a permanent clause of a product-lane role | Rev 3 T12 |
| **N-2** | Do not create a third source of role instructions; justify or drop the new developer guide | **Accepted** — no new guide. The standing DoD is satisfied by a section in `developer_guide/ai_platform/05_operating_model.md` (which already documents the role) plus its `00_index` | Rev 3 §0.1 |
| **N-3** | The fourteen prohibitions must map to existing homes; add only genuinely new ones | **Accepted** | Rev 3 §4, mandate §8 |
| **N-4** | The Requirement Understanding Checklist must distinguish **essential** from optional, or it manufactures blockers | **Accepted** — a real defect: Rev 2's "any unanswered item forces BLOCKED" would block on trivia | Rev 3 T15 |
| **N-5** | A business journey is not an implementation sequence; verify D-266 before using it to order work | **Accepted and resolved** — D-351 amends D-266. Rev 2's A9 elided the two | Rev 3 DD-14, T19 |
| **N-6** | Do not present `CMP-004` / `CAP-06` / `ADR-AIP-01` as facts; resolve them against the registry schema | **Accepted** — demoted from assertion to *verified candidate awaiting the ARB act* | Rev 3 DD-9 |

### 7.4 · Disagreement (one)

**"The report has not resolved whether agent definitions are assets covered by this rule."**

It is resolved, and not by inference from `.claude/settings.json` — the external review is right to warn against that inference and I did not use it. The evidence is direct:

- `developer_guide/ai_platform/01_registry_first_workflow.md:5` — "the workflow every contributor (human or AI) must follow to add, change, or retire **any `.claude` artifact**";
- `:17` — "**A `.claude` file that has no registry entry should not exist.**";
- `00_ai_engineering_architecture.md:79` — among things never to do: "**start by creating agents**", "**add runtime assets without registry entries**".

**Agents are registry assets.** What *is* open is a different question, and the review is right that it must not be answered by invention: **which** component, capability, principle, decision and ADR the agent instantiates. That is an ARB act at plan step 0b, and Rev 3 defers it there.

### 7.5 · Finding this session contributes (in neither external review)

**O-1 — the ratified baseline's own header contradicts its ratification.** The strategic baseline's status line reads *"**PROPOSED for Principal review, revision 4** … Not accepted until the Principal ratifies it"* (`publicdigit-strategic-ddd-baseline.md:5`), while D-214 ratified revision 4 at a recorded hash. The header was not updated by the ratification. **PDGE must be instructed to trust D-214 over the file header**, and this is exactly the class of contradiction the role exists to surface. Recorded, not repaired here.

---

> **Numbering note (RF-22, added 2026-12-12 under RV-20261212-01):** this record has no §8. Sections were renumbered during drafting and §8 was consumed; **no content was removed.** The history above is preserved as written. The correction note is §12.

## 9 · Third review — Principal architecture review of Rev 3 (2026-12-12): dispositions

### 9.1 · Assessment

This is the strongest of the three reviews. It engages with the plan's content rather than with a transcript, it identifies two defects that would have caused real harm, and it explicitly distinguishes what it could verify from what it could not ("the complete current repository … were not available for a fresh line-by-line verification"). Two of its factual claims were independently checked here and both hold (§9.4).

### 9.2 · Finding disposition matrix — F1 … F8

| # | Severity | Finding | Disposition | Effect on Rev 4 |
|---|---|---|---|---|
| **F1** | Critical | DD-15's prohibitions are too broad and could be read as a ban on legitimate future ports/repositories/application services | **ACCEPTED — the reviewer is right and I wrote it badly.** The constraint was meant to bound *PDGE's own authority*; read literally it bounded *the product* | **DD-15 rewritten, authority-scoped.** Authorised implementation agents may create exactly what an accepted design and an authorised plan require. **T20 now fails if the permission clause is missing** — a prohibition-only text no longer passes |
| **F2** | Critical | Acknowledging the residual Bash path is honest but insufficient | **ACCEPTED WITH CORRECTION** (§9.3) | DD-6: permitted Bash **command classes enumerated**; state-changing commands excluded from Stage 1; **no technical enforcement claimed**; per-agent command filtering recorded as unavailable in this harness |
| **F3** | Major | The user-facing entry point is unresolved and a subagent does not satisfy the requirement | **ACCEPTED** — and the house already has the pattern: `.claude/skills/role-governance-engineer/SKILL.md`, user-invoked, `disable-model-invocation: true` | **DD-17:** a `.claude/skills/role-pdge/SKILL.md` entry point. It is a registry asset (DD-13) and carries no rule text of its own; **T21** tests it |
| **F4** | Major | Editing `developer_guide/ai_platform/*` mixes PublicDigit scope with shared engineering governance | **ACCEPTED — a genuine scope error in Rev 3** | No `developer_guide/**` change. The mandate is the developer-facing document; the **DoD deviation is recorded with its reason** rather than silently omitted |
| **F5** | Major | The K-4 / Newsletter R1 / Organisation S4 relationship is not precise enough | **ACCEPTED, and verified factually correct** (§9.4) | **DD-18:** four distinct things — contract ownership, existing implementation, the minimum R1 capability, later S4. **T20** asserts the distinction |
| **F6** | Major | "Never a partial answer" wrongly forbids honest partial reporting | **ACCEPTED — a real conflation of "invent an answer" with "report incompletely"** | **DD-19:** six labelled states; *"authority cannot be confirmed → I cannot recommend GO"* is a **correct** report |
| **F7** | Major | The approval gates are conflated ("Awaiting ARB approval" vs "awaiting the Principal") | **ACCEPTED** | **§0.2 gate matrix, G-1 … G-5**, each with authority, evidence and permitted next action; **no gate implies the next**. **T22** tests it |
| **F8** | Moderate | Twenty properties are not automatically twenty effective controls | **ACCEPTED** | §8 rewritten: every test now states property · source · failure condition · verification method · expected RED reason · false-positive guard. **T4′, T6, T9, T17, T18, T20 strengthened**; the suite is now **22** (T21 skill, T22 gates) |

**Regression check:** all fourteen "preserve" items in the review's §3 are carried in Rev 4 — D-214 authority, `context-map.md` superseded, 13 contexts, decision record over document header, D-351 over D-266, journey ≠ sequence, K-4 boundary, PDGE not a second architect, no invented registry classification, `CMP-006` advisory, shared operating model reused not duplicated, independent review mandatory, strict TDD, no implementation authorised.

### 9.3 · One correction, and one partial disagreement

**Partial — F2's remedy.** The finding is right; one of its five remedies is over-specified. *"Require explicit human authorisation for every write operation"* would mean per-command approval inside a stage that already has none. The correct granularity: **Stage 1 has no write operations at all**; Stage 3 is opened by a recorded Principal act **per operation class**, not per command. Recorded that way.

**Correction — F2's feasibility assumption.** The review asks whether a "controlled command allowlist or wrapper" is feasible. It is not, per agent: hooks in this repository are **global** (`PreToolUse` matchers in `.claude/settings.json` apply to the whole session, not to one agent), and there is no per-agent Bash filter in the installed harness. Building one would be a **shared-platform change**, which F4 correctly forbids in this commission. Rev 4 therefore **does not claim** technical enforcement and discloses the residual risk, as the review's own fallback instructs.

### 9.4 · Findings this session contributes (in none of the three reviews)

| # | Finding | Significance |
|---|---|---|
| **O-2** | A user-invoked governance skill **already exists**: `.claude/skills/role-governance-engineer/SKILL.md` — user-invoked, `disable-model-invocation: true`, pointing at a mandate | F3's recommendation is not novel design; it is the **house pattern**, and the name `role-governance-engineer` is **taken** by the KnowledgeOS lane (DD-2). It also means the deliverable is smaller than Rev 3 implied |
| **O-3** | The unregistered-asset gap is **wider than recorded**: five skills and four agents [**sic — this line is historical; the true count is THREE agent files.** Corrected 2026-12-12, §12 row RF-11] exist, none in the registry | Strengthens the ruling required at G-2. It is a pre-existing estate gap, not created here |
| **O-4** | An existing severity vocabulary is already in use in PublicDigit reviews: **BLOCKER · CRITICAL · MAJOR · MODERATE · MINOR** (the counts 31/14/29/14/16 are **retained here as history; their counting method is unknown and they must not be cited as evidence** — see §12 RF-20) | **P-4 resolved by evidence.** Rev 3's claim to introduce a *new* vocabulary was wrong; Rev 4 **reuses** the house set and drops Rev 3's invented "OBSERVATION" |
| **O-5** | D-351 verifiably places **Newsletter Release 1 before Organisation S4**, with "Organisation units and belonging (K-4, T-2) → … newsletter audience (D-213)" | F5 confirmed as fact, not opinion — the plan can now state the sequence precisely instead of hedging |

### 9.5 · What this round changed in the deliverable

| Item | Rev 3 | Rev 4 |
|---|---|---|
| Files | mandate + agent + test + guide edit | mandate + agent + **skill** + test + input record |
| Tests | 20 | **22** (T21 skill entry point, T22 gate matrix) |
| Architecture rule | product-scoped prohibition (defective) | authority-scoped (DD-15), with a tested permission clause |
| Read-only | "behavioural" | behavioural, **with enumerated command classes and no enforcement claim** |
| Vocabulary | declared new (wrong) | **reused** (verified house set) |
| Gates | conflated | G-1 … G-5 matrix, no implication between gates |
| Developer guide | edit shared platform doc | **none** — deviation recorded |
| Entry point | open question | **design proposed**: `/role-pdge`, house pattern |

---

## 10 · Fourth review — three-role operating model proposal (2026-12-12): dispositions

### 10.1 · What it proposes

Three formally separated roles — **PDGE** (communication, decisions, governance) · **Principal DDD Architect & Senior Requirements Engineer** (understanding, requirements, design) · **Senior Independent Reviewer** (challenge, verification) — with a responsibility matrix, seven separation-of-duties rules, and a five-step sequencing recommendation.

### 10.2 · The decisive finding: the three-role model already exists here — for other lanes

| Skill | Bound to |
|---|---|
| `.claude/skills/role-governance-engineer/SKILL.md` | KnowledgeOS theory lane |
| `.claude/skills/role-lead-ddd-architect/SKILL.md` | KnowledgeOS |
| `.claude/skills/role-verification-auditor/SKILL.md` | KnowledgeOS |
| `.claude/skills/role-implementation-engineer/SKILL.md` | KnowledgeOS |
| `.claude/skills/role-eks-architect/SKILL.md` | EKS |

**Five role skills exist; not one is bound to PublicDigit.** The reviewer's model is therefore not a new architecture — it is **the estate's established pattern, unbound for PublicDigit**. Under ES-005.4 the correct move is instantiation with PublicDigit mandates, not the creation of three new roles from scratch.

**What the skill search does and does not establish — corrected (Principal review, 2026-12-12).** `grep` for "requirements" across all five role skills returns nothing. That establishes that **those five files document no requirements-engineering responsibility** — it is *not* evidence about the rest of the estate, and an earlier draft of this record overstated it as "exists nowhere". The correction is recorded rather than silently edited (§11).

It does, however, remain relevant to one narrow question: whether a *split* Role 2 would duplicate an existing role skill. On the five files available, it would not duplicate one.

### 10.3 · A direct contradiction between two reviews — returned, not resolved

| Review | Says |
|---|---|
| **Second** (2026-12-12) | *"PB-GE must be a DDD-driven Governance Engineer with strong Requirements Engineering and Business Analysis capabilities"*; gives the ten membership-discovery questions as PB-GE's duty; adds §3.1–3.5 and §4 on elicitation, analysis, specification, traceability, change management |
| **Fourth** (2026-12-12) | *"Do not expand PDGE until it becomes responsible for architecture or requirements engineering"*; assigns requirements to Role 2 |

**These cannot both be satisfied.** Rev 4 implemented the second review. Rev 5 does **not** silently adopt the fourth on the strength of arriving later — that would be exactly the failure the estate's rules forbid ("the strongest statement must never exceed the evidence"; no reopening of settled matters without new evidence).

**Returned as P-6** with a recommendation (§10.5). The plan records the contested point openly and implements the narrower reading only because the *narrower* reading is the safer default: a governance agent that also authors requirements concentrates two authorities in one role.

### 10.4 · Accepted

| Item | Disposition |
|---|---|
| The three-role separation and its responsibility matrix | **Accepted in shape** — and it already exists as a pattern (O-6). PDGE is **Role 1 only** |
| Seven separation-of-duties rules | **Accepted.** Rules 1, 2, 3, 5, 6, 7 are already in the plan (DD-8, T6, T14). **Rule 4 is new and good: the reviewer must receive the exact revision, commit and evidence being reviewed** — added as a mandate requirement and tested |
| Recommendation 1: finalise the three-role model first | **Partially accepted.** PDGE is written to Role-1 boundaries now; the *programme* is not restructured by this plan |
| Recommendations 3 and 4: define Roles 2 and 3 mandates | **Deferred — separate proposals, separate authority.** They are outside this commission, expand scope threefold, and each needs its own G-1/G-2. Recorded as follow-on proposals, not silently absorbed |
| Recommendation 5: hand-off protocols between the three | **Deferred with them**, except the PDGE-side duties, which the mandate carries |
| Recommendation 6: independent review of the whole model | **Accepted** — and it cannot precede the model existing. G-4 applies to Rev 5; the full-model review is a later gate |

### 10.5 · Recommendation on the reviewer's question (combined vs split Role 2)

**Combined.** No role skill documents a requirements-engineering responsibility, so a split would add a fourth role before the third has a client. One Role 2 carrying both, with explicit dual responsibilities and a stated non-authority boundary, is the smaller construction. **P-7 has since been decided by the Principal (2026-12-12): three roles, Role 2 combined.** The recommendation and the decision agree; the basis is the Principal's direction, not the skill search.

### 10.6 · What did *not* change, and why

The reviewer's model does not alter the PDGE deliverable's **mechanics**: the skill entry point (F3), the authority-scoped architecture rule (F1), the enumerated Bash command classes (F2), the reuse of the house severity vocabulary (P-4), the gate matrix (F7), or the test contract's mechanics. It changes **one thing**: what PDGE is *responsible for*, and therefore what it must not do. Rev 5 carries **24** tests — T23 (role boundary) and T24 (hand-off integrity) are added; the rest are unchanged.

---

## 11 · Limitation of this record

The independent review was performed by a subagent of the same session, not by a separate fresh lane. `REVIEW_INDEPENDENCE_POLICY` §22 remains a placeholder in this estate, so the producer bar is **declared and recorded, not mechanically enforceable** (R-18; `2026-08-23-…-AUTHORIZATION-DECISION.md` F-3). This record must not be cited as evidence that independence was enforced.

The second review is **external to the repository**: it read a transcript, not the current tree, and four of its premises are superseded (§7.2). It is a review of a document that no longer exists in that form.

---

## 12 · Correction note — after `RV-20261212-01` (2026-12-12)

**Historical labelling (added at Rev 8, RV2-10).** The `G-1 … G-5` codes used in the body of this record are **WITHDRAWN** and are preserved only as history. They are **not** live gate names, and they no longer mean what they meant when written: the operative documents use six named acts (Plan Approval · Registry Admission · Role Activation Act · Build Authorisation · Independent Review · Acceptance). Prior reviews are cited by **review ID** (`RV-20261212-01`, `RV-20261212-02`), never by an old gate label.

**This section is added; nothing above is rewritten.** The record's historical assertions stand as written, including the ones corrected here — that is the point of a correction note.

| # | Historical assertion in this record | What is true | Action |
|---|---|---|---|
| **RF-01** | **§7.1** (the source register row, line 154): "Newsletter/Forum consume Organisation's published contracts, incl. K-4" marked **"Verified? Yes"**. The grouping of K-4/K-5/K-7 as Organisation's also appears in §2 and §5 of the *plan* at Rev 1–6 — **not** in this record's §2 or §5. | **K-4 (belonging) is Organisation's; K-5 (authority) and K-7 (participation rule) are Governance's** — `publicdigit-strategic-ddd-baseline.md:105`, `:166`, `:175`. Organisation decides no right. | Corrected in the plan and in `pd-architect.md` / `pd-implementation-engineer.md`. **The "Verified" label was wrong**: I marked a claim verified without checking ownership against the baseline. |
| **RF-05** | Header: "an independent adversarial reviewer with no part in authoring" | **§11** of this record (not §8 — there is no §8; see the numbering note) already says it was **a subagent of the same session, not a separate fresh lane**; whether it inherited the author's context is **unverified**. | Every citation now carries that qualification. The two characterisations in this record are reconciled here, not edited above. |
| **RF-13** | §3.4: "adds a **behavioural** disambiguation test, not a citation test" | T2 is a **string** test (the full product-role string must appear). It is not behavioural. | The claim is corrected; the plan now describes T2 as a string test. |
| **RF-20** | §4 cites `01_registry_first_workflow.md` variously at `:17` and `:16`; the plan quoted severity counts 31/14/29/14/16 | The binding sentence is at **`:16`**. The counts are not reproducible by any stated method. | Citation corrected to `:16`. **The counts are NOT removed: they are retained in §9.4 as history, with the qualification that their method is unknown and they must not be cited as evidence.** `:17` likewise survives in §7.4 as history. Corrected again at Rev 8 (RV2-02): the earlier claim that they had been "removed" was itself false. |
| **RF-22** | Numbering jumped from §7 to §9 | §8 was consumed during drafting; no content was lost. | Explained at the §8 position; numbering is otherwise continuous; duplicated sentences removed. |

**What this note does not do.** It does not alter the plan's approval status, does not convert any finding into an accepted one, and does not authorise anything. The corrected artefacts are at Rev 7 and await a fresh independent review.

**Standing lesson, recorded because it recurred three times in one day.** Evidence claims in this session degraded as revisions accumulated: a reconstructed command presented as a transcript, a "verified" label on an unchecked ownership claim, and a correction reported as applied in one place while remaining in another. **A claim of verification must name the source line checked, and a claim of correction must be re-checked across every file that carried the defect.**

### 12.1 · Additions at Rev 8 (after `RV-20261212-02`) — rows the note was missing

`RV-20261212-02` found that §12 recorded "Residual: —" for several findings where a residual existed, and had **no row** for RF-11 and RF-20. Those rows are added here. **No row above is rewritten.**

| # | Historic position | Correction | Residual — stated, not suppressed |
|---|---|---|---|
| **RF-11** | O-3 said "five skills and **four** agents". The true count is **three** (`find .claude/agents -type f`). | O-3 now carries an explicit `[sic]` qualification; the three role documents and the session log were re-checked. | The count could recur in any new text; the only reliable check is to re-run the command, not to trust prose. |
| **RF-12** | "Three roles" survived across several documents after the fourth role was added. | `pdge.md:4` now says "the other **three** roles"; all five documents re-checked in **both** directions (three *and* two *and* four). | The verification method recorded at Rev 7 was `grep "three"`, which cannot detect "two" — the method was wrong, not just the text. Corrected in the plan's matrix. |
| **RF-17** | Rev 7's boundary said "writes `docs/` only, no shared file". | Corrected: **two classes** are now distinguished — (1) shared-platform assets, which need separate authority; (2) session/project housekeeping (session log, runtime records, generated status blocks), which are permitted by the project's own session rules and are **inventoried explicitly**. | The Rev 7 wording was as inaccurate as the Rev 6 sentence it replaced. |
| **RF-07** | Rev 7 recorded "Residual: —" for the review-of-own-work conflict. | **Residual stated:** Rule A closes the *channel* (the reviewer reports directly to the Principal) but, at Rev 7, PDGE still prepared the commission and selected its artefacts and scope. | **This is what happened with `RV-20261212-02`**: the commission was authored by the authoring session, its eight artefacts and hashes were selected there, and its scope and required checks were set there. The commission document was **never approved by the Principal**. The review ran on the strength of the Principal's instruction to "commission the G-4 review", which names a review but not the scope of *this* one. The record states this rather than describing an uninspectable oral approval as fact. |
