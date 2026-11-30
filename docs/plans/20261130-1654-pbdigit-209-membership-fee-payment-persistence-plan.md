# PBDIGIT-209 — Membership fee payment cannot be recorded: plan (EP-03 readiness review + EP-01 plan)

| | |
|---|---|
| **Status** | **IMPLEMENTED and committed (`cad6ec552`). Independent review ACCEPT WITH CONDITIONS (`528c7bea3`). Closure records done 2026-11-30 (§10a). Awaiting Principal acceptance.** Q9 → PBDIGIT-167 (Principal). Migration on HOLD until PBDIGIT-436 is fixed. *Superseded:* APPROVED (Principal, 2026-11-30, answers Q1–Q7, R2) → IMPLEMENTED test-first, not committed, awaiting EP-02 completion review and acceptance. Not authorised: production migration, any dev/prod database change, manifest approval/signing, deploy, push/merge. |
| **Story** | `docs/publicdigit/backlog/PBDIGIT-209-membership-fee-payment-cannot-be-recorded.md` (OPEN, not authorised for implementation) |
| **Epic** | `PBDIGIT-EPIC-02` Membership Management |
| **Author** | implementation engineer (AI session), 2026-11-30 |
| **Evaluation record** | `docs/eks/evaluation/20261130-pbdigit209-pilot/` (knowledge-needs log, briefing outputs, summary) |

Engineering briefing: 0675c0e412d148eab00092dc5e056ef7 (membership, prepared; scope: --package docs/eks/architecture/brainstorming/20261127-2130-eks-s2-membership-pilot-package-draft.md --path app/Contexts/Membership/Infrastructure/Database/Migrations/Tenant/2026_12_01_000001_add_currency_reference_income_to_membership_payments_table.php)

A first briefing over the legacy files this plan changes (`app/Services/MembershipPaymentService.php`, `app/Models/MembershipPayment.php`, `app/Listeners/CreateIncomeForMembershipFee.php`) was **refused**: `73c4981a1db74e5bae239b755e77c512`, `UNRESOLVED_PATH` ("lies under no context's code_path"). Per the EKS-85 instruction I narrowed it to the one named file under a context's `code_path` (the planned Membership migration). **The briefing therefore covers only the migration path; the service, model, listener and provider changes are not covered by any briefing.** I invent no context for them. How the briefing shapes this plan: see §5 "Briefing items relied on". Outputs: `docs/eks/evaluation/20261130-pbdigit209-pilot/briefing-1.md`, `briefing-2.md`.

---

## 1. Objective

Make `POST /organisations/{organisation}/members/{member}/fees/{fee}/pay` record a fee payment again: a `membership_payments` row is written with method, reference and amount, the fee becomes `paid` with `paid_at`, `MembershipFeePaid` is fired, and `recorded_by` always references a user. Restore intended behaviour only (defect fix); add no feature.

## 2. Background (derived — EP-03)

