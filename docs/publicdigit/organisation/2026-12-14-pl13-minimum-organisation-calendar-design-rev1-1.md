# PL-13: the minimum organisation calendar (design, Rev 1.1)

**Status:** DRAFT **Rev 1.1**, for re-review. **Design only** (D-581 (1)): no slice plan, no tests, no code. **Nothing here is decided** until the Principal decides it.

**Revises:** Rev 1.0, `docs/publicdigit/organisation/2026-12-14-pl13-minimum-organisation-calendar-design.md` (sha256 `567ff0b31e06df9bcfeb29903a8a1e8163672e7f77b37685e28c822c26cbb3ea`, `2d8b3e13a`). Rev 1.0 stays byte-exact for the review trail.

**Answers:** RV-20261214-05 (REVISE AND RESUBMIT; `docs/publicdigit/reviews/2026-12-14-RV-20261214-05-pl13-calendar-design-review-report.md`, sha256 `5273f708af95f7e00a72882325dda71cc665dcf4b0f9adcbff9145a331691571`, filed in `674ee8699`).

**Author:** PD-Architect (AST-024). **Date:** 2026-12-14.
- **Owner of the capability:** Organisation (D-239, D-369).
- **Consumers:** Membership (admission; the MEM-06 executors; the S2-4d withdrawal), Governance (S3-1e, GOV-05), Communication (Newsletter R1), Organisation Import.

