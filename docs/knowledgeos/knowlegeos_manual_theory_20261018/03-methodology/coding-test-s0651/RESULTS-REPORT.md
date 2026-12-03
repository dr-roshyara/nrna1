# S0651 coding test: results report

*2026-12-03, the Governance Engineer, under Q-A6 (2026-12-03T11:06:40Z) and the commission `S0651-CODING-TEST-COMMISSION-DRAFT.md` (Q-A1 to Q-A5, 2026-12-03T10:47:44Z). The GE commissioned the coders and computed the figures with `tmp/tools/coding_agreement.py` (15 tests); **the GE changed no code**. These are counts, not judgements: **the Principal judges** whether each field's agreement is sufficient (baseline §10). No threshold is proposed. Checks: `../checks/check_s0651_results_report.py` R1–R8, committed RED first (`fa443152a`).*

**Saved inputs** [V: sha256]:
- **Sheets and reports:** `CODING-C1.tsv` `812976ceef3c…`, `CODER-C1-REPORT.md` `69a798a3e28f…`, `CODING-C2.tsv` `d431ecd27de6…`, `CODER-C2-REPORT.md` `b743bf6b1a2a…`; all four in `57f4a6088`.
- **Reconciliation changes:** `RECON-C1.tsv` `44202d5378da…`, `RECON-C2.tsv` `f5f6ed2425b1…`; both in `fa443152a`.
- **Figures:** `AGREEMENT-INITIAL.txt` and `AGREEMENT-RECONCILED.txt`, each reproducible from the saved files.

**Design:**
- **Items:** 135 of the 138, all items, no sample; items 1, 39 and 95 excluded (Q-A6).
- **Coders:** C1 on opus and C2 on sonnet, each fresh and blind to the other, neither the GE, the Professor nor the integration reviewer.
- **Reconciliation:** one symmetric round in which each coder could change each of its own codes once, with a reason.

## 1. Initial coder agreement (the headline figures, before reconciliation)

| Field | Coded by both | Agreed | Raw agreement | Kappa | Unavailable |
|---|---|---|---|---|---|
| class | 135 | 113 | 113/135 | 0.748 | 0 |
| reconstruction-miss class | 134 | 127 | 127/134 | 0.723 | 1 |
| locus | 134 | 125 | 125/134 | 0.642 | 1 |
| location | 135 | 129 | 129/135 | 0.933 | 0 |
| consequence | 135 | 109 | 109/135 | 0.760 | 0 |
| responsibility | 135 | 91 | 91/135 | 0.076 | 0 |
| severity | 135 | 122 | 122/135 | 0.808 | 0 |

**Aspects** (several codes; agreement per value, present or absent, over 135 items): SU 128/135 (kappa 0.730) · RA 134/135 (0.853) · DR 131/135 (0.858) · PI 115/135 (0.600) · EV 111/135 (0.644) · AE 128/135 (0.692).

**Category spread** (initial):
- **severity:** C1 normal 74, high 61; C2 high 70, normal 65; neither coded critical.
- **class:** C1 other 63, dropped qualifier 44, missed home 20, overstated lineage 5, home misapplied 3; C2 other 61, dropped qualifier 53, missed home 10, overstated lineage 6, home misapplied 5.
- **responsibility:** C1 D 90, S 41, R 2, O 1, P 1; C2 D 131, R 4.

## 2. Disagreements by field (initial)

Severity was coded with A6 (the high/normal boundary rule).

class 22 · reconstruction-miss class 7 · locus 9 · location 6 · consequence 26 · responsibility 44 · severity 13. The items are listed per field in `RECON-INPUT-C1.tsv` (the six reconciled fields) and in §1's figures for responsibility.

**Responsibility in detail** [V]: 43 of the 44 are C1's S, O or P against C2's D or R (S/D 40, S/R 1, O/D 1, P/D 1); one is D/R. C2 coded no S or O because it could not open the granted change logs (§7). The figure therefore measures **a difference in access, not the coding rule**.

## 3. Reasons supplied or missing

- **Missing:** none. Every one of the 2,160 initial codes carries a reason, and so does every reconciliation change.
- **C2's initial reasons** were written by C2 as codes and key phrases and then expanded into sentences from **templates** by a script, which C2 disclosed. Each still cites its deciding phrase.
- **For reconciliation**, C2 was told to write each reason itself, and it reports that it did.

## 4. Reconciled codes (after the one round)

**Changes in the round:** C1 changed 8 of its 84 disagreeing codes and C2 changed 32 (by field: class 2/13, reconstruction-miss class 2/2, locus 2/2, location 0/4, consequence 2/5, severity 0/6). **The round moved C2 toward C1's codes more often than the reverse** [V: counts]. Whether that reflects better reasons or deference cannot be told from the counts [I].

