# prereg_v2 (joint P1–P3 amendment, DRAFT): independent review record

> **Provenance.** The orchestrator condensed this record from a fresh-context, read-only reviewer subagent's two reports (2026-10-12).
> - **Inputs:** `prereg_v2.py`, `test_prereg_v2.py`, frozen `prereg_v1.py` (sha `eb6291ab…a1f5`), G-LOG-0118–0134, package v3.3 §6–§7 and the supporting studies.
> - **Boundaries:** no data files opened; the scripts' `__main__` was not run.
> - **Status:** the draft is NOT FROZEN. Freezing needs the human's act (X-6, G-LOG-0134).
>
> Files at commit: `prereg_v2.py` sha `497fbbb8ef51451259477cb51ed9c786904e7520780516c363cdcdcc6fdaf8bf`; `test_prereg_v2.py` sha `0e656562ad0cb006d90ee0be4cedfda3090b5cb53b5b247298658a9488927560`.

## Review 1: PASS WITH REQUIRED CORRECTIONS (no blocker)

The reviewer's own test run gave 23 passed, 0 skipped. Frozen v1 was unchanged.

**MAJOR-1.** `V1.run` draws every null from one RNG (H1, H3, H4, H5, H2). Exploratory H3/H5 data therefore change H2's null draws.
- In the reviewer's synthetic check, the raw H2 p changed in 27/30 cases.
- The draft's "confirmatory family is unaffected" claim overclaimed, and its test passed by luck (T = m, B = 49).

**MAJOR-2.** The H2 reading dropped v1's "PARTLY METHOD-CONSTRAINED" declaration and the "about 40 % backward at π ≈ .6" gloss.

**Minor findings:**
- M1: VAC was dropped for H2 without a decision.
- M2: no NR-P reading was emitted.
- M3: the verdict wording was ambiguous.
- M4: power was hard-wired to B = 999.
- M5: the BH q was shown as decided.
- M6: the H3 "acyclic" result was vacuous at 0 edges.
- M7: the H4 order was not named.
- M8: test gaps (min-p vs the study, NR-P reading, B ≠ 999, H3 untestable, size).

**Confirmed correct:**
- R3 `holm_fixed`.
- `h2_power` equals family_size_cost_v1 (0.4452 at m = 30; 0.8547 at m = 66; m_first = m_stable = 58). "power ≥ 0.8" ⇔ "m ≥ 58" for m 5–1500.
- NR-P is admissible (it depends on m and the pre-registered π only).
- `t_loev`, `_tail_p` and the min-p combination match h5_design_v1.
- The H5 stream (seed + 5) is separate.
- `_h2_m` equals v1's extraction.

## Repairs (drafter)

- Every finding was addressed in the code and tests.
- The RNG coupling is disclosed as FACT, carried in the output as `rng_note`, and put to the human.
- The false test was replaced by a guaranteed property (v2 raw p = v1 raw p on the same input), plus a test showing that the coupling occurs.
- After re-review note N1, the null-size check was relabelled a smoke test and raised to B = 99.

## Review 2 (re-review): RESOLVED WITH NOTES

- 29 passed, 0 skipped. Frozen v1 unchanged. No new defect found.
- N1 (MINOR): the size test at B = 19 was too weak. Addressed after the re-review: labelled a smoke test, B = 99, R = 60. This change was not re-reviewed.
- N2 (INFO): `outcome` defaults to B = 999 outside `run`; this is harmless.

## PENDING-HUMAN items (to be decided before the freeze)

1. Is NR-P evaluated at α/3 (as drafted) or at H2's realized Holm step (minimum m 52 at α/2, 42 at α)?
2. Does VAC apply to H2? (Drafted: not assigned.)
3. P2-5: the H3 descriptive reading.
4. BH or descriptive for the exploratory family, and q? (q = 0.05 is provisional.)
5. H5: D and the exact 12-name dimension list.
6. H5 row rule: all objects (as in v1) or non-hub only?
7. The frozen single-RNG coupling: accept it, or use separate streams (a change to the frozen procedure)?
8. Is H2's removed "acyclic" half reported descriptively?

