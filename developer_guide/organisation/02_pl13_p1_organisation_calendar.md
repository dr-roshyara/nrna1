# 02. The organisation calendar, P1: time zone and established existence (domain and application)

**Purpose (business).** Every organisation (a party, an association) needs its own calendar.
- **It answers two questions:**
  - which local date a moment falls on, in the organisation's own time zone and never the server's;
  - from which date the organisation is established, from evidence, to have existed.
- **Its consumers:** Governance will refuse acts dated before that date (D-336, D-371), and Membership and Newsletter will ask "what day is it for this organisation?".
- **P1 builds the core only:** pure domain and application code, proven with tests. **There is no runtime path yet.**

**Where it fits.** These are the Organisation bounded context's own model, application layer and published language (plan v4.1, accepted by D-382). Other contexts may use **only** the `Application/Published` types.

## Key files
| Layer | Path | What |
|---|---|---|
| Domain | `app/Contexts/Organisation/Domain/Calendar/` | `Instant` (integer µs since 1970-01-01Z), `CalendarDate` (years 1–9999, a representation bound, D-375), `ZoneId`, `EvidenceRef`, `EstablishmentBasis`, `ConflictDeclaration`, `TimeZoneSetting`; the aggregates **`OrganisationTimeZone`** and **`EstablishedExistence`**; `InvalidCalendarValue`, `TimeZoneChangeRefused` |
| Application | `app/Contexts/Organisation/Application/Calendar/` | the commands `EstablishTimeZone` and `RecordEstablishedExistence` with their handlers; `CalendarCommandOutcome`; the exceptions `ConcurrentChange`, `AlreadyRecorded`, `CalendarStoreUnavailable` |
| Ports | `…/Application/Calendar/Ports/` | `OrganisationClock`, `ZoneRules`, `CalendarAuthority` + `CalendarAct`, `OrganisationTimeZoneRepository` (+ `VersionedTimeZone`), `EstablishedExistenceRepository` |
| Published | `app/Contexts/Organisation/Application/Published/` | `OrganisationCalendarQuery`, `LocalDateAnswer`, `EstablishedExistenceAnswer`, `ExistenceBasis`, `CalendarRefusal` (`RootUnitIdentity` is unchanged) |
| Tests | `tests/Unit/Contexts/Organisation/Calendar/` (with `Doubles/`), `tests/Architecture/OrganisationCalendarAuthorityAbsenceTest.php` | — |

## Design decisions
- **Two aggregates, not one (plan v4.1 §4).** After D-374, no rule links the time-zone history to established existence, so each has its own repository and concurrency boundary.
- **The time zone answers only from its establishment instant (D-374).** Before that instant the answer is `BeforeCalendar`, never a guess.
  - **A later setting** (D-379) takes effect no earlier than it is recorded, strictly after the last setting, with a reason. Nothing is rewritten (D-369).
  - **EP-01 has no command to change the time zone (D-377).** `OrganisationTimeZone::change` exists for the domain rule and its tests only.
- **Established existence (D-371 … D-373):**
  - a date with a basis, **`FoundingEstablished`** ("founded on") or **`ExistenceEstablished`** ("existed on"; never shown as founded);
  - at least one supporting reference;
  - a **required** conflict declaration (`none-known`, or `known` with references, D-372).
- **What the code never does:** compute a date, accept a period or a year, or use a joining date.
- **Record-once is an EP-01 restriction (D-378), not a permanent rule.** It is guaranteed by the repository's atomic `add` (`AlreadyRecorded`), not by the handler's earlier `find`.
- **Authority (D-376, D-381).** Every command asks `CalendarAuthority::mayRecord(organisation, actor, act)` **before touching any repository**.
  - **EP-01 has no production implementation**: no class under `app/` implements it, which is guarded. The commands are therefore not wired anywhere.
  - The authority basis is the founding registrar (D-148); how that is checked is a later Principal decision, with I-6.
- **One clock reading per command (C-1).** The handler reads `OrganisationClock::now()` once and uses that instant for every timestamp it writes. Callers never pass an instant.
- **Write conflicts live at the port (F-1):**
  - `OrganisationTimeZoneRepository::save($tz, $expectedVersion)`: `null` creates and is refused if a history exists; otherwise the stored version must match, or the write is a `ConcurrentChange`;
  - `EstablishedExistenceRepository::add` refuses atomically with `AlreadyRecorded`.
