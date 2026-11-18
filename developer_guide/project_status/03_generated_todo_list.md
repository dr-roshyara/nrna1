# 03. The generated PublicDigit TODO list

**Purpose.** The Principal asked on 2026-11-18 for a list of the stories, tasks and to-dos still to be done, updated automatically, and "only when we are working in publicdigit".

`docs/publicdigit/TODO.md` is that list. It is a **generated view**, not a new source of truth: it is built from the register and the backlog, which stay the places where things are changed. The list decides nothing.

**Where it fits.** Project tooling under `.claude/scripts/`. Plain PHP CLI and git; no Laravel.

## Key files

| File | Role |
|---|---|
| `.claude/scripts/publicdigit-todo-sync.php` | generates `docs/publicdigit/TODO.md` |
| `.claude/scripts/publicdigit-todo-sync.sh` | the Stop-hook wrapper; never fails the session |
| `.claude/scripts/lib/publicdigit-backlog.php` | **the one backlog classifier**, shared with `development-status-sync.php` (guide 01) so that both count stories the same way (ES-005.4: never a copy) |
| `.claude/settings.json` | `Stop` hook entry (timeout 20 s) |
| `tests/Unit/Tooling/PublicDigitTodoSyncTest.php` | 11 hermetic tests; each builds its own temporary git repository |

## What the list contains

| Section | From | Which items |
|---|---|---|
| 1. Waiting for the Principal | register (`implementation-roadmap.md`) | `NEEDS_BUSINESS_DECISION`, `READY_FOR_AUTHORISATION`, `TESTED_AWAITING_REVIEW`, `REVIEWED_AWAITING_ACCEPTANCE` |
| 2. Being built | register | `AUTHORISED`, `IN_PROGRESS`, `IMPLEMENTED_AWAITING_TESTS` |
| 3. Blocked, or needing analysis or design | register | `BLOCKED_BY_DEPENDENCY`, `NEEDS_ARCHITECTURE_DESIGN`, `NEEDS_TACTICAL_DESIGN`, `PLANNED_NOT_AUTHORISED`, `NOT_ANALYSED` |
| 4. Open backlog stories | `docs/publicdigit/backlog/PBDIGIT-*.md` | stories whose status field is open (shared classifier) |

- **Finished register rows** (`ACCEPTED`, `PRODUCTION_AUTHORISED`, `CANCELLED_OR_SUPERSEDED`) are only counted.
- A row with an unrecognised status is listed under "fix the register". That never happens silently.
- There is no clock time in the file, so it changes only when a source changes.

## When it runs: only for PublicDigit work

It writes only if something changed **today** (uncommitted, or committed since midnight) under a PublicDigit root:

`app/ · routes/ · resources/ · database/ · config/ · tests/ · docs/publicdigit/ · developer_guide/`

- KnowledgeOS, engineering and governance work (`docs/knowledgeos/`, `engineering/`, …) does not trigger it.
- The two generated files (`TODO.md` and `DEVELOPMENT-STATUS.md`) do not count, so the hook never triggers itself.

```bash
php .claude/scripts/publicdigit-todo-sync.php            # as the hook does: only on PublicDigit work
php .claude/scripts/publicdigit-todo-sync.php --force    # regenerate now
php .claude/scripts/publicdigit-todo-sync.php --check    # exit 1 if the list is stale; writes nothing
```

Exit codes: `0` written, current, or skipped · `1` `--check` and stale · `2` register missing (nothing written).

## How to change an item

Change its **source**, never `TODO.md`:
- a register row's status (register §4 rules: rows are never deleted; planned ≠ authorised);
- a story's `**Status:**` field.

The next Stop hook, or `--force`, regenerates the list.

## Testing

```bash
php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Unit/Tooling
```

21 tests: 11 for this script and the 10 of guide 01, which still pass after the classifier was extracted. On the real repository the backlog counts were identical before and after the extraction (235 stories: 163 open, 58 done, 14 other).

## Pitfalls

- The list reflects the **working tree**. A story file that another session has not committed yet (for example Session B's PBDIGIT-380 and 381) appears in it.
- The status text of a story is its first clause, up to the first `·` or `. `. Keep the current state first in the status field.
- Register rows are recognised by an ID like `GOV-02` in the first column and a status token in the seventh. Keep that column order.

**Administrator instructions:** none. This is developer tooling only, with no deployment effect.

**Traceability:** Principal request 2026-11-18 · register §4 · ES-005.4 · guides 01, 02.
