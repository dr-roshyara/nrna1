# Reference Geography: production readiness, prerequisites P-1 … P-5 (2026-11-16)

| | |
|---|---|
| **Commission** | Principal directive of 2026-11-16, "Geography Production Readiness: Prerequisite Analysis and Next-Step Preparation" |
| **Author** | Claude (Session A). **Analysis and preparation only. Decides nothing, implements nothing, sends nothing.** |
| **Builds on** | the consolidation `2026-11-16-reference-geography-strategic-and-tactical-consolidation.md` §7 (where P-1 … P-5 were first listed). **No redesign.** |
| **Code state** | `election-flow-updated` at `2ad1a911f` (includes two Session B frontend fixes, PBDIGIT-355, not touched) |
| **Tests run for this assessment** | `tests/Unit/Contexts/ReferenceGeography`: **OK, 315 tests**; `tests/Feature/Contexts/ReferenceGeography/ProductionWiringTest.php`: **OK, 3 tests** (1 PHPUnit deprecation notice, pre-existing) |

## 1. In plain language

**Geography is built and tested for development.** For production it lacks three things. Each is outside the code and needs you:
1. **who may appoint the stewards** who publish geography (P-1);
2. **a technical lock on production database changes**, so no schema change runs without your recorded approval (P-2; Membership needs the same lock);
3. **the right to use the source data** (P-3).

**P-4 is not a blocker for publishing.** It is a rule the *first system that consumes* Geography's updates must prove. **P-5** is that first consumer (Organisation), in a later release.

## 2. Status table: five statuses kept apart

| | Accepted design | Implemented | Tested | Accepted by the Principal | Production-authorised |
|---|---|---|---|---|---|
| **P-1** Platform Owner authority | **no** (D-84 says the platform owner appoints stewards; *who* is not decided) | the **port and a fail-closed adapter** only | yes: the refusal (production wiring, roster services) | the fail-closed boundary yes (G-3 condition) | **no** |
| **P-2** migration-approval control | **no design** | **no** (migrations only *say* "not in production before the control"; nothing enforces it) | no | the *requirement* yes (G-4 condition) | **no** |
| **P-3** source permissions | the evidence rules yes (D-82, D-86, D-87, D-227, D-229, D-232); the importer yes (G-8) | importer yes; **data no** | importer on synthetic data only | sources **not** accepted | **no** |
| **P-4** C3: first consumer's checkpoint | the obligation yes (G-6c condition C3; feed contract docblock) | **no consumer exists** (verified: nothing outside ReferenceGeography calls `publicationsSince`) | no | — | **no** |
| **P-5** Organisation integration | the contract **[DEF]**: coverage references, K-9 `resolve(ref, p)` (strategic baseline, M-TDD-01 §5/§9) | no | no | deferred (D-147) | **no** |

## 3. The prerequisites

### P-1. Platform Owner authority

- **Required authority** (D-84, D-84a, D-88, D-89):
  - appoint and end Geography steward appointments;
  - appoint a matter reviewer for one matter;
  - never decide a matter.
- **Enforcement today:**
  - `Application\Ports\PlatformOwnerAuthority::isPlatformOwner(PersonReference)`;
  - checked in `StewardRosterService` (throws `PlatformOwnerRequired`);
  - production binding `Infrastructure\UnestablishedPlatformOwnerAuthority`, which **returns false for everyone** (provider line 48).
- **Proof:**
  - `ProductionWiringTest::test_the_actor_is_the_signed_in_persons_own_reference_and_the_platform_owner_boundary_is_closed`;
  - `RosterServicesTest`.
- **What is missing:**
  - a decision on **who** the Platform Owner is and **how that is recorded**;
  - then an adapter in **Platform** (not Geography) that answers the port.
- **Hexagonal fit:** the port already exists. **Only the adapter changes**, and Geography's domain and application code stay as they are.
- **Options for the Principal** (decision paper PBDIGIT-360):
  - **A. Configured person (simplest).** The Human Arb Chief's Identity person reference is set in deployment configuration.
    - No audit trail of appointment.
    - Changing it is a deployment act.
  - **B. A Platform appointment record (recommended).** A small append-only Platform record says who is Platform Owner from when, by what act and on what evidence. At most one at a time. The first record is made by a one-time bootstrap command run by the administrator.
    - Audited and reproducible, like everything else D-84 governs.
    - Needs a central migration, so it **depends on P-2**.
  - **C. Reuse a legacy Spatie role.** **Not recommended:** a global role is not person-evidenced, and the legacy permission tables are outside the new model.

