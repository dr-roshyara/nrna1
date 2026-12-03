# Focused check: S-5 Step 5 plan Rev 1.3 (PBDIGIT-433)

**Subject:** `docs/plans/20261203-1217-s5-step5-attested-import-execution-plan.md`, Rev 1.3 (`fbe0c1c84`), compared with Rev 1.2 (`a6e2a754b`) · **Reviewer:** fresh, independent, read-only · **Date:** 2026-12-03

## 1 Verdict

**ACCEPT WITH CORRECTIONS.**

Rev 1.3 follows D-490 (1) and the Principal's instruction on every point of substance:
- It adopts the broader `outcome-unknown` trigger and explains that steps a and b write results without an `intent_id`. It adds the 5.5 test for this case.
- It restores `unexpected-exception` to cover any other non-transient exception, including the executor's own code.
- It corrects the §E flow summary.
- It accepts one `end(failed, own-store-failure)` attempt after a failed final end, and defines what happens when that attempt loses its CAS or loses the lock.
- It keeps the reason vocabulary and the format-only CHECK, and adds no business reason.

The commit is text-only and touches only the plan file. Nothing in it authorises implementation or claims PostgreSQL behaviour as verified.

The corrections are text only. Two matter:
- **F13-1:** the new rule "a lock lost in any `end(failed)` attempt → `ImportLockLost`, never `ImportRunEndFailed`" is stated in §C.2 item 6 and §G F12-6. Five other places still say, without qualification, that a throwing `end(failed)` becomes `ImportRunEndFailed`: §C.2 line 193, §E 402, §F 416 and 424, §G S5R-5 449, and §J 622. One of them (§G 449) contradicts the line just above it. That text describes exactly the "lock loss treated as an ordinary store failure" that D-490 forbids.
- **F13-2:** the F12-2 correction was applied in §B and in the §H 5.4 acceptance column only. §C.5 257, §G 458 and §M S5R-1 677 still say the 11 PostgreSQL bodies stay unchanged. §O marks F12-2 **closed**, which is not yet justified.

No redesign is needed.

## 2 Baseline verified

- **Text-only commit:** `git show --stat fbe0c1c84` lists one file, the plan (+52/−23). The committed plan is byte-identical to the working copy at the current HEAD (`cmp`). No later commit touches it.
- **S-5 worktree:** `../nrna1-s5` HEAD is `674c1e241`, and `git status --short` is empty.
- **D-490:** the register row is at `…mandates-conventions.md:3034`, added by `e55048a8b`. That commit came after `fbe0c1c84`, and the row cites "Rev 1.3: `fbe0c1c84`". The plan therefore cites D-490 for an instruction the Principal had already given; the register row came after. This is not a defect.
- **D-489:** the row is at :3028. The diff changes no S5G, Q-A, Q-B or Q-C decision text. Only the Q-D and Q-E wording changed: "this Rev 1.1" became "Rev 1.1" (581-582). D-489 is preserved.
- **§M (S5R) and §N (F11):** no row changed in Rev 1.3. No regression, apart from the F12-2 leftover in the S5R-1 row (F13-2).

## 3 §O row by row

