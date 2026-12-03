#!/usr/bin/env python3
"""Checks for the fifth correction round of Rulebook v1.6 (decision 2026-12-03T08:04:21Z: V4-1..V4-8, the three
verification-3 residues, the reviewer classification duty). Written before the corrections.

Strength (addition (a) of decision 2026-12-02T23:07:18Z, kept): [exact] the claim is a property of the text the check
reads; [consistent] the text agrees with rule text by a table the GE wrote, or a judgement the script cannot make
(an order is right; an owner is the right one): closed only if the verifier confirms it, otherwise unverified.
A PASS shows text is present; whether a rule works in use is for the verifier and the coding test.
"""
import csv, hashlib, pathlib, re, subprocess, sys

M = pathlib.Path(__file__).resolve().parent.parent
DC4, DC5 = "2026-12-02T23:07:18Z", "2026-12-03T08:04:21Z"
V4_COMMIT = "8f346e6e5"          # the text verification 4 read
BASE_DRAFT_SHA = "0fefdbe9fa7c360dd8b6fc3277383a5f13ac66c6c24dad00401b4b5294a57819"


def rd(n):
    p = M / n
    return p.read_text(encoding="utf-8") if p.exists() else ""


D = rd("RULEBOOK-v1.6-DRAFT.md"); DL = D.split("\n")
DR = rd("PRINCIPAL-DECISION-RECORD-RULES-20261018.md")
AM = rd("RULEBOOK-v1.6-REVIEWER-INSTRUCTIONS-PROPOSED-AMENDMENTS.md")
OI = rd("RULEBOOK-v1.6-DRAFT-OPEN-ISSUES.md")
CM5 = rd("RULEBOOK-v1.6-CORRECTION-5-CLOSURE-MATRIX.md")
CR5 = rd("RULEBOOK-v1.6-CORRECTION-REPORT-5.md")
C4S = rd("checks/check_rulebook_v16_correction4.py")
ROWS = list(csv.DictReader(open(M / "RULEBOOK-v1.6-TRACEABILITY.tsv", encoding="utf-8"), delimiter="\t"))
byid = {r["id"]: r for r in ROWS}
R = []


def ck(cid, ok, label): R.append((cid, bool(ok), label))
def line(prefix): return next((x for x in DL if x.lstrip().startswith(prefix)), "")
def git(*a): return subprocess.run(["git", *a], cwd=M, capture_output=True, text=True).stdout


ctrl2 = line("2. **Independent fidelity verification**")
detect = line("- **detected by**")
coded = line("- **coded measurements**")
rmc = line("- **reconstruction-miss class**")
resp = line("- **responsibility**")
verif = line("- **settlement verification**")
cls65 = line("- **the class of each confirmed finding**")
cls64 = [x for x in DL if x.lstrip().startswith("- **the class of each finding**")]
status = line("| Status |")
s14 = D[D.find("## 14."):]

# R1 decision recorded
ck("R1", f"## Addendum {DC5}" in DR and all(k in DR for k in ("Fifth correction round: Authorised",
   "does not, by itself, satisfy the reviewer classification obligations", "V3-2 and V3-8, and V4-3 and V4-4",
   "GE's disagreement, stated before issue", "GE clarifications, before implementing")),
   "[exact] decision recorded verbatim with the GE's disagreement and clarifications")
# R2 baseline untouched
bd = M / "RULEBOOK-v1.6-S0651-TEST-BASELINE-DRAFT.md"
ck("R2", bd.exists() and hashlib.sha256(bd.read_bytes()).hexdigest() == BASE_DRAFT_SHA, "[exact] the S0651 test baseline unchanged")
# R3 V4-1 first detector
ck("R3", all(k in detect for k in ("the stage current at the date of its report", "theory turn", "milestone",
                                   "records its duty and another does not")) and "(6) a spot-check" not in detect
   and "by the date of their report" not in detect,
   "[consistent] V4-1: a detector acting at several points is placed by the date of its report; theory-turn and milestone verifiers placed; the stage-6 conflict removed; the mixed case ruled")
# R4 V4-2
ck("R4", "does not find the edit faithful, the matter goes to the Principal" in ctrl2 and "A disposition is never withdrawn" in ctrl2,
   "[exact] V4-2: a revised-to-edit disposition found not faithful goes to the Principal, never withdrawn")
# R5 V4-3 loci
loci = rmc.split("Each code also takes its locus")[-1]
ck("R5", all(k in loci for k in ("*missing from both*", "*present but split or narrowed*", "argument fragmented",
                                 "home misapplied or source narrowed")) and "*missing from the reconstruction*" not in rmc,
   "[exact] V4-3: every reconstruction-miss code has a locus; the first locus named 'missing from both'")
# R6 V4-4 reconciliation
ck("R6", all(k in coded for k in ("records a reason for each code", "sees the code only", "headline agreement figure is initial agreement",
                                  "the GE computes agreement and compiles the reconciled codes", "lean toward the first coder")),
   "[exact] V4-4: the first coder's reasons sourced or not shown; the headline agreement figure named; who computes; the asymmetry stated")
