# 04 — Step 1 regression and plan compliance

Branch organisation/s5-thin-import-coordinator at d6ffd1d79 (base 331270ee6); tested-code hash (app/ + tests/): d150345caa382962

- All Step 1 tests: OK (90 tests, 113 assertions)
- Organisation unit: OK (252 tests, 577 assertions)
- Architecture suite (worktree): Tests: 469, Assertions: 2861, Errors: 72, Deprecations: 4, PHPUnit Deprecations: 5, Skipped: 1. — the 72 errors are the known worktree baseline (SQLSTATE[08006], no PostgreSQL outside the harness); 0 failures (ratchet, layer rules and boundary guards unaffected by the new Application import of ramsey/uuid, which RootUnitIdentity already sets precedent for).
- PostgreSQL: not run — Step 1 has no database code (persistence is Step 3).

## Plan compliance (Rev 2.1)
- §6.3: typed tree; printable-ASCII names; refusals (invalid UTF-8, non-ASCII/control/empty/duplicate names); exact flags; vectors incl. U+2028/2029, every control character, DEL, astral, {"0":"x"}, {} vs []; RFC §3.2.3 as a refusal vector (S5V-2); golden fp(P)/fp(V). Never claimed as unrestricted RFC 8785.
- §5.0 / §6.1: P and V schemas exactly as specified; reason always present; V names fp(P).
- §6.7: namespace fixed; length-prefixed encoding; labels person-key/member/fact/s4-key; keys 's5:'+uuid (39 chars); O lower-cased; derivation in Application.
- Not built (later steps): Domain P/V, the Application port PackageFingerprint, persistence, migration, lock, attestation reads, execution, report, guards, PostgreSQL end to end.
- Synthetic .test data only (caveat E).
