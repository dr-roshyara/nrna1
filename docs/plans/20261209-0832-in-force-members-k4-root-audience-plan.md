# In-force members: Organisation's K-4 root audience, plus MEM-12 M-1 (EP-01 plan, Rev 1)

- **Status:** **DRAFT, awaiting independent review, then the Principal's approval.** No implementation is authorised.
- **Authority:** D-533 (GO to plan; planning only).
- **Owner:** Session A.
- **Story:** PBDIGIT-445 (proposed; created only on approval).

Engineering briefing: skipped — EKS-85 suspended for Session A (EKS-127 / G-3 decision record §12)

## 1. Objective (business)
The organisation needs to be able to say **who its members are at a stated moment, and in what standing**. This is the single, authoritative audience source for:
- **Newsletter R1:** only members in force and not suspended receive it (D-161);
- **the root Forum:** members in force and not suspended may post; lapsed and suspended members may still read (D-161).

The capability is acceptance criterion **A-9** of the first working journey: "Membership results and standing can be observed through an authorised read side (no second Membership authority)". It is delivered as **MEM-12 + K-4** (D-491).
- **MEM-12:** Membership's authoritative standing read. Its plan is **already approved** (`docs/plans/20261203-1320-mem12-membership-standing-read-tactical-plan.md` Rev 2.4, D-491). Its slice M-1 is tests only, and was waiting for S-5, which is now complete (D-531, D-532).
- **K-4:** Organisation's consumer-facing composition. **No plan, story, code or master-plan slice row exists.** This plan supplies it, in its **interim root-only form** (D-354).

**In plain terms:** this stage produces "the list of the organisation's members, with their standing, as of a given moment". Newsletter and Forum later read only this list, and apply the participation rule (K-7) to it.

