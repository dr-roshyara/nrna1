# ⛔ PROPOSAL — NOT APPROVED FOR EXECUTION

> **Review status (round 13b, 2026-10-17): NEEDS-REVISION.** Fresh-context reviewer, same model family (independence limited). Remaining MATERIAL: **R2-1**: the G0 claim that both placements protect frozen link graphs equally is false, because A is equal or strictly safer (Kind P pairs ruled before any data; terminal `SCORING-UNAVAILABLE` on an early unseal); **R2-2 (smallest blocker)**: the G0/G1 field is itself a pre-data decision on part of the generation procedure (a V-13 (β)/O1 timing conflict), and "not yet fixed" carries N-a/C-4 past the data, leaving v1.8 non-adoptable. The reviewer's suggested fix is a pre-registered conditional option on the sheet plus a timing statement. Minor: J3 out of scope means N-a/C-4 is only partly settled by this decision; the Q-a wording at the start and in the sheet is inconsistent; the T9 conclusion is overstated; the conflict-reading row is an independent v1.8 repair choice, not part of placement. Not revised further, per the commission's stop rule. Record: `VERDICT-CRITERIA-REVIEW.md` round 13. Content below this note is unchanged from the reviewed version (sha256 `353b994d…a937d`).

**Sub-decision under N-a / C-4: where the second linkage (J1) judgement sits relative to E_close and verdict computation** (revision r2; the first draft is kept as `audit-placement-draft-r1.md`)

| | |
|---|---|
| Subject | `VERDICT-CRITERIA-PROPOSAL-v1.8.md`, sha256 `469fddca…a1d7` (verified); §22.3 N-a, C-4; §22.4 |
| Prior work | Decision package v1 (current file `59ac6277…`, with status note; the record cites `68f4c7b0…` before the note) and v2 (current `c4c61299…`, with status note; the record cites `941cb40e…`). Both NEEDS-REVISION; review record round 12 |
| Authority | Drafting and analysis only (G-LOG-0140, as cited by the packages). This file decides nothing and changes no rule |
| Labels | **FACT** (v1.8 line) · **DERIVED** (argument given) · **ASSUMPTION** · **HYPOTHETICAL** (fixture) · **UNKNOWN** |

---

## 1. Decision requested

Should each pair's second, independent linkage judgement be made **inside the recovery pass, before E_close** (Option A), or **after E_close** under an added ordering rule (Option B)?

**Prerequisite.** This placement question has a definite answer only once the **generation premise** is known: does the candidate-generation procedure read J1 linkage judgements (G1) or not (G0)? That premise belongs to the charter (V-13, O1; v1.8 l.83–85) and is **not** decided here.

**Also presupposed.** Q-a has been answered "binding": a second judgement changes the pair's status. If instead N-a/C-4 is accepted as a disclosed limitation (§22.4 (b)), this choice reduces to what the disclosure must report.

## 2. Why the decision matters

The verdict depends on whether pairs of claims are judged to be "linked". One wrong judgement can make a theory look robust when it is not, or make the programme declare "no coherent theory" when one exists. An independent second judgement catches such errors only if the second judge cannot see a provisional result; otherwise they can steer the outcome while appearing to check it. The round-12b review found this hole (N1).

Placement decides two things: whether existing duties already protect the check, or a new event and a new duty must be added; and whether the check can also protect the step that assembles candidate theories. In each of the last four rounds, a new addition introduced a new defect.

## 3. Option A: two blind rulings inside the recovery pass

**Operationally.** For every pair, two rulers are fixed in advance. Each rules blind to the other's value, and both rulings are recorded during the pass and hashed into the manifest at E_close.
- The leaf is ⊤ (linked) only if both rulings say L.
- The leaf is ⊥ (not linked) only if both rulings say X.
- Otherwise the leaf is ? (unruled).

There is no third ruling and no resolution.

**Benefits (DERIVED).**
- The existing freeze (l.69) and the existing duties (E_close before every §8.1 computation and every unseal, l.76) apply to both rulings. No new event is added, and only one frozen artifact exists: the manifest.
- A ruler can learn a computed outcome only by one of three routes:
  - a breach of an existing duty (an early computation, which is recorded);
  - an undetected breach (U-2);
  - a check run inside the procedure, which l.76 excludes from §8.1 computations, so no deviation is recorded (T7).
