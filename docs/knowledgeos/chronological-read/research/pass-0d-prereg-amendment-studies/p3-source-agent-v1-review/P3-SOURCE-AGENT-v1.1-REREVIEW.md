# Re-review: P3-SOURCE-AGENT-v1.1 (text-only repair; read-only; decides nothing)

**VERDICT: PASS_WITH_LIMITATIONS.** All 8 findings are addressed. 7 are resolved and 1 is partial. My recomputation reproduces the pooled sizes in §3b except one misaligned row. Two errors remain to fix, both text-only: falsifier (v) misstates the power at m = .3, and that wrong statement was already in v1. Two causal or approximate statements are labelled stronger than the evidence supports. None of this changes what the human must decide.

**Integrity:** v1.1 sha256 is 0e51b9a3…270b578, matching the brief. The v1 md, the script, the JSON and the quick JSON still match their original sha256 values. prereg_v1.py is unchanged (eb6291ab…). For this pass I ran only an arithmetic check on the stored JSON.

## Per-finding status
| F | Status | Evidence (v1.1 line) |
|---|---|---|
| 1 Control marginal shift | PARTIAL | Rewording and my numbers are correctly attributed (L96-102, 115, 139). The condition "Σq²(control) ≤ Σq²(main)" is my first-order heuristic, excess ≈ ρ_A(1−Σq²), not a proven boundary. L14 states it as "only if" and L139 as "when", i.e. once as necessary and once as sufficient. It should read as INFERENCE (approximate). |
| 2 Timeline alignment | RESOLVED | L117-119, L129, L147 |
| 3 n condition | RESOLVED | L105, L114, L137, L85 |
| 4 Pooled size and chi-bar | RESOLVED (one row wrong, N1) | L58-79, L112, L148 |
| 5 first_bias | RESOLVED | L89, L111, L128, L149 |
| 6 κ < 1 | RESOLVED | L125-126 |
| 7 Text corrections | RESOLVED | 1×: L86, L141. .06–.12: L89. Per object per run: L37 |
| 8 Two-sample control | RESOLVED | L142, L149 |

**Spot-check of §3b** (k = Σ round(rate·R) per cell; N = 150 or 240; SE = √(p(1−p)/N)):
- Every entry matches except the one in N1. All the SE bounds hold.
- The α = .01 bounds also hold: ≤ .027 at n = 1975 (4/150), ≤ .025 at n = 200 (6/240), C ≤ .013, and f = 0 ≤ .021 (5/240).
- Attribution of my numbers is correct: conc_shift (R = 40), the quick reruns, the 6.5 h pause labelled INFERENCE, the D3 bound labelled DERIVED, and the κ = 1 proof.

## New findings (severity; smallest repair)
1. **MINOR (error): the §3b row for n = 200, ρ_A = .2, R at f = .05 / .1 / .2 / .5 is misaligned (L69).**
   - The JSON gives 16/240 = .067, 11/240 = .046, 7/240 = .029 and 10/240 = .042.
   - v1.1 prints ".067 / .067 / .046 / .029", which repeats the f = 0 value and drops f = .5.
   - *Repair:* use ".067 / .046 / .029 / .042".
2. **MODERATE (error, inherited from v1 md:108-110, which I missed in the first review): falsifier (v) (L130) is wrong.**
   - It says that at ρ_S ≤ .05, m ≥ .3 "no grid design reaches .8 at f ≤ .5, even at n = 1975". In fact R at f = .5 reaches .96 (ρ_A = 0) and .90 (ρ_A = .1); only ρ_A = .2 stays below, at .78.
   - The statement also contradicts L83 ("f = .5 or more at m = .3").
   - *Repair:* "R needs f = .5 (above .5 at ρ_A = .2), and C needs f > .5."
3. **MINOR (scope): L83 reads as if "f = .5 or more at m = .3" holds for every ρ_S ≥ .05.** At ρ_S = .1 and .2 with m = .3, R reaches .8 at f = .05–.2. *Repair:* qualify it as "at ρ_S = .05".
4. **MODERATE (label, partly my own overstatement): the cause of the f = 0 size inflation is labelled FACT (L78, L136).**
   - L136 says "The cause is that m is unidentified under H0". But m is unidentified at every ρ_A, yet the f = 0 size is 0/150 at ρ_A = 0 and .147 at ρ_A = .2.
   - So m-unidentifiability alone does not explain the pattern. My review's "explains better" overstated it.
   - *Repair:* "INFERENCE: the LRT is non-regular at f = 0 (m unidentified under H0, plus a boundary); the cause is not isolated."
5. **MINOR (precision): the Σq² values need clarifying.**
   - The .18 at L40 is the Σq² of the redraw marginal (PI_REV), not of the control mix. The 70/30 control mix has Σq² ≈ .23 under ctrl_shift and ≈ .36 under my concentrated shift; main PI is .28.
   - My .10 at f = .2 (4/40, SE ≈ .05) cannot on its own be distinguished from nominal; only .175 (7/40) is clearly inflated.
   - *Repair:* state the mixture Σq² and the R = 40 SE next to the table.
6. **NOTE:** the pooled R size of 12/150 = .080 ± .022 (n = 1975, ρ_A = .2, f = .2) is about 1.4 SE above .05. "Near nominal on average" is fair only as INFERENCE (L79). L137 labels the same claim FACT. *Repair:* label it INFERENCE at L137.

## Limitations the human must carry into the P3 decision
- **Everything is synthetic.** None of the validity conditions has been tested on real agents: run independence (κ), position-0 bias, behaviour on shuffled input (repeating less, or concentrating the class mix), and whether timelines can be aligned.
- **R** has useful power at small f only at n = 1975, which is an upper bound on the testable n. It needs aligned timelines and a parametric-bootstrap p, and the bootstrap has not been run. Size is shown only as an average over the simulated nuisances; there is no supremum. At κ = 1, R fails exactly and undetectably.
- **C** is immune to κ but needs about f ≥ .5. Its validity condition on the class mix is an approximation, and the concentrating-shift evidence is a single R = 40 reviewer check.
- **D3's** protection is a bound for single artefacts only.
- **Under any rule, non-rejection means "unresolved".** Neither the study nor this review recommends a rule.
