# Plan: S-5 — the thin Organisation import coordinator (tactical design)

**CANDIDATE Rev 1 — for independent review and the Principal's decisions. No code, no migration, no implementation authorised.**
**Story:** PBDIGIT-433 · **Scope:** D-455 (minimal; held rows reported only; in-process, test-proven; RFC 8785; contacts imported) · **Inventory:** `docs/publicdigit/architecture/reviews/2026-11-30-s5-canonical-discovery-inventory.md` (`84ea54751`) · **Order:** step 4 of D-442 · **Principal DDD Architect's review of the scope (given in the session, 2026-11-30):** "AGREE — proceed to tactical planning", with requirements on package and snapshot integrity, idempotency and partial execution, transaction boundaries, the recording date, the row contract and contact semantics; adopted in this plan (§3, §6–§9).

Engineering briefing: d3463541ebfa4735bd50358898faf99d (refused: UNRESOLVED_PATH; scope: --package docs/eks/architecture/brainstorming/20261127-2130-eks-s2-membership-pilot-package-draft.md --path app/Contexts/Organisation/Application/Import/ExecuteAttestedImportHandler.php --task "S-5 thin Organisation import coordinator")

Engineering briefing: 6aec3cbf413342af95eb4628e4e55a9c (delivered, 16 critical items, package NOT authoritative; scope: --package docs/eks/architecture/brainstorming/20261127-2130-eks-s2-membership-pilot-package-draft.md --path app/Contexts/Membership/Application/Organisational/RecordAttestedMembershipHandler.php --task "S-5: Organisation calls S-4 RecordAttestedMembership")

**How the briefings shape this plan.**
- **The Organisation path was refused.** No architectural answer is invented for it: every rule below cites a decision or file:line evidence, and every open point is a numbered decision (§9).
- **The Membership briefing** surfaces, among others, D-75 ("no linking or takeover by matching email or name") and D-101. Its authority is as its source states (conflict K-1 unresolved).
- **Neither is relied on alone.** Both are consistent with D-388 (no matching on names or contacts) and D-392 (the chain row → E → R → Membership), which this plan cites directly.

**Risk tier: R2 (EP-01 plan required)**, from `npm run engineering-path:classify` (2026-11-30). The paths are listed in §10.
- **R2:** Organisation Domain and Application under `Import/`; `published-language.json`; the S-3 and S-4 caller tripwires.
- **R1:** the Organisation migration, the adapters, the JCS implementation and the provider.
- **No R3 path.**
- **Why R2:** S-5 is the first slice that writes into Membership on behalf of an organisation. A wrong row executed would create a membership the competent organ did not attest.

## 1. Objective (business)
A party brings its existing member register. Its competent organ attests one exact package and its validation snapshot (D-387). S-5 turns the **Importable rows of that attested snapshot** into Organisation person records (with member number and contact) and attested memberships, **add-only** (D-388). It reports every row's outcome.

**What S-5 does not deliver (D-455):**
- No production entry point. It is proven end to end in a PostgreSQL test for the synthetic pilot, so outside tests no organisation is imported yet.
- No resolution of held rows. They are reported; their resolution under D-414 is a later slice.

## 2. Background (verified, 2026-11-30)
See inventory §2 for file:line evidence. In short:
- **Membership S-4 `RecordAttestedMembership`:**
  - add-only; refuses an open-ended term, a start after the recording date, and a start after the register reference date;
  - decides already-recorded vs held itself (D-440 (1));
  - asks Governance's C-2 authority for the cited part, with recomputed fingerprints, and refuses on conflicting attestations (GB-4);
  - idempotent on its key, whose fingerprint covers every field except the key.
- **Organisation S-3:**
  - `RecordPerson` is idempotent on the recording key and on the import origin (package, row);
  - it refuses a member number held by another record;
  - R is issued after commit, or the answer is `recorded-reference-pending`;
  - `SetContactEmail` replaces the contact in place;
  - `findByMemberNumber` and `findByImportOrigin` exist.
