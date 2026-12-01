# EKS-119 implementation (3793e1bad) — independent review

- **Reviewer:** independent read-only agent (general-purpose), fresh context, no repository changes
- **Recorded:** verbatim; sha256 of the body below the rule: `6176d1d7bc4ad757378c20f3da090e3a092282f8037859808ba22f9dec085f4d`
- **Verdict:** ACCEPT WITH CHANGES (no blocking; 4 major, 5 minor)

---

## Verdict: ACCEPT WITH CHANGES

The script meets its main goal. The live output is 5,537 B against the 6,900 B budget, and the total is hard-capped. Scope is clean. The RED and GREEN claims reproduce exactly. Nothing is blocking. Three of the tests would not catch the regressions they are meant to catch, and three design rules are implemented differently from what the design says.

**Commands run:**
- `python3 -m pytest .claude/scripts/tests -q -p no:cacheprovider` gives **130 passed**.
- `bash .claude/scripts/inject-context.sh | wc -c` gives **5537**, exit 0, and the output is valid UTF-8.
- The new tests run against the old script (`3793e1bad^`, copied under /tmp) give **24 failed, 5 passed**. The 5 that pass are T-4b, T-4c, T-5, T-7 and T-8, exactly as the plan's §10 says.
- `git diff --name-only 3793e1bad^ 3793e1bad` lists only the script, the test file and the plan. `git diff --quiet` shows no change to MEMORY.md, CONTEXT.md, CONTEXT-publicdigit.md, settings.json, `.claude/CLAUDE.md` or `developer_guide/`.

## Findings

**1. Major: T-3e does not test the line pointer.**
- **Evidence:** `test_inject_context.py:182` asserts `"line 3" in out`. The heading index always prints `[line 3]` (`inject-context.sh:81`). A probe with a tiny `(CURRENT for EKS)` section, which is not truncated at all, still matches "line 3" twice (output lines 22 and 25). The word "truncated" can also come from the outer `cap`.
- **Change:** assert the exact string `truncated: section continues; read .claude/CONTEXT.md from line 3`.

**2. Major: T-7 is not a meaningful early-failure test.**
- **Evidence:** with `PATH=/nonexistent`, `dirname` and `awk` are not found. The final `cap` dies, so the output is **0 bytes**: `n <= BUDGET` holds trivially, and the old script also passed it. It also shows that when a tool is missing, the pointers are lost too. This contradicts design §6 ("on any error, print the pointers only") and requirement R-9. Separately, the line-20 fallback does `cd "/../.."`, which lands on `/`, and stderr is not suppressed (lines 20 and 152).
- **Change:** either have the fallback print the pointers (for example `printf` builtins when `awk` is unavailable), or record this as an accepted limitation. Then make T-7 check something real: missing `awk` gives output that is empty or pointers-only, exit 0, and no stray writes outside the repository.

**3. Major: the failure tests have gaps (R-8).**
- **Parse error:** `index_of … | cap … || echo "parse error"` (`:89`) is dead code. Without `pipefail`, the pipeline's status is `cap`'s, so an `awk` failure prints nothing and no reason line.
- **Router without python3:** if `python3` is missing, the router part disappears silently (`:122`). Design §4.3 asks for one line giving the reason.
- **Router timeout:** it works (a `sleep 30` router gave `unavailable (exit 124)` after 5.1 s) but has no test.
- **Router without `timeout`:** if the `timeout` tool is missing, the router can hang indefinitely (`:125`).
- **Format:** no T-6 test checks the "one line" form or the `source: <path>` field.
- **Change:** add tests for the router timeout and for the parse-error path, and fix or remove the dead `||` branch.

**4. Major: T-4 has no `..` test, and other plan-path cases are untested.**
- **Evidence:** the rejection itself works. `Plan: docs/plans/../../etc/x.md` is reported as not supported. But T-4e (`:227`) only tests `/etc/passwd`. Nothing tests the first-of-several `Plan:` lines rule, paths containing spaces, or CRLF line endings.
- **Probes:**
  - `Plan: docs/plans/my plan.md` is reported as `not supported: docs/plans/my`, because of the `sub(/[ \t].*$/,"")` at `:96`. That is safe, but the message is misleading.
  - A CRLF line gives `not supported: docs/plans/a.md\r`.
  - A symlink at `docs/plans/link.md` pointing to `/etc/hostname` is followed, and its content is printed.