### P-2. Enforced migration-approval control

- **Which migrations:** every migration on a persistent (non-test) database:
  - central: `refgeo_*` and the Platform tables;
  - organisation databases: provisioning and, later, rollouts.
  - **Today 13 migration files name the migration-approval control as their release gate.** Among them are later Reference Geography migrations and the Membership migrations 340000 … 370000.
  - **Others carry differently worded release gates.** For example `2026_11_13_130000_create_refgeo_revisions.php` says "runs only on test databases until the Principal approves its rollout".
  - **The control must cover all of them.**
- **Existing mechanism:** **none.** Searched: `app/`, `config/`, `scripts/`, `.github/workflows/` (CI runs tests; no deploy or migrate gate), migration event listeners. PBDIGIT-352 (`SchemaState::Migrating`) is a related routing state, **not** an approval control.
- **Where it belongs:** **Platform / operations infrastructure**, not Geography or Membership. One control serves every context, so it is **reusable by Membership by construction**.
- **Approval evidence it should require:** for each migration, its file name, the SHA-256 of its content, and an approval reference (who approved, when, which decision or story).
- **Options for the Principal** (decision paper PBDIGIT-359):
  - **A. Approval manifest plus a fail-closed migrate guard (recommended).**
    - An approval manifest is committed in the repository.
    - A guard refuses, in a production environment, to run any pending migration that is **not listed** or whose **content differs** from the approved checksum.
    - The guard covers both the central `migrate` and the organisation provisioning path.
    - **Testable:** an unlisted migration is refused; an altered one is refused; a listed one runs; non-production environments are unaffected; the organisation path is covered.
  - **B. Deployment-pipeline gate only.** The CI or deploy job checks the manifest. Weaker: a manual `php artisan migrate` on the server bypasses it.
  - **C. Procedural approval (written sign-off).** **Does not meet the G-4 condition** ("technically enforced").
- **Fails closed today?** **Only by convention** (comments in migrations). Nothing technical stops a production `migrate`. This is the most important gap across Geography *and* Membership.

### P-3. Source-data permissions: the package exists; this is its review state

**The package is already prepared (2026-11-14) and is reused, not duplicated:**
- inventory: `docs/publicdigit/reference-geography/evidence/2026-11-14-pbdigit346-g8/proposed-sources/SOURCES.md`;
- requests: `docs/publicdigit/reference-geography/evidence/2026-11-14-pbdigit346-g8-source-route/` (`request-unsd-m49.md`, `request-iso-3166.md`, `request-nepal-documents.md`).

| # | Source | Data needed | Terms found | What the platform may do now | Principal action |
|---|---|---|---|---|---|
| S-1 | **Unicode CLDR 47** | country, area and region display names, de / en / ne (D-87, D-231, D-232 D2) | **Unicode License V3**: commercial use and redistribution allowed with the notice kept | extract is ready (`cldr47-territory-names.csv`, SHA-256 recorded); may be **prepared as draft revisions** on a test database | **accept CLDR 47 as a source** (decision) |
| S-2 | **UN M49** | the five regions; country-to-region assignment (D-85, D-86 (5)) | UN website terms: personal, **non-commercial**, no derivative works; UN copyright page: written permission needed | **nothing stored, nothing used** | **send `request-unsd-m49.md`** (or decide another route); **decide** whether region assignment may wait |
| S-3 | **ISO 3166-1** | the list of country / area entries and codes (D-86 (3)) | **unknown** (iso.org refuses automated access) | nothing | **read ISO's terms in a browser**, send `request-iso-3166.md`, or **decide to license** ISO's data product |
| S-4 | **Nepal** (Constitution Sch. 4; MoFAGA local levels) | provinces, districts, 753 local levels, official names (D-232 D3) | official government publications; sites unreachable from this environment | nothing | **download and supply** the documents (`request-nepal-documents.md`) with URL and date |

