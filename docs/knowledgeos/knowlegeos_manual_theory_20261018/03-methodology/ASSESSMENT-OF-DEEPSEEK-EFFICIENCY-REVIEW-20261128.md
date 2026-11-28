# Assessment of the DeepSeek efficiency review (2026-11-28)

| Field | Value |
|---|---|
| Status | **The Governance Engineer's assessment**, on the Principal's request of 2026-11-28 ("read the review , analyse and find if we can improve ."). **It decides nothing**; each proposal reaches the Principal as a separate decision |
| Input | DeepSeek's reply to `PROMPT-DEEPSEEK-EFFICIENCY-REVIEW-20261128.md`, pasted by the Principal in the GE session on 2026-11-28. It is not saved in the repository; its eight recommendations are R1–R8 below |
| Labels | **[V]** checked in the records · **[I]** interpretation · **[P]** proposal |

## 1. Where the review is wrong or must be corrected

1. **The 23-day pause was not caused by theory turns (R2's premise).**
   - [V] Between 2026-11-03 and 2026-11-27 the lane has commits on three days only: 11-06 (2), 11-09 (1) and 11-11 (22).
   - [V] Both theory turns were issued and settled on **one day**, 2026-11-11 (turn 1 settled `98bf4789a` 17:28; turn 2 settled `18eee3c37` 17:54, +01:00).
   - [I] So the turns cost about one day. The other 22 days were days on which **no lane session ran**: waiting for the Principal, other work, or no session started.
   - **Consequence:** running turns alongside reading (R2) would have saved about one day. The real lever is not leaving the lane idle (see P2).
2. **The role tags do not classify sources (R1, R3).** They classify claims in the book, not corpus sources, so R1's stratification "by role tags" is not possible. [P] Stratify by index range and by source folder or type, taken from the paths on the allowed list.
3. **A lighter review for supporting-only windows would have missed this block's only critical finding (R3).**
   - [V] W-01 was found by the full step-2 review of C115.
   - [V] §8.109's only claim was re-tagged **supporting/viewpoint** in that same review (W-08). The window had no core-theory claim.
   - [I] Under R3 as proposed, C115 would have had the light tier. The pattern of the risk is that errors in **settled core text** are found while reviewing supporting windows that cite it.
   - **Consequence:** R3 is not safe as worded. If it is ever tried, it is a shadow trial only, after E5's measurement.
4. **Most of R4 already exists.** [V] Quote, tag and undefined-term checks run on every window (`close_source.py`: "quotes PASS; tags PASS"; `undefined_terms.py`). Only the stale cross-reference check is new, and that is **E2**, already prepared for this gate.
5. **Drift is a misreading in use, not a change in the register (R5).** [V] W-01 changed no register entry: "the identity link" kept its definition (§9.12 L29) while about 20 settled sections used it in another sense. A diff of the register would not have caught it. [P] Use a **term-usage audit** instead (P3).
6. **Most of the gates are already pre-authorised (R6).** [V] The Professor settles windows without the Principal (standing instruction W1). Only consolidation gates and stop conditions wait. [I] What waits is the restart after a gate, not individual settlements (P2).

## 2. What holds, and the improvements proposed (in order of gain)

**P1. A saturation test (R1, adjusted). This could cut the largest share of the remaining work.**
- [V] The register has held at 265 concepts since 2026-10-26, and the last four windows recorded "no new concept".
- **Design:**
  - an out-of-order sample of about 80 sources from S0428–S2734, drawn by the GE with a published seed, stratified by index quartile and source folder;
  - read under **normal** review;
  - with the definition of "new concept" and the thresholds fixed **before** the draw.
- **Measures, per 100 sources:**
  - new concepts;
  - substantive corrections to settled text;
  - critical findings.
- **Pass:** no new concept, and corrections no higher than in C112–C117. Only then is a tiered-depth coverage rule proposed, as a further trial.
- **Fail:** full coverage stays.
- **Cost:** about 7 hours at the current speed. The test sources are read anyway and count towards coverage.
- **Caveat:** capture–recapture estimates are a secondary signal only.
- **Merge:** the S0452 planted-gap test can be placed on the sample block.

**P2. Reading continues through a gate that needs no decision (new; replaces R2 and R6).**
- **Rule:** when a consolidation settles with no critical finding and no question for the Principal, the Professor reports and **continues reading** without waiting.
- Stop conditions and decision questions still stop the work.
- [I] This targets the idle days that were actually observed.

**P3. A term-usage audit at each consolidation (R5, adjusted).**
- Take each term with a recorded definition in the chapters in scope, or at least the five most cited.
- List its uses in the working book.
- Check each use against the definition.
- This turns the W-01 repair rule into a standing check.

**P4. Stage timing (R7).** Record the time of each stage for the next 10 windows: draft, step 1, step 2, settlement, and gate wait. This is cheap, and it settles E5 and P2 with data.

**P5. E2, the pointer check (R4).** Unchanged; already prepared.

**Not taken up:**
- R2: about one day of gain; the conflicts it would create are real.
- R3 as worded: unsafe, per §1.3.
- R8: matches today's rule; nothing to decide.

## 3. Answers to the review's "what I would need to know"

- **Stage split:** not recorded. P4 adds it.
- **Cause of the 23-day pause:** idle days, not turn duration (§1.1).
- **Core vs supporting share:** most claims since C112 are tagged supporting or record. Counting it exactly is the S0427 consolidation's role report (W8).
- **Planted-gap true-positive rate:** scored by the GE against sealed keys (`PLANTED-GAP-RESULT.md` in each consolidation folder).
- **Definition of "new concept":** a new row in `06-theory/CONCEPT-REGISTER.tsv`. P1 fixes it in writing before the draw.

## 4. Follow-up reply (2026-11-28): assessment

*Input: DeepSeek's reply to the GE's follow-up (corrections plus four questions), pasted by the Principal; not saved in the repository.*

**What holds.**
- **[V, arithmetic] The statistics are right.** With 0 events in n sources, the one-sided upper bound is about 3/n at 95 % (the rule of three) and about 3.7/n at 97.5 %. At n = 80 that is about 4.6 % a source, too weak to license a coverage change; about 370 sources give 1 %. DeepSeek's attribution of the 3.7 factor to Cochrane is not verified by the GE.
- The false-pass modes are real: a rising threshold for "new", and new ideas absorbed as restatements.
- The permanent random-audit tranche is a sound condition for any tiered depth.
- The concordance form of P3 is sound.
- **"Stop on the condition, not on the owner's absence"** matches P2.

**What it misses, and the improvements.**
1. **[I] A bigger sample costs nothing extra.** Every sampled source must be read anyway and counts towards coverage, so P1 only *reorders* reading. The cost of n = 370 rather than 80 is the time until the decision (about 30 hours of reading at 4.7 min a source), not extra work.
   - [P] **A two-stage sequential test:**
     - Stage A: 80 sources. If any new core concept appears, stop, and full coverage stays.
     - Stage B: only if A is clean, extend to about 370.
2. **[V] A blind coder already exists.** Every window has the reviewer's blind step-1 inventory, written before the reviewer sees the draft.
   - [P] The absorption check compares, for C112–C117 and every test window, the inventory's ideas against the register and the draft's dispositions. Any idea the inventory treats as new that the draft files as a restatement is listed and judged.
   - This uses records that already exist, and can start now.
3. **[I] Reading is also the book's audit.** W-01 was found because a new window cited old settled text. Reading fewer sources means fewer occasions to re-examine the book.
   - [P] Any tiered rule therefore requires P3, the term-usage concordance, to be in force first.
4. **Threshold drift.** Re-reading 30 old sources (DeepSeek) costs about 2.5 hours.
   - [P] The cheaper first step is to write the test's definition of "new concept" down before the draw: a new register row, or a reviewer-confirmed idea with no register home. Then check the register's last 20 additions against that written bar.
5. **Method status.** "Read whole, in index order" is Rulebook v1.4 §3. A tiered rule would be a working instruction under v1.4 decided by the Principal, as W3 and W8 were, not a Rulebook v1.5.
6. **Auto-stop list.** Critical findings and access deviations are already stop conditions. New items: the planted-gap floor, the term-audit ceiling, and stream conflict (only if turns ever run in parallel). These belong with P2.

## 5. ChatGPT's reply to the same first prompt (2026-11-28): assessment

*Input: ChatGPT's answer to `PROMPT-DEEPSEEK-EFFICIENCY-REVIEW-20261128.md` (the first prompt only, without the GE's corrections), pasted by the Principal; not saved in the repository. **Data boundary held:** the prompt is self-contained and carries no corpus or book text, so sending it to a second outside service keeps the standing rule.*

