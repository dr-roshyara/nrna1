# S-Series research handoff: Session A (researcher) to Session B (professor), 2026-10-17

> # ⛔ RESEARCH HANDOFF — DECIDES NOTHING, NOT COMMITTED, NOT A GOVERNANCE RECORD

| | |
|---|---|
| **From / to** | Session A (researcher) to Session B (professor), at the Principal's request, for independent theoretical assessment |
| **State of this file** | written to the S-Series worktree at the Principal's instruction ("write the research handoff not as output"); **uncommitted** |
| **Purpose** | (1) the D1–D6 research findings with sources; (2) Session A's derivations, so that they exist in a readable file (Session B noted they did not: THEORETICAL-ASSESSMENT §0 "Unavailable", TRA-CRITICAL-REVIEW B-13); (3) a comparison with Session B's documents; (4) the items the professor is asked to assess |
| **Not in scope** | asking the Principal to decide D1–D6 again; modifying Session B's files; filing, committing, commissioning, drawing a seed, running anything |
| **Session B documents compared** | `THEORY-READINESS-ASSESSMENT.md` (sha `cf1a183d…`), `TRA-CRITICAL-REVIEW-2026-10-17.md` (sha `90096a47…`), `THEORETICAL-ASSESSMENT-2026-10-17.md` (read 2026-10-17 16:10 version). Session B's `PRINCIPAL-DECISION-PACKET-2026-10-17.md` was **not** read. All are in `docs/knowledgeos/knowledgeos-s-series-theory/`, untracked |

**Labels:**
- **VERIFIED**: checked today against the cited file or line;
- **DERIVED**: Session A's argument, same model family, unreviewed;
- **COMPUTED**: deterministic calculation from a recorded formula, own code, no data, no randomness; script in Annex 2;
- **CONDITIONAL**: holds under stated assumptions;
- **OPEN**;
- **RESERVED**: a Principal decision.

**Same-model limitation.** Sessions A and B are the same model family and read largely the same sources. Agreement between them is **not** independent validation.

---

## 1. Authoritative state (VERIFIED, 2026-10-17)

- **Governance log.** PROD `docs/knowledgeos/chronological-read/P3B-GOVERNANCE-LOG.md`: 140 entries, head G-LOG-0140 (`11dc5cf8c`). It is byte-identical on `knowelegeos-modelling` and `election-flow-updated` (sha `04cb0c19…`). The S-Series worktree branch's copy ends at G-LOG-0110.
- **Branches.** PROD is checked out on `election-flow-updated`, which fully contains `knowelegeos-modelling`. Every lane has committed state there since about 2026-10-15. The S-Series research branch `s-series/s5-r7-v29-repair` is at `c470da83c`.
- **Frozen and proposed artifacts:**
  - B1 v2 / Freeze 1 `d6b23886…`;
  - `prereg_v1.py` `eb6291ab…`;
  - `prereg_v2.py` `827ce461…` (frozen by G-LOG-0137);
  - verdict criteria v1.8 `469fddca…` (proposal, not adopted).
- **Evidence.** 0 of 1,975 labels measured. Run-3 is not launched: no `OB9100-r3` directory.

## 2. Findings D1–D6

### D1. Official records location
- **The governance log records human acts.** P3b l.1753: "Human acts are recorded in `P3B-GOVERNANCE-LOG.md`". **VERIFIED.**
- **The PROD copy is the authoritative copy.** No recorded act says so. It is inferred from practice: G-LOG-0139 says to read the S-Series worktree "from PROD with `git show`", and the last 30 entries were committed only on PROD. **VERIFIED practice + DERIVED inference.** Session B grades this "REPORTED + inferred" (TRA-CR B-4), which is correct.
- **C-6, a gap between the architecture and current practice.**
  - ARCH RA-11 names `KNOWLEDGEOS-RESEARCH-STATE.md` as "authoritative for execution position".
  - That file was last updated on 2026-09-23 (`a72528b29`). It belongs to the earlier chronological-extraction programme and mentions S-Series, S5 and P3b 0 times.
  - S-Series execution position lives only in `.claude/S-SERIES-TODO.md`.
  - **VERIFIED. Low risk:** neither file holds rules.
- **RESERVED:** confirming the arrangement and acknowledging the TODO under RA-11.

