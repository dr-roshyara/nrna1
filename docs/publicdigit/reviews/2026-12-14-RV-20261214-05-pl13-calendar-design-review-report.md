# RV-20261214-05: Independent review of the PL-13 minimum organisation calendar design

**Verdict: REVISE AND RESUBMIT.** No BLOCKER and no CRITICAL. Four MAJOR findings, six MODERATE, six MINOR. The verdict is an opinion. It accepts, approves and authorises nothing.

## Independence declaration (first, as the procedure requires)

| Claim | Status |
|---|---|
| I hold no author context | **Self-reported.** I am a fresh pd-reviewer subagent. I had no part in the subject or its commission. I cannot verify my own freshness. |
| How I run | I am a **subagent of the /role-pd-reviewer skill session**, not a top-level session. The commission says the reviewer is started "in its own session". I share a host session with the agents running RV-20261214-01, -02, -03 and -06, but not their agent context. **D-579 F-5 ("a fresh subagent is not PD-Reviewer") is pending the Principal's ruling P-1.** If P-1 upholds F-5, this report is not a PD-Reviewer report and should be read as advisory only. |
| Who receives the report first | This report goes back to the invoking skill session, not straight into the Principal's terminal. The procedure's step 5 is therefore met only if that skill session is the Principal's own session, as the invoker says. I cannot verify that. |
| Read-only | **Fact.** My tools are Read, Grep and Glob. I wrote, edited and ran nothing. |
| Hashes | **I cannot compute any hash.** Every hash below is `source-declared`. |
| What this document proves | It does not prove independence. A review run inside the author's session would look the same from inside. |

## 1 · Review identity
- RV-20261214-05. Reviewer: PD-Reviewer (AST-023), running as a subagent. Date: 2026-12-14.
- Subject author: PD-Architect (AST-024). Authority for the subject: D-595, design only.

## 2 · Commission (activation check and commission check)

**Activation: ACTIVATED.** Scope: Stage 1, independent review. Date: 2026-12-13.
- `.claude/platform/registry.yaml` shows AST-022 and AST-023 at `adoption: verify`, each with `entry_approved: 2026-12-13`.
- The act `docs/publicdigit/governance/2026-12-13-role-activation-act-PD-reviewer.md` was issued by the Principal on 2026-12-13 and names this role.
- Its RB-17 condition is marked satisfied by `docs/publicdigit/governance/2026-12-13-review-independence-procedure.md`.
- Neither the act nor the registry records a hash for this agent file, so there was no hash to check.
- Residual limits recorded in the act itself: its provenance is conversation-borne (RB-26), and the ARB and the product authority are the same person.

**Commission: established, with one gap and one note.**
- Present: the subject by path, full SHA-256 and commit; the scope and the exclusions; the questions (the 11 points plus (a) to (g)); the author and role; the Principal's recorded approval with conditions; the Principal starts the reviewer.
- **Fingerprinting gap:** only the subject is pinned by full SHA-256.
  - The other artefacts are named by reference only: the subject's §8 list, "the register at HEAD" and "code read only".
  - I read the **working tree**. Without a shell I cannot confirm it equals HEAD `9ed057309`.
  - The git snapshot shows uncommitted changes in many files. One is `docs/publicdigit/DEVELOPMENT-STATUS.md`, which I read for §00. Whether the register file is modified is cut off in the snapshot.
- **Note:** PDGE prepared the commission, and PDGE also commissioned the design. PDGE is not the author (PD-Architect is). The Principal's approval is recorded. I record no conflict.

## 3 · Sources (register; all hashes `source-declared`)

| Source | Hash / revision | Verification status |
|---|---|---|
| Commission `docs/publicdigit/reviews/2026-12-14-RV-20261214-05-pl13-calendar-design-review-commission.md` | `b1750ae1…11b01022` at 50fca2568 | source-declared (skill session) |
| Subject `docs/publicdigit/organisation/2026-12-14-pl13-minimum-organisation-calendar-design.md` | `567ff0b31e06df9bcfeb29903a8a1e8163672e7f77b37685e28c822c26cbb3ea`, commit 2d8b3e13a | source-declared (commission and skill session agree) |
| Register `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md` | `5f49f764…e10` at HEAD 9ed057309 | source-declared; I read the working tree |
| PBDIGIT-418, -440, -389 backlog files; DEVELOPMENT-STATUS.md; the code listed in §4 | not fingerprinted | read from the working tree; unpinned |

