# PublicDigit: Principal Decision Brief, R1 (2026-11-17)

**For:** the Human Arb Chief (sole Product Owner and decision-maker).
**By:** Session B (Claude). **This brief decides nothing and authorises nothing.** Recommendations are labelled as such.
**Based on:** Revision 1.2.1 (`docs/publicdigit/architecture/publicdigit-principal-ddd-architecture-revision-1.2.1.md`, **DRAFT — NOT RATIFIED**, committed in `7684b6c5e`), its correction report, the decision record (D-1 … D-275), the backlog and Git history at `7684b6c5e`.
**Evidence levels used:** *reported* (written in a backlog item, plan or log by the session that did the work) · *seen* (I read the file, diff or commit) · *not located* (my search did not find it; not proof of absence). **No test was run for this brief.**

---

## A. Executive summary

**What PublicDigit has achieved:**
- An accepted strategic architecture (ratified D-214).
- Accepted designs for Membership, Organisation integration, the forum and the newsletter (D-158, D-210, D-215, D-216).
- A working new **membership ledger** that is nearly complete.
- A built **Reference Geography** context.

**What blocks progress:** not missing ideas but **unfinished acceptance steps and a few business decisions.** The work order stays **D-266 / D-269**: Membership S2 → Governance S3 (S3-1 may run in parallel) → Organisation S4 → Forum S5 → Newsletter S6. Geography production readiness (D-267) runs alongside.

| Area | State | Evidence |
|---|---|---|
| **Membership S2** (new ledger) | **nearly complete:** S2-1 … S2-5 done; S2-6 open (S2-6a, S2-6b-1, S2-6b-2, S2-6c-1 done; **S2-6c-2 next**); then a Membership acceptance package | reported: PBDIGIT-354 status and checklist; `CONTEXT-publicdigit.md` 2026-11-17; latest commit `4459a9e87` (S2-6c-1) seen |
| **Governance S3-1** | **authorised (D-269), not started** | reported: Session A's log orders "S2-6c → Membership acceptance package; then S3-1 (or in parallel per D-269)"; not located: no commit under `app/Contexts/Governance` since 2026-11-12, no new-model Governance classes |
| **Organisation S4** | **not authorised, not designed beyond the accepted §49–§51 and M-TDD-01 §6** | D-266, D-269; no `app/Contexts/Organisation` located |
| **Forum S5 / Newsletter S6** | **designed and accepted; not authorised; no new code** | D-158, D-213, D-215, D-216; no Deliberation or new Communication code located |
| **Reference Geography** | **built (reported); not production-ready**: D-267 P-1 … P-5 all open | PBDIGIT-346, PBDIGIT-359, PBDIGIT-360; readiness assessment 2026-11-16 |
| **Legacy membership, fee and newsletter code** | **still live** in controllers, routes and event listeners | seen: imports in `MembershipApplicationController.php:21-26`, `MemberController.php:13-23`; `EventServiceProvider.php:50-60, :84, :87`; `routes/organisations.php:165-178` |
| **Finance** | long-term direction agreed in brainstorming only; **outside the sequence**; payment outside release 1 (D-163) | D-146, D-163, D-266 |

**Must not be started yet:** Organisation, Forum, Newsletter or Finance implementation; any notification feature; any new screen without a contract (Principal decision P-14); Geography production migration, publication or import.

---

## B. Decisions, grouped by when they are needed

Each decision uses the same nine-point format, compressed into a table plus a short note.

### Group 1: needed now (they govern the current stage)

