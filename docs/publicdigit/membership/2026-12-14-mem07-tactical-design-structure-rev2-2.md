# MEM-07 — tactical design, part 1: structure (decisions 1–3) — Revision 2.2

**Status: DRAFT — not reviewed, not approved.** PD-Architect, 2026-12-14, under the Role Activation Act `docs/publicdigit/governance/2026-12-13-role-activation-act-PD-architect.md` (scope: analysis, specification, design).
- **Part 1's own content is now specified in full:** the Principal ruled the state list (D-582), Q-R3 (D-583), Q-R4 (D-584) and Q-R2 (D-587).
- **One business question stays open, Q-R1.** It is a dependency of deferred decision 5, not of part 1 (§5, §6).
- **This statement is not a claim of acceptance or of readiness for implementation.**

**Revises:** Revision 2.1, `2026-12-13-mem07-tactical-design-structure-rev2-1.md` (sha256 `2dc4f2a3ed9d7591e0f971acba054968eae0b2c22d2fd2037d216c509824fd18`). Revision 2.2 is **one bounded revision** that applies the Principal's rulings D-582, D-583, D-584 and D-587 (register §11.363–§11.364, commit `d13051c86`), as relayed by PDGE (§0b). **PDGE relays; it approves nothing.**
**Earlier revisions:** Revision 2 (`…-rev2.md`, sha256 `3cd58b1c6a7e79f48c493ae388a8789fea18fd81497f00d4b8f1b3ef418a1c91`) · Revision 1 (`2026-12-13-mem07-tactical-design-structure.md`, sha256 `c49dfa74083d7808fac33f67a769c3753d927684a0d020d24498dc03d090ab27`). **Revisions 1, 2 and 2.1 and RV-20261213-01 are not edited.**
**Design vs slice plan (D-581):** this is the domain and architecture design. **The test-first slice plan is PD-Implementation-Engineer's**, written from the accepted design. PD-Architect then confirms that the plan covers this design without changing its meaning.
**Answers:** review `RV-20261213-01` (REVISE AND RESUBMIT), findings **RF-01 … RF-12**, on the Principal's rulings **D-570 … D-575** (register §11.360).
**Scope, unchanged:** decisions 1, 2 and 3 only (aggregate boundary · value objects · states and transitions). Decisions 4–8 stay deferred; §5 now names exactly what part 1 depends on.
**Story:** PBDIGIT-402 (MEM-07). **Not authorised for implementation**; no Build Authorisation exists.

**Labels used throughout:** **[A]** accepted (a decision record) · **[P]** proposed by this design · **[U]** unresolved (referred).

---

## 0b · What changed from Revision 2.1 (the Principal's rulings of 2026-12-14)

| Ruling | Change | Where |
|---|---|---|
| **D-582** — state list confirmed (option A) | the seven states, `Returned` as a separate state, two terminal states and three terminal outcomes are relabelled **[A]**. §3.1a becomes a record of the decided choice; option B is kept as history only | §3.1, §3.1a |
| **D-583** — Q-R3 option B | `UnconfirmedScope` becomes a **two-variant type** (`NamedUnit` · `NoUnitNamed`). E3 completeness is satisfied by **either variant**, and **only an unanswered scope fails**. NS-5 becomes **[A]**. New completeness item list (CI-1 … CI-4) and acceptance criteria (AC-Q-1 … AC-Q-4). T2/T3/T5 guards updated; examples added | §2.1, §2.3, §3.3, §3.4 |
| **D-584** — Q-R4 | "region" = an **Organisation unit**, relabelled **[A]**. **D-147 is unchanged.** No Reference Geography type is accepted (AC-S-3) | §2.3, §3.4 |
| **D-587** — Q-R2 option B | `RecommendationRecord` is **complete**: who · office · when · authority evidence, and **no stance field** (INV-6). A stance may come with MEM-08. **Governance alone decides.** The INCOMPLETE marking is removed | header, §2.4, §3.4 |
| Q-R1 (**still open**) | **not resolved.** DR-1 is kept. It remains a named dependency of decision 5 | §1.2, §4, §5, §6 |
| D-581 (context) | header names the design / slice-plan split. **No slice plan is written here** | header |
| — | new **§3.4**: design-level business rules and acceptance criteria, gathered in one place, with examples (Ex-1 … Ex-6) | §3.4 |
| — | §6 and §7 are rewritten: open questions, gate outcome, review requirement | §6, §7 |

**The boundaries are unchanged:** B-1 … B-4, the existing `AuthorityCheckPort` and its adapter, and S-4 as the only recording path.

---

## 0a · What changed from Revision 2 (PDGE points 1–8) — history; where it differs, §0b supersedes it

| Point | Change | Where |
|---|---|---|
| 1 · State count | Reconciles the seven states with the **exact wording** of D-569, D-570 and D-571, explains how the "sixth state" ordinal relates to a count of seven, and **corrects Revision 2's justification of `Returned`**: it compared `Returned` with `Submitted`, but the real alternative is returning to `Draft`. Both options are now set out. The recommendation stays seven states, on the record's vocabulary | §3.1, §3.1a |
| 2 · Terminal count | **Defect corrected.** Revision 2 said "three are terminal" and marked two. Now: **two terminal states** (Decided · Closed after returns) and **three terminal outcomes** (favourable · unfavourable · closed after returns) | §3.1 |
| 3 · Return rule | The diagram, `returnCount`, T3/T5 and INV-1 now use the **same wording**: two returns, and the third failure closes it (D-571). New INV-1a ties the counter to the transitions | §3.2, §3.3 |
| 4 · Q-R1 | Distinguishes **the formal decision** (Governance's act, which `Decided` records) from **successful ledger recording** (S-4's). New rule DR-1: `Decided` with outcome *favourable* **never asserts membership**, and no read contract derives standing from the application. Revision 2's recommended option for Q-R1 is withdrawn. The reconciliation and duplicate outcome is **a named dependency on decision 5** | §1.2, §4, §5, §6 |
| 5 · Q-R2 | `RecommendationRecord` is marked **INCOMPLETE until the Principal rules**. Part 1 is **not called complete** | header, §2.4, §6 |
| 6 · Q-R3 | Shows the effect of each option on `UnconfirmedScope` (a two-variant type under option B) and on the E3 completeness check (D-564) | §2.3, §3.3, §6 |
| 7 · Q-R4 | Kept aligned with D-147 (an Organisation unit); **still referred for confirmation** | §2.3, §6 |
| 8 · Boundaries | New **§1.4**: hexagonal layering and the four boundary rules (B-1 … B-4). It **consumes the existing port** `Application/Organisational/Ports/AuthorityCheckPort` and its Infrastructure adapter, and adds no second port | §1.4, §5 |

