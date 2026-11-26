# Architecture for Flow review, Round 3: strategic investment, flow constraints and cognitive load (Session C)

| | |
|---|---|
| **Superseded as the Round 3 report** | By `2026-11-26-architecture-for-flow-round-3-gall-investment-flow.md` (the Principal's revised Round 3 instruction, Gall's Law). **This document is kept as that report's evidence annex (Annex A).** Its findings F3-01 … F3-23 stay citable as evidence. Where the two differ, the Gall report governs; in particular, "binding constraint" here is restated there as a **hypothesis** (Principal, 2026-11-26), and the transition position is deferred. |
| **Date** | 2026-11-26 |
| **Commission** | Principal instruction "Authorise Architecture for Flow Round 3: Strategic Investment, Flow Constraints and Cognitive Load" (2026-11-26) |
| **Kind** | Architecture research and review. **Decides nothing; reopens nothing (D-211, D-214, D-351 unchanged); creates no backlog item, plan or migration design; authorises nothing.** |
| **Builds on** | Round 1 (`fa4892033`), Round 2 (`c573d48be`) |
| **Reviewer** | Claude (Opus 5.5), Session C, with four read-only research sub-agents of the **same model family**: book chapters; cutover gate; Reference Geography, Identity and legacy duplicates; market scan. Their findings were checked against the cited files where they carry a conclusion. **Not a human or external review.** Partly a self-review of Rounds 1 and 2 (§1). |
| **Repository** | `election-flow-updated`, HEAD `c573d48be`; I-4 on `identity/pbdigit-349-i4` (not touched) |
| **Labels** | **FACT** (repository or record, with location) · **INFERENCE** · **ASSUMPTION** · **EXTERNAL** (web research, with source; vendor pages unverified beyond what they state) · **PROPOSAL** (for consideration only) · **[BOOK p.n]** Kaiser, *Architecture for Flow*, 1st ed., printed page *n* (read this round; PDF page = printed + 33) |
| **Confidence** | H high · M medium · L low |

---

## 0. Disagreements (written first)

1. **No commit.** The standing instruction says to commit at the end of each step; this commission says "This round does not grant commit authorisation". The commission prevails. Proposed commands are in §15.
2. **The book is about teams of five to nine people.** It does not discuss one- or two-person organisations [BOOK p.32, p.124]. Everything here about a solo Principal working with AI sessions is **my extrapolation**, labelled INFERENCE.
3. **Line counts are not used as the primary measure.** Investment is judged against **documented requirements and actual consumers**. Line counts only point to where to look.
4. **Round 2 contains two further errors, corrected in §1.** I am disclosing them instead of letting them stand.

---

## 1. Corrections to Rounds 1 and 2 (self-review)

| # | Earlier statement | Correct position | Evidence |
|---|---|---|---|
| C-a | Round 2 §0 and §4.1: a membership cutover gate C-1 … C-10 "exists" and is the bridge for membership | **The gate was never adopted.** Its document is a "PLAN + DECISION REQUEST … Nothing is ratified or accepted"; its local decisions D-1 … D-6 are "not adopted". Later records **cite** it and describe it as "held". "D-6 / R10" in D-160 is the gate document's **local** D-6 ("Coexistence (R10)"), **not** register D-6 | FACT: `docs/publicdigit/reviews/2026-10-09-membership-pbdigit264-plan-ratification-pack-and-cutover-gate.md:7, :124-126, :187`; `2026-11-10-membership-cr01-c1-c2-implementation-specification.md:16` |
| C-b | Round 2 implied existing organisations could join release 1 after cutover (reading D-160) | **D-219 (1)** says: "no legacy organisation can receive a registry entry in release 1"; the cutover "stays outside release 1". The code enforces it (L-2). D-160 and D-219 have **not been reconciled** in any record | FACT: register D-219; `app/Contexts/Platform/Application/FoundOrganisation.php:44-45`; `…/Ports/LegacyOrganisationRegister.php:9-16` |
| C-c | Round 2 §2.1: "two election namespaces" | **Three:** `app/Domain/Election` (74 dependents, 10 controllers; runtime authority "outside every bounded context"), `app/Contexts/Elections` (the live module, 9 controllers), `app/Contexts/Election` (greenfield, 1 dependent). The placement ADR is PROPOSED | FACT: `2026-11-09-business-capability-and-strategic-ddd-baseline-discovery-report.md:128`; `2026-11-03-publicdigit-architecture-assessment.md:134` |

Rounds 1 and 2 stay as written (history). These corrections govern.

---

## 2. Executive summary

