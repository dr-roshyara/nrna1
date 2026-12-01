# S-5 Step 4: attestation reads and pre-checks, tactical plan (CANDIDATE, awaiting approval)

**Story:** PBDIGIT-433 · **Authority:** D-470 (plan only; **no implementation authorised**) · **Parent plan:** `docs/plans/20261130-1430-s5-thin-organisation-import-coordinator-tactical-design-plan.md` (Rev 2.1, D-457) §6.1 steps 1–5 and the pre-check table, §6.2 "Guard", §6.6 conversion, §10 ports, §13 step 4 · **Branch:** `organisation/s5-thin-import-coordinator` (`../nrna1-s5`).

Engineering briefing: 572e6a304e05483ea45cf75c0d709bcc (refused: MISSING_PACKAGE; scope: --package docs/eks/architecture/brainstorming/20261127-2130-eks-s2-membership-pilot-package-draft.md --path app/Contexts/Organisation/Application/Import/ExecuteAttestedImportHandler.php --task "S-5 Step 4: attestation reads and pre-checks")

**EKS contribution record (copied unedited, EKS-117):**
> - **Contribution:** refusal `572e6a304e05483ea45cf75c0d709bcc` at repository commit `6b241cec88af2534a357158480e25821f8559f31`
> - **Delivery status:** refusal, reason `MISSING_PACKAGE`: nothing was supplied
> - **Scope:** 1 candidate context(s) named
> - **Sources:** package files `docs/eks/architecture/brainstorming/20261127-2130-eks-s2-membership-pilot-package-draft.md`
>
> This records what EKS prepared and printed. It is not evidence that it was read, understood, followed, implemented or effective.

**No EKS input received** (refusal; nothing supplied). Every rule below cites the parent plan, a decision or the code. **Open points are Principal gates (§J); nothing is invented.**

**Risk tier: R2** (`npm run engineering-path:classify`, 2026-12-02).
- **R2:** `Application/Import/{ExecuteAttestedImportHandler, ImportPreChecks, Ports/AttestationReads}.php`, `Domain/Import/AttestedPart.php` (domain or application layer).
- **R1:** `Infrastructure/Import/GovernanceAttestationReads.php` and the migration `2026_12_02_500500_…`.

## A. Scope and authority
**Objective:** a run of an attested package passes or is refused by the plan's pre-checks, **under the session lock, before anything is executed**. **No execution** (Step 5).

**In scope** (each item traced to the parent plan):

| # | Item | Source |
|---|---|---|
| 1 | Take the (O, P) run lock **before** the pre-checks | §6.1 table "lock"; §6.2 Guard |
| 2 | Mark stale `running` runs `interrupted` right after the lock (already in `ImportRunLifecycle::underLock`) | §6.2; S5V-7 |
| 3 | Re-read P and V from Organisation's store; **recompute fp(P), fp(V)** (`ImportStore::find` does); mismatch → `refused (package-integrity)` | §6.1 step 2 |
| 4 | **C-1** for the cited part: `Found` and equal on package, fp(P), snapshot, fp(V), ISO reference date and validation version | §6.1 step 3 |
| 5 | **GB-4** for P: contains the cited part; all attestations agree on the six fields (Q-S5-10 (a)) | §6.1 step 4 |
| 6 | **Dates:** `today(O)` read once; reference date > today; today < effective day or decision day | §6.1 step 5; Q-S5-12 (a); S5V-4 |
| 7 | The **complete pre-check outcome table** with reasons and retryability | §6.1 "Pre-check outcomes, one table" |
| 8 | Record a **refused** run with its reason | §6.2 run states |
| 9 | **Importer and cited part on the run** | D-460 (c); §6.1 step 1 (S5P-14, S5V-3) |

**Excluded:**
- execution, S-3/S-4 calls, write-ahead intents, re-validation of rows ("changed since attestation"), the report — all Step 5;
- held-row resolution; retries or schedulers;
- any public or production entry point; production migration;
- Governance writes, or Governance persistence access;
- Membership or Identity access;
- the Step 3 observations (unless a gate below says otherwise);
- merge and push.