---

## 0 · What changed from Revision 1

| Finding | Severity | Change | Governing decision |
|---|---|---|---|
| RF-01 | MAJOR | §3.1 replaces "five states" with a **numbered, traced list of seven states**. `Effective` is removed; `Closed after returns` is added; terminal states are marked | D-570, D-569, D-571 |
| RF-02 | MAJOR | §1.3: the new aggregate gets **names distinct from both legacy models**, and its relation to them is stated | D-572, D-331 |
| RF-03 | MODERATE | the diagram is redrawn; **there is no Complete → Draft edge** | — |
| RF-04 | MODERATE | §3.3: a return happens **only** when the mechanical E3 check fails, with the failed items named. The actor is named. A-1 is settled for R1 | D-573, D-571 |
| RF-05 | MODERATE | §2.4: the recommending office is **designated by Governance**; every recommendation passes **`AuthorityCheck` (K-5)**. The "note" is dropped. Whether a recommendation can be *against* is referred (**Q-R2**) | D-574, D-565 |
| RF-06 | MODERATE | §2.3: `UnconfirmedScope` gets a shape, a **testable non-substitution rule (NS-1 … NS-4)** and the mapping to the four-unit table | D-568, D-147, IR-P-04 |
| RF-07 | MODERATE | §5 names the dependencies on deferred decisions 4, 5 and 6 instead of claiming independence | — |
| RF-08 | MODERATE | `Effective` is no longer an application state. The effective date is **immutable** once decided | D-570, D-575 |
| RF-09 | MODERATE | §4 names the **two rules that span aggregates** and says where each is enforced. One residual case is referred (**Q-R1**) | — |
| RF-10 | MINOR | §2.2: **reuses** `Organisational\PersonRef` and `TimePoint`; no `ApplicantRef` or `EffectiveDate` | Phase 3 (consume, never create a second) |
| RF-11 | MINOR | §1.1 cites **D-2, D-149, D-207**, and Decision 1 is shown as **already decided**, not open | D-2, D-149, D-207 |
| RF-12 | MINOR | §3.1 marks terminal states explicitly | — |

---

## Decision 1 · The aggregate boundary

### 1.1 Status: already decided [A] — this part only records the consequences

Revision 1 presented this as an open choice. **It was not open.** The application is outside the Member aggregate under:

- **D-2** — *"no pending Member: the application stays outside the Member aggregate; approval records Admit"*, PO DECIDED. **Provenance corrected:** D-2 is in the series of `docs/publicdigit/architecture/reviews/2026-11-03-organisation-membership-constitutional-authority-discovery-preparation.md:297`. It is **not** D-2 of the main register (`…-record-structure-mandates-conventions.md:422`, the roadmap phase order). The reviewer could not locate it (RV §3); this is the source.
- **D-207** — *"a pending applicant has no belonging by virtue of the application (an application is Membership's and stays outside the Member, D-2)"* (register :1411).
- **D-149** — nobody may approve membership applications until a competent body has designated who admits (register :1012).

Revision 1's three reasons (different lifecycles, different times of existence, no new context) **agree with D-2**. They are kept as the rationale, not as the decision.

### 1.2 What the boundary commits us to [P]

- The application is **its own aggregate in the Membership context**, with its own identity, invariants and concurrency.
- **The aggregate never writes the ledger.** A favourable decision is recorded through **S-4 `RecordAttestedMembership`** (D-566; `app/Contexts/Membership/Application/Organisational/RecordAttestedMembership.php`) — **no second write path.** How it is reached is deferred decision 5 (§5).
- **Two facts, two owners, never merged (point 4):**
  - **the formal decision** is Governance's act (D-566). The application records **that** it was taken, with its outcome and effective date, in the terminal state `Decided`;
  - **successful recording** of the membership is the ledger's fact, written only by S-4. **Whether a membership is in force is answered only by the ledger** (D-570).
- **DR-1 [P]:** `Decided` with outcome *favourable* **asserts no membership.** No read contract, query or event may derive membership standing from the application's state. The decision can exist while the recording has not happened or was refused, and **the ledger always wins**. This prevents a decision and the ledger from contradicting each other as statements about membership. What becomes of a refused recording is a dependency on decision 5 (§5, Q-R1).
- **Splitting the application from the membership leaves two rules that span them.** §4 names them.

### 1.3 Relation to the legacy application models (RF-02, D-572) [A + P]

Two legacy models exist in the Membership context today:

| Legacy model | Path | States | Status |
|---|---|---|---|
| `Application`, `ApplicationId`, `ApplicationStatus` | `app/Contexts/Membership/Domain/Application/` | `draft · submitted · approved · rejected` | **frozen** (D-331, X-8 option A) |
| `MembershipApplication` | `app/Contexts/Membership/Domain/Membership/MembershipApplication.php` | own lifecycle | **frozen** (D-331) |

**The rule (D-572) [A]:** MEM-07 is a **new, separate aggregate with distinct names**. The legacy models are **never reused or extended** for MEM-07 (R-7). **Their retirement or migration stays X-8** and is not decided here.

**Naming proposal [P]** (no name may collide with either legacy model):

