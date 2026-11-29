# P1 decision package: what H5 claims and how it is tested (before any S5 data)

> Prepared 2026-10-11 by the orchestrating session. **Decides nothing.** Changing the frozen pre-registration (`prereg_v1.py`) needs your explicit act, a new version and a freeze before any S5 data exist. FACT = computed and independently reviewed. INFERENCE = judgement.

## Evidence

| Artifact | sha256 | Status |
|---|---|---|
| `h5-design-v1/h5_design_v1.py` | `e88d7a0b0737a8ef5181e6f4ac880044f79432ce2344d4d52b17a2a99929af2e` | synthetic study; imports `prereg_v1.py` (`eb6291ab…a1f5`) unchanged |
| `h5-design-v1/H5-DESIGN-v1.json` | `e2c664a499aae543f1d17418d5b848901edfdb1fc610344de6fbf676fcb5b1c3` | full run (82 min); never re-run |
| `h5-design-v1/H5-DESIGN-v1.1.md` | `ae3c964762eb6aa729a2b53425950138b1c2813334f1381ed797e82572ba97f5` | text-repaired report (v1 `eacd3802…` kept) |
| `h5-design-v1-review/H5-DESIGN-v1-REVIEW.md` | `ed43e22c8916…` | review: REPAIR_REQUIRED (5 MAJOR, text only) |
| `h5-design-v1-review/H5-DESIGN-v1.1-REREVIEW.md` | `c4a56d9d7323…` | re-review: **PASS_WITH_LIMITATIONS**; all MAJOR resolved; N-1 to N-3 MINOR open |

Independence: worker and reviewer were separate fresh-context agents. The reviewer did not see the worker's reasoning, and reproduced the quick run byte-identically.

## Verified facts (n ≈ 1975, synthetic)

1. **H5 as worded cannot fail.** The implications valid in any binary table always form a closure system. Neither the frozen test nor any candidate tests a closure property such as multi-premise implications or intersection-closure.
2. **The frozen test (a)** tests for "more exact single-premise implications (support ≥ 3) than the margins explain".
   - Power is ≤ 0.04 for one near-implication at ε ≥ 0.5 %, and ≤ 0.42 with four.
   - It falls further as n grows.
   - Even for exact implications with a rare antecedent, power is only 0.09.
3. **The Loevinger count (b)** tests for "more pairs with H ≥ h₀ than the margins explain" (H is margin-normalised dependence).
   - Power is 0.97–1.00 against planted near-implications up to ε = 5 % (h₀ 0.7–0.8, e₀ = 10).
   - Size is conservative, but shown mostly in degenerate nulls, plus one small calibrated probe.
4. **h₀ sets how permissive (b) is.** The admitted violation rate is (1−h₀)(1−p_b):

   | h₀ | p_b = 0.15 | p_b = 0.5 | p_b = 0.8 | p_b = 0.95 |
   |---|---|---|---|---|
   | 0.7 | **25.5 %** | 15 % | 6 % | 1.5 % |
   | 0.8 | **17 %** | 10 % | 4 % | 1 % |

5. **Specificity of (b) is untested** against dependence that the margins do not explain: several latent dimensions, and reconstruction artefacts. One qualifying pair is enough to reject, so the test behaves as an existence test.
6. **Multiplicity.** Adding H5′ as a sixth test lowers H2's power by 0.01–0.04. H1 and H4 at α/6 were not simulated. Combining or substituting keeps the family at no more than 5.

## Decision 1: what H5 claims (needed first, whatever is chosen below)

| Option | New wording | Comment |
|---|---|---|
| 1a | "The FOUND absence dimensions show **more exact single-premise implications** than their margins explain." | matches the frozen test |
| 1b | "…show **more strong implication-type dependence (H ≥ h₀)** than their margins explain." | matches (b) |
| 1c | "…form a closure system **beyond pairwise structure** (multi-premise implications)." | the original intent; **no test exists**; would need a new design study |

## Decision 2: the statistic

| Option | What a rejection licenses | What a null means | Cost and risk |
|---|---|---|---|
| **(a) keep exact** | more zero-violation pairs than the margins explain | "no evidence", **not** absence (power ≈ 0 for near-implications and rare antecedents) | no change to the frozen code; S5's H5 result is likely uninformative |
| **(b-combine)** one test, joint min-p of exact and Loevinger | either of the above | stronger "no evidence" for strong pairwise dependence | the family stays ≤ 5; needs a code change, re-freeze and review; h₀ and e₀ to choose |
| (b-add) H5 + H5′ | each separately | separate readings | family of 6; H2 −0.01 to −0.04 power |
| (b-sub) Loevinger only | strong pairwise dependence | as above | drops the exact claim |

## Decision 3 (only if any (b)): parameters and safeguards

- **h₀:** a construct choice: what violation rate still counts as "implication-type"? The table above is the basis. The study's values (0.7–0.8) are descriptive and post-hoc, not optimised.
- **e₀ = 10, s₀ = 10, B = 999, D and the dimension list:** freeze them.
- **Pre-register an effect size** (the number and list of qualifying pairs, with BH) **and an artefact check** (the ledger's "reconstruction-artifact models"). Without these, a (b) rejection is weakly informative.

## Recommendation (INFERENCE)

- **Decision 1:** choose **1b**, if you accept that H5 is about strong pairwise dependence. Choose **1c** only if the theory genuinely needs multi-premise closure; that costs a new design study.
- **Decision 2:** choose **(b-combine)** under 1b. It is the least change for the most information, and it keeps the family at ≤ 5. Choose (a) only if you want no code change, accepting that S5's H5 is likely uninformative.
- **Decision 3:** set h₀ = 0.8 (≤ 17 % violations even for rare consequents), e₀ = 10, with an effect size and artefact check required.
- **Process:** batch this with P2 (H2/H3 untestable rule) and P3 (source versus agent) into **one** pre-registration amendment. Then do the code change, re-freeze, an independent review and your act, all before any S5 data.

## Open limitations (carried from the re-review; MINOR, not repaired)

- **N-1:** the report's own table omits p_b = 0.15. It is added above.
- **N-2:** two claims in the report (α/5 vs α/6 differs by ≤ 0.05; min-p within 0.11) hold only for e₀ = 10.
- **N-3:** under (a), a null must read "no evidence", not "no excess".
- The study used synthetic data only (D = 10, deterministic plants, R = 100). The full run has not been reproduced.

## What I need from you

1. Choose Decision 1 (1a / 1b / 1c).
2. Choose Decision 2 ((a) / (b-combine) / (b-add) / (b-sub)), and h₀ if any (b).
3. Choose whether P1 waits so that it can be batched with P2 and P3 into one amendment (recommended), or is frozen alone.
