# C-0 evidence: the Communication boundary guard and the context skeleton (PBDIGIT-446; D-548)

- **Authority:** D-548 (plan Rev 2.4.1 approved; C-0 authorised). **Base:** `79879b283`; worktree `<c0-worktree>`, branch `communication/pbdigit446-c0`. The main tree was not used for any run.
- **Scope:** `tests/Architecture/CommunicationBoundaryTest.php` (new), `app/Contexts/Communication/README.md` (new; the skeleton), `docs/knowledge/schema/bounded-contexts.yaml` (+ `communication`). **No PHP production code; no database; no route.**
- **Command:** `php -d memory_limit=-1 vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php <test>`; Architecture suite: `vendor/bin/phpunit --testsuite Architecture`.

| Step | Result | File |
|---|---|---|
| RED (test first, no context) | 1 failure: the context folder does not exist; the 12 planted cases and the allowed-source checks already pass | `red/guard-and-map.txt` |
| GREEN, first attempt | the guard flagged the skeleton's own README (it quoted the banned names); the README was reworded, the guard not weakened | (see guide 01, pitfalls) |
| GREEN | guard OK (17 tests, 22 assertions); context map OK (7) | `green/guard.txt`, `green/context-map.txt` |
| Architecture suite | 575 tests; 72 errors = the known 08006 database-connection baseline; none involves Communication | `green/architecture-summary.txt` |
| knowledge-lint | all 37 governed documents pass | (console) |
| Planted F1 | a Membership import in `Domain/` → flagged twice (forbidden; another context outside Infrastructure) | `faults/F1-membership.txt` |
| Planted F2 | `table("users")` in an `Infrastructure/` adapter → flagged (adapters are not exempt from the bans) | `faults/F2-users-in-adapter.txt` |
| Planted F3 | an Organisation published import in `Application/` → flagged (adapter-only rule) | `faults/F3-context-outside-infra.txt` |
| Planted F4 | a legacy newsletter table in a `.sql` file → flagged (every extension is scanned) | `faults/F4-legacy-table-in-sql.txt` |
| Control | the same Organisation import in `Infrastructure/` → OK | `faults/C1-context-in-infra-allowed.txt` |
| Cleanup | planted files removed; only the README remains; guard OK | `faults/after-cleanup.txt` |

Paths are redacted (`<c0-worktree>`, `<path>`).
