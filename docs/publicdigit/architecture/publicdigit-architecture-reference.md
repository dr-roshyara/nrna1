# PublicDigit Architecture Reference

## 1. Status, purpose and authority

| | |
|---|---|
| **Status** | **ACCEPTED — NAVIGATIONAL AND EXPLANATORY REFERENCE** (Principal, 2026-11-26). **Subordinate** to accepted Principal decisions and the register, D-214, accepted context designs, accepted engineering baselines and accepted ADRs; **it does not supersede any of them, and where a conflict exists the authoritative source wins.** **It introduces no new architectural rule. It is not an implementation gate.** Open questions stay open until the Principal decides them. **Acceptance covers this document's role and content as reviewed. It does not imply implementation, test, CI, enforcement or production verification**, nor acceptance of any implementation, guard or unresolved issue described in it. |
| **Acceptance** | Principal decision of 2026-11-26: "ACCEPTED — SUBORDINATE ARCHITECTURE REFERENCE". Renamed on the Principal's instruction (2026-11-26) from `publicdigit-architecture-reference-candidate.md` to `publicdigit-architecture-reference.md`; history kept with `git mv`. Not recorded in the register (the Principal decides whether and how). |
| **Revision** | **Revision 2 (2026-11-26): critical validation.** The cited register rows were re-read directly, and six material corrections were made (validation note in §26). |
| **Purpose** | One coherent, traceable place where a developer or AI session can learn PublicDigit's accepted architecture: principles, the 13 contexts, ownership, integration, data and authority, enforcement, and what is unresolved. **No rule in it is new.** |
| **Not** | not a baseline (D-214 stays the ratified strategic baseline; the hexagonal baseline stays the engineering baseline); not the register; not DEVELOPMENT-STATUS; not an implementation gate |
| **Evidence documents** | the *Architecture Conformance and Traceability Review* (`docs/publicdigit/architecture/reviews/2026-11-26-architecture-conformance-and-traceability-review.md`) and the *enforcement inventory* (`docs/publicdigit/architecture/reviews/2026-11-26-architecture-baseline-enforcement.md`): evidence, not rules. The superseded first draft is archived at `docs/publicdigit/architecture/archive/2026-11-26-publicdigit-architecture-baseline-v1.0-candidate-superseded.md`. |
| **Prepared** | 2026-11-26 · Claude (Opus 5.5), Session C, consolidating the *Architecture Conformance and Traceability Review* (`docs/publicdigit/architecture/reviews/2026-11-26-architecture-conformance-and-traceability-review.md`, "the conformance review") and its enforcement inventory. Repository `election-flow-updated` @ `b2dbb6f6e`. **Self-prepared and self-validated; no independent review.** |
| **Labels** | **ACCEPTED RULE** (accepted source cited) · **IMPLEMENTED** · **GUARD EXISTS** · **CI-WIRED** · **CI-RESULT VERIFIED** · **LOCAL TEST VERIFIED** · **PARTIALLY ENFORCED** · **NOT ENFORCED** · **NOT VERIFIED** · **UNRESOLVED** · **NO ACCEPTED SOURCE FOUND** (stated in proposals or practice, but in no accepted decision). In this candidate **no row is LOCAL TEST VERIFIED or CI-RESULT VERIFIED**: no test was executed and no CI result was inspected. |

### 1.1 Disagreements and observations (written first)

1. **Three overlapping Session C documents.** This reference, the conformance review and the superseded `publicdigit-architecture-baseline-v1.0-candidate.md` (now archived at `docs/publicdigit/architecture/archive/2026-11-26-publicdigit-architecture-baseline-v1.0-candidate-superseded.md`) cover much of the same ground. **Recommendation:** once this reference is accepted, keep the conformance review as its evidence record, and archive the old candidate (Principal direction Q-3: archived 2026-11-26, content preserved). Otherwise three texts compete, which is the very risk this commission targets.
2. **No commit and no session-log entry,** as instructed. Both override the standing "commit at each step" and session-log rules.
3. **Observation only (not for Session C to resolve): the S3-1d-4 go is not yet traceable in the repository.** The Principal states that Session A holds a bounded development/test go for Governance S3-1d-4 (`ParticipationRuleAsAt`). The repository records still read "S3-1d-3, S3-1d-4 not authorised" (`docs/plans/20261123-0904-governance-s3-1d-…-plan.md:139`; `.claude/CONTEXT-publicdigit.md:22`), and the register's next free number is D-366. Session A's S3-1d-4 files exist uncommitted in the shared tree; they were not touched. **This reference does not depend on, gate or alter S3-1d-4.**

---

## 2. Architectural purpose and accepted positioning

- **Positioning:** "a digitalisation platform for organisations and political parties, with online voting as one option".
  - **Source:** a Principal statement of 2026-11-16, recorded in MEMORY and DEVELOPMENT-STATUS §A. **No register row records the positioning itself.**
  - **D-100 defines "organisation"** (a self-governing, membership-based collective body: party, association, union, federation); it supports the positioning but does not state it.
  - **Not** a voting platform.
  - **Not** a "geography-based governance platform": the DEVELOPMENT-STATUS §A wording note excludes that phrase, citing D-80 and D-147 (an address and the committee structure are different things; units and placement work without Geography) and Revision 1.3 C-7.
- **Business problem (baseline v1.1 §1):** a self-governing membership organisation must run its people, structure, membership, decisions and member communication **under its own written rules**, and prove later who was authorised, under which rule, on what evidence, and when that became known.
- **Differentiators (D-211):**
  1. legitimacy under the organisation's own rules;
  2. trustworthy anonymous voting [DEF];
  3. independent correction of decisions [DEF].
