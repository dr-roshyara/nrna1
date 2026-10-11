# P2: H2/H3 testability and verdict-rule options for the frozen `prereg_v1` instrument

**Status: EXPLORATORY · authority: generated · synthetic only · not a pre-registration amendment.** This document prepares evidence for a human decision. It decides nothing and amends nothing. It is unreviewed.

| Item | Value |
|---|---|
| Instrument | `prereg_v1.py`, sha256 `eb6291ab…a1f5`, checked at start. Used **unchanged**: `t_h2`, `m0_h2`, `t_h3`, `m0_h3`, `perm_p`, `holm` |
| Study | `p2_testability_v1.py`, seed 20261011, B = 999 (the frozen default) |
| Assumption | α = 0.05. `prereg_v1.py` does not fix α; this value is taken from SENSITIVITY-v1 |
| Data | Fully synthetic. No corpus, object or S4/S5 datum was read |
| Compute | 25 min wall time on 12 cores |

## Method
- **H2.** The frozen test draws K = #{T* ≥ T}, with K ~ Bin(B, q(T)) and q(t) = P(Bin(m, ½) ≥ t). `m0_h2` gives exact Bernoulli(½) draws. It rejects iff (1+K)/(B+1) ≤ a. Its power is therefore computed **exactly**, as Σ_t P_π(T=t)·P(K ≤ k_a), for m = 1…400. This was validated against direct runs of the frozen functions (R = 1000 per point). Bounds: the exact binomial test and the UMP randomized test.
- **H3.** The frozen test runs on synthetic DAGs with E internal edges over V nodes. Generators: `er` (uniform) or `skew` (Zipf-popular targets); mean total degree 2E/V ∈ {1, 2, 4}. Scenarios:
  *null* (a DAG randomized by `m0_h3`, 100·E swaps), *dag*, and *planted* (k = 1 or 3 planted 2- or 3-cycles, or one 4-cycle). R = 100 (E ≤ 50) or 50 (E ≥ 100).
  - Vacuity diagnostics: 199 extra null draws per graph, giving P0(T* = 0) and P0(acyclic). These diagnostics are **not** part of the frozen test.
  - Shortcuts, both giving decisions identical to the frozen ones: when T = 0, p = 1 exactly; draws stop once K > 49.
- **Rules.** Holm (`P.holm`) is applied to five-hypothesis families:
  - H1, H4, H5: valid Monte-Carlo p-values (null: uniform; alternative: q = U⁴);
  - H2: frozen-equivalent, with m ~ Bin(2λ, ½);
  - H3: resampled from 800 frozen p-values on null graphs (pools A: er E20/V10; B: er E50/V50); H3 testability is set by a coin independent of T.
  - R = 20,000 per scenario. A stylized sparse-limit model with R = 400,000 tests rule X1.

## Part A: H2 (FACT, computed)

**Exact power of the frozen test** (Monte-Carlo SE of the validation runs ≤ 0.016; every validation point agrees with the exact value within 2 SE):

| m | π=0.6 @α/5 | π=0.7 @α/5 | π=0.8 @α/5 | π=0.5 (size) @α/5 |
|---|---|---|---|---|
| 5 / 6 / 7 | 0 / .002 / .021 | 0 / .006 / .061 | 0 / .013 / .155 | 0 |
| 10 | .021 | .073 | .207 | .0046 |
| 30 | .080 | .388 | .839 | .0065 |
| 60 | .180 | .758 | .995 | — |
| 100 | .333 | .953 | 1.0 | .0077 |

**Minimum m for power ≥ 0.8.** Power is monotone above the threshold in every cell, so "first" and "stable" coincide. The UMP column is a bound no level-a test can beat.

| π | α/5 | α/4 | α/3 | α (H2 alone) | UMP bound at α |
|---|---|---|---|---|---|
| 0.6 | 262 | 250 | 232 | 163 | 153 |
| 0.7 | 66 | 63 | 58 | 42 | 37 |
| 0.8 | 28 | 27 | 26 | 18 | 16 |

- **The guard does not ensure the test can reject.** The frozen guard (m ≥ 5) makes H2 "testable" at m = 5 and 6, but rejection is **impossible or near-impossible** there. The smallest m at which an all-forward sample rejects with probability ≥ 0.5 is:
  - 7 at α/5 and α/4;
  - 6 at α/3;
  - 5 at α.
- **The test is conservative.** Size at α/5 is 0.005–0.008, below 0.01, because of discreteness and Monte-Carlo error.

## Part B: H3 (FACT, computed)

