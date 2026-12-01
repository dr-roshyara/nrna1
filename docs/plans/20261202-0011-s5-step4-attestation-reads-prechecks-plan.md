# S-5 Step 4: attestation reads and pre-checks, tactical plan (CANDIDATE Rev 2, awaiting approval)

**Story:** PBDIGIT-433 · **Authority:** D-470 (plan only; **no implementation authorised**) · **Parent plan:** `docs/plans/20261130-1430-s5-thin-organisation-import-coordinator-tactical-design-plan.md` (Rev 2.1, D-457) §6.1 steps 1–5 and the pre-check table, §6.2, §6.6, §8, §10, §13 step 4 · **Branch:** `organisation/s5-thin-import-coordinator` (`../nrna1-s5`, HEAD `404eb2dcd`, clean).

## Revision history
- **Rev 1** (`3ee68853a`): the first candidate.
- **Independent review:** `docs/publicdigit/architecture/reviews/2026-12-02-pbdigit433-s5-step4-plan-independent-review.md` (`dc9495722`): **ACCEPT WITH CONDITIONS**, 1 MAJOR, no BLOCKER.
- **Rev 2** (this): every finding S4P-1 … S4P-18 is addressed; G2 is split into G2a/G2b. The Principal authorised the revision (plan only, under D-470).

| Finding | Where Rev 2 answers it |
|---|---|
| **S4P-1 (MAJOR)** the `NOT VALID` CHECK would block stale-run recovery | §D migration redesigned (all-or-nothing CHECK, INSERT rule in the trigger); §G legacy-row test |
| S4P-2 inputs mutable on UPDATE | §D: the trigger's identity rule covers the three columns |
| S4P-3 wrong fixture claim | §G: fixture approach stated; gate G6 |
| S4P-4 G1 already decided | §J G1 = confirmation of D-457 Q-S5-13 (i); +7 entries, ceilings 219/286 unchanged |
| S4P-5 Step 4/5 handover | §C "Handover to Step 5" |
| S4P-6 eager reads mask refusals | §C: sequential reads with early stop |
| S4P-7 unlisted reasons; GB-4 `Conflicting` | §C: fail closed; explicit mapping |
| S4P-8 citation validated after the lock | §C: validated in the command, before the lock |
| S4P-9 incomplete path list | the risk-tier line below lists the full set |
| S4P-10 deviation from parent §10's list | §H: disclosed |
| S4P-11 `AttestedPart` placement | Domain |
| S4P-12 missing tests | §G: the review's tests 1–10 and two faults added |
| S4P-13 run-record read side | §D: unchanged; tests read the table directly |
| S4P-14 S5S3F-6 | §D, G2b: carried; disclosed one-line fix proposed |
| S4P-15 vague retry wording | §F reworded |
| S4P-16 PHP `trim` versus SQL `btrim` | §D: exact predicate; whitespace tests |
| S4P-17 fixture day ordinals | §G: ordinals derived with `GovernanceDays::dayOf` |
| S4P-18 one gate, two questions | §J: G2a and G2b |

Engineering briefing: 572e6a304e05483ea45cf75c0d709bcc (refused: MISSING_PACKAGE; scope: --package docs/eks/architecture/brainstorming/20261127-2130-eks-s2-membership-pilot-package-draft.md --path app/Contexts/Organisation/Application/Import/ExecuteAttestedImportHandler.php --task "S-5 Step 4: attestation reads and pre-checks")

**EKS contribution record (copied unedited, EKS-117):**
> - **Contribution:** refusal `572e6a304e05483ea45cf75c0d709bcc` at repository commit `6b241cec88af2534a357158480e25821f8559f31`
> - **Delivery status:** refusal, reason `MISSING_PACKAGE`: nothing was supplied
> - **Scope:** 1 candidate context(s) named
> - **Sources:** package files `docs/eks/architecture/brainstorming/20261127-2130-eks-s2-membership-pilot-package-draft.md`
>
> This records what EKS prepared and printed. It is not evidence that it was read, understood, followed, implemented or effective.

**No EKS input received.** One L1 hook reminder (report the refusal; invent nothing) was honoured. Every rule cites the parent plan, a decision or the code; open points are gates (§J).