- **Product principles:** D-218 (ratified; adds no rule).

## 3. Authority and source hierarchy

| Rank | Source | Examples |
|---|---|---|
| 1 | accepted Principal decisions in the register | `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md` |
| 2 | ratified strategic architecture | **Strategic DDD Baseline v1.1 rev 4** (`docs/publicdigit/architecture/publicdigit-strategic-ddd-baseline.md`), ratified by **D-214** (its header line still reads "PROPOSED": see §22) |
| 3 | accepted context designs | ratified Membership architecture ("RA"); I-TDD-02 rev 12 (D-200); Governance completion (D-157, D-208, D-216); Reference Geography v3.11 (D-93) and its consolidation; Newsletter / Forum design (D-158) |
| 4 | accepted engineering baselines | **Hexagonal DDD baseline** (`…/publicdigit-hexagonal-ddd-baseline.md`, accepted by the Principal review 2026-11-13; no register row: §22); frontend baseline (accepted 2026-11-16 per its header; not re-verified) |
| 5 | accepted ADRs, within their scope | e.g. `ADR_20261015_2346_Laravel_12…`; **PROPOSED ADRs are not accepted** |
| 6 | approved plans and implementation mandates | e.g. the S3-1d plan, within scope |
| 7 | working references (subordinate) | Revision 1.3 (D-290: never authoritative) |
| 8 | code, tests, CI | **evidence only** |

---

## 4. Accepted architectural principles

| # | Principle | Source (ACCEPTED RULE) | Note: principle vs. implementation choice |
|---|---|---|---|
| P-1 | **Strategic DDD, 13 contexts, one owner per fact** | D-214; baseline v1.1 §3–§4 | product areas are delivery groupings (Principal, 2026-11-22) |
| P-2 | **No implicit authority:** authority only from the organisation's competent acts; silence means the act waits; hierarchy grants nothing; platform staff never decide | D-1a, D-167, D-291, D-311, D-166 | AuthorityCheck is the mechanism (D-157, D-208) |
| P-3 | **Hexagonal layering:** Domain pure; Application through ports (no facades, Eloquent or `App\Models`); Infrastructure adapters; delivery reads only | hexagonal baseline A-1 … A-6 | `.claude/CLAUDE.md` Rules 3, 4, 6, 8, 9, 10 are **engineering guidance**, not register rules |
| P-4 | **Published language and consumer-owned ports;** no cross-context internals | hexagonal baseline A-3; baseline v1.1 §5 | the published-language allow-list lives in `tests/Architecture/baselines/published-language.json` |
| P-5 | **Context-owned authoritative data;** no shared persistence | baseline v1.1 §5 ("no shared kernel; no shared persistence", RA) | — |
| P-6 | **Shared is a technical library, never a shared domain kernel** | hexagonal baseline, Principal ruling 1 (2026-11-13), enforced by A-6 | §8 |
| P-7 | **Tenancy:** one central database plus one per organisation | D-164; D-219 (4) | connection mechanics: D-222 |
| P-8 | **Identity separated from membership and authority;** one opaque reference per organisation | D-75, D-110, D-113, D-200 | §10 |
| P-9 | **Temporal integrity:** history append-only; corrections forward-only; answers "at t as known at τ"; refuse beyond the knowledge boundary | RA §9; D-71, D-202, D-206; D-287; D-357 | the model differs per context (§16) |
| P-10 | **Anonymous voting:** no voter↔vote linkage | ADR-T11 (election and messaging architecture, `docs/architecture/Architecture_Handover_Release_2.0.md:33`; its acceptance status not re-verified); baseline v1.1 §3 Voting "ballots (no voter link)"; CLAUDE.md invariant | legacy and greenfield checks differ (§18) |
| P-11 | **Evidence:** decisions recorded with their basis | D-340, D-358 | audit ownership UNRESOLVED (§16) |
| P-12 | **Security and privacy:** isolation; per-case staff grants; the login address authenticates its holder only, with account-security notices as the sole exception | D-164; D-166, D-170; INV-ID-3 (I-TDD-02, D-200) with D-179's exception; D-102 (Identity's ownership); D-279 … D-286 | — |
| P-13 | **Modular monolith** (one application, folders per context): **current architectural practice and implementation, not an accepted binding rule** (Principal direction 2026-11-26, Q-2) | **NO ACCEPTED SOURCE FOUND.** Stated in the Release-1 blueprint §9 "Implementation architecture **[P]**" (D-215 and D-216 accept named items of that blueprint, not §9) and in Revision 1.3 (working reference). DEVELOPMENT-STATUS §B attributes it to D-173 and D-214, but neither row states it | **IMPLEMENTED** (one Laravel application); traceability gap §22 |
| P-14 | **Architecture is enforced mechanically where possible** (ratchet) | hexagonal baseline; PBDIGIT-348 | coverage is partial (§18) |
| P-15 | **Controlled legacy coexistence:** release-1 organisations are registry organisations on the ledger; "no legacy organisation can receive a registry entry in release 1"; no interim adapter over the legacy store; the cutover of existing organisations "stays outside release 1" | D-160, D-219 (1) | **no transition model is accepted**; the Principal deferred the position (2026-11-26) |

---

## 5. The 13 canonical bounded contexts

Responsibilities, ownership and exclusions are **as ratified in baseline v1.1 §3–§4 (D-214)**, summarised here. Implementation and enforcement are labelled separately. Production is **no** for every new-model context (DEVELOPMENT-STATUS §C).

