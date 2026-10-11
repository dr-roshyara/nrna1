# H5 design study v1.1: exact vs approximate implication statistics at S5 scale (P1)

v1.1 — text-only repair of v1 (sha eacd3802…) after review REPAIR_REQUIRED; script and JSON unchanged

**Status: EXPLORATORY · authority: generated · synthetic only · not a pre-registration amendment.** It was reviewed once (`../h5-design-v1-review/H5-DESIGN-v1-REVIEW.md`, REPAIR_REQUIRED, F-1 to F-10); this file is the text repair. It changes no hypothesis, estimand, α or frozen parameter. Choosing an option is a human decision, valid only **before** any S5 data exist.

## Change log (v1 → v1.1)
| Finding | Change |
|---|---|
| F-1 | Removed "closure" and "approximate closure" as readings of any option. Added what a rejection licenses under each option (review Q1). Stated that the frozen H5 also tests only excess single-premise exact implications. |
| F-2 | Made "fix what H5 claims" the first decision item, before choosing a statistic. |
| F-3 | Downgraded specificity to "untested against association reaching H ≥ h₀". Credited Model 0 (the Rasch argument) only for row-sum association. Marked multi-dimension latent dependence and reconstruction artefacts as untested. |
| F-4 | Replaced the H2 sentence with the reviewer's Monte-Carlo figures. Corrected "every step tightens" (the last step stays at 0.05). Qualified "family stays 5" as the worst case. |
| F-5 | Labelled h₀, e₀ and s₀ as descriptive and post-hoc. Added the admitted violation rate (1−h₀)(1−p_b). Left h₀ to the human as a construct choice. |
| F-6 | Proposed pre-registering an effect size (number and list of qualifying pairs, BH) and an artefact check. |
| F-7 | Documented the tie-break defect in the JSON as known; named the correct value. Not re-run. |
| F-8 | Restricted (a)'s detection claim for exact implications to BASE and CEIL; RARE is weaker. |
| F-9 | Corrected: 48 candidate variants plus `exact_s3`; maximum s₀ effect 0.05; h0.7 BASE at ε = 0 is 0.97; "equal power" now reads "within 0.11". |

## Method (unchanged from v1)
- **Instrument:** `prereg_v1.py`, imported unchanged via importlib (sha256 `eb6291ab…a1f5`). The exact statistic was checked against `prereg_v1.implications` on every observed matrix and on one null draw per replicate: **0 mismatches**.
- **Model 0:** the curveball kernel of `prereg_v1.m0_h5` (same pair choice, same uniform k-subset split, 5n steps from the observed matrix), vectorised over B chains.
  - It is the same kernel in law, not draw-identical. The study's own KS check is informative for one statistic only (`conf_naive_e0.05_s3`: D = 0.036, p = 0.92). The reviewer's co-occurrence check (n = 200, 3000 draws each, max |z| = 2.31 over 45 means) supports equality in law.
