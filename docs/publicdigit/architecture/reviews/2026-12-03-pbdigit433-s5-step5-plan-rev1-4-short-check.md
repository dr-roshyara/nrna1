# Short check: S-5 Step 5 plan Rev 1.4 (PBDIGIT-433)

**Subject:** `docs/plans/20261203-1217-s5-step5-attested-import-execution-plan.md`, Rev 1.4 (`8d3621564`), compared with Rev 1.3 (`fbe0c1c84`) · **Reviewer:** fresh, independent, read-only · **Date:** 2026-12-03 · Line numbers refer to Rev 1.4.

## 1 Verdict

**ACCEPT WITH CORRECTIONS. Two text-only leftovers remain, and neither is a contradiction.**

Rev 1.4 follows the Principal's decision exactly. It states one lock-loss rule (§C.2 item 6, lines 192-194) and says the rule covers every `end(failed)` attempt, including the generic one. Under that rule:
- the executor throws a new `ImportLockLost`;
- the original exception is its `previous`;
- the secondary exception's message is carried in the new message;
- no further transition is attempted;
- the plan says openly that the secondary exception's own `previous` chain is not kept.

The rule fits the existing types. The plan adds no new type, value or vocabulary, and the commit changes only the plan.

What remains: one §G test bullet (453, F11-6) and one §H list (555) were not brought into line with F13-1 and F13-2. Both omit or mislabel something; neither contradicts the rule. Each is a one-line fix. Because §P marks F13-1 and F13-2 **closed**, those two lines should be fixed or §P qualified before approval.

## 2 F13 rows

| Id | Status | Evidence (Rev 1.4 lines) |
|---|---|---|
| F13-1 | **ADDRESSED, one leftover** | **Rule:** 192, explicitly "the generic one below included". **Final-end path:** 189 refers to the rule. **Generic path:** 196-199; the end throwing `ImportLockLost` goes to the rule, and "`ImportRunEndFailed` never carries a lost lock". **§E:** 408 qualified. **§F:** 422-425 add rows for lock loss, other throws, the second attempt's lost CAS (F12-6) and the executor's own exception (F12-4); 433 is qualified. **§G:** 457 (F12-6) and 458 (S5R-5) qualified. **§J:** 631 qualified. **Grep:** no line now routes a lost lock into `ImportRunEndFailed`. **Leftover:** §G F11-6 (453) still reads "one `end(failed, own-store-failure)`, then the original or `ImportRunEndFailed`". It leaves out the lock-loss outcome (F14-1). The §M S5R-5 row (692, "adopted: `ImportRunEndFailed`") is a historical traceability row and is acceptable. |
| F13-2 | **ADDRESSED, one leftover** | Body-edit wording at §B 107 and 117-118, §C.5 263, §G 467, §H 5.4 (both columns, 547), §M S5R-1 (688) and §O F12-2 (731). **Leftover:** §H's "Edited accepted files" list (555) still says "the helpers at :14, :62, :93, :159, :233" (F14-2). |
| F13-3 | **ADDRESSED** | 192: the secondary exception's message is carried. 194: its own `previous` chain is not kept, and this is accepted. This matches the Principal's wording. |
| F13-4 | **ADDRESSED** | 474, §G Report: "and the F12-1 case … → `outcome-unknown`". |
| F13-5 | **ADDRESSED** | 179: the sentence is limited to waiting results. The final-result case is judged unreachable from `RecordPersonHandler.php`:59-63, and the plan states the limit of that evidence. |
| F13-6 | **ADDRESSED** | §C.7 (337 in the diff): "Every other **exception** …; outcomes and refusals map through the tables above". |
| F13-7 | **ADDRESSED** | Line 27 no longer says "(this)". "(this)" now appears only at Rev 1.4 (33) and in the Progress list (675). |

## 3 Compatibility of the mechanism

**Compatible.** I checked it in the worktree at `674c1e241`, which has a clean status.

- **The class:** `Application/Import/Ports/ImportLockLost.php` is `final class ImportLockLost extends \RuntimeException` and has no constructor of its own. So `new ImportLockLost($message, 0, $original)` is valid. The secondary exception's message can go into `$message` through `getMessage()`. No change to the class is needed.
- **The existing usage:** `Infrastructure/Import/PostgresSessionImportLock.php`:76 and :85 use exactly the form `new ImportLockLost('…', 0, $e)`. The plan's line citations are accurate. A third `ImportLockLost` is thrown at :88, without a `previous`.
- **The classifier:** `Infrastructure/Import/SqlStateFailureClassifier.php`:27-31 is the first loop over the exception chain and returns `FailureClass::LockLost` on any `ImportLockLost`. The new exception is the head of its own chain, so it classifies as `LockLost` whatever the original was.
- **What is lost:** the secondary exception's `previous`, for example the `$e` from :76 or :85. The plan says so at 194.

The Principal's condition was "if technically inconsistent, stop and report". It is not inconsistent.

## 4 Regression checks

- **Only the plan changed:** `git show --stat 8d3621564` lists one file, the plan (+48/−23). The committed plan is byte-identical to the working copy (`cmp`).
- **D-489 and D-490:** the diff changes no S5G, Q-A … Q-E or D-490 decision text. The only header change appends the Rev 1.4 authorisation ("to be recorded as D-491").
- **Vocabulary:** the diff adds no `RowWaitingReason` or `RunFailureReason` value and does not change the `reason` CHECK text. The compatibility bullet ends "No new type and no new vocabulary".
- **No implementation authorised:** the header (3) still says "Nothing in this plan is authorised for implementation". The next action (Progress) is only a short check.
- **No verification claimed:** §P ends "Nothing here claims PostgreSQL behaviour or implementation correctness has been demonstrated." I found no new claim that anything was verified.

## 5 Findings

| Id | Severity | Location | Correction (text only) |
|---|---|---|---|
| **F14-1** | MINOR (text) | §G executor tests, F11-6 bullet (453) | It reads "then the original or `ImportRunEndFailed`". Align it with §F 433: "success or lost CAS → the original; `ImportLockLost` → a new `ImportLockLost` (the lock-loss rule); anything else → `ImportRunEndFailed`". Alternatively, cite the lock-loss rule. |
| **F14-2** | OBSERVATION | §H "Edited accepted files" (555) | Replace "the helpers at :14, :62, :93, :159, :233" with "the helpers at :14, :62, :93 and the closure return types inside two test bodies at :159 and :233". Add 555 to the "Where" column of §P F13-2 and §O F12-2. |

No new design question arises.

## 6 Limitations

- I read the Rev 1.3→1.4 diff and grepped the whole plan for `ImportRunEndFailed`, `end(failed`, `:159`/`:233`, "helpers" and "(this)". I read §C.2 items 5-6, §G executor tests and §H's edited-file list in full. I did not re-read the rest of the plan.
- I checked compatibility by reading the code only. I ran no PHP or tests.
- I did not re-verify the earlier §M, §N and §O dispositions, apart from the rows Rev 1.4 touched.

## 7 Confirmation

I changed no file in either tree. I made no git write and ran no tests, migrations or writing scripts. I did not read `.env`. The only side effect was the tool harness saving one large diff output to its own tool-results directory. Everything above is a recommendation; the decisions are the Principal's.
