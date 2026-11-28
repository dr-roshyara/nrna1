# C128 (S0456): step-8 record and checks (K7), before W's step 1

- **Source:** S0456, read whole and closed with `close_source.py` full. Quotes checked: 0; failed: 0. Tag/register problems: none.
- **Order:** from `close_source.py --position`. Window of one source: S0457 would pass the 4,000-line cap.
- **Earlier-use search:** §8.121 (C127, in review) maps S0454, a report on the same book.
- **Source similarity (K9):** 0.4% (S0453).
- **Lessons applied:**
  - (iv)'s falsifier tested for the source's retention rule (§8.122.5).
  - Agreements state their enforcement status.
  - Report/mapping role splits.
- **Project-rule influence (D-T1):** none identified (header line).
- **Mechanical checks:**
  - `mechanical_checks.py --files 08.122`: 54 resolved references, 0 unresolved; dups 0.
  - `undefined_terms.py --no-corpus --scope 08.122`: no tier A, B or C candidate.
- **Rework after C127's settlement (W9, before W's step 1):** C1 and C2 were reworked to the settled §8.121 C2 (traceability agreed; g1 neither averages nor weighs) and C3 (item and entry identity, §8.104 C2). The index row and the map line were reworked with them (commit `781b33b90`).
