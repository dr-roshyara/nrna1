# Independent review: MEM-12 standing read tactical plan, CANDIDATE Rev 2

**Subject:** `docs/plans/20261203-1320-mem12-membership-standing-read-tactical-plan.md`, Rev 2 (commit `f10d20624`, unchanged in the working tree at HEAD `1403dfe68`)
**Reviewer:** fresh, independent, read-only session. I wrote nothing under review. I recommend; the Principal decides.
**Date:** 2026-12-03

## 1 Verdict: ACCEPT WITH CONDITIONS

Rev 2 answers every finding of the Rev 1 review in substance:
- It withdraws the C1 completeness route.
- It states INV-K as a proposal. No option is selected, and option (b) is framed as a Change Request under D-25.
- It reuses CR-01 §2 and §7 and cites the existing tests instead of repeating them.
- It makes PBDIGIT-398 the canonical guard proposal and records the least-privilege scope without editing PBDIGIT-398 or implementing anything.
- M-1 waits for S-5. M-2 and M-3 are deferred. A-9 needs no screen.
- It adds a Scope section.

Almost every line citation and code claim I checked is correct (§5.8).

Two MAJOR findings remain. Neither is a BLOCKER, and both can be fixed as text or as a Principal confirmation:
- **M2R-1:** §1.2 attributes decisions on PQ-1, PQ-4, PQ-5, PQ-6 and PQ-7 to the Principal. The instruction I was given does not contain them, and §14 then treats them as closed.
- **M2R-2:** B0's recorded limitation that T-7 covered only non-routed calls is not carried into §4.3, yet T-7 is cited as A-9 read-only evidence (§10 criterion 4). This is the same class of overstatement as M12R-4.

The MINOR findings are about test proportionality and the completeness of INV-K's proof obligation:
- M1-T5 and M1-T7 restate GREEN assertions that B0 T-4 and T-5 already make.
- The Unit option for M1-T6 duplicates an existing test.
- M1-T1's planted fault is not exercised by unknown keys.
- INV-K's obligation covers how the invariant is established, not how it is preserved.

## 2 Baseline and documents read

Branch `election-flow-updated`, HEAD `1403dfe68` (the subject is as committed in `f10d20624`).

I read these myself:
- **The plan:** Rev 2 in full.
- **The Rev 1 review** (`0a314a15f`): in full.
- **The register:** rows D-73 :658, D-103 :843, D-161 :1076, D-210 :1433, D-310 :2010, D-312 :2030, D-367 :2314, D-390 :2410, D-442 :2746, D-451 :2800, D-454 :2818, and D-489 :3028 with its item (5); D-446 by grep only.
- **CR-01:** headings, :24, :29. **CR-02:** :37.
- **M-TDD-01:** :60, :76–77, :170, and its section headings.
- **The C1/C2 specification:** :100, :117–138, :178–179.
- **The B0 plan:** :157, :173–175, and its section headings.
- **Guide 46:** :50–85.
- **PBDIGIT-398:** in full. **PBDIGIT-433:** :64. **The master plan:** :30–40, :59–80.
- **The S-5 Step 5 plan:** :160–167, :204–224, :380–390.
- **The session log** `.claude/sessions/2026-12-03.md`: :139–190.
- **Code:**
  - Membership: `CoverageKnownAt.php`, `CoverageKnownAtAnswer.php`, `MemberRepositoryPort.php`, `OrganisationCalendar.php`, `RoutedMemberRepository.php` :1–60, `RegistryRoutedLedgerSource.php`, `MembershipServiceProvider.php` :100–140, and the `->create(` and `org_memberships` call sites across `app/` and `database/`.
  - `PersonRecord.php` :25–45, :93–155.
  - `OrganisationCalendarQuery.php` (grep).
  - `NewsletterService.php` :139–170.
- **Tests:**
  - `CoverageKnownAtTest.php` :30–245;
  - `PostgresCoverageKnownAtTest.php` :88–145;
  - `AttestedMembershipStandingThroughC2Test.php` :25–41;
  - `MembershipThroughRoutingTest.php` :630–700;
  - `MembershipSourceScan.php` :50–94;
  - the test lists of the three scanner consumers.

