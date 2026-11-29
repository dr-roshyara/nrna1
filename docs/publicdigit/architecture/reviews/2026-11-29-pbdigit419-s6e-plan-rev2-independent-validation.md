# Independent validation: S-6e tactical design plan Rev 2 (PBDIGIT-419)

> **Validator:** an independent agent session (DDD architecture and requirements review). It did not write the plan (Session A) or the Rev 1 review. **Read-only:** this report is the only file written. **Date:** 2026-11-29.
> **Plan under validation:** `docs/plans/20261129-1516-s6e-calendar-recording-authority-tactical-design-plan.md`, CANDIDATE Rev 2, commit `45c404ca8` (Rev 1: `d296139b2`).
> **Status of this report:** evidence and recommendation only. It decides nothing and accepts nothing. Every decision stays with the Principal.

## 1. Scope
- Check that Rev 2 resolves the Rev 1 findings S6EP-1 … S6EP-14 (`docs/publicdigit/architecture/reviews/2026-11-29-pbdigit419-s6e-plan-independent-review.md`).
- Check Rev 2's claims against the code, the decision register and the S-6 plan. The author's explanations were not taken on trust.
- Validate the areas A–L of the commission, and say whether Rev 2 adds scope.
- **Out of scope:** S-5, MEM-12, S-7, S-6c-2b, the B0 slice (PBDIGIT-429), and any redesign of the approved `bool` contract (D-433).

## 2. Sources inspected
- **Plan:** Rev 2 in full, and Rev 1 §8 and its day-rule lines (`git show d296139b2:…`). `git show --stat 45c404ca8`: that commit changed only the plan, the Rev 1 review and the session log.
- **Rev 1 review, inventory, story:** `docs/publicdigit/backlog/PBDIGIT-419-s6-founding-registrar-first-sign-in-and-calendar-authority.md`, section "S-6e".
- **S-6 plan** `docs/plans/20261127-1730-s6-founding-registrar-bootstrap-and-calendar-authority-plan.md`: §14.3 (:190-195), §14.4 Q-1, §14.5 (:228-241), R-4 (:158).
- **Register** `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md` (REG). Rows read: D-167 (:1124), D-239 (:1677), D-356 (:2254), D-357 (:2255), D-366 (:2313), D-376 (:2352), D-381 (:2357), D-391 (:2411), D-416 (:2546), D-418 (:2548), D-426 (:2649), D-431 (:2680), D-433 (:2692), D-442 (:2746), D-449 (:2788), D-451 (:2800).
- **Organisation code** (`app/Contexts/Organisation/`):
  - `Application/Calendar/`: `Ports/CalendarAuthority.php`, `Ports/CalendarAct.php`, `Ports/ZoneRules.php`, `Ports/OrganisationClock.php`, `EstablishTimeZoneHandler.php`, `RecordEstablishedExistenceHandler.php`, `CalendarCommandOutcome.php`;
  - `Application/Published/OrganisationCalendarQuery.php`;
  - `Domain/Calendar/ZoneId.php`;
  - `Infrastructure/Calendar/PhpIanaZoneRules.php`, `Infrastructure/Calendar/OrganisationDatabaseClock.php`, `Infrastructure/OrganisationServiceProvider.php`.
- **Governance code** (`app/Contexts/Governance/`):
  - `Infrastructure/Organisational/`: `FoundingRegistrarRecordingAuthority.php`, `GovernanceDecisionLogCloser.php`, `PostgresGovernanceKnowledge.php`, `RoutedGovernanceKnowledge.php`, `GovernanceOrganisationalServiceProvider.php`, `InterimRootUnitsAsAt.php:11`;
  - `Application/Organisational/`: `AttestedMembershipAuthorityCheck.php`, `KnowledgeBoundaryQuery.php`, `KnowledgeBoundary.php`, `BoundaryReading.php`, `Ports/FoundingRegistrarRepository.php`, `Ports/FiledDocuments.php`, `Ports/RecordingAnswer.php`, `PublishedLanguage/GovernanceDays.php`;
  - `Domain/Organisational/`: `FoundingRegistrar.php`, `PersonRef.php`, `Day.php`.
- **Other code:**
  - `app/Contexts/Shared/Domain/ValueObjects/ActorId.php`;
  - `app/Contexts/Membership/Infrastructure/Adapters/Governance/GovernanceAttestedMembershipAuthority.php`;
  - `config/app.php:211-212`.
