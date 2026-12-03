#!/usr/bin/env python3
"""Checks for the v1.6 synchronisation preparation (decision 2026-12-03T08:04:21Z, item 3; GE clarification 4; register §3
item 7). Written before the proposal files. Proposals only: nothing is applied, so the files synchronisation would change
must be unchanged since 63d260581 (the fifth-round submission), and RULEBOOK-v1.6.md must not exist."""
import pathlib, re, subprocess, sys
M = pathlib.Path(__file__).resolve().parent.parent
LANE = M.parent
BASE = "63d260581"
def rd(p):
    p = M / p
    return p.read_text(encoding="utf-8") if p.exists() else ""
IX, RI, TT = rd("RULEBOOK-v1.6-SYNC-PROPOSAL-INDEX.md"), rd("RULEBOOK-v1.6-SYNC-REVIEWER-INSTRUCTIONS.md"), rd("RULEBOOK-v1.6-SYNC-TEMPLATES-AND-TOOLS.md")
AM = rd("RULEBOOK-v1.6-REVIEWER-INSTRUCTIONS-PROPOSED-AMENDMENTS.md")
R = []
def ck(c, ok, l): R.append((c, bool(ok), l))
ck("Y1", IX and "2026-12-03T08:04:21Z" in IX and "not applied" in IX and "unverified" in IX and "does not approve" in IX,
   "index cites the decision; nothing applied; drafts unverified; approves nothing")
# The traceability file left this list on the decision 2026-12-03T09:39:13Z, item 1: one change note (V5-10) is corrected
# there by authority, and check_v16_record_corrections.py Z4 tests it; no other file here may change.
untouched = ["03-methodology/REVIEWER-INSTRUCTIONS.md", "03-methodology/CONSOLIDATION-BRIEF-TEMPLATE.md", "tmp/tools/window_briefs.py",
             "tmp/tools/test_window_briefs.py", "tmp/tools/qualifier_check.py", "tmp/tools/consolidation_gate.py", "tmp/tools/close_source.py",
             "tmp/tools/window_checks.py", "03-methodology/RULEBOOK-v1.6-DRAFT.md",
             "03-methodology/RULEBOOK-v1.6-REVIEWER-INSTRUCTIONS-PROPOSED-AMENDMENTS.md"]
# Pinned at approval (decision 2026-12-03T11:33:15Z): synchronisation now applies these files, so "nothing applied" is
# checked as the state at 202d2323e, the last commit before the approved text was published (the before-state check).
d = subprocess.run(["git", "diff", "--quiet", BASE, "202d2323e", "--"] + untouched, cwd=LANE)
absent = subprocess.run(["git", "cat-file", "-e", "202d2323e:03-methodology/RULEBOOK-v1.6.md"], cwd=LANE, capture_output=True).returncode != 0
ck("Y2", d.returncode == 0 and absent,
   "nothing applied: reviewer instructions, brief template, tools, the verified draft, matrix and amendments unchanged; no RULEBOOK-v1.6.md")
a7 = [x for x in AM.split("## A7")[-1].split("\n") if x.startswith("- ")]
sids = re.findall(r"^## (S\d+)\. ", RI, re.M)
ck("Y3", len(a7) == 11 and len(sids) == len(a7) and all(f"A7 bullet {i}" in RI for i in range(1, len(a7) + 1)),
   f"every A7 duty ({len(a7)}) has its own drafted section, each citing its A7 bullet ({len(sids)} sections)")
ck("Y4", all(re.search(rf"^## {s}\. .*\n(?:.*\n)*?\*Implements:\* .*§\d", RI, re.M) for s in sids) and "Placed in" in RI,
   "each drafted duty names the rule it implements and where in REVIEWER-INSTRUCTIONS.md it goes")
ck("Y5", all(k in RI for k in ("V5-2", "V5-3", "V5-6")) and "A6" in RI and "unchanged" in RI,
   "the open fifth-round defects that bear on the drafted text are marked; A6 carried unchanged")
tools = ["CONSOLIDATION-BRIEF-TEMPLATE.md", "window_briefs.py", "test_window_briefs.py", "qualifier_check.py", "consolidation_gate.py",
         "close_source.py", "window_checks.py", "integration_check.py"]
ck("Y6", all(t in TT for t in tools) and "tests first" in TT and "no change" in TT,
   f"every template and rulebook-reading tool has a disposition; tool changes tests first (missing: {[t for t in tools if t not in TT]})")
ck("Y7", all(f"RQ-{n:02d}" in TT for n in (1, 2, 4, 9, 10, 13)), "the template and tool changes trace to the requirements that need them")
g = M / "checks" / "check_v16_start_preconditions.py"
gt = g.read_text(encoding="utf-8") if g.exists() else ""
run = subprocess.run([sys.executable, "-I", str(g)], capture_output=True, text=True) if g.exists() else None
# Pinned at activation (2026-12-03T11:46:11Z): the gate was written before approval (present at 202d2323e) and blocked
# until synchronisation and activation were recorded; after activation it must pass, so the live run is checked for that.
pre = subprocess.run(["git", "cat-file", "-e", "202d2323e:03-methodology/checks/check_v16_start_preconditions.py"], cwd=M, capture_output=True).returncode == 0
ck("Y8", run is not None and pre and run.returncode == 0 and "all preconditions met" in run.stdout
   and all(k in gt for k in ("approved", "RULEBOOK-v1.6.md", "REVIEWER-INSTRUCTIONS", "CONSOLIDATION-BRIEF-TEMPLATE", "window_briefs", "coding test", "activation")),
   "start gate written before approval; it passes after activation (pinned); it gates approval, the published text, reviewer instructions, template, tools, the coding test and activation")
ck("Y9", re.search(r"^> ", IX, re.M) is not None and "V5-" in IX and "stop" in IX,
   "copy-ready decision text; the fifth-round defects' bearing stated; the GE stops")
# Y10 added 2026-12-03 (the GE's own finding, after the package): the inventory missed the version register and the
# reviewer agent definition; the index must name both, and the version register's missing v1.5 entry.
ck("Y10", all(k in IX for k in ("METHOD-VERSIONS.md", "kos-lane-reviewer.md", "no v1.5 entry", "overstated")),
   "the inventory gaps found after the package are recorded: the version register (no v1.5 entry) and the reviewer agent definition")
for c, ok, l in R: print(("PASS" if ok else "FAIL"), c, l)
f = [c for c, ok, _ in R if not ok]
print("\nall checks pass" if not f else f"\n{len(f)} failing: {', '.join(f)}")
sys.exit(1 if f else 0)