**Risk tier: R2** (`npm run engineering-path:classify`, 2026-12-02, on the full path set, S4P-9).
- **R2:**
  - new: `Domain/Import/{AttestedPart, PreCheckRefusal}.php`; `Application/Import/{ImportPreChecks, ExecuteAttestedImport, ExecuteAttestedImportHandler, PreCheckResult}.php`; `Application/Import/Ports/{AttestationReads, CitedPartAnswer, PackageAttestationsList, AttestationAnswerUnexpected, RunInputs}.php`;
  - edited: `Application/Import/{Ports/ImportRunStore, ImportRunLifecycle}.php`;
  - `tests/Architecture/baselines/published-language.json` (an architecture fitness function file).
- **R1:**
  - new: `Infrastructure/Import/GovernanceAttestationReads.php`; migration `Infrastructure/Database/OrganisationMigrations/2026_12_02_500500_add_run_inputs_to_organisation_import_runs.php`;
  - edited: `Infrastructure/Import/{PostgresImportRunStore, RoutedImportRunStore}.php`, `Infrastructure/OrganisationServiceProvider.php`.

## A. Scope and authority
**Objective:** a run of an attested package passes or is refused by the plan's pre-checks, under the session lock, before anything is executed. **No execution** (Step 5).

| # | In scope | Source |
|---|---|---|
| 1 | Take the (O, P) run lock **before** the pre-checks | §6.1 table; §6.2 Guard |
| 2 | Mark stale `running` runs `interrupted` right after the lock (already in `underLock`) | §6.2; S5V-7 |
| 3 | Re-read P and V; recompute fp(P) and fp(V) (`ImportStore::find`); mismatch → `refused (package-integrity)` | §6.1 step 2 |
| 4 | **C-1** for the cited part: `Found` and equal on the six fields | §6.1 step 3 |
| 5 | **GB-4** for P: contains the cited part; every attestation agrees on the six fields (Q-S5-10 (a)) | §6.1 step 4 |
| 6 | **Dates:** `today(O)` read once; reference date > today; today < effective or decision date | §6.1 step 5; Q-S5-12 (a); S5V-4 |
| 7 | The complete pre-check outcome table with reasons and retryability | §6.1 |
| 8 | Record a **refused** run with its reason | §6.2 |
| 9 | **Importer and cited part on the run** | D-460 (c); §6.1 step 1 (S5P-14, S5V-3) |

**Excluded:**
- execution, S-3/S-4 calls, intents, row re-validation, the report (Step 5);
- held-row resolution; retries or schedulers;
- entry points; production migration;
- Governance writes, or Governance persistence in production code;
- Membership or Identity access;
- the Step 3 observations (except the disclosed S5S3F-6 line, G2b);
- merge and push.

## B. Current-state verification (2026-12-02)
- **Worktree and branch:** `../nrna1-s5` on `organisation/s5-thin-import-coordinator`, HEAD `404eb2dcd`, clean. The foreign commit `e97f3612d` (EKS-119 hook propagation) is recorded, not S-5.
- **Step 3 (accepted, D-469):** `ImportStore::find` (recompute and fail closed); `ImportRunLifecycle::underLock/open/end` with the `protect` proof; `ImportRunStore::open(O, P, RunState, ?reason)`; `org_import_runs` (`500400`, no input columns); the trigger `org_import_run_rules()` (an INSERT branch, and an UPDATE identity rule on organisation_id, run_id, package, started_at); `FailureClassifier`.
- **Governance published reads** (read in the worktree):
  - **C-1** `RegisterAttestationLookup::find(O, resolutionRef, partRef)` → `Found` | `NotFound` | `Unknown(reason)`. The reason is a `KnowledgeState` value or `basis-not-established`. Found carries the six fields plus `decisionDay` and `effectiveDay` (Governance ordinals). A malformed citation throws `\InvalidArgumentException`.
  - **GB-4** `RegisterPackageAttestations::list(O, package)` → `None` | `Consistent` | `Conflicting` (**package-fingerprint differences only**) | `Unknown(reason)`, plus a list of `PackageAttestation`.
  - **Both** refuse to run inside an open transaction and require the routed organisation.
