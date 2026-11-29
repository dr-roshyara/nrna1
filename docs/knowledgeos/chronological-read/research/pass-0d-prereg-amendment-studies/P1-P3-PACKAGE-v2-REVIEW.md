# Independent review: P1-P3-PREREG-DECISION-PACKAGE-v2 (read-only; decides nothing)

**VERDICT: PASS_WITH_LIMITATIONS.** Every number I checked matches its source study, review or the P3 JSON, and P3 v1.2's N1–N6 repairs are correct. Three things should be fixed in the text before the human ticks the form: one internal neutrality contradiction (X-6), P1 couplings the form does not encode, and one mislabelled review severity.

**Integrity.** Package `6258184f…3ac37` and P3 v1.2 `411d4b55…1863c` match the brief. These also match: `prereg_v1.py` `eb6291ab…a1f5`, the ledger `0cd31b95…`, SENSITIVITY `ded0a41a…`, H5 v1.1 `ae3c9647…`, P2 v1.1 `9ba31c9e…`, the P3 JSON `bf414cc6…`, every review file (`ed43e22c`, `c4a56d9d`, `6d2f8d2b`, `c30c7e30`, `265625ec`, `2827d9fc`), the old P1 package `4274278a…` and the v1 package `1442bea8…`. A diff of v1 against v2 confirms that only §1 (P3 rows), §5, §6 X-5/X-6 and §7 (P3 lines and X-6) changed. I wrote nothing except this file.

## Q1 Faithfulness: 22 spot checks, 21 match
- **P1:** C-1 CEIL 0.56/0.23 and 0.04/0.00 (v1.1:68-69) ✓. C-2: the limits 30 %/20 % follow from (1−h₀)(1−p_b) ✓, and 25.5/17 % at p_b = .15 ✓ (re-review N-1). C-3: 0.37 at e₀ = 5 and 0.13 (re-review N-2) ✓. C-4: 0.01/0.02/0.00 (v1.1:76) ✓. P1-3 table ✓. (b-combine) size ≤ .014 and "within .11" ✓. H2 loss .01–.04 ✓. Probe R = 60 / SE ≈ .02 ✓. F-7 correct value `loev_h0.7_s30_e10` ✓.
- **P2:** m_min 28/66/262 and UMP 16/37/153 ✓. FWER .039/.044/.042/.034 and P(UNT) .20/1.0/.61/.20 ✓. X1 .0535 and 0.70–0.99 ✓. m = 6 all-forward .051 at α/5 (re-review F5) ✓. VAC 1/30 and <.05 2/30 ✓. The `file_position` premise ✓.
- **P3 (recomputed from the JSON):** pooled R ≤ .080 ± .022 and C ≤ .073 ✓. f = 0 .147 and hetero .60 ✓. κ = .5 .94–1.0 ✓. first_bias .24–.28 / .06–.12 ✓. Control ×0.5 .22/.52/.80/1.0 ✓. Σq² .28/.228/.363 ✓. Min-f claims, including the single n = 200 cell, ✓. Cost 20/39/79/197 ✓. G-LOG-0117 quotes (Decision D OPEN, proposal 10, G3 open items, G3–G5 not authorized) ✓.
- **The one mismatch (F3 below):** §1 lists "n = 1975 scope" among the MAJOR findings of the P3 v1 review. The review rates it MODERATE (review F3).
- **Limitations carried:** all re-review limitations of P1, P2 and P3 appear, and none is softened. Two small omissions, which remove nothing material: P1 power was computed at B = 499 (biased slightly low at α/6), and that MC budget cannot separate CEIL 2 %. P2's F5 and F9 remain PARTIAL, which the package carries only implicitly.

## Q2 Separation: interactions X-1 to X-5 are correct; some couplings are unstated
- **Correct:** X-2's family arithmetic (5 / +1 / +1; under R3, 6 or 7). X-1 (α not frozen). X-3 (FWER of the outside-family gate unspecified). X-4. X-5's cost figures.
- **Unstated:** see F2, F4 and F5.

## Q3 Neutrality
- The package selects no option.
- The orchestrator's P1 recommendation is labelled INFERENCE, attributed, and its h₀ rationale is flagged as corrected by C-2 ✓. Only P1 carries a recommendation, so that is an asymmetry, but it is disclosed.
- **Exception, F1:** X-6 states as DERIVED that P1–P3 "must be frozen together", yet §7 offers "P1 frozen alone".

## Q4 Completeness of options
- The main tables (P1-2, P2-1, P3-1, P3-7) state estimand, what each outcome licenses, assumptions and cost.
- The one-line items (P1-5, P2-4, P2-5, P2-6, P3-2, P3-8) give options without per-option licences or costs (F6).
- Some reasonable options are missing (F5).

