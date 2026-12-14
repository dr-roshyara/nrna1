# RED — CommunicationDependencyScanTest against the declaration-only stub (plan §7 (1), PR-D)

- HEAD: e7eff1caee050b19d5210465cb30dd817d86d736 + uncommitted changes (stub `tests/Architecture/Support/CommunicationDependencyScan.php`,
  new `tests/Architecture/CommunicationDependencyScanTest.php`, two declaration-only constants `CONSUMER_ALLOWLIST = []` and
  `GOVERNANCE_ADMISSION = null` added to `tests/Architecture/CommunicationBoundaryTest.php`; no logic changed there).
- Command: `php -d memory_limit=-1 vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php --do-not-cache-result --log-junit <scratch>/red/red.xml tests/Architecture/CommunicationDependencyScanTest.php`
- Exit status: 1. Result: **Tests: 632, Assertions: 680, Failures: 595, Errors: 0.**
- Failing reasons (from `red.xml`, classified in `red-classification.tsv`):
  - 592 failures "not detected: expected `<rule>` …; reported: []" — every negative case of the matrix (N, F-N, CE, §6 named tests,
    fixture-dependent cases, and the planted fixtures of L1, L3, L4), each failing on its asserted rule;
  - 3 failures on missing data in the stub: L2 (`PROHIBITED_INVENTORY` has 0 entries, expected 28), L6 (`DOMAIN_FUNCTIONS` has 0,
    expected 129), L7 (`parameterPosition()` returns null).
- 37 passes, all vacuous or environmental: the 34 positive cases (P1–P9, F-P1–F-P10, CE-11/CE-12 positives, F10 (h)/(i) positives,
  N31c) and `test_shared_alias_allowed` pass because the stub reports nothing; L5 (approved extensions loaded) and L8 (runtime locale
  check of the admitted conversions `F h H`, which depends only on PHP and the scan's declared conversion set) pass on this machine.
- No failure is an error: the RED is behavioural (PR-D).

# RED — the boundary test's changed expectations (plan §7 (3); PR-D "RED for any changed expectation before the change")
- The classification of every existing assertion was written first: `assertion-changes.md` (67 planted remapped; 4 inverted —
  lines 240, 263, 265, 268; 4 remapped — 250, 251, 254, 255; 8 kept; tree tests remapped; existence test kept).
- Then `CommunicationBoundaryTest.php` was switched to the scan and run with the **stub** loaded before the autoloader
  (`stub/bootstrap-stub.php`, `stub/CommunicationDependencyScan.php` = the step-2 stub):
  `php -d memory_limit=-1 vendor/bin/phpunit --no-configuration --bootstrap <scratch>/red/stub/bootstrap-stub.php --do-not-cache-result --log-junit <scratch>/red/boundary-red.xml tests/Architecture/CommunicationBoundaryTest.php`
- HEAD e7eff1cae + uncommitted changes. Exit status 1. **Tests: 73, Assertions: 146, Failures: 70, Errors: 0** — the 67 planted
  cases and the three methods with remapped/inverted assertions fail on "not detected" / on the expected rule-4 list; the
  existence test and the two tree tests pass vacuously (the stub reports nothing). Output: `boundary-red-output.txt`.
- GREEN with the real scan: `../green/boundary-green-output.txt` — OK (73 tests, 154 assertions).
