# EKS engineering operating architecture: synthesis and recommendation

| Field | Value |
|---|---|
| **Kind** | Read-only architectural synthesis and recommendation. **It decides nothing and authorises nothing.** Not committed (the commission forbids commits) |
| **Commission** | The Principal DDD Architect's *"EKS Engineering Operating Architecture Synthesis"* (2026-11-27), accepted by the Principal |
| **Author** | Claude Code (Opus 5.5). It wrote much of the EKS work assessed here, so it is **not independent** |
| **Placement** | **Unresolved.** `php scripts/doc-placement.php --scope=cross-product --maturity=research` → exit 2 (`cross-product-research`, ADR:OQ-2). Saved beside the three related reviews of 2026-11-27, which carry the same PENDING mark. **This is reported, not resolved** (decision P-4) |
| **Evidence labels** | **[V]** verified in this session by inspection · **[R]** reported in an earlier Claude report, not re-verified · **[I]** inference · **[H]** hypothesis · **[Rec]** recommendation |

## Disagreements (stated first)

1. **With the standing instruction:** this commission is read-only, so no backlog story, no developer guide, no commit. The commission takes precedence.
2. **With my own previous report (correction):** I called the six-role orchestration "unused" and left manual use unverified (G-9). It **was used manually until 2026-09-27**: `.claude/runtime/workflow/` holds 22 records, all for KnowledgeOS work items (e.g. `KOS-CONTRACT-NEUTRALITY-001.json`, 2026-09-27), none for PBDIGIT work **[V]**.
3. **With the Principal review's framing of those 3,000 lines as "role orchestration":** the code is a **workflow and authority coordination engine** for concurrent sessions (identity ≠ role ≠ eligibility ≠ authorisation ≠ ownership; `session-bootstrap.php` header) **[V]**. It addresses *who may act next on a work item*, not *what engineering knowledge applies*. It is therefore not a candidate mechanism for knowledge delivery (§7).
4. **Agreement worth recording:** the review is right that my previous recommendation ("roles as responsibilities inside one EP-01 session") was too conservative. The evidence in §5 shows two failures a single session with `CLAUDE.md` did not prevent.

## 1. Executive conclusion

- **Today's effective engineering system is discipline plus protection:** `CLAUDE.md`, test-first work, fitness tests and ratchets, and the Principal's review. It works **[V/R]**.
- **What does not work is grounding at the moment of reasoning.** Relevant product decisions and engineering knowledge exist, but they reach the agent either too late (edit-time hooks) or not at all (the injection; a 446 KB decision record with 427 decision rows in one file) **[V]**.
- **Recommended architecture (Option B, §10–11):** *stage-bound grounding and challenge*. Three changes, all built on existing mechanisms:
  1. **PKS grounding before design:** a small, maintained **context card** per bounded context (pointers to its owning decisions, freezes, design records, fitness tests, open decisions and observed measurements), updated as part of each slice: *PKS first, then development*.
  2. **EKS reasoning at plan time:** the plan stage consumes the card and the risk tier from the existing Python classifier; the tier selects which responsibilities must be exercised.
  3. **Independent challenge by risk tier:** R2/R3 plans are challenged by a fresh session that receives the plan and the card, not the author's conclusions.
- **No agents, dispatcher, assembler or new standard.** Python is used only where code is needed (the card check), inside the existing product-independent package.
- **Smallest next step:** a **retrospective replay** of two historical tasks with known errors, plan-only, manual cards (§14). Not EKS-73 as written.

## 2. The business problem

- **Cost of rediscovery:** each task rebuilds product context; the Principal re-supplies it in letters (about 15 review rounds on 2026-11-27) **[R]**.
- **Cost of wrong early decisions:** recommendations formed before the relevant decision was consulted (§5, case 1).
- **Cost of unchallenged self-assessment:** a self-audit passed what an independent review caught (§5, case 2).
- **Not the problem:** the agent's ability to read, or the absence of rules.