**Overall assessment: partial alignment, with one material strategic risk and one material flow constraint.**

- **Strategy and architecture are largely aligned.**
  - The core differentiator, competence under an organisation's own rules, is a capability for which **no market product was found** (EXTERNAL, M). Building it is right, and it is being built.
  - The custom part of Identity is small and directly required by privacy and data-location rules.
  - Commodity capabilities (mail, payments, authentication, monitoring) are mostly bought or framework-provided, or planned to be.
- **Reference Geography is not over-engineered against its own ratified requirements.** It was built **ahead of every consumer and every licensed dataset**. Its write side has no external caller, its only data is a synthetic fixture, and release 1 runs on the **legacy** geography. That is a **timing and demand** question, not a design defect.
- **The binding flow constraint is not code.** It is the **decision and acceptance queue in front of one person**: 25 roadmap rows need a business decision, and 12 wait for review or acceptance, the same number as are accepted. [BOOK p.120]: "Any improvement made anywhere besides the bottleneck is an illusion." More parallel implementation feeds the queue; it does not shorten it.
- **The material strategic risk is the transition.** Today's live product (elections, legacy membership and fees) has **no recorded path** into the new model:
  - the cutover gate was never adopted;
  - it assumes the shared database that D-164 and D-219 replaced;
  - D-219 keeps legacy organisations out of release 1;
  - the new Election and Voting are deferred.
- **Avoidable cognitive load is real, and mostly legacy duplication:** three election homes, three committee implementations, two geography models, plus a record of about 365 decisions. Intrinsic domain complexity (legitimacy, anonymity, history "as known at τ") should stay.

**No wholesale redesign is recommended.**

---

## 3. Purpose, scope and method

- **Question:** are investment, boundaries, delivery flow and working approach aligned with the value PublicDigit intends to deliver, and where are the most significant inefficiencies, risks and opportunities?
- **Method:**
  - the book's canvas as a lens [BOOK pp.151-162]: as-is flow, landscape, problem space, solution space, future landscape, organisation;
  - Chapter 6's flow tools [BOOK pp.115-136]: streams of change, dependency types, constraints, cognitive load;
  - Chapter 2's build/buy heuristics [BOOK pp.42-50].
- **Evidence:** the decision register, the baseline, DEVELOPMENT-STATUS, the roadmap register, the code tree, the CI configuration, and web research for market claims (§5 sources).
- **Not done:**
  - no team interviews, although the canvas starts with them [BOOK p.153: "Teams often know what slows down their work."]; here the "team" is the Principal;
  - no stakeholder conversations;
  - no tests run;
  - the book's figures were not inspected visually, only their captions and surrounding prose.

---

## 4. Architecture for Flow principles applied (what the book says, briefly)

| Principle | Book | How it is used here |
|---|---|---|
| user-need journeys are good candidates for streams of change | p.115 | value streams VS-1 … VS-9 (Round 1) traced end to end (§6) |
| trace dependencies along the value chain; three types: architecture, expertise, activity | pp.116-119 | §6.2 |
| constraints: identify, exploit, subordinate, elevate, repeat; long queues point to the constraint after them | pp.120-121 | §6.3 |
| lead time vs cycle time; the gap is waste | pp.120-121 | queue ages (§6.3) |
| cognitive load: intrinsic, extraneous, germane; reduce it by clear boundaries and fewer, smaller, simpler systems per team | pp.105-106 | §8 |
| one team per bounded context; one team may own several; a small team handles 2–3 clear domains, at most one complex | pp.124, 129 | §9 (extrapolated to one person) |
| core: build; supporting: buy or customise, custom only if not productisable, and "the level of investment should not be too high"; generic: buy, OSS or utility | pp.46-47 | §5 |
| "build-or-buy decisions are sometimes not either build or buy" | p.49 | §5 (keep thin) |
| thinnest viable platform: "just big enough"; may start as "documentation, standards, checklists, best practices, or templates" | p.134 | §10 |
| enabling help must not become "a permanent, executing part" of delivery | p.148 | §9 (AI review sessions) |
| skipping strategic design risks building "a barely understood problem domain" | p.42 | a caution against over-simplifying |

---

## 5. Strategic investment alignment and build / buy / keep thin

### 5.1 Core

