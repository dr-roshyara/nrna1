# 07: A partial unique index as the compare-and-swap; insert-only tables; narrowing a CHECK as rules are decided

**Origin:** PBDIGIT-354.
- **S2-6b-1:** `2026_11_16_410000_hold_future_governance_parts` (organisation set: `2026_11_16_301000_…`).
- **S2-6c-1:** `2026_11_17_420000_add_grouped_renewal_receipts` (organisation set: `2026_11_17_301100_…`).

Membership's specifics are in guides `membership/40`, `41` and `42`. This guide keeps the **database patterns** they use.

## 1. A partial unique index decides who wins

**The problem:** two processes may each try to settle the same thing, such as a held exclusion that is both executed (on its date) and cancelled (by an annulment).

**The pattern:**
- **Don't store a mutable "state" column and update it with a check-then-write.** Settle by inserting the **final row**, and let one partial unique index admit only one:

```sql
CREATE UNIQUE INDEX org_membership_push_receipts_one_final ON org_membership_push_receipts (organisation_id, part_id)
  WHERE status IN ('applied', 'cancelled') OR (status = 'inapplicable' AND reason <> 'target-not-yet-applied');
```

- **Insert with `ON CONFLICT DO NOTHING RETURNING seq`.**
  - A row back means you won.
  - **No row** means another final row exists: read it back and follow it.
- **While the other row is still uncommitted, PostgreSQL waits for that transaction.** It then inserts if that transaction rolled back, or does nothing if it committed. This is what makes the race safe; the PostgreSQL race tests prove it (`PostgresHeldExclusionRaceTest`).
- **Claim before you change anything else** in the same transaction. The executor claims, then appends the fact (guide `membership/41`).
- **Keep the readers' predicate identical to the index's predicate** (`PostgresPushReceiptStore::FINAL`). A mismatch was a real defect, found only on PostgreSQL.

## 2. A unique marker inserted first (group idempotency, D-177 M-8)

`org_membership_push_groups` has its primary key on `(organisation_id, resolution_id, group_id)`.
- **It is inserted inside the group's transaction, before any other write.** A second part for the same group fails there, and nothing else is written.
- Lock order is H-2: the organisation's clock row, then the marker, then the records.

## 3. Insert-only tables

Held parts, group markers and receipt pairs are **never updated or deleted**: one trigger function raises on UPDATE, DELETE and TRUNCATE (`… is insert-only`).
- **"Done" is a new row elsewhere** (a final receipt), never a change.
- **Tests assert the refusal message**, so a later migration cannot quietly drop the trigger.

## 4. Narrowing a CHECK as rules are decided

The receipts' status CHECK was **replaced twice**: S2-6b-1 added `held` / `cancelled` (D-272), and S2-6c-1 added multi-record `applied`. Each time:
- **DROP and ADD the whole constraint by name.** No partial edits; the new text is the complete rule.
- **Every relaxation is scoped to its kind:**
  - `held` / `cancelled` only for `exclusion`;
  - an empty-fact `applied` only for `annulment`;
  - a multi-record `applied` (`membership_id` NULL) only for `renewal` / `annulment` with more than one fact.
- **The previous text is restored by `down()`,** which refuses while rows depend on the new shape (guide 05).
- **The pairs live in a child table with foreign keys** (`org_membership_push_receipt_facts`), not in a JSON blob, so every named record is checked.

## 5. Parity

Every table exists in both sets with the same SQL. The only difference is the F-13 foreign key: `organisations` centrally, `organisation_identity` per organisation (guide 04). `OrganisationMigrationsTest` compares them; new tables are added to its `LEDGER` list, and the central file to `MembershipLedgerIsolationTest::ALLOWLIST`, one exact path each.

## For administrators

**Development and test only.** Every migration named here needs PBDIGIT-359's signed approval before production.
- **Organisation-set migrations are applied only by provisioning,** never by the central `php artisan migrate`.
- **Rollbacks refuse** while data depends on them.

**Traceability:** PBDIGIT-354 · D-177 (H-2, M-8), D-246, D-259, D-270, D-272, D-273 · guides 04, 05, 06; `membership/40` … `42`.
