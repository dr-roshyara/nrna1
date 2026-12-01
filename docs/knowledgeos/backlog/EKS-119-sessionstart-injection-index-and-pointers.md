# EKS-119 — SessionStart injection: an index and pointers instead of whole files (CAP-01, platform)

- **Raised:** 2026-12-01.
- **Source:**
  - the gap consolidation GR-23 / TD-1 (`docs/eks/evaluation/20261201-0632-eks-gap-consolidation-and-developer-value-assessment.md`);
  - the vision analysis §2 and §5.1 (2026-11-27);
  - the Principal's Group B authorisation (2026-12-01): *"Prepare the bounded backlog item and design note for the SessionStart injection problem … This authorises preparation of the backlog item and design note only."*
- **Owner:** platform: CAP-01 Context Bootstrap & Rehydration, BC-6 Session Continuity (capability map v2), asset AST-002 (`.claude/scripts/inject-context.sh`). **Not an EKS mechanism.** It is filed in this backlog because this is the platform's backlog.
- **Class:** platform repair (design note only at this stage).
- **Design note:** `docs/knowledgeos/brainstorming/20261201-0715-sessionstart-injection-index-and-pointers-design-note.md`.
- **Status (2026-12-01):** **ACCEPTED BY THE PRINCIPAL** ("eks-119 accepted"; Principal DDD Architect Act "EKS-119 Acceptance and Post-Repair Observation").
  - Accepted: the implementation, the tests, the scope, the review evidence, and the measured 6,900 B budget with a margin of at least 25%.
  - The correction cycle is **closed**.
  - N-1 and N-2 → follow-up EKS-120 (prepared, not authorised). N-3 and deviations 7(a)/(b) stay recorded.
  - O-1 (one-week observation) is **authorised**: `docs/eks/evaluation/20261201-eks-119-o1-observation-record.md`.
  *Superseded:* **IMPLEMENTED (`3793e1bad`, corrections `eccfbb8aa`); review ACCEPT WITH CHANGES, focused re-check ACCEPT WITH CHANGES; awaiting Principal acceptance.** Live output 5,536 B (was 1,007,948 B); budget 6,900 B measured. *Superseded:* DESIGN ACCEPTED; IMPLEMENTATION PLAN PREPARED.
  - **Principal decisions:** Q-1 approve (A1 + A2, design revision 2); Q-2 defer (D-1, D-2); Q-3 implementation-plan preparation only; Q-4 not now.
  - **Plan:** `docs/plans/20261201-0716-sessionstart-injection-repair-implementation-plan.md` (R1).
  - **Plan approved** by the Principal ("EKS-119 plan approved · margin ≥ 25% accepted"); execution commission with the developer guide deferred. Implemented within that scope.
  - **Recorded, not done:** the deferred developer guide; follow-up candidates N-1 (symlinked directory on the plan path) and N-2 (parse-error test discrimination); deviations 7(a)/(b); the unused budget.
  - No content may be deleted or relocated.
  - No CAP-01 or platform redesign.

## Problem (evidence [V], 2026-12-01)
- **The hook's output is about 1 MB and is truncated to a 2 KB preview.**
  - The hook prints 1,007,948 bytes.
  - The harness saves it to a file and puts only a **2 KB preview** in the session. This session's start: "Output too large (985.5KB) … Preview (first 2KB)".
  - The preview covers the banner and the first part of `MEMORY.md` only. `CONTEXT.md`, `CONTEXT-publicdigit.md`, the plan and the session log never reach the session.
- **The "active plan" injected is stale.**
  - The hook takes the first `.claude/plans/…` path mentioned in `CONTEXT.md` prose, because there is no `Plan:` line.
  - Today that is `.claude/plans/encapsulated-hopping-hamster.md` (2026-09-16; `CONTEXT.md` l.2256).
  - Plans have lived in `docs/plans/` since ES-004.2, and the hook's pattern cannot see them.
- **It affects every session in every lane, and has grown.** It was 912 KB on 2026-11-27.

## Candidate requirement
- Every session receives, **inside the harness's in-context limit**:
  - a short index;
  - the current state entries per lane;
  - pointers to the full files;
  - the correct active plan or none;
  - today's session log.
- The files themselves are unchanged.

## Acceptance (for a future implementation commission; not authorised)
See design note §8.

## Exclusions
- deleting, moving, archiving or rewriting `MEMORY.md`, `CONTEXT.md`, `CONTEXT-publicdigit.md` or any plan;
- changing the CLAUDE.md workflow;
- CAP-01 redesign;
- other hooks.
