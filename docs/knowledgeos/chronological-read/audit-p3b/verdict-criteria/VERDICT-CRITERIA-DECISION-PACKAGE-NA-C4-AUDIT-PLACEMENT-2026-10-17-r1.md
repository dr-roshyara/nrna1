# ⛔ PROPOSAL — NOT APPROVED FOR EXECUTION

> **Review status (round 13a): NEEDS-REVISION** (material M1–M6). Superseded by the file of the same name without `-r1`. Content below this note is unchanged from the reviewed version (sha256 `5ad31b3c…043a`).

**Sub-decision under N-a / C-4: where the linkage (J1) audit sits relative to E_close and verdict computation**

| | |
|---|---|
| Subject | `VERDICT-CRITERIA-PROPOSAL-v1.8.md`, sha256 `469fddca…a1d7` (verified), §22.3 N-a, C-4; §22.4 |
| Prior work | Decision package v1 (`59ac6277…`, round 12a NEEDS-REVISION) and v2 (`c4c61299…`, round 12b NEEDS-REVISION, finding N1); review record round 12 |
| Authority | Drafting and analysis only (G-LOG-0140, as cited by the packages). It decides nothing and changes no rule |
| Labels | **FACT** (v1.8 line) · **DERIVED** (argument given) · **ASSUMPTION** · **HYPOTHETICAL** (fixture) · **UNKNOWN** |

---

## 1. Decision requested

Should the second, independent linkage judgement for each claim pair be made **inside the recovery pass, before E_close** (Option A), or **after E_close** with an added ordering rule that keeps auditors away from any computed outcome (Option B)?

## 2. Why the decision matters

The verdict depends on whether pairs of claims are judged to be "linked". If one judgement is wrong, a theory can be falsely declared robust, or the programme can falsely declare that no coherent theory exists. A second, independent judgement catches such errors. That check only works if the second judge cannot see the provisional result. If they can, they can steer the outcome while appearing to verify it. The round-12b review found exactly this hole (N1). Where the check sits decides whether existing rules already protect it, or whether a new event and a new duty have to be invented. Each new invention in this series has so far introduced a new defect.

## 3. Option A: two blind rulings inside the recovery pass

**Operationally.** For every pair, two rulers are fixed before either one rules. Each rules blind, without seeing the other's value. Both rulings are recorded during the pass and hashed into the manifest at E_close. The leaf is ⊤ (linked) or ⊥ (not linked) only if the two rulings agree. Otherwise it is ? (unruled). No third ruling and no "resolution" follows.

**Benefits (DERIVED).**
- No new event: the existing freeze (l.69) and ordering duty E_close ≺ every §8.1 computation (l.76) apply unchanged. The round-12b simplification note reached the same conclusion; this paper re-derives it below.
- A legitimate computed outcome cannot exist before the last ruling, because rulings ≺ E_close ≺ computation. A ruler can learn an outcome only through a recorded-duty violation (an early computation).
- Rulings ≺ E_close ≺ unseal (l.76), so scoring can never be visible to a ruler without breaking an existing duty.
- If generation consumes the *agreed* leaf, the two rulings can also protect candidate generation, which no post-close audit can (round-12a M1). This holds only under a condition (§5, C1).

**Risks.**
- **Generation feedback (C1).** If generation treats ? as "not linked", one dissenting ruler can split a true theory and push toward a false NCTF (trace T6). The direction depends on how the generation procedure reads ? (V-13 territory; UNKNOWN).
- **Anchoring through generation.** If generation consumes ruler 1's value before ruler 2 rules, ruler 2 may infer it from candidate structure, and independence is lost.
- **Leakage through in-procedure checks.** Checks inside the mechanical procedure are "not §8.1 computations" (l.76, FACT), yet they may show rulers satisfiability results during the pass. U-1 (l.589) means this is not recorded as unblinded.
- **Early computation during the pass.** It is a recorded deviation only (l.76). The ruling stays.

**Consequences.** It contradicts "One J1 ruling per pair" (l.69). Kind P pairs need both rulings before data, before their GL hash (l.78), because the manifest cannot add or alter a Kind P candidate.

## 4. Option B: audits after E_close, with an explicit ordering rule

**Operationally.** The pass runs as in v1.8 with one ruling per pair. After E_close, a pre-assigned auditor rules each pair blind to the ruler's value. Agreement makes the leaf determinate; disagreement makes it ?.

