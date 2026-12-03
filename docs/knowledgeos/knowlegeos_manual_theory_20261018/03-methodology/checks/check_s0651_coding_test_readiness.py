#!/usr/bin/env python3
"""Checks for the S0651 coding test's execution readiness (decision 2026-12-03T09:51:24Z, package B, with the GE's amendment 2:
empty templates until the item list is fixed). Written before the readiness document and templates."""
import csv, hashlib, pathlib, subprocess, sys
M = pathlib.Path(__file__).resolve().parent.parent
L = M.parent
P = M / "S0651-CODING-TEST-READINESS.md"
t = P.read_text(encoding="utf-8") if P.exists() else ""
T = M / "coding-test-s0651"
R = []
def ck(c, ok, l): R.append((c, bool(ok), l))
run = subprocess.run([sys.executable, "-I", str(L / "tmp/tools/test_coding_agreement.py")], capture_output=True, text=True)
ck("B1", run.returncode == 0 and "coding_agreement.py" in t and "coding_leak_check.py" in t and "test_coding_agreement.py" in t,
   "the tools are named and their tests pass")
heads = {"CODING-SHEET-TEMPLATE.tsv": ["item", "field", "code", "reason"], "RECONCILIATION-SHEET-TEMPLATE.tsv": ["item", "field", "code", "reason"],
         "ITEMS-TEMPLATE.tsv": ["item", "text"], "ITEM-LIST-TEMPLATE.tsv": ["item", "reviewer_ids", "traceability_row", "excluded", "unavailable_reference"]}
ok = True
for n, h in heads.items():
    p = T / n
    if not p.exists(): ok = False; continue
    rows = list(csv.reader(open(p, encoding="utf-8"), delimiter="\t"))
    ok = ok and rows == [h]
ck("B2", ok, "the templates exist with their headers and no rows (amendment 2)")
ck("B3", all(k in t for k in ("TRACEABILITY.tsv", "SETTLEMENT.md", "after the settlement is committed", "5362e832e", "26b54ffdb")),
   "the data inventory names its sources by commit; items drawn only after the settlement")
ck("B4", all(k in t for k in ("Stripping", "coding_leak_check.py", "by hand", "removed")), "the stripping procedure: what is removed, the leak check, hand review")
outs = ["Initial coder agreement", "Disagreements by field", "Reasons supplied or missing", "Reconciled codes", "Unresolved differences",
        "Known-defect effects", "Unavailable fields", "Limitations"]
ck("B5", all(o in t for o in outs), f"each output reported separately (missing: {[o for o in outs if o not in t]})")
ck("B6", "Principal judges" in t and "no threshold" in t, "judgement points named; no threshold invented")
bl = hashlib.sha256((M / "RULEBOOK-v1.6-S0651-TEST-BASELINE-DRAFT.md").read_bytes()).hexdigest()
ck("B7", bl == "0fefdbe9fa7c360dd8b6fc3277383a5f13ac66c6c24dad00401b4b5294a57819", "the frozen baseline is unchanged")
for c, ok, l in R: print(("PASS" if ok else "FAIL"), c, l)
f = [c for c, ok, _ in R if not ok]
print("\nall checks pass" if not f else f"\n{len(f)} failing: {', '.join(f)}")
sys.exit(1 if f else 0)
