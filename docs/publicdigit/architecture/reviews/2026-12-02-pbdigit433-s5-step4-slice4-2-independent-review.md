> Independent, read-only review of Slice 4.2 by a fresh agent, commissioned by the Principal on 2026-12-02; returned as text and saved by Session A without changes below this note. It accepts and authorises nothing.

# Independent review: PBDIGIT-433, S-5 Step 4, Slice 4.2 (PreCheckRefusal and ImportPreChecks)

This review is read-only. It authorises nothing and accepts nothing. Every decision stays with the Principal.

## 1. Executive verdict

**ACCEPT WITH CONDITIONS**

- **No BLOCKER and no MAJOR.**
- **The production code matches plan Rev 2.3 §C** in every rule I checked (VERIFIED):
  - the nine reasons and how `retryable()` is derived;
  - C-1: all six fields, each compared against the right stored value;
  - GB-4: Governance's own conflicting verdict, presence of the cited part, all six fields, duplicates;
  - dates: order, the mapping of every calendar refusal, boundary equality.
- **Tests:** they exercise the rules, not just the names of the cases. I reproduced the reported results.
- **Evidence 20 §G (the fault reverted by hand):** it does not change the verdict. I checked the committed source directly against the design, and its hash equals the reference hash in the evidence.
- **The conditions are small documentation and test fixes.** None blocks acceptance. Two are recommended before Slice 4.4 rather than as rework of 4.2.

## 2. Scope and exact commits inspected

- **Worktree:** branch `organisation/s5-thin-import-coordinator`, HEAD `8ca004a28f0b7788056356ee57912a5568e83bbd`, parent `cee20ba3e`.
- **Git status before:** clean (empty `git status --short`).
- **`git diff --name-status cee20ba3e 8ca004a28`** shows eight files:
  - A `app/Contexts/Organisation/Application/Import/ImportPreChecks.php`
  - A `app/Contexts/Organisation/Domain/Import/PreCheckRefusal.php`
  - M `developer_guide/organisation/00_index.md`
  - M `developer_guide/organisation/11_s5_step4_attestation_prechecks.md`
  - A `docs/publicdigit/organisation/evidence/2026-11-30-pbdigit433-s5/20-step4-slice4-2-prechecks.md`
  - M `.../SHA256SUMS`
  - A `tests/Unit/Contexts/Organisation/Import/ImportPreChecksTest.php`
  - A `tests/Unit/Contexts/Organisation/Import/PreCheckRefusalTest.php`
- **Main tree:** records commit `e8e690c59`; authorisation record `f73a14278` (D-476).

## 3. DDD boundary assessment (VERIFIED)

**Placement and dependencies**
- `PreCheckRefusal` is a Domain enum with no imports.
- `retryable()` is a `match` over the enum, so retryability is derived, not stored (`PreCheckRefusal.php:27-33`).
- The nine strings and their retryability are exactly the plan §C table: retryable `attestation-unavailable`, `calendar-unavailable`, `reference-date-in-future`, `attestation-not-yet-in-effect`; every other reason is not retryable.
- `run-in-progress` and `package-unknown` are absent, as planned.
- `ImportPreChecks` is a `final readonly` class with no constructor dependencies and no state.
  - It does no I/O and reads no clock, store or Governance.
  - It imports only Organisation types: Ports `CitedPartAnswer`, `PackageAttestationsList`, `StoredSubmission`, `AttestationAnswerUnexpected`; Organisation's own published `CalendarRefusal` and `LocalDateAnswer`; Domain `CalendarDate`, `AttestedPart`, `PreCheckRefusal`.
- No Governance type or enum appears. `OrganisationImportBoundaryTest` passes.

**Nothing from later slices is pulled in**
- No command, handler, `PreCheckResult`, `RunInputs`, ordering across stages, or Step 5 code.
- `ImportPreChecks` and `PreCheckRefusal` are referenced only by their own files in `app/`, `routes/` and `config/`.

**Defensive branches**
- `unknown()` with an unlisted reason (`ImportPreChecks.php:142-149`) cannot be reached: the port factories refuse unlisted reasons (`CitedPartAnswer.php:39-46`, `PackageAttestationsList.php:47-54`). It fails closed by throwing.
- The `default` arm of `CalendarRefusal` (`:121`) cannot be reached because the enum is closed and all three cases are matched. Plan §C/§F prescribe it as a fail-closed safeguard.
- `$answer->part === null` (`:72`) cannot occur for a Found answer; it is harmless and fails closed.

