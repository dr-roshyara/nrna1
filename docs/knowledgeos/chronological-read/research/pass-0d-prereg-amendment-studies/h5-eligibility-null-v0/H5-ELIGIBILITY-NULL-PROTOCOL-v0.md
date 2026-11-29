# H5 eligibility-null study: protocol v0 (DRAFT, for independent review)

**Status:** draft, not reviewed and not approved, so nothing may run except the self-tests in §6.1. The study is EXPLORATORY and NON-CONFIRMATORY. It is not S5 evidence.

**Boundaries:**
- It uses no corpus, discovery input, hold-out or S5 data.
- No parameter is taken from observed corpus-derived prevalences.
- The H5 statistic, α, e₀, s₀, B and h₀ are as decided by the principal.
- D = 12 is a design condition here; its approval is pending, and this study does not decide it.

## 1. Evidence map

W = `nrna1-s5-g1` @ `42b52de10` (`s-series/s5-r7-v29-repair`). CR = `docs/knowledgeos/chronological-read`.

| Source | sha256 (16) | Location used |
|---|---|---|
| `research/pass-0d-prereg-amendment-studies/P1-P3-PREREG-DECISION-PACKAGE-v3.3.md` (authoritative) | f8a757d118b69260 | §7 P1-2 l.90-97 (Model 0 = frozen curveball for every option; b-combine row l.96), P1-4 l.100 |
| `…/P1-P3-DECISION-SHEET-v3.md` (summary) | 5d8e2a7a86e7292d | — |
| `…/h5-design-v1/H5-DESIGN-v1.1.md` | ae3c964762eb6aa7 | l.24-32 design; l.81 "untested: multi-dimension latent dependence, reconstruction artefacts"; l.132 D = 10 |
| `…/h5-design-v1/h5_design_v1.py` | e88d7a0b0737a8ef | l.96-116 curveball chains; l.130-158 stats (loev l.152-158); l.162-186 min-p |
| `…/h5-design-v1/H5-DESIGN-v1.json` | e2c664a499aae543 | prior results (D = 10) |
| `research/prereg_v1.py` (FROZEN) | eb6291abfe0653ea | l.96-102 `implications` (support ≥ 3); l.105-115 `m0_h5` curveball, 5n steps; l.168-172 H5 rows = FOUND set per object, dims = union of absence keys, all objects as rows |
| `research/structures_v0.py` | e06bc8e57aaa2bb7 | l.86-92 same row construction |
| `scripts/derive_families.py` | 5ad6d12e5bbddc2d | l.39-52 the 12 completeness dimensions |
| `scripts/derive_reconciliation_objects.py` | 7b0e66db3d00efd5 | l.56 absences = NOT-EVIDENCED-IN-CAPTURE dimensions only |
| `scripts/p3b_s5_prepare.py` | 9eb2ce711873443d | l.98 resolution ∈ {FOUND, GENUINELY-UNDEFINED-AFTER-CENSUS, FIREWALL-BLOCKED, ESCALATED} |
| `scripts/p3b_s5_verify.py` | 238bf4870b92de26 | l.800-801 dims = slice DIMENSION records; l.903-906 absences keys = those records; l.926-935 hub hit-bearing dim ⇒ ESCALATED (FOUND forbidden); l.937-950 FOUND needs a FOUND hit disposition and a PRIMARY source; l.942 FOUND forbidden on NEGATIVE-CENSUS; census-reading disagreement ⇒ ESCALATED (l.924) |
| `audit-p3b/20260925_0106_s5-plan-v2.3.md` | f89a16824efaeea0 | l.40-43 absence claim scope = non-hub labels [FROZEN]; hubs listed as unresolved (LOAD) |

## 2. Formal problem statement

**Matrix.**
- X ∈ {0,1}^{n×D}. Rows are S5 objects (labels); columns are the absence dimensions (D = 12 proposed).
- X_ld = 1 iff `absences[d].resolution == FOUND` (prereg_v1 l.168).

**Eligibility.** E ∈ {0,1}^{n×D}, with E_ld = 1 iff FOUND is *permitted* by the instrument:
- d is NOT-EVIDENCED in label l's capture, so an `absences[d]` entry exists (derive_reconciliation_objects l.56);
- d is not NEGATIVE-CENSUS for l (verify l.942);
- l is not a hub with a stage-1 hit on d (verify l.926-935).

So X ≤ E element-wise. There are three kinds of structural zero:
- (Z1) present in capture, with no absence entry;
- (Z2) NEGATIVE-CENSUS;
- (Z3) hub hit-bearing, which resolves to ESCALATED.

