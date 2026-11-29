# EKS-108 — EKS–PublicDigit engineering assistance: the manual Engineering Assignment Context experiment

- **Raised:** 2026-11-29.
- **Re-scoped:** 2026-11-29 to the manual EAC experiment, on the Principal's review of the gap analysis.
- **Source:**
  - the Principal's analysis "EKS should become an Engineering Knowledge and Architecture Guidance System" (2026-11-29);
  - the Principal's review of `docs/eks/architecture/brainstorming/20261127-1350-eks-vision-to-implementation-gap-analysis.md`: *"intelligence before infrastructure … commission the manual Engineering Assignment Context experiment … No implementation of EKS infrastructure yet."*
- **Class:** experiment (documents only). R0. Plan: `docs/plans/20261129-2359-eks-publicdigit-engineering-assistance-model-plan.md` (revision 2).
- **Status:** **IN PROGRESS.** Task C-1 (GB-5 / MEM-12), Q-5 record only, MEM-12 **planning** authorised by the Principal (2026-11-29). Track B output recorded; EAC written. **Next:** a fresh implementing session plans MEM-12 with the EAC in its commission.
- **Status history:** PLAN REVISION 2 APPROVED (2026-11-29).
  - Q-1: option A. Q-3: approved. Q-4: evidence first; the EKS-104 case study comes in the evaluation.
  - **Waiting on Q-2:** the Principal's choice of task among C-1 (GB-5 / MEM-12, recommended), C-2 (S-2b) and C-3 (F1, not recommended).
  - Nothing is executed yet.

## Business need
EKS should help PublicDigit engineers implement under PublicDigit's own architectural authority. The question is whether a hand-assembled, task-specific Engineering Assignment Context (EAC), given to a fresh implementing session, measurably improves real PublicDigit engineering. If it does, later EKS increments have evidence behind them; if it does not, nothing was built.

## Boundary
| Owner | Owns |
|---|---|
| PublicDigit (the Principal) | the domain, business rules, decisions, architecture, scope |
| EKS | engineering practice, guidance, verification, learning |
| The implementing agent | the authorised implementation under the task's own plan |

## Not authorised
- the Python context assembler;
- a knowledge registry;
- semantic search;
- a workflow engine;
- new hooks;
- EKS restructuring;
- the session-injection fix (separate: EKS-103 RC-1);
- any EKS-100 change unless the Principal decides one (Q-1).

## Revision history
- **Revision 1 (`1c53bc0b4`):** an assistance-model design with a pilot (disagreements X-1 … X-7).
- **Revision 2:** the experiment only (disagreements Y-1 … Y-7). The broader model design is deferred until there is evidence.
