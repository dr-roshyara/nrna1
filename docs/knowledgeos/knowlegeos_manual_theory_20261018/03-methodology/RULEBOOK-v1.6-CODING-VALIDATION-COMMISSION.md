# Rulebook v1.6 coding validation: commission for two blind coders

| Field | Value |
|---|---|
| Authority | The Principal's decision 2026-12-02T21:33:47Z, §4: "Two coders must independently code the same validation set, blind to each other's results and to the existing coding labels. Agreement must be calculated before disagreements are reconciled." Commissioned by the Governance Engineer (GE), who wrote the rules and therefore codes nothing |
| Rules under test | `RULEBOOK-v1.6-DRAFT.md` at commit `fb55ce3dc`, §10 "coded measurements" and "Codes for findings" (with §2 step 3 and §4's closed set of qualifiers and labels, which the rules cite); severity: `REVIEWER-INSTRUCTIONS.md` "Severity" |
| Set | `RULEBOOK-v1.6-CODING-VALIDATION-SET.md`: all 50 confirmed span findings of consolidation S0622–S0647 (a census), with the recorded codes removed |
| Coders | coder 1 and coder 2, each a separately commissioned `kos-lane-reviewer`, run in parallel in fresh contexts, each blind to the other. Coder 1 runs on Opus and coder 2 on Sonnet; both are of **one model family** (Claude), so agreement between them is not independent model judgement ([P3]) |
| Output | the report as text, saved verbatim with its sha256 by the GE |

## The task

Code every one of the 50 findings in the set, under the rules as written, on these ten fields:
- **class**: one code;
- **rm_class**: reconstruction-miss class; one code, or "—" when the finding is not a reconstruction miss;
- **rm_locus**: "missing from the reconstruction", "in the reconstruction, missing from the claims", or "—";
- **location**: one code;
- **consequence**: one code;
- **responsibility**: D, R, S, O or P; add "origin not shown" where the rule says so;
- **aspects**: several codes, comma-separated, from SU, RA, DR, PI, EV, AE;
- **detected_by**: several codes, comma-separated, from the rule's value list;
- **first_detector**: one value, by the report commit order the set gives;
- **severity**: critical, high or normal, by `REVIEWER-INSTRUCTIONS.md`.

**Apply the rules as written.** Where a rule does not decide a case, choose the code you judge closest and say in the reason column that the rule did not decide it. Do not repair the rules. Rule gaps are one of the things this test measures.

## Files you may open (nothing else)

1. `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.6-CODING-VALIDATION-COMMISSION.md` (this file)
2. `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.6-CODING-VALIDATION-SET.md`
3. `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/RULEBOOK-v1.6-DRAFT.md`
4. `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowlegeos_manual_theory_20261018/03-methodology/REVIEWER-INSTRUCTIONS.md`

**Do not open** the consolidation's `INTEGRATION-REPORT`, its `TRACEABILITY.tsv`, its reviewer reports or settlement files, the book, the corpus, any `00-access/` file, any other coder's report, or any other file. Do not search or list folders. Do not run git commands. Nothing is written to the repository.

## Report format

1. **Disclosure:** the context you started with, and anything you used beyond the four files (there should be nothing).
2. **Codes:** one Markdown table with the columns `ID | class | rm_class | rm_locus | location | consequence | responsibility | aspects | detected_by | first_detector | severity | reason`. There are 50 rows, I1 to I50, in order. Each reason is short and names any rule that did not decide the case.
3. **Rule gaps:** for each field, the cases where the rule did not decide, with the finding IDs.
4. **Files opened, commands and searches.**
