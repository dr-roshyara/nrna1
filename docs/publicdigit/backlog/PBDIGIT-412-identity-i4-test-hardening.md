# PBDIGIT-412: Identity I-4 test hardening (follow-up to the I-4 review)

**Status:** PROPOSED · recorded only; not authorised (D-365 (3)) (its own status) *(status line normalised by PDGE, 2026-12-14, on the Principal's instruction "fix the status lines now"; the story's own text below is unchanged)*

**Status:** NEW (created 2026-11-26 by Session A) · `PLANNED_NOT_AUTHORISED` · **Recorded only; not authorised (D-365 (3)).** Implementing it needs its own Principal go. · **Context:** Identity (and the Platform adapter's tests) · **Kind:** follow-up (tests, guard, evidence, clean-up)
**Found by:** the independent review of I-4, `docs/publicdigit/architecture/reviews/2026-11-26-pbdigit-349-i4-independent-review.md` (READY WITH NON-BLOCKING NOTES). **Parent:** PBDIGIT-349 (I-4 accepted, D-365).

## Why
I-4 is correct and accepted. The review found that some of its **evidence and guards** could be stronger. None of these is a defect in I-4's behaviour.

## Scope (when authorised)
| # | Finding | Work |
|---|---|---|
| MIN-1 | The R-1 guard (`tests/Architecture/IdentityActingRefGuardTest.php`) scans a hand-kept list of files, so a new class on the R-1 path is not checked automatically; it does not detect static memoisation or framework helpers (`app()`, `config()`, `now()`) | Derive the guarded set (namespace or marker), or assert the list covers what `ActingRef` and `BindingResolution` reference; optionally flag `static` properties and global helpers |
| MIN-2 | `OrganisationEntryRealBindingsTest` (T-15) selects an organisation that is both unbound and not operational, so the assertion cannot show which reason refused | Use an operational organisation the account is not bound to, or assert the refusal reason |
| MIN-3 | No PostgreSQL test forces a database error in `PostgresOrganisationBindings` to prove it becomes `IdentityUnavailable` | One isolated-harness test that makes the read fail (e.g. a revoked grant or a broken connection) and expects `IdentityUnavailable` |
| OBS-1 | The guard's planted-fault check kept no failing output | When a mutation or planted-fault result is claimed, keep the failing console output as evidence |
| OBS-3 | `NoActingRefYet` and `NoIdentityBindingsYet` remain, unbound, with comments still saying "the production answer … until …"; `EntryAdaptersTest` still tests the latter | Delete them (and that test) or correct their comments |

## Not in this item (deferred by D-365; listed so nothing is lost)
- **OBS-2** (RED output for unit steps kept only in commit messages): a TDD evidence-process improvement, to be tracked separately if wanted.
- **OBS-5** (one snapshot for the merge walk, once a merge writer exists); **OBS-6** (optional join to `identity_issued_references` in `refsOf`); **OBS-7** (`MyOrganisations` repeats the walk per organisation); **OBS-9** (the cause is lost when the adapter throws `BindingsUnavailable`).
- **OBS-4** is accepted with release awareness (503 instead of 403 where the Identity tables are missing), not work.

## Acceptance (when authorised)
Each item test-first where it is a test change (RED shown); guide `developer_guide/identity/05_…` updated; evidence kept as files.

**Traceability:** D-363, D-364, D-365 · PBDIGIT-349 · review `2026-11-26-pbdigit-349-i4-independent-review.md`.