- **Governance:**
  - C-1 `RegisterAttestationLookup::find(O, resolutionRef, partRef)` answers the attested package id, package fingerprint, reference date (ISO), snapshot id, snapshot fingerprint, validation version, decision and effective days (`RegisterAttestationAnswer.php:23-40`);
  - GB-4 `RegisterPackageAttestations::list(O, package)` lists every attestation of a package (`PackageAttestation.php:15-25`);
  - neither is in published language yet (D-408).
- **Calendar:** `OrganisationCalendarQuery::today(O)` answers once the founding registrar has established the zone (S-6e, D-454).
- **Days:** Membership has no published civil-date → day conversion. Membership day 0 is 1970-01-01. Governance publishes `GovernanceDays::dayOf(y, m, d)`, and D-412 fixes Governance day = Membership day + the epoch offset. The S-4 adapter already derives that offset from `GovernanceDays::dayOf(1970, 1, 1)` (`GovernanceAttestedMembershipAuthority.php:60-66`).
- **No JCS library** is installed (`composer.json`, `vendor/`).

## 3. Scope
**In:**
- **Organisation Domain:**
  - `RegisterPackage` (immutable rows with stable row ids);
  - `ValidationSnapshot` (immutable, bound to one package and one validation version);
  - the row-outcome rules;
  - `ImportRun` and the per-row execution state.
- **Organisation Application:**
  - `SubmitRegisterPackage` (validate and store P and V);
  - `ExecuteAttestedImport` (verify the attestation, then execute the Importable rows);
  - the `ImportReport` read;
  - ports for Governance attestation reads, Membership recording and the canonical fingerprint.
- **Organisation Infrastructure:**
  - an RFC 8785 implementation restricted to the package and snapshot value types (§6.3);
  - the PostgreSQL store (one organisation-database migration);
  - adapters to Governance C-1/GB-4 and to Membership S-4;
  - bindings.
- **Guards:**
  - published-language listings (D-408);
  - S-3 and S-4 caller tripwires opened to exactly S-5's executor or adapter;
  - an S-5 caller tripwire (no production caller);
  - a boundary guard (no cross-context persistence).
- **Tests:** unit, PostgreSQL end to end (isolated harness), planted faults. Plus the guide and evidence.

**Out (D-455):**
- held-row resolution (D-414);
- a user-facing resumption workflow;
- an upload, page, command or job;
- S-2b; MEM-12; S-7; K-4;
- production.

## 4. Strategic DDD check
1. **Owner:** Organisation owns the package, snapshot, run and report (TC-1, TC-5; D-398 "Organisation owns the canonical serialisation"). Membership owns membership facts (D-392 (6)). Identity owns R. Governance owns the attestation.
2. **Other contexts affected, all through published ports, in-process (TC-9):**
   - Governance: C-1 and GB-4 reads;
   - Membership: the S-4 command;
   - Identity: indirectly, through S-3's existing adapter.
3. **Published Language additions:**
   - Governance `RegisterAttestationLookup`, `RegisterPackageAttestations` and their answer types (D-408);
   - Membership `RecordAttestedMembership`, its handler entry, `AttestedCitation`, `CommandOutcome` and the refusal enums S-5 reads.

   The exact list is fixed at RED by the A-3 ratchet.
4. **Ownership change:** none.
5. **Context-map change:** none new. "Organisation → Membership: record attested membership" is TC-9 #3, and "Organisation → Governance: read the attesting part" is TC-9 #1.

## 5. The register row contract (decision Q-S5-5)
**Recommended minimum row** (each field a JSON string, or `null` where marked; **no JSON numbers**, see §6.3):

