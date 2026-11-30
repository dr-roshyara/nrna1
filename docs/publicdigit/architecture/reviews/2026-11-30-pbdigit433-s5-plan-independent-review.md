# PBDIGIT-433 / S-5 tactical design plan (CANDIDATE Rev 1): independent review

| | |
|---|---|
| **Reviewer** | Independent agent session (not Session A); Principal-level DDD architecture review |
| **Mode** | Read-only. The only file written is this report. |
| **Date** | 2026-11-30 |
| **Plan reviewed** | `docs/plans/20261130-1430-s5-thin-organisation-import-coordinator-tactical-design-plan.md` at commit `b76feb005` |
| **Also reviewed** | inventory `docs/publicdigit/architecture/reviews/2026-11-30-s5-canonical-discovery-inventory.md`; story `docs/publicdigit/backlog/PBDIGIT-433-s5-thin-organisation-import-coordinator.md` |
| **Authority of this report** | Evidence and recommendation only. It decides nothing and accepts nothing (EP-02, R-34). |

---

## 1. Scope

The review checks the plan against the repository code and the decision register. It does not use Session A's self-review (§14) or its summaries. It covers strategic ownership, context boundaries, hexagonal dependency direction, published language, D-455 scope, D-442 sequencing, integrity, authority, retry and idempotency, concurrency, failure handling, isolation, personal data, feasibility and tests. It investigates mandatory findings F-1 to F-9 and the additional points the commission lists.

EKS briefings: the Organisation-path briefing (`d3463541…`) was **refused** (UNRESOLVED_PATH) and is treated as a refusal, not as evidence. The Membership briefing (`6aec3cbf…`) is **not authoritative**. Every contract below was checked in code.

## 2. Sources and commands

**Decisions** (from `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md`, via `grep -n "^| D-nnn |"`): D-75 (:670), D-345 (:2206), D-354 (:2245), D-376 (:2352), D-387 … D-390 (:2407–2410), D-392 (:2424), D-397 (:2458), D-398 (:2459), D-401 (:2476), D-403 (:2490), D-405 (:2492), D-406 (:2493), D-408 (:2495), D-412 (:2530), D-413 (:2531), D-414 (:2532), D-439 (:2728), D-440 (:2734), D-441 (:2740), D-442 (:2746), D-443 (:2752), D-444 (:2758), D-446 (:2770), D-447 (:2776), D-448 (:2782), D-452 (:2806), D-454 (:2818), D-455 (:2824).

**Contracts:** the technical contract `docs/publicdigit/architecture/reviews/2026-11-26-first-working-journey-technical-contract.md` (TC-1 … TC-5, TC-9); master plan `docs/plans/20261126-2036-first-working-journey-minimal-execution-plan.md:59`; hexagonal baseline `docs/publicdigit/architecture/publicdigit-hexagonal-ddd-baseline.md` §4.

**Code read:**
- Organisation S-3: `app/Contexts/Organisation/Application/People/{RecordPerson,RecordPersonHandler,IssuePersonReference,IssuePersonReferenceHandler,ReferenceCompletion,PersonCommandOutcome,PersonCommandResult,PersonRecordConflictKind,SetContactEmailHandler}.php` and `Ports/{PersonRecordRepository,PersonReferences}.php`.
- Organisation Domain value objects: `Domain/People/{MemberNumber,ContactEmail,PersonName,ImportOrigin,RecordingKey,ContactSource}.php`, `Domain/Calendar/CalendarDate.php`.
- Organisation Infrastructure: `Infrastructure/People/IdentityPersonReferences.php`; `Application/Published/OrganisationCalendarQuery.php`, `RootUnitIdentity.php`.
- Membership S-4: `app/Contexts/Membership/Application/Organisational/{RecordAttestedMembership,RecordAttestedMembershipHandler,DecideAndAppend,CommandOutcome,ApplicationRefusal,IdempotencyKey}.php`, `Domain/Organisational/{AttestedCitation,RefusalReason,TimePoint,Member}.php`, `Ports/StorableValidTime.php`, `Infrastructure/Adapters/Governance/GovernanceAttestedMembershipAuthority.php`, `Infrastructure/Providers/MembershipServiceProvider.php:136-145`, migration `…/OrganisationMigrations/2026_11_14_300100_create_org_membership_ledger.php`.
- Governance: `app/Contexts/Governance/Application/Organisational/{RegisterAttestationLookup,RegisterPackageAttestations,AttestedMembershipAuthorityCheck}.php`, `PublishedLanguage/{RegisterAttestationAnswer,RegisterAttestationOutcome,PackageAttestation,PackageAttestationsAnswer,PackageAttestationsOutcome,GovernanceDays}.php`, `Domain/Organisational/RegisterAttestation.php`.
- Tests and configuration: `tests/Architecture/{ArchitectureRatchetTest,MembershipAttestedRecordingCallerTest,OrganisationPersonRecordCallerTest,GovernanceDayConversionGuardTest}.php`, `tests/Architecture/baselines/published-language.json`, `composer.json`.

**PHP behaviour probes** (`php -r`, PHP 8.5.11, outside the repository): `json_decode(..., true)` key casting, list detection, `{}` against `[]`, `json_encode` flag effects on U+2028, control characters and invalid UTF-8, and `ksort` ordering. Results are in §5.6.

No test, migration, database command or git state change was run.

## 3. Executive summary

The **strategic design is sound**:
- Organisation owns the package, snapshot, run and report;
- Membership, Identity and Governance are reached only through their application services or published reads;
- no ownership or context-map change is introduced;
- the order follows D-442 (GB-4 D-444, S-3 D-448 and S-6e D-454 are accepted).

The scope matches D-455.

**The tactical retry and lifecycle design is not yet correct.** Two defects are blocking:
1. **S5P-1:** S-4's idempotency fingerprint covers `recordingDate`, `importer` and `note` (`RecordAttestedMembership.php:38-45`). The plan takes a **new `today()` on every retry run** (§6.4). After a crash between S-4's append and the row-record write, a retry on a later day therefore receives `idempotency_key_conflict` (`DecideAndAppend.php:139-149`). The plan maps that to a **final `refused`**, so the row is reported as refused although its membership was recorded. Deterministic ids alone do not keep the fingerprint stable; this triggers the plan's own stop condition 2.
2. **S5P-2:** the run has no defined lifecycle. "One unfinished run per (P, V)" by a partial unique index, with no crash recovery, means a run that dies leaves (P, V) **blocked for ever**. "Unfinished" is also undefined for a run that ends with waiting rows.

