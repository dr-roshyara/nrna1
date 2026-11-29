# GB-5 / MEM-12 B0: the evidence that C2 reports attested memberships correctly (EP-01 plan)

| | |
|---|---|
| **Status** | **APPROVED, EP-01 plan, Rev 3** — the Principal approved Rev 3 with B-1 and B-2 on 2026-11-29 (EKS-108 commit `2a538ea57`), **recorded as D-450**. **Story: PBDIGIT-429** (`docs/publicdigit/backlog/PBDIGIT-429-gb5-mem12-b0-c2-over-attested-memberships-evidence.md`). Implementation is authorised for T-1 … T-7 and the bounded guide change only, **subject to the mandatory pre-test database-isolation gate** (D-450). **Sequencing (§8, §10 F-1): resolved by D-451 (2026-11-29) — B0 may run before S-5**, for PBDIGIT-429 only; D-442's order for the rest is unchanged. *Status updated by Session A, 2026-11-29; scope and conclusions below unchanged.*<br>*Previous status (Rev 3 as committed):* PROPOSED, EP-01 plan, Rev 3 (final for the Principal's act). §9 holds B-1 and B-2 in the form the Principal has directed. They still await the Principal's formal act and are not recorded as decision rows. It writes no code, tests, migrations or decision rows. Implementation is not authorised. |
| **Authorisation** | The Principal, 2026-11-29, in the EKS session (EKS-108): *"authorise GB-5/MEM-12 planning"*. This covers **planning only**. On Rev 1, the Principal endorsed the **B0 direction for refinement** and commissioned this review-and-correction round. Neither act is recorded as a decision row yet. The roadmap and master plan still show GB-5 as NOT AUTHORISED (MP:71), and D-442 (Q-N4) and D-448 (5) list MEM-12 as not authorised. |
| **Baseline** | Branch `election-flow-updated`. Rev 1 was committed as `189f4508c`. |
| **Author** | A fresh implementing session, working read-only. **This is not an independent review.** |

## Revision history

- **Rev 1** is the content committed in `189f4508c`. It weighed options (A), (B0), (B1), (B2) and (O) and recommended B0. It asked for five decisions (P-1…P-5).
- **Rev 2** is this correction, made on the Principal's review of Rev 1:
  - **RC-1 (scope):** the plan is now **B0 only**. Options (A), (B1), (B2) and (O) moved to §10 "Not B0". The title and objective are narrowed.
  - **RC-2 (architecture):** §2 now states the direction **Membership → Organisation → Communication** from its operative sources: CR-02:37 (ARB-accepted) and M-TDD-01 rev 4 :76–77 (D-210). It also states that Membership is never a direct audience provider for Newsletter.
  - **RC-3 (risk tier):** the classifier was re-run on the **actual** B0 paths. Rev 1 planned a new `tests/Architecture` file; it is dropped (RC-4), and the printed tier is now **R0**. §4 records both runs. EP-01 still applies, because the tier never lowers what EP-01 requires.
  - **RC-4 (tests):** T-1…T-7 are rewritten with exact, code-grounded assertions.
    - T-2's expected shape is now grounded in `Admit.php:10-11`.
    - T-5 is justified as a regression check: C2's routing gate does not depend on the kind of fact.
    - **T-6 no longer proposes a new fitness test.** The existing `tests/Architecture/MembershipLedgerIsolationTest.php` already enforces a stricter property. B0 runs it unchanged as evidence. Rev 1's T-6(c) ("no class computes in force") is dropped because it cannot be tested statically.
    - Each test now states its limits honestly: these are characterisation tests over existing code, so RED is shown by planted faults.
  - **RC-5 (sequencing):** B0 keeps its **D-442 position** (after S-5, before S-7). Rev 1's "any time before S-7" is withdrawn. Running B0 earlier would need its own Principal decision. §8 states that B0 authorises nothing else.
  - **RC-6 (decisions):** §9 now holds only the decisions B0 needs (B-1, B-2). Everything else moved to §10, including Rev 1's P-3 (K-4), P-4 (records) and P-5 (story). K-4 is a **recommended backlog item**; this plan does not create it.
  - **RC-7 (traceability):** §11 gives each critical claim its operative source, line number and authority class.
  - **EAC feedback:** §13 is kept exactly as written in Rev 1. §14 is a clearly marked Rev 2 addendum.
