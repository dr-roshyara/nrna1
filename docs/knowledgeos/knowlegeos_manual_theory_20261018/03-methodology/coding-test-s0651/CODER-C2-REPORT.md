# Coder C2 report (S0651 coding test)

## Starting context
I was shown only the commission prompt (naming CODER-COMMISSION.md and the key points) and the repository CLAUDE.md files. I used none of it to code. ITEMS.tsv sha256 matched 77be68c9...07e7.

## Files opened (read)
- 03-methodology/coding-test-s0651/CODER-COMMISSION.md
- 03-methodology/coding-test-s0651/ITEMS.tsv (all 138 rows read; items 1, 39, 95 not coded), plus `sha256sum`, `wc` and `head` on CODING-SHEET-TEMPLATE.tsv
- 03-methodology/RULEBOOK-v1.6-S0651-TEST-BASELINE-DRAFT.md: only lines 200-240 (section 10, codes for findings) and a `grep -n "^## "` for headings
- 03-methodology/RULEBOOK-v1.6-S0651-TEST-BASELINE-AMENDMENTS.md (whole; it contains A6 and A7)
- 03-methodology/RULEBOOK-v1.6-REVIEWER-INSTRUCTIONS-PROPOSED-AMENDMENTS.md: `grep -n A6` only
- 03-methodology/REVIEWER-INSTRUCTIONS.md: the "Severity:" bullet (grep -A12)
Files written: CODING-C2.tsv, CODER-C2-REPORT.md (plus scratch files in the session scratchpad: data1.txt, gen.py).

## Searches run
`grep -n "^## "` on the baseline; `grep -n "A6"` on the proposed-amendments file; `grep -n -A12 "Severity:"` on REVIEWER-INSTRUCTIONS.md. Two attempted greps over 06.99-change-log.md and 08.99-change-log.md were DENIED by the permission classifier (twice); I did not work around it. So I opened none of the granted S/O records (change logs, settlements).

## Consequence for responsibility
Every item is coded D (section text and restatements) or R (records: items 55, 62, 99, 111), with "origin not shown". No S or O is coded. Several items suggest an S or O origin from the item text alone (for example 20, 25, 58, 59, 60, 124, 128); I did not code them S or O because the rule requires the granted records and I could not read them. S/O figures from this sheet should not be counted.

## Method
I coded from the item text. Codes and reasons were written in a compact data file and expanded by a script into the 1,080 rows; reasons are generated from per-code templates plus the decisive phrase and site of each item, so they are formulaic. Checked: 1,080 data rows, 135 items x 8 fields, no empty reason, items 1, 39, 95 absent.

## Unavailable
2 codes: item 103, "reconstruction-miss class" and "locus" (the item says only "Six omissions, each judged a minor loss", no detail).

## Rules I applied (judgement calls)
- Qualifier, scope, premise, divergence, attribution and status-label losses are coded "dropped qualifier"; I did not have section 4's closed set, so a missing homonym note, hedge or premise is coded "other". The line between these is uncertain.
- Restoring a qualifier at a restatement (index, map, summary, title, .1) whose claim carries it: consequence "fidelity only", severity "normal" (A6 example). Where a restatement states a false, withdrawn or over-general thing (items 6, 11, 15, 47, 50, 68, 101, 113, 117, 131) I coded severity high.
- Classes missed home versus home misapplied: where a settled home exists and is not cited I coded missed home (earlier in the list) even when a wrong home is cited (48, 110, 114); home misapplied where no other settled home is named (28, 72, 81, 93, 132). Reconstruction-miss class follows: "home misapplied or source narrowed" for those, "not a miss" otherwise.
- Register-only defects (53, 92, 96, 108) coded location "restatements only" (register is not a listed location); items with a claim defect plus register coded claims.
- Header lines of claims count as claims; section header notes (82, 90, 34) as restatements only (status or header line).
- No item coded critical.

## Hard items
10 (omissions from the reconstruction that claims rely on: no clean miss code; I used limitation omitted, missing from both), 79 and 123 (miss class), 54 (location of lineage lines), 72, 81, 132 (home misapplied vs verdict), 20, 59, 111 (consequence of multi-part settlements), 103 (no detail), items 5, 22, 36, 82, 86, 102, 119, 136 etc. whose Settlement segment lists edits that belong to other findings (text appears shared across items); I coded consequence from the finding's own correction.

## Could not follow
The S/O records could not be opened (permission denied), as above. Nothing else.
