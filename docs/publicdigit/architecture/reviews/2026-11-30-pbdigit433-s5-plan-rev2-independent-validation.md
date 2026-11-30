# PBDIGIT-433 / S-5 tactical design plan (CANDIDATE Rev 2): independent validation

| | |
|---|---|
| **Reviewer** | Independent agent session (neither Session A nor the reviewer of Rev 1); Principal-level DDD architecture validation |
| **Mode** | Read-only. The only file written is this report. |
| **Date** | 2026-11-30 |
| **Plan validated** | `docs/plans/20261130-1430-s5-thin-organisation-import-coordinator-tactical-design-plan.md` at commit `a7b221bea` (Rev 1: `b76feb005`) |
| **Against** | the Rev 1 review `docs/publicdigit/architecture/reviews/2026-11-30-pbdigit433-s5-plan-independent-review.md` (S5P-1 … S5P-19); the inventory; story PBDIGIT-433; the decision register; the code |
| **Authority of this report** | Evidence and recommendation only. It decides nothing and accepts nothing (EP-02, R-34). |

---

## 1. Scope

The plan's claims, its revision history and its self-review (§14) were not trusted; each was checked against the code and the decision register. Covered: the resolution of S5P-1 … S5P-19; the write-ahead intent; the session advisory lock; the outcome mapping tables; the §5.0/§5.1 rules; Q-S5-5 … Q-S5-13; the RFC 8785 subset; the UUIDv5 contract; day conversion; published language and the ratchet; personal data; D-455 scope; and the test matrix.

EKS: the Organisation-path briefing (`d3463541…`) was refused and is not evidence; the Membership briefing (`6aec3cbf…`) is not authoritative. Nothing below rests on either.

## 2. Sources and commands

**Decisions** (`docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md`, `grep -n "^| D-nnn |"`): D-205 (:1393), D-376 (:2352), D-387 (:2407), D-388 (:2408), D-392 (:2424), D-397 (:2458), D-405 (:2492), D-406 (:2493), D-408 (:2495), D-412 (:2530), D-414 (:2532), D-439 (:2728), D-440 (:2734), D-441 (:2740), D-443 (:2752), D-446 (:2770), D-447 (:2776), D-455 (:2824).

**Contracts:** technical contract `docs/publicdigit/architecture/reviews/2026-11-26-first-working-journey-technical-contract.md` TC-2 (:80-104), TC-3, TC-4 (:108-115), TC-5; story `docs/publicdigit/backlog/PBDIGIT-433-s5-thin-organisation-import-coordinator.md`.

**Code read:**
- Membership S-4: `app/Contexts/Membership/Application/Organisational/{RecordAttestedMembership,RecordAttestedMembershipHandler,DecideAndAppend,CommandOutcome,ApplicationRefusal,IdempotencyKey}.php`; `Application/Organisational/Ports/StorableValidTime.php`; `Domain/Organisational/{Member,AttestedCitation,CompetenceKind,MemberId,FactId,PersonRef}.php`; `Infrastructure/Organisational/{PostgresMemberRepository,RoutedMemberRepository,AppendInsideTransactionRefused,StoredMemberLogInvalid,MemberIdHeldByAnotherHolder}.php`; `Infrastructure/Adapters/Governance/GovernanceAttestedMembershipAuthority.php`; `Infrastructure/Providers/MembershipServiceProvider.php:136-145`; ledger migration `2026_11_14_300100_create_org_membership_ledger.php`.
- Governance: `Application/Organisational/{RegisterAttestationLookup,RegisterPackageAttestations,AttestedMembershipAuthorityCheck,KnowledgeState}.php`, `PublishedLanguage/GovernanceDays.php`, `Domain/Organisational/CompetenceKind.php`, `Infrastructure/Organisational/GovernanceDecisionLogCloser.php`.
- Organisation S-3: `Application/People/{RecordPerson,RecordPersonHandler,IssuePersonReferenceHandler,ReferenceCompletion,PersonCommandOutcome,PersonCommandResult,PersonRecordConflict,PersonStoreUnavailable,PersonReferenceUnavailable,PersonRecordIntegrityFailure}.php`; `Domain/People/{ImportOrigin,RecordingKey,MemberNumber,PersonName,ContactEmail}.php`; `Domain/Calendar/CalendarDate.php`; `Application/Published/{OrganisationCalendarQuery,RootUnitIdentity}.php`.
- Platform: `Infrastructure/{OrganisationConnectionFactory,OrganisationContext,ContainerRoutedOrganisation,FoundingRecordsInDedicatedProcess}.php`, `Infrastructure/Published/{RoutedOrganisationConnection,NotTheRoutedOrganisation}.php`.
- Shared: `app/Contexts/Shared/Domain/ValueObjects/TenantId.php`.
- Laravel: `vendor/laravel/framework/src/Illuminate/Database/Connection.php:994-1003` (lost-connection retry).
- Tests: `tests/Architecture/{ArchitectureRatchetTest,MembershipAttestedRecordingCallerTest,OrganisationPersonRecordCallerTest,OrganisationCalendarCallerTest,GovernanceDayConversionGuardTest,OrganisationCalendarConversionGuardTest}.php`, `tests/Architecture/baselines/published-language.json`; `composer.json:23`.

