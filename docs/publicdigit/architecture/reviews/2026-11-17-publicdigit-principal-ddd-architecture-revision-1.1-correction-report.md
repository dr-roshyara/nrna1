# Correction report: PublicDigit Principal DDD Architecture, Revision 1.1 (2026-11-17)

**Status:** correction report by the author (Session B, Claude), following the **independent GPT-6 review** of Revision 1. **Not independent.**

**Revised document:** `docs/publicdigit/architecture/publicdigit-principal-ddd-architecture-revision-1.1.md`

**Preserved unchanged** (SHA-256 at the start and at the end of this assignment):
- Revision 1 (`…-revision-1.md`): `f22b7f168c6b9296cdba4701bd5266b1be74c7fe8d75cdca19b687c3f57c58d0`
- its self-review: `d5e93c5223df14c90fad32d9a47b9cfaaa1558934db0ccae1c81b8e42b351285`

**Code state:** `election-flow-updated` @ `17d788796`. No code, test, route, schema, screen or backlog file changed.

## 1. Primary records verified (read in full on 2026-11-17)

**The decision record** (`docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md`) — the rows below, read in full:
- D-73, D-79, D-114, D-132, D-142, D-151, D-154, D-158, D-163, D-167, D-172, D-207, D-210, D-216, D-217, D-218, D-220, D-257, D-266;
- **D-214 … D-245, newly read.** Revision 1 had missed this range.

**Accepted texts:**

| Document | Read | Fingerprint now | Recorded |
|---|---|---|---|
| **M-TDD-01 rev 4** `docs/publicdigit/architecture/reviews/2026-11-12-m-tdd-01-rev2-membership-lifecycle-and-release-1-integration.md` | §4, §6, status notes | `8863c22a…` | `56c78409…` (a later append-only status note of 2026-11-13 explains the difference) |
| **D-158 design** `docs/publicdigit/reviews/2026-11-10-newsletter-and-forum-design-minimum-package.md` | §3 – §5 and line 135 | `22929c16…` | `8b2be45d…` (drift; only one commit touches the file) |
| **Ratified strategic baseline (D-214)** `docs/publicdigit/architecture/publicdigit-strategic-ddd-baseline.md` | | `908d734f…` | `a292bb4a…` (drift) |
| **Product Principles (D-218)** `docs/publicdigit/architecture/publicdigit-product-principles.md` | principles 0 – 9 | `0465df57…` | `19f38768…` (drift) |

**BR-5 at its source:**
- `docs/architecture/design/Round35C_Event_Flow_Analysis.md:20-32, :480`;
- `docs/architecture/design/Round35D_Context_Choreography.md:549, :563, :644`;
- the colliding platform rule `docs/publicdigit/business_rules/20261101_1739_person_account_affiliation_business_rules.md:27`;
- the as-is report row BR-5.

**Backlog:** PBDIGIT-340, PBDIGIT-347, PBDIGIT-357.

**Repository inventory** (presence only), listed in Revision 1.1 §4:
- `app/Contexts/*`, `app/Listeners/Finance`, `app/Notifications`;
- the newsletter routes;
- the migrations.

**Not verified:**
- the behaviour of any legacy code;
- whether S3-1 code exists under names not found by subject search;
- the content behind the fingerprint drifts (the files were not diffed against their accepted versions);
- Audit consuming no events (taken from the as-is report).

## 2. Findings and actions

