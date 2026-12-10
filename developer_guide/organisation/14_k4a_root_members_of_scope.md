# 14. K-4a: the organisation's members on a given day (interim root audience)

> **Part 1** (K-4a.1): the read boundary to Membership. **Part 2** (K-4a.2): `MembersOfScopeAsAt`, the INV-K inventory, the S4 succession contract. **Part 3** (K-4a.3, at the end): the close-out — what K-4a delivers, where A-9 stands, the named limits.

**Story:** PBDIGIT-445 · **Status:** Part 1 = slice **K-4a.1**, implemented test-first on branch `organisation/pbdigit445-k4a1` (worktree `../nrna1-pbdigit445-k4a1`, base `38e7f7c41`) under the Principal's GO (D-539). Independent review **ACCEPT WITH CONDITIONS** (`docs/publicdigit/architecture/reviews/2026-12-09-pbdigit445-k4a1-independent-review.md`); this guide corrected for K41R-1 and K41R-2 in fix-up K-4a.1b; **K-4a.1 accepted for development and test (D-540); merged locally (D-541).** Part 1 is written now under the standing developer-guide Definition of Done, not as K-4a.3's work (K41R-8). Parts 2 (K-4a.2: `MembersOfScopeAsAt`, the INV-K inventory, the S4 contract) and 3 (K-4a.3: close-out) follow, each with its own GO. · **Plan:** `docs/plans/20261209-0832-in-force-members-k4-root-audience-plan.md` Rev 2.2 (D-536), path list amended by D-539. · **Evidence:** `docs/publicdigit/organisation/evidence/2026-12-09-pbdigit445-k4a1/`.

## Purpose
Newsletter R1 and the root Forum need one authoritative answer: **who are this organisation's members on a given day?** Organisation answers it (K-4, D-354's interim root form), but **standing belongs to Membership** (D-103). So Organisation must read Membership — and only through Membership's published C2 `CoverageKnownAt` (D-210).

K-4a.1 builds that read boundary and nothing above it:
1. **Organisation's own port** `MembershipCoveragePort`, answering in **Organisation's own types**;
2. **one adapter** onto C2 — the only Organisation file that imports C2's types (the 7 of Q-3). (The S-5 recorder `MembershipAttestedMembershipRecorder` is the other Membership adapter, on the write side; corrected in K-4a.1b, K41R-1.)
3. **the keys**: `PersonRecordRepository::referencesCarried`, every person reference R Organisation's records carry;
4. **the guards** that keep it that way.

**No production caller exists yet.** The first caller is K-4a.2's `MembersOfScopeAsAt`.

## Where it fits
| Layer | Element | Role |
|---|---|---|
| Application (port) | `Organisation\Application\Audience\Ports\MembershipCoveragePort` | what Organisation needs: coverage per R at τ, ≤ `MAX_REFS` (1 000) per call |
| Application (port types, D-539) | `MembershipCoverageReading`, `MembershipCoverageItem`, `CoverageSpan`, `MembershipCoverageRefusal` | Organisation-owned answer: complete or refused; raw `[from, to)` spans |
| Application (port) | `People\Ports\PersonRecordRepository::referencesCarried` | the keys: every R, ascending |
| Infrastructure | `Infrastructure\Audience\MembershipCoverageAdapter` | C2 → Organisation types; the only importer of Membership's 7 published types (Q-3) |
| Infrastructure | `PostgresPersonRecordRepository`, `RoutedPersonRecordRepository` | `referencesCarried` on the routed organisation's own database |
| Infrastructure | `OrganisationServiceProvider` | `MembershipCoveragePort` → `MembershipCoverageAdapter` (a binding only) |
| Guards | `MembershipLedgerIsolationTest` (allowlist), `OrganisationAudienceAdapterTest` (new), `OrganisationPersonRecordBoundaryTest` (pinned methods), `baselines/published-language.json` | D-536 Q-A (b), Q-B, Q-3 |

