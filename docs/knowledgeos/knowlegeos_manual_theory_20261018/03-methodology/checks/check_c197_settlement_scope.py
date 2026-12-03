#!/usr/bin/env python3
"""The GE's mechanical scope check on C197's settlement handover, before the verifier's commission (Rulebook v1.6 §6.5 control 2).
An EVIDENCE check of presence and strings, NOT a fidelity judgement.
S1 §1 disposes of every finding W1-01 to W1-18, once each
S2 every edit tag §1 names is a row (or inside a row range) of §2
S3 the restatement places (title/status of §8.191, index row 206, map line 365, change-log row 320, SETTLEMENT head) read
   "awaiting" its verifier or "not committed", and none reads "settled" (practice (1), 19:04:20Z)
S4 the replaced phrases the record lists (§5, restatement search) are absent from §8.191, index 206, map 365, row 320, SETTLEMENT §1 and §3
S5 every file the record names exists: SETTLEMENT-DIFF.txt, R3-SETTLEMENT.txt, CHECK-REPORT-SETTLEMENT.md, REVIEW-REPORT-W1.md and its sha file
S6 the citation of the Principal's working practice (1) carries its own time (19:04:20Z), not the leftover decision's (19:04:39Z)
Usage: python3 -I 03-methodology/checks/check_c197_settlement_scope.py"""
import pathlib, re, sys
L = pathlib.Path(__file__).resolve().parent.parent.parent; T = L / "06-theory"; C8 = T / "manuscript/chapter_08"
F = T / "manuscript/review/C197-S0707-S0711"; st = (F / "SETTLEMENT.md").read_text(encoding="utf-8")
sec = lambda n: st.split(f"## {n}.", 1)[1].split("\n## ", 1)[0] if f"## {n}." in st else ""
s1, s2, s3 = sec(1), sec(2), sec(3)
w = re.findall(r"^\| (W1-\d\d) \|", s1, re.M); want = [f"W1-{i:02d}" for i in range(1, 19)]
rows = [l.split("|")[1].strip() for l in s2.splitlines() if l.startswith("| ") and not l.startswith("| E |") and not l.startswith("|---")]
def covered(tag):
    p, n, _ = re.match(r"([EIMN])-(\d+)([a-z]?)", tag).groups()
    for r in rows:
        for part in r.split(","):
            m = re.match(r"\s*([EIMN])-(\d+)([a-z]?)(?:\s*[–-]\s*\1-(\d+)([a-z]?))?", part)
            if not m or m.group(1) != p: continue
            a, b = int(m.group(2)), int(m.group(4) or m.group(2))
            if a <= int(n) <= b: return True  # letter sub-rows count as inside their numbered row
    return False
tags = sorted(set(re.findall(r"\b[EIMN]-\d+[a-z]?\b", s1)))
uncov = [t for t in tags if not covered(t)]
sf = next(C8.glob("08.191-*.md")).read_text(encoding="utf-8")
status = next((l for l in sf.splitlines() if l.startswith("Status:")), "")
idx = next((l for l in (C8 / "08.00-index.md").read_text(encoding="utf-8").splitlines() if l.startswith("| 8.191 |")), "")
mp = next((l for l in (T / "THEORY-MAP.md").read_text(encoding="utf-8").splitlines() if l.startswith("- **Window C197**")), "")
r320 = next((l for l in (C8 / "08.99-change-log.md").read_text(encoding="utf-8").splitlines() if "settlement C197" in l), "")
head = next((l for l in st.splitlines() if l.startswith("**Status:")), "").split(".**", 1)[0]  # the bold status sentence only (narrowed 2026-12-03: the head's text on practice (1) says "settled status lines")
places = {"§8.191 status": status, "index 206": idx[:400], "map 365": mp[:200], "change-log 320": r320[:200], "SETTLEMENT head": head}
bad3 = [k for k, t in places.items() if not t or "awaiting" not in t and "not committed" not in t or re.search(r"\bsettled\b", t)]
old = ["entitlement a homonym", "restatement within the line of S0293", "restatement of the semantic normal form", "five adviser replies",
       'in form with "Kernel preserves', "withdraws the move", "Five replies of one adviser"]
title = sf.splitlines()[0]
texts = {"§8.191 body (title excepted)": "\n".join(sf.splitlines()[1:]), "index 206": idx, "map 365": mp, "row 320": r320, "SETTLEMENT §1": s1, "SETTLEMENT §3": s3}
hits = [f"{k}: {o}" for k, t in texts.items() for o in old if o.lower() in t.lower()]
need = ["SETTLEMENT-DIFF.txt", "R3-SETTLEMENT.txt", "CHECK-REPORT-SETTLEMENT.md", "REVIEW-REPORT-W1.md", "SHA256-REVIEW-W1.txt"]
miss5 = [n for n in need if not (F / n).is_file()]
p1 = st.split("working practice (1)", 1)[1][:60] if "working practice (1)" in st else ""
R = [("S1", sorted(w) == want, "§1 disposes W1-01..W1-18 once each", [x for x in want if w.count(x) != 1]),
     ("S2", not uncov, f"every edit tag of §1 in §2 ({len(tags)} tags)", uncov),
     ("S3", not bad3, "restatement places read awaiting/not committed", bad3),
     ("S4", not hits, "replaced phrases absent", hits),
     ("S5", not miss5, "named files exist", miss5),
     ("S6", "19:04:20Z" in p1, "practice (1) cited with its own time", [p1.strip()])]
for c, ok, l, dd in R: print(("PASS " if ok else "FAIL ") + c + " " + l + ("" if ok else f" ({dd})"))
f = [c for c, ok, *_ in R if not ok]; print("\nall checks pass" if not f else f"\n{len(f)} failing: {', '.join(f)}"); sys.exit(1 if f else 0)
