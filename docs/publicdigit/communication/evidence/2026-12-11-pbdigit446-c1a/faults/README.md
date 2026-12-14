# Planted faults (plan §11 A4; §7 (4))

## 1. Planted faults against the real tree — `tree/`
HEAD e7eff1cae + uncommitted C-1a changes. Temporary files were created under `app/Contexts/Communication/` (sources kept in
`tree/sources/`), the tree was scanned (`tree/scan-tree.php` → `tree/scan-tree-output.txt`) and the boundary test's two tree
tests were run (`tree/boundary-tree-test-output.txt`: Tests 2, Failures 2, exit 1). Then exactly those files (and the three
layer folders they needed) were deleted; `git status --porcelain` before and after is identical (`tree/status-before.txt`,
`tree/status-after.txt`: only the three intended C-1a test files).

| file | planted fault | reported |
|---|---|---|
| `Domain/Newsletter/PlantedFaultDomain.php` | `new \Carbon\Carbon()`; `time()` | `§5.1: Domain purity: carbon\carbon …`; `F10 (a): function time …` |
| `Application/PlantedFaultApplication.php` | `use …Communication\Infrastructure\Mailer`; `use …Organisation\Application\Published\MembersOfScopeAsAt` | `§5.1: layer …`; `rule 4: another context … (outside Communication Infrastructure)` |
| `Infrastructure/PlantedFaultInfrastructure.php` | `use App\Models\User`; `\current_organisation_id()` | `rule 3: prohibited: app\models\user`; `F4 (3): … app/Helpers/tenant.php` |
| `PLANTED-FAULT.md` | the text `App\Models\User`; "select email from members" | `§5.4: inventory name in text`; `§5.4: table, in SQL` |
| `Infrastructure/planted_fault.sql` | `SELECT email FROM users;` | `§5.4: table, in SQL` |
| controls `Domain/Newsletter/PlantedControlDomain.php` (TenantId, `mb_strlen(…, 'UTF-8')`, `sprintf('%s', …)`, `strlen`) and `Infrastructure/PlantedControlInfrastructure.php` (own Domain class, `new \DateTimeImmutable('now')`) | — | nothing (allowed) |

## 2. Faults in the scan (mutants) — `mutants/`
Each mutant is a scratch copy of the scan loaded BEFORE the autoloader (`<mutant>/bootstrap.php`), so the worktree file is never
edited. Harness change common to all copies (not a mutation): `repositoryRoot()` returns the worktree path instead of
`dirname(__DIR__, 3)` (a scratch copy lives outside the repository). `M0-control` is that harness change alone: **OK (632 tests)**.
Command per mutant: `php -d memory_limit=-1 vendor/bin/phpunit --no-configuration --bootstrap <scratch>/faults/mutants/<m>/bootstrap.php --do-not-cache-result tests/Architecture/CommunicationDependencyScanTest.php`.

| mutant (`mutation.diff`) | result | tests that caught it (excerpt; full list in `output.txt`) |
|---|---|---|
| M1 drop the lower-casing of names | 209 failures | N1, N2, N6–N10, N15, N30, N11 (all 162), … |
| M2 drop every F7 report | 15 failures | F-N13 (5), F-N18 (8), F-N25 `[$this, $name]`, CE-7 |
| M3 admit `%g` | 2 failures | CE-12 `sprintf('%g', $x)`; L8 (the declared conversion set) |
| M4 rule 4 (allowlist) before rule 3 (inventory) | 1 failure | N10 (a published, allowlisted Membership type) |
| M5 a PCRE error read as "no match" | 1 failure | `test_pcre_error_fails_closed` (N17) |
| M6 canonical prefix without the trailing separator | 1 failure | `test_F_N17_application_directory_is_not_app` |
