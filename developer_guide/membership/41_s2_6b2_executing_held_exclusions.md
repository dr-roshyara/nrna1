# 41: S2-6b-2: executing held exclusions on their date; D-205's second exception; execution versus cancellation (PBDIGIT-354)

**Status:** implemented test-first 2026-11-16. **Not wired in production**, by design: like scheduled resignations, it needs the Organisation calendar, which nothing binds before Organisation S4 (D-239; R-7; guard G3).
**Decisions:** D-246, D-259, D-270 (amends D-205), D-272. Builds on guide 40 (S2-6b-1).

## Business behaviour

The board decided on 3 November: "X is excluded from 13 November". The decision has been held since then (guide 40).
- **The first ledger close on or after 13 November writes X's End:**
  - kind exclusion, effective 13 November (even if the close runs later);
  - the board's provenance, and the instant the board adopted it, not the moment of execution.
- **If the board annulled the exclusion first,** it was cancelled and is never executed.
- **Two cases end the held exclusion as inapplicable instead:**
  - **X's period already ended** before the date (for example X's own scheduled resignation, executed first in the same close): `inapplicable(no-open-period)`, final.
  - **X has a resignation scheduled for a later date:** the exclusion is **not** refused. D-240 refuses only an End on or after the resignation's date, so the exclusion ends the period, and the declaration is later superseded (MI-3).

## Where it lives

| Layer | File | Role |
|---|---|---|
| Domain | `app/Contexts/Membership/Domain/Organisational/Member.php` → `decideHeldExclusionEnd()` | **D-205's second exception** |
| Infrastructure | `…/Infrastructure/Organisational/HeldExclusionExecutor.php` | closing step (a) for held exclusions |
| Infrastructure | `…/ClosingStepExecutions.php` | runs several closing-step executions in order (scheduled resignations first) |
| Infrastructure | `…/PostgresHeldPartStore.php` → `due()`; `…/PostgresPushReceiptStore.php` → `claimFinal()`, public `FINAL` | due query; the compare-and-swap |
| Application | `…/Application/Organisational/Push/PushedPartAuthority.php` → `evidenceOf()` | the part's evaluation as evidence, shared by the immediate and held routes |

**No migration in this step;** S2-6b-1's tables suffice.

## D-270: why the exception is narrow

`decideHeldExclusionEnd(id, period, decisionDate, effectiveDate, recordingDate, provenance, decidedAt)` throws `InvalidArgumentException` (a programming error) unless:
- the part is genuinely future (`decisionDate < effectiveDate`), and
- the provenance is an organ's **decision**.

The End kind is fixed to `exclusion`. It refuses `ExecutionBeforeEffectiveDate`, `PeriodNotFound`, `PeriodAlreadyEnded` and `EndNotAfterPeriodStart`.
- **`decideEnd` is unchanged** and still refuses an effective date after the decision date. A test proves this.
- **No flag, no global relaxation.**

## How execution and cancellation compete

Inside the close's transaction (the organisation's clock row is held), for each due held part:

1. Decide through the kernel.
   - **Business refusal** → `claimFinal(inapplicable(reason))`.
2. **Accepted** → in a **savepoint**:
   - **CLAIM first:** `INSERT … ON CONFLICT DO NOTHING RETURNING seq` of the final `applied` outcome.
   - **Not claimed** → a cancellation holds the part's one final outcome: append nothing.
   - **Claimed** → `appendWithinClose` with the part's command key and the close's `$t`.
   - **Domain refusal at record time (D-240)** → roll back the savepoint, then claim `inapplicable`.
3. **Anything else throws:** the whole close rolls back (fact, claim, `closedThrough`) and is retried.

**Why it is safe:** the partial unique index `org_membership_push_receipts_one_final` admits one final row per part.
- **Cancellation committed first:** the executor's claim inserts nothing, so no End is written.
- **Execution in flight first:** the annulment's `cancelled` insert **waits** for the close.
  - It then inserts nothing and re-reads `applied` (guide 40).
  - It follows the normal route and annuls the written End (its append waits on the clock row).
- **Two closes:** they serialise on the clock row (`FOR UPDATE NOWAIT`: the second does not execute). Even without that lock, the claim allows only one End (tested).

## Crash and retry

| Failure | Result |
|---|---|
| process stops anywhere before the close commits | everything rolls back; the part is still due; the next close executes it **once** (tested) |
| close committed, caller never heard | the part has its final outcome; no later close selects it |
| cancellation committed while a close retries | the retry's claim fails; nothing is appended |
| fact id, command key, fingerprint | derived from the part (`gov:<partId>`, `pushed-part:<partId>`), so a re-run writes the same End |

## Testing

```bash
php -d memory_limit=-1 vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Unit/Contexts/Membership/Domain/Organisational/HeldExclusionTest.php
MEMBERSHIP_PG_IMAGE=docker.io/library/postgres:15@sha256:7da5d534f1ffcdb2f69efa6e466a7a29ff89eefd611c7b50c4d69aa77fd4a822 \
  bash scripts/testing/membership-pg.sh --testsuite MembershipPostgres --filter 'PostgresHeldExclusion'
```

- **`PostgresHeldExclusionRaceTest`** (group `membership-race`, needs `pcntl`): real forked processes, each with its own connection. It covers:
  - execution in flight vs annulment;
  - cancellation in flight vs close;
  - six rounds released together;
  - two closes;
  - two executors without the close lock.
- **Mutation M1** (ignore a lost claim) is killed by two race tests (evidence).

## Pitfalls

- **Never append before claiming.** The claim is what makes a committed cancellation stop the execution.
- **Keep the order in `ClosingStepExecutions`:** scheduled resignations first (D-240).
- **"Governance" is forbidden vocabulary** in Membership's kernel and its persistence adapter (Slice 1a / 1b guards). Hence the names `decideHeldExclusionEnd` and `HeldExclusionExecutor`.
- **Don't construct the executor in `app/`** until S4 binds a production calendar (guard G3, extended in this step).

## For administrators

Nothing to configure and no migration. **Held exclusions are not executed in production yet:** that needs the Organisation calendar (Organisation S4) and an authorised wiring change. No producer of Governance parts exists before Governance S3.

**Traceability:** PBDIGIT-354 · D-205, D-209, D-239, D-240, D-246, D-259, D-270, D-272 · MI-3, MI-10, LC-4 · guides 32, 38, 40.
