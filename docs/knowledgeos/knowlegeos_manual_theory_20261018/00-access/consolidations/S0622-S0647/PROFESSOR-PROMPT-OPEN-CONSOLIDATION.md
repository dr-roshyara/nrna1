# Draft prompt to the Professor: open consolidation S0622–S0647

| Field | Value |
|---|---|
| Status | **Not sent.** Drafted by the Governance Engineer on the Principal's request ("write prompt instructions for prof now", 2026-12-02); the GE never messages the Professor |
| Findings package | **Authorised by the Principal**, all five, B4 separately as probable (decision record, addendum 2026-12-02T15:01:59Z). Ready for the Principal to send unchanged |
| History | Before that authorisation this note said the Principal sending the block authorises the findings package (`../S0597-S0621/SPOT-CHECK/FINDINGS-PACKAGE-FOR-S0622-S0647.md`; decision 3 and the closing line of the addendum 2026-12-02T13:01:12Z), and left open sending four without B4 |
| Check | `check_professor_prompt.py` (P1–P14) |

```text
Instructions from the Principal: open the consolidation S0622–S0647

1. Authority. I open the consolidation S0622–S0647 (my decision 5 at the gate; decision record, addendum 2026-12-02T13:01:12Z). Its conditions are met: the workload measurement's phase B is fixed, and I have reviewed and authorise the findings in item 4. Rulebook v1.5 §12 governs; the briefs follow 03-methodology/CONSOLIDATION-BRIEF-TEMPLATE.md; your HANDOVER-S0648 is the starting record.

2. Type. This is not a planted-gap consolidation (the last test was S0597–S0621). The frozen copy equals the working book; the Governance Engineer builds it and verifies it file by file. The Governance Engineer checks the briefs (G1–G8) when the template sets it for a consolidation without a test.

3. Scope, as Rulebook v1.5 §12 sets it: the concept verdicts and the SEQ order of the chapters touched; the older chapters next in the rotation recorded in BOOK-OUTLINE.md; coverage against the saved window inventories of C169–C185; one full reader for every part, and a second blind reader on a different model for the sections written in the span (§8.163–§8.179); the integration review; the term concordance; the qualifier check; the state of each item of manuscript/review/CARRY-TO-S0622-S0646.md. Your HANDOVER-S0648 §4 findings 1–11 are inputs to this consolidation. The settlement proposal reports its results on two dimensions kept apart, as at S0597–S0621: fidelity and correctness; reconstruction and theoretical development.

4. Findings from the spot-check of S0597–S0621. They enter under Rulebook v1.5 §2 step 3: findings at this review, corrected in its settlement with R3. Verify each against the source and the home before you apply it; if you reject one, state why. They go to the settlement, not into the reviewers' briefs. Record them in the settlement as inputs added by my decision. §8.156, §8.159 and §8.161 are unchanged since cf8d2853a, so the line numbers hold.

Four findings, each a narrowed source, cause 2, established for this case (one case does not establish a general deficiency):
- B5, §8.159 .2 L20: the four deferrals are listed without their conditions. S0613 L165–170 gives each its own condition and marks differential geometry "Speculative"; .3 L27 carries only the general "until the core is stable". C165's step-1 inventory had all four conditions (STEP1-INVENTORY-W1.md L69–75, item 9).
- B7, §8.159 .2 L22: the tension between "ready to use" and "cannot be applied" is recorded without the source's own reconciliation (S0613 L70, L267, L272: measure theory waits for the core). C165's inventory stated it (item 11, L77); the review asked for the tension only, and the settlement added it as a tension.
- C1, §8.159 .2 L22: "no concept formal" against S0613 L98, L101, L102, which mark three of seven concepts "Partially" formal (L95–103). The source's own summary (L93, "not a formal one", followed at .2 L19) is the mitigation. C165's inventory had "only partially formal for three" (L44, L83); the wording came from the review's proposal and was adopted at settlement.
- C4, §8.161 .3 L39: S8's own "silently" is dropped. S0620 S4 (L1445–1447) has no "silently"; S8 (L1461–1463) says a bounded-context rule "must not silently" become universal. .3 L39 calls S4 "a stronger form" for lacking "silently", then calls S8 "S4's analogue for contexts" and paraphrases S8 without it. C167's review raised the S4/S8 comparison (REVIEW-REPORT-W2.md L42).

Separate, B4, §8.156 .3 L41: probable, not an established finding. C162's review finding W-05 (REVIEW-REPORT-W1.md L31) named two sites, including "the book removed it only by separating two senses"; the settlement accepted it and applied the replacement at .3 L38 only; the phrase is still at .3 L41, and the last consolidation's stage-2 edit of L41 kept it. No record says L41 was kept on purpose, and none says it was missed. Judge it on the source and the home.

5. X-2 continues unchanged at this consolidation, as you have practised it.

6. Excluded sources. The unread sources of docs/knowledgeos/reviews/kernel/session1/ and session2/ (63 entries, S0648–S1332) are excluded from reading by my decision (decision record, addenda 2026-12-02T14:21:39Z and 14:31:02Z). They are listed in EXCLUDED-CORPUS.tsv at the lane root; CORPUS-ALLOWED.tsv is unchanged. close_source.py and window_briefs.py refuse them. HANDOVER-S0648 §1 says "next S0648"; after this consolidation the next source is S0651 (close_source.py --position reports it). The 48 kernel sources already read (within S0587–S0647) and the book text drawn from them stand and are in this consolidation's scope as usual. Also excluded, by my decision (addendum 2026-12-02T14:55:11Z): every source under docs/knowledgeos/reviews/synthesis/ (305 entries, S1070–S2607), none read in order. S1296 was consulted in BRANCH-01; that consultation and §5.04's use of it stand, but it will not be read in order.

7. Commit f73a14278. It is recorded in 03-methodology/PROVENANCE-NOTE-f73a14278.md; no history rewrite. I deal with the other session's owner. Continue to stage only your own paths, by name.

8. Your access deviation (the grep over the decision record) and the C178 chained removal are noted; no further action.

9. The candidate fork on S0393's removal (§8.175), the topic on the intersection of regime requirements (§8.178) and the fork candidate at THEORY-MAP L268 are not opened in this consolidation; they remain mine. Record any evidence bearing on them that the consolidation finds.

10. Tools (your HANDOVER-S0648 §4 items 7–8) are with the Governance Engineer. No tool changes for this consolidation beyond the exclusion in item 6; correct window_briefs.py output by hand where needed and record each correction, as now.

11. Not authorised: v1.5 changes, v1.6 drafting, R-INT-01, or any widening of the research scope.

12. Stop at this consolidation's settlement: write the handover and stop. Reading does not resume at S0651 without my approval; whether X-1 continues is my decision at this settlement.
```
