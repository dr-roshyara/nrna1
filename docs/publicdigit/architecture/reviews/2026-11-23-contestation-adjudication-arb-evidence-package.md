# Contestation and Adjudication: ARB evidence package (Session C, preparation only)

| | |
|---|---|
| **Date** | 2026-11-23 |
| **Commission** | "Session C — Principal Instructions: Contestation / Adjudication Architecture Preparation and Evidence Clarification" |
| **Status** | **Evidence and options for the ARB. Not an accepted design, not a contract, not an implementation authorisation.** Nothing here is decided. |
| **Companion** | `2026-11-23-contestation-adjudication-readiness-review.md` (revision 2): code evidence (§3, §4, §12–§15) and the G-33 / G-34 briefs (§6) |
| **Labels** | [V] verified in code or record · [R] reported by another record · [I] inferred · [P] proposed · **[PDP]** Principal decision pending |
| **Repository** | `election-flow-updated`, HEAD `25fa09330`; nothing staged; no Session A or other-session file touched; decision register and PBDIGIT-400 untouched |
| **Update (2026-11-26, Principal decision G-26a)** | **G-26a = hybrid vocabulary ACCEPTED [PA], 2026-11-26** (validation report §4.9; PBDIGIT-400 B11). Updated §4, §9, §10.2, §11 only. G-26b remains an ARB question. |
| **Update (2026-11-23, "Record Principal Decisions G-33 and G-34")** | **G-33 = Option B and G-34 = Option A ACCEPTED [PA], 2026-11-23** (validation report §4.8; PBDIGIT-400 B9, B10; not yet numbered). Updated §1, §4, §6 (Q4, Q6, Q7), §9, §10.2, §11 only. The ARB subjects themselves remain **undecided**. |

---

## 1. Purpose and boundaries

This package prepares six subjects for the Architecture Review Board, so that it can decide them **after** the Principal settles G-33 and G-34 (*settled 2026-11-23: G-33 = B, G-34 = A*):
- U-1 (storage);
- U-6 (challenge targets);
- G-26a/b (categories and review arrangements);
- G-27 (onboarding enforcement);
- the Governance reviewer-competence query;
- T-10 (non-election remedies).

**Context boundary held throughout:**
- **Contestation consumes Governance's authoritative answer.**
- It never inspects Governance tables, never interprets organisational rules, and never decides reviewer competence or independence.
- **Adjudication** issues determinations.
- **Governance** owns organisational authority and applies authorised effects (baseline :91-92 [V]).

---

## 2. U-1: where Contestation and Adjudication data is stored

**Evidence:**
- Baseline U-1: "where Contestation and Adjudication data is stored (central or per organisation): D-164's list does not name them" [V baseline :228]. E-2 says "none for release 1; decide in the D-212 change request" [V baseline :295].
- `challenges` has an `organisation_id` column, and the model uses tenant scoping ("Tenant scope is applied by the model's BelongsToTenant trait") [V `EloquentChallengeRepository.php` docblock; migration :21].
- Both contexts' migrations live in a `…/Migrations/Tenant/` folder (`Contestation/…/Migrations/Tenant/2026_07_09_000001_create_challenges_table.php`; `Adjudication/…/Migrations/Tenant/…`) [V paths]. Governance's organisational record uses a separate `OrganisationMigrations` family [V path]. **What "Tenant" means for the connection or database used was not verified (NFV).** **The existence of an organisation column, or of the folder name, does not settle storage ownership** [I].

