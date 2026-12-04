#!/usr/bin/env python3
"""Check for the fourth correction of the v1.7 candidate, written before it: NV-1..NV-6 of RULEBOOK-v1.7-VERIFICATION-3.md
(sha256 e4f9c8e9..., d7945c558), applied in the verifier's exact wording by the Principal's decision 2026-12-04T12:16:03Z
(no fourth verifier). One string test per defect. The GE adds only what keeps the marks defined (the "verification 3" mark, as ND-9
taught) and the status after the third verification (NV-6), each stated in the test.
Usage: python3 -I 03-methodology/checks/check_rulebook_v17_correction4.py"""
import pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent
t = (M / "RULEBOOK-v1.7.md").read_text(encoding="utf-8")
rule = t.split("\n## Departures from the draft", 1)[0]
dep = (re.search(r"^## Departures from the draft.*", t, re.M | re.S) or [""])[0] or (re.search(r"^## Addendum 2026-12-04T12:26:51Z.*?(?=^## Addendum|\Z)", (M / "PRINCIPAL-DECISION-RECORD-RULES-20261018.md").read_text(encoding="utf-8"), re.M | re.S) or [""])[0]  # after approval (12:26:51Z) the Departures section lives in the approval record
line = lambda pre, s=rule: next((l for l in s.splitlines() if l.startswith(pre)), "")
head = rule.split("\n## ", 1)[0]
r0736 = line("| 2026-12-04T07:36:55Z |"); sod = line("| **Standing operational decision** |"); sev = line("   - severity: critical")
marks = line("| Status marks (v1.7) |", head); stat = line("| Status |", head)
o4 = next((l for l in dep.splitlines() if l.startswith("- **Open for the Principal at approval")), "")
T = {
 "NV-1": (r0736, ["an exception to §7's first bullet's allowed-list clause only (\"Only files on the corpus allowed list are read\"; \"a file not on the list is never opened\"), for the Professor's check of a source on an excluded list (decided 2026-12-04T07:36:55Z); the rest of §7, including sealed and hold-out material and the ban on corpus text to any outside service, stands"],
          ["an exception to §7's first bullet for sources on an excluded list only"]),
 "NV-2": (sod, ["; where it states an exception to a rule, the exception binds as listed here and the rule otherwise stands"], []),
 "NV-3": (sev, ["until A6 is in force, severity follows `REVIEWER-INSTRUCTIONS.md` without A6, as it stood before v1.7's synchronisation"], ["until then severity follows"]),
 "NV-4": (marks, ["**(corrected after verification 2 ND-n, D-L14, D-L23, O-x)** under `RULEBOOK-v1.7-VERIFICATION-2.md` (D-L14 and D-L23: its Task 3 entries L-14/T-18 and L-23, as correction report 3 labels them)",
                  "**(corrected after verification 3 NV-n)**"], []),  # the second string: the GE's addition, so the new marks are defined
 "NV-5": (o4, ["v1.6's \"proposed A7\" phrases (§6.4 twice; §10 four times: twice in coded measurements, twice in detected by)"], ["(§6.4 twice, §10 twice)"]),
 "NV-6": (stat, ["go to a third verifier and, once the candidate passes, to the Principal for approval", "2026-12-04T12:16:03Z"], []),  # the decision cited: the GE's status addition
}
fails = []
for k, (part, must, mustnot) in T.items():
    miss = [s[:50] for s in must if s not in part]; bad = [s[:50] for s in mustnot if s in part]
    if not part: miss = ["(part not found)"]
    print(("PASS " if not (miss or bad) else "FAIL ") + k + ("" if not (miss or bad) else f" (missing {miss}; present {bad})"))
    if miss or bad: fails.append(k)
print("\nall checks pass" if not fails else f"\n{len(fails)} failing"); sys.exit(1 if fails else 0)
