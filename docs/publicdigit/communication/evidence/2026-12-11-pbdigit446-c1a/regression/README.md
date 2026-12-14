# Regression (plan §11 A6; §12)
- Final run (all C-1a changes, incl. guides and README): `php -d memory_limit=-1 vendor/bin/phpunit --testsuite Architecture --do-not-cache-result --log-junit <scratch>/regression/architecture.xml`
  → `architecture.txt`, `architecture.xml`, `meta.txt` (exit 2: 1263 tests, 72 errors, 1 skipped). `bootstrap/cache/services.php` restored afterwards.
- `by-name-comparison.txt` — JUnit by test name against `../baseline/architecture.xml`: 0 missing, 0 status changes, 632 new tests (all
  `CommunicationDependencyScanTest`) all pass; `BoundedContextMapCompletenessTest` 7/7 pass; 705 Communication tests pass.
- `vs-k4a3-reference.txt` — the 72 errors are exactly the names in `docs/publicdigit/organisation/evidence/2026-12-09-pbdigit445-k4a3/arch/arch-failing.txt`.
- `*-pre-docs.*` — an earlier full run after step 5, before the guide/README edits: same counts and the same by-name result.
- `standalone-*.txt|xml` — both test files with `--no-configuration --bootstrap vendor/autoload.php`: OK (632) and OK (73).
- `knowledge-lint.txt` — `npm run knowledge-lint`: "All documents pass" (37 governed documents), exit 0. No separate npm context-map
  script exists; the context map is checked by `BoundedContextMapCompletenessTest` in the suite above.
