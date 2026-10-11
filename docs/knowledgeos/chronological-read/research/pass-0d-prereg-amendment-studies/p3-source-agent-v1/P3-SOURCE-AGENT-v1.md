# P3: separating source structure from agent habit for H1 (Track B)

**Status: EXPLORATORY · authority: generated · synthetic only · not a pre-registration amendment.** This is unreviewed. It decides nothing and changes no hypothesis, estimand, α or frozen parameter. `prereg_v1.py` (sha `eb6291ab…`, checked at start) is imported unchanged. No corpus byte, reconstruction object or S4/S5 datum was read. Every parameter is an assumption.

## 1. Models
For each object there are tail positions j = 0..L−1 after FIRST. There are 6 classes with marginal PI = (0.47, 0.15, 0.12, 0.10, 0.08, 0.08), the same as `sensitivity_v1.H1_P`. L is uniform on 2..6 ("std", as in sensitivity_v1) or 6..10 ("long").
- **(S) Source:** z₀ ~ PI. For j ≥ 1, z_j = z_{j−1} with probability ρ_S, otherwise a fresh draw from PI.
- **(A) Agent, per independent run:** y₀ = z₀ with probability 1−m, otherwise a draw from PI. For j ≥ 1, y_j = y_{j−1} with probability ρ_A (the repetition habit); otherwise y_j = z_j with probability 1−m, else a draw from PI (misclassification).
- Every y_j has marginal PI. **FACT (algebra):** with m = 0, the cases (ρ_S = r, ρ_A = 0) and (ρ_S = 0, ρ_A = r) give the *same* single-run law. One run cannot separate the two in principle.
- **Artefacts outside the model (misspecification cells):**
  - `hetero`: ρ_A varies per run, Beta with mean ρ_A and concentration 2.
  - `first_bias`: the agent reports EXTENDS at j = 0 with probability 0.5.
  - `kappa`: the two replicate runs share their random choices at each position with probability κ (correlated habits).
  - `ctrl_shift`: in the control arm, 30 % of true classes are redrawn from a revision-heavy marginal.
  - `ctrl_rho_A_mult`: the agent's ρ_A is ×0.5 or ×1.5 in the control arm.

## 2. Tests (H0: ρ_S = 0, with ρ_A and m free)
- **F, frozen H1.** `P.t_h1`, `P.m0_h1` and `P.perm_p` on the main reconstruction, with B = 99. This is not a P3 test. It shows what H1 alone licenses.
- **R, replicate design.** A fraction f of objects gets a second, independent agent run. The statistic is the likelihood ratio of the (S)+(A) hidden-Markov model, computed exactly by the forward algorithm over z, comparing ρ_S = 0 with ρ_S ≥ 0. Singles and pairs enter jointly. PI is a plug-in (the empirical tail marginal). p comes from the boundary chi-bar-square ½χ²₀ + ½χ²₁, and its size is checked by simulation below. Setting **f = 0** gives design (iii): the same likelihood-ratio test on single runs, at zero extra cost.
- **C, agent-only control.** A fraction f of objects is re-reconstructed with the source order destroyed (the tail of z permuted). Per object, e = `t_h1([seq])` − Σc_k(c_k−1)/L, which is the frozen statistic minus its exact mean under the frozen M0. Then D_o = e(main) − e(control), and the test is a one-sided sign-flip test on ΣD_o with B = 999. It is exact under H0 *if* the agent kernel and the class marginal are the same in both arms. A secondary variant uses the raw t_h1 difference.

Grid: ρ_S ∈ {0, .05, .1, .2}, ρ_A ∈ {0, .1, .2}, m ∈ {0, .15, .3}, n ∈ {200, 1975} objects with ≥ 3-point timelines, f ∈ {0, .05, .1, .2, .5}, plus 3 long-timeline cells and 10 misspecification cells (n = 1975, m = .15). R = 50 replicates at n = 1975 and 80 at n = 200. The f levels are nested subsets within each replicate. MC SE ≤ 0.071 (R = 50) or ≤ 0.056 (R = 80).

