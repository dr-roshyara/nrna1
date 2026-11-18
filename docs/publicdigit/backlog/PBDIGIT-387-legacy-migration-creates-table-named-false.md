# PBDIGIT-387: a legacy migration creates a table named `false` (F-2)

**Status (2026-11-18, D-289):** OPEN. **Option A decided: production state first**, then a no-op (if pending) or a forward removal (if applied), each a separate test-first change.
- It runs on the central (Election production) database.
- *History:* OPEN (created 2026-11-18) · waiting on a Principal decision · not authorised · **Context:** Election (legacy) · **Kind:** defect in the migration baseline
**Found by:** the architecture-based migration review (§7, §12 F-2).

## Finding (verified by reading the file)

`database/migrations/2026_05_19_215036_fix_election_memberships_unique_index_mysql_compat.php` contains a stub with a wrong table name:
- `up()` runs `Schema::create('false', …)` (`id`, timestamps);
- `down()` runs `dropIfExists('false')`.

It does not touch `election_memberships`. According to its header, the intended fix is `2026_05_20_085627`.

## Options

- **(a)** Leave it. Production gets an empty table named `false`.
- **(b)** Correct it to a no-op through a deliberate, test-first change, before signing.
  - If production evidence shows it has already run, drop the table instead, with a new forward migration.

**Recommendation (not a decision):** (b).

**Related:** PBDIGIT-359, D-288.