- An unseal before a ruling requires an unseal before E_close. That already carries a terminal consequence (`SCORING-UNAVAILABLE`, l.76).
- Under G1, A is the only placement that could in principle protect candidate generation. It does so only under conditions that are not shown here (M3; §5).

**Risks.**
- **Early computation.** Once generation is complete and all first rulings are in, a computation that breaches the duty can show the whole decisive structure, just as under B (T5). A's only advantage here is that the duty already exists. Whether the blind-ruling withholding list should cover §8.1 outputs and in-procedure check outputs (U-1) is the same open question under both options.
- **Generation feedback under G1.** A disagreement (?) can change which candidates are formed. Lemma A's premise C1 fails (T6).
- **Anchoring under G1.** If generation consumes ruler 1's value before ruler 2 rules, the shape of the candidates can reveal that value to ruler 2.
- **Stall.** A ruler who withholds a ruling has one of two effects. If the stopping rule or generation waits for both rulings, there is no E_close and the whole programme stays OPEN (`STAGE`). Otherwise the pair is ? at E_close, with its code undetermined (A4) and the effect local.

**Consequences.**
- **New mechanism.** A binding second judgement is itself a new mechanism (§22.4 (a)) and needs its own authorization.
- **Contradicts l.69.** It conflicts with "One J1 ruling per pair" (l.69).
- **Kind P pairs (DERIVED).** Their second ruling must precede their GL hash, "before any S5 data", which stays `CRITERIA` until V-12 is ruled (l.70, l.78). The deadline is derived from l.74 together with l.78: the registration hashes the J1 rulings, and the manifest cannot add a Kind P candidate.

## 4. Option B: audit after E_close, with an explicit ordering rule

**Operationally.** The pass runs as in v1.8, with one ruling per pair. After E_close, a pre-assigned auditor rules each pair blind to the ruler's value. Agreement makes the leaf determinate; disagreement makes it ?.

**Benefits (DERIVED).**
- The pass is unchanged.
- Audits cannot feed back into generation.
- Kind P rulings stay single and are made before data.

**The ordering rule B requires.** These are procedural dependencies, not drafted policy text.
- **B-1 Audit-close event A_close.** A_close is the recorded completion of the audit stage. A stopping rule declared in the charter before the pass fires when every pair in scope carries one recorded audit outcome from its pre-assigned auditor: a value, or a recorded declination. The audit record is then hashed and its sha256 entered in GL as a record. No clock, operator or visible result sets its timing.
- **B-2 Precedence.** E_close ≺ every audit ≺ A_close ≺ every §8.1 computation, and A_close ≺ every unseal act.
- **B-3 Scope from the manifest alone.** The scope is every ruled pair of every manifest candidate, plus Kind P rulings. It is never "relied on", which is defined only after computation (l.313).
- **B-4 Withholding.** Auditors rule under the Blind J1 conditions. Whether those extend to §8.1 outputs and to in-procedure check outputs is the U-1 question, the same as under A.
- **B-5 No A_close, no computation.** If A_close never fires, the outcome is OPEN (`STAGE`), mirroring l.75.

**Residual risks of B-1…B-5 (DERIVED).**
- **Breach.** A breach of B-2 is recorded, not prevented (the l.76 model). An early computation between E_close and A_close can show the decisive structure (T5).
- **Unseal before A_close has no stated consequence.** For an unseal before E_close, l.76 attaches terminal `SCORING-UNAVAILABLE`; nothing comparable exists for A_close.
- **Stall.** An auditor who neither audits nor declines blocks A_close, which keeps the whole programme OPEN. A deadline fallback would be a clock trigger, which C4 forbids.
- **Duplicate or missing audits.** Duplicate audits for one pair break the "one outcome" condition, and nothing provides a substitute for an unavailable auditor. Both push only toward OPEN.
- **Anchoring under G1.** If generation groups claims by links, the frozen candidate's composition reveals the ruler's value: T = {a, b} existing implies that ab was ruled L. B-4 cannot hide the candidate, because a ruling is made "through T's formal object" (l.69). The auditor may anchor and confirm a wrong L, giving a false ROBUST.
- **Generation unprotected under G1.** A single wrong ruling that shaped the candidates cannot be repaired by any audit after E_close (round-12a M1; T6).
- **Kind P audits after data.** They are made after the data exist, so prereg_v2 outcomes are visible at the time.
- **Conflict with l.69 and two artifacts.** A binding post-close audit conflicts with "no ruling made after E_close is used" (l.69). R5 and N6 must check two frozen artifacts.
- **Authorization.** B is a new mechanism and needs its own authorization.

