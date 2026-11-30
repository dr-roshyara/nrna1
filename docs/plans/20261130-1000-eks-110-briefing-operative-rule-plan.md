# EKS-110: the briefing delivers the operative rule (plan)

| Field | Value |
|---|---|
| **Status** | **APPROVED** (Principal, 2026-11-30: Q-1 approved; Q-2 keep 3; Q-3 both if the limit permits, revised to (3)+(6)+:77 by the Principal during implementation). **COMPLETE: ACCEPTED BY PRINCIPAL, 2026-11-30.** |
| **Story** | `docs/knowledgeos/backlog/EKS-110-briefing-delivers-the-operative-rule.md` |
| **Risk tier** | **R1** (EP-01-Light). Classifier run on `engineering_path/domain/briefing.py`, `adapters/briefing_output.py`, `adapters/package_files.py`, `tests/test_briefing.py` and the package draft. |
| **Baseline** | HEAD at plan time; the EKS suite has **334 tests passing** |

Engineering briefing: skipped — not a product change (EKS tooling; no bounded-context production code)

## 1. Objective
A critical item's extract can quote **the operative clause where it actually lives**: the decision row, or the accepted text the row accepts. Each clause carries its own `file:line@commit`, is **checked verbatim** against git, and is shown with that provenance.

**The motivating case becomes a test:** D-210 delivers the direction rule from M-TDD-01 rev 4 (accepted with conditions by D-210) and/or CR-02:37 (accepted, D-161).

## 2. Design
- **D-1 Model.**
  - `Clause` gains an optional `provenance: Provenance | None`.
  - `None` means the item's own provenance, so existing packages are unchanged.
  - Domain stays stdlib-only.
- **D-2 Parser** (`_parse_item`).
  - Accepts an optional per-clause `source: {file, line, commit}`.
  - It validates it with the same rules as item provenance (line ≥ 1, non-empty file and commit; bool is not int).
  - It refuses a malformed clause source with `MalformedPackage`.
- **D-3 Verbatim check.**
  - A port `SourceLines.line(file, commit, line) -> str | None`, with an adapter doing `git show <commit>:<file>`, read-only.
  - An application function `verify_extracts(package)` returns, per clause, `VERBATIM` / `MISMATCH` / `SOURCE_UNAVAILABLE`.
  - **Comparison rule:** the clause text must be a substring of the cited line, after the package's documented normalisation only (Markdown bold removed, as `extract_note` already states). It must never be fuzzy.
  - The briefing command runs it for critical items and **refuses** (exit 1, a new refusal code `EXTRACT_NOT_VERBATIM`) if any clause is a `MISMATCH`.
  - A missing source gives exit 2, as the existing errors do.
  - **Deviation found in implementation:** that sentence was wrong about the existing convention. An existing `SOURCE_UNAVAILABLE` is a recorded refusal with exit 1. Implemented: a cited line absent at its commit → `SOURCE_UNAVAILABLE` refusal (exit 1, recorded); git not runnable → `VerificationUnavailable`, exit 2, no observation. Reported to the Principal for acceptance.
- **D-4 Output.** Markdown prints `Source: path:line@commit` under each clause whose source differs from the item's. JSON adds `extract[i].provenance`.
- **D-5 Package content** (draft, non-authoritative):
  - D-210's extract quotes the direction rule with its own source.
  - **Candidates:** M-TDD-01 rev 4 `…2026-11-12-m-tdd-01-rev2-membership-lifecycle-and-release-1-integration.md:77`, and/or CR-02 `…2026-11-10-membership-change-request-cr-02-standing-in-c1-c2.md:37`, at the current commit.
  - The clause limit is 3 (Q-2), so the item keeps (6) "no implementation authorised" and adds one or two operative clauses, dropping (3) "build gates" to by-reference.
  - The `selection_basis` text is updated to say why.
  - **Revised during implementation (Principal, 2026-11-30):** dropping (3) would contradict D-210's own `criticality_justification`, which rests on the build gates and calls (6)'s EP-01 part covered by L1. The Principal chose **(3) + (6) + M-TDD-01 rev 4 :77**. Line 77 itself cites "(CR-02 :37)", so the CR-02 pointer is delivered; CR-02's wording is not quoted. Package revision 3.6.
- **D-6 Records, never decides.** The tool checks *that the text is quoted exactly*, never *what it means*. Authority stays "as the source states it".

