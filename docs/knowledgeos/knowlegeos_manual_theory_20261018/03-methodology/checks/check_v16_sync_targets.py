#!/usr/bin/env python3
"""Target checks for Rulebook v1.6 synchronisation (decision 2026-12-03T09:51:24Z, package C). One check per proposed
change, named by its change ID in RULEBOOK-v1.6-SYNC-CHANGE-MATRIX.tsv. These are acceptance checks for a later, authorised
synchronisation: a change check BLOCKS until the change is applied, so every change check blocks today. A no-change
premise (NC-) PASSES while the rule a tool relies on is unchanged in v1.6, and would block if it changed.
They test the target artefact for the relation the proposal states, using its wording; a PASS shows the text is there, not
that it is right. Nothing here edits a file.
Run from anywhere: python3 -I 03-methodology/checks/check_v16_sync_targets.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
L = M.parent
REPO = L.parents[2]
def txt(p):
    p = pathlib.Path(p)
    return p.read_text(encoding="utf-8") if p.exists() else ""
RI = txt(M / "REVIEWER-INSTRUCTIONS.md")
TP = txt(M / "CONSOLIDATION-BRIEF-TEMPLATE.md")
WB = txt(L / "tmp/tools/window_briefs.py")
TW = txt(L / "tmp/tools/test_window_briefs.py")
MV = txt(M / "METHOD-VERSIONS.md")
V16 = txt(M / "RULEBOOK-v1.6.md")
D16 = txt(M / "RULEBOOK-v1.6-DRAFT.md")
V15 = txt(M / "RULEBOOK-v1.5.md")
AG = txt(REPO / ".claude/agents/kos-lane-reviewer.md")
def sec(t, head):
    m = re.search(rf"^## {re.escape(head)}.*?(?=^## |\Z)", t, re.M | re.S)
    return m.group(0) if m else ""
def integ(t):
    m = re.search(r"\*\*Consolidation integration review, additionally:\*\*.*?(?=^## |\Z)", t, re.M | re.S)
    return m.group(0) if m else ""
def tmpl(t, head):
    m = re.search(rf"^## {re.escape(head)}.*?(?=^## \d|\Z)", t, re.M | re.S)
    return m.group(0) if m else ""
SV, CF, S2, REP = sec(RI, "Settlement verification"), sec(RI, "Coding findings"), sec(RI, "Step 2"), sec(RI, "Report")
IN = integ(RI)
C4, C5 = tmpl(TP, "4. `COMMISSION"), tmpl(TP, "5. `INTEGRATION-COMMISSION")
R = []
def g(cid, ok, label): R.append((cid, bool(ok), label))

# Reviewer instructions (RULEBOOK-v1.6-SYNC-REVIEWER-INSTRUCTIONS.md)
g("S1", "Settlement verification" in sec(RI, "Review modes") and all(k in SV for k in ("faithful in part", "not faithful", "not exhaustive", "R3")),
  "S1 a review mode and a section for settlement verification: the three fidelity judgements, the search's stated limit, R3 locations")
g("S2", all(k in IN for k in ("MISSING", "DISTORTED", "JUSTIFIABLY EXCLUDED", "never dropped")),
  "S2 the integration review disposes of every MISSING or DISTORTED row")
g("S3", "chapter-summary and block-summary lines" in S2, "S3 Part B covers summary lines by hand, in Step 2")
g("S4", CF and "Rulebook §10" in CF and "unavailable" in CF, "S4 a Coding findings section that points to Rulebook §10 and codes 'unavailable' rather than inferring")
g("S5", "X-4" not in RI and "X-5" not in RI, "S5 (conditional) no X-4/X-5 reviewer text unless their approval lines are issued: passes today and after an unconditional sync")
g("S6", all(k in CF for k in ("second coder", "codes removed", "once")), "S6 the second coder's procedure in Coding findings")
g("S7", "supported" in SV and "not supported" in SV and "disposition" in SV, "S7 the verifier's judgement on non-edit dispositions")
g("S8", re.search(r"found under", REP) is not None, "S8 the findings table has a 'found under' column")
g("S9", "perspective claim" in S2, "S9 perspective claims in the Step 2 checklist")
g("S10", re.search(r"\bclass\b", REP) is not None and "Rulebook §10 class codes" in RI, "S10 a class column, by the Rulebook §10 class codes")
g("S11", "reason" in CF and "each code" in CF, "S11 a reason for each code")
g("C-1", "If experiment X-2 runs" not in RI and RI != "", "C-1 the X-2 task removed from the integration list")
g("C-2", "If experiment X-3 runs" not in RI and "first coder" in IN, "C-2 the X-3 tag replaced by first-coder coding")
g("C-3", "confirmed, contested or unreviewed" in IN and "development candidates" in IN, "C-3 the developments line and the development agenda")
# Brief template (RULEBOOK-v1.6-SYNC-TEMPLATES-AND-TOOLS.md §1)
g("T-1", re.search(r"^\*Applies under Rulebook v1\.6", TP, re.M) is not None, "T-1 the template's status line names v1.6")
g("T-2", "RULEBOOK-v1.6.md" in tmpl(TP, "1. For the Professor") and "RULEBOOK-v1.5.md" not in tmpl(TP, "1. For the Professor"),
  "T-2 §1.2 checks briefs against RULEBOOK-v1.6.md, not v1.5")
g("T-3", re.search(r"settlement verifier per stage-2 Part", TP) is not None, "T-3 one settlement verifier per stage-2 Part in §1.2")
g("T-4", "found under" in C4 and "class" in C4 and "perspective claim" in C4, "T-4 reviewer commissions name the new columns and checks")
g("T-5", re.search(r"severity[^\n]*found under[^\n]*class", C4) is not None, "T-5 the reviewer report table adds 'found under' and 'class' after severity")
g("T-6", all(k in C5 for k in ("MISSING or DISTORTED", "first coder", "confirmed, contested or unreviewed")) and "X-2" not in C5,
  "T-6 the integration commission's tasks: dispositions, first coding, developments; no X-2 task")
g("T-7", "coding table" in C5 and "coverage-disposition table" in C5, "T-7 the integration report adds the coverage-disposition and coding tables")
g("T-8", re.search(r"^## 7\. .*Settlement-verifier commission", TP, re.M) is not None, "T-8 a §7 settlement-verifier commission form")
# Check defect found at synchronisation (2026-12-03): without re.M, "^" matched only the section start, so no row could pass.
g("T-9", re.search(r"^\| 20\d\d-\d\d-\d\d \|[^\n]*Rulebook v1\.6", tmpl(TP, "6. Changes"), re.M) is not None, "T-9 a change-log row for v1.6")
# Generator and its test
g("W-1", "RULEBOOK-v1.6.md" in WB and "RULEBOOK-v1.5.md" not in WB, "W-1 the generator names RULEBOOK-v1.6.md only")
g("W-2", "X-2 (Rulebook" not in WB and "Changed theory since the draft" in WB, "W-2 no X-2 task; the changed-theory listing kept")
g("W-3", all(k in WB for k in ("found under", "perspective claim", "block-summary")), "W-3 the step-2 brief names the hand review, perspective claims and the new columns")
g("W-4", "RULEBOOK-v1.6.md" in TW and "found under" in TW and "RULEBOOK-v1.5.md" not in TW, "W-4 the generator's test reads v1.6 and tests the new tasks")
# Publication and the version register
g("P-1", re.search(r"\| Status \| \*\*APPROVED\*\*", V16) is not None, "P-1 RULEBOOK-v1.6.md published, marked APPROVED")
g("MV-1", re.search(r"^\| \d+ \| \*\*Rulebook v1\.6", MV, re.M) is not None, "MV-1 the version register has a v1.6 entry")
g("MV-0", re.search(r"^\| \d+ \| \*\*Rulebook v1\.5", MV, re.M) is not None and "2026-12-01T22:57:21Z" in MV,
  "MV-0 (optional, separate repair) the version register has the v1.5 entry")
# No-change premises: the rule each unchanged tool relies on is unchanged in the v1.6 draft
import csv
_decl = set()
for r in csv.DictReader(open(M / "RULEBOOK-v1.6-TRACEABILITY.tsv", encoding="utf-8"), delimiter="\t"):
    if r.get("kind") != "carried":
        for n in re.findall(r"\d+", r.get("v15_lines", "") or ""):
            _decl.add(int(n))
_v15 = V15.split("\n")
_s4 = re.search(r"^## 4\. Writing", V15, re.M)
_start = V15[:_s4.start()].count("\n") + 1 if _s4 else 0
_end = next((i for i in range(_start + 1, len(_v15) + 1) if _v15[i - 1].startswith("## ")), len(_v15) + 1)
# v1.5 §4 lines, less those the traceability declares replaced (e.g. L160, W7 -> RQ-06), which no formatting rule depends on
s4_15 = [_v15[i - 1] for i in range(_start, _end) if _v15[i - 1].strip() and i not in _decl]
g("NC-1", "A consolidation every 25 sources read in index order" in D16 and "A consolidation every 25 sources read in index order" in V15,
  "NC-1 consolidation_gate.py, close_source.py: the 25-source gate stands in v1.5 and v1.6")
g("NC-2", "stays **advisory**" in D16, "NC-2 qualifier_check.py: Part A stays advisory in v1.6")
g("NC-3", all(k in D16 for k in ("register_home_check", "undefined_terms")), "NC-3 window_checks.py: the checks it runs are still named in v1.6")
g("NC-4", s4_15 and all(l in D16 for l in s4_15), "NC-4 integration_check.py: every v1.5 §4 line not declared replaced stands verbatim in v1.6")
g("NC-5", "03-methodology/REVIEWER-INSTRUCTIONS.md" in AG and "RULEBOOK-v1" not in AG, "NC-5 the reviewer agent definition binds the instructions by path, no version")

for cid, ok, label in R:
    print(("PASS " if ok else "BLOCK ") + cid + " — " + label)
b = [c for c, ok, _ in R if not ok]
print(f"\n{len(R) - len(b)} pass, {len(b)} block")
