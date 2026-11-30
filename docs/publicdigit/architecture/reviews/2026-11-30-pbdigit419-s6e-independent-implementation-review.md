# PBDIGIT-419 S-6e — independent implementation review

- **Reviewer:** independent agent session (did not author the code; author is "Session A")
- **Mode:** read-only, except for writing this one report
- **Date:** 2026-11-30
- **Branch:** `organisation/s6e-calendar-recording-authority` (worktree `../nrna1-s6e`)
- **HEAD:** `8634ebe61` · **Base (before any S-6e code):** `8353092e1`
- **Spec:** plan `docs/plans/20261129-1516-s6e-calendar-recording-authority-tactical-design-plan.md` (APPROVED Rev 2.1), decision D-452 (`docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md`, the `| D-452 |` row)

## 1 Scope

The review covers the ten commits `bc25f21dd … 8634ebe61` (`git log 8353092e1..HEAD`). These are the production code under `app/`, the tests under `tests/`, the evidence under `docs/publicdigit/organisation/evidence/2026-11-29-pbdigit419-s6e/`, and the developer guide `developer_guide/organisation/05_s6e_calendar_recording_authority.md` with its index. The commits are judged against D-452 (Q-E1 … Q-E5, D-S1 A, D-S2 (a)/(b), the `bool` query with its documented obligations), plan Rev 2.1 §3, §5, §7, §8 and §9, and the project rules (CLAUDE.md, `.claude/CLAUDE.md`).

The review does not cover the plan's own design, which is already approved. It also does not cover the PostgreSQL harness: I ran no database, so every PostgreSQL result below is "the evidence says", not "I ran".

## 2 Sources inspected and commands run

**Read:**
- `git diff 8353092e1..HEAD -- app tests` (complete).
- The full text of:
  - `GovernanceFoundingRegistrarCalendarAuthority.php`, `FoundingRegistrarQuery.php`, `FoundingRegistrarEligibility.php` and `FoundingRegistrarRecordingAuthority.php` (before and after);
  - both P1 handlers, `CalendarAuthority.php`, `OrganisationServiceProvider.php`, `PhpIanaZoneRules.php` and `GovernanceDays.php`;
  - `PersonRef.php`, `ActorId.php`, `KnowledgeBoundaryQuery.php` and `Platform/Infrastructure/Queue/EstablishOrganisationContext.php`;
  - the Governance migrations `2026_11_19_400100_…organisational_record.php` (table `gov_founding_registrars` and trigger `gov_recorded_once`) and `2026_11_27_400500_…filed_documents.php`;
  - `phpunit.membership-pg.xml` (base and branch: identical).
- All new and changed tests, and evidence files 01 … 08 (including the `run.txt`, `suite.exit` and the head and tail of `suite.txt` of 07b, 07c and 08b … 08e).
- The developer guide 05 and its index.

**Ran (inside the worktree, no configuration, no database):**

| Command (`php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php …`) | Result I observed |
|---|---|
| `tests/Unit/Contexts/Organisation` | OK (160 tests, 461 assertions) |
| `tests/Unit/Contexts/Governance/Application/Organisational/FoundingRegistrarEligibilityTest.php` | OK (6, 23) |
| `…/FoundingRegistrarQueryTest.php` | OK (13, 20) |
| `tests/Unit/Contexts/Governance/Infrastructure/Organisational/FoundingRegistrarRecordingAuthorityTest.php` | OK (27, 65) |
| `tests/Architecture/OrganisationCalendarAuthorityBindingTest.php` | OK (5, 15) |
| `tests/Architecture/OrganisationCalendarCallerTest.php` | OK (1, 1) |
| `tests/Architecture/OrganisationCalendarConversionGuardTest.php` | OK (2, 2) |
| `tests/Architecture/GovernanceRecordingAuthorityBoundaryTest.php` | OK (6, 29) |
| `tests/Architecture/ArchitectureRatchetTest.php` (`-d memory_limit=-1`) | OK (20, 1363) |
| `tests/Architecture/GovernanceOrganisationalPurityTest.php` | OK (5, 6) |
| `tests/Architecture/OrganisationCalendarNoLegacyTimezoneTest.php` | OK (2, 8) |

