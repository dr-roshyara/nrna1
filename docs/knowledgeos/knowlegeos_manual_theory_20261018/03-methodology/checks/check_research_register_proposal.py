#!/usr/bin/env python3
"""GE check of the proposal asked for by the Principal's instruction recorded at 2026-12-08T21:09:49Z.
R1 the proposal states it is not binding and changes no Rulebook text
R2 the register's fields: every field the instruction lists has a row in the structure table
R3 one completed illustrative entry, every field filled (no "TBD"), drawn from a settled section outside the held consolidation
   (its section absent from M7-PER-FILE-EFFORT-S0755-S0786.tsv)
R4 the proposed changes to the Professor's responsibilities, as keep / move / stop
Usage: python3 -I 03-methodology/checks/check_research_register_proposal.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
p = M / "PROPOSAL-RESEARCH-ANALYSIS-REGISTER-20261208.md"; t = p.read_text(encoding="utf-8") if p.is_file() else ""
tsv = (M / "M7-PER-FILE-EFFORT-S0755-S0786.tsv").read_text(encoding="utf-8")
r1 = [s for s in ("not binding", "changes no Rulebook text") if s not in t]
F = ("Source reference", "Idea or claim", "Own words", "Existing KnowledgeOS references", "Relation to existing knowledge",
     "Novelty scope", "Alternative approaches", "Contradictions and assumptions", "Logical and evidential assessment",
     "Verification status", "Recommended location", "Next action")
st = (re.search(r"^## 2\..*?(?=^## 3\.)", t, re.M | re.S) or [""])[0]
r2 = [f for f in F if f"| {f} |" not in st]
en = (re.search(r"^## 3\..*?(?=^## 4\.)", t, re.M | re.S) or [""])[0]
sec = re.search(r"settled section §(8\.\d+)", en)
r3 = [f for f in F if not re.search(rf"^\| {re.escape(f)} \| (?!TBD)\S", en, re.M)] + ([] if sec else ["no settled section named"])
if sec and re.search(rf"chapter_08/0{sec.group(1)}-", tsv): r3.append(f"§{sec.group(1)} is in the held consolidation")
r4 = [s for s in ("Keep", "Move", "Stop") if not re.search(rf"^\| {s} \|", t, re.M)]
R = [("R1", r1, "not binding"), ("R2", r2, "register structure"), ("R3", r3, "illustrative entry"), ("R4", r4, "responsibilities")]
for c, x, l in R: print(("PASS " if not x else "FAIL ") + c + " " + l + ("" if not x else f" ({x})"))
f = [c for c, x, _ in R if x]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
