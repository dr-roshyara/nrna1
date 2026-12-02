# C164 (S0603–S0612): window notes (administration)

*Section: §8.158. Hand-written: this file, W10-DEPENDENCY.md, SETTLEMENT.md. Generated: CHECK-REPORT.md and the briefs (`window_briefs.py`, corrected by hand to Rulebook v1.5 as at C162 and C163). Dates in the book are local (2026-12-02); stamps are UTC.*

- **Window:** ten sources, S0603–S0612, **1,067 lines** (`wc -l`; the W10 record's "1,147" is an addition slip, its per-source counts each right; annotated here, the W10 record not rewritten; first committed in `ef095539f` with 1,147, corrected before step 1). They are a coherent series of short findings from one review programme (Rulebook v1.5 §3: up to 10 within the cap), reviewed in two commissions: W1 is S0603–S0607 (436 lines), W2 is S0608–S0612 (631 lines). Each source was started before reading and closed after it was read whole. The window was read during C162's step 2 and C163's step 1 (W9). It was drafted after C162 settled (`060ee15dd`) and while C163 was in step 2, so §8.156 is cited as settled and §8.157 as a draft in review. The gate stands at 16 of 25 after this window.
- **Order of work (Rulebook v1.5 §3):** read and closed; earlier-use search; drafted; checks; draft committed with a draft event; then step 1 dispatched (W1 and W2). The step-2 briefs are generated only after C163 settles (W9).
- **Sources already read:** every underlying document maps to an allowed source the book read in order:
  - S0205 (§8.32);
  - S0321 (§8.70);
  - S0361 (§8.86);
  - S0362 (§8.87 C1, a duplicate);
  - S0363 (§8.87);
  - S0364 (§8.88);
  - S0187 and S0191 (lists A and B, §8.28; §8.155 C2);
  - S0568, S0581 and S0526 (the Phase 2 thread, §8.150–§8.154).

  v1.1 (`20260822-1402`) is not on the allowed list and was not opened. S0612 was consulted earlier in a branch; it is now re-read in order.
- **Consulted:** S0321 L13, L325 and L606–622, and S0363 L244, L367 and L1000–1016, to check S0608's and S0611's readings. Both were read in order earlier.
- **Bearing on settled §8.156:** S0607 bears on §8.156 C3. C2 records it as a pointer, and §8.156 is not edited (W9; noted in the C162 settlement).
- **Similarity (K9, `source_similarity.py`, highest containment):**

  | Source | Highest | in | Note |
  |---|---|---|---|
  | S0603 | 10.4% | S0205 | its own source |
  | S0604 | 3.5% | S0603 | |
  | S0605 | 5.5% | S0603 | |
  | S0606 | 3.0% | S0603 | |
  | S0607 | 2.8% | S0594 | |
  | S0608 | 6.2% | S0321 | |
  | S0609 | 18.1% | S0361 | |
  | S0610 | 12.3% | S0362 | 12.3% in S0361 too, the part copy |
  | S0611 | 22.5% | S0363 | |
  | S0612 | 8.6% | S0364 | |

  Each finding quotes its source; none is a copy.
- **Earlier-use search:**
  - By each underlying source's S-ID (sections citing it) and by role:
    - member lists and intersections: §8.155 C2;
    - independence and persistence: §8.06, §8.154 C1, §8.156 C1;
    - absence and need: §8.155 C1;
    - Adjudication ≠ Execution: §8.86 C4;
    - History ≠ Provenance ≠ Audit Log: `book_search.py` found nothing lexically; §8.86's earlier-use note led to §9.15 L239;
    - composite files: the lineage lines of §8.70 and §8.86–§8.90;
    - the equilibrium and God Aggregate: §8.87 C5, §8.102 C2.
  - `book_search.py --meaning` on a list that mixes things with constraints: no home.
  - Homes read: §8.32 C5; §8.70 L3–6 and C2; §8.86 L5–9 and C1–C4; §8.87 L3–7 and C1–C2; §8.88 L3–6, C1, C2, C5 and .3; §8.89 and §8.90 lineage; §8.102 C2; §8.154 L23–24 and L44; §8.155 C1–C2; §8.156 C1–C3; §9.15 L239.
- **Open questions and forks (W10):** T0-03b reached as input, not assessed; T8-06 reached (two instances); the others independent. No new open question in the TODO.
- **Unhomed contributions (§2 step 1b):** none. The method observation (C3) is a record of the estate. The equilibrium's open term ("the aggregate invariant") stays the source's open question.
- **Observation for OQ-4 (not a deficiency finding):** a reader that counts by finding and not by voice records within-conversation replies as separate positions. The book's lineage line per file avoids this. One programme, one occurrence in the book's reading; no rule drawn.
- **Project-rule influence (K10):** none.
- **Checks:**
  - R1: 0 flags.
  - R2: tier A/B/C 0; tier D 13.
  - Q: 0 anchored quotes; house form, with line references in parentheses.
  - M: 109 resolved, 0 unresolved.
  - QC: 0 flags after two hand passes. The first run gave 7 flags; all were confirmed and corrected:
    - V C1 "in part", "only" and "for layer": carried into the header;
    - H C2 "in direction" and "only": carried into the verdicts;
    - V C2 "in part": carried into the header;
    - H C3 "in direction": carried into the verdict.

    The second run gave 2 R flags (index and map without "in part"); both were corrected.
  - T: 0.
- **Self-check before commit (the Professor):**
  - Two passages corrected before the checks: S0603 L21's quote restored to "probably will **not**", and the "position change" sentence split so that two prompts are not merged.
  - S0363 L1013 verified.

**Annotations at settlement (2026-12-02; W1-15, W2-03, W2-20).** (1) The W10 record lists §8.157 as "independent; input only", yet C1 relied on §8.157's draft C1; harmless, since C163 left those citations unchanged. (2) The ten sources were read in three concatenated numbered listings ([S0603–S0607], [S0608–S0610], [S0611–S0612]) within 48 s of logged reading; "read whole" holds for content, not for single-file line numbers, which ran on across files (W1-01, W2-01). (3) "Unhomed: none" was wrong: History ≠ Provenance ≠ Audit Log is unhomed (T8-07).

**Annotations at consolidation S0597–S0621 (2026-12-02; F16, C2-02 = F21).** (4) The section's status line (§8.158 L5) is restated in the house form; the draft hash `ef095539f` and "committed before step 1" are removed there (they stand in STAGE-EVENTS.tsv and SETTLEMENT.md), and its anchors note moves here, verbatim: "*Anchors (W1-01, W2-01):* the draft's line numbers for S0604, S0606, S0607, S0609, S0610 and S0612 were offset by whole files (a concatenated read); all are restated here against the single files and checked." Item (2) above records the same reads. (5) Item (3)'s "unhomed" is restated: S0361's body (L74) puts history and provenance in the kernel and the audit log outside it as a mechanism; homed in part, the kernel-scope question open (T8-07 restated).
