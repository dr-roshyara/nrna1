# Family-size cost of Holm α/k for H1, H2, H4 (FAMILY-SIZE-COST-v1)

**Status: EXPLORATORY · authority: generated · synthetic only · not a pre-registration amendment.** Quantifies the X-2 gap of `P1-P3-PREREG-DECISION-PACKAGE-v3.3.md` (H2 m_min and H1/H4 power at α/6, α/7 "not computed / never simulated"). Recommends nothing. α = 0.05 is **assumed** (no α is frozen); Holm's first step is α/k, k = 5 baseline, 6, 7 (3, 4 for completeness).

## Method
- `prereg_v1.py` imported unchanged via importlib (sha `eb6291ab…` asserted at start and end); generators from `sensitivity_v1.py` (sha `dfc3a783…`) unchanged. No corpus byte, S4/S5 object or ledger read.
- **H2:** exact power of the frozen Monte-Carlo sign test (B = 999): T ~ Bin(m, π), K = #{T* ≥ T} ~ Bin(B, q(T)), reject iff (1+K)/(B+1) ≤ a — the P2-TESTABILITY-v1 Part A computation. Reject iff K ≤ kmax: 15/11/9/7/6 at α/3…α/7. Spot-validated by direct simulation with `P.t_h2`/`P.m0_h2`/`P.perm_p` (R = 1500).
- **H1/H4:** frozen `t_h1`/`m0_h1` and `t_h4`/`m0_h4` with `perm_p` semantics at **B = 999** (frozen default; SENSITIVITY-v1 used 199). R = 100 per cell. One K per replicate is decided at all levels (paired, nested rejection regions); draws stop once K > 15, which leaves every reported decision identical to the full-B test on the same draws. MDE = linear interpolation of the power curve at 0.8, SE by the delta method (approximate).
- Settings: H1 as SENSITIVITY-v1 (6 classes, p = .47/.15/.12/.10/.08/.08, 2–6 transitions), n = 200, 1975, finer ρ grid. H4 as SENSITIVITY-v1 (2–5 kinds, latent SD 1), n = 50, 200 at s = 0.1/1/5 and n = 1000 at s = 1, finer δ grid.

## Validity check: α/5 baselines reproduced
| Item | Reference | This study |
|---|---|---|
| H2 m_min (π = .8/.7/.6, α/5) | 28 / 66 / 262 | **28 / 66 / 262** (also α/4 27/63/250, α/3 26/58/232 as P2) |
| H2 direct sim vs exact, m = 66 π = .7 | — | α/5 .814±.010 vs .807; α/7 .764±.011 vs .765 (all 10 points within 1 SE) |
| SENSITIVITY-v1 cells re-run with original seeds (B = 199) | H1 n=1975 ρ=.02/.05: .34/.99; n=200 ρ=.1: .70; H4 n=50 δ=.25: .83/.89/.48 | **identical** (all six cells, both α) |

## H2 (exact; no MC error)
| | α/3 | α/4 | α/5 | α/6 | α/7 |
|---|---|---|---|---|---|
| m_min π = 0.8 | 26 | 27 | 28 | **30** | **31** |
| m_min π = 0.7 | 58 | 63 | 66 | **69** | **71** |
| m_min π = 0.6 | 232 | 250 | 262 | **276** | **284** |
| power m=30, π=.7 | .445 | .416 | .388 | .348 | .325 |
| power m=66, π=.7 | .855 | .827 | .807 | .781 | .765 |
| power m=100, π=.7 | .969 | .960 | .953 | .943 | .936 |
| power m=262, π=.6 | .850 | .821 | .802 | .776 | .761 |
| power m=30, π=.8 | .877 | .859 | .839 | .809 | .792 |
| size m=66, π=.5 | .0118 | .0087 | .0073 | .0058 | .0050 |
| smallest m where an all-forward sample rejects w.p. ≥ .5 | 6 | 7 | 7 | 8 | 8 |
"First" and "stable" m_min coincide everywhere (m ≤ 520 searched).

## H1 (B = 999, R = 100; ± = MC SE)
| | α/5 | α/6 | α/7 |
|---|---|---|---|
| n=1975 ρ=.02 | .35±.048 | .30±.046 | .30±.046 |
| n=1975 ρ=.03 | .73±.044 | .68±.047 | .64±.048 |
| n=1975 ρ=.04 | .95±.022 | .95±.022 | .94±.024 |
| n=200 ρ=.10 | .76±.043 | .69±.046 | .67±.047 |
| n=200 ρ=.125 | .93±.026 | .92±.027 | .91±.029 |
| MDE ρ, n=1975 | .033±.001 | .034±.001 | .035±.001 |
| MDE ρ, n=200 | .106±.005 | .112±.003 | .114±.003 |
Null (ρ = 0): rejection ≤ .02 at every level and n. Full grid (ρ, α/3, α/4) in the JSON.

