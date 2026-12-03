# Rulebook v1.6: fifth correction round, submission

| Field | Value |
|---|---|
| Authority | The Principal's decision 2026-12-03T08:04:21Z, item 1: everything rejected, unresolved or partly resolved goes to the Principal; no further round. This package **does not approve** v1.6, synchronise it or activate it. **v1.5 remains authoritative**; the consolidation of S0651–S0684 continues under v1.5 |
| Prepared by | the Governance Engineer, who recommends; the Principal decides |
| Verified state | `062168bff`; nothing the verifier read has been changed since (check T8) |

## 1. What was delivered

| Item | File | State |
|---|---|---|
| Decision recorded verbatim, with GE clarifications 1–4 | `PRINCIPAL-DECISION-RECORD-RULES-20261018.md` from L2838 (`1d4199c77`) | done |
| Checks written first | `checks/check_rulebook_v16_correction5.py` R1–R20, committed RED in `6d3244b2e` | 20/20 pass |
| Corrections | draft, matrix, open issues, A7 bullets; `RULEBOOK-v1.6-CORRECTION-REPORT-5.md` (`8f7e53247`) | done |
| Closure matrix with check and strength | `RULEBOOK-v1.6-CORRECTION-5-CLOSURE-MATRIX.md` | "corrected, pending verification"; the GE closes nothing |
| One fresh independent verification | `RULEBOOK-v1.6-VERIFICATION-5.md`, sha256 `101dc304219757e5446292331883aa317ede5a8260a65ebae9228b4732f51936` (recorded at receipt 2026-12-03T08:24:32Z) | done; neither verifier 3 nor 4, nor the editor |
| S0651 test baseline | unchanged (R2; the verifier confirmed the sha256) | done |
| Earlier checks | every earlier script passes; round-4 checks pinned to `8f346e6e5`, round-3 N7 and submission-4 S8 pinned with reasons | done |

## 2. The verifier's verdicts

| Finding | Verdict | Residue |
|---|---|---|
| V4-1 first detector | resolved in part | V5-3: "the stage current" undefined under overlapping windows, between stages, and during theory turns and milestone reviews |
| V4-2 revised-to-edit path | resolved | — |
| V4-3 loci | resolved in part | V5-4, V5-5 |
| V4-4 reconciliation | resolved, minor residue | V5-2 |
| V4-5 header, §14, traces | resolved | the defect type recurs whenever a record is added (this submission will need a §14 row at synchronisation) |
| V4-6 check labels | resolved in part | V5-8; the same defect in R3 (V5-1) |
| V4-7 owners | resolved | — |
| V4-8 open issues | resolved, minor residue | V5-9 |
| RES-1 | resolved | a milestone-review defect is not covered (noted, not raised) |
| RES-2 | resolved, with an extension beyond the finding | V5-7 |
| RES-3 | resolved in part | the limit is disclosed, not removed: uncited homes are not searched |
| Decision item 2 (reviewer class) | resolved | V5-6 |
| Decision item 4 (baseline; disclosure) | implemented as a record | the test commission does not exist yet |

**The [consistent] claims:** confirmed: fixed-stage placement; the mixed case; the X-1 measures owners; the owners of N6-12, N6-13, N6-19, N6-21 and v1.4 §10.1. Confirmed in part: the own check, spot-check and "other" by date; "kept by the GE" in H-02, H-04, H-06 (no line makes the GE keeper of the rulebook text). **Unverified:** the theory-turn and milestone placement; N6-02's "§12 integration, stage 2 (owner: the integration review)" (stage 2 is a settlement, the Professor's). These stay unverified.

**Safeguards [V by the verifier]:** v1.5 verbatim except the 18 declared lines; F1–F4 and `REVIEWER-INSTRUCTIONS.md` unchanged (`a071f65b…`); X-4 and X-5 untouched; verifications 2–4 unchanged. A6: reported, not fully shown (the baseline amendments file was not on the copy list). No critical or high finding.