There are eight further MAJOR findings:
- the S-3 and S-4 outcome mapping is incomplete (S5P-3, S5P-4);
- an invalid member number is classified **Refused**, against D-414 (i), TC-2 and D-446 (S5P-5);
- the validation contract has gaps (S5P-6);
- the member-number reuse rule is untestable or weaker than D-392 (9) (S5P-7);
- the idempotency keys collide across two snapshots of one package (S5P-8);
- the proposed Membership published-language listing exposes Domain internals (S5P-9);
- the JCS input model is unspecified, with real PHP pitfalls (S5P-10).

**Verdict: REJECT Rev 1 as written; revise to Rev 2 and re-review.** The strategic direction is endorsed. Every correction is a plan change, not a redesign.

## 4. Architecture assessment

| Area | Assessment | Evidence |
|---|---|---|
| Strategic ownership | **Sound.** Organisation owns the import process, person records and contacts. Membership owns the facts, Identity owns R and Governance owns the attestation. | D-389 (:2409), D-392 (5)(6), D-398 TD-1 |
| Context map | **No change.** TC-9 #1 and #3; Identity is reached through S-3's existing adapter. | TC-9 (technical contract :184-194) |
| Hexagonal direction | **Sound in intent.** The ports live in Organisation Application and the adapters in Organisation Infrastructure. **The gap:** the Membership-day conversion (it needs Governance `GovernanceDays`) has no stated location and must be in Infrastructure (S5P-13). | D-376; `GovernanceAttestedMembershipAuthority.php:63-66` (the precedent) |
| Published language | **Over-broad.** The plan lists Membership Domain types (`AttestedCitation`, `RefusalReason`) and the refusal enums (S5P-9). | baseline §4 ("internal domain … enum: never"); `published-language.json` |
| D-455 scope | **Respected:** in-process, test-proven, held rows reported, RFC 8785, contacts. The per-row execution records and run state are TC-4 minimal and acceptable, provided they stay re-run-only (S5P-18). | D-455 (:2824) |
| D-442 sequencing | **Respected.** Step 4; prerequisites accepted (D-444, D-448, D-454). | D-442 (:2746) |
| Integrity (P/V) | **Sound in principle:** recompute, attestation equality, the Importable set only, add-only. **Gaps:** multiple snapshots (S5P-8); the C-1 and GB-4 `unknown` and `none` cases (S5P-14). | D-387, D-397, D-403, D-443 Q-G2 |
| Idempotency and retry | **Defective** (S5P-1, S5P-3, S5P-8). | `RecordAttestedMembership.php:38-45`; `DecideAndAppend.php:59-62,139-149`; `RecordPersonHandler.php:60-64` |
| Concurrency and lifecycle | **Defective** (S5P-2, S5P-8). | plan §6.2 (line 142) |
| Isolation | **Adequate in intent** (organisation B test; routed stores; `NotTheRoutedOrganisation` propagates). | `OrganisationCalendarQuery.php:27`; D-452 D-S2 |
| Personal data | **Disclosure needed:** the append-only P store keeps names and e-mails permanently (S5P-15). | D-446 Q-S3-7a/7b |

## 5. Analysis of F-1 … F-9

### 5.1 F-1: run lifecycle and concurrency
**What the plan says:**
- `ImportRun` has a status;
- one unfinished run per (P, V) is guarded by a partial unique index, and a second run is refused (`run-in-progress`) (§6.2, line 142);
- a re-run "re-executes every row not in a final outcome" (line 152).

**What is missing:**
1. **No state machine.** The status values are never enumerated: is it running, completed, completed-with-waiting, refused or failed? It is not stated whether a run that ends with waiting rows is "unfinished". If it is, no re-run can ever start. If it is not, the guard does not protect the waiting rows.
2. **No crash recovery.** A PHP process that dies mid-run leaves its row "unfinished" in a durable index. Every later run is refused `run-in-progress`, and (P, V) is **permanently blocked**. Nothing in D-455 or the plan closes or takes over a stale run.
3. **`run-failed`** (§6.2, line 156) is written only when the error is caught. A fatal error, an OOM or a killed worker never writes it.

**Required correction:**
- Define the states and transitions:
  - `running` → `completed` (every Importable row final);
  - `running` → `completed-with-waiting` (some waiting, re-run allowed);
  - `running` → `failed`;
  - and a pre-check `refused` that executes nothing.
- Define the guard so that it cannot outlive its process:
  - **(i)** a PostgreSQL **session-level** advisory lock on (O, P), keyed with `pg_try_advisory_lock` on the routed connection. It is released when the connection ends, it is not a transaction, so Governance's "no open transaction" rule (`RegisterAttestationLookup.php:19`; `AttestedMembershipAuthorityCheck.php:46`) still holds. The persisted status then becomes history, not the guard;
  - or **(ii)** a lease with an expiry and an explicit takeover rule that marks the stale run `abandoned`.
- Re-running is then always "read every row's latest record across runs, execute the non-final rows".
- **Test:** a run killed after row k (simulated by leaving the run row in `running` without the lock) is recoverable, and the recovery creates no duplicate.

### 5.2 F-2: crash windows between cross-context side effects
There are four places where a side effect in another component can commit while S-5's own row record is never written. Each was checked against the code:

| Window | What persists | How recovery finds it | Plan coverage |
|---|---|---|---|
| (a) after S-3's commit, before the row record | the person record with the recording key `import:P/row` and origin (P, row) | `RecordPersonHandler.php:60-64`: a replay gives **`AlreadyRecorded`** with the stored record, **whose R may be null** | **Wrong trigger.** The plan calls `IssuePersonReference` only on `recorded-reference-pending` (§6.2 step b). On a replay the outcome is `already-recorded`, with `personRef` null (`PersonCommandResult.php:21-24`). Step b must test "R is null", not the outcome name. |
| (b) Identity issued R, the R store failed | Identity's (O, E) → R, idempotent | `ReferenceCompletion.php:47-80`; `IssuePersonReferenceHandler` | Covered by S-3; the row waits. `ConcurrentChange` and `NoSuchRecord` are unmapped (S5P-3). |
| (c) S-4 appended, before the row record | the S-4 fact and key row, committed together (`DecideAndAppend.php:85-87`) | resending the **identical** command → `AlreadyApplied` → appended | **Broken.** The resent command is not identical (new `recordingDate`, possibly a new `importer`) → `IdempotencyKeyConflict` (S5P-1). |
| (d) the row-record write itself fails | nothing in Organisation; the side effects above may exist | as (a) to (c) | **Unsafe.** "The row waits, recorded, the run continues" (line 149) assumes the record can be written. An own-store failure must stop the run (`failed`/`interrupted`); recovery then rests on S-3 and S-4 idempotency. |

