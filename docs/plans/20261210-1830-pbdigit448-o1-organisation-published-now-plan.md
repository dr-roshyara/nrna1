# PBDIGIT-448 O-1: Organisation's published "now" for an organisation — EP-01 plan proposal, Rev 1.4

- **Status:** **PROPOSED, Rev 1.4 — ready for the Principal's decision (Q-O1-1, Q-O1-2) and a separate implementation GO.** Focused review of Rev 1.3: ACCEPT WITH CONDITIONS (X-4, X-8, X-9, X-10) → applied here. **Implementation, when authorised, is strict TDD first.**
- **Owner:** Session A (Organisation context, PublicDigit).
- **Engineering briefing: skipped — EKS-85 suspended for Session A (EKS-127 / G-3 decision record §12)**
- **Commissioned by:** the Principal's review of C-1 Rev 2.4.1 (2026-12-10), Part B: "establish the published Organisation `now()` contract required by Newsletter R1, preserving Organisation's ownership of organisational time".

## 0. Revision history
| Rev | Date | Change |
|---|---|---|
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
- **`OrganisationNowAnswer`, exactly (O1P-7):** `at(int $epochMicros)`, `refused(CalendarRefusal)`, `isRefused(): bool`, `epochMicros(): ?int`, `refusal(): ?CalendarRefusal` — the `LocalDateAnswer` model; no Domain type (`Instant` stays internal), no zone. **`now()` never refuses `BeforeCalendar`** (that is a property of a date, not of an instant).
- **Publication (Q-O1-2), per its decision:** if (a), list the six types of Q-O1-2's recommendation (`OrganisationCalendarQuery`, `OrganisationNowAnswer`, `LocalDateAnswer`, `CalendarRefusal`, `EstablishedExistenceAnswer`, `ExistenceBasis`) in `published-language.json` in this story; if (b), list nothing here (C-2 lists) (CHK-7). Consumer admission stays separate (C-1 Q-C1-2).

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
| **Never** | a fallback to any system, PHP or machine time zone; `BeforeCalendar` (a property of a date, not an instant); an exception carrying organisation data |
| **Published types (Q-O1-2 YES, conditionally)** | exactly six, listed by this story's implementation: `OrganisationCalendarQuery`, `OrganisationNowAnswer`, `LocalDateAnswer`, `CalendarRefusal`, `EstablishedExistenceAnswer`, `ExistenceBasis` — each in `App\Contexts\Organisation\Application\Published\`, owned by Organisation |
| **Versioning** | the repository has no version numbers for published language; a change is a **named additive change** recorded in the query's docblock (precedent: "PL-13 P2"). O-1 is recorded as "**PL-13 O-1 (PBDIGIT-448)**: an additive `now()`"; nothing existing changes (`today()`, `localDateAt()`, `establishedExistence()` unchanged; O-T11) |
| **Consumer admission** | separate: Communication's C-2 adds the types it uses to its consumer allowlist; **C-1's allowlist is not changed by O-1** |
| **S-7 amendment** | the approved S-7 plan's §8 C-2 row ("the listing (Q-6)") and Q-6 ("exact list fixed in each slice") are amended for these six types: **listed by O-1**; recorded in the decision's register entry and in S-7 §8 by this story's records; **Q-6's row is annotated too** (it names three calendar types; O-1 lists six — the other three per Q-O1-2 (iii)) (X-9) |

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
`app/Contexts/Organisation/Application/Published/OrganisationCalendarQuery.php` (modify: add `now()`); `app/Contexts/Organisation/Application/Published/OrganisationNowAnswer.php` (new); `tests/Unit/Contexts/Organisation/Calendar/Published/OrganisationCalendarNowTest.php` (new); `tests/Feature/Contexts/Organisation/Calendar/PostgresOrganisationCalendarQueryTest.php` (modify: one case); `tests/Architecture/baselines/published-language.json` (modify, Q-O1-2); the Organisation developer guide **`developer_guide/organisation/15_pbdigit448_o1_organisation_now.md`** and `00_index.md`; the docblocks of `OrganisationCalendarQuery` and `CalendarRefusal` naming `now()` as a second named additive change (as PL-13 P2's does) (O1P-9); evidence under `docs/publicdigit/organisation/evidence/<date>-pbdigit448-o1/`; records: the register D-entry, `PBDIGIT-448`, the session log, `.claude/CONTEXT-publicdigit.md`, and — if Q-O1-2 (a) — the S-7 plan's §8 C-2 row **and Q-6 row** (O1P-9, X-9). **Nothing else** — no Communication or Governance file; no change to `today()` or `localDateAt()` behaviour.

## 8. Acceptance criteria
O-AC1: O-T1 … O-T7, O-T7b, O-T9 and O-T10 (its `now()` half) pass, each with a recorded RED; O-T11 is regression evidence; O-T8 (if Q-O1-2 (a)) is a reviewed data change, not a RED (CHK-9). O-AC2: planted faults caught. O-AC3: Organisation unit and PostgreSQL suites have no new failure (compared by test name). O-AC4: the A-3 ratchet does not rise. O-AC5: the guide states the contract (instant only, refusal vocabulary, routing first).

## 9. Stop conditions
D-418 and the code disagree; **any path that reads the clock before a routed history read** (O1P-2); `now()` cannot be read without a second clock; any file outside §7; a consumer-side change becomes necessary; a RED fails for a reason other than the missing behaviour.

## 10. Open decisions for the Principal
| # | Question | Recommendation |
|---|---|---|
| **Q-O1-1** | No stored time zone: (a) refuse `NotEstablished`, as `today()` does; (b) **routing-checked** (the history read still happens) **but answer the instant regardless** of a missing zone (O1P-5) | **(a)** — the consumer's `localDateAt(τ)` refuses `NotEstablished` immediately after anyway, so (b) only moves the refusal one call later. Both options keep the routing check. (`now()` never refuses `BeforeCalendar`, unlike `today()`) |
| **Q-O1-2** | Who lists the calendar types in `published-language.json`: (a) O-1 (the provider), or (b) Communication's C-2 (the first consumer) **as the approved S-7 plan says** (§8 C-2 row "the listing (Q-6)"; Q-6 "the exact list fixed in each slice"). **Consequences (O1P-4):** (i) (a) **amends the approved S-7 plan's slice allocation** — the Principal's act, recorded in the decision's register entry and in S-7 §8; (ii) A-3 is **one list for every consumer**: once listed, Governance or Deliberation may import these types too, and the ratchet will not report it; (iii) listing `OrganisationCalendarQuery` publishes its **whole** surface, including `establishedExistence()`, whose answer types `EstablishedExistenceAnswer` and `ExistenceBasis` would stay unlisted — a partial publication unless they are listed too | **(a), listing all six types** (`OrganisationCalendarQuery`, `OrganisationNowAnswer`, `LocalDateAnswer`, `CalendarRefusal`, `EstablishedExistenceAnswer`, `ExistenceBasis`), recorded as an amendment of S-7 §8 — publication is the provider's act, consumer admission stays per consumer (C-1 Q-C1-2); (b) remains valid if the Principal prefers to keep the approved allocation |

## 11. Not in scope
`today()`/`localDateAt()` changes; any time-zone change; Communication's `SendClock` port and adapter (C-2); G-1; production.

## 12. Next actions
1. The Principal's decision (Q-O1-1, Q-O1-2). 2. A separate implementation GO (strict TDD first).

**Traceability:** D-418 · D-548 (Q-1 (d)) · S-7 plan §4, §8 (O-1), S7R23-8 · PL-13 P2 · PBDIGIT-446 journey step 2 · CLAUDE.md Rule 9.

## 13. Traceability of the review of Rev 1 (O1P-1 … O1P-9)
| Id | Rev 1.1 |
|---|---|
| O1P-1 (major) | the application-clock fault moved to O-T1 (fixed far-from-real-time fake clock); O-T7 an end-to-end wiring check only; O-T7b routing case |
| O1P-2 (major) | §4: the history read is the only tenant binding; stop condition; O-T6 concrete (A has a zone, B none; clock not read for B) |
| O1P-3 | O-T8 conditional on Q-O1-2, a reviewed data change, no RED claimed |
| O1P-4 | Q-O1-2 re-posed: amends S-7 §8; one global list; partial publication — recommend listing all six types |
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
| X-9 | §4a and §7: the S-7 Q-6 annotation |
| X-10 | §12 de-duplicated |
| RC-9 | §0 revision history restored; this section |
