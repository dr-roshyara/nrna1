#!/usr/bin/env python3
"""Check for the record (written before it) of the Principal's message received 2026-12-04T18:03:40Z: C201's git-history deviation
accepted as recorded.
B1 an addendum headed 2026-12-04T18:03:40Z naming C201 and the git-history deviation, quoting the message verbatim (with its "(a)")
B2 what it decides: the three git log commands as the Professor reported them, accepted as recorded (STAGE-EVENTS deviation and stop
   rows); the Professor resumes and dispatches W1 with BRIEF-W1-STEP1.md; the step-1 reviewer confirms §8.195 relies on nothing from
   git; draft commit 4f1dfeff6; a one-case exception: §3 stop (d), §6 item 6 and A1 (ruling 2026-11-02T02:56:29Z) unchanged
B3 what it does not decide: any change to the stop list or A1; any future git-history deviation
Usage: python3 -I 03-methodology/checks/check_c201_git_deviation_decision.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
d = (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8")
m = re.search(r"^## Addendum 2026-12-04T18:03:40Z(.*?)$(.*?)(?=^## |\Z)", d, re.M | re.S)
h, a = (m.group(1), m.group(0)) if m else ("", "")
msg = '(a) "Accept C201\'s git-history deviation as recorded; the Professor resumes and dispatches W1; the reviewer confirms §8.195 relies on nothing from git."'
b1 = ([s for s in ("C201", "git-history") if s not in h] + ([] if msg in a else ["message verbatim"])) if m else ["addendum not found"]
b2 = [s for s in ("three", "STAGE-EVENTS", "W1", "BRIEF-W1-STEP1.md", "relies on nothing from git", "4f1dfeff6", "one-case exception", "stop (d)", "§6 item 6", "A1", "2026-11-02T02:56:29Z", "unchanged") if s not in a]
b3 = [s for s in ("does not decide", "stop list", "future") if s not in a]
R = [("B1", b1, "addendum, heading, message verbatim"), ("B2", b2, "what it decides"), ("B3", b3, "what it does not decide")]
for c, x, l in R: print(("PASS " if not x else "FAIL ") + c + " " + l + ("" if not x else f" ({x})"))
f = [c for c, x, _ in R if x]; print("\nall checks pass" if not f else f"\n{len(f)} failing"); sys.exit(1 if f else 0)