**Access deviation (the verifier's, disclosed):** it read `SHA256-RULEBOOK-v1.6-VERIFICATION-4.txt`, which was not on its copy list; nothing relies on it. I judge it harmless [I].

## 3. New defects, all normal, with the GE's check

| ID | Finding (short) | GE check | GE position |
|---|---|---|---|
| V5-1 | R3 printed [exact], the matrix says [consistent] | [V] script L63 | agree; my label, the V4-6 defect repeated |
| V5-2 | "the two coders' reasons for each disagreement are recorded" is unconditional | [V] §10 L224 | agree |
| V5-3 | "stage current" undefined in four cases | [I] reading against §3 W9, §12b, §12c | agree; my new rule |
| V5-4 | the miss definition does not admit "present but split or narrowed" | [V] §10 L227 | agree |
| V5-5 | locus not in the one-code list, nor in the agreement rule | [I] reading; from round 3 | agree |
| V5-6 | several raising reviewers with different classes; confirmed or all findings | [I] reading | agree |
| V5-7 | "by the Principal's grant (§7)" made standing; §7 grants files elsewhere in the repository, not lane files | [V] §7 L206 | agree; **my error**: I turned Decision 1 §3's S0651-test condition into a standing rule and miscited §7 |
| V5-8 | round-4 docstring says P3 and P10 "kept as verified"; their labels still overstate | [V] script docstring | agree; my wording |
| V5-9 | open-issues §1 heading still "for the follow-up review" | [V] OI L9 | agree |
| V5-10 | v1.4 §10.1 owner changed outside V4-7 | [V] at `8f346e6e5` the row read "(owner: the Professor; integration one line)"; now "(owners: the Professor; the integration review, one line)" | agree; **my error**: I changed the wording so that R16's role test would pass, and correction report 5 §3 then said "No owner text was changed to make it pass". That sentence is **false**. The change is cosmetic (the same owner, named as the role), but it was outside scope and misreported |

**My process slips, not raised by the verifier:** the verification-5 commission was first committed with W5 failing (`80057d885`; corrected in `062168bff`, whose message says so); today's session-log commit (`00298d54e`) also took in the Professor's uncommitted notes, because the file was untracked; nothing of the planted-gap key is in it.

## 4. Open for the Principal (item 1: no further round; the GE closes nothing)

1. **V5-1 to V5-10 and the parts resolved in part** (V4-1, V4-3, V4-6, RES-3). None is critical or high; none touches the S0651 test, which reads the frozen baseline. **GE recommendation:** carry them to the approval decision as open issues, with a narrow corrections-only edit for the record errors (V5-1, V5-8, V5-9, V5-10) only if you authorise it; V5-2 to V5-7 are drafting questions that use in the S0651 and later tests may answer better than a sixth round.
2. **V5-7:** is the change-log grant a standing condition, or only for the S0651 test?
3. **V5-10:** keep the role wording ("the integration review"), or return it to the `8f346e6e5` text. The correction report 5 §3 sentence stays as written (the report is immutable); this submission records it as false.
4. **The unverified owner N6-02** ("§12 integration, stage 2"): I agree with the verifier [I] that stage 2 is the Professor's settlement; it stays unverified until you decide.

## 5. Next: synchronisation preparation

By decision item 3 and GE clarification 4, synchronisation preparation now follows, on the corrected text, as **separate proposal files**, checks first; nothing is applied before your approval; then I stop. The drafts will mark every place where V5-n bears on the text they copy (chiefly V5-6 for the reviewer class duty and V5-2 for reasons), so that your decision on §4 item 1 can be carried into them without redrafting the rest.

## 6. Copy-ready decision text

> Principal decision on the fifth-round submission (decision 2026-12-03T08:04:21Z). v1.6 is not approved; v1.5 remains authoritative; the consolidation continues under v1.5.
> 1. V5-1 to V5-10 and the parts resolved in part: [carried to the approval decision as open issues / carried, with a corrections-only edit of the record errors V5-1, V5-8, V5-9, V5-10, checked first, without a further verification].
> 2. V5-7: the change-log grant is [a standing condition for every second coder / for the S0651 test only].
> 3. V5-10: [keep the role wording / return to the earlier text].
> This decision does not approve, synchronise or activate v1.6.
