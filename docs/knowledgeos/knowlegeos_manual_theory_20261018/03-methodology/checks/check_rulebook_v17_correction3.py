#!/usr/bin/env python3
"""Check for the third correction of the v1.7 candidate, written before it: the second verifier's report
RULEBOOK-v1.7-VERIFICATION-2.md (sha256 59a0231ba306970429b32663fbef128245a0b4b316aa112cf1476ff0a6dbff75, d5e2a9b94), under the
decision 2026-12-04T11:43:59Z. One test per new defect ND-1..ND-10, per departure fix (D-L14, D-L23) and per observation acted on
(O-a: the A7 wording listed for the Principal; O-b: the correction record named). O-c is tested by the text check's T2 mapping.
Usage: python3 -I 03-methodology/checks/check_rulebook_v17_correction3.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
t = (M / "RULEBOOK-v1.7.md").read_text(encoding="utf-8")
rule = t.split("\n## Departures from the draft", 1)[0]
dep = (re.search(r"^## Departures from the draft.*", t, re.M | re.S) or [""])[0] or (re.search(r"^## Addendum 2026-12-04T12:26:51Z.*?(?=^## Addendum|\Z)", (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8"), re.M | re.S) or [""])[0]  # after approval (12:26:51Z) the Departures section lives in the approval record
line = lambda pre, s=rule: next((l for l in s.splitlines() if l.startswith(pre)), "")
head = rule.split("\n## ", 1)[0]
home = line("- **One home per claim**"); sev = line("   - severity: critical"); sev10 = line("    - **severity**:")
loc = line("    - **location**"); r0736 = line("| 2026-12-04T07:36:55Z |"); r1033 = line("| 2026-12-04T10:33:02Z |")
sod = line("| **Standing operational decision** |"); kinds_rows = [l for l in rule.splitlines() if re.match(r"^\| 2026-12-04T0\d:\d\d:\d\dZ \|", l)]
ccc = line("| `claim_copies_check.py` |"); marks = line("| Status marks (v1.7) |", head); stat = line("| Status |", head)
dl14 = next((l for l in dep.splitlines() if l.startswith("- **L-14/T-18**")), ""); dl23 = next((l for l in dep.splitlines() if l.startswith("- **L-23**")), "")
ital = next((l for l in dep.splitlines() if l.startswith("*Not rule text")), "")
T = {
 "ND-1": (r0736, ["an exception to §7's first bullet's allowed-list clause only", "the rest of §7"], []),  # superseded by verification 3 NV-1 (d7945c558; decision 12:16:03Z)
 "ND-2": (home, ["except where §6.5's change record requires before and after"], []),
 "ND-3": (sev, ["without A6, as it stood before v1.7's synchronisation"], ["follows `REVIEWER-INSTRUCTIONS.md` as it stands"]),
 "ND-4": (sev + sev10, ["is a condition of A6's activation (decided 2026-12-04T11:43:59Z)"], ["which requires its test", "reported to the Principal"]),
 "ND-5": (r1033, ["judged case by case by analogy with §6 item 6", "until V17-18 is decided", "B-05"], ["is minor by analogy"]),
 "ND-6a": (sod, ["not rule text", "only by the Principal's decision"], ["as for an interpretation"]),
 "ND-6b": ("\n".join(kinds_rows), ["| Standing operational decision |"], ["Operational decision (standing)"]),
 "ND-7": (ccc, ["its use changes only by an amendment (§13) after its acceptance test (§4)"], ["advisory until its acceptance test"]),
 "ND-8": (loc, ["every findings-based series is broken at v1.7, §13 [P5]"], ["the location series is broken"]),
 "ND-9": (marks, ["L-n, T-n, N-n, O-n"], []),
 "ND-10": (stat, ["`6b206a2c0`: not yet passing", "RULEBOOK-v1.7-VERIFICATION-2.md"], []),
 "D-L14": (dl14, [".4 (open questions) is reviewed as section text like .2", "arguably the better one"], [".4 is commentary", "judged this the better text"]),
 "D-L23": (dl23, ["`CONSOLIDATION-BRIEF-TEMPLATE.md`", "at synchronisation"], []),
 "O-a": (dep, ["\"proposed A7\"", "A7's date", "the Principal decides"], []),  # superseded by verification 3 NV-5 (d7945c558; decision 12:16:03Z)
 "O-b": (ital, ["approval record"], ["moves to the correction record"]),
}
fails = []
for k, (part, must, mustnot) in T.items():
    miss = [s[:50] for s in must if s not in part]; bad = [s[:50] for s in mustnot if s in part]
    if not part: miss = ["(part not found)"]
    print(("PASS " if not (miss or bad) else "FAIL ") + k + ("" if not (miss or bad) else f" (missing {miss}; present {bad})"))
    if miss or bad: fails.append(k)
print("\nall checks pass" if not fails else f"\n{len(fails)} failing"); sys.exit(1 if fails else 0)
