#!/usr/bin/env python3
"""Checks for the independent verification of the third correction round (decision 2026-12-02T22:19:11Z, §4;
addendum §2). Written before the commission. With --report, the saved report is checked too."""
import hashlib
import pathlib
import re
import sys

M = pathlib.Path(__file__).resolve().parent.parent
C = M / "RULEBOOK-v1.6-VERIFICATION-3-COMMISSION.md"
t = C.read_text(encoding="utf-8") if C.exists() else ""
R = []


def ck(cid, ok, label):
    R.append((cid, bool(ok), label))


ck("Y1", t and "2026-12-02T22:19:11Z" in t and "did not author the corrections" in t and "one fresh" in t,
   "commission cites the decision; one fresh verifier who did not author the corrections")
copy = re.findall(r"^- `(/[^`]+)`", t, re.M)
ck("Y2", len(copy) >= 12 and all(pathlib.Path(p.split("#")[0]).exists() for p in copy), "copy list: absolute paths, all exist")
need = ["RULEBOOK-v1.6-DRAFT.md", "RULEBOOK-v1.6-TRACEABILITY.tsv", "RULEBOOK-v1.5.md", "RULEBOOK-v1.6-CORRECTION-REPORT-3.md",
        "RULEBOOK-v1.6-CORRECTION-3-CLOSURE-MATRIX.md", "RULEBOOK-v1.6-VERIFICATION-2.md", "RULEBOOK-v1.6-CORRECTION-REPORT.md",
        "RULEBOOK-v1.6-REVIEWER-INSTRUCTIONS-PROPOSED-AMENDMENTS.md", "RULEBOOK-v1.6-EXPERIMENT-STATUS-EVIDENCE.md",
        "RULEBOOK-v1.6-DRAFT-OPEN-ISSUES.md", "RULEBOOK-v1.6-CODING-VALIDATION.md", "REVIEWER-INSTRUCTIONS.md",
        "check_rulebook_v16_correction3.py"]
ck("Y3", all(any(p.endswith(n) for p in copy) for n in need) and any("PRINCIPAL-DECISION-RECORD-RULES-20261018.md#L" in p for p in copy),
   f"package complete (missing: {[n for n in need if not any(p.endswith(n) for p in copy)]})")
ck("Y4", all(k in t for k in ["NEW-3", "NEW-13", "A6 basis", "exact claim", "work as written", "owner", "safeguards", "X-4", "pending"]),
   "mandate: decision items, each finding, check fit to its claim, controls work, owners, safeguards, X-4/X-5 untouched, test pending")
ck("Y5", all(k in t for k in ["fresh context", "D7", "00-access", "to the Principal", "no second verifier"]),
   "fresh context with the verified definition; no 00-access; rejections go to the Principal, no second verifier")
ck("Y6", "one model family" in t and "immutable" in t and "RULEBOOK-v1.6-VERIFICATION-3.md" in t,
   "model-family limit; earlier reports immutable; a separate report")
if "--report" in sys.argv:
    n = "RULEBOOK-v1.6-VERIFICATION-3"
    shaf = M / f"SHA256-{n}.txt"
    ok = (M / f"{n}.md").exists() and shaf.exists() and \
        shaf.read_text().split()[0] == hashlib.sha256((M / f"{n}.md").read_bytes()).hexdigest()
    ck("Y7", ok, "verification report saved verbatim; sha256 recorded and matching")
for cid, ok, label in R:
    print(("PASS" if ok else "FAIL"), cid, label)
f = [c for c, ok, _ in R if not ok]
print("\nall checks pass" if not f else f"\n{len(f)} failing: {', '.join(f)}")
sys.exit(1 if f else 0)
