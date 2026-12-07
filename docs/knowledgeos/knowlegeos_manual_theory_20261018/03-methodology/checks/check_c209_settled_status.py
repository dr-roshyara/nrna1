#!/usr/bin/env python3
"""The GE's check on C209's settled status lines, written before them (practice (1): written only in the settlement commit).
Pattern: check_c208_settled_status.py, under Rulebook v1.7 (one verifier, on Sonnet; no V2).
S1 SETTLEMENT head: "Status: settled", V1 (sha256 bcd1bac2…) with 33 faithful / 9 faithful in part / 0 not faithful, V1's
   fixes applied in its exact wording, the GE's string check (check_c209_v1_fixes.py), practice (1) cited
   "(issued by 2026-12-03T19:04:20Z"; no "awaiting" and no "not committed"
S2 §8.203's status line, the index row of §8.203, map line 377 and change-log row(s) "C209": settled; none still reads "awaiting"
   or "not committed"; the section's status line names VERIFIER-REPORT-V1.md
S3 the GE's string check of V1's fixes still passes
S4 SETTLEMENT §7 records V1's own deviations (V1's report §8: a command beginning with `cd`; loops or a variable that did
   nothing; index lookups by regex, not fixed string)
S5 SETTLEMENT records V1's observations given without a fix, each on a line naming V1 and "observation": §7 item 7 omitting the
   "similarity" row; the one-sided reason for replacing §9.18 L111; map L411 not mentioned in §4
S6 SETTLEMENT records whether V1's optional fixes F7, F8, F9, F10, F11 and F13 were applied
S7 SETTLEMENT §7 records the Professor's piped first commit attempt of the settlement
Usage: python3 -I 03-methodology/checks/check_c209_settled_status.py"""
import pathlib, subprocess, sys
L = pathlib.Path(__file__).resolve().parent.parent.parent; T = L / "06-theory"; C8 = T / "manuscript/chapter_08"
F = T / "manuscript/review/C209-S0779-S0783"; st = (F / "SETTLEMENT.md").read_text(encoding="utf-8")
head = next((l for l in st.splitlines() if l.startswith("**Status")), "")
need = ["**Status: settled**", "bcd1bac2", "33 faithful", "9 faithful in part", "0 not faithful",
        "check_c209_v1_fixes.py", "(issued by 2026-12-03T19:04:20Z"]
s1 = [n for n in need if n not in head] + [b for b in ("awaiting", "not committed") if b in head]
S = C8 / "08.203-proposition-equality-kept-from-assertion-equality-conflict-not-contradiction-update-not-overwrite-and-a-knowledge-state-that-contains-its-own-history.md"
sf = S.read_text(encoding="utf-8").splitlines()
first = lambda p, pre: next((l for l in p.read_text(encoding="utf-8").splitlines() if l.startswith(pre)), "")
places = {"§8.203 status": next((l for l in sf if l.startswith("Status:")), ""),
          "index row": first(C8 / "08.00-index.md", "| 8.203 |"), "map 377": first(T / "THEORY-MAP.md", "- **Window C209**"),
          "change log": "\n".join(l for l in (C8 / "08.99-change-log.md").read_text(encoding="utf-8").splitlines() if "C209" in l)}
s2 = []
for k, t in places.items():
    if "settled" not in t: s2.append(f"{k}: no 'settled'")
    for b in ("awaiting", "not committed"):
        if b in t: s2.append(f"{k}: still '{b}'")
s2 += [f"§8.203 status: lacks {n}" for n in ("VERIFIER-REPORT-V1.md",) if n not in places["§8.203 status"]]
s3 = subprocess.run(["python3", "-I", str(L / "03-methodology/checks/check_c209_v1_fixes.py")], capture_output=True).returncode == 0
s7t = st.split("## 7.", 1)[1].split("\n## ", 1)[0] if "## 7." in st else ""
v = s7t.split("V1", 1)[1] if "V1" in s7t else ""
s4 = "cd" in v and "loop" in v and "regex" in v
ln = [l for l in st.splitlines() if "V1" in l and "observation" in l]
s5 = all(any(x in l for l in ln) for x in ("similarity", "L111", "L411"))
s6 = all(x in st for x in ("F7", "F8", "F9", "F10", "F11", "F13"))
s7 = "pipe" in s7t
R = [("S1", not s1, "SETTLEMENT head", s1), ("S2", not s2, "status lines settled", s2), ("S3", s3, "V1 fix strings still pass", []),
     ("S4", s4, "§7 records V1's own deviations", []), ("S5", s5, "V1's observations without a fix recorded", []),
     ("S6", s6, "optional fixes recorded", []), ("S7", s7, "§7 records the piped first commit attempt", [])]
for c, ok, l, dd in R: print(("PASS " if ok else "FAIL ") + c + " " + l + ("" if ok else f" ({dd})"))
f = [c for c, ok, *_ in R if not ok]; print("\nall checks pass" if not f else f"\n{len(f)} failing: {', '.join(f)}"); sys.exit(1 if f else 0)
