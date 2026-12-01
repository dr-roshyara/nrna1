# Plan: S-5 — the thin Organisation import coordinator (tactical design)

**APPROVED Rev 2.1 (D-457, 2026-11-30): Q-S5-5 (a), Q-S5-6 (d), Q-S5-7 (a), Q-S5-8 (a), Q-S5-9 (b), Q-S5-10 (a), Q-S5-11 (a), Q-S5-12 (a), Q-S5-13 (i); D-455 scope reading confirmed. Test-first implementation authorised (development and test only) in `../nrna1-s5`; stop for the Principal's acceptance; no merge or production action without a separate act.** *(Was: CANDIDATE Rev 2.1, independently validated.)*
**Independent validation of Rev 2:** `docs/publicdigit/architecture/reviews/2026-11-30-pbdigit433-s5-plan-rev2-independent-validation.md` (S5V-1 … S5V-13; S5P: 13 resolved, 1 confirmed, 5 partial → completed here).
**Story:** PBDIGIT-433 · **Scope:** D-455 · **Inventory:** `docs/publicdigit/architecture/reviews/2026-11-30-s5-canonical-discovery-inventory.md` (`84ea54751`) · **Independent review of Rev 1:** `docs/publicdigit/architecture/reviews/2026-11-30-pbdigit433-s5-plan-independent-review.md` (`c78cc77fd`; **REJECT as written**, S5P-1 … S5P-19) · **Order:** step 4 of D-442.

Engineering briefing: d3463541ebfa4735bd50358898faf99d (refused: UNRESOLVED_PATH; scope: --package docs/eks/architecture/brainstorming/20261127-2130-eks-s2-membership-pilot-package-draft.md --path app/Contexts/Organisation/Application/Import/ExecuteAttestedImportHandler.php --task "S-5 thin Organisation import coordinator")

Engineering briefing: 6aec3cbf413342af95eb4628e4e55a9c (delivered, 16 critical items, package NOT authoritative; scope: --package docs/eks/architecture/brainstorming/20261127-2130-eks-s2-membership-pilot-package-draft.md --path app/Contexts/Membership/Application/Organisational/RecordAttestedMembershipHandler.php --task "S-5: Organisation calls S-4 RecordAttestedMembership")

**How the briefings shape this plan.**
- **The Organisation path was refused:** no architectural answer is invented; every rule cites a decision or code evidence; every open point is a numbered decision (§9).
- **The Membership briefing** (not authoritative; conflict K-1 unresolved) is consistent with D-388 / D-392, which are cited directly. Nothing rests on it alone.

**Risk tier: R2**, from `npm run engineering-path:classify` (2026-11-30). Paths in §10. No R3 path.
- **Why R2:** S-5 is the first slice that writes into Membership on an organisation's behalf; a wrong row executed would create a membership the competent organ did not attest.

## Revision history
- **Rev 1** (`b76feb005`): first tactical design.
- **Rev 2** (this) answers every finding of the independent review. **Design changes:**
  - **S5P-1 (BLOCKER):** a **write-ahead S-4 intent** per row freezes every fingerprinted field before the first call and is resent verbatim. `IdempotencyKeyConflict` is an integrity failure (run `failed`). Q-S5-6 is re-posed (§6.4, §9).
  - **S5P-2 (BLOCKER):** a **run state machine** and a **crash-safe guard** (a session-level advisory lock per (O, P)). A stale `running` run is marked `interrupted` by the next run. The report is **cumulative per (O, P)** (§6.2, §6.7).
  - **S5P-3, S5P-4:** **exhaustive outcome mappings** for S-3, Identity (through S-3), S-4 and C-2. Run-level preconditions cover the dates and the authority. An own-store failure stops the run (§6.2, §7).
  - **S5P-5:** an invalid, empty or missing member number is **Held** (§5.1).
  - **S5P-6:** package-level rules and a closed schema; calendar validity; `termEnd ≤ startDate` (Q-S5-11); a reference date after today (Q-S5-12); a blank name; own-record recognition (§5).
  - **S5P-7:** the unreachable rule is deleted. **Q-S5-9 is re-argued with (b) recommended:** every row whose number is held by a record not created from this (P, row) is Held.
  - **S5P-8:** new **Q-S5-10** (several attestations of one P). Keys and guard are per (O, P).
  - **S5P-9:** new **Q-S5-13** (the minimal Membership published list, without `RefusalReason`).
  - **S5P-10:** JCS on a **typed tree** with a closed ASCII schema, exact flags, explicit refusals and golden vectors (§6.3).
  - **S5P-11 … S5P-16:** the UUIDv5 contract; fixed-length keys; the day-conversion placement; C-1 / GB-4 edge cases; the personal-data disclosure; extra tripwires.
  - **S5P-17:** the test matrix gains the review's tests and planted faults (§8).
  - **S5P-18:** re-run only — no scheduler, no automatic retry (§3).
  - **S5P-19:** confirmed — Identity is reached only through S-3's existing command.
- **Unchanged:** scope (D-455), ownership, the context map, the integrity principle (recompute, attestation equality, the Importable set only). The Principal DDD Architect's reviews (given in the session) are reflected.
- **Rev 2.1** (this): the validation's corrections, plan text only, **no new decision**:
  - **S5V-1 (MAJOR):** exceptions **fail the run by default**; only an explicit allow-list of transient database errors makes a row wait (§6.2 "Exception policy").
  - **S5V-2:** the JCS vector contradiction removed: the RFC §3.2.3 object (non-ASCII keys) becomes a **refusal** vector; an ASCII ordering vector is added (§6.3).
  - **S5V-3:** the importer becomes an input stored on the run; `note` is fixed to `null`; the citation is pinned per row by its intent and reported (§6.1, §6.2, §6.8).
  - **S5V-4:** Governance days are converted to dates in the Infrastructure reads adapter (§6.1 step 5, §6.4).
  - **S5V-5:** explicit unlock in `finally`; a namespaced lock key; the connection premise; first-writer-wins intents; compare-and-set state transitions (§6.2).
  - **S5V-6:** an unlisted reason or refusal string fails the run (§6.2).
  - **S5V-7:** one pre-check outcome table (§6.1).
  - **S5V-8:** no exception ever releases an intent; the stored S-4 fingerprint is checked before each resend (§6.2).
  - **S5V-9, S5V-10, S5V-13:** disclosures added (§3, §9).
  - **S5V-11, S5V-12:** hygiene (§5, §6.1, §6.7).
  - **§5.13:** tests and faults added (§8).