- **Rev 3** aligns the plan with the Principal's direction. Rev 2 was committed as `ca2dbbb1c`. Changes:
  - **B-1:** retain T-1…T-7, including T-5. Option (b), "without T-5", is removed. T-5's note "the Principal may drop it" is removed.
  - **B-2:** the B0 evidence counts **only as the Membership-side contribution relevant to A-9**. B0 never claims that A-9 is satisfied. This is now stated in the objective (§1), the scope (§3), the "Done when" list (§6), §9 and the traceability table (§11). Option (b), "it meets A-9 fully", is removed.
  - Both B-1 and B-2 are shown as Principal-directed and **awaiting the Principal's formal act**. Neither is recorded as a decision row.
  - **Nothing else changed:** the architecture direction, D-442 sequencing, risks R-1…R-5, §13 and §14.

## 1. Objective

Produce **evidence, from tests only**, that Membership's existing published read, **C2 `CoverageKnownAt`**, answers correctly for memberships recorded by **S-4 `RecordAttestedMembership`**. "Correctly" means:

- the facts are as expected;
- C2 answers "as known at τ";
- two organisations stay isolated;
- organisations that are not on the ledger are refused;
- C2 never writes anything.

The evidence also shows that **no second Membership authority exists**.

**The A-9 boundary (B-2):** this evidence is **only the Membership-side contribution relevant to A-9** (MP:35). **B0 does not satisfy A-9 and never claims to.** Organisation K-4 and Communication (Newsletter) further downstream lie outside B0. So do the Newsletter audience and A-11.

## 2. Background (verified in the repository)

### 2.1 What the records call GB-5 / MEM-12

- **MP:71, GB-5:** *"the Membership read contract MEM-12: 'identical facts' and the standing projection"*. The sources are TC-3 and TC-9 #4 in the technical contract `docs/publicdigit/architecture/reviews/2026-11-26-first-working-journey-technical-contract.md`, which is a *"TECHNICAL CONTRACT CANDIDATE. Decides nothing"*.
- **"Identical facts" is already delivered inside S-4.** D-440 (1) says S-4 itself answers `membership_already_recorded` or `membership_held_different_facts`. D-441 ACCEPTED S-4 for development and test.
- **The standing projection.** D-442 (Q-N2) says *"MEM-12's standing projection is planned before S-7"*. The gate plan `docs/plans/20261128-0818-next-minimum-path-step-gate-plan.md`:25 says it is *"for S-7's audience, not for S-5"*.
- **Roadmap :128, MEM-12:** *"Member and administrator read contracts"*. Its first piece is M-S1, which is PROPOSED and not accepted. **M-S1 is not part of B0.**
- **PBDIGIT-424 item 9** (open) says MEM-12's two scopes must be named apart.

### 2.2 The direction rule: how standing reaches a newsletter (RC-2)

The rule runs **Membership → Organisation → Communication**. Membership is **never** a direct audience provider for Newsletter. Its operative sources:

- **CR-02 :37.** File `docs/publicdigit/reviews/2026-11-10-membership-change-request-cr-02-standing-in-c1-c2.md`. Its status is *"ACCEPTED: ruling by the Principal as Human ARB Chief (D-94) … recorded as D-161"*. The text reads:
  > *"Consumers remain Organisation (C1, C2). Communication and Deliberation receive standing through Organisation, never from Membership directly."*

  This is an **accepted decision (ARB)**.
- **M-TDD-01 rev 4 :76–77.** File `docs/publicdigit/architecture/reviews/2026-11-12-m-tdd-01-rev2-membership-lifecycle-and-release-1-integration.md`. The status note at :331–335 reads *"ACCEPTED WITH CONDITIONS"* (D-210). The direction rules read:
  > *"Membership never reads Organisation."* · *"Communication and Deliberation never read Membership: they receive standing through Organisation (CR-02 :37)."*

  The same document names the audience as K-4 `MembersOfScopeAsAt(scope unit, τ)` at :61 and :167. This is an **accepted decision**.
