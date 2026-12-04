#!/usr/bin/env python3
"""Check for the commission of the third verification of the v1.7 candidate (corrected sites only), written before it.
Authority: decision 2026-12-04T11:43:59Z; the second verifier's recommendation (RULEBOOK-v1.7-VERIFICATION-2.md, d5e2a9b94).
W1 authority 11:43:59Z; verification only; the verifier is neither reviewer L, nor T, nor the GE, nor the first or second verifier;
   names the corrected commit 9b48fc859 and correction report 3
W2 every copy-list path exists; none in 00-access/, corpus or 06-theory; the decision record by a line range
W3 the task: every item of correction report 3 judged (made / made in part / not made) with the phrase read; the departures; new
   defects at or caused by the corrected sites; the four checks run; the report's marker and counts
W4 restrictions as for the first verification; [V]/[I]/[U]
Usage: python3 -I 03-methodology/checks/check_v17_verification3_commission.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent; P = M / "RULEBOOK-v1.7-VERIFICATION-3-COMMISSION.md"
if not P.exists():
    print("W1 FAIL: commission not found"); sys.exit(1)
t = P.read_text(encoding="utf-8")
w1 = [s for s in ("2026-12-04T11:43:59Z", "Verification only", "not Reviewer L", "not Reviewer T", "not the Governance Engineer",
                  "not the first verifier", "not the second verifier", "9b48fc859", "RULEBOOK-v1.7-CORRECTION-REPORT-3.md") if s not in t]
paths = re.findall(r"^- `(/[^`#]+)(#L\d+-L\d+)?`", t, re.M)
w2 = [p for p, _ in paths if not pathlib.Path(p).exists()]
w2 += [p for p, _ in paths if re.search(r"/00-access/|corpus|/06-theory/", p)]
w2 += [] if any(p.endswith("PRINCIPAL-DECISION-RECORD-RULES-20261018.md") and r for p, r in paths) else ["decision record without a line range"]
w2 += [] if len(paths) >= 10 else [f"only {len(paths)} paths"]
w3 = [s for s in ("every item of correction report 3", "made in part", "not made", "phrase", "Departures", "new defect",
                  "check_rulebook_v17_correction3.py", "RULEBOOK-v1.7-CANDIDATES.md", "RULEBOOK v1.7 VERIFICATION 3 REPORT", "Items judged:", "New defects:") if s not in t]
w4 = [s for s in ("must not edit", "commit nothing", "no git history", "[V]", "[I]", "[U]", "recommend only") if s not in t]
R = [("W1", w1, "authority and independence"), ("W2", w2, "copy list"), ("W3", w3, "task and report"), ("W4", w4, "restrictions")]
for c, d, l in R: print(("PASS " if not d else "FAIL ") + c + " " + l + ("" if not d else f" ({d})"))
f = [c for c, d, _ in R if d]; print("\nall checks pass" if not f else f"\n{len(f)} failing: {', '.join(f)}"); sys.exit(1 if f else 0)
