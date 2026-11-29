# H5 design study v1: exact vs approximate closure at S5 scale (P1)

**Status: EXPLORATORY · authority: generated · synthetic only · not a pre-registration amendment.** Not reviewed. It changes no hypothesis, estimand, α or frozen parameter. Choosing an option is a human decision, and it is valid only **before** any S5 data exist.

## Method
- **Instrument:** `prereg_v1.py`, imported unchanged via importlib (sha256 `eb6291ab…a1f5`, matches the sensitivity study). The exact statistic is checked against `prereg_v1.implications` on every observed matrix and on one null draw per replicate: **0 mismatches**.
- **Model 0:** the curveball kernel of `prereg_v1.m0_h5` (same pair choice, same uniform k-subset split, 5n steps from the observed matrix), vectorised over B chains. It is the same kernel in law, **not draw-identical**. Check against the frozen `m0_h5` (300 vs 999 draws, n = 1975): mean 7.90 vs 7.88, SD 0.98 vs 1.00, KS D = 0.036 (p = 0.92) for `conf_naive_e0.05_s3`; KS p ≈ 1 for the two sparse statistics.
- **Data:** synthetic, D = 10 binary dimensions, n = 1975 (plus n = 500 and 5000 for the n-trend). A planted a⇒b is violated in a fraction ε of rows (generator as in `sensitivity_v1.gen_h5`). Terms used here: **near-ceiling** = prevalence ≥ 0.9 (what the ledger calls the "floor" dimension); **near-floor** = prevalence ≤ 0.05.
  - **BASE** = the sensitivity profile: one 0.95 dimension; plants among mid-prevalence dimensions, p_a = 0.35 / 0.25 / 0.20 / 0.15.
  - **RARE:** near-floor antecedents (p_a = 0.05 / 0.03 / 0.02).
  - **CEIL:** plants **into** near-ceiling consequents (0.95 and 0.90).
  - **Nulls:** independence in each profile, plus BASE with Rasch row heterogeneity (σ = 1). Model 0 is exactly true in all of these.
  - **LATENT:** a 2-class mixture, δ = 0.05 / 0.15. This is association without implication, so Model 0 is false.
- **Statistics** (n_a = support, v_ab = n_a − n_ab = violations, E_ab = n_a(n − n_b)/n = violations expected from the margins):
  - **(a) `exact_s3`:** frozen. Counts pairs with v = 0 and n_a ≥ 3.
  - **(b-i) `conf_excl(ε₀, s₀)`:** counts pairs with v ≤ ε₀·n_a and n_a ≥ s₀. Consequents with p_b ≥ 1 − 2ε₀ are excluded. `conf_naive` is the same without the exclusion and is computed only to demonstrate the floor problem.
  - **(b-ii) `loev(h₀, s₀, e₀)`:** counts pairs with Loevinger H = 1 − v/E ≥ h₀, n_a ≥ s₀ and E ≥ e₀. H = 1 for an exact implication and 0 at independence; e₀ = "the margins left room to see violations".
  - **`minp(exact, X)`:** the joint permutation min-p of `exact_s3` and X. It is one test.
  - **Grid:** ε₀ ∈ {1, 2, 5, 10 %}, s₀ ∈ {3, 10, 30}, h₀ ∈ {0.5, 0.7, 0.8, 0.9}, e₀ ∈ {0, 5, 10}.
  - Every exclusion and eligibility rule depends only on column sums, which the curveball preserves, so each test remains a permutation test.
- **Monte-Carlo settings:**
  - **Size cells:** R = 500 (Rasch: 300), B = 999.
  - **Power cells:** R = 100, B = 499 (reduced from 999 for budget). The minimum p is 0.002, so α/6 is reachable when the null T\* is always below T; where the null T\* is non-degenerate, power at α/6 is biased slightly low.
  - **SE** = √(p(1−p)/R); at 0 or 1 the rule-of-three bound 3/R is given (0.006 for size, 0.03 for power).
  - **α levels:** 0.05, α/5 = 0.01, α/6 = 0.00833.
- **Pre-stated before the full run** (in the script docstring): an eligibility rule (size ≤ α + 2 SE in every null cell), a selection score, and falsifiers F1–F3.
  - **Two edits after the quick run, disclosed:** the e₀ guard was added because the quick run showed that chance qualifiers from rare⇒ceiling pairs kill power; and F3 got a "score > 0" clause to fix a degenerate 0 ≥ 0 case.
