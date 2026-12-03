# Rulebook v1.6: options for V5-2 to V5-6

*2026-12-03, the Governance Engineer, at the Principal's request ("draft the options for V5-2 to V5-6"). This paper **decides nothing** and changes no rule text: `RULEBOOK-v1.6-DRAFT.md` is unchanged. Each item gives the defect (verification 5 §3), the draft text it bears on, the options, and what the S0651 coding test can add. Checks: `checks/check_v16_v5_options.py` O1–O5, committed RED first (`00e1f8c2b`). Labels: [V] checked · [I] the GE's interpretation · **Principal decides**.*

**A general point [I].** Approval waits for the S0651 test results anyway (decision 2026-12-02T22:19:11Z §2). V5-2, V5-4 and V5-5 bear on fields that the test codes, so its results are direct evidence for them. V5-3 and V5-6 bear on fields or figures the test cannot exercise. The Principal may decide those two now and the other three after the results, or all five at approval.

## V5-2: reasons for codes

> Draft: "A code both then give is the reconciled code; the two coders' reasons for each disagreement are recorded."

The same paragraph allows a code with no recorded reason ("where a reason is not recorded, the other coder sees the code only"), so "are recorded" cannot always hold.

| Option | Text | Effect |
|---|---|---|
| **A** | "…the reasons recorded for each disagreement are kept; a code without a reason is marked so." (the verifier's) | smallest change; keeps the tolerance for a first coder (the integration review) that gives no reason |
| **B** | "Each coder records a reason for each code it gives; a code without a reason is returned to its coder before agreement is computed." The "code only" fallback is deleted | reasons always exist at reconciliation; matches the S0651 test's procedure (Q-A3); a heavier duty on every coder, the integration review included |
| **C** | reasons only for disagreements, given in the reconciliation round (the baseline's form) | lightest; a coder's reason is written after it has seen the other code, so it is weaker evidence |

**Recommendation [I]:** decide **after the S0651 results**. The test runs B as its procedure and will show whether a reason for every code is practical. If it is, B; otherwise A.

## V5-3: the "stage current" for the first detector

> Draft: "A detector that acts at several points or at any time (the Professor's own check, a spot-check, other) is placed at the stage current at the date of its report"

The verifier found four cases with no current stage: overlapping windows (§3 W9), between stages, critical-path theory-turn chains (§12b) and milestone reviews (§12c). A spot-check could then be placed before a detector that reported earlier.

| Option | Text | Effect |
|---|---|---|
| **A** | "…is placed at the stage that the finding's own scope (the window or consolidation holding the defective text) had reached at the date of its report; a finding raised in a theory turn or a milestone review, or outside any stage of its scope, has the first detector **unavailable**." | defined in all four cases; loses the first detector only where no stage applies |
| **B** | as A, but theory turns and milestone reviews get explicit stages of their own (a numbered stage after the consolidation's stage 5) | keeps more data; adds a stage definition that has never been tested |
| **C** | any detector placed by date (own check, spot-check, other) has the first detector **unavailable** | simplest; loses the first detector for every such finding |

**Recommendation [I]:** **A**. The first detector is untestable on the S0651 set (its findings were raised under v1.5), so no test result will inform this; A is the verifier's direction with the least new rule text.

## V5-4: the scope of a reconstruction miss

> Draft: "coded, in addition to class, only for a confirmed finding that is a reconstruction miss: the source's content is stated wrongly or not carried into the book"

The fourth locus, "present but split or narrowed", covers content that is carried and not necessarily stated wrongly, so it falls outside the scope sentence.

| Option | Text | Effect |
|---|---|---|
| **A** | "…the source's content is stated wrongly, not carried into the book, or carried split or narrowed" (the verifier's) | scope and loci agree; argument fragmented and home misapplied keep their locus |
| **B** | delete the fourth locus; split or narrowed content is coded by class only (home misapplied or source narrowed; other), not as a reconstruction miss | narrower count; argument fragmented then has no locus and needs redrafting |

**Recommendation [I]:** **A**, but confirm after the results. This is V4-3, disclosed to the test as a known defect; the results will show how often coders reach for "split or narrowed". If they rarely agree on it, B is the cleaner alternative.

## V5-5: is the locus coded and measured?

> Draft: "Class, reconstruction-miss class, location, consequence, responsibility and severity take **one code** per finding"

The locus is coded per finding (L227) but is in neither list and not named in the agreement rule.

| Option | Text | Effect |
|---|---|---|
| **A** | "Class, reconstruction-miss class **with its locus**, location, …take one code per finding" | the locus is second-coded and its agreement reported like any one-code field |
| **B** | add: "The locus is recorded with the reconstruction-miss class and is not coded for agreement." | the locus stays descriptive; no reliability figure, so no figure may be built on it |

**Recommendation [I]:** decide **after the S0651 results**. The test codes the locus as its own column (commission §4), so its agreement will be known. Adequate agreement favours A; poor agreement favours B.

## V5-6: whose class counts in the per-window figure, and over which findings

> Draft: "the raising reviewer gives each finding its class by the §10 class codes, as it gives its severity; the class is single-coded at the window (proposed A7)."

The draft does not say (a) which class the figure uses when two or more reviewers raise one finding with different classes (§6.2 two reviewers; §12b three under A8), or (b) whether the figure counts all raised findings or only confirmed ones.

**(b) Which findings:**

| Option | Text | Effect |
|---|---|---|
| **A** | "The per-window figure counts confirmed findings only." | matches the coded population (§10 coded measurements; the S0651 test) and the Professor's supplementary class |
| **B** | all raised findings, rejected ones included | measures reviewer output, not defects |

**(a) Several raising reviewers with different classes:**

| Option | Text | Effect |
|---|---|---|
| **C** | "Where several raising reviewers give one finding different classes, each class is recorded; the figure states how many such findings it has and gives the figure under each reviewer's class." | the same treatment as unresolved items at reconciliation; no class is chosen for the reviewers |
| **D** | such findings are reported as **unavailable** in the per-window figure | simplest; loses data |
| **E** | the first-raising reviewer's class counts | a rule no record supports; the order of raising is not detection order (§10) |

**Recommendation [I]:** **A with C.** Per-window figures stay provisional and are replaced by the consolidation's codes (§10), so C only governs the interim figure. The S0651 test cannot inform this, because v1.5 findings carry no reviewer class.

## Copy-ready decision lines (choose within each bracket; an unfilled bracket decides nothing)

> V5-2: [A, the reasons recorded are kept and a code without a reason is marked / B, a reason for every code, no code-only fallback / C, reasons only in the reconciliation round / decided after the S0651 results].

> V5-3: [A, the stage of the finding's own scope, first detector unavailable for theory turns, milestone reviews and outside any stage / B, explicit stages for theory turns and milestone reviews / C, first detector unavailable for every detector placed by date].

> V5-4: [A, scope widened to "carried split or narrowed" / B, the fourth locus deleted / decided after the S0651 results].

> V5-5: [A, the locus is a one-code field measured for agreement / B, the locus is recorded and not coded for agreement / decided after the S0651 results].

> V5-6: per-window class figures count [A, confirmed findings only / B, all raised findings]; with several raising reviewers of different classes, [C, each class recorded and the figure given under each / D, the figure unavailable for those findings / E, the first-raising reviewer's class].

Whatever is chosen is carried into the draft as a rule-text change at approval, checks first. The GE applies nothing before then.
