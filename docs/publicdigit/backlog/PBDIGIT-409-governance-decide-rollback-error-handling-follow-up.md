# PBDIGIT-409: Governance `decide()`: rollback-error diagnostics and the catch-branch rollback (follow-up to PBDIGIT-399)

**Status:** PROPOSED · planned, not authorised (its own status) *(status line normalised by PDGE, 2026-12-14, on the Principal's instruction "fix the status lines now"; the story's own text below is unchanged)*

**Status:** NEW (created 2026-11-23 by Session A) · `PLANNED_NOT_AUTHORISED` · **Not authorised.** Nothing here is decided. · **Context:** Governance (Infrastructure, persistence) · **Kind:** technical follow-up (diagnostics, error fidelity)
**Found by:** independent review of PBDIGIT-399 (2026-11-22/23, verdict `PBDIGIT399_READY_WITH_NON_BLOCKING_NOTES`), findings 2 and 5. Recorded at the Principal's instruction ("record the first two observations as a narrowly scoped follow-up item"); **not part of D-350**.

## The two observations
1. **The swallowed rollback error is not logged** (finding 2). After a failed COMMIT, `PostgresGovernanceStore::forgetFailedCommit()` swallows the rollback's own exception so that it cannot hide the COMMIT failure (D-350). Its diagnostics are lost.
2. **Pre-existing: a lost connection while the decision runs can replace the original error** (finding 5). In `decide()`'s catch branch (`$this->db->rollBack(); throw $e;`), the `rollBack()` is not guarded. If the connection is lost during `$work`, the rollback's exception propagates instead of the original one. Not introduced by PBDIGIT-399.

## Business consequence
No evidence shows that either path records a wrong or duplicate decision: on both, the transaction is rolled back when the error occurs before COMMIT, and the request key's primary key prevents a second recording. This is not proven for a COMMIT whose outcome is genuinely unknown. The demonstrated cost is diagnostic: an operator may see a secondary error instead of the cause.

## Scope when authorised (proposal only)
- Log the swallowed rollback error in Infrastructure (no Domain or Application change).
- Guard the catch-branch rollback the same way, so the original exception always reaches the caller.
- Test first on the isolated PostgreSQL cluster; no retry; F-R2, atomicity, idempotency, locking unchanged.

## Not in scope
The residual "counter stays at 1 when Laravel does not recognise the rollback error as a lost connection" (review finding 1) is a documentation qualification inside PBDIGIT-399, unless the Principal decides otherwise.

**Traceability:** PBDIGIT-399 · D-350 · D-340 (2) · PBDIGIT-389.
