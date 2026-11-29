# Research note: the candidate theory carried by the pre-registered hypotheses (pre-data structure analysis), 2026-10-17

> # ⛔ RESEARCH NOTE — PRE-DATA, HYPOTHETICAL, NOT EVIDENCE, NOT REGISTERED, NOT COMMITTED

| | |
|---|---|
| **Author** | Session A (researcher) |
| **Why this work, why now** | The chronological corpus reading is blocked. S5 is not authorized (G-LOG-0117: run-3 deferred; G3–G5 open), O1 forbids early corpus reads (G-LOG-0125), and the F-lane extraction is on HOLD (its state file: "F0041+ HOLD"). One theory-development step is nonetheless **required before any data**: under verdict criteria v1.8 P-5 (`audit-p3b/verdict-criteria/VERDICT-CRITERIA-PROPOSAL-v1.8.md` l.78), any candidate theory containing pre-registered (Kind P) claims must be registered **before any S5 data**. No such candidate has been formulated. This note works out its structure from frozen design sources only |
| **Sources (all governing or frozen; no corpus)** | B1 v2 §3 (Freeze 1, sha `d6b23886…`); `prereg_v2.py` `READING` (frozen, sha `827ce461…`); verdict criteria v1.8 §3, §4 (CA-1…CA-9), §11.3 (d), §12 V-2/V-3/V-11; review-record conclusions Q-M1/Q-M2 (Session A, 2026-10-17); Session B's Prop. Q2 (`TRA-CRITICAL-REVIEW-2026-10-17.md` C.1; **not verified by Session A**) |
| **Status labels** | **SOURCE** (stated by the cited frozen text) · **DERIVED** (Session A's argument; same model, unreviewed) · **HYPOTHETICAL** (a candidate structure, untested) · **OPEN** |

## 1. What each confirmatory hypothesis says about KnowledgeOS (SOURCE)

| H | Claim (B1 §3) | Licensed reading if rejected (`READING`) | Object, axis |
|---|---|---|---|
| H1 | "change classes cluster in runs (development is sequentially structured)" | "serial dependence of change classes present beyond Model 0; source/agent unresolved (D0)" | a label's timeline points, in the **agent's timeline order** |
| H2 | "contradiction runs forward in A.10 time" | forward share > ½ beyond Model 0; "PARTLY METHOD-CONSTRAINED … need not be a property of the domain" | dated contradiction relations, on the **A.10 file-date axis** |
| H4 | "birth kinds are ordered in time" | "birth kinds ordered in time in the order lexical < conceptual < formal < operational < governance beyond Model 0" | a label's dated births, on the **A.10 file-date axis** |

## 2. The candidate theory these claims could jointly express (HYPOTHETICAL)

**Name (working):** *staged maturation with forward revision* (T_P).

**Informal content.** A KnowledgeOS concept develops in stages: it is first named (lexical), then explained (conceptual), then formalized, then put into operation, then governed (H4). Its changes come in runs of the same kind (H1). Later sources contradict earlier ones rather than the reverse (H2).

**Formal object (in the sense of OP §14, as v1.8 §3 requires):**
- **Empirical object:** the development histories of the labels of the discovery population.
- **Domain:** labels ℓ with dated events; the kind set K = {lex, con, for, ope, gov}, with rank ρ: K → {1,…,5} in the stated order.
- **Relations:**
  - R₄(ℓ): for births b, b′ of ℓ, ρ(kind(b)) < ρ(kind(b′)) ⇒ date(b) ≤ date(b′), as a *tendency* beyond Model 0, not a law;
  - R₂: for a contradiction (s → t), date(t) < date(s), as a tendency;
  - R₁: on the agent-ordered timeline, change class at step i depends on step i − 1.
- **Codomain:** orderings and dependence statements over histories.
- **Assumptions:** A.10 file dates order sources; the agents' classifications (change class, birth kind, contradiction) are valid (CA-8).

**Mathematical reading (DERIVED).** H4 asserts that the birth-date map is *order-preserving* from the chain (K, ρ) into the time line, statistically, beyond within-object exchange. H2 asserts that the contradiction relation is *time-antitone*. H1 asserts *non-exchangeability* (a first-order dependence) of a label's change sequence. The joint structure is a **labelled transition system** over (label, stage) whose transitions are predominantly rank-increasing in K, with revision edges pointing backward in time. This is the simplest adequate structure (P3b §13.11's "weakest structure" rule): a partial order plus a dependence statement, with no lattice or algebra needed.

