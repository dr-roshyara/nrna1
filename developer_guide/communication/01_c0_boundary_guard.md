# 01 · The Communication boundary guard and the context skeleton (C-0)

## Purpose
Before Communication has any code, fix what it may never touch. Communication learns who the members are only through Organisation's published reads (D-210), never through the login address (D-354, D-179), and it is a new build, not the frozen legacy newsletter (D-310, D-312, D-331). The guard is the context's **first test** (plan Q-5; D-548).

## Where it fits
- `app/Contexts/Communication/` — the context root. In C-0 it holds only `README.md` (ownership, consumed contracts, bans by reference). Layers `Domain/`, `Application/`, `Infrastructure/` arrive from C-1 on.
- `tests/Architecture/CommunicationBoundaryTest.php` — the guard.
- `docs/knowledge/schema/bounded-contexts.yaml` — the `communication` entry; `BoundedContextMapCompletenessTest` requires every `app/Contexts/*` folder to be mapped and every `code_path` to exist.

## Key rules (as committed)
1. **Bans in every file under the context, any layer, any extension** (`forbiddenIn()`):
   - a Membership type (`App\Contexts\Membership\…`, also double-backslashed in strings);
   - the models `Member`, `User` and the legacy newsletter models;
   - the legacy newsletter service (and its freeze class);
   - any `org_membership…` name;
   - the tables `members`, `users`, `election_memberships` and the legacy newsletter tables — when quoted (`'users'`, `"members"`, `` `users` ``) or after `FROM` / `JOIN` / `INTO` / `UPDATE` / `TABLE` in SQL.
2. **Adapter-only imports** (`otherContextsIn()`): a `.php` file outside `Communication/Infrastructure/` may not name `App\Contexts\<Other>\…`. `Shared` and `Communication` are allowed. Infrastructure adapters may import **published** Organisation/Governance contracts — but the bans in rule 1 still apply to them.
3. **Never vacuous:** the context folder must exist and contain at least one file.

```php
// how the tree test applies the shared rule
foreach (self::files() as $path => $source) {
    foreach (self::forbiddenIn($source) as $rule) {
        $violations[] = "$path: $rule";
    }
}
```

## Design decisions
- **Wide scan (all extensions)** — SQL in a `.sql` file or a Blade/Markdown note can leak a table name as easily as PHP (Q-5).
- **Prose is allowed, quoted names are not** — "members of the scope" passes; `'members'` does not. This keeps the rule precise enough to live with.
- **The rule and its proof share one function** (`forbiddenIn`), so the planted cases prove exactly what the tree test enforces.
- **Not in C-0:** the per-symbol allowance list of PBDIGIT-398 and Deliberation's half; the published-language listing (A-3) arrives per slice.

## How to extend
- A new banned source → add a pattern to `FORBIDDEN` **and** a planted case to `planted()`.
- A new consumed contract → an adapter under `Infrastructure/` behind a Communication-owned port; list only Application published types (D-408).

## Testing
```bash
php -d memory_limit=-1 vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Architecture/CommunicationBoundaryTest.php
```
17 tests (12 planted cases). Evidence, including planted faults against the real tree: `docs/publicdigit/communication/evidence/2026-12-10-pbdigit446-c0/`.

## Pitfalls
- **Documentation inside the context is scanned too.** The first README quoted the banned names and the guard failed on it. Describe the bans and point to the test; do not copy the list into the folder.
- Run tests in a worktree, not the main tree; restore `bootstrap/cache/services.php` afterwards.

**Traceability:** PBDIGIT-446 C-0 · D-548 · ADR_20261210_1200 · plan Rev 2.4.1 Q-5, §4.2 · D-210, D-354, D-179, D-310, D-312, D-331 · PBDIGIT-398 (Communication half) · PBDIGIT-406 S6-a.
