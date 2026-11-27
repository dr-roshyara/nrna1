# EKS S3.0 (EKS-81): prerequisite and build-gate verification (read-only)

| Field | Value |
|---|---|
| **Kind** | Read-only evidence report. **Decides nothing and changes no governed record** |
| **Authorised by** | the Principal's commission "EKS S3", D-S3-6 (2026-11-27) |
| **Baseline** | `election-flow-updated` @ `b84856d63` (S2 acceptance recorded; EKS-80 DONE). The uncommitted files of other sessions are untouched. No fetch, pull or push |
| **Decision record** | lines 1–2636 are identical at HEAD and at the pilot's pinned `4d165e7d9` [VERIFIED by byte compare]. New since then: the "next free" line and rows **D-426 … D-431** |
| **Method** | a read-only repository search (a fresh-context subagent locating definitions and tests), then spot-checks by the author of every load-bearing claim, plus a run of the gate tests that need no database |
| **Labels** | [VERIFIED] · [SOURCE-DECLARED] · [INFERRED] · [UNKNOWN] · [CONFLICT]; diagnostic states as in S2 |

## 1. Build-gate status

**Sources (abbreviations):**
- **S1 plan:** `docs/plans/20261112-1251-release-1-build-slice-1-membership-ledger-clock-and-c1-c2-plan.md`
- **S2 plan:** `docs/plans/20261115-0510-release-1-build-slice-s2-membership-lifecycle-plan.md`
- **MT:** `docs/publicdigit/architecture/reviews/2026-11-12-m-tdd-01-rev2-membership-lifecycle-and-release-1-integration.md`
- **LCA:** `docs/publicdigit/architecture/reviews/2026-11-12-c1-c2-ledger-clock-amendment-proposal.md` (cited by D-209)
- **PG:** `tests/Feature/Contexts/Membership/Organisational/`

**Test runs in this slice [VERIFIED, 2026-11-27, at `b84856d63`]:**
- the database-free gate tests pass: `ScheduledResignationTest` (21), `CoverageKnownAtTest` (12), `DecideAndAppendRecordTimeRetryTest` (4) and `MembershipLedgerClockArchitectureTest` (5);
- the **PostgreSQL** gate tests (`PG/Postgres*Test.php`, run in isolation by `scripts/testing/membership-pg.sh`) were **not run** in S3.0. A shared or isolated database run is outside a read-only slice. Their status below is **test exists + recorded run**.

| Gate | Owner | Test evidence | Run evidence | Status |
|---|---|---|---|---|
| **A1 / A2** | CR-01 (D-162); reused by RSR (D-177) | `PG/PostgresLedgerClockCloserTest.php:26` ("K-2 A1/A2"), tests :163, :173 | slice-1 evidence `…/2026-11-12-pbdigit343-slice1-acceptance/README.md:21`: "Tests: 135 … exit 0" (totals only, no per-gate result) | **IMPLEMENTED; validation [SOURCE-DECLARED]** (PostgreSQL run not observed) |
| **A3** | CR-01 / RSR | `PG/PostgresClosedThroughRaceTest.php:27` (tests :79, :167); unit `CoverageKnownAtTest::test_the_close_happens_before_any_fact_is_read` (:218) | unit **passes [VERIFIED]**; PostgreSQL as above | **IMPLEMENTED; partly [VERIFIED]** |
| **LC-1** | D-209 | `PG/PostgresLedgerClockAppendTest.php:88` | slice-1 totals | IMPLEMENTED; [SOURCE-DECLARED] |
| **LC-2** | D-209 | `PostgresLedgerClockAppendTest` :100; unit `DecideAndAppendRecordTimeRetryTest:34` | unit **passes [VERIFIED]** | IMPLEMENTED; partly [VERIFIED] |
| **LC-3** | D-209 | = the A1–A3 race tests | slice-1 totals | IMPLEMENTED; [SOURCE-DECLARED] |
| **LC-4** | D-209 | `PG/PostgresScheduledResignationExecutionTest.php:182` (`test_mi10_lc4_…`) | S2 plan :313, :393 "S2-4c DONE" | IMPLEMENTED; [SOURCE-DECLARED]. **Moved** from "slice 5" (slice-1 rev1 plan :58, :112) to S2 |
| **LC-5** | D-209 | `tests/Architecture/MembershipLedgerClockArchitectureTest.php` :36, :44, :58 | **passes [VERIFIED]** | **VERIFIED** (architecture property) |
| **LC-6** | D-209 | `PG/PostgresLedgerClockCloserTest.php:73` | slice-1 totals | IMPLEMENTED; [SOURCE-DECLARED] |
| **MI-1** | M-TDD-01 (D-210) | unit `ScheduledResignationTest:269` | **passes [VERIFIED]** | **VERIFIED** (unit level) |
| **MI-2** | D-210 | `PG/PostgresScheduledResignationRaceTest.php` :207, :228, :406 | S2 plan :392 "proved with real concurrent processes" | IMPLEMENTED; [SOURCE-DECLARED] |
| **MI-3** | D-210 | unit `ScheduledResignationTest:189`; PostgreSQL :299 and others | unit **passes [VERIFIED]** | partly [VERIFIED] |
| **MI-4** | D-210 | `PG/PostgresScheduledResignationExecutionTest.php:235`; unit :73 | unit **passes [VERIFIED]** | partly [VERIFIED] |
| **MI-10** | D-210 | `PostgresScheduledResignationExecutionTest:182` | S2 plan :393 | IMPLEMENTED; [SOURCE-DECLARED] |
| **MI-13** | D-210 (= LC-1/LC-2 in substance) | **no test names MI-13** | S2 plan :93 "done in slice 1"; MT:305 "(if accepted)" | **[INFERRED]** via LC-1/LC-2 coverage; **[CONFLICT]** in labelling |
| **MI-8** | D-210 | **no test names MI-8** | S2 plan :92 "regression in every step" | **UNKNOWN** |
| **MI-5, MI-6, MI-7, MI-9, MI-11, MI-12, MI-14** | D-210 | none | S2 plan :93 "Not S2's … (S4–S6)" | **NOT IMPLEMENTED** (deferred by plan) |
| D-177 group-transaction proofs | RSR | `PG/PostgresGroupedRenewalTest.php:111`, `…RaceTest.php:242`, `…GroupSizeBoundTest.php:47` (they cite C-3 and H-2, not A1–A3) | D-287 (2) accepts the 200-member cap; proof obligations P-O-1 … P-O-5 open (PBDIGIT-385) | **partly IMPLEMENTED; open obligations** |

