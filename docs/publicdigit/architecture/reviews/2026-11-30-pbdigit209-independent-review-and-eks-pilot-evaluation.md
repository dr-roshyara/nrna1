## Independent review of PBDIGIT-209 (fix in cad6ec552) and the EKS pilot evidence

I stayed read-only. I changed no files and made no commits. I ran tests only with `php artisan test --env=testing --filter=…`. I also listed event listeners with `artisan tinker/event:list --env=testing`, which does not touch the database. I read no .env files, storage, or the forbidden KnowledgeOS folder.

---

# A. The fix — verdict: **ACCEPT WITH CONDITIONS**

### Facts I verified myself
- **Scope.** cad6ec552 changes 9 files: the migration, the listener, the service, the guide plus one index row, the new test, the plan and the pilot files. It changes no existing test file and nothing unrelated. The model and `EventServiceProvider` are untouched.
- **Code against the decisions:**
  - Q1: an additive migration with `currency char(3) default EUR`, `payment_reference`, and `income_id` with an index and no FK. It uses `hasColumn` guards and a reversible `down()`.
  - The service fails closed before the transaction (`AuthenticationException`), so `recorded_by` can no longer take an organisation id.
  - The listener writes `user_id => null`.
  - The legacy `MembershipFeePaid` event is kept (Q3), `'EUR'` is untouched (Q7), and there is no manifest entry (Q4).
  - All of this matches §8a.
- **Test re-run (the 5 payment classes):** 30 pass, 4 fail. That is exactly what is claimed:
  - 2 × `members_fees_status_check` (SQLSTATE 23514) in `MembershipPaymentServiceTest`, the PBDIGIT-322 cases excluded under Q6.
  - `MemberPaymentIntegrationTest::test_event_listener_creates_income_record` fails with 22P02. The UUID is written by the test's own closure at `tests/Feature/Finance/MemberPaymentIntegrationTest.php:152-165`, as stated (Q9).
  - `test_concurrent_payment_prevents_duplicate_income_records`: "Failed asserting that 3 matches expected 1" (Q8).
- **Neighbouring filter** (`Payment|Income|Finance|FeeStatus|MembershipFee|FeePaid`): 34 failed, the same number as claimed. I could not check "0 new / 30 fixed" without checking out the baseline.
- **The developer guide** (`developer_guide/membership/47_…md`) is grounded: its snippet matches `app/Services/MembershipPaymentService.php`, and its test numbers match the plan.

### Findings
1. **Q8: the third registration is found, and it is wider than this story. Severity HIGH for deployability, outside 209's scope.**
   - **Cause.** `bootstrap/app.php:9` calls `->withEvents(discover: [])`. In `vendor/laravel/framework/.../Support/Providers/EventServiceProvider.php:168`, `static::$eventDiscoveryPaths ?: [app_path('Listeners')]` treats the empty array as false. The framework's own provider therefore auto-discovers `app/Listeners`. The app provider's `shouldDiscoverEvents(): false` only affects the app subclass (`:138`, `get_class($this) === __CLASS__`).
   - **Runtime evidence.** The listener dump for `App\Events\MembershipFeePaid` shows `CreateIncomeForMembershipFee` 3 times (from `$listen`, from `Event::listen` at `:84`, and from discovery) and `RecalculateMemberFeeStatus` **2 times**. The implementer did not record the second one.
   - **It is platform-wide.** `Login → RecordLastLoginTimestamp` and `Registered → CreateUserOrganisationRole` are each registered twice as well.
   - **Effect.** Each payment creates 3 `Income` rows, and `income_id` points only to the last one.
   - **Context.** Before this fix no payment succeeded, so the overstatement could not happen. Once the migration is authorised and applied, Finance income for membership fees is overstated ×3.
   - **Condition:** resolve Q8 (a backlog item) **before** the migration is authorised for any environment where real payments are recorded. Raise a separate platform story for the `discover: []` fallback.
2. **MEDIUM: an unrecorded deviation from plan R2.**
   - Plan task R2 said to assert "exactly one `Income` row … and `membership_payments.income_id` set (only if Q5 includes the listener)". Q5 did take in the listener fix.
   - The new `MembershipFeePaymentBusinessStateTest` asserts nothing about Income or `income_id`. The plan's Progress section does not record this.
   - If the assertion had been kept, it would have failed on the ×3. Leaving it out is defensible under Q5's "only if it blocks the payment" rule, but it is an EP-02 deviation that must be stated.
   - **Remedy:** record the deviation in the plan and the guide, or add the assertion when Q8 is fixed.
