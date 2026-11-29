# Independent review: S-6e tactical design plan Rev 1 (PBDIGIT-419)

> **Reviewer:** an independent agent session (DDD architecture and requirements review), not the plan's author (Session A). **Read-only:** this report is the only file written. **Date:** 2026-11-29.
> **Status of this report:** evidence and recommendation only. It decides nothing, and it accepts nothing. Authority stays with the Principal.

## 1. Review scope
- The S-6e tactical design plan Rev 1: architecture, requirements, sequencing, test strategy, implementation readiness, and the questions Q-E1 … Q-E5.
- Each important claim was checked against the decision register, the S-6 plan approved by D-433, the inventory, and the code it builds on.
- **Out of scope:** S-5, MEM-12, Newsletter, Forum, S-6c-2b, the B0 slice (PBDIGIT-429), and any wider architecture.

## 2. Plan version and exact source path
- `docs/plans/20261129-1516-s6e-calendar-recording-authority-tactical-design-plan.md`. It is CANDIDATE Rev 1 and was last changed in commit `d296139b2` (`git log` on the file). It has 202 lines.
- Story: `docs/publicdigit/backlog/PBDIGIT-419-s6-founding-registrar-first-sign-in-and-calendar-authority.md`, section "S-6e" (lines 98-103).

## 3. Sources inspected
- **Inventory:** `docs/publicdigit/architecture/reviews/2026-11-29-s6e-canonical-discovery-inventory.md`.
- **Register** (`docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md`, "REG" below), these rows:

  | Decision | REG line | Decision | REG line |
  |---|---|---|---|
  | D-148 | :1002 | D-412 | :2530 |
  | D-167 | :1124 | D-415 | :2545 |
  | D-239 | :1677 | D-416 | :2546 |
  | D-288 | :1887 | D-418 | :2548 |
  | D-356 | :2254 | D-424 | :2624 |
  | D-357 | :2255 | D-426 | :2649 |
  | D-366 | :2313 | D-433 | :2692 |
  | D-374 | :2337 | D-436 | :2710 |
  | D-376 | :2352 | D-439 | :2728 |
  | D-381 | :2357 | D-441 | :2740 |
  | D-391 | :2411 | D-442 | :2746 |
  | D-408 | :2495 | D-448 | :2782 |
  | | | D-449 | :2788 |
  | | | D-450 | :2794 |
  | | | D-451 | :2800 |

- **S-6 plan:** `docs/plans/20261127-1730-s6-founding-registrar-bootstrap-and-calendar-authority-plan.md`: §14.2 F7, §14.3, §14.4 Q-1 (:218-226), §14.5 (:228-241), R-4 (:158).
- **Organisation code** (`app/Contexts/Organisation/`):
  - `Application/Calendar/`: `Ports/CalendarAuthority.php`, `Ports/CalendarAct.php`, `Ports/OrganisationClock.php`, `Ports/ZoneRules.php`, `EstablishTimeZoneHandler.php`, `RecordEstablishedExistenceHandler.php`;
  - `Application/Published/OrganisationCalendarQuery.php`;
  - `Domain/Calendar/Instant.php`;
  - `Infrastructure/OrganisationServiceProvider.php`.
- **Governance code** (`app/Contexts/Governance/`):
  - `Infrastructure/Organisational/`: `FoundingRegistrarRecordingAuthority.php`, `GovernanceOrganisationalServiceProvider.php`, `GovernanceDecisionLogCloser.php`, `PostgresGovernanceKnowledge.php`, `InterimRootUnitsAsAt.php`;
  - `Application/Organisational/`: `Ports/FoundingRegistrarRepository.php`, `Ports/FiledDocuments.php`, `AttestedMembershipAuthorityCheck.php`, `KnowledgeBoundary.php`, and the contents of `PublishedLanguage/`;
  - `Domain/Organisational/FoundingRegistrar.php` and `PersonRef.php`.