# R7 V4-5 records named; trace locations
need = ["CORRECTION-REPORT-4.md", "CORRECTION-REPORT-5.md", "CORRECTION-4-CLOSURE-MATRIX.md", "CORRECTION-5-CLOSURE-MATRIX.md",
        "THIRD-ROUND-SUBMISSION-1.md", "FOURTH-ROUND-SUBMISSION.md", "S0651-TEST-BASELINE-DRAFT.md", "VERIFICATION-4.md", "VERIFICATION-5.md"]
loc64 = any("§6.4" in r["v16_location"] and "class of each finding" in r["change"] for r in ROWS)
loc65 = any("§6.5" in r["v16_location"] and "class of each confirmed finding" in r["change"] for r in ROWS)
ck("R7", all(n in s14 for n in need) and "CORRECTION-REPORT-5.md" in status and "fifth" in status and loc64 and loc65,
   f"[exact] V4-5: header and §14 name the fourth- and fifth-round records; the §6.4 and §6.5 lines traced there (missing: {[n for n in need if n not in s14]}; §6.4 {loc64}, §6.5 {loc65})")
# R8 V4-6 round-4 checks pinned to the verified text, labels corrected
ck("R8", V4_COMMIT in C4S and "range(16, 19)" in C4S and "P14\", " in C4S and "[consistent] the per-window class" in C4S,
   "[exact] V4-6: round-4 checks read the text verification 4 read; P16 admits only existing IDs; P14 labelled for what it tests")
# R9 V4-7 and decision item 2: the class duty is the raising reviewer's
ck("R9", len(cls64) == 1 and "(v1.6: RQ-09)" in cls64[0] and "raising reviewer" in cls64[0]
   and "supplementary" in cls65 and "not the per-window figure" in cls65
   and "the raising reviewer's class" in coded and "before that duty applies" in coded
   and "the raising reviewer gives the class" in AM.split("## A7")[-1],
   "[exact] item 2: the reviewer gives the class (§6.4, A7); the Professor's class supplementary (§6.5); §10 uses the reviewer's, unavailable before the duty applies")
x1 = [r for r in ROWS if "X-1 measures" in r["overlaps"]]
ck("R10", x1 and all("the raising reviewer" in r["overlaps"] and "supplementary" in r["overlaps"] for r in x1),
   f"[consistent] V4-7: every 'X-1 measures' owner item names the raising reviewer and the Professor's supplementary class ({len(x1)} rows)")
# R11 V4-8 open issues
ck("R11", "are tested on a later consolidation" not in OI and "needs a decision" in OI
   and "until any separately authorised v1.6 transition" in OI and "For the follow-up review, not for approval" not in OI,
   "[exact] V4-8: no undecided test stated as fact; the transition clause restored; the Status current")
# R12-R14 residues
ck("R12", "of the consolidation that finds the defect" not in verif and "whose scope includes" in verif,
   "[exact] residue 1: the late-defect count attributed by a named consolidation, the window case included")
ck("R13", "single-coder, unreliable" in resp and "the Principal's grant" in resp,
   "[exact] residue 2: S and O single-coder unless the second coder has the change logs by the Principal's grant")
ck("R14", "searches the same sources for counter-evidence" not in ctrl2 and "the homes the edit cites" in ctrl2 and "not exhaustive" in ctrl2,
   "[exact] residue 3: the counter-evidence search reaches the cited homes; its limit stated")
# R15 marks tied to the header, italic and plain
hdr = line("| Status marks |")
# Only v1.6's own lines: text carried verbatim from v1.5 keeps v1.5's marks and is not edited. "(v1.6: …)" is a reference to marks, not a mark.
TS = r"\d{4}-\d\d-\d\dT[\d:]+Z"
HEAD = rf"(?:v1\.6: RQ-\d\d(?:, RQ-\d\d)*(?:, experiment)?|(?:corrected|decided|added) {TS})"
MARK = re.compile(rf"\({HEAD}(?:[,;] (?:corrected|decided|added) {TS})*(?:[:;,] [^()]*(?:\([^()]*\)[^()]*)*)?\)")
v15set = set(rd("RULEBOOK-v1.5.md").split("\n"))
own = [x for x in DL[11:] if x not in v15set]
marks = [m for x in own for m in re.findall(r"\((?:v1\.6:|corrected 20|decided 20|added 20)[^()]*(?:\([^()]*\)[^()]*)*\)", x) if m != "(v1.6: …)"]
undef = [m for m in marks if not MARK.fullmatch(m)]
ck("R15", "**(added …)**" in hdr and "several requirements" in hdr and "several decisions" in hdr and marks and not undef,
   f"[exact] V4-6 (P10): every status mark, italic or not, is of a form the header defines ({len(marks)} marks; undefined: {undef[:3]})")
