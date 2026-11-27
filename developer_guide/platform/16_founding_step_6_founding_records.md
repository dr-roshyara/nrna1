# 16. Founding step 6: the founding records (S-6c-1)

**Story:** `PBDIGIT-419` slice S-6c-1 · **Status:** implemented and tested in worktree branch `platform/s6c1-founding-step-6` (sub-steps 1–4); **awaiting independent review and the Principal's acceptance** (not accepted, not merged) · **Plan:** `docs/plans/20261127-1730-s6-founding-registrar-bootstrap-and-calendar-authority-plan.md` §14 (Rev 2, approved **D-433**) · **Design:** Platform tactical design F-02 / F-03; I-TDD-02 rev 12 §9.2–9.4 · **Decisions:** D-148, D-166, D-427, D-428, D-429 DD-5 (2), D-430, D-432, D-433.

## Purpose (business)
Before a new party or association goes live (`operational`), provisioning writes its **founding records** into the organisation's own database, acting for the organisation.

It does not decide anything (D-166); it only records evidence:
1. **Files the founding documents:** the statutes, and the competent body's decision naming the registrar (GB-1).
2. **Gets the founding registrar's reference R** from Identity, for the local entry `founding:registrar` (D-433 Q-5).
3. **Records the founding registrar** in Governance, with R as its person (Q-6).
4. **Issues the registrar's one-time code** (S-6a).
5. **Delivers the code once,** so the registrar can sign in for the first time.

**This step grants no authority.** The registrar's authority comes from the recorded founding decision (D-148, D-385).

**Development and test only, for the synthetic pilot.** Production is refused at four independent points (see "Locks").

## What works now and what doesn't
| | Status |
|---|---|
| The whole step for an allow-listed synthetic organisation, end to end: a real child process, real Governance and Identity, a real organisation database, the development code file | **implemented and tested** on PostgreSQL 15 (isolated harness) |
| A repeat after delivery (nothing new); a deliberate reissue after an undelivered code; refusal at any boundary stops the rest | **tested** |
| An administrator command that walks a synthetic pilot through steps 1 … 7 | **not built:** S-6c-2 (its own go). Today the step is called through `RecordFoundingRecords` (see "How to use") |
| The registrar redeeming the code (a page) | **S-6d** (authorised, not built) |
| The initial contacts' entries and references | **deferred** (D-433 Q-7) |
| A real delivery channel; production | **none / prohibited** (D-244 (4), D-428) |

## Where it fits (Platform, hexagonal)
| Layer | Element | Role |
|---|---|---|
| Application | `RecordFoundingRecords` | **the administrator's side.** Refuses unless the organisation is `provisioning` with a locator and a current schema (step 3 done) and is a synthetic pilot; then hands over to the dedicated process |
| Application | `WriteFoundingRecords` | **inside the dedicated process.** Re-checks the gates, then runs the sequence below |
| Application | `FoundingSubmission` | documents (with their expected fingerprints) and the registrar's `.test` address. **In memory only;** never printed (`__debugInfo` and `jsonSerialize` show references only) |
| Application | ports `FounderDocuments`, `FoundingRegistrars`, `RegistrarReferences`, `BootstrapClaims` (+ `BootstrapIssue`), `FoundingStepLog`, `RegistrarCodeDelivery`, `SyntheticPilots`, `FoundingRecordsProvisioner` | Platform-owned (consumer-owned) ports |
| Infrastructure | `GovernanceFoundingRecords` | `FounderDocuments` + `FoundingRegistrars`, answered by Governance's own `FileFoundingDocument` and `BootstrapFoundingRegistrar` commands. **No Governance table is touched** |
| Infrastructure | `IdentityFoundingRegistrar` | `RegistrarReferences` + `BootstrapClaims`, answered by Identity's `IssueReference` and `IssueBootstrapClaim`. **No Identity table is touched** |
| Infrastructure | `PostgresFoundingStepLog` + migration `2026_11_27_650000_create_platform_founding_step_log` | provisioning's own step log (central): op ids and delivery times only |
| Infrastructure | `ProcessOrganisationProvisioner::record()` + `FoundingSubmissionCodec` | starts `platform:prepare-organisation-database <id> --founding-records` and passes the submission on its **standard input** |
| Infrastructure | `FoundingRecordsInDedicatedProcess` | inside that process: binds the organisation's `OrganisationContext` (routed to **this one organisation**), runs `WriteFoundingRecords`, and **always** forgets the binding and releases the connection (`finally`) |
| Infrastructure | `RefusingRegistrarCodeDelivery` (default), `DevelopmentFileRegistrarCodeDelivery`, `EnvironmentSyntheticPilots` | the code delivery and the synthetic-pilot gate (see "Locks") |
| Configuration | `config/platform.php` | `synthetic_pilots`; `registrar_code_delivery.development_file.{enabled, directory}` |

