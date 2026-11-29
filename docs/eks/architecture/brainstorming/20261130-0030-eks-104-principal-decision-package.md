# EKS-104 — Principal Decision Package (Gate 2.0)

- **Status:** **PROPOSAL. No Principal decision has been recorded.** EKS-104 is **NOT ACCEPTED; the Principal's decision is pending.**
- **Prepared by:** the EKS session, as Implementation Engineer and record maintainer, under "Principal Commission — EKS-104 Gate 2.0 Principal Decision and Controlled Closure Preparation".
- **Not an acceptance assessment.** That is the independent Gate 2.0 review: `20261130-0000-eks-104-gate-2-0-acceptance-review.md`. This package points to it rather than restating it.
- **Revision 2.** D-1 … D-6 from the decision-readiness review (`20261130-0100-eks-104-decision-readiness-review.md`) are applied, as commissioned in "Principal Commission — Correct EKS-104 Decision Package Following Decision-Readiness Review". Revision 1 is commit `99c84069d`.

## 1. Current-state verification (by this session, 2026-11-30, HEAD `6f826fed9`)
| Check | Result |
|---|---|
| Implementation unchanged since the verified state | `git diff f1c496fc7 HEAD` over `db-safety-check.sh`, `db_safety_check.py`, `tests/`, `settings.json` and the README is **empty** [V] |
| Last commit changing `settings.json` | `9530854c8` (the reviewer's RV-1 correction to Gate 1.9 §11 is confirmed) [V] |
| `permissions.deny` artisan entries | `migrate:fresh*`, `migrate:refresh*`, `db:wipe*`, `migrate --seed*`, `db:seed*`: present [V]. Claude Code's matching of them is **untested** [D] |
| Verification report hashes | Gate 1.7 `bf07a3386d87…`, Gate 1.9 `e024cfa7d6d5…`, G19-2 `88950124cf08…`, Gate 2.0 `bc09c53deab5…`: all match their recorded values [V] |
| Other hooks (RV-4) | 5 of 7 PreToolUse hook commands still pass `$CLAUDE_TOOL_INPUT` [V]. Outside EKS-104. |
| Working tree | 34 uncommitted entries, all from other sessions; none on an EKS-104 path [V] |

**Discrepancies found:** none, beyond the reviewer's own RV-1 (a commit misnamed in Gate 1.9 §11; the conclusion is unaffected).

## 2. Gate 2.0 recommendation (summary; the report governs)
- **Recommendation:** RECOMMEND ACCEPT WITH EXPLICIT RESIDUAL RISKS. There is no open BLOCKER or MAJOR.
- **Criteria:** 16 of 19 satisfied, 2 partially satisfied, none unmet; 1 is the decision itself.
  - **Partial: input handled "safely".** Empty or partial input with no pattern fails open (Q-2). This follows the approved OD-16 design.
  - **Partial: fail-closed (PD-104-2).** It holds for the decision script only. Entry-point and runtime failures do not block.

## 3. Proposed Principal decision wording [R — for the Principal to adopt, amend or reject]
> **PD-104-G2.0.** The Principal accepts the **bounded engineering deliverable** of EKS-104 (EKS-103 Slice 0: the DB-safety PreToolUse hook reads the documented stdin JSON contract).
>
> **Delivered by these EKS-104 commits only** (D-2). No other session's commit is part of this acceptance.
> - first round: `973fda8e2`, `9530854c8`;
> - Gate 1.6: `4f17bb935`, `d3219f77d`, `7f0025b91`;
> - Gate 1.8: `3b5245b4d`, `44c5a4ba2`, `e5218ffc6`;
> - G19-2: `6fed79159`.
>
> **Evidence (D-3):**
> - **Gate 1.5:** initial independent verification of the first round, superseded by the Gate 1.6 changes.
> - **Gate 1.7:** independent verification of the Gate 1.6 state.
> - **Gate 1.9:** independent verification of the Gate 1.8 state.
> - **G19-2:** focused independent verification of the provenance correction.
> - **Gate 2.0:** independent **acceptance review**, not a verification gate (it made one targeted test run). It recommended acceptance with explicit residual risks.
>
> **Acceptance covers:**
> - the hook reads `tool_input.command` from stdin;
> - the protected command set as implemented, with `db:seed` in the deny list;
> - no textual testing exemption;
> - fail-closed behaviour of the **decision script**, for the failure modes verified at Gate 1.9;
> - the documentation of what was implemented and verified.
>
> **Partially satisfied criteria (D-4).** The Principal notes that Gate 2.0 assessed two criteria as **PARTIALLY SATISFIED**, and they are not reclassified:
> - **A-3, input handled safely.** Empty or partially read input without a visible pattern fails open (R-1, R-2). This follows the approved OD-16 design.
> - **A-13, PD-104-2 fail-closed.** It holds for the decision script only. Failures of the entry script and the runtime do not block (R-6).
> - Gate 2.0 attributes both to reserved policy matters, not to implementation defects.
>
> **Acceptance does not:**
> - assert that the hook or the database is fully protected;
> - resolve, close or authorise any item in §4;
> - authorise `onFailure`, changes to `settings.json`, changes to other hooks, or any expansion of the hook.
>
> **Residual risks (D-1).** Residual risks R-1 … R-9 (§4) are **acknowledged and recorded**.
> - Accepting the engineering deliverable does **not** formally accept, mitigate or close any individual risk.
> - Each risk stays open until the Principal disposes of it separately: formal risk acceptance, mitigation, transfer to a backlog item, or closure.

The Principal may instead decline, or return the work with named changes.

## 4. Residual-risk register (acknowledged and recorded; none accepted, resolved or downgraded by accepting the deliverable)
| # | Risk | Status | Decision owner / home |
|---|---|---|---|
| R-1 | **Q-2 and `onFailure`, decided together.** Empty or unreadable input without a pattern warns (fail-open). `onFailure: "block"` would also block that warning, and would close most entry-point failures, but not an empty entry script (exit 0). Supported by the installed version [D]; never exercised. | open | Principal |
| R-2 | **G19-1:** a split write into a non-blocking pipe gives a partial read, which fails open (induced [V]; realism [H]) | open | Principal (closed by R-1 if `onFailure` is adopted) |
| R-3 | **G19-3:** the read-error test fails at interpreter start-up, not in the read itself | open | test-quality slice, if commissioned |
| R-4 | **G19-4 … G19-7:** stale guide 03 counts and message; guide 07 opening line and `onFailure` wording; [V] labels in the addendum; the read-error message does not name the input | open | documentation slice, if commissioned |
| R-5 | **O-1 … O-4:** the layer row lacks the G19-1/G19-3 qualification; guide 07 says "Gate 1.9 pending"; the [V, implementer] label; the baseline count cannot be reconstructed | open | same documentation slice |
| R-6 | **Entry-point and runtime failure layers:** entry script missing, unreadable, empty or truncated; `CLAUDE_PROJECT_DIR` lost; timeout. All non-blocking. | open | Principal (partly R-1) |
| R-7 | **Deny-list matching** is documented, never tested | open | Principal |
| R-8 | **EKS-106** coverage gaps (G-1 … G-12); **EKS-107** testing-database policy (CLAUDE.md:432 recommends a reset that both layers refuse) | open backlog | Principal |
| R-9 | **BASH_ENV and PATH trust** (F-7) | open | Principal |

**Related, but not an EKS-104 risk:** RV-4, the other hooks still pass `$CLAUDE_TOOL_INPUT`. It is proposed as an EKS-103 follow-up item. RV-2 (the plan's DD-1 and DD-5 are not marked as superseded) folds into R-4.

## 5. Proposed record changes — applied ONLY after an explicit Principal acceptance
| Record | Proposed change |
|---|---|
| `docs/knowledgeos/backlog/EKS-104-…md` | Status becomes **DONE · ACCEPTED (bounded deliverable) by the Principal, <date>**, citing PD-104-G2.0 verbatim. Add the §4 register as "Residual risks R-1 … R-9: acknowledged and recorded; each open until separately disposed of" (D-1). |
| `docs/knowledgeos/backlog/00_index.md` | EKS-104 row becomes **DONE · ACCEPTED (bounded deliverable); residual risks R-1 … R-9 open**. EKS-106 and EKS-107 rows unchanged. |
| `.claude/CONTEXT.md` | EKS-104 marked done (bounded deliverable). **All of R-1 … R-9 stay listed as open (D-5)**, grouped by the decision they await:<br>• Principal policy decisions: R-1 (Q-2 with `onFailure`; R-2 follows it), R-6, R-7, R-9.<br>• Separate backlog items: R-8 (EKS-106, EKS-107).<br>• Awaiting a decision on whether to commission a documentation and test-quality slice: R-3, R-4, R-5. |
| `.claude/sessions/<date>.md` | A closure entry: decision, commit, the register kept. |
| `docs/plans/20261129-1700-…-plan.md` | Status becomes **CLOSED (accepted, bounded)**. DD-1 and DD-5 marked superseded only if the Principal includes RV-2; otherwise that is left to R-4. |
| Residual-risk home | No separate risk-register file exists for EKS-104; the register lives in the story. No new risk-management structure is created. |

There is no change to code, tests, `settings.json`, other hooks or EKS-100 … 103/105, and no push. **Closure creates no backlog item and authorises no work (D-6).**

## 5a. Follow-up proposals — NOT part of closure; each needs separate Principal authority (D-6) [R]
- **P-1:** one documentation and test-quality slice for R-3 … R-5 (G19-3 … G19-7, O-1 … O-4, RV-2).
- **P-2:** an EKS-103 diagnosis of the other PreToolUse hooks that pass `$CLAUDE_TOOL_INPUT` (RV-4). Diagnose across the hook inventory before any correction.
- **P-3:** R-1 decision support for Q-2 with `onFailure` (including a safe exercise of `onFailure`), if the Principal wants evidence before deciding.
- EKS-106, EKS-107 and hardening (R-8, R-9) remain their own items. Closing EKS-104 does not advance them.

## 6. Evidence
This package rests on the four verification reports listed in §1, the story's gate sections and the commit history. Labels: [V] verified by this session's commands in §1; [I] interpretation; [R] recommendation; [D] documented only. No [P] appears, because no Principal decision has been supplied.

## 7. Stop
The next authority is the Principal: accept, decline or return the work. Closure records are written only after an explicit acceptance.
