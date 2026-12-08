# Handover to the next session (from S0622)

*2026-12-02, the Professor, at the end of the session that read S0597–S0621 (windows C162–C168) under Rulebook v1.5 and stopped at the consolidation gate (25 of 25), as the S0597 commission asks. Experiment X-1 (a fresh Professor session per span). This file decides nothing: where it differs from the decision record, Rulebook v1.5 (`03-methodology/RULEBOOK-v1.5.md`), `REVIEWER-INSTRUCTIONS.md` (with amendments A1–A5) or the settlement records, those win.*

## 1. Where the book stands

- **Reading position:** S0621; next S0622. **The consolidation S0597–S0621 is settled (2026-12-02; §8 below).** Reading resumes at S0622 in a fresh session (X-1), on the Principal's approval. *(Before the settlement: the gate stood at 25 of 25 and `close_source.py` refused the next source; with `SETTLEMENT.md` in place, `close_source.py --position` reports "consolidation gate: 0 of 25 read in order since the last settled consolidation (S0621)".)*
- **Sections:** §8.156–§8.162 (C162–C168) all **settled**; window states in §2 below. No new concept in S0597–S0621. Every window of the span is settled; the consolidation S0597–S0621 can open on a settled book.
- **Rotation:** the next rotation row of `manuscript/BOOK-OUTLINE.md`, chosen when the consolidation opens.
- **Carried items:** `manuscript/review/CARRY-TO-S0622-S0646.md` (items 1–13), written at the settlement; it replaces `CARRY-TO-S0597-S0621.md` (closed items listed at its foot).

## 2. Window state at handover

| Window | Section | State | Next |
|---|---|---|---|
| C165 (S0613) | §8.159 | **settled** (2fc1bc280; 17 findings, 3 high) | — |
| C166 (S0614–S0619) | §8.160 | **settled** (294808ce1; 21 findings, 4 high; S0619 anchors restated; F009/F010 reconciled with §8.158 C3) | — |
| C167 (S0620) | §8.161 | **settled** (05c362b30; 42 findings from two reviewers, 7 high; §8.159 L43 restated) | — |
| C168 (S0621) | §8.162 | **settled** (a23fc7bd1; 17 findings, 2 high; §8.160 pointers restated, C166 erratum) | — |

*(Final state, 2026-12-02. Settled windows of the span: C162, C163, C164 c57aabf8d, C165 2fc1bc280, C166 294808ce1, C167 05c362b30, C168 a23fc7bd1.)*

## 3. Order of work (Rulebook v1.5 §3)

As HANDOVER-S0597 §2: W10 → read (start, then close) → earlier-use search → draft → checks → commit the draft with a draft event → step 1 → step 2 → settle. Generate the next step-2 brief only after the current window settles (W9). Every window of this span recorded its draft event before step 1.

## 4. Findings for the consolidation (method deficiencies and tool defects; no rule or experiment changed)

1. **Concatenated reads offset line anchors (method deficiency; high).** Reading several sources in one numbered listing ran line numbers on across files. It produced every anchor defect of §8.158 (C164 W1-01, W2-01: S0604 −125, S0606 −57, S0607 −147, S0609 −98, S0610 −217, S0612 −140) and, self-found, §8.160's S0619 anchors (+76). From C167 on, each source was listed alone and quotes were checked mechanically against their cited lines (a scratch script). Rulebook v1.5 §3 says "read whole" and is silent on the listing form; a finding, not a rule change.
2. **The quote check covers only anchor-form quotes (tool limit).** CHECK-REPORT's Q check reported 0 for house-form quotes, so it could not catch (1). A house-form anchor check found 0 misses in §8.161 (after four fixes), §8.162 and §8.158 v2.
3. **`window_briefs.py` emits v1.4 templates (tool defect).** Every brief of this span was hand-written to v1.5 from an earlier corrected brief.
4. **The qualifier check misses body and plain-language drops (tool limit; known).** C164's reviewers found five hand drops with QC 0. Header-versus-verdict and restatement flags were useful at C167, C168 and the C164 settlement.
5. **Commands chained with `;` ran after a failure (administration).** At C166 a dispatch row was appended before the brief existed; recorded with a correction row, not deleted.
6. **Late start stamps (deviation, C166).** S0617–S0619 were opened before their starts were recorded; recorded in WINDOW-NOTES and the read-log notes.
7. **Settled text to correct at the consolidation (R3):** §8.156's line ranges (C163 W-17); §8.157 L38 missing "[Int]" from §8.153 C1 and L39's lowercase sentence start (C164 W2-19).
8. **Role criteria:** a general [Ded] about a hash test fits no supporting sub-type ("supporting, no sub-type fits", C164 W2-16); for the criteria's next revision (Rulebook §4). Further instances: C166 W1-16, C167 W1-19/W2-16, C168 W1-02.
9. **Unhomed entries open:** T8-07, History ≠ Provenance ≠ Audit Log (§8.158 C1). Further evidence added at §8.160 C1 (S0615 L117–124) and §8.161 C2 (S0620 L1347).
10. **Stale copy lists (brief defect, C165 and C166).** COPY-LIST-STEP2.txt was copied from C164's, so it did not list the sections drafted since; the C165 reviewer could run no tool. Regenerated from the current book from C167 on; a brief generator that emits v1.5 should build the list itself.
11. **A draft written while an earlier window is in review repeats that window's defects (C167).** Six of C167's seven highs were defects the C165 settlement had just corrected (lineage, act standing, homes). The settlement of the later window applied the earlier settlement first; for the gate: whether a draft should wait for the previous settlement, or carry a check list of it.
12. **Read stamps evidence order, not reading time (C167 W2-20).** A 1,776-line source closed 42 seconds after its start stamp; the stamps record start before reading and close after it, nothing more.
13. **Project-rule wording in a source (C168, K10).** S0621 L38's "standing rule" matches the project's instruction file and the Rulebook's evidence rule in wording; recorded as an influence on no verdict, and the agreement stated as with a method rule of probably shared origin.
14. **Settled text corrected in later settlements (R3, recorded in change log and errata):** §8.159 L43 (C167); §8.160 L3, L32, L40, L88 (C168; C166 erratum for its X-2 row on S0366 L11).
15. **Review scale:** C164 read ten sources (1,067 lines) in one window with two reviewers and drew 40 findings, 7 high; smaller windows (C165, C167, C168) were read with single-file listings. Later windows: C165 17 findings over 278 lines; C166 21 over 745; C167 42 over 1,776 (two reviewers); C168 17 over 80 (212.5 per 1,000): the rate falls with source length, so per-line rates do not compare windows of different size.

