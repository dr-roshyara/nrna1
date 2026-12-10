# 01 · The Communication boundary guard and the context skeleton (C-0)

## Purpose
Before Communication has any code, fix what it may never touch. Communication learns who the members are only through Organisation's published reads (D-210), never through the login address (D-354, D-179), and it is a new build, not the frozen legacy newsletter (D-310, D-312, D-331). The guard is the context's **first test** (plan Q-5; D-548).

## Where it fits
- `app/Contexts/Communication/` — the context root. In C-0 it holds only `README.md` (ownership, consumed contracts, bans by reference). Layers `Domain/`, `Application/`, `Infrastructure/` arrive from C-1 on.
- `tests/Architecture/CommunicationBoundaryTest.php` — the guard.
- `docs/knowledge/schema/bounded-contexts.yaml` — the `communication` entry; `BoundedContextMapCompletenessTest` requires every `app/Contexts/*` folder to be mapped and every `code_path` to exist.

## Key rules (as committed)
1. **Bans in every file under the context, any layer, any extension** (`forbiddenIn()`; adapters included):
   - a Membership type (`App\Contexts\Membership…`, also double-backslashed in strings);
   - **a grouped or aliased import** — of `App\Contexts` or of a legacy namespace (`App\Models|Services|Jobs|Mail|Events|Listeners|Http|Exceptions|Notifications|Policies`): a grouping `{…}` anywhere below another context or a legacy namespace, `… as Alias`, `use App\Contexts;`, `use App\Contexts\X;`, `use App\Models;`, and any namespace import that names a folder under `app/` (`use App\Http\Controllers;`). They hide the target from the other rules (C0R-1, C0bR-1, C0bR-2). **Import classes, never namespaces**; groupings and aliases of Communication's own and Shared's namespaces stay allowed;
   - **another context's `Domain` or `Infrastructure`** (Shared and Communication excepted): even an adapter may name only another context's Application contracts (D-408; C0R-6);
   - the membership-family and login-address models: `Member*` (incl. `Membership*`, `MemberImportJob`), `ElectionMembership`, `CommitteeMemberProjection`, `User`, `OrganisationUser`, `UserOrganisationRole` (C0R-4);
   - **any legacy newsletter class**: a name containing `Newsletter` under `App\Models|Services|Jobs|Mail|Events|Listeners|Http|Exceptions|Notifications|Policies` (C0R-2). `App\Contexts` is excluded, so Governance's K-5 act `FunctionalAct::sendNewsletter` stays allowed;
   - any `org_membership…` name;
   - the forbidden tables (the `TABLES` constant, listed **exactly** from `database/migrations` and `app/Models` — no wildcard, so Communication's own columns such as `newsletter_series_id` pass (C0bR-4): `members`, `users`, `election_memberships`, `committee_member_projection`, `member_directories`, `member_import_jobs`, `membership_applications|fees|payments|renewals|types`, `organisation_users`, `user_organisation_roles`, `organisation_newsletters`, `newsletter_attachments|audit_logs|recipients`, `org_membership*`) — when quoted (`'users'`, `"members"`, `` `users` ``, also `'public.members'` and `'users as u'`) or after `FROM` / `JOIN` / `INTO` / `UPDATE` / `TABLE` in SQL (also `public.users`) (C0R-3).
2. **Adapter-only imports** (`otherContextsIn()`): a `.php` file outside `Communication/Infrastructure/` may not name `App\Contexts\<Other>` at all (with or without a trailing separator, single or double backslashes). `Shared` and `Communication` are allowed. Infrastructure adapters may name another context's **Application** contracts; that they are the **published** ones is checked by the A-3 listing per slice, not by this guard.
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
- **The rules fail closed on prose that reads like SQL** (C0R-5): "members of the scope" passes, but "read from members", "into members' inboxes" or a quoted label `'Users'` (case-insensitive) is flagged. A planted case documents this. Reword such comments; do not weaken the rule.
- **Case-insensitive namespace rules** — PHP class names are case-insensitive, so `App\models\User` is caught (C0bR-3).
- **One table list** (`TABLES`) is spliced into both table rules, so the quoted and the SQL forms can never drift apart.
- **The rule and its proof share one function** (`forbiddenIn`), so the planted cases prove exactly what the tree test enforces.
- **Not in C-0:** the per-symbol allowance list of PBDIGIT-398 and Deliberation's half; the published-language listing (A-3) arrives per slice.

## How to extend
- A new banned source → add a pattern to `FORBIDDEN` **and** a planted case to `planted()`.
- A new consumed contract → an adapter under `Infrastructure/` behind a Communication-owned port; list only Application published types (D-408).

## Testing
```bash
php -d memory_limit=-1 vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Architecture/CommunicationBoundaryTest.php
```
73 tests (67 planted cases; one per pattern alternative, C0R-9). Evidence, including planted faults against the real tree with their sources and the HEAD of every run: `docs/publicdigit/communication/evidence/2026-12-10-pbdigit446-c0/` (C-0) and `…-c0b/` (the fix-up and its re-check, `recheck/`).

## Pitfalls
- **Documentation inside the context is scanned too.** The first README quoted the banned names and the guard failed on it. Describe the bans and point to the test; do not copy the list into the folder.
- **A comment such as "select from users" inside the context fails the guard** — that is intended (see Design decisions).
- Run tests in a worktree, not the main tree; restore `bootstrap/cache/services.php` afterwards.

**Traceability:** PBDIGIT-446 C-0, C-0b (review C0R-1 … C0R-9; re-check C0bR-1 … C0bR-6) · D-548 · ADR_20261210_1200 · plan Rev 2.4.1 Q-5, §4.2 · D-210, D-354, D-179, D-310, D-312, D-331 · PBDIGIT-398 (Communication half) · PBDIGIT-406 S6-a.