I re-ran the print-only classifier twice (§5.7).

## 3 §16 row by row

| Id | Rev 2's status | My assessment | Evidence |
|---|---|---|---|
| M12R-1 | closed in the plan; INV-K open | **ADDRESSED**, with a residual (M2R-5) | C1 route withdrawn :168. INV-K stated :169–170. Owner "proposed" :171. Per-path obligation :172–175. "No option is selected" :176. (b) framed as a CR :178. The obligation covers how INV-K is established, not how it is preserved. |
| M12R-2 | closed | **ADDRESSED** | CR-01 §2 cited :91–96 (matches CR-01 :24). The retroactive tests are cited, not repeated :97–99 (verified). M1-T2 dropped :205. PQ-4 recast as a confirmation :40. |
| M12R-3 | closed in the plan | **ADDRESSED** | DD-M3 withdrawn :183. The least-privilege scope is recorded :185–187. No edit to the backlog item and no implementation :185, :188. The reconciliation goes one way only (M2R-8). |
| M12R-4 | condition, met at M-1 | **PARTLY** | B0's T-4/T-5/T-3 limits are carried :104–109, and criterion 3 requires planted faults :219. But guide 46's **T-7 routed read-only limitation** is not carried, and T-7 is cited for read-only :220 (M2R-2). M1-T5 and M1-T7 duplicate existing GREEN assertions (M2R-3). |
| M12R-5 | closed | **ADDRESSED** | M-1 precondition "S-5 completed" :237, :241. "Steps 5–9" matches PBDIGIT-433 :64 and CONTEXT-publicdigit :123. The D-451 exception is not reused :241. |
| M12R-6 | condition | **ADDRESSED** | M1-T4 :199 targets `CoverageKnownAtAnswer::items()` throwing (:34–41 of that file). grep confirms no test asserts it. The fault is plantable in a Unit test. |
| M12R-7 | closed | **ADDRESSED** | M1-T3 dropped :205. |
| M12R-8 | closed in the plan | **PARTLY** | The fault is placed in `CoverageKnownAt::item` and the test uses keys, not members :203. But with mostly unknown keys, `item` is never called for the second page (`CoverageKnownAt.php`:57–58) (M2R-4). |
| M12R-9 | closed | **ADDRESSED** | §3 :69, §11 :238–239. |
| M12R-10 | closed in the plan | **ADDRESSED** | §8 :188. The analysis is correct about the file-level exemption. The shared-consumer risk is overstated, and the matching is described imprecisely (M2R-7). |
| M12R-11 | closed | **ADDRESSED** | §7.2 :162. Organisation's `OrganisationCalendarQuery::today()` exists (PL-13 P2). D-454 accepts S-6e. |
| M12R-12 | closed in the plan; record follow-up open | **ADDRESSED** | §10 :214. Q2 :261 raises the MP:35 attribution. §1.2 adds a sentence the Principal did not state (M2R-9). |
| M12R-13 | closed | **ADDRESSED** | The S-5 line citations are removed. S-3 :254 names the files instead. |
| M12R-14 | closed in the plan | **ADDRESSED** | §5 :140–143. `NewsletterService.php`:139–169 is verified. D-310 and D-312 are the freeze rows. |
| M12R-15 | closed | **ADDRESSED** | §3 :56–76. |
| M12R-16 | closed | **ADDRESSED** | T-4/T-5 locations :87 (verified :642, :672). The EKS gaps are listed :301–307. One guide name :237. D-489 (5) in the header :6 matches register :3028 (5) almost word for word. |
| M12R-17 | closed (S-7) | **ADDRESSED** | §7.2 :163. `CoverageKnownAt.php`:27 is quoted correctly. D-367 forbids a shared-τ API. |

The stated statuses are justified except for M12R-4 and M12R-8: their residuals are real, but the plan presents them as conditions or as closed.

## 4 Principal-decision fidelity