## 5. Lessons for drafting (from this span)

- **List each source in its own numbered read**, and check every house-form anchor against the single file before committing the draft.
- **One file is not one voice:** composite files hold an answer and an adviser's reply, sometimes three texts; the book's lineage line per file (§8.86–§8.92) is the reference. Being in one file or one conversation removes independence, not an opposition or a change of position (§8.158 C3).
- **Likelihood readings:** state the bound that is derivable (LR ≤ 1) and mark neutrality as an assumption (§8.158 C2).
- **A home is the book's distinction, not the book's record of the same file** (§8.158 C1, W2-03): a source table row at §9.15 is a record.
- **Read a truncated quotation whole before ruling on it** (§8.162 C2: S0367 (B) L737 completes S0621's fragment).

## 6. Pending with the Principal or the Governance Engineer

- *(Done: the consolidation S0597–S0621 was opened, reviewed and settled, §8.)*
- **The Principal:** approval to resume reading at S0622 (X-1, a fresh session); X-1's continuation; X-2's continuation after the Governance Engineer's evaluation.
- **The Governance Engineer:** the X-2, workload, X-1 and X-3 evaluations (in parallel; they inform the method, not the book); the tool defects in `CARRY-TO-S0622-S0646.md` item 9; the measurement of the qualifier check (item 2).

## 7. Files and rules

As HANDOVER-S0597 §5: the never-open list; no git history beyond `git rev-parse --short HEAD`; own paths only; neutral commit subjects ending "(no story applies)", with the co-author line; START-TIMES.tsv stays uncommitted. Agent transcripts for saving hand-backs are under the session's `subagents/` folder; `tmp/tools/save_handback.py` saves them verbatim with a sha256.

## 8. The consolidation S0597–S0621 (settled 2026-12-02) and the direction for the next span

- **Settlement:** `manuscript/review/CONSOLIDATION-S0597-S0621/SETTLEMENT.md`. Proposal `d8ffe6716` approved with the Professor's recommendations on Q1–Q9 (Q4 carried); stage 2 applied on the working book by three sequential Parts, R3 run on every accepted correction, X-2 rows kept (90). Highs corrected: A-01, A-02, B-01 (Ch. 2–3); F1, C2-02, D-01, D2-01, D-03 with D2-08 (§8.156–§8.162). T8-07 restated "unhomed in part"; T8-08 opened (S0617's two treatments of mutability).
- **What the consolidation found about drafting** (facts; method changes are the Governance Engineer's and the Principal's): settlement edits introduced defects the X-2 record did not catch (8 in edited text, 0 caught); dropped qualifiers fall mostly in index rows, map lines, block 12 and summaries; a coverage "missing" row is the place an omission shows.
- **The Principal's clarification of 2026-12-02: knowledge reconstruction and theoretical development** (a direction, not a rule; its homes are Rulebook v1.5 §0 mission, §2 step 1a extraction list, §2 step 1b unhomed contributions, §2 step 3 settled and home misapplied, and OQ-1 and OQ-2). **It applies from S0622.** Recorded verbatim by the Principal in the decision record; the Professor's record is `00-access/consolidations/S0597-S0621/PREPARATION.md`. Its text, as given:

  > The primary objective of corpus reading is not sentence-level improvement. It is to reconstruct, understand, extract, derive and systematically integrate the knowledge of each permitted source into its correct theoretical home. Work from each source's complete intellectual contribution:
  > 1. understand its purpose, argument, concepts, assumptions, mechanisms, models, qualifications and conclusions;
  > 2. extract its explicit and implicitly justified knowledge;
  > 3. reconstruct its derivations, keeping source assertions apart from your own conclusions;
  > 4. use existing theory as a prior, not a constraint: what does the source confirm, extend, refine, challenge or show to be incomplete?
  > 5. develop theory where the evidence justifies it, labelled Ded, Int or Hyp and reviewed;
  > 6. place each contribution by its conceptual responsibility, not by keyword similarity;
  > 7. integrate it, preserving provenance, derivation paths, qualifications, boundaries and open questions;
  > 8. verify that nothing was omitted or distorted.
  >
  > Sentence editing is subordinate. Do not claim complete reconstruction because every passage was read or cited.

  *Under the working form (§3):* the reconstruction subsection (.2) carries points 1–3 per source, with no book home in it; the claims carry points 4–7, with each placement by conceptual responsibility and its derivation path; point 8 is the coverage check against the window inventory before the draft event, and every contribution without a home is entered unhomed in TODO (§2 step 1b). The settlement of each consolidation reports on two dimensions, fidelity and correctness, and reconstruction and theoretical development (as at S0597–S0621, settlement proposal §5–§6). Completeness is never claimed from reading or citing (OQ-1, OQ-2 open).
