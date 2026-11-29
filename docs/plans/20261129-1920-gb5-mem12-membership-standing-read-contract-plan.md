# GB-5 / MEM-12: the Membership standing read for the minimum journey (EP-01 plan)

| | |
|---|---|
| **Status** | **PROPOSED, EP-01 plan. Awaiting the Principal's decisions (§10).** No code, tests, migrations or decision rows are written by this plan. Implementation is **not authorised**. |
| **Authorisation** | The Principal, 2026-11-29, in the EKS session (EKS-108): *"authorise GB-5/MEM-12 planning"*. This is **planning only**. It is **not yet recorded as a decision row**. The roadmap and master plan still show GB-5 as NOT AUTHORISED (MP:71), and D-442 (Q-N4) and D-448 (5) list MEM-12 as not authorised. The commissioning session should record the authorisation. |
| **Story** | PBDIGIT-365 (the MEM-12 request) / FWJ-GB5 (roadmap :260). Whether GB-5 gets a story of its own is open (§10, P-4). |
| **Baseline** | branch `election-flow-updated`, HEAD `040d5e14e` |
| **Author** | an implementing session (fresh), read-only. **Not an independent review.** |

## 1. Objective

Decide, from the repository, **what Membership must provide** so that the minimum journey (Membership → Newsletter R1 → root Forum) meets **A-9**: *"Membership results and standing can be observed through an authorised read side (no second Membership authority)"* (MP:35, master plan rev 4, ACCEPTED D-411). The work then feeds S-7's audience (A-11). The objective also covers the smallest test-first slice that proves it.

## 2. Background (verified in the repository)

### 2.1 What the records call GB-5 / MEM-12
- **MP:71, GB-5:** *"the Membership read contract MEM-12: 'identical facts' and the standing projection"*. The source is TC-3 and TC-9 #4, and the gate was needed before *"S-5; A-9"*. The technical contract (`docs/publicdigit/architecture/reviews/2026-11-26-first-working-journey-technical-contract.md`) is a **TECHNICAL CONTRACT CANDIDATE. It decides nothing.**
  - **TC-3:** "identical facts" for the import's Already-recorded outcome was to come from *"Membership's published read contract (MEM-12 / M-S1 candidate)"*.
  - **TC-9 #4:** *"Organisation → Membership | standing read (MEM-12) for the projection and 'identical'"*. **In TC-9, "the projection" is the import's projected standing** (D-388: *"Importable but projected lapsed"*). It is not a materialised read model.
- **Roadmap :128, MEM-12:** *"Member and administrator read contracts (S2 facts)"*, `NEEDS_TACTICAL_DESIGN`. Its first piece is the **M-S1 candidate** (`docs/publicdigit/membership/architecture/2026-11-26-m-s1-my-membership-read-contract.md`, *"PROPOSED … Not accepted. No implementation is authorised."*). M-S1 is built over C2.
- **PBDIGIT-424 item 9** (open): *"MEM-12 has two scopes … Name them apart."*

### 2.2 What later decisions changed
- **D-440 (1)** (S-4 review): S-4 decides `membership_already_recorded` or `membership_held_different_facts` **itself**, on identical facts (start, term, citation). **So the "identical facts" half of GB-5 is already delivered inside S-4** (D-441, ACCEPTED for development and test).
- **D-442 (Q-N2):** *"MEM-12 is no longer a prerequisite of S-5 … MEM-12's standing projection is planned before S-7."* The gate plan's line 25 says the standing projection *"stays needed — for S-7's audience, not for S-5"*.
- **D-442 (Q-N1) order:** GB-4 → S-3 → S-6e → S-5 (thin) → **MEM-12 standing read** → S-7. Since then:
  - GB-4 is ACCEPTED (D-444);
  - S-3 is ACCEPTED (D-448);
  - S-6e is narrowed, with its design authorised only (D-449);
  - **S-5 is not authorised.**

  **This plan is therefore ahead of the decided order.** That is acceptable for planning, but implementation should keep the order (§10, P-2).
