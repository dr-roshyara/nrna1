# Focused review: MEM-12 standing read tactical plan, CANDIDATE Rev 2.1

**Subject:** `docs/plans/20261203-1320-mem12-membership-standing-read-tactical-plan.md`, Rev 2.1 (commit `1f088a8d1`; compared with Rev 2 `f10d20624`). PBDIGIT-398 pointer commit `0282ffc83`.
**Reviewer:** a fresh, independent, read-only session. I wrote nothing under review. I recommend; the Principal decides.
**Date:** 2026-12-03. HEAD at review time: `c78315a61`. The plan file has not changed since `1f088a8d1`.

## 1 Verdict: ACCEPT WITH CONDITIONS

Rev 2.1 answers all eleven Rev 2 findings in substance and stays faithful to D-490 (2):
- PQ-1 … PQ-8 are now recorded decisions in D-490, which settles M2R-1.
- INV-K is owned by Organisation for establishment and preservation. Both obligations are stated, and nothing is presented as proven.
- No C2 option is selected and no CR is introduced.
- M1-T1 is dropped, B0 T-4 and T-5 are reused with planted faults, M1-T6 is routed only, and M1-T4 is kept.
- The fault files are listed, and the faults are temporary with SHA-256 evidence.
- The scanner wording is corrected.
- The PBDIGIT-398 change is one accurate pointer and nothing else.

Two of the new test specifications are not yet objectively verifiable, and both concern the items D-490 added:
- **M21R-1 (MAJOR).** M1-T8 calls C2 "read-only", but the routed C2 path writes `org_membership_ledger_clocks.closed_through` by design (CR-01 A3). B0 T-7 itself asserts "only the boundary moves". The plan also omits the binding that performs that write (`RoutedLedgerBoundary`), and R-6 asks the digest to cover "every table a C2 read could touch", which would make the test fail on correct code. There is also a latent conflict: once the closer is switched to `ScheduledResignationExecutor`, C2 reads will append facts by design.
- **M21R-2 (MAJOR).** The planted fault for B0 T-4 (`RoutedMemberRepository::on` bound to one fixed connection) also redirects the test's own writes. B's attested row would then hit A's `organisation_identity` foreign key, so the test would fail during setup rather than at the isolation assertions. That is the same "failed for the wrong reason" pattern as B0's F-T4, and stop condition S-6 would not catch it.

Both are text corrections, either in a Rev 2.2 or as binding instructions in M-1's story. Neither changes the plan's direction. I reasoned both from the code; I did not run anything.

## 2 Baseline and documents read
- **The plan:** Rev 2.1 in full (371 lines), and `git diff f10d20624 1f088a8d1` (stat only: +76/−39).
- **The Rev 2 review:** `docs/publicdigit/architecture/reviews/2026-12-03-mem12-standing-read-plan-rev2-independent-review.md`, in full.
- **The register:** rows D-490 (:3034, in full), D-489 (:3028, in full) and D-442 (Q-N1 … Q-N4 by grep).
- **Rev 1 of the plan** (`30d287712`): PQ-1 … PQ-8 rows :199–206, for the meaning of the PQ options.
- **`git show 0282ffc83`.**
- **Code:**
  - `CoverageKnownAt.php` (in full); `CoverageKnownAtAnswer.php` :25–42;
  - `RoutedMemberRepository.php`, `RegistryRoutedLedgerSource.php`, `RoutedLedgerBoundary.php`, `LedgerClockCloserBoundary.php` and `RoutedWorkingOrganisation.php`, all in full;
  - `LedgerClockCloser.php` :1–92; `ScheduledResignationExecutor.php` (grep);
  - `MembershipServiceProvider.php` :105–152; `PostgresMemberRepository.php` (grep :67–130, :380);
  - `PersonRecord.php` :93–108; `MembershipSourceScan.php` :60–72; `config/organisation_routing.php` :21–26.
- **Migrations:**
  - the per-organisation set `app/Contexts/Membership/Infrastructure/Database/OrganisationMigrations/*` (table, foreign-key and trigger grep);
  - `database/migrations/organisation/2026_11_14_300400_create_outbox_events.php` :13–36;
  - the central `database/migrations/*org_membership*` (grep).