**Probes** (`php -r`, PHP 8.5.11; no repository change):
1. `json_encode` with `JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_LINE_TERMINATORS | JSON_THROW_ON_ERROR`: U+0000–U+001F give `\u0000…\u0007\b\t\n\u000b\f\r\u000e…\u001f` (lowercase hex, ECMAScript-compatible); U+2028 is emitted as raw bytes `e2 80 a8`; `/`, DEL, a supplementary-plane character, `<>&'` are literal; `"` and `\` are escaped; `"\xff"` throws `JsonException`. Without `JSON_UNESCAPED_UNICODE`, `JSON_UNESCAPED_LINE_TERMINATORS` has no effect (`" "`).
2. `GovernanceDays::dayOf(1970,1,1)` = 719162; Membership days for 1969-12-31, 1970-01-01, 2000-02-29, 2026-11-30, 0001-01-01, 9999-12-31 = −1, 0, 11016, 20787, −719162, 2932896; equal to `DateTimeImmutable` UTC epoch days; `GovernanceDays::dateOf` round-trips each. The extremes equal `StorableValidTime::FIRST`/`LAST`.
3. `Ramsey\Uuid\Uuid::uuid5(...)` resolves from the installed autoloader.

No test, migration, database command or git state change was run.

## 3. Executive summary

Rev 2 is a substantial and mostly correct answer to the Rev 1 review. **Both blockers are resolved in design:**
- **S5P-1:** the write-ahead intent does make every resent S-4 command field-identical, and `DecideAndAppend` cannot answer a refusal for a key whose fact was appended (the key commits atomically with the fact and is checked first, `DecideAndAppend.php:59-62, 85-88`; `PostgresMemberRepository.php` `appendInTransaction` re-checks the key). There is no window in which an append committed and S-5 receives a refusal for the same intent.
- **S5P-2:** a session-level advisory lock on the routed connection is feasible: Platform hands every routed adapter in one operation the **same** `Connection` object (`ContainerRoutedOrganisation.php:49-57`), and nothing in the S-5 path purges it mid-run (`OrganisationConnectionFactory.php:48, 94-103` purge only at establish/release). Session advisory locks are independent of the transactions S-4 and Governance open on that session. A repository precedent exists (`FoundingRecordsInDedicatedProcess.php:25-29, 46-63`).

**One new MAJOR finding** (S5V-1): the exception policy "a Membership infrastructure exception → waiting; the run continues" is **fail-open**. In code, the routing-isolation refusal, the transaction misuse refusal, a corrupt member log and a member-id collision are all plain `\RuntimeException`s, so the plan would report them as transient and continue, every run, for ever. The remaining findings are MINOR corrections and clarifications (one of them an internal contradiction in the JCS vectors that would trigger the plan's own stop condition at RED) and three observations for the Principal.

**Verdict: APPROVE WITH CHANGES.** The corrections are plan text; none needs a redesign or a new Principal decision beyond disclosures attached to Q-S5-9 and Q-S5-12.

## 4. S5P-1 … S5P-19 resolution matrix

| ID | Rev 2 section | Status | Validated against code |
|---|---|---|---|
| S5P-1 (BLOCKER) | §6.2 c0/c, §6.4, Q-S5-6 (d) | **Resolved** | Fingerprint = every field but the key, serialised by `json_encode(get_object_vars)` (`RecordAttestedMembership.php:38-45`); typed constructor properties coerce rehydrated values, so a field-identical intent gives an identical fingerprint. `IdempotencyKeyConflict` → run `failed` is correct. Hardening in S5V-8. |
| S5P-2 (BLOCKER) | §6.2 guard and states, §6.8, §7 | **Resolved** (hardening S5V-5) | Feasible on the shared routed `Connection` (§5.2 below). Explicit unlock, conditional writes and CAS transitions are not yet stated. |
| S5P-3 (MAJOR) | §6.2 S-3 tables | **Partially** | Step b keyed on R = null: correct (`PersonCommandResult.php:21-24`; `RecordPersonHandler.php` already-recorded path). All `PersonCommandOutcome` values reachable from `RecordPerson`/`IssuePersonReference` are mapped. **Not mapped:** the unexplained `PersonRecordConflict` rethrown by `RecordPersonHandler` ("a conflict nobody can explain", `throw $conflict`) and Identity exceptions other than `PersonReferenceUnavailable` (S5V-1). |
| S5P-4 (MAJOR) | §6.2 S-4 tables, §6.1 step 5 | **Partially** | C-2's nine reasons and the nine `ApplicationRefusal` cases are mapped correctly (transient/permanent/date-dependent agree with `AttestedMembershipAuthorityCheck.php:27-37`, D-405). **Gaps:** reasons added by Membership's own adapter (`competence-kind-not-recognised`, `no-reason-given`) and unlisted domain-refusal strings have no default (S5V-6); exception classification is fail-open (S5V-1). |
| S5P-5 (MAJOR) | §5.1 rule 2 | **Resolved** | D-414 (i), D-446 Q-S3-1; `MemberNumber.php:17` (1–64 printable ASCII) is the validity test. |
| S5P-6 (MAJOR) | §5.0, §5.1, Q-S5-11, Q-S5-12 | **Resolved** (residue S5V-12) | Closed schema, row-id rules, calendar validity (`CalendarDate.php:17-21`), blank name, own-record recognition and the two new questions are present. Residue: V's outcome order, the lapsed-before-reference-date term, the D-345 reason literal. |
| S5P-7 (MAJOR) | §5.1 rules 6–7, Q-S5-9 (b) | **Resolved** (disclosure S5V-9) | Unreachable rule removed; (b) matches D-392 (4)(9) and `PersonRecordRepository` "never removed" semantics; D-447 registrar record with a number → Held (correct). |
| S5P-8 (MAJOR) | §6.1 step 4, §6.7, Q-S5-10 | **Resolved** | GB-4 `consistent` admits differing V (D-443 Q-G2; `RegisterPackageAttestations.php:22-23`); (a) refuses unless all six agree, so only one V per P can ever execute; keys per (O, P, row) are then sound. |
| S5P-9 (MAJOR) | §6.6, Q-S5-13 | **Resolved** | 7 Governance + 5 Membership entries = 12; `GovernanceDays` and `MemberId` already listed (`published-language.json:6-7`). Ceilings 219 / 286 (`ArchitectureRatchetTest.php:49, 59`) plausibly unchanged. |
| S5P-10 (MAJOR) | §6.3 | **Partially** | Typed tree, flags and refusals are correct (probe 1). **But** the RFC 8785 §3.2.3 vector conflicts with "any non-ASCII key is refused" (S5V-2). |
| S5P-11 (MINOR) | §6.7 | **Resolved** (residue S5V-11) | Namespace, labels, length-prefixed encoding, golden vectors. Residue: O's canonical form; where the derivation lives. |
| S5P-12 (MINOR) | §5.0, §6.7 | **Resolved** | `"s5:" + UUID` = 39 characters ≤ 128 (`RecordingKey.php:16`); S-4 key only non-empty (`IdempotencyKey.php:15`), columns `text`. The 56-character P limit is now unnecessary for keys (S5V-12). |
| S5P-13 (MINOR) | §6.4 | **Partially** | The recorder's conversion is correct (probe 2) and placed in Infrastructure. **The §6.1 step 5 comparison of Governance ordinals with `today()` has no stated conversion site** (S5V-4). |
| S5P-14 (MINOR) | §6.1 steps 1, 3-5 | **Partially** | Citation input stored on the run; GB-4 `none` and missing part refused. Inconsistency on C-1 `unknown/basis-not-established` and on `today()` refusal kinds (S5V-7). |
| S5P-15 (MINOR) | §6.5 | **Resolved** (residue S5V-12) | Disclosed; `.test` guard; premise of D-446 Q-S3-7b. Residue: erasure of a name in P breaks recompute of fp(P). |
| S5P-16 (MINOR) | §6.6 tripwires | **Resolved** | One consumer of the recorder; executor never names Identity/`PersonReferences`; existing tripwires are file-allow-lists (`MembershipAttestedRecordingCallerTest.php:18-21`, `OrganisationPersonRecordCallerTest.php:16-25`), so adding the adapter/executor is a deliberate change, as planned. |
| S5P-17 (MINOR) | §8 | **Resolved** (gaps §5.12) | Crash windows, later-day retry, stale run, mapping pins, JCS pitfalls and recompute via fake store are all present. |
| S5P-18 (OBS) | §1, §3, §7 | **Resolved** | Re-run only; judged in S5V-13. |
| S5P-19 (OBS) | §4, §6.2 b | **Confirmed** | `IssuePersonReferenceHandler.php:20-47` → `PersonReferences` port only. |

**Tally:** resolved 13, confirmed 1, partially resolved 5 (S5P-3, -4, -10, -13, -14), not resolved 0.

## 5. Validation of the key mechanisms

### 5.1 Write-ahead intent and S-4 fingerprint identity
- **Fields.** The intent (§6.2 c0) freezes all twelve constructor fields of `RecordAttestedMembership` (`:22-35`), including the seven citation fields (`AttestedCitation.php:17-26`), `importer`, `note` and the key. With every field frozen, the fingerprint input is identical. `memberIdIfNew` is in the fingerprint even when a Member already exists, but it is deterministic per (O, P, row) and frozen, so it does not vary.
- **Encoding.** `json_encode` with default flags over typed properties is deterministic for identical PHP values; typed properties (`int`, `?int`, `bool`, `?string`) coerce a rehydrated value to the declared type (in a non-strict caller file), so `"0"` vs `0` drift cannot reach the fingerprint. `note` `null` vs `""` would differ — frozen verbatim, so it cannot. Recommended defence in depth: store S-4's own fingerprint string at freeze time and assert equality before each resend (S5V-8).
- **"Released only by a refusal."** Sound. Every S-4 refusal path returns before a key row exists for this key, or after re-reading the key: domain refusals re-check the key (`DecideAndAppend.php:84-88`); application refusals precede `create`/`append` (`:68-82`); exhausted attempts never committed (`:100-110`; `RecordTimeRefused` is decided before any write, `PostgresMemberRepository::appendInTransaction`). A concurrent same-key writer is excluded by the (O, P) lock. **No window exists where an append committed but S-5 receives a refusal for that intent.** The only post-commit ambiguity is an exception (e.g. a lost connection at COMMIT), which the plan keeps frozen — correct — but the plan never says in so many words that **an exception never releases** (S5V-8).
- **Crash between a refusal and its release.** Harmless: the old intent's command stored no key; resending it either succeeds (recording date ≤ today, ≥ effective date by the earlier pre-check) or is refused again and released.
- **What still varies across runs:** the run's cited part (§6.1 step 1) and the importer (unspecified source). A kept intent therefore resends run 1's citation and importer under run 2's pre-check. C-2 checks the intent's own citation, so this is not unsafe, but the plan must say which citation/importer governs and how the report presents it (S5V-3).

### 5.2 Session-level advisory lock
- **Feasible.** All routed adapters (S-3 store, S-4 `RoutedMemberRepository::on()`, Governance stores) obtain `$context->connection` from the single bound `OrganisationContext` (`ContainerRoutedOrganisation.php:49-57`; `RoutedMemberRepository.php` `on()`), i.e. one PDO session per operation. Governance's "no open transaction" rule (`GovernanceDecisionLogCloser.php:36-37`) and S-4's own transactions (`PostgresMemberRepository.php` `append()` uses `$db->transaction`) run on that same session; a session-level advisory lock is unaffected by them. Correct choice over a transaction-level lock (which the Governance rule forbids holding).
- **Released on crash:** yes when the process (and its socket) dies. **Not** released on normal completion unless unlocked explicitly — in a test harness or a long-lived worker the session survives the run. The precedent unlocks in `finally` (`FoundingRecordsInDedicatedProcess.php:61-63`); the plan does not (S5V-5).
- **Silent loss:** Laravel's `tryAgainIfCausedByLostConnection` reconnects and retries outside a transaction (`Connection.php:994-1003`); the new session no longer holds the lock, and S-5 would not know. Consequences are bounded by idempotency **only if** intent creation is a conditional insert (first writer wins, then re-read) and run-state transitions are compare-and-set; neither is stated (S5V-5).
- **`interrupted` marking:** race-free while the lock is genuinely held; after a silent loss, a live run could be marked `interrupted` and later overwrite it with `completed` unless transitions are CAS (`… WHERE state = 'running'`).
- **Pooling:** the precedent records that session locks need a direct or session-pooled connection (`FoundingRecordsInDedicatedProcess.php:27-29`); the plan should carry that premise.

### 5.3 Exhaustive mapping tables
- **S-3 step a / b:** complete over `PersonCommandOutcome` values reachable from the two handlers (`RecordPersonHandler.php`, `IssuePersonReferenceHandler.php:40-46`, `ReferenceCompletion.php:22-26`). `recorded-reference-pending` arises both from Identity unavailable and from post-commit store/concurrency failures — all correctly routed to step b. Unmapped: the rethrown `PersonRecordConflict` and non-`PersonReferenceUnavailable` Identity exceptions (S5V-1).
- **S-4 domain refusals:** for an attested Admit on a Member whose log is empty (any non-empty log answers `already-recorded`/`held` first, `Member.php:227-240`), the reachable set is exactly the plan's eight (`Member.php:184-195`, handler `:53-56`); `InvariantSet` violations and the record-time pending-resignation refusal concern facts S-5 never produces. `valid_time_not_storable` is unreachable because `CalendarDate`'s 1…9999 bound equals `StorableValidTime` (probe 2) — the "unreachable" label is correct.
- **`effective_date_after_decision_date` as integrity failure:** unreachable **only** under Q-S5-12 (a) (reference date ≤ today) plus rule 4 (start ≤ reference date), with recording date = the run's today ≥ the reference date. A kept intent from an earlier run also passed that run's pre-check. Correct as written; **if the Principal chooses Q-S5-12 (b), this row must move to a row outcome** (S5V-10).
- **Authority-date waiting with a frozen intent:** consistent — the refusal releases the intent, so the next run freezes a later day. Within one run the run-level today is reused, so the row simply waits; correct.
- **Authority reasons:** the plan maps C-2's nine; Membership's adapter adds `competence-kind-not-recognised` (Undetermined) and `no-reason-given` (`GovernanceAttestedMembershipAuthority.php`, `basis()`), currently unreachable (Governance `CompetenceKind` ⊂ Membership's) but without a default (S5V-6). `KnowledgeState::HistoryNotKept` (`KnowledgeState.php:18`) is not reachable from `asKnownNow` reads.
- **Exceptions:** fail-open (S5V-1).

### 5.4 §5.0 / §5.1 rules
- Rule 1 (Refused, invalid shape) — D-388, D-345. Rule 2 (number missing/invalid → Held) — D-414 (i), D-446 Q-S3-1. Rule 3 (duplicate valid numbers, every row Held) — D-388. Rule 4 (start after reference date → Refused) — D-439 T-3 moved earlier; acceptable. Rule 5 (`termEnd ≤ start`) — matches S-4's `!effectiveAt->isBefore(until)` (`Member.php:186-187`); Q-S5-11 (a) Held is consistent with D-414 (i) "contradictory values". Rules 8-9 — D-388/D-390.
- **Rule 6 and S-3 semantics:** `MemberNumberHeldByAnotherRecord` means "held now or ever" (numbers are never removed or reassigned; `RecordPersonHandler` step 3), so "held by a record not created from this (P, row)" is a stable predicate, and the D-447 registrar record with a number correctly lands in Held for D-414 (ii).
- **Own-record recognition (rule 7):** sound, because P is immutable and package ids are unique per O at submission, so the import origin (P, row) (`ImportOrigin.php`) identifies exactly this row's record.
- **Consequence not disclosed:** under (b), a *complete* corrected package (D-388 allows "complete or supplemental") Holds every row already imported from an earlier package (S5V-9).

### 5.5 Q-S5-10 (a) and keys per (O, P, row)
Sound. GB-4 counts every recorded attestation irrespective of effect day or competence (D-443 Q-G3); C-2 refuses only differing package fingerprints (`AttestedMembershipAuthorityCheck.php:86-92`). Under (a) a later attestation of the same P with a different V refuses every later run, so waiting rows of P can then never complete; that is fail-closed and within D-397 ("never silently chooses"), but it should be stated as the consequence in Q-S5-10. Keys without V are safe because at most one V per P ever executes.

### 5.6 Q-S5-11, Q-S5-12, Q-S5-13 framing
- **Q-S5-11:** fair; (a) is supported by D-414 (i) "contradictory values", (b) by D-388 "invalid shape". Business choice.
- **Q-S5-12:** options fair; recommendation (a) is reasonable but the cited evidence does not compel it — D-441 (3) bounds the *recording* date, which (b) also respects; D-205 (1) is also respected per row under (b). The framing should say (a) is a business choice and that (b) changes the S-4 mapping (S5V-10).
- **Q-S5-13:** fair; (i) is evidence-based (baseline §4; D-408) and its stringly-typed cost is disclosed with a pinning test.
- **Nothing is decided by the plan:** confirmed (§9 header and "Not asked (decided)" list cite real decisions).

### 5.7 RFC 8785 subset (§6.3)
Flags correct and sufficient (probe 1): control characters match ECMAScript's escapes; U+2028/2029 literal (needs `JSON_UNESCAPED_UNICODE`, which is present); invalid UTF-8 throws; no `JSON_INVALID_UTF8_SUBSTITUTE`. Typed tree avoids the verified array pitfalls. Sorting by byte order is correct for ASCII keys. The claim "RFC 8785 for this subset" is properly limited. **Defect:** the RFC 8785 §3.2.3 sorting example (per the RFC as published; not fetched in this session — verify at RED) uses non-ASCII property names (e.g. U+20AC, U+00F6, a surrogate-pair emoji, U+0080), which the subset must refuse. As written, the first vector is unmeetable and is a stop condition by design (S5V-2). Also, V's `outcomes` array order is not fixed (S5V-12).

### 5.8 UUIDv5 contract (§6.7)
Collision-free given the row regex (no `/`) and the length prefix on P, **provided O has no `/`**. `TenantId` enforces no format or case (`TenantId.php:20-27`); the precedent lower-cases O (`RootUnitIdentity.php:24`). State O's canonical form (lower-case UUID) and that the derivation is not in Domain (ramsey is a vendor import; Application/Published is the precedent) (S5V-11). Lengths are within S-3 and Membership limits (§4, S5P-12).

### 5.9 Day conversion and D-376
The recorder's formula is the S-4 adapter's (`GovernanceAttestedMembershipAuthority.php` `governanceDay()`), correct for the full range (probe 2), and passes `GovernanceDayConversionGuardTest` (no literal offset). D-412 is the more precise authority than D-376 (which concerns `CalendarAuthority`). **Gap:** §6.1 step 5 compares C-1's Governance ordinals (`RegisterAttestationLookup.php:53-54`) with `today()`; §6.4 restricts conversion to the Membership recorder, leaving the step-5 conversion unplaced (S5V-4). `GovernanceDays::dateOf` (`GovernanceDays.php:56`) lets `GovernanceAttestationReads` return calendar dates.

### 5.10 Published language and ratchet
Minimal and correct for what the adapters must name (§4, S5P-9). The adapter reads `appended()`/`domainRefusal()->value` without naming `Appended` or `RefusalReason`, so no further entries are needed. Ceilings unchanged is plausible because listed imports are allow-listed; to be measured at RED, as the plan says.

### 5.11 Personal data and the D-446 Q-S3-7b premise
Consistent: P keeps names and e-mails; intents and row results contain only opaque references; the report shows E only; synthetic `.test` guard. Add that an erasure in P would break the recompute of fp(P) and so block any later run of that P — an input to the retention decision (S5V-12).

### 5.12 Scope (D-455)
Judged honestly: the write-ahead intent is not resumption machinery but a **correctness requirement** imposed by S-4's fingerprint contract (§5.1 above); the run states are the "status on (P, V)" TC-4 already anticipates, and `interrupted` / `completed-with-waiting` are history only. There is no scheduler, retry loop, queue, UI or saga. Within D-455 and TC-4 ("A resumed run repeats each step safely"; "No saga or bus"). The Principal may wish to confirm this reading when approving (S5V-13). D-414's "decision-record format is an S-5 plan item" is silently deferred with held-row resolution; say so.

### 5.13 Test matrix and planted faults
**Would now catch S5P-1/S5P-2-class bugs:** yes — later-day retry after a committed append, "a new `today()` per retry", "`idempotency_key_conflict` mapped to a row refusal", the stale-run test and "a guard never released".

**Gaps (add):**
1. **Intent released on an exception** (the S5P-1 twin): window (c) as an exception thrown *after* the S-4 commit, **combined with** a later day → must end `recorded`.
2. **Exception classification:** `NotTheRoutedOrganisation`, `AppendInsideTransactionRefused`, `StoredMemberLogInvalid`, an unexplained `PersonRecordConflict` → run `failed`; a lost-connection `QueryException` → waiting (S5V-1).
3. **Lock loss / CAS:** a run whose lock was lost cannot overwrite an `interrupted` state; two writers freezing intents for one row end with one intent (S5V-5).
4. **Intent rehydration:** the stored S-4 fingerprint equals the rebuilt command's (S5V-8).
5. **Citation across runs:** run 2 citing a different (agreeing) part does not change a kept intent; the report states which part each row's fact cites (S5V-3).
6. **Defaults:** an unlisted authority reason and an unlisted domain-refusal string → run `failed` (S5V-6).
7. **JCS:** the §3.2.3 object is *refused*; an ASCII ordering vector passes (S5V-2).
8. **Unlock:** the lock is free after a normal and after a failed run in the same session.

## 6. New findings register

| ID | Severity | Plan § | Evidence | Problem | Consequence | Required correction | Principal decision | Blocking |
|---|---|---|---|---|---|---|---|---|
| S5V-1 | **MAJOR** | §6.2 (last two S-4 rows), §6.2 S-3 table, §7 | `NotTheRoutedOrganisation.php:8`, `AppendInsideTransactionRefused.php:17`, `StoredMemberLogInvalid.php:16`, `MemberIdHeldByAnotherHolder.php:17` (all `\RuntimeException`); `PostgresMemberRepository.php:137, 170-171`; `RecordPersonHandler` rethrow of `PersonRecordConflict` (`PersonRecordConflict.php:8`); D-441 (3) ("transaction and malformed-input exceptions escape the handler (S-5 obligations)") | "A Membership infrastructure exception → waiting; the run continues" with only `InvalidArgumentException`/`LogicException` as failures. Organisation cannot name Membership's Infrastructure exception classes (not published), so in practice every `RuntimeException` becomes "waiting". The S-3 path has no exception default at all. | A routing/isolation refusal, a transaction misuse, a corrupt member log or an id collision is reported as transient, the run continues over every row and ends `completed-with-waiting`, on every re-run, for ever. Fail-open classification of unknown failures. | Default **run `failed` and propagate** for any exception from S-3, Identity (through S-3) or S-4. "Waiting" only for an explicit allow-list of generic transient failures (e.g. `QueryException`/`PDOException` with SQLSTATE class 08, 40001, 40P01, 55P03, 57014). Map `PersonStoreUnavailable`-type outcomes as now. Add the planted faults of §5.13 (2). | No | **Yes** |
| S5V-2 | MINOR | §6.3 vectors, §11 | RFC 8785 §3.2.3 example (non-ASCII keys; reviewer's knowledge of the RFC, verify at RED); plan §6.3 "any non-ASCII key is refused" | The first vector contradicts the subset's own refusal rule. | Stop condition 3 fires by design at RED, or the vector is quietly weakened. | Replace with an ASCII-key ordering vector; add "the §3.2.3 object is refused (non-ASCII key)" as a refusal vector. | No | **Yes** (plan text) |
| S5V-3 | MINOR | §6.1 step 1, §6.2 c0, §6.8 | `RecordAttestedMembership.php:32-33` (`importer`, `note` fingerprinted); TC-5 (run record holds the importer); D-387 (importer gains no authority) | The source of `importer` and `note` is unspecified (inputs are O and the citation only). A re-run may cite a different, agreeing part, while kept intents resend the earlier citation and importer. | The implementer invents the importer; the report may name a part the fact does not cite. | Add the importer (opaque `ActorId`) as an input of `ExecuteAttestedImport`, stored on the run; fix `note` (e.g. null or a fixed non-personal literal). State that a kept intent's citation and importer govern, and report per row the part its fact cites — or pin the citation per (O, P) at the first non-refused run. | No | **Yes** |
| S5V-4 | MINOR | §6.1 step 5, §6.4 | `RegisterAttestationLookup.php:53-54` (Governance ordinals); `GovernanceDays.php:56` (`dateOf`); D-412 | Step 5 compares Governance ordinals with `today()`, but §6.4 allows conversion only in the Membership recorder. | Risk of a conversion in Application, or an informal one (D-412 "no informal conversion"). | `GovernanceAttestationReads` (Infrastructure) returns the decision and effective days as Organisation calendar dates via `GovernanceDays::dateOf`; Application compares `CalendarDate`s; extend the round-trip test. | No | **Yes** |
| S5V-5 | MINOR | §6.2 guard, run states, c0 | `FoundingRecordsInDedicatedProcess.php:27-29, 34, 46-63` (precedent: namespaced key, explicit unlock, pooling premise); `Connection.php:994-1003` (silent reconnect) | No explicit unlock; no namespaced key; intent creation is "if the row has none yet" (read-then-write); run-state transitions are not compare-and-set; the lock can be lost silently on reconnect. | A lock held after a normal run in a long-lived session; after a silent loss, two writers could freeze different intents (then `idempotency_key_conflict` → run `failed`) or overwrite `interrupted`. Fail-closed, but avoidable. | Unlock in `finally`; key `hashtextextended('organisation:s5-import:' \|\| O \|\| ':' \|\| P, 0)` (or similar); intents by `INSERT … ON CONFLICT DO NOTHING` then re-read; state transitions `UPDATE … WHERE state = 'running'`; record the direct/session-pooled connection premise. Optional: verify the lock (`pg_locks` for `pg_backend_pid()`) before each row. | No | **Yes** (except the optional check) |
| S5V-6 | MINOR | §6.2 S-4 tables, §6.6 | `GovernanceAttestedMembershipAuthority.php` `basis()` (`competence-kind-not-recognised`, `no-reason-given`); Q-S5-13 (i) (string reading of `RefusalReason`) | No default for an unlisted authority reason or domain-refusal string; "adding a case fails a test" cannot hold for a 45-case enum read as strings. | An unmapped value has undefined behaviour. | Default: run `failed` (fail closed), pinned by a test; list the two Membership-adapter reasons explicitly. | No | **Yes** |
| S5V-7 | MINOR | §6.1 steps 3, 5; §6.2 run states; §8 | `RegisterAttestationLookup.php:37-42`; `OrganisationCalendarQuery.php:58-71` (`Unavailable` vs `NotEstablished`) | §6.1 makes every C-1 `unknown` retryable, §8 makes `basis-not-established` a (final) refusal; `today()`'s two refusals are collapsed into one undefined `no-organisation-today`; whether a pre-check-refused run still marks a stale run `interrupted` is unstated. | Inconsistent implementation and tests. | One table for pre-check outcomes: C-1/GB-4 `boundary-not-closed` retryable, `basis-not-established` refused (not retryable until evidence changes); `Unavailable` retryable, `NotEstablished` refused; stale-run marking happens immediately after the lock is taken, before pre-checks. | No | **Yes** |
| S5V-8 | MINOR | §6.2 c0/c, release rule | `RecordAttestedMembership.php:38-45`; `DecideAndAppend.php:59-62, 84-88` | The release rule does not say that an exception (unknown outcome) never releases; the intent's fingerprint is not stored. | The S5P-1 class of bug can return through "release on error". | State: every S-4 refusal releases; no exception ever releases. Store S-4's fingerprint at freeze and assert it before each resend. Add test §5.13 (1), (4). | No | Wording: **Yes**; fingerprint check: no |
| S5V-9 | OBSERVATION | Q-S5-9 (b), §5.1 rule 6 | D-388 ("complete or supplemental" packages; "Already recorded" outcome); TC-3 (until MEM-12, already-recorded rows are Held); story PBDIGIT-433 "What" (lists "Already recorded" among validation outcomes) | Under (b), a complete corrected package Holds every row imported earlier from another package; S-5's validation never yields "Already recorded" (only S-4 does, within one P). | Operational load on D-414 (ii); a reader of the story expects otherwise. | Disclose in Q-S5-9 and in the story: corrections should be supplemental packages until correspondence resolution exists. | Disclosure attached to Q-S5-9 | No |
| S5V-10 | OBSERVATION | Q-S5-12 | D-441 (3) (bounds the recording date); D-205 (1); plan §6.2 domain table | The recommendation cites D-441 (3), which (b) also satisfies; under (b) `effective_date_after_decision_date` becomes reachable and must be a row outcome. | The Principal may read (a) as compelled by a decision. | Reframe (a) as a business choice; state the mapping change under (b). | Framing only | No |
| S5V-11 | MINOR | §6.7 | `TenantId.php:20-27` (no normalisation); `RootUnitIdentity.php:24` (`strtolower`) | O's canonical string form and the derivation's layer are unstated. | Different key bytes for one organisation (harmless for S-4 because intents freeze ids; S-3 falls back to the import origin). | O = lower-case UUID string; derivation in Application (precedent) or Infrastructure, never Domain. | No | No |
| S5V-12 | MINOR | §5.0, §5.1, §6.1, §6.5 | Rev 1 review §5.4 (lapsed term, D-345 literal); `ImportOrigin.php:13` (P ≤ 128) | Residue: V's `outcomes` order; `termEnd` before `referenceDate` (an already-lapsed membership) not stated; D-345 "start date unavailable" not used literally; the 56-character P limit's rationale is stale now keys are fixed-length; erasure in P breaks recompute; a few §2 line citations drifted (C-2 table is `:27-37`). | Small ambiguities. | Fix V order = P's row order; state the lapsed-term rule (import as recorded, per D-388/D-390) or ask; adopt the D-345 reason; restate or relax the P limit; add the erasure note. | No | No |
| S5V-13 | OBSERVATION | §1, §3, §6.2 | D-455; TC-4 (:108-115); D-414 ("the decision-record format is an S-5 plan item") | The intent store and run states are within D-455 as a correctness requirement, not resumption machinery; D-414's record format is deferred without saying so. | None if confirmed. | One sentence each in §3. | Confirmation (light) | No |

**Counts:** BLOCKER 0 · MAJOR 1 · MINOR 9 · OBSERVATION 3.

## 7. Decisions for the Principal

| Question | What the evidence supports |
|---|---|
| **Q-S5-5** | (a), blank name = absent. Supported (D-388, D-75; `PersonName.php:14-16`). |
| **Q-S5-6** | **(d)** is supported and is now sound in code (§5.1), subject to S5V-8's wording. |
| **Q-S5-7** | (a), conditional on the §6.3 vectors **after** S5V-2 is fixed; probe 1 shows the flags meet the subset. |
| **Q-S5-8** | (a) or (b); both traceable; business choice. |
| **Q-S5-9** | (b) supported (D-392 (4)(9), D-414 (ii), D-447); decide it **with** S5V-9's disclosure (complete re-submissions Hold earlier rows). |
| **Q-S5-10** | (a) supported (D-397, D-443 Q-G2/Q-G3); disclose that a later differing attestation blocks P's waiting rows for good. |
| **Q-S5-11** | (a) Held is better traced (D-414 (i) "contradictory values"); (b) remains defensible (D-388 invalid shape). |
| **Q-S5-12** | (a) is reasonable but not compelled (S5V-10); a business choice; (b) requires the mapping change. |
| **Q-S5-13** | (i) supported (baseline §4, D-408); (iii) only as Membership's own act. |
| **New** | None required. Light confirmation of the D-455 reading (S5V-13). |

## 8. Verdict

**APPROVE WITH CHANGES.** Strategic DDD, ownership, context map, D-455 scope and the integrity principle stand; both Rev 1 blockers are resolved in design and verified against the code.

**Mandatory before approval (plan text only):** S5V-1 (fail-closed exception policy), S5V-2 (JCS vector contradiction), S5V-3 (importer/note source; citation across runs), S5V-4 (step-5 conversion site), S5V-5 (unlock, namespaced key, conditional intent insert, CAS transitions, pooling premise), S5V-6 (defaults for unlisted reasons/strings), S5V-7 (pre-check outcome consistency), S5V-8 (release wording), and the test additions of §5.13.

**Optional / hygiene:** S5V-8's stored-fingerprint check, S5V-11, S5V-12, the lock-held check of S5V-5, and the disclosures S5V-9, S5V-10, S5V-13.

A further full independent review is not needed if the mandatory corrections are made as stated; a diff check of Rev 3 against this list suffices.

## 9. Statement of non-modification

This validation was read-only. The only file created is `docs/publicdigit/architecture/reviews/2026-11-30-pbdigit433-s5-plan-rev2-independent-validation.md`. The plan, the Rev 1 review, the inventory, the story, the decision register, code, tests, migrations, configuration and git state were not modified. No test, migration or database command was run. `php -r` probes ran against the installed autoloader and touched no project file. No `.env` or secret file was read.