**Atomicity assumption:** the plan assumes no cross-context atomicity (D-389), which is correct. It does, however, implicitly assume that the "S-4 call plus row record" pair is replayable with a *recomputed* command. It is not: replay requires the **same** command. The fix is a **write-ahead intent**. Before the first S-4 call for a row, persist every fingerprinted field of the S-4 command: tenantId, personRef, memberIdIfNew, factId, effectiveAt, recordingDate, initialTermUntil, initialTermUnlimited, the citation, importer and note. Every retry, in any run and on any day, resends exactly that stored command.

### 5.3 F-3: the Identity boundary
**Verified:**
- `IssuePersonReference(+Handler)` is an **existing S-3 Organisation application command** (`Application/People/IssuePersonReference.php`, `IssuePersonReferenceHandler.php:20-47`).
- It reaches Identity only through Organisation's own port `PersonReferences` (`Ports/PersonReferences.php`), which the Infrastructure adapter `IdentityPersonReferences` implements by calling Identity's `IssueReference::issue` (`Infrastructure/People/IdentityPersonReferences.php`).
- This is the D-446 Q-S3-5 (a) arrangement.

The plan routes step b through this command (§6.2) and so **does not bypass** S-3's adapter. **Residual risk:** nothing stops the S-5 executor from naming `PersonReferences` or `IssueReference` directly. Add that to the import boundary guard (S5P-16).

### 5.4 F-4: the validation contract
Each §5.1 row, checked against the records:

| Plan rule | Finding | Classification |
|---|---|---|
| Row 1: "invalid member number → **Refused**" | **Contradicts D-414 (i)** ("a missing or invalid member number" is a *data problem* of a **Held** row), TC-2 (:85, "missing or unusable → **Held**; not refused") and D-446 Q-S3-1 ("empty or out-of-shape = 'missing or invalid' (D-414 (i))"). The specific, later decision governs D-388's general "invalid shape". | **Required correction** (S5P-5) |
| Order of rule 1 against rule 4 | Because rule 1 runs first, `""` is caught as an invalid shape (`MemberNumber.php` regex `{1,64}`) before rule 4 can say "missing → Held". Under the correction, `null`, `""` and out-of-shape values all lead to Held (`no-member-number` / `invalid-member-number`). | Required correction |
| Rule 3: duplicates | It does not say that `null` or invalid numbers are **not** duplicates of each other. | Required correction (a clarification) |
| Row id invalid or duplicated | A row without a valid, unique id cannot carry an outcome in V. This must be a **package-level** refusal at submission, not a row outcome. | Required correction |
| Unknown or missing keys, wrong JSON types | They must be refused at package level by a **closed schema**; otherwise fp(P) covers fields no rule reads. | Required correction |
| "dates not ISO" | It must mean ISO shape **and** a real calendar date. Use Organisation's own `Domain/Calendar/CalendarDate` (it validates); Domain may not use Governance `GovernanceDays` (D-376). | Required correction (a clarification) |
| Missing start | D-345 → Refused, with the reason "start date unavailable"; the plan should use that reason literally. | Traced (D-345) |
| Rule 2: start after the reference date → Refused | It moves S-4's T-3 refusal (D-439) into V. This is acceptable, and it is the plan's derivation, not a recorded rule. | Principal confirmation (light; part of Q-S5-5) |
| Start after the organisation's today | It is not validated. S-4 refuses it (`EffectiveDateAfterDecisionDate`, handler :55). Because start ≤ referenceDate, a **run precondition "referenceDate ≤ today"** removes the case. Neither the precondition nor its outcome (run refused or waiting) is traced. | **Principal decision** (S5P-6) |
| `termEnd ≤ startDate` | It is not validated. S-4 refuses it as `invalid_initial_term` (`RefusalReason.php:16`). Is it Refused (invalid shape) or Held ("contradictory values", D-388; D-414 (i))? Not traced. | **Principal decision** |
| `termEnd` invalid | Invalid shape → Refused. | Traced (D-388) |
| `termEnd = null` | "No term recorded" → Importable, projected lapsed; S-4 accepts `initialTermUntil = null` (`RecordAttestedMembership.php:14`). | Traced (D-388, D-390) |
| `termEnd` before the reference date (a lapsed term) | It is not discussed; it imports a historical, already-lapsed membership. | Deferred rule, to be stated (not invented) |
| Package `referenceDate` invalid | A package-level refusal; Governance would refuse to record it anyway (`RegisterAttestation.php:65-67`). | Required correction (a clarification) |
| Optional name; a whitespace-only name | `PersonName` refuses a blank name after trimming. Refusing a *membership* row over a display-only optional field is not traced. Option: treat it as absent, or Refuse. | **Principal decision** (minor; fold into Q-S5-5) |
| Contact | (a) Refuse or (b) import without a contact (Q-S5-8). Both are open to the Principal; neither is invented. | Principal decision (Q-S5-8) |
| V granularity | V's outcome for an Importable row: does it record "new E" or "reuse E (entry)"? On a re-run, a row's own record (import origin = (P, row)) must be recognised as *this row*, never as "reuse" or "changed since attestation". This is not specified. | Required correction |
| Validation version | The literal `organisation-import/v1` is fine. Governance accepts any printable ASCII (D-401). | Traced |

### 5.5 F-5: member-number reuse
**What the repository establishes:**
- Numbers are never removed or reassigned. `PersonRecordRepository.php:23-24,44`: "numbers are never removed, so 'ever held by another record' is the same as 'held by another record now' — `findByMemberNumber` answers both".
- A record gets at most one number, assigned once (D-446 Q-S3-10, D-447).