## 3. Theoretical findings (DERIVED)

1. **The three claims do not share one time axis.**
   - H2 and H4 use the A.10 file-date axis.
   - H1 uses the agent's timeline order, which is unchecked against A.10 dates: verifier facts reported by Session B (B-15), **not verified by Session A**.
   - Consequence for v1.8's linkage rule J1 (a pair is linked iff it shares an element of T's formal object): **H2–H4 share the time element; H1–H4 share only the object (the label), not the axis.**
   - This is the substantive content of the J1 question for any Kind P candidate. It is a human judgement (J1), not decided here.
2. **Joint satisfiability is trivial.** A history in which births follow the kind order, change classes repeat and contradictions point backward satisfies all three. So coherence condition (a) cannot fail for T_P. **Incoherence can come only from a failed J1 link (c′).** This sharpens the earlier finding that the single H2–H4 judgement is pivotal (packet D3).
3. **T_P is confirmable but not refutable with the frozen instruments.**
   - Non-rejection reads OPEN for H1 and H4 (G-LOG-0133).
   - H2's NR-P licenses only "no forward share as large as 0.7", which cannot dispose of H2's > ½ claim (v1.8 §11.3 (d), ground (iv)).
   - No powered disconfirmation criterion exists (V-11 open).
   - So, as registered, T_P is falsifiable only *relative to Model 0* (it can fail to be confirmed), never refutable. In Popper's sense it is **not yet a falsifiable theory**, only a confirmable one. A registered T_P would block NCTF permanently unless it is disposed by (c′) or V-11 is supplied. This restates v1.8 §11.3 (d) as a property of the candidate itself.
4. **Its confirmable core is narrow and fragile.**
   - H1 cannot be core: CA-8 fails under D0.
   - With k_min = 2, the only Kind P core is {H2, H4} (Q-M1). If Session B's Prop. Q2 holds, H2's forward share on CONTRADICTS-derived relations measures agreement between agent ordering and file dates, not a property of the domain. The core would then rest on H4 alone, below k_min.
   - H4's birth kinds are themselves agent-confirmed classifications of a mechanical detector's candidates (Q-M2). So **without the C1 observation-process model, no part of T_P can be core.**
5. **What T_P is not.** T_P is a theory of the corpus's *development process* (how ideas matured), not of KnowledgeOS's *content*: its concepts, invariants, bounded contexts. A KnowledgeOS content theory can only come from Kind K candidates recovered in S5b (v1.8 P-5), and under V-2 (ii) those need out-of-sample scoring (S5c). **The pre-registered confirmatory family can at most support a process theory.** This is a scope statement the final report must carry.

## 4. Predictions and falsifiers, if T_P were registered (HYPOTHETICAL)

| Claim | Prediction (pre-registered statistic) | What would count against it | Available now? |
|---|---|---|---|
| H4 | Kendall S > Model 0 (one-sided), on labels with ≥ 2 dated births | a powered non-rejection, or a reversed order | **no:** no powered disconfirmation criterion (V-11) |
| H2 | forward count > Model 0 | NR-P "no forward share ≥ 0.7" (cannot dispose a > ½ claim) | partly; method-constraint caveat |
| H1 | runs > Model 0 | — | not core (CA-8) |
| T_P as a whole | H2 ∧ H4 confirmed; J1 links H2–H4 | a J1 "not linked" ruling ((c′)); V-11 criteria, if adopted | only (c′) |

## 5. What this means for the programme (DERIVED)

- **Pre-data registration task.** If any Kind P candidate is to be eligible, T_P (or another Kind P candidate) must be hashed and entered in GL **before any S5 data** (v1.8 P-5; deadlines are `CRITERIA` until V-12 is ruled). Its J1 pair rulings (H2–H4 at least) would be made pre-data. That is item N-b, still open.
- **Before registering it, a deliberate choice is needed** (RESERVED): registering T_P lets a narrow process theory compete for ROBUST under V-2 (i), but it blocks NCTF unless it is disposed. Not registering it removes the Kind-P-only route to ROBUST.
- **Theory-building implication.** The research value of the confirmatory family is to test a *process* hypothesis about how the corpus developed. The KnowledgeOS *content* theory depends on S5 → S5b recovery. That makes the measurement gates (run-3 → G3 → canary → S5), not more method work, the path to a content theory.

## 6. Open questions

