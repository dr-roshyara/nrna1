# 40: S2-6b-1: holding future Governance exclusions, refusing future annulments, cancelling a held part (PBDIGIT-354)

**Status:** implemented test-first 2026-11-16. **Update (later 2026-11-16):** execution on the effective date is built in S2-6b-2 (guide 41), in the ledger close; not wired in production until the Organisation calendar exists (D-239).
**Decisions:** D-246 (hold outside the ledger), D-259 (an annulment cancels a held part), D-270 (D-205's second exception, used in S2-6b-2), D-271 (no future annulment), D-272 (`cancelled` / `applied` with no fact).

## Business behaviour

A board decides on 1 March: "X is excluded from 1 April".
- **Membership holds that decision.** Nothing enters X's membership record yet, so X is still a member in March. The outcome `held` is recorded.
- **"Annulled from a date" is refused** (`annulment-has-no-future-date`): an annulment means "never valid".
- **If the board annuls its exclusion before 1 April,** the held decision is **cancelled**: nothing ever enters the record.
  - The exclusion's outcome becomes `cancelled`, naming the annulling part.
  - The annulment's outcome is `applied`, naming X's record and no fact.

## Where it lives

| Layer | File | Role |
|---|---|---|
| Application | `app/Contexts/Membership/Application/Organisational/Push/ApplyPushedPart.php` | `hold()`; the D-271 refusal; cancellation inside `annul()` |
| Application | `…/Push/HeldPart.php` | a held part: **only** a future exclusion, with its membership record |
| Application | `…/Push/PushOutcomeStatus.php`, `PushOutcome.php` | `Held` (non-final), `Cancelled` (final; the reason is the cancelling part) |
| Port | `…/Ports/HeldPartStorePort.php` | `hold()`, `find()`; insert-only |
| Adapter | `app/Contexts/Membership/Infrastructure/Organisational/PostgresHeldPartStore.php`, `RoutedHeldPartStore.php` | the organisation's own database (bound in `MembershipServiceProvider`) |
| Adapter | `…/PostgresPushReceiptStore.php` | `FINAL` now includes `cancelled` (the same predicate as the index) |
| Migrations | `database/migrations/2026_11_16_410000_hold_future_governance_parts.php`; organisation set `…/OrganisationMigrations/2026_11_16_301000_hold_future_governance_parts.php` | `org_membership_held_parts`; the receipts' new statuses; the narrowed relaxation |

No Domain change in this step. The kernel exception (D-270) comes with S2-6b-2.

## Design decisions

1. **"Still held" is not a stored state.**
   - A held part waits **while it has no final outcome.** The held table is insert-only (a trigger refuses UPDATE and DELETE).
   - **The partial unique index `org_membership_push_receipts_one_final` is the compare-and-swap:** a cancelling annulment and the S2-6b-2 executor can each try to record a final outcome, and exactly one succeeds.
   - The annulment **re-reads** which outcome stands:
     - its own cancellation → `applied` with no fact;
     - another annulment's → `target-cancelled`;
     - the executor's `applied` → the normal annulment of the written fact.
2. **The subject must be a member to be held.** Otherwise the outcome is `subject-not-member`, final, as for an immediate exclusion. The period and the D-240 / D-245 checks run on the date (S2-6b-2).
3. **A held part's identity rules come first.**
   - A redelivery with the same content answers `held` and writes nothing.
   - Other content is a conflicting duplicate, and the held part stands.
   - These checks run **before** the competence check, so a bad redelivery can never finalise a held part.
4. **The part is stored as Membership's own reading** (ordinals), not the Governance payload. What runs later is exactly what was held. The round trip is tested for equality.
5. **D-272 is narrow in the schema:**
   - `applied` with an empty fact list is allowed only for `kind = 'annulment'`;
   - `held` and `cancelled` only for `kind = 'exclusion'`.

## Testing

```bash
php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Unit/Contexts/Membership/Application/Organisational/Push
MEMBERSHIP_PG_IMAGE=docker.io/library/postgres:15@sha256:7da5d534f1ffcdb2f69efa6e466a7a29ff89eefd611c7b50c4d69aa77fd4a822 \
  bash scripts/testing/membership-pg.sh --testsuite MembershipPostgres --filter PostgresPushedPartTest
MEMBERSHIP_PG_IMAGE=… bash scripts/testing/membership-pg.sh      # the full isolated cluster (600)
```

**Key tests:**
- `test_s2_6b_*`, `test_d271_*`, `test_d259_d272_*`, `test_d272_*` (unit and PostgreSQL);
- `MembershipPushThroughRelayTest::test_a_future_part_is_held_through_the_relay_and_the_delivery_completes`: real container wiring.

## Pitfalls

- **Keep `PostgresPushReceiptStore::FINAL` and the index predicate identical.** The in-memory double used `isFinal()` and could not catch a mismatch; the PostgreSQL test did (fixed in this step).
- **Never UPDATE a held row to "done".** End it by recording its final outcome.
- **A held exclusion takes no effect yet.** Until S2-6b-2 exists, nothing executes it on its date. No producer exists before Governance S3, so this is not a live gap.
- **Crash between holding and recording `held`:** the held row is the truth. A redelivery answers `held` from it; the `held` receipt may then be missing. It is non-final and informational.

## For administrators

**Two new migrations:** one central (`2026_11_16_410000_…`) and one organisation (`2026_11_16_301000_…`, applied only by provisioning).
- **Development and test only.**
- **Production needs the signed approval of PBDIGIT-359.**
- **Rollback refuses** while any held part or S2-6b outcome exists.

Nothing to configure.

**Traceability:** PBDIGIT-354 · D-246, D-247, D-248, D-259, D-270, D-271, D-272 · guide 38.