## B. Current-state verification (2026-12-02)
- **Worktree and branch:** `../nrna1-s5` on `organisation/s5-thin-import-coordinator`, **HEAD `404eb2dcd`**, clean (0 changes). The foreign commit `e97f3612d` (EKS-119 hook propagation) is recorded, not S-5.
- **Step 3 surface, accepted (D-469):**
  - `ImportStore::find` (recompute and fail closed);
  - `ImportRunLifecycle::underLock / open / end`, with the `protect` proof;
  - `ImportRunStore::open(O, P, RunState, ?reason)`;
  - `org_import_runs` (`500400`): **no importer or citation columns** (D-460 (c));
  - `FailureClassifier`;
  - `NumberHoldings` (not used in Step 4).
- **Governance published reads** (code read in the worktree):
  - **C-1** `RegisterAttestationLookup::find(O, resolutionRef, partRef): RegisterAttestationAnswer`:
    - `Found` | `NotFound` (`no-such-attestation`) | `Unknown` (`boundary-not-closed`, `basis-not-established`);
    - when Found, it carries package, fp(P), referenceDate, snapshot, fp(V), validationVersion, `decisionDay`, `effectiveDay` (Governance `Day` ordinals);
    - a malformed citation throws `\InvalidArgumentException`.
  - **GB-4** `RegisterPackageAttestations::list(O, package): PackageAttestationsAnswer`:
    - `None` | `Consistent` | `Conflicting` | `Unknown(reason)`, plus a list of `PackageAttestation` (citation, the six fields, the decision and effective days);
    - **`Conflicting` is set ONLY for different package fingerprints;** differences in snapshot, fp(V), reference date or version are reported but not classified (Q-G2).
  - **Both refuse to run inside an open transaction** (each closes a knowledge boundary), and both require the routed organisation.
- **Calendar:** `OrganisationCalendarQuery::today(O): LocalDateAnswer` (date, or refused `NotEstablished` / `BeforeCalendar` / `Unavailable`).
- **Days:** `GovernanceDays::dateOf(int)` → [y, m, d] (published language since D-439).
- **The architecture ratchet** (`tests/Architecture/baselines/published-language.json`) allows only listed cross-context types. **It lists `GovernanceDays`, but NOT the C-1 or GB-4 types → gate G1.**
- **Test fixtures:** Governance's own PostgreSQL tests (`PostgresRegisterAttestationReadSideTest`, `PostgresPackageAttestationsTest`) record attestations through Governance's commands; Step 4 reuses that pattern.

## C. Domain and application design
- **Domain `Import/PreCheckRefusal`** (enum, pure), reasons pinned by test, with `retryable(): bool`:
  - `package-integrity` (no)
  - `attestation-mismatch` (no)
  - `attestation-unavailable` (yes)
  - `attestation-unreadable` (no, until the evidence changes)
  - `conflicting-attestations` (no)
  - `calendar-unavailable` (yes)
  - `no-organisation-today` (no, until the zone is established)
  - `reference-date-in-future` (yes)
  - `attestation-not-yet-in-effect` (yes)

  `run-in-progress` (yes) is returned only, never recorded (D-460 (b)).
- **Port `Application/Import/Ports/AttestationReads`** (Organisation-owned language):
  - `part(O, resolutionRef, partRef): CitedPartAnswer` — `found(AttestedPart)` | `notFound` | `unknown(reason)`;
  - `ofPackage(O, package): PackageAttestationsList` — `read(list<AttestedPart>)` | `unknown(reason)`.
  - **`AttestedPart`:** citation, the six fields, and `decisionDate` / `effectiveDate` as Organisation `CalendarDate`s. The conversion happens in Infrastructure only (§6.6, D-376, S5V-4).
