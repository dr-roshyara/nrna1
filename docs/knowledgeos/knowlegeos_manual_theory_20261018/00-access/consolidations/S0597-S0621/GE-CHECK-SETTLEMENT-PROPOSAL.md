# GE check of the settlement proposal (consolidation S0597–S0621)

*2026-12-02, the Governance Engineer. Input: `SETTLEMENT-PROPOSAL.md` sha256 `d4881d2aef8a…` (commit `d8ffe6716`), its three Parts and traceability files. All eight hashes in `SHA256-SETTLEMENT-PROPOSAL.txt` verify. Mechanical checks first, then reading. The proposal is not amended.*

## 1. Counts [V]

- `TRACEABILITY.tsv`: 159 rows, no duplicate IDs; per Part 68 / 46 / 45, equal to `TRACE-PART-1/2/3.tsv`.
- Dispositions per Part and in total equal §0's table: APPLY 109 · APPLY-MODIFIED 27 · REJECTED 4 · NO-CHANGE 15 · OPEN 4.
- §0's fourth rejection "G 08.162:9" is the row `G-15` (book location 08.162 L9). Consistent.
- The four OPEN rows are §9 Q1 (B-20), Q4 (C2-28b), Q6 (D2-07b), Q7 (map L512). Q2, Q3, Q5, Q8, Q9 are questions on APPLY or record items, not dispositions. Consistent.

## 2. Stage-2 guard [V]

- The only rows whose book location is a plant line are A-04 (02.04 L53) and G-01 (08.158 L45), both NO-CHANGE. The P4 coverage row is NO-CHANGE. No row is on §8.159 L28.
- F7 is split as the guard requires: F7a = C2-17 (the derivation, LR ≤ 1) APPLY; F7b = G 08.158:45 (definition) NO-CHANGE.
- **D2-07a and D2-06 (b) both edit the working book's §8.160 L21** (the P4 line). Their anchors, "a prior question to every Kernel formulation (L56–59)" and "History completeness (L63–65, L76)", are in the working book's L21, which also keeps "No architecture freeze" (L38). The remedies are therefore applicable to the working book, not the copy. **Stage-2 note:** both are Part 3's; apply them in one edit of L21. The §2.2 coordination table does not list this line because one Part owns both; no conflict.

## 3. The distinctions the adviser asked to survive [V]

- D-13 is recorded as a confirmed X-2 execution gap (§4 item 2), as in `GE-RECONCILIATION.md` §2.
- P4's site is NO-CHANGE; D2-07's real omissions in S0616 and S0617 have their own dispositions (D2-07a APPLY, D2-07b OPEN, Q6) (§7).
- The P3 limit is stated as the GE's design error; no claim either way (§8).

## 4. Points for the GE's own evaluations (not for the book)

- §4 item 3 lists further settlement-edited defects (Part 2: C2-02, F6, F7, C2-05, C2-09, C2-12; Part 3: D-02, D2-14, D2-08, D-03, D-17). Whether each counts under X-2 is decided in the X-2 case analysis; the reconciled figure "8, 0 caught" is a **lower bound** until then. No book disposition depends on it.
- The X-3 double listing (F1, D2-07) and the integration's unconverted "missing" coverage row go to the X-3 and method evaluations.

## 5. Recommendation

Approve as proposed, with the Professor's recommendations on Q1–Q9. Stage 2 then runs R3 (`inbound_citations.py`) on every accepted correction, as the proposal states (§2.2), and applies the two L21 edits in one change.
