# Independent review: Governance S3-1d-1, the knowledge boundary for queries (commit `9945aed07`)

> **Record note (Session A, 2026-11-23).** The reviewer was a fresh Claude subagent of the same model family as the implementer (not a human or external review), commissioned under the Principal's accepted instruction ("Verify and independently review S3-1d-1"). It was read-only. **Everything between the two rules is the reviewer's report verbatim**, recovered from the subagent hand-back, unedited. Session A's addendum follows the second rule. Saved at the Principal's direction of 2026-11-23 (D-359).

---

S3_1D_1_READY_WITH_NON_BLOCKING_NOTES

This review was done by an AI of the same model family as the implementer (Claude). It is not a human review and not an external one. I only read and ran tests; I changed nothing. Acceptance is the Principal's decision.

## What I inspected
- Every file in commit 9945aed07 (`git show --stat`: 26 files, +823/−4):
  - the five Application files;
  - `PostgresGovernanceKnowledge`, `RoutedGovernanceKnowledge` and the provider binding;
  - both tests, guide 17 and the 00_index row;
  - the plan diff, the PBDIGIT-389 row diff, and the evidence folder (README, SHA256SUMS, files 01 to 10).
- `GovernanceDecisionLogCloser.php` (all of it) and `PostgresGovernanceStore.php` lines 95–235 (decide/commit/write: head lock and boundary refusal).
- Plan 20261123-0904: §2, §3 item 1, §4 S3/S4, §5, §8a, §9, §10.
- Blueprint A-01 (lines 85–96) and G-Q1 (lines 97–110), plus T1-5, GQ-1 and GQ-3 (lines 310–313).
- D-357 (strategic discovery record, line 2255).
- `ContainerRoutedOrganisation::connectionFor`, and the pgsql/read-write settings in `config/database.php`.

## What I did not inspect
- I did not re-run the Governance unit/PostgreSQL suites, the Architecture suite or deptrac. I relied on evidence files 07–10.
- I did not find the source of the one PHPUnit deprecation in the PostgreSQL run.
- I did not inspect how Platform builds organisation connection configs, beyond `connectionFor`.
- I did not review S3-1c itself, except where this slice depends on it.
- RED-before-GREEN timing cannot be checked from git: RED, GREEN and the evidence are all in one commit.

## Facts
- **Unit test:** `php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Unit/.../KnowledgeBoundaryQueryTest.php` gave OK (8 tests, 16 assertions).
- **PostgreSQL test:** run through the isolated harness (postgres:15 pinned digest) on `PostgresGovernanceKnowledgeTest.php`.
  - The guard confirmed `membership_pg_isolated`.
  - Result: 7 tests, 19 assertions, 1 deprecation; suite exit 0.
  - This matches 04-pg-green.txt.
  - The harness wrote its own output to a `/tmp/tmp.*` directory, outside my scratch area. That is the script's behaviour, not something I chose.
- **Checksums:** `sha256sum -c SHA256SUMS` passed for all 11 entries.
- **Evidence scan:** a grep for home paths, e-mail addresses and secret words found nothing. Paths are redacted to `<repo>`.
- **RED:** 01 and 02 show "class not found" (unit 8 errors; PostgreSQL 7 errors per the README).
- **Mutants** (≥-request-moment rule removed):
  - Unit: 2 tests fail, at test lines 66 and 97 (05).
  - PostgreSQL: the busy-head test fails (06).
- **Architecture** (09): 4 failures, all in Election/GovernanceRuntime/C25 areas and unrelated to Governance S3-1d. **Deptrac** (10): 0 violations, 0 errors.

## Findings

**F1: PASS. Hexagonal boundaries are respected.**
- **Application imports:** only `Shared\Domain\ValueObjects\TenantId` and own-namespace classes (`Ports/GovernanceKnowledge.php:7-8`, `KnowledgeBoundaryQuery.php:7-8`). `BoundaryReading`, `KnowledgeState` and `KnowledgeBoundary` import nothing. There is no Laravel, Eloquent, HTTP or DB code.
- **Port ownership:** the Application layer owns the port (`Ports/GovernanceKnowledge.php:16`). The Infrastructure classes implement it (`PostgresGovernanceKnowledge.php:17`, `RoutedGovernanceKnowledge.php:16`), and the provider binds the routed version (provider diff, +2 lines).
- **Routing:** the routed adapter asks `connectionFor($organisation)` on every call (`RoutedGovernanceKnowledge.php:24`). That throws `NotTheRoutedOrganisation` for any other organisation, or when there is no routing context (`ContainerRoutedOrganisation.php:49-56`). The test at PostgresGovernanceKnowledgeTest.php:232-241 proves this.
- **Precedent:** Membership adapters (`RoutedLedgerBoundary` etc.) use the same Platform published-connection pattern.
- **Table access:** only `gov_decision_log_heads` is touched, through the S3-1c closer. Each call is scoped to one organisation (`TenantId`).

