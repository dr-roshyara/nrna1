#!/usr/bin/env python3
"""Checks for the follow-up verification of the second correction round (decision 2026-12-02T21:33:47Z, §12).
Written before the commission. With --report, the saved report is checked too."""
import hashlib
import pathlib
import re
import sys

M = pathlib.Path(__file__).resolve().parent.parent
C = M / "RULEBOOK-v1.6-VERIFICATION-2-COMMISSION.md"
t = C.read_text(encoding="utf-8") if C.exists() else ""
R = []


def ck(cid, ok, label):
    R.append((cid, bool(ok), label))


ck("W1", t and "2026-12-02T21:33:47Z" in t and "did not author the corrections" in t,
   "commission cites the decision; one reviewer who did not author the corrections")
copy = re.findall(r"^- `(/[^`]+)`", t, re.M)
ck("W2", len(copy) >= 12 and all(pathlib.Path(p.split("#")[0]).exists() for p in copy),
   "copy list: absolute paths, all exist")
need = ["RULEBOOK-v1.6-DRAFT.md", "RULEBOOK-v1.6-TRACEABILITY.tsv", "RULEBOOK-v1.5.md", "RULEBOOK-v1.6-CORRECTION-REPORT-2.md",
        "RULEBOOK-v1.6-CORRECTION-REPORT.md", "RULEBOOK-v1.6-FOLLOW-UP-CLOSURE-MATRIX.md", "RULEBOOK-v1.6-FOLLOW-UP-REVIEW-LANE.md",
        "RULEBOOK-v1.6-FOLLOW-UP-REVIEW-THEORY.md", "RULEBOOK-v1.6-DRAFT-OPEN-ISSUES.md",
        "RULEBOOK-v1.6-REVIEWER-INSTRUCTIONS-PROPOSED-AMENDMENTS.md", "RULEBOOK-v1.6-EXPERIMENT-STATUS-EVIDENCE.md",
        "RULEBOOK-v1.6-CODING-VALIDATION.md", "REVIEWER-INSTRUCTIONS.md"]
ck("W3", all(any(p.endswith(n) for p in copy) for n in need) and any("PRINCIPAL-DECISION-RECORD-RULES-20261018.md#L" in p for p in copy),
   f"package complete (missing: {[n for n in need if not any(p.endswith(n) for p in copy)]})")
items = ["correction decisions", "major findings", "five errata", "work as written", "consistent", "safeguards"]
ck("W4", all(k in t for k in items), "mandate: the six items of decision §12")
ck("W5", all(k in t for k in ["fresh context", "D7", "probe", "00-access"]),
   "fresh context with the verified definition; no 00-access file needed or opened")
ck("W6", "one model family" in t and "immutable" in t and "RULEBOOK-v1.6-VERIFICATION-2.md" in t,
   "model-family limit; earlier reports immutable; a separate report")
if "--report" in sys.argv:
    n = "RULEBOOK-v1.6-VERIFICATION-2"
    shaf = M / f"SHA256-{n}.txt"
    ok = (M / f"{n}.md").exists() and shaf.exists() and \
        shaf.read_text().split()[0] == hashlib.sha256((M / f"{n}.md").read_bytes()).hexdigest()
    ck("W7", ok, "verification report saved verbatim; sha256 recorded and matching")
for cid, ok, label in R:
    print(("PASS" if ok else "FAIL"), cid, label)
f = [c for c, ok, _ in R if not ok]
print("\nall checks pass" if not f else f"\n{len(f)} failing: {', '.join(f)}")
sys.exit(1 if f else 0)
