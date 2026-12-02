#!/usr/bin/env python3
"""Checks for the independent verification of the fourth correction round (decision 2026-12-02T23:07:18Z: Decision 1
§4 with the GE's addition). Written before the commission. With --report, the saved report is checked too."""
import hashlib, pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
C = M / "RULEBOOK-v1.6-VERIFICATION-4-COMMISSION.md"
t = C.read_text(encoding="utf-8") if C.exists() else ""
R = []
def ck(cid, ok, label): R.append((cid, bool(ok), label))
ck("Q1", t and "2026-12-02T23:07:18Z" in t and "did not author the corrections" in t and "one fresh" in t
   and "has not reviewed" in t, "cites the decision; one fresh verifier, not the editor, not a reviewer of the findings' scope (Decision 1 §4.5)")
copy = re.findall(r"^- `(/[^`]+)`", t, re.M)
ck("Q2", len(copy) >= 12 and all(pathlib.Path(p.split("#")[0]).exists() for p in copy), "copy list: absolute paths, all exist")
need = ["RULEBOOK-v1.6-DRAFT.md", "RULEBOOK-v1.6-TRACEABILITY.tsv", "RULEBOOK-v1.5.md", "RULEBOOK-v1.6-CORRECTION-REPORT-4.md",
        "RULEBOOK-v1.6-CORRECTION-4-CLOSURE-MATRIX.md", "RULEBOOK-v1.6-VERIFICATION-3.md", "RULEBOOK-v1.6-DRAFT-OPEN-ISSUES.md",
        "RULEBOOK-v1.6-REVIEWER-INSTRUCTIONS-PROPOSED-AMENDMENTS.md", "REVIEWER-INSTRUCTIONS.md",
        "RULEBOOK-v1.6-S0651-TEST-BASELINE-DRAFT.md", "check_rulebook_v16_correction4.py", "check_rulebook_v16_correction3.py"]
ck("Q3", all(any(p.endswith(n) for p in copy) for n in need) and any("PRINCIPAL-DECISION-RECORD-RULES-20261018.md#L2694" in p for p in copy),
   f"package complete (missing: {[n for n in need if not any(p.endswith(n) for p in copy)]})")
ck("Q4", not any(re.search(r"CONSOLIDATION-S0651-S0684|00-access", p) for p in copy),
   "addition (c): no S0651–S0684 review report, copy or 00-access file on the copy list")
ck("Q5", all(k in t for k in ["NEW-4", "NEW-6", "NEW-7", "NEW-13", "V3-1", "V3-9", "[consistent]", "authority table",
                              "unverified", "work as written", "safeguards", "baseline", "X-4"]),
   "mandate: each finding; check fit and strength; the [consistent] tables confirmed or not; controls work; safeguards; baseline; X-4/X-5 untouched")
ck("Q6", all(k in t for k in ["fresh context", "00-access", "to the Principal", "no second verifier", "closes nothing"]),
   "fresh context; no 00-access; open or rejected items to the Principal; no second verifier; the GE closes nothing")
ck("Q7", "one model family" in t and "immutable" in t and "RULEBOOK-v1.6-VERIFICATION-4.md" in t,
   "model-family limit; earlier reports immutable; a separate report")
if "--report" in sys.argv:
    n = "RULEBOOK-v1.6-VERIFICATION-4"
    shaf = M / f"SHA256-{n}.txt"
    ok = (M / f"{n}.md").exists() and shaf.exists() and shaf.read_text().split()[0] == hashlib.sha256((M / f"{n}.md").read_bytes()).hexdigest()
    ck("Q8", ok, "verification report saved verbatim; sha256 recorded and matching")
for cid, ok, label in R: print(("PASS" if ok else "FAIL"), cid, label)
f = [c for c, ok, _ in R if not ok]
print("\nall checks pass" if not f else f"\n{len(f)} failing: {', '.join(f)}")
sys.exit(1 if f else 0)