## 3. Results (FACT; rejection rates, α = 0.05 unless marked; full table with SEs in JSON `cells`)

**3a. Frozen H1 (n = 1975)**

| Cell | Result |
|---|---|
| ρ_S = 0, ρ_A ∈ {.1, .2}, any m: the pure agent artefact | **1.00** at α = .05 and at α/5, in all 6 cells |
| ρ_S = 0, ρ_A = 0 (size), m = 0 / .15 / .3 | 0.00 / 0.10 / 0.04 (SE ≈ .03–.04) |
| ρ_S = .05, ρ_A = 0, m = 0, α/5 | 1.00. Sensitivity study: 0.99 |
| ρ_S = .05, ρ_A = 0, m = .3, α/5 | 0.40 ± .07 (attenuation by misclassification) |

At n = 200, ρ_S = 0, ρ_A = .1, H1 also rejects: 0.88–0.90 at α = .05 and 0.54–0.60 at α/5.

**3b. Size of the P3 tests (core null cells, ρ_S = 0; max over ρ_A × m)**

| Test | n = 1975, α = .05 | n = 1975, α = .01 | n = 200, α = .05 | n = 200, α = .01 |
|---|---|---|---|---|
| R, f = 0 (single runs, iii) | **0.16** (mean .076) | 0.04 | 0.09 | 0.03 |
| R, f ≥ .05 | ≤ 0.10 (mean .036–.047) | ≤ 0.04 | ≤ 0.10 | ≤ **0.075** (at ρ_A = m = 0) |
| C, excess, f ≥ .05 | ≤ 0.08 (mean .024–.053) | ≤ 0.02 | ≤ 0.09 | ≤ 0.025 |

**3c. Power, n = 1975, α = .05. Each cell lists R / C at f = .05 / .1 / .2 / .5**

| ρ_S | ρ_A | m = 0 | m = .15 | m = .3 |
|---|---|---|---|---|
| .05 | 0 | R 1.0/1.0/1.0/1.0 · C .18/.30/.30/.72 | R .72/.96/1.0/1.0 · C .14/.22/.28/.54 | R .38/.62/.78/.96 · C .14/.12/.22/.28 |
| .05 | .2 | R .78/.92/1.0/1.0 · C .14/.18/.36/.52 | R .40/.56/.84/1.0 · C .20/.18/.24/.36 | R .16/.22/.32/.78 · C .10/.06/.08/.16 |
| .10 | .2 | R .98/1.0/1.0/1.0 · C .24/.44/.52/.94 | R .84/.94/1.0/1.0 · C .22/.32/.52/.70 | R .64/.78/1.0/1.0 · C .16/.16/.20/.36 |
| .20 | .2 | R 1.0 at every f · C .60/.82/.98/1.0 | R 1.0 · C .38/.70/.84/.98 | R .84/.96/1.0/1.0 · C .26/.30/.54/.84 |

**Minimum grid f with power ≥ 0.8 at n = 1975** (from point estimates, SE ≈ .06; grid resolution only):

| Setting | Design R | Design C |
|---|---|---|
| ρ_S = .05, α = .05 | 0.05–0.2 for m ≤ .15; 0.5 or > 0.5 at m = .3 | > 0.5 in every cell |
| ρ_S = .05, α = .01 | 0.05–0.5; > 0.5 at (ρ_A, m) = (.1, .3) and (.2, .3) | > 0.5 |
| ρ_S = .10, α = .05 | 0.05–0.2 | 0.2 to > 0.5 |
| ρ_S = .20, α = .05 | 0.05 | 0.05–0.5 |

At n = 200, R reaches 0.8 at ρ_S = .05 only for (ρ_A = 0, m = 0, f = .1). C never reaches 0.8 at ρ_S ≤ .1.

