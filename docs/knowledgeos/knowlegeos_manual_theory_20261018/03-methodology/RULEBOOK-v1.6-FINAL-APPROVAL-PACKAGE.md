# Rulebook v1.6: final Principal approval package (second correction round)

| Field | Value |
|---|---|
| Authority | The Principal's decision 2026-12-02T21:33:47Z, §13 deliverable 8. This package **does not approve** v1.6, does not authorise X-4 or X-5, synchronisation or activation. **v1.5 remains authoritative**; the Professor continues under v1.5 |
| Prepared by | The Governance Engineer. Evidence, recommendation and authority are kept apart: the GE recommends, the Principal decides |
| Verified version | the draft and matrix at `94daf9c60`, unchanged since (check Z10) |

## 1. The deliverables

| # | Deliverable | File | State |
|---|---|---|---|
| 1 | Corrected draft | `RULEBOOK-v1.6-DRAFT.md` | done; 14 new defects found by the verifier (§3) |
| 2 | Matrix | `RULEBOOK-v1.6-TRACEABILITY.tsv` | done, **with a false closure claim**: 32 of 50 changed rows name no owner (NEW-4, confirmed [V]); erratum marked in place in correction report 2 and the closure matrix |
| 3 | Open issues | `RULEBOOK-v1.6-DRAFT-OPEN-ISSUES.md` | done |
| 4 | Checks written first, with results | `checks/check_rulebook_v16_correction2.py` (M1–M33), coding checks Q1–Q9, verifier checks W1–W7, this package's checks Z1–Z10; results in `RULEBOOK-v1.6-CORRECTION-REPORT-2.md` §4 | done; one disclosed lapse (`c9c22154f` committed while Q4 failed) |
| 5 | Finding-closure matrix | `RULEBOOK-v1.6-FOLLOW-UP-CLOSURE-MATRIX.md` | done; L2 N20 corrected to "open" (NEW-4) |
| 6 | X-1, X-2, X-3 status evidence | `RULEBOOK-v1.6-EXPERIMENT-STATUS-EVIDENCE.md` | done; §2 below |
| 7 | Independent follow-up verification | `RULEBOOK-v1.6-VERIFICATION-2.md`, sha256 `f789659d4668776a0bd74f065d89f73ef29118650fd0ff570132f651620f7c51` (recorded at receipt) | done: one reviewer, fresh subagent context, Opus |
| 8 | This package | `RULEBOOK-v1.6-FINAL-APPROVAL-PACKAGE.md` | — |

Also: the coding validation (`RULEBOOK-v1.6-CODING-VALIDATION.md`, with the set, commission, two coder reports and two reconciliations).

## 2. Experiment status, stated separately (decision §9)

- **X-1** (a fresh Professor session per span): **running** under v1.5 by Q9; the S0651 span is its current run [V, evidence record §1]. Its continuation into v1.6 is for the Principal to decide at approval.
- **X-2** (settlement-fidelity column): **running in form** under v1.5 until v1.6 is activated [V, DR L1728, L1743, L1862 Q8]. The GE **disagrees** with the decision text "X-2: ended" as a present fact (clarification 1); the verifier records this as a disagreement for the Principal to rule on.
- **X-3** (reconstruction-miss count): **proposed ended**. Its approved run, two consolidations (S0597–S0621, S0622–S0647), is complete; no continuation is found in DR L1536–L2461 [V: the GE searched to L2075, the verifier the whole range]. Its classes survive only as §10 codes. **Awaiting your confirmation**; the GE assumes nothing.

## 3. The verifier's findings and the GE's disposition

Verdict summary [V, report §2]: of the 22 major follow-up findings, 11 resolved, 9 resolved in part, 1 not resolved (T2 N5, the coding validity), 1 resolved in part as rule text but its validity is the Principal's. Earlier safeguards intact; no critical finding. The GE checked every decisive claim below against the files.

