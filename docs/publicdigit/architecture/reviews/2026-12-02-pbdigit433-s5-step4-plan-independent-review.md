# PBDIGIT-433 S-5 Step 4 tactical plan (attestation reads and pre-checks): independent review

**Reviewer:** independent, read-only Principal-level DDD architecture reviewer (did not write the plan).
**Date:** 2026-12-02 · **Subject:** `docs/plans/20261202-0011-s5-step4-attestation-reads-prechecks-plan.md` at `3ee68853a` (CANDIDATE, D-470: plan only).
**Verdict:** **ACCEPT WITH CONDITIONS.** One MAJOR finding (S4P-1, in gate G2) must be corrected in the plan before the Principal decides G2. Nothing else blocks.
**Authority:** this review recommends. It authorises nothing, accepts nothing, and changes no plan, code, test or record.

---

## 1. Executive summary

The plan is traceable to the parent plan Rev 2.1 (D-457), §6.1 steps 1–5 and its pre-check outcome table. It does no Step 5 work. Its reading of the Governance C-1 and GB-4 published contracts matches the code. Its date rules match Q-S5-12 (a), S5V-4 and §6.1 step 5. Its lock and transaction model matches Step 3's accepted surface (`underLock`, then reads outside any transaction, then one `protect` write). I re-checked every factual claim in §B against the worktree. One claim is wrong (the Governance test-fixture pattern, S4P-3).

**The MAJOR issue is the one the implementer raised after committing the plan, and it is real.** PostgreSQL enforces a `NOT VALID` CHECK constraint on every later INSERT **and UPDATE**. Step 3's `PostgresImportRunStore::interruptStale` updates old `running` rows to `interrupted`. An old row without the new inputs would therefore violate the CHECK (SQLSTATE 23514). The store's `write()` maps that error to `ImportStoreUnavailable`. `ImportRunLifecycle::underLock` would then throw before the body runs, on every attempt. The package could never run on that database again. That is the "permanently blocked package" risk S5P-2 was designed to remove. The plan's migration test ("`NOT VALID` keeps old rows") would not detect it. **The fix:** a fully VALID all-or-nothing CHECK, plus the inputs requirement placed in the existing INSERT branch of the `org_import_run_rules()` trigger, plus immutability of the new columns (§10 G2).

**Gate recommendations:**
- **G1:** yes. This is a confirmation: D-457 Q-S5-13 (i) already decided it, and the plan should cite that.
- **G2:** yes, with the corrected constraint design. Split it into G2a (persistence) and G2b (the `open` contract change, approved as a disclosed, mechanical contract change).
- **G3:** yes, with the Step 4/Step 5 boundary stated explicitly.
- **G4:** yes.
- **G5:** yes.

**EKS:** briefing `572e6a304e05483ea45cf75c0d709bcc` was a refusal (`MISSING_PACKAGE`), verified in the local briefing observation log. **No EKS input received.**

## 2. Verified repository, branch and worktree state

| Item | Verified |
|---|---|
| Main repo plan commit | `3ee68853a28b5ce67bfdf32db49c625f04d2cc90`, 1 file, +232 lines, plan only |
| Worktree | `../nrna1-s5`, branch `organisation/s5-thin-import-coordinator`, HEAD `404eb2dcded3a9db3888156fe9a418421fb3d0a3` (expected `404eb2dcd`) ✔, `git status --short`: 0 lines ✔ |
| Foreign commit | `e97f3612d` (EKS-119 hook propagation) is present in the branch history ✔ |
| Decisions | D-457 (§11.254) to D-470 (§11.267) present. D-470 is "plan only; no Step 4 implementation, no Step 5, no merge" ✔ |
| Unit regression (my run, read-only) | `tests/Unit/Contexts/Organisation/Import`: OK (263 tests, 385 assertions). `tests/Architecture/ArchitectureRatchetTest.php`: OK (20 / 1363). `GovernanceDayConversionGuardTest`: OK (10 / 36). Worktree still clean afterwards |
| Ratchet ceilings | `BASELINE_CEILING = 219`, `OCCURRENCE_CEILING = 286` (`tests/Architecture/ArchitectureRatchetTest.php:49,59`) |
| PostgreSQL harness | **not run** (not necessary for a plan review) |

## 3. Sources inspected

- **The plan:** `docs/plans/20261202-0011-s5-step4-attestation-reads-prechecks-plan.md` (all 232 lines).
- **The parent plan:** `docs/plans/20261130-1430-s5-thin-organisation-import-coordinator-tactical-design-plan.md`. Sections: revision history; §6.1 (lines 151–180); §6.2 (182–280); §6.4; §6.6 (314–335); §7; §8 (368–432); §9; §10 (456–474); §11; §11a; §12; §13.
- **The decision record:** `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md`. Rows D-457 (line 2836), D-460 (2854), D-461 (2860), D-469 (2908), D-470 (2914), D-439 (2728), D-443 (2752) and D-422 (2597).
- **Governance, in the worktree:**
  - `app/Contexts/Governance/Application/Organisational/{RegisterAttestationLookup.php, RegisterPackageAttestations.php, KnowledgeState.php, KnowledgeBoundaryQuery.php}`;
  - `PublishedLanguage/{RegisterAttestationAnswer, RegisterAttestationOutcome, PackageAttestationsAnswer, PackageAttestationsOutcome, PackageAttestation, GovernanceDays}.php`;
  - `Domain/Organisational/{PartId, ResolutionId}.php`.