| Concept | Proposed name | Why this name |
|---|---|---|
| the aggregate | **`AdmissionApplication`** | the journey is *admission* (PBDIGIT-402's title; D-2 "approval records Admit"). `Application` and `MembershipApplication` are taken |
| its identity | **`AdmissionApplicationId`** | `ApplicationId` is taken |
| its state | **`AdmissionApplicationState`** | `ApplicationStatus` is taken |
| its namespace | **`App\Contexts\Membership\Domain\Admission\`** | a fresh folder. No `Admission*` class exists in the context today (checked by grep, 2026-12-13) |

**What a reviewer should check:** that no type of the new aggregate imports, extends or wraps a legacy type, and that the legacy files are unchanged. That is a later implementation check. Here it is stated as a requirement: **ARC-1 — no dependency from `Domain\Admission\` to `Domain\Application\` or `Domain\Membership\MembershipApplication`.**

### 1.4 Boundaries and hexagonal layering (point 8) [A + P]

| Layer | What it holds for MEM-07 | What it may not do |
|---|---|---|
| **Domain** (`Domain\Admission\`) | the aggregate, its value objects, states, invariants. **It receives authority results and decisions as data** (an `AuthorityEvidence`-carrying value), passed in by the application layer | call any port, service, repository or framework; know Governance, Organisation or S-4 exist |
| **Application** (Membership) | the use-case handlers for start · submit · check · recommend · record decision. It **owns the ports it consumes** | read another context's tables; call another context's internals |
| **Infrastructure** (Membership) | adapters that translate a **published contract** into the consumer-owned port's types | put business rules in the translation |

**The four boundary rules:**

| ID | Rule | Source |
|---|---|---|
| **B-1** | **Membership does not read Organisation.** `UnconfirmedScope` is stored as stated, never resolved or validated against Organisation in R1 | baseline :166; Option A (PBDIGIT-402); D-568 |
| **B-2** | **Organisation owns placement.** Nothing in this aggregate creates, implies or substitutes for a placement or a belonging (NS-1 … NS-4) | baseline §4a; D-207; D-172 |
| **B-3** | **Governance owns authority and the admission decision.** It is consumed through a **consumer-owned Application port**, where an Infrastructure adapter translates the **published contract K-5 (`AuthorityCheck`)**. **Phase 3, consume:** the port already exists — `App\Contexts\Membership\Application\Organisational\Ports\AuthorityCheckPort::check(TenantId, AuthorityRequest): AuthorityDecision`, with the Governance adapter `Infrastructure/Adapters/Governance/GovernanceAttestedMembershipAuthority.php`. **No second port is proposed.** Its act vocabulary (`MembershipAct`) has `admit-member` but **no act for recommending an admission**. Adding one, and how Governance recognises it, is **deferred decision 6** | baseline :105; D-566; D-574 |
| **B-4** | **S-4 `RecordAttestedMembership` is the only recording path.** The **aggregate calls nothing.** The application handler for a favourable decision invokes S-4 and **no other application service**, and **writes no other context's tables** | D-566 |

---

## Decision 2 · The value objects

### 2.1 Overview

| Value object | Reuse or new | Content | Fixed by |
|---|---|---|---|
| `AdmissionApplicationId` | new | the aggregate's identity | Decision 1 |
| **applicant** | **reuse `Organisational\PersonRef`** | an Identity person reference — **a reference, never a copy** | D-562 (E1) |
| organisation | existing tenant scoping (the organisation's own database, baseline §time row) | the organisation applied to | D-562 (E1) |
| `ApplicantDeclaration` | new | the declaration text or version accepted, plus the moment it was made | D-564 (E3) |
| `UnconfirmedScope` | new (§2.3) | **either** `NamedUnit` (an Organisation unit the applicant names) **or** `NoUnitNamed` (an explicit statement that no unit is named); **never a placement** | D-564, D-568, **D-583**, **D-584** |
| `CompletenessFinding` | new | the list of E3 items that failed; empty means complete | D-573 |
| `RecommendationRecord` | new (§2.4) | who recommended, for which office, when, and the authority evidence; **no stance** | D-565, D-574, **D-587** |
| **effective date** | **reuse `Organisational\TimePoint`** (finite only) | the date set at decision time | D-567, D-575 |

**Renamed from Revision 1:** `SubmittedDeclaration` → `ApplicantDeclaration` (it exists in Draft, before submission). **Removed:** `ApplicantRef` and `EffectiveDate` (RF-10).

### 2.2 Reuse (RF-10)

- **`PersonRef`** (`Domain/Organisational/PersonRef.php`) already means *"a reference to the person who holds the membership. Identity is owned by the Identity context"*. An applicant is the person who would hold it. **A second person reference would create two answers to "who is this person" inside one context.** [P: reuse]
- **`TimePoint`** (`Domain/Organisational/TimePoint.php`) is the ledger's valid-time point. `Admit::effectiveAt()` already takes one. Using the same type means **the date the decision fixes is the date S-4 records, with no conversion**. The application must refuse `TimePoint::infinity()`, as `Admit` does. [P: reuse]
- **Tension disclosed:** both types live in `Domain\Organisational\`, the ledger's namespace. Reusing them couples the application to the ledger's vocabulary. **This is acceptable because both are in the same bounded context**: the coupling is inside Membership, not across contexts. If the Principal or the reviewer prefers a shared namespace inside the context, moving the types is a refactoring for a later slice, **not** a reason to create copies.

### 2.3 `UnconfirmedScope` — shape and the non-substitution rule (RF-06)

**Shape — two explicit variants [A: D-583; shape P]:**

| Variant | Fields | Meaning |
|---|---|---|
| **`NamedUnit`** | `namedUnit` — an **opaque reference to an Organisation unit**, as the applicant named it · `statedAt` · `source` | "the applicant says they belong here" |
| **`NoUnitNamed`** | `statedAt` · `source` | "the applicant has stated explicitly that they name no unit" |

- `source` is always `applicant` in R1 (D-563, self-service).
- **Neither variant has a null field.** The choice is always explicit.
- **The third situation is not a variant.** If the applicant has made **no choice at all**, the application holds **no `UnconfirmedScope`**. That absence is what fails E3 (CI-3).

**What D-583 rules [A]:**
- An explicit `NoUnitNamed` **satisfies** E3 completeness (D-564).
- **Only an unanswered scope fails** the check.
- **`NoUnitNamed` never implies or creates a placement in the root Organisation unit.** Organisation alone owns placement; the D-568 condition is unchanged.

**Region [A: D-584]:**
- "Region" in E7 (D-568) is an **Organisation unit**, not an official Reference Geography unit. **D-147 is unchanged**, and Reference Geography is not introduced into MEM-07 R1.
- In practice an application names an **organisation unit**: the organisation's own structure, owned by **Organisation** (baseline §4a, D-106), at whatever level the organisation calls a region.
- It never names a `ReferenceUnitId`.
- An **address** never produces a unit (D-80), and it is not part of `UnconfirmedScope`.

**Who owns what:**
- Membership owns the **record of what the applicant said** (four-unit table, row 1).
- Organisation owns **whether that unit exists and whether anyone belongs to it**.
- The application **does not validate the unit against Organisation** in R1. Organisation S4 does not exist yet (D-568), and validating would be an Organisation call that Option A excludes ("admission succeeds without any Organisation call", PBDIGIT-402).

**The non-substitution rule, stated as testable properties:**

| ID | Property | How it is tested later |
|---|---|---|
| **NS-1** | `UnconfirmedScope` has **no conversion** to any placement, belonging or unit-membership type, and no such type accepts it | architecture test: no method of `UnconfirmedScope` returns, and no constructor of a placement/belonging type takes, the other |
| **NS-2** | `UnconfirmedScope` and any Organisation placement type are **distinct PHP types**, not a shared string or ID class | type test: substituting one for the other fails at the type level |
| **NS-3** | **No read contract shows it as the member's unit** (PBDIGIT-402 acceptance criterion, carried over) | contract test on every read model that exposes the application or the member |
| **NS-4** | **Which variant is held** (`NamedUnit` or `NoUnitNamed`) **never changes the membership lifecycle** (Option A of PBDIGIT-402) | domain test: the same decision with either variant produces the same ledger outcome |
| **NS-5** **[A: D-583]** | `NoUnitNamed` **never implies or creates** a placement in the root Organisation unit. The root-unit default is **Organisation's** labelled default (D-114, D-172); it arises from Organisation's own rule, never from this value | architecture test: no code path maps `NoUnitNamed` to a root-unit reference, a placement or a belonging. Contract test: no read contract shows the root unit **because of** `NoUnitNamed` |

NS-1 … NS-4 apply to **both** variants.

**Mapping to the four kinds of unit (IR-P-04):**

| IR-P-04 term | In this design |
|---|---|
| applicant-selected unit | **`UnconfirmedScope::NamedUnit`**. Membership, in the application. (`NoUnitNamed` means there is no applicant-selected unit) |
| unit named in the admission act | **not in part 1.** It belongs to the decision's shape (deferred decision 4) |
| supplied placement information | **not in part 1.** What Membership hands to Organisation (Decision 2 of PBDIGIT-402; OQ-401-3 / Q-207) |
| official placement | **never in this aggregate.** Organisation's, by an authorised act |

### 2.4 `RecommendationRecord` (RF-05, D-574)

**[A] from D-565 and D-574:**
- A recommendation is **required**, with **who** and **when**.
- In R1 it comes from **one office** per organisation.
- That office is **designated by the competent Governance body**. There is no default (D-167, D-149).
- **Every recommendation passes Governance's `AuthorityCheck` (K-5).**

**[A] from D-587 (Q-R2, option B):**
- The R1 record holds **who** recommended, **when**, and **the authority** they acted under (the `AuthorityCheck` evidence, D-574).
- It holds **no positive or negative stance**. A configurable stance may come with MEM-08's configurable chain.
- A recommendation is required (D-565). **The office's role is to recommend, not to block. Governance alone decides admission** (D-566).

**Shape — complete for R1 [A: content D-587; field names P]:**

| Field | Content |
|---|---|
| `recommender` | the person who acted (a `PersonRef`) — *who* |
| `office` | the reference to the designated office they acted for, as Governance names it — *under which designation* |
| `recordedAt` | *when* |
| `authorityEvidence` | what `AuthorityCheck` returned (an `Authorised` outcome and its basis) — *the authority*. It proves the act was competent |

- **There is no `stance` field and no free-text "note"** (INV-6). Neither is in E4 or D-587. Free text could carry a stance in disguise, which D-587 excludes for R1.
- **Including `office` is consistent with D-587's "the authority":** D-574 makes the office's designation part of what authorises the act.

**Rule [P], from D-149, D-167 and D-238:**
- An `AuthorityCheck` answer of `NotAuthorised`, `Undetermined` or *unavailable* means **the recommendation is not recorded and the application stays `Complete`**.
- It is never treated as approval. **Waiting is the correct outcome**, not an error state.
- The check runs through the existing port (B-3), and the Domain receives the outcome as data.

**Recording a recommendation never changes what Governance may decide.** T7's guard does not read the recommendation's content. It requires only that a valid `RecommendationRecord` exists (D-565).

---

## Decision 3 · States and transitions

### 3.1 The state list (D-570: numbered, traced, terminal states marked, count stated)

**[A] D-582 confirms this list (D-570; option A of Revision 2.1 §3.1a).** **Count: seven states. Two terminal STATES; three terminal OUTCOMES.**

| Terminal state | Terminal outcomes it carries |
|---|---|
| **Decided** | *favourable* · *unfavourable* |
| **Closed after returns** | *closed after returns* |

| # | State | Traced to | Terminal? |
|---|---|---|---|
| 1 | **Draft** | TODO.md:22 "draft"; decision paper §5.5 "draft" | no |
| 2 | **Submitted** | TODO.md:22 "submit"; §5.5 "submit" | no |
| 3 | **Returned** **[A]** | **D-582** ("`Returned` is a separate state"). Governed by D-571 (returned twice; the third failure closes it) and D-573 (returns only for E3 failures). Vocabulary from the E8 recommendation (`…-e8-return-bound-recommendation.md:17, :45`) | no |
| 4 | **Complete** | TODO.md:22 "completeness"; §5.5 "completeness"; D-564 | no |
| 5 | **Recommended** | TODO.md:22 "recommendation"; D-565; D-574 | no |
| 6 | **Decided** — carries an outcome, *favourable* or *unfavourable* | TODO.md:22 "decision"; D-566 | **yes** |
| 7 | **Closed after returns** | **D-569** (authorised sixth state), **D-571** (a third failure closes it) | **yes** |

**Terminal-state note:** *Decided* is terminal **for the application** whatever the outcome. What happens afterwards is the ledger's (D-570): a favourable decision is recorded by S-4, and **a membership in force is a ledger fact, not an application state**. `Decided` records the **formal decision only**, and asserts no membership (DR-1, §1.2).

**Count reconciled with the exact wording of the record (RF-01; point 1):**
- **The decision paper §5.5** says *"The five states are fixed: draft → submit → completeness → recommendation → decision → effective date"*. That is **six terms under the label "five"**. TODO.md:22 lists the same six terms without a count.
- **D-569** says *"`Closed after returns` is an authorised sixth state."* The E8 recommendation it adopted says *"The model has five states and one loop. `Closed after returns` would be the sixth"* (:41). **The ordinal "sixth" is relative to the paper's "five" label,** which never matched its own list nor Revision 1's drawing (seven boxes).
- **D-570** then **amends "the five-state wording of the MEM-07 decision paper §5.5"**, asks for a numbered list with **the count stated**, and says **"D-569 (the sixth state, `Closed after returns`) stands"**.
- **This design's reading:** what D-569 authorises is **the state `Closed after returns`**, not a position in a count. D-570 explicitly replaced the count it was numbered against. So a list of seven that contains `Closed after returns` **honours D-569**. "Sixth" is a historical label, and **the Principal confirms the actual count under D-570**.
- **The arithmetic:**
  - six terms (§5.5);
  - − effective date (D-570) = **5**;
  - \+ `Returned` (D-582) = **6**;
  - \+ `Closed after returns` (D-569) = **7**.
- **Confirmed by the Principal: D-582** (2026-12-14).

### 3.1a Why `Returned` is a separate state — DECIDED (D-582, option A)

*Kept as the record of the choice that was put to the Principal. **Option B is history only**, not a live alternative.*

**Revision 2's argument was incomplete.** It showed that `Returned` differs from `Submitted` (the applicant may edit; the check may not run). It never compared `Returned` with **`Draft`**, which is the real alternative: in both, the applicant may edit and submit, and Membership may not check. **By permitted commands alone, `Returned` and `Draft` are nearly the same.**

| | Option A — `Returned` is its own state (7 states) | Option B — a return sends the application back to `Draft` (6 states) |
|---|---|---|
| What differs between a returned and a never-submitted application | the state itself | only data: `returnCount > 0` and a non-empty `CompletenessFinding` |
| Fit with the record | matches the vocabulary of the E8 recommendation the Principal decided on (`Returned → Submitted`, :17; "sit in `Returned`", :45) | matches **D-569's ordinal "sixth"** literally (with `Effective` removed under D-570) |
| Operational visibility | an officer or applicant sees "returned with findings" as a status; queries for returned applications are a state filter | the same is derived from two fields; "Draft" means two different business situations |
| Behavioural difference | **one real rule:** a returned application has already been submitted, so it **cannot be deleted or discarded as an unsent draft**. It holds a submission history that the return bound counts. Whether a never-submitted draft may be discarded is O1/O3 territory (withdrawal, out of R1) | none in R1; the rule above must then be enforced by a guard on `returnCount` |

**Decided: A (D-582).** The reasons given to the Principal:
- the record's own vocabulary names `Returned`;
- the return bound (D-571) makes a returned application **a different business situation** — it is consuming a limited number of chances — and that should not hide inside `Draft`.

**The rule that follows from A [P]:** a `Returned` application **cannot be discarded as an unsent draft** (INV-7).

**Two terms considered and not made states:**
- **"Admitted" or "Effective":** D-570. The effective date is a property of the favourable outcome (D-575), not a state.
- **"Refused" as its own state:** an unfavourable decision is `Decided` with outcome *unfavourable*. Splitting it would add a state the record does not list. Both outcomes are terminal and are distinguished by the outcome value.

### 3.2 Diagram (RF-03: one loop only, no Complete → Draft edge)

```
  Draft ──T1 submit──▶ Submitted ──T2 check passes──▶ Complete ──T6 recommend──▶ Recommended ──T7 decide──▶ Decided ■
                        │   ▲                                                                       outcome: favourable
   T3 check fails AND   │   │ T4 resubmit                                                                    | unfavourable
   returnCount < 2      ▼   │ (after amending)
   (returnCount + 1)   Returned

  Submitted ──T5 check fails AND returnCount = 2 (the third failure)──▶ Closed after returns ■
                                                                        outcome: closed after returns

  ■ = terminal state   ·   returnCount starts at 0; only T3 changes it
```

**Read in words (identical to D-571):** the first failure returns the application (count 0 → 1). The second failure returns it (1 → 2). **The third failure closes it** (count stays 2). So: **returned twice; a third failure of the completeness check closes it.**

**The only loop is Submitted → Returned → Submitted.** There is no edge back to `Draft` from any state.

### 3.3 Transition table

| # | From → To | Actor | Guard | Effect |
|---|---|---|---|---|
| T1 | Draft → Submitted | **the applicant** (D-563, self-service) | the applicant is the `PersonRef` on the application; rules R-X1 and R-X2 (§4) hold | the declaration is fixed; the applicant can no longer edit |
| T2 | Submitted → Complete | **Membership, a mechanical check** (D-573) | every completeness item CI-1 … CI-4 holds (§3.4). For the scope item, **either `NamedUnit` or `NoUnitNamed` satisfies it; only an unanswered scope fails** (D-583) | `CompletenessFinding` empty |
| T3 | Submitted → Returned | **Membership, the same mechanical check** | the check failed **and** `returnCount < 2` | `returnCount` + 1; `CompletenessFinding` names the failed items (D-573) |
| T4 | Returned → Submitted | **the applicant** | the applicant has amended; R-X2 holds | — |
| T5 | Submitted → **Closed after returns** | **Membership, the same mechanical check** | the check failed **and** `returnCount = 2` (the third failure, D-571) | terminal; the person may start a new application (D-569) |
| T6 | Complete → Recommended | **the designated office**, acting through a person | `AuthorityCheck` (K-5) returns `Authorised` for that person and office (D-574) | `RecommendationRecord` stored: who · office · when · authority evidence; **no stance** (D-587) |
| T7 | Recommended → Decided | **Governance's admission authority** (D-566) | a valid `RecommendationRecord` exists (D-565); its content does not constrain the outcome (D-587); `AuthorityCheck` returns `Authorised`; the decision carries an outcome and, if favourable, an effective date ≥ the decision date (D-567) | terminal; **records the formal decision only** (DR-1). If favourable, the application handler invokes S-4 (B-4). The result of recording is the ledger's, and its handling is deferred decision 5 |

**Invariants [P]:**
- **INV-1:** `returnCount` ∈ {0, 1, 2}. It starts at 0 and never decreases.
- **INV-1a (point 3):** **only T3 increments `returnCount`.** T5 fires exactly when the check fails with `returnCount = 2`; this is the third failure. No other transition reads or changes the counter. The diagram, T3, T5 and D-571 state the same rule: **returned twice; the third failure closes it.**
- **INV-2:** a return is impossible without a non-empty `CompletenessFinding`. **Membership has no discretionary return** (D-573; this closes RF-04).
- **INV-3:** the completeness check is **mechanical**. It needs no Governance competence and makes no judgement. **A-1 is settled for MEM-07 R1 by D-573.** A-1 for any configurable completeness (MEM-08) stays open.
- **INV-4:** once in `Decided`, the effective date **cannot change**. A different date needs a new decision (D-575). There is no "postpone" command.
- **INV-5:** no transition other than T6 and T7 is gated by Governance, and **no transition lets Membership decide admission** (D-566). T5 ends an application **without a Governance decision**. That is permitted only because the guard is mechanical and bounded (D-571, D-573), so it is **not a disguised refusal**.

- **INV-6 [A: D-587]:** a `RecommendationRecord` carries **no stance** and no free text. **The recommending office cannot block or steer the decision.** Governance alone decides (D-566).
- **INV-7 [P, from D-582]:** a `Returned` application is not a draft. It **cannot be discarded as unsent**, and it keeps its submission history and `returnCount`. (Withdrawal of any application is out of R1, deferred decision 8.)
- **INV-8 [A: D-583]:** the completeness check treats `NamedUnit` and `NoUnitNamed` **alike**. It never fails an application because no unit is named, **only** because the scope is unanswered.

**Answers to the reviewer's question 4:** Membership's only power to end an application is T5. T5 fires only on a mechanical check failing a third time, with the failed items named. That is the bound the Principal set (D-569, D-571), not discretion.

### 3.4 Business rules and acceptance criteria (design level)

These are **design-level** criteria: what any implementation must satisfy. **The test-first slice plan that turns them into tests is PD-Implementation-Engineer's (D-581).** It is not written here.

**The completeness items (E3, D-564, D-583)** — the mechanical check (D-573) tests exactly these:

| ID | Item | Satisfied when | Fails when (named in `CompletenessFinding`) |
|---|---|---|---|
| **CI-1** | person reference | the application holds the applicant's `PersonRef` | absent |
| **CI-2** | organisation | the application belongs to the organisation applied to | absent |
| **CI-3** | requested scope | an `UnconfirmedScope` is held: **either `NamedUnit` or `NoUnitNamed`** | **no `UnconfirmedScope` at all** (unanswered) |
| **CI-4** | applicant's declaration | an `ApplicantDeclaration` is held | absent |

**The check never** validates a `NamedUnit` against Organisation (B-1), never judges content, and never adds an item (configurable requirements are MEM-08's).

**Acceptance criteria:**

| ID | Criterion | Source |
|---|---|---|
| **AC-Q-1** | Given a submitted application holding CI-1 … CI-4 with **`NoUnitNamed`**, the check passes and the application becomes `Complete` | D-583 |
| **AC-Q-2** | Given a submitted application holding CI-1, CI-2 and CI-4 but **no `UnconfirmedScope`**, the check fails. `CompletenessFinding` names CI-3, and T3 or T5 applies by `returnCount` | D-583, D-571, D-573 |
| **AC-Q-3** | `NamedUnit` and `NoUnitNamed` produce the **same** check result when all other items are present | INV-8 |
| **AC-Q-4** | A failure names **only** the failed items. A return without a non-empty finding is impossible | D-573, INV-2 |
| **AC-R-1** | The first and second check failures return the application (count 0→1, 1→2). **The third failure closes it** (`Closed after returns`) | D-571, D-582 |
| **AC-R-2** | After `Closed after returns`, the same person may start a new application, which is subject to R-X1 and R-X2 | D-569 |
| **AC-S-1** | `NoUnitNamed` **never** produces a root-unit placement, belonging or read-contract unit | NS-5, D-583 |
| **AC-S-2** | No read contract shows a `NamedUnit` as the member's unit | NS-3 |
| **AC-S-3** | `UnconfirmedScope` accepts **no Reference Geography reference** (`ReferenceUnitId`); a `NamedUnit` is an Organisation unit reference | D-584, D-147 |
| **AC-M-1** | A `RecommendationRecord` holds who · office · when · authority evidence, and **has no stance or note** | D-587, INV-6 |
| **AC-M-2** | `AuthorityCheck` answering `NotAuthorised`, `Undetermined` or unavailable leaves the application in `Complete`, with nothing recorded | D-574, D-149, D-238 |
| **AC-D-1** | T7 requires a valid `RecommendationRecord`, and Governance's outcome is not constrained by it | D-565, D-566, D-587 |
| **AC-D-2** | A favourable `Decided` asserts no membership. Standing is read only from the ledger | DR-1, D-570 |
| **AC-D-3** | The effective date in `Decided` cannot change | D-575, INV-4 |

**Examples** (illustrative; the names are invented, and no real person or vote is involved):

| # | Situation | Result |
|---|---|---|
| **Ex-1** | The applicant names the unit "North District" and submits with a declaration | check passes → `Complete`; "North District" stays unconfirmed (NS-1 … NS-4) |
| **Ex-2** | The applicant ticks "I don't name a unit" and submits with a declaration | check passes → `Complete` (D-583); **no root-unit placement follows** (NS-5) |
| **Ex-3** | The applicant leaves the unit question unanswered and submits | first failure → `Returned`, finding = CI-3, `returnCount` = 1 |
| **Ex-4** | Ex-3's applicant resubmits twice more, still unanswered | second failure → `Returned` (count 2); third failure → `Closed after returns`; they may start a new application |
| **Ex-5** | The designated office recommends | `Recommended` with who · office · when · evidence. **There is no "for" or "against"** (D-587) |
| **Ex-6** | Governance decides favourably, effective the first of next month | `Decided` (favourable, date fixed). The handler invokes S-4. **Membership standing comes from the ledger only** (DR-1). If S-4 refuses, see Q-R1 (open) |

---

## 4 · Rules that span aggregates (RF-09)

Splitting the application from the membership (D-2) means two rules cannot be protected inside one aggregate.

### R-X1 — one open application per person per organisation

**Open** means in states 1–5 (Draft · Submitted · Returned · Complete · Recommended).

| Option | How | Trade-off |
|---|---|---|
| **A** | the application service checks the repository before `start` and before T1/T4, **and** persistence enforces a **partial unique constraint** on (person, organisation) over open states | a database guarantee against races; the domain rule is named in one place; it uses the organisation's own database (one per organisation, baseline time row) |
| B | a per-person "applicant register" aggregate that owns the rule | a correct consistency boundary, but a new aggregate for one rule, and every application write would lock it |
| C | detect duplicates after the fact and close them | lets an invalid state exist; needs a closing state the record does not list |

**Recommendation: A [P].** The rule stays inside Membership, and the database closes the race. The check before T1/T4 is defensive; the constraint is the guarantee.

### R-X2 — no application from a person who is already a member

| Point of check | How |
|---|---|
| on `start` and on T1/T4 | the application service asks Membership's own ledger read side (in the same context, so no cross-context call) whether the person holds a membership in force at that organisation. If yes, the command is **refused**: no application is created, or the application stays where it is |

**Recommendation [P]:** check at those points. This is a refusal of a command, **not a return**: under D-573 a return is only for E3 failures, and "already a member" is not on the E3 list.

**The residual case [U] — Q-R1 (point 4):** a person can become a member **while their application is in Complete or Recommended**, for example through the import path (PBDIGIT-401). A favourable decision would then meet a person S-4 will not admit twice.
- **What part 1 guarantees (DR-1):** the decision and the ledger **cannot contradict each other about membership**, because the application never asserts membership. The ledger shows one membership; the application shows that Governance decided.
- **What part 1 does not settle:** whether the refused recording is itself recorded, where, and whether the application's outcome is qualified (for example *decided — not recorded: already a member*). **This is the reconciliation or duplicate outcome, and it is a named dependency on decision 5** (§5). It may require an outcome value or a state, which is why it returns to the Principal (§6).

---

## 5 · Dependencies on the deferred decisions (RF-07)

Revision 1 said "nothing below depends on those four being settled", while listing five. **That was wrong.** Corrected:

| Part 1 element | Depends on | Nature of the dependency |
|---|---|---|
| T7's outcome (*favourable / unfavourable*) and its effective date | **4** — where the decision lives | the **shape** of the decision reference held by `Decided` is decision 4's. Part 1 fixes only that `Decided` carries an outcome and a date |
| "a favourable decision is recorded by S-4" | **5** — the ledger path | part 1 fixes **that** S-4 is the only write path (D-566, B-4), and that `Decided` asserts no membership (DR-1). **Decision 5 must design:** how and when S-4 is invoked · what happens if S-4 refuses · **the reconciliation or duplicate outcome when the person is already a member (Q-R1)** · retry or failure handling |
| T6 and T7 guards | **6** — the port to `AuthorityCheck` | part 1 fixes the **rule** (Authorised or wait, D-574, D-149) and **which port is consumed**: the existing `AuthorityCheckPort` (B-3). **Decision 6 must design:** the act vocabulary for *recommend admission*, which `MembershipAct` lacks today (it has `admit-member`) · the request content · the behaviour when the answer is unavailable |
| `Decided` and `Closed after returns` being observable elsewhere | **7** — domain events | part 1 emits nothing |
| absence of withdrawal, expiry, invitation, assisted entry and fees | **8** — out-of-R1 list | part 1 relies on these being excluded. If any is brought into R1, the state list reopens |

**What does hold independently:** the aggregate boundary, the loop and its bound, the boundary rules B-1 … B-4 and the non-substitution rule. **The state list holds subject to two things:** admitting withdrawal or expiry (8) would add states, and the Principal's answer to Q-R1 (5) may add an outcome or a state.

---

## 6 · Open questions and resolved questions

**Resolved by the Principal (2026-12-14):**

| ID | Ruling | Effect in this revision |
|---|---|---|
| State list (D-570) | **D-582**: seven states, option A | §3.1, §3.1a [A] |
| Q-R2 | **D-587**: option B, no stance in R1 | §2.4 complete; INV-6; AC-M-1 |
| Q-R3 | **D-583**: option B, `NoUnitNamed` allowed | §2.3 two variants; CI-3; INV-8; AC-Q-1 … AC-Q-3; NS-5 |
| Q-R4 | **D-584**: an Organisation unit; D-147 unchanged | §2.3 [A]; AC-S-3 |

**Still open — for the Principal:**

| ID | Question | Class | Options |
|---|---|---|---|
| **Q-R1** | A person becomes a member (e.g. by import) while their application is open past Submitted. What happens to the application, and to a favourable decision that S-4 cannot record? | **essential, for decision 5.** Not a blocker for part 1: DR-1 guarantees that the application and the ledger never contradict each other about membership. The answer may add an outcome value or a state | **(A)** `Decided` keeps the formal decision; decision 5 records a separate recording outcome (*recorded* / *not recorded: already a member*); no new state. **(B)** a new terminal state, e.g. *Superseded*. **(C)** a guard before T7, combined with (A)'s or (B)'s form. **No recommendation until decision 5 is designed.** **Not resolved here.** |

**Other open matters, not business questions for part 1:** decisions 4–8 stay deferred (§5). That includes the *recommend admission* act vocabulary for `AuthorityCheckPort`, which is decision 6.

**Gate outcome:**
- **Part 1's own content is fully specified:** boundary, value objects including `RecommendationRecord`, states, transitions, invariants, completeness items and acceptance criteria.
- **One essential question (Q-R1) remains open, and it belongs to decision 5.** If the Principal classifies it as part 1's, part 1 is **BLOCKED** on it.
- **Ready for an independent review. Not accepted, and not ready for implementation.** No slice plan exists (D-581), and no Build Authorisation exists (D-579).

---

## 7 · Review requirement (for a fresh commission under the RB-17 procedure; depth by risk tier, D-585)

**Artefacts:**
- this document (Revision 2.2), **committed, with its SHA-256 stated in the commission**;
- Revision 2.1 (the base; §0b is the diff against it), Revision 2 and Revision 1;
- the RV-20261213-01 report (frozen);
- register §11.359 (D-562 … D-569), §11.360 (D-570 … D-575), §11.363 (D-581 … D-586) and §11.364 (D-587), **operative text, not summaries**;
- the MEM-07 decision paper §5.5 and the E8 recommendation (`:17, :41, :45`);
- PBDIGIT-402;
- the code paths named in §1.3, §1.4 and §2.2 (read only).

**A reviewer should challenge:**
1. **RF-01 … RF-12 closure:** does each finding's required outcome appear, as §0 claims?
2. **The rulings applied faithfully:** do §0b's entries for D-582, D-583, D-584 and D-587 land where it says, **without adding to or narrowing the rulings**?
3. **D-583:**
   - Is the two-variant `UnconfirmedScope` (with absence as the only failure) exactly what D-583 says?
   - Are CI-3, INV-8 and AC-Q-1 … AC-Q-3 consistent with it?
   - Does NS-5 / AC-S-1 fully exclude a root-unit placement?
4. **D-587:**
   - Does `RecommendationRecord` hold only who · office · when · authority?
   - Is including `office` within "the authority", or is it an addition?
   - Is excluding a free-text note a correct consequence of "no stance", or an over-reach?
5. **D-584:** does AC-S-3 exclude Reference Geography? Is D-147 left unchanged?
6. **D-582:**
   - Are the seven states, two terminal states and three terminal outcomes consistent across §3.1, the diagram, T1 … T7 and the acceptance criteria?
   - Is INV-7 (a returned application cannot be discarded as unsent) a correct consequence of option A, or a new rule needing a ruling?
7. **The return rule:** do the diagram, T3, T5, INV-1, INV-1a, AC-R-1 and Ex-3/Ex-4 all say what D-571 says?
8. **Q-R1 kept open:**
   - Does anything in this revision quietly resolve it?
   - Can any read contract, query or event derive membership from `Decided` (DR-1, AC-D-2)?
9. **Boundaries (§1.4):** do B-1 … B-4 hold? Is the existing `AuthorityCheckPort` consumed, with no second port?
10. **Design vs slice plan (D-581):** does §3.4 stay at design level, without file lists, test sequences or RED/GREEN steps?
11. **Membership's power:** can Membership end or block an application other than by T5 (INV-2, INV-5)? Can the recommending office (INV-6)?
12. **Naming and coexistence (ARC-1, D-572) and reuse (`PersonRef`, `TimePoint`)**: are they sound?
13. **Cross-aggregate rules:** is R-X1 option A sound? Is R-X2 placed correctly?
14. **Anything presented as settled that the record does not settle**, or the reverse. The status line claims "content fully specified": is that claim justified?

---

## What this document is not

Not reviewed. Not approved. Not accepted. Not an implementation authorisation, and **not a slice plan** (D-581). **Q-R1 is open for the Principal.** Decisions 4–8 do not begin until this revision is reviewed.

## Traceability

RV-20261213-01 RF-01 … RF-12 · D-570 … D-575 (register §11.360) · D-562 … D-569 (§11.359) · **D-581 … D-586 (§11.363) · D-587 (§11.364), commit `d13051c86`** · D-2 (2026-11-03 discovery preparation :297) · D-149 (:1012) · D-167 (:1126) · D-207 (:1411) · D-331 (:2131) · D-147, D-80, D-106, D-114, D-172 (baseline §4a) · PBDIGIT-402 (four-unit table IR-P-04; Option A) · code read, not changed: `Domain/Organisational/{PersonRef,TimePoint,Admit}.php`, `Domain/Application/*`, `Domain/Membership/MembershipApplication.php`, `Application/Organisational/RecordAttestedMembership.php`, `Application/Organisational/Ports/{AuthorityCheckPort,AuthorityRequest,AuthorityDecision,MembershipAct}.php`, `Infrastructure/Adapters/Governance/GovernanceAttestedMembershipAuthority.php` · Revision 2.1 `2dc4f2a3…fd18` · Revision 2 `3cd58b1c…1c91` · PDGE relays of 2026-12-13 (points 1–8) and 2026-12-14 (Revision 2.2) · E8 recommendation `:17, :41, :45` · decision paper §5.5 (`2026-12-13-mem07-principal-decisions.md:63`).