## 4 · Work inspected

**Register entries read in operative text:** D-239, D-336, D-355 to D-357, D-369 to D-374, D-375 to D-380, D-411 to D-426, D-449/452 to D-454 (§11.249 to 11.251), D-589 to D-597, and part of D-205.

**Background:** the Z1 alternatives in `docs/publicdigit/reviews/2026-10-09-membership-slice1b-acceptance-review-and-slice2-decision-closure.md:185-189`.

**Code (Organisation):**
- `OrganisationCalendarQuery.php`
- `OrganisationDatabaseClock.php`
- `GovernanceFoundingRegistrarCalendarAuthority.php` (grep)
- `OrganisationServiceProvider.php` (grep)
- the `Routed*Repository` calendar adapters
- `EstablishedExistence.php` and `RecordEstablishedExistenceHandler.php` (grep)
- `ExecuteAttestedImportHandler.php:100-121`
- `MembershipAttestedMembershipRecorder.php` (grep)

**Code (Membership):**
- `OrganisationCalendar.php`
- `MembershipServiceProvider.php:100-150`
- `AdmitMember.php`, `AdmitMemberHandler.php`
- `DecideAndAppend.php` (grep)
- `PostgresMemberRepository.php:290-329`
- `LedgerClockReader.php`, `PostgresLedgerClockReader.php`, `InstantMicros.php`
- `RoutedMemberRepository.php`
- `PostgresScheduledResignationStore.php:40-189`
- `DateOrdinal.php` (grep)
- `GovernanceAttestedMembershipAuthority.php`

**Code (Governance and Platform):**
- `EstablishOrganHandler.php`, `Ports/UnitsAsAt.php`
- Platform `ContainerRoutedOrganisation::connectionFor`

**Tests:** `tests/Architecture/OrganisationCalendarCallerTest.php`.

## 5 · Verification performed
Reading and searching only. Nothing was executed, so there are no exit codes. The searches that carry evidence:
- callers of `EstablishTimeZone(Handler)` and `RecordEstablishedExistence(Handler)` outside docs and tests;
- writers of `org_calendar_time_zone*` outside docs and tests;
- every `localDateAt` and `today(` call under `app/`;
- every user of `UnitsAsAt` under `app/`.

## 6 · Findings

### MAJOR

**F-1 · The recommended Q-CAL-3 option A does not fit CAL-2 as it is placed, and the question's framing is not neutral. (Questions b, e, f; point 4)**
- **Evidence:**
  - CAL-2 sets the decision date in MEM-07's application service (T7), which builds `AdmitMember`, and `AdmitMember` is left unchanged (§5.2).
  - `AdmitMember.decisionDate` must exist before the handler runs.
  - `DecideAndAppend` asks for authority and decides (`decideAdmit(…decisionDate…)`) **before** `append`. `DecideAndAppend.php:26,71,90`; `AdmitMemberHandler.php:54,60`.
  - The ledger clock is read only inside `appendInTransaction`, under the ledger-clock row lock (`PostgresMemberRepository.php:303-309`).
  - So at T7 there is no "ledger clock reading" that could be passed to `localDateAt`, which is what option A assumes ("The instant Membership passes is its ledger clock reading").
  - CAL-2's own words, "the organisation's today at the moment the decision is performed", describe `today()`, which is option B.
  - The drawback the design gives B ("a second clock read, outside the ledger transaction") applies to any date computed at T7, under A as well.
  - A precedent already in the code takes B's shape: `ExecuteAttestedImportHandler.php:114` reads `OrganisationCalendarQuery::today()` before writing to Membership.
- **Impact:** the Principal is asked to choose A "after review point 4" on a premise that does not hold for CAL-2. A is still right for the MEM-06 executors and the S2-4d withdrawal, which already read `localDateAt` at the ledger reading (`ScheduledResignationExecutor.php:43`, `HeldExclusionExecutor.php:50`, `PostgresScheduledResignationStore.php:168`).
- **Required outcome:** reframe Q-CAL-3 by use. State how CAL-2 gets its instant or date at T7, or say that CAL-2 needs a change to `AdmitMember` or to the append path, which the design currently excludes.

