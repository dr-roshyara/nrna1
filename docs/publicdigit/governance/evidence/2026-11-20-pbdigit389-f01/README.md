# Evidence: PBDIGIT-389 S3-1c F-01 correction (2026-11-20)

**Status:** implemented and tested for development and test (D-337); **not committed, not reviewed, not accepted.** Produced by Session A. Throwaway PostgreSQL 15 cluster (`scripts/testing/membership-pg.sh`, image pinned by digest); real organisation databases; the development database and `.env` never touched.

| File | Shows |
|---|---|
| `01-br-a-red.txt` | Option A RED: BR-A2 … BR-A5 fail (a late office/term is recorded) |
| `02-pipeline-red.txt` | A2 RED: the decision and commit are not inside `decide()` |
| `03-races-red.txt` | races RED 6/7: command 2 never waited; both commands recorded (probes P1, P2; D-12 broken in T4); T3 held only by the version check |
| `04-governance-postgres-green.txt` | all Governance PostgreSQL tests after the fix: 42 OK |
| `05a`, `05b` | the race file again, runs 2 and 3: 7/7 OK |
| `06-full-isolated-cluster.txt` | every PostgreSQL suite: 671 OK |
| `07-architecture.txt` | 395 tests, the 4 known Election failures |
| `08-deptrac.txt` | 0 violations |
| `09-mutation-summary.txt` | Domain + Application: 826 / 799 killed (no survivor outside the triaged set) |
| `10-verify-sh.txt` | all gates passed |
| `11-fr1-red.txt` | F-R1 RED: a foreign-scope office in an ended committee answered `organ_ended` |
| `12-fr2-red-and-fr6-fr7-first-run.txt` | F-R2 RED (a nested decide was accepted); the F-R6 and F-R7 tests passed on first run (behaviour existed) |
| `13-race-file-green.txt` | the race file after the corrections: 10/10 |
| `14-fr6-fr7-mutants-killed.txt` | with the READ COMMITTED line removed and the term path reordered (both reverted after): the three tests FAIL |
| `15-governance-postgres-45.txt` | all Governance PostgreSQL tests: 45 OK |
| `16-architecture.txt` | 395 tests, the 4 known Election failures |
| `17-fr4-red.txt` | F-R4 RED (2026-11-21): the interim UnitsAsAt asked the registry (9 of 11 fail) |
| `18-fr4-green.txt` | after D-339 option 3: 11 OK (before the refactor removed one duplicated test; now 10) |
| `19-governance-postgres-45-after-fr4.txt` | Governance PostgreSQL 45 OK after F-R4 |
| `20-architecture-after-fr4.txt` | 395 tests, the 4 known Election failures |
| `21-fr4-final-10.txt` | the final InterimRootUnitsAsAtTest after the refactor: 10 OK (re-review finding 5) |
| `22-deptrac.txt` | deptrac on the final tree (2026-11-21): 0 violations, 0 errors |

Personal paths are redacted (`<repo>`, `<home>`, `<scratch>`). `SHA256SUMS` covers every file except itself and this README.