Eligible cells can also be 0 for several reasons: the resolution is GENUINELY-UNDEFINED, FIREWALL-BLOCKED, or ESCALATED by disagreement.

**Statistic (decided).** T = (b-combine) = joint permutation min-p of two components:
- T_exact: the number of ordered pairs (a,b) with n_a ≥ 3 and v_ab = 0 (prereg_v1 l.96-102);
- T_loev: the number of ordered pairs with n_a ≥ s₀ = 10, E_ab = n_a(n − n_b)/n ≥ e₀ = 10, n_b < n, and H_ab = 1 − v_ab/E_ab ≥ h₀ = 0.8 (h5_design_v1 l.152-158).

The min-p is computed as in h5_design_v1 l.177-186. Reject H0 if p ≤ the applying Holm level (α = 0.05 family-wise; this study reports p ≤ 0.05, ≤ 0.05/5 and ≤ 0.05/7).

**Null A (existing, frozen).**
- The curveball (prereg_v1 l.105-115) samples uniformly from 𝒳(r, c) = {Y : row sums r, column sums c}, run for 5n steps from X.
- Implicit assumption: under H0 every 0/1 arrangement with the observed margins is equally likely. That is, all cells are exchangeable up to the margins (the Rasch/row-column-sum argument, H5-DESIGN-v1.1 F-3).

**The incompatibility (to be tested, not assumed).**
- Under the instrument, H0 ("no dependence among FOUND dimensions beyond margins") is more naturally Y ∈ 𝒳(r, c; E) = {Y ∈ 𝒳(r, c) : Y ≤ E}.
- Null A instead places 1s into structurally ineligible cells.
- If E has dependence across columns that row sums do not absorb (block or nested co-eligibility), then X inherits that co-occurrence, and null A counts it as excess. **This is a mechanically induced, not domain, dependence.**
- The direction is not fixed:
  - correlated co-eligibility should inflate rejection;
  - anti-correlated eligibility (b ineligible wherever a is eligible) forces violations of a⇒b and should deflate it.

**Derived facts relevant to the design (no simulation needed).**
- D1: An all-zero row is invariant under both nulls. It still changes n, and therefore E_ab = n_a(1 − n_b/n) and H_ab.
  - Adding k all-zero rows multiplies (n − n_b)/n towards 1, which raises E_ab and raises H_ab when v_ab > 0.
  - So **the row-inclusion rule changes T_loev**, though not T_exact, and not the validity of either permutation test.
- D2: An all-zero column (a dimension never FOUND) is inert under both nulls.
- D3: Both statistics depend only on the multiset of columns, so dimension order is irrelevant.
- D4: Under null B, a row with r_l = Σ_d E_ld (fully FOUND on every eligible cell), or with r_l = 0, is fixed.
  - Rows whose eligible set is a single column are fixed.
  - So effective randomisation can be small when E is sparse; this must be measured (§4.5).

## 3. Hypotheses of the study (stated before running)

**S1.** Under H0 with structural masks M3 (block) or M4 (nested), null A's rejection rate at 0.05 exceeds 0.05 + 2·MC-SE. *Prediction:* yes for M3 and M4, no for M0 and M1, and partly for M2 (absorbed by row sums).

**S2.** Under H0, null B's rejection rate at 0.05 is ≤ 0.05 + 2·MC-SE in every mask condition.

**S3.** Under genuine dependence planted independently of E (§4.3), null B's power is no more than 0.10 below null A's in the mask-free baseline M0. B equals A when E ≡ 1, which is an implementation check.

**S4.** Results hold under the rare-antecedent, small-n and near-ceiling profiles, or the failures are characterised.

A failure of S2 means that null B also fails, so neither null supports a confirmatory reading under that condition.

## 4. Data-generating mechanisms (synthetic; parameters fixed a priori, not from data)

### 4.1 Eligibility masks E (D = 12 primary; D = 10 baseline only, for continuity with H5-DESIGN-v1)

| Mask | Generator | Purpose |
|---|---|---|
| M0 | E ≡ 1 | baseline: no structural zeros |
| M1 | E_ld ~ Bern(π_d) independently, π_d evenly spaced in [0.3, 0.9] | independent structural zeros |
| M2 | E_ld = 1[z_l + u_ld > τ_d], with z_l ~ N(0,1) a row factor, u ~ N(0,1) and τ_d set for π_d as in M1 | row-level co-eligibility (expected largely absorbed by row sums) |
| M3 | blocks of 4 dimensions; E_ld = 1[w_{l,b(d)} + u_ld > τ_d], with w a block factor N(0,1) per row and block, loading 1 | block co-eligibility, not absorbed |
| M4 | nested chain within blocks of 4: E_l,d(k+1) = 1 if E_l,d(k) = 1, otherwise Bern(0.5) | nested eligibility (looks like implications into broader dimensions) |
| H | each of M1–M4 with a hub share h ∈ {0, 0.05} of rows whose cells are all ineligible (Z3 ∪ Z1) | hub rows |

