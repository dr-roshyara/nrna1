# EKS-118 — Is EKS helping PublicDigit? Decision pack (read-only preparation)

**Prepared by:** the EKS session (curator and slice 1–2 implementer; an interested party), 2026-12-09, under the Principal Reviewer's commission "Pause G-3 expansion and prepare a PublicDigit value-validation pilot", relayed by the Principal with "If you agree follow it". **Read-only:** no code, package, plan or product change. **Labels:** [V] verified here (method given) · [R] reported elsewhere · [I] interpretation · [H] hypothesis · [Rec] recommendation · [D] decision required.

## 1. Verified usage (27 Nov – 8 Dec 2026)

Source: `engineering/verification/observations/briefing.jsonl` (local, git-ignored), all 33 `prepared` lines read individually; plans by `git grep "^Engineering briefing:" docs/plans .claude/plans`.

| Measure | Result | Note |
|---|---|---|
| Briefings prepared [V] | 33 (33 `prepared`, 0 `output_failed`) | |
| Briefings / refusals [V] | 20 / 13 | refusals: 7 `MISSING_PACKAGE`, 5 `UNRESOLVED_PATH`, 1 `NOTHING_SUPPLIED` |
| `MISSING_PACKAGE` [V] | all 7 on **Organisation** paths, 28 Nov – 3 Dec | only the Membership draft was supplied then; the Organisation package was first used on 5 Dec |
| `UNRESOLVED_PATH` [V] | 5: Election, Organisation and legacy `app/Services`/`app/Models` paths | paths outside any mapped context, or before Organisation was mapped |
| Membership briefings [V] | 13, all from the **non-authoritative** pilot draft | |
| Organisation briefings [V] | 7 = **4 development** (5–8 Dec, with task text and `app/` paths) + **3 my slice 1–2 tests** (8 Dec 23:29–23:45 UTC, empty task, no paths) | my earlier count did not separate these |
| Plans recording a delivered briefing [V] | **8**: 6 from the Membership draft, 2 from the Organisation package | my earlier "about 4" was wrong |
| Agent use observed [V] | none — every record says `agent_use: "not observed"` | by design; the log cannot observe use |
| PBDIGIT commits [V] | 375 subjects with a PBDIGIT id, 27 Nov – 8 Dec | **not** a productivity denominator |

**Finding (wording per the Principal Reviewer):** EKS has **not demonstrated material contribution** to PublicDigit development. `agent_use: "not observed"` cannot prove that no agent read a briefing, and one plan is strong evidence for one task, not for all.

**The strongest evidence is in Session A's own plan** [V]: `docs/plans/20261208-0707-s5-steps6-8-guards-recovery-faults-plan.md` l.17: *"The briefing supplies 30 critical Organisation items; none is an S-5 Steps 6–8 decision, and the governing records above decide every design answer."* The latest real briefing was prepared, delivered, copied into the plan, **and of no use to the task**, because the package does not hold the task's decisions.

Ladder (commission §2) [V/I]: prepared 33 → delivered 20 → in the agent's working context: 8 (recorded in plans) → knowledge demonstrably used: **0 demonstrated** (the one explicit statement says none applied) → outcome influenced: **not demonstrated**.

[I] The bottleneck is **package scope (PKS)**, not selection (EKS): the same finding as E-6 (15 of 29 needs absent from the package [R]). No G-3 selection work can fix it.

## 2. Slice 2 and G-3 disposition [Rec] [D]

- **Accept slice 2 (`6ade0980a` + correction `efaf07ae5`) as a diagnostic foundation only**: independent review ACCEPT WITH CONDITIONS; correction VERIFIED WITH FINDINGS; 821 tests [V by both reviews]. Acceptance does not approve the wider G-3 programme.
- **Known limitations, recorded, not fixed:** N-1 (an unreadable directory inside a dependency is skipped silently; harmless today because dependency identity is never complete); execution always `NOT_REPRODUCIBLE`; **package drift unusable as content-drift evidence** (file-level; `none` unreachable; `reviewed_at_commit` means something else to PKS). No drift warning without separate approval.
- **Pause G-3:** no slice 3, ranking, attestation, classification, lock or PKS-identity work.

## 3. Candidate real task [V] — and one disagreement

Session A's sequence (D-442, charter in `.claude/CONTEXT-publicdigit.md`): **S-5 to completion (PBDIGIT-433) → MEM-12 → S-7 Newsletter → Forum → Phase 5.** Current state [V, CONTEXT-publicdigit 2026-12-09]: **S-5 Step 8 CLOSED (D-529); Step 9 not authorised; next: the Principal's GO for Step 9.**

