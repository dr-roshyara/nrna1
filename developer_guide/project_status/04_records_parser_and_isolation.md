# 04. The records parser, its diagnoses, and the tooling's isolation (PBDIGIT-455 slice 455-1)

**Purpose.** The first slice of the automatic delivery-records process (PBDIGIT-455). It does three things and writes nothing:
1. **AC-1:** the one backlog classifier reads every story's status, including the legacy forms found in the repository, and **names** what it cannot read instead of dropping it silently.
2. **AC-9 (wrapper part):** the `development-status-sync` Stop-hook wrapper reports a failure instead of swallowing it (D-303 (1)).
3. **AC-19 and AC-19b:** a fitness test keeps the records tooling and the product apart, in both directions.

Slice 455-1 writes no record line, changes no story, and changes no hook registration.

**Where it fits.** Project tooling under `.claude/scripts/` (plain PHP CLI and bash, no Laravel), and an architecture fitness test under `tests/Architecture/`. Later slices (455-2 … 455-7) build the event model, the apply engine, the checks, the views and the triggers on top of this parser.

## Key files

| File | Role |
|---|---|
| `.claude/scripts/lib/publicdigit-backlog.php` | the one backlog classifier (ES-005.4), now with the legacy status forms and `publicdigit_backlog_diagnostics()` |
| `.claude/scripts/development-status-sync.sh` | the Stop-hook wrapper, failures visible ([guide 01](01_development_status_automation.md)) |
| `tests/Unit/Tooling/PublicDigitBacklogParserTest.php` | AC-1 and the AC-9 wrapper tests, hermetic |
| `tests/Architecture/RecordsToolingIsolationTest.php` | AC-19 (tooling → product) and AC-19b (product → tooling) |

The library is loaded by two Stop hooks (`development-status-sync.php:27`, `publicdigit-todo-sync.php:29`). That is why both changed scripts needed the Principal's explicit approval as shared configuration (D-603 (1), D-613 (1), D-617 (3); granted by D-650 (2)).

## Design decisions

- **Extend, never copy** (ES-005.4): the existing classifier gains the forms; there is no second parser.
- **Presence and form only** (plan §9, D-600): a diagnosis says what cannot be read; it never decides what a story means.
- **One warning format** (plan §12): `PBDIGIT-455 WARNING [<code>] <subject>: <what> — <what to do>`.
- **Warning-only, never blocking** (D-599): the wrapper exits 1, a non-blocking hook error; exit 2 would block stopping and is never used.
- **Layer B is wide** (Q-455-17, ruled by D-650 (3)): product PHP may not contain any `.claude/` path in a non-comment string, not only the records tooling's paths.
- **The tests** are AC-1, the AC-9 wrapper tests, row 12 and row 12b with §13.4. Rows 1 and 9 belong to slice 455-2 (D-651).

## How it works

### The status field (AC-1)

The first line that matches one of three forms is the status field:

```php
const PUBLICDIGIT_BACKLOG_STATUS_LINE = [
    '/^\s*(?:[-*+]\s+)?(?:\|\s*)?\*\*Status/i',
    '/^\s*\|\s*Status\s*\|/i',
    '/·\s*\*\*Status:\*\*/i',
];
```

| Form | Example | Before 455-1 |
|---|---|---|
| canonical | `**Status:** IN PROGRESS (build, slice 1) · D-9` | read |
| bold table cell | `\| **Status** \| PROPOSED \|` | read |
| **bulleted** | `- **Status:** DONE · accepted` | **missed** |
| **plain table cell** | `\| Status \| DONE \|` | **missed** |
| lower-case words | `**Status:** done · accepted` | read (the class upper-cases the line) |