**Conflicts (reported, not resolved):**
1. **[CONFLICT] The accepted texts still say "(not executed)".** D-209 (record :1425) and LCA:59 say this for LC-1 … LC-6 and A1 … A3; D-210 (:1433) and MT:335 for MI-1 … MI-14 and A1 … A3. These texts are hash-frozen. **No decision row records that any gate passed:**
   - D-219 accepts slice 1 without naming gates;
   - D-287 accepts S2 "for its defined implementation scope" and cites only MI-15f.

   Plans and tests are the only evidence.
2. **[CONFLICT] MI-13** is marked done in a plan, but no test names it.
3. **LC-4's slice assignment changed** (slice 5 → S2). The plans agree that slice 1 did not prove it.
4. **Slice-1 run evidence is totals only** ("135 … exit 0"). S1 plan :236–237 also records 4 architecture and 57 legacy unit failures that existed before, so the whole suite was not green.

## 2. Consequences for the S2 controls

| Control | Finding at S3.0 |
|---|---|
| **F-1** (both critical sets) | The pilot's hypothetical "status-known" set (12 of 16) assumed the gates of **D-162, D-177, D-210** and the lock of **D-289** resolved. The evidence does **not** support that set. The evidence-based set is **15 of 16, not 12**, and S3.6 should use it as the second reading, labelled [INFERRED]:<br>• **D-162:** A1–A3 implemented and partly verified, so it would leave the set under a status-known reading [INFERRED]. The decision record still says "not executed" [CONFLICT].<br>• **D-177:** group-transaction obligations are still open, so it **stays critical**.<br>• **D-210:** MI-5, MI-6, MI-7, MI-9, MI-11, MI-12 and MI-14 are not implemented, and MI-8 is unknown, so it **stays critical**.<br>• **D-289:** **new evidence.** D-431 (record :2680, 2026-11-27) (G-4): "the development/test binding reuses the existing D-288 production lock. Its sufficiency must be verified …". The lock was still invoked today [SOURCE-DECLARED], so D-289 **stays critical** |
| **G-7** (pre-selected list) | unchanged. A new instance: **D-427** (:2657) states that the master plan's "C-1" means the pilot-organisation decision, "NOT the cutover gates C-1 … C-10 of D-160 / D-219". That disambiguation bears on reading D-160's "gate C-1". It is a **candidate residual R-10** for S3 (recorded here, not added to the accepted pilot) |
| **K-1** (dual reading) | **Reading A:** the rows' recorded Principal acts govern; the pilot as accepted. **Reading B:** the header and section status lines govern ("working decisions only; none is ratified, except ARB"); then only ARB-marked items (D-75, D-164; D-209 outside the package) and items covered by a ratification act (D-214 for D-173 … D-213: D-177, D-210 by range) carry a ratified basis. S3.1 can carry both readings **without choosing**: every item's `authority` text and K-1 are passed through unchanged; criticality is never presented as authority. **Achievable without altering authority** [INFERRED from the contract §2.4 policy] |
| **Residuals R-1 … R-9** | the source content of all cited rows (incl. D-209 :1425, D-288 :1887, D-383 :2382) is unchanged at HEAD [VERIFIED]. Bounded search for further residuals (the new rows D-426 … D-431 citing the 16 or their referenced decisions): **D-427** (candidate R-10, above) and **D-431 (G-4)** (evidence for D-289, not a residual). The list stays non-exhaustive |
| **D-160 sufficiency** | not testable before S3.6; no change |
| **D-331 interpretation and application** | not testable before S3.6; no change |
| **"by this act" (D-162, D-177)** | strengthened as an S3.6 control: later acts (D-219 (0), D-287) authorised implementation, and the gate evidence above exists, so a literal reading of "No implementation authorised by this act" as a *current* prohibition would be wrong |
| **Source reading versus extract consumption** | S3.2's observation record must capture which items the agent opened, so that S3.6 can tell the two apart (a design requirement for EKS-83) |
| **Coverage versus similarity** | unchanged; S3.1 delivers the pilot's coverage claims as written |
| **Excluded decisions still applying** | the pilot has no exclusions. The briefing must still state "absent from the extract ≠ inapplicable" for residuals |
| **Pilot non-authoritative** | S3.1 uses it only as a fixture (D-S3-3). The fixture must carry its banner and limitations into every briefing |