| Finding | Original location (Rev 1) | Action taken | Source verified | Remaining issue |
|---|---|---|---|---|
| **1 D-167 vs higher-committee responsibility** (critical) | §10.3, §12.3, §26 C-1 | D-167 quoted exactly. Model kept as [PRO] with its basis fields, three operating conditions, the tactical-design gaps and the decisions needed (A-2, A-2b). Diagram 6 has no hierarchy-only branch | D-167, D-145 (as amended), D-149, D-172 rows | **Principal: A-2, A-2b** |
| **2 ME-002 vs D-158** (critical) | §15.1, §25 A-5 | Requirement separated from channel delivery. D-158 row quoted with file:line: it names **no channel**, so changing in-app alone does not resolve it. Decision table A/B/C. Revision 1's recommendation demoted to "option A, recommended". Recipients kept open (N-1). Notification owner left open (A-5) | D-158 design :135; D-151; D-210 (4) | **Principal: N-1, N-2, A-5** |
| **3 Finance vs D-163/D-266/D-132** (critical) | §13, §27 diagram (Finance phase 1 inside the sequence) | Strategic scope, tactical design and release authorisation separated (§13.1). Roadmap labelled proposed. D-220 applied (Governance owns fee rules, so F-2 is answered). D-217 "struck off" added (F-8). D-236 meaning of Standing recorded. **Finance removed from the sequence diagram.** Member financial screens declared blocked (§13.4) | D-132, D-146, D-163, D-214 table, D-217, D-220, D-236, D-266 | **Principal: A-7, A-9**; D-132 ARB act |
| **4 Admission process manager vs D-207** (critical) | §10.4, §20.1, §19 row 14, §25 A-3 | D-207 read in full: the sentence closes a **clarification about applicants' forum reading**. **The accepted M-TDD-01 rev 4 (D-210), which lists D-207 among its changes, already defines admission → placement**: Membership's outbox → Organisation's inbox, idempotent on the admission fact id, root default until applied (proof MI-12). Options A/B/C compared on ownership, direction, compatibility, transactions, idempotency, failure, new contract and new decision. **Revision 1's process manager and `PlaceMember` withdrawn; B (accepted) recommended** | D-73, D-79, D-114, D-142, D-154, D-172, D-207, D-210; M-TDD-01 §4, §6 | confirmation of the reading of D-207 (§20.1 is labelled as a reading) |
| **5 BR-5 and C1** (high) | §4, §15.3, §26 R-8 | BR-5 quoted from Round 35C. **Self-scoped** to the then discovered contexts; ID collision noted. C1 shown as an ARB-accepted current-view stream (D-73). Six integration styles tabulated (§9.2), each with accepted instances. BR-5 neither broadened nor weakened | Round 35C/35D; D-73; D-210; D-257; platform BR-5 | **Principal: Q-BR5** |
| **6.1 universal outbox/inbox** (high) | §23, §21 | Withdrawn. Reliability is per contract (D-257, D-210 §6); outbox infrastructure exists as an option | D-257, D-210 | — |
| **6.2 payment idempotency** (high) | §13.2, §21 | External-reference uniqueness withdrawn. Cash and manual reconciliation considered. Options listed; strategy left to Finance tactical design | — | Finance tactical design |
| **6.3 access evaluation order** (high) | §18.1 | Replaced by a table of concerns per operation (authentication, working organisation, workspace, visibility, eligibility, authority, financial permission, privacy), owner and applicability. **No fixed order** | D-104, D-210 §4, D-269 | per tactical design |
| **6.4 legal assertions** (high) | §10.1, §11.5, §15.1, §26 R-3 | Legal statements turned into questions L-1 … L-4 for counsel, **per organisation type and jurisdiction (at least Germany/EU and Nepal)**. Technical requirements kept separate | D-151 [LQ], D-210 (4) | counsel |
| **7 dependency model** (high) | §27 diagram | Diagram 11 shows **only** D-266/D-269 and parallel Geography (D-267). Finance is a separate, unscheduled workstream in text. Architecture dependency, design prerequisite, sequence, production readiness and authorisation are separated (§27.2) | D-266, D-267, D-269 | A-7 |
| F-5 diagrams | all | **Parsed with Mermaid 11.4.1** (Node, jsdom). **Revision 1: 11 diagrams, diagram 3 FAILED** (a second colon in a state label); left unchanged as required. **Revision 1.1: 11 diagrams, 0 failed** (one collision of the participant id `NOTE` with a keyword found and fixed) | — | **parse ≠ visual render**; no image rendering done |
| F-6 developer-guide warning | handover | investigated read-only (§4 below) | — | none for this assignment |
| Check 1 D-114 vs D-79/D-147/D-154 | §4 | the root default (D-114) and the act basis (D-79, D-154, D-172) are stated separately (§10.4, §11.2) | rows | — |
| Check 6 ended / lapsed / suspended | §10.7 | M-TDD-01 §6 quoted: ended → belonging stops counting after the coverage end; lapsed and suspended still read | M-TDD-01 §6; D-161 | — |
| Check 7 financial status vs standing | §13.4 | D-236 (Standing = dues standing, unused in release 1) and D-220 arrangements A/B | D-220, D-236 | — |
| Check 10 Audit | §5 | capability, not a context (BDR-09) | as-is report | Audit's event consumption not verified in code |
| Check 12 legacy code | §4 (requires verification) | **inventory added (§4.2).** Legacy applications, fees, newsletter, the FeePaid listener, the legacy Governance projections and the legacy `residence_geo_unit_id`. **Presence only.** Risk R-7, decision X-8 | `ls`/`grep` | **X-8** |
| Check 13 Google sign-in | §18.2 (unverified) | the route and controller are absent at HEAD (removed in `955380667`); the PBDIGIT-340 status line "not committed" is stale | `routes/`, `app/Http`, `git log` | the backlog item's own closure |
| **User request: "check what is already defined in existing repo"** | — | §4 inventory. **It found four accepted items Revision 1 had treated as open or proposed:** D-210 §6 (admission → placement), D-216 T-1 (U-5 closed), D-220 (fee-rule ownership), D-236 (Standing). Plus PBDIGIT-347 (forum widening, incl. "following") and PBDIGIT-357 (Void notice) | as listed | — |

## 3. Principal decisions still required