- **Calendar:** `OrganisationCalendarQuery::today(O): LocalDateAnswer` (a date, or refused `NotEstablished` / `BeforeCalendar` / `Unavailable`).
- **Days:** `GovernanceDays::dateOf / dayOf` (published language since D-439).
- **Ratchet:** `tests/Architecture/baselines/published-language.json` does not yet list the C-1 or GB-4 types (gate G1).
- **Governance fixtures (corrected, S4P-3):**
  - `GovernancePostgresTestCase::seedAttestation` (lines 150–160) builds a Governance **Domain** `Resolution::record(...)` and commits it through Governance's **Infrastructure** store; only the organ goes through a command (`EstablishOrganHandler`).
  - Its hierarchy (`GovernancePostgresTestCase extends MembershipPostgresTestCase`) differs from `ImportPostgresTestCase extends OrganisationCalendarPostgresTestCase extends MembershipPostgresTestCase`.

## C. Domain and application design
- **Domain `Import/AttestedPart`** (S4P-11): a final value with the citation (resolutionRef, partRef), the six fields, and `decisionDate` / `effectiveDate` as Organisation `CalendarDate`s. The dates come from C-1 (or GB-4 items), converted in Infrastructure.
- **Domain `Import/PreCheckRefusal`** (enum, strings pinned), with `retryable()`:

  | Reason | Retryable |
  |---|---|
  | `package-integrity` | no |
  | `attestation-mismatch` | no |
  | `attestation-unavailable` | yes |
  | `attestation-unreadable` | no |
  | `conflicting-attestations` | no |
  | `calendar-unavailable` | yes |
  | `no-organisation-today` | no |
  | `reference-date-in-future` | yes |
  | `attestation-not-yet-in-effect` | yes |

  `run-in-progress` and `package-unknown` are results only, never recorded. "Retryable" means a new run may succeed later; there is no automatic retry.
- **Port `AttestationReads`** (Organisation language):
  - `part(O, resolutionRef, partRef): CitedPartAnswer`: `found(AttestedPart)` | `notFound` | `unknown(reason)`;
  - `ofPackage(O, package): PackageAttestationsList`: `read(outcome None|Consistent|Conflicting, list<AttestedPart>)` | `unknown(reason)`.

  The adapter passes **only the listed reasons** (`boundary-not-closed`, `basis-not-established`). **Any other reason → `AttestationAnswerUnexpected` (fail closed: thrown, nothing recorded; S4P-7).**