| Candidate | Context | Status | Package |
|---|---|---|---|
| **S-5 Step 9** (PBDIGIT-433) | Organisation | next in sequence; awaiting the Principal's GO | reviewed package exists (40 items), but it held **none** of Steps 6–8's decisions |
| **MEM-12** (standing read side) | Membership | after S-5 | only the non-authoritative draft |

**Disagreement with the commission's "Membership is preferred":** [I] the next real task is S-5 Step 9 in **Organisation**; MEM-12 follows only after S-5 completes. Choosing Membership means waiting for S-5 *and* for a new package. Either way the pilot needs **PKS curation of the task's own decisions**, because the evidence above shows that an existing package without them gives nothing. [Rec] Pilot on **whichever task comes next when the package is ready**: S-5 Step 9 if PKS can extend the Organisation package with the S-5 decisions before Step 9's GO; otherwise MEM-12 with a new Membership package. [D] the Principal chooses.

Constraint [V]: Session A's charter excludes EKS work. The pilot may ask Session A only what EKS-85 already asks (obtain the briefing, copy its record into the plan) plus one line per plan on which items it used. All measurement is done by a separate reviewer, not Session A.

## 4. PKS curation request (draft — for the PKS curator, under its own authorisation)

- **Scope:** the bounded context of the chosen task (Organisation for S-5 Step 9, or Membership for MEM-12), limited to the decisions, rules and constraints **that task's governing records cite**.
- **Sources:** the task's approved plan, the decision rows and accepted ADRs **that its governing records actually cite**, each verified for current authority (no decision-ID range is assumed to be in scope).
- **Authority:** each item carries its source's own authority; discovery notes, proposals, drafts and unapproved recommendations are excluded, never upgraded.
- **Gaps and conflicts:** listed as gaps/conflicts, never filled; superseded rows marked with their successor.
- **Review:** one independent reviewer checks the package against the sources before use; the Principal approves its use in the pilot.
- **Not requested:** attestation, mixed-record marking or any G-3 field.

## 5. Pilot protocol (one task)

1. PKS curates and an independent reviewer reviews the package; the Principal approves package and task.
2. Session A obtains the briefing with the existing tool (whole package, unranked; **no G-3 ranking is claimed**) and records it under EKS-85, plus one line: which items it used, or "none".
3. Session A implements the task under its own authority, unchanged.
4. A separate reviewer scores the work (§6) from the plan, commits and review record.
5. The Principal receives the scorecard. `drifted` is not to be read as content change.

## 6. Scorecard and proposed acceptance criteria [D: approve before the pilot]

| Dimension | Evidence |
|---|---|
| Consumption | briefing id in the plan; items named as used |
| Knowledge use | which package items shaped a design answer (cited in the plan) |
| Gaps | needs the agent found outside the package, recorded as gaps instead of invented |
| Alignment / first-pass review | the task's own independent review verdict and findings |
| Rework / supervision | findings or Principal interventions traceable to missing or misread knowledge |
| Preparation | human time spent assembling context (the Principal's estimate) |
| Noise | delivered items not used |

**Safeguards (Principal Reviewer):** *baseline* — the task's existing governing plan and decisions are the comparison baseline; the briefing is never credited for a decision those records already settle. *Attribution* — for each useful decision, record whether it was already in the governing records, newly surfaced by the package, or not available at all. The report also states what the package added beyond the plan, what was missing, and what was wrong, stale, irrelevant or unused.

Proposed criteria (descriptive, one task, no causal claim): **(a)** the plan names at least one package item that decided a design answer **and was not already settled by the task's governing records**; **(b)** no review finding is traceable to knowledge that was in the package but not applied; **(c)** missing knowledge is recorded as gaps, not invented. If (a) fails again, [Rec] stop investing in EKS delivery until PKS can supply task-level knowledge.

Attribution (commission §8): package incomplete → PKS; package complete but not delivered → EKS; delivered but unused → agent consumption; used but implementation wrong → implementation.

## 7. Responsibilities

PKS: package content and authority · EKS: delivery with the existing tool, no new features · Session A: the product task under its own authority · separate reviewer: scoring · Principal: approvals and acceptance.

## 8. Decisions for the Principal

1. Accept slice 2 as a diagnostic foundation, with N-1 and the drift limitation recorded.
2. Pause G-3 (no slice 3).
3. Pilot task: S-5 Step 9 (Organisation) or MEM-12 (Membership).
4. Authorise the PKS curation request (§4) for that task's context.
5. Approve the scorecard criteria (§6).
6. Whether to record this pack and the two slice 2 review reports under `docs/eks/evaluation/`.

**End of decision pack**
