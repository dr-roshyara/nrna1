#!/usr/bin/env python3
"""GE check of the revised proposal asked for by the Principal's instruction recorded at 2026-12-08T21:15:43Z.
O1 not binding; changes no Rulebook text; the earlier proposal marked superseded by this one
O2 deliverables D1-D7 each a heading
O3 the operating model: reading workflow, batches, automated checks, comparison method, verification, alternatives, Principal boundaries,
   a 50-source pilot with measures, and no effort forecast (no "hours" figure in the pilot section)
O4 D4 has the six example kinds, each labelled illustrative (none read from original sources)
O5 the completion standard's ten points answered, each by number
Usage: python3 -I 03-methodology/checks/check_research_operating_model_proposal.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
p = M / "PROPOSAL-RESEARCH-OPERATING-MODEL-AND-REGISTER-20261208.md"; t = p.read_text(encoding="utf-8") if p.is_file() else ""
old = (M / "PROPOSAL-RESEARCH-ANALYSIS-REGISTER-20261208.md").read_text(encoding="utf-8")
o1 = [s for s in ("not binding", "changes no Rulebook text") if s not in t] + ([] if "Superseded by `PROPOSAL-RESEARCH-OPERATING-MODEL-AND-REGISTER-20261208.md`" in old else ["old not marked"])
o2 = [d for d in ("D1", "D2", "D3", "D4", "D5", "D6", "D7") if not re.search(rf"^## {d}\b", t, re.M)]
need = ("Reading workflow", "Batches", "Automated checks", "Comparison method", "Verification", "Alternatives and contradictions", "Principal boundaries", "Pilot")
o3 = [s for s in need if not re.search(rf"^### .*{s}", t, re.M)]
pil = (re.search(r"^### .*Pilot.*?(?=^##)", t, re.M | re.S) or [""])[0]
if not re.search(r"\b50\b", pil): o3.append("pilot size")
if re.search(r"\d+(\.\d+)?\s*(hours|h\b)", pil): o3.append("hours figure in the pilot")
d4 = (re.search(r"^## D4.*?(?=^## D5)", t, re.M | re.S) or [""])[0]
kinds = ("restatement", "extension", "multiple relationships", "competing approaches", "contradiction", "unresolved")
o4 = [k for k in kinds if not re.search(rf"^#### .*{k}.*illustrative", d4, re.M | re.I)]
cs = (re.search(r"^## Completion standard.*", t, re.M | re.S) or [""])[0]
o5 = [str(i) for i in range(1, 11) if not re.search(rf"^\| {i} \|", cs, re.M)]
R = [("O1", o1, "status"), ("O2", o2, "deliverables"), ("O3", o3, "operating model"), ("O4", o4, "worked examples"), ("O5", o5, "completion standard")]
for c, x, l in R: print(("PASS " if not x else "FAIL ") + c + " " + l + ("" if not x else f" ({x})"))
f = [c for c, x, _ in R if x]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
