#!/usr/bin/env python3
"""Checks for the options paper on V5-7 and the two unverified owner claims (the Principal asked 2026-12-03: "draft the
options for V5-7 and the owner claims"). Written before the paper.
P1 the paper exists and decides nothing; P2 each part quotes its text verbatim from the draft, the traceability TSV or
verification 5; P3 each part has at least two options and a recommendation; P4 a copy-ready line per part, choices in
brackets; P5 the draft and the TSV unchanged since this paper's base (draft sha256 92d0c786..., TSV unchanged in git).
Usage: python3 -I 03-methodology/checks/check_v16_v57_owner_options.py"""
import hashlib, pathlib, re, subprocess, sys
M = pathlib.Path(__file__).resolve().parent.parent
P = M / "RULEBOOK-v1.6-V5-7-AND-OWNER-OPTIONS.md"
T = P.read_text(encoding="utf-8") if P.exists() else ""
SRC = "".join((M / f).read_text(encoding="utf-8") for f in ("RULEBOOK-v1.6-DRAFT.md", "RULEBOOK-v1.6-TRACEABILITY.tsv", "RULEBOOK-v1.6-VERIFICATION-5.md"))
R = []
def ck(c, ok, l, d=""): R.append((c, bool(ok), l, d))
parts = {k: (re.search(rf"^## {k}\b.*?(?=^## |\Z)", T, re.M | re.S) or [""])[0] for k in ("V5-7", "Owner 1", "Owner 2")}
ck("P1", T and "decides nothing" in T, "the paper exists and decides nothing")
bad = [k for k, s in parts.items() if not (q := re.findall(r"^> (?:Draft|TSV|Verification 5): \"(.+)\"$", s, re.M)) or not all(x in SRC for x in q)]
ck("P2", T and not bad, "each part quotes its source verbatim", f"{bad}")
bad = [k for k, s in parts.items() if len(re.findall(r"^\| \*\*[A-Z]\*\* \|", s, re.M)) < 2 or "**Recommendation" not in s]
ck("P3", T and not bad, "at least two options and a recommendation per part", f"{bad}")
bad = [k for k in parts if not re.search(rf"^> {re.escape(k)}: .*\[.+/.+\]", T, re.M)]
ck("P4", T and not bad, "a copy-ready line per part, choices in brackets", f"{bad}")
# Pinned at approval (decision 2026-12-03T11:33:15Z; Owner 2 B corrects the TSV): unchanged from this paper (8e2921454) to 202d2323e.
tsv = subprocess.run(["git", "diff", "--quiet", "8e2921454", "202d2323e", "--", "RULEBOOK-v1.6-TRACEABILITY.tsv"], cwd=M).returncode == 0
ck("P5", hashlib.sha256((M / "RULEBOOK-v1.6-DRAFT.md").read_bytes()).hexdigest().startswith("92d0c786") and tsv, "the draft and the TSV unchanged")
for c, ok, l, d in R: print(("PASS " if ok else "FAIL ") + c + " " + l + ("" if ok or not d else f" ({d})"))
f = [c for c, ok, *_ in R if not ok]
print("\nall checks pass" if not f else f"\n{len(f)} failing: {', '.join(f)}"); sys.exit(1 if f else 0)
