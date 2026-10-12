# H5 eligibility-null protocol v0: independent adversarial review (record)

> **Provenance.** This is a fresh-context, read-only reviewer subagent's report, 2026-10-12. The orchestrator transcribed it from the hand-back; the substance is unchanged and the wording condensed.
> - **Inputs:** `H5-ELIGIBILITY-NULL-PROTOCOL-v0.md` (sha `2063368fbd562859…`) and its §1 sources at W `42b52de10`, plus `scripts/p3b_s3_mechanical_prep.py`.
> - **Data:** none read; no restricted path opened.
> - **Orchestrator spot checks:**
>   - NEGATIVE-CENSUS is assigned per label when n_hits == 0 (`p3b_s3_mechanical_prep.py` l.530-533).
>   - Hubs get no stage 2 (`p3b_s5_prepare.py` l.211-217).
>   - E[TV] ≈ ½√(2K/πN) is 0.020 at K = 250 and 0.109 at K = 7455 (N = 10⁵).
> - **Superseded for confirmatory purposes by G-LOG-0126** (H5 moved to exploratory). The protocol was never revised, implemented or run.

**Verdict: PASS WITH REQUIRED CORRECTIONS.** No fatal flaws. It authorizes no run.

The 12 sha256 prefixes match at `42b52de10`. Line citations are correct to within about ±3 lines: the disagreement-ESCALATED rule is at verify l.926, the hub rule at l.928-937.

## Required corrections

- **R1.** Framing the question as "size inflation" is a category error. Under correlated masks, X = E∘Bern(q) is not uniform on 𝒳(r,c), so null A's H0 is false. The study measures specificity against eligibility-induced dependence (P1-6; H5-DESIGN-v1.1 l.81), not calibration.
- **R2.** S3 is vacuous, because B ≡ A in law under M0. Benchmark B's power under masks against B's own power in M0, with a margin δ fixed in advance.
- **R3.** The enumeration validation fails even a perfect sampler (E[TV] ≈ 0.11 at K = 7455). Use the exact transition matrix: check symmetry, communicating classes and the exact total-variation distance after 5n steps. Add adversarial masks.
- **R4.** Reducibility is real. Counterexample: E = 1 − I (3×3) with unit margins has two states, and neither is reachable from the other. The kernel is symmetric, however, so B is uniform on X_obs's class and remains valid conditionally; reducibility costs power, not validity. Validate symmetry and within-class mixing, and report class size and degenerate nulls.
- **R5.** The fallback B2 is not acceptable:
  - it suffers incidental-parameter bias with about 1975 row parameters;
  - α = ±∞ at r = 0 or r = ΣE;
  - margins are not fixed, so eligibility rules vary across draws and B2 is not a permutation test.
  
  Replace it with a Markov basis of longer-cycle moves, or with exact sequential importance sampling, or make the fallback "H5 → exploratory".
- **R6.** E was defined incompletely:
  - NEGATIVE-CENSUS is per label, so it zeroes the whole row;
  - hubs have no stage 2, so every hub cell is ineligible;
  - the mask label "Z3 ∪ Z1" should read "Z3 ∪ Z2";
  - the only column-structured mechanism is Z1, from the derive_families completeness template.
  
  Define E only from capture and stage-1 records. Add a template-generated mask.
- **R7.** The call rules are inconsistent:
  - at a true rate of 0.05, the Wilson upper bound at R = 1000 (0.0653) exceeds 0.064, so the cell is called "inconclusive";
  - the "inflated" rule and S1 disagree;
  - there are no thresholds at 0.01 or 0.05/7;
  - no multiplicity control applies across the calls.
  
  Fix the thresholds per level, apply Bonferroni across cells, make the escalation to R = 4000 cumulative, and add a terminal rule.
- **R8.** Degrees of freedom left open: the drop order names "M2 power cells", which do not exist; no budget is set; l.3 contradicts §6.1.
- **R9.** Some choices sit close to corpus-derived figures:
  - hub share 0.05, near the frozen 66/1975;
  - Q-rare and Q-ceil copy H5-DESIGN profiles that are post hoc and follow "the pilot's own pattern".
  
  Disclose these sources or justify the values independently.

## Acceptable limitations

- Chains start at X_obs (inherited).
- Mixing is slower under masks.
- The decided statistics count violations forced by structural zeros.
- The number of all-zero real rows is unknown.

## §7 points

1. B changes the claim: it tests dependence "beyond margins and eligibility", whereas the decided claim is "beyond margins".
   - Nested-eligibility domain dependence: A rejects and B is silent.
   - Template mechanics: A rejects with no domain content.
   - B is the exact conditional test of Rasch quasi-independence on eligible cells.
2. Z2 and Z3 are row-level and Z1 is template-generated; none was represented. FIREWALL-BLOCKED, disagreement-ESCALATED and GENUINELY-UNDEFINED are zeros on eligible cells and are not modelled.
3. The kernel is symmetric; the validation test was miscalibrated.
4. SE = 0.00689. Min-p granularity of 1/1000 resolves 0.05/7.
5. B is degenerate on sparse rows and rows with a single eligible column (D4 verified).
6. No outcome data were used; the disclosure gap is R9.
7. Replacing Model 0 is a P1-2 change.
8. D1 is verified. The frozen prereg uses all objects as rows (l.168), while the s5-plan claim scope is non-hub (l.40-43). "≥ 1 eligible cell" ≠ "non-hub".

**Smallest decisive design (reviewer's inference):** exact-kernel verification, then A vs B under template, block and nested masks at n = 1975, then B's power in the masked cells.

**Is a principal P1-2 decision needed? Yes.** Package l.90 states "Model 0 = frozen curveball" for every option. B would also change what a rejection licenses and would add frozen items (the definition of E and the row rule).
