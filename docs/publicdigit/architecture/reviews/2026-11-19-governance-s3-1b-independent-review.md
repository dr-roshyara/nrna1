# Governance S3-1b (application layer): independent review

| | |
|---|---|
| **Date** | 2026-11-19 |
| **Subject** | PBDIGIT-389 step **S3-1b**: `304fe9512`, `c067ccc12`, `22a763645`, `ec7230777`, `2965ea623` (and the test-only `989226e88`, D-308/D-309), on HEAD `acbc77014` |
| **Reviewer** | A fresh Claude subagent (Claude Code), commissioned to review S3-1b. See §1 for independence. |
| **Verdict** | **`NOT_READY_FOR_PRINCIPAL_ACCEPTANCE`**. There is one blocking finding (B-1): the same unit can be attached to a committee twice at once, and detaching a committee's only unit can then leave the committee and its office holders in place. |
| **Not decided here** | Acceptance and every business question. Only the Principal decides. |

## 1. Reviewer identity and independence

- **Who:** a newly started Claude subagent. It had no access to the implementing session's ("Session A") conversation, reasoning or notes. It worked only from the repository, the commits, the saved mutation reports and its own test and mutation runs.
- **What that independence does not cover:** the reviewer comes from **the same model family as the author**. It is **not** a human review and **not** an external review. Its blind spots may overlap with the author's.
- **Order of work:** findings §3 to §5 were formed from code, tests and probes **before** the self-review (`2026-11-18-governance-s3-1b-acceptance-review.md`) was read. §6 compares the two.
- **Repository changes:** read-only, except for this file. Probes and mutant copies were kept in the session scratchpad (`…/scratchpad/s31b-independent-review/work/`). Nothing under `app/` or `tests/` was edited.

## 2. Scope and materials inspected

- **Code (read in full):** every file in `app/Contexts/Governance/Application/Organisational/**` (45 files, including the ports) and the domain aggregates and value objects in `app/Contexts/Governance/Domain/Organisational/**` (`Organ`, `Position`, `Resolution`, `Part`, `CompetenceEvaluation`, `FoundingRegistrar`, `ActiveUnits`, `Basis`, `UnitRef`, `Day`, `Violation`, `TenureEndReason`).
- **Tests:** the test lists of every application test file. In full: `CommandTestCase` and the doubles `InMemoryGovernanceStore` and `StubRecordingAuthority`. Selectively: `CommandBoundaryTest` and `OrganTest`.
- **Decisions (register rows):** D-12, D-24, D-145, D-148, D-157, D-291, D-295 to D-311, D-325.
- **Story:** the status lines of PBDIGIT-389. **Guides:** `developer_guide/governance/04` to `08`, checked for any claim of event delivery.
- **Mutation evidence:** `inputs/historical-run9-at-22a763645.json` and `inputs/latest-run12-before-2965ea623.json` (SHA256SUMS verified OK), plus this reviewer's own run on the current code.
- **Not inspected:** the full GTS tactical design rev4 (consulted only through the decision rows), the S3-1a review package, and anything in S3-1c, S3-1d or S3-1e.

## 3. Architecture and business-invariant assessment

### 3.1 Layers and dependency direction: met
- Application → Domain → `Shared\Domain\ValueObjects\TenantId` only. No domain file imports the application layer. Neither layer imports Laravel, Eloquent, Carbon, DateTime, `DB::` or HTTP (grep confirmed, and both purity guards pass, §4).
- Commands are plain readonly DTOs. Handlers depend only on port interfaces. There are no facades, no clock (days are caller-supplied ordinals) and no framework exceptions.

