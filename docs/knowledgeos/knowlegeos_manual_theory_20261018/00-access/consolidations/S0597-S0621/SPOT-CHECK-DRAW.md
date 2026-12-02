# Spot-check draw, consolidation S0597–S0621 (EXTRACTION-ASSESSMENT-PLAN §2a)

| Field | Value |
|---|---|
| Status | **Draw done and recorded by the Governance Engineer before any commission was written.** No reviewer commissioned |
| Rule | `03-methodology/EXTRACTION-ASSESSMENT-PLAN-S0597-S0621.md` §2a, with the Principal's allocation decision (decision record, addendum 2026-12-02T09:27:47Z; plan Revisions) |
| Run | `python3 -I spot_check_draw.py --json`, first run 2026-12-02T09:28:43Z (the draw); re-runs reproduce it (`check_spot_check_draw.py` S3) |
| Population source | read log `tmp/corpus-reading/READ-LOG-CHRONO-20261018.tsv` as committed at the settlement commit `cf8d2853a` (the working-tree copy carries the S0622 session's rows) |
| Labels | [V] checked · [I] interpretation · [U] not established |

## 1. Procedure (fixed before the run; the script's docstring)

1. Population: the in-order sources S0597–S0621 (read-log rows with depth `full` and purpose `book: …`; the earlier branch-consult row of S0612 excluded; no added topic-full source in these windows). [V] 25 sources.
2. Kind by path: estate record under `reviews/`, `classification/`, `synthesis/`, or a census or extraction record; otherwise analysis. [V] 23 estate records (22 under `reviews/kernel/`; S0602 `brainstorming/synthesis/EXTRACTION-LEDGER.md`), 2 analyses (S0613, S0620, adviser replies under `brainstorming/phase_measure_theory/`). [I] the kernel review findings are critiques in content; §2a classes by path, so they are estate records.
3. `rng = random.Random(20261202)`; first call `rng.choice(["analysis", "estate"])` names the kind that gets two.
4. Length rule: if no estate record is over 500 lines and the analysis kind gets one, only analyses over 500 lines are eligible there. [V] Only S0620 (1,776 lines) is over 500.
5. Within each kind, eligible sources ordered by S-ID; `rng.sample(eligible, n)`, analysis first, then estate.

## 2. Output

| Draw | Result |
|---|---|
| Kind with two | analysis (so the length rule did not restrict; both analyses drawn) |
| Analysis (2 of 2) | **S0620**, **S0613** |
| Estate (1 of 23) | **S0601** |

| S-ID | Kind | Lines | Path | Section | Source sha256 (read log = file now) |
|---|---|---|---|---|---|
| S0601 | estate | 62 | `docs/knowledgeos/reviews/kernel/session2/S2-F011-altitude-test-on-determinism-two-results.md` | §8.156 (C162; with S0597–S0600) | `0a09f24c…27d37e6` [V] |
| S0613 | analysis | 278 | `docs/knowledgeos/brainstorming/phase_measure_theory/20260825-204244_where-to-concentrate-measure-theory-vs-knowledgeos-definition.md` | §8.159 (C165) | `7498cd9e…bed171daf` [V] |
| S0620 | analysis | 1,776 | `docs/knowledgeos/brainstorming/phase_measure_theory/20260825-210750_phase-1-redefinition-what-phase-1-should-accomplish.md` | §8.161 (C167) | `8f443ad2…2ed0` [V] |

Total 2,116 source lines. [I] With the analysis kind drawn for two, the sample holds the whole analysis kind and 1 of 23 estate records: it is not proportional, and §2a does not ask it to be (a diagnostic sample, not an estimate).

## 3. The three sections in the settled working book

[V] Unchanged since the settlement commit `cf8d2853a` at the time of this record (`git diff cf8d2853a` empty; S0622's window folder exists, untracked, and no manuscript file is modified).

| Section | Lines | sha256 |
|---|---|---|
| `chapter_08/08.156-…` | 81 | `bbb367ef861c7fd0c904e6a70e0dcd9f853ebab8ab2597e6c9070cce5decdc32` |
| `chapter_08/08.159-…` | 63 | `f4c9333e76c317e6f024b3dde5be479dbca176de3c6dd799cf79efe76df8824e` |
| `chapter_08/08.161-…` | 91 | `67b0df37c5aee49541ebf7fe49e3701525a7535f10c982d476cef2aff78afaee` |

## 4. Script output, verbatim

```json
{"counts": {"analysis": 2, "estate": 1}, "eligible": {"analysis": ["S0613", "S0620"], "estate": ["S0597", "S0598", "S0599", "S0600", "S0601", "S0602", "S0603", "S0604", "S0605", "S0606", "S0607", "S0608", "S0609", "S0610", "S0611", "S0612", "S0614", "S0615", "S0616", "S0617", "S0618", "S0619", "S0621"]}, "kind_with_two": "analysis", "length_restricted_analysis": false, "population": [{"kind": "estate", "lines": 51, "path": "docs/knowledgeos/reviews/kernel/session2/S2-F009-finding-1-undercuts-finding-2s-evidential-force.md", "s_id": "S0597", "section": "book: \u00a78.156 (window C162)"}, {"kind": "estate", "lines": 56, "path": "docs/knowledgeos/reviews/kernel/session2/S2-F008-the-determinism-contradiction-may-be-modal-not-logical.md", "s_id": "S0598", "section": "book: \u00a78.156 (window C162)"}, {"kind": "estate", "lines": 95, "path": "docs/knowledgeos/reviews/kernel/session2/S2-F005-restatement-is-not-independent-arrival.md", "s_id": "S0599", "section": "book: \u00a78.156 (window C162)"}, {"kind": "estate", "lines": 74, "path": "docs/knowledgeos/reviews/kernel/session2/S2-F010-membership-boundary-mechanism-semantics-are-not-separated.md", "s_id": "S0600", "section": "book: \u00a78.156 (window C162)"}, {"kind": "estate", "lines": 62, "path": "docs/knowledgeos/reviews/kernel/session2/S2-F011-altitude-test-on-determinism-two-results.md", "s_id": "S0601", "section": "book: \u00a78.156 (window C162)"}, {"kind": "estate", "lines": 412, "path": "docs/knowledgeos/brainstorming/synthesis/EXTRACTION-LEDGER.md", "s_id": "S0602", "section": "book: \u00a78.157 (window C163)"}, {"kind": "estate", "lines": 125, "path": "docs/knowledgeos/reviews/kernel/session1/S1-F005-mathematics-as-description-not-kernel-and-a-third-member-list.md", "s_id": "S0603", "section": "book: \u00a78.158 (window C164)"}, {"kind": "estate", "lines": 77, "path": "docs/knowledgeos/reviews/kernel/session2/S2-F014-the-closeness-claim-has-no-measure-and-no-null-hypothesis.md", "s_id": "S0604", "section": "book: \u00a78.158 (window C164)"}, {"kind": "estate", "lines": 57, "path": "docs/knowledgeos/reviews/kernel/session2/S2-F015-persistence-of-a-position-is-not-convergence-on-it.md", "s_id": "S0605", "section": "book: \u00a78.158 (window C164)"}, {"kind": "estate", "lines": 90, "path": "docs/knowledgeos/reviews/kernel/session2/S2-F016-the-intersection-could-not-have-shrunk-and-authority-returns.md", "s_id": "S0606", "section": "book: \u00a78.158 (window C164)"}, {"kind": "estate", "lines": 87, "path": "docs/knowledgeos/reviews/kernel/session2/S2-F012-a-measured-absence-is-not-an-arrival-at-a-thesis.md", "s_id": "S0607", "section": "book: \u00a78.158 (window C164)"}, {"kind": "estate", "lines": 98, "path": "docs/knowledgeos/reviews/kernel/session1/S1-F006-semantic-measurement-is-knowledge-base-relative.md", "s_id": "S0608", "section": "book: \u00a78.158 (window C164)"}, {"kind": "estate", "lines": 119, "path": "docs/knowledgeos/reviews/kernel/session1/S1-F007-kernel-as-god-object-six-conflations.md", "s_id": "S0609", "section": "book: \u00a78.158 (window C164)"}, {"kind": "estate", "lines": 129, "path": "docs/knowledgeos/reviews/kernel/session1/S1-F008-nine-capability-minimum-map-derived-from-existing-law.md", "s_id": "S0610", "section": "book: \u00a78.158 (window C164)"}, {"kind": "estate", "lines": 140, "path": "docs/knowledgeos/reviews/kernel/session1/S1-F009-kernel-as-boundary-not-component-and-the-equilibrium-criterion.md", "s_id": "S0611", "section": "book: \u00a78.158 (window C164)"}, {"kind": "estate", "lines": 145, "path": "docs/knowledgeos/reviews/kernel/session1/S1-F010-admission-is-the-first-transition-not-the-core-act-and-a-rival-state-set.md", "s_id": "S0612", "section": "book: \u00a78.158 (window C164)"}, {"kind": "analysis", "lines": 278, "path": "docs/knowledgeos/brainstorming/phase_measure_theory/20260825-204244_where-to-concentrate-measure-theory-vs-knowledgeos-definition.md", "s_id": "S0613", "section": "book: \u00a78.159 (window C165)"}, {"kind": "estate", "lines": 144, "path": "docs/knowledgeos/reviews/kernel/session1/S1-F011-kernel-as-transformation-boundary-and-a-sixteen-item-exclusion-set.md", "s_id": "S0614", "section": "book: \u00a78.160 (window C166)"}, {"kind": "estate", "lines": 162, "path": "docs/knowledgeos/reviews/kernel/session1/S1-F012-kernel-as-epistemic-accountability-core.md", "s_id": "S0615", "section": "book: \u00a78.160 (window C166)"}, {"kind": "estate", "lines": 148, "path": "docs/knowledgeos/reviews/kernel/session1/S1-F013-eight-fold-unresolved-verdict-and-the-classification-problem.md", "s_id": "S0616", "section": "book: \u00a78.160 (window C166)"}, {"kind": "estate", "lines": 144, "path": "docs/knowledgeos/reviews/kernel/session1/S1-F014-epistemic-states-as-derived-projections-of-relationships-and-assessments.md", "s_id": "S0617", "section": "book: \u00a78.160 (window C166)"}, {"kind": "estate", "lines": 76, "path": "docs/knowledgeos/reviews/kernel/session2/S2-F017-the-eight-formulation-count-is-inflated-four-ways.md", "s_id": "S0618", "section": "book: \u00a78.160 (window C166)"}, {"kind": "estate", "lines": 71, "path": "docs/knowledgeos/reviews/kernel/session2/S2-F018-f009-f010-is-a-scope-difference-not-a-reversal.md", "s_id": "S0619", "section": "book: \u00a78.160 (window C166)"}, {"kind": "analysis", "lines": 1776, "path": "docs/knowledgeos/brainstorming/phase_measure_theory/20260825-210750_phase-1-redefinition-what-phase-1-should-accomplish.md", "s_id": "S0620", "section": "book: \u00a78.161 (window C167)"}, {"kind": "estate", "lines": 80, "path": "docs/knowledgeos/reviews/kernel/session2/S2-F019-the-negative-result-has-the-same-provenance-weight-as-what-it-undercuts.md", "s_id": "S0621", "section": "book: \u00a78.162 (window C168)"}], "read_log_commit": "cf8d2853a", "sample": ["S0620", "S0613", "S0601"], "seed": 20261202}
```
