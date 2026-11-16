# PBDIGIT-369 G-M2 evidence (2026-11-16)

**Status: implemented and tested in development. Not Principal-accepted; production gated by P-1, P-3, PBDIGIT-359.**

| File | What | Result |
|---|---|---|
| `01-http-red-9.txt` | `GeographyPublicationsHttpTest` before the routes existed | **RED: 9 failures** |
| `02-http-green-19.txt` | the same 9, plus M1's `GeographyExplorerHttpTest` (10) | **GREEN: 19** |
| `03-read-model-postgres-14.txt` | `PostgresGeographyReadModelTest`, including `publicationsConcerning` and the trigram index | **GREEN: 14** (its RED was a PHP fatal: the adapter lacked the new port method) |
| `04-full-cluster-594.txt` | full isolated cluster (pinned `postgres:15@sha256:7da5d534…`) | **OK, 594** (583 + 2 + 9) |
| `05-http-after-g07-test-10.txt` | `GeographyPublicationsHttpTest` after adding the "more than twenty" test | **OK, 10** |
| `06-mutation-run1.txt`, `mutation-check-gm2.php` | 10 copy-load mutants | run 1: 8 killed, G06 and G07 survived |

## Not in files (from the session)

**Tests and RED runs:**
- **Unit (`PublishedGeographyTest`):** RED 3 errors → GREEN 19. Geography unit suite: 317 OK.
- **Mutation run 2,** after adding `test_a_place_with_more_than_twenty_publications_…`:
  - **G07 killed**; G01 … G05 and G08 … G09 killed again;
  - **G06 SURVIVED, argued equivalent:** positions are gap-free up to the knowledge (G-4a), and the controller returns 404 for a publication after `{position}`, so `publicationsSince(n − 1, k, 1)` can only return position `n`. The check stays as defence in depth.
  - **G10 (unit)** killed in run 1.
- **The full cluster ran before the "more than twenty" test was added;** that test ran on its own (file 05).

**Regression suites:**
- **Database-free set:** 1208 OK.
- **Architecture suite:** 369, **4 failures = the known Election ones (PBDIGIT-358), unchanged; not passes.**
- **No architecture guard was changed.**