### 4.2 FOUND given eligibility under H0

X_ld = E_ld · Bern(q_d) independently. The q profiles:
- Q-mid: q_d evenly spaced in [0.2, 0.6].
- Q-rare: three dimensions with q ∈ {0.02, 0.03, 0.05}, the rest as Q-mid.
- Q-ceil: one dimension with π = 1 and q = 0.95, the rest as Q-mid.

### 4.3 Genuine dependence (power)

- Plant k ∈ {1, 4} pairs a⇒b, with a and b drawn from different blocks so the plant is independent of the M3/M4 structure.
- Mechanism: in rows with E_la = E_lb = 1 and X_la = 1, set X_lb = 1 except in a fraction ε ∈ {0, 0.02} of those rows.
- Plants never write into an ineligible cell. This is the "dependence independent of eligibility" condition.

### 4.4 Sizes

n ∈ {500, 1975}. The value 1975 is the S5 population size in the frozen plan, not a prevalence.

### 4.5 Null B (eligibility-preserving)

The target is the uniform distribution on 𝒳(r, c; E).

**Sampler: masked curveball.**
- For rows i and j, the tradeable set is P = {d ∈ R_i Δ R_j : E_id = E_jd = 1}. Columns in R_i Δ R_j that are ineligible in the other row stay where they are.
- Shuffle P and give row i the same number of P-columns it had. Margins and the mask are preserved.
- Run 5n steps from X, with B = 999 chains.

**Known risk.** With structural zeros, checkerboard/curveball chains can be **reducible**, so they may not reach every matrix in 𝒳(r, c; E).

**Validation, compulsory before use** (§6.1):
- Exhaustive enumeration of 𝒳(r, c; E) on small cases (n ≤ 7, D ≤ 4; random E; 50 instances).
- Compare the sampler's empirical distribution after 10⁵ draws with the uniform distribution: total-variation distance and a χ² p-value.
- **Fallback (pre-specified):** if TV > 0.02 in any instance, or more than 5 % of instances show a χ² p < 0.001, null B is declared *not validated*. Then a parametric null B2 is used instead:
  - fit a logistic model logit P(X_ld = 1 | E_ld = 1) = α_l + β_d on eligible cells (conditional maximum likelihood);
  - run a parametric bootstrap with B = 999.
  - B2 is reported as an approximation, not an exact permutation test.

**Why null B represents H0 rather than removing evidence.**
- H5's FOUND claim concerns dependence among dimensions *where FOUND was possible*. A structurally ineligible cell carries no information about the domain.
- Null B still randomises every eligible cell subject to the margins.
- It removes only arrangements the instrument cannot produce.
- **Cost:** co-eligibility that is itself domain structure (for example, "labels lacking a formal definition also lack a type signature in capture") is conditioned away. That is a claim choice for the principal, not a statistical fix (§8).

## 5. Estimands, replicates and decision rules

**Estimands.** Per cell and per null, rejection rate at 0.05, 0.01 (≈ 0.05/5) and 0.05/7, for the decided min-p and for each component. Also reported:
- the mean T_exact and T_loev, observed and null;
- the share of degenerate null replicates (T* = 0 in every draw);
- under null B: the number of fixed rows and the tradeable-cell share.

**Grid.**
- Size: masks {M0, M1, M2, M3, M4} × hubs {0, 0.05} (M0 hub = 0 only) × Q {mid, rare, ceil} × n {500, 1975} × nulls {A, B}, at D = 12. That is (1 + 4·2) × 3 × 2 = 54 cells per null, 108 in total.
- Plus a D = 10 M0/Q-mid/n = 1975 continuity cell per null.
- Power: masks {M0, M3, M4} × Q {mid, rare} × n {500, 1975} × k {1, 4} × ε {0, 0.02} × nulls {A, B} = 96 cells, at hub = 0.

**Replicates.**
- Size: R = 1000. MC-SE at 0.05 is 0.0069, so 2-SE gives a threshold of 0.064.
- Power: R = 200 (SE ≤ 0.035).
- B = 999 throughout (the prior study used 499 for power).

