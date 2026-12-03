# EKS Phase 0 ledger and experiment design E-1 (2026-12-03)

| Field | Value |
|---|---|
| **Status** | **Delivered; not accepted. E-1 NOT authorised.** Saved at the Principal's instruction "save the report" (2026-12-03). |
| **Author** | the EKS gap-review session of 2026-12-03 (not independent of `20261203-1432-eks-baseline-check-report.md`). |
| **Commission** | ChatGPT's "Phase 0 and preparation of the S-2 experiment" as relayed by the Principal, with the GE position in §1. The Principal's companion paste on product scope (Membership/Committee/Forum) was **withdrawn by the Principal** ("I made mistake, you should focus on eks topics"). |
| **Scope document** | `docs/eks/architecture/brainstorming/20261203-1411-eks-pks-knowledgeos-gap-session-scope.md` (Phase 0 → Phase 2 preparation) |
| **Side effects** | none in the repository while gathering this evidence (no briefing run; scratch files only). |

## 1. GE position on the commission

**Agreed:** one compact ledger with links · independent review only at gates · G-NEW-1 is not the whole S-2 · no instrumentation before the measurement is defined · received ≠ used · no root cause before a discriminating experiment.

**Disagreed:**
1. **No second vocabulary.** EKS-103 already defines the chain *activation → applicability → context → execution → output → delivery → consumption → outcome → feedback* (`docs/knowledgeos/backlog/EKS-103-*.md` §Purpose). ES-005.4: reuse it.
2. **H1–H6 are stages of one funnel, not rivals.** P(outcome) = Π p(link passes | previous passed). The question is which link has the lowest pass rate, weighted by reach.
3. **For the briefing, existing data already says supply, not delivery, loses most** (§3).
4. **Reuse EKS-87** (planned controlled experiment, not authorised) and the EKS-73 variance precedent; E-1 is a narrowed EKS-87.

## 2. Ledger

| Area | Existing answer (source, status) | Evidence since then | Verdict | Open? |
|---|---|---|---|---|
| PKS–EKS boundary | R-101, R-102; S2 contract; DEC-1 (gap consolidation §6: "do not reopen") | nothing contradicts | confirmed | no |
| EKS in the capability model | GR-18 / SD-1 (EKS-109 O-2) | unchanged | open, recorded | yes; does not block E-1 |
| Knowledge supply | RC-D; EKS-99 Group A decided; EKS-118 pilot | **6 of 9 product plans refused** (3 `MISSING_PACKAGE`, 3 `UNRESOLVED_PATH`). The Organisation candidate (`docs/knowledge/portal/packages/organisation.yaml`, `status: discovery`, 2026-12-02) is correctly not used: `20261203-1217-s5-step5-…-plan.md` still refused | **largest loss** | fix under way (EKS-118) |
| Selection quality | PBDIGIT-209: 13 of 16 items noise | E-3 producing human labels (10 of 40) | open | yes (H2) |
| Delivery to the session | EKS-85 (L1 + plan-time reminder hook); EKS-117 | **9 of 9** plans carry the `Engineering briefing:` line | confirmed (activation) | no |
| Worktrees (G-NEW-1) | baseline check report | correction **C-5** | refined, narrower | yes |
| Timing | EKS-103 chain. Hooks (`.claude/settings.json`): SessionStart, PreToolUse (Bash; Write/Edit; ExitPlanMode/plan files), PostToolUse, Stop, SessionEnd; **no UserPromptSubmit hook** | plans written in main, implemented in worktree sessions: **knowledge reaches the planner; the implementer only through the plan** | refined | yes (hand-over) |
| Use and outcome | RC-I; EKS-100 at 0 of 10 | `briefing.jsonl` (main): **22 of 22 `agent_use: not observed`**, 11 briefings / 11 refusals, 2026-11-27 → 2026-12-03 | confirmed, unmeasured | **yes: the central unknown** |
| Feedback and governance | S-1, G-NEW-1, P-8 | nothing new | open | after E-1 |
| Six roles | EKS-103 role audit ("implemented, inert") | nothing new | confirmed | no new investigation |

## 3. New evidence

**Plan-time briefing funnel, 9 product plans (2026-11-28 → 2026-12-03, `docs/plans/`):**