- **Tests and harness:**
  - `tests/Architecture/`: `OrganisationCalendarAuthorityAbsenceTest.php`, `OrganisationCalendarNoLegacyTimezoneTest.php`, `OrganisationPersonRecordCallerTest.php`, `GovernanceRecordingAuthorityBoundaryTest.php`, `GovernanceDayConversionGuardTest.php` (grep), `ArchitectureRatchetTest.php` (header and A-3), `baselines/published-language.json`;
  - `tests/Feature/Contexts/Organisation/Calendar/`: `OrganisationServiceProviderTest.php`, `TestRouting.php`;
  - `tests/Feature/Contexts/Platform/FoundingStep6EndToEndTest.php:1-140`;
  - `tests/Feature/Contexts/Membership/Organisational/MembershipPostgresTestCase.php`;
  - `tests/Support/PlatformPgIsolatedDatabases.php`;
  - `tests/Unit/Contexts/Governance/Infrastructure/Organisational/FoundingRegistrarRecordingAuthorityTest.php` (test names and assertions);
  - `tests/Unit/Contexts/Organisation/Calendar/Doubles/StubCalendarAuthority.php` (grep);
  - `scripts/testing/membership-pg.sh` (grep).
- **Strategic baseline:** `docs/publicdigit/architecture/publicdigit-strategic-ddd-baseline.md:154`; `…-rev3.md:133`.
- **Commands run, all read-only:**
  - `npm run engineering-path:classify -- <the 15 paths of plan §8>` printed **R2**. `git status --porcelain` gave the same count before and after.
  - `php -r` against the local PHP (8.5.11, tzdb 2026.3) to check `Etc/GMT+12` and the zone offset range (§5 D).
  - Greps.
- **Not done:** no test was run; no briefing was run. The "Principal DDD Architect's review … mandatory corrections 1–10", which Rev 2 cites (plan :14), was not found and was not inspected.

## 3. Executive summary
- **Rev 2 is a substantial and honest revision.**
  - The three Rev 1 MAJORs are addressed with named mechanisms (D-S1, the §5.4 table, Q-E2 recorded as a named exception).
  - The file:line citations re-checked are accurate.
  - The UTC−12 rule is mathematically correct, and it is conservative.
  - Rev 2 adds no scope beyond what the Rev 1 review asked for.
- **Resolution tally:** 12 of the 14 S6EP findings are resolved; 2 are partially resolved (S6EP-3, S6EP-13); none is unresolved.
- **New findings:** 1 MAJOR, 6 MINOR, 8 OBSERVATION. There is no BLOCKER.
- **The MAJOR (S6EV-1): the extraction weakens a guard without saying so.** D-S1 (A) moves the founding-registrar rule out of the only file that `GovernanceRecordingAuthorityBoundaryTest` scans. The D-391 (5) safeguard ("the bootstrap binding is never cited as authority") would then not cover the new `FoundingRegistrarEligibility` or `FoundingRegistrarQuery`. Under R-4 a guard is replaced, never weakened, and here it would be weakened.
- **Verdict: APPROVE WITH CHANGES.** The corrections are textual (§8) and need a Rev 2.1. Only S6EV-3 touches a Principal decision, and it extends D-S2 (a).

## 4. S6EP-1 … S6EP-14 resolution matrix
| ID | Rev 1 class | Rev 2 section | Status | Validation note |
|---|---|---|---|---|
| S6EP-1 | MAJOR | §5.2, §6 D-S1, §8, §9 | **Resolved** | The mechanism is named: extraction or a guarded copy, as an approval gate. GB-1's order of checks is kept. The classifier re-run gives R2 (confirmed). **A new gap arises from the resolution itself: S6EV-1.** |
| S6EP-2 | MAJOR | §6 Q-E2 | **Resolved** | Cites D-356, D-426 (1) and D-239; the rule goes through `ZoneRules::localDateOf`; the figure is corrected to about 26 h; the exception is limited in four ways and is not a precedent. The mathematics is verified in §5 D. |
| S6EP-3 | MAJOR | §5.4, §6 D-S2, §7.2 | **Partially** | The table exists and converts no exception into authority. But `ZoneRulesUnusable` is missing (S6EV-3), and the tests that rows 3 and 5 promise are absent from §7 (S6EV-4). |
| S6EP-4 | MINOR | §5.5, §8 | **Resolved** | Both absence sites and the three docblocks are listed. Each is replaced, none deleted. |
| S6EP-5 | MINOR | §6 Q-E2 "Existence act" | **Resolved** | The same rule applies to both acts, with no read of a zone. |
| S6EP-6 | MINOR | §7.1, §7.4 cases 5–6 | **Resolved** | Two organisations; both negative; "nothing recorded" (wording problem: S6EV-7). |
| S6EP-7 | MINOR | §7.4, §9 | **Resolved** | Harness, positive gate, skipped ≠ pass, routing (a confirmed unknown, with a stop condition), no open transaction. Refinements: S6EV-8, S6EV-9. |
| S6EP-8 | MINOR | §7.5, §5.5 | **Resolved** | All five faults asked for are added, plus faults 12 and 13. "Bootstrap never read" becomes structural. How fault 3 is detected is unspecified (S6EV-6). |
| S6EP-9 | MINOR | §1, §12 | **Resolved** | The objective is qualified; no hard-coded D-number remains. |
| S6EP-10 | OBS | §5.1 | **Resolved** | The departure from S-6 plan §14.3 (`PublishedLanguage/`) is disclosed, with its reason. |
| S6EP-11 | OBS | header :8 | **Resolved** | The Governance path is briefed separately (`MISSING_PACKAGE`). |
| S6EP-12 | OBS | §6 Q-E1 (a) | **Resolved** | The wording is honest: the authority day and the recorded instant are one moment; the boundary close reads the clock separately. |
| S6EP-13 | OBS | §5.4 last paragraph, §10 | **Partially** | The limit is disclosed in the plan, but not required in the published contract that future consumers read (S6EV-5). |
| S6EP-14 | OBS | §4, §10 | **Resolved** | The mutual published-language use and the concurrent B0 are stated. |

