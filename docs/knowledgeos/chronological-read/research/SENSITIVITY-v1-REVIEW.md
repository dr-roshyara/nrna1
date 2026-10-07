<!-- byte copy of the sensitivity reviewer's report, session in SESSION-ID.txt, message at 2026-10-07T22:11:13.908Z; fresh-context, started by the author's session -->

I'm giving this **PASS_WITH_LIMITATIONS**. The study uses the frozen instrument faithfully and its main H5 finding holds up when checked independently. But the report states that finding more broadly than the data supports, mixes two significance levels without labelling them, and has a few other wording problems. One required check could not be done: I was not allowed to run the `git diff` on `prereg_v1.py`.

**V1 — Verdict: PASS_WITH_LIMITATIONS**

- **What holds:**
  - The study loads `prereg_v1.py` unchanged and calls `t_h*`, `m0_h*`, `implications` and `perm_p` exactly as `run()` does (`prereg_v1.py:148-180` vs `sensitivity_v1.py:62-109`).
  - All three synthetic nulls really are nulls for their Model 0.
  - Every number in the report matches the JSON.
  - The H5 mechanism (power for approximate implications collapses at large n) is confirmed analytically and by my own simulation.
  - The report is correctly labelled EXPLORATORY and as a property of the instrument, not the corpus.
- **Why not a clean PASS:**
  - The headline "power falls as n grows" is not monotone in the study's own table.
  - The power figures use α = 0.05 for H4/H5 but α/5 for H1/H2, and the H4/H5 ones don't say which.
  - The H2 analytic test is not the frozen Monte-Carlo test.
  - One H5 cell (0.55) is about 0.13 too high because of Monte-Carlo noise.
  - The heterogeneity "robustness" check passes by construction.
- **Conditional on:** someone with git access confirming that `git diff HEAD -- …/prereg_v1.py` is empty. My Bash access was limited to `python3 -B -I -c`, so the git command was refused.
- **Independence limitation:** I was started by the author's session (fresh context, but the author chose the materials and this prompt).

**V2 — Findings**

| id | sev | Finding and evidence | Minimal fix |
|---|---|---|---|
| F1 | MAJOR | **"Power falls as n grows" overstates the result.** Report line 42 and Finding 2 ("a larger sample makes this worse") claim a monotone fall. The JSON shows a rise then a fall: k=1, ε=0.5 %: 0.125 → 0.40 → 0.025; k=4, ε=0.5 %: 0.75 → 0.85 → 0.55. At n=200 the curveball null itself produces chance implications (null mean T = 0.53, mostly a⇒floor dimension), so even exact plants have low power (0.175). The fall only appears once the null T\* is always 0 (true at n=1975 in 30/30 of my draws). | Say "non-monotone: rises while chance implications vanish, then decays as (1−p_a·ε)^n → 0". |
| F2 | MAJOR | **α is mixed and not labelled.** H1 and H2 power are at α/5. The H4 figure ("0.97–1.0") and all H5 figures are at α = 0.05; the report doesn't say so. At α/5, H4 n=50, δ=0.25 is 0.83/0.89/0.48 and H5 exact k=1 is 0.025/0.225/1.0. | Label α on every figure, or report both. |
| F3 | MINOR | **H5 k=4, ε=0.5 %, n=1975 = 0.55 is noise-inflated.** Analytic P(at least one implication has zero violations) = 0.41. My simulation with the frozen `implications` (R=400): P(T>0) = 0.42, mean T = 0.47. The JSON has 0.55 (SE 0.079) and mean T 0.70. Since null T\* = 0 here, power equals P(T>0). | Give the analytic value or raise R. |
| F4 | MINOR | **H2 analytic test ≠ frozen test.** The frozen H2 is a Monte-Carlo random-orientation test with B=999, not the exact binomial. Exact power at B=999 (α/5): m=10, π=0.8 → 0.207 (report 0.107); m=30, π=0.7 → 0.388 (report 0.43); m=100, π=0.7 → 0.952 (report 0.947). The report also leaves out that H2 is declared PARTLY METHOD-CONSTRAINED (`prereg_v1.py:15`), so π may be forced by the contract. | Call it an approximation to the frozen test; add the method-constraint caveat. |
| F5 | MINOR | **The heterogeneity artefact can't fail.** Per-object iid draws are exchangeable within an object, so the within-object Model 0 is exact by construction. The check also uses a symmetric Dirichlet(0.5), not one centred on `H1_P` (`sensitivity_v1.py:52-53`). Non-exchangeable artefacts were not tested. In my test with first-transition bias (P(EXTENDS)=0.5 at position 1), H1 size was 0/60 at n=500 and n=1975: the test becomes conservative, which means lost power. | Reword as "consistent with design"; list position-dependent artefacts as untested. |
| F6 | MINOR | **B = 99/199 instead of the frozen 999.** p ≤ 0.01 at B=99 needs zero exceedances, so power at 0.01 is biased low wherever the null T\* is sometimes ≥ T. This matters at H5 n=200 (null T\* ≥ 1 in 37/99 of my draws). It does not matter at n=1975, where T\* = 0. Size at 0.01 for H5 tells you nothing (at n=1975, T = 0 under the null, so p = 1 always); "calibrated ≤ 0.025" is trivially true there. | State the direction of the bias and that size at 0.01 is degenerate. |
| F7 | MINOR | **H4 "binding constraint" claim isn't supported.** "Binding constraint is the number of dated objects, not effect size": n < 50 was not simulated. Tie resolution also binds (res=5 cuts power to 0.75/0.48), and the pilot's all-ties case (resolution ≫ spread) is outside the grid. | Weaken the claim; add the tie-dominated regime. |
| F8 | MINOR | **P1 leaves out multiplicity and the floor dimension.** If the approximate statistic is added (not substituted), the family becomes 6 and the Holm worst case is α/6. A confidence ≥ 1−ε₀ statistic with ε₀ ≥ 0.05 makes every a⇒floor pair (p=0.95) count, so the null T would be large. Swapping exact closure for approximate closure changes what H5 tests, which is a human decision; the report labels it as a proposal, which is correct. | Add these to P1. |
| F9 | INFO | **P2 is partly already in place.** `run()` already emits UNTESTABLE and runs Holm only over tested hypotheses (`prereg_v1.py:181`). What's missing is a pre-registered rule for how an untestable result and the reduced m enter the verdict. P3 matches the ledger's existing "reconstruction-artifact models / R2 replicate stability" fields. | Reword P2. |
| F10 | INFO | **The H1 identifiability claim is valid** and appropriately framed as logical. It is not new: the ledger already marks H1 "confounded". | None. |