- **C1/C2 implementation specification**, ACCEPTED by D-162. File `docs/publicdigit/reviews/2026-11-10-membership-cr01-c1-c2-implementation-specification.md`. It states:
  - :120: *"Organisation never reads `org_membership_*` tables (no shared persistence; architecture test)"*;
  - :126–127: the Organisation-owned C1 projection is *"used only for current views"*, and *"every 'as at d, as known at τ' answer uses C2 at that τ"*;
  - :185: *"`MembersOfScopeAsAt` … return, per person, belonging … and good standing … at the same τ"*.

  This is an **accepted design**.
- **Release-1 blueprint rev 4 :21.** It reads *"Membership's standing reaches Communication only inside Organisation's K-4 answer"*. The document itself is *"PROPOSED, revision 4"*; D-215 accepts only its T-2 and K-C1 parts. Here it serves as a **proposal, consistent with the accepted rules above**. It is not cited as authority.
- **Code.** `app/Contexts/Governance/Domain/Organisational/StandingRequirement.php`, lines 8–9, reads *"Membership reports the standing (C1/C2 `inForce`, `suspended`) and the consumer applies it."* This is a **documented fact in code**.

**Consequence for B0 (interpretation).** Membership's whole part is to state its facts through C1 and C2. Proving that C2 states them correctly for attested memberships is all that Membership owes the journey for now. The audience is K-4's job, in Organisation, and lies outside B0.

### 2.3 What exists in code (OBSERVED)

| Element | Where | State |
|---|---|---|
| C2 `CoverageKnownAt` | `app/Contexts/Membership/Application/Organisational/CoverageKnownAt.php` | Exists, with `byMembershipIds` and `byPersonRefs`, at most 1 000 keys per call.<br>It refuses in this order: CROSS_ORGANISATION, then SOURCE_NOT_LEDGER, then BOUNDARY_NOT_CLOSED (:68–77).<br>It is complete or refused, never partial.<br>A holder with no membership gets an empty item with `seq` 0 (:58). |
| Published Language | `…/Organisational/PublishedLanguage/` (`CoverageKnownAtAnswer`, `CoverageKnownAtItem`, `CoverageKnownAtRefusal`, `CoverageInterval`) | Exists. |
| How standing is resolved | `app/Contexts/Membership/Domain/Organisational/ResolvedMember.php` | `coverage()` is the union of period lifetimes (:99), so a lapsed period is inside coverage.<br>`inForceIntervals()` returns the terms clipped to their lifetimes (:110).<br>`suspendedIntervals()` returns the restrictions. |
| A termless Admit | `app/Contexts/Membership/Domain/Organisational/Admit.php`:10–11 | *"Without it, the period's term is empty and the member is Lapsed (C-S0-2)."* |
| C1 outbox | `app/Contexts/Membership/Infrastructure/Organisational/MembershipCoverageResolvedOutbox.php`; written at `PostgresMemberRepository.php`:380–381 | Written only when the state changes. **No consumer exists in `app/`.** |
| The D-219 gate | `app/Contexts/Membership/Infrastructure/Organisational/RegistryRoutedLedgerSource.php` | Exists. |
| The fitness guard against a second authority | `tests/Architecture/MembershipLedgerIsolationTest.php` | Exists. It scans `app`, `routes`, `config` and `database`, excluding `app/Contexts/Membership/`. It **forbids** `App\Contexts\Membership\{Domain,Application,Infrastructure}\Organisational` (which includes the C2 PublishedLanguage namespace) and the `org_membership*` table names. It has a planted-fault self-test. |
| Existing C2 tests | `tests/Unit/…/Organisational/CoverageKnownAtTest.php`; `tests/Feature/…/Organisational/PostgresCoverageKnownAtTest.php`; `tests/Feature/Contexts/Platform/MembershipThroughRoutingTest.php` (t7 tests at :185, :218, :228, :282) | Exist. **None of them records a membership through S-4.** |
| The Communication and Deliberation contexts | `app/Contexts/` | **Do not exist.** |
| K-4 and `MembershipCoveragePort` | — | **Do not exist.** |