## Results (FACT; power at α/6 unless stated; n = 1975)

**Size under Model 0.** Max rejection over the 4 null cells, at α = 0.05 / α/6:

| Statistic | Max rejection (α = 0.05 / α/6) | Null mean T* |
|---|---|---|
| `exact_s3` | 0.006 / 0.002 | 0 (BASE), 0.20 (RARE) |
| `conf_excl_e0.05_s10` | 0.000 / 0.000 | 0 |
| `loev_h0.7_s10_e10` | 0.003 / 0.000 | ≤ 0.074 |
| `loev_h0.8_s10_e10` | 0.013 / 0.007 | ≤ 0.006 |
| `loev_h0.5_s10_e10` | 0.024 / 0.003 | up to 1.83 (Rasch) |
| `conf_naive_e0.05_s3` | 0.020 / 0.002 | about 4.6 |

- All 49 candidate variants are eligible (F1 not triggered).
- **Size is degenerate (conservative), not demonstrated calibration**, wherever the null T\* is almost always 0. This is the same caveat as for the frozen exact test.

**Power, k = 1** (single planted near-implication; SE ≤ 0.05; 1.00 or 0.00 means ±0.03 by the rule of three):

| Profile, ε | exact | conf_excl ε₀=.05 | conf_excl ε₀=.01 | loev h.7 e10 | loev h.8 e10 | loev h.9 e10 | loev h.8 e0 |
|---|---|---|---|---|---|---|---|
| BASE 0 | 1.00 | 1.00 | 0.99 | 0.97 | 1.00 | 1.00 | 1.00 |
| BASE 0.5 % | 0.02 | 1.00 | 0.94 | 0.99 | 1.00 | 1.00 | 1.00 |
| BASE 1 % | 0.00 | 1.00 | 0.49 | 0.99 | 1.00 | 1.00 | 1.00 |
| BASE 2 % | 0.00 | 1.00 | 0.02 | 0.99 | 0.99 | 0.99 | 0.99 |
| BASE 5 % | 0.00 | 0.48 | 0.00 | 1.00 | 0.97 | 0.01 | 0.97 |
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
- The exact statistic at k = 4: 0.42 (BASE, 0.5 %), 0.06 (BASE, 1 %), 0.00 (BASE, 2 %).
**n-trend (BASE, k = 1).** The exact statistic falls with n; the candidates do not.

| ε | exact, n = 500 / 1975 / 5000 | loev h0.8 e10, n = 500 / 1975 / 5000 |
|---|---|---|
| 0.5 % | 0.01 / 0.02 / 0.00 | 1.00 / 1.00 / 1.00 |
| 5 % | — | 0.87 / 0.97 / 1.00 |

- `conf_excl_e0.05` at ε = 5 %: 0.62 / 0.48 / 0.45. Its threshold equals the violation rate, so it is a coin flip.
**Specificity (LATENT, no implication).** At α/6, every candidate rejects at 0.00 (R = 100; at α = 0.05, at most 0.01) for both δ = 0.05 and δ = 0.15. F3 is not triggered.
**Floor problem (item 3).**
- **ε₀ = 0.10:** with `conf_naive`, all 9 a⇒(0.95-dimension) pairs qualify in every observed matrix and every null matrix (mean 9.0; null T\* = 9.0 constant in BASE). In CEIL the qualifying set is 13.8 ± noise, and power is 0.00–0.03 at every ε and k.
- **ε₀ = 0.05:** about 4.6 of the 9 ceiling pairs qualify by chance (null T\* about 4.6 ± 1). Power collapses to 0.02–0.09 (BASE, k = 1), against 1.00 for the same ε₀ with the exclusion.
- **Cost of the exclusion:** `conf_excl` is structurally blind to implications **into** near-ceiling dimensions (CEIL with ε₀ = 0.05: 0.00 at every ε and k, even ε = 0, where exact = 1.00).
- **How (b-ii) avoids it:** Loevinger H rescales by 1 − p_b, so a⇒ceiling at independence has H ≈ 0. A planted a⇒ceiling has H = 1 − ε/(1 − p_b): 0.9 at ε = 0.5 %, 0.8 at 1 %, 0.6 at 2 %, 0 at 5 % (for p_b = 0.95). This matches the CEIL rows exactly.
- **Near-floor antecedents:** the e₀ guard does the work. In RARE, h0.8 gives 0.06 with e₀ = 0, 0.55–0.63 with e₀ = 5, and 0.98–1.00 with e₀ = 10, because chance H = 1 pairs with E < e₀ no longer enter the null.
**Sensitivity (item 5).**
- s₀ ∈ {3, 10, 30} changed no power figure by more than 0.04 in either family; with e₀ = 10 it is redundant.
- **conf_excl, ε₀:** 0.01 is too strict (BASE 2 %: 0.02); 0.05–0.10 detect BASE and RARE but are blind to CEIL.
- **loev, h₀:**
  - 0.5 admits chance qualifiers (null T\* up to 1.8), so its power at α/6 is low (BASE k = 1: 0.01–0.05).
  - 0.9 loses ε = 5 % in BASE (0.01) and in CEIL at ≥ 1 %.
  - 0.7–0.8 is the stable plateau; within it, 0.7 trades a little BASE/RARE margin for CEIL (1 %: 0.56 vs 0.23).
