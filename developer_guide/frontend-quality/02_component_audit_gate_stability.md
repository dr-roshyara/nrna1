# 02. The component-audit push gate: stable exit codes (PBDIGIT-381)

**Purpose:** explain why pre-push gate 3 (`scripts/component-audit.sh --strict`, called by `scripts/verify.sh`) failed at random with exit 141, how it was fixed, and how to keep shell gates free of the same trap.

## What was wrong
- **Strict mode:** the script runs under `set -euo pipefail`.
- **The trap:** its "Top Raw `<button>` Offenders" list was produced by a pipeline ending in `| head -10`.
  - `head` exits after ten lines.
  - If the commands before it are still writing, they receive **SIGPIPE**.
  - `pipefail` turns that into the pipeline's status **141**, and `set -e` ends the script.
- **Effect:** the gate failed even when every raw-tag count was within baseline. The more output, the likelier: 25 of 25 runs failed on a large fixture; about 1 in 3 failed on the real repository.
- **A second bug on the same line:** `sed 's/:[^:]*$//'` left `file:line`, so `uniq -c` counted each line separately and every offender showed `1`.

## The fix (`scripts/component-audit.sh`, the "Top offenders" block)
```bash
TOP_BUTTON_FILES=$(grep -rn '<button[[:space:]>]' "$SCAN_DIR" --include="*.vue" $GREP_EXCLUDE 2>/dev/null | grep -v "<!--" | cut -d: -f1 | sort | uniq -c | sort -rn || true)
printf '%s\n' "$TOP_BUTTON_FILES" | sed -n '1,10p' | while read -r count file; do
```
- **No SIGPIPE:** the full list is collected first; `sed -n '1,10p'` reads **all** of its input, so nothing upstream can receive SIGPIPE.
- **Per-file counts:** `cut -d: -f1` keeps the file name, so `uniq -c` counts per file.
- **Untouched:** the gate's decision. The baselines and counts come before this block; the strict `exit` comes after it.

## Testing
- `npx vitest run --cache=false tests/js/Tooling/componentAudit.spec.js` (2 tests, about 7 s):
  - **the test project:** the **real** script, its `scripts/lib/` and a copy of `scripts/ui-components.json`, with large baselines, are copied into a temporary project. The script derives its paths from its own location.
  - **the fixture:** 40 pages with 61 … 100 raw buttons each.
  - **test 1:** 25 runs must all exit 0.
  - **test 2:** the top offenders must be the three largest files, with their real totals.
- Before the fix the first test showed exit 141 on all 25 runs.
- Whole gate: `bash scripts/verify.sh` → exit 0 (3 of 3 runs on 2026-11-19).

## Rules for shell gates
- Under `pipefail`, **never end a pipeline with a command that stops reading early** (`head`, `grep -q`, `grep -m`, `awk '… exit'`) unless the status is handled (`|| true`, or collect first as above).
- A gate must fail only for its own reason. Test it by running it many times on a large fixture, not once on the repository.
- Shell gates are tested from Vitest with `spawnSync('bash', …)`. **Give such tests an explicit timeout**: real runs exceed the 5 s default.

**Traceability:** PBDIGIT-381 · found during PBDIGIT-380 · `scripts/verify.sh` gate 3.
