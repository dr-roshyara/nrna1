#!/usr/bin/env python3
"""Checks for the second v1.6 correction round (decision addendum 2026-12-02T21:33:47Z).

Check defects corrected before GREEN (pattern, not content): M9 matched the old
measure name only; M11 read the codes block, not the coded-measurements bullet
where the coder rules sit; M23 matched the old mark form of the X-2 note (twice: the canonical mark
was then restored for V7, with a separate "(corrected …)" mark).

Written before the corrections. Content probes per decision section; they test
presence and absence of the decided provisions, not whether the method works
(the follow-up verifier judges that).
"""
import csv
import hashlib
import pathlib
import re
import subprocess
import sys

M = pathlib.Path(__file__).resolve().parent.parent
ROOT = M
while not (ROOT / ".git").exists():
    ROOT = ROOT.parent
DC2 = "2026-12-02T21:33:47Z"
R = []


def ck(cid, ok, label):
    R.append((cid, bool(ok), label))


def rd(name):
    p = M / name
    return p.read_text(encoding="utf-8") if p.exists() else ""


D = rd("RULEBOOK-v1.6-DRAFT.md")
DL = D.split("\n")


def line_with(start):
    for ln in DL:
        if ln.lstrip().startswith(start):
            return ln
    return ""


def block(start_pat, end_pat):
    m = re.search(start_pat + r".*?(?=" + end_pat + r")", D, re.S)
    return m.group(0) if m else ""


S65 = block(r"   - \*\*Settlement edits: two separate controls", r"\n   - \*\*verdict status|\n- \*\*|\n## ")
S10 = block(r"  - \*\*settlement (?:-edit fidelity|verification)", r"\n- \*\*A closing checklist")
CODES = block(r"  - \*\*Codes for findings", r"\n- \*\*A closing checklist")
X4 = line_with("- **X-4, source-led")
X5 = line_with("- **X-5, integration")
S13 = block(r"\*\*\[P5\] exception for the v1.6 transition", r"\n## ")
S14 = block(r"\*\*The Professor's research role", r"\n## |\Z")
CLASS = line_with("- **class** (")
LOC = line_with("- **location** (")
CONS = line_with("- **consequence** (")
RMC = line_with("- **reconstruction-miss class**")
DET = line_with("- **detected by**")
SEV = line_with("- **severity**")

# decision record
rec = rd("PRINCIPAL-DECISION-RECORD-RULES-20261018.md")
ck("M1", f"## Addendum {DC2}" in rec and "Principal decision: second correction round authorised" in rec,
   "decision 21:33:47Z recorded verbatim")

# header
hdr = line_with("| Status marks |") + line_with("| Status |")
ck("M2", DC2 in line_with("| Status |") and re.search(r"\[experiment\]\*\* marks .{0,160}authorises nothing", hdr)
   and "own approval line" in line_with("| Status marks |"),
   "header: second decision cited; [experiment] is status only and authorises nothing")

# Theme B: settlement edit
ck("M3", all(k in S65 for k in ["agreed in part", "index row", "map line", "summar", "label"])
   and re.search(r"register status", S65) and re.search(r"text changed with it is a settlement edit", S65)
   and "fidelity judgement" in S65,
   "§6.5: settlement edit covers verdict words, restatements and labels; only a register-status change is a regrade, and text changed with it is an edit")

# Theme A
ck("M4", "not a reviewer of the same scope" in S65 and "Governance Engineer commissions" in S65
   and "confirms its access" in S65 and "step-2 reviewer is neither" not in S65,
   "§6.5: one independence principle for every type; GE commissions and confirms access")
# M5, M21, M23 superseded in part by the decision 2026-12-02T22:19:11Z (third round): "source section" was NEW-12's defect
# (now "read whole"); the experiment statuses are decided (§1); X-2 has ended as an experiment. The parts kept are unchanged.
ck("M5", all(k in S65 for k in ["complete inventory", "read whole", "home claim whole", "rejected", "R3", "surfaced", "never proof"]),
   "§6.5: verifier inputs: inventory, source and home in context, rejected findings, R3 and surfaced sites; citations never proof")
ck("M6", all(k in S65 for k in ["second verifier", "withdrawn", "put to the Principal", "no third verifier"]),
   "§6.5: a corrected edit is re-verified once; then withdrawn or to the Principal")
