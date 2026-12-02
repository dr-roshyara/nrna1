# 25: Step 4, slice 4.4 — review conditions F-1 and F-2 (D-483); O-6, O-7

## Scope and authority
- **Review:** `docs/publicdigit/architecture/reviews/2026-12-02-pbdigit433-s5-step4-slice4-4-independent-review.md` (independent, read-only; ACCEPT WITH CONDITIONS; no BLOCKER/MAJOR). It was committed verbatim with D-483 (main tree `c66b80f4b`).
- **D-483** (the Principal, 2026-12-02): slice 4.4 accepted with conditions, closed now:
  - **F-1:** three PostgreSQL refusal tests;
  - **F-2:** this evidence, with the exact fault changes.

  It also authorises O-6 (guide 11) and O-7 (DEVELOPMENT-STATUS).
- **No production code changed.** Tests, guide and evidence only. **Closing the conditions is the Principal's decision.**
- **Not authorised:** slice 4.5, Step 5, merge, push, production use.
- **Evidence 24 is preserved unchanged.**
- **EKS:** no EKS input was received.
- **Baseline:** worktree at `930cfc2d2`, clean, index empty.

## A. F-1 — three PostgreSQL end-to-end refusals (tests only)
**File:** `tests/Feature/Contexts/Organisation/Import/ExecuteAttestedImportPostgresTest.php`. It runs through the production wiring and the G6 fixture.

**Each new test reads the recorded run row from the table:** `state = 'refused'`, the reason, `importer`, `resolution_ref`, `part_ref`, and `ended_at` set.

