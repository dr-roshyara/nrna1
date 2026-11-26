# PublicDigit Architecture Conformance and Traceability Review (Session C)

> **Cross-reference (2026-11-26):** this review is the **evidence record** behind the accepted *PublicDigit Architecture Reference* (`docs/publicdigit/architecture/publicdigit-architecture-reference-candidate.md`, accepted by the Principal as a subordinate navigational reference). The Baseline v1.0 candidate it mentions is archived at `docs/publicdigit/architecture/archive/2026-11-26-publicdigit-architecture-baseline-v1.0-candidate-superseded.md`. The review's content is unchanged.

## 1. Executive assessment

**This is a verification and reference review, not an architecture authority.** It does not replace the decision register, the ratified Strategic DDD Baseline v1.1 (D-214), the accepted hexagonal baseline, accepted context designs, or DEVELOPMENT-STATUS.

**Findings, in evidence order:**
1. **The accepted architecture is coherent, and the new-model code conforms to it where the code exists.**
   - Every directly inspected new-model boundary matches its accepted source:
     - Identity ↔ Platform through one adapter;
     - Membership ↔ Governance through push intake with no class dependency;
     - per-organisation databases for Membership and Governance;
     - one connection per organisation.
   - **No architectural deviation was confirmed in new-model code.**
2. **Two of my earlier "contradictions" were wrong or overstated, and are withdrawn:**
   - **Shared kernel (old GAP-07): not a contradiction.** The accepted hexagonal baseline records a Principal ruling of 2026-11-13: "`Shared` is a technical library, never a shared domain kernel (§6, enforced by A-6)". What remains is a **traceability** gap: the ruling is not in the register.
   - **Membership authority (old GAP-03): restated.** It is not "answered by a Membership-local interim". The port `AuthorityCheckPort` has two implementations (`InterimRoleAuthority`, `PushedPartAuthority`), and **no container binding was found in Membership's providers.** The handlers are not reachable from any route. This is an **integration gap on planned work** (S3-1e), not a deviation.
3. **Storage of Contestation, Adjudication and Election (old GAP-08):**
   - the accepted rule (D-164) places organisation business data per organisation;
   - **the storage of these three contexts is explicitly unresolved** (baseline v1.1 §1 "unresolved: U-1" for Contestation and Adjudication; Election and Voting are [DEF]);
   - their migrations are registered with the default (central) migrator.

   This is an **unresolved decision with a current arrangement**, not a confirmed deviation.
4. **Enforcement is real but bounded:**
   - static guards (`tests/Architecture`, ratchet A-1 … A-6) are **CI-wired on pull requests**, and the ratchet on any push;
   - behavioural PostgreSQL suites and the legacy anonymity test are **not CI-wired**;
   - **no CI result was inspected and no test was executed in this review.**
5. **The main reconciliation risks are documentary:**
   - the hexagonal baseline's acceptance (and its Shared ruling) has no register row;
   - ADR-008 still presents the legacy geography as the platform;
   - the repository `CLAUDE.md` overview is outdated;
   - the D-214 baseline's header still says PROPOSED.
6. **Architecture is ahead of reachability:** no new-model user journey is completable today (§22).
7. **A security finding stays separate:** a plaintext database credential is committed in CI workflow files (§16).

**Recommended name:** *PublicDigit Architecture Conformance and Traceability Review* (this document). §23 explains why.

---

## 2. Status, scope, authority and limitations

| | |
|---|---|
| **Status** | **Verification review for Principal review. Not accepted. Not an architecture authority.** It replaces Session C's uncommitted `docs/publicdigit/architecture/publicdigit-architecture-baseline-v1.0-candidate.md` **as the review to read**. That file was left untouched, because this commission authorises only this write (see Q-6). |
| **Date / reviewer** | 2026-11-26 · Claude (Opus 5.5), Session C. A **self-review** of my own candidate, as the commission asks. Earlier sub-agent inventories (same model family) were used as **inputs**; **every high-impact claim below was re-checked directly** (§24 lists which). **No independent, external, legal or security assurance.** |
| **Repository** | `election-flow-updated`, HEAD `1c7946206`; remote on GitHub; the branch is 233 commits ahead of `origin` (counted 2026-11-26) |
| **Authority order** | the register → ratified baselines and accepted designs (D-214; accepted context designs) → accepted engineering baselines (hexagonal 2026-11-13; frontend 2026-11-16) → working references (Revision 1.3, D-290: never authoritative) → code and tests (evidence only) |

### 2.1 Disagreements with the commission (written first)

1. **The superseded candidate file stays in place.** It sits uncommitted at the architecture root, and its name ("Architecture Baseline v1.0") still reads like a competing authority. I was not authorised to remove or rename it. **Q-6.**
2. **The session record was not updated,** as this commission requires. This overrides the standing rule that every session updates its log, and is disclosed here.
3. **No commit,** as instructed (it overrides the standing "commit at each step").

### 2.2 Evidence vocabulary used in this review

