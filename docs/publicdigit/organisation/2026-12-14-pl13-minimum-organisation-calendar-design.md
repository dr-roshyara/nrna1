# PL-13: the minimum organisation calendar (design)

**Status:** DRAFT for independent review. **Design only** (D-581 (1)): no slice plan, no tests, no code. Nothing here is decided until the Principal decides it.
**Author:** PD-Architect (AST-024; activation act `docs/publicdigit/governance/2026-12-13-role-activation-act-PD-architect.md`).
**Date:** 2026-12-14. **Owner of the capability:** Organisation (D-239, D-369). **Consumers:** Membership (admission, MEM-06 executors), Governance (S3-1e, GOV-05), Communication (Newsletter R1).
**Authority:** D-595 ("the calendar's design must first establish its authority, its time-zone rules and its date-boundary behaviour"), with D-356 unchanged. Commissioned by PDGE on the Principal's "yes, send the jobs" (2026-12-14).
**Risk tier (classifier, `npm run engineering-path:classify`):** **R2**. The paths assessed are the ones a later slice would most likely touch:
- `app/Contexts/Membership/Application/Organisational/Ports/OrganisationCalendar.php` (R2);
- `app/Contexts/Organisation/Application/Published/OrganisationCalendarQuery.php` (R2);
- `app/Contexts/Membership/Infrastructure/Providers/MembershipServiceProvider.php` (R1);
- `app/Contexts/Organisation/Infrastructure/OrganisationServiceProvider.php` (R1).

The slice plan must reclassify its own paths.
**Engineering briefing:** skipped. EKS-85 is suspended for Session A (EKS-127 / G-3 decision record §12), and a briefing for Organisation would be refused (no package; MISSING_PACKAGE, as for C-1b).

---

## 00 · The four questions (D-593)

| Question | Answer |
|---|---|
| Which minimum-capability step does this advance? | Step **1.4** of the ordered path (DEVELOPMENT-STATUS): "Organisation calendar ('the date has arrived', time zone), the minimum form (PL-13)". |
| Which decision authorises it? | **D-595** (planning; design first), with **D-356** (the calendar comes before S3-1e and Newsletter R1). |
| Which dependency does it satisfy? | The prerequisite of step **1.5**, S3-1e / GOV-05 (PBDIGIT-389): the admission-authority link. Through D-426 (1), it also supports Newsletter R1's "today". |
| What is the evidence of completion? | This design committed; independent review (D-585, by tier); the Principal's acceptance. Only then may PD-Implementation-Engineer write a test-first slice plan (D-581 (2)). |

---

## 0 · Summary

**Most of PL-13 is already built.**
- P1 is accepted and merged (D-394), as are P3a (D-422) and P2 (D-424). The calendar-recording authority S-6e is accepted (D-454).
- The time-zone rules are decided (D-369, D-374, D-377, D-379), and so is the clock (D-418).
- What is missing is **not the calendar's model. It is how its consumers use it.**

**What remains for the minimum capability:**
1. **CAL-1:** a production answer to Membership's own calendar port (D-239), built over Organisation's published query. Today nothing binds it.
2. **CAL-2:** the rule that **an admission's decision date is the organisation's "today"**, read by the system, never typed in by a caller. Today `AdmitMember` takes `decisionDate` from its caller.
3. **CAL-3:** a stated date-boundary rule for every consumer: what happens when the calendar cannot answer.
4. **DEP-C1 (outside this design):** a way for a real organisation's time zone to be recorded outside tests. Today no caller exists (D-452 Q-E4); it waits for S-6c-2b. Without it no organisation has a "today" outside tests.

**Not needed for the minimum capability:** P3b, Governance's `OrganisationDays` and the two-phase `UnitsAsAt` (PBDIGIT-418). They stay deferred (D-426), for the reason given in §4.3.

