#!/usr/bin/env python3
"""Check for the GE's Phase A report of the v1.6 retrospective (the Principal's decision 2026-12-04T10:55:30Z), written before it.
Every figure the report states is recomputed here from the records; the report must state it in the form `name = value`.
P1 the report exists; analysis only; decides nothing; cites the decision and the freeze; has Method and Limits
P2 timing per window (minutes): handoff (STAGE-EVENTS `settle`) -> V1 commission -> V1 report -> V2 commission -> V2 report ->
   settled commit, from commit times (UTC) of the window's verifier files and its settlement commit
P3 correction rows C197-C200 by the place they change (claim / restatement / record / claim+copies), classified on the place label
   (the text before the first colon or quote of the row's place column)
P4 V2's in-part rate by the origin of the corrected wording, C197-C200 (V1 / Professor / mixed), with a one-sided Fisher exact test
Usage: python3 -I 03-methodology/checks/check_retro_phase_a.py   (reads commit times with git log; read-only)"""
import csv, math, pathlib, re, subprocess, sys
from math import comb
M = pathlib.Path(__file__).resolve().parent.parent; L = M.parent; R = L / "06-theory/manuscript/review"
REP = M / "RETROSPECTIVE-v1.6-PHASE-A-20261204.md"
W = {"C194": "C194-S0685-S0691", "C195": "C195-S0692-S0703", "C196": "C196-S0706", "C197": "C197-S0707-S0711",
     "C198": "C198-S0712-S0718", "C199": "C199-S0719-S0720", "C200": "C200-S0721-S0723"}
fails = []
if not REP.exists():
    print("P1 FAIL: report not found"); sys.exit(1)
t = REP.read_text(encoding="utf-8")
for s in ("analysis only", "decides nothing", "2026-12-04T10:55:30Z", "2026-12-03T11:33:15Z", "## Method", "## Limits"):
    if s not in t: fails.append(f'P1: "{s}" missing')
def stated(name):
    m = re.search(re.escape(f"`{name} = ") + r"(-?[\d.]+)`", t)
    return float(m.group(1)) if m else None
def need(name, val, tol=0.5):
    s = stated(name)
    if s is None: fails.append(f"{name}: not stated as `{name} = x`")
    elif abs(s - val) > tol: fails.append(f"{name}: report {s} != recomputed {round(val, 2)}")
def ctime(path):
    out = subprocess.run(["git", "log", "--diff-filter=A", "--format=%ct", "--", str(path)], cwd=L, capture_output=True, text=True).stdout.split()
    return int(out[-1]) if out else None
def settled_time(win):
    out = subprocess.run(["git", "log", "--format=%ct %s", "--", str(R / W[win] / "SETTLEMENT.md")], cwd=L, capture_output=True, text=True).stdout
    hits = [int(l.split(" ", 1)[0]) for l in out.splitlines()   # oldest commit naming the window's settlement
            if re.search(rf"\b{win} settle(d|ment)\b|\bsettlement {win}\b", l.split(" ", 1)[1])]
    return min(hits) if hits else None
def stage_settle(win):
    rows = [l.split("\t") for l in (R / W[win] / "STAGE-EVENTS.tsv").read_text(encoding="utf-8").splitlines() if l.strip()]
    st = [r[-1] for r in rows if r[0] == "settle"]
    import datetime
    return int(datetime.datetime.strptime(st[0], "%Y-%m-%dT%H:%M:%SZ").replace(tzinfo=datetime.timezone.utc).timestamp()) if st else None
for win in W:
    pts = [stage_settle(win)] + [ctime(R / W[win] / f) for f in ("VERIFIER-COMMISSION-V1.md", "VERIFIER-REPORT-V1.md",
                                  "VERIFIER-COMMISSION-V2.md", "VERIFIER-REPORT-V2.md")] + [settled_time(win)]
    if None in pts: fails.append(f"P2 {win}: a time is missing {pts}"); continue
    seg = [(b - a) / 60 for a, b in zip(pts, pts[1:])]
    for k, v in zip(("scope", "V1 run", "corrections", "V2 run", "after V2"), seg): need(f"{win} {k}", v, 1.5)
    need(f"{win} total", (pts[-1] - pts[0]) / 60, 1.5)
REC = re.compile(r"index|row 2\d\d|\bmap\b|line 3\d\d|change[- ]log|this file|§[1-9](?![.\d])|SETTLEMENT|WINDOW-NOTES|W10|STAGE-EVENTS|record|head\b", re.I)
RST = re.compile(r"title|\.1 item|\.1\b|\.5\b|\.6\b|summary|plain-language|references", re.I)
CLM = re.compile(r"header|body|\bC[1-6]\b|\.2\b|Across|\.4\b|\[Ded\]|premise|bullet|claim|citations|challenge|tension", re.I)
def cls(p):
    lab = re.split(r'[:"“]', p, maxsplit=1)[0]
    c, r, s = bool(CLM.search(lab)), bool(REC.search(lab)), bool(RST.search(lab))
    return "claim+copies" if c and (r or s) else "claim" if c else "restatement" if s else "record" if r else "unclassified"
FIP = {"C197": ["X-04", "X-09a", "X-09b", "X-15d", "X-21", "X-22"], "C198": ["X-07", "X-29"],
       "C199": ["X-01", "X-16", "X-25", "X-26"], "C200": ["X-05", "X-10", "X-26", "X-27"]}
place, orig = {}, {"V1": [0, 0], "Professor": [0, 0], "mixed": [0, 0]}
for win, ids in FIP.items():
    s10 = (R / W[win] / "SETTLEMENT.md").read_text(encoding="utf-8").split("## 10.", 1)[1].split("\n## ", 1)[0]
    for l in s10.splitlines():
        if not re.match(r"^\| X-\d", l): continue
        k = cls(l.split("|")[3]); place[k] = place.get(k, 0) + 1
        rid, o = l.split("|")[1].strip(), l.rstrip().rstrip("|").split("|")[-1]
        g = "V1" if re.match(r"\s*V1\b", o) and "Professor" not in o else ("Professor" if "Professor" in o and "V1" not in o.split("Professor")[0] else "mixed")
        orig[g][0] += 1; orig[g][1] += rid in ids
for k in ("claim", "claim+copies", "restatement", "record"): need(f"rows {k}", place.get(k, 0), 0)
need("rows total", sum(place.values()), 0)
for g, (n, f) in orig.items(): need(f"origin {g} rows", n, 0); need(f"origin {g} in part", f, 0)
a, b = orig["Professor"][1], orig["Professor"][0] - orig["Professor"][1]; c, d = orig["V1"][1], orig["V1"][0] - orig["V1"][1]
n, r1, c1 = a + b + c + d, a + b, a + c
p = sum(comb(r1, k) * comb(n - r1, c1 - k) / comb(n, c1) for k in range(a, min(r1, c1) + 1))
need("fisher p", p, 0.0005)
print("\n".join(fails) if fails else "P1-P4 PASS"); sys.exit(1 if fails else 0)
