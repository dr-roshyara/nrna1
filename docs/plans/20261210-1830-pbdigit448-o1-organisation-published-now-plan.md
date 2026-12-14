# PBDIGIT-448 O-1: Organisation's published "now" for an organisation — EP-01 plan proposal, Rev 1.5.2

- **Status:** **PROPOSED, Rev 1.5.2 — RULED by D-551: Q-O1-1 YES (`NotEstablished` without a stored time zone; the clock is not read; no fallback); Q-O1-2 (b) (C-2 lists; O-1 lists nothing; D-408 and S-7 unchanged). Awaiting the separate O-1 implementation GO** (`docs/publicdigit/architecture/reviews/2026-12-11-newsletter-r1-go-requests.md`, GO-2). Earlier: **PROPOSED, Rev 1.5.1 — ready for the Principal's decision and a separate implementation GO** (final focused review of Rev 1.5: ACCEPT WITH CONDITIONS, FO1-1 … 5, applied). The Principal's reviewer's final review (2026-12-11): design sound; Q-O1-1 YES; **Q-O1-2 only with an explicit S-7/D-408 resolution** → the source wording checked (§10): **the accepted rule is first-importer listing, so the recommendation changes to (b)**. **Implementation, when authorised, is strict TDD first.**
- **Owner:** Session A (Organisation context, PublicDigit).
- **Engineering briefing: skipped — EKS-85 suspended for Session A (EKS-127 / G-3 decision record §12)**
- **Commissioned by:** the Principal's review of C-1 Rev 2.4.1 (2026-12-10), Part B: "establish the published Organisation `now()` contract required by Newsletter R1, preserving Organisation's ownership of organisational time".

## 0. Revision history
| Rev | Date | Change |
|---|---|---|
| 1.5.2 | 2026-12-11 | D-551 recorded: Q-O1-1 YES, Q-O1-2 (b); no design change |
| 1.5.1 | 2026-12-11 | Final review of Rev 1.5 (ACCEPT WITH CONDITIONS, FO1-1 … 5): (a) amends S-7 §8/Q-6, not D-408's text (D-408 covers Governance answer types); C-2 lists `OrganisationNowAnswer`; superseded rows annotated; `BeforeCalendar` reason corrected; classifier re-run at the GO on the decided option's paths (FO1-4) |
| 1.5 | 2026-12-11 | The Principal's reviewer's final review: D-408, D-548 and S-7 Q-6/§8 quoted; **Q-O1-2 recommendation changed to (b)** — keep the accepted first-importer listing (C-2); `published-language.json` leaves O-1's allowlist unless (a) is decided as an amendment |
| 1.4 | 2026-12-10 | Focused review of Rev 1.3 (ACCEPT WITH CONDITIONS): X-4 RED classes (O-T10 `now()` half; O-T11 regression), X-8 zone not yet in effect + validation sentence, X-9 Q-6 annotation, X-10 §12 |
| 1.3 | 2026-12-10 | The Principal's review: §4a, the contract in full; O-T10, O-T11 |
| 1.2 | 2026-12-10 | Check of Rev 1.1 (VERIFIED WITH OBSERVATIONS, CHK-7 … 10) |
| 1.1 | 2026-12-10 | Review of Rev 1 (ACCEPT WITH CONDITIONS, O1P-1 … 9; §13) |
| 1 | 2026-12-10 | First version (`48e67aca8`) |

## 1. Business purpose (minimum capability)
Newsletter R1's send fixes **one instant τ** for the whole send, from the organisation's own clock (S-7 plan Rev 2.4.1 §4 `SendIssue` step 1; Q-1 (d), D-548). Today Organisation publishes the organisation's local **date** (`localDateAt`, `today`) but not its **instant**. O-1 adds exactly that: **the organisation's "now"**, so a consumer never reads a second clock. It serves journey step 2 of PBDIGIT-446 (audience at one τ). Nothing more.

