# Plan: S-6e — the calendar-recording authority and the time zone (tactical design)

**APPROVED Rev 2.1 (D-452, 2026-11-29): Q-E1 a, Q-E2 the named UTC−12 exception for both acts, Q-E3 a, Q-E4 a, Q-E5 a, D-S1 A, D-S2 (a) propagate, D-S2 (b) propagate. Test-first implementation authorised (development and test only) in `../nrna1-s6e`; stop for the Principal's acceptance; no merge or production action without a separate act.** *(Was: CANDIDATE Rev 2.1, independently validated.)*
**Independent validation of Rev 2:** `docs/publicdigit/architecture/reviews/2026-11-29-pbdigit419-s6e-plan-rev2-independent-validation.md` (S6EV-1 … S6EV-15).
**Story:** PBDIGIT-419 (the S-6 epic; S-6e is its slice, so no new story is created) · **Scope (D-449):** S-6e-1 plus recording the **time zone only**, proven end to end by a test; the page and the established-existence flow are deferred to S-6c-2b · **Inventory:** `docs/publicdigit/architecture/reviews/2026-11-29-s6e-canonical-discovery-inventory.md` · **S-6 plan:** `docs/plans/20261127-1730-s6-founding-registrar-bootstrap-and-calendar-authority-plan.md` §14.4 Q-1, §14.5, R-4 · **Independent review of Rev 1:** `docs/publicdigit/architecture/reviews/2026-11-29-pbdigit419-s6e-plan-independent-review.md` (APPROVE WITH CHANGES; S6EP-1 … S6EP-14) · **Order:** step 3 of D-442 (unchanged by D-451, which concerns B0 only).

Engineering briefing: 8e9099926f4b4a169d13115017f7b138 (refused: UNRESOLVED_PATH; scope: --package docs/eks/architecture/brainstorming/20261127-2130-eks-s2-membership-pilot-package-draft.md --path app/Contexts/Organisation/Infrastructure/Calendar/GovernanceFoundingRegistrarCalendarAuthority.php --task "S-6e-1 calendar-recording authority")

Engineering briefing: aa54721ede5045c0857dfd59a8074d75 (refused: MISSING_PACKAGE, "no knowledge package for context 'governance'"; scope: --package docs/eks/architecture/brainstorming/20261127-2130-eks-s2-membership-pilot-package-draft.md --path app/Contexts/Governance/Application/Organisational/FoundingRegistrarQuery.php --task "S-6e-1 FoundingRegistrarQuery and shared eligibility rule"; Rev 2, S6EP-11)

**How the briefings shape this plan.** Both contexts were briefed separately (EKS-85) and both were refused. **No architectural answer is invented:** every rule cites a decision or file:line evidence; every open point is a numbered decision (§6).

## Revision history
- **Rev 1** (`d296139b2`): design, Q-E1 … Q-E5.
- **Rev 2** (`45c404ca8`): addresses the independent review S6EP-1 … S6EP-14 and the Principal DDD Architect's review of it (mandatory corrections 1–10). *Provenance (S6EV, validation §1): that review was given to Session A in the session by the Principal, not stored in the repository; its substance is reflected in the corrections listed below.* Changes:
  - **S6EP-1:** the reuse mechanism is named — **extraction** of a shared Governance Application rule (recommended), or a guarded copy — as an explicit approval gate **D-S1** (§6). `FoundingRegistrarRecordingAuthority.php` is listed in §8; the tier is reclassified (still R2).
  - **S6EP-2:** Q-E2 rewritten against D-356, D-426 (1) and D-239; the rule is proposed as a **named, single-purpose exception**, computed through the existing `ZoneRules::localDateOf` with `Etc/GMT+12`; the delay figure corrected to **up to about 26 hours**.
  - **S6EP-3:** an exception → outcome table (§5.4) with the open policy points as decision **D-S2**.
  - **S6EP-4:** the second absence assertion (`OrganisationServiceProviderTest.php:51-53`) and the "no implementation" docblocks are listed and replaced by positive assertions.
  - **S6EP-5:** the day rule for `RecordEstablishedExistence` is part of Q-E2.
  - **S6EP-6, S6EP-7:** isolation cases, the end-to-end harness, the positive database-isolation gate, the routing state and the no-open-transaction rule are specified (§7); stop conditions added (§9).
  - **S6EP-8:** planted faults added; "the bootstrap binding is never read" becomes an Architecture assertion.
  - **S6EP-9:** objective qualified; the hard-coded next D-number removed.
  - **S6EP-10 … S6EP-14:** query placement (§5.1), briefing record (above), clock-read wording (Q-E1), the `bool` limit (§5.4), and the mutual published-language imports and concurrent B0 (§4, §10).
