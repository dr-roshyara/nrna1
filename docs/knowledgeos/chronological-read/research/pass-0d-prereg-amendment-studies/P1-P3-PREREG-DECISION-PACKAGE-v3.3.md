# P1–P3 pre-registration decision package (H5 · H2/H3 · H1 source vs agent)

> **Draft v3.3 · decides and authorizes nothing.** (v3.3 = v3.2 with one corrected line, the orchestrator's P1 recommendation; see the v3.2 → v3.3 change log. v3.2 `cab66370…285d8fb` is superseded and kept.) Supersedes v3.1 (`P1-P3-PREREG-DECISION-PACKAGE-v3.1.md`, sha `f85b5f6c…bfdfab7b`), v3 (`…-v3.md`, `2fac7960…0bf553`), v2 (`…-v2.md`, `6258184f…3ac37`) and v1 (`…PACKAGE.md`, `1442bea8…c1bcf9`), all kept unchanged. v3.2 applies the text repairs F1–F9 of `DECISION-READINESS-REVIEW.md` (see change logs). **Current P3 text: `P3-SOURCE-AGENT-v1.3.md`** (fixes that review's F10/F11, text only; sha `d48865de…8bd6eb6`, filled in by the orchestrator); §5 figures are taken from v1.2, which v1.3 states it did not change (to be confirmed by the re-check). Prepared 2026-10-11 by a worker session for the human project owner. It selects no option, changes no frozen artifact (`prereg_v1.py`, `RESEARCH-LEDGER.md`, `SENSITIVITY-v1.md` untouched) and is not evidence about S5. Labels: **FACT** = in a cited artifact (for study figures: computed and independently reviewed); **DERIVED** = arithmetic or logic from cited facts; **INFERENCE** = judgement. All study results are synthetic.

## Change log (v2 → v3; findings 1–9 of `P1-P3-PACKAGE-v2-REVIEW.md`)
| # | Repair |
|---|---|
| 1 | X-6: "must" dropped; cost of freezing separately stated |
| 2 | §3.1 and §7: P1-1 × P1-2 compatibility line; (b-add) carries two wordings |
| 3 | §1: P3 v1 review severities corrected (MAJOR F1, F2; MODERATE F3–F5) |
| 4 | P3-2 α conditional on P3-6; P3-UNT added to X-2 and X-4 |
| 5 | Missing options added, each "not studied": audit route (P3-1), combined P2 rules (P2-1), exploratory family (P2-7), NR-P effects for H1/H4/H5 (P2-3) |
| 6 | Licences/costs per option for P1-5, P2-6, P3-8; P1-2 (a) "≈ 0" qualified to k = 1; (b-add) CEIL corrected |
| 7 | P3 v1.2 "accepted" → "current text"; X-5 "as drafted" → "as currently scoped" |
| 8 | C-4 conflict with H5 v1.1 l.108 and ledger :66 noted |
| 9 | P1 limitations: power at B = 499; CEIL 2 % unresolvable at R = 100 |
| (unrequested) | §7 header: "tick one option each unless the line says otherwise" |
| v3.1 | the orchestrator applied the v3 re-check's repairs (`P1-P3-PACKAGE-v3-RECHECK.md`, PASS_WITH_LIMITATIONS) substantively (N1 text and the §7 X-6 wording were reworded neutrally). Re-check N1: X-6 now records that N1–N6 were checked by the package-v2 review (not a dedicated re-review). Re-check N2: a separate "1a∨1b either-or" option for (b-combine). Re-check N3: this row and the one above. INFO: the P2-7 × P1 coupling noted in §7 P1-2. No number changed |

## Change log (v3.1 → v3.2; findings of `DECISION-READINESS-REVIEW.md`, REPAIR_REQUIRED, text only)
| # | Repair |
|---|---|
| F1 | §5 limitations clause on P3 re-review status made consistent with X-6 |
| F2 | §3.1 compatibility line aligned with §7 (1a+1b → (b-add) only; 1a∨1b → (b-combine)); 1a∨1b row added to the P1-1 table |
| F3 | P2-2 Holm level: no free blank; derived from X-1 and the family (X-2), m_min recomputed at it before freezing |
| F4 | P2-7: "H5′ (if b-add)" tickable; P2-1..P2-6 apply only to hypotheses kept confirmatory |
| F5 | "if" conditions: P3-7/P3-8 (if D1–D3); V1/V3 → D1/D3, V4/V5 → D2/D3; P2-2 includes "combined"; P1-5 conditioned, "qualifying pairs" defined per statistic (undefined under (b-combine)); X-5 moot under D0 without P3-7(b) |
| F6 | "not studied" marks on the form: P3-6 gate, P3-5, P3-3, P1-5 per-pair p, P3-1 D4, X-1 other |
| F7 | X-6 (body and form) states the cost of a joint freeze too |
| F8 | P2-3: blanks for the pre-registered effects; licences for "adopt modified" and "no" |
| F9 | ambiguous references prefixed with their document; terminology note for R/C vs C-1..C-4 and D0–D4 vs G-LOG-0117 Decision D |
| other | heading "(v2 → v3)" fixed; "verbatim" → "substantively"; readiness review recorded as a re-check of P3 v1.2 (§1, X-6); P3 v1.3 referenced as current text |

