# EKS-110 independent review (read-only)

**Verdict: ACCEPT WITH CONDITIONS**

I found no input that produces a briefing containing a clause that is not an exact substring of its cited line at its cited commit (after the documented `**` removal). The check is required, runs before `build_briefing`, and every failure mode I probed ends without a briefing. The conditions are small:
- one crash path ends as exit 3 instead of a documented code;
- one wrong line number in the package's `selection_basis`;
- guide claims that my probes contradict;
- stale story and plan status.

Suite at HEAD: `369 passed` (`cd scripts/knowledgeos/governance/engineering_path && python3 -m pytest -q -p no:cacheprovider`). Only the four commits were reviewed. Their `--stat` touches only the listed EKS files, the package draft, the plan and the guide: no hooks, `settings.json`, context map or PublicDigit code.

## Findings

**F-1 (medium): a NUL byte in a cited `file` ends as exit 3 (an "internal error"), not a documented code.**
- Evidence: `adapters/git_source_lines.py` catches only `(OSError, subprocess.SubprocessError)` around `run([... f"{commit}:{file}"])`. A NUL in the path makes `subprocess.run` raise `ValueError: embedded null byte`.
- The `_parse_provenance` → `_text` validation does not reject control characters.
- Probe: a package with `provenance: {file: "docs/rec\0ord.md", ...}` (YAML double-quoted `\0`), run through `cli.main`, printed `internal error ... (exit 3 ...)`, then `ValueError: embedded null byte`, rc 3.
- Fail-closed still holds: no briefing and no observation.
- It is a regression of the exit-code contract. Before EKS-110 that package would have parsed and been briefed, and per EKS-91/92 exit 3 means "a bug".
- Remedy: in the adapter, return `None` (or refuse the package as malformed) for a `file` containing `\0`. Add a test.

**F-2 (low): the `selection_basis` gives the wrong line for the "Direction rules [ACC]" heading.**
- The package text says: *"the rule stands under 'Direction rules [ACC]' (line 76)"*.
- `git show 99dad696b:<M-TDD-01 file> | sed -n 74,78p`: line 75 is `**Direction rules [ACC]:**`, line 76 is `- **Membership never reads Organisation.**`, line 77 is the quoted rule. The same holds at HEAD.
- Remedy: change it to "line 75" (or "lines 75–77"). It is package content, so it is the Principal's call; it is not silently fixable.

**F-3 (low): the guide and the adapter docstring say a hex-only check means "never checked against a moving ref". My probe contradicts this.**
- `_HEX_ID = [0-9a-fA-F]{4,64}` accepts strings that git resolves as ref names.
- Probe, in a throwaway repo with a branch named `beef`: `g("a.md", "beef", 1)` returned `'line one'`.
- A tree id and an annotated-tag id are also accepted (both returned line 1). So "commit" is not enforced.
- Short ids such as the package's 9-character `99dad696b` and `4d165e7d9` can become ambiguous as the repo grows. That fails closed (refusal), but it weakens T-11's "same package and commit, same briefing" over time.
- Remedy: either make the docstring and guide (`05_extract_verification.md`, "Commit" bullet) say what holds, or resolve with `git rev-parse --verify --end-of-options <id>^{commit}` and require a full id or check the type. Not required for acceptance if the wording is corrected.

**F-4 (low): two outcomes do not match the documented results table.**
- A line one past a trailing newline: `split("\n")` yields a final `""`. Probe: `g("a.md", C, 4)` returned `''` for a 3-line file. Through the CLI it gave `EXTRACT_NOT_VERBATIM` (rc 1), not the `SOURCE_UNAVAILABLE` that the guide promises for an absent line. Still fail-closed.
- `--repo-root` that is not a git repository, or any other non-zero git exit (corrupt repo, permission): the result is `None`, so a recorded `SOURCE_UNAVAILABLE` refusal (exit 1). That attributes an environment fault to the package's sources. The commit message confirms the CLI subprocess tests needed `_git_cited` for this reason.
- The guide's table says only "git cannot run → exit 2".
- Remedy: drop the trailing empty element (or treat `""` as absent), and document or distinguish "not a git repository".

**F-5 (low): stale lifecycle records (ES-004.3 sync).**
- The story at HEAD still reads `**Status:** **PLAN AWAITING PRINCIPAL APPROVAL.** Nothing is implemented.`
- The plan checklist still shows `[ ] Developer guide …`, although 990148a67 delivered it.
- Remedy: update both at closure.