| Label | Meaning |
|---|---|
| **ACCEPTED RULE** | stated by an accepted Principal decision or a ratified or accepted document (cited) |
| **VERIFIED SOURCE** | the authoritative text was read directly in this review |
| **VERIFIED IMPL** | the code or configuration was inspected directly in this review |
| **TEST EXECUTED** | a test was run and its result recorded. **Not used anywhere here: no test was run.** |
| **CI-WIRED** | configured in a named workflow with identified triggers (configuration read; not proof of execution) |
| **CI-RESULT VERIFIED** | an actual CI run result was inspected. **Not used anywhere here: no CI result was inspected.** |
| **INFERENCE** | reasoning from evidence, not accepted |
| **GAP** | a demonstrated absence or incompleteness (classified in §20) |
| **UNRESOLVED** | needs Principal or ARB direction |
| **NOT VERIFIED** | evidence insufficient |

**The labels "FACT" and "ENFORCED" from the candidate are retired.** A guard existing ≠ the guard passing ≠ the rule being proven.

---

## 3. Accepted architecture references (where the rules live)

| Source | Standing | Verified |
|---|---|---|
| Decision register (`docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md`), next free D-366 | authoritative | VERIFIED SOURCE (rows cited) |
| Strategic DDD Baseline v1.1 rev 4 (`docs/publicdigit/architecture/publicdigit-strategic-ddd-baseline.md`) | **ratified by D-214**; **its header (:5) still reads "PROPOSED"**; ratification sits in the note at :357 and in the register | VERIFIED SOURCE |
| Hexagonal DDD baseline (`…/publicdigit-hexagonal-ddd-baseline.md`) | **"ACCEPTED by the Principal DDD review of 2026-11-13"** (:3), with three Principal rulings (:5-8); PBDIGIT-348 "DONE 2026-11-13 … accepted by the Principal"; **no register row** (no match for "hexagonal" or "PBDIGIT-348" in the register) | VERIFIED SOURCE |
| Frontend architecture baseline | accepted 2026-11-16 (per its header, as reported by the reconciliation inventory) | NOT VERIFIED in this review |
| Product principles | ratified (D-218) | not re-read |
| Revision 1.3 | working reference only (D-290) | VERIFIED SOURCE (D-290) |
| Ratified Membership architecture ("RA") | cited by the baseline v1.1 for "no shared kernel; no shared persistence" (:168) and history rules | not re-read |

---

## 4. Strategic DDD traceability

| Item | Source | Status |
|---|---|---|
| positioning: digitalisation platform for organisations and political parties, voting as an option; **not** "geography-based governance platform" | D-100; Principal 2026-11-16 (MEMORY); D-80, D-147 (DEVELOPMENT-STATUS §A) | ACCEPTED RULE |
| differentiators: legitimacy; anonymous voting [DEF]; independent correction [DEF] | D-211 | ACCEPTED RULE |
| classes: core Governance, Voting, Contestation, Adjudication; supporting Membership, Organisation, Election, Deliberation, Communication; generic Identity, Platform, Reference Geography, mail | D-211; baseline v1.1 §2 | ACCEPTED RULE, VERIFIED SOURCE |
| 13 canonical contexts; product areas are delivery groupings | D-214; baseline v1.1 §3; Principal clarification 2026-11-22 | ACCEPTED RULE |
| ownership matrix, "never conflated" pairs, §4a geography separations | baseline v1.1 §4, §4a | ACCEPTED RULE, VERIFIED SOURCE |
| relationships K-1 … K-9; direction rules (Membership never reads Organisation; Communication and Deliberation never read Membership directly; Governance never reads the map) | baseline v1.1 §5; D-210 §4 | ACCEPTED RULE, VERIFIED SOURCE |

This review **adds no responsibility and changes no classification.**

---

## 5. The 13 contexts: traceable summary (not an alternative to D-214)

Responsibilities are **as stated in baseline v1.1 §3** (not restated here). "Code" lists what was inspected in this review or the candidate's inventory. Production is **no** for every new-model context (DEVELOPMENT-STATUS §C).