## 2. Background (verified; canonical discovery 2026-12-09)
Citations are to the discovery report (Session A's subagent, read-only). Session A checked the code facts.

**What is decided:**
- **K-4's shape:** M-TDD-01 rev 4 (accepted by D-210) defines `MembersOfScopeAsAt(unit, τ)` and `BelongingWithAncestorsAsAt(person, τ)`. Per person they return belonging (from coverage) plus the `inForce` and `suspended` intervals at the same τ. **Organisation decides no right itself; the consumer filters with K-7** (M-TDD-01 :168).
- **No date parameter:** the blueprint :142 and D-215 add none to K-4.
- **A refusal means no send, never "not a member"** (blueprint :185; spec K-5).
- **The root audience before S4:** D-354 (DR:2247) says Newsletter R1 needs "a small Organisation capability before S4: … the interim 'all members belong to the root unit' audience answer". Its contract is an open tactical item, which this plan closes.
- **Root default:** D-114 and D-344 decide that every member belongs to the root unit until a placement act. `RootUnitIdentity::rootUnitId` exists (a derived id; no storage).
- **Ownership and direction:**
  - Membership owns standing (D-103).
  - Organisation reads Membership **only through C2** and composes K-4.
  - Communication and Deliberation read **K-4 and K-7 only, never Membership** (D-210; CR-02:37).
  - Organisation owns **INV-K**, the completeness of the member key set, for both establishing and preserving it (D-490).
- **Contacts are not in K-4:** they come per person from Organisation's person records (T-4, D-354, D-101).

**What exists in code:**
- **C2 `CoverageKnownAt`** (Membership) answers **by membership ids or by person refs only**: at most 1,000 keys per call, at one τ, complete or refused. Each item carries coverage, in-force and suspended intervals.
- **No listing exists anywhere.** Membership's `MemberRepositoryPort` has only `load` and `findByHolder`. Organisation's `PersonRecordRepository` has `find…` methods, including a single `findByReference`, but no "every record that carries R" method.
- **K-7 `ParticipationRuleAsAt::forOrganisation(TenantId, Day)`** exists (Governance; accepted for development and test, D-368). It returns a rule ("in force and not suspended" for newsletters and posting; "belonging" for reading) and has no consumer yet. Its F5, F6 and `published-language.json` gaps must be closed **before its first consumer, which is S-7, not K-4.**
- **Units, hierarchy, belonging and placement** (Organisation S4, PBDIGIT-403) do not exist.

**Membership-creating paths today** (the INV-K inventory):
- S-5's attested recording, which obtains R through S-3 **before** recording, so every member it creates has an Organisation person record carrying R;
- `AdmitMemberHandler`, which has **no caller**.

**Members with no recorded term are lapsed** (D-390). S-2b, which could make them in force, is deferred (D-442 Q-N3). The synthetic pilot's register states terms, so its audience is not empty.

## 3. Scope
**In scope:**
- **Slice M-1** (MEM-12, unchanged from its approved plan): tests only. It runs under this story because its own plan requires "a new story; its own go".
- **Slice K-4a, the interim root audience:**
  - `MembersOfScopeAsAt(rootUnit, τ)` for the root unit only;
  - the keys: every Organisation person record carrying R (option (a), §6 Q-1);
  - one C2 adapter (the single path allowed to name `CoverageKnownAt` in Organisation);
  - the INV-K proof;
  - a tripwire that no other Organisation file names C2;
  - `CoverageKnownAt`'s listing in `published-language.json`, if Q-3 = (a).

**Not in scope:**
- units, hierarchy, placement and `BelongingWithAncestorsAsAt` (S4 / PBDIGIT-403, and the Forum);
- any K-7 change, and the K-7 consumer (S-7);
- contacts (T-4);
- Newsletter and Forum;
- S-2b;
- PBDIGIT-398's full guard;
- PBDIGIT-444;
- any Membership production change;
- any new C2 query.

## 4. Strategic DDD: the five answers
| Question | Answer |
|---|---|
| Which context owns the capability? | **Membership** owns standing (D-103). **Organisation** owns K-4's composition and INV-K (D-210, D-490) |
| Is another context affected? | Communication and Deliberation will consume K-4 (later stages). Governance's K-7 is consumed by them, not by K-4 |
| Published Language? | **Yes:** C2's existing types consumed through one adapter; K-4's answer becomes Organisation's published language for its consumers (listed with K-4a, Q-3) |
| Does ownership change? | **No** |
| Does the context map change? | **No.** The Organisation → Membership (C2) edge already exists in the accepted map (D-210) |

## 5. Risk tier (EKS-77)
`npm run engineering-path:classify` (2026-12-09) on K-4a's intended paths gave **Risk tier: R2 (EP-01 plan required)**:
- **R2:**
  - `app/Contexts/Organisation/Application/Standing/MembersOfScopeAsAt.php` (new);
  - `…/Application/Standing/Ports/MembershipCoveragePort.php` (new);
  - `…/Application/People/Ports/PersonRecordRepository.php` (edit: a method listing records that carry R).
- **R1:**
  - `…/Infrastructure/Standing/MembershipCoverageAdapter.php` (new);
  - `…/Infrastructure/People/PostgresPersonRecordRepository.php` (edit);
  - `…/Infrastructure/OrganisationServiceProvider.php` (edit).

M-1's paths are R0 (its approved plan §12). **Not R3:** no human-approval tier is printed. Session A reclassifies if the paths change.

## 6. Decisions for the Principal (options, recommendation; none decided here)
| # | Question | Options | Recommendation |
|---|---|---|---|
| **Q-1** (PQ-2, MEM-12 §7) | Where does K-4 get the complete set of member keys? | **(a)** Organisation person records carrying R. Complete only if INV-K holds, so K-4a proves INV-K with an inventory test over all membership-creating paths. **(b)** A Change Request to C2 for an enumeration | **(a).** The only creating path (S-5) obtains R before recording, and `AdmitMemberHandler` has no caller. A test pins that inventory, so a new creating path fails it. (b) changes Membership's contract (a CR, D-25) for no current need |
| **Q-2** | Is K-4a the interim root-only capability of D-354, or S4-f inside PBDIGIT-403 (blocked by S4-e)? | **(a)** interim root-only now (a new story, PBDIGIT-445, and a master-plan row "K-4a"); **(b)** wait for S4 | **(a).** D-354 asks for exactly this before S4. (b) blocks Newsletter R1 behind units and hierarchy, which are outside the minimum |
| **Q-3** | When is `CoverageKnownAt` listed in `published-language.json` (MEM-12 left it to K-4)? | **(a)** in K-4a, with K-4's own answer types; **(b)** later | **(a):** the first cross-context consumer is K-4a |
| **Q-4** | The guard: the single adapter path allowed to name C2 in Organisation (D-490's pointer) | **(a)** a narrow tripwire test in K-4a (only `MembershipCoverageAdapter.php` names `CoverageKnownAt` or other Membership types in Organisation), with the full guard left to PBDIGIT-398; **(b)** build PBDIGIT-398's guard first | **(a):** smallest, and it doesn't pre-empt PBDIGIT-398's design |
| **Q-5** | Build both K-4 queries now? | **(a)** `MembersOfScopeAsAt` only; `BelongingWithAncestorsAsAt` comes with the Forum; **(b)** both | **(a):** Newsletter R1 needs only the audience |
| **Q-6** | Order of M-1 and K-4a | **(a)** M-1 first (tests only), then K-4a; **(b)** in parallel | **(a):** K-4a consumes what M-1 evidences |
| **Q-7** | The date `d` inside C2 when τ is not "now". The blueprint says the organisation-local date of τ; the MEM-12 plan says S-6e's "today". They agree only when τ is "now" | **(a)** K-4a passes τ to C2 unchanged and documents that it serves "now" only (Newsletter R1 sends now; D-367 accepts "as known now"); the general case is recorded open; **(b)** resolve the semantics first | **(a)**, with the tension recorded, not silently chosen |
| **Q-8** | What K-4 returns | **(a)** every **covered** member with their coverage, in-force and suspended intervals, as decided (lapsed members still read the Forum); **(b)** in-force only | **(a).** It is the decided shape. "In-force members" is the consumer's filter (K-7), not K-4's |

## 7. Design (only if Q-1, Q-2, Q-5 = (a))
**`MembersOfScopeAsAt` (Application; pure orchestration; the input and output are DTOs):**
- **Input:** `(TenantId organisation, UnitId unit, Instant τ)`. `unit` must equal `RootUnitIdentity::rootUnitId(organisation)`; any other unit is **refused** (`unit-not-supported`), never "no members".
- **Keys:** `PersonRecordRepository::referencesCarried(organisation)`, a new read listing every person record's R. Records without R are excluded and **counted**: a record without R cannot be a member under INV-K, and a non-zero count is reported, not hidden.
- **Standing:** `MembershipCoveragePort::byPersonRefs(organisation, refs, τ)`, in chunks of ≤ 1,000. If any chunk is refused, the **whole answer is refused**: no partial audience (blueprint :185).
- **Output:** `RootMembersAnswer`, either **complete** (per person: R and the coverage, in-force and suspended intervals as C2 states them) or **refused** (a reason). No right is decided here.
- **Adapter:** `MembershipCoverageAdapter` maps C2's types to Organisation's own (no Membership type crosses into Application) and translates Organisation `Instant` (µs) to Membership's `Instant`. **The unit of the translation must be verified at RED**; discovery left it unverified.

**INV-K proof:** an architecture/inventory test. The only callers of Membership's membership-creating commands are S-5's recorder adapter (attested, R first) and none for `AdmitMemberHandler`. A new caller fails the test until INV-K is re-established for it.

## 8. Slices (each test-first; each needs its own GO; each stops for review)
| Slice | Content | Tier |
|---|---|---|
| **M-1** | MEM-12's approved tests-only slice (its plan §9, §11), under PBDIGIT-445 | R0 |
| **K-4a.1** | the port, the adapter (+ the Instant translation pinned), `referencesCarried`, and the tripwire (Q-4) | R2 |
| **K-4a.2** | `MembersOfScopeAsAt` for root: chunking, refusal-not-empty, the INV-K inventory test; the PostgreSQL end to end over the S-5 synthetic import (Ada in force; Bea lapsed; termless covered-not-in-force) | R2 |
| **K-4a.3** | the published-language listing (Q-3), guide, evidence, regression, close-out | R1/R2 |

## 9. Task checklist
- [ ] Independent review of this plan (mandatory; EKS-127 D3)
- [ ] The Principal: Q-1 … Q-8 and approval
- [ ] PBDIGIT-445 created; a master-plan row "K-4a" added
- [ ] M-1 → K-4a.1 → K-4a.2 → K-4a.3, each with its own GO

## 10. Stop conditions
- Any slice needs a Membership production change, or a new C2 query: stop (a CR).
- The INV-K inventory finds a membership-creating path without R first: stop; return to the Principal (Q-1).
- A termless row tests as in force: stop (D-390; MEM-12 S-2).
- Any design needs Communication or Deliberation → Membership: stop (D-210).
- The Instant translation cannot be made exact: stop.

## 11. Risks
- **R-1:** INV-K holds only for today's creating paths; a future admission journey (PBDIGIT-402) must re-establish it. The inventory test makes that visible.
- **R-2:** listing person records is O(n) per call. Acceptable for the pilot; a scale bound is not decided.
- **R-3:** the D-354 vs S4 sequencing tension in the backlog (PBDIGIT-403 S4-f, TODO ORG-06, DEVELOPMENT-STATUS:270). Q-2 resolves it, and the records are updated on approval.
- **R-4:** K-7's F5, F6 and published-language gaps block S-7, not K-4a. They are noted for S-7's plan.
- **R-5:** the D-442 sequence omits K-4; Q-2 (a) records K-4a between MEM-12 and S-7.

## 12. Next actions
1. Session A commissions an **independent review** of this plan.
2. The Principal decides Q-1 … Q-8, and approves or returns the plan.

## 13. Traceability
D-533 (GO); D-491 (A-9 = MEM-12 + K-4); D-490 (INV-K); D-354 (the interim root audience); D-210, D-215 (M-TDD-01 rev 4, the blueprint); D-161, D-168 (rights); D-103; D-114, D-344 (root default); D-367 (Newsletter's τ); D-384, D-390, D-442; EKS-127 (briefing suspended). The MEM-12 plan Rev 2.4. The discovery report (Session A scratch, 2026-12-09; not durable).