## 2. Authority and sources
| Source | What it fixes |
|---|---|
| **D-418** | an organisation's "now" is **the organisation database's clock**, the same clock as Governance's boundary, **not the application server's**; "P2's `OrganisationClock` adapter reads it" |
| D-548, S-7 Q-1 (d) | τ from an additive published `now()` on `OrganisationCalendarQuery`; Organisation stays the single reader |
| S-7 §8 (O-1 row), S7R23-8 | the answer is a **published type** (epoch microseconds or a refusal in the calendar's published vocabulary); **routing is checked first, as `today()` does**; a refusal of `now()` refuses the send |
| `app/Contexts/Organisation/Application/Published/OrganisationCalendarQuery.php` | `today()` (PL-13 P2, an additive change to this published contract): reads the time-zone history **first** (routing check, R2-10), then the clock **once**; `CalendarStoreUnavailable` → `Unavailable`; no stored zone → `NotEstablished`; `NotTheRoutedOrganisation` propagates (I-6) |
| `app/Contexts/Organisation/Application/Calendar/Ports/OrganisationClock.php` | `now(): Instant`, throws `CalendarStoreUnavailable` |
| `LocalDateAnswer`, `CalendarRefusal` | the existing published answer and refusal vocabulary |
| `tests/Architecture/baselines/published-language.json` (A-3) | lists **only `RootUnitIdentity`** for Organisation today |

## 3. DDD
- **Owner:** Organisation (organisational time, D-418). No other context's change.
- **Consumer:** Communication (PBDIGIT-446 C-2), through its own `SendClock` port and adapter.
- **No new concept:** "now" is the existing `OrganisationClock` reading, exposed through the existing published query. No new port, no new clock, no new adapter.

## 4. Design (hexagonal)
- **`OrganisationCalendarQuery::now(TenantId $organisation): OrganisationNowAnswer`**, implemented exactly like `today()`:
  1. read the time-zone history first — routing checked before the clock; `NotTheRoutedOrganisation` propagates; `CalendarStoreUnavailable` → refused `Unavailable`; no stored zone → refused `NotEstablished` (**Q-O1-1**);
  2. read `OrganisationClock::now()` once; `CalendarStoreUnavailable` → refused `Unavailable`;
  3. answer `OrganisationNowAnswer::at(int $epochMicros)`.
- **`OrganisationNowAnswer`** (new, `Application/Published/`): either `epochMicros(): ?int` or `refusal(): ?CalendarRefusal` — the same shape and refusal vocabulary as `LocalDateAnswer`. No time zone, no date (the consumer asks `localDateAt(τ)`).
- **The binding that makes `now()` organisation-specific (O1P-2):** `OrganisationClock::now()` takes no `TenantId`; its adapter (`OrganisationDatabaseClock`) reads the **currently routed** connection and throws `NotTheRoutedOrganisation` if none. **The history read (`RoutedOrganisationTimeZoneRepository::find` → `connectionFor($organisation)`) is the only thing that ties the `$organisation` argument to the clock** — so no path may read the clock before a routed history read (a stop condition, §9).
- **`OrganisationNowAnswer`, exactly (O1P-7):** `at(int $epochMicros)`, `refused(CalendarRefusal)`, `isRefused(): bool`, `epochMicros(): ?int`, `refusal(): ?CalendarRefusal` — the `LocalDateAnswer` model; no Domain type (`Instant` stays internal), no zone. **`now()` never refuses `BeforeCalendar`**: it does not consult the zone settings, so `BeforeCalendar` cannot arise; `localDateAt(τ)` reports it (FO1-5).
- **Publication (Q-O1-2), per its decision:** under **(b), recommended, nothing is listed in O-1** — C-2 lists what it imports (S-7 §8 C-2 row and Q-6, applying D-408's pattern — FO1-1); under (a), an explicit amendment, the six types (`OrganisationCalendarQuery`, `OrganisationNowAnswer`, `LocalDateAnswer`, `CalendarRefusal`, `EstablishedExistenceAnswer`, `ExistenceBasis`) are listed here. Consumer admission stays separate (C-1 Q-C1-2).

## 4a. The contract in full (the Principal's review, 2026-12-10)
| Aspect | Definition |
|---|---|
| **Owner** | Organisation — organisational time (D-418). Communication consumes; it never interprets an organisation's time itself |
| **What is returned** | `OrganisationNowAnswer::at(int $epochMicros)`: **microseconds since 1970-01-01T00:00:00Z** — an instant, **with no time zone**: an instant is zone-free; the organisation's local date of it is asked separately through `localDateAt($organisation, $epochMicros)` |
| **Clock source** | the organisation database's `clock_timestamp()` through the existing `OrganisationClock` adapter (`OrganisationDatabaseClock`), on the routed connection — **never** the application server's clock, PHP's `time()`/`date.timezone`, or the developer machine |
| **Time-zone source and validation** | the stored time-zone history (`OrganisationTimeZoneRepository`), read **first** — it is the routing check and the established-organisation check; `now()` does not apply zone rules (an instant needs none) |
| **No stored time zone** | refused `NotEstablished` (Q-O1-1 YES), **and the clock is not read** |
| **Unreadable store** | refused `Unavailable` (`CalendarStoreUnavailable` on the history read or on the clock read) |
| **Stored but unusable zone** (the installed rules cannot use it, `ZoneRulesUnusable`) | **not consulted by `now()`** — the instant is answered; the consumer's `localDateAt(τ)` refuses `Unavailable` for that instant (R2-3), so the send refuses with an explicit reason. Stated, tested (O-T10) |
| **A stored zone not yet in effect at τ** (the first setting starts later) | `now()` answers; `localDateAt(τ)` refuses `BeforeCalendar`; the send refuses (X-8) |
| **Validation, in one sentence** | `now()` validates nothing about the zone; the consumer's `localDateAt(τ)` does (X-8) |
| **Not routed** | `NotTheRoutedOrganisation` propagates (I-6), from the history read or the clock read |
| **Never** | a fallback to any system, PHP or machine time zone; `BeforeCalendar` from `now()` (it does not consult the zone settings; `localDateAt(τ)` reports it — FO1-5); an exception carrying organisation data |
| **Published types (Q-O1-2)** | **(b), recommended: none listed by O-1** (C-2 lists on first import, D-408); under (a) exactly six, listed by this story's implementation: `OrganisationCalendarQuery`, `OrganisationNowAnswer`, `LocalDateAnswer`, `CalendarRefusal`, `EstablishedExistenceAnswer`, `ExistenceBasis` — each in `App\Contexts\Organisation\Application\Published\`, owned by Organisation |
| **Versioning** | the repository has no version numbers for published language; a change is a **named additive change** recorded in the query's docblock (precedent: "PL-13 P2"). O-1 is recorded as "**PL-13 O-1 (PBDIGIT-448)**: an additive `now()`"; nothing existing changes (`today()`, `localDateAt()`, `establishedExistence()` unchanged; O-T11) |
| **Consumer admission** | separate: Communication's C-2 adds the types it uses to its consumer allowlist; **C-1's allowlist is not changed by O-1** |
| **S-7 amendment** | **none under Q-O1-2 (b), recommended** — the accepted allocation (C-2 lists, D-408; S-7 Q-6/§8) stands. Only if the Principal decides (a) are S-7 §8's C-2 row and Q-6 amended for the six types, recorded in the decision's register entry and in S-7 §8 (X-9) |

| # | Added test |
|---|---|
| O-T10 | a stored but unusable zone (a fake `ZoneRules` throwing `ZoneRulesUnusable`): `now()` answers the instant; `localDateAt(that instant)` refuses `Unavailable` — the refusal is explicit, never a fallback |
| O-T11 | regression: `today()`, `localDateAt()` and `establishedExistence()` answer exactly as before (their existing tests stay green, unchanged) — **regression evidence, no RED claimed** (X-4); O-T10's RED comes from its `now()` half only (its `localDateAt` half passes today, R2-3) |

## 5. Risk tier
`npm run engineering-path:classify` on `app/Contexts/Organisation/Application/Published/OrganisationCalendarQuery.php`, `…/OrganisationNowAnswer.php`, `tests/Architecture/baselines/published-language.json`, `tests/Unit/Contexts/Organisation/Calendar/Published/OrganisationCalendarNowTest.php`, `tests/Feature/Contexts/Organisation/Calendar/PostgresOrganisationCalendarQueryTest.php` printed **R2** (Application layer; the A-3 baseline). **To be re-run at the GO** with every §7 path, including the `CalendarRefusal.php` docblock edit (CHK-10).

## 6. Strict TDD
**Execution rule:** no production code before its behavioural test has been run and its failing result recorded (command, HEAD plus "uncommitted", exit status, failing names, reason); one behaviour at a time; minimum GREEN; refactor while green; no test weakened; independent review; stop.

| # | Behaviour (test first) | Test |
|---|---|---|
| O-T1 | `now()` answers the clock's reading in epoch microseconds — with a fake clock fixed **far from real time**, so reading the application clock instead is caught (O1P-1) | `OrganisationCalendarNowTest` (fake clock and stores, the `OrganisationCalendarTodayTest` pattern) |
| O-T2 | the time-zone history is read **before** the clock; when the history read throws `NotTheRoutedOrganisation`, the clock is never read and the exception propagates; **a clock-side `NotTheRoutedOrganisation` also propagates, never becomes `Unavailable`** (O1P-8) | same |
| O-T3 | history unavailable → refused `Unavailable`; clock unavailable → refused `Unavailable` | same |
| O-T4 | no stored time zone → refused `NotEstablished` (per Q-O1-1) **and the clock is not read** (O1P-8) | same |
| O-T5 | the clock is read exactly once per call | same |
| O-T6 | **tenant isolation** (CLAUDE.md Rule 9; O1P-2): A has a stored zone, B has none; `now(A)` answers; `now(B)` refuses `NotEstablished` and the clock is **not read for B** | same, two `TenantId`s |
| O-T7 | against PostgreSQL through the isolated harness: `now()` lies between two `clock_timestamp()` readings — **an end-to-end wiring check only** (both test databases share one cluster clock, so it cannot tell A from B or the application clock from the database's; O1P-1) | `PostgresOrganisationCalendarQueryTest` (existing file, new case) |
| O-T7b | against PostgreSQL: `now(B)` while routed to A throws `NotTheRoutedOrganisation` — the twin of `test_today_for_an_organisation_that_is_not_routed_is_refused` (O1P-1, O1P-2) | same |
| O-T9 | `OrganisationNowAnswer` exposes no Domain type and no zone member — the reflection check of `OrganisationCalendarQueryTest::test_the_answers_are_published_types_that_expose_no_zone_evidence_or_actor` applied to it (O1P-6) | `OrganisationCalendarNowTest` |
| O-T8 | **conditional on Q-O1-2 (a), and not a RED (O1P-3):** the listing is a reviewed data change; evidence = the diff plus the existing `ArchitectureRatchetTest` staying green (the ratchet does not read the list's contents, so no RED is claimed). Verified: no file outside Organisation imports these types and the ratchet has no entry for them, so nothing becomes stale | diff + `ArchitectureRatchetTest` |
Planted faults: read the clock before the history (O-T2 fails); swallow `NotTheRoutedOrganisation` (O-T2 fails); **read the application clock (O-T1 fails — the fake clock's fixed instant; O1P-1)**.

## 7. File allowlist
`app/Contexts/Organisation/Application/Published/OrganisationCalendarQuery.php` (modify: add `now()`); `app/Contexts/Organisation/Application/Published/OrganisationNowAnswer.php` (new); `tests/Unit/Contexts/Organisation/Calendar/Published/OrganisationCalendarNowTest.php` (new); `tests/Feature/Contexts/Organisation/Calendar/PostgresOrganisationCalendarQueryTest.php` (modify: one case); `tests/Architecture/baselines/published-language.json` (modify **only if Q-O1-2 (a)**); the Organisation developer guide **`developer_guide/organisation/15_pbdigit448_o1_organisation_now.md`** and `00_index.md`; the docblocks of `OrganisationCalendarQuery` and `CalendarRefusal` naming `now()` as a second named additive change (as PL-13 P2's does) (O1P-9); evidence under `docs/publicdigit/organisation/evidence/<date>-pbdigit448-o1/`; records: the register D-entry, `PBDIGIT-448`, the session log, `.claude/CONTEXT-publicdigit.md`, and — if Q-O1-2 (a) — the S-7 plan's §8 C-2 row **and Q-6 row** (O1P-9, X-9). **Nothing else** — no Communication or Governance file; no change to `today()` or `localDateAt()` behaviour.

## 8. Acceptance criteria
O-AC1: O-T1 … O-T7, O-T7b, O-T9 and O-T10 (its `now()` half) pass, each with a recorded RED; O-T11 is regression evidence; O-T8 (if Q-O1-2 (a)) is a reviewed data change, not a RED (CHK-9). O-AC2: planted faults caught. O-AC3: Organisation unit and PostgreSQL suites have no new failure (compared by test name). O-AC4: the A-3 ratchet does not rise. O-AC5: the guide states the contract (instant only, refusal vocabulary, routing first).

## 9. Stop conditions
D-418 and the code disagree; **any path that reads the clock before a routed history read** (O1P-2); `now()` cannot be read without a second clock; any file outside §7; a consumer-side change becomes necessary; a RED fails for a reason other than the missing behaviour.

## 10. Open decisions for the Principal
| # | Question | Recommendation |
|---|---|---|
| **Q-O1-1** | No stored time zone: (a) refuse `NotEstablished`, as `today()` does; (b) **routing-checked** (the history read still happens) **but answer the instant regardless** of a missing zone (O1P-5) | **(a)** — the consumer's `localDateAt(τ)` refuses `NotEstablished` immediately after anyway, so (b) only moves the refusal one call later. Both options keep the routing check. (`now()` never refuses `BeforeCalendar`, unlike `today()`) |
| **Q-O1-2** | Who lists the calendar types in `published-language.json`: (a) O-1 (the provider) — **an amendment of the S-7 §8 C-2 row and of Q-6's calendar list (approved by D-548), departing from D-408's pattern without amending D-408's text** (FO1-1: D-408 is scoped to "the Governance answer types (S-4 or S-5)"; it binds G-1 directly, O-1 only through S-7 Q-6, which cites it); (b) Communication's C-2, the first importing slice, **as accepted** — and C-2 lists `OrganisationNowAnswer` with the calendar types it imports under Q-6's "exact list fixed in each slice" (FO1-2; carried into the C-2 plan). **Source evidence (verified 2026-12-11):** **D-408** — "The first context to **import** the Governance answer types (S-4 or S-5) **lists them in `published-language.json` in its own slice**. The A-3 ratchet enforces that at the first import. No Governance Domain type is ever listed."; **D-548** — "Q-6 only Application published types listed, never Domain types"; "Q-12 (a) a separate Governance story G-1 … before C-2, **D-408 kept**"; **S-7 Q-6** — the listing rule, with K-4, calendar, contact and "Q-12's new Governance entries" named and "the exact list fixed in each slice"; **S-7 §8 C-2 row** — "the listing (Q-6)" is C-2's. **So the accepted rule is: the first importing slice lists.** Consequences of (a) (O1P-4): one global list (any context may then import), and the six-type completeness question. | **(b) — keep the accepted rule** (Rev 1.4's (a) is withdrawn: provider publication is a sound principle, but it is not the decided one, and it must not be adopted silently). O-1 then changes no published list; C-2 lists the types it imports, which also keeps publication and first use in one reviewed slice. **(a) remains available as an explicit amendment** of S-7 §8's C-2 row and Q-6's list (FO1-1) |

## 11. Not in scope
`today()`/`localDateAt()` changes; any time-zone change; Communication's `SendClock` port and adapter (C-2); G-1; production.

## 12. Next actions
1. ~~The Principal's decision (Q-O1-1, Q-O1-2)~~ — D-551. 2. ~~A separate implementation GO~~ — **GO-2, D-552**. 3. **Implemented test-first (2026-12-11), branch `organisation/pbdigit448-o1`, base `e7eff1cae`** — O-T1 … O-T7, O-T7b, O-T9, O-T10 (and X-8) each with a recorded assertion RED; four planted faults caught; O-T11 regression green; nothing listed in `published-language.json` (Q-O1-2 (b)). **Step 0 note:** the tests were run first (pre-RED: missing class, recorded, not counted); a declaration-only scaffold (placeholder bodies, no read, no condition) then gave the behavioural RED. 4. Independent review → the Principal's acceptance.

**Traceability:** D-418 · D-548 (Q-1 (d)) · S-7 plan §4, §8 (O-1), S7R23-8 · PL-13 P2 · PBDIGIT-446 journey step 2 · CLAUDE.md Rule 9.

## 13. Traceability of the review of Rev 1 (O1P-1 … O1P-9)
| Id | Rev 1.1 |
|---|---|
| O1P-1 (major) | the application-clock fault moved to O-T1 (fixed far-from-real-time fake clock); O-T7 an end-to-end wiring check only; O-T7b routing case |
| O1P-2 (major) | §4: the history read is the only tenant binding; stop condition; O-T6 concrete (A has a zone, B none; clock not read for B) |
| O1P-3 | O-T8 conditional on Q-O1-2, a reviewed data change, no RED claimed |
| O1P-4 | Q-O1-2 re-posed: amends S-7 §8; one global list; partial publication — recommend listing all six types — **superseded by Rev 1.5 (Q-O1-2 (b))** (FO1-3) |
| O1P-5 | Q-O1-1 option (b) stated fairly; `now()` never refuses `BeforeCalendar` |
| O1P-6 | O-T9: no Domain type, no zone member |
| O1P-7 | `OrganisationNowAnswer`'s exact API |
| O1P-8 | O-T2 clock-side propagation; O-T4 clock not read |
| O1P-9 | guide 15 named; records listed; docblocks |

## 14. Traceability of the focused review of Rev 1.3 and its re-check
| Id | Rev 1.4 |
|---|---|
| X-4 | O-AC1: O-T10's RED from its `now()` half; O-T11 regression evidence |
| X-8 | §4a: a zone not yet in effect; the validation sentence |
| X-9 | §4a and §7: the S-7 Q-6 annotation — **superseded by Rev 1.5 (Q-O1-2 (b): no S-7 amendment)** (FO1-3) |
| X-10 | §12 de-duplicated |
| RC-9 | §0 revision history restored; this section |
