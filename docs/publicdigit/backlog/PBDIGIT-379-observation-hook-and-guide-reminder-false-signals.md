# PBDIGIT-379: Two false signals in engineering automation (post-commit R2; guide reminder on `app/**/*.md`)

**Status:** OPEN (first filed by mistake under the taken ID PBDIGIT-375 in `434924346`, renumbered here; found 2026-11-16 by Session A during the S2-6c preflight) · **Context:** engineering tooling (no product story) · **Severity:** low (advisory messages; nothing blocks) · **Not changed:** the shared hooks, by instruction

## Findings (verified)

1. **Post-commit R2 is a structural false positive.**
   - **Where:** `scripts/observations/git-hooks/post-commit`.
   - **Step 1** runs `test-presence-observer.php HEAD~1..HEAD` and correctly reports "production changes accompanied by test changes".
   - **Step 2** passes **only** the changed `app/*.php` files to `observe.php --source=commit`. Its test-presence input therefore never contains the tests, so rule R2 ("Production behavior changed without accompanying tests") fires for every commit that touches `app/`.
   - **Evidence:** commit `292947c0e` (4 test files) printed both messages.
2. **The developer-guide reminder counts documentation under `app/` as code.**
   - **Where:** `.claude/scripts/dev-guide-reminder.sh` maps `app/<seg>/…` to a guide area.
   - **Example:** `app/developer_guide/TRANSLATIONS.md`, removed by `25cd21b2d` (PBDIGIT-361), yields the area `developer_guide` and a reminder no guide can satisfy.

## Acceptance

- R2 is evaluated on the commit's full file list (or step 2 reuses step 1's result).
- The reminder ignores non-PHP files under `app/`, or the stray file location is resolved.
- Both are covered by a test, without silencing genuine reminders.
