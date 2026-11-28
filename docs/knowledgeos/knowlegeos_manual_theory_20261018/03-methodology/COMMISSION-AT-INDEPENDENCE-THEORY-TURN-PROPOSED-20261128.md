# Theory turn 3, the independence of A_T (proposed commission)

| Field | Value |
|---|---|
| Status | **Approved by the Principal, option (a), 2026-11-28** (decision record); dependency wording refined the same day (§5). *Originally proposed by the Governance Engineer for the Principal's decision.* Written after the Principal asked for a theory-first next phase (2026-11-28; milestone note §7). It follows the method of `COMMISSIONS-CHAIN-R2-R1-THEORY-TURNS-20261103.md` (Rulebook v1.4 §12b) |
| Deliverable | 1, the primitives: the second half of primitive minimality ("the independence of A_T's members", RESEARCH-PURPOSE L46). It also bears on deliverable 2, because the step laws are held as axioms |
| Labels | **[V]** read in the book · **[P]** proposal |

## 1. Why this turn, and why now

- [V] Deliverable 1 was re-typed on 2026-11-27: the primitives are the record's kinds and fields plus the axiom set A_T. **Its minimality has two halves:**
  - field minimality: P-field's test, in progress (D-05);
  - the **independence of A_T's members: open** (§9.22 L165).
- [V] A_T, held as premises of P (§9.22 L58):
  - append-or-tombstone (the transition map, Th1 step 7, §9.20.4);
  - origin (a premise, not decided);
  - P-loss;
  - the guard set, as decided per law (F36).
- [V] The step laws 7, 8 and 10a and law 6's edit ban are not forced by Req and stay in A_T (Req per state, 2026-11-27; §9.22 L118, L122, L151).
- [V] **Candidate dependences already named, none shown** (§9.22 L168):
  - law 8 with law 7;
  - law 10a from law 7, in Th1's form;
  - law 4a's entry half with law 2.
- [V] The method is already in the book: **P-axiom's test is an independence model**, a system that meets Req and every other axiom but not this one (§9.22 L69). Instances of the form exist: §9.8 M1–M3; §9.1 L89–91 (the deleting record, the forge).

## 2. The research question (to be committed before any source is read)

> For each member of A_T, and for each step law held in A_T: is there an independence model, a system meeting Req (per state) and every other member but not this one? Where there is none, from which members does it follow, and by what derivation?

**What would refute an independence claim:** a derivation of the member from the others within P.
**What would refute a dependence claim:** an independence model.

## 3. Deliverable and what counts as done

- **A table with one row per member:**
  - the member;
  - its outcome: **independent** (with its model), **derived** (with its derivation and premises), or **open** (with what was tried);
  - its home in the book.
- **The three named candidate dependences** each get an outcome.
- **Nothing is removed from A_T by this turn.** A member shown to be derived is reported, with its consequence, **for the Principal's decision**, as the precedent of 2026-11-27 for Req's call identity.
- **Origin stays a premise.** The turn may show what follows if it is dropped, but does not decide it.
- **Done when** every member has an outcome, the reviewers' findings are settled, and §9 carries the result with R3 notes.

## 4. Method (as theory turns 1 and 2)

- **Sources:** at most 8, found by logged search, read whole as `topic-full`. The book itself is the main input (§9.1, §9.8, §9.20, §9.22).
- **Models:** each independence model is stated precisely enough to check, as a small state space with its transitions. Where `tmp/tools/ce_model.py` can encode a model, it is run, and its output is cited.
- **Reviewers:** three, blind first. Two `kos-lane-reviewer` sessions on different models and one `kos-theory-reviewer`, none on an outside service.
  - Step-1 answers are hashed before the draft is shown; reports are hashed.
  - R3 notes on every accepted correction.
- **Labels:** each outcome is marked Ded (a derivation), a model (a constructed counterexample), or Int (interpretation, where a law's wording must be read).

## 5. Reading during the turn

- [P] **The turn runs alongside reading,** unlike turns 1 and 2, which paused it.
  - Under W10, a reading window waits only if its draft would rely on A_T's membership, for example a window that maps a candidate onto a step law.
  - The Professor records "independent of turn 3" or "waits on turn 3" before each window, as for pending questions.
- *The alternative:* pause reading for the turn, as before. [V] Turns 1 and 2 each took less than a day of work (both settled 2026-11-11).

*(Refined 2026-11-28 on the Principal's instruction, replacing the dependency wording above: running turn 3 alongside reading does **not** automatically hold every window that maps a source onto a step law. Before each window, the Professor assesses and records the window's dependency on turn 3 under C1 (W10). Independent windows continue. **A window is held only where a material dependency on turn 3's pending result is established and recorded**, with the reason. Decided 2026-11-28: option (a), approved.)*

## 6. Options for the Principal

- **(a)** Issue turn 3 as above, **alongside reading**.
- **(b)** Issue turn 3, **with reading paused** until it settles.
- **(c)** Not now: finish reading S0428–S0452 and its consolidation first.

**Recommendation: (a).** It is the remaining half of deliverable 1. The method is in the book already, the three candidate dependences give it a definite starting point, and W10 protects windows that could rely on it.

**Copy-ready, for the Professor:**
> "Theory turn 3 (independence of A_T), as written in `03-methodology/COMMISSION-AT-INDEPENDENCE-THEORY-TURN-PROPOSED-20261128.md`: commit the research question first; for each member of A_T and each step law held in A_T, give an independence model or a derivation, or mark it open with what was tried, including the three candidate dependences of §9.22 L168; at most 8 sources by logged search; three blind-first reviewers (two kos-lane-reviewer on different models, one kos-theory-reviewer; none on an outside service); nothing is removed from A_T, and any derived member is reported for my decision; origin stays a premise. Run it alongside reading: before each window record 'independent of turn 3' or 'waits on turn 3'. Report when it settles."
