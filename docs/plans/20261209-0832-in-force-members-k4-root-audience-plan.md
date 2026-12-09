# In-force members: Organisation's K-4 root audience, plus MEM-12 M-1 (EP-01 plan, Rev 2)

- **Status:** **DRAFT Rev 2, awaiting an independent short check (D-534), then the Principal's approval.** No implementation is authorised.
- **Authority:** D-533 (GO to plan), D-534 (Rev 2, then a short check).
- **Owner:** Session A.
- **Story:** PBDIGIT-445 (proposed; created only on approval).

Engineering briefing: skipped — EKS-85 suspended for Session A (EKS-127 / G-3 decision record §12)

## 0. Revision history
| Rev | Date | Change |
|---|---|---|
| 1 | 2026-12-09 | First draft (`07d063839`). Independent review **REVISE, text only** (`5919b880f`, `docs/publicdigit/architecture/reviews/2026-12-09-pbdigit445-in-force-members-plan-rev1-review.md`) |
| 2 | 2026-12-09 | Answers P445-1 … P445-19 (§15):<br>• the two guard changes are explicit Principal questions;<br>• the full INV-K inventory (creation and preservation);<br>• Q-7 withdrawn; "member of the scope" defined;<br>• the placement in `Application/Published/`; the refusal list; the τ and closing rules; the S4 succession contract;<br>• code facts cited by file:line;<br>• the full path list reclassified; a Progress section |

## 1. Objective (business)
The organisation must be able to say **who its members are at a stated moment, and in what standing**, through one authoritative read. That read is the only audience source for:
- **Newsletter R1:** members in force and not suspended receive it (D-161);
- **the root Forum:** members in force and not suspended may post; lapsed and suspended members may still read (D-161).

This is acceptance criterion **A-9** ("Membership results and standing can be observed through an authorised read side (no second Membership authority)"), delivered as **MEM-12 + K-4** (D-491).
- **MEM-12:** Membership's standing read. Its plan is approved (`docs/plans/20261203-1320-mem12-membership-standing-read-tactical-plan.md` Rev 2.4, D-491). Slice M-1 is tests only, and is now unblocked by S-5 (D-531, D-532).
- **K-4:** Organisation's consumer-facing composition. It has no plan, story or code. This plan supplies its **interim root-only form, which D-354 asks for before S4** (DR:2247: "the interim 'all members belong to the root unit' audience answer").

**In plain terms:** "the organisation's members and their standing, as of a given moment". Newsletter and Forum read only this, and apply the participation rule K-7 to it. **K-4 decides no right.**

## 2. Background: facts with citations
**Decided:**
- **K-4's shape (M-TDD-01 rev 4, accepted by D-210):** `MembersOfScopeAsAt(unit, τ)` and `BelongingWithAncestorsAsAt(person, τ)`. Per person: belonging, plus the `inForce` and `suspended` intervals at the same τ. **The consumer filters with K-7** (M-TDD-01 :168).
- **No date parameter on K-4** (blueprint :142; D-215).
- **A refusal means no send, never "not a member"** (blueprint :185; spec K-5).
- **Root default:** every member belongs to the root unit until a placement act (D-114, D-344).
- **Direction rules:**
  - Membership owns standing (D-103);
  - Organisation reads Membership only through C2 (D-210);
  - Communication and Deliberation read K-4 and K-7, never Membership (CR-02:37).
- **Organisation owns INV-K**, the completeness of the member key set, for **both establishing and preserving it** (D-490).
- **Contacts are outside K-4** (T-4; D-354; D-101).

**Code (verified):**
- **C2:** `CoverageKnownAt` offers `byMembershipIds` and `byPersonRefs` (`app/Contexts/Membership/Application/Organisational/CoverageKnownAt.php`:42, :52), `MAX_KEYS = 1_000` (:31). The answer is complete or refused (:65–80). It **refuses τ > `closedThrough`** (:27, :76–77).
  - `knownAt` filters facts by `recordedAt` only. **C2 evaluates no consumer date** (:42, :52; `Member.php`:168–173).
  - `byPersonRefs` returns an **empty item** for a ref with no membership (:58).