| Context | Class (D-211) | Implementation evidence | Enforcement evidence | State | Evidence label |
|---|---|---|---|---|---|
| Identity | Generic | `app/Contexts/Identity`; I-1 … I-4 accepted for dev/test (D-327, D-365); I-4 merged `b8f9ff667` | `PlatformIdentityBoundaryTest`, `IdentityG0ArchitectureTest`, `IdentityActingRefGuardTest`, `IdentityBindingSingleWriterTest` (CI-WIRED, PR) | partial (I-6, I-7, recovery open) | VERIFIED IMPL (I-4 files, provider binding); inventory for the rest |
| Platform | Generic | `app/Contexts/Platform`; routing and isolation accepted (D-235); `IdentityBindingsAdapter` (D-363) | routing, migration-set, queue, entry-path tests; ratchet A-5 (CI-WIRED) | dev/test; production gates open | VERIFIED IMPL (`FoundOrganisation.php:44-45`, `config/organisation_routing.php:21-25`) |
| Reference Geography | Generic | `app/Contexts/ReferenceGeography`; G-0 … G-8, G-M2; design closed (D-267) | purity, no-bypass, published-contract tests (CI-WIRED) | built; no licensed data; no external write-side consumer | inventory (Round 3, re-checked routes) |
| Organisation | Supporting | one file (`Application/Published/RootUnitIdentity.php`) | ratchet only | **not started** (D-351 step 4; D-354 thin capability pending) | inventory |
| Membership | Supporting | `Membership/*/Organisational`; S2 accepted with conditions (D-287); per-organisation migrations (`config/organisation_routing.php:23`) | Membership architecture tests (CI-WIRED); PostgreSQL suites local only | lifecycle after admission; admission, import, read contracts not built | VERIFIED IMPL (migration path; authority port, §10) |
| Governance | **Core** | `Governance/*/Organisational`; S3-1a … S3-1d-2 accepted (D-295 … D-362); per-organisation migrations (`:24`) | Governance purity and reconstitution tests (CI-WIRED) | dev/test; S3-1e next | VERIFIED IMPL (migration path) |
| Deliberation | Supporting | **no namespace found anywhere in `app/`** | — | not started (D-351 step 6) | VERIFIED IMPL (absence, by namespace search) |
| Communication | Supporting | **no Communication namespace**; legacy newsletter code exists (`app/Events/Newsletter`, `app/Listeners/Newsletter`, models), sending frozen (D-310, D-312) | — | new context not started (D-351 step 3) | VERIFIED IMPL (absence; legacy present) |
| Contestation | **Core** [DEF] | `app/Contexts/Contestation`; election path only | deptrac, PHPStan max, GreenfieldCore (CI-WIRED, PR) | election path built | VERIFIED IMPL (provider :57) |
| Adjudication | **Core** [DEF] | `app/Contexts/Adjudication` (built ahead of release) | as Contestation | election path built | VERIFIED IMPL (provider :73) |
| Election | Supporting [DEF] | greenfield `app/Contexts/Election`; **live** election in `app/Contexts/Elections` and `app/Domain/Election` | greenfield: CI-WIRED; live: placement tests | live legacy, greenfield core | VERIFIED IMPL (provider :52; test :38-40) |
| Voting | **Core** [DEF] | **no new-model context**; legacy voting code in `app/Domain/Voting` (unit-tested; **no production caller found**) and `app/Services/Voting` (**used** by `ElectionController`, `VoterSlugController`, `Admin/VotingSecurityController`) | legacy anonymity test, Feature suite: **not CI-wired** | legacy live | VERIFIED IMPL |
| Finance | Generic narrow [DEF] | one file; legacy `app/Domain/Finance` live; payments by hand (`app/Contracts/PaymentGateway.php`) | — | [DEF] | inventory; VERIFIED IMPL (gateway) |

**Correction to the candidate:** the candidate called `app/Domain/Voting` "unreferenced". It is referenced by unit tests; no **production** caller was found.

---

## 6. Integration and ownership verification

| Pair | Accepted rule | Current implementation | Enforcement | Deviation? | Open question | Consequence |
|---|---|---|---|---|---|---|
| Membership ↔ Governance (authority, K-5) | Governance answers who may act, pulled at the act (D-157, D-208) | Governance publishes `AuthorityAnswer` and `AuthorityVerdict`. Membership's `AuthorityCheckPort` has two implementations (`InterimRoleAuthority`: an interim mirroring legacy admit, denying other acts, PBDIGIT-271; `PushedPartAuthority` for push intake); **no container binding found in Membership providers**; the handlers have no route | Membership tests (unit, local PostgreSQL) | **no** (planned work: S3-1e, D-351 step 2) | none beyond S3-1e | admission authority not yet Governance's |
| Governance → Membership (push, K-6) | outbox → inbox, idempotent (baseline v1.1 §5) | `ApplyDeliveredGovernancePart` deserialises without class dependency (inventory) | inbox and outbox architecture tests | no | — | — |
| Identity ↔ Platform | Platform reaches Identity only through consumer-owned ports and adapters (D-363) | `IdentitySignedInAccount`, `IdentityContactAccounts`, `IdentityBindingsAdapter` | `PlatformIdentityBoundaryTest` (exact allowed imports; CI-WIRED) | no | — | — |
| Organisation ↔ Membership | Membership never reads Organisation; Organisation consumes C1 and C2 | no Organisation code reads Membership (Organisation has one file) | A-3 ratchet (generic) | no | — | K-3 and K-4 not built |
| Governance ↔ Reference Geography | Governance never reads the map | no import found (inventory) | A-3 ratchet | no | — | — |
| Communication ↔ Membership | Communication never reads Membership directly (K-4, K-7) | Communication not built | — | n/a | — | — |
| Contestation ↔ Adjudication ↔ Governance | `ChallengeRouted` and `DeterminationIssued` as published language; Governance applies effects | integration events via Shared; no direct imports (inventory) | deptrac (3 contexts) | no | U-1, U-6, G-26b, ARB Q4 | non-election path absent |
| Election ↔ Voting | separate contexts (D-214); Voting [DEF] | live legacy election and voting code; greenfield Election | election placement tests; placement ADR **PROPOSED** | **NOT VERIFIED** (no accepted placement rule to compare against) | ADR_20260813_1722 | placement authority untraced |
| Shared | hexagonal baseline ruling 1: technical library, no business concepts (A-6) | closed list of 31 files (inbox, messaging, outbox, `DomainEvent`, `IntegrationEvent`, `TenantAggregateRoot`, `ActorId`, `TenantId` …) | ratchet A-6 (CI-WIRED) | **no** (§7.1) | traceability only | — |

---

## 7. Layer and hexagonal verification