**Benefits (DERIVED).**
- The candidate set and pass are untouched. Audits cannot feed back into generation, so C1 holds for audits trivially.
- Kind P rulings stay single and pre-data, and are audited later.

**The ordering rule B requires (stated as procedural dependencies, not drafted policy text):**
- **B-1 Audit-close event A_close.** A_close is the recorded completion of the audit stage. A stopping rule, declared in the charter before the pass, fires when every pair in scope carries exactly one recorded audit outcome (a value, or a recorded declination) from its pre-assigned auditor. The audit record is then hashed and its sha256 entered in GL as a record. Its timing is never set by a clock, an operator or a visible result.
- **B-2 Precedence.** E_close ≺ every audit ≺ A_close ≺ every §8.1 computation, and A_close ≺ every unseal act.
- **B-3 Scope from the manifest alone.** The audit scope is a function of the frozen manifest: every ruled pair of every manifest candidate, every Kind P ruling and every J3 concurrence. It is never "relied on", which is defined only after computation (l.313; package v2 "a-narrow").
- **B-4 Withholding.** Auditors are blind under the Blind J1 list, extended to every §8.1 output and every in-procedure check output (closing U-1 for auditors).
- **B-5 No A_close, no computation.** If the stopping rule does not fire, no §8.1 computation is used: OPEN (`STAGE`), mirroring l.75.

**Residual risks of B-1…B-5 (DERIVED).**
- **A violation is recorded, not prevented** (the l.76 model). An early computation between E_close and A_close is cheap and complete: the manifest is frozen and every input exists. It therefore gives a full provisional outcome with unaudited leaves, which is far more informative than any early computation under A, where only a partial graph exists.
- **Stall lever.** An auditor who neither audits nor declines keeps A_close from firing. That is a global lever toward OPEN. A fallback keyed to a deadline would be a clock event, which breaks C4.
- **No protection for generation.** A wrong single ruling that shaped generation survives (trace T6).
- **Broader exposure for Kind P audits.** Kind P audits happen after data, so prereg_v2 outcomes exist when they are made.
- **Contradiction with l.69.** "No ruling made after E_close is used" (l.69) conflicts with any audit that is binding on the leaf.
- **Two frozen artifacts.** Reproduction must now check both the manifest and the audit record.

## 5. Evidence and assumptions

**Checked:** the v1.8 lines listed in the commission; packages v1/v2; review round 12; architecture note §5. GL was not opened: no authority citation beyond the packages' was needed. No data, no study, no code.

**Formal model (DERIVED from l.69, l.74–76, §8.1, §5.8, N6).** Events:
- CH: charter fixed;
- KP: Kind P GL hash;
- g: generation step;
- r¹(p), r²(p): rulings (A); r(p), a(p): ruling and audit (B);
- AS: assignment fixed;
- Ec: E_close;
- Ac: A_close (B only);
- K: any §8.1 computation;
- U: unseal;
- Rep: R5/N6 reproduction;
- J4: adoption.

Duties (≺ = must precede):
- **v1.8 (FACT):** CH ≺ g; Ec ≺ K; Ec ≺ U (l.75–76); KP ≺ S5 data (l.78); K ≺ Rep ≺ J4 (§8.1).
- **A adds:** AS(p) ≺ rⁱ(p) ≺ Ec. If generation reads ℓ(p): r¹(p), r²(p) ≺ g-consumes-ℓ(p).
- **B adds:** AS(p) ≺ r(p) ≺ Ec ≺ a(p) ≺ Ac ≺ K, U.

**Violation states (FACT, l.76):** a duty x ≺ y can be broken. The record then shows `DEV(y before x)`. Inputs are unchanged and rulings or audits are kept; one made after exposure to withheld information is disclosed as unblinded. If the deviation is unrecorded, it is undetectable (U-2).

**Leaf semantics (both options):** ℓ(p) = ⊤ iff the two values are L and L; ⊥ iff X and X; otherwise ?. This includes a missing value.

**Formal results.**
- **Lemma A (DERIVED in package v2; confirmed by review 12a/12b).** Premises:
  - C1: the manifest is fixed and downgrades never feed into generation;
  - C2: checkers are sound;
  - C3: OPEN ⊑ ROBUST and OPEN ⊑ NCTF;
  - C4: leaves change only through evidence events.

  Conclusion: changing a leaf ⊤/⊥ → ? moves the outcome only to OPEN. It says **nothing about refinements** ? → ⊤/⊥. An informed refinement (N1) selects; it is not information.
