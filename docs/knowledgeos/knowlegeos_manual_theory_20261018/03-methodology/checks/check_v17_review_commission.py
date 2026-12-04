#!/usr/bin/env python3
"""Check for the GE's v1.7 review commission (decision 2026-12-04T11:30:19Z), written before it.
R1 authority cites 11:30:19Z; review only; reviewers L and T, separate and blind to each other; v1.6 in force
R2 every copy-list path exists; none is in 00-access/, the corpus or the book (06-theory); the decision record is given by a line range
   that starts at the 07:15:22Z addendum and ends at or after the 11:30:19Z addendum
R3 the mandate has at least 11 numbered items and names C-01, C-02, C-03, X-6, X-7, A6, [P5] and the departure
R4 restrictions: no edit, no commit, no contact, no git history, no glob over corpus or book; report form with severity scale and
   [V]/[I]/[U]
Usage: python3 -I 03-methodology/checks/check_v17_review_commission.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent; P = M / "RULEBOOK-v1.7-REVIEW-COMMISSION.md"
if not P.exists():
    print("R1 FAIL: commission not found"); sys.exit(1)
t = P.read_text(encoding="utf-8")
r1 = [s for s in ("2026-12-04T11:30:19Z", "Review only", "Reviewer L", "Reviewer T", "blind", "RULEBOOK-v1.6.md") if s not in t]
paths = re.findall(r"^- `(/[^`#]+)(#L(\d+)-L(\d+))?`", t, re.M); r2 = []
for p, _, a, b in paths:
    if not pathlib.Path(p).exists(): r2.append(f"missing {p}")
    if re.search(r"/00-access/|/corpus|/06-theory/", p): r2.append(f"forbidden {p}")
dec = [(int(a), int(b)) for p, _, a, b in paths if p.endswith("PRINCIPAL-DECISION-RECORD-RULES-20261018.md") and a]
lines = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8").splitlines()
s0 = next(i for i, l in enumerate(lines, 1) if l.startswith("## Addendum 2026-12-04T07:15:22Z"))
s1 = next(i for i, l in enumerate(lines, 1) if l.startswith("## Addendum 2026-12-04T11:30:19Z"))
if not dec or dec[0][0] != s0 or dec[0][1] < s1: r2.append(f"decision record range {dec} should be L{s0}-L{len(lines)}")
if len(paths) < 10: r2.append(f"only {len(paths)} paths")
mand = (re.search(r"^## Mandate.*?(?=^## )", t, re.M | re.S) or [""])[0]
r3 = [] if len(re.findall(r"^\d+\. ", mand, re.M)) >= 11 else ["fewer than 11 mandate items"]
r3 += [s for s in ("C-01", "C-02", "C-03", "X-6", "X-7", "A6", "[P5]", "departure") if s not in mand]
r4 = [s for s in ("must not edit", "commit nothing", "must not communicate", "no git history", "no glob", "critical", "major", "minor",
                  "recommendation", "[V]", "[I]", "[U]") if s not in t]
R = [("R1", r1, "authority and reviewers"), ("R2", r2, f"copy list ({len(paths)} paths)"), ("R3", r3, "mandate"), ("R4", r4, "restrictions and report")]
for c, dd, l in R: print(("PASS " if not dd else "FAIL ") + c + " " + l + ("" if not dd else f" ({dd})"))
f = [c for c, dd, _ in R if dd]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
