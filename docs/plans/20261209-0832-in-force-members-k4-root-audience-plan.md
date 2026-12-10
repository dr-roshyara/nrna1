# In-force members: Organisation's K-4 root audience, plus MEM-12 M-1 (EP-01 plan, Rev 2.2)

- **Status:** **APPROVED (D-536, 2026-12-09), all answers as recommended.** Story PBDIGIT-445. Each slice needs its own GO. Re-check history: The re-check of Rev 2.1 was VERIFIED WITH OBSERVATIONS (`3e2a30843`). Rev 2.2 applies its one-line wording fixes (O-1, O-2, O-3 and its observations); no direction changes. No implementation is authorised.
- **Authority:** D-533 (GO to plan), D-534 (Rev 2), D-535 (Rev 2.1).
- **Owner:** Session A.
- **Story:** PBDIGIT-445 (created on approval, D-536; **CLOSED for development and test, D-546**).

Engineering briefing: skipped — EKS-85 suspended for Session A (EKS-127 / G-3 decision record §12)

## 0. Revision history
| Rev | Date | Change |
|---|---|---|
| 1 | 2026-12-09 | First draft (`07d063839`). Review: **REVISE, text only** (`5919b880f`) |
| 2 | 2026-12-09 | Answers P445-1 … P445-19 (`a9eced7b3`). Short check: **NOT VERIFIED** (`65fb0abdc`, `docs/publicdigit/architecture/reviews/2026-12-09-pbdigit445-in-force-members-plan-rev2-short-check.md`) |
| 2.1 | 2026-12-09 | Answers the short check (§16):<br>• **Q-C now follows the accepted M-TDD-01 rev 4: filter by coverage on the organisation-local date of τ**; Rev 2's "no filter" was wrong;<br>• every implementer found by grep;<br>• the full preservation search;<br>• C2's real refusals mapped; the propagation rules stated;<br>• the area placement convention;<br>• Q-A's shortfall against MEM-12 :198 offered as an explicit choice;<br>• fully qualified Q-3 names;<br>• the full §8 list.<br>Re-check: **VERIFIED WITH OBSERVATIONS** (`3e2a30843`) |
| 2.2 | 2026-12-09 | The re-check's wording fixes:<br>• **O-1:** INV-K detection rules stated; `RoutedMemberRepository` and `MembershipServiceProvider` pinned;<br>• **O-2:** §9 names the Q-3 listing and the two new guard tests;<br>• **O-3:** no runtime count of records without R (the tests assert it);<br>• `[from, to)` semantics stated; the tests "ended → excluded" and "suspended → included" added; "everything else propagates"; the `PersonRecordIntegrityFailure` entry dropped (write-only);<br>• Q-A (b) completed by A-3; the test placement follows the Calendar precedent |

## 1. Objective (business)
The organisation must be able to say **who its members are at a stated moment, and in what standing**, through one authoritative read. That read is the only audience source for:
- **Newsletter R1:** members in force and not suspended receive it (D-161);
- **the root Forum:** members in force and not suspended may post; lapsed and suspended members still read (D-161).

This is acceptance criterion **A-9** (MEM-12 + K-4, D-491).
- **MEM-12's plan is approved** (`docs/plans/20261203-1320-mem12-membership-standing-read-tactical-plan.md` Rev 2.4). Its tests-only slice M-1 is unblocked by S-5 (D-531, D-532).
- **This plan supplies K-4's interim root-only form**, which D-354 asks for before S4.

**In plain terms:** "the organisation's members on a given day, with their standing". **Members whose membership has ended are not on it. Lapsed and suspended members are on it**, because lapse and suspension happen inside coverage. Newsletter and Forum then apply the participation rule K-7. **K-4 decides no right.**

