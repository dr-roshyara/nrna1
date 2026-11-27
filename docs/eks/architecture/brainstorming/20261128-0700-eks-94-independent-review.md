# EKS-94 — Independent Review

- **Reviewer:** a fresh-context subagent, read-only. It is the same model family as the author, not a human reviewer.
- **Range:** `865edea71` (RED), `ebd8d9bf1` (GREEN), `c633ff261` (records); baseline `3ff23eeb6`.
- **Probes:** under `/tmp/eks94-review/`; the repository's observation log was not touched.
- **Verdict:** **ACCEPT.** There is no MAJOR or BLOCKER finding. Under the Principal's stop rule, the minor findings and nits become **recorded risks**. They start no implementation slice.

## Findings

| ID | Severity | Finding | Disposition |
|---|---|---|---|
| MF-1 | MINOR (not a regression; same at baseline) | An exactly-shaped described mapping whose entry has `key_type: str` and a list or mapping as its key crashes the **Markdown** view (`TypeError: unhashable type`, exit 3). JSON exits 0, and nothing is recorded. *Reproduced by the author:* `_view({"type": "mapping", "entries": [{"key": [1, 2], "key_type": "str", "value": "x"}]})` raises `TypeError`. | Recorded risk **R-94c** → backlog **EKS-95**, NOT authorised |
| MF-2 | MINOR | The shape check admits forms that `to_strict_json_value` never emits: duplicate str keys (a conflict renders as `C-FAKE` while the JSON carries both entries), a non-str `key_type`, or `key_type: str` on a non-str key. So R-94a is wider than necessary. It is reachable only for gaps, conflicts and by-reference items; the domain validation protects critical items. | Recorded risk **R-94d** → EKS-95, NOT authorised. R-94a's wording is narrowed to "well-formed exact shapes" |
| MF-3 | NIT | An unknown codec in `PYTHONIOENCODING` makes the interpreter fail at startup with exit 1 before any EKS code runs. That exit code collides with "refusal". This predates EKS-94. | Recorded (administrator note) |
| MF-4 | NIT | The CONTEXT headline "display-view spoofing closed" over-claims. | **Corrected** in `.claude/CONTEXT.md` |

## Verified correct (by the reviewer)
- **Scope:** only the two adapters, the tests and guides 00 and 02 changed. Architecture guards: 9 passed.
- **Tests:** 289 passed with real exit status 0; 86 command tests.
- **RED first:** with `--runxfail` at `865edea71`, all 7 defect tests fail on the defect itself. The RED count was 280, which confirms the story's correction. The tests added at GREEN are disclosed.
- **Mutation:** Z1, Z2, Z3, Z4, Z6 and Z7 were reproduced against a 196-test control, with **exactly** the story's kill counts.
- **LF-1 on the real CLI:**
  - extra `type`/`entries` keys on critical items, provenance, extract clauses, by-reference items, conflicts and gaps no longer change what is shown;
  - exact shapes in critical, provenance or extract fields are refused by the domain (`MALFORMED_PACKAGE`);
  - KF-4 is not regressed.
- **LF-2 on the real CLI:**
  - lossy modes (ascii and latin-1 variants, and `LC_ALL=C` with locale coercion off) give exit 2, nothing recorded and nothing written;
  - utf-8 variants, the default, and plain `LC_ALL=C` give exit 0 with the text exact;
  - exactly encodable output under a lossy mode still succeeds.
- **Docs:** the claims match the code.