The class itself (`publicdigit_backlog_class()`) is unchanged: open words win over done words, read before the first `·`.
- **E-10 stays pinned:** `DONE (design)` is classified as done. That is why the protocol never puts a qualifier on DONE.
- A table column headed `Status` in a later column (`| Claim | Status |`) is **not** a status field: the plain-cell form matches only when `Status` is the **first** cell. **Its limit** (RV-20261214-18 F-03): it does not tell a status row from a header row. A legend table whose first header cell is `Status` (`| Status | Meaning |`, as in `backlog/README.md`, which the glob does not read) would be taken as the status field. If such a table stands above a story's real status line, the first line wins: the story becomes `other`, drops out of the TODO list, and is named `[unreadable-status]`. No story has one today.

Every story file becomes an item, readable or not. Each item now carries its file name:

```php
$items[] = ['id' => $id, 'title' => $title, 'status' => $status, 'class' => publicdigit_backlog_class($status), 'file' => basename($file)];
```

### The diagnoses (AC-1; plan §9)

```php
publicdigit_backlog_diagnostics(publicdigit_backlog_items($root)); // list<string>, one warning per finding
```

| Code | When | Today (2026-12-14) |
|---|---|---|
| `[duplicate-id]` | two files with one id; effects naming that id cannot be applied | PBDIGIT-355, PBDIGIT-69 |
| `[unreadable-status]` | no status line, or a status line with no known state (the line is quoted, cut at 100 characters) | PBDIGIT-31, PBDIGIT-63 (no status line) |

```
PBDIGIT-455 WARNING [unreadable-status] PBDIGIT-31 (PBDIGIT-31-redirection-mechanism-review.md): no status line — add a "**Status:** <STATE>" line
```

**On the real backlog the change moves nothing.** For all 309 stories, the base and the new classifier pick the same status line and the same class. So `TODO.md` and the DEVELOPMENT-STATUS counts are unchanged; the forms matter for stories written later, or edited. Slice 455-1 prints the diagnoses nowhere: no script calls the function yet. The check runs (455-4) and the views (455-5) will.

### The wrapper (AC-9)

```bash
warn() {
    echo "PBDIGIT-455 WARNING [status-sync-failed] development-status-sync: $1; docs/publicdigit/DEVELOPMENT-STATUS.md may be stale — run: php .claude/scripts/development-status-sync.php" >&2
    exit 1
}
cd "$(dirname "$0")/../.." || warn "cannot change to the repository root"
php .claude/scripts/development-status-sync.php
status=$?
[ "$status" -eq 0 ] || warn "exit $status"
exit 0
```

The script's own stdout (the change-log reminder) and stderr (a PHP crash) are **not captured**. They pass straight through, so nothing is hidden on success either.

### Isolation (AC-19, AC-19b)

