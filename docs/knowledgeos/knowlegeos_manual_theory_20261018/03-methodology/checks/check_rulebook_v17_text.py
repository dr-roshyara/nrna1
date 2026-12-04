#!/usr/bin/env python3
"""Check for the GE's integrated Rulebook v1.7 candidate text, written before it (decisions 2026-12-04T11:11:05Z and 11:25:57Z).
T1 header: a candidate, not approved and not in force; cites 10:55:30Z, 11:11:05Z, 11:25:57Z; v1.6 in force until v1.7 is approved,
   synchronised and activated; the draft named
T2 every decided change's proposed text from RULEBOOK-v1.7-DRAFT.md is in the text (normalised: leading ", " and a trailing "." removed),
   except where the text lists it under "Departures from the draft" with its reason; after verification N10 (6b206a2c0) a listed
   departure passes only for C-05 block 1, and a block corrected after review only while its mapped correction1 tests pass (O-c, d5e2a9b94): C-01 (2), C-02 (2), C-03, C-04, C-05 (X-7), C-06,
   C-07, B-02, B-04
T3 what was decided out is absent: B-03's sentence (tooling only), B-05's wording (waits)
T4 v1.6 preserved: every v1.6 line, its header table included (verification L-2, 6b206a2c0), is a line of v1.7, verbatim, except the lines the changes rewrite, named by
   their opening words in ALLOWED (corrected for correction round 1, decision 2026-12-04T11:43:59Z: stale v1.6 lines rewritten under
   reviews L-9, L-20, T-9, T-17 and the §13 table under Q2; the earlier limit "at most 6" is replaced by this explicit list)
T5 v1.6's section headings all present, in the same order; no section added
T6 the [P5] paragraph for v1.7 (broken series, new baseline, 11:25:57Z); §3 keeps v1.6's limits as the standing window, X-7's limits
   only while X-7 runs
Usage: python3 -I 03-methodology/checks/check_rulebook_v17_text.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
P = M / "RULEBOOK-v1.7.md"
if not P.exists():
    print("T1 FAIL: text not found"); sys.exit(1)
t = P.read_text(encoding="utf-8"); v16 = (M / "RULEBOOK-v1.6.md").read_text(encoding="utf-8")
dr = (M / "RULEBOOK-v1.7-DRAFT.md").read_text(encoding="utf-8")
head = t.split("\n## ", 1)[0]
t1 = [s for s in ("candidate", "not in force", "2026-12-04T10:55:30Z", "2026-12-04T11:11:05Z", "2026-12-04T11:25:57Z",
                  "approved, synchronised and activated", "RULEBOOK-v1.7-DRAFT.md") if s not in head]
t1 += [] if ("not approved" in head or "APPROVED 2026-12-04T12:26:51Z" in head) else ["neither not approved nor APPROVED 12:26:51Z"]  # after approval
def blocks(eid):
    m = re.search(rf"^### {eid} \(.*?(?=^### |^## |\Z)", dr, re.M | re.S)
    return ["\n".join(l[2:] for l in b.splitlines()) for b in re.findall(r"(?:^> .*\n?)+", m.group(0), re.M)] if m else []
norm = lambda s: re.sub(r"^[,;]\s*", "", s.strip()).rstrip(".").strip()
dep = (re.search(r"^## Departures from the draft.*?(?=^## |\Z)", t, re.M | re.S) or [""])[0] or (re.search(r"^## Addendum 2026-12-04T12:26:51Z.*?(?=^## Addendum|\Z)", (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8"), re.M | re.S) or [""])[0]  # after approval (12:26:51Z) the Departures section lives in the approval record
import subprocess
DEP_OK = {"C-05 block 1"}  # verification N10 (6b206a2c0): only this block may depart without a correction1 test
_c1 = subprocess.run([sys.executable, "-I", str(M / "checks" / "check_rulebook_v17_correction1.py")], capture_output=True, text=True).stdout
_passed = {l.split()[1] for l in _c1.splitlines() if l.startswith("PASS ")}
# verification 2, O-c (d5e2a9b94): each corrected block passes only while ITS correction1 tests pass
CORR_MAP = {"C-01 block 1": {"L-1", "L-14"}, "C-01 block 2": {"L-1"}, "C-02 block 1": {"L-16"}, "C-03 block 1": {"L-3"},
            "C-04 block 1": {"L-4"}, "C-05 block 2": {"L-5", "L-6"}, "C-06 block 1": {"L-13"}, "C-07 block 1": {"Q1"}}
want = {"C-01": 2, "C-02": 2, "C-03": 1, "C-04": 1, "C-05": 2, "C-06": 1, "C-07": 1, "B-02": 1, "B-04": 1}
t2 = []
for eid, n in want.items():
    bs = blocks(eid)
    if len(bs) != n: t2.append(f"{eid}: draft has {len(bs)} blocks, expected {n}"); continue
    for k, b in enumerate(bs):
        name = f"{eid} block {k + 1}"
        if norm(b) in t: continue
        if name in DEP_OK and name in dep: continue  # a departure of substance, confirmed by the Principal at approval
        ok = name in CORR_MAP and CORR_MAP[name] <= _passed
        if name in dep and ok: continue  # corrected after review: its own correction1 tests pass
        t2.append(f"{name} missing" + ("" if name in dep else " and no departure recorded") + ("" if ok else "; no passing correction1 test mapped to it"))
b3, b5 = blocks("B-03"), blocks("B-05")
t3 = [f"{e} present" for e, b in (("B-03", b3), ("B-05", b5)) if b and norm(b[0]) in t]
body16 = v16.splitlines()  # whole file, header table included (verification L-2, 6b206a2c0)
lines17 = set(t.splitlines())
ALLOWED = ("0. Principles and concerns", "- **The window**", "3. **Reports**", "     1. **Change record**", "   - severity: critical",
           "  - per source, its highest **text similarity**", "   - *(v1.6: RQ-07, RQ-10)* *(corrected 2026-12-02T23:07:18Z)*",
           "    - **severity**:", "| — | — | *(none yet)* | — |", "| `RULEBOOK-v1.5.md` |", "| `RULEBOOK-v1.6-DRAFT-OPEN-ISSUES.md` |",
           "| `RULEBOOK-v1.6-REVIEWER-INSTRUCTIONS-PROPOSED-AMENDMENTS.md` |",
           "# Rulebook", "| Status |", "| Replaces |", "| Structure |", "The Principal's later decisions are of",
           "| `window_status.py` |", "| **Operational decision** |", "    - **location**", "    - **detected by**")
changed = [l for l in body16 if l.strip() and l not in lines17]
t4 = [c[:60] for c in changed if not c.startswith(ALLOWED)]
h16 = re.findall(r"^#{2,3} .*$", v16, re.M); h17 = re.findall(r"^#{2,3} .*$", t.split("\n## Departures from the draft", 1)[0], re.M)
t5 = [] if h16 == h17 else [f"headings differ: {[h for h in h16 if h not in h17][:3]} / {[h for h in h17 if h not in h16][:3]}"]
w = next((l for l in t.splitlines() if l.startswith("- **The window**")), "")
t6 = [s for s in ("broken", "new baseline", "2026-12-04T11:25:57Z") if s not in (re.search(r"\*\*\[P5\] for the v1\.7 transition\*\*.*", t) or [""])[0]]
t6 += [] if ("at most **5**, within **about 4,000 lines**" in w and "X-7" in w) else ["§3 window: v1.6 limits as standing, X-7 named"]
R = [("T1", t1, "header"), ("T2", t2, "decided changes in the text"), ("T3", t3, "decided-out text absent"),
     ("T4", t4, f"v1.6 kept ({len(changed)} lines rewritten)"), ("T5", t5, "section headings"), ("T6", t6, "[P5] and the window")]
for c, dd, l in R: print(("PASS " if not dd else "FAIL ") + c + " " + l + ("" if not dd else f" ({dd})"))
f = [c for c, dd, _ in R if dd]; print("\nall checks pass" if not f else f"\n{len(f)} failing: {', '.join(f)}"); sys.exit(1 if f else 0)