- **`Application/Import/ImportPreChecks`** (pure, no I/O): a function of (stored P, V, fp(P), fp(V), C-1 answer, GB-4 answer, today), applied **in the plan's order**. The first failing check decides:
  1. **C-1:** `unknown` → unavailable or unreadable by reason; `notFound`, or `found` with any of the six fields unequal → `attestation-mismatch`.
  2. **GB-4:**
     - `unknown` → unavailable or unreadable by reason;
     - the list does not contain the cited (resolutionRef, partRef), **including `None`** → `conflicting-attestations`;
     - any listed attestation differs from the cited part on any of the six fields → `conflicting-attestations` (Q-S5-10 (a); S-5 compares, since GB-4 classifies fingerprints only).
  3. **Dates:**
     - today refused `Unavailable` → `calendar-unavailable`; `NotEstablished` or `BeforeCalendar` → `no-organisation-today`;
     - referenceDate > today → `reference-date-in-future`;
     - today < effectiveDate or today < decisionDate → `attestation-not-yet-in-effect`.

  Integrity (step 3 of §A) is decided before C-1, by the store (`ImportStoreIntegrityFailure` → `package-integrity`).
- **`Application/Import/ExecuteAttestedImportHandler`, the Step 4 part** (command `ExecuteAttestedImport(O, package, resolutionRef, partRef, importer ActorId)`):
  1. `underLock`, which already marks stale runs;
  2. `ImportStore::find` (null → result `package-unknown`, nothing recorded; gate G5);
  3. C-1, then GB-4, then `today()`;
  4. `ImportPreChecks`;
  5. **refused** → `open(Refused, reason)` with importer and citation (gate G2);
  6. **passed** → result `pre-checks-passed` carrying the frozen attested values and `today`; **no run is opened in Step 4** (gate G3).
- **No Governance read runs inside a protected transaction.** The reads run inside `underLock`'s body, on the routed session that holds the lock, outside any transaction. Only the run write goes through `protect`.

## D. Data and persistence
- **New migration `2026_12_02_500500_add_run_inputs_to_organisation_import_runs`** (gate G2):
  - adds `importer`, `resolution_ref` and `part_ref` (text) to `org_import_runs`;
  - a named CHECK requires all three for every new row, created `NOT VALID` so that rows of a development database that already applied 500400 are not rejected;
  - the shapes follow `ActorId` and Governance's id rules;
  - forward-only.
- **Port change, a Step 3 contract change (gate G2):** `ImportRunStore::open(O, P, RunState, ?reason, RunInputs $inputs)` and `ImportRunLifecycle::open(…, RunInputs)`.
- **Routing:** everything runs on the routed organisation connection. Governance's tables live in the organisation's own database and are read only through Governance's published classes.
- **Transactions and lock order:**
  1. session lock (outside a transaction);
  2. reads (no transaction, each a Governance boundary close);
  3. one `protect` transaction for the run write.

  Nothing new in the lock model.
- **Concurrency:** a second run of (O, P) is refused (`run-in-progress`, not recorded); a crashed run is marked `interrupted` (Step 3.3).

## E. Flows
1. **Pass:** lock → stale marking → find P, V (fp OK) → C-1 Found and equal → GB-4 contains the part and all agree → today OK → dates OK → result `pre-checks-passed` (no run row) → release.
2. **Refused** (any check): … → first failing check → `protect(open(Refused, reason, inputs))` → release → result `refused(reason, retryable)`.
3. **Integrity:** `find` throws `ImportStoreIntegrityFailure` → refused `package-integrity`, recorded (the FK holds; the package row exists).
4. **C-1 missing or invalid:** `notFound` or unequal → `attestation-mismatch`; `unknown(boundary-not-closed)` → `attestation-unavailable`; `unknown(basis-not-established)` → `attestation-unreadable`; a malformed citation → `\InvalidArgumentException` propagates (fail closed; gate G4).
5. **GB-4 disagreement:** the cited part absent, or any field differing → `conflicting-attestations`.
6. **Dates:** the corresponding reasons above.
7. **Concurrent:** the second caller → `run-in-progress`, nothing recorded.
8. **Stale recovery:** a crashed `running` run → `interrupted` by the next `underLock` (Step 3.3, unchanged).

## F. Failure matrix
| Failure | Detected at | Persisted | Run | Retry | Class |
|---|---|---|---|---|---|
| lock held | `acquire` | nothing | — | yes | — |
| package unknown | `find` → null | nothing | — | no | gate G5 |
| fp(P) or fp(V) mismatch, unreadable P/V | `find` → `ImportStoreIntegrityFailure` | refused run | `refused (package-integrity)` | no | fatal |
| store unavailable | `find` → `ImportStoreUnavailable` | nothing (propagates) | — | per classifier | gate G4 |
| C-1 / GB-4 / today as §C | answers | refused run | `refused (reason)` | per `retryable()` | — |
| Governance or calendar throws | read | nothing (propagates) | — | per classifier | gate G4 |
| lock lost before the run write | `protect` | nothing | — | — | `LockLost` |

