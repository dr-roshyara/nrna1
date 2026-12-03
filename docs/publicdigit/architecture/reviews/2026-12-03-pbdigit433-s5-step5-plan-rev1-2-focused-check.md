# Focused check: S-5 Step 5 plan Rev 1.2 (PBDIGIT-433)

**Subject:** `docs/plans/20261203-1217-s5-step5-attested-import-execution-plan.md`, Rev 1.2 (`a6e2a754b`); compared with Rev 1.1 (`b4754f0cb`) · **Reviewer:** fresh, independent, read-only · **Date:** 2026-12-03

## 1 Verdict

**ACCEPT WITH CORRECTIONS.** Rev 1.2 answers all ten findings from the Rev 1.1 check. It fully addresses F11-1, F11-2, F11-3, F11-4, F11-5, F11-7, F11-9 and F11-10, and it addresses F11-6 and F11-8 with small leftovers. It follows the Principal's 2026-12-03 decisions. It adds no reason value; §C.7's values are unchanged from Rev 1.1. It changed only the plan file. It does not authorise implementation and does not claim any PostgreSQL behaviour as verified. Every new line reference I checked is correct against the worktree at `674c1e241`. The proposed `reason` CHECK `^[a-z][a-z0-9_-]{0,63}$` accepts every S-4, S-3 and authority string I found; the longest is 51 characters.

Some text still needs correcting:
- Two statements about kept intents are not true for a row that has a kept intent and gets a waiting result at step a or b (F12-1).
- "Test bodies unchanged" is not literally true for two PostgreSQL tests (F12-2).
- Two places still say "four" tests (F12-3).
- Rev 1.2 narrowed `unexpected-exception` to external calls. That leaves non-transient failures inside the executor itself without a value, which contradicts "every reachable failure has a value" (F12-4).
- §E was not updated for own-store reads (F12-5).

All of these are text corrections. None needs a redesign.

## 2 Baseline verified

- **`a6e2a754b`:** `git show --stat` lists one file, the plan (+110/−46).
- **No later edits:** no commit after `a6e2a754b` touches the plan, so the reviewed text is the committed Rev 1.2.
- **S-5 worktree:** `../nrna1-s5` is at HEAD `674c1e241166b358daeb2ab3f04ea82bc2323a87`, and `git status --short` is empty.
- **D-489:** the register row is at `…mandates-conventions.md:3028`. Its Q-A names only the unit `:273-279` and PostgreSQL `:104-111` assertions. Rev 1.2 keeps that meaning (§J line 567).
- **Earlier findings:** §M S5R-1 … S5R-16 are all still present (lines 659-680). The only changed row is S5R-1 (line 663), which is updated for F11-1 and F11-8. I found no regression in §M.

## 3 §N row by row

| Id | Rev 1.2 evidence (plan lines) | My status | Is §N's status justified? |
|---|---|---|---|
| F11-1 | Three pass-reaching unit tests named (98); "16 unit and 11 PostgreSQL" (101); helper and type-hint edits by line (102-113); the stale-runs test with its body unchanged (147); §C.5 249; §G 447; §H 5.4 527; edited-file list 535; §M 663 | **ADDRESSED** | Yes: "condition, met at 5.4". Two wording issues: `:159` and `:233` sit inside test bodies, not in helpers (F12-2), and two places still say "four" (F12-3). |
| F11-2 | Precedence table, first match wins (271-278); worked example (280); every step-c result carries `intent_id` (281); overlap test (282, 454) | **ADDRESSED** | Yes. But line 281 ("no intent exists yet at a/b") and line 173 are wrong for kept-intent rows (F12-1). |
| F11-3 | §C.2 item 5 (169); `own-store-failure` widened (320); "every reachable failure has a value" (323); §F 413-414; §G 435 | **ADDRESSED** | Yes. §E 392 still says "write" only (F12-5), and the narrowing at line 321 opens a new gap (F12-4). |
| F11-4 | "many-to-one, not one-to-one" (325); three relabelings disclosed (327-332) | **ADDRESSED** | Yes, "closed in the plan". |
| F11-5 | §B 94-95; §G 481; risk table 596 | **ADDRESSED** | Yes. The citations are correct (§5). |
| F11-6 | §C.2 item 6, lines 177-182; §F 415-416; §G 436 | **ADDRESSED, with two small gaps** | Mostly. A lost CAS on the second `end(failed)` is not stated, and an `ImportLockLost` thrown by that second end is wrapped, not propagated as a lock loss (F12-6). |
| F11-7 | §D 363; §G 461 | **ADDRESSED** | Yes. The format matches the actual vocabulary (§5). Lines 344 and 363 name the stored sources differently (F12-7). |
| F11-8 | Header 3; §C.1 142; §J 567; §M 663 | **ADDRESSED** | Yes. "Q-D: this Rev 1.1" (570) is a stale "this" (F12-8). |
| F11-9 | §C.1 137-140 (line 19, the signature and `passed()`); §C.2 154, 159; §F 417; §G 437 | **ADDRESSED** | Yes. In §G 437, the lock-proof clause is filed under the F11-9 label; it belongs to S5R-6 (F12-8). |
| F11-10 | §B 93 (":91 … :90") | **ADDRESSED** | Yes. |