## 5. Evidence and assumptions

**Checked:** the listed v1.8 lines; packages v1 and v2; review round 12; architecture §5. GL was not opened. No data, no study, no code.

**Formal model (DERIVED from l.69, l.74–76, §8.1, §5.8, N6).** The events are:
- CH: charter fixed.
- KP: Kind P GL hash.
- g: a generation step.
- AS(p): assignment of the judges for pair p.
- r¹(p), r²(p): the two rulings under A. Under B, r(p) is the ruling and a(p) the audit.
- Ec: E_close.
- Ac: A_close (B only).
- K: any §8.1 computation.
- U: unseal.
- Rep: R5/N6 reproduction.
- J4: adoption.

The duties (≺ means "must precede"):
- **FACT** (l.75–76, l.78): CH ≺ g; Ec ≺ K; Ec ≺ U; KP ≺ S5 data (V-12).
- **DERIVED** from §8.1 and §5.8: K ≺ Rep ≺ J4.
- **A:** AS(p) ≺ rⁱ(p) ≺ Ec.
- **B:** AS(p) ≺ r(p) ≺ Ec ≺ a(p) ≺ Ac ≺ K, U.

**Violation states (DERIVED from l.76).** Any x ≺ y duty can be breached. The breach is recorded as DEV(y before x). It changes no input. A ruling made after exposure to withheld information is kept and disclosed as unblinded. An unrecorded breach is undetectable (U-2).

**Leaf semantics (both options).** ℓ(p) = ⊤ iff the two values are L and L, ⊥ iff they are X and X, and ? otherwise, including when a value is missing.

**Formal results.**
- **Lemma A (DERIVED in package v2; holds per reviews 12a/12b).**
  - *Premises:* C1, a fixed manifest, with downgrades never fed into generation; C2, sound checkers; C3, OPEN ⊑ ROBUST and OPEN ⊑ NCTF; C4, leaves change only through evidence events.
  - *Conclusion:* a change ⊤ or ⊥ → ? moves the outcome only toward OPEN.
  - *Limit:* it says nothing about refinements ? → ⊤ or ⊥. A refinement informed by results is a selection, not new information (N1).
- **Information monotonicity (architecture §5.3).**
  - *Premises:* a fixed manifest M and strong-Kleene connectives.
  - *Conclusion:* a refinement never flips a determined outcome.
  - *Limit:* only correct refinements are harmless, so informed wrong refinements are not covered.
- **Exclusivity (l.224)** survives agreement semantics, because ⊤ is an edge in G⁺ ⊆ G° (DERIVED).

**Generation premise.**
- **G0: generation does not read J1.**
  - Downgrades never reach generation, so C1 holds under both options.
  - T6 does not arise for either option. HYPOTHETICAL trace: generation ignores J1; r(ab) = X is wrong; T = {a, b}; the second judgement says L, so the leaf is ?; (c′) treats ? as an edge, so the set is undetermined and the outcome is OPEN.
  - A and B then differ only in:
    - an existing duty versus a new one;
    - the Kind P pre-data burden (A);
    - one frozen artifact versus two;
    - stall behaviour.
- **G1: generation reads J1.**
  - Under B, generation rests on single rulings that cannot be repaired.
  - Under A, C1 fails when generation reads ? as a split (T6).
  - Reading ? as a merge does **not** make C1 true either: a downgrade then causes a merge, so it does reach generation. Whether merging always moves the outcome only toward OPEN needs its own argument, which is **not supplied here**.
  - Open premise (per-T circularity): l.69 defines linkage "through T's formal object", and the formal core indexes leaves per candidate (λ_T). A merged candidate has a new formal object, so its pairs may need fresh rulings. Fresh rulings are refinements, which Lemma A does not cover. Reading per-T leaves before T exists is circular.
  - Whether any G1 procedure can let A protect generation is **UNKNOWN**.

**Hypothetical.** All traces in §6 are fixtures with k_min = 2 unless stated.