| Id | Rev 1.3 evidence (plan lines) | My status | Is §O's status justified? |
|---|---|---|---|
| F12-1 | §C.2 item 6 (176): a row can remain `outcome-unknown` after a normal run, with the reason; §C.6 (289): results at a/b and `changed-since-attestation` carry no `intent_id` "even when a kept intent exists"; 5.5 test added (290) | **ADDRESSED** | Yes ("condition, met at 5.5"). Two leftovers: §G's Report bullet (465) does not list the new case (F13-4), and "until a later run resends the intent" (176) holds only for waiting results (F13-5). |
| F12-2 | §B 104, 114-115; §H 5.4 acceptance (538) | **PARTLY** | **No.** §C.5 257, §G 458 and §M S5R-1 677 still say the 11 PostgreSQL bodies stay unchanged and only helpers change. §H 5.4's test column still calls `:159` and `:233` "the helpers" (F13-2). The Rev 1.2 check named §M S5R-1 as a location. |
| F12-3 | §J stop condition 588; risk table 606 | **ADDRESSED** | Yes. The remaining "four" occurrences (465, 539 "four report states"; 616 "four places") are unrelated and correct. |
| F12-4 | §C.7 329, 331; §G 447 | **ADDRESSED** | Yes ("condition, met at 5.3"). Not restricted to external calls; it matches D-490. Small wording issue at 331 (F13-6). |
| F12-5 | §E 400 | **ADDRESSED** | Yes. |
| F12-6 | §C.2 184-190; §G 448 | **ADDRESSED in §C.2 item 6 and §G F12-6; contradicted elsewhere** | Only partly. The "condition" status is right, but the generic path and the §E, §F, §G S5R-5 and §J text were not updated (F13-1). |
| F12-7 | §D 352 and 371 now name S-4, S-3 and Identity strings | **ADDRESSED** | Yes. |
| F12-8 | Q-D/Q-E 581-582; §G 446 relabelled S5R-6; header 3 cites D-490 | **ADDRESSED** | Yes. A new stale "(this)" remains at the Rev 1.2 history line 27 (F13-7). |

## 4 Fidelity to D-490 and the instruction

| Instruction element | Rev 1.3 | Assessment |
|---|---|---|
| A saved intent with no corresponding latest result stays `outcome-unknown` | §C.6 precedence 1 (unchanged) + 289 | Followed |
| A saved-intent row can still get a waiting result at a or b | 176 | Followed |
| Results at a or b carry no intent id, even with a kept intent | 289 | Followed |
| Include the case in the 5.5 report tests | 290 (§C.6) | Followed; not mirrored in §G 465 (F13-4) |
| `:159` and `:233` are inside test bodies | 104, 114-115, 538 | Partly; stale elsewhere (F13-2) |
| Correct every "four" | 588, 606 | Followed |
| A reason for any other non-transient exception, including the executor's own; not limited to external calls | 329, 331, 447 | Followed |
| Flow summary covers own-store reads, writes and the final end | 400 | Followed |
| One extra `end(failed, own-store-failure)` attempt after a failed final run-end write | 183-187 | Followed |
| The second attempt's CAS failure and lock loss defined explicitly | 185, 186, 189 | Followed in §C.2 item 6; contradicted elsewhere (F13-1) |
| No further transition after a lost lock | 180, 182, 185, 189 | Followed |
| A lost lock is never an ordinary store failure | 189 | Followed in §C.2 item 6; 193, 402, 416, 424, 449 and 622 still route it into `ImportRunEndFailed` (F13-1) |
| Reason vocabulary unchanged; CHECK format-only; no invented business reasons | §C.7 unchanged apart from the 329 source text; 371 | Followed. I checked the diff: no value was added. |

**Added beyond D-490 and the instruction (design choices the plan makes itself):**

1. **The mechanism:** the executor throws a *new* `ImportLockLost` whose message records "lost while recording a failure" and whose `getPrevious()` is the original exception (189). The instruction asked for the behaviour to be defined; this mechanism is the plan's own choice.
   - **Possible:** `ImportLockLost` is `final class … extends \RuntimeException` with no constructor of its own (`Ports/ImportLockLost.php`). The `($message, 0, $previous)` form is already used at `PostgresSessionImportLock.php:76` and `:85`.
   - **Consistent with the existing classifier:** `SqlStateFailureClassifier.php:27-31` checks for `ImportLockLost` anywhere in the chain first. The new exception therefore classifies as `LockLost`. It also stops the original's own class, such as `ImportStoreIntegrityFailure` or SQLSTATE 08, from deciding the class. That fits "never an ordinary store failure".
   - **Consistent with the type's docblock:** "nothing protected ran". The `end(failed)` attempt never ran because the proof failed.