## 1. Objective (business)
A party brings its existing member register; its competent organ attests one exact package and its validation snapshot (D-387). S-5 turns **only the Importable rows of that attested snapshot** into Organisation person records (with member number and contact) and attested memberships, **add-only** (D-388). It reports every row's outcome, **cumulatively** across re-runs.

**Not delivered (D-455):**
- no production entry point (proven end to end in a PostgreSQL test for the synthetic pilot);
- no resolution of held rows (D-414 is a later slice);
- **no scheduler or automatic retry** — a re-run is a deliberate call (S5P-18).

## 2. Background (verified 2026-11-30; review §2–§6)
- **S-4 `RecordAttestedMembership`:**
  - its idempotency fingerprint covers **every field except the key**, including `recordingDate`, `importer`, `note` and all seven citation fields (`RecordAttestedMembership.php:38-45`);
  - a stored key with a different fingerprint answers `IdempotencyKeyConflict` (`DecideAndAppend.php:139-149`);
  - a key is stored **only when a fact is appended** (`DecideAndAppend.php:85-90`); refusals leave no key;
  - domain refusals reachable from S-4 (`Member.php:184-195, 235-239`, handler :53-56): `membership_already_recorded`, `membership_held_different_facts`, `open_ended_term_needs_determination`, `effective_date_after_decision_date`, `effective_date_after_register_reference_date`, `invalid_initial_term`, `duplicate_fact_id`, `admission_basis_missing`;
  - application refusals (`ApplicationRefusal.php`): `not_authorised`, `authority_undetermined` (with the authority reason, `CommandOutcome::authorityReason()`), `concurrent_modification`, `record_time_unavailable`, `idempotency_key_conflict`, `member_not_found`, `valid_time_not_storable`, `own_act_not_applicable`, `declaration_not_found`.
- **C-2 reasons** (`AttestedMembershipAuthorityCheck.php:21-32`):
  - Unknown: `boundary-not-closed` (transient), `basis-not-established` and `competence-undetermined` (permanent);
  - NotAuthorised: `no-such-attestation`, `attestation-does-not-match`, `conflicting-attestations`, `competence-not-established` (permanent), and `part-not-yet-in-effect`, `before-decision` (date-dependent).
- **S-3:**
  - `RecordPerson` replays give `already-recorded` with the stored record, **whose R may be null** (`RecordPersonHandler.php:60-64`, `PersonCommandResult.php:21-24`);
  - `PersonCommandOutcome` (`PersonCommandOutcome.php:10-28`);
  - `IssuePersonReference` reaches Identity through S-3's `IdentityPersonReferences` adapter (S5P-19);
  - `PersonStoreUnavailable` and `PersonRecordIntegrityFailure` are exceptions.
- **Governance:**
  - C-1 `RegisterAttestationLookup::find` returns the attested package, fingerprints, ISO reference date, snapshot, validation version, decision and effective days (`RegisterAttestationAnswer.php:23-40`);
  - GB-4 `RegisterPackageAttestations::list` lists every attestation of the package (`PackageAttestation.php:15-25`) and accepts several snapshots of one package (D-443 Q-G2);
  - both close the boundary and must be asked outside a transaction.
- **Calendar:** `OrganisationCalendarQuery::today(O)` (S-6e, D-454).
- **Days:** Membership day 0 = 1970-01-01. The S-4 adapter derives the offset from `GovernanceDays::dayOf(1970, 1, 1)` (`GovernanceAttestedMembershipAuthority.php:60-66`; D-412).
- **Libraries:** no JCS library is installed; `ramsey/uuid` is (`composer.json:23`), with a UUIDv5 precedent in `RootUnitIdentity.php:24`.

## 3. Scope
**In:**
- **Organisation Domain:**
  - `RegisterPackage`, `PackageRow` (immutable);
  - `ValidationSnapshot` (bound to one package and one version);
  - `RowOutcome` and the validation rules (§5.1);
  - `ImportRun` (state machine, §6.2) and `RowIntent` / `RowExecution` (per-row write-ahead and results).
- **Organisation Application:**
  - `SubmitRegisterPackage`;
  - `ExecuteAttestedImport`;
  - `ImportReport` (cumulative);
  - ports: `AttestationReads`, `AttestedMembershipRecorder`, `PackageFingerprint`, `ImportStore`, `ImportLock`.
- **Organisation Infrastructure:**
  - `Jcs` (typed tree, §6.3);
  - `JcsPackageFingerprint`;
  - the PostgreSQL store (one organisation-database migration) and its routed wrapper;
  - `PostgresSessionImportLock`;
  - `GovernanceAttestationReads`;
  - `MembershipAttestedMembershipRecorder` (with the day conversion, §6.4);
  - bindings.
- **Guards (§6.6):** published-language listings; the S-3 and S-4 tripwires; the S-5 no-caller tripwire; the one-consumer and no-Identity tripwires; the boundary guard.
- **Tests (§8):** unit, PostgreSQL end to end, planted faults. Plus the guide and evidence.

**Out (D-455):** held-row resolution (D-414); a scheduler, automatic retry or user-facing resumption; an upload, page, command or job; S-2b; MEM-12; S-7; K-4; production.

