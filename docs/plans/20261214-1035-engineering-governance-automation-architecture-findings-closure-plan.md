# Plan: PD-Architect closes the principal reviewer's findings on the engineering-governance automation architecture

**Author:** PD-Architect (AST-024). **Date:** 2026-12-14 10:35. **Status:** DONE except rendering (blocked; see the report §2.2). Written before the work.
**Supersedes:** none. **Continues:** `20261214-1026-engineering-governance-automation-architecture-review-plan.md` (DONE).

**Instruction (the Principal, verbatim):** *"Read what principle reviewer chatgpt wrote and analyse it as senior DDD architect and fullstack engineeer. If you agree, follow the suggestions … If you dont agree, then write your disagreement first and then implement only those parts where you agree. write the plan first and then to start for the implemenation with strict TDD first strategy."*

**Input:** the principal reviewer's "Principal review: PD-Architect's Engineering Governance Automation architecture" (verdict ACCEPT WITH FINDINGS, advisory). PDGE's relay assigns PD-Architect findings 2, 3 and 5, and asks for confirmation of the revised 455 plan (finding 1).

**Risk tier:** documentation only. No product path changes (R0).
**Engineering briefing:** skipped. This is not a product change.

## Objective
1. Record the review as received.
2. Write my disagreements first.
3. Then apply the agreed findings:
   - **F2:** state precisely that the pure replay never touches `RecordsRepository`;
   - **F3:** render both diagrams and check every edge;
   - **F5:** remove the stale line in the pointer;
   - **F1:** confirm the plan's AC-19b (Rev 3.2, `65df8ba53`) against the dependency rule and the Hexagonal boundary.

## Scope
**In:**
- the review INPUT, filed verbatim (style text omitted, as before);
- a PD-Architect report: disagreements, closure of F2, F3 and F5, and the F1 confirmation;
- the DRAFT revised as **Rev 1.1**: §3.2 wording plus a dependency diagram, a §5a annotation, and diagram corrections if rendering shows any;
- a one-line correction to the pointer;
- this plan.

**Out:** the 455 plan (Session A's); the protocol; `context-map.md`; the register (PDGE's); any code.

## TDD (document level)
Acceptance checks (`check_f.py`), run **RED before** the edits.

**DRAFT Rev 1.1 must:**
- state "does not import or call `RecordsRepository`";
- include a third Mermaid diagram (dependency direction);
- record its revision;
- record the rendering evidence.

**The pointer must** cite D-607 and no longer contain "not yet recorded".

**The report must:**
- put its disagreements before its closure section;
- carry an F1 verdict on scan-set completeness, exclusions, indirect references, false positives, RED, negative cases and the Hexagonal check.

Then **GREEN**. The original `check_ega.py` must still pass against Rev 1.1, as a regression check.

**Rendering:** try `@mermaid-js/mermaid-cli`, installed in the scratchpad (public npm package; no project file changes), with the local Chrome. If it cannot run, say so; claim no rendering.

## Task checklist
1. [x] Read the review, PDGE's relay, plan Rev 3.2 (row 12b, A-11, §7), Amendment 1 and D-607.
2. [x] Write the checks; run RED (16 failures).
3. [~] Rendering **blocked** (the renderer install was refused by the permission check; not worked around). Edges reviewed by `edges.py`; four corrected, two added.
4. [x] Write the INPUT and the report; revise the DRAFT (Rev 1.1) and the pointer. Plan Rev 3.3 (`f790660f0`) confirmed with conditions C-1 … C-4; EKS observation answered.
5. [x] Checks GREEN; regression check (`check_ega.py`) GREEN.
6. [x] Commit only my files by explicit path; log; inform PDGE, including the new DRAFT hash, because Amendment 1 pins `e2d85fa8…`.

## Risks
- Revising the DRAFT makes Amendment 1's pinned hash stale. Mitigation: report the old and new hashes. Amending the commission is PDGE's and the Principal's to decide.
- A renderer cannot be installed. Mitigation: report it honestly.
