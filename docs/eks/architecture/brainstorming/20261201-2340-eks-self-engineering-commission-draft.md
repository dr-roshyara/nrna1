# EKS self-engineering commission (DRAFT for a Principal decision)

| Field | Value |
|---|---|
| **Kind** | Preparation only. **It decides nothing, activates nothing and changes no mechanism.** |
| **Commission** | The Principal DDD Architect's "Define the EKS Self-Engineering Commission" (2026-12-01), relayed by the Principal |
| **Author** | The EKS session. **Not independent:** it wrote EKS-121, registered lane S-GE-1, and authored EKS-119/120, which this draft's verification rules would govern. §7 should be checked by someone other than the author before acceptance |
| **Inputs** | GE-1 review `docs/eks/evaluation/20261201-2306-eks-self-engineering-ge1-governance-review.md` (`ff8059e57`); EKS-121; the 2026-11-27 role-model investigation; EKS-119/120 records; `.claude/agents/kos-*.md`; `.claude/CLAUDE.md` (risk tier, briefing, EP-01) |
| **Placement** | **PENDING** (`doc-placement.php --scope=cross-product --maturity=research --domain=eks`: unruled, ADR:OQ-2). Placed beside the EKS-99 decision documents |
| **Labels** | [V] verified · [D] documented assertion · [I] interpretation · [H] hypothesis · [U] unknown |

## 1. Executive recommendation
Treat EKS self-engineering as **its own activity, run through the process that already works**, with four clarifications:
1. **One commission per task**, naming the stage being authorised.
2. **Fixed approval words.**
3. **A risk-based trigger for independent verification.**
4. **Honest wording for what the lane mechanism can and cannot prove.**

No new role, agent, register, subsystem or mandatory review gate. Lanes stay available, but **optional**.

## 2. Problem statement (evidence)
- [V] The informal process produced reviewed, accepted improvements: EKS-119 (two independent reviews, Principal acceptance) and EKS-120 (accepted).
- [V] EKS-120's authority came from an interpreted phrase ("work for eks-120"), and it was accepted without independent review (GE-1 V-12).
- [V] The five mandates and the role skills are bound to the KnowledgeOS theory lane (GE-1 V-10). GE-1 could not follow its own skill.
- [V] **The Verification Auditor cannot audit today's EKS code.** Its fixed reading limits are `engineering/architecture/reference/` and `scripts/lib/EngineeringKnowledge/`, the PHP code, with no commit since 2026-09-30. Today's EKS mechanisms are elsewhere: `scripts/knowledgeos/governance/engineering_path/eks_path.py` and `.claude/scripts/*` (`.claude/agents/kos-verification-auditor.md`).
- [V] Lane identity is self-declared; writer fields are declarations; `--scope` is opt-in; lane records are local (GE-1 V-2…V-5).
- [U] Whether formal lanes add value over the informal process. One successful lane run (GE-1) is not a comparison.