**F-2 · DEP-C1 and §2.2(b) claim more than the evidence supports for production. (Questions d, g; points 9, 11)**
- **Evidence:** §2.2(b) says "The authority is decided; only the entry point is missing." The register says more is missing for production:
  - D-454: "Production remains locked (D-288)." S-6e is accepted **for development and test** only.
  - D-371 and D-378: no production recording of established existence until a correction or challenge procedure is decided. DEP-C1 explicitly includes "(and record existence)".
  - D-377: the administrator office "must be defined and authorised before production". One reading makes this a production gate (see referral P-4).
  - `OrganisationCalendarQuery`'s docblock: "development and test only, D-288".
- **Impact:** Q-CAL-2 ("when is DEP-C1 planned") understates what production needs.
- **Required outcome:** list every production gate under DEP-C1, or limit the claim to development and test.
- **The rest of DEP-C1 is accurate (question d):**
  - no `app/`, `routes/` or `database/` caller of either handler;
  - no other writer of the calendar tables outside the migration and the repository;
  - the tripwire `OrganisationCalendarCallerTest` enforces it;
  - S-6c-2b's design is "on record, not decided" (register around line 2712).

**F-3 · The argument that P3b is not needed for S3-1e is incomplete. (Question c; point 6)**
- **Evidence:**
  - §4.3 looks only at the admission **check** (which takes a `Day`).
  - D-355 says admission is decided by a competent organ's resolution. That organ must exist, and organs are established by `EstablishOrganHandler`, which reads `UnitsAsAt::asAt($organisation, $from)` with a caller-supplied `from` day (`EstablishOrganHandler.php:48-50`).
  - Without P3b, the D-336 restriction stays unenforced on the admission journey, not only on "unit acts" in the abstract.
  - D-356 says D-336's restriction "is delivered with" the minimum calendar, "before S3-1e". D-595, two weeks after D-425 and D-426, reaffirms "D-356 unchanged".
  - D-425 and D-426 deferred P3b because it "protects Governance unit acts, not sending or posting". That reason covers Newsletter and Forum, not admission.
  - §4.3 does not mention D-356's "delivered with it" clause or the D-595 reaffirmation.
- **Assessment:** the conclusion can be defended on D-425 (2) and D-426 (3), which say "D-336's restriction stays unenforced … as D-336 (2) documents". The design should argue that from the register. As written, its stated reason does not get there.
- **Required outcome:** address D-356, D-595 and the organ-establishment path explicitly, and return the timing question to the Principal (P-2).

**F-4 · CAL-2 is a proposed new rule but is not among the questions for the Principal. (Questions a, e, f)**
- **Evidence:**
  - §5.2 proposes "the decision date … is not taken from the office-holder or the page". §0 says "never typed in by a caller".
  - The code's basis for `decisionDate` is "D-5(a) Z1: … supplied by the caller (a UI default uses the organisation's time zone)" (`AdmitMember.php:19`).
  - Z1 was "commands always carry an explicit date; 'today' is only a UI default".
  - D-239 replaced Z1 **only in its source** (`organisations.timezone`).
  - CAL-2 removes the caller's ability to override for application admissions. It is labelled "proposed", but Q-CAL-1 to Q-CAL-4 do not include it, and the design does not cite Z1 or D-239's note on Z1.