**Boundary violations:** none found.

**Style and semantic observations (not violations)**
- `AttestationAnswerUnexpected` is now also thrown for an unmapped *calendar* refusal. Its docblock (`Ports/AttestationAnswerUnexpected.php:7-11`) speaks only of Governance answers. Plan §C/§F prescribe this exception, so it complies with the plan, but the type name and its documentation are now narrower than its use.
- `ImportPreChecks` lives in Application although it is pure policy. This is what the plan decided: its inputs are application port types.

## 4. C-1, GB-4 and dates

### C-1 (VERIFIED, `ImportPreChecks.php:67-80`)
- **Field sources:** the six attested fields are compared in a fixed order against:
  - `stored->package->id`
  - `stored->packageFingerprint`
  - `stored->snapshot->id`
  - `stored->snapshotFingerprint`
  - `stored->package->referenceDate` (the stored string)
  - `stored->snapshot->validationVersion`

  Every source is correct per plan §C.
- **Comparison:** strict array `===` on strings, which is byte-exact, with no trim, case folding or normalisation.
- **Outcomes:**
  - `notFound` → `attestation-mismatch`;
  - `unknown(boundary-not-closed)` → `attestation-unavailable`;
  - `unknown(basis-not-established)` → `attestation-unreadable`.
- **Tests:**
  - The `sixFields` data provider changes exactly one field per data set to an unequal value: `pkg-002`, `FP_OTHER`, `snap-002`, `FP_OTHER`, `2026-11-02`, `organisation-import/v2`.
  - The fixture's six stored values are mutually distinct (`pkg-001`, `FP_P` ≠ `FP_V`, `snap-001`, `2026-11-01`, `organisation-import/v1`). A comparison against the wrong source (for example, the package and snapshot fingerprints swapped) therefore turns the pass test RED.
  - The exact-equality test covers `'pkg-001 '` and `'PKG-001'`.

### GB-4 (VERIFIED, `:87-104`)
- **Order of checks:** unknown, then Governance's `isConflicting()` refuses with no comparison, then each item is compared on all six fields (`!==`, so any difference refuses).
- **Listed check:** the cited part counts as listed only on an exact match of both `resolutionRef` and `partRef`. `none` gives an empty list, so it refuses.
- **Duplicates:** identical duplicates pass, and decision/effective dates are not compared (Q-G2). The duplicates test includes another part with different dates and agreeing fields, which passes.
- **Tests:**
  - Conflicting with items that compare equal refuses, so a locally consistent list cannot override Governance's verdict.
  - The absent part is tested with `res-other` and `p-other` separately, so both halves of the AND are pinned.
  - Each of the six fields differs in a second listed item (`res-b`).
  - Both Unknown reasons are tested.

### Dates (VERIFIED, `:115-133`)
- **Order:** calendar refusal → `reference-date-in-future` → `attestation-not-yet-in-effect`.
- **Calendar mapping:** `Unavailable` → `calendar-unavailable`; `NotEstablished` and `BeforeCalendar` → `no-organisation-today`. All three are explicit.
- **Effect:** `day < effectiveDate || day < decisionDate`, so the decision day is not omitted.
- **Reference-date rule:** uses the reference date the handler has already parsed from the stored package, as plan §C requires; `cited->referenceDate` is not used.
- **Equality passes,** because `isBefore` is strict and `CalendarDate.php:45-48` compares arrays element by element.
- **Tests:**
  - the effective day itself;
  - all four dates equal;
  - the day before the effective day;
  - the decision day after today with the effective day equal to today;
  - order: calendar beats the reference date, and the reference date beats effect;
  - month and year ends.
- **`CalendarRefusal` cases() test** (`ImportPreChecksTest.php:174-187`): pins count 3 and asserts every case against an explicit map.

### D-473 G4 completeness (VERIFIED)
- `GovernanceAttestationReadsMappingTest.php:71` pins `RegisterAttestationOutcome` at 3 and `:122` pins `PackageAttestationsOutcome` at 4 (9 tests pass).
- Together with the `CalendarRefusal` test above, all three enums are now covered.

## 5. Test quality and faults G1–G8