- **Rev 2.1** (this): the independent validation's corrections; **no design change, no decision taken**:
  - **S6EV-1 (MAJOR):** the D-391 (5) guard `GovernanceRecordingAuthorityBoundaryTest` is extended to `FoundingRegistrarEligibility` and `FoundingRegistrarQuery` (§5.5, §8, fault 14).
  - **S6EV-2:** the caller tripwire matches only the handler class names, with an exact allow-list (§5.5).
  - **S6EV-3:** the adapter's `ZoneRulesUnusable` added to §5.4 (row 7a) and to decision D-S2 (a).
  - **S6EV-4:** tests for §5.4 rows 3 and 5 added (§7.2, §7.4).
  - **S6EV-5:** the query's docblock must state the `bool` limit and that it is not a recording authority (§5.1).
  - **S6EV-6:** fault 3 gets a concrete detector (a spy `ZoneRules`) and an Architecture text guard (§5.5, §7.2).
  - **S6EV-7:** "nothing recorded" defined precisely (the boundary head excepted); both synthetic ids allow-listed (§7.4).
  - **Observations:** S6EV-8 (identity guard as isolation evidence), S6EV-9 (no `TestRouting`; a future `from`), S6EV-10 (characterisation base, read-sequence pins, restoration evidence), S6EV-12 (conditional paths of D-S2 (a)(ii); outage disclosure), S6EV-13 (`Etc/GMT+12` literal guard), S6EV-14 (D-239 wording) applied; S6EV-11 (story sync) done in PBDIGIT-419; **S6EV-15 is outside S-6e** and becomes backlog item PBDIGIT-430, not part of this slice.

## 1. Objective (business)
Today, no real organisation has a "today": `OrganisationCalendarQuery::today()` answers `NotEstablished`, because nothing may record a time zone (D-416). S-6e builds and binds the authority that lets **the founding registrar, and only the founding registrar** (D-381), establish the organisation's time zone, and **proves in the end-to-end test** that afterwards `today()` answers with a date.

**What S-6e does not deliver (S6EP-9):** with the caller tripwire (Q-E4), no production code calls the calendar commands, so **outside tests no organisation obtains a "today" after S-6e either**. D-416's recorded consequence still holds in practice until the page (S-6e-2) or S-6c-2b is authorised. S-5's guard "recording date ≤ the organisation's today" (D-439 T-1, D-441 (3)) can then rely on a built and proven authority; S-7 later needs "in good standing today" (gate plan :23).

## 2. Background: verified state and decided rules
**Already built (consumed; changed only where §8 says):**
| Element | Evidence |
|---|---|
| `OrganisationCalendarQuery::today(TenantId): LocalDateAnswer` (a date, or refused `NotEstablished` / `BeforeCalendar` / `Unavailable`); `NotTheRoutedOrganisation` propagates (I-6) | `app/Contexts/Organisation/Application/Published/OrganisationCalendarQuery.php:27, :58-75`; D-424; D-426 (2) |
| `EstablishTimeZoneHandler` / `RecordEstablishedExistenceHandler`: read the clock once (`$at`), then `mayRecord`, before any repository access; **no catch around `mayRecord`** | `Application/Calendar/EstablishTimeZoneHandler.php:35-44`; `RecordEstablishedExistenceHandler.php:35-44` |
| `CalendarCommandOutcome` already has `NotAuthorised` and `Unavailable` | `Application/Calendar/CalendarCommandOutcome.php:15, :20` |
| `CalendarAuthority::mayRecord(TenantId, ActorId, CalendarAct): bool`, **unbound** | `Ports/CalendarAuthority.php:20`; `tests/Architecture/OrganisationCalendarAuthorityAbsenceTest.php`; `tests/Feature/Contexts/Organisation/Calendar/OrganisationServiceProviderTest.php:51-53` |
| `ZoneRules::localDateOf(ZoneId, Instant): CalendarDate` — the single instant → date conversion; the IANA adapter knows the tzdb fixed-offset zones (`Etc/GMT+12` is listed under `ALL_WITH_BC`, checked 2026-11-29) | `Ports/ZoneRules.php:27`; `Infrastructure/Calendar/PhpIanaZoneRules.php:19, :37` |
| The founding-registrar rule, in **Governance Infrastructure**: no registrar → undetermined; holder; **office**; day not before `from`; statutes and naming decision filed → undetermined | `app/Contexts/Governance/Infrastructure/Organisational/FoundingRegistrarRecordingAuthority.php:42-71` (bound since GB-1, D-431) |
| Its ports are Governance **Application** ports: `FoundingRegistrarRepository::findFoundingRegistrar`, `FiledDocuments::isFiled` | `Application/Organisational/Ports/FoundingRegistrarRepository.php:13`; `Ports/FiledDocuments.php:18` |
| The published-query precedent `AttestedMembershipAuthorityCheck`: closes the boundary first (`KnowledgeBoundaryQuery`), malformed input throws `\InvalidArgumentException` before any read, "ask outside your own transaction"; class in `Application/Organisational/`, answer types in `PublishedLanguage/` | `Application/Organisational/AttestedMembershipAuthorityCheck.php` docblock items 1–2; `tests/Architecture/baselines/published-language.json:2-4` |
| The boundary close throws `\LogicException` inside an open transaction | `Infrastructure/Organisational/GovernanceDecisionLogCloser.php:36-37` |
| `GovernanceDays::dayOf(y, m, d)` (published) | `…/PublishedLanguage/GovernanceDays.php:33` (D-412, D-415) |
| The registrar's Governance `PersonRef` **is** Identity's R | D-433 Q-6 |