**Also run:**
- `php -r` checks:
  - `Etc/GMT+12` is in `DateTimeZone::listIdentifiers(ALL_WITH_BC)`: `true`.
  - 2027-03-01T11:59:59Z in `Etc/GMT+12` is `2027-02-28T23:59:59-12:00`.
  - 2027-03-01T12:00:00Z in `Etc/GMT+12` is `2027-03-01T00:00:00-12:00`.
- Read-only `git` and `grep` commands.

**No fault was planted.** All sensitivity judgements below are reasoning, or they restate what the evidence says.

## 3 Executive summary

The production change is small, closely follows D-452 and is correct.
- **Q-E1:** the port takes the handler's `Instant`.
- **Q-E2:** the authority day is `ZoneRules::localDateOf(Etc/GMT+12, $at)` → `GovernanceDays::dayOf`. The sign is correct, and the 11:59:59/12:00:00 boundary and the 26-hour window are correct.
- **Q-E3:** both acts are authorised.
- **Q-E4:** a caller tripwire is in place.
- **Q-E5:** the query closes the boundary, then reads; not closed → `false`; the `\LogicException` propagates.
- **D-S1 A:** the extraction preserves behaviour. A line-by-line comparison shows identical checks, order, reasons, evidence text and reads.
- **D-S2:** nothing is caught anywhere in the new path, and the handlers ask before any repository access, so failing closed is real.
- **Boundaries:**
  - Organisation's Domain and Application import nothing of Governance.
  - The adapter imports only published language: `FoundingRegistrarQuery` (newly listed) and `GovernanceDays`.
  - The ratchet stays green.
- **Unit tests and planted faults:** the evidence is credible.

**Problems:**
- **MAJOR (one): the regression claim (08) overstates its coverage.** The "full isolated PostgreSQL suite" configuration has no Organisation test suite. As a result, none of the existing Organisation PostgreSQL feature tests, and not even S-6e's own end-to-end test, ran in the base/branch comparison (809 = 809 tests). That includes `PostgresPeopleWiringTest`, which resolves through the changed `OrganisationServiceProvider`. Plan §7.6 requires an Organisation PostgreSQL regression.
- **Lesser findings:**
  - Plan §5.3 says "any other act → false", but the adapter ignores `$act` (fail-open if the enum grows).
  - The eligibility rule's API shape differs from the approved two-step design, and this is not disclosed.
  - The stated reason why plan §7.4 case (4) cannot be built is factually wrong.
  - The conversion guard is narrower than its name suggests.

**Verdict: ACCEPT WITH CHANGES** (§8).

## 4 Spec conformance matrix