- **D-442 (Q-N3):** S-2b is deferred. Termless rows stay "no term recorded" (D-390) and **outside the audience until S-2b**.

### 2.3 The accepted architecture for how standing reaches a newsletter
These are the facts that decide this plan. The EAC did not point to them.

- **D-210 (ACCEPTED WITH CONDITIONS, M-TDD-01 rev 4, `docs/publicdigit/architecture/reviews/2026-11-12-m-tdd-01-rev2-membership-lifecycle-and-release-1-integration.md` §4, direction rules [ACC]):**
  - *"Membership never reads Organisation."*
  - ***"Communication and Deliberation never read Membership: they receive standing through Organisation (CR-02 :37)."***
  - The audience is *"`MembersOfScopeAsAt(scope unit, τ)`"* (K-4, line 61 and line 167).
- **Release-1 blueprint rev 4** (`docs/publicdigit/architecture/reviews/2026-11-12-release-1-tactical-completion-and-implementation-blueprint.md` §0 item 1 and §5.1). D-215 accepts the blueprint's T-2 and K-C1 *"as written in revision 4"*. The blueprint states:
  - *"Membership's standing reaches Communication only inside Organisation's K-4 answer"*;
  - newsletter step 4 is *"Organisation | K-4 `MembersOfScopeAsAt(unit, τ)` | refused → no send"*.
- **C1/C2 implementation specification** (`docs/publicdigit/reviews/2026-11-10-membership-cr01-c1-c2-implementation-specification.md`, **ACCEPTED D-162**):
  - **§2 item 6 and §7:** Organisation's consumer side is a `MembershipCoveragePort` adapter over C2 plus a **C1 projection**, owned by **Organisation infrastructure**. It is *"used only for current views"*, and *"every 'as at d, as known at τ' answer uses C2 at that τ, never the projection"*. Rebuild uses *"C2 at τ = closedThrough for all known memberships"*.
  - **§11:** *"`MembersOfScopeAsAt` … return, per person, belonging (from coverage) and good standing (in force and not suspended), at the same τ; Communication and Deliberation apply D-161; Organisation decides no right itself."*
- **D-161** (ARB act, CR-02): C1/C2 carry `inForce` and `suspended`, and *"Membership returns facts only"*. Only members in good standing (in force and not suspended) receive newsletters.
- **D-213:** the audience is the members of the scope, filtered by the participation rule (K-7, default D-161), plus named non-member capacities.
- **D-367:** the audience (K-4) and the participation rule (K-7) apply *"at the send's one τ"*.
- **Code:** `app/Contexts/Governance/Domain/Organisational/StandingRequirement.php` says *"Governance states the requirement only; Membership reports the standing (C1/C2 `inForce`, `suspended`) and the consumer applies it."*

**[I] Conclusion.** The "standing projection" that S-7 needs is, by the accepted design, **Organisation's** C1 projection and K-4 query. It is **not a Membership read model** that Newsletter reads. A Membership-owned projection consumed by Communication would breach the D-210 direction rule. Membership's half of the contract is **C1 and C2, which already exist**.