## 3. Scope (RC-1)

**In B0:**
- The Feature tests T-1…T-5 and T-7 (§6).
- **Running** the existing `MembershipLedgerIsolationTest` unchanged as the T-6 evidence.
- A developer guide.

**No production code. No change to the C2 contract. No new architecture test. No new Membership read model. No weakening of `MembershipLedgerIsolationTest` or any other isolation or architecture constraint.**

**The B0 output is evidence for the Membership-side contribution relevant to A-9 only. It is not a claim that A-9 is satisfied (B-2).**

**Not in B0:**
- M-S1 (scope A);
- Organisation K-4 and `MembershipCoveragePort`;
- a C2 key that lists every membership (B1);
- any materialised projection (B2);
- Newsletter (S-7) and its delivery;
- S-2b, S-5 and S-6e;
- listing C2 in `published-language.json`;
- UI, production and migrations.

These are listed in §10.

**Stop rule (EP-01):** if any B0 test can pass only through a production change, a new architecture, a change to the C2 contract or a separate Principal decision, **stop that item**. Record the dependency and return a revised plan.

## 4. Risk tier (EKS-77, RC-3)

The classifier `npm run engineering-path:classify` was run on 2026-11-29.

| Run | Paths assessed | Printed tier |
|---|---|---|
| **Rev 2: the actual B0 paths** | `tests/Feature/Contexts/Membership/Organisational/AttestedMembershipStandingThroughC2Test.php` (R0)<br>`tests/Feature/Contexts/Platform/MembershipThroughRoutingTest.php` (R0; only if T-4/T-5 reuse its routing harness by addition)<br>`developer_guide/membership/46_mem12_b0_c2_over_attested_memberships.md` (R0)<br>`developer_guide/membership/00_index.md` (R0) | **R0 (routine; no plan required)** |
| Rev 2: the guard B0 runs but does not change | `tests/Architecture/MembershipLedgerIsolationTest.php` | R2, if it were edited. **B0 does not edit it.** |
| Rev 1 (superseded) | the Rev 1 set, including a new `tests/Architecture/MembershipStandingReadSideTest.php` | R2 |

- **Production paths: none.**
- **Acting on the tier:** R0 needs no plan. EP-01 still governs this one, because the Principal commissioned it and "the tier never lowers what EP-01/EP-03 already require".
- **Reclassify** if any production path or `tests/Architecture` path enters the slice. Such a path would trigger the stop rule in §3.

## 5. Engineering briefing (EKS-85)

Engineering briefing: 610c79b0df2144d4a36e739433919e86 (delivered, exit 0; scope: --package docs/eks/architecture/brainstorming/20261127-2130-eks-s2-membership-pilot-package-draft.md --path app/Contexts/Membership/Application/Organisational/CoverageKnownAt.php --path app/Contexts/Membership/Application/Organisational/Ports/MemberRepositoryPort.php --task "GB-5/MEM-12: Membership standing read side for Newsletter R1 audience (A-9)")

- The briefing was obtained in Rev 1. A repeat run gave `0a8af39b…` with the same content. **Rev 2 does not re-run it**, because B0 has no production path.
- The package is not authoritative. **No rule this plan relies on rests on the briefing alone.** The direction rule is cited from CR-02:37 and M-TDD-01:76–77 (§2.2). The briefing extracted only D-210's build-gate clause.
- Conflict K-1 is unresolved. Each row's authority is taken as its source states it (§11).

## 6. Test list (RC-4). These are characterisation tests over existing code.

**Shared set-up:**
- Members are recorded through `RecordAttestedMembershipHandler` with a stub `AuthorityCheckPort` that answers Authorised. `MembershipThroughRoutingTest.php`:432 already does this.
- The ledger clock is closed before each C2 read. τ is taken as the returned boundary (`CoverageKnownAt` docblock).
- Dates are compared as `CoverageInterval` `[from, to)` `YYYY-MM-DD`.

