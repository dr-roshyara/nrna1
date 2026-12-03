#!/usr/bin/env python3
"""Checks for the third correction round of Rulebook v1.6 (decision 2026-12-02T22:19:11Z with its addendum).

Written before the corrections. Each check tests one closure claim exactly (decision §4: "Every closure claim must
identify the check that tests that exact claim. A weaker check does not establish closure."). The lesson of NEW-4:
round 2's M27 tested that overlap cells were not empty, while the claim was that every changed row names an owner;
N3 tests the owner of every overlap item.
"""
import csv
import hashlib
import pathlib
import re
import subprocess
import sys

M = pathlib.Path(__file__).resolve().parent.parent
DC2, DC3 = "2026-12-02T21:33:47Z", "2026-12-02T22:19:11Z"


def rd(n):
    p = M / n
    return p.read_text(encoding="utf-8") if p.exists() else ""


D = rd("RULEBOOK-v1.6-DRAFT.md")
DL = D.split("\n")
DR = rd("PRINCIPAL-DECISION-RECORD-RULES-20261018.md")
AM = rd("RULEBOOK-v1.6-REVIEWER-INSTRUCTIONS-PROPOSED-AMENDMENTS.md")
CR = rd("RULEBOOK-v1.6-CORRECTION-REPORT.md")
CR3 = rd("RULEBOOK-v1.6-CORRECTION-REPORT-3.md")
EV = rd("RULEBOOK-v1.6-EXPERIMENT-STATUS-EVIDENCE.md")
OI = rd("RULEBOOK-v1.6-DRAFT-OPEN-ISSUES.md")
CM3 = rd("RULEBOOK-v1.6-CORRECTION-3-CLOSURE-MATRIX.md")
ROWS = list(csv.DictReader(open(M / "RULEBOOK-v1.6-TRACEABILITY.tsv", encoding="utf-8"), delimiter="\t"))
R = []


def ck(cid, ok, label):
    R.append((cid, bool(ok), label))


def line(prefix, lines=None):
    return next((x for x in (lines or DL) if x.lstrip().startswith(prefix)), "")


# N5, N6 and N14 superseded in part by the fourth round (decision 2026-12-02T23:07:18Z: V3-7 revised the route of a
# "not supported" reason, V3-1 replaced the parallel wording with the process order, V3-2 removed the unpaired locus).
# They test the third-round text, which is frozen byte-identical in the S0651 test baseline (sha256 in check P2 of
# check_rulebook_v16_correction4.py); P4, P5 and P7 test the fourth-round text.
BL = rd("RULEBOOK-v1.6-S0651-TEST-BASELINE-DRAFT.md").split("\n")


def split_items(s):
    out, depth, cur = [], 0, ""
    for ch in s:
        depth += (ch == "(") - (ch == ")")
        if ch == ";" and depth == 0:
            out.append(cur.strip())
            cur = ""
        else:
            cur += ch
    return [x for x in out + [cur.strip()] if x]


coded = line("- **coded measurements**")
verif = line("- **settlement verification**")
ctrl2 = line("2. **Independent fidelity verification**")
detect = line("- **detected by**")
locat = line("- **location**")
rmc = line("- **reconstruction-miss class**")
conseq = line("- **consequence**")
klass = line("- **class**")
resp = line("- **responsibility**")
x2 = "\n".join(x for x in DL if x.lstrip().startswith("- *(v1.6: RQ-01)*") and "X-2" in x)
exp = line("**Experiments.**")
x3 = line("- **X-3, reconstruction-miss")
checklist = [x for x in DL if x.lstrip().startswith("- **perspective claims**")]
role = line("**The Professor's research role**")
s14 = D[D.find("## 14."):]

ck("N1", f"## Addendum {DC3}" in DR and all(k in DR for k in (
    "Third narrow correction round authorised", "Two mandatory stopping points",
    "This addendum does not constitute approval of Rulebook v1.6.", "GE clarifications, before implementing")),
   "decision and addendum recorded verbatim under their UTC time, with the GE's clarifications")