**Questions for the Principal:** Q-CAL-1 (who may change a time zone; essential for D-595's "authority"), Q-CAL-2 (when DEP-C1 is planned; essential before production, not before development acceptance), Q-CAL-3 (the Membership answer: extend the existing port or add one; essential before the slice plan), and Q-CAL-4 (an admission dated before the organisation existed; optional).

---

## 1 · What exists (Canonical Discovery; read from the code and the register)

| Piece | Where | Status | Decisions |
|---|---|---|---|
| Time-zone history aggregate `OrganisationTimeZone`: `establish`, `change` (domain only), `settingAt` | `Organisation/Domain/Calendar/OrganisationTimeZone.php` | merged (P1) | D-369, D-374, D-377, D-379 |
| Established existence (date and basis) `EstablishedExistence` | `Organisation/Domain/Calendar/` | merged (P1) | D-371 |
| Commands `EstablishTimeZone`, `RecordEstablishedExistence`, guarded by `CalendarAuthority` | `Organisation/Application/Calendar/` | merged; **no `app/` or `routes/` caller** (tripwire, D-452 Q-E4) | D-376, D-452, D-454 |
| The one production authority `GovernanceFoundingRegistrarCalendarAuthority` (the founding registrar, for both acts) | `Organisation/Infrastructure/Calendar/`; bound in `OrganisationServiceProvider` | merged (S-6e) | D-416, D-452, D-454 |
| Published query `OrganisationCalendarQuery`: `localDateAt(org, epochMicros)`, `today(org)`, `establishedExistence(org)` | `Organisation/Application/Published/` | merged (P1, P2) | D-369, D-371, D-374, D-418 |
| Answers: `LocalDateAnswer` (a year, month and day, or a refusal: `NotEstablished`, `BeforeCalendar`, `Unavailable`) | same | merged | D-374, R2-3 |
| The clock: the organisation database's clock (`OrganisationDatabaseClock`) | `Organisation/Infrastructure/Calendar/` | merged (P2) | D-418 |
| IANA zone rules (`PhpIanaZoneRules`), accepting only true zones | same | merged (P2; PBDIGIT-430) | D-424, D-502 |
| Store: append-only tables in each organisation's own database | migration `…_500100` | merged (P2) | D-424 |
| `GovernanceDays`: the one conversion between a calendar date and a Governance `Day` (day 0 = 0001-01-01) | `Governance/Application/Organisational/PublishedLanguage/` | merged (P3a) | D-412, D-415, D-422 |
| K-4 `MembersOfScopeAsAt` uses `localDateAt` | `Organisation/Application/Published/` | merged | O-1 (PBDIGIT-448, accepted D-554, not merged) is referenced only |
| Membership consumer port `OrganisationCalendar::localDateAt(TenantId, Instant): TimePoint` (a Membership day, 1970 epoch) | `Membership/Application/Organisational/Ports/OrganisationCalendar.php` | **defined; nothing binds it** (`MembershipServiceProvider.php:126-131`) | D-239 |
| Membership's day conversion towards Governance: `GovernanceDays::dayOf(1970,1,1) + membershipDay` | `GovernanceAttestedMembershipAuthority.php:63-65` | merged (S-4) | D-412, D-415 |
| P3b: Governance `OrganisationDays`, the existence boundary in `UnitsAsAt` | PBDIGIT-418 | **deferred** | D-420, D-425, D-426 |
| The runtime PHP version and tzdb source | PBDIGIT-440; D-594 assessment | **open** | D-594 |

**Consequence:** this design adds no aggregate, value object or Organisation port. It consumes what exists and specifies only the consumer side and the open authority question.

---

## 2 · The calendar's authority (D-595, part 1)

### 2.1 What is settled
- **The time zone is an Organisation fact,** set in the organisation's settings by its owner or administrator. It is never inferred from the server, a user or the legacy `organisations.timezone` (D-239, D-369).
- **Establishing the first time zone** is done by **the founding registrar** (D-377: "the founding registrar's initial establishment is read as the organisation setting its time zone under D-369"; the authority adapter D-452, D-454).
- **Recording the established existence** is done by the founding registrar, from evidence (D-148, D-371, D-452 Q-E3).
- **There is no change command** (D-377). The domain method `change` exists for domain behaviour and tests only.

### 2.2 What is open
**(a) Who may change a time zone after it is established.** D-377 says changes "wait for an organisation administrator office, which must be defined and authorised before production". No such office exists. D-160, D-193 R-B and D-311 exclude the legacy roles, platform contacts and service-provider roles.

**(b) Who can establish it at all, outside tests.** The handlers have no caller (D-452 Q-E4: "no `app/` or `routes/` caller … until the page or S-6c-2b is authorised"). S-6c-2b is deferred. This is a **delivery dependency** (DEP-C1), not a modelling gap. The authority is decided; only the entry point is missing.

### 2.3 Q-CAL-1: changing a time zone in the minimum capability (essential: D-595 asks for "the authority")

| Option | What it means | For | Against |
|---|---|---|---|
| **A (recommended): no change in the minimum capability** | D-377 stands. A wrongly chosen zone stays until an administrator office is defined (its own decision). | No new authority invented; nothing to build; the D-379 rules are already in the domain for later. | A founding registrar's mistake cannot be corrected before that office exists. The effect is bounded: a wrong zone shifts "today" by at most a day around midnight, and history is kept. |
| B: the founding registrar may change it until an administrator office exists | Add `change-time-zone` as a third act for the existing S-6e adapter; a forward-only, reasoned change (D-379). | Mistakes can be corrected early. | Widens D-452 (two acts only) and D-377. It gives a founding role a standing power that D-369 assigns to the owner or administrator. |
| C: define an organisation administrator office now | Governance defines the office; the change command checks it. | The end state D-369 describes. | A Governance design of its own; not on the minimum path (D-423); it would delay step 1.5. |

**Recommendation: A.** Record the accepted risk explicitly, and add the administrator office to the backlog as the trigger for a change command.

---

## 3 · The time-zone rules (D-595, part 2)

All are **already decided**. They are restated here so that consumers rely on one text.

- **TZ-1** The answer exists only from the moment the first time zone is established. Before that, the answer is a refusal (`BeforeCalendar`), never a date (D-374).
- **TZ-2** A later setting takes effect no earlier than when it is recorded, strictly after the last one, with a reason. Earlier settings are never rewritten (D-369, D-379).
- **TZ-3** Zones are IANA identifiers the installed rules know exactly. A zone or date the installed rules cannot use is `Unavailable` (D-424, D-502).
- **TZ-4** No default ever: not UTC, the server's zone, a user's zone, the legacy column or the joining date (D-239, D-356, the docblock of `OrganisationCalendarQuery`).
- **TZ-5** The local date of an instant is computed only by Organisation's zone rules. No other context holds a time zone or converts with one (D-239, "the domain never sees a time zone").

**Residual risk (named, not resolved):** the tzdb version is a deployment fact (PBDIGIT-440). If a tzdb update changes a zone's rules, the local date of a past instant can change. D-594's PHP assessment covers the runtime; **whether a tzdb upgrade is a recorded operational event** is PBDIGIT-440 question 3. This design does not depend on the answer.

---

## 4 · Date-boundary behaviour (D-595, part 3)

### 4.1 "Now" and "today"
- **DB-1** An organisation's "now" is its own database's clock (D-418). "Today" is the local date of that "now" in the time zone in force at that instant (`OrganisationCalendarQuery::today`).
- **DB-2** "The date has arrived" for a date *d* means: today (DB-1) is on or after *d*. A consumer never compares against a server date.

### 4.2 The mapping between the three day counts
There is one civil date and three representations of it:

| Representation | Owner | Form |
|---|---|---|
| Organisation's answer | Organisation | year, month, day (`LocalDateAnswer`) |
| Membership day | Membership | an ordinal counting from 1970-01-01 (`TimePoint`) |
| Governance `Day` | Governance | an ordinal counting from 0001-01-01 (D-412) |

- **DB-3** **Every conversion goes through `GovernanceDays` only** (D-356, D-412, D-415, the I-2 guard):
  - year, month, day → Governance `Day`: `GovernanceDays::dayOf(y, m, d)`;
  - Governance `Day` → Membership day: `day − GovernanceDays::dayOf(1970, 1, 1)`. This is already done in reverse by `GovernanceAttestedMembershipAuthority.php:63-65`.
- **DB-4** No context writes a date arithmetic of its own (no `DateTime`, no hand-written offset, no PHP `calendar` extension).

### 4.3 When the calendar cannot answer
- **DB-5** An answer that is not a date (`NotEstablished`, `BeforeCalendar`, `Unavailable`) is **undetermined**: the act waits or is refused, **and nothing is recorded**. It is never defaulted (D-426 (1), D-419).
- **DB-6** A tenant mismatch (`NotTheRoutedOrganisation`) and store failures propagate; they are never turned into an answer (D-452 D-S2).

**Why P3b is not needed here.**
- P3b protects Governance acts that need the organisation's **units** (`EstablishOrgan`, `AttachUnit`) against days before the organisation existed (PBDIGIT-418 business need).
- S3-1e's admission check asks whether an office-holder may admit **on a given `Day`**. The existing Governance checks take a `Day` and are not changed (D-425 (1)).
- The minimum path therefore does not need P3b. **Reviewer to challenge:** whether S3-1e's admission check will need the unit view (for example, to check the root unit). If so, P3b returns to the Principal.

---

## 5 · What remains to be specified (the consumer side)

### 5.1 CAL-1: Membership's production calendar answer (D-239)
- **Need:** Membership must be able to ask "what is this organisation's date?" in production. Two uses: admission's decision date (CAL-2), and the MEM-06 executors (scheduled resignation, held exclusion), which stay fail-closed today.
- **Q-CAL-3 (essential before the slice plan): the shape.**

| Option | What | For | Against |
|---|---|---|---|
| **A (recommended): bind the existing port** | An Infrastructure adapter for `OrganisationCalendar::localDateAt(TenantId, Instant)` over `OrganisationCalendarQuery::localDateAt`, converting by DB-3. The instant Membership passes is its ledger clock reading. | Uses D-239's port as decided; no second port; it also unblocks MEM-06. | The answer is "the date at the ledger instant", not literally Organisation's `today()`. **This is only the same thing if the ledger clock and the organisation clock are the same database clock.** I have not verified that; it is a reviewer check (§8, point 4). |
| B: add a `today(TenantId)` method to the port, over `OrganisationCalendarQuery::today()` | Literally D-418's "today". | No clock question. | A second clock read, outside the ledger transaction; a widened consumer port. |

- **The failure rule:** the port's contract already says "any failure must throw". DB-5's refusals therefore become an exception that stops the act (nothing recorded). The slice plan must name it, so that it is not mistaken for an infrastructure error (Rule 8).

### 5.2 CAL-2: an admission's decision date comes from the calendar
- **Today:** `AdmitMember::$decisionDate` is a caller-supplied integer (`AdmitMember.php:20`). The handler passes it to the authority check and the ledger (`AdmitMemberHandler.php:54, :60`).
- **Rule (proposed, for MEM-07 decision 5 and S3-1e):**
  - for an admission made through an application, the decision date is the organisation's today at the moment the decision is performed (CAL-1). It is not taken from the office-holder or the page;
  - the effective date equals it (D-590);
  - the Governance check is asked for the same civil day, converted by DB-3.
- **Where it applies:** in MEM-07's application service (T7), which builds `AdmitMember`. **`AdmitMember` itself is not changed by this design.** Whether other callers of `AdmitMember` may still supply a date is MEM-07's and the slice plan's question, not the calendar's.
- **Consequence of DB-5:** if the organisation has no established time zone, no application can be decided. The application waits in `Recommended`, consistent with D-149 ("applications wait as pending").

### 5.3 CAL-3: other consumers
- **Newsletter R1** (D-426 (1)): takes today as `GovernanceDays::dayOf(…)` applied to `OrganisationCalendarQuery::today()`, within its own slice, under DB-5. **Unchanged; this design only confirms it.**
- **K-4** (`MembersOfScopeAsAt`): already uses `localDateAt`. Unchanged.

### 5.4 Q-CAL-4 (optional): an admission dated before the organisation's established existence
- Should an admission whose decision date falls before the recorded existence start be refused?
- In the minimum capability, the decision date is today (CAL-2), so this cannot arise unless the existence date were recorded in the future, and D-371 rules that out by recording from evidence.
- **Recommendation:** no rule in R1. Note it for an admission that carries a past date (for example a corrected record), which is not in scope.

---

## 6 · Dependencies

| ID | Dependency | Owner | Effect |
|---|---|---|---|
| DEP-C1 | An entry point that lets the founding registrar establish the time zone (and record existence) outside tests: S-6c-2b or a page (D-452 Q-E4) | Organisation / Platform | **Without it no organisation has a "today" outside tests**, so no admission can be decided in production (DB-5). Development and test are not affected. **Q-CAL-2:** when is it planned? Essential before production. |
| DEP-C2 | S3-1e / GOV-05 (PBDIGIT-389) | Governance | Follows this design (D-595); **not started.** It consumes DB-3 and CAL-2. |
| DEP-C3 | D-594's PHP 8.4/8.5 assessment and PBDIGIT-440's tzdb source | Platform / operations | TZ-3 answers depend on the installed tzdb (§3 residual risk). |
| DEP-C4 | MEM-07 decision 5 (the application's write path) | Membership | Applies CAL-2 at T7. |

---

## 7 · Open questions and gate outcome

| ID | Question | Class | Who answers |
|---|---|---|---|
| Q-CAL-1 | Changing a time zone in the minimum capability: A (none), B (founding registrar), C (administrator office) | essential (D-595 "authority") | the Principal |
| Q-CAL-2 | When DEP-C1 (the establishing entry point) is planned | essential before production; not before development acceptance | the Principal |
| Q-CAL-3 | CAL-1 shape: A (bind the existing port) or B (add `today`) | essential before the slice plan | the Principal, after review point 4 |
| Q-CAL-4 | Refuse an admission dated before the established existence | optional | the Principal |

**Gate outcome: BLOCKED for a slice plan** until Q-CAL-1 and Q-CAL-3 are answered and the design is reviewed and accepted. Nothing in it is ready for implementation.

---

## 8 · Review requirement (RB-17; D-585 by tier, R2)

**Artefacts:**
- this design, with its SHA-256;
- the register entries D-239, D-336, D-356, D-369, D-371, D-374, D-376, D-377, D-379, D-412, D-415 … D-420, D-422, D-424 … D-426, D-452, D-454, D-502, D-590, D-594, D-595, in operative text;
- PBDIGIT-418, PBDIGIT-440, PBDIGIT-389;
- the code, read only: `Organisation/Domain/Calendar/*`, `Organisation/Application/Calendar/*`, `Organisation/Application/Published/{OrganisationCalendarQuery,LocalDateAnswer,CalendarRefusal}.php`, `Organisation/Infrastructure/Calendar/*`, `OrganisationServiceProvider.php`, `GovernanceDays.php`, `Membership/.../Ports/OrganisationCalendar.php`, `MembershipServiceProvider.php:115-145`, `AdmitMember.php`, `AdmitMemberHandler.php`, `GovernanceAttestedMembershipAuthority.php`, `LedgerClockReader.php` and its PostgreSQL implementation.

**Questions for the reviewer to challenge:**
1. Is §1's inventory complete and accurate? Is there any calendar piece the design missed, or claims that does not exist?
2. Does the design invent any new authority, rule or concept not grounded in the register? (It should invent none; Q-CAL-1 B and C are options only.)
3. Are TZ-1 … TZ-5 faithful to the decisions they cite?
4. **The clock question (Q-CAL-3 A):** are Membership's ledger clock and the organisation's calendar clock (D-418) the same database clock? If not, is option A wrong?
5. Is DB-3 the only conversion, and is the Membership ↔ Governance offset correct?
6. Is the "P3b not needed" claim (§4.3) correct for S3-1e?
7. Does CAL-2 conflict with D-589 (reuse the existing admit act) or D-590 (effective date = decision date)?
8. Does DB-5 hold for every consumer, with no route to a default date?
9. Is DEP-C1 stated truthfully (no caller, S-6c-2b deferred)?
10. Is the §00 block truthful?
11. Does anything here state more than the evidence supports?

**This design accepts, approves and authorises nothing.**
