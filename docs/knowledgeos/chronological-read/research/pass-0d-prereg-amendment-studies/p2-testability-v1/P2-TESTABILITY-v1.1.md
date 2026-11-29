v1.1 — text-only repair of v1 (sha d2600c30…) after review REPAIR_REQUIRED; script and JSON unchanged

# P2: H2/H3 testability and verdict-rule options for the frozen `prereg_v1` instrument

**Status: EXPLORATORY · authority: generated · synthetic only · not a pre-registration amendment.** This document prepares evidence for a human decision. It decides nothing and amends nothing.

Review: `../p2-testability-v1-review/P2-TESTABILITY-v1-REVIEW.md` (REPAIR_REQUIRED, F1–F12). Every figure below is from the unchanged `P2-TESTABILITY-v1.json`.

| Item | Value |
|---|---|
| Instrument | `prereg_v1.py`, sha256 `eb6291ab…a1f5`, checked at start. Used **unchanged**: `t_h2`, `m0_h2`, `t_h3`, `m0_h3`, `perm_p`, `holm` |
| Study | `p2_testability_v1.py`, seed 20261011, B = 999 (the frozen default). **Requires Python ≥ 3.12** (`random.binomialvariate`); run with Python 3.13.2 |
| Assumption | α = 0.05. `prereg_v1.py` does not fix α; this value is taken from SENSITIVITY-v1 |
| Data | Fully synthetic. No corpus, object or S4/S5 datum was read |

## Change log (v1 → v1.1)
| F | Change |
|---|---|
| F1 | One VAC threshold only: P0(acyclic) ≥ 1 − α = 0.95. Recounted from the JSON: 1/30 *dag* cells qualify, (10, 20, er) at .957. The ≥ .05 case is renamed "not surprising under M0". "A DAG at S5 is VAC" is relabelled INFERENCE and limited |
| F2 | R3's untestable rate is reported (equal to R1's, .20 at λ=6). The R3 verdict must still read H2 as UNT/OPEN. "Opens nothing silently" is removed |
| F3 | The conditional-independence premise for R1/R2/R2b is stated, along with the fact that the simulations impose it. R3 needs only valid individual p-values |
| F4 | A descriptive reading (observed graph acyclic yes/no) is added, separate from the M0 test outcome |
| F5 | "Cannot reject at m = 5–6" and R2b's "impossible" are qualified by Holm level. At α, m = 5 can reject |
| F6 | R2's H2 power loss (.40 → 0) is stated to be built into the scenario (max m = 60 < m_min = 66) |
| F7 | X2 is relabelled "T-dependent, not demonstrated to inflate" |
| F8 | μ_deg is restricted to short-cycle detectability (P0(T*=0)). It is not a proxy for P0(acyclic) |
| F9 | The density cut-offs are harmonised. "E ≥ 10 not necessary" is dropped as untested |
| F10 | The 2-SE claim is corrected (one point at 2.6 reported SE). The cause of conservativeness is corrected to discreteness plus the +1 |
| F11 | The H2 reading now notes that the "acyclic" half of H2 is untested, and that REJ at π ≈ .6 allows ~40 % backward relations |
| F12 | The Python version requirement is recorded. Quick mode's m_min (80) differs from the full mode's (66) |

## Method (unchanged from v1)
**H2.** The frozen test is a Monte-Carlo test with K ~ Bin(B, q(T)), q(t) = P(Bin(m, ½) ≥ t); it rejects iff (1+K)/(B+1) ≤ a. Power was computed exactly, Σ_t P_π(T=t)·P(K ≤ k_a), for m = 1…400, validated against direct runs of the frozen functions (R = 1000 per point), with exact-binomial and UMP-randomized bounds.

**H3.** The frozen test was run on synthetic DAGs (E edges, V nodes; generators `er` uniform or `skew` Zipf-popular targets; mean total degree 2E/V ∈ {1, 2, 4}). Scenarios: *null* (DAG randomized with 100·E swaps), *dag*, *planted* (k = 1 or 3 planted 2- or 3-cycles, or one 4-cycle); R = 100 (E ≤ 50) or 50 (E ≥ 100). Diagnostics outside the frozen test: 199 extra null draws per graph give P0(T*=0) and P0(acyclic). Shortcuts (p = 1 when T = 0; stop once K > 49) give the same decisions and are equivalent in distribution, but not seed-identical to `run()`.

**Rules.** `P.holm` on five-hypothesis families: H1, H4, H5 as valid Monte-Carlo p-values (U⁴ under the alternative); H2 frozen-equivalent with m ~ Bin(2λ, ½); H3 resampled from 800 frozen null p-values (pools A: er E20/V10; B: er E50/V50), testability set by an independent coin. R = 20,000 per scenario; a stylized sparse-limit model (R = 400,000) tests X1.

