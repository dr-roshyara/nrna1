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