| Quoted decision | §1.2 | Body follows it? |
|---|---|---|
| M12R-1 | Matches :28 | Yes. :168–181; option (c) only "not recommended", no selection. |
| M12R-2 | Matches :29 | Yes. |
| M12R-3 (PBDIGIT-398 canonical; adapter-path-only exception; C/D prohibited; document and reconcile; no implementation) | Matches :30 | Yes. :183–188. "Reconcile" is done only on the plan side (M2R-8). |
| M12R-4 | Matches :31 | In part (M2R-2, M2R-3). |
| M12R-5 | Matches :32 | Yes. |
| M12R-9 | Matches :33 | Yes. |
| M12R-12 | :34 adds "Screens are a separate minimum-journey deliverable" | Yes, apart from that addition (M2R-9). |
| M12R-14 | Matches :35 | Yes. |
| M12R-17 | Matches :36 | Yes. |
| PQ-3 deferred to K-4; PQ-8 shared with S-7 re-proving | :39, :44 | Yes. :151, :213–230. |
| Further directions (M1-T4, M1-T2/T3, M1-T1, S-6e, Scope section) | :45. The Scope section and the M1-T1 τ-fault location are not repeated there but are carried in the body (:56, :203). | Yes. |
| **PQ-1, PQ-4, PQ-5, PQ-6, PQ-7** | :37, :40–43 recorded as the Principal's decisions | **Not in the instruction quoted to me, and not in the session log (:178–190).** §14 :264 then states "Everything else in §1.2 is decided" (**M2R-1**). PQ-2 at :38 is consistent with M12R-1. |

**INV-K's owner is not presented as decided.** It is "proposed, for the Principal" (:171) and stays open as Q1 (:260). **No option is selected** anywhere: :176, :180, :228 and S-5 :256 all agree.

## 5 Findings by question

### Q3: INV-K
- **The statement is correct for option (a).** INV-K (:170) is exactly the condition under which keys taken from person records carrying R are complete: C2 answers only for the keys it is given (`CoverageKnownAt.php`:52–60).
- **The inventory of holder-creating paths is complete for today.**
  - In `app/` the only callers of `MemberRepositoryPort::create` are `AdmitMemberHandler.php`:74 and `RecordAttestedMembershipHandler.php`:79.
  - `Push/ApplyPushedPart.php` only calls `findByHolder` and `load`; it does not create a holder.
  - No migration or seeder inserts into `org_memberships`; the only `INSERT INTO org_memberships` is `PostgresMemberRepository.php`:121.
  - Corrections, voids and S2 lifecycle handlers append to an existing Member; they do not create one.
  - `AdmitMemberHandler` has **no caller anywhere** in `app/` or `routes/`, not merely "outside Membership" as :126 says (M2R-11).
- **The S-5 argument is accurate.** Step 5 plan :161–164: a `RecordPerson`, b `IssuePersonReference(E)` when R is null, then c0/c send the intent. R is set once and never replaced (`PersonRecord.php`:95–106, D-446 Q-S3-4).
- **Gap (M2R-5): the obligation covers only creation.** INV-K must also be **preserved** after the holder exists. Any later Organisation act that removed a person record, merged two records, or detached R would break it.
  - Today, R is set once, and I found no delete or merge function on Organisation person records.
  - I found no accepted record that rules out a future erasure or merge path, and person data is subject to erasure law.
  - The owner question (Q1) should cover preservation as well.
- **Option (b) is framed correctly** (:178): a Change Request to the ratified C2 under D-25/D-73, "not made silently". S-5 :256 makes it a stop condition.

### Q4: tests
- **M1-T4 is a genuine gap.** No test asserts the throw: I grepped every `items()` use in `tests/`. The fault (`items()` returns `[]`) is plantable in `CoverageKnownAtAnswer.php`:36–38.
- **M1-T5 and M1-T7 duplicate existing GREEN assertions (M2R-3).**
  - B0 T-4 already asserts own term, foreign holder empty, per routed organisation (`MembershipThroughRoutingTest.php`:648–656).
  - B0 T-5 already asserts the `QueryException` (:690–697).
  - What guide 46 :73–75 records as missing is **only the planted-fault demonstration**.
  - Both faults are plantable against the existing tests unchanged:
    - "bound to one fixed connection" in `RoutedMemberRepository::on` (:33–36);
    - "exception swallowed into a refusal" in `RegistryRoutedLedgerSource::isLedger` (:23–26).
  - M1-T5's same-R, different-terms variant is a modest strengthening. The plan should say that this is its only addition.
  - The plan does not name the files the faults are planted in.