## Part A: H2 (FACT, computed)

**Exact power of the frozen test.** The validation runs agree with the exact values to within 2 reported SE at every point but one: m=30, π=.5, α/3 (sim .004 vs exact .0093, 2.6 SE). The validation SE is ≤ 0.016.

| m | π=0.6 @α/5 | π=0.7 @α/5 | π=0.8 @α/5 | π=0.5 (size) @α/5 |
|---|---|---|---|---|
| 5 / 6 / 7 | 0 / .002 / .021 | 0 / .006 / .061 | 0 / .013 / .155 | 0 |
| 10 | .021 | .073 | .207 | .0046 |
| 30 | .080 | .388 | .839 | .0065 |
| 60 | .180 | .758 | .995 | — |
| 100 | .333 | .953 | 1.0 | .0077 |

**Minimum m for power ≥ 0.8** ("first" and "stable" coincide). The UMP column is a bound that no level-a test of π = ½ can beat.

| π | α/5 | α/4 | α/3 | α (H2 alone) | UMP bound at α |
|---|---|---|---|---|---|
| 0.6 | 262 | 250 | 232 | 163 | 153 |
| 0.7 | 66 | 63 | 58 | 42 | 37 |
| 0.8 | 28 | 27 | 26 | 18 | 16 |

**Where rejection becomes possible, by Holm level** (smallest m at which an all-forward sample rejects with probability ≥ 0.5): 7 at α/5 and α/4; 6 at α/3 and α/2; 5 at α. So at m = 5–6 rejection is impossible or near-impossible **at α/5 and α/4**. At level α (when H2 is the last remaining hypothesis in the Holm sequence), m = 5 can reject.

**Size.** At α/5 the size is 0.005–0.008, below 0.01. The cause is the discreteness of T together with the +1 in perm_p.

## Part B: H3 (FACT, computed)

**What the frozen statistic sees:** only 2- and 3-cycles (a 4- or 5-cycle gives T = 0); one self-loop gives T = 0, two give T = 1; p is upper-tailed, so T = 0 gives p = 1 exactly.

The test can only detect *more short cycles than degree-preserving chance*. That is evidence **against** H3 (DAG); it is never evidence for it.

**Power at α/5 to detect planted short cycles.** MC SE ≤ 0.071. P0(acyclic) is taken from the *dag* scenario.

| Cell (E, V, gen) | μ_deg | P0(acyclic) | 2-cyc k=1 | 2-cyc k=3 | 3-cyc k=1 | 3-cyc k=3 | 4-cyc k=1 |
|---|---|---|---|---|---|---|---|
| 200, 400, er | 0.07 | 0.93 | 0.02 | 1.00 | 0.02 | 1.00 | 0 |
| 100, 200, er | 0.07 | 0.93 | 0 | 1.00 | 0 | 1.00 | 0 |
| 200, 200, er | 0.32 | 0.67 | 0 | 0.84 | 0 | 0.56 | 0 |
| 100, 100, er | 0.33 | 0.67 | 0 | 0.50 | 0 | 0.38 | 0 |
| 100, 200, skew | 0.81 | 0.61 | 0 | 0.28 | 0.02 | 0.26 | 0 |
| 200, 100, er | 1.58 | 0.054 | 0 | 0.02 | 0 | 0 | 0 |
| 200, 200, skew | 4.44 | 0.093 | 0 | 0 | 0 | 0 | 0 |
| 200, 100, skew | 10.7 | 0.001 | 0 | 0 | 0 | 0 | 0 |
| E ≤ 50, all 18 cells (R = 100) | 0.07–2.7 | 0.09–0.96 | ≤ 0.02 | 0–0.96 | ≤ 0.02 | 0–0.99 | ≤ 0.01 |

For E ≤ 50, 2-cycle k=3 power is 0.96 / 0.86 / 0.41 in the sparsest `er` cells (E/V = 50/100, 20/40, 10/20). It is ≤ 0.04 at mean degree 4.

**Density cut-off (harmonised).** Power ≥ 0.8 for k = 3 occurred only in cells with μ_deg ≤ 0.32, and not in every such cell (10/20 er: 0.41). No cell with μ_deg > 0.32 reached 0.8.

**Calibration.** Null-scenario rejection at α was 0–0.06 (R = 50–100); in the pools P0(p ≤ α) was 0.009 (A) and 0.018 (B), so the test is conservative. Exact conditional validity of a chain that restarts at the observed graph is unproven.

**μ_deg = λ²/2 + λ³/3, λ = Σ d⁺d⁻/E,** is a degree-only index of *short-cycle* detectability only. exp(−μ_deg) tracks the simulated P0(T*=0) for `er` graphs (0.07 → 0.93 vs 0.93; 1.49 → 0.23 vs 0.24) but not dense `skew` ones (4.44 → 0.012 vs 0.14). It does **not** approximate P0(acyclic): at (200, 100, er), P0(T*=0) = .213 but P0(acyclic) = .054.

