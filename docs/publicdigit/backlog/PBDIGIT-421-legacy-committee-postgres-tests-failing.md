# PBDIGIT-421: 17 legacy Membership committee tests fail on PostgreSQL (pre-existing)

**Status:** PROPOSED · not analysed; not authorised (its own status) *(status line normalised by PDGE, 2026-12-14, on the Principal's instruction "fix the status lines now"; the story's own text below is unchanged)*

**Status:** NEW (created 2026-11-27 by Session A; found during the GB-1 regression, PBDIGIT-420) · `NOT_ANALYSED` · **Not authorised; not part of the minimum target (D-423) unless the audit FWJ-DA says so.** · **Context:** Membership (legacy committee model) · **Kind:** defect

## What was observed
In the isolated PostgreSQL harness, two legacy test classes fail **identically on the untouched main tree** (base `f5a4975c2`), so they were broken before GB-1:
- `tests/Feature/Contexts/Membership/CommitteeAssociationRepositoryTest.php` (11);
- `tests/Feature/Contexts/Membership/CommitteeMembershipApplicationTest.php` (6).

**The 17 failures (13 errors, 4 failures):**
- `DomainException: Cannot assign member to committee: Member does not exist … Create Member record first` (7);
- `Error: Unknown named parameter $status` (4, e.g. `CommitteeAssociationRepositoryTest.php:172`);
- `Expected response status code [201] but received 500` (3);
- others in the same classes.

**Evidence:** `docs/publicdigit/governance/evidence/2026-11-27-pbdigit420-gb1/11-…` and `11b-regression-failures-preexisting-on-main.txt`. The latter holds the baseline run and the identical sorted lists.

## What it is not
- Not caused by GB-1, which touches neither class.
- Not evidence about the new Membership model (S-2a-2, S-4). These are the legacy committee tests.

## Next step (needs a go)
A read-only diagnosis: decide whether the tests are stale against a changed constructor or setup, or whether the code regressed. Then fix, or retire them through a recorded decision.

**Traceability:** found in PBDIGIT-420 (GB-1) regression · FWJ-DA (membership dependency audit) may decide its relevance to the minimum target.