**Authority:** D-595, with D-356 unchanged.
**Plan:** `docs/plans/20261214-1059-pd-architect-three-design-revisions-plan.md`.
**Test first:** the checks in Appendix A failed before this file existed, and pass now.
**Risk tier:** R2, unchanged (Rev 1.0's paths). If the Principal chooses the in-transaction date check (Q-CAL-3, use 2), `PostgresMemberRepository.php` joins the assessed paths.
**Engineering briefing:** skipped. EKS-85 is suspended for Session A (EKS-127).

**What changed, in one line:** the **model is unchanged**, as the review says ("the revision is needed in the questions and claims, not in the model"). What changed:
- Q-CAL-3 is reframed **by use**;
- CAL-2 becomes a question (Q-CAL-5);
- P3b's timing becomes a question (Q-CAL-7);
- DEP-C1 lists every production gate;
- the risk and rationale texts are corrected;
- the inventory is completed.

---

## 1 · Disposition of RV-20261214-05

**Disagreements:** none. I verified the code claims myself:
- `DecideAndAppend.php:26, :71, :90`: authority, then decide, then `append`;
- `PostgresMemberRepository.php:300-309`: the ledger clock is read under the row lock inside the append;
- `ExecuteAttestedImportHandler.php:114`: `today()` is read before writing;
- `DateOrdinal.php:30-42`;
- `OrganisationCalendarQuery.php:47-48`;
- `GovernanceFoundingRegistrarCalendarAuthority.php:43`;
- `MembershipServiceProvider.php:125-128`;
- the executors' `localDateAt` reads;
- `AdmitMember.php:19`.

| Finding | Severity | Disposition | Where |
|---|---|---|---|
| F-1 | MAJOR | **Accepted.** At T7 no ledger reading exists: the authority check and the decision run **before** the append, and the ledger clock is read **inside the append**, under the row lock. Option A cannot serve CAL-2 as placed. **Q-CAL-3 is reframed by use.** A stays right for the executors and the withdrawal, which already pass the ledger reading. | §5.1 |
| F-2 | MAJOR | **Accepted.** "Only the entry point is missing" is limited to development and test. Every production gate is listed (D-288, D-454, D-371, D-378, D-377), and Q-CAL-2 is restated. | §2.2, §6 |
| F-3 | MAJOR | **Accepted.** §4.3 is re-argued from the register: D-356's "delivered with it", D-595's "D-356 unchanged", D-425 (2) and D-426 (3)'s recorded deferral, and the organ-establishment path (`EstablishOrganHandler`). The timing goes back to the Principal as **Q-CAL-7** (P-2). | §4.3, §7 |
| F-4 | MAJOR | **Accepted.** CAL-2 is a proposed new rule. It becomes **Q-CAL-5** (P-3), citing Z1 and D-239's note on Z1, and reconciling it with D-590's "no dependency on PL-13". | §5.2, §7 |
| F-5 | MODERATE | **Accepted.** DB-3 and DB-4 are scoped to **converting between an organisation-local date and a day count**. Existing storage conversions (`DateOrdinal`) and the forward precedent (`MembershipAttestedMembershipRecorder.php:96`) are acknowledged. | §4.2 |
| F-6 | MODERATE | **Accepted.** The risk is corrected: offsets span 26 hours, so a wrong zone can move the date by a day for much of the day and by two days at some instants, and the error lasts until an administrator office exists. | §2.3 |
| F-7 | MODERATE | **Accepted.** D-371 checks only presence, basis and validity; no future-date check exists. Q-CAL-4's premise is corrected. | §5.4 |
| F-8 | MODERATE | **Accepted.** The adapter is **Organisation-owned and Organisation-hosted** (D-239: "Organisation (S4) owns the production implementation"), with the precedent `MembershipAttestedMembershipRecorder` in Organisation Infrastructure. | §5.1 |
| F-9 | MODERATE | **Accepted.** Added: `ExecuteAttestedImportHandler`, `MembershipAttestedMembershipRecorder`, D-452 Q-E2's `Etc/GMT+12`, and the S2-4d withdrawal (`PostgresScheduledResignationStore::withdraw`). | §1 |
| F-10 | MODERATE | **Accepted.** TZ-4 names the D-452 Q-E2 exception. | §3 |
| F-11 | MINOR | **Accepted.** `NotEstablished` when no zone exists; `BeforeCalendar` only for instants before the establishment instant. | §3 |
| F-12 | MINOR | **Accepted.** "Accepted **for development and test**" (D-422, D-424, D-454); the S-6e adapter is not called "the production authority". | §0, §1 |
| F-13 | MINOR | **Accepted.** Development outside the test harness has no entry point either. | §6 |
| F-14 | MINOR | **Accepted.** "Consistent with D-149" is removed; the waiting is DB-5's. | §5.2 |
| F-15 | MINOR | **Accepted.** Binding Membership's port is not neutral. `MembershipServiceProvider.php:125-128` requires the calendar and the closer to be switched **TOGETHER, in one authorised change**, and binding makes the S2-4d withdrawal usable in production. New question **Q-CAL-6**. | §5.1, §7 |
| F-16 | MINOR | **Accepted.** CAL-1 is reconciled with D-426 (1) (consumers adopt the calendar within their own slice) and D-426 (2) (the calendar *code* is complete). This design adds consumer wiring, not calendar code. | §0 |

---

## 0 · Summary

**Most of PL-13 is built, for development and test** (P1 D-394, P3a D-422, P2 D-424, S-6e D-454). **Production stays locked** (D-288, D-454). The time-zone rules (D-369, D-374, D-377, D-379) and the clock (D-418) are decided. D-426 (2) holds: **the calendar code is complete.** What is missing is how consumers use it, which D-426 (1) places in each consumer's own slice.

**What remains for the minimum capability:**
1. **CAL-1:** Membership's calendar port, bound to an Organisation-owned adapter (D-239). **Its shape depends on the use** (Q-CAL-3), and binding it carries MEM-06 with it (Q-CAL-6).
2. **CAL-2 (proposed; Q-CAL-5):** an application admission's decision date is the organisation's today, read by the system.
3. **CAL-3:** a date-boundary rule for every consumer (DB-5).
4. **DEP-C1:** an entry point to establish the time zone, plus the **production gates** (§6). Without it, no organisation has a "today" outside the test harness, in development or in production.

**Questions:** Q-CAL-1, Q-CAL-2, Q-CAL-3 (by use), Q-CAL-4, and new Q-CAL-5 (CAL-2), Q-CAL-6 (binding scope), Q-CAL-7 (P3b timing). See §7.

---

## 1 · What exists (completed inventory)

Rev 1.0's table stands, with these corrections and additions:

| Piece | Where | Status |
|---|---|---|
| `GovernanceFoundingRegistrarCalendarAuthority` | `Organisation/Infrastructure/Calendar/` | merged, accepted **for development and test** (D-454); production locked (D-288) |
| **The founding-registrar authority day in a fixed zone, `Etc/GMT+12`** | the same file, `:43, :62` | D-452 Q-E2: a narrow exception, "allowed in this file only", not a precedent |
| **`ExecuteAttestedImportHandler`**: reads `OrganisationCalendarQuery::today()` before writing to Membership | `Organisation/Application/Import/…:114` | an existing consumer of `today()` |
| **`MembershipAttestedMembershipRecorder`**: Governance-to-Membership day conversion | Organisation Infrastructure, `:96` | the forward precedent for DB-3; an Organisation-hosted adapter for Membership |
| **The S2-4d withdrawal** `PostgresScheduledResignationStore::withdraw`: `localDateAt` at the clock reading | Membership Infrastructure, `:168` | a third user of Membership's port |
| MEM-06 executors: `localDateAt($organisation, $t)` at the close's own reading | `ScheduledResignationExecutor.php:43`, `HeldExclusionExecutor.php:50` | not in production until the port is bound **together with** the closer switch |
| `DateOrdinal`: Membership day ↔ ISO date, `DateTimeImmutable` in UTC | Membership, `:30-42` | a **storage** conversion, not an organisation-local date conversion |

---

## 2 · The calendar's authority (D-595, part 1)

### 2.1 What is settled
Unchanged from Rev 1.0 §2.1 (D-239, D-369, D-371, D-377, D-452, D-454), **for development and test.**

### 2.2 What is open (corrected, F-2)
- **(a)** Who may change a time zone (Q-CAL-1). Unchanged.
- **(b) Establishing it outside the test harness.** The handlers have no caller (D-452 Q-E4). In **development and test**, the authority is decided and only an entry point is missing. **For production, more is missing** (DEP-C1, §6).

### 2.3 Q-CAL-1: changing a time zone (risk corrected, F-6)
The options are as in Rev 1.0: **A** (none), **B** (the founding registrar), **C** (an administrator office). **The risk of A, corrected:**
- UTC offsets run from −12 to +14, a span of **26 hours**.
- A wrongly chosen zone can therefore put the organisation's "today" on the wrong date for **much of each day**, and on a date **two days** off at some instants.
- The error lasts, with no time limit, until an administrator office exists (D-377).
- History is kept, so past answers can be explained.

**Recommendation: A**, now with this risk stated, plus a backlog item for the administrator office. If the Principal judges the risk too large for production, **C** is the end state D-369 describes; B widens D-452 and D-377.

---

## 3 · The time-zone rules (corrected, F-10, F-11)
- **TZ-1:** no answer before establishment.
  - No zone recorded at all → `NotEstablished`.
  - An instant before the establishment instant → `BeforeCalendar`.
  - Never a date (D-374; `OrganisationCalendarQuery.php:47-48`).
- **TZ-2** and **TZ-3:** unchanged.
- **TZ-4:** no default ever: not UTC, the server's zone, a user's zone, the legacy column or the joining date (D-239, D-356). **One recorded exception:** D-452 Q-E2 computes the founding registrar's **authority day** in the fixed zone `Etc/GMT+12`, in one file only. It is narrow and "not a precedent".
- **TZ-5:** unchanged.

The tzdb residual risk is unchanged (PBDIGIT-440).

---

## 4 · Date-boundary behaviour (D-595, part 3)

### 4.1 "Now" and "today"
DB-1 and DB-2 are unchanged. The review confirmed (§7 there) that Membership's ledger clock and Organisation's calendar clock are **the same database clock on the same connection**. "Same clock" is not "same reading", though.

### 4.2 The mapping (scoped, F-5)
- **DB-3:** every conversion **between an organisation-local date and a day count** (a Governance `Day` or a Membership day) goes through `GovernanceDays` (D-356, D-412, D-415).
  - Membership day = Governance `Day` − `GovernanceDays::dayOf(1970, 1, 1)` (719 162).
  - Precedents in both directions: `GovernanceAttestedMembershipAuthority.php:63-65` and `MembershipAttestedMembershipRecorder.php:96`.
- **DB-4:** no context **converts an organisation-local date** by date arithmetic of its own: no zone handling, no hand-written offset, no `calendar` extension (D-415).
  - **Out of scope of DB-4:** storage conversions of an already-determined day, such as Membership's `DateOrdinal` (UTC, a day ↔ an ISO string), and Organisation's own zone rules (`PhpIanaZoneRules`). A slice-plan guard must not be written against them.

### 4.3 When the calendar cannot answer; and P3b (re-argued, F-3)
- **DB-5** and **DB-6:** unchanged.

**P3b and S3-1e: the register, both ways.**
- **For waiting for P3b:**
  - **D-356:** D-336's restriction (the interim `UnitsAsAt` refuses days before registration) "is delivered with" the minimum calendar, before S3-1e.
  - **D-595:** reaffirms "D-356 unchanged".
  - **The admission journey needs a competent organ** (D-355). Organs are established by `EstablishOrganHandler`, which reads `UnitsAsAt::asAt($organisation, $from)` with a caller-supplied day (`EstablishOrganHandler.php:48-50`). So the restriction **is** on the admission journey, not only on unit acts in the abstract.
- **For proceeding without it:**
  - **D-425 (2)** deferred P3b-2 as "not part of the minimum target … it protects Governance unit acts, not sending or posting", and recorded it as "**not a waiver**".
  - **D-426 (3)** moved all of P3b to PBDIGIT-418, "D-336's restriction stays unenforced by the interim adapter, **as D-336 (2) documents**".
  - The deferral's stated reason covers the newsletter and the forum, **not** admission.
- **My reading:**
  - The later, specific decisions (D-425 (2), D-426 (3)) govern **development and test**: they document the unenforced restriction as the known state.
  - D-356's "delivered with" is a **production** requirement for the admission journey, because a real organisation could otherwise establish an organ on a day before it existed.
- **This is for the Principal (Q-CAL-7).** I do not settle it.

---

## 5 · What remains to be specified (the consumer side)

### 5.1 CAL-1, Q-CAL-3 reframed **by use** (F-1, F-8, F-15)

**Placement (F-8):** the adapter for Membership's port is **owned and hosted by Organisation** (Organisation Infrastructure), as D-239 says ("Organisation (S4) owns the production implementation"). The precedent is `MembershipAttestedMembershipRecorder`. It converts by DB-3.

**Use 1: the MEM-06 executors and the S2-4d withdrawal.** They already hold a ledger clock reading `t` and call `localDateAt(organisation, t)`. **Bind the existing port** (Rev 1.0's option A). This is correct for them: the date is the date of the recorded instant.

**Use 2: the application admission's decision date (CAL-2), at T7.** There is **no ledger reading at T7**:
- `DecideAndAppend` asks the authority and decides with `decisionDate` **before** `append`;
- the ledger clock is read **inside the append**, under the row lock (`PostgresMemberRepository.php:303-309`).

The options:

| | What | For | Against |
|---|---|---|---|
| **2-B** | a `today(TenantId)` read at T7, through a method added to Membership's port over `OrganisationCalendarQuery::today()` | literally D-418's "today", and what CAL-2's words describe; the **code already takes this shape** (`ExecuteAttestedImportHandler.php:114`); `AdmitMember` and the append path are unchanged | the date is read **outside** the ledger transaction. Around local midnight, the decision date can be the day **before** the recorded instant's local date: a one-day backdate in a window of milliseconds, against D-590's "not backdated" |
| **2-B+** | 2-B, **plus a check inside the append**: the local date of the ledger reading must equal the decision date, otherwise the append is refused and the act is retried | closes the midnight window, so D-590 holds exactly | **changes the append path** (`PostgresMemberRepository`), which Rev 1.0 excluded; a small Membership change, with its own tests |
| 2-C | derive the decision date inside the append from the ledger reading | the date equals the recorded instant's date | the authority check needs the date **before** the append; it would reorder `DecideAndAppend`; a large change. **Not recommended** |

**Recommendation:** Use 1 binds the existing port. For use 2, **2-B+**, because D-590 is an explicit rule and the midnight window, though narrow, is real. **2-B** is acceptable only if the Principal accepts that window as a stated risk.

**Binding scope (F-15, Q-CAL-6):** `MembershipServiceProvider.php:125-128` says to bind the calendar and switch the closer to `ScheduledResignationExecutor` **TOGETHER, in one authorised change**, and binding also makes the S2-4d withdrawal usable. So binding CAL-1 **brings MEM-06's executors and the withdrawal into effect** in any environment where the binding applies. Rev 1.0 listed that only as an advantage. It is a scope question.

### 5.2 CAL-2, now a question (Q-CAL-5; F-4, F-14)
- **Today:** `AdmitMember::$decisionDate` is "D-5(a) Z1: … supplied by the caller (a UI default uses the organisation's time zone)". Z1 meant "commands always carry an explicit date; 'today' is only a UI default". **D-239 replaced Z1 only in its source** (`organisations.timezone` → Organisation's calendar).
- **The proposal:** for admissions **made through an application**, the decision date is the organisation's today (use 2), with **no override by the caller**. The effective date equals it (D-590). The command still carries an explicit date, so Z1's "commands carry an explicit date" holds. **Z1's "UI default" premise is changed.**
- **D-590's "no dependency on PL-13":** I read "this" there as future-dated recording. Under DB-5, CAL-2 makes every application admission depend on PL-13. The two are consistent, but the Principal should confirm the reading.
- **Under DB-5,** with no established zone, no application can be decided: it waits in `Recommended`. This is DB-5's rule (the D-149 analogy is removed).
- Other callers of `AdmitMember` (imports, officer admissions) are **not** changed by this proposal.

### 5.3 CAL-3: other consumers (completed, F-9)
- **Newsletter R1:** unchanged (D-426 (1)).
- **K-4:** unchanged.
- **Organisation Import** (`ExecuteAttestedImportHandler`): already reads `today()`. Whether its date checks treat a calendar refusal per DB-5 is **not verified** (RV-05 §11); the slice plan verifies it.

### 5.4 Q-CAL-4 (optional; premise corrected, F-7)
- D-371 has the platform check only that an evidence reference is present, that a basis is stated and that the date is valid. **No future-date check exists.** So an existence date recorded in the future is possible.
- An application admission dated today could then fall before the recorded existence.
- **Options:**
  - (a) no rule in R1;
  - (b) refuse an admission before the recorded existence (Membership would need the existence date: a new read);
  - (c) refuse recording an existence date in the future (an Organisation rule; amends D-371's "never judges").
- **Recommendation:** (a) for development. Before production, (c) is the smallest; it is the Principal's call, since it touches D-371.

---

## 6 · Dependencies (DEP-C1 corrected, F-2, F-13)

**DEP-C1: an entry point to establish the time zone and record existence, outside the test harness.** Without it, no organisation has a "today" in **development outside tests**, nor in production. Production also needs every one of these gates:

| Gate | Source |
|---|---|
| production is locked | D-288; D-454 (S-6e accepted for development and test only); `OrganisationCalendarQuery` docblock |
| no production recording of established existence until a correction or challenge procedure is decided | D-371, D-378 |
| the administrator office "must be defined and authorised before production"; **whether that is a production gate for the time zone** is P-4 | D-377 |

DEP-C2 … DEP-C4 are unchanged. **DEP-C5 (new):** MEM-06 go-live comes with CAL-1's binding (Q-CAL-6).

---

## 7 · Questions and gate outcome

| ID | Question | Options; recommendation | Class |
|---|---|---|---|
| Q-CAL-1 | Changing a time zone in the minimum capability | A (recommended, risk now stated) / B / C | essential |
| Q-CAL-2 (P-4) | When DEP-C1 is planned, and which production gates it carries (D-288, D-371, D-378, D-454; is D-377 one?) | — | essential before production |
| **Q-CAL-3 (P-5)** | CAL-1 shape **by use**: use 1 binds the existing port; use 2 is 2-B, **2-B+ (recommended)** or 2-C. Adapter owned and hosted by Organisation (D-239) | as stated | essential before the slice plan |
| Q-CAL-4 | Admission before the recorded existence | (a) for development; (c) before production | optional |
| **Q-CAL-5 (P-3)** | CAL-2: an application admission's decision date is the organisation's today, **no caller override**; Z1's UI-default premise changes; D-590's "no dependency on PL-13" read as about future-dated recording | adopt / keep Z1 (caller supplies, UI default) / caller may override a system default. **Recommendation: adopt** | essential before MEM-07 decision 5 |
| **Q-CAL-6** | Does CAL-1's binding bring MEM-06's executors and the S2-4d withdrawal into effect in the same change, as the provider requires? | A: yes, one authorised change (as the provider says); B: bind only for use 2 (contradicts the provider's instruction; needs a ruling). **Recommendation: A**, with MEM-06's own acceptance evidence | essential before the slice plan |
| **Q-CAL-7 (P-2)** | Does S3-1e wait for P3b-2 (D-356, D-595), or does the D-425 (2) / D-426 (3) deferral govern? | A: the deferral governs development and test, and P3b-2 is a **production gate** for the admission journey; B: S3-1e waits for P3b-2; C: the deferral governs everywhere. **Recommendation: A** | essential before S3-1e |

**Gate outcome: BLOCKED for a slice plan** until Q-CAL-1, Q-CAL-3, Q-CAL-5 and Q-CAL-6 are answered and this revision is re-reviewed and accepted.

## 8 · Review requirement (RB-17; D-585, R2)
- **Artefacts:**
  - this file and Rev 1.0 (both hashes);
  - RV-20261214-05;
  - the register entries Rev 1.0 listed, plus D-288, D-355, D-378, D-452 Q-E2 and Z1 (the slice-1b acceptance review :185-189);
  - the code in §1 and §1's disposition: `DecideAndAppend.php`, `PostgresMemberRepository.php:290-329`, `ExecuteAttestedImportHandler.php:100-121`, `EstablishOrganHandler.php:48-50`, `MembershipServiceProvider.php:120-131`, `DateOrdinal.php`.
- **Challenge points:**
  1. Is each disposition truthful?
  2. Is the by-use split correct, and is 2-B+'s midnight window real?
  3. Is §4.3 a fair reading of D-356 against D-425 (2) and D-426 (3)?
  4. Are the production gates complete?
  5. Is CAL-2 now presented as a question and not a rule?
  6. Is anything settled that belongs to the Principal?

**This design decides nothing, and accepts, approves and authorises nothing.**

## Appendix A · The acceptance checks (written before this revision)

```python
"""Acceptance checks for PL-13 calendar design Rev 1.1 (written BEFORE the revision)."""
import re, sys
try: t = open(sys.argv[1]).read().split("## Appendix A")[0]
except FileNotFoundError: print("FAIL: revision does not exist"); sys.exit(1)
f=[]
def need(c,m):
    if not c: f.append(m)
need("567ff0b3" in t and "5273f708" in t, "cites Rev 1.0 and review hashes")
for i in range(1,17):
    need(re.search(rf"^\| F-{i} \|", t, re.M), f"disposition row F-{i}")
for p in ["P-2","P-3","P-4","P-5"]:
    need(p in t, f"referral {p} carried")
need("appendInTransaction" in t or "inside the append" in t, "F-1: no ledger reading at T7 stated")
need("ExecuteAttestedImportHandler" in t, "F-1/F-9: today() precedent")
need("by use" in t, "F-1: Q-CAL-3 reframed by use")
need(all(d in t for d in ["D-288","D-371","D-378","D-377","D-454"]), "F-2: production gates listed")
need("D-336 (2)" in t and "EstablishOrganHandler" in t and "D-595" in t, "F-3: P3b argued from the register")
need("Z1" in t and "D-239" in t and re.search(r"Q-CAL-5", t), "F-4: CAL-2 as a question with Z1")
need("DateOrdinal" in t and "MembershipAttestedMembershipRecorder" in t, "F-5/F-9")
need("26 hours" in t, "F-6 corrected risk")
need("Etc/GMT+12" in t, "F-9/F-10 exception")
need("NotEstablished" in t, "F-11")
need("TOGETHER" in t or "together" in t, "F-15 binding scope")
need("nothing here is decided" in t.lower() or "decides nothing" in t.lower(), "no decision claimed")
need("Review requirement" in t, "review requirement")
print("\n".join("FAIL: "+x for x in f) if f else "PASS: all checks"); sys.exit(1 if f else 0)
```
