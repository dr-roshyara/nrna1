# PBDIGIT-443: the S-5 import report's reads share no snapshot

**Status:** OPEN (not scheduled) · created 2026-12-07 by Session A at the Principal's decision (D-508) · **Context:** Organisation (S-5 import, PBDIGIT-433) · **Found by:** the independent review of S-5 slice 5.5, finding R55-6 (`docs/publicdigit/architecture/reviews/2026-12-07-pbdigit433-s5-step5-slice5-5-independent-review.md`), **outside slice 5.5's scope** (§H 5.5 allows no port change).

## Observation (facts)
- `ImportReport::of()` (`app/Contexts/Organisation/Application/Import/ImportReport.php`, worktree `../nrna1-s5`, commit `8e511e3a1`) reads in separate autocommit statements, with no shared transaction or snapshot:
  1. `ImportStore::find`;
  2. `ImportRowStore::latestResults` (two statements);
  3. `ImportRowStore::keptIntents`;
  4. `ImportRunStore::runs`.
- **The reviewer's interleaving:**
  - `latestResults` sees no result while intent I is kept;
  - a concurrent run then writes `releaseWithResult(I, refusal)`;
  - `keptIntents` no longer sees I;
  - the row is reported `not-yet-attempted`, although it was `outcome-unknown` at the first read and `final` at the second.
- Other interleavings the reviewer traced give only a conservative `outcome-unknown`.
- **With no run in progress,** the report is consistent: all writes happen under the import lock.

## Question for a decision (not yet raised)
1. Must a report taken while a run is `running` be consistent? If so, by:
   - one read-only snapshot transaction (`REPEATABLE READ READ ONLY`) around the four reads (a port or adapter change); or
   - refusing or flagging a report while a run of the package is `running`?
2. Or is the documented limit enough for the minimum capability? Guide 12 part 5 says the report is consistent when no run is in progress (D-508).

## Not in scope
- S-5 slice 5.5 itself: its report states and precedence are accepted under D-508, with this limit documented.
- No change to the run lock or the executor.
