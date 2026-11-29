# Plan: S-6e — the calendar-recording authority and the time zone (tactical design)

**CANDIDATE Rev 1 — for review and the Principal's approval. No code, no migration, no implementation authorised.**
**Story:** PBDIGIT-419 (the S-6 epic; S-6e is its slice, so no new story is created) · **Scope (D-449):** S-6e-1 plus recording the **time zone only**, proven end to end by a test; the page and the established-existence record are deferred to S-6c-2b · **Inventory:** `docs/publicdigit/architecture/reviews/2026-11-29-s6e-canonical-discovery-inventory.md` · **S-6 plan:** `docs/plans/20261127-1730-s6-founding-registrar-bootstrap-and-calendar-authority-plan.md` §14.4 Q-1, §14.5 · **Order:** step 3 of D-442.

Engineering briefing: 8e9099926f4b4a169d13115017f7b138 (refused: UNRESOLVED_PATH; scope: --package docs/eks/architecture/brainstorming/20261127-2130-eks-s2-membership-pilot-package-draft.md --path app/Contexts/Organisation/Infrastructure/Calendar/GovernanceFoundingRegistrarCalendarAuthority.php --task "S-6e-1 calendar-recording authority")

**How the briefing shapes this plan.** No knowledge package maps an Organisation or Governance path, so the briefing was refused. **No architectural answer is invented:** every rule below cites a decision or the inventory's file:line evidence, and every gap is a numbered question (§6).

**Risk tier: R2 (EP-01 plan required),** from `npm run engineering-path:classify` over the intended paths (§8):
- **R2:** the Governance published query; the architecture guards; `published-language.json`.
- **R1:** the Organisation adapter and both providers.
- **R0:** ordinary tests.
- **No R3 path; no migration.**

**Why R2 and not lower:** the slice opens a production write path that is closed today. `CalendarAuthority` has been deliberately unbound since D-376, and the guard that enforces this would be **replaced**. A wrong authority answer would let someone other than the founding registrar fix the organisation's time zone, and with it every later local date, and every "today", that Membership, the Newsletter and the Forum will rely on.

## 1. Objective (business)
Today, no real organisation has a "today": `OrganisationCalendarQuery::today()` answers `NotEstablished`, because nothing outside tests may record a time zone (D-416). S-6e lets **the founding registrar, and only the founding registrar** (D-381), establish the organisation's time zone. After that, `today()` answers with a date.

S-5 needs exactly this for its guard "recording date ≤ the organisation's today" (D-439 T-1, D-441 (3)), and later S-7 needs it for "in good standing today" (gate plan :23).

## 2. Background: verified state and decided rules
**Already built (consumed, not changed):**
| Element | Evidence |
|---|---|
| `OrganisationCalendarQuery::today(TenantId): LocalDateAnswer` (date or refused `NotEstablished` / `BeforeCalendar` / `Unavailable`) | `app/Contexts/Organisation/Application/Published/OrganisationCalendarQuery.php:58-75`; accepted with P2 (D-424); "the calendar code the minimum target needs is complete" (D-426 (2)) |
| `EstablishTimeZone` and its handler: one clock read, then `CalendarAuthority::mayRecord`, before any repository access | `Application/Calendar/EstablishTimeZoneHandler.php:35-44` |
| `CalendarAuthority::mayRecord(TenantId, ActorId, CalendarAct): bool`, **no implementation in `app/`** | `Ports/CalendarAuthority.php:18-21`; `tests/Architecture/OrganisationCalendarAuthorityAbsenceTest.php` |
| The founding-registrar rule: holder; office; day not before `from`; statutes and naming decision filed; otherwise undetermined or refused | `app/Contexts/Governance/Infrastructure/Organisational/FoundingRegistrarRecordingAuthority.php:44-74` (bound since GB-1, D-431) |
| `GovernanceDays::dayOf(y, m, d)` (published language) | `…/PublishedLanguage/GovernanceDays.php:33` (D-412, D-415, D-439) |
| The registrar's Governance `PersonRef` **is** Identity's R | D-433 Q-6 |
| Merge state (verified 2026-11-29): S-1, S-2a-1/2, GB-1, P2, P3a, S-6c-1, S-6c-2a, S-6d, S-4, GB-4, S-3 are all ancestors of `election-flow-updated` | `git merge-base --is-ancestor` |

