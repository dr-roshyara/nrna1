#!/usr/bin/env python3
"""The GE's check on C207's settled status lines, written before them (practice (1): written only in the settlement commit).
Pattern: check_c206_settled_status.py, under Rulebook v1.7 (one verifier, on Sonnet; no V2).
S1 SETTLEMENT head: "Status: settled", V1 (sha256 7518ac9a…) with 39 faithful / 9 faithful in part / 0 not faithful, V1's
   fixes applied in its exact wording, the GE's string check (check_c207_v1_fixes.py), practice (1) cited
   "(issued by 2026-12-03T19:04:20Z"; no "awaiting" and no "not committed"
S2 §8.201's status line, the index row of §8.201, map line 375 and change-log row(s) "C207": settled; none still reads "awaiting"
   or "not committed"; the section's status line names VERIFIER-REPORT-V1.md
S3 the GE's string check of V1's fixes still passes
S4 SETTLEMENT §7 records V1's own deviations (V1's report §8: two commands beginning with a shell variable assignment, refused)
S5 SETTLEMENT records V1's two "not supported" dispositions (§3 S0768 #14; §7(c)'s bounds) and their resolution by F10 and F9
S6 SETTLEMENT records whether V1's optional fixes F11-F16, F14b and F14c were applied, and V1's open reliance point on
   W1-12's "rule (A)"
S7 SETTLEMENT §7 cites the Principal's decision of 2026-12-06T05:00:02Z on the name REVIEW-W1.md
Usage: python3 -I 03-methodology/checks/check_c207_settled_status.py"""
import pathlib, subprocess, sys
L = pathlib.Path(__file__).resolve().parent.parent.parent; T = L / "06-theory"; C8 = T / "manuscript/chapter_08"
F = T / "manuscript/review/C207-S0768-S0773"; st = (F / "SETTLEMENT.md").read_text(encoding="utf-8")
head = next((l for l in st.splitlines() if l.startswith("**Status")), "")
need = ["**Status: settled**", "7518ac9a", "39 faithful", "9 faithful in part", "0 not faithful",
        "check_c207_v1_fixes.py", "(issued by 2026-12-03T19:04:20Z"]
s1 = [n for n in need if n not in head] + [b for b in ("awaiting", "not committed") if b in head]
S = C8 / "08.201-a-dimension-a-semantic-axis-dimensions-reconstructed-from-intent-parsing-not-knowledge-and-semantic-reconstruction-owned-with-replaceable-parsers.md"
sf = S.read_text(encoding="utf-8").splitlines()
first = lambda p, pre: next((l for l in p.read_text(encoding="utf-8").splitlines() if l.startswith(pre)), "")
places = {"§8.201 status": next((l for l in sf if l.startswith("Status:")), ""),
          "index row": first(C8 / "08.00-index.md", "| 8.201 |"), "map 375": first(T / "THEORY-MAP.md", "- **Window C207**"),
          "change log": "\n".join(l for l in (C8 / "08.99-change-log.md").read_text(encoding="utf-8").splitlines() if "C207" in l)}
s2 = []
for k, t in places.items():
    if "settled" not in t: s2.append(f"{k}: no 'settled'")
    for b in ("awaiting", "not committed"):
        if b in t: s2.append(f"{k}: still '{b}'")
s2 += [f"§8.201 status: lacks {n}" for n in ("VERIFIER-REPORT-V1.md",) if n not in places["§8.201 status"]]
s3 = subprocess.run(["python3", "-I", str(L / "03-methodology/checks/check_c207_v1_fixes.py")], capture_output=True).returncode == 0
s7t = st.split("## 7.", 1)[1].split("\n## ", 1)[0] if "## 7." in st else ""
v = s7t.split("V1", 1)[1] if "V1" in s7t else ""
s4 = "shell variable" in v and "refused" in v
s5 = "not supported" in st and "F9" in st and "F10" in st
s6 = all(x in st for x in ("F11", "F12", "F13", "F14", "F14b", "F14c", "F15", "F16", "rule (A)"))
s7 = "2026-12-06T05:00:02Z" in s7t and "REVIEW-W1.md" in s7t
R = [("S1", not s1, "SETTLEMENT head", s1), ("S2", not s2, "status lines settled", s2), ("S3", s3, "V1 fix strings still pass", []),
     ("S4", s4, "§7 records V1's own deviations", []), ("S5", s5, "V1's not-supported dispositions and their resolution recorded", []),
     ("S6", s6, "optional fixes and the rule (A) point recorded", []), ("S7", s7, "§7 cites the 05:00:02Z decision on the report name", [])]
for c, ok, l, dd in R: print(("PASS " if ok else "FAIL ") + c + " " + l + ("" if ok else f" ({dd})"))
f = [c for c, ok, *_ in R if not ok]; print("\nall checks pass" if not f else f"\n{len(f)} failing: {', '.join(f)}"); sys.exit(1 if f else 0)