**Unknown.**
- G0 or G1.
- The error rates ε and δ, and how independent the judges are (Q-c).
- Whether stopping rules wait for outstanding rulings.
- The code for a missing ruling (A4).
- How to prove that an assignment preceded its ruling (round-12a M3; v2 a2-i or a2-ii). This is open under both options.

**Out of scope for both options.** Placement of J3 concurrences.
- Trace: T = {a, c}; a wrong J3 removes c, which causes vacuous disposal; an informed auditor confirms the J3 after seeing this, giving a false NCTF.
- This is N1 for J3. Under both options it remains open.

## 6. Adversarial examples

Unless stated otherwise, {a, b} is truly linked and T = {a, b} is the only candidate.

| # | Trace | Under A | Under B |
|---|---|---|---|
| T1 audit-after-verdict | Wrong X on ab. K shows NCTF hinging on ab. The second judge, informed, says X. The leaf becomes ⊥, giving a false NCTF | Needs DEV(K before Ec) under the existing duty: recorded and kept; disclosure depends on U-1 | Without B-2: this is the default path. With B-2: needs DEV(K before Ac) under a new duty, with the same recording |
| T2 delayed judgement | The second judge withholds | If the stopping rule or generation waits: no Ec, OPEN `STAGE`, global. Otherwise: ? at Ec, code undetermined (A4), OPEN for sets containing ab, local | Ac never fires: OPEN `STAGE`, global (B-5). A clock fallback would break C4 |
| T3 disagreement (k_min = 3) | Core {a, b, c}: ab and bc agreed L; ac is L/X | Three readings of l.69/l.94. (1) Pair-level: ac = ?, and the chain makes the set connected, so it is coherent and ROBUST is possible. (2) Set-level: "rulings conflict" makes the set undetermined, so OPEN. (3) "Until resolved" attaches only to the witness/certificate clause, and "rulings conflict" is a code only: the result is as in (1), with the code recorded | Identical. A reading must be chosen under both options |
| T4 shopping | An operator re-commissions resolutions of ab until X. This works blind, because X aids (c′) | Before Ec, "until resolved" (l.69) permits it. It closes only if the two rulings are final | After Ec, "J5 resolution" (l.270, l.313) permits it. It needs one audit and no re-audit |
| T5 early computation | Generation is done and the first judgements are in. DEV(K) shows NCTF hinging on ab. The second judge matches the wrong X | Recorded deviation; the leak is as complete as under B | The same, between Ec and Ac |
| T6 generation by one wrong judgement (G1) | Generation groups by link | With ? read as split: r¹ = L, r² = X gives ?, so {a} and {b}, vacuous disposal, false NCTF. A downgrade fed generation: C1 fails. With ? read as merge: needs fresh per-T rulings (open premise). Under G0: absent | r(ab) = X wrongly splits {a} and {b}, giving vacuous disposal and a false NCTF that no audit can reach (round-12a M1). Under G0: absent |
| T7 in-procedure check | A SAT result is visible to a judge | Possible during the pass with nothing recorded (l.76) | Possible after Ec unless withheld (U-1) |
| T8 unseal before the second judgement | Scoring is visible to the second judge | Requires DEV(U before Ec): recorded, with terminal `SCORING-UNAVAILABLE` (l.76) | Requires DEV(U before Ac): recorded, with **no stated consequence** |
| T9 anchoring via candidate (G1) | Ruler wrongly says L, so T = {a, b} is formed | Arises only if generation consumes r¹ before r² is recorded | The auditor sees T and infers L. B-4 cannot hide T. Confirming gives a false ROBUST |

## 7. Decision consequences (v1.8 text a later version would have to change; not drafted)

**Both options:**
- l.69: "One J1 ruling per pair", "until resolved", and escalation.
- l.94 and l.270: the choice of conflict reading; "the J5 resolution" as resolving evidence.
- l.313: J5 scope "relied on".
- l.171 and l.221: R5/N6 checks recorded judgements. A J5 performed there would, by construction, come after the outcome.
- §8.3: fields for assignments, both values and their order.
- The Blind J1 withholding list (U-1).
- N2 (d) l.204: the second judgement becomes part of the "exact" procedure.
- §22.3 rows N-a, C-4, D-B, D-F, A4, N-b.
- The authorization of a new mechanism (§22.4 (a)).
- J3 placement, left open.