**Long timelines** (ρ_A = .2, m = .15). R at f = .05: 0.78 (ρ_S = .05) and 0.98 (ρ_S = .1). The std-length values are 0.40 and 0.84. Null size 0.04–0.10.

**3d. Misspecification (n = 1975, rejection under the stated truth, α = .05; f = .05 / .1 / .2 / .5)**

| Artefact (truth) | R | C, excess | C, raw t_h1 |
|---|---|---|---|
| hetero ρ_A, ρ_S = 0 | .00 at all f. **f = 0: .60** | .02–.08 | .02–.10 |
| hetero ρ_A, ρ_S = .1 (power) | .06/.02/.36/1.0 (power lost) | .24/.24/.42/.68 | — |
| first_bias, ρ_S = 0 | **.24/.24/.24/.28** (.08–.12 at α = .01) | .02–.06 | .02–.04 |
| κ = 0.5, ρ_S = 0 | **.94/1.0/1.0/1.0** (ρ̂_S = .11) | .06–.10 | .04–.14 |
| κ = 1.0, ρ_S = 0 | **1.0** at all f (ρ̂_S = .20, ρ̂_A = 0) | .02–.14 | .00–.04 |
| ctrl_shift, ρ_S = 0 | n/a (.02–.08) | .00–.06 | **.30/.60/.98 at f = .1/.2/.5** |
| control ρ_A ×0.5, ρ_S = 0 | n/a | **.22/.52/.80/1.0** | .60–1.0 |
| control ρ_A ×1.5, ρ_S = 0 | n/a | .00 (conservative) | .00 |

## 4. Cost (arithmetic; assumes one object = one label and S5 packing of about 5.01 labels per batch)
Each design adds f·n object reconstructions:

| f | Extra labels | Extra batches |
|---|---|---|
| .05 | ≈ 99 | ≈ 20 |
| .1 | ≈ 198 | ≈ 39 |
| .2 | ≈ 395 | ≈ 79 |
| .5 | ≈ 988 | ≈ 197 |

Running both designs costs 2f. The control also needs order-shuffled source packets, whose preparation cost was not modelled.

## 5. Decision-rule options (for the human; none is recommended beyond what §3 supports)
- **D0, H1 only.** A significant frozen H1 is reported as "**serial dependence present in the reconstructed sequences; source/agent unresolved**". FACT 3a: H1 rejects with probability 1 under a pure agent artefact, so H1 alone licenses no source claim.
- **D1, replicate design.** "Source-attributable" only if R rejects ρ_S = 0 (fixed f and α, pre-registered). Otherwise D0 wording.
  - Licenses a source claim *conditional on* (a) independent agent runs and (b) the (S)+(A) model. 3d shows the claim fails under correlated runs (κ) and under a position bias, where size reaches 0.24.
  - Needs, pre-registered: how run independence is achieved (separate sessions, prompt or seed variation); a parametric-bootstrap p in place of chi-bar (size here reached 0.10 at α = .05); and a misspecification check.
- **D2, control design.** "Source-attributable" only if C rejects. Otherwise D0 wording.
  - Model-free, and robust to the replicate correlation κ.
  - Licenses a claim *conditional on* the agent behaving the same on shuffled material. 3d shows a false positive of up to 1.0 when the agent repeats less on incoherent input.
  - Low power: it needs f ≥ .5 for ρ_S ≤ .1 in most cells.
- **D3, both.** "Source-attributable" only if R **and** C reject. The two designs fail under *different* artefacts: R fails under κ and first_bias, C under a control-arm habit shift. A joint rejection is therefore more robust than either alone, at cost 2f and at C's power. (INFERENCE from 3d; the joint rejection rate was not computed separately.)
- **Under any option:** a non-rejection reads "unresolved", never "agent artefact". The tests reject ρ_S = 0. They do not establish ρ_S = 0.

