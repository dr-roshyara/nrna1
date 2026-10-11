# P1–P3 pre-registration: decision sheet v3 (one page)

> **v3 = v2 with two additions and nothing else changed:**
> 1. The section "Cost of a larger test family" exposes the reviewed family-size study (W `ea6243125`). It supersedes v3.3 X-2's "not computed".
> 2. The section "Two H5 points that must be settled before freezing" makes explicit what v3.3 already says about (b-combine).
>
> v2 (`2fcfc695…`) is kept.
>
> **Repaired after `DECISION-SHEET-v3-CHECK.md`:**
> - F1: P1-5 and P1-6 are stated as conditional, in the reviewer's wording.
> - F2: the "not evidence of a coherent theory" sentence is marked DERIVED.
> - LOW: the limitations now name the unstudied power of the added tests themselves and the possibility of an untestable P3 test.
>
> The check covered the pre-repair version `5e2d8c9d…`.

> **Summary only; it decides nothing.** The authoritative form is §7 of `P1-P3-PREREG-DECISION-PACKAGE-v3.3.md`.
> - v3.3 = v3.2 (re-check: "fit to put to the human") with one corrected recommendation line.
> - **On conflict, the package wins.** Line numbers (l.) are v3.2's; in v3.3 add 6 to any line after l.33 (L1 of `DECISION-SHEET-v2-CHECK.md`).
> - v2 of this sheet repairs S1–S9 of `DECISION-SHEET-CHECK.md`; v1 is kept.
> - **Amendments:** any amendment needs a new pre-registration version, a re-freeze, an independent review and your act, all **before any S5 data**. G-LOG-0117 records Decision D as OPEN; INFERENCE: it stays open until such an act.

## Why decisions are needed (FACT, reviewed)

| Hypothesis | Defect in the frozen design |
|---|---|
| **H5** | As worded, it cannot fail: implications always form a closure system. The frozen test checks only excess *exact single-premise* implications. Its power is ≤ 0.04 for one near-implication at ε ≥ 0.5 %, and ≤ 0.42 with four. |
| **H3** | The frozen test is upper-tailed on 2- and 3-cycles, so it **can never support "the graph is a DAG"**. |
| **H2** | It needs m ≥ 28 / 66 / 262 dated relations for power 0.8 at π = .8 / .7 / .6 (α/5). Its "acyclic" half is not tested. |
| **H1** | It rejects under pure agent habit. Separating source from agent depends on real-agent conditions (V1–V5) that no synthetic study can test. |

## Cost of a larger test family (FACT; `family-size-cost-v1/`, review PASS_WITH_LIMITATIONS)

**What sets the family size.** It is not fixed in advance. It follows from the joint choices:

| Choice | Effect on family size |
|---|---|
| P1-2 = (b-add) | adds a 6th test |
| P3-6 = in family | adds one test |
| P2-7 (moving H2, H3 or H5 to exploratory) | removes tests |
| P2-1 R3 | fixed family |
| P2-1 R1/R2/R2b | random family |

**Cost at α = 0.05 (assumed).** These are synthetic design results, not S5 evidence:

| Quantity | 5 tests (α/5) | 6 tests (α/6) | 7 tests (α/7) |
|---|---|---|---|
| H2 dated relations for 80 % power, π = .8 / .7 / .6 (exact; independently recomputed) | 28 / 66 / 262 | 30 / 69 / 276 | 31 / 71 / 284 |
| H1 and H4: largest first-step power loss in any simulated setting (SE ≈ .03) | — | ≤ .07 | ≤ .10 |

- **How to read these figures:** they are **Holm first-step (worst-case) costs**. Under Holm, each hypothesis's actual power is at least this, and its m_min is at most this.
- **Where the loss falls:** it is concentrated where power is .3–.8, that is, on effects that are already borderline. Calibration holds at α/6 and α/7.
- **Limitations** (recorded in the study and its review):
  - R = 100 per H1/H4 cell; synthetic generators; α not yet fixed.
  - H3 and H5 are not studied, and **neither are the added tests themselves (H5′, a P3 test)**: their own power at α/6 or α/7 is unknown.
  - Under R1/R2/R2b a P3 test in the family can itself be untestable (X-2).
- **What it settles:** the study measures cost only. It does not say whether a larger family is scientifically justified.

## Two H5 points relevant before freezing (FACT, from v3.3)

1. **(b-combine) does not identify which disjunct produced a rejection.** A rejection under 1a∨1b means "exact implications *or* strong pairwise dependence beyond the margins", without saying which. *DERIVED (not stated in v3.3):* so a rejection alone does not establish a coherent implication theory.
2. **Under (b-combine), the P1-5 "qualifying pairs" effect-size rule is undefined.**
   - If P1-5 = yes under (b-combine), "qualifying pairs" must be defined before freezing.
   - If P1-6 = yes, an artefact model must be designed before freezing (X-6).
   - Both are choices, not obligations: under P1-5 = no, a (b) rejection stays an existence test.

## Tier 1: decisions that shape the rest

