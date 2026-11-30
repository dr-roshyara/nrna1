# EKS-116 — Briefing Markdown: code-span escaping and non-text entries render faithfully

- **Raised:** 2026-11-30, from the EKS-115 independent review (`docs/eks/evaluation/20261130-eks-115-independent-review.md`, findings 1–4).
- **Status:** **BACKLOG. Not authorised.** Needs a story decision and a plan before any work.
- **Class:** EKS briefing output fidelity (`adapters/briefing_output.py`, `render_markdown`).
- **Today's exposure:** none known. Every real package value is a plain path.

## Findings (verified by the reviewer's probes)
1. **A backtick inside a value breaks the code span.** `tests/A`B.php` renders as code `tests/A`, then plain `B.php` and a stray backtick: the reader sees a different path. A newline inside a value is joined by CommonMark with a space.
   - **This pattern pre-dates EKS-115.** It is shared by "By reference" (`` `source` ``) and the head lines (briefing id, commit, package sources), not only by the verification references.
2. **Non-text entries render in Python's `repr`**, not in their JSON form: single quotes, and described values such as `{'type': 'float', 'value': 'nan'}`. `_view` is not applied to the verification references, unlike gaps and conflicts. Nothing is dropped, but the form is altered.
3. **An empty-string value** renders as ``` `` ```, which in CommonMark is literal backticks, not an empty code span. The entry is ambiguous.
4. **Missing tests:** non-text entries, backticks, newlines, explicit `null` / `[]` (only the absent field is tested); T-4 asserts exactly one entry only indirectly.

## Candidate remedy (to be planned)
- Choose a fence longer than the value's longest backtick run (or escape it).
- Render non-text values with `json.dumps(…, ensure_ascii=False)` (or `_view` + JSON).
- Render an empty value explicitly, e.g. `(empty)`.
- Add tests for each case.
- Apply this to every Markdown section that wraps values in code spans, and correct guide 02's "unaltered" wording, which holds for plain text values.

## Non-goals
No change to the JSON, the domain, the package or knowledge selection.
