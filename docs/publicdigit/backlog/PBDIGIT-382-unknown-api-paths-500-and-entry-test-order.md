# PBDIGIT-382: Unknown `/api/v1` paths answer 500; `OrganisationEntryHttpTest` depends on test order

**Status:** OPEN (found 2026-11-17 by Session A in the PBDIGIT-368 S-8 slice) · **Kind:** robustness / test hygiene · **Severity:** low · not caused by S-8

## Findings (verified)

1. **Unknown paths answer 500.** For a signed-in member, a path under `/api/v1/` that was never registered answers **500**, not 404. `DebugRoutesRemovedTest` shows a never-existing path and the removed `test-auth` answer the same status.
   - **Cause: not established.** The application log could not be read in this session.
   - Exception rendering (`bootstrap/app.php`, `shouldRenderJsonWhen`) or a middleware on the not-found path are candidates.
2. **`OrganisationEntryHttpTest` depends on test order.** It calls `markTestSkipped` **before** `parent::setUp()`. When any other test runs before it in the same process (even the file itself twice), each test errors as well as skipping. Alone, or after certain tests, it skips cleanly.

## Acceptance

- An unknown `/api/v1` path answers 404 JSON, with a test.
- The skip happens without a later error, in any order, with a test run demonstrating it.
