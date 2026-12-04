#!/usr/bin/env python3
"""Check for the commission of the independent verification of the corrected v1.7 candidate (decision 2026-12-04T11:43:59Z), written
before it.
V1 authority 11:43:59Z; verification only; the verifier is neither reviewer L nor T nor the GE; it names the corrected candidate's commit
V2 every copy-list path exists; none in 00-access/, corpus or 06-theory; the decision record by a line range from the 07:15:22Z addendum
   to the end of the file
V3 the task: each of the 46 matrix rows judged (made / made in part / not made / correctly left to the Principal), the decisions of
   11:43:59Z checked as decided, new defects introduced by the corrections, v1.6 otherwise kept; report counts stated
V4 restrictions as for the reviews; no access to the reviewers' sessions; [V]/[I]/[U]
Usage: python3 -I 03-methodology/checks/check_v17_verification_commission.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent; P = M / "RULEBOOK-v1.7-VERIFICATION-COMMISSION.md"
if not P.exists():
    print("V1 FAIL: commission not found"); sys.exit(1)
t = P.read_text(encoding="utf-8")
v1 = [s for s in ("2026-12-04T11:43:59Z", "Verification only", "not Reviewer L", "not Reviewer T", "not the Governance Engineer", "5fe98c4c5") if s not in t]
paths = re.findall(r"^- `(/[^`#]+)(#L(\d+)-L(\d+))?`", t, re.M); v2 = []
for p, _, a, b in paths:
    if not pathlib.Path(p).exists(): v2.append(f"missing {p}")
    if re.search(r"/00-access/|/corpus|/06-theory/", p): v2.append(f"forbidden {p}")
lines = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8").splitlines()
s0 = next(i for i, l in enumerate(lines, 1) if l.startswith("## Addendum 2026-12-04T07:15:22Z"))
dec = [(int(a), int(b)) for p, _, a, b in paths if p.endswith("PRINCIPAL-DECISION-RECORD-RULES-20261018.md") and a]
if not dec or dec[0] != (s0, len(lines)): v2.append(f"decision record range {dec}, expected L{s0}-L{len(lines)}")
v3 = [s for s in ("46", "made in part", "not made", "left to the Principal", "new defect", "Rows judged:") if s not in t]
v4 = [s for s in ("must not edit", "commit nothing", "no git history", "no glob", "[V]", "[I]", "[U]") if s not in t]
R = [("V1", v1, "authority and independence"), ("V2", v2, f"copy list ({len(paths)})"), ("V3", v3, "task"), ("V4", v4, "restrictions")]
for c, dd, l in R: print(("PASS " if not dd else "FAIL ") + c + " " + l + ("" if not dd else f" ({dd})"))
f = [c for c, dd, _ in R if dd]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
