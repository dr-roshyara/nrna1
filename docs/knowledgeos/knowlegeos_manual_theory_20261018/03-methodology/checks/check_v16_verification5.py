#!/usr/bin/env python3
"""Checks for the independent verification of the fifth correction round (decision 2026-12-03T08:04:21Z, item 1, with
GE clarification 1: the verifier is neither verifier 3 nor verifier 4, nor the editor). Written before the commission.
With --report, the saved report is checked too."""
import hashlib, pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
C = M / "RULEBOOK-v1.6-VERIFICATION-5-COMMISSION.md"
t = C.read_text(encoding="utf-8") if C.exists() else ""
R = []
def ck(cid, ok, label): R.append((cid, bool(ok), label))
ck("W1", t and "2026-12-03T08:04:21Z" in t and "did not author the corrections" in t and "one fresh" in t
   and "neither verifier 3 nor verifier 4" in t, "cites the decision; one fresh verifier, not the editor, not verifier 3 or 4")
copy = re.findall(r"^- `(/[^`]+)`", t, re.M)
ck("W2", len(copy) >= 12 and all(pathlib.Path(p.split("#")[0]).exists() for p in copy), "copy list: absolute paths, all exist")
need = ["RULEBOOK-v1.6-DRAFT.md", "RULEBOOK-v1.6-TRACEABILITY.tsv", "RULEBOOK-v1.5.md", "RULEBOOK-v1.6-CORRECTION-REPORT-5.md",
        "RULEBOOK-v1.6-CORRECTION-5-CLOSURE-MATRIX.md", "RULEBOOK-v1.6-VERIFICATION-4.md", "RULEBOOK-v1.6-DRAFT-OPEN-ISSUES.md",
        "RULEBOOK-v1.6-REVIEWER-INSTRUCTIONS-PROPOSED-AMENDMENTS.md", "REVIEWER-INSTRUCTIONS.md",
        "RULEBOOK-v1.6-S0651-TEST-BASELINE-DRAFT.md", "check_rulebook_v16_correction5.py", "check_rulebook_v16_correction4.py"]
ck("W3", all(any(p.endswith(n) for p in copy) for n in need) and any("PRINCIPAL-DECISION-RECORD-RULES-20261018.md#L2838" in p for p in copy),
   f"package complete (missing: {[n for n in need if not any(p.endswith(n) for p in copy)]})")
ck("W4", not any(re.search(r"CONSOLIDATION-S0651-S0684|00-access|06-theory", p) for p in copy),
   "no S0651–S0684 review report, book copy or 00-access file on the copy list")
ck("W5", all(k in t for k in [f"V4-{i}" for i in range(1, 9)] + ["RES-1", "RES-2", "RES-3", "item 2", "item 4", "[consistent]",
                                                                 "unverified", "work as written", "safeguards", "baseline", "X-4", "R15", "R16"]),
   "mandate: each finding and residue; items 2 and 4; check fit and strength; [consistent] claims; controls; safeguards; baseline; the check defects")
ck("W6", all(k in t for k in ["fresh context", "00-access", "to the Principal", "no further round", "closes nothing"]),
   "fresh context; no 00-access; open or rejected items to the Principal; no further round; the GE closes nothing")
ck("W7", "one model family" in t and "immutable" in t and "RULEBOOK-v1.6-VERIFICATION-5.md" in t and "V5-" in t,
   "model-family limit; earlier reports immutable; a separate report; new defects numbered V5-n")
if "--report" in sys.argv:
    n = "RULEBOOK-v1.6-VERIFICATION-5"
    shaf = M / f"SHA256-{n}.txt"
    ok = (M / f"{n}.md").exists() and shaf.exists() and shaf.read_text().split()[0] == hashlib.sha256((M / f"{n}.md").read_bytes()).hexdigest()
    ck("W8", ok, "verification report saved verbatim; sha256 recorded and matching")
for cid, ok, label in R: print(("PASS" if ok else "FAIL"), cid, label)
f = [c for c, ok, _ in R if not ok]
print("\nall checks pass" if not f else f"\n{len(f)} failing: {', '.join(f)}")
sys.exit(1 if f else 0)