| ID | Business question | Why it matters | Existing rule | Options | Recommendation (not a decision) | Blocks | If you wait |
|---|---|---|---|---|---|---|---|
| **G1-1 S2 acceptance** | Do you accept the Membership lifecycle (S2) once S2-6c-2 is done and the acceptance package is delivered? | Only an accepted S2 lets S3/S4 build on a stable membership truth | D-236 (S2 plan approved), D-266 | accept · accept with conditions · reject with findings | wait for the package; then decide on its evidence | S3 (as successor), S4 | S2-6c-2 can continue; nothing breaks |
| **G1-2 S3-1 start** | Should Governance S3-1 start now, in parallel with the last S2 step, or after S2 acceptance? | Forum, newsletter, placement and every "who may act" answer need Governance | D-269 already **allows** parallel start | start now in parallel · start after S2 acceptance | **start after S2-6c-2**: one developer, two contexts in parallel doubles review load; D-269 allows either | S3, then S4 – S6 | the whole chain waits |
| **G1-3 X-8 legacy code** | What happens to the old application, fee and newsletter code that is still live? | Members and admins use it today; if it is extended, PublicDigit grows a **second membership model** | D-144 set the precedent (legacy committee code frozen as a behavioural reference); open legacy defects PBDIGIT-209, PBDIGIT-322, PBDIGIT-75 are **not authorised** | **(a) freeze**: keep running, no new features, only security fixes, retire when the new model reaches parity · (b) retire now · (c) keep developing | **(a) freeze, as D-144** | any work touching those screens | risk: someone "fixes" legacy fees or applications and creates a second model |
| **G1-4 P-2 acceptance** (D-267 P-2) | Sign the migration baseline manifest and accept the migration-approval control? | **Without it no new migration (Membership's included) may reach production**; it is your act, not a developer's | D-251 … D-256; PBDIGIT-359: P2-a, P2-b, P2-d implemented, tested, committed (reported); **baseline signature (D-254) and acceptance open** | sign and accept · ask for a review first · defer | review the evidence, then sign and accept | every production migration | development continues; production stays locked |
| **G1-5 Revision 1.2.1 status** | Ratify the architecture document, or treat it as a working reference? | Ratification makes its [AGR] rules binding for both sessions | the decision record governs; 1.2.1 contains 11 unapproved proposals (AP-01 … AP-11) and 7 conflicts | (a) **adopt as a working reference only**; record individual decisions as D-numbers when taken · (b) ratify now · (c) keep revising | **(a)**: ratifying a document full of open items would freeze them prematurely; decide them one by one (A-9) | nothing immediate | none |

**Defect found in Revision 1.2.1 (recorded, not edited):** §27.4 says D-267 P-2 is "partly implemented". PBDIGIT-359 lists **all implementation steps done**; only the baseline signature and your acceptance remain. "Partly implemented" understates it.

### Group 2: Membership and Organisation (needed before the application journey and before S4 design)

| ID | Business question | Why it matters | Existing rule | Options | Recommendation | Needed before | If you wait |
|---|---|---|---|---|---|---|---|
| **A-2 / A-2b** acting responsibility | When a ward has no committee, may a higher committee act for it, and only if the organisation's rules say so? | Organisations start small. Without an answer, applications in such wards **wait**; with a wrong answer, PublicDigit **invents authority** | **D-167**: never by default; acts wait | (a) only by an adopted rule or a designation, recorded in Governance; PublicDigit may offer an optional rule template (A-2b) · (b) amend D-167 to restore an automatic default | **(a) + template** | S3 design of designations; the application journey | applications in units without a committee keep waiting (safe) |
| **C-2** placement at admission | May admission place the member in the chosen unit automatically? | Members expect to land in their ward at once | **D-172**: only if the admitting body is competent to place; else the root unit | (a) keep D-172; offer "admitting body also places" as one designation · (b) amend D-172 | **(a)** | application journey; S4 | admitted members sit in the root unit until placed (safe) |
| **A-1** application process ownership | Who owns the application steps, and who decides who may perform them? | Decides whether "configuring a committee" can ever grant power | D-1a (configuration creates no authority), D-149 | (a) steps in Membership, competence in Governance · (b) everything in Membership | **(a)** | application design (after S2/S3) | nothing built meanwhile |
| **B-1** after submission | Can an incomplete application be returned for completion, and withdrawn? | Applicant fairness; committee workload | none | allow both · allow withdrawal only · neither | allow both (common practice) | application design | — |
| **B-2** fixed stages | Must every organisation use verification → recommendation → decision, or may its rules skip stages? | A small association may admit by one decision; a party may need all | D-1a, D-218 (3) (organisation's rules above product principles); brainstorming MBR-041 fixes them | fixed for all · organisation rules may mark stages "not required" | allow "not required" by rule; keep the order | application design | — |
| **Q-207** scope of D-207 | Does D-207's "no new Membership → Organisation contract" apply only to applicants' forum reading? | Decides whether e.g. retaining the requested unit (G-3) needs a new decision | D-207; D-210 accepted the admission-placement message alongside it | narrow (applicants only) · general (all future contracts) | ask for a narrow reading, with any new contract decided case by case | S4 design | — |
| **G-1 … G-3** admission-placement message details | (technical; for S4 tactical design, **not a Principal question** except G-3) | — | M-TDD-01 §6 | — | G-3 (keep the applicant's chosen unit when placement waits?) is a business question: **recommend yes**, so a designated body can act on it | S4 | — |

### Group 3: Geography production readiness (D-267; parallel workstream)

| ID | Business question | State (evidence) | Dependency | Recommendation | Can work continue? |
|---|---|---|---|---|---|
| **D-267 P-1** Platform Owner authority | Who appoints the Geography stewards who may publish official geography? | PBDIGIT-360: "waiting on a Principal decision"; only a fail-closed port exists (reported) | the record of the choice needs a central migration → depends on **P-2** | decide P-1 together with P-2 | design yes; publishing no |
| **D-267 P-2** migration control | see G1-4 | implemented; signature and acceptance open | — | sign and accept after review | yes, locally |
| **D-267 P-3** source permissions | May PublicDigit use the chosen source data (licences)? | importer built on synthetic data; sources not accepted (readiness assessment §3) | legal/licence review | have each source's licence checked; accept per source | no real import until accepted |
| **D-267 P-4** first consumer checkpoint | — (an engineering proof) | "no consumer exists"; "C3 cannot be closed before P-5" | **requires P-5** | nothing to decide now | **cannot close independently** |
| **D-267 P-5** Organisation integration | — | deferred to a later release (D-147) | Organisation S4 and a later release decision | nothing to decide now | deferred |

### Group 4: Forum and notifications (needed before S5 design; not now)

**Already decided (not open):** forum notifications are routed from the forum (Deliberation) to Communication (D-158 §4). Reading and posting rules are ratified (D-152, D-153, D-161, D-150 / T-1).

| ID | Business question | Options | Recommendation | Needed before |
|---|---|---|---|---|
| **N-1** recipients | Who is told about a new forum message: members in good standing only, all members who may read (incl. lapsed and suspended), or also workers and guests? | three options | members in good standing; others may opt in | S5 notification design |
| **N-2** defaults | Which channels are on by default? A: in-app on, e-mail/push opt-in · B: all opt-in (D-158 as written) · C: all on (needs a legal review) | A / B / C | **A** (meets "every message" inside the app without unsolicited e-mail; amends D-158's row for in-app) | S5 |
| **A-5** records | Are notification records, read state and preferences kept by Communication? | Communication · elsewhere | Communication (consistent with D-158) | S5 |
| **Q-BR5** | Does the old voting-era rule BR-5 bind the new contexts, and may the forum *ask* Communication to notify (an explicit request rather than event listening)? | clarify | explicit requests allowed; no event-listening that builds copies of another context's data | S5 |
| **PBDIGIT-347** forum widening | Public reading, restricted groups, guest posting, topics, official answers, **following** (Q-D1 … Q-D5) | per question | take them in the planned discovery session before S5 | S5 design |

### Group 5: Newsletter and Finance (later)

| ID | Business question | Recommendation | Needed before |
|---|---|---|---|
| **Newsletter legacy** | Freeze the live legacy newsletter (part of X-8) while the new Communication context is built per D-158 / D-213 / T-4? | freeze (G1-3) | S6 |
| **[LQ] newsletter legal basis** | Counsel to confirm the basis for sending newsletters (D-151, D-158, D-210 (4)) | commission before S6 | launch |
| **A-9** recording agreed rules | Record the 2026-11-17 business agreements (MBR rules, ME-001/002, Finance scope) as D-numbers, each with its reconciliation | yes, one group at a time as each area comes up | each area's design |
| **A-7** Finance position | Where does Finance enter the order? | **no recommendation now**: after S6 unless capacity says otherwise | Finance design |
| **D-132 act** | The direction of the fee-payment fact between Finance and Membership | decide before any Finance design | Finance design |
| **F-1 … F-8** | central vs unit fees, unit treasuries, periods and arrears, waivers, payment methods, reports, "struck off for non-payment" (D-217) | answer with real statutes | Finance design |

---

## D. Readiness and dependency matrix

| Work area | Current evidence | Blocking decision or dependency | Can proceed now? | Next safe action |
|---|---|---|---|---|
| Membership S2-6c-2 | authorised (D-273); S2-6c-1 done | none | **yes: authorised** | Session A: finish S2-6c-2 test-first |
| Membership acceptance package | planned (Session A log) | S2-6c-2 | after S2-6c-2 | Session A delivers; **you decide G1-1** |
| Governance S3-1 | authorised (D-269); not started | G1-2 (timing only) | **yes: authorised** | start per G1-2 |
| Governance S3 remainder | sequence D-266 | S2 accepted; A-2 for designations | not yet | — |
| Organisation S4 | designed in part (§49–§51, M-TDD-01 §6) | S3; C-2, Q-207, G-3 | **no: not authorised** | — |
| Application journey (new model) | proposals AP-01, AP-02 only | A-1, A-2, B-1, B-2, C-2; S3 | no | — |
| Forum S5 | accepted design D-158 | S3, S4; N-1, N-2, A-5, Q-BR5, PBDIGIT-347 | no | — |
| Newsletter S6 | accepted design D-158/D-213/T-4 | S3, S4; legal basis | no | — |
| Geography readiness | P-2 implemented; P-1, P-3 open | G1-4, P-1, P-3 | **yes: authorised (D-267)** | **you:** review and sign the P-2 baseline; decide P-1 |
| Legacy code | live | **G1-3** | maintenance only | decide G1-3 |
| Finance | agreed direction only | A-7, A-9, D-132, F-1 … F-8 | **no: deferred** (D-146, D-163) | — |
| Frontend (Session B) | no new contract exists for new screens | Principal decision P-14 | only defect fixes in existing screens | none required now |

---

## E. Recommended next action

**Recommendation:** let **Session A finish Membership S2-6c-2 and deliver the Membership S2 acceptance package.** In the same period, you decide **G1-3 (freeze the legacy code)** and **G1-4 (review, sign and accept the migration control)**.

**Why this is the safest step:**
- It is the next item of D-266 and is already authorised.
- It decides nothing new.
- The two decisions are your own acts that unblock production migrations and stop a second model from growing.
- Everything later depends on an accepted S2.

**What will show it is complete:**
1. A Session A commit for S2-6c-2 with its tests named and run, and the result reported.
2. An acceptance package with the S2 proof obligations and evidence paths.
3. Your recorded acceptance, as a D-number.
4. PBDIGIT-359 marked accepted after your signature.
5. A recorded X-8 decision.

---

## F. Notes for the record
- **Correction to GPT-6's summary:** the eight architecture documents **were committed** (`7684b6c5e`) after your explicit instruction ("commit"). Nothing else was committed. This brief is **not** committed.
- **Not verified for this brief:** test results (none run); the behaviour of legacy code; Geography's runtime state; any branch other than the local refs.
- **No developer guide or administrator instructions are needed**: documentation only. **No backlog status changed.**