**F2: PASS. Close-then-read follows A-01 / G-Q1 (a), (b), (d).**
- **Order:** the clock is read in its own autocommit statement before the close (`PostgresGovernanceKnowledge.php:28`). Then `closeOrRead` runs (`:30`). The closer reads the committed boundary in a new statement after the commit or the busy branch (`GovernanceDecisionLogCloser.php:68,71-75`).
- **Ordering is tested in effect:** if the clock were read after the close, `closedThrough < requestedAt` on every successful close, and the first PostgreSQL test (Closed expected) would fail.
- **The Closed rule:** `closedThrough !== null && closedThrough >= moment` (`KnowledgeBoundaryQuery.php:48-51`). A never-closed boundary (null) is NotClosed.
- **Busy head:** `FOR UPDATE NOWAIT` raises SQLSTATE 55P03. The rollback is absorbed and the older committed value is returned (`Closer:53,61-68`). It is then NotClosed unless that value is already ≥ the request moment, which is sound (see F3).
- **Regression against `last_recorded_at`:** there is no advance, so the result is NotClosed unless the old boundary is ≥ the request moment.
- **Organisation never recorded:** the closer creates the head row and closes it, so the answer is Closed. This is correct: no recording can now take a time at or before the boundary. It is tested at :171-174.
- **Earlier τ:** `τ < requestedAt` returns HistoryNotKept (`:39-41`), per D-357. There is no historical reconstruction anywhere.

**F3: PASS (reasoned). I found no path where incomplete knowledge becomes Closed.**
- **Why A-01 holds:**
  - Every recording takes the head row FOR UPDATE: inside `decide()` at Store:117, standalone at Store:196-199.
  - It reads `t` under that lock and refuses `t ≤ closed_through` or `t < last_recorded_at` (Store:197-202). It keeps the lock until commit.
  - The closer can only set `closed_through` while it holds the same lock with NOWAIT. So at that moment no recording is in flight, and every earlier recording is committed. It sets `closed_through` to its own clock reading, and only when that reading is not before `last_recorded_at` or the current `closed_through` (Closer:50-59).
- **A recording committed between the clock read and the close:**
  - If it has already committed, the close succeeds and that recording lies inside the boundary.
  - If it still holds the lock, the close is busy and the old boundary (< requestedAt) gives NotClosed.
  - If it is still creating the head row, the closer's INSERT hits the 200 ms lock_timeout, `committed()` finds no row, the result is null, and the answer is NotClosed (Closer:40-47).
- **`closed_through` ahead of the clock** (the clock regressed after an earlier close): the result is Closed. Under A-01 this is still correct, because every recording with `t ≤ closed_through` is refused, so knowledge up to that boundary is complete. (See F5 for the documentation mismatch.)
- **Precision:**
  - **Clock text round trip:** `clock_timestamp()::text` → `?::timestamptz` (Closer:50,59) keeps microseconds exactly. It is read and re-parsed in the same session (TimeZone/DateStyle), including offsets with seconds.
  - **PostgreSQL 15 (as tested):** `extract(epoch …)` returns numeric, so `*1000000::bigint` is exact for both values (`PostgresGovernanceKnowledge.php:28`, Closer:73).
  - **PostgreSQL 13 or older:** `extract` returns double. At today's epoch the double spacing is about 0.24 µs. Rounding is monotonic, so distinct microsecond values stay distinct and the order is kept. No false `>=` is possible.
- **Latent assumption (observation only, no finding):** both clock reads use `selectOne`. On a Laravel connection with read/write split this would use the read PDO outside a transaction. The pgsql config has no read/write split today, and the closer's locked SELECT runs inside a transaction on the write PDO. If organisation connections ever get read replicas, the requestedAt clock and the consumers' state reads could come from a replica.

**F4: MINOR. `asKnownAt` is wider than D-357 and impractical for callers.**
- **Where:** `KnowledgeBoundaryQuery.php:36-46`; tests at :87-99.
- **What happens:** D-357 says "τ = the query moment only". `asKnownAt` also accepts τ in `[requestedAt, closedThrough]` (a window of microseconds) and returns Closed. For a later τ it returns NotClosed, which is the A-01 "τ > closedThrough → refused" rule.
- **The practical problem:** a caller cannot know requestedAt in advance. Any τ the caller works out itself (from PHP, or from an earlier database read) will be < requestedAt and therefore refused as HistoryNotKept.
- **The meaning problem:** after a Closed answer the consumer reads current state, which includes recordings after τ. A-01's "only records with record time ≤ τ count" is not enforced. D-357 accepts this for τ = now, but the `asKnownAt` signature suggests more than it delivers.
- **Impact today:** none, because there are no consumers yet. The risk is that S3-1d-2…4 rely on `asKnownAt` and get almost-always-refused answers.
- **Recommendation:** before S3-1d-2, decide one of two things:
  - S3-1d-2…4 use only `asKnownNow`, and `asKnownAt` is documented as "refuses any τ other than now"; or
  - `asKnownAt` is removed.