**The retryability values are the plan's table (§6.1), not invented. "Retry" means a new run;** no automatic retry exists.

## G. Test-first plan (RED first; GREEN-at-once cases declared, not faked)
- **Unit, Domain:** `PreCheckRefusal` strings and retryability pinned.
- **Unit, Application:** `ImportPreChecks`:
  - **one test per row of the pre-check table** and per C-1 / GB-4 edge case (§8 "C-1 / GB-4 edge cases": `boundary-not-closed` → retryable; `basis-not-established` → refused; `none` while C-1 is `Found` → refused);
  - **order tests:** the first failing check decides;
  - each of the six fields differing, in C-1 and in GB-4 items;
  - the dates on and around the boundaries (equal is allowed).
- **Unit, handler with fakes:**
  - refused → one refused run with its inputs;
  - passed → no run, `pre-checks-passed`;
  - lock held → `run-in-progress`, nothing recorded;
  - exceptions propagate;
  - the Governance reads are called outside `protect`.
- **PostgreSQL, adapter:** `GovernanceAttestationReads` against **real** Governance C-1 and GB-4 on the harness, with attestations recorded through Governance's own commands (the Governance test-fixture pattern):
  - Found, NotFound and the six fields mapped;
  - days → `CalendarDate` (a round trip with `GovernanceDays`);
  - two consistent attestations and two inconsistent ones;
  - routing isolation (A versus B; a non-routed organisation refused);
  - "not inside a transaction" respected.
- **PostgreSQL, end to end:**
  - submit (Step 3.1) → attest (Governance) → execute (Step 4) for a pass and for each refusal reasonable to stage;
  - tamper below the triggers → `package-integrity`;
  - a concurrent second run → `run-in-progress`;
  - a stale run → `interrupted`;
  - the refused run row carries importer and citation.
- **Migration:** the CHECK refuses a new row without the inputs; `NOT VALID` keeps old rows.
- **Architecture:** the ratchet with the G1 entries; no Governance persistence import; no S-5 caller outside Organisation.
- **Planted faults** (parent plan §9 "Integrity: skip the fp recompute; accept a V of another P; ignore a GB-4 conflict", plus): C-1 field unchecked; GB-4 non-fingerprint difference ignored; the cited part's absence ignored; the date comparison off by one; the conversion swapping effective and decision; a Governance read inside `protect`; a refused run without inputs.
- **Regression:** Organisation unit; Import and Organisation PostgreSQL; Architecture (0 failures; 08006 classified); one full default suite, with failures compared by name to evidence 12 §8.

## H. Slices (each: tests first → GREEN → faults → evidence → commit; stop for review per slice or per the Principal's choice)
| Slice | Objective | Anticipated files | Depends | Acceptance |
|---|---|---|---|---|
| 4.1 | G1 baseline entries; the `AttestationReads` port, `AttestedPart`; the `GovernanceAttestationReads` adapter with day conversion | `Ports/AttestationReads.php`, `Ports/{CitedPartAnswer, PackageAttestationsList}.php`, `Application/Import/AttestedPart.php` (or Domain), `Infrastructure/Import/GovernanceAttestationReads.php`, provider binding, `tests/Architecture/baselines/published-language.json` (G1), tests | G1 | adapter PostgreSQL tests vs real Governance; ratchet green |
| 4.2 | `PreCheckRefusal` and `ImportPreChecks` (pure) | `Domain/Import/PreCheckRefusal.php`, `Application/Import/ImportPreChecks.php`, unit tests | 4.1 types | every table row and edge pinned; faults caught |
| 4.3 | run inputs: migration 500500; `RunInputs`; `open` with inputs | migration, `Ports/ImportRunStore.php`, `PostgresImportRunStore.php`, `RoutedImportRunStore.php`, `ImportRunLifecycle.php`, `Ports/RunInputs.php`, tests | G2 | CHECK enforced; existing tests updated (contract change disclosed) |
| 4.4 | `ExecuteAttestedImport(+Handler)`, the Step 4 part | `ExecuteAttestedImport.php`, `ExecuteAttestedImportHandler.php`, `PreCheckResult.php`, tests | 4.1–4.3, G3–G5 | flows §E; unit and PostgreSQL end to end |
| 4.5 | Step 4 close-out | evidence, guide 11, records | 4.1–4.4 | regression by name; review |

