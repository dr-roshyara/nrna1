# EKS-117: EKS contribution record, visible to the human (plan)

| Field | Value |
|---|---|
| **Status** | **APPROVED (Principal, 2026-11-30): Q-1 yes; Q-2 methodology-freeze exception GRANTED for the one D-2 sentence; Q-3 retire the interim MEMORY rule once D-2 is active.** EKS-99 Q1 to be prepared after EKS-117. IN PROGRESS. |
| **Story** | `docs/knowledgeos/backlog/EKS-117-eks-contribution-visible-to-the-human.md` |
| **Risk tier** | **R2**. Classifier, 2026-11-30: `.claude/CLAUDE.md` (R2, "engineering governance and the AI runtime binding"); `scripts/knowledgeos/governance/engineering_path/adapters/briefing_output.py` and `tests/test_cli_briefing.py` (R1); `developer_guide/eks_briefing/04_agent_integration.md` (R0). |
| **Baseline** | EKS suite: 400 passed |

Engineering briefing: skipped — not a product change (EKS tooling and the L1 instruction text; no bounded-context production code)

## 1. Objective
Every briefing or refusal prints one faithful, fixed-form record of what EKS supplied. The agent is instructed to pass that record to the human in its plan and handover. Nothing claims that the record was read, followed or effective.

## 2. Design (narrowest repair)
**D-1. The contribution record** (Markdown only; the last section of both the briefing and the refusal output; built **only** from fields already in the result):

| Record line | Source (existing field) |
|---|---|
| Contribution | `briefing_id`, `head_commit` |
| Delivery status | `outcome` (briefing / refusal); for a refusal, `reason` |
| Scope | `context` and the `resolution` lines (briefing); the refusal's candidates count (refusal) |
| Supplied | the critical item ids (in order); by-reference ids; the counts of verification references, conflicts and gaps |
| Sources and authority | `package`, `knowledge_id`, and the package's **`status` as the package states it** (e.g. "draft-validation-instance (NOT authoritative)"), plus the fixed notice "each item's authority is as its source states it; critical is not authority" (the existing notice) |
| Limitations | the counts of gaps and conflicts, with "see above"; "absent from the extract does not mean inapplicable" (the existing notice) |
| Boundary | *"This records what EKS prepared and printed. It is not evidence that it was read, understood, followed, implemented or effective."* |

- **No authority classification is invented:** only the package's own status and the existing notices.
- **Data minimisation:** no task text and no request paths beyond what the output already prints.
- **JSON is unchanged:** every field is already there.

**D-2. The L1 sentence**, appended to item 2 of the EKS-85 section in `.claude/CLAUDE.md`: *"Copy the briefing's **EKS contribution record** (or the refusal's) into the plan and into the handover report to the human, unedited; report any EKS hook reminder you received."*
- It promotes the Principal's interim MEMORY rule into the EKS instruction. **A methodology-freeze exception is needed** (Q-2), as for EKS-77 and EKS-85.
- The MEMORY entry stays until the Principal retires it.

## 3. Tests (RED first; `tests/test_cli_briefing.py`, synthetic package)
| # | Test | Expectation |
|---|---|---|
| T-1 | Briefing Markdown | ends with `## EKS contribution record`; its id equals the briefing id; outcome "briefing"; the critical ids in package order; the counts equal the sections above |
| T-2 | Refusal Markdown | the record shows outcome "refusal" and the exact reason code; nothing is listed as supplied |
| T-3 | Authority | the record carries the package `status` verbatim, and the fixed notices; no other authority wording |
| T-4 | Boundary sentence | present verbatim in both the briefing and the refusal |
| T-5 | Data minimisation | the task text never appears in the record (a unique marker string in `--task`) |
| T-6 | JSON unchanged | the same JSON as before for the same input (regression) |
| T-7 | Existing Markdown tests | green (regression) |
| T-8 | Mutation | removing the record fails T-1 … T-4 |
| T-9 | Real package (verification command) | the Membership pilot briefing's record lists 16 critical ids, 10 verification refs and the "NOT authoritative" status |

The CLAUDE.md sentence is verified by reading and by guide 04. There is no product-text test (EKS-71 boundary).

## 4. Task checklist (after approval)
- [ ] RED (T-1 … T-5 strict xfail; T-6, T-7 green); commit.
- [ ] GREEN D-1; T-8; T-9 recorded; commit.
- [ ] D-2 CLAUDE.md sentence, **only if Q-2 is granted**; commit separately.
- [ ] Guide 04 and index; commit.
- [ ] Independent read-only review; stop at the Principal.

## 5. Risks
| Risk | Mitigation |
|---|---|
| The record is read as proof of use | the D-1 boundary sentence; T-4 |
| A non-authoritative package looks authoritative | its status is shown verbatim (T-3) |
| Agents paraphrase the record | D-2 says "unedited"; still L1 (instruction, not enforcement) |
| Scope creep into measurement | no log, JSON or `agent_use` change; channel 2 stays open |

## 6. Open questions (Principal)
- **Q-1:** approve this plan (R2)?
- **Q-2:** grant the methodology-freeze exception for the one D-2 sentence in `.claude/CLAUDE.md`? Without it, D-1 is still delivered, and D-2 is dropped (the MEMORY rule remains the instruction).
- **Q-3:** retire the interim MEMORY rule once D-2 is active, or keep both?

## Traceability
- Audit RC-H.
- The S-5 observation.
- DEC-1 §8 ("agent and human").
- `.claude/CLAUDE.md` EKS-85 section.
- `.claude/MEMORY.md` "Disclose EKS instructions".
- `adapters/briefing_output.py`.
