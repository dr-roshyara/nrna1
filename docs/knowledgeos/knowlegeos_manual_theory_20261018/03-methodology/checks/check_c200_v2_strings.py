#!/usr/bin/env python3
"""The GE's string check on C200's fixes after V2 (VERIFIER-REPORT-V2.md, sha256 ae3b4d66…, 719f6c046), WRITTEN BEFORE THE FIXES
(standing default, the Principal's decision 2026-12-04T07:15:22Z: V2 found nothing not faithful and gave exact wording for every
in-part row; the Professor applies it if accepted; the GE string-checks first). An EVIDENCE check of exact strings, NOT a fidelity
judgement. Expected strings are V2's exact fixes, fixed in the committed report. For C-1, V2's fix that keeps "four" is expected;
V2's alternative (a fifth span in part) would change the claim and go to the Principal, so it is not expected here.
V1 V2's fixes present where V2 names them (X-05, X-10, X-26, X-27; restatements 1-6; C-1)
V2 replaced wordings absent   V3 every V2 fix row (Y-nn) in SETTLEMENT names its origin, at least 11 rows
Usage: python3 -I 03-methodology/checks/check_c200_v2_strings.py"""
import pathlib, re, sys
L = pathlib.Path(__file__).resolve().parent.parent.parent; T = L / "06-theory"; C8 = T / "manuscript/chapter_08"
F = T / "manuscript/review/C200-S0721-S0723"; st = (F / "SETTLEMENT.md").read_text(encoding="utf-8")
sec = lambda n: st.split(f"## {n}.", 1)[1].split("\n## ", 1)[0] if f"## {n}." in st else ""
sf = next(C8.glob("08.194-*.md")).read_text(encoding="utf-8")
wn = (F / "WINDOW-NOTES.md").read_text(encoding="utf-8")
line = lambda pre: next((l for l in sf.splitlines() if l.startswith(pre)), "")
c2h, c3h = line("**C2."), line("**C3.")
fix = [
 ("X-05 .1 item 6", sf, "one then proposes to count the dimensions assessed, and the other defines it as whether the space has been tried"),
 ("X-10 C1 citations", sf, "holds the boxed distinction and the opening of the no-evidence case (L461–466; the case runs to L475),"),
 ("X-26 §1 intro", sec(1), "(the coverage point on who discovers dimensions not found at the lines W1 gave, S0721 L20–21, L32 and S0723 L8, L18, which hold blank or formula-markup lines; located by the Professor at S0721 L1474 and S0723 L380–382)"),
 ("X-27 §7 head", sec(7), "**The Professor, before the draft** (2026-12-04T06:46Z, preparing to start S0723, the previous session; *after V1, X-27*)"),
 ("X-27 §7 records", sec(7), "recorded at the time in WINDOW-NOTES and STAGE-EVENTS (06:46:03Z), both marking it \"to be reported to the GE\"; no finding or claim relies on it."),
 ("restatement 1, .4", sf, "C1, E9's and E10's spans \"in part\" (two of the four):"),
 ("restatement 2, .4", sf, "both tie completeness to a defined universe (S0721 L1421; S0723 L1210), but S0721's proposed measure counts assessed dimensions (L1407–1415) while S0723 sets Coverage apart from Completeness (L940) and calls completeness an effort (L1156), so they are not shown to be one;"),
 ("restatement 3, C2 header", c2h, "S0721's proposed bounded completeness measure (\"we might measure\", L1407)"),
 ("restatement 4, C3 header", c3h, "against S0721's Coverage(K, U), proposed as its completeness measure (C2)"),
 ("restatement 5, §1 W1-14", sec(1), "\"four in part\" (three at settlement; CON-0082's L449–466 added after V1, X-09, X-10)"),
 ("restatement 6, WINDOW-NOTES", wn, "*(Later, at settlement and after V1: four spans are recorded in part, CON-0082's \"S0721 L449-466\" and CON-0083's \"L138\" added (W1-14; X-09, X-10); see §8.194 C1 and .4. Kept as written at the draft.)*"),
 ("C-1 C1 citations", sf, "NO_EVIDENCE ≠ INVALID_EVIDENCE at L454–456 inside L449–456, §5.4 C4's anchor for the candidate's name (the sentence after it, raw evidence not empty and only the valid evidence empty, is at L484–490 and carries no pointer of its own);"),
]
miss = [k for k, t, s in fix if s not in t]
old = [("§8.194 .1", sf, "one then counts the dimensions assessed, and the other asks only whether the space has been tried"),
       ("§8.194 C1", sf, "holds the boxed distinction and the no-evidence case,"),
       ("SETTLEMENT §1", sec(1), "located by the Professor at S0721 L1474 and S0723 L380–382; W1 gave S0721 L20–21, L32, S0723 L8, L18)"),
       ("§8.194 .4", sf, "C1, the two spans \"in part\":"),
       ("§8.194 .4", sf, "the numerators differ (assessed dimensions, coverage of the state)"),
       ("§8.194 C2 header", c2h, "S0721's bounded completeness measure"),
       ("§8.194 C3 header", c3h, "against S0721's Coverage(K, U) as its completeness measure (C2)"),
       ("§8.194 C1", sf, "NO_EVIDENCE ≠ INVALID_EVIDENCE at L454–456 inside L449–456;")]
hits = [f"{k}: {o}" for k, t, o in old if o in t]
rows = [l for l in st.splitlines() if re.match(r"^\| Y-\d", l)]
noorig = [l.split("|")[1].strip() for l in rows if not l.rstrip().rstrip("|").split("|")[-1].strip()]
R = [("V1", not miss, f"V2's fixes present ({len(fix)})", miss), ("V2", not hits, "replaced wordings absent", hits),
     ("V3", len(rows) >= 11 and not noorig, f"every V2 fix row names its origin ({len(rows)} rows)", noorig or [f"{len(rows)} rows"])]
for c, ok, l, dd in R: print(("PASS " if ok else "FAIL ") + c + " " + l + ("" if ok else f" ({dd})"))
f = [c for c, ok, *_ in R if not ok]; print("\nall checks pass" if not f else f"\n{len(f)} failing: {', '.join(f)}"); sys.exit(1 if f else 0)