- **Consistency with D-590 and D-589 (question e):**
  - CAL-2 agrees with D-590 (the effective date equals the decision date; not backdated or future-dated) and with D-589 (reuse of the `admit` act).
  - It still carries an explicit date at command level, so it is consistent with Z1's "commands carry an explicit date". It departs from Z1's "UI default" premise.
  - D-590 says "no dependency on PL-13 for this". Under DB-5, CAL-2 makes every application admission depend on PL-13. The two can be read consistently (D-590's "this" is future-dated recording), but the design should say so.
- **Required outcome:** add CAL-2 as a question for the Principal, with Z1 and D-239 cited.

### MODERATE

**F-5 · DB-3 and DB-4 are wider than the register and false of existing code. (Question a; point 5)**
- DB-4, "No context writes a date arithmetic of its own (no `DateTime` …)", is not a register rule. D-415's "framework-free, no `calendar` extension" applies to P3a's conversion.
- Existing code contradicts it: Membership's `DateOrdinal` converts a Membership day to and from an ISO date with `DateTimeImmutable` in UTC (`DateOrdinal.php:30-42`), and Organisation's `PhpIanaZoneRules` uses PHP date and time classes.
- DB-3's "every conversion goes through `GovernanceDays` only" ignores the same storage conversion.
- The offset is correct: Membership day = Governance day − `GovernanceDays::dayOf(1970,1,1)`, which is 719 162 by D-412.
- DB-3 also misses the forward precedent `MembershipAttestedMembershipRecorder.php:96`.
- **Required outcome:** scope both rules to converting between an organisation-local date and a day count, so that a slice-plan guard is not written against existing code.

**F-6 · The risk stated for Q-CAL-1 option A is wrong. (Questions f, g)**
- "A wrong zone shifts 'today' by at most a day around midnight" is false in general.
- UTC offsets run from −12 to +14, a span of 26 hours, so a wrong zone can move the local date by one day for most of the day, and by two days at some instants.
- The error also lasts with no limit until an administrator office exists.
- **Required outcome:** correct the risk statement before the Principal is asked to accept it.

**F-7 · The premise of Q-CAL-4 is false. (Question g)**
- "D-371 rules that out by recording from evidence" is not correct.
- D-371 says the platform checks only that an evidence reference is present, that a basis is stated and that the date is a valid date, and that it never judges the evidence.
- No check against a future date was found in `EstablishedExistence.php` or `RecordEstablishedExistenceHandler.php`.
- So the case Q-CAL-4 asks about can occur. It is optional, but its rationale needs correcting.

**F-8 · CAL-1 does not say who owns the adapter. (Point 2; ownership)**
- D-239 says "Organisation (S4) owns the production implementation" of Membership's port.
- Q-CAL-3 A says "an Infrastructure adapter" without naming the context, and the risk-tier paths list both providers.
- Precedent for an Organisation-hosted adapter: `MembershipAttestedMembershipRecorder` in Organisation Infrastructure.
- **Required outcome:** state the placement and cite D-239.

**F-9 · The §1 inventory is incomplete. (Point 1)** Missing:
- `ExecuteAttestedImportHandler` (Organisation Import), an existing consumer of `today()`. CAL-3 promises "a stated date-boundary rule for every consumer" and does not list it.
- `MembershipAttestedMembershipRecorder`, the existing Governance-to-Membership day conversion.
- D-452 Q-E2: the founding-registrar authority day is computed in a fixed zone, `Etc/GMT+12` (`GovernanceFoundingRegistrarCalendarAuthority.php:43,62`). It is a narrow override of D-356 and D-426 (1).
- The S2-4d withdrawal path (`PostgresScheduledResignationStore::withdraw`), a third user of Membership's port.

**F-10 · TZ-4 restates the rules "so that consumers rely on one text" but leaves out the D-452 Q-E2 exception. (Point 3)**
- The exception is narrow and "not a precedent", but a single reference text should mention it.
- TZ-1, TZ-2, TZ-3 and TZ-5 are otherwise faithful to D-374, D-369 with D-379, D-424 with D-502, and D-239.

### MINOR

- **F-11:** TZ-1 says the answer before establishment is `BeforeCalendar`. When no zone has been established at all, the code returns `NotEstablished` (`OrganisationCalendarQuery.php:47-48`). `BeforeCalendar` applies only to instants before the establishment instant.
- **F-12:** §0 says P3a, P2 and S-6e are "accepted" without D-422, D-424 and D-454's qualifier "for development and test". §1 calls the S-6e adapter "the one production authority" while D-454 keeps production locked.
- **F-13:** §0 item 4 says "no organisation has a 'today' outside tests", while DEP-C1 says "Development and test are not affected". Development outside the test harness has no entry point either.
- **F-14:** "consistent with D-149" is an analogy. D-149 is about missing admission authority, not the calendar.
- **F-15:** Binding Membership's port is not neutral in scope. `MembershipServiceProvider.php:125-128` requires binding the calendar and switching the closer "TOGETHER, in one authorised change", and binding makes the S2-4d withdrawal usable in production. The design lists "unblocks MEM-06" only as an advantage.
- **F-16:** The design does not reconcile with D-426 (2) ("the calendar CODE the minimum target needs is complete") or D-426 (1) (consumers adopt the calendar "within its own slice"). CAL-1 fits D-426 (1), but saying so would prevent a reader thinking D-426 was contradicted.

## 7 · Architecture assessment

**Ownership:**
- Organisation owns the time zone, the clock and the published query.
- Governance owns `GovernanceDays`.
- Membership owns the consumer port.
- K-4 is untouched. No new aggregate, value object or Organisation port is introduced, which is correct.
- Open item: who owns the CAL-1 adapter (F-8).

**The clock question (b):**
- **Yes, it is the same database clock.** This is verified from the code; no register decision states it.
- Membership's `PostgresLedgerClockReader` and Organisation's `OrganisationDatabaseClock` both read `clock_timestamp()`.
- They read it on the **same `Connection` instance**: Platform's `ContainerRoutedOrganisation::connectionFor` returns `OrganisationContext->connection`, and both `RoutedMemberRepository` and the Organisation calendar adapters call it.
- The microsecond conversions differ (a `::bigint` cast against `floor`), but `clock_timestamp()` already has microsecond precision, so the results agree.
- **So option A is not wrong on clock grounds.** "Same clock" is not "same reading", though: A gives the date at the ledger reading, which is the instant recorded.
- A fails for a different reason, F-1.

## 8 · Requirements assessment

**Questions to the Principal:**
- Q-CAL-1 to Q-CAL-4 are not complete. CAL-2 is missing (F-4).
- Q-CAL-3 is framed on a wrong premise (F-1).
- The risk text for Q-CAL-1 is wrong (F-6), and the rationale for Q-CAL-4 is wrong (F-7).
- Q-CAL-2 understates production (F-2).

**What holds up:**
- Traceability to D-595's three parts is clear.
- §00 is truthful against DEVELOPMENT-STATUS rows 1.4, 1.5 and 1.5b (working tree) and against D-593.
- DB-5 holds for the consumers named (point 8). For `ExecuteAttestedImportHandler`'s refusal handling it is **not verified**, because I did not read `checks->dates`.

**Challenge point 7:** CAL-2 does not conflict with D-589 or D-590 (see F-4).

## 9 · TDD assessment
Not applicable. This is a design only, with no tests or code by its own statement. Nothing was executed.

## 10 · Commission compliance
I stayed within scope. S3-1e's design, the person-record design, slice plans and code changes were not reviewed.

I read code only to check claims, which is within "code read only". The CAL-1 binding remark (F-15) is about the design's claim and is not a slice-plan review.

I made no repairs and no edits.

## 11 · Unverified items
- That the working-tree register and DEVELOPMENT-STATUS equal HEAD `9ed057309` (no shell).
- Every hash, all `source-declared`.
- D-394 (P1 merged), D-148 and D-288: cited by the subject, not read in full.
- MEM-07 decision 5 and T7, and the person-record design: excluded.
- The PBDIGIT-389 and -440 backlog texts were only listed or partly read.
- The 2026-11-27 dependency audit (the source of the "not sending or posting" reason): not read.
- How `ExecuteAttestedImportHandler`'s `checks->dates` treats calendar refusals.
- How the reviewer was started (self-reported), and whether the skill session is the Principal's own terminal.

## 12 · Decision referrals (all to the Principal)
- **P-1 (open, from D-579 F-5):** whether a subagent run counts as PD-Reviewer. It decides whether this report can be relied on.
- **P-2 (F-3):** D-595 says "D-356 unchanged", including "D-336's restriction delivered with [the calendar] … before S3-1e". D-425 and D-426 deferred P3b. Does S3-1e wait for P3b-2, or does the D-425 (2) and D-426 (3) deferral govern?
- **P-3 (F-4):** the CAL-2 rule. The application-admission decision date is the organisation's today with no override by the caller, changing Z1's "UI default" premise.
- **P-4 (F-2):** is D-377's "defined and authorised before production" a production gate for the time zone? Which production gates (D-288, D-371, D-378, D-454) does DEP-C1 carry?
- **P-5 (F-1, F-8):** once revised, Q-CAL-3 and the ownership of the CAL-1 adapter (D-239).

## 13 · Verdict
**REVISE AND RESUBMIT.**
- F-1 sinks the stated basis for the recommendation on Q-CAL-3, which the design itself calls essential before the slice plan.
- F-2 and F-4 change what the Principal is asked.
- F-3 leaves a register tension unaddressed.
- The design's Canonical Discovery and reuse are sound, its clock premise holds, and DEP-C1's factual core is accurate. The revision is needed in the questions and claims, not in the model.

## 14 · Completion declaration
- **Read:** the files listed in §4 (working tree), plus the activation act, the registry, the independence procedure and the role document §8.
- **Run:** nothing.
- **Written, edited or deleted:** nothing. No side effects.
- This report is delivered once, to the invoking session, unfiltered by me.
- I stop here.