| Rule | Accepted source | Mechanism | Status |
|---|---|---|---|
| A-1 Domain framework-free | hexagonal baseline (accepted 2026-11-13) | ratchet (all `app/Contexts/*/Domain`, **not** `app/Domain/*`); purity tests; deptrac (3 contexts) | CI-WIRED (PR; ratchet also on push); **21 recorded debt entries**; result NOT VERIFIED |
| A-2 Application: no facades, Eloquent or `App\Models` | same | ratchet | CI-WIRED; **67 entries / 130 occurrences of debt** |
| A-3 no cross-context imports except Shared and the published language | same | ratchet; published-language list | CI-WIRED as a ratchet; 92 debt entries; **no per-pair matrix** |
| A-4 delivery rules; A-5 no `tenant` connection; A-6 Shared closed list | same | ratchet | CI-WIRED |
| ratchet ceilings | `ArchitectureRatchetTest.php:43, :51` (206 entries, 273 occurrences; the baseline holds 206) | — | VERIFIED IMPL |
| `.claude/CLAUDE.md` Rules 3, 4, 6, 8, 9, 10 | runtime guidance (not a register decision) | none found (final classes: Platform, Committee) | NOT ENFORCED |

**Limits:** the ratchet proves **no new** violations, not purity. Its docblock names string class names and Eloquent writes as blind spots.

### 7.1 Shared-kernel reconciliation (old GAP-07)

- **Wording in baseline v1.1 :168 (ratified, D-214):** "**No shared kernel; no shared persistence** (RA)." VERIFIED SOURCE.
- **Wording in the hexagonal baseline :6 (accepted 2026-11-13):** "Principal ruling 1: `Shared` is a technical library, never a shared domain kernel (§6, enforced by A-6)". Its revision 2 corrects revision 1, which had "overstated … that `Shared` is a shared kernel" (:10). VERIFIED SOURCE.
- **Contents:** 31 files (`tests/Architecture/baselines/shared-contents.json`): inbox and outbox machinery, messaging, two event base types, an aggregate base type, and the identifier value objects `TenantId` and `ActorId`. VERIFIED IMPL.
- **Assessment:** **no contradiction is demonstrated.** An explicit Principal ruling classifies Shared as technical. **What remains:**
  - **(a) traceability:** the ruling sits in a document whose acceptance has no register row (GAP-T1);
  - **(b) an observation, not a finding:** whether `TenantId`, `ActorId` and `TenantAggregateRoot` count as "business concepts" under ruling 1 is **not** decided here; the ruling's own enforcement (A-6) admits them.

---

## 8. Identity and Platform verification

- **R-1 and `SessionActorRefs`** answered by Identity's R-1 adapter; **Platform's `isBound`** answered by `IdentityBindingsAdapter` (D-363, D-365). VERIFIED SOURCE for D-363 … D-365; implementation and test evidence **as reported** by Session A's accepted review (D-365), **not re-run here**.
- **Accepted constraints:**
  - no minting, no e-mail, no request-supplied identity, no cross-request cache;
  - merged-Person bindings resolve to the survivor; more than one of O's references → `Ambiguous`;
  - identity ≠ authority (claims still need Governance evidence).

  (I-TDD-02 rev 12 §7, §18; D-363.)
- **Legacy organisations cannot enter the registry in release 1:** VERIFIED IMPL (`FoundOrganisation.php:44-45`).
- **Open:** I-6 (bootstrap claim), I-7, ID-07, ID-08 (DEVELOPMENT-STATUS).

## 9. Governance verification

- **ACCEPTED RULE:**
  - authority only from competent acts (D-1a, D-167, D-291);
  - AuthorityCheck with a citation, or Unknown (D-357 … D-362);
  - root-unit newsletter editor covered; forum moderator deferred (D-360);
  - knowledge boundary (D-357).
- **Implementation:** S3-1a … S3-1d-2 accepted for dev/test. **No consumer is wired yet** (§6).
- **Challenge policy** PG-1 … G-34, G-26a: accepted, **numbers pending** (PBDIGIT-400). Representation open (G-26b).

## 10. Membership verification

- **ACCEPTED RULE:** ledger authoritative and append-only, with forward-only corrections and history "as known at τ" (D-163, D-177, D-287); registry organisations use the ledger, no stored flag, no interim adapter (D-160, D-219 (1)).
- **VERIFIED IMPL:**
  - per-organisation migrations (`config/organisation_routing.php:23`);
  - authority port as in §6;
  - **no route reaches `*\Organisational` code** (Round 2/3 search; not re-run).
- **Not built:** admission (MEM-07), import (PBDIGIT-401), read contracts (MEM-12), S3-1e wiring.

## 11. Tenancy and persistence verification

| Element | Accepted source (scope) | Implementation | Classification |
|---|---|---|---|
| one central DB plus one DB per organisation | **D-164** | central: Identity, Platform, Reference Geography; per-organisation: Membership, Governance (`config/organisation_routing.php:21-25`) | ACCEPTED RULE; VERIFIED IMPL |
| one cluster; registry organisations on the ledger; no stored flag | **D-219** (1), (4) | registry routing | ACCEPTED RULE |
| connection factory: one connection name per organisation, never re-pointing a shared name | **D-222** (technical) | `OrganisationConnectionFactory` (inventory); A-5 | ACCEPTED RULE; CI-WIRED (A-5, routing test) |
| routing and isolation accepted | **D-235** | T-1 … T-26 on a local PostgreSQL cluster | ACCEPTED; **LOCAL CHECK ONLY** |
| **Contestation, Adjudication, Election storage** | D-164 places business data per organisation; **baseline v1.1 §1 lists Contestation and Adjudication as "unresolved (U-1)"**; Election and Voting [DEF] | migrations registered with the default migrator (`ContestationServiceProvider.php:57`, `AdjudicationServiceProvider.php:73`, `ElectionServiceProvider.php:52`); **no connection set in the six migration files**; **not** in the organisation migration paths | **UNRESOLVED decision with a current central arrangement** (not a confirmed deviation); consequence: if U-1 rules "per organisation", these tables need moving (no design here) |
| legacy `organisation_id` / `BelongsToTenant` scoping | CLAUDE.md (legacy) | — | NOT ENFORCED (no check found) |