| # | Question | Options | Main consequence |
|---|---|---|---|
| **X-1** | α | 0.05 / other | Every computed power figure assumes 0.05; "other" means recomputing |
| **P1-1 + P1-2** | What H5 claims, and the matching test | 1a exact → (a) keep exact · 1b strong dependence H ≥ h₀ → (b-sub) · 1a+1b → (b-add, a 6th test) · 1a∨1b either-or → (b-combine, one test) · 1c multi-premise closure → new design study | **Under (a), an S5 null is uninformative about near-implications and never reads "no excess"** (power 1.00 for exact implications in two profiles). Every (b) option is an existence test with untested specificity. The only recommendation in the package is the orchestrator's (INFERENCE, *corrected in v3.3*): **1a∨1b with (b-combine)**, h₀ = 0.8, e₀ = 10, with effect size and artefact check, batched with P2/P3. h₀ = 0.8 admits up to 20 % violations as p_b → 0 (C-2) |
| **P2-1** | Verdict rule for untestable outcomes | R1 Holm over tested · R2 threshold m_min · R2b floor m ≥ 7 · R3 fixed family, untestable = p 1 · combined (not studied) | **Only R3 keeps FWER without an independence premise,** and that premise may fail here (shared `file_position`). Untestable outcomes remain under every rule and read OPEN |
| **P2-4** | H3 statistic | keep frozen (evidence *against* DAG only) / commission a supporting test | If kept, H3 can never be confirmed **by the frozen test**; P2-5's descriptive reading remains |
| **P2-7** | Placement (not studied) | all confirmatory / move to exploratory: H2 · H3 · H5 · H5′ (if b-add) | Changes the family. P1-2…P1-6 then no longer bear on a confirmatory claim for H5, and P2-1…P2-6 apply only to hypotheses kept confirmatory |
| **P3-1** | Source-vs-agent rule for H1 | D0 H1 only · D1 replicate · D2 shuffled control · D3 both · D4 audit (not studied; implies a design study) | Non-rejection = "unresolved" under every rule. D1–D3 add ≈ 20–197 batches (f = .05–.5); D3 doubles that |
| **P3-6** | Multiplicity placement (if D1–D3) | in family / gate outside family (FWER unspecified; not studied) / replace H1 estimand | "In family" enlarges the family |
| **X-6** | Packaging | one joint amendment / separate freezes / other | A joint amendment waits for the slowest pre-freeze study you commission. Separate freezes fix the family early and need extra versions, reviews and acts |

## Tier 2: conditional follow-ons

- **For any H5 option except 1c:**
  - P1-5: effect size. "Qualifying pairs" is defined per statistic and is undefined under (b-combine) until defined; the per-pair p-value is not studied.
  - P1-6: artefact check; P1-6 itself is unconditional (l.181).
- **If any (b):**
  - P1-3: h₀ = 0.7 / 0.8 / other ___ (admitted violations up to 30 % / 20 % as p_b → 0).
  - P1-4: frozen parameters (s₀, e₀, D and dimension list, B = 999).
- **If R2, R2b or a combined threshold:** P2-2, π for m_min. The Holm level is "derived from X-1 and the family". How it is derived when the family is random is **open**; the worst case is one reading.
- **For H2/H3 in general:**
  - P2-3: outcome vocabulary and effect sizes.
  - P2-5: descriptive acyclic reading.
  - P2-6: H2 wording.
- **If D1–D3:**
  - P3-2: f = .05 / .1 / .2 / .5 / other. Its own α applies only if P3-6 = gate outside family.
  - P3-5: timeline alignment (not studied).
  - **P3-7: real-agent conditions V1–V5, decidable per condition.** Options: (a) accept as untested / (b) a pre-S5 real-agent pilot / (c) gates inside S5 (not for κ = 1) / (d) design mitigations (validated first).
  - P3-8: misspecification checks.
- **If D1 or D3:**
  - P3-3: run-independence mechanism (not studied).
  - P3-4: parametric bootstrap or chi-bar (chi-bar shown invalid in two regimes).
- **X-5, S5 scope:** extra P3 runs within G3/G5 as currently scoped / G3/G5 scope to be amended / defer. Moot under D0 unless a P3-7(b) pilot is chosen.

## Tier 3: procedural

**X-6, second part:** do the package-v2 review and the decision-readiness review count as the dedicated re-review of P3 (v3.2/v3.3 l.175)? *Added by this sheet:* the readiness re-check has since covered v1.2 → v1.3 and found v1.3 PASS. **No reviewer verdict is an acceptance act.**

## Known minor items in v3.3 (INFO; not repaired)

1. The 1b note "matches (b-sub)" (l.80) is correct but missing from the change log.
2. l.49 "re-check pending" and l.170 "v1.3 … unreviewed" are out of date: the re-check passed v1.3.
3. l.51 should read "unchanged v1→v1.3".

## Suggested order of deciding (procedural; selects no option)

1. X-1.
2. The items that fix the family size: P1-2, P2-1, P2-7 and P3-6 (per X-2), together with P1-1 and P3-1, which they depend on.
3. The remaining Tier-1 item (P2-4) and the Tier-2 items each choice opens.
4. X-6 last, because its cost depends on which pre-freeze studies were chosen.