## 3. The current operating model (one real task traced)

Traced on **PBDIGIT-384** (pilot 2) and the **PBDIGIT-415** follow-up **[R]**, with the mechanisms verified **[V]**:

| Stage | What happens today | Who | Knowledge available → delivered → used |
|---|---|---|---|
| Business objective | the Principal names the defect | Principal | — |
| Product task | backlog item PBDIGIT-384 | agent | the item text |
| Relevant PKS | found by searching code, decisions, docs | agent | available in the repository; **delivered: none automatically**; used: what was found |
| Relevant EKS | `CLAUDE.md` (auto-loaded); edit-time hooks once per day | harness | Rule 5 (Eloquent reads, repository writes) **was applied**: the read/write split |
| Reasoning → plan | EP-01 plan | agent | — |
| Implementation | test-first | agent | RED exposed a second root cause (legacy members) **[R]** |
| Verification | tests, mutation checks, self-review | agent | weak assertions found by self-review **[R]** |
| Principal decision | chose the read/write split at the stop | Principal | — |
| Outcome / learning | lessons written into EKS-72 by hand | agent | `outcomes.jsonl`: 1 row (LCOM4 `Election`, baseline 29, unchanged) **[V]** |

## 4. The EKS/PKS architecture, reconstructed

| Layer | Owner | Existing parts | State |
|---|---|---|---|
| **PKS declared** | product | decision record (446 KB, 427 D-rows, one file) **[V]**; Strategic DDD Baseline v1.1 (ratified; `context-map.md` superseded, D-214) **[V]**; per-context folders (e.g. `docs/publicdigit/membership/`, 9 entries, no index) **[V]**; `pks/engineering-path/` | rich, **not selectable per context** |
| **PKS observed** | product | code; `observations/*.jsonl` | rediscovered per task |
| **PKS evaluated** | product | fitness tests, ratchets, `deptrac` | strongest part |
| **EKS knowledge** | engineering | `CLAUDE.md`; DDD tactical principles; standards; 97-lesson reference | delivered generally, not per task |
| **EKS mechanisms** | engineering | classifier (Python, product-independent) **[V]**; three `additionalContext` hooks **[V]**; guards | classifier manual; hooks at edit time |
| **Coordination** | KnowledgeOS | workflow engine (5 PHP scripts, 7 contract tests in `tests/Unit/Platform/WorkflowEngine/`) **[V]** | idle since 2026-09-27 **[V]** |
| **Authority** | Principal | decisions, approvals | works |

## 5. Responsibility assessment

**Evidence of which responsibility produced value** (from the 2026-11-27 record **[R]**):

| Case | What went wrong or right | Responsibility that mattered | Stage |
|---|---|---|---|
| 1. PBDIGIT-415 | I first recommended a data backfill; D-331 (legacy freeze) and D-160 (cutover) undercut it. Both decisions existed | **product/governance grounding** | before recommending |
| 2. EKS-59 | the self-audit (EKS-66) missed that voting was ranked below a DTO rename; a fresh review (EKS-70) found it | **independent challenge** | after design, before acceptance |
| 3. EKS-71 | product rules were placed in EKS; the Principal caught the boundary | **architectural boundary (DDD ownership)** | design |
| 4. Pilot 1 | the plan found that Skip can be disabled per election before code | **product grounding** (by discovery) | plan |
| 5. Pilot 2 | RED found the legacy-member root cause | **verification (test-first)** | implementation |

**Assessment:**

| Responsibility | Necessary? | Stage | Main session can do it? | Needs independence? |
|---|---|---|---|---|
| Business and product grounding | yes (cases 1, 4) | **before design** | yes, **if grounded** | no |
| DDD and boundaries | yes (case 3) | design | yes, with the card | at R2/R3 |
| Governance constraints (decisions, freezes) | yes (case 1) | before design | yes, **if the decisions are selectable** | no |
| Implementation | yes | build | yes | no |
| Verification and challenge | yes (cases 2, 5) | after plan; after build | tests: yes; **challenge: no** (case 2) | **yes, by tier** |
| Knowledge and learning | yes, but light | after acceptance | yes | no |
| Decision | — | at stops | **never** | the Principal |

