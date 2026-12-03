# Theory turn preparation: the derivation chain, part 2 (the remaining forced-and-derived laws as proofs)

*2026-12-03, the Governance Engineer, on the Principal's decisions R-2 and R-3 of 2026-12-03T18:13:42Z ("At S0723 (Recommended)"; "Derivation chain §9.22 (Recommended)"). **This is a preparation, not a commission and not a research question.** It decides nothing. The turn opens at the S0723 consolidation's development agenda (Rulebook v1.6 §12, RQ-04; §12b). There the Professor writes the turn's research question (§12b: "a research question first") and may adopt, amend or reject anything here, stating why; the commission and the reviewers are set then. Check: `checks/check_turn_preparation_derivation_chain.py`.*

## 1. Why this question (evidence, [V] unless marked)

- The derivation chain is the gap `BOOK-OUTLINE.md` §2 names ("the derivation from primitives to laws as one chain", L44).
- Theory turn 2 of the chain (§9.22, settled v2, 2026-11-11; `review/DERIVATION-CHAIN-TURN/`) answered the first half:
  - the laws derive from three components: the record's type (S laws), Req's references (O and R laws), and the step axioms A_T held as premises (§9.22.3);
  - the primitives were retyped as kinds, fields and A_T by the Principal's decision (2026-11-27, §9.22.6).
- **What it left open:** "Law 1 is derived end to end. The other Fd rows have their grounds named, not proof tables" (§9.22.6, L169). §9.22.5 marks seven entries **Fd** (forced and derived); only law 1 has a proof (§9.22.4, `CON-0278`, validated).
- So this turn **extends §9.22**. It creates no second model and no new chain (Principal R-1, 2026-12-03T18:13:42Z).
- [I] This is the cheapest step that makes the kernel's forced core fully proved. Until it is done, "forced by Req" rests on named grounds for six of seven laws.

## 2. The proposed question

> **For each law §9.22.5 marks Fd other than law 1, does it follow from Req's reference definitions and the decided definitions, by a written proof of the form of §9.22.4 (statement, premises, steps, falsifier, form check)? Where it does not, what is its correct mark?**

The six rows, as §9.22.5 states them (grounds quoted from the table):

