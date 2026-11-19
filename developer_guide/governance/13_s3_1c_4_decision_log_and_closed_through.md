# 13. S3-1c step 4: the DecisionLog and `governanceClosedThrough`

**Purpose (business).** "Who held which office on 1 October?" must have one stable answer, today and next year. That needs (1) an order of everything Governance recorded, and (2) a point up to which the record is complete: nothing recorded at or before it can still appear later. S3-1d (AuthorityCheck, office coverage) and the participation rule K-7 will "close, then read" against that point (D-216 (1)).

**Where it fits.** Infrastructure, organisation database. Organisation migration `2026_11_19_400300_create_governance_decision_log`; `PostgresGovernanceStore::write` (the head first); `GovernanceDecisionLogCloser`; `RecordingAtOrBeforeBoundaryRefused`. **Not** the Governance Profile decision history of the configurability brainstorm (PBDIGIT-395), which is undecided.

## Tables
| Table | Holds |
|---|---|
| `gov_decision_log_heads` | one row per organisation: `last_seq`, `last_recorded_at`, `closed_through` |
| `gov_decision_log` | one entry per successful commit: `seq` (1, 2, …), `idempotency_key`, `recorded_at`; recorded once (trigger) |

## How a commit uses it (all in the command's one transaction)
1. `INSERT … ON CONFLICT DO NOTHING` the head, then `SELECT … FOR UPDATE`: **the head is always the first lock**, so commits of one organisation are ordered and never deadlock.
2. One database clock reading `t`. If `t ≤ closed_through` or `t < last_recorded_at` → `RecordingAtOrBeforeBoundaryRefused`, rolled back, nothing written.
3. Aggregates (step 2/3), then `gov_recordings` and the log entry `seq = last_seq + 1`, both with `recorded_at = t`; the head advances.
4. Outbox rows.

A replay, a refusal or a failure adds **no** entry.

## Closing
```php
$closedThroughMicros = (new GovernanceDecisionLogCloser($connection))->closeOrRead($organisation); // ?int, epoch µs
```
- Free head: `closed_through = t` (the database clock), unless that would move it backwards (regression guard: logged as `governance.decision_log.clock_regression`, no advance).
- Busy head: `FOR UPDATE NOWAIT` (SQLSTATE 55P03) → no wait; the **last committed** boundary is returned.
- Refused inside an open transaction. `null` = never closed.
- **Not wired to a consumer yet:** S3-1d defines the port that calls it (close, then read). No route or scheduler entry.

## Testing (throwaway cluster)
```bash
MEMBERSHIP_PG_IMAGE=docker.io/library/postgres:15@sha256:7da5d534f1ffcdb2f69efa6e466a7a29ff89eefd611c7b50c4d69aa77fd4a822 \
  bash scripts/testing/membership-pg.sh tests/Feature/Contexts/Governance/Organisational/PostgresDecisionLogTest.php
```
Evidence (2026-11-19): RED 8 errors + 1 failure (tables and closer missing) → GREEN 9; all Governance PostgreSQL 28 OK (the step 2/3 atomicity and race tests now also count the log); Architecture 395 (4 known).

## Administrator notes
None for development/test. Production: not authorised (D-288); when it is, this migration needs its manifest approval like the others in the Governance organisation set.

## Pitfalls
- Never take another Governance lock before the head in a commit (lock order).
- Never close inside a command's transaction; never adjust `closed_through` by hand (the tests do, only to simulate a clock regression).

**Traceability:** D-216 (1), GD-11, GD-12 · D-335 · plan `docs/plans/20261119-0252-…` §4 item 5, §5 task 6 · Membership precedent `LedgerClockCloser` (D-209) · PBDIGIT-389.
