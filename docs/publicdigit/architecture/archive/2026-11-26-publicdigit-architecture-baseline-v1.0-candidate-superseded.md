> **ARCHIVED — SUPERSEDED — NEVER ACCEPTED (2026-11-26).** This was Session C's first draft of an "Architecture Baseline v1.0 candidate". It was **never accepted** and **never an architectural authority**; it is **not** a second architecture baseline. Its navigational successor is the accepted *PublicDigit Architecture Reference* (`docs/publicdigit/architecture/publicdigit-architecture-reference-candidate.md`), with its evidence in the conformance review (`docs/publicdigit/architecture/reviews/2026-11-26-architecture-conformance-and-traceability-review.md`). Several statements below were later corrected there (e.g. the shared-kernel contradiction, the Membership authority wiring, the storage finding). Archived on the Principal's authorisation; the original text below is **unchanged** (it was first committed at this path, then this notice was added).

---

# PublicDigit Architecture Baseline v1.0: CANDIDATE

## 1. Status, purpose and authority

| | |
|---|---|
| **Status** | **CANDIDATE: not accepted.** Principal acceptance is a separate decision. Until then this document **decides nothing**, and every rule in it holds only by virtue of the source it cites. |
| **Date / author** | 2026-11-26 · Claude (Opus 5.5), Session C, with four read-only research sub-agents of the **same model family** (enforcement inventory; context profiles; document reconciliation; earlier rounds' research). **Not an independent or external review.** |
| **Commission** | Principal Commission "Establish PublicDigit Architecture Baseline v1.0 (Candidate)", 2026-11-26 |
| **Repository** | `election-flow-updated`, HEAD `9714d7be6` (I-4 merged as `b8f9ff667`, accepted by D-365) |
| **What it is** | **an index and consolidation** of the accepted architecture: each rule points to its authoritative source, shows its implementation and its enforcement, and names the gaps |
| **What it is not** | not a new source of rules; not a redesign; not a status file (DEVELOPMENT-STATUS stays the status source); not a replacement for the ratified Strategic DDD Baseline v1.1 (D-214) or the hexagonal baseline |
| **Supporting document** | `docs/publicdigit/architecture/reviews/2026-11-26-architecture-baseline-enforcement.md`: the full enforcement inventory (tests, Deptrac, ratchet, CI) |
| **Labels** | **FACT** (accepted decision or repository evidence) · **INFERENCE** · **GAP** · **UNRESOLVED** (needs Principal direction) · **PROPOSAL** · **IMPLEMENTED** · **ENFORCED** (automated check, with where it runs) |

**Authority order where sources differ:**
1. accepted Principal decisions (the register, `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md`);
2. ratified baselines (D-214) and accepted designs;
3. accepted engineering baselines (hexagonal, frontend);
4. working references (Revision 1.3, D-290: never authoritative);
5. code and tests (evidence of implementation, never authority).

**This candidate is at most level 3 once accepted, and never above the register.**

### 1.1 Disagreements with the commission (written first)

1. **Positioning wording.** §4.1 of the commission asks for "the constitutional, geography-based governance platform". **The accepted positioning forbids that phrase.** "Geography-based governance platform" is *not* used (D-80, D-147; DEVELOPMENT-STATUS §A); the Principal's wording since 2026-11-16 is "a digitalisation platform for organisations and political parties, with online voting as one option" (D-100; MEMORY). This document uses the accepted wording.
2. **Name and versioning.** A ratified **Strategic DDD Baseline v1.1** exists (D-214). A document called "Architecture Baseline **v1.0**" next to it invites confusion about which is newer. **UNRESOLVED (naming), §25 Q-1.**
3. **Commit.** The commission forbids staging and commit, which overrides the standing "commit at each step" instruction.
4. **Correction to Session C's Round 3 (G-07).** Round 3 said CI "does not cover the new contexts". **More precisely:** the **static architecture guards** for all contexts (`tests/Architecture`, the A-1 … A-6 ratchet) **do run in CI on every pull request** (`greenfield-merge-gate`). What does **not** run in CI are the new contexts' **behavioural unit, feature and PostgreSQL suites**. Since this branch has no pull request, and a push to it triggers only the ratchet, current work is in practice verified by CI only through the ratchet. See §19.

---

## 2. Architecture overview

```
                    ┌──────────────── central database (D-164) ────────────────┐
                    │ Identity · Platform (registry, routing) · Reference Geo. │
                    └──────────────────────────────────────────────────────────┘
  request ─▶ Platform entry (I-4: account bound?) ─▶ OrganisationContext ─▶ one connection per organisation (D-222)
                                                                │
                    ┌──────────── each organisation's own database (D-164, D-219 (4)) ───────────┐
                    │ Membership ledger · Governance (S3) · [Organisation] · [Communication] ·    │
                    │ [Deliberation] · [Election, Voting, Finance: DEF]                          │
                    └────────────────────────────────────────────────────────────────────────────┘
  contexts talk through: published language (events, answers) · consumer-owned ports with adapters · outbox → inbox
  inside each context:   Domain (pure) ← Application (ports) ← Infrastructure (adapters) ← delivery (HTTP/console)
```

- A **modular monolith** (D-173) of **13 canonical bounded contexts** (D-214).
- **Hexagonal inside each context** (hexagonal baseline).
- **Authority only from the organisation's competent acts** (D-1a, D-167).
- **Organisation data in the organisation's own database** (D-164).

Brackets mark contexts with no implementation yet (§5).

---

## 3. Product and architectural purpose

**Positioning (FACT):** a digitalisation platform for organisations and political parties, with online voting as one option (D-100; Principal 2026-11-16). **Not a voting platform, and not a geography-based governance platform** (D-80, D-147).

**Business problem (FACT, baseline v1.1 §1):** a self-governing membership organisation must run its people, structure, membership, decisions and communication **under its own written rules**, and must be able to prove later who was authorised, under which rule, on what evidence, and when that became known.

**Differentiators (FACT, D-211):**
1. legitimacy under the organisation's own rules;
2. trustworthy anonymous voting [DEF];
3. independent correction of decisions [DEF].

| Architectural purpose | Why the architecture must carry it | Source |
|---|---|---|
| legitimate organisational action | every act needs a competent actor; **silence means the act waits** | D-1a, D-167, D-291 |
| competence and authority | Governance answers "may this person act, under which rule"; nobody else | D-157, D-208, D-362 |
| membership standing | one authoritative ledger; standing "as known at τ" | D-163, D-177, D-287 |
| anonymous, trustworthy elections | no voter↔vote linkage | ADR-T11; CLAUDE.md invariant; D-211 |
| contestation and adjudication | correction by a competent body; determinations applied, never re-decided | D-202 item 8, D-212; PG-1 … G-34 (recorded, pending numbers) |
| evidence and auditability | provable afterwards; history never rewritten | D-287; DecisionLog (S3-1c, D-340) |
| organisation-specific governance | each organisation's rules; the platform decides nothing for it | D-311, D-166 |
| geography versus jurisdiction | the official map is shared reference data; **jurisdiction and competence belong to Governance** | D-31, D-80, D-93, D-147 |
| privacy and identity separation | one Person, a different opaque reference per organisation; nothing central about membership | D-75, D-110, D-113, D-164 |

---

## 4. Strategic DDD baseline (references, not restated)

- **Subdomain classes (FACT, D-211; baseline v1.1 §2):**
  - **Core:** Governance; Voting [DEF]; Contestation and Adjudication [DEF].
  - **Supporting:** Membership, Organisation, Election lifecycle [DEF], Deliberation, Communication.
  - **Generic:** Identity, Platform, Reference Geography, mail delivery (bought).
  - "Supporting" does not mean low integrity.
- **13 canonical contexts (FACT, D-214; baseline v1.1 §3):** Identity · Platform · Reference Geography · Organisation · Membership · Governance · Deliberation · Communication · Contestation · Adjudication · Election · Voting · Finance.
- **Product areas are delivery groupings, not contexts** (Principal clarification 2026-11-22). The areas are Identity, Geography, Organisation, Membership, Forum and Newsletter.
- **Not contexts:** Authorization (a supporting service owning no truth, BDR-07); Audit (a platform capability, BDR-09).
- **Ownership and the "never conflated" pairs:** baseline v1.1 §4 and §4a (person ≠ membership; membership ≠ belonging; organisation units ≠ official units; decision ≠ determination; authority ≠ recording; resignation ≠ decision).
- **Relationships and contracts:** baseline v1.1 §5. **Direction rules (D-210 §4):**
  - Membership never reads Organisation;
  - Communication and Deliberation never read Membership directly (they use K-4 and K-7);
  - Governance never reads the map;
  - "no shared kernel; no shared persistence" (see GAP-07).

---

## 5. The 13 canonical bounded contexts

Responsibility and ownership: FACT from baseline v1.1 §3 and §4. Implementation: FACT from the code at HEAD. Enforcement: FACT from the enforcement inventory. Statuses come from DEVELOPMENT-STATUS; **production is "no" for every new-model context.**

| Context | Class | Accepted responsibility (owns) | Never owns | Published contracts / ports (implemented) | Implementation (code) | Enforcement | Key decisions | Known gaps |
|---|---|---|---|---|---|---|---|---|
| **Identity** | Generic | Person, Account, login, sessions, `PersonRef` issuance and resolution, claims, bindings | membership, access, authority, organisation-local names | `ClaimRedeemed`, `BindingRefused`; `ActingRef` / R-1 and `SessionActorRefs` (I-4); `ActingContextRef` | `app/Contexts/Identity` (61 files); I-1 … I-4 accepted for development and test (D-327, D-365); production no (D-244) | `PlatformIdentityBoundaryTest`, `IdentityG0ArchitectureTest`, `IdentityActingRefGuardTest`, `IdentityBindingSingleWriterTest`; ratchet | D-75, D-113, D-200, D-225, D-226, D-244, D-363 … D-365 | bootstrap claim (I-6), claim-first registration (I-7), recovery (ID-08); social sign-in removal (ID-07) |
| **Platform** | Generic | organisation registry, database locator, status, service-operation grant record | the organisation's grants and business data | `RoutedOrganisation`, `RoutedOrganisationConnection`; ports `IdentityBindings` (real adapter since I-4), `SignedInAccount`, `ServedOrganisationRepository`, provisioning, migration approval | `app/Contexts/Platform` (112); routing and isolation accepted (D-235); migration control (D-288) | `OrganisationRoutingDefaultConnectionTest`, migration-set, queue, entry-path tests; ratchet A-5 | D-173, D-185, D-193, D-219, D-222, D-235, D-288 | signed baseline, restore drills (PBDIGIT-351), Owner O-1 |
| **Reference Geography** | Generic | official reference units, revisions, approvals, its stewardship roles | belonging, membership, authority, the organisation's units | `GeographyReadModel`, `Place`, `Resolution`, `Knowledge`, `PublicationEntry` … (`Application/Published`) | `app/Contexts/ReferenceGeography` (161); G-0 … G-8, G-M2; design closed (D-267); **no licensed data loaded; no external consumer of the write side** | domain purity, `ReferenceGeographyNoBypassTest`, `ReferenceGeographyPublishedContractTest` | D-31, D-81 … D-93, D-226 … D-232, D-267 | P-1 (Owner), P-3 (sources); classification tension (GAP-10) |
| **Organisation** | Supporting | organisation-local person records and profiles, capacities, units, belonging and placement | membership, authority, the official map | `RootUnitIdentity` only | **1 file**; Governance supplies `InterimRootUnitsAsAt` (interim) | ratchet only | D-79, D-80, D-106, D-114, D-142, D-207, D-354 | K-3, K-4 (`MembersOfScopeAsAt`) not built; contact capability (D-354) not built |
| **Membership** | Supporting | periods, terms, Admit / Renew / Suspend / Restore / End / Annul / Void / Correct, coverage, `inForce`, `suspended`, scheduled resignations | belonging, authority | `CoverageKnownAt*`, `MembershipCoverageResolved`; push intake (`ApplyPushedPart`); port `AuthorityCheckPort` | `Membership/*/Organisational`; S2 accepted with conditions (D-287); per-organisation DB; **no route reaches the ledger**; **`AuthorityCheckPort` is answered by a Membership-local interim (`InterimRoleAuthority`), not yet by Governance** | `MembershipLedgerIsolationTest`, `MembershipElectionBoundaryTest`, `MembershipPlatformBoundaryTest`, `TenantIdEnforcementTest`, `MembershipDecisionCreationTest` … | D-73, D-160, D-163, D-177, D-219, D-287, D-341 … D-346 | admission journey (MEM-07), import (PBDIGIT-401), read contracts (MEM-12), S3-1e wiring |
| **Governance** | **Core** | rules on file, organs, positions, appointments, tenures, Resolutions, competence evaluations, DecisionLog | membership facts, the map | `AuthorityAnswer`, `AuthorityVerdict`, `GovernanceFactRecorded`; ports for repositories, knowledge boundary, functional offices | `Governance/*/Organisational`; S3-1a … S3-1d-2 accepted (D-295 … D-362); per-organisation DB | Governance Domain/Organisational/API purity; `GovernanceReconstitutionGuardTest`; ratchet (47 A-3 debt entries, mostly legacy) | D-1a, D-157, D-167, D-208, D-216, D-291, D-347, D-357 … D-362 | S3-1e (Membership's authority answer); review arrangements (G-26b) |
| **Deliberation** | Supporting | forums, posts, moderation acts, access decisions, motions before submission | belonging, authority, membership | — | **none** | — | D-50 … D-56, D-150 … D-153 | not started (D-351 step 6) |
| **Communication** | Supporting | series, issues, audience snapshots, delivery records, per-series opt-outs | audience facts, authority | — | **none** (legacy newsletter frozen, D-310, D-312) | — | D-57 … D-61, D-151, D-158, D-213, D-351 … D-354 | Newsletter Release 1 (D-351 step 3); counsel (D-353) |
| **Contestation** | **Core** [DEF] | the Challenge and its lifecycle; `ChallengeRaised`; `ChallengeRouted` | another context's facts | challenge events; outbox; inbox | `app/Contexts/Contestation` (51); **election path only**; tables in the central database | deptrac, PHPStan max, GreenfieldCore suite, greenfield anonymity scan | ADR-PL-01, ADR-T20, ADR-T21; PG-1 … G-34 (pending numbers) | non-election targets (U-6), storage (U-1), PBDIGIT-181 |
| **Adjudication** | **Core** [DEF] | Determinations and remedies (`DeterminationIssued`) | Governance and Membership facts | `DeterminationIssued`, expiry and failure events | `app/Contexts/Adjudication` (60; built ahead of release); central database | as Contestation | ADR-PL-01; D-202 item 8, D-212 | remedies beyond elections (T-10); D-212 change request |
| **Election** | Supporting [DEF] | electorate, issuance, election committee and officers | membership, belonging | ports (determination ledger, evidence anchors …) | `app/Contexts/Election` (greenfield, 100); **live elections run in legacy `app/Contexts/Elections` and `app/Domain/Election`** | as Contestation (greenfield only) | D-23, D-146, D-289; placement ADR PROPOSED (GAP-12) | three election code homes (GAP-11) |
| **Voting** | **Core** [DEF] | anonymous ballots, no voter link | membership, identity linkage | — | **none** in `app/Contexts`; legacy `votes` and `results` tables; an unreferenced `app/Domain/Voting` | legacy anonymity test runs **locally only** (`tests/Feature/VoteAnonymityTest.php`) | BDR-12; D-146 | new model [DEF] |
| **Finance** | Generic narrow [DEF] | payments, settlement (fee rules: Governance, D-220) | standing, eligibility | — | 1 file; legacy `app/Domain/Finance` live; payments recorded by hand (`ManualPaymentGateway`) | — | D-132, D-220 | [DEF] |

**Outside the 13 (FACT):**
- `app/Contexts/Shared` (TenantId, events, outbox, inbox, messaging; closed list of 31 types, ratchet A-6);
- legacy modules: `Membership/Domain/Committee` and related, `Governance/Domain/Committee` and related, `Committee`, `Geography` (legacy), `Elections`, `Trust`, and `app/Domain/*`.

They are covered by the ratchet's baselined debt, not by the context model.

---

## 6. Architecture layers (FACT: hexagonal baseline, accepted by the Principal DDD review 2026-11-13; **no register row**, see GAP-05)

| Rule | Source | Enforcement |
|---|---|---|
| **A-1** Domain: no Laravel or Illuminate, no Eloquent, no `App\Models`, no facades | hexagonal baseline :147; `.claude/CLAUDE.md` Rule 1 | ratchet (all `app/Contexts/*/Domain`), 21 debt entries; per-context purity tests; deptrac (3 contexts). **ENFORCED in CI** (PR) |
| **A-2** Application: no facades, Eloquent or `App\Models`; ports instead | hexagonal baseline :148 | ratchet, 67 debt entries / 130 occurrences. **ENFORCED in CI** (PR) |
| **A-3** no import of another context, except Shared and the published-language list | hexagonal baseline; `published-language.json` (14 types) | ratchet, 92 debt entries. **ENFORCED in CI, as a ratchet** (no per-pair allow-matrix) |
| **A-4** delivery code: no Infrastructure or write-port imports, no raw SQL, no ledger table names | hexagonal baseline (A-4 allows Eloquent reads in delivery, CLAUDE.md Rule 5) | ratchet. **ENFORCED in CI** |
| **A-5** no shared `tenant` connection | hexagonal baseline | ratchet + `OrganisationRoutingDefaultConnectionTest`. **ENFORCED in CI** |
| **A-6** Shared is a closed list | hexagonal baseline; `shared-contents.json` | ratchet. **ENFORCED in CI** |
| DTOs, not arrays, into Application; value objects; exceptions per layer; repositories only for aggregates; final Domain classes | `.claude/CLAUDE.md` Rules 4, 6, 8, 9, 10 | **NOT ENFORCED** (final classes: Platform and Committee only) |
| Framework independence of **Application**: limited, not absolute (facades and Eloquent banned; Laravel events allowed for domain events) | `.claude/CLAUDE.md` Layer 2 | partly (A-2) |

**The ratchet guarantees "no new violations", not purity.** Its own docblock names its blind spots: class names in strings; Eloquent writes such as `$m->save()`.

---

## 7. Integration architecture

| Rule | Source | Implemented | Enforced |
|---|---|---|---|
| contexts integrate through published language or consumer-owned ports with adapters | baseline v1.1 §5; hexagonal baseline A-3 | yes for the new model (e.g. Platform `IdentityBindings` → `IdentityBindingsAdapter`; Membership push intake deserialises Governance parts without class dependency) | A-3 ratchet; `PlatformIdentityBoundaryTest` (exact allowed imports) |
| no direct cross-context database access | baseline v1.1 §5 ("no shared persistence"); D-164 | per-organisation databases for Membership and Governance; Identity, Platform and Reference Geography central | `MembershipLedgerIsolationTest`, `ReferenceGeographyNoBypassTest`, A-4 table-name scan; **no universal check** |
| outbox → inbox, idempotent, for pushes (K-6) | baseline v1.1 §5; D-208 | Shared outbox and inbox; Governance → Membership push | `EventRegistryCompletenessTest`, inbox architecture tests |
| AuthorityCheck pulled at the act (K-5) | D-157, D-208 | Governance publishes `AuthorityAnswer`; **consumers not yet wired** (Membership uses an interim) | — (GAP-03) |
| no duplication of authoritative rules | baseline v1.1 §4 | single-point tests for specific rules (voting entitlement, voter strategy, decision creation) | partial |

**Accepted exceptions:** only those recorded as `legitimate (consumer-owned port)` or `published language (approved)` in the ratchet baseline (13 A-3 entries).

---

## 8. Identity architecture (FACT unless marked)

- **One canonical Person** (only id and `mergedInto`, INV-ID-1).
- **One Account per login.** In G-0 an Account is a legacy `users` row, and the Person is created lazily: a transitional mapping, **not proof that one human holds one account** (D-226).
- **Each organisation has its own opaque `PersonRef`**, issued by Identity once per local entry and resolvable only by Identity (D-75, INV-REF-1, INV-REF-2).
- **Names and contact data are organisation-local** (D-75, D-101).
- **References exist for people who never registered** (D-113).
- **A binding links an R of O to a Person.** It is created only by redeeming a claim (a one-time code plus a verified login), is immutable, holds at most one R of O per Person, and carries a post-merge exception (INV-BND-1 … 3; D-113, D-200).
- **R-1 (acting reference, I-4):**
  - the chain is session → active Account → canonical Person → bindings of that Person **and of Persons merged into it** → O's R;
  - answers: `Bound`, `NotBound`, `Ambiguous` or `Unavailable`, all refused except `Bound`;
  - **never mints, never uses e-mail, no request parameter, no cross-request cache** (D-363, D-365).
- **Platform's `isBound`** gives the same binding answer for an account; Ambiguous → false; Unavailable → refused (D-363).
- **Identity is not authority.** Claim operations still require Governance's `manage-claims` evidence (`AuthorityEvidenceCheck`).
- **XD-3 preserved** (D-75).
- **Production stays under D-244 and D-327 C-1 … C-3.**

---

## 9. Governance and authority (FACT)

- **Authority comes only from the organisation's competent acts.** Hierarchy grants nothing (D-291). Silence means the act waits (D-167). Platform staff never decide (D-311, D-166).
- **Governance owns** rules on file (incl. the participation rule K-7), organs, positions, appointments, tenures, Resolutions and their parts, competence evaluations and the DecisionLog (baseline v1.1 §3).
- **AuthorityCheck** answers with a citation of the appointing decision; **Unknown** when the knowledge boundary or the basis cannot be established (D-357 … D-362). Currently it covers the root-unit **newsletter editor**; the forum moderator is deferred (D-360).
- **Knowledge boundary:** every query reads "close, then read"; earlier knowledge is refused (D-357).
- **Founding registrar:** recorded in Governance. The bootstrap **claim** that binds the registrar's login is Identity I-6 (not built).
- **Challenge policy** (PG-1 … PG-4, PG-13, G-30 … G-34, G-26a): accepted by the Principal and **awaiting formal numbers** (PBDIGIT-400). Its representation is open (G-26b, ARB).

## 10. Membership (FACT)

- **The ledger is the single authoritative store** of membership facts, append-only, with corrections (Annul, Void, Correct) and history "as known at τ" (D-163, D-177, D-287).
- **Release 1:** every registry organisation uses the ledger (D-219 (1)); no stored source-of-truth flag; no interim adapter over the legacy store (D-160).
- **Implemented:** the lifecycle after admission (S2, D-287), scheduled resignations, push intake from Governance, and the published C2 `CoverageKnownAt`.
- **Not implemented:**
  - the **admission journey** (MEM-07: decisions pending);
  - **import** (PBDIGIT-401; rules D-341 … D-346);
  - member **read contracts and screens** (MEM-12);
  - the **Governance-backed authority answer** (S3-1e).
- **Fees:** fee rules belong to Governance (D-220); payments to Finance [DEF]; fee columns are Finance-owned (cutover gate C-2, not adopted).

## 11. Tenancy and data isolation (FACT; attribution precise)

| Element | Decision (scope) |
|---|---|
| **one central database plus one database per organisation**; central holds registration, Account, sessions, registry, the account↔organisation association and shared reference data | **D-164** (architectural principle, ARB act) |
| one PostgreSQL cluster, a separate database per organisation; registry organisations use the ledger; derived source of truth | **D-219** (1), (4) |
| **connection factory:** `OrganisationConnectionFactory`, **one connection name per organisation, never re-pointing a shared name**; request and job middleware set and clear `OrganisationContext`; no Spatie multitenancy | **D-222** (technical integration) |
| routing and isolation implemented and accepted (T-1 … T-26) | **D-235** |
| platform owns registry, locator, status (open host) | D-173, D-193 |
| legacy organisations cannot enter the registry in release 1 (L-2) | D-219 (1); `FoundOrganisation.php:44-45` |

**Enforced:** A-5; `OrganisationRoutingDefaultConnectionTest`; migration-set, provisioning, queue and entry-path tests (static, in CI); T-1 … T-26 (PostgreSQL, **local cluster only**).

**Not enforced:**
- the legacy `organisation_id` / `BelongsToTenant` scoping (no check found);
- **Contestation, Adjudication and Election tables are registered in the central migrator, not per organisation** (GAP-08).

## 12. Geography and jurisdiction (FACT; classification unchanged)

- **Reference Geography (Generic, D-211):** the shared official map. Identity minted once, never reused; insert-only bitemporal claims; evidence per claim; steward roster; four-eyes approval with latching and defect notices; candidates and objections; M49 regions; neutral countries; CLDR names (D-31, D-81 … D-93, D-226 … D-232, D-267).
- **Not the same as:** organisation units (Organisation; parents set by the organisation), coverage references, addresses (an address never places a person) and belonging (D-79, D-80, D-106; baseline v1.1 §4a).
- **Jurisdiction and competence are Governance's.** Governance never reads the map (D-210 §4).
- **Use of Reference Geography by organisations is a later release** (D-147). Release-1 member geography runs on the **legacy** `app/Contexts/Geography` (D-284: "harden now, retire later").
- **External research (Session C, Round 3; not decisions):** Unicode CLDR (Unicode License V3, commercial use allowed) carries the M49 containment tree and ISO-based territory identifiers. UN M49 states no terms. GADM and Eurostat GISCO geometries are non-commercial. OSM is share-alike. Nepal sources are partly open, with unit counts that disagree. **P-3 (source permissions) stays a Principal matter.**

## 13. Election and Voting (FACT)

- **Live production system:** the legacy election (D-289), in `app/Contexts/Elections` and `app/Domain/Election`, with the five-step two-code flow and **no voter↔vote linkage** (votes and results have no `user_id`).
- **New-model Election and Voting:** [DEF] (D-146; baseline v1.1 §6). The greenfield `app/Contexts/Election` exists (operating core, determination ledger), with no user path.
- **Anonymity:**
  - legacy: `tests/Feature/VoteAnonymityTest.php`, **not run in CI** (Feature suites run nowhere in CI);
  - greenfield: the token scan in `GreenfieldCoreArchitectureTest` (CI).
- **External research (not a legal opinion):**
  - PartG § 15 (2a) (since 2024-03-05) allows electronic voting in parties on a board decision at the state of the art; secret board and delegate elections stay mandatory; nominations for public elections are stricter (BWahlG § 21);
  - diaspora organisations are not German parties (PartG § 2 (3)).

## 14. Contestation and Adjudication (FACT)

- **Contestation** carries and routes; **Adjudication** issues determinations; **Governance applies authorised effects**, and Adjudication never writes them (baseline v1.1 :91-92).
- **Built:** the election path (raise → admit → route; `ChallengeRouted` through the outbox; Adjudication process; `DeterminationIssued`). They communicate **only through Shared integration events** (no direct imports).
- **Not built:** non-election targets (`TargetType` closed: `ElectionResult`, `Determination`); a waiting state; a typed reviewer; persistence of raise-time facts (PBDIGIT-181, BLOCKED); a filing entry point (PBDIGIT-196).
- **Accepted policy, pending numbers:** PG-1 … PG-4, PG-13, G-30 … G-34, G-26a.
- **Open ARB items:** U-1, U-6, G-26b, ARB Q4, audit ownership, and the evidence window outside elections.

## 15. Evidence, audit and temporal integrity (FACT)

| Requirement | Source | Implemented |
|---|---|---|
| history never rewritten; corrections forward-only (Annul, Void, Correct) | D-287 (Membership); D-228 (Reference Geography) | ledger; refgeo claims (insert-only) |
| "at t as known at τ"; refusal beyond the knowledge boundary | D-287; D-357 (Governance); v3.11 (Reference Geography) | Membership C2; Governance knowledge boundary (S3-1d-1) |
| decisions recorded with their basis | D-358 (term basis stored), D-340 (DecisionLog) | Governance |
| business facts ≠ technical logs; the outbox is delivery, not audit | Session C QA (2026-11-23), evidence only | **GAP-09** (audit ownership open, BR-5 / Q-BR5) |
| evidence preservation window (elections) | ARB 2026-07-25 (`EPIC-003_Tactical_DDD_Entry_Assessment.md:179`) | election instance only |

## 16. Security and privacy (accepted requirements versus recommendations)

**Accepted (FACT):**
- organisation isolation (D-164, D-222, D-235; ISO-1 … ISO-11);
- staff content access only by a recorded per-case grant from the organisation (D-166, D-170);
- no authority by default (D-167);
- authentication ≠ authorisation (Identity versus Governance, §8–§9);
- anonymity (§13);
- login address used only for account security (D-102, D-179);
- privacy-preserving references (D-75);
- security fixes D-279 … D-286.

**Recommendations, not accepted requirements:**
- party membership and votes are special-category data under GDPR Art. 9, so a processor contract and probably a DPIA apply (Round 3 research);
- **secrets belong in CI secrets, not in files.**

**Security finding, separate from this baseline:** a plaintext database password is committed in three CI workflow files (Round 3, G-08). **Handling it needs a separately authorised security task.** Not reproduced here; no reuse check performed.

## 17. Modular monolith (FACT)

- **One Laravel application** (Laravel 12, `composer.json`; accepted ADR `ADR_20261015_2346_Laravel_12_And_Excel_4_Upgrade`).
- **Contexts are namespaces** under `app/Contexts/*` with their own providers.
- **Per-context migration sets:** the organisation set for Membership and Governance (`config/organisation_routing.php`); the central set for the rest.
- **Integration in-process** through ports and adapters, and through the Shared outbox and inbox for events.
- **No distributed deployment.**

## 18. API and delivery boundaries (FACT)

- **Delivery** (`app/Http`, routes, console, jobs) may read with Eloquent (A-4, CLAUDE.md Rule 5). It must not import Infrastructure or write ports, or run raw SQL against context tables (A-4, enforced).
- **Writes** go through FormRequest → DTO → Application command (CLAUDE.md Rules 4, 5; not enforced).
- **Frontend:** Vue 3 + Inertia 2.
  - The accepted frontend baseline (Principal, 2026-11-16, subject to ADR-001 … ADR-003) governs it.
  - "No feature screen before its backend read contract" (P-14).
  - Form submissions use the Inertia router.
- **Tenancy is resolved by Platform entry,** never by request parameters (D-363 DD-2).
- **Authorisation of business acts** is Governance's AuthorityCheck, not the UI.

---

## 19. Architecture enforcement (summary; full inventory in the supporting document)

| Rule | Mechanism | Coverage | CI | Status |
|---|---|---|---|---|
| Domain purity (A-1) | ratchet; purity tests; deptrac | all `app/Contexts/*/Domain` (not `app/Domain/*`) | **PR** (merge gate) and any push (ratchet) | **ENFORCED** (21 debt entries) |
| Application purity (A-2) | ratchet; deptrac (3 contexts) | all contexts | PR, push | **ENFORCED** (67 / 130 debt) |
| cross-context imports (A-3) | ratchet; deptrac (Contestation, Adjudication, Election, Shared only) | all pairs (as a ratchet) | PR, push | **PARTIALLY ENFORCED** (92 debt; no per-pair matrix; **deptrac covers 4 of the 13 contexts plus Shared**) |
| delivery rules (A-4), tenant connection (A-5), closed Shared (A-6) | ratchet | all | PR, push | **ENFORCED** |
| Platform ↔ Identity boundary | `PlatformIdentityBoundaryTest` | Platform | PR | **ENFORCED** |
| Membership boundaries, single writers, decision creation | Membership architecture tests | Membership | PR | **ENFORCED** |
| Governance purity and reconstitution | Governance architecture tests | Governance | PR | **ENFORCED** |
| Reference Geography single write path, published contract | refgeo architecture tests | Reference Geography | PR | **ENFORCED** |
| identity bindings single writer; R-1 guard | Identity architecture tests | Identity | PR | **ENFORCED** |
| organisation routing never uses the default connection | `OrganisationRoutingDefaultConnectionTest` | Platform | PR | **ENFORCED** |
| tenancy behaviour (T-1 … T-26), ledger and governance on PostgreSQL | `phpunit.membership-pg.xml` suites | Identity, Platform, Membership, Governance, Reference Geography | **none** | **ENFORCED LOCALLY ONLY** |
| unit and feature suites of the new contexts | `phpunit.xml` Unit and Feature | new contexts | **none** (GreenfieldCore = Contestation, Adjudication, Election, Shared only) | **NOT ENFORCED IN CI** |
| legacy vote anonymity | `VoteAnonymityTest` (Feature) | legacy | none | **ENFORCED LOCALLY ONLY** |
| greenfield anonymity | GreenfieldCore token scan | greenfield | PR | **ENFORCED** |
| legacy tenancy scoping (`BelongsToTenant`, `organisation_id`) | none | legacy | — | **NOT ENFORCED** |
| CLAUDE.md Rules 3, 4, 6, 8, 9, 10 | none (Rule 10 partially) | — | — | **NOT ENFORCED** |
| failure masking | `membership-architecture.yml` (2 × `|| true`), `regression-detector.yml` (3 ×) | legacy suites | push to main | **weakens enforcement** |

**Precondition the commission must not overlook:** "in CI" here means **on a pull request or on `main` / `postgressql`**. **This branch has no pull request and is 233 commits ahead of its remote (2026-11-26),** so in practice only the developer's local runs verify current work (NOT VERIFIED: whether a PR is planned).

---

## 20. Architecture traceability (material rules)

| Rule / invariant | Accepted source | Interpretation | Implementation evidence | Test / guard evidence | Status | Gap |
|---|---|---|---|---|---|---|
| 13 contexts, ownership | D-214; baseline v1.1 §3–§4 | one owner per fact | `app/Contexts/*` (3 contexts have no code) | ratchet A-3 | PARTIALLY ENFORCED | GAP-01, GAP-11 |
| Domain framework-free | hexagonal baseline A-1; D-173 | no framework in Domain | new-model Domains clean; 21 legacy debts | ratchet, purity tests | ENFORCED | blind spots (strings) |
| no implicit authority | D-1a, D-167, D-291 | silence → wait | AuthorityCheck (D-362); interim in Membership | Governance tests | IMPLEMENTED (partly), not guarded across contexts | GAP-03 |
| R-1 never mints, never uses e-mail | I-TDD-02 §7; D-363, D-365 | session → Person → binding | `ActingRef`, adapters | `IdentityActingRefGuardTest` | ENFORCED (static) | — |
| one binding writer | INV-BND-3; D-113, D-200 | only redemption writes bindings | `PostgresClaims` | `IdentityBindingSingleWriterTest` | ENFORCED | — |
| membership ledger authoritative; forward-only correction | D-163, D-177, D-287 | append-only | ledger | Membership tests (local PostgreSQL) | ENFORCED LOCALLY | GAP-04 |
| per-organisation business data | D-164, D-219 (4) | business data in the organisation's DB | Membership, Governance: yes; **Contestation, Adjudication, Election: central** | migration-set tests | PARTIALLY ENFORCED | GAP-08 |
| one connection per organisation | D-222 | never re-point a shared name | `OrganisationConnectionFactory` | A-5; routing test | ENFORCED | — |
| no voter↔vote linkage | ADR-T11; CLAUDE.md | no `user_id` on votes or results | legacy tables; greenfield | legacy Feature test (local); greenfield scan (CI) | PARTIALLY ENFORCED | GAP-06 |
| Governance never reads the map; Membership never reads Organisation | D-210 §4 | direction rules | no such imports found | A-3 ratchet (generic) | ENFORCED (generic) | per-pair matrix absent |
| no shared kernel | baseline v1.1 §5 (RA) | — | `app/Contexts/Shared` used by all new contexts | A-6 closes its contents | **CONTRADICTION** | GAP-07 |
| history "as known at τ" | D-287, D-357 | refuse beyond the boundary | Membership C2, Governance S3-1d-1 | local PostgreSQL tests | ENFORCED LOCALLY | GAP-04 |
| platform staff no authority, no content access | D-166, D-170, D-311 | per-case grant only | registry grant record | — | IMPLEMENTED (records) | NOT VERIFIED end to end |

---

## 21. Architecture gap register

| ID | Gap | Type | Evidence | Affected | Consequence | Priority | Conf. | Principal decision? | Implementation authorisation? |
|---|---|---|---|---|---|---|---|---|---|
| **GAP-01** | Deliberation, Communication and Voting have no code; Organisation has one file | implementation divergence (expected: [DEF] or later steps) | code tree | 4 contexts | journeys SJ-B, SJ-C depend on them | medium | H | no (sequence D-351) | yes, when due |
| **GAP-02** | **CI does not run the new contexts' unit, feature or PostgreSQL suites**; deptrac and PHPStan cover 3–4 contexts; the branch has no PR | enforcement gap | `phpunit.xml`, workflows, `deptrac.yaml` | Identity, Platform, Membership, Governance, Reference Geography | verification depends on local runs | **high** | H | yes (CI scope; push or PR) | yes (CI change) |
| **GAP-03** | AuthorityCheck (K-5) is published by Governance but **not wired** to Membership (interim `InterimRoleAuthority`) | integration gap | `Membership/Infrastructure/Organisational/InterimRoleAuthority.php` | Membership ↔ Governance | admission authority not yet Governance's | high | H | no (S3-1e planned, D-351 step 2) | yes |
| **GAP-04** | behavioural invariants (ledger, tenancy, knowledge boundary) are proven only on local PostgreSQL clusters | enforcement gap | `phpunit.membership-pg.xml` in no workflow | as GAP-02 | regressions are invisible to CI | high | H | with GAP-02 | yes |
| **GAP-05** | the **hexagonal baseline** (layer rules A-1 … A-6) was accepted by a Principal review act **without a register row** | documentation gap | hexagonal baseline :3; no register hit | all | the layer rules' authority is not traceable in the register | medium | H | yes (record or confirm) | no |
| **GAP-06** | legacy vote-anonymity test runs nowhere in CI | enforcement gap | `tests/Feature/VoteAnonymityTest.php` | live election | the core invariant of the live product is unguarded in CI | **high** | H | with GAP-02 | yes |
| **GAP-07** | "no shared kernel" (baseline v1.1 §5) versus `app/Contexts/Shared`, used by all new contexts (closed list, A-6) | architectural contradiction | baseline v1.1; Shared | all | an ambiguous rule; likely a technical kernel, not a domain kernel [INFERENCE] | medium | H (fact), M (meaning) | yes (clarify the wording) | no |
| **GAP-08** | Contestation, Adjudication and Election tables are migrated centrally, while D-164 places business data per organisation; U-1 open | architectural contradiction / unresolved | providers `loadMigrationsFrom`; `config/organisation_routing.php` | Contestation, Adjudication, Election | storage location undecided in practice | medium | H | yes (U-1, ARB) | later |
| **GAP-09** | audit ownership and audit-as-consumer (BR-5) open; the outbox is delivery, not audit | unresolved decision | DEVELOPMENT-STATUS §B; QA 2026-11-23 | all | evidence retention undefined outside elections | medium | H | yes (ARB) | later |
| **GAP-10** | Reference Geography classed Generic (D-211, D-217); its consolidation design proposes Supporting (never decided) | architectural contradiction (latent) | consolidation design :197 | Reference Geography | investment and sourcing reasoning differ | low | H | yes (if raised) | no |
| **GAP-11** | legacy duplicates outside the 13: three committee implementations, legacy Geography, three election homes, `Trust`, dangling imports of non-existent namespaces (`TenantAuth`, `Subscription`) | implementation divergence | context profile; ratchet A-3 "misplaced ownership" (49) | Membership, Governance, Election | cognitive load; transition | medium | H | later (retirement view) | yes |
| **GAP-12** | election code placement ADR is PROPOSED, but tests treat `app/Contexts/Elections` as the governed home | documentation / authority gap | `ADR_20260813_1722` :3; `VotingEntitlementSinglePointTest.php:38-40` | Election | authority for placement unrecorded | low | H | yes | no |
| **GAP-13** | CLAUDE.md overview outdated: "Voting Platform", "Laravel 11", status percentages | documentation gap | `CLAUDE.md:1, :5, :125, :264-295` | all sessions | AI sessions read outdated positioning | medium | H | yes (owner edit) | no |
| **GAP-14** | the D-214 baseline header still reads "PROPOSED" (ratified only in its appended note) | documentation gap | baseline v1.1 :5, :357 | all | misreading risk | low | H | no (status annotation) | no |
| **GAP-15** | plaintext database password committed in CI workflows | security concern | Round 3 G-08 | CI | possible credential exposure | **high** | H (exposure) | yes (separate security task) | yes |
| **GAP-16** | the first officer's bootstrap claim (I-6) is needed for a new organisation to work end to end; its position in D-351 is not explicit | unresolved / evidence gap | I-4 plan §3; D-351 | Identity, Governance | SJ-A cannot complete | medium | M | yes | yes |
| **GAP-17** | CLAUDE.md Rules 3, 4, 6, 8, 9, 10 have no mechanical check | enforcement gap | inventory | all | drift possible | low | H | no | yes (if wanted) |

---

## 22. Architecture evolution principles: PROPOSED (not accepted)

**Lens:** Gall's Law: *simple scope per increment, never simplified integrity* (Round 3).

1. **Preserve every accepted invariant** (§20); an increment never weakens legitimacy, authority, anonymity, tenancy, privacy or evidence.
2. **Prefer small, complete increments** that a real user can finish.
3. **Narrow scope, not rules:** one organisation configuration, the root unit (D-114), one role, the minimum screens.
4. **A vertical increment may span contexts** but uses only published contracts and adapters (§7).
5. **Integration is explicit:** a port, an adapter, a published type; nothing implicit.
6. **Use the authoritative fact;** never re-implement another context's rule.
7. **Verify boundaries mechanically**; a boundary that only documentation protects is a GAP.
8. **Record user-reachable and validated** next to implemented and accepted (Round 2 proposal; DEVELOPMENT-STATUS owner).
9. **Evolve by demand:** build a capability when a journey needs it (as S3-1d-2 and D-354 did).
10. **Limit parallel architectural work** to what can be reviewed and accepted.
11. **Do not mistake component completion for user value.**
12. **Retire duplicates deliberately** (a retirement view, not ad-hoc deletion).

## 23. Architecture capability versus user reachability (analytical, from Round 3)

| Journey | Architecture supports it? | Reachable today? | Missing (evidence) |
|---|---|---|---|
| **SJ-A:** found an organisation, first officer enters | yes (Platform registry, I-4 R-1 and `isBound`, Governance founding registrar) | **no** | I-6 bootstrap claim (GAP-16); production: O-1, D-288 |
| **SJ-B:** admit or import a member; member sees standing | yes (ledger, push, AuthorityCheck) | no | admission design (MEM-07), import (PBDIGIT-401), MEM-12, S3-1e (GAP-03) |
| **SJ-C:** editor sends a newsletter to members in good standing | yes (editor AuthorityCheck D-362, standing, D-354 contact capability) | no | Communication context; Organisation contact query; SJ-B; counsel for production (D-353) |
| **SJ-D:** a challenge is determined | partly (election path only) | election path only | ARB items; not in D-351 |

No slice is selected; D-351 is unchanged.

## 24. Architecture reconciliation findings (recommendations only; no document changed)

| Document | Status | Recommendation |
|---|---|---|
| `publicdigit-strategic-ddd-baseline.md` (v1.1 rev 4) | RATIFIED (D-214); header still says PROPOSED | **reference**; annotate the header (GAP-14) |
| `publicdigit-hexagonal-ddd-baseline.md` | accepted by the Principal review 2026-11-13; no register row | **reference** for layer rules; record (GAP-05) |
| `publicdigit-frontend-architecture-baseline.md` | accepted 2026-11-16 | reference |
| `publicdigit-product-principles.md` | ratified (D-218) | reference |
| `publicdigit-principal-ddd-architecture-revision-1.3.md` | working reference (D-290), never authoritative | reference as non-authoritative |
| `publicdigit-architecture-deviation-inventory.md` | generated from the ratchet | reference; never copy |
| `context-map.md`, `strategic-design-status.md`, `…-baseline-rev3.md`, revisions 1 … 1.2.1, `20260801_2052_part*.md` | superseded, historical or draft | historical |
| `platform-rules-index.md`; `2026-11-11-integrated-release-1-domain-design.md` | PROPOSED, pre-D-214 | reconcile later |
| `docs/adr/ADR-008-geography-domain-consolidation.md` | "Accepted" (2026-05), describes legacy Geography as the platform and ties committees to geography | **reconcile later**: conflicts with D-80, D-226 and the baseline v1.1 §4a; no superseded note |
| `docs/publicdigit/adr/ADR-004-Strategic-Context-Boundaries.md`; `docs/architecture/Certified_Strategic_Architecture_Landscape_v1.0.md` | pre-register context counts (1 + 4; 5 confirmed) | historical; annotate |
| `ADR_20260813_1722_…Code_Placement` | PROPOSED | GAP-12 |
| repository `CLAUDE.md` overview | outdated | GAP-13 |
| `docs/publicdigit/business_case/*` | voting-platform positioning | annotate as superseded by the 2026-11-16 positioning (owner) |
| DEVELOPMENT-STATUS §B | lists 9 contexts as a pointer list | clarify that it is not the full list of 13 |

## 25. Principal decisions required (only genuinely open)

1. **Q-1 (naming and standing):** should this document, once accepted, be called "Architecture Baseline v1.0" beside the ratified Strategic DDD Baseline **v1.1**, or something like "Architecture Reference Index" to avoid a version clash? And should its acceptance be recorded as a register row?
2. **Q-2 (layer-rule authority, GAP-05):** confirm the hexagonal baseline's acceptance with a register row, so the layer rules are traceable.
3. **Q-3 (shared kernel wording, GAP-07):** is `app/Contexts/Shared` the accepted technical kernel (A-6 closed list), with "no shared kernel" meaning *no shared domain*? A wording clarification, not a design change.
4. **Q-4 (CI scope, GAP-02 / GAP-04 / GAP-06):** do you want the new contexts' suites and the legacy anonymity test in CI, and a PR or push practice for this branch? (Separate authorisation; Round 3 Q-D1.)
5. **Q-5 (security, GAP-15):** commission a separate security task for the committed CI credential.

Already with an owner elsewhere, not repeated here: U-1 and GAP-08 (ARB), audit (ARB), I-6 placement (Round 3), the transition position (deferred).

## 26. Sources and references

- **Register:**
  - D-1a, D-31, D-50 … D-61, D-73, D-75, D-79 … D-93, D-100 … D-103, D-106, D-110, D-113, D-114, D-132, D-142, D-146, D-147, D-150 … D-153, D-157, D-158, D-160 … D-168, D-170, D-173, D-177, D-185, D-193, D-194, D-200, D-202, D-207, D-208, D-210 … D-214, D-216 … D-220;
  - D-222, D-225 … D-232, D-235, D-244, D-267, D-279 … D-291, D-295 … D-362, D-363 … D-365.
- **Baselines:** `docs/publicdigit/architecture/publicdigit-strategic-ddd-baseline.md` (v1.1), `publicdigit-hexagonal-ddd-baseline.md`, `publicdigit-frontend-architecture-baseline.md`, `publicdigit-product-principles.md`, Revision 1.3 (working reference).
- **Status:** `docs/publicdigit/DEVELOPMENT-STATUS.md`; `docs/publicdigit/implementation-roadmap.md`.
- **Enforcement:** `tests/Architecture/*`; `tests/Architecture/baselines/architecture-ratchet.json`; `deptrac.yaml`; `phpstan-greenfield.neon`; `phpunit*.xml`; `.github/workflows/*`; `composer.json`. Detail: the supporting document.
- **Reviews:** Session C Rounds 1–3 (2026-11-26); Contestation and Adjudication readiness, ARB package and QA (2026-11-23).
- **Code:** `app/Contexts/*`, `app/Domain/*`, `config/organisation_routing.php`, `app/Contexts/Platform/Application/FoundOrganisation.php`, `app/Contexts/Membership/Infrastructure/Organisational/InterimRoleAuthority.php`.

**Verified versus not verified:**
- Verified: file contents and paths, as cited.
- **Not verified:**
  - whether any test passes today (no test was run);
  - whether CI runs green;
  - production configuration;
  - credential reuse;
  - legal conclusions (research only).

**No implementation, migration, commit, push, merge or architecture decision was made.**
