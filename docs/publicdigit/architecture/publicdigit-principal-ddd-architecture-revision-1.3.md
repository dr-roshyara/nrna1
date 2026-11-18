# PublicDigit: Principal DDD Architecture, Revision 1.3

| | |
|---|---|
| **Status** | **WORKING REFERENCE, NOT RATIFIED (D-290, G1-5 Option A, 2026-11-18).** Each business rule enters the architecture only by its own Principal decision; nothing is implemented because it appears here. Revision 1.3 is a **narrow correction pass** on Revision 1.2.1, following the Principal DDD architecture review of 2026-11-18 (CH-26 … CH-36, §0.2b). It decides nothing; every recommendation is labelled. |
| **Supersedes** | nothing. **Revision 1** (`f22b7f16…`), **1.1** (`26d0d4ab…`), **1.2** (`595481c0…`) and **1.2.1** (`d4d56d28…`) are preserved unchanged. Where this text differs, this text is the current working reference. |
| **1.3 changes** | CH-26 … CH-37 (§0.2b; CH-37 records D-291). Correction report `reviews/2026-11-18-publicdigit-principal-ddd-architecture-revision-1.3-correction-report.md` |
| **1.2.1 changes** | CH-22 … CH-25 (§0.2a). Correction report `reviews/2026-11-17-publicdigit-principal-ddd-architecture-revision-1.2.1-correction-report.md` |
| **Date / author** | 1.3: 2026-11-18 · Session A (Claude). 1.2.1 and earlier: 2026-11-17 · Session B (Claude), Senior DDD Architect. **Not an independent review.** |
| **Reports** | Rev 1.1 correction report `reviews/2026-11-17-publicdigit-principal-ddd-architecture-revision-1.1-correction-report.md`; **Rev 1.2 verification report `reviews/2026-11-17-publicdigit-principal-ddd-architecture-revision-1.2-verification-report.md`** |
| **Primary record** | `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md` (D-1 … D-291; Revision 1.2.1 read D-1 … D-275 in full on 2026-11-17; D-276 … D-291 added in Revision 1.3) |
| **Ratified strategic model** | `docs/publicdigit/architecture/publicdigit-strategic-ddd-baseline.md` v1.1 rev 4, **ratified by D-214** (Revision 1 wrongly cited `…-baseline-rev3.md`) |
| **Implementation authorisation** | **None.** No story, slice, route, schema, test or screen is authorised. |

**Precedence:**
1. applicable law;
2. the organisation's own rules;
3. the decision record;
4. the ratified strategic baseline (D-214) and accepted tactical designs (D-156, D-157, D-158, D-208, D-210, D-215, D-216, D-226);
5. the Product Principles (D-218);
6. this document and the brainstorming sources.

**Two different hierarchies (CH-27, Revision 1.3):**
- **Obligations (items 1–2):** applicable law and the organisation's valid rules **bind the organisation**. No PublicDigit design source overrides them (D-218 (3)). Where a design source appears to conflict with them, the conflict is raised to the Principal, and to counsel for law; it is never resolved by the software.
- **PublicDigit design authority (items 3–6):** among PublicDigit's own sources, **the decision record wins wherever they differ**, then the ratified baseline and accepted tactical designs, then the Product Principles, then this document.

