# EKS self-engineering commission

| Field | Value |
|---|---|
| **Status** | **ACCEPTED BY THE PRINCIPAL (2026-12-01): D-SE-1…D-SE-4**, with §7 as corrected (revision 3). Record: `docs/eks/evaluation/20261201-eks-self-engineering-commission-principal-decisions.md`. The commission governs **how** EKS self-engineering is commissioned, verified and accepted; it implements no mechanism and changes no code. *Superseded:* DRAFT for a Principal decision |
| **Kind** | Operating commission (written as preparation; now accepted). It activates nothing and changes no mechanism. |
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
*Revision 3 (2026-12-01): the focused re-check's fixes 1–4 and the §7.5 "verbatim" correction, applied on the Principal's act. Revision 2 (2026-12-01), after the independent review `docs/eks/evaluation/20261201-eks-self-engineering-commission-s7-independent-review.md` (ACCEPT WITH CHANGES; D1–D4) and the Principal's decisions Q1–Q4 (§7.7).*

**7.1 Triggers.** The risk tier comes from `npm run engineering-path:classify`. The tier sets the **minimum**; triggers add review on top.
- **R2/R3:** a review is required before acceptance. **Exception (Q4):** the Principal may waive the review for one **specific, trivial R2** change, by an explicit act recorded with the change or its governance record. There is no blanket, automatic or implicit waiver, and no waiver at the developer's discretion.
- **R1:** a review is required if **any** of (a)–(d) holds.
- **R0:** none for ordinary documents. **Exception (Q2):** a review is required if (a), (b) or (d) holds. These cover documents that change authority, identity, scope, review rules or how a change is judged.

**7.2 The triggers**
- **(a) Authority, identity or scope:** the change alters what EKS treats as authority, identity or scope. Examples: the bootstrap, workflow-state, approval words, lane or grant rules.
- **(b) Author conflict (D3; re-check fix 3):** the **same session** that authored this change also authored or recorded a judging mechanism **specific to this change**:
  - its reviewer's commission;
  - the lane registration or grant under which it is assessed;
  - a change, made in the same change set, to the review rules, a reviewer's definition (e.g. an agent file), or the risk classifier or its rules.

  "Author" means the session instance that wrote the change, not a role. The **general** review rules (this §7) and the classifier as they stand do **not** count. The change's own tests are **evidence, not the judge**, and do not trigger (b). Authorisation is not a trigger, because only the Principal authorises.
- **(c) Automatically run hooks (Q1, D1; re-check fixes 1–2):** the change alters what an automatically run hook **blocks, writes or injects into context**.
  - "Hook" means any hook wired in `.claude/settings.json`, `.claude/settings.local.json` (any event type) or `.husky/`, and the scripts it calls.
  - "Injects" means content **beyond the hook's own fixed message**: file contents, pointers, data. Changing only a hook's fixed advisory or message text is not covered, even where that text reaches the session through `additionalContext`.
  - (c) does not extend to other automatically run processes.
- **(d) The Principal asks.**

**7.3 Mechanism**
- A fresh, read-only reviewer, with a written commission that lists the files it may open.
- **No governed lane is needed** for a single review.
- **Rounds:** one review plus at most one focused re-check. More rounds only if the Principal explicitly authorises them.
- **Every reviewer launch for the same scope is counted and disclosed** with its outcome (delivered, stopped, failed), including launches stopped before they returned anything (re-check fix 4). A stopped launch is not a delivered review, but it is never left out.
- The `kos-verification-auditor` agent is **not reusable as it stands** (§2). Using it for EKS would first need a change to its reading limits, which is a separate decision.

**7.4 Commission when the author is conflicted (Q3).**
- When (b) holds, or the author is otherwise conflicted, the commission comes from the Principal, or from text the Principal explicitly adopts verbatim.
- The executing session may add logistics (paths, exclusions, run instructions), but it must:
  - list every addition;
  - keep the additions distinct from the Principal's text;
  - never describe a commission with additions as "unchanged";
  - tell the reviewer how it was launched and its material limitations.

**7.5 Review record (D4).** A companion record beside the verbatim report states, where applicable:
- the commission text **verbatim**, separated from logistical additions (§7.4);
- the exact checksum command, the checksum, and the bytes or file it covers;
- tool access: **enforced**, or **by instruction only** (never claim enforcement that did not exist);
- the number of reviews and focused re-checks delivered, and every stopped or failed launch (§7.3);
- the reviewer and how it was launched;
- the material independence limits (§7.6).