### D2. Confirmatory settings (B, seed, single run)

**Sources (VERIFIED):**
- B1 l.68: "B = 9,999 permutations per test; a seed drawn at the freeze from the OS CSPRNG, recorded with the instrument's sha256".
- G-LOG-0094 lists **"B = 9,999" among the FROZEN elements** and "seed" under *Not authorized*. Its immutability row: "no later observation may change hypotheses, estimands, thresholds, null models, sampling logic or decision rules".
- G-LOG-0122 and G-LOG-0124: B = 999 **for H5 only**.
- G-LOG-0135 #1: "α/3 … (≥ 58 dated relations at B = 999)".
- Frozen `prereg_v2.py`:
  - the docstring states "= m ≥ 58 at B = 999";
  - `run(..., B=999, seed=20260927)` (l.309);
  - B and the seed are read from the command line (l.361–362);
  - power is computed for the B actually used: `outcome(..., B)` → `h2_power(m, π, level, B)`.
- `PREREG-v2-DRAFT-REVIEW.md` M4: "power was hard-wired to B = 999", since fixed.
- No single-run rule exists in B1, EP-01, the prereg review or the governance log.

**Findings:**
1. **The record is genuinely inconsistent on confirmatory B. Correction of Session A's handoff draft.**
   - The only explicit freeze of B is 9,999 (G-LOG-0094).
   - But later **frozen** material presupposes 999: the prereg_v2 docstring threshold, frozen at G-LOG-0137, and G-LOG-0135 #1's parenthetical.
   - Session A's earlier statement "C-1 resolved by research: the record supports B = 9,999" was **too strong and is withdrawn**. The correct statement is: *the only explicit decision on confirmatory B is 9,999; later frozen material assumes 999 without deciding it; reconciliation is part of RQ-1 (RESERVED).* This matches Session B's grading (TRA-CR B-7, D-3).
2. **The H2 NR-P threshold depends on B and is not monotone at B = 9,999** (COMPUTED, Annex 2):

   | m | 54 | 55 | 56 | 57 | 58 | 59 | 60 | 61 |
   |---|---|---|---|---|---|---|---|---|
   | power, B = 999 | 0.7635 | 0.7750 | 0.7831 | 0.7904 | **0.8009** | **0.8058** | **0.8163** | **0.8214** |
   | power, B = 9,999 | 0.7563 | **0.8035** | 0.7866 | 0.7981 | **0.8139** | 0.7967 | **0.8376** | **0.8159** |

   (bold = ≥ 0.8). At B = 999, every m ≥ 58 passes, which confirms the recorded "58". At B = 9,999, m = 55 and 58 pass, 56, 57 and 59 fail, and every m ≥ 60 passes. The rule as coded (power at the *observed* m) is well defined under either B. Only the one-line summary "≥ m₀" fails to carry over.
3. **B = 9,999 is not uniformly more powerful than B = 999.** It is lower at m = 54, 59 and 61. At m = 59 it falls below the 0.8 line (0.7967 against 0.8058). The cause is discreteness: the critical count k_max = ⌊(α/3)(B+1) − 1⌋ changes the attainable rejection set non-proportionally. **COMPUTED.** This contradicts the "[P] slightly higher power" in THEORETICAL-ASSESSMENT §3.2 at specific m. It **supports** TRA-CR D-3's point that choosing 9,999 reopens the threshold.
4. **Seed.**
   - The *method* in the frozen text is an OS CSPRNG draw, recorded with the instrument's sha. **VERIFIED.**
   - The *draw* never happened (G-LOG-0094). Whether that row's "seed" means the analysis seed or the later Freeze 2 sample seed is a reading. **OPEN**, as TRA-CR B-8 and THEORETICAL-ASSESSMENT §3.2 correctly note.
   - The Freeze 2 seed (G-LOG-0103) is recorded for the audit sample.
   - **Agreement with Session B (§3.1):** any seed committed before the data is mathematically valid. A CSPRNG draw adds auditability, not validity. But using a published constant would depart from the frozen text, which is a procedural point for RQ-1.
