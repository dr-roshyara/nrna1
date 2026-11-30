# PBDIGIT-438: two parallel capabilities record a membership fee payment; the legacy one never feeds the fee-paid projection

**Status:** `OPEN — recorded only, not authorised` · created 2026-11-30 from PBDIGIT-209 (plan §9; Principal decisions Q2/Q3) · **Context:** Membership (fee payment); governed by D-331 (legacy freeze)

## Finding
Two capabilities record the same business act:
- **legacy:** `MembershipFeeController::pay` → `App\Services\MembershipPaymentService`. It writes `membership_payments` and fires `App\Events\MembershipFeePaid`. PBDIGIT-209 repaired it as a critical defect fix (D-331).
- **Membership context:** `MemberController::recordPayment` → `RecordFeePayment`. It writes onto `membership_fees` and emits the domain `FeePaid` via the outbox.

The legacy route never emits the domain `FeePaid`, so payments recorded there **do not reach the fee-paid projection** (Principal Q3: keep `MembershipFeePaid`).

## Also recorded here (from PBDIGIT-209 Q7)
The legacy controller hard-codes `'EUR'`, although each fee carries its own currency. This was kept as existing behaviour.

## What is needed (a Principal decision first)
Which capability is canonical, and whether the legacy route is retired or redirected. Under D-331, re-implementing the new-model capability in legacy code needs a new Principal decision.