The MC SE floor `sqrt(1/R)/R` at 0 or 1 is ad hoc (rule of three would give 0.03 / 0.075); this is minor.

**V3 — Independently verified numbers**

- **H2 exact sign test:** critical values and power match `h2_power` and the JSON:
  - m=30, π=0.7: c=22, power 0.4315 (α/5) and 0.7304 (α=0.05)
  - m=100, π=0.7: 0.947 (α/5) and 0.9928 (α=0.05)
  - m=10, π=0.8: 0.1074 (α/5) and 0.3758 (α=0.05)
  - m=300, π=0.6: 0.8684 (α/5)
  - Size at π=0.5: 0.001 (m=10) and 0.0081 (m=30)
- **H5 analytic survival** (1−p_a·ε)^n against the JSON:

  | Cell | Analytic | JSON |
  |---|---|---|
  | k=1, ε=0.5 %, n=1975 | 0.031 | 0.025, mean T 0.03 |
  | k=1, ε=0.5 %, n=500 | 0.417 | 0.40 |
  | k=4, ε=0.5 %, n=500, expected T | 2.245 | mean T 2.23 |
  | k=4, ε=2 %, n=500, expected T | 0.469 | mean T 0.38 |
  | k=4, ε=2 %, n=1975 | P(any) 0.003 | 0.0 |
  | k=4, ε=0.5 %, n=5000 | 0.032 | not simulated |

  This confirms the mechanism generically: for any fixed ε > 0, power goes to 0 as n grows. How fast depends on p_a, so the size of the effect is specific to the parameters, but the direction is not.
- **Curveball null:** at n=1975 with exact planted k=4, T=4 and all 30 null draws were 0. At n=200, the null T\* ranged 0–3, which is the cause of the non-monotonicity.
- **Report vs JSON:** every figure in `SENSITIVITY-v1.md` matches (H1 0.02/0.04/0.02, hetero 0.04, ρ-power table, H4 range 0.01–0.07, H5 tables, SE max 0.079).

**V4 — Limitations of this review**

- The `git diff` frozen check was not executed (tool restriction).
- I did not re-run full cells, so seed reproducibility of the JSON is unverified.
- My simulations are small (R = 60–400).
- I did not review B1 v2 §3.
- I tested only one non-exchangeable H1 artefact.
- Independence: I was started by the author's session.

REVIEWER STOP — SENSITIVITY REVIEW COMPLETE
