# PublicDigit: Principal DDD Architecture, Revision 1

| | |
|---|---|
| **Status** | **DRAFT for independent Principal DDD review (GPT-6). NOT RATIFIED.** It decides nothing. Where it recommends, the recommendation is labelled. |
| **Date / author** | 2026-11-17 · Session B (Claude), acting as Senior DDD Architect and consolidation lead. **Not an independent review.** |
| **Inputs** | the 12 brainstorming documents in `docs/publicdigit/architecture/brainstorming/` (§3), checked against the decision record `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md` (D-1 … D-275) and the strategic baseline `docs/publicdigit/architecture/publicdigit-strategic-ddd-baseline-rev3.md` |
| **Self-review** | `docs/publicdigit/architecture/reviews/2026-11-17-publicdigit-principal-ddd-architecture-revision-1-self-review.md` |
| **Placement** | `php scripts/doc-placement.php --scope=product-specific --domain=publicdigit` → `docs/publicdigit` (exit 0) |
| **Implementation authorisation** | **None.** No story, slice, route, schema or screen is authorised by this document. |

**Precedence (unchanged from the strategic baseline):**
1. the decision record;
2. the D-173 acceptance act and its accepted context table;
3. accepted tactical designs (D-156, D-157, D-158, D-208, D-210 …);
4. this document and the brainstorming documents.

**If this document and the decision record differ, the decision record wins.** Every such difference found is listed in §26.

**Labels used throughout:**

| Label | Meaning |
|---|---|
| **[RAT]** | ratified or accepted decision in the decision record (cited by D-number) |
| **[AGR]** | business direction the Principal agreed in the brainstorming on 2026-11-17, **not yet entered in the decision record** |
| **[PRO]** | a proposal made in the brainstorming or in this document; **not approved** |
| **[OPEN]** | an open business or architecture question; no answer is invented |
| **[CONFLICT]** | an [AGR] or [PRO] statement that contradicts a [RAT] decision; **left open for the Principal** |
| **[LQ]** | legal question for counsel |

---

## 1. Executive summary

**What PublicDigit is.** A digitalisation platform for self-governing, membership-based organisations (political parties, associations, unions, federations; **D-100 [RAT]**), of which online voting is one option (MEMORY, Principal 2026-11-16). The brainstorming baseline calls it a "constitutional, geography-based organisational governance platform"; **"geography-based" contradicts D-80 and D-147** (an address never places anyone; Reference Geography is not used for placement in release 1). This document uses the D-100 wording.

**The architecture is already mostly decided.** The brainstorming of 2026-11-17 re-describes, in member-experience language, a strategic model that was accepted on 2026-11-11 (**D-173**) and refined through D-275. Most of the brainstorming fits it. Revision 1 therefore:
1. **keeps the accepted bounded contexts and their ratified names** (Deliberation for forums, Communication for newsletters; Audit is a capability, not a context);
2. **adds what is genuinely new:** the application workflow (draft → submission → verification → recommendation → decision), the placement-change request, a member notification capability, the member directory, the financial member experience and a widened Finance scope;
3. **records seven conflicts** where an [AGR] rule contradicts a [RAT] decision. The three that matter most:
   - **C-1:** "the next higher committee automatically assumes responsibility" (MBR-013, MBR-047 … MBR-049) contradicts **D-167**, which explicitly removed exactly that rule from D-145;
   - **C-2:** "approval automatically places the member in the selected unit; no separate placement approval" (MBR-044) is only valid under **D-172** where the admitting body is competent to place; otherwise the member belongs to the root unit (**D-114**);
   - **C-3:** "every new message, by default, by e-mail" (ME-002) contradicts the accepted D-158 design row "Forum notifications … members who opted in", and has an unanswered legal basis ([LQ], D-151).

**What is recommended (all [PRO]):**
- **Organisation owns the placement lifecycle,** including the placement-change request and history (as the brainstorming review itself concluded; D-142).
- **Membership owns the application and its procedure versions; Governance owns who is competent for each step.** A configured step names a *role in the procedure*; the competent body is a Governance designation (D-149, D-1a). Configuration never grants authority.
- **Acting responsibility** of a higher committee exists only where the organisation's rules adopt it or a competent body designates it, recorded in Governance (reconciles C-1 with D-167, if the Principal agrees).
- **Admission and placement are two acts with two outcomes** (D-172), coordinated by a durable process manager; a failed or undetermined placement leaves the member in the root unit, never unplaced and never duplicated.
- **Notifications** are a Communication capability reached through an explicit, idempotent request port from Deliberation, not a domain-event subscription (BR-5 respected; D-158 row kept).
- **Finance** is designed for the whole organisational financial domain but built in four phases; **Membership neither stores nor proxies financial truth.** The member's "Fees & Payments" screen is a presentation-layer composition over Finance's own read contract.

**What it costs to proceed:** before any of the new capabilities can be built, the Principal needs to decide C-1 … C-7 (§26) and the open business questions in §24. Nothing here changes the working order D-266 / D-269.

---

## 2. Scope and architectural objectives

**In scope:** Identity, Platform, Organisation, Membership, Governance, Deliberation (forum), Communication (newsletter and notifications), Finance, Reference Geography, the Audit capability; the member, committee, administrator and financial experiences.

**Out of scope:** Election, Voting, Contestation, Adjudication (deferred, D-146; their accepted designs are not touched); the legacy membership store (D-160).

**Objectives:**
1. **One owner per business fact** (D-173 §1.2), and **a named contract for every cross-context use.**
2. **Authority only from the organisation's own acts** (D-1a, D-167); configuration creates none.
3. **History append-only; effective date and decision date distinct** (RA §9, D-205).
4. **One coherent user experience** over separate contexts (frontend baseline; P-14: no screen before its contract).
5. **The smallest model that is complete:** no new bounded context unless an owner is otherwise missing.

---

## 3. Source documents and traceability

### 3.1 Brainstorming sources (all read in full)

| # | File (`docs/publicdigit/architecture/brainstorming/`) | Content | Status of its statements |
|---|---|---|---|
| S0 | `20261103_0700_basic_architecture_platform_structure.md` | platform rules vs the organisation's constitution; Person/Account/Affiliation/Membership; B1 working-organisation routing | recommendations; most later settled by D-75, D-101 … D-113 |
| S1 | `20261117_0241_membership_organisation_decision_log_part1.md` | MBR-001 … MBR-040; 8 open questions | **[AGR]** "agreed business direction — detailed contracts pending" |
| S2 | `20261117_0915_configurable_membership_workflow.md` | standard workflow + Central Committee extension; first navigation; three experiences | recommendation, agreed ("Agreed. This is the better long-term design") |
| S3 | `20261117_0954_membership_organisation_decision_log_part2.md` | MBR-041 … MBR-064 (answers to the 8 questions) | **[AGR]** "eight additional business decisions agreed" |
| S4 | `20261117_0957_independent_review_decision_log_parts1_2.md` | review of S1/S3: 5 critical findings, corrections table | review; "approved in principle", corrections required |
| S5 | `20261117_1003_principal_ddd_target_architecture_review.md` | target contexts, aggregates, invariants A-01 … A-14, admission process manager | **[PRO]** "architecture proposal — not yet ratified" |
| S6 | `20261117_1007_member_experience_design.md` | 8 member pages, forum directory, notification options, access table | **[PRO]**; questions answered by S7 |
| S7 | `20261117_1007_decisions_me001_me002_forum_visibility_notifications.md` | **ME-001** forum directory; **ME-002** notifications default | **[AGR]** "Both decisions agreed and recorded" |
| S8 | `20261117_1010_membership_fees_financial_overview.md` | member fees view; administrator financial overview | **[AGR]** ("Agreed. Financial transparency should be …"); one open question |
| S9 | `20261117_1026_finance_bounded_context_proposal.md` | Finance BC responsibilities | **[PRO]**; scope question answered in S10/S11 |
| S10 | `20261117_1027_recommendation_complete_baseline_before_implementation.md` | complete the baseline first; Finance 4 phases | recommendation |
| S11 | `20261117_1028_principal_ddd_architecture_business_rules_baseline_rev1.md` | consolidated baseline draft | **DRAFT — NOT YET RATIFIED**; records Finance scope and sequence as **agreed** |

Two further files (`20261117_1026_*_DUPLICATE.md`) are copies of S6 and S7 (one byte-identical, one differing only by a final newline); they add nothing and were not used.

### 3.2 Traceability matrix: important requirements and decisions