## Change log (v3.2 → v3.3; `DECISION-SHEET-CHECK.md` S1, by the orchestrator)
| # | Repair |
|---|---|
| S1 | The orchestrator's P1 recommendation said "1b; (b-combine)", which is incoherent under the l.91 compatibility line ((b-combine) pairs only with 1a∨1b). It is restated as "1a∨1b; (b-combine)", the either-or claim (b-combine) actually tests, and labelled as a correction. No other line changed; no number changed |
| INFO | v3.2 INFO items 1–3 of `DECISION-READINESS-RECHECK.md` stay unrepaired (out-of-date "re-check pending" at l.49 and "unreviewed" at l.170: the re-check passed P3 v1.3; l.51 should read v1→v1.3; the 1b note change is unlogged) |

**Terminology (F9).** "R" and "C" in §5–§6 are the P3 study's replicate and control tests; C-1..C-4 are corrections in §3.0. D0–D4 are P3-1 options; "Decision D" is G-LOG-0117's. X1/X2 (no hyphen) are rules excluded by the P2 study; X-1..X-6 are §6 items. Review findings carry their document prefix.

## 1. Evidence

| Artifact | sha256 | Review verdict |
|---|---|---|
| `research/prereg_v1.py` (frozen instrument) | `eb6291abfe0653ea0a5dcaee8c0dcaf04ab6d47ecf40b3cb960dda103ac1a1f5` (verified) | frozen; not under review here |
| `research/RESEARCH-LEDGER.md` | `0cd31b9533d93b6f20e296bfa261e4f20a57ebd7bf1f9dcf62a57c22db1b0c8f` | — |
| `research/SENSITIVITY-v1.md` (proposals P1–P3) | `ded0a41a68cfec76a5dd807b8caa413de79479ba2d086e1b944852eddda067b0` | PASS_WITH_LIMITATIONS (ledger :60) |
| P1: `h5-design-v1/H5-DESIGN-v1.1.md` | `ae3c964762eb6aa729a2b53425950138b1c2813334f1381ed797e82572ba97f5` (verified) | v1 REPAIR_REQUIRED (`ed43e22c…`) → v1.1 **PASS_WITH_LIMITATIONS** (`c4a56d9d…`; N-1–N-3 MINOR open) |
| P1: `P1-H5-DECISION-PACKAGE.md` (orchestrator) | `4274278a0dfdf4f5a380cc8d232a12a30e2c8f05ee93d587c392d45e813251ac` | not reviewed; reused below with corrections (§3.0) |
| P2: `p2-testability-v1/P2-TESTABILITY-v1.1.md` | `9ba31c9e85f7c83fa7c5cd16f45d3ad5e9a1d6c058cc82a326cb107623dfcd61` (verified) | v1 REPAIR_REQUIRED (`6d2f8d2b…`) → v1.1 **PASS_WITH_LIMITATIONS** (`c30c7e30…`; N1 MINOR, N2–N3 INFO) |
| P3: `p3-source-agent-v1/P3-SOURCE-AGENT-v1.md` (v1, superseded) | `7c583244e29d8cb56be1553fe4134c32a753124d9b8028cefa9a2f2d55e7d8a5` | review `P3-SOURCE-AGENT-v1-REVIEW.md` (`265625ec…f3ac4a`): **PASS_WITH_LIMITATIONS** (F1–F8; MAJOR: F1 control-shift robustness, F2 timeline alignment; MODERATE: F3–F5, incl. F3 n = 1975 scope) |
| P3: `P3-SOURCE-AGENT-v1.1.md` (superseded) | `0e51b9a3c7a369c019b5cfcd8f7da8dc35167bb8ee1432f7e9c186c89270b578` | re-review `P3-SOURCE-AGENT-v1.1-REREVIEW.md` (`2827d9fc…43fc`): **PASS_WITH_LIMITATIONS**; F1 PARTIAL, F2–F8 resolved; new N1–N6 (2 MODERATE, text only) |
| P3: `P3-SOURCE-AGENT-v1.2.md` (superseded by v1.3; source of §5 figures) | `411d4b555bf4a500b0a80c01ba37efefac10c12fcfb9e8099eee7fc86811863c` (verified) | text-only repair of P3 re-review N1–N6 and P3 review F1; checked against the JSON by the package-v2 review (all correct) and re-checked by the decision-readiness review (**PASS_WITH_LIMITATIONS**; new F10 MINOR, F11 INFO) — checks, **not acceptance acts** |
| P3: `P3-SOURCE-AGENT-v1.3.md` (**current text**) | `d48865deb8151d6fa8d952d6f29e7ae575b6068778fc60f8b9f6112eb8bd6eb6` | repair of readiness-review F10/F11 (text-only; no number changed); re-check pending |
| Package reviews | v2 review `P1-P3-PACKAGE-v2-REVIEW.md`; v3 re-check `P1-P3-PACKAGE-v3-RECHECK.md` (`f9f3d352…a59a0d`); `DECISION-READINESS-REVIEW.md` (`0a36783e…64ec00`) | PASS_WITH_LIMITATIONS; PASS_WITH_LIMITATIONS; **REPAIR_REQUIRED (text only, F1–F9 → this version)** |
| P3: `p3_source_agent_v1.py` · `P3-SOURCE-AGENT-v1.json` · `.quick.json` | `1009d93e…dc207c` · `bf414cc6…458a73` · `43098468…4eb4544` | unchanged v1→v1.2; quick run reproduced by reviewer (identical apart from timings); full run not re-run |
| Governance: `P3B-GOVERNANCE-LOG.md` G-LOG-0117 | (entry read only) | G-LOG-0117 Decision D **OPEN**: "H5 and P1–P3 are unresolved; the frozen scientific design is unchanged by this act" |