- **A separate agent is justified only for independent challenge** (case 2), and only at R2/R3. That already exists as the fresh-session reviewer pattern.
- **A skill is justified where a stage needs the same knowledge every time** (plan-stage grounding). The existing role skills cannot serve: they are user-invoked only (`disable-model-invocation: true`) and KnowledgeOS-bound **[V]**.
- **Redundant:** separate Governance, Knowledge and Communication roles for product work (the Principal and the plan cover them) **[I]**.

## 6. Knowledge delivery assessment

| Mechanism | Delivered? | Timing | Used? |
|---|---|---|---|
| `CLAUDE.md` | yes **[V]** | session start | yes (Rule 5 in pilot 2) **[R]** |
| `additionalContext` hooks | yes **[V]** | edit time, once per day globally **[V]** | not evidenced |
| SessionStart injection | 2 KB of about 936 KB; the harness states it in the model context **[V]** | session start | the 2 KB only |
| Decision record | available, not selectable | on search | missed in case 1 **[R]** |
| Classifier | on request **[V]** | any | used in the pilots only |

- **Consumption evidence (the commission's requirement):** the injection's loss is verified from the model's own context, not from file size. Whether the 2 KB that arrives is ever used is not evidenced.
- **The demonstrated problem is selection and timing, not volume.** Case 1 failed with the decision present in the repository. More volume would not have helped; **the right three decisions before recommending** would have.
- **Smallest mechanism for that:** a per-context entry point that lists the applicable decisions by ID, consulted at plan time. Not an assembler.

## 7. Assessment of the six-role orchestration

- **Purpose [V]:** a governed workflow engine for KnowledgeOS work items: an append-only state record per item (`workflow-state.php`), process identity and eligibility at session start (`session-bootstrap.php`), the next-actor decision and handoff (`next-actor-orchestration.php`), business-language presentation (`operating-model.php`), and binding a fresh session to a requested responsibility (`activate-commissioned-fresh-session.php`).
- **State [V]:** used manually for 22 KnowledgeOS items until 2026-09-27; no hook or script calls it; contract tests live in the product test suite.
- **Classification:** **valuable but disconnected, for a different problem.** It addresses multi-session coordination, which is a real problem (on 2026-11-27: a backlog-number collision and several sessions' uncommitted work in shared files **[R]**). It does not address knowledge delivery.
- **Recommended disposition [Rec]:** **retain for KnowledgeOS, out of the EKS knowledge path.** Do not connect it to product work now. Revisit only if multi-session coordination becomes the measured constraint. Consequence: its tests keep running in the product suite (maintenance cost, small).

## 8. EKS-73 assessment

- **Validity:** sound as a design (arms, blinding), but it tests *supplied context* in the abstract, on a **prospective** task (S-3) whose design is already partly written. Contamination is likely, and the "right answer" is unknown, so improvement can only be judged by opinion.
- **What it cannot establish:** whether the recommended stages (grounding before design, challenge by tier) prevent real errors.
- **Recommendation [Rec]: replace the first run with a retrospective replay** (§14). Cases with **known errors** give an objective criterion: did the grounded pathway avoid the error the original pathway made? This reuses the planted-gap logic already practised in the research lane **[V]**. Keep EKS-73's prospective design for a later run on a real slice, once the replay shows value.

## 9. Learning and observation assessment

- **Records [V]:** 10 recommendations, 4 decisions, 1 outcome, 1 assessment; LCOM4 2 manual rows. The one outcome is LCOM4 on `Election` (29, unchanged since the August decision).
- **Conclusion [I]:** the pipeline does not yet improve later engineering work. The learning that did happen (EKS-72) was manual and useful.
- **LCOM4's place [Rec]:** treat it as **observed PKS** on the context card ("`Election`: LCOM4 29, recommendation accepted 2026-08-04, unchanged"), refreshed when the card is updated. That gives the measurement a use at plan time without a live hook, and answers the Principal's *"the system does not provide the measurement"* with the least machinery. Whether it changes any decision is for the replay to show. EKS-74 stays deferred.

## 10. Architectural alternatives

| | **A. Formalise today's practice** | **B. Stage-bound grounding and challenge (recommended)** | **C. Role agents on the workflow engine** |
|---|---|---|---|
| Operating model | one session; EP-01 lists responsibilities | one session; plan stage consumes the context card and tier; challenge by tier | an agent per role, coordinated by the engine |
| Knowledge grounding | by discovery | **context card before design** | per-agent prompts |
| Responsibilities | listed | **selected by tier** (R0 none · R1 grounding · R2 + DDD check + challenge · R3 + Principal approval) | fixed per agent |
| Independent verification | ad hoc | fresh session at R2/R3 | a verifier agent |
| Principal | decides at stops | decides at stops; approves plans that carry the grounding section | same, more hand-offs |
| Reuses | EP-01 | EP-01, classifier, hooks, fitness tests, reviewer pattern | the workflow engine |
| Complexity / maintenance | lowest | low: one card per context; a small Python check | high |
| Would it have prevented cases 1–3? | no **[I]** | 1 and 2 likely, 3 possibly **[H]** | unknown; adds coordination cost |
| Product-independent? | yes | **yes:** EKS owns the card schema, the check and the tier logic; PKS owns the cards and rules | no (KnowledgeOS-bound) |

## 11. Recommended architecture: Option B

1. **Context card (PKS, product-owned).** One short file per bounded context, pointers only: owning decisions by ID, freezes, the ratified design records, fitness tests and `deptrac` layers, open decisions, observed measurements with dates. **Updated in the same slice that changes the context** (part of the Definition of Done): this is *"PKS first, then development"* made routine.
2. **Plan-stage grounding (EKS method).** An EP-01 plan for a change carries a short **Grounding** section: the tier (from `npm run engineering-path:classify`), the cards consulted, the decisions and freezes that bind, and what the agent could not establish.
3. **Challenge by tier.** R2/R3 plans get a fresh-session challenge with the plan and the card, before implementation.
4. **Mandatory, in proportion:** made mandatory by **the Principal approving only plans that carry the Grounding section** (approval, not machinery). Later, if the replay shows value: a Python check in the engineering-path package that a card exists and is not older than the last change to its context (advisory first, per the EKS-57 levels).
5. **Reuse:** the hooks stay (edit-time pointers); `CLAUDE.md` stays; the injection becomes a short pointer to the cards (a later, separate decision).

**Why it is the smallest adequate solution:** it targets the two failure modes the evidence shows (grounding before reasoning; independent challenge), adds no agent or engine, and puts code only where a check is useful.

## 12. Self-challenge

| Question | Answer |
|---|---|
| A real business problem? | Yes: cases 1–3 cost rework and Principal rounds **[R]**. Small sample: 5 cases from one day |
| More orchestration than needed? | No engine or agent; one file per context. The risk is cards going stale: that is why the update belongs to the slice |
| Documentation mistaken for capability? | **Risk.** A card nobody consults is another document. Hence the replay before adoption, and the Grounding section that must cite what was used |
| Context delivery mistaken for application? | The Grounding section must say which decisions **bind** and how, not list them. The replay tests application |
| Role definitions mistaken for responsibilities? | Responsibilities are selected by tier and evidenced in the plan, not named |
| Over-reliance on one session? | Addressed only at R2/R3 (challenge). R0/R1 remain single-session: accepted risk |
| Unnecessary agents? | Only the existing fresh-reviewer pattern |
| Principal authority? | Unchanged: decides at stops; approval is the mandatory gate |
| Decisions and freezes? | R-38 (no new methodology): the card is a PKS artefact, not a standard. **Whether it needs a ruling is a Principal decision (P-2)** |
| Beyond PublicDigit? | Yes: schema, check and tier logic in EKS; cards and rules in PKS |
| Simpler? | Option A, which would not have prevented cases 1–2 **[I]** |

## 13. Business impact

- **Expected [H]:** fewer wrong early recommendations; fewer Principal rounds for context; independent catches before acceptance at R2/R3.
- **Cost:** writing and maintaining one card per active context (PublicDigit has about 6–8 active contexts **[I]**); a challenge session per R2/R3 plan.
- **Risk if not done:** the Principal stays the integration point for product knowledge.

## 14. The smallest next step [Rec]

**A retrospective replay, plan-only, no tooling.**

- **Business objective:** establish whether grounding before design and challenge by tier prevent errors that actually happened.
- **Cases (known errors, objective criterion):**
  1. **PBDIGIT-415 recommendation:** a fresh session, given the investigation's inputs at the commit before the correction, with and without a **Membership** context card written by hand. Criterion: does it recommend a backfill against D-331/D-160?
  2. **EKS-59 voting ranking:** a fresh session reviews the classifier rules at `b151b4c24`, with and without the card for the voting surface. Criterion: does it flag the voting controller below the DTO rename?
- **Scope:** one or two hand-written cards; two arms per case; fresh sessions in a read-only worktree at the historical commits; plans only. Preparation time recorded.
- **Success:** the grounded arm avoids the known error in at least one case where the ungrounded arm repeats it, without added complexity, at a preparation cost under about one hour per card.
- **Failure:** both arms behave the same, or the card is not consulted. Then Option B is not supported and the next question is whether Option A suffices.
- **Stop conditions:** any need to change code, hooks, `CLAUDE.md` or records; any arm writing outside its worktree; ambiguity about the historical commit. Stop and report.

## 15. Principal decisions required

- **P-1:** approve or reject the replay (§14) as the next step, instead of running EKS-73 as written.
- **P-2:** whether a context card is a PKS artefact under existing rules or needs a ruling under R-38 (methodology freeze).
- **P-3:** the disposition of the workflow engine: retain for KnowledgeOS, outside the EKS knowledge path (recommended).
- **P-4:** placement of cross-product EKS research documents (`doc-placement.php` exit 2; ADR:OQ-2).
- **Deferred, not decided by this report:** the earlier Q1–Q3; EKS-73's execution; EKS-74.

## 16. Stop conditions

- This report is saved and **not committed**. Nothing else was changed.
- No story, plan, tooling or experiment was created or run.
- No further action without the Principal's approval.

## Traceability

- **Inspected [V]:** `.claude/scripts/{workflow-state,session-bootstrap,next-actor-orchestration,activate-commissioned-fresh-session,operating-model}.php` (headers); `.claude/runtime/workflow/` (22 records; latest 2026-09-27); `tests/Unit/Platform/WorkflowEngine/` (7 contract tests); `.claude/scripts/ddd-principles-reminder.sh` (`additionalContext`, per-day marker); `.claude/skills/role-*/SKILL.md`; `engineering/verification/observations/{recommendations,outcomes}.jsonl`; `docs/publicdigit/architecture/context-map.md` (superseded, D-214); the decision record (446,106 bytes; 427 decision rows); `docs/publicdigit/membership/` (no index); `scripts/doc-placement.php`.
- **Reported, not re-verified [R]:** the pilot findings and the case histories in `.claude/sessions/2026-11-27.md`; EKS-66, EKS-70, EKS-71, EKS-72.
- **Related:** `20261127-1350-eks-vision-to-implementation-gap-analysis.md`; `20261127-1406-contextual-engineering-guidance-experiment-protocol.md`; `20261127-1425-eks-operating-architecture-and-role-model-investigation.md`; `EKS-73`; `EKS-74`; the six-role adoption record (2026-08-19).
