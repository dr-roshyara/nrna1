# Handover to the next session (from S0597)

*2026-12-01, the Professor, at the end of the session that read S0571–S0596 (windows C157–C161), settled the five windows, and settled the consolidation S0571–S0596. Updated at that settlement for a fresh session. This file decides nothing: where it differs from the decision record, Rulebook v1.4, the working instructions in force or the settlement records, those win.*

## 1. Where the book stands

- **Reading position:** S0596.
  - **The consolidation S0571–S0596 is settled** (2026-12-01, `manuscript/review/CONSOLIDATION-S0571-S0596/SETTLEMENT.md`); the gate counts 0 of 25.
  - **Next: S0597**, in a fresh session, on the Principal's approval.
  - S0584 is not on the allowed list and was skipped.
- **Last section:** §8.155. No new concept in S0571–S0596.
- **Rotation:**
  - Done: Ch. 0–1, the fourth cycle (BOOK-OUTLINE L218).
  - Next: the next rotation row of `manuscript/BOOK-OUTLINE.md`, chosen when the next consolidation opens.
- **Carried items:** `manuscript/review/CARRY-TO-S0597-S0621.md` (items 1–10).

## 2. Order of work (K8; the Principal, 2026-12-01)

For each window:
1. Write the W10 dependency record.
2. Read the window's sources whole; start each before reading and close it after.
3. Run the earlier-use search.
4. Draft the section, check it, and **commit the draft**.
5. **Then dispatch step 1** (the blind inventory).
6. Dispatch step 2 after the inventory is saved.
7. Settle.

Generate the next step-2 brief only after the current window settles (W9).

**Record a draft event in STAGE-EVENTS before dispatching step 1, so the order can be shown from the stamps and not only stated.** In S0571–S0596 all five windows dispatched step 1 before the draft commit. The deviations stay recorded as deviations; see the WINDOW-NOTES annotations at C157, C159, C160 and C161.

## 3. Lessons from S0571–S0596 (for the drafting and for settlements)

- **Search existing homes by the concept's role in D, not only by the source's words.** Missed homes remained the largest residual class: 16 at the consolidation, against §8.139 C2, §8.143 C1, §8.144 C2, §8.148 C1–C3, §8.28 C4/C6/C8, §1.13.2, §2.7 and §8.120 C3. Use `tmp/tools/book_search.py`.
- **Lineage: write "not shown independent", a presumption of shared lineage (§8.06 C1, C3, C4), unless the record shows a reply.** When the record does show a reply, cite the line (S0581 L1–9 "my previous position").
- **Qualifiers: carry every header qualifier into the title, the index row, the map line and the summary bullet.** The tool (K12 Part A) finds few of these drops; the hand check finds most.
- **Settlement edits are where the high defect came from.** D-01, D-02, D-06 and D-16 in §8.155 entered through reviewer correction wording that the window settlement adopted. Before accepting a correction that adds a citation:
  - read the cited home's line;
  - carry its qualifier or label (Int, in part, on condition, not verified);
  - write one outbound R3 line.

  This was applied as care at stage 2 of S0571–S0596; it is not a rule until Rulebook v1.5 (carry item 3).
- **The [Ded] items that held after correction:**
  - continuity depends on scale type (§8.154 C2);
  - "incomparable" holds for the ≪ preorder only (§8.151 C3);
  - the meaningfulness invariant is met by D's admissible comparisons (§8.151 C2);
  - the truth-label scale depends on the numerical structure chosen (§8.151 C2 (b), INT-01);
  - D records grant periods and adoption validity and computes answers at a cut, with supersession not admitted (§8.155 C1).
- **No gate counts and no pilot labels in the book** (HANDOVER-S0571 §2). Review designations in status lines stay as house style until v1.5.

## 4. Pending with the Principal or the Governance Engineer

- **The Principal:**
  - approval to resume reading at S0597 in a fresh session;
  - Rulebook v1.5, which receives carry items 2, 3 and 5 and the Governance Engineer's P-3 and L-3 (b) evidence (`03-methodology/PROPOSAL-EXTRACTION-EFFICIENCY-20261130.md` §15–§16; settlement proposal §6).
- **The Governance Engineer:** the measurement of the qualifier tool. The proposal (settlement proposal §5) is not adopted.

## 5. Files and rules

As `HANDOVER-S0571.md` §7:
- the never-open list;
- no git history beyond `git rev-parse --short HEAD`;
- own paths only;
- neutral commit subjects ending "(no story applies)", with the co-author line;
- START-TIMES.tsv stays uncommitted.

Professor-only records are in `00-access/consolidations/S0571-S0596/`: the preparation, the time table, the settlement proposal and its traceability.
