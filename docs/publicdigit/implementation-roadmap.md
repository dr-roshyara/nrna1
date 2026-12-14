# PublicDigit implementation roadmap and TODO register (permanent)

| | |
|---|---|
| **Purpose** | One permanent list of **every capability PublicDigit must eventually have**, with owner, dependencies, decisions, authorisation and completion evidence. **Nothing leaves this list because a session ends.** |
| **Companion** | `docs/publicdigit/DEVELOPMENT-STATUS.md`, the concise current snapshot. This register is the detailed checklist. |
| **Authority** | **none.** Planned ≠ authorised. The decision record (`docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md`), the backlog (`docs/publicdigit/backlog/`) and Revision 1.3 (working reference, D-290) win where they differ. |
| **Created** | 2026-11-18 by Session A (89 rows after MX-04; 94 after PL-14, COM-05, COM-06, QA-10, QA-11). Seeded from the decision record (D-1 … D-292), the backlog, Revision 1.3, the Membership roadmap and the four-context baseline. **Rows with no verified evidence say so.** |
| **Maintenance** | the rules in §4; every session updates it (Session A backend rows, Session B frontend rows) |

## 1. How to read a row

**Columns:**
- **ID**;
- **Capability** (what, and why it matters);
- **Owner** (bounded context);
- **Depends on**;
- **Decisions** (accepted, or pending in *italics*);
- **Backlog**;
- **Status**;
- **Auth** (is implementation authorised?);
- **Done when** (acceptance);
- **Evidence**.

**Statuses** (exactly these):

| Status | Meaning |
|---|---|
| `NOT_ANALYSED` | not yet looked at |
| `NEEDS_BUSINESS_DECISION` | a Principal decision is missing |
| `NEEDS_ARCHITECTURE_DESIGN` | strategic placement or contract missing |
| `NEEDS_TACTICAL_DESIGN` | model, aggregates or contract detail missing |
| `BLOCKED_BY_DEPENDENCY` | waits for another row |
| `PLANNED_NOT_AUTHORISED` | designed or ready to plan, but not authorised |
| `READY_FOR_AUTHORISATION` | a plan or design is accepted; only the go is missing |
| `AUTHORISED` | authorised, not started |
| `IN_PROGRESS` | being built |
| `IMPLEMENTED_AWAITING_TESTS` | built, proof incomplete |
| `TESTED_AWAITING_REVIEW` | proven, awaiting review |
| `REVIEWED_AWAITING_ACCEPTANCE` | reviewed, awaiting the Principal |
| `ACCEPTED` | accepted by the Principal |
| `PRODUCTION_AUTHORISED` | may run in production |
| `CANCELLED_OR_SUPERSEDED` | no longer wanted, or replaced |

**Auth values:**
- **no** = not authorised;
- **yes** = authorised (the source is named);
- **dev/test** = authorised for development and test only.

## 2. Dependencies and phases (planning only; never permission)

**Accepted order: D-351 (2026-11-23, Option C), amending D-266 (with the D-269 exception):**

```
Governance S3-1d ∥ Identity I-4 → Governance S3-1e + Membership completion → Newsletter Release 1 (root-unit scope)
  → Organisation S4 → Newsletter Release 2 (lower units, named capacities) → Membership Forum
Reference Geography production readiness (D-267 P-1 … P-5) runs in parallel throughout.
```
*(Superseded order, D-266, 2026-11-16: Membership S2 (accepted D-287) → Governance S3 → Organisation S4 → Membership Forum S5 → Newsletter S6.) The order authorises no package; each needs its plan and the Principal's go. The COM-0x and FOR-0x rows (Session C's) still show the old dependencies; Session C to align them.*

**Key dependencies:**
- **Identity** (Person, PersonRef) → every person-facing capability.
- **Governance AuthorityCheck** → every act needing competence: admission (D-149), moderation (D-150), sending (D-58), placement (D-172).
- **Organisation units and belonging (K-4, T-2)** → placement, forum reading, newsletter audience (D-213).
- **Membership standing** reaches Deliberation and Communication **through K-4**; those contexts compute `InForceUnrestricted` (D-210 §4, D-177 §12).
- **Finance** contracts → any fee or payment screen.
- **P-14** → no feature screen before its backend read contract.

**Can run in parallel now:**
- Geography production readiness (decisions and external permissions);
- Governance S3-1a (once you give the go);
- Platform operations readiness.

**Must wait:** S4 after S3; S5 and S6 after S3 and S4; Finance after its design and its place in the order (*A-7*).

## 3. The register

### A. Identity and Account

| ID | Capability | Owner | Depends on | Decisions | Backlog | Status | Auth | Done when | Evidence |
|---|---|---|---|---|---|---|---|---|---|
| ID-01 | Canonical Person and the platform-context person reference (G-0) | Identity | — | XD-3a, D-225, D-226 | PBDIGIT-346 G-0 | `IMPLEMENTED_AWAITING_TESTS`: implemented; production rollout gated by its migration header | dev/test | rollout approved; migration signed | migration `2026_11_13_100000`; guide identity/01 |
| ID-02 | Organisation PersonRef (I-1) | Identity | ID-01 | D-200, D-244 | PBDIGIT-349 | `TESTED_AWAITING_REVIEW` (the story: "I-1 DONE 2026-11-15") | dev/test (D-244) | Principal acceptance; production authorisation | migration `610000`; guide identity/02 |
| ID-03 | Claims and bindings: issue, replace, revoke (I-2) | Identity | ID-02, Governance `manage-claims` (D-196) | D-196, D-200, D-244 | PBDIGIT-349 | `TESTED_AWAITING_REVIEW` ("I-2 DONE 2026-11-15"; production refuses until I-4) | dev/test | as ID-02 | migration `620000` |
| ID-04 | Claim redemption and binding (I-3) | Identity | ID-03 | D-244 | PBDIGIT-349 | `ACCEPTED` (**D-327**, 2026-11-18: development and test only; production conditions C-1 throttle values, C-2 load/deadlock evidence, C-3 PI-17b **open**; package `architecture/reviews/2026-11-18-identity-i3-acceptance-review-package.md`) | dev/test | Principal acceptance of I-3 | migration `630000` |
| ID-05 | I-4: the acting reference R-1 and Platform's bindings check *(the later Identity steps moved to ID-10, 2026-11-26)* | Identity | ID-04 accepted | D-244; **D-348** (I-4 plan approved); **D-363** (plan corrections); **D-364** (I-4 go, dev/test) | PBDIGIT-349 | **I-4:** `ACCEPTED` for development and test (**D-365**, 2026-11-26; merged `b8f9ff667`): R-1, R-1 for the I-2 port, merged-Person bindings, Platform's real `IdentityBindings`, `MyOrganisations`. Independent review READY WITH NON-BLOCKING NOTES; follow-up PBDIGIT-412 (ID-11, not authorised). Later Identity steps: ID-10 | dev/test (D-364, D-365) | production under D-244 (4), D-327 C-1 … C-3; PI-17b | plan `docs/plans/20261118-2036-…` §4a; guide identity/05; evidence `identity/evidence/2026-11-26-pbdigit349-i4/`; review `2026-11-26-pbdigit-349-i4-independent-review.md` |
| ID-06 | Accounts no longer resolved by matching e-mail (replaced by claims) | Identity | ID-04 | — | PBDIGIT-341 | `NEEDS_TACTICAL_DESIGN` ("design first") | no | design accepted; RED → GREEN | — |
| ID-07 | Social sign-in removal (Google, Facebook) | Identity | — | P-I5 (2026-11-09, recorded in the backlog item) | PBDIGIT-340 | `TESTED_AWAITING_REVIEW` (RED → GREEN reported): **record discrepancy, see §5** | yes (P-I5) | Principal acceptance | commit `754144edb` (route guard) |
| ID-08 | Account recovery and authentication security (beyond the legacy login) | Identity | ID-01 … ID-04 | XD-3 | — | `NOT_ANALYSED` | no | analysis and design | — |
| ID-09 | Identity verification (person evidence) | Identity | ID-04 | — | — | `NOT_ANALYSED` | no | — | — |
| ID-10 | Later Identity steps of PBDIGIT-349: R-2 for jobs (I-5), bootstrap claims (I-6), claim-first registration (I-7); the build gates PI-1 … PI-48 with evidence; the security assessment PI-17b | Identity | ID-05 accepted | D-200, D-244 (2), (4); D-327 C-1 … C-3 | PBDIGIT-349 | `PLANNED_NOT_AUTHORISED` (designed in I-TDD-02 rev 12 (D-200); no EP-01 plan; split from ID-05 on 2026-11-26 so they stay on the open list) | no | each step: plan, go, RED → GREEN, acceptance; PI-17b assessment for production | I-TDD-02 rev 12 |
| ID-11 | I-4 test hardening: R-1 guard completeness (MIN-1), a discriminating T-15 assertion (MIN-2), a PostgreSQL failure → `IdentityUnavailable` test (MIN-3), kept mutation evidence (OBS-1), the unbound placeholders (OBS-3) | Identity | ID-05 | D-365 (3) | PBDIGIT-412 | `PLANNED_NOT_AUTHORISED` (recorded only, D-365 (3)) | no | each item test-first, evidence kept | review `2026-11-26-pbdigit-349-i4-independent-review.md` |