3. **LOW: test-first cannot be checked from git.** The test and the code land in one commit. RED is shown only by plan prose, with no captured output. By reasoning it holds: the old schema lacked `currency`, and the old fallback would raise a foreign-key `QueryException`, not an `AuthenticationException`.
4. **LOW: the closing paperwork is incomplete or stale.**
   - The story file still reads "OPEN — Not authorised for implementation".
   - Guide 47, its index row and the plan status still say "not committed".
   - No backlog items exist for Q8, Q9 or the §9 list.
   - No session log or CONTEXT update.
   - The End-of-Commission checklist is therefore not closed. The implementer says this was left to the Principal.
5. **INFO: `incomes.user_id` is now always null for membership income.** This is documented. Finance loses the recorder there; it is kept on `membership_payments.recorded_by`. No regression, because no payment succeeded before.
6. **INFO: the migration is dated in the future** (`2026_12_01`, today is 2026-11-30). It is harmless for ordering.
7. **INFO: the story's business consequence is only partly repaired.** The legacy route still does not feed the domain `FeePaid` or the fee-paid projection. This is disclosed and follows the Principal's Q3 decision.

**Conditions for acceptance:** (a) record the Q8 backlog item and the hold "migration not authorised until Q8 is fixed"; (b) record the R2 deviation; (c) correct the story, guide and plan status and create the backlog items. Q9 is test drift and belongs to PBDIGIT-167/208.

---

# B. EKS pilot evaluation

## B1. Critical knowledge needs (my own list) and what EKS did for each

| # | Critical need (unmet → defect, boundary violation or unauthorised interpretation) | Where the answer lives | EKS contribution | Before the decision? |
|---|---|---|---|---|
| C1 | Root cause and the column shape is a PO decision | story | none | — |
| C2 | Existing tests' assertions limit the shape ("assertions unchanged") | tests | none | — |
| C3 | `recorded_by` is a foreign key to users; it must fail closed | story, migration | none | — |
| C4 | May legacy fee code be changed? (D-331 legacy freeze) | decision record :2129 | **direct knowledge, partial.** The extract **leaves out the "Allowed: security fixes; critical defect fixes; necessary maintenance" line.** The permission came only from reading the source. | yes (15:51:18Z; plan about 15:54Z) |
| C5 | Which "FeePaid"; no domain capability re-implemented in legacy code | code (A7) + D-331 | **direct, governance half only.** The implementer had found the two events by own search at 15:50:03Z, before the briefing. | yes |
| C6 | A second, canonical capability exists (`RecordFeePayment`, ES-005.4) | code | none. G-5 is only a generic "legacy outside code_path" note. | — |
| C7 | Production migration lock and no manifest entry by the engineer (D-288/D-289/D-254) | manifest, D-289 | **direct but redundant.** The implementer found the manifest gate at A5 (15:50:39Z), before the briefing. D-289 added "Membership not in production". | after own discovery |
| C8 | `incomes.user_id` bigint vs UUID rolls back every payment | code, runtime | none | — |
| C9 | Listener registered several times, so income is overstated (and its cause) | runtime, framework | none | — |
| C10 | `members_fees_status_check` / PBDIGIT-322 makes the AC unreachable | runtime | none | — |
| C11 | Which bounded context owns the legacy files | schema | **refusal** (briefing 1, `UNRESOLVED_PATH`) + **gap** G-5 | yes |
| C12 | Tenant isolation is kept (404 checks, `organisation_id`) | code | none specific. D-111 and D-164 are generic only. | — |
| C13 | R2 tier: EP-01 approval before implementation | classifier, EP | none (the classifier is a separate tool) | — |
| C14 | Is the route live in production, and so does Q8 become real harm? | D-289, D-331 "Not implied" | **direct, partial** (D-289) | yes |

**Recall:**
- Counted generously (answered or surfaced, partial counts): C4, C5, C7, C11, C14 = **5 of 14 (about 36%)**.
- Counted strictly (new, relevant, actionable, not redundant): **C4, plus part of C14 = about 1–2 of 14 (7–14%)**.
- EKS contributed nothing to the technical-defect needs (C1–C3, C6, C8–C10), which made up most of the risk.
- **Types of contribution:** 3 direct (two of them partial, one redundant), 1 refusal, 1–2 gap notes (G-5, and G-2 on how current D-289 is). **The single conflict (K-1) is about how to read authority, not about this task.** EKS raised no conflict on the real interpretive tension: PBDIGIT-415:47 reads D-331 as "correctness fixes need a decision", while D-331's text allows critical defect fixes. That tension is real, and the Principal's Q2 settled it.

