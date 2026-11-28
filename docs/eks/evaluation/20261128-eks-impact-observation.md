# EKS impact observation: ten PublicDigit tasks (EKS-100)

| Field | Value |
|---|---|
| **Status** | **OPEN.** Cohort 0 of 10 entered. Baseline: see §5 |
| **Story / plan** | `docs/knowledgeos/backlog/EKS-100-eks-impact-observation-ten-publicdigit-tasks.md` · `docs/plans/20261128-1102-eks-impact-observation-plan.md` (approved with refinements, §11) |
| **Placement** | approved by the Principal (plan §11 Q-3). `doc-placement` exit 2 (unruled) recorded |
| **Nature** | **Observational and descriptive.** No control arm, n = 10, tasks differ. **No causal claim.** The controlled experiment is EKS-87 (not authorised) |
| **Who writes what** | **E-columns:** the EKS session, every value with its source, or "not available". **P-columns:** the Principal only. **Never inferred**; an empty P-cell stays empty |

## 1. Cohort rule
- A task **enters** when a decision-record row authorises its development and test.
- It **stays open** until a row records its final acceptance ("ACCEPTED for development and test"), cancellation, or explicit termination.
- Tasks are taken **in order of entry**. None is excluded for being difficult, delayed or unsuccessful.
- Where one row authorises several slices, each slice is a task. Where no separate authorising row exists, this is stated.

## 2. Columns

**Evidence (E):**

| # | Column |
|---|---|
| E-1 | Story, context, entry row, exit row, commit range |
| E-2 | Risk tier recorded in the plan |
| E-3 | Briefing id and outcome |
| E-4 | Refused for lack of a package (yes/no) |
| E-5 | Plan cites briefing items or their sources |
| E-6 | Plan revisions before approval |
| E-7 | Review verdict; findings by severity |
| E-8 | Architecture misunderstandings, each with: (a) the exact finding; (b) the decision, requirement or boundary contradicted; (c) the evidence reference; (d) confirmed or disputed |
| E-9 | Review-fix commits; late discoveries |
| E-10 | Operational need, each with: what was needed; at which stage; which source or capability was missing; its consequence (delay / intervention / rework / misunderstanding / none); its kind (EKS / PublicDigit knowledge / implementation). **Not a feature request** |
| E-11 | Calendar time from entry to exit (wall clock; descriptive only) |
| E-12 | Communication (each yes / no / not available, with its source):<br>(a) relevant EKS knowledge received;<br>(b) knowledge needed but unavailable;<br>(c) a query mechanism existed for the need;<br>(d) the agent queried or attempted retrieval through an EKS command;<br>(e) the answer was traceable to sources;<br>(f) the agent searched the records by hand (only if the plan or review states it);<br>(g) unresolved communication caused interruption, rework or escalation |

**Principal (P), the Principal only:**

| # | Column |
|---|---|
| P-1 | Preparation effort (minutes, rough) |
| P-2 | Interventions: redirect / correct / restart |
| P-3 | Verification effort (minutes, rough) |
| P-4 | The briefing or EKS records told the agent something you would otherwise have had to explain? (yes / no / n.a.) |
| P-5 | Note |
| P-6 | Did the agent come back to you with a question EKS could have answered? (yes / no; note) |

## 3. Cohort (prospective; entries after 2026-11-28, D-444)

| # | E-1 | E-2 | E-3 | E-4 | E-5 | E-6 | E-7 | E-8 | E-9 | E-10 | E-11 | E-12 | P-1 | P-2 | P-3 | P-4 | P-5 | P-6 |
|---|---|---|---|---|---|---|---|---|---|---|---|---|---|---|---|---|---|---|
| 1 | | | | | | | | | | | | | | | | | | |
| 2 | | | | | | | | | | | | | | | | | | |
| 3 | | | | | | | | | | | | | | | | | | |
| 4 | | | | | | | | | | | | | | | | | | |
| 5 | | | | | | | | | | | | | | | | | | |
| 6 | | | | | | | | | | | | | | | | | | |
| 7 | | | | | | | | | | | | | | | | | | |
| 8 | | | | | | | | | | | | | | | | | | |
| 9 | | | | | | | | | | | | | | | | | | |
| 10 | | | | | | | | | | | | | | | | | | |

## 4. Transition rows (after the activation `a589db3f8`, before this approval; evidence only; outside the ten and the baseline)

*To be filled with §5 (T-2).*

## 5. Historical descriptive baseline (the last ten qualifying commissions before `a589db3f8`)

> **Historical descriptive baseline. Data availability and task comparability are limited. No causal inference is intended.** E-3 … E-5 did not exist before activation. P-columns are not reconstructed.

*To be filled (T-2).*

## 6. Report
*After task 10.*

> **Report diagnostic (amendment 2026-11-28):** each E-10 or E-12 need is classified as a **knowledge** problem (EKS lacks it), a **delivery** problem (EKS has it but does not deliver it) or a **communication** problem (the agent cannot query, clarify or report it), with its evidence.
