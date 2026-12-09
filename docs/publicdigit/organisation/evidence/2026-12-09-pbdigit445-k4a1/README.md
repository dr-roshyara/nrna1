# K-4a.1 evidence (PBDIGIT-445; plan Rev 2.2 §7 K-4a.1; D-536, D-539)

- **Authority:** D-539, the Principal's GO for K-4a.1 (R2), with four port-owned types added to the plan's §8.
- **Branch / worktree:** `organisation/pbdigit445-k4a1`, worktree `../nrna1-pbdigit445-k4a1`, base **`38e7f7c41`** (the D-538 correction and D-539 records commit, on `election-flow-updated`). The main tree was never edited, staged or checked out.
- **Synthetic data only.** No `.env` was read. PostgreSQL only through `scripts/testing/membership-pg.sh` (image `postgres:15@sha256:7da5d534…a822`; a throwaway podman cluster; the bootstrap's identity gate).

## Redaction
Absolute local paths in run outputs were replaced by `<k4a1-worktree>` and `<scratch>`. The harness's own `SHA256SUMS` inside each run folder were computed before that and fail where a path was replaced. The root `SHA256SUMS` covers every committed file except itself and those inner sums files.

## 1. Scope (manifest)
| Kind | Files |
|---|---|
| Production, new (R2 port + R1 adapter) | `Application/Audience/Ports/{MembershipCoveragePort, MembershipCoverageReading, MembershipCoverageItem, CoverageSpan, MembershipCoverageRefusal}.php`; `Infrastructure/Audience/MembershipCoverageAdapter.php` |
| Production, edited | `Application/People/Ports/PersonRecordRepository.php` (`referencesCarried`); `Infrastructure/People/{Postgres,Routed}PersonRecordRepository.php`; `Infrastructure/OrganisationServiceProvider.php` (one binding) |
| Guards | `MembershipLedgerIsolationTest` (one allowlist entry); `OrganisationAudienceAdapterTest` (new: table-name ban); `OrganisationPersonRecordBoundaryTest` (pinned list + `referencesCarried`); `baselines/published-language.json` (+7 Q-3 types, no other change) |
| Tests | `tests/Unit/Contexts/Organisation/Audience/MembershipCoverageAdapterTest.php` (new); `PostgresPeopleWiringTest` (4 tests + the stub method); the stub method in the other 4 test implementers (`InMemoryPersonRecordRepository` implements it fully) |
| Records | guide 14 + index; this folder; plan progress; PBDIGIT-445; DEVELOPMENT-STATUS; CONTEXT; session log |

Not touched: Membership code, migrations, config, `MembersOfScopeAsAt` (K-4a.2), the INV-K inventory test and the S4 contract (K-4a.2), S-5 files.

## 2. RED (before any production code) — `red/`
| Run | Result |
|---|---|
| Adapter unit test | 13 tests, **13 errors**: `MembershipCoverageAdapter` not found |
| `OrganisationAudienceAdapterTest`, `OrganisationPersonRecordBoundaryTest` | **3 failures**: the adapter file is absent (2), the pinned list lacks `referencesCarried` (1); the planted-name scanner test already passed |
| PostgreSQL `--filter test_k4a1` (`PostgresPeopleWiringTest`) | 4 tests, **4 errors**: `referencesCarried()` undefined (3); `MembershipCoveragePort` not bound (1) |

**Guard proof (not test-first RED: the adapter present, the allowlist and listing absent; K41R-3):**

| Run | Result |
|---|---|
| **Guards before the allowlist and listing** (`guards-before-allowlist.txt`) | `MembershipLedgerIsolationTest` failed on the adapter; the A-3 ratchet reported **exactly the seven Q-3 types**, in the adapter file only (no port file) — the guards are not vacuous, and no Membership type reached Organisation Application |

## 3. GREEN — `green/`
**Which code these runs tested (K41R-4):** `red/pg`, `green/org-pg` and `green/fullpg` record `commit: 38e7f7c41` — they ran the working tree on top of the base before the commit. To tie the evidence to the committed content, the Organisation PostgreSQL directory was re-run on the clean worktree at **`aa07431e0`** in K-4a.1b (`green/committed-org-pg/`; result in §3a).

| Run | Result |
|---|---|
| Adapter unit test | **OK, 13 tests, 34 assertions** |
| Guards: isolation, A-3 ratchet, adapter ban, person-record boundary | **OK, 31 tests** |
| Organisation unit (`tests/Unit/Contexts/Organisation`) | **OK, 744 tests** (731 + 13) |
| Organisation PostgreSQL directory (named explicitly) | **OK, 253 tests, 1 126 assertions**, exit 0 (249 + 4) |

## 3a. Review and fix-up K-4a.1b
- **Independent review:** ACCEPT WITH CONDITIONS (`docs/publicdigit/architecture/reviews/2026-12-09-pbdigit445-k4a1-independent-review.md`); no blocker or major.
- **The Principal (D-540):** fix-up K-4a.1b, then close. K-4a.1b changes documentation only (guide 14: K41R-1, K41R-2, limits; this README: K41R-3, K41R-4, K41R-5); no code or test change.
- **Committed-code run:** the Organisation PostgreSQL directory on the clean worktree at `aa07431e0` (`run.txt`: `commit: aa07431e0…`): **OK, 253 tests, 1 126 assertions**, exit 0 — identical to the pre-commit run (`green/committed-org-pg/`).
- **Named limits for K-4a.2:** K41R-5 (the adapter's two fail-closed checks are untested: unreachable through the real C2), K41R-6, K41R-7.

## 4. Regression (failing names compared with `baseline/`, the M-1 baseline = evidence 58)
| Run | Result | Failing names |
|---|---|---|
| Architecture (`--testsuite Architecture`) | 551 tests (548 + 3 new), 72 errors (08006) | **identical** |
| Membership unit (`--no-configuration`) | 928 tests, 69 errors (legacy) | **identical** |
| Full harness (`phpunit.membership-pg.xml`; no Organisation directory) | 816 tests, 15 failures, 0 errors | **identical** |

**No new failures beyond the known pre-existing set.** The suites are not green: the named pre-existing failures remain.

## 5. Planted faults on the adapter — `faults/`
Each fault was a scratch copy of the adapter loaded before the autoloader by a scratch bootstrap; the worktree file was never edited (`adapter-before-after.sha256` verified OK afterwards). Never committed.
| Fault | Caught by (1 failure, 0 errors, 13 tests) |
|---|---|
| F1: `SourceNotLedger` → `CrossOrganisation` | `test_k4a1_source_not_ledger_maps_one_to_one` |
| F2: `BoundaryNotClosed` loses `closedThrough` | `test_k4a1_tau_is_translated_as_the_identity_at_the_boundary` |
| F3: coverage and in-force lists swapped | `test_k4a1_a_complete_answer_maps_every_item_raw_and_in_the_order_asked` |
| F4: τ translated as τ − 1 µs | `test_k4a1_tau_is_translated_as_the_identity_at_the_boundary` |

## 6. Disclosures
- **A scripted edit in `app/`:** the adapter's import tidy-up (three exact replacements: one `use`, two inline FQCNs, one parameter type) was made by a script, not the Edit tool, against the repository's manual-editing rule. Checked with `php -l` and `grep`; all other production edits used the Edit tool.
- **A wrong hand-written expectation, corrected:** the adapter test first pinned coverage as the term (`[2024-10-04, 2025-10-04)`). C2 states coverage open-ended (`[2024-10-04, null)`) and the term as in force: lapse lies inside coverage (M-TDD-01 :205). The "raw, exactly as C2" assertions had already passed; only the pin was corrected.
- **A planned test dropped:** "a malformed stored R fails closed" cannot be arranged without removing the schema's `org_person_records_person_ref_shape` CHECK; the code still maps an unreadable value to `PersonStoreUnavailable`.
- **Untested defensive code (K41R-5):** the adapter's item-count and per-position reference checks cannot be reached through the real C2 and are not exercised by a test.
- **Not every implementer has a behavioural test:** `referencesCarried` is tested on PostgreSQL through the Routed repository; the in-memory double implements it fully but is first exercised in K-4a.2; the 4 stubs delegate or throw.
- **The table-name ban covers table names only.** A published but unlisted Membership type (e.g. `RecordAttestedMembership`) in the adapter would pass both the ban and A-3; MEM-12 :198's full least privilege awaits PBDIGIT-398.

**Traceability:** PBDIGIT-445 · plan Rev 2.2 §5–§8 (amended by D-539) · D-536 (Q-1, Q-3, Q-A (b), Q-B), D-539 · guide `developer_guide/organisation/14_k4a_root_members_of_scope.md`.