- **loev, e₀:** 10 > 5 > 0, decisively in RARE.
**Pre-stated selection and falsifier.**
- The pre-stated score (min power over BASE/RARE/CEIL × ε ∈ {0.5, 1, 2 %}, k = 1) is ≤ 0.04 for **every** statistic, because CEIL at 2 % (true H = 0.6) is below any useful h₀. The score is uninformative; this is a flaw in the pre-stated rule, reported as such.
- **F1, F2, F3: none triggered.** F2: `loev_h0.7_e10` reaches 0.99 at BASE, k = 1, ε = 2 %.
- The JSON field `falsifier.selected` names `loev_h0.7_s3_e5` (a tie broken by table order). `best_per_family` names `loev_h0.7_s30_e10` (pre-stated tie-break). This inconsistency in the script does not change F1–F3.
**Multiplicity (item 4, FACT: arithmetic).** Holm step thresholds at α = 0.05:
- m = 5: 0.0100, 0.0125, 0.0167, 0.0250, 0.0500.
- m = 6: 0.0083, 0.0100, 0.0125, 0.0167, 0.0250, 0.0500.
- Effect on H2 (exact sign-test approximation): power is unchanged by α/5 → α/6 at m = 30 / 100 (π = 0.6 / 0.7: 0.094 / 0.432 / 0.307 / 0.947) because of discreteness.
- H1 and H4 at α/6 were **not** re-simulated.
- For the Loevinger candidates, rejection rates at α/5 and α/6 differ by ≤ 0.05 in every cell.

## Findings (INFERENCE from the facts above, within the synthetic generators)
1. **(a) is a narrow instrument.** At S5 scale it detects exact closure (k ≥ 1, ε = 0: power 1.0) and nothing with ε ≥ 0.5 % reliably (≤ 0.04 at k = 1, ≤ 0.42 at k = 4), and that power falls further with n. Under (a), an S5 null can only read "no exact closure; insufficient evidence about approximate closure". A rejection reads "more exact implications than the margins explain".
2. **A principled approximate statistic exists and is not falsified here.** Loevinger-H counting with an expected-violation guard (`loev`, h₀ ≈ 0.7–0.8, e₀ = 10) keeps nominal size (conservative) under all four nulls. It has power ≈ 1 for near-implications up to ε = 5 % (BASE, RARE), and its power rises with n. It does not respond to latent-class association. It also detects exact closure (BASE, RARE: 1.00; CEIL: 0.88–1.00).
3. **The confidence-count (b-i) is dominated.** Without a ceiling guard it fails through the floor problem; with the guard it cannot see implications into near-ceiling dimensions at all, which is precisely the structure the pilot hinted at (all 4 pilot implications ⇒ the near-universal dimension).
4. **Intrinsic limit of any margin-relative statistic.** An implication into a dimension with prevalence p_b is identifiable only when ε is well below 1 − p_b. For p_b = 0.95 that means ε ≲ 1 %; at ε = 2 % no candidate exceeds 0.04 (k = 1).