- **M1-T6.** At the Unit level it duplicates `CoverageKnownAtTest.php`:180–188: `$ledger` defaults to `true` (:41), and the test asserts `CrossOrganisation` with no port calls. Removing the organisation check there already yields a completed answer, so the test would fail. The genuinely unproven case is the **routed** production path (guide 46 :72). "PG or Unit" (:201) should read "PG, routed".
- **M1-T1 (M2R-4).** An unknown key never reaches `item` (`CoverageKnownAt.php`:57–58). A "τ ignored for the second page" fault in the static, per-key `item` therefore needs a known holder with a fact recorded after τ on that page, and some page-awareness in the fault itself. B0 F-T1 already demonstrated that a τ-ignoring `item` is caught (guide 46 :57). Specify the fixture, or drop the test (Q3).
- **Not carried (M2R-2).** Guide 46 (deviation F-2, around :77–84): "read-only behaviour of the **routed** C2 path with the production bindings … not verified". §4.3 omits this row, and criterion 4 (:220) cites T-7 for read-only.
- **Criterion 3 (:219) is objective:** named tests, each with a planted fault that must make it fail, plus S-6 :257. Criterion 4 needs M2R-2's correction to be equally objective.

### Q5: guard scope (§8)
- **The scope is faithful to the least-privilege decision:**
  - the adapter path only;
  - C2's published types and `CoverageKnownAt` only;
  - `org_membership_*` and other `Organisational` types still fail;
  - C/D forbidden from every Membership type, from `App\Models\Member`, and from the `members` and `org_membership_*` tables.
- PBDIGIT-398 :20 still says `app/Contexts/Organisation/**`. The plan says so and leaves the backlog item unedited (:185), as instructed (M2R-8).
- **Scanner analysis.** The allowlist is file-level (`in_array` :65), so a per-symbol allowance is indeed needed. Two precision points (M2R-7):
  - Matching is a literal **substring** test (`str_contains` :70), not a prefix test.
  - The other two consumers call `sources()` and `creationViolations()`, not `violations()` (`GovernanceReconstitutionGuardTest.php`:27, :74; `MembershipDecisionCreationTest.php`:40, :141). A per-symbol allowance in `violations()` would reach only `MembershipLedgerIsolationTest`. R-3 (:269) overstates the shared risk unless `sources()` changes.

### Q6: scope and sequencing
- The plan stays within D-489 (5) item by item (:6, :47–54). M-1 waits for S-5 (:237, :241). M-2 and M-3 are deferred. There is no screen. Nothing is implemented (status :5; §18 :327).
- S-3 (:254) keeps S-5 files untouched, as D-489 (5) requires.

### Q7: EP-01, risk tier, EKS
- **EP-01 content:** objective, background, scope, risk tier, design decisions (§7, §8), checklist and progress (§18), risks, open questions, next actions and traceability are all present.
  - Operating Loop Phases 5 and 6 are still not explicit. The Rev 1 review (:174) called this optional (OBSERVATION).
