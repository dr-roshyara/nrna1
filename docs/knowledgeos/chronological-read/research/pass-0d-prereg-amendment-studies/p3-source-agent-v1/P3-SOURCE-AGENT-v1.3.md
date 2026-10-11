# P3: separating source structure from agent habit for H1 (Track B), v1.3

**v1.3: a text-only repair of v1.2 after the decision-readiness review (F10, F11). The script and JSON are unchanged.**
Derived from v1.2 (sha 411d4b55…), which repaired v1.1 (sha 0e51b9a3…), which in turn repaired v1 (sha 7c583244…). Reviews: `../p3-source-agent-v1-review/P3-SOURCE-AGENT-v1.1-REREVIEW.md` and `../DECISION-READINESS-REVIEW.md`.

## Change log (v1.2 → v1.3)

| Finding | Change |
|---|---|
| F10 | §6 lead-in softened: the conditions now *threaten* separation rather than rule out any feasible design. (v) now reads: only R at f ≈ .5 with ρ_A ≤ .1 reaches .8; ρ_S < .05 and m > .3 were not simulated |
| F11 | (a) The "kept for history" F1 row is restored to its v1.1 wording and marked superseded. (b) The ≈ .23 mixture in the §3d table is labelled as the ctrl_shift 70/30 mix; PI_REV itself is .18. (c) C's .00–.06 under ctrl_shift is labelled approximate (R = 50) in finding 4 |
**Status: EXPLORATORY · authority: generated · synthetic only · not a pre-registration amendment.** It decides nothing and recommends no rule. `prereg_v1.py` (sha `eb6291ab…`) is imported unchanged. No corpus byte, reconstruction object or S4/S5 datum was read.

- **Review:** `../p3-source-agent-v1-review/P3-SOURCE-AGENT-v1-REVIEW.md`.
- **Numbers marked "reviewer's computation"** come from that review's own runs (`check/conc_shift.py`; quick reruns in `runA/` and `runB/`). They are not from this study's JSON.
- **Pooled sizes in §3b** are new arithmetic on the stored JSON counts (rate × R, summed over cells). No simulation was re-run.

## Change log (v1.1 → v1.2)

| Re-review finding | Change |
|---|---|
| N1 | §3b row n = 200, ρ_A = .2, R at f = .05 / .1 / .2 / .5 corrected to .067 / .046 / .029 / .042 (16, 11, 7 and 10 of 240, checked against the JSON) |
| N2 | Falsifier (v) corrected: at ρ_S = .05, m = .3, R reaches .8 at f = .5 (.96 at ρ_A = 0, .90 at ρ_A = .1) but not at ρ_A = .2 (.78); C needs f > .5 (.28 / .20 / .16 at f = .5). Checked against the JSON |
| N3 | §3c: "f = .5 or more at m = .3" qualified to ρ_S = .05 |
| N4 | The cause of the f = 0 size inflation relabelled INFERENCE and not isolated (§3b, finding 2) |
| N5 | §1 and §3d now give the control-mix Σq² (≈ .23 under ctrl_shift, ≈ .36 under the reviewer's concentrated shift; main PI .28) and the R = 40 SEs. The .10 at f = .2 is not distinguishable from nominal |
| N6 | "Near nominal on average" labelled INFERENCE in finding 3 |
| F1 (partial) | The Σq² condition is labelled INFERENCE (an approximate first-order heuristic) everywhere, and is no longer phrased as "only if" |

## Change log (v1 → v1.1, kept for history; the F1 entry is superseded by v1.2)

| Review finding | Change |
|---|---|
| F1 | **[SUPERSEDED by v1.2 F1-partial: the Σq² condition is INFERENCE, not "only if".]** v1.1 wording: Finding 4 and D2 reworded. The control's robustness to a marginal shift holds only if Σq²(control) ≤ Σq²(main). A concentrating shift inflates size (reviewer's computation). §6 and §8 extended |
| F2 | Timeline alignment across runs added as a pre-registration requirement for D1–D3 (§5) and as a limitation (§8) |
| F3 | Replicate-design power and cost claims qualified to n = 1975 (an upper bound). At n = 200 only one cell reaches .8 (finding 3, §3c, D1) |
| F4 | §3b now reports pooled size per ρ_A with SE, replacing the per-cell maxima. Chi-bar is stated invalid at the nuisance boundary and at f = 0. The parametric-bootstrap requirement is kept (D1) |
| F5 | The EXTENDS-first bias (R size .24–.28) added to §6 and §8, with the position-0 emission extension named as a possible fix |
| F6 | κ undetectability stated as exact only at κ = 1 and open for κ < 1 (§6) |
| F7 | "2×" lower bound corrected to 1×. first_bias range at α = .01 corrected to .06–.12. Heterogeneity is per object per run |
| F8 | The untested two-sample control alternative noted (finding 4, §8) |
| Answer 1 | Identifiability strengthened: m is unidentified under H0 in single runs, and single runs are not uninformative in general (§1, finding 2) |
| Answer 7 | Runtime cause recorded as the reviewer's inference: one pool-wide pause of about 6.5 h (§9) |

