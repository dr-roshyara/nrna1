# Independent review: P2-TESTABILITY-v1 (H2/H3 testability, verdict-rule options)

**Reviewer:** independent, read-only. Decides nothing. **Inputs verified:** sha256 of `p2_testability_v1.py` (5310…b846), `P2-TESTABILITY-v1.json` (99d4…ec50), `P2-TESTABILITY-v1.md` (d260…6575) and frozen `prereg_v1.py` (eb62…1f5) all match. Originals untouched; the only writes are in `p2-testability-v1-review/` (run1/, run2/, this file).

## VERDICT: REPAIR_REQUIRED
The core facts hold: the frozen-test mechanics, the H2 power and UMP numbers, the shortcuts, the X1 counterexample and determinism. But four decision-relevant statements are wrong or under-qualified: the VAC threshold, R3's "OPEN" rate, the conditioning argument for variable-family rules, and the H3 outcome reading. All can be fixed in the text without recomputing.

## Answers
**1. Frozen tests (most consequential): CORRECT.**
- H2: T = number of forward relations (`prereg_v1.py:119-120`). Null = iid Bernoulli(½) orientation (`:123-124`). Upper tail via `perm_p` (`:33-34`). Undated and tied relations are excluded (`:177`). Guard: m < 5 → UNTESTABLE (`:179`).
- H3: T = ⌊#ordered reciprocal pairs/2⌋ + ⌊#directed triangles/3⌋ (`:52-59`). It counts 2- and 3-cycles only, so 4- and 5-cycles give T = 0. Self-loop arithmetic gives T = 0 for one self-loop and T = 1 for two (JSON `H3.quirks`; I re-derived both by hand).
- H3 null: degree-preserving swaps, 10·E attempts. Each draw restarts from the observed graph and never creates self-loops (`:62-73`). Upper tail. Guard: fewer than 10 internal edges (`:154`).
- Hence T = 0 ⇒ p = 1 exactly, and REJ can only mean "more short cycles than M0": the test is evidence against H3 and never for it. This is the most important correct finding of the study.
- Not stated by the study: the frozen H2 statistic tests only a forward share > ½. Nothing in the frozen instrument tests the "acyclic" half of the ledger's H2 wording (`RESEARCH-LEDGER.md:15`).

**2. H2 power: CORRECT.**
- Independent recomputation of Σ_t P_π(T=t)·P(Bin(999, q_t) ≤ k_a) (my own code) gave: m=30, π=.8 → .8394; m=28 → .8054 and m=27 → .7804; m=66, π=.7 → .8067 and m=65 → .7987; m=262, π=.6 → .8017 and m=261 → .7999 (knife-edge); m=10 size → .0046; m=42 at α → .817 and m=41 → .785. All equal the JSON (`H2.power_frozen_exact`, `H2.min_m`).
- UMP randomized bounds at α: I get 16/37/153; at α/5 I get 61 for π=.7 (JSON `m_UMP_randomized_bound`). The Neyman–Pearson derivation (`p2_testability_v1.py:107-115`) is correct, and the bound is valid for any level-α test of π = ½ against π > ½.
- Small error: the claim "every validation point within 2 SE" is false by the reported SE. At m=30, π=.5, α/3, sim .004 vs exact .0093 is 2.6 reported SE (1.75 SE if the SE is taken at the exact value). This is harmless.

**3. H3: the shortcuts are sound; the vacuity reading is not.**
- p = 1 at T = 0 is exact (every T* ≥ 0). Stopping once K > 49 = kmax(.05) cannot change any decision at a level ≤ α (`:226-238`).
- The shortcuts skip RNG draws, so they are equivalent in distribution, not seed-identical to `run()`.
- μ_deg = λ²/2 + λ³/3 with λ = Σd⁺d⁻/E is the standard configuration-model short-cycle mean. The JSON confirms exp(−μ) ≈ P0(T*=0) for `er` graphs. But μ_deg approximates P0(T*=0), not P0(acyclic), and the two diverge in dense cells: at (200,100,er), .213 vs .054. So μ_deg is not an orbit-only proxy for the study's own VAC criterion.
- DAG-start and null-start diagnostics agree closely in every cell. This suggests the 10·E chain mixes adequately for these diagnostics.
- "Acyclic is what the null predicts" is computed correctly as a statement that P0(acyclic) ≥ .05 in all cells except two dense skewed ones (.022, .001). It is wrongly turned into "VAC" (see F1).