**Agreement with DeepSeek is not independent evidence.** [I] Both advisers had the same prompt and the same figures, so where they agree, that shows the prompt's figures point one way, not that the conclusion is confirmed.

**Errors it repeats (it did not have the corrections):**
- It says the 23-day pause happened "during two theory turns" (§1.1: idle days).
- It ranks review overhead as the dominant inefficiency, which the figures do not show (its own "missing" list admits the stage split is unknown).
- Its review tiering (rank 3) carries the W-01 risk (§1.3), although it names "hidden core-theory implications in apparently supporting material" as the risk.
- Its definition-propagation graph (rank 8) triggers on a *change* of definition, which W-01 was not (§1.5).

**What it adds, and the improvements:**
1. **Read during pending decisions** (rank 1).
   - [P] **P2 extended:** reading also continues while a question to the Principal is pending, unless the question concerns the reading method or text the next windows rely on.
   - Critical findings and the other stop conditions still stop the work.
2. **Measures beyond "new concept"** (§3.B).
   - [P] P1 also counts **contradictions of settled claims** and **substantive corrections to settled core text** per 100 sources.
   - This answers its own point that concept saturation is not corpus saturation.
3. **More mechanical checks** (rank 2).
   - [P] E2's pointer check is extended to duplicate section identifiers and settlement completeness: every reviewed window has its settlement, and every finding has a disposition.
