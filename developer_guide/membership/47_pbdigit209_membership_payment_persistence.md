# 47. Recording a fee payment on the legacy pay route again (PBDIGIT-209)

**Story:** PBDIGIT-209 · **Status:** implemented test-first and committed (`cad6ec552`), independently reviewed (ACCEPT WITH CONDITIONS), **not yet accepted**.
- ⛔ **The migration must not be applied where real payments are recorded until PBDIGIT-436 is fixed**: one payment currently creates three Income rows, through listener double registration (PBDIGIT-437).
- The new test does not yet assert one Income row; that assertion moves to PBDIGIT-436. · **Plan:** `docs/plans/20261130-1654-pbdigit-209-membership-fee-payment-persistence-plan.md` (approved by the Principal on 2026-11-30, decisions Q1–Q7).

## Purpose
`POST /organisations/{organisation}/members/{member}/fees/{fee}/pay` failed every time. Its service wrote columns that `membership_payments` does not have (`currency`, `payment_reference`, `income_id`), so the fee stayed unpaid. This step repairs the legacy path. Under D-331 it is a **critical defect fix**, not a feature. It adds no new behaviour.

## Where it fits
| Layer | Element | Change |
|---|---|---|
| Infrastructure (Membership migrations, tenant folder) | `app/Contexts/Membership/Infrastructure/Database/Migrations/Tenant/2026_12_01_000001_add_currency_reference_income_to_membership_payments_table.php` | **new, additive:** `currency` char(3) default `EUR`, `payment_reference` string nullable, `income_id` bigint nullable + index |
| Legacy service | `app/Services/MembershipPaymentService.php` | `recorded_by` fails closed: no logged-in user → `AuthenticationException`, nothing written |
| Legacy listener | `app/Listeners/CreateIncomeForMembershipFee.php` | no longer writes the recorder's UUID into the bigint `incomes.user_id` (now `null`) |
| Legacy model | `app/Models/MembershipPayment.php` | unchanged; its `$fillable` already matched the decided shape |
| Tests | `tests/Feature/Membership/MembershipFeePaymentBusinessStateTest.php` | new: business state after the pay route; fail-closed recorder |

Untouched, on purpose:
- the newer `RecordFeePayment` use case (`MemberController::recordPayment`);
- the domain event `FeePaid`;
- `EventServiceProvider`;
- the migration-approval manifest.

## Design decisions
- **Columns per payment (Q1, option A).** Currency and reference are stored on each payment row. This is the only shape that all four existing payment test files assert. `transaction_reference` from the original table is left as it is: additive only, no rename, no data migration.
- **`income_id` has an index and no foreign key (plan D3).** A foreign key would tie the Membership table to the legacy Finance table `incomes`.
- **The legacy path keeps its own event (Q2, Q3).** The service still fires `App\Events\MembershipFeePaid`. It does **not** emit the domain `FeePaid`: per D-331, that would re-implement a new-model capability in legacy code. As a result, this route still does not feed the fee-paid projection.
- **No manifest entry (Q4; D-289).** The migration runs in the test database, where the approval gate is skipped. Production stays locked until someone separately authorises it.
- **Listener fix only where a test proved a blocker (Q5).** With the columns in place, every payment still rolled back. The cause was `SQLSTATE[22P02] invalid input syntax for type bigint` on `insert into "incomes" (… "user_id" …)`, raised inside the payment transaction. So the listener was fixed. The listener's duplicate registration did **not** block a payment, so it stays as it is (see Pitfalls).
- **`EUR` stays hard-coded in the controller (Q7).** It is a known limitation and is not widened here.

## How it works
```php
// MembershipPaymentService::recordPayment()
$recordedBy = auth()->id();
if ($recordedBy === null) {
    throw new AuthenticationException('A fee payment can only be recorded by an authenticated user.');
}

return DB::transaction(function () use ($member, $fee, $amount, $method, $reference, $recordedBy) {
    // lock fee, guard "already paid", create the payment row with
    // 'currency' => $amount->getCurrency(), 'payment_reference' => $reference,
    // 'recorded_by' => $recordedBy; mark fee paid; fire MembershipFeePaid
});
```
The check runs before the transaction starts, so a refused call writes nothing. Before this change, the old fallback `auth()->id() ?? $member->organisation_id` put an organisation id into a foreign key that points to `users`.

## Testing
```bash
php artisan test --env=testing --filter='MembershipFeePaymentBusinessStateTest|MembershipFeeControllerPayTest|MembershipPaymentServiceTest|MembershipPaymentMigrationTest|MemberPaymentIntegrationTest'
```
Results on 2026-11-30:

| Stage | Result |
|---|---|
| Before | 23 failed: missing `currency`, plus 2 `members_fees_status_check` failures |
| After the migration only | 22 failed: `incomes.user_id` bigint vs UUID; `recorded_by` foreign key (the fail-closed test) |
| After the service and listener fixes | 4 failed, all documented below |

- **Pass:** `MembershipFeeControllerPayTest` 9/9, `MembershipPaymentMigrationTest` 5/5, the new test 2/2.
- **`MembershipPaymentServiceTest` 8/10.** Two cases are **excluded by Principal decision Q6.** They arrange `members.fees_status = 'pending'`, which the effective `members_fees_status_check` rejects (SQLSTATE 23514). That is the `fees_status` vocabulary defect PBDIGIT-322, not this story's.
- **`MemberPaymentIntegrationTest` 6/8.** Neither remaining failure is in this story's acceptance criteria:
  - `test_event_listener_creates_income_record` fails inside the test's **own** listener closure (`:152-165`). The closure writes the UUID into `incomes.user_id`; production code is not involved.
  - `test_concurrent_payment_prevents_duplicate_income_records` finds **3** `Income` rows for one payment, where it expects 1.

Neighbouring suites (`--filter='Payment|Income|Finance|FeeStatus|MembershipFee|FeePaid'`) show no new failures against the baseline, and 30 previously failing tests now pass. These architecture tests pass: `MembershipElectionBoundaryTest`, `LaravelBootIsGuardedTest`, `GovernanceFiledDocumentsProductionLockTest`.

## Pitfalls
- **Duplicate `Income` rows.** `CreateIncomeForMembershipFee` is registered at least twice: in `EventServiceProvider::$listen` (`:50-54`) and again by `Event::listen` (`:84`). One payment produced 3 `Income` rows. It does not stop the payment, so under Q5 it was left untouched. The fix needs its own decision.
- **`incomes.user_id` is now `null`** for membership-fee income. The recorder is on `membership_payments.recorded_by`.
- **Two capabilities record a fee payment.** They are this legacy route and `RecordFeePayment`, which writes onto `membership_fees` and emits `FeePaid`. They do not share storage: do not expect one to see the other's payment row.
- **`currency` is always `EUR` from the controller (Q7).**

## Traceability
PBDIGIT-209 · plan `docs/plans/20261130-1654-pbdigit-209-membership-fee-payment-persistence-plan.md` · decisions D-331, D-289 and the Principal's Q1–Q7 (2026-11-30) · related PBDIGIT-322, PBDIGIT-165, PBDIGIT-167.