### 3.2 RecordingPipeline (`RecordingPipeline.php:33-62`): met, with two hardening notes
- **Order:** idempotency recall → recording-authority question → domain decision → **one** `commit` that carries the changes, the events, the key, the fingerprint and the authority evidence. A refusal or a domain violation returns before `commit`, so nothing is stored.
- **Authorised / Refused / Undetermined:** `Undetermined` → `Waiting` and `Refused` → `Refused` + `RecordingNotAuthorised`. Neither commits. **`Undetermined` is never treated as authorised.** Tests: `RecordingPipelineTest::test_an_undetermined_recording_authority_waits_and_records_nothing` and `OrganCommandsTest::test_an_undetermined_recording_authority_waits`.
- **Missing port:** a recording command with no port throws `LogicException`. This fails closed, as an exception rather than an outcome (test present).
- **Idempotency:** the key is scoped per organisation. Same key + same fingerprint → `Replayed` (no second question, no second effect). Same key + different fingerprint → `IdempotencyKeyReused`. Refusals are not remembered. The fingerprint is a hash of every public field except the key, including the basis, the recorder and `recordedOn`.
- **Hardening note N-1 (non-blocking):** line 45 treats **any** answer other than `Undetermined` or `Refused` as authorised. `AnswerKind` is a closed three-case enum, so this is safe today. A fourth case added later would be treated as authorised (fail-open). An explicit `match` on `Authorised` would remove that risk.
- **Doc note N-2:** the class doc says authority is asked "on every attempt", but a replay is answered before authority is asked. The test confirms the replay behaviour is intended, so only the wording is inaccurate.

### 3.3 Registrar bootstrap (D-148): met as designed, with one residual risk
- `BootstrapFoundingRegistrarHandler` runs the pipeline with `request = null`, so no recording authority is asked. This matches D-148 / GTS §5: the platform only checks that both documents are filed, and it creates no authority. The handler records once per organisation, and the documents are looked up per organisation.
- **Residual risk R-3:** because nothing is asked, **any caller who can invoke this command** can create the founding-registrar record once two filed document references exist. The protection must therefore come from the entry point (HTTP / Application Service, not yet built). The command layer does not provide it. A check-then-act race on "already recorded" is part of F-1.

### 3.4 Tenant isolation: met at the port level
Every repository call, `UnitsAsAt`, `FiledDocuments`, `recall` and `commit` takes the `TenantId`. `UnitRef`s are built from the command's organisation, and `Organ::requireAttachable` and `Position::create` reject a unit of another organisation. The doubles key everything by organisation. Isolation in the database depends on the S3-1c adapters honouring the `TenantId` parameter.

### 3.5 Business decisions in the code
| Decision | Where | Assessment |
|---|---|---|
| D-24 vacancy needs a decision; an ended term is never revived | `EndTenureHandler`, `Position::endTenure` | met. `VacatedByDecision` requires a `ResolutionPart` basis, and `BasisResolver` requires it to be recorded and competent. |
| D-66 / D-145 reasons are rule effects | `EndTenureHandler.php:43-44` | met (a caller cannot claim `abolition` or `organ-ended`) |
| D-145 offices end with their committee, same commit | `OrganEndEffect` | met for well-formed committees. **Broken by B-1** for a committee holding a duplicate attachment. |
| Term needs an active organ (D-297(5)) | `StartTenureHandler.php:50-52` | met |
| D-300 only worked-out or asserted competence is a basis | `BasisResolver.php:37-39` | met; fail-closed |
| D-301 / D-306 joint committee detach or end only on a resolution part, `Refused` otherwise | `JointCommitteeBasis`, checked before `BasisResolver` | met. However, "joint" is counted as **attachments**, not **distinct units**, which is how B-1 misclassifies a single-unit committee. |
| D-304 (+ D-308, D-309) no end, detach or abolition before a later recorded fact | `Organ::requireNoLaterFact`, `Position::requireNoLaterTenureFact`, `Position::organEnded` | met for the facts D-304 lists. **Does not cover** (a) a backdated **attachment** (Q-1) or (b) a committee's own recorded **resolutions** (Q-2). |
| D-298 committee-kind rule deferred | `Organ` has no kind attribute, and no cross-organ check exists in `EstablishOrganHandler` | met: nothing silently enforces an interpretation |
| D-291 / D-167 no authority from hierarchy | no hierarchy logic anywhere in S3-1b | met |

### 3.6 Events: produced, not delivered
Domain events are released into `Changes::events` and committed with the aggregates. `GovernanceOutcome::recorded` returns them. There is no outbox and no dispatcher. No guide claims delivery. Two wording nits: `RecordResolutionHandler`'s docblock and a test name say "announces" or "announced". That means "produces the event", not delivery.