2. **The scope widened from "the second attempt" to "any `end(failed)` attempt"** (189, 448), so it also covers the generic `end(failed, <reason>)` path. This is consistent with "never an ordinary store failure", but it is broader than the instruction's literal scope. The rest of the text was not aligned with it (F13-1).
3. **The secondary exception is not fully kept.** The `ImportLockLost` thrown by `protect` during the end attempt is replaced, so its message and its `previous`, for example the class-08 cause from `PostgresSessionImportLock.php:76/85`, are discarded. Rev 1.2's principle "neither exception is ever swallowed" (193) now holds for `ImportRunEndFailed` only. Rev 1.3 says only "the original is kept" (189) (F13-3).

No transition after lock loss: all of Rev 1.3's new text respects it.

## 5 Consistency and completeness of the failure mapping

**Stale strings searched:**
- **"four":** no stale occurrence.
- **"this Rev 1.1":** none left. Line 27 still reads "Rev 1.2 (this)" (F13-7).
- **"in an external call":** remaining uses (173, 331, 399, 418, 441) refer correctly to transient handling; none restricts `unexpected-exception`.
- **"cannot remain after":** gone.
- **Authorisation:** 3, 531 and 667 authorise nothing.
- **Verification claims:** 389, 694, 713 and 728 disclaim PostgreSQL verification; I found no claim that it was verified.

