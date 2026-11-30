# 05 — Per-clause provenance and the verbatim check (EKS-110)

## Purpose
A briefing must deliver the **rule that applies**, quoted exactly and showing where it comes from. Before EKS-110, an extract clause had no source of its own, so the only text a package could quote was the decision row.

Often the operative rule lives in the accepted text the row points to. In EKS-108 the briefing delivered D-210's build gates but not its direction rule, and the implementer had to find that rule by hand.

EKS-110 adds two things:
1. **Per-clause provenance:** a clause may quote another file, with its own `file:line@commit`.
2. **A fail-closed verbatim check:** every critical clause of the delivered package is compared with the line it cites, at the commit it cites, read from git. If any quote is not exact, there is no briefing.

## Where it fits
| Layer | File | What |
|---|---|---|
| Domain | `domain/briefing.py` | `Clause.provenance`; `clause_provenance`; `check_clause`; `ExtractStatus`; `ClauseCheck`; port `SourceLines`; `RefusalReason.EXTRACT_NOT_VERBATIM`; `VerificationUnavailable` |
| Application | `application/briefing.py` | `verify_extracts(package, source_lines)`. `prepare_briefing(..., *, source_lines)` checks the resolved package before building the briefing. |
| Adapter | `adapters/git_source_lines.py` | `git_source_lines(repo_root)`, read-only: a work-tree check, then `rev-parse … <id>^{commit}` (prefix-checked), then `cat-file blob <full>:<file>` |
| Adapter | `adapters/briefing_cli.py` | seam `_source_lines(repo_root)`; exit codes |
| Adapter | `adapters/briefing_output.py` | the Markdown line `> (quoted from \`file:line\` at \`commit\`)` |
| Tests | `tests/test_extract_verification.py` | T-1 … T-11, CLI exit codes, the git adapter |

The domain stays stdlib-only. Git is reached only through the adapter (`test_architecture.py`, T-10).

## Writing a clause with its own source
```yaml
- id: D-210
  provenance: {file: <decision record>, line: 1433, commit: 4d165e7d9}   # the item: the decision row
  extract:
  - label: (6)
    text: (6) No implementation is authorised; implementation needs an EP-01-approved plan.
  - label: 'M-TDD-01 rev 4, Direction rules [ACC]:'
    text: 'Communication and Deliberation never read Membership: they receive standing through Organisation (CR-02 :37).'
    source:                       # optional; validated exactly like item provenance
      file: docs/publicdigit/architecture/reviews/2026-11-12-m-tdd-01-rev2-membership-lifecycle-and-release-1-integration.md
      line: 77
      commit: 99dad696b
```
- **No `source`:** the clause is quoted from the item's `provenance`. Older packages are unchanged.
- **Validation:** `line` must be an integer of at least 1 (not a bool, not text); `file` and `commit` must be non-empty text. A malformed clause source is `MALFORMED_PACKAGE`.
- **Commit:** cite a commit whose file content is the version that was accepted.
  - The id must be hexadecimal (4–64 characters), so `HEAD`, `main` and text beginning with `-` are refused.
  - It is then resolved with `git rev-parse --verify --quiet --end-of-options <id>^{commit}`, and accepted only if the result is a **commit whose full id starts with the cited id** (correction round 1, F-3).
  - This refuses a branch or tag *named* like a hex id, an annotated tag's id (it peels to another commit), a tree or blob id, and an ambiguous short id. Each of these is "absent", so the refusal is `SOURCE_UNAVAILABLE`.
  - **Prefer full 40-character ids** in new packages. A short id is checked safely, but it can become ambiguous as history grows, and then it refuses (fails closed).
- **Status:** state each source's status as the source states it (in `selection_basis`). The tool checks quotation, not authority.

## How the check works
```python
def check_clause(text: str, source_line: str | None) -> ExtractStatus:
    if source_line is None:
        return ExtractStatus.SOURCE_UNAVAILABLE
    return ExtractStatus.VERBATIM if text in source_line.replace("**", "") else ExtractStatus.MISMATCH
```
- **Exact substring** of the cited line. The **only** normalisation is removing Markdown bold (`**`), the package's documented `extract_note`. Case, whitespace and punctuation are compared as they are, so the check is never fuzzy.
- `verify_extracts` checks **every critical clause of the resolved package**, in package order. Clauses are not filtered by the request; non-critical items carry no extract.
- **Results:**

| Situation | Result | CLI exit | Observation |
|---|---|---|---|
| all clauses `VERBATIM` | briefing | 0 | `prepared` |
| any `MISMATCH` | refusal `EXTRACT_NOT_VERBATIM`, naming item, clause number, `file:line at commit` | 1 | `prepared` (refusal) |
| cited file, line or commit absent (as defined under "Commit"), or a cited path that is empty, starts with `-` or contains NUL | refusal `SOURCE_UNAVAILABLE` (invalid source content, the EKS-83 convention) | 1 | `prepared` (refusal) |
| git cannot run, **or `--repo-root` is not inside a git work tree** (checked once, before any line) | `VerificationUnavailable`: boundary error on stderr | 2 | none |