- **No ledger listing:** `MemberRepositoryPort.php`:28–30 (`load`, `findByHolder`); `PersonRecordRepository.php`:36–51 (`find`, `findByRecordingKey`, `findByImportOrigin`, `findByMemberNumber`, `findByReference`, `save`). Legacy, non-authoritative Membership code lists members (e.g. `MarkOverdueMembers.php`); it is **not a source** (D-103; MEM-12 §5).
- **The Instant unit:** Membership's `Instant` is epoch microseconds (`InstantMicros.php`:10–13; `PostgresLedgerClockReader.php`:18); so is Organisation's (`Organisation/Domain/Calendar/Instant.php`:8–21). **The translation is the identity.**
- **Membership-creating paths:**
  - two code paths: `AdmitMemberHandler.php`:74 (**no caller** in `app/`, `routes/`, `database/`, `scripts/`) and `RecordAttestedMembershipHandler.php`:79 (called only by `MembershipAttestedMembershipRecorder.php`:52);
  - one insert: `PostgresMemberRepository.php`:121.
  - **S-5 obtains R before recording:** `ImportRowExecutor.php`:279–303 (S-3, then R saved via `ReferenceCompletion.php`:57–59), then the recorder at :319.
- **Preservation already in the schema** (`…OrganisationMigrations/2026_11_28_500200_create_organisation_person_records.php`): R unique (:47); no delete, no truncate, R set once (:88–110).
- **Existing guards K-4a must change:**
  - `tests/Architecture/MembershipLedgerIsolationTest.php`:26–46 forbids `Membership\{Domain,Application,Infrastructure}\Organisational` outside an exact-file allowlist. The S-5 recorder entry was added by D-495;
  - `tests/Architecture/OrganisationPersonRecordBoundaryTest.php`:96–104 pins the port's method set (the D-75 / D-392 (10) "no matching mechanism" rule).
- **The A-3 ratchet** rejects any unlisted cross-context import (`ArchitectureRatchet.php`:201). Precedent for listing a Membership Domain value object: `AttestedCitation` (`published-language.json`:19).
- **Placement convention:** Organisation's consumer-facing queries live in `Application/Published/` (`RootUnitIdentity`, `PersonContactQuery`, `OrganisationCalendarQuery`). `RootUnitIdentity::rootUnitId(TenantId): string` (`RootUnitIdentity.php`:22). **No `UnitId` type exists.**
- **K-7:** `ParticipationRuleAsAt::forOrganisation(TenantId, Day)` (`ParticipationRuleAsAt.php`:28) has no consumer. Its F5, F6 and published-language gaps must close **before S-7** (D-368).
- **Members with no recorded term are lapsed** (D-390); S-2b is deferred (D-442 Q-N3).

## 3. Scope
**In scope:**
- **M-1:** MEM-12's approved tests-only slice, under PBDIGIT-445 (its plan requires a new story and its own GO).
- **K-4a, the interim root audience:**
  - `MembersOfScopeAsAt` for the root unit only;
  - the key listing from person records (Q-1);
  - one C2 adapter, under an exact-file allowlist (Q-A);
  - the INV-K creation and preservation inventories;
  - the C2 published-language listing (Q-3);
  - a succession contract test for S4.

**Not in scope:**
- units, placement, `BelongingWithAncestorsAsAt` (S4, PBDIGIT-403, the Forum);
- K-7 changes and K-7's consumer (S-7);
- the choice of τ (S-7; M12R-17);
- contacts (T-4);
- Newsletter, Forum, S-2b;
- PBDIGIT-398's full guard; PBDIGIT-444;
- any Membership production change or new C2 query.

## 4. Strategic DDD
| Question | Answer |
|---|---|
| Owner | **Membership** owns standing (D-103); **Organisation** owns K-4 and INV-K (D-210, D-490) |
| Other contexts | Communication and Deliberation consume K-4 later; K-7 is consumed by them, not by K-4 |
| Published Language | **Yes:** C2's types listed for Organisation's single adapter (Q-3). K-4's own answer types are **not** listed until a consumer imports them (like Organisation's other published queries) |
| Ownership change | **No** |
| Context map change | **No** (Organisation → Membership C2 exists, D-210) |