**RED (NOT VERIFIED as observed; credible)**
- Tests and code are in one commit and there are no RED logs.
- The reported numbers are internally consistent with the test structure:
  - PHP evaluates the arguments of `assertSame(PreCheckRefusal::X, …)` left to right, so "PreCheckRefusal not found" comes first.
  - Exactly five tests begin with `assertNull(self::checks()…)` or `self::dates()` with no enum: c1 pass, gb4 alone, gb4 duplicates, dates on the effective day, dates equality. That gives 5 "ImportPreChecks not found" and 24 "PreCheckRefusal not found", 29 in total.
- The GREEN assertion counts also reconcile exactly: 13 (2+2+9) and 43 (C-1 12, GB-4 14, dates 17).

**GREEN:** reproduced, `OK (3, 13)` and `OK (29, 43)`.

**Faults (reasoning only, no mutation)**

| # | What the fault changes | Detecting test | Why it must fail | Reported |
|---|---|---|---|---|
| G1 | `validationVersion` dropped from the C-1 comparison | `validationVersion` data set of the C-1 six-field test | a different version would pass (null) | 1 failure, consistent |
| G2 | GB-4 compares only the package fingerprint | the GB-4 six-field data sets for the other five fields | the `packageFingerprint` data set still refuses | 5 failures, consistent |
| G3 | absence of the cited part ignored | `none_or_a_list_without…` | `none` returns null | 1 failure, consistent |
| G4 | Governance's `conflicting` verdict ignored | `conflicting_refuses_even_when…` | the items compare equal, so the result is null | 1 failure, consistent |
| G5 | effective day off by one | `pass_on_effective_day`, `equality_at_every_boundary`, second assertion of `month_and_year_ends` | exactly three tests have today equal to the effective day with a pass expected | 3 failures, consistent |
| G6 | decision day ignored | `before_the_decision_day` | only that test has decision after today and effective at or before today | 1 failure, consistent |
| G7 | `BeforeCalendar` mapped to `calendar-unavailable` | the `cases()` test | the explicit map | 1 failure, consistent |
| G8 | `reference-date-in-future` made not retryable | the `PreCheckRefusal` table test | `assertSame` on the table | 1 failure, consistent |

**Restoration:** the committed `ImportPreChecks.php` sha256 is `aee894084d676669…`. It equals the reference hash in evidence 20 §A and the blob in `8ca004a28` (VERIFIED). `PreCheckRefusal` is `e49437f6343bc3a4…` (VERIFIED).

**Gaps (minor)**
- Exact equality (trailing space, case) is pinned for C-1 only, on the `package` field only. A trim or case fold inserted only in the GB-4 loop would not be caught. The shared `sixFields()` helper narrows this risk but does not remove it. Plan §G does not require it.
- The faults stated in plan §G for later slices (eager reads, read inside `protect`, order across stages) are correctly deferred.

## 6. Evidence 20 §G assessment

**What the evidence discloses**
- The G1 fault edit applied while the setup command (backups and runner) was denied, so no backup existed.
- It was reverted by a manual edit, and no hash was taken before the fault. The reference hashes were taken after that revert.
- Faults G2–G8 were then checked against those reference hashes.

**My assessment**
1. **What is under review is the committed source, not its history.** I read the committed `ImportPreChecks.php` line by line against plan §C (section 4 above). The C-1 comparison includes `validationVersion` on both sides (`:77` and `sixFields` at `:138`), and the `validationVersion` data set passes. The committed source is therefore demonstrably consistent with the approved design and with the tests (VERIFIED), whatever the text before the fault was.
2. **What remains unverifiable:** that the post-revert text is byte-identical to the text originally written before G1. This matters only as process history. It cannot hide a defect, because any surviving defect would be in the committed file, which I reviewed.
3. **The hash chain after the revert is sound:** committed hash = reference hash (VERIFIED). That G2–G8 were restored is therefore established to the extent the evidence's own hash checks are honest. I cannot independently confirm that those checks were run (NOT VERIFIED), but the outcome they claim is confirmed.
4. **Conclusion:** the limitation does not affect the verdict, and no additional evidence is necessary for acceptance. The incident is disclosed openly and not minimised.
5. **Recommendation for later slices (process):** before any planted fault, take a hash of every file to be touched, and verify each fault was actually run, not just that the file was restored. The Principal may instead ask for G1 to be re-run with hash discipline; this is optional, not required.