| Field | Items | Reconciled | | Unresolved |
|---|---|---|---|---|
| class | 135 | 128 | | 7 |
| reconstruction-miss class | 135 | 132 | | 3 |
| locus | 135 | 128 | | 7 |
| location | 135 | 133 | | 2 |
| consequence | 135 | 116 | | 19 |
| responsibility | 135 | 91 | | 44 |
| severity | 135 | 128 | | 7 |

("Reconciled" counts items both coders now code alike, including agreements from the start and items both coded "unavailable".)

**Responsibility** was **not in the round** [I, from the draft's rule]: S and O figures come only from coders who had the change logs; otherwise they are single-coder. Its 44 disagreements stand unresolved by design. **Aspects** (the several-code field aspects) are reported at initial agreement only: the tested tool reconciles one-code fields.

## 5. Unresolved differences, with the figure under each coder's code

| Field | Unresolved items | Under C1 | Under C2 |
|---|---|---|---|
| class | 17, 38, 62, 72, 81, 113, 132 | missed home 21 · other 61 · dropped qualifier 44 · home misapplied 3 · overstated lineage 6 | missed home 20 · other 60 · dropped qualifier 43 · home misapplied 6 · overstated lineage 6 |
| reconstruction-miss class | 72, 81, 132 | not a miss 122 · content misstated 4 · relationship missed 4 · home misapplied 3 · limitation omitted 1 · unavailable 1 | not a miss 119 · home misapplied 6 · content misstated 4 · relationship missed 4 · limitation omitted 1 · unavailable 1 |
| locus | 28, 48, 72, 81, 93, 103, 132 | not a miss 122 · missing from both 6 · stated wrongly 4 · split or narrowed 3 | not a miss 119 · stated wrongly 9 · missing from both 5 · split or narrowed 1 · unavailable 1 |
| location | 79, 111 | claims 65 · restatements only 44 · reconstruction or coverage 8 · anchors 6 · role tags 5 · tail 4 · records 3 | claims 64 · restatements only 43 · reconstruction or coverage 9 · anchors 6 · role tags 5 · tail 4 · records 4 |
| consequence | 21, 25, 29, 45, 58, 59, 66, 85, 88, 100, 102, 108, 111, 112, 118, 121, 123, 134, 135 | fidelity only 50 · scope or qualifier 33 · home 14 · false statement 12 · none 10 · content added 7 · lineage 5 · verdict changed 4 | fidelity only 43 · scope or qualifier 31 · content added 14 · home 12 · false statement 12 · none 10 · lineage 8 · verdict changed 5 |
| severity | 22, 45, 46, 69, 79, 105, 136 | normal 74 · high 61 | normal 67 · high 68 |
| responsibility | 44 items (outside the round) | D 90 · S 41 · R 2 · O 1 · P 1 | D 131 · R 4 |

## 6. Known-defect effects (not attributed to the coders) [I]

- **Locus (V3-2, V4-3, and a commission defect):** the commission listed the **fifth-round draft**'s four loci, not the frozen baseline's. C1 noticed this and mapped the codes rather than invent one. The locus figures test the draft's loci, and they are the field with the lowest kappa apart from responsibility.
- **Class (a commission defect):** the "dropped qualifier" boundary depends on the closed qualifier set of rulebook **§4**, which the commission did not grant. Both coders assumed it. Missed home against dropped qualifier is the largest class difference in the initial spread (missed home 20 against 10).
- **Reasons (V4-4):** see §3. Reasons were required for every code, which makes the baseline's "reasons for each disagreement" moot here.
- **Consequence:** C1 reports an order conflict for statements withdrawn to "not shown". Consequence has the most unresolved items (19).

## 7. Unavailable fields

- **Detected by, Part B, first detector:** untestable on this set (raised under v1.5), not coded.
- **Responsibility S and O:** **single-coder**. The session's **permission** check refused C2's searches of the granted change logs twice. C2 did not work around it. The GE did not change permissions on a coder's behalf.
- **The integration's codes:** reference only, and unavailable for the E/E2 rows of proposal §6.3. They are not used in these figures.
- **Excluded items:** 3 under the planted-gap protocol (not in the item list); items 1, 39 and 95 (Q-A6).
- **Item 103:** "unavailable" in reconstruction-miss class and locus, because its text gives no content.

## 8. Limitations

- **One model family** (opus and sonnet): process independence, not independent model-family validation (accepted limitation, 2026-12-02T22:19:11Z §6).
- **Findings raised under v1.5:** the coders coded texts written before v1.6's duties existed.
- **Proof:** not proof of completeness, and not causal evidence that v1.6 improves the method (2026-12-02T22:19:11Z).
- **C1's deviations, disclosed by C1:**
  - a directory listing showed the names of folders it was not allowed to open, including this consolidation's;
  - a grep match showed the start of one 08.99 row recording this consolidation's edits; C1 says it used neither;
  - a helper script was refused by the permission system.
- **Single-run:** one test on one consolidation; agreement may differ on other spans.