## 1. Models (unchanged from v1)
For each object there are tail positions j = 0..L−1 after FIRST. There are 6 classes with marginal PI = (.47, .15, .12, .10, .08, .08). L is uniform on 2..6 ("std") or 6..10 ("long").
- **(S) Source:** z₀ ~ PI. For j ≥ 1, z_j = z_{j−1} with probability ρ_S, otherwise a fresh PI draw.
- **(A) Agent, per independent run:** y₀ = z₀ with probability 1−m, otherwise a PI draw. For j ≥ 1, y_j = y_{j−1} with probability ρ_A; otherwise z_j with probability 1−m, else a PI draw.

**Identifiability:**
- **FACT (algebra; proved by the review).** With m = 0, (ρ_S = r, ρ_A = 0) and (ρ_S = 0, ρ_A = r) give the same single-run law.
- **FACT (from the review).**
  - (a) With ρ_S = 0 the single-run law does not depend on m, because a misclassified iid PI draw is still an iid PI draw. So m is unidentified under H0 in single runs.
  - (b) Single runs are *not* uninformative in general. Source dependence combined with agent habit or misclassification gives a non-Markov y, whereas a pure agent habit gives a Markov y. That is why the test at f = 0 has some power (e.g. .96 at ρ_S = .2, ρ_A = .2, m = 0).

**Misspecification cells:**
- `hetero`: ρ_A ~ Beta (mean ρ_A, concentration 2), drawn **per object per run**.
- `first_bias`: EXTENDS reported at j = 0 with probability .5.
- `kappa`: shared random numbers per position between the two replicate runs.
- `ctrl_shift`: 30 % of control-arm true classes redrawn from a revision-heavy marginal. The redraw marginal PI_REV has Σq² = .18; the resulting 70/30 control mix has Σq² ≈ .23, against .28 for PI.
- `ctrl_rho_A_mult`: control-arm ρ_A multiplied by ×0.5 or ×1.5.

## 2. Tests (unchanged; H0: ρ_S = 0, with ρ_A and m free)
- **F, frozen H1.** `P.t_h1`, `P.m0_h1` and `P.perm_p` on the main run, B = 99. It is exact at any B; power at α = .01 is conservative.
- **R, replicate design.** A second independent run on a fraction f of objects. The statistic is the hidden-Markov likelihood ratio, ρ_S = 0 vs ρ_S ≥ 0, with a chi-bar p = ½P(χ²₁ > LR). Setting f = 0 gives design (iii), single runs only.
- **C, agent-only control.** A fraction f is re-run with the source tail permuted. The statistic is a sign-flip test on Σ_o [e(main) − e(control)], where e = `t_h1` minus its exact M0 mean. It is exact under H0 *if* the agent kernel and the class marginal are the same in both arms.

Grid and replicate counts are as in v1: R = 50 at n = 1975 and 80 at n = 200.

## 3. Results (FACT unless marked; α = .05 unless marked)

**3a. Frozen H1 (unchanged).**
- At n = 1975, a pure agent habit (ρ_S = 0, ρ_A ≥ .1) gives rejection 1.00 in all 6 cells, at α = .05 and at α/5. The rate is invariant in m, by 1(a).
- Size at ρ_S = ρ_A = 0: .00 / .10 / .04 for m = 0 / .15 / .3.
- At ρ_S = .05, α/5: power 1.00 at m = 0 and .40 at m = .3.
- At n = 200, ρ_A = .1: .88–.90.