## 7. Regression and environmental limitations

| Run | Result | Classification |
|---|---|---|
| `PreCheckRefusalTest` (no configuration) | OK (3 tests, 13 assertions) | passed |
| `ImportPreChecksTest` (no configuration) | OK (29 tests, 43 assertions) | passed |
| `tests/Unit/Contexts/Organisation` (no configuration) | OK (472 tests, 985 assertions) | passed |
| `GovernanceAttestationReadsMappingTest` | OK (9 tests, 62 assertions) | passed |
| `tests/Architecture/ArchitectureRatchetTest.php` | OK (20 tests, 1370 assertions) | passed |
| `tests/Architecture/OrganisationImportBoundaryTest.php` | OK (5 tests, 12 assertions) | passed |
| `tests/Architecture/OrganisationImportCallerTest.php` | OK (13 tests, 13 assertions) | passed |
| `php -d memory_limit=-1 vendor/bin/phpunit --testsuite Architecture` | Tests 487, Assertions 2895, Errors 72, Deprecations 4, PHPUnit Deprecations 5, Skipped 1; no "Failures" line | 0 failed. The 72 error blocks were parsed individually and all 72 contain SQLSTATE[08006], so they **could not execute** (not passed) |
| PostgreSQL harness | not run | not run |
| Full default suite | not run | not run (planned at 4.5) |

- **PostgreSQL:** I agree that not running it is acceptable. The diff contains no database-facing code: one pure enum, one pure class, unit tests and docs.
- **Day guard and calendar conversion guard:** evidence 20 reports them separately. I did not run them individually; they are inside the Architecture suite run, which had 0 failures.

## 8. Scope and authorisation (VERIFIED)

**The diff is limited to Slice 4.2:** no migration 500500, `RunInputs`, `PreCheckResult`, command or handler, ordering across stages, or Step 5. Both new types are in the G7 list.

**D-476 (§11.273)** authorises 4.2 only. 4.3–4.5, Step 5, merge, push and production use remain unauthorised.

**Guide 11**
- The `packageAttestations` snippet matches `ImportPreChecks.php:87-104` verbatim.
- The method names in the "How to use it" snippet exist (`AttestationReads::part/ofPackage`, `OrganisationCalendarQuery::today`).
- However, that snippet uses `$cited` (and `$referenceDate`, `$stored`, `$o`) without binding them. As written, `$cited` cannot come from the chained `citedPart(...)` call. Slice 4.4 must pass C-1's found part (`$answer->part`). It is illustrative, but it could mislead the 4.4 implementer, and it presents the shape of a handler that has not been designed in detail.

**Main-tree commit `e8e690c59`:** the story, plan Progress, the DEVELOPMENT-STATUS S-5 lines (83, 144, 199), the roadmap, TODO, CONTEXT and the session log all say "4.2 implemented (D-476, `8ca004a28`, evidence 20), awaiting review; 4.3 not authorised". They are consistent and do not contradict each other.
- The plan header (line 3: "Slice 4.1 only is authorised") is the frozen approved text. The "Clarifications after approval" convention keeps it unchanged and Progress carries the current state, so this is not a contradiction. Observation only.

## 9. Design readiness for Slice 4.3 (observations only; no design produced)

1. **Does Rev 2.3 already give an adequate design for the completed 4.2?** Yes. §C (`PreCheckRefusal` table, `ImportPreChecks` stage rules, dates), §F and §G (unit and `cases()` tests) fully determined what was built. The one form not taken literally (`PackageAttestationsList` none/consistent/conflicting) was already clarified under D-474.

2. **Questions before 4.3**, checked against the current code:

