# PBDIGIT-354 D-262 evidence (2026-11-16)

| File | What | Result |
|---|---|---|
| `01-unit-red.txt` | use-case tests | **RED: 4 errors** (`targetPersonRef` missing) |
| `02-unit-green.txt` | use-case tests | **GREEN: 28** |
| `03-parser-red.txt` | parser tests | **RED: 2 failures** |
| `04-units-green.txt` | use case and parser | **GREEN: 49** |
| `05-postgres-9.txt` | `PostgresPushedPartTest`, including the D-262 test | **OK, 9** (the D-262 PostgreSQL test was written after the unit-level implementation: **no RED run**) |

- **Database-free set:** 1215 OK.
- **Architecture suite:** 369, the 4 known Election failures unchanged; not passes.