- **Change:**
  - add a `..` test and a first-line-wins test;
  - strip `\r`;
  - either report spaces explicitly as unsupported, or keep the whole rest of the line as the path;
  - consider rejecting symlinks that point outside the repository (`[ -L ]` or `realpath`).

**5. Minor: multi-byte headings can be cut into invalid UTF-8.**
- **Evidence:** `substr(ht[i], 1, 110)` (`:81`) counts bytes under `LC_ALL=C`. A fixture with "📍✅ 日本語 … éééé" headings made `iconv` fail at byte 2942, with a half "é" before `[line 308]`. The live repository is valid today only by chance.
- The byte counting itself is correct. `${#head_text}` gives 6 for "📍é" under `LC_ALL=C`, and the gawk `length` counts are bytes, so the budget arithmetic is sound.
- **Change:** after the cut, drop trailing continuation bytes (for example `sub(/[\200-\277]*$/,"")` plus any dangling lead byte), and add an emoji fixture to T-3 or T-1.

**6. Minor: below about 450 B the budget drops pointers.**
- **Evidence:**
  - `INJECT_CONTEXT_BUDGET=300` gave 165 B with the CONTEXT-publicdigit pointer missing.
  - Budgets of 99 and 50 gave 0 B, because `cap` exits when the cap is under 100 (`:39`).
- The design says pointers are never dropped. With the default budget this cannot happen, because the final `cap` keeps the pointers first. With the 100-B reserve and a fixed ~34-character note path, the total cannot exceed the budget whenever the budget is at least 100. T-2b only tests 1,200 B.
- **Change:** set a minimum budget equal to the pointer-block size (or always emit the pointer block), and test with a budget of 300.

**7. Minor: some design rules are implemented differently, and none of these are recorded as deviations.**
- **Truncation note:** §4.1 asks for "truncated: <n> of <m> bytes; read <path> from line <l>". The script prints "section continues" and gives no byte counts (`:76`).
- **Headings:** §4 asks for "latest 10 headings" for CONTEXT and last-modified dates. The script prints all headings in file order, capped, and no dates.
- **Duplicates:** they are detected by the exact marker text. Two different lanes that both write `(CURRENT for this lane)` (the live CONTEXT.md line 3 uses that text) would be falsely flagged as duplicates.
- **Change:** record these in the plan or design note as deviations, or align the script.

**8. Minor: the duplicate and superseded tests are weak.**
- **T-3c** (`:162`): the "both headings" assertion would also pass from the heading index alone. It should assert that the second heading is followed by the `!` duplicate line.
- **T-3f** has no case where a real CURRENT heading sits next to a superseded one.
- **T-2** does not check that each part stays within its own budget, although R-11 and T-2 claim it.
- **T-5** covers only the three state files, not the plan or the session log (design §8 group 6).

**9. Minor: the output is only partly useful as an index.**
- **Evidence:**
  - MEMORY.md shows 11 of its 87 headings (926 B);
  - CONTEXT-publicdigit.md shows 4 of its 84 headings (578 B);
  - about 1.36 KB of the budget is unused, partly because the plan part's 14% share is idle while the plan is "none declared".
- The CURRENT sections, pointers and today's log are useful. The plan already records this as a known limitation.
- **Change (optional, later):** give the unused share to the other parts.

## What is sound

- **Total cap:** with a budget of at least 100, the final `cap` reserves 100 B and its note line is about 85 B, so the total cannot exceed the budget. The pointers come first, so they are the last thing to be cut.
- **Byte counting:** the counts are correct under `LC_ALL=C`.
- **Plan resolution:** it uses only an explicit `Plan:` line, with no inference from prose, mtime or file order (T-4f and T-4g are real tests). It rejects `..`, absolute paths and unsupported locations, and never substitutes another plan.
- **Superseded entries:** these are excluded from CURRENT.
- **Missing or unreadable parts:** a missing or unreadable source, a declared plan that cannot be read, or an unreadable session log each produce a reason line, and the other parts are unaffected.
- **Router:** it is bounded by `timeout 5` and by its share of the budget.
- **Safety:** the script always exits 0. Its only writes are `mkdir -p` of the session and plan directories.
- **Worktrees:** a worktree run resolves to that work tree's own files (T-8).
- **Scope:** exactly the three files allowed by §2 changed. The out-of-scope files are unchanged.
- **Plan progress:** the claims check out. RED is 24 failed / 5 passed with the same five tests, GREEN is 29, the regression run is 130, and the live output is 5,537 B. The deferral of the developer guide is recorded honestly.

Throwaway files used: /tmp/eks119.GexG, /tmp/eks119red.*.