## Design decisions
- **The port speaks Organisation, not Membership (D-539).** Membership's C2 types may be imported only by the allowlisted adapter file (`MembershipLedgerIsolationTest`), so the port returns its own types. Precedent: `Application/Calendar/Ports/` holds its own value types (`VersionedTimeZone`, `CalendarAct`). The plan's §8 originally listed no such types; D-539 added them.
- **Raw intervals (plan §5, Q-8).** Coverage, in force and suspended are kept apart and passed exactly as C2 states them. Organisation neither merges nor interprets them; K-4 decides no right (K-7 is the consumer's).
- **The Instant translation is the identity.** Both `Organisation\Domain\Calendar\Instant` and `Membership\Domain\Organisational\Instant` are epoch microseconds; the adapter imports Membership's as `MembershipInstant`.
- **Refusals one to one.** `BoundaryNotClosed` (keeps `closedThrough`), `SourceNotLedger`, `CrossOrganisation` (also when no routed organisation is current). **A refusal is never "no members"**: `items()` on a refused reading throws.
- **Propagation.** Everything C2 throws — routing, the ledger's closing step, the database, more than `MAX_REFS` keys — propagates unconverted. The adapter adds one fail-closed check: an answer whose items do not match the references asked, position by position, throws `\UnexpectedValueException` (never a partial audience).
- **`referencesCarried` is a listing, not a lookup (D-536 Q-B; D-75, D-392 (10)).** It takes no name, contact or number; the pinned method list now includes it, and the name regex still applies.

## How it works
```php
// Organisation\Infrastructure\Audience\MembershipCoverageAdapter
$answer = $this->coverage->byPersonRefs(
    $organisation,
    array_map(static fn (IssuedPersonRef $ref): PersonRef => PersonRef::fromString($ref->value()), $refs),
    MembershipInstant::of($tau->epochMicros()),            // identity
);
return $answer->isComplete() ? self::complete($answer, $refs) : self::refused($answer);
```
```php
// PostgresPersonRecordRepository::referencesCarried
SELECT person_ref FROM org_person_records
 WHERE organisation_id = ? AND person_ref IS NOT NULL ORDER BY person_ref COLLATE "C"
```
R is unique per organisation (`org_person_records_ref_unique`) and well-formed by the schema's CHECK (`org_person_records_person_ref_shape`); a value that still did not read would be `PersonStoreUnavailable` (fail closed, as the other reads).

## What the answer means (pinned by the adapter test)
A member admitted effective 2024-10-04 with a term to 2025-10-04, suspended 2025-01-12 … 2025-02-01:
- **coverage** `[2024-10-04, open)` — the term's end does **not** end coverage: afterwards the member is *lapsed*, which lies inside coverage (M-TDD-01 :205);
- **in force** `[2024-10-04, 2025-10-04)`;
- **suspended** `[2025-01-12, 2025-02-01)`.
K-4a.2 will count a person as a member of the scope when **coverage** contains the organisation-local date of τ (Q-C), so lapsed and suspended members are included and ended members are not.

## How to use / extend
- **K-4a.2** calls `referencesCarried`, pages the refs in chunks of ≤ `MembershipCoveragePort::MAX_REFS` at **one** τ, and maps refusals into `MembersOfScopeRefusal`.
- **Never** import a type from Membership's `…\Organisational` namespaces (Domain, Application, Infrastructure) anywhere else in Organisation: `MembershipLedgerIsolationTest` fails. An **unpublished** Membership type fails the A-3 ratchet anywhere. **Not caught today:** a *published* Membership type outside `…\Organisational` (e.g. `Membership\Domain\Member\MemberId`) passes both; full least privilege awaits PBDIGIT-398 (corrected in K-4a.1b, K41R-2). **Never** name an `org_membership*` table in the adapter: `OrganisationAudienceAdapterTest` fails.
- **PBDIGIT-398** will replace the whole-file allowlist with a per-file, per-symbol allowance.

## Testing
```bash
php -d memory_limit=-1 vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php \
  tests/Unit/Contexts/Organisation/Audience/MembershipCoverageAdapterTest.php          # 13 tests, the REAL C2 over Membership's doubles
php -d memory_limit=-1 vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php \
  tests/Architecture/OrganisationAudienceAdapterTest.php tests/Architecture/OrganisationPersonRecordBoundaryTest.php \
  tests/Architecture/MembershipLedgerIsolationTest.php tests/Architecture/ArchitectureRatchetTest.php
# PostgreSQL: only through the isolated harness (Organisation's directory is named explicitly)
MEMBERSHIP_PG_EVIDENCE_DIR=<dir> MEMBERSHIP_PG_IMAGE=docker.io/library/postgres:15@sha256:7da5d534f1ffcdb2f69efa6e466a7a29ff89eefd611c7b50c4d69aa77fd4a822 \
  bash scripts/testing/membership-pg.sh --filter test_k4a1 tests/Feature/Contexts/Organisation/People/PostgresPeopleWiringTest.php
```
- **The adapter test runs the real C2**, so "raw, exactly as C2 states it" is compared against C2's own answer, plus pinned values.
- **Planted faults** (scratch copies, never committed): a swapped refusal, a dropped `closedThrough`, swapped coverage and in-force lists, and τ off by one microsecond — each fails exactly one named test (evidence).
- **The guards are not vacuous:** before the allowlist and the listing, `MembershipLedgerIsolationTest` and the A-3 ratchet both failed on the new adapter, and A-3 named exactly the seven Q-3 types.

## Pitfalls
- **Coverage ≠ in force.** Do not filter the audience by in-force intervals: that would drop lapsed members, against M-TDD-01 :205.
- **One τ per audience.** Paging with different τ values gives an inconsistent audience; K-4a.2 must reuse one τ.
- **`CrossOrganisation` also means "not inside a routed operation".** A caller outside routing gets a refusal, not an empty list.
- **Known limits carried from M-1** (M1R-3 … M1R-6) are Membership-side test gaps; K-4a.1 does not resolve them.
- **Known limits of K-4a.1 (D-540):** the adapter's two fail-closed checks (item count; per-position reference) are not exercised by a test — the real C2 always answers one item per key, in order (K41R-5); `MembershipCoverageReading::refused()` does not enforce that only BoundaryNotClosed carries `closedThrough` (K41R-6); the in-memory double's `referencesCarried` order is untested (K41R-7). K-4a.2 should pin K41R-5 and K41R-7.

**Traceability:** PBDIGIT-445 · plan Rev 2.2 §5, §6 (Q-1, Q-3, Q-A (b), Q-B), §7 K-4a.1, §8 (amended by D-539) · D-536, D-539, D-210, D-103, D-75, D-392 (10), D-354 · M-TDD-01 rev 4 :49, :147, :205 · MEM-12 :198.


---

# Part 2 (K-4a.2): `MembersOfScopeAsAt` — the audience itself

**Status:** slice **K-4a.2**, implemented test-first on branch `organisation/pbdigit445-k4a2` (worktree `../nrna1-pbdigit445-k4a2`, base `7362e9470`) under the Principal's GO (D-542; two published types added to the path list). Independent review **ACCEPT WITH CONDITIONS** (`docs/publicdigit/architecture/reviews/2026-12-09-pbdigit445-k4a2-independent-review.md`); fix-up K-4a.2b (tests and docs; K42R-1 … K42R-9); **K-4a.2 accepted for development and test (D-543); merged locally (D-544).** · **Evidence:** `docs/publicdigit/organisation/evidence/2026-12-09-pbdigit445-k4a2/`.

## Purpose
The one authoritative audience for Newsletter R1 and the root Forum: **"who are this organisation's members on the organisation-local date of τ, and what is their standing?"** K-4a answers it for the **root** (D-354's interim form); S4 will answer it for every unit.

## Where it fits
| Layer | Element | Role |
|---|---|---|
| Application (published) | `Published\MembersOfScopeAsAt::membersOf(TenantId, string $unitId, int $tauMicros)` | the query |
| Application (published) | `MembersOfScopeAnswer`, `MembersOfScopeRefusal`, `MemberOfScope`, `ScopeInterval` (D-542) | the published answer; independent of the internal port |
| Application (ports, Part 1) | `PersonRecordRepository::referencesCarried`, `MembershipCoveragePort` | the keys; Membership's standing |
| Application (published) | `OrganisationCalendarQuery::localDateAt` | d, the organisation-local date of τ |
| Wiring | none added | the container autowires the query from Part 1's bindings |
| Guards | `tests/Architecture/OrganisationMembershipInventoryTest.php` (new) | INV-K (i)–(vii) |
| Contract | `tests/Unit/Contexts/Organisation/Audience/Published/MembersOfScopeAsAtContract.php` (abstract) | what S4-f must also pass |

## How it works
```php
if ($unitId !== RootUnitIdentity::rootUnitId($organisation)) {           // 1. root only — nothing is read otherwise
    return MembersOfScopeAnswer::refused(MembersOfScopeRefusal::UnitNotSupported);
}
$date = $this->calendar->localDateAt($organisation, $tauMicros);          // 2. d; calendar refusals map 1:1
$refs = $this->people->referencesCarried($organisation);                  // 3. keys (PersonStoreUnavailable → refusal)
foreach ($refs === [] ? [[]] : array_chunk($refs, MembershipCoveragePort::MAX_REFS) as $chunk) {
    $reading = $this->coverage->byPersonRefs($organisation, $chunk, $tau);  // 4. ONE τ for every chunk
    // any refused chunk refuses the whole answer; closedThrough = the smallest of the chunks
    // 5. a member: coverage [from, to) contains d — raw intervals returned
}
```
- **Membership is always asked at least once** (an empty chunk when there are no references), so the knowledge boundary and Membership's refusals apply to an organisation without members too.
- **Refusals** (closed list): `unit-not-supported`; `calendar-not-established`, `calendar-before-calendar`, `calendar-unavailable`; `boundary-not-closed` (carries closedThrough); `source-not-ledger`; `cross-organisation`; `person-store-unavailable`. **Everything else propagates** (routing, the ledger's closing step, the database).
- **No runtime count** of records without R (Application may not log, A-2; the answer must not expose it); the PostgreSQL test asserts the count instead.

## What a member is (pinned end to end)
On the routed organisation's own database (S-5 import + Membership's real End and Suspend; Europe/Berlin; τ pinned by a scripted ledger clock):

| Person | Membership | d = 2026-11-24 | d = 2026-11-25 |
|---|---|---|---|
| Ada | term to 2027-01-14; suspended 2026-11-20 … 2026-12-05 | member (in force, suspended) | member |
| Bea | term ended 2025-12-31 (lapsed); ended effective 2026-11-25 | member (lapsed: inside coverage) | **not** (the end day is outside `[from, to)`) |
| Cy | no term (D-390) | member (covered, not in force) | member |
| Di | a person record with R, no membership | not | not |

## INV-K (the audience is complete only while it holds)
**INV-K:** every Membership holder of O has an Organisation person record of O carrying its R. `OrganisationMembershipInventoryTest` pins, to today's exact sets:
- **creation** — (i) the files that create holders (`AdmitMemberHandler` — no caller; `RecordAttestedMembershipHandler` — S-5 only; `RoutedMemberRepository` — delegates); (ii) the callers of those handlers (the S-5 recorder; a binding); (iii) the 13 files naming `org_memberships`;
- **preservation** — (iv) only the migration and the store name `org_person_records`; (v) no method of `PersonRecord` or its repository deletes, erases, merges, detaches, anonymises or removes; (vi) the migration's R-unique constraint and its no-delete, no-truncate and set-once triggers; (vii) the domain test asserting set-once.
- **A change to any set fails the test and is a stop condition for K-4** (plan §9): re-examined, never re-pinned silently. **Known limits:** a handler named only in a string; operational SQL; a migration that drops the triggers; a non-routed binding. "R first" rests on S-5's tests.

## The S4 succession contract
`MembersOfScopeAsAtContract` (abstract) states what S4's `MembersOfScopeAsAt` must preserve for the root: membership = coverage contains d (lapsed and suspended in; ended, future and no-membership out; the end day out; a gap between spans out); raw intervals; d and closedThrough in the answer; an empty scope is a complete empty answer; **Membership's and the calendar's refusals are never an empty list**, and boundary-not-closed carries the boundary reached. **Not in the contract (K-4a.2b, K42R-1):** `unit-not-supported` (K-4a's root limit) and `person-store-unavailable` (it exists because K-4a's keys come from Organisation's person records) — K-4a's own test covers both. It fixes *who* is a member, not the order; **`members()` documents that order is not part of the contract** (K42R-7). K-4a's `MembersOfScopeAsAtTest` extends it; S4-f must extend it too (PBDIGIT-403).

## Testing
```bash
php -d memory_limit=-1 vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php \
  tests/Unit/Contexts/Organisation/Audience/Published/MembersOfScopeAsAtTest.php   # 22: the contract + K-4a's own
php -d memory_limit=-1 vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Architecture/OrganisationMembershipInventoryTest.php
MEMBERSHIP_PG_EVIDENCE_DIR=<dir> MEMBERSHIP_PG_IMAGE=docker.io/library/postgres:15@sha256:7da5d534f1ffcdb2f69efa6e466a7a29ff89eefd611c7b50c4d69aa77fd4a822 \
  bash scripts/testing/membership-pg.sh tests/Feature/Contexts/Organisation/Published/MembersOfScopeAsAtPostgresTest.php
```
- The PostgreSQL test registers the organisation as operational in Platform's central registry, so Membership's **real** source-of-truth check passes. **Fixtures, stated (K42R-5):** a scripted ledger clock, the registry and connection factory instance-bound, and `FakeAuthority` for Membership's End and Suspend (the authority check is not exercised here). Ada carries two expectations at once (in force and suspended; K42R-4).
- **Planted faults** (evidence): six on the query (in force instead of coverage; the end day included; τ per chunk; the largest boundary; a refused chunk skipped; a store failure read as empty) and six on INV-K (a new holder-table file, person-record file, creating path, handler caller, removing method, dropped trigger) — each caught by its named test.

## Pitfalls
- **Never filter the audience by in-force intervals**: that drops lapsed members (M-TDD-01 :205). Consumers apply K-7 to the raw intervals.
- **One τ for the whole audience.** Do not page at different τ values.
- **An empty member list is an answer only when `isComplete()`**; a refusal throws on `members()`.
- **Pinned-τ tests:** Membership's ledger clock must read beyond τ when the query closes the boundary, or the answer is `boundary-not-closed`.

**Traceability (Part 2):** PBDIGIT-445 · plan Rev 2.2 §5 (the query, INV-K, the S4 contract), §7 K-4a.2, §8 (amended by D-542), §9 · D-536, D-542, D-354, D-490, D-390 · M-TDD-01 rev 4 :49, :147, :149, :205 · MEM-12 §7.3 · blueprint :185.


---

# Part 3 (K-4a.3): close-out of PBDIGIT-445

**Status:** slice **K-4a.3** (records and verification only) under the Principal's GO (D-545), on `election-flow-updated` after M-1 (D-538), K-4a.1 (D-541) and K-4a.2 (D-544) were merged locally. Independent review ACCEPT WITH CONDITIONS (`docs/publicdigit/architecture/reviews/2026-12-09-pbdigit445-k4a3-independent-review.md`); wording fixed (K43R-1 … K43R-7); **PBDIGIT-445 CLOSED for development and test (D-546).** Development and test only; nothing pushed. · **Evidence:** `docs/publicdigit/organisation/evidence/2026-12-09-pbdigit445-k4a3/`.

## What PBDIGIT-445 delivers
| Slice | Delivered | Decisions |
|---|---|---|
| M-1 (Membership) | tests proving C2's guarantees: a refusal is never "no members"; each organisation's database answers only for itself; an unreadable registry raises; a read writes nothing (guide `developer_guide/membership/48_…`) | D-537, D-538 |
| K-4a.1 (Organisation) | the read boundary: `MembershipCoveragePort` + Organisation-owned answer types; the single C2 adapter; `referencesCarried`; the guards (Part 1) | D-539, D-540, D-541 |
| K-4a.2 (Organisation) | `MembersOfScopeAsAt` (the interim root audience) and its published types; INV-K; the S4 succession contract (Part 2) | D-542, D-543, D-544 |
| K-4a.3 | the five-context regression, this close-out | D-545 |

**In plain terms:** PublicDigit can now answer, for an organisation's root, "who are our members on the day of τ, and what is their standing?" — lapsed and suspended members included, ended members excluded from their end day; every failure is a refusal or a propagated exception — never an empty list (corrected, K43R-2).

## The five-context regression (evidence README)
Against the pre-PBDIGIT-445 baseline `d1726a8da`, on the merged `dac48a384`: Organisation unit OK 731 → 769; Membership unit 921 → 928, the same 69 known errors; Governance unit 809, the same 13; Identity OK 41; Platform OK 202; Organisation PostgreSQL OK 256; full harness 816, the same 15 failures, 0 errors; Architecture 558, the same 72. **No new failures beyond the known pre-existing set.**

## Where A-9 stands (MEM-12 §10; D-491: A-9's owner is MEM-12 + K-4)
- **Membership half:** criteria 1 and 3 and the read-only part of 4 evidenced by M-1 (with B0); criterion 2 rests on existing tests (cited by MEM-12); "no second authority" rests on B0 T-6 and the PBDIGIT-398 guard (not built).
- **Consumer half (K-4):** the adapter calls C2 in process at the caller's τ (K-4a.1); `MembersOfScopeAsAt(root, τ)` returns, per person, coverage, in-force and suspended intervals at that τ (K-4a.2); a refusal propagates (K-4a.2); INV-K shown by construction for today's holder-creating paths (K-4a.2; `AdmitMemberHandler` has no caller and must state INV-K when its journey is designed).
- **Not yet:** "Communication and Deliberation consume K-4 only" — no consumer exists before S-7. **A-9 is evidenced in part on both halves, at the development-and-test level (corrected, K43R-1).** Open: (a) the Membership half's "no second authority" awaits the PBDIGIT-398 guard, and its read-only evidence holds only while R-7 holds (M1R-6); (b) "Communication and Deliberation consume K-4 only" awaits S-7, which re-proves A-9 end to end (D-489 (3)). INV-K is shown by construction, with named limits. This close-out does not claim A-9 satisfied.

## Named limits carried forward (none blocks S-7's planning)
- **M-1:** M1R-3 … M1R-6 (M1-T8's empty-item and count checks; cross-organisation write detection; R-7 documented, not asserted).
- **K-4a.1:** K41R-5 (the adapter's fail-closed checks unreachable through the real C2), K41R-6 (`refused()` does not enforce which refusal carries closedThrough), and **K41R-7 resolved** (pinned in K-4a.2). M1R-1's wrong sentence remains, declared wrong, in M-1's saved fault diff (kept as evidence).
- **K-4a.2:** `MembersOfScopeAnswer::refused()` likewise; no test that a calendar exception propagates; Ada carries two end-to-end expectations, no member in force and never suspended is shown end to end, and "ended" is shown for d = `to` only (K42R-4); the end-to-end fixtures are a scripted clock, registry and factory bindings and `FakeAuthority` (K42R-5); INV-K's detection is textual and skips `config/`, `bootstrap/`, `bin/`, `resources/` and the root (K42R-8).
- **Authoritative list:** the Disposition columns of the four reviews (`docs/publicdigit/architecture/reviews/2026-12-09-pbdigit445-*`) are authoritative; this list summarises them (K43R-5).
- **Process:** two scripted edits disclosed (one `app/` import tidy-up in K-4a.1; INV-K faults in a throwaway worktree in K-4a.2).
- **Guards:** full least privilege for the adapter awaits PBDIGIT-398's per-symbol allowance.
- **Housekeeping:** temporary worktrees remain for the Principal's cleanup decision: the fault worktrees (`nrna1-m1-f4-b0t5`, `nrna1-m1-f5-m1t8`, `nrna1-k4a2-invk-faults`, and four under Session A's scratch area), the merged slice worktrees (`nrna1-pbdigit445-m1`, `-k4a1`, `-k4a2`) and the close-out regression worktree `nrna1-k4a3-regression` (K43R-7).

## What comes next
- **S-7 Newsletter R1** consumes `MembersOfScopeAsAt` (and applies K-7 to the raw intervals); it chooses its send-time τ (M12R-17) and re-proves A-9 end to end. Its own plan and GO.
- **S4** (the full Organisation model) must extend `MembersOfScopeAsAtContract` (PBDIGIT-403).

**Traceability (Part 3):** PBDIGIT-445 · plan Rev 2.2 §7 K-4a.3 · D-536 … D-545 · MEM-12 Rev 2.4 §10 · D-489 (3), D-491 · M-TDD-01 rev 4.