**4. Error control: PARTLY VALID.**
- X1 is a correct counterexample. My analytic approximation at q = .01 gives FWER ≈ .054 and P(rej | kept) ≈ .70; the JSON reports .0535 and .70. The mechanism is that dropping p = 1 hypotheses shrinks the Holm multiplier.
- X2 is called a counterexample but is never shown to exceed α (max .0461, pool A, λ=15).
- The general argument has an unstated premise (F3). For R1/R2/R2b the family is random. Each p must stay valid conditional on the other hypotheses' inclusion events, i.e. on their orbit statistics. That needs p_i ⊥ orbit_j given orbit_i under H0_i.
- The simulations build in this independence (independent coin, independent m, independent H1/H4/H5 at `:331-336`), so they cannot test it. In the real data, H2's m and H4's dated births share `file_position`.
- Only R3 (fixed family, p := 1 decided by the hypothesis's own orbit) needs nothing beyond marginal validity, because Holm holds under arbitrary dependence.
- Second limitation, which the study only half-states: the H3 (and frozen H5) chains restart from the observed data, so exact validity is unproven for them.

**5. Construct and interpretation: issues found.**
- VAC is defined as T = 0 ∧ P0(acyclic) ≥ 1−α (md:81). Finding 3 and the Falsifier then call a DAG "VAC" at P0 ≥ .05 or ≥ .67 (md:131, 138). Only one of 30 cells, (10,20,er) at .957, meets ≥ .95 (F1).
- R3's OPEN rate of 0 is a bookkeeping artefact: `:339-341` never counts it. Under R3, H2 at m < 5 is still untestable, with the same .20 rate as R1 (F2).
- The H3 reading table ignores that acyclicity is directly observable. A cyclic observed graph falsifies the descriptive H3 whatever p is, including 4-cycles with T = 0. An acyclic graph is descriptively true but test-uninformative (F4).
- "R2b removes only the slots where rejection is impossible" (md:122) and "a test that cannot reject" (md:126) hold only at α/5. Under Holm, H2 is tested at up to α, and at α an all-forward m = 5 rejects with probability .999 (my computation; JSON floor `a/1: 5`) (F5).
- "A VAC label must never feed back into the Holm family" (md:132) is a recommendation phrased as a finding. It is supported by X1, but it is normative.
- Finding 5 correctly recommends no rule.

**6. Post-hoc choices:**
- π = .7 matters only for R2's numbers.
- The H2-false scenario uses m ~ Bin(60, ½), which has a maximum of 60 < m_min = 66. So "R2: .40 → 0" is guaranteed by construction, not measured.
- Both pools are `er` and very conservative (P0(p ≤ α) = .009/.018, `rules.h3_null_pools`). That is why X1 shows no inflation in the pools and the stylized model was needed.
- The q grid only demonstrates existence: inflation appears at q ∈ {.005, .01} only, with .0480/.0498/.0472/.0462 elsewhere.
- No conclusion flips, but the R2 power-loss magnitude is a scenario artefact (F6).

**7. Reproducibility: DETERMINISTIC.**
- I ran `--quick` twice on byte-identical copies (`run1/`, `run2/`, 82 s each). Both outputs have sha256 8fcdbbf5…a31 and `cmp` reports them identical.
- Quick mode gives m_min = 80, not 66, because its m grid jumps 60 → 80. It is a smoke test only.
- `random.binomialvariate` requires Python ≥ 3.12, and the Python version is not recorded.
- I did not re-run the full 25-minute mode; the full-JSON figures were checked by independent computation (Q2) and by inspection.

**8. Scope and labels:**
- The study is synthetic only. No corpus or S-object access is visible in the code; it only reads `prereg_v1.py` by absolute path, read-only.
- FACT labels for Parts A/B are honest, apart from Finding 3's extrapolation "A DAG at S5 is therefore VAC". That is an inference from `er`/`skew` generators applied to an unknown S5 graph.
- "E ≥ 10 neither necessary nor sufficient": "not necessary" is untested, since the grid's smallest E is 10.

## Findings
| # | Sev | Finding | Smallest repair |
|---|---|---|---|
| F1 | MAJOR | VAC is defined at P0(acyclic) ≥ 1−α, but Finding 3 and the Falsifier apply it at ≥ .05 or ≥ .67. Only 1/30 cells qualifies under the definition. "Observed DAG ≈ VAC" therefore contradicts the study's own criterion. | Pick one threshold. Say "not surprising under M0" for the ≥ .05 case. Recount which cells are VAC. |
| F2 | MAJOR | The table row "Probability H2 is OPEN by rule" shows 0 for R3, but R3 merely relabels UNT as p = 1. The real untestable rate equals R1's (.20 at λ=6). "Opens nothing silently" misleads. | Report the untestable rate for R3, and state that the R3 verdict must still label H2 as UNT/OPEN, not as NR. |
| F3 | MAJOR | "Orbit-only testability ⇒ FWER ≤ α" for random-family rules (R1, R2, R2b) needs p_i conditionally independent of the other hypotheses' orbit statistics. This is unstated, imposed by the simulation design, and unverifiable for shared-date data. R3 alone needs only marginal validity. | State the premise. Say the simulations assume it. Note that R3 is robust to its failure and R1/R2/R2b are not. |
| F4 | MAJOR | The H3 outcome reading treats H3 only through the M0 test. It omits the directly observable descriptive result: a cyclic graph, including 4+-cycles with T = 0, falsifies "is a DAG"; an acyclic graph is descriptively true but not beyond M0. | Add a descriptive row (acyclic yes/no) separate from the M0 outcome. |
| F5 | MINOR | "Cannot reject at m=5–6" and "R2b removes only slots where rejection is impossible" are true only at α/5. Under Holm, H2 can be tested at α, where the floor is m = 5. | Qualify both by Holm rank/level. |
| F6 | MINOR | The R2 power loss (.40 → 0) is forced by a scenario with max m = 60 < 66. | Say so, or use an m distribution that straddles m_min. |
| F7 | MINOR | X2 is labelled a counterexample but is never shown to exceed α. | Call X2 "T-dependent, not demonstrated to inflate". |
| F8 | MINOR | μ_deg tracks P0(T*=0), not P0(acyclic). Its use as an orbit-only VAC/testability check (Falsifier md:140) is unsupported in dense graphs. | Restrict the claim to short-cycle detectability. |
| F9 | MINOR | The density cut-offs are inconsistent: "μ_deg ≲ 0.15" (md:129) vs "≲ 0.3" (md:138). The table itself shows .84 at μ = .32. "E ≥ 10 not necessary" is untested. | Harmonise. Drop "not necessary". |
| F10 | MINOR | "Every validation point within 2 SE" is false (one point at 2.6 reported SE). "Conservative because of MC error" is imprecise; the cause is discreteness plus the +1. | Reword. |
| F11 | INFO | The frozen H2 statistic does not test the "acyclic" half of the ledger's H2. Also, a REJ at π ≈ .6 still means about 40% backward relations. | Note it in the H2 reading. |
| F12 | INFO | Reproducibility needs Python ≥ 3.12 (`binomialvariate`), which is not recorded. Quick mode's m_min differs from the full mode's. | Record the interpreter version. |

## What the human must know before deciding P2
1. **H3 as frozen can never support "the graph is a DAG".** It is upper-tailed on 2- and 3-cycles, and T = 0 ⇒ p = 1. No verdict rule fixes this; only an amendment to the statistic or tail would (verified at `prereg_v1.py:33-34, 52-59`).
2. **The H2 sample sizes are right.** Power 0.8 needs m ≥ 28/66/262 at α/5 for π = .8/.7/.6, and m ≥ 16/37/153 for any level-α test. These are computed against an assumed π, and H2 stays method-constrained.
3. **The error-control guarantees differ by rule.** R3 (fixed family of five, p := 1) keeps FWER ≤ α under any dependence. R1, R2 and R2b rely on an extra conditional-independence assumption that the study's simulations assume rather than test. Any rule that selects on T (X1) can exceed α.
4. **R3's "0 OPEN" is not real.** Untestable outcomes still occur and must still be read as OPEN.
5. **"VAC" has two incompatible thresholds in the study.** Fix one before any VAC wording enters a pre-registration.
6. **Nothing here is evidence about S5.** All results are synthetic and conditional on the generators and α = .05, which is an assumption, not frozen.