ck("M7", "verbatim" in S65 and "sha256" in S65, "§6.5: the verifier's report saved verbatim with sha256")
ck("M8", "non-edit disposition" in S65 and "supported" in S65 and "not supported" in S65,
   "§6.5: non-edit dispositions, rejections included, go to the verifier")
ck("M9", all(k in S10 for k in ["requiring verification", "verified", "found by the verifier", "corrections made", "after the settlement", "lower bound"]),
   "§10: the verification measure per type, with its denominator and the lower-bound limit")
ck("M10", "split by duty" not in D and "verifier's time" in D,
   "§10: no per-duty integration split (RQ-11 deferred); verifier time recorded")

# Theme C
ck("M11", all(k in S10 for k in ["first coder", "second coder", "recorded codes removed", "computed before", "reconcil"]),
   "§10: coder owners, blind second coder on stripped texts, agreement before reconciliation")
ck("M12", "does not cite it, or cites it but drops" in CLASS and "neither cites it nor carries" not in CLASS and "label" in CLASS,
   "§10 class: missed home aligned with §2 step 3; labels homed")
ck("M13", "evidence only" in LOC and "touched" not in LOC, "§10 location keyed to the defective text")
ck("M14", "agreed in part" in CONS and "fidelity only" in CONS, "§10 consequence: verdict-word rule covers agreed → agreed in part")
ck("M15", DET and all(k in DET for k in ["settlement verifier", "integration review", "planted-gap", "spot-check", "Professor's own check", "first detector", "every detector"]),
   "§10 detected by: a code with a full value list, several values, a first detector")
ck("M16", "of one model family" in RMC and "restart" in RMC, "§10: the X-3 limit's model-family qualifier restored; X-3 count restart stated")
ck("M17", "A6" in SEV and "synchronisation" in SEV and "second coder" in SEV and "is kept there" not in SEV,
   "§10 severity: pointer to proposed text, in force from synchronisation; second coder where figures use it")

# Theme E: A6
a6 = rd("RULEBOOK-v1.6-REVIEWER-INSTRUCTIONS-PROPOSED-AMENDMENTS.md")
a6b = a6.split("## A6", 1)[1].split("## A7", 1)[0] if "## A6" in a6 else ""
ck("M18", a6b and "dependants named" not in a6b and "lower one applies" not in a6b and "Critical against high" not in a6b
   and "F1–F4" in a6b and "unchanged" in a6b and DC2 in a6,
   "A6: high/normal only; critical and F1–F4 unchanged; no default to the lower severity")

# Theme D
ck("M19", X4 and all(k in X4 for k in ["cannot show", "neutral form", "version compared", "exactly one category", "confirming reviewer", "once the frame exists"])
   and "integration review confirms" not in X4,
   "§13 X-4: no causal claim; neutral form; version fixed; partition; separate confirmation; sample drawn once the frame exists")
ck("M20", X5 and all(k in X5 for k in ["cannot show", "refinement", "restatement", "no counterpart", "disjoint", "confirming reviewer"])
   and "missed-home findings;" not in X5,
   "§13 X-5: disjoint groups by final verdict, claims without a home sampled, missed-home group not a yield group")

# Theme F
ck("M21", "decided 2026-12-02T22:19:11Z" in S13 and "first v1.6 consolidation" in S13 and "X-1" in S13,
   "§13: one status rule for X-1–X-3 in the approval decision; new baseline named; X-1 comparison rule")
x1 = block(r"- \*\*X-1, a fresh Professor session", r"\n- \*\*X-2")
ck("M22", DC2 in x1 and "Q9" in x1, "§13 X-1: v1.6 note on its run and status")
x2 = block(r"  - \*\(v1.6: RQ-01\)\*(?: \*\([^)]*\)\*)? \*\*X-2", r"\n- \*\*X-3")
ck("M23", x2 and "ended as an experiment" in x2 and "both failed" not in D, "§13 X-2: runs in form under v1.5 until activation; no overstated 'failed'")

# implementation evidence, role, Part A
ck("M24", re.search(r"labelled \*\*Int\*\*.{0,40}feasibility", line_with("- **Implementation knowledge**")),
   "§4 (c): linked evidence labelled Int, feasibility")
ck("M25", S14 and "non-edit disposition" in S14 and "is a finding" in S14 and "Ded" in S14,
   "§14: non-edit dispositions reviewed; perspective claims detected as findings; reconciled with Ded")
pa = line_with("- **Qualifier check, Part A**")
ck("M26", "second copy" in pa and "no tool result is authoritative" in pa and "pointer list" not in pa,
   "§2 step 8 Part A: plant lesson carried; no tool result authoritative; no fixed 'pointer list'")

