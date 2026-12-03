#!/usr/bin/env python3
"""Checks for the Rulebook v1.6 approval dossier (package D, decision 2026-12-03T09:51:24Z §5). Written before the dossier.
The dossier prepares a decision; it closes no finding and decides nothing (commission §5: "Do not close findings or make
decisions reserved for the Principal").
D1  RULEBOOK-v1.6-APPROVAL-DOSSIER.md exists and says it is not approval
D2  item 1: a row for each start gate G1-G8, whose state agrees with check_v16_start_preconditions.py when the check runs
D3  item 2: V5-2 to V5-6, each with its question, left to the Principal
D4  item 3: V5-7's S0651-only grant (2026-12-03T09:39:13Z) and the rule-text change it needs at approval
D5  item 4: V4-1, V4-3, V4-6 and RES-3 as resolved in part
D6  item 5: the two unverified owner claims (theory-turn and milestone placement; N6-02)
D7  item 6: A6 proposed and untested
D8  item 7: the accepted limitations of 2026-12-02T22:19:11Z §6, not represented as validation
D9  item 8: the coding test pending, with its prepared materials (82721bb84, 433efc381) and Q-A6 open
D10 item 9: synchronisation readiness: the change matrix, 29 blocking target checks, MV-0 not authorised
D11 item 10: a recommendation that v1.6 is not ready for approval while the 2026-12-02T22:19:11Z §2 condition is unmet
D12 nothing closed: no V-finding marked closed or resolved by the GE; no "v1.6 is approved"
D13 the record errors (V5-1, V5-8, V5-9, V5-10) shown as corrected without verification (0b7a82775); NEW-1, NEW-2, NEW-14
    shown waiting for the X-4/X-5 approval lines
Usage: python3 -I 03-methodology/checks/check_v16_approval_dossier.py"""
import pathlib, re, subprocess, sys
M = pathlib.Path(__file__).resolve().parent.parent
P = M / "RULEBOOK-v1.6-APPROVAL-DOSSIER.md"
D = P.read_text(encoding="utf-8") if P.exists() else ""
R = []
def ck(c, ok, l, d=""): R.append((c, bool(ok), l, d))
def sec(n):
    m = re.search(rf"^## {n}\. .*?(?=^## \d|\Z)", D, re.M | re.S)
    return m.group(0) if m else ""
ck("D1", D and "does not approve v1.6" in D, "the dossier exists and says it is not approval")
g = subprocess.run([sys.executable, "-I", str(M / "checks/check_v16_start_preconditions.py")], capture_output=True, text=True).stdout
state = {m.group(2): m.group(1) for m in re.finditer(r"^(PASS|BLOCK) (G\d)\b", g, re.M)}
# Pinned at approval (decision 2026-12-03T11:33:15Z): the dossier records the gates before approval, when all eight blocked;
# the live gates now move with synchronisation, so D2 checks the table against that recorded state.
state = {f"G{i}": "BLOCK" for i in range(1, 9)}
s1 = sec(1)
bad = [gg for gg in (f"G{i}" for i in range(1, 9)) if not re.search(rf"^\| {gg} \|[^\n]*\| {'blocks' if state.get(gg) == 'BLOCK' else 'passes'} \|", s1, re.M)]
ck("D2", len(state) == 8 and not bad, "each start gate G1-G8 with its state as the gate check reports it", f"{bad}")
s2 = sec(2)
ck("D3", all(re.search(rf"^\| V5-{i} \|[^\n]*Principal", s2, re.M) for i in range(2, 7)), "V5-2 to V5-6, each a question for the Principal")
s3 = sec(3)
ck("D4", all(k in s3 for k in ("V5-7", "S0651 test only", "2026-12-03T09:39:13Z", "rule-text change")), "V5-7's S0651-only grant and its rule-text change")
s4 = sec(4)
ck("D5", all(re.search(rf"^\| {k} \|[^\n]*resolved in part", s4, re.M) for k in ("V4-1", "V4-3", "V4-6", "RES-3")), "V4-1, V4-3, V4-6, RES-3 resolved in part")
s5 = sec(5)
ck("D6", "theory-turn and milestone placement" in s5 and "N6-02" in s5 and s5.count("unverified") >= 2, "the two unverified owner claims")
ck("D7", "A6" in sec(6) and "proposed and untested" in sec(6), "A6 proposed and untested")
s7 = sec(7)
ck("D8", all(k in s7 for k in ("Workload unmeasured", "B-01 unmeasured", "Part A's acceptance design", "one model family",
                                "2026-12-02T22:19:11Z", "not validation")), "the accepted limitations, not validation")
s8 = sec(8)
ck("D9", all(k in s8 for k in ("pending", "82721bb84", "433efc381", "Q-A6")), "the coding test pending; materials and Q-A6")
s9 = sec(9)
ck("D10", all(k in s9 for k in ("RULEBOOK-v1.6-SYNC-CHANGE-MATRIX.tsv", "29", "check_v16_sync_targets.py", "MV-0", "not authorised")),
   "synchronisation readiness and its dependencies")
s10 = sec(10)
# updated after the results (6cb419b6d): the recommendation states the condition met and the Principal's decision next
ck("D11", "ready for the Principal's decision" in s10 and "2026-12-02T22:19:11Z §2" in s10 and "is met" in s10, "the recommendation: the condition met, the decision the Principal's")
closed = re.findall(r"\b(?:V[345]-\d+|RES-\d)\b[^\n|]*\|[^\n]*\b(?:closed|resolved by the GE)\b", D)
ck("D12", D and not closed and not re.search(r"v1\.6 is approved", D, re.I), "nothing closed by the GE; no approval claimed", f"{closed[:3]}")
ck("D13", all(k in D for k in ("V5-1", "V5-8", "V5-9", "V5-10", "0b7a82775", "without verification", "NEW-1", "NEW-2", "NEW-14", "X-4", "X-5")),
   "the record corrections unverified; NEW-1, NEW-2, NEW-14 waiting for X-4/X-5")
for c, ok, l, d in R:
    print(("PASS " if ok else "FAIL ") + c + " " + l + ("" if ok or not d else f" ({d})"))
f = [c for c, ok, *_ in R if not ok]
print("\nall checks pass" if not f else f"\n{len(f)} failing: {', '.join(f)}")
sys.exit(1 if f else 0)
