# PBDIGIT-436: one membership fee payment creates three Income rows (and a hold on the PBDIGIT-209 migration)

**Status:** `OPEN — not authorised` · created 2026-11-30 from PBDIGIT-209 (Q8; independent review finding 1) · **Context:** legacy Membership fee payment → Finance income (`app/Listeners/CreateIncomeForMembershipFee.php`)

## ⛔ HOLD on the PBDIGIT-209 migration (Principal, 2026-11-30)
The PBDIGIT-209 migration (`app/Contexts/Membership/Infrastructure/Database/Migrations/Tenant/2026_12_01_000001_add_currency_reference_income_to_membership_payments_table.php`) **must not be signed or applied to any environment where real payments are recorded until this item is fixed.**
- Before PBDIGIT-209 no payment succeeded, so the overstatement could not happen.
- Once the migration applies, membership-fee income is **overstated ×3**.

## Finding (verified by the independent review, test database)
- `MemberPaymentIntegrationTest::test_concurrent_payment_prevents_duplicate_income_records` fails with "3 matches expected 1".
- The listener dump for `App\Events\MembershipFeePaid` shows `CreateIncomeForMembershipFee` **3 times**:
  1. `$listen`;
  2. `Event::listen` in `EventServiceProvider.php:84`;
  3. listener auto-discovery (cause: **PBDIGIT-437**).
- It also shows `RecalculateMemberFeeStatus` **2 times**.
- `membership_payments.income_id` points only to the last row.

## What is needed
- Remove the duplicate registrations for this event, so there is one Income row per payment. This depends on, or is combined with, PBDIGIT-437's root-cause fix.
- Assert exactly one Income row and `income_id` set. This is the assertion PBDIGIT-209's plan R2 named but did not add (see that plan's deviations).

**Traceability:**
- PBDIGIT-209 plan §8b Q8.
- `docs/publicdigit/architecture/reviews/2026-11-30-pbdigit209-independent-review-and-eks-pilot-evaluation.md` finding 1.