**Business.** An organisation cannot record that a member paid a fee; the fee stays unpaid. Invariants that apply: tenant isolation (the controller's 404 checks and `organisation_id` on every row stay as they are); `recorded_by` is a user reference, never an organisation id; no voter↔vote linkage is touched (out of reach of this change).

**Root cause (confirmed by runtime, 2026-11-30, test database).**
- `MembershipPaymentService::recordPayment()` (`app/Services/MembershipPaymentService.php:52-63`) and `MembershipPayment::$fillable` (`app/Models/MembershipPayment.php:16-28`) write `currency`, `payment_reference`; the listener `app/Listeners/CreateIncomeForMembershipFee.php:32` writes `income_id`.
- The table (`app/Contexts/Membership/Infrastructure/Database/Migrations/Tenant/2026_05_03_000001_create_membership_payments_table.php:11-33`) has none of them; it has `transaction_reference`.
- Secondary fault: `'recorded_by' => auth()->id() ?? $member->organisation_id` (`:61`) can write an organisation id into a FK to `users` (migration `:28`).

**Current test state** (`php artisan test --env=testing --filter=<class>`, 2026-11-30):

| Test class | Result | Cause |
|---|---|---|
| `tests/Feature/Membership/MembershipFeeControllerPayTest.php` | 5 fail / 4 pass | 500 from `column "currency" … does not exist` |
| `tests/Feature/Finance/MembershipPaymentServiceTest.php` | 9 / 9 fail | 7 × missing `currency`; **2 × `members_fees_status_check` (SQLSTATE 23514)** when the test arranges `members.fees_status = 'pending'` |
| `tests/Feature/Finance/MembershipPaymentMigrationTest.php` | 2 fail | missing `currency`; missing `income_id` column |
| `tests/Feature/Finance/MemberPaymentIntegrationTest.php` | 7 fail | missing `currency` (first failure; later layers not reached) |

**All four test files assert per-payment `currency` and `payment_reference`, and an `income_id` column** (`MembershipPaymentServiceTest.php:63-71`, `MemberPaymentIntegrationTest.php:83-89`, `MembershipPaymentMigrationTest.php:33-44, 82-88`). None uses `transaction_reference`.

**Canonical discovery (ES-005.4) — a second capability exists for the same business act.** `MemberController::recordPayment` (`app/Http/Controllers/MemberController.php:259-297`, route `…/record-payment`) calls `App\Contexts\Membership\Application\Fee\UseCases\RecordFeePayment`. That path writes the payment details **onto `membership_fees`** (`EloquentFeeRepository.php:58-65`), records the domain event `App\Contexts\Membership\Domain\Fee\Events\FeePaid` (`Fee.php:92`) into the outbox, and never writes `membership_payments`. Only the domain `FeePaid` feeds `MemberFeeStateListener` (`EventServiceProvider.php:87`) and the outbox `CreateIncomeFromFeePaidProjection` (`:58-60`). The legacy pay route fires `App\Events\MembershipFeePaid` instead (`MembershipPaymentService.php:81`).

**Strategic DDD (five questions).**
- Owner: **Membership** (fees; `bounded-contexts.yaml` "Member lifecycle, applications, fees"). The legacy files sit outside `app/Contexts/Membership` (briefing gap G-5).
- Other context affected: **Finance** (legacy `Income` record via the listener) — consumer of a Membership event; unchanged in kind.
- Published-Language interaction: no new one. Ownership change: no. Context-map change: no.

## 3. Scope

**In scope (subject to the open questions in §8):**
1. An **additive** migration on `membership_payments`: `currency` (char 3, not null, default `'EUR'`), `payment_reference` (string 255, nullable), `income_id` (unsigned bigint, nullable, indexed, **no FK** — see D3). `transaction_reference` is left untouched (additive only; no rename, no drop).
2. `MembershipPaymentService::recordPayment`: `recorded_by` fails closed when there is no authenticated user (no organisation-id fallback).
3. Keep `MembershipPayment::$fillable` as it is (it already matches the decided shape under option A); no change unless the Principal chooses option B.
4. `CreateIncomeForMembershipFee`: only as far as needed for the pay route to succeed — **conditional on Q5**: (a) remove the duplicate registration (`EventServiceProvider.php:50-54` and `:84` both register it → two `Income` rows per payment); (b) do not write a users UUID into the bigint `incomes.user_id`.
5. A business-state feature test for the routed action (new file), and a test that `recorded_by` never takes a non-user id.
6. Developer guide `developer_guide/membership/47_pbdigit209_membership_payment_persistence.md` + `00_index.md` entry (Definition of Done).

**Out of scope:** the fee-paid projection's own tests (`PBDIGIT-165`); `FeePaymentTest`'s fixture (`PBDIGIT-167`); renewal and waiver flows; payment providers; the `fees_status` vocabulary defect (`PBDIGIT-322`); the controller's hard-coded `'EUR'` (`MembershipFeeController.php:129`); making the legacy path emit the domain `FeePaid` (Q3); any change to `RecordFeePayment`; any manifest entry, key or signature (Q4); any development-database command.

## 4. Risk tier

Classifier: `npm run engineering-path:classify -- <paths>` (2026-11-30).

```
Risk tier: R2 (plan required (EP-01))
  R2  app/Contexts/Membership/Infrastructure/Database/Migrations/Tenant/2026_12_01_000001_add_currency_reference_income_to_membership_payments_table.php  ← data structure (migration)
  R1  app/Listeners/CreateIncomeForMembershipFee.php        ← local production or tooling change
  R1  app/Models/MembershipPayment.php                     ← local production or tooling change
  R1  app/Providers/EventServiceProvider.php               ← local production or tooling change
  R1  app/Services/MembershipPaymentService.php            ← local production or tooling change
  R0  developer_guide/membership/47_pbdigit209_membership_payment_persistence.md
  R0  tests/Feature/Membership/MembershipFeePaymentBusinessStateTest.php
```

- **Tier: R2 → EP-01 plan required** (this document). It is R2 only because of the migration. Under option B (no migration) the same set classifies **R1** (checked: controller/service/model/listener/test → R1).
- Also classified: `database/migration-approvals/manifest.json` → **R1 "default (no rule matched)"**. This plan does not touch it (Q4); noted because a production-migration control file falls to the default rule.
- Reclassify if the Principal's answers change the paths (e.g. Q2 option "route through `RecordFeePayment`").

## 5. Design decisions

| # | Decision | Basis |
|---|---|---|
| D1 | **Column shape option A (add `currency`, `payment_reference`, `income_id`) is recommended**, pending the PO's decision (story scope 1, Q1). It is the only option under which the story's own acceptance criterion ("assertions unchanged") is reachable for all four test files. | test files cited in §2 |
| D2 | Additive only: no rename of `transaction_reference`, no drop, no data migration. | story scope 3 ("additive"); D-331 "Not implied: … no data migration" |
| D3 | `income_id` without a foreign key to `incomes`: the column links Membership's audit row to a Finance record by id; a hard FK would couple the two contexts' schemas, and the per-organisation database direction (D-164) makes cross-store FKs fragile. Index only. **Reviewable; the Principal may require an FK.** | `MembershipPaymentMigrationTest.php:82-88` asks for the column only; briefing item D-164 (provisional, K-1) |
| D4 | `recorded_by` fails closed: if `auth()->id()` is null the service throws (no write). Column stays NOT NULL FK `users`. The signature of `recordPayment` is unchanged (callers: `MembershipFeeController::pay` only, behind auth). | story AC "recorded_by always references a user"; migration `:20,:28` |
| D5 | Repair the **legacy** path (do not route it through `RecordFeePayment`, do not add domain-event emission to it), as a defect fix within D-331's "Allowed: critical defect fixes; necessary maintenance". **Conditional on Q2/Q3.** | briefing item D-331 (source read: review record `:2129`) |
| D6 | The new migration gets **no manifest entry**; the production lock stays as D-288/D-289 set it. Test runs are unaffected (gate skipped in `testing`). | briefing item D-289 (source read: `:1897`); precedent `tests/Architecture/GovernanceFiledDocumentsProductionLockTest.php:71-75` |
| D7 | No change to existing test assertions. A new test file carries the business-state verification. | story AC |

**Briefing items relied on** (`0675c0e412d148eab00092dc5e056ef7`; package **non-authoritative**, conflict K-1 unresolved — every item's authority is "provisional by the record's own words"). I read the source of each:
- **D-331** (X-8 legacy freeze, direct 2026-11-19): allows critical defect fixes; forbids without a new Principal decision "expanding legacy workflows" and "re-implementing new-model domain capabilities in legacy code". → shapes D5, Q2, Q3. *This is the briefing's most useful item for this story; I would not have searched for a freeze decision.*
- **D-289** (2026-11-18): Membership not in production; baseline unsigned; production migrations locked. → D6, Q4, and the verification wording (no "production" verification possible). Its currency is not recorded (briefing gap G-2).
- **D-164** (per-organisation database principle, ARB-marked): → D3 (soft).
- **D-160 / D-219** (release 1 = ledger organisations, no interim adapter over the legacy store): not directly applicable — this fix adds no adapter and no C1/C2 answer; recorded so the Principal can disagree.
- Not relevant to this change: D-25, D-75, D-101, D-103, D-111, D-143, D-162, D-177, D-210, D-284, D-413.
- **Silent:** the briefing says nothing about the legacy payment service, the two parallel fee-payment capabilities, the listener, `incomes`, or the migration-approval manifest mechanics (gap G-5 acknowledges legacy code is outside `code_path`).

## 6. Task checklist (only after approval)

RED (no production change until each is observed failing for the stated reason):
- [ ] R1. Re-run the four test classes (`php artisan test --env=testing --filter=…`); record the failures (baseline in §2).
- [ ] R2. New `tests/Feature/Membership/MembershipFeePaymentBusinessStateTest.php`: after `POST …/fees/{fee}/pay` with method + reference + amount → one `membership_payments` row with `payment_method`, `payment_reference`, `amount`, `currency`, `recorded_by = admin id`; fee `status = paid`, `paid_at` not null; `App\Events\MembershipFeePaid` dispatched once; exactly one `Income` row with `source_id = fee id` and `membership_payments.income_id` set (only if Q5 includes the listener). Tenant: a second organisation's member/fee stays untouched.
- [ ] R3. Service test: with no authenticated user, `recordPayment` throws and writes no row (`recorded_by` never an organisation id).

GREEN:
- [ ] G1. Additive migration `…/Migrations/Tenant/2026_12_01_000001_add_currency_reference_income_to_membership_payments_table.php` (guarded `hasColumn`, reversible `down()`).
- [ ] G2. `MembershipPaymentService.php:61` fail-closed `recorded_by`.
- [ ] G3. (Q5) remove the duplicate `Event::listen(MembershipFeePaid …CreateIncomeForMembershipFee)` at `EventServiceProvider.php:84`; listener stops writing a UUID into `incomes.user_id`.
- [ ] G4. Model `$fillable` unchanged under option A (verify).

VERIFY:
- [ ] V1. `php artisan test --env=testing --filter='MembershipFeeControllerPayTest|MembershipPaymentServiceTest|MembershipPaymentMigrationTest|MemberPaymentIntegrationTest|MembershipFeePaymentBusinessStateTest'` → expected: all pass **except** the 2 `ServiceTest` cases owned by PBDIGIT-322 (Q6), stated explicitly.
- [ ] V2. Neighbouring suites: `--filter='Membership|Finance|FeePaid|MembershipElectionBoundary'` — no new failures versus a baseline taken before G1.
- [ ] V3. `git diff` shows existing test assertions unchanged.
- [ ] V4. Manual payment through the UI in a **test organisation in the local development app** — only if the Principal wants it; it needs the new migration applied to the development database, which this session will not do (Q4).

COMPLETE:
- [ ] C1. Developer guide `developer_guide/membership/47_pbdigit209_membership_payment_persistence.md` + `00_index.md`.
- [ ] C2. One commit `fix(membership): … (PBDIGIT-209)`; story status/evidence; session log; CONTEXT routing (`.claude/CONTEXT-publicdigit.md`); EP-02 completion report.
- [ ] C3. Backlog items for discovered out-of-scope work (see §9).

**Stop conditions (EP-01 step 6).** STOP and re-plan if: GREEN needs any change to an existing test assertion; a further failure appears that is not covered by Q1/Q5 (e.g. in `RecalculateMemberFeeStatus` or `Income`); the migration cannot be additive; any step would touch `RecordFeePayment`, the manifest, or the development database.

## 7. Risks

| Risk | Likelihood | Mitigation |
|---|---|---|
| **Next-layer failures after the column fix** [inferred, not executed]: listeners run synchronously inside the payment transaction (`MembershipPaymentService.php:42, 81`). `CreateIncomeForMembershipFee` writes `incomes.user_id` (bigint, `2022_10_02_113256_create_income_table.php:16`) := `recorded_by` (UUID) → type error → the whole payment rolls back. It is also registered twice → duplicate `Income`. `RecalculateMemberFeeStatus` writes `unpaid`/`partial`, which the effective constraint may reject (PBDIGIT-322). | high | Q5; stop condition; R2 asserts exactly one Income |
| The story's AC is not reachable inside its own scope (2 ServiceTest cases are PBDIGIT-322). | certain | Q6 |
| Repairing legacy code is read as "expanding legacy workflows" (D-331). | medium | Q2 — the Principal classifies it |
| Two parallel fee-payment capabilities remain after the fix; the legacy route still never emits the domain `FeePaid`, so the fee-paid projection / standing is still not fed from this route. The story's "business consequence" is only partly repaired. | certain | Q3; backlog item |
| Migration cannot reach production (locked). | certain | D6, Q4; by design |
| `income_id` without FK permits a dangling id. | low | D3; reviewable |

## 8. Open questions for the Principal

- **Q1 (PO, story scope 1) — column shape.** (A) add per-payment `currency`, `payment_reference`, `income_id` [recommended: the only option that keeps all four test files' assertions unchanged]; (B) currency fixed per fee and reference = existing `transaction_reference` — requires changing assertions in `MembershipPaymentServiceTest`, `MemberPaymentIntegrationTest`, `MembershipPaymentMigrationTest`, contradicting the AC. Which?
- **Q2 — canonical capability.** Two capabilities record the same business act: the legacy `MembershipFeeController::pay` → `MembershipPaymentService` (writes `membership_payments`, fires `MembershipFeePaid`) and the Membership-context `RecordFeePayment` (writes onto `membership_fees`, emits domain `FeePaid` via outbox). Do you confirm that repairing the legacy path is a "critical defect fix / necessary maintenance" under **D-331**, and that adding three columns to a legacy table is not "expanding legacy workflows"? Or should the legacy route be redirected to the canonical use case (a different, larger plan; reclassify)?
- **Q3 — which "FeePaid" in the AC?** The legacy path fires `App\Events\MembershipFeePaid`, not the domain `FeePaid`. I read the AC as `MembershipFeePaid`. Making the legacy path emit the domain `FeePaid` would, as I read D-331, "re-implement a new-model domain capability in legacy code" and needs your decision. Confirm my reading?
- **Q4 — migration approval.** I plan **no** manifest entry (D-289: baseline unsigned, production locked; no manifest entry changed). Confirm, or name the approval reference and who records it (D-254 names the Human Arb Chief as signer).
- **Q5 — listener scope.** May this story also (a) remove the duplicate registration of `CreateIncomeForMembershipFee` and (b) stop it writing a UUID into `incomes.user_id` (e.g. leave it null)? Without them the routed payment is expected to roll back even after the column fix. Or should they become a separate story, with 209 stopping at the service level?
- **Q6 — AC vs PBDIGIT-322.** Two `MembershipPaymentServiceTest` cases fail on `members_fees_status_check` because the test arranges `fees_status = 'pending'`; the effective constraint appears to be the original enum (`paid/unpaid/partial/exempt`), not the conversion's list (the conversion skips when a same-named constraint exists, `2026_04_19_000001…:103-112`). This is PBDIGIT-322's defect (whose own inference assumed the opposite constraint). Accept "209 done" with those 2 cases explicitly excluded until PBDIGIT-322?
- **Q7 — currency source (minor).** The controller passes a hard-coded `'EUR'` although the fee carries its currency. Leave as is (out of scope, recommended) or take the fee's currency?

### 8a. Principal's answers (2026-11-30, received via the coordinator)

| Q | Decision |
|---|---|
| Q1 | Option A: add `currency`, `payment_reference`, `income_id` via an additive migration. |
| Q2 | Repair the existing legacy payment path as a critical defect fix under D-331. |
| Q3 | Use the existing `MembershipFeePaid` event contract. |
| Q4 | No manifest entry is created by the engineer; production stays blocked until separately authorised. |
| Q5 | The duplicate listener registration and the UUID→integer write may be fixed **only if a test demonstrates** they prevent the authorised payment from succeeding; otherwise leave and document. |
| Q6 | The two PBDIGIT-322-related failing tests may be excluded from completion, documented with evidence. |
| Q7 | Keep `'EUR'`; document the limitation. |

Effect on the plan: G3 became conditional. Test evidence showed the UUID→integer write blocks every payment, so the listener was fixed. It did not show the duplicate registration blocking the payment, so `EventServiceProvider` was **not** changed (it is removed from the changed paths; tier stays R2 through the migration).

### 8b. New questions arising from implementation (for the Principal)

- **Q8 — triple Income rows.** One payment now creates **3** `Income` rows (`MemberPaymentIntegrationTest::test_concurrent_payment_prevents_duplicate_income_records`: "Failed asserting that 3 matches expected 1"). Two registrations are explicit (`EventServiceProvider.php:50-54`, `:84`); the third is not traced. The payment itself succeeds, so Q5 does not authorise a fix. Before this story no payment succeeded, so the overstated income could not occur; **after it, Finance income for membership fees is overstated ×3**. Authorise a fix in 209, or a separate story?
- **Q9 — a test's own listener.** `MemberPaymentIntegrationTest::test_event_listener_creates_income_record` fails with SQLSTATE 22P02 inside the test's **own** closure (`:152-165`, writes the UUID into `incomes.user_id`). Changing it means editing an existing test's arrange code. Not done. Authorise, or move it to the test-drift stories (PBDIGIT-167/208)?

## 9. Discovered work outside this story (to become backlog items after approval — not created in this session)

- Duplicate registration of `CreateIncomeForMembershipFee`; `incomes.user_id` bigint vs users UUID (if not taken into 209 under Q5).
- Two parallel fee-payment capabilities (legacy vs `RecordFeePayment`); the legacy route never feeds the domain `FeePaid` / fee-paid projection.
- New runtime evidence for PBDIGIT-322: `'pending'` is rejected by `members_fees_status_check` in the test database (its Finding 1 inferred the opposite).
- Classifier: `database/migration-approvals/manifest.json` falls to "default (no rule matched)" (PKS observation, not a product item).

## 10a. Deviations and closure (recorded 2026-11-30 by the EKS session; the text above is left as written)
- **Deviation D-R2 (review finding 2):** task R2 named an assertion of "exactly one `Income` row … and `membership_payments.income_id` set (only if Q5 includes the listener)". Q5 did include the listener (the UUID fix), but `MembershipFeePaymentBusinessStateTest` does **not** assert Income or `income_id`.
  - Had it done so, it would have failed on the ×3 (Q8).
  - The assertion moves to **PBDIGIT-436**, to be added when the ×3 is fixed.
- **Test-first evidence (review finding 3):** RED is recorded in prose (§10) only, not as captured output. The test and the code are in one commit.
- **Q8** → **PBDIGIT-436**, with a HOLD on this migration. The third registration was traced by the review to listener discovery → **PBDIGIT-437** (platform-wide).
- **Q9 → PBDIGIT-167** (Principal, 2026-11-30): a test-drift case.
- **§9 items** → PBDIGIT-436, PBDIGIT-437, PBDIGIT-438 (EUR noted there). The new runtime evidence is recorded in PBDIGIT-322. The classifier/manifest observation stays a PKS observation (no product item).

## 10. Progress

- 2026-11-30: EP-03 readiness review done; risk tier R2; briefings 1 (refused) and 2 (membership) obtained; plan written.
- 2026-11-30: Principal approved with Q1–Q7 (§8a). Implementation:
  - **RED:** new `MembershipFeePaymentBusinessStateTest` 2/2 failing (missing `currency`). Baseline of `--filter='Payment|Income|Finance|FeeStatus|MembershipFee|FeePaid'` taken (64 failing tests incl. the new 2).
  - **G1 (migration only):** 22 failing in the five payment classes. New cause, SQLSTATE 22P02 `insert into "incomes" (… "user_id" …)` with a UUID → payment rolled back (the Q5 evidence). The fail-closed test hit `membership_payments_recorded_by_foreign` (organisation id as recorder) — the secondary fault, demonstrated.
  - **G2 + G3 (service fail-closed recorder; listener `user_id` → null):** five payment classes → 4 failing: 2 × PBDIGIT-322 (excluded, Q6), 2 × Integration (Q8, Q9). `MembershipFeeControllerPayTest` 9/9, `MembershipPaymentMigrationTest` 5/5, `MembershipFeePaymentBusinessStateTest` 2/2, `MembershipPaymentServiceTest` 8/10, `MemberPaymentIntegrationTest` 6/8.
  - **V2:** neighbouring filter → 34 failing, **0 new**, 30 fixed versus baseline. Architecture: `MembershipElectionBoundaryTest`, `LaravelBootIsGuardedTest`, `GovernanceFiledDocumentsProductionLockTest` 72/72 pass.
  - **V3:** no existing test file changed.
  - **V4** (manual UI payment): not done — needs the migration on the development database, which is not authorised.
  - **C1:** developer guide 47 + index row written.
  - **Not done:** C2 commit (not authorised); story status, session log and CONTEXT update (the coordinator's commission forbids reading `.claude/sessions/` and `.claude/CONTEXT.md` and asked for no other edits), left for the Principal. C3 backlog items not created (Q8, Q9, §9 list).

## 11. Next actions

1. ~~Principal answers Q1–Q7~~ (done, §8a). Implementation done within the stop conditions.
2. Principal: answer Q8, Q9; EP-02 completion review; authorise the commit `fix(membership): … (PBDIGIT-209)` and the backlog items of §9.

## Traceability

Story `PBDIGIT-209` · code `MembershipPaymentService.php:42-81`, `MembershipPayment.php:16-28`, migration `2026_05_03_000001`, `MembershipFeeController.php:100-135`, `routes/organisations.php:207`, `CreateIncomeForMembershipFee.php:19-32`, `EventServiceProvider.php:50-54,84,87` · decisions D-331, D-289, D-164 (review record `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md`) · related backlog PBDIGIT-165, -167, -208, -322 · process `docs/implementation/Implementation_Process_v1.1_Draft.md` §EP · supersedes no plan.