| Context (D-214) | Class (D-211) | Owns (summary) | Never owns | Published contracts (accepted) | Implementation | Enforcement | Unresolved |
|---|---|---|---|---|---|---|---|
| **Identity** | Generic | Person, Account, login, sessions, `PersonRef` issuance and resolution, claims, bindings | membership, access, authority, organisation-local names | `PersonRef` (K-8); R-1 `ActingRef` | IMPLEMENTED (I-1 … I-4; D-327, D-365) | CI-WIRED static guards | I-6, I-7, recovery (ID-08), ID-07 |
| **Platform** | Generic | registry, database locator, status, service-operation grant record | the organisation's grants and business data | routing (open host) | IMPLEMENTED (D-235; D-288) | CI-WIRED static; behaviour LOCAL | production gates (O-1, D-288, PBDIGIT-351) |
| **Reference Geography** | Generic | official reference units, revisions, approvals, its stewardship roles | belonging, membership, authority, organisation units | `ReferenceUnitId` / `resolve` (K-9) [DEF] | IMPLEMENTED (G-0 … G-8; design closed D-267); no licensed data | CI-WIRED static | P-1, P-3 |
| **Organisation** | Supporting | person records and profiles, capacities, units, belonging, placement, workspace grants | membership, authority, the map | K-3, K-4 (`MembersOfScopeAsAt`, `BelongingWithAncestorsAsAt`) | **not implemented** (one published type; interim root unit supplied by Governance) | ratchet only | D-354 thin contact capability pending |
| **Membership** | Supporting | periods, terms, lifecycle acts, coverage, `inForce`, `suspended`, scheduled resignations | belonging, authority | C1 events, C2 `CoverageKnownAt` (K-1, K-2) | IMPLEMENTED: lifecycle after admission (S2, D-287); admission, import, read contracts not built | CI-WIRED static; behaviour LOCAL | DM-1 … DM-8 (§13) |
| **Governance** | **Core** | rules on file (incl. the participation rule), organs, positions, appointments, tenures, Resolutions, competence evaluations, DecisionLog | membership facts, the map | AuthorityCheck (K-5); push (K-6); `ParticipationRuleAsAt` (K-7) | IMPLEMENTED: S3-1a … S3-1d-2 (accepted, D-295 … D-362); **S3-1d-4 implemented and committed by Session A (`3659a0785`), not accepted** (§1.1 item 3) | CI-WIRED static; behaviour LOCAL | S3-1e; G-26b |
| **Deliberation** | Supporting | forums, posts, moderation acts, access decisions, motions before submission | belonging, authority, membership | — | not implemented | — | Q-D1 … Q-D5 |
| **Communication** | Supporting | series, issues, audience snapshots, delivery records, per-series opt-outs | audience facts, authority | — | not implemented (legacy newsletter frozen, D-310, D-312) | — | counsel (D-353) |
| **Contestation** | **Core** [DEF] | the Challenge and its lifecycle | another context's facts | `ChallengeRaised`, `ChallengeRouted` | IMPLEMENTED: election path only | CI-WIRED (Deptrac, PHPStan, GreenfieldCore) | U-1, U-6, G-26b, ARB Q4 |
| **Adjudication** | **Core** [DEF] | Determinations and remedies | Governance and Membership facts | `DeterminationIssued` | IMPLEMENTED: election path | CI-WIRED as above | D-212 change request; T-10 |
| **Election** | Supporting [DEF] | electorate, issuance, election committee and officers | membership, belonging | — | greenfield `app/Contexts/Election`; live legacy elsewhere (§14) | CI-WIRED (greenfield) | placement ADR PROPOSED |
| **Voting** | **Core** [DEF] | anonymous ballots (no voter link) | membership, identity linkage | — | no new-model context; live legacy voting | legacy anonymity test LOCAL only | [DEF] |
| **Finance** | Generic narrow [DEF] | payments, settlement (fee **rules**: Governance, D-220) | standing, eligibility | — | legacy only | — | [DEF] |

**Not contexts:** Authorization (a supporting service, BDR-07); Audit (a platform capability, BDR-09).

**Outside the 13 (implementation fact):** Shared (§8) and legacy modules (committees, legacy Geography, `Elections`, `app/Domain/*`, `Trust`). Their transition is deferred (P-15).

## 6. Context ownership and integration

**Ownership pairs that are never conflated** (baseline v1.1 §4, §4a):
- person ≠ membership;
- membership ≠ belonging;
- organisation units ≠ official units;
- an organ's decision ≠ a tribunal's determination;
- authority for an act ≠ recording its fact;
- a resignation ≠ a decision;
- an address never places a person (D-80).

**Integration relationships (ACCEPTED, baseline v1.1 §5) with their current state:**