## Options (for the human decision; none is taken here)
- **(a) Keep exact closure.** No change to the family (m = 5) or to α. Pre-register the reading: "a null means no exact implications beyond the margins; it is insufficient evidence for or against approximate closure (power ≤ 0.04 at ε ≥ 0.5 %, k = 1, n ≈ 1975)."
- **(b-add) Add H5′ = `loev(h₀, s₀, e₀)`.**
  - The family becomes 6 and the Holm worst case is α/6. Every Holm step threshold of H1–H4 tightens (table above).
  - H5 and H5′ use the same matrix and are strongly positively dependent, so Holm is valid but conservative.
  - H5 keeps its meaning.
- **(b-sub) Replace H5's statistic with `loev`.**
  - The family stays 5 and the α thresholds are unchanged.
  - H5 then means "approximate closure of strength H ≥ h₀ beyond the margins". The confirmatory claim about exact closure is dropped, although exact implications with E ≥ e₀ still count.
- **(b-combine) Make H5 one test: `minp(exact, loev)`.**
  - The family stays 5. H5 means "exact or approximate closure".
  - Power is equal to `loev` alone in every cell (difference ≤ 0.11, and only at CEIL k = 1, ε = 0: 0.99 vs 0.88), and size is ≤ 0.01.
  - INFERENCE: it is the option that changes the least while gaining the most.
- **For any (b),** freeze before S5:
  - the statistic definition, h₀, s₀, e₀ and the ceiling handling (none is needed for `loev`);
  - D and the dimension list;
  - B = 999.
  - Values supported by this study: h₀ ∈ [0.7, 0.8], e₀ = 10, s₀ = 10 (s₀ is inert here). Choosing between 0.7 and 0.8 trades CEIL sensitivity (0.7) against RARE and BASE size margin; both are eligible.

## Falsifier (item 6)
"No approximate statistic is worth adopting" would have been shown by any of:
- **F1:** no variant keeps size ≤ α + 2 SE at α = 0.05 and α/6 in all four nulls;
- **F2:** no eligible variant reaches power ≥ 0.80 at α/6 for BASE, k = 1, ε = 2 %;
- **F3:** the selected variant rejects the LATENT association alternative as often as planted implications.

**None occurred.** A further falsifier for (b-combine) specifically: its power falling clearly below `loev` alone. It did not.

## Open limitations
- **Generators are assumptions.** D = 10 (the pilot had 12), the independent-noise violation mechanism, and only three profiles. Real violations may cluster. Implication chains and larger D (more pairs, more chance qualifiers) were not simulated.
- **Model 0 implementation.** It is the same kernel in law, verified by KS, but not the frozen function call. Its mixing at 5n steps is inherited from the frozen design.
- **Monte-Carlo budget.** R = 100 and B = 499 for power (SE ≤ 0.05; at 0 or 1 the bound is ±0.03). Size uses R = 500, so 0.000 means ≤ 0.006. Size is degenerate for statistics whose null T\* ≈ 0.
- **Post-hoc edits.** The e₀ guard and the F3 clause were added after the quick run. The selection score was uninformative, so the values above are recommended descriptively, not by the pre-stated score.
- **Not covered.** H1 and H4 power at α/6 was not simulated. The study is not reviewed. The full run took 82 min on 12 cores, over the 1 h target, and the full JSON was not re-run for reproducibility; the quick run was re-run and is byte-identical.

## Reproduction
```
cd /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/s-research/h5-design-v1
python3 -B -I h5_design_v1.py            # full: about 82 min on 12 cores, writes H5-DESIGN-v1.json
python3 -B -I h5_design_v1.py --quick    # about 2 min, writes H5-DESIGN-v1.quick.json (B = 99: alpha/6 unreachable, not a verdict)
```

| File | sha256 |
|---|---|
| `h5_design_v1.py` | `e88d7a0b0737a8ef5181e6f4ac880044f79432ce2344d4d52b17a2a99929af2e` |
| `H5-DESIGN-v1.json` | `e2c664a499aae543f1d17418d5b848901edfdb1fc610344de6fbf676fcb5b1c3` |
| `H5-DESIGN-v1.quick.json` | `d6df36b47f9b313c1f9141668d26d9457f7c08ea89523e07ea819cf482bd6dac` (re-run identical) |
| `prereg_v1.py` (read-only) | `eb6291abfe0653ea0a5dcaee8c0dcaf04ab6d47ecf40b3cb960dda103ac1a1f5` |