## 2. Common facts (what is frozen now)

- **FACT — hypothesis wording** (`RESEARCH-LEDGER.md:14-18`): H1 "timeline is a transition system with a unique initial FIRST" (status HYPOTHESIS, *confounded*); H2 "contradiction is acyclic and runs forward in A.10 time"; H3 "label dependency graph is a DAG"; H4 birth-kind time chain; H5 "FOUND absence dimensions form a closure system (implications A ⇒ B)".
- **FACT — statistics and Model 0** (`prereg_v1.py:6-15`, code :38-124): H1 T = adjacent equal classes, M0 within-object tail permutation (:38-48); H2 T = forward relations, M0 random orientation (:119-124); H3 T = #2-cycles + #3-cycles, M0 degree-preserving swaps (:52-73); H4 Kendall S (:77-92); H5 T = exact single-premise implications with support ≥ 3, M0 curveball (:96-115). p = (1 + #{T* ≥ T})/(B+1), upper tail only (:33-34). B = 999, seed 20260927 (:145).
- **FACT — testability guards:** H3 UNTESTABLE if < 10 internal edges (:154); H2 UNTESTABLE if < 5 dated relations (:179). No other guard.
- **FACT — multiplicity:** confirmatory family {H1..H5}, Holm (:17); `run()` applies Holm **over the tested hypotheses only** (:181-184), so the family is 3–5 at run time. BH is declared for exploratory use (:18, :136-142) but `run()` never calls it.
- **FACT — α is not fixed by the instrument:** `run()` returns p and p_holm, no α. α = 0.05 is an assumption taken from `SENSITIVITY-v1.md:15` (also stated in P2 v1.1 :13).
- **FACT — ledger pre-registration intent not yet operational** (`RESEARCH-LEDGER.md:25-29, 47, 51`): "H1 against a null model of the agent's class choice"; H5 "with a Benjamini–Hochberg correction"; registry fields "reconstruction-artifact models" and "R2 replicate stability".
- **FACT — validity window:** P1–P3 "are human decisions, valid only before any S5 data are seen" (`RESEARCH-LEDGER.md:69`; `SENSITIVITY-v1.md:88`); G-LOG-0117 leaves its Decision D OPEN.
- **DERIVED — what any amendment needs:** a new instrument version (`prereg_v2` or equivalent; `prereg_v1.py` itself stays frozen), re-freeze (sha recorded), an independent review of the new version, and a human act — **all before any S5 data exist**. Wording-only changes (e.g. ledger readings) still change the pre-registration and need the same act.

## 3. P1 — what H5 claims and how it is tested

**Defect (FACT).** (i) H5 as worded cannot fail: valid implications of any binary context always form a closure system (H5 review Q1; v1.1 Finding 1). (ii) The frozen test tests only "more exact single-premise implications (support ≥ 3) than the margins explain" (`prereg_v1.py:96-102`). (iii) Its power for near-implications is ≈ 0 at n ≈ 1975 (v1.1 :58-69; ledger :66; on the "as n grows" wording see C-4).

### 3.0 Corrections to the existing P1 package (DERIVED, against v1.1 and its re-review)
- **C-1.** Package fact 3 ("power 0.97–1.00 … up to ε = 5 %") holds only for BASE and RARE. In CEIL (near-ceiling consequent) power at k = 1 is 0.56/0.23 at ε = 1 % and 0.04/0.00 at ε = 2 % (h₀ 0.7/0.8, e₀ = 10; v1.1 :66-69).
- **C-2.** Its recommendation "h₀ = 0.8 (≤ 17 % violations even for rare consequents)" is wrong at the limit: the admitted rate (1−h₀)(1−p_b) → 20 % as p_b → 0 (h₀ 0.8) and → 30 % (h₀ 0.7); 17 % / 25.5 % is the p_b = 0.15 value (re-review N-1).
- **C-3.** Two figures hold only for h₀ ∈ {0.7, 0.8}, e₀ = 10 (re-review N-2): "min-p within 0.11 of loev" (with e₀ = 5 the gap reaches 0.37) and "α/5 vs α/6 differs by ≤ 0.05" (up to 0.13 for other variants).
- **C-4.** "Falls further as n grows" for (a): point estimates are 0.01/0.02/0.00 at n = 500/1975/5000 (ε = 0.5 %), i.e. ≈ 0 throughout rather than a clear trend (v1.1 :76). This also conflicts with v1.1 l.108 ("falls with n") and ledger :66 ("→ 0 as n grows"); neither text is changed here.

### 3.1 Decision items
**P1-1 Wording of H5** (prerequisite; H5 v1 review F-2).
| Option | Estimand | Notes |
|---|---|---|
| 1a | excess of exact single-premise implications (support ≥ 3) over curveball M0 | matches frozen test |
| 1b | excess of pairs with Loevinger H ≥ h₀ (strong margin-normalised pairwise dependence, either direction, near-equivalences included) | matches (b-sub); not "approximate closure" (H5 v1 review F-1) |
| 1a∨1b | excess exact single-premise implications **or** excess pairs with H ≥ h₀, not which (one either/or wording) | = (b-combine) in P1-2 |
| 1c | multi-premise closure beyond pairwise structure | **no test exists**; needs a new design study before freezing |

