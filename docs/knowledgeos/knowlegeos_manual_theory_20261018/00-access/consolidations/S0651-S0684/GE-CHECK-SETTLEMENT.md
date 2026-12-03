# GE check of the settlement (consolidation S0651–S0684)

*2026-12-03T10:43:09Z, the Governance Engineer. Input: `review/CONSOLIDATION-S0651-S0684/SETTLEMENT.md`, the carry list `review/CARRY-TO-S0685-ONWARD.md` and the handover `06-theory/HANDOVER-S0685.md` §9 as committed in `27ac035ba`; the stage-2 records `STAGE2-PART-1..3.md` (`1db77dea3`, `6666071e1`, `1d55b44d8`). Checks first: `check_settlement.py` K1–K11, written before this record (K11 red until it existed). The duties checked are those the GE set itself when the Principal decided the settlement (2026-12-03T09:34:38Z) and the Professor's own additions. This check reads records and the working book; it re-verifies no edit against its source, judges no finding and changes nothing. Labels: [V] checked · [I] the GE's interpretation · **Principal decides**.*

## 1. Results of the checks [V]

| Check | What it tests | Result |
|---|---|---|
| K1 | the working book keeps the **original** wording at the four plant sites (P1 §6.3 L50, P2 §8.14 L57, P3 §8.182 L28, P4 §8.185 L19), each line identical to the line before stage 2 (`45aa7e4f9`), the planted wording absent | pass |
| K2 | §8.182 L28 not rewritten: "measure theory placed for a probabilistic extraction regime (§8.170 C2)" stands | pass |
| K3 | the approved proposal and `TRACEABILITY.tsv` unchanged since `45aa7e4f9`, sha256 as recorded | pass |
| K4 | the Principal's decision quoted verbatim (six lines, each in the record's 09:34:38Z addendum) | pass |
| K5 | Q2: the tool reads of S0913 (§8.06; reviewer A, Part 1) and S0915 (§8.20; reviewer C, Part 2) recorded as tool reads under conflicting instructions; none of the later sources opened by hand (as stated) | pass |
| K6 | the read of the harness tool-output file recorded as a disclosed read, with its reason and what it held | pass |
| K7 | every one of the 77 TRACEABILITY rows carried out or recorded: each Part 3 row (S1–S58) in Part 3's table, joint rows included (S36/S47, S40/S48); each finding ID of rows A1–H2 in a stage-2 record or SETTLEMENT.md | pass |
| K8 | Q7 not read as decided: SETTLEMENT §8, the handover §9 and the carry list say reading holds and S0685 waits for the Principal | pass |
| K9 | the coding-test hand-on: the four plant sites excluded; the integration's E/E2 codes unavailable | pass |
| K10 | the three Parts and the record touched only `06-theory/` (no methodology, access, tool or corpus file) | pass |
| K11 | this record exists and reports K1–K10 | pass |

**Negative controls [V]:** K7 fails when one row (S47) is removed from Part 3's table; K1 and K2 fail when §8.182 L28 loses its qualifier. The checks can fail.

**The check's own defects, corrected before this record [V]:** (1) K1/K2 first tested for the **planted** wording; the plants were made only in the reviewers' copy, and the working book keeps the original wording (my own stage-2 guard, `PLANTED-GAP-RESULT.md`); (2) K4's parser missed the quotation, which starts with no blank line; (3) K7 read only the first ID of a Part 3 row and so reported the joint rows S47 and S48 as missing. None of these was a defect of the settlement.

## 2. What the checks do not show [V on the limit]

- **Presence, not correctness.** K7 shows every row has a recorded outcome; it does not show any edit is right. The Professor reports each finding verified against source and home before editing, none failing [stated, not re-verified by the GE].
- **"Opened by hand: none"** is the Professor's statement; no record can verify it.
- **Model conformance** (D2 and E2 on Sonnet) is a dispatch record, not verified (SETTLEMENT §7).

## 3. Observations for the Principal (no finding is closed or reopened here) [I]

1. **D-06 citers left uncorrected.** R3 at Part 3 found five lines (§8.184 L29, L33–34, §8.186 L52, map L358, L360) without the divergence now in §8.183 C4, and left them open (carry item 6). This is disclosed, carried and scoped ("before any section cites them as settled"), so I see no breach of the decision. It is the one known inconsistency the settlement leaves in the working book.
2. **Quote-check coverage.** §8.176 was not run (your Q2 ruling limited the tool to §8.06 and §8.20), and the tool checked none of §8.180–§8.187 because it does not match the "(Lnnn)" form. Part 3 checked its added quotations by hand. The tool defects (no position guard; the "(Lnnn)" form) are carry item 9, assigned to the GE: a tool change needs your authorisation; I propose none now.
3. **X-2 at this span:** 0 caught, 15 missed, 11 with no row (recounted from the reports, replacing the integration's 17/6). The 68 X-2 rows kept at the settlement were written by the editors. They are evidence for the GE's evaluation (carry item 3), not verification.
4. **Process:** the Part 3 writer stopped at its turn limit with edits uncommitted, and was resumed; K10 shows its commit touched only `06-theory/`. The Professor's `.claude/CONTEXT.md` and session-log lines are not committed; the GE stages none of them.

## 4. Consequences

- **Settlement:** the check finds nothing against the decision. [V for K1–K10]
- **Coding test:** the settlement is committed, so the item list can now be drawn. Following the agreed order, the GE draws it only **after your answers to Q-A1 to Q-A5**, then strips the items, then Q-A6.
- **Q7 is still yours.** Nothing in this check blocks either answer. Reading S0685 does not touch the coding test: the test codes findings already raised on S0651–S0684.

**Recommendation [I]:** X-1 continues and reading resumes at S0685 under Rulebook v1.5. The coding test and v1.6 preparation run alongside without depending on it.

Copy-ready (choose one line):

> Q7: X-1 continues and reading resumes at S0685 after the settlement, under Rulebook v1.5, in a fresh Professor session from HANDOVER-S0685.md and CARRY-TO-S0685-ONWARD.md.

> Q7: reading holds after the settlement until I decide otherwise.