| Relationship | Kind | Accepted contract | Implemented? |
|---|---|---|---|
| Identity → every context | conformist; provider-owned | `PersonRef`; R-1 | yes (I-4) |
| Platform → every context | open host | routing, `OrganisationContext` | yes |
| Platform → Identity | **consumer-owned port** + adapter | `IdentityBindings`, `SignedInAccount`, `ContactAccounts` | yes (adapters in Platform Infrastructure, D-363) |
| Membership → Organisation | published language | C1 events, C2 `CoverageKnownAt` | C2 yes; no consumer |
| Organisation → Communication, Deliberation | customer–supplier | K-4 (`MembersOfScopeAsAt` …), standing passed through at the same τ | no |
| Governance → Membership, Organisation, Communication, Deliberation | customer–supplier, pulled at the act | AuthorityCheck (K-5) | Governance side yes; **no consumer wired** (Membership's `AuthorityCheckPort` has interim and push implementations, none bound) |
| Governance → Membership | push; outbox → inbox, idempotent | K-6 (Resolution part; applied determination) | yes (push intake) |
| Governance → Communication, Deliberation | customer–supplier | K-7 `ParticipationRuleAsAt` | implemented by Session A (`3659a0785`), not accepted; no consumer |
| Contestation → Adjudication | published language (integration event) | `ChallengeRouted` | yes (election path) |
| Adjudication → Contestation, Election; → Governance | published language | `DeterminationIssued`; Governance applies effects | election path; Governance application [DEF] |
| Reference Geography → Organisation | published language | K-9 | [DEF] |
| Communication → mail provider | anti-corruption layer | provider interface | not built |

**Direction rules (ACCEPTED, D-210 §4):**
- Membership never reads Organisation;
- Communication and Deliberation never read Membership directly;
- Governance never reads the map;
- no shared persistence.

**Vocabulary used here, without adding rules:**
- a **consumer-owned port** is declared by the consuming context and implemented by an adapter;
- a **published contract** is a provider type on the published-language list;
- **integration events** cross contexts through the Shared outbox and inbox;
- **domain events** stay inside a context.

## 7. Hexagonal architecture (ACCEPTED: hexagonal baseline)

| Layer | Holds | May depend on | Rule |
|---|---|---|---|
| Domain | aggregates, entities, value objects, domain events, domain services | nothing outside itself and Shared's allowed types | **A-1:** no Laravel or Illuminate, Eloquent, `App\Models` or facades |
| Application | use cases, commands and queries, **ports**, DTOs, published answers | own Domain; Shared; published language | **A-2:** no facades, Eloquent or `App\Models` |
| Infrastructure | adapters (persistence, other contexts, providers), migrations, service providers | own Domain and Application; framework | — |
| Delivery (HTTP, console, jobs) | controllers, requests, resources | Application commands and queries; Eloquent **reads** | **A-4:** no Infrastructure or write-port imports, no raw SQL, no ledger table names |
| Across contexts | — | Shared and published language only | **A-3** (allow-list); **A-5** no shared `tenant` connection; **A-6** Shared is a closed list |

**Engineering guidance, not register rules** (`.claude/CLAUDE.md`):
- DTOs, not arrays, into Application;
- value objects for domain concepts;
- exceptions per layer;
- repositories only for aggregates;
- final Domain classes;
- route-model binding only on GET.

## 8. Shared technical library

- **Accepted statements:**
  - "**No shared kernel; no shared persistence** (RA)" (baseline v1.1 §5);
  - "**`Shared` is a technical library, never a shared domain kernel** (§6, enforced by A-6)" (hexagonal baseline, Principal ruling 1, 2026-11-13). Its revision 2 corrected revision 1's description of Shared as a shared kernel.
- **Reconciliation:** the two statements are consistent. Contexts may share **technical** infrastructure, but no **domain** model and no persistence.
- **Contents (IMPLEMENTED; closed list of 31 files, `tests/Architecture/baselines/shared-contents.json`):**
  - inbox and outbox machinery;
  - messaging (dispatcher, consumer resolution, provenance);
  - event base types (`DomainEvent`, `IntegrationEvent`);
  - `TenantAggregateRoot`;
  - the identifier value objects `TenantId` and `ActorId`.
- **The accepted baseline already classifies these types.** Hexagonal baseline §6 (the inventory behind ruling 1):
  - `TenantAggregateRoot` (with `DomainEvent` and `IntegrationEvent`): "generic technical base types";
  - `TenantId`, `ActorId`: "generic value types (identifiers)";
  - "genuine shared business concepts: **none found**".

  This reference **reports** that classification. It does not re-decide it. *(Revision 1 of this candidate raised it as an open Principal question; that was unnecessary and is withdrawn.)*
- **Enforcement limits** (§18): A-6 checks that the file list is closed. It does not check what a listed file means. Whether a future change adds business meaning to a listed type is a review matter, not something A-6 can see.

## 9. Tenancy and data architecture

| Element | Source | State |
|---|---|---|
| central database: registration, Account, sessions, registry, account↔organisation association, shared reference data | **D-164** | IMPLEMENTED (Identity, Platform, Reference Geography) |
| each organisation's own database: all its business data | **D-164**; one cluster, per-organisation databases: **D-219 (4)** | IMPLEMENTED for Membership and Governance (`config/organisation_routing.php:21-25`) |
| registry organisations use the ledger; derived source of truth; no stored flag | **D-219 (1)** | IMPLEMENTED |
| `OrganisationConnectionFactory`: one connection name per organisation, never re-pointing a shared name; request and job middleware set the `OrganisationContext` | **D-222** | IMPLEMENTED |
| routing and isolation accepted (T-1 … T-26) | **D-235** | LOCAL (PostgreSQL cluster) |
| release 1 serves only organisations whose authoritative store is the ledger; new organisations start on the ledger; **no interim adapter over the legacy store**; existing organisations join "after their cutover (gate C-1 … C-10)" | **D-160** | — |
| "**no legacy organisation can receive a registry entry in release 1**"; the cutover of existing organisations "**stays outside release 1** and may need stored state then" | **D-219 (1)**, which narrows D-160's "after their cutover" for release 1 | IMPLEMENTED (L-2 refusal, `FoundOrganisation.php:44-45`) |
| **storage of Contestation and Adjudication** | baseline v1.1 §1: **UNRESOLVED (U-1)**; Election and Voting [DEF] | **current arrangement (evidence, not accepted architecture):** migrations registered with the central migrator (`ContestationServiceProvider.php:57`, `AdjudicationServiceProvider.php:73`, `ElectionServiceProvider.php:52`) |
| the **cutover gate C-1 … C-10** (2026-10-09) | **historical.** Its document is a "PLAN + DECISION REQUEST … Nothing is ratified or accepted". D-160 and D-219 **cite** it, but no decision adopts its conditions. It assumes one shared database (superseded by D-164 and D-219 (4)) | **not a plan, not a policy, not an implementation guide.** Only the C-1 idea survives, in D-219's derived form |
| **the transition model** for existing organisations (incl. those running elections) | **UNRESOLVED**: no accepted model; the Principal deferred the position (2026-11-26) | none |

## 10. Identity and organisation-local identity

| Concept | Owner | Source |
|---|---|---|
| **Account** (a login; in G-0 a legacy `users` row, transitional) | Identity | D-226; D-244 |
| **canonical Person** (id, `mergedInto`) | Identity | INV-ID-1; D-75 |
| **organisation-local `PersonRef`** (one per organisation per local entry; opaque; resolvable only by Identity) | Identity issues; the organisation holds it | D-75, D-113; INV-REF-1, INV-REF-2 |
| **binding** (R of O ↔ Person; by claim redemption only; immutable) | Identity | D-113, D-200; INV-BND-1 … 3 |
| **acting reference R-1** (session → Account → canonical Person, incl. merged predecessors → O's R; Bound / NotBound / Ambiguous / Unavailable; no minting, e-mail or cache) | Identity | I-TDD-02 §7, §18; D-363, D-365 |
| **organisation-local personal data and contact address** | **Organisation** (the person's profile) | D-75, D-101; newsletter delivery address D-354 |
| **login address**: it authenticates its holder only, the sole exception being account-security notices | Identity | D-102 (ownership, verification); INV-ID-3 (I-TDD-02); D-179 (the exception) |
| **membership record** | Membership | D-163 |
| **authority to act** | Governance | D-167 |

**The organisation's contact address is not the login address** (D-354, D-102). XD-3 (D-75) and I-4 (D-363 … D-365) are not reopened.

## 11. Governance

- **Owns** legitimacy and authority facts: rules on file, organs, offices, appointments, tenures, Resolutions and parts, competence evaluations, DecisionLog (baseline v1.1 §3).
- **Contracts:**
  - AuthorityCheck (K-5), answering with a citation, or Unknown at the knowledge boundary or without a basis (D-357 … D-362);
  - push of Resolution parts (K-6);
  - participation rule (K-7: S3-1d-4 committed by Session A, `3659a0785`, not accepted).
- **Temporal semantics:** "close, then read"; earlier knowledge refused (D-357); term basis stored (D-358).
- **Accepted policy awaiting numbers:** the challenge policy (PG-1 … PG-4, PG-13, G-30 … G-34, G-26a), PBDIGIT-400.
- This reference **does not gate or alter S3-1d-4**.

## 12. Membership

- **Owns** formal membership over time: an append-only ledger, lifecycle acts, coverage, `inForce`, `suspended`, scheduled resignations; corrections as new facts (RA; D-163, D-177, D-287).
- **Boundaries:** never reads Organisation; authority from Governance (K-5); receives Governance parts by push (K-6); no shared persistence.
- **Accepted, not built:** admission and import (D-341 … D-346, D-355); member read contracts (MEM-12).
- **M-S1** (the member read contract) is **not authorised** and outside the current first-value-increment critical path unless the Principal changes that (`docs/publicdigit/membership/architecture/2026-11-26-m-s1-my-membership-read-contract.md`, PROPOSED).
- **DM-1 … DM-8** (first entry route, register attestation, import errors, joining vs migration, onboarding orchestration, `manage-claims` holder, time zone, registration date) **remain open**. They are listed in Session A's first-value-increment candidate, which is itself not accepted. **Not resolved here.**

## 13. Reference Geography

- **A reference-data context (Generic, D-211):** official units with identity minted once; insert-only bitemporal claims with evidence; a steward roster; four-eyes approval; candidates and objections; M49 regions; neutral countries; CLDR names (D-31, D-81 … D-93, D-226 … D-232). The design gate is closed (D-267).
- **Separate from** organisation units, coverage references, addresses and belonging (baseline v1.1 §4a), and **from jurisdiction and competence, which are Governance's**. Governance never reads the map (D-210 §4).
- **Use by organisations is a later release** (D-147). Release-1 member geography runs on the legacy Geography (D-284).
- **Data sources and licences: P-3, open.** No licensing conclusion is part of this reference.

## 14. Election and Voting

- **Election and Voting are distinct contexts** (D-214); both [DEF] in the new model (D-146).
- **Live production:** the legacy election and voting implementation (D-289), with no voter↔vote linkage.
- **Greenfield Election** exists (`app/Contexts/Election`) without a user path.
- **Code placement** for the live election is governed by a **PROPOSED** ADR (`ADR_20260813_1722`), although tests already treat it as settled (§22).
- **Legacy duplication is not treated as a violation** while the transition is deferred (P-15).

## 15. Contestation and Adjudication

- **Contestation** carries and routes a challenge; **Adjudication** issues the determination; **Governance applies authorised effects**, and Adjudication never writes them (baseline v1.1 §3, §5; D-202 item 8, D-212).
- **Accepted published language:** `ChallengeRaised`, `ChallengeRouted`, `DeterminationIssued`.
- **Built:** the election path only. **Not extended** to non-election challenges without accepted decisions (U-6, G-26b, ARB Q4, PBDIGIT-181).
- **Storage: U-1, UNRESOLVED** (§9).

## 16. Audit, evidence and temporal integrity

| Aspect | Accepted | Per-context reality |
|---|---|---|
| history and correction | append-only; corrections are new facts; a pending challenge changes nothing (RA §9; D-71, D-202, D-206) | Membership ledger; Governance DecisionLog; Reference Geography insert-only claims |
| knowledge time | answers "at t as known at τ"; refusal beyond the boundary | Membership C2 (D-287); Governance (D-357); Reference Geography (v3.11) |
| provenance and basis | decision basis stored | Governance (D-340, D-358); Reference Geography evidence (D-82, D-227) |
| audit | a platform capability (BDR-09); **scope and ownership UNRESOLVED** (Q-BR5) | election evidence-preservation window only (ARB 2026-07-25) |

**Not prescribed:**
- **no universal event sourcing;**
- **no common clock or temporal abstraction across contexts;**
- the outbox is a delivery mechanism, not the audit record.

## 17. Modular monolith and technology

- **One Laravel 12 application** (`composer.json`; accepted ADR `ADR_20261015_2346`), Vue 3 + Inertia 2 frontend, PostgreSQL.
- **Contexts are namespaces** under `app/Contexts/*` with their own service providers.
- **In-process integration** through ports and adapters and the Shared outbox and inbox.
- **Per-organisation migration paths** for Membership and Governance; central for the rest.
- **No microservices and no distributed messaging infrastructure.** This describes the IMPLEMENTED system and the proposals (blueprint §9 [P]; Revision 1.3). **No accepted decision stating "modular monolith" was found** (P-13; §22). D-173 accepts the bounded contexts and ownership model, not a deployment model.

## 18. Architectural enforcement

**Accepted rule ≠ implemented ≠ mechanically checked ≠ verified result.** Detail: `docs/publicdigit/architecture/reviews/2026-11-26-architecture-baseline-enforcement.md` and the conformance review §18–§19.

For each rule, seven questions are kept apart:
1. Does a guard exist?
2. Is it wired to CI?
3. Is its scope known?
4. Was it executed?
5. Was the result inspected?
6. Does it detect the intended violation?
7. Is it comprehensive?

**In this reference, (4), (5) and (6) were not established by Session C for any rule.**

| Rule | Source | Guard exists | CI-wired (trigger) | Scope known | Executed / result inspected | Detects the violation? | Comprehensive? | Status |
|---|---|---|---|---|---|---|---|---|
| A-1 … A-6 | hexagonal baseline | yes: `ArchitectureRatchetTest` (206 recorded debt entries; ceilings 206 and 273) | yes: any push and PR (`architecture-ratchet.yml`); PR or main (`greenfield-merge-gate.yml`) | yes: all `app/Contexts`, `routes`; not `app/Domain/*` | no | not verified | **no**: string class names and Eloquent writes are declared blind spots; proves "no new" violations only | **GUARD EXISTS; CI-WIRED; PARTIALLY ENFORCED** |
| per-context boundaries (Identity, Platform, Membership, Governance, Reference Geography; single writers; routing) | decisions in §5 | yes: `tests/Architecture/*` (static scans) | yes: PR or main | per test | no | **reported only for `IdentityActingRefGuardTest`** (two planted faults, per Session A's accepted I-4 review, D-365; not re-checked) | no (static text scans) | **GUARD EXISTS; CI-WIRED; NOT VERIFIED** |
| dependency layering | hexagonal baseline | yes: Deptrac | yes: PR or main | **Contestation, Adjudication, Election, Shared only** | no | not verified | no | **PARTIALLY ENFORCED** |
| static typing | — (engineering practice) | yes: PHPStan max | yes: PR or main | three contexts | no | not verified | no | **PARTIALLY ENFORCED** |
| tenancy and ledger behaviour (T-1 … T-26, knowledge boundary) | D-235, D-287, D-357 | yes: PostgreSQL suites (`phpunit.membership-pg.xml`) | **no** | yes | results reported in acceptance acts (e.g. D-235), not re-checked | not verified | no | **GUARD EXISTS; NOT ENFORCED IN CI** |
| greenfield anonymity | P-10 | yes: GreenfieldCore token scan | yes: PR or main | Contestation, Adjudication, Election, Shared messaging | no | not verified | no (token list) | **CI-WIRED; PARTIALLY ENFORCED** |
| legacy vote anonymity | P-10 | yes: `tests/Feature/VoteAnonymityTest.php` | **no** | legacy `votes` | no | not verified | no | **GUARD EXISTS; NOT ENFORCED IN CI** |
| legacy tenancy scoping; CLAUDE.md Rules 3, 4, 6, 8, 9, 10 | guidance | no | — | — | — | — | — | **NOT ENFORCED** |

**Branch note (NOT VERIFIED beyond configuration):**
- the merge gate runs on pull requests;
- `election-flow-updated` is 233 commits ahead of its remote and no pull request was checked;
- two legacy workflows mask failures (`|| true`).

## 19. Architecture gap classification (from the conformance review §20; preserved)

| Class | Items |
|---|---|
| Architectural deviation (confirmed) | **none in new-model code** |
| Planned / not yet due | Organisation, Communication, Deliberation (D-351 steps 3–6) |
| Integration gap (planned) | Membership AuthorityCheck not wired to Governance (S3-1e) |
| Test-coverage gap | new contexts' unit, feature and PostgreSQL suites and legacy anonymity not in CI |
| Enforcement gap | Deptrac and PHPStan scope; no per-pair A-3 matrix; guidance rules unchecked; failure masking |
| Unresolved decision | U-1 storage; audit ownership; I-6 placement in D-351 |
| Documentation / traceability gap | hexagonal baseline (and its Shared ruling) not in the register; **modular monolith has no accepted source**; **product positioning recorded only in MEMORY and DEVELOPMENT-STATUS, not the register**; baseline v1.1 header; repository `CLAUDE.md` overview; ADR-008; PROPOSED election-placement ADR; Reference Geography Generic vs proposed Supporting; S3-1d-4 go not recorded (observation) |
| Legacy duplication | committees ×3, legacy Geography, three election homes, `Trust`, dangling namespaces |
| Security finding | plaintext credential in CI workflow files (separate task) |
| Product reachability gap | no complete new-model journey (§21) |
| Not verified | test and CI results; frontend baseline status; production configuration |

## 20. Architecture evolution: subordinate guidance only (not accepted architecture)

The Principal's working interpretation from the Architecture for Flow review is ***"simple scope per increment; never simplified integrity."*** **It is not an accepted rule.** Neither Gall's Law, Team Topologies nor Wardley mapping is an architecture-governance requirement. Read with that standing, the useful reading for future increments is:
- keep every accepted principle in §4 intact;
- narrow scope (one organisation configuration, the root unit (D-114), the minimum screens), not rules;
- let a vertical increment span contexts only through accepted contracts;
- prefer building a capability when a journey needs it (as with S3-1d-2 and D-354).

**No sequence change; D-351 governs.**

## 21. Product reachability (analytical; nothing selected)

| Journey (analytical) | Architecture established | Architecture implemented | Capability reachable | Production-ready |
|---|---|---|---|---|
| SJ-A: found an organisation; first officer enters | yes | mostly (registry, founding, I-4) | **no** (I-6) | no |
| SJ-B: admit or import; member sees standing | yes | ledger and AuthorityCheck (Governance side) | no (admission, import, MEM-12, S3-1e) | no |
| SJ-C: editor sends a newsletter | yes | editor AuthorityCheck (D-362) | no (Communication, contact capability, SJ-B) | no (counsel, D-353) |
| SJ-D: a challenge is determined | partly (election only) | election path | election path only | no |

**A missing journey is a delivery gap, not an architecture defect.**

## 22. Documentation reconciliation (observations; nothing edited; none is an accepted action)

| Document | Current standing | Finding | Classification | Who would act (if authorised) |
|---|---|---|---|---|
| Strategic DDD Baseline v1.1 | ratified (D-214) | header :5 says "PROPOSED"; ratification only in the note at :357 and the register | **confirmed factual inconsistency** | document owner (status note) |
| Hexagonal DDD baseline | accepted 2026-11-13 (its header; PBDIGIT-348 DONE) | no register row; holds the Shared ruling | **missing traceability** | Principal (register) |
| product positioning (MEMORY; DEVELOPMENT-STATUS §A) | Principal statement 2026-11-16 | no register row; DEVELOPMENT-STATUS cites D-100, which defines "organisation" | **missing traceability** | Principal (register, if wanted) |
| DEVELOPMENT-STATUS §B "Modular monolith … D-173, D-214" | living status | neither row states a modular monolith; the statement lives in blueprint §9 [P] and Revision 1.3 | **missing traceability** | no formal decision (Principal, Q-2); correcting DEVELOPMENT-STATUS's attribution is reserved for separate authorisation |
| S3-1d plan :139; `CONTEXT-publicdigit.md` :22 | plan; context file | say S3-1d-4 "not authorised", while the Principal states a go | **missing traceability** (observation) | Principal / Session A; not Session C |
| `docs/adr/ADR-008-geography-domain-consolidation.md` | "Accepted" (2026-05) | presents the legacy Geography as the governed platform (:14); conflicts with D-80, D-226, baseline v1.1 §4a | **Principal decision required** | Principal |
| `ADR_20260813_1722` (election placement) | PROPOSED (:3) | tests rely on its placement (`VotingEntitlementSinglePointTest.php:38-40`) | **Principal decision required** | Principal |
| repository `CLAUDE.md` overview | runtime guidance | "Voting Platform" (:1), "election management and voting platform" (:5), "Laravel 11" (:125); status tables | **outdated documentation** | document owner |
| `ADR-004`; `Certified_Strategic_Architecture_Landscape_v1.0.md` | pre-register | other context counts (reported, not re-read) | **historical document requiring contextual annotation** | document owner |
| business case (`docs/publicdigit/business_case/*`) | 2026-10-19 | voting-platform positioning | **outdated documentation** | document owner |
| DEVELOPMENT-STATUS §B context list | living | 9 contexts as pointers | **outdated documentation** (minor) | document owner |
| Revision 1.3; superseded revisions; old context map | working reference / historical | — | **no action justified** | — |
| **Session C's `publicdigit-architecture-baseline-v1.0-candidate.md`** | superseded; **archived 2026-11-26** (`docs/publicdigit/architecture/archive/2026-11-26-publicdigit-architecture-baseline-v1.0-candidate-superseded.md`) | competing baseline name | **historical document requiring contextual annotation** (archived 2026-11-26) | separately authorised reconciliation |

## 23. Unresolved architectural matters (questions only the Principal can answer)

**Principal direction of 2026-11-26** (recorded here for traceability; **final acceptance followed on 2026-11-26**, see §1):

1. **Q-1 Acceptance: accepted in principle, then ACCEPTED (2026-11-26) as a subordinate navigational reference** as a navigational and explanatory reference, subordinate to the register, D-214, accepted context designs, ADRs and engineering baselines. It is not an implementation gate. **Final acceptance follows the Principal's review of this exact file.** Whether and how to record it in the register is the Principal's decision.
2. **Q-2 Modular monolith: no new formal decision.** It is described as **current architectural practice and implementation** (P-13, §17), not as an accepted binding rule, and it is not attributed to D-173 or D-214.
3. **Q-3 Superseded candidate: archived 2026-11-26 on the Principal's authorisation**: preserve its content, mark it as superseded or withdrawn, and point to this reference. Done: original content preserved, archive notice added.

*Withdrawn from revision 1:* the question on the Shared identifier types, which the accepted hexagonal baseline §6 already classifies (§8).

**Observations, not questions:** the S3-1d-4 go is not yet recorded (§1.1 item 3). Recording it is for the Principal and Session A, outside this reference.

**Already owned elsewhere, not repeated:**
- U-1 and audit ownership (ARB);
- I-6 placement;
- DM-1 … DM-8 (Session A's candidate);
- CI scope and the credential (conformance review Q-4, Q-5);
- the hexagonal register row (conformance review Q-2);
- the transition position (deferred).

## 24. Traceability references

- **Register rows:** D-1a, D-31, D-57 … D-61, D-71, D-73, D-75, D-79 … D-93, D-100 … D-103, D-110, D-113, D-114, D-146, D-147, D-150 … D-153, D-157, D-158, D-160 … D-168, D-170, D-173, D-177, D-179, D-193, D-200, D-202, D-206, D-208, D-210 … D-214, D-216, D-218 … D-220, D-222, D-226 … D-232, D-235, D-244, D-267, D-279 … D-291, D-295 … D-365.
- **Documents:** Strategic DDD Baseline v1.1; hexagonal baseline; I-TDD-02 rev 12; Revision 1.3 (subordinate); the conformance review and its enforcement inventory; Session A's first-value-increment v2 candidate (for DM-1 … DM-8 only).
- **Code (evidence):** `config/organisation_routing.php`; the context service providers; `tests/Architecture/*`; `tests/Architecture/baselines/*.json`; `deptrac.yaml`; `phpstan-greenfield.neon`; `phpunit.xml`; `.github/workflows/*`.

## 25. Evidence limitations and acceptance requirements

- **Limitations:**
  - no test, CI result, production configuration or credential was examined;
  - facts are taken from the conformance review, which states which claims it re-checked directly;
  - newly checked for this reference: repository status, HEAD and worktrees; the S3-1d-4 record state; the DM-1 … DM-8 source; the M-S1 status;
  - the frontend baseline's standing is not re-verified.
- **Acceptance:** accepted by the Principal on 2026-11-26 as a subordinate navigational reference (§1). Q-2 and Q-3 have Principal direction (§23).

  Document corrections (§22) need **separate** authorisation after acceptance.
- **Not done:** no code, test, guard, CI, migration, tenancy, configuration, credential, ticket, backlog, register, ADR, DEVELOPMENT-STATUS, CLAUDE.md, session-log or other-session change. No staging, commit, push or merge. Session A's S3-1d-4 work, worktree and branch were not touched.

## 26. Validation note (revision 2)

**Read directly in this validation:**
- the register rows of D-1a, D-58, D-71, D-75, D-80, D-100 … D-102, D-113, D-114, D-146, D-147, D-160, D-164, D-166, D-167, D-173, D-179, D-202, D-206, D-210, D-215, D-216, D-218, D-219 (1) and (4), D-222, D-226, D-235, D-244, D-284, D-287, D-289 … D-291, D-311, D-340, D-352 … D-358, D-360, D-362 … D-365;
- hexagonal baseline :1-14 and §6;
- baseline v1.1 :5, §2, §3, §4, §5;
- DEVELOPMENT-STATUS §A, §B;
- the blueprint's status and §9;
- `Architecture_Handover_Release_2.0.md:33` (ADR-T11);
- the cutover-gate status line;
- the Organisation file count; the S3-1d plan :139 and `CONTEXT-publicdigit.md` :22;
- the migration registrations and workflow configuration (conformance review, re-checked earlier the same day).

**Inherited from the conformance review and not re-read here:** per-test descriptions; ratchet class counts; the frontend baseline's status; ADR-004 and Landscape contents; the "RA" text.

**Material corrections in revision 2:**

| # | Revision 1 said | Correction | Source |
|---|---|---|---|
| 1 | positioning = D-100 | positioning is a Principal statement (2026-11-16, MEMORY and DEVELOPMENT-STATUS §A); D-100 defines "organisation" | D-100 row |
| 2 | "geography-based platform" excluded by D-80, D-147 | excluded by the DEVELOPMENT-STATUS §A wording note, which cites D-80, D-147 and Revision 1.3 C-7; D-80 itself is about address ≠ committee structure | D-80 row; DEVELOPMENT-STATUS §A |
| 3 | modular monolith: D-173 | **no accepted source found**; blueprint §9 is [P], and D-215 and D-216 accept other items | D-173, D-215, D-216 rows; blueprint :262-265 |
| 4 | login address "account security only": D-102, D-179 | the rule is INV-ID-3 (I-TDD-02); D-179 is its narrow exception; D-102 covers ownership and verification | D-102, D-179 rows |
| 5 | Shared identifier types: an open Principal question | the accepted hexagonal baseline §6 already classifies them as generic technical types; the question is withdrawn | hexagonal baseline §6 |
| 6 | the cutover gate as "historical evidence only"; D-160 "join after cutover" | stated precisely: the gate is a never-adopted plan; D-219 (1) excludes legacy organisations from release 1 and keeps the cutover outside it; the transition model is unresolved | gate :7; D-160, D-219 rows |
| 7 | enforcement statuses | the seven enforcement questions separated; only `IdentityActingRefGuardTest` has (reported) detection evidence | conformance review; D-365 |