- **Risk tier.** I re-ran the classifier:
  - on §12's four paths: **R0**, as the plan states.
  - on the files the planted faults would touch temporarily: **R2** for `CoverageKnownAt.php` and `CoverageKnownAtAnswer.php`, **R1** for `RoutedMemberRepository.php` and `RegistryRoutedLedgerSource.php`.
  - These edits are never committed (B0's practice), but the plan does not name them. S-1 (:252) could also be read as forbidding them (M2R-6).
- **EKS.**
  - The briefing line is on its own line (:296) in the required form.
  - Two Rev 2 ids are disclosed (`925ceb6e…`, `4ee8c47d…`), plus Rev 1's.
  - The relied-on items (:299) all appear among the 16 supplied (:315).
  - The six gaps are listed (G-3 is absent from the numbering as printed).
  - "No hook reminders" is stated.
  - I **cannot verify** that the record is unedited, or the briefing ids: no ledger in the repository contains either id.

### Q8: factual claims
Verified correct:
- `CoverageKnownAt.php`: :27, :31, :57–58, :68–77, :80, :83–100.
- `CoverageKnownAtAnswer.php`: :34–40.
- `MemberRepositoryPort.php`: :28–30 (no τ).
- `PersonRecord.php`: :36, :148.
- `MembershipSourceScan.php`: :65–70.
- CR-01 :24, :29; CR-02 :37; M-TDD-01 :60, :76–77, §7 step 5 (:170); the specification :100.
- B0 plan :157, :173–175.
- The test docblock :32; `MembershipThroughRoutingTest.php` :642, :672; `CoverageKnownAtTest.php`:117–133; `PostgresCoverageKnownAtTest.php`:90–106, :113–144 (suspension absent at τ = 200 and present at τ = 1 000, confirmed at :136–137).
- `NewsletterService.php`:139–169.
- MP:35.
- D-442 Q-N1 order; D-451 (1) "applies only to PBDIGIT-429"; D-390 "own dates (PL-13 calendar)".

Imprecisions, none of them material:
- `OrganisationCalendar.php`:16–26: the interface ends at :25.
- :126 understates the AdmitMemberHandler fact (M2R-11).
- "literal prefix matching" (:128, :188) should be "literal substring matching".

Not verified: the register section number "§11.286" (:6).

### Q9: Principal questions (§14)
- Q1 to Q3 are well posed.
- Missing:
  - (a) confirmation of the PQ-1/4/5/6/7 attribution (M2R-1);
  - (b) whether A-9 criterion 4 requires routed read-only evidence in M-1 (M2R-2);
  - (c) whether to place a pointer in PBDIGIT-398 now (M2R-8);
  - (d) Q1 should cover INV-K's preservation as well as its establishment (M2R-5).

## 6 Findings register

| Id | Severity | Location | Evidence | Correction or decision required | Category |
|---|---|---|---|---|---|
| M2R-1 | MAJOR | §1.2 :37, :40–43; §14 :264 | The Principal's instruction as quoted to me covers the M12R items, the test directions, S-6e, the Scope section, PQ-3 and PQ-8. It does not cover PQ-1, PQ-4, PQ-5, PQ-6 or PQ-7. The session log :178–190 records none of them. | The Principal confirms whether he decided them. If not, move them to §14 as open questions (citing the Rev 1 review's recommendations, :193–202) or label them "recommended, not decided", and correct :264. | Principal-decision fidelity |
| M2R-2 | MAJOR | §4.3 :102–111; §10 criterion 4 :220 | Guide 46 deviation F-2: T-7 verified read-only only around **non-routed** calls; the routed C2 path with the production bindings is "not verified". | Add the row to §4.3. Either narrow criterion 4 to what T-7 proves, or add a routed before/after count with a planted fault to M-1. The Principal decides which. | plan defect (evidence overstated) |
| M2R-3 | MINOR | §9 :200–202 | T-4 already asserts per-database isolation (:648–656) and T-5 the raise (:690–697). Only the planted-fault runs are missing (guide 46 :73–75). The Unit option of M1-T6 duplicates `CoverageKnownAtTest.php`:180–188. | Prefer planting the faults against the existing T-4 and T-5 unchanged, or state what each new test adds (for M1-T5, the same-R variant). Make M1-T6 routed only. Name the fault files: `RoutedMemberRepository::on` :33–36; `RegistryRoutedLedgerSource::isLedger` :23–26; `CoverageKnownAt::answer` :68–71. | plan defect (duplication) |
| M2R-4 | MINOR | §9 :203 | Unknown keys never reach `item` (`CoverageKnownAt.php`:57–58). `item` is static and per key. F-T1 already showed that ignoring τ is caught. | Specify a known holder with a fact recorded after τ on the second page and a page-aware fault, or drop M1-T1 (Q3). | implementation concern |
| M2R-5 | MINOR | §7.3 :169–176; §14 Q1 | The obligation covers establishment only. R is set once (`PersonRecord.php`:95–106), but no record rules out a later erasure or merge of a holder's person record. | Add a preservation obligation (no Organisation act may remove or detach a holder's R) and include it in Q1's owner. State the inventory method (callers of `MemberRepositoryPort::create`) so that K-4 can repeat it. | plan defect / Principal question |
| M2R-6 | OBSERVATION | §12 :243–249; S-1 :252 | The fault files are R2 (`CoverageKnownAt.php`, `CoverageKnownAtAnswer.php`) and R1 (two Infrastructure files) by the classifier. | List the fault files, say that the faults are never committed and are restored by `git checkout` with the SHA check (:208), and make clear that S-1 does not cover planted faults. | plan precision |
| M2R-7 | OBSERVATION | §4.5 :128; §8 :188; R-3 :269 | `str_contains` :70 is a substring test. The other consumers use `sources()` and `creationViolations()`, not `violations()`. | Correct the wording and narrow R-3. | plan precision |
| M2R-8 | OBSERVATION | §8 :185 | PBDIGIT-398 :20 still says `app/Contexts/Organisation/**`. | The Principal may authorise a pointer annotation in PBDIGIT-398 now. Otherwise the decision is visible only from the plan. | records consistency |
| M2R-9 | OBSERVATION | §1.2 :34; §10 :214 | "Screens are a separate minimum-journey deliverable (PBDIGIT-431)" is not in the Principal's quoted decision. | Label it as the plan's note, not as part of the decision. | fidelity (wording) |
| M2R-10 | OBSERVATION | §17 | Neither briefing id appears in any repository ledger. Operating Loop Phases 5 and 6 are not explicit. | None required. Optionally add Phases 5 and 6. | process |
| M2R-11 | OBSERVATION | §4.5 :126 | `AdmitMemberHandler` has no caller anywhere in `app/` or `routes/`. | State the stronger fact. | plan precision |