## 12. Reference Geography verification

- **ACCEPTED RULE:**
  - Generic (D-211, D-217);
  - ratified design (D-93) and its rules D-81 … D-92, D-226 … D-232;
  - design gate closed (D-267);
  - use by organisations is a later release (D-147);
  - jurisdiction is Governance's;
  - organisation units ≠ official units (baseline v1.1 §4a).
- **Implementation:** built and CI-WIRED guards; no licensed data; release-1 member geography uses the **legacy** `app/Contexts/Geography` (D-284).
- **Open:** P-1, P-3.
- **Latent tension:** the consolidation design proposes "Supporting", never decided (GAP-D4).
- **External research** (Round 3; not decisions): CLDR carries the M49 tree under a permissive licence; GADM and GISCO geometries are non-commercial; OSM is share-alike.

## 13. Election and Voting verification

- **Live** election and voting: legacy paths (D-289); five-step two-code flow; **votes and results without voter linkage** (CLAUDE.md invariant).
- **Enforcement:**
  - legacy anonymity: `tests/Feature/VoteAnonymityTest.php`, part of the `Feature` suite (`phpunit.xml:19`), **which no workflow runs**: LOCAL CHECK ONLY;
  - greenfield anonymity: the GreenfieldCore token scan, CI-WIRED.
- **New-model** Election and Voting: [DEF] (D-146).
- **Placement:** `ADR_20260813_1722` is **PROPOSED** (:3), while `VotingEntitlementSinglePointTest.php:38-40` already treats `app/Contexts/Elections/Domain/...` as the governed home (VERIFIED).
- **External legal research** (Round 3): not a legal opinion.

## 14. Contestation and Adjudication verification

- **ACCEPTED RULE:** Contestation carries and routes; Adjudication determines; Governance applies effects (baseline v1.1 §3, §5; D-202 item 8, D-212).
- **Implementation:** election path only.
- **Open:** U-1, U-6, G-26b, ARB Q4, audit ownership, PBDIGIT-181 (BLOCKED), PBDIGIT-196 (Session C readiness review, ARB package and QA of 2026-11-23).

## 15. Evidence, audit and temporal integrity

| Rule | Source | Status |
|---|---|---|
| append-only history; forward-only correction | RA §9; D-71, D-202, D-206 (baseline v1.1 :201); D-287 | ACCEPTED RULE; behaviour LOCAL CHECK ONLY |
| refusal beyond the knowledge boundary | D-357 | ACCEPTED; behaviour LOCAL CHECK ONLY |
| decision basis stored | D-358, D-340 | ACCEPTED |
| audit as a platform capability; its scope open | BDR-09; Q-BR5 (DEVELOPMENT-STATUS §B) | UNRESOLVED |
| outbox is delivery, not audit | Session C QA 2026-11-23 (analysis) | INFERENCE |

## 16. Security and privacy verification

- **ACCEPTED RULE:**
  - isolation (D-164, D-222, D-235);
  - staff access only by per-case grant (D-166, D-170);
  - no default authority (D-167);
  - login address for account security only (D-102, D-179);
  - privacy-preserving references (D-75);
  - security fixes D-279 … D-286.
- **Recommendations, not rules:** GDPR Art. 9 implications, a processor contract and a DPIA (Round 3 research).
- **Security finding (separate; not handled here):** a plaintext database password is committed in three CI workflow files (`greenfield-merge-gate.yml`, `greenfield-quality-tier.yml`, `role-permission-verification.yml`; first committed 2026-07-26). Verified only as present; **not reproduced, not investigated for reuse, not remediated.** **It needs separately authorised security handling** (Q-5).

## 17. Modular monolith and delivery boundaries

- **One Laravel 12 application.** `composer.json` requires `laravel/framework ^12.0`; the upgrade ADR is accepted (reported). **`CLAUDE.md:125` still says Laravel 11** (VERIFIED).
- Contexts are namespaces with their own providers.
- Per-organisation migration paths for Membership and Governance only.
- Integration in-process through ports, adapters and the Shared outbox and inbox.
- **Delivery may read with Eloquent** (A-4; CLAUDE.md Rule 5) but may not import Infrastructure or write ports (A-4, CI-WIRED).
- Frontend governed by the frontend baseline (NOT VERIFIED here) and P-14.

---

## 18. Architecture enforcement matrix

Categories as commissioned. **No row is "CI-ENFORCED, EVIDENCE VERIFIED"**, because no CI result was inspected.