**Decided rules this slice obeys:**
- **D-381:** the founding registrar is the authority basis for the initial time zone and the established existence. Any later administrator office is deferred.
- **D-416:** a separate capability; any new Governance published query needs its own approval. **D-433 Q-1 = A gives that approval:** `FoundingRegistrarQuery` ("is this `PersonRef` the organisation's recorded founding registrar on this day, with its documents filed?"), listed in `published-language.json`, plus an Organisation Infrastructure adapter implementing `CalendarAuthority`. Organisation's Domain and Application import nothing new (D-376). The `ActorId` carries R.
- **D-391 (5):** the bootstrap binding is never cited as authority.
- **D-426 (1):** consumers treat `NotEstablished` as undetermined: wait or refuse, never default.
- **S-6 plan R-4:** the absence guard is **replaced, never deleted**.
- **D-449 (this gate):** scope is S-6e-1 plus the time zone only.

## 3. Scope
**In:**
- **Governance:** `FoundingRegistrarQuery` (published; Application), reusing the founding-registrar rule; its `published-language.json` entry.
- **Organisation Infrastructure:**
  - `GovernanceFoundingRegistrarCalendarAuthority` implementing `CalendarAuthority`;
  - its binding in `OrganisationServiceProvider`.
- **Guards:**
  - `OrganisationCalendarAuthorityAbsenceTest` replaced by `OrganisationCalendarAuthorityBindingTest`: **exactly one** implementation, this adapter, bound;
  - a caller tripwire for the calendar handlers (Q-E4).
- **One end-to-end test** on PostgreSQL. A founded synthetic organisation (S-6c-1's path) has its registrar establish the time zone through the production wiring, and then `today()` answers a date. Nobody else can do it.
- Guide, evidence.

**Out:**
- The page (S-6e-2), the HTTP edge, the established-existence recording flow, and S-6c-2b: deferred by D-449.
- S-5, including its guard and its comparison type (an S-5 plan item).
- Any change to time-zone rules, `today()`, Governance Days or the calendar model.
- A later administrator office (D-381).
- Production (D-288).

## 4. Strategic DDD check
1. **Owner:** Organisation owns `CalendarAuthority` and the calendar facts (D-376). Governance owns the founding-registrar fact and publishes the query (D-433).
2. **Another context affected:** Governance, through one new published query (approved, D-433). Identity is not touched: R arrives as the `ActorId` value (D-433 Q-6).
3. **Published Language:** yes. `FoundingRegistrarQuery` is added to `published-language.json`. Organisation consumes it, and `GovernanceDays`, which is already published.
4. **Ownership change:** none.
5. **Context-map change:** none new. Governance → Organisation is "whether the actor may act" (AuthorityCheck pattern, ratified baseline :154).

## 5. Tactical design (proposed)
- **`FoundingRegistrarQuery::isFoundingRegistrar(TenantId $organisation, string $personRef, int $day): bool`**, in `Governance/Application/Organisational/PublishedLanguage/`:
  - It answers `true` only when a founding registrar is recorded for the organisation, the person is its holder, the day is not before its `from`, and its statutes and naming decision are filed. These are the same rules as `FoundingRegistrarRecordingAuthority`, shared through the existing ports `FoundingRegistrarRepository` and `FiledDocuments`, not copied.
  - Everything else is `false`, including undetermined: fail closed (D-167, D-357).
  - Whether it closes the knowledge boundary first: Q-E5.
  - **The office check is not part of it.** The question is "is this person the registrar", with no recording office involved (D-433 wording).
- **`GovernanceFoundingRegistrarCalendarAuthority implements CalendarAuthority`**, in `Organisation/Infrastructure/Calendar/`:
  - It turns the `ActorId` value (R) into the query's `personRef`;
  - it works out **the day** (Q-E1, Q-E2);
  - it asks the query, and returns its answer.
  - **Acts it authorises:** Q-E3.
  - It never reads the bootstrap binding (D-391 (5)).
- **Binding:** `CalendarAuthority` → the adapter, in `OrganisationServiceProvider`; development and test only (D-288).
- **Guards:**
  - **Binding guard:** exactly one class in `app/` implements `CalendarAuthority`, it is this adapter, and the provider binds it. This replaces the absence test (R-4).
  - **Caller tripwire:** nothing in `app/` or `routes/` names `EstablishTimeZoneHandler` or `RecordEstablishedExistenceHandler`, until the page or S-6c-2b is authorised (Q-E4).
  - **Published language:** the new query is listed.
  - **Boundary:** the adapter imports only Governance published language.
- **Failure semantics:**

| Situation | Outcome |
|---|---|
| The query cannot read the store | `false`: not authorised, nothing written. The handler's existing outcome is `NotAuthorised`; whether a distinct "unavailable" is needed is Q-E5 |
| The registrar is not yet recorded or the documents are not filed | `false` (D-167: the act waits) |
| Not the registrar | `false` |

  **No change to `EstablishTimeZoneHandler`'s outcomes** beyond what Q-E1 requires.

## 6. Questions for the Principal (with options and a recommendation)

**Q-E1: where does the adapter get the moment it checks against?**
`mayRecord` has no instant. The handler has already read the organisation database's clock once (D-418; P1's "read the clock once").
- **(a)** Extend the port to `mayRecord(TenantId, ActorId, CalendarAct, Instant $at)`. The handler passes the instant it already read: one clock read, one moment for the whole act. This changes an Organisation Application port; its callers are the two P1 handlers and the test doubles.
- (b) The adapter reads the clock itself, a second read. That gives two moments for one act.
- (c) The adapter checks no day at all, only "is the registrar, documents filed". This departs from D-433's "on this day", so it would need you to amend that.