| Criterion | **Central storage** (one platform store, organisation-scoped rows) | **Organisation-scoped storage** (each organisation's own store, as Governance's organisational record) |
|---|---|---|
| Aggregate ownership | unchanged: Contestation owns Challenge, Adjudication owns Determination | unchanged |
| Organisation isolation | by row scoping (application-enforced) | by store (structural) |
| Tenant boundary | a query bug could cross organisations | crossing requires a deliberate cross-store act |
| Referential integrity | references to Governance / Membership facts are cross-store in **both** options (they are other contexts' facts) | same; plus the challenge sits next to the decisions it contests |
| Cross-context access | published language only, in both | published language only |
| Audit | one place to retain and query | per-organisation retention; platform-wide statistics need aggregation |
| Operations | one migration path | per-organisation migration path (as Governance S3-1c uses) |
| Consistency with existing choices | Contestation and Adjudication both use the `Tenant` migration family with an organisation column [V]; its meaning is NFV | Governance's organisational record (`OrganisationMigrations`) [V] |

**[I]:** the two contexts already share one migration family, but Governance uses another. The ARB should decide U-1 **for both contexts together**, and state how it relates to Governance's per-organisation record.

**ARB question U-1:** central or organisation-scoped storage for both contexts, and does the choice follow D-164's per-organisation principle? **[PDP] none** (an ARB decision, inside the D-212 change request).

## 3. U-6: challenge targets beyond elections

**Evidence [V]:**
- `TargetType` is a **closed set**: `ElectionResult`, `Determination`. Adding a case "is a Published Language change … flows into `DeterminationIssued v2` … Do NOT add a case without an ADR-UL evolution" (`TargetType.php:10-18`).
- `ContestedOutcomeRef` requires an `ElectionId`: "Election-scoped by construction".
- Adjudication has its own copies of `ElectionId`, `TargetType`, `ContestedOutcomeRef` (`app/Contexts/Adjudication/Domain/Determination/`).

**What the accepted policy needs represented [R: validation report §4.5–4.7]:**
- challenges against a **rule** (PG-3);
- against a **Governance resolution** or a **Membership act** (e.g. suspension, exclusion; D-65, D-70, D-212);
- against a **moderation act** (D-53, D-167);
- each in an organisation, not an election.

**Published-language implications [I]:**
1. The contested reference can no longer require an election. Either the election becomes one kind of scope among several, or a separate reference family exists.
2. `ChallengeRouted` and `DeterminationIssued` consumers (Election's correction loop) must keep working unchanged: a versioned evolution, not an in-place change.
3. Anonymity: election targets must stay free of voter or vote content (ADR-T11). Non-election targets name decisions **about** identified members, which is permitted; the challenge raiser is an identified standing actor [V `RaiserStandingRef`].

**Questions for an ADR-UL decision:**
- (a) one target vocabulary or two (election and organisational)?
- (b) which decision kinds, and named by whose published language (Governance, Membership, Deliberation)?
- (c) does the target carry the **original decision date** (temporal facts, readiness §15), or is it asked of the owning context?
- (d) versioning of `ChallengeRouted` / `DeterminationIssued`.

**No target type is added here.**

## 4. G-26a / G-26b: categories and review arrangements

| | **Business vocabulary (G-26a)** | **Technical representation (G-26b)** |
|---|---|---|
| Question | which decisions are challengeable, by whom reviewed, in what words | how these organisational rules are stored, versioned and queried |
| Decider | **Principal**: **decided 2026-11-26, hybrid** | **ARB** (G-26a now decided) |
| Owner | the organisation's rules (D-Q1 = B) | **Governance** (it owns organisational rules) [I from baseline :91-92 and D-Q1] |

**Vocabulary alternatives (G-26a)** (*decided 2026-11-26: hybrid; kept as the options decided on*):

| Option | For | Against |
|---|---|---|
| Organisation-specific | full autonomy | members see different words everywhere; mapping each decision to a category is harder |
| Platform-defined | consistent; easy to explain | fits unusual statutes poorly |
| Hybrid (small platform set plus organisation additions) | balance | more design |

**Representation (G-26b), evidence:**
- The rule catalogue **proposal** defines shared parts for every provision: `RuleScope`, `RuleValidity` (`effectiveFrom`, `effectiveUntil`, `recordedAt`), `RuleSource` (adopting resolution part, filed evidence) and actor form [V proposal §2].
- **Only rule type 5 (rule-making competence) is accepted (D-338)** [V PBDIGIT-395 :9]. Types 1–4 are a proposal. **PBDIGIT-395 is not accepted in full.**

**Representation options for the ARB [P]:**
- (i) review competence as a **form of an existing type** (appointment type 1, or delegation type 3);
- (ii) a **new rule type**, which needs an explicit architecture decision. **None is created here.**

**Dependencies:**
- **G-33 (decided B):** an arrangement recorded at onboarding need **not** carry an independence provision; a reviewer who becomes available after a challenge exists needs one (G-31). The representation must therefore let Governance tell the two apart (when the competence became available relative to the challenge).
- **G-34 (decided A):** the competence's adoption date is checked against the submission time **in every category**, together with whether the reviewer is the body that made the challenged decision.
- Also: G-29 (explicit non-challengeable categories are part of the arrangement), and the Governance query (§6).

## 5. G-27: onboarding enforcement

**Ownership split:**
- **Platform** owns the organisational registry status and onboarding progression: `pending` precedes `provisioning`, with no technical operation until verification and the service-operation grant (D-185 [V]); `PlatformStatus` [V].
- **Governance** owns the **content** of review arrangements.

**Possible information flows [I]; nothing is created here:**

| Flow | Effect | Risk |
|---|---|---|
| Governance tells Platform "arrangements declared" (a fact Platform receives) | Platform gates progression without reading rules | Governance must exist for the organisation **before** onboarding completes (sequence question) |
| Platform asks Governance (a published query) | same, pull instead of push | Platform depends on Governance availability at the gate |
| The founding application itself carries the declaration, later transferred to Governance | gate stays inside Platform's founding flow (PBDIGIT-345 / PL-08 [R]) | Platform would hold rule content, even briefly: a boundary risk |

**Dependencies:**
- **PG-14** (existing organisations) [PDP];
- whether an organisation may declare **no** category challengeable [PDP];
- G-26a/b (what "declared" means).

## 6. Governance reviewer-competence query: business questions only

**Status:** a future published-language query (ARB question 4). **Not a contract. S3-1d is separately gated** by the Principal's go (DEVELOPMENT-STATUS item 1 [V]).

The answer, for **one challenge** about **one decision** in **one organisation**, must let Contestation act **without interpreting rules**. Business questions it must answer:

| # | Question | Why | Policy |
|---|---|---|---|
| Q1 | Is this decision's category challengeable, explicitly not challengeable, or not covered by the recorded arrangements? | three different member outcomes | PG-1, G-29 |
| Q2 | Which reviewer is authorised **now**, if any? | routing | PG-3, G-32 |
| Q3 | On what basis (which provision, adopted by which resolution)? | traceability, legitimacy | PG-3, D-338 |
| Q4 | When was that authority **adopted**, and when **recorded**? | compare with the submission time | G-30; G-34 (A: every category) |
| Q5 | Which rule version was in force on the **original decision date**? | the substantive standard | PG-2 |
| Q6 | Is the reviewer the **challenged body itself** (or the challenged rule-making body)? | self-review | PG-4, G-30, G-34 |
| Q7 | Is independence **required** for this reviewer, and has the organisation **defined** it? Under G-33 = B: required only for a reviewer who became available **after** the challenge existed; not a precondition for a body recorded at onboarding | waiting reason | G-31; G-33 (B) |
| Q8 | Is the answer complete up to the requested date, or beyond Governance's completeness boundary (`governanceClosedThrough`)? | refuse rather than guess | *QA correction:* the boundary `governanceClosedThrough` exists in S3-1c [V: `PostgresGovernanceStore.php`, `GovernanceDecisionLogCloser.php`]; that S3-1d queries **refuse** beyond it is a **plan statement** [R: S3-1 plan GQ-2; D-347], not implemented code. Earlier label "[V]" was too strong |
| Q9 | If no reviewer: which waiting reason applies (none designated; self-review not permitted; independence undefined; historical rules unavailable)? | the member's visible status | PG-13, G-31, G-24 |

**Contestation records the answer; it never derives one.**

## 7. T-10: non-election remedies

**Boundary [V baseline :91-92]:**
- Contestation **carries and routes**.
- Adjudication **issues the determination**.
- **Governance (and Membership) apply authorised effects**: "Adjudication never writes them".

**Questions arising from the current models [V]:**
1. `Legitimacy` has `Legitimate` / `Illegitimate`, shaped for election legitimacy. Is a rule challenge's outcome ("the rule was not properly adopted") the same verdict, or a different one?
2. `Determination` carries `IssuedByAuthority` and `Jurisdiction` as opaque strings. For organisational challenges, must they reference the Governance basis (Q3 above)?
3. What effect follows a determination against a rule or a suspension, and which context applies it, by which published fact?
4. D-71 (the challenged act stays effective) and D-212 (exclusion by tribunal) must hold.

**No remedy is designed. D-212 is not changed.**

---

## 8. Member and organisation visibility: business-level read requirements

| Need | Requirement (business level) | Not included |
|---|---|---|
| **Member: own challenge** | the member can see each of their challenges: subject, date submitted, current status, and, when waiting, **the reason** (no authorised reviewer; independence not defined; outside the recorded arrangements); later the outcome | no other member's challenges |
| **Organisation representatives** | authorised representatives can see **waiting** cases of their organisation, with reasons, **read-only** | **seeing grants no authority** to decide, route, appoint or dismiss |
| **Authority to decide** | comes **only** from Governance's competence answer (§6) | never from visibility or from platform roles (D-311, D-166) |
| **Notification delivery** | **not decided**: N-1, N-2 and G-28 open; no e-mail, SMS, push or reminder assumed | — |
| **Audit history** | the challenge's life (submitted, waited, became reviewable, routed, determined) must be reconstructable | mechanism is an ARB question (readiness §13). *QA:* an accepted ARB ruling already governs **retention**: the "Evidence Preservation Window" (Contestation Window + Maximum Adjudication Duration + Legal Safety Margin), **attached to the election instance** [R: `docs/implementation/EPIC-003_Tactical_DDD_Entry_Assessment.md:179`, ARB 2026-07-25]. **What window applies to non-election challenges, which can wait indefinitely (PG-13), is an open ARB question** |
| **G-29, kept separate** | an **explicitly non-challengeable** category is a recorded rule, shown as such; it is **not** "missing arrangements" | its member-facing handling is open (G-29) [PDP] |

**No read contract, API, route, UI or projection is finalised.**

---

## 9. Readiness and dependency matrix (revised)

| Item | Accepted Principal decision | Open Principal decision | Existing architecture decision required | ARB clarification required | External context dependency | Implementation authorisation | Evidence still missing | Prepare now | Must stay stopped |
|---|---|---|---|---|---|---|---|---|---|
| Waiting / resume lifecycle (T-2, T-7) | PG-13, G-30, G-32, **G-33 (B), G-34 (A)** | — (policy settled 2026-11-23) | U-6 / ADR-UL | audit mechanism (§13 of readiness) | Governance answer (§6) | none | — | state requirements in business terms | tactical design |
| Reviewer competence answer (T-5, T-6) | PG-3, PG-4, G-30, G-31, **G-33 (B), G-34 (A)**, **G-26a (hybrid)** | — | — | ARB question 4; G-26b | Governance S3-1d | none (S3-1d needs its own go) | — | business questions (§6, done) | contract |
| Non-election targets (T-1, U-6) | PG-3, D-Q1, G-26a (hybrid) | — | **ADR-UL** evolution (category ≠ target type) | versioning | Governance, Membership, Deliberation vocabularies | none | — | ADR-UL question list (§3, done) | target types |
| Storage (U-1) | — | — | **D-212 change request** | central vs organisation-scoped | Platform | none | outbox rows kept indefinitely by default, no retention policy (QA); non-election evidence window undefined | options (§2, done) | migrations |
| Categories / arrangements (G-26a/b) | D-Q1, PG-1, **G-26a (hybrid)** | — | rule type: needs decision (D-338 line) | representation | Governance | none | stakeholder vocabulary evidence | options (§4, done) | rule type |
| Onboarding enforcement (G-27) | PG-1 | **PG-14**, "no challengeable category" | — | flow direction | Platform, Governance | none | founding-application design (PBDIGIT-345) | options (§5, done) | flags, events |
| Submission persistence (T-3) | — | — | — | none | — | **needs a story and the Principal's go** | RED reload test | backlog proposal (§10.1) | code |
| Remedies (T-10) | D-71, D-212 | — | D-212 change request | verdict and effects | Governance, Membership | none | — | questions (§7, done) | remedy design |
| Visibility (T-8) | PG-13 (member informed) | **G-28** (N-1, N-2), **G-29** | — | read-contract placement | Communication (notifications) | none | — | requirements (§8, done) | contracts, UI |
| Missing historical rules | PG-2 | **G-24** | — | "version unknown" answer | Governance | none | — | — | design |
| Moderation challenges (S5-f) | D-53, D-167, D-71 | **PG-15**, P-5 | X-4 | — | Deliberation (not built) | none | — | — | S5-f design |

**Boundaries preserved:**
- **D-214** remains 13 bounded contexts.
- The **D-266** sequence is unchanged.
- The non-election challenge capability is **not** added to D-266 (placing it is a Principal decision).
- **S3-1d** needs a separate Principal go. **Identity I-4** needs its own authorisation. **MEM-12** has its own tactical design and authorisation.
- **Geography** production readiness has its own gates.
- **Organisation S4** and the other streams are **not delayed** by this review.
- **S5-f** remains dependent on PG-15.
- **Election challenge behaviour is unchanged** unless separately authorised.
- **"Not blocked by this review" does not mean "authorised".**

---

## 10. Backlog proposals (no numbers; not created; for the Principal's approval)

### 10.1 Proposal: persist challenge submission facts (T-3) — **WITHDRAWN as a new item (QA, 2026-11-23): duplicates existing backlog**

> **QA finding [V]:** this gap is already owned. The 2026-10-09 remediation gate found it as its "T-2" ("raise-time data not persisted … documented deferral without an owner"; `docs/publicdigit/reviews/2026-10-09-adjudication-remediation-gate.md:47-54`) and assigned it to **PBDIGIT-181** ("`ChallengeRaised` publication: the adopted path (R-75) is annotated as prohibited by accepted architecture", ⛔ **BLOCKED — contradictory record**), with **PBDIGIT-196** ("No one can file a challenge", 🔴 OPEN, PO contract first) consuming it. The backlog README confirms "`181` (T-2: challenge content not persisted)" is open [V: `docs/publicdigit/backlog/README.md:342, :357, :372`]. **A new item would split ownership.** The text below is kept as input to PBDIGIT-181's acceptance criteria (notably the **submission time**, which 181's record does not name), not as a separate story. See the QA and decision docket §10.

- **Business problem:** when a member raises a challenge, who raised it, what it contests, what it says and when it was submitted are not kept. A challenge that waits (PG-13, G-32) could not later be heard without resubmission, and PG-2 / G-30 date comparisons would have no submission time. Today **no production path raises a challenge**, so no data is lost yet; the gap is documented deferred work (readiness §12).
- **Scope:** Contestation only. The aggregate holds, and the repository persists and restores, the raiser, the contested reference, the content and the submission time, using the existing nullable columns plus a submission-time fact if the ARB places it there.
- **Out of scope:** waiting state, non-election targets, routing changes, publication of `ChallengeRaised`, any Adjudication change, UI.
- **Dependencies:** none for election targets. The submission-time representation should respect readiness §15 (not the row's `created_at`). U-1 may move the table later.
- **Acceptance criteria:**
  1. a raised challenge, reloaded in a fresh unit of work, returns the same raiser, contested reference, content and submission time;
  2. existing election-challenge tests stay green;
  3. no published-language change.
- **Tests / evidence:** RED first (the reload test fails today), then GREEN; the full Contestation and Adjudication suites; Deptrac.
- **Authorisation still required:** EP-01 plan approval and the Principal's go; a schema change (if a submission-time column is needed) needs its own migration authorisation.

### 10.2 Proposal: Contestation / Adjudication ARB preparation package

- **Business problem:** the decided challenge policy cannot be designed until the ARB settles storage, targets, representation, onboarding flow, the Governance competence query and remedies.
- **Scope:** take this evidence package to the ARB; record the ARB's outcomes on U-1, U-6 (ADR-UL), G-26b, G-27 flow, ARB question 4, T-10.
- **Out of scope:** any Principal policy decision (G-28, G-29, PG-14, PG-15, G-24; G-33, G-34 and G-26a are decided); any code; S3-1d itself.
- **Dependencies:** G-33 and G-34 first (they shape §4 and §6): **met 2026-11-23**; G-26a before G-26b (**met 2026-11-26**); PG-14 before G-27.
- **Acceptance criteria:**
  1. each of the six subjects has an ARB outcome or an explicit deferral with a reason;
  2. no outcome contradicts an accepted Principal decision;
  3. the readiness matrix is updated.
- **Tests / evidence:** none (documentation); ARB record.
- **Authorisation still required:** the Principal convenes the ARB. Any resulting design and implementation needs separate EP-01 plans and gos.

---

## 11. Outstanding Principal decisions (in suggested order)

1. ~~**G-33** and **G-34**~~: **decided 2026-11-23** (G-33 = B, G-34 = A).
2. ~~**G-26a** (vocabulary)~~: **decided 2026-11-26 (hybrid)**; next the ARB on G-26b.
3. **PG-14** and "may an organisation declare no category challengeable?" (onboarding).
4. **G-29**, **G-28** (with N-1, N-2), **G-24**.
5. **PG-15** (moderation; S5-f only).
6. **Approve or reject** the two backlog proposals (§10).
7. Separately, and unrelated to this track: the **S3-1d go**; the PBDIGIT-399 / D-350 sequence; formal numbering (PBDIGIT-400).