- **Data:** synthetic, D = 10 binary dimensions, n = 1975 (plus 500 and 5000 for the n-trend). A planted a⇒b is violated in a fraction ε of rows. **Near-ceiling** = prevalence ≥ 0.9 (the ledger's "floor" dimension); **near-floor** = prevalence ≤ 0.05.
  - **Profiles:** BASE = the sensitivity profile (one 0.95 dimension; p_a = 0.35 / 0.25 / 0.20 / 0.15); RARE = near-floor antecedents (0.05 / 0.03 / 0.02); CEIL = plants into near-ceiling consequents (0.95, 0.90).
  - **Nulls (Model 0 true):** independence in each profile; BASE with Rasch row heterogeneity (σ = 1). **LATENT:** a 2-class mixture, δ = 0.05 / 0.15 (Model 0 false).
- **Statistics** (n_a = support, v = n_a − n_ab = violations, E = n_a(n − n_b)/n = violations expected from the margins):
  - **(a) `exact_s3`:** frozen; counts pairs with v = 0 and n_a ≥ 3.
  - **(b-i) `conf_excl(ε₀, s₀)`:** counts pairs with v ≤ ε₀·n_a and n_a ≥ s₀, excluding consequents with p_b ≥ 1 − 2ε₀. `conf_naive` is the same without the exclusion.
  - **(b-ii) `loev(h₀, s₀, e₀)`:** counts pairs with Loevinger H = 1 − v/E ≥ h₀, n_a ≥ s₀ and E ≥ e₀. H is margin-normalised association: 1 when a pair has no violations, 0 at independence.
  - **`minp(exact, X)`:** joint permutation min-p, one test.
  - **Grid:** ε₀ ∈ {1, 2, 5, 10 %}, s₀ ∈ {3, 10, 30}, h₀ ∈ {0.5, 0.7, 0.8, 0.9}, e₀ ∈ {0, 5, 10}. All eligibility rules depend only on column sums, which the curveball preserves, so each test remains a permutation test.
- **Monte-Carlo settings:**
  - **Size:** R = 500 (Rasch 300), B = 999. **Power:** R = 100, B = 499. Where the null T\* is non-degenerate, power at α/6 is biased slightly low.
  - **SE** = √(p(1−p)/R); at 0 or 1 the rule-of-three bound 3/R (0.006 for size, 0.03 for power). **α levels:** 0.05, α/5 = 0.01, α/6 = 0.00833.
- **Pre-stated** (script docstring): an eligibility rule, a selection score, and falsifiers F1–F3. **Post-hoc after the quick run:** the e₀ guard and F3's "score > 0" clause.

## Results (FACT; power at α/6 unless stated; n = 1975)
**Size under Model 0.** Max rejection over the 4 nulls:

| Statistic | α = 0.05 / α/6 | Null mean T\* |
|---|---|---|
| `exact_s3` | 0.006 / 0.002 | 0 (BASE), 0.20 (RARE) |
| `conf_excl_e0.05_s10` | 0.000 / 0.000 | 0 |
| `loev_h0.7_s10_e10` | 0.003 / 0.000 | ≤ 0.074 |
| `loev_h0.8_s10_e10` | 0.013 / 0.007 | ≤ 0.006 |
| `loev_h0.5_s10_e10` | 0.024 / 0.003 | up to 1.83 (Rasch) |
| `conf_naive_e0.05_s3` | 0.020 / 0.002 | about 4.6 |

- All 48 candidate variants (plus `exact_s3`) are eligible.
- Size is **degenerate (conservative)** wherever T\* ≈ 0. The only non-degenerate size evidence is the reviewer's Rasch σ = 3 probe: observed T = 14.4, rejection 0.03 at 0.05. It supports calibration.

**Power, k = 1** (SE ≤ 0.05; 1.00 or 0.00 means ±0.03):

| Profile, ε | exact | conf_excl ε₀=.05 | conf_excl ε₀=.01 | loev h.7 e10 | loev h.8 e10 | loev h.9 e10 | loev h.8 e0 |
|---|---|---|---|---|---|---|---|
| BASE 0 | 1.00 | 1.00 | 0.99 | 0.97 | 1.00 | 1.00 | 1.00 |
| BASE 0.5 % | 0.02 | 1.00 | 0.94 | 0.99 | 1.00 | 1.00 | 1.00 |
| BASE 1 % | 0.00 | 1.00 | 0.49 | 0.99 | 1.00 | 1.00 | 1.00 |
| BASE 2 % | 0.00 | 1.00 | 0.02 | 0.99 | 0.99 | 0.99 | 0.99 |
| BASE 5 % | 0.00 | 0.48 | 0.00 | 1.00 | 0.97 | 0.01 | 0.97 |
| RARE 0 | 0.09 | 1.00 | 0.08 | 1.00 | 1.00 | 1.00 | 0.09 |
| RARE 0.5 % | 0.03 | 1.00 | 0.03 | 1.00 | 1.00 | 1.00 | 0.06 |
| RARE 2 % | 0.02 | 0.99 | 0.01 | 1.00 | 1.00 | 0.99 | 0.06 |
| RARE 5 % | 0.00 | 0.57 | 0.00 | 1.00 | 0.98 | 0.49 | 0.09 |
| CEIL 0 | 1.00 | 0.00 | 0.56 | 0.88 | 1.00 | 1.00 | 1.00 |
| CEIL 0.5 % | 0.04 | 0.00 | 0.63 | 0.82 | 0.75 | 0.32 | 0.75 |
| CEIL 1 % | 0.00 | 0.00 | 0.41 | 0.56 | 0.23 | 0.03 | 0.23 |
| CEIL 2 % | 0.00 | 0.00 | 0.03 | 0.04 | 0.00 | 0.00 | 0.00 |

**Power, k = 2 and 4.**
- `loev_h0.7_e10` and `loev_h0.8_e10` are 1.00 in BASE and RARE at every ε ≤ 5 %.
- CEIL at ε = 2 %: k = 2 gives 0.69 / 0.30; k = 4 gives 0.76 / 0.31 (h0.7 / h0.8).
- `exact_s3`: RARE at ε = 0 gives 0.50 (k = 2); BASE at k = 4 gives 0.42 / 0.06 / 0.00 at ε = 0.5 / 1 / 2 %.

**n-trend (BASE, k = 1).** `exact_s3` at ε = 0.5 %: 0.01 / 0.02 / 0.00 (n = 500 / 1975 / 5000). `loev_h0.8_e10`: 1.00 at every n for ε = 0.5 %; 0.87 / 0.97 / 1.00 at ε = 5 %. `conf_excl_e0.05` at ε = 5 %: 0.62 / 0.48 / 0.45.

**Specificity: untested against association that reaches H ≥ h₀.**
- **Fact:** under LATENT the observed `loev` T is 0.00, so the alternative never produced a qualifying pair and the 0.00 rejection rate is uninformative. F3 is therefore vacuous. The reviewer's two-factor probe (σ = 3) was too weak to inform (0.05 at 0.05).
- **Inference:** specificity against **row-sum-driven** association comes from Model 0 itself. A Rasch model is uniform given both margins; this is supported by the Rasch nulls and the reviewer's σ = 3 probe.
- **Untested:** dependence through several latent dimensions, and reconstruction-template artefacts. Either could produce pairs with H ≥ h₀ and reject.

**Floor problem (item 3).**
- **`conf_naive`, ε₀ = 0.10:** all 9 a⇒(0.95-dimension) pairs qualify in every observed and null matrix (constant 9.0). In CEIL, power is 0.00–0.03.
- **`conf_naive`, ε₀ = 0.05:** about 4.6 of 9 qualify by chance, and power falls to 0.02–0.09 (BASE, k = 1).
- **`conf_excl`:** the exclusion fixes this but is blind to implications into near-ceiling dimensions (CEIL: 0.00 at every ε and k).
- **Loevinger:** rescales by 1 − p_b. For p_b = 0.95, H = 1 − ε/(1 − p_b) is 0.9 / 0.8 / 0.6 / 0 at ε = 0.5 / 1 / 2 / 5 %, matching the CEIL rows. The e₀ guard handles near-floor antecedents (RARE, h0.8: 0.06 at e₀ = 0, 0.55–0.63 at 5, 0.98–1.00 at 10).
- **Blind spot of e₀ (reviewer):** e₀ = 10 excludes rare⇒near-ceiling pairs by construction (n_a < 200 when p_b = 0.95 and n = 1975), which is the pilot's own pattern. e₀ is a count, so its stringency also changes with n.

**Sensitivity (item 5).**
- s₀ ∈ {3, 10, 30} moved no power figure by more than 0.05.
- `conf_excl`: ε₀ = 0.01 is too strict (BASE 2 %: 0.02); ε₀ ≥ 0.05 is blind to CEIL.
- `loev`, h₀: 0.5 admits chance qualifiers (power at α/6 0.01–0.05 in BASE, k = 1); 0.9 loses ε = 5 % in BASE (0.01); 0.7 vs 0.8 trades CEIL 1 % (0.56 vs 0.23) against margin elsewhere.
- `loev`, e₀: 10 > 5 > 0 in RARE. e₀ = 10 sits at the edge of a grid that was added post hoc.

**Pre-stated selection, falsifier, and a known defect.**
- The pre-stated score is ≤ 0.04 for every statistic: CEIL at 2 % has true H = 0.6, below any useful h₀. The score is uninformative, and it would pick h₀ = 0.7 on noise (0.04 vs 0.00).
- F1 and F2 were not triggered; F3 is vacuous (see Specificity).
- **Known defect, F-7 (not re-run):** the JSON field `falsifier.selected` = `loev_h0.7_s3_e5` comes from `max()` returning the first tie. The pre-stated tie-break (larger s₀, then larger e₀) gives `loev_h0.7_s30_e10`, as in `best_per_family`. **The correct value is `loev_h0.7_s30_e10`.** F1–F3 are unaffected.

**Multiplicity (item 4).**
- **Holm thresholds at α = 0.05:** m = 5: 0.0100, 0.0125, 0.0167, 0.0250, 0.0500; m = 6: 0.0083, 0.0100, 0.0125, 0.0167, 0.0250, 0.0500.
- **Effect of adding a sixth test on H2 (frozen Monte-Carlo test, B = 999; the reviewer's computation):** power at α/5 → α/6 is 0.080 → 0.066 (m = 30, π = 0.6), 0.388 → 0.348 (30, 0.7), 0.332 → 0.302 (100, 0.6) and 0.952 → 0.943 (100, 0.7). That is a loss of 0.01–0.04. The exact-binomial approximation in the JSON (`holm.H2_sign_test_power_approx`) shows no change, which is an artefact of its discreteness.
- H1 and H4 at α/6 were not simulated. For `loev`, rejection at α/5 and α/6 differs by ≤ 0.05.

## Findings (INFERENCE, within the synthetic generators)
1. **The literal H5 cannot fail, and the frozen test never tested it** (review Q1). The implications valid in any binary context always form a closure system. The frozen statistic tests something narrower: "more exact **single-premise** implications (support ≥ 3) than matrices with the observed row and column sums produce". No candidate here looks at multi-premise implications, intersection-closure, transitivity, or lattice or Guttman structure.
2. **(a) is narrow.** It detects planted exact implications in BASE and CEIL (power 1.00 at ε = 0). In RARE it is weaker (0.09 at k = 1, 0.50 at k = 2, ε = 0). At ε ≥ 0.5 % its power is ≤ 0.04 at k = 1 and ≤ 0.42 at k = 4, and falls with n.
3. **`loev` (h₀ ≈ 0.7–0.8, e₀ = 10)** keeps conservative size and has power ≈ 1 against planted strong pairs up to ε = 5 % (BASE, RARE), rising with n. It is an **association** count, not a closure test: it admits rules that fail in a fraction (1−h₀)(1−p_b) of cases (the reviewer's probe gives power 1.00 for a rule with only 80 % confidence) and near-equivalences. Approximate implications are not transitive and define no closure operator.
4. **(b-i) is dominated:** it fails through the floor problem, or with the guard it is blind to near-ceiling consequents.
5. **A rejection under (b) is an existence test.** With T\* ≈ 0, one qualifying pair rejects. On real data, reconstruction artefacts that create strong pairs would also reject. So a (b)-rejection is likely and weakly informative unless an effect size and an artefact check are pre-registered.

## Options (for the human decision; none is taken here)
1. **First decide what H5 claims (wording), before choosing a statistic.** As worded ("FOUND absence dimensions form a closure system"), H5 is trivially true, so no statistic can settle it. Every option below tests a pairwise property and should be worded as such.
2. **(a) Keep `exact_s3`.**
   - Family m = 5, α unchanged. **A rejection licenses:** "more zero-violation pairs (support ≥ 3) than the margins explain".
   - **A null reads:** "no excess of exact pairwise implications; insufficient evidence about strong but imperfect pairwise dependence" (power ≤ 0.04 at ε ≥ 0.5 %, k = 1).
3. **(b-add) Add H5′ = `loev(h₀, s₀, e₀)`,** named "excess strong pairwise implication-type dependence (H ≥ h₀) beyond the margins".
   - The family becomes 6. The Holm thresholds of steps 1–5 tighten; the last stays at 0.05.
   - H2 loses 0.01–0.04 of power under the frozen test (above). H5 and H5′ are positively dependent, so Holm is valid but conservative.
   - **A rejection of H5′ licenses:** "more pairs (in practice ≥ 1) whose association is ≥ h₀ of its margin-bound maximum, in either direction, near-equivalences included".
4. **(b-sub) Replace H5's statistic with `loev`.**
   - The family is at most 5 (5 is the worst case; H2 and H3 may be UNTESTABLE). A rejection licenses the same reading as H5′. The claim about exact implications is dropped as a separate claim.
5. **(b-combine) H5 = `minp(exact, loev)`, one test.**
   - The family is at most 5 (worst case). **A rejection licenses:** "either excess exact pairwise implications or excess strong pairwise dependence (H ≥ h₀)", without saying which.
   - Power is within 0.11 of `loev` alone (largest gap: CEIL, k = 1, ε = 0, 0.99 vs 0.88). Size ≤ 0.014 at 0.05.
6. **For any (b), also pre-register:**
   - **an effect size:** the number of qualifying pairs and their list, with BH over the individual pairs (as the ledger already asks);
   - **an artefact check:** the ledger's "reconstruction-artifact models", as a condition for any positive reading;
   - **frozen before S5:** the statistic, h₀, s₀, e₀, D and the dimension list, and B = 999.
7. **h₀ is a construct choice for the human, not an estimated optimum.** It defines which violation rate still counts as "implication-type". The admitted rate v/n_a = (1−h₀)(1−p_b):

   | p_b | h₀ = 0.7 | h₀ = 0.8 |
   |---|---|---|
   | 0.50 | 15 % | 10 % |
   | 0.80 | 6 % | 4 % |
   | 0.95 | 1.5 % | 1 % |

   The values seen here (h₀ 0.7–0.8, e₀ = 10, s₀ inert) are **descriptive and post-hoc**, read off the same generators. They are not a recommendation.

## Falsifier (item 6)
"No approximate statistic is worth adopting" would have been shown by: F1, no variant keeps size; F2, no eligible variant reaches ≥ 0.80 at α/6 for BASE, k = 1, ε = 2 %; F3, the selected variant rejects LATENT as often as planted pairs.
- F1 and F2 did not occur, but F2 is one easy cell. F3 is **vacuous**, because LATENT never produced a qualifying pair. A meaningful specificity falsifier needs an alternative where association reaches H ≥ h₀ without implication, or a reconstruction-artefact model. That remains open.

## Open limitations
- **Generators are assumptions.** D = 10 (the pilot had 12), independent-noise violations, 1–4 deterministic plants (the easiest case for a count), and three profiles. Chains, clustered violations and larger D were not simulated.
- **Model 0.** Chains start from the observed matrix (not Besag–Clifford), so exactness depends on mixing in 5n steps (inherited from the frozen design).
- **Monte-Carlo budget.** Power R = 100, B = 499 (SE ≤ 0.05). This is insufficient to separate CEIL 2 % (0.04 vs 0.00). Size R = 500, and size is degenerate where T\* ≈ 0.
- **Post-hoc choices.** The e₀ guard, the F3 clause, and all parameter readings.
- **Not covered.** H1 and H4 at α/6 were not simulated. The full run (82 min, 12 cores) was not re-run by anyone; the quick run is byte-identical (also confirmed by the reviewer).

## Reproduction (unchanged)
```
cd /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/s-research/h5-design-v1
python3 -B -I h5_design_v1.py            # full: about 82 min on 12 cores, writes H5-DESIGN-v1.json
python3 -B -I h5_design_v1.py --quick    # about 2 min, writes H5-DESIGN-v1.quick.json (not a verdict)
```

| File | sha256 |
|---|---|
| `h5_design_v1.py` | `e88d7a0b0737a8ef5181e6f4ac880044f79432ce2344d4d52b17a2a99929af2e` |
| `H5-DESIGN-v1.json` | `e2c664a499aae543f1d17418d5b848901edfdb1fc610344de6fbf676fcb5b1c3` (contains the F-7 defect) |
| `H5-DESIGN-v1.quick.json` | `d6df36b47f9b313c1f9141668d26d9457f7c08ea89523e07ea819cf482bd6dac` |
| `H5-DESIGN-v1.md` (superseded) | `eacd3802615ace973a2b5f75ccfdde3aa6295e69ab5d916d369b6012cf28c514` |
| `prereg_v1.py` (read-only) | `eb6291abfe0653ea0a5dcaee8c0dcaf04ab6d47ecf40b3cb960dda103ac1a1f5` |