**Consequences:**
- **§5.1 row 5 is unreachable** on S-3 data (the plan concedes this, line 123), so the safeguard can never be exercised by a real test. Only a planted store state could reach it.
- **Rows 5 and 6 contradict each other as worded.** A record created by any *earlier* package has an import origin that is a different (package, row). Row 5 would then hold it, while row 6 would reuse it. Row 5's condition "cannot be established" has no definition.
- **Row 6 makes a syntactically valid number sufficient for correspondence.** This sits uneasily with D-392 (9) ("a syntactically valid number is not thereby reliable") and with the question TC-2 left open (:82, :93: "what other details, if any, must agree before reuse"). D-413 answered the reuse policy but **not** that question.
- D-447 (1) frames matching a row to the registrar's existing record as **S-5's correspondence decision under D-414 (ii)**, which is a registrar decision, not an automatic one.

**No existing authoritative contract establishes a "historical holder" or "unreliable correspondence" beyond `findByMemberNumber`.** Name and e-mail matching is rightly excluded (D-75, D-388, D-392 (10)).

**What the evidence supports for the thin slice:** **Q-S5-9 (b)**.
- A row whose number is held by a record **not created from this (P, row)** is **Held** (`correspondence-unverified`) and resolved later under D-414 (ii).
- Delete row 5.
- Keep "own record" recognition for re-runs.
- The synthetic pilot loses nothing: its only pre-existing record is `founding:registrar`, normally without a number.

### 5.6 F-6: the restricted RFC 8785
**Is in-house justified?** Yes, conditionally:
- the value domain is strings, objects, arrays and null, with ASCII member names from a closed schema;
- there is no JCS library (`composer.json`, checked);
- the one existing canonical serialiser is the Election replay's, which belongs to another context.

**PHP pitfalls verified with `php -r`:**
- `json_decode('{"0":"x"}', true)` gives a PHP **list**, and `json_encode` re-emits it as `["x"]`. An object is silently turned into an array.
- `json_decode('{}', true)` and `json_decode('[]', true)` are indistinguishable, and both encode as `[]`.
- Numeric-string keys become **int**: `{"1":…}` gives key `int(1)`. Default `ksort` orders `9 < 10 < "a"` numerically; `SORT_STRING` gives `"10" < "9"`, which is byte order and is correct only for ASCII.
- With `JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES`, U+2028 is still emitted as ` `. RFC 8785 requires the literal character, which needs `JSON_UNESCAPED_LINE_TERMINATORS`.
- Control characters come out as `\b \t \n \f \r` and lowercase `\u001f`, which is compatible. DEL (0x7F) stays literal, which is correct.
- Invalid UTF-8 throws only with `JSON_THROW_ON_ERROR`. `JSON_INVALID_UTF8_SUBSTITUTE` would silently replace it with U+FFFD, and must be forbidden.

**Further gaps:**
- V's `reason?` is optional. Key absence and `null` give different fingerprints, so one form must be fixed.
- The RFC itself carries only a few worked examples (the §3.2.3 sorting example and the string-escaping text). "The RFC's published test vectors for strings" overstates what exists.
- UTF-16 ordering matters only for non-ASCII member names. With a closed ASCII schema it reduces to byte order, but the implementation must then **refuse** any non-ASCII key rather than sort it wrongly.
- No Unicode normalisation is done. This is correct for RFC 8785, and should be stated.

**Required correction:**
1. Specify the canonical **input schema** for P and V: field names, which fields are always present and nullable, and the order of rows (array order = row order).
2. Make `Jcs` operate on a **typed tree** (object, array, string, null nodes), built from the Domain objects, **never** on decoded associative arrays.
3. Fix the exact flags.
4. Refuse numbers, booleans, invalid UTF-8 and non-ASCII keys.
5. Add vectors: the RFC §3.2.3 example, escaping of every control character, U+2028/2029, `/`, DEL, a supplementary-plane character, plus a committed **golden fp(P)/fp(V)** for the synthetic package.

### 5.7 F-7: deterministic UUIDv5 and S-4's fingerprint
`RecordAttestedMembership::fingerprint()` (`RecordAttestedMembership.php:38-45`) hashes **every field except `idempotencyKey`**:
- `tenantId`, `personRef`, `memberIdIfNew`, `factId`, `effectiveAt`;
- **`recordingDate`**;
- `initialTermUntil`, `initialTermUnlimited`;
- all seven `citation` fields, including `registerReferenceDate`;
- **`importer`**, **`note`**.

`DecideAndAppend::answerFromKey` (:139-149) returns `IdempotencyKeyConflict` for a stored key with a different fingerprint. A key is stored only when a fact is appended (:85-90), so refusals leave no key.

**Consequences:**
- Deterministic `memberIdIfNew` and `factId` are **necessary but not sufficient**.
- With §6.4's "a retry run takes a new today", any row whose S-4 append succeeded but whose outcome was not recorded (window (c)) gets `idempotency_key_conflict` on a retry on another day.
- The plan's sentence "Rows recorded in the earlier run keep their date (S-4's stored outcome)" holds **only** if S-5 knew they were recorded, which is exactly the case where no retry is needed.
- A different importer on the retry has the same effect.

**UUIDv5 specifics missing:**
- the namespace UUID (a fixed, versioned constant);
- separate labels for member id and fact id;
- the byte encoding of (O, P, row).

The package id is printable ASCII and may contain `/` or `:` (D-401). The row id excludes them, so a `P + "/" + row` encoding is unambiguous only because of the row regex. That should be stated, or a length-prefixed encoding used. `ramsey/uuid` is installed (`composer.json:23`), and `RootUnitIdentity.php:24` is a precedent for UUIDv5. Add golden vectors.

**Required correction:** use the write-ahead per-row S-4 command (§5.2), so that `recordingDate`, `importer` and `note` are frozen on the row's first attempt. Map `IdempotencyKeyConflict` to an **integrity failure (run `failed`)**, never to a row outcome. The recording date of a row is then "the organisation's today on the row's first S-4 attempt". It always stays ≤ today (D-441 (3)) and ≥ the effective date (D-205 (1)). Governance applies no upper bound on d (D-406 (5)).

### 5.8 F-8: published language
The plan proposes listing, for Membership:
- `RecordAttestedMembership`;
- "its handler entry";
- `AttestedCitation` (**Domain**);
- `CommandOutcome`;
- "the refusal enums": `ApplicationRefusal` and `RefusalReason` (**Domain**, about 45 cases covering every Membership guard).

For Governance it proposes `RegisterAttestationLookup`, `RegisterPackageAttestations` and their answer types.