**About RED:** the code under test exists, so these tests may pass at once. Each test's ability to fail is shown by a **planted fault**, which is reverted before commit and recorded in the evidence, as S-4 and GB-4 did.

| # | Arrange → act → assert | Property | Planted fault that must make it fail |
|---|---|---|---|
| **T-1** | Record an attested member R with `effectiveAt = e` and `initialTermUntil = u` (u > e).<br>**At τ₁ ≥ the recording instant**, `byPersonRefs(O, [R], τ₁)` is complete and its single item has:<br>• `personRef = R`, `membershipId = null`;<br>• `seq = 1`;<br>• `coverage = [[e, null)]`;<br>• `inForce = [[e, u)]`;<br>• `suspended = []`.<br>**At τ₀ < the recording instant** (τ₀ ≤ closedThrough), the item is `seq = 0` with empty lists. | facts are correct; "as known at τ" | a stub repository that ignores τ (returns the full log) |
| **T-2** | Record an attested member with `initialTermUntil = null` ("no term recorded", D-390).<br>Assert `coverage = [[e, null)]` and **`inForce = []`**, from `Admit.php`:10–11: *"the period's term is empty and the member is Lapsed"*.<br>**If the result differs, stop.** That would be a D-390 / D-346 conflict for the Principal, not something to fix in B0. | D-390; D-442 Q-N3 (termless members are outside the audience) | a resolver that treats a null term as open-ended |
| **T-3** | After T-1, (a) repeat the identical row (expect `membership_already_recorded`) and (b) send the same holder with a different term (expect `membership_held_different_facts`).<br>In both cases C2 at a later closed τ gives an item **equal** to T-1's: same `seq`, same intervals. | an import never changes recorded facts (D-388, D-440 (1)) | a handler that appends on "already recorded" |
| **T-4** | Two routed organisations A and B, each with its own attested member: R_A in A, R_B in B.<br>While routed to A:<br>• `byPersonRefs(A, [R_B])` gives the empty item, `seq = 0`;<br>• `byPersonRefs(B, …)` is refused with **CROSS_ORGANISATION**.<br>While routed to B, the mirror image holds.<br>Each answer's facts come only from its own organisation's database. | tenant isolation (CLAUDE.md RULE 9; D-111, D-164) | a repository bound to one fixed connection |
| **T-5** | An organisation **holding attested facts** stops being registry-routable: **SOURCE_NOT_LEDGER**. A registry that cannot answer **raises**; it never produces a refusal or "not a member" (K-5).<br>*Why this is not redundant with the t7 tests at :228 and :282:* the gate runs before any fact is read (`CoverageKnownAt.php`:72–73), so its behaviour does not depend on the kind of fact. T-5 is retained (B-1) so that the Membership-side evidence names the attested path in one place. | D-160, D-219 (1) | a source port that answers true for every organisation |
| **T-6** | **No new test.** Run `tests/Architecture/MembershipLedgerIsolationTest.php` **unchanged**, including its planted-fault self-test, and record the result as evidence.<br>**Exact boundary of what it proves:**<br>• no code under `app`, `routes`, `config` or `database` outside `app/Contexts/Membership/` names a Membership `Organisational` type (C2's types included) or an `org_membership*` table. So today **no second reader or authority** of Membership facts exists, and nothing reads Membership directly. Communication and Deliberation do not exist yet.<br>**What it does not prove:**<br>• it does not scan `tests/`;<br>• it cannot detect a context that re-derives "in force" from data it obtained legitimately. Rev 1's T-6(c) is therefore **dropped**: it cannot be tested statically. | no second Membership authority (D-103; CR-02:37; spec :120) | the test's own planted-fault case (`test_the_scanner_detects_…`, :51) |
| **T-7** | Count the rows in `org_membership_facts` and the `outbox_events` rows of type `MembershipCoverageResolved` before and after the C2 calls of T-1…T-4. **They are equal.** | C2 is read-only (extends `PostgresCoverageKnownAtTest`:181 to the attested path) | a C2 that appends or writes an event |

**Done when:**
- T-1…T-5 and T-7 are GREEN and each planted fault is caught;
- T-6 is GREEN;
- the Architecture suite shows no new failure beyond the four known PBDIGIT-358 failures (A-12);
- no production file appears in the diff;
- the developer guide is written;
- an independent review is held;
- the Principal accepts.

**"Done" for B0 means the Membership-side evidence is complete. It does not mean A-9 is satisfied (B-2).** A-9 cannot be satisfied inside B0, because its consumer side (Organisation K-4, then Communication) is outside B0.

## 7. Design decisions (proposed)

- **DD-1:** B0 adds **no Membership read model or store**. C2 remains Membership's published read, and Membership remains the only authority for its facts (D-103).
- **DD-2:** "In standing at τ" is applied by the **consumer** (StandingRequirement.php:8–9; D-161), at the organisation-local date of τ. **The consumer is not in B0.**
- **DD-3:** The "identical facts" half of GB-5 is already met by S-4 (D-440 (1)). B0 only checks that it holds (T-3).

## 8. Sequencing (RC-5)

- **D-442 (Q-N1) order, unchanged:** GB-4 → S-3 → S-6e → S-5 → **MEM-12 standing read (B0)** → S-7.
  - GB-4 is ACCEPTED (D-444).
  - S-3 is ACCEPTED (D-448).
  - S-6e is narrowed, with its design authorised only (D-449).
  - S-5 is not authorised.
- **B0 runs in its D-442 position, after S-5.** Rev 1's "any time before S-7" is withdrawn. Running it earlier would be a reorder and needs its own Principal decision (§10, F-1).
- **Approving B0 does not authorise** S-5, S-6e, S-7, S-2b, K-4 or any Newsletter delivery. Each keeps its own gate.

## 9. Decisions required for B0 (RC-6; Rev 3: aligned with the Principal's direction)

Both decisions are **directed by the Principal and await the Principal's formal act.** This plan records neither as decided, and neither is a decision row.

- **B-1: test scope.**
  - Approve B0 with **T-1…T-7, all retained, including T-5**.
  - B0 stays bounded: tests only, against the existing Membership-side contract (C2, with C1 checked as untouched in T-7).
  - It adds no production code, no new Membership read model and no contract change.
  - It does not weaken `MembershipLedgerIsolationTest` or any other isolation or architecture constraint.
  - It includes none of K-4, Newsletter, M-S1, S-2b, S-5, S-6e or S-7.
  - **Stop rule:** if any test needs a production change, an architectural change, a new contract or a decision outside this commission, stop and report it (§3).
  - **Implementation still needs a separate go**, at B0's D-442 position (§8).
- **B-2: the A-9 boundary.**
  - The B0 evidence is **evidence for the Membership-side contribution relevant to A-9 only**.
  - **B0 must not claim that A-9 is satisfied.**
  - Organisation K-4 and Communication further downstream remain outside B0.

## 10. Future / not for B0 (no decision requested now)

| # | Item | Note |
|---|---|---|
| F-1 | Run B0 before S-5 | This would reorder D-442. It needs its own decision. **Decided (D-451, 2026-11-29): B0 may run before S-5**, PBDIGIT-429 only; D-442 otherwise unchanged. |
| F-2 | **Organisation K-4 `MembersOfScopeAsAt(unit, τ)` + `MembershipCoveragePort`** (spec §7, D-162; M-TDD-01 :61) | **Recommendation:** per CLAUDE.md, discovered out-of-scope work should become a **backlog item in the PublicDigit lane** (`docs/publicdigit/backlog/PBDIGIT-nn-…`). *"I found work outside this story's scope; I recommend a PBDIGIT-nn rather than extending this commission."* **This plan does not create it.**<br>**Dependency it will face:** `MembershipLedgerIsolationTest` FORBIDS any reference outside Membership to `App\Contexts\Membership\Application\Organisational` (C2's PublishedLanguage namespace included). An Organisation consumer of C2 therefore needs that guard amended, for example by allowlisting the PublishedLanguage types. **That is an architecture decision for K-4's plan.** |
| F-3 | A C2 key that lists every membership (B1) | Only if K-4 cannot obtain its keys. It **changes the ratified C2 contract** (D-73 ARB), so it needs a Change Request under D-25. |
| F-4 | M-S1 "My membership" (scope A) | It stays under the Principal's 2026-11-26 directions. PROPOSED. |
| F-5 | Story ID for the B0 commit | It must be settled **before any B0 commit**: CLAUDE.md requires `(PBDIGIT-nn)` in the subject. Candidates are PBDIGIT-365 or a new GB-5 story. **Settled (2026-11-29, D-450): new story PBDIGIT-429**, not PBDIGIT-365. |
| F-6 | Decision rows: the planning authorisation, Rev 1 endorsement and B-1/B-2 | The commissioning session records them. This plan does not. **B-1/B-2 and the Rev 3 approval recorded as D-450 (2026-11-29).** The planning authorisation and the Rev 1 endorsement remain recorded in EKS-108 only. |
| F-7 | PBDIGIT-424 item 9 correction | Name the two MEM-12 scopes apart, and record that the audience projection is Organisation's (spec §7). |
| F-8 | Listing C2 in `published-language.json` | Its first consumer lists it. This follows the D-408 practice by analogy (D-408 concerns Governance types) — **an interpretation, not a rule**. |
| F-9 | S-2b; S-7 and its delivery | They keep their own gates (D-442). |

## 11. Traceability (RC-7)

Authority classes: **AD** = accepted decision · **DF** = documented fact (code or record) · **I** = interpretation · **P** = proposal · **U** = unknown.

| Claim | Operative source (line) | Class |
|---|---|---|
| Communication and Deliberation receive standing only through Organisation | CR-02 `…-cr-02-standing-in-c1-c2.md`:37 (ACCEPTED, ARB, D-161); M-TDD-01 rev 4 :77 (D-210 note :331–335) | AD |
| Membership never reads Organisation | M-TDD-01 rev 4 :76 | AD |
| The audience is K-4 `MembersOfScopeAsAt(unit, τ)`, owned by Organisation | M-TDD-01 :61, :167; spec :185 (D-162) | AD |
| "As at τ" answers use C2; the C1 projection serves current views only | spec :126–127 (D-162) | AD |
| Organisation never reads `org_membership_*` | spec :120 (D-162) | AD |
| Standing reaches Communication only inside K-4 | blueprint rev 4 :21 | P (consistent with AD) |
| The consumer applies the standing requirement | `StandingRequirement.php`:8–9; D-161 | DF / AD |
| Membership alone states membership | D-103 | AD as its row states ("via paste, accepted"); record header PROPOSED (briefing K-1) |
| "Identical facts" is decided in S-4 | D-440 (1); D-441 | AD |
| D-442 order; MEM-12 off S-5; S-2b deferred | D-442 Q-N1…Q-N3 | AD |
| The A-9 wording | MP:35 (rev 4 ACCEPTED, D-411) | AD |
| GB-5 contents | MP:71; TC-3, TC-9 #4 | AD (MP) / P (TC candidate) |
| A termless Admit is lapsed (inForce empty) | `Admit.php`:10–11; D-390; D-346 | DF / AD |
| The order of C2's refusals; the empty item for no membership | `CoverageKnownAt.php`:58, :68–77 | DF |
| The ledger-only gate | D-160; D-219 (1); `RegistryRoutedLedgerSource.php` | AD / DF |
| The existing no-second-authority guard and its boundary | `MembershipLedgerIsolationTest.php` (FORBIDDEN list; scan roots; :51, :70) | DF |
| No C1 consumer, K-4, Communication or Deliberation in code | repository search, 2026-11-29 | DF |
| A K-4 consumer will collide with the isolation guard | `MembershipLedgerIsolationTest.php` FORBIDDEN + spec §7 | I |
| The B0 evidence is the Membership-side contribution relevant to A-9 only; A-9 is not satisfied by B0 | MP:35 (A-9 wording); CR-02:37; M-TDD-01 :61, :77; the Principal's direction on B-2 (pending a formal act) | I (directed by the Principal; B-2 awaits the act) |
| Exact interval shapes in T-1/T-2 at run time | — | U, until the tests run |
| Who places imported persons in the root scope for K-4 | — | U (F-2) |

## 12. Risks

- **R-1:** T-2 may show that a termless membership is in force. **Stop** and escalate to the Principal as a D-390 conflict.
- **R-2:** The isolation guard collides with K-4 (F-2). This is not a B0 risk, but it must be known before K-4 is planned.
- **R-3:** Characterisation tests can pass without proving anything. The planted faults in §6 mitigate this.
- **R-4:** The records still say "Owner: Membership" for the standing projection (roadmap, MP). The PBDIGIT-424 item 9 correction (F-7) addresses this.
- **R-5:** T-4 assumes that the routing harness can stand up two routed organisations. This is **inferred** from `test_s2_4d_…_isolated` (`MembershipThroughRoutingTest.php`:548). If it cannot, T-4 needs harness work in `tests/` only. That is not a production change.

## 13. EAC feedback (EKS-108 measurement)

**Useful (and correct):**
- the authorisation wording;
- D-442 Q-N2 and the [I] that the journey needs scope (B), not (A);
- the two-scope finding (PBDIGIT-424 item 9);
- D-438's challenge question;
- the pointers to `CoverageKnownAt`, `RegistryRoutedLedgerSource`, D-219, D-103 and the M-S1 candidate;
- "prefer existing ports and published events (C1/C2)";
- the explicit Q-need question, which led straight to the answer.

**Wrong or misleading:**
1. *"Membership app paths → R1"*: Application-layer paths classify as **R2**. The plan is R2 either way because of the architecture test.
2. *"Owner: Membership"* for the standing projection is the roadmap's wording, but the **accepted** design puts the audience projection in **Organisation** (spec §7, D-162) and forbids Communication → Membership (D-210). The EAC framing *"Newsletter R1 must know who is a member in standing"* invites option B2, which breaches D-210.
3. *"`Application/Projections/` already exists — check what it projects"*: it is the legacy `MemberDirectoryProjector` (`MemberRegistered`). It is a distraction, not S2 facts.

**Missing (I had to find it myself):**
- D-210 and the M-TDD-01 direction rule;
- the blueprint's "standing reaches Communication only inside K-4" and §5.1;
- the C1/C2 spec §7 and §11 (D-162);
- D-161, D-213, D-367;
- `StandingRequirement.php`;
- TC-9 #4's "projection" meaning the import's projected standing;
- D-440 (1) already closing "identical facts";
- the fact that **GB-4 (D-444) and S-3 (D-448) are accepted, S-6e is narrowed (D-449) and S-5 is not authorised**, so MEM-12 is being planned ahead of the D-442 order;
- the absence of any C1 consumer, any K-4 and any Membership enumeration;
- no C2 test over S-4 attested memberships;
- C2 not yet listed in `published-language.json`.

**Discovery still needed:** moderate. About 35 tool calls in total. About 10 of them went to finding the decisive D-210, blueprint and spec §7 sources, which the EAC did not name. Without them the plan would have proposed a Membership projection (B2) that conflicts with accepted architecture.

## 14. EAC feedback — Rev 2 addendum (added in the correction round; §13 above is unchanged)

- **Learned in this round about the EAC:**
  - The EAC proposed "tenant isolation" and "no second authority — a fitness property" as tests. It did not point to the existing `tests/Architecture/MembershipLedgerIsolationTest.php`, which already enforces a stricter form of that property. Rev 1 consequently proposed a duplicate R2 fitness test, now removed.
  - The EAC did not mention that this guard will block a future Organisation consumer of C2 (F-2).
  - The EAC did not point to `Admit.php`:10–11, the code fact that a termless Admit is lapsed. T-2 rests on it.
  - The EAC's "Membership app paths → R1" (§13, item 1) does not matter for B0: the actual B0 path set has no production path and prints **R0**.
- **Not claimed:** this correction does not show the EAC to be accurate. Its framing errors listed in §13 still stand.
- **Discovery in this round:** about 12 tool calls. Most went to verifying line numbers, the existing isolation guard and the termless semantics.