- **Published language (F-2).** The query returns only `Application/Published` types, with a date and a basis but no zone id, evidence, actor or recording time. Its two methods each read one aggregate, so **no snapshot across them is promised**.

## How it works
```php
// commands (application); wiring comes in a later slice, as no production CalendarAuthority exists yet
$outcome = $establishHandler->handle(new EstablishTimeZone($organisation, $actor, 'Europe/Berlin'));
// Recorded | NotAuthorised | InvalidShape | UnknownZone | AlreadyEstablished | Unavailable

$outcome = $existenceHandler->handle(new RecordEstablishedExistence(
    $organisation, $actor, 2001, 6, 5,
    'existence-established',          // or 'founding-established'
    ['minutes-2001-06-05'],           // supporting evidence REFERENCES (not verified)
    'known', ['letter-1999'],         // or 'none-known', []
));
// Recorded | NotAuthorised | InvalidShape | AlreadyRecorded | Unavailable

// published query (for other contexts, from P3)
$date = $query->localDateAt($organisation, $epochMicros);   // LocalDateAnswer: date, or NotEstablished | BeforeCalendar | Unavailable
$existence = $query->establishedExistence($organisation);   // EstablishedExistenceAnswer: date + ExistenceBasis, or a refusal
```
- **Store unavailable:** a command returns `Unavailable` and writes nothing; the query returns `CalendarRefusal::Unavailable` for that method only.
- **Identical retry:** EP-01 has **no idempotency key**. A retry after a successful write is refused as `AlreadyEstablished` or `AlreadyRecorded` (explicit EP-01 behaviour).
- **Future instants:** an answer is provisional, because a later setting can change it.

## Testing
```bash
php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Unit/Contexts/Organisation tests/Architecture/OrganisationCalendarAuthorityAbsenceTest.php
php -d memory_limit=-1 vendor/bin/phpunit tests/Architecture/ArchitectureRatchetTest.php
```
- **The doubles** (`tests/Unit/Contexts/Organisation/Calendar/Doubles/`):
  - `IncrementingClock` returns a different instant on each call, so a second read would be caught;
  - `FixedOffsetZoneRules` uses **fictional** zone ids (`Test/Plus00`, `Test/Plus02`, `Test/Minus05`) with fixed offsets;
  - `StubCalendarAuthority`;
  - the in-memory repositories record their calls, implement the port contracts and have switches for "unavailable" and "a concurrent writer wins".
- **The port contracts** are tested in `RepositoryContractTest`. **P2's PostgreSQL adapters must pass the same contract.**
- **Evidence:** `docs/publicdigit/organisation/evidence/2026-11-26-pl13-p1/`.

## Limitations (P1)
- **No persistence, migration, provider, route or UI.** Nothing runs outside tests.
- **No production authority.** The commands are not wired (D-376).
- **The time-zone rules are a fixed-offset double with fictional ids.** Real IANA zones, daylight saving and the date line are **not verified (P2)**.
- **Evidence references are recorded, not verified.** Nothing is retrieved, checked or adjudicated. D-148's document-existence check is deferred.
- **Record-once and refusing retries are EP-01 behaviour.** A correction or challenge procedure is a production gate (D-371, D-378).
- **No Governance or Membership integration.** That is P3 and MEM-06 respectively: Governance's `Day` conversion and boundary refusal, and the interim `UnitsAsAt` extension (D-276 kept).

## Pitfalls
- **Never use `Domain\Calendar` types from another context.** Use the `Application/Published` answers, and map at your adapter.
- **Never read the clock twice in a handler**, and never accept an instant from a caller.
- **Never treat the handler's `find` as the uniqueness guarantee.** The port's write contract is.
- **Never show `ExistenceEstablished` as "founded on".**

**Administrator instructions:** none. P1 has no runtime path.

**Traceability:** D-148, D-239, D-276, D-336, D-369 … D-382 · plan v4.1 (F-1 … F-5; C-1 … C-10) · PL-13 (roadmap) · no PBDIGIT story.