## 6. Falsifier
No feasible design separates source from agent at S5 scale if any of these holds:
- (i) Real replicate runs are strongly correlated in their habits (κ near 1, for example deterministic decoding with an identical prompt). Then R attributes agent habit to the source (3d), and the replicates cannot themselves detect this, because κ and ρ_S are confounded in pairs.
- (ii) Agents demonstrably change their repetition habit on order-shuffled input. Then C is invalid.
- (iii) Both (i) and (ii) hold, or the plausible ρ_S is ≤ .05 with m ≥ .3, where R needs f ≥ .5 and C needs f > .5 (§3c).

Under (iii), no grid design reaches 0.8 power at f ≤ 0.5. Conditions (i) and (ii) are properties of real agents, measurable only with real runs, and are untested here.

## 7. Findings
1. **FACT.** The frozen H1 behaves in this model as the sensitivity study reported: calibrated at ρ_S = ρ_A = 0, and power 1.0 at ρ_S = .05 (α/5, m = 0). **New:** it also rejects with power 1.0 under a pure agent habit (ρ_A ≥ .1), and misclassification attenuates it (0.40 at m = .3).
2. **FACT.** The single-run test (iii, f = 0) has inflated size (0.16 under the in-model null; 0.60 under heterogeneous agent runs). By the algebra in §1 it is unidentified at m = 0. It is not usable.
3. **FACT.** Within the model, the replicate test is near nominal (≤ .10 at α = .05) and powerful: f = .05–.2 suffices for ρ_S ≥ .05 when m ≤ .15. Its validity depends on run independence and on the model (3d).
4. **FACT.** The control test is calibrated in-model and is robust to κ and, using the excess statistic, to a control marginal shift; the raw t_h1 difference is not robust to that shift. To reach the same power, the control test needs about 2× to more than 10× the f of R (from the §3c grid).
5. **INFERENCE.** Neither design is valid against all the artefacts simulated. The choice between D1, D2 and D3 hinges on two empirical properties of the real agents (run correlation, and behaviour on shuffled input) that this study cannot supply.

## 8. Limitations
- **Synthetic agent habits may not resemble real agents.** "Repeat the previous label" plus uniform misclassification from PI is one mechanism. Real agents may show class-specific confusions, context-length effects, or habits that depend on the source.
- PI, the timeline lengths, and n = objects with ≥ 3-point timelines are assumptions; the testable n at S5 is unknown.
- R = 50/80 gives SEs up to .07. The minimum-f entries are point estimates on a 4-level grid.
- The frozen H1 used B = 99 instead of 999, so its α = .01 power is biased low.
- Chi-bar is asymptotic, and nuisance parameters at the boundary (ρ_A = m = 0) inflate size (0.075 at α = .01, n = 200). A parametric bootstrap was not run (budget).
- **Post-hoc choices (all flagged):** the HMM likelihood-ratio statistic; the misclassification-to-PI channel; m ≥ 1e-4 in the fit bound; the excess statistic for C (chosen after reasoning about control marginal shift, before seeing results); the misspecification set; R and B reduced for budget after timing the quick run; one-sided tests; the definition of κ.

## 9. Reproduction and integrity
`python3 -B -I p3_source_agent_v1.py` (full) or `… --quick` (writes `P3-SOURCE-AGENT-v1.quick.json`). Seed 20261011, one seed per cell.

**Run time.** The full run's `wall_secs` is 24,531 (≈ 6.8 h). Timings from the quick run had projected ≈ 17 min. The cause is unknown (host contention or suspend), so the 45-min budget was exceeded.

- `p3_source_agent_v1.py` sha256: 1009d93eba6b21589eb8cd972dfdedf6958b5ffe9a6c295b04119cf338dc207c
- `P3-SOURCE-AGENT-v1.json` sha256: bf414cc67f0ab380009d7f4a852a4e193586d09d903b2351cebd5f170e458a73
- `prereg_v1.py` sha256: eb6291abfe0653ea0a5dcaee8c0dcaf04ab6d47ecf40b3cb960dda103ac1a1f5 (asserted by the script)