| Rule | Source | Mechanism | Scope / blind spots | Workflow / trigger | Executed here? | Category |
|---|---|---|---|---|---|---|
| A-1 … A-6 | hexagonal baseline | `ArchitectureRatchetTest` | all `app/Contexts` and `routes`; not `app/Domain/*`; strings and Eloquent writes are blind spots; 206 debt entries | `architecture-ratchet.yml` (any push, PR); `greenfield-merge-gate.yml` (PR; push to main, postgressql) | no | **CI-WIRED, RESULT NOT VERIFIED** |
| context-specific guards (Identity, Platform, Membership, Governance, Reference Geography, tenancy routing, single writers) | various accepted decisions | `tests/Architecture/*` (static) | per test | merge gate (PR) | no | **CI-WIRED, RESULT NOT VERIFIED** |
| dependency layering | hexagonal baseline | Deptrac | **Contestation, Adjudication, Election, Shared only** (`deptrac.yaml:43-47`) | merge gate | no | **PARTIALLY ENFORCED** |
| static typing | — | PHPStan max | Contestation, Adjudication, Election (`phpstan-greenfield.neon:16-19`) | merge gate | no | **PARTIALLY ENFORCED** |
| greenfield behaviour and anonymity scan | ADR-T11 etc. | GreenfieldCore suite | Contestation, Adjudication, Election, Shared | merge gate | no | **CI-WIRED, RESULT NOT VERIFIED** |
| tenancy behaviour T-1 … T-26; ledger; governance; Identity and Platform PostgreSQL | D-235, D-287, D-357 … | `phpunit.membership-pg.xml` | new contexts | **none** | no | **LOCAL CHECK ONLY** (results reported in acceptance acts, not re-run) |
| new contexts' unit and feature suites | — | `phpunit.xml` Unit, Feature | — | **none** | no | **LOCAL CHECK ONLY** |
| legacy vote anonymity | anonymity invariant | `tests/Feature/VoteAnonymityTest.php` | legacy votes | **none** | no | **LOCAL CHECK ONLY** |
| legacy tenancy scoping | CLAUDE.md | none | legacy | — | — | **NOT ENFORCED** |
| CLAUDE.md Rules 3, 4, 6, 8, 9, 10 | runtime guidance | none (final classes partly) | — | — | — | **NOT ENFORCED** |
| legacy constitutional suites | — | `membership-architecture.yml`, `regression-detector.yml` | legacy | push to main, postgressql (and phase-*) | no | **PARTIALLY ENFORCED: failures masked** (`|| true`: 2 and 3 occurrences) |

## 19. CI assessment

**Configuration (read):**
- **Suites wired:**
  - the whole `tests/Architecture` directory, Deptrac, PHPStan-greenfield and GreenfieldCore (`composer merge-gate`, `composer.json:73-78`), via `greenfield-merge-gate.yml` on **any pull request** or a push to `main` / `postgressql`;
  - the ratchet alone on **any push or PR**;
  - legacy grep gates and constitutional tests on pushes to the main branches.
- **Not wired:**
  - `phpunit.membership-pg.xml`, `phpunit-pgsql.xml`, `phpunit.pbdigit274.xml`;
  - the `Unit` and `Feature` suites outside GreenfieldCore;
  - `composer test`.
- **Database in CI:** ephemeral `postgres:15` service containers only. No `secrets.*`, no deployment step, no write permissions found (Round 3, re-checked).

**Execution (not inspected):** no CI result was read; whether the merge gate passes today is **NOT VERIFIED**.

**Branch limitation:**
- `election-flow-updated` has **no pull request** (NOT VERIFIED: none was looked up) and is **233 commits ahead** of its remote;
- a push would trigger only the ratchet;
- the merge gate needs a pull request.

**Recommendation for Principal review** (no action taken):
1. Decide whether this branch should reach CI through a pull request (an outward-facing act; separate authorisation).
2. Consider wiring the PostgreSQL suites and the legacy anonymity test (a CI change; separate authorisation).
3. Consider removing failure masking in the two legacy workflows.
4. Optionally allow a **read-only** inspection of past CI runs, to lift "RESULT NOT VERIFIED" where history exists.

---

## 20. Architecture deviation and gap classification

The old GAP-01 … GAP-17 are reclassified. **Confirmed architectural deviations in new-model code: none.**