ck("N2", "unresolved" in coded and "counted apart" in coded and "under each coder's code" in coded
   and "initial agreement, reconciliation and unresolved differences separately" in coded
   and "and the figure uses the reconciled code;" not in coded,
   "NEW-3: codes still disputed after reconciliation are reported as unresolved, counted apart, under each code")
bad = [(r["id"], i) for r in ROWS if r["kind"] != "carried" for i in split_items(r["overlaps"]) if "owner" not in i.lower()]
ck("N3", not bad and all(r["overlaps"].strip() for r in ROWS if r["kind"] != "carried"),
   f"NEW-4: every overlap item of every changed row names its owner ({len(bad)} without: {bad[:4]})")
byid = {r["id"]: r for r in ROWS}
ck("N4", byid.get("X-1", {}).get("kind") != "carried" and DC2 in byid.get("X-1", {}).get("provenance", "")
   and all(DC2 in byid[h]["provenance"] and DC3 in byid[h]["provenance"] for h in ("H-02", "H-04")),
   "NEW-5: the X-1 note and this round's header changes are traced to their decisions")
b_ctrl2 = line("2. **Independent fidelity verification**", BL)
ck("N5", "*not supported*" in b_ctrl2 and "verified as an edit" in b_ctrl2 and "put to the Principal" in b_ctrl2
   and "does not decide the finding" in b_ctrl2,
   "NEW-6: a 'not supported' non-edit disposition has a route (revised and verified as an edit, or the Principal)")
b_detect = line("- **detected by**", BL)
ck("N6", "by its commit" not in b_detect and "by duty" in b_detect and "parallel" in b_detect
   and "records in each finding the duty" in AM,
   "NEW-7: first detector by duty, parallel reports joint; raising reviewers record the duty (A7)")
need14 = ["RULEBOOK-v1.6-EXPERIMENT-STATUS-EVIDENCE.md", "RULEBOOK-v1.6-REVIEWER-INSTRUCTIONS-PROPOSED-AMENDMENTS.md",
          "RULEBOOK-v1.6-CORRECTION-REPORT-2.md", "RULEBOOK-v1.6-CORRECTION-REPORT-3.md",
          "RULEBOOK-v1.6-FOLLOW-UP-CLOSURE-MATRIX.md", "RULEBOOK-v1.6-VERIFICATION-2.md",
          "RULEBOOK-v1.6-CODING-VALIDATION.md", "RULEBOOK-v1.6-FINAL-APPROVAL-PACKAGE.md"]
# N7 superseded in part by the fifth round (decision 2026-12-03T08:04:21Z, V4-5): the live header names the correction
# reports together ("correction reports 2 to 5"); the header half of N7 reads the frozen baseline, which holds the
# third-round header it tested. check_rulebook_v16_correction5.py R7 tests the live header.
status = line("| Status |", BL)
ck("N7", all(n in s14 for n in need14) and "CORRECTION-REPORT-2.md" in status and "CORRECTION-REPORT-3.md" in status,
   f"NEW-8: §14 classifies the second- and third-round records; the header names them (missing: {[n for n in need14 if n not in s14]})")
ck("N8", "(v1.6; 2026" not in D, "NEW-9: no undefined mark form '(v1.6; <time>)' remains")
x2rows = [byid[i]["change"] for i in ("X-2", "N6-03") if i in byid]
ck("N9", x2rows and not any("failed" in c for c in x2rows)
   and re.search(r"^\| L-1 \|.*NEW-10", CR, re.M) and re.search(r"^\| T-1 \|.*NEW-10", CR, re.M),
   "NEW-10: no 'failed' overstatement in the X-2 rows; correction report L-1 and T-1 carry the erratum in place")
ck("N10", len(checklist) == 1 and ("verified" in checklist[0] and "proved" in checklist[0])
   and "perspective claims" in role and "§6.4" in role and "perspective" in AM.split("## A7")[-1],
   "NEW-11: the §6.4 checklist carries the perspective-claim item; §14 and A7 point to it")
ck("N11", "source section" not in ctrl2 and "read whole" in ctrl2 and "counter-evidence" in ctrl2,
   "NEW-12: the verifier reads the whole source passage and records its search for counter-evidence")
