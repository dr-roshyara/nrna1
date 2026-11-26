# PL-13 EP-01: plan v3 → v4 reconciliation (report)

**Date:** 2026-11-26 · **Author:** Session A · **Kind:** documentation only

## 1. Executive summary
- **Plan v4 applies C-1 … C-10** of the P1 readiness challenge and the Principal's three clarifications.
- **The combined-query concern is resolved by construction.** Each of the query's two methods reads exactly one aggregate, so no method needs a snapshot across the two.
- **No decision was recorded; no accepted decision was reopened.**
- v4 is a **candidate**.

## 2. Corrections applied
| # | Correction | Where in v4 |
|---|---|---|
| C-1 | `OrganisationClock::now()`; **one instant captured per command execution**, used for both `effectiveFrom` and `recordedAt`; a test asserts a single call | §5, §13 #1 |
| C-2 | two aggregates (`OrganisationTimeZone`, `EstablishedExistence`), each with its own repository port; the reason is the absence of any shared invariant after D-374 | §4 |
| C-3 | `ZoneId` non-empty in the domain; the application checks `ZoneRules::isKnown` before construction, and the handler is the only write path | §3, §5 |
| C-4 | Organisation's own `Instant` (integer µs since the Unix epoch, 64-bit) and `CalendarDate` (`checkdate`, years 1 … 9999 as a representation bound); no arithmetic in P1; `ActorId` reused; nothing added to `Shared` | §3 |
| C-5 | rely on ratchet rules A-1 … A-3; one new guard (no `app/` implementation of `CalendarAuthority`), with what it does and does not verify | §8 |
| C-6 | fictional zone ids; P1 does not verify IANA zones, daylight saving or the date line | §9 |
| C-7 | record-once labelled an EP-01 restriction, enforced by the application, not a domain invariant | §4.2 |
| C-8 | answers for future instants are provisional; no clock in the query | §6 |
| C-9 | dedicated worktree on base `9cfd8d857` (commit exists; currently `HEAD`); confirmations listed; nothing created | §15 |
| C-10 | evidence references only; nothing retrieved, verified or adjudicated; D-148's document-existence check deferred | §10 |

## 3. Changes from v3 to v4
| v3 | v4 |
|---|---|
| one aggregate, `OrganisationCalendar` | two aggregates, two repositories |
| three ports | five: clock, zone rules, authority, two repositories |
| the instant type unstated (implicitly Membership's) | Organisation's own `Instant` and `CalendarDate` |
| I-1: "aggregate checks zones through a port" | the application checks; the domain holds the value |
| the query contract implicit | §6: per-method state table; `Unavailable` per store; no snapshot promised |
| three new architecture guards | one |
| real zone names were possible | fictional ids only |
| "recorded once" as invariant I-4 | an EP-01 restriction in the application |
| future-instant behaviour unstated | provisional, documented |
| worktree unspecified | dedicated worktree, confirmations |
| document-existence limitation unstated | §10 |
| `NotTheRoutedOrganisation` in P1's refusals | moved to the P2/P3 routing adapter |

## 4. Decisions preserved
- **D-148, D-239, D-276, D-280, D-336, D-339, D-356, D-369 … D-374: unchanged.**
- PQ-3 and PQ-5 are not used (withdrawn and replaced respectively).

## 5. Prerequisites (approved, unrecorded; not recorded)
- **Required before the P1 go:** U-1, U-2, U-3, PQ-4, the gate model. PQ-1 is recommended.
- **Later:** PQ-2 (before P3), PQ-6 (before MEM-06).

## 6. Scope boundaries
- **P1:** Organisation Domain and Application, in memory, tests, guide, evidence.
- **P2:** persistence, real zones, migration.
- **P3:** Governance.
- **MEM-06:** separate.

## 7. Unresolved ambiguity
| # | Item | Handling |
|---|---|---|
| R-1 | the year range 1 … 9999 is a representation bound I proposed, not a domain rule | the Principal may confirm it at plan acceptance; it changes no accepted decision |
| R-2 | the registrar-facing read model for the evidence references and the conflict list (who may see them) is not designed | outside P1; the query exposes neither |
| R-3 | the base commit does not contain v4 or the readiness reports | **commit them before the worktree is created** if the worktree should carry them |

## 8. Confirmations
- **No implementation:** no code, test, configuration, migration, guide or register change.
- **v3 is unchanged**, and so are v2 (with v1) and all other PL-13 documents.
- **No worktree or branch was created.**
- **Nothing was staged or committed.**

## 9. Files created
- `docs/publicdigit/architecture/reviews/2026-11-26-pl-13-ep-01-implementation-plan-v4-candidate.md`
- `docs/publicdigit/architecture/reviews/2026-11-26-pl-13-ep-01-plan-v3-to-v4-reconciliation-report.md` (this report)

**Plan v4 is a CANDIDATE awaiting the Principal's review and acceptance. It authorises nothing.**