- **Organisation, in the worktree:**
  - `Application/Import/{ImportRunLifecycle, LockedRun}.php`;
  - `Application/Import/Ports/{ImportRunStore, ImportRunRecord, ImportStore, StoredSubmission}.php`;
  - `Domain/Import/{RegisterPackage, ValidationSnapshot}.php`;
  - `Domain/Calendar/CalendarDate.php`;
  - `Application/Published/{OrganisationCalendarQuery, LocalDateAnswer}.php`;
  - `Infrastructure/Import/{PostgresImportRunStore, PostgresSessionImportLock}.php`;
  - `Infrastructure/Database/OrganisationMigrations/2026_11_30_500400_create_organisation_import_runs.php`;
  - `Infrastructure/OrganisationServiceProvider.php` (bindings).
- **Shared:** `app/Contexts/Shared/Domain/ValueObjects/ActorId.php`.
- **Tests:**
  - `tests/Architecture/{ArchitectureRatchetTest.php, Support/ArchitectureRatchet.php, baselines/published-language.json, GovernanceDayConversionGuardTest.php}`;
  - `tests/Feature/Contexts/Governance/Organisational/{PostgresPackageAttestationsTest, PostgresRegisterAttestationReadSideTest, GovernancePostgresTestCase}.php`;
  - `tests/Feature/Contexts/Organisation/Import/{ImportPostgresTestCase, PostgresImportStoreTest}.php` (the tamper helper).
- **Evidence and guides:** the evidence folder listing (01–17, `SHA256SUMS`) and the guides listing (00–10).
- **Prior review:** `docs/publicdigit/architecture/reviews/2026-12-01-pbdigit433-s5-step3-close-out-independent-review.md` (S5S3-11, S5S3-13, S5S3F-4, S5S3F-6).
- **EKS:**
  - `engineering/verification/observations/briefing.jsonl` (local, git-ignored);
  - `.claude/settings.json` (the briefing-reminder hook command);
  - `package.json` scripts;
  - `scripts/knowledgeos/governance/engineering_path/eks_path.py` (`classify`, `briefing-reminder`, both read-only).

## 4. Scope and traceability (question A)

- **Each in-scope item traces correctly** to the parent plan:
  - §A items 1–8 → §6.1 table and steps 2–5, and §6.2;
  - item 9 → D-460 (c) (verified at line 2854: "the importer and the cited part are added to the run in Step 4") and §6.1 step 1 (S5P-14, S5V-3).
- **No Step 5 work.** Execution, intents, row re-validation, report and S-3/S-4 are excluded (§A "Excluded").
- **No silent rule change.** The only deviations are disclosed as gates: a new migration (G2), the `open` contract change (G2) and a new `package-unknown` result (G5).
- **Not disclosed (S4P-10):** the parent §10 says "A path outside this list is a stop condition". The Application files are listed explicitly there: `SubmitRegisterPackage(+Handler)`, `ExecuteAttestedImport(+Handler)`, `ImportReport`, `Ports/{AttestationReads, …}`. The Step 4 plan adds files outside that list:
  - `ImportPreChecks`, `PreCheckResult`;
  - `Ports/{CitedPartAnswer, PackageAttestationsList, RunInputs}`;
  - the migration `500500`;
  - the edits to Step 3 files.

  D-461 S5S3-10 is the precedent ("files … added in the plan's directories are within the plan's intent"). D-460 (a) is the migration precedent. The plan should state the deviation and cite those precedents.
- **Exclusions are respected.** Fixture text aside (S4P-3), the plan forbids Governance writes and persistence access. It should say this applies to production code. Test fixtures are discussed in S4P-3.

## 5. Architecture