## 4 Principal-decision fidelity

| Decision | Rev 1.2 | Assessment |
|---|---|---|
| Extra Step 4 test and helper edits fall under S5G-7, not Q-A; Q-A stays the G3 decision | Header 3, 142, 567, 663, 688 | **Followed exactly.** |
| A kept intent with no latest result is `outcome-unknown`, ahead of `waiting` | 271-280 | **Followed, and slightly broadened.** The trigger is "the latest result does not reference [the kept intent]". That covers no result at all, a result for an earlier released intent, or a result with no intent. It matches the F11-2 example the Principal was answering, but it is wider than the literal wording (see §8 Q1). |
| Every step-c waiting result identifies its `intent_id` | 281 | **Followed.** |
| Own-store reads covered as well as writes | 169, 320, 413-414, 435 | **Followed**, except the §E summary (F12-5). |
| Reason mappings described as many-to-one | 325-332 | **Followed.** |
| Lost lock distinguished from a failed final run-end write; no transition after lock loss | 177-182, 415-416 | **Followed.** Rev 1.2 also adds its own design choice: after a failed final end, it attempts one `end(failed, own-store-failure)`. That is a reasonable answer to "state the treatment" (see §8 Q2). |
| Database CHECK on the reason format, consistent with the vocabulary; no new business vocabulary | 363 | **Followed.** It is a format check only. No value was added to `RowResult`, `RowWaitingReason` or `RunFailureReason`; I checked the diff. |
| Routed PostgreSQL evidence claim corrected | 94-95, 481, 596 | **Followed.** |
| Already-final rows excluded from re-validation | 154, 417 | **Followed.** |

**Beyond the decisions:**
- Line 321 narrows `unexpected-exception` to "in an external call". Nobody asked for this, and it creates the gap in F12-4.
- Nothing else is added in substance.

## 5 Factual claims (worktree `674c1e241`)

