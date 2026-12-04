#!/usr/bin/env python3
"""Check for the first correction of the v1.7 candidate (response matrix 8a60d5102; decisions 2026-12-04T11:43:59Z), written before it.
One test per accepted matrix row (L-n; T-only rows as T-n) and per decision (Q1-Q3). Each test: strings that must be present in a named
part of RULEBOOK-v1.7.md, and strings that must be absent.
Usage: python3 -I 03-methodology/checks/check_rulebook_v17_correction1.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
t = (M / "RULEBOOK-v1.7.md").read_text(encoding="utf-8"); v16 = (M / "RULEBOOK-v1.6.md").read_text(encoding="utf-8")
rule = t.split("\n## Departures from the draft", 1)[0]
line = lambda pre: next((l for l in rule.splitlines() if l.startswith(pre)), "")
head = rule.split("\n## ", 1)[0]
p5 = line("**[P5] for the v1.7 transition**"); x6 = line("- **X-6"); x7 = line("- **X-7"); dl = line("**The direct line**")
home = line("- **One home per claim**"); ext = line("**Role extracts**"); cr = line("     1. **Change record**")
sev = line("   - severity: critical"); sev10 = line("    - **severity**:"); tab = rule.split("| Date | Kind | Change | Decision record |", 1)[-1].split("\n\n", 1)[0]
dep = (re.search(r"^## Departures from the draft.*", t, re.M | re.S) or [""])[0] or (re.search(r"^## Addendum 2026-12-04T12:26:51Z.*?(?=^## Addendum|\Z)", (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8"), re.M | re.S) or [""])[0]  # after approval (12:26:51Z) the Departures section lives in the approval record
v16marks = next(l for l in v16.splitlines() if l.startswith("| Status marks |"))
T = {
 "L-1": (cr, ["one line per copy edited", "whatever the copies check lists", "never the inventory"], ["listed by the copies check's output, not as separate rows"]),
 "L-2": (head, [v16marks, "| Status marks (v1.7) |", "in force once this rulebook is"], ["experiment until its trial reports"]),
 "L-3": (ext, ["only by the Principal's decision on X-6's measures"], ["after a trial on one window"]),
 "L-4": (x6, ["replication", "frozen", "blind", "sha256", "completeness test", "approved by the Principal", "detected by"], []),
 "L-5": (x7, ["*Runs:*", "first v1.7 consolidation", "findings per 1,000 lines", "MISSING", "while X-7 runs (§3)", "decision question"], ["as amended"]),
 "L-6": (x7, ["claim rows", "references"], []),
 "L-7": (p5, ["07:29:14Z", "07:15:22Z"], []),
 "L-8": (p5, ["second v1.7 span", "within v1.7 spans"], []),
 "L-9": (rule, ["11:43:59Z"], ["are not yet there", "is proposed there (A6"]),
 "L-13": (dl, ["Routine items are", "§3", "session log", "audit"], ["never blocks a routine step already possible"]),
 "L-14": (home, ["only by an amendment (§13) after an acceptance test", "disposition", "\"before\" text", "status and header lines"], []),
 "L-15": (rule, ["change-log rows of corrected claims"], []),
 "L-16": (cr, ["precondition, never acceptance", "stands unverified for fidelity", "taken from the change record"], []),
 "L-17": (rule, ["Synchronisation section"], []),
 "L-19": (rule, ["an outcome is any check status"], []),
 "L-20": (rule, ["history: the rulebook v1.6 replaced", "RULEBOOK-v1.7-TRACEABILITY.tsv"], ["| `RULEBOOK-v1.5.md` | record | the rulebook this one replaces on approval |"]),
 "L-21": (p5, ["never a change in quality alone", "indications of the combination only"], []),
 "L-21b": (rule, ["  - *(v1.7)*"], []),
 "L-23": (home, ["settlement commit"], []),
 "T-11": (home, ["after their Part B hand check"], []),
 "T-15": (dep, ["reverses the default"], []),
 "T-20": (sev, ["codes its findings under both rules"], ["beside the v1.6 figures"]),
 "Q1": (sev + sev10, ["11:43:59Z", "five S0651 disagreements"], []),
 "Q2": (tab, ["10:33:02Z", "07:15:22Z", "07:29:14Z", "07:36:55Z", "continues under v1.7"], ["*(none yet)*"]),
 "Q3": (x7, ["11:43:59Z", "S0724"], []),
}
fails = []
for k, (part, must, mustnot) in T.items():
    miss = [s[:50] for s in must if s not in part]; bad = [s[:50] for s in mustnot if s in part]
    if not part: miss = ["(part not found)"]
    print(("PASS " if not (miss or bad) else "FAIL ") + k + ("" if not (miss or bad) else f" (missing {miss}; present {bad})"))
    if miss or bad: fails.append(k)
print("\nall checks pass" if not fails else f"\n{len(fails)} failing"); sys.exit(1 if fails else 0)