- **Lines:** a file's final newline ends its last line; it does not create an empty line after it. CRLF reads as LF. An empty file has no lines.
- **Limit:** once a commit has resolved, a failing read of the file is taken to mean "the file is not at that commit". A corrupt object store would end the same way (`SOURCE_UNAVAILABLE`); it cannot be told apart reliably.

- `source_lines` is a **required** keyword of `prepare_briefing`. A caller cannot forget it and silently skip the check (a test guards this).

## Output
- **JSON:** `critical[i].extract[j]` is `{"label", "text"}`, plus `"provenance": {"file", "line", "commit"}` **only** when the clause has its own source.
- **Markdown:** the item's `Source:` line as before. Under a clause whose source differs from the item's, a line `> (quoted from \`file:line\` at \`commit\`)` is added.

## Testing
```bash
cd scripts/knowledgeos/governance/engineering_path && python3 -m pytest -q -p no:cacheprovider
```
- **Unit:** a `FakeLines` double maps `(file, commit, line)` to text.
- **Existing helpers** (`test_briefing._matching_lines`) build a double in which each cited line holds exactly its clauses, so resolution tests stay about resolution.
- **CLI tests** patch the `_source_lines` seam. **Subprocess tests** cannot be patched, so `_git_cited` creates a throwaway git repository and cites its real commit.
- **Integration** (T-8, T-9): the real pilot package is checked against this repository's git history. T-8 proves D-210 delivers the direction rule.
- **Git adapter tests** use a throwaway repository (`repo` fixture), so they never depend on, or skip because of, this repository's working tree. They cover: full, short and upper-case ids; CRLF; out-of-range lines; a branch named `beef`; an annotated-tag id; a tree id; NUL; a non-repository root.
- **CLI tests with the real adapter** (`_cli_real`): verbatim → 0; absent line → recorded `SOURCE_UNAVAILABLE`, 1; NUL path → recorded refusal, 1, never 3; non-repository root → 2, no observation.
- **Full history needed.** The pilot tests (T-8, T-9, `test_briefing` pilot tests) read `4d165e7d9` and `99dad696b`. In a shallow clone without them, they refuse (`SOURCE_UNAVAILABLE`) and fail.
- **Mutation evidence** (EKS-110):
  - removing the check, or comparing fuzzily, fails 4 tests each;
  - dropping D-210's new clause fails T-8;
  - (round 1) removing the commit-prefix check fails the branch and tag tests;
  - keeping the final empty line fails F-4;
  - removing the work-tree check fails both non-repository tests.

## Pitfalls
- **Quote from a commit, not from the working tree.** An uncommitted edit to the source is invisible to the check, by design.
- **A file edited after its acceptance may move the line.** Cite the commit of the accepted version (for M-TDD-01 rev 4: `99dad696b`, whose content has the hash D-210 records).
- **A clause spanning two source lines cannot be verified.** Quote one line's text (the contract's clauses are short; `MAX_CLAUSES = 3` remains).
- **`VERBATIM` proves textual fidelity only, never meaning, completeness or authority** (correction round 1, F-7). EKS records and verifies quotation; it does not decide what a rule means.
  - **A fragment passes.** `read Membership` taken out of `never read Membership` is `VERBATIM`, although it reverses the meaning.
  - **Bold removal can join characters.** `ab` matches the line `a**b`.
  - Choosing a clause that is complete and operative is the package author's recorded judgement (`selection_basis`), and a reviewer's job.
- **The pilot's generator script does not know about `source`.** Clauses added by hand are covered only by this check.

## Traceability
- Story: `docs/knowledgeos/backlog/EKS-110-briefing-delivers-the-operative-rule.md`
- Plan: `docs/plans/20261130-1000-eks-110-briefing-operative-rule-plan.md`
- Commits:
  - RED `9fe6438aa` · GREEN `3f6b5d7a2` · package content `231e6f579` (pilot revision 3.6) · guide `990148a67`.
  - Correction round 1: RED `eb82852da`.
  - The GREEN **code is in `7dd1e6fac`**. That is a concurrent session's PublicDigit docs commit, which swept in the staged files, so `git log`/`git blame` on `adapters/git_source_lines.py` show it. Its intended message is in the empty commit `f4dfb169f`.
  - Package F-2 and guide: `aa105a900`.
- Reviews: `docs/eks/evaluation/20261130-eks-110-independent-review.md` (ACCEPT WITH CONDITIONS) · `docs/eks/evaluation/20261130-eks-110-correction-round-1-focused-review.md` (ACCEPT)
- Evidence: EKS-108 (D-210 delivered without its operative rule)