| New ID | Old | Classification | Finding | Evidence | Boundary | Principal / ARB decision? | Implementation authorised? |
|---|---|---|---|---|---|---|---|
| **PL-1** | GAP-01 | PLANNED / NOT YET DUE | Deliberation, Communication (new), Organisation have no or minimal code | namespace search; D-351 steps 3–6 | those contexts | no | no |
| **IG-1** | GAP-03 | INTEGRATION GAP (planned) | Membership's `AuthorityCheckPort` is not bound to Governance's AuthorityCheck; no container binding found | §6 | Membership ↔ Governance | no (S3-1e in D-351 step 2) | no |
| **TC-1** | GAP-02, GAP-04 | TEST COVERAGE GAP | new contexts' unit, feature and PostgreSQL suites are not CI-wired | §19 | Identity, Platform, Membership, Governance, Reference Geography | yes (CI scope, Q-4) | no |
| **TC-2** | GAP-06 | TEST COVERAGE GAP | legacy vote-anonymity test not CI-wired | §13 | Election / Voting (legacy) | yes (Q-4) | no |
| **EG-1** | part of GAP-02 | ARCHITECTURE ENFORCEMENT GAP | Deptrac and PHPStan cover three contexts plus Shared; A-3 has no per-pair matrix | §18 | all other contexts | yes (Q-4) | no |
| **EG-2** | GAP-17 | ARCHITECTURE ENFORCEMENT GAP | CLAUDE.md Rules 3, 4, 6, 8, 9, 10 unchecked; legacy tenancy scoping unchecked | §18 | all | later | no |
| **EG-3** | new | ARCHITECTURE ENFORCEMENT GAP | failure masking (`|| true`) in two legacy workflows | §18 | legacy | later | no |
| **UD-1** | GAP-08 | UNRESOLVED ARCHITECTURAL DECISION | storage of Contestation, Adjudication, Election (U-1; Election and Voting [DEF]); currently central | §11 | Contestation, Adjudication, Election | yes (ARB, U-1) | no |
| **UD-2** | GAP-09 | UNRESOLVED ARCHITECTURAL DECISION | audit ownership (Q-BR5); evidence window outside elections | §15 | all | yes (ARB) | no |
| **UD-3** | GAP-16 | UNRESOLVED (placement) | the founding officer's bootstrap claim (I-6) is needed for a new organisation to work end to end; its D-351 position is not explicit | I-4 plan §3; D-351 | Identity, Governance | yes | no |
| **DT-1** | GAP-05 + GAP-07 | DOCUMENTATION / TRACEABILITY GAP | hexagonal baseline accepted (Principal review 2026-11-13; PBDIGIT-348 DONE), including the **Shared ruling**, but **no register row** | §3, §7.1 | all | yes (Q-2, Q-3) | no |
| **DT-2** | GAP-14 | DOCUMENTATION / TRACEABILITY GAP | baseline v1.1 header reads "PROPOSED" although ratified (D-214) | §3 | all | owner action | no |
| **DT-3** | GAP-13 | DOCUMENTATION / TRACEABILITY GAP | repository `CLAUDE.md` overview: "Voting Platform" (:1), "election management and voting platform" (:5), "Laravel 11" (:125), status tables | VERIFIED | all AI sessions | owner action | no |
| **DT-4** | GAP-12 | DOCUMENTATION / TRACEABILITY GAP | election placement ADR PROPOSED while tests treat the placement as settled | §13 | Election | yes | no |
| **DT-5** | §24 (candidate) | DOCUMENTATION / TRACEABILITY GAP | ADR-008 ("Accepted", :3) presents the legacy Geography as the governed platform (:14) | §21 | Geography | owner / Principal | no |
| **GD-1** | GAP-10 | DOCUMENTATION / TRACEABILITY GAP (latent classification tension) | Reference Geography: D-211 Generic vs the consolidation design's proposed Supporting | §12 | Reference Geography | only if raised | no |
| **LD-1** | GAP-11 | HISTORICAL / LEGACY DUPLICATION | three committee implementations, legacy Geography, three election homes, `Trust`, dangling imports of `TenantAuth` / `Subscription` namespaces; retirement "later" (D-284) | ratchet A-3 classes; inventory | Membership, Governance, Election | later (transition position deferred) | no |
| **SF-1** | GAP-15 | SECURITY FINDING | plaintext credential in committed CI workflows | §16 | CI | yes (Q-5; separate task) | no |
| **PR-1** | (§23 candidate) | PRODUCT REACHABILITY GAP | no new-model journey completable | §22 | — | no | no |
| **NV-1** | new | NOT VERIFIED | test and CI results; frontend baseline status; production configuration | §24 | — | — | — |

---

## 21. Documentation reconciliation (recommendations only; nothing edited)

| Document | Actual status | Relevant authority | Specific contradiction | Risk of misuse | Recommended action (owner or Principal) |
|---|---|---|---|---|---|
| Strategic DDD Baseline v1.1 | ratified (D-214) | D-214 | header :5 "PROPOSED" | readers treat it as unratified | annotate the header (status note only) |
| Hexagonal DDD baseline | accepted (Principal review 2026-11-13) | review act; PBDIGIT-348 | none; acceptance **not in the register** | its rules (incl. the Shared ruling) look untraceable | record the acceptance in the register (Q-2) |
| Revision 1.3 | working reference (D-290) | D-290 | its contradictions are listed in D-290 | taken as authoritative | none (D-290 already governs) |
| `docs/adr/ADR-008-geography-domain-consolidation.md` | "Accepted" (2026-05) | pre-register ARB | presents the legacy Geography as the governed platform (:14); ties committee hierarchy to geography (reported :131-139), against D-80 and baseline v1.1 §4a | an AI session extends the legacy Geography as "the platform" | Principal: mark as superseded in part, or confirm a limited scope |
| `ADR-004`, `Certified_Strategic_Architecture_Landscape_v1.0.md` | accepted pre-register | pre-register | different context counts (reported) | wrong context model | annotate as historical |
| `ADR_20260813_1722` | PROPOSED | none | tests already rely on its placement | placement authority unclear | Principal: accept or cite another authority (DT-4) |
| repository `CLAUDE.md` overview | runtime guidance | none | positioning, Laravel version, status tables (VERIFIED) | every AI session reads it first | owner edit |
| `docs/publicdigit/business_case/*` | business case (2026-10-19) | none | voting-platform positioning | external messaging | annotate |
| DEVELOPMENT-STATUS §B | living status | — | lists 9 contexts as pointers | read as the full list | clarify (owner) |
| `context-map.md`, `strategic-design-status.md`, rev 3, revisions 1 … 1.2.1, `20260801_2052_part*.md` | superseded or historical | D-214 (4) | — | low | none |
| **`publicdigit-architecture-baseline-v1.0-candidate.md`** (Session C, uncommitted) | **superseded by this review** | none | its name suggests a competing baseline | **high if committed as is** | Principal: delete, or move under `reviews/` as history (Q-6) |