## 5. Design (if approved)
**`Application/Published/MembersOfScopeAsAt`** (pure orchestration; DTOs in and out):
- **Input:** `(TenantId organisation, string unitId, int τMicros)`.
  - `unitId` must equal `RootUnitIdentity::rootUnitId(organisation)`. Otherwise **refused** (`unit-not-supported`), never "no members".
  - τ comes from the **caller**. K-4a chooses no τ and evaluates no consumer date (§2: C2 has none).
- **Keys:** `PersonRecordRepository::referencesCarried(organisation)`, a new read listing every R (Q-B). Records without R are not members under INV-K. Their count goes to **evidence and logs only, never to the published answer** (P445-14).
- **Standing:** `Ports/MembershipCoveragePort::byPersonRefs(organisation, refs, τ)`.
  - Chunks of ≤ 1,000, **all at the same τ**, with **no enclosing transaction** (the closer throws inside one; `LedgerClockCloser.php`:45–47, :83–90).
  - **Any refused chunk refuses the whole answer.**
- **Member of the scope (Q-8, defined):**
  - a person whose C2 item has **non-empty coverage**, with the coverage, in-force and suspended intervals **exactly as C2 states them**;
  - an empty item (R with no membership, e.g. the founding registrar, or a row S-4 refused) is **not** a member;
  - **no date filter is applied** (the consumer decides with K-7; lapsed members still read, D-161).
  - Whether to filter by "coverage contains the organisation-local date of τ" is Q-C.
- **Answer `MembersOfScopeAnswer`:**
  - **complete:** per member, R and the raw intervals; also `closedThrough`;
  - **refused:** a reason from a closed list:
    - `unit-not-supported`;
    - `boundary-not-closed` (carries `closedThrough`; from C2);
    - `membership-unavailable`;
    - `person-store-unavailable`;
    - `not-the-routed-organisation`.

  **No refusal is ever an empty list.**
- **Routed only:** both stores are read on the same routed organisation connection. The legacy central `org_memberships` (`database/migrations/2026_10_09_100000_…`) is a different store and is **never read** (P445-13).
- **`Infrastructure/Membership/MembershipCoverageAdapter`:** maps C2 to Organisation's own types. No Membership type enters Application. The Instant mapping is the identity, pinned by a test.
- **Vocabulary:** K-4a passes raw intervals and does not pre-empt K-7's F6 (P445-15).

**INV-K evidence (P445-5; MEM-12 :183, :187)** in `tests/Architecture/OrganisationMembershipInventoryTest.php`:
- **Creation:**
  - the callers of `RecordAttestedMembershipHandler` and `AdmitMemberHandler`;
  - the callers of `MemberRepositoryPort::create`;
  - every file naming `org_memberships` in a write, across `app/`, `database/`, `routes/` and `scripts/`.

  Each is pinned to today's exact set; a new one fails the test.