# Theme I: matrix, V14, correction report
rows = list(csv.DictReader(open(M / "RULEBOOK-v1.6-TRACEABILITY.tsv", encoding="utf-8"), delimiter="\t"))
empty = [r["id"] for r in rows if r["kind"] in ("modified", "extended", "binding", "experiment") and not r["overlaps"].strip()]
n603 = next((r for r in rows if r["id"] == "N6-03"), {})
ck("M27", not empty and "both failed" not in n603.get("change", "") and any(DC2 in r["provenance"] for r in rows),
   f"matrix: overlaps filled for every changed row (empty: {empty[:5]}); N6-03 wording; second decision traced")
v14 = rd("checks/check_rulebook_v16_draft.py")
ck("M28", not re.search(r"V14[^\n]*human", v14), "check V14's label corrected")
cr = rd("RULEBOOK-v1.6-CORRECTION-REPORT.md")
ck("M29", "Erratum" in cr and "RQ-11" in cr and "(the Principal's choice)" not in cr,
   "correction report: errata applied (label left to the Principal; RQ-11 reason)")

# deliverables
cm = rd("RULEBOOK-v1.6-FOLLOW-UP-CLOSURE-MATRIX.md")
ids = [f"T2 N{i}" for i in range(1, 18)] + [f"L2 N{i}" for i in range(1, 27)]
miss = [i for i in ids if not re.search(re.escape(i) + r"(?!\d)", cm)]
ck("M30", cm and not miss and "Reviewer position" in cm and "GE response" in cm,
   f"follow-up closure matrix: all 43 findings with reviewer position and GE response (missing {miss[:5]})")
xr = rd("RULEBOOK-v1.6-EXPERIMENT-STATUS-EVIDENCE.md")
ck("M31", xr and all(k in xr for k in ["X-1", "X-2", "X-3", "2026-12-01T22:57:21Z", "Q8", "Q9", "INTEGRATION-REPORT"]),
   "experiment status evidence record with the run records")
oi = rd("RULEBOOK-v1.6-DRAFT-OPEN-ISSUES.md")
ck("M32", DC2 in oi and "unmeasured" in oi and "one model family" in oi, "open issues updated for the second round")

# preservation
def unchanged(paths, ref):
    r = subprocess.run(["git", "diff", "--quiet", ref, "--"] + [str(M / p) for p in paths], cwd=ROOT)
    return r.returncode == 0
keep = ["RULEBOOK-v1.5.md", "REVIEWER-INSTRUCTIONS.md", "RULEBOOK-v1.6-REVIEW-LANE.md", "RULEBOOK-v1.6-REVIEW-THEORY.md",
        "RULEBOOK-v1.6-FOLLOW-UP-REVIEW-LANE.md", "RULEBOOK-v1.6-FOLLOW-UP-REVIEW-THEORY.md", "RULEBOOK-v1.6-REVIEW-RESPONSE-MATRIX.md"]
shas = all((M / f"SHA256-{n}.txt").read_text().split()[0] == hashlib.sha256((M / f"{n}.md").read_bytes()).hexdigest()
           for n in ["RULEBOOK-v1.6-REVIEW-LANE", "RULEBOOK-v1.6-REVIEW-THEORY", "RULEBOOK-v1.6-FOLLOW-UP-REVIEW-LANE", "RULEBOOK-v1.6-FOLLOW-UP-REVIEW-THEORY"])
# Pinned at synchronisation (decision 2026-12-03T11:33:15Z): REVIEWER-INSTRUCTIONS.md is now synchronised, so its
# "unchanged" is checked as the state at 202d2323e, the last commit before synchronisation; v1.5 stays a live check.
ri_pin = subprocess.run(["git", "diff", "--quiet", "433ea7047", "202d2323e", "--", "REVIEWER-INSTRUCTIONS.md"], cwd=M).returncode == 0
ck("M33", unchanged([k for k in keep if k != "REVIEWER-INSTRUCTIONS.md"], "433ea7047") and ri_pin and shas, "v1.5, reviewer instructions, all four reviews and the first response matrix unchanged; sha256 match")

for cid, ok, label in R:
    print(("PASS" if ok else "FAIL"), cid, label)
f = [c for c, ok, _ in R if not ok]
print("\nall checks pass" if not f else f"\n{len(f)} failing: {', '.join(f)}")
sys.exit(1 if f else 0)
