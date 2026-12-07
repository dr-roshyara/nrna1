# PBDIGIT-441: Committee ⇄ Membership dependency cycle in Domain/Application code (candidate investigation)

**Status:** OPEN (not scheduled; investigation not authorised) · created 2026-12-07 by the EKS session · **Context:** Committee, Membership · **Found by:** architecture-metrics research finding `docs/eks/evaluation/20261207-1438-eks-architecture-metrics-research-finding.md` (F5), **outside any story's scope**.

## Observation (facts, parsed at `a8968210b`)
- Committee → Membership: `app/Contexts/Committee/Application/ReadModel/CommitteeMembershipReadModelAdapter.php` uses `Membership\Domain\ValueObjects\CommitteeId` and `Membership\Domain\Member\MemberId`.
- Membership → Committee: `app/Contexts/Membership/Application/Committee/GetCommitteeDashboard.php` and `app/Contexts/Membership/Application/Committee/DTOs/CommitteeDashboardDTO.php` use `Committee\Application\ReadModel\CommitteeMembershipReadModelAdapter` and `CommitteeMemberView`.
- It is the only cross-context cycle in Domain + Application code. No accepted rule forbids it today.

## Questions for the investigation (not yet raised)
1. Which context owns the dashboard use case, the read model and the identifiers?
2. Are the referenced types a published contract or internal detail?
3. Would a published language or a consumer-owned port remove one direction?
4. Does it break an accepted PublicDigit decision, or is it a property to monitor?

## Not in scope
A hard cycle rule or baseline (not approved, per the Principal Reviewer 2026-12-07); any code change before the questions are answered and a decision exists.
