# Consolidation S0724–S0754: dispatch record (the Professor's)

*2026-12-05 (UTC). The Professor, session nrna1-81. Authority: the Principal's authorisation of the commission, 2026-12-05T07:39:54Z; the Governance Engineer's go by the direct line (G1–G8 pass; frozen copy `BOOK-UNDER-REVIEW/` committed `f7e338ac8`, built from the freeze commit `adf6db10f`; `QUALIFIER-PART-A.txt` in the folder; G2 on the copy clean). This file is outside the readers' folder; no reader is given it. It records what was dispatched, not what ran: whether each reader ran on the model requested is not verified (conformance unverified, Rulebook v1.7 §12).*

## Dispatches

All six were dispatched at **2026-12-05T08:30:41Z** (the time taken immediately before the dispatch, in one batch), each as a fresh `kos-lane-reviewer` agent, run in the background, with its own scratch directory (`<Professor's scratchpad>/reader-<X>`).

| Reader | Commission | Model requested | Prompt beyond the commission |
|---|---|---|---|
| A | `CONSOLIDATION-S0724-S0754/COMMISSION-A.md` | session default (Opus 5.5) | the paths of the copy, the lane root and its scratch; the access rules restated; **the GE's Part A limit** (the tool parsed only §8.195–§8.198; Ch. 10 has no "**Cn." headers, so no Ch. 10 flags; hand Part B the only qualifier check, applied to every qualified claim whatever its header form, with how they were identified) |
| B | `COMMISSION-B.md` | session default (Opus 5.5) | as A, with the same Part A limit |
| D | `COMMISSION-D.md` | session default (Opus 5.5) | the paths and the access rules restated |
| D2 | `COMMISSION-D2.md` | **Sonnet** (a different model from D; blind to D) | as D |
| G | `COMMISSION-G.md` | session default (Opus 5.5) | the paths (copy, `C3-TERMS.tsv`, scratch) and the access rules restated |
| H | `COMMISSION-H.md` | session default (Opus 5.5) | as G |

Each prompt asked for the report once, as the final message, beginning "CONSOLIDATION S0724–S0754: REPORT <X>", with the file and command list at its end.

## Hand-backs

Each report is saved verbatim from the agent's task transcript by `tmp/tools/save_handback.py` (marker "CONSOLIDATION S0724–S0754: REPORT <X>") as `CONSOLIDATION-S0724-S0754/REPORT-<X>.md` with `SHA256-REPORT-<X>.txt`, and reported to the Governance Engineer for hash verification before the integration is dispatched.

| Reader | Returned (UTC) | Candidates | sha256 |
|---|---|---|---|
| G | 2026-12-05T08:41:21Z (saved) | 2 (longest taken) | `5ee0a2898beed1110a81da8df7a1346879d070de483e08a69f1f27b1d2ef87e8` (harness usage: 250,938 tokens, 45 tool uses, 580 s) |
| H | 2026-12-05T08:45:05Z (saved) | 2 (longest taken) | `0d36ac26225caa014c2684da17ca83b29db9a8c72f72d436dbc46b0ade49ec65` (harness usage: 349,392 tokens, 51 tool uses, 752 s) |
| A | 2026-12-05T08:46:25Z (saved) | 2 (longest taken) | `110479bf26765c0025e2da7a63538060470e8db9d8a81a95497bfc3164d0f9c5` (harness usage: 236,755 tokens, 67 tool uses, 888 s) |
| B | 2026-12-05T08:48:59Z (saved) | 2 (longest taken) | `ea845fbc00c8cab46aa8022f3d6a1dc4e90cba6e125af34c5730f8e26c8becdf` (harness usage: 300,772 tokens, 86 tool uses, 1,042 s) |
| D2 | 2026-12-05T08:49:11Z (saved) | 2 (longest taken) | `97771edd6b06cf283d1cf346a2604922dcb2357f5312905ce7b32906a598ccb2` (harness usage: 411,576 tokens, 74 tool uses, 1,044 s) |
| D | 2026-12-05T08:51:36Z (saved) | 2 (longest taken; checked: no "REPORT D2" in it) | `5601b994ab7bdb33f7ec937c418efbc0f70d71bd93bfda33ea204ac332c24249` (harness usage: 212,194 tokens, 79 tool uses, 1,195 s; D's context was compacted during its run, which it discloses) |

## Integration

The Governance Engineer's reports-received check passed (all six reports match their sha256 and begin with their markers; REPORT-D holds no D2 text; the frozen copy still verified), and the GE gave the go by the direct line. The integration reviewer was dispatched at **2026-12-05T08:52:41Z** (the time taken immediately before the dispatch) as a fresh `kos-lane-reviewer` agent, run in the background, on the session default model (Opus 5.5), with its own scratch directory (`<Professor's scratchpad>/integration`), under `CONSOLIDATION-S0724-S0754/INTEGRATION-COMMISSION.md`. The prompt beyond the commission: the paths (lane root, folder, copy, tools, allowed list, scratch); the access rules restated; four inputs, none a ruling: the Part A limit for Ch. 10; reader D's starting context showed a commit subject naming report G (the GE's addition: weigh whether it bears on D's independence from G); the concordance count difference (713 on the book at the freeze commit, per the GE); the readers' disclosed deviations for task 18. Report asked once, beginning "CONSOLIDATION S0724–S0754: INTEGRATION REPORT".

| Report | Returned (UTC) | Candidates | sha256 |
|---|---|---|---|
| INTEGRATION | 2026-12-05T09:14:44Z (saved) | 2 (longest taken) | `47ce4aa132e2d429815057f4a2f5b2c3bf6181144374a976dc91957d4b1af9d9` (harness usage: 394,677 tokens, 91 tool uses, 1,294 s) |