## How it works
**The sequence** (`WriteFoundingRecords::write`):
1. **Gates:** the organisation is `provisioning` and a synthetic pilot (Q-8).
2. **6a/6b, the documents:** each document is filed through GB-1. Filing the same content again is fine; other content or a fingerprint mismatch is refused.
3. **6c, the reference:** `R = IssueReference(O, 'founding:registrar')`, idempotent on (O, entry).
4. **6b, the registrar:** `BootstrapFoundingRegistrar(office, person = R, from = GovernanceDays::dayOf(founding decision date), statutesRef, namingDecisionRef)`. The idempotency key is fixed per organisation, so a repeat replays.
5. **§9.3, the code:**
   - if the latest operation was already delivered, the step ends here and nothing is sent again;
   - otherwise the op id is **recorded and committed first** (never inside a transaction), then `IssueBootstrapClaim(O, R, namingDecisionRef, op)` is called;
   - if the retry of an undelivered op answers "already issued" (no code), delivery is uncertain, so a **new op id** makes a deliberate reissue (it revokes the earlier code).
6. **6d, the delivery:** the code goes once to the submitted address, then the op is marked delivered.

**Refusals:** any refusal stops everything after it (`FoundingStepRefused`) and names its cause only. Repeating the step resumes it.

**No distributed transaction.** Governance, Identity and the step log commit separately, so partial completion is possible. It is repaired by **repeating** the step: every part is idempotent, and the step log decides whether a code still has to be (re)issued.

**The dedicated process (D-433 Q-4).**
- The administrator's process never opens the organisation's connection.
- The child process `platform:prepare-organisation-database <id> --founding-records`:
  - enters `DedicatedProvisioningProcess` for `<id>`;
  - reads the locator from the **registry**;
  - binds `OrganisationContext`, so `RoutedOrganisationConnection::connectionFor` answers for this organisation and refuses any other;
  - runs the step, then forgets the binding and releases the connection, whether it succeeded or failed.
- The process ends right after, so it is not a general tenant switch.

**The submission travels on standard input only.** It is never an argument, an environment variable, a file or a queue payload. Nothing in it is persisted centrally (D-166; I-TDD-02 §9.4).

