#!/usr/bin/env python3
"""Checks for the v1.6 coding validation (decision 2026-12-02T21:33:47Z, §4). Written before the validation.

Stage flags: --set (the blind set and the commission), --reports (two coder reports saved with sha256),
--result (the agreement report). Without flags, every stage is checked.
"""
import hashlib
import pathlib
import re
import sys

M = pathlib.Path(__file__).resolve().parent.parent
SRC = M.parent / "06-theory/manuscript/review/CONSOLIDATION-S0622-S0647/INTEGRATION-REPORT.md"
FIELDS = ["class", "rm_class", "rm_locus", "location", "consequence", "responsibility", "aspects", "detected_by",
          "first_detector", "severity"]
R = []
args = set(sys.argv[1:]) or {"--set", "--reports", "--result"}


def ck(cid, ok, label):
    R.append((cid, bool(ok), label))


def rd(n):
    p = M / n
    return p.read_text(encoding="utf-8") if p.exists() else ""


SET = rd("RULEBOOK-v1.6-CODING-VALIDATION-SET.md")
COM = rd("RULEBOOK-v1.6-CODING-VALIDATION-COMMISSION.md")
if "--set" in args:
    ids = re.findall(r"^\| (I\d+) \|", SET, re.M)
    src_ids = re.findall(r"^\| (I\d+) \|", SRC.read_text(encoding="utf-8"), re.M)
    ck("Q1", len(ids) == 50 and ids == src_ids[:50], "blind set: the 50 findings of table 1a, a census, in order")
    head = next((l for l in SET.split("\n") if l.startswith("| ID |")), "")
    ck("Q2", head and not any(k in head for k in ["Class", "X-3", "S/Dr", "Sub", "Role tag", "Sev"]),
       "blind set: no recorded code column (class, X-3, responsibility, place, role tag, severity)")
    ck("Q3", "**high**" not in SET and "**critical**" not in SET, "blind set: severity removed from the verdict cells")
    # Q4 compared case-sensitively ("do not open" against "Do not open"): a check defect, fixed after commit c9c22154f
    ck("Q4", COM and all(k.lower() in COM.lower() for k in ["blind", "RULEBOOK-v1.6-DRAFT.md", "REVIEWER-INSTRUCTIONS.md", "fb55ce3dc",
                                            "do not open", "INTEGRATION-REPORT", "one model family"])
       and all(f in COM for f in FIELDS),
       "commission: the rules at fb55ce3dc, every field, blind to the other coder and to the recorded codes, limits stated")
if "--reports" in args:
    for c in ("1", "2"):
        n = f"RULEBOOK-v1.6-CODING-VALIDATION-CODER-{c}"
        shaf = M / f"SHA256-{n}.txt"
        ok = (M / f"{n}.md").exists() and shaf.exists() and \
            shaf.read_text().split()[0] == hashlib.sha256((M / f"{n}.md").read_bytes()).hexdigest()
        ck(f"Q5.{c}", ok, f"coder {c} report saved verbatim; sha256 recorded and matching")
if "--result" in args:
    res = rd("RULEBOOK-v1.6-CODING-VALIDATION.md")
    ck("Q6", res and all(f in res for f in FIELDS) and "raw agreement" in res and "kappa" in res
       and "category spread" in res, "result: per field raw agreement with counts, kappa where allowed, category spread")
    ck("Q7", "before reconciliation" in res and "Reconciliation" in res, "result: agreement before reconciliation, reported apart")
    ck("Q8", "no pass threshold" in res and "not re-fitted" in res and "one model family" in res,
       "result: no threshold set by the GE; no re-fitting; model-family limit")
    ck("Q9", (M / "checks/compute_coding_agreement.py").exists(), "agreement computed by a script, rerunnable")

for cid, ok, label in R:
    print(("PASS" if ok else "FAIL"), cid, label)
f = [c for c, ok, _ in R if not ok]
print("\nall checks pass" if not f else f"\n{len(f)} failing: {', '.join(f)}")
sys.exit(1 if f else 0)