**Recommendation: (a).**

**Q-E2: which day stands for that moment?** Before the time zone exists, the organisation has no local date. That absence is exactly what this act ends.
- **(a)** The **earliest local date anywhere on Earth** at that instant: the calendar date at UTC−12:00, converted with `GovernanceDays::dayOf`. If the registrar's `from` is not after that date, it is not after the date in any time zone, so the check **never accepts an act made before the registrar's commencement**. It may refuse for at most about a day after commencement in far-eastern zones, and a retry later succeeds: fail closed.
- (b) The UTC date. This is simpler, but it can accept an act up to 12 hours before commencement in western zones.
- (c) The date in the zone being established. The authority check runs before the zone is validated, and the port carries no zone; it would need a wider port change.

**Recommendation: (a).** This is a rule for one act only, the initial establishment, so it is recorded as an implementation choice for your approval, not as a general time rule.

**Q-E3: does the adapter authorise `RecordEstablishedExistence` too?**
- **(a)** Yes. D-381 names the registrar for both acts. Nothing calls existence recording in S-6e (Q-E4), so this only states the decided rule.
- (b) No. Refuse existence until its own slice. This would add a restriction that no decision names.

**Recommendation: (a).**

**Q-E4: containment.**
- **(a)** A caller tripwire: no production code calls the calendar handlers until the page or S-6c-2b is authorised, as for S-3 and S-4. S-6e is proven by the end-to-end test only, as S-6c-2a was.
- (b) No tripwire.

**Recommendation: (a).**

**Q-E5: does `FoundingRegistrarQuery` close the knowledge boundary first (D-357, D-366)?**
- **(a)** Yes, like every Governance published query since S3-1d: close, then read. If the boundary is not closed, the answer is `false` (fail closed); the act waits and a retry may succeed. The query must therefore not run inside an open transaction. The handler calls the authority outside its own transaction (`EstablishTimeZoneHandler.php:35-44`); this is to be verified by a test.
- (b) No, and say why. Founding facts are written at provisioning before `operational`, but D-357 makes no exception for them.

**Recommendation: (a).**

**Not asked (decided or out of scope):**
- R as the `ActorId` (D-433 Q-1, Q-6);
- the query's existence and its publication (D-433 Q-1);
- S-5's comparison type, a calendar date or a Governance Day (S-5's plan);
- the page and existence recording (D-449).

## 7. Test-first verification matrix (RED first)
- **Unit, Governance (`FoundingRegistrarQueryTest`):** `true` only when all conditions hold. `false` when there is no registrar, another person, a day before `from`, or a document not filed. `false` when the boundary is not closed (Q-E5). **Parity** with `FoundingRegistrarRecordingAuthority` on the same fixtures.
- **Unit, Organisation (adapter, with a fake query):**
  - R passes through as `personRef`;
  - the day is the UTC−12 date of the instant (Q-E2), including at the day boundaries (UTC 11:59 and 12:00);
  - each `CalendarAct` per Q-E3;
  - the bootstrap binding is never read.
