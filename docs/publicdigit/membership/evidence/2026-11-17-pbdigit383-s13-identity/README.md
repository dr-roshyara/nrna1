# PBDIGIT-383 S-13 identity evidence (2026-11-17)

The identity tests were written **after** the D-285 code (no RED run); they are validated by mutants.

| File | Result |
|---|---|
| `01` | baseline: 20 security tests OK at `13927acd6` |
| `02` | `LegacyCommitteeManagementHardenedTest`: **17 OK** (member scenarios A–D by the bound model identity; committee identity; soft deletion; D-286 persisted + invalid input) |
| `03` | mutant without `scopeBindings()`: **killed** (4 fail) |
| `04` | mutant with the `tenant` scope left on `members()`: **killed** (scenario A) |
| `05` | all security route tests: **26 OK** |
| `06` | route-touching suites + `VoterSlugFeatureTest`: 14 failing, **all pre-existing / stale / tracked debt** (classified in the session report); no new failure |
| `07` | architecture: 369, the 4 known Election failures only |