| ID | Finding | Class | Evidence | Conf. | Consequence |
|---|---|---|---|---|---|
| **F3-01** | Competence checking under an organisation's own statutes has **no market equivalent found**. Board portals offer voting, minutes and audit; delegation matrices are static | EXTERNAL / INFERENCE | market scan: Diligent, Nasdaq Boardvantage, OnBoard (no rule-based competence claimed); rules-as-code tools (Catala, OpenFisca) target public law | M ("not found" ≠ absent) | **building it is strategically aligned** [BOOK p.46]. It is the **smallest** of the large new-model areas (Governance S3 ≈ 4,900 lines) and is progressing (S3-1a … S3-1d-2 accepted). Not under-invested on this evidence; **its value is unreachable** (§6) |
| **F3-02** | "Trustworthy anonymous voting" is a D-211 differentiator, but the market is **Product** and the legal bar is specific. German party law requires secret board and delegate elections. Since 2024 it allows electronic voting if security is state of the art. The current BSI protection profile PP-0121 covers "non-political" secret elections, and whether internal party elections fit is unclear | EXTERNAL | PartG § 15 (2), (2a) (gesetze-im-internet.de/partg/__15.html); BSI-CC-PP-0121-2024; POLYAS certification history (its listed certificate valid to 24.06.2026) | M | the differentiator **depends on a certification and legal question no record addresses**; a research question for the Principal (Q-R1) |

### 5.2 Supporting