**Scope readings (S5V-13; for the Principal's light confirmation):**
- the write-ahead intents and run states are a **correctness requirement** of idempotent re-run (TC-4), not "resumption machinery";
- **D-414's decision-record format** ("an S-5 plan item") is **deferred with the held-row resolution slice**, as D-455 defers that resolution.

## 4. Strategic DDD check (unchanged, endorsed by the review)
1. **Organisation owns** the package, snapshot, run and report (TC-1, TC-5; D-398).
   Membership owns membership facts (D-392 (6)); Identity owns R; Governance owns the attestation.
2. **Other contexts are reached only through published ports, in-process (TC-9).**
   Identity is reached only through S-3 (S5P-19).
3. **Published Language:** §6.6 and Q-S5-13.
4. **No ownership change.**
5. **No context-map change** (TC-9 #1, #3).

## 5. The register contract (decisions Q-S5-5, Q-S5-11)

### 5.0 Package-level rules (S5P-6, S5P-12) — checked at submission; a violation refuses the package (no V is created)
- **Closed schema:** a package is exactly `{"package", "referenceDate", "rows"}`, and each row is exactly `{"row", "memberNumber", "name", "startDate", "termEnd", "contactEmail"}`. Every key is always present (`null` where allowed); no other key is permitted.
- **Formats:**
  - `package` matches `^[A-Za-z0-9._-]{1,64}$` (the derived keys are fixed-length, §6.7, so the limit is set by S-3's `ImportOrigin` and kept modest; S5V-12);
  - `referenceDate` is a valid calendar date (`CalendarDate`);
  - `rows` is non-empty and in row order (array order = row order);
  - `row` matches `^[A-Za-z0-9._-]{1,64}$` and is **unique within P**.
- **Types:** every value is a JSON string or `null`; no numbers or booleans (§6.3).

### 5.1 Row outcomes (validation into V; the same rules re-checked at execution)
| # | Condition (in order) | Outcome | Source |
|---|---|---|---|
| 1 | `startDate` missing or null → **Refused** (`start-date-unavailable`, D-345's term); `startDate` not ISO or not a calendar date; `termEnd` present but not a valid calendar date; `name` invalid (S-3 `PersonName`); `contactEmail` present but invalid | **Refused** (`invalid-shape:<field>`) | D-388 (invalid shape; no known start; a period), D-345; contact Q-S5-8 |
| 2 | `memberNumber` null, empty or invalid (S-3 `MemberNumber`) | **Held** (`member-number-missing` / `member-number-invalid`) | **D-414 (i)**, TC-2 :85, D-446 (S5P-5) |
| 3 | the same valid `memberNumber` on two or more rows of P | **Held** (every such row; `member-number-duplicated`) | D-388 |
| 4 | `startDate` after `referenceDate` | **Refused** (`start-after-reference-date`) | D-439 T-3 (S-4's own rule, checked early) |
| 5 | `termEnd` ≤ `startDate` | **Q-S5-11:** Held (`contradictory-term`, recommended) or Refused | D-388 (contradictory values → Held) / S-4 `invalid_initial_term` |
| 6 | the number is held by a person record **not** created from this (P, row) | **Held** (`number-already-held`), resolved later under D-414 (ii) | **Q-S5-9 (b)**, D-392 (4)(9), TC-2 :93 (S5P-7) |
| 7 | the number is held by the person record **created from this (P, row)** (S-3 import origin) — a re-validation after an earlier run | **Importable** (own record) | own-record recognition (S5P-6) |
| 8 | otherwise, with `termEnd` null | **Importable, projected lapsed** ("no term recorded") | D-388, D-390, D-442 Q-N3 |
| 9 | otherwise | **Importable** | D-388 |

**Blank `name`** (empty or only whitespace) is **absent**, not invalid; the name is display-only and never a matching key (D-388, D-75; Q-S5-5 sub-decision).

**A term already ended** (`startDate < termEnd ≤ referenceDate`) is **Importable** and recorded as given; the membership is then lapsed per its own facts (D-388 "never re-terms", D-390). No new rule is made (S5V-12).

**V's `outcomes`** are in P's row order (S5V-12).

**Validation version:** `organisation-import/v1` names exactly §5.0 and §5.1 at the implementing commit; any rule change means a new version.

## 6. Tactical design

### 6.1 Package and snapshot integrity
- **P** is immutable once submitted (append-only rows, a `gov_recorded_once`-style trigger); `fp(P) = "sha256:" + hex(sha256(JCS(P)))`.
- **V** = `{"snapshot", "package", "packageFingerprint", "validationVersion", "outcomes": [{"row", "outcome", "reason"}]}`, with `reason` **always present** (`null` when there is none; S5P-10). `fp(V)` is defined the same way. **V names P and fp(P).**
- **Submission** stores P, validates (§5.0–§5.1), stores V and returns (P, fp(P), V, fp(V), referenceDate, version) for the competent organ's attestation (S-2a-1; in the test, recorded through Governance's existing commands).
- **Execution is a pre-check, then rows:**
  1. **Inputs:** the organisation O, the cited (resolutionRef, partRef) and the **importer** (an opaque `ActorId`; D-387: it gains no authority). All three are stored on the run (S5P-14, S5V-3). `note` is always `null`.
  2. Read P and V from Organisation's store; **recompute fp(P) and fp(V)**; on a mismatch the run is `refused (package-integrity)`.
  3. **C-1** for the cited part: it must be `Found`, and its package, both fingerprints, snapshot, ISO reference date and validation version must **equal** the recomputed values. Otherwise `refused (attestation-mismatch)`. Unknown or `boundary-not-closed` gives `refused (attestation-unavailable, retryable)`.
  4. **GB-4** list for P: it must contain the cited part. **Q-S5-10 (recommended):** every attestation of P must agree on all six attested fields; otherwise `refused (conflicting-attestations)`. Unknown gives `refused (retryable)`.
  5. **Dates (S5P-4, Q-S5-12):** read `today(O)` once. Then:
     - `referenceDate > today` gives `refused (reference-date-in-future, retryable)`;
     - `today <` the part's effective date or decision date gives `refused (attestation-not-yet-in-effect, retryable)`. `GovernanceAttestationReads` (Infrastructure) returns those days as Organisation calendar dates via `GovernanceDays::dateOf`; Application compares `CalendarDate`s only (S5V-4).
  6. **Rows:** iterate **only V's Importable row ids** (D-387).

  **Pre-check outcomes, one table (S5V-7).** Stale-run marking happens **immediately after the lock is taken, before these checks**.

  | Check | Answer | Run |
  |---|---|---|
  | lock | not acquired | `refused (run-in-progress)`, retryable |
  | fp recompute | mismatch | `refused (package-integrity)`, not retryable |
  | C-1 | `Found`, equal | continue |
  | C-1 | `Found`, unequal / not found | `refused (attestation-mismatch)`, not retryable |
  | C-1 / GB-4 | `boundary-not-closed` | `refused (attestation-unavailable)`, retryable |
  | C-1 / GB-4 | `basis-not-established` | `refused (attestation-unreadable)`, not retryable until the evidence changes |
  | GB-4 | cited part absent / attestations disagree (Q-S5-10) | `refused (conflicting-attestations)`, not retryable |
  | `today()` | `Unavailable` | `refused (calendar-unavailable)`, retryable |
  | `today()` | `NotEstablished` / `BeforeCalendar` | `refused (no-organisation-today)`, not retryable until the zone is established |
  | dates | reference date or attestation in the future | refused, retryable (above) |

  **Changed since attestation:** each row is re-validated (§5.1). If it is no longer Importable, it is not executed and is reported `changed-since-attestation`. Own-record recognition (rule 7) prevents a re-run from misclassifying its own earlier work. **A row never becomes Importable during execution.**

### 6.2 Run lifecycle, guard, write-ahead and retry (S5P-1, S5P-2, S5P-3, S5P-4)
**Guard (crash-safe):**
- `ImportLock` = a PostgreSQL **session-level** `pg_try_advisory_lock(key(O, P))` on the routed organisation connection, outside any transaction (the Governance reads require that).
- It is released at session end, so it cannot outlive a crashed process. A second concurrent run is `refused (run-in-progress)`.
- The persisted run status is **history, not the guard**.
- **Lock details (S5V-5; precedent `FoundingRecordsInDedicatedProcess.php`):**
  - the key is `hashtextextended('organisation:s5-import:' || O || ':' || P, 0)`;
  - `pg_advisory_unlock` is called in `finally`, after a normal or a failed run;
  - **connection premise:** a direct or session-pooled connection, never transaction pooling;
  - optional: before each row, confirm the lock is still held by this backend (`pg_locks` for `pg_backend_pid()`), because Laravel may reconnect silently.
- **Concurrency of writes (S5V-5):**
  - intents are created with `INSERT … ON CONFLICT DO NOTHING`, then re-read (first writer wins);
  - run-state transitions are compare-and-set (`UPDATE … WHERE state = 'running'`), so a run that lost its lock can never overwrite `interrupted`.

**Run states:**

| State | Entered when | Next |
|---|---|---|
| `refused` | a §6.1 pre-check fails; nothing executed | — (a new run may be started) |
| `running` | the lock is taken and the pre-checks pass | `completed`, `completed-with-waiting`, `failed` |
| `completed` | every Importable row has a final outcome | — |
| `completed-with-waiting` | rows remain waiting | — (a new run executes them) |
| `failed` | an integrity or programming error, or an own-store failure; caught and written | — (a new run may follow after the cause is fixed) |
| `interrupted` | a later run that takes the lock finds an older run still `running` (its process is gone) and marks it so | — |

**Per row: a cumulative state across runs, keyed by (O, P, row).** A re-run executes every Importable row whose latest state is not final.

| Step | Action | Recovery after a crash (review §5.2 windows) |
|---|---|---|
| a | `RecordPerson(recordingKey = k_person(O,P,row), memberNumber, name, contactEmail, importPackage = P, importRow = row)` | (a) S-3 replays `already-recorded` with E, **R possibly null** |
| b | **if R is null:** `IssuePersonReference(E)` (S-3 → Identity) | (b) Identity is idempotent on (O, E) |
| c0 | **write-ahead intent**, if the row has none yet: persist the full S-4 command — tenantId, personRef = R, memberIdIfNew, factId, effectiveAt, **recordingDate = today(O) captured now**, initialTermUntil, initialTermUnlimited = false, the seven citation fields, importer, note, idempotencyKey | the intent is durable before the call |
| c | send **exactly the stored intent** to S-4 | (c) a crash after the append: the resent identical command → `already applied` → appended |
| d | write the row's result | (d) if this write fails: the **run fails** (own-store failure); recovery rests on a–c's idempotency |

- **An intent is released only by an S-4 refusal** (S-4 stores no key on refusal, `DecideAndAppend.php:85-90`). The next attempt then freezes a fresh intent with that day's `today()`. After an append, the intent stays frozen for good.
- **No exception ever releases an intent** (S5V-8): an exception means the outcome is unknown, so the same intent is resent.
- **The stored S-4 fingerprint** is computed at freeze and asserted against the rebuilt command before each resend; a mismatch fails the run (integrity).
- **A kept intent's citation and importer govern** that row, even if a later run cites another (agreeing) part or names another importer. The report states, per row, the part its fact cites (S5V-3).

**Exception policy (S5V-1): fail closed by default.**
- **Any exception** thrown by S-3, by Identity through S-3, or by S-4 **fails the run and propagates**. This covers, among others:
  - `NotTheRoutedOrganisation`;
  - Membership's append-inside-transaction refusal;
  - a stored member log that does not read;
  - a member-id collision;
  - an unexplained `PersonRecordConflict`;
  - `PersonRecordIntegrityFailure`.
- **Waiting is allowed only on an explicit allow-list** of transient database errors: `QueryException` / `PDOException` with SQLSTATE class `08` (connection), `40001`, `40P01`, `55P03` or `57014`. The row waits and the run continues.
- **Outcome values with their own mapping** (below), e.g. S-3's `store-unavailable`, are not exceptions and follow their table.
- **Unlisted values fail the run (S5V-6):** an authority reason or a domain-refusal string that is not in the tables below fails the run, pinned by a test. That includes the Membership adapter's own `competence-kind-not-recognised` and `no-reason-given`.
- **Mapping tables:** exhaustive over the reachable cases, pinned by tests; adding a case fails the test (S5P-3, S5P-4).

**S-3 (step a):**

| S-3 answer | Row |
|---|---|
| `recorded` (R set) | → c0 |
| `recorded-reference-pending`, or `already-recorded` with R null | → b |
| `already-recorded` with R set | → c0 |
| `member-number-held-by-another-record` | final `changed-since-attestation` (a concurrent package took the number) |
| `invalid-input` | run `failed` (integrity: §5 validated it) |
| `store-unavailable` | waiting (`person-store-unavailable`) |
| any exception (incl. `PersonRecordIntegrityFailure`, an unexplained `PersonRecordConflict`) | run `failed`, propagated, except the allow-listed transient database errors → waiting |

**S-3 / Identity (step b, `IssuePersonReference`):**

| Answer | Row |
|---|---|
| `issued`, `already-issued` | → c0 |
| `identity-unavailable` | waiting (`reference-pending`) |
| `store-unavailable` | waiting |
| `concurrent-change` | waiting |
| `no-such-record` | run `failed` (integrity) |

**S-4 (step c), domain refusals:**

| S-4 answer | Row |
|---|---|
| appended | final `recorded` |
| `membership_already_recorded` | final `already-recorded` |
| `membership_held_different_facts` | final `held` |
| `open_ended_term_needs_determination`, `effective_date_after_register_reference_date`, `invalid_initial_term`, `duplicate_fact_id`, `admission_basis_missing`, `effective_date_after_decision_date` | run `failed` (integrity: excluded by §5 and §6.1 step 5; recording date ≥ reference date ≥ start) |

**S-4 (step c), application refusals:**

| S-4 answer | Row |
|---|---|
| `not_authorised` + `part-not-yet-in-effect` / `before-decision` | waiting (`authority-date`; releases the intent) |
| `not_authorised` + `conflicting-attestations` | the run **stops** as `failed (conflicting-attestations)` (an attestation appeared mid-run) |
| `not_authorised` + `no-such-attestation` / `attestation-does-not-match` / `competence-not-established` | run `failed` (contradicts the pre-check) |
| `authority_undetermined` + `boundary-not-closed` | waiting (transient) |
| `authority_undetermined` + `basis-not-established` / `competence-undetermined` | final `refused (authority-<reason>)` (only a new resolution changes it, D-405) |
| `concurrent_modification`, `record_time_unavailable` | waiting (transient) |
| `idempotency_key_conflict` | run **`failed` (integrity)** — never a row outcome (S5P-1) |
| `member_not_found`, `valid_time_not_storable`, `own_act_not_applicable`, `declaration_not_found` | run `failed` (unreachable) |
| an allow-listed transient database error (SQLSTATE `08…`, `40001`, `40P01`, `55P03`, `57014`) | waiting (`membership-unavailable`); the run continues |
| **any other exception** (incl. `\InvalidArgumentException`, `\LogicException`, every `\RuntimeException`) | run `failed`; it propagates (D-441 (3) obligations; S5V-1) |
| an authority reason or refusal string not listed above | run `failed` (S5V-6) |

### 6.3 RFC 8785, restricted subset (Q-S5-7; S5P-10)
- **Typed tree, never PHP associative arrays:** `JcsObject` (an ordered list of (ASCII key, node)), `JcsArray`, `JcsString` and `JcsNull` are built from the Domain objects. Avoided pitfalls (verified by the review): `{"0":…}` becoming a list; `{}` versus `[]`; numeric-string keys becoming integers.
- **Output:**
  - objects are emitted with members sorted by key; keys come from the closed ASCII schema, so UTF-16 order equals byte order; **any non-ASCII key is refused**;
  - arrays keep their order; no whitespace;
  - strings are encoded with `json_encode($s, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_LINE_TERMINATORS | JSON_THROW_ON_ERROR)`. **`JSON_INVALID_UTF8_SUBSTITUTE` is never used**, and invalid UTF-8 is refused.
- **Refused:** numbers, booleans, invalid UTF-8, non-ASCII keys, duplicate keys.
- **No Unicode normalisation** (correct for RFC 8785).
- **Vectors** (S5V-2: the RFC §3.2.3 example has non-ASCII keys, so it is a **refusal** vector here; to be confirmed against the RFC text at RED):
  - an ASCII-key ordering vector, e.g. `{"b":…,"a":…,"Z":…,"_":…}` emitted as `Z`, `_`, `a`, `b`;
  - the §3.2.3 object → **refused** (non-ASCII key);
  - every control character U+0000–U+001F;
  - U+2028 and U+2029 kept literal;
  - `/` unescaped; DEL literal; a supplementary-plane character;
  - `{"0":"x"}` stays an object;
  - `{}` ≠ `[]`;
  - a committed **golden fp(P) and fp(V)** for the synthetic package.
- **Scope of the claim:** "RFC 8785 for this subset", never unqualified JCS. If any vector cannot be met, that is a stop condition, and option (b) of Q-S5-7 returns to the Principal.

### 6.4 Recording date and days (Q-S5-6 re-posed; S5P-13)
- **Recommended, option (d):** a row's recording date is the organisation's `today()` **at the moment its write-ahead intent is created** (step c0). It is frozen in the intent and reused on every retry until S-4 answers; a refusal releases it.
  - It is always ≤ the organisation's today (D-441 (3)) and ≥ the start (D-205 (1); §6.1 step 5 guarantees today ≥ reference date ≥ start).
  - Within one run, `today()` is read **once** at the pre-check and used for every intent created in that run, so no midnight split occurs within a run.
- **Conversion:** in Organisation **Infrastructure** only — never in Domain or Application (D-376). Two adapters convert: `GovernanceAttestationReads` turns Governance days into calendar dates (`GovernanceDays::dateOf`, S5V-4), and `MembershipAttestedMembershipRecorder` turns calendar dates into Membership days. Membership day = `GovernanceDays::dayOf(y,m,d) − GovernanceDays::dayOf(1970,1,1)` (the D-412 offset S-4's own adapter uses). It applies to startDate, termEnd, referenceDate and recordingDate. Round-trip test against S-4's adapter for 1969-12-31, 1970-01-01, 2000-02-29 and 2026-11-30.

### 6.5 Contacts (Q-S5-8)
- **Written only at creation:** the contact goes into a person record **only when S-5 creates it** (step a, `RecordPerson`'s contact field; `SetContactEmail` alone updates contacts, D-446).
- **No reuse branch:** under Q-S5-9 (b) S-5 never reuses a record it did not create, so it never meets an existing contact.
- **Invalid contact:** **Q-S5-8:** (a) the row is Refused (invalid shape, D-388), recommended; or (b) the row is imported without a contact and reported (`contact-invalid`).
- **Part of fp(P);** never a matching key (D-388, D-75).
- **Personal data (S5P-15):** the append-only package keeps names and e-mails permanently, even after `SetContactEmail` replaces a contact in the record. Erasing a value inside P would also break fp(P) recomputation, which the future erasure decision must address (S5V-12). This is acceptable only for **synthetic `.test` data** (a test guard refuses non-`.test` addresses in the S-5 tests). It is recorded as a premise of the retention and erasure decision required before any real data (D-446 Q-S3-7b).

### 6.6 Cross-context ports, published language and tripwires (Q-S5-13; S5P-9, S5P-16)
| Organisation port (Application) | Infrastructure adapter | Calls |
|---|---|---|
| `AttestationReads` | `GovernanceAttestationReads` | Governance C-1 `RegisterAttestationLookup`, GB-4 `RegisterPackageAttestations` |
| `AttestedMembershipRecorder` | `MembershipAttestedMembershipRecorder` | Membership S-4 handler; translates the answer into Organisation's own outcome type |
| `PackageFingerprint` | `JcsPackageFingerprint` | in-house JCS + SHA-256 |
| `ImportLock` | `PostgresSessionImportLock` | the routed organisation connection |

**Published-language listings (recommended Q-S5-13 (i), minimal):**
- **Governance:** `RegisterAttestationLookup`, `RegisterPackageAttestations`, `PublishedLanguage\RegisterAttestationAnswer`, `RegisterAttestationOutcome`, `PackageAttestationsAnswer`, `PackageAttestation`, `PackageAttestationsOutcome` — the application read services and their answer types (D-408).
- **Membership:** `RecordAttestedMembership`, `RecordAttestedMembershipHandler`, `CommandOutcome`, `ApplicationRefusal`, and `AttestedCitation`. `AttestedCitation` is a Domain value object, **disclosed** as such, with the `MemberId` precedent.
- **Not listed:** `RefusalReason`. The adapter reads the domain refusal **only as its string value** (`domainRefusal()->value`), and a test pins the strings it maps to `RefusalReason`'s cases.
- **Expected deltas:** about 12 `published-language.json` entries; the architecture ratchet's ceilings (219 / 286) **unchanged** (allow-listed imports). Both are stated, and verified at RED.

**Tripwires:**
- the S-4 handler is named only by its own files, `MembershipServiceProvider` and the adapter (`MembershipAttestedRecordingCallerTest`);
- `AttestedMembershipRecorder` has **exactly one** consumer, the executor;
- the S-5 executor never names `PersonReferences`, `IssueReference` or any `Identity` type;
- S-3's tripwire (`OrganisationPersonRecordCallerTest`) admits exactly the executor file;
- no `app/` or `routes/` caller of `SubmitRegisterPackage` or `ExecuteAttestedImport`;
- Organisation Domain and Application import no other context;
- no SQL on other contexts' tables.

### 6.7 Identifiers (S5P-11, S5P-12)
- **Namespace:** a fixed, versioned UUID constant `S5_IMPORT_NS_V1`, chosen once at RED and recorded in the guide and evidence.
- **O's form:** the lower-case UUID string (`TenantId` does not normalise; S5V-11). The derivation lives in Application or Infrastructure, never Domain.
- **Name encoding:** `"s5/v1/" + label + "/" + O + "/" + len(P) + ":" + P + "/" + row`. It is length-prefixed, so a `/` in P can never collide.
- **Labels:** `person-key`, `member`, `fact`, `s4-key`.
- **Derived ids:**
  - `memberIdIfNew` = UUIDv5(member);
  - `factId` = UUIDv5(fact);
  - the S-4 `idempotencyKey` = `"s5:" + UUIDv5(s4-key)`;
  - the S-3 recording key = `"s5:" + UUIDv5(person-key)`.

  All are fixed length, well within 128.
- **Library:** `ramsey/uuid` (installed).
- **Golden vectors.**
- **Scope:** per (O, P, row), with no V in the key, which is consistent with Q-S5-10 (one agreed attestation per P).

### 6.8 Report
- **`ImportReport(O, P)` is cumulative:** each Importable, Held and Refused row of V with its **latest** outcome across runs, the run that produced it, the reason, and E where one exists.
- **Counts** per final outcome and per waiting reason.
- **Runs:** each run's state and pre-check result.
- **Truthfulness:** a waiting row is never counted as recorded, and a run with waiting rows is never shown as `completed`.

## 7. Failure policy (summary)
| Class | Treatment |
|---|---|
| pre-check failure (integrity, attestation, dates, a concurrent run) | run `refused`; nothing executed; retryable where marked |
| a transient row failure (stores, Identity, authority boundary, Membership concurrency or record time, Membership infrastructure) | the row waits; the run continues; it ends `completed-with-waiting` |
| a permanent row outcome (already recorded, held, authority basis or competence undetermined, changed since attestation) | final for that row |
| an integrity or programming error, `idempotency_key_conflict`, an own-store failure | run `failed`; propagated where it is a programming error |
| a process crash | the lock is released by PostgreSQL; the next run marks the old one `interrupted` and recovers through §6.2 |

## 8. Test-first verification matrix (RED first)
**Unit (Organisation):**
- **§5.0, §5.1:** one test per rule, including:
  - closed schema and extra keys; invalid calendar dates; a missing start;
  - `termEnd ≤ start` (per Q-S5-11);
  - number missing, empty or invalid → Held; duplicates → Held;
  - number held by another record → Held; own record → Importable;
  - a blank name treated as absent.
- **JCS (§6.3):** all vectors and refusals, plus the golden fp(P) / fp(V).
- **UUIDv5:** golden vectors; member id ≠ fact id; no collision with a `/` in the package id.
- **Integrity:** the recompute is exercised by mutating stored bytes in a fake store; a V naming another P is refused; only the Importable set is executed.
- **The exhaustive mapping tables of §6.2:** one test per row; adding a reachable case fails a test.
- **Run states:** every transition; the lock is refused when held; a stale `running` run becomes `interrupted`.
- **Crash windows (a)–(d):** fault-injecting fakes that throw **after** the delegate commits. Each recovers to the correct final outcome with no duplicate E, R, Member or fact.
- **Retry on a later day and with another importer:** a row appended before a crash ends `recorded`, never refused (S5P-1).
- **Intents:** an intent is released by a refusal and re-frozen with the new day.
- **Dates:** `today()` read once per run; refused without a today; reference date after today → refused (retryable); before the part's effective or decision day → refused (retryable).
- **Q-S5-10:** two consistent attestations → per the rule; two inconsistent → refused; the cited part missing from GB-4 → refused.
- **C-1 / GB-4 edge cases:** `unknown/boundary-not-closed` → retryable; `basis-not-established` → refused; `none` while C-1 is `Found` → refused.
- **Day conversion:** round trip.
- **Contacts:** a contact only on creation; an invalid contact per Q-S5-8.

**Added by the Rev 2 validation (§5.13):**
1. window (c) as an exception thrown **after** the S-4 commit, **combined with** a later day → `recorded` (the intent is never released by an exception);
2. exception classification: `NotTheRoutedOrganisation`, the append-inside-transaction refusal, an unreadable member log and an unexplained `PersonRecordConflict` → run `failed`; a lost-connection `QueryException` → waiting;
3. lock loss and compare-and-set: a run that lost its lock cannot overwrite `interrupted`; two writers freezing intents for one row end with one intent;
4. intent rehydration: the stored S-4 fingerprint equals the rebuilt command's;
5. citation across runs: run 2 citing another (agreeing) part leaves a kept intent unchanged, and the report names each row's cited part;
6. defaults: an unlisted authority reason or domain-refusal string → run `failed`;
7. JCS: the §3.2.3 object is refused; the ASCII ordering vector passes;
8. unlock: the lock is free after a normal and after a failed run in the same session.

**Planted faults added:** an exception releases the intent; a `\RuntimeException` mapped to waiting; the run-state update without compare-and-set; the unlock removed.

**Architecture:** the listings and deltas; the tripwires of §6.6; Organisation Domain and Application free of other contexts; no cross-context SQL; the ratchet unchanged.

**PostgreSQL, end to end** (isolated harness; positive isolation gate; the Organisation directory run explicitly):
1. **Set-up:** the synthetic pilot founded (S-6c-1 path) with its zone established (S-6e).
2. **Happy path:** submit P (Importable, Held, Refused and lapsed rows), record the attestation through Governance's commands, execute. Then:
   - E, contacts and memberships exist for exactly the Importable rows;
   - C2 states them (B0 style);
   - a re-run changes nothing.
3. **Integrity and conflicts:**
   - tampering: an UPDATE of a stored row is refused by the append-only trigger, and a second package with the same id is refused at submission; the recompute itself is proven by the unit test over a mutated fake store;
   - a conflicting second attestation → refused.
4. **Concurrency:**
   - a **two-connection race** for the lock;
   - two packages carrying the same number executed concurrently → exactly one E; the other row ends `changed-since-attestation` or `held`.
5. **Recovery:**
   - Identity unavailable → the rows wait → a re-run completes them;
   - a **simulated crash** (a run left `running` without its lock) → the next run marks it `interrupted` and completes with no duplicates;
   - a **retry on a later day** after an append → `recorded`.
6. **Isolation:** organisation B is untouched.
7. **Personal data:** no name or e-mail in logs, exceptions, the report output or the evidence files (synthetic only).

**Planted faults (each RED, reverted, with evidence):**
- **Integrity:** skip the fp recompute; accept a V of another P; iterate all rows; ignore a GB-4 conflict.
- **Retry and intents:** a new `today()` per retry (fingerprint drift); `idempotency_key_conflict` mapped to a row refusal; step b keyed on the outcome name instead of R = null; `member-number-held-by-another-record` unmapped; random S-4 ids; a waiting row counted as recorded.
- **Run lifecycle:** a guard that is never released (a permanent block).
- **JCS:** Jcs over associative arrays; `JSON_UNESCAPED_LINE_TERMINATORS` missing.
- **Transactions:** a step wrapped in a transaction.
- **Data:** a contact written on an existing record.
- **Boundary:** an Organisation Domain import of a Membership type; a second consumer of the recorder; the executor naming Identity.

**Regression:** Organisation, Governance, Identity, Platform and Membership, unit and PostgreSQL (including the Organisation directory, run explicitly); Architecture (main tree: PBDIGIT-358's 4); the full suite's 15 pre-existing failures (PBDIGIT-432) compared test by test.

## 9. Decisions for the Principal (options, evidence, recommendation; none decided here)
| # | Question | Options | Recommendation |
|---|---|---|---|
| **Q-S5-5** | the register contract (§5.0–§5.1), version `organisation-import/v1`; a blank name | (a) as specified; (b) more fields; (c) per-package columns | **(a)**, with a blank name = absent |
| **Q-S5-6** (re-posed, S5P-1) | the recording date | (a) once per run (**does not survive S5P-1**); (b) per row on every run (does not survive either); (c) caller-supplied ≤ today; **(d) today at the row's first S-4 attempt, frozen in the intent until S-4 answers** | **(d)** |
| **Q-S5-7** | RFC 8785 implementation | (a) in-house, typed tree, restricted subset, vectors (§6.3); (b) a third-party package (supply-chain review) | **(a)**, conditional on the §6.3 vectors; otherwise back to you |
| **Q-S5-8** | an invalid contact | (a) the row is Refused (invalid shape); (b) imported without a contact and reported | **(a)** (traceable to D-388; both are traceable — a business choice) |
| **Q-S5-9** (re-argued, S5P-7) | a number already held by a record not created from this (P, row) | (a) reuse when exactly one record holds it (contradicts D-392 (9)); **(b) Held, resolved under D-414 (ii)** | **(b)** |
| **Q-S5-10** (new, S5P-8) | several attestations of one package | (a) refuse the run unless every attestation of P agrees on (fp(P), V, fp(V), referenceDate, version); keys and guard per (O, P); (b) allow several snapshots, with keys per (O, P, V) (more keys, larger scope) | **(a)** |
| **Q-S5-11** (new) | `termEnd ≤ startDate` | (a) **Held** (contradictory values, D-388; resolved by a new package, D-414 (i)); (b) Refused (invalid shape) | **(a)** |
| **Q-S5-12** (new) | the reference date after the organisation's today at execution | (a) **the run is refused, retryable**: a register declared true "as of" a future day cannot yet be recorded (D-205 (1), D-441 (3)); (b) execute and let S-4 refuse per row | **(a)** |
| **Q-S5-13** (new, S5P-9) | the Membership published list | **(i) minimal, without `RefusalReason`** (string values pinned by a test; `AttestedCitation` disclosed as a Domain value); (ii) the full list with `RefusalReason` as a disclosed exception to the baseline; (iii) a new narrow S-4 outcome type published by Membership (a Membership change: its own act) | **(i)** |

**Disclosures attached to the decisions (Rev 2 validation):**
- **Q-S5-9 (b) (S5V-9):** a complete corrected package would Hold every row imported earlier from another package. Until correspondence resolution (D-414 (ii)) exists, corrections should come as **supplemental** packages. S-5's validation never yields "Already recorded"; only S-4 does, for rows within the same package. The story is updated to say so.
- **Q-S5-10 (a):** a later attestation of P that disagrees blocks P's waiting rows for good, until a new package is attested.
- **Q-S5-12 (S5V-10):** (a) is a **business choice**. D-441 (3) bounds the recording date and is met by (b) too. Under (b), `effective_date_after_decision_date` becomes reachable and must become a row outcome (waiting until a later day) rather than an integrity failure.
- **Q-S5-7:** (a) is supported once the vector contradiction is fixed, which is done in §6.3.
- **D-455 scope:** light confirmation of the scope readings in §3.

**Not asked (decided):** scope (D-455); add-only (D-388); the chain (D-392); fingerprints owned by Organisation (D-398); one cited part and conflicts refused (D-397, D-403); S-4 decides already-recorded vs held (D-440 (1)); held resolution deferred (D-455); invalid or missing number → Held (D-414 (i), D-446).

## 10. Intended paths (classified R2)
**Organisation (`app/Contexts/Organisation/…`):**

| Layer | Files | Tier |
|---|---|---|
| `Domain/Import/` | `RegisterPackage`, `PackageRow`, `ValidationSnapshot`, `RowOutcome`, `ImportRun`, `RunState`, `RowIntent`, `RowExecution`, value objects | R2 |
| `Application/Import/` | `SubmitRegisterPackage(+Handler)`, `ExecuteAttestedImport(+Handler)`, `ImportReport`, `Ports/{AttestationReads, AttestedMembershipRecorder, PackageFingerprint, ImportStore, ImportLock}` | R2 |
| `Infrastructure/Import/` | `Jcs` (+ node classes), `JcsPackageFingerprint`, `PostgresImportStore`, `RoutedImportStore`, `PostgresSessionImportLock`, `GovernanceAttestationReads`, `MembershipAttestedMembershipRecorder` | R1 |
| `Infrastructure/Database/OrganisationMigrations/` | `2026_11_30_500300_create_organisation_import.php` | R1 (development and test only) |
| `Infrastructure/` | `OrganisationServiceProvider.php` | R1 |

**Tests:**

| Files | Tier |
|---|---|
| `tests/Architecture/`: `baselines/published-language.json`, `MembershipAttestedRecordingCallerTest.php`, `OrganisationPersonRecordCallerTest.php`, new `OrganisationImportCallerTest.php`, `OrganisationImportBoundaryTest.php` | R2 |
| unit and feature tests under `tests/Unit/Contexts/Organisation/Import/` and `tests/Feature/Contexts/Organisation/Import/` | R0 |

**No Membership, Governance or Identity production file.** No R3 path. A path outside this list is a stop condition.

## 11. Stop conditions
- A Membership, Governance or Identity production change becomes necessary beyond the published-language listing.
- The write-ahead intent cannot keep S-4's fingerprint identical across runs.
- The restricted RFC 8785 subset cannot meet its §6.3 vectors.
- The session-level advisory lock cannot be held on the routed connection outside a transaction.
- The harness cannot positively confirm isolation, or the end-to-end test would only skip.
- A business rule is needed that §5 and §9 do not trace.

## 11a. Principal caveats carried into implementation and its review (D-457; the Principal DDD Architect's review, given in the session)
- **A. Lock and session premise — proven, not documented.** The isolated PostgreSQL test must demonstrate:
  - the session-level advisory lock is held on the same routed connection for the whole run;
  - the lock-loss check and the compare-and-set transitions work.

  **If the premise cannot be demonstrated, stop** (§11).
- **B. JCS is high-risk.**
  - The vectors are executable and reproducible.
  - The typed tree removes PHP array/object ambiguity.
  - Fingerprints are identical at submission and execution.
  - A failing vector is a stop condition.
  - Never claim unrestricted RFC 8785.
- **C. Disagreeing attestations block the package by design** (Q-S5-10 (a)). This is not to be worked around; the correction workflow stays outside S-5.
- **D. The Membership boundary.** The adapter translates Membership outcomes into Organisation-owned meanings. `AttestedCitation`'s crossing is minimal, documented and guarded by a tripwire.
- **E. Synthetic data only — a hard boundary.** No real register data before the retention and erasure decision; the implementation must not weaken this.

## 12. Risks
| Risk | Control |
|---|---|
| a row outside the attested set is executed | the Importable ids of V only; recompute; attestation equality; faults |
| a retry gives a false refusal or a duplicate | the write-ahead intent; deterministic ids; crash-window and later-day tests |
| a permanently blocked package | a session lock; `interrupted`; the stale-run test |
| several snapshots of one P | Q-S5-10; keys and guard per (O, P) |
| fingerprints never match the attestation | the typed-tree JCS; vectors; the golden fp; the same function at submission and execution |
| coupling to Membership internals | Q-S5-13 (i); string values pinned |
| personal data kept permanently | synthetic only; the premise for the retention and erasure decision |
| scope creep (scheduler, resumption UI) | D-455; S5P-18 statement; stop conditions |

## 13. Implementation sequence (after approval)
1. JCS typed tree + vectors → fingerprints → UUIDv5 contract.
2. Domain: P, V, §5 rules, run states, intents.
3. Submission + store + migration + lock.
4. Attestation reads and pre-checks (listings).
5. Execution: steps a–d with the mapping tables; the cumulative report.
6. Tripwires and guards.
7. PostgreSQL end to end, including the races and recovery.
8. Planted faults, regression, guide, evidence.
9. Independent implementation review → the Principal's acceptance.

## 14. Self-review (Session A, not independent)
- **Rev 2 addresses every finding of the review** (revision history).
- **Weak points for the next validation:**
  - the advisory-lock key derivation (a 64-bit hash of (O, P)) has a theoretical collision, which can only refuse a run, never execute a wrong one;
  - the mapping tables are long, and their completeness rests on the pinned-case tests;
  - `AttestedCitation` crossing as a Domain value is a disclosed exception;
  - the tamper test in PostgreSQL relies on the append-only trigger plus the unit recompute test, because the trigger prevents in-place tampering by design.

## 15. Task checklist and next actions
- [x] Inventory (`84ea54751`); scope (D-455); story PBDIGIT-433
- [x] Plan Rev 1 (`b76feb005`); independent review: REJECT as written (`c78cc77fd`)
- [x] Plan Rev 2 (this)
- [x] Independent validation of Rev 2: APPROVE WITH CHANGES (0 BLOCKER, 1 MAJOR, 9 MINOR, 3 OBSERVATION)
- [x] Plan Rev 2.1 (this): every mandatory correction applied; per the validation, a diff check against its list suffices, not a further full review
- [x] The Principal decided Q-S5-5 … Q-S5-13 as recommended and approved Rev 2.1 → **D-457**; implementation authorised
- [ ] Implementation test-first in `../nrna1-s5` → evidence → guide → independent review → acceptance → merge → main-tree verification
  - [x] Step 1 (D-458) · Step 2 (D-459) · Steps 3.0 to 3.2 (3.2 accepted, D-460)
  - [x] **Step 3.3, authorised (D-460):** the session run lock and the minimum run lifecycle. **Closed (D-464)** after follow-ups D-461 to D-463.
    - The ownership proof is the first statement inside each protected write's own transaction: Laravel does not reconnect inside a transaction, while `BEGIN` may.
    - **Domain:** `RunState` and its transitions.
    - **Infrastructure:**
      - a NEW migration `2026_11_30_500400_create_organisation_import_runs.php` (D-460 (a); a disclosed deviation from §10's one-file list);
      - CAS transitions;
      - the SQLSTATE classifier (F4).
    - **Not recorded:** an attempt without the lock (D-460 (b)).
    - **Deferred to Step 4:** importer and citation (D-460 (c)).
  - [x] Step 3.4 (holdings; plan `20261201-2042-…`, D-465): **closed (D-467)**
  - [x] **Step 3.5 (Step 3 close-out), authorised (D-468):** done `b925d53c8` (evidence 16); **Step 3 accepted as a whole (D-469)**
  - [ ] Steps 4 to 9: gated

**Traceability:** D-75, D-205, D-345, D-354, D-376, D-387, D-388, D-389, D-390, D-392, D-397, D-398, D-403, D-405, D-406, D-408, D-412, D-413, D-414, D-439, D-440, D-441, D-442, D-443, D-446, D-452, D-454, D-455 · PBDIGIT-433 · MP:59 · technical contract TC-1 … TC-5, TC-9 · inventory and independent review 2026-11-30.
