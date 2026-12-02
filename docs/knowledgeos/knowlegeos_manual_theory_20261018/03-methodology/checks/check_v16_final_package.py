#!/usr/bin/env python3
"""Checks for the final Principal approval package of the second correction round
(decision 2026-12-02T21:33:47Z, §13 deliverable 8). Written before the package."""
import hashlib
import pathlib
import re
import subprocess
import sys

M = pathlib.Path(__file__).resolve().parent.parent
P = M / "RULEBOOK-v1.6-FINAL-APPROVAL-PACKAGE.md"
t = P.read_text(encoding="utf-8") if P.exists() else ""
R = []


def ck(cid, ok, label):
    R.append((cid, bool(ok), label))


ck("Z1", t and "2026-12-02T21:33:47Z" in t and "does not approve" in t and "v1.5 remains authoritative" in t,
   "package cites the decision, approves nothing, keeps v1.5 authoritative")
deliv = ["RULEBOOK-v1.6-DRAFT.md", "RULEBOOK-v1.6-TRACEABILITY.tsv", "RULEBOOK-v1.6-DRAFT-OPEN-ISSUES.md",
         "check_rulebook_v16_correction2.py", "RULEBOOK-v1.6-FOLLOW-UP-CLOSURE-MATRIX.md",
         "RULEBOOK-v1.6-EXPERIMENT-STATUS-EVIDENCE.md", "RULEBOOK-v1.6-VERIFICATION-2.md"]
ck("Z2", all(d in t for d in deliv) and all((M / d).exists() or (M / "checks" / d).exists() for d in deliv),
   "deliverables 1-7 named, and each file exists")
ck("Z3", all(re.search(rf"\*\*{x}\*\*", t) for x in ("X-1", "X-2", "X-3")) and "confirm" in t,
   "X-1, X-2 and X-3 stated separately; confirmation requested")
sha = (M / "SHA256-RULEBOOK-v1.6-VERIFICATION-2.txt").read_text().split()[0]
ck("Z4", sha in t and sha == hashlib.sha256((M / "RULEBOOK-v1.6-VERIFICATION-2.md").read_bytes()).hexdigest(),
   "verification report cited by its sha256, which matches")
ck("Z5", all(f"NEW-{i}" in t for i in range(1, 15)), "every verifier finding NEW-1 to NEW-14 has a disposition")
dec = ["option (a)", "option (b)", "A6", "NEW-3", "NEW-6", "two verifiers", "fresh subagent context", "threshold",
       "limitation"]
ck("Z6", all(k in t for k in dec), "open decisions: coding, A6, NEW-3, NEW-6, GE interpretations, limitations")
ck("Z7", re.search(r"^> ", t, re.M) is not None, "copy-ready decision text as a blockquote")
ck("Z8", not re.search(r"v1\.6 is (now )?(approved|in force|active)", t, re.I), "no claim that v1.6 is approved or active")
cr2 = (M / "RULEBOOK-v1.6-CORRECTION-REPORT-2.md").read_text(encoding="utf-8")
cm = (M / "RULEBOOK-v1.6-FOLLOW-UP-CLOSURE-MATRIX.md").read_text(encoding="utf-8")
ck("Z9", "NEW-4" in cr2 and re.search(r"^\| L2 N20 \|.*NEW-4", cm, re.M),
   "the false closure claim is marked as an erratum in place (CR-2; closure matrix L2 N20)")
# Z10 pinned to the package period (94daf9c60 to e8d81af65): the third round (decision 2026-12-02T22:19:11Z) is authorised to change them.
d = subprocess.run(["git", "diff", "--quiet", "94daf9c60", "e8d81af65", "--", "RULEBOOK-v1.6-DRAFT.md", "RULEBOOK-v1.6-TRACEABILITY.tsv",
                    "RULEBOOK-v1.6-REVIEWER-INSTRUCTIONS-PROPOSED-AMENDMENTS.md", "RULEBOOK-v1.5.md",
                    "REVIEWER-INSTRUCTIONS.md"], cwd=M)  # verification 2 is held by its sha256 (W7); it was untracked at 94daf9c60
ck("Z10", d.returncode == 0, "draft, matrix, amendments, v1.5 and reviewer instructions unchanged since the verified version")
for cid, ok, label in R:
    print(("PASS" if ok else "FAIL"), cid, label)
f = [c for c, ok, _ in R if not ok]
print("\nall checks pass" if not f else f"\n{len(f)} failing: {', '.join(f)}")
sys.exit(1 if f else 0)