## Locks (development and test only)
| Lock | Where | Proven by |
|---|---|---|
| environment `local`/`testing` **and** the organisation on `platform.synthetic_pilots` (empty by default) | `EnvironmentSyntheticPilots` (both sides of the process boundary) | unit test; end-to-end test (the child's own gate) |
| `provisioning` with a prepared schema | `RecordFoundingRecords`, `WriteFoundingRecords` | unit tests |
| the code delivery refuses by default; the development delivery **cannot be built** outside `local`/`testing`, accepts only `.test` addresses, writes an owner-only file (0600, directory 0700), never logs | `PlatformServiceProvider`, `DevelopmentFileRegistrarCodeDelivery` | unit tests; `PlatformFoundingStep6LockTest` (with planted bypasses) |
| Identity refuses bootstrap claims outside `local`/`testing` with its flag | S-6a (D-430) | S-6a's tests |

## Cross-context boundaries (D-433 Q-4)
- **The pattern:** Platform reaches Governance and Identity **only** through its own ports, answered by two adapters in Platform Infrastructure that call those contexts' **application commands**, never their tables.
- **The guard records:** the 11 imports are recorded one by one in `tests/Architecture/baselines/architecture-ratchet.json` (decision D-433). The ceilings rise from 206 to 217 entries and from 273 to 284 occurrences, and the generated inventory is regenerated. The five Identity classes are listed in `PlatformIdentityBoundaryTest` (`FOUNDING_ALLOWED`).
- **Unchanged layers:** Platform's Domain and Application import nothing of either context.

## How to use it (until S-6c-2 provides the command)
```php
// steps 1 … 3 through FoundOrganisation as today; then step 6:
app(RecordFoundingRecords::class)->record($organisationId, FoundingSubmission::of(
    [['ref' => 'doc:statutes', 'mediaType' => 'application/pdf', 'bytes' => $statutes, 'expectedFingerprint' => $fpStatutes],
     ['ref' => 'doc:naming',   'mediaType' => 'application/pdf', 'bytes' => $naming,   'expectedFingerprint' => $fpNaming]],
    statutesRef: 'doc:statutes', namingDecisionRef: 'doc:naming',
    registrarOffice: 'registrar', registrarFrom: '2026-11-27',          // from the founding decision
    registrarAddress: 'registrar@synthetic-pilot.test',                 // .test only
));
// then FoundOrganisation::markOperational (step 7) as today
```

## Administrator instructions (development and test only)
**Prerequisites in the environment's settings** (never in production):
- `APP_ENV=local` or `testing`;
- `PLATFORM_SYNTHETIC_PILOTS=<organisation uuid>[,<uuid>…]`: only these organisations may run step 6;
- `IDENTITY_BOOTSTRAP_CLAIMS_ENABLED=true` (S-6a);
- `PLATFORM_DEV_REGISTRAR_CODE_DELIVERY=true`, otherwise the code is **not** delivered (step 6 stops at the delivery and a later run reissues);
- optionally `PLATFORM_DEV_REGISTRAR_CODE_DIRECTORY`. The default, `storage/app/private/dev-registrar-codes`, is git-ignored; note that `storage/app` itself is **not** ignored in this repository.

**Migrations:**
- the central migration `2026_11_27_650000_create_platform_founding_step_log` is development and test only (D-288) and forward-only;
- the organisation database needs Governance's migration `400500` (GB-1). Re-prepare an older development organisation.

**Where the code appears:** `<directory>/<organisation uuid>.txt`, owner-only. It is replaced on a reissue. Hand it to the synthetic registrar; never commit or share it.

**After a refusal:** fix the cause (a wrong fingerprint, a document conflict, the delivery switched off) and **repeat step 6**. Never edit the step log, which refuses changes.

## Testing
- **Unit:**
  - `tests/Unit/Contexts/Platform/Application/FoundingStep6Test.php`: the order of the sequence, repeats, reissue, refusals, gates, the submission;
  - `tests/Unit/Contexts/Platform/Infrastructure/RegistrarCodeDeliveryTest.php`.
- **Architecture:** `tests/Architecture/PlatformFoundingStep6LockTest.php`, `PlatformIdentityBoundaryTest.php`, `ArchitectureRatchetTest.php`.
- **PostgreSQL** (isolated harness):
  - `tests/Feature/Contexts/Platform/PostgresFoundingStepLogTest.php` (6 tests);
  - `tests/Feature/Contexts/Platform/FoundingStep6EndToEndTest.php` (4 tests): the whole step and its repeat; the child's own allow-list refusal; a refused document stopping before the registrar, the reference and the code; no delivery followed by a reissue.

  ```
  MEMBERSHIP_PG_IMAGE=docker.io/library/postgres:15@sha256:7da5d534… MEMBERSHIP_PG_EVIDENCE_DIR=<dir> bash scripts/testing/membership-pg.sh tests/Feature/Contexts/Platform/FoundingStep6EndToEndTest.php
  ```

  The end-to-end test's central database is `platform_central`, recreated per test, with exactly the eight central migrations step 6 uses.
- **Planted faults, each caught and restored:**
  - F1: the op id logged after the claim;
  - F2: the development delivery buildable in production;
  - F3: the delivery flag ignored;
  - F4: the step log written inside a transaction;
  - F5: the delivery mark clearable;
  - F6: a refused filing swallowed (Governance's own check then refuses the registrar: defence in depth);
  - F7: the organisation context not bound (`NotTheRoutedOrganisation`).

- **Evidence:** `docs/publicdigit/platform/evidence/2026-11-27-pbdigit419-s6c1/` (01–24, `SHA256SUMS`). It holds RED and GREEN per sub-step, planted faults F1 … F7, the two test-isolation defects found and fixed (12, 13), the regression and the whole-slice tested-code hash.

## Limitations (stated)
- **The context release is not observed directly.** That the child forgets the binding and releases the connection is ensured by `finally`, and the process ends right after. No test inspects the child's container afterwards.
- **Concurrent step-6 runs for one organisation:** the step log's primary key makes the later one fail. This is reasoned from the schema, not tested.
- **Production refusal** is proven by the unit and architecture locks (here and in S-6a), not by an end-to-end run in a production environment, which the harness cannot host.

## Pitfalls
- **Never pass the submission as an argument or an environment variable;** never log it.
- **Never call Identity's bootstrap issuance inside a transaction.** The step log records the op id outside one, on purpose.
- **Do not bind `OrganisationContext` anywhere else for founding.** Only the dedicated process does it, for its one organisation.
- **Do not add a production code delivery** without a decision (D-428).

**Traceability:** PBDIGIT-419 · D-148, D-166, D-288, D-427, D-428, D-429, D-430, D-432, D-433 · I-TDD-02 §9.2–9.4 · Platform design F-02, F-03.