### 3.7 Fail-closed behaviour
The pipeline and the bases fail closed: an unknown resolution, an unknown part, a non-authorising competence, a joint committee on evidence, `Undetermined`, a missing port, an unknown reason or part type (`InvalidArgumentException`). The exception is B-1, where an unchecked duplicate weakens a domain invariant rather than refusing.

### 3.8 Blocking finding B-1: the same unit attached on overlapping periods
**Root cause:**
- `Organ::establish` (`Organ.php:39-55`) does not reject duplicate units.
- `Organ::attach` (`Organ.php:92-101`) checks only "already attached **on the day `on`**". It does not check overlap with recorded intervals that start later.
- `EstablishOrganHandler.php:49` passes `unitIds` through unchecked.

**Reproduced through the real handlers** (probe `work/ReviewerProbeTest.php`, built on `CommandTestCase` and its doubles):

| Probe | Input | Observed |
|---|---|---|
| P1a | `EstablishOrgan` with `unitIds = [ROOT, ROOT]`, chair appointed, then `DetachUnit(ROOT)` from evidence | `Refused: joint_committee_needs_a_resolution`. A single-unit committee is treated as joint (D-301 misapplied). |
| P1b | the same, with a competent resolution part | **`Recorded`**, but **organ `endedOn = null`, ROOT still attached at day 60, the chair still holds office at day 60.** Round 7 ("detaching the last unit ends the organ") and D-145 / D-297(5) are not applied. |
| P4 | ROOT from 10; DISTRICT attached 20, detached 30 (by resolution); then `AttachUnit(DISTRICT, on 15)` from evidence | **`Recorded`**: 3 attachments on day 25 (DISTRICT twice), and DISTRICT is still attached on day 40 although its detachment at 30 is recorded. A later fact is effectively voided, contrary to D-304's "later facts are never voided". |

**Why blocking:** the defect is reachable through two authorised S3-1b commands, and it defeats invariants that S3-1b is accepted for (round 7, D-145 effect, D-301 classification). It also leaves an incoherent history, which S3-1c would persist and S3-1d (AuthorityCheck, coverage via `attachmentsAt`) would read. The fix is small. It does touch S3-1a domain code (`Organ`), so it needs a permission like D-305.

## 4. Reproduced tests

| Command | Reviewer result | Author's figure | Difference |
|---|---|---|---|
| `php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Unit/Contexts/Governance/Application/Organisational` | **OK (80 tests, 353 assertions)** | 80 / 353 | none |
| same, `tests/Unit/Contexts/Governance/Domain/Organisational` | **OK (70 tests, 247 assertions)** | 70 / 247 | none |
| same, `tests/Architecture/GovernanceOrganisationalPurityTest.php` | **OK (5 tests, 6 assertions)** | 5 | none |
| same, `tests/Architecture/GovernanceDomainPurityTest.php` | **OK (27 tests, 57 assertions)** | 27 | none |
| same, `tests/Unit/Contexts/Governance` | **473 tests, 1348 assertions, 13 errors, 4 deprecations** | 13 errors | none. All 13 are in `GeoUnitQueryFilterTest` (6) and `GovernanceGeoUnitResponseTest` (7): `RuntimeException: PBDIGIT-283: refusing to boot Laravel … APP_ENV is 'local' … nothing was connected` |
| `php vendor/bin/phpunit tests/Unit/Contexts/Governance/Application/GeoUnitQueryFilterTest.php tests/Unit/Contexts/Governance/Application/GovernanceGeoUnitResponseTest.php` (project config) | **OK, 13 tests, 55 assertions, 1 deprecation** | 13 pass | none |

The author's claim is confirmed: the 13 errors come from the database-safety guard refusing the environment. They are not S3-1b defects. No destructive database command was run, and `.env` was not read.

## 5. Mutation reconciliation and complete survivor register

### 5.1 Runs
| Run | Code | Mutants | Killed | Escaped | Not covered | Survivors |
|---|---|---|---|---|---|---|
| run9 (author, saved) | `22a763645` | 621 | 594 | 15 | 12 | **27** |
| run12 (author, saved) | before `2965ea623` | 659 | 633 | 15 | 11 | 26 |
| **run R (this reviewer)** | **HEAD `acbc77014`** | **659** | **633** | **15** | **11** | **26** |

