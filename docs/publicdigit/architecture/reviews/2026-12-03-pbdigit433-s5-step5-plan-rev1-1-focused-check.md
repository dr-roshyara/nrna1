# Focused check: S-5 Step 5 plan Rev 1.1 (PBDIGIT-433)

**Subject:** `docs/plans/20261203-1217-s5-step5-attested-import-execution-plan.md`, Rev 1.1 (`b4754f0cb`) · **Reviewer:** fresh, independent, read-only · **Date:** 2026-12-03

## 1 Verdict

**ACCEPT WITH CORRECTIONS.** Rev 1.1 is faithful to D-489. It answers 13 of the 16 findings in full and the other 3 in part. It changed only text, and it does not authorise implementation or claim any PostgreSQL behaviour as verified. Most of the factual claims it adds are exact to the line.

One claim is wrong, and it matters. The plan says 2 unit tests reach a pass and the "other 17 unit and 11 PostgreSQL tests" stay unchanged. In the code, a third unit test reaches a pass. Both Step 4 test files also type-hint `PreCheckResult` in shared helpers, and the unit helper builds the handler with today's constructor. So changing `handle()`'s return type and the handler's dependencies forces edits that the plan does not list. Under the plan's own rule, that becomes a predictable stop at slice 5.4's RED (F11-1).

There are also a few smaller gaps:
- the report states can overlap and have no precedence (F11-2);
- some reachable failures have no `RunFailureReason` value, and the claim that each value maps "one-to-one" to a parent row is too strong (F11-3, F11-4);
- the claim that S-4's routed path "has not yet run on PostgreSQL" is too strong (F11-5).

Every correction is text only, with no redesign.

## 2 Baseline verified

- **Commits in the main tree:**
  - `b4754f0cb` (Rev 1.1) exists. `git show --stat` shows exactly two files: the Step 5 plan (+299/−109 for this file) and the Step 4 plan (+5).
  - `4faea2cce` (Rev 1), `f26c26271` (the review, committed under D-489 Q-C) and `212daa2bf` (D-489) all exist.
  - The plan file is unchanged between `b4754f0cb` and the current HEAD.
- **Step 4 plan:** `git diff 4cd5ad851 b4754f0cb` shows only appended lines (a blank line, the dated D-489 heading, and items 10–12). Nothing above them was rewritten.
- **S-5 worktree:** `../nrna1-s5` is at HEAD `674c1e241166b358daeb2ab3f04ea82bc2323a87`, and `git status --short` is empty (clean).
- **Text-only (question 6):** confirmed. `b4754f0cb` changed no code, test or migration.

## 3 §M row by row

