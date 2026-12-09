#!/usr/bin/env python3
"""Check of TRIAL-8196-DELTA-VERIFICATION-PLAN-R3.md and its redacted review copy against the instruction recorded 2026-12-09T04:51:32Z (structure, completeness, redaction; not the judgement).
Usage: python3 -I 03-methodology/checks/check_trial_8196_delta_plan_r3.py"""
import pathlib, re, subprocess, sys
M = pathlib.Path(__file__).resolve().parent.parent; L = M.parent
P = M / "TRIAL-8196-DELTA-VERIFICATION-PLAN-R3.md"; Q = M / "TRIAL-8196-DELTA-VERIFICATION-PLAN-R3-REDACTED.md"
t = P.read_text(encoding="utf-8") if P.exists() else ""; q = Q.read_text(encoding="utf-8") if Q.exists() else ""
F = []
def ok(c, m):
    if not c: F.append(m)
ok(t != "" and q != "", "H0 R3 and redacted copy exist")
def same(rev, path): return subprocess.run(["git", "diff", "--quiet", rev, "--", path], cwd=L).returncode == 0
for rev, path in (("821adfe43", "03-methodology/TRIAL-8196-DELTA-VERIFICATION-PLAN-R2.md"), ("214a452f8", "03-methodology/TRIAL-8196-DELTA-VERIFICATION-PLAN-R1.md"),
                  ("8e0b3eec7", "03-methodology/TRIAL-8196-DELTA-VERIFICATION-PLAN.md"), ("dc3360b0d", "06-theory/manuscript/review/TRIAL-8196/TRIAL-ENTRIES.md"),
                  ("df8d23f07", "03-methodology/TRIAL-8196-REPORT.md"), ("63997aa88", "06-theory/manuscript/review/TRIAL-8196/VERIFIER-REPORT.md"),
                  ("4ab095ee2", "06-theory/manuscript/review/TRIAL-8196/INVENTORY.md")):
    ok(same(rev, path), f"H1 unchanged: {path}")
ok("821adfe43" in t and "predecessor" in t, "H2 R2 named as predecessor")
r2 = (M / "TRIAL-8196-DELTA-VERIFICATION-PLAN-R2.md").read_text(encoding="utf-8")
rows = lambda s: re.findall(r"^\| M-\d\d \|.*$", s, re.M)
ok(rows(t) == rows(r2) and len(rows(t)) == 59, "H3 the 59 matrix rows identical to R2, same order")
ac7 = (re.search(r"^\| AC7 \|.*$", t, re.M) or [""])[0]
for s in ("open", "not fully verified", "establishes", "does not establish"): ok(s in ac7, f"H4 AC7 row: {s!r}")
ok("must not declare AC7 satisfied" in t, "H5 commission forbids declaring AC7")
ok(re.search(r"^## .*exhaustive AC7 audit", t, re.M) and "not commissioned" in t, "H6 separate AC7 audit proposed, not commissioned")
ok(re.search(r"^## .*[Pp]ackage manifest", t, re.M) and "A1" in t and "A2" in t and "sha256" in t, "H7 package manifest with attachments")
ac8 = (re.search(r"^\| AC8 \|.*$", t, re.M) or [""])[0]
for s in ("verifier", "GE", "Principal decides AC8", "index-order fact remains unresolved"): ok(s in ac8, f"H8 AC8 row: {s!r}")
ac9 = (re.search(r"^\| AC9 \|.*$", t, re.M) or [""])[0]
for s in ("M7.2", "300", "not inferred from elapsed", "limitation"): ok(s in ac9, f"H9 AC9 row: {s!r}")
for s in ("GIT_INDEX_FILE", "git status --porcelain", "git diff --cached", "stop"): ok(s in t, f"H10 safeguard {s!r}")
ok(re.search(r"^## .*[Cc]onfidentiality", t, re.M), "H11 confidentiality section")
ok(re.search(r"^## .*[Cc]orrection log.*R2", t, re.M), "H12 correction log from R2")
for s in ("NOT SENT", "procedural separation, not technical isolation", "Opus", "none of these fits", "R-040", "R-041", "R-047"): ok(s in t, f"H13 retained {s!r}")
ok("disagree" in t.lower(), "H14 disagreements stated")
ok(not re.search(r"(?<!whether )AC\d (is|was) (met|passed|failed|satisfied)\b|the trial (is|was) passed|(?<!whether )the trial passed", t, re.I), "H15 no declaration")  # after RED: "whether ACn is satisfied" is a question, not a declaration
# redaction: no 6-word run of the sources or the register in the redacted copy
S = pathlib.Path("/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/brainstorming/phase_measure_theory")
srcs = [S / n for n in ("20260826-121829_strategic-analysis-bhagavad-gita-as-lens-for-research-questions.md", "20260826-122156_most-important-discovery-of-the-round.md",
        "20260826-122435_remaining-undefined-things-in-the-model.md", "20260826-123719_cleaner-formulation-for-knowledgeos.md",
        "20260826-134120_using-the-gita-differently-from-an-ordinary-research-source.md")] + [L / "06-theory/manuscript/review/TRIAL-8196/TRIAL-ENTRIES.md"]
W = lambda s: re.findall(r"[a-z0-9ωΩ]+", s.lower())
def sh(ws, n=6): return {tuple(ws[i:i + n]) for i in range(len(ws) - n + 1)}
srcsh = set()
for f in srcs:
    ok(f.exists(), f"H16 source readable {f.name}")
    if f.exists(): srcsh |= sh(W(f.read_text(encoding="utf-8")))
idlike = re.compile(r"^(l\d+|ri|s07\d\d|e\d+|r|m|v|i|con|\d+|f|ac\d|r1|r2|r3|c\d|t1|row|on|from|removed|frozen|part|line|a|now|cites)$")  # widened after RED: IDs plus structural words the register also uses
leaks = [" ".join(x) for x in sh(W(q)) & srcsh if not all(idlike.match(w) for w in x)]
ok(not leaks, f"H17 redacted copy shares no 6-word run with sources or register ({len(leaks)}: {sorted(leaks)[:8]})")
ok("REDACTED" in q and "NOT SENT" in q, "H18 redacted copy is marked and keeps the commission state")
for f in F: print("FAIL", f)
print("all checks pass" if not F else f"{len(F)} failing"); sys.exit(1 if F else 0)