**3b. Size, pooled over m ∈ {0, .15, .3} per ρ_A, as k/N ± SE.**
- *Caveat.* Pooling over m is exact only for single runs, by 1(a). For pairs, the pooled figure is an average over m.
- *Why the format changed.* The v1 per-cell maxima were drawn from noisy R = 50 cells. They neither show inflation nor bound the supremum size.

| n | ρ_A | R, f = 0 | R, f = .05 / .1 / .2 / .5 | C, f = .05 / .1 / .2 / .5 |
|---|---|---|---|---|
| 1975 | 0 | 0/150 | .007 / .013 / .020 / .027 (SE ≤ .013) | .053 / .020 / .047 / .073 (SE ≤ .021) |
| 1975 | .1 | .080 ± .022 | .073 / .060 / .040 / .040 (SE ≤ .021) | .033 / .027 / .033 / .060 (SE ≤ .019) |
| 1975 | .2 | **.147 ± .029** | .047 / .060 / .080 / .040 (SE ≤ .022) | .040 / .027 / .020 / .027 (SE ≤ .016) |
| 200 | 0 | 0/240 | .029 / .033 / .037 / .046 (SE ≤ .013) | .008 / .029 / .062 / .033 (SE ≤ .016) |
| 200 | .1 | .029 ± .011 | .050 / .033 / .054 / .058 (SE ≤ .015) | .017 / .037 / .042 / .054 (SE ≤ .015) |
| 200 | .2 | .067 ± .016 | .067 / .046 / .029 / .042 (SE ≤ .016) | .029 / .037 / .042 / .033 (SE ≤ .013) |

- **α = .01, pooled.**
  - R at f ≥ .05: ≤ .027 at n = 1975 and ≤ .025 at n = 200.
  - C: ≤ .013.
  - R at f = 0: ≤ .021.
  - The single n = 200 cell at ρ_A = m = 0 reaches 6/80 at α = .01, which has probability ≈ .001 under a true .01.
- **The chi-bar p is invalid in two regimes:**
  - at the nuisance boundary (ρ_A = 0 and/or m → 0), as the 6/80 cell above shows;
  - at f = 0, where the likelihood-ratio test is non-regular (m unidentified under H0, plus a boundary). **INFERENCE:** the cause of the .147 at ρ_A = .2 is not isolated. m is unidentified at every ρ_A, yet the f = 0 size is 0/150 at ρ_A = 0.
- **INFERENCE.** For f ≥ .05 the pooled sizes are near nominal *on average* over the simulated nuisance values. This study does not establish a supremum size over the nuisance parameters.

**3c. Power and minimum f (all numbers as in v1).**
- **Minimum f at n = 1975** (an upper bound on the testable n):
  - Design R reaches power ≥ .8 at f = .05–.2 for ρ_S ≥ .05 when m ≤ .15. At ρ_S = .05 and m = .3 it needs f = .5, or more than .5 at ρ_A = .2.
  - Design C needs f = .2 to more than .5 at ρ_S = .1, and more than .5 at ρ_S = .05.
- **At n = 200,** R reaches .8 at ρ_S = .05 in one cell only (ρ_A = 0, m = 0, f = .1). C never reaches .8 at ρ_S ≤ .1.
- **f ratio, C vs R.** To reach equal power, C needs **from 1×** (e.g. ρ_S = .2, ρ_A = 0, m = 0: both reach .8 at f = .05) **to more than 10×** the f of R.

**3d. Misspecification (n = 1975; as in v1, with corrections)**
- **first_bias, ρ_S = 0:** R size .24 / .24 / .24 / .28 at f = .05 / .1 / .2 / .5 (α = .05); **.06–.12 at α = .01**.
- **κ = .5:** R .94–1.0. **κ = 1:** R 1.0, with fits ρ̂_S = .201, ρ̂_A = 0, m̂ = 0.
- **Control ρ_A ×0.5:** C .22 / .52 / .80 / 1.0. **Control ρ_A ×1.5:** C .00 (conservative).
- **hetero, ρ_S = 0:** R .00 at f ≥ .05, but .60 at f = 0. **hetero, ρ_S = .1:** R power .06 / .02 / .36 / 1.0.
- **ctrl_shift (Σq² ↓):**
  - At ρ_S = 0, C (excess statistic) .00–.06, while the raw t_h1 difference reaches up to .98.
  - At ρ_S = .1, C power falls from .22 / .32 / .52 / .70 to .08 / .22 / .24 / .38.