- **Information monotonicity (architecture §5.3, DERIVED from strong-Kleene connectives).** A refinement never flips a determined outcome. Only *correct* refinements are harmless, so the theorem does not protect against informed wrong refinements.
- **Exclusivity (l.224)** survives agreement semantics. ⊤ is an edge in G⁺ ⊆ G°, so Lemma 1 holds unchanged (DERIVED).
- **Under A, C1 is not automatic (DERIVED; counterexample T6).** It holds if (i) generation does not read J1 leaves, or (ii) generation treats ? as "linked" for grouping. Under (ii), merging adds an undetermined edge and, by locality (l.68), cannot remove a coherent subset. Which of these holds depends on the charter (UNKNOWN).
- **Under B, C1 holds for audits.** The manifest precedes every audit.

**Hypothetical:** every trace in §6 is a fixture with k_min = 2 unless stated.

**Unknown:** error rates ε and δ; how independent the rulers are (Q-c); the generation procedure (V-13); whether stopping rules wait for rulings; the code for a pair with only one ruling (A4 at scale).

## 6. Adversarial examples

In all traces below, the pair {a, b} is truly linked and is the only candidate T = {a, b} unless stated.

| # | Trace | Under A | Under B |
|---|---|---|---|
| T1 audit-after-verdict | r(ab) = X (wrong); K shows NCTF hinging on ab (c′); a(ab) = X informed → leaf ⊥ → false NCTF (round-12b N1) | Not possible legitimately: there is no K before the last ruling. It needs DEV(K before Ec), as in T5 | Without B-2: the default path is false NCTF. With B-2: needs DEV(K before Ac), which is recorded; the audit is kept and disclosed (if B-4) |
| T2 delayed audit | Second judge withholds a value | If the stopping rule waits: no Ec → OPEN `STAGE` (global). If not: leaf ? at Ec → `UNCHECKED`, terminal (D-B), OPEN for sets containing ab (local). Which applies depends on the charter (UNKNOWN) | Ac never fires → OPEN `STAGE` (global, B-5). A clock fallback would break C4 |
| T3 disagreement (k_min = 3) | Core {a, b, c}: ab and bc agreed L; ac is L/X | Pair-level reading (l.69): ac = ?, the chain is connected, coherent → ROBUST possible. Set-level reading (l.94, "rulings conflict"): undetermined → OPEN. The two readings give different outcomes | Identical: the reading must be chosen under both options |
| T4 repeated audit / shopping | An operator wanting NCTF re-commissions "resolutions" of ab until X. This works **blind**, because the helpful direction (X aids (c′)) is known without results | Before Ec, l.69 "until resolved" permits it. It closes only if exactly two rulings are final | After Ec, l.69 forbids new rulings but l.270/l.313 allow "J5 resolution". It needs "one audit, no re-audit" |
| T5 early computation | During the pass, a disposition is computed on the partial graph; ruler 2 sees ab decisive, matches wrong r¹ = X → false NCTF | DEV(K before Ec) recorded; the ruling is kept. U-1: not even flagged unblinded unless the withholding list is extended. Leaks a *partial* view | Analogue between Ec and Ac. Leaks a *complete* provisional outcome |
| T6 generation shaped by one wrong ruling | Generation groups by link | B and v1.8: r(ab) = X splits into {a}, {b} → vacuous disposal → false NCTF. No audit can repair it (round-12a M1) | A with ? read as split: r¹ = L, r² = X → ? → split → false NCTF. **A downgrade moved toward NCTF: C1 fails.** A with ? read as merge: {a, b}, edge ? → undetermined → OPEN. A with generation reading r¹ only: as B |
| T7 in-procedure check leak | A SAT result from a check inside the procedure is visible to a judge | Possible during the pass, without any recorded deviation (l.76 excludes such checks from §8.1) | Possible after Ec unless B-4 withholds it |
| T8 unseal between Ec and audits | Scoring is visible to auditors | Impossible without DEV(U before Ec) | Prevented only if B-2 includes Ac ≺ U |

## 7. Decision consequences (v1.8 text a later version would have to change; not drafted)