**Assessment:**
- **Governance:** these are application read services and `PublishedLanguage` answer types. The precedent is `AttestedMembershipAuthorityCheck`, which is already listed. No Governance Domain type is involved (D-408). **Acceptable.**
- **Membership:** the baseline §4 says an "internal domain entity, aggregate, state enum" may **never** cross. `RefusalReason` is Membership's whole internal guard vocabulary, and listing it couples Organisation to every future guard. `AttestedCitation` is a Domain value object. It is closer to the "published contract DTO" category (there is precedent: `Membership\Domain\Member\MemberId` is listed), but it is still a Domain type.
- **What the adapter actually needs:**
  - to construct `RecordAttestedMembership` and `AttestedCitation`;
  - to call the handler;
  - to read `isAppended()`, `domainRefusal()->value`, `applicationRefusal()` and `authorityReason()`.
- **Options for the Principal:**
  - (i) list `RecordAttestedMembership`, `RecordAttestedMembershipHandler`, `AttestedCitation`, `CommandOutcome` and `ApplicationRefusal`, and read the domain refusal only through its **string value** in the adapter, without listing `RefusalReason`. This is minimal, but stringly typed; pin it with a test against the enum's values.
  - (ii) the plan's full list, with `RefusalReason` disclosed as an exception to baseline §4.
  - (iii) Membership publishes a narrow S-4 outcome type under its existing `Application/Organisational/PublishedLanguage/` namespace. That is a Membership production change, which the plan's stop condition 1 forbids, so it needs its own act.
- **Ratchet:** published-language entries are allow-list entries. They do not grow `BASELINE_CEILING` (219) unless an unlisted import is added. The plan should state the expected ratchet delta and the published-language.json delta explicitly.
- **Tripwires:**
  - The S-4 tripwire (`MembershipAttestedRecordingCallerTest.php:18-21`) should admit the adapter only (plus `OrganisationServiceProvider` if it names the handler).
  - The *containment purpose* of that tripwire ("recording date ≤ today") is enforced in the executor, not the adapter. So also add a tripwire that the Organisation port `AttestedMembershipRecorder` has **exactly one** consumer, the executor.

### 5.9 F-9: run status, outcomes and report
- **Final row outcomes** are listed: recorded, already-recorded, held, refused, changed-since-attestation. **Waiting outcomes** are listed: store-unavailable, reference-pending, authority-undetermined, infrastructure-failure. "Never count waiting as recorded" is good.
- **False success risks:**
  - (1) `idempotency_key_conflict` reported as `refused` (S5P-1);
  - (2) permanent authority answers (`basis-not-established`, `competence-undetermined`) reported as **waiting for ever**;
  - (3) date-dependent answers (`part-not-yet-in-effect`, `before-decision`, `effective_date_after_decision_date`) reported as **final refused**, although a later run may succeed (S5P-4);
  - (4) transient Membership refusals (`concurrent_modification`, `record_time_unavailable`) reported as final.
- **Report scope:** `ImportReport(run)` reports one run. After a re-run, a single run's report omits rows completed earlier. The report must present the **cumulative (P, V) state**: each row's latest outcome across runs, with the run that produced it. Per-run views are secondary.
- **Run status:** define it (§5.1). A run with waiting rows must never be reported as "completed".

## 6. Additional scrutiny

| Item | Finding |
|---|---|
| Package and snapshot immutability | Append-only via triggers, as `gov_recorded_once`, is sound. The tamper test ("a test-only insert of a second package") does not test recomputation. A test must change a stored row's bytes (with the trigger bypassed in a test-only path), or recompute through a fake store. (S5P-17) |
| Fingerprint recomputation | Sound: recomputed from storage, never taken from the caller (§6.1). The recomputed values are passed to S-4's citation, and C-2 compares them exactly (`AttestedMembershipAuthorityCheck.php:78-81`). |
| Attestation equality | C-1 returns `package`, `packageFingerprint`, `referenceDate` (an ISO `YYYY-MM-DD` string; Governance validates it as a real calendar date, `RegisterAttestation.php:15,67`), `snapshot`, `snapshotFingerprint`, `validationVersion`, `decisionDay` and `effectiveDay` (Governance ordinals) (`RegisterAttestationAnswer.php:21-41`). Comparing P's `referenceDate` string by exact equality is correct. C-2 does **not** compare the reference date (D-398, D-406 (7)), so S-5's check is the only one; it is a precondition (D-440 (2)). |
| C-1 outcomes | `Found`, `NotFound`, `Unknown` (`boundary-not-closed` is transient; `basis-not-established` fails closed). The plan handles only "missing/mismatching". Unknown/transient must give a refused but **retryable** run, not a final verdict. (S5P-14) |
| GB-4 outcomes | `none`, `consistent`, `conflicting`, `unknown` (`PackageAttestationsOutcome.php`). `consistent` **may contain different snapshots, snapshot fingerprints, reference dates and versions** (D-443 Q-G2; `PackageAttestationsAnswer.php:28-33`). The plan's "different fingerprints" is ambiguous on this point (S5P-8). `none` while C-1 says `Found` (two separate closes) is an inconsistency that must refuse. The cited part should appear in GB-4's list. |
| Conflicting-attestation refusal | Defence in depth exists: C-2 also refuses `conflicting-attestations` per row within its own close (D-443 Q-G1; `AttestedMembershipAuthorityCheck.php:83-92`). Map it to a final refusal **and** stop the run, since every later row would fail the same way. |
| Exactly one cited part | Implied but not stated: the (resolutionRef, partRef) pair must be an input of `ExecuteAttestedImport`, stored on the run, and the only part used. (S5P-14) |
| Changed since attestation | Sound in principle. Re-validation must recognise the row's *own* record (origin = (P, row)) as unchanged (S5P-6). S-3's `MemberNumberHeldByAnotherRecord` at step a (a concurrent package) must map to `changed-since-attestation` (S5P-3). |
| Importable-set restriction | Sound; covered by a planted fault. |
| Add-only | Sound. S-4 enforces it (`Member::attestedCorrespondence`, `Member.php:227-240`: the citation, start and term are compared, **not** the recording date). |
| S-3 contact semantics | `RecordPerson` sets the contact and its change marker `ContactSource::RecordPerson` (`ContactSource.php`). Q-S5-8 (a) is consistent with S-3. Note that under (a) a reused record never receives the row's contact, which partly departs from D-455 Q-S5-4 for reuse rows. With Q-S5-9 (b) the issue disappears. |
| S-4 authority and refusal mapping | It must be exhaustive over `ApplicationRefusal` (9 cases), the relevant `RefusalReason` cases, and C-2's 9 reasons (`AttestedMembershipAuthorityCheck.php:27-37`). (S5P-4) |
| Recording date | "Captured once per run" (§6.4) is superseded by "frozen per row at the first S-4 attempt" (S5P-1). The conversion is `GovernanceDays::dayOf(y,m,d) − GovernanceDays::dayOf(1970,1,1)` in **Organisation Infrastructure** (the adapter), mirroring `GovernanceAttestedMembershipAuthority.php:63-66`. It passes `GovernanceDayConversionGuardTest` (no literal 719162). The same conversion applies to `effectiveAt`, `initialTermUntil` and `registerReferenceDate`. Pre-1970 dates give negative Membership days, which Membership accepts (`StorableValidTime::FIRST = -719_162`). Add a round-trip test. (S5P-13) |
| Transactions | S-4 and the Governance reads refuse to run inside an open transaction (`RecordAttestedMembership.php:18`; `RegisterAttestationLookup.php:19`). S-5's own writes must be short and separate. Add a planted fault: wrapping a step in a transaction raises the `LogicException`, which propagates and makes the run `failed`. |
| Isolation | The organisation-B test is good. Add: the same package id in organisation B is independent, and a run routed to O never reads B's attestations. |
| No cross-context persistence | A boundary guard is planned; sound. |
| No production entry point | A tripwire is planned; sound (as D-452 Q-E4). |
| Key lengths | `RecordingKey` is ≤ 128 (`RecordingKey.php`); the package id per D-401 is ≤ 128; the row id is ≤ 64. So `"import:" + P + "/" + row` can exceed 128, and S-3 would answer `invalid-input`. The plan defines no package-id format. (S5P-12) |
| No scope expansion | Respected; see S5P-18 for the resumption boundary. |

