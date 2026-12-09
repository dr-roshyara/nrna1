# 45: Step 7, slice 7.2 — PostgreSQL concurrency and isolation (D-519)

## Scope and authority
- **D-519** (the Principal, 2026-12-08): GO for slice 7.2 only, test-only, under plan Rev 2.1 (D-513; J-8 (a)), §C.2 items 10–12, §D 7.2.
- **Baseline:** worktree `ab3809d81` (slice 7.1).
- **No production file changed.**
- **Engineering briefing:** the plan's `ff4529f06f4544918696dab4e96e3b6b` (no new EKS input).
- **Risk tier:** R0 (a new test file), as plan §E.

## A. Files
| File | Change | sha256 |
|---|---|---|
| `tests/Feature/Contexts/Organisation/Import/ImportConcurrencyIsolationPostgresTest.php` | new: 4 tests, plus the one-shot test-only override `InterleaveRecorder` | `dbffe1c9b33752369a4dc754fe83325d413c6e0f38517f1d5236205818a678f3` |
| `developer_guide/organisation/13_…md` (part 5), `00_index.md` | guide | — |

## B. The tests (isolated harness, the pinned image `postgres:15@sha256:7da5d534…`): `Tests: 4, Assertions: 39, Deprecations: 1`, `suite.exit` 0
| Test | Staging | Result proven |
|---|---|---|
| the two-connection race (C.2 item 10) | a second connection on A's database (its own backend) acquires the package's session lock through `PostgresSessionImportLock` | the handler answers `run-in-progress`; no run, intent or person is recorded; after the second backend's release, a run is `completed` / `recorded` |
| two packages, **interleaved** (C.2 item 11(a), C678-4) | `pkg-one`: r-001 (`M-6001`), r-002 (`M-6000`); `pkg-two`: r-001 (`M-6000`). The one-shot `InterleaveRecorder` runs `pkg-two`'s whole import on `pkg-one`'s first S-4 call, disarming itself first | `pkg-two` `completed` / `recorded`; `pkg-one` r-002 `changed-since-attestation` with reason `member-number-held-by-another-record` (S-3's refusal, reached after re-validation had run); `pkg-one` r-001 `recorded`; **one** holder of `M-6000`; 2 memberships |
| two packages, **sequential** (C.2 item 11(b)) | both attested, then run one after the other | `seq-two` r-001 `changed-since-attestation` with reason `number-already-held` (re-validation, before S-3); no person recorded for `seq-two`; one holder of `M-7000`; 1 membership |
| isolation (C.2 item 12) | B first gets its own organ, zone, package and completed import (B's `org_memberships` count > 0); then A imports a package with the same member number `M-8000` | every base table of B's database, compared by `count(*)` and an md5 over its ordered rows, is identical before and after; A's row `recorded` |

**GREEN-at-once, declared (plan §F):** the tests prove existing behaviour. Their proof is §C.

## C. Planted faults (a temporary worktree at `ab3809d81` with the new test file; each fault applied, the test file run in the harness, the file restored and its hash checked; the worktree removed; no repository file edited)
| # | Fault | File (before hash) | Mutated hash | Killed by |
|---|---|---|---|---|
| F72-1 | `return $ok ? new ImportLease($organisation, $package) : null;` → `return new ImportLease($organisation, $package);` (a lease granted while another backend holds the lock) | `PostgresSessionImportLock.php` (`f6e0fc3179fd3ef03de8e29585acae66799c2c7dce92aef6dcafe6cd14633453`) | `1d9bb41d66370bf95847bc5f4014f52eb6c564f4619a4c279e1e6c52ccfbd815` | the race test (1 error) |
| F72-2 | `'member-number-held-by-another-record' => 'final:changed-since-attestation'` → `'wait:person-store-unavailable'` | `ImportRowExecutor.php` (`015fc340…`) | `529789150ef8623f681fd6f6e23c4561d37a21eef154620014fa486469cc0022` | the interleaved test |
| F72-3 | the re-validation `if (!isset($kept[$row]) && !($now[$row] ?? null)?->kind->isImportable()) {` → `if (false) {` | `ImportRowExecutor.php` | `f25dfcbe8159972bdd16840e7fbd057530ac6299926103267694e1716554d0dc` | the sequential test |
| F72-4 (test-side, plan C.3 item 4) | the isolation check fingerprints **A** instead of B, before and after | the test file (`dbffe1c9…`) | `3f4c072f50bdd2652d6dac86d8b51abe92b9c11b53dad43b30b276dd98c1e23d` | the isolation test: A's database changes, so the check is not vacuous |

**Disclosed:** F72-4 is a fault in the test, not in production. No single-line production fault was found that makes A's import write into B's database without breaking routing as a whole. The check's power is therefore shown by pointing it at the organisation that does change.

## D. Regression
- **Organisation PostgreSQL directory** (the harness, the pinned image): `Tests: 248, Assertions: 1104, Deprecations: 1`, `suite.exit` 0. That is 244 before, plus 4.
- **Not run:** unit and Architecture (no unit, architecture or production file changed).
- **`bootstrap/cache/services.php`:** restored after the runs; not committed.

## E. Next
The independent review of Step 7 (slices 7.1 and 7.2; J-6), then the Principal's decision. Slices 8.1 and later need their own GO.