**Contradictions on `end(failed)` throwing (F13-1):** §C.2 lines 186 and 189 and §G 448 (lock loss → `ImportLockLost`) disagree with:
- §C.2 193 (generic path, unqualified);
- §E 402;
- §F 416 ("`end(failed)` itself throws → `ImportRunEndFailed`");
- §F 424 (the final end's other failure: "the original propagates, or `ImportRunEndFailed`", with no CAS or lock case);
- §G 449 (S5R-5, unqualified, directly below 448);
- §J 622.

§F also has no row for F12-4 or F12-6.

**Is every reachable failure mapped to exactly one value or to lock loss? Yes, with the precedence implied:**
- A transient error in an external call → waiting value. If the lock proof that follows fails → lock-loss path.
- An outcome or refusal of an external call → one §C.7 value (unchanged tables).
- A non-transient external exception, or an executor-internal exception → `unexpected-exception`.
- Any own-store read or write → `own-store-failure`.
- `ImportLockLost` from any `protect` → the lock-loss path, which the classifier's chain-first rule gives precedence over every other class.

One realistic path ends on the lock-loss path in practice:
1. An own-store or final-end failure with SQLSTATE 08 is first handled as `own-store-failure`.
2. The `end(failed)` attempt then fails its proof, because `beginTransaction` fails or a new session does not hold the lock (`PostgresSessionImportLock.php:73-88`).
3. Under Rev 1.3, that becomes `ImportLockLost` with the original as `previous`.

This holds together, and it is an argument for the 189 design.

Not mapped by name: `protect`'s post-operation `LogicException` (`PostgresSessionImportLock.php:103`; backend or transaction changed). For an own-store operation it falls under `own-store-failure`; for the no-op lock proof, under `unexpected-exception`. Either way it has a value. I found no failure with two values.

**F13-6 (wording):** 331 says "Every other failure maps to `own-store-failure` … or `unexpected-exception`". Read literally, that omits `integrity`, `idempotency-key-conflict`, `conflicting-attestations`, `attestation-contradicts-pre-check` and `unlisted-answer`.

**F13-5 (`outcome-unknown` permanence):** a kept-intent row could receive a *final* result without an intent id, for example step a `member-number-held-by-another-record` → `changed-since-attestation` (parent plan :242). It would then:
- stay `outcome-unknown` for good, because §C.2 item 2 iterates only non-final rows;
- leave the run able to show `completed`.

This contradicts "until a later run resends" (176). Static reading suggests the path is unreachable: `RecordPersonHandler.php:59-63` looks the recording key up first and returns `AlreadyRecorded`, and a kept intent implies that step a has already recorded the person. The plan does not say so.

## 6 Findings register

| Id | Severity | Location | Evidence | Correction (text) |
|---|---|---|---|---|
| **F13-1** | MINOR | §C.2 193; §E 402; §F 416, 424; §G 449; §J 622 | These say that a throwing `end(failed)` becomes `ImportRunEndFailed`, without excepting `ImportLockLost`. That contradicts 186, 189 and 448, and D-490's "a lost lock is never treated as an ordinary store failure". §G 449 sits directly under 448. | Qualify each: "throws anything other than `ImportLockLost` → `ImportRunEndFailed`; `ImportLockLost` → §C.2 item 6 (a new `ImportLockLost`, previous = the original)". Add §F rows for F12-6 (second-attempt lost CAS; lock loss in any `end(failed)`) and F12-4. Bring §F 424 and §G 444 in line with 184-187. Optionally move 189 out of the final-end sub-list so that it visibly governs the generic path too. |
| **F13-2** | MINOR | §C.5 257; §G 458; §M S5R-1 677; §H 5.4 test column 538 | These still say the 11 PostgreSQL bodies stay unchanged and only helpers change, or list `:159` and `:233` as "the helpers". The worktree confirms `:159` is inside `test_a_busy_knowledge_boundary…` (:154) and `:233` is inside `test_a_concurrent_attempt…` (:227). | Use the 104 wording in all four places. Change §O F12-2 to list them; its status is "closed" only after that. |
| **F13-3** | OBSERVATION | §C.2 189 | The `ImportLockLost` thrown by the end attempt, and its cause chain, are discarded when the new `ImportLockLost` is thrown. Only the original is kept. | Either state that the new message carries the secondary's message (text only; no new type and no change to the `final` port class), or record the loss of that diagnostic explicitly as accepted. |
| **F13-4** | OBSERVATION | §G Report 465 | The F12-1 case is listed in §C.6 290 but not in §G's report test list. | Add it. |
| **F13-5** | OBSERVATION | §C.2 176; §C.6 289 | "Until a later run resends the intent" is true only for waiting results. A final result without an `intent_id` on a kept-intent row would leave the row `outcome-unknown` for good. That path appears unreachable (`RecordPersonHandler.php:59-63`, recording key first). | State that a kept-intent row's a/b outcomes are waiting results or a run failure, citing that order; or state what happens in the final case. |
| **F13-6** | OBSERVATION | §C.7 331 | "Every other failure maps to `own-store-failure` … or `unexpected-exception`" omits the outcome-derived values. | Say "every other *exception*". |
| **F13-7** | OBSERVATION | Revision history 27 | "Rev 1.2 (this)" is stale now that Rev 1.3 (30) is "(this)". | Drop "(this)" at 27. |

## 7 Questions for the Principal

1. **The 189 mechanism (§4 items 1-2):** do you accept a new `ImportLockLost` with the original as `previous`, applied to *any* `end(failed)` attempt and not only the second one? It is consistent with D-490 and with the classifier's chain-first rule, but it is a design choice the plan makes itself.
2. **F13-3:** is the loss of the secondary lock-loss exception's own cause acceptable, or should its message be carried?

F13-1, F13-2 and F13-4 … F13-7 are text corrections that need no new decision.

## 8 Limitations

- I ran no tests, no PHP and no classifier. The exception-chain and classification claims come from reading `SqlStateFailureClassifier.php`, `PostgresSessionImportLock.php` and `ImportLock.php` statically.
- I did not re-verify the parent §6.2 tables, the §C.7 mapping against S-4, S-3 and Identity, or the regex vocabulary; I relied on the Rev 1.2 check for those.
- I read only the §M, §N and §O rows touched by Rev 1.3 in detail.
- The reachability judgement in F13-5 rests on `RecordPersonHandler.php` alone. I did not check whether a person record can be removed or its number changed between runs.
- I did not check the handler's behaviour when `open(Running)` fails with an exception other than `ImportLockLost`. That is Step 4/5.4 scope, which Rev 1.3 does not change.

## 9 Confirmation

I changed no file in either tree. I made no git write and ran no tests, migrations, composer commands or writing scripts. I did not read `.env` or any secret. The only side effect was the tool harness saving one diff output to its own tool-results directory. Every position above is a recommendation; the decisions are the Principal's.