# R16 every named owner is a role (every, not any)
ROLES = ("the Principal", "the Professor", "the GE", "the Governance Engineer", "the integration review", "the raising reviewer",
         "the reviewer", "the coders", "the second coder", "the first coder", "the settlement verifier", "the second verifier",
         "the verifier", "the concordance reviewer", "the paired readers", "the readers", "the confirming reviewer",
         "the editor", "a separately commissioned second coder",
         # added at the Owner 2 B correction (decision 2026-12-03T11:33:15Z): a defined role, §10 first-detector stage (5)
         # "the settlement verifier at the consolidation's stage-2 Parts", §6.5
         "the stage-2 settlement verifier")
# Owner groups read "<role>, <activity>; <role>, <activity>" or "<what>: <role>". Declared notes that are not owners:
# "RQ-nn deferred", "duty to be drafted at synchronisation …"; "kept by <role>" and "changed only by <role>" name a role.
# (Check defect found at first GREEN run: splitting on every comma read "granting" as an owner.)
NOTE = re.compile(r"^(RQ-\d+ deferred|duty to be drafted at synchronisation)")
bad = []
for r in ROWS:
    if r["kind"] == "carried": continue
    for grp in re.findall(r"\(owners?: ([^)]*)\)", r["overlaps"]):
        for part in grp.split(";"):
            p = part.strip()
            if not p or NOTE.match(p): continue
            o = p.rsplit(":", 1)[1].strip() if ":" in p else p.split(",")[0].strip()
            o = re.sub(r"^(kept by|changed only by) ", "", o)
            for oo in o.split(" and "):
                if not any(oo.strip().startswith(x) for x in ROLES): bad.append((r["id"], p[:40]))
ck("R16", not bad, f"[consistent] V4-6 (P3): every named owner of every changed row is a defined role (not: {bad[:4]})")
# R17 changed rows cite the decision
ch5 = [r["id"] for r in ROWS if "corrected 5:" in r["change"]]
ck("R17", len(ch5) >= 4 and all(DC5 in byid[i]["provenance"] for i in ch5), f"[exact] rows changed this round cite the decision ({len(ch5)})")
# R18 closure matrix
needf = [f"V4-{i}" for i in range(1, 9)] + ["RES-1", "RES-2", "RES-3", "D-2"]
rows = re.findall(r"^\| (V4-\d|RES-\d|D-2) \|.*\| (R\d+(?:, R\d+)*) \| (exact|consistent) \|", CM5, re.M)
ids = {c for c, _, _ in R} | {"R18", "R19", "R20", "R21"}
ck("R18", {r[0] for r in rows} >= set(needf) and all(c in ids for _, cs, _ in rows for c in cs.split(", ")),
   "[exact] closure matrix: every finding names existing checks and their strength")
# R19 preserved
v15d = subprocess.run(["diff", str(M / "RULEBOOK-v1.5.md"), str(M / "RULEBOOK-v1.6-DRAFT.md")], capture_output=True, text=True).stdout
removed = sum(1 for x in v15d.split("\n") if x.startswith("< "))
old = git("show", f"{V4_COMMIT}:./RULEBOOK-v1.6-DRAFT.md").split("\n")
ox = [x for x in old if x.startswith(("- **X-4", "- **X-5"))]; nx = [x for x in DL if x.startswith(("- **X-4", "- **X-5"))]
shaok = all(hashlib.sha256((M / f).read_bytes()).hexdigest() == (M / f"SHA256-{f[:-3]}.txt").read_text().split()[0]
            for f in ("RULEBOOK-v1.6-VERIFICATION-2.md", "RULEBOOK-v1.6-VERIFICATION-3.md", "RULEBOOK-v1.6-VERIFICATION-4.md"))
# Pinned at synchronisation (decision 2026-12-03T11:33:15Z): REVIEWER-INSTRUCTIONS.md is now synchronised, so its
# "unchanged" is checked as the state at 202d2323e, the last commit before synchronisation; v1.5 stays a live check.
ri = subprocess.run(["git", "diff", "--quiet", "94daf9c60", "--", "RULEBOOK-v1.5.md"], cwd=M).returncode == 0
ri = ri and subprocess.run(["git", "diff", "--quiet", "94daf9c60", "202d2323e", "--", "REVIEWER-INSTRUCTIONS.md"], cwd=M).returncode == 0
ck("R19", removed == 18 and len(ox) == 2 and ox == nx and shaok and ri,
   f"[exact] preserved: v1.5 verbatim except the 18 declared lines ({removed}); X-4, X-5; reviewer instructions; verifications 2-4")
# R20 the test disclosure (decision item 4) recorded; the round reported
ck("R20", all(k in OI for k in ("V3-2", "V3-8", "V4-3", "V4-4", "known defects")) and DC5 in CR5 and "not approval" in CR5 and "unverified" in CR5,
   "[exact] item 4's disclosure recorded for the S0651 test; correction report 5 cites the decision, approves nothing")
for cid, ok, label in R: print(("PASS" if ok else "FAIL"), cid, label)
f = [c for c, ok, _ in R if not ok]
print("\nall checks pass" if not f else f"\n{len(f)} failing: {', '.join(f)}")
sys.exit(1 if f else 0)