| ID | Source (file · heading) | Original statement (short) | Status | Represented here |
|---|---|---|---|---|
| T-01 | S1 §2 MBR-001 … MBR-003 | public application, draft, tracking | [AGR] | §10.1, Membership `MembershipApplication` [PRO] |
| T-02 | S3 §15 MBR-041; S4 Finding 2 | fixed essential sequence; draft is pre-submission | [AGR] + review | §10.1; risk R-6 (D-1a) |
| T-03 | S1 §4 MBR-010 … MBR-012; S2 | Central Committee extends the workflow; versioned | [AGR] | §10.2; split of ownership [PRO] |
| T-04 | S3 §18 MBR-050, MBR-051 | in-flight applications keep their version | [AGR] | §10.2 |
| T-05 | S4 Finding 5 | authority substitution ≠ workflow migration | review | §10.2, §12.3 |
| T-06 | S1 §5 MBR-013, MBR-014 | lowest available committee recommends by default | [AGR] | **[CONFLICT] C-1** (§26) |
| T-07 | S3 §17 MBR-046 | a unit may exist without a committee | [AGR]; consistent with D-114, D-150 | §11.1 |
| T-08 | S3 §17 MBR-047 … MBR-049 | next higher committee assumes responsibility (absent / dissolved) | [AGR] | **[CONFLICT] C-1** with D-167; §12.3 reconciliation [PRO] |
| T-09 | S3 §16 MBR-043, MBR-044 | applicant selects lowest unit; automatic placement on approval | [AGR] | **[CONFLICT] C-2** with D-172; §10.4 |
| T-10 | S1 §7 MBR-021 … MBR-024; S3 MBR-045 | placement change by application; authority over source and destination | [AGR] | §11.4, Organisation-owned (S4 Finding 1, S5 §7) |
| T-11 | S3 §19 MBR-052 … MBR-054; S4 §3C | complete placement history; decision date ≠ effective date | [AGR] | §11.3, §22 |
| T-12 | S3 §20 MBR-055 … MBR-057 | former member: loses active rights; keeps read-only own history | [AGR] | §10.7; nuance with D-161 (lapsed ≠ ended) |
| T-13 | S3 §21 MBR-058 … MBR-060; S7 ME-001 | forum access follows current placement; own unit + ancestors; no siblings | [AGR]; = D-56, D-152 [RAT] | §14.2 |
| T-14 | S1 §9 MBR-029 … MBR-032 | a forum per unit; members of unit and below participate; forum ≠ decision | [AGR]; = D-152, D-51 [RAT] | §14 |
| T-15 | S3 §22 MBR-061 … MBR-064; S4 Finding 4 | ordinary member directory: own unit + subordinate units; one register | [AGR] | §11.5; [LQ] R-3 (special-category data) |
| T-16 | S1 §11 MBR-038 … MBR-040; S4 §3A | card is evidence, not authority; Membership capability | [AGR] + review | §10.6 |
| T-17 | S7 ME-002 | notify every new message in every accessible forum; in-app, e-mail, push | [AGR] | §15; **[CONFLICT] C-3** with D-158 row |
| T-18 | S6 §9; S11 §6.7 | notifications through an explicit port, not an event subscriber (BR-5) | [PRO] | §15.3 |
| T-19 | S6 §2; S11 §6.1 | eight member navigation pages | [PRO] | §16 |
| T-20 | S8 §1 – §2 | member fee view; scoped administrator financial overview | [AGR] | §16.3, §17.2 |
| T-21 | S8 §3; S9 §3 | Finance owns financial truth; FeePaid is a Finance fact; committee ≠ financial access | [AGR]/[PRO]; FeePaid direction open under D-132 | §13 |
| T-22 | S10; S11 §7.3 | Finance: whole financial domain; phases 1 – 4 | [AGR] (S11 "now agreed") — **not in the decision record** | §13.1; C-6 |
| T-23 | S5 §8; S11 §4.3 | durable Membership Admission Process Manager; idempotent retries | [PRO] | §20.1 |
| T-24 | S5 §12 | aggregates per context (incl. `ActingResponsibility`) | [PRO] | §10 – §12 (tested against [RAT]) |
| T-25 | S0 table B1 | working-organisation routing 0 / 1 / 2+ | approved earlier (B1) | §18.1 |
| T-26 | S8 last section | central fees with authorised scope-specific variation? | [OPEN] | §24 F-1 |

---

## 4. Existing accepted decisions and constraints

Verified in the decision record on 2026-11-17 (row text read, not paraphrased from memory). **Where the assignment's own summary of a decision differs from the record, the record is quoted.**

| Decision | What the record actually says (short) | Bearing on Revision 1 |
|---|---|---|
| **D-1a** [RAT] | rules come from the organisation's own competent acts; **platform configuration creates no authority** | workflow configuration cannot grant authority (§10.2) |
| **D-50, D-51** | member deliberation is in scope; Governance owns a motion from submission | forum ≠ decision (MBR-032) |
| **D-56** | read access to geographic forums per the organisation's rules; **default own unit and units above**; committee forums confidential | = ME-001 |
| **D-57, D-58** | newsletters to members and known participants; **nobody sends until an editor is designated** | Communication |
| **D-73** | CR-01: C0 Organisation boundary; C1 `MembershipCoverageResolved`; C2 `CoverageKnownAt`; C3, C4 | the only Membership → Organisation contract |
| **D-75 (XD-3)** | one canonical Person; per-organisation opaque `PersonRef`; no cross-organisation disclosure; membership end, access removal, suspension, deletion are separate acts | Identity |
| **D-79, D-80** | placement by organisation's rules; **by default only individual acts** (allocation, transfer decision, **or an admission naming the unit**); an address only suggests | admission may name the unit (§10.4) |
| **D-100** | Organisation definition (party, association, union, federation; written rules) | positioning (§1) |
| **D-101, D-102** | organisation owns affiliations and person profile **including address**; Identity owns account, login, claim | address and directory data are Organisation's |
| **D-103** | the "Member" capacity reflects Membership; never establishes it | one membership truth |
| **D-114** | every effective member belongs to a unit on every date; **the root unit by default**; members move down only on a D-79 basis | the safe default when placement is undetermined |
| **D-142** | Organisation owns structure and person-to-unit belonging | placement lifecycle is Organisation's |
| **D-144** | Governance owns committees, positions, appointments, terms; Organisation supplies the unit a committee serves | committees and offices |
| **D-145 as amended by D-167** | when a unit ends, its committee ends; **"the Highest Committee is competent for the area until a new committee is established" no longer applies; acts needing that area's committee wait** | **C-1** |
| **D-146, D-147** | minimum package Membership + Newsletter + Membership Forum; units and placement by individual act; Reference Geography for placement later | release scope |
| **D-149** | rules silent → **nobody admits until a competent committee designates the admitting body**; never inferred | application decision |
| **D-150** | a forum with no designated moderator is **read-only** | forum lifecycle (§14) |
| **D-151** | per-series newsletter opt-out; formal notices unaffected; [LQ] legal basis | notifications [LQ] |
| **D-152, D-153, D-207** | forum readable by members of the unit or any unit below; applicants read only if placed as Guest; workers and guests read where placed | forum access (§14.2) |
| **D-154 (2), D-172** | the admitting body may name the unit **only where the rules or a designation give it placement competence**; otherwise root unit until a designated body places; two-act request (`admit` + `place-member`) with an outcome per act | **C-2** |
| **D-156, D-157, D-158** | accepted tactical: Organisation §49–§51; Governance thin slice; Newsletter and Forum design (incl. row "Forum notifications · Deliberation → Communication · members who opted in") | **C-3** |
| **D-160, D-163** | release 1: ledger organisations only; **payment stays outside PublicDigit in release 1 (Finance and FeePaid later)** | Finance phase 1 is a scope change (C-6) |
| **D-161, D-168** | write and receive: in force and not suspended (overridable platform default); **lapsed and suspended still read** | former-member nuance (§10.7) |
| **D-132** | fees: both arrangements supported per written rules; **arrears change Membership status only by Membership's own act on Finance evidence; FeePaid direction needs a separate ARB act** | Finance ↔ Membership (§13.4) |
| **D-164** | one central DB + one DB per organisation; **finance is organisation business data** | Finance store = organisation DB |
| **D-167** | **PublicDigit never assigns authority by default;** silence → the act waits | C-1, financial permissions |
| **D-173** | strategic baseline accepted through D-172 (contexts, ownership, release 1) | the frame of this document |
| **D-196** | AuthorityCheck act kind `manage-claims`; **a claim code establishes an identity binding only; grants no membership and no access** | invitation ≠ admission |
| **D-205, D-270** | nothing in the Membership ledger is future-dated, except executed scheduled resignation and executed held exclusion | effective dates (§22) |
| **D-209, D-210** | ledger clock / `closedThrough`; M-TDD-01 rev 4 accepted with conditions; **direction rules: Membership never reads Organisation; Deliberation and Communication never read Membership directly** (via Organisation K-4) | **C-4** |
| **D-239** | `OrganisationCalendar` port; Organisation S4 implements | future-dated placement and transfers |
| **D-246, D-257, D-259 … D-275** | Governance → Membership push contract v1; held future parts; annulment and grouped-renewal rules | unchanged; consumed as is |
| **D-263 … D-268** | Reference Geography G-M2 read contract; design gate closed; production prerequisites P-1 … P-5 | Geography (§5) |
| **D-266, D-269** | working order S2 → S3 → S4 → S5 Forum → S6 Newsletter; Governance S3-1 parallel; no S4/Forum/Newsletter work authorised by D-269 | §27 |
| **D-211** | Core: Governance, Voting, Contestation, Adjudication; Supporting: Membership, Organisation, Election, Deliberation, Communication; Generic: Identity, Platform, Reference Geography | §5 |
| **BR-5** | Round 35C: **among currently discovered contexts, no context subscribes to events to maintain derived state; Audit is the sole event consumer that records facts** (self-scoped) | notifications (§15.3); see risk R-8 |
| **P-14** | Principal 2026-11-16 (option A): no new feature screens before backend contracts exist | §27 |
| **Membership architecture** | ratified 2026-10-08 ([RAT] in the strategic baseline's context table) | ledger, history, provenance |

**Requires verification (not claimed as verified):** the exact text of BR-5's applicability to the post-2026-11 PublicDigit contexts (the C1 contract already *is* an event stream consumed by Organisation, D-73); the status of the legacy `app/Contexts/Membership/Domain/Fee` code and of `app/Contexts/Finance/Events/FeePaidProjection.php` (an event consumed by Finance; predates D-132 and BR-5's scoping); whether the existing legacy application use cases (`Submit/Approve/RejectMembershipApplication`) are frozen like the legacy committee code (D-144).