**What the frozen statistic sees:**
- T counts only 2-cycles and 3-cycles. A 4-cycle or 5-cycle gives T = 0.
- Self-loops interact with integer division: one self-loop gives T = 0; two give T = 1.
- p is **upper-tailed**, so T = 0 gives p = 1 exactly.

The test can therefore only detect *more short cycles than degree-preserving chance*. That is evidence **against** H3 (DAG). It can never return evidence *for* a DAG.

**Power to detect planted short cycles at α/5.** Monte-Carlo SE ≤ 0.071. Columns: k = 1 or 3 planted 2-cycles / 3-cycles.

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

For E ≤ 50, 2-cycle k = 3 power is high only in the sparsest `er` cells (E/V = 50/100: 0.96; 20/40: 0.86; 10/20: 0.41). It is ≤ 0.04 at mean degree 4.

- **Calibration.** Null-scenario rejection at α was 0–0.06 (R = 50–100). In the 800-draw pools, P0(p ≤ α) was 0.009 (A) and 0.018 (B), so the test is conservative.
- **The degree-only index works for uniform graphs, not hub-dominated dense ones.** μ_deg = λ²/2 + λ³/3, with λ = Σ d⁺d⁻/E. exp(−μ_deg) matches the simulated P0(T* = 0) for `er` graphs (for example 0.07 → 0.93 vs 0.93, and 1.49 → 0.23 vs 0.24). It overstates cycle-freeness risk for dense `skew` graphs (4.44 → 0.012 vs 0.14).

## Part C: verdict-rule options (formal properties; FWER by simulation, SE ≤ 0.0015)

**Per-hypothesis outcomes:** REJ (M0 rejected after Holm); NR-P (not rejected, power ≥ 0.8 at a **pre-registered** effect at the Holm level that applied); NR-U (not rejected, underpowered); UNT (untestable); VAC (claim trivially true under M0; for H3: T = 0 and P0(acyclic) ≥ 1 − α).

**Hypothesis-level reading common to every rule.** This mapping is my INFERENCE; it is offered as an option, not decided.

| Outcome | H2 reading | H3 reading |
|---|---|---|
| REJ | Forward-in-time structure beyond M0. It stays exposed to the declared method constraint, so it does not establish structure in the source | Excess short cycles: evidence against H3 |
| NR-P | No forward bias of the pre-registered size | No excess short cycles of the pre-registered k. **Not** support for a DAG |
| NR-U, UNT, VAC | OPEN — insufficient evidence | OPEN — insufficient evidence |

Post-hoc power computed from the observed effect is not admissible for NR-P.

**The rules:**
- **R1: Holm over tested hypotheses** (the frozen behaviour, guards m ≥ 5 and E ≥ 10); UNT → OPEN.
- **R2: pre-registered testability threshold.** Fix m_min from Part A before S5; here m_min = 66 (π = 0.7, α/5). Below it, H2 is UNT before T is looked at.
  - **R2b** uses the floor instead: m ≥ 7, where rejection first becomes possible.
- **R3: fixed family of five;** an untestable hypothesis enters with p = 1.
- **X1 and X2 are counterexamples, not candidates.** X1 drops H3 from the family when T = 0 ("VAC"). X2 tests H2 only if the forward share is > ½.

**Error-control argument (INFERENCE, supported by the simulations).** A permutation p-value is valid conditional on its orbit: the m relations for H2, the degree sequence for H3. If testability is a function of the orbit only (m, E, degrees, μ_deg), every included null p-value stays valid conditional on selection. Holm over the selected set then has FWER ≤ α conditionally, and therefore unconditionally. R1, R2, R2b and R3 have this property.

Rules that select on T do not. The p-value of a hypothesis kept *because* of T is not valid conditional on being kept.

Two caveats limit this argument. First, `m0_h3` restarts its chain at the observed graph each time; it is not a Besag–Clifford construction. Exact conditional validity is therefore not proven; the simulated calibration above is conservative. Second, an orbit-only rule using simulated μ_deg would depend on chain draws, so the closed form should be used.

| Scenario (pool A; B is similar) | R1 | R2 | R2b | R3 | X1 | X2 |
|---|---|---|---|---|---|---|
| Global null, λ=6: FWER | .039 | .044 | .042 | .034 | .040 | .043 |
| H1, H4, H5 false, λ=15: power for H1 | .342 | .375 | .342 | .330 | .346 | .360 |
| H2 false (π=.7, m≈30): power for H2 | .401 | **0** (UNT) | .401 | .386 | .405 | .401 |
| Probability H2 is OPEN by rule, λ=6 | .20 | 1.0 | .61 | 0 | .20 | .65 |

