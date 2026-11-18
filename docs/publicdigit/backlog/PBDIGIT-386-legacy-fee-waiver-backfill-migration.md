# PBDIGIT-386: the legacy migration that waives unpaid fees (F-1)

**Status (2026-11-18, D-289):** OPEN. **Option A decided: production state first; the file stays unchanged.**
- The Principal states that Membership is in development, so `members` should be empty and the update would change 0 rows.
- One read-only check settles it: `SELECT count(*) FROM members;` on production (environment reconciliation §5).
- *History:* OPEN (created 2026-11-18) · waiting on a Principal decision · not authorised · **Context:** Membership (legacy fee model) · **Kind:** production data risk in the migration baseline
**Found by:** the architecture-based migration review (`docs/publicdigit/platform/reviews/2026-11-18-g1-4-architecture-based-migration-readiness-review.md` §7, §12 F-1).

## Finding (verified by reading the file)

`database/migrations/2026_04_15_140049_backfill_active_members_fees_status_to_exempt.php`:
- `up()`: `DB::table('members')->where('fees_status','unpaid')->where('status','active')->update(['fees_status' => 'exempt'])`;
- `down()` is **empty** ("to revert, manually update members back").

**If it has not run on a production database, the first production `migrate` would waive every active member's unpaid fee, irreversibly.** Signing the baseline would approve it.

## Options (for the Principal)

- **(a)** Obtain production state first (review §11 item 7). If it is already applied, it only needs recognition.
- **(b)** If it is pending, neutralise it: make `up()` a no-op through a deliberate, test-first change. The manifest is then redrafted.
- **(c)** Keep it, accepting the waiver as intended.

**Recommendation (not a decision):** (a), then (b) if pending.

**Related:** PBDIGIT-322 (legacy fee status writers), G1-3 (legacy freeze), PBDIGIT-359, D-288.