---

## 5. Strategic DDD landscape

**Domain:** self-government of membership-based organisations under their own written rules, with provable legitimacy (D-211 differentiator 1).

| Class (D-211) | Subdomain / context |
|---|---|
| **Core** | **Governance** (authority, organs, decisions) · Voting [DEF] · Contestation [DEF] · Adjudication [DEF] |
| **Supporting** | Membership · Organisation · Deliberation (forum) · Communication (newsletter, **+ notifications [PRO]**) · Election [DEF] · **Finance [PRO classification; currently [DEF] "payments, settlement"]** |
| **Generic** | Identity · Platform (tenancy) · Reference Geography · mail delivery (bought) · **push delivery (bought) [PRO]** |
| **Capabilities, not contexts** | Authorization (owns no truth, BDR-07) · **Audit** (infrastructure capability, BDR-09) · **Digital membership card** (a Membership capability, S4 §3A) |

**Is any new bounded context justified?** Reviewed one by one:

| Candidate | Verdict | Why |
|---|---|---|
| Finance | **No new context: it exists** (D-173 table, [DEF]). Revision 1 widens its scope ([AGR], C-6) | owner of financial truth already named |
| Notification | **No new context [PRO]** | Communication already owns delivery records, contact use, opt-outs and the mail ACL (D-158, D-210 §7); a forum notification is a member communication. A separate context would duplicate consent and contact handling |
| Digital Card | **No** | evidence derived from Membership; no own truth |
| Membership Workflow | **No** | the application is Membership's (D-2); the step competence is Governance's |
| Events & Calendar | **[OPEN]** | no context owns general events; organ sittings are Governance's. Do not invent one (§24 X-3) |
| Member Directory | **No** | a scoped read view over Organisation's people records |

```mermaid
flowchart TB
  subgraph Core
    GOV[Governance]
    VOT[Voting - DEF]
    CON[Contestation - DEF]
    ADJ[Adjudication - DEF]
  end
  subgraph Supporting
    MEM[Membership]
    ORG[Organisation]
    DEL[Deliberation - forum]
    COM[Communication - newsletter + notifications PRO]
    FIN[Finance - DEF, scope widened AGR]
    ELE[Election - DEF]
  end
  subgraph Generic
    IDN[Identity]
    PLT[Platform - tenancy]
    GEO[Reference Geography]
    MAIL[Mail and push providers - bought]
  end
  subgraph Capabilities
    AUD[Audit capability]
    AUTHZ[Authorization service]
  end
```
*Diagram 1: strategic landscape. DEF = deferred release; PRO/AGR as in the label table.*

---

## 6. Bounded-context definitions

Unchanged from D-173 unless marked.

| Context | Owns (facts) | Owns (authority) | Never owns | Store (D-164) |
|---|---|---|---|---|
| **Identity** | Person, Account, login address, sessions, `PersonRef`, claims, bindings | none | membership, access, authority, organisation-local contact data | central |
| **Platform** | organisation registry, DB locator, status, service-grant records | none | business facts | central |
| **Organisation** | people records and profiles (incl. address, contact), affiliations/capacities, **units and hierarchy, belonging/placement, placement history, placement-change requests [PRO addition]** | none | membership truth, authority | organisation |
| **Membership** | **applications and their procedure versions [PRO addition]**, the ledger (Admit, Renew, Suspend/Restore, End(kind), Correct, Void, Annul), coverage, scheduled resignations, **membership card record [PRO]** | none | belonging, rights, payment facts | organisation |
| **Governance** | rules on file (incl. participation rule), organs, positions, appointments, tenures, decisions, designations, **acting-responsibility designations [PRO addition]** | **AuthorityCheck** | structure, belonging, membership facts | organisation |
| **Deliberation** | forums, threads, posts, moderation acts, motions before submission, **follows / read markers [PRO]** | none | belonging, authority, membership | organisation |
| **Communication** | series, issues, audiences and snapshots, delivery records, opt-outs, **member notifications and per-forum / per-channel preferences [PRO addition]** | none | audience facts, authority | organisation |
| **Finance** | today: payments, settlement [DEF]. **[AGR] widened:** fee schedules, financial periods, assessments/obligations, payments, allocations, balances, receipts, waivers, adjustments, refunds; later donations, budgets, expenses, statements | none (authority from Governance) | standing, eligibility, belonging | organisation |
| **Reference Geography** | official reference units, revisions, approvals, publications | its own stewardship roles | belonging, membership, entitlement, the organisation's own units | central |

---

## 7. Ubiquitous language

| Term | Meaning | Owner | Not to be confused with |
|---|---|---|---|
| **Application** | a person's request to be admitted; lives **outside** the Member aggregate (D-2) | Membership | membership |
| **Draft** | an application not yet submitted; editable; invisible to committees | Membership | a processing stage |
| **Submission** | the moment an application is fixed to a **procedure version** | Membership | — |
| **Procedure version** | an immutable published sequence of application steps | Membership [PRO] | the competence to perform a step |
| **Step competence** | which body or office may perform a step (verify, recommend, decide) | Governance (designation / rules) | a configured step |
| **Admission** | the ledger fact `Admit`, recorded on an authorised decision (D-149) | Membership | placement |
| **Membership effective** | the admission's effective date (never after recording, D-205) | Membership | card issuance |
| **Belonging / placement** | a person's unit, in a capacity, over a period | Organisation | membership; address |
| **Organisational home** | the member's lowest effective unit at a date (D-114: root by default) | Organisation | residence |
| **Placement-change request** | a member's request to move units ("transfer") | Organisation [PRO] | an application |
| **Acting responsibility** | a recorded competence of a body for a unit's functions while that unit has no competent committee | Governance [PRO] | hierarchy |
| **In force / suspended / lapsed / ended** | ratified predicates (C1/C2 with D-161) | Membership | "active" (UI word only) |
| **Good standing** | in force and not suspended (D-161, overridable D-168) | Membership facts + Governance rule | payment status |
| **Forum** | Deliberation's discussion space of a unit; **open** only while a moderator tenure covers it (D-150) | Deliberation | a decision body |
| **Notification** | a personal message to a member about an event they may see | Communication [PRO] | a newsletter issue |
| **Fee schedule / assessment / obligation / payment / receipt / waiver / adjustment** | see §13.2 | Finance | membership standing |
| **Member directory** | a privacy-filtered, scoped list of members | Organisation read view | the membership register |
| **Membership register** | the authoritative list of members (Membership ledger at τ), shown to authorised users | Membership (facts) + Organisation (scope) | the directory |

---

## 8. Context ownership and boundaries

**Never conflated** (each pair has two owners; extended from the strategic baseline):

| Not the same | Owners |
|---|---|
| membership ≠ belonging | Membership / Organisation (D-103, D-142) |
| **application ≠ placement-change request** | Membership / Organisation [PRO] |
| **a configured workflow step ≠ the competence to perform it** | Membership / Governance (D-1a, D-149) |
| **hierarchy ≠ authority** | Organisation / Governance (D-167) |
| **payment status ≠ membership standing** | Finance / Membership (D-132, D-163) |
| **forum reading ≠ forum posting ≠ notification receipt** | Organisation (K-4) / Governance (K-7) / Communication (preferences) |
| **committee membership ≠ financial permission** | Governance designation per act kind [AGR] |
| organisation unit ≠ official geographic unit | Organisation / Reference Geography (D-31, D-93) |
| address ≠ placement | Organisation profile / Organisation belonging (D-79, D-80) |

---

## 9. Context relationships

