# PBDIGIT-381: The component-audit push gate fails intermittently (SIGPIPE under `pipefail`)

**Status:** **DONE (2026-11-19):** implemented test-first after the Principal accepted the recommendation "close the immediate quality-gate defects in small, independently verified changes" · **Context:** frontend quality tooling · **Kind:** tooling defect · found 2026-11-17 by Session B during PBDIGIT-380

## Resolution (2026-11-19)
- **RED:** `tests/js/Tooling/componentAudit.spec.js`, the real script in a temporary project with a 40-page fixture.
  - Test 1: exit **141 on 25 of 25 runs**.
  - Test 2: no offender list printed.
- **GREEN:** the two-line correction below, exactly as proposed; plus an explicit 60 s budget for the 25-run test (it takes about 7 s; the earlier RED was a real 141, not a timeout). 2/2 pass.
- **Real repository:** `bash scripts/component-audit.sh --strict` gave exit 0 on 6 of 6 runs. The offender list now shows per-file totals (e.g. `5 resources/js/Pages/Vote/VoteFinal.vue`).
- **Pre-push:** `bash scripts/verify.sh` gave exit 0 on 3 of 3 runs, every gate passing.
- **Guide:** `developer_guide/frontend-quality/02_component_audit_gate_stability.md`.
- **No baseline, count, threshold or gate rule changed.**
- **Note:** the `<Dropdown>` usage counter still misses multi-line tags (informational only; not in scope).

## Finding (verified by running it)
- **The script:** `scripts/component-audit.sh` runs under `set -euo pipefail` (:12).
- **The faulty line:** `:156` pipes a long `grep -rn '<button…'` output through `sort | uniq -c | sort -rn | head -10`.
- **What goes wrong:** when `head` closes early, an upstream command can die with SIGPIPE; `pipefail` turns that into exit **141** and `set -e` aborts the script.
- **Evidence:** three consecutive runs of `bash -o pipefail scripts/component-audit.sh --strict` gave exit **0, 141, 0** with no file change.
- **The effect:** `scripts/verify.sh` (pre-push) reports "Gate FAILED: Component Audit" even when every count is within baseline, so pushes are blocked at random.

## Second observation
The "Design System Component Usage" counter reported `<Dropdown>: 0 usages` after PBDIGIT-380 added one. A multi-line `<Dropdown` tag is apparently not counted. This affects only the informational adoption figures, not the gate.

## Further evidence (2026-11-19)
Three more runs during PBDIGIT-380's re-verification gave exit **141, 0, 0**. `:156` is the **only** `| head` pipeline in the script (`grep -nE '\| *head' scripts/component-audit.sh`).

**A second defect on the same line:** `sed 's/:[^:]*$//'` strips only the matched text and keeps `file:line`. `uniq -c` therefore counts each line separately, and the "Top Raw <button> Offenders" list shows `1` for every entry instead of totals per file.

## Proposed correction (presented for authorisation; NOT implemented)
**Scope:** `scripts/component-audit.sh:155-157` only. No baseline, count, threshold or gate rule changes.
```bash
# before (:156)
grep -rn '<button[[:space:]>]' "$SCAN_DIR" --include="*.vue" $GREP_EXCLUDE 2>/dev/null | grep -v "<!--" | sed 's/:[^:]*$//' | sort | uniq -c | sort -rn | head -10 | while read count file; do
# after
TOP_BUTTON_FILES=$(grep -rn '<button[[:space:]>]' "$SCAN_DIR" --include="*.vue" $GREP_EXCLUDE 2>/dev/null | grep -v "<!--" | cut -d: -f1 | sort | uniq -c | sort -rn || true)
printf '%s\n' "$TOP_BUTTON_FILES" | sed -n '1,10p' | while read -r count file; do
```
**Why it fixes both:**
- The full list is collected before anything is cut, and `sed -n '1,10p'` reads all of its input, so no upstream command can receive SIGPIPE.
- `cut -d: -f1` keeps the file name only, so the counts are per file.

**Test-first plan:**
- **RED:** a tooling spec in the style of `tests/js/Tooling/qualityRatchet.spec.js` runs the script about 20 times against a temporary scan folder containing many raw `<button>` lines. It expects exit 0 every time, and expects the offender list to show one row per file with its real count.
- **GREEN:** apply the two-line change.
- **Then:** run `bash scripts/verify.sh` and expect gate 3 to pass consistently.

**Risk:** low. The changed lines produce informational output only:
- the raw-tag counts and their comparison with the baselines in `scripts/ui-components.json` happen before them (`:45-:98`);
- the strict exit decision comes after them (the `exit 1` / `exit 0` near the end of the script);
- neither is edited.

What changes is that the script **reaches** that decision every time, instead of dying early with 141.

**Traceability:** PBDIGIT-380 · `scripts/verify.sh` gate 3 · git-hooks review 2026-11-16.