- **Preservation:** the person-record triggers (R unique, no delete, no truncate, R set once) are asserted present.
- **Order ("R first"):** a caller list cannot prove it. It rests on S-5's tests, which are cited.
- **Known limits of the inventory** (the review's Q-1 list): a handler named in a string; ops SQL; a migration that drops or bypasses the triggers; a non-routed binding. These are stated in the guide.

**S4 succession (P445-12):** one contract test, `MembersOfScopeAsAtContract`, which S4-f's implementation must also pass. On approval it is noted in PBDIGIT-403 (precedent D-280, `InterimRootUnitsAsAt`).

## 6. Decisions for the Principal
| # | Question | Recommendation |
|---|---|---|
| **Q-1** (PQ-2) | Keys from Organisation person records carrying R (a), or a Change Request to C2 (b)? | **(a)**, with the §5 INV-K evidence |
| **Q-2** | Confirm K-4a as D-354's interim root audience now, as story PBDIGIT-445, with master-plan row "K-4a" and the S-7 dependency row updated | **Confirm** (D-354 already asks for it; P445-19) |
| **Q-3** | Publish C2 for Organisation's adapter by listing exactly: `CoverageKnownAt`, `CoverageKnownAtAnswer`, `CoverageKnownAtItem`, `CoverageInterval`, `CoverageKnownAtRefusal`, `Domain\Organisational\PersonRef`, `Domain\Organisational\Instant` | **Approve.** It is the only viable route under A-3; precedent `AttestedCitation`. D-490 is worded more narrowly, so this needs your explicit approval |
| **Q-A** (new) | An exact-file allowlist entry in `MembershipLedgerIsolationTest` for `app/Contexts/Organisation/Infrastructure/Membership/MembershipCoverageAdapter.php` (the D-495 pattern; replaced later by PBDIGIT-398) | **Approve.** It replaces Rev 1's Q-4, so there is no new tripwire |
| **Q-B** (new) | Decide that a **listing of R** (`referencesCarried`) is **not a matching mechanism** under D-75 / D-392 (10), and extend the pinned method list in `OrganisationPersonRecordBoundaryTest` | **Approve.** It finds no person by name or contact; the test's name/contact/email regex still applies |
| **Q-C** (new) | Does K-4a filter scope membership by a date? | **No:** return every covered member with the raw intervals. If a filter is ever wanted, it uses the organisation-local date of τ (`OrganisationCalendarQuery::localDateAt`, :40; A-03), never S-6e's "today" |
| **Q-5** | `MembersOfScopeAsAt` only now (`BelongingWithAncestorsAsAt` with the Forum) | **Yes** |
| **Q-6** | M-1 first, then K-4a | **Yes** (parallel would also be safe) |
| **Q-8** | Return every covered member, as defined in §5 | **Yes** |
| ~~Q-4~~ | withdrawn: replaced by Q-A (P445-10) | — |
| ~~Q-7~~ | withdrawn: false premise (P445-6). C2 evaluates no date; τ is S-7's | — |

## 7. Slices (each test-first; each needs its own GO; each stops for review)
| Slice | Content | Tier |
|---|---|---|
| **M-1** | MEM-12's approved tests (its plan §9, §11) | R0 |
| **K-4a.1** | the port; the adapter (identity Instant pinned); `referencesCarried` in the port, the Postgres repository, the routed repository and the double; the two guard edits (Q-A, Q-B); the C2 listing (Q-3) | R2 |
| **K-4a.2** | `MembersOfScopeAsAt`: the root check, chunking at one τ, every refusal, no empty-on-refusal; the INV-K inventory test; the succession contract test; PostgreSQL end to end over the S-5 synthetic import, **asserting intervals, never "in force today"** (Ada's term ends 2027-01-14; P445-18) | R2 |
| **K-4a.3** | guide 14, evidence, the five-context regression, close-out | R1/R2 |

## 8. Risk tier (EKS-77; reclassified 2026-12-09 on the full path list)
`npm run engineering-path:classify` gave **Risk tier: R2 (EP-01 plan required)**:
- **R2:**
  - `app/Contexts/Organisation/Application/Published/MembersOfScopeAsAt.php`;
  - `…/Published/MembersOfScopeAnswer.php`;
  - `…/Published/Ports/MembershipCoveragePort.php`;
  - `…/Application/People/Ports/PersonRecordRepository.php`;
  - `tests/Architecture/MembershipLedgerIsolationTest.php`;
  - `tests/Architecture/OrganisationPersonRecordBoundaryTest.php`;
  - `tests/Architecture/OrganisationMembershipInventoryTest.php`;
  - `tests/Architecture/baselines/published-language.json`.
- **R1:**
  - `app/Contexts/Organisation/Infrastructure/Membership/MembershipCoverageAdapter.php`;
  - `…/Infrastructure/People/PostgresPersonRecordRepository.php`;
  - `…/Infrastructure/People/RoutedPersonRecordRepository.php`;
  - `…/Infrastructure/OrganisationServiceProvider.php`.
- **R0:**
  - `tests/Unit/Contexts/Organisation/Published/MembersOfScopeAsAtTest.php`;
  - `tests/Feature/Contexts/Organisation/Published/MembersOfScopeAsAtPostgresTest.php`;
  - `tests/Unit/Contexts/Organisation/People/Application/Doubles/InMemoryPersonRecordRepository.php`;
  - `developer_guide/organisation/14_k4a_root_members_of_scope.md`.
- **M-1:** R0 (its plan §12). **No R3.**

## 9. Stop conditions
- A slice needs a Membership production change or a new C2 query: stop (a CR).
- The INV-K inventory finds an unexpected creating path, or a write to `org_memberships`: stop; Q-1 is re-opened.
- A termless row tests as in force: stop (D-390; MEM-12 S-2).
- A design needs Communication or Deliberation → Membership: stop (D-210).
- Any guard edit beyond the exact Q-A and Q-B changes: stop.
- Any file outside §8's list is needed: stop; reclassify; return to the Principal.

## 10. Risks
- **R-1:** INV-K holds for today's creating paths only. A future admission journey (PBDIGIT-402) must re-establish it; the inventory test makes that visible.
- **R-2:** the listing is O(n) per call. Acceptable for the pilot; the scale is not decided.
- **R-3:** the backlog places K-4 in S4 (PBDIGIT-403 S4-f; TODO ORG-06; DEVELOPMENT-STATUS:270). Q-2's confirmation updates them.
- **R-4:** K-7's F5, F6 and listing gaps block S-7, not K-4a.
- **R-5:** the D-442 sequence and the first-journey S-7 row omit K-4; updated on approval.
- **R-6:** the exact-file allowlist (Q-A) is coarser than a per-symbol rule (as D-495); PBDIGIT-398 replaces it.

## 11. Task checklist and Progress
- [x] D-533 (GO to plan); discovery; Rev 1 (`07d063839`)
- [x] Independent review of Rev 1: REVISE (`5919b880f`); D-534
- [x] Rev 2 (this)
- [ ] Independent short check of Rev 2
- [ ] The Principal: Q-1, Q-2, Q-3, Q-A, Q-B, Q-C, Q-5, Q-6, Q-8, and approval
- [ ] PBDIGIT-445 created; the master-plan row "K-4a"; the S-7 row and PBDIGIT-403 note updated
- [ ] M-1 → K-4a.1 → K-4a.2 → K-4a.3, each with its own GO

## 12. Next actions
1. Session A commissions the independent short check of Rev 2.
2. The Principal decides §6 and approves, or returns the plan.

## 13. Traceability
D-533, D-534; D-491; D-490; D-354; D-210, D-215; D-161, D-168; D-103; D-114, D-344; D-367 (K-7, not K-4; P445-6); D-368; D-384, D-390, D-442; D-495 (the allowlist pattern); D-75, D-392 (10); EKS-127. The MEM-12 plan Rev 2.4. The Rev 1 review `5919b880f`.

## 15. Rev 1 review findings: disposition
| Finding | Where answered |
|---|---|
| P445-1 | §2 guards; Q-A; §8 |
| P445-2 | §2 guards; Q-B; §8 |
| P445-3 | §7 K-4a.1; §8 |
| P445-4 | Q-3 (the exact list) |
| P445-5 | §5 INV-K evidence |
| P445-6 | Q-7 withdrawn; §5 (τ from the caller) |
| P445-7 | §5 "member of the scope"; Q-C |
| P445-8 | §5 (one τ, no transaction, `boundary-not-closed` with `closedThrough`) |
| P445-9 | §2 (the identity); the stop condition dropped |
| P445-10 | Q-4 withdrawn → Q-A |
| P445-11 | §5 `Application/Published/`; the unit as the D-280 string |
| P445-12 | §5 the succession contract |
| P445-13 | §5 refusals; routed only |
| P445-14 | §5 (evidence and logs only) |
| P445-15 | §5 vocabulary |
| P445-16 | §2 file:line citations |
| P445-17 | §8 reclassified; §11 Progress |
| P445-18 | §7 K-4a.2 (intervals, not "today") |
| P445-19 | Q-2 as a confirmation; R-5 |
