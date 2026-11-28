# Window C118: measures, step 8, checks

*2026-11-28. Sources: S0428, S0429 (allowed list; disk status `match` each). A mixed window under W2/W3 (two sources; S0430 would pass the 4,000-line cap). New: §8.112 (C1 application; C2 supporting/viewpoint; C3 record and supporting/viewpoint; §8.112.3, one line each, W8). No new concept. Consolidation gate: 2 of 25 by `close_source.py --position`. The first window under W10 (continuous reading) and K5 (stage timing, `STAGE-TIMES.md`), K7 (mechanical checks) and K8 (two commits).*

| Measure | Value |
|---|---|
| Sources | S0428 56 lines; S0429 3,374 (3,430) |
| Depth | full, each (the Professor) |
| Time (K5) | `STAGE-TIMES.md` |

## Open questions (W10)
- B-05: independent (no register status change; no cited concept INVALID). C3 supplementary pass: independent (a check; no definition changed). D-05: answered, not relied on.

## Step 8
- **Dependencies:** C1: §8.106 C1; §9.10 L33; §9.13 L52, L104; §9.16 L93; §9.18 L111; §9.18.5; §9.20 Th3; §1.2; §1.6; §0.1; Ch. 2 §2.8.4, §2.8.6, §2.11; §8.88 C2 (iii); §9.13 R2 (d); T9-18; T0-07; §8.101 C1. C2: §8.110 C2; §8.106 C2; §8.109 C1; T9-20. C3: §8.100 C3, C4; §8.101 C3; CON-0127; CON-0120; §8.97 C2, C3; §8.98 C1; §8.76 C4; §8.06 C1; §8.75 C5; §8.108 C2; §8.78 C2. §8.112.3: as its lines cite.
- **Procedure:** read and drafted under W10, with the C3 supplementary concordance pass on S0403–S0427 running (an additive check, R5); line references in S0428 checked against the file before commit (eleven corrected by one or two lines).
- **Role tags (W8):** as above; reports and mappings split.
- **K7 mechanical checks (`tmp/tools/mechanical_checks.py --files <§8.112> <08.00-index> --reviews`):** § references 405 resolved, 0 unresolved (121 other address forms counted, not checked); duplicate section numbers 0; duplicate subsection numbers 0; window folders with a report: 112, every finding with a disposition (after the tool was taught range notation, "W-11 – W-20").
- **R2 (`undefined_terms.py --no-corpus --scope 08.112`):** tier A lists whole-book identifiers; of §8.112's, REPAIR-001 added to the estate-codes list. **R3 (proposed):** none.
- **Quote check:** `corpus_quote_check.py`: 0 bracketed quotations; quotations carry their line references, "in meaning" where paraphrased.
- **Register:** `register_home_check.py`: 0 flags.
- **Outside authors:** the volume's editor and contributors by role; titles, eponymous terms and named lenses stay.