| Id | Rev 1.1 location | Status | Evidence | Note |
|---|---|---|---|---|
| S5R-1 | §B 92-96; §C.1 121-127; §G 403; §H 483, 489-492 | **PARTLY** | G3 supersession stated (121, 523); 2 + 2 tests named, with correct lines; PostgreSQL file listed | The list is not complete. The unit test `test_stale_runs_are_marked_first_and_reported` (:391-398) also reaches a pass, and helper edits are needed in both files. See F11-1. The status "condition met at 5.4" is reasonable only once this is fixed. |
| S5R-2 | §C.3 178-198; §J 513; Step 4 clarification 10 | ADDRESSED | D-489 wording reproduced; docblock fix assigned to 5.4 (120, 483) | "Closed in the plan" is justified. |
| S5R-3 | §C.2 134; §F 373; §G 392, 461 | ADDRESSED | A kept intent is never reclassified; it is resent | |
| S5R-4 | §C.6 242-254; §D 338-339; §G 410, 433; §H 484 | **PARTLY** | Citation taken through the result's `intent_id`; both new states defined and tested | The states are called "exhaustive" but are not mutually exclusive, and no precedence is given. Whether a waiting result at step c carries `intent_id` is not specified. See F11-2. |
| S5R-5 | §C.2 155-159; §E 355-356; §F 367-370; §G 394; fault 464 | ADDRESSED | No `end` after LockLost; `ImportRunEndFailed` named; CAS sentence corrected | One gap remains: what happens when `end(completed…)` itself fails (F11-6). |
| S5R-6 | §C.2 148-149; §E 353-354; §F 371-372; §G 393; faults 462-463 | ADDRESSED | Own-store writes fail the run; a no-op `protect` re-proves the lock | `PostgresSessionImportLock::protect` (:73-89) turns any proof failure into `ImportLockLost`, so the lock-proof design is sound. Own-store *reads* are not covered (F11-3). |
| S5R-7 | §D 311-329; §G 413-421; fault 465 | **PARTLY** | FKs, `seq` primary key and allocation, CHECKs, NOT NULLs, forward-only `down()`, atomic release + result, and the R21-6 wording rule are all specified | The review asked for "CHECKs on result **and reason** values". `reason` has no CHECK (line 307 leaves it as a free S-4 string). See F11-7. |
| S5R-8 | §C.7 261-295; §G 379 | **PARTLY** | Three enums, each with `cases()` pins; every run-failure value fits the 500400 CHECK pattern | The one-to-one claim is inaccurate, and some reachable cases have no value. See F11-3 and F11-4. |
| S5R-9 | §H 470-494; §G 431, 433 | ADDRESSED | Depends column; no-start rule (471-474); report assertion moved to 5.5; `PreCheckResult`, the PostgreSQL test file and the S5G-6 test files listed | The test-helper edits belong to F11-1. |
| S5R-10 | §B 90-91; §G 435-444; §J 532 | ADDRESSED | (a′) described accurately; routed container wiring; stop condition; test-supplied evaluation disclosed | The "first PostgreSQL run of S-4's routed path" wording is too strong (F11-5). |
| S5R-11 | §C.4 202; §J 563 | ADDRESSED | Carried to guide 12 and the Step 7 plan | "Open observation" is justified. |
| S5R-12 | §B 97; §C.4 201; §E 350; §G 409, 424 | ADDRESSED | Verified: `DecideAndAppend.php:59-61, 139-149` | |
| S5R-13 | §B 98; §C.2 146; §F 374; §G 395 | ADDRESSED | Verified: `IssuePersonReferenceHandler.php:24-25` | |
| S5R-14 | header 3; §A 53; §J 564 | ADDRESSED | `674c1e241` confirmed; Q-B recorded | |
| S5R-15 | §C.3 182-185 | ADDRESSED | Disclosed, with the reason the optional assertion is not added | |
| S5R-16 | §C.2 137; §J 568 | ADDRESSED | `RecordPersonHandler.php:65` verified | |

## 4 D-489 fidelity

Compared with the register row at `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md:3028`:

- **S5G-1 … S5G-9 (§J 512-520):** each matches. Nothing is weakened or added in substance.
  - S5G-1's "Ratchet ceilings unchanged, verified at RED" sits in the question column, carried over from Rev 1. It is not presented as part of the decision.
  - S5G-5 keeps "conditional on S5R-7" and "unverified until 5.1's RED".
  - S5G-7 keeps "subject to the complete list". F11-1 shows the list is not yet complete.
- **Q-A:** the substance is faithful. D-489 Q-A names two assertions (unit :273-279, PostgreSQL :104-111). Rev 1.1 §J line 523 says "the four named tests are rewritten in 5.4" under Q-A. The other two come from completing the S5G-7 list, not from Q-A's text. This is a small attribution slip (OBSERVATION, F11-8).
- **Q-B … Q-E:** faithful. Q-D's "traceability table and its diff" is met by §M and git.
- **D-489 (4) commit authority:** reflected in §K line 572.
- **Step 4 clarifications 10-12:** these restate S5G-2, Q-A and Q-B faithfully.

## 5 Factual claims verified (worktree `674c1e241`)