| ID | Finding | Class | Evidence | Conf. | Consequence |
|---|---|---|---|---|---|
| **F3-03** | Membership software is a **commodity for clubs** and a product for multi-level federations. A **party** ledger is legitimately custom: standing feeds authority and voting eligibility; party membership is special-category data (GDPR Art. 9); fees and donations are reported separately under party-finance law | EXTERNAL / FACT | market: easyVerein, Linear Memberware, CiviCRM; PartG § 27 (1a); D-211 note "supporting ≠ low integrity"; D-220 (fee rules in Governance) | M | the ledger's custom build is justified; [BOOK p.46]'s "investment should not be too high" applies. **Insufficient evidence** to call it over-invested; its size includes rigorous history and correction rules (D-287) |
| **F3-04** | **Forum mechanics are a commodity**, and external access gating is standard (Discourse's official SSO can add or remove groups from an external system). What is domain-specific in Deliberation is **who may read or post** (standing via K-4) and **moderation acts as recorded, challengeable facts** (D-50 …, S5-f) | EXTERNAL / FACT | meta.discourse.org (DiscourseConnect, `add_groups`, `sync_sso`); baseline §3 Deliberation row | M | **PROPOSAL for evaluation, not a decision:** a "keep thin" option where PublicDigit owns the access decision and the moderation record, and a forum engine owns threads. **Risks:** moderation acts must remain PublicDigit facts (challenges, PG-15); hosting and data-transfer terms (special-category data); a second system to operate. Worth a costed comparison before S5 design, not now |
| **F3-05** | Communication: audience and authority are domain-specific; **delivery is a commodity and is already a buy decision** (D-211 "mail delivery (bought)"). EU-resident providers exist | FACT / EXTERNAL | D-211; Brevo, rapidmail, CleverReach (residency claims unverified beyond vendor pages) | H | aligned |
| **F3-06** | Organisation: no implementation yet; D-354 already cuts the thinnest capability needed (contact profile before S4) | FACT | D-354 | H | aligned with "keep thin" [BOOK p.49] |

### 5.3 Generic

| ID | Finding | Class | Evidence | Conf. | Consequence |
|---|---|---|---|---|---|
| **F3-07** | **Reference Geography's size follows ratified requirements:** evidence per claim (D-82, D-227), bitemporal revisions, a steward roster with four-eyes approval and defect notices (D-84, D-88 … D-90), candidates and objections (D-31), M49 regions and neutral countries (D-85, D-86), CLDR names (D-87). All are ratified (D-93, D-226) and closed (D-267) | FACT | register rows cited; design `2026-11-16-reference-geography-strategic-and-tactical-consolidation.md` | H | **not over-engineered against its requirements** |
| **F3-08** | It was **built ahead of demand:** no caller outside its folder uses any write service; the importer is wired to no route or command; the feed has no consumer (P-4); **the only imported data is a synthetic fixture**; M49 terms are "personal, non-commercial", ISO pages returned 403, and Nepal sources were unreachable (P-3); use of Reference Geography is "Later" (D-147); **release 1 member geography runs on the legacy `Geography` context** (≈ 9,500 lines, 20 importers) | FACT | `routes/reference-geography.php`; `developer_guide/reference_geography/33_…`; `…/proposed-sources/SOURCES.md`; baseline §6; D-284 ("harden now, retire later") | H | **potentially over-invested relative to current demand (timing).** Inventory that no user exercises [BOOK p.120: improving a non-constraint]. The investment is sunk; the question is whether further work waits for a consumer and licensed data |
| **F3-09** | Its **classification is internally inconsistent:** D-211 and D-217 say Generic; the consolidation design proposes **Supporting** ("its evidence, steward and history rules are PublicDigit's own"), never decided | FACT | consolidation design :197 (PROPOSED); baseline §2 | H | **a tension with an accepted decision, recorded, not resolved here** |
| **F3-10** | The market for the **data** is commodity with licence constraints. Germany's VG250 is open with attribution and published yearly; Eurostat NUTS is versioned by regulation; GISCO and GADM are non-commercial only; OSM is share-alike, with no boundary history. **The build/buy question for Geography is about data sourcing and licences, not software** | EXTERNAL | geodatenzentrum.de (VG250 licence); ec.europa.eu/eurostat/web/nuts/history; gadm.org/license; OSM wiki | H (licences), M (fit) | no build-vs-buy analysis exists in the records (no mention of NUTS, GADM, VG250 in `docs/publicdigit`); P-3 is the real gate |
| **F3-11** | Identity: authentication is the framework's (Laravel guard, Sanctum, Socialite; ~564 lines of auth controllers). The custom part (≈ 2,100 lines: PersonRef issuance, claims, bindings, context refs) is **required** by D-75, D-113 and D-164 (no cross-organisation linkage; references for unregistered people; no central business data) | FACT | `app/Contexts/Identity`; register rows | H | **aligned.** Commodity identity providers (Keycloak, ZITADEL) exist [EXTERNAL]; they could later serve account recovery (ID-08), but they would not replace the reference layer |
| **F3-12** | Payments: SEPA direct debit is a commodity (Mollie, GoCardless, Stripe); today fees are **recorded by hand** (`ManualPaymentGateway`). Party-finance reporting (fee vs donation) stays domain logic | FACT / EXTERNAL | `app/Contracts/PaymentGateway.php:9-11`; PartG § 27 (1a) | H | a buy candidate when Finance is in scope; nothing now |
| **F3-13** | Hosting, monitoring, backup: **not evidenced in the repository**; commodity offerings exist | FACT (absence) / EXTERNAL | Round 2 §2.1 | M | ties to Milestone 2 gates (PBDIGIT-351, QA-09) |

### 5.4 Investment conclusion

| Area | Assessment |
|---|---|
| Core (Governance competence, correction) | **strategically aligned**; constrained by reachability, not by investment |
| Voting | **difficult to assess:** the legal and certification fit is unknown (F3-02) |
| Supporting (Membership, Organisation, Communication) | **aligned**; Deliberation has a credible keep-thin option to evaluate (F3-04) |
| Reference Geography | **potentially over-invested relative to demand**, not to requirements; classification tension (F3-08, F3-09) |
| Identity, Platform, mail | **aligned** |
| Legacy duplicates | **unplanned carrying cost** (§8) |

---

## 6. Value streams and flow constraints

### 6.1 Value-stream status (existing vocabulary; the last two columns are not recorded anywhere)

Status vocabulary from DEVELOPMENT-STATUS §D: designed · authorised · implemented · tested · reviewed · accepted · production. "User-reachable" and "validated" are **not recorded** in any status file: **a gap**, reported, not filled in the status file.

| Stream | Designed | Authorised | Implemented | Tested | Reviewed | Accepted | Production | User-reachable | Validated |
|---|---|---|---|---|---|---|---|---|---|
| VS-1 organisation begins (registry, entry, binding) | yes | partly (I-4: D-364) | partly (I-4 on a branch) | yes (reported) | no (I-4 review pending) | partly (D-235, D-327) | no | **no** (`NoIdentityBindingsYet` on the shared branch) | no |
| VS-2 admit a member | **no** (MEM-07) | no | no | — | — | — | no | no | no |
| VS-3 bring existing members | rules only (D-341 … D-346) | no | no | — | — | — | no | no | no |
| VS-4 member sees own standing | ledger yes; read contracts no (MEM-12) | ledger yes | ledger yes | yes | yes | S2 (D-287) | no | **no** (no route to the ledger) | no |
| VS-5 newsletter | yes (D-351 … D-354) | editor check only | editor check (S3-1d-2) | yes | yes | D-362 | no (counsel) | no | no |
| VS-6 structure and forums | yes | no | no | — | — | — | no | no | no |
| VS-7 challenge a decision | partly (ARB items open) | election only | election only | yes | — | — | no | no | no |
| VS-8 existing customer moves | **no** (gate never adopted; C-a) | no | C-1 in its D-219 form only | — | — | — | no | no | no |
| VS-9 election in the new model | [DEF] | no | no | — | — | — | no | no | no |
| *(as-is)* legacy elections | yes | — | yes | partly | — | — | **yes** | **yes** | yes (it is in use; no formal evidence) |

**Finding F3-14 (FACT, H):** no new-model value stream is user-reachable. The only new-model user-facing route is the read-only geography explorer, which has no real data (F3-08).

### 6.2 Dependency types [BOOK p.119] per waiting point

| Waiting point | Streams | Type | Internal / external | Genuine or perceived | Avoidable? |
|---|---|---|---|---|---|
| I-4 review and acceptance | VS-1, VS-4, VS-5 (editor's R-1) | activity (review) | internal | genuine | **reducible**: the review is commissioned |
| admission journey decisions (A-1, B-1, B-2, C-2, A-3 / Q-207) | VS-2, VS-4, VS-5 audience | expertise (business decision) | internal (Principal) | genuine | reducible (decision latency) |
| import policies, P-14 (who records the ward tree) | VS-3, VS-6 | expertise | internal | genuine | reducible |
| counsel on newsletter legal basis | VS-5 production | expertise | **external** | genuine | unavoidable; already decoupled from development (D-353) |
| Owner O-1, signed baseline D-288, restore drills, monitoring | all production | activity / operational | internal + operator | genuine | unavoidable; must not be bypassed |
| ARB items (G-26b, U-1, U-6, ARB Q4, PBDIGIT-181) | VS-7 | architecture | internal | genuine | reducible |
| D-160 / D-219 tension; gate never adopted | VS-8 | architecture + strategy | internal | genuine, **unowned** | needs a Principal position |
| a licensed dataset (P-3) | Geography use | external (licensors) | external | genuine | reducible by choosing sources (F3-10) |

### 6.3 The constraint as a system

**Queue evidence** (roadmap register `docs/publicdigit/implementation-roadmap.md`, status counts at HEAD) [FACT, H]:

| Status | Rows |
|---|---|
| `NEEDS_BUSINESS_DECISION` | **25** |
| `BLOCKED_BY_DEPENDENCY` | 16 |
| `NEEDS_TACTICAL_DESIGN` | 14 |
| `PLANNED_NOT_AUTHORISED` | 13 |
| `TESTED_AWAITING_REVIEW` | **9** |
| `REVIEWED_AWAITING_ACCEPTANCE` | **3** |
| `ACCEPTED` | 12 |
| `READY_FOR_AUTHORISATION` | 4 |

**Queue ages (examples):**
- I-1 and I-2 are recorded as "DONE 2026-11-15" in the story, yet their roadmap rows still say `TESTED_AWAITING_REVIEW` (a possible record inconsistency, rows ID-02, ID-03);
- PBDIGIT-355 (MEM-04) was tested on 2026-11-18 and has been **uncommitted in the shared working tree for eight days** (`git status`; guide 44 untracked);
- the legacy newsletter freeze (COM-05) was tested on 2026-11-18 and is awaiting acceptance and deployment.

**Reading through the book** [BOOK pp.120-121] (INFERENCE, M-H):
- the longest queues sit in front of **decision** and **acceptance**, and both are performed by **one person**. Per [BOOK p.121], a long queue indicates the constraint is the step after it;
- "exploit" the constraint means letting the Principal decide and accept with the least effort per item (ready-made decision briefs, acceptance packages);
- "subordinate" means not starting more implementation than can be accepted;
- "elevate" means adding acceptance capacity (e.g. delegated acceptance for low-risk items), which is **the Principal's choice alone**.

**F3-15 (INFERENCE, M-H):** the D-351 lanes run in parallel (S3-1d ∥ I-4; Geography readiness; Platform roles; Session C reviews). Each produces components that are **accepted but disconnected**. The first user-reachable stream (VS-1 then VS-4) needs I-4 **and** MEM-12 **and** admission or import, which sit in D-351 step 2 and wait for decisions. **This is an observation for Principal consideration, not a proposal to change D-351.**

**F3-16 (FACT, H): automated verification does not run on current work.**
- 218 commits on `election-flow-updated` have not been pushed since 2026-11-16;
- most workflows trigger only on `main` / `postgressql` (`frontend-quality`, `membership-architecture`, `regression-detector`, `role-permission-verification`, `greenfield-merge-gate` on push), and the architecture ratchet runs on any push or PR;
- so ten days of work have been verified **locally only** (`scripts/verify.sh` as a pre-push hook; Session A's test runs).

Consequence: review evidence depends on each session's local environment. I-4's 72 database-backed architecture tests were not run because the worktree had no `.env` [R: Session A's report, as relayed by the Principal].

---

## 7. Transition risk: legacy and new coexistence (analysis, no design)

| ID | Risk | Class | Evidence | Conf. |
|---|---|---|---|---|
| **F3-17** | **No adopted transition path.** The cutover gate was never adopted (C-a). D-219 keeps legacy organisations out of release 1 (C-b). D-160's "join release 1 after their cutover" is not reconciled with D-219 | FACT | register D-160, D-219; gate document :7 | H |
| **F3-18** | **The gate's assumptions no longer hold:** one shared database; the legacy `members` table as a live read model fed by a reverse projection (C-5); a write guard by trigger and session marker (C-4); rollback by flipping a flag (C-8). Under D-164 / D-219 (4), the ledger lives in each organisation's own database while live Election and legacy `members` stay in the shared one, so C-4, C-5 and C-8 would become **cross-database**, which they were not designed for. "Copy into its own database" is named only | FACT (assumptions) / INFERENCE (consequences) | gate :137-156, :287-299; integrated coherence review :154, :295 | M-H |
| **F3-19** | **Election-running customers:** live Election is its own schema class "L" (D-289). In Full mode it reads `members` (`fees_status`); Election-Only organisations are excluded from cutover (C-9). **No record gives either kind a path to the new membership**, and new-model Election and Voting are deferred. This is where today's value and revenue sit | FACT / INFERENCE | `app/Domain/Election/Enum/VoterSourceStrategy.php:18-28`; D-146, D-289; baseline §6 | H |
| **F3-20** | **Source-of-truth ambiguity during coexistence:** release 1 member geography uses the legacy `Geography`; committees exist in three implementations (`Membership/Domain/Committee` with 95 dependents, frozen; a Governance legacy projection; a read model) beside S3 organs; legacy screens are frozen for new features (D-331). There is **no removal plan or date** for any duplicate (D-284: "harden now, retire later") | FACT | register D-284, D-331; sub-agent inventory (file counts) | H |
| **F3-21** | Operational rollback, once data is copied into an organisation's database, is undefined | INFERENCE | F3-18 | M |

**Architectural questions for future Principal consideration** (not designed here):
1. Does D-160 or D-219 govern existing organisations after release 1, and is the cutover gate to be revived, revised or replaced?
2. For an election-running customer, is the acceptable state "stay on legacy until new Election exists", or "new membership with legacy elections"? The second needs a cross-database answer that D-160's "no interim adapter" constrains.
3. Is a retirement order for legacy duplicates wanted (geography, committees, elections), or do they stay until S3/S4 replace them?

---

## 8. Cognitive load and complexity

| Level | Must remain (intrinsic) | May be reducible (extraneous) | Evidence |
|---|---|---|---|
| **Domain** | legitimacy and competence, no default authority, anonymity, history "at t as known at τ", correction and adjudication, privacy-preserving references | — | D-167, D-211, D-75, D-287 |
| **Architecture** | 13 contexts with explicit ownership (D-214); ports and adapters; the ratchet | **three election homes** (one "outside every bounded context", 74 dependents); **three committee implementations**; **two geography models**; `Governance/Domain/Committee` importing Membership's committee types (logged as "misplaced ownership"); stale docblocks (e.g. `FailClosedMembershipSourceOfTruth.php:10`) | §1 C-c; deviation inventory :149-153 |
| **Records** | a decision record is needed for a constitutional product | **≈ 365 decision rows** (≈ 250 dated November 2026); **258 review documents** in `architecture/reviews` dated 2026-11, 27 in the last week; about 1,500 Markdown files under `docs/publicdigit`; status kept in several places (DEVELOPMENT-STATUS, roadmap register, TODO, backlog items) that drift (rows ID-02, ID-03) | counts at HEAD |
| **Development and review** | strict TDD, independent review, explicit authorisation | concurrent sessions in one shared working tree (22 uncommitted entries; work uncommitted for eight days); environment differences between worktrees (`.env`); several AI sessions whose outputs converge on one reviewer | `git status`, `git worktree list`; F3-16 |

**Reading through the book** (INFERENCE):
- the book's remedy is "clear responsibility boundaries and limiting the number, size, and complexity of software systems a team has to handle" [BOOK p.106];
- its heuristic is that a team handles 2–3 clear domains and at most one complex one [BOOK p.129];
- one person currently owns **all 13 contexts plus the legacy product**, several of them in Genesis or Custom (high load per [BOOK p.126]).

The boundaries themselves **reduce** load: a session can work on one context in its own worktree, as I-4 did. The **extraneous** load comes from duplicates, record volume and status drift, not from the bounded contexts.

**F3-22 (INFERENCE, M):** the largest reducible load is (1) legacy duplicates without a retirement plan, and (2) the volume and dispersion of records. The first needs a Principal position on transition (§7); the second is a documentation-platform matter (§10). **Domain complexity should not be simplified away** [BOOK p.42, p.128: the Cynefin cliff].

---

## 9. Ownership and boundaries (a one-person adaptation, not new teams)

| Perspective | PublicDigit today | Observation |
|---|---|---|
| stream-aligned ownership | one person owns every stream; sessions take one stream at a time (Session A: Identity, Governance; Session C: architecture) | the bounded contexts work well as **session scopes** (an enabler to preserve [BOOK p.154]) |
| platform | architecture ratchet, guards, `verify.sh`, standards ES-001 … ES-006, doc-placement script | already a **thinnest viable platform** in the book's sense ("documentation, standards, checklists … or templates", [BOOK p.134]) |
| enabling | AI review sessions | the book warns enabling help must not become "a permanent, executing part" of delivery [BOOK p.148]. **AI reviews have become a fixed step** before every acceptance; useful, but they add to the queue in front of the single acceptor |
| complicated subsystem | Governance competence; anonymous voting | candidates for concentrated design attention |

**F3-23 (INFERENCE, M):** D-214's boundaries are sound for flow. **No restructuring of contexts is indicated by the evidence.**

---

## 10. Capability gaps and leverage points (no tickets)

| # | Leverage point | Problem addressed | Evidence | Flow impact | Load impact | Kind | Strength |
|---|---|---|---|---|---|---|---|
| L-1 | **acceptance packaging and WIP limit** (finish acceptance before starting new slices) | the decision and acceptance queue | §6.3 | high | high | process | strong |
| L-2 | **CI on the working branch** (push regularly, or run the workflows on this branch) | verification local only | F3-16 | medium | medium | tooling | strong |
| L-3 | **reproducible test environment per worktree** (documented `.env` template for test-only settings; no credentials) | unrun tests in worktrees | Session A's I-4 report [R] | medium | medium | tooling | moderate |
| L-4 | **one journey test per value stream** (from sign-in to outcome) once a stream is reachable | no end-to-end evidence | F3-14 | medium | low | architecture verification | moderate |
| L-5 | **record "user-reachable" and "validated"** in the existing status vocabulary | stages collapse | §6.1 | medium | low | process | strong |
| L-6 | **one status source of truth**, with the others generated (TODO already is) | status drift | ID-02, ID-03 | low | medium | documentation platform | moderate |
| L-7 | **stakeholder loop** (Round 2 §7 guide) | Unvalidated needs | R1-6 | high (direction) | low | product | strong (gap), weak (impact estimate) |
| L-8 | **legacy retirement view** (what replaces which duplicate, and when) | extraneous load; transition | F3-20 | medium | high | architecture | moderate |
| L-9 | **data-source decision before more Geography work** | built ahead of data | F3-08, F3-10 | low (now) | medium | product / legal | strong |

---

## 11. Consolidated risks and assumptions

| # | Item | Type | Status |
|---|---|---|---|
| RK-1 | live value (elections) has no path into the new model | Risk (strategic) | FACT-based; unowned (F3-17 … F3-19) |
| RK-2 | business-case positioning (voting platform) contradicts the 2026-11-16 positioning | Risk (market message) | FACT (Round 2) |
| RK-3 | acceptance and decision throughput of one person is the binding constraint | Risk (flow) | INFERENCE, M-H |
| RK-4 | Reference Geography investment ahead of consumers and data | Risk (allocation) | FACT |
| RK-5 | the voting differentiator depends on an unclear certification and legal fit | Risk (legal) | EXTERNAL, M |
| RK-6 | counsel dependency for newsletter production | External dependency | FACT (D-353) |
| RK-7 | production readiness (O-1, D-288, restore, monitoring) | Operational | FACT |
| RK-8 | verification only local for ten days | Engineering | FACT |
| AS-1 … AS-5 | as in Round 2 §6; AS-3 now has partial external support (F3-01) | Assumptions | Unvalidated |
| RK-9 | reliance on same-model-family AI for implementation and review | Risk (independence) | FACT (labelled in reviews) |

---

## 12. Findings index (by priority, with reasoning)

| Priority | Findings | Why this priority |
|---|---|---|
| **1 (material)** | F3-15, §6.3 (decision and acceptance constraint), F3-14 | per [BOOK p.120], improvement elsewhere does not raise throughput; nothing reaches users until this moves |
| **1 (material)** | F3-17 … F3-19 (transition) | today's value and customers; no owner; no adopted path |
| **2** | F3-16 (CI), F3-20, F3-22 (legacy duplicates and load), F3-02 (voting fit) | each lowers risk or load substantially; none blocks the next slice |
| **3** | F3-08 … F3-10 (Geography timing, classification tension, data) | sunk cost; matters for **future** work only |
| **4** | F3-04 (forum keep-thin option), F3-12, F3-13 | evaluate before the relevant stream's design |
| record hygiene | ID-02 / ID-03 status drift; stale docblock | minor |

---

## 13. Questions for the Principal

**Requiring a Principal decision:**
1. **Transition position (F3-17 … F3-19):** which governs existing organisations after release 1, D-160 or D-219? Is a position on election-running customers wanted now, or after Newsletter Release 1? *(No design requested.)*
2. **Throughput (§6.3):** do you want to treat decision and acceptance as the constraint, for example by finishing open acceptances before new slices start, or by delegating acceptance of low-risk items? *(Your choice; Session C proposes nothing binding.)*
3. **CI (F3-16):** may the working branch be pushed, or the workflows run on it, so automated verification covers current work?

**Answerable by research (not decisions):**
4. whether a certified secret ballot can satisfy PartG § 15 (2a) for internal party elections (F3-02);
5. which geographic sources are licensable for PublicDigit's use (F3-10).

**Requiring stakeholder validation:** AS-1 … AS-4 (Round 2 §6), especially what existing customers must keep running during a move.

**Requiring implementation evidence:** I-4's 72 unrun database-backed architecture tests (being handled by Session A's independent review).

**Not yet relevant:** forum keep-thin (F3-04), until S5 design; payments (F3-12), until Finance.

---

## 14. Possible future rounds

- **Round 4 (if wanted):** the transition landscape in detail, after a Principal position on Q1 (still analysis, not design).
- **Round 5:** a flow measurement over two or three weeks (lead time from "tested" to "accepted", decisions per week) to test the constraint inference with data instead of counts.
- **Round 6:** the canvas's last step, the to-be organisation for a solo developer with AI sessions, including how review and acceptance are arranged.

---

## 15. Evidence, traceability and proposed commands

**Book:** Kaiser, *Architecture for Flow*, pp.19, 32, 42-50, 105-108, 115-136, 139-150, 151-162 (printed).

**External sources (from the market scan; vendor claims unverified beyond the page):**
- gesetze-im-internet.de/partg/__15.html;
- bsi.bund.de (PP-0121-2024);
- support.polyas.com (certificates);
- meta.discourse.org (DiscourseConnect);
- help.brevo.com;
- mollie.com/payments/direct-debit;
- sgx.geodatenzentrum.de (VG250 licence);
- ec.europa.eu/eurostat/web/nuts/history;
- gadm.org/license.html;
- wiki.openstreetmap.org/wiki/Admin_level;
- cncf.io/projects/keycloak.

**Repository:**
- register D-75, D-82, D-84 … D-93, D-110, D-111, D-113, D-146, D-147, D-160, D-164, D-211, D-217, D-219, D-220, D-224, D-226, D-267, D-284, D-287, D-289, D-331, D-351 … D-354, D-362 … D-364;
- baseline §2, §3, §6;
- DEVELOPMENT-STATUS §C … §E;
- `docs/publicdigit/implementation-roadmap.md`;
- cutover gate document;
- integrated coherence review :154, :295;
- Reference Geography consolidation :197;
- `.github/workflows/*.yml`;
- `app/Contexts/*` inventories;
- `app/Domain/Election/Enum/VoterSourceStrategy.php`;
- `app/Contexts/Platform/Application/FoundOrganisation.php:44-45`.

**No decision, backlog item, plan, migration design or code change.** Developer guide and administrator instructions: not applicable.

**Proposed (NOT executed; this round grants no commit):**
```
git add docs/publicdigit/architecture/reviews/2026-11-26-architecture-for-flow-round-3-investment-flow-cognitive-load.md .claude/sessions/2026-11-26.md
git diff --cached --check
git commit -m "docs(architecture): Architecture for Flow review Round 3, investment, flow constraints and cognitive load (findings F3-01 to F3-23; corrections to Rounds 1 and 2: cutover gate never adopted, D-219 excludes legacy organisations from release 1, three election homes); no decision, no backlog item

No story applies: an architecture review commissioned by the Principal outside any backlog item."
```