| # | Decision | Options | Consequence | Depends on / blocks |
|---|---|---|---|---|
| **A-2** | Reading of MBR-047 … 049 under D-167 | (a) acting responsibility only by an adopted rule or a designation, recorded in Governance [recommended] · (b) amend D-167 by an ARB act | (a): MBR-047's experience exists only where organisations adopt the rule; (b): reopens D-145's removed default | blocks application routing, transfers and the committee workbench design |
| **A-2b** | Offer a coverage clause as an optional template | yes · no | yes: easier adoption; must be adopted by an organ, never applied by default | after A-2 (a) |
| **N-2 / C-3** | Notification channel defaults | A in-app on, e-mail and push opt-in [recommended] · B all opt-in · C all on | A amends D-158 for in-app; B leaves ME-002 unmet as a default; C amends D-158 fully and needs counsel | blocks the notification design; needs L-2 |
| **N-1** | Notification recipients | members in good standing · all members who may read (incl. lapsed and suspended) · all readers (incl. workers and guests) | changes the volume and the consent scope | with N-2 |
| **A-5** | Owner of notifications | Communication [recommended] · a new capability | Communication reuses contacts (T-4), delivery records and the mail ACL | after N-2 |
| **A-7** | Finance's position relative to D-266 | after S6 · parallel with S4/S5 · other | **no recommendation**: it needs capacity and release planning | after A-9, F-1 … F-8, the D-132 act |
| **A-9** | Record the 2026-11-17 [AGR] rules (MBR-001 … 064, ME-001/002, S8, the Finance scope) as D-numbers, with their reconciliations | yes [recommended] · no | yes: one source for Sessions A and B | prerequisite for ratifying Revision 1.x |
| **D-132 ARB act** | The FeePaid direction between Finance and Membership | as in D-132 | enables arrangement A | before Finance design |
| **A-1** | Ownership of the application procedure | split Membership (structure) / Governance (competence) [recommended] · all Membership | split keeps D-1a | blocks the application design |
| **B-2** | Fixed essential stages vs the organisation's rules | stages fixed · rules may mark stages "not required" | the first conflicts with D-1a / D-218 (3) for some statutes | with A-1 |
| **A-4** | Owner of the placement-change request | Organisation [recommended] · Membership | Organisation matches D-142 | S4 design |
| **A-8 / O-1** | Future-dated transfers | held request [recommended] · same-date only | the held request needs the calendar (D-239) | S4 design |
| **Q-BR5** | Scope of BR-5 for the PublicDigit contexts; are explicit request ports allowed? | clarify | settles the integration style for notifications and Finance | before the notification and Finance designs |
| **X-8** | Legacy code (applications, fees, newsletter, the FeePaid listener, legacy Governance projections, `residence_geo_unit_id`) | freeze as a behavioural reference (as D-144) · retire · keep | prevents a second model (R-7) | before any slice touching these areas |
| **§20.1** | Confirm the reading that D-207 is no general ban, and that option B (D-210 §6) is the admission → placement mechanism | confirm · correct | confirms the withdrawal of Revision 1's process manager | application design |
| **C-2** | MBR-044 limited by D-172 | confirm · amend D-172 | — | application design |
| **Business** | B-1, B-3 … B-7, F-1, F-3 … F-8, X-3 | see Revision 1.1 §24 | — | per area |

## 4. Developer-guide warning (read-only investigation)

- **The warning:** "implementation code changed today in area(s) with NO matching developer_guide/ update: database".
- **The mechanism:** `.claude/scripts/dev-guide-reminder.sh` collects the files changed today from **every commit since midnight, regardless of author** (`git log --since=midnight --name-only`), plus the uncommitted diff and today's Write/Edit log. It maps `database/migrations/*` to the area `database`.
- **The cause:** commit **`4459a9e87`** (10:34, Session A, S2-6c-1, PBDIGIT-354) added `database/migrations/2026_11_17_420000_add_grouped_renewal_receipts.php`. `git diff --name-only HEAD` shows no change under `app/` or `database/`. Session B wrote no migration.
- **Conclusion:** the warning is caused by another session's committed work. It is not caused by this assignment.
- **Nothing was done about it:** no file was created under `developer_guide/database/`, and the hook-generated files under `.claude/runtime/` were not modified. Whether S2-6c-1 needs its guide entry is Session A's matter.

## 5. Remaining risks
- **R-9:** four governing texts no longer match their recorded fingerprints. This is not resolved here; the record's own practice (D-210 (5)) is reconciliation at the next acceptance act.
- **Revision 1.1 is longer than requested in spirit** (1,012 lines). Its new length comes mostly from the inventory (§4) and the option tables (§15, §20) the review asked for.
- **This report is by the author.** The reading of D-207 (§20.1 of Revision 1.1) is an interpretation labelled [AC]; GPT-6 should test it.

## 6. Confirmations
- No implementation; no story or backlog file created or changed.
- No brainstorming source, ratified record or decision document modified.
- Revision 1 and its self-review are unchanged (fingerprints above).
- Nothing staged, committed or pushed.