- **Platform code:** `app/Contexts/Platform/Infrastructure/GovernanceFoundingRecords.php` and `Application/FoundingSubmission.php`.
- **Membership code:** `app/Contexts/Membership/Infrastructure/Adapters/Governance/GovernanceAttestedMembershipAuthority.php` (its imports).
- **Tests and baselines:**
  - `tests/Architecture/`: `OrganisationCalendarAuthorityAbsenceTest.php`, `ArchitectureRatchetTest.php`, `GovernanceDayConversionGuardTest.php`, `OrganisationCalendarNoLegacyTimezoneTest.php`, `OrganisationPersonRecordCallerTest.php`, `baselines/published-language.json`;
  - `tests/Feature/Contexts/Organisation/Calendar/OrganisationServiceProviderTest.php`;
  - `tests/Feature/Contexts/Platform/FoundingStep6EndToEndTest.php`;
  - `tests/Unit/Contexts/Organisation/Calendar/Doubles/StubCalendarAuthority.php`, by grep only.
- **Strategic baseline:** `docs/publicdigit/architecture/publicdigit-strategic-ddd-baseline.md:154` and `-rev3.md:133`.
- **Project rules:** `CLAUDE.md` and `.claude/CLAUDE.md`.
- **Not re-run:**
  - `npm run engineering-path:classify`, so the R2 tier is taken from the plan and was not reproduced;
  - the EKS briefing;
  - any test.

