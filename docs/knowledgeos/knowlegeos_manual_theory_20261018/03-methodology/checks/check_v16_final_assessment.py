#!/usr/bin/env python3
"""Checks for the v1.6 final assessment (three questions, on the adviser's text relayed by the Principal 2026-12-03).
Written before it. F1 exists, decides nothing; F2 answers the three questions in three sections; F3 Q1 names the
2026-12-02T22:19:11Z §2 condition and the running test; F4 Q2 names the carry items 6, 9 and 14; F5 Q3 names V5-2 to V5-6,
the owner claims, MV-0 and X-4/X-5; F6 a copy-ready freeze line; F7 the draft unchanged.
Usage: python3 -I 03-methodology/checks/check_v16_final_assessment.py"""
import hashlib, pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
T = (M / "RULEBOOK-v1.6-FINAL-ASSESSMENT.md").read_text(encoding="utf-8") if (M / "RULEBOOK-v1.6-FINAL-ASSESSMENT.md").exists() else ""
def sec(n): return (re.search(rf"^## {n}\. .*?(?=^## |\Z)", T, re.M | re.S) or [""])[0]
R = []
def ck(c, ok, l): R.append((c, bool(ok), l))
ck("F1", T and "decides nothing" in T, "exists; decides nothing")
ck("F2", all(sec(i) for i in (1, 2, 3)), "three sections for the three questions")
ck("F3", "2026-12-02T22:19:11Z §2" in sec(1) and "running" in sec(1), "Q1: the condition and the running test")
ck("F4", all(k in sec(2) for k in ("carry item 6", "carry item 9", "carry item 14")), "Q2: the real threats named")
ck("F5", all(k in sec(3) for k in ("V5-2", "V5-6", "Owner 1", "Owner 2", "MV-0", "X-4")), "Q3: the deferrable items")
ck("F6", re.search(r"^> .*Rulebook v1\.6 .*frozen", T, re.M), "a copy-ready freeze line")
ck("F7", hashlib.sha256((M / "RULEBOOK-v1.6-DRAFT.md").read_bytes()).hexdigest().startswith("92d0c786"), "the draft unchanged")
for c, ok, l in R: print(("PASS " if ok else "FAIL ") + c + " " + l)
f = [c for c, ok, _ in R if not ok]
print("\nall checks pass" if not f else f"\n{len(f)} failing: {', '.join(f)}"); sys.exit(1 if f else 0)
