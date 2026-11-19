# 01. Root-unit identity (published language) and the obligations it gives Organisation S4

**Purpose (business).** Before Organisation S4 exists, Governance must already attach founding committees to "the organisation". It does so through the organisation's **root unit**, whose identity Organisation owns and publishes now, so that S4 later creates the very same unit and no recorded committee needs remapping (D-280).

**Where it fits.** `app/Contexts/Organisation/Application/Published/RootUnitIdentity.php`: Organisation's **published language** (listed in `tests/Architecture/baselines/published-language.json`; rule A-3). Pure derivation: no storage, no belonging, no authority. Consumed by Governance's interim `InterimRootUnitsAsAt` (guide `governance/15`).

```php
RootUnitIdentity::rootUnitId(TenantId $organisation): string   // UUID v5(NAMESPACE, lower-case organisation id)
```
- **Never change `RootUnitIdentity::NAMESPACE`**: every stored root-unit reference depends on it.
- Two organisations never share a root unit; letter case of the organisation id does not matter (tests in `tests/Unit/Contexts/Governance/Infrastructure/Organisational/InterimRootUnitsAsAtTest.php`).

## Obligations on Organisation S4 (carried, not optional)
1. **D-280:** create each organisation's root unit with **exactly** `RootUnitIdentity::rootUnitId(org)`; no temporary id, no remapping.
2. **Contract:** S4's `UnitsAsAt` adapter must pass `tests/Unit/Contexts/Governance/Application/Organisational/Ports/UnitsAsAtContractTestCase.php`, the same contract the interim adapter passes.
3. **D-336 (PL-13, option A):** S4 supplies the **organisation calendar** (the mapping of a Governance `Day` to the organisation's calendar date) and then **implements and verifies** the refusal of days before the organisation's registration (approved S3-1 plan D-278 §7a): add that case to the contract test and run it against S4's adapter, **before** the interim adapter is retired. Until then the interim adapter does not refuse such days. This is a recorded limitation, not a waiver.
4. Retire `InterimRootUnitsAsAt` only when 1–3 hold.

**Traceability:** D-114, D-276 A′, D-278 §7a, D-280, D-336 · PL-13, ORG-02, ORG-03 · PBDIGIT-389 (S3-1c step 6).