| Field | Meaning | Format | Rule source |
|---|---|---|---|
| `row` | stable row id within P | `^[A-Za-z0-9._-]{1,64}$`, unique in P | TC-1 |
| `memberNumber` | the organisation's member number | S-3 `MemberNumber` (`^[\x21-\x7E]{1,64}$`) or `null` | D-392, D-413 |
| `name` | person name (display only; **never a matching key**) | S-3 `PersonName` or `null` | D-388, D-75 |
| `startDate` | membership start (effectiveAt) | ISO `YYYY-MM-DD` | D-345 (no known start → Refused) |
| `termEnd` | end of the initial term | ISO `YYYY-MM-DD`, or `null` = "no term recorded" | D-390, D-442 Q-N3 |
| `contactEmail` | organisation-local contact | S-3 `ContactEmail`, or `null` | D-354, D-455 |

- **Package P:** `{ "package": id, "referenceDate": "YYYY-MM-DD", "rows": [ … in row order ] }`.
- **Validation version:** the literal `organisation-import/v1`, naming exactly the rules in §5.1 at this commit. A rule change means a new version string. It is never reused with different rules.

### 5.1 Row outcomes (stage 1 = validation into V)
Every rule is traced; none is invented.

| # | Condition (in order) | Outcome | Source |
|---|---|---|---|
| 1 | shape invalid (row id, dates not ISO, `startDate` missing or a period, invalid member number, name or contact) | **Refused** (reason) | D-388 (invalid shape; no known start; a period instead of a date), D-345 |
| 2 | `startDate` after the package's `referenceDate` | **Refused** (`start-after-reference-date`) | D-439 T-3 (S-4 refuses it; validated early, not invented) |
| 3 | the same `memberNumber` on two or more rows of P | **Held** (every such row) | D-388, TC-2 table |
| 4 | `memberNumber` missing | **Held** (`no-member-number`) | D-392 (4), TC-2 ("Held, not refused") |
| 5 | the number was ever held by a person record whose import origin is a different (package, row) and the correspondence cannot be established | **Held** (`correspondence-unreliable`) | D-413, D-392 (4) |
| 6 | exactly one person record holds the number | **Importable (reuse E)**. Whether its R already has a Member with identical or different facts is decided by S-4 at execution | TC-2 table, D-442 Q-N2, D-440 (1) |
| 7 | no record holds it | **Importable (new E)** | TC-2 |
| 8 | `termEnd = null` | **Importable but projected lapsed** (recorded as "no term recorded") | D-388, D-390 |

**Open sub-point, folded into Q-S5-5:** rows 5 and 6 depend on how "reliable" correspondence is defined. D-392 leaves the policy open, and D-413 says a number is never reused. **Recommendation:** a number held by exactly one record is reused (row 6). Any number whose record history shows another holder is Held (row 5). Today S-3 forbids reassignment, so row 5 cannot occur on S-3 data, but it is kept as a guard.

## 6. Tactical design