| Claim (Rev 1.2 line) | Result |
|---|---|
| The unit file has 19 tests, and 3 reach a pass; the stale-runs test at :391-398 uses `stale = 2` (98, 447) | Correct (`grep -c 'public function test_'` = 19; :391-398 read) |
| The PostgreSQL file has 13 tests; 2 reach a pass at :103 and :239, with the pass asserted at :247 (99, 447) | Correct (13; `isPassed` only at :110 and :247) |
| Unit `:26` import; `:127-131` `handler()` with today's five-argument constructor; `:134` `assertRefusedAndRecorded(PreCheckResult …)` with 8 call sites (104-106) | Correct (the constructor is at handler `:39-45`; 8 call sites) |
| PostgreSQL `:14`, `:62`, `:93`, `:159`, `:233` (108-112) | Lines correct. **`:159` is in the body of `test_a_busy_knowledge_boundary…` (:154), and `:233` is in the body of `test_a_concurrent_attempt…` (:227). They are not shared helpers** (F12-2). |
| Step 4 tests that end before a pass use only accessors that `ImportExecutionResult` keeps (249) | Correct. `isPassed`, `attested` and `today` are used only in the pass-reaching tests (unit :277, :281, :319-320; PostgreSQL :110, :112, :247). |
| `PreCheckResult` docblock lines 19-20, and the `passed()` signature (137-140) | Correct (:19-20; `passed(AttestedPart, CalendarDate)` at :52) |
| `GovernanceAttestedMembershipAuthorityTest.php` insert at :90, hand-built handler at :91 (93, 481) | Correct |
| `MembershipThroughRoutingTest.php:618-628`, `app(MemberRepositoryPort::class)`, `FakeAuthority`, routed assertion at :178, `MembershipPostgresTestCase`, PBDIGIT-429, `68ffd42f4` (94, 481) | Correct (class at :73 extends `MembershipPostgresTestCase`; :178 asserts `RoutedMemberRepository`; the handler is built by hand at :621) |
| Every S-4, S-3 and authority string matches `^[a-z][a-z0-9_-]{0,63}$` (363) | **Correct.** I tested every value of the Domain `RefusalReason` and of `ApplicationRefusal`, the `PersonCommandOutcome` strings, the C-2 reason set (`AttestedMembershipAuthorityCheck.php:28-37`; `boundary-not-closed` from `KnowledgeState.php:17`) and the Membership adapter's own reasons (`not-record-attested-membership`, `competence-kind-not-recognised`, `no-reason-given`). There were 0 failures. Everything is lower-case ASCII, `_` for S-4 and `-` for the others. The longest is `superseded_scheduled_resignation_takes_effect_first` (51). |
| "`_` for S-4's refusal strings, `-` for authority reasons and S-3 outcomes" (363) | Correct |
| Every `RunFailureReason` value fits the runs CHECK (311) | Correct. The values did not change since Rev 1.1, which the earlier check verified. |

## 6 Internal consistency

- **Report precedence against §C.2 item 6 (173) and §D (281).** Parent §6.2 runs step a for every non-final Importable row, and step b when R is null. Only c0 is skipped when an intent exists (parent plan lines 207-211); Rev 1.2's §C.2 item 3 adopts this "exactly". So a row with a kept intent from an interrupted run can get a waiting result at a or b in a later run that ends normally, for example S-3 `store-unavailable`. By line 281 that result carries no `intent_id`, so by precedence 1 the row is `outcome-unknown`. That is a conservative and truthful state. But it contradicts line 173 ("cannot remain after a run that ends normally") and line 281's reason ("no intent exists for them yet"). Line 155 ("proceeds straight to step c") applies only to the re-validation exception, which makes this harder to see (F12-1).
- **Own-store failure:** §C.2 169, §C.7 320, §F 409/413-414 and §G 435 agree with each other. §E 392 says "an own-store write failure" only (F12-5).
- **F11-6 against S5R-5 and `ImportRunEndFailed`:**
  - It agrees that no `end` follows `ImportLockLost` (177, 179, 407).
  - `ImportRunEndFailed` is reused, and no new exception type is added.
  - Two cases are open (F12-6):
    - a lost CAS on the second `end(failed)` after a failed final end (180 is silent; 184 covers only the generic path);
    - an `ImportLockLost` thrown by any `end(failed)` attempt (180, 185) becomes the `endFailure` of `ImportRunEndFailed`. No transition follows it, so the Principal's rule holds, but a caller checking for `ImportLockLost` would not see it.
- **Leftover stale text:**
  - "17 + 11" and "one-to-one" survive only where they are quoted as corrected wording (447, 325).
  - Two places still say "four": the stop condition at 577 ("a Step 4 test beyond the four named in §C.1") and the risk table at 595 ("the four tests named"). §C.1 now names five tests (F12-3).
  - Q-D and Q-E at 570-571 say "this Rev 1.1" (F12-8).
- **Risk tier:** Rev 1.2 adds no production path. The test helpers are R0. The Rev 1.1 reclassification (640) still covers the list, though Rev 1.2 does not say so. I did not re-run the classifier.
- **Authorisation and verification:** no text authorises implementation (3, 520, 653). No text claims PostgreSQL behaviour as verified (381, 680, 699).

## 7 Findings register

