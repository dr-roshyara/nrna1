## EKS-115 independent review (read-only)

**Verdict: ACCEPT WITH CONDITIONS.** The conditions are small Markdown-fidelity issues to record as follow-ups. None of them blocks the story's purpose.

I did not modify, stage or commit anything in the repository. Probes wrote only under `/tmp/eks115probe/`. The real `engineering/verification/observations/briefing.jsonl` was not touched; `git status` shows it clean.

### Facts (verified)

1. **Scope holds.** `git diff --stat a7fa9ee82^ HEAD -- scripts/` touches only two files:
   - `adapters/briefing_output.py`: +6 lines inside `render_markdown`, after "By reference".
   - `tests/test_cli_briefing.py`: the xfail markers removed.
   - Commit 579977e1e touches only guide 02, `00_index.md` and the plan. The RED commit touched the test file, plan and story.
   - No changes to domain, package, JSON adapter, selection or other fields. Q-2 is respected: `authoritative_sources` and `external_dependencies` are not rendered.
2. **JSON and refusal output are byte-identical before and after GREEN.** I extracted the tree at `a7fa9ee82^` with `git archive` into `/tmp` and ran both versions on the same synthetic package (test_refs = `[tests/B.php, {x: 1}, tests/A.php]`).
   - For JSON briefing, JSON refusal and Markdown refusal, the only diff is the temp-dir path.
   - Markdown briefing differs only by the new section. No other section changed.
3. **Suite:** 400 passed at HEAD.
4. **RED is genuine.** Running the current tests against the pre-GREEN adapter, T-1..T-4 fail and T-5/T-6 pass. This is also exactly the "section removed" mutant, so the plan's corrected T-8 claim is credible.
   - The plan's diagnosis of the first, ineffective mutation is consistent with the code: `briefing_cli.py:60` imports `render_markdown` by name.
   - Rerunning the full RED-commit suite in the `/tmp` copy gave 13 extra failures. All come from repository files and git history missing in the copy (for example, `FileNotFoundError` for `developer_guide/eks_briefing/00_index.md`), not from EKS-115.
5. **Real pilot package** (`--path app/Contexts/Membership/Application --format markdown`, observations sent to /tmp): rc=0.
   - It prints `## Verification references (10)` with all 10 entries in package order (file lines 482–491), including `MembershipLedgerIsolationTest.php`.
   - The section sits between "By reference (0)" and "Conflicts (1)".
6. **"No references" is stated, not silent.** An absent field, `null` and `[]` all render `(0)` plus `- (none in this package)`. The note reads *"Declared by the package; listed, not run. Existence and relevance are not checked."*, which matches Q-3.
7. **Odd values:** none crashed (all rc=0, no traceback). There is no reordering and no dropping, and the count N matches the entries shown.
   - A single string is one entry, not exploded into characters.
   - Duplicates are kept.
   - Unicode is unaltered.
   - `**bold**`, `<script>`, `# heading` and `|` are inert inside code spans.
   - All JSON values are unchanged.

### Findings

1. **Low–Medium: a backtick inside a reference breaks the code span.**
   - Evidence: `tests/A`B.php` renders as code `tests/A` followed by plain `B.php` and a stray backtick. The reader sees a different path.
   - A newline inside a reference renders across two lines; CommonMark joins them with a space, so the line break is lost.
   - Same weakness already exists in "By reference" and the head lines (pre-existing pattern), but the guide now promises "unaltered".
   - Remedy (follow-up): choose a fence length longer than the longest backtick run, or escape. Add a probe test for it.
2. **Low: non-string entries render as Python `repr`, not as the JSON form.**
   - Evidence: a mapping renders `` `{'a': 'tests/A.php', ...}` ``, with single quotes.
   - A mapping with a non-string key, NaN or a date renders as the *described* dict, e.g. `` `{'type': 'float', 'value': 'nan'} ``. `_view` is not applied, unlike gaps and conflicts.
   - Nothing is dropped, and Markdown "adds nothing not in the JSON", but it is not "unaltered" in form.
   - Remedy: render non-strings with `json.dumps(..., ensure_ascii=False)`, or state in the guide that non-text entries appear in their JSON-described form.
3. **Low: an empty-string reference renders as ``` `` ```.** In CommonMark that is literal backticks, not an empty code span, so a blank entry is ambiguous. Remedy: render `(empty)` or keep it as-is and document it.
4. **Low: test coverage gaps.**
   - T-1..T-4 test real properties: presence, order by position, count, the stated "(none)" and single-string handling. They are not tautologies.
   - T-4 relies on the count `(1)` plus a substring rather than asserting exactly one bullet. That is sufficient, but indirect.
   - No test covers non-string entries, backticks, newlines or `null`/`[]` explicitly; T-3 only covers the absent field. Remedy: add these alongside the fix for finding 1.
5. **Info: guide 02 row wording.** The row is accurate about placement, package order, `_entries` single-string handling, "(none in this package)", the note text and Q-2. "Unaltered" holds for strings only (see findings 1–2).

### What holds
- The core claim: Markdown now shows `test_refs`, in package order, with the stated "none" case and the Q-3 note.
- JSON, refusals and the other sections are provably unchanged.
- Q-2 is respected and the scope is tight.
- RED and the mutation evidence are credible.
- The real package shows its 10 references.

### Opinions
- Findings 1–3 are presentation edge cases. No real package value hits them today: the pilot package's 10 entries are plain paths.
- I would accept the story, provided a backlog item records the code-span escaping and the non-string rendering. That item should cover "By reference" and the head lines too, since they share the same pattern.
- The story and plan status still read "IN PROGRESS"; Principal acceptance is pending, as it should be.