**Decided rules this slice obeys:** D-381 (the registrar is the authority basis for both calendar acts); D-416 and D-433 Q-1 = A (the published `FoundingRegistrarQuery` + an Organisation Infrastructure adapter; Organisation's Domain and Application import nothing new, D-376; `ActorId` carries R); D-391 (5) (the bootstrap binding is never cited as authority); D-426 (1) (`NotEstablished` is undetermined: wait or refuse, never default); D-357, D-366 (close, then read); S-6 plan R-4 (the absence guard is **replaced, never deleted**); D-449 (scope).

## 3. Scope
**In:**
- **Governance:**
  - `FoundingRegistrarQuery` (published; Application) and its `published-language.json` entry;
  - **if D-S1 = (A):** the extracted internal rule `FoundingRegistrarEligibility` (Application) and the **behaviour-preserving** delegation from `FoundingRegistrarRecordingAuthority` to it.
- **Organisation:**
  - `GovernanceFoundingRegistrarCalendarAuthority` (Infrastructure) implementing `CalendarAuthority`, and its binding in `OrganisationServiceProvider`;
  - **if Q-E1 = (a):** `CalendarAuthority::mayRecord` gains `Instant $at`, and the two P1 handlers pass the `$at` they already read;
  - the "no implementation" docblocks updated (`CalendarAuthority.php:14-16`, `EstablishTimeZoneHandler.php:22`, `OrganisationServiceProvider.php:30-31`).
- **Guards:** the absence guards replaced by positive "exactly this one" guards (R-4; both sites, S6EP-4); the caller tripwire (Q-E4); the boundary assertions (§5.5).
- **One end-to-end test** on the isolated PostgreSQL cluster (§7.4).
- Guide, evidence.

**Out:** the page (S-6e-2), the HTTP edge, the established-existence flow and S-6c-2b (D-449); S-5 and its comparison type; any change to the time-zone rules, `today()`, Governance Days or the calendar model; any redesign of the Governance registrar model (D-S1 extracts, it does not redesign); a later administrator office (D-381); production (D-288); anything of B0 (PBDIGIT-429).

## 4. Strategic DDD check
1. **Owner:** Organisation owns `CalendarAuthority` and the calendar facts (D-376). Governance owns the founding-registrar fact and publishes the query (D-433).
2. **Another context affected:** Governance, through one new published query (approved, D-433) and, if D-S1 = (A), an internal refactor of one GB-1 class. Identity is not touched (R arrives as the `ActorId` value, D-433 Q-6).
3. **Published Language:** yes — `FoundingRegistrarQuery` is listed; `GovernanceDays` is already listed.
4. **Ownership change:** none.
5. **Context-map change:** none new. "Governance → Organisation: whether the actor may act" exists (`docs/publicdigit/architecture/publicdigit-strategic-ddd-baseline.md:154`; `…-rev3.md:133`).

**Mutual published-language use (S6EP-14).** After S-6e, Organisation Infrastructure imports Governance published language, while Governance Infrastructure already imports Organisation's published `RootUnitIdentity` (`InterimRootUnitsAsAt.php:11`). Both directions go through published language only and form no class cycle; this is stated so that context-map readers do not misread it.

## 5. Tactical design (proposed)

### 5.1 `FoundingRegistrarQuery` (Governance, published)
- **Signature (D-433 Q-1, approved):** `isFoundingRegistrar(TenantId $organisation, string $personRef, int $day): bool`.
- **Placement (S6EP-10):** `app/Contexts/Governance/Application/Organisational/FoundingRegistrarQuery.php`, following the **code convention** of the only existing published query (`AttestedMembershipAuthorityCheck`: query class in `Application/Organisational/`, answer types in `PublishedLanguage/`). S-6 plan §14.3 said `PublishedLanguage/`; Rev 2 departs from that location only, because the query returns `bool` and has no answer type to place. **Disclosed for the Principal's approval of Rev 2.**
- **Behaviour, in order:**
  1. Malformed request (an empty `personRef`, a negative day) → `\InvalidArgumentException` before any read (precedent item 1).
  2. **Close, then read** the knowledge boundary (Q-E5; D-357, D-366) through `KnowledgeBoundaryQuery`. Not closed → `false`.
  3. Evaluate the shared rule (§5.2) **without the office check** (the question is "is this person the registrar", D-433 wording): `true` only when a registrar is recorded, the person is its holder, the day is not before `from`, and both documents are filed. Everything else → `false` (fail closed; D-167 "waits" collapses into `false`, §5.4).
- Must be asked **outside any open transaction** (the close throws otherwise, §5.4).
- **Published contract text (S6EV-5; precedent `AttestedMembershipAuthorityCheck.php:27-47`):** the query's docblock must state, for future consumers: (1) `false` collapses three cases — boundary not closed (transient), undetermined (D-167: no registrar, a document not filed; a retry may succeed) and refused — so `false` is never "final"; (2) it is **not a recording authority**: the office is deliberately not checked, so `true` does not mean "may record Governance facts"; (3) ask outside any open transaction; (4) which exceptions propagate (§5.4). No contract change.

### 5.2 The shared rule (decision D-S1)
**(A, recommended) Extract.** A new **internal** (not published) Governance Application class `FoundingRegistrarEligibility`, using only the existing Application ports `FoundingRegistrarRepository` and `FiledDocuments`, in **two steps**, so that the existing authority keeps its exact order of checks and reads:
- `holderOf(TenantId, PersonRef): ` the recorded registrar if this person holds it, else a "no registrar" or "not the holder" result;
- `commencedAndFiled(FoundingRegistrar, Day): ` "before commencement", "document `d` not filed", or "eligible".

`FoundingRegistrarRecordingAuthority::check` becomes: `holderOf` → **its own office check** (unchanged) → `commencedAndFiled` → the same `RecordingAnswer` kinds and reason strings as today. `FoundingRegistrarQuery` uses: close → `holderOf` → `commencedAndFiled`.
- **Behaviour preservation is proven, not asserted:** before the extraction, characterisation tests — **extending the existing** `tests/Unit/Contexts/Governance/Infrastructure/Organisational/FoundingRegistrarRecordingAuthorityTest.php` (S6EV-10) — pin `FoundingRegistrarRecordingAuthority`'s answers (kind **and** reason text) for every branch of `:44-61`, including office mismatch combined with a day before `from` (the office refusal must still win), and the read sequence (no `isFiled` read when the holder or office check refuses). They stay green unchanged after the extraction.
- **Consequence:** scope widens into a class accepted with GB-1 (D-431); paths added in §8; tier re-run (still R2).
- **Stop:** if the extraction cannot keep every pinned answer and the read sequence, stop and report (§9).

**(B) Guarded copy.** The query re-implements holder / `from` / documents. Parity fixtures must cover every branch of `:44-61` except the office branch. This deviates from S-6 plan §14.4 ("its implementation reuses that rule") and leaves two implementations to keep consistent.

### 5.3 `GovernanceFoundingRegistrarCalendarAuthority` (Organisation Infrastructure)
- Constructor: `FoundingRegistrarQuery`, `ZoneRules` (an Organisation Application port; no new import).
- `mayRecord(TenantId $organisation, ActorId $actor, CalendarAct $act, Instant $at): bool` (Q-E1 = a):
  1. **Acts (Q-E3):** `EstablishTimeZone` and `RecordEstablishedExistence`, per D-381. Any other act → `false`.
  2. **The day (Q-E2):** `ZoneRules::localDateOf(ZoneId::fromString('Etc/GMT+12'), $at)` → `GovernanceDays::dayOf(y, m, d)`. No hand-written offset arithmetic.
  3. Ask `FoundingRegistrarQuery::isFoundingRegistrar($organisation, $actor->value(), $day)` with **the same** `TenantId`, and return the answer, except as §5.4 says.
- It never reads the bootstrap binding (D-391 (5)) and imports no Identity type (§5.5).
- **Binding:** `CalendarAuthority` → the adapter in `OrganisationServiceProvider`; development and test only (D-288).

### 5.4 Exception and outcome policy (S6EP-3; open points are decision D-S2)
| # | Situation | Source | Proposed treatment | Decided by |
|---|---|---|---|---|
| 1 | No registrar; not the holder; day before `from`; a document not filed | the rule (§5.2) | `false` → `NotAuthorised`; nothing written | D-167, D-357 |
| 2 | Boundary **not closed** (a concurrent close holds the head; the committed boundary does not cover now) | `KnowledgeBoundaryQuery` returns not-closed | `false` → `NotAuthorised`; a retry may succeed | D-357, D-366 |
| 3 | Boundary close **inside an open transaction** | `GovernanceDecisionLogCloser.php:36-37` (`\LogicException`) | **propagates** — a programming error, never converted. Prevented by construction: the handlers ask before any write and outside any transaction; a test proves it | — (programming error) |
| 4 | `TenantId` is not the routed organisation | routed repositories (`NotTheRoutedOrganisation`, I-6) | **propagates**, as `today()` does (`OrganisationCalendarQuery.php:27`) | **D-S2 (b)** |
| 5 | `ActorId` value is not a usable `PersonRef` | `PersonRef::fromString` (`\InvalidArgumentException` on empty) | cannot occur: `ActorId` already refuses empty (`Shared/Domain/ValueObjects/ActorId.php:11-12`), the only `PersonRef` refusal. Any other string is simply "not the holder" → row 1. A test pins it | — |
| 6 | A stored registrar record that does not reconstitute | `FoundingRegistrar::reconstitute` (`InconsistentStoredRecord`) | **propagates** — an integrity failure, never "not authorised" | — (invariant) |
| 7 | **Store failure** (Governance or Organisation database) | infrastructure exceptions; Governance declares no "unavailable" exception today | **D-S2 (a):** (i) **propagates** (recommended; the S-4 adapter precedent, `GovernanceAttestedMembershipAuthority` catches nothing; fail closed holds because the check runs before any write); or (ii) the adapter maps it to a new declared `CalendarAuthorityUnavailable` and the handlers return the existing `Unavailable`; or (iii) `false` (`NotAuthorised`) — not recommended: it hides an outage as a refusal. **Disclosed (S6EV-12):** under (i) an outage reaches the caller as an exception from the command, not as `Unavailable` | **D-S2 (a)** |
| 7a | **The adapter's own `ZoneRulesUnusable`** (S6EV-3): the installed rules no longer know `Etc/GMT+12`, or the local year is outside 1 … 9999 | `ZoneRules.php:24-27`; `PhpIanaZoneRules.php:44-45, :52-53`; `today()` maps it to `Unavailable` (`OrganisationCalendarQuery.php:83-86`) | a declared operational failure, **not** a programming error (so not row 8); treated **the same way as row 7** under D-S2 (a): (i) propagate (recommended, one policy for operational failures), (ii) map to `Unavailable`, (iii) `false` (not recommended) | **D-S2 (a)** |
| 8 | Any other exception (programming or invariant error) | — | **propagates**; never caught generically, never converted to `false` or `true` | — |

**The contract stays `bool`** (D-433). Disclosed limit (S6EP-13): `false` collapses "waits" (D-167: undetermined, retry may succeed) and "refused" into one answer, so the handler cannot tell "retry later" from "never". No production caller exists in S-6e (Q-E4); a richer answer, if the page needs one, is a later decision.

### 5.5 Guards
- **Binding guard (R-4), two sites (S6EP-4):**
  - `tests/Architecture/OrganisationCalendarAuthorityAbsenceTest.php` → `OrganisationCalendarAuthorityBindingTest.php`: exactly one class in `app/` implements `CalendarAuthority`, it is this adapter, and `OrganisationServiceProvider` binds it.
  - `tests/Feature/Contexts/Organisation/Calendar/OrganisationServiceProviderTest.php:51-53` `test_the_calendar_authority_is_not_bound` → **replaced** by "bound to exactly `GovernanceFoundingRegistrarCalendarAuthority`". Neither assertion is deleted without its replacement.
- **Caller tripwire (Q-E4; S6EV-2):** a word-bounded match, as `OrganisationPersonRecordCallerTest.php:16-25, :46`, on the **handler class names only** — `EstablishTimeZoneHandler`, `RecordEstablishedExistenceHandler` — over `app/` and `routes/`. **Exact allow-list:** the two handler files themselves and `app/Contexts/Organisation/Infrastructure/OrganisationServiceProvider.php` (only if it names them). The `CalendarAct` enum cases and the adapter, which share the command names, are therefore not matched. Any other hit fails the test.
- **Boundary (structural, S6EP-8):** the adapter imports only Governance published language and Organisation Application/Domain types; **no Identity type and no bootstrap-binding type** (replacing Rev 1's unit test "the bootstrap binding is never read", which a fake cannot observe).
- **D-391 (5) guard extended, not weakened (S6EV-1):** `tests/Architecture/GovernanceRecordingAuthorityBoundaryTest.php` (`ADAPTER` at :19 names only `FoundingRegistrarRecordingAuthority.php`) is extended so that **`FoundingRegistrarEligibility.php` and `FoundingRegistrarQuery.php`** are scanned by the same rules (no Identity, Platform, Bootstrap or Claim import; Governance and Shared only). The existing file stays scanned.
- **No hand-written conversion (S6EV-6, S6EV-13):** a named Architecture text guard over `app/Contexts/Organisation/` that refuses `DateTimeZone`, `setTimezone` and `DateTimeImmutable('@` outside `Infrastructure/Calendar/PhpIanaZoneRules.php`, and allows the literal `Etc/GMT+12` only in the adapter. (`OrganisationCalendarNoLegacyTimezoneTest` checks only the legacy column, so it is not relied on for this.)
- **Published language:** `FoundingRegistrarQuery` listed; the ratchet does not grow (A-3 allows the listed import).

## 6. Decisions for the Principal (options, evidence, recommendation — none is decided here)

**Q-E1: the moment the check uses.** `mayRecord` has no instant (`CalendarAuthority.php:20`); D-433 Q-1 asks "on this day".
- **(a)** Extend the port with `Instant $at`; the handlers pass the `$at` they already read. The check's day is then tied to the recorded instant. *Honest wording (S6EP-12):* under Q-E5 (a) the Governance boundary close reads the database clock separately, so the act is not literally "one clock read"; what (a) guarantees is that the **authority day and the recorded instant are the same moment**. Callers: the two P1 handlers and the test doubles.
- (b) The adapter reads the clock itself: two moments for one act.
- (c) No day: departs from D-433 ("on this day"), so it would amend D-433.

**Recommendation: (a).**

**Q-E2: which day stands for that moment — for both acts (S6EP-2, S6EP-5).**
*The tension.* Before the zone exists the organisation has no local date. D-356 forbids informal or temporary instant → date conversions; D-426 (1) forbids consumers of "today" from using "UTC or server date" or "any other conversion"; D-239 is the earlier rule they build on; `OrganisationCalendarNoLegacyTimezoneTest` states "the local date comes only from the zone recorded in the calendar". None of them addresses an **authority check made before any zone exists**: the conflict is one of principle, not of text. Any rule here therefore needs the Principal to record it **as a named exception**.
- **(a, recommended) "Earliest local date" rule, as a named single-purpose exception:**
  - **Rule:** the authority day is the calendar date of `$at` in `Etc/GMT+12` (UTC−12, the earliest local date on Earth), computed **only** through `ZoneRules::localDateOf` and converted with `GovernanceDays::dayOf`.
  - **Why it is safe:** if `from` is not after the UTC−12 date, it is not after the date in any zone, so the check **never accepts an act made before commencement anywhere**.
  - **Cost:** a correct refusal can persist for **up to about 26 hours** after local commencement (zones reach UTC+14, e.g. `Pacific/Kiritimati`); a retry later succeeds — fail closed.
  - **Scope of the exception (to be stated in the decision):** (1) the founding-registrar calendar-authority check only, for the two calendar acts; (2) it narrowly overrides D-356 and D-426 (1) (and D-239 only as the basis D-426 (1) cites; D-239's own text binds Membership, S6EV-14) for that check alone; (3) it is computed through the existing `ZoneRules` conversion, with no hand-written conversion; (4) it is **not a precedent** for any other Organisation feature, and never a fallback for `today()`.
  - **Existence act (S6EP-5):** the **same rule** applies to `RecordEstablishedExistence`, even though a zone may exist by then — one rule, no zone read in the adapter, no second temporal rule invented.
- (b) The UTC date: can accept up to 12 hours before commencement in western zones; closest to what D-426 (1) forbids.
- (c) The date in the zone being established: the port would carry the zone and the handler would validate it first (`ZoneRules::isKnown` reads no stored state, so P1's "refusal → nothing read or written" survives); but the actor being checked would choose the zone that decides their own authority. For the existence act, (c) would read the recorded zone.

**Recommendation: (a), recorded as the named exception above, for both acts.**

**Q-E3: does the adapter authorise `RecordEstablishedExistence`?** D-381 names the registrar for both acts; D-449 leaves D-381 unchanged and defers only the existence **flow**.
- **(a)** Yes, with the Q-E2 day rule. Nothing calls it in S-6e (Q-E4).
- (b) No — a restriction no decision names.

**Recommendation: (a) (confirmation).**

**Q-E4: containment.** Precedent: S-3 (`OrganisationPersonRecordCallerTest`, D-446 Q-S3-9), S-4 (D-439, D-441 (3)). Today no `app/` or `routes/` file names either handler (grep, review §10).
- **(a)** The caller tripwire (§5.5); S-6e is proven by the end-to-end test only, as S-6c-2a was.
- (b) None: a production caller could appear without the page's checks.

**Recommendation: (a).**

**Q-E5: close, then read.** D-357 and D-366 ("every Governance query … close then read") largely settle it; the published precedent does so. The internal `FoundingRegistrarRecordingAuthority` does not close (it is not a published query) and is not changed in this respect.
- **(a)** Yes, with §5.4 rows 2–3 (not closed → `false`; inside a transaction → propagates as a programming error).
- (b) No — needs an exception decision.

**Recommendation: (a) (confirmation).**

**D-S1: extract or copy the rule (S6EP-1) — a scope approval gate.** (A) extract `FoundingRegistrarEligibility`, behaviour-preserving, into the accepted GB-1 class (§5.2); (B) a guarded copy, deviating from S-6 plan §14.4. **Recommendation: (A).** Until the Principal approves (A), no extraction is made.

**D-S2: exception policy (S6EP-3, S6EV-3).** (a) operational failures — store failure (§5.4 row 7) **and the adapter's `ZoneRulesUnusable` (row 7a)**: **(i) propagate** (recommended; an outage then reaches the caller as an exception, not as `Unavailable`), (ii) map to a declared `CalendarAuthorityUnavailable` → `Unavailable` (adds the conditional paths in §8), or (iii) `false` (not recommended); (b) tenant mismatch (row 4): **propagate** (recommended, as `today()`), or `false`. Rows 1, 2, 3, 5, 6, 8 follow decided rules or are programming / invariant errors.

**Not asked (decided or out of scope):** R as the `ActorId` (D-433 Q-1, Q-6); the query's existence, `bool` signature and publication (D-433 Q-1); S-5's comparison type (S-5's plan); the page and the existence flow (D-449).

## 7. Test-first verification matrix (RED first)
Characterisation tests of existing code are shown able to fail by planted faults; new code starts RED.

### 7.1 Governance, unit
- **Characterisation first (D-S1 = A), in the existing `FoundingRegistrarRecordingAuthorityTest` (S6EV-10):** kind and **exact** reason for: no registrar; another person; office mismatch; office mismatch **and** day before `from` (office wins); day before `from`; statutes not filed; naming decision not filed; all good, **with the exact Authorised evidence text**. Read sequence: no `isFiled` call after a holder, office **or day-before-`from`** refusal; the naming decision is not read when the statutes are unfiled. Green before and after the extraction, unchanged.
- **`FoundingRegistrarQueryTest`:** `true` only when all hold; `false` for no registrar, another person, a day before `from` (and `true` on the day itself), each document unfiled; **the office is not checked** (a registrar whose office differs from any request still answers `true`); boundary not closed → `false`; malformed input (empty ref, negative day) → `\InvalidArgumentException` before any read; the close happens before the first read (call order on fakes).
- **Two organisations:** a registrar recorded in A is `false` for the same `personRef` asked about B.

### 7.2 Organisation, unit (fake query, fixed `ZoneRules` double plus the real `PhpIanaZoneRules` for the date cases)
- R passes through unchanged as `personRef`; the same `TenantId` is passed.
- **The day:** `$at` = commencement day 11:59:59 UTC → the previous UTC−12 date (refused for `from` = that day); 12:00:00 UTC → that date (accepted); and a UTC+14 example showing the refusal window of up to 26 hours.
- **The conversion path (S6EV-6):** a spy `ZoneRules` asserts `localDateOf` is called **exactly once**, with `ZoneId('Etc/GMT+12')` and the same `$at`; a sentinel date returned by the spy alone decides the day passed to the query (so any hand-written conversion is caught).
- **Row 5 unreachable (S6EV-4):** every string `PersonRef::fromString` refuses is already refused by `ActorId` (empty / whitespace; `ActorId` also refuses `"0"`), so no adapter input can raise it; any accepted `ActorId` that is not the holder → `false`.
- Both `CalendarAct`s authorised per Q-E3; nothing else exists to refuse, but an unknown act path is unreachable by enum.
- §5.4: each row has a test — row 1–2 → `false`; row 4, 6, 7 (per D-S2), 8 → propagates (an exception from the fake is not caught and never becomes `true`).
- **Handlers (Q-E1):** each P1 handler passes the `$at` it read (one `now()` call); `mayRecord` is called before any repository call; on `false` nothing is read or written; their existing tests stay green after the signature change.

### 7.3 Architecture
The binding guard (both sites, §5.5); the caller tripwire; the boundary assertion (no Identity, no bootstrap-binding import in the adapter); no hand-written conversion in the adapter; `FoundingRegistrarQuery` listed; ratchet ceilings unchanged.

### 7.4 PostgreSQL, end to end (S6EP-7)
- **Harness:** `scripts/testing/membership-pg.sh` (isolated podman PostgreSQL 15 on 127.0.0.1, random port and password), with the isolated cluster of `FoundingStep6EndToEndTest` (`PlatformPgIsolatedDatabases::isIsolatedRun`, `:43`, `:59`), so the organisation is founded through **S-6c-1's real path** (filing, `BootstrapFoundingRegistrar` with person = R).
- **Positive database-isolation gate (stop condition; S6EV-8):** before the first run, confirm the connected database is the isolated one, not the development database, using the **strong** checks — the harness's recorded PostgreSQL `system_identifier` and the identity check of `MembershipPostgresTestCase` (`:29-41`; `membership-pg.sh:84, :100`) — and record them in the evidence. The environment-variable check `PlatformPgIsolatedDatabases::isIsolatedRun` alone is not sufficient evidence. **A skipped test is not a pass:** the evidence must show the end-to-end tests ran (not skipped).
- **Routing (S6EV-9):** after step 6 the test takes the organisation to `operational` with the existing Platform path (D-433 Q-4: routing outside provisioning starts at `operational`), then routes the calendar command in-process through the **production** routing. The routing double `tests/Feature/Contexts/Organisation/Calendar/TestRouting.php` is **not** used in the end-to-end test, and the production clock (`OrganisationDatabaseClock`) is not replaced. *(U: the exact helper is confirmed at RED; if routing to `operational` needs a production change, stop — §9.)*
- **Two synthetic organisations (S6EV-7):** both ids are placed in the `platform.synthetic_pilots` allow-list of the test's child environment (the harness allows one by default, `FoundingStep6EndToEndTest.php:92`).
- **No open transaction** wraps the act (the close would throw; §5.4 row 3); the test does not use a transaction-wrapping trait for these cases.
- **"Nothing recorded" means (S6EV-7):** no time-zone history row, no established-existence row and no Governance fact is written. The Governance boundary head (`gov_decision_log_heads`, written by the close by design, `GovernanceDecisionLogCloser.php:42, :59`) is **excepted** and not asserted unchanged.
- **Cases:** (1) R establishes `Europe/Berlin` through the production container → `Recorded`; then `today()` answers a date; (2) another person → `NotAuthorised`, nothing recorded; (3) an act before commencement — the registrar recorded with a **future** `from` rather than a fixed clock (S6EV-9) → `NotAuthorised`, nothing recorded; (4) a document unfiled → `NotAuthorised`; (5) **isolation (S6EP-6):** organisations A and B founded with registrars R_A and R_B; R_A acting on B → `NotAuthorised`, nothing recorded in **either** database; B's `today()` still `NotEstablished` after A's zone is set; (6) a `TenantId` that is not the routed organisation → propagates per D-S2 (b), nothing recorded; (7) **§5.4 row 3 (S6EV-4):** the act run inside an open transaction → `\LogicException` propagates, nothing recorded (a real connection is needed; a fake cannot raise it).

### 7.5 Planted faults (each must turn a test RED; reverted; recorded)
1. the adapter always says yes; 2. the day uses UTC instead of UTC−12; 3. hand-written offset arithmetic instead of `ZoneRules` (Architecture); 4. a second implementation of `CalendarAuthority`; 5. a handler wired to a route; 6. the query skips the "documents filed" check; 7. **the query skips the `from` check**; 8. **the query skips the boundary close**; 9. **the adapter catches an exception and returns `true`**, and separately **swallows it as `false`** where D-S2 says propagate; 10. **the adapter passes a different `TenantId`**; 11. **a handler asks the authority after a repository read**; 12. (D-S1 = A) **the extraction drops the office check** from `FoundingRegistrarRecordingAuthority`; 13. the adapter imports an Identity type (Architecture); 14. **the eligibility rule or the query imports an Identity or bootstrap type** (the extended D-391 (5) guard, S6EV-1).

**Evidence per fault (S6EV-10):** the fault's diff, the test that turned RED (name and output), the revert, and the green re-run of that test — the fault is never committed.

### 7.6 Regression
Organisation, Governance, Identity and Platform, unit and PostgreSQL (known: Governance unit 13 legacy GeoUnit errors; PostgreSQL PBDIGIT-421's 17); Architecture (main tree: only PBDIGIT-358's 4).

## 8. Intended paths (classifier run 2026-11-29: **R2**)
| Path | Tier | Condition |
|---|---|---|
| `app/Contexts/Governance/Application/Organisational/FoundingRegistrarQuery.php` | R2 | — |
| `app/Contexts/Governance/Application/Organisational/FoundingRegistrarEligibility.php` | R2 | D-S1 = (A) |
| `app/Contexts/Governance/Infrastructure/Organisational/FoundingRegistrarRecordingAuthority.php` (GB-1, accepted) | R1 | D-S1 = (A) |
| `app/Contexts/Governance/Infrastructure/Organisational/GovernanceOrganisationalServiceProvider.php` | R1 | if a binding is needed |
| `app/Contexts/Organisation/Infrastructure/Calendar/GovernanceFoundingRegistrarCalendarAuthority.php` | R1 | — |
| `app/Contexts/Organisation/Infrastructure/OrganisationServiceProvider.php` | R1 | — |
| `app/Contexts/Organisation/Application/Calendar/Ports/CalendarAuthority.php`, `EstablishTimeZoneHandler.php`, `RecordEstablishedExistenceHandler.php` | R2 | Q-E1 = (a) |
| `tests/Architecture/OrganisationCalendarAuthorityAbsenceTest.php` → `OrganisationCalendarAuthorityBindingTest.php`; the caller tripwire (e.g. `OrganisationCalendarCallerTest.php`); `tests/Architecture/baselines/published-language.json` | R2 | — |
| `tests/Architecture/GovernanceRecordingAuthorityBoundaryTest.php` (extended, S6EV-1); the no-hand-written-conversion guard (S6EV-6) | R2 | the first: D-S1 = (A) |
| `tests/Unit/Contexts/Governance/Infrastructure/Organisational/FoundingRegistrarRecordingAuthorityTest.php` (extended characterisation, S6EV-10) | R0 | D-S1 = (A) |
| `app/Contexts/Organisation/Application/Calendar/CalendarAuthorityUnavailable.php` (new) and catches in the two P1 handlers | R2 | **only if D-S2 (a) = (ii)** (S6EV-12) |
| `tests/Feature/Contexts/Organisation/Calendar/OrganisationServiceProviderTest.php` | R0 | — |
| unit and feature tests under `tests/Unit/Contexts/{Governance,Organisation}/…`, `tests/Feature/Contexts/Organisation/Calendar/…`; test doubles implementing `CalendarAuthority` (e.g. `StubCalendarAuthority`) | R0 | — |

No R3 path, no migration. Reclassify if a path outside this table becomes necessary (that is a stop condition, §9).

## 9. Stop conditions (S6EP-7, review §9)
Stop, keep what is committed, and report with a revised plan if:
- the extraction (D-S1 = A) cannot keep every pinned answer and the read sequence of `FoundingRegistrarRecordingAuthority`;
- the end-to-end harness cannot **positively** confirm the isolated database, or the end-to-end tests would only be skipped;
- routing the founded organisation to `operational` in the test needs a production change;
- any `app/` or `routes/` caller of the calendar handlers is found;
- a path outside §8, a contract change beyond Q-E1, or a decision not listed in §6 is needed.

## 10. Risks
| Risk | Impact | Control |
|---|---|---|
| The wrong person fixes the time zone | Every later local date is wrong | The founding-registrar rule; fail closed; end-to-end refusal and isolation tests; faults 1, 6, 7, 10 |
| The authority accepts before commencement | An act without authority | Q-E2 (a); boundary-instant tests; fault 2 |
| The extraction changes GB-1 behaviour | Recording authority silently changes | Characterisation tests first; fault 12; stop condition |
| **An exception escapes or is disguised** (S6EP-3) | An outage reads as a refusal, or an error as authority | §5.4 table, one test per row; fault 9 |
| **A hand-written date conversion appears** (D-356) | A second conversion path | `ZoneRules` only; Architecture assertion; fault 3 |
| The guard is weakened when replaced | Silent extra implementations | "Exactly one" guards at both sites; fault 4 |
| A production caller appears too early | The calendar is written without the page's checks | Caller tripwire; fault 5 |
| The port change (Q-E1 a) ripples | P1 tests break | Enumerated callers and doubles; regression |
| **Concurrent B0 (PBDIGIT-429)** (S6EP-14) | Textual conflicts in shared Architecture baselines | B0 is Membership tests only (D-451 (3)); S-6e touches no Membership path; check `published-language.json` and ratchet files for conflicting edits before merge |

**Residual:** synthetic, development and test only. No organisation outside tests gets a "today" until the page or S-6c-2b (§1). A later administrator office is still undefined (D-381). The `bool` limit (§5.4).

## 11. Administrator instructions
**None:** no runtime setting and no migration. Production stays locked (D-288).

## 12. Task checklist and next actions
- [x] Project state verified; inventory saved (`386e879d1`)
- [x] Scope decided (D-449)
- [x] Plan Rev 1 (`d296139b2`)
- [x] Independent review of Rev 1: APPROVE WITH CHANGES (report above)
- [x] Plan Rev 2 (`45c404ca8`)
- [x] Independent validation of Rev 2: APPROVE WITH CHANGES (S6EV-1 … S6EV-15; S6EP: 12 resolved, 2 partially → completed in Rev 2.1; no scope added)
- [x] Plan Rev 2.1 (this): S6EV corrections applied; S6EV-3 folded into D-S2 (a); S6EV-15 → PBDIGIT-430 (outside S-6e)
- [x] The Principal decided Q-E1 … Q-E5, D-S1, D-S2 as recommended and approved Rev 2.1 → **D-452**; implementation authorised
- [ ] Implementation test-first in worktree `../nrna1-s6e` → evidence → guide → independent review → acceptance → merge → main-tree verification

**Traceability:** D-148, D-167, D-239, D-288, D-356, D-357, D-366, D-376, D-381, D-391 (5), D-408, D-412, D-415, D-416, D-418, D-424, D-426, D-431, D-433 (Q-1, Q-4, Q-6), D-436, D-439, D-441, D-442, D-446, D-448, D-449, D-451 · PBDIGIT-419 · S-6 plan §14.4 Q-1, §14.5, R-4 · inventory and independent review 2026-11-29.
