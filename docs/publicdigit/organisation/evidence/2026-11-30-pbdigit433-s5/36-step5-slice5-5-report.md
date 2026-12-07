# 36: Step 5, slice 5.5 — the cumulative report (D-507)

## Scope and authority
- **D-507** (the Principal, 2026-12-07): GO for slice 5.5 only, within plan Rev 1.4.1 §C.6, §G "Report" and §H 5.5.
  - **R-1:** the D-486 O-4 wording applies only to runs refused `conflicting-attestations` at the pre-check.
  - **R-2:** a package never submitted has no report (null).
- **Baseline:** worktree `281967018` (slice 5.4 closed, D-506).
- **Risk tier:** `npm run engineering-path:classify` over the seven paths printed **R2 (plan required (EP-01))**:
  - R2: the five Application files;
  - R0: the two tests.

  This is the same as the plan. No R3 path.
- **Engineering briefing:** `41d900b642b14d9e9de0a52a8746d1a7` (outcome: briefing, exit 0; scope: `--package docs/knowledge/portal/packages/organisation.yaml --path app/Contexts/Organisation/Application/Import/ImportReport.php`).
  - It supplied 30 critical Organisation items (the same set as evidence 34's briefing). None is an S-5 Step 5 decision; D-489 and D-491 govern.
  - EKS contribution record, unedited in substance:
    > - **Contribution:** briefing `41d900b642b14d9e9de0a52a8746d1a7`
    > - **Delivery status:** briefing (prepared and printed)
    > - **Scope:** context `organisation`; app/Contexts/Organisation/Application/Import/ImportReport.php
    > - **Supplied:** 30 critical item(s); 10 by reference; 11 verification reference(s)
    > - **Limitations:** 0 conflict(s) and 4 gap(s). Absent from the extract does not mean inapplicable.
    >
    > This records what EKS prepared and printed. It is not evidence that it was read, understood, followed, implemented or effective.
- Slice 5.6 NOT authorised.

## A. Files (all new; full SHA-256)
| File | Role | sha256 |
|---|---|---|
| `app/Contexts/Organisation/Application/Import/ImportReport.php` | the read-only query `of(organisation, package): ?PackageImportReport` over `ImportStore`, `ImportRowStore` and `ImportRunStore` | `a2138b4e39ab966890ed6fb84eb398ecd7aa48a86055f9f2039bcb281642dcf6` |
| `app/Contexts/Organisation/Application/Import/PackageImportReport.php` | the answer: rows, `stateCounts`, `finalCounts`, `waitingCounts`, runs | `9ed5b47b1c15240d025fd0d6a35eb5ee57935f50d0d36f5a8e9a1c4690c8a30c` |
| `app/Contexts/Organisation/Application/Import/ImportReportRow.php` | one row of V; no name, no e-mail | `35d096af54d9cf08320a54b4f2c7fb5c41ca8a9a766ffb3d5c595c6896824862` |
| `app/Contexts/Organisation/Application/Import/ImportReportRun.php` | one run; `note` = the O-4 text for a refused run (R-1) | `6492f514b6acefbf3270662ee6681e6cf34d7add7d32cb091ab8f3b319c61724` |
| `app/Contexts/Organisation/Application/Import/ReportRowState.php` | the four states, in precedence order | `a178439625678ff21c4e4c63c6acb9044d27736154f73e3c8d39a6922c910512` |
| `tests/Unit/Contexts/Organisation/Import/ImportReportTest.php` | 15 tests | `12535af2dcd2abf8f4af4f84054366cd6b1e94d7c1ac0a30de923d0212f15452` |
| `tests/Feature/Contexts/Organisation/Import/ImportReportPostgresTest.php` | 3 tests | `ff67bf8eed977c2c3c9bf753f9603a40835895ce9391d3231be219ce24cad2e8` |
| `developer_guide/organisation/12_…md` (part 5), `00_index.md` | guide | — |

- **No file edited:** no existing production or test file, and no provider binding. The container autowires the report from the routed stores.
- **No Membership, Governance or Identity file.**

## B. Design as implemented (§C.6)
- **States:** each Importable row of V gets one state, in this order:
  1. `outcome-unknown`: a kept intent whose id the latest result's intent does not equal;
  2. `final`;
  3. `waiting`;
  4. `not-yet-attempted`.
- **Rows that are not Importable** (Held, Refused) carry their validation outcome and reason, and no state.
- **Citation:** the part (`resolutionRef`, `partRef`) and the importer come through the latest result's intent, released ones included. For `outcome-unknown` they come from the kept intent. `run` and `entry` come from the latest result, where there is one.
- **Counts:**
  - `stateCounts` has every state, 0 included;
  - `finalCounts` is per `RowResult` value present;
  - `waitingCounts` is per `RowWaitingReason` value present.

  A waiting row is counted only as waiting.
- **Runs:** as stored (`runs()`), with `note` = `ImportReport::O4_CONFLICTING_ATTESTATIONS` only for `refused` + `conflicting-attestations` (R-1).
- **A package never submitted:** null (R-2).
- **Failures:** read failures propagate (fail closed).

## C. RED, then GREEN
- **Unit RED** (no production file yet): `Tests: 15, Assertions: 0, Errors: 15`.
  - 14 errors: `Class "…\ImportReport" not found`.
  - 1: the reflection test on the missing class.
  - For the right reason.
- **PostgreSQL RED: not run.** Against the pre-slice tree, the new PostgreSQL test could only fail on the same missing class. Its behavioural assertions were therefore never seen failing. **Disclosed.**
- **GREEN:**
  - unit `OK (15 tests, 36 assertions)`;
  - PostgreSQL file `Tests: 3, Assertions: 30, Deprecations: 1` (`suite.exit` 0).

## D. The PostgreSQL tests (isolated harness, the pinned image)
- **`test_the_report_of_an_executed_package_matches_the_persisted_records`:**
  - the end-to-end package of evidence 34 (five rows) is executed through the container-resolved handler;
  - the report gives r-001…r-003 `final`/`recorded`; r-004 Held and r-005 Refused with their reasons and no state; counts `final = 3`; one run `completed` with no note;
  - **for each executed row**, run, result, entry, intent id, part and importer equal the latest `org_import_row_results` row joined with its `org_import_row_intents` row;
  - the serialised report contains no name and no `@`.
- **`test_not_yet_attempted_then_waiting_then_outcome_unknown_for_a_kept_intent_without_a_result`:**
  - before any run, `not-yet-attempted = 3`;
  - with Identity unavailable, `waiting = 3`, `reference-pending = 3`, the run is `completed-with-waiting`;
  - then an intent for r-001 is frozen through the routed `ImportRowStore` inside a transaction → r-001 is `outcome-unknown` and cites the kept intent (`res-kept`, `p-kept`, `importer-kept`); counts `1 / 0 / 2 / 0`.
- **`test_a_package_never_submitted_has_no_report`:** null.

## E. Planted faults (scratch copies of `ImportReport.php`, loaded through a scratch bootstrap; no repository file edited)
The unmodified scratch copy (`a2138b4e…`, the same as §A): `OK (15 tests, 36 assertions)`.

| # | Exact change (old → new) | Hash of the mutated file | Killed by |
|---|---|---|---|
| R1 (plan §G: "the report citing the kept intent instead of the result's `intent_id`") | `$latest->result->value, $latest->reason, $latest, $latest->intent);` → `…, $latest, $kept);` | `d029ddf6b452e7066c0b4d9d64ea1f7184a5510035a5e01dc39f978d4cd79719` | `…refusal_with_a_released_intent…`, `…each_final_result_cites_its_own_results_intent_s5r4` |
| R2 (precedence) | `if ($kept !== null && $latest?->intent?->intentId !== $kept->intentId) {` → `if ($kept !== null && $latest === null) {` | `453125f2ef50abad4f4d5aaa4452cb5f2f5eaaf46f4eaa634cbf0c86dc1ae4ba` | the overlap test, the F12-1 test |
| R3 (plan §G: "a waiting row counted as recorded") | `$state = $latest->result instanceof RowResult ? ReportRowState::Final : ReportRowState::Waiting;` → `$state = ReportRowState::Final;` | `7518530e268444a2cb71750ffaa938d5c2bf4612da454ffbb45c4a22e1c11a2d` | `…waiting_result_is_waiting…`, the counts test |
| R4 (R-1) | `$o4 = $r->state === RunState::Refused && $r->reason` → `$o4 = $r->reason` | `a5b7afba17aa0a349bbb317c23ec045d01cc6d5319b55f926ec6fb6813f21caf` | the runs / O-4 test |
| R5 | non-Importable rows get `ReportRowState::NotYetAttempted` instead of `null` | `a35867435236ab623a0e4280b16c1894adbd4e118d9743e5f476c3f33562fe18` | `…only_importable_rows_get_a_state` |

The production file before and after every fault: `a2138b4e39ab966890ed6fb84eb398ecd7aa48a86055f9f2039bcb281642dcf6` (S5G-8).

## F. Regression
- **Organisation unit suite:** `OK (709 tests, 4266 assertions)`. That is 694 before, plus 15.
- **Architecture:** `Tests: 489, Assertions: 2905, Errors: 72, Skipped: 1`, **0 failures**. The 72 are SQLSTATE 08006 (no connection): **not run, never "passed"**.
- **Organisation PostgreSQL directory** (the pinned image `postgres:15@sha256:7da5d534…`): `Tests: 234, Assertions: 979, Deprecations: 1`, `suite.exit` 0. That is 231 before, plus 3.
- **`bootstrap/cache/services.php`:** rewritten by the runs, restored with `git checkout` after each; not committed.

## G. Open points
- **No handler integration:** the report is a separate query. No production caller exists (D-455), as for the rest of S-5.
- **`ImportReportRow` exposes E** (the entry), as §C.6 requires. E is an internal Organisation reference, not personal data. Names and contacts are never read into the report.
- **Next:** the independent review of slice 5.5, then the Principal's decision. Slice 5.6 is not authorised.