- **Reviewer's computation** (`check/conc_shift.py`; ρ_S = 0, ρ_A = .2, m = .15, 30 % redrawn from (.8, .04 × 5), so Σq² ↑; R = 40, α = .05). C size by shift:

  | Control-arm shift (control-mix Σq²; main PI .28) | f = .2 | f = .5 |
  |---|---|---|
  | Concentrated (≈ .36) | .10 (4/40, SE ≈ .05) | **.175** (7/40, SE ≈ .06) |
  | None (.28) | .025 | .025 |
  | ctrl_shift 70/30 mix with PI_REV (≈ .23; PI_REV itself .18) | 0 | 0 |

  The .10 at f = .2 cannot on its own be distinguished from nominal .05. Only .175 at f = .5 is clearly inflated, and it rests on a single check with R = 40.

## 4. Cost (unchanged arithmetic)
Each design adds f × 1,975 labels, about f × 394 batches: f = .05 → 99/20, .1 → 198/39, .2 → 395/79, .5 → 988/197. Running both costs 2f. Shuffled packets have an unmodelled preparation cost. **These f values assume n = 1975 testable objects (an upper bound); at smaller testable n the required f rises (§3c).**

## 5. Decision-rule options (for the human; no rule is recommended)
- **D0, H1 only.** Report "serial dependence present; source/agent unresolved". FACT 3a: a pure agent habit rejects H1 with probability ≈ 1 at n = 1975.
- **D1, replicate design.** "Source-attributable" only if R rejects. The claim is conditional on:
  - (a) independent runs;
  - (b) the (S)+(A) model, including the position-0 emission (see §6 for first_bias);
  - (c) a **parametric-bootstrap p**, not chi-bar (§3b).

  Its useful power at small f is shown only at n = 1975.
- **D2, control design.** "Source-attributable" only if C rejects. It is immune to κ. It is valid only if the agent's habit and class mix do not change on shuffled input **in the inflating direction**: repeating less, or a more concentrated class mix, e.g. defaulting to EXTENDS on incoherent input (reviewer's computation .10 / .175). **INFERENCE (an approximate first-order heuristic: excess ≈ ρ_A(1−Σq²)):** Σq²(control) > Σq²(main) indicates the inflating direction. It is not a proven boundary. It needs f ≥ .5 in most cells.
- **D3, both must reject.** DERIVED by the review from the reported rates: for any *single* simulated artefact, P(joint false rejection) ≤ min(R's rate, C's rate). Examples: κ = 1 → ≤ C's .02–.14; control ×0.5 → ≤ R's .02–.08. The bound gives no protection when κ and a control-habit shift occur together. D3's power is at most C's.
- **Pre-registration requirement for D1–D3: timeline alignment.** R and C compare position j across runs. Real runs may choose different timeline points or lengths. A rule must be fixed in advance:
  - either a fixed point set given to every run, or alignment by source document ID;
  - plus a rule for mismatches (exclude, truncate to the common set, or count as discordant), with its effect on size stated.
- **Under every option,** non-rejection reads "unresolved", never "agent artefact".

## 6. Falsifier
Each condition below threatens source/agent separation at S5 scale. (i)–(iv) would invalidate the named design. (v) leaves at most one design, R at f ≈ .5, with power ≥ .8 in the grid.
- **(i) Correlated replicate runs.**
  - At **κ = 1** (e.g. deterministic decoding with an identical prompt), R is fully wrong, and **exactly** undetectable from the pairs. The review proved that the pair law equals that of (ρ_S = r, 0, 0).
  - For **κ < 1**, detectability (e.g. by goodness of fit) is **open**. R's false-rejection rate at κ = .5 was still .94–1.0.
- **(ii) Agents change behaviour on shuffled input in the inflating direction** (repeating less, or concentrating the class mix). Then C is invalid.
- **(iii) Position-0 bias.** An EXTENDS-first bias inflates R's size to .24–.28 (α = .05). This is plausible given the ledger's "EXTENDS as agent default" observation. *Possible fix, untested:* give the model a separate position-0 emission.
- **(iv) Unalignable timelines.** Runs that cannot be aligned without a mismatch rule that itself biases size.
- **(v) Small effect under high misclassification.** At ρ_S = .05, m = .3 and n = 1975, R needs f = .5 (above .5 at ρ_A = .2: .96 / .90 / .78 at ρ_A = 0 / .1 / .2), and C needs f > .5 (.28 / .20 / .16 at f = .5). So only R at f ≈ .5 with ρ_A ≤ .1 reaches .8. ρ_S < .05 and m > .3 were not simulated. Smaller testable n raises the required f.