- **The command `ExecuteAttestedImport(O, package, resolutionRef, partRef, importer ActorId)` validates before any lock (S4P-8):**
  - `ActorId` (its own rule);
  - `resolutionRef` / `partRef` / `package` non-blank after `trim` → `\InvalidArgumentException`. (Governance still validates its own id rules when it reads; Organisation does not import Governance's id types.)
- **`ImportPreChecks`** (pure, no I/O): three stage functions in the plan's order. Each returns pass or the first refusal:
  1. **C-1:**
     - `unknown(boundary-not-closed)` → `attestation-unavailable`;
     - `unknown(basis-not-established)` → `attestation-unreadable`;
     - `notFound`, or `found` with any of the six fields unequal to the stored P/V → `attestation-mismatch`.
  2. **GB-4:**
     - `unknown` → as above;
     - **outcome `Conflicting` → `conflicting-attestations` directly** (S4P-7);
     - the cited (resolutionRef, partRef) absent from the list (including `None`) → `conflicting-attestations`;
     - any listed attestation differing from the cited part on any of the six fields → `conflicting-attestations` (Q-S5-10 (a));
     - identical duplicates pass (Q-G2).
  3. **Dates:**
     - today refused `Unavailable` → `calendar-unavailable`; `NotEstablished` or `BeforeCalendar` → `no-organisation-today`;
     - referenceDate > today → `reference-date-in-future`;
     - today < effectiveDate, or today < decisionDate → `attestation-not-yet-in-effect`;
     - equality passes.
- **`ExecuteAttestedImportHandler` (Step 4 part), sequential with early stop (S4P-6):**
  1. `underLock(O, P, body)`. Not acquired → `run-in-progress`. `underLock` marks stale runs.
  2. `find(O, P)`:
     - null → `package-unknown` (nothing recorded);
     - `ImportStoreIntegrityFailure` **from `find` only** → refuse `package-integrity` (S4P-12 test 7: a run-store integrity failure is NOT turned into this).
  3. Read C-1 → C-1 stage; a refusal stops here.
  4. Read GB-4 → GB-4 stage; a refusal stops here.
  5. Read `today(O)` **once** → dates stage.
  6. Refused at any stage → `lifecycle->open(lease, Refused, reason, RunInputs)` (inside `protect`).
  7. Passed → result `pre-checks-passed(frozen attested values, today)`; no run is opened.
  8. **Exceptions propagate:** nothing recorded beyond the stale marking; the lock is released by `underLock`'s `finally`.
- **No Governance read runs inside a protected transaction.** The reads run in `underLock`'s body on the routed, lock-holding session, outside any transaction. Only the run write is in `protect`.
- **Handover to Step 5 (S4P-5; review §10 G3):**
  1. `pre-checks-passed` is an **interim, non-published** Step 4 result. Step 5 continues **inside the same `underLock` body**: no second acquire, no second pre-check.
  2. Step 5's first write is `open(Running, inputs)` through `protect`, which **re-proves lock ownership**. A lock lost between the reads and that write gives `ImportLockLost`, and nothing executes.
  3. Until Step 5 lands, **a passed pre-check leaves no run history.** §6.8's "each run's state and pre-check result" holds from Step 5 on; acceptable, since there is no entry point.

## D. Data and persistence
**Migration `2026_12_02_500500_add_run_inputs_to_organisation_import_runs`** (G2a; S4P-1, S4P-2, S4P-16). Forward-only; down() refuses.
- **Columns:** `ADD COLUMN importer text NULL, resolution_ref text NULL, part_ref text NULL`.
- **A fully VALID CHECK `org_import_runs_inputs`** (no `NOT VALID`): `(importer IS NULL AND resolution_ref IS NULL AND part_ref IS NULL) OR (importer ~ '[^[:space:]]' AND resolution_ref ~ '[^[:space:]]' AND part_ref ~ '[^[:space:]]')`.
  - It holds for every existing row (all NULL) and for complete inputs.
  - **The exact SQL predicate** is "contains a non-whitespace character" (POSIX class).
  - **PHP trim versus SQL (S4P-16):** PHP `trim` also strips `\0`, which PostgreSQL text cannot hold, and the value objects validate before any write. Tested: whitespace-only values (`' '`, `"\t"`) are refused by both.
- **`org_import_run_rules()` replaced by `CREATE OR REPLACE`:**
  - **INSERT branch:** additionally requires all three inputs non-NULL ("required on new rows", S4P-1);
  - **UPDATE branch:** the identity rule also covers `importer`, `resolution_ref` and `part_ref` (unchangeable after insert, S4P-2; compared with `coalesce(…, '')`, the S-3 precedent);
  - every other rule is unchanged.
- **Consequence:** a pre-500500 `running` row (inputs NULL) can still be UPDATEd to `interrupted` by `interruptStale`, because the CHECK allows all-NULL and the UPDATE rule only forbids changing the inputs. A new row without inputs is refused at INSERT.
- **Port change (G2b; S4P-13):**
  - `ImportRunStore::open(O, P, RunState, ?reason, RunInputs)` and `ImportRunLifecycle::open(lease, RunState, ?reason, RunInputs)`;
  - `RunInputs` = (`ActorId` importer, resolutionRef, partRef);
  - **`ImportRunRecord` / `runs()` stay unchanged** (no second contract change). Tests read the table directly.
- **S5S3F-6 (S4P-14):** `PostgresImportRunStore::open` reads its `INSERT … RETURNING` through `selectOne` with the default read connection. Since 4.3 rewrites that exact statement, Rev 2 proposes passing `useReadPdo: false` there (disclosed, one argument). Otherwise it stays carried (gate G2b). `open` remains callable only inside `protect`.
- **Routing, transactions and lock order are unchanged:** session lock → reads (no transaction) → one `protect` write.

## E. Flows
1. **Pass:** validate the command → lock → stale marking → find (fp OK) → C-1 pass → GB-4 pass → today → dates pass → `pre-checks-passed` (no row) → release.
2. **Refused at stage k:** … → stage k refuses → later stages are **not read** → `protect(open(Refused, reason, inputs))` → release → `refused(reason, retryable)`.
3. **Integrity:** `find` → `ImportStoreIntegrityFailure` → refused `package-integrity`, recorded.
4. **C-1:** `notFound` or unequal → `attestation-mismatch`; `unknown` → by reason; an unlisted reason → `AttestationAnswerUnexpected` propagates; a malformed citation → refused at the command, before the lock.
5. **GB-4:** `Conflicting`, absent part, or any differing field → `conflicting-attestations`.
6. **Dates:** as §C.
7. **Concurrent:** the second caller → `run-in-progress`, nothing recorded.
8. **Stale:** a crashed `running` run → `interrupted` (Step 3.3), **including a pre-500500 row with NULL inputs**.

## F. Failure matrix (S4P-15: "propagates" means the caller receives the exception; the classifier only labels it)
| Failure | Detected at | Persisted | Outcome |
|---|---|---|---|
| malformed command | command | nothing | `\InvalidArgumentException` / ActorId's `\DomainException` (before the lock) |
| lock held | `acquire` | nothing | `run-in-progress` (retryable) |
| package unknown | `find` → null | nothing | `package-unknown` |
| P/V integrity | `find` → `ImportStoreIntegrityFailure` | refused run | `package-integrity` |
| store unavailable | `find` → `ImportStoreUnavailable` | nothing | propagates (classifier: by SQLSTATE) |
| C-1 / GB-4 / dates as §C | stage | refused run | `refused(reason)`, per `retryable()` |
| unlisted Governance reason | adapter | nothing | `AttestationAnswerUnexpected` propagates (Fatal) |
| `NotTheRoutedOrganisation` (C-1, GB-4, today) | read | nothing | propagates (Fatal) |
| day out of range (`dateOf` / `CalendarDate`) | adapter | nothing | propagates (Fatal) |
| lock lost before the refused-run write | `protect` | nothing | `ImportLockLost` propagates (LockLost) |

## G. Test-first plan (RED first; GREEN-at-once cases declared, never faked)
- **Unit, Domain:** `PreCheckRefusal` strings and `retryable()` pinned; `AttestedPart`.
- **Unit, `ImportPreChecks`:**
  - each row of the pre-check table; each of the six fields, in C-1 and in GB-4 items;
  - GB-4 `Conflicting` → `conflicting-attestations` even if the comparison would pass (S4P-12 test 4);
  - identical duplicates pass (test 5);
  - date boundaries (equality passes).
- **Unit, the handler with fakes:**
  - **order across groups** (test 8): integrity versus C-1 unknown → `package-integrity`; C-1 and GB-4 both failing → the C-1 reason; calendar refused while dates would also fail → the calendar reason; reference date in the future and effective date in the future → `reference-date-in-future`;
  - **early stop:** a refusal at C-1 means GB-4 and today are never read;
  - **`today()` called exactly once** (test 9);
  - **each exception by name** (test 6): `ImportStoreUnavailable`; `NotTheRoutedOrganisation` from C-1, GB-4 and today; `\InvalidArgumentException` for an empty citation; an out-of-range day. Each propagates, with no run row and the lock released;
  - **unlisted `Unknown` reason** from C-1 and from GB-4 → fail closed (test 3);
  - **integrity catch scope:** a run-store `ImportStoreIntegrityFailure` is not turned into `package-integrity` (test 7);
  - **lock lost before the refused-run write** → `ImportLockLost`, nothing recorded (test 2);
  - refused → one refused run with its inputs; passed → no run; reads outside `protect`.
- **PostgreSQL, adapter:** `GovernanceAttestationReads` on the harness against real Governance C-1 and GB-4:
  - Found, NotFound, the six fields mapped;
  - **day round trip** (test 10) with 1969-12-31, 1970-01-01, 2000-02-29, 2026-11-30 and the ordinal-range ends;
  - **future-effective fixtures derive their ordinals with `GovernanceDays::dayOf`** (S4P-17; never literal ordinals such as 40);
  - two consistent and two inconsistent attestations; routing isolation; "not inside a transaction".
- **PostgreSQL, migration** (test 1; S4P-1, S4P-2):
  - **a `running` row inserted under the 500400 rules, before 500500's rules apply** (simulated with the existing superuser tamper helper) is then `interruptStale`d successfully and ends `interrupted` with NULL inputs;
  - a new INSERT without inputs is refused; partial inputs are refused; whitespace-only inputs are refused;
  - an UPDATE that changes or blanks an input is refused.
- **PostgreSQL, end to end:** submit → attest (fixture, G6) → execute, for a pass and each refusal reasonable to stage; tamper → `package-integrity`; concurrent → `run-in-progress`; stale → `interrupted`; the refused row's inputs read from the table.
- **Fixture approach (S4P-3, gate G6):**
  - a test-only helper in the Import test namespace that seeds attestations **exactly as `GovernancePostgresTestCase::seedAttestation` does** (a Governance Domain `Resolution::record` committed through Governance's Infrastructure store; the organ through `EstablishOrganHandler`);
  - it is used by a Step 4 test base extending `ImportPostgresTestCase`;
  - disclosed as test-side use of Governance persistence, **confined to tests** and a deviation from parent §8's "record through Governance's commands". Production code uses only the published reads.
- **Architecture:**
  - ratchet green with exactly +7 published-language entries, ceilings 219/286 unchanged;
  - no Governance Domain or Infrastructure import in `app/Contexts/Organisation`;
  - no S-5 caller outside Organisation.
- **Planted faults:**
  - parent §8: skip the fp recompute; accept a V of another P; ignore a GB-4 conflict;
  - a C-1 field unchecked; a GB-4 non-fingerprint difference ignored; the cited part's absence ignored;
  - a date comparison off by one; the conversion swapping effective and decision;
  - a Governance read inside `protect`; a refused run without inputs;
  - **eager reads** (GB-4 read before the C-1 decision);
  - **the INSERT input requirement omitted;** **the inputs mutable on UPDATE.**
- **Regression:**
  - Organisation unit; Import and Organisation PostgreSQL; Architecture (0 failures; 08006 classified);
  - one full default suite, with the failure names **quoted in the evidence** (S5S35-4);
  - the Step 3 test assertions unchanged except the added `RunInputs` argument (the diff shown).

## H. Slices
Each slice: tests first → GREEN → faults → evidence → commit.

| Slice | Objective | Files | Depends | Acceptance |
|---|---|---|---|---|
| 4.1 | G1 baseline (+7); `AttestedPart`; the `AttestationReads` port; `GovernanceAttestationReads` with the day conversion; binding | Domain/Import/AttestedPart; Ports/{AttestationReads, CitedPartAnswer, PackageAttestationsList, AttestationAnswerUnexpected}; Infrastructure/Import/GovernanceAttestationReads; OrganisationServiceProvider; published-language.json; tests and the G6 fixture helper | G1, G6 | adapter PostgreSQL tests against real Governance; ratchet green |
| 4.2 | `PreCheckRefusal` and `ImportPreChecks` (pure) | Domain/Import/PreCheckRefusal; Application/Import/ImportPreChecks; unit tests | 4.1 | every table row, edge and order pinned; faults caught |
| 4.3 | run inputs: migration 500500; `RunInputs`; `open(…, RunInputs)`; (S5S3F-6 argument) | migration; Ports/{RunInputs, ImportRunStore}; ImportRunLifecycle; PostgresImportRunStore; RoutedImportRunStore; tests | G2a, G2b | the legacy-row test; CHECK and trigger tests; Step 3 assertions unchanged |
| 4.4 | `ExecuteAttestedImport(+Handler)` and `PreCheckResult` (the Step 4 part) | Application/Import/{ExecuteAttestedImport, ExecuteAttestedImportHandler, PreCheckResult}; tests | 4.1–4.3, G3–G5 | flows §E; unit and PostgreSQL end to end |
| 4.5 | Step 4 close-out | evidence, guide 11, records | 4.1–4.4 | regression by name; independent review |

**Deviation from parent §10's file list (S4P-10):** these files are not named in §10:
- `AttestedPart`, `PreCheckRefusal`, `ImportPreChecks`, `PreCheckResult`, `ExecuteAttestedImport`;
- `CitedPartAnswer`, `PackageAttestationsList`, `AttestationAnswerUnexpected`, `RunInputs`;
- the migration 500500; the test helper.

They lie in §10's directories and tiers, inside Organisation, and are what §6.1 needs. The precedents are D-461 (S5S3-10: additions within the plan's intent) and D-460 (a) (a new migration file). **Recorded here as a disclosed deviation.**

**Stop conditions:**
- a published contract proves insufficient;
- unclear GB-4 semantics;
- a lock or transaction change appears needed;
- the work would need Step 5;
- a cross-context persistence dependency in production code;
- the legacy-row test cannot be made to pass without weakening the Step 3 trigger;
- a new regression.

## I. Verification and evidence
- **Evidence:** 18 onward, one per slice, with `SHA256SUMS`, production-file hashes and **quoted failure names**.
- **Guide:** 11.
- **Records:** the story, status, roadmap, TODO view, `CONTEXT-publicdigit` and the session log.
- **Independent review** after 4.5, or per slice if the Principal prefers.

## J. Principal gates (recommendations follow the independent review)
| Gate | Question | Recommendation |
|---|---|---|
| **G1** | Confirm the +7 published-language entries for C-1 and GB-4: `RegisterAttestationLookup`, `PublishedLanguage\{RegisterAttestationAnswer, RegisterAttestationOutcome, PackageAttestationsAnswer, PackageAttestationsOutcome, PackageAttestation}`, `RegisterPackageAttestations`. **Already decided by D-457 Q-S5-13 (i)** (parent §6.6 lists exactly these). Ratchet ceilings 219/286 unchanged | **Confirm** |
| **G2a** | Persist importer and cited part through migration 500500 as designed in §D: nullable columns + a VALID all-or-nothing CHECK + the INSERT requirement and UPDATE immutability in the trigger; **no `NOT VALID`**; the legacy-row test | **Yes** |
| **G2b** | The disclosed Step 3 contract extension: `ImportRunStore::open` / `ImportRunLifecycle::open` take `RunInputs`; `ImportRunRecord` unchanged; Step 3 assertions unchanged; no change to `protect`, `underLock`, `end`, `interruptStale` or the lock; plus the one-argument S5S3F-6 fix in the rewritten `open` statement (or leave S5S3F-6 carried) | **Yes** (S5S3F-6 fix included) |
| **G3** | On pass, Step 4 opens no `running` run; the handover (i)–(iii) of §C | **Yes** |
| **G4** | Sequential reads with early stop; exceptions propagate, nothing recorded; an unlisted reason fails closed; lock loss → `ImportLockLost` | **Yes** |
| **G5** | A never-submitted package → `package-unknown`, unrecorded | **Yes** |
| **G6** (new, S4P-3) | Fixture: a test-only helper seeding attestations as Governance's own `seedAttestation` does (Domain `Resolution::record` + Governance store), confined to tests — a disclosed deviation from parent §8's "through Governance's commands". The alternative is `RecordResolutionHandler` (heavier set-up) | **(a), the test-only helper** |

**Accepted constraints:** Q-S5-10 (a) blocks a disagreeing package for good (caveat C); lock-key collisions only refuse; "Found is not authority" (C-2 is S-4's concern in Step 5).

**Implementation risks:** the fixture's realism versus Governance's command path (G6); day-conversion correctness; the ratchet count; the legacy-row simulation.

**Observations carried, not implemented:** S5S3-13, S5S3-11, S5S3F-4, S5S4-3 … 5, PBDIGIT-439, the assertion-count variance; S5S3F-6 unless G2b includes its fix.

## K. Git and worktree
- Continue in `../nrna1-s5`. Check concurrent activity per slice.
- Never reset, rebase, delete or revert foreign commits (`e97f3612d` is handled at the merge gate).
- One commit per slice, plus documentation commits. **No merge or push.**

## L. Documentation (on implementation)
- `developer_guide/organisation/11_s5_step4_attestation_prechecks.md` and the index;
- evidence 18 onward;
- the story, DEVELOPMENT-STATUS, roadmap, TODO view, `.claude/CONTEXT-publicdigit.md` and the session log.

**Approval gate:** the Principal decides G1, G2a, G2b and G3–G6 on this Rev 2, optionally after a re-review. Only then is slice 4.1 implemented, test-first.