**Both options:**
- l.69: "One J1 ruling per pair", "until resolved", and the conflict escalation;
- l.94 and l.270: choose the pair-level or set-level conflict reading; remove "the J5 resolution" as resolving evidence, or make the code terminal;
- l.313 (J5 scope "relied on");
- §5.8 l.171 and N6 l.221: the reproduction **checks recorded** second rulings. If it performs J5 itself, that is by construction an audit after the computed outcome;
- §8.3: fields for assignment, both values and order;
- the Blind J1 withholding list (U-1);
- N2 (d) l.204: the exact procedure includes the second ruling;
- the §22.3 rows N-a, C-4, D-B, D-F, A4, N-b.

**A additionally:**
- P-5 item 1 (l.75): the human steps and the stopping-rule interaction with outstanding second rulings;
- the generation procedure's treatment of ? (V-13 / C1);
- l.78: Kind P second rulings must be made before data.

**B additionally:**
- a new event A_close and its GL record;
- an extension of l.76 (B-2) and of l.69 "no ruling after E_close";
- B-3 scope;
- a stall rule (B-5);
- a second frozen artifact for R5/N6 reproduction;
- a new authorization as a new mechanism (§22.4 (a)).

## 8. Recommendation (analysis only; the decision is the human's)

**Option A, conditional on C1 being made true.** C1 holds if generation either ignores J1 leaves or treats ? as "linked" for grouping, and in either case consumes a leaf only after both rulings exist.

**Why A (DERIVED):**
- It closes T1 and T8 with existing duties rather than a new event.
- It offers the only route to protecting generation (T6).
- An early computation under A yields only a partial view (T5).

**Why B's remaining advantage is weak.** B's one advantage, that audits never feed generation, comes at the price of leaving generation wholly unprotected.

**If C1 cannot be secured, the evidence does not decide between them.** A then carries a new path to a false NCTF (T6), and B carries the default leak path, defended only by a new recorded duty.

**What neither option does:** neither removes U-2 (undetected early computation), the V-13 window, or rater correlation (Q-c).

## 9. Decision sheet

| Field | Entry |
|---|---|
| Option | ☐ A: two blind rulings inside the pass  ☐ B: post-E_close audit with B-1…B-5 |
| If A: generation reads ? as | ☐ not read  ☐ linked (merge)  ☐ other: ____ |
| Conflict reading | ☐ pair-level (l.69)  ☐ set-level (l.94) |
| Decision | |
| Rationale | |
| Date | |
| Governance recording | Required: a human act entered in the S-Series governance log (GL). Reference: ____ |

## 10. Open questions (undecided; kept separate)

- **Q-a.** Is the second judgement **binding** on the leaf, or is N-a/C-4 accepted as a final pre-data **limitation** with disclosure (§22.4 (b))? This paper assumes binding. If Q-a = limitation, placement still governs what an auditor could have seen, which matters for disclosure.
- **Q-c.** Who performs J1 rulings and second rulings or J5 audits: human, model, or mixed? This sets how real the independence is under either option.
- **Also open:**
  - the code for a pair with one ruling missing (A4);
  - whether stopping rules wait for outstanding rulings;
  - the Kind P timing (N-b).

## Glossary

- **Uncertain ruling:** the judge is unsure but records L or X. The record carries no doubt, so the leaf is determinate.
- **Invalid or contradicted ruling:** a ruling made unblinded (kept and disclosed, l.76), or a ruling disagreed with by the other blind judgement. Under either option, a disagreement makes the leaf ?.
- **Audit unavailable / failed / repeated:**
  - unavailable: never recorded;
  - failed: disagrees;
  - repeated: a further audit sought after one exists. Both options forbid this, but only after the §7 edits.
- **Unruled pair (?):** the pair lacks two agreeing values. It counts as no edge for coherence and as an edge for incoherence (l.69). It is a property of a pair, not of the verdict.
- **OPEN — INSUFFICIENT EVIDENCE:** the programme outcome when neither ROBUST nor NCTF holds (§7.1). It is always written with its codes. An unruled pair is one possible cause, coded `UNCHECKED` or `INSTRUMENT`.

## Note: reporting inter-rater reliability (possibility only; not a proposal, no threshold)

Under A, the recorded rulings could later be summarized in the verdict record as a reliability indicator:
- the raw agreement rate p_o;
- Cohen's κ = (p_o − p_e)/(1 − p_e), where p_e is the chance agreement from each ruler's L/X marginals.

Caveats:
- κ depends on prevalence. With mostly-X pairs it can be low despite high p_o.
- If both rulers are the same model (Q-c), high agreement may reflect shared error rather than reliability.

Under B the same statistic is computable from ruler and auditor values.