- **For Session B:** check findings 1–5, especially the claim that T_P is confirmable but not refutable, and whether that disqualifies it under CA-3's "falsifiable".
- **J1:** do H2 and H4 share an element of a formal object? This is a human judgement, made pre-data.
- **V-11:** without it, any Kind P candidate is non-refutable.
- **Prop. Q2:** verification pending (Session B's claim; code facts not checked by Session A).

## 7. Limitations

- Derived from frozen design texts only. No corpus, S5 data or result of any kind.
- The candidate is a structure, not a finding.
- Same-model reasoning, unreviewed.
- Not registered, not committed.

---

## 8. Investigation of the six research questions (revision r2, 2026-10-17)

r1 of this note had sha256 `eed17218…8fba`; r2 appends this section and changes nothing above it. Sources were read today unless marked. Where two readings are defensible, both are kept.

### Q1. Is T_P confirmable but not refutable, and does that affect CA-3?

- **SOURCE.** For Kind P claims, v1.8 CA-3 ("formal, falsifiable, non-vacuous") is met by "frozen statistic and Model 0 (B1 §3); not UNT/VAC" (v1.8 §4, CA-3 row).
- **SOURCE.** Non-rejections of H1 and H4 read OPEN (G-LOG-0133). The H2 NR-P licence is limited to "no forward share as large as 0.7". No powered disconfirmation criterion exists for H2/H4; that is V-11 (v1.8 §11.3 (d)).

**Derivation Q1-A (eligible).**
- CA-3 is a per-claim *admission* condition, and v1.8 operationalizes it for Kind P as "has a frozen statistic and a Model 0 against which it can fail".
- A claim that can fail to reject Model 0 is falsifiable in the Neyman–Pearson sense used by the instrument.
- Non-refutability is a property of *disposal* (N3), which v1.8 treats separately and declares (§11.3 (d)).
- So T_P's claims meet CA-3 as written, and the asymmetry is a declared limitation, not a disqualification.
- **Premise:** the CA-3 row is authoritative for Kind P.
- **Weakness:** it uses "falsifiable" in a weaker sense than OP's.

**Derivation Q1-B (questionable).**
- In Popper's sense a theory is falsifiable only if some possible observation would *refute* it.
- For T_P, no recordable outcome refutes H2 (> ½) or H4: the outcomes are REJ, or OPEN.
- So T_P is confirmable only. Admitting it under "falsifiable" stretches the term, and lets the programme state a positive verdict that no evidence could have contradicted. That is the asymmetry OP l.174 warns against for negative claims.
- **Premise:** OP's falsifiability is the operative sense.
- **Weakness:** v1.8 explicitly operationalized CA-3 otherwise. Adopting Q1-B would change a criterion, which is reserved.

**Status: OPEN.** Q1-A follows the text; Q1-B is a substantive critique. Supplying V-11 (a new pre-registration version before data) would dissolve the conflict for H2/H4. Assessment requested from the professor.

### Q2. Can H1 be core under CA-8 and D0?

- **SOURCE.** CA-8: "the licensed reading must not say 'source/agent unresolved'. H1 under D0 fails" (v1.8 §4, CA-8 row).
- **SOURCE.** H1's frozen licensed reading contains "source/agent unresolved (D0)" (`prereg_v2.py` `READING["H1"]`; G-LOG-0132).

**Derivation Q2-A (excluded under the frozen instrument).**
- CA-8 tests the *licensed reading*, and the frozen reading contains exactly the excluded phrase.
- No C1 model can change a frozen reading.
- So H1 cannot be core under prereg_v2.
- **DERIVED**, close to SOURCE.

**Derivation Q2-B (includable only by re-registration).**
- If, before any S5 data, a new pre-registration version replaced D0 with a reading conditioned on a C1 attribution result, and the C1 model were designed and adopted, H1 could meet CA-8.
- That requires the G-LOG-0137 rule: a new version, an independent review and a human act before data.
- **OPEN, reserved.**

**Conclusion:** under the current frozen instruments, H1 is out (Q2-A). Q2-B is a route, not a finding.

### Q3. Does H2 measure a domain property or an artefact of observation and ordering?

**Verified today:**
- **(F1) VERIFIED in code.** For every timeline point classed CONTRADICTS, the verifier requires a `contradicted_by` entry whose target is the immediately preceding point in the agent's list (`p3b_s5_r7_reconstruction.py` sha `4dcf8998…`, `summary_violations`: `pred = tl[i - 1]`).
- **(F1′) VERIFIED.** Further `contradicted_by` entries between any two distinct timeline points of the object are permitted. This confirms Session B's correction B-16.
- **(F2) VERIFIED.** No check ties the list order to dates. The reconstruction code states that precedence uses A.10 dated positions only, "never array, list, source_id, UNORDERED-BLOCK or STEP-NUMBER order" (l.10). The verifier's timeline checks (`p3b_s5_verify.py` l.702–716) test fields, not order.
- **(F3) SOURCE, new.**
  - The protocol instructs the agent to build the timeline "IN HISTORICAL ORDER (§14.2 date rules; BULK blocks unordered)" (P3b l.571, l.1559).
  - §14.2 positions files by `best_historical_date` from the file metadata, confirmed as applying to the file (P3b l.1540–1552).
  - H2's orientation uses `file_position` → `dated_position`, which reads the same `best_historical_date` (reconstruction l.51–65).

**Derivation Q3-A (artefact, for predecessor relations R_C).**
- By F1, a CONTRADICTS relation's target is the agent-ordered predecessor.
- By F3, the agent is instructed to order by the same dates that H2 compares.
- So, for R_C relations with both ends dated and untied, "forward" holds **iff the agent complied with the ordering rule** on that adjacent pair.
- Under full compliance, the forward share on R_C is 1 by construction. A rejection of π = ½ on R_C then measures protocol compliance, not how contradictions arise in the domain.
- **DERIVED from SOURCE and VERIFIED premises.** This is stronger than Session B's Prop. Q2, which relied on the absence of a check (F2) only; F3 shows the *instruction* aligns the two orderings.

**Derivation Q3-B (domain content, for other relations).**
- Relations that are not predecessor-forced (F1′) are entered by the agent's judgement of which source contradicts which.
- Their orientation relative to file dates is not fixed by the protocol, so for them "forward" can carry domain information: do later documents contradict earlier ones?
- **Premise:** no other rule orients them. I found none in the reconstruction code read today; the contract text was not fully searched.
- **Weakness:** an agent may still name the earlier source as the contradicted one by habit, a semantic convention, which would re-introduce an artefact.

**Status.**
- On R_C, Q3-A is strongly supported.
- On the other relations, both readings remain; which dominates depends on the share of R_C among H2's relations, which is **unknown before S5 data**.
- The frozen caveat "PARTLY METHOD-CONSTRAINED" understates the R_C part. Changing H2's licensed reading would need re-registration (reserved).

### Q4. Do H4's birth kinds need the C1 model before they can support a theory?

- **SOURCE.** CA-8 for H2 and H4 is "met only once the C1 model shows the reading is not an artifact of agent classification, wherever it rests on one (e.g. H4's birth kinds, §11.5)" (v1.8 §4, CA-8 row; §11.3 item 5).
- **SOURCE.** Birth kinds come from a mechanical detector's candidates, which an agent confirms as ESTABLISHED or MOVED (P3b §9.8 step 5; Session B TRA §6.1, VERIFIED there; Session A has not re-read §9.8 step 5 today).

**Derivation Q4-A (yes, required).** H4's input is an agent-confirmed classification, and the criteria name it explicitly. So without C1, H4 cannot meet CA-8 and cannot be core.

**Derivation Q4-B (partly mitigable).**
- The detector stage is mechanical. If the C1 model (or a reference audit) showed that agent confirmation does not shift the kind or date distribution relative to the detector, CA-8 could be met for H4.
- That still requires C1, or an equivalent validated audit.

**Conclusion:** both derivations require C1 or an equivalent. They differ only in how hard it is to meet. **The answer to "is C1 required?" is yes (SOURCE).**

### Q5. Do H2 and H4 satisfy J1?

- **SOURCE.** J1: an edge exists iff a ruling records that the two claims are "linked through T's formal object (they share an element of its domain, codomain, relation or assumptions, OP §14)". J1 is a human ruling, blind, J5-audited (v1.8 l.69, §8.2).

**Derivation Q5-A (linked).**
- T_P's formal object (§2) contains the assumption "A.10 file dates order sources" and the domain "label histories".
- H2's relations lie within objects' timelines and are oriented by A.10 dates. H4's births are of the same objects and ordered by A.10 dates.
- So they share the A.10 time element (an assumption) and the object domain, and a literal reading of J1 links them.

**Derivation Q5-B (not linked in substance).**
- What they share is a *measurement clock* and the *unit of observation*, not a theoretical construct: neither claim's relation (contradiction orientation; kind order) refers to the other's.
- If J1 is meant to capture theoretical connection, sharing a clock is too weak: almost any two time-stamped claims would be "linked".
- **Weakness of Q5-B:** J1's text says "share an element", not "theoretical connection".

**Further finding (DERIVED): a drafting lever.**
- Whether J1 links them depends on how T_P's formal object is written. Listing "A.10 dating" among T's assumptions creates the shared element. Omitting it removes it.
- The formal object is fixed at registration, before J1 rules. So the drafter of the registration can shape the J1 outcome.
- This is a lever in both directions:
  - linked → ROBUST possible (under V-2 (i)) and NCTF blocked;
  - not linked → disposal by (c′).

**Status: OPEN; a human J1 ruling.** The ruling should be made blind and pre-data (with the registration, N-b), on a formal object drafted without regard to which outcome it favours. Assessment requested from the professor on Q5-A vs Q5-B.

### Q6. What the frozen criteria imply for each case (DERIVED from v1.8 §3, §5.2, §6.2, §11.3; conditional on v1.8 as written, k_min = 2)

| Case | ROBUST via Kind P | Effect on NCTF | Overall, while S5c is prohibited |
|---|---|---|---|
| **T_P not registered** | impossible (no Kind P candidate) | not blocked by Kind P | ROBUST impossible under either V-2 option (K-EG needs CA-9 / S5c); NCTF possible only by disposing every K candidate; likely OPEN |
| **Registered, J1 = linked** | possible **only** under V-2 (i), and only if H2 and H4 are both Holm-REJ and meet CA-1…CA-8. That includes C1 (Q4), V-5 and V-8 with R2 runs, and the H2 artefact issue (Q3) | **blocked permanently** (no V-11, so T_P cannot be disposed; §11.3 d) unless V-11 is supplied | under V-2 (ii): T_P can only block NCTF, so the outcome is OPEN. Under V-2 (i): ROBUST or OPEN, never NCTF |
| **Registered, J1 = not linked** | impossible ({H2, H4} disconnected) | T_P disposed by (c′), after N6 reproduction and J5 audit | as "not registered", plus a recorded disposal |
| **Registered, J1 missing or conflicting** | impossible (no ⊤ edge) | blocked (undetermined; `UNCHECKED`, terminal per v1.8 §7.2) | OPEN |

**Implications (DERIVED):**
- **Under V-2 (ii) (v1.8's recommended option), registering T_P has no upside and one downside:** it can only block NCTF, unless J1 = not linked, which makes registering it pointless.
- **Under V-2 (i), T_P is the only route to ROBUST without S5c.** But Q3 (H2 on R_C is near-artefact) and Q4 (C1 needed) make that route weak.
- **The registration decision therefore depends on V-2** (and on V-3 = k_min, V-11, V-12 for the deadline). It should not be taken before V-2.

## 9. Decision register (Human Arbiter): new items from this note only

Items already listed in the 2026-10-17 decision packet (D1–D6) are not repeated.

| # | Question | Governing rule | Options | Strongest argument for each | Consequences | Recommendation | When |
|---|---|---|---|---|---|---|---|
| R-1 | Register a Kind P candidate (T_P or another) before any S5 data? | v1.8 P-5 (Kind P registered pre-data by a GL hash) | (a) register T_P; (b) register another Kind P formulation; (c) register none | (a) keeps the only S5c-independent ROBUST route under V-2 (i); (c) avoids a permanent NCTF blocker under V-2 (ii) and avoids admitting a near-artefact claim (Q3) | see the §8 Q6 table | **decide V-2 first.** On today's evidence, (c) if V-2 (ii); (a) only if V-2 (i) is chosen *and* C1 is planned | before any S5 data; after V-2; deadline `CRITERIA` until V-12 |
| R-2 | The J1 ruling on H2–H4, if R-1 = (a) | v1.8 l.69, §8.2 J1/J5; N-b (pre-data Kind P rulings) | linked / not linked | Q5-A literal sharing of the A.10 and object elements / Q5-B shared clock is not theoretical linkage | linked → ROBUST possible under V-2 (i), NCTF blocked; not linked → T_P disposed | **no recommendation:** it is a J1 judgement. Who rules it is Q-c | with R-1, pre-data, blind |
| R-3 | Should T_P's formal object be drafted by someone other than the J1 ruler, without regard to the outcome? | v1.8 P-5 registration; Q5 drafting lever | yes / no | yes removes the drafting lever; no is simpler | — | yes | with R-1 |
| R-4 | V-11 (a powered disconfirmation for H2/H4)? | v1.8 §12 V-11; G-LOG-0133/0137 procedure | commission / not | commission dissolves Q1 and makes T_P refutable; not avoids a new prereg version | — | only if R-1 = (a) | before any S5 data |

## 10. Contribution to KnowledgeOS theory (scope statement)

- **HYPOTHETICAL:** T_P, *staged maturation with forward revision*, is a candidate **process** theory: how KnowledgeOS ideas matured in the corpus.
- **DERIVED:** within the frozen instruments, its strongest-looking claim (H2) is largely determined by the observation protocol on predecessor relations (Q3-A). Its other admissible claim (H4) needs the C1 model (Q4). Its third (H1) is excluded (Q2).
- **Consequence:** the pre-registered family cannot deliver a robust process theory without C1, and cannot by itself deliver any **content** theory of KnowledgeOS (concepts, rules, structure). A content theory requires S5 → S5a/S5b recovery (K candidates) and, under V-2 (ii), S5c.

### Q3 addendum (r3): the contract text checked

Source: R7 contract `prompts/20260926_2400_p3b-agent-contract-r7-addendum.md`, l.503 and l.704–716. All points VERIFIED.
- **The field rule for `contradicted_by`:** "`source_id` and `contradicts` are two distinct timeline points of this object. Needs a CONTRADICTION fact (`contradicts_source` = the target) and WHOLE-FILE." It contains **no orientation rule.** This confirms the premise of Q3-B.
- **Rule 3:** a CONTRADICTS point "must appear in `contradicted_by`, targeting its predecessor … 'Predecessor' here means only the adjacent point the class refers to. It carries **no** historical precedence (§4.2)." Non-predecessor entries are allowed with their own CONTRADICTION fact (the S4 → S1 example).
- **A tension, recorded and not resolved (DERIVED).**
  - The contract disclaims historical meaning for list adjacency.
  - P3b §14.3 requires the list to be "in historical order (§14.2)", which is date-based.
  - The verifier checks neither. So under protocol compliance, predecessor relations are date-ordered (Q3-A), while the contract's reading rule says they carry no precedence.
  - H2 takes its orientation from dates, which makes it sensitive to exactly this compliance.
- **The contract's only worked example** points a contradiction from a later point to an earlier one. A habit of naming the earlier source as the target would bias non-predecessor relations forward as well. This is a **plausible convention effect, not shown.**

### Q4 addendum (r4): the source of the birth inputs, re-read by Session A

**Source:** P3b protocol §9.8, step 5 (l.567–585), VERIFIED today: "births ← inspect each CANDIDATE-\*-BIRTH against its SOURCE ROW AND FILE (§14.2): ESTABLISHED-\*-BIRTH[S] | MOVED[S_earlier, quote] | UNORDERED-BLOCK[block] | BIRTH-UNRESOLVED-MTIME-ONLY[S] | NOT-EVIDENCED-IN-CAPTURE". The extraction code (`prereg_v2.py` `h4_dated`) takes, per kind, the earliest A.10-dated S-id cited in `births` (VERIFIED earlier today).

**What this adds (DERIVED):**
- **The kind label comes from the mechanical detector's candidate** (CANDIDATE-*KIND*-BIRTH). Step 5 gives the agent no rule for re-classifying kinds. **The agent decides *which source* establishes the birth**, including `MOVED[S_earlier, …]`, which re-assigns the birth to an **earlier** source. Through that source, the agent decides the date H4 uses.
- So the agent's main influence on H4 is on the **dates** (birth-source selection and MOVED), not mainly on the kind labels. **The C1 model for H4 must therefore cover birth-source/date decisions**, not only "agent classification of kinds" as v1.8 CA-8's example suggests.
- **A directional concern (plausible, not shown).** MOVED moves births *earlier* only. If agents move early-kind births (lexical, conceptual) more readily than late ones, because early mentions are easier to find in older files, that alone would produce an H4-type order.
- **Counterpoint.** Each MOVED must cite a quote from the earlier source, which is checkable evidence. If the earlier source genuinely contains the birth, the move corrects the detector and is not an artefact.
- **Status:**
  - Q4's answer is unchanged: C1 or an equivalent validated audit is required (SOURCE).
  - Its scope is sharpened: the audit must cover MOVED and birth-source decisions.
  - Whether MOVED creates a kind-order artefact is **OPEN** and empirical (it needs S5 data).
- **Correction to my own earlier wording.** "Birth kinds are agent-confirmed classifications" (§3 finding 4, Q4) is imprecise. The *kinds* come from the detector; the agent confirms or moves the *source* and hence the date.
