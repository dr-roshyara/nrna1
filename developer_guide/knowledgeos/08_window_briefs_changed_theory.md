# 08 — `window_briefs.py`: changed theory counted by commit

> **A settlement counts from the commit that adds it, not from when its file
> appears on disk or when its edits were applied.**

## Purpose

This guide covers the fix to the step-2 brief generator of the manual-theory
lane, `docs/knowledgeos/knowlegeos_manual_theory_20261018/tmp/tools/window_briefs.py`,
authorized by the Principal's decision of 2026-12-03T17:56:42Z (decision record
`8861658b1`), made tests-first (RED `309dac443`, GREEN `ab13a4602`). It changes
no rule: it makes the brief state what Rulebook v1.6 §2 step 9 already requires
("every review brief lists them as changed theory, **in full**").

## Where it fits

Research-lane tooling, not the KnowledgeOS kernel and not EKS. It is run by the
Professor to write a window reviewer's briefs (`--step 1|2|all`). The
methodology it serves lives in `03-methodology/RULEBOOK-v1.6.md`; W9 (one window
ahead) and §2 step 9 (changed theory) are the two rules this fix touches.

## What was wrong

- Settlements were dated by their `settle` rows in `STAGE-EVENTS.tsv`, which
  record when edits were *applied*. C195's edits were applied at 14:2xZ but
  committed at 17:46:35Z, after C196's draft (14:47:42Z), so C196's brief did
  not ask for the W9 recheck.
- Only `C<n>-…` folders were scanned, so a `CONSOLIDATION-…` settlement was never
  listed (C194's brief needed it added by hand).
- The W9 guard accepted a `SETTLEMENT.md` on disk as settled, even when it was
  not committed.

## How it works now

| Function | Does |
|---|---|
| `settled_at(folder)` | UTC time of the earliest commit that **added** `folder/SETTLEMENT.md`; `None` if uncommitted or outside the repository |
| `_settlement_commits(review)` | one `git log --diff-filter=A --name-only -- '*/SETTLEMENT.md'` over the review folder, cached (about 200 folders; one query instead of one per folder) |
| `settlements_before(n, review)` | every committed settlement of an earlier window (`C<m>`, m < n) or of a consolidation, in commit order |
| `previous_brief_time(n, review)` | the latest `step2`/`brief2` stage event of an earlier window whose event says the brief was written |
| `changed_settlements(n, review, folder)` | settlements committed after the **earlier** of the previous brief and this window's first draft; for a window briefed again after it settled, nothing committed after its own settlement; otherwise the latest committed settlement |

The W9 recheck sentence is added when any listed settlement was committed after
this window's draft. Step 2 is refused while the previous window has no
committed `SETTLEMENT.md`.

## How to use

```bash
cd docs/knowledgeos/knowlegeos_manual_theory_20261018
python3 -I tmp/tools/window_briefs.py --window C197 --sources S0707,S0708,S0709,S0710,S0711 \
    --section 08.191 --reviewer W1 --step 2
```

The derived values are printed, e.g. `changed theory: C195 (2026-12-03T17:46:35Z)`.
If the previous window is not committed, the tool stops with a W9 message.

## Testing

```bash
python3 -I tmp/tools/test_window_briefs.py <scratch dir>
```

Cases 4–5 cover this fix on real records: C196 lists C195 and asks for the W9
recheck; C194 lists the consolidation S0651–S0684 and C193, not C192; a
`SETTLEMENT.md` on disk but uncommitted is refused under W9. The suite runs in
about 6 s.

## Pitfalls

- **Older stage records** (C153–C156) write times without seconds and record
  "dispatch", not "brief written". The previous-brief time is then not found and
  the fallback applies; the records are left as they are.
- **A test fixture outside git** has no commit times: every settlement in it
  counts as uncommitted.
- The tool lists changed theory; checking it is the settlement verifier's work
  (§6.5), not the tool's.

**Traceability:** decision 2026-12-03T17:56:42Z (`8861658b1`); tests `309dac443`;
fix `ab13a4602`; register note `bc86e0c43`.
