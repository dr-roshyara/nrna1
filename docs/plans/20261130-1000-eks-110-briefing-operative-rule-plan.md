# EKS-110: the briefing delivers the operative rule (plan)

| Field | Value |
|---|---|
| **Status** | **CANDIDATE: awaiting the Principal's approval** |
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
- **D-4 Output.** Markdown prints `Source: path:line@commit` under each clause whose source differs from the item's. JSON adds `extract[i].provenance`.
- **D-5 Package content** (draft, non-authoritative):
  - D-210's extract quotes the direction rule with its own source.
  - **Candidates:** M-TDD-01 rev 4 `…2026-11-12-m-tdd-01-rev2-membership-lifecycle-and-release-1-integration.md:77`, and/or CR-02 `…2026-11-10-membership-change-request-cr-02-standing-in-c1-c2.md:37`, at the current commit.
  - The clause limit is 3 (Q-2), so the item keeps (6) "no implementation authorised" and adds one or two operative clauses, dropping (3) "build gates" to by-reference.
  - The `selection_basis` text is updated to say why.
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
- [ ] RED: T-1 … T-11; commit.
- [ ] GREEN: D-1 … D-4; commit.
- [ ] Package content D-5; T-8 and T-9 green; commit.
- [ ] Developer guide (`developer_guide/eks_briefing/…`, next number) and the index; commit.
- [ ] Independent read-only review; record it verbatim; stop at the Principal.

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