### 2.4 What exists in code (OBSERVED)
| Element | Where | State |
|---|---|---|
| C2 `CoverageKnownAt` (`byMembershipIds`, `byPersonRefs`, ≤ 1 000 keys per call, the same τ across pages) | `app/Contexts/Membership/Application/Organisational/CoverageKnownAt.php` | exists. Refusal order: CROSS_ORGANISATION → SOURCE_NOT_LEDGER → BOUNDARY_NOT_CLOSED. "Complete or refused, never partial." |
| C2 Published Language (`CoverageKnownAtAnswer`, `CoverageKnownAtItem`, `CoverageKnownAtRefusal`, `CoverageInterval`) | `…/Organisational/PublishedLanguage/` | exists. **Not listed** in `tests/Architecture/baselines/published-language.json` (listed by its first consumer, D-408 convention) |
| C1 `MembershipCoverageResolved` written in the append transaction | `app/Contexts/Membership/Infrastructure/Organisational/MembershipCoverageResolvedOutbox.php`, `PostgresMemberRepository.php:380` | exists. The hydrator is registered (`MembershipServiceProvider.php:624`). **No consumer anywhere in `app/`** |
| D-219 gate `RegistryRoutedLedgerSource` | `app/Contexts/Membership/Infrastructure/Organisational/RegistryRoutedLedgerSource.php` | exists. It is ledger only when the organisation is routed and the registry routes it now |
| C2 tests | `tests/Unit/…/CoverageKnownAtTest.php`, `tests/Feature/…/PostgresCoverageKnownAtTest.php`, `tests/Feature/Contexts/Platform/MembershipThroughRoutingTest.php` (t7 cross-org, source-not-ledger) | exist. **None covers a membership recorded by S-4 `RecordAttestedMembership`** (with or without a term) |
| The `Application/Projections/MemberDirectoryProjector` | `app/Contexts/Membership/Application/Projections/` | the **legacy** `MemberRegistered` directory. It is not S2 ledger facts and is **irrelevant** to MEM-12 (B) |
| Membership enumeration ("all memberships of an organisation") | `MemberRepositoryPort` | **does not exist** (only `load`, `findByHolder`) |
| Organisation K-4 `MembersOfScopeAsAt`, `MembershipCoveragePort`, C1 inbox and projection | — | **do not exist** (no match in `app/` or `tests/`) |
| Organisation `PersonContactQuery` (S-3) | `app/Contexts/Organisation/Application/Published/PersonContactQuery.php` | exists. It is keyed by R; it does not enumerate |

## 3. Scope

