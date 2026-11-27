# EKS-67 — Principle registry: semantic correction (returned from audit EKS-66)

**Raised:** 2026-11-27 · **Source:** EKS-66 audit, defects D-1…D-10
**Status:** BACKLOG · **needs Principal authorisation** (proposed correction scope) · **Class:** correction (TDD)

## The problem, in business terms

The registry tells a reader that **35 lessons are "covered"**, but `covered` only means *"a related file exists"*:
- 15 of those homes are PROPOSED or DRAFT documents;
- 12 NONE rows were forced to point at an irrelevant file;
- 27 REV rows point at the registry itself;
- the rationales were written from an AI summary, not from the book. Checking 10 chapters against the book found 4 meaning drifts and 1 wrong NONE.

**A governance catalogue that overstates control is worse than none**, because people stop looking.

## What is asked (proposed scope; the Principal may narrow it)

1. **Vocabulary** (audit §5; model-integrity tested): replace `primary` + `coverage` + `secondary` with `lesson_nature` · `mechanism` · `mechanism_state` · `home_authority` (derived from the home's status line) · `basis` (source-stated / inferred). The `home` becomes optional for `mechanism: none`.
2. **Source fidelity:** verify all 97 rows against the book (the Principal's copy). Record a chapter page reference, **never chapter text**. Fix #19, #46, #63, #71 (home → Operating Loop phases 8–10), #94, #95, #73.
3. **Anchors:** validate `#anchor` against headings or YAML keys; fix `#the-operating-loop` (9 rows).
4. **Security tests (RED first):** `..` and absolute homes refused (mutants M11/M12 must be killed); decide symlink handling.
5. **CLI wording:** "STRUCTURALLY VALID"; the summary prints mechanism state, not "covered".
6. **Dependency:** declare PyYAML (pinned) for the package.

## Acceptance criteria

- [ ] RED tests first for every new rule; mutants M11/M12 killed.
- [ ] 97 rows re-mapped; every `basis: source-stated` row carries a page reference.
- [ ] No row claims an automated or adopted mechanism its home does not have.
- [ ] Developer guide 01 updated.
- [ ] Independent audit, then Principal acceptance.