**Additional point, not in the 2026-11-14 package:** the platform's existing elections use **German regions** (Bayern, Baden, NRW …, legacy `region` field). D-232 names only Nepal for sub-country units. **Germany's Länder are not in the initial dataset.** Adding them would need a competent German source (e.g. the federal statistical office's municipality directory) and its terms: **a Principal decision on customer need.** Nothing in this assessment adds them.

- **Consequences of proceeding without permission:**
  - **legal:** storing or deriving M49 data against the UN terms, or ISO data with unknown terms;
  - **evidential:** D-229 requires competent, citable instruments. Data from secondary copies (Wikipedia, mirrors) would not be competent evidence and would have to be withdrawn later by correction revisions (D-228).
- **Provenance recording:** already designed (guide 33). Each file goes into a dataset directory with its URL, authority, publication, retrieval date, SHA-256 and **reuse terms**. **Permission evidence (a reply letter, a licence) is stored next to the file and cited in the revision's basis.**

### P-4. C3: the first consumer's checkpoint

- **C3 requires** (G-6c acceptance; `GeographyReadModel::publicationsSince` docblock; guide 23):
  - the consumer stores **its last processed position in the same transaction** as the effect it caused;
  - its effects are **review signals only** (never moving members or changing belonging).
- **Delivery:** pull, gap-free immutable positions.
  - **Duplicates are harmless:** a re-read from the stored position repeats nothing that was committed.
  - **Failure:** roll back both the effect and the position; retry from the stored position.
- **First real consumer:** **Organisation**, raising `CoverageReviewNeeded` (strategic baseline line 138) in each organisation's **own** database. Its checkpoint therefore lives per organisation, next to its signals, so the atomicity can hold. **Not Membership:** release-1 Membership does not use Geography (D-147). **The M1 explorer is a reader of the read model, not a feed consumer;** C3 does not apply to it.
- **Missing:**
  - the consumer;
  - its tests: crash between effect and checkpoint; replay from a stored position; a page boundary; a merge entry.

  **C3 cannot be closed before P-5.**

### P-5. Organisation integration (later release, recorded only)

- **References Organisation may keep:** a **coverage reference** `(ReferenceUnitId as relied on, knownAtPosition, valid period, basis)`, immutable (strategic baseline line 133).
- **Version preserved by:** `knownAtPosition`. Any earlier answer is reproducible with `resolve(ref, p)` at that position (K-9).
- **No silent rewrite:** a later Geography publication raises `CoverageReviewNeeded` (P-4), and a person decides. The coverage reference is never changed by the map.
- **Organisation needs:**
  - its unit model with coverage (Organisation S4 and later);
  - area allocation rules (§51), deferred by D-147;
  - the cutover of the 15 legacy `App\Contexts\Geography` readers.

## 4. Dependencies and the critical path

```mermaid
flowchart LR
  P2[P-2 migration control] --> P1B[P-1 option B record]
  P1[P-1 decision: who] --> P1B
  P2 --> PUB[production publication]
  P1B --> PUB
  P3[P-3 sources] --> PUB
  PUB --> P5[P-5 Organisation consumer]
  P5 --> P4[P-4 C3 proven]
```

- **Production publication needs P-1, P-2 and P-3, all three.** P-4 and P-5 come after it.
- **Parallel:** P-1 (decision), P-2 (design, then build) and P-3 (external requests) are independent and can all start now.
- **Sequential:**
  - P-1 option B's record needs P-2 (it is a production migration);
  - P-4 needs P-5.
- **Critical path: probably P-3** (external replies; time outside our control), **then P-2** (design → approval → TDD build). P-1 is a decision plus a small adapter.

| | Needs the Principal | Session A can prepare without external authority |
|---|---|---|
| P-1 | decide who and how (A / B) | the decision paper (PBDIGIT-360); after approval, the adapter test-first |
| P-2 | approve a design | the design (PBDIGIT-359); after approval, the guard test-first |
| P-3 | send requests, decide on CLDR, M49, ISO, Nepal, Germany | CLDR draft revisions on a test database (only after accepting CLDR) |
| P-4 / P-5 | — (later release) | nothing now |

## 5. Q-G-A: the domain order (corrected)

**Working direction given by the Principal (2026-11-16), recorded as working direction, not as a numbered decision:**

| Order | Domain | Discovery / design | Implementation | Production release depends on |
|---|---|---|---|---|
| 1 | **Reference Geography** | done (D-93, D-226) | done (G-0 … G-8); now P-1 … P-3 | P-1, P-2, P-3 |
| 2 | **Membership** | done (M-TDD-01; S2 plan) | S2-1 … S2-5 done; **S2-6 at the D-249 schema gate** | **P-2**; Governance S3 (authority, push producer); Organisation S4 (calendar, D-239) |
| 3 | **Membership Forum** | not started | after design approval | Membership (members of scope); Governance S3 (moderation authority); Organisation S4 (`MembersOfScopeAsAt`, K-4) |
| 4 | **Newsletter** | not started | after design approval | Membership; Organisation S4 (audience scope); Identity (contact, consent) |

- **Separating the two meanings:**
  - the order above is **what is worked on next**;
  - the last column is **what must exist before release**.
  - **Governance S3 and Organisation S4 are upstream of every production release after Geography,** whatever the work order.
- **Consequence of changing the sequence:** moving Forum or Newsletter ahead of Membership would design them against an unaccepted Membership contract. Moving Governance S3 earlier would unblock more production releases sooner, but delay the four domains named.
- **Formal decision:** the Principal decides whether to record this order in the decision register; **no decision number is created here.**

## 6. Q-G-B: the prerequisite order (recommendation, not decision)

1. **P-3 now** (accepted as the working proposal). The Principal sends the three requests and decides on CLDR. External waiting time starts at once.
2. **P-2 design in parallel** (Session A drafts; the Principal approves). It unblocks **Membership too**, so it has the highest value per unit of work.
3. **P-1 decision in parallel** (PBDIGIT-360). Its implementation follows P-2 if option B.
4. **P-4 / P-5** in the later release with Organisation.

**What the Principal must approve:** the order above, and that Session A drafts the P-2 design next (§7).

## 7. Hexagonal DDD assessment

- **The boundaries hold.** P-1 and P-2 are **Platform** concerns behind Geography's existing port (P-1) or outside every bounded context (P-2). **No Geography domain or application change is needed for any prerequisite.**
- **Genuine gaps:**
  - **P-2** has no design and no code, and is shared with Membership;
  - **P-1** has no decision;
  - **C3 has no consumer.**
- **Risks:**
  - a manual production `migrate` before P-2: **today only comments stop it**;
  - using non-competent copies of source data under time pressure;
  - binding the Platform Owner to a legacy role (option C).

## 8. Next step (requires the Principal)

**The Principal acts on P-3:**
1. send `request-unsd-m49.md` and `request-iso-3166.md`;
2. obtain the Nepal documents;
3. accept or reject CLDR 47 as a source;
4. say whether Germany's Länder are in the initial scope.

**In parallel, authorise Session A to draft the P-2 design (PBDIGIT-359)** for approval before any code.

**Traceability:** PBDIGIT-346 · D-84, D-84a, D-86, D-87, D-147, D-226, D-228, D-229, D-232 · G-3, G-4 and G-6c conditions · PBDIGIT-352 · PBDIGIT-359 · PBDIGIT-360.

## 10. Addendum (later on 2026-11-16): re-verification, no new report

The directive "Geography completion and gap review" asked for the twelve points that §§1–9 of this document and the consolidation (`2026-11-16-reference-geography-strategic-and-tactical-consolidation.md`) already answer from the artefacts. **A third report would duplicate them,** so this addendum records only what changed.

- **Verified:** no commit touches `app/Contexts/ReferenceGeography`, the `refgeo` migrations or the Geography evidence since `c96b6425f`.

| | Before | Now |
|---|---|---|
| **P-1** Platform Owner | open (PBDIGIT-360) | **unchanged: waiting on the Principal's decision** |
| **P-2** migration approval | no mechanism | **IMPLEMENTED and TESTED** (PBDIGIT-359: `1457bbaf3`, `02ad06219`; D-251 … D-256). **Not Principal-accepted; baseline not signed; not production-authorised** |
| **P-3** source permissions | the Principal's actions | **unchanged: nothing sent or received** |
| **P-4** C3 | needs a consumer | unchanged (later release) |
| **P-5** Organisation integration | later release | unchanged |
| M1 explorer (PBDIGIT-355, Session B) | implemented | fixed and audited; **awaiting the Principal's acceptance** |

**Geography's critical path to production is now entirely the Principal's actions:**
1. sign the migration baseline and accept PBDIGIT-359;
2. decide PBDIGIT-360;
3. obtain the P-3 permissions and documents (requests in `docs/publicdigit/reference-geography/evidence/2026-11-14-pbdigit346-g8-source-route/`).

**No Geography code is needed before then.** PBDIGIT-346 stays IN PROGRESS.