**F-6 (low): unrecorded differences from the plan.**
- D-4 planned Markdown `Source: path:line@commit` under the clause. Implemented: `> (quoted from \`file:line\` at \`commit\`)`.
- D-5 named the candidates "at the current commit". Implemented: `99dad696b`, with the reason stated in the revision note and `selection_basis`.
- The story scope §2 said "in the package loader or a `verify` mode". Implemented in `prepare_briefing`, which is reasonable but not recorded as a choice.
- Remedy: one line each in the plan's deviation notes.
- The exit-code deviation for `SOURCE_UNAVAILABLE` *is* recorded (plan D-3 and the GREEN commit message).

**F-7 (note): what "verbatim" can and cannot guarantee.**
- Substring matching allows a meaning-changing fragment: for example `"read Membership"` out of `"never read Membership"` is `VERBATIM`.
- Bold removal can join characters: `check_clause("ab", "a**b")` returned `VERBATIM` in my probe.
- Both are within the documented rule ("records, never decides"). Neither is a case of non-verbatim text getting through.
- The guide's pitfall "VERBATIM means quoted exactly, not that it is the right clause" covers the first only in part. Consider adding "a fragment of a line also passes".

**F-8 (note): test quality.**
- `test_t5_altered_text_is_a_mismatch_never_fuzzy` includes the case `"*Operative rule.*"` and expects `VERBATIM` inside a test named "mismatch". The assertion is trivially true (substring) and does not show that single `*` is kept.
- `test_git_adapter_reads_a_line…` skips its main positive assertion when the file is dirty.
- There is no CLI-level test of `SOURCE_UNAVAILABLE` from an absent cited line (exit 1, recorded). It is covered only at application level (T-6).
- The pilot tests in `test_briefing.py` now need full git history: a shallow clone lacking `4d165e7d9` or `99dad696b` would refuse them.
- Remedy: optional test hardening, plus a remark in the guide's Testing section.

## What I verified that holds
- **Fail-closed path.** `prepare_briefing` requires `source_lines` as a keyword (`TypeError` otherwise). `verify_extracts` runs on every critical clause of the resolved package before `build_briefing`. `build_briefing` is called nowhere else (grep).
- **Exit codes.** `VerificationUnavailable` gives exit 2 with no observation. A mismatch is a recorded `EXTRACT_NOT_VERBATIM` with exit 1.
- **Edge cases that hold.**
  - CRLF: `\r` is stripped and the line verifies.
  - Non-UTF-8 content returns `None`.
  - A path with `..` returns `None`; leading `-` is rejected; `HEAD` and `--output=…` are rejected.
  - A clause containing `**` can never match, which fails closed.
  - Clauses in packages that were not resolved are never delivered.
- **Mutation evidence** (in-process monkeypatch, nothing written to the repo):
  - check removed → 4 failures (`t5`×2, `t6`, `cli_mismatch`);
  - fuzzy compare → 4 failures;
  - bold normalisation removed → 6 failures (pilot, T-8, T-9).
  - This matches the commit's claims.
- **Helper changes did not weaken existing tests.**
  - `_matching_lines` only supplies matching lines.
  - The CLI `env` seam returns the one cited line. The CLI tests that expect `SOURCE_UNAVAILABLE` fail at load, before verification.
  - The full-disk tests now also assert `outcome == "briefing"`, which is stronger.
- **Package content.**
  - `git cat-file -t 99dad696b` is `commit`. Line 77 at `99dad696b`, with `**` removed, contains the clause exactly.
  - `sha256` of the file at `99dad696b` is `56c78409…26f0b`, equal to D-210's "file now" hash (record line 1433 at `4d165e7d9`).
  - The header reads "PROPOSED integrated tactical design" (line 5).
  - Line 332 reads "M-TDD-01 revision 4 is ACCEPTED WITH CONDITIONS", at both `99dad696b` and HEAD.
  - CR-02 line 5 reads "ACCEPTED … recorded as D-161", and CR-02 :37 matches the paraphrased pointer.
  - D-210's (3) and (6) are verbatim in the row.
  - Counts: 16 of 16 critical, **35 clauses, 573 words** (3.5: 34 / 560), recomputed by parsing the package.
  - `MAX_CLAUSES` is still 3.
- **Architecture.** The domain adds only `typing.Protocol` (stdlib). subprocess and git appear only in `adapters/git_source_lines.py`. `test_architecture.py` and T-10 pass.
- **Guide.** The snippets (`check_clause`, the YAML item, the JSON shape, the test seams) match the committed code, apart from the claims in F-3 and F-4.

Probe scripts (scratchpad, not in the repo): `/tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/09d87e52-d740-4c4d-a493-23ce096d3c11/scratchpad/probe.py`, `probe2.py`, `mutant.py`.
