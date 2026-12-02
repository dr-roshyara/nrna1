# Findings package from the spot-check of S0597–S0621, for consolidation S0622–S0647: for the Principal's review

| Field | Value |
|---|---|
| Status | **Authorised by the Principal**, all five as classified below (decision record, addendum 2026-12-02T15:01:59Z); it reaches the Professor through the Principal, with `../../S0622-S0647/PROFESSOR-PROMPT-OPEN-CONSOLIDATION.md`. Before that: **Prepared for the Principal's review; not sent to the Professor.** Nothing here reaches the Professor until the Principal has reviewed and authorised it (decision 3 and the closing line, addendum 2026-12-02T13:01:12Z) |
| Prepared | the Governance Engineer, 2026-12-02 |
| Basis | the independent reviewer's report (`STAGE2-REPORT.md`, claude-sonnet-5-5) and the GE's verification (`GE-VERIFICATION.md`, Opus 5.5). Each case below was **found by the reviewer and confirmed by the GE against the source, the window records and the consolidation records**: two different models agree on its existence |
| Book state | §8.156, §8.159 and §8.161 are unchanged since the settlement commit `cf8d2853a` (`git diff` empty at preparation); the line numbers hold for the working book |
| Rule they enter under | v1.5 §2 step 3: a substantiated defect of the kind *source narrowed* is a finding at the next review, corrected in that review's settlement with R3 |
| Labels | [V] checked against the files · [I] the GE's interpretation |

## Substantiated findings (cause 2, established for this case)

Each finding is a narrowed source: a qualifier, condition or reconciliation the source states, which the step-1 inventory or the window review already had, and which the settled text lacks. *Cause 2, established for this case* means: v1.5 §2 step 1a asks for it, it was on record upstream, and it was lost downstream. One case does not establish a general deficiency.

### B5 — §8.159 .2 L20: the deferrals lose their conditions (normal, minor)
- **Source:** S0613 L165–170 gives each of four deferrals its own condition, and marks differential geometry "Speculative".
- **Book:** §8.159 .2 L20 lists the four deferrals bare; .3 L27 carries only the general "until the core is stable".
- **Evidence [V]:** C165 STEP1-INVENTORY-W1.md L69–75 (item 9) lists all four conditions; REVIEW-REPORT-W1.md L108 marks item 9 covered; consolidation REPORT-C2.md L119 passes it.
- **Cause:** cause 2, established for this case (the drafting dropped what the inventory had; two coverage judgements passed it).

### B7 — §8.159 .2 L22: a tension recorded without the source's own reconciliation (normal)
- **Source:** S0613 L70, L267, L272 reconcile "ready to use" with "cannot be applied" (measure theory waits for the core).
- **Book:** §8.159 .2 L22 records the tension only.
- **Evidence [V]:** C165 STEP1-INVENTORY-W1.md L77 (item 11) states the reconciliation; REVIEW-REPORT-W1.md L30 (W1-12 (1)) asked for the tension only; SETTLEMENT.md L30 added it as a tension.
- **Cause:** cause 2, established for this case (lost between review and settlement).

### C1 — §8.159 .2 L22: "no concept formal" against three marked "Partially" (normal)
- **Source:** S0613 L98, L101, L102 mark three of seven concepts "Partially" formal (L95–103). Mitigation on record: the source's own summary (L93) says "not a formal one", which .2 L19 follows.
- **Book:** §8.159 .2 L22 sets "Nearly Complete" against "no concept formal".
- **Evidence [V]:** C165 STEP1-INVENTORY-W1.md L44, L83 ("only partially formal for three"); REVIEW-REPORT-W1.md L30 (W1-12 (1)) proposed "no concept formal"; SETTLEMENT.md L30 adopted it; consolidation REPORT-C2.md L127 and REPORT-C.md L105 passed it.
- **Cause:** cause 2, established for this case (the qualifier was on record and dropped in the review's proposed wording).

### C4 — §8.161 .3 L39: S8's own "silently" dropped (normal)
- **Source:** S0620 S4 (L1445–1447) has no "silently"; S8 (L1461–1463) says a bounded-context rule "must not silently" become universal.
- **Book:** §8.161 .3 L39 calls S4 "a stronger form" for lacking "silently", then calls S8 "S4's analogue for contexts" and paraphrases S8 without its "silently".
- **Evidence [V]:** C167 REVIEW-REPORT-W2.md L42 (W2-10) raised S4/S8; SETTLEMENT.md L54 accepted it with the analogue wording.
- **Cause:** cause 2, established for this case (the settled paraphrase drops the source's qualifier after review had raised the comparison).

## Separate: B4, probable, not an established finding

### B4 — §8.156 .3 L41: a phrase an accepted finding named, still present
- **Defect, on record [V]:** C162 REVIEW-REPORT-W1.md W-05 (L31) named two sites, including "the book removed it only by separating two senses"; SETTLEMENT.md L21 accepted W-05 and applied the replacement at .3 L38 only. The phrase is still at .3 L41. The consolidation's R3 listed L41 "not read" (REPORT-H L46), and its stage-2 edit of L41 (`cf8d2853a`) kept the phrase.
- **Cause: probable** (cause 2: an accepted correction not carried to its second named site). Not demonstrated: no record says L41 was kept on purpose, and none says it was missed. **This is not an established finding**; it is offered for the consolidation to judge.

## Held back

Not in this package, as decided: the reviewer's own inferences **B16, C2, C3, D1**; the unresolved **D2**; the ambiguous **B9**; the cases found handled or mischaracterised (B1, B2, B3, B10, E1); and the candidate cases (B2 (c), B6, B8, B11, B13, B14, B15, B12 (cause 1 or 2), C5). They are held back from the Professor; they remain in the evaluation (C1).

## For the Principal

- Whether to send all five, or the four without B4.
- The form: as findings at consolidation S0622–S0647's review, for its settlement under §2 step 3 with R3.
- This adds about five corrections to the consolidation's workload; the measurement of span C will record it as an input added by decision.
