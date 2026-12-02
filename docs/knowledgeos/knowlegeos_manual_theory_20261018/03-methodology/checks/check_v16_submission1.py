#!/usr/bin/env python3
"""Checks for the first submission of the third correction round (decision 2026-12-02T22:19:11Z, addendum §1).
Written before the package."""
import hashlib
import pathlib
import re
import subprocess
import sys

M = pathlib.Path(__file__).resolve().parent.parent
P = M / "RULEBOOK-v1.6-THIRD-ROUND-SUBMISSION-1.md"
t = P.read_text(encoding="utf-8") if P.exists() else ""
R = []


def ck(cid, ok, label):
    R.append((cid, bool(ok), label))


ck("U1", t and "2026-12-02T22:19:11Z" in t and "first submission" in t.lower() and "does not approve" in t
   and "v1.5 remains authoritative" in t, "package cites the decision, is the first submission, approves nothing")
ck("U2", re.search(r"coding test.{0,80}pending", t, re.I | re.S), "the §10 coding test is stated as pending")
sha = (M / "SHA256-RULEBOOK-v1.6-VERIFICATION-3.txt").read_text().split()[0]
ck("U3", sha in t and sha == hashlib.sha256((M / "RULEBOOK-v1.6-VERIFICATION-3.md").read_bytes()).hexdigest(),
   "verification 3 cited by its sha256, which matches")
ck("U4", all(f"V3-{i}" in t for i in range(1, 10)) and all(f"NEW-{i}" in t for i in range(3, 14)) and "A6 basis" in t,
   "every round-3 finding and every new defect V3-1 to V3-9 reported")
ck("U5", "to the Principal" in t and "no second verifier" in t and "closes nothing" in t,
   "open items go to the Principal; no second verifier; the GE closes nothing (addendum §2)")
ck("U6", "before the S0651 consolidation's findings exist" in t, "the timing constraint on any further §10 correction is stated")
ck("U7", re.search(r"^> ", t, re.M) is not None, "copy-ready decision text as a blockquote")
ck("U8", not re.search(r"v1\.6 is (now )?(approved|in force|active)", t, re.I), "no claim that v1.6 is approved or active")
# U9 pinned to the submission period (e1de37007 to 6e5dc6289): the fourth round (decision 2026-12-02T23:07:18Z) is authorised to change them.
d = subprocess.run(["git", "diff", "--quiet", "e1de37007", "6e5dc6289", "--", "RULEBOOK-v1.6-DRAFT.md", "RULEBOOK-v1.6-TRACEABILITY.tsv",
                    "RULEBOOK-v1.6-REVIEWER-INSTRUCTIONS-PROPOSED-AMENDMENTS.md", "RULEBOOK-v1.6-DRAFT-OPEN-ISSUES.md",
                    "RULEBOOK-v1.6-CORRECTION-3-CLOSURE-MATRIX.md"], cwd=M)
ck("U9", d.returncode == 0, "nothing the verifier verified was changed afterwards by the GE")
ck("U10", t.count("[V]") >= 5, "the GE's own checks of the verifier's decisive claims are labelled")
for cid, ok, label in R:
    print(("PASS" if ok else "FAIL"), cid, label)
f = [c for c, ok, _ in R if not ok]
print("\nall checks pass" if not f else f"\n{len(f)} failing: {', '.join(f)}")
sys.exit(1 if f else 0)