**7.6 Honest independence statement**, in every review record:
- the reviewer did not author the change;
- it runs on the same model family (where it is an AI);
- who launched it, and who wrote its commission;
- what it was **not** allowed to read;
- what a checksum proves: that the text is unchanged since saving, not that it is the reviewer's original output or the only review run.

An **AI review never satisfies a requirement for human approval** (e.g. R3). Acceptance remains the Principal's alone.

**7.7 Traceability**

| Finding / decision | Source | Where in §7 |
|---|---|---|
| D1: (c) covers the wrong hooks | review §4, §7 | 7.2 (c) |
| D2: R0 exempts authority documents | review §2, §7 | 7.1 R0 exception |
| D3: (b) undefined; "authorised" inapplicable | review §3, §7 | 7.2 (b) |
| D4: record lacks commission text, checksum command, enforcement, counts, round limit | review §6, §7 | 7.3 rounds; 7.5; 7.6 |
| Review rec. 5: AI review is not human approval | review §8 | 7.6, last paragraph |
| Q1: adopt corrected (c) | Principal, 2026-12-01 | 7.2 (c) |
| Q2: (a), (b), (d) apply at R0 | Principal, 2026-12-01 | 7.1 R0; 7.2 (b) |
| Q3: Principal-originated commission when conflicted; additions disclosed | Principal, 2026-12-01 | 7.4; 7.5 first item |
| Q4: case-specific waiver for trivial R2 only | Principal, 2026-12-01 | 7.1 R2/R3 |

| Re-check fix 1: "injects" vs fixed message text | focused re-check §7 item 1 | 7.2 (c) |
| Re-check fix 2: `settings.local.json` | focused re-check §7 item 2 | 7.2 (c) |
| Re-check fix 3: (b) limited to change-specific judging mechanisms; "author" defined | focused re-check §7 item 3 | 7.2 (b) |
| Re-check fix 4: every launch counted and disclosed | focused re-check §7 item 4 | 7.3; 7.5 |
| §7.5 "verbatim" | focused re-check §8 | 7.5 |

*Sources:* Q1–Q4 and the closure act are recorded verbatim in `docs/eks/evaluation/20261201-eks-self-engineering-commission-principal-decisions.md`. The focused re-check is `docs/eks/evaluation/20261201-eks-self-engineering-commission-s7-focused-recheck.md` (ACCEPT WITH CHANGES), with its record. Fixes 1–4 were applied as revision 3 on the Principal's act, with no further review round. Review history for §7: 1 review and 1 focused re-check delivered; 1 launch stopped; access read-only by instruction only.

*Superseded (revision 2):* (b) "the author of the change also authored or recorded … the review rule that applies to it; the reviewer's definition … or commission; the risk classifier or its rules; the lane act that judges the change"; (c) hooks "wired in `.claude/settings.json` (SessionStart, PreToolUse, PostToolUse, Stop, SessionEnd) or `.husky/`", excluding "changes that only alter advisory or message text".

*Superseded (revision 1):* R2/R3 review; R1 if (a) authority, identity or scope, (b) "the author also authored, authorised or registered the thing that would judge it", (c) "runs in every session's start or commit path", or (d) the Principal asks; R0 none.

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

## 10. Principal decisions
**Decided 2026-12-01:** D-SE-1, D-SE-2, D-SE-3 (§7 revision 3) and D-SE-4 (lanes optional) **accepted**; GE-1 Q5 close. GE-1 Q2–Q4 stay open. The list below is the original question list, kept as history.
- **D-SE-1:** accept, revise or reject this commission as the definition of EKS self-engineering.
- **D-SE-2:** adopt the §6 approval words, including "ambiguous words are asked back".
- **D-SE-3:** adopt §7 as a whole. *(Its trigger wording is settled by Q1–Q4; see §7.7. The open question is the adoption of the commission.)*
- **D-SE-4:** lanes optional for EKS work (§4)? Or required for any role-labelled work?
- **D-SE-5:** ~~independent check of §7 before acceptance~~ **done:** ACCEPT WITH CHANGES, incorporated in revision 2. Open: a focused re-check of revised §7, which its own §7.1 (R0 with (a)/(b)) and §7.3 (one re-check) allow, only if the Principal commissions it.
- Pending from GE-1, unchanged here: Q2 (missing scope, code), Q3 (Verification Auditor; note §2: it would need a reading-limit change for EKS work), Q4 (lane records in git), Q5 (close GE-1).
