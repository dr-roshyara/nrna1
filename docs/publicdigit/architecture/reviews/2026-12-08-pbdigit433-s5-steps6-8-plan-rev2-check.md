# PBDIGIT-433 S-5 Steps 6–8 plan, CANDIDATE Rev 2 (`223b1f3b9`): short independent check against P678

- **Commissioned by:** Session A, under D-512, 2026-12-08.
- **Checker:** an independent, read-only subagent that did not write the plan.
- **Report:** saved below in substance. Session A added only this header.
- **The Principal decides.**

## Verdict: READY WITH CORRECTIONS
Rev 2 answers every finding in some form. Two new factual claims are wrong against the code (C678-1, C678-3); one staging names the wrong package (C678-4); one guard as written would fail on an existing file (C678-5). All the corrections are text only, and none changes the J options. J-7 and J-8 rest on the wrong text until corrected.

**What the checker ran (read-only):**
- read the plan, the review, the parent plan and the code at `b9fe033bf`;
- the classifier over the Rev 2 paths: **R2**, matching §E;
- no tests, no PostgreSQL;
- the worktree stayed clean.

## Per-finding status
| Id | Status | Note |
|---|---|---|
| P678-1 | answered | **The override works:** `OrganisationClock` is bound at `OrganisationServiceProvider.php:79`; `OrganisationCalendarQuery` is autowired and reads it once (`:69`); the handler reads today once (`:114`) and passes it on (`:81`). So an `instance()` double reaches both the pre-check and the executor.<br>**No other clock on the resend path:** C-2 takes the day as a parameter; S-4 answers from the key first (`DecideAndAppend.php:59-61`); `route()` does not drop the override.<br>**Caveat:** no fresh intent may be built on the later day (C678-7). |
| P678-2 | answered | Window d matches the parent; `protect` rolls back and rethrows; `own` fails the run. |
| P678-3 | partly | J-7 added and the fixture limits disclosed; the C2 assertion is mis-specified (C678-1, C678-2). |
| P678-4 | partly | Several rows say "8.3 cites the ids, or re-plants" with no id. |
| P678-5 | answered in substance | The line references are wrong (C678-6). |
| P678-6 | partly | The "CTE in the same literal" rule fails on `PostgresSessionImportLock.php` (C678-5). |
| P678-7 | answered | Verified: only `TenantId` and `ActorId`; no group `use`; G-CTX is GREEN-at-once. |
| P678-8 | answered | Verified: no name outside `Application/Import`. |
| P678-9 | answered | Verified: no `PersonReferences` in the executor. |
| P678-10 | answered | `RegisterValidation` produces 10 reasons. Only the four `invalid-shape:*` contain `:` or capitals; they map to CHECK-safe values; the other six are unchanged; no collision. The write site is `ImportRowExecutor.php:241-242`. |
| P678-11 | partly | (b) is correct; (a) names the wrong package (C678-4). |
| P678-12 | answered | How the logs are captured is not stated (an observation). |
| P678-13 | answered | — |
| P678-14 | partly | Window a is reachable as staged (`ReferenceCompletion.php:47-48`; the re-run gives `already-recorded`, then `issued`); window b's expected outcome is wrong (C678-3). |
| P678-15 | answered | The verbatim copy cannot be checked (no stored briefing output in the repository). |
| P678-16 … P678-19 | answered | P678-17: see C678-8. |

## New findings
| Id | Severity | Finding | Correction |
|---|---|---|---|
| C678-1 | MAJOR | C.2 item 8's "each is in force as of the recording day" is false for the end-to-end package (`ExecuteAttestedImportPostgresTest.php:277-283`): r-002's term ended 2025-12-31; r-003 has no term end, so it is covered but never in force (D-390; the precedent's T-2 asserts `inForce === []`). §A and J-7 overclaim in the same way. | State the expected C2 answer per row. |
| C678-2 | MINOR | How C2 is obtained is unstated. Through the container it answers `source-not-ledger` in this harness: the central registry is read (`ResolutionService.php:31-33`), and the Import harness seeds none. The precedent builds C2 by hand with test-only stubs (`AttestedMembershipStandingThroughC2Test.php:64-77`). | Name the construction and the keys (`memberIdIfNew`, public); obtain τ by a first call. |
| C678-3 | MINOR | The re-run after window b returns `issued`, not `already-issued`: the record holds no R, so step b asks Identity again, which returns the same R (idempotent on (O, E)). | Correct the expected outcome. |
| C678-4 | MINOR | Interleaved two packages: with the hook on package 1, it is **package 1's** row that gets S-3's refusal, when package 2 runs before package 1's shared row reaches S-3. Package 2 cannot reach S-3's outcome with this staging. The `instance()`-bound decorator is also resolved by package 2's handler, so it must be one-shot. | Fix the order and name the package; make the decorator one-shot. |
| C678-5 | MINOR | G-SQL's CTE rule fails today: `WITH k AS` is declared in the constant `KEY` (`PostgresSessionImportLock.php:42`) and used in other literals (:61, :81, :100). | Allow CTEs declared in any literal of the file. |
| C678-6 | OBSERVATION | C.3 item 3's line references are wrong at HEAD. Correct: `finish(…Failed…)` :250-254; `$fail(OwnStoreFailure)` :452-459; the rethrow :186-196; `ImportRunEndFailed` :190-193. | Correct them. |
| C678-7 | OBSERVATION | The decorators are not stated as one-shot or targeted. The window d decorator must target the `recorded` `appendResult` of the chosen row (`appendResult` is also used at :241 and :371). For the later day, no fresh intent may be built. | State it. |
| C678-8 | OBSERVATION | §D's stop rule also covers the guide, the evidence and the records. | Scope it to production and test paths. |

## Matters for the Principal
- **J-1 … J-6** can be decided as they stand.
- **J-7** waits for C678-1 and C678-2.
- **J-8** waits for C678-4.
- **Nothing here implies approval** of any slice, Step 9, acceptance, merge, push or production use.