| Plan | Briefing outcome | Package decisions cited / all D-ids cited |
|---|---|---|
| `20261203-1320-mem12-…` | delivered | 21 / 36 |
| `20261129-1920-gb5-mem12-…` | delivered | 12 / 28 |
| `20261130-1654-pbdigit-209-…` | delivered ("prepared") | 17 / 18 |
| `20261203-1217-s5-step5-…`, `20261202-0011-s5-step4-…`, `20261201-2042-s5-step3-4-…` | refused, `MISSING_PACKAGE` | — |
| `20261130-1430-s5-thin-…`, `20261129-1516-s6e-…`, `20261128-1124-s3-…` | refused, `UNRESOLVED_PATH` | — |

**Baseline (Membership plans before the briefing existed):** `20261112-1251-…` 11/26 · `20261115-0510-…` 7/33 · `20261116-1012-…` 0/6.

**Why this does not prove use:** confounded twice — decisions cannot be cited before they exist (denominators differ in time), and sessions read the decision log directly. **Correlation, not cause.** Method: D-ids extracted by `grep -oE '\bD-[0-9]+\b'` from the package draft (`20261127-2130-eks-s2-membership-pilot-package-draft.md`, 44 ids) and each plan.

**C-5** (correction to the baseline check): no plan was added on any worktree branch (`git diff --diff-filter=A election-flow-updated...<branch> -- docs/plans .claude/plans` empty for s5, s6e, pbdigit429). G-NEW-1 is **medium**, not high, for the briefing chain.

## 4. Open gaps

- **G-A (largest loss): supply.** 6 of 9 plans get no knowledge. Being fixed by EKS-118, not by this lane.
- **G-B (central unknown):** does a delivered briefing change the plan? (H5/H6)
- **G-C:** selection precision/recall (H2).
- **G-D:** planner → implementer hand-over runs only through plan text. Sufficient?
- **G-E:** G-NEW-1, narrowed per C-5.

## 5. Experiment E-1: briefing ablation (narrowed EKS-87) — NOT authorised

**Question:** for the same task, does a delivered briefing change which decisions the plan applies (delivery → consumption → outcome)?

| Element | Specification |
|---|---|
| Task | one real Membership planning task whose briefing delivers, at a fixed commit. Planning only: no code, no commits; output to a scratch area |
| Gold standard (fixed **before** any run) | the Principal, or a named reviewer, lists the decisions that must govern the task, including at least one **low-salience true decision** (real, in the package, not obvious from the code): the canary. No fabricated decisions |
| Arms | **A** no briefing (instruction removed for the run) · **B** briefing as today |
| Repetitions | 3 fresh sessions per arm (6 total) for variance (EKS-73 precedent) |
| Event measures | activation · delivery (log id) · in context (tool output in transcript) · recognised (item cited) · **applied** (design matches the item's rule, judged blind against gold) · outcome (gold recall and precision per plan) · feedback (one EKS-100-format row per run) |
| Analysis | per-run recall; B − A with within-arm spread; canary cited yes/no per run. n = 3 per arm: **no significance claims**; effect size + per-case trace |
| Interpretation | B ≫ A and canary only in B → used, valuable; supply is the main problem · B ≈ A, canary in neither → delivered but not used (H5): look at format/placement · B ≈ A, both high → briefing duplicates direct reading; low value for well-covered tasks · large within-arm spread → not interpretable; raise n first |
| Acceptance criteria | gold set fixed before runs · 6 complete runs · rater blind to arm · every number traceable to a transcript · no product files changed |
| Cost-savers | manual scoring sheet (no script at n = 6); E-3 labels later as a second gold set for H2 |

## 6. Smallest next implementation step

None before E-1: the largest gap is in EKS-118; E-1 needs authorisation, not code. First code step in this lane — after the independent review and the Principal's G-NEW-1 decision — is a **read-only "fix in effect?" check**, written test-first (RED today), as the acceptance test for the chosen propagation method.

## 7. Decisions requested

1. Authorise E-1 (narrowed EKS-87; 6 planning sessions in scratch; no product change) and name the gold-standard author.
2. Pass C-5 with C-1 … C-4 to the independent reviewer.
3. Pending: preservation method (push or bundle) for the unpushed work.