| Claim (Rev 1.1 line) | Result |
|---|---|
| Unit pass tests `:273-283` and `:309-323` (93) | Correct |
| PostgreSQL pass tests `:103-115`; `:239-…`, pass asserted at `:247` (94) | Correct |
| "The other 17 unit … end at a refusal, `run-in-progress` or `package-unknown`, or throw" (96) | **Wrong.** The unit file has 19 tests. `test_stale_runs_are_marked_first_and_reported` (:391-398) uses the passing `setUp` defaults with `stale = 2`, so it reaches a pass. Only 16 end before a pass. |
| "The other … 11 PostgreSQL tests" end before a pass (96) | Correct (13 tests in total; only :103 and :239 pass) |
| They "stay unchanged if `ImportExecutionResult` keeps `PreCheckResult`'s accessors" (96, 223, 403, 483) | **Wrong.** See the note after this table. |
| `PreCheckResult` docblock lines 19-20 (120) | Correct. Line 19 also says "**no run is opened** (G3)", which goes stale under Q-A, and the `pre-checks-passed(attested, today)` signature line changes when `stored` is added. Neither is named. |
| Runs reason CHECK `^[a-z][a-z0-9-]{0,63}$` (99) | Correct (`500400:39-40`). Every §C.7 run-failure value fits (the longest, `attestation-contradicts-pre-check`, is 32 characters). |
| Step b `invalid-input` at `IssuePersonReferenceHandler.php:24-25` (98) | Correct |
| S-4 returns the original `Appended` on resend, `DecideAndAppend.php:59-61, 139-149`; request-stage refusal at `:67-69` (97, 202) | Correct |
| Routed wiring `MembershipServiceProvider.php:121-122` and `:138-145` (90, 437) | Correct (`RoutedMemberRepository` bind; the contextual `when/needs/give` ends at :145) |
| Fixture `AttestationReadsPostgresTestCase.php:79` and `:104` (91, 436) | Correct |
| `GovernancePostgresTestCase.php:84-88` doubles (91, 440) | Correct |
| `GovernanceAttestedMembershipAuthorityTest.php` "line 91, after inserting an `organisations` row … line 89" (90) | Off by one: :89 is a comment, the insert is :90, the hand-built handler is :91. Trivial. |
| `RecordAttestedMembership.php:38-45` fingerprint via `get_object_vars` (555) | Correct |
| "S-4's routed path has not yet run on PostgreSQL" (90); "the first PostgreSQL run of S-4's routed path" (437) | **Too strong.** `tests/Feature/Contexts/Platform/MembershipThroughRoutingTest.php:618-628` (commit `68ffd42f4`, PBDIGIT-429) runs `RecordAttestedMembershipHandler` on PostgreSQL with `app(MemberRepositoryPort::class)`, which is the routed repository (asserted at :178), on the routed organisation database. It uses a `FakeAuthority` and builds the handler by hand. What has not yet run is the container-resolved handler with the real C-2 contextual binding, in the Organisation import harness. |
| `published-language.json` has only `Membership\Domain\Member\MemberId` for Membership (87) | Correct |

**Why the "stay unchanged" claim fails.** `handle()` will return `ImportExecutionResult`, and `PreCheckResult` is `final readonly`, so the two cannot share a type. These helpers break:
- the unit helper `assertRefusedAndRecorded(PreCheckResult $result, …)` (:134), which 8 call sites use;
- the PostgreSQL helpers `execute(): PreCheckResult` (:62) and `assertOneRefusedRun(PreCheckResult …)` (:93);
- the closures typed `fn (): PreCheckResult` (:159, :233).

These are TypeErrors under `strict_types`. In addition, the unit helper `handler()` (:127-131) builds the handler with its current five-argument constructor (handler `:39-45`), so adding an executor dependency means editing it.

## 6 Closed sets and the wrapper exception

- **`RowResult`:** each value comes from a parent §6.2 row (S-4 appended or an identical resend; `membership_already_recorded`; `membership_held_different_facts`; `authority_undetermined` with `basis-not-established` or `competence-undetermined`; `member-number-held-by-another-record` together with the §6.1 re-validation). No new rule.
- **`RowWaitingReason`:** every value traces to a parent row, but some are naming choices the parent did not make.
  - Parent step b `store-unavailable` and `concurrent-change` say only "waiting". Rev 1.1 folds b's `store-unavailable` into `person-store-unavailable`.
  - It also files an allow-listed error during the S-3 call at step b (which reaches Identity) under `person-store-unavailable`.
  - These are acceptable as design detail, but this is many-to-one, not one-to-one.
- **`RunFailureReason`:**
  - `integrity` covers about 14 parent rows (many-to-one).
  - `idempotency-key-conflict` splits off a row the parent labels "run **failed (integrity)**" (S5P-1).
  - `member_not_found` and the others the parent labels "failed (unreachable)" are filed under `integrity`.
  - These are relabelings, not new business rules, but they contradict "each value maps one-to-one" (line 295). See F11-4.
