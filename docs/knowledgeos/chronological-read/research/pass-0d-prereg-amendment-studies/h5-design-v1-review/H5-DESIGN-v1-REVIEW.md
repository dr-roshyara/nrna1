# Review of H5-DESIGN-v1 (P1: exact vs approximate closure). Independent, read-only.

**VERDICT: REPAIR_REQUIRED.** The numbers hold up (reproducible, instrument unchanged, conservative size), but the study's wording of what the options mean does not. An H5 rejection under (b) shows strong pairwise dependence beyond the margins, not "approximate closure". Two claims the decision relies on, specificity and the H2 multiplicity effect, also go beyond the evidence. All repairs are text-only; no re-run is needed.

**Integrity checks.**
- All four sha256 values match the prompt. `prereg_v1.py` = `eb6291ab…a1f5` before and after this review.
- The script loads the instrument read-only by absolute path (`h5_design_v1.py:51-55`) and writes output next to itself (`:350`). I ran a copy in `h5-design-v1-review/`. `--quick` took 112 s with 0 mismatches. Its output is **byte-identical** to the stored quick JSON (numpy 2.5.0).
  The full JSON was not re-run. My probes are in `h5-design-v1-review/probe/probe.py`.

## Answers to questions 1–8
**1. Construct validity.**
- **The literal H5 cannot fail.** The implications valid in any binary context always define a closure operator (Armstrong / Moore family). The row intersection-closure is always a closure system.
- **The frozen test never tested closure.** It tests "more exact single-premise implications (support ≥ 3) than uniform matrices with the observed row and column sums produce" (`prereg_v1.py:96-102`).
- **No statistic tests closure properties.** None looks at multi-premise implications (A∧B⇒C), intersection-closure of the FOUND sets, transitivity of the implication graph, or a lattice or Guttman structure.
- **Loevinger H is an association measure.** H_ab = cov/(p_a(1−p_b)) is margin-normalised association. Approximate implications are not transitive and define no closure operator, so "approximate closure" is a misnomer.
- **H ≥ h₀ does not bound the violation rate.** The rate it admits is v/n_a = (1−h₀)(1−p_b), up to 25 % for a rare consequent at h₀ = 0.7.
- **Probe (mine; R = 60, B = 199, n = 1975).** I planted a rule a⇒b with only 80 % confidence. `loev_h0.7_s10_e10` rejects 1.00 at α = .05 and 0.98 at .01. `exact_s3` rejects 0.00.
- **What a rejection licenses:**
  - (a): more zero-violation pairs than the margins explain.
  - (b): more pairs (in practice ≥ 1) whose association is ≥ h₀ of its margin-bound maximum, in either direction, near-equivalences included.
  - Combine: either of the two.
- **No option licenses** "closure system", a rule mechanism, or a population-wide structure. With null T* ≈ 0 (e.g. `cells[4].stats.loev_h0.7_s10_e10.mean_T_null` = 0.001), every count behaves as an existence test.

**2. Definitions and implementation.**
- **Statistics:** correct (`:140-158`). v = n_a − n_ab. E = n_a(n−n_b)/n, which is Loevinger's directed index. Zero-E pairs are excluded via `NB<n` and `E≥max(e₀,1e-9)`, and H = h₀ counts.
- **Guards:** all eligibility depends only on column sums, so it is constant across curveball draws. The permutation claim is correct.
- **min-p (`:185-186`):** a valid single-step joint min-p.
- **e₀ = 10 blind spot:** it excludes rare⇒near-ceiling pairs by construction (n_a < 200 when p_b = 0.95, n = 1975). This is the pilot's own pattern.
- **e₀ and n:** e₀ is a count, so its stringency changes with n.
- **Curveball kernel (`:96-114`):** equals `m0_h5` on inspection (uniform ordered pair, then uniform k-subset).