**New scope in Rev 2.** These paths are new relative to Rev 1 §8:
- `FoundingRegistrarEligibility.php` and `FoundingRegistrarRecordingAuthority.php`, both conditional on D-S1 = (A);
- `OrganisationServiceProviderTest.php`;
- a named caller-tripwire file.

Each is a direct consequence of S6EP-1, S6EP-4 or Q-E4. **No unrelated scope was added.** The query moved from `PublishedLanguage/` to `Application/Organisational/` (disclosed).

## 5. Validation A–L

### A. Boundaries
- **Ownership is correct.**
  - Organisation owns the port and the calendar facts (D-376; `CalendarAuthority.php:18-21`).
  - Governance owns the registrar record (`FoundingRegistrar.php`) and publishes the query (D-433 Q-1).
- **Access goes only through published language.**
  - The adapter will import `FoundingRegistrarQuery`, to be listed, and `GovernanceDays`, already listed (`published-language.json:5`).
  - A-3 allows exactly the listed types (`ArchitectureRatchetTest.php:21-22`).
  - Under Q-E1 (a), Organisation Application gains only its own Domain `Instant`.
- **No cross-context persistence.**
  - The query reads through Governance's own routed ports on the organisation's own database (`RoutedGovernanceKnowledge.php:22-24`; `GovernanceOrganisationalServiceProvider.php:34-47`).
- **No Identity import.**
  - §5.5 makes this structural for the Organisation adapter. Wording: the adapter will also import Shared `TenantId` and `ActorId`, so "only Governance published language and Organisation Application/Domain types" should add "and Shared".
- **The bootstrap binding is never authority.**
  - This holds for the Organisation adapter.
  - It is **not** kept for the Governance side once the rule is extracted (S6EV-1). `GovernanceRecordingAuthorityBoundaryTest.php:19` fixes `ADAPTER` to `FoundingRegistrarRecordingAuthority.php` alone, and its two tests (:36-49) scan only that file.

### B. D-S1 extraction (`FoundingRegistrarEligibility`)
- **The shared invariant is identified correctly.** Compare S-6 plan §14.4 Q-1 ("a founding registrar is recorded; this is its holder; the day is not before its start; its documents are filed") with D-433 Q-1's wording. Neither includes the office. Excluding the office check from the query is faithful to both.
- **GB-1 behaviour is preserved by the two-step split.** `holderOf` → the office check (kept in the authority) → `commencedAndFiled` reproduces `FoundingRegistrarRecordingAuthority.php:44-61` exactly:
  - no registrar → Undetermined (:45-46);
  - another holder → Refused (:48-49);
  - office → Refused (:51-52), still ahead of the day check;
  - day before `from` → Refused (:54-55);
  - statutes, then the naming decision → Undetermined (:57-60);
  - otherwise → Authorised with the evidence string (:63-70).
  The answer kinds and reason strings are pinned, and "office wins over a day before `from`" is named.
- **The characterisation tests are adequate, with gaps** (S6EV-10):
  - The existing `FoundingRegistrarRecordingAuthorityTest` asserts kinds and some reason substrings only. Rev 2 should say it extends this test.
  - The read-sequence pins should also cover "no `isFiled` read after a day-before-`from` refusal", and "the naming decision is not read when the statutes are unfiled".
- **The query's different semantics** (no office check; close first; `bool`) are correct per D-433. They must be stated in the query's published docblock (S6EV-5).

### C. Q-E1, the captured instant
- **The contract is coherent.** Both handlers already read `$at` once before `mayRecord` (`EstablishTimeZoneHandler.php:36-44`; `RecordEstablishedExistenceHandler.php:37-45`). Passing it on adds no read.
- **It is testable.** §7.2 checks "one `now()` call", the call order, and the doubles.
- **It is specified, except for one nuance.** The Governance close reads "as known now" (`KnowledgeBoundaryQuery::asKnownNow`, :26-33), slightly after `$at`. The knowledge state is therefore the later moment's, while the day is `$at`'s. Rev 2's honest wording (S6EP-12) covers this; it is harmless, because filing is append-only.