**Stylized sparse limit for X1** (T ∈ {0, 1}, P0(T=1) = q; H2 untestable). FWER X1 vs R1:
- q = .005: .0518 vs .0405;
- q = .01: **.0535** vs .0419 (SE .0004, so it exceeds α).

Given that H3 was kept in the family, X1 rejects H3 with probability 0.99 (q = .005) and 0.70 (q = .01) under H0. This is the selective-reporting risk: conditional on H3 being reported as "tested", its false-rejection rate is 0.70–0.99, not ≤ α.

Interpretation of each rule:
- **R1** wastes multiplicity on H2 at m = 5–6, where it has no power.
- **R2** buys about +0.03 power for the others, but discards valid rejections below m_min (H2 power falls from 0.40 to 0). Its m_min also depends on a pre-chosen design effect π.
- **R2b** removes only the slots where rejection is impossible.
- **R3** is the most conservative; it loses about 0.01–0.04 power and opens nothing silently.

## Findings
1. **(FACT)** At Holm level α/5, H2 needs m ≥ 28 / 66 / 262 dated relations for power 0.8 at π = 0.8 / 0.7 / 0.6. With all α given to H2, the requirement is still ≥ 16 / 37 / 153: no rule can go below the UMP bound. At m = 5–6, the frozen guard admits a test that cannot reject.
2. **(FACT)** H3 as frozen cannot support H3: it is upper-tailed, so T = 0 gives p = 1. It is blind to cycles of length ≥ 4.
   - Power against k = 1 planted short cycle is ≤ 0.02 at α/5 in every full-run cell.
   - Against k = 3 it is high only in sparse uniform graphs (μ_deg ≲ 0.15). It falls to about 0 at μ_deg ≳ 1.5 or under hub skew.
   - **No edge-count threshold alone makes H3 meaningful.** The governing quantity is density (μ_deg); E ≥ 10 is neither necessary nor sufficient. *(Post-hoc observation from this grid.)*
3. **(FACT)** "Acyclic" is close to the null's default: P0(acyclic) ≥ 0.05 in all cells except two dense hub-skewed ones. A DAG at S5 is therefore VAC unless the internal graph is dense, and even then the frozen test cannot register it.
4. **(INFERENCE, simulated)** Orbit-based testability (R1, R2, R2b, R3) kept FWER ≤ α in every scenario. Testability or "vacuous" decisions that use T (X1) can exceed α. **A VAC label must never feed back into the Holm family.**
5. Which of R1, R2, R2b, R3 to choose is a value trade-off (power vs. silent OPEN vs. discarded evidence). **No rule is recommended:** the computed results do not single one out.

## Falsifier (step 3)
No pre-registered rule can make H2 informative at S5 if the S5 count of dated, non-tied contradiction relations satisfies m < m_UMP(π, α) — 16 / 37 / 153 for π = 0.8 / 0.7 / 0.6. Below that, no level-α test (Neyman–Pearson) reaches power 0.8, even with all α given to H2.

The frozen H3 statistic cannot be made informative **for** H3 by any verdict rule: the test direction blocks it. It can be informative *against* H3 only if the S5 internal graph is sparse enough that μ_deg ≲ 0.3 (Part B). In those graphs the null is acyclic with P0 ≥ 0.67, so an observed DAG would also be VAC.

Either outcome is checkable from orbit statistics alone (m, E, degrees) before any statistic is computed. Making H3 informative for "DAG" would require a changed statistic or tail, which is a pre-registration amendment and a human decision.

## Limitations
- **Assumptions and resolution.** The er/skew DAGs, the U⁴ alternative and the ancillary coin are assumptions. Planted cycles also add edges and change degrees. R = 50 at E ≥ 100 (SE ≤ 0.071). The H3 pools hold only 800 values each, and the rule FWERs inherit that resolution.
- **H1, H4 and H5 are modelled as independent valid p-values,** not as their frozen tests.
- **Post-hoc choices.** π = 0.7 for R2's m_min, the two pool cells, and the q grid were chosen by me. The H3 density observation (Finding 2) is post-hoc.

## Reproduction
`python3 -B -I p2_testability_v1.py` (about 25 min on 12 cores) → `P2-TESTABILITY-v1.json`. The `--quick` flag gives a smoke run.
- `p2_testability_v1.py` sha256 `5310140273d673551f4feca4d8a0de4f4692affcc3de4eab317a89eecb54b846`
- `P2-TESTABILITY-v1.json` sha256 `99d4ca2726ebb913b4d0f6a829805ac12c26e80f1453bbb78aede64ff475ec50`
