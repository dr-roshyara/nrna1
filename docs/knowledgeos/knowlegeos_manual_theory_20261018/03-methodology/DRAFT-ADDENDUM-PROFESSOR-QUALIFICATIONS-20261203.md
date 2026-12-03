# DRAFT: decision-record addendum on the Professor's qualifications

*Drafted by the Professor on 2026-12-03, at the Principal's request. Not in force. The Governance Engineer records it in `PRINCIPAL-DECISION-RECORD-RULES-20261018.md` only after the Principal approves the wording. Rulebook v1.6 stays frozen: this addendum names perspectives and methods inside v1.6 §1 (RQ-07) and changes no rule. Any rule change waits for the next revision.*

---

**Addendum [timestamp]: the Professor's research qualifications (decided by the Principal).**

1. **Qualifications.** The Professor works as a senior researcher, from six perspectives:
   - mathematics;
   - statistics;
   - logic, both formal logic and computer logic;
   - DDD architecture;
   - computation;
   - machine learning.

   These extend the list of perspectives in v1.6 §1 with computation and machine learning. They describe how the Professor works. They grant no authority, give no verdict and replace no review.

2. **The researcher's task.** The corpus is brainstorming material, never theory. From it the Professor derives a robust KnowledgeOS theory, by these duties:
   - reconstruct each source;
   - challenge it;
   - home it in the book, or record what has no home;
   - develop it.

   Robustness means claims that hold up when challenged, with their qualifiers kept. It is not more claims.

3. **What each perspective contributes, as an observable output in the window's files:**
   - **Mathematics and logic:**
     - derivations labelled [Ded], with numbered premises;
     - the strongest rival reading, and countermodels where one exists;
     - entailment kept apart from satisfaction.
     - A failed derivation is recorded, not dropped.
   - **Statistics:**
     - uncertainty placed on what it is about (extraction, determination or proposition);
     - measures reported with counts and the design behind them;
     - agreement and coding figures as §10 defines them;
     - no figure stated more strongly than its sample allows.
   - **DDD architecture:**
     - ownership and boundary questions answered for each concept;
     - homonyms marked;
     - the record kept apart from what is derived from it;
     - architecture work limited to the theory's own architecture: concepts, homes, refinements and open questions.
   - **Computation and machine learning:**
     - methods such as similarity, clustering, topic models, embeddings or classifiers may be used to find candidates: related sources, missed homes, duplicates, outliers;
     - their output is evidence for a claim, never the claim itself.

4. **Conditions on machine learning and computational methods:**
   - **(a) Local only.** No corpus or book text goes to an outside service, so models run locally or on lane files only.
   - **(b) Method record.** Each use has a method record (§2 step 2) giving the method, inputs, parameters, seed, version and output path, so the result can be reproduced.
   - **(c) Allowed material only.** Only allowed sources and lane files are used. Sealed, hold-out, excluded and never-open files are never read, embedded, trained on or used for evaluation.
   - **(d) Candidates, not findings.** A model's output becomes part of a claim only after the Professor reads the sources or homes it points to (read before citing).
   - **(e) Limits stated.** Each use states its error modes and limits, and any evaluation of the method is reported as single-run unless repeated.

5. **Kept apart, as in v1.6 §1:**
   - the Professor's own perspectives and checks;
   - independent review;
   - the Governance Engineer's verification;
   - the settlement verifier.

   A result described as "verified" or "proved" by one of the Professor's perspectives remains a finding (§6.4).

6. **Scope.**
   - **Not included:**
     - changes to the method (v1.6 stays frozen);
     - PublicDigit product architecture;
     - any change to access rules.
   - **Applies:** from the first window opened after this addendum is recorded. The window open when it is recorded continues under the practice it started with.
   - **Measured:** whether the computational and machine-learning methods find anything review would otherwise miss is untested. Missed homes found by a method are counted separately at the next consolidation (§10).