- **Tests:**
  - `MembershipThroughRoutingTest.php` :73, :100–160, :600–698;
  - `AttestedMembershipStandingThroughC2Test.php` :150–175;
  - `CoverageKnownAtTest.php` :36–46, :178–190;
  - `MembershipPostgresTestCase.php` (grep).
- **Guide 46:** :45–95.
- **Classifier:** I re-ran the print-only classifier twice (§5.6).

## 3 §21 row by row

| Id | Rev 2.1 status | My assessment | Evidence |
|---|---|---|---|
| M2R-1 | closed | **ADDRESSED** | D-490 (2) records PQ-1 … PQ-8 by name. §1.2 :40–46 matches it: PQ-4 is a confirmation, PQ-5 is option (c) (Rev 1 :203: "A-6/S-2b stay with D-442 Q-N3"), PQ-7 means PBDIGIT-429 is not reopened. §14 :279 is now consistent. Minor scope point on PQ-6 (M21R-8). |
| M2R-2 | condition, met at M-1 | **PARTLY** | The routed limit is carried at :113 (it matches guide 46 :77–84). M1-T8 is added at :209 and criterion 4 at :237. But M1-T8's property, bindings and table set are not yet objective (M21R-1, M21R-3). |
| M2R-3 | condition, met at M-1 | **PARTLY** | T-4 and T-5 are reused unchanged :206–207, with no duplicates :211. M1-T6 is routed only :208, and the fault files are named. **The T-5 fault is correct.** The T-4 fault location fails for the wrong reason (M21R-2). M1-T6's arrangement is internally inconsistent (M21R-4). |
| M2R-4 | closed | **ADDRESSED** | M1-T1 dropped :213. |
| M2R-5 | closed in the plan; proofs open | **ADDRESSED**, with a residual | Owner :175. Establishment obligation and inventory method :176–179. Preservation obligation :180 (D-490's words, plus "or the person record carrying it"). "Neither obligation has been proven" :180. The inventory method is narrower than it should be, and preservation has no repeatable method (M21R-6). |
| M2R-6 | closed | **ADDRESSED** | Fault files listed :205–209. Temporary, `git checkout`, SHA-256 before and after, never committed :218–223. S-1 clarified :223. Classifier confirmed (§5.6). |
| M2R-7 | closed | **ADDRESSED** | `in_array` :65 and `str_contains` :70 verified. :132, :193 and R-3 :284 are corrected. |
| M2R-8 | closed | **ADDRESSED** | §7 below. |
| M2R-9 | closed | **ADDRESSED** | :37 labels the screens sentence "Plan's note, not part of the decision". |
| M2R-10 | closed (no action) | **ADDRESSED** | Nothing required. |
| M2R-11 | closed | **ADDRESSED** | :130. I grepped `app/` and `routes/`: `AdmitMemberHandler` appears only in its own file. |

**Are the statuses justified?** "Condition, met at M-1" is the right kind of status for M2R-2 and M2R-3. As written, though, those conditions could be "met" by a test that does not demonstrate the property, so the corrections in M21R-1 and M21R-2 should come first.

**§16 regression check.** No substantive regression. M12R-8 now reads "M1-T1 dropped by D-490" :300, and M12R-4 includes the Rev 2.1 faults :296. There are stale cross-references:
- M12R-1 :293 still says "owner proposal" and "§14 Q1". The owner is now decided (D-490), and Q1 is now the MP:35 attribution.
- M12R-12 :304 cites "§14 Q2", which no longer exists.
- The §16 column header still reads "Where in Rev 2".

These are recorded as M21R-7.

## 4 Fidelity to D-490 and the instruction

| Instruction item | Plan | Faithful? |
|---|---|---|
| Record PQ-1/4/5/6/7 accurately without reopening them | §1.2 :40–46, with the provenance note :40 | Yes (PQ-6 scope, M21R-8) |
| Organisation owns INV-K for establishment and preservation; "no later Organisation action may silently remove, erase, merge or detach a holder's R" | :175, :180 | Yes, nearly verbatim. Adding "or the person record carrying it" is a faithful reading, because removing the record removes R. |
| Proof obligation for every holder-creating and preservation path | :176–180 | Yes. The method could be stronger (M21R-6). |
| INV-K not claimed proven; no C2 option selected; no CR | :180–185; (b) "is not made silently" :183 | Yes. One soft phrase, "INV-K holds by construction once S-5 Step 5 is implemented and accepted" (:177), is conditional but rests on the plan's own reasoning (M21R-6). |
| Routed planted-fault read-only check in M-1, with bindings, before/after count or digest, fault, and SHA restoration | M1-T8 :209; :218–223 | In structure, yes. In precision, no (M21R-1, M21R-3). |
| Keep M1-T4; reuse T-4/T-5 with faults; M1-T6 routed only; drop M1-T1; list fault files; faults never committed | :205–223 | Yes. The T-4 fault location is defective (M21R-2). |
| Substring matching; least-privilege scope; one pointer in PBDIGIT-398, no guard | :132, :189–194; `0282ffc83` | Yes |
| M-1 after S-5; M-2/M-3 deferred; A-9 no screen; S-6e date; CR-01 asOf/τ unchanged; PBDIGIT-429 not reopened | :254–258, :231, :166, §4.2, :9 | Yes |

**Added beyond D-490.** I found nothing substantive. Two small attributions go a little further than D-490 states:
- "the listing to K-4 (PQ-6)" at :191 and :256 (M21R-8);
- "S-5 … Steps 5–9 accepted" at :254, which comes from PBDIGIT-433 and is not restated in D-490 but is consistent with it.

## 5 Findings by question

### Q3: M1-T8
1. **The bindings are incomplete.** C2's routed bindings are four (`MembershipServiceProvider.php` :115–122):
   - `RoutedWorkingOrganisation`;
   - `RegistryRoutedLedgerSource`;
   - **`RoutedLedgerBoundary`**;
   - `RoutedMemberRepository`.

   The plan names two (:209). It omits `RoutedLedgerBoundary`, which is the one binding that writes on the C2 path.
2. **The property as worded is false by design.** `CoverageKnownAt::answer` calls `closeOrRead` (:75). On the routed path, `LedgerClockCloser::closeOrRead` ensures the clock row (:49) and runs `UPDATE org_membership_ledger_clocks SET closed_through …` (:75–78). B0 T-7 deliberately counted only facts and C1 outbox rows, with the message "C2 is read-only: **only the boundary moves**" (`AttestedMembershipStandingThroughC2Test.php` :172).

   The plan's table set (:209, "fact and member tables and the … outbox") happens to exclude the clock table, but R-6 (:287) asks for "every table a C2 read could touch". Read literally, that includes the clock table, and the test would then fail on correct code. The property must be stated as: no fact, membership, command or C1 event changes, and the only permitted change is the advance of `closed_through`, which should be asserted as such.
3. **There is a latent design conflict.** The closer uses `NoDueScheduledResignations` today (`LedgerClockCloser.php` :40; provider comment :126–129: "switch the closer to ScheduledResignationExecutor … in one authorised change"). Once switched, `executeDue` appends facts during a C2 call (`ScheduledResignationExecutor.php` :41, :64). From that point A-9 criterion 4 and M1-T8 conflict with the designed behaviour. The plan should record that M1-T8's property holds only under `NoDueScheduledResignations`, and that the switch must revisit criterion 4 (M21R-1).
4. **The tables to digest.** The routed databases are built from the per-organisation migration set (`config/organisation_routing.php` :21–26), not from the central `database/migrations/*org_membership*`. In that set:
   - **Membership tables:** `org_memberships`, `org_membership_facts`, `org_membership_commands`, `org_membership_ledger_clocks` (written by design), `org_membership_scheduled_resignations`, `org_membership_declaration_commands`, `org_membership_push_receipts`, `org_membership_push_groups`, `org_membership_push_receipt_facts` and `org_membership_held_parts`.
   - **The outbox:** `outbox_events`, from `database/migrations/organisation/2026_11_14_300400_create_outbox_events.php`.

   The plan covers the first three (implicitly) and the outbox. The six side tables are not plausibly written by C2, and five of them carry UPDATE/DELETE triggers. Naming them all now, instead of "fixed at RED" (R-6), would make the test objective at no real cost (M21R-3).
5. **Where the digest is read is not stated.** The facts and events live in each organisation's own database. Read through the default connection, the digest would be empty or come from the wrong database, and the test would pass vacuously. The plan should say:
   - read on each organisation's routed connection (for example the `$context->connection` that `routedTo` passes in, `MembershipThroughRoutingTest.php` :147);
   - assert before the calls that each organisation has at least one fact and one C1 row (B0 T-7 asserted `[1, 1]`, :165) (M21R-3).
6. **The planted fault is sensible.** `org_membership_facts` has no append-only trigger in the per-organisation set: the trigger grep found triggers only on the scheduled-resignation, push and held-part tables. So an `UPDATE` inside `RoutedMemberRepository::findByHolder` is plantable, and `findByHolder` runs for unknown holders too (`CoverageKnownAt.php` :55). Requiring "the digest, not only the count, must change" is correct. The digest expression should include every column (for example `md5(string_agg(t::text, ',' ORDER BY <key>))`).
7. **Not covered.** The central registry (`platform_central`), which C2 reads through `isLedger`, is outside the digest. That is acceptable, but it should be stated.

### Q4: INV-K
- **The establishment and preservation obligations are correctly stated**, and nothing is claimed proven (:180–181).
- **I confirmed today's holder-creating inventory.** The only `->create(` callers on the member repository are `AdmitMemberHandler.php` :74 and `RecordAttestedMembershipHandler.php` :79. The only `INSERT INTO org_memberships` is `PostgresMemberRepository.php` :121.
- **R is set once.** `PersonRecord::attachPersonRef` refuses a different R (:95–101).
- **The method is not fully repeatable.**
  - It searches for the literal `INSERT INTO org_memberships` (:176). A query-builder insert (`table('org_memberships')->insert`) would be missed. The search should cover any write naming `org_memberships`, and `scripts/` as well.
  - Preservation has no inventory method at all. :180 relies on "the Rev 2 reviewer's grep". It should state the searches K-4 repeats, for example delete, erase, merge, detach and anonymise operations on person records and `person_ref`.
- **Scope note.** D-490 binds "Organisation action". An erasure performed by platform or operational tooling outside Organisation would not be covered by that wording. This is an observation, not a fidelity defect.
- **One soft phrase.** "INV-K holds by construction once S-5 Step 5 is implemented and accepted" (:177) is a forward claim from plan reasoning. Something like "is expected to hold by construction; evidenced only by a test or K-4's inventory" would match the evidence better (M21R-6).

### Q5: B0 T-4 and T-5 faults; M1-T6
- **T-5 is plantable and correctly located.** Wrapping `isRegistryRouted` in `isLedger` (:23–26) with a catch that returns `false` turns the renamed-registry case into `SOURCE_NOT_LEDGER`. The call then returns normally, `$this->fail(...)` at :692 is reached, and the `QueryException` catch (:693) does not intercept it. The test fails at the property itself.
- **The T-4 fault is defective (M21R-2).**
  - `on()` (:33–36) serves `create` and `append` as well as reads. T-4's own setup records B's attested row through the production binding (`recordAttested` :618–627 → `RoutedMemberRepository::create`). With the connection fixed to A's database, that insert would violate `org_memberships_organisation_identity_fk` (`…/OrganisationMigrations/2026_11_14_300100_create_org_membership_ledger.php` :33): A's database holds only A's identity row (`MembershipThroughRoutingTest.php` :107).
  - The test would therefore fail at setup (`QueryException`, or :626), never reaching :653–656.
  - Even without the foreign key, the fault would be masked, because `findByHolder` also filters on `organisation_id` (`PostgresMemberRepository.php` :108).
  - **Correction:** plant the fixed connection in the **read** method only (`findByHolder`, :43–46). B's facts then stay in B's database, and reading them from A's database for tenant B gives an empty item, so the test fails at `:653`. Also add to §9 and S-6 that **RED must occur at the named assertion**, not merely as "the test fails".
- **M1-T6 is internally inconsistent (M21R-4).** It requires "the routed production path" together with "the routed-source check passing" (:208). With the production bindings, asking for B while routed to A is also refused by `RegistryRoutedLedgerSource`, and `RoutedLedgerBoundary` and `RoutedMemberRepository` would throw `NotTheRoutedOrganisation` (docblock :22–23). So "routed-source check passing" needs a substituted source.
  - The property "with the second layer absent, the organisation check alone yields `CROSS_ORGANISATION`" is already demonstrated at Unit level (`CoverageKnownAtTest.php` :41 `$ledger = true`; :180–188 asserts `CrossOrganisation` with no port calls).
  - A routed M1-T6 adds only the real `RoutedWorkingOrganisation` feeding the check.
  - The plan should name which bindings are real and which is substituted, and state the expected RED failure. That RED will most likely be the boundary's or repository's exception rather than a different refusal.
- **The files listed for the faults are correct** for T-5 and M1-T6. For T-4 the file is right but the method is not (see above).
- **Harness (M21R-5).** `MembershipPostgresTestCase` has no routing support. The two-organisation routed fixture is private to `MembershipThroughRoutingTest` (setUp :85–116, `routedTo` :142–152). A new `StandingReadIsolationTest.php` would need to duplicate that fixture or extract a support file. Neither is in §12's path list, and R-5 (:286) names the wrong harness.

### Q6: scope, sequencing, EP-01, risk tier, §14
- **Scope and sequencing:** within D-489 (5) and D-490. M-1 waits for S-5 (:254, :258). M-2 and M-3 are deferred. There is no screen. Nothing is implemented.
- **EP-01 content:** complete, with the same optional observation about Operating Loop Phases 5 and 6 as before.
- **Risk tier.** I re-ran the classifier:
  - on §12's four paths: **R0**, as stated;
  - on the fault files: **R2** for `CoverageKnownAt.php` and `CoverageKnownAtAnswer.php`, **R1** for `RoutedMemberRepository.php` and `RegistryRoutedLedgerSource.php`, as :222 states.
  - If a routed-fixture support file is extracted (M21R-5), it needs classifying.
- **§14 (only MP:35 open):** correct as to decisions D-490 left open. Two items the Principal may wish to see:
  - the scheduled-resignation conflict with criterion 4 (M21R-1, point 3);
  - if the plan cannot make M1-T6 both production-bound and second-layer-passing, which variant he intends (M21R-4).

### Q7: the PBDIGIT-398 pointer
`git show 0282ffc83` adds exactly one quote line and one blank line, before the scope list.
- **Accurate:** it says "only the specific authorised Organisation adapter path (the one implementing `MembershipCoveragePort`, named when K-4 is planned) … not all of `app/Contexts/Organisation/**`", cites D-490 and plan §8, and states "nothing is implemented".
- The existing S4-entry text is untouched, and no guard or test file changed.
- The commit subject's "(no story applies beyond PBDIGIT-398)" is appropriate.

## 6 Findings register

| Id | Severity | Location | Evidence | Correction or decision required | Category |
|---|---|---|---|---|---|
| M21R-1 | MAJOR | §9 M1-T8 :209; §10 crit. 4 :237; R-6 :287 | The C2 routed path writes `org_membership_ledger_clocks` by design (`CoverageKnownAt.php` :75; `LedgerClockCloser.php` :49, :75–78). B0 T-7 accepted "only the boundary moves" (`AttestedMembershipStandingThroughC2Test.php` :172). The `RoutedLedgerBoundary` binding (provider :119–120) is omitted. A future closer switch makes C2 append facts (`ScheduledResignationExecutor.php` :64; provider :126–129). | Restate the property as "no fact, membership, command or C1 event changes; only `closed_through` advances", and assert the latter. Name all four bindings. Correct R-6. Record that the property holds only while the closer uses `NoDueScheduledResignations`, and that the switch must revisit criterion 4. | plan defect (property not objective) |
| M21R-2 | MAJOR | §9 B0 T-4 row :206; S-6 :274 | `on()` serves writes too. T-4's setup writes B's row through it, which violates `org_memberships_organisation_identity_fk` (…/300100 :33) in A's database. Even without the foreign key, the fault would be masked by `organisation_id` scoping (`PostgresMemberRepository.php` :108). | Plant the fixed connection in `RoutedMemberRepository::findByHolder` (:43–46) only. Require RED at `MembershipThroughRoutingTest.php` :653/:654. Extend S-6: a fault that fails the test outside the named assertion does not evidence the property. | plan defect (planted fault) |
| M21R-3 | MINOR | §9 M1-T8 :209; R-6 :287 | The digest connection is unspecified. The routed tables come from `config/organisation_routing.php` :21–26, not the central migrations. Without a non-vacuity check, a default-connection digest passes vacuously. | Name the tables now (§5 Q3 point 4). Read the counts and digests on each organisation's routed connection. Assert a non-empty "before" state per organisation. Define the digest expression over all columns. | plan precision |
| M21R-4 | MINOR | §9 M1-T6 :208 | With production bindings, the second layer refuses and the boundary/repository throw `NotTheRoutedOrganisation`. The "second layer absent" case is already in `CoverageKnownAtTest.php` :41, :180–188. | Name the substituted binding (the source), the real bindings, and the expected RED failure. Or ask the Principal whether the routed `RoutedWorkingOrganisation` check is the intended increment. | plan precision / possible Principal question |
| M21R-5 | MINOR | §9 :200, :211; §12; R-5 :286 | `MembershipPostgresTestCase` has no routing support. The routed fixture is private to `MembershipThroughRoutingTest` (:85–116, :142–152). | State whether the fixture is duplicated or extracted into a support file. List and classify any support file. Correct R-5. | plan precision |
| M21R-6 | MINOR | §7.3 :176–180 | The inventory searches the literal `INSERT INTO org_memberships`. Preservation relies on another reviewer's grep. "Holds by construction once … accepted" (:177) is a forward claim. | Widen the search to any write naming `org_memberships`, and add `scripts/`. State a repeatable preservation inventory (delete, erase, merge, detach, anonymise on person records and `person_ref`). Soften :177 to "expected to hold; evidenced only by …". | plan precision (INV-K method) |
| M21R-7 | OBSERVATION | §16 :291, :293, :304; §1.1 :15, :18–25 | Stale cross-references ("owner proposal", "§14 Q1/Q2", "Where in Rev 2"). Both Rev 2 and Rev 2.1 are marked "(this)". The "Withdrawn from Rev 1" list is nested under Rev 2.1. | Editorial correction. | records consistency |
| M21R-8 | OBSERVATION | §8 :191; §11 :256 | "The listing to K-4 (PQ-6)". D-490 records PQ-6 only as "through PBDIGIT-398". The listing timing was Rev 1 PQ-6's recommendation (a) (Rev 1 :204). | Cite Rev 1's recommendation, or confirm that D-490's PQ-6 covers the listing timing. | fidelity (wording) |

## 7 Recommendations for the Principal
1. **Accept Rev 2.1 with conditions.** Have M21R-1 and M21R-2 corrected as text, in a Rev 2.2 or as binding instructions in M-1's story, before M-1's RED. M21R-3 to M21R-6 can be fixed in the same pass. A short check of those rows should be enough; a full review should not be needed.
2. **Note the scheduled-resignation dependency (M21R-1).** A-9 criterion 4 ("C2 read-only") holds only while the closer runs no due resignations. The later authorised switch (provider :126–129) should carry an explicit re-examination of criterion 4.
3. **Confirm the intent of "M1-T6 routed only" (M21R-4)**, given that the "second layer absent" case is already proven at Unit level.
4. **§14:** the MP:35 attribution remains the only open decision D-490 left. Items 2 and 3 above are optional confirmations, not new decisions.

## 8 Limitations
- I ran no test. Every claim about whether a planted fault fails, and where, is reasoned from the code and the migrations, not demonstrated. In particular, M21R-2 assumes the foreign key at …/300100 :33 is in force in the test's organisation databases, which the per-organisation migration set and `MembershipThroughRoutingTest.php` :106 indicate.
- I did not read the S-5 Step 5 plan. The S-5 establishment argument (:177) rests on the Rev 2 review's verification.
- I did not re-run the EKS briefing.
- The inventory searches (`->create(`, `org_memberships'`, delete/merge functions under `app/Contexts/Organisation`) are grep-based, and code under other names could exist.
- I relied on D-490 as the record of the §4.F directions, as instructed. I did not see the original instruction.
- Other sessions commit concurrently; line numbers are as of HEAD `c78315a61`.

## 9 Confirmation
I created, edited, moved and deleted no file, and made no git write. I ran no test, migration, composer or writing script, and did not read `.env` or any secret. Commands run: file reads, grep, ls, sed, `git log`, `git show`, `git diff --stat`, `git rev-parse`, and the print-only `npm run --silent engineering-path:classify` (twice).
