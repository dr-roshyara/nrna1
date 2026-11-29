# P1–P3 pre-registration: decision sheet (one page)

> **Summary only; it decides nothing.** The authoritative form is §7 of `P1-P3-PREREG-DECISION-PACKAGE-v3.2.md` (sha `cab66370…285d8fb`; W `899c107d1`, `research/pass-0d-prereg-amendment-studies/`).
> - **Review status:** decision-readiness re-check PASS_WITH_LIMITATIONS, "fit to put to the human".
> - **On conflict, the package wins.** Line numbers (l.) refer to v3.2.
> - **Amendments:** any amendment needs a new pre-registration version, a re-freeze, an independent review and your act, all **before any S5 data** (G-LOG-0117 Decision D stays OPEN until then).

## Why decisions are needed (FACT, reviewed)

| Hypothesis | Defect in the frozen design |
|---|---|
| **H5** | As worded, it cannot fail: implications always form a closure system. The frozen test checks only excess *exact single-premise* implications. Its power is ≤ 0.04 for one near-implication at ε ≥ 0.5 %, and ≤ 0.42 with four. |
| **H3** | The frozen test is upper-tailed on 2- and 3-cycles, so it **can never support "the graph is a DAG"**. |
| **H2** | It needs m ≥ 28 / 66 / 262 dated relations for power 0.8 at π = .8 / .7 / .6 (α/5). Its "acyclic" half is not tested at all. |
| **H1** | It rejects under pure agent habit. Separating source from agent depends on real-agent conditions (V1–V5) that no synthetic study can test. |

## Tier 1: six decisions that shape everything else

| # | Question | Options | Main consequence |
|---|---|---|---|
| **X-1** | α | 0.05 / other | Every computed power figure assumes 0.05. "Other" means recomputing |
| **P1-1 + P1-2** | What H5 claims, and the matching test | 1a exact → (a) keep exact · 1b strong dependence H ≥ h₀ → (b-sub) · 1a+1b → (b-add, a 6th test) · 1a∨1b → (b-combine, one test) · 1c multi-premise closure → new design study | Under (a), an S5 null on H5 is uninformative. Every (b) option is an existence test with untested specificity. The only recommendation in the package is the orchestrator's: 1b with (b-combine), labelled INFERENCE |
| **P2-1** | Verdict rule for untestable outcomes | R1 Holm over tested · R2 threshold m_min · R2b floor m ≥ 7 · R3 fixed family, untestable = p 1 · combined (not studied) | **Only R3 keeps FWER without an independence premise,** and that premise may fail here (shared `file_position`). Untestable outcomes remain under every rule and read OPEN |
| **P2-4** | H3 statistic | keep frozen (evidence *against* DAG only) / commission a supporting test | If kept, H3 can never be confirmed |
| **P3-1** | Source-vs-agent rule for H1 | D0 H1 only · D1 replicate · D2 shuffled control · D3 both · D4 audit (not studied) | Under every rule, non-rejection = "unresolved". D1–D3 add ≈ 20–197 batches (f = .05–.5); D3 doubles that |
| **X-6** | Packaging | one joint amendment / separate freezes | A joint amendment waits for the slowest pre-freeze study you commission. Separate freezes fix the family early and need extra versions, reviews and acts |

## Tier 2: conditional follow-ons (only if the Tier-1 choice applies)

- **If any (b) for H5:**
  - P1-3: h₀ (0.7 / 0.8; at most 30 % / 20 % violations as p_b → 0).
  - P1-4: frozen parameters.
  - P1-5: effect size, if not 1c.
  - P1-6: artefact check.
- **If R2, R2b or a combined threshold:** P2-2, π for m_min. The Holm level is **derived** from X-1 and the family; at R1/R2/R2b, read it as the worst case.
- **For H2/H3 in general:**
  - P2-3: outcome vocabulary and effect sizes.
  - P2-5: descriptive acyclic reading.
  - P2-6: H2 wording.
  - P2-7: move H2, H3, H5 or H5′ to exploratory (not studied). Whatever moves is no longer covered by P1-2…P1-6 or P2-1…P2-6.
- **If D1–D3 for H1:**
  - P3-2: f and α.
  - P3-3: run-independence mechanism (not studied).
  - P3-4: parametric bootstrap or chi-bar (chi-bar shown invalid in two regimes).
  - P3-5: timeline alignment (not studied).
  - P3-6: multiplicity placement.
  - **P3-7: how V1–V5 are handled.** Options: accept as untested / a pre-S5 real-agent pilot / gates inside S5 (blind to κ = 1) / design changes.
  - P3-8: misspecification checks.
  - X-5: whether the extra runs fit G3/G5 as currently scoped.

## Tier 3: procedural

**X-6, second part:** do the package-v2 review, the decision-readiness review and its re-check together count as the dedicated re-review of P3? The re-check covered the v1.2 → v1.3 change and found v1.3 **PASS**. **No reviewer verdict is an acceptance act.**

## Known minor items in v3.2 (INFO; not repaired, so the reviewed version stays final)

1. The 1b note "matches (b-sub)" (l.80) is correct but missing from the change log.
2. l.49 "re-check pending" and l.170 "v1.3 … unreviewed" are now out of date: the re-check passed v1.3.
3. l.51 should read "unchanged v1→v1.3".
4. The P2-2 Holm level under the random-family rules R1/R2/R2b is a worst-case reading. This is a design detail for P2-1/P2-2.

## Suggested order of deciding (procedural, not scientific)

1. X-1.
2. Then P1-1/P1-2, P2-1, P2-4 and P3-1, since these fix the family size (X-2).
3. Then the Tier-2 items each choice opens.
4. Then X-6.