```mermaid
flowchart LR
  IDN[Identity] -- "PersonRef K-8" --> ALL((all contexts))
  MEM[Membership] -- "C1 events, C2 CoverageKnownAt RAT" --> ORG[Organisation]
  GOV[Governance] -- "AuthorityCheck K-5 RAT" --> MEM
  GOV -- "AuthorityCheck K-5" --> ORG
  GOV -- "AuthorityCheck K-5" --> DEL[Deliberation]
  GOV -- "AuthorityCheck K-5" --> COM[Communication]
  GOV -- "AuthorityCheck K-5 PRO" --> FIN[Finance]
  GOV -- "push K-6 RAT D-257" --> MEM
  GOV -- "ParticipationRuleAsAt K-7" --> DEL
  GOV -- "K-7" --> COM
  ORG -- "MembersOfScopeAsAt, BelongingWithAncestorsAsAt K-4 RAT" --> DEL
  ORG -- "K-4" --> COM
  ORG -- "K-4 scope at tau PRO" --> FIN
  DEL -- "NotificationRequest port PRO" --> COM
  COM -- "ACL" --> MAIL[Mail / push providers]
  GEO[Reference Geography] -- "resolve K-9 DEF" --> ORG
  PM{{Admission process manager PRO}} -. "admit" .-> MEM
  PM -. "place-member" .-> ORG
  FIN -. "FinanceEvidence, only under D-132 A, needs ARB act" .-> MEM
  ALL -. "audit records" .-> AUD[Audit capability]
```
*Diagram 2: context map. Solid = accepted or proposed contract; dotted = coordination or conditional. Membership never reads Organisation; Deliberation and Communication never read Membership directly (D-210 §4).*

**Direction rules kept (D-210 §4):** Membership never reads Organisation · Deliberation and Communication never read Membership directly · Governance never reads the map · no shared kernel, no shared persistence.

---

## 10. Membership business architecture

### 10.1 Application lifecycle

```mermaid
stateDiagram-v2
  [*] --> Draft: applicant starts (signed in)
  Draft --> Draft: save
  Draft --> Withdrawn: applicant discards
  Draft --> Submitted: submit (procedure version fixed)
  Submitted --> CompletenessVerification
  CompletenessVerification --> ReturnedForCompletion: incomplete (OPEN: is this allowed?)
  ReturnedForCompletion --> Submitted: applicant resubmits
  CompletenessVerification --> Recommendation: complete
  Recommendation --> AdditionalSteps: organisation-specific steps (AGR MBR-042)
  AdditionalSteps --> Decision
  Recommendation --> Decision
  Decision --> Rejected: competent body rejects
  Decision --> Approved: competent body approves (D-149)
  Approved --> Admitted: Membership records Admit (effective <= recorded, D-205)
  Admitted --> [*]
  Rejected --> [*]
  Withdrawn --> [*]
  note right of CompletenessVerification
    Every step waits while no competent
    body exists (D-149, D-167): status Pending, never auto-approved
  end note
```
*Diagram 3. The essential order (submission → verification → recommendation → decision) is [AGR] MBR-041. "ReturnedForCompletion" and withdrawal after submission are **[OPEN]** (S5 §15 item 1).*

**Rules:**
- **Draft** is pre-submission (S4 Finding 2). Only the applicant sees it.
- An applicant **has no belonging by virtue of the application** (D-207) and reads no forum unless placed as Guest.
- **Who may apply:** a signed-in Identity account (S1 MBR-003, tracking). Applying without an account is **[OPEN]** (an organisation may record unregistered people, D-113, but self-application needs an account to track).
- **Confidentiality** (MBR-008): verification evidence and deliberations visible only to the competent bodies; the applicant sees the stage, not the deliberation.
- **Data minimisation [LQ]:** a party membership application reveals political opinion (GDPR Art. 9 special category). Evidence fields need a legal basis and retention rule (U-3).

### 10.2 Procedure configuration and versioning

**[AGR]** the Central Committee may add steps and assign a responsible committee to each; versions are immutable; in-flight applications keep their version (MBR-010 … MBR-012, MBR-042, MBR-050, MBR-051).

**[PRO] Ownership split** (refines S5 §4, which gave both to Membership):

| Part | Owner | Why |
|---|---|---|
| step list, order, purpose, required inputs, version, publication | **Membership** (`ApplicationProcedure`, versions) | it is the structure of Membership's own process |
| **who may perform each step** (verify, recommend, decide, additional step kinds) | **Governance** (rules on file or a designation at a sitting; AuthorityCheck act kinds `verify-application`, `recommend-admission`, `admit-member` [PRO names]) | D-1a: configuration creates no authority; D-149 |
| **the act of publishing a new version** | Membership records it; **AuthorityCheck `configure-admission-procedure`** decides who may | the Central Committee's competence is itself a rule, not a platform role |

**Consequences:**
- The settings page shows, per step, the *configured role* and, beside it, the *Governance answer* (competent body / `Undetermined`). It never lets an admin "select a committee" as if that granted authority.
- **Authority substitution is not migration** (S4 Finding 5): when the competent body for a step changes (designation, dissolution, acting responsibility), the application keeps its version; AuthorityCheck is evaluated **at the act** (D-12) and answers with the body competent then.
- **Essential stages fixed vs. the organisation's rules (risk R-6):** MBR-041 fixes four stages for every organisation. An organisation whose written rules admit by one decision without recommendation (D-1a, D-100) would be forced into steps its rules do not have. **[OPEN] B-2:** may an organisation's rules mark verification or recommendation as "not required"?

### 10.3 Recommendation routing

**[AGR]** MBR-013 (lowest available committee recommends) and MBR-014 (no committee → pending). **MBR-014 agrees with D-149/D-167; MBR-013 as a platform default does not** (C-1). **[PRO]** resolution: routing is a Governance answer, not a platform rule. If the organisation's rules adopt "the lowest unit with a committee recommends", Governance evaluates that rule over Organisation's hierarchy at the act; otherwise the step waits for a designation.

### 10.4 Admission and initial placement