**P1-2 Statistic.** All options: Model 0 = frozen curveball; extra agent runs = 0; size conservative but shown mostly in degenerate nulls (T* ≈ 0) plus one reviewer probe (R = 60, SE ≈ 0.02).
| Option | Rejection licenses | Non-rejection licenses | Untestable | Cost / amendment |
|---|---|---|---|---|
| (a) keep `exact_s3` | more zero-violation pairs than margins explain | "no evidence of an excess … (low power for rare antecedents; ≤ 0.04 for ε ≥ 0.5 % at k = 1, ≤ 0.42 at k = 4)" — never "no excess" (H5 re-review N-3) | no guard exists; DERIVED: always computed | no code change; wording amendment of ledger H5 + null reading |
| (b-add) H5 + H5′ = `loev(h₀,s₀,e₀)` (**two wordings**: H5 = 1a, H5′ = 1b) | H5: as (a); H5′: ≥ 1 pair (existence) with H ≥ h₀ beyond margins | H5: as (a); H5′: "no evidence of strong pairwise dependence" (k = 1, e₀ = 10: ≈ 1 in BASE/RARE; CEIL h0.7/h0.8 = 0.88/1.00 at ε = 0, 0.82/0.75 at 0.5 %, 0.56/0.23 at 1 %, 0.04/0.00 at 2 %) | — | new statistic in v2; family worst case 6 (Holm α/6); H2 power −0.01 to −0.04 (MC, B = 999); H1/H4 at α/6 not simulated |
| (b-sub) `loev` replaces exact | as H5′ | as H5′; exact claim dropped | — | code change; family worst case 5 |
| (b-combine) `minp(exact, loev)` | either excess exact implications or strong dependence, not which | both unsupported | — | code change; family worst case 5; power within 0.11 of loev only at e₀ = 10 (C-3); size ≤ 0.014 at 0.05 |
**P1-1 × P1-2 compatibility (DERIVED; package-v2 review F2, readiness review F2):** 1a → (a) · 1b → (b-sub) · 1a + 1b (two wordings, two tests) → (b-add) only · 1a∨1b (one either/or wording) → (b-combine) only · 1c → P1-2 to P1-6 deferred to a design study. Other pairs are incoherent.

**P1-3 h₀** (only if any (b)): a construct choice, not an estimated optimum (H5 v1 review F-5). Admitted violation rate (1−h₀)(1−p_b): h₀ 0.7 → 25.5/15/6/1.5 % at p_b 0.15/0.5/0.8/0.95; h₀ 0.8 → 17/10/4/1 % (DERIVED; limit 30 %/20 % at p_b → 0). Study values 0.7–0.8 are descriptive and post-hoc.
**P1-4 Frozen parameters** (only if any (b)): s₀ (inert in grid, ≤ 0.05 effect), e₀ (10 sits at a post-hoc grid edge; excludes rare⇒near-ceiling pairs, the pilot's own pattern; a count, so stringency changes with n), D and the dimension list, B = 999.
**P1-5 Effect size** (if not 1c): pre-register number and list of qualifying pairs with BH over pairs (ledger :29 already asks BH). "Qualifying pairs" per statistic (DERIVED): (a) and H5 under (b-add) = exact implications counted by T (v = 0, support ≥ 3); (b-sub) and H5′ = pairs with H ≥ h₀, n_a ≥ s₀, E ≥ e₀; (b-combine) = **undefined** (would have to be defined before freezing). Options: **yes** — licenses reporting how many and which pairs qualify (BH-selected list, exploratory reading); cost: new code (`run()` never calls `bh`, `prereg_v1.py:136-142, 145-185`) and a frozen definition of per-pair p-values (not studied). **no** — a (b) rejection stays an existence test (one pair suffices); no cost.
**P1-6 Artefact check:** make a "reconstruction-artifact model" check (ledger :47) a condition for any positive H5 reading — yes / no. Specificity against non-row-sum dependence (multi-dimensional latent structure, template artefacts) is **untested** (H5 v1 review F-3); no artefact model has been specified or simulated yet (DERIVED: choosing "yes" requires one to be designed before freezing).

**Limitations carried (re-review):** synthetic D = 10 (pilot 12), deterministic plants, three profiles, R = 100; full run never re-run; power computed at B = 499 (slightly low at α/6 where T* is non-degenerate); CEIL at ε = 2 % (0.04 vs 0.00) not resolvable at R = 100 (SE ≤ 0.05); chains start at X_obs; JSON `falsifier.selected` carries the H5 review F-7 tie-break defect (correct value `loev_h0.7_s30_e10`).

**INFERENCE — orchestrator's recommendation (from `P1-H5-DECISION-PACKAGE.md`, not the reviewers'; reproduced only for transparency):** 1a∨1b; (b-combine); h₀ = 0.8, e₀ = 10, with effect size and artefact check; batch with P2/P3. *Corrected in v3.3:* the original said "1b; (b-combine)", which is incoherent under the compatibility line. Its stated h₀ rationale ("≤ 17 % even for rare consequents") is corrected by C-2: up to 20 % as p_b → 0.

## 4. P2 — H2/H3 testability and verdict rule