## 2. Background: facts with citations
**Decided records:**
- **M-TDD-01 rev 4 (accepted by D-210)**, in `docs/publicdigit/architecture/reviews/2026-11-12-m-tdd-01-rev2-membership-lifecycle-and-release-1-integration.md`:
  - "**Effective belonging:** valid on the date ∧ (if membership-dependent) within its anchored coverage …" (:49);
  - "a membership-dependent belonging counts only within Membership's coverage, as Membership states it" (:147);
  - "membership ended → belonging kept; **stops counting after the coverage end**; history not deleted" (:149);
  - "lapsed or suspended members … still read where they belong (belonging counts while covered; **lapse and suspension are inside coverage**)" (:205).
  - K-4 = `MembersOfScopeAsAt(unit, τ)` and `BelongingWithAncestorsAsAt(person, τ)`; **the consumer filters with K-7**.
- **The release-1 blueprint** (`…release-1-tactical-completion-and-implementation-blueprint.md`): K-4 gains no date parameter; the date `d` is the organisation-local date of τ (:142); "belonging counts while covered" (:204); a refusal means no send, never "not a member" (:185).
- **The rest:**
  - D-114 and D-344: the root default;
  - D-103: Membership owns standing;
  - D-210: Organisation reads Membership only through C2; Communication and Deliberation never read Membership;
  - D-490: Organisation owns INV-K, for both establishing and preserving it;
  - D-354: the interim root audience before S4;
  - D-101, T-4: contacts are outside K-4.

**Code (verified):**
- **C2** (`app/Contexts/Membership/Application/Organisational/CoverageKnownAt.php`):
  - `byPersonRefs` (:52), `MAX_KEYS = 1_000` (:31), complete or refused (:65–80);
  - refuses τ > `closedThrough` (:27, :76–77);
  - an empty item for a ref with no membership (:58);
  - `knownAt` filters by `recordedAt` only (`Member.php`:168–173);
  - refusals: `CoverageKnownAtRefusal` = `BoundaryNotClosed`, `SourceNotLedger`, `CrossOrganisation` (`…/PublishedLanguage/CoverageKnownAtRefusal.php`:10–12). C2 returns `CrossOrganisation` as a refusal when no routed working organisation exists (:68–71).
- **The organisation-local date:** `OrganisationCalendarQuery::localDateAt(TenantId, int $epochMicros): LocalDateAnswer` (`Application/Published/OrganisationCalendarQuery.php`:40), with the refusals `CalendarRefusal` = `NotEstablished`, `BeforeCalendar`, `Unavailable` (`Application/Published/CalendarRefusal.php`:19–21). It lets `NotTheRoutedOrganisation` propagate (:27; I-6).
- **The Instant units:** both epoch microseconds (`InstantMicros.php`:10–13; `PostgresLedgerClockReader.php`:18; `Organisation/Domain/Calendar/Instant.php`:8–21). **The translation is the identity.** Both types are named `Instant`, so the adapter uses an import alias.
- **No ledger listing:** `MemberRepositoryPort.php`:28–30; `PersonRecordRepository.php`:36–51. Legacy listings (e.g. `MarkOverdueMembers.php`) are not a source (D-103).
- **`PersonRecordRepository` implementers (grep, 2026-12-09):**
  - production: `Infrastructure/People/PostgresPersonRecordRepository.php`, `Infrastructure/People/RoutedPersonRecordRepository.php`;
  - tests:
    - `tests/Unit/Contexts/Organisation/People/Application/Doubles/InMemoryPersonRecordRepository.php`;
    - `tests/Feature/Contexts/Organisation/People/PostgresPeopleWiringTest.php` (anonymous, :95);
    - `tests/Feature/Contexts/Organisation/People/PostgresImplementationReviewFollowUpTest.php` (anonymous, :57);
    - `tests/Unit/Contexts/Organisation/Import/PersonRecordNumberHoldingsTest.php` (`FakePersonRecords`, :192);
    - `tests/Unit/Contexts/Organisation/Import/ImportRowExecutorTest.php` (`ExecThrowingPeople`).