**AC-19 (tooling → product)** scans the tooling files: `git ls-files` of `.claude/scripts/lib/publicdigit-*`, `.claude/scripts/publicdigit-*` and `.claude/scripts/development-status-sync.*`. The five known files must all be found. It refuses:
- in PHP code tokens (comments are ignored): database access (`PDO`, `pg_*`, `mysqli*`, `DB::`), framework or product classes (`Illuminate\`, `App\`), and strings that run `artisan`/`psql`, load `vendor/autoload.php`/`bootstrap/app.php`, or name `.env`;
- a file-reading call or include whose operand string lies under `app/`, `database/`, `routes/` or `config/`;
- **a process that reads a literal product path** (RV-20261214-18 F-01, D-656 (1)): `shell_exec`, `exec`, `system`, `passthru`, `proc_open`, `popen`, `pcntl_exec`, backticks, and calls to a git wrapper (a function or variable whose name contains `git`, as `$git('show HEAD:app/…')`). Their literal parts are joined into one command line;
- in the shell wrappers, the same by line, each command of a line (split at pipes, `;`, `&&`, `||` and `$(`) on its own.

**Git queries that return path names only stay allowed:** `status`, `ls-files`, `rev-list`, `rev-parse`, `log` without a patch (`-p`, `-u`, `--patch`, `-L`), and `diff --name-only`/`--name-status`/`--stat`/`--numstat`/`--shortstat`. Every other command that names a product path is a read: `cat`, `grep`, `sed`, `git show`, `git grep`, `git blame`, `git log -p`, a plain `git diff`, … The tooling's real calls are of the allowed kind (`publicdigit-todo-sync.php:65`, `:70`), and its product roots are data (`publicdigit-todo-sync.php:33`).

```php
        return match ($m[1]) {
            'status', 'ls-files', 'rev-list', 'rev-parse' => false,
            'log' => preg_match('/\s(-p|-u|--patch|-L\S*)(\s|$)/', $command) === 1,
            'diff' => preg_match('/\s--(name-only|name-status|stat|numstat|shortstat)\b/', $command) !== 1,
            default => true,
        };
```

**AC-19b (product → tooling)** scans the **tracked** product files (§13.4 (1)):
- `app/`, `routes/`, `database/`, `resources/`, `config/`;
- `bootstrap/app.php`, `composer.json`, `package.json`, `artisan`, `public/index.php`, `server.php`, `vite.config.js`, `webpack.config.js`, `webpack.mix.js`, `tailwind.config.js` and `tsconfig.json`;
- the tracked `bootstrap/cache/*.php`.

A listed root file that is missing **fails** the test; it is never skipped. It applies four layers:

| Layer | Files | Refuses |
|---|---|---|
| A | all, comments included | the tooling's names: `.claude/scripts` and the five file names, plus **identifiers derived from the tooling** (every declared `publicdigit_*` function, every `PUBLICDIGIT_*` constant, any namespace). A tooling function without the `publicdigit_` prefix fails the derivation (`[generic-tooling-identifier]`) |
| B | `.php` and `artisan`, by `token_get_all` | any `.claude/` path in a `T_CONSTANT_ENCAPSED_STRING` or `T_ENCAPSED_AND_WHITESPACE` token (heredocs too), and an include of one |
| C | `composer.json` as JSON | autoload, scripts, Laravel providers and aliases naming `.claude/` or a Layer-A identifier |
| D | `package.json` as JSON | `scripts`, `main`, `bin`, `exports`, `workspaces` likewise |

The test prints its non-vacuity counts: Layer A 4,165 files, Layer B 3,314 PHP files, Layers C and D one file each. It **asserts** at least 1,000 Layer-B files and a non-empty derived-identifier list. The "one file" of Layers C and D is a printed literal, not a count assertion (RV-20261214-18 F-05 (b)). It is enforced instead by the root-file check (a missing `composer.json` or `package.json` fails) and by `json_decode` throwing on a file that is not JSON.

It also prints one **observation**, which is not a refusal: `composer.json` autoloads `EngineeringKnowledge\` from `scripts/lib/EngineeringKnowledge/`. That is the EKS tooling, not the records tooling, and it is a boundary question for PD-Architect (L-5).

## How to use and extend

- **A new records script:** name it `publicdigit-*` under `.claude/scripts/` (or `lib/`). Both directions cover it automatically, through the file patterns and the derived identifiers.
- **A new function in the tooling:** give it the `publicdigit_` prefix, or the derivation fails the test on purpose, so that a generic name never becomes a product-wide false positive.
- **A new legacy status form:** add a pattern to `PUBLICDIGIT_BACKLOG_STATUS_LINE` test-first. Then compare the real backlog's classification before and after (see Testing) and explain every difference.

## Testing

```bash
vendor/bin/phpunit --no-coverage tests/Unit/Tooling/PublicDigitBacklogParserTest.php tests/Architecture/RecordsToolingIsolationTest.php
```

- **Isolation (`78252ab88`):** the base passes, as a **control, not a RED** (§13.4 (5)). The RED evidence is the planted faults below.
- **RED (`73d1ff8d9`):** 9 of 14 tests fail on behaviour, against a stub `publicdigit_backlog_diagnostics()` that returned nothing. The 5 controls are the canonical form, first-line-wins, no silent drop, E-10, and the wrapper's success path.
- **GREEN (`56d9c0e11`):** 21 of 21 across both files.
- **Planted faults on isolation**, each caught:

  | Fault | What is planted | Caught by |
  |---|---|---|
  | PF-16 | a read of `/app/Models/User.php` in the tooling | AC-19 |
  | PF-23 | a `require` of the library from an `app/` file | Layers A and B |
  | PF-25 | a derived-identifier call | Layer A |
  | PF-26 | a composer autoload entry | Layer C |
  | PF-27 | an npm script | Layer D |
  | PF-28 | a `config/` value | Layer B |
  | PF-34 | a heredoc | Layer B |
  | PF-35 | Blade text | Layer A |
  | PF-36 | a Vue import | Layer A |
  | PF-37 | `server.php` removed | non-vacuity |
  | PF-24 | the bare word `.claude` added to the scan | the real comment mention fails |

- **Planted faults on the parser and the wrapper**, each caught: the wrapper swallowing again, or exiting 2; the bulleted or plain-cell form removed; duplicate ids or unknown states silenced; any `Status` column taken as the field.
- **Process reads (RV-20261214-18 F-01, D-656 (1)):**
  - **RED (`4d3411eb7`):** 13 process cases and one shell case fail on behaviour; the 7 path-name queries pass as controls.
  - **GREEN (`7dd25bcd6`):** 42 of 42 across both files.
  - **Planted faults:** planted into the real `publicdigit-todo-sync.php` and `.sh` **in a scratch worktree**, each caught:
    - `shell_exec('cat app/…')`, `exec('head … config/…')`, `system('grep … routes/')`, `passthru('tail database/…')`, `proc_open('cat app/…')`, backticks;
    - `$git('show HEAD:app/…')`;
    - a shell `git show HEAD:app/…`.

## Pitfalls

- **Static scans have limits** (plan §13.1 row 12 F-11; §13.4 (7) L-1 … L-6):
  - a path built at run time (`'.cla'.'ude/'`) is not seen;
  - a process command is judged by its **literal** parts only. A product path held in a variable or a constant (`shell_exec('cat ' . $path)`, or a root from `PUBLICDIGIT_ROOTS` passed to `git show`) is not seen, nor a reader whose name has no `git` in it and is not a process function;
  - nor are untracked or generated files, values from `.env`, or front-end imports of non-tooling `.claude/` files (Layer A only);
  - nor the product's runtime behaviour. A one-off run with `.claude/scripts/` moved aside showed:
    - `php artisan list` exiting 0;
    - GreenfieldCore giving the same outcome for each of its 417 tests in both runs: 284 passing, 132 errors and 1 failure, all pre-existing. So only the 284 passing tests exercise the product (RV-20261214-18 F-02);
    - the Architecture suite unchanged by test name, except the two isolation tests, which fail by design because the tooling is gone.
- **Without `.claude/scripts/` the isolation tests fail by design:** they cannot derive identifiers from tooling that is not there.
- **The two known comment mentions are allowed** (`ChallengeRoutedReactionHandler.php:46`, `platformPositioning.spec.js:1`), because both layers that see them refuse only tooling names, and Layer B ignores comments. Never widen Layer A to the bare word `.claude` (PF-24).
- **First line wins.** A story with an old bulleted status line **above** its current one would be read from the old line. The real backlog has none today (the before/after comparison is identical).
- **PHPUnit's final methods:** a test helper named like `isString()` or `status()` is a fatal error, not a RED. Choose names such as `isStringToken()`.

**Administrator instructions:** none. Developer tooling only; nothing runs in production.

**Traceability:** PBDIGIT-455 (story AC-1, AC-9) · plan `docs/plans/20261214-0926-pbdigit455-automatic-delivery-records-plan.md` Rev 4.8 (`3af876e84`) §9, §12, §13, §13.1 rows 12 and 12b, §13.4 · D-303 (1), D-599, D-600, D-603 (1), D-607 (2), D-613 (1), D-617 (3), **D-650** (approval, risks, shared scripts, Q-455-17 wide, Build Authorisation), **D-651** (the tests are AC-1 and AC-9, not rows 1 and 9) · build review RV-20261214-18, **D-656** (F-01 fixed test-first; F-02, F-03, F-05 corrected here) · build branch `platform/pbdigit455-1`, base `f2a1bb7c0`.