## H4 (B = 999, R = 100)
| Setting (n, s) | MDE δ α/5 | α/6 | α/7 | power at δ: α/5 → α/6 → α/7 |
|---|---|---|---|---|
| 50, 0.1 | .239±.012 | .246±.013 | .247±.012 | δ=.20: .70 → .67 → .65 |
| 50, 1 | .209±.016 | .219±.011 | .229±.010 | δ=.20: .78 → .75 → .72 |
| 50, 5 | > .30 | > .30 | > .30 | δ=.30: .74 → .71 → .69 |
| 200, 0.1 | .116±.004 | .119±.004 | .119±.004 | δ=.09: .59 → .52 → .49 |
| 200, 1 | .108±.002 | .111±.002 | .111±.002 | δ=.09: .61 → .56 → .54 |
| 200, 5 | .153±.011 | .164±.007 | .167±.006 | δ=.15: .79 → .74 → .72 |
| 1000, 1 | .046±.003 | .048±.003 | .049±.002 | δ=.045: .79 → .76 → .74 |
Null (δ = 0): rejection ≤ .02 at α/5…α/7 in every setting.

## Compact cost table (α/5 → α/6 / α/7)
| Hyp. | Δ m_min or MDE | Δ power at fixed effect (paired, ± SE) |
|---|---|---|
| H2 π=.8/.7/.6 | m_min +2/+3/+14 (α/6); +3/+5/+22 (α/7) | at α/5's m_min: −.03 (α/6), −.04 to −.05 (α/7); exact |
| H1 n=1975 | MDE ρ +.001 / +.002 (≈ SE) | ρ=.03: −.05±.022 / −.09±.029 |
| H1 n=200 | MDE ρ +.006 / +.008 | ρ=.10: −.07±.026 / −.09±.029 |
| H4 (all settings) | MDE δ +.002–.011 / +.003–.020 | largest: −.07±.026 / −.10±.030 (n=200, s=.1, δ=.09) |
Across all 53 H1/H4 cells the paired loss is 0–.07 (α/6) and 0–.10 (α/7), concentrated where power is .3–.8.

## Findings
- **FACT (exact):** H2's m_min rises from 28/66/262 at α/5 to 30/69/276 at α/6 and 31/71/284 at α/7 (π = .8/.7/.6); the rejection floor moves from m = 7 to m = 8.
- **FACT (simulated):** for H1 and H4, moving α/5 → α/6/α/7 lowers power by at most about .07/.10 in any simulated cell (SE ≈ .03), and raises the interpolated minimum detectable effect by about 2–9 % of its α/5 value at α/7 (largest: H4 n = 50, s = 1, .209 → .229; H4 n = 200, s = 5, .153 → .167).
- **FACT:** calibration holds at α/6 and α/7 (all null cells ≤ .02; H2 size ≤ .0068 at α/6, ≤ .0059 at α/7).
- **INFERENCE:** the family-size cost is small relative to the dependence on n, date resolution and effect size; it matters mainly for samples near the α/5 threshold (e.g. H2 at m ≈ 66–71 for π = .7).

## Limitations
- α = 0.05 assumed; everything scales with it. Holm's later steps (α/(k−1), …) are not modelled: only the first-step (worst-case) level per hypothesis.
- Synthetic generators of SENSITIVITY-v1 (assumed mechanisms); n = 1000 H4 only at s = 1; H4 below 50 dated objects and the tie-dominated regime not simulated.
- R = 100 for H1/H4 (MC SE up to .05 per cell); MDEs are linear interpolations between grid points (approximate SE). Paired Δs are more precise than the per-level SEs suggest.
- B = 999 here vs 199 in SENSITIVITY-v1: α/5 power at B = 999 is somewhat higher (e.g. H1 n=200 ρ=.1: .76 vs .70), within ≈ 1.3 SE.
- H3, H5 (and any H5′/P3 test) not studied. Runtime 1,896 s (≈ 31.6 min, slightly over the 30-min budget).

## Reproduction
`python3 -B -I /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/s-research/family-size-cost-v1/family_size_cost_v1.py` (seed 20261012; `--quick` = smoke test, writes `FAMILY-SIZE-COST-v1.quick.json`).
- `family_size_cost_v1.py` sha256 `d33e5b726ba5090437de42c77c1a7b1600d4c58d51d1606dbffbd34ffa8643bb`
- `FAMILY-SIZE-COST-v1.json` sha256 `cab66137221b19d900ea0b65b3a41beef96493590e0f5d796d24f9e397e8ae0b`
- `prereg_v1.py` sha256 `eb6291abfe0653ea0a5dcaee8c0dcaf04ab6d47ecf40b3cb960dda103ac1a1f5` (unchanged, start and end)
