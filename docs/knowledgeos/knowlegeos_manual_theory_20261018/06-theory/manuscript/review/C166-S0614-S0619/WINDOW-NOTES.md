# C166 (S0614–S0619): window notes (administration)

*Section: §8.160. Hand-written: this file, W10-DEPENDENCY.md, SETTLEMENT.md. Generated: CHECK-REPORT.md, briefs (corrected by hand to Rulebook v1.5). Dates in the book are local (2026-12-02); stamps are UTC.*

- **Window:** six sources, S0614–S0619, **745 lines** (`wc -l`: 144 + 162 + 148 + 144 + 76 + 71), one coherent series from the estate's kernel review (Rulebook v1.5 §3), one commission. Read and drafted while C164 (step 2) and C165 (step 1 done) are in review (W9); §8.158 and §8.159 cited as drafts; §8.156 and §8.157 as settled (§8.157 settled during this window, `09f177e7d`). Gate 23 of 25 after this window (`close_source.py --position`).
- **Order of work (Rulebook v1.5 §3):** read and closed; earlier-use search; drafted; checks; draft committed with a draft event; then step 1 dispatched. The step-2 brief follows C165's settlement (W9).
- **Deviation (reading record).** `close_source.py --start` was run for S0614–S0616 before they were opened, but S0617, S0618 and S0619 were opened and read whole before their start was recorded; their starts were recorded after reading, and their closes carry the note "start stamped after reading" (STAGE-EVENTS, `reading` rows). Their READ-LOG intervals therefore do not measure reading time. No content consequence; recorded, not corrected.
- **Lineage:** Session 1 (S0614–S0617) and Session 2 (S0618–S0619) of one review programme; each session one voice, Session 2 reading Session 1 (§8.155; §8.157). The underlying files S0365–S0368 are advisers' answers to one prompt (S0363, S0365, S0366 (A)) and to one commission (S0367, S0368 (A)) in one conversation (§8.89–§8.92 lineage).
- **Similarity (K9):**

  | Source | Highest containment | In | Note |
  |---|---|---|---|
  | S0614 | 14.9% | S0365 | its own source |
  | S0615 | 23.0% | S0366 | its own source |
  | S0616 | 16.5% | S0367 | its own source |
  | S0617 | 20.1% | S0368 | its own source |
  | S0618 | 2.9% | S0614 | |
  | S0619 | 7.8% | S0612 | S1-F010, the finding it challenges |

  Quotation of the sources they report; not copies.
- **Earlier-use search:** the underlying files mapped through the allowed list (S0365 `112155`, S0366 `112855`, S0367 `113410`, S0368 `113645`); homes read: §8.89 lineage, C1–C5 (L5–64); §8.90 lineage and C1–C5 (L5–60); §8.91 lineage, C1, C2 (L5, L33–53); §8.92 lineage, C1–C3 (L5, L29–56); §8.88 claim headers and lineage (L5); §8.86 C5 (L63–); §8.87 C5 header and L60; §8.154 C1 header; §8.102 C2 header; §8.158 C3 (L47–51, draft); THEORY-MAP L7 (adviser). By meaning: "a question and an assertion cannot contradict" (no earlier home found; stated as [Ded] in C2 with its premise).
- **Consulted (read in order earlier), at targeted lines, to locate Session 1's quotations:** S0365 L258–266, L299, L323, L441, L657–672, L864, L888–932, L951, L1085, L1601, L1777, L1850; S0366 L17, L225, L235, L282, L299; S0367 L14, L739, L1474; S0368 L244, L255, L524, L585–586 (fixed-string `grep -n -F`, one file at a time; the lines named are those cited in §8.160).
- **Bearing on drafts in review (W9, pointers only):** C1's last bullet points to §8.158 C3 (draft): the missed-structure pattern weakens from S1-F012 on. C2's S0619 bullet notes that S0619 reaches "not a reversal" by another route than §8.158 C3. Both are for C164's settlement; §8.158 is not edited.
- **Open questions and forks (W10):** T0-03b reached as input (C2; .4); T9-14 named (.4); the others independent. No new open question in the TODO.
- **Unhomed contributions (§2 step 1b):** none. The preserve/perform asymmetry (S0614 L71–75) is homed in direction (§8.89 C1, C4; §8.90 C1).
- **v1.1:** `20260822-1402` is not on the allowed list and was not opened; S0615's Q2 and S0617's §9 tension are not assessed (C1).
- **Checks:** CHECK-REPORT.md: R1 0; R2 11 tier D in scope; Q 0; M 64 resolved, 0 unresolved; QC 0 flags after two hand fixes (H C1 "in part" carried into the S0616 verdict; R C2 "only" carried into the map line); T 0. Index row and map line checked by hand before the QC flags.
- **Project-rule influence (K10):** none.

## Self-found defect after step 1 (2026-12-02; the draft is not edited before review)
- **S0619 line anchors offset by +76.** S0618 and S0619 were read in one `cat -n` call, so S0619's numbers ran on from S0618's 76 lines. Every S0619 anchor in §8.160 is 76 too high; S0614–S0618 anchors are not affected (read alone, or first in the call). Found after the C164 W1 report (W1-01) named the same mechanism for §8.158. Corrections, to be applied at settlement: L87→L11; L95–98→L19–22; L107→L31; L109→L33; L113–117→L37–41; L121→L45; L125→L49; L129→L53; L133→L57; L137–139→L61–63; L143→L67. Each checked against the inventory's anchors (STEP1-INVENTORY-W1.md, S0619 items 1–10).
- **Method deficiency (finding, not a rule change):** the quote check (Q) checks only anchor-form quotes, so house-form line references are unchecked mechanically; and reading several files in one numbered listing produces run-on numbers. Recorded for the gate report.

**Annotations at settlement (2026-12-02; W1-17, W1-19, W1-14).** (1) The unhomed line above ("none") stands for new entries, but S0615 L117–124 re-reaches the open unhomed T8-07 (added to its evidence). (2) The preserve/perform asymmetry's content is homed; its use as "a reusable exclusion test" is not adopted (RESEARCH-PURPOSE tests 1 and 3; §8.87 C5). (3) The S0619 correction table was applied in v2 and every anchor checked against S0619 alone. (4) The W9 pointer to §8.158 C3 now cites it as settled; the reconciliation is in §8.160 C2.

**Annotations at consolidation S0597–S0621 (2026-12-02; D-10 (a) = D2-20).** The section's status line (§8.160 L5) is restated in the house form; the draft hash `b9f709621` and "committed before step 1" are removed there (they stand in STAGE-EVENTS.tsv and SETTLEMENT.md), and its anchors note moves here, verbatim: "*Anchors:* the draft's S0619 line numbers were 76 too high (S0618 and S0619 read in one listing; self-found, WINDOW-NOTES); all are restated here against S0619 itself and checked." The self-found defect above records the same read.
