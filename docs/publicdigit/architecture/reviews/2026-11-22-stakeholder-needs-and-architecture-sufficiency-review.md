# Stakeholder needs and architecture sufficiency review (Session C)

| | |
|---|---|
| **Date** | 2026-11-22 |
| **Commission** | "Session C — Stakeholder Needs and Architecture Sufficiency Review" (the Principal) |
| **Reviewer** | Claude (Opus 5.5), Session C, acting as Principal DDD architect and requirements engineer. **Not independent** of the Session C backlog (PBDIGIT-400 … 408) and Forum package it cites. |
| **Repository** | branch `election-flow-updated`, HEAD `991d878f8` (Session A's PBDIGIT-400 commits, D-337 … D-349 recorded, next free D-350). 19 `git status` entries, all from other sessions; Session A has PBDIGIT-399 work in progress (`PostgresGovernanceStore.php`, `PostgresCommitFailureTest.php`). |
| **Mode** | read-only analysis. **One file created (this report). No code, migration, contract, decision, backlog status or Git history changed. No commit.** No test was run. |
| **Authority** | none; it identifies and recommends. |
| **Labels** | [V] verified this session (path:line) · [R] reported by a record · [I] inferred · [P] proposed · [U] unverified · **NE = not evidenced in the reviewed repository** |

**Status vocabulary used for capabilities (never collapsed):**
1. accepted design;
2. specified;
3. implementation authorised;
4. implemented;
5. test verified;
6. independently reviewed;
7. Principal accepted;
8. production authorised.

---

## 0. Disagreements and clarifications (written first)

| # | The commission says | Position |
|---|---|---|
| **S-1** | Stakeholder A is the "**organisation owner**" | **PublicDigit deliberately has no organisation owner with standing authority.** Authority belongs to whatever body or office the organisation's rules or a designation make competent; otherwise the act waits (D-167, D-291). An "owner" persona risks reintroducing exactly the admin-has-all-power model the architecture removed. **This review uses "the organisation's competent bodies and their designated officers" (persona A)** and notes where a single person (founding registrar D-148, platform contacts D-174) has a defined, limited role. |
| **S-2** | Stakeholder B is the "PublicDigit platform owner" | **Three distinct service-provider roles are decided** (D-311): the **Owner** (D-313), **Administrators**, and **PublicDigit Governance Engineers** (D-315). None holds organisational authority. This review treats them separately. |
| **S-3** | Commit, guide, backlog | Your standing instruction says commit each step; **this commission forbids commits and new backlog items without approval, and it wins.** No developer guide (no code). Proposed backlog items are listed in §VIII for approval, not created. |
| **S-4** | "Stakeholder needs" | **No stakeholder research exists in the repository** [V: searched for interviews, personas, user research; only the Principal's own practical knowledge ([PK]) and decisions]. Every "need" below is therefore either **evidenced** (by an accepted decision or requirement) or **inferred** (architecture analysis plus party-digitalisation practice), and is labelled so. Part X lists what must be validated with real people. |

---

## Part I: Executive assessment

**Overall sufficiency.**
- **The architecture is sufficient in principle and insufficient in fact.**
- The design answers the hardest legitimacy questions unusually well:
  - who may act (Governance, D-167, D-291);
  - who is a member (Membership ledger);
  - who belongs where (Organisation);
  - platform staff never get organisational authority or content access by default (D-166, D-311).
- But for each stakeholder, **the everyday journeys are either not built or not designed.** No member can see their own membership. No organisation can onboard its existing structure or members. No platform operator has recovery, monitoring or exit procedures.

**Strongest existing capabilities:**
1. **Legitimacy model.**
   - No assumed authority (D-167); hierarchy grants nothing (D-291).
   - Governance organs, offices, tenures and resolutions: implemented and accepted for development and test (D-295, D-328, D-340).
2. **Membership truth.**
   - An append-only ledger with standing as known at τ (D-287).
   - Historical import rules that never invent evidence (D-341 … D-346).
3. **Tenant isolation and staff restraint.**
   - One connection per organisation (D-222, D-235).
   - Staff content access only by a per-case grant from the organisation, recorded and reported (D-166).
4. **Reference Geography:** built and closed by design (D-267).

**Most important gaps:**
1. **Members cannot see or understand their own standing.** There is no read contract (Revision 1.3 §16: "My Membership … none for the UI (D-236)"), and the identity link (I-4) is not built.
2. **Joining and onboarding cannot happen in the new model.** No import or application journey; who records an existing ward tree is undecided (P-14); import policies are open.
3. **No general route to challenge an organisational decision.** Contestation is election-scoped (`Contestation/Domain/Challenge/ElectionId.php`) [V]. A moderation challenge "waits" with no reviewer by default (D-167). The membership-exclusion route is outstanding (D-212).
4. **Platform operations are unready for production:**
   - account recovery (ID-08 `NOT_ANALYSED`);
   - monitoring (QA-09 `NOT_ANALYSED`);
   - restore drills (PBDIGIT-351 not authorised);
   - an unsigned migration baseline (D-288);
   - no initial Owner (O-1).
5. **Organisation lifecycle and exit:** suspension, closure, leaving the platform, data export and portability are **NE**. Register PL-12 is `NOT_ANALYSED`.

**Most important cross-stakeholder conflicts:**
- **Organisational authority over members vs. member protection:** the challenge route gap (point 3 above).
- **Data retention vs. "history never deleted" vs. erasure rights:** counsel questions L-3, L-4 and P-4 Q6 are open.

**Sufficient for the next accepted stage (D-266)?**
- **Yes for S3-1d and I-4:** both are designed, decided (D-347, D-348) and independent of the stakeholder gaps.
- **Not yet for S4 and the membership entry route:** P-14, placement authority and the import policies are open.

**Production readiness?** **No.** It cannot be claimed (Part III, Part VII Critical items).

---

## Part II: Persona A, the organisation's competent bodies and designated officers

| Area | Need (E = evidenced, I = inferred) | Existing provision | Evidence | Status (1–8) | Gap |
|---|---|---|---|---|---|
| **A1 establishment** | represent the organisation and its founding authority (E: D-148) | founding application; registrar from evidence; platform registry `pending → provisioning` | D-148, D-175, D-185; PL-08 "ACCEPTED as an evidence slice" [R]; `ServedOrganisation.php` [V] | 1, 4 (slice); not 8 | **filed rules** representation: D-338 decides rule-making competence is a rule type; Q-RC-2 … 5 open; PBDIGIT-395 discovery only |
| A1 jurisdiction and scope | state where it operates (I) | units by the organisation; official geography only labels them later (D-147, P-5) | D-80, D-147 | 1 | release 1 has no geographic scope beyond units (by design) |
| A1 own vs platform authority | never confused (E: D-166, D-311) | per-case content grants; service-operation grant | D-166, D-174; `ServiceOperationGrant.php` [V] | 1; 4 for the service grant | **content case-grant mechanism: NE in code** |
| **A2 structure** | create and maintain units and hierarchy (E: D-114, D-154) | Organisation S4 | PBDIGIT-403 | 1, 2 partly | **not built** (one file [V]); **existing-tree registration undecided (P-14)**; re-parenting undecided (P-10); closing deferred (D-349) |
| A2 conflicting structures | no overlapping or duplicate units (I) | invariants in the proposed tactical model (C-1, C-2) | tactical model :1428-1429 (PROPOSED) | design proposal only | S4 design |
| A2 official geography changes | units unaffected unless the organisation decides (E) | `CoverageReviewNeeded`; nobody moved | M-TDD-01 §9 | 1 (later release) | later release |
| **A3 membership administration** | receive applications, import registers (E: D-341 … D-346) | ledger after admission; rules for import | D-287; D-341 … D-346 | 1, 4 (ledger), 7 (S2 with conditions) | **no entry route** (no import handler, no application journey: PBDIGIT-401, 402); **import policies open** (attester, evidence, duplicates, bad rows, D-160 scope) |
| A3 standing, suspension, lapse, termination | (E: D-177) | Renew, Suspend, Restore, Resign, Death, Exclusion push | D-177, D-287 | 4, 5 [R], 7 | admin screens frozen (legacy, D-331); new admin experience blocked (MX-04) |
| A3 correct without rewriting history | (E: RA §9, D-206) | Correct, Void (reported, challengeable), Annul (push) | D-206 | 4, 5 [R] | a Void is "challengeable", but the challenge route is not built (see A4) |
| A3 placement | (E: D-172, D-341, D-344) | default root; official placement by an act (S4) | D-172, D-344 | 1 | S4; **placement authority** (C-2 template), Q-207 for G-3 |
| **A4 offices, mandates, terms, resolutions** | (E: D-157) | Governance S3-1a/b/c | D-295, D-328, D-340 | 4, 5, 6, 7 (dev/test) | **AuthorityCheck, T-1, K-7 not built** (S3-1d, D-347); delegation deferred (S3-2) |
| A4 who may decide | (E: D-167, D-291) | AuthorityCheck (designed) | D-157 §6.2, D-216 | 1, 2 | not built (S3-1d) |
| **A4 challenges and adjudication** | contest organisational decisions (I, strongly; E for elections) | Contestation + Adjudication **for elections**; D-53 moderation review waits (D-167); D-212 exclusion route outstanding | `Contestation/Domain/Challenge/ElectionId.php` [V]; D-53, D-167, D-212 | elections: 4; others: **NE** | **architectural / requirements gap** (SN-07) |
| A4 demonstrate legitimacy | show who decided, on which basis (E: D-148, D-157) | each act stores its basis; DecisionLog | S3-1c (D-340) | 4, 7 (dev/test) | **no organisation-facing audit view**; Audit scope open (Q-BR5) |
| **A5 communication, deliberation** | publish officially; deliberate (E: D-58, D-150) | Communication and Deliberation designed | D-158, D-210, D-213 | 1, 2 | not built (S5, S6); legacy newsletter frozen (D-310, D-312) |
| A5 who receives | (E: D-213) | K-4 ∩ K-7 ∪ T-2, minus opt-outs | M-TDD-01 §7 | 1 | S4, S6 |
| **A6 finance** | fees, payments, receipts (E: D-220 narrow; FIN-01) | legacy fees live; new Finance not designed | register FIN-01 … 03; D-331 | legacy only | **requirements gap** (A-7, F-1 … F-8 decisions) |
| A6 finance vs membership | Finance never decides membership (E: D-220) | "struck off for non-payment" undecided (MEM-17) | D-220; MEM-17 | 1 | decision |

**A7 outcome:**
- **What the organisation can do today, in the new model:** have its committees, offices and terms recorded by a registrar (development and test only).
- **What it cannot yet do:**
  - onboard its existing members or wards;
  - admit applicants;
  - place members;
  - publish or deliberate;
  - manage finances in the new model;
  - give its members a way to challenge decisions other than elections.

---

## Part III: Persona B, the service-provider roles (Owner, Administrator, Governance Engineer)

| Area | Need | Existing provision | Evidence | Status | Gap |
|---|---|---|---|---|---|
| **B1 onboarding** | verify the counterparty, provision, isolate (E: D-175, D-185) | registry statuses; routing; isolation | D-222, D-235; PBDIGIT-345 | 4, 7 ("not production-ready") | onboarding of **existing** structure and members: P-14, PBDIGIT-401 |
| B1 lifecycle: inactive or leaving | suspend, close, exit (I) | **NE** | register PL-12 `NOT_ANALYSED` [V] | — | **requirements gap** (SN-12) |
| B1 support without authority | (E: D-166, D-174) | technical-operations grant; per-case content grants; platform contacts | D-166, D-174; `ServiceOperationGrant.php` [V] | 1; 4 partly | **case-grant recording and reporting: NE in code** |
| **B2 authentication** | secure sign-in (E: XD-3) | legacy login; social sign-in removed | PBDIGIT-340 (commits `955380667`, `754144edb`) [R] | 4 | ID-07 acceptance pending |
| B2 account ↔ organisation person | (E: D-200, D-348) | claims I-1 … I-3 (dev/test, D-327); I-4 plan approved (D-348) | register ID-02 … ID-05 | 4 (I-1 … I-3); I-4: 1, 2 | **I-4 not built**; e-mail matching still to be removed (ID-06, PBDIGIT-341) |
| B2 recovery, compromised accounts | (I, essential) | **NE** | ID-08 `NOT_ANALYSED` [V] | — | **requirements gap** (SN-13) |
| **B3 privacy and isolation** | no cross-organisation leaks (E: D-222) | per-organisation connection; ratchet guards | D-222; `ArchitectureRatchetTest` A-5 [R] | 4, 5 | special-category data (L-1), retention (L-3, L-4): counsel |
| B3 incident detection and response | (I) | proof-obligation register mentions incidents | `2026-11-11-platform-proof-obligation-register.md` [V, filename match only] | — | **operational procedure NE** (SN-14) |
| **B4 reliability** | events, retries, recovery (E: D-333) | outbox, idempotent receivers; relay | D-333, D-340 | 4, 5, 7 (dev/test) | failed COMMIT (PBDIGIT-399, in progress by Session A [V: untracked test]); outbox same-second delay (PBDIGIT-350) |
| B4 backup and disaster recovery | (E: go-live blocker) | — | PBDIGIT-351 "not authorised" | — | **operational gap** |
| B4 monitoring | (E: D-210 (4) [EXT]) | — | QA-09 `NOT_ANALYSED` | — | **operational gap** |
| **B5 role governance** | who may do what at platform level (E: D-311 … D-326) | the roles decided | D-311 … D-326 | 1, 2 | **not implemented** (PL-14); initial Owner and bootstrap open (O-1) |
| B5 organisation ↔ platform disputes | (I) | Owner disputes only (D-318, D-321, D-324, D-326) | record | 1 (Owner only) | **organisation–platform disputes NE** (SN-18) |
| B5 platform policy change | (I) | — | **NE** | — | requirements gap (SN-19) |
| **B6 retention, archive, deletion** | (E: L-3, L-4, COM-03) | "append-only, never deleted" model | RA; D-202 | 1 | **legal and Principal decisions open** (SN-17) |
| B6 migrations and upgrades | (E: D-288) | approval control accepted; baseline unsigned | D-288, D-289 | 7 (control) | **production locked** |
| B6 export and portability | (I, essential for trust) | **NE** | — | — | **requirements gap** (SN-12) |

**B7 outcome:**
- **Safe to operate today:** development and test only.
- **The design protects organisations from the platform:** no authority by role (D-311 (4)); content access only by a per-case grant (D-166).
- **The operational capabilities a provider needs are missing:**
  - account recovery;
  - incident handling;
  - monitoring;
  - restore;
  - organisation exit and export;
  - the Owner bootstrap.

---

## Part IV: Persona C, members (applicants, members in good standing, suspended, lapsed, former)

| Area | Need | Existing provision | Evidence | Status | Gap |
|---|---|---|---|---|---|
| **C1 joining** | apply, know it was received (E: Revision 1.3 §10) | not designed | MEM-07 `NEEDS_BUSINESS_DECISION` | — | A-1, B-1, B-2 (PBDIGIT-402) |
| C1 identity verification | (I) | — | ID-09 `NOT_ANALYSED` | — | requirements gap |
| C1 account ↔ membership | (E: D-348) | I-4 plan approved | D-348 | 1, 2 | not built |
| C1 correct personal data | (E: D-101 person profile is the organisation's) | — | D-101 | 1 | **member-initiated correction request NE** (SN-22) |
| C1 duplicates | (E: Identity merge, I-TDD-02 §18) | merge notices designed | D-200 [R] | 1 | import duplicates policy open |
| **C2 status transparency** | see standing, placement, history (E: D-218 principle 5) | — | Revision 1.3 §16 table: "none for the UI" [V] | — | **no read contract** (MEM-12; blocked by I-4) (SN-20) |
| C2 confirmed vs supplied placement | (E: D-341, D-344) | two dimensions defined | PBDIGIT-403 S4-f | 1 (design) | S4 |
| C2 "why did I lose a right?" | (E: D-218 "principle 5 test") | basis stored with every fact | D-157 §6.2, D-148 | 1 | **read contracts must expose basis** (SN-21) |
| **C3 rights and participation** | read and post per rules (E: D-152, D-161, D-168, D-347) | designed | M-TDD-01 §8 | 1, 2 | S5; S3-1d (K-7) |
| C3 who moderates | (E: D-150) | T-1 coverage, no holder identity shown (T1-7) | D-216 | 1 | members can't see who moderates by design; **[PD] whether to show moderator names** (SN-30) |
| C3 newsletters | (E: D-151, D-213) | per-series opt-out | D-151 | 1 | S6; counsel |
| **C4 challenge and correction** | contest membership decisions (I, strongly) | D-71 (a challenge changes nothing pending); Void "challengeable" (D-206); D-212 route outstanding | record | partial design | **no member challenge route outside elections** (SN-07, SN-23) |
| C4 see the status of a challenge | (I) | — | **NE** | — | follows SN-23 |
| **C5 trust** | know who decided and why (E) | basis on every act | D-148, D-157 | 1, 4 | visible only once read contracts exist |
| C5 privacy from other organisations | (E: D-222, D-101) | isolation | D-222 | 4, 5 | — |
| C5 platform cannot change my rights | (E: D-166, D-311) | no authority by role; recorded case grants | D-166, D-311 | 1 | case-grant reporting NE in code |
| **C6 accessibility** | usable by non-experts, on mobile (I; E for the target) | WCAG 2.2 AA target, "claimed only per audited page" | `publicdigit-frontend-architecture-baseline.md:60` [V]; `developer_guide/ACCESSIBILITY_CHECKLIST.md` [V] | partial | mobile responsiveness 50 % (CLAUDE.md status table) [V]; **no audit evidence for member journeys (none built)** |
| C6 language | (E: Nepali translations exist) | i18n with Nepali | `developer_guide/NEPALI_TRANSLATION_IMPROVEMENTS.md` [V] | 4 (legacy UI) | localisation policy NE |
| **C7 former members** | see their history (E: Revision 1.3 §10.5) | — | MEM-11, X-7 open | — | decision |

**C7 outcome:**
- **What members can do in the new model today:** nothing, because no member-facing journey exists.
- **What the architecture already guarantees them on paper:**
  - their rights follow written rules, never an admin's whim;
  - refusals are never shown as "not a member";
  - their history is not rewritten;
  - other organisations and platform staff cannot see their data without recorded grants.

---

## Part V: Cross-stakeholder analysis

| Conflict | Stakeholders | Legitimate interests | Contexts | Current rule | Resolved? |
|---|---|---|---|---|---|
| **Authority over members vs. protection** | A ↔ C | the organisation must govern its register; members need protection from arbitrary decisions | Governance, Membership, Contestation, Adjudication | no assumed authority (D-167); every act has a basis; D-71; D-212 outstanding | **partly:** authority is constrained, but **no review route outside elections** (SN-07) → **Principal + ARB** |
| **Support access vs. independence and privacy** | B ↔ A, C | the provider must fix problems; organisations and members need confidentiality | Platform, all | per-case content grants, recorded and reported (D-166, D-174) | **resolved in design**; implementation NE |
| **Publication vs. reliable member access** | A ↔ C | official reach vs. consent and opt-out | Communication, Organisation | per-series opt-out; formal notices not suppressed (D-151); counsel (COM-03) | **design resolved; legal open** |
| **Structure change vs. historical continuity** | A ↔ C | restructure vs. stable history and access | Organisation, Deliberation | derived fallbacks (D-13); append-only; closing deferred (D-349) | **resolved for release 1** by deferral |
| **Uniform platform security vs. organisation rules** | B ↔ A | consistent controls vs. organisational autonomy | Platform, Organisation | workspace access is the organisation's fact; Authorization enforces it (D-104) | **resolved in design** |
| **Retention / "never deleted" vs. erasure** | A, B ↔ C | evidence and legitimacy vs. privacy rights | all | append-only model; L-3, L-4, P-4 Q6 open | **unresolved → counsel + Principal** (SN-17) |
| **Party membership as sensitive data vs. visibility** | A ↔ C | the organisation needs a register and directory; members need discretion | Organisation, Membership | L-1; B-5 directory open | **unresolved → counsel + Principal** |

---

## Part VI: Consolidated gap register

| ID | Stakeholder | Need | Existing provision | Evidence | Gap | Risk | Classification | Recommendation | Decision owner |
|---|---|---|---|---|---|---|---|---|---|
| SN-01 | A | onboard existing wards | none | P-14 open; ORG-09 | who records the existing tree | onboarding blocked | Unresolved Principal decision | decide P-14 | Principal |
| SN-02 | A | represent filed rules (statutes) | D-338 rule types; Q-RC-2 … 5 open | PBDIGIT-395 | rule representation not designed | legitimacy of acts unverifiable | Requirements gap | continue PBDIGIT-395 discovery when authorised | Principal / ARB |
| SN-03 | A | create and maintain units | S4 design | PBDIGIT-403 | not built | no structure | Implementation gap | S4 per D-266 | — |
| SN-04 | A, C | admit and import members | ledger only | PBDIGIT-401, 402 | no entry route; policies open | no members | Unresolved business decision + implementation gap | decide import policies; then plans | Principal |
| SN-05 | A | administer by competence | MX-04 planned | register MX-04 | blocked by read contracts and authority | legacy screens used meanwhile (frozen, D-331) | Implementation gap | after S3-1d, S4 | — |
| SN-06 | A | know who may decide | AuthorityCheck designed | D-347 | S3-1d not built | — | Implementation gap | authorise S3-1d | Principal |
| **SN-07** | A, C | **challenge organisational decisions (not only elections)** | Contestation election-scoped; D-53 / D-167 waits; D-212 outstanding | `ElectionId.php` [V]; record | **no general challenge and review route** | arbitrary or unreviewable exclusions; legitimacy and legal exposure | **Architectural / requirements gap** | discovery: should Contestation and Adjudication generalise beyond elections? | **Principal + ARB** |
| SN-08 | A | fees, payments | legacy only | FIN-01 | new Finance undesigned | dues tied to rights unresolved (MEM-17) | Requirements gap | Finance discovery after S6 or per A-7 | Principal |
| SN-09 | A | demonstrate legitimacy (audit view) | DecisionLog, bases | D-340 | no organisation-facing audit view; Q-BR5 | disputes unresolvable from evidence | Requirements gap | decide Q-BR5; design read contracts | Principal |
| SN-10 | B | Owner bootstrap, roles | decided D-311 … D-326 | PL-14 | not implemented; O-1 open | no legitimate platform authority | Unresolved Principal decision + implementation | decide O-1 | Principal |
| SN-11 | B, A | recorded content case grants | D-166, D-174 | design | **NE in code** | silent staff access possible outside the design | Implementation / verification gap | verify; story if missing | ARB / planning |
| **SN-12** | B, A | **organisation suspension, closure, exit, export, portability** | none | PL-12 `NOT_ANALYSED` | not analysed | lock-in; unlawful retention; no exit path | **Requirements gap** | discovery | Principal |
| **SN-13** | B, C | **account recovery, compromised accounts** | none | ID-08 `NOT_ANALYSED` | not analysed | takeover; locked-out members | **Requirements gap** | discovery before production | Principal / ARB |
| SN-14 | B | incident detection and response | review mentions | proof-obligation register | procedure NE | undetected breaches | Operational readiness gap | operational design | Principal |
| SN-15 | B | backups, restore | none | PBDIGIT-351 | not authorised | data loss | Operational readiness gap | authorise PBDIGIT-351 | Principal |
| SN-16 | B | monitoring | none | QA-09 | not analysed | stuck executions unseen | Operational readiness gap | PBDIGIT-408 O-4 | Principal |
| SN-17 | all | retention, deletion, erasure | append-only | L-3, L-4, P-4 Q6 | legal answers missing | non-compliance | Unresolved legal / Principal decision | commission counsel | Principal + counsel |
| SN-18 | B, A | organisation ↔ platform disputes | Owner-only dispute rules | D-318 … D-326 | NE | no remedy for organisations | Requirements gap | include in service terms discovery | Principal |
| SN-19 | B, A | platform policy changes | — | NE | NE | unilateral changes undermine trust | Requirements gap | service-terms governance | Principal |
| SN-20 | C | see own membership | — | Revision 1.3 §16 | no read contract; I-4 | members uninformed | Implementation gap (contract) | MEM-12 after I-4 | — |
| SN-21 | C | see why a right changed | bases stored | D-218 | read contracts must expose basis | opaque decisions | Contract gap | include "basis" in MEM-12 / S4-f contracts | ARB |
| SN-22 | C | request correction of own data | profile (D-101); Correct / Void by recorder | D-101, D-206 | no member-initiated request | errors persist | Requirements gap | design with MEM-12 | Principal |
| SN-23 | C | challenge membership decisions | D-71; D-212 outstanding | record | as SN-07 | as SN-07 | Architectural gap | with SN-07 | Principal + ARB |
| SN-24 | C, B | identity verification | — | ID-09 | not analysed | impersonation | Requirements gap | discovery | Principal |
| SN-25 | C | former members' history | — | MEM-11, X-7 | decision open | no access to own history | Unresolved decision | decide X-7 | Principal |
| SN-26 | C | notifications | — | N-1, N-2, A-5 | decisions open | missed obligations | Unresolved decision | decide with S5 | Principal |
| SN-27 | C | accessible, mobile, multilingual | WCAG 2.2 AA target; Nepali i18n | frontend baseline :60 | no audited member journey; mobile 50 % | exclusion of members | Verification gap | audit each journey as built | Session B |
| SN-28 | A, C | special-category data handling | L-1 | Revision 1.3 §18.4 | counsel | unlawful processing | Unresolved legal decision | counsel (P-4) | Principal + counsel |
| SN-29 | B | production database baseline | control accepted | D-288 | unsigned | no production | Operational readiness gap | signing scope | Principal |
| SN-30 | C | know who moderates | T-1 hides holder identity (T1-7) | D-216 | show moderator names to members? | distrust of anonymous moderation | Unresolved product decision | decide before S5 | Principal |

---

## Part VII: Prioritised recommendations

| Priority | Items | Basis |
|---|---|---|
| **Critical** (legitimacy, security, data integrity, essential rights) | **SN-07 / SN-23** (no route to challenge organisational and membership decisions); **SN-13** (account recovery); **SN-17, SN-28** (retention, special-category data); **SN-10, SN-14, SN-15, SN-29** (production gates) | without these, decisions can be unreviewable, accounts unrecoverable and data handling unlawful. **All block production, not development.** |
| **High** (blocks a major journey) | SN-01, SN-04 (onboarding, entry); SN-20, SN-21 (member transparency); SN-06 (authority, S3-1d); SN-12 (organisation lifecycle and exit); SN-11 (case grants verified) | first customers cannot join, members cannot see, organisations cannot leave |
| **Medium** | SN-02, SN-05, SN-08, SN-09, SN-16, SN-18, SN-22, SN-24, SN-25, SN-26, SN-27, SN-30 | reduce transparency, usability or operational effectiveness |
| **Low** | SN-03, SN-19 | already on the roadmap, or a policy refinement |

**Not every item should become a project:**
- SN-03, SN-05, SN-06 and SN-20 are **already covered** by D-266 and existing backlog items;
- SN-27 belongs inside each journey's acceptance criteria.

---

## Part VIII: Decisions required (not made here)

| # | Question | Why it matters | Options | Owner |
|---|---|---|---|---|
| D-Q1 | **Must members be able to challenge organisational decisions other than elections** (exclusions, suspensions, voids, moderation), and who reviews by default when the rules are silent? | legitimacy and legal exposure; D-167 currently leaves challenges waiting with no reviewer | (a) generalise Contestation / Adjudication beyond elections; (b) record and wait (today's D-167), with the organisation obliged to name a body at joining; (c) later release | **Principal**, then ARB |
| D-Q2 | **What happens when an organisation leaves PublicDigit** (export format, retention, deletion, timing)? | trust, lock-in, legal duties | to be discovered | Principal + counsel |
| D-Q3 | **Account recovery policy:** who may restore access, with what evidence? | takeover vs. lockout | to be discovered | Principal, then ARB |
| D-Q4 | **Show moderator names to members?** | trust vs. moderator safety | show / hide / organisation decides | Principal |
| D-Q5 | **Organisation-facing audit view** (Q-BR5 included) | proving legitimacy | to be discovered | Principal |
| — | Already open elsewhere, unchanged: P-14, import policies, placement authority (C-2, Q-207), X-7, N-1/N-2, B-5, counsel L-1 … L-4, O-1 | — | — | Principal |

**Proposed backlog items** (not created; approval requested):
- a discovery story for D-Q1 (general challenge route);
- a discovery story for D-Q2 (organisation exit and export);
- a discovery story for D-Q3 (account recovery; it could extend PBDIGIT-408 instead);
- a verification task for SN-11 (case grants).

---

## Part IX: Implementation sequence implications (D-266 unchanged)

| Gap | Fits D-266 as is | Needs design first | Parallel without breaking dependencies | Needs a Principal decision to change sequence |
|---|---|---|---|---|
| SN-03, SN-05, SN-06, SN-20 | ✔ (S3-1d, S4, MEM-12) | — | — | — |
| SN-01, SN-04 | ✔ (S2 entry, S4) | ✔ (decisions) | — | — |
| SN-07 / SN-23 | — | ✔ (discovery) | ✔ (discovery only) | only if delivered before S5 |
| SN-12, SN-13, SN-14 … SN-17, SN-29 | — | ✔ | ✔ (operational readiness, PBDIGIT-408) | — |
| SN-27 | ✔ (inside each journey) | — | — | — |

**No change to D-266 is recommended.**

---

## Part X: Limitations and stakeholder discovery questions

**Inspected:**
- the decision record (D-104, D-148, D-166, D-174, D-185, D-196, D-220, D-222, D-311, D-313 … D-315, D-331, D-341 … D-349);
- Revision 1.3 §16 – §18;
- the register (all rows);
- Platform domain file names;
- `Contestation/Domain/Challenge`;
- the frontend baseline (accessibility line);
- developer-guide file names.

**Not inspected:**
- frontend screens and runtime behaviour;
- legacy membership and fee flows in detail;
- the platform proof-obligation register's content (filename match only);
- service terms;
- any test results (all reported).

**Missing evidence:** stakeholder research of any kind (S-4).

**Assumptions avoided:**
- no persona was invented;
- no policy was proposed as accepted;
- "NE" was never treated as "does not exist".

**Questions to validate with real stakeholders** (open-ended; no answers are implied):

| Organisation's competent bodies and officers | Service-provider roles (Owner, Administrator, Governance Engineer) | Members (applicants, members, former members) |
|---|---|---|
| What are you responsible for, and which body decides what? | What must you be able to do at 3 a.m. when something breaks, without seeing members' data? | How do you join today, and what was hard? |
| How is your register kept today, and how trustworthy is it? | What would you need before letting an organisation leave with its data? | What do you want to know about your membership at any moment? |
| Who may admit, place, suspend or exclude, and how is that recorded today? | How should a locked-out or compromised account be restored? | If you were suspended or excluded, what would you need to see and do? |
| How do members currently challenge decisions, and who reviews them? | Which incidents must you detect and report, to whom, how fast? | What would make you trust a decision made about you? |
| What must never be visible to other organisations or to the platform? | What must you never be able to do? | What must never happen with your data? |
| How often does your structure change, and what happens to members then? | How do you want platform policy changes to be agreed with organisations? | How do you use your phone for organisational life? Which language? |
| What evidence do you need to prove a decision was legitimate? | What support requests do you expect most? | Do you want to see who moderates your forum? |

**Needs to be validated:**
- every "I" row in Parts II–IV;
- in particular A4 challenges, B1 exit, B2 recovery, C2 transparency and C6 accessibility.
