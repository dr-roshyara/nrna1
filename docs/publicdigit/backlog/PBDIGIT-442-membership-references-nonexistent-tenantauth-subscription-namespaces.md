# PBDIGIT-442: Membership references namespaces that do not exist (TenantAuth, Subscription)

**Status:** OPEN (not scheduled) · created 2026-12-07 by the EKS session · **Context:** Membership · **Found by:** architecture-metrics research finding `docs/eks/evaluation/20261207-1438-eks-architecture-metrics-research-finding.md` (F7), **outside any story's scope**.

## Observation (facts, at `a8968210b`)
- `app/Contexts/Membership/Application/Services/TenantUserProvisioningService.php`, `…/TenantUserValidator.php` and `app/Contexts/Membership/Domain/Repositories/TenantUserRepositoryInterface.php` reference `App\Contexts\TenantAuth\Domain\…\TenantUser`.
- `app/Contexts/Membership/Application/Services/FeatureGateAdapter.php` references `App\Contexts\Subscription\Application\…\FeatureGateService`.
- No file in `app/` declares `namespace App\Contexts\TenantAuth` or `App\Contexts\Subscription`.
- These classes are referenced by `MemberRegistrationService.php`, `CsvImportService.php` and `Infrastructure/Repositories/EloquentTenantUserRepository.php`; whether those paths run is **not checked**.

## Questions (not yet raised)
1. Is this dead code left from a removed context, or a live path that would fail at runtime?
2. If dead: remove (test-first). If live: which context owns tenant users and feature gating now?

## Not in scope
Any change before the questions are answered and a story is authorised.

## Correction (2026-12-07; status unchanged — re-scoping or closing is the Principal's)
These references are **already known**: baselined A-3 entries of class `"artefact (dangling)"` with remediation "delete the dead code path when touched" (`tests/Architecture/baselines/architecture-ratchet.json` l.1024, 1080, 1087, 1108). `EloquentTenantUserRepository.php` is itself an importer (l.1157), not only a referrer. What remains open and new is only question 1: **is the path live at runtime?** Source: EFEF Draft 1 review `ac4dd55af` (§3), verified by the author of this item.