## Update after G-LOG-0135 (the human's eight decisions)

**Applied in code:**
- NR-P at α/3; no VAC for H2.
- H3: acyclic yes/no, reported as "vacuous" at 0 edges.
- BH at q = 0.05.
- The 12-name H5 list, checked against `derive_families`.
- H5 restricted to non-hub rows (`hub` field; DATA-DEFECT if it is missing or not a bool).
- **Separate deterministic streams** `random.Random("<seed>:<name>")`, with the extraction re-implemented from v1 and its statistics tested to be identical.
- H2 acyclicity reported as descriptive only.

**Review 3 (fresh reviewer): PASS WITH NOTES.**
- 37 passed. Every G-LOG-0135 safeguard is VERIFIED.
- Streams are identical under PYTHONHASHSEED = 1 and 777.
- The reviewer's counter-check: exploratory changes left every confirmatory number identical.
- The extraction matches v1 line by line.
- `hub` is a required, validated S5 field (prepare l.123; verify l.613, l.639).
- The B = 99 smoke test is adequate as labelled.

**Low-severity notes and their repairs:**
- L1 (BH when an exploratory member has no p): documented and left PENDING-HUMAN.
- L2: H1/H4 with no data gives NR, documented.
- L3: an exploratory error could abort the run. Fixed with an iterative cycle check and error isolation.
- L4: the H2 acyclicity scope is now stated.
- L5: cosmetic.

**Review 3 re-check: RESOLVED WITH NOTES.** It noted one remaining overstatement: H3 was not wrapped against errors. The drafter fixed this afterwards: H3 moved into `h3_exploratory` and is wrapped, and the error test was extended. The orchestrator verified the fix (39 passed); it was **not re-reviewed**.

**State at commit:**
- `prereg_v2.py` sha `872bfa8667ce5a27…`; `test_prereg_v2.py` sha `296700f8f1c45df1…`.
- 39 tests pass.
- `prereg_v1.py` sha `eb6291abfe0653ea…`, unchanged.

**Remaining PENDING-HUMAN item at that time:** L1. Decided afterwards as B (G-LOG-0136); see below.

## L1 = B (G-LOG-0136) and Review 4

**Change.** `bh_fixed`: BH over the fixed exploratory family {H3, H5}. A member without a p (UNTESTABLE, DATA-DEFECT or ERROR) enters with p = 1. The docstring was updated, and two tests were added.

**Review 4 (fresh reviewer): PASS, no corrections.** It covered:
- the L1 change;
- the H3 error-handling change from `d5fab6744`, which had not been re-reviewed before.

The reviewer observed:
- 41 passed, 0 skipped;
- `prereg_v1.py` unchanged;
- only the two files changed;
- `h3_exploratory` matches v1's H3 logic;
- exploratory exceptions cannot alter or abort the confirmatory result;
- `bh_fixed` matches G-LOG-0136 and uses frozen `V1.bh` correctly;
- the L1 unit test discriminates between the old and new rule.

**Accepted low-severity notes, not changed so that the reviewed version is the version to be frozen:**
- L-a: this record was stale. Fixed here; this note is record-only.
- L-b: the run-level L1 test discriminates only when 0.025 < p5 ≤ 0.05. The unit test covers that gap.
- L-c: H3-only error isolation is not tested separately; H5 is patched as well.
- L-d: ERROR keeps only the exception type name.

**Final state (to be frozen):**
- `prereg_v2.py` sha256 `827ce461634201fa4da3d69bb87890a5bae0f3bd4ac993042a1eb9cf43b1d87d`
- `test_prereg_v2.py` sha256 `8e126dd8fc335700bdb7d0fb7ad3ce44aec67194c9c1b4f8757177662b5a18e4`
- 41 tests pass.
- `prereg_v1.py` sha256 `eb6291abfe0653ea0a5dcaee8c0dcaf04ab6d47ecf40b3cb960dda103ac1a1f5`, unchanged.

**Changes after the last review:** none to code or tests.
