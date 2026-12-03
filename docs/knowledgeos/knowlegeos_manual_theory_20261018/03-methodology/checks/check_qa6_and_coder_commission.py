#!/usr/bin/env python3
"""Checks for Q-A6 (2026-12-03T11:06:40Z) and the coders' commission. Written before both.
Q1 Q-A6 recorded verbatim, with the Professor's decline and that the GE commissions and does not code
Q2 the commission exists, names the coders C1 (opus) and C2 (sonnet), fresh and blind, never the GE, the Professor or the
   integration reviewer
Q3 it names ITEMS.tsv at 433efc381 with its sha256, and excludes items 1, 39 and 95 (135 items coded)
Q4 the inputs: baseline §10 (frozen sha256), A6, the severity definitions, the coding-sheet columns, the granted records
Q5 forbidden: the item list, the README, TRACEABILITY, the reports, the integration report, 00-access, corpus, the other
   coder's sheet, the stage-2 records and SETTLEMENT.md of this consolidation
Q6 the fields: the seven one-code fields (locus as its own field) and aspects; detected by, Part B, first detector not coded;
   "unavailable" allowed; a reason for every code
Q7 ITEMS.tsv unchanged (its recorded sha256)
Usage: python3 -I 03-methodology/checks/check_qa6_and_coder_commission.py"""
import hashlib, pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
CT = M / "coding-test-s0651"
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
m = re.search(r"^## Addendum 2026-12-03T11:06:40Z.*?(?=^## Addendum|\Z)", d, re.M | re.S); a = m.group(0) if m else ""
V = ("Q-A6: the S0651 coding test is authorised on ITEMS.tsv as committed in 433efc381. Items 1 (D2 F20), 39 (C-23) and 95 "
     "(H-03) are excluded. For coding responsibility S and O, I grant by name: 06.99-change-log.md and 08.99-change-log.md; "
     "the SETTLEMENT.md of windows C186–C193; and the SETTLEMENT.md of the 16 earlier consolidations listed in "
     "ITEM-LIST-README.md. The finding IDs in the reviewers' own words stay as written.")
C = (CT / "CODER-COMMISSION.md").read_text(encoding="utf-8") if (CT / "CODER-COMMISSION.md").exists() else ""
sha = (CT / "SHA256-ITEMS.txt").read_text(encoding="utf-8").split()[0]
R = []
def ck(c, ok, l): R.append((c, bool(ok), l))
ck("Q1", V in a and "declined" in a and "does not code" in a, "Q-A6 verbatim; the Professor's decline; the GE does not code")
ck("Q2", all(k in C for k in ("C1", "C2", "opus", "sonnet", "fresh", "blind", "never the Governance Engineer, the Professor or the integration reviewer")), "coders named, fresh, blind, independent")
ck("Q3", all(k in C for k in ("433efc381", sha, "1, 39 and 95", "135")), "the items, their hash, the three exclusions")
ck("Q4", all(k in C for k in ("RULEBOOK-v1.6-S0651-TEST-BASELINE-DRAFT.md", "0fefdbe9", "A6", "REVIEWER-INSTRUCTIONS.md", "item	field	code	reason",
                               "06.99-change-log.md", "08.99-change-log.md", "C186", "C193", "CONSOLIDATION-S0622-S0647")), "inputs and grants named")
ck("Q5", all(k in C for k in ("ITEM-LIST.tsv", "ITEM-LIST-README.md", "TRACEABILITY.tsv", "REPORT-", "INTEGRATION-REPORT.md", "00-access", "corpus",
                               "the other coder's sheet", "STAGE2-PART", "CONSOLIDATION-S0651-S0684")), "forbidden files named")
ck("Q6", all(k in C for k in ("class", "reconstruction-miss class", "locus", "location", "consequence", "responsibility", "severity", "aspects",
                               "detected by", "first detector", "unavailable", "a reason for every code")), "fields, untestable fields, reasons")
ck("Q7", hashlib.sha256((CT / "ITEMS.tsv").read_bytes()).hexdigest() == sha, "ITEMS.tsv unchanged")
for c, ok, l in R: print(("PASS " if ok else "FAIL ") + c + " " + l)
f = [c for c, ok, _ in R if not ok]
print("\nall checks pass" if not f else f"\n{len(f)} failing: {', '.join(f)}"); sys.exit(1 if f else 0)