**3. Type I error and Model 0.**
- **The curveball is the right Model 0** for "beyond row and column sums". It also gives specificity against row-sum-driven association, because a Rasch model is uniform given both margins.
- **Probe, Rasch σ = 3 (Model 0 true).** The observed T is 14.4 pairs with H ≥ 0.7, yet `loev_h0.7` rejects only 0.03 at .05 and 0.00 at .01. This is the only non-degenerate size evidence, and it supports calibration.
- **The study's own size cells are degenerate** (T* ≈ 0, max α/6 rejection 0.0067), as the study discloses.
- **The study's KS check is weak.** It was informative for one statistic only; the two sparse statistics have means 0.007 and 0.014.
- **My kernel check supports equality in law.** n = 200 with 3000 frozen vs 3000 vectorised draws. Over 45 co-occurrence means, max |z| = 2.31 and SD ratios are 0.965–1.031.
- **Inherited caveat:** all chains start from X_obs (not Besag–Clifford), so exactness depends on mixing in 5n steps.
- **min-p size:** ≤ 0.0067 at α/6 and ≤ 0.014 at .05. It is valid by construction but shown only in degenerate nulls.

**4. Power.**
- **The alternatives are the easiest case for a count statistic.** They plant 1–4 deterministic pairs into independent data. This is fair between (a) and (b), and ε = 0 is included.
- **They are not representative of S5.** The pilot had D = 12, not 10. Artefact dependence would make the nulls non-degenerate.
- **Specificity is effectively untested.** Under LATENT the observed `loev` T is 0.00 (`cells[57,58]`), so the alternative never produces a qualifier. My two-factor probe (σ = 3) was too weak to inform (0.05 at .05).
- **SE ≤ 0.05 at R = 100.** That suffices for exact ≈ 0 vs loev ≈ 1, and for CEIL 1 % with h₀ 0.7 vs 0.8 (0.56 vs 0.23). It does not suffice for CEIL 2 % (0.04 vs 0.00), the cell that drives the pre-stated score.
- **n-trend is sensible:** exact falls with n; loev with e₀ = 10 rises.

**5. Multiplicity.**
- **The Holm thresholds are correct** (`holm.m5/m6`).
- **"Every step of H1–H4 tightens" is wrong.** The last step stays at 0.05.
- **"Family stays 5" is only the worst case.** H2 and H3 may be UNTESTABLE (`prereg_v1.py:179-182`).
- **The claim "H2 power unchanged α/5 → α/6" holds only for the exact-binomial approximation.** I confirmed the critical values 22 and 63 there. The frozen H2 is Monte-Carlo with B = 999, and its power at α/5 → α/6 (my computation) is 0.080 → 0.066 (m = 30, π = 0.6), 0.388 → 0.348 (30, 0.7), 0.332 → 0.302 (100, 0.6) and 0.952 → 0.943 (100, 0.7).
- **H1 and H4 at α/6 were not simulated** (disclosed).

**6. Post-hoc choices and selection.**
- **The comparative conclusion survives:** (a) is blind to ε ≥ 0.5 %, and (b-i) is dominated.
- **The parameter recommendation does not:**
  - e₀ = 10 is the edge of a grid that was added post hoc.
  - h₀ ∈ [0.7, 0.8] was read off the same simulation.
  - The pre-stated score would pick h₀ = 0.7 on noise (0.04 vs 0.00).
  - h₀ fixes which ε counts as "approximate" for each p_b (H = 1 − ε/(1−p_b)). That is a construct choice, not an estimated optimum.
- **The tie-break bug is confirmed.** `max()` (`:300`) returns the first tie, `loev_h0.7_s3_e5`. `best_per_family` (`:296`) gives `loev_h0.7_s30_e10`. F1–F3 are unaffected.
- **F2 and F3 are weak.** F2 is one easy cell; F3 is vacuous (LATENT T = 0).
- **Net:** the post-hoc choices undermine the presentation and the parameter support, not the core comparison.

**7. Reproducibility.**
- Deterministic: one SeedSequence per (cell, rep), and replicates are sorted.
- The quick run reproduces byte-identically.
- The prereg is imported unchanged, with 0 cross-check mismatches against `P.implications`.
- The full run was re-run by no one.

**8. Scope and provenance.**
- Everything is synthetic: no corpus or S5 path is read, and only `PREREG` is opened.
- FACT labels hold, apart from the slips in F-9.
- Several INFERENCE claims overreach: F-1, F-3, F-5, F-8.