## 7. Test assessment

**Matrix strengths:**
- JCS and fingerprint units;
- one test per §5.1 rule;
- planted faults for integrity, attestation conflict, re-validation, deterministic ids, waiting rows counted as recorded, contact on reuse, the run guard and `today()` per row;
- a PostgreSQL end-to-end test with organisation B;
- regression across contexts.

**Weaknesses:**
- **No crash-window tests.** The "retry" test is a clean failure (S-4 returns an error), not a crash after a committed side effect.
- **The retry test runs on the same day**, so it cannot detect S5P-1.
- The concurrency test is only a "guard" test. It has no stale-run recovery and no two-connection race.
- There is no exhaustive mapping test over the S-3, S-4 and C-2 outcome sets.
- The tamper test does not exercise recomputation.

**Tests to add (RED first):**
1. **Crash windows:** one test each for windows (a) to (d) of §5.2, using fault-injecting fakes that throw *after* the delegate commits. Each must recover to the correct final outcome with no duplicate E, R, Member or fact.
2. **Retry on a later day:** a clock fake moves `today()` forward between runs. A row whose S-4 append committed before the crash must end `recorded`, never `refused`. Repeat with a different importer.
3. **Run lifecycle:** a stale `running` run (process gone) does not block forever; recovery creates no second active run. A real two-connection PostgreSQL race for the guard. A run with waiting rows is `completed-with-waiting` and re-runnable.
4. **Exhaustive mappings:** pin the `PersonCommandOutcome`, `ApplicationRefusal` and `RefusalReason` cases reachable from S-4, and C-2's reason set. Adding a case must fail the test (as `DecideAndAppend`'s exhaustive match does).
5. **Authority preconditions:** today < the part's effective day or the decision day → the run is refused and retryable, not rows refused. referenceDate > today → the Principal's rule (S5P-6).
6. **Multiple snapshots:** two attested V for one P (GB-4 `consistent`) → the Principal's rule (S5P-8). There must be no `idempotency_key_conflict`.
7. **C-1 and GB-4 edge outcomes:** `unknown/boundary-not-closed` (retryable), `basis-not-established`, `none` with C-1 `Found`, the cited part missing from GB-4's list.
8. **JCS:** `{"0":…}` stays an object; `{}` against `[]`; U+2028/2029 literal; every control character; DEL; a supplementary-plane character; invalid UTF-8 refused; a non-ASCII key refused; the golden fp(P)/fp(V) of the synthetic package.
9. **UUIDv5:** golden vectors; member id ≠ fact id; no collisions across `/`-containing package ids.
10. **Day conversion:** round trip with S-4's adapter for 1969-12-31, 1970-01-01, 2000-02-29 and 2026-11-30.
11. **Own-record recognition:** a re-run after step a never reclassifies the row as reuse or changed-since-attestation.
12. **Concurrent packages:** two packages carrying the same number run concurrently; exactly one creates E, and the other ends `changed-since-attestation` or `held`.
13. **Personal data:** no name or e-mail appears in logs, the report, exceptions or evidence files (synthetic `.test` data only).

**Planted faults to add:**
- a new `today()` per retry (fingerprint drift);
- `IdempotencyKeyConflict` mapped to a row refusal;
- the guard without a release (a permanent block);
- step b keyed on the outcome name instead of R = null;
- `MemberNumberHeldByAnotherRecord` unmapped;
- the S-4 key without the snapshot (if Q-S5-10 allows several snapshots);
- `Jcs` over associative arrays;
- a missing `JSON_UNESCAPED_LINE_TERMINATORS`;
- a step wrapped in a transaction.

## 8. Findings register