4. **"Which sections rely on this term"** (rank 8, re-aimed).
   - [P] A citation list per defined term serves the W-01 repair and P3's concordance; it is not a separate registry.
5. **What "100 a day" means** (its "missing" list).
   - [V] The 4.7 min a source on 2026-11-27 is read, reviewed and settled, measured from first start to last settlement (START-TIMES.tsv; `ed5bd2642`).
   - [P] The Principal's target is to be stated in the same terms.

**Not taken up:**
- The 7–14-day bundled experiment: decisions stay one at a time.
- A parallel priority queue (rank 5): theory turns already read up to 8 sources by search.
- More writers or streams (rank 6): reviewers already run in parallel; one writer stays.

## 6. Perplexity's reply to the same first prompt, with a follow-up on the coverage rule (2026-11-28): assessment

*Input: Perplexity's answer to the first prompt, plus a second part on the coverage rule, pasted by the Principal; not saved in the repository. Data boundary held (self-contained prompt).*

**Its errors.**
- **Arithmetic.** It says the latest rate "would yield about 2,000–2,500 sources/day if sustained continuously". At about 13 an hour that is about 300 a day. Its own figure of 7.6 continuous days for 2,318 sources is right, and implies about 305 a day.
- **The 23-day pause** is again attributed to theory turns (§1.1).
- **Review tiering, and a diff of settled definitions,** carry the W-01 risk (§1.3, §1.5). Its "definition replay" rebuilds a definition from its source, which also checks the definition, not its uses.
- **Active-learning figures** (63.9–91.7 % fewer items screened): [I] they come from systematic reviews, which look for a few relevant records among many irrelevant ones. This corpus is all on-topic internal documents, so the transfer is weak. The GE has not verified the citations. Guest, Bunce and Johnson (2006) is a real, standard reference on saturation.

**A correction to the GE's own §4.1 (found while checking Perplexity's probe design).**
- [V] Rulebook v1.4 §3 (L78): "When index order reaches a source read earlier out of order, it is re-read against the source, not only against the book."
- So a sampled source is read twice under today's rule: once in the probe, and again when index order reaches it. **The claim "a bigger sample costs nothing extra" is wrong as the rule stands.**
- Under today's rule, P1's extra cost is one re-read of each sampled source: about 6 hours for 80 sources, about 29 hours for 370.
- Waiving the re-read for probe sources would be a separate decision. They were already read whole under full review, but the re-read also checks the book as it stands later.

**What it adds.**
1. **A random control stratum** beside the stratified draw, and a sequential rule: reduce only after two consecutive clean batches, with the control agreeing. [P] Folded into P1. This is compatible with the two-stage design (80, then up to 370).
2. **"Deferred, not excluded."** Any tiered rule keeps a full log of deferred sources and a standing right to recall any of them. [P] A condition of any tiered rule.
3. **The question that frames P1:** is the goal exhaustive coverage, or enough evidence for a defensible theory?
   - [V] `RESEARCH-PURPOSE.md` L80 treats coverage as one component of a convergence vector (coverage, uncertainty, evidence, structure, provenance), with unseen knowledge to be estimated.
   - [V] Coverage in index order is a Rulebook rule (§3 L78), third in priority after critical problems and new theory (L45).
   - [D] **Which governs is the Principal's question, and it should be answered before P1 is designed.**
4. **Timing.** [V] Rulebook L45: "Optimisation happens at fixed points, with each consolidation evaluation, on evidence; not by rule changes between them." [I] All of P1–P5 belong to the S0403–S0427 gate, which is now.

**Not taken up:**
- A separate probe branch, outside the book: it would double the integration work.
- Larger windows (10–20): W3 already allows up to 10; there is no evidence that more is safe.
- Record hygiene by content-addressed artifacts: a small gain, with a risk to reconstruction; E4 already reduces commits.
- Decision packets: one decision at a time is the Principal's chosen way of working; the evidence shows the lost time was idle days (§1.1).

## 7. ChatGPT's review of Perplexity's reply (2026-11-28): assessment

*Input: pasted by the Principal; not saved in the repository.*

- **A false premise.** ChatGPT treats P2 ("the continuous-reading rule") as already in force. [V] It is not: the Principal has not approved it to the Governance Engineer, and it has not been sent to the Professor. Its conclusions that P2 "already resolves" the bottleneck are conditional on that approval.
- **Confirmed:** Perplexity's arithmetic error (about 310 a day at the latest rate, run continuously), as in §6.
- **Adopted: three separate decisions.**
  - [P] **Coverage** (must every source be read?), **ordering** (which next?) and **review depth** (how hard is each checked?) are decided separately, never as one tiered policy.
  - This sharpens the coverage question in §6, item 3.
- **Adopted: measure the baseline before any experiment.**
  - [P] Run with P2 in force and P4's stage timing, then run one experiment at a time.
  - This matches Rulebook L45 (optimisation at fixed points, on evidence).
- **Not adopted as "now": record hygiene.** The frozen copies serve the planted-gap audit, so changing their storage is its own decision.
- **[I] Returns from further consultation are now small.** Five adviser outputs agree on the direction. What remains is the Principal's decisions.