**Calls.**
- "Inflated": the lower 95 % Wilson bound > 0.05.
- "Calibrated": the upper bound ≤ 0.064.
- Otherwise "inconclusive", in which case R is raised to 4000 for that cell only. That rule is pre-specified.

**Degenerate nulls.** p is computed with the frozen formula (1 + #{T* ≥ T})/(B + 1), and the min-p calibration follows h5_design_v1 l.177-186. A degenerate null is reported and never dropped.

**Seeds.** SeedSequence([20261012, cell_id, rep]).

**Pilot.**
- A timing pilot only: R = 5, two cells. Its outputs are discarded and not inspected for rejection rates.
- If the projected runtime exceeds the budget, the pre-specified drop order is: the n = 500 hub cells, then Q-ceil at n = 500, then the M2 power cells. No drop may depend on outcomes.

## 6. Implementation plan (proposed; nothing applied)

New folder `CR/research/pass-0d-prereg-amendment-studies/h5-eligibility-null-v1/`:

| File | Content |
|---|---|
| `PROTOCOL.md` | this protocol after review; its sha256 is recorded before any run |
| `h5_elig_null_v1.py` | the generators (§4); null A, imported from `h5_design_v1.curveball_chains`, which is the vectorised `m0_h5` kernel; null B, the masked curveball; null B2, the fallback; the statistics, **imported** from `h5_design_v1.stats` (no copy); min-p as at l.177-186; the cross-check that `prereg_v1.implications` equals T_exact on every observed matrix and on one null draw per replicate |
| `test_h5_elig_null_v1.py` | (1) null B preserves margins and the mask; (2) null B equals null A in law when E ≡ 1; (3) exhaustive-enumeration uniformity (§4.5); (4) the statistics match `h5_design_v1` on shared inputs; (5) mask generators hit their target π within MC error; (6) plants never write into ineligible cells |
| `H5-ELIG-NULL-v1.json`, `H5-ELIG-NULL-v1.md` | results and report |
| `../h5-eligibility-null-v1-review/` | independent review |

No changes to `prereg_v1.py`, `h5_design_v1.py`, the package, the sheet, the governance log or any S5 or production file.

Run order:
1. Tests.
2. Timing pilot.
3. Freeze the PROTOCOL hash.
4. Full run.
5. Report.
6. Independent review.

### 6.1 Allowed before approval

Nothing is allowed before approval: the test suite would be written only once the principal approves the scope.

## 7. Independent review plan (falsification questions)

1. Is 𝒳(r, c; E) the right H0 for the decided either-or H5 claim, or does it silently change the claim? Construct a case where null B accepts genuine domain dependence that is expressed through eligibility.
2. Do M0–M4 cover the eligibility structures the instrument can produce? Which instrument mechanism (Z1/Z2/Z3, disagreement-ESCALATED, FIREWALL-BLOCKED) is not represented?
3. Is the masked curveball uniform? Attack the enumeration test: its sizes, its instances, and its power to detect non-uniformity.
4. Is the MC precision adequate for the calls in §5, and are the Wilson rules applied correctly with min-p granularity at B = 999?
5. Blind spots: where does null B lose power (sparse E, many fixed rows), and does that turn non-rejection into an uninformative result?
6. Leakage and post-selection: did any parameter derive from corpus-derived figures, or from the previously disclosed discovery-input read? Was any grid choice made after seeing outcomes?
7. Does changing Model 0 from the frozen curveball to null B amount to a change of P1-2 that the package says applies to every option? If so, which decision does it need?
8. The row-inclusion effect D1: verify it, and assess the options (all objects / non-hub only per s5-plan v2.3 l.40-43 / rows with ≥ 1 eligible cell).

## 8. Decisions this study informs but cannot make

- **Retain null A:** if A is "calibrated" in every mask cell. The limitation stays recorded.
- **Replace Model 0 with null B (or B2):** if A is "inflated" in M3/M4 (or elsewhere), B is "calibrated" everywhere, and B's power meets S3. This changes the frozen Model 0 and needs a principal decision and a re-review of P1-2.
- **Reword H5 or move it to exploratory (P2-7):** if B also fails S2, or its power collapses, under plausible masks.
- **Row inclusion (Q7):**
  - a choice for the principal, informed by D1;
  - consistency with the frozen claim scope (s5-plan v2.3 l.40-43: absence claims over non-hub labels) points to non-hub rows;
  - all-ESCALATED rows are all-zero, so they are inert for the nulls but change n for T_loev.
- **Domain dependence vs mechanical dependence:** a rejection under B means dependence among eligible cells beyond the margins. It is neither proof of a coherent theory nor identification of which disjunct produced it.