| ID | Finding (short) | Severity | GE check | GE recommendation |
|---|---|---|---|---|
| NEW-1 | X-5 groups not exhaustive (in form, in direction, divergence, holds unassigned); multi-home claims have no rule | high | [V] draft L305, §0 L28 | agree; correct at X-5's approval line (X-5 binds nobody yet) |
| NEW-2 | X-4 "material" may exclude newly discovered knowledge | high | [V] text read | agree; correct at X-4's approval line |
| NEW-3 | No rule for codes still disputed after reconciliation; no decider | high | [V] | agree; correct in a further round: report unreconciled items separately, and name the integration review's confirming reviewer as decider, or the Principal |
| NEW-4 | False closure claim: 32 of 50 changed rows name no owner | high | [V] script over the TSV | agree; erratum marked in place now (records only); owners to be named in a further round; check M27 to test for owners |
| NEW-5 | X-1 note and header changes of this round untraced | normal | [V] X-1 "carried" | agree; trace in a further round |
| NEW-6 | A verifier's "not supported" on a non-edit disposition has no route | high | [V] | agree with the gap; route: the disposition is revised and verified as an edit, or the dispute goes to the Principal. **In part disagree** with the remark that this mixes adjudication into the fidelity control: decision §7 put non-edit dispositions under review on purpose; the verifier judges support, not the finding's merit |
| NEW-7 | First detector by commit is save order; Part B codable only if recorded | normal | [V] coders agree | agree; fold into coding option (b) |
| NEW-8 | §14 lacks the evidence record, the amendments and the second-round records | normal | [V] grep | agree; further round |
| NEW-9 | The mark "(v1.6; 2026-12-02T21:33:47Z)" at L300 is not a defined form | normal | [V] | agree; further round |
| NEW-10 | The X-2 "failed" overstatement survives in matrix row X-2 and correction report L-1, T-1 | normal | [V] | agree; further round (reword as N6-03) |
| NEW-11 | "Is a finding (§6.4)": the checklist carries no such item | normal | [V] | agree; further round (checklist item plus A7) |
| NEW-12 | "Source section" undefined; further reading optional | normal | [I] | agree; further round |
| NEW-13 | The fifth verification count has no owner | normal | [V] | agree; assign to the integration review, from change records |
| NEW-14 | X-4 normaliser role and "incremental yield" decider unassigned | normal | [V] | agree; at X-4's approval line |

Also confirmed [V]: the A6 "Basis" line says the coding validation coded severity, which can be read as if A6 was tested. **A6 was not tested**: both coders coded severity without it. The line should say so in a further round.

## 4. Decisions open for the Principal

1. **Experiment status:** confirm X-1, X-2, X-3 as in §2, and rule on X-2 ("ended" or "running in form until activation").
2. **§10 coding:** option (a), accept as written with the untested fields marked; or option (b), correct the gaps (with NEW-3 and NEW-7) and test again on a new set. **GE recommends (b).** Note the verifier's points: "other" dominates class (34 and 30 of 50), and the v1.6 definitions shrink the reconstruction-miss count by definition (covered by the declared restart).
3. **A6:** approve it untested for synchronisation, or require a test first. GE recommends: keep it proposed until it is tested within option (b).
4. **The verifier's findings:** authorise a third, narrow correction round for NEW-3 to NEW-13 and the A6 basis line, with one fresh verifier; NEW-1, NEW-2 and NEW-14 at the X-4/X-5 approval lines. **GE recommends this, and recommends not approving v1.6 before it.**
5. **GE interpretations to confirm:** the re-verification chain bounded at two verifiers (no third); "fresh session" read as a fresh subagent context; no threshold for coding agreement set by the GE.
6. **Accepted limitations**, stated as limits and not as validation: workload unmeasured; B-01 unmeasured; Part A's acceptance design open; one model family for every reviewer, coder and verifier.

## 5. Copy-ready decision text

> Principal decision on the v1.6 final approval package (second correction round). v1.6 is not approved; v1.5 remains authoritative.
> 1. Experiments: X-1 running under v1.5 by Q9; continuation decided at approval. X-2: [ended / running in form until v1.6 activation]. X-3: ended after its two approved consolidations; its classes remain only as §10 codes.
> 2. §10 coding: option [(a) / (b)].
> 3. A6: [kept proposed until tested / approved untested].
> 4. A third narrow correction round is [authorised / not authorised] for NEW-3 to NEW-13 and the A6 basis line, checks first, with one fresh independent verifier; NEW-1, NEW-2 and NEW-14 are corrected at the X-4 and X-5 approval lines.
> 5. GE interpretations [confirmed / changed]: two verifiers at most; fresh subagent context; no GE threshold.
> 6. Limitations accepted as limits: workload, B-01, Part A acceptance design, one model family.
> This decision does not approve v1.6, authorise X-4 or X-5, authorise synchronisation or activate v1.6.
