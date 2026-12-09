# PBDIGIT-445 (proposed) in-force members plan Rev 2: short check (D-534)

- **Commissioned by:** Session A, 2026-12-09.
- **Reviewer:** an independent, read-only subagent. It ran only the read-only classifier.
- **Object:** plan Rev 2 (`a9eced7b3`), against the Rev 1 review (`5919b880f`).
- **Report:** saved below in substance. Session A added this header and the note at the end.
- **The Principal decides.**

## Verdict: NOT VERIFIED (a text-only Rev 2.1 would fix it; the approach holds)
24 code citations checked, all accurate. Most findings are answered. Three are not: P445-7 (Q-C), P445-3 and P445-5.

## Status of each finding
| Id | Status | Note |
|---|---|---|
| P445-1 | Answered | Q-A plus §8. Matter 2 below: it falls short of MEM-12 :198 |
| P445-2 | Answered | `referencesCarried` passes the `/name\|contact\|email/i` check (:103) |
| P445-3 | **Partly** | The routed repository and the double are added. More test implementers are unlisted: `PostgresPeopleWiringTest.php`:95 (anonymous), `PostgresImplementationReviewFollowUpTest.php`:57 (anonymous), `PersonRecordNumberHoldingsTest.php`:192 (`FakePersonRecords`). §9 :181 would fire at GREEN |
| P445-4 | Answered | The list is complete for `byPersonRefs`. Fully qualify the names: the answer, item, interval and refusal types are in `Membership\Application\Organisational\PublishedLanguage\`; `CoverageKnownAt` is in `…\Application\Organisational\` |
| P445-5 | **Partly** | The creation inventory matches MEM-12. Preservation is reduced to "the triggers exist". MEM-12 :187 also requires searching for writes naming `org_person_records`, and for delete, erase, forget, merge, detach, anonymise and remove methods on `PersonRecord` and its repository, and for changes to `attachPersonRef`. There is no detection rule for callers of `MemberRepositoryPort::create`; a naive `->create(` scan hits `AssignVoterHandler.php`:84 |
| P445-6 | Answered | |
| P445-7 | **Defined, but the recommendation is wrong** | New issue 1 |
| P445-8 | Answered | It does not say which chunk's `closedThrough` is reported (minor) |
| P445-9 | Answered | The identity pin-test file is not in §8 |
| P445-10 | Answered | |
| P445-11 | Answered (query and answer) | Port and adapter placement: New issue 4 |
| P445-12 | Answered in substance | The contract-test path and the PBDIGIT-403 note are not in §8 |
| P445-13 | Answered with gaps | New issue 3 |
| P445-14, P445-15, P445-19 | Answered | |
| P445-16 | Answered | The blueprint and M-TDD-01 citations lack file paths |
| P445-17 | **Partly** | R2 reproduces. Missing from the path list: the implementers, the contract test, the pin test, the guide index, the backlog and status rows |
| P445-18 | Answered for the no-filter design | It returns if Q-C becomes "yes": pin τ |

## New issues
| # | Sev | Issue | Evidence |
|---|---|---|---|
| 1 | **MAJOR** | **Q-C's "No" contradicts the accepted M-TDD-01 rev 4 (D-210).**<br>• Belonging is "valid on the date ∧ within its anchored coverage" and "stops counting after the coverage end".<br>• "Lapsed members still read" mixes two cases: lapse and suspension are **inside** coverage; an ended membership is outside it.<br>• Fix: filter on "coverage contains `localDateAt(τ)`" (A-03, blueprint :142), and add a calendar refusal. | `docs/publicdigit/architecture/reviews/2026-11-12-m-tdd-01-rev2-membership-lifecycle-and-release-1-integration.md`:49, :147, :149, :205, :298, :331; blueprint :142, :204 |
| 2 | MAJOR | The §8 path list is still incomplete (P445-3, P445-17); §9 :181 makes each omission a stop (the D-495 failure mode) | above |
| 3 | MEDIUM | **The refusal list does not map C2's real refusals.**<br>• `CoverageKnownAtRefusal` = `BoundaryNotClosed`, `SourceNotLedger`, `CrossOrganisation` (:10–12).<br>• C2 returns `CrossOrganisation` as a refusal when no routed organisation exists (`CoverageKnownAt.php`:68–71).<br>• The person store **throws** `NotTheRoutedOrganisation` (`RoutedPersonRecordRepository.php`:19–21). Converting that throw contradicts `OrganisationCalendarQuery.php`:27 (it propagates; I-6) and would make Application catch a Platform Infrastructure type.<br>• `PersonRecordIntegrityFailure` and `LedgerCloseInsideTransactionRefused` are unmentioned; they should propagate. | as cited |
| 4 | LOW | **Placement:** no `Application/Published/Ports/` exists anywhere. Organisation keeps its ports in `Application/{Calendar,People,Import}/Ports/`, and foreign-named adapters sit in the using area's folder (`Infrastructure/Import/MembershipAttestedMembershipRecorder.php`, `Infrastructure/Calendar/Governance…Authority.php`). `Infrastructure/Membership/` would be a new convention | `find app/Contexts -path "*Published/Ports*"` finds nothing |
| 5 | LOW | The INV-K detection rules are unstated (13 files name `org_memberships`). Pinning every file that names the table is simpler | grep |
| 6 | LOW | §14 is missing (cosmetic) | — |

**Also noted:** the adapter needs an import alias, because both contexts call their type `Instant`.

## Matters for the Principal
1. **Q-C:** the accepted M-TDD-01 rev 4 means "yes": filter by the organisation-local date of τ. "No" would need a new decision departing from D-210.
2. **Q-A falls short of your 2026-12-03 least-privilege decision (MEM-12 :198):** "a reference to `org_membership_*` inside the adapter must still fail". An exact-file allowlist exempts the whole file, and A-3 checks imports, not table-name strings. Accept it explicitly until PBDIGIT-398, or require a narrow test that bans `org_membership` strings in the adapter.
3. **Q-3** lists Membership Domain types (`PersonRef`, `Instant`), beyond MEM-12 :198's wording. Explicit approval is correctly requested.
4. **Q-A fixes the adapter path:** decide the convention (New issue 4) first.
5. **A text-only Rev 2.1,** then the briefest re-check. R2 stands; no R3.

---
**Session A note (not the reviewer's):**
- **Verified independently:** M-TDD-01 rev 4 :49, :147, :149 and :205 say exactly what New issue 1 cites.
- **A grep for implementers of `PersonRecordRepository` in `tests/`** also finds `tests/Unit/Contexts/Organisation/Import/ImportRowExecutorTest.php` (`ExecThrowingPeople`). That is a fourth unlisted test implementer, missed by the check too. Rev 2.1 must list every implementer, found by grep rather than by memory.
