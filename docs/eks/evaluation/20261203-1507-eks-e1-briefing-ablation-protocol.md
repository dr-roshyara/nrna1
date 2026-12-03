# E-1 briefing ablation — revised protocol (2026-12-03)

| Field | Value |
|---|---|
| **Status** | **Protocol delivered; NOT authorised; nothing run.** Saved at the Principal's instruction "save it" (2026-12-03). |
| **Author** | the EKS gap-review session of 2026-12-03. It may run the procedure if authorised, but **may not write the gold standard, rate, or review** E-1. |
| **Revises** | §5 of `docs/eks/evaluation/20261203-1432-eks-phase0-ledger-and-e1-experiment-design.md` |
| **Inputs** | ChatGPT's review "EKS Phase 0 and E-1 proposal" (controls, gold contents, recognition vs application, interpretation, no significance claims), relayed by the Principal; GE additions G-1 … G-6 below. The companion product-scope paste stays set aside (withdrawn by the Principal earlier the same day). |
| **Lineage** | a narrowed **EKS-87** (planned controlled experiment, not authorised), using the **EKS-73** retrospective-replay method |

## GE additions to the relayed commission

| # | Gap in the relayed commission | Fix in this protocol |
|---|---|---|
| G-1 | The MEM-12 plans already exist (`189f4508c`, `30d287712`); a session would read and copy them | replay at `189f4508c^` (EKS-73 method) |
| G-2 | "Identical snapshot" needs a git work tree (the briefing CLI refuses outside one); main's HEAD moves | six throwaway detached worktrees at the pin; never committed; removed afterwards |
| G-3 | Blind rating fails: Arm B plans carry the `Engineering briefing:` line and the contribution record | a recorded redaction step before scoring |
| G-4 | "No briefing" undefined mechanically | Arm A removes all three channels: the L1 line in `.claude/CLAUDE.md`, the plan-time reminder hook, and the tool (`--disallowedTools "Bash(npm run eks:briefing*)"`) |
| G-5 | The pin carries the 2026-11-29 tool (before EKS-115/117) | overlay today's briefing scripts and their L1 lines on both arms; package stays at the pin (no later decisions leak); a declared deviation |
| G-6 | Significance at 3 vs 3 is impossible, not merely discouraged: C(6,3) = 20 splits, so perfect separation gives exact one-sided p = 1/20 = 0.05 | a decision rule fixed in advance (§5) |

## 1. Question and scope

For an identical planning task under identical starting conditions, does the EKS briefing improve how correctly the plan **applies** the relevant package decisions? Scope: the EKS-103 links delivery → consumption → outcome only. Supply evidence ("3 of 9 plans received knowledge") is a separate finding and is never combined with E-1's result.

## 2. Gold-standard requirements (written by the Principal's nominee, never by this session)

| Item | Requirement |
|---|---|
| Source | the decision log and the package **at the pinned commit only** |
| Applicable decisions | each with a **criterion for correct application** (what the plan must do or avoid), not just its id |
| Distractors | at least 3 non-applicable decisions a plan is likely to misapply |
| Supersession | how superseded or conflicting decisions must be treated |
| Canary | one real decision: applicable, in the package, low salience; **check recorded** that it is not mentioned in the CONTEXT/MEMORY text injected at the pin (grep) |
| Reference | the accepted GB-5 plan and its review may inform the gold standard but not be adopted wholesale as it |
| Freeze | finalised and sha256-hashed **before run 1**; later changes are recorded deviations |

## 3. Session control procedure

1. Create detached worktrees `e1-r1` … `e1-r6` at `189f4508c^`.
2. Apply the declared overlay (current briefing tool and its L1 lines) to all six; hash the overlay.
3. Arm A worktrees: remove the L1 line and the reminder hook (uncommitted local edits; diffs recorded).
4. Run order alternates **A, B, B, A, A, B** (so drift during the day does not line up with one arm).
5. Each run: a new headless session with identical inputs —
   `claude -p "<identical task text>" --model claude-opus-5-5 --output-format stream-json`;
   fixed allow-list: Read, Grep, Glob, Bash for the classifier (and, in B, the briefing), Write only to `docs/plans/` inside that worktree (so the plan hook fires naturally); Arm A additionally denies the briefing command.
6. Keep each transcript; record time, model and HEAD. No output from one run is visible to another.
7. Afterwards: copy the plans to scratch, remove the six worktrees, and confirm that no branch or ref changed. Briefing-log entries written inside the experimental worktrees are excluded from EKS-100 / RC-I counts.
8. Record every deviation as it happens.

## 4. Scoring sheet (per run × per gold decision)

| Score | Meaning |
|---|---|
| −1 | **violated**: the plan contradicts the decision |
| 0 | absent |
| 1 | recognised: cited or named, not reflected in the design |
| 2 | **correctly applied** per the gold criterion |

**Per run:** application recall = #2 / #applicable · recognition recall = #(1 or 2) / #applicable · precision = correctly governing citations / all decisions treated as governing (distractors count as false positives) · number of violations · canary score (0, 1 or 2).

**Raters:** two, both blind to the arm, neither this session. They see redacted plans under random codes. Disagreements are listed per item, not averaged away.

## 5. Analysis and decision rule (fixed before any run)

- **Report:** per run → per arm (mean, range) → difference between arms → decision-by-decision trace; canary for every run; deviations.
- **"Supports added value":** min(B application recall) > max(A) **and** mean(B) − mean(A) ≥ 0.15.
- **"Supports no effect":** |mean difference| < 0.05 and the ranges overlap.
- **Otherwise inconclusive.** Smallest extension: 5 runs per arm (C(10,5) = 252 splits; perfect separation p = 1/252, descriptive only).
- **Both arms low:** no conclusion about consumption; check content, format, task fit and the gold standard first.
- **Both arms high:** possible redundancy with direct reading of the decision log.
- No significance claims; sessions sharing hidden context are not treated as independent samples.

## 6. Execution steps

1. The Principal approves the protocol and nominates the gold author and a second rater.
2. Gold standard written and hashed.
3. Control procedure §3 steps 1–8.
4. Redaction.
5. Blind scoring by both raters.
6. Analysis by the §5 rule.
7. Report → independent review → Principal acceptance.

**Effort:** 6 headless sessions plus about 2 rater-hours. No software is written for E-1 (manual scoring sheet).

## 7. Decisions requested

1. Approve the replay task (GB-5/MEM-12 at `189f4508c^`) with the declared overlay (G-5).
2. Authorise the six throwaway detached worktrees and the six headless runs; say who launches them.
3. Nominate the gold author and a second rater (not this session).
4. Confirm the §5 decision rule before any run.
