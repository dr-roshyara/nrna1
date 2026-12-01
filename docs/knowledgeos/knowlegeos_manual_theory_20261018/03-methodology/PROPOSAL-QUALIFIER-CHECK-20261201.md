# A check for dropped scope qualifiers (D-4)

| Field | Value |
|---|---|
| Status | **Decided 2026-12-01: option (a)** (decision record, D-4; index K12). *Proposed by the Governance Engineer* for the Principal's decision before the consolidation S0571–S0596 (the Principal, 2026-12-01, D-4: "the Governance Engineer designs a qualifier check for my decision before the next consolidation; no change now"). Nothing is in force until decided |
| Labels | **[V]** checked in the book or the records · **[I]** interpretation · **[P]** proposed |

## 1. The problem

- A claim's header often limits its agreement: *(agreement in form for A and C)*, *(agreement for Q1's values only)*, *(in part)*, *(in direction)*. The body and the claim's restatements elsewhere (index row, theory map line, chapter summary) must stay inside that limit. **When a body sentence or a restatement drops the limit, the book says more than the evidence.** That breaks the first principle (RULE-ANALYSIS §4, principle 1).
- **The class is missed repeatedly [V]:** at four consolidation tests running (S0402, S0452, S0502, S0570), and at S0570 by two independent readers on two models and by the integration. A second reader does not fix it (consolidation S0528–S0570, D-5).
- **It also occurs in real text [V]:** at S0528–S0570, C-04 found §8.144 C3's "[Ded, with an Int step]" weakened to "[Ded, restricted]" in the index and to "[Ded]" in the map.
- **Why readers miss it [I]:** a sentence without its qualifier still reads as true and fluent; nothing in it signals the loss. The check must therefore be **structural**: it must put each qualifier next to each statement that depends on it, so that a reader compares two things instead of noticing an absence.
- **Size [V]:** 150 claim bullets in 44 chapter files carry a restrictive qualifier in their header (only, in form, in direction, in part, conditionally, for X).

## 2. Proposal: two parts

### Part A, a tool (mechanical, every window and every consolidation)

`tmp/tools/qualifier_check.py` [P], built by the Professor like the other checks, run inside `window_checks.py` and at the consolidation:
1. **Extract** every claim with a restrictive qualifier: from its header parenthesis and from its closing verdict line (*In form for A and C; …*).
2. **Collect its restatements:** the claim's index row, its THEORY-MAP line, its summary line, and inbound citations of the claim (`inbound_citations.py`).
3. **Flag** each restatement that lacks the qualifier's key words (e.g. "in form", "only", "for Q1's values", "Int step"), and each claim whose header qualifier and closing verdict differ.
4. **Output:** one table per window or consolidation, the claim, its qualifier, and every flagged line. Flags are candidates, not findings; a reviewer disposes of each.

This catches the restatement form of the error (as C-04) by machine, with no judgement needed.

### Part B, a reviewer step (judgement, the body of the claim)

A tool cannot know which body sentence needs the qualifier. So the reviewer instructions [P] get one step for the claims the tool lists:
- For each qualified claim in scope, the reviewer **quotes every body sentence that states agreement, existence, a decision or a scope**, and marks each one *inside the qualifier* or *outside*. "Outside" is a finding.
- The table goes into the report, so the integration and the Governance Engineer can see the step was done, sentence by sentence.

This turns "notice that something is missing" into "compare each sentence with a written limit", which is what readers did reliably for the other error classes.

## 3. What it costs and what it does not change

- **Cost [I]:** Part A is a script of the size of the C3 concordance tool, run automatically. Part B adds a short table per qualified claim in scope; a window has 0–6 such claims.
- **Unchanged:** every existing check, the blind inventory, the paired review (L-3 (b)) and the planted-gap tests. This adds a check and removes nothing.
- **Evaluation:** the planted-gap series continues unchanged. If the class is caught at the next two tests, the check is kept and proposed for Rulebook v1.5; if not, it is reconsidered.

## 4. Decision

- **(a)** Adopt Part A and Part B from the consolidation S0571–S0596: the Professor builds the tool before the consolidation's briefs; the reviewer step goes into the consolidation commissions and, from the next window, into the step-2 briefs.
- **(b)** Adopt Part A only (tool), no reviewer step.
- **(c)** Not now; reconsider at Rulebook v1.5.

**Recommendation: (a).** Part A alone would have caught C-04 but not a dropped qualifier in a claim's body. Part B is where the repeated miss lies, and it is cheap because the tool tells the reviewer exactly which claims to check.