### B. Platform and organisation onboarding

| ID | Capability | Owner | Depends on | Decisions | Backlog | Status | Auth | Done when | Evidence |
|---|---|---|---|---|---|---|---|---|---|
| PL-01 | Per-organisation routing and isolation; served-organisation registry | Platform | — | D-193, D-222, D-235 | PBDIGIT-345 | `ACCEPTED` (D-235; "not production-ready") | yes (done) | — | PBDIGIT-345 evidence |
| PL-02 | Restore drills and backup-copy protections (go-live blocker) | Platform | PL-01 | — | PBDIGIT-351 | `PLANNED_NOT_AUTHORISED` | no | drills proven | — |
| PL-03 | `SchemaState::Migrating` unroutable | Platform | PL-01 | — | PBDIGIT-352 | `PLANNED_NOT_AUTHORISED` | no | — | — |
| PL-04 | Locator immutability at the database | Platform | PL-01 | — | PBDIGIT-353 | `PLANNED_NOT_AUTHORISED` | no | — | — |
| PL-05 | Migration-approval control | Platform | — | D-251 … D-256, D-288 | PBDIGIT-359 | `ACCEPTED` (control, D-288) | yes (done) | — | evidence 2026-11-16, 2026-11-18 |
| PL-06 | Production migration baseline: review, production evidence, signature | Platform / Principal | PL-05; three production queries | D-288, D-289; *F-1, F-2 changes; signing scope* | PBDIGIT-359, 386, 387 | `NEEDS_BUSINESS_DECISION` | no | signed by the Principal | reviews `platform/reviews/2026-11-18-g1-4-*` |
| PL-07 | Platform Owner authority | Platform | PL-06 (option B needs a migration) | D-84; *P-1* | PBDIGIT-360 | `NEEDS_BUSINESS_DECISION` (**D-311, D-313: the Owner is the D-84 platform owner, recorded in an append-only Platform record**; open: the initial Owner, its bootstrap and evidence, succession; implementation not authorised) | no | adapter test-first | — |
| PL-08 | Organisation creation and the founding application | Platform / Organisation | PL-01 | D-148, D-174, D-185 | PBDIGIT-345 (task 5) | `ACCEPTED` as an evidence slice; not production-ready | — | production authorisation | migration `310000` |
| PL-09 | PublicDigit operator organisation vs customer organisations; bootstrap rules | Platform | PL-01, PL-07 | — | — | `NOT_ANALYSED` | no | — | — |
| PL-10 | Organisation joining, invitations, affiliation (**not** membership) | Organisation | ID-04 | D-104 (workspace access), D-196 | PBDIGIT-367 (discovery only) | `NEEDS_TACTICAL_DESIGN` | no | design accepted | — |
| PL-11 | Working-organisation selection and switching; zero, one or several organisations at login | Platform / Identity | PL-01, PL-10 | **B1 "approved earlier" in brainstorming S0; no D-number located in the register** | — | `NEEDS_BUSINESS_DECISION` (record B1 as a decision, or confirm it) | no | decision recorded; behaviour tested | Revision 1.3 §18.1 |
| PL-12 | Organisation lifecycle (suspension, closure) | Organisation / Platform | PL-01 | — | — | `NOT_ANALYSED` | no | — | — |
| PL-13 | Organisation calendar (time zone, "the date has arrived") | Organisation | — (**brought forward by D-356**: before S3-1e and Newsletter R1) | D-239, **D-356** | — | `NEEDS_TACTICAL_DESIGN` *(2026-12-14, PDGE: **planning authorised, D-595**; **design committed** (`2d8b3e13a`): the calendar model is largely built; what remains is Membership's side (CAL-1 … CAL-3); **DEP-C1: no entry point establishes a time zone outside tests**; Q-CAL-1 … 4 open; review RV-20261214-05 running)* (minimum calendar; own EP-01 plan; not authorised) **D-336, timing amended by D-356:** the minimum calendar capability (no longer S4) supplies the calendar and must implement and verify the refusal of days before registration in the interim `UnitsAsAt` contract (guide `organisation/01`). **Update 2026-11-27:**<br>• **P1 ACCEPTED** for dev/test (D-394, merge `bef21b3a6`).<br>• **P2/P3:** discovery done; D-415 … D-419; candidate plan **Rev 2** (`f6b473023`, `docs/plans/20261127-1139-…-plan.md`), **NOT ACCEPTED**.<br>• **Rev 2.1** corrects the D-356 placement: the refusal is in the interim `UnitsAsAt`, the existence start is passed in memory and read before the lock, and the contract test is extended.<br>• **Second review:** ACCEPT WITH CHANGES. **Rev 2.2:** a two-phase `UnitsAsAt`; P2 leaves the manifest alone (story PBDIGIT-416).<br>• **Focused review:** ACCEPT WITH CHANGES; addressed in **Rev 2.3**.<br>• **Plan ACCEPTED** (Rev 2.3, D-421); the two-phase `UnitsAsAt` is D-420.<br>• **P3a** (`GovernanceDays`): **ACCEPTED (D-422) and MERGED** (`3ef8b165b`, 2026-11-27); main-tree Architecture shows only the 4 known failures.<br>• **P2** (the calendar store, IANA rules, database clock, `today()`): **ACCEPTED (D-424) and MERGED** (`c18cdf2e1`, 2026-11-27); main-tree Architecture shows only the 4 known failures.<br>• **P3b split (D-425):** P3b-1 (Governance `OrganisationDays.today`) authorised; P3b-2 (the `UnitsAsAt` existence boundary) deferred.<br>• **D-426:** P3b-1 deferred too (no consumer in the minimum target). All of P3b moves to **PBDIGIT-418**; PBDIGIT-416 is DONE. **The calendar code the minimum target needs is complete** (P1, P3a, P2). A real organisation's "today" still waits for D-416, which comes with S-6 behind DB-4. | P3a, P2: dev/test (accepted, merged); P3b: no (deferred, PBDIGIT-418) | calendar port; executors wired (MEM-06) | P1: D-394 |
| PL-14 | Service-provider roles: the Owner record (D-313), PublicDigit Governance Engineer charter and appointments (D-315), the Administrator model; Geography authority only by a D-84 steward appointment (D-314) | Platform | PL-06 (migration), Identity person reference | D-311, D-313 … D-326 | PBDIGIT-360 | `NEEDS_BUSINESS_DECISION` (**all business answers decided: D-316 … D-326** (O-6 deferred); open: the S-1 key question for the security review, B-6 initial Owner; proposal rev 8, self-authored, needs independent review) | no | design accepted; RED → GREEN; migration with administrator instructions | `architecture/reviews/2026-11-18-service-provider-roles-strategic-and-tactical-proposal.md` |

### C. Membership

| ID | Capability | Owner | Depends on | Decisions | Backlog | Status | Auth | Done when | Evidence |
|---|---|---|---|---|---|---|---|---|---|
| MEM-01 | Ledger after admission: renew, suspend, restore, resign (now or scheduled), death, corrections, Governance exclusions, group renewals ≤ 200 | Membership | — | D-177, D-236, D-270 … D-275, **D-287** | PBDIGIT-354 | `ACCEPTED` (with conditions, D-287); **not production-ready** | yes (done) | — | guides 25 … 43 |
| MEM-02 | S2 proof obligations P-O-1 … P-O-5 | Membership | see row | D-287, D-292 | PBDIGIT-385 | **P-O-1:** 17 of 18 proven, awaiting acceptance. **P-O-4:** `ACCEPTED` (D-292). **P-O-2:** blocked (S5, S6). **P-O-3:** blocked (S3, S4, PL-06). **P-O-5:** legal | per obligation | each closed with evidence | traceability 2026-11-18 |
| MEM-03 | Tests for implemented rules (T-1 … T-11) | Membership | — | D-292, **D-293** | PBDIGIT-388 | `ACCEPTED` (D-293, within D-292 scope) | yes (done) | — | evidence `2026-11-18-pbdigit388-mutation-rerun` |
| MEM-04 | Admission guard covers the S2 facts | Membership | — | — | PBDIGIT-355 (guard gap) | `TESTED_AWAITING_REVIEW` (implemented and tested 2026-11-18, all eight fact classes; guide `membership/44`; review pending; uncommitted) | yes ("Option C") | RED → GREEN | RED 6/39 → GREEN 39/39, then RED 6/45 → GREEN 45/45; Architecture 387 (4 known) |
| MEM-05 | Real authority answer behind `AuthorityCheckPort` | Governance → Membership | GOV-01 … GOV-04 | D-238, D-278 (S3-1e) | — | `BLOCKED_BY_DEPENDENCY` (S3-1) | no | contract test | — |
| MEM-06 | Executors wired: scheduled resignation, held exclusion | Membership + Organisation | PL-13 | D-239 | PBDIGIT-385 P-O-3 | `BLOCKED_BY_DEPENDENCY` | no | wiring test | — |
| MEM-07 | **Application journey:** draft, submit, completeness, recommendation, decision, effective date | Membership (steps) + Governance (authority) | GOV-*, ORG-*, ID-04 | D-149, D-167, **D-291**; E1–E8 **D-562 … D-569**; referrals **D-570 … D-575**; **D-582 … D-584, D-587**; *R-1 … R-5 of RV-20261214-01* | PBDIGIT-402 | `NEEDS_TACTICAL_DESIGN` *(2026-12-14, PDGE, later: the R-1 … R-4 rulings are made, so the status moves from NEEDS_BUSINESS_DECISION to design)* *(2026-12-14, PDGE: tactical design part 1 **Rev 2.2** committed `2820a79c2`; review **RV-20261214-01: REVISE AND RESUBMIT** (F-01 … F-11). **Rulings made: D-589 … D-592** (re-derive the recording path from D-1/D-2/D-163; start on the approval date; a closing step in R1; INV-7 to decision 8). **Rev 2.3 committed (`fcf8caa2c`); re-review RV-20261214-03 running.** **New prerequisite (PBDIGIT-454 design, `6a1526d54`):** a newcomer needs an Organisation person record and a linked reference **before** applying (referral R-M1). Originally referred: **R-1** (is S-4 the admission write path, given D-1, D-2, D-163?), **R-2** (D-567 future effective date vs D-205 (3)), **R-3** (applications that can stay open forever), **R-4** (INV-7), and optionally **R-5** (verified competence). Then PD-Architect revises F-01 … F-08. Q-R1 is open for decision 5)* | no | part 1 accepted → decisions 4–8 → slice plan (D-581) → Build Authorisation | rev2-2 `2820a79c2`; RV-20261214-01 report |
| MEM-08 | Procedure configuration and versions | Membership | MEM-07 | *A-1*; D-1a | — | `NEEDS_BUSINESS_DECISION` | no | as MEM-07 | — |
| MEM-09 | Admission → initial placement (D-210 §6 mechanism; requested-unit retention G-3). **Option A: admission itself does not wait for this; it is the later S4 integration step** | Membership + Organisation | ORG-04 | D-172, D-210 §6; *C-2, G-1 … G-3, Q-207* | PBDIGIT-402, PBDIGIT-403 (S4-e) | `NEEDS_TACTICAL_DESIGN` (S4) | no | S4 design accepted | — |
| MEM-10 | Digital membership card | Membership | MEM-07 | *B-7* (external verification) | — | `NEEDS_TACTICAL_DESIGN` | no | — | — |
| MEM-11 | Former-member read-only history and the ended person's route | Membership | MEM-01 | Revision 1.3 §10.5; *X-7* | — | `NEEDS_BUSINESS_DECISION` | no | — | — |
| MEM-12 | Member and administrator read contracts (S2 facts) | Membership | ID-05 (R-1, **accepted D-365**) | P-14 | PBDIGIT-365 (request) | `NEEDS_TACTICAL_DESIGN` *(2026-12-14, PDGE: the **member standing read M-1 is ACCEPTED (D-537) and MERGED (D-538)**, closed with PBDIGIT-445 (D-546). The status refers to the remaining administrator read contracts. Source: DEVELOPMENT-STATUS Phase 2)* (**Record correction 2026-11-26: M-S1 was NEVER authorised.** The words "M-S1 authorised 2026-11-18 ("Option C")" were a record error, introduced by Session A in commit `991d878f8` (2026-11-22) and repeated in a 2026-11-26 update of this row. The primary records say: D-327 (4) lists M-S1 as **not authorised**; the session log of 2026-11-18 says "M-S1 stopped before any code … Decision requested"; the four-area readiness plan (2026-11-18) row 7 says "M-S1 contract design, then implementation: not authorised". Evidence: readiness review `docs/publicdigit/architecture/reviews/2026-11-26-m-s1-my-membership-readiness-review.md`. **Now:** R-1 exists (I-4 accepted, D-365). On 2026-11-26 the Principal gave directions (read-only; acts deferred to S3-1e; no "today" judgement before PL-13; a Membership-owned port over Identity's `ActingRef`) and authorised a contract draft: **M-S1 read-contract candidate** `docs/publicdigit/membership/architecture/2026-11-26-m-s1-my-membership-read-contract.md`, **PROPOSED, not accepted; no implementation authorised.** *History (corrected wording):* M-S1 was stopped on 2026-11-18 before any code, a decision requested: no trusted signed-in → Membership PersonRef: the acting-reference adapter R-1 (I-TDD-02 §7) is Identity I-4, not authorised (D-244 (2)), after I-3 acceptance. *Corrected 2026-11-18:* C2's production gate is `RegistryRoutedLedgerSource` (D-219: a registry-routed organisation **is** a ledger organisation); it refuses only non-routed legacy organisations (D-160, cutover)**) | no | accepted read contract | —  **2026-12-03:** tactical planning of the standing read only authorised (D-489 (5)); plan `docs/plans/20261203-1320-mem12-membership-standing-read-tactical-plan.md` **Rev 2.4 APPROVED (D-491)** (M1-T6 option A); implementation not authorised; M-1 waits for S-5 (D-442 Q-N1) |
| MEM-13 | Legacy membership / fee / application code: disposition | Membership (legacy) | inventory first | **D-331** (X-8) | PBDIGIT-322, 386 | `DECIDED` (**D-331**, 2026-11-19: new features frozen; security and critical fixes allowed. Inventory, deletion, migration and retirement **not** decided) | no | decision recorded | — |
| MEM-14 | Death fact vs membership end | Membership | — | — | PBDIGIT-356 | `NOT_ANALYSED` | no | — | — |
| MEM-15 | Void report notification | Membership + Communication | S6 | D-243 | PBDIGIT-357 | `BLOCKED_BY_DEPENDENCY` | no | — | — |
| MEM-16 | Attested import (history without a term). **Option A (Principal ruling 2026-11-21, IR-P-03): registration does not wait for Organisation S4; a supplied unit is kept as unconfirmed placement information, never a placement.** **Decisions 1–3 (2026-11-21, IR-P-04):** no-term history allowed, never invented (it starts lapsed, D-177 §3); hand-over to Organisation by an explicit contract approved in principle; root default kept until a placement act | Membership | — (**not S4**) | D-177 §3; Option A and Decisions 1–3 (not yet D-numbers) | P-O-1 row 5c; **PBDIGIT-401** | `NEEDS_BUSINESS_DECISION` (attester, duplicates, bad rows, D-160 scope; OQ-401-1, 2, 4, 5. **Answered 2026-11-21: OQ-04-1 rows without a known start date are refused and reported; OQ-04-2 open-ended only where the filed rules say so**) | no | import use case and tests | kernel tests only |
| MEM-17 | "Struck off for non-payment" classification | Membership / Finance | FIN-01 | *D-217 open point* | — | `NEEDS_BUSINESS_DECISION` | no | before Finance design | — |

### D. Organisation structure and placement

| ID | Capability | Owner | Depends on | Decisions | Backlog | Status | Auth | Done when | Evidence |
|---|---|---|---|---|---|---|---|---|---|
| ORG-01 | Organisation bounded context (S4) | Organisation | S3 | D-142, D-156, D-266 | PBDIGIT-403 (epic) | `NEEDS_TACTICAL_DESIGN` | no | S4 plan (EP-01) | — |
| ORG-02 | Units, root unit (identity derived from the organisation id), hierarchy, unit lifecycle | Organisation | ORG-01 | D-114, D-276, **D-280** | — | `NEEDS_TACTICAL_DESIGN` (interim root-unit adapter planned in S3-1) | no | contract test interim = S4 | S3-1 plan §7a |
| ORG-03 | `UnitsAsAt` read contract | Organisation | ORG-02 | D-276 | — | `READY_FOR_AUTHORISATION` (interim, inside S3-1) Interim adapter built in S3-1c step 6 (`InterimRootUnitsAsAt`); **open S4 obligation (D-336):** refuse days before registration once PL-13 exists. | no | S3-1 contract test | — |
| ORG-04 | Belonging and placement; initial placement after admission; **official placement from unconfirmed supplied information (Option A)**; **read models show two independent dimensions: belonging basis (default / by act) and supplied information (none / unresolved / resolved)** (IR-P-04) | Organisation | ORG-02, GOV authority | D-114, D-142, D-147, D-154, D-172, D-210 §6; Decisions 2–3 (2026-11-21) | PBDIGIT-403 (S4-e) | `NEEDS_TACTICAL_DESIGN` | no | — | — |
| ORG-05 | Placement-change (transfer) requests and authorisation; effective dates; history | Organisation | ORG-04 | *A-4*, *A-8* | — | `NEEDS_BUSINESS_DECISION` | no | — | — |
| ORG-06 | K-4 / T-2 published language (belonging; forwarded membership intervals) | Organisation | ORG-04, MEM-01 | D-210 §4, D-215; **D-540 … D-546**; **D-597** | PBDIGIT-445; **PBDIGIT-454** (person record and link for applicants: design authorised (D-597), committed `6a1526d54`; **needed before applying**, not only for the newsletter; Q-P0 … Q-P5; review RV-20261214-06 running) | `NEEDS_TACTICAL_DESIGN` *(2026-12-14, PDGE: **K-4 `MembersOfScopeAsAt` (K-4a.1 … K-4a.3) ACCEPTED (D-540 … D-545) and MERGED**, closed with PBDIGIT-445 (D-546). It is the newsletter audience source. The status refers to the T-2 remainder. Source: DEVELOPMENT-STATUS Phase 2)* | dev/test (K-4a) | — | PBDIGIT-445 |
| ORG-07 | Member directory projection and visibility | Organisation | ORG-06 | *B-5*; [LQ] L-1 | — | `NEEDS_BUSINESS_DECISION` | no | counsel + decision | — |
| ORG-08 | Legacy committee screens: retire when S3/S4 replace them | Organisation / Governance | GOV-*, ORG-* | D-284 … D-286 | PBDIGIT-383, 384 | `BLOCKED_BY_DEPENDENCY` (hardened meanwhile) | no | replacement live | — |
| ORG-09 | **Registration of a joining organisation's existing unit tree** (wards, districts) from evidence. D-148 covers committees and office holders, **not units** | Organisation | ORG-02 | D-148, D-154 (1), D-167; *P-14* | PBDIGIT-403 (S4-c) | `NEEDS_BUSINESS_DECISION` (P-14) | no | decision; RED → GREEN | gap audit AG-3 (2026-11-21) |
| ORG-10 | Unit lifecycle events `UnitEstablished` / `UnitEnded` (full state, per-unit sequence) for Deliberation and Communication | Organisation | ORG-02 | D-333 (by analogy); *ARB-2* | PBDIGIT-403 (S4-g) | `NEEDS_ARCHITECTURE_DESIGN` (ARB-2) | no | ARB act; producer / consumer tests | Forum resolution package ARB-2 |
| ORG-11 | Historical belonging query ("belonged to unit U on its last active day"), separate from K-4 (D-215) | Organisation | ORG-06 | D-215; *ARB-4*; *P-7* | PBDIGIT-403 (S4-i) | `CANCELLED_OR_SUPERSEDED` **for release 1: deferred to the release that introduces ward closing** (P-7 = no, [PA] 2026-11-21) | no | ARB act; tests | revision 5 review R5-4, R5-5 |
| ORG-12 | Closing a unit across Organisation and Governance (owner, order, refusal, recovery) | Organisation + Governance | ORG-10, GOV-04 | D-145, D-296, D-304, D-337; *P-7*, *ARB-1 (5)* | PBDIGIT-404 | `CANCELLED_OR_SUPERSEDED` **for release 1: deferred to a later release** (P-7 = no, [PA] 2026-11-21). The earlier closing answers (P-8, P-9, P-11 (1)–(3)) are kept for it | no | ARB, then design, in the later release | audit AG-1, AG-2 |

### E. Governance

| ID | Capability | Owner | Depends on | Decisions | Backlog | Status | Auth | Done when | Evidence |
|---|---|---|---|---|---|---|---|---|---|
| GOV-01 | S3-1a domain: organs, positions, tenures, resolutions | Governance | ORG-03 interim | D-157, D-269, D-276, D-277, **D-278**, D-280, **D-294**, **D-295** | PBDIGIT-389 | `ACCEPTED` (**D-295**; corrective amendment B-1 to `Organ` authorised by the Principal 2026-11-19, Option A, 2026-11-18; S3-1a only, not production-ready) | **yes (D-294)** | RED → GREEN; guide; **accepted D-295** | `developer_guide/governance/01` … `03`; 53 domain + 4 guard tests; domain mutation 398 of 415 killed (isolation fix 2026-11-18) |
| GOV-02 | S3-1b application: commands, registrar bootstrap (D-148) | Governance | GOV-01 | D-148, D-278, **D-296**, **D-297**, **D-298** | PBDIGIT-389 | `ACCEPTED` (**D-328**, 2026-11-19: development and test; B-1 closed after independent re-review; carried forward N-1, F-1/F-2 → S3-1c, 25 survivors before S3-1d, Q-1 … Q-4) | **yes (D-297)** | RED → GREEN; guide | `developer_guide/governance/04` … `08`; 148 tests (domain + application) + 5 guard; mutation 633 of 659 killed; corrected under D-300 … D-302 and D-304 … D-306 |
| GOV-03 | S3-1c persistence, DecisionLog, `governanceClosedThrough` | Governance | GOV-02, PL-05 | D-216, D-278 | — | `ACCEPTED` (**D-340**, 2026-11-21: development and test only; not production readiness, migrations or deployment. S3-1c implemented 2026-11-19 (D-335); F-01 corrected under D-337, follow-ups F-R1 … F-R7 incl. D-339; independent re-review `F01_FOLLOWUPS_CLOSED_WITH_NON_BLOCKING_NOTES`; guides `governance/10` … `16`; follow-up PBDIGIT-399) | **yes (D-335, D-340)** | D-340 | commits `2aacfe9c8` … step 7, `cad0a001c` |
| GOV-04 | S3-1d AuthorityCheck and `OfficeCoverageAsAt` (T-1, GQ-1 … GQ-3), **and the K-7 posting-authorisation query `ParticipationRuleAsAt` (P-2 = C, [PA] 2026-11-21): the default rule (D-161, D-168), answered on the same `governanceClosedThrough` as T-1 and AuthorityCheck (GQ-2, GQ-3)** | Governance | GOV-03 | D-157 §6.2, D-216; D-347 (K-7 in S3-1d); D-355 … D-362 | PBDIGIT-389 | `READY_FOR_AUTHORISATION` for the rest. **Parts done:** S3-1d-1 knowledge boundary `ACCEPTED` (D-359, `9945aed07`); S3-1d-2 AuthorityCheck for the root-unit newsletter editor `ACCEPTED` (D-362; `90bc00b43` + correction `71e31b1e6`). **Remaining:** S3-1d-3 `OfficeCoverageAsAt` for moderators (deferred to the Forum phase by D-360; to be confirmed), S3-1d-4 K-7 `ParticipationRuleAsAt` (needed for the Newsletter audience); plan approved (`docs/plans/20261123-0904-…`), each needs its go | S3-1d-1, S3-1d-2: dev/test; rest: no | S3-1d-3, S3-1d-4 accepted | guides governance/17, 18; evidence `governance/evidence/2026-11-23-s3-1d-2*` |
| GOV-05 | S3-1e: Membership's `AuthorityCheckPort` wired to Governance | Governance → Membership | GOV-04; PL-13 (D-356) | D-238, D-278, **D-355**, **D-595** | PBDIGIT-389 | `NEEDS_TACTICAL_DESIGN` (*2026-12-14, PDGE: **planning authorised (D-595)** after PL-13's design; on the Membership path; without it no application can be approved*) (*corrected 2026-11-26 from `READY_FOR_AUTHORISATION`:* D-355 requires an "admit member" resolution-part type, which `PartType` does not have and no design defines; it also needs the organisation calendar PL-13 (D-356)) | no | design, plan, go; contract test | — |
| GOV-06 | Acting responsibility (rule or designation only) | Governance | GOV-04 | **D-291**, D-167; *A-2b (template)* | — | `NEEDS_TACTICAL_DESIGN` | no | S3 design | Revision 1.3 §12.3 |
| GOV-07 | S3-2: **recording organisation-specific (written) participation rules**, mandate events, delegation. *(The K-7 query itself moved to S3-1d, GOV-04, by P-2 = C, [PA] 2026-11-21)* | Governance | GOV-05 | D-157 (delegation deferred); P-2 | — | `PLANNED_NOT_AUTHORISED` | no | — | — |
| GOV-08 | Governance push producer of exclusions and renewals | Governance | GOV-05 | D-257 | — | `PLANNED_NOT_AUTHORISED` | no | end-to-end push test | Membership side done |
| GOV-09 | Fee rules on file | Governance | GOV-03 | D-220 | — | `NEEDS_TACTICAL_DESIGN` | no | — | — |
| GOV-10 | Governance read contracts (who holds which office) | Governance | GOV-04 | P-14 | PBDIGIT-378 (frontend readiness) | `NEEDS_TACTICAL_DESIGN` | no | accepted read contract | — |
| GOV-11 | StartTenure: apply the appointment-evidence checks when a term is recorded (designate-editor part, in effect, naming this holder, series and unit) | Governance | GOV-04 (S3-1d-2) | D-360 (3), D-361 | PBDIGIT-410 | `PLANNED_NOT_AUTHORISED` (no wrong "authorised" is possible: AuthorityCheck applies the checks when asked) | no | go; RED → GREEN | — |
| GOV-12 | Editor-designation value checks when a resolution is recorded (unit belongs to the organisation; non-string values refused) | Governance | GOV-04 (S3-1d-2); for unit ownership beyond the root: ORG-02/03 (S4) | D-361, D-362 | PBDIGIT-411 | `NEEDS_BUSINESS_DECISION` (the unit rule: verify through an Organisation contract (only the root unit can be checked before S4), format only, or documented as unchecked) | no | decision, go; RED → GREEN | review `2026-11-23-s3-1d-2-d361-supplementary-independent-review.md` |

### F. Reference Geography

| ID | Capability | Owner | Depends on | Decisions | Backlog | Status | Auth | Done when | Evidence |
|---|---|---|---|---|---|---|---|---|---|
| GEO-01 | G-0 … G-8 domain, stream, revisions, notices, importer | Reference Geography | — | D-93, D-226, D-267 (design closed) | PBDIGIT-346 | `TESTED_AWAITING_REVIEW` (stages accepted; the story is in progress) | — | story closed | 317 unit and 186 PostgreSQL tests OK, 2026-11-18 |
| GEO-02 | G-M2 read routes (search, history, approval status) | Reference Geography | GEO-01 | D-263 … D-265 | PBDIGIT-369 | `REVIEWED_AWAITING_ACCEPTANCE` | yes (done) | Principal acceptance | 20 HTTP tests OK |
| GEO-03 | Explorer and G-M2 screens (Session B) | Frontend | GEO-02 | — | PBDIGIT-355 (explorer), 370 | `REVIEWED_AWAITING_ACCEPTANCE` | yes (done) | acceptance; real-data browser check | — |
| GEO-04 | P-1 Platform Owner | Platform | PL-07 | D-84 | PBDIGIT-360 | `NEEDS_BUSINESS_DECISION` | no | — | — |
| GEO-05 | P-3 source permissions (CLDR, M49, ISO, Nepal, Germany) | Principal / legal | external replies | D-86, D-87, D-229, D-232 | PBDIGIT-407 (G-P3) | `NEEDS_BUSINESS_DECISION` | no | permissions on file | readiness assessment §3 |
| GEO-06 | Reference data load and first official publication | Reference Geography | GEO-04, GEO-05, PL-06 | D-267 | PBDIGIT-346 G-8 | `BLOCKED_BY_DEPENDENCY` | no | published, signed migration | — |
| GEO-07 | P-4 first consumer checkpoint; P-5 Organisation integration (coverage references) | Organisation | ORG-* | D-147, D-267 | — | `BLOCKED_BY_DEPENDENCY` (later release) | no | — | — |

### G. Member experience and administrator experience

| ID | Capability | Owner | Depends on | Decisions | Backlog | Status | Auth | Done when | Evidence |
|---|---|---|---|---|---|---|---|---|---|
| MX-01 | Navigation, dashboard, My Membership, My Organisation, My Committees, My Forums, profile | Frontend (Session B) over each context's read contract | MEM-12, ORG-06, GOV-10, FOR-* | **P-14**; Revision 1.3 §16 (proposal) | — | `BLOCKED_BY_DEPENDENCY` (no read contracts) | no | each screen after its contract | — |
| MX-02 | Administrator and financial experience | Frontend | GOV-*, FIN-* | P-14 | — | `BLOCKED_BY_DEPENDENCY` | no | — | — |
| MX-03 | Frontend baseline: shell, colours, translations, accessibility | Frontend | — | — | PBDIGIT-361, 363, 364, 380 (**accepted D-329**), 381 (done), 392 (**accepted D-334**), 393 (implemented), 394 and 396 F-1 (**deferred: Election out of scope**, Principal 2026-11-29), 396 F-2 (done) | `DEFERRED` (Principal 2026-11-29: Session B works on the minimum capability only, D-423) | partly | when back in scope | — |
| MX-04 | **Membership administrator experience** (workstream, planned 2026-11-18). Three views, never one "admin sees all":<br>(1) a member's own view;<br>(2) **a scoped administrative list**: members of units the person has authority for (and subordinate units where permitted);<br>(3) **the full register**: only for specifically authorised persons.<br>Includes the dashboard, application review, approve or reject, history and status, lifecycle actions (renew, suspend, resign), transfers, a fee view (Finance facts), permissions and audit trail | Membership (read models) + Organisation (scope, K-4) + Governance (AuthorityCheck) + Finance (fee facts) | MEM-07, MEM-12, ORG-06, ORG-07, GOV-04, FIN-02 | D-167, D-291 (an administrator role or committee seat grants no authority by itself), P-14; *B-5 and the full directory permissions (open)* | — | `BLOCKED_BY_DEPENDENCY` (after S3-1 and S4; read contracts and authority rules first) | no | workstream plan (EP-01) after S3 and S4: read contracts accepted, permissions decided, then screens | Revision 1.3 §8, §16, §17 (working reference) |

### H. Forum (Deliberation)

| ID | Capability | Owner | Depends on | Decisions | Backlog | Status | Auth | Done when | Evidence |
|---|---|---|---|---|---|---|---|---|---|
| FOR-00 | **Root-level knowledge-sharing Forum: the minimum target (D-423).** Root level only; read-only first is recommended. Not included unless an accepted rule requires it: unit forums, notifications, challenges, moderation infrastructure, wider deliberation (D-423 (2)) | Deliberation | ORG-06 (K-4 standing), GOV-04 (K-7 or the default rule D-161, D-168), moderator coverage S3-1d-3 (D-360) | **D-423**, D-150 … D-153, D-158, D-161, D-168, D-357, D-360 | PBDIGIT-405 (epic) | `NEEDS_TACTICAL_DESIGN` *(**D-596: included in the master plan, after Newsletter R1**; design not yet instructed)* *(added 2026-12-14 by PDGE: this row was missing, and only FOR-01 unit forums, which are outside the minimum target, existed. No Forum slice exists in the master plan; it must be added through D-423's amendment path. Then a Deliberation plan and a GO)* | no | root-level reading and posting by eligible members; Membership → Forum verified | — |
| FOR-01 | *(not in the minimum target: D-423 (2) excludes unit forums)* Unit forums: read (belonging in the unit or below), post (K-7 or the default), forum open (moderator coverage T-1) | Deliberation | ORG-06, GOV-04 (incl. K-7 per P-2; GOV-07 no longer needed for release 1) | D-150 … D-153, D-158, D-161, D-216 | PBDIGIT-405 (epic) | `BLOCKED_BY_DEPENDENCY` (S3, S4) | no | S5 plan | Revision 1.3 §14 |
| FOR-02 | Moderation (hidden, never deleted; review waits for a named body) | Deliberation | GOV-04 | D-53 as amended by D-167 | — | `BLOCKED_BY_DEPENDENCY` | no | — | — |
| FOR-03 | Hybrid forum widening: topics, feed, following, public reading, groups, guest posting, official answers | Deliberation | FOR-01 | *Q-D1 … Q-D5* | PBDIGIT-347 | `NEEDS_BUSINESS_DECISION` | no | decisions recorded | — |
| FOR-04 | Forum notifications (routing D-158 §4; recipients, defaults, records) | Communication | FOR-01, COM-01 | D-158 §4; *N-1, N-2, A-5, Q-158, Q-BR5* | — | `NEEDS_BUSINESS_DECISION` | no | — | — |
| FOR-05 | Access after termination or transfer; contributions preserved | Deliberation | FOR-01, ORG-05 | Revision 1.3 §10.5, §14 | — | `BLOCKED_BY_DEPENDENCY` | no | — | — |
| FOR-06 | Where a challenge to a moderation act is recorded (Deliberation or Contestation's intake); it waits for the body the rules name | Deliberation / Contestation | FOR-02 | D-53 as amended by D-167; *X-4*; *P-5* | PBDIGIT-405 (S5-f) | `NEEDS_ARCHITECTURE_DESIGN` (X-4) | no | ARB act before the S5 plan | audit AG-9 |

### I. Newsletter and publications (Communication)

| ID | Capability | Owner | Depends on | Decisions | Backlog | Status | Auth | Done when | Evidence |
|---|---|---|---|---|---|---|---|---|---|
| COM-01 | Series, issues, dispatch, audience by scope (members filtered; named capacities) | Communication | ORG-06, GOV-04 (editor) | D-58, D-151, D-158, D-213, D-216 T-4; **R1 at root-unit scope: D-351 (3)**; D-549 … D-561, **D-576, D-581, D-588** | PBDIGIT-406 (epic); PBDIGIT-446 … 452 | `NEEDS_TACTICAL_DESIGN` *(2026-12-14, PDGE: **Newsletter R1 in progress.** C-0 merged (D-550). **C-1a accepted** (D-561), G-1b (D-553) and O-1 (D-554) accepted, all **not merged**: the merges wait on **PBDIGIT-452**, whose plan Session A is preparing (D-588 (2)). **C-1b design drafted by PD-Architect** (D-588 (1); `docs/publicdigit/communication/2026-12-14-c1b-communication-domain-foundation-design.md`, commit pending), then review, then the implementer's slice plan (D-581). PBDIGIT-450 implementation GO-4 (ii) open. Then G-1a, G-1c, C-2 … C-5. MEM-07 stays the critical path: C-1b pauses for MEM-07 findings)* | no | Newsletter R1 end to end (C-5) | — |
| COM-02 | Opt-out per series; editors see counts only | Communication | COM-01 | D-151 | — | `BLOCKED_BY_DEPENDENCY` | no | — | — |
| COM-03 | Legal basis, consent and retention for newsletters | Legal → Principal | counsel | D-151 [LQ], D-158; U-3; **D-353** (commission counsel now) | — | `NEEDS_BUSINESS_DECISION` (counsel; **brief prepared 2026-11-23, not yet sent**; production sending blocked until the answer is recorded) | no | counsel's answer recorded | brief `docs/publicdigit/reviews/2026-11-23-u3-newsletter-legal-review-brief.md` |
| COM-04 | Legacy newsletter (live): freeze or keep sending? | Communication (legacy) | MEM-13 | D-310, D-312; **D-331** (X-8 feature freeze) | PBDIGIT-362 (footer signup, done) | `NEEDS_BUSINESS_DECISION` (**freeze decided D-310; enforced in code D-312, PBDIGIT-390 done 2026-11-18**; open: resuming or replacing legacy sending, after COM-03) | no | — | — |
| COM-05 | Legacy newsletter sending freeze enforced in code (frozen by default; sending refused; queued and in-progress batches stop; unsubscribe and transactional mail unaffected) | Communication (legacy) | — | D-310, D-312 | PBDIGIT-390 | `TESTED_AWAITING_REVIEW` (implemented and tested 2026-11-18; not deployed) | yes (D-312) | your acceptance; deployment with `config:cache` + `queue:restart` | `e9f00330d`, `f530b72f2`; guide `newsletter/11` |
| COM-06 | Freeze follow-ups: stop an actively sending batch per email; who may lift the switch | Communication (legacy) | COM-05 | *D-310* | PBDIGIT-390 | `NEEDS_BUSINESS_DECISION` | no | decided; RED → GREEN if changed | guide `newsletter/11` "Open questions" |

### J. Finance

| ID | Capability | Owner | Depends on | Decisions | Backlog | Status | Auth | Done when | Evidence |
|---|---|---|---|---|---|---|---|---|---|
| FIN-01 | Finance strategic and tactical design: membership fees and payments first | Finance | GOV-09 | D-146, D-163, D-220; *A-7, D-132 ARB act, F-1 … F-8* | — | `NEEDS_BUSINESS_DECISION` | no | design accepted | Revision 1.3 §13 |
| FIN-02 | Fee assessments, payments, receipts, balances, waivers, adjustments, member financial view | Finance | FIN-01 | as FIN-01 | — | `BLOCKED_BY_DEPENDENCY` | no | — | — |
| FIN-03 | Donations and contributions; expenses and budgets; statements | Finance | FIN-02 | [AGR] scope; *A-9* | PBDIGIT-332 (contribution points: Product Owner decision) | `NEEDS_BUSINESS_DECISION` | no | — | — |

### K. Audit, security and platform quality

| ID | Capability | Owner | Depends on | Decisions | Backlog | Status | Auth | Done when | Evidence |
|---|---|---|---|---|---|---|---|---|---|
| QA-01 | Legacy security findings (committees, invitations, debug routes) | Platform | — | D-279, D-281 … D-286 | PBDIGIT-368, 383 | `IN_PROGRESS` (backend fixed; frontend retirement with Session B) | yes | remaining items | security tests |
| QA-02 | Unknown `/api/v1` paths answer 500; entry-test order | Platform | — | — | PBDIGIT-382 | `PLANNED_NOT_AUTHORISED` | no | — | — |
| QA-03 | Four known Election architecture failures | Election | — | — | PBDIGIT-358 | `PLANNED_NOT_AUTHORISED` | no | — | Architecture suite: 4 failures |
| QA-04 | Outbox relay skips events written in the same second | Shared | — | — | PBDIGIT-350 | `PLANNED_NOT_AUTHORISED` | no | — | — |
| QA-05 | Legacy migration risks F-1 (fee waiver), F-2 (table `false`) | Platform / Principal | PL-06 | D-289 | PBDIGIT-386, 387 | `NEEDS_BUSINESS_DECISION` | no | — | — |
| QA-06 | Hook and reminder false signals; documentation number collisions | Tooling | — | — | PBDIGIT-379, 374 | `PLANNED_NOT_AUTHORISED` | no | — | — |
| QA-07 | Audit as the sole domain-event consumer (BR-5) clarification | Architecture | — | *Q-BR5* | — | `NEEDS_BUSINESS_DECISION` | no | — | — |
| QA-08 | PostgreSQL-only infrastructure proofs (races, outbox, real cap) as their own obligation | Membership | — | D-292 | PBDIGIT-385 | `TESTED_AWAITING_REVIEW` (tests exist: cluster 629 OK, 2026-11-18) | — | acceptance as a separate obligation | membership-pg cluster |
| QA-09 | Observability, monitoring of stuck executions and clock anomalies | Platform | — | D-210 (4) [EXT] | PBDIGIT-408 (O-4) | `NOT_ANALYSED` | no | — | — |
| QA-10 | 15 pre-existing `NewsletterAudienceSegmentationTest` failures (e.g. null `actor_user_id` in `newsletter_audit_logs`; constraint errors) | Communication (legacy) | — | — | — | `NOT_ANALYSED` | no | cause found; story created | baseline 2026-11-18 (`PBDIGIT-390` evidence) |
| QA-11 | Independent review of self-authored work (S3-1b, the roles proposal, the freeze) | Architecture | — | — | — | `NEEDS_BUSINESS_DECISION` (who reviews) | no | an independent reviewer named | — |
| QA-12 | Forum-journey boundary guards: a narrow, listed exception for Organisation's C1/C2 consumption (S4 entry); Deliberation and Communication reference neither Membership nor the legacy `members` table, in any layer (S5, S6 entry) | Architecture | ORG-01, FOR-01, COM-01 | D-210 §4, D-214 §5 | PBDIGIT-398 | `PLANNED_NOT_AUTHORISED` (review 2026-11-20, AF-05; **AF-09 resolved by P-2 = C ([PA] 2026-11-21): K-7 comes from S3-1d (GOV-04)**) | no | first RED of each slice; planted cases | review `architecture/reviews/2026-11-20-geographic-membership-forum-…` |
| QA-13 | **Record synchronisation:** commit D-337 … D-340; correct the stale Identity and Governance status rows; correct the PBDIGIT-355 and 340 labels; track or explain the untracked review files; enter the Principal's [PA] answers | Project governance (Session A holds the files) | — | D-327, D-340 | PBDIGIT-400 | `PLANNED_NOT_AUTHORISED` | no | `git diff HEAD` clean for the record; rows cite D-327, D-340 | gap audit §6; post-audit verification 2026-11-21 |
| QA-14 | Failed database COMMIT leaves the connection's transaction level open (Governance; Membership to confirm); availability only, integrity safe | Governance + Membership (Infrastructure) | — | D-340 (2) | PBDIGIT-399 | `PLANNED_NOT_AUTHORISED` | no | RED on the isolated cluster, then GREEN for both contexts | re-review 2026-11-21 finding 1 |

### L. Phase 1: the first working journey (D-393; master plan rev 4, D-411) — added 2026-11-27

**The master plan's table** (`docs/plans/20261126-2036-first-working-journey-minimal-execution-plan.md`) **wins where they differ.** D-393 slice ids only. The rows add no scope.

| ID | Capability | Owner | Depends on | Decisions | Backlog | Status | Auth | Done when | Evidence |
|---|---|---|---|---|---|---|---|---|---|
| FWJ-S1 | S-1: G-1 founding-registrar recording-authority adapter. **Not bound** (FWJ-GB1) | Governance | — | D-393, D-395 | — | `ACCEPTED` (as an adapter) | dev/test | — | merge `8eb3aab7b` |
| FWJ-S2a1 | S-2a-1: G-4 register-package attestation, recording only | Governance | FWJ-S1 | D-396 … D-402 | PBDIGIT-413 (follow-up) | `ACCEPTED` | dev/test | — | merge `18da41b08` |
| FWJ-S2a2 | S-2a-2: G-4 read side (citation lookup; `record-attested-membership` answer) | Governance | FWJ-S2a1 | D-403 … D-410 | — | `ACCEPTED` | dev/test | — | merge `7d029ebaf` |
| FWJ-S2b | S-2b: G-5 standing determination (D-390) | Governance | FWJ-S1 | D-390 | — | `PLANNED_NOT_AUTHORISED` | no | its plan and go | — |
| FWJ-S3 | S-3: Organisation person record (D-392 member number, D-413) and contacts; `IssueReference`; persistence | Organisation (+ Identity) | PL-13 P1; coordinated with PL-13 P2 (no order decided) | D-392, D-413, **D-446** | PBDIGIT-427 | **`ACCEPTED`** for development and test (**D-448**; review follow-up D-447; **merged `509256d3b`, main-tree verified**) | dev/test (D-446, D-448) | — (S-5 prerequisite met; retention/erasure decision before real data) | `docs/publicdigit/organisation/evidence/2026-11-28-pbdigit427-s3/`; guide organisation/04 |
| FWJ-S4 | S-4: Membership `RecordAttestedMembership` | Membership | FWJ-S2a2; PL-13 P3 delivered (**met by P3a, D-438**) | D-406, **D-438, D-439** | PBDIGIT-401 | **`ACCEPTED`** (D-441; merged `60ce8d932`, main-tree verified; design D-439 refined by D-440) | dev/test (D-439) | review, Principal acceptance, merge | `docs/publicdigit/membership/evidence/2026-11-27-pbdigit401-s4/`; guide membership/45 |
| FWJ-S5 | S-5: Organisation import coordinator (package, snapshot, execution, resumption, report, held rows per D-414) | Organisation | FWJ-S2a2, FWJ-GB4 (done), FWJ-S3 (done), FWJ-S4 (done), S-6e (done); S-2b and MEM-12 no longer prerequisites (D-442 Q-N2, Q-N3) | D-392, D-403, D-414, **D-455** | PBDIGIT-433 | `AUTHORISED` (**D-457**: plan Rev 2.1 approved; thin scope D-455: one package + snapshot, validation, execution, report; held rows reported only; in-process, test-proven; RFC 8785 subset; contacts on creation). **Implementing on branch `organisation/s5-thin-import-coordinator`:** Steps 1 (D-458), 2 (D-459) and **Step 3 as a whole (3.0–3.5) accepted (D-469)**; **Step 4 plan Rev 2.3 approved (D-473)**; slice 4.1 accepted with conditions (D-474) and **closed (D-475)**; slice 4.2 **closed (D-478)**; slice 4.3 (run inputs, migration 500500) implemented (D-479, `3b30d0fdf`, evidence 22), accepted with conditions (D-480), remediation `14d905870` (evidence 23) independently verified, **accepted and closed (D-481)**; slice 4.4 (command and handler) implemented (D-482, `930cfc2d2`, evidence 24), accepted with conditions (D-483), conditions F-1/F-2 met (`3a86e4116`, evidence 25) and independently verified, **slice 4.4 closed (D-484)**; slice 4.5 (Step 4 close-out) done (D-485, `c333484d0`, evidence 26); **Step 4 accepted with condition M-1 (D-486)**, M-1 corrected (evidence 27) and closed: **Step 4 accepted and closed (D-487)**; Step 5 plan reviewed (ACCEPT WITH CONDITIONS), gates decided (**D-489**), **plan Rev 1.4.1 APPROVED (D-491)**; **slice 5.1 (row store, migration 500600) implemented test-first (`249dc48c1`, evidence 28), accepted with conditions (D-492), follow-up `8f6307b8d` (evidence 29) verified, **slice 5.1 CLOSED (D-493)**; **slice 5.2 (recorder) CLOSED (D-497)**; **slice 5.3 (executor) accepted with conditions (D-501), follow-up `4464c1678` (evidence 32)**; not merged | dev/test, test-first | the verification of the slice 5.3 follow-up, then the Principal closes it; slices 5.2–5.6 and production use not authorised | inventory `docs/publicdigit/architecture/reviews/2026-11-30-s5-canonical-discovery-inventory.md` |
| FWJ-S6 | S-6: I-6 + Platform founding step 6 (registrar's first sign-in) | Identity, Platform | C-1 (DB-4), an I-6 go | D-200 (4), D-385, D-427, D-428, **D-429** | PBDIGIT-419 | **S-6a `ACCEPTED`** (D-430), merged `98256ccb8`, main-tree verified (Architecture: only the 4 known failures). **Rev 2 approved (D-433).** **S-6c-1 `ACCEPTED`** (D-434; founding step 6; merged `b93c5fe7e`, main-tree verified; evidence `docs/publicdigit/platform/evidence/2026-11-27-pbdigit419-s6c1/` 01–36). **S-6c-2 split (D-436):** **S-6c-2a `ACCEPTED`** (D-437; the integrated A-2 evidence, test only; merged `639032214`; **A-2 met for the synthetic pilot**); **S-6c-2b** (the founding command) deferred. **S-6d `ACCEPTED`** (D-435; the claim-redemption page; merged `58a0aee18`, main-tree verified; evidence `docs/publicdigit/identity/evidence/2026-11-27-pbdigit419-s6d/`). The plan Rev 1 is approved (D-429); **S-6d** (redemption page) is authorised, not started; **S-6c** (founding step 6, needs FWJ-GB1) and **S-6e** (D-416, needs Q-1) are in Rev 2. **S-6e (narrowed, D-449): plan Rev 2.1 approved, implementation `AUTHORISED` (D-452)** — dev/test, test-first | S-6a, S-6d: dev/test (D-429); S-6c, S-6e: no | per slice: independent review, Principal acceptance, merge | S-6a: `docs/publicdigit/identity/evidence/2026-11-27-pbdigit419-s6a/` |
| FWJ-S7 | S-7: Newsletter R1 | Communication (new) | FWJ-S5, FWJ-S6, PL-13 P3, `sendNewsletter` | D-367 | PBDIGIT-406 | `BLOCKED_BY_DEPENDENCY` | no | its own EP-01 plan | — |
| FWJ-G2 | G-2 (conditional): D-391 self-designation citation and notice | Governance | FWJ-S1 | D-391 | — | `PLANNED_NOT_AUTHORISED` | no | only if needed | — |
| FWJ-G3 | G-3 (conditional): claims officer and `manage-claims` | Governance | FWJ-S1 | D-386 | — | `PLANNED_NOT_AUTHORISED` | no | only if other officers must sign in | — |
| FWJ-GB1 | GB-1: G-1 binding (`FiledDocuments` adapter; dev/test provider) | Governance | FWJ-S1 | D-340, D-429 (3), **D-431** | PBDIGIT-420 | **`ACCEPTED`** (D-432; merged `ff7adc131`, main-tree verified; review ACCEPT WITH CHANGES, followed up in `26c0f717a`; plan Rev 1 approved, D-431: G-1 … G-4). **On the S-6 critical path** (S-6c needs it) | dev/test (D-431) | independent review; Principal acceptance; the D-288 production-lock sufficiency verified (G-4) | — |
| FWJ-GB2 | GB-2: record PQ-2 (`Day` from 0001-01-01) | Governance | — | D-412 | — | `ACCEPTED` (decision) | — | — | D-412 |
| FWJ-GB3 | GB-3: PL-13 P2/P3 | Organisation, Governance | PL-13 P1 | D-415 … D-419 | PBDIGIT-414 (side finding) | `DONE` for the minimum target (D-426): P3a (D-422) and P2 (D-424) merged; story PBDIGIT-416 DONE; **P3b deferred to PBDIGIT-418** (D-425, D-426) | P3a, P2: dev/test; P3b: no | P3b needs its own go (after D-416) | Rev 2 `f6b473023` |
| FWJ-GB4 | GB-4: by-package read (conflict detection across attestations) | Governance | FWJ-S2a2 | D-403, **D-442, D-443** | PBDIGIT-425 | **`ACCEPTED`** for development and test (**D-444**; branch `7dfaf29f1` incl. the review follow-up GB4-1 … GB4-11; **merged `990143a44`, main-tree verified**; C-2 also refuses a conflicted package within its single close) | dev/test (D-443, D-444) | — (D-403's S-5 prerequisite met; Domain string-only content → PBDIGIT-426) | `docs/publicdigit/governance/evidence/2026-11-28-pbdigit425-gb4/`; guide governance/26 |
| FWJ-GB5 | GB-5: MEM-12 Membership read contract | Membership | — | D-450, D-451 | PBDIGIT-429 (B0); PBDIGIT-365 is M-S1, not B0 | **B0:** `ACCEPTED` (**D-456**, 2026-11-30; merged `9229c4afd`, main-tree verified; tests and evidence only; Membership-side contribution to A-9 only — A-9 not satisfied). Approved D-450, sequenced D-451. The rest of GB-5 / MEM-12: `NEEDS_TACTICAL_DESIGN` (see MEM-12) | B0 only | T-1 … T-7 GREEN with planted faults; guide 46; independent review; the Principal's acceptance. **Membership-side contribution to A-9 only (B-2)** | plan `docs/plans/20261129-1920-gb5-mem12-membership-standing-read-contract-plan.md` Rev 3 |
| FWJ-DA | **Membership dependency audit (added 2026-11-27, D-423):** challenge S-3, S-4, S-5 and their gates (S-2b, GB-4, GB-5 / MEM-12) against the minimum journey Membership → Newsletter → root Forum. It includes whether D-406's "PL-13 P3 delivered" is met by P3a (P3b deferred, D-426). Dependencies change only through recorded decisions | Membership, Organisation, Governance | — | D-406, D-411, D-423, D-426, **D-438** | PBDIGIT-424 | **`ACCEPTED` (D-438):** gate `docs/plans/20261127-2247-minimum-membership-capability-gate-plan.md`. First Membership slice = **S-4** (attested import); D-406's "P3 delivered" met by **P3a**; **S-4 tactical design authorised (no code)**; later items challenged when planned; records correction PBDIGIT-424 | S-4 tactical design: yes (no code) | the Principal decided the findings | gate plan §2–§3 |
| FWJ-F1 | **Root-level knowledge-sharing Forum (added 2026-11-27, D-423):** the minimum slice of FOR-01 at the organisation's root; **D-445: posting included, with exactly the moderation minimum accepted rules name (coverage, authority-checked moderation acts, challenges recorded and waiting), delivered as one slice (read-only first not adopted)**; topics open (Q-D4); advanced features (FOR-03) excluded. **Not yet a master-plan slice**: it is added through D-423's amendment path | Deliberation | FWJ-S6 (sign-in), membership (FWJ-S4 or the audited path), GOV-04 (K-7 / the default rule) | D-150 … D-153, D-161, D-423, **D-445** | PBDIGIT-405 (epic), PBDIGIT-428 (gate, done) | `NEEDS_TACTICAL_DESIGN` | no | its own EP-01 plan and go | — |

**Not part of this phase:** Geography expansion, the Membership Forum **beyond the root-level Forum (FWJ-F1, added by D-423)**, broad governance enhancements and general production hardening stay in their own rows (§D–§K).

### M. Rows added 2026-11-27 (outside Phase 1 scope)

| ID | Capability | Owner | Depends on | Decisions | Backlog | Status | Auth | Done when | Evidence |
|---|---|---|---|---|---|---|---|---|---|
| PL-15 | Governance's 4 organisation migrations (`400100` … `400400`) missing from the unsigned approval manifest | Platform / Governance | PL-05 | D-254, D-288 | PBDIGIT-414 | `PLANNED_NOT_AUTHORISED` | no | draft entries added; signing by the Human Arb Chief only | — |

## 4. Maintenance rules (every session, Session A and Session B)

At the **start** of a session, read `DEVELOPMENT-STATUS.md` and this register.

At the **end** of a session:
1. Update `DEVELOPMENT-STATUS.md`. §0 is automatic; update the manual sections by hand.
2. Update the rows you touched here: status, evidence, commit.
3. **Mark a row `ACCEPTED` only on a recorded Principal decision.** Mark it done only with evidence.
4. **Add newly discovered work as a new row**, linked to a backlog item.
5. Record blockers and missing decisions in the row.
6. Keep backlog references current.
7. Update the developer guide of the step.
8. Record commits and **the tests actually run, with their results**.
9. Name the exact next actionable row in `DEVELOPMENT-STATUS.md`.

**Never delete a row.** A deferred row says why. A cancelled row becomes `CANCELLED_OR_SUPERSEDED` with its reason. A completed row keeps its evidence.

## 5. Record discrepancies found while building this register (2026-11-18)

- **PBDIGIT-340:** its status line says "IMPLEMENTED (working tree, not committed)", but commit `754144edb` ("guard that social sign-in stays removed") exists. The item's own status line was **not changed**; it is for its owner to reconcile.
- **"B1"** (working-organisation routing) is cited as "approved earlier" (Revision 1.3, source S0), but **no D-number was located** in the decision record.
- **Duplicate ID PBDIGIT-355** (Membership guard gap vs Geography explorer) is still open as PBDIGIT-374.