**Stop conditions:**
- the published contract proves insufficient;
- GB-4 semantics are unclear;
- a lock or transaction change appears necessary;
- the work would need Step 5;
- a cross-context persistence dependency;
- a new regression.

## I. Verification and evidence
- **Evidence:** 18 onward, in the S-5 evidence folder, one per slice, with `SHA256SUMS` and production-file hashes.
- **Guide:** 11 (Step 4). Records: the story, status, roadmap and TODO view.
- **Full-suite failure names are quoted in the evidence** (S5S35-4).
- **An independent review** after 4.5, or per slice if the Principal prefers.

## J. Risks and Principal gates
| Gate | Question | Recommendation |
|---|---|---|
| **G1** | Add Governance's C-1 and GB-4 published reads to the architecture published-language baseline? The entries: `RegisterAttestationLookup`, `PublishedLanguage\RegisterAttestationAnswer`, `PublishedLanguage\RegisterAttestationOutcome`, `RegisterPackageAttestations`, `PublishedLanguage\PackageAttestationsAnswer`, `PublishedLanguage\PackageAttestationsOutcome`, `PublishedLanguage\PackageAttestation`. They were designed as published reads (D-396, D-403, D-443), but are not yet listed; precedent: D-439 (`GovernanceDays`). | **Yes:** the plan's §10 adapter needs them; there is no alternative without Governance persistence access |
| **G2** | Persist the importer and cited part (D-460 (c)) through a NEW migration 500500 (nullable columns + a `NOT VALID` CHECK for new rows) and change the accepted Step 3 contract `ImportRunStore::open` / `ImportRunLifecycle::open` to take `RunInputs`? | **Yes**, new migration (consistent with D-460 (a)); the contract change is disclosed and tested |
| **G3** | Step 4 opens **no `running` run** on pass (it only returns `pre-checks-passed`); Step 5 opens `running` and executes within the same lock hold. This keeps §6.2 true: `running` means lock + pre-checks passed + execution | **Yes**; otherwise a `running` run would exist with nothing to execute |
| **G4** | Exceptions before a run row (store unavailable, a Governance or calendar exception, a malformed citation): propagate, nothing recorded beyond the stale marking; the classifier labels them | **Yes**, fail closed (§6.2 exception policy); no new "refused" reason invented |
| **G5** | Executing a package id that was never submitted: return `package-unknown`, record nothing (the FK forbids a run of an unknown package) | **Yes** |

**Accepted constraints:**
- Q-S5-10 (a) blocks a package with disagreeing attestations for good (plan caveat C);
- 64-bit lock-key collisions only refuse;
- Governance's "Found is not authority" (C-2 authority is S-4's concern in Step 5).

**Implementation risks:**
- staging real Governance attestations for the synthetic pilot in PostgreSQL tests (mitigation: reuse Governance's fixtures);
- day-conversion correctness (round-trip tests);
- the ratchet count.

**Observations carried, not implemented:** S5S3-13, S5S3-11, S5S3F-4, S5S3F-6, S5S4-3 … 5, PBDIGIT-439, the assertion-count variance.

## K. Git and worktree
- Continue in `../nrna1-s5`.
- Check concurrent activity before each slice; never reset, rebase, delete or revert foreign commits (`e97f3612d` is handled at the merge gate).
- One commit per slice (production and tests), plus documentation commits.
- **No merge or push.**

## L. Documentation (on implementation, not now)
- `developer_guide/organisation/11_s5_step4_attestation_prechecks.md` and the index;
- evidence 18 onward;
- the story, DEVELOPMENT-STATUS, roadmap, TODO view, `.claude/CONTEXT-publicdigit.md` and the session log.

**Approval gate:** the Principal approves this plan and decides G1–G5. Only then is slice 4.1 implemented, test-first.