| Test | Staging | Expected and asserted |
|---|---|---|
| `test_a_busy_knowledge_boundary_is_a_recorded_retryable_attestation_unavailable` | Governance's decision-log head row held `FOR UPDATE` on a second connection while the import runs (Governance's own technique; D-474 clarification 3) | recorded `attestation-unavailable`; `retryable()` true |
| `test_an_unreadable_cited_attestation_is_a_recorded_attestation_unreadable` | a stored copy `res-bad` of the attesting resolution with `snapshotFingerprint` removed from its part (Governance's own technique); the command cites `res-bad / p-att` | recorded `attestation-unreadable`, row `resolution_ref = 'res-bad'`; `retryable()` false |
| `test_a_package_whose_reference_date_lies_in_the_future_is_a_recorded_retryable_refusal` | a second package `pkg-future` submitted with reference date `2099-01-01`, attested consistently (`res-f`; decided 2026-11-20, in effect 2026-11-21) | recorded `reference-date-in-future`, row `resolution_ref = 'res-f'`; `retryable()` true |

**Two small helper changes,** with no existing assertion changed:
- `execute()` and `assertOneRefusedRun()` gain an optional resolution parameter, defaulting to the former `'res-a'`;
- a private `whileTheBoundaryIsBusy()` is added, following `GovernanceAttestationReadsPostgresTest`.

**Result:** harness, image `postgres:15@sha256:7da5d534…a822`, server 15.19. Exit 0, **`Tests: 13, Assertions: 90, Deprecations: 1`**: the 10 earlier tests plus the 3 new ones. 0 failures, 0 errors, 0 skips.

**GREEN at once, declared:** these tests close a coverage gap; the behaviour already existed (the handler and slices 4.1–4.3 are unchanged). No RED could be produced without changing production code, which D-483 does not authorise. Each pins a distinct reason and a distinct recorded row, so a mis-mapped reason or a missing row turns it RED.

## B. F-2 — the exact change of each planted fault in evidence 24 §E
Each fault was a deliberate edit of the committed production file, reverted by an edit. The reference hashes (`ExecuteAttestedImport.php` `f2bdfa9f…`, `ExecuteAttestedImportHandler.php` `f534dfde…`) were checked with `sha256sum -c` after the restorations, as evidence 24 §E records. **No fault was replanted for this record.**

| # | File | Exact change (reverted afterwards) | Reported | Why that count |
|---|---|---|---|---|
| K1 | `ExecuteAttestedImport.php` | **Removed** from the constructor: `if (!RegisterPackage::isPackageId($package)) { throw new \InvalidArgumentException('A package id matches ^[A-Za-z0-9._-]{1,64}$.'); }` | command test `Failures: 7`; handler test `Failures: 1` | the 7 malformed-id data sets no longer throw; the handler's `'pkg/1'` case is handled instead of refused |
| K2 | both | the same lines **removed** from the command constructor, and **inserted** as the first statement of the handler's `preCheck()`: `if (!\App\Contexts\Organisation\Domain\Import\RegisterPackage::isPackageId($command->package)) { throw new \InvalidArgumentException('A package id matches ^[A-Za-z0-9._-]{1,64}$.'); }` | handler `Failures: 1` | `test_a_malformed_command_never_reaches_the_lock`: `acquire` is now called once before the refusal |
| K3 | handler | **Inserted** directly after `$answer = $this->reads->part(…);`: the line `$this->reads->ofPackage($command->organisation, $command->package);`. **An extra, eager GB-4 read before the C-1 decision; the later, real GB-4 read was kept.** | handler `Failures: 4` | see below |
| K4 | handler | **Replaced** `$refusal = $this->checks->packageAttestations($this->reads->ofPackage(…), $cited);` with `$list = $this->reads->ofPackage(…); $refusal = $this->checks->packageAttestations($list, $list->attestations[0] ?? $cited);` | handler `Failures: 1` | only the R42-5 GB-4 test lists a part that differs from the C-1 part on the six fields |
| K5 | handler | The GB-4 line became `$list = $this->reads->ofPackage(…); $refusal = $this->checks->packageAttestations($list, $cited);`, and the dates line became `$refusal = $this->checks->dates($today, $referenceDate, $list->attestations[0] ?? $cited);` | handler `Failures: 1` | only the R42-5 date test lists a part whose effective day differs from the C-1 part's |
| K6 | handler | **Inserted** directly before `return PreCheckResult::passed(…)`: `$today = $this->calendar->today($command->organisation);` | handler `Failures: 1` | `test_a_pass_reads_today_exactly_once…` sees 2 clock reads; the date-refusal path returns before the second read |
| K7 | handler | `refuse()`'s body **wrapped**: `try { return PreCheckResult::refused($reason, $this->lifecycle->open(…, $reason->value, …)); } catch (ImportStoreIntegrityFailure) { return PreCheckResult::refused(PreCheckRefusal::PackageIntegrity, $this->lifecycle->open($lease, RunState::Refused, PreCheckRefusal::PackageIntegrity->value, $command->inputs)); }` | handler `Failures: 1` | the one-shot rejection lets the second write succeed, so the test sees a `package-integrity` result instead of the propagated exception |
| K8 | handler | **Inserted** directly before `return PreCheckResult::passed(…)`: `$this->lifecycle->open($lease, RunState::Running, null, $command->inputs);` | handler `Failures: 1` | only the pass test asserts `opened === []` |
| K9 | handler | **Inserted** inside `if ($stored === null) {`, before the return: `$this->lifecycle->open($lease, RunState::Refused, 'package-unknown', $command->inputs);` | handler `Failures: 1` | the package-unknown test asserts no run |
| K10 | handler | **Replaced**, in the `if ($referenceDate === null)` branch, `return $this->refuse($lease, $command, PreCheckRefusal::PackageIntegrity);` with `$referenceDate = CalendarDate::of(1, 1, 1);` | handler `Failures: 1` | the unparseable-date test expects a recorded `package-integrity` and C-1 unread |

**K3's count of 4, reconciled** (the review's F-2 point). The eager read is an **extra** call; the real GB-4 read after the C-1 decision stays. The tests that assert the exact call list therefore all fail:
1. `test_a_c1_refusal_stops_gb4_and_today_are_never_read`: C-1 refuses; calls are `['C-1', 'GB-4']`, expected `['C-1']`.
2. `test_a_gb4_refusal_stops_today_is_never_read`: calls are `['C-1', 'GB-4', 'GB-4']`, expected `['C-1', 'GB-4']`.
3. `test_a_pass_reads_today_exactly_once_and_opens_no_run`: the same double GB-4 read.
4. `test_reads_run_outside_protect_and_only_the_run_write_is_protected`: the same double GB-4 read.

The review reasoned about a single *moved* read, under which only (1) would fail. The form actually planted, an *added* read, explains all four.

## C. O-6 and O-7
- **O-6:** guide 11's slice 4.4 "How to use" snippet now binds `$organisation`, as `TenantId::fromString(…)` with a synthetic id. The guide's testing line lists the three new PostgreSQL cases, and its status line reflects D-483.
- **O-7:** the stale "→ slices 4.3–4.5 →" fragment in DEVELOPMENT-STATUS's S-5 row is corrected (main tree, the records commit).

## D. Regression
| Run | Result |
|---|---|
| `ExecuteAttestedImportPostgresTest` (harness) | exit 0, `Tests: 13, Assertions: 90, Deprecations: 1`: **passed** |
| Organisation PostgreSQL (harness `tests/Feature/Contexts/Organisation`) | exit 0, `Tests: 198, Assertions: 757, Deprecations: 1` (195 + 3): **passed**, 0 failure blocks, 0 skipped; server 15.19 |
| Unit, architecture | **not rerun**: no production or unit-test file changed since evidence 24 (Organisation unit 569; architecture guards passed; independently reproduced by the review) |
| Full default suite | **not run**: a slice 4.5 requirement |

**Slice 4.5 has not started.**