**[AGR]** applicant selects the lowest unit (MBR-043, from Organisation's actual units); on approval and effectiveness the member is placed there automatically (MBR-044).

**[RAT] constraint (D-79, D-154 (2), D-172, D-114):** an admission *may* name the unit, **but only if the admitting body has placement competence** (rules or designation, which "may include placement"). Otherwise the member belongs to the **root unit** until a designated body places them.

**[PRO] reconciliation (C-2):** MBR-044 holds **when the admitting body's designation includes placement**. The Central Committee's designation screen should offer "admitting body also places in the selected unit" as one explicit designation, which makes MBR-044's experience the normal case without inventing authority. Where it is absent: the member is admitted, belongs to the root unit (D-114), and a placement request for the selected unit waits for a competent body.

```mermaid
sequenceDiagram
  autonumber
  participant A as Applicant
  participant MEM as Membership
  participant GOV as Governance
  participant PM as Admission process manager (PRO)
  participant ORG as Organisation
  A->>MEM: submit application (selected unit U)
  Note over MEM: steps per procedure version, each step checked by AuthorityCheck
  MEM->>GOV: AuthorityCheck admit-member (actor, tau)
  GOV-->>MEM: competent / Undetermined / No
  MEM->>MEM: record Approved, then record Admit (effective not after recorded)
  MEM-->>ORG: C1 MembershipCoverageResolved (RAT)
  MEM->>PM: AdmissionRecorded(applicationId, personRef, U)
  PM->>ORG: place-member(personRef, U, basis = admission, idempotency key = applicationId)
  ORG->>GOV: AuthorityCheck place-member (admitting body, tau)
  alt competent and coverage known via C2
    ORG-->>PM: Placed(U, effective date)
  else Undetermined
    ORG-->>PM: NotPlaced(Undetermined) - member stays in root unit (D-114)
    PM->>PM: keep PendingPlacement, visible to member and administrators
  else coverage not yet known (C2 refuses)
    ORG-->>PM: Retry later
  end
  PM->>MEM: complete admission journey (card available)
```
*Diagram 4. Two acts, two outcomes (D-172). The card does not wait for placement; it shows "root unit" or "placement pending" honestly.*

### 10.5 Membership history

Membership keeps the ledger (append-only; Correct / Void / Annul are new facts). **Placement history is Organisation's** (§11.3). The member's "history" screen composes both.

### 10.6 Digital membership card

- A **Membership capability**, not a context (S4 §3A, S5 §10). Card validity = Membership's in-force state at τ (MBR-040); the card never creates or extends membership (A-14).
- Card fields: organisation, member name (Organisation profile), membership reference (Membership), home unit (Organisation), status (Membership). **A composed read; no copied truth.**
- **External verification** (e.g. QR) **[OPEN] X-6**: privacy-minimal answer ("valid at τ: yes / no / cannot answer"), no unit or name disclosure without consent.

### 10.7 Termination and former members

- End(kind) per D-194 (resignation own act; expulsion only by the body the rules name; exclusion via Governance push, D-257). **Exclusion and annulment are never member-facing UI actions.**
- **Ended** member: no Member-capacity belonging (coverage ended) → no forum read or write, no directory, no notifications (MBR-055). **Lapsed or suspended** (not ended) member: **still reads** where they belong (D-161, D-168) but may not post or receive newsletters. The brainstorming's "former member" means *ended*; the UI must not treat lapsed as former.
- Read-only own history (MBR-056): the ended person keeps access to their own Membership and placement history **through their Identity binding**. **[OPEN] X-7:** which screen and route serves a person who is no longer in the organisation's workspace (workspace access is a separate act, D-75).

---

## 11. Organisation architecture

### 11.1 Units and hierarchy

- The root unit exists from the start; an organisation may run with the root unit only (D-114).
- **A unit may exist without a committee** (MBR-046; consistent with D-114, D-150: its forum is read-only until a moderator is designated).
- Structural changes below the root need a designated body (D-154 (1)).
- **Organisation hierarchy ≠ Reference Geography** (D-31, D-93). Linking a unit to an official area is a later release (D-147, P-5 of D-267).

### 11.2 Placement

**Invariants [PRO], aligned with D-114:**
- I-O1: every effective member has exactly **one effective organisational home** per organisation at every date (root by default).
- I-O2: a Member-capacity placement exists only while Membership coverage exists (B-2; learnt through C1/C2).
- I-O3: a placement references an existing unit at its effective date.
- I-O4: placements are never overwritten; a change closes one period and opens another.
- I-O5: every placement records its **basis** (admission naming the unit, allocation, transfer decision, root default) and the authority answer (D-79, D-202).

### 11.3 Placement history

Append-only periods `(unit, capacity, from, to, basis, decisionRef, decidedAt, effectiveFrom)`. **Decision date ≠ effective date** (S4 §3C). After membership ends, periods stay (MBR-054).

### 11.4 Placement-change (transfer) lifecycle

```mermaid
stateDiagram-v2
  [*] --> Requested: member requests unit U2 (AGR MBR-045)
  Requested --> Withdrawn: member withdraws
  Requested --> AwaitingCompetentBody: no competent body (D-154, D-167)
  AwaitingCompetentBody --> UnderReview: a body becomes competent
  Requested --> UnderReview: AuthorityCheck transfer-member(U1, U2) competent
  UnderReview --> Rejected: decision (placement unchanged, MBR-024)
  UnderReview --> Approved: decision (decidedAt)
  Approved --> Scheduled: effectiveFrom later than today
  Approved --> Executed: effectiveFrom today
  Scheduled --> Executed: on effectiveFrom (needs OrganisationCalendar, D-239)
  Scheduled --> Cancelled: membership ends first / decision annulled
  Executed --> [*]
  Rejected --> [*]
  Withdrawn --> [*]
  Cancelled --> [*]
```
*Diagram 5. Owner: Organisation [PRO]. Competence: Governance (e.g. MBR-023's "a committee covering both units" is a rule the organisation adopts; Governance evaluates it).*

**[OPEN] O-1:** may Organisation hold a future-dated placement (held request, as Membership's D-246 pattern), or must the transfer be recorded on its effective date? **O-2:** concurrent requests: at most one open request per member [PRO]. **O-3:** a requested unit that does not yet exist (S1 open question 6).

### 11.5 Member directory and register

| View | Who | Content | Source |
|---|---|---|---|
| **Membership register** (organisation-wide) | specifically authorised (AuthorityCheck `view-register`) | full | Membership facts at τ, scoped by Organisation |
| **Scoped administrative list** | bodies competent for a unit (and below) | members of the unit and descendants, with permitted fields | Organisation K-4 + Membership standing via K-4 |
| **Member directory** [AGR MBR-061] | ordinary members in good standing | members of **own unit and subordinate units**; name + unit only by default | Organisation read view |
| **Own record** | the member | everything about themselves | composed |

**Critical [LQ] (risk R-3):** in a political party, the fact of membership is **special-category personal data** (political opinion, GDPR Art. 9). Showing members to each other needs a legal basis, probably consent or a constitutional provision; it must be opt-in per member or explicitly authorised. **Inconsistency to note:** a ward member has no subordinate units, so MBR-061 shows them only their ward, while the forum rule lets them read and write in district and central forums where everyone's posts and names are visible. **[OPEN] B-6.**

---

## 12. Governance architecture

### 12.1 What exists [RAT]
Organs (committees), positions, appointments, tenures, rules on file, decisions and parts, designations, AuthorityCheck with six-field provenance (D-157, D-208); S3-1 authorised in parallel (D-269). **No legacy owner/admin role is authority** (D-269).

### 12.2 New act kinds needed [PRO names; each "rules silent → nobody until designated", D-167]

| Area | Act kinds |
|---|---|
| applications | `verify-application`, `recommend-admission`, `admit-member` (exists in substance, D-149), `configure-admission-procedure` |
| placement | `place-member` (D-172), `transfer-member(source, destination)` |
| directory | `view-register(scope)`, `view-member-list(scope)` |
| finance | `view-finances(scope)`, `define-fee-schedule`, `assess-fees(scope)`, `record-payment(scope)`, `issue-receipt`, `approve-waiver`, `approve-adjustment`, `refund`, `export-financial-report(scope)` |

### 12.3 Acting responsibility (resolves C-1 only if the Principal agrees)

**Problem:** [AGR] MBR-047 … MBR-049 say the next higher committee *assumes* responsibility automatically. **D-167 removed exactly this default from D-145** and requires the act to wait.

**[PRO] model:** `ActingResponsibility` is a **Governance record**, created only by:
1. **a rule in the organisation's filed rules** ("where a unit has no committee, the committee of the next higher unit having one is competent for it"), **evaluated** by AuthorityCheck over Organisation's hierarchy at the act's τ; or
2. **a designation** at a sitting by a competent body, naming unit, acting body, scope (which act kinds), start, end condition.

It ends when the unit's own committee is constituted (or the designation ends); the next act is evaluated against the new state. **Hierarchy only identifies the candidate; the rule or designation grants competence.** Platform offers this rule as a *template clause* the organisation may adopt; it is never applied by default.

```mermaid
flowchart TD
  A[Act needed for unit U at tau] --> B{U has a constituted committee competent for this act kind?}
  B -- yes --> C[That committee is competent]
  B -- no --> D{Filed rule adopts higher-committee coverage?}
  D -- yes --> E[Governance evaluates the rule over the hierarchy at tau: nearest ancestor with a competent committee]
  D -- no --> F{Designation of an acting body for U and this act kind, valid at tau?}
  F -- yes --> G[Designated body is competent]
  F -- no --> H[Undetermined: the act waits - D-167]
  E --> I[Answer records ruleRef or designationRef as basis - D-202]
  G --> I
  C --> I
```
*Diagram 6: acting-responsibility evaluation [PRO].*

**Needs tactical design:** `ActingResponsibility` aggregate boundaries; interaction with Round 7 (committee precedence, still a proposal under D-157); dissolution of a committee mid-application.

---

## 13. Finance architecture

### 13.1 Scope [AGR, not yet in the decision record]
Long-term: the organisation's whole financial domain. Phases: **1** membership fees and payments → **2** donations and contributions → **3** expenses and budgets → **4** statements and reporting. **Today's record:** Finance is "payments, settlement", [DEF] (D-173 table), payment outside PublicDigit in release 1 (D-163), FeePaid direction undecided (D-132). **C-6:** recording the widened scope and placing Finance in the D-266 order needs a Principal act.

### 13.2 Phase 1 domain model [PRO; aggregate boundaries for tactical design]

| Concept | Meaning | Notes |
|---|---|---|
| `FinancialPeriod` | a fee year / period with open/closed state | closed periods accept only adjustments |
| `FeeSchedule` (versioned) | amounts per category and period, adopted by a recorded Governance decision | **who adopts it: [OPEN] F-2** |
| `Obligation` (assessment) | what one person owes for a period: amount, due date, basis (schedule version) | created by `assess-fees`; never edited, only adjusted |
| `Payment` | money received: amount, date, method, reference, recorded by | idempotency key = external reference |
| `Allocation` | which obligation(s) a payment settles; partial payments allowed | balance = obligations − allocations − waivers ± adjustments |
| `Receipt` | immutable document per payment, numbered per organisation | numbering and legal content [LQ] |
| `Waiver` / `Exemption` | authorised relief, with decisionRef | `approve-waiver` |
| `Adjustment` / `Refund` | authorised correction; never deleting a payment | `approve-adjustment`, `refund` |

**Money:** integer minor units + ISO 4217 currency per organisation; no floats.

```mermaid
stateDiagram-v2
  [*] --> Scheduled: fee schedule adopted (Governance decision)
  Scheduled --> Assessed: assess-fees for period (obligation per person)
  Assessed --> PartiallyPaid: payment allocated (part)
  Assessed --> Paid: payment allocated (full)
  PartiallyPaid --> Paid: further payment
  Assessed --> Waived: approve-waiver
  PartiallyPaid --> Waived: approve-waiver (remainder)
  Assessed --> Overdue: due date passes (status, not a sanction)
  Overdue --> PartiallyPaid
  Overdue --> Paid
  Paid --> Adjusted: approve-adjustment / refund
  Waived --> [*]
  Paid --> [*]
  Adjusted --> [*]
```
*Diagram 7: an obligation's lifecycle (Phase 1) [PRO]. "Overdue" changes no membership status (D-132).*

### 13.3 Scope of reports
Reports by unit use **Organisation K-4 (members of scope at τ)** joined with Finance's obligations by `PersonRef`. **[OPEN] F-3:** does an obligation belong to the person only (reported through current placement), or also to the unit that assessed it (unit treasuries)? This decides whether a transfer moves arrears between units.

### 13.4 Finance and Membership
- **Membership does not store, copy or proxy financial records** (S8 §3, S9 §3).
- **The member's "Fees & Payments" screen reads Finance's own read contract** (`MyFinancialPosition(personRef, τ)`) composed in the presentation layer. The brainstorming's "Finance → Membership: member financial status" relationship is therefore **not needed for the UI** [PRO].
- A Finance → Membership relationship exists **only** for D-132 arrangement A: arrears may change membership status **only by Membership's own authorised act on Finance evidence**. That needs the separate ARB act on the FeePaid direction (D-132). Until then: **no payment predicate anywhere in Membership or C4.**
- **Renewal ≠ payment** (D-163).
- The legacy `Membership/Domain/Fee` code and `Finance/Events/FeePaidProjection.php` predate this; their disposition is **[OPEN] X-8** (requires verification).

### 13.5 Financial permissions
Committee membership grants nothing (S8, S11 §8.2). Each act kind in §12.2 is designated separately; "view" is separate from "record" and from "approve". **Segregation of duties [PRO]:** the person who records a payment may not approve its adjustment (rule template, organisation may adopt).

---

## 14. Forum (Deliberation) architecture

### 14.1 Forum lifecycle [RAT, D-158 §3]
Unit established → forum created **read-only** → moderator designated → **open** → moderator term ends, none covering → read-only → unit ends → archived (history kept).

### 14.2 Access

```mermaid
flowchart TD
  P[Person, forum F of unit U, tau] --> R{Effective belonging at tau in U or a unit below U? K-4}
  R -- no --> N[No access - siblings and unrelated units excluded, ME-001]
  R -- yes --> RD["May read: incl. lapsed, suspended, workers, guests placed there - D-152, D-153, D-161"]
  RD --> W{Participation rule K-7: written rule, else in force and not suspended}
  W -- no --> RO[Read only]
  W -- yes --> O{Forum open: moderator tenure covers F at tau? D-150}
  O -- no --> RO
  O -- yes --> WR[May post]
```
*Diagram 8: forum access [RAT rules]. A member of Ward 5 reads Ward 5, its municipality, district, province and central forums (ME-001 = D-56 default = D-152).*

- **Transfers:** access changes on the transfer's effective date (MBR-059), derived from K-4; nothing is copied. Old posts stay, authored by the same `PersonRef`.
- **Ended membership:** no read (no Member belonging). **Historical contributions preserved** (MBR-057).
- **Committee forums:** confidential to office holders (D-56), later release (D-152).
- **Moderation:** acts by a moderator with a tenure (AuthorityCheck `moderate(forum)`); hidden, never deleted; challengeable (D-53 as amended by D-167: recorded and waits for a reviewing body).
- **U-5 (open, [RAT] gap):** the contract "is any moderator tenure covering F at τ" is still unnamed.

---

## 15. Notification architecture

### 15.1 Agreed behaviour [AGR ME-002] and its conflicts
"Members receive notifications for every new message in every forum they can access", via in-app, e-mail and push where enabled; per-forum preferences may be offered.

**C-3:** the accepted D-158 design (§4) lists "Forum notifications · Deliberation → Communication · **members who opted in**". ME-002 makes it default-on. Additionally:
- **[LQ]** e-mail per message to members of a political party, by default, needs a legal basis (D-151 already flags the newsletter basis);
- **volume:** a central forum of 10,000 members turns one post into 10,000 notifications; every member of a ward reads five forums.

**[PRO] reading that satisfies both, for the Principal to choose (§25 A-5):** ME-002 applies **in-app by default** for every message; **e-mail and push default to what the legal basis allows** (opt-in, or a digest), with per-forum and per-channel preferences. If the Principal wants e-mail default-on, D-158's row must be amended by a recorded act.

### 15.2 Who receives
Recipients of a post in forum F at τ = **persons who may read F at τ** (K-4), minus the author, minus those who muted F or the channel. **[OPEN] N-1:** do lapsed/suspended members, workers and guests who *read* F also receive notifications (ME-002 says "members")?

### 15.3 Flow

```mermaid
sequenceDiagram
  autonumber
  participant M as Member (author)
  participant DEL as Deliberation
  participant OB as Deliberation outbox
  participant COM as Communication (notifications)
  participant ORG as Organisation (K-4)
  participant CH as Mail / push providers
  M->>DEL: post message in forum F
  DEL->>DEL: check read, participation rule and forum open, then store post
  DEL->>OB: NotificationRequest(postId, forumId, authorRef, tau) in the same transaction
  OB->>COM: deliver request (at least once)
  COM->>COM: dedupe by postId (idempotent)
  COM->>ORG: readers of F at tau (K-4)
  COM->>COM: drop author, apply preferences and mutes, create in-app notifications
  COM->>CH: e-mail or push per preference, retried with backoff, key postId + personRef + channel
  Note over COM: on open: Deliberation re-checks read access at that moment
```
*Diagram 9 [PRO].* `NotificationRequest` is an **explicit application-layer request port** owned by Communication (the consumer defines what it accepts), not a subscription to Deliberation's domain events, so **BR-5 is respected** (no context maintains derived state from another's events). Submission of the post never waits for delivery.

**Safeguards:** author exclusion; dedupe on retry; access re-check on open; respect ended memberships and effective transfers (recipients computed at the post's τ; delivery re-checks before e-mail send); read/unread state in Communication; a notification contains a preview only if the recipient may read it at delivery time.

**Other notification sources [PRO, same port shape]:** application status changes (Membership), transfer decisions (Organisation), new newsletter issue (Communication itself), financial receipts (Finance). Each is a named request type; none is an event subscription.

---

## 16. Member experience

### 16.1 Principle
One portal; the member never sees context names. Every page is a composition of read contracts, each owned by one context (P-14).

```mermaid
flowchart TD
  D[1 Dashboard] --> MM[2 My Membership]
  D --> MO[3 My Organisation]
  D --> CR[4 Committees and Representatives]
  D --> MF[5 My Forums]
  D --> NE[6 News and Events]
  D --> NO[7 Notifications]
  D --> PS[8 Profile and Settings]
  MM --> MM1[Card]
  MM --> MM2[Membership history - Membership]
  MM --> MM3[Placement history and transfer request - Organisation]
  MM --> MM4[Application status - Membership]
  MM --> MM5[Fees and Payments - Finance]
  MO --> MO1[Unit detail]
  MO --> MO2[Member directory - own unit and below]
  MF --> MF1[Forum] --> MF2[Discussion]
  NE --> NE1[Newsletters - Communication]
  NE --> NE2[Events - OPEN owner]
  PS --> PS1[Notification preferences - Communication]
  PS --> PS2[Newsletter opt-outs - D-151]
  PS --> PS3[Contact and address - Organisation profile]
  PS --> PS4[Account security - Identity]
```
*Diagram 10: member navigation [PRO], with the owning context of each detail page.*

### 16.2 Coverage check (business need → page → owner → contract exists?)

| Need | Page | Owner | Contract today |
|---|---|---|---|
| status, card | My Membership | Membership | **no read contract** (Q-1 option A: no `MembershipStanding` for UI) |
| placement, hierarchy | My Organisation | Organisation | **none** (S4 not started) |
| committees, representatives | Committees | Governance | **none** for members |
| forums | My Forums | Deliberation + K-4 | **none** (S5) |
| news | News | Communication | **none** (S6) |
| events | News & Events | **[OPEN]** | none |
| notifications | Notifications | Communication [PRO] | none |
| own fees | My Membership → Fees | Finance | none ([DEF]) |
| profile, address | Profile | Organisation (D-101) | partial (legacy `members.geography`) |

**Verdict:** the navigation covers the agreed needs. **It cannot be built now**: no page except Profile has an accepted contract (P-14).

### 16.3 Adjustments recommended [PRO]
- Dashboard shows "Fees due" only when Finance is live; never a placeholder that looks authoritative (S11 §11 item 4).
- "Events" stays hidden until an owner is decided.
- A suspended or lapsed member sees an explicit, translated state; **a refused answer is never shown as "not a member"** (D-73, D-210 §11).
- Ended members land on a read-only "My history" page, not the full portal (X-7).

---

## 17. Administrator and financial experience

### 17.1 Experiences (S2 §3, S5 §11)

| Experience | Main work | Menu filtered by |
|---|---|---|
| Public applicant | apply, draft, submit, track | Identity session |
| Central administration | procedure settings, structure, designations overview | AuthorityCheck per act kind (never by "admin" role, D-269) |
| Committee workbench | assigned verifications, recommendations, decisions, transfers, scoped member list | the body's competences at τ |
| Finance desk | fees, payments, receipts, waivers, reports | finance act kinds |
| Member portal | §16 | belonging, standing |

### 17.2 Financial overview [AGR S8]
Totals assessed, collected, outstanding; fully / partially / unpaid / waived counts; member-level history; by unit and by period; export where authorised. **Each figure is computed by Finance for a stated scope and τ** (scope from K-4). Counts of people use the same τ as the amounts.

---

## 18. Access control and security

### 18.1 Evaluation order (every request)
1. **Identity:** authenticated account; working organisation per B1 (0 / 1 / 2+ real organisations; never guess).
2. **Platform:** organisation status; route to its DB.
3. **Workspace access** (Organisation, D-104) — gates entry only, grants no act.
4. **Belonging and standing** at τ (K-4) — for reading.
5. **AuthorityCheck** (Governance) per act kind — for every write and every privileged read.
6. **Privacy filter** on the returned fields.

### 18.2 Security rules
- No act from a role name (owner/admin) (D-269); admin role ≠ editor, moderator, treasurer.
- Tenancy isolation: one DB per organisation (D-164); no cross-organisation joins.
- Open blocker carried from S11 §3.1: **the Google sign-in takeover issue** must be resolved before member self-service goes live (requires verification of its current status).
- [LQ] special-category data (membership, applications, directory, payments to a party).

---

## 19. Cross-context contracts

| # | Provider → consumer | Purpose | Exchanged | Contract owner | Authority / access | Failure | Retry / idempotency | Effective date | Audit | Status |
|---|---|---|---|---|---|---|---|---|---|---|
| 1 | Identity → Membership | who applies / acts | `PersonRef` | Identity | session | refuse | — | — | actor in every record | [RAT] K-8 |
| 2 | Membership → Organisation | coverage, standing | C1 events, C2 `CoverageKnownAt(τ)` | Membership | — | C2 refuses, never "no" | idempotent by event id | τ, `closedThrough` | yes | [RAT] D-73, D-161, D-209 |
| 3 | Organisation → Membership | — | **none** (Membership never reads Organisation) | — | — | — | — | — | — | [RAT] D-210 §4; brainstorming row **rejected** (C-4) |
| 4 | Governance → Membership | may the actor admit / renew / …; organ parts | AuthorityCheck; push K-6 | Governance | act kinds | `Undetermined` waits | push idempotent by `partId` | held future parts (D-246) | six fields + basis | [RAT] |
| 5 | Governance → Organisation | place, transfer, structure competence; acting responsibility | AuthorityCheck | Governance | `place-member`, `transfer-member` | waits | — | at the act | yes | [RAT] mechanism; act kinds [PRO] |
| 6 | Organisation → Deliberation | readers, scope at τ | K-4 | Organisation | — | deny | — | τ | — | [RAT] |
| 7 | Membership → Deliberation | — | **only through Organisation K-4** | — | — | — | — | — | — | [RAT] D-210 §4; brainstorming row **rerouted** (C-4) |
| 8 | Finance → Membership | arrears evidence | `FinanceEvidence(personRef, period, τ)` | Finance | Membership's own authorised act | hold the right (D-132) | idempotent | period, cut-off | yes | **[OPEN] needs ARB act (D-132)** |
| 9 | Finance → presentation | own position; scoped reports | `MyFinancialPosition`, `FinancialSummary(scope, period, τ)` | Finance | own record; `view-finances(scope)` | refuse | — | τ | access logged | [PRO] |
| 10 | Organisation → Finance | report scope | K-4 `MembersOfScopeAsAt` | Organisation | — | refuse report | — | same τ | — | [PRO] reuse of K-4 |
| 11 | Governance → Finance | finance act competence; fee schedule decision | AuthorityCheck; decision ref | Governance | finance act kinds | waits | — | at the act | yes | [PRO] |
| 12 | Deliberation → Communication | notify readers of a post | `NotificationRequest` port | Communication | — | post unaffected; request retried | outbox, dedupe by `postId` | post τ | delivery records | [PRO]; D-158 row exists |
| 13 | Communication → presentation | newsletters, notifications | read contracts | Communication | reader | — | — | — | — | [PRO] |
| 14 | Membership / Organisation → process manager | admission journey | `AdmissionRecorded`, `place-member` outcome | Membership (PM) | per act | `PendingPlacement` | key = applicationId | admission effective date | yes | [PRO] (A-3) |
| 15 | all → Audit | accountability | audit records | Audit capability | — | — | — | — | — | [RAT] BR-5 |

---

## 20. Process managers and lifecycle coordination

### 20.1 Admission process manager [PRO]
- **State:** `applicationId`, `personRef`, `selectedUnit`, `admitOutcome`, `placeOutcome`, `cardState`, attempts, last error.
- **Owner [OPEN A-3]:** S5 places it in Membership. That gives Membership a **command dependency on Organisation** (not a read, so D-210 §4 is not broken literally, but D-207 said "no new Membership → Organisation contract"). Alternatives: (a) Membership application layer owns it with a published `PlaceMember` command port of Organisation; (b) Organisation reacts to C1 coverage plus an `AdmissionPlacementRequested` record. **Recommendation: (a)**, because the journey is Membership's and Organisation keeps the decision; it needs a Principal decision because it adds a contract.
- **Never** writes Organisation's tables.

### 20.2 Transfer process
Inside Organisation (request → competence → decision → scheduled → executed). No process manager across contexts; Deliberation and Communication see the change through K-4.

### 20.3 Scheduled executions
Scheduled resignation (D-204), held Governance parts (D-246), scheduled transfers [PRO] all need the **Organisation calendar (D-239)**, S4.

---

## 21. Failure handling, retries and idempotency

| Situation | Behaviour |
|---|---|
| AuthorityCheck `Undetermined` | the act waits; status visible; **never auto-approved** (D-167) |
| C2 refuses (`BOUNDARY_NOT_CLOSED`) | dependent read/act refused; **never "not a member"** |
| Admission recorded, placement fails | member in root unit (D-114); `PendingPlacement`; PM retries with key `applicationId`; administrators see the queue |
| Duplicate submission / double click | application command idempotency key; one application per person per organisation open at a time [PRO] |
| Notification request delivered twice | dedupe by `postId`; per-channel key `postId + personRef + channel` |
| E-mail provider down | retry with backoff; in-app record already exists |
| Payment recorded twice | rejected by external reference uniqueness per organisation |
| Concurrent transfer requests | one open request per member [PRO] |
| Committee dissolved during an application step | the step's AuthorityCheck at the next act answers with the then competent body; version unchanged (§10.2) |

---

## 22. Audit and effective-date rules

- **Two dates everywhere:** `decidedAt` and `effectiveFrom`; plus `recordedAt` from the owning DB's clock (D-209).
- **Membership ledger:** nothing future-dated except D-205/D-270's two cases.
- **Organisation placement:** future effect handled as a held/scheduled request until O-1 is decided.
- **Finance:** payments dated when received (value date) and recorded; closed periods take adjustments only.
- **Audit:** every authority answer records six fields plus basis (D-202); audit is a capability fed by the contexts, the only event consumer (BR-5).
- **History append-only;** correction by new facts.

---

## 23. Technical architecture direction

- **Modular monolith**, contexts under `app/Contexts/<Context>`, hexagonal layering per the repository rules (domain pure PHP; application with ports and DTOs; infrastructure with Eloquent). No microservices.
- **Per-organisation DB** for all business data (D-164), including Finance and notifications.
- **Outbox → inbox** for every cross-context message (as D-257); idempotent consumers.
- **Frontend:** Vue 3, TypeScript, Tailwind 4, Inertia 2; one portal layout; page props from read contracts only; refusal codes translated in en/de/np; no `fetch` on Inertia pages; no screen before its contract (P-14).
- **Push notifications:** Web Push via a service worker is a new infrastructure piece (generic, bought or library); mobile push follows the mobile investigation.

---

## 24. Open business decisions

| # | Question | Source |
|---|---|---|
| B-1 | May an application be returned for completion, amended, or withdrawn after submission? | S5 §15 (1) |
| B-2 | May an organisation's rules mark verification or recommendation "not required"? (D-1a vs MBR-041) | risk R-6 |
| B-3 | Can a person apply without a PublicDigit account (paper / assisted applications)? | D-113 |
| B-4 | Which unit levels may an applicant select (any leaf, any unit)? What if the wanted unit does not exist? | S1 open Q6 |
| B-5 | Which directory fields are visible to ordinary members; is directory listing opt-in per member? | MBR-063, [LQ] |
| B-6 | Ward member sees only own ward in the directory but all ancestors' forums: intended? | §11.5 |
| B-7 | External card verification: needed? what may it reveal? | S5 §15 (7) |
| N-1 | Do non-members who read a forum (lapsed, suspended, workers, guests) receive notifications? | §15.2 |
| N-2 | ME-002 default for **e-mail and push**: every message, digest, or opt-in? | C-3 |
| F-1 | Central fees with authorised unit-level variations? | S8 |
| F-2 | Which body adopts fee schedules; can fees differ by category or level? | S11 §13 |
| F-3 | Does an obligation belong to the person only, or also to a unit treasury? | §13.3 |
| F-4 | Periods, due dates, grace periods, arrears consequences (D-132 A or B per organisation)? | S11 §13 |
| F-5 | Waivers, exemptions, refunds: rules and approvers? | S11 §13 |
| F-6 | Payment methods: record-only (offline cash/bank) first, or online gateway? | S11 §13 |
| F-7 | Mandatory reports and exports; receipt legal content (Nepal, Germany)? | [LQ] |
| X-3 | Who owns "Events & Calendar" (organ sittings are Governance; other events?) | §5 |

## 25. Open architectural decisions

| # | Decision needed | Options (recommendation first) |
|---|---|---|
| A-1 | Ownership of the application procedure | **split (Membership structure, Governance competence)** · all in Membership (S5) |
| A-2 | Acting responsibility | **Governance record created by an adopted rule or a designation** · platform default (conflicts with D-167) |
| A-3 | Owner of the admission process manager | **Membership application layer + Organisation `PlaceMember` port** · Organisation reacts to a request record |
| A-4 | Placement-change request owner | **Organisation** (S4, S5) · Membership (S1 MBR-021) |
| A-5 | Notification ownership and default | **Communication, explicit request port; in-app default-on, e-mail/push per legal basis** · new Notification context · e-mail default-on (amend D-158) |
| A-6 | Finance relationship to Membership | **no UI dependency; evidence port only after the D-132 ARB act** · Membership displays via proxy (S11 §9 row) |
| A-7 | Finance place in the working order | after S6 (Newsletter) · in parallel with S4 · before Forum — **Principal's call; no recommendation without capacity data** |
| A-8 | Future-dated placements in Organisation (O-1) | **held request executed on the date (as D-246)** · future-dated period |
| A-9 | Recording the 2026-11-17 [AGR] rules in the decision record | **enter each as a D-number with its reconciliation** · keep in the brainstorming log only |

---

## 26. Risks and contradictions

### 26.1 Contradictions with ratified decisions (none silently resolved)

| # | [AGR]/[PRO] statement (source) | [RAT] decision | Conflict | Recommended resolution |
|---|---|---|---|---|
| **C-1** | MBR-013, MBR-047 … MBR-049 (S1 §5, S3 §17): next higher committee assumes responsibility / recommends by default | **D-167** (amending D-145): never by default; acts wait | direct | §12.3: only by adopted rule or designation; platform offers it as a template clause. **Principal must either accept this reading or amend D-167 by an ARB act.** |
| **C-2** | MBR-044 (S3 §16): automatic placement; no separate placement approval | **D-172, D-154 (2), D-114** | partial | §10.4: valid where the admitting body's designation includes placement; else root unit + pending placement |
| **C-3** | ME-002 (S7): every message notifies, default | **D-158** design row: "members who opted in"; D-151 [LQ] | direct for e-mail/push | §15.1: in-app default-on; e-mail/push per legal basis; or amend D-158 |
| **C-4** | S11 §9 rows "Organisation → Membership: current placement", "Membership → Forum: eligibility" | **D-210 §4** direction rules | direct | rows removed / rerouted through K-4 (§19 rows 3, 7) |
| **C-5** | S11 §3: "Audit" as a bounded context; "Forum", "Newsletter/Publications" names | D-173 / BDR-09; Deliberation, Communication | naming / classification | ratified names kept; aliases in §7 |
| **C-6** | S10/S11: Finance scope "now agreed"; Finance Phase 1 implemented | D-173 table (Finance: payments, settlement [DEF]); D-163 (payment outside PublicDigit in release 1); D-266 order has no Finance | scope change not recorded | A-9: record a decision widening Finance; A-7 order |
| **C-7** | S11 §1: "geography-based organisational governance platform" | D-80, D-147; D-100; MEMORY positioning | wording | use D-100 wording |

### 26.2 Risks

| # | Risk | Impact | Mitigation |
|---|---|---|---|
| R-1 | Unrecorded [AGR] rules diverge between Session A and Session B | two interpretations | A-9 |
| R-2 | Acting responsibility implemented as a hierarchy shortcut | invented authority, unlawful admissions | C-1 decided first; tests for `Undetermined` |
| R-3 | Directory, applications, payments expose political-opinion data | GDPR Art. 9 breach | [LQ] before build; opt-in directory |
| R-4 | Notification volume (every message × every ancestor forum) | spam, provider cost, opt-out of all | per-forum/channel preferences; digest |
| R-5 | Finance built before its decisions (F-1 … F-6) | rework of the ledger model | Phase 1 tactical design after answers |
| R-6 | Fixed essential sequence vs organisation's own rules (D-1a) | platform overrides a constitution | B-2 |
| R-7 | Legacy fee and application code reused as if current | second model | X-8; freeze as reference (as D-144 did for committees) |
| R-8 | BR-5 scope (Round 35C, voting-era) unclear for new contexts; C1 already is an event stream | inconsistent integration styles | Principal clarification: "explicit request ports and published-language contracts allowed; no derived-state subscription" |
| R-9 | Push notifications need new infrastructure and consent | delay | in-app and e-mail first |

---

## 27. Recommended implementation dependencies

**Unchanged:** D-266 order **S2 Membership → S3 Governance (S3-1 parallel, D-269) → S4 Organisation → S5 Forum → S6 Newsletter**; Reference Geography production readiness in parallel (D-267); P-14 for every screen. Nothing below authorises a slice.

```mermaid
flowchart LR
  S2[S2 Membership ledger RAT] --> S3[S3 Governance + act kinds PRO]
  S3 --> S4[S4 Organisation: placement, history, transfer request, calendar D-239]
  S2 --> APP[Membership applications + procedure versions PRO]
  S3 --> APP
  APP --> PM[Admission process manager]
  S4 --> PM
  S4 --> S5[S5 Forum - Deliberation]
  S3 --> S5
  S5 --> NOTIF[Notification port + in-app]
  S4 --> S6[S6 Newsletter - Communication]
  NOTIF --> S6
  S4 --> FIN1[Finance phase 1 - after C-6, F-1..F-6]
  S3 --> FIN1
  GEO[Reference Geography P-1..P-5] -.-> LATER[Geography for placement - later release, D-147]
  S4 --> LATER
```

**How the four focus areas are implemented correctly (direction only):**

| Area | Correct approach | First thing that must exist |
|---|---|---|
| **Membership context** | finish S2 (ledger); then applications and procedure versions as a separate Membership aggregate outside `Member` (D-2); every step via AuthorityCheck; admission + placement as two acts | Principal answers to C-1, C-2, A-1, A-3, B-1, B-2 |
| **Membership forum (Deliberation)** | forums per unit; read via K-4; post via K-7 + D-150; moderation acts; notification request port | S4 K-4 implementation; U-5 contract; C-3 / N-1 / N-2 |
| **Newsletter (Communication)** | series with designated editors (D-58), audience snapshot via K-4 at one τ, D-213 capacities, per-series opt-out, mail ACL; notifications reuse delivery records | S4 K-4; [LQ] D-151; audience-by-capacity query (D-213) |
| **Geographic context** | Reference Geography stays shared reference data: finish P-1 … P-5 only; **no** placement from addresses; Organisation units stay the organisation's own | P-1 … P-3 Principal decisions; P-5 waits for a later release |

---

## 28. Principal DDD review checklist

- [ ] Are the [RAT] decisions in §4 quoted correctly (especially D-114, D-149, D-167, D-172, D-196, D-210)?
- [ ] C-1: accept "acting responsibility only by adopted rule or designation", or amend D-167?
- [ ] C-2: accept "automatic placement where the admitting designation includes placement; else root unit"?
- [ ] C-3 / N-2: notification defaults per channel; amend D-158 or not?
- [ ] C-4: removal of the Organisation → Membership and Membership → Forum rows accepted?
- [ ] C-6 / A-7 / A-9: record the Finance scope; place Finance in the working order?
- [ ] A-1: procedure structure in Membership, step competence in Governance?
- [ ] A-3: owner of the admission process manager; is a `PlaceMember` port acceptable after D-207?
- [ ] A-5: notifications inside Communication rather than a new context?
- [ ] A-6: no Finance → Membership dependency except D-132 evidence?
- [ ] Are aggregate proposals (`ApplicationProcedure`, `PlacementChangeRequest`, `ActingResponsibility`, Finance phase 1) small enough and correctly bounded?
- [ ] Are [LQ] items (Art. 9 data, notification basis, receipts) assigned to counsel before build?
- [ ] Is anything here presented as ratified that is not?
- [ ] Does any diagram contradict the text?

**Final status: DRAFT — NOT RATIFIED. No implementation authorised.**
