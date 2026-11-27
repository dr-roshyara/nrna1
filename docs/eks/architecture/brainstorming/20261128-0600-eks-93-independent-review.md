# EKS-93 — Independent Review (Stage F)

- **Reviewer:** a fresh-context subagent, read-only. It is the same model family as the author, not a human reviewer.
- **Range:** `67fbadcb1` (RED), `66a389beb` (GREEN), `424b65ce4` (records).
- **Probes:** under `/tmp/eks93-review/`; the repository's observation log was not touched.
- **Verdict:** **ACCEPT WITH CHANGES.** There is one new MAJOR finding (LF-1). Under the Principal's stop rule the line **stops here**, and the follow-up story (EKS-94) is **not authorised**.

## Findings

| ID | Severity | Finding | Disposition |
|---|---|---|---|
| **LF-1** | **MAJOR** (by class; crafting it takes an unusual package) | `_view` treats **any** mapping with `type: mapping` and a list-valued `entries` as a described mapping, **even when it has other keys**. A decision D-1 whose package data contains `type: mapping` and `entries: [{key: id, key_type: str, value: D-FAKE}, …]` renders in Markdown as `### D-FAKE (spoofed)`. The source and authority show as `None`, the critical clause is dropped, and the exit code is 0. JSON is correct. This regression was **introduced by EKS-93**: the RED-stage code renders D-1 correctly. *Reproduced by the author:* `_view({"id": "D-1", "type": "mapping", "entries": [{"key": "id", …, "value": "D-FAKE"}]})` gives `{'id': 'D-FAKE'}`. | **Stop.** Follow-up **EKS-94**, NOT authorised. The reviewer's fix: require `set(value) == {"type", "entries"}` and well-formed entries, plus a regression test. |
| LF-2 | MINOR | The KF-8 change, which respects `sys.stdout.errors`, allows lossy delivery at exit 0: `ascii:replace` turns "Größe ≤ 5" into `Gr??e ? 5`; `ascii:backslashreplace` produces **invalid JSON**; `latin-1:ignore` drops characters. The log records `prepared`. | Recorded risk **R-93e**. The caller opts in by setting the error mode. EKS-94 should decide between accepting only `strict` and documenting the behaviour. |
| LF-3 | MINOR | When stderr goes to the same failed sink (`>/dev/full 2>&1`, `2>&1 \| true`), the exit code is still **120**. The stderr message itself fails after fd 1 has been redirected. The log stays truthful. The story's "in every case" over-claims. | Recorded risk **R-93f**. |
| LF-4 | MINOR | The KF-4 tests are narrower than "resolved (Y5, Y6)": mutants removing `_view` from provenance, gaps or by-reference items, or changing the `1 (int)` label, **survive**. The code works when checked by hand. The non-text-key note covers top-level critical items only. | Recorded risk **R-93g**: test gap. The claim in the story is narrowed. |
| LF-5 | NIT | Guide 02, "A false success can only remain where the process is killed …": an unwritable `output_failed` line, and LF-2, are further cases. | Recorded. The fix belongs to EKS-94's documentation. |
| LF-6 | NIT | The GREEN commit message says "277 passed", but the GREEN tree had 276 of 277. | **Author's clarification:** the mutation run (control 184 passed) ran **before** the guide edit that broke the doc guard, so the control was valid for the code under mutation. The "277 passed" in the immutable GREEN commit message is inaccurate. The story's deviation note is the correction on record. |

## Verified correct (by the reviewer)
- **KF-1:**
  - A small refusal, a small briefing (JSON and Markdown) and a large briefing to `/dev/full` all give exit 2, no "Exception ignored", and the log `[prepared, output_failed]`.
  - Broken pipes (`head -c 1`, a reader that exits immediately, a pre-closed pipe) give exit 2 and `output_failed (BrokenPipeError)`.
  - The RED-stage code gives exit 120 on the same input.
- **KF-2:** `>&-` gives exit 2 with the message and no log.
- **KF-6** behaves as claimed.
- **Display-view keys:** text keys cannot collide with non-text keys.
- **JSON:** the described form is unchanged everywhere.
- **Tests:** 277 passed with the real exit status 0 and no skips on this host; architecture guards 9 passed. At RED there were exactly 7 strict-xfail tests.
- **Mutations:** Y1, Y3, Y4 and Y5 were reproduced with the story's kill counts.
- **Scope:** only `briefing_cli.py` and `briefing_output.py` changed. No domain, application, dependency, hook, `CLAUDE.md` or pilot change.

## Residual risks (from the reviewer)
1. A literal mapping whose only keys are `{type, entries}` is indistinguishable from a described mapping. This predates EKS-93.
2. `/dev/full` is verified on Linux only (R-93a).
3. A partial delivery is recorded without a byte count (R-93b).
4. **The domain silently drops non-text keys in extract clauses, in JSON too.** This is outside the slice. It is a backlog note, not a finding of this slice.
5. A kill between recording and writing leaves `prepared` with no output (R-93c).