**Defect (FACT).** `run()` reports UNTESTABLE and applies Holm over tested hypotheses (`prereg_v1.py:154, 179, 181`), but no pre-registered rule says how UNTESTABLE outcomes and the reduced family enter the verdict (`SENSITIVITY-v1.md:98`). Further (P2 v1.1, reviewed): H3 is upper-tailed on 2-/3-cycles only, so T = 0 ⇒ p = 1 and it can never support "DAG" (:65-67); H2 at α/5 needs m ≥ 28/66/262 for power 0.8 at π = .8/.7/.6, UMP floor at α 16/37/153 (:51-57); the guard m ≥ 5 admits m where rejection at α/5–α/4 is impossible or near-impossible (all-forward m = 6 rejects with prob .051 at α/5, P2 v1.1 re-review F5); the "acyclic" half of H2 is untested by any frozen statistic (P2 v1 review F11).

### 4.1 Decision items (no recommendation)
**P2-1 Verdict / family rule.** α = 0.05 assumed; FWER figures at λ = 6, pool A (v1.1 :122-127).
| Rule | Estimand / mechanics | FWER (sim) | P(H2 UNT) | Assumption | Cost / amendment |
|---|---|---|---|---|---|
| R1 Holm over tested (frozen behaviour) | random family 3–5 | .039 | .20 | **premise**: p_i valid conditional on other hypotheses' inclusion events — imposed by the simulation, untested; may fail since H2's m and H4's births share `file_position` | no code change; pre-register UNT → OPEN wording |
| R2 threshold m ≥ m_min (66 at π = .7, α/5) | H2 UNT before T is seen if m < m_min | .044 | 1.0 in scenario | same premise; m_min depends on a pre-chosen π | small code change (guard) |
| R2b floor m ≥ 7 | removes slots impossible at α/5 | .042 | .61 | same premise; at Holm level α, m = 5–6 could still reject → discards possible rejections | small code change |
| R3 fixed family of 5, UNT enters with p = 1 | Holm over fixed m | .034 | .20 (still read UNT/OPEN, not NR) | only marginal validity; robust to dependent inclusion | small code change; −0.01 to −0.04 power for others |
**Not studied:** combined rules, e.g. R3 (fixed family) with the R2b floor m ≥ 7 (UNT below 7, p = 1); FWER and power not simulated. Excluded by the P2 study: rule X1 (drop H3 when T = 0 / "VAC") exceeds α (.0535 at q = .01, stylized) and gives 0.70–0.99 false H3 rejection given kept; rule X2 (test H2 only if share > ½) T-dependent, not shown to inflate. R2's H2 power loss .40 → 0 is built into the scenario (P2 v1 review F6).
**P2-2 Parameters** (only if R2/R2b or a combined rule with a threshold): π for m_min (post-hoc .7 in study). The Holm level is **not a free choice**: it is derived from X-1 and the family (X-2), and m_min is recomputed at it before freezing (66 exists only at α/5). **P2-3 Outcome vocabulary:** adopt REJ / NR-P (power ≥ 0.8 at a pre-registered effect, at the applying Holm level) / NR-U / UNT / VAC, with readings: REJ H2 = forward share > ½ beyond M0 (at π ≈ .6 ≈ 40 % backward), REJ H3 = excess short cycles = evidence against H3; NR-P H3 is **not** support for a DAG; NR-U/UNT/VAC = OPEN. Post-hoc power not admissible for NR-P. Requires pre-registered effect sizes (π; k cycles). **Scope (not studied):** NR-P for H1/H4/H5 too (would need pre-registered effects, e.g. ρ for H1, and power at the applying Holm level) / H2 and H3 only (H1/H4/H5 non-rejections then read NR-U or OPEN). **Licences (F8):** *adopt* — NR-P readings licensed only at the effects entered on the form; *adopt modified* — licenses only what the specified modification states, and the modification needs the same review; *no* — every non-rejection reads OPEN ("insufficient evidence"), no NR-P/NR-U distinction; UNT still OPEN.
**P2-4 H3 statistic:** (i) keep frozen (test can only count against H3) or (ii) amend statistic/tail to allow support for "DAG" — no such test designed or validated; would need a design study.
**P2-5 Descriptive H3 reading:** report observed acyclic yes/no separately from the M0 test (cyclic incl. 4+-cycles ⇒ descriptively falsified) — yes / no; and whether to grade an acyclic graph by P0(acyclic) (VAC ≥ 0.95; "not surprising" 0.05–0.95; "surprising" < 0.05). Grading is outside the frozen test: an unfrozen lower-tail check needing a validity check (chain restarts at observed graph) (P2 re-review N1). Synthetic: VAC in 1/30 cells, < .05 in 2/30 (borderline, P2 re-review N2).
**P2-6 H2 wording:** **keep** "acyclic and runs forward" — a REJ licenses only forward share > ½; the acyclic half stays claimed but can never be tested by the frozen instrument; no cost. **reword** to the forward-share claim — the claim equals the tested estimand; cost: wording amendment of ledger :15 (no code change).
**P2-7 Confirmatory vs exploratory placement (not studied):** keep H2/H3 (and H5) confirmatory / move H2 and/or H3 (and/or H5, and H5′ if b-add) to the exploratory family — licenses no confirmatory claim for moved hypotheses (descriptive or BH reading only) and shrinks the Holm family (X-2); cost: wording + `run()` change; FWER and power consequences not simulated. P2-1..P2-6 apply only to hypotheses kept confirmatory.
**Limitations carried:** synthetic er/skew generators, U⁴ alternative, 800-value H3 pools, R = 50 at E ≥ 100; density cut-off "≈ 0.32" (P2 v1 review F9, partial); no evidence about S5's m or graph density.