ck("N12", "integration review" in verif and "change records" in verif and "provisional" in coded,
   "NEW-13: the fifth count has an owner and a method; per-window class figures are provisional")
basis = next((x for x in AM.split("\n") if x.startswith("*Basis")), "")
ck("N13", "not been tested" in basis and "without A6" in basis and "S0651" in basis,
   "A6 basis line: untested stated; its first test named")
b_rmc = line("- **reconstruction-miss class**", BL)
ck("N14", ".1" in locat and "content misstated" in b_rmc and "stated wrongly" in b_rmc
   and "in the claims, missing from the reconstruction" in b_rmc and "false statement" in conseq
   and "hedge" in klass and "wrong label" in klass and "the tail" in klass and "restatements" in resp,
   "decision §2: the gaps both coders found are corrected by definition")
ck("N15", "ended as an experiment" in x2 and "not X-2 evidence" in x2 and "X-2 continues in form" not in D
   and f"decided {DC3}" in exp and "ended" in x3 and f"decided {DC3}" in x3,
   "decision §1: X-1, X-2 and X-3 statuses stated as decided")
ck("N16", f"Decided {DC3}" in EV, "experiment status record carries the decided statuses")
ck("N17", all(k in OI for k in ("NEW-1", "NEW-2", "NEW-14", "coding test")) and "pending" in OI,
   "open issues: NEW-1, NEW-2, NEW-14 due at the approval lines; the coding test pending")
ids_here = {c for c, _, _ in R} | {"N18", "N19", "N20", "N21"}
cm_rows = re.findall(r"^\| (NEW-\d+|A6 basis) \|.*\| (N\d+(?:, N\d+)*) \|", CM3, re.M)
ck("N18", {r[0] for r in cm_rows} >= {f"NEW-{i}" for i in range(3, 14)} | {"A6 basis"}
   and all(c in ids_here for _, cs in cm_rows for c in cs.split(", ")),
   "closure matrix: NEW-3 to NEW-13 and the A6 basis line, each naming the check that tests it")
shaok = all((M / f).exists() and hashlib.sha256((M / f).read_bytes()).hexdigest() == (M / f"SHA256-{f[:-3]}.txt").read_text().split()[0]
            for f in ("RULEBOOK-v1.6-VERIFICATION-2.md", "RULEBOOK-v1.6-FOLLOW-UP-REVIEW-LANE.md",
                      "RULEBOOK-v1.6-FOLLOW-UP-REVIEW-THEORY.md"))
# Pinned at synchronisation (decision 2026-12-03T11:33:15Z): REVIEWER-INSTRUCTIONS.md is now synchronised, so its
# "unchanged" is checked as the state at 202d2323e, the last commit before synchronisation; v1.5 stays a live check.
unchanged = subprocess.run(["git", "diff", "--quiet", "94daf9c60", "--", "RULEBOOK-v1.5.md"],
                           cwd=M).returncode == 0
unchanged = unchanged and subprocess.run(["git", "diff", "--quiet", "94daf9c60", "202d2323e", "--", "REVIEWER-INSTRUCTIONS.md"], cwd=M).returncode == 0
ck("N19", shaok and unchanged, "preserved: v1.5, reviewer instructions, the follow-up reviews and verification 2")
old = subprocess.run(["git", "show", "94daf9c60:./RULEBOOK-v1.6-DRAFT.md"], cwd=M, capture_output=True, text=True).stdout
ox = [x for x in old.split("\n") if x.startswith(("- **X-4", "- **X-5"))]
nx = [x for x in DL if x.startswith(("- **X-4", "- **X-5"))]
ck("N20", len(ox) == 2 and ox == nx, "NEW-1, NEW-2, NEW-14 not corrected now: X-4 and X-5 unchanged (decision §4)")
ck("N21", DC3 in CR3 and "pending" in CR3 and "not approval" in CR3,
   "correction report 3: cites the decision, states the coding test pending, approves nothing")
for cid, ok, label in R:
    print(("PASS" if ok else "FAIL"), cid, label)
f = [c for c, ok, _ in R if not ok]
print("\nall checks pass" if not f else f"\n{len(f)} failing: {', '.join(f)}")
sys.exit(1 if f else 0)