## 7 Recommendations for the Principal

1. **Accept Rev 2 with conditions.** Session A corrects M2R-1 to M2R-5 as text in a Rev 2.1. A focused check, not a full review, should be enough.
2. **Confirm or withdraw the PQ-1, PQ-4, PQ-5, PQ-6 and PQ-7 attributions in §1.2 (M2R-1).** The substance of each matches the Rev 1 review's recommendations, so a confirmation would be straightforward if intended.
3. **Decide A-9 criterion 4 (M2R-2):** either accept non-routed read-only evidence, or add a routed before/after count with a planted fault to M-1.
4. **Direct that M-1 prefer planted-fault runs against B0's existing T-4 and T-5** over new near-duplicate tests (M2R-3). Keep M1-T4 and a routed M1-T6. Decide Q3 on M1-T1 in light of M2R-4; dropping it is reasonable.
5. **In Q1, decide INV-K's owner for both establishment and preservation (M2R-5).**
6. **Optionally authorise a one-line pointer in PBDIGIT-398** to the least-privilege decision (M2R-8).

## 8 Limitations

- I ran no test, so I do not know whether the cited tests pass on the current tree. Whether each planted fault would actually make its test fail is reasoned from the code, not demonstrated.
- I can verify §1.2 only against the instruction text as quoted to me. The Principal may have decided more than that text shows (M2R-1 is conditional on this).
- I did not re-run the EKS briefing, and could not check that the contribution record is unedited.
- "No erasure or merge path for person records" rests on grep of `app/Contexts/Organisation` for delete, remove, erase, forget and merge functions. Other code could exist under names I did not search.
- I read the S-5 parent plan and the PBDIGIT-402 admission journey only by grep or not at all. I did not read the full register beyond the rows listed.
- Other sessions commit concurrently. Line numbers are as of HEAD `1403dfe68`.

## 9 Confirmation

I created, edited, moved and deleted no file, and made no git write. I ran no test, migration, composer or writing script, and did not read `.env` or any secret. Commands run: file reads, grep, find, ls, sed, `git log`, `git show`, and the print-only `npm run --silent engineering-path:classify` (twice).
