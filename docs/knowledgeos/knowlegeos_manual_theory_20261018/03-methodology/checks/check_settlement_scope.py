#!/usr/bin/env python3
"""The GE's mechanical scope check on a window's settlement handover, before the verifier's commission (Rulebook v1.6 §6.5 control 2).
Generalises check_c197_settlement_scope.py (S1–S3, S5, S6); the window-specific search for replaced phrases (S4) stays with the
Professor's restatement search, whose result the record states. An EVIDENCE check, NOT a fidelity judgement.
S1 §1 disposes of every finding W1-01..W1-<n>, once each   S2 every edit tag §1 names is a row (or inside a row range) of §2
S3 the status places (section status, index row, map line, change-log row, SETTLEMENT head's status sentence) read awaiting / not
   committed, none "settled"   S5 the files the record relies on exist   S6 working practice (1) cited with its own time, 19:04:20Z
Usage: python3 -I 03-methodology/checks/check_settlement_scope.py <review folder> <section, e.g. 8.192> <findings, e.g. 19>"""
import pathlib, re, sys
L = pathlib.Path(__file__).resolve().parent.parent.parent; T = L / "06-theory"; C8 = T / "manuscript/chapter_08"
fold, secn, n = sys.argv[1], sys.argv[2], int(sys.argv[3]); win = fold.split("-")[0]
F = T / "manuscript/review" / fold; st = (F / "SETTLEMENT.md").read_text(encoding="utf-8")
sec = lambda k: st.split(f"## {k}.", 1)[1].split("\n## ", 1)[0] if f"## {k}." in st else ""
s1, s2 = sec(1), sec(2)
w = re.findall(r"^\| (W1-\d\d) \|", s1, re.M); want = [f"W1-{i:02d}" for i in range(1, n + 1)]
rows = [l.split("|")[1].strip() for l in s2.splitlines() if l.startswith("| ") and not l.startswith("| E |")]
def covered(tag):
    p, k = re.match(r"([EIMN])-(\d+)", tag).groups()
    for r in rows:
        for part in r.split(","):
            m = re.match(r"\s*([EIMN])-(\d+)[a-z]?(?:\s*[–-]\s*\1-(\d+)[a-z]?)?", part)
            if m and m.group(1) == p and int(m.group(2)) <= int(k) <= int(m.group(3) or m.group(2)): return True
    return False
tags = sorted(set(re.findall(r"\b[EIMN]-\d+[a-z]?\b", s1))); uncov = [t for t in tags if not covered(t)]
sf = next(C8.glob(f"0{secn}-*.md")).read_text(encoding="utf-8")
status = next((l for l in sf.splitlines() if l.startswith("Status:")), "")
idx = next((l for l in (C8 / "08.00-index.md").read_text(encoding="utf-8").splitlines() if l.startswith(f"| {secn} |")), "")
mp = next((l for l in (T / "THEORY-MAP.md").read_text(encoding="utf-8").splitlines() if l.startswith(f"- **Window {win}**")), "")
row = next((l for l in (C8 / "08.99-change-log.md").read_text(encoding="utf-8").splitlines() if f"settlement {win}" in l), "")
head = next((l for l in st.splitlines() if l.startswith("**Status:")), "").split(".**", 1)[0]
places = {"section status": status, "index": idx[:400], "map": mp[:200], "change-log": row[:200], "SETTLEMENT head": head}
# "settled" followed by a section sign names an earlier, settled section (e.g. "the settled §8.193"), not this window (C200)
bad3 = [k for k, t in places.items() if not t or ("awaiting" not in t and "not committed" not in t) or re.search(r"\bsettled\b(?!\s*§)", t)]
need = ["SETTLEMENT-DIFF.txt", "R3-SETTLEMENT.txt", "CHECK-REPORT-SETTLEMENT.md", "REVIEW-REPORT-W1.md", "SHA256-REVIEW-W1.txt"]
miss5 = [x for x in need if not (F / x).is_file()]
p1 = st.split("working practice (1)", 1)[1][:80] if "working practice (1)" in st else "19:04:20Z (not cited)"
R = [("S1", sorted(w) == want, f"§1 disposes W1-01..W1-{n:02d} once each", [x for x in want if w.count(x) != 1]),
     ("S2", not uncov, f"every edit tag of §1 in §2 ({len(tags)} tags)", uncov),
     ("S3", not bad3, "status places read awaiting/not committed", bad3),
     ("S5", not miss5, "named files exist", miss5), ("S6", "19:04:20Z" in p1, "practice (1) cited with its own time", [p1.strip()])]
for c, ok, l, dd in R: print(("PASS " if ok else "FAIL ") + c + " " + l + ("" if ok else f" ({dd})"))
f = [c for c, ok, *_ in R if not ok]; print("\nall checks pass" if not f else f"\n{len(f)} failing: {', '.join(f)}"); sys.exit(1 if f else 0)
