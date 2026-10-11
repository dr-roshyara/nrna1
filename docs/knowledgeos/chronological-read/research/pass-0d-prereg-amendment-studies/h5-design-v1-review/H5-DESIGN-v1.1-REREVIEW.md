# Re-review of H5-DESIGN-v1.1 (text repair of v1). Independent, read-only.

**VERDICT: PASS_WITH_LIMITATIONS.** All five MAJOR findings are resolved and the new tables and figures are arithmetically correct. What remains is three MINOR scope or wording issues (N-1 to N-3) and the limitations the study inherits. None of them changes what P1 depends on.

**Integrity checks.**
- `H5-DESIGN-v1.1.md` = `ae3c9647…97f5`, matching the value in the request.
- These are unchanged from the original review: `h5_design_v1.py` `e88d7a0b…`, `H5-DESIGN-v1.json` `e2c664a4…`, `H5-DESIGN-v1.quick.json` `d6df36b4…`, `H5-DESIGN-v1.md` `eacd3802…`, and `prereg_v1.py` `eb6291ab…a1f5`.
- I re-checked every new number in v1.1 against the full JSON or my own computations. I modified nothing.

## Per-finding status
| Finding | Status | Evidence in v1.1 |
|---|---|---|
| F-1 construct (MAJOR) | RESOLVED | Title (l.1), l.30, l.107, l.109; each option states what a rejection licenses (l.116–125); H5′ renamed (l.118). |
| F-2 wording first (MAJOR) | RESOLVED | Option 1 (l.114). |
| F-3 specificity (MAJOR) | RESOLVED | l.78–81, l.143: LATENT check is uninformative, F3 vacuous, Model 0 credited only for row-sum association, untested cases named. |
| F-4 H2 / Holm (MAJOR) | RESOLVED | l.103: MC figures match my computation, and the binomial artefact is named. l.119: steps 1–5 tighten, last stays 0.05 (correct for m = 6 vs 5). l.123, l.125: "at most 5 (worst case)". |
| F-5 post-hoc parameters (MAJOR) | RESOLVED | l.131–139: construct choice, "descriptive and post-hoc … not a recommendation"; l.94 notes the grid edge. Table omits the worst case: see N-1. |
| F-6 effect size (MINOR) | RESOLVED | l.111; l.127–130 (effect size, artefact check, freeze list). |
| F-7 tie-break (MINOR) | PARTIAL (acceptable) | l.99, l.162 disclose the defect and name the pre-stated value. The JSON still carries it, as allowed for a text-only repair. |
| F-8 (a) in RARE (MINOR) | RESOLVED | l.62 (new RARE 0 row, matches `cells[19]`), l.74, l.108. |
| F-9 slips (INFO) | RESOLVED | l.50 (48 + `exact_s3`), l.91 (0.05), l.57 (0.97), l.126 ("within 0.11"). |
| F-10 kernel (INFO) | RESOLVED | l.23, l.147. |

**Spot checks of the repaired content.**
- **Admitted-rate table (l.133–137).** (1−h₀)(1−p_b) gives 15/10, 6/4 and 1.5/1 %. All correct.
- **H2 figures (l.103).** They equal my Monte-Carlo computation exactly (0.080→0.066, 0.388→0.348, 0.332→0.302, 0.952→0.943).
- **Holm steps (l.102, l.119).** Correct.
- **Other quoted figures.** The RARE k = 2 exact value of 0.50, BASE k = 4 at 0.42 / 0.06 / 0.00, and the Rasch probe (T 14.4, 0.03) all match.

## New findings
- **N-1 MINOR: the admitted-rate table leaves out the worst case.**
  - It shows only p_b ≥ 0.5.
  - With a rare consequent the admitted violation rate is largest: p_b = 0.15 gives 25.5 % (h₀ 0.7) and 17 % (h₀ 0.8).
  - This is the regime of the 80 %-confidence probe the document cites (l.109).
  - A reader of the table alone will underestimate how permissive h₀ is.
  - Smallest repair: add a p_b = 0.15 row.
- **N-2 MINOR: two claims are stated for "loev" in general but hold only for the e₀ = 10 variants (carried over from v1; I missed them in the first review).**
  - **l.104, α/5 vs α/6 differs by ≤ 0.05.** True for h0.7 e10 (max 0.05) and h0.8 e10 (0.01). For loev in general the maximum is 0.13 (`loev_h0.9_s3_e0`, `cells[26]`). The h0.7 and h0.8 variants with e₀ ∈ {0, 5} reach 0.10–0.12.
  - **l.126, min-p within 0.11 of loev.** True for h0.7 e10 (0.11) and h0.8 e10 (0.01). With e₀ = 5 the gap reaches 0.37 (`loev_h0.7_s3_e5`, `cells[34]`); with e₀ = 0 and h0.8 it reaches 0.14.
  - Smallest repair: write "for h₀ ∈ {0.7, 0.8}, e₀ = 10" in both places.
- **N-3 MINOR: the null reading for (a) reads as evidence of absence (l.117; also in v1).**
  - The text says a null means "no excess of exact pairwise implications".
  - Exact-test power is only 0.09 for a planted exact implication with a rare antecedent (l.62).
  - Smallest repair: write "no evidence of an excess … (low power for rare antecedents)".
- **INFO: the reviewer probes cited in v1.1 (l.23, l.51, l.79) give no Monte-Carlo budget.**
  - The Rasch probe used R = 60, B = 199, so its rejection rate of 0.03 has SE ≈ 0.02.
  - It is supporting evidence of calibration, not a demonstration.

## Limitations the human must carry into the P1 decision
1. **No option tests "a closure system".** P1 begins by rewording H5 (l.114). Every candidate tests a pairwise, single-premise property.
2. **A (b)-rejection is an existence test.** It is likely on real data, and reconstruction artefacts would also produce it. It is informative only together with the pre-registered effect size and artefact check (l.127–130).
3. **h₀ defines what counts as "implication-type".** At h₀ = 0.7 it admits up to ~25 % violations when the consequent is rare (N-1). It must be chosen as a construct decision, not read off this simulation.
4. **Specificity against dependence that is not driven by row sums is untested.** This covers multi-dimensional latent structure and artefacts. Size is shown only in degenerate nulls, plus one small probe (R = 60).
5. **The evidence is narrow.**
   - It is synthetic: D = 10, deterministic plants, three profiles, R = 100 for power.
   - The full run was never re-run by anyone.
   - Adding H5′ costs H2 0.01–0.04 power; H1 and H4 at α/6 were not simulated.
6. **Timing.** Any choice is valid only if frozen before S5 data exist. This review decides nothing.
