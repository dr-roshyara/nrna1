# 15. S3-1c step 6: the interim root-unit `UnitsAsAt`, and the N-1 tests

**Purpose (business).** A committee must be attached to an organisational unit that exists on the day. The real list of units, with its hierarchy, placement and belonging, is Organisation S4 and is not built. Until then Governance can attach committees **only to the organisation's root unit**: enough to record the founding bodies, and a recorded identity that S4 will take over unchanged (D-276 A′, D-280).

## Key files
| File | Role |
|---|---|
| `app/Contexts/Organisation/Application/Published/RootUnitIdentity.php` | **Organisation's published language:** `rootUnitId(org) = UUID v5(NAMESPACE, lower-case org id)`; the only Organisation code before S4 |
| `app/Contexts/Governance/Infrastructure/Organisational/InterimRootUnitsAsAt.php` | Governance's `UnitsAsAt` adapter: the root unit, for the routed organisation only |
| `GovernanceOrganisationalServiceProvider` | binds `UnitsAsAt` → `InterimRootUnitsAsAt` |
| `tests/Architecture/baselines/published-language.json` | `RootUnitIdentity` added: the one Organisation class other contexts may import (rule A-3) |
| `tests/Unit/Contexts/Governance/Infrastructure/Organisational/InterimRootUnitsAsAtTest.php` | runs the shared `UnitsAsAtContractTestCase` (S4's adapter must pass it too) plus identity and refusal tests |

## How it works
```php
if (!$this->routed->isRegistryRouted($organisation)) {   // Platform's published RoutedOrganisation, re-asked every call
    throw new NotTheRoutedOrganisation(...);
}
return ActiveUnits::asAt($organisation, $day, UnitRef::of($organisation->value(), RootUnitIdentity::rootUnitId($organisation)));
```
- Never generates any other unit; the identity is derived, never stored here.
- `rootUnitId(A) ≠ rootUnitId(B)`; letter case of the organisation id does not matter.
- **Never change `RootUnitIdentity::NAMESPACE`**: every stored root-unit reference depends on it.

## Explicit limitations (not Organisation integration)
1. **No other unit** can be attached until S4.
2. **Days before the organisation's registration are not refused yet.** The approved S3-1 plan (D-278 §7a) requires it; the domain's `Day` ordinal has no mapping to a calendar date yet (the organisation calendar, PL-13). **D-336 (PL-13, option A):** deferred to Organisation S4, which must supply the mapping and implement and verify the refusal (contract test). A limitation, not a waiver; do not invent a mapping here. See `developer_guide/organisation/01_root_unit_identity.md`.

## N-1 (B-1 re-review), now committed
`OrganTest::test_n1_an_attachment_before_an_open_recorded_period_of_the_same_unit_is_refused` and `…_in_a_gap_before_a_later_recorded_period_is_refused`. They lock in the consequence N-2: an attachment is open-ended, so one dated before, or in a gap before, a recorded period of the same unit overlaps it. They passed at once: the behaviour exists since B-1, and they add coverage, not a RED.

## Testing
```bash
php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Unit/Contexts/Governance/Infrastructure/Organisational
php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php --filter n1 tests/Unit/Contexts/Governance/Domain/Organisational/OrganTest.php
php vendor/bin/phpunit tests/Architecture/ArchitectureRatchetTest.php
```
Evidence (2026-11-19): RED 7 errors and 1 failure (classes missing) → GREEN; Governance infrastructure unit 22; ratchet A-3 first flagged the cross-context import, and it was resolved by listing `RootUnitIdentity` as published language (D-280), not by allowing a violation.

**Traceability:** D-276 A′, D-280, D-335 · ORG-03 (interim), PL-13 · B-1 re-review N-1, N-2 · plan `docs/plans/20261119-0252-…` §4 items 7, 8 · PBDIGIT-389.
