#!/usr/bin/env python3
"""Leak check for the S0651 coding test's stripped items (package B; decision 2026-12-03T09:51:24Z). Lists every place
where a stripped item text still carries a recorded code: a severity grade, a class or reconstruction-miss class name, an
X-3 tag or a checklist label. It refuses nothing on its own judgement: every hit is shown, and the Governance Engineer
strips it by hand or records why it is the finding's own wording. Whole words and phrases only.
Input: a TSV with columns item, text. Usage: python3 -I coding_leak_check.py <items.tsv>"""
import csv, re, sys

CODES = ["critical", "high", "normal", "low",                                  # severity grades
         "missed home", "home misapplied", "source narrowed", "dropped qualifier", "overstated lineage",   # classes
         "mechanism misread", "relationship missed", "derivation overlooked", "argument fragmented",
         "limitation omitted", "contribution not integrated", "content misstated",                       # reconstruction-miss classes
         "X-3", "X-2", "checklist class", "severity"]
PAT = [(c, re.compile(r"(?<![\w-])" + re.escape(c) + r"(?![\w-])", re.I)) for c in CODES]


def leaks(rows):
    out = []
    for r in rows:
        for code, p in PAT:
            if p.search(r["text"]):
                out.append(f"item {r['item']}: {code}")
    return out


if __name__ == "__main__":
    if len(sys.argv) != 2 or sys.argv[1] in ("-h", "--help"):
        print(__doc__); sys.exit(0 if len(sys.argv) == 2 else 2)
    with open(sys.argv[1], encoding="utf-8") as f:
        hits = leaks(list(csv.DictReader(f, delimiter="\t")))
    print("\n".join(hits) if hits else "no recorded code found")
    sys.exit(1 if hits else 0)