- **Reachable outcomes without a value (F11-3):**
  - A **transient** error in the once-per-run holdings re-validation read. §F line 375 says "transient → the run fails closed". But `unexpected-exception` is defined as "non-transient", and `own-store-failure` as "an intent, result or release **write**".
  - A transient error in an own-store **read** (`keptIntent`, `latestResults`, the re-read after `freeze`). §C.2 item 5 limits waiting to external calls, so these fail the run, but no value names them.
- **`ImportRunEndFailed`:**
  - The mechanism is exactly what S5R-5 asked for: decided in the plan, `getPrevious()` returns the original, and `endFailure` holds the secondary. It is a `RuntimeException`, and no business rule is attached.
  - It is listed in §H 5.3 and in the S5G-7 deviation list (487).
  - Not specified: an exception thrown by the final `end(completed | completed-with-waiting)` itself. Is it the own-store-failure path with `end(failed)` attempted, or does it simply propagate? See F11-6.
- **No new business rule** found in §C.7.

## 7 Internal consistency

- **No-start rule and Depends column:**
  - §H's no-start rule (471-474) and the Depends column agree with §J S5G-9 and with §K.
  - The report assertion appears only in 5.5 (431, 433, 483-484).
  - The 5.6 disclaimer is present (485).
- **§D vs §C.7 and §H 5.1:**
  - §D's result columns (307) match §C.7 (`kind`, `result`).
  - §H 5.1 names the migration `2026_12_0x_…` against §D's `2026_12_04_…`. "Date fixed at RED" (298) reconciles this.
- **Risk tier (582-596) vs §H:**
  - The R2 bullet list (584-587) does not show `RowWaitingReason`, `RunFailureReason`, `ImportRunEndFailed` or `PreCheckResult`.
  - The Rev 1.1 reclassification paragraph (596) adds them. This is consistent if read together.
  - I did not re-run the classifier.
- **Unchanged-test claim:** §B 96, §C.5 223, §G 403 and §H 483 all repeat "17 + 11 unchanged", which F11-1 contradicts. §C.1 127 and §J 533 make any further edit a stop condition, so the inconsistency is guaranteed to surface at 5.4.
- **Outcome-unknown in a normal run end:** §C.2 item 6 (152) counts an "outcome-unknown row" toward `completed-with-waiting`. During a run that ends normally, every non-final row is processed and gets a result. Such a row therefore exists at the end only if a waiting result at step c does not reference its intent, which ties to F11-2.
- **Re-validation and final rows:** §C.2 step 1 (133) says to record `changed-since-attestation` for "each of V's Importable rows that is no longer Importable". It does not exclude rows that already have a final result, though step 2 (138) implies it (OBSERVATION, F11-9).
- **Authorisation and verification claims:** no text authorises implementation (3, 476, 606). No text claims PostgreSQL behaviour as verified (343, 634).

## 8 Findings register

