# EKS operating architecture and role-model investigation

| Field | Value |
|---|---|
| **Kind** | Read-only architectural investigation. **It decides nothing.** No code, configuration, role definition, backlog or standard was changed |
| **Commission** | The Principal DDD Architect's prompt *"EKS Operating Architecture and Five-Role Gap Investigation"* (2026-11-27), accepted by the Principal |
| **Author** | Claude Code (Opus 5.5). It wrote much of the EKS work reviewed here, so it is **not independent** |
| **Placement** | **PENDING.** `php scripts/doc-placement.php --scope=cross-product --maturity=research` → exit 2 (rule `cross-product-research`, ref ADR:OQ-2). Placed beside the related EKS reviews (gap analysis, EKS-73 protocol), which carry the same PENDING mark; **escalated to the Principal** |
| **Method** | Read: the four role skills, the five mandate headers, the roles table (`IMPLEMENTATION-STRATEGY-PROPOSED.md` §0), the role-status table (`GOVERNANCE-ENGINEER-STATE.md`), the six-role adoption record, `.claude/settings.json`, the hook scripts, the runtime marker files, the git history. **No role or hook was executed; no execution evidence is claimed** |

## Disagreements with the commission (stated first)

1. **Its premise is not supported by the repository.** There is no set of five roles developed within EKS for product engineering.
   - The only group of exactly five is the five role mandates in `docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/MANDATE-*.md`.
   - Those mandates govern the KnowledgeOS research lane (theory, kernel, audit of the EKS code), not PublicDigit changes.
   - So they do not "fail to activate" in product work: they were never meant for it. **The Principal is asked to confirm which five roles were meant** (Q1); none is guessed here.
2. **EKS-73 should not be dropped.** It tests the model that actually runs PublicDigit work today. Pausing it until the operating model is decided (§13) is accepted.

## 1. Executive conclusion

- **The role models exist on paper and as tooling, but none is part of PublicDigit engineering.**
- **Product work actually runs on:**
  - the Principal as the only decision-maker;
  - the external Principal DDD Architect (ChatGPT), through letters the Principal pastes in;
  - one Claude Code session doing architecture, implementation and verification, with occasional fresh-session reviewers.
- **This informal model works:** both pilots (PBDIGIT-396 F-2, PBDIGIT-384) found the real problem before "done".
- **The real knowledge delivery is narrower than the documents suggest:** `CLAUDE.md`, three edit-time hooks that reach the agent, and the fitness tests.

## 2. The intended operating vision (from the repository)

- The Principal's vision: PKS is built as the product is built; EKS and PKS together guide the agent.
- Two operating models are recorded:
  - **The adopted six-role model** (`docs/knowledgeos/reviews/2026-08-19-six-role-operating-model-adoption.md`): Governance, Architecture, Implementation, Verification, Knowledge, Communication Engineer. The record states that a role is not a bounded context, a capability or an agent.
  - **The research lane's seven roles** (`docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/IMPLEMENTATION-STRATEGY-PROPOSED.md` §0): Principal, Governance Engineer, Professor, Independent Reviewers, Verification Auditor, Lead DDD Architect, Implementation Engineer; five of them have mandates.
- **Neither describes how a PublicDigit change moves from task to commit.** That is done by EP-01/02/03 and the Operating Loop in `.claude/CLAUDE.md`.

## 3. The actual EKS/PKS architecture

| Part | State (verified by inspection) |
|---|---|
| `CLAUDE.md` files (auto-loaded) | **Working.** Process, layer rules, DDD rules |
| Edit-time hooks returning `additionalContext`: `.claude/scripts/ddd-principles-reminder.sh`, `discipline-gate-reminder.sh`, `context-route-reminder.sh` | **Working pattern.** Path-triggered, point to the rule instead of restating it, reach the model |
| Blocking guards (`project-knowledge-guard.sh` exit 2; `engineering-placement-guard.sh`) | Working: the error message reaches the model |
| Fitness tests, ratchets, `deptrac` | Working; the strongest part |
| Engineering-path classifier (Python, `scripts/knowledgeos/governance/engineering_path/`) | Product-independent (tests pass outside the repository); runs only when called |
| SessionStart injection (`inject-context.sh`) | About 936 KB, of which 2 KB arrives |
| LCOM4 and the observation pipeline | Computed on commit; not stored or delivered (`EKS-74`) |
| Six-role orchestration (`.claude/scripts/workflow-state.php`, `session-bootstrap.php`, `next-actor-orchestration.php`, `operating-model.php`, `activate-commissioned-fresh-session.php`) | About 3,000 lines of PHP, last changed 2026-08-14 … 08-24. **No hook, git hook or npm script calls them** |