- **Run R command:** `php -d pcov.enabled=1 -d pcov.directory=app vendor/bin/infection --configuration=<work>/infection.json5 --threads=4 --no-progress --initial-tests-php-options="-d pcov.enabled=1 -d pcov.directory=app"`. It used its own config, `tmpDir` and logs under `work/`, the same two source directories, and `phpUnit.configDir` pointing at a copy of `phpunit-mutation.xml`. Run time 33 s, 0 errors, 0 time-outs.
- **Run R and run12 match mutant for mutant:** the same 26 survivors with the same lines. This implies run12 was taken on a working tree that already contained the `2965ea623` domain change. That is an inference from the matching line numbers (`Organ.php:134` vs run9's `:132`).
- **Independent re-execution:** each of the 26 current survivors was re-executed by loading Infection's `mutatedSourceCode` ahead of the autoloader and running the application and domain suites with `--no-configuration`. **25 survive; one, H-12, is killed** (`CommandBoundaryTest::test_d145_skips_an_office_already_abolished_and_still_ends_the_others` fails). Infection marked it "not covered" because PCOV does not record a bare `continue;` line as executed. It is a coverage-driver false survivor.
- **Reconciliation:** all 27 historical survivors were reconstructed one by one from run9. 26 are still present on current code. H-13 (`Part.php:14 Throw_`) is now killed (by the empty-part regression test of `ec7230777`). **No new survivor** exists in the current set. Real survivors on current code, after re-execution: **25**.

### 5.2 Register (one row per historical survivor; no current-only rows exist)
Classes: **A** blocking · **B** non-blocking test-quality gap · **C** equivalent or non-applicable (technical reason given) · **R** resolved on current code.

| ID | Mutator | File:line (run9 → current) | Original → mutated | Why tests miss it | Meaningful? Breaks invariant? | Still survives? | Class |
|---|---|---|---|---|---|---|---|
| H-1 | CastString | `BasisResolver.php:28→29` | `(string) $input->evidenceRef` → no cast | none needed | No. `BasisInput`'s constructor is private; `registrarRecord()` is the only way to get `kind = RegistrarRecord`, and it sets a non-empty string. Removing a cast from a non-null string is a no-op under strict types. | yes | **C** |
| H-2 | CastString | `BasisResolver.php:30→31` | `(string) $input->resolutionId` → no cast | same | No: `resolutionPart()` is the only `ResolutionPart` factory and it requires a non-empty id | yes | **C** |
| H-3 | CastString | `BasisResolver.php:35→36` | `(string) $input->partId` → no cast | same | No: same reason as H-2 | yes | **C** |
| H-4 | PublicVisibility | `CorrectionId.php:22` | `public value()` → `protected` | no caller anywhere in `app/`; no test | No current effect. It is public API that S3-1c persistence of corrections will need. | yes (uncovered) | **B**: VO test or remove; S3-1c |
| H-5 | PublicVisibility | `CorrectionId.php:27` | `public equals()` → `protected` | no caller, no test | No current effect | yes (uncovered) | **B**: S3-1c |
| H-6 | Identical | `CorrectionId.php:29` | `===` → `!==` (equality inverted) | no caller, no test | Would invert identity comparison for any future caller. No current effect. | yes (uncovered) | **B**: S3-1c |
| H-7 | CastString | `EvaluationInput.php:59` | `(string) $this->fingerprint` → no cast | none needed | No: private constructor; `asserted()` is the only `Asserted` factory and takes a `string` fingerprint | yes | **C** |
| H-8 | CastString | `EvaluationInput.php:60` | `(string) $this->attachmentUnitId` → no cast | same | No: `asserted()` takes a `string` | yes | **C** |
| H-9 | CastString | `EvaluationInput.php:62` | `(string) $this->diagnostic` (gap) → no cast | same | No: `gapDeclared()` takes a `string` | yes | **C** |
| H-10 | CastString | `EvaluationInput.php:63` | `(string) $this->diagnostic` (contradiction) → no cast | same | No: `contradiction()` takes a `string` | yes | **C** |
| H-11 | MethodCallRemoval | `Organ.php:132→134` (`unitEnded`) | `requireOpenOn($on)` removed | every path still reaches `detach()`, which calls `requireOpenOn` | Only the **refusal reason** changes: for a day before establishment the mutant refuses `NotAttached` instead of `BeforeEstablishment`. An ended organ still gives `OrganEnded`. No state change is possible. `unitEnded` has **no caller** in `app/`. | yes | **B**: test `unitEnded` before establishment; at the first unit-end handler (S3-1e / Organisation S4) |
| H-12 | Continue_ | `OrganEndEffect.php:30` | `continue` → `break` | it does **not** miss it: re-execution fails `test_d145_skips_an_office_already_abolished_…`. PCOV does not mark the bare `continue;` line executable, so Infection reports "not covered". | It would be meaningful (D-145), but it **is killed** | no (false survivor) | **C**: coverage-driver artefact, proven by re-execution |
| H-13 | Throw_ | `Part.php:14` | `throw new …` → `new …` (empty content accepted) | was untested at `22a763645` | Meaningful (an empty part could be recorded, and could then be a basis) | **no**: killed on current code (`ec7230777` test) | **R** |
| H-14 | PublicVisibility | `PartId.php:27` | `equals()` → `protected` | no caller of `PartId::equals` in `app/`; no test | No current effect | yes (uncovered) | **B**: S3-1c |
| H-15 | Identical | `PartId.php:29` | `===` → `!==` | same | No current effect | yes (uncovered) | **B**: S3-1c |
| H-16 | PublicVisibility | `PositionId.php:27` | `equals()` → `protected` | no caller (`Position.php:157` compares `OrganId`s, not `PositionId`s) | No current effect. AuthorityCheck (S3-1d) will very likely compare `PositionId`s. | yes (uncovered) | **B**: before S3-1d |
| H-17 | Identical | `PositionId.php:29` | `===` → `!==` | same | as H-16 | yes (uncovered) | **B**: before S3-1d |
| H-18 | CastString | `PositionKindInput.php:37` | `(string) $this->seriesRef` → no cast | none needed | No: `newsletterEditor()` is the only way to set kind `newsletter-editor`, and it takes a `string` | yes | **C** |
| H-19 | CastString | `PositionKindInput.php:37` | `(string) $this->scopeUnitId` → no cast | same | No: same | yes | **C** |
| H-20 | CastString | `PositionKindInput.php:38` | `(string) $this->forumRef` → no cast | same | No: `forumModerator()` takes a `string` | yes | **C** |
| H-21 | CastString | `PositionKindInput.php:39` | `(string) $this->title` → no cast | same | No: the `default` arm is reached only for `ordinary`, whose factory takes a `string`. The constructor is private, so no other kind string can exist. | yes | **C** |
| H-22 | PublicVisibility | `Resolution.php:76` | `organisation()` → `protected` | no caller in `app/`. `ResolutionTest`'s reflection over public methods merely makes one assertion fewer (247 → 246); nothing fails. | No current effect. Persistence (S3-1c) will need it. | yes (uncovered) | **B**: S3-1c |
| H-23 | CastString | `Resolution.php:147` | `$evaluations[(string) $partId]` → `[$partId]` | none possible | No: PHP normalises array keys on write; a numeric string becomes an int key with or without the cast, so the same key is written | yes | **C** |
| H-24 | NullSafeMethodCall | `Resolution.php:159` | `sitting?->equals` → `sitting->equals` | none possible | No: the branch runs only for `Asserted`, whose sole factory `CompetenceEvaluation::asserted()` takes a non-nullable `SittingRef`; `withCorrectedCitation` keeps it | yes | **C** |
| H-25 | NullSafeMethodCall | `Resolution.php:162` | `recorder?->equals` → `recorder->equals` | same | No: `asserted()` takes a non-nullable `PersonRef` | yes | **C** |
| H-26 | PublicVisibility | `TenureId.php:27` | `equals()` → `protected` | no caller, no test | No current effect | yes (uncovered) | **B**: S3-1c |
| H-27 | Identical | `TenureId.php:29` | `===` → `!==` | same | No current effect | yes (uncovered) | **B**: S3-1c |

**Totals (27 historical rows):** **A = 0 · B = 11 · C = 15 · R = 1.** All 27 were triaged one by one.

**What the register does not show:** no surviving mutant points at B-1. Mutation testing measures whether the existing tests detect changes to the existing code. It cannot reveal a rule that is missing (overlap of attachments). A 96 % MSI is not evidence that the invariants are complete.

## 6. Reassessment of the self-review's findings

| # | Self-review | Reviewer | Reason |
|---|---|---|---|
| — | "No blocking finding", `READY_FOR_PRINCIPAL_ACCEPTANCE` | **Disagree** | B-1 (§3.8) is reproducible through `EstablishOrgan` and `AttachUnit`, and it defeats round 7, the D-145 effect and the D-301 classification |
| F-1 | Concurrency / transactions untested; S3-1c | **Agree, but incomplete** | (a) Every uniqueness check is check-then-act: idempotency `recall`→`commit`, the founding registrar "already recorded" check, `IdAlreadyUsed`, and G-I1's exclusive office. (b) **The port gives an adapter nothing to detect a lost update with:** `GovernanceUnitOfWork::commit` takes no expected version, and the aggregates carry none. S3-1c may therefore need to **change the port or the aggregates**, not only add locking. (c) Handlers mutate the loaded aggregates before they may refuse (e.g. `EndOrganHandler` ends the organ, then `Position::organEnded` throws). The doubles hide this by cloning on every read (`InMemoryGovernanceStore`). S3-1c adapters must never share loaded instances between commands, and that should be an S3-1c acceptance criterion. |
| F-2 | Events produced, not delivered | **Agree** | Confirmed: no outbox and no dispatcher, and no guide claims delivery. Only wording nits ("announces"). |
| F-3 | 27 survivors, not triaged | **Agree that it is non-blocking; figures updated** | Current code: 26 reported, **25 real** (H-12 is a PCOV artefact), **0 class A**. See the §5 register. The self-review's 594/621 predates two fix commits; current is 633/659. |
| F-4 | Joint committee, one unit ends: fails closed (`JointOrganUnitEndUndecided`); requires Principal decision | **Partly disagree** | Verified: `Organ::unitEnded` (`Organ.php:132-142`) throws for more than one attachment, and the domain tests `OrganTest` lines 185, 203, 205 and 213 cover it. **But no S3-1b command calls `unitEnded`** (grep: no caller in `app/`), so the application layer never reaches this behaviour. **The business rule is already decided by D-296** (constitution or formal resolution decides; otherwise wait). Open questions are listed as Q-4 in §10, not decided here. |
| F-5 | Committee-kind / own-joint rule deferred | **Agree** | `Organ` has no kind attribute, and `EstablishOrganHandler` checks only id reuse. Nothing enforces or assumes D-298. |
| F-6 | Self-review | **Agree** | This review is independent of the author's session but **not** of the model family (§1) |

## 7. Findings

| # | Finding | Evidence | Class |
|---|---|---|---|
| **B-1** | The same unit can be attached to a committee on overlapping periods (duplicate `unitIds` at establishment; backdated `AttachUnit`). Detaching the only unit can then record success without ending the committee or its terms. A single-unit committee can be treated as joint, and a recorded detachment can be overridden. | `Organ.php:39-55`, `Organ.php:92-101`, `EstablishOrganHandler.php:49`; probes P1a, P1b, P4 | **Blocking** |
| N-1 | The pipeline treats any non-`Undetermined`, non-`Refused` answer as authorised (safe only while `AnswerKind` has three cases) | `RecordingPipeline.php:40-48` | Non-blocking (hardening) |
| N-2 | Doc says authority is asked "on every attempt"; replays are not asked | `RecordingPipeline.php:18` | Non-blocking (doc) |
| N-3 | `RecordResolutionHandler` checks `isFiled(…, evaluation->version)`: the "document version" doubles as the filed-document reference | `RecordResolutionHandler.php:61` | Non-blocking (naming; confirm intent) |
| N-4 | 11 class-B mutation gaps (untested public VO methods, one refusal-reason gap) | §5.2 | Non-blocking: before S3-1c / S3-1d |
| N-5 | `OrganEndEffect` refuses with `PositionAbolished` (not `LaterFactRecorded`) when an office was abolished **after** the committee's end date. Unreachable today: no abolish command exists. | `OrganEndEffect.php:29`, `Position.php:162` | Non-blocking (diagnostic) |
| R-1 | Concurrency, lost update and instance sharing (F-1 extended) | §6 | Accepted residual risk, **as S3-1c acceptance criteria incl. a possible port change** |
| R-2 | Events produced, not delivered (F-2) | §3.6 | Accepted residual risk (S3-1c) |
| R-3 | The bootstrap asks no authority; protection depends on the future entry point | §3.3 | Accepted residual risk (entry point / S3-1c) |
| Q-1 | Is a **backdated attachment** dated before a later recorded fact refused, as D-304 refuses an end or detachment? (The overlap in B-1 is a defect either way.) | P4 | **Requires Principal decision** |
| Q-2 | Is a committee's own **recorded resolution** a "relevant fact" under D-304? Today a committee can be ended on day 30 although it recorded a resolution decided on day 40 (`Recorded`), which retroactively contradicts D-12 (the organ was active on its decision date). | probe P5 | **Requires Principal decision** |
| Q-3 | May a fact rest on a resolution part **decided after the fact's date** (e.g. an office created on day 12 on a part decided on day 90)? Accepted today; D-300 excludes action-type matching but says nothing on time order. S3-1b or S3-1d? | probe P6 | **Requires Principal decision** |
| Q-4 | F-4 refined: when a unit-end trigger is built, may a resolution (D-296) determine a joint committee's outcome through `unitEnded`, and is the technical outcome `Refused` (as D-306 for detach and end) or `Waiting`? | `Organ.php:132-142` | **Requires Principal decision** (not blocking S3-1b; unreachable from S3-1b) |

## 8. Verdict

**`NOT_READY_FOR_PRINCIPAL_ACCEPTANCE`**

Without B-1, the evidence supports `READY_WITH_EXPLICIT_NON_BLOCKING_CONDITIONS`:
- The tests reproduce exactly.
- The pipeline is sound, and `Undetermined` is never treated as authorised.
- D-24, D-300, D-301 and D-304 to D-309 behave as decided.
- No class-A mutant exists.
- The layers are clean.

B-1 is a reachable breach of round 7 and of the D-145 effect, which S3-1b claims to apply.

## 9. Recommendation to the Principal

1. **Do not accept S3-1b yet.** Authorise a narrowly scoped correction for B-1, test-first. Because the fix sits in `Organ` (S3-1a, accepted under D-295), it needs a permission like D-305. It should:
   - refuse a duplicate unit at establishment;
   - refuse an attachment that would overlap a recorded attachment of the same unit;
   - add handler-level regression tests mirroring P1b and P4.
2. **Decide Q-1 to Q-3**, or explicitly defer them to S3-1d, so the correction does not silently choose a rule.
3. After the correction, a short re-review of B-1 alone is sufficient. These conditions can then be carried as explicit non-blocking conditions:
   - R-1 to R-3 as S3-1c acceptance criteria, including the possible `GovernanceUnitOfWork` / aggregate-version change and "no shared loaded instances";
   - N-1 (explicit `match`);
   - the class-B VO tests (H-16/H-17 before S3-1d).

## 10. Open decisions and limitations

- **Open decisions:** Q-1 to Q-4 (§7). None was decided by this review.
- **Limitations:**
  - This is an AI review from the same model family as the author.
  - The full GTS rev4 design was not read; decision rows were used instead.
  - Tests were read selectively, not every assertion.
  - Probes ran on the in-memory doubles, not on real persistence (none exists).
  - H-12's re-execution relies on loading the mutated class ahead of the autoloader. The same mechanism produced 25 survivals and that one kill, which is consistent with Infection.
  - The claim that run12 already contained the `2965ea623` domain change is an inference from identical mutant line numbers.
- **Git:** `git status --short` was recorded before the review and compared afterwards. The only difference is this new file.

## Traceability
D-12, D-24, D-145, D-148, D-157, D-291, D-295 to D-309 · PBDIGIT-389 · self-review `2026-11-18-governance-s3-1b-acceptance-review.md` · guides `developer_guide/governance/04` to `08`.
