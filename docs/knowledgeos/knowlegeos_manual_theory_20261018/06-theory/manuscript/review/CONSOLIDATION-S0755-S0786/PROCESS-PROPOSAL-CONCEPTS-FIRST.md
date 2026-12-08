# Proposal: concepts first in consolidation and settlement

*2026-12-08. The Professor, session nrna1-0d, at the consolidation S0755–S0786, stage 2 Part 4. **PROPOSED**, for the Principal's decision; the Governance Engineer records it. Nothing here is in force until it is decided. It changes the Rulebook (v1.7) and is therefore an exception to the methodology freeze, which only the Principal grants.*

## 1. The Principal's direction

> "for me concept, architecture and ideas are important than how it is written. So we must optimize the process so that we can be faster" (the Principal, 2026-12-08)

The Principal has already decided Part 4's scope: **concepts first**. The conceptual rows are applied now, with full checks and the verifier. The copy and form rows are batched into one script-checked pass at the end of the consolidation, or carried. This proposal turns that choice into standing rules.

## 2. The evidence: where the effort goes

| Measure | Value | Source |
|---|---|---|
| Part 4 rows touching concepts (logic, homes, source reading, unrecorded ideas) | 28 of 63 | `STAGE2-PART-4.md` §1, row split sent to the GE |
| Part 4 rows on copies (index, map, summary, .1/.6 restatements) | 21 of 63 | the same |
| Part 4 rows on form (administration, anchors, lineage placement, pointers) | 14 of 63 | the same |
| Copies-check flags on §8.202–§8.204 before Part 4's edits | 237 | the GE's gate G5 |
| Copies-check flags on §8.199–§8.201 after Part 3, confirmed | 4 of 147 (the rest false alarms or carried) | `STAGE2-PART-3.md` §12.2 |
| Findings in this consolidation that change a verdict or expose a contradiction (the highs) | 6 | `SETTLEMENT-PROPOSAL.md` §2 |
| Steps per Part | 10: commission, before-copies, GE check, edits, change record, diff, commit, verifier, supplement, fix round | Parts 2–3 |

**Reading:**
- Most of the work, and nearly all the copies-check work, maintains four hand-written copies of each claim (section, index row, map line, summary line).
- The conceptual defects are fewer, and they are where the theory is wrong or incomplete.

## 3. Proposed rules

### P1. Triage by kind (every consolidation, from its integration on)

Each confirmed finding is given one kind:
- **K-C, conceptual:**
  - an invalid or mislabelled deduction;
  - a wrong or missing home, or a contradiction between sections;
  - a misread or narrowed source;
  - an idea of the sources not recorded (coverage);
  - an open question without a home.
- **K-P, copy:** a restatement (title, .1, .6, index, map, summary) that drops or changes its claim's qualifier or label.
- **K-F, form:** administration in a section, a wrong line anchor, lineage or a home placed in the wrong subsection, a stale pointer.

**Full treatment** (commission, verify-first, change record, verifier, fix round) applies to K-C only.

K-P and K-F are applied together in **one batch pass per consolidation**:
- after the K-C Parts;
- string-checked by the GE's script;
- no verifier.

A K-P or K-F item may instead be carried, with its reason. A K-P item that turns "no counterpart in D" or "a divergence" into an agreement is promoted to K-C. It changes what a reader takes the book to hold.

### P2. Copies generated, not maintained by hand (from the next window)

The index row, the map line and the summary line of a section stop restating claims in prose. Each holds, per claim:
- its ID;
- its verdict word, as the claim header gives it (in direction, in form, in part, a restatement within the line, a divergence, against, no counterpart in D, no home);
- its label, as the header gives it.

These are generated from the claim headers by a script the GE writes and tests. The section remains the only home of the wording. The class of findings "a copy drops a qualifier" then cannot arise, and the copies check reduces to comparing the generated line with the header.

**Transition:** existing rows are regenerated in the batch pass of the next consolidation. Until then they are left as they are, except for K-P items promoted to K-C under P1.

### P3. The verifier judges conceptual rows only

- The verifier's commission lists the K-C rows, each with its source lines, its home and its finding, the change record and the diff. This is narrower than the GE's Q3 of 12:44:47Z: K-C rows only.
- K-P and K-F rows are checked by the GE's string script against the commission's intended strings. A pass is evidence of strings, never of fidelity, as now.

### P4. Effort freed goes to the development agenda

The consolidations keep surfacing the same open conceptual questions:
- the book defines no knowledge (§8.147 C1; §8.136 C3), and each window adds a rival;
- candidate propositions, assertions and interpretations have no home (T8-17);
- kinds of proposition (T8-16);
- kinds of gap (S0784; §8.204.4);
- the "no counterpart in D" question (C209's F12).

I propose that the time saved be given to these questions, in the order the Principal sets, as development work separate from reading.

## 4. What does not change

- Verify-first on every K-C finding: the source, home and copy lines are read before the edit.
- Before-copies, the GE's checks written before the fixes, confirmation against HEAD, and commits of own paths only.
- "The strongest statement made must never exceed the strength of the available evidence." Under P2, copies carry the verdict word and label exactly, so they can no longer overstate.

## 5. Questions for the Principal

| Q | Question | My recommendation |
|---|---|---|
| Q1 | Adopt P1 (triage by kind; full treatment for K-C only; one batch pass for K-P and K-F) from this consolidation on? | Yes. It is already applied to Part 4 by your decision. |
| Q2 | Adopt P2 (copies generated from claim headers), from the next window, with existing rows regenerated in the next consolidation's batch pass? | Yes. It removes the largest class of findings at its root. |
| Q3 | Adopt P3 (the verifier on K-C rows only; scripts for K-P and K-F)? | Yes. |
| Q4 | Adopt P4 (freed effort to the development agenda), with your order of the questions? | Yes; the order is yours. |
| Q5 | Do these rules amend Rulebook v1.7 §4 (one home per claim, copies) and §6.5 (verification), and are they recorded as an exception to the methodology freeze? | Yours. |