## 4. The five mandated roles

| Role | Scope (its mandate) | How it starts | Status (`GOVERNANCE-ENGINEER-STATE.md`) |
|---|---|---|---|
| Governance Engineer | the KnowledgeOS theory lane's rules and records | skill `/role-governance-engineer`, user-invoked only | active in the research lane |
| Professor (mandate: strategic design) | theory and KnowledgeOS strategic design | prompted directly; no skill | active, research only |
| Lead DDD Architect | DDD review of the settled theory; tactical design only after stage 1 | `/role-lead-ddd-architect`, user-invoked only | part 1 done; the rest not authorised |
| Verification Auditor | audits the EKS code against the KnowledgeOS design | `/role-verification-auditor` + agent `kos-verification-auditor` | idle |
| Implementation Engineer | builds the KnowledgeOS kernel | `/role-implementation-engineer` | **inactive:** no stage-1 decision; the skill stops by itself |

- **All four skills set `disable-model-invocation: true`:** they start only when the Principal types them, and each first checks the KnowledgeOS decision records.
- **Every input path is a KnowledgeOS path;** none reads PKS or PublicDigit sources.
- **They are not reusable by another project** (bound to the lane's own files), which conflicts with the requirement that EKS be usable for any project.

## 5. Activation and execution evidence

- **No automatic activation exists for any role in any of the three models.** `.claude/settings.json` has 15 hook entries; none starts a role.
- **The six-role orchestration has no trace in recent work:** no commit subject since 2026-10-01 mentions it, while there are 452 PBDIGIT commits since 2026-11-01. *Inference:* nobody runs it by hand either (a negative cannot be proven from history alone).
- **A verified defect in the working hooks:** the "remind once" marker is per day, not per session (`.claude/runtime/<date>-discipline-reminded.flag`, `<date>-ddd-principles-reminded.flag`). With concurrent sessions, only the first session of the day is reminded. Whether a reminder was actually missed is not shown.

## 6. Coordination and the operating model

- **In practice the roles are responsibilities inside one session:** the EP-03 readiness review covers business, DDD, architecture, TDD, impact and verification; the external reviewer and fresh-session reviewers add independence.
- **Coordination runs through the Principal's pasted letters.** That carries the reasoning but is slow: about 15 review rounds for the EKS work of 2026-11-27.
- **Five or six separate agents would add hand-offs** to what is essentially one agent plus the Principal.
- **Simplest adequate model:** roles as named responsibilities inside the EP-01 plan, plus an independent reviewer when the risk tier calls for one. This is what happens now, unnamed.

## 7. The knowledge-to-engineering pathway

| Step | Status |
|---|---|
| Business objective → task | Works (the Principal) |
| Product knowledge (PKS) | **Gap:** rediscovered per task; the injection does not deliver it |
| Engineering knowledge (EKS) | Partly works: `CLAUDE.md` plus the three hooks; once per day, at edit time (after design) |
| Role activation | **Not wired** in any model |
| Reasoning → plan | Works (agent plus the Principal's letters) |
| Implementation → verification | Works (test-first, fitness tests) |
| Outcome → learning | **Barely used:** 1 outcome, 1 assessment recorded |

## 8. Gaps

**A. Confirmed**

| ID | Gap | Kind | Principal approval needed? |
|---|---|---|---|
| G-1 | No role model is connected to PublicDigit engineering; the mandated roles are scoped to KnowledgeOS | architecture / workflow | yes: decide the model |
| G-2 | The role skills are not product-independent | architecture | yes |
| G-3 | About 3,000 lines of six-role orchestration have no caller | integration | yes: keep, connect or retire |
| G-4 | The SessionStart injection loses about 99.8 % of its content | delivery | yes |
| G-5 | LCOM4 is not stored or delivered (`EKS-74`) | delivery | yes (deferred) |
| G-6 | Reminder markers are per day, not per session | integration (small) | yes |

**B. Probable**
- **G-7:** engineering knowledge arrives at edit time, not design time (the hooks fire on `Write`/`Edit`, after the plan).

**C. Unverified**
- **G-8:** whether a recorded "EKS … retired" ruling exists (open in `GOVERNANCE-ENGINEER-STATE.md`; original not located).
- **G-9:** whether anyone runs the six-role scripts by hand.

**D. Non-gaps**
- The process discipline in `CLAUDE.md`; the fitness tests; the test-first pilots; the classifier's product independence; the path-triggered hook pattern itself.

## 9. Reassessment of previous findings

- **Corrected:** the gap analysis (`20261127-1350-…`) and the validation review said `CLAUDE.md` is the only working pathway. Three `additionalContext` hooks already deliver EKS pointers. For `EKS-74` this means an existing delivery pattern can be reused (ES-005.4); nothing new needs building.
- **Still valid:** the injection, the LCOM4 trace, the PKS/EKS ownership split.
- **Overstated:** "the reasoning layer is missing". It exists, informally, in the Principal's letters and the agent's work.

## 10. EKS-73

- **Incomplete for the operating-model question** (it does not test roles).
- **Still suitable, with revisions, for the model that actually operates:**
  - arms A, B, C still separate the effect of PKS from EKS;
  - the plan template should cover the responsibilities the roles describe (business, DDD, governance, verification), so the plans show whether they were exercised;
  - the contamination concern about S-3 stands: before running, compare which S-3 design decisions are already written in `docs/publicdigit/architecture/reviews/2026-11-10-organisation-people-register-strategic-and-tactical-design.md`.
- **Run it only after G-1 is decided.**

## 11. Business impact

- **Time:** the Principal rebuilds context in letters; each agent rediscovers PKS.
- **Maintenance:** about 3,000 lines of role machinery with no observed benefit.
- **Risk:** citing the role vocabulary as the operating model when it does not run overstates the control actually in place.
- **Delivery is not blocked:** product work proceeds well under the informal model.

## 12. The smallest adequate response

1. **A decision, not a build:** name the operating model for product engineering. Recommended: roles as responsibilities inside one EP-01 session, plus independent review by risk tier, plus the Principal as the only decision-maker.
2. **Then decide the unused six-role orchestration:** keep it for KnowledgeOS, or retire it. Do not connect it to product work without evidence of need.
3. **Then EKS-73, revised as in §10.**
4. **Small integration fixes later, each test-first with its own go:** G-6 (per-session markers); G-5 (LCOM4, reusing the existing hook pattern).
5. **Not needed:** no dispatcher, multi-agent framework, context assembler or new standard.

## 13. Proposed next step (needs the Principal's approval)

- **Q1:** Which five roles were meant: the five mandates, the six-role model, or another set?
- **Q2:** Should product engineering use the model in §12, step 1?
- **Q3:** Should EKS-73 stay paused until Q2 is answered, then proceed with the §10 revisions?
- **Q4 (placement):** where cross-product EKS research documents belong (`doc-placement.php` exit 2, ADR:OQ-2).

## 14. Stop conditions

- Nothing implemented. If Q1 names a role set not found here, search again before drawing any conclusion.

## Traceability

- **Sources:** `.claude/skills/role-*/SKILL.md`; `docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/MANDATE-*.md`, `IMPLEMENTATION-STRATEGY-PROPOSED.md` §0, `GOVERNANCE-ENGINEER-STATE.md`; `docs/knowledgeos/reviews/2026-08-19-six-role-operating-model-adoption.md`; `docs/knowledgeos/governance/SESSION-COMPLETION-HANDOFF-PROTOCOL.md` §3; `.claude/settings.json`; `.claude/scripts/*`; `.claude/runtime/`; git history.
- **Related:** `20261127-1350-eks-vision-to-implementation-gap-analysis.md`; `20261127-1406-contextual-engineering-guidance-experiment-protocol.md`; `EKS-73`, `EKS-74`.
- **Inferences:** G-7, G-9; that the informal model is the effective one (from two pilots).