| Item | Implemented? | Evidence (branch HEAD) |
|---|---|---|
| Q-E1 (a): `mayRecord(…, Instant $at)`; handlers pass the instant they read; one clock read | Yes | `Organisation/Application/Calendar/Ports/CalendarAuthority.php:29`; `EstablishTimeZoneHandler.php:38, :44`; `RecordEstablishedExistenceHandler.php:38, :44`; tests `…HandlerTest::test_s6e_the_authority_is_asked_with_the_one_instant…` (clock `calls === 1`, `asked[0][3]`) |
| Q-E2 (a): date of `$at` in `Etc/GMT+12`, only via `ZoneRules::localDateOf`, then `GovernanceDays::dayOf`; both acts; named exception | Yes | `Organisation/Infrastructure/Calendar/GovernanceFoundingRegistrarCalendarAuthority.php:43, :54-55`; docblock :26-31 names the exception and its non-precedent status; sign verified (§2) |
| Q-E3 (a): both acts authorised | Yes (see S6EI-2) | adapter :51-57 (no act distinction); test `test_both_calendar_acts_are_answered_by_the_same_rule_and_the_same_day` |
| Q-E4 (a): caller tripwire over `app/` and `routes/`, handler class names, exact allow-list | Yes | `tests/Architecture/OrganisationCalendarCallerTest.php:19-24, :27-51` (allow-list = the two handler files; the provider does not name them, so plan §5.5's conditional entry is correctly unused) |
| Q-E5 (a): close, then read; not closed → `false`; inside a transaction → `\LogicException` propagates | Yes | `Governance/Application/Organisational/FoundingRegistrarQuery.php:52-56`; unit test `test_a_boundary_not_closed_is_false_and_nothing_is_read`; `\LogicException` only in the end-to-end test case (7) (evidence 07b) |
| Malformed input → `\InvalidArgumentException` before any read | Yes | `FoundingRegistrarQuery.php:49-50`; tests `test_an_empty_person_ref…`, `test_a_negative_day…` |
| D-S1 A: extract `FoundingRegistrarEligibility`; GB-1 keeps its answers, reasons, office precedence and read order | Yes (shape deviation, S6EI-3) | `Governance/Application/Organisational/FoundingRegistrarEligibility.php`; `Governance/Infrastructure/Organisational/FoundingRegistrarRecordingAuthority.php:49-62`; characterisation committed first (`bc25f21dd`, a test-only commit) and unchanged since (`git diff bc25f21dd HEAD` on the test file is empty) |
| D-S1: D-391 (5) guard extended to both new files | Yes | `tests/Architecture/GovernanceRecordingAuthorityBoundaryTest.php:25-29` (`SCANNED`), both tests data-provided |
| D-S2 (a)(i): store failures and `ZoneRulesUnusable` propagate | Yes | adapter has no `try`; query has no `try`; tests `test_failures_from_governance_propagate…` ("store failure"), `test_unusable_zone_rules_propagate…` |
| D-S2 (b): tenant mismatch propagates | Yes | unit data set "tenant mismatch"; end-to-end case (6) (`S6eCalendarAuthorityEndToEndTest.php:238-245`) |
| Integrity and programming errors propagate | Yes (by construction) | no catch in the adapter, the query, the rule, or around `mayRecord` in either handler |
| Query stays `bool`; docblock states the `false` collapse, "not a recording authority", ask outside a transaction, and the propagating exceptions | Yes | `FoundingRegistrarQuery.php:23-36` |
| `published-language.json` lists the query | Yes | `tests/Architecture/baselines/published-language.json:3` |
| Binding (development and test only) | Yes | `OrganisationServiceProvider.php:50` (provider registered in `config/app.php:212`, as before S-6e) |
| R-4: absence guard replaced, not deleted (both sites) | Yes | `tests/Architecture/OrganisationCalendarAuthorityBindingTest.php` replaces `OrganisationCalendarAuthorityAbsenceTest.php`; `OrganisationServiceProviderTest.php:53-58` replaces `test_the_calendar_authority_is_not_bound` |
| "No implementation" docblocks updated | Yes | `CalendarAuthority.php:11-25`, `EstablishTimeZoneHandler.php:22-23`, `OrganisationServiceProvider.php:32-35` |
| No page, HTTP, existence flow, S-5/K-4/S-7, or migration; paths within §8 | Yes | `git diff --stat`: `app/` changes only in §8 paths; no `routes/`, `database/`, `resources/` |

## 5 Findings register

### S6EI-1 — MAJOR — The PostgreSQL regression did not run any Organisation PostgreSQL test except the 5 run for S-6e
- **Evidence:**
  - `phpunit.membership-pg.xml:20-38` defines the test suites Membership/Organisational, Platform, Identity, ReferenceGeography and Governance/Organisational. **There is no `tests/Feature/Contexts/Organisation`.** The file is identical at base and branch, and no `phpunit*.xml` names `Contexts/Organisation`.
  - Evidence `08b` (branch `d7c33c0b5`, which already contains the end-to-end test) and `08c` (base) both report **`Tests: 809`**. If the end-to-end class had been included, the branch would have 811.
  - `07b` ran 5 tests (consistent with the end-to-end test's 2 plus `OrganisationServiceProviderTest`'s 3; `run.txt` does not record the path arguments).
  - Not run on the branch:
    - `tests/Feature/Contexts/Organisation/Calendar/PostgresCalendarFailureAndRoutingTest.php`, `PostgresCalendarRepositoryTest.php`, `PostgresCalendarSchemaTest.php` and `PostgresOrganisationCalendarQueryTest.php`;
    - `tests/Feature/Contexts/Organisation/People/*` (4 classes), including `PostgresPeopleWiringTest.php`, which references `OrganisationServiceProvider`, the file S-6e changed.
- **Problem:** `08-regression.md` and the commit subject of `8634ebe61` present "full PostgreSQL 809 tests … identical to base" as the regression result. Plan §7.6 requires a regression of "Organisation, Governance, Identity and Platform, unit **and PostgreSQL**". The Organisation part of the PostgreSQL regression is missing and is not disclosed. The claim is literally true for the configured suites, but it is stronger than the evidence for S-6e's own context. The assertion counts also differ (20102 branch vs 20159 base, with equal test counts), and 08 does not explain this.
- **Consequence:** I see little actual regression risk. The diff adds one binding and changes a port signature that no Organisation feature test implements (grep). Still, the acceptance would rest on an unverified statement about the context S-6e changes.
- **Recommended fix:**
  1. Run `tests/Feature/Contexts/Organisation` on the isolated harness, on the branch (and ideally on the base).
  2. Record the run as evidence 08f.
  3. Reword 08 to name exactly which suites the "full" run contains, and say why the counts are equal.
  4. Explain or acknowledge the assertion-count difference.
  5. Consider a backlog item to add an `OrganisationPostgres` suite to `phpunit.membership-pg.xml`. That change is outside S-6e.
- **Principal decision needed:** no.

### S6EI-2 — MINOR — The adapter ignores `$act`; plan §5.3 says "any other act → false"
- **Evidence:** `GovernanceFoundingRegistrarCalendarAuthority.php:51-57`. `$act` is unused, and the comment at :53 says "the enum has no other case, so there is nothing else to refuse here". Plan Rev 2.1 §5.3 step 1: "Any other act → `false`."
- **Problem:** this departs from the approved plan text, and it fails open if the enum is extended. A third `CalendarAct` added later would be authorised by the founding-registrar rule without any decision.
- **Consequence:** today none (the enum has two cases). In the future, a silent widening of D-381's authority basis.
- **Recommended fix:** an exhaustive `match ($act) { CalendarAct::EstablishTimeZone, CalendarAct::RecordEstablishedExistence => …the rule… }`. An unhandled case then raises `\UnhandledMatchError`, which fails closed and propagates. Alternatively, an explicit allow-list that returns `false`. Add a test that pins the full enum (for example `CalendarAct::cases()` equals the two acts) so that extending the enum forces a revisit.
- **Principal decision needed:** no.

### S6EI-3 — MINOR — The shape of `FoundingRegistrarEligibility` differs from the approved "two steps", and this is not disclosed
- **Evidence:**
  - Plan §5.2 and D-452 D-S1: "(two steps)" — `holderOf(TenantId, PersonRef)` and `commencedAndFiled(FoundingRegistrar, Day)`.
  - The implementation has four public step methods (`registrarOf`, `isHolder`, `hasCommenced`, `firstUnfiledDocument`) plus `isEligible` (`FoundingRegistrarEligibility.php:37-73`). The recording authority composes the order itself (`FoundingRegistrarRecordingAuthority.php:49-65`).
  - Neither the evidence (02) nor the guide mentions the change.
- **Problem:** the behaviour is preserved, and I verified this line by line: the same checks, office between holder and commencement, `!isBefore` ≡ `hasCommenced`, the same document loop, reason strings and evidence. But the "one rule" is shared only at the level of its steps. The order of the steps lives twice: in `isEligible` and in `check`. The approved shape kept "commenced and filed" as one unit.
- **Consequence:** a later change to the rule (for example a third document) must touch both composition sites, and only the characterisation tests would catch a divergence.
- **Recommended fix:** either (a) disclose and accept the shape at acceptance, or (b) collapse to the two approved steps. Option (b) is not required for correctness.
- **Principal decision needed:** yes. Acknowledge the deviation from the approved tactical shape (no code change is needed if it is accepted).

### S6EI-4 — MINOR — Dropping plan §7.4 case (4) is disclosed, but its stated reason is inaccurate
- **Evidence:** the end-to-end test docblock (`S6eCalendarAuthorityEndToEndTest.php:277-282`), `07a-database-isolation-gate.md` ("it would need disabling an invariant trigger") and the guide's pitfall ("cannot be built in PostgreSQL"). But:
  - `gov_founding_registrars` (migration `2026_11_19_400100…`, lines 96-103) has **no foreign key** to `gov_filed_documents`.
  - The `gov_recorded_once` triggers block only `UPDATE`/`DELETE`/`TRUNCATE`.
- **Problem:** the state "registrar recorded, a document not filed" can be produced without disabling any invariant. For example, a third synthetic organisation can be taken through steps 1–5 without step 6, and a registrar row naming an unfiled document can then be inserted (through the Governance store or SQL). What is true is that S-6c-1's real path never produces this state. The test stops at the first state that path refuses.
- **Consequence:** the documented reason would mislead a later reader into believing the case is impossible. The behaviour itself is covered by unit tests and planted fault 6 (evidence 03 shows RED in `test_unfiled_statutes_are_false` and `test_an_unfiled_naming_decision_is_false`).
- **Recommended fix:** correct the wording in the test docblock, 07a and the guide ("not reachable through S-6c-1's path; deliberately not built"). Building the case is optional.
- **Principal decision needed:** yes. Accept the deviation from plan §7.4 case (4) on the corrected reason.

### S6EI-5 — MINOR — The conversion guard can be bypassed more easily than its docblock admits
- **Evidence:** `tests/Architecture/OrganisationCalendarConversionGuardTest.php:46`, pattern `'/\bDateTimeZone\b|->setTimezone\s*\(|DateTimeImmutable\s*\(\s*[\'"]@/'`:
  - It is case-sensitive, while PHP class and method names are not (`new \datetimezone(…)`, `->setTimeZone(` evade it).
  - It does not cover `new \DateTime('@…')`, `date_create('@…')`, `DateTimeImmutable::createFromFormat('U', …)`, `date()`/`gmdate()`, Carbon or `IntlCalendar`.
  - The literal guard (:58-67) is bypassed by `'Etc/GMT' . '+12'`.
  - The docblock's "Does NOT verify" names only integer arithmetic.
- **Problem:** the adapter's real detector is the spy-`ZoneRules` unit test (sentinel date, one call, exact zone and instant). That test is strong. The guard over the rest of `app/Contexts/Organisation` is weaker than its name ("only the zone rules adapter converts instants to local dates").
- **Consequence:** a later hand-written conversion elsewhere in Organisation could pass the guard.
- **Recommended fix:** add the `/i` flag, extend the pattern (`\bDateTime(Immutable)?\s*\(\s*['"]@`, `date_create`, `createFromFormat`, `\bgmdate\b|\bdate\s*\(`, `Carbon`, `IntlCalendar`), and list the remaining limits in the docblock.
- **Principal decision needed:** no.

### S6EI-6 — NIT — The binding guard checks only the Organisation provider's text
- **Evidence:** `OrganisationCalendarAuthorityBindingTest.php:63-69`.
- **Problem:** another provider in `app/` or `config/` that rebinds `CalendarAuthority` is not caught by the Architecture tests. The feature test `OrganisationServiceProviderTest.php:53-58` would catch it at runtime, but only on the harness.
- **Recommended fix:** optionally scan `app/` and `config/` for `CalendarAuthority::class` bindings outside the provider. Overall the replacement is **at least as strong** as the deleted absence test: it keeps the port-exists check and the implementer scan (now "exactly the adapter"), and adds the binding, import and D-391 checks.
- **Principal decision needed:** no.

### S6EI-7 — NIT — Run records lack the PHPUnit path arguments
- **Evidence:** the `run.txt` files of 07b, 07c, 08d and 08e record the commit, image and `system_identifier`, but not which test paths ran.
- **Recommended fix:** record the exact `membership-pg.sh` arguments in each `run.txt`.
- **Principal decision needed:** no.

### S6EI-8 — OBSERVATION — Evidence for faults 9b and 11
- 9b: the evidence itself notes that the `ZoneRulesUnusable` test stayed green under the planted fault, because the fault left `localDateOf` outside the `try`. By reasoning, a full-body swallow would turn that test RED (`expectException`), so the test is sensitive. The evidence just does not demonstrate it.
- 11: the output shows two "1)" headers (the errors and failures sections), which is consistent with "Errors: 1, Failures: 4". The fault was planted in `EstablishTimeZoneHandler` only. The `RecordEstablishedExistenceHandler` test is symmetric.

### S6EI-9 — OBSERVATION — The characterisation does not pin the registrar read count
The characterisation tests pin the `isFiled` sequence, but not that `findFoundingRegistrar` is read exactly once per check. By inspection it is still read once (`FoundingRegistrarRecordingAuthority.php:49`).

### S6EI-10 — OBSERVATION — `routed()` and the isolation gate
- **`routed()`** (`S6eCalendarAuthorityEndToEndTest.php:178-190`) reproduces steps 2–4 of `EstablishOrganisationContext::handle` exactly: `ResolutionService::resolve` → `OrganisationConnectionFactory::establish` → bind `OrganisationContext` → forget and release in `finally`.
  - It omits step 1 (the queue-connection checks) and the conversion of `OrganisationNotRoutable` into a failed job. Neither concerns the authority.
  - The registry and the connection factory are supplied as explicit harness-configured instances. `ResolutionService`, the routed adapters, the Governance store and the database clock are production code.
  - I judge this a faithful use of production routing. Nothing that matters is bypassed.
- **The isolation gate (07a)** is positive for the default connection. `suite.txt` prints the bootstrap guard's confirmation of `system_identifier` and `current_database()`, and `run.txt` records the identifier. The organisation connections are not identity-checked themselves, but they derive from the same harness host, port and credentials. This is acceptable.
- **No test was skipped:** in 07b and 07c every test ran; the `D`s are deprecations, not skips.

## 6 Test and fault-sensitivity assessment

**Characterisation (D-S1):** the tests are strong.
- They pin kind and exact reason for all eight branches, including office-and-day (office wins).
- They pin the exact Authorised evidence text, and the `isFiled` read sequence for every refusal (`[]`), for unfiled statutes (`['statutes-2019']`) and for success.
- They were committed before the extraction and are unchanged after it.
- Fault 12 (office check disabled) turns three tests RED (evidence 02), which is credible.
- The gap is S6EI-9 (minor).

**Query:** call-order fakes prove the order close → registrar → documents, that nothing is read when the boundary is not closed, and that malformed input is refused before any read. Faults 6, 7 and 8 are credible: each RED set matches the planted change (evidence 03).

**Adapter:**
- The boundary instants (11:59:59 / 12:00:00 UTC) and the 26-hour arithmetic are correct.
- The spy `ZoneRules` with a sentinel date is a real detector of any second conversion path.
- Same-tenant pass-through and propagation of store failures, tenant mismatch and `ZoneRulesUnusable` are covered.
- Faults 1, 2, 9a, 9b and 10 are credible (evidence 05).
- Row 5 (`PersonRef` refusal) is correctly argued to be unreachable: `ActorId` refuses `empty(trim(...))`, which is a superset of `PersonRef`'s `trim(...) === ''`.
- Rows 6 and 8 are covered only through the generic `RuntimeException` (no `try` exists to discriminate). That is acceptable.

**Handlers:** one clock read, the instant passed, and the authority asked before any repository call (`onAsk` observer). Fault 11 is credible.

**Guards:** faults 3/13, 4/5 and 14 are credible (evidence 06). The limits are S6EI-5 and S6EI-6.

**PostgreSQL end to end:**
- The cases covered are (1), (2), (3), (5), (6) and (7).
- Case (4) was dropped. It is disclosed, but the reason is wrong (S6EI-4).
- 07c (binding removed) shows both end-to-end tests and the provider test RED, which is a credible negative control.
- The isolation gate is positive (S6EI-10).

**Regression:** see S6EI-1. Unit and Architecture regression are credible; the numbers I re-ran for Organisation match. The Organisation PostgreSQL regression is missing.

## 7 Scope and boundary check

- **Changed `app/` files:** 8, all in plan §8. No `routes/`, `database/`, migration, `resources/` or HTTP change. No S-5, K-4 or S-7 code. No existence flow and no page. `GovernanceOrganisationalServiceProvider` was not touched (autowiring suffices).
- **Organisation Domain and Application:** the only new import is `Organisation\Domain\Calendar\Instant`, in the port. No Governance import.
- **The adapter** imports `Governance\Application\Organisational\FoundingRegistrarQuery` (listed) and `…\PublishedLanguage\GovernanceDays` (listed). It imports no Identity or bootstrap type. Its constructor depends on the published query and the Organisation `ZoneRules` port.
- **Governance:** `FoundingRegistrarEligibility` and `FoundingRegistrarQuery` are in Application and import only Governance Application/Domain and Shared types (no facade, no Eloquent). The D-391 (5) guard scans both.
- **The ratchet** (`ArchitectureRatchetTest`) and `GovernanceOrganisationalPurityTest` are green (I ran them).
- **Tenant isolation (RULE 9):**
  - The same `TenantId` flows from the command to the query (unit test plus fault 10).
  - In PostgreSQL, the registrar of one organisation acting on another is refused, a tenant mismatch propagates, and organisation B is untouched (evidence 07b).
- **Docblocks:**
  - `CalendarAuthority`, both handlers, the provider, the adapter and the query are accurate against the code.
  - The adapter's "Failures … every other exception PROPAGATE; nothing is caught" is true.
  - The guide is accurate against the code, except for the case-(4) reason (S6EI-4) and the silent shape change (S6EI-3).

## 8 Verdict

**ACCEPT WITH CHANGES.**

**Mandatory before acceptance:**
1. **S6EI-1:** run the Organisation PostgreSQL feature tests (`tests/Feature/Contexts/Organisation`) on the isolated harness on the branch, record them as evidence, and correct `08-regression.md` so that it states exactly which suites the "full" run contains (and the 809 = 809 count, and the assertion difference).
2. **S6EI-2:** make the adapter fail closed for any act other than the two named ones (exhaustive `match` or allow-list), with a test, as plan §5.3 requires.
3. **S6EI-4:** correct the stated reason for dropping case (4) (test docblock, 07a, guide).

**For the Principal at acceptance:**
- S6EI-3: acknowledge the shape of the eligibility rule.
- S6EI-4: accept that plan §7.4 case (4) is not built in PostgreSQL.

**Optional:**
- S6EI-5: broaden the conversion guard and make it case-insensitive.
- S6EI-6: scan for other bindings.
- S6EI-7: record PHPUnit arguments in `run.txt`.
- S6EI-9: pin the registrar read count.

## 9 What I modified and what I ran

- **Modified:** only this file, `docs/publicdigit/architecture/reviews/2026-11-30-pbdigit419-s6e-independent-implementation-review.md`, in the main repository. Nothing in the worktree. No commit and no git state change. No fault was planted. I did not read `.env` or any secret.
- **Ran:** the unit and Architecture PHPUnit commands and the `php -r` time-zone checks listed in §2, all inside the worktree and without a database. I did not run the PostgreSQL harness, migrations, or anything that touches a database. All PostgreSQL results quoted here come from the committed evidence.
