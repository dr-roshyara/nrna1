#!/usr/bin/env python3
"""Checks for the options paper on V5-2 to V5-6 (the Principal asked 2026-12-03: "draft the options for V5-2 to V5-6").
Written before the paper. O1 the paper exists and decides nothing; O2 each of V5-2..V5-6 quotes the draft line it bears on,
verbatim from RULEBOOK-v1.6-DRAFT.md; O3 each has at least two options and a recommendation; O4 a copy-ready decision line
per item with its choices in brackets; O5 the draft is unchanged (sha256 as in the approval dossier).
Usage: python3 -I 03-methodology/checks/check_v16_v5_options.py"""
import hashlib, pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
P = M / "RULEBOOK-v1.6-V5-OPTIONS.md"
T = P.read_text(encoding="utf-8") if P.exists() else ""
D = (M / "RULEBOOK-v1.6-DRAFT.md").read_text(encoding="utf-8")
R = []
def ck(c, ok, l, d=""): R.append((c, bool(ok), l, d))
def sec(n):
    m = re.search(rf"^## V5-{n}\b.*?(?=^## |\Z)", T, re.M | re.S); return m.group(0) if m else ""
ck("O1", T and "decides nothing" in T, "the paper exists and decides nothing")
bad = [n for n in range(2, 7) if not (q := re.findall(r"^> Draft: \"(.+)\"$", sec(n), re.M)) or not all(x in D for x in q)]
ck("O2", T and not bad, "each item quotes the draft verbatim", f"{bad}")
bad = [n for n in range(2, 7) if len(re.findall(r"^\| \*\*[A-Z]\*\* \|", sec(n), re.M)) < 2 or "**Recommendation" not in sec(n)]
ck("O3", T and not bad, "at least two options and a recommendation each", f"{bad}")
bad = [n for n in range(2, 7) if not re.search(rf"^> V5-{n}: .*\[.+/.+\]", T, re.M)]
ck("O4", T and not bad, "a copy-ready line per item, choices in brackets", f"{bad}")
ck("O5", hashlib.sha256((M / "RULEBOOK-v1.6-DRAFT.md").read_bytes()).hexdigest().startswith("92d0c786"), "the draft unchanged")
for c, ok, l, d in R: print(("PASS " if ok else "FAIL ") + c + " " + l + ("" if ok or not d else f" ({d})"))
f = [c for c, ok, *_ in R if not ok]
print("\nall checks pass" if not f else f"\n{len(f)} failing: {', '.join(f)}"); sys.exit(1 if f else 0)