## 3. Purpose and boundary
- **Purpose:** keep EKS's own mechanisms working and fit for developers. These are the hooks, briefing, risk classifier, observers, the lane mechanism and the EKS records. EKS sessions examine them critically, find defects with evidence, and repair them under authority.
- **May investigate:** EKS code, hooks, configuration, EKS records and evaluation documents, observation records, git history.
- **May propose:** findings, backlog items, decision briefs.
- **May prepare:** backlog items, design notes, plans. Status is always "prepared, not authorised".
- **Needs separate implementation authority:** any change to code, hooks, settings, rules, CLAUDE.md, or other sessions' worktrees.
- **Needs Principal acceptance:** every implemented change, and every change to what counts as authority.
- **Out of scope:**
  - PKS content and product decisions (PublicDigit lane);
  - the KnowledgeOS theory corpus (Professor's lane);
  - KnowledgeOS methodology (frozen);
  - redesign of CAP-01 or the role model.

## 4. Minimum operating model
- **Commission:** a Principal act per task. It states the task, the **stage** authorised (§6), and the write scope (named paths, or "none"). One line suffices.
- **Session:** any EKS session may carry out a commission. **A lane is optional.** Use one only when a role identity must persist across sessions or be checkable by a later session.
- **Records:**
  - the backlog item carries the status and its superseded history;
  - reviews are saved verbatim with a sha256;
  - the session log is updated.
  These already exist.

## 5. Reuse of existing roles and capabilities

| Concept | Meaning here | Reuse |
|---|---|---|
| Role | a stance (governance, verification, implementation) | taken from the mandates as **method**, not as their theory-lane duties |
| Capability | what a session can technically do | unchanged; capability is not authority (protocol v1.1 F1) |
| Commission | the Principal's act for one task and stage | §4 |
| Authority | the commission plus the cited act | unchanged: the Principal only |
| Lane | a registered, scoped role identity (AST-015/017) | optional; always with `--scope` (§8) |
| Verification | an independent check by a non-author | §7 |
| Acceptance | the Principal's act | unchanged |

## 6. Stage flow and approval words

| Stage | Who | Needs | Produces | Approval words |
|---|---|---|---|---|
| 1 Investigate | EKS session | a question, or the Principal's "investigate …" | evidence | — |
| 2 Assess findings | EKS session | stage 1 | labelled findings | — |
| 3 Recommend | EKS session | stage 2 | recommendation, or backlog item "prepared, not authorised" | — |
| 4 Prepare | EKS session | "prepare X" | design note / plan, with risk tier | "prepare X" |
| 5 Implement | EKS session | "implement X" (+ plan approval at R2/R3) | test-first change | **"implement X"** |
| 6 Verify | a non-author (§7) | the trigger in §7 | report, verbatim + sha256 | "review X" |
| 7 Accept | the Principal | stages 5–6 | status ACCEPTED | **"X accepted"** |

**Rule for ambiguous words:** words that do not name a stage (e.g. "work for X", "go on X") are **asked back** ("implement X, or prepare it?"), never interpreted. EKS-120 would have been asked.

## 7. Independent verification principles
**Triggers.** The risk tier comes from `npm run engineering-path:classify`.
- **R2/R3:** a review is required before acceptance.
- **R1:** a review is required if **any** of these hold:
  - (a) the change alters what EKS treats as authority, identity or scope (bootstrap, workflow-state, approval rules);
  - (b) the author also authored, authorised or registered the thing that would judge it;
  - (c) the change runs in **every** session's start or commit path (SessionStart, git hooks);
  - (d) the Principal asks.
- **R0:** none.

Under (c), EKS-120 would have required a review. Without (c), it would not. **The Principal chooses whether (c) belongs** (D-SE-3).

**Mechanism.**
- A fresh, read-only reviewer, with a written commission that lists the files it may open. Its report is saved verbatim with a sha256 (the EKS-119 practice).
- **No governed lane is needed** for a single review.
- The `kos-verification-auditor` agent is **not reusable as it stands** (§2). Using it for EKS would first need a change to its reading limits, which is a separate decision.

**Honest independence statement**, in every review record:
- the reviewer did not author the change;
- it runs on the same model family;
- it was launched by [the author's session / the Principal];
- what it was **not** allowed to read.

## 8. Treatment of the demonstrated governance weaknesses

| Demonstrated problem [V] | Proportionate remedy (proposed) | Code change? |
|---|---|---|
| Self-declared process label | State it as a known limit in every lane commission. Protection is scope plus cited act. No authentication design | no |
| `recordedBy` is a declaration | Write the true recorder into the act text (e.g. "recorded by the EKS session on the Principal's act <ref>") | no |
| `--scope` is opt-in | **Operating contract:** every lane commission and bootstrap call passes `--scope`. Making a missing scope "not authorised" is a deferred code candidate (GE-1 Q2) | later, separate item |
| Lane records are local | Investigate the minimum audit need (GE-1 Q4): e.g. commit the `fold` output into the act's carrier document at registration and closure | no (to investigate) |
| Stage words blur | §6 approval words | no |

## 9. What stays unchanged
- The Principal as the only decision-maker.
- EP-01/EP-02/EP-03 and the risk tiers.
- The bootstrap and workflow-state code.
- The role skills and mandates (still authoritative for the theory lane).
- Status lines with superseded history; reviews saved verbatim with a sha256.
- The one-lane-first approach of EKS-121.

## 10. Principal decisions required
- **D-SE-1:** accept, revise or reject this commission as the definition of EKS self-engineering.
- **D-SE-2:** adopt the §6 approval words, including "ambiguous words are asked back".
- **D-SE-3:** adopt the §7 review triggers. Include trigger (c), "runs in every session's start or commit path"?
- **D-SE-4:** lanes optional for EKS work (§4)? Or required for any role-labelled work?
- **D-SE-5:** independent check of this draft's §7 before acceptance, by a non-author (recommended, since the author is conflicted).
- Pending from GE-1, unchanged here: Q2 (missing scope, code), Q3 (Verification Auditor; note §2: it would need a reading-limit change for EKS work), Q4 (lane records in git), Q5 (close GE-1).