**A additionally:**
- P-5 item 1 (l.75): the human steps, and how the stopping rule treats outstanding second rulings.
- Kind P second rulings made before data (l.78; V-12).
- Under G1, the generation procedure's treatment of ?, a charter matter under V-13/O1.

**B additionally:**
- A_close and its GL record.
- An extension of l.76 (B-2), including a consequence for an unseal before A_close.
- The l.69 rule "no ruling after E_close".
- The B-3 scope.
- Stall, duplicate and substitute handling.
- A second frozen artifact for R5/N6.

## 8. Recommendation (analysis only; the decision is the human's)

**The evidence does not allow a placement recommendation until the G0/G1 premise is fixed.**

- **Under G0.** Both placements protect the frozen graphs to the same degree:
  - T1 and T5 leak equally;
  - U-1 is symmetric;
  - neither touches generation.
  
  A is then the more economical choice: an existing duty, one artifact, and an existing consequence for an early unseal. It costs a Kind P pre-data burden that depends on V-12. A recommendation for A under G0 rests on economy only, not on safety.
- **Under G1.** B leaves generation unprotected and adds T9. A could protect generation only through a procedure for which no argument exists here (M3 premise). **No recommendation.**

Neither option removes U-2, the V-13 window, rater correlation (Q-c), or the J3 gap.

## 9. Decision sheet

**Valid only if Q-a = binding.** Record Q-a first.

| Field | Entry |
|---|---|
| Q-a (prior) | ☐ binding second judgement  ☐ accepted limitation (sheet not applicable) |
| Generation premise (prior; a charter constraint interacting with V-13/O1, not decided here) | ☐ G0: generation does not read J1  ☐ G1: generation reads J1  ☐ not yet fixed (placement cannot be decided) |
| Option | ☐ A: two blind rulings inside the pass  ☐ B: post-E_close audit with B-1…B-5 |
| Conflict reading | ☐ pair-level  ☐ set-level  ☐ code-only (§6 T3) |
| Decision | |
| Rationale | |
| Date | |
| Governance recording | Required: a human act entered in the S-Series governance log. Reference: ____ |

## 10. Open questions (undecided; kept separate)

- **Q-a.** Is the second judgement binding, or is the item accepted as a disclosed limitation?
- **Q-c.** Who makes J1 rulings and second judgements or J5 audits: human, model, or mixed?
- **Also open:**
  - G0 or G1, and under G1 the per-T circularity and the merge argument;
  - proof that an assignment preceded its ruling;
  - the A4 code;
  - stopping-rule waiting;
  - Kind P timing (N-b, V-12);
  - U-1 (both options);
  - J3 placement (both options).

## Glossary

- **E_close:** the recorded completion of the recovery pass: the stopping rule has fired, the manifest is hashed, and the hash is entered in GL (l.75).
- **A_close:** Option B's analogous audit-completion event (hypothetical).
- **§8.1 computation:** an admission boolean, a set disposition, C\*(T), an N3–N5 result, or the outcome (l.76).
- **Generation:** the recovery pass's assembly of candidate theories.
- **Unseal:** the opening of the hold-out.
- **⊤ / ⊥ / ?:** linked / not linked / unruled, as the leaf value of a pair.
- **Uncertain ruling:** a judge records L or X while unsure. A single ruling still leaves the leaf at ? under either option; the leaf becomes determinate only if both values agree.
- **Unblinded ruling:** made after exposure to withheld information. It is **kept** and disclosed (l.76), so it is not invalid.
- **Contradicted ruling:** the other judgement disagrees, so the leaf is ?.
- **Audit unavailable, failed or repeated:** unavailable means never recorded; failed means it disagrees; repeated means a further audit is sought when one exists.
- **Unruled pair:** a pair-level status. It counts as no edge for coherence and as an edge for incoherence (l.69).
- **OPEN — INSUFFICIENT EVIDENCE:** the programme outcome when neither ROBUST nor NCTF holds (§7.1). It is always written with its codes. An unruled pair is one possible cause.

## Note: reporting reliability (possibility only; no proposal, no threshold)

The recorded paired values could later be summarized in the verdict record as a reliability indicator:
- the raw agreement rate;
- **Fleiss' κ** or **Krippendorff's α**. The statistic must allow different judges on different pairs; Cohen's κ assumes two fixed raters.

Caveats:
- Chance-corrected statistics depend on prevalence.
- If the judges are the same model (Q-c), agreement may reflect shared error rather than reliability.
