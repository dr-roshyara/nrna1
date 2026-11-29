# Track B: sensitivity of the frozen `prereg_v1` instrument at S5 scale (EXPLORATORY)

## Status and provenance

**Status: EXPLORATORY** (r2: reviewed by `SENSITIVITY-v1-REVIEW.md` (PASS_WITH_LIMITATIONS, F1–F9) and re-reviewed by `SENSITIVITY-v1-REREVIEW.md` (PASS_WITH_LIMITATIONS, N1–N5); all addressed below. Both reviews were fresh-context headless sessions started by the author's session). This is a property of the instrument, not of the corpus. It is a research instrument, not a governance record.

| Item | Value |
|---|---|
| Instrument under study | `research/prereg_v1.py`, imported **unchanged** (statistics and Model-0 generators) |
| Study script | `research/sensitivity_v1.py` (seed 20261007) |
| Results | `SENSITIVITY-v1.json`; quick run `SENSITIVITY-v1.quick.json` (lower R, same code) |
| Data | **Fully synthetic**. No corpus byte, reconstruction object or S5 datum was read |
| Parameters | Every population parameter is an assumption, either pilot-informed or varied over a grid (JSON `assumptions`) |
| Power settings | Power = share of R replicates with p ≤ α. B = 199 permutations (H1, H4) or 99 (H5); R = 100 (H1, H4) or 40 (H5). Monte-Carlo SE is reported per cell |
| Significance levels | α = 0.05 unadjusted; α/5 = 0.01, the Holm worst case for the 5-test family. **Every power figure below names its α** |

**Question.** If S5 delivers about 1,975 labels, can the pre-registered H1–H5 tests detect structure of a given strength? Do they stay calibrated under plausible artefacts? Without this, an S5 null result cannot be read as "no structure": it may only mean "insufficient power".

## Results

### H1: serial stickiness ρ (`t_h1`, within-object permutation)
- **Calibrated.** Rejection under the null at α = 0.05: 0.02 / 0.04 / 0.02 at n = 200 / 500 / 1975.
- **Heterogeneity check: consistent with the design, but not a real test (review F5).** Per-object i.i.d. class propensities are exchangeable within an object, so the within-object Model 0 is exact by construction (0.04 at each n, α = 0.05; 0.01 / 0.0 / 0.01 at α/5). The propensities were drawn from a symmetric Dirichlet(0.5), not one centred on the pilot frequencies. Position-dependent artefacts were **not** simulated here.
  - The reviewer's check, with a first-transition bias toward EXTENDS: the test becomes **conservative** (size 0/60), so it likely loses power rather than producing false positives (power under that artefact was not measured).
- **Power** at n = 1975, α/5:

  | ρ | Power |
  |---|---|
  | 0.02 | 0.34 |
  | 0.05 | 0.99 |
  | ≥ 0.10 | 1.0 |

- The minimum detectable stickiness at S5 scale is ρ ≈ 0.03–0.05 (α/5).

### H4: birth-kind order δ (latent SD units), date resolution s (`t_h4`)
- **Calibrated:** 0.01–0.07 at α = 0.05, at all resolutions.
- **Power for δ = 0.25:**

  | Dated objects | α = 0.05 | α/5 |
  |---|---|---|
  | 50 | 0.99 / 0.97 / 0.75 | 0.83 / 0.89 / 0.48 |
  | ≥ 200 | 1.0 | 1.0 |

  The three values are for resolutions s = 0.1 / 1 / 5.
- **Constraints (review F7):**
  - **Number of dated objects:** fewer than 50 objects with ≥ 2 dated birth kinds was not simulated.
  - **Tie resolution:** also binding. The tie-dominated regime (resolution ≫ spread, as in the pilot, where S = 0) lies **outside** the grid.

### H5: exact implications, support ≥ 3 (`implications`, curveball Model 0)
- **Size:** ≤ 0.025 at α = 0.05, including with a near-universal "floor" dimension (p = 0.95, the pilot artefact).
  - At n = 1975 the null T is always 0, so p = 1 and the size there is **degenerate** (trivially 0), not evidence of calibration (review F6).
- **Exact planted implications:** power rises with n (k = 1, α = 0.05: 0.175 → 0.575 → 1.0; at α/5: 0.025 → 0.225 → 1.0).
- **Approximate implications** (each planted a⇒b violated in a fraction ε of rows), α = 0.05:

  | Planted structure | n = 200 | n = 500 | n = 1975 |
  |---|---|---|---|
  | k = 1, ε = 0.5 % | 0.125 | 0.40 | **0.025** (analytic 0.031) |
  | k = 4, ε = 0.5 % | 0.75 | 0.85 | 0.55 (**analytic 0.41**; the simulated value is Monte-Carlo-inflated, review F3) |
  | k = 4, ε = 2 % | 0.20 | 0.20 | **0.0** (analytic 0.003) |

- **The pattern is non-monotone (review F1).** At small n, power is held down by chance implications in the curveball null (null mean T = 0.53 at n = 200, mostly a⇒floor). As n grows, those vanish, so power first **rises or stays flat**. Then it **decays**, because a planted near-implication survives (zero violations) with probability (1 − p_a·ε)^n → 0.
  - The decay is generic: for every fixed ε > 0, power tends to 0. Only its **rate** (through p_a) depends on the parameters. The reviewer confirmed this analytically and by an independent simulation.

### H2: one-sided sign test (approximation of the frozen Monte-Carlo test)

| Dated contradiction relations m | Forward share π | Exact-binomial power at α/5 |
|---|---|---|
| 30 | 0.7 | 0.43 |
| 100 | 0.7 | 0.95 |
| 10 | 0.8 | 0.11 |

- **This is an approximation (review F4).** The frozen H2 is a Monte-Carlo random-orientation test with B = 999, not the exact binomial. At B = 999 the reviewer computed m = 10, π = 0.8: 0.21; m = 30, π = 0.7: 0.39; m = 100, π = 0.7: 0.95.
- H2 is **declared PARTLY METHOD-CONSTRAINED** (`prereg_v1.py:15`): the contract orders `contradicted_by` by timeline predecessor, so π may be forced by the method rather than by the source.
- The pilot had m = 0 (UNTESTABLE).

### H3
UNTESTABLE below 10 internal label edges (pilot: 0). Power was not simulated.

## Findings

1. **H1 and H4 are fit for purpose at S5 scale** (α/5), conditional on testability: enough timelines with ≥ 3 points, and enough objects with ≥ 2 dated, non-tied birth kinds. H4 is untested below 50 dated objects and in the tie-dominated regime.
2. **H5 as frozen detects only exact closure.** At S5 scale, an H5 null **cannot** be read as "no closure structure". At n = 1975 and ε = 0.5 %, power is about 0.03 (one near-implication) to 0.41 (four); at ε = 2 % it is about 0. For every ε > 0, power decays toward 0 as n grows.
   - **Severity:** this decides whether an S5 H5 null counts as evidence or as insufficient evidence for the final verdict.
   - **Classification:** a **statistical design limitation** of the pre-registration, not an implementation defect.
3. **H2 and H3 may stay UNTESTABLE at S5.** Their testability depends on how many dated contradiction relations and internal label edges the S5 objects contain, which is unknown before S5. A positive H2 is additionally exposed to the declared method constraint.
4. **Identifiability limit for H1 (logical; not new: the ledger already marks H1 "confounded").** T sees only the class sequences. Any process that produces positive serial dependence gives the same signature, whether the source or the agent's repetition habit. A significant H1 needs a competing-model test that separates source structure from agent behaviour.

## Implications (proposals only; changing the pre-registration is a human decision, and only valid **before** S5 data are seen)

- **(P1) H5:** decide, before any S5 data exist, between:
  - **(a)** keeping exact closure and pre-registering that an S5 H5 null reads "insufficient evidence for approximate closure"; or
  - **(b)** adding an approximate-implication statistic, for example pairs with confidence ≥ 1 − ε₀ and support ≥ s₀ under the same curveball Model 0.

  If (b), the decision must also fix (review F8):
  - **the multiplicity consequence:** adding a test makes the confirmatory family 6, with a Holm worst case of α/6; substituting changes what H5 means;
  - **the floor dimension:** with ε₀ ≥ 1 − p_floor, every a⇒floor pair qualifies, so floor-like dimensions must be excluded or the statistic redefined (e.g. lift-based);
  - **validation:** ε₀ and s₀ need their own synthetic size and power check before being frozen.
- **(P2) H2/H3 (review F9: partly in place).** `run()` already reports UNTESTABLE and applies Holm only over the tested hypotheses (`prereg_v1.py:181`). Missing is a **pre-registered rule for how UNTESTABLE outcomes and the reduced family size enter the final verdict**; UNTESTABLE ≠ rejected ≠ supported.
- **(P3) H1:** make the existing ledger fields ("reconstruction-artifact models", "R2 replicate stability") **operational**: a pre-registered source-versus-agent test, using replicate reconstructions or the audit, as a condition for any H1-positive claim.

## Limitations of this study

- **Assumed mechanisms.** Synthetic generators encode stickiness, latent dates and row-wise violations. Real structure may take other forms. Non-exchangeable artefacts were tested only once, by the reviewer.
- **Permutation count (review F6).** B = 99/199 instead of the frozen 999. p ≤ 0.01 at B = 99 needs zero exceedances, so power at α/5 is **biased low** wherever the null T* is sometimes ≥ T (H5 at n = 200). There is no effect at n = 1975, where T* = 0.
- **Monte-Carlo SE.** Up to 0.08 for H5 cells (R = 40). The SE floor `sqrt(1/R)/R` at 0 and 1 is ad hoc; the rule of three gives 0.03 (R = 100) and 0.075 (R = 40).
- **Sample size.** n is the label count. The testable sub-populations (≥ 3-point timelines, dated births, internal edges) are unknown before S5.
- **Frozen-instrument check.** `git diff --stat HEAD -- research/prereg_v1.py` was empty when `PRE-STATE.txt` was recorded (after the study ran, before the review). The sha `eb6291ab…` of `prereg_v1.py`, and the shas of the study code and results, were unchanged across both reviews (PRE-STATE, POST-STATE, and a recheck after the re-review). The study imports `prereg_v1.py` read-only, so unchanged code at the end implies unchanged code during the study. Seed reproducibility of the JSON was not re-run by the reviewer.