**Acyclicity under the null** (JSON *dag* cells): VAC, P0(acyclic) ≥ 0.95, holds in 1/30 cells, (10, 20, er) at .957. P0 < 0.05 (a DAG would be surprising under M0) holds in 2/30, both dense hub-skewed ((100, 50, skew) .022; (200, 100, skew) .001). In the remaining 27 (0.05 ≤ P0 < 0.95) an observed DAG is *not surprising under M0*, and not VAC either.

## Part C: verdict-rule options (FWER by simulation, SE ≤ 0.0015)

**Per-hypothesis test outcomes:** REJ (M0 rejected after Holm); NR-P (not rejected, power ≥ 0.8 at a **pre-registered** effect at the Holm level that applied); NR-U (not rejected, underpowered); UNT (untestable); VAC (claim trivially true under M0; for H3: T = 0 **and** P0(acyclic) ≥ 1 − α = 0.95, the only VAC threshold used).

**Hypothesis-level reading (INFERENCE; an option, not a decision).**

| Outcome | H2 reading | H3 reading (M0 test) |
|---|---|---|
| REJ | Forward share > ½ beyond M0. This does **not** test the "acyclic" half of H2. At π ≈ .6 about 40 % of relations still run backward. It stays exposed to the declared method constraint | Excess short cycles: evidence against H3 |
| NR-P | No forward bias of the pre-registered size | No excess short cycles of the pre-registered k. **Not** support for a DAG |
| NR-U, UNT, VAC | OPEN — insufficient evidence | OPEN — insufficient evidence |

**Descriptive H3 reading (FACT about the observed graph, separate from the test).** If the observed internal graph contains any cycle (any length, including 4+-cycles where T = 0), "the graph is a DAG" is descriptively **falsified**, whatever p is. If it is acyclic, H3 is descriptively **true** but not evidence beyond M0: report "not surprising under M0" (0.05 ≤ P0 < 0.95), and VAC only if P0(acyclic) ≥ 0.95.

Post-hoc power from the observed effect is not admissible for NR-P.

**Rules:**
- **R1: Holm over the tested hypotheses** (the frozen behaviour; guards m ≥ 5 and E ≥ 10). UNT → OPEN.
- **R2: a pre-registered threshold,** here m_min = 66 (π = 0.7, α/5); below it H2 is UNT before T is looked at. **R2b** uses the α/5 floor instead: m ≥ 7.
- **R3: a fixed family of five.** An untestable hypothesis enters Holm with p = 1, but its verdict is still **UNT/OPEN, not NR**.
- **Not candidates:** **X1** (counterexample) drops H3 from the family when T = 0 ("VAC"). **X2** tests H2 only if the forward share is > ½; it is *T-dependent, not demonstrated to inflate* (max simulated FWER .0461).

**Error-control argument (INFERENCE).** A permutation p-value is valid conditional on its own orbit (m for H2, the degree sequence for H3).

- **R1, R2 and R2b** have a random family. They control FWER ≤ α only under a further **premise**: each null p_i stays valid conditional on the *other* hypotheses' inclusion events. In other words, p_i must be independent of orbit_j given orbit_i under H0_i.
  The simulations impose this premise (independent coin, m, H1/H4/H5), so they cannot test it; it may fail in real data, where H2's m and H4's dated births both use `file_position`.
- **R3** fixes the family. Each hypothesis's p := 1 is decided only by its own orbit, so R3 needs only valid individual p-values. Holm then controls FWER under arbitrary dependence, so **R3 is robust if the premise fails; R1/R2/R2b are not.**
- **Selecting on T breaks validity (X1).** Caveat: the `m0_h3` chain restarts at the observed graph, so exact validity is unproven there.

| Scenario (pool A; B similar) | R1 | R2 | R2b | R3 | X1 | X2 |
|---|---|---|---|---|---|---|
| Global null, λ=6: FWER | .039 | .044 | .042 | .034 | .040 | .043 |
| H1, H4, H5 false, λ=15: power for H1 | .342 | .375 | .342 | .330 | .346 | .360 |
| H2 false (π=.7, m≈30): power for H2 | .401 | 0† | .401 | .386 | .405 | .401 |
| P(H2 untestable / OPEN by testability), λ=6 | .20 | 1.0 | .61 | **.20**‡ | .20 | .65 |

† Built in: in this scenario m ~ Bin(60, ½) never reaches m_min = 66, so the loss is a property of the scenario, not a measured magnitude.

‡ v1 printed 0, because R3's code does not count UNT. Its true untestable rate equals R1's, since the m ≥ 5 guard is the same.

