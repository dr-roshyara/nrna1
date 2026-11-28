# Theory turn 3 (the independence of A_T): settlement, in part

*2026-11-28. The Professor, on the Principal's ruling: "Turn 3: (c). Settle §9.23 now for the outcomes all three reviewers support (AoT independent; origin and the guard set independent; laws 6, 7, 8, 10a and P-loss derived, with §9.16 R5 cited; law 8 from law 7; law 10a from AoT; laws 4a and 2 independent of each other; the one-entry premise left to Question G/U3; the four mis-statements corrected with notes). The claims new at settlement — origin's two readings, law 2 across steps from AoT without origin, and the gap that no member of A_T stops the kernel inventing evidence entries — are marked 'new at settlement, under check' and go to one of the three reviewers for a check limited to them; they settle after that check."*

**Records:** research question `213b198b3`; step-1 answers A, B, C (`SHA256-STEP1.txt`); draft `1d5050e46`; reports A, B, C (`SHA256-REPORTS.txt`); the stop on the critical finding and the Principal's ruling.

## Findings and dispositions (grouped)

| Group | Findings | Disposition |
|---|---|---|
| **G-kind presented as decided** (critical) | A-01, A-02, C-01; B F1 (high) | accepted; confirmed against §9.21 L12, L22, L45, L51, L126. AoT independent (M-late, M-double); basis (ii) withdrawn; the one-entry premise left to Question G / U3 (b) |
| Basis (ii) not a basis; law 6 also from law 7 | A-05, C-04, B F9 | accepted |
| Origin re-stated (every entry; no standing half) | A-04, B F3, C-02 | accepted: restored to its home statement (acts only); its readings moved to §9.23.5, **under check** |
| Origin's independence turns on AoT's wording | A-06, B F4 | **new at settlement, under check** (§9.23.5 item 1) |
| Law 2 does not need origin; the draft contradicted itself | A-03, B F11, C-03 | **new at settlement, under check** (§9.23.5 item 2) |
| Evidence entries outside origin | A-04 (M-Wforge), C step 1 (forge_evid), B F3 | **new at settlement, under check** (§9.23.5 item 3) |
| Four mis-statements (10a home; 6's edit ban; P-loss status; AoT vs idempotent acceptance) | A-07, A-08, A-09, A-10, B F4, F5, F6, C-07, C-08, C-09, C-12 | accepted: corrected in §9.23.2, with R3 notes at the homes |
| The guard set's extent; law 18 NE | A-11, B F7, C-10 | accepted: listed in §9.23.2 T4; law 18 (i) NE |
| Encoding defects | A-10, A-11, B F7, F8, F12, C-05, C-06, C-11, C-13 | accepted: `at_models.py` corrected (P-loss as H never shrinks; the guard counts every use; law 8 requires a recorded act naming the entry; M-late added); limits stated |
| M-renumber pairwise; M-double against origin's encoding | B F2, F10, C-13 | accepted: marked pairwise; M-double's status tied to Question G |
| Reviewer C's own hash suffix | C-14 | noted (the full hash in its file list is correct) |

**Run of the corrected `at_models.py` (2026-11-28):** M-late breaks AoT only; M-forge origin only; M-reuse the guard only; M-erase breaks law 7, law 10a and P-loss, not law 8.

**Professor's defects:** the decided status of G-kind not re-read in §9.21 before writing; §9.16 R5 not searched for P-loss; origin restated in the encoding without saying so. **Lesson:** before claiming a premise is decided, read its decision line.

**Under check:** §9.23.5 items 1–3, by reviewer B (`BRIEF-CHECK.md`); they settle after the check.

## The limited check (reviewer B, 2026-11-28): the three claims settle

*Report `CHECK-REPORT-B.md` (sha256 in `SHA256-CHECK-B.txt`); script `CHECK-B-check3.py`.*

| Item | Verdict | Correction applied |
|---|---|---|
| 1 origin's two readings | holds with a correction | under reading 2, origin's whole record half for acts follows from AoT (not only the entry half); Th1 favours reading 1 only weakly, with §9.10 L110 and G-kind pointing to reading 2; the choice put to the Principal |
| 2 law 2 from AoT without origin | holds with a correction | the derivation's premises written out (R5's two conditions; Φ reads only acts, Int for transfers and designations; W's sink property; the stutter) |
| 3 the evidence-entry gap | holds with a correction | stated as conditional on reading 1; on reading 2 it closes; G8, the recorder and status fields and the kernel attestation checked: none refuses it |

**§9.23 is settled.** **One question goes to the Principal** (§9.23.6): which reading of AoT the book holds, and, under reading 1, whether origin or another member should cover evidence entries.