| Id | Severity | Location | Evidence | Correction (text) |
|---|---|---|---|---|
| **F12-1** | MINOR | §C.2 item 6 (173); §C.6 (281) | Parent §6.2 runs step a, and step b when R is null, for every non-final row, including one with a kept intent. A transient or waiting answer there writes a result without `intent_id`, so the row reports `outcome-unknown` after a normally ended run. | Qualify line 173: such a row can remain when its kept intent was not resent because the row waited at a or b. Qualify line 281: results at a and b carry no `intent_id`, even when a kept intent exists, so precedence 1 keeps the row `outcome-unknown`. Add this case to the 5.5 report tests. No design change. |
| **F12-2** | MINOR | §B 101; §H 5.4 acceptance (527); §M S5R-1 (663) | `:159` and `:233` are closure return types inside two test bodies (:154, :227), not shared helpers. As written, "the other 16 + 11 Step 4 test bodies unchanged" would fail at 5.4. | Say: "bodies unchanged except the closure return types at PostgreSQL :159 and :233 (listed in §B)". |
| **F12-3** | MINOR | §J stop conditions (577); risks (595) | Both still say "four" tests. §C.1 and §B now name five tests plus helper edits. | Change both to "the tests and helper edits named in §B and §C.1". |
| **F12-4** | MINOR | §C.7 321, 323 | `unexpected-exception` is now limited to "in an external call". A non-transient exception raised by the executor's own code is neither an external call nor an own-store operation, so it has no value. Examples: a Domain `RowIntent` constructor rejecting a value, or a programming error. That contradicts "every reachable failure has a value". | Restore "any other non-transient exception (S5V-1)", or name the value used for executor-internal failures. |
| **F12-5** | MINOR | §E 392 | The summary still reads "an own-store write failure". It omits the reads and the failed final `end`. | Change to "an own-store read or write failure (including the final `end`)" and refer to §C.2 item 6. |
| **F12-6** | OBSERVATION | §C.2 180, 185; §F 416 | Two cases are unstated: (a) the second `end(failed, own-store-failure)` loses its CAS; (b) any `end(failed)` attempt throws `ImportLockLost`, which then becomes `ImportRunEndFailed.endFailure`. | State (a) like line 184 (the original propagates). For (b), either accept the wrapping explicitly, or let `ImportLockLost` propagate with the original as context. Pin whichever is chosen in a 5.3 test. |
| **F12-7** | OBSERVATION | §D 344 vs 363 | Line 344 says `reason` holds "S-4's refusal or authority string". Line 363 also names S-3 and Identity outcomes. | Make 344 name the same sources as 363. |
| **F12-8** | OBSERVATION | §J 570-571; §G 437; header 3 | Q-D and Q-E say "this Rev 1.1". In §G 437, the lock-proof clause sits under the F11-9 label (it belongs to S5R-6). The Principal's 2026-12-03 decision has no register id; there is no `\| D-490 \|` row. | Say "Rev 1.1"; relabel the clause S5R-6. Whether to register the decision is the Principal's choice (§8 Q3). |

## 8 Questions for the Principal

1. **The outcome-unknown trigger (F11-2):** Rev 1.2 classifies a row as `outcome-unknown` whenever the latest result does not reference the kept intent. That is wider than the literal wording "a kept intent with no latest result", but it is what the overlap example requires. Is this reading accepted?
2. **The failed final `end` (F11-6):** Rev 1.2 decides that after a non-lock failure of `end(completed …)`, the executor attempts one `end(failed, own-store-failure)`. This is a design choice the plan makes itself; I see no conflict with S5R-5. Is it accepted, together with the F12-6 clarification?
3. **Recording the decision:** should the 2026-12-03 decision that authorised Rev 1.2 (the S5G-7 attribution and the listed corrections) get a register row, or is citing it in the plan header and §N enough?

F12-1 … F12-8 are text corrections that need no new decision.

## 9 Limitations

- I ran no tests, no PHP and no classifier. TypeError and runtime claims come from reading the code statically.
- I tested the regex with `awk`'s ERE, not PostgreSQL's regex engine. Locale or collation effects on `[a-z]` in PostgreSQL are not verified. The planned 5.1 tests (upper-case refused) would cover this.
- I collected vocabulary strings from the enums and the files named. A reason produced dynamically elsewhere could have been missed.
- I did not re-verify the parent §6.2 mapping tables in full, or the §M rows other than S5R-1.
- I relied on the Rev 1.1 check for the line anchors `:273-283` and `:309-323`, and confirmed only :273 and :319-320.

## 10 Confirmation

I changed no file in either tree. I made no git write, ran no tests, migrations, composer commands or writing scripts, and did not read `.env` or any secret. Every position above is a recommendation; the decisions are the Principal's.