- **Unit, the port change (Q-E1):** the P1 handlers pass the instant they read; still one clock read; their existing tests stay green.
- **PostgreSQL, end to end:**
  - A synthetic organisation founded through S-6c-1's path has its registrar (R) establish `Europe/Berlin` through the production container. Then `today()` answers a date.
  - Another person is refused, an act before commencement is refused, and an act with documents unfiled is refused. Nothing is recorded in each case.
  - Organisation isolation.
- **Architecture:**
  - the binding guard (exactly one implementation, bound);
  - the caller tripwire;
  - `FoundingRegistrarQuery` listed in published language;
  - the adapter imports only Governance published language;
  - the ratchet does not grow.
- **Planted faults:**
  - the adapter always says yes;
  - the day uses UTC instead of UTC−12;
  - a second implementation of `CalendarAuthority`;
  - a handler wired to a route;
  - the query skips the "documents filed" check.
- **Regression:**
  - Organisation, Governance, Identity and Platform, unit and PostgreSQL;
  - Architecture (main tree: only PBDIGIT-358's 4).

## 8. Intended paths (classified R2 above)
- `app/Contexts/Governance/Application/Organisational/PublishedLanguage/FoundingRegistrarQuery.php`
- `app/Contexts/Governance/Infrastructure/Organisational/GovernanceOrganisationalServiceProvider.php` (if it needs a binding)
- `app/Contexts/Organisation/Infrastructure/Calendar/GovernanceFoundingRegistrarCalendarAuthority.php`
- `app/Contexts/Organisation/Infrastructure/OrganisationServiceProvider.php`
- If Q-E1 = (a): `app/Contexts/Organisation/Application/Calendar/Ports/CalendarAuthority.php` and the two P1 handlers. **This is an Application-layer change (R2), to be reclassified when Q-E1 is decided.**
- `tests/Architecture/OrganisationCalendarAuthorityAbsenceTest.php` → `OrganisationCalendarAuthorityBindingTest.php`; a caller tripwire; `tests/Architecture/baselines/published-language.json`
- Tests under `tests/Unit/Contexts/Governance/…`, `tests/Unit/Contexts/Organisation/Calendar/…`, `tests/Feature/Contexts/Organisation/Calendar/…`

## 9. Task checklist
- [x] Project state verified; inventory saved (`386e879d1`)
- [x] Scope decided (D-449)
- [x] This plan (CANDIDATE Rev 1)
- [ ] Independent review of this plan
- [ ] The Principal answers Q-E1 … Q-E5 and approves → a D-number (next free D-450); implementation authorised
- [ ] Implementation test-first in worktree `../nrna1-s6e` → evidence → guide → independent review → acceptance → merge → main-tree verification

## 10. Risks
| Risk | Impact | Control |
|---|---|---|
| The wrong person fixes the time zone | Every later local date is wrong | Founding-registrar rule; fail closed; end-to-end refusal tests; planted "always yes" fault |
| The authority accepts before commencement | An act without authority | Q-E2 (a), with day-boundary tests |
| The guard is weakened when replaced | Silent extra implementations | An "exactly one" guard; planted second-implementation fault |
| A production caller appears too early | The calendar is written without the page's checks | Caller tripwire |
| The port change (Q-E1 a) ripples | P1 tests break | A small, enumerated set of callers; regression |

**Residual:** synthetic, development and test only. No organisation outside tests is founded until S-6c-2b. A later administrator office is still undefined (D-381).

## 11. Administrator instructions
**None:** no runtime setting and no migration. Production stays locked (D-288).

## 12. Next actions
1. An independent review of this plan.
2. The Principal's answers to Q-E1 … Q-E5, and approval.
3. Implementation test-first, only after that approval.

**Traceability:** D-148, D-167, D-288, D-357, D-366, D-376, D-381, D-391 (5), D-408, D-412, D-415, D-416, D-418, D-424, D-426, D-433 (Q-1, Q-6), D-436, D-439, D-441, D-442, D-448, D-449 · PBDIGIT-419 · S-6 plan §14.4 Q-1, §14.5 · inventory 2026-11-29.