## Findings
- **F-1 MAJOR, construct.**
  - Problem: (b-sub) and (b-combine) are described as "approximate closure" and "exact or approximate closure" (`.md:112,114`). Neither tests a closure system. Loev admits 80 %-confidence rules and near-equivalences.
  - Repair: restate each option's reading as in Q1, and rename H5′ "excess strong pairwise implication-type dependence (H ≥ h₀) beyond the margins". Note that the frozen H5 also tests only single-premise exact implications.
- **F-2 MAJOR, decision input.**
  - Problem: H5 as worded is trivially true, so P1 cannot be settled by choosing a statistic alone.
  - Repair: list "fix what H5 claims" in Options as a prerequisite.
- **F-3 MAJOR, overclaim.**
  - Problem: "does not respond to latent-class association" (`.md:100`) and "F3 not triggered" are vacuous, because the observed loev T = 0 under LATENT.
  - Repair: downgrade to "untested against association reaching H ≥ h₀". Attribute specificity against row-sum association to Model 0 (Rasch argument). Mark dependence on several latent dimensions or artefacts as untested.
- **F-4 MAJOR, fact error.**
  - Problem: "H2 power unchanged" holds only for the binomial approximation. The frozen test loses 0.01–0.04.
  - Repair: replace the sentence. Fix "every step tightens", and qualify "family stays 5" as the worst case.
- **F-5 MAJOR, post-hoc parameters.**
  - Problem: "values supported by this study" (`.md:121`). The values were tuned on the generators, and e₀ sits at the grid edge.
  - Repair: label them descriptive and post-hoc, show the violation rate each h₀ admits as a function of p_b, and leave h₀ to the human.
- **F-6 MINOR, existence-test behaviour.**
  - Problem: one qualifying pair rejects H5.
  - Repair: recommend pre-registering an effect size (number and list of qualifying pairs, with BH, as the ledger already asks).
- **F-7 MINOR, tie-break.**
  - Problem: `falsifier.selected` ≠ `best_per_family`.
  - Repair: fix the bug or drop `selected`.
- **F-8 MINOR, overclaim for (a).**
  - Problem: Finding 1 says (a) "detects exact closure … power 1.0". In RARE at ε = 0, exact power is 0.09 (k = 1) and 0.50 (k = 2) (`cells[19,24]`).
  - Repair: restrict the claim to BASE and CEIL.
- **F-9 INFO, slips.** "49 candidate variants" = 48 + `exact_s3`. The maximum s₀ effect is 0.05, not 0.04 (`cells[25]`, h0.9 e0). "Power equal to loev" while quoting a 0.11 difference. h0.7 BASE at ε = 0 is 0.97, not 1.00.
- **F-10 INFO, inherited.**
  - Chains start from X_obs, and the study's own KS kernel check had low power.
  - My co-occurrence check closes the kernel question. No repair needed.

## What the human must know before the P1 decision
1. **Facts.** The frozen exact test has power ≈ 0 for near-implications at n ≈ 1975. The Loevinger count has high power against planted pairs, with conservative size. Both are reproducible on the unchanged instrument.
2. **No option tests "a closure system".**
   - (a) tests excess exact pairwise implications.
   - (b) tests excess strong margin-normalised pairwise dependence, including rules that fail in 20–25 % of cases.
   - Decide first what H5 is meant to claim. That is a wording decision, not a statistical one.
3. **A (b)-rejection on real data is likely and weakly informative.**
   - One strong pair suffices.
   - Model 0 removes only the dependence that the margins explain, so reconstruction-template artefacts would also reject.
   - Pre-register an effect size and an artefact check (ledger: "reconstruction-artifact models").
4. **h₀ defines "approximate".** It is not an estimated optimum. Choose it from the violation rate you will accept as an implication.
5. **Cost of adding a test.** Adding H5′ lowers H1–H4 power slightly at α/6 (H2: −0.01 to −0.04 under the frozen test). Combine and substitute keep the worst-case family at 5.
6. **Freeze before S5.** Whatever is chosen must be frozen (statistic, h₀, s₀, e₀, D and the dimension list, B = 999) before any S5 data exist. This review decides nothing.