| Row | Law | Fd part as marked | Ground named in §9.22.5 |
|---|---|---|---|
| **2** | A1-as-form | **Fd** along the cut axis within one record (Int: a re-reading) | CE* is a function of the cut (C-02); across steps derived from AoT at §9.23.5 item 2 |
| **9b** | no act consumed twice | value: **Fd** for consumptions (Φ gives the later one F) | C-13, A-11; §9.16 L183 |
| **14** | H5, H4 | recognized standing **Fd** by C1 | §9.15 R5; A-12, B F9 |
| **16** | Q1 at a past cut; Q2; replay | the value at a cut **Fd** | C-16 |
| **21** | K5, one answer whoever asks | **Fd** within one designated record (Q1's call identity; the reference is a function) | C-06 |
| **30** | merge order-independent | Q1's values and marks on a merged record **in D**: order-independent | A-10, B F5, C-04 |

**Expected deliverable:** for each row, a proof table as §9.22.4 gives for law 1, or a re-mark (Fs, C, C/Dec, NE, I) with its reason. Then the "What the marks show" list (§9.22.5) restated from the proofs.

## 3. Premises

**Decided premises** (usable as decided; each by its record):
- C1 = constitute; D and its kinds (§9.13.2); CE* on D for Θ_f; the operator Φ and the stage induction (§9.22.4 step 5);
- Req = (Q, O) v3 (§9.19.3), formal form: O1–O4 as EF, each reference met on every valid state; **Req's call identity per state** (the Principal, 2026-11-27);
- the primitives as kinds, fields and A_T (deliverable 1, option (ii), the Principal, 2026-11-27);
- AoT reading (b), as fidelity (the Principal, 2026-11-28); Question O (c); §9.20 (the record is the state); §9.21 v2;
- the class K beside W and App (the Principal, 2026-11-27).

**Open, not to be used as decided:**
- the origin premise as decided (§9.1 L96; any use marked "on the origin premise", as in turn 2);
- origin's independence under AoT (b) (T9-26); the identity rule (T9-18, B-07), which row 30's merge function depends on;
- T9-21 (O1's kinds outside D), T9-27 (Question G), F13, F37, T9-14;
- D-05 field minimality, still in progress (I2 recording time and reason, C-15).

## 4. What would disprove the answer (DC2-n; proposed, for the Professor to commit before any argument)

- **DC2-1.** A record in D, with every stated premise holding, on which a row's derived conclusion fails.
- **DC2-2.** A proof step that uses an open item of §3, or the origin premise, without marking it.
- **DC2-3.** A proof that also holds for an empty Req or an empty set of kinds (the trivial case, DC-8 of turn 2), unless labelled so.
- **DC2-4.** A row kept as Fd whose proof needs a premise beyond Req and the decided definitions. That is not a failure of the turn: it is a re-mark (C, C/Dec or Fs), reported as a result.
- **DC2-5.** Row 30: a merged record in D on which Q1's value or mark depends on merge order. This would also bear on T9-18.
- **DC2-6.** Row 21: two callers with the same call (per state) receiving different answers from one designated record.

## 5. Sources

- **A book-only turn,** as turn 2 was: §9.10, §9.13, §9.15 R5, §9.16 (L183, R2, R3a), §9.19.3, §9.20, §9.21, §9.22, §9.23; `review/DERIVATION-CHAIN-TURN/SETTLEMENT.md` and its reports for the named findings (C-02, C-04, C-06, C-13, C-16, A-10, A-11, A-12, B F5, B F9).
- **No corpus source is planned.** If one is needed, it is opened under §12b (at most 8, logged, predictions recorded first) and the research question is amended first. **The reading position does not move.**

## 6. Methods (proposed; the depth follows the question, §12b)

- **Proof:** each row by the §9.22.4 table form, with "what it does not give" and a falsifier.
- **Form checks (computation, Rulebook L102):** [I] prefer **exhaustive enumeration of every record in D up to a stated bound** (number of entries, items, scopes) to random probes. Within its bound an exhaustive check finds every counterexample. A random probe (turn 2's 3,000 and 2,464 records) bounds only the frequency of failures. Report the bound, the count of records, and, for any sampling, the seed and the sample size. A form check proves no general claim (turn 2's §6).
- **Countermodels:** for every re-mark to C, an exhibited system meeting Req in which the law fails, as for laws 7, 8 and 10a in turn 2.

**Amended 2026-12-03 (GE, after an adviser review relayed by the Principal; still a proposal for the Professor):**
- **The statement before any code.** Each row's statement, premises and falsifier are written down before any model is run, so the computation tests a fixed claim.
- **Extend the existing finite models; build no second one.** The evaluator CE* already has an executable finite model, `tmp/tools/ce_model.py` (version 24, a toy that tests form). Other existing models: `kernel_model.py`, `kernel_type_model.py`, `req_a_model.py`, `t902_state_model.py`, `anchor_model.py`. [V] (files on disk, 2026-12-03.) Bounded enumeration should drive these models, not a new one.
- **A minimal countermodel** for any failure: the smallest failing record by number of entries, found by enumerating in size order. It shows the exact premise a failure turns on.
- **SAT/SMT only as a recorded method.** An SMT solver can decide some rows' constraints over larger bounds. None is installed ([V]: `z3` not importable, 2026-12-03). Adding one is a tooling choice the Professor records under L102; no corpus text goes into it.
- **Row 30, scoped [I].** §9.22.5 marks Fd only "Q1's values and marks on a merged record in D"; the merge function itself is C and depends on the identity rule (T9-18, open). A hypothesis to test, not a result: if CE* reads a record as a set of entries with their citations (not their positions), Q1's order-independence reduces to the merge acting as a join, i.e. associative, commutative and idempotent, under the identity rule. The proof would then hold conditionally on T9-18, and would say so. Join-semilattices (and replicated data types that converge whatever the delivery order) are a possible outside benchmark (Ext, checked against its text). Q2's sequence stays order-dependent under Question O (c), as §9.22.5 already states.
- **What computation proves.** A bounded exhaustive check proves a row only within its bound; a general claim needs the written proof.

## 7. Limits

- No new primitive; A_T is not changed; T9-26 (origin's independence), T9-21, D-05 and every decision listed in §3 stay where they are.
- Rows not marked Fd are out of scope, except where a proof re-marks a row.
- No rule text changes (Rulebook v1.6 frozen); no edit to RESEARCH-PURPOSE.md.

## 8. What the turn's result would show (GE's reading, [I])

- **If all six hold:** every law Req forces is written as a proof, and the kernel's forced core rests on Req and the decided definitions alone. What remains open toward a defensible kernel is then outside the forced core:
  - the independence of A_T's members (T9-26);
  - field minimality (D-05);
  - the five laws not yet expressible (T9-21);
  - the Principal's open decisions on content (T9-12, T9-17, T9-20, T9-27).
- **If some fail:** the re-marks show which "forced" claims were in fact choices, which is equally a result.