All of (i)–(iv) are properties of real agents or of the protocol, and none is tested here.

## 7. Findings
1. **FACT.** The frozen H1 is calibrated and powerful as the sensitivity study reported. It also rejects with power 1.0 under a pure agent habit at n = 1975, and misclassification attenuates it.
2. **FACT.** The single-run test (iii, f = 0) is unusable: pooled size .147 ± .029 at ρ_A = .2, and .60 under hetero. **INFERENCE:** the likelihood-ratio test is non-regular at f = 0 (m unidentified under H0, plus a boundary). The cause is not isolated. Single runs are not uninformative in general (1(b)).
3. **At n = 1975 (upper bound).** **INFERENCE:** within the model, R is near nominal on average. **FACT:** pooled size ≤ .08 at α = .05 for f ≥ .05, with a worst case of .080 ± .022, about 1.4 SE above .05. R is powerful: f = .05–.2 suffices for ρ_S ≥ .05 when m ≤ .15. At n = 200 only one cell reaches .8. Validity requires run independence, aligned timelines, a bootstrap p, and a model that matches the agent (3d, §6).
4. **FACT.** C is calibrated in-model and immune to κ.
   - **Marginal-shift robustness is direction-dependent.**
     - FACT: a less concentrated control mix (Σq² ≈ .23) gave size .00–.06 and lost power. Calling that size "conservative" is approximate (R = 50, SE up to ≈ .03).
     - Reviewer's computation: a more concentrated mix (Σq² ≈ .36) gave size .10 / .175 at f = .2 / .5 (R = 40; only .175 is clearly inflated).
     - INFERENCE (an approximate first-order heuristic, not a proven boundary): the inflating direction is Σq²(control) > Σq²(main).
   - The raw t_h1 difference is not robust even in the benign direction.
   - C needs 1× to more than 10× the f of R.
   - C's paired statistic discards the unpaired main objects. A two-sample permutation alternative, which is exact for iid objects, is **untested** and might need less f, so C's cost may be overstated.
5. **INFERENCE.** Neither design is valid against all simulated artefacts. The choice hinges on real-agent properties this study cannot supply: run correlation, behaviour on shuffled input (habit and class mix), position-0 bias, and timeline alignability.

## 8. Limitations
- **Synthetic agent habits may not resemble real agents.** Class-specific confusion is untested. The misclassification-to-PI choice is what makes m invisible under H0.
- **Timeline alignment** (F2): both designs assume position-aligned timelines across runs, with a shared mask and shared z_j. Real runs may differ in their points and lengths.
- **Size:** only the pooled mean is shown, not the supremum over nuisances. The chi-bar approximation is invalid at the boundary and at f = 0. No parametric bootstrap was run.
- **Untested artefacts:** the concentrating control shift was not in this study's grid (reviewer's computation only, R = 40). The position-0 fix and the two-sample control are untested.
- **Simulation settings:** R = 50/80; minimum f is a point estimate on a 4-level grid; frozen H1 at B = 99. PI, the timeline lengths and n are assumptions.
- **Post-hoc choices** are as listed in v1 §8.

## 9. Reproduction and integrity
`python3 -B -I p3_source_agent_v1.py [--quick]`, seed 20261011. The script and JSON are unchanged from v1:
- `p3_source_agent_v1.py` 1009d93e…dc207c
- `P3-SOURCE-AGENT-v1.json` bf414cc6…458a73

**Runtime.** v1 reported a wall time of ≈ 6.8 h. The review's INFERENCE: exactly 12 cells (the pool width) show about 23.7k s, so the whole pool paused once for ≈ 6.5 h, against ≈ 13 min of real compute. Per-cell seeds make the results unaffected.

**Determinism.** FACT (reviewer): two `--quick` reruns are identical to the stored quick JSON apart from timings. Determinism of the full run is INFERENCE from the same seeding.