## 3. What S3.1 can and cannot rely on

**Can rely on:**
- the pilot rev 3.5 rows, extracts and line anchors (source unchanged at HEAD);
- `bounded-contexts.yaml` `code_path` (Membership → `app/Contexts/Membership`);
- the existing `engineering_path` Python structure and its guard-test pattern.

**Cannot rely on:**
- the pilot's hypothetical 12-of-16 set (superseded as an evaluation input by the evidence-based 15-of-16 reading above, [INFERRED]);
- any decision row as a record of gate completion;
- the PostgreSQL gate tests passing today (not run in S3.0).

**Not needed by S3.1:** the build-gate status itself. It is S3.6 evaluation input, and it does not block the briefing core.

## 4. Developer-guide stop (commission §7)

The Stop hook's area-aware reminder (`.claude/scripts/dev-guide-reminder.sh`) compares **all** commits since midnight with the guide areas touched. Neither area is caused by S3.0, which changed no code. The gate was not modified.
- **`knowledgeos`:** from today's EKS commits under `scripts/knowledgeos/` (EKS-75 `58c5502cd`, `748f6839b`, earlier EKS commits). EKS-75's guide exists at `developer_guide/engineering_path/05_repository_path_boundary.md`. The hook maps `scripts/knowledgeos/` to the area `knowledgeos`, not to `engineering_path`, so it does not see that guide. This is an alias gap in the reminder, recorded as an observation for its owner, not changed.
- **`database`:** from the Identity session's commits `8bda23ab8` and `2417ce763` (S-6a). That is another workstream.

## 5. Stop conditions checked

| Condition | Result |
|---|---|
| Baseline verified | yes |
| The S3 draft materially conflicts with DEC-1 | no. The draft's existence is covered by the Principal's commission |
| Prerequisites verifiable | yes, with the labels above. PostgreSQL validation is [SOURCE-DECLARED] only |
| The dual reading needs altered authority | no |
| The pilot's non-authoritative status cannot be preserved | no |
| Scope resolution requires guessing | not tested yet (S3.1). Legacy code outside `code_path` (G-5) will need explicit refusal or candidates |
| Evidence contradicts the expected prerequisites | **partly.** The F-1 hypothetical (12) is not supported; the evidence-based reading is 15. Reported, not resolved. It does not block S3.1 |

## 6. Recommendation (advisory)

**S3.1 (EKS-82) is ready for the Principal's authorisation decision.** Points the Principal may want to settle with that authorisation:
1. S3.6 uses the evidence-based second reading (15 of 16) in place of the hypothetical 12.
2. Candidate residual R-10 (D-427) is recorded for S3, not added to the accepted pilot.
3. Optionally, a separate isolated PostgreSQL run of the gate tests (`scripts/testing/membership-pg.sh`) to turn [SOURCE-DECLARED] into [VERIFIED]. This is not needed for S3.1.

**Statement:** no code, test, governed record, LCOM4 implementation or `.claude/CLAUDE.md` was changed. No push, fetch or pull.
