# Independent review: P3-SOURCE-AGENT-v1 (exploratory; read-only; decides nothing)

**VERDICT: PASS_WITH_LIMITATIONS.** Every reported number I checked matches the JSON, the run is deterministic, and the core logic holds (H1 cannot separate source from agent; the replicate LRT is roughly nominal in-model; the failure modes are real). But three statements go further than the evidence: finding 4 ("control robust to a marginal shift"), finding 3 (leaves out that it holds only at n = 1975), and the D1/D2 operational claims (silent on aligning positions across runs). The text needs those repairs before the human relies on it.

Integrity: all four sha256 match the brief. prereg_v1.py = eb6291ab… and is unchanged; the script also asserts this (py:47-50). Own compute: about 7 min, in p3-source-agent-v1-review/ only.

## Answers
**1. Model and identifiability.** The model is well defined (py:69-100; md:7-9). **The claim is proved.** Take m = 0. Under (ρ_S=r, ρ_A=0), y = z, a chain with y_j = y_{j-1} w.p. r, else a fresh PI draw. Under (ρ_S=0, ρ_A=r), z is iid PI, so y_j = y_{j-1} w.p. r, else z_j. That z_j is a fresh PI draw independent of y_{<j}, and y_0 ~ PI. Same initial law and same kernel, so same law. Two stronger facts the study does not state:
- (a) With ρ_S = 0 the single-run law does not depend on m at all, because a misclassified iid PI draw is still an iid PI draw. So m is unidentified under H0 in single runs. That is a Davies-type irregularity, and it explains the f = 0 size failure better than "unidentified at m = 0".
- (b) Single runs are not uninformative in general. A source chain plus agent habit (or misclassification) is non-Markov, while a pure agent habit is Markov. That is why R at f = 0 has power, e.g. .96 at (.2, .2, 0) in the JSON.

**2. Frozen H1.** Used correctly. t_h1 counts equal adjacent pairs in s[1:], and m0_h1 shuffles s[1:] (prereg:38-48). The P3 sequences are [FIRST] + tail, with tail length 2–6, i.e. ≥ 3-point timelines (py:103-104). Power 1.0 under a pure agent habit is sound and expected. Each pair's equality probability rises by ρ_A(1−ΣPI²) = .072 at ρ_A = .1. Over ≈ 5,900 pairs that is about 425 excess runs against a null SD of about 35, so z ≈ 12. The result is invariant in m because of 1(a), which fits "1.00 in all 6 cells". It is an n = 1975 result; at n = 200 the rate is .88–.90 (md:35). B = 99 is valid (an exact permutation test at any B) and only makes power at α = .01 conservative, as stated (md:123).

**3. Replicate LRT.**
- **Specification.** The emission is P(y_j | y_{j-1}, z_j) = ρ_A·1[y_j=y_{j-1}] + (1−ρ_A)(m·PI(y_j) + (1−m)·1[y_j=z_j]). Runs are conditionally independent given z. The forward recursion over z is correct and the masks are handled (py:127-144). The chi-bar p = ½P(χ²₁ > LR) is right for one boundary parameter with interior, identified nuisances (py:168).
- **Boundary.** It is not valid at the nuisance boundary (ρ_A = 0 and/or m → 1e-4) or at f = 0 (m unidentified, 1(a)). The data confirm this:
  - f = 0, ρ_A = .2: pooled 22/150 = .147 (SE .03). That is genuine inflation, not noise. The three m-cells share one law, so they are 150 draws of the same law.
  - n = 200 at ρ_A = m = 0, α = .01: 6/80 (P ≈ .001 under .01).
- **Size claim.** Pooled over the 9 null cells (pooled SE ≈ .010), the n = 1975 means for f ≥ .05 are .036–.047. So "near nominal on average" is credible. The per-cell "≤ .10" maxima come from 36 noisy rates (one cell at 5/50 is unremarkable at a true .05), so they neither show inflation nor bound the true maximum size. A pre-registered size needs the sup over nuisances, and R = 50 cannot deliver that. The parametric bootstrap the study proposes (md:96) is the right repair.
- **κ.** Correctly modelled as shared uniforms per position (py:87-90). **At κ = 1 undetectability is exact.** The pair law under (0, r, m, κ=1) is y1 = y2 = Markov(r), which equals the pair law under (r, 0, 0). The fits agree (ρ̂_S = .201, ρ̂_A = 0, m̂ = 0). For κ = .5 (ρ̂ = (.113, .115, .064)) the md's "cannot themselves detect this" (md:106) is unproven; a goodness-of-fit check might detect it. Phrase it as exact at κ = 1, open for κ < 1.

**4. Agent-only control.**
- **Validity.** Under H0, (z, πz) is exchangeable for iid z and a uniform π. With the same agent kernel in both arms, D_o is symmetric and independent across objects, so the sign-flip test is exact. The subtraction Σc_k(c_k−1)/L is the exact M0 mean: (L−1)·Σc_k(c_k−1)/(L(L−1)) (py:173-179). Correct.
- **Marginal adjustment (incomplete).** The adjustment removes chance coincidences, but not the dependence of the habit's visibility on the marginal: excess per pair ≈ ρ_A(1−Σq²). The simulated shift (PI_REV, Σq² = .18 against .28) only makes the test conservative. It also costs power, from .22/.32/.52/.70 to .08/.22/.24/.38 at ρ_S = .1. A shift toward a more concentrated control marginal inflates size. **Reviewer simulation** (check/conc_shift.py; ρ_S = 0, ρ_A = .2, m = .15, 30 % redrawn from (.8, .04×5), R = 40, α = .05):
  - concentrated shift: .10 at f = .2 and .175 at f = .5;
  - no shift: .025 / .025;
  - PI_REV: 0 / 0.

  An agent that defaults to EXTENDS on incoherent input is plausible: the ledger already flags EXTENDS as a possible "agent default class".
