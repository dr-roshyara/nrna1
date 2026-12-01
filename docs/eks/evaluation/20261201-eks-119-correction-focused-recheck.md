# EKS-119 corrections (eccfbb8aa) — focused independent re-check

- **Reviewer:** independent read-only agent (general-purpose), fresh context, no repository changes
- **Recorded:** verbatim; sha256 of the body below the rule: `8ae0c811eb498fdf0c5eddad19d41cb092a1ee1cf2953c6cc5ac79d398a3c7a4`
- **Verdict:** ACCEPT WITH CHANGES (findings 1–6 and 8 resolved; 7 partly fixed and partly recorded as deviations; 9 recorded; new: N-1, N-2 minor; N-3 cosmetic; ready for Principal acceptance)

---

## Re-check of eccfbb8aa (EKS-119 corrections): ACCEPT WITH CHANGES

Nothing blocks acceptance. The four major findings are resolved, and findings 5, 6 and 8 are resolved. Finding 7 is partly fixed and partly recorded as deviations, and finding 9 is recorded as not done. Two small new gaps remain, and both are minor.

**Claims checked:**
- **Tests:** `pytest .claude/scripts/tests` gives **143 passed**, as claimed.
- **Live output:** **5,536 B**, within the 6,900 budget, and `iconv` confirms it is valid UTF-8.
- **RED claim:** I ran the current test file against `3793e1bad:inject-context.sh` in a repository-shaped copy in the scratchpad. The result was **9 failed, 33 passed**. The failures are exactly the ones the plan names: T-2c, T-3e, T-3h, T-4e4, T-4e5, T-4e6, both router-tool tests, and T-7.
  - `test_t6_parse_error_isolated` passes on both versions, as the plan admits. Its fake `awk` fails on any argument ending in `CONTEXT-publicdigit.md`. That includes the old pipeline's `cap` stage, so the old dead `||` branch also fires.
- **Scope:** only the 3 named files changed in eccfbb8aa. `git diff` and `git status` show no change to MEMORY.md, CONTEXT.md, CONTEXT-publicdigit.md, settings.json or `.claude/CLAUDE.md`.

### Per-finding status

| # | Status | Evidence |
|---|---|---|
| 1 (major) | Resolved | The script prints the design §4.1 note format (`inject-context.sh:98`). T-3e checks the exact string with a regex (`test_inject_context.py:229-233`). |
| 2 (major) | Resolved | Without `awk`, the script prints the pointers using shell builtins only (`:37-43`). `dirname` is replaced by parameter expansion (`:23-24`) and stderr is suppressed (`:22`). T-7 checks the pointers, exit 0 and no writes outside the fixture (`test:460-468`). |
| 3 (major) | Resolved, with a weak test | The parse-error branch now works (`:111`). The router now prints a reason line when python3 or `timeout` is missing (`:150-151`). There are new tests for router timeout, missing python3 and missing `timeout`. The parse-error test still cannot tell the old and new versions apart (see N-2). |
| 4 (major) | Mostly resolved | The plan line has `\r` and trailing whitespace stripped (`:119`). Paths with whitespace, `..` or a symlink are rejected (`:125-130`). Tests T-4e2 to T-4e6 are added. A symlinked directory still gets through (see N-1). |
| 5 (minor) | Resolved | `utf8cut` (`:71-76`) cuts headings safely, and T-3h decodes the output strictly. |
| 6 (minor) | Resolved | The pointer block is always printed, and only the rest is capped (`:178-181`). T-2c covers this. |
| 7 (minor) | Partly fixed, partly recorded | The truncation note now matches the design. The heading-order/no-dates rule and duplicate detection by identical marker text are recorded as deviations in plan §10. |
| 8 (minor) | Resolved | T-3c now checks that the duplicate line comes right after the second heading (`test:212-218`). T-3g is added. T-5 now covers the plan and the session log (`:356-366`). T-2d checks each part against 40% of the budget, which is looser than the 32% maximum share but enough. |
| 9 (minor, optional) | Recorded, not done | Plan §10 table, row 9. |

### New findings

**N-1. Minor: a symlinked directory gets past the symlink check.**
- `[ -L "$decl" ]` (`:130`) tests only the last part of the path. The case pattern `docs/plans/*.md` (`:127`) also allows subdirectories.
- **Probe:** I linked `docs/plans/sub` to a directory outside the repository and declared `Plan: docs/plans/sub/x.md`. The script printed the outside file's content.
- The same applies if `docs/plans` or `.claude/plans` is itself a symlink.
- **Fix:** resolve the path with `realpath` and check it is under the repository root, or record this as a limitation.
- **Risk:** low. The path is chosen by the repository itself, and the script only reads.

**N-2. Minor: the parse-error test does not prove the fix.**
- `test_t6_parse_error_isolated` still passes on the old script, so it does not show that the new `out=$(index_of …) || …` branch (`:111`) is what catches the failure.
- **Fix:** have the fake `awk` fail only when it runs `index_of`'s program, for example when its program text contains `utf8cut`.

**N-3. Cosmetic: `utf8cut` also removes a complete last character.**
- When a cut ends exactly on a complete multi-byte character, `utf8cut` removes that character too. For example, cutting `abé日x` at 7 bytes gives `abé`, not `abé日`.
- The output is always valid UTF-8. Nothing to change unless preferred.

**Checked, no defect found:**
- **No-awk fallback:** prints the pointers and exits 0. If `date` is also missing, it prints `<today>`.
- **`exec 2>/dev/null`:** hides diagnostics, which is acceptable for a hook that must always exit 0.
- **Parameter-expansion `cd`:** works when invoked the way `settings.json:70` does, with a full path. Run from inside `.claude/scripts` with `$0=inject-context.sh`, it also reaches the repository root.
- **Total budget:** the output stays within the budget at any budget at or above the pointer block's size (about 361 B in the probe). At budgets of 100, 300 and 450 the output is 361 B for all three: only the pointer block. Going above the budget there is the intended "pointers are never dropped" behaviour and is documented. At the default budget the arithmetic holds: the pointer line plus `cap(rest)` cannot exceed 6,900, and the truncation line fits in the 100-byte reserve.
- **Whitespace and `\r` handling:** correct.
- **Router reason lines:** correct.
- **Byte counting:** `LC_ALL=C` makes both `${#head_text}` and gawk count bytes. The system `awk` is gawk.

**Readiness:** ready for the Principal's acceptance. N-1 and N-2 can be recorded as limitations or taken as a small follow-up.