### 3.1 Options weighed
| Option | Content | Fit |
|---|---|---|
| **(A) M-S1 "My membership"** | the member's own read over C2 (roadmap :128) | a feature-screen contract (P-14). **Not on the minimum path** (D-442 names only the standing read). Keep it separate. |
| **(B0) Membership side of the standing read = existing C1 and C2, proven for the attested path** | no new Membership read model. A test-first **evidence slice** shows C2 answers correctly for memberships recorded by S-4, for two organisations, and refuses non-routed organisations. A fitness test pins "no second authority". | **Recommended.** It meets A-9 with the accepted contract and creates no new authority, store or Published Language. |
| (B1) Add an enumeration key to C2 (`byOrganisation`, paged at one τ) | Membership lists every membership known at τ | Only if K-4's design shows that Organisation cannot know its keys from its own Member-capacity affiliations or its C1 projection (spec §7: rebuild uses *"all known memberships"*). **It changes the ratified C2 contract (D-73 ARB, D-77 precedent)**, so it needs a Change Request under D-25. Not proposed now. |
| (B2) A Membership-owned, materialised standing projection that Newsletter reads | a new store fed by C1 | **Conflicts with D-210 [ACC]** (Communication never reads Membership) and spec §7 (the projection is Organisation's and serves current views only). It would also be a second store of standing. **Not recommended.** |
| (O) Organisation K-4 `MembersOfScopeAsAt` + `MembershipCoveragePort` (+ the C1 projection only if a current view needs it) | Organisation context | **This is where the S-7 audience is actually missing.** It is outside Membership and outside this authorisation. **Recommend a separate backlog item** (§10, P-3). |

### 3.2 In scope (if the Principal chooses B0)
- RED → GREEN **evidence tests** for C2 over S-4 attested memberships (§6).
- One architecture fitness test for "no second Membership authority" (§6, T-6).
- A developer guide: `developer_guide/membership/46_mem12_standing_read_side.md`.
- **No production code is expected.** If a test exposes a gap in C2 for attested memberships, **stop** and return a revised plan (EP-01 rule). Do not fix it silently.

### 3.3 Out of scope
- M-S1 (A).
- Organisation K-4 and `MembershipCoveragePort` (O).
- Any C2 contract change (B1).
- Any materialised projection (B2).
- Listing C2 in `published-language.json`, which its first consumer does (D-408 convention).
- S-2b, S-5, S-6e, S-7.
- UI. Production. Migrations.

## 4. Risk tier (EKS-77)

Classifier `npm run engineering-path:classify`, run 2026-11-29:

| Path set | Printed tier |
|---|---|
| **B0 (recommended):**<br>• `tests/Feature/Contexts/Membership/Organisational/AttestedMembershipStandingThroughC2Test.php` (R0)<br>• `tests/Architecture/MembershipStandingReadSideTest.php` (R2, architecture fitness)<br>• `developer_guide/membership/46_mem12_standing_read_side.md` (R0) | **R2: plan required (EP-01)** |
| **B1 (for reference):**<br>• `app/Contexts/Membership/Application/Organisational/CoverageKnownAt.php` (R2)<br>• `…/Ports/MemberRepositoryPort.php` (R2)<br>• `app/Contexts/Membership/Infrastructure/Organisational/PostgresMemberRepository.php` (R1)<br>• `…/RoutedMemberRepository.php` (R1)<br>• `tests/Unit/…/CoverageKnownAtTest.php` (R0) | **R2** |

**Act on R2:** this EP-01 plan, then the Principal's approval before RED. Reclassify if the paths change, for example if T-1…T-5 expose a production gap.

## 5. Engineering briefing (EKS-85)

Engineering briefing: 610c79b0df2144d4a36e739433919e86 (delivered, exit 0; scope: --package docs/eks/architecture/brainstorming/20261127-2130-eks-s2-membership-pilot-package-draft.md --path app/Contexts/Membership/Application/Organisational/CoverageKnownAt.php --path app/Contexts/Membership/Application/Organisational/Ports/MemberRepositoryPort.php --task "GB-5/MEM-12: Membership standing read side for Newsletter R1 audience (A-9)")

A repeat run gave id `0a8af39b6427494289795077df4ff855` with the same content.

**How it shapes the plan:**
- **The package is not authoritative.** I read the source rows I rely on: D-103, D-160, D-162, D-210, D-219, D-75.
- **D-210 appears in the briefing only through its build-gate clause.** The direction rule that decides this plan (Communication never reads Membership) is **in the accepted M-TDD-01 text, not in the extract**. I found it by reading the source.
- **Conflict K-1** (the record's status is not stated uniformly) is UNRESOLVED. This plan treats each row's authority as its row states it, and treats D-210, D-161 and D-73 as ARB or acceptance acts.
- **Gap G-6:** the execution of the D-162 and D-210 build gates is not recorded as data. It is irrelevant to B0, which builds nothing.
- **Gap G-7:** the package is not exhaustive. D-161, D-213, D-367, D-388, D-390, D-440, D-442 and D-449 are **absent from it**, and all bear on this task.

## 6. Test list (RED first; nothing is written by this plan)

| # | Test | Property | File (planned) |
|---|---|---|---|
| T-1 | An S-4 attested membership with a term: C2 `byPersonRefs` at τ ≥ the recording instant answers `coverage` and `inForce = [effectiveAt, termUntil)`, `suspended = []`. At τ before the recording instant it answers the empty item (seq 0). | projection correctness, "as known at τ" | Feature, `AttestedMembershipStandingThroughC2Test` |
| T-2 | An S-4 row "no term recorded" (D-390): C2 answers **no in-force interval covering any day after the start's lapse rule**, so the membership is outside a D-161 audience. **The exact interval shape is UNKNOWN until RED. If the kernel answers in force, stop: that is a D-346 / D-390 conflict for the Principal.** | D-390, D-442 Q-N3 | same |
| T-3 | A repeat with identical facts (`membership_already_recorded`) and a held row with different facts (`membership_held_different_facts`) leave C2's answer and `seq` unchanged. | no change through import (D-388, D-440) | same |
| T-4 | **Tenant isolation, two organisations A and B**, both routed. With A's attested member R_A and B's R_B:<br>• C2 for A with R_B answers the empty item;<br>• C2 for B while routed to A is CROSS_ORGANISATION;<br>• no answer ever comes from the other organisation's database. | isolation (RULE 9) | same (reuses the `MembershipThroughRoutingTest` harness) |
| T-5 | A non-routed (legacy) organisation and a registry that stops routing: SOURCE_NOT_LEDGER. A registry that cannot answer raises and is never "not a member" (K-5). | D-160 / D-219 | same (extends t7 to the attested path) |
| T-6 | **No second Membership authority** (fitness, properties, not names):<br>(a) no class outside `App\Contexts\Membership` reads the Membership ledger tables (`org_membership_*`) or the C1 payload columns except through the published C2 types;<br>(b) no context under `Communication` or `Deliberation` depends on any `App\Contexts\Membership\…` type (D-210 direction rule);<br>(c) no class outside Membership computes "in force" from Membership facts other than `CoverageKnownAtItem`'s intervals.<br>Each check is proven by a planted fault. | D-103, D-210, A-9 | Architecture, `MembershipStandingReadSideTest` |
| T-7 | C2 over attested memberships writes no fact and no outbox row. This extends the existing `test_c2_never_writes_a_fact_or_an_event` to the attested path. | read-only | Feature |

**Done when:**
- T-1…T-7 are GREEN, or a RED exposes a gap, in which case we stop and revise;
- the Architecture suite shows no new failure beyond the four known PBDIGIT-358 failures (A-12);
- the developer guide is written;
- an independent review is held;
- the Principal accepts.

## 7. Design decisions (proposed, for approval)

- **DD-1:** MEM-12 (B) is **the Membership half of the standing read: C2, with C1 for current views**. No new Membership read model or store is added.
- **DD-2:** "In standing at τ" is evaluated by the consumer (D-161, `StandingRequirement`) from C2's `inForce` and `suspended` at **the organisation-local date of τ** (blueprint T-2 rule 4). That conversion needs the organisation's "today" or local date (S-6e / PL-13, `OrganisationCalendarQuery`). **It belongs to K-4 or S-7, not to Membership.**
- **DD-3:** The "identical facts" half of GB-5 is closed by S-4 (D-440 (1), D-441). Record this as such (P-1).
- **DD-4:** M-S1 (A) stays a separate MEM-12 item under the Principal's 2026-11-26 directions. Those directions are **not** carried over to (B). They concern a signed-in member's own screen.

## 8. Task checklist / progress
- [x] Read the EP rules, risk tier, briefing and layer rules.
- [x] Canonical discovery: C1, C2, the outbox, D-219, the legacy projector, the S-3 published read, K-4 absence.
- [x] Read the governing sources (§2, §11).
- [x] Classifier and briefing run.
- [ ] The Principal's decisions P-1…P-5.
- [ ] (if B0 approved) RED T-1…T-7 → GREEN (expected: no production change) → VERIFY → developer guide → independent review → acceptance.

## 9. Risks
- **R-1:** T-2 may show that the kernel resolves "no term recorded" as in force. That would contradict D-390 and D-346, and would mean the audience is not empty but too large. The response is to stop and escalate.
- **R-2:** Planning MEM-12 ahead of S-5 (the D-442 order). The order is not changed by this plan.
- **R-3:** K-4 (Organisation) may need the B1 enumeration. If Organisation's Member-capacity affiliations or its C1 projection cannot supply the keys, a C2 Change Request (ARB, D-25) is needed. That is discovered in K-4's design, not here.
- **R-4:** The records still say "Owner: Membership" for the standing projection (roadmap and MP). Under D-210 and spec §7, the projection that the audience reads is Organisation's. PBDIGIT-424 item 9 should carry this correction.
- **R-5:** S-7's audience also needs persons placed in the root scope, as Member-capacity affiliations reflecting Membership (D-103). Who creates those for imported members (S-5?) is **UNKNOWN**.

## 10. Principal decisions requested
- **P-1 (Q-scope).**
  - **(a, recommended)** MEM-12 for the minimum journey = **(B0)**: the existing C1 and C2 are Membership's standing read side. Approve the evidence slice (§6). The "identical facts" half is closed by S-4 (D-440 (1)). M-S1 (A) stays a separate, unauthorised MEM-12 item.
  - (b) (A) M-S1 only.
  - (c) Both.
  - (d) (B2) a Membership-owned projection. This is not recommended because it conflicts with D-210.
- **P-2 (order).**
  - **(a, recommended)** Keep D-442's order: the B0 slice may run any time before S-7, because it changes no code. The S-7 audience work waits for S-5 and S-6e (the local date of τ).
  - **S-2b** stays deferred (D-442 Q-N3): termless members are outside the audience until then.
  - (b) Run B0 only after S-5.
- **P-3 (the missing piece).**
  - **(a, recommended)** Open a backlog item for **Organisation K-4 `MembersOfScopeAsAt(unit, τ)` + `MembershipCoveragePort`** (spec §7, D-162; D-210), as the S-7 prerequisite that A-11 actually lacks. Its design decides whether B1 is needed.
  - (b) Fold it into S-7's own EP-01 plan.
- **P-4 (records).**
  - **(a)** Record this planning authorisation and the decision on P-1…P-3 as a decision row.
  - Add to PBDIGIT-424 item 9: the GB-5 / MEM-12 split, and "owner of the audience projection: Organisation (spec §7)".
- **P-5 (story id).** Run the slice under PBDIGIT-365 or under a new PBDIGIT story for GB-5.

## 11. Traceability (plan item → source, with its stated status)
| Plan item | Source | Status as the source states it |
|---|---|---|
| A-9, GB-5 row | `docs/plans/20261126-2036-first-working-journey-minimal-execution-plan.md` :35, :71 | Rev 4 ACCEPTED (D-411); GB-5 NOT AUTHORISED |
| GB-5 contents ("identical facts", "the projection") | technical contract TC-3, TC-6, TC-9 #4 | TECHNICAL CONTRACT CANDIDATE, decides nothing |
| "Identical facts" closed in S-4 | D-440 (1), D-441 | decided by the Principal; S-4 ACCEPTED for dev/test |
| MEM-12 off S-5; standing before S-7; order; S-2b deferred | D-442 Q-N1…Q-N3; gate plan `docs/plans/20261128-0818-…` :25 | Principal, 2026-11-28 "Approve all" |
| Challenge when planned | D-438 Q-M4; gate plan `…20261127-2247…` :44 | decided |
| Communication never reads Membership; K-4 audience | D-210; M-TDD-01 rev 4 §4 [ACC], :61, :167 | ACCEPTED WITH CONDITIONS |
| Standing only inside K-4; send flow step 4 | blueprint rev 4 §0.1, §5.1; D-215 | PROPOSED rev 4; D-215 accepts T-2 and K-C1 "as written in revision 4" |
| The Organisation consumer port and C1 projection; as-at uses C2 | C1/C2 spec §2 item 6, §7, §11; D-162 | ACCEPTED (D-162) |
| C1/C2 standing facts; only good standing receives newsletters | D-161 (CR-02 ARB act) | ARB act |
| Audience composition; one τ | D-213, D-367 | decided |
| Membership states membership only | D-103 | "via paste, accepted"; the record header PROPOSED (K-1) |
| Ledger-only gate | D-160, D-219 (1); `RegistryRoutedLedgerSource.php` | decided; code exists |
| PersonRef per organisation | D-75 | ARB |
| Termless = no term recorded, outside the audience | D-390, D-346 | Principal, 2026-11-26 / 2026-11-21 |
| M-S1 kept separate | M-S1 candidate; roadmap :128 | PROPOSED, not accepted |
| Two scopes not separated | PBDIGIT-424 item 9 | open |

## 12. Next actions
1. The commissioning session commits this plan and records the planning authorisation.
2. The Principal decides P-1…P-5.
3. If B0 is approved: build T-1…T-7 in a worktree, test-first. Reclassify if any production path appears.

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
