# EKS-110 correction round 1: focused re-review (read-only)

**Verdict for EKS-110 as a whole: ACCEPT.** All six authorised findings are CLOSED, and every earlier probe now behaves as documented at HEAD. Three new findings, all low or note, are listed below; none blocks acceptance. The suite at HEAD gives `382 passed`.

## Findings from the first review

| # | Status | Evidence |
|---|---|---|
| F-1 (NUL path → exit 3) | **CLOSED** | `git_source_lines.py` `line()` now returns `None` when `"\0" in file`; a NUL commit is already refused by the hex check. My earlier probe through `cli.main` (package with `file: "docs/rec\0ord.md"`) now gives **rc 1, 1 observation, reason `SOURCE_UNAVAILABLE`**, with no traceback. Before the fix it gave rc 3. Covered by `test_f1_cli_nul_in_a_cited_file_is_a_recorded_refusal_not_exit_3` and the adapter-level test. |
| F-2 (line 76 → 75) | **CLOSED** | aa105a900 changes only `(line 76)` to `(line 75)` in D-210's `selection_basis`, and adds one sentence to the revision 3.6 note recording the correction. `git show 99dad696b:<M-TDD-01>`: line 75 is `**Direction rules [ACC]:**`. No other package content changed. |
| F-3 (hex-named ref, tag id, tree id) | **CLOSED** | Each id is now resolved with `rev-parse --verify --quiet --end-of-options <id>^{commit}`, and the full id it resolves to must start with the cited id (case-insensitive). Probe results at HEAD in my throwaway repo: branch `beef` → `None`; annotated-tag id → `None`; tree id → `None`. Full, 9-character, 7-character, 4-character and upper-case short or full ids are all read correctly. git 2.56 supports `--end-of-options`. |
| F-4 (final newline; non-repository root) | **CLOSED** | Line 4 of a 3-line file with a final newline → `None`, and through the CLI → `SOURCE_UNAVAILABLE`, rc 1 (it was `EXTRACT_NOT_VERBATIM` before). A non-repository `--repo-root` gives `VerificationUnavailable` from the adapter, and through the CLI **rc 2, 0 observations**, with stderr "… is not inside a git work tree …". `"a\r\n"` and `"\n\n"` split correctly; an empty file has no lines. |
| F-7 (what VERBATIM proves) | **CLOSED** | The guide's pitfall now says VERBATIM "proves textual fidelity only". It gives the fragment example (`read Membership` out of `never read Membership`) and the bold-join example (`ab` matches `a**b`). Both examples match the behaviour I probed. |
| F-8 (test quality) | **CLOSED** | <ul><li>The misleading case is replaced by `"*Operative* rule."` and `"__Operative__ rule."`, both asserted `MISMATCH`.</li><li>The adapter tests use a throwaway `repo` fixture, with no conditional skip.</li><li>A CLI test with the real adapter covers an absent cited line (rc 1, recorded `SOURCE_UNAVAILABLE`).</li><li>The guide notes that the pilot tests need full git history.</li></ul> |

## Specific checks

**(a) Commit resolution: no bypass found that verifies against an unintended object.**
- A full 40- or 64-hex id is always read by git as an object id.
- A short id is accepted only when git resolves it to a commit whose id starts with it.
- A branch named like a hex id that points elsewhere is refused.
- Legitimate short and full ids (lower or upper case) work.
- Two edge cases, both failing closed (see N-1): when a branch name equals a valid short prefix, git prefers the ref. Probe: branch `504de1` pointing at another commit made the genuine `504de1…` commit **unverifiable** (`None`), not wrongly verified.

**(b) Closed-stdout test: not weakened.**
- `test_closed_stdout_is_a_boundary_error_without_observation` gained only `_git_cited(env)`.
- Without that line, the F-4 work-tree check would end the run first with a different exit-2 message, and the assertion `"standard output" in stderr` would fail.
- With it, the run reaches the stdout boundary as before. All its assertions are unchanged: rc 2, no traceback, "standard output", no observations.

**(c) Scope: holds.**
- 7dd1e6fac's changes under `scripts/knowledgeos/governance/engineering_path/` are only EKS-110 files:
  - `git_source_lines.py`;
  - the exit-code docstring in `briefing_cli.py`;
  - one line in `test_cli_briefing.py`;
  - removal of the `@RED` markers.
- eb82852da touches only the plan and `test_extract_verification.py`. aa105a900 touches only the guide and the one package line (plus its note). ed3e211f8 touches only the plan.
- No hooks, no settings, and no other package content.
- 7dd1e6fac's other files (the PBDIGIT-433 docs and the session log) are the concurrent session's. I did not review them, per the brief, and found no EKS-110 content in them.

**(d) Guide claims match the code,** with one partial exception (N-2):
- the adapter table row;
- the commit rules;
- the results table (the `-`/NUL/empty-path row, and non-repository root → 2);
- Lines (CRLF, final newline, empty file);
- the "Limit" paragraph on corrupt object stores;
- the test-coverage list (full, short and upper-case ids; CRLF; out-of-range lines; `beef`; tag; tree; NUL; non-repository root);
- the `_cli_real` cases.

**(e) Traceability of 7dd1e6fac: adequate, history not rewritten.**
- f4dfb169f is an empty commit whose message names 7dd1e6fac, the four swept files and the intended GREEN content.
- The plan §4a progress records the same.
- Remaining gap: N-3.

## New findings

**N-1 (note): the docstring and guide say an ambiguous short id is refused. Two cases behave differently.**
- An id that is ambiguous between a commit and a non-commit is resolved to the commit, because `^{commit}` gives git a disambiguation hint. That is the correct outcome, but it is not "refused".
- A hex-named ref whose name equals a legitimate short prefix makes that prefix refuse (my `504de1` probe).
- Both fail closed.
- Remedy (optional): one sentence in the guide, and keep preferring full ids.

**N-2 (low): the work-tree check is "inside *a* git work tree", not "this repository".**
- `rev-parse --is-inside-work-tree` succeeds for any subdirectory of any repository. A wrong `--repo-root` inside some other repository therefore gives `SOURCE_UNAVAILABLE` refusals (exit 1), not exit 2.
- The same applies to the test `test_f4_a_root_outside_any_git_work_tree…`: it depends on pytest's `tmp_path` not lying inside a work tree, so it would fail if `TMPDIR` pointed into a repository.
- Remedy (optional): document it, or compare `--show-toplevel`.

**N-3 (low): `git log -- <path>` and `git blame` on the swept files show 7dd1e6fac (PBDIGIT-433).**
- f4dfb169f touches no files, so it does not show up for those paths.
- The guide's Traceability section still lists only the first three commits (RED, GREEN, package).
- Remedy: add eb82852da, 7dd1e6fac (code, with the sweep explained), f4dfb169f and aa105a900 to the guide's Traceability line. Optionally add a `git notes` entry on 7dd1e6fac. Neither rewrites history.

## Verified and holding
- `382 passed` at HEAD.
- Probe results above, all against HEAD.
- The round-1 tests discriminate:
  - removing the prefix check would let `beef` and the tag id read `line one`;
  - keeping the empty final line would make line 4 `""`;
  - removing the work-tree check would make the non-repository root a refusal, not exit 2.
- Domain and application layers are unchanged in this round; git remains only in the adapter.

Probe scripts: `/tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/09d87e52-d740-4c4d-a493-23ce096d3c11/scratchpad/probe3.py` (the throwaway repo is in `…/scratchpad/p2/repo`).