| Item | Classification | Note |
|---|---|---|
| Migration 500500 columns, the never-NULL CHECK, nowdoc / no E-string, INSERT rule with state checked first, exact UPDATE comparison without `coalesce`, forward-only | already decided (§D, G2a) | Current `org_import_run_rules()` (500400:47-69) has the INSERT branch with only the state check and the UPDATE identity rule using `<>`; it matches §D's starting point. The planned UPDATE expression is correct by reasoning: both NULL gives NULL, so the condition is not taken; one NULL gives TRUE. PostgreSQL behaviour is not verified. |
| Where the 500500 file lives | implementation detail | 500400 is under `app/Contexts/Organisation/Infrastructure/Database/OrganisationMigrations/`, not `database/migrations`; follow that precedent |
| Port and `RunInputs` signature changes and their line references | already decided (§D, G2b) | Production lines VERIFIED exactly: `Ports/ImportRunStore.php:20`, `ImportRunLifecycle.php:57/:64`, `RoutedImportRunStore.php:27/:29`, `PostgresImportRunStore.php:40`. Test call sites VERIFIED: 17 in `PostgresImportRunLockTest` (212 … 565) and 4 in `ImportRunLifecycleTest` (112, 123, 136, 150). `FakeImportRunStore` class at :203, its `open` at :226. |
| Step 3 raw-INSERT regression | already decided (§G) | The test is at `PostgresImportRunLockTest.php:638-653`; `$insert` at :640, cases at :642-646 (the plan's numbers drift by about two lines; implementation detail) |
| `ActorId` dependency | already decided | Actual namespace `App\Contexts\Shared\Domain\ValueObjects\ActorId`; Organisation Calendar already uses it; `empty(trim())` rule VERIFIED |
| How the database tests write their values (one transaction per case, `SET LOCAL session_replication_role = replica`, bound parameters, `assertRefusedByDatabase`) | already decided (§G, M3); implementation detail remaining | `assertRefusedByDatabase` (`OrganisationCalendarPostgresTestCase.php:138-152`) catches `QueryException` and returns. Inside a transaction the transaction is then aborted, so the helper must roll back explicitly and must not commit through `$db->transaction()`. `tamper()` (`ImportPostgresTestCase.php:60-68`) already uses `replica`, which suggests the harness role has the privilege; NOT VERIFIED by execution |
| `OrganisationMigrationSetTest` wording guard | already decided (§D R21-6) | VERIFIED: it strips only PHP comments, so SQL `--` comments and RAISE text are scanned. `IF TG_OP = 'UPDATE'` is not captured (a quote follows). No change to the trigger statement is planned, so no new `UPDATE OR` capture arises. No migration manifest references 500400 elsewhere. |
| Trigger fires before CHECK/unique/FK; PostgreSQL ARE escapes (`\v` = vertical tab) | already decided as documented reasoning, with a stop condition (§H) | Not empirically verified. The 4.3 real-PostgreSQL RED/GREEN is mandatory (G2a); a contradiction goes back to the Principal |
| `migrate:fresh` keeps functions (500400:46 comment) | implementation detail | 500400 then 500500 both use `CREATE OR REPLACE`, so the order is deterministic |
| Whether `open(Refused, …)` should be typed to `PreCheckRefusal` rather than `?string` | not raised by the plan; not needed | The current `?string` plus the database's reason CHECK hold; `PreCheckRefusalTest:46-51` pins that the shapes fit |

- **Genuine unresolved design questions:** none found. What remains is the empirical PostgreSQL proof already made mandatory, and governance authorisation of 4.3, which is not given.

## 10. Findings and outstanding conditions

| ID | Severity | Location | Finding / evidence |
|---|---|---|---|
| R42-1 | MINOR | `developer_guide/organisation/11_s5_step4_attestation_prechecks.md`, "How to use it" snippet | `$cited` (and `$referenceDate`, `$stored`, `$o`) are not bound; `$cited` cannot be produced by the chained expression. It must be the C-1 found part. The snippet is not runnable and could mislead 4.4. |
| R42-2 | MINOR | `tests/Unit/Contexts/Organisation/Import/ImportPreChecksTest.php:91-97` (C-1 only) | Exact equality (trim, case) is pinned only in C-1 and only on `package`; a normalisation inserted only in the GB-4 loop (`ImportPreChecks.php:96-100`) would go undetected. Not required by plan §G. |
| R42-3 | OBSERVATION | `Ports/AttestationAnswerUnexpected.php:7-11`; `ImportPreChecks.php:121` | The exception documented for Governance answers is also thrown for an unmapped calendar refusal (as plan §C/§F prescribe). The docblock is now narrower than its use. |
| R42-4 | OBSERVATION | evidence 20 §G | Process incident: no hash before the G1 fault. It does not affect the verdict (section 6). Recommend hashing before each fault in later slices. |
| R42-5 | OBSERVATION | `ImportPreChecks.php:87` | `packageAttestations` trusts that `$cited` is the part C-1 verified; it does not compare it with the stored submission. This is correct by design, but it is a contract slice 4.4 must honour; nothing enforces it at type level. |
| R42-6 | OBSERVATION | plan header line 3 (main tree) | "Slice 4.1 only is authorised" is frozen approved text; Progress is current. Not contradictory under the clarification convention. |
| R42-7 | OBSERVATION | plan §G "Step 3 regression" | Line references drift by about two lines (640 rather than 638; `FakeImportRunStore::open` at 226 rather than 203); counts are correct. |

**Outstanding conditions (recommended):**
- **C1:** correct the guide snippet (R42-1), at the latest with Slice 4.4.
- **C2:** add a GB-4 near-equality case (trailing space or case on one field of a listed item) (R42-2), at the latest with Slice 4.4, or record its absence as accepted.

## 11. Files inspected and commands executed

**Files inspected**
- Worktree production code:
  - `app/Contexts/Organisation/Domain/Import/{PreCheckRefusal,AttestedPart,RegisterPackage,ValidationSnapshot}.php`
  - `Domain/Calendar/CalendarDate.php`
  - `Application/Import/ImportPreChecks.php`
  - `Application/Import/ImportRunLifecycle.php`
  - `Application/Import/Ports/{CitedPartAnswer,PackageAttestationsList,StoredSubmission,AttestationAnswerUnexpected,AttestationReads,ImportRunStore}.php`
  - `Application/Published/{CalendarRefusal,LocalDateAnswer,OrganisationCalendarQuery}.php`
  - `Infrastructure/Import/{RoutedImportRunStore,PostgresImportRunStore}.php`
  - `Infrastructure/Database/OrganisationMigrations/2026_11_30_500400_create_organisation_import_runs.php`
  - `app/Contexts/Shared/Domain/ValueObjects/ActorId.php`
- Worktree tests:
  - `tests/Unit/.../Import/{PreCheckRefusalTest,ImportPreChecksTest,GovernanceAttestationReadsMappingTest,ImportRunLifecycleTest}.php`
  - `tests/Feature/.../Import/{PostgresImportRunLockTest,ImportPostgresTestCase}.php`
  - `tests/Feature/.../Calendar/OrganisationCalendarPostgresTestCase.php`
  - `tests/Architecture/{OrganisationImportBoundaryTest,OrganisationMigrationSetTest}.php`
- Worktree docs: evidence 20, SHA256SUMS, guide 11 and the index.
- Main tree: plan Rev 2.3 (whole); D-476 (§11.273) in the decision register; commit `e8e690c59` (diffs of DEVELOPMENT-STATUS, roadmap, TODO, story, CONTEXT, plan).
- The parent plan §6.1/§6.2/§10 was not re-read in full; I relied on the Step 4 plan's line-by-line reconciliation in §H (NOT VERIFIED independently).

**Commands (all non-mutating apart from the cache rewrite caused by the tests)**
- `git status --short`: before empty; after ` M bootstrap/cache/services.php` (18 insertions, 14 deletions, rewritten by the test runs and left untouched).
- `git log`, `git diff --name-status cee20ba3e 8ca004a28`, `git rev-parse HEAD`: `8ca004a28f0b…`.
- `sha256sum` of both production files and of the committed blob: they match evidence §A.
- `sha256sum -c SHA256SUMS`: 01–20 all OK.
- The phpunit runs listed in section 7.
- Architecture output saved under the commission scratchpad `review42/arch.txt`; per-block parsing: 72 of 72 blocks contain 08006.
- `git show` of `e8e690c59` and `f73a14278` in the main tree.

**Other declarations**
- **EKS:** no EKS instruction or hook input was received during this review.
- **Decisions left to the Principal:**
  - accept Slice 4.2, and whether to attach C1/C2 (or accept R42-2 as is);
  - whether the evidence 20 §G limitation needs any re-run (my view: not necessary);
  - whether and when to authorise Slice 4.3 (G2a/G2b already decided as design; the real-PostgreSQL proof is mandatory);
  - 4.4, 4.5, Step 5, merge, push and production use all remain unauthorised.
- **Git status:** before, clean. After, only `bootstrap/cache/services.php` modified by the test runs and left untouched. HEAD is unchanged at `8ca004a28`.
