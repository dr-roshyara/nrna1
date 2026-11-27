# 08. Set-once markers, CHECKs derived from stored bytes, and committing before calling another context

**Origin:** 2026-11-27. These patterns come from three migrations:
- `PBDIGIT-419` S-6a: `2026_11_27_640000_identity_bootstrap_claims`;
- `PBDIGIT-420` GB-1: Governance organisation migration `2026_11_27_400500_create_governance_filed_documents`;
- `PBDIGIT-419` S-6c-1: `2026_11_27_650000_create_platform_founding_step_log`.

Each migration's own design is in its context guide (`identity/06`, `governance/25`, `platform/16`). This page keeps only the **general** PostgreSQL behaviour they rely on.

## 1. A permanent marker: set once, never cleared, never deleted
**Used by:**
- `identity_bootstrap_slots.redeemed_at` (INV-CLM-2: one bootstrap redemption per organisation for its lifetime);
- `platform_founding_step_log.delivered_at` (the code was delivered).

**The shape:** one trigger function for `BEFORE UPDATE OR DELETE … FOR EACH ROW` **and** `BEFORE TRUNCATE … FOR EACH STATEMENT`:
```sql
CREATE OR REPLACE FUNCTION … RETURNS trigger LANGUAGE plpgsql AS $$
BEGIN
  IF TG_OP = 'UPDATE' AND OLD.marker IS NULL AND NEW.marker IS NOT NULL
     AND NEW.key = OLD.key /* … every other column unchanged … */ THEN
    RETURN NEW;
  END IF;
  RAISE EXCEPTION '…: the marker is set once and never cleared, changed or deleted';
END $$;
```
**Why each part:**
- **Compare every other column,** or an UPDATE could rewrite the row while setting the marker.
- **TRUNCATE bypasses row triggers,** so it needs its own statement-level trigger. The same function works for it: `TG_OP = 'TRUNCATE'` falls through to the `RAISE`.
- **`RAISE EXCEPTION` without `USING ERRCODE`** gives SQLSTATE `P0001`. Tests assert exactly that code, so a refusal for another reason (a CHECK, `23514`) cannot pass for the trigger.
- **`CREATE OR REPLACE`:** `migrate:fresh` drops tables but not functions.
- **The migration's `down()` refuses** (see guide 05). Dropping the table would erase the permanent evidence.
- **The marker's row may exist without the marker ever being set,** e.g. a bootstrap slot created by a refused attempt. Readers must not treat "a row exists" as "the marker is set".

## 2. A CHECK derived from the stored bytes
**Used by:** `gov_filed_documents`:
```sql
content bytea NOT NULL,
byte_length integer NOT NULL CHECK (byte_length BETWEEN 1 AND 5242880 AND byte_length = octet_length(content)),
fingerprint text NOT NULL CHECK (fingerprint = 'sha256:' || encode(sha256(content), 'hex')),
```
**The point:**
- **The database guarantees the fingerprint and length belong to the stored bytes,** whatever the application sends. The adapter inserts them computed by the database itself (`'sha256:' || encode(sha256(doc.content), 'hex')` from `decode(?, 'hex')`), then compares with the value computed in PHP.
- **`sha256(bytea)` needs PostgreSQL 11 or later** (the harness uses 15).
- **Pass binary as hex** (`decode(?, 'hex')` with `bin2hex($bytes)`). PDO's default string binding is not safe for NUL bytes in `bytea`.

**A warning learned here (GB-1 review, GB1-1):** a failed statement's `QueryException` message contains **every binding**, here the whole document as hex, and Laravel logs it. Catch it at the adapter and throw a message with the SQLSTATE only, **without chaining** the original.

## 3. Commit before calling a component that opens its own transaction
**Used by:** `PostgresFoundingStepLog::startBootstrapOperation` before Identity's `IssueBootstrapClaim` (I-TDD-02 §9.3: the op id is recorded before the call, so a retry reuses it).
- **The write is one statement outside any transaction** (auto-commit). If the connection is inside a transaction, the method **refuses** (`LogicException`): the id must survive a rollback of the caller.
- **The component it calls refuses to run inside a transaction too.** Identity's claim operations "start their own transaction". So wrapping both in one transaction is impossible by design, not an oversight.
- **Consequence:** partial completion across the two is possible. It is repaired by repeating the step (idempotent parts plus the log), never by a distributed transaction.

## 4. `INSERT … ON CONFLICT DO NOTHING` waits for an in-flight UPDATE of the conflicting row
**Found in:** S-6a, planted fault F3; see guide 01 for the general lock-wait rules. An `INSERT … ON CONFLICT DO NOTHING` whose conflicting row is being **updated** by an uncommitted transaction **waits** for that transaction, then sees the result. So a "slot" insert can serialise against a concurrent update even without `FOR UPDATE`.
- **Do not rely on it.** Take the lock explicitly (`SELECT … FOR UPDATE` after the insert) where the design requires serialisation.
- **Test with a fault that removes BOTH the insert and the lock.** Removing only the lock leaves this accidental serialisation, and the test passes for the wrong reason.

**Traceability:** PBDIGIT-419 (S-6a, S-6c-1), PBDIGIT-420 (GB-1) · I-TDD-02 §4, §5, §9.3 · D-166, D-430, D-432, D-433.