*(Revision 1.2.1 said "The decision record wins wherever any of them differ". Read literally, that put the record above law and the organisation's rules, contradicting the list.)*

**Labels:**

| Label | Meaning |
|---|---|
| **[RAT]** | ratified or accepted in the decision record (D-number cited) |
| **[ACC-T]** | text of an accepted tactical design (document and section cited) |
| **[AGR]** | business direction agreed by the Principal in the 2026-11-17 brainstorming; **not entered in the decision record; not ratified architecture** |
| **[PRO]** | proposal (brainstorming or this document); not approved |
| **[OPEN]** | unanswered; no answer invented |
| **[CONFLICT]** | an [AGR]/[PRO] statement contradicting [RAT]; left for the Principal |
| **[LQ]** | for qualified legal counsel; **no legal conclusion is drawn here** |
| **[EXISTS]** | found in the repository; **the verification level is always stated**: presence · wiring (registration or call site seen) · behaviour (run) · test (a passing test seen) · accepted contract · **not located** (by the named search; never proof of absence) |

> ### ⛔ How to read this document (for developers and AI agents)
> **Only [RAT] and [ACC-T] items describe approved architecture, and even they authorise no implementation** (D-266: "authorises no slice"; D-210 (6): "implementation needs an EP-01-approved plan").
> **Every [PRO], [AGR], [OPEN] and [CONFLICT] item is NOT an implementation instruction.** Building any of them needs: a Principal decision recorded in the decision record → an accepted tactical design → an EP-01-approved plan.
> The proposals of this document are listed in one place, §0.1, so none can be mistaken for an instruction.

### 0.1 Register of proposals: NOT APPROVED, DO NOT IMPLEMENT

| # | Proposal | Section | Decision that would approve it |
|---|---|---|---|
| AP-01 | application procedure versions owned by Membership; step competence in Governance | §10.2 | A-1 |
| AP-02 | application states (Draft, Submitted, ReturnedForCompletion …) | §10.1 | B-1, A-1 |
| AP-03 | `ActingResponsibility` record in Governance | §12.3 | A-2, A-2b |
| AP-04 | placement-change request owned by Organisation; its lifecycle | §11.4 | A-4, A-8 |
| AP-05 | new AuthorityCheck act kinds (applications, transfers, directory, finance) | §12.2 | per kind |
| AP-06 | member directory view and its fields | §11.5 | B-5, B-6, L-1 |
| AP-07 | notification records, per-forum/per-channel preferences, the request port shape | §15 | N-1, N-2, A-5 |
| AP-08 | Finance phase-1 concepts (obligation, allocation, receipt …) and payment idempotency options | §13.2 | A-7, A-9, D-132 act, F-questions |
| AP-09 | member navigation (8 pages) and administrator experiences | §16, §17 | per contract (Principal decision P-14) |
| AP-10 | per-operation access concerns table | §18.1 | tactical designs |
| AP-11 | card record and external verification | §10.5 | B-7 |

**Identifier families (do not confuse):**
- **`AP-01 … AP-11`:** this document's proposals (above).
- **`P-1 … P-5`:** **D-267's** Reference Geography production prerequisites, always written "D-267 P-n" in this document. They are used exactly as in D-267 and `reviews/2026-11-16-reference-geography-production-readiness.md`.
- **`P-14`:** the Principal's 2026-11-16 decision "no new feature screens before backend contracts exist", written "Principal decision P-14".

---

## 0.2 What changed from Revision 1.1 (evidence pass, WP-1 … WP-7)

| # | Change | Evidence |
|---|---|---|
| CH-14 | **§20 rewritten as a requirement-by-requirement mapping of D-172 ↔ D-157 note 3 ↔ D-210 §6 ↔ code.** "One request" = **one AuthorityCheck request carrying two act kinds with one outcome each**, not one indivisible decision. Gaps listed (message schema, requested-unit retention, no implementation) | Governance thin slice "Correction note 3" and "Note (D-172)"; M-TDD-01 §4, §6, MI-12; author review D-8 / F-11; `MembershipAct.php:14` |
| CH-15 | **Notification routing is accepted, not open:** D-158 §4 routes forum notifications **Deliberation → Communication**. A-5 narrowed to the shape of records and preferences | D-158 design :135; Deliberation brief 2026-11-13 :42, :52, :87 |
| CH-16 | **Legacy code is wired, not only present:** legacy application use cases are imported by `MembershipApplicationController`, legacy fee use cases (`RecordFeePayment`, `WaiveFee`) by `MemberController`; `EventServiceProvider` registers `FeePaid` listeners; `residence_geo_unit_id` is read by models and `SessionMemberGeoPathProvider` | grep of `app/Http`, `app/Providers`, `app/` (wiring level; behaviour not run) |
| CH-17 | **S3-1 status restated as "not located"** by path history and by symbol search | `git log -- app/Contexts/Governance` since 2026-11-12: none; no `OfficeCoverageAsAt`, tenure or AuthorityCheck service class in `app/` |
| CH-18 | **Fingerprint findings classified by content comparison** (§26 R-9): three are append-only or decision-ordered changes; one (D-158) cannot be reconstructed from Git | `git log`/`git diff` per file; acceptance act 2026-11-10 §4 |
| CH-19 | **Google sign-in finding sharpened:** commit `955380667` deletes three controllers and empties the Google routes file (diff seen); behaviour and tests not run | `git show --stat 955380667` |
| CH-20 | **"How to read" banner and the proposal register (§0.1)** | GPT-6 review E |
| CH-21 | Diagrams 2, 9 and 10 relabelled for CH-15; all 11 diagrams re-parsed | Mermaid 11.4.1 |

## 0.2b What changed from Revision 1.2.1 (correction pass, 2026-11-18)

Source: the Principal DDD architecture review of Revision 1.2.1 (2026-11-18), its findings 1–10 and document problems A–B. Detail, with what was NOT changed and why: the 1.3 correction report.

| CH | Section | Change |
|---|---|---|
| CH-26 | header | status = working reference (D-290); 1.2.1 preserved; author and record range |
| CH-27 | precedence | law and the organisation's rules (obligations) separated from PublicDigit design authority (review problem A) |
| CH-28 | §1, §26.1 | four open contradictions, three settled (review problem B) |
| CH-29 | §10.1 | three classes of application step; only acts needing competence wait (finding 3) |
| CH-30 | §10.2 | application record / procedure / step authority, with their statuses (finding 7) |
| CH-31 | §10.5 | ended membership ends member-capacity access only (finding 1) |
| CH-32 | §18.1 | standing, belonging and authority as three questions; delivery through K-4 per D-210 §4 (finding 2, adjusted) |
| CH-33 | §27.4 | status as of 2026-11-18 (D-276 … D-290) |
| CH-34 | §25 X-8 | a transition decision with an inventory first (finding 5) |
| CH-35 | §25 Q-BR5 | interim reading, proposed (finding 9) |
| CH-36 | §18.4 | legal answers are per-capability prerequisites (finding 10) |
| CH-37 | §1, §3.2, §10.3, §12.3, §25, §26, §27, §28 | **D-291 recorded (2026-11-18):** C-1 resolved, A-2 decided; A-2b and the Governance model stay open or [PRO] |

## 0.2a What changed from Revision 1.2 (precision corrections)

| # | Change | Where |
|---|---|---|
| CH-22 | **Proposal identifiers renamed `P-1 … P-11` → `AP-01 … AP-11`.** D-267's `P-1 … P-5` kept exactly and written "D-267 P-n"; the Principal's decision written "Principal decision P-14"; an identifier-families note added | §0.1, §2, §4.2, §13.4, §16, §23, §27.1 (diagram 11), §27.2, §27.3 |
| CH-23 | **"One AuthorityCheck call" replaced by "one logical authority request … two act kinds … a separate outcome for each"**; invocation and transport left to the tactical contract; evidence noted (no accepted text fixes the count; the existing consumer port carries one act per request object) | §20.0.1 row "separate outcomes"; diagram 4 label; §28 checklist. CH-14 below is kept as history; its "one AuthorityCheck request" wording is superseded by CH-23 |
| CH-24 | **Terminology:** quotations keep "top unit"; explanatory text uses D-114's "root unit" | §20.0 note |
| CH-25 | **Development status and D-267 prerequisite table** (verified: none complete) | §27.4 |

## 0.3 What changed from Revision 1

| # | Change | Why (finding) |
|---|---|---|
| CH-01 | **Ratified sources corrected:** the D-214 baseline file replaces rev3; **D-214 … D-245 now read** (Revision 1 missed them) | user request "check what is already defined"; F-10 |
| CH-02 | **Existing-repository inventory added** (§4) | user request |
| CH-03 | **Subdomain classification aligned with D-217 / D-220** (financial transparency and dues-and-standing are *core capabilities*; Finance ledger supporting; payment processing generic) | CH-01 |
| CH-04 | **Acting responsibility:** D-167 quoted exactly; model kept as [PRO]; conditions, tactical gaps and needed decisions listed (§12.3) | Finding 1 |
| CH-05 | **Notifications:** channel-by-channel options A/B/C; recipients left open; the Revision 1 recommendation demoted to one option (§15) | Finding 2 |
| CH-06 | **Finance split into strategic scope / tactical design / release authorisation;** D-220 fee-rule ownership applied; Finance removed from the implementation sequence diagram (§13, §27) | Finding 3 |
| CH-07 | **Admission → placement: Revision 1's process manager and `PlaceMember` command withdrawn.** The mechanism is already in the accepted M-TDD-01 text (D-210, §6). Options A/B/C compared (§20) | Finding 4 |
| CH-08 | **BR-5 described from its source** (Round 35C, self-scoped; ID collision); integration styles distinguished (§9.2) | Finding 5 |
| CH-09 | **Universal rules removed:** "every cross-context message uses outbox/inbox", the single access-evaluation order, payment idempotency by external reference; legal statements scoped (§18, §21, §23) | Finding 6 |
| CH-10 | **Dependency model corrected:** D-266 shown alone as the sequence; Finance a separate unscheduled workstream; architecture dependency ≠ authorisation (§27) | Finding 7 |
| CH-11 | **U-5 is closed** (D-216 T-1 `OfficeCoverageAsAt`); Revision 1 listed it as open | CH-01 |
| CH-12 | **Diagram 3 fixed** (it failed to parse in Revision 1); all diagrams parsed with Mermaid 11.4.1 | Finding F-5 |
| CH-13 | **Google sign-in status verified by presence** (§18.3) | check 13 |

---

## 1. Executive summary

**What PublicDigit is:** a digitalisation platform for self-governing, membership-based organisations (political parties, associations, unions, federations; **D-100**), with online voting as one option. The brainstorming phrase "geography-based governance platform" is not used (D-80, D-147).

**Most of the architecture is already decided** (D-173, D-214) and partly built. Revision 1.1:
- keeps the ratified contexts, names and direction rules;
- **adds only what has no owner yet:** the application procedure before `Admit`, the placement-change request, a member notification capability, the member directory and the member financial experience;
- **reuses what exists instead of proposing duplicates.** The admission → placement mechanism (D-210 §6), the moderator-coverage contract (D-216 T-1), the capacity queries (D-215 T-2), the contact rule (D-216 T-4) and the fee-rule ownership (D-220) are all already accepted.

**Seven contradictions were found (§26.1). C-1 is resolved by D-291 (2026-11-18); three stay open for the Principal: C-2, C-3, C-6.** Three are settled in the text and are traceability only: C-4 (rows not adopted), C-5 (the ratified names are used), C-7 (the ratified wording is used). *(CH-28: Revision 1.2.1 said all seven stay open.)*

The most important:
- **C-1:** automatic higher-committee responsibility vs **D-167**: **resolved by D-291.** D-167 stands; a higher committee acts only by an adopted rule or a designation.
- **C-3:** notification defaults vs the accepted D-158 row "members who opted in".
- **C-6:** the agreed Finance scope vs **D-163, D-146 and D-266**.

**Nothing here changes the working order D-266 / D-269.** Finance and its member screens cannot be implemented until Finance contracts exist and a release decision authorises them.

---

## 2. Scope and objectives

**In scope:**
- **Contexts:** Identity, Platform, Organisation, Membership, Governance, Deliberation (forum), Communication (newsletter and notifications), Finance, Reference Geography.
- **Capabilities:** Audit.
- **Experiences:** member, committee, administrator and finance.

**Out of scope:** Election, Voting, Contestation, Adjudication (deferred); the legacy membership store (D-160).

**Objectives:**
1. One owner per fact (D-173).
2. Authority only from the organisation's acts (D-1a, D-167).
3. History append-only.
4. One user experience over separate contexts, with no screen before its contract (Principal decision P-14).
5. The smallest complete model.

---

## 3. Source documents and traceability

### 3.1 Brainstorming sources

Read in full; unchanged in this assignment.

| # | File (`docs/publicdigit/architecture/brainstorming/`) | Status of statements |
|---|---|---|
| S0 | `20261103_0700_basic_architecture_platform_structure.md` | recommendations (B1 routing approved earlier) |
| S1 | `20261117_0241_membership_organisation_decision_log_part1.md` | [AGR] MBR-001 … 040 |
| S2 | `20261117_0915_configurable_membership_workflow.md` | agreed recommendation |
| S3 | `20261117_0954_membership_organisation_decision_log_part2.md` | [AGR] MBR-041 … 064 |
| S4 | `20261117_0957_independent_review_decision_log_parts1_2.md` | review |
| S5 | `20261117_1003_principal_ddd_target_architecture_review.md` | [PRO] |
| S6 | `20261117_1007_member_experience_design.md` | [PRO] |
| S7 | `20261117_1007_decisions_me001_me002_forum_visibility_notifications.md` | [AGR] ME-001, ME-002 |
| S8 | `20261117_1010_membership_fees_financial_overview.md` | [AGR] |
| S9 | `20261117_1026_finance_bounded_context_proposal.md` | [PRO] |
| S10 | `20261117_1027_recommendation_complete_baseline_before_implementation.md` | recommendation |
| S11 | `20261117_1028_principal_ddd_architecture_business_rules_baseline_rev1.md` | draft; records Finance scope as agreed |

### 3.2 Traceability

| ID | Source | Statement (short) | Status | Here |
|---|---|---|---|---|
| T-01 | S1 MBR-001 … 003 | public application, draft, tracking | [AGR] | §10.1 |
| T-02 | S3 MBR-041; S4 F2 | fixed essential sequence; draft pre-submission | [AGR] | §10.1; B-2 |
| T-03 | S1 MBR-010 … 012; S2 | Central Committee extends the workflow; versioned | [AGR] | §10.2 |
| T-04 | S3 MBR-050, 051 | in-flight applications keep their version | [AGR] | §10.2 |
| T-05 | S4 F5 | authority substitution ≠ migration | review | §10.2 |
| T-06 | S1 MBR-013, 014 | lowest available committee recommends | [AGR] | **C-1 → D-291**: not a platform default; only by rule or designation |
| T-07 | S3 MBR-046 | unit without committee | [AGR], consistent with D-114, D-150 | §11.1 |
| T-08 | S3 MBR-047 … 049 | higher committee assumes responsibility | [AGR] | **C-1 → D-291** (read under D-167), §12.3 |
| T-09 | S3 MBR-043, 044 | selected unit; automatic placement | [AGR] | **C-2**, §10.4 |
| T-10 | S1 MBR-021 … 024; S3 MBR-045 | placement change by request | [AGR] | §11.4 |
| T-11 | S3 MBR-052 … 054 | placement history | [AGR] | §11.3 |
| T-12 | S3 MBR-055 … 057 | former members | [AGR] | §10.7 |
| T-13 | S3 MBR-058 … 060; S7 ME-001 | forum follows placement; own unit + ancestors | [AGR] = D-56, D-152 | §14 |
| T-14 | S1 MBR-029 … 032 | unit forums; forum ≠ decision | [AGR] = D-152, D-51 | §14 |
| T-15 | S3 MBR-061 … 064; S4 F4 | ordinary member directory | [AGR] | §11.5 |
| T-16 | S1 MBR-038 … 040 | card is evidence | [AGR] | §10.6 |
| T-17 | S7 ME-002 | every new message, every accessible forum | [AGR] | §15, **C-3** |
| T-18 | S6 §9 | explicit notification port; BR-5 | [PRO] | §15.4 |
| T-19 | S6 §2 | eight member pages | [PRO] | §16 |
| T-20 | S8 | member fee view; scoped financial overview | [AGR] | §16, §17 |
| T-21 | S8 §3; S9 | Finance owns financial truth | [AGR]; = D-220 | §13 |
| T-22 | S10; S11 §7.3 | Finance whole domain, 4 phases | [AGR], not recorded | §13.1, **C-6** |
| T-23 | S5 §8 | admission process manager | [PRO]; **superseded by the accepted D-210 §6 mechanism** | §20 |
| T-25 | S0 B1 | working-organisation routing | approved earlier | §18 |

---

## 4. What already exists in the repository

**[EXISTS]** re-checked on 2026-11-17 at `17d788796` by listing, content search, path history and diffs. **No code was run and no test was executed in this pass;** every row states its verification level.

### 4.1 Accepted designs that already answer questions of the brainstorming

| Topic | Accepted text | What it already settles |
|---|---|---|
| strategic model | baseline v1.1 rev 4, **D-214** | contexts, ownership, direction rules, release 1 |
| admission → placement | **M-TDD-01 rev 4 §6, D-210** | "Governance answers `admit-member` + `place-member(unit)` in one request. Membership records `Admit` and emits C1. **Organisation records the belonging from the admission act … via Membership's outbox → Organisation's inbox, idempotent on the admission fact id** … **Until applied, the root-unit default holds**" (label [TD] in that text; proof MI-12) |
| forum open / read-only | **D-216 T-1** `OfficeCoverageAsAt(moderator, forum)` | closes the baseline's U-5 |
| non-member capacities | **D-215 T-2** `CapacityBelongingAsAt`, `CapacityBelongingOfPersonAsAt` | worker/guest audiences; never consults Membership |
| newsletter contacts | **D-216 T-4** | contact from the person profile at delivery; never the login address |
| forum and newsletter release-1 design | **D-158** (incl. §4 row "Forum notifications · Deliberation → Communication · Members who opted in") | §14, §15; **forum notifications are routed Deliberation → Communication** (reaffirmed by the 2026-11-13 Deliberation brief, which withdrew a contrary suggestion) |
| one request, two outcomes | **Governance thin slice (D-157), "Correction note 3" and "Note (D-172)"** | "An admission naming a unit is **one request with two act kinds**, `admit` and `place-member(unit)`, **and an outcome for each**"; placed "only if `place-member` is Authorised" |
| fee rules vs payments | **D-220 (1)** | Governance owns fee rules; Finance owns obligations and payments |
| meaning of "Standing" | **D-236** | ratified `Standing` = dues standing, unused in release 1; membership standing = `inForce` / `suspended` (C1/C2) |
| subdomains | **D-217, D-220** | financial transparency, dues and standing: core capabilities |
| product principles | **D-218** (principles 0 – 9) | design tests, incl. principle 5 "Money is accountable to the members" |
| Organisation calendar | **D-239** | Organisation owns it; S4 |
| Void report notice | **PBDIGIT-357** (open), from D-243 | a first non-forum notification need |
| forum widening | **PBDIGIT-347** (open; Q-D1 … Q-D5 unanswered) | hybrid forum, topics, feed, **following**, configurable visibility |

### 4.2 Code

| Area | Finding | Verification level | Meaning |
|---|---|---|---|
| Membership ledger (new model) | `app/Contexts/Membership/{Domain,Application}/Organisational/`: Admit … Annul, scheduled resignation, `AuthorityCheckPort`, `OrganisationCalendar` port, C1/C2 published language, Governance push; **C1 outbox** `Infrastructure/Organisational/MembershipCoverageResolvedOutbox.php` | presence; acceptance of slice 1 recorded (D-219), S2 per D-236 | the target model |
| admission → placement in code | `Ports/MembershipAct.php:14`: "Admission's `place-member(unit)` belongs to Organisation's slice (D-210 note 3)"; Membership's act list has `admit-member` only; **no admission-act message to Organisation, no Organisation inbox, no MI-12 test located** | presence; **not located** (content search of `app/`, `tests/`) | accepted design, **not implemented** (S4) |
| Membership applications | **legacy** `Domain/Application/*`, `Domain/Membership/MembershipApplication.php`, use cases `Submit/Approve/Reject(Membership)Application`; **imported by `app/Http/Controllers/Membership/MembershipApplicationController.php:21-26`** | **wiring** (imports seen); behaviour not run | legacy model **in use by routes**; not the new-model application; **X-8** |
| Membership fees | **legacy** `Membership/{Domain,Application}/Fee/`; use cases `RecordFeePayment`, `WaiveFee` **imported by `app/Http/Controllers/MemberController.php:13-23`**; `FeePaid` event with `MemberFeeStateListener` registered | **wiring** (imports; `EventServiceProvider.php:16, :87`); behaviour not run | legacy; Membership holding fees contradicts D-220 if extended |
| Finance | `Finance/Events/FeePaidProjection.php` → `Listeners/Finance/CreateIncomeFromFeePaidProjection.php`; also `MembershipFeePaid` → `CreateIncomeForMembershipFee` | **wiring** (`EventServiceProvider.php:50-60, :84`) | **legacy event subscribers maintaining derived income state**; predate D-132/D-220; X-8 |
| Governance S3-1 | legacy projection-based `app/Contexts/Governance` and `app/Contexts/Committee`; **no commit under `app/Contexts/Governance` since 2026-11-12; no `OfficeCoverageAsAt`, tenure or AuthorityCheck service class in `app/`** | **not located** by path history and symbol search (other branches not searched beyond local refs) | S3-1 authorised (D-269); **absence not proven** |
| Organisation (new model) | no `app/Contexts/Organisation`; only legacy `app/Http/Controllers/Organisation(s)` | not located | S4 not started (D-266) |
| Deliberation | no forum classes in `app/` | not located | S5 |
| Communication | **legacy** `OrganisationNewsletterController`, `SendNewsletterBatchJob`, `NewsletterRecipient`, routes `organisations.php:165-178`, unsubscribe `web.php:113` | **wiring** (routes) | legacy newsletter **live in routes**; no new-model context |
| Notifications | Laravel notification classes for elections/verification; no `notifications` table migration; no push package | presence; not located | nothing reusable for member notifications |
| Outbox / inbox | `app/Contexts/{Shared,Platform,Identity,Membership}/Infrastructure/{Outbox,Inbox}` | presence | infrastructure available; use is per contract |
| Reference Geography | `app/Contexts/ReferenceGeography` (G-0 … G-8, M1, G-M2); guides `developer_guide/reference_geography/` | presence; status as reported by Session A (four-context baseline, PBDIGIT-373); tests not run here | production prerequisites D-267 P-1 … P-5, **none complete** (status §27.4) |
| legacy geography on people | `residence_geo_unit_id` on `users` and `members`; read by `Models/User.php`, `Models/Member.php`, `MemberContextModel.php`, `Query/SessionMemberGeoPathProvider.php` | **wiring** | legacy; **must never become placement** (D-79, D-80) |
| Google sign-in (PBDIGIT-340) | commit `955380667` deletes `GoogleController`, `GoogleLoginController`, `SocialController` and empties `routes/user/googleRoutes.php` | **diff seen**; behaviour and tests not run; the backlog status line ("not committed") is stale | removal is in code; **whether the security issue is fully closed is not verified** |
| developer guides | areas exist for `membership`, `newsletter`, `governance_context`, `organisations`, `reference_geography`, `finance.md`, `frontend` | presence | future guides extend these areas |
| Frontend | Geography M1/G-M2 pages; legacy membership/newsletter pages | presence | Session B lane; Principal decision P-14 |

---

## 5. Strategic DDD landscape

### 5.1 Classification

Capabilities, per **D-217 as clarified by D-220: classification only, no ownership change**.

| Class | Capabilities and the contexts that deliver them |
|---|---|
| **Core** | Governance (authority, decisions) · Voting [DEF] · Contestation, Adjudication [DEF, not yet built] · **participatory motion-making** (Deliberation before submission, Governance after, D-51) · **financial transparency** (Finance owns the facts; who may see them follows the organisation's rules; **no design exists yet**, D-220) · **dues and standing** (Governance fee rules + Finance obligations/payments + Membership's own act under D-132 A) |
| **Supporting** | Membership · Organisation · Election [DEF] · member forum (Deliberation) · newsletters (Communication) · **Finance ledger of fee obligations and payments** |
| **Generic** | Identity · Platform · Reference Geography · mail delivery · **payment processing** (collection, direct debit, receipts, reconciliation) |
| **Not contexts** | Authorization service (BDR-07) · **Audit capability** (BDR-09) · digital membership card (Membership capability) |

### 5.2 New bounded contexts?

| Candidate | Verdict |
|---|---|
| Finance | **exists** in the ratified table ([DEF], "payments, settlement"); its scope widening is [AGR], not recorded (C-6) |
| Notification | **no new context.** Forum notifications are already routed to **Communication** (D-158 §4 [ACC-T]); only the shape of records and preferences is open (A-5, §15.4) |
| Card, workflow, directory | no |
| Events & Calendar | **[OPEN] X-3**: no owner exists |

```mermaid
flowchart TB
  subgraph CoreCapabilities["Core capabilities - D-217, D-220"]
    GOV["Governance"]
    PMM["Participatory motion-making: Deliberation then Governance"]
    FT["Financial transparency: Finance facts, no design yet"]
    DS["Dues and standing: Governance rules + Finance + Membership act"]
    VOT["Voting - DEF"]
    CA["Contestation, Adjudication - DEF"]
  end
  subgraph Supporting
    MEM["Membership"]
    ORG["Organisation"]
    DEL["Deliberation - forum"]
    COM["Communication - newsletter"]
    FIN["Finance ledger - DEF"]
  end
  subgraph Generic
    IDN["Identity"]
    PLT["Platform"]
    GEO["Reference Geography"]
    PAY["Payment processing - bought"]
    MAIL["Mail delivery - bought"]
  end
  AUD["Audit capability - not a context"]
```
*Diagram 1: capability classification (D-217, D-220).*

---

## 6. Bounded-context definitions

As ratified in D-214, with **[PRO] additions marked**.

| Context | Owns | Never owns | Store |
|---|---|---|---|
| Identity | Person, Account, login, sessions, `PersonRef`, claims, bindings | membership, access, authority, organisation contact data | central |
| Platform | registry, locator, status, grants | business facts | central |
| Organisation | people records and profiles, affiliations/capacities, units, belonging/placement; **[PRO] placement-change requests, placement history view** | membership truth, authority | organisation |
| Membership | ledger, coverage, scheduled resignations, applications outside `Member` (D-2, D-207); **[PRO] application procedure versions; card record** | belonging, rights, payment facts | organisation |
| Governance | rules on file (incl. **fee rules**, D-220), organs, positions, appointments, tenures, decisions, designations, AuthorityCheck; **[PRO] acting-responsibility records** | structure, belonging, membership facts | organisation |
| Deliberation | forums, threads, posts, moderation, motions before submission; **[PRO] follows, read markers** | belonging, authority, membership | organisation |
| Communication | series, issues, audiences, snapshots, delivery records, opt-outs; **forum notifications routed to it (D-158 §4 [ACC-T]); [PRO] notification records and preferences (A-5)** | audience facts, authority | organisation |
| Finance | ratified: payments, settlement [DEF]; D-220: **obligations and payments**; [AGR] later: donations, budgets, expenses, statements | standing, eligibility, fee rules (Governance) | organisation |
| Reference Geography | official units, revisions, approvals, publications | belonging, organisation units | central |

---

## 7. Ubiquitous language

| Term | Meaning | Owner |
|---|---|---|
| Application | request to be admitted; outside the `Member` aggregate (D-2) | Membership |
| Draft / Submission | pre-submission state / fixing the procedure version | Membership [PRO] |
| Procedure version | immutable published step sequence | Membership [PRO] |
| Step competence | who may perform a step | Governance |
| Admission (`Admit`) | ledger fact on an authorised decision (D-149) | Membership |
| Belonging / placement | person in a unit, in a capacity, over a period | Organisation |
| Organisational home | the member's lowest effective unit at a date; root by default (D-114) | Organisation |
| Placement-change request | member's request to move units | Organisation [PRO] |
| Acting responsibility | a recorded competence for a unit's functions while it has no competent committee | Governance [PRO] |
| In force / suspended / lapsed / ended | ratified predicates; **lapsed = term not covered, still a member; ended = End(kind)** | Membership |
| Membership standing | `inForce` and `suspended` (D-236) | Membership |
| **Standing (ratified term)** | **dues standing; unused in release 1** (D-236) | Membership (ratified) |
| Fee rules | rules on file deciding fees | Governance (D-220) |
| Obligation / payment | what a person owes; money received | Finance (D-220) |
| Forum (open / read-only) | open only while a moderator tenure covers it (D-150, T-1) | Deliberation |
| Notification | personal message about something the recipient may see | Communication for forum notifications (D-158 §4); record shape open (A-5) |
| Member directory / membership register | privacy-filtered scoped list / authoritative list | Organisation view / Membership facts |

---

## 8. Ownership pairs never conflated

| Not the same | Owners |
|---|---|
| membership ≠ belonging | Membership / Organisation (D-103, D-142) |
| application ≠ placement-change request | Membership / Organisation [PRO] |
| configured step ≠ competence | Membership / Governance (D-1a, D-149) |
| hierarchy ≠ authority | Organisation / Governance (D-167) |
| fee rules ≠ obligations ≠ standing consequence | Governance / Finance / Membership (D-220) |
| forum reading ≠ posting ≠ notification receipt | Organisation K-4 / Governance K-7 + T-1 / eligibility C-3, N-1 and preferences in Communication (A-5) |
| committee membership ≠ financial permission | Governance designation per act kind |
| organisation unit ≠ official geographic unit | Organisation / Reference Geography |
| address ≠ placement | D-79, D-80 |

---

## 9. Context relationships

### 9.1 Map

```mermaid
flowchart LR
  IDN["Identity"] -- "PersonRef K-8 RAT" --> X(("every context"))
  MEM["Membership"] -- "C1 events, C2 CoverageKnownAt RAT D-73" --> ORG["Organisation"]
  MEM -- "admission-act message, outbox to inbox, ACC-T D-210 section 6" --> ORG
  GOV["Governance"] -- "AuthorityCheck K-5 RAT" --> MEM
  GOV -- "AuthorityCheck K-5" --> ORG
  GOV -- "AuthorityCheck K-5" --> DEL["Deliberation"]
  GOV -- "AuthorityCheck K-5" --> COM["Communication"]
  GOV -- "push K-6 RAT D-257" --> MEM
  GOV -- "K-7 ParticipationRuleAsAt, T-1 OfficeCoverageAsAt RAT" --> DEL
  GOV -- "K-7" --> COM
  ORG -- "K-4, T-2 RAT" --> DEL
  ORG -- "K-4, T-2, T-4 RAT" --> COM
  COM -- "ACL" --> MAIL["Mail provider"]
  GEO["Reference Geography"] -- "K-9 resolve, later release" --> ORG
  DEL -- "forum notifications ACC-T D-158 section 4, request shape PRO" --> COM
  FIN["Finance - DEF"] -. "evidence, only D-132 A, needs ARB act" .-> MEM
  GOV -. "AuthorityCheck finance act kinds PRO" .-> FIN
  ORG -. "K-4 scope for reports PRO" .-> FIN
```
*Diagram 2. Solid = ratified or accepted; dotted = proposed or conditional. **Direction rules [RAT, D-210 §4]:** Membership never reads Organisation; Communication and Deliberation never read Membership; Governance never reads the map.*

### 9.2 Integration styles: what is accepted, and where

| Style | Definition | Accepted instances | Rule source | Status |
|---|---|---|---|---|
| **Published-language query (pull)** | consumer asks the owner at evaluation time | C2, K-4, K-7, T-1, T-2, AuthorityCheck, K-9 | D-73, D-210, D-215, D-216 | accepted, per contract |
| **Published-language event stream for current views** | owner emits full state; consumer keeps a **current view** | **C1** (`MembershipCoverageResolved`), consumed by Organisation; **"C1 serves current views only; historical answers use C2"** | D-73; M-TDD-01 K-2 | accepted, **a specific contract** |
| **Authorised push** | owner sends a decision part; consumer applies and reports | **K-6 Governance → Membership** | D-257 (outbox → inbox, idempotent by `partId`) | accepted, **contract-specific reliability rules** |
| **Accepted act message** | the admission act's placement, Membership → Organisation | M-TDD-01 §6 (outbox → inbox, idempotent on the admission fact id) | D-210 | accepted tactical choice |
| **Explicit application request** | a context asks another to do something it owns (e.g. "notify readers of post P") | **none accepted yet** | — | [PRO] |
| **Domain-event subscription maintaining derived state** | a context listens to another's domain events to build its own state | **none accepted** in the PublicDigit contexts. **[EXISTS] legacy:** `CreateIncomeFromFeePaidProjection` | BR-5 (scoped) | see below |
| **Audit recording** | facts recorded for accountability | Audit capability | BR-5; BDR-09 | accepted |

**BR-5 from its source** (`docs/architecture/design/Round35C_Event_Flow_Analysis.md:480`, Round 35C "APPROVED WITH 2 OBSERVATIONS"):
> "Among currently discovered contexts, no context subscribes to events to maintain derived state. … Audit is the sole event consumer that records facts … **Note:** Future contexts not yet designed … may legitimately require derived state — BR-5 does not prohibit this; it describes the currently discovered model."

What follows from the source:
1. BR-5 was **self-scoped** to the contexts discovered in Round 35 (the voting-era model).
2. **The ID collides** with the confirmed platform rule BR-5 "An organisation can record a person without a login account" (`docs/publicdigit/business_rules/20261101_1739_…:27`), as the as-is report (2026-11-03, row BR-5) already noted.
3. **C1 is a later ARB-accepted contract** (D-73) for current views. It is not covered by BR-5's text, and BR-5 does not override it.
4. **Whether BR-5 binds the PublicDigit contexts** (Organisation, Deliberation, Communication, Finance) is **not stated in the decision record → Principal clarification Q-BR5** (§25).

**This document neither broadens nor weakens BR-5.** It only avoids proposing any new derived-state subscription.

---

## 10. Membership business architecture

### 10.1 Application lifecycle [AGR sequence; PRO states]

```mermaid
stateDiagram-v2
  [*] --> Draft: applicant starts
  Draft --> Draft: save
  Draft --> Discarded: applicant discards
  Draft --> Submitted: submit and fix procedure version
  Submitted --> CompletenessVerification
  CompletenessVerification --> ReturnedForCompletion: incomplete - OPEN B-1
  ReturnedForCompletion --> Submitted: applicant resubmits
  CompletenessVerification --> Recommendation: complete
  Recommendation --> AdditionalSteps: organisation-specific steps
  AdditionalSteps --> Decision
  Recommendation --> Decision
  Decision --> Rejected: competent body rejects
  Decision --> Approved: competent body approves - D-149
  Approved --> Admitted: Membership records Admit
  Admitted --> [*]
  Rejected --> [*]
  Discarded --> [*]
  note right of CompletenessVerification
    An act needing competence waits while no competent body exists.
    Which steps need it is OPEN A-1. D-149, D-167. Never auto-approved.
  end note
```
*Diagram 3 (fixed; Revision 1's version did not parse). Withdrawal after submission and return-for-completion are [OPEN] B-1.*

**Three classes of step (CH-29, Revision 1.3) [PRO; the classification of each step is OPEN A-1]:**

| Class | Example | Needs Governance competence? | If no competent body exists |
|---|---|---|---|
| applicant or administrative processing | saving a draft; recording that a field is missing; sending the "incomplete" notice | no | proceeds |
| an act needing competence | recommendation; possibly completeness *verification* as a formal act (proposed act kind `verify-application`) | yes (AuthorityCheck at the act, D-149) | that act waits; earlier processing is not undone |
| the admission decision | approve or reject | yes (D-149, D-172) | waits (`Undetermined`); never auto-approved (D-167) |

Revision 1.2.1's note "each step waits while no competent body exists" overgeneralised. Only acts needing competence wait.

- An applicant has **no belonging** from the application and reads no forum unless placed as Guest (**D-207**).
- **[EXISTS]** a legacy application model; its relation to this lifecycle is **X-8**.

### 10.2 Procedure configuration [AGR] and ownership [PRO, A-1]

- **[AGR]** Central Committee adds steps and assigns a responsible body; versions immutable; no migration (MBR-010 … 012, 042, 050, 051).
- **[PRO]** Membership owns the step structure and its versions. **Governance owns who may perform each step** (rules or designation; proposed act kinds `verify-application`, `recommend-admission`, `admit-member`, `configure-admission-procedure`). **D-1a: configuration creates no authority.**
- When the competent body changes during an application, the version stays; **AuthorityCheck is evaluated at each act** (S4 F5: substitution ≠ migration).
- **[OPEN] B-2:** may the organisation's rules mark verification or recommendation "not required"? MBR-041 fixes them for all. D-218 (3) puts the organisation's rules above product principles.

**Three responsibilities, three statuses (CH-30, Revision 1.3):**

| Responsibility | Owner | Status |
|---|---|---|
| the application record and its lifecycle, kept outside `Member` | Membership | **[RAT]** D-214 table (D-2, D-207) |
| the configurable procedure and its versions | Membership | **[PRO] A-1** |
| authority to perform a step or decide admission | Governance (AuthorityCheck) | **[RAT]** D-149, D-167; **D-1a: configuring a procedure grants no authority** to the body that configures it |

### 10.3 Recommendation routing

MBR-014 (no committee → pending) agrees with D-149/D-167. **MBR-013 as a platform default conflicts with D-167 (C-1); D-291 resolved it: it applies only by an adopted rule or a designation.** See §12.3.

### 10.4 Admission and initial placement

- **[AGR]** the applicant selects a unit from Organisation's actual units (MBR-043); placement on approval (MBR-044).
- **[RAT] D-172 (exact):** "the body that admits a member **may place the member in a unit only where the organisation's rules or a competent committee's designation give it that competence** (the designation of an admitting body may include placement). **Otherwise the member belongs to the top unit (D-114, labelled platform default) until a designated body places them.** The two-act request (`admit` + `place-member`) returns an outcome per act; `place-member` without such competence is `Undetermined`."
- **[ACC-T] mechanism:** M-TDD-01 §6 (D-210), quoted in §4.1. Organisation records the belonging from the admission act through an outbox → inbox message, idempotent on the admission fact id; root default until applied.
- **C-2 (open):** MBR-044's "no separate placement approval" holds where the admitting designation includes placement. Otherwise D-172 applies. Whether the platform offers "admitting body also places" as one designation template is [PRO] (a Governance design choice).

### 10.5 History, card, termination

- Ledger history is Membership's; placement history Organisation's; the member screen composes them.
- **Card:** Membership capability; validity = in force at τ (MBR-040); never creates membership; external verification **[OPEN] B-7**.
- **Ended vs lapsed vs suspended:**
  - **ended** (End(kind)): no member-capacity belonging counts after the coverage end. M-TDD-01 §6: "membership ended → belonging kept; stops counting after the coverage end; history not deleted". So **membership no longer gives** forum reading, directory or newsletter access. **Another capacity the person independently holds** (worker, guest; §14, D-153) **is evaluated on its own** and is not ended by the End *(CH-31: Revision 1.2.1 said "there is no forum reading, directory or newsletter", which contradicted §14)*.
  - **lapsed or suspended:** **still read** the forums where they belong (D-161, D-168), cannot post or receive newsletters.
  - **MBR-055's "former member" means ended.**
- Exclusion and annulment are Governance pushes (D-257), **never member UI actions**.
- **[OPEN] X-7:** the route for an ended person's read-only history (workspace access is a separate act, D-75).
- **[OPEN, from D-217]:** "struck off for non-payment": lapse, deemed resignation or a new ending kind (a ratified-model change). Must be decided before Finance design.

---

## 11. Organisation architecture

### 11.1 Units
- Root unit always exists (D-114).
- A unit may exist without a committee (MBR-046).
- Structural changes need a designated body (D-154 (1)).
- Organisation units ≠ official map (D-31, D-93).
- **[EXISTS]** no new-model Organisation code (S4 not started).

### 11.2 Placement rules
**[ACC-T]** M-TDD-01 §6 and Organisation tactical §50 (D-156):
- at least one effective geographic belonging, root by default;
- placement only by an act, never by address or map;
- membership-dependent belonging counts only within coverage;
- **transfer = end one belonging and start another, same date, one write;**
- suspension leaves belonging unchanged.

### 11.3 History
Append-only belonging periods with basis and authority answer; **decision date ≠ effective date**.

### 11.4 Placement-change request [PRO, A-4]

```mermaid
stateDiagram-v2
  [*] --> Requested: member requests unit U2
  Requested --> Withdrawn: member withdraws
  Requested --> AwaitingCompetentBody: Undetermined - D-154, D-167
  AwaitingCompetentBody --> UnderReview: a body becomes competent
  Requested --> UnderReview: AuthorityCheck competent
  UnderReview --> Rejected: placement unchanged - MBR-024
  UnderReview --> Approved: decision recorded
  Approved --> Executed: transfer written on its effective date - one write
  Approved --> Cancelled: membership ends or decision annulled first
  Executed --> [*]
  Rejected --> [*]
  Withdrawn --> [*]
  Cancelled --> [*]
```
*Diagram 5. Owner Organisation [PRO].*

**Open questions:**
- **[OPEN] O-1:** how a future effective date is held. The accepted text says "same date, one write"; holding needs the Organisation calendar (D-239).
- **O-2:** one open request per member.
- **O-3:** a requested unit that does not exist yet.

### 11.5 Directory and register

| View | Who | Source |
|---|---|---|
| membership register | specifically authorised (proposed `view-register`) | Membership facts via Organisation scope |
| scoped administrative list | competent bodies for a unit and below | K-4 |
| member directory [AGR MBR-061] | ordinary members: own unit and subordinate units | Organisation read view, privacy-filtered |
| own record | the member | composed |

- **Inconsistency to note:** the forum rule shows a ward member the names of posters in district and central forums, while MBR-061 limits their directory to their ward (**B-6**).
- **Privacy (technical requirement, not a legal conclusion):** directory listing of a person's membership must be minimised, scoped and auditable. **[LQ] L-1:** for political parties, membership can reveal political opinion. Counsel must state the lawful basis, whether consent is needed for member-to-member visibility, and retention, **per jurisdiction where organisations operate (at least Germany/EU and Nepal)**. For associations, unions and federations the answer may differ.

---

## 12. Governance architecture

### 12.1 Existing
- **[RAT]:** thin slice and completion (D-157, D-208); S3-1 authorised (D-269).
- **[EXISTS]:** a legacy projection-based Governance implementation. **No legacy owner/admin role is authority (D-269).**

### 12.2 New act kinds [PRO]
"Rules silent → nobody until designated" (D-167) applies to each:
- **applications:** `verify-application`, `recommend-admission`, `configure-admission-procedure`;
- **placement:** `transfer-member(source, destination)`;
- **directory:** `view-register(scope)`, `view-member-list(scope)`;
- **finance:** `view-finances(scope)`, `assess-fees(scope)`, `record-payment(scope)`, `issue-receipt`, `approve-waiver`, `approve-adjustment`, `refund`, `export-financial-report(scope)`. Fee rules themselves are rules on file (D-220).

Already accepted: `admit-member`, `place-member`, `place-person`, `renew/suspend/restore-membership`, `record-resignation`, `send-newsletter(series)`, `moderate(forum)`, `manage-claims`.

### 12.3 Acting responsibility (Finding 1)

**1. The D-167 constraint (exact):** "**PublicDigit never assigns authority by default.** Where an organisation's rules are silent on who may act, the act waits until a competent body designates someone … **Amends … D-145** — its sentence 'the Highest Committee is competent for the area until a new committee is established' **no longer applies**; until a committee is established for the area or a body is designated, **acts needing that area's committee wait** …" Product-level defaults that **assign no authority** remain (D-114, D-152, D-161 …). Authority defaults do not.

**2. Proposed Governance model [PRO, not ratified]:** an `ActingResponsibility` record in Governance stating:
- the affected unit;
- the acting body;
- the act kinds covered;
- the basis (a rule-on-file reference or a designation decision reference);
- the period (start; end on a stated condition such as "the unit's own committee is constituted").

**3. Conditions under which it may operate** (all required):
- (a) **the organisation's filed rules adopt** a higher-committee coverage provision, evaluated by AuthorityCheck over Organisation's hierarchy **at the act's τ**; **or** (b) **a competent body designates** the acting body at a sitting;
- the answer records its basis (six fields + basis, D-202/D-208);
- **without (a) or (b) the answer is `Undetermined` and the act waits.** The hierarchy only names candidates.

```mermaid
flowchart TD
  A["Act needed for unit U at tau"] --> B{"U's own committee competent for this act kind?"}
  B -- yes --> C["That committee is competent"]
  B -- no --> D{"Filed rule adopts higher-committee coverage?"}
  D -- yes --> E["Governance evaluates the rule over the hierarchy at tau"]
  D -- no --> F{"Valid designation of an acting body for U and this act kind?"}
  F -- yes --> G["Designated body is competent"]
  F -- no --> H["Undetermined: the act waits - D-167"]
  C --> I["Answer records basis - D-202"]
  E --> I
  G --> I
```
*Diagram 6 [PRO]: no branch grants authority from hierarchy alone.*

**4. Needs tactical design:**
- aggregate boundary (a designation kind or its own aggregate);
- interaction with "Round 7 committee precedence" (still a proposal, D-157);
- dissolution mid-application;
- how a rule clause is represented in rules on file;
- the read view "who is currently responsible for unit U".

**5. Principal decisions:**
- **A-2: DECIDED (D-291, 2026-11-18).** The reading in point 3 is accepted.
  - D-167 is unchanged.
  - A higher committee acts only by (a) an adopted rule or (b) a formal designation.
  - Hierarchy alone never grants authority.
  - Otherwise `Undetermined`, and the act waits.

  **The Governance model in points 2 and 4 stays [PRO]** for S3 tactical design.
- **A-2b (open):** may PublicDigit offer the coverage clause as an optional **template** the organisation adopts?

---

## 13. Finance architecture (Finding 3)

### 13.1 Three separate matters

| Layer | Content | Status |
|---|---|---|
| **A. Strategic scope** | Finance owns the organisation's financial facts; long term the whole financial domain; capabilities financial transparency and dues-and-standing are core (D-217); fee rules belong to Governance (D-220) | ratified table: Finance [DEF] "payments, settlement" (D-214); **widening to the whole domain: [AGR] (S11), not recorded** |
| **B. Tactical design** | the Phase 1 concepts below | **[PRO] only**; not designed, reviewed or accepted |
| **C. Implementation and release** | whether any Finance capability is built now | **not authorised.** D-146: Finance outside the minimum package. D-163: "Payment stays outside PublicDigit in release 1". D-266: the order has no Finance. D-132: the FeePaid direction needs a separate ARB act |

**Roadmap [AGR, as a proposed roadmap; not a schedule]:** Phase 1 membership fees and payments → 2 donations and contributions → 3 expenses and budgets → 4 statements and reporting. **Its position relative to D-266 is open (A-7).**

### 13.2 Phase 1 concepts [PRO, for future tactical design]

| Concept | Note |
|---|---|
| `FinancialPeriod` | open / closed |
| fee schedule reference | **the fee rule is Governance's** (D-220); Finance records which rule version it assessed under |
| `Obligation` | per person and period; basis = rule version; corrected by adjustment, never edited |
| `Payment` | amount (integer minor units + currency), value date, method, recorded by |
| `Allocation` | payment ↔ obligation; partial payments |
| `Receipt` | immutable; numbering and content [LQ L-3] |
| `Waiver`, `Adjustment`, `Refund` | authorised, with decision reference |

**Payment idempotency [PRO, pending tactical design]:** an external reference exists only for some methods (card, gateway, some bank transfers). **Cash and manual bank reconciliation have none.** Options: a client-generated command id per recording act; a receipt-book number; a duplicate-suspect check (same payer, amount, date) that asks for confirmation. **Not decided.**

```mermaid
stateDiagram-v2
  [*] --> Assessed: assess-fees under a Governance fee rule
  Assessed --> PartiallyPaid: allocation part
  Assessed --> Paid: allocation full
  PartiallyPaid --> Paid: further allocation
  Assessed --> Waived: approve-waiver
  PartiallyPaid --> Waived: approve-waiver for remainder
  Paid --> Adjusted: approve-adjustment or refund
  Waived --> [*]
  Paid --> [*]
  Adjusted --> [*]
```
*Diagram 7 [PRO]: an obligation's lifecycle. "Overdue" is a derived display, never a membership consequence (D-132, D-220).*

### 13.3 Finance and Membership
- **Membership neither stores nor proxies financial records.** The member's fee screen would read a Finance read contract directly (presentation-layer composition) [PRO, A-6].
- Finance → Membership exists **only** under D-132/D-220 arrangement A ("arrears change membership status **only by Membership's own act on Finance evidence**"), which **needs the separate ARB act** (D-132).
- Renewal ≠ payment (D-163). The ratified term **Standing** means dues standing and is unused in release 1 (D-236).
- **[EXISTS] legacy:** `Membership/*/Fee` and the `FeePaidProjection` listener; disposition **X-8**.

### 13.4 Consequence for the member experience
**The "Fees & Payments" member screen and the financial overview cannot be implemented** before (1) Finance contracts exist and (2) a release decision authorises Finance (Principal decision P-14, D-146, D-163).

### 13.5 Financial permissions [PRO]
- Each act kind in §12.2 needs its own designation; committee membership grants nothing (S8; D-167).
- Segregation of duties is a rule **template** the organisation may adopt, not a platform rule.

---

## 14. Forum (Deliberation)

**[RAT] rules, unchanged:**
- **Read:** belonging in the forum's unit or a unit below (D-56, D-152). Lapsed and suspended members read; workers and guests read where placed; applicants only as Guest (D-153, D-161, D-207).
- **Post:** participation rule K-7, else "platform default (D-161)" (in force and not suspended), **and** forum open.
- **Open:** a moderator tenure covers the forum, **T-1 `OfficeCoverageAsAt`** (D-150, D-216).
- **Moderation:** hidden, never deleted; review waits for a named body (D-53 as amended by D-167).
- **Committee forums:** confidential, later release.
- **Transfers:** access changes on the effective date, derived from K-4; history kept.

```mermaid
flowchart TD
  P["Person, forum F of unit U, tau"] --> R{"Belonging at tau in U or a unit below U - K-4, T-2"}
  R -- no --> N["No access - siblings excluded"]
  R -- yes --> RD["May read - D-152, D-153, D-161"]
  RD --> W{"Participation rule K-7, else in force and not suspended"}
  W -- no --> RO["Read only"]
  W -- yes --> O{"Forum open: T-1 OfficeCoverageAsAt - D-150, D-216"}
  O -- no --> RO
  O -- yes --> WR["May post"]
```
*Diagram 8.*

**Open (PBDIGIT-347):** the Principal's hybrid-forum direction of 2026-11-13 (topics, feed, **following**, configurable visibility; Q-D1 … Q-D5) widens D-158. It is undecided and not designed here.

---

## 15. Notifications (Finding 2)

### 15.1 Two separate things
1. **The business requirement [AGR ME-002]:** a new message in a forum the member can access is a notifiable event, **for every accessible forum and every message**.
2. **Delivery rules per channel** (in-app, e-mail, push): defaults, consent, preferences. **ME-002 states support for three channels; it does not state each channel's default.**

### 15.2 What the accepted texts say (exact)
- **D-158 design, §4 Context relationships** (`docs/publicdigit/reviews/2026-11-10-newsletter-and-forum-design-minimum-package.md:135`): `| Forum notifications | Deliberation → Communication | Members who opted in | — | — |`. The row names **no channel**. Its literal reading covers notifications of every kind.
- **D-151:** per-series **newsletter** opt-out; formal notices unaffected; [LQ] legal basis. It concerns newsletters, not forum notifications.
- **D-210 (4):** before launch, the mail provider's idempotency and deduplication over the retry period [EXT].

**So:** the D-158 row is **opt-in without channel distinction**. Making any channel default-on **changes an accepted design** and needs a recorded decision. **Changing only the in-app default does not resolve the conflict**, because the row does not exempt in-app.

### 15.3 Decision table (Principal's choice)

| Option | In-app | E-mail | Push | Consequence |
|---|---|---|---|---|
| **A** | default on | opt-in | opt-in | **amends D-158's row for in-app**; e-mail/push stay as accepted; volume manageable |
| **B** | opt-in | opt-in | opt-in | **preserves the broadest reading of D-158**; ME-002's "every message" applies only to those who opt in: **ME-002 is not met as a default** |
| **C** | default on | default on | default on | **amends D-158 for all channels; needs legal review [LQ L-2]**; highest volume (each post × every reader of the forum and its sub-units) |

**Recommendation [PRO]: A**, with per-forum and per-channel controls. It meets ME-002 inside the product while e-mail and push stay consent-based. **The Principal and GPT-6 decide.**

### 15.4 Five separate questions (corrected in Revision 1.2)

| # | Question | Answer source | Status |
|---|---|---|---|
| 1 | **who can read forum F** | Organisation K-4 / T-2 (D-152, D-153, D-161, D-207) | [RAT] |
| 2 | **who can post in F** | Governance K-7 + T-1 (D-150, D-161, D-168, D-216) | [RAT] |
| 3 | **who is eligible to receive a notification about F** | D-158 §4: "Members who opted in"; ME-002: "members", every message | **[CONFLICT] C-3 + [OPEN] N-1**: not inferred from 1 or 2 |
| 4 | **which channels deliver it, with which defaults** | ME-002 lists in-app, e-mail, push; no accepted channel defaults | **[OPEN] N-2** (§15.3) |
| 5 | **who owns notification delivery, records and preferences** | **D-158 §4 routes forum notifications Deliberation → Communication** [ACC-T]; Communication owns delivery records, contacts (T-4) and the mail ACL [RAT] | **routing accepted.** **[OPEN] A-5 (narrowed):** whether in-app notification records, read/unread state and per-forum/per-channel preferences are Communication records (the reading most consistent with D-158) or need another home |

- **N-1 [OPEN]:** whether lapsed or suspended members, workers and guests who may read F receive notifications is undecided.
- **The trigger [PRO, port shape only]:** Deliberation's application layer asks Communication to notify the eligible readers of post P (D-158's direction). It is **not a subscription to Deliberation's domain events**, so BR-5 is neither relied on nor weakened (§9.2). **Whether this explicit request needs its own versioned contract and acceptance is part of Q-BR5 / A-5.**
- **Reliability [PRO]:** may use the existing outbox/inbox infrastructure; **a recommendation for this contract, not a platform rule**. Dedupe key `postId`; per-recipient-channel key; the author excluded; read access re-checked when opened; **"a notification never carries content the recipient may not read"** (Deliberation brief :52).
- **Other notification sources (each needs its own decision):**
  - **PBDIGIT-357** (Void notice): its own backlog item says a published Membership event "would be a new Published-Language contract: design and ARB acceptance before any code";
  - application status and transfer decisions: [PRO];
  - newsletter issue available: Communication internal.
- **PBDIGIT-347** (open): "Following topics and discussions, with notifications" is part of the Principal's 2026-11-13 forum direction; following-based notifications are undesigned and must be reconciled with N-1/N-2.

```mermaid
sequenceDiagram
  autonumber
  participant M as Member
  participant DEL as Deliberation
  participant NTF as Communication - D-158 section 4, records shape A-5
  participant ORG as Organisation K-4
  participant CH as Mail or push provider
  M->>DEL: post message in forum F
  DEL->>DEL: read, participation and open checks, store post
  DEL->>NTF: explicit request - notify readers of post P - PRO
  NTF->>NTF: dedupe by postId
  NTF->>ORG: readers of F at tau
  NTF->>NTF: apply recipient rule N-1, preferences, exclude author
  NTF->>CH: deliver per channel defaults - option A, B or C
  Note over NTF: on open, Deliberation re-checks read access
```
*Diagram 9 [PRO].*

---

## 16. Member experience

**Navigation [PRO]:**
1. Dashboard
2. My Membership (card, history, placement history and transfer request, application status, **Fees & Payments: blocked, §13.4**)
3. My Organisation (unit detail, directory)
4. Committees & Representatives
5. My Forums
6. News & Events (newsletters; **events: owner open**)
7. Notifications (Communication, D-158 §4; recipients, defaults and record shape open: N-1, N-2, A-5)
8. Profile & Settings (contact and address: Organisation D-101; notification preferences; newsletter opt-outs D-151; account security: Identity)

```mermaid
flowchart TD
  D["Dashboard"] --> MM["My Membership"]
  D --> MO["My Organisation"]
  D --> CR["Committees and Representatives"]
  D --> MF["My Forums"]
  D --> NE["News and Events"]
  D --> NO["Notifications - Communication, details open"]
  D --> PS["Profile and Settings"]
  MM --> MM1["Card and history - Membership"]
  MM --> MM2["Placement and transfer - Organisation"]
  MM --> MM3["Fees and Payments - Finance, blocked"]
  MO --> MO1["Directory - own unit and below"]
  MF --> MF1["Forum and discussion - Deliberation"]
  NE --> NE1["Newsletters - Communication"]
  NE --> NE2["Events - owner open"]
  PS --> PS1["Contact and address - Organisation"]
  PS --> PS2["Preferences and opt-outs"]
  PS --> PS3["Account security - Identity"]
```
*Diagram 10.*

**Contract status (Principal decision P-14):**

| Page | Owner | Read contract |
|---|---|---|
| My Membership | Membership | none for the UI (D-236: no `MembershipStanding` contract) |
| My Organisation | Organisation | none (S4) |
| Committees | Governance | none for members |
| My Forums | Deliberation | none (S5) |
| News | Communication | none (S6) |
| Fees | Finance | none ([DEF]) |
| Profile | Organisation / Identity | legacy only |

**Design rules:**
- a refused answer is **never shown as "not a member"** (D-73);
- lapsed and suspended states are shown explicitly;
- principle 5 test (D-218): "can a member see why they lost or regained a right, and on what rule?"

---

## 17. Administrator and financial experience

- **Experiences:** public applicant, central administration, committee workbench, finance desk, member portal.
- **Menus are filtered by competence (AuthorityCheck per act kind), never by role name** (D-269).
- **Financial overview [AGR S8]:** totals assessed, collected, outstanding; paid / partial / unpaid / waived; by unit and period; export. Each figure is Finance-computed for a stated scope and τ. **Blocked like §13.4.**

---

## 18. Access control and security

### 18.1 Concerns to evaluate per operation [PRO; not a fixed order]

| Concern | Owner | Applies to |
|---|---|---|
| authentication | Identity | every signed-in operation |
| working organisation (B1) | Platform/Identity routing | every organisation operation |
| workspace access | Organisation (D-104) | entering an organisation's workspace |
| resource visibility (reading a forum, a directory entry, a unit) | Organisation K-4 / T-2, plus the resource owner | reads |
| membership eligibility (standing) | **Membership owns the facts** (coverage, in-force, suspension intervals). Per the direction rule D-210 §4, **Deliberation and Communication never read Membership**: Organisation's K-4 published language **forwards** Membership's intervals unchanged, and **the consumer computes `InForceUnrestricted`**; Organisation never computes it (D-177 §12, F-01) | posting, newsletters, member-only features |
| governance authority | AuthorityCheck | every act needing competence |
| financial permission | AuthorityCheck finance act kinds | finance reads and writes |
| privacy filtering | the read model's owner | every returned field |

**Different operations need different subsets**, in an order set by each tactical design. Revision 1's single universal order is withdrawn.

**Three different questions, never one check (CH-32, Revision 1.3):**
1. Is this person a member in force, unrestricted, at τ? (Membership's facts, delivered through K-4.)
2. Does this person belong to the unit or a unit below it at τ? (Organisation's belonging, K-4 / T-2.)
3. Is this person competent for this act? (Governance AuthorityCheck.)

One delivery channel (K-4) carrying two owners' facts does not merge them. Each answer keeps its owner and its own provenance.

### 18.2 Rules [RAT]
- no authority from role names (D-269);
- admin ≠ editor, moderator or treasurer (D-158 §4);
- one DB per organisation (D-164).

### 18.3 Google sign-in blocker (status)
**[EXISTS] presence and diff check (not behaviour):**
- Commit `955380667` deletes `GoogleController.php`, `GoogleLoginController.php` and `SocialController.php`, and empties `routes/user/googleRoutes.php` (diff seen). No route matching `login/google` or `GoogleLoginController` is located in `routes/`.
- The backlog item **PBDIGIT-340** still says "`IMPLEMENTED` (working tree, not committed)". **That status line is stale** relative to Git.
- **Not verified:** behaviour, the item's RED → GREEN tests, other sign-in paths, and leftover columns or data. **The removal is a code-presence finding. It is not proof that the security issue is fully resolved;** closing PBDIGIT-340 remains that item's own acceptance.

### 18.4 Legal questions (for counsel; no conclusions here)
- **L-1** directory visibility and membership as special-category data (political parties);
- **L-2** notification e-mail/push basis and consent;
- **L-3** receipts, dues records and their retention;
- **L-4** application evidence retention.

Each must be answered **per organisation type and per jurisdiction** (at least Germany/EU and Nepal). The technical requirements here are minimisation, scoping, consent capture and audit, whatever the legal outcome. **(CH-36) Each answer is a release and design prerequisite of the capability it concerns** (directory, notifications, Finance, applications). It is not one platform-wide checklist completed once.

---

## 19. Cross-context contracts

| # | Provider → consumer | Exchanged | Status |
|---|---|---|---|
| 1 | Identity → all | `PersonRef` (K-8) | [RAT] |
| 2 | Membership → Organisation | C1 current views; C2 `CoverageKnownAt(τ)` | [RAT] D-73, D-161, D-209 |
| 3 | Membership → Organisation | admission-act placement message (outbox → inbox, idempotent on admission fact id) | [ACC-T] D-210 §6 |
| 4 | Organisation → Membership | **none** (Membership never reads Organisation) | [RAT] |
| 5 | Governance → Membership / Organisation / Deliberation / Communication | AuthorityCheck K-5; push K-6 (Membership) | [RAT] |
| 6 | Governance → Deliberation / Communication | K-7; **T-1 `OfficeCoverageAsAt`** | [RAT] D-168, D-216 |
| 7 | Organisation → Deliberation / Communication | K-4; T-2; T-4 contacts | [RAT] D-210, D-215, D-216 |
| 8 | Deliberation → Communication | forum notifications | **routing [ACC-T] D-158 §4**; request shape [PRO]; eligibility C-3/N-1; defaults N-2; records A-5 |
| 9 | Finance → Membership | evidence for Membership's own act | **[OPEN]** D-132 ARB act |
| 10 | Finance → presentation | own position; scoped summaries | [PRO]; blocked (§13.4) |
| 11 | Organisation → Finance | K-4 scope at τ | [PRO] |
| 12 | Governance → Finance | AuthorityCheck finance act kinds; fee rules on file | [PRO] / D-220 |
| 13 | Reference Geography → Organisation | K-9 `resolve` | [RAT], later release (D-147) |
| 14 | all → Audit | audit records | [RAT] |

Failure, retry and effective-date behaviour of [RAT]/[ACC-T] contracts is as in their accepted texts. For [PRO] contracts it is a tactical-design task.

---

## 20. Admission and placement coordination (Finding 4; WP-1 in Revision 1.2)

### 20.0 The chain of sources (all read in full on 2026-11-17)

**Terminology:**
- Quotations keep their source wording exactly: D-172 and the thin slice say "**top unit**".
- Explanatory text uses D-114's defined term **root unit**. D-114 defines it as "the organisation's root unit (the top unit, whose organ is the Highest Committee or its equivalent …)", so both words name the same unit.
- No new hierarchy rule is implied.

| Source | Status | Exact text |
|---|---|---|
| **D-79** | [RAT] | "**By default, only individual acts** (an allocation, a transfer decision, or **an admission naming the unit**) create or change a belonging" |
| **D-114** | [RAT] | "Every effective member belongs to a geographic unit on every date. Where no lower unit applies, that unit is the organisation's **root unit**" |
| **D-154 (2)** | [RAT], amended by D-172 | "the body that admits a member may name the member's unit in the admission act (D-79)" |
| **D-172** | [RAT] | "the body that admits a member **may place the member in a unit only where the organisation's rules or a competent committee's designation give it that competence** … Otherwise the member belongs to the top unit (D-114, labelled platform default) until a designated body places them. **The two-act request (`admit` + `place-member`) returns an outcome per act; `place-member` without such competence is `Undetermined`.**" |
| **Governance thin slice (D-157), Correction note 3** | [ACC-T] | "**An admission naming a unit is one request with two act kinds, `admit` and `place-member(unit)`, and an outcome for each.** D-154's placement competence is bounded by the admitting body's scope." |
| **Governance thin slice, Note (D-172)** | [ACC-T] | "an admission that names a unit is placed there **only if `place-member` is Authorised** … Otherwise the member stays in the top unit (D-114, platform default) until a designated body places them." |
| **Governance thin slice, Correction note 4** | [ACC-T] | an answer for a subject-specific act carries **`requestRef`**; "a consumer accepts it only for that request, so it cannot be replayed" |
| **M-TDD-01 rev 4 §4** (D-210) | [ACC-T] | act kinds: "`admit-member` / `decide-application` **with `place-member(unit)` in one request** (note 3)" |
| **M-TDD-01 rev 4 §5.1** | [ACC-T] | Admit: "decision on an application, with explicit term and **optional unit**"; authority "`admit-member` + `place-member(unit)`, one request" |
| **M-TDD-01 rev 4 §6** | [ACC-T] ([TD] in that text) | "Governance answers `admit-member` + `place-member(unit)` in one request. Membership records `Admit` and emits C1. **Organisation records the belonging from the admission act** (basis = that act, §50.15:1340) **via Membership's outbox → Organisation's inbox, idempotent on the admission fact id**, consuming the same authority answer. **Until applied, the root-unit default holds** (§50.15:1342), so a member is never without a unit" |
| **Author review D-8 (F-11)**, the origin of §6 | supporting | "(same database, separate transactions)"; "The placement then takes effect **from the admission date** (backdated within invariants)" |
| **M-TDD-01 §14 MI-12** | proof obligation, **not executed** | "admission → placement exactly once; root default until applied" |
| **D-210 (3), (6)** | [RAT] | build gates MI-1 … MI-14 not executed; "No implementation is authorised; implementation needs an EP-01-approved plan" |
| **Code** `Ports/MembershipAct.php:14` | [EXISTS] presence | "Admission's `place-member(unit)` belongs to Organisation's slice (D-210 note 3)". No admission-act message, Organisation inbox or MI-12 test located |

### 20.0.1 Requirement-by-requirement mapping

| Requirement | Primary decision | Accepted tactical section | Existing implementation evidence | Conclusion |
|---|---|---|---|---|
| Governance decides admission and placement competence | D-149, D-167, D-172 | thin slice note 3; M-TDD-01 §4 | Membership's `AuthorityCheckPort` (presence); no Governance AuthorityCheck service located | **mapped**; Governance side not built |
| **separate outcomes** for `admit` and `place-member` | **D-172** "an outcome per act" | **note 3** "one request with two act kinds … and an outcome for each" | none for `place-member`. **[EXISTS] presence:** Membership's consumer port `Ports/AuthorityRequest.php` carries **one `act` per request object**, so how the two-act request is represented technically is not settled in code either | **[ACC-T] semantics:** One logical authority request carries two act kinds, `admit` and `place-member(unit)`, and returns a separate outcome for each act. This is not one indivisible decision. **The exact technical invocation and transport representation remain subject to the accepted tactical contract.** No accepted text read (D-172; thin slice notes 3 and 4; M-TDD-01 §4, §5.1, §6) fixes the number of AuthorityCheck invocations. M-TDD-01's "one request" cites note 3 and inherits this meaning. [Revision 1.2's phrase "one AuthorityCheck call" over-specified this. Withdrawn.] |
| `Undetermined` when placement competence is absent | D-172 | thin slice Note (D-172) | — | mapped |
| admission succeeds, `place-member` not Authorised | D-172, D-114 | §6 "Until applied, the root-unit default holds" | — | `Admit` is recorded; the member belongs to the root unit until a designated body places them. **Inference [AC]:** an `Undetermined` placement answer yields no belonging in the named unit; the text does not say this in one sentence, but it follows from D-172 + note 3 |
| root-unit default until valid placement is applied | D-114, D-172 | §6; Organisation §50.15 (D-156) | — | mapped |
| link between `Admit` and the belonging | D-79 ("an admission naming the unit") | §6 "basis = that act"; "idempotent on the admission fact id" | — | the belonging's basis is the admission fact; **one admission fact → at most one belonging from it** |
| duplicate / retry | — | §6 inbox idempotency; MI-12 "exactly once"; note 4 `requestRef` (no replay of an answer) | — | mapped at design level; **proof not executed** |
| transaction boundaries | D-73 (no shared persistence) | D-8: "same database, separate transactions" | Membership C1 outbox exists (presence) | `Admit` + outbox in Membership's transaction; belonging + inbox in Organisation's |
| effective date of the placement | D-205 (Membership facts only) | D-8: "takes effect from the admission date (backdated within invariants)" | — | the belonging is **backdated to the admission date**; no future dating |
| would Revision 1's process manager / `PlaceMember` command duplicate it? | — | §6 already supplies coordination and retry | — | **yes, it would duplicate the accepted mechanism, and add a contract.** Withdrawn |

**Gaps found (for the Organisation S4 tactical design; no decision taken here):**
- **G-1:** the **admission-act message has no written schema or version** in the accepted texts (unlike C1 and K-6). Which fields it carries (admission fact id, `PersonRef`, the named unit, the `place-member` outcome or answer reference) must be specified.
- **G-2:** "consuming the same authority answer" — whether Organisation receives the `place-member` answer inside the message or re-reads it by `requestRef` is not stated (note 4 bears on it).
- **G-3:** when `place-member` is `Undetermined`, whether the **requested unit is retained** for a later designated body (MBR-043's selection) is not stated. Today nothing keeps it.
- **G-4:** none of this is implemented; MI-12 is unexecuted.

### 20.1 D-207: exact wording and scope
**D-207 (2026-11-12), complete:** "**Clarifies D-153 (without rewriting it):** a pending applicant has **no belonging by virtue of the application** (an application is Membership's and stays outside the Member, D-2). — An applicant reads forums only where an authorised body has placed them in the capacity Guest (D-101), by a placement act (`place-person`, authority as D-154 / D-172; rules silent → `Undetermined`). — Otherwise they read nothing until admitted. — **No new capacity and no new Membership → Organisation contract.**" Source column: "direct, 2026-11-12: 'B: only if placed as Guest (Recommended)'".

**What the record establishes:**
1. D-207's subject is **applicants' forum reading**. Its last bullet sits in that list.
2. M-TDD-01 rev 4's header lists among its changes "corrections D-1 … D-8 of the author's review … ; decisions **D-206, D-207**". So **the text accepted by D-210 contains both D-207 and the D-8 admission-act message.**
3. D-210 (same day) accepted that text "**WITH CONDITIONS**" and says "**No accepted decision is reopened.**"

**What it does not establish:**
- whether the admission-act message was regarded as a "new Membership → Organisation contract" (the author review F-11 calls it a consistency path, previously "stated only for C1"), or as part of the existing CR-01 relationship;
- whether D-207's bullet was meant to bind anything beyond the applicant question.

**Conclusion:** D-207 cannot be shown to forbid the D-210 §6 mechanism, because the record accepted both together. **It is not shown to be a general prohibition, and it is not a general permission.** Any **further** Membership → Organisation contract (e.g. G-3 retaining the requested unit) should be raised for an explicit decision. **[OPEN] Q-207 (Principal clarification):** does D-207's last bullet bind only the applicant clarification?

### 20.2 Options

| | **A. Membership-owned process manager + new `PlaceMember` command** (Revision 1) | **B. The accepted mechanism (D-210 §6)** | **C. Presentation-layer two-act request only** |
|---|---|---|---|
| **Ownership** | Membership coordinates; Organisation decides placement | Membership records `Admit`; **Organisation records the belonging from the admission act** | the admitting UI sends `admit` then `place-member` separately |
| **Direction** | **new command** Membership → Organisation | Membership → Organisation message (accepted) + C1 | none between contexts; UI calls each |
| **Decision compatibility** | needs a new decision; partially duplicates B | **already accepted** (D-210); D-172 two outcomes preserved | D-172 compatible, but loses atomic coupling; a crash between calls leaves the root default (acceptable under D-114) |
| **Transactions** | two, coordinated by the PM | Admit + outbox in one Membership transaction; belonging + inbox in one Organisation transaction | two independent |
| **Retry / idempotency** | PM state; key `applicationId` | **inbox idempotent on the admission fact id** (MI-12 "exactly once") | client retries; per-act idempotency keys |
| **Failure** | `PendingPlacement` state | **root-unit default until applied** | root default; a human repeats `place-member` |
| **New contract?** | yes | **no** | no |
| **New Principal decision?** | yes | **no** (implementation needs EP-01 approval, D-210 (6)) | no for the mechanism, but **it replaces an accepted [TD] choice**, so yes |

**Recommendation [PRO]: B.** Revision 1's process manager and `PlaceMember` are **withdrawn**.

**What remains for the application journey before `Admit`:** the pre-admission steps (§10.1) are internal to Membership plus AuthorityCheck. They need no cross-context coordinator.

```mermaid
sequenceDiagram
  autonumber
  participant B as Admitting body - UI
  participant GOV as Governance
  participant MEM as Membership
  participant ORG as Organisation
  B->>GOV: one logical authority request - admit-member and place-member unit U
  GOV-->>MEM: authority answers, one per act - D-172
  MEM->>MEM: record Admit and outbox message in one transaction
  MEM-->>ORG: C1 coverage - RAT
  MEM-->>ORG: admission-act message - ACC-T D-210 section 6
  ORG->>ORG: inbox idempotent on admission fact id
  alt place-member authorised
    ORG->>ORG: belonging in U, basis the admission act
  else Undetermined
    ORG->>ORG: root unit stays - D-114, D-172
  end
```
*Diagram 4: option B as accepted.*

### 20.3 Other scheduled executions
Scheduled resignation (D-204), held Governance parts (D-246) and any future-dated transfer (O-1) depend on the **Organisation calendar (D-239, S4)**.

---

## 21. Failure handling, retries, idempotency

| Situation | Behaviour | Status |
|---|---|---|
| AuthorityCheck `Undetermined` | act waits; never auto-approved | [RAT] D-167 |
| C2 refuses | dependent read/act refused; never "not a member" | [RAT] |
| admission placement not applied yet | root default; inbox applies it exactly once | [ACC-T] D-210 §6, MI-12 |
| Governance push duplicated / out of order | per D-257 checks | [RAT] |
| notification request duplicated | dedupe by `postId` | [PRO] |
| mail provider retries | provider idempotency over the retry period | [RAT] D-210 (4) [EXT] |
| payment recorded twice | **strategy undecided** (§13.2) | [PRO] |
| concurrent transfer requests | one open request per member | [PRO] |

**No platform-wide reliability rule is asserted.** Each contract carries its own (D-257 for K-6, D-210 for the admission message).

---

## 22. Audit and effective dates

- `decidedAt`, `effectiveFrom` and `recordedAt` (owning DB clock, D-209) are kept separate.
- Membership ledger: nothing future-dated except D-205/D-223/D-270 cases.
- Organisation transfers: same-date write per accepted text; future holding is O-1.
- Finance: value date vs recorded date (Phase 1 [PRO]).
- Audit is a capability (BDR-09). **[EXISTS]** the as-is report found that in code Audit consumes no events (requires verification).

---

## 23. Technical direction

- Modular monolith, hexagonal layering per repository rules.
- One DB per organisation for business data (D-164).
- **Reliability per contract:**
  - accepted contracts keep their own mechanisms (D-257 outbox → inbox; D-210 §6);
  - **[EXISTS]** outbox/inbox infrastructure is available for new contracts. **Using it is a per-contract decision, not a universal rule.**
- **Frontend:** Vue 3, TypeScript, Tailwind 4, Inertia 2; one portal; read contracts only; no screen before its contract (Principal decision P-14).
- **Push notifications:** new infrastructure (no package present); only after N-2 and L-2.

---

## 24. Open business decisions

| # | Question |
|---|---|
| B-1 | return for completion, amendment or withdrawal after submission |
| B-2 | may the rules mark verification or recommendation "not required" (MBR-041 vs D-1a, D-218 (3)) |
| B-3 | applications without an account (assisted / paper) |
| B-4 | selectable unit levels; a wanted unit that does not exist |
| B-5 | directory fields; opt-in listing |
| B-6 | directory scope vs forum visibility |
| B-7 | external card verification |
| N-1 | who receives forum notifications (members only, or all readers) |
| N-2 | channel defaults (§15.3 A/B/C) |
| F-1 | central fees with authorised unit variations |
| F-3 | obligation belongs to the person only, or also a unit treasury |
| F-4 | periods, due dates, grace, arrears arrangement (D-132 A/B per organisation) |
| F-5 | waivers, exemptions, refunds |
| F-6 | payment methods (record-only first?) |
| F-7 | mandatory reports; receipt content |
| F-8 | "struck off for non-payment" (D-217 open question) |
| X-3 | owner of Events & Calendar |

*F-2 (who adopts fee rules) is answered by D-220: Governance (rules on file).*

## 25. Open architectural decisions

| # | Decision | Options |
|---|---|---|
| A-1 | application procedure ownership | split Membership/Governance [PRO] · all Membership |
| ~~A-2~~ | acting responsibility | **decided D-291:** rule or designation; D-167 unchanged (the Governance model stays [PRO]) |
| A-2b | offer a coverage-rule template | yes · no |
| A-4 | placement-change request owner | Organisation [PRO] · Membership |
| A-5 (narrowed) | **routing to Communication is accepted (D-158 §4).** Open: are in-app records, read state and preferences Communication records? | yes, Communication [PRO, the reading most consistent with D-158] · another home (would need a reason against D-158) |
| A-6 | Finance ↔ Membership | evidence only after the D-132 act [PRO] · other |
| A-7 | Finance position relative to D-266 | **Principal's call; no recommendation** |
| A-8 | future-dated transfers (O-1) | held request [PRO] · same-date only |
| A-9 | record the [AGR] rules of 2026-11-17 as D-numbers | yes [PRO] · keep in brainstorming |
| Q-BR5 | does BR-5 bind the PublicDigit contexts, and does it prohibit explicit request ports? | clarify. **[PRO] interim reading (CH-35):** while Q-BR5 is open, it should not by itself block an explicit request contract that a tactical design proposes. Equally, such a request is **not** evidence that event subscriptions are approved. |
| X-8 | legacy application, fee, newsletter and FeePaid code, **wired into live controllers, routes and event listeners** (§4.2): freeze as behavioural reference (as D-144 did for committees) · retire · keep. **A transition decision, not a clean-up (CH-34):** before deciding, inventory the live behaviour (routes, screens, listeners, jobs, users who depend on it) and state the coexistence or retirement path. Nothing is frozen, deleted or changed without the Principal. | Principal |
| Q-158 | confirm the current D-158 design text (`22929c16…`) as the accepted text; its accepted version (`8b2be45d…`) is not in Git (§26 R-9) | Principal / ARB |
| Q-207 | does D-207's last bullet ("no new Membership → Organisation contract") bind only the applicant clarification? (§20.1) | clarify |
| G-1 … G-3 | admission-act message schema; how Organisation consumes the `place-member` answer; retention of the requested unit when placement is `Undetermined` (§20.0.1) | S4 tactical design; G-3 may need a decision under Q-207 |

---

## 26. Contradictions and risks

### 26.1 Contradictions (status per row: C-1 resolved by D-291; three open; three settled in the text; CH-28, CH-37)

| # | Brainstorming | Ratified | Status |
|---|---|---|---|
| C-1 | MBR-013, 047 … 049: higher committee by default | D-167 (amending D-145) | **resolved: D-291** |
| C-2 | MBR-044: automatic placement | D-172, D-154 (2), D-114 | open; valid where designation includes placement |
| C-3 | ME-002 default | D-158 §4 row "Members who opted in" | open → N-2 |
| C-4 | S11 rows Organisation → Membership, Membership → Forum | D-210 §4 | rows not adopted |
| C-5 | Audit as a context; Forum/Newsletter names | BDR-09; D-214 names | ratified names used |
| C-6 | Finance scope "agreed", Phase 1 first | D-214 table [DEF]; D-146; D-163; D-266 | open → A-7, A-9 |
| C-7 | "geography-based platform" | D-80, D-100, D-147 | D-100 wording used |

### 26.2 Risks

| # | Risk | Mitigation |
|---|---|---|
| R-1 | [AGR] rules unrecorded → divergent interpretations | A-9 |
| R-2 | acting responsibility built as a hierarchy shortcut | D-291 forbids it; S3 tests must prove `Undetermined` without a rule or designation |
| R-3 | special-category data exposure | L-1 … L-4 before design is final |
| R-4 | notification volume | per-forum/channel controls |
| R-5 | Finance designed before F-questions | Finance tactical design waits |
| R-6 | fixed essential stages vs organisation's rules | B-2 |
| R-7 | **legacy code extended as if it were the target model** (applications, fees, newsletter, FeePaid listeners, legacy Governance). **Higher than stated in Rev 1.1:** it is wired into live controllers, routes and event listeners (§4.2), so it is in use, not dormant | X-8; never reuse without a decision |
| R-8 | BR-5 ambiguity | Q-BR5 |
| R-9 | **fingerprint differences, classified by content comparison (Rev 1.2):**<br>- **D-214 baseline** (`a292bb4a…` recorded = commit `99dad696b`; now `908d734f…`): three later commits add only "Change-control note" blocks (D-217/D-218, D-220, D-223 … D-225), each saying "No boundary or ownership changes", **no line removed** → **append-only status updates**;<br>- **Product Principles** (`19f38768…` = `c8326beff`; now `0465df57…` = `5bd25c463`): principle 0's "How levels 2 and 3 meet" and principle 8's resignation bullet replaced **exactly as D-220 (2) and (3) order** → **decision-ordered change, meaning set by D-220**;<br>- **M-TDD-01** (`56c78409…` = `99dad696b`; now `8863c22a…` = `83efc5bfa`): **16 lines added, 0 removed**, the 2026-11-13 status note → **append-only**;<br>- **D-158 design** (`8b2be45d…` recorded): **not in Git history**; the first commit `99dad696b` already has `22929c16…`, with status lines (acceptance act §4: "only status lines and a closing status note were added … They change no meaning") and amendment notes citing D-161, D-167, D-168, D-171 → **unresolved: the accepted version cannot be reconstructed**; the visible additions are attributable to later decisions, but an unmarked body change cannot be excluded | baseline, principles, M-TDD-01: re-record at the next acceptance act (D-173 change control). **D-158: Principal / ARB to confirm the current text as the accepted text** (Q-158) |

---

## 27. Dependencies, sequence and authorisation (Finding 7)

### 27.1 The accepted implementation sequence (D-266, D-269): unchanged

```mermaid
flowchart LR
  S2["S2 Membership - complete"] --> S3["S3 Governance"]
  S3 --> S4["S4 Organisation"]
  S4 --> S5["S5 Membership Forum"]
  S5 --> S6["S6 Newsletter"]
  S31["S3-1 Governance - parallel with S2, D-269"] -.-> S3
  GEO["Reference Geography production readiness D-267 P-1 to P-5 - parallel"]
```
*Diagram 11: the only implementation sequence in force. It sets order only and authorises no slice (D-266).*

### 27.2 Distinctions

| Kind | Content |
|---|---|
| **Architecture dependencies** | Forum and Newsletter need K-4 (S4) and T-1/K-7 (S3); applications need AuthorityCheck act kinds (S3); transfers need the Organisation calendar (S4); notifications need Forum (S5) and A-5 |
| **Design prerequisites** | A-1, B-1, B-2 (applications; C-1/A-2 decided D-291, A-2b open); N-1, N-2, A-5 (notifications); PBDIGIT-347 Q-D1 … Q-D5 (forum widening); F-1 … F-8, D-132 ARB act (Finance) |
| **Implementation sequence** | D-266 only (Diagram 11) |
| **Production readiness** | Geography D-267 P-1 … P-5; [LQ] items; D-210 (4) launch items |
| **Implementation authorisation** | **none here.** Each slice needs an EP-01-approved plan. **Finance: none, and no position in the sequence until A-7.** |

**Finance as a separate proposed workstream:** strategic scope recording (A-9) → open business questions (F-1 … F-8) → the D-132 ARB act → Finance tactical design → review → release decision (D-146/D-163 change) → a sequence position (A-7). **None of these steps is scheduled.**

### 27.3 The four focus areas: correct direction

| Area | Correct approach | Waiting for |
|---|---|---|
| **Membership** | finish S2 on the ledger; applications as a separate Membership aggregate (D-2) with AuthorityCheck per step; admission + placement via D-210 §6 | A-1, B-1, B-2, X-8 (C-1/A-2 decided D-291) |
| **Membership forum** | Deliberation per D-158 with T-1 and K-4/T-2; moderation; later notification request | S3, S4; PBDIGIT-347; N-1, N-2, A-5 |
| **Newsletter** | Communication per D-158/D-213/T-4: designated editors, audience snapshot at one τ, per-series opt-out, mail ACL; the legacy newsletter stays legacy | S3, S4; [LQ] D-151 |
| **Geographic context** | Reference Geography production readiness only (D-267 P-1 … P-5); **no new strategic discovery, no redesign**; never placement from addresses or legacy `residence_geo_unit_id` | see the D-267 status table, §27.4 |

---

### 27.4 Development status (updated 2026-11-18, Revision 1.3; CH-33)

The living status is `docs/publicdigit/DEVELOPMENT-STATUS.md`. This section records only what changes the architecture's reading. **The Revision 1.2.1 table (as of 2026-11-17) is superseded by:**

| Area | As of 2026-11-18 |
|---|---|
| **Membership S2** (lifecycle after admission) | **ACCEPTED WITH CONDITIONS (D-287).** Proof obligations P-O-1 … P-O-5 open (PBDIGIT-385). **Not production-ready.** **The application journey (§10) is not designed; no route reaches the new ledger.** |
| **P-2 migration-approval control** | **control ACCEPTED (D-288). The production baseline is NOT signed; production migrations stay LOCKED.** The two are separate controls. |
| **Production environments** | **D-289:** Election is the live production system; Membership is in development. All central migrations share one central database, so feature status does not prove schema absence. |
| **P-1, P-3, P-4, P-5** | unchanged: open (P-4, P-5 later) |
| **Governance S3-1** | plan **approved (D-278)** with D-276 (`UnitsAsAt`, interim root unit only), D-277 (`…/Organisational/` beside the frozen legacy code) and D-280 (root-unit identity derived from the organisation id). **S3-1a needs the Principal's explicit go; not started.** |
| **Legacy screens** | PBDIGIT-368 / PBDIGIT-383: debug and unauthenticated routes removed (D-279, D-281 … D-283); legacy committee screens hardened and URL-scoped (D-284 … D-286). **This hardening is not the X-8 disposition**, which stays open. |
| **Business baseline** | this document: working reference (D-290). |
| **Acting responsibility** | **D-291:** a higher committee acts only by an adopted rule or a designation (D-167 unchanged) |

**Order:** D-266 / D-269 unchanged; D-267 readiness work runs in parallel.

## 28. Principal DDD review checklist

- [ ] D-quotations in §10.4, §12.3, §15.2, §20.1 match the record
- [x] C-1 / A-2: reading under D-167 accepted (**D-291**, 2026-11-18); D-167 unchanged
- [ ] C-2: MBR-044 limited by D-172 accepted?
- [ ] C-3 / N-2: option A, B or C? N-1 recipients?
- [ ] C-6 / A-7 / A-9: Finance scope recorded? position in the sequence?
- [ ] §20: option B (accepted mechanism) confirmed; Revision 1's process manager withdrawn?
- [ ] §20.0.1: "one request" = one **logical** authority request, two act kinds, two outcomes (not one indivisible decision); invocation and transport left to the tactical contract? Gaps G-1 … G-3 accepted as S4 design items?
- [ ] Q-207 and Q-158 clarifications?
- [ ] §15.4: forum-notification routing to Communication treated as accepted (D-158 §4), with A-5 narrowed?
- [ ] Q-BR5 clarified?
- [ ] X-8 legacy code disposition?
- [ ] §18.1 per-operation concerns acceptable as a proposal?
- [ ] L-1 … L-4 assigned to counsel per jurisdiction?
- [ ] Diagrams consistent with text (11 diagrams parsed, Mermaid 11.4.1)?
- [ ] Anything presented as ratified that is not?

**Final status: DRAFT — NOT RATIFIED. No implementation authorised.**
