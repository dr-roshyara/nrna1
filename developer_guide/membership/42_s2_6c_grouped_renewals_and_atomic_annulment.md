# 42: S2-6c: grouped renewals (all or nothing) and atomic annulment (PBDIGIT-354)

**Status:**
- **S2-6c-1, grouped renewals:** implemented test-first 2026-11-17.
- **S2-6c-2, D-273 atomic annulment:** next; this guide is extended then.

**Not a production release:** no Governance producer exists before S3, and the migrations need PBDIGIT-359's signed approval.
**Decisions:** D-177 (C-3, H-2, M-8, L-3), D-249 / D-257 (contract), D-262, D-273, **D-274** (refuse future-dated renewals), **D-275** (no group event; D-248 governs). Design: `docs/publicdigit/membership/reviews/2026-11-16-s2-6c-grouped-renewals-design.md`.

## Business meaning

A committee renews members by resolution.
- **Each on its own** (ungrouped): one part per member, applied independently.
- **As one indivisible group:** applied to **every** member or to **none**.
  - **One refused item refuses the whole part** with the reason (`item-<n>:<reason>`). The committee re-decides; Membership never splits a group.
  - **A group above 200 members is refused** as `group-too-large` (measured, see below). The committee splits the resolution into smaller groups.
- **A renewal that starts after its decision is refused** (`renewal-has-no-future-date`, D-274).

## Group identity and facts

| Thing | Value |
|---|---|
| group key | `(resolutionId, groupId)`, unique per organisation (`org_membership_push_groups`, M-8), inserted **before** any append |
| how it travels | **one part** with `group: {groupId, size}` and **all** its items, in order |
| item fact id | `gov:<partId>#<n>` (n from 1), unique per record |
| item command key | `pushed-part:<partId>#<n>` |
| outcome | `applied` naming every `(record, fact)` pair; one record keeps the old single shape |

## Architecture

| Layer | Pieces |
|---|---|
| Domain | **unchanged.** Each member decides its own `Renew` (`decideRenew`). A group is a unit of work across aggregates, not an aggregate |
| Application | `PushedRenewalItem`, `PushedGroup`, `FactRef`; `PushedPart::renewal(…, items, group)`, `itemFactId()`; `PushOutcome::appliedTo()`, `factRefs()`; `ApplyPushedPart::renew()` |
| Port | `GroupAppendPort::appendAll(tenant, ?GroupMarker, list<GroupMemberAppend>, PushReceipt): GroupAppendResult` |
| Adapters | `PostgresGroupAppend` (+ `GroupAppendAborted`), `RoutedGroupAppend` (bound in `MembershipServiceProvider`); `PostgresMemberRepository::appendWithinGroup()`; `PostgresPushReceiptStore` writes and reads the pairs |
| Anti-corruption layer | `GovernanceMembershipPartPayload` reads `subject.items` and `group`. Strict: an ungrouped part has 1 item; a group has exactly `size` items; `size` is an integer |
| Migrations | `database/migrations/2026_11_17_420000_add_grouped_renewal_receipts.php`; organisation set `…/2026_11_17_301100_add_grouped_renewal_receipts.php` |

## How a renewal part is applied

1. **Refusals before anything is written:**
   - future-dated (D-274);
   - more than 200 items;
   - per item, in order:
     - the same person twice → `duplicate-person`;
     - holder missing → `subject-not-member`;
     - the kernel refuses the `Renew` → `refused:<reason>`;
     - the `Renew` would extend another period than the item names → `period-mismatch`.
2. **One transaction (`PostgresGroupAppend`)**, as `append()`: no nesting; the clock row is ensured beforehand; READ COMMITTED.
   1. Lock the organisation's ledger-clock row (H-2: every append takes it first, so nothing interleaves and groups cannot deadlock).
   2. Insert the marker. If it is taken → `markerTaken`.
   3. Append each member with full checks.
   4. Record the receipt with its pairs.
   - **Anything else → everything rolls back.**
3. **Results:**
   - `markerTaken` → the recorded outcome of this part, or a conflicting duplicate if another part took the group;
   - a concurrency conflict → decide the whole group again (3 attempts), then a transient failure (the relay retries).

## Size bound (measured)

`PostgresGroupSizeBoundTest` (group `membership-measure`) applies a group of exactly `MAX_GROUP_SIZE` items in one transaction and prints the time.

| Group size | Time | Result |
|---|---|---|
| 500 | 3.9 s | rejected as a bound (too close to a budget; other membership writes wait that long) |
| **200** | **0.98 s** | **chosen:** under the 2 s budget with margin |

The rate is about 7.8 ms per item.

## Testing

```bash
php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Unit/Contexts/Membership/Application/Organisational/Push tests/Unit/Contexts/Membership/Infrastructure/Adapters/Governance
MEMBERSHIP_PG_IMAGE=docker.io/library/postgres:15@sha256:7da5d534f1ffcdb2f69efa6e466a7a29ff89eefd611c7b50c4d69aa77fd4a822 \
  bash scripts/testing/membership-pg.sh --testsuite MembershipPostgres --filter 'PostgresGroupedRenewal|PostgresGroupSizeBound'
```

- **`PostgresGroupedRenewalTest`:**
  - ungrouped; a group with its pairs;
  - a stale last member leaves nothing for anyone;
  - marker conflict;
  - a failure after the appends leaves nothing;
  - organisation scope; schema narrowness; insert-only.
- **`PostgresGroupedRenewalRaceTest`** (forked processes; 4 rounds each):
  - the same group twice;
  - two parts for one group;
  - a single renewal racing the group.
- **Mutants** (evidence): "no marker" is killed by 4 tests; "skip a failed member" is killed by 2.

## Diagnosing failures

| Symptom | Look at |
|---|---|
| `item-<n>:…` | the item (from 1) and the kernel reason |
| `conflicting-duplicate` on a group | `org_membership_push_groups` shows which part holds the key |
| an applied outcome without a member id | read its pairs in `org_membership_push_receipt_facts` (ordinal order) |
| `TransientPushFailure` | repeated concurrency conflicts; the relay retries |

## Pitfalls

- **Never append a group member outside `appendAll`.** One transaction is the guarantee.
- **Keep the marker insert before the first append** (M-8).
- **Don't raise `MAX_GROUP_SIZE` without re-measuring:** a group holds every membership write of the organisation while it runs.

## For administrators

**Two new migrations:** one central and one organisation (applied only by provisioning).
- **Development and test only.** Production needs PBDIGIT-359's signed approval.
- **Rollback refuses** while any group marker or multi-record outcome exists.

**Traceability:** PBDIGIT-354 · D-177, D-248, D-249, D-257, D-262, D-273, D-274, D-275 · guides 38, 40, 41.