---

## 22. Product reachability analysis (analytical hypotheses; nothing selected)

| Journey | Intended outcome | Contexts | Accepted capabilities needed | Implemented | Reachable | Remaining dependencies (evidence) |
|---|---|---|---|---|---|---|
| SJ-A | a new organisation is founded and its first officer enters it | Platform, Identity, Governance | registry, founding, R-1 and `isBound`, founding registrar | registry, founding (`FoundOrganisation`), I-4, founding registrar record | **no** | I-6 bootstrap claim (UD-3); for production O-1, D-288 |
| SJ-B | admit or import a member; the member sees their standing | Membership, Governance, Identity, Organisation (interim root) | ledger, AuthorityCheck, read contracts | ledger S2, AuthorityCheck (Governance side) | no | admission design (MEM-07), import (PBDIGIT-401), MEM-12, S3-1e (IG-1) |
| SJ-C | the designated editor sends a newsletter to members in good standing | Communication, Governance, Organisation, Membership | editor AuthorityCheck, standing, contact capability | editor AuthorityCheck (D-362) | no | Communication context, Organisation contact query (D-354), SJ-B; counsel for production (D-353) |
| SJ-D | a challenge is determined | Contestation, Adjudication, Governance | challenge lifecycle beyond elections | election path | election path only | ARB items; outside D-351 |

---

## 23. Principal questions and recommendations

| Q | Question | Recommendation (not a decision) |
|---|---|---|
| **Q-1 Naming** | what to call this document | **"PublicDigit Architecture Conformance and Traceability Review"**: it says what the document does (checks conformance, traces rules), carries no version number that competes with v1.1, and cannot be mistaken for a baseline. No register entry is needed for a name |
| **Q-2 Hexagonal baseline** | its acceptance (2026-11-13) is evidenced in the document and PBDIGIT-348, but not in the register | record the acceptance and its three rulings in the register through the usual numbering process (Session A owns the register). The missing row does **not** invalidate the acceptance |
| **Q-3 Shared kernel** | is the D-214 wording "no shared kernel" consistent with Shared? | the evidence shows an **explicit Principal ruling** ("technical library, never a shared domain kernel") enforced by A-6. Recommend recording that ruling with Q-2, so both texts are visibly consistent. Whether identifier types in Shared are "business concepts" stays a question for you, not inferred here |
| **Q-4 CI scope** | §19 | authorise, separately and in order: (a) read-only inspection of past CI runs; (b) a decision on a pull request for this branch; (c) wiring the PostgreSQL suites and the legacy anonymity test; (d) removing failure masking |
| **Q-5 Credential** | §16 | commission a separate, prioritised security task (reuse check, rotation, moving the value to CI secrets). Nothing done here |
| **Q-6 (new) superseded candidate file** | the uncommitted `publicdigit-architecture-baseline-v1.0-candidate.md` | delete it (it is Session C's own uncommitted draft), or keep it under `reviews/` as history; do not commit it at the architecture root |

## 24. Evidence limitations

- **Directly verified in this review:**
  - shared-kernel wordings (baseline v1.1 :168; hexagonal :3-10);
  - Shared contents (31 files);
  - register search (no "hexagonal" or "PBDIGIT-348");
  - PBDIGIT-348 status line;
  - migration registration (three providers; `config/organisation_routing.php:21-25`; no connection in the six migration files);
  - the `AuthorityCheckPort` implementations and absence of a binding in Membership providers;
  - the absence of Deliberation and Communication namespaces;
  - legacy Voting use;
  - ADR-008 :3, :14; `CLAUDE.md` :1, :5, :125;
  - baseline header :5;
  - `ADR_20260813_1722` :3; `VotingEntitlementSinglePointTest.php:38-40`;
  - ratchet ceilings and count; Deptrac and PHPStan paths;
  - `phpunit.xml` suites; the remote host.
- **Taken from earlier same-model inventories, not re-checked:**
  - the per-test descriptions in the supporting enforcement document;
  - ratchet class counts per family;
  - ADR-004 and Landscape context counts;
  - ADR-008 :131-139;
  - the frontend baseline's status;
  - the push intake deserialisation detail.
- **Not verified at all:**
  - any test or CI result;
  - production configuration;
  - credential reuse;
  - whether a pull request exists;
  - legal and licensing conclusions (research only).
- **The binding search** was a text search of Membership's providers. A binding elsewhere (another provider, by string) cannot be fully excluded. Confidence: medium-high.

## 25. What was not authorised and not done

No implementation, test run, test change, CI change or run, guard change, migration, configuration change, credential handling, ticket, backlog or roadmap change, register change, Principal decision, ADR, edit to any other document (including the superseded candidate and the session log), staging, commit, push, merge or production action.

**Supporting document:** `docs/publicdigit/architecture/reviews/2026-11-26-architecture-baseline-enforcement.md` is retained unchanged. Its labels ("ENFORCED") should be read through §2.2 and §18 of this review; it was not rewritten, because no factual error in it was found that changes a conclusion.