**Noise:**
- Of 16 critical items, 2 were relevant (D-331, D-289), D-164 was marginal (used softly for D3), and **13 were irrelevant**: D-25, D-75, D-101, D-103, D-111, D-143, D-160, D-162, D-177, D-210, D-219, D-284, D-413.
- Of 6 gaps, G-2 and G-5 were relevant; G-1, G-4, G-6 and G-7 were not.
- This matches the implementer's count (11 named irrelevant, plus D-160/D-219 "not applicable").

**The implementer's logged needs, classed:**
- Critical: N1–N8, N10–N14, N19, N20 (15). **N10 and N11 were created by the briefing** (logged 15:51:34Z, the same second as A9b). They were not independent needs that existed before it, so counting them as EKS hits is partly circular.
- Not critical: N9, N15, N23 (EKS tooling meta), N16, N17, N18, N21, N22 (8).

**Critical needs the implementer never logged:**
- The double registration of `RecalculateMemberFeeStatus`, and the cause of the third Income listener (logged, but "not traced").
- The silent drop of the plan-R2 Income assertion.
- The PBDIGIT-415 reading of D-331.
- Whether the legacy route is live in production, and so whether Q8 is harm once deployable (touched only through D-289).
- The story-status and End-of-Commission obligations.

## B2. Integrity of the log
**Supports trust:**
- The log is truly append-only: the diff between 9aae0dd2b and cad6ec552 only adds lines.
- Its timestamps agree with the briefing files: "Run at" 15:51:07Z and 15:51:18Z, file times 15:51:08Z and 15:51:19Z. The briefing-1 refusal is logged at A9a, 15:51:18Z.

**Signs it was written after the fact or in batches:**
- N1, A1, N2, N3 and N4 share **one second** (15:49:04Z), and A1 answers N1 in that same second.
- These need/answer pairs share a second: N15/A15 (15:56:46), N19/A19 (17:04:19, recording a test run that happened earlier), A20/N21/A21 (17:05:37), N23/A23 (17:08:22, also the file's last write time).
- A14, a multi-file inferred analysis, is logged 15 s after N14.
- P1–P7 share one second; that is plausible as one paste.
- A1 cites story lines "1-80" for a 66-line file.

**Conclusion:** the log is contemporaneous only roughly, to the minute, and several entries are clearly written up after the work. The order relative to the briefing still looks credible.

## B3. The central claim: "D-331 was decisive, would not otherwise have been found"
- **Findability.** D-331 is not in the story, the code or the tests. It is findable with modest effort elsewhere:
  - `docs/publicdigit/backlog/PBDIGIT-415-…md:35,47` (cites D-331 by name)
  - `PBDIGIT-386-…md:25` ("G1-3 legacy freeze")
  - `developer_guide/frontend/07_vote_casting_specs.md:51`
  - the decision record itself
  - `.claude/CONTEXT.md`, which the commission barred

  "Would not otherwise have been found" is an untestable self-report. "Not findable" is false; "not findable from the story, code or tests" is true.
- **Did it change a decision? No implementation choice changed.**
  - D5 (repair the legacy path) is exactly the story's own scope, written 2026-10-01, before D-331 (2026-11-19).
  - The implementer had found the Q3 ambiguity on its own (A7) before the briefing.
  - The Principal's answers confirmed the defaults.
  - What D-331 did: it gave Q2 and Q3 a governance basis, and it guards against one unauthorised interpretation (making the legacy path emit the domain `FeePaid`). That is real but modest.
- **The extract alone would mislead.** As delivered, it shows only the freeze and the prohibitions. The allowance for critical defect fixes appeared only because the implementer followed the "read the source" notice.
- **Better described as:** "useful governance recall that framed two questions", not "decisive".

## B4. Conclusion
EKS helped a little, and only with governance recall: one relevant decision (D-331), and only after reading the source, plus one partly redundant one (D-289). It contributed nothing to the technical risks that actually decided the fix (UUID rollback, triple income, constraint failures, the parallel capability). Its path scoping refused the files that were actually changed: the recorded briefing covers 1 of 4–5 production files, and that file did not exist yet. 13 of its 16 critical items were noise. Recall is about 36% counted generously and about 10% strictly. Its value cannot be told apart from a targeted search of the backlog and records for "legacy freeze". This is a single pilot, so none of these figures supports a general conclusion about EKS.