**Stylized sparse limit, X1** (T ∈ {0, 1}, P0(T=1) = q). FWER X1 vs R1: q = .005: .0518 vs .0405; q = .01: **.0535** vs .0419 (SE .0004; exceeds α).

At the other q values X1 stayed ≤ .0498. Given H3 is kept, X1's false-rejection rate for H3 is 0.70–0.99, not ≤ α. This is the selective-reporting risk.

**Interpretation:**
- **R1** spends multiplicity on H2 at m = 5–6, which has no power at α/5 and α/4.
- **R2** gains about +0.03 power for the other hypotheses but discards valid H2 rejections below m_min. Its m_min depends on a pre-chosen π.
- **R2b** removes only slots where rejection is impossible at α/5. At level α, m = 5–6 could still reject, so R2b can discard a possible rejection there.
- **R3** is the most conservative (−0.01 to −0.04 power). It is the only rule robust to dependent inclusion. Its untestable rate is the same as R1's.

## Findings
1. **(FACT)** H2 needs m ≥ 28 / 66 / 262 for power 0.8 at α/5 (π = .8 / .7 / .6). With all α given to H2, it still needs ≥ 16 / 37 / 153 (UMP bound). At α/5 and α/4, the frozen guard admits m = 5–6, where rejection is impossible or near-impossible.
2. **(FACT)** As frozen, H3 cannot support H3: it is upper-tailed (T = 0 ⇒ p = 1) and blind to cycles of length ≥ 4. Power against k = 1 planted cycle is ≤ 0.02 at α/5 in every full-run cell; against k = 3 it reached 0.8 only at μ_deg ≤ 0.32 and is ≈ 0 at μ_deg ≳ 1.5 or under hub skew. Density, not edge count, governs power *(post-hoc)*: E ≥ 10 is not sufficient; whether it is necessary was not tested.
3. **(FACT)** VAC (P0(acyclic) ≥ 0.95) holds in 1/30 synthetic cells. In 27/30 an observed DAG is "not surprising under M0"; in 2/30 dense hub-skewed cells it would be surprising, but the frozen test cannot register that. **(INFERENCE)** At S5 an observed DAG is likely *not surprising under M0* rather than VAC, unless the internal graph is very sparse. This extrapolates from er/skew generators to an unknown graph.
4. **(INFERENCE, simulated)** Orbit-based testability kept FWER ≤ α in every scenario, under the imposed independence premise. A T-dependent rule (X1) exceeded α. *Normative consequence for the human to weigh:* a VAC label should not feed back into the Holm family.
5. **The rule choice is a value trade-off, and no rule is recommended.** The trade-off is between power, robustness to dependence (favours R3), and discarded evidence (R2). The computed results do not single one out.

## Falsifier (step 3)
**H2.** No pre-registered rule can make H2 informative at S5 if m < m_UMP(π, α) = 16 / 37 / 153 for π = .8 / .7 / .6. Below that, no level-α test reaches power 0.8, even with all α given to H2.

**H3, for a DAG.** No verdict rule can make the frozen H3 statistic informative *for* H3, because the test direction blocks it.

**H3, against a DAG.** It is informative only if the S5 internal graph is sparse: in this grid, power ≥ 0.8 needed μ_deg ≤ 0.32. In those cells P0(acyclic) = 0.67–0.94 (none reaches the VAC threshold 0.95), so an observed DAG would be "not surprising under M0".
m and short-cycle detectability (μ_deg, for `er`-like graphs) can be checked from orbit statistics before any statistic is computed; P0(acyclic) is not covered by μ_deg and requires null draws. Supporting "DAG" would need a changed statistic or tail: a pre-registration amendment and a human decision.

## Limitations
Assumed: the er/skew DAGs, the U⁴ alternative, the independent coin and Part C's independence premise. Planted cycles alter degrees. R = 50 at E ≥ 100; H3 pools hold only 800 values each; H1/H4/H5 are modelled as independent valid p-values. Post-hoc: π = 0.7 (R2), the pool cells, the q grid, the density observation. Quick mode is a smoke test only (its m_min is 80, not 66).

## Reproduction
`python3 -B -I p2_testability_v1.py` (Python ≥ 3.12; about 25 min on 12 cores) → `P2-TESTABILITY-v1.json`. `--quick` gives a smoke run.
- `p2_testability_v1.py` sha256 `5310140273d673551f4feca4d8a0de4f4692affcc3de4eab317a89eecb54b846` (unchanged)
- `P2-TESTABILITY-v1.json` sha256 `99d4ca2726ebb913b4d0f6a829805ac12c26e80f1453bbb78aede64ff475ec50` (unchanged)
- `P2-TESTABILITY-v1.md` sha256 `d2600c30107327dd82c521b19a150603608abca5986dc36b0e6a72b7ea186575` (superseded by this file, not modified)