| ID | Severity | Plan § | Evidence | What is wrong | Consequence | Required correction | Principal decision | Blocking |
|---|---|---|---|---|---|---|---|---|
| S5P-1 | **BLOCKER** | §6.2 step c; §6.4; §11 stop 2 | `RecordAttestedMembership.php:38-45` (fingerprint over every field except the key, including `recordingDate`, `importer`, `note`); `DecideAndAppend.php:59-62,85-90,139-149` | A retry run takes a new `today()`; a resent S-4 command after a committed append therefore conflicts. | A recorded membership is reported **refused** (a false outcome); the stop condition is triggered by design. | Write-ahead the per-row S-4 command (every fingerprinted field) before the first call, and resend it verbatim. Map `IdempotencyKeyConflict` to an integrity failure (run `failed`). Restate the recording date as "the organisation's today at the row's first attempt". | **Yes:** re-pose Q-S5-6 with this option | Yes |
| S5P-2 | **BLOCKER** | §6.2 (ImportRun, guard); §7 | plan lines 141-142, 152, 156; TC-4 (:116) | No run states, no crash recovery; a durable "unfinished" guard. | A crashed run blocks (P, V) for ever; "unfinished" is undefined with waiting rows. | A state machine; a guard that cannot outlive its process (a session advisory lock, or a lease with takeover); a cumulative (P, V) report; recovery tests. | No (technical) | Yes |
| S5P-3 | MAJOR | §6.2 steps a and b; §7 | `RecordPersonHandler.php:60-67,71-82`; `PersonCommandResult.php:21-24`; `IssuePersonReferenceHandler.php:40-46`; `PersonRecordRepository.php:50` | Step b is triggered by the outcome name, while a replay returns `already-recorded` with R null. `member-number-held-by-another-record`, `invalid-input`, `concurrent-change`, `no-such-record` and `PersonRecordIntegrityFailure` are unmapped. An own-store failure is "recorded". | Rows stuck without R; wrong outcomes; an impossible write. | Exhaustive mapping tables; step b when R = null; an own-store failure stops the run. | No | Yes |
| S5P-4 | MAJOR | §6.2 step c; §7 | `ApplicationRefusal.php` (ConcurrentModification, RecordTimeUnavailable, MemberNotFound, IdempotencyKeyConflict…); `AttestedMembershipAuthorityCheck.php:27-37` (transient and permanent reasons); `CommandOutcome::authorityReason()`; D-405 | "Other refusals → final refused" and "authority_undetermined → waits" ignore which answers are transient or permanent and which depend on the date. | Rows waiting for ever, or wrongly final. | Map exhaustively by (refusal, authority reason). Add run preconditions: today ≥ C-1's `decisionDay` and `effectiveDay` (converted); a conflict stops the run. | No | Yes |
| S5P-5 | MAJOR | §5.1 row 1 | D-414 (i) (:2532); TC-2 (:85); D-446 Q-S3-1 (:2770) | An invalid or empty member number is Refused. | Contradicts recorded decisions; the D-414 resolution path is lost. | Invalid, empty or missing number → **Held** (with distinct reasons). | No (decided); a confirmation is optional | Yes |
| S5P-6 | MAJOR | §5, §5.1 | §5.4 table; `RefusalReason.php:16` (invalid_initial_term); handler :55; `CalendarDate.php` | Package-level rules missing (row-id uniqueness, a closed schema, reference date); null duplicates; calendar validity; `termEnd ≤ start`; referenceDate > today; a blank optional name; V granularity; own-record recognition. | Ambiguous outcomes; S-4 refusals arriving after attestation; re-runs misclassified. | Add the clarifications. Put the untraced rules to the Principal: Q-S5-11 (`termEnd ≤ start`: Refused or Held), Q-S5-12 (referenceDate > today), the blank name under Q-S5-5. | **Yes** | Yes |
| S5P-7 | MAJOR | §5.1 rows 5-6; Q-S5-9 | `PersonRecordRepository.php:23-24,44`; D-392 (9) (:2424); D-413; D-447 (1); TC-2 (:82, :93) | Row 5 is unreachable and contradicts row 6. Row 6 makes a syntactic number sufficient. | An untestable safeguard; correspondence weaker than D-392 (9). | Recommend Q-S5-9 (b): hold every row whose number is held by a record not from this (P, row); delete row 5. | **Yes** (Q-S5-9) | Yes |
| S5P-8 | MAJOR | §6.1 step 4; §6.2 (keys, guard) | D-397 "downstream, not decided" (:2458); D-443 Q-G2 (:2752); `PackageAttestationsAnswer.php:28-33`; the key `import:<P>/<row>` | Several attested snapshots of one P are allowed by GB-4 (`consistent`). The S-3 and S-4 keys come from (P, row) only. The guard is per (P, V). "Different fingerprints" is ambiguous. | `idempotency_key_conflict`, or two executions of one P. | A new Principal decision **Q-S5-10**: what multiple snapshots, reference dates or versions of one P mean for S-5. Recommended: refuse unless every attestation of P agrees on (fp(P), V, fp(V), referenceDate, version), and guard per (O, P). | **Yes** (new Q-S5-10) | Yes |
| S5P-9 | MAJOR | §4.3; §6.6 | baseline §4 ("internal domain … enum: never"); `published-language.json`; `AttestedCitation.php`, `RefusalReason.php` (Domain) | The Membership listing exposes the Domain enum `RefusalReason` (about 45 guard cases) and the Domain value `AttestedCitation`. | Couples Organisation to Membership internals; erodes the ratchet. | State the minimal list and the ratchet delta. Choose option (i), (ii) or (iii) of §5.8. | **Yes** (new Q-S5-13) | Yes |
| S5P-10 | MAJOR | §6.3; Q-S5-7 | `php -r` probes (§5.6); D-398 TD-1 | No canonical input schema; PHP array pitfalls; flags; optional `reason?`; overstated RFC vectors. | Fingerprints that silently differ, or never verify against the attestation (D-398). | A typed tree, a closed ASCII schema, exact flags, refusals, vectors and a golden fp. Q-S5-7 (a) is then supported. | Q-S5-7 (a), conditional | Yes |
| S5P-11 | MINOR | §6.2 step c | `composer.json:23` (ramsey/uuid); `RootUnitIdentity.php:24`; D-401 | The UUIDv5 namespace, labels, encoding and version are unspecified. | Non-reproducible ids across implementations or revisions. | Specify them, and add golden vectors. | No | No |
| S5P-12 | MINOR | §5, §6.2 | `RecordingKey.php` (≤ 128); `ImportOrigin.php`; D-401 (P ≤ 128) | No package-id format; the recording key can exceed 128. | S-3 `invalid-input` at execution. | Constrain the P id (e.g. ≤ 56 characters), or derive the keys with fixed length. | No | No |
| S5P-13 | MINOR | §6.4 | `GovernanceAttestedMembershipAuthority.php:63-66`; D-376; `GovernanceDayConversionGuardTest` | The conversion has no stated location; "no new conversion is written" while new subtraction code is needed. | Risk of a Domain or Application import of Governance. | Place it in the Organisation Membership adapter; add a round-trip test; apply it to all four dates. | No | No |
| S5P-14 | MINOR | §6.1 steps 3-4; §7 | `RegisterAttestationOutcome.php`; `PackageAttestationsOutcome.php`; `RegisterAttestationLookup.php:36-45` | The C-1 and GB-4 `unknown` and `none` cases, the cited part's presence in GB-4's list, and the citation as an input are unspecified. | Silent or permanent failures. | Specify the mapping (transient → retryable run refusal) and the citation input stored on the run. | No | No |
| S5P-15 | MINOR | §6.1, §12 | D-446 Q-S3-7a/7b (:2770) | The append-only P store keeps names and e-mails permanently, after `SetContactEmail` has replaced them in the record. | Undermines "the old address is not kept"; erasure would break fp(P). | Disclose it; synthetic-only guard; record it as a premise of the retention and erasure decision before any real data. | Recorded, not new (Q-S3-7b) | No |
| S5P-16 | MINOR | §6.6, §8 | `MembershipAttestedRecordingCallerTest.php:18-21`; `OrganisationPersonRecordCallerTest.php:16-24`; `IdentityPersonReferences.php` | The containment moves from S-4's handler to Organisation's port. The S-5 executor could name `PersonReferences` or Identity directly. | Bypass paths around the guards. | Tripwires: one consumer of `AttestedMembershipRecorder`; the executor never names `PersonReferences`, `IssueReference` or Identity. | No | No |
| S5P-17 | MINOR | §8 | plan line 237; §7 above | The tamper test does not exercise recomputation; there are no crash-window, later-day, stale-run, mapping or JCS-pitfall tests. | Blockers S5P-1 and S5P-2 would pass the matrix. | Add the §7 tests and faults. | No | No |
| S5P-18 | OBSERVATION | §6.2; D-455 | D-455 "no further resumption machinery" (:2824); TC-4 | Per-row records and run state are on the edge of "resumption machinery". | Scope creep risk. | Keep it re-run-only: no scheduler or automatic retry; state this explicitly. | No | No |
| S5P-19 | OBSERVATION | §6.2 step b; §4 | `IssuePersonReferenceHandler.php`; `IdentityPersonReferences.php` (F-3) | Verified: S-5 reaches Identity only through S-3's existing command and adapter. | — | — | No | No |

