# PBDIGIT-448 O-1: Organisation's published "now" for an organisation — EP-01 plan proposal, Rev 1

- **Status:** **PROPOSED, Rev 1** — for an independent read-only review, then the Principal's decision. **Planning only. No implementation is authorised**; implementation needs its own GO. A separate story from PBDIGIT-446 (Communication) and PBDIGIT-447 (Governance).
- **Owner:** Session A (Organisation context, PublicDigit).
- **Engineering briefing: skipped — EKS-85 suspended for Session A (EKS-127 / G-3 decision record §12)**
- **Commissioned by:** the Principal's review of C-1 Rev 2.4.1 (2026-12-10), Part B: "establish the published Organisation `now()` contract required by Newsletter R1, preserving Organisation's ownership of organisational time".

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
- **`OrganisationNowAnswer`** (new, `Application/Published/`): either `epochMicros(): int` or `refusal(): CalendarRefusal` — the same shape and refusal vocabulary as `LocalDateAnswer`. No time zone, no date (the consumer asks `localDateAt(τ)`).
- **Publication (Q-O1-2):** list `OrganisationCalendarQuery`, `OrganisationNowAnswer`, `LocalDateAnswer` and `CalendarRefusal` in `published-language.json` in this story (the **provider** publishes; the consumer's admission is Communication's C-2 decision, C-1 Q-C1-2).

## 5. Risk tier
`npm run engineering-path:classify` on `app/Contexts/Organisation/Application/Published/OrganisationCalendarQuery.php`, `…/OrganisationNowAnswer.php`, `tests/Architecture/baselines/published-language.json`, `tests/Unit/Contexts/Organisation/Calendar/Published/OrganisationCalendarNowTest.php`, `tests/Feature/Contexts/Organisation/Calendar/PostgresOrganisationCalendarQueryTest.php` printed **R2** (Application layer; the A-3 baseline).

## 6. Strict TDD
**Execution rule:** no production code before its behavioural test has been run and its failing result recorded (command, HEAD plus "uncommitted", exit status, failing names, reason); one behaviour at a time; minimum GREEN; refactor while green; no test weakened; independent review; stop.

| # | Behaviour (test first) | Test |
|---|---|---|
| O-T1 | `now()` answers the clock's reading in epoch microseconds | `OrganisationCalendarNowTest` (fake clock and stores, the `OrganisationCalendarTodayTest` pattern) |
| O-T2 | the time-zone history is read **before** the clock; when the history read throws `NotTheRoutedOrganisation`, the clock is never read and the exception propagates | same |
| O-T3 | history unavailable → refused `Unavailable`; clock unavailable → refused `Unavailable` | same |
| O-T4 | no stored time zone → refused `NotEstablished` (per Q-O1-1) | same |
| O-T5 | the clock is read exactly once per call | same |
| O-T6 | **tenant isolation** (CLAUDE.md Rule 9): two organisations; `now()` for A never reads B's stores | same, two `TenantId`s |
| O-T7 | against PostgreSQL through the isolated harness: `now()` equals the organisation database's clock (between two `clock_timestamp()` readings), routed to the organisation's own database | `PostgresOrganisationCalendarQueryTest` (existing file, new case) |
| O-T8 | `published-language.json` lists the four types; the A-3 ratchet does not rise | `ArchitectureRatchetTest` |
Planted faults: read the clock before the history (O-T2 fails); swallow `NotTheRoutedOrganisation` (O-T2 fails); read the application clock (O-T7 fails).

## 7. File allowlist
`app/Contexts/Organisation/Application/Published/OrganisationCalendarQuery.php` (modify: add `now()`); `app/Contexts/Organisation/Application/Published/OrganisationNowAnswer.php` (new); `tests/Unit/Contexts/Organisation/Calendar/Published/OrganisationCalendarNowTest.php` (new); `tests/Feature/Contexts/Organisation/Calendar/PostgresOrganisationCalendarQueryTest.php` (modify: one case); `tests/Architecture/baselines/published-language.json` (modify, Q-O1-2); the Organisation developer guide (one new file, next number under `developer_guide/organisation/`, and its index); evidence under `docs/publicdigit/organisation/evidence/<date>-pbdigit448-o1/`; records. **Nothing else** — no Communication or Governance file; no change to `today()` or `localDateAt()` behaviour.

## 8. Acceptance criteria
O-AC1: O-T1 … O-T8 pass, each with a recorded RED. O-AC2: planted faults caught. O-AC3: Organisation unit and PostgreSQL suites have no new failure (compared by test name). O-AC4: the A-3 ratchet does not rise. O-AC5: the guide states the contract (instant only, refusal vocabulary, routing first).

## 9. Stop conditions
D-418 and the code disagree; `now()` cannot be read without a second clock; any file outside §7; a consumer-side change becomes necessary; a RED fails for a reason other than the missing behaviour.

## 10. Open decisions for the Principal
| # | Question | Recommendation |
|---|---|---|
| **Q-O1-1** | Should `now()` refuse `NotEstablished` when the organisation has no stored time zone (as `today()` does), or answer the instant regardless? | **Refuse, as `today()`** — one consistent contract; the send needs `localDateAt(τ)` immediately after, which refuses anyway; the history read is also the routing check |
| **Q-O1-2** | Who lists the calendar types in `published-language.json` — O-1 (the provider) or Communication's C-2 (the first consumer, as S-7 Q-6 said)? | **O-1** — publication is the provider's act; Communication's later admission (its consumer allowlist) is separate (C-1 Q-C1-2). This refines S-7 Q-6 for these types |

## 11. Not in scope
`today()`/`localDateAt()` changes; any time-zone change; Communication's `SendClock` port and adapter (C-2); G-1; production.

## 12. Next actions
1. Independent read-only review of this plan. 2. The Principal's decision (plan; Q-O1-1, Q-O1-2). 3. A separate implementation GO.

**Traceability:** D-418 · D-548 (Q-1 (d)) · S-7 plan §4, §8 (O-1), S7R23-8 · PL-13 P2 · PBDIGIT-446 journey step 2 · CLAUDE.md Rule 9.