## 4. Executive summary
**What is sound:**
- **Ownership:** Organisation owns `CalendarAuthority` and the calendar facts (D-376). Governance owns the founding-registrar fact.
- **Dependency direction:** a consumer-owned port, with the adapter in Organisation Infrastructure calling a Governance published query listed in `published-language.json`. This matches D-433 Q-1 = A and the existing A-3 pattern (`published-language.json:2-4`; Membership's S-4 adapter).
- **Scope:** it follows D-449 faithfully. The page, the existence flow and S-6c-2b are excluded, and nothing of S-5, MEM-12, Newsletter or Forum creeps in.
- **Sequencing:** it respects D-442.
- **Evidence:** the plan's file:line citations are accurate (checked: `CalendarAuthority.php:18-21`, `EstablishTimeZoneHandler.php:35-44`, `FoundingRegistrarRecordingAuthority.php:44-74`, `OrganisationCalendarQuery.php:58-75`, `GovernanceDays.php:33`).
- **Questions:** Q-E1 … Q-E5 are real questions, and the plan answers none of them by itself.

**What needs a Rev 2 before the Principal approves implementation.** There are three MAJOR findings:
1. How the query "reuses, not copies" the founding-registrar rule is unspecified and internally contradictory (S6EP-1).
2. Q-E2's day rule is a zone-less date derivation. The plan does not confront D-356, D-426 (1) or D-239 (S6EP-2).
3. The fail-closed semantics have no exception mapping, although the code shows several exceptions that would escape `mayRecord` rather than produce `false` (S6EP-3).

**Overall recommendation: APPROVE WITH CHANGES** (§14). There are no BLOCKER findings.

## 5. Architecture assessment
**Context ownership.** The plan is correct.
- Organisation owns the port and the facts (D-376, REG:2352).
- Governance owns `FoundingRegistrar` (`Domain/Organisational/FoundingRegistrar.php`) and publishes the query (D-433 Q-1).
- Identity is not touched: R reaches the adapter as the `ActorId` value (D-433 Q-6).

**Dependency direction and published language.** The plan is correct in principle.
- The ratchet's A-3 rule allows an import only of types listed in `published-language.json` (`ArchitectureRatchetTest.php:21`, :167).
- The query's planned signature `(TenantId, string, int): bool` exposes no Governance Domain type, which D-408 requires.
- The relationship "Governance → Organisation: whether the actor may act" exists in the strategic baseline (`publicdigit-strategic-ddd-baseline.md:154`; rev3 :133). So "no context-map change" holds.
- The plan cites "ratified baseline :154" without naming the file (OBSERVATION).
- After S-6e, Organisation Infrastructure imports Governance published language, and Governance Infrastructure already imports Organisation's `RootUnitIdentity` (`InterimRootUnitsAsAt.php:11`). This is not a class cycle and both directions go through published language, but it is worth stating (S6EP-14).

**Layer separation.** Two architectural issues:
- **The rule lives in Infrastructure.**
  - The founding-registrar rule is implemented in **Governance Infrastructure** (`FoundingRegistrarRecordingAuthority.php:34`, implementing `RecordingAuthorityPort`).
  - The plan places the new query in **Governance Application** and says it applies "the same rules … shared through the existing ports … not copied" (plan :71).
  - An Application class cannot reuse an Infrastructure class. The existing rule also includes the office check (:51-53), which the plan explicitly excludes (:74).
  - So either the shared evaluation must be extracted, which is a change to a class accepted with GB-1, or the rule is copied. The plan's own "Parity" test (:139) implies a copy (S6EP-1).
- **The query's placement.**
  - The plan places `FoundingRegistrarQuery` in `PublishedLanguage/` (:70, :167).
  - The only existing published query, `AttestedMembershipAuthorityCheck`, sits in `Application/Organisational/`. Only its answer types sit in `PublishedLanguage/` (`published-language.json:2-4`).
  - The S-6 plan §14.3 also names `PublishedLanguage/FoundingRegistrarQuery`, so the placement is consistent with the approved plan but departs from the code convention (S6EP-10).

**Q-E1 (a) port change.**
- It widens an Organisation Application port with Organisation's own Domain `Instant` (`Domain/Calendar/Instant.php:12`). This introduces no Governance import into Organisation Application, so D-376 and D-433 hold.
- It is an Organisation-owned change. The plan correctly flags reclassification (:171).

**Assumptions needing Principal approval:**
- the day rule (Q-E2), including its relation to D-356 and D-426 (1);
- whether the rule is copied or extracted (S6EP-1);
- the exception policy at the authority boundary (S6EP-3).

## 6. Requirements assessment
**Objective.** It is clear (plan §1) but slightly overstated.
- With Q-E4 (a), nothing in `app/` or `routes/` may call `EstablishTimeZoneHandler`. So outside tests no organisation can obtain a "today" after S-6e either.
- The objective should say "proven in the end-to-end test; no production caller until the page or S-6c-2b" (S6EP-9).
- This matters because D-416's recorded consequence ("no organisation has a 'today'") still holds in practice after S-6e.

**Scope and exclusions.** These are clear and match D-449 (1)-(2).

**Acceptance criteria.** They are expressed only through the test matrix (§7). They are mostly unambiguous, with these gaps:
- the failure and exception semantics (S6EP-3);
- the day rule for `RecordEstablishedExistence` if Q-E3 = (a) (S6EP-5);
- the tenant-isolation cases, which are named but not defined (S6EP-6).

**Boundary cases:**
- **Day boundary at UTC 11:59 / 12:00.** This is correct for UTC−12: the UTC−12 date changes at 12:00 UTC, and a check against the UTC date would wrongly accept on the commencement day between 00:00 and 12:00 UTC.
- **The stated delay is wrong.** The plan says the far-east delay is "at most about a day" (:108). Zones reach UTC+14 (for example `Pacific/Kiritimati`), so a correct refusal can persist for up to about 26 hours after local commencement (S6EP-2).

**Fail-closed.** It is stated as a principle. Specific gaps:
- **Exceptions escape the handler.** `EstablishTimeZoneHandler` does not catch anything thrown by `mayRecord` (handler :42). So any exception the adapter or query lets through escapes the command. It does not become `NotAuthorised` or `Unavailable`.
- **Unhandled exception sources.** The plan's failure table (:89-93) covers none of these exceptions:
  - store failure;
  - `NotTheRoutedOrganisation` from routed repositories;
  - `InconsistentStoredRecord` from `FoundingRegistrar::reconstitute`;
  - `InvalidArgumentException` from `PersonRef::fromString` for a malformed `ActorId`;
  - the `LogicException` thrown when the boundary close runs inside an open transaction (`GovernanceDecisionLogCloser.php:36-37`; `PostgresGovernanceKnowledge.php:25`).
- **Not false, but a throw.** Q-E5's "if the boundary is not closed, the answer is false" is therefore not what the existing code does inside a transaction: it throws (S6EP-3).

**Traceability.** It is thorough. One stale item: "next free D-450" (:180). D-450 and D-451 were recorded after `d296139b2` (REG:2794, :2800) (S6EP-9).

## 7. Sequencing and dependency assessment
**Order.** S-6e is step 3 of D-442 (REG:2746).
- GB-4 and S-3 are accepted (D-444 via D-442, and D-448). The plan's merge-state claim (:33) was not re-run by this review, but it is consistent with D-448.
- D-449 authorises the **tactical design only**, and the plan correctly authorises no implementation (:3, :180-181).

**Prerequisites:**
- **Real:** the founding-registrar record and filing (GB-1, D-431; S-6c-1, D-434); `today()` (D-424); `GovernanceDays` (D-415); R = PersonRef (D-433 Q-6).
- **Assumed:** none, as far as could be found.

**Creep.** None into S-5: the comparison type is explicitly left to S-5's plan (:136). None into MEM-12, Newsletter, Forum or S-6c-2b.
- Q-E3 (a) authorises the existence act inside the adapter only. With the Q-E4 tripwire, no flow exists, which is consistent with D-449 (2), which keeps D-381 unchanged.

**Concurrent B0 (PBDIGIT-429; D-450, D-451).**
- B0 is Membership tests only, with no production code or contract change (D-451 (3)). S-6e touches Organisation, Governance, `published-language.json` and Architecture tests.
- No shared production file was found.
- Possible textual conflicts are limited to shared Architecture baselines or ceilings, if either slice touches them. The plan does not mention B0 (S6EP-14).
- D-451 changes nothing in S-6e's position.

## 8. Test and verification assessment
**Strengths:**
- the test-first order;
- unit tests at both layers;
- a PostgreSQL end-to-end test through the production container;
- an "exactly one implementation" guard replacing the absence guard (R-4);
- planted faults for "always yes", "UTC instead of UTC−12", "second implementation", "handler wired to a route" and "documents check skipped".

The UTC-versus-UTC−12 fault is detectable by the 11:59 / 12:00 UTC boundary pair on the commencement day.

**Gaps:**
1. **A second absence guard is missing from the plan.** `tests/Feature/Contexts/Organisation/Calendar/OrganisationServiceProviderTest.php:51-53` asserts `assertFalse(app()->bound(CalendarAuthority::class))`. It fails the moment the binding lands. Under R-4 it must be replaced by a positive assertion (bound to exactly the adapter), not deleted. It is absent from §7 and §8 (S6EP-4).
2. **Planted faults that are missing** (S6EP-8):
   - the query skips the `from` day check;
   - the query skips the boundary close (Q-E5);
   - the adapter turns an exception into `true`, or lets it escape;
   - the adapter passes a different `TenantId`;
   - the handler asks the authority after a repository read.
3. **"The bootstrap binding is never read".** This is listed as a unit test with a fake query (:144). A fake cannot observe a read it was never given. This property is an import or dependency property: no Identity import in the adapter, as `GovernanceRecordingAuthorityBoundaryTest` does for Governance. It should be an Architecture assertion (S6EP-8).
4. **Multi-tenant cases (RULE 9).** "Organisation isolation" (:149) is undefined. At minimum (S6EP-6):
   - (i) the registrar R of organisation A acting on B is refused, and nothing is recorded in A or B;
   - (ii) an R that is the registrar in A is refused for B even with the same string shape;
   - (iii) the behaviour when the `TenantId` differs from the routed organisation (`NotTheRoutedOrganisation`), which must be decided (S6EP-3).
5. **The end-to-end harness** (S6EP-7):
   - The plan does not name it. The existing isolated cluster harness skips unless `PlatformPgIsolatedDatabases::isIsolatedRun(getenv())` (`FoundingStep6EndToEndTest.php:43`, :59).
   - The plan states no pre-test database-isolation gate. D-450 made one mandatory for the parallel B0, and `CLAUDE.md` treats the development database as sacred.
   - The end-to-end test needs a routed `OrganisationContext` for the calendar command. Routing outside provisioning starts at `operational` (D-433 Q-4), so whether the test must take the organisation to `operational` is not stated.
   - Under Q-E5 (a), the test must not wrap the act in an open transaction, or the close throws.
6. **Parity test.** It is only meaningful once S6EP-1 is resolved. If the rule is extracted, parity is structural. If it is copied, the parity fixtures must cover every branch of `FoundingRegistrarRecordingAuthority.php:44-61`, except the office branch, which is deliberately excluded.

## 9. Implementation-readiness assessment
An engineer could implement the adapter, binding, guards and tripwire as written. They would have to **invent**:
- (a) how the query shares the rule with an Infrastructure class (S6EP-1);
- (b) the date arithmetic for "the UTC−12 date", where a hand-written conversion would conflict with D-356 (S6EP-2);
- (c) which exceptions map to `false`, which propagate, and whether `Unavailable` is distinct (S6EP-3);
- (d) which day the adapter uses for `RecordEstablishedExistence` (S6EP-5);
- (e) the end-to-end routing and isolation setup (S6EP-7).

**Stop conditions.** The plan has none explicitly. These should be added:
- stop if extracting the rule would change `FoundingRegistrarRecordingAuthority`'s observable behaviour;
- stop if the end-to-end harness cannot positively confirm an isolated database;
- stop if any `app/` caller of the calendar handlers is found.

**Risks.** The register (§10) is reasonable. Two risks are missing: "an exception escapes the authority check", and "a hand-written date conversion appears in Organisation Infrastructure".

## 10. Q-E1 … Q-E5 analysis

**Q-E1: the moment the adapter checks against.**
- **Exactly:** `mayRecord(TenantId, ActorId, CalendarAct)` carries no instant or day (`CalendarAuthority.php:20`). D-433 Q-1 asks "on this day".
- **Why it matters:** it decides which clock reading binds the authority check to the recorded fact.
- **Evidence:**
  - The organisation's clock contract is "each command reads it ONCE and uses that one instant" (`OrganisationClock.php:11-13`; D-418).
  - The handlers already hold `$at` before asking (`EstablishTimeZoneHandler.php:37-42`).
  - D-374's "callers never supply an instant" concerns command callers, not an internal port parameter.
  - Note: under Q-E5 (a) the Governance boundary close reads the same database clock again (D-418: "the same clock as Governance's knowledge boundary"). So "one clock read for the whole act" is not literally true under (a) either. (a) still ties the check's day to the recorded instant (S6EP-12).
- **Status:** genuinely open. No decision names it (inventory §C gap 4).
- **Options:**
  - (a) Extend the port. This is the smallest coherent change, with enumerated callers: two handlers and the test doubles.
  - (b) A second read in the adapter. Two moments for one act.
  - (c) No day. This contradicts D-433's wording, so it would amend D-433.
- **Recommendation supported by the evidence:** (a), with the plan stating the clock-read caveat honestly.
- **For the Principal:** the choice, and, under (c), the amendment of D-433.

**Q-E2: which day stands for that instant.**
- **Exactly:** before the zone exists, the organisation has no local date. The registrar's `from` is a zone-less civil date from the founding decision (`FoundingSubmission.php:62-63`; `GovernanceFoundingRecords.php:50-52`).
- **Why it matters:** too early accepts an act before commencement. Too late delays the registrar, which is a fail-closed delay.
- **Evidence:**
  - Proposed option (a) is logically conservative. If the UTC−12 date is not before `from`, no zone's date is before `from`.
  - But (a) and (b) both derive a calendar date **without the organisation's zone**. The register forbids informal or temporary conversion (D-356, REG:2254), and for consumers of "today" it forbids "UTC or server date" and "any other conversion" (D-426 (1), REG:2649; D-239).
  - `OrganisationCalendarNoLegacyTimezoneTest`'s docblock states "the local date comes only from the zone recorded in the calendar".
  - None of these decisions literally addresses an authority check made before any zone exists. So the conflict is one of principle, not of text, and the plan does not discuss it.
- **Status:** genuinely open.
- **Options:**
  - (a) The UTC−12 date. This is conservative, with a delay of up to about 26 hours, not "about a day".
  - (b) The UTC date. It can accept up to 12 hours early, and it is closest to what D-426 (1) forbids.
  - (c) The date in the zone being established. This needs the port to carry the zone and the handler to validate the zone before asking. `ZoneRules::isKnown` reads no stored state, so P1's rule "refusal → nothing read or written" would survive. But the actor being checked would choose the zone that decides their own authority.
  - A possible implementation refinement for (a): compute the date through the existing single conversion path, `ZoneRules::localDateOf(ZoneId 'Etc/GMT+12', $instant)` (`ZoneRules.php:27`), rather than with new arithmetic. This keeps "one conversion" (D-356 and the guard of I-2).
- **Recommendation supported by the evidence:** (a) is the most defensible option, **provided** the Principal records it as a named, single-purpose exception to D-356 and D-426 (1), and it is implemented through `ZoneRules`, not hand-written arithmetic.
- **For the Principal:** the rule itself, and its explicit standing relative to D-356, D-426 (1) and D-239.

**Q-E3: does the adapter authorise `RecordEstablishedExistence`?**
- **Exactly:** the scope of acts the adapter answers "yes" to.
- **Evidence:**
  - D-381 (REG:2357) names the registrar for both acts.
  - D-449 explicitly leaves D-381 "Not changed … the registrar is the authority basis for both calendar acts" (REG:2788).
  - D-449 (2) defers only the existence recording **flow**.
- **Status:** substantially decided. (b) would add a restriction no decision names.
- **Residual open point:** which day applies to the existence act. It happens after the zone exists, so the organisation's own local date is available then. Plan §6 Q-E2 calls its rule "for one act only", which leaves this unspecified (S6EP-5).
- **Recommendation:** (a), plus an explicit day rule for the second act, or an explicit statement that the same UTC−12 rule applies to both acts.
- **For the Principal:** confirmation, and the day rule for the existence act.

**Q-E4: containment.**
- **Exactly:** whether a caller tripwire forbids production callers of the two calendar handlers.
- **Evidence:**
  - D-449 "proven end to end by a test (as S-6c-2a was)".
  - There is precedent: S-3 (`OrganisationPersonRecordCallerTest.php`, D-446 Q-S3-9) and S-4 (D-439, D-441 (3) containment).
  - Today no `app/` or `routes/` file names either handler other than the handlers themselves (grep).
- **Status:** not decided for S-6e, but strongly indicated by D-449 and its precedents.
- **Options:** (a) the tripwire; (b) none. Under (b), a production caller could appear without the page's checks.
- **Recommendation:** (a). The plan's objective wording should then be qualified (S6EP-9).
- **For the Principal:** the choice.

**Q-E5: does the query close the knowledge boundary first?**
- **Exactly:** close, then read (D-357, D-366), for the new query.
- **Evidence:**
  - D-357 (REG:2255): "Governance's queries answer only for τ = the query moment (close, then read the current state)".
  - D-366 (REG:2313): "**every** Governance query uses the one per-organisation `governanceClosedThrough`, close then read".
  - The published precedent: `AttestedMembershipAuthorityCheck` closes first and must be asked outside the caller's transaction (its docblock, :21 and :46).
  - The existing `FoundingRegistrarRecordingAuthority` does **not** close, but it is Governance's internal port, not a published query.
- **Status:** substantially decided by D-357 and D-366. (b) would need an exception decision.
- **Residual open points:**
  - the exception mapping, because a close inside an open transaction throws `LogicException` rather than answering "not closed" (`GovernanceDecisionLogCloser.php:36-37`);
  - whether "unavailable" is distinct from "not authorised". The port and query signatures are `bool`, as approved by D-433 via S-6 plan §14.4.
- **Recommendation:** (a), with an explicit exception-to-outcome table (S6EP-3).
- **For the Principal:** confirmation, and whether `Unavailable` must be distinguishable. That would need a signature change from the approved `bool`.

## 11. Findings register
| ID | Class | Source / evidence | Problem | Consequence | Recommended resolution | Principal? |
|---|---|---|---|---|---|---|
| S6EP-1 | MAJOR | Plan :71, :74, :139. `FoundingRegistrarRecordingAuthority.php:34, :51-53` (Infrastructure; includes the office check). S-6 plan :220-221 ("its implementation reuses that rule") | "The same rules … not copied" is not achievable as written. An Application query cannot reuse an Infrastructure class, the existing rule includes the office check the query excludes, and a parity test implies two implementations | The engineer invents either a refactor of an accepted GB-1 class (out-of-scope paths, unclassified) or a copy (contrary to the approved S-6 plan) | Rev 2 names the mechanism. Either (i) extract the holder / `from` / documents evaluation into one Governance Application class used by both, list `FoundingRegistrarRecordingAuthority.php` in §8, reclassify, and prove no behaviour change; or (ii) accept a guarded copy with full-branch parity fixtures, recorded as a deviation from S-6 plan §14.4 | Yes: (ii) deviates from the approved plan; (i) widens scope |
| S6EP-2 | MAJOR | Plan :107-112. D-356 (REG:2254); D-426 (1) (REG:2649); D-239 (REG:1677); `OrganisationCalendarNoLegacyTimezoneTest.php` docblock; `ZoneRules.php:27` | Q-E2 (a) and (b) derive a calendar date without the organisation's zone. The plan neither cites nor reconciles the "no informal / no UTC / no other conversion" decisions. The stated delay "about a day" is wrong (UTC+14: up to about 26 hours) | A hand-written instant-to-date conversion could enter Organisation Infrastructure without a recorded basis, contrary to the register's one-conversion discipline | Q-E2 cites D-356, D-426 (1) and D-239, asks the Principal to record the chosen rule as a named single-purpose exception, specifies the implementation through `ZoneRules::localDateOf(Etc/GMT+12, …)`, and corrects the delay figure | Yes |
| S6EP-3 | MAJOR | Plan :87-95, :127. `EstablishTimeZoneHandler.php:42` (no catch around `mayRecord`). `GovernanceDecisionLogCloser.php:36-37`; `PostgresGovernanceKnowledge.php:25` (LogicException inside a transaction). `PersonRef::fromString` (throws on bad input). `FoundingRegistrar::reconstitute` (`InconsistentStoredRecord`). Routed repositories (`NotTheRoutedOrganisation`, I-6) | The fail-closed table covers outcomes, not exceptions. Several exceptions would escape `mayRecord` and the command, rather than yield `false`. "Boundary not closed → false" is not what the code does inside a transaction | Fail-closed is unproven at exactly the boundary where it matters most. The behaviour on tenant mismatch is undefined | Rev 2 adds an exception → outcome table: which exceptions become `false`, which propagate (for example, programming errors and `NotTheRoutedOrganisation`, as `today()` does), and whether `Unavailable` is distinct. One test per row, and a planted "exception → true / escape" fault | Yes: whether `Unavailable` is distinct and whether tenant mismatch propagates |
| S6EP-4 | MINOR | `tests/Feature/Contexts/Organisation/Calendar/OrganisationServiceProviderTest.php:24, :51-53`; the docblocks in `CalendarAuthority.php:14-16`, `EstablishTimeZoneHandler.php:22`, `OrganisationServiceProvider.php:30-31` | A second absence assertion ("not bound") and the "no implementation" docblocks are not in plan §7 or §8 | The first GREEN breaks this test, and it could be deleted rather than replaced, contrary to R-4 | List it in §8; replace it with "bound to exactly the adapter"; update the docblocks | No |
| S6EP-5 | MINOR | Plan :112 ("one act only") versus Q-E3 (a) (:115) | If the adapter authorises `RecordEstablishedExistence`, the day it uses for that act (made after the zone exists) is unspecified | The engineer invents a time rule | State the day rule for both acts explicitly | Yes, as part of Q-E2 / Q-E3 |
| S6EP-6 | MINOR | Plan :149; `.claude/CLAUDE.md` RULE 9 | "Organisation isolation" is named but not defined | Isolation evidence is weak, and may be absent | Define the cases (i)-(iii) of §8 item 4 with at least two `TenantId`s, both negative, asserting nothing is recorded in either database | No |
| S6EP-7 | MINOR | Plan :146-149; `FoundingStep6EndToEndTest.php:43, :59`; D-433 Q-4 (routing at `operational`); D-450 (isolation gate) | The end-to-end harness, the pre-test database-isolation gate, the routing state and the no-open-transaction requirement are not stated | A test that skips silently, or one that runs against the wrong database, or one that fails because of the transaction rule | Name the isolated harness; add a positive isolation gate as a stop condition; state how the organisation becomes routed; forbid wrapping transactions | No |
| S6EP-8 | MINOR | Plan :144, :156-161 | Planted faults omit: the `from` check skipped, the boundary close skipped, exception handling, a wrong tenant, the authority asked after a repository read. "Bootstrap never read" is tested with a fake that cannot observe it | Important faults could go undetected | Add those faults; make "no Identity import in the adapter" an Architecture assertion | No |
| S6EP-9 | MINOR | Plan :19, :180; REG:2794, :2800 | The objective implies a working "today" though Q-E4 (a) forbids every production caller. "Next free D-450" is stale | The plan claims more than its evidence supports (the project's "final rule") | Qualify the objective ("in the end-to-end test; no production caller until the page or S-6c-2b"); drop the hard-coded D-number | No |
| S6EP-10 | OBSERVATION | Plan :70, :167; `published-language.json:2-4`; `Application/Organisational/AttestedMembershipAuthorityCheck.php` | The query's placement in `PublishedLanguage/` departs from the existing convention (published queries in `Application/Organisational/`, answer types in `PublishedLanguage/`). It matches S-6 plan §14.3 | Inconsistent discovery for later readers | Choose one convention and state why | No |
| S6EP-11 | OBSERVATION | Plan :6; `.claude/CLAUDE.md` EKS-85 ("brief each context separately") | Only one Organisation path was briefed (refused `UNRESOLVED_PATH`). The Governance path was not briefed or recorded as skipped | Procedural incompleteness only | Record a second refusal or skip for the Governance path | No |
| S6EP-12 | OBSERVATION | Plan :101; D-418; Q-E5 (a) | "One clock read, one moment for the whole act" ignores the boundary close's own clock read | A slight overstatement | State that the check's day is tied to the recorded instant, while the close reads the clock separately | No |
| S6EP-13 | OBSERVATION | S-6 plan §14.4 (`bool`); `FoundingRegistrarRecordingAuthority.php:46, :59` (Undetermined versus Refused) | A `bool` answer collapses "waits" (D-167) into "refused". This is approved, but it is a limit | The handler cannot tell "retry later" from "never" | Record it as a disclosed limit | No, unless a distinct outcome is wanted (S6EP-3) |
| S6EP-14 | OBSERVATION | `InterimRootUnitsAsAt.php:11`; D-450 / D-451 | Organisation and Governance Infrastructure will import each other's published language. Concurrent B0 is not mentioned | Low merge or ratchet-baseline conflict risk; context-map readers may misread it as a cycle | Note both in Rev 2 §4 and §10 | No |

## 12. Recommendations
**Mandatory before implementation is authorised (a Rev 2):**
1. Resolve S6EP-1: name the reuse mechanism, adjust §8 and the risk tier.
2. Resolve S6EP-2: rewrite Q-E2 against D-356, D-426 (1) and D-239; specify the `ZoneRules` route; correct the delay.
3. Resolve S6EP-3: add the exception → outcome table and its tests.
4. Resolve S6EP-4: list `OrganisationServiceProviderTest` and replace its absence assertion under R-4.
5. Resolve S6EP-5: give the day rule for the existence act.
6. Resolve S6EP-6 and S6EP-7: define the isolation cases; name the harness, the isolation gate, the routing and the no-transaction rule; add stop conditions (§9).

**Optional improvements:**
- S6EP-8: extra planted faults; the Architecture assertion for "no bootstrap read".
- S6EP-9: wording and the D-number.
- S6EP-10 … S6EP-14: observations.

## 13. Principal decisions still required
- **Q-E1:** whether to extend the port (a), read the clock twice (b), or check no day (c), which would amend D-433.
- **Q-E2:** the day rule, and its explicit standing relative to D-356, D-426 (1) and D-239. Also the day rule for the existence act (S6EP-5).
- **Q-E3:** confirm (a). It is largely settled by D-381 and D-449.
- **Q-E4:** the containment tripwire.
- **Q-E5:** confirm close-then-read (largely settled by D-357 and D-366); whether `Unavailable` must be distinct from `NotAuthorised`; whether tenant mismatch propagates (S6EP-3).
- **S6EP-1:** whether to extract the rule (widening scope into an accepted GB-1 class) or accept a guarded copy (deviating from S-6 plan §14.4).
- **The tactical design:** approval of Rev 2 and a new D-number. The next free number must be checked at the time, because D-450 and D-451 are taken.

## 14. Overall recommendation
**APPROVE WITH CHANGES.**
- The strategic design is sound and faithful to D-433, D-449 and D-442.
- The three MAJOR findings are specification gaps, not design errors. They should be closed in a Rev 2 before the Principal authorises implementation.

## 15. Statement of non-modification
This review modified no plan, backlog item, decision record, code, test or configuration. It wrote only this report. It ran no tests, no migrations, no classifier and no briefing. Only read-only `git log` was used.