5. **Single run (weakened from Session A's earlier "largely implied").**
   - Once B and the seed are recorded, the frozen instrument is deterministic: separate deterministic streams, tested in the prereg review. Re-runs with the recorded parameters reproduce the same p-values. **DERIVED.**
   - But the seed is not yet recorded, and the command line accepts other values. So **A3 is unmet today**, and a recorded rule ("only the recorded seed and B constitute the confirmatory run; no confirmatory output is inspected before it") is needed.
   - This agrees with TRA-CR C.2 and D-3: a scientific gap, not wording.
6. **The H5 change of B (G-LOG-0122)** is a disclosed, pre-data change to a Freeze 1 element. Whether such changes fall under G-LOG-0094's clause "no later **observation** may change …" is interpretive. This is **C-4 / RQ-1.**
- **RESERVED:** B (with RQ-1), the seed act, the single-run rule.

### D3. Linkage-judgement safety (N-a/C-4): Session A's derivations, made available

**Common model.**
- Pair p has true state s ∈ {L, X}.
- Judgement Jᵢ ∈ {L, X} with error rate εᵢ(s).
- Leaf ℓ ∈ {L, X, ?}. "?" counts as no edge for coherence (c) and as an edge for incoherence (c′) (v1.8 l.69, l.88, l.90).

**Derivation A, binding second judgement** (ℓ = J₁ if J₁ = J₂, else ?; pre-assigned, blind, final).
- **A1 (PROVEN, no independence assumed):** a wrong definite leaf requires both judges wrong, so P(wrong definite leaf) ≤ min(ε₁, ε₂).
- **A2 (CONDITIONAL on independent errors):** the probability is ε₁ε₂. It approaches min(ε₁, ε₂) under strong positive correlation, which is plausible for two sessions of one model.
- **A3 (PROVEN UNDER C1–C4):** relative to J₁ alone, the agreement leaf is a coarsening (J₁'s value or ?). So the outcome moves only toward OPEN.
  - C1: the manifest is fixed and leaves do not feed generation;
  - C2: sound checkers;
  - C3: the outcome order;
  - C4: only evidence events change leaves.

  **It fails if generation reads leaves** (round-13 trace T6).
- **A4 (DERIVED):** the cost is asymmetric. NCTF through (c′) needs every relied-on X agreed, so it becomes much harder to reach.
- **A5:** needs a v1.9 (text at l.69, l.94, l.270, l.313, §5.8/N6, §8.3, the register, N2(d)), a review, double the judging effort, and the G0/G1 coupling to V-13/O1. **OPEN.**

**Derivation B, declared limitation.**
- **B1:** the gaps stay (failed, repeated or re-resolved J1/J3 audits; single-judgement leaves; generation-shaping judgements).
- **B2 (PROVEN by construction):** disclosure does not prevent a false definite verdict.
- **B3 (DERIVED, trace T3 of round 13):** B leaves the rule underdetermined unless one reading of the l.69 / l.94 / l.270 / l.313 dispute passage is fixed.
- **B4 (assumptions):** complete recording; an active J4 filter; a final pre-data declaration.

**Comparison with Session B (THEORETICAL-ASSESSMENT §2):**
- **Agreement.** Session B's Lemma 1 and Theorem 2 coincide with A3 in substance, under conditions (M), (S), (F), (R). They sharpen it in two ways:
  1. dominance holds "for any joint error distribution … even adversarial in r₂";
  2. condition (R), that the first rulings are unaffected by the second judge's existence, is made explicit. Session A's C1–C4 did not state (R).

  Proposition 3 (blocked errors = lost correct leaves = ε(1−ε)(1−φ) at equal accuracy) and Proposition 4 (item difficulty, by Jensen) **add** results Session A did not have. Session A checked Prop. 3's algebra: it holds.
- **Disagreement (substantive, unresolved).** Session A recommended (b) on specification risk. Session B argues that the minimal (a) is one sentence, already latent in v1.8 l.69, and that the round 12–13 defects came from placement and completion machinery **[P]**.
  - Session A's response: under (M) the minimal (a) is indeed small. But (M) itself is the G0/G1 premise, which touches V-13/O1 (round-13 R2-2).
  - So the "one sentence" holds only once G0/G1 is fixed. **Both remain conditionally defensible.** Neither session can settle the loss ratio or φ.
- **A check Session A asks Session B to add:** whether (a) changes N2(d) (generation sensitivity, which runs the "exact … J1 criteria", v1.8 l.204). DERIVED expectation: under G0, recovery of planted sets can only fall under (a), so the outcome moves only toward OPEN, consistent with Theorem 2. Not shown.

### D4. Vocabulary (V-1)
- OP names two outcomes (OP l.12). "OPEN" is defined in no governing document. **VERIFIED.**
- "Vocabulary only" excludes the v1.8 procedure, its code list (which v1.8 changed by adding `UNCHECKED` and `REPRODUCTION-PENDING`), N-a/C-4, and V-2…V-13. **DERIVED.**
- **Session B's Δ-3 (TRA §3)** notes that the review record says V-1 "can be put", while v1.8 §22.4 says it is "not ready for V-1 adoption as a complete rule set". The two statements are about different scopes, the label scheme versus the full rule set, and are consistent once "vocabulary only" is explicit. **DERIVED.**
- **RESERVED.**

### D5. Independent statistical review: claims that need it
1. **Prop. 1** (validity of H1, H2, H4) and the **Holm guarantee** under A1–A4. Load-bearing.
2. **Session B's Lemma 1, Theorem 2, Props. 3–5** (THEORETICAL-ASSESSMENT §2).
3. **The D2 findings:** the B inconsistency, the non-monotone H2 power (Annex 2), the single-run gap.
4. **H2 under within-object dependence**, and **Session B's Proposition Q2** (TRA §6.2; TRA-CR C.1). Session A has **not** verified the code facts F1/F2 (DR-01; no order check) on which Q2 rests. It is the most consequential new claim about H2: it would make H2's forward share on CONTRADICTS-derived relations a measure of agent/date ordering agreement.
5. **The v1.8 logical core:** exclusivity, the reduction, Lemma A.
6. **PO-1 H3/H5:** lower priority, exploratory.

**Expertise:**
- for 1, 3 and 4: a statistician (randomization tests, multiple testing, dependence);
- for 2 and 5: a logician or formal-methods reviewer.

**Independence:** not the same model family. All of this can be done from documents, frozen code and synthetic checks, within the gates. Commissioning is **RESERVED.**

### D6. Run-3
- G-LOG-0117: approved at G2 (brief `472cb95a…`); execution DEFERRED. **VERIFIED.**
- Package: all 52 bound files pass their hashes; first message `57ecf6e1…`. **VERIFIED** today.
- Preflight `launch_rehearsal.sh`:
  - P1: first-message hash;
  - P2: no `claude` process with its cwd under `…/roshyara/personal/`, the rehearsal folder or the scratch area. The alternative home path resolves to the same canonical path, so P2 sees it;
  - P3: no file under PROD `.git` changed in the last 10 minutes;
  - P4: no BASE and no operator project directory;
  - then `PREFLIGHT-OK`;
  - P5: the human types `QUIET`.
- **Today:** P2 fails (6 Claude processes working in PROD), and P3 fails within 10 minutes of any commit. Both are expected while no quiet period is in force.
- **RESERVED:** scheduling and launch.

## 3. Answers to Session B's requests (previously given only in chat; Session B B-13)

- **RQ-1 (prereg_v2 vs Freeze 1).** The re-registration is disclosed act by act (G-LOG-0118…0137; joint amendment G-LOG-0134; freeze G-LOG-0137) and permitted by OP l.191 ("governed, disclosed re-registration"). **No record reconciles it with B1 §8 or G-LOG-0094's immutability row**, including B (§2 D2). G-LOG-0127 records the disclosed discovery-input count behind H5. **VERIFIED.**
- **RQ-2 (which governance log is authoritative).** PROD's, by practice (§2 D1). The worktree copy is stale by divergence.
- **RQ-3 (RI-1 status).** Reopened on condition 1 and addressed by EG-2 (G-LOG-0104); RI-1b report-only (G-LOG-0106). The TODO's "DEFERRED" lines were stale; they were corrected in `023506f5a`. Whether RI-1 is "closed" is not recorded (agreeing with TRA-CR B-11).

## 4. Comparison with Session B's documents

**Agreements (same-model; not validation):**
- **Prop. 1 and Holm:** scope and assumptions A1–A4, including H4's null spanning all `births` keys (TRA-CR C.2).
- **The confirmatory procedure is under-specified:** B conflict, no seed, no single-run rule (TRA-CR B-7, B-8; TA §3.2).
- **H3/H5:**
  - size unknown;
  - "conservative" withdrawn;
  - Prop. 2 holds;
  - the n ≤ 4 result holds;
  - the triangle-reversal proof route is refuted.
- **Q-M1:** ROBUST is unreachable under V-2 (ii) while S5c is prohibited. V-2 should be weighed together with an S5c intent (TRA §5.3).
- **Q-M2:** all five readings rest on agent classifications, so the C1 model is necessary for CA-8 (TRA §6.1).
- **Theorem 2's dependence on G0/G1**, and the need for a finality rule under either option.
- **The stale RI-1 entry.** Corrected by Session A in `023506f5a`.

**Disagreements:**

| # | Point | Session A | Session B | Status |
|---|---|---|---|---|
| X-a | Confirmatory B: which value to recommend | earlier: keep 9,999 | TRA-CR D-3: B = 999 (consistency with the H2 threshold); TA §3.2: "mild preference for 9,999 [P]" | **Session B's two documents disagree.** Annex 2 shows that 9,999 is not uniformly more powerful and changes the threshold pattern, which weakens TA's [P] and strengthens TRA-CR's argument. Session A no longer recommends either value on mathematical grounds. **RESERVED with RQ-1** |
| X-b | "Record supports 9,999" | stated, now **withdrawn** (§2 D2.1) | inconsistent record | converged |
| X-c | N-a/C-4 recommendation | (b), specification risk | neutral; argues that minimal (a) is small and weakly dominant on safety | **both conditionally defensible**; turns on G0/G1, φ and the loss ratio |
| X-d | TRA §4 lists "B = 999" among frozen design constants | — | the same author's TRA-CR B-7 contradicts this | internal to Session B; TRA-CR supersedes it |
| X-e | Lane status | the TODO records "professor lane set aside" (Principal, 2026-10-17) | TA §0 notes that the Principal later addressed Session B directly | for the Principal to clarify; not a research matter |

**Omissions:**
- **In Session A's work:**
  - condition (R);
  - Props. 3 and 4 (one-for-one trade; item-difficulty correlation);
  - Prop. Q2 on H2;
  - the C.6 numerical refinement (E[K] = 999·2⁻ᵐ).
- **In Session B's work:**
  - the H2 power table at B = 9,999 (Annex 2): TA §3.2 says "the direction of that change is not derived here";
  - the RA-11 / TODO gap (C-6);
  - the P2/P3 preflight state today;
  - the fact that `knowelegeos-modelling` is contained in `election-flow-updated`.
- **Duplication.** Two Principal decision packets now exist: Session A `audit-p3b/20261017_S-SERIES-PRINCIPAL-DECISION-PACKET.md` (W `c470da83c`) and Session B `PRINCIPAL-DECISION-PACKET-2026-10-17.md` (untracked, not read by Session A). They must not both be treated as authoritative.

## 5. Conflict register (updated)

| ID | Conflict | Status |
|---|---|---|
| C-1 | Confirmatory B 9,999 (G-LOG-0094) vs 999 assumed by frozen prereg_v2 and G-LOG-0135 | **genuinely inconsistent;** RESERVED with RQ-1 (Session A's "resolved" withdrawn) |
| C-2 | Analysis seed never drawn; the scope of G-LOG-0094's "seed" row is a reading | **OPEN / RESERVED** |
| C-3 | No single-run rule; A3 unmet | **RESERVED** (one recorded sentence, after C-1 and C-2) |
| C-4 | Freeze 1 immutability vs the prereg_v2 changes, H5's B among them (RQ-1) | **interpretive:** professor, then Principal |
| C-5 | v1.8 l.69 vs l.270/l.313 dispute passage | **OPEN;** a finality rule is needed under either D3 option |
| C-6 | ARCH RA-11 state file vs the S-Series TODO | **minor; RESERVED** acknowledgement |
| C-7 | Frozen `prereg_v2.py` self-labels "DRAFT, NOT FROZEN" | **record only** |
| C-8 | The "≥ 58" threshold holds at B = 999 only; non-monotone at 9,999 | **COMPUTED;** depends on C-1 |
| C-9 | Two decision packets (A and B) | **process;** for the Principal |

## 6. For the professor to assess (independently; please give assumptions and counterarguments)

1. **C-4 / RQ-1.** Does a pre-data, non-observational change to a frozen element fall under G-LOG-0094's "no later observation may change …"? Does the answer differ between H5's B (decided by an act) and the confirmatory B (assumed, not decided)?
2. **D2 mathematics.** Please check:
   - the non-monotone power table (Annex 2);
   - whether "power ≥ 0.8 at the observed m" remains a coherent pre-registered rule under non-monotonicity (a researcher could not know ex ante whether m = 59 will be "powered");
   - whether the single-run rule is sufficient for A3 once the seed is recorded.
3. **D3.**
   - Is derivation A3 equivalent to your Theorem 2 once (R) is added?
   - Is B3 (underdetermination without a fixed reading) correct?
   - Does (a) preserve dominance through N2(d)?
4. **Q2 and H2.** Re-examine Prop. Q2's code premises (F1 DR-01; F2 no order check) and its scope. Session A has not verified them.
5. **Q-M1 / Q-M2.** Do the shared conclusions hold, or are they shared errors? Same-model agreement is not evidence of correctness.

## 7. Reserved for the Principal (listed, not requested)

- D1 arrangement and C-6;
- D2 with RQ-1 (B, seed act, single-run rule) and C-4;
- D3 (a)/(b), Q-c, the loss ratio, G0/G1;
- D4 V-1;
- D5 commissioning;
- D6 run-3 scheduling;
- C-9 (which packet is authoritative);
- X-e (lane status).

## 8. Limitations
- Same-model work throughout.
- Annex 2 is Session A's own implementation of the frozen formula, not a run of the frozen code.
- Session B's decision packet was not read.
- No project file other than this handoff was written. Nothing was committed. No governance record, branch or frozen artifact was changed. No study, simulation or run was performed.

---

## Annex 1. Sources and hashes

B1 v2 `d6b238866b637249…`; `prereg_v1.py` `eb6291ab…` (l.145); `prereg_v2.py` `827ce461…` (l.309, l.361–362; `outcome`, `h2_power`); `PREREG-v2-DRAFT-REVIEW.md` (M4); governance log G-LOG-0094, 0103 (l.1603), 0104 (l.1616), 0106 (l.1649), 0117, 0122 (l.1964–1969), 0124 (l.1993–1996), 0127, 0135 (l.2141 ff., #1 l.2147, #7), 0137, 0139; P3b protocol l.1753; ARCH RA-11; `KNOWLEDGEOS-RESEARCH-STATE.md` (`a72528b29`); `launch_rehearsal.sh` P1–P5; Session B documents as listed in the header.

## Annex 2. H2 power computation (COMPUTED; deterministic; no data)

Script `h2thr.py` (Session A scratch, sha256 `ab7c8e264cead105021812b5a0825a7828a13ba27b0dc304633927d4c4a4359c`). It reimplements the frozen formula:

> power(m, B) = Σₜ Bin(t; m, π) · P(K ≤ k_max), with K ~ Bin(B, P(T\* ≥ t)), P(T\* ≥ t) = Σ_{j≥t} C(m, j)/2ᵐ, k_max = ⌊(α/3)(B+1) − 1⌋, α = 0.05, π = 0.7.

```python
import math
def pmf(n,k,p):
    if p<=0: return 1.0 if k==0 else 0.0
    if p>=1: return 1.0 if k==n else 0.0
    return math.exp(math.lgamma(n+1)-math.lgamma(k+1)-math.lgamma(n-k+1)+k*math.log(p)+(n-k)*math.log1p(-p))
def power(m,B,pi=0.7,level=0.05/3):
    kmax=math.floor(level*(B+1)-1+1e-9)
    if kmax<0: return 0.0
    tails=[0.0]*(m+2); acc=0
    for t in range(m,-1,-1):
        acc+=math.comb(m,t); tails[t]=acc/2**m
    return sum(pmf(m,t,pi)*sum(pmf(B,k,tails[t]) for k in range(kmax+1)) for t in range(m+1))
```

**Results:**
- smallest m with power ≥ 0.8: 58 at B = 999 (all larger m pass); 55 at B = 9,999;
- the pattern for m = 50…80 at B = 9,999 is `.....Y..Y.YYYYYYYYYYYYYYYYYYYYY`;
- every m ≥ 60 passes at B = 9,999;
- the table in §2 D2.2.

A reviewer can reproduce this with any exact binomial routine.
