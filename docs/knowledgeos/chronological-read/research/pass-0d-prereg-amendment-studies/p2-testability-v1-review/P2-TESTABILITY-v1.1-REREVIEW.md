# Re-review: P2-TESTABILITY-v1.1 (text-only repair) against review findings F1–F12

**Integrity:** all hashes match.
- v1.1 .md: 9ba31c9e…cd61, as stated.
- Unchanged: script 5310…b846, JSON 99d4…ec50, v1 .md d260…6575, `prereg_v1.py` eb62…1f5.
- Read-only. The only write is this file in `p2-testability-v1-review/`.

## VERDICT: PASS_WITH_LIMITATIONS
All four MAJOR findings are resolved, and every new number I checked matches the JSON. What remains are wording issues: the μ_deg cut-off is off at the third decimal, and the "impossible" wording at m = 6 is slightly too strong. Neither changes any conclusion. The new descriptive H3 reading uses a diagnostic that is not part of the frozen test (N1).

## Per-finding status
| F | Status | v1.1 evidence | Check |
|---|---|---|---|
| F1 VAC threshold | RESOLVED | :91, :95, :105, :146, :155 | JSON *dag* `p0_acyclic`: ≥ .95 only in (10,20,er) at .9573 (1/30). Below .05: (100,50,skew) .0219 and (200,100,skew) .0011 (2/30). 27 cells in between. Matches. The S5 extrapolation is now labelled INFERENCE (:146). |
| F2 R3 untestable rate | RESOLVED | :112, :127‡, :131, :141 | R1 `open_rate.H2` at λ=6 is .1999 (pool A) and .1935 (B). R3 uses the same m ≥ 5 guard (`p2_testability_v1.py:340`), so its rate equals R1's: ≈ .20. Matches. |
| F3 conditioning premise | RESOLVED | :117-119, :147, :159 | The premise is stated, and the doc notes that the simulations impose it. Only R3 is robust, which is correct. Small point: "in other words, independent of orbit_j given orbit_i" (:117) is a sufficient condition, not an equivalent one. |
| F4 descriptive H3 | RESOLVED (see N1) | :105 | Cyclic graph → falsified, including 4+-cycles with T = 0; acyclic graph → descriptively true. Correct. |
| F5 Holm floors | PARTIAL | :59, :138, :140, :144 | Floors 7/7/6/6/5 match the JSON `m_floor_any_rejection_possible`. Residual: at m = 6, an all-forward sample rejects with probability .051 at α/5 and .146 at α/4 (my computation). "Impossible at α/5" (:140) is true only for m = 5. "No power at α/4" (:138) is too strong for π near 1. |
| F6 R2 scenario | RESOLVED | :126†, :129 | Bin(60, ½) has max 60 < 66. Correct. |
| F7 X2 | RESOLVED | :113 | Max X2 FWER is .0461 (pool A, λ=15). Matches. |
| F8 μ_deg scope | RESOLVED | :89, :156 | P0(T*=0) is .2134 and P0(acyclic) is .054 at (200,100,er). Matches (.213/.054). |
| F9 density cut-off | PARTIAL | :85, :145, :155 | Cells with k=3 power ≥ 0.8 have μ_deg up to .3241 at (200,200,er), where 2-cyc k=3 power is .84. So "≤ 0.32" and "no cell with μ_deg > 0.32 reached 0.8" (:85) are contradicted at the third decimal. Use "≤ 0.33" or "≈ 0.32". P0(acyclic) for these cells is .67–.94 (:155): .6699, .925, .9292, .9393, .942. Matches. The "E ≥ 10 not necessary" claim is dropped (:145). |
| F10 2-SE / size | RESOLVED | :41, :61 | One point at 2.6 SE; validation SE ≤ .016 (max .0158). Matches. |
| F11 H2 scope | RESOLVED | :101 | |
| F12 Python / quick mode | RESOLVED | :12, :159, :162 | "Run with Python 3.13.2" is the author's own statement; the JSON does not record it. The reviewer's interpreter is also 3.13.2, and the quick runs were deterministic. |

Other new figures checked:
- X1: at the other q values FWER ≤ .0498 (.04795, .04979, .04719, .04621). Matches.
- The power and table figures are copied unchanged from v1 and were verified in the first review.

## New findings
| # | Sev | Finding | Smallest repair |
|---|---|---|---|
| N1 | MINOR | The descriptive reading (:105) grades an acyclic graph by P0(acyclic) classes. That diagnostic comes from extra null draws and is not part of the frozen instrument. Using it in a verdict would add an unfrozen lower-tail check, which is an amendment and needs a validity check because the chain restarts at the observed graph. The rule at :105 also omits the case "acyclic and P0 < .05" (surprising under M0), which :91 and :146 mention. | Say that the P0 grading is outside the frozen test and would require an amendment. Add the P0 < .05 case. |
| N2 | INFO | The *null* scenario puts (200,100,er) at P0(acyclic) .0412, versus .054 in the *dag* scenario. So the "2/30 below .05" count is borderline and depends on which scenario is used (:69 states that *dag* is used). | Note that the count is sensitive at the .05 boundary. |
| N3 | INFO | ":7 Every figure below is from the unchanged JSON" is not literally true: the 2.6 SE is derived from it, and the Python version is not in it. | Say "from or derived from". |

## Limitations the human must carry into the P2 decision
1. **H3 as frozen can never support a DAG.** It is upper-tailed on 2- and 3-cycles and blind to longer cycles. Supporting a DAG requires an amendment, and so would using P0(acyclic) (N1).
2. **The H2 informativeness thresholds rest on an assumed π.** At α/5 the thresholds are 28/66/262; the UMP floors at α are 16/37/153. H2 remains method-constrained, and its "acyclic" half is untested.
3. **The FWER guarantees for R1, R2 and R2b assume something the simulations never test.** The premise is that inclusion is independent across hypotheses. Only R3 is robust to dependence.
4. **Untestable outcomes do not disappear under any rule.** Under R3 they must still be read as UNT/OPEN (about .20 at λ=6).
5. **Everything is synthetic.** It depends on the er/skew generators, α = .05 (assumed, not frozen), 800-value pools, R = 50 at E ≥ 100, and post-hoc choices (π = .7, pool cells, q grid, density cut-off). None of it is evidence about S5.
