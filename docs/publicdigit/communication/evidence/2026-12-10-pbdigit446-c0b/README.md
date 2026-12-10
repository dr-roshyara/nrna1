# C-0b evidence: the fix-up of the Communication boundary guard (PBDIGIT-446; review C0R-1 … C0R-9)

- **Authority:** D-548 (C-0) and the Principal's GO for the fix-up C-0b, "all 9, then close" (2026-12-10; recorded at close).
- **Base:** C-0 at `0d0cf39f6` (branch `communication/pbdigit446-c0`, worktree `<c0-worktree>`). **Every run file names its HEAD** (C0R-7): the runs executed on `0d0cf39f6` plus the uncommitted C-0b changes, which the C-0b commit contains exactly.
- **Changed:** `tests/Architecture/CommunicationBoundaryTest.php`, `docs/knowledge/schema/bounded-contexts.yaml` (comment placement), guide `developer_guide/communication/01_c0_boundary_guard.md`. **No production PHP.**

| Step | Result | File |
|---|---|---|
| RED | 41 new planted cases (and 4 renamed expectations), two new adapter-rule assertions and a new allowed-references test, against the C-0 patterns: 33 failures (the rest are C0R-9 coverage cases the old rules already caught) | `red/guard.txt` |
| GREEN | 59 tests, 70 assertions, OK | `green/guard.txt` |
| Context map | OK (7) | `green/context-map.txt` |
| knowledge-lint | all documents pass | `green/knowledge-lint.txt` |
| Architecture suite | 617 tests; 72 errors = the 08006 baseline; none other | `green/architecture-summary.txt` |
| G1 (C0R-1) | a grouped Membership import in `Domain/` → flagged | `faults/G1-grouped-membership.txt`, source in `faults/sources/` |
| G2 (C0R-2) | a legacy newsletter job in `Infrastructure/` → flagged | `faults/G2-legacy-job-in-adapter.txt` |
| G3 (C0R-6) | another context's Domain in `Infrastructure/` → flagged | `faults/G3-other-domain-in-adapter.txt` |
| G4 (C0R-3) | `table("users as u")` in `Infrastructure/` → flagged | `faults/G4-users-alias-in-adapter.txt` |
| Control C2 | a published Organisation read in `Infrastructure/` → OK | `faults/C2-published-in-adapter-allowed.txt` |
| Cleanup | planted files removed; only the README remains; OK | `faults/after-cleanup.txt` |

| Finding | Fix |
|---|---|
| C0R-1 | new rule "a grouped or aliased context import" (grouped `{`, `use App\Contexts;`, `use App\Contexts\X;`, `… as`); `otherContextsIn` matches without a trailing separator and with doubled backslashes; planted cases incl. `User::class`, `$table = 'members'`, `Schema::table('members'` |
| C0R-2 | rule "a legacy newsletter class": any `App\(Models|Services|Jobs|Mail|Events|Listeners|Http|Exceptions|Notifications|Policies)\…Newsletter…`; `App\Contexts` excluded so K-5's `sendNewsletter` stays allowed (allowed-source check) |
| C0R-3 | optional `public.` prefix and `as alias` in both table rules |
| C0R-4 | fixed, not scoped out: models `Member*` (Membership*, MemberImportJob), `ElectionMembership`, `CommitteeMemberProjection`, `OrganisationUser`, `UserOrganisationRole`; tables from database/migrations incl. `membership_*`, `member_directories`, `member_import_jobs`, `organisation_users`, `user_organisation_roles`, `committee_member_projection`, `newsletter_*` |
| C0R-5 | guide corrected; a planted case documents that prose reading like SQL fails closed |
| C0R-6 | rule "another context's Domain or Infrastructure" in every file (adapters included); Application `Published` listing (A-3) still arrives per slice |
| C0R-7 | HEAD in every run file; fault sources kept; knowledge-lint output kept |
| C0R-8 | the yaml entry has its own PBDIGIT-446 comment |
| C0R-9 | one planted case per alternative (freeze class, `election_memberships`, backtick, INTO/UPDATE/TABLE) |

Paths are redacted (`<c0-worktree>`, `<path>`).

## Re-check of C-0b (`626f64b77`): VERIFIED WITH OBSERVATIONS → completed in the same fix-up (`recheck/`)
The re-check found C0R-1 and C0R-6 only partly closed. Because the Principal's GO was "all 9, then close", they were completed before closing. Runs on `626f64b77` + the uncommitted changes, which the follow-up commit contains exactly.

| Finding | Fix | Evidence |
|---|---|---|
| C0bR-1 (medium) | the rule "a grouped or aliased import" now covers the legacy namespaces (`App\\Models|Services|Jobs|Mail|Events|Listeners|Http|Exceptions|Notifications|Policies`): grouped, aliased, root imports; deeper namespace imports recognised by the folder they name (`use App\\Http\\Controllers;`) | planted H1, H3 |
| C0bR-2 (medium) | a grouping anywhere below another context (Shared and Communication excepted) | planted H2 |
| C0bR-3 (low) | the namespace rules and `otherContextsIn` are case-insensitive | planted cases |
| C0bR-4 (low) | the legacy tables listed exactly (no `newsletter_*` / `membership_*` wildcard), so Communication's columns such as `newsletter_series_id` pass | control C3; allowed-source test |
| C0bR-5 (info) | the stray docblock removed | diff |
| C0bR-6 (info) | no action | — |

- RED: 14 new planted cases (and 5 renamed expectations: the rule is now "a grouped or aliased import") + 3 new allowed sources → 15 failures (`recheck/red/guard.txt`). GREEN: 73 tests, 87 assertions, OK.
- Planted against the real tree: H1 a grouped model import, H2 a nested grouped context import, H3 a namespace import — each flagged in `Infrastructure/`; control C3 (own column + a published read) OK; cleanup OK.
- Context map OK; knowledge-lint OK; Architecture 631 tests, 72 errors = the 08006 baseline.