## 3. Test list (RED first)
| # | Test | Expectation |
|---|---|---|
| T-1 | A package clause without `source` | Parses as before; provenance is the item's (backward compatibility) |
| T-2 | A clause with a valid `source` | `Clause.provenance` is set |
| T-3 | Malformed clause sources (line 0, line `true`, empty file, missing commit) | `MalformedPackage` |
| T-4 | Verbatim check, matching | `VERBATIM` |
| T-5 | Verbatim check, text altered by one word | `MISMATCH`; the briefing refuses with `EXTRACT_NOT_VERBATIM` (exit 1) |
| T-6 | Verbatim check, file absent at the commit | `SOURCE_UNAVAILABLE`, exit 2 |
| T-7 | Markdown and JSON output | Per-clause `path:line@commit` shown when it differs from the item's |
| T-8 | **Motivating case (integration, real repository)** | The briefing for `app/Contexts/Membership/Application` delivers D-210 with the clause containing "never read Membership" (or CR-02's "never from Membership directly"), cited at its accepted-text line, and the verbatim check passes against git |
| T-9 | **All clauses in the current package** | All verify `VERBATIM` against git. Existing extracts must still be verbatim; any that fail are a finding to report, not silently fixed. |
| T-10 | Architecture | The domain stays stdlib-only; git access only in an adapter (existing `test_architecture.py` rules) |
| T-11 | Determinism | The same package and commit give an identical briefing |

Mutation check (the planted-fault discipline from EKS-108): for T-5 and T-8, show that removing the check or the clause makes the test fail.

## 4. Task checklist (after approval)
- [x] RED: T-1 … T-11; commit `9fe6438aa` (34 strict xfail, 1 regression).
- [x] GREEN: D-1 … D-4; commit `3f6b5d7a2` (368 passed, T-8 xfail). Mutants (check removed; fuzzy compare) each fail 4 tests.
- [x] Package content D-5 (revision 3.6); T-8 and T-9 green; 369 passed. Removing the clause fails T-8. T-9 finding: **none**; all 34 existing clauses were already verbatim at their cited lines (some only after the documented bold removal).
- [x] Developer guide `developer_guide/eks_briefing/05_extract_verification.md` and the index; commit `990148a67`.
- [x] Independent read-only review: **ACCEPT WITH CONDITIONS**, recorded verbatim in `docs/eks/evaluation/20261130-eks-110-independent-review.md`. **Stopped at the Principal.**
  - Findings F-1 … F-8 are open; none is fixed without authorisation.
  - F-2 is confirmed by the author: the heading is at line 75, not 76.
  - F-5 (lifecycle sync) is done in this commit.
  - F-6 is recorded here: Markdown uses `(quoted from …)`, not `Source: …`; the commit is `99dad696b` rather than "current"; the check runs in `prepare_briefing`, not in the loader or a `verify` mode.

## 4a. Correction round 1 (Principal, 2026-11-30: core approved in principle; acceptance withheld)
Authorised: F-1, F-2, F-3, F-4, F-7, F-8 of the independent review. Tests first; scope stays inside EKS-110; stop after a focused independent review.

| # | Correction | Test first |
|---|---|---|
| F-1 | A cited `file` or `commit` containing NUL (or any character git cannot take as an argument) → line absent → `SOURCE_UNAVAILABLE` refusal (exit 1), never exit 3 | CLI: NUL in a clause source → exit 1, recorded |
| F-2 | Package `selection_basis`: "line 76" → "line 75" (the heading). The only package change | — (content) |
| F-3 | The cited id is resolved with `git rev-parse --verify --quiet --end-of-options <id>^{commit}`. Accepted only if the result is a commit **and its full id starts with the cited id** (case-insensitive). This rejects branch and tag names, annotated tags, trees and ambiguous short ids. Lines are read from the resolved full id. | Throwaway repo: branch `beef`, annotated tag id, tree id → absent; unique short and full ids → read |
| F-4 | (a) A file's final newline does not create an extra empty line. (b) `--repo-root` not inside a git work tree → `VerificationUnavailable` (exit 2, no observation), checked once before any line is read. After resolution succeeds, a failing `cat-file` means the file is absent at that commit. Corrupt-object faults cannot be told apart reliably; the guide documents this. | Line past a trailing newline → absent; non-repo root → exit 2 |
| F-7 | Guide: VERBATIM proves textual fidelity only. A fragment can pass while omitting meaning-changing context, and bold removal can join characters. | — (docs) |
| F-8 | The misleading `*Operative rule.*` case is replaced by a test that single `*` is kept. The git-adapter test uses a throwaway repo, so it no longer skips. A CLI test for an absent cited line (exit 1, recorded). The guide notes that the pilot tests need full git history. | as listed |

**Progress (round 1):**
- [x] RED `eb82852da`: 8 strict xfail.
- [x] GREEN: the code is in `7dd1e6fac`. A concurrent session's commit swept in this session's staged files; `f4dfb169f` is an empty commit carrying the intended message. History is not rewritten.
  - 382 passed.
  - In-memory mutants are caught: the prefix check, the final newline and the work-tree check.
  - The closed-stdout subprocess test now gets a throwaway repo, so it still tests the stdout boundary.
- [x] Package F-2 and guide F-3/F-4/F-7/F-8: `aa105a900`.
- [x] Focused independent read-only review: **ACCEPT**. F-1 … F-4, F-7 and F-8 are CLOSED. New findings N-1 (note) and N-2 (low) are non-blocking and recorded as backlog **EKS-111**; N-3 (low) is closed by the guide's Traceability line. Recorded verbatim in `docs/eks/evaluation/20261130-eks-110-correction-round-1-focused-review.md`. **Stopped at the Principal for final acceptance.**

**Not done (constraint):** converting the package's short ids to full ids would be an unrelated package correction. Short ids remain safe through F-3's resolution check, and an ambiguous id fails closed.

## 5. Risks
| Risk | Mitigation |
|---|---|
| Existing extracts fail the new verbatim check (T-9) | Report as a finding. The Principal decides whether the package is corrected; nothing is silently edited. |
| The normalisation rule hides a real paraphrase | Only the documented bold removal; anything else is a `MISMATCH` |
| Choosing which clause is "operative" is interpretation | The **package author** chooses (content, recorded `selection_basis`); the tool only verifies the quotation |
| The clause limit of 3 | Q-2 |

## 6. Open questions (Principal)
- **Q-1:** approve this plan?
- **Q-2:** keep `MAX_CLAUSES = 3` (S2 contract §2.5, R-b) and drop D-210's clause (3) to by-reference? Or raise the limit for items whose operative rule lives in accepted text? **Recommendation: keep 3**; the limit exists to keep briefings short.
- **Q-3:** quote M-TDD-01 rev 4 :77, CR-02 :37, or both? **Recommendation: both, if the limit allows** (one accepted with conditions, one ACCEPTED), each with its status stated as the source states it.

## Traceability
- EKS-108 interim evidence (B0 plan §13, EAC feedback; Track B record).
- EKS-85 (the briefing).
- The S2 package contract.
- `domain/briefing.py:152, 300–318`.
- The package draft `:348–368`.