- **Creating paths:**
  - `MemberRepositoryPort::create` (:33) is called with `->create(` only by `AdmitMemberHandler.php` (no caller) and `RecordAttestedMembershipHandler.php` (called only by the S-5 recorder, `MembershipAttestedMembershipRecorder.php`:52);
  - `RoutedMemberRepository.php` delegates;
  - 13 files name `org_memberships` (grep over `app/`, `database/`, `routes/`, `scripts/`): 6 Membership organisation migrations, `PostgresMemberRepository.php`, `PostgresScheduledResignationStore.php`, and 5 central migrations (`database/migrations/…`).
- **Order: S-5 obtains R before recording** (`ImportRowExecutor.php`:279–303 → the recorder at :319; `ReferenceCompletion.php`:57–59).
- **Preservation:**
  - `org_person_records` is named only by its migration (`…/2026_11_28_500200_create_organisation_person_records.php`: R unique :47; no delete, no truncate, R set once :86–109) and by `PostgresPersonRecordRepository.php`;
  - `PersonRecord`'s mutators are `assignMemberNumber` (:66), `setContactEmail` (:80) and `attachPersonRef` (:95);
  - there is no delete, erase, forget, merge, detach, anonymise or remove.
- **Guards:**
  - `tests/Architecture/MembershipLedgerIsolationTest.php`:26–46 (an exact-file allowlist; the S-5 recorder entry by D-495);
  - `tests/Architecture/OrganisationPersonRecordBoundaryTest.php`:96–104 (the pinned port methods; D-75 / D-392 (10));
  - the A-3 ratchet (`ArchitectureRatchet.php`:201); `published-language.json`:19 lists `AttestedCitation` (a Domain value object).
- **Placement convention:**
  - published queries in `Application/Published/` (`RootUnitIdentity`, `PersonContactQuery`, `OrganisationCalendarQuery`);
  - ports in `Application/{Calendar,People,Import}/Ports/`;
  - foreign-named adapters in the using area (`Infrastructure/Import/MembershipAttestedMembershipRecorder.php`, `Infrastructure/Calendar/…`);
  - `RootUnitIdentity::rootUnitId(TenantId): string` (:22); no `UnitId` type.
- **K-7** (`ParticipationRuleAsAt.php`:28): no consumer. F5, F6 and the listing are S-7's prerequisites (D-368).