## 5. P3 — separating source from agent for H1 (basis: P3 v1.2, reviews v1 and v1.1)

**Defect (FACT, frozen documents).** H1's M0 is a within-object permutation (`prereg_v1.py:6-7, 42-48`), not the "null model of the agent's class choice" the ledger pre-registers (:27); the ledger marks H1 *confounded* by agent default class (:14); SENSITIVITY-v1 :86 states the identifiability limit.
**FACT (study, reviewed).** (i) Frozen H1 rejects with probability 1.00 (α and α/5) under a pure agent repetition habit (ρ_S = 0, ρ_A ≥ .1, n = 1975), invariant in m (v1.2 3a; reviewer z ≈ 12). (ii) With m = 0, (ρ_S = r, ρ_A = 0) and (0, r) give the same single-run law (proved by the review); with ρ_S = 0, m is unidentified in single runs (v1.2 §1). (iii) The single-run test (f = 0) is unusable: pooled size .147 ± .029 at ρ_A = .2, .60 under heterogeneous runs (cause not isolated, INFERENCE, P3 re-review N4).

### 5.1 Validity conditions that cannot be tested synthetically (FACT: v1.2 §6–§8; re-review "limitations")
| Condition | Affects | Synthetic evidence of what happens if violated |
|---|---|---|
| V1 run independence (κ) | R, D1, D3 | κ = .5 → R false rejection .94–1.0; κ = 1 → 1.0 and **exactly undetectable from pairs** (proved); detectability at κ < 1 open |
| V2 timeline alignment across runs | R and C | not simulated (both designs assume a shared mask and shared z_j); a mismatch rule may itself bias size |
| V3 position-0 / EXTENDS-first bias | R | size .24–.28 at α = .05 (.06–.12 at .01); fix (separate position-0 emission) untested |
| V4 agent behaviour on shuffled input: habit | C | control ρ_A ×0.5 → .22 / .52 / .80 / 1.0 false rejection; ×1.5 conservative |
| V5 agent class mix on shuffled input | C | concentrating shift (Σq² ≈ .36 vs .28) → .10 / .175 at f = .2 / .5 (one reviewer check, R = 40; only .175 clearly inflated); diluting shift conservative, loses power. "Σq²(control) > Σq²(main) inflates" is an approximate heuristic (INFERENCE), not a proven boundary |
Also untested: class-specific confusion; supremum size over nuisances (only pooled means shown); the two-sample control alternative (C's cost may be overstated).

### 5.2 Decision items (no recommendation)
**P3-1 Decision rule.** Under every option a **non-rejection reads "unresolved", never "agent artefact"** (tests reject ρ_S = 0; they cannot establish it).
| Option | Rejection licenses | Conditions (§5.1) | Synthetic size / power (n = 1975, **upper bound on testable n**) | Cost |
|---|---|---|---|---|
| D0 H1 only | "serial dependence present; source/agent unresolved" | none | — | wording amendment; 0 extra runs |
| D1 replicate R (HMM LR) | "source-attributable", conditional on V1–V3 and the (S)+(A) model | V1, V2, V3; **parametric-bootstrap p required** (chi-bar invalid at the nuisance boundary and at f = 0; bootstrap never run) | pooled size ≤ .08 at f ≥ .05 (worst .080 ± .022; mean only, no supremum); power ≥ .8 at f = .05–.2 for ρ_S ≥ .05, m ≤ .15; at ρ_S = .05, m = .3 needs f = .5 (> .5 at ρ_A = .2); **n = 200: one cell only** | new code + bootstrap; f·n extra runs |
| D2 control C (shuffled source, excess statistic) | "source-attributable", conditional on V2, V4, V5 | immune to κ (V1) | calibrated in-model (pooled ≤ .073); needs f ≈ ≥ .5 in most cells; 1× to > 10× R's f | new code + shuffled packets (prep cost unmodelled); f·n extra |
| D3 R **and** C | "source-attributable" | union of D1, D2 conditions | DERIVED (P3 study review): joint false rejection ≤ min(R, C) for any **single** artefact; no protection when κ and a control shift co-occur; power ≤ C's | 2f·n extra |
| D4 audit route (`SENSITIVITY-v1.md:99`: "replicate reconstructions **or the audit**") — **not studied** | not determined | not determined | no synthetic evidence | not estimated |
**P3-2 f, and α for the P3 test** (α is a free choice only under P3-6 (ii) gate outside family; under "in family" or "replace H1" it is set by Holm and X-1) (grid f ∈ .05/.1/.2/.5; required f rises at smaller testable n; testable n — objects with ≥ 3-point timelines — is unknown before S5).
**P3-3 Run-independence mechanism** (D1/D3): separate sessions, prompt variation, seed/temperature variation — to specify; deterministic decoding with an identical prompt is the κ = 1 case (v1.2 §6).
**P3-4 p-value** (D1/D3): parametric bootstrap (required by the study and both reviews; compute cost unknown) — or chi-bar (shown invalid in two regimes; listed only for completeness).
**P3-5 Timeline alignment rule** (D1–D3; P3 v1 review F2, pre-registration requirement; V2 not simulated): fixed point set given to every run / alignment by source document ID; mismatch rule: exclude / truncate to common set / count as discordant; with its effect on size stated.
**P3-6 Multiplicity placement** (D1–D3) — see §6 X-3.
**P3-7 How the real-agent validity conditions V1–V5 are handled** (if D1–D3; V1, V3 bear on D1/D3; V4, V5 on D2/D3; V2 on D1–D3; options only, none evaluated by any study):
| Option | What it means | What a positive H1 reading can then claim | Cost / amendment |
|---|---|---|---|
| (a) accept as untested | V1–V5 declared as limitations in the prereg | "source-attributable **conditional on** V1–V5 (untested)" | wording only |
| (b) pre-S5 real-agent pilot (non-counting) | measure run agreement (κ proxy), alignability, position-0 EXTENDS rate, habit and class mix on shuffled packets, on non-S5 material | conditions supported by pilot evidence of stated precision | extra agent runs; own design study, review and human act; must finish before freezing |
| (c) in-S5 pre-registered diagnostics as gates | e.g. alignment mismatch rate, position-0 EXTENDS rate (main vs replicate), control vs main class mix (Σq²), goodness of fit | claim withheld (→ "unresolved") if a gate fails | code + gate thresholds frozen in advance; **cannot detect κ = 1** (exact non-identifiability, FACT) — so V1 needs (a), (b) or (d) |
| (d) design mitigations | position-0 emission in the model (V3); fixed point set (V2); enforced run variation (V1) | as D1–D3, with the mitigated condition removed only if the mitigation is validated | all untested; each needs a synthetic size check before freezing |
Options are combinable per condition (DERIVED). P3-7 is listed as one item; the human may decide it per condition V1–V5.
**P3-8 Misspecification checks to report** (if D1–D3; first_bias, κ, control shift): **report** as diagnostics — licenses context only, no change to the verdict; cost: code computing each check. **fold into P3-7(c) gates** — a failed check withholds the source claim (→ "unresolved"); cost: code + frozen thresholds; κ = 1 still undetectable. **none** — any source claim rests on P3-7 alone; no cost.

**Limitations carried (v1.2 §8; re-reviews):** one synthetic habit mechanism; misclassification-to-PI makes m invisible under H0; PI, lengths and n assumed; R = 50/80 (SE ≤ .07); min-f is a point estimate on a 4-level grid; frozen H1 at B = 99; post-hoc model/statistic choices; full run's 6.8 h wall time attributed (INFERENCE, reviewer) to one ≈ 6.5 h pool pause, results unaffected (per-cell seeds); v1.2's P3 re-review N1–N6 repairs were checked by the package-v2 review and re-checked by the decision-readiness review (both correct); whether that counts as the dedicated re-review is the human's X-6 call.

## 6. Cross-cutting interactions

- **X-1 α (FACT/DERIVED).** No α is frozen (§2). Every power figure in P1–P3 assumes α = 0.05. An amendment that does not fix α leaves all three decisions' readings undefined.
- **X-2 Family size × rule (DERIVED).** Worst-case Holm family = 5 + [P1 b-add: +1] + [P3 test in family: +1]. Under P2-R3 the family is fixed, so P1 b-add ⇒ always 6 and P3-in-family ⇒ 6 or 7; under R1/R2/R2b these are worst cases only. H2's α/5 m_min (66 at π = .7) rises at α/6 or α/7 (not computed); H1 and H4 at α/6 were never simulated; H2 MC power loss α/5 → α/6 is 0.01–0.04. Under R1/R2/R2b a P3 test in the family can itself be UNT (e.g. no alignable timelines, P3-5), a further random inclusion; under R3 it enters with p = 1. P2-7 would reduce the family.
- **X-3 P3 multiplicity placement (INFERENCE; options, none selected).** (i) P3 test as a new confirmatory hypothesis (family +1); (ii) a gate applied only to the wording of an H1 rejection, at a pre-registered level outside the family; (iii) replace H1's estimand with ρ_S. FWER validity of (ii) under Holm needs explicit specification and review; none was simulated.
- **X-4 P2 premise × P3 (INFERENCE).** R1/R2/R2b need conditional independence across hypotheses' inclusion events; P3 replicate/control runs add data that H1 and any P3 test share, adding dependence that R3 tolerates and the others assume away. A P3-UNT event (e.g. alignment failure) depends on the same timelines as H1, so it is a further inclusion event the R1/R2/R2b premise must cover.
- **X-5 P3 cost × S5 scope (DERIVED / INFERENCE).** The study states (v1.2 §4) ≈ f × 394 batches at 5.01 labels/batch and n = 1975 (the actual S5 batch plan was not read): f = .05/.1/.2/.5 adds ≈ 20/39/79/197 batches (≈ 5/10/20/50 %, DERIVED); D3 doubles; a P3-7(b) pilot adds runs before S5. INFERENCE: these are additional production agent runs; whether G3/G5 as currently scoped (G-LOG-0117 lists G3 open items incl. "adoption of the r5 execution environment for production S5"; G3–G5 not authorized) covers them is not determinable from the inputs and is a human scope question. Moot under D0 unless a P3-7(b) pilot is chosen. INFERENCE: a pinned model and fixed session settings (G-LOG-0117 proposal 10, rehearsal) bear on P3-3 and V1 (run correlation κ; κ = 1 is the deterministic, identical-prompt case).
- **X-6 Joint vs separate freeze (DERIVED).** P1–P3 change the same instrument and the same family. **Separate freezes** are possible, but fix the family before the others are known and need a further version, independent review and human act each, all before any S5 data. **A joint freeze** (with X-1) needs one of each, but waits for the slowest pre-freeze prerequisite chosen: the 1c design study, a P1-6 "yes" artefact model, a P2-4 design, a P3-7(b) pilot, P3-7(d) validations, or a D4 design. P3 status: v1 and v1.1 reviewed (PASS_WITH_LIMITATIONS twice); v1.2's P3 re-review N1–N6 repairs checked by the package-v2 review and re-checked by the decision-readiness review (PASS_WITH_LIMITATIONS); v1.3 (current, fixing that review's F10/F11) is unreviewed. Whether these checks count as the dedicated re-review is the human's call.