| Id | Severity | Location | Evidence | Correction (text) |
|---|---|---|---|---|
| **F11-1** | **MAJOR** | §B 92-96; §C.1 122-127; §C.5 223; §G 403; §H 483, 491; §J 533 | A third unit test, `test_stale_runs_are_marked_first_and_reported` (:391-398), reaches a pass. The `PreCheckResult` type hints at unit :134 and PostgreSQL :62, :93, :159, :233 will throw TypeErrors once `handle()` returns `ImportExecutionResult` (`PreCheckResult` is `final readonly`). The unit `handler()` helper (:127-131) must take the executor. So "17 + 11 unchanged" is false, and the S5G-7 "complete list" is not complete. | Name the third pass-reaching unit test and state whether its body changes (it may only need an executor double). List the helper and type-hint edits in both files by line. Correct "17" to 16 and "unchanged" to "test bodies unchanged; helpers edited as listed". Carry this into §H 5.4, the edited-files list and §M S5R-1. |
| **F11-2** | MINOR | §C.6 245-254; §D 307, 318 | The table calls the four states "exhaustive" but does not make them exclusive. Example: the latest result is `waiting(authority-date)` from a released intent I1, and a kept intent I2 has no result after a crash. Both `waiting` and `outcome-unknown` then apply. Whether a waiting result written at step c (transient, or `concurrent_modification`) records `intent_id` is not specified. | State a precedence (for example, a kept intent not referenced by the latest result gives `outcome-unknown`, ahead of `waiting`). State whether step-c results always carry `intent_id`. Add a test for the overlap case in 5.5. |
| **F11-3** | MINOR | §C.7 283-293; §C.2 148; §F 375 | A transient error in the holdings re-validation read, or in any own-store read, fails the run, but no `RunFailureReason` value covers it. `unexpected-exception` is "non-transient"; `own-store-failure` is writes only. | Widen `own-store-failure` to "an own-store read or write failed (including the re-validation read)", or name the value used. Make §F 375 state that the run ends `failed (<value>)` and the exception propagates. |
| **F11-4** | MINOR | §C.7 295; 287-288 | The mapping is many-to-one, not one-to-one. `idempotency-key-conflict` refines the parent's "failed (integrity)" (S5P-1). The parent's "unreachable" rows are filed under `integrity`. | Rephrase as "every parent §6.2 row or S5V-1/S5V-6 case maps to exactly one value", and disclose the two relabelings explicitly (or keep `integrity` for `idempotency_key_conflict`). |
| **F11-5** | MINOR | §B 90; §G 437; risk table 552 | `MembershipThroughRoutingTest.php:618-628` (PBDIGIT-429, `68ffd42f4`) already runs S-4 over the routed `MemberRepositoryPort` on PostgreSQL, with a fake authority and the handler built by hand. | Narrow the claim to the first container-resolved S-4 handler with the real C-2 binding, in the Organisation import harness. Cite the PBDIGIT-429 test as evidence relevant to the routed-ledger stop condition (it is a different harness, `MembershipPostgresTestCase`). |
| **F11-6** | MINOR | §C.2 150-159; §F | A failure of the final `end(completed | completed-with-waiting)` is not specified. It is not the lost-CAS case. Is it an own-store failure with `end(failed)` attempted, `ImportLockLost`, or a plain propagation? | State the treatment and add an executor test. |
| **F11-7** | MINOR | §D 307, 320-325 | S5R-7 asked for CHECKs on result **and reason** values. `reason` is unconstrained. | Add a format CHECK on `reason` (for example, S-4's snake_case or kebab strings, bounded length), or state why none is applied. |
| **F11-8** | OBSERVATION | §J 523; §M S5R-1 | D-489 Q-A names two assertions. The other two named tests come from the S5G-7 completion, not from Q-A. | Attribute them accordingly. |
| **F11-9** | OBSERVATION | §C.2 133; `PreCheckResult.php:19` | The re-validation wording does not exclude rows already final. The docblock's "no run is opened (G3)" and its signature line are also affected by the 5.4 edit. | Add "whose latest result is not final" to step 1. Name line 19 and the signature line in the 5.4 docblock edit. |
| **F11-10** | OBSERVATION | §B 90 | Line citation off by one (the insert is at :90, not :89). | Optional. |

## 9 Questions for the Principal

1. **F11-1 scope:** the complete Step 4 edit set now covers a third unit test and the helper and type-hint edits in both test files. Is that accepted under S5G-7 ("subject to a complete list") when Rev 1.2's text is approved, or does the Principal want it recorded explicitly as an extension of Q-A? This is the only item I see that touches a decided scope.

F11-2 … F11-10 are text corrections that Session A can make without a new decision. One exception is F11-4: if Session A keeps `idempotency-key-conflict` as a separate stored value rather than `integrity`, the Principal may wish to note that relabeling of a parent label.

## 10 Limitations

- I did not run the risk classifier (`npm run …`), any test or any PHP. Claims about runtime behaviour, such as the TypeErrors under `strict_types`, come from reading the code statically.
- I did not re-verify the parent plan's mapping tables against the S-4, S-3 and Identity enums beyond the lines cited.
- I did not read the full Rev 1 → Rev 1.1 diff line by line. I reviewed the removed lines and the full Rev 1.1 text.
- This was a focused check, not a full re-review of the design.

## 11 Confirmation

I changed no file in either tree. I made no git write, ran no tests, migrations, composer commands or scripts, and did not read `.env` or any secret. Every position above is a recommendation; the decisions are the Principal's.