- **"Repeats less on shuffled input".** Correctly characterised: false positives .22–1.0, and the ×1.5 case is conservative (md:77-78).

**5. Cost and power.** The arithmetic is correct: 1975/394 = 5.013 labels per batch, giving 99/20, 198/39, 395/79 and 988/197. All §3c entries and minimum-f entries match the JSON. Three issues:
- The headline "f = .05–.2 suffices" (md:115) holds only at n = 1975, which is an upper bound on the testable n. At n = 200, R reaches .8 in one cell only (md:63).
- "C needs 2× to >10× the f of R" (md:116) is wrong at the low end: at ρ_S = .2, ρ_A = 0, m = 0 both reach .8 at f = .05 (1×).
- C's paired statistic discards the n−k unpaired main objects. A two-sample permutation test, which is exact for iid objects, might need less f. That option is untested, so C's cost may be overstated.

**6. D0–D3.** D0 is right ("H1 alone licenses no source claim"). "Non-rejection reads unresolved" is right: R loses power under heterogeneity (.06/.02 at f ≤ .1) and C is weak. D3 is honestly labelled INFERENCE, and the claim could be strengthened. For each single artefact, P(joint) ≤ min(marginals), which is DERIVED from the reported rates: e.g. κ = 1 gives ≤ C's .02–.14, and control ×0.5 gives ≤ R's .02–.08. It gives no protection when κ and a control habit shift occur together, which is plausible for one real agent. D3's power is at most C's.

**7. Post-hoc choices, runtime, determinism.** The choices are flagged (md:125), and none changes a headline conclusion. Notes:
- The misclassification-to-PI choice is what makes m invisible under H0 (1a). Class-specific confusion is untested.
- "Hetero per run" (md:11) is actually per object per run (py:210).
- The first_bias α = .01 range is .06–.12, not .08–.12 (md:73).
- **Runtime.** Exactly 12 cells, equal to the pool width, report secs = 23,696–23,891, while all the others are about 40–200 s. Non-stalled CPU time is about 9,416 s, roughly 13 min over 12 workers. That pattern indicates one ≈ 6.5 h pause of the whole pool (suspend), not compute. With per-cell seeds the results are unaffected.
- **Determinism (FACT).** I ran `--quick` twice on copies (runA, runB). The two outputs are identical apart from timings, and they are also identical to the stored quick JSON. So the two budget edits touched only full-run parameters. The full run was not re-executed; its determinism is INFERENCE from the same seeding.

**8. Scope and labels.** Synthetic-only is stated prominently (md:3), and so is "synthetic agent habits may not resemble real agents" (md:120). The FACT labels are accurate for the simulated numbers, but findings 3 and 4 generalise past them (see above).

## Findings (severity; smallest repair)
1. **MAJOR: control "robust to a control marginal shift" (md:116, 98) is direction-dependent.** It holds only for shifts toward a less concentrated marginal, and the reviewer simulation shows inflation in the opposite direction. *Repair:* reword finding 4 and D2. Add an "EXTENDS-heavy shift" cell, or state the condition Σq²(control) ≤ Σq²(main).
2. **MAJOR (operational): the replicate and control designs assume position-aligned timelines across runs** (a shared mask and a shared z_j). Real independent runs may choose different timeline points or lengths. This is not mentioned anywhere. *Repair:* add it to §5/§6 as a pre-registration requirement (a fixed point set or an alignment rule by source ID, plus a rule for handling mismatches) and as a limitation.
3. **MODERATE: finding 3 and the D1 cost appeal omit the n condition.** *Repair:* append "at n = 1975 (upper bound); at n = 200 only one cell reaches .8".
4. **MODERATE: chi-bar p is invalid at the nuisance boundary and at f = 0 (m unidentified under H0).** The size evidence is pooled-mean only. *Repair:* keep D1's parametric-bootstrap requirement, and report pooled per-ρ_A size with its SE rather than the max over noisy cells.
5. **MODERATE: first_bias inflates R's size to .24–.28.** It is absent from the §6 falsifier, yet it is plausible given the ledger's EXTENDS observations, and it is repairable by modelling a separate position-0 emission. *Repair:* name it in §6 and note this model extension.
6. **MINOR: κ undetectability is exact only at κ = 1** (md:106). *Repair:* say so.
7. **MINOR:** the "2×" lower bound (should be 1×), the first_bias α = .01 range (.06–.12), and "per run" heterogeneity (actually per object per run). *Repair:* text edits.
8. **MINOR: C's paired statistic may understate the power achievable at a given f.** *Repair:* state it as an untested design alternative.

## What the human must know before deciding P3
- What survives: H1 alone cannot attribute serial dependence to the source; in this model a pure agent habit rejects H1 with near certainty at S5 scale. Single-run tests (iii) are unusable.
- R (replicates) is the only design with useful power at small f. It is valid only if runs are truly independent (κ = 1, e.g. deterministic decoding with an identical prompt, makes it fully wrong and undetectably so), positions are aligned, and the p-value comes from a parametric bootstrap.
- C (shuffled control) is κ-immune, but it is valid only if the agent's habit and class mix do not change on shuffled input in the inflating direction (repeating less, or concentrating on one class). It needs about f ≥ .5.
- Each of these validity conditions is a property of real agents, and this study cannot test any of them. The minimum f values hold at n = 1975, which is an upper bound. Under any rule, non-rejection means "unresolved".
- The study recommends no rule, and nothing in this review supplies one.

Reviewer artefacts (in p3-source-agent-v1-review/): runA/ and runB/ (quick reruns: copies plus outputs), check/conc_shift.py.