## 7. Exact human decision form (one line per item; tick one option each unless the line says otherwise)

- **X-1 α:** 0.05 / other: ___ (not studied: every power figure assumes 0.05)
- **X-6 Packaging:** one joint amendment for P1–P3 (waits for the slowest chosen pre-freeze prerequisite: 1c, P1-6 yes, P2-4 design, P3-7(b), P3-7(d), D4) / separate freezes (family fixed early; extra version, review and act each) / other · count the package-v2 and readiness re-checks as the dedicated P3 re-review: yes / no (require a dedicated re-review of the current P3 text, v1.3, first)
- **P1-1 H5 wording:** 1a exact single-premise / 1b strong pairwise dependence H ≥ h₀ / 1c multi-premise closure (new design study) / 1a∨1b either-or (only with (b-combine)) — ticking both 1a and 1b means two wordings and is valid only with (b-add)
- **P1-2 Statistic:** (a) keep exact / (b-add) H5 + H5′ / (b-sub) loev only / (b-combine) minp(exact, loev) — compatibility: 1a→(a); 1b→(b-sub); 1a+1b→(b-add) [tick both 1a and 1b]; 1a∨1b→(b-combine); 1c→P1-2..P1-6 deferred; if P2-7 moves H5 to the exploratory family, P1-2..P1-6 no longer bear on a confirmatory claim
- **P1-3 h₀ (if b):** 0.7 / 0.8 / other: ___ (admitted violations up to 30 % / 20 % as p_b → 0)
- **P1-4 Frozen parameters (if b):** s₀ ___ · e₀ ___ · D and dimension list ___ · B = 999 yes/no
- **P1-5 Effect size (if not 1c; count + list, BH over pairs; undefined under (b-combine) until defined):** yes (per-pair p-value: not studied) / no
- **P1-6 Artefact check as condition for positive reading:** yes (design required) / no
- **P2-1 Verdict rule:** R1 Holm over tested / R2 threshold m_min / R2b floor m ≥ 7 / R3 fixed family, UNT p = 1 / combined, e.g. R3 + m ≥ 7 (not studied)
- **P2-2 (if R2/R2b or combined with a threshold):** π for m_min ___ · Holm level: derived from X-1 and the family (X-2); m_min recomputed at it before freezing
- **P2-3 Outcome vocabulary REJ/NR-P/NR-U/UNT/VAC:** adopt (effects: π = ___ for H2 · k = ___ cycles for H3 · if extended scope: ρ = ___ for H1, H4 ___, H5 ___) / adopt modified (specify ___) / no (all non-rejections OPEN) · NR-P scope: H2/H3 only / also H1, H4, H5 (not studied)
- **P2-4 H3 statistic:** keep frozen (evidence against only) / commission design for a supporting test
- **P2-5 Descriptive H3 reading:** acyclic yes/no only / plus P0(acyclic) grading (unfrozen check; validity study) / neither
- **P2-6 H2 wording:** keep / reword to forward-share claim
- **P2-7 Placement (not studied):** all confirmatory / move to exploratory: H2 · H3 · H5 · H5′ (if b-add) (tick) — P2-1..P2-6 apply only to hypotheses kept confirmatory
- **P3-1 Decision rule:** D0 H1 only / D1 replicate / D2 control / D3 both / D4 audit route (not studied; implies a design study) (non-rejection = "unresolved" in all)
- **P3-2 f and α for P3 test (if D1–D3):** f = .05 / .1 / .2 / .5 / other ___ · α = ___ (only if P3-6 = gate outside family)
- **P3-3 Run-independence mechanism (if D1/D3; not studied: no evidence on κ for any mechanism):** separate sessions / prompt variation / seed-temperature variation / combination ___
- **P3-4 p-value (if D1/D3):** parametric bootstrap / chi-bar (shown invalid in two regimes)
- **P3-5 Timeline alignment (if D1–D3; not studied: V2 not simulated):** fixed point set / align by source document ID · mismatch: exclude / truncate / discordant
- **P3-6 Multiplicity placement (if D1–D3):** in family / gate outside family (FWER unspecified; not studied) / replace H1 estimand
- **P3-7 Real-agent validity conditions V1–V5 (if D1–D3; V1/V3 → D1/D3, V4/V5 → D2/D3, V2 → all; per condition if wished):** (a) accept as untested / (b) pre-S5 real-agent pilot / (c) in-S5 diagnostic gates (not for κ = 1) / (d) design mitigations (validated first)
- **P3-8 Misspecification checks (if D1–D3; first_bias · κ · control shift):** report / fold into P3-7(c) gates / none
- **X-5 S5 scope (moot under D0 unless P3-7(b)):** extra P3 runs within G3/G5 as currently scoped / G3/G5 scope to be amended / defer