- Record the τ-sourcing rule in guide 17.

**F5: MINOR. The documentation overstates the clock-regression result, and that branch is untested.**
- **The claims:**
  - Guide 17 line 23: "a busy head (NOWAIT) or a clock regression returns an **older** boundary".
  - Commit subject and KnowledgeState.php:10 / KnowledgeBoundaryQuery.php:17: "NotClosed on … clock regression".
  - Test docblock :131: "a clock regression gives NOT closed".
- **What the code does:** when the regression is relative to a `closed_through` that is ahead of the clock, the stored boundary is newer than requestedAt and the answer is Closed (correct, per F3).
- **The PostgreSQL regression test** (:199-209) forces `closed_through = NULL`, so it never exercises the ≥ rule. The README admits this.
- **Missing case:** no test covers "regression against a non-null older boundary → NotClosed", or "boundary ahead of the clock → Closed".
- **Recommendation:**
  - Reword to: "a regression gives no advance; the answer is Closed only if the stored boundary still reaches the request moment".
  - Add both cases as PostgreSQL tests in a later authorised slice.

**F6: MINOR. Guide 17 line 40 states more than the guarantee covers.**
- **The claim:** "So the current state *is* the knowledge as at the request moment".
- **What actually holds:** after Closed, current state is a superset of the knowledge as at the request moment. It may include recordings committed after the close.
- **Status:** this is acceptable under D-357 ("close, then read the current state") and is never a negative answer from incomplete knowledge. The wording is still stronger than the guarantee.
- **Recommendation:** say "contains all knowledge up to the request moment (and possibly later recordings)".

**F7: MINOR. Some records are stale or inconsistent.**
- **Plan §10 "Next actions"** still lists "final approval" and "a separate go, then S3-1d-1" as open. §5, §9 and the status row say both are done.
- **PBDIGIT-389 row** reads "S3-1d plan PROPOSED … approved … implemented", and its authorisation column still says "not authorised", although S3-1d-1 had a go.
- **Port comment** `Ports/GovernanceKnowledge.php:13` says "Never waits on a busy head". That is true for the head lock. Creating the first head row can still wait up to 200 ms (Closer:40), a bounded wait inherited from S3-1c.
- **Recommendation:** fix these at the next record synchronisation.

**F8: PASS, with gaps noted. Tests and evidence.**
- **Results:** unit 8/8 and PostgreSQL 7/7 re-ran green here. Checksums verify. RED shows the classes missing. The mutant evidence shows the ≥ rule is checked by 2 unit tests and 1 PostgreSQL test.
- **Not covered:**
  - (a) a recording running concurrently between the clock read and the close (T1-5 (iii)); the plan defers this to S3-1d-3;
  - (b) the head-row creation race (the 200 ms lock_timeout path → null → NotClosed);
  - (c) the two regression cases in F5;
  - (d) GQ-3 (one boundary shared by three queries), deferred to S3-1d-4;
  - (e) what happens when the connection's default isolation is not READ COMMITTED.
- **Deprecation:** one PHPUnit deprecation remains in the PostgreSQL suite. Its source was not identified.
- **Chronology:** RED and GREEN share one commit, so git cannot show RED came first. Only the content of the evidence supports it.

## Conclusions
- **Facts:** both new tests pass (unit, and isolated PostgreSQL 15). The evidence verifies. The Application layer is free of framework code. The adapter uses only the routed organisation's connection.
- **Architectural conclusion:**
  - The implementation follows A-01 and G-Q1 (a), (b), (d) and D-357 for `asKnownNow`.
  - I found no path where incomplete knowledge yields Closed, including the busy head, regression, head creation, a recording between clock read and close, precision, and the text round trip.
  - The one Closed-under-regression case (boundary ahead of the clock) is still sound under A-01.
- **Notes for later (non-blocking):**
  - F4: settle how `asKnownAt` and τ are used before S3-1d-2 consumes them.
  - F5 and F6: correct the wording and add the two regression tests.
  - F7: fix the stale records.

---

## Addendum (Session A, not the reviewer), 2026-11-23
| Finding | Disposition |
|---|---|
| F4 | guide 17 pitfall: the queries use `asKnownNow` only (S3-1d-2 follows it) |
| F5 | guide 17 wording corrected; the two code comments and the two regression tests remain open (a later authorised slice) |
| F6 | guide 17 wording corrected |
| F7 | plan §10 and PBDIGIT-389 corrected; the port comment remains open (code) |
| F8 deprecation | identified: `config/database.php:66`, `PDO::MYSQL_ATTR_SSL_CA` (PHP 8.5), MySQL configuration, unrelated |

**Principal decision:** D-359, S3-1d-1 accepted for development and test; D-358, the term basis stored (option A).