## Q5 Governance
- Correct: any amendment needs a new version, re-freeze, independent review and a human act, all before any S5 data (§2, X-6). Decision D is OPEN. The package claims no authority.
- **Minor wording, F7:** §1 calls v1.2 "accepted text". No act or review had accepted it. X-5's option "G3/G5 as drafted" cites no G3/G5 draft.

## Q6 P3 v1.2: N1–N6 checked against `P3-SOURCE-AGENT-v1.json`
| Finding | Status | Evidence |
|---|---|---|
| N1 | correct | 16/240, 11/240, 7/240, 10/240 = .067 / .046 / .029 / .042 |
| N2 | correct | R at f = .5 is .96 / .90 / .78; C is .28 / .20 / .16 |
| N3 | correct | At ρ_S = .1 and .2 with m = .3, R reaches .8 at f ≤ .2 |
| N4 | correct | 0/150 at ρ_A = 0 vs 22/150 at ρ_A = .2; labelled INFERENCE |
| N5 | correct | Mixture Σq² .228 and .363; SEs .047 and .060 |
| N6 | correct | "Near nominal" labelled INFERENCE (§7.3) |
| F1 | done | The "only if" phrasing is gone; the heuristic is labelled INFERENCE |

Also correct: v1.2's §3b α = .01 bounds (.027 / .025), κ = 1 fits (.201 / 0 / 0), f = 0 power .96, and the ctrl_shift figures (.22/.32/.52/.70 → .08/.22/.24/.38). I found no new error in v1.2.

## Findings
1. **MODERATE (neutrality). X-6's "must" pre-empts the packaging choice that §7 offers.**
   - X-6 states as DERIVED that "All three … must be frozen together in one new version".
   - Freezing P1 alone and amending again before S5 is logically possible. The only cost is that the family size gets fixed early, or is re-frozen later.
   - *Repair:* write "freezing separately fixes the family before the others are known, and needs another version, review and act before S5". Drop "must".
2. **MODERATE (hidden coupling). P1-1 and P1-2 are not independent, and §7 lets the human tick incoherent pairs.**
   - Examples: 1a with (b-sub); 1c with any statistic.
   - (b-add) needs two wordings (H5 and H5′), but the form allows one.
   - (b-combine) licenses "either/or", which matches neither 1a nor 1b.
   - *Repair:* add a compatibility line: 1a→(a); 1b→(b-sub); 1a+1b→(b-add) or (b-combine); 1c→P1-2 to P1-6 deferred to a design study.
3. **MINOR (error).** §1 lists "n = 1975 scope" as a MAJOR finding of the P3 v1 review; the review rates it MODERATE (F3). *Repair:* "MAJOR: F1, F2; MODERATE: F3–F5".
4. **MINOR (coupling). The α item and the multiplicity item are not independent.**
   - P3-2 asks for a free α for the P3 test, but under P3-6 "in family" or "replace H1" that α is set by Holm and X-1.
   - Under R1, R2 or R2b the P3 test itself can be UNT (for example, no alignable timelines), which adds another random inclusion.
   - *Repair:* make P3-2's α conditional on P3-6 (ii), and add the P3-UNT case to X-2 and X-4.
5. **MINOR (missing options).**
   - SENSITIVITY P3 also names "the audit" as a source-vs-agent route. It is neither offered nor marked as unstudied.
   - P2-1 does not list combined rules, for example R3 with the m ≥ 7 floor (not simulated).
   - Moving H2/H3 (or H5) to the exploratory family is not listed.
   - P2-3's NR-P needs pre-registered effect sizes. The package does not say whether this applies to H1, H4 and H5.
   - *Repair:* list these as options, each marked "not studied".
6. **MINOR (incomplete licences or costs).**
   - P1-5 (BH needs new code: `run()` never calls `bh`), P2-6 and P3-8 lack "licenses / cost" per option.
   - P1-2 (a) "≈ 0 for ε ≥ 0.5 %" holds at k = 1 only (0.42 at k = 4).
   - (b-add) "weak CEIL ≥ 1 %" understates CEIL: 0.82/0.75 at 0.5 % and 0.88 at ε = 0 for h0.7.
   - *Repair:* add one clause each.
7. **MINOR (status wording). §1 calls P3 v1.2 "accepted text"; nothing accepted it.**
   - *Repair:* call it "current text". The re-check it lacked is supplied by this review, which is not an acceptance.
   - Also, X-5's "as drafted" should cite a draft or read "as currently scoped".
8. **INFO (consistency).** C-4 also contradicts H5 v1.1 l.108 ("falls with n") and ledger :66 ("→ 0 as n grows"). The package cites the ledger row in §3(iii) without noting the conflict. *Repair:* add one clause.
9. **INFO.** P1 limitations should add power B = 499 (biased slightly low at α/6) and that CEIL 2 % is not resolvable at R = 100.

None of these changes a number the human relies on. Findings 1–2 should be repaired before the form is used; findings 3–9 are text-only.