- **Ownership.** Organisation owns the coordinator, the port `AttestationReads`, `AttestedPart`, `PreCheckRefusal`, `ImportPreChecks` and the run history. Governance owns C-1 and GB-4 and is consumed only through published reads. No context-map change. This matches §4 and §6.6 of the parent.
- **Layers.**
  - Domain `PreCheckRefusal` is pure.
  - Application `ImportPreChecks` is pure and takes `LocalDateAnswer` (Organisation's own published type, no cross-context import).
  - Infrastructure `GovernanceAttestationReads` is the only importer of Governance types.

  This matches the tripwire "Organisation Domain and Application import no other context" (§6.6).
- **Day conversion** happens in Infrastructure only, via `GovernanceDays::dateOf`, to `Domain\Calendar\CalendarDate`. This is consistent with D-376, S5V-4 and §6.4. `GovernanceDayConversionGuardTest` forbids only the 719162 offset and calendar-extension calls in `app/`. A `GovernanceDays::dateOf` call is permitted, and the guard is green today.
- **`AttestedPart` location (S4P-11).** The risk-tier list says `Domain/Import/AttestedPart.php`. Slice 4.1 says "`Application/Import/AttestedPart.php` (or Domain)". Either is legal, because `CalendarDate` is Organisation Domain. The plan must choose one. Domain is preferable: a value of pure Organisation types, consumed by a pure Application function.

## 6. Governance contracts (question B)

| Plan claim (§B) | Code | Result |
|---|---|---|
| C-1 `find(O, resolutionRef, partRef): RegisterAttestationAnswer`. `Found` / `NotFound` (`no-such-attestation`) / `Unknown` (`boundary-not-closed`, `basis-not-established`) | `RegisterAttestationLookup.php:30-55`, `RegisterAttestationAnswer.php:51-68` | ✔. `Unknown` carries `$reading->boundary->state->value`. Via `asKnownNow` this is only `boundary-not-closed` (`KnowledgeBoundaryQuery.php:26-33`). `KnowledgeState` also has `history-not-kept`, unreachable through `asKnownNow` (S4P-7) |
| `Found` carries the six fields plus `decisionDay` and `effectiveDay` (Governance `Day` ordinals) | `RegisterAttestationAnswer.php:27-36` | ✔. It also carries `organRef`, `sittingRef` and the competence fields, none of which Step 4 needs |
| Malformed citation → `\InvalidArgumentException` | `PartId`/`ResolutionId::fromString` throw on empty-after-trim | ✔ |
| GB-4 `list(O, package)`: `None` / `Consistent` / `Conflicting` / `Unknown(reason)`, with a list of `PackageAttestation` | `RegisterPackageAttestations.php:94-108`, `PackageAttestationsAnswer.php:114-129` | ✔ |
| `Conflicting` only for different package fingerprints | `PackageAttestationsAnswer::read` line 116–119 | ✔ (Q-G2, D-443) |
| A malformed package id throws | `PACKAGE_ID = /^[\x21-\x7E]{1,128}$/` | ✔. Not reachable for a stored package: Organisation's id rule `^[A-Za-z0-9._-]{1,64}$` (`RegisterPackage.php:16`) is a strict subset |
| Both refuse inside an open transaction; both require the routed organisation | docblocks of both classes; `PostgresPackageAttestationsTest` expects `NotTheRoutedOrganisation` (line 118) | ✔ (docblock plus Governance's own tests) |
| `today(O): LocalDateAnswer`: date or `NotEstablished` / `BeforeCalendar` / `Unavailable` | `OrganisationCalendarQuery.php:58-90` | ✔. `NotTheRoutedOrganisation` propagates (docblock line 27). G4 covers it |
| `GovernanceDays::dateOf(int)` → [y, m, d] | `GovernanceDays.php:235-252` | ✔. Refuses ordinals outside 0 … 3 652 058 |

**Answer types and reasons are mapped faithfully** in §C, with one exception: an unlisted `Unknown` reason has no defined outcome (S4P-7). Following S5V-6 ("an unlisted value fails the run"), the plan should state that an unlisted reason fails closed by throwing, with nothing recorded, and pin it with a test.

**"Never inside an open transaction" is satisfied by construction.** `underLock` runs `protect(interruptStale)` (which commits) and then `$body($lease)` at transaction level 0 (`ImportRunLifecycle.php:48-49`). `protect` itself refuses an operation that leaves anything but its own transaction open (`PostgresSessionImportLock` docblock, S5S3G-1). A Governance read placed inside `protect` would therefore fail loudly as well as being wrong. The plan's planted fault "a Governance read inside `protect`" is the right one.

## 7. Integrity and GB-4 six-field agreement (question C)

- **Integrity first.** `ImportStore::find` recomputes and fails closed (`ImportStoreIntegrityFailure`). The handler maps that to `refused (package-integrity)` and records it: the FK holds because the package row exists. This matches §6.1 step 2 and the table row "fp recompute".
- **Implementation risk.** The handler must catch `ImportStoreIntegrityFailure` **only around `find`**. `PostgresImportRunStore::write` also throws it, on 23505 (`PostgresImportRunStore.php:162-163`). A broad catch would turn a run-store rule violation into a false `package-integrity` refusal. Add a test.
- **C-1 (§6.1 step 3).** The six fields compared are package, fp(P), snapshot, fp(V), reference date and validation version. They are compared with the recomputed or stored values: `StoredSubmission.packageFingerprint` (recomputed, equal by construction), `package.id`, `package.referenceDate` (an ISO string; string equality is correct because both sides are canonical `YYYY-MM-DD`), `snapshot.id`, `snapshotFingerprint` and `snapshot.validationVersion`. ✔ Faithful.
- **GB-4 (§6.1 step 4, Q-S5-10 (a)).** D-457 phrases Q-S5-10 (a) as "every attestation of the package agrees on (fp(P), V, fp(V), referenceDate, version)", five items. The package id is implied by the by-package read, so "six fields" is equivalent. The plan's rule is faithful, because equality to the cited part is transitive once the cited part is in the list:
  - the cited part must be present (`None` included);
  - every listed attestation must equal the cited part on all six fields.

  S-5 must do this comparison itself, because GB-4 classifies only fingerprints (`PackageAttestationsAnswer.php:116-119`). The plan states this explicitly. ✔
- **Defence in depth (S4P-7).** The plan never maps GB-4's own `Conflicting` outcome directly. It is subsumed, because differing fingerprints are a field difference. Still, `Conflicting` → `conflicting-attestations` should be stated and tested regardless of the field comparison. This protects against a future change to Governance's classification.
- **`None` while C-1 is `Found` → `conflicting-attestations`.** This matches the table ("cited part absent") and §8 "C-1 / GB-4 edge cases". The reason name is odd for this case, but it is the decided table.
- **Boundary coherence (observation).** C-1 and GB-4 each close their own knowledge boundary, so they are two reads at two moments. D-443 §8a gives single-boundary coherence only to C-2's internal reader. For S-5 this is safe:
  - attestations are append-only, so a part found by C-1 is still listed by the later GB-4 read (or GB-4 answers `Unknown`);
  - a newly appearing disagreeing attestation is caught by GB-4.

  The plan does not say this. It should add one sentence, so that nobody "optimises" the reads into one boundary.

## 8. Date semantics (question D)

**The accepted rule** (§6.1 step 5, Q-S5-12 (a) in D-457, S5V-4, §6.4):
- read `today(O)` once;
- `referenceDate > today` → `reference-date-in-future` (retryable);
- `today < effectiveDate` or `today < decisionDate` → `attestation-not-yet-in-effect` (retryable);
- the Infrastructure adapter converts the days with `GovernanceDays::dateOf`, and Application compares `CalendarDate`s only.

**The plan (§C step 3):** the same rule, with equality allowed. Refusals of `today` come first (`Unavailable` → `calendar-unavailable`; `NotEstablished` and `BeforeCalendar` → `no-organisation-today`), then the reference date, then effective or decision. ✔ Faithful, and consistent with §6.4's chain "today ≥ reference date ≥ start".

**Two points to add:**
- State that the decision and effective dates come from the **C-1** answer, the cited part. GB-4 items also carry days, but Q-S5-10 does not compare them.
- The pass result carries `today` so that Step 5's intents reuse it (§6.4 "read once at the pre-check and used for every intent created in that run"). This is in the plan (§C step 6). ✔

**Order (S4P-6).** The handler reads C-1, GB-4 and `today()` first, then applies the pure `ImportPreChecks` (§C, handler steps 3–4). The recorded refusal is the same as with sequential evaluation. But exception precedence changes: a GB-4 or calendar exception (e.g. `NotTheRoutedOrganisation`) pre-empts a refusal C-1 had already decided. And GB-4 closes a boundary that a sequential evaluation would not reach. Both are acceptable under G4, but the plan should **either** read sequentially with early exit **or** state the eager choice and test it.

## 9. Lock, lifecycle and transactions (question E)

| Requirement | Plan | Code basis | Result |
|---|---|---|---|
| Lock before the pre-checks | `underLock` first | `ImportRunLifecycle.php:42-45` | ✔ |
| Stale marking right after the lock | already inside `underLock` | line 48, through `protect` | ✔ (breaks under the proposed `NOT VALID` CHECK, S4P-1) |
| Governance reads outside `protect` | §C last bullet, §D order | body runs at transaction level 0 | ✔ |
| Run write through `protect` | `open(Refused, reason, inputs)` | `ImportRunLifecycle::open` line 64 | ✔ |
| Lock loss | failure matrix: `LockLost`, nothing recorded | the proof is the first statement in the protected transaction | ✔. The test plan (§G) does not list a test for it (S4P-12) |
| Step 3 proof not weakened | "Nothing new in the lock model" | the contract change touches only the arguments of `open` | ✔, provided slice 4.3 changes no `protect` / `PostgresSessionImportLock` code. Add that as an explicit stop condition (it partly exists: "a lock or transaction change appears necessary") |

**S5S3F-6 (open observation, close-out review):** `PostgresImportRunStore::open` reads via `selectOne` without `useReadPdo=false`. It is harmless only because `open` is called inside `protect`. Slice 4.3 rewrites `open` anyway, so the plan should carry S5S3F-6 forward explicitly. It currently lists it only generically under "Observations carried".

## 10. G1–G5: detailed assessment and recommendations

### G1: published-language entries
- **Verified:**
  - `tests/Architecture/baselines/published-language.json` lists `GovernanceDays` (line 6), `AttestedMembershipAuthorityCheck`, `AuthorityAnswer` and `AuthorityVerdict`, but **none** of the seven C-1 / GB-4 types;
  - no `app/` file outside Governance names `RegisterAttestationLookup` or `RegisterPackageAttestations` today;
  - `ArchitectureRatchet.php:201` counts any reference from context X to `App\Contexts\Y\…` (Y ≠ X, ≠ Shared) that is not listed, so the adapter needs the entries.
- **Minimum necessary:**
  - the two services, the two answers and the two outcome enums are needed as soon as the adapter compares outcomes;
  - `PackageAttestation` is needed only if the adapter names the type (e.g. a typed closure), but listing it is honest and is already decided.
- **Authority:** D-457 **Q-S5-13 (i)** and parent §6.6 already decided exactly these seven Governance entries. G1 is therefore a **confirmation, not a new decision** (S4P-4). D-422 / D-415 (`GovernanceDays` placed in Governance's published language) and its listing during S-4 (commit `92a808a15`, citing D-439) are precedents. D-439 itself does not name `GovernanceDays`.
- **Recommendation: YES.** Cite Q-S5-13 (i). State the expected delta at RED: +7 entries in `published-language.json`, ceilings 219 / 286 unchanged, `test_every_published_language_entry_names_an_existing_type` green.

### G2: persisting the importer and the cited part; the contract change (MAJOR concern verified)

**The concern is correct.** PostgreSQL's `ALTER TABLE … ADD CONSTRAINT … NOT VALID` skips only the initial scan of existing rows. The constraint is still enforced on every later INSERT **and UPDATE** of any row, old or new (PostgreSQL documentation, ALTER TABLE, `NOT VALID`).

**The failure chain** (`500400` plus Step 3 code):
1. A database applied 500400 (the plan's own premise for `NOT VALID`, §D) and holds a `running` run, e.g. from a crashed Step 3 or 4 test or development run. That row has `importer` / `resolution_ref` / `part_ref` = NULL after 500500.
2. The next run of that package calls `underLock` → `protect(interruptStale)` → `UPDATE org_import_runs SET state = 'interrupted' … WHERE state = 'running'` (`PostgresImportRunStore.php:111-115`). The new row version still has NULL inputs, so the CHECK fails with **23514**.
3. `write()` maps any non-23505 `QueryException` to `ImportStoreUnavailable` (`PostgresImportRunStore.php:161-165`). `protect` rolls back, `underLock` throws before the body runs (`ImportRunLifecycle.php:48`) and the lock is released. The same happens on every later attempt.
4. Result: **the package is permanently unrunnable on that database** (until manual SQL). It is misreported as "store unavailable", and the classifier does not allow-list SQLSTATE 23514, so it is "fail". This reintroduces the S5P-2 risk ("a permanently blocked package", parent §12). `end()` on an old running row fails the same way.
5. The plan's migration test ("the CHECK refuses a new row without the inputs; `NOT VALID` keeps old rows", §G) **would not detect this**: tests start from a fresh schema, where no pre-500500 `running` row exists.

The scope is limited (development and test only, D-288; the branch is unmerged), so production is not at risk today. But the design is wrong as written, and it would become a latent defect the moment 500500 runs against any database holding a stale run.

**Alternatives:**

| Option | Assessment |
|---|---|
| (1) **Recommended:** a fully VALID **all-or-nothing** CHECK `(importer IS NULL) = (resolution_ref IS NULL) AND (importer IS NULL) = (part_ref IS NULL)` plus VALID shape CHECKs (NULL passes). The **"required on new rows"** rule goes in the existing `org_import_run_rules()` INSERT branch (500500 does `CREATE OR REPLACE FUNCTION`, as 500400 already does). The UPDATE branch's identity rule is extended to the three new columns (immutable) | Old rows stay valid and updatable (stale recovery works). Every new row must carry inputs. Inputs can never be changed or blanked later. The database remains the enforcement point (D-460 (c)). Forward-only, no edit to the accepted 500400 |
| (2) the `NOT VALID` CHECK as proposed | **Rejected:** breaks stale recovery (above) |
| (3) nullable columns, no CHECK | Weaker: D-460 (c) is enforced only in PHP. Acceptable only as a fallback |
| (4) a separate inputs table keyed by `run_id` | Presence cannot be enforced at INSERT without a deferred constraint trigger. More moving parts, and `runs()` needs a join. Not justified |
| (5) amend the unmerged 500400 | Contradicts D-460 (a) ("the accepted … migration is unchanged") and the approach of not editing accepted migrations. Databases that already applied 500400 would silently lack the columns. **Not recommended** |

**Contract change.** `ImportRunStore::open(O, P, RunState, ?reason, RunInputs)` and `ImportRunLifecycle::open(…, RunInputs)` are additive in data but **breaking in signature**: a required parameter on an accepted port. Every implementer must change:
- `PostgresImportRunStore`;
- `RoutedImportRunStore`;
- every fake;
- the Step 3 tests.

That is unavoidable and correct. §6.1 step 1 requires the inputs on **every** run, including Step 5's `running` runs, so an optional parameter would be wrong.

**Approve as a disclosed contract change**, on these conditions:
- (a) the Step 3 test assertions are unchanged; only the new argument is added, and the evidence shows the diff;
- (b) no change to `protect`, `underLock`, `end`, `interruptStale` or the lock class;
- (c) the plan states whether `ImportRunRecord` / `runs()` also exposes the inputs (S4P-13). If yes, that is a second disclosed contract change. If no, the end-to-end assertion "the refused run row carries importer and citation" must read the table directly in the test.

**Shapes (S4P-16).** "The shapes follow `ActorId` and Governance's id rules" (§D) is underspecified:
- `ActorId` refuses `empty(trim($v))` and throws `\DomainException`;
- `PartId` / `ResolutionId` refuse `trim($v) === ''`;
- PHP `trim` strips ` \t\n\r\0\x0B`, while PostgreSQL `btrim(x)` strips spaces only.

Define the exact SQL predicate (e.g. `importer ~ '\S'`, or no shape CHECK beyond non-NULL, leaving shape to the value objects). Test whitespace-only values.

**Recommendation: YES to persisting the inputs (D-460 (c)) and to the contract change, with option (1) replacing the `NOT VALID` CHECK.** Split the gate into **G2a** (persistence design) and **G2b** (the `open` contract change) so that the Principal decides each separately.

### G3: no `running` run in Step 4
- **Consistent with §6.2:** `running` is "entered when the lock is taken and the pre-checks pass". Opening it in Step 4 with nothing to execute would create a `running` row that must be ended artificially (`completed` would be untruthful; §6.8 "Truthfulness").
- **What is missing (S4P-5).** Flow §E.1 ends "→ release", while G3 says "Step 5 opens `running` and executes within the same lock hold". Both hold, but the plan must state the boundary explicitly:
  - (i) `pre-checks-passed` is an **interim, non-published** Step 4 result. Step 5 replaces it by continuing inside the same `underLock` body: no second acquire, no second pre-check;
  - (ii) Step 5's first write is `open(Running, inputs)` through `protect`, which re-proves lock ownership. A lock lost between the reads and that write therefore yields `ImportLockLost` and nothing executes, so no re-check is needed;
  - (iii) until Step 5 lands, a passed pre-check leaves **no run history**. §6.8 "each run's state and pre-check result" is satisfied only from Step 5 on. That is acceptable because there is no entry point (§A "Excluded").
- **Step 5 behaviour is not assumed** beyond this hand-over.
- **Recommendation: YES**, with (i)–(iii) written into the plan.

### G4: exceptions before a run row
- **Consistent with the schema:**
  - a run can be inserted only as `running` or `refused` (trigger, `500400` lines 50–54), so a pre-check exception cannot be recorded as `failed`;
  - "refused" is reserved for the decided reasons;
  - inventing a new reason is forbidden (S5V-6).
- **Consistent with §6.2's exception policy (fail closed, propagate).** That policy is worded for execution, but the same principle applies.
- **Store unavailable:** recording it is impossible.
- **Stale-marking failure:** the body never runs; correct.
- **Malformed citation:** better refused **before** the lock, when the command is constructed (validating `ActorId` and the citation ids), so that the error has no lock side effect. This is an observation, not a blocker (S4P-8).
- **Classifier:** the "Retry: per classifier" column in §F is vague. In the pre-check phase there is no row to make wait, so the classifier at most labels the exception. Reword (S4P-15).
- **Recommendation: YES.**

### G5: never-submitted package
- `org_import_runs_package_fk` (`500400` line 37) makes recording impossible.
- Returning `package-unknown` as a result, not a reason, matches D-460 (b)'s "result only, nothing written" for the analogous lock case.
- Note: the lock is taken for an unknown (O, P) before `find`. This is harmless: stale marking is a no-op and the key is namespaced.
- **Recommendation: YES.**

## 11. Test-plan assessment (question K)

**Covered well:**
- one test per pre-check table row;
- order;
- each of the six fields in C-1 and in GB-4 items;
- date boundaries with equality;
- adapter mapping against real Governance on PostgreSQL;
- the day round trip;
- routing isolation, including a non-routed organisation;
- "not inside a transaction";
- concurrency, stale recovery and the integrity tamper (the `ImportPostgresTestCase::tamper` helper exists, line 57–60);
- the ratchet;
- the planted faults, which extend parent §8;
- regression by name.

**Factual error (S4P-3).** §B and §G say Governance's fixtures "record attestations through Governance's commands". They do not:
- `GovernancePostgresTestCase::seedAttestation` (lines 150–160) builds a Governance **Domain** `Resolution::record(...)` and commits it through Governance's **Infrastructure** store;
- only the organ is established through a command (`EstablishOrganHandler`);
- the two base classes are also in different hierarchies: `GovernancePostgresTestCase extends MembershipPostgresTestCase`, while `ImportPostgresTestCase extends OrganisationCalendarPostgresTestCase`.

The plan must state the real fixture approach. Either:
- (a) reuse `seedAttestation` (test-side use of Governance persistence: say so, and confine it to tests), or
- (b) record through `RecordResolutionHandler`, which `PostgresDecisionTransactionRaceTest` uses (heavier set-up).

Either way, it must name how the two test-case hierarchies are combined. Parent §8 asked for "record the attestation through Governance's commands", so (a) is a disclosed test-only deviation.

**Missing tests to add:**
1. **Migration:** a `running` row inserted before 500500's rules apply (simulate by inserting under the 500400 rules, or by a superuser write via the tamper helper) is then `interruptStale`d successfully and ends `interrupted` with NULL inputs. A new INSERT without inputs is refused. Partial inputs are refused. An UPDATE that changes or blanks an input is refused (S4P-1, S4P-2).
2. **Lock lost before the refused-run write:** `ImportLockLost`, nothing recorded.
3. **Unlisted `Unknown` reason** from C-1 or GB-4 → fail closed (S4P-7).
4. **GB-4 `Conflicting` outcome** → `conflicting-attestations` even if a (faulty) comparison passed (S4P-7).
5. **Identical duplicate attestations** of the cited content (GB-4 `Consistent`, Q-G2) → pass.
6. **Exceptions, each named:** `ImportStoreUnavailable`; `NotTheRoutedOrganisation` from C-1, from GB-4 and from `today()`; `\InvalidArgumentException` for an empty citation; `GovernanceDays::dateOf` / `CalendarDate` refusal (an out-of-range day) → propagate, no run row, lock released.
7. **Integrity catch scope:** an `ImportStoreIntegrityFailure` from the run store is not turned into `package-integrity`.
8. **Order across groups:** integrity vs C-1 `Unknown` → `package-integrity`; C-1 failing while GB-4 also fails → the C-1 reason; calendar refused while dates would also fail → the calendar reason; reference date in the future and effective date in the future → `reference-date-in-future`.
9. **`today()` called exactly once** (fake counter).
10. **Day round trip** with the parent's dates (1969-12-31, 1970-01-01, 2000-02-29, 2026-11-30) and the ordinal-range ends. Fixture ordinals such as `40` become year-0001 dates, so "not yet in effect" fixtures must derive future ordinals from `GovernanceDays::dayOf` (S4P-17).

**Planted faults:** add "a VALID-only check on INSERT omitted (a row without inputs accepted)" and "the new inputs mutable on UPDATE".

## 12. Risks and stop conditions (question L)

- **Slices 4.1–4.5:** coherent. Dependencies are correct (4.4 needs G3–G5 and 4.1–4.3). One commit per slice, evidence 18 onward, guide 11 (the guides run 00–10 and the evidence 01–17, verified).
- **Git discipline** (no merge or push; foreign `e97f3612d` handled at the merge gate) is consistent with D-470.
- **Stop conditions are adequate.** Add:
  - "any change to `protect`, the lock class, `underLock`, `end` or `interruptStale`";
  - "a path outside the disclosed list".
- **Risk tier R2:** correct. I re-ran the classifier read-only on the full anticipated set, adding:
  - the Step 3 files to be edited (`Ports/ImportRunStore`, `ImportRunLifecycle`, `PostgresImportRunStore`, `RoutedImportRunStore`);
  - `Ports/RunInputs`, `Domain/Import/PreCheckRefusal`;
  - `OrganisationServiceProvider`;
  - `tests/Architecture/baselines/published-language.json`.

  The result is still **R2**, with no R3. The baseline file is R2 ("architecture fitness functions"). The plan's assessed list omits these paths (S4P-9) and should record the full list.

## 13. Missing or weak evidence

- §B's fixture claim is unsupported (S4P-3).
- §D's "`NOT VALID` so that rows … are not rejected" omits UPDATE semantics (S4P-1).
- G1 cites D-439 as precedent, not the deciding act Q-S5-13 (i) (S4P-4).
- No statement of the expected ratchet delta (parent §6.6 had one).
- The claim "both refuse inside an open transaction" rests on docblocks and Governance's own tests. That is adequate, but slice 4.1's PostgreSQL adapter test should demonstrate it (it is in §G ✔).

## 14. Findings by severity

| ID | Severity | Source (plan line) | Evidence | Consequence | Recommendation |
|---|---|---|---|---|---|
| **S4P-1** | **MAJOR** | §D lines 109–113; §G line 172; §J G2 line 204 | PostgreSQL enforces `NOT VALID` CHECKs on later UPDATEs; `interruptStale` UPDATE (`PostgresImportRunStore.php:111-115`); `write()` maps 23514 → `ImportStoreUnavailable` (161–165); `underLock` throws before the body (`ImportRunLifecycle.php:48`) | A pre-500500 `running` row blocks its package permanently and is misreported as "store unavailable"; the planned test would not catch it | Replace with G2 option (1): VALID all-or-nothing CHECK plus shape CHECKs; INSERT-time requirement in `org_import_run_rules()`; add migration test 1 of §11 |
| **S4P-2** | MINOR | §D | Trigger identity rule covers only id, run, package, started_at (`500400` lines 57–59) | Importer and citation could be rewritten or blanked by a later UPDATE (e.g. `end`) without the DB refusing | 500500 extends the UPDATE identity rule to the three new columns; test it |
| **S4P-3** | MINOR | §B line 68; §G line 160 | `GovernancePostgresTestCase::seedAttestation` (150–160) uses Domain `Resolution::record` plus store commit; different base-class hierarchies | False factual claim; hidden test-side Governance persistence use; fixture design not planned | Correct the text; choose (a) `seedAttestation` disclosed test-only or (b) `RecordResolutionHandler`; name how the test cases are combined |
| **S4P-4** | MINOR | §B line 67; §J G1 line 203 | D-457 Q-S5-13 (i); parent §6.6 lists exactly these 7; `published-language.json` | G1 presented as an open decision; D-439 is not the deciding act | Cite Q-S5-13 (i) as the authority (G1 = confirmation); state +7 entries, ceilings 219/286 unchanged |
| **S4P-5** | MINOR | §E line 125; §J G3 line 205 | §6.2 run states | Step 4/5 hand-over implicit (lock release in Step 4 vs "same lock hold" in Step 5) | Write G3 (i)–(iii) of §10 into the plan |
| **S4P-6** | MINOR | §C lines 99–105 | handler reads C-1, GB-4 and today before the pure checks | Exception precedence differs from the check order; extra boundary close | Read sequentially with early exit, or disclose eager reads and test the precedence |
| **S4P-7** | MINOR | §C lines 88–92 | `RegisterAttestationAnswer::unknown($through, $state->value)`; `KnowledgeState::HistoryNotKept`; GB-4 `Conflicting` not mapped explicitly | Undefined outcome for an unlisted reason; a reliance on comparison only | Unlisted reason → fail closed (throw, nothing recorded); GB-4 `Conflicting` → `conflicting-attestations` explicitly; tests 3–4 |
| **S4P-8** | OBSERVATION | §E line 128; G4 | ids validated by `ResolutionId`/`PartId`/`ActorId` | A malformed citation is detected after the lock and the stale marking | Validate in the `ExecuteAttestedImport` command before the lock |
| **S4P-9** | MINOR | plan lines 17–19 | classifier re-run: R2 with the full path set | Incomplete record of the assessed paths | Record the full path list (incl. edited Step 3 files, provider, `published-language.json`) |
| **S4P-10** | MINOR | §H slice table | parent §10: "A path outside this list is a stop condition" | Undisclosed deviation from §10's explicit list | Disclose, citing S5S3-10 (D-461) and D-460 (a) |
| **S4P-11** | MINOR | lines 18, 86, 180 | `Domain/Calendar/CalendarDate` | `AttestedPart` placed inconsistently; date source unstated | Choose Domain; state that its dates come from C-1 |
| **S4P-12** | MINOR | §G | §11 of this review | Missing tests (lock loss, exceptions by name, catch scope, cross-group order, today once, duplicates) | Add tests 1–10 of §11 |
| **S4P-13** | OBSERVATION | §D line 114 | `ImportRunRecord` has no input fields | Unclear whether the read side changes (another contract change) | State it |
| **S4P-14** | OBSERVATION | §J line 219 | close-out review: S5S3F-6 (`open` uses `selectOne` without `useReadPdo=false`) | `open` is rewritten in 4.3 | Carry S5S3F-6 explicitly; keep `open` inside `protect` only |
| **S4P-15** | OBSERVATION | §F lines 140, 142 | no row waits during pre-checks | "Retry: per classifier" is vague | Reword: the exception propagates; the classifier only labels it |
| **S4P-16** | IMPLEMENTATION RISK | §D line 112 | PHP `trim` vs PostgreSQL `btrim` | DB and PHP shape rules diverge | Define the exact SQL predicate; test whitespace-only values |
| **S4P-17** | IMPLEMENTATION RISK | §G | fixtures use day ordinals like 40 (`PostgresPackageAttestationsTest.php:69-73`) | Future-effective tests built wrongly | Derive ordinals with `GovernanceDays::dayOf` |
| **S4P-18** | PRINCIPAL DECISION | §J G2 | two separable questions | One gate bundles a schema design and a contract change | Split into G2a / G2b |

No BLOCKER.

## 15. Verdict

**ACCEPT WITH CONDITIONS.** The plan is ready for the Principal's decision once these plan-text corrections are made (no code):
- **C1 (S4P-1, S4P-2):** replace the `NOT VALID` CHECK with option (1), make the new columns immutable, and add the migration test.
- **C2 (S4P-3):** correct the fixture claim and plan the fixture approach.
- **C3 (S4P-4, S4P-5, S4P-7, S4P-9, S4P-10, S4P-11, S4P-12):** citation, hand-over, fail-closed mappings, path record, deviation disclosure, placement and tests.

S4P-6, S4P-8 and S4P-13 to S4P-17 may be absorbed into the slices.

## 16. Principal decision recommendations

| Gate | Recommendation | Condition |
|---|---|---|
| G1 | **Yes**, as a confirmation of D-457 Q-S5-13 (i) | +7 entries; ceilings 219/286 unchanged; verified at RED |
| G2a | **Yes** to persisting the importer and the cited part in a new migration 500500 | **Not** with a `NOT VALID` CHECK. Use a VALID all-or-nothing CHECK plus shape CHECKs, the INSERT-time requirement in `org_import_run_rules()`, and immutable inputs on UPDATE. Test stale recovery of a pre-500500 `running` row |
| G2b | **Yes** to `RunInputs` on `ImportRunStore::open` / `ImportRunLifecycle::open` (required) | Step 3 assertions unchanged (diff in evidence); no change to `protect`/lock/`end`/`interruptStale`; the read side (`ImportRunRecord`) stated |
| G3 | **Yes** | Interim `pre-checks-passed`; Step 5 continues in the same `underLock` body, with its first write `open(Running)` through `protect`; no history of passes until Step 5 |
| G4 | **Yes** | Plus an unlisted reason fails closed; optionally, the citation is validated before the lock |
| G5 | **Yes** | — |

## 17. EKS status

- **Briefing `572e6a304e05483ea45cf75c0d709bcc`:**
  - present in `engineering/verification/observations/briefing.jsonl` (local, git-ignored);
  - `event: prepared`, `outcome: refusal`, `reason: MISSING_PACKAGE`;
  - `head_commit: 6b241cec88af2534a357158480e25821f8559f31` (the D-470 record commit, an ancestor of `3ee68853a`);
  - request path `app/Contexts/Organisation/Application/Import/ExecuteAttestedImportHandler.php`, one candidate context `organisation`, package source the non-authoritative Membership pilot draft.

  This matches the plan's line 5 and its contribution record (lines 7–13).
- **Hook reminder:** I fed the plan to the `briefing-reminder` hook command through stdin, read-only (it never writes the log). It returned the expected non-blocking reminder: "Briefing 572e6a30… was a refusal (MISSING_PACKAGE). The plan must report the refusal and must not invent architectural answers for that scope", exit 0. The plan complies: every rule cites the parent plan, a decision or code, and open points are gates.
- **No EKS input received** (refusal; nothing supplied). A recorded briefing shows preparation only, not reading or application.

## 18. Evidence paths and commit references

- Plan: `docs/plans/20261202-0011-s5-step4-attestation-reads-prechecks-plan.md` @ `3ee68853a`.
- Parent: `docs/plans/20261130-1430-s5-thin-organisation-import-coordinator-tactical-design-plan.md` (Rev 2.1, D-457).
- Decisions: `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md` §11.254–§11.267; D-460 (line 2854), D-457 (2836), D-470 (2914), D-443 (2752), D-422 (2597).
- Worktree HEAD `404eb2dcd` (branch `organisation/s5-thin-import-coordinator`); key files:
  - `app/Contexts/Organisation/Infrastructure/Database/OrganisationMigrations/2026_11_30_500400_create_organisation_import_runs.php` (lines 37–71);
  - `app/Contexts/Organisation/Infrastructure/Import/PostgresImportRunStore.php` (109–169);
  - `app/Contexts/Organisation/Application/Import/ImportRunLifecycle.php` (40–65);
  - `app/Contexts/Governance/Application/Organisational/RegisterAttestationLookup.php` (30–55) and `RegisterPackageAttestations.php` (94–108);
  - `.../PublishedLanguage/PackageAttestationsAnswer.php` (114–129);
  - `tests/Feature/Contexts/Governance/Organisational/GovernancePostgresTestCase.php` (150–160);
  - `tests/Architecture/baselines/published-language.json`;
  - `tests/Architecture/ArchitectureRatchetTest.php` (49, 59);
  - `tests/Architecture/Support/ArchitectureRatchet.php` (201).
- Prior review: `docs/publicdigit/architecture/reviews/2026-12-01-pbdigit433-s5-step3-close-out-independent-review.md` (S5S3F-6).
- Commits: `6b241cec8` (D-470 record; briefing head), `92a808a15` (the `GovernanceDays` listing during S-4), `e97f3612d` (foreign, EKS-119).
- My runs (read-only): Organisation Import unit 263/385 OK; ArchitectureRatchetTest 20/1363 OK; GovernanceDayConversionGuardTest 10/36 OK; classifier → R2; briefing-reminder → refusal reminder, exit 0. No PostgreSQL harness run; no background processes.