**Counts:** BLOCKER 2 · MAJOR 8 · MINOR 7 · OBSERVATION 2.

## 9. Principal decisions

| Question | What the evidence supports |
|---|---|
| **Q-S5-5** (row contract, version) | (a) the six fields and `organisation-import/v1` are supported, **after** S5P-5 (invalid number → Held) and S5P-6 (package-level rules, a closed schema, calendar validity). A blank optional name is a sub-decision: treat it as absent (recommended, since the name is display-only) or Refuse. |
| **Q-S5-6** (recording date) | **Re-pose it.** Neither (a) "once per run" nor (b) "per row on every run" survives S5P-1. Supported option: **(d) the organisation's today at the row's first S-4 attempt, frozen in the write-ahead record and reused on every retry.** It satisfies D-441 (3) (≤ today), D-205 (1) and D-439 T-2. (c) caller-supplied stays not recommended. |
| **Q-S5-7** (RFC 8785) | (a) in-house is supported **conditionally** on S5P-10: a typed tree, a closed ASCII schema, exact flags, explicit refusals and golden vectors. (b) needs a supply-chain review and is not needed for this subset. |
| **Q-S5-8** (contacts) | (a) is consistent with S-3 (`RecordPerson` sets the contact; `SetContactEmail` alone updates it). Under Q-S5-9 (b) the reuse branch disappears, so the remaining choice is (a) Refuse an invalid contact or (b) import without a contact and report it. Both are traceable to D-388 and D-455; this is a business choice. |
| **Q-S5-9** (reuse reliability) | **(b) is supported:** hold every row whose number is held by a record not created from this (P, row), and resolve it later under D-414 (ii). (a)'s row 5 cannot be tested (S5P-7). |
| **New Q-S5-10** (multiple attestations of one P) | It is required by S5P-8. D-397 left it "downstream"; D-443 Q-G2 reports such differences without classifying them. Recommended: refuse the run unless every attestation of P agrees on all six attested fields; guard and key per (O, P). |
| **New Q-S5-11** (`termEnd ≤ startDate`) | Refused (invalid shape) or Held (contradictory values, D-388 and D-414 (i)). Untraced; required by S5P-6. |
| **New Q-S5-12** (referenceDate after the organisation's today at execution) | Recommended: the run is refused and retryable (the dates of a register declared true "as of" the future cannot yet be recorded, D-205 (1)). Untraced; required by S5P-6. |
| **New Q-S5-13** (the Membership published-language list) | Options (i), (ii) or (iii) of §5.8. Recommended: (i), the minimal list without `RefusalReason`, or (iii) as its own Membership act if the Principal prefers a typed contract. |

## 10. Verdict

**REJECT CANDIDATE Rev 1 as written; revise to Rev 2 and re-review.** The strategic DDD, the ownership, the context map, the D-455 scope and the D-442 order are endorsed. The integrity design (recomputation, attestation equality, the Importable set only) is endorsed in principle.

**Mandatory corrections (before approval):**
- S5P-1: the write-ahead frozen S-4 command; `IdempotencyKeyConflict` → integrity failure; Q-S5-6 re-posed.
- S5P-2: the run state machine; a crash-safe guard; recovery; the cumulative report.
- S5P-3 and S5P-4: exhaustive S-3, S-4 and C-2 outcome mappings; run-level authority and date preconditions; an own-store failure stops the run.
- S5P-5: an invalid or empty member number → Held.
- S5P-6: the package-level and validation clarifications; Q-S5-11 and Q-S5-12 put to the Principal.
- S5P-7: Q-S5-9 re-argued with row 5 removed; (b) recommended.
- S5P-8: Q-S5-10; keys and guard per (O, P).
- S5P-9: the minimal Membership listing and the ratchet delta; Q-S5-13.
- S5P-10: the JCS input schema, typed tree, flags, refusals and vectors.
- S5P-17: the §7 tests and planted faults that would have caught S5P-1 and S5P-2.

**Optional, or for Rev 2 hygiene:** S5P-11 to S5P-16 (UUIDv5 spec, key lengths, conversion placement, the C-1 and GB-4 edge mapping, personal-data disclosure, extra tripwires) and the S5P-18 statement.

## 11. Statement of non-modification

This review was read-only. The only file created is `docs/publicdigit/architecture/reviews/2026-11-30-pbdigit433-s5-plan-independent-review.md`. The plan, the inventory, the story, the decision register, code, tests, migrations, configuration and git state were not modified. No test or database command was run. `php -r` probes were run outside the repository and touched no project file. No `.env` or secret file was read.