### 6.1 Package and snapshot integrity (the review's §2A)
- **P is immutable once submitted:** stored rows are append-only (database triggers as in Governance's `gov_recorded_once`). Its fingerprint `fp(P) = "sha256:" + hex(sha256(JCS(P)))`.
- **V is immutable:** `V = { "snapshot": id, "package": P id, "packageFingerprint": fp(P), "validationVersion": "organisation-import/v1", "outcomes": [ {row, outcome, reason?} … ] }`, with `fp(V)` defined the same way. **V names its P and fp(P)**, so a snapshot can never be paired with another package.
- **Submission (`SubmitRegisterPackage`):** stores P, runs validation (§5.1), stores V and returns (P id, fp(P), V id, fp(V)). These four values, with the reference date and the validation version, are what the competent organ attests (S-2a-1, already built). In the test, the attestation is recorded through Governance's existing commands.
- **Execution re-verifies everything from storage, never from the caller:**
  1. read P and V from Organisation's store;
  2. **recompute fp(P) and fp(V)**, and refuse the run on any mismatch with the stored values (`package-integrity`);
  3. read the cited part through C-1, and refuse unless its package, fingerprints, snapshot, reference date and validation version **all equal** the recomputed values (`attestation-mismatch`);
  4. read GB-4's list for the package, and refuse if any two attestations carry different fingerprints (`conflicting-attestations`, D-397, D-403);
  5. **iterate only V's Importable row ids** (D-387: never more or different).
- **"Changed since attestation" (D-387):** each Importable row is re-validated against current state before its steps. If its outcome is no longer Importable (for example the number is now held by another record), the row is **not executed** and is reported as `changed-since-attestation`. **A row never becomes Importable during execution.**

### 6.2 Execution, durability and retry (the review's §2B, §2C)
**No cross-context transaction (D-389).** Each step commits on its own. The run's durable state lives in Organisation:
- **`ImportRun`:** (run id, P, V, captured recording date, importer, started and finished, status).
  - **Concurrency:** one unfinished run per (P, V), guarded by a partial unique index. A second concurrent run is refused (`run-in-progress`), never queued silently.
- **Per-row execution record:** (run, row, step reached, E, R, outcome, reason), written after each step.

| Step | What | Idempotency | On failure |
|---|---|---|---|
| a | **person record E**: `RecordPerson(recordingKey = "import:<P>/<row>", memberNumber, name, contactEmail, importPackage = P, importRow = row)`, or, for a row-6 reuse, the existing E | S-3 is idempotent on the recording key **and** the import origin | `store-unavailable` → the row **waits** |
| b | **R**: from step a, or `IssuePersonReference(E)` when `recorded-reference-pending` | Identity is idempotent on (O, E) | `reference-pending` → the row **waits**; no R is invented |
| c | **membership**: S-4 with `idempotencyKey = "import:<P>/<row>"`, **deterministic** `memberIdIfNew` and `factId` (UUIDv5 of (O, P, row)), the run's recording date, the citation and `importer` | S-4's key; the deterministic ids keep its fingerprint stable across retries (otherwise a retry would be `idempotency_key_conflict`) | appended → `recorded`; `membership_already_recorded` → `already-recorded`; `membership_held_different_facts` → `held`; other domain or authority refusals → `refused (<reason>)`; `authority_undetermined` → **waits**; infrastructure exception → the row **waits**, recorded, and the run continues with the next row |

- **Re-running the same (P, V) (the review's sequence: E created, R ok, S-4 failed):**
  - The new run reads the per-row records and re-executes every row not in a final outcome.
  - Step a returns the same E (S-3 idempotency), step b the same R, step c either appends now or returns S-4's stored outcome for the same key.
  - Nothing is duplicated. P and V are never changed. Earlier failure evidence stays in the earlier run's records, which are append-only.
- **Final outcomes:** `recorded`, `already-recorded`, `held`, `refused`, `changed-since-attestation`. **Waiting:** `store-unavailable`, `reference-pending`, `authority-undetermined`, `infrastructure-failure`. The report never counts a waiting row as recorded.
- **Exceptions that are programming or integrity errors** (S-4's malformed input, or an S-4 transaction misuse, which D-441 (3) names as S-5 obligations) stop the run; they are recorded as `run-failed` and propagate.

### 6.3 RFC 8785 (decision Q-S5-7)
- **The scope is restricted:**
  - P and V contain only JSON **objects, arrays, strings and `null`**: no numbers, no booleans (§5);
  - for that subset, RFC 8785 reduces to UTF-8 output, lexicographic member ordering by UTF-16 code units, the RFC's string escaping and no whitespace.
  - The hard part of JCS, ES6 number serialisation, is **excluded by construction**, and the implementation refuses numbers and floats.
- **Recommendation:** an in-house `Jcs` in Organisation Infrastructure, about 60 lines, with the RFC's published test vectors for strings, ordering and escaping, plus property tests. The alternative is a third-party Composer dependency, which is a new supply-chain dependency and needs its own approval.

### 6.4 Recording date (decision Q-S5-6)
**Recommendation:** the run reads `OrganisationCalendarQuery::today(O)` **once, at run start**, and uses it for every row of that run.
- **NotEstablished, BeforeCalendar or Unavailable:** the run is refused (`no-organisation-today`).
- **Crossing midnight** does not change dates within a run.
- **A retry run** takes a new today. Rows recorded in the earlier run keep their date (S-4's stored outcome).
- **Conversion to a Membership day:** `GovernanceDays::dayOf(y, m, d) − GovernanceDays::dayOf(1970, 1, 1)`, the offset D-412 already uses. **No new conversion is written.**

### 6.5 Contact semantics (decision Q-S5-8)
- **Recommendation:**
  - The contact is written **only when S-5 creates the person record** (step a, new E), through `RecordPerson`'s existing contact field.
  - For a **reused** E (row 6), S-5 **never changes** the existing contact. If the row's contact differs, the report notes `contact-differs` and the person record is untouched; contact updates stay with `SetContactEmail` (S-3).
  - An **invalid** contact makes the row **Refused** (invalid shape, D-388, §5.1 row 1). An absent contact is allowed.
- The email is part of the row, so it is **inside fp(P)**. Contacts are **never matching keys** (D-388, D-75).

### 6.6 Cross-context ports and adapters
| Organisation port (Application) | Infrastructure adapter | Calls |
|---|---|---|
| `AttestationReads` | `GovernanceAttestationReads` | Governance `RegisterAttestationLookup::find`, `RegisterPackageAttestations::list` (published, D-408) |
| `AttestedMembershipRecorder` | `MembershipAttestedMembershipRecorder` | Membership `RecordAttestedMembershipHandler::handle` (published; the S-4 tripwire's allow-list gains exactly this adapter) |
| `PackageFingerprint` | `JcsPackageFingerprint` | in-house JCS + SHA-256 |

- **S-3 is called in-context:** its five-handler tripwire (`OrganisationPersonRecordCallerTest`) gains exactly the S-5 executor file.
- **Organisation Domain and Application import nothing from other contexts** (D-376); only the adapters do, and only published language.
- **No caller of `ExecuteAttestedImport` or `SubmitRegisterPackage` in `app/` or `routes/`:** a new tripwire (Q-E4 style).

### 6.7 Report
`ImportReport(run)`:
- the counts per final outcome and per waiting reason;
- per-row (row id, outcome, reason, E if any, `contact-differs` if any);
- the P, V and attestation cited.

It is a read of Organisation's own records, and says nothing Membership has not confirmed.

## 7. Failure and exception policy
| Situation | Treatment |
|---|---|
| P or V fingerprint mismatch on recompute | run refused (`package-integrity`); nothing executed |
| attestation missing, mismatching or conflicting | run refused (`attestation-mismatch`, `conflicting-attestations`); nothing executed |
| no organisation today | run refused (`no-organisation-today`) |
| a concurrent run for (P, V) | refused (`run-in-progress`) |
| row step: store unavailable, R pending, authority undetermined, infrastructure exception | the row **waits**; recorded; the run continues |
| S-4 refusal (domain or authority) | the row's final `refused (<reason>)`; never retried as success |
| programming or integrity error (malformed input, transaction misuse, tenant mismatch) | the run is `run-failed`; the error propagates (as D-452 D-S2) |

## 8. Test-first verification matrix (RED first)
**Unit (Organisation):**
- **JCS:** the RFC vectors (ordering, escaping, UTF-16 ordering), refusal of numbers, idempotence.
- **Fingerprints:** fp(P) and fp(V) are stable, and any single-field change alters them.
- **§5.1:** one test per row, including duplicates, a missing number, a start after the reference date and `termEnd = null`.
- **Integrity:** V bound to P; a V naming a different P refused.
- **Execution:** only Importable rows; changed-since-attestation; every outcome mapping in §6.2.
- **Contacts:** new-only; `contact-differs`; never updated on reuse.
- **Date:** captured once (one `today()` call per run); refused without a today.
- **Retry:** the review's sequence (E created, R ok, S-4 failed, then a re-run) gives no duplicates, the same E, R and ids, and a recorded outcome.
- **Concurrency:** the run guard.

**Architecture:**
- published-language listings;
- the S-3 and S-4 tripwires admit exactly the new files;
- the S-5 no-caller tripwire;
- Organisation Domain/Application free of other contexts;
- no SQL on other contexts' tables;
- the JCS used only for import fingerprints;
- the ratchet does not grow beyond the listed published types.

**PostgreSQL end to end** (isolated harness, positive isolation gate, Organisation directory run explicitly):
1. Found the synthetic pilot through S-6c-1's path and establish its zone (S-6e).
2. Submit P (Importable, Held, Refused and lapsed rows); record the competent organ's attestation through Governance's commands; execute.
3. Then check:
   - person records, contacts and memberships exist for exactly the Importable rows;
   - C2 reports them (B0 style);
   - a re-run changes nothing;
   - a tampered stored row (a test-only insert of a second package) is refused;
   - a conflicting second attestation causes a refusal;
   - organisation B is untouched;
   - with Identity unavailable, the rows wait, and a re-run completes them.

**Planted faults (each RED, reverted, evidence):**
- integrity: skip the fp recompute; accept a V of another P; iterate all rows instead of V's Importable set;
- attestation: ignore a GB-4 conflict;
- execution and retry: re-validation skipped (changed-since-attestation); random instead of deterministic S-4 ids (retry conflict); a waiting row counted as recorded; the contact updated on reuse;
- concurrency: the run guard removed;
- date: `today()` read per row;
- boundary: an Organisation Domain import of a Membership type; a second caller of S-4.

**Regression:** Organisation, Governance, Identity, Platform and Membership, unit and PostgreSQL (including the Organisation directory); Architecture (main tree: PBDIGIT-358's 4); the full suite's 15 pre-existing failures (PBDIGIT-432) compared test by test.

## 9. Decisions for the Principal (options, evidence, recommendation; none decided here)
- **Q-S5-5, the row contract and validation version (§5, §5.1).**
  - (a) the six fields and `organisation-import/v1`, with §5.1's rules, recommended;
  - (b) add more fields (address, birth date…), not needed by the journey and more personal data;
  - (c) the organisation defines the columns per package, which leaves no fixed contract to attest.
- **Q-S5-6, the recording date (§6.4).**
  - (a) `today()` captured once per run, recommended;
  - (b) `today()` per row, so a run crossing midnight has two dates;
  - (c) caller-supplied ≤ today, an extra input the importer could choose.
- **Q-S5-7, the RFC 8785 implementation (§6.3).**
  - (a) in-house, restricted to strings, objects, arrays and null, with the RFC test vectors, recommended;
  - (b) a third-party Composer package, a new dependency needing a supply-chain review.
- **Q-S5-8, contact semantics (§6.5).**
  - (a) new records only; never overwrite on reuse, report `contact-differs`; an invalid contact Refuses the row; recommended;
  - (b) an invalid contact imports the row without a contact and reports it;
  - (c) overwrite on reuse, which turns S-5 into a contact-update path; not recommended.
- **Q-S5-9, the reliability rule for a reused member number (§5.1 rows 5–6).** (a) as recommended there; (b) hold every row whose number already exists, so no reuse at all in the first S-5.

**Not asked (decided):** the scope (D-455); add-only (D-388); the chain (D-392); fingerprints owned by Organisation (D-398); citing one part and refusing conflicts (D-397, D-403); S-4 decides already-recorded vs held (D-440 (1)); held resolution deferred (D-455).

## 10. Intended paths (classified R2)
- `app/Contexts/Organisation/Domain/Import/…`: `RegisterPackage`, `PackageRow`, `ValidationSnapshot`, `RowOutcome`, `ImportRun`, `RowExecution`, value objects. **R2.**
- `app/Contexts/Organisation/Application/Import/…`: `SubmitRegisterPackage(+Handler)`, `ExecuteAttestedImport(+Handler)`, `ImportReport`, `Ports/{AttestationReads, AttestedMembershipRecorder, PackageFingerprint, ImportStore}`. **R2.**
- `app/Contexts/Organisation/Infrastructure/Import/…`: `Jcs`, `JcsPackageFingerprint`, `PostgresImportStore`, `RoutedImportStore`, `GovernanceAttestationReads`, `MembershipAttestedMembershipRecorder`. **R1.**
- `app/Contexts/Organisation/Infrastructure/Database/OrganisationMigrations/2026_11_30_500300_create_organisation_import.php`. **R1**, development and test only.
- `app/Contexts/Organisation/Infrastructure/OrganisationServiceProvider.php`. **R1.**
- `tests/Architecture/baselines/published-language.json`, `MembershipAttestedRecordingCallerTest.php`, `OrganisationPersonRecordCallerTest.php`, a new `OrganisationImportCallerTest.php` and an import boundary test. **R2.**
- Unit and feature tests under `tests/Unit/Contexts/Organisation/Import/` and `tests/Feature/Contexts/Organisation/Import/`. **R0.**

No R3 path. Reclassify if a path outside this list is needed; that is a stop condition.

## 11. Stop conditions
- Any Membership, Governance or Identity production change beyond the published-language listing.
- S-4's fingerprint cannot be kept stable across retries with deterministic ids.
- RFC 8785's restricted subset cannot be implemented to its test vectors.
- The harness cannot positively confirm isolation, or the end-to-end test would only skip.
- A business rule is needed that §5.1 and §9 do not trace.

## 12. Risks
| Risk | Control |
|---|---|
| A row outside the attested set is executed | V's Importable ids only; recompute; attestation equality; faults |
| A retry duplicates or conflicts | S-3 and S-4 idempotency; deterministic ids; per-row records; the retry test |
| Concurrent runs | the partial unique index; the concurrency test and fault |
| Fingerprints never match the attestation | one JCS, RFC vectors, the same function at submission and execution |
| S-5 becomes a contact-update path | new-only contacts; a fault |
| Scope creep into a general import platform | D-455; the stop conditions |
| Cross-context leakage | adapters only; tripwires; the boundary guard |
| Personal data in test or evidence | synthetic `.test` data only; no real register |

## 13. Proposed implementation sequence (after approval)
1. JCS with RFC vectors, then fingerprints.
2. The P and V Domain, with §5.1 rules.
3. Submission and the store (migration).
4. Attestation reads and verification (published listings).
5. Execution: steps a–c, run guard, per-row records, report.
6. Tripwires and guards.
7. PostgreSQL end to end.
8. Planted faults, regression, guide, evidence.
9. Independent implementation review, then the Principal's acceptance.

## 14. Self-review (Session A, not independent)
- **Checked:** every outcome in §5.1 cites a decision; nothing matches on name or contact; no cross-context persistence; no production entry; the S-4 contract is used as published; idempotency is designed per step and its known pitfall (non-deterministic ids) is covered.
- **Weak points for the independent reviewer:**
  - §5.1 row 5 is a guard that S-3 data cannot trigger today;
  - in-house JCS is a correctness risk, mitigated by vectors;
  - the published-language list for Membership is larger than any earlier listing;
  - waiting rows need a later run to complete, and there is no automatic retry by design (D-455).

## 15. Task checklist and next actions
- [x] Inventory (`84ea54751`); scope decided (D-455); story PBDIGIT-433
- [x] This plan (CANDIDATE Rev 1)
- [ ] Independent review of the plan
- [ ] The Principal decides Q-S5-5 … Q-S5-9 and approves → the next free D-number; implementation authorised
- [ ] Implementation test-first in `../nrna1-s5` → evidence → guide → independent review → acceptance → merge → main-tree verification

**Traceability:** D-345, D-354, D-376, D-387, D-388, D-389, D-390, D-392, D-397, D-398, D-403, D-408, D-412, D-413, D-414, D-439, D-440, D-441, D-442, D-452, D-454, D-455 · PBDIGIT-433 · MP:59 · technical contract TC-1 … TC-5, TC-9 · inventory 2026-11-30.