## 3. Scope
**In scope:**
- **M-1** (MEM-12's approved tests).
- **K-4a:**
  - `MembersOfScopeAsAt` (root only), filtered by coverage on the organisation-local date of τ (Q-C);
  - the key listing (Q-1, Q-B);
  - one C2 adapter (Q-A, Q-3);
  - the INV-K creation and preservation inventories;
  - the S4 succession contract.

**Not in scope:**
- units, placement, `BelongingWithAncestorsAsAt`;
- K-7 and its consumer;
- choosing τ (S-7; M12R-17);
- contacts; Newsletter, Forum, S-2b;
- PBDIGIT-398's full guard; PBDIGIT-444;
- any Membership production change or new C2 query.

## 4. Strategic DDD
| Question | Answer |
|---|---|
| Owner | Membership owns standing (D-103); Organisation owns K-4, belonging and INV-K (D-210, D-490; M-TDD-01 :49) |
| Other contexts | Communication and Deliberation consume K-4 later; K-7 is consumed by them |
| Published Language | C2's types listed for the single adapter (Q-3); K-4's own types are not listed until a consumer imports them |
| Ownership / context map change | **No / No** |

## 5. Design (if approved)
**Area "Audience"**, following the Calendar precedent (a published query in `Published/`; its port in `Application/Calendar/Ports/`; its adapter in `Infrastructure/Calendar/`):
- `Application/Published/MembersOfScopeAsAt.php`, `MembersOfScopeAnswer.php`, `MembersOfScopeRefusal.php`;
- `Application/Audience/Ports/MembershipCoveragePort.php`;
- `Infrastructure/Audience/MembershipCoverageAdapter.php`.

**The query, `MembersOfScopeAsAt(TenantId organisation, string unitId, int τMicros)`:**
1. `unitId` ≠ `RootUnitIdentity::rootUnitId(organisation)` → refused `unit-not-supported`.
2. `d = OrganisationCalendarQuery::localDateAt(organisation, τ)`. A calendar refusal → refused, with that reason (`calendar-not-established`, `calendar-before-calendar`, `calendar-unavailable`).
3. **Keys:** `PersonRecordRepository::referencesCarried(organisation)`, which lists every R. **No runtime count** of records without R is kept: Application may not log (A-2), and the published answer must not expose it. The tests assert the count instead (Rev 2.2, O-3).
4. **Standing:** `MembershipCoveragePort::byPersonRefs(organisation, refs, τ)`, in chunks of ≤ 1,000, **all at the same τ**, with **no enclosing transaction**. Any refused chunk refuses the whole answer.
5. **Member of the scope (M-TDD-01 :49, :147, :149):** a person whose **coverage contains d**. `CoverageInterval` is **half-open `[from, to)`** ('YYYY-MM-DD'; `to = null` = open-ended; `CoverageInterval.php`:8), so d is contained iff `from ≤ d` and (`to = null` or `d < to`). Their coverage, in-force and suspended intervals are returned **raw, exactly as C2 states them**.
   - Lapsed and suspended members **are included** (inside coverage; :205).
   - Ended members, and R without a membership, are **not**.
6. **The answer:**
   - **complete:** the members, d, and `closedThrough`, defined as **the smallest `closedThrough` of the chunks** (all ≥ τ);
   - **refused:** a closed list:
     - `unit-not-supported`;
     - `calendar-not-established`, `calendar-before-calendar`, `calendar-unavailable`;
     - `boundary-not-closed` (carries `closedThrough`);
     - `source-not-ledger`;
     - `cross-organisation`;
     - `person-store-unavailable`.

   **No refusal is ever an empty list.**
7. **Everything else propagates, not converted** (like `OrganisationCalendarQuery`, I-6). This includes `NotTheRoutedOrganisation`, Membership's `LedgerCloseInsideTransactionRefused`, `ScheduledExecutionFailed` (`LedgerClockCloser.php`:73), `StoredMemberLogInvalid` and raw database errors. Application catches no Platform or Membership Infrastructure type.
8. **Routed only:** the legacy central `org_memberships` is never read.

**The adapter:**
- maps C2 to Organisation's own types (no Membership type enters Application);
- the Instant mapping is the identity (an alias import), pinned by a test;
- the refusal mapping is pinned for all three C2 cases;
- it names no `org_membership*` table string (Q-A (b)).

**INV-K evidence (`tests/Architecture/OrganisationMembershipInventoryTest.php`; MEM-12 :183, :187). Each rule is pinned to today's exact set, and a change fails the test:**
- **Creation:**
  - (i) **detection rule:** files in `app/` that name `MemberRepositoryPort` **and** contain `->create(`. Pinned set = {`AdmitMemberHandler.php`, `RecordAttestedMembershipHandler.php`, `RoutedMemberRepository.php`} (the third delegates, :50);
  - (ii) **detection rule:** files in `app/` that name `RecordAttestedMembershipHandler` or `AdmitMemberHandler`, other than their own files. Pinned set = {`Infrastructure/Import/MembershipAttestedMembershipRecorder.php`, `MembershipServiceProvider.php` (a binding, :143; as allowlisted in `MembershipAttestedRecordingCallerTest.php`:18–24)};
  - (iii) **every file naming `org_memberships`** = the 13 listed in §2. The detection rule is "names the table", not "writes it": simpler and static.
- **Preservation:**
  - (iv) files naming `org_person_records` = {its migration, `PostgresPersonRecordRepository.php`};
  - (v) the methods of `PersonRecord` and `PersonRecordRepository` = today's set, **plus `referencesCarried` after K-4a.1**, with none matching `/delete|erase|forget|merge|detach|anonymi[sz]e|remove/i`;
  - (vi) the triggers (R unique; no delete; no truncate; R set once) present in the migration;
  - (vii) `attachPersonRef`'s "set once" asserted by the existing `tests/Unit/Contexts/Organisation/People/Domain/PersonRecordTest.php` (cited).
- **Order ("R first"):** not provable by inventory; it rests on S-5's tests (cited).
- **Known limits** (stated in the guide): a handler named in a string; ops SQL; a migration that drops or bypasses the triggers; a non-routed binding.

**The S4 succession contract:** `tests/Unit/Contexts/Organisation/Audience/Published/MembersOfScopeAsAtContract.php` (an abstract test case) that S4-f must also extend. On approval it is noted in PBDIGIT-403 (precedent D-280, `InterimRootUnitsAsAt`).

## 6. Decisions for the Principal
| # | Question | Recommendation |
|---|---|---|
| **Q-1** | Keys from Organisation person records carrying R (a), or a Change Request to C2 (b)? | **(a)**, with §5's INV-K evidence |
| **Q-2** | **Confirm** K-4a as D-354's interim root audience now, as story PBDIGIT-445; the master-plan row "K-4a"; the S-7 dependency row and the PBDIGIT-403 note updated | **Confirm** |
| **Q-3** | Publish exactly these for the adapter:<br>• `App\Contexts\Membership\Application\Organisational\CoverageKnownAt`;<br>• `…\Application\Organisational\PublishedLanguage\CoverageKnownAtAnswer`, `CoverageKnownAtItem`, `CoverageInterval`, `CoverageKnownAtRefusal`;<br>• `App\Contexts\Membership\Domain\Organisational\PersonRef`, `…\Domain\Organisational\Instant` | **Approve.** It goes beyond MEM-12 :198's wording ("C2's published types and the `CoverageKnownAt` service"), because C2's signature needs the two Domain types; precedent `AttestedCitation` |
| **Q-A** | The adapter's access: an exact-file allowlist entry for `app/Contexts/Organisation/Infrastructure/Audience/MembershipCoverageAdapter.php` in `MembershipLedgerIsolationTest`. **This exempts the whole file, which falls short of your least-privilege decision (MEM-12 :198: a reference to `org_membership_*` in the adapter "must still fail").** (a) accept the shortfall explicitly until PBDIGIT-398; (b) the allowlist **plus** a narrow test that fails if the adapter names any `org_membership` string | **(b):** small. With the A-3 ratchet (`ArchitectureRatchet.php`:201), which fails on any other `Membership…Organisational` type, it fully meets both halves of MEM-12 :198 |
| **Q-B** | Decide that a **listing of R** (`referencesCarried`) is **not a matching mechanism** under D-75 / D-392 (10); extend the pinned method list | **Approve.** It finds no one by name or contact; the regex still applies |
| **Q-C** | Scope membership on the organisation-local date of τ | **Coverage contains `d = localDateAt(τ)`**, as decided by M-TDD-01 rev 4 (:49, :147, :149). This is a confirmation of an accepted design, not a new decision. Lapsed and suspended members stay included |
| **Q-5** | `MembersOfScopeAsAt` only now | **Yes** |
| **Q-6** | M-1 first, then K-4a | **Yes** |
| **Q-8** | Return the members with their raw intervals (no K-7 filtering) | **Yes** |
| ~~Q-4, Q-7~~ | withdrawn in Rev 2 | — |

## 7. Slices (each test-first; each needs its own GO; each stops for review)
| Slice | Content | Tier |
|---|---|---|
| **M-1** | MEM-12's approved tests (its plan §9, §11) | R0 |
| **K-4a.1** | the port and the adapter (the identity Instant, the refusal mapping, the `org_membership` string ban if Q-A (b)); `referencesCarried` in the port and **all 7 implementers**; the two guard edits (Q-A, Q-B); the C2 listing (Q-3) | R2 |
| **K-4a.2** | `MembersOfScopeAsAt`: root check; calendar date; chunking at one τ; every refusal; no empty-on-refusal; propagation. The INV-K inventory test; the contract test. PostgreSQL end to end over the S-5 synthetic import, with a **pinned τ** and asserted intervals:<br>• Ada a member, in force;<br>• Bea a member until her coverage ends (lapsed within it);<br>• a termless row covered, not in force (D-390);<br>• **an ended membership excluded** (d ≥ `to`; the boundary day itself excluded);<br>• **a suspended member included** | R2 |
| **K-4a.3** | guide 14 and the index, evidence, the five-context regression (unit; Organisation PostgreSQL explicitly; the full suite; Architecture), close-out, the records | R1/R2 |

## 8. Risk tier (EKS-77; reclassified 2026-12-09 on the full list)
**R2 (EP-01 plan required).** No R3.

**Production:**
- `app/Contexts/Organisation/Application/Published/MembersOfScopeAsAt.php` (R2);
- `…/Published/MembersOfScopeAnswer.php` (R2);
- `…/Published/MembersOfScopeRefusal.php` (R2);
- `…/Application/Audience/Ports/MembershipCoveragePort.php` (R2);
- `…/Application/People/Ports/PersonRecordRepository.php` (R2);
- `…/Infrastructure/Audience/MembershipCoverageAdapter.php` (R1);
- `…/Infrastructure/People/PostgresPersonRecordRepository.php` (R1);
- `…/Infrastructure/People/RoutedPersonRecordRepository.php` (R1);
- `…/Infrastructure/OrganisationServiceProvider.php` (R1);
- **added by D-542** (the published answer's own types): `…/Application/Published/MemberOfScope.php`, `…/Application/Published/ScopeInterval.php` (R2);
- **added by D-539** (the port's own answer types; Calendar precedent): `…/Application/Audience/Ports/MembershipCoverageReading.php`, `…/MembershipCoverageItem.php`, `…/CoverageSpan.php`, `…/MembershipCoverageRefusal.php` (R2).

**Guards (R2):**
- `tests/Architecture/MembershipLedgerIsolationTest.php`;
- `tests/Architecture/OrganisationPersonRecordBoundaryTest.php`;
- `tests/Architecture/OrganisationMembershipInventoryTest.php` (new);
- `tests/Architecture/baselines/published-language.json`;
- `tests/Architecture/OrganisationAudienceAdapterTest.php` (new; the `org_membership` string ban, if Q-A (b)).

**Tests (R0; placed per the Calendar precedent `tests/Unit/Contexts/Organisation/Calendar/Published/`):**
- `tests/Unit/Contexts/Organisation/Audience/Published/MembersOfScopeAsAtTest.php`;
- `…/Audience/Published/MembersOfScopeAsAtContract.php`;
- `tests/Unit/Contexts/Organisation/Audience/MembershipCoverageAdapterTest.php`;
- `tests/Feature/Contexts/Organisation/Published/MembersOfScopeAsAtPostgresTest.php`;
- the 5 test implementers in §2.

**Records (R0):**
- `developer_guide/organisation/14_k4a_root_members_of_scope.md` and `00_index.md`;
- `docs/publicdigit/backlog/PBDIGIT-445-…md` (new), and the PBDIGIT-403 note;
- `docs/publicdigit/DEVELOPMENT-STATUS.md`;
- the master plan and the first-journey plan's S-7 row;
- the evidence directory.

**M-1's paths:** R0 (its plan §12).

## 9. Stop conditions
- A Membership production change or a new C2 query is needed: stop (a CR).
- The INV-K inventory finds anything outside the pinned sets: stop; Q-1 is re-opened.
- A termless row tests as in force: stop (D-390).
- Communication or Deliberation → Membership: stop (D-210).
- Any guard edit beyond these: stop.
  - **Q-A:** the allowlist entry.
  - **Q-B:** the pinned method list.
  - **Q-3:** the `published-language.json` entries.
  - **The two new guard tests:** `OrganisationMembershipInventoryTest` and `OrganisationAudienceAdapterTest`.
- Any file outside §8 is needed: stop; reclassify; return to the Principal.

## 10. Risks
- **R-1:** INV-K holds for today's creating paths only (PBDIGIT-402 must re-establish it).
- **R-2:** the listing is O(n).
- **R-3:** the backlog places K-4 in S4 (Q-2 updates it).
- **R-4:** K-7's gaps block S-7, not K-4a.
- **R-5:** the D-442 sequence and the S-7 row omit K-4 (Q-2).
- **R-6:** the Q-A allowlist is file-level until PBDIGIT-398 (narrowed by (b)).
- **R-7:** the date filter depends on the organisation calendar being established. An unestablished calendar refuses rather than giving an empty audience (S-6e is already accepted).

## 11. Task checklist and Progress
- [x] D-533; discovery; Rev 1 (`07d063839`); review REVISE (`5919b880f`); D-534
- [x] Rev 2 (`a9eced7b3`); short check NOT VERIFIED (`65fb0abdc`); D-535
- [x] Rev 2.1 (`c21e9ee83`); re-check VERIFIED WITH OBSERVATIONS (`3e2a30843`)
- [x] Rev 2.2 (this): the re-check's wording fixes
- [x] The Principal: all §6 answers as recommended; **plan APPROVED (D-536)**
- [x] PBDIGIT-445 created; the PBDIGIT-403 note; the status records updated
- [x] **M-1:** the Principal's GO (2026-12-09); implemented test-first on branch `membership/pbdigit445-m1-tests` (worktree `../nrna1-pbdigit445-m1`, base `d1726a8da`); five planted faults RED at their named assertions; evidence `docs/publicdigit/membership/evidence/2026-12-09-pbdigit445-m1/`; guide `developer_guide/membership/48_…`. Review ACCEPT WITH CONDITIONS; docs fix-up M-1b; **M-1 ACCEPTED for development and test with named limits M1R-3 … M1R-6 (D-537); **merged locally into `election-flow-updated` (D-538, fast-forward to `78418c0c0`)
- [x] **K-4a.1: the Principal's GO (D-539)**, with four port-owned types added to §8
- [x] **K-4a.1 implemented test-first** on branch `organisation/pbdigit445-k4a1` (worktree `../nrna1-pbdigit445-k4a1`, base `38e7f7c41`): the port and its four types, the adapter, `referencesCarried` in all 7 implementers, the binding, the guard edits Q-A (b) and Q-B, the Q-3 listing; guide 14 part 1; evidence `docs/publicdigit/organisation/evidence/2026-12-09-pbdigit445-k4a1/`
- [x] K-4a.1 review ACCEPT WITH CONDITIONS; fix-up K-4a.1b; **K-4a.1 ACCEPTED for development and test (D-540); not merged**
- [x] K-4a.1 merged locally into `election-flow-updated` (D-541, fast-forward to `e66666c76`)
- [x] **K-4a.2: the Principal's GO (D-542)**, with two published types added to §8
- [x] **K-4a.2 implemented test-first** on branch `organisation/pbdigit445-k4a2` (base `7362e9470`): `MembersOfScopeAsAt` and its published types, the INV-K inventory test, the S4 contract, the PostgreSQL end-to-end test; guide 14 part 2; evidence `docs/publicdigit/organisation/evidence/2026-12-09-pbdigit445-k4a2/`
- [x] K-4a.2 review ACCEPT WITH CONDITIONS; fix-up K-4a.2b; **K-4a.2 ACCEPTED for development and test (D-543); not merged**
- [x] K-4a.2 merged locally into `election-flow-updated` (D-544, fast-forward to `02c7ae6a4`)
- [x] **K-4a.3: GO (D-545); close-out done** (the five-context regression: no new failures beyond the known pre-existing set; guide 14 part 3; evidence `docs/publicdigit/organisation/evidence/2026-12-09-pbdigit445-k4a3/`)
- [x] the close-out review ACCEPT WITH CONDITIONS; wording fixed; **PBDIGIT-445 CLOSED for development and test (D-546)**

## 12. Next actions
1. ~~The Principal: the GO for M-1~~ (D-537, D-538); ~~K-4a.1~~ (D-539, D-540, D-541); ~~K-4a.2~~ (D-542, D-543). ~~the K-4a.2 merge~~ (D-544). ~~K-4a.3~~ (D-545). ~~the close-out~~ (D-546: PBDIGIT-445 closed). **Next:** S-7 Newsletter R1 — its own plan and GO. (§12 refreshed in K-4a.2b, K42R-9.)

## 13. Traceability
D-533, D-534, D-535; D-491; D-490; D-354; D-210, D-215 (M-TDD-01 rev 4; the blueprint); D-161, D-168; D-103; D-114, D-344; D-367 (K-7, not K-4); D-368; D-384, D-390, D-442; D-495; D-75, D-392 (10); EKS-127. The MEM-12 plan Rev 2.4. Reviews `5919b880f`, `65fb0abdc`.

## 14. Open items carried, not decided here
- The general case "τ ≠ now" for the consumer's choice of τ (S-7).
- K-7's F6 vocabulary (K-4a passes raw intervals).
- PBDIGIT-398's per-symbol guard replacing Q-A.

## 15. Rev 1 review findings: disposition (from Rev 2; still valid)
P445-1 → Q-A, §8 · P445-2 → Q-B · P445-3 → §2 implementers, §7, §8 · P445-4 → Q-3 · P445-5 → §5 INV-K · P445-6 → Q-7 withdrawn · P445-7 → §5 step 5, Q-C · P445-8 → §5 step 4, step 6 · P445-9 → §2 · P445-10 → Q-A · P445-11 → §5 placement · P445-12 → §5 contract · P445-13 → §5 steps 6–8 · P445-14 → §5 step 3 · P445-15 → §14 · P445-16 → §2 · P445-17 → §8, §11 · P445-18 → §7 K-4a.2 (pinned τ) · P445-19 → Q-2.

## 16. Rev 2 short-check findings: disposition
| Finding | Answered in |
|---|---|
| New 1 (MAJOR): Q-C contradicts M-TDD-01 | §2 (quotes :49, :147, :149, :205); §5 step 5; Q-C; §7 (pinned τ) |
| New 2 (MAJOR): the §8 list incomplete | §2 (all 7 implementers by grep, incl. `ImportRowExecutorTest`, which the check missed); §8 (contract, pin test, index, records) |
| New 3: the refusal mapping | §5 steps 6–7 (C2's three refusals; the calendar refusals; what propagates) |
| New 4: placement | §5 "Audience" area per the Calendar precedent |
| New 5: INV-K detection rules | §5 (i)–(vii), with the "names the table" rule |
| New 6: §14 missing | §14 added |
| P445-4: fully qualified names | Q-3 |
| P445-5: preservation | §5 (iv)–(vii) |
| P445-8: which `closedThrough` | §5 step 6 (the smallest across chunks) |
| P445-16: file paths for citations | §2 (M-TDD-01 and blueprint paths) |
| Matter 2: Q-A falls short of MEM-12 :198 | Q-A options (a)/(b) |
| Matter 3: Q-3 Domain types | Q-3 |