### D. Q-E2, the UTC−12 (`Etc/GMT+12`) rule, verified
- **Sign convention.** `Etc/GMT+12` is UTC−12 (POSIX inversion). Checked with local PHP:
  - `2026-03-10T11:59:59Z` gives `2026-03-09 23:59:59 -12:00`;
  - `12:00:00Z` gives `2026-03-10 00:00:00 -12:00`.
  The plan uses it correctly (§5.3 step 2; §6 Q-E2 "(UTC−12, the earliest local date on Earth)"), and §7.2's boundary pair is correct.
- **It is conservative.**
  - The local date is non-decreasing in the UTC offset at a fixed instant. So for every zone with an offset ≥ −12, the local date ≥ the UTC−12 date.
  - Hence: UTC−12 date ≥ `from` ⇒ every zone's date ≥ `from`. **The rule never accepts before commencement in any zone.**
  - Across all `ALL_WITH_BC` identifiers that PHP can construct, current offsets range from −12 (`Etc/GMT+12`) to +14 (`Etc/GMT-14`; the plan's `Pacific/Kiritimati` is +14 too), on both 2026-11-29 and 2026-06-29.
- **The delay figure is accurate.** "Up to about 26 hours" is exact (14 − (−12)). Kiritimati enters 2026-03-10 at `2026-03-09T10:00Z`, and UTC−12 enters it at `2026-03-10T12:00Z`: a gap of 26 h.
- **The zone is available, with a caveat.**
  - `Etc/GMT+12` is in `ALL_WITH_BC`, but **not** in PHP's default `listIdentifiers()`.
  - `PhpIanaZoneRules::isKnown` uses `ALL_WITH_BC` (:37), so the claim (plan :38) holds.
  - The adapter therefore depends on that flag. If the flag changed, the adapter's `localDateOf` would throw `ZoneRulesUnusable` (S6EV-3).
- **The exception is narrow enough.** It is limited to:
  1. this check and these two acts;
  2. a narrow override of D-356 and D-426 (1), with D-239;
  3. `ZoneRules` only;
  4. not a precedent, and never a fallback for `today()`.
- **The decisions are named correctly.**
  - D-356 (REG:2254) "No informal or temporary date conversion".
  - D-426 (1) (REG:2649) concerns consumers of `today()` ("no UTC or server date", "no other conversion"). The adapter never calls `today()`, so the conflict is one of principle, as the plan says.
  - D-239 (REG:1677) binds **Membership** in its text ("Membership must not … use UTC as a universal substitute"). Naming it is over-inclusive but harmless (S6EV-14).
- **The same rule applies to both acts.** It is still **explicitly unapproved**: plan :127, :137, :147.
- **Optional:** "not a precedent" could be made executable with an Architecture assertion that the literal `Etc/GMT+12` appears only in the adapter (S6EV-13).

### E. Q-E3 against D-381 and D-449
D-381 (REG:2357) names the registrar for both acts. D-449 (REG:2788) leaves D-381 "not changed" and defers only the existence **flow**. So Q-E3 (a) is a confirmation, and (b) would add a restriction that no decision names. The plan's framing is correct.

### F. Q-E4, tripwire adequacy
- **Today no caller exists.** A grep of `app/` and `routes/` for `EstablishTimeZone|RecordEstablishedExistence` (word-bounded) finds only the two handlers, the two commands, and `Ports/CalendarAct.php`.
- **The tripwire itself is adequate in kind.** It is a text scan, comments stripped, string literals included, as `OrganisationPersonRecordCallerTest.php:27-52`. Any route, controller, job or console command that names a handler or a command is caught. During S-6e, a calendar command can reach a production caller only through a name the scan sees.
- **Defect (S6EV-2): the allow-list is incoherent.**
  - The patterns `EstablishTimeZone` and `RecordEstablishedExistence` are also the **enum cases** of `CalendarAct` (`CalendarAct.php:10-11`).
  - The adapter itself must name `CalendarAct::EstablishTimeZone` / `::RecordEstablishedExistence` to answer per act (§5.3 step 1).
  - The listed exemptions are "the handlers, their commands and the provider". They omit `CalendarAct.php` and the adapter, and the provider does not name these types today.
  - As written, the first GREEN fails, or the allow-list is widened ad hoc.

### G. Q-E5, close then read
- **The decisions settle it.** D-357 and D-366 (REG:2255, :2313) settle "close, then read". The published precedent closes first (`AttestedMembershipAuthorityCheck.php:20-21`, :46, :65).
- **The transaction restriction is real, and it is enforced twice:**
  - `PostgresGovernanceKnowledge.php:51-52` throws `\LogicException` before the closer is even reached;
  - `GovernanceDecisionLogCloser.php:36-37` throws it again.
  Rev 2 cites only the second (minor).
- **Coverage is partial.**
  - Present: "close before first read" (call order on fakes); "not closed → `false`"; fault 8.
  - Missing: §5.4 row 3 promises "a test proves it", but no §7 entry tests the propagation from inside a transaction, which needs the real connection (S6EV-4). §7.4 states the precondition only.

### H. D-S2 and the §5.4 exception table
- **No row converts an exception into authority.** Rows 3, 4, 6 and 8 propagate. Row 7 (iii) is offered but is explicitly not recommended. Fault 9 tests both "→ `true`" and "→ `false` where propagate is decided".
- **Store failure (row 7) (i) "propagate" is precedent-consistent.** `GovernanceAttestedMembershipAuthority.php:47-57` catches nothing.
  - Consequence to disclose: under (i), a Governance outage surfaces from the calendar command as an exception, not as `CalendarCommandOutcome::Unavailable`. The handler docblocks promise "A store failure → Unavailable" (`EstablishTimeZoneHandler.php:21`) for the calendar store only.
  - Option (ii) would add a new declared exception type and a new handler `catch`, which means a path outside §8 (S6EV-12).
- **Tenant mismatch (row 4) propagates.** The source is concrete: the query's first act, the close, calls `connectionFor($organisation)` (`RoutedGovernanceKnowledge.php:24`).
  - The handler's clock reads the **routed** organisation, not the command's `TenantId` (`OrganisationDatabaseClock.php:33-35`). So the adapter **is** reached in E2E case (6), and the case exercises the adapter path.
- **Integrity (row 6) propagates.** `FoundingRegistrar.php:36-43`, `InconsistentStoredRecord`.
- **Boundary not closed (row 2) → `false`.** This is approved semantics plus the disclosed limit (see I).
- **Row 5 claim: verified, and stronger than stated.**
  - `ActorId` refuses `empty(trim($value))` (`ActorId.php:11-12`). That is `''`, whitespace and also `"0"` (PHP `empty("0")`).
  - `PersonRef` refuses only `trim($value) === ''` (`PersonRef.php:12-13`).
  - So every string an `ActorId` can hold is a valid `PersonRef`, and row 5 cannot occur from the adapter. The query's own `\InvalidArgumentException` on an empty ref (§5.1 step 1) is therefore reachable only by a different future consumer.
- **Missing row (S6EV-3).** `ZoneRulesUnusable` is thrown by the adapter's own `ZoneRules::localDateOf` (`ZoneRules.php:24-27`; `PhpIanaZoneRules.php:44-45`, :52-53). It is an Organisation-declared operational failure. `today()` maps it to `Unavailable` (`OrganisationCalendarQuery.php:83-86`). Rev 2's table would let it fall under row 8 ("programming or invariant error → propagates"), which misclassifies a declared operational failure.
- **`GovernanceDays::dayOf` cannot throw.** Its `\InvalidArgumentException` is unreachable after a successful `localDateOf`, which already bounds the year to 1 … 9999 (`PhpIanaZoneRules.php:52`).

### I. The published query's `bool` result
- **The `bool` is faithful to the decisions.** D-433 Q-1 and S-6 plan §14.4 approve `isFoundingRegistrar(TenantId, string, int): bool`. It must not be redesigned here, and Rev 2 does not redesign it.
- **The collapse is real.**
  - Boundary not closed is transient, and a retry may succeed (`KnowledgeBoundaryQuery.php:16-17`).
  - Undetermined (no registrar; a document unfiled) "waits" (D-167; `FoundingRegistrarRecordingAuthority.php:46`, :59).
  - Refused is final for that day.
  All three become `false`.
- **It is contained in this slice.** With the Q-E4 tripwire, no production code calls the commands, so no user-facing behaviour depends on the distinction. **Accept for this slice: not a blocker.**
- **It is not documented for future consumers (S6EV-5).**
  - The precedent states consumer obligations in the published class's docblock (`AttestedMembershipAuthorityCheck.php:27-47`).
  - Rev 2 records the limit only in the plan.
  - The more dangerous misreading is the opposite one: a later consumer might treat `true` as **recording authority**. The query deliberately skips the office check, which `RecordingAuthorityPort` enforces (`FoundingRegistrarRecordingAuthority.php:51-53`).
  - Mandatory, no redesign: the query's docblock states (1) the collapse of transient, undetermined and refused; (2) "not a recording authority, no office check, never a substitute for `RecordingAuthorityPort`"; (3) "ask outside any transaction"; (4) which exceptions propagate.
- **A decision trigger, not a decision now.** If S-6e-2 or S-6c-2b needs "retry later" separately from "not authorised", a richer answer is a contract change, and the Principal decides it at that gate.

### J. Isolation and end to end
- **Isolated PostgreSQL.** The plan names `scripts/testing/membership-pg.sh`: podman, 127.0.0.1, random port and password (:8, :56-60, :79-80).
- **Positive confirmation.** It is required, but the plan cites the weak check. `isIsolatedRun` only tests that an environment variable is non-empty (`PlatformPgIsolatedDatabases.php:39-42`). The positive check is:
  - `MembershipPostgresTestCase::setUpTraits` (current_database, plus the `system_identifier` captured at container start);
  - `PlatformPgIsolatedDatabases::register` (:62-63);
  - the script's evidence (`membership-pg.sh:84`, :100).
  See S6EV-8.
- **Skipped ≠ pass.** Required (§7.4).
- **Two organisations.** Case (5).
  - Founding both through step 6 needs both ids in `PLATFORM_SYNTHETIC_PILOTS`. The existing harness allow-lists only `$this->a` (`FoundingStep6EndToEndTest.php:92`); a small, test-only adjustment.
  - **"Nothing recorded in either database" is false by design.** The close writes `gov_decision_log_heads`: an INSERT … ON CONFLICT and an UPDATE of `closed_through` (`GovernanceDecisionLogCloser.php:42`, :59), in the routed database. The assertion must name the facts that must be absent (S6EV-7).
- **Routing to `operational`.** A confirmed unknown with a stop condition (acceptable). A test double, `TestRouting`, exists (`tests/Feature/Contexts/Organisation/Calendar/TestRouting.php`); the plan should say whether it is allowed in this end-to-end test (S6EV-9).
- **No open transaction; `today()`; refusals; tenant mismatch.** All specified (cases 1–6).
- **Fixed clock (case 3).** It replaces `OrganisationDatabaseClock` in the container. A future `from` would keep the production clock (S6EV-9).
- **The no-production-caller guarantee** rests on the tripwire (F).

### K. Planted faults
| Fault | Detected by |
|---|---|
| 1 | every negative case |
| 2 | the 11:59:59 / 12:00:00 pair (verified in D) |
| 4 | the binding guard |
| 5 | the tripwire |
| 6, 7 | `FoundingRegistrarQueryTest` |
| 8 | the call order on fakes |
| 9 | the §5.4 row tests |
| 10 | the unit "same `TenantId`" test and E2E case 5 |
| 11 | spies on the handler order |
| 12 | the characterisation "office mismatch" test |
| 13 | the Architecture assertion |

- **Fault 3 (hand-written offset arithmetic) has no specified detector (S6EV-6).**
  - It is labelled "(Architecture)", but no existing guard forbids `DateTimeZone`, `setTimezone` or offset arithmetic in Organisation.
  - §5.5 points to `OrganisationCalendarNoLegacyTimezoneTest`, which checks only the legacy column (:76) and already scans all of `app/Contexts/Organisation` (:70-73), so "extend its scan" is moot.
  - A correct hand-written `−12 h` gives the same results as the real `PhpIanaZoneRules`, so the date cases cannot see it either.
- **Restoration evidence.** "Reverted; recorded" (§7.5) implies, but does not require, evidence of the green re-run after the revert. The plan should require, per fault, the failing test's name and the green re-run (S6EV-10).
- **Missing fault (optional):** the query reads the boundary but ignores a not-closed answer.

### L. Scope and risk
- **R2 is justified.** The classifier re-run on the 15 §8 paths printed R2, with the same per-path tiers as §8.
- **No R3 path and no migration.** No unrelated context is touched; Identity only through the `ActorId` value.
- **Paths to add to §8:**
  - `tests/Architecture/GovernanceRecordingAuthorityBoundaryTest.php` (R2; S6EV-1);
  - the "no hand-written conversion" guard, if it becomes a file (S6EV-6);
  - the conditional exception type under D-S2 (a)(ii) (S6EV-12).
- **Concurrent B0.** PBDIGIT-429 is Membership tests only (D-451 (3)). The plan checks the shared baselines before merge (§10), and S-6e claims unchanged ratchet ceilings. Adequate.
- **Stop conditions (§9).** Adequate; the list in §9 already includes the generic "a path outside §8".

## 6. New findings register
| ID | Severity | Plan § | Evidence | Consequence | Required correction | Principal? |
|---|---|---|---|---|---|---|
| S6EV-1 | **MAJOR** | §5.2, §5.5, §8 | `tests/Architecture/GovernanceRecordingAuthorityBoundaryTest.php:19` (`ADAPTER` = the G-1 file only), :36-49; D-391 (5) (REG:2411) | Under D-S1 (A) the rule's code moves into `FoundingRegistrarEligibility`, and the new published `FoundingRegistrarQuery` is added. The D-391 (5) guard (no Identity, Platform, Bootstrap or Claim; Governance and Shared imports only) covers neither. The safeguard is silently weakened, contrary to R-4's "replace, never weaken" | Extend the guard to scan the G-1 file, `FoundingRegistrarEligibility` and `FoundingRegistrarQuery` (replace, never delete). List the test in §8 (R2). Add a planted fault: "the eligibility rule imports Identity or a bootstrap type" | No |
| S6EV-2 | MINOR | §5.5 caller tripwire; §7.5 fault 5 | `CalendarAct.php:10-11` (enum cases named `EstablishTimeZone`, `RecordEstablishedExistence`); §5.3 step 1 (the adapter names the cases); `OrganisationPersonRecordCallerTest.php:16-25`, :46 (word-bounded match) | The allow-list (handlers, commands, provider) omits `CalendarAct.php` and the adapter. The tripwire fails at GREEN, or is widened ad hoc | State the exact patterns and the exact allow-list. Either match only the handler class names (as the precedent), or include `CalendarAct.php` and the adapter explicitly | No |
| S6EV-3 | MINOR | §5.4, §6 D-S2 (a) | `ZoneRules.php:24-27`; `PhpIanaZoneRules.php:37`, :44-45, :52-53; `OrganisationCalendarQuery.php:83-86`; `Etc/GMT+12` only in `ALL_WITH_BC` (checked) | The adapter's own `ZoneRulesUnusable` is missing from the table. It falls under row 8 ("programming error") although it is a declared operational failure, which `today()` maps to `Unavailable` | Add a row. Put its treatment in D-S2 (a) alongside the store failure (propagate, map to `Unavailable`, or other), with a test | **Yes** (as part of D-S2 (a)) |
| S6EV-4 | MINOR | §5.4 rows 3, 5; §7.1 to §7.4 | §5.4 row 3 "a test proves it", row 5 "A test pins it"; §7.2 lists rows 1–2, 4, 6, 7, 8 only; `PostgresGovernanceKnowledge.php:51-52`; `GovernanceDecisionLogCloser.php:36-37` | Two promised tests have no place in the matrix. Row 3 needs a real connection, because a fake cannot raise it | Add to §7: a PostgreSQL test where the act inside an open transaction propagates `\LogicException` and nothing is recorded; and a unit test that row 5 is unreachable (an `ActorId` refuses what a `PersonRef` refuses) | No |
| S6EV-5 | MINOR | §5.1, §5.4 (`bool` limit) | `AttestedMembershipAuthorityCheck.php:27-47` (precedent: consumer obligations in the published class); `FoundingRegistrarRecordingAuthority.php:51-53` (office) | The limit lives only in the plan. A future consumer may read `false` as final, or `true` as recording authority, although the office is deliberately unchecked | Require the query's docblock to state: (1) the collapse of transient (boundary not closed), undetermined (D-167) and refused into `false`; (2) not a recording authority, no office check; (3) ask outside any transaction; (4) which exceptions propagate. No contract change | No |
| S6EV-6 | MINOR | §5.5 "No hand-written conversion"; §7.5 fault 3 | `OrganisationCalendarNoLegacyTimezoneTest.php:70-76` (legacy column only; already scans Organisation); no guard against `DateTimeZone` in Organisation (grep `tests/Architecture`) | Fault 3 may not turn anything RED; "extend its scan" does nothing | Specify the detector: a spy `ZoneRules` asserting `localDateOf` is called exactly once with `ZoneId('Etc/GMT+12')` and `$at`, and a sentinel date that alone decides the day passed to the query. Optionally a named Architecture text guard (`DateTimeZone`, `setTimezone`) listed in §8 | No |
| S6EV-7 | MINOR | §7.4 cases 2–6 ("nothing recorded … in **either** database") | `GovernanceDecisionLogCloser.php:42`, :59 (the close writes the head row in the routed database); `FoundingStep6EndToEndTest.php:92` (allow-list = one organisation) | The assertion contradicts designed behaviour. The test fails, or is weakened ad hoc. Two organisations cannot both pass the Q-8 gate as the harness stands | Define it as "no time-zone history row, no established-existence row, and no Governance fact recorded" (the boundary head excepted). State that both ids are allow-listed in the test's child environment | No |
| S6EV-8 | OBSERVATION | §7.4 isolation gate | `PlatformPgIsolatedDatabases.php:39-42` (environment variable only) against :62-63 and `MembershipPostgresTestCase.php:29-41` (`system_identifier`); `membership-pg.sh:84`, :100 | The gate is right, but it cites the weak check | Name the identity guard and the recorded `system_identifier` as the positive evidence | No |
| S6EV-9 | OBSERVATION | §7.4 routing; case (3) | `tests/Feature/Contexts/Organisation/Calendar/TestRouting.php`; `OrganisationDatabaseClock.php:33-44` | An implementer could substitute the routing double or a fixed clock and still claim "through the production container" | State whether `TestRouting` is allowed (the evidence suggests not, for the end-to-end case). Consider a future `from` instead of a fixed clock | No |
| S6EV-10 | OBSERVATION | §5.2, §7.1, §7.5 | `tests/Unit/Contexts/Governance/Infrastructure/Organisational/FoundingRegistrarRecordingAuthorityTest.php` (kinds and reason substrings) | The characterisation base is not named. Some read-sequence pins are missing. Restoration evidence for planted faults is implicit | Extend the existing test. Pin "no `isFiled` after a day-before-`from` refusal" and "naming not read when statutes are unfiled", and the exact Authorised evidence. Per fault, record the RED test and the green re-run | No |
| S6EV-11 | OBSERVATION | ES-004.3 sync | `PBDIGIT-419-…md`, S-6e section: still "CANDIDATE Rev 1", review unchecked; `45c404ca8` did not touch the story | Lifecycle drift | Update the story's S-6e checklist at the next Session A sync | No |
| S6EV-12 | OBSERVATION | §6 D-S2 (a)(ii); §8 | `CalendarCommandOutcome.php:20`; `EstablishTimeZoneHandler.php:55-64` (catches only the calendar store) | Option (ii) needs a new exception type and handler catches. These are paths outside §8, which is itself a stop condition | List the conditional path(s) under D-S2 (a)(ii). Disclose that under (i) a Governance outage surfaces as an exception, not as `Unavailable` | No |
| S6EV-13 | OBSERVATION | §6 Q-E2 scope (4) | — | "Not a precedent" is declarative only | Optional: an Architecture assertion that the literal `Etc/GMT+12` appears only in the adapter | No |
| S6EV-14 | OBSERVATION | §6 Q-E2 | REG:1677 (D-239: "Membership must not …") | D-239's text binds Membership. Naming it as overridden is over-inclusive but harmless | Optional wording: "D-239 as the basis D-426 (1) cites" | No |
| S6EV-15 | OBSERVATION (outside S-6e) | — | Local PHP 8.5.11 (system tzdb): `ALL_WITH_BC` lists `leapseconds` and `tzdata.zi`, which `new \DateTimeZone` refuses. `PhpIanaZoneRules::isKnown` would accept them (:37) | A pre-existing P2 matter, environment-specific, not verified on the project's runtime PHP | **Outside this commission:** a backlog item is recommended, rather than extending S-6e | No |

**Counts:** BLOCKER 0 · MAJOR 1 · MINOR 6 · OBSERVATION 8 (one of them outside S-6e).

## 7. Decisions still for the Principal (what the evidence supports; nothing is decided here)
- **Q-E1:** the evidence supports **(a)**. It needs no new read, the handlers already hold `$at`, and the callers are enumerated (`StubCalendarAuthority` is the only double).
- **Q-E2:** the evidence supports **(a)**, recorded as the named, single-purpose exception, for both acts.
  - The mathematics holds: conservative, with a delay of at most 26 h.
  - The four limits are adequate.
  - (b) can accept up to 12 h early.
  - Under (c), the actor chooses the zone that decides their own authority.
- **Q-E3:** the evidence supports **(a)** as a confirmation (D-381, D-449).
- **Q-E4:** the evidence supports **(a)**, with the S6EV-2 correction.
- **Q-E5:** the evidence supports **(a)** as a confirmation (D-357, D-366; precedent).
- **D-S1:** the evidence supports **(A)**. It is faithful to S-6 plan §14.4 ("reuses that rule"), and the two-step split keeps GB-1's order. It is conditional on the characterisation tests and the S6EV-1 guard extension.
- **D-S2 (a):** the evidence supports **(i) propagate**, as the S-4 precedent does. **Extend the decision to cover `ZoneRulesUnusable` (S6EV-3).** The Principal should know that under (i) an outage is an exception from the command, not `Unavailable`. Option (iii) is not supported: it disguises an outage as a refusal.
- **D-S2 (b):** the evidence supports **propagate**, consistent with `today()` (`OrganisationCalendarQuery.php:27`) and I-6.
- **Approval of Rev 2 (with Rev 2.1 corrections) and the next free D-number** at the time of the act.

## 8. Verdict
**APPROVE WITH CHANGES.**

**Mandatory before the Principal authorises implementation** (a Rev 2.1; all textual, no redesign):
1. S6EV-1: extend `GovernanceRecordingAuthorityBoundaryTest` to the extracted rule and the query; list it in §8; add a planted fault.
2. S6EV-2: exact tripwire patterns and allow-list.
3. S6EV-3: add the `ZoneRulesUnusable` row and fold it into D-S2 (a).
4. S6EV-4: add the row 3 and row 5 tests to §7.
5. S6EV-5: require the query's docblock to state the consumer obligations.
6. S6EV-6: specify fault 3's detector.
7. S6EV-7: correct the "nothing recorded" assertion and the two-organisation allow-list.

**Optional:** S6EV-8 … S6EV-14. S6EV-15 belongs in a separate backlog item and is not part of this slice.

The design is sound. The boundaries, the dependency direction, the day rule, the exception policy and the sequencing are faithful to D-376, D-381, D-391 (5), D-416, D-433, D-442 and D-449. The corrections close evidence gaps; they change no architecture.

## 9. Statement of non-modification
This validation modified no plan, story, decision record, code, test, baseline or configuration. It wrote only this file.
- **It ran no test, no migration and no briefing.**
- **It ran these read-only commands:** the risk-tier classifier, `php -r` time-zone checks, `git show`, `git log`, `git status`, `grep` and `sed -n`.
- **It made no git state change.**
- **It read no `.env` or secret file.**
