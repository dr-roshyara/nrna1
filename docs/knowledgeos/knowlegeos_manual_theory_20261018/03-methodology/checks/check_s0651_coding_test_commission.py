#!/usr/bin/env python3
"""Checks for the S0651 coding-test commission draft (decision 2026-12-03T09:51:24Z, package A, with the GE's amendments;
decisions 2026-12-02T22:19:11Z §2, 2026-12-02T23:07:18Z Decision 1 §3, 2026-12-03T08:04:21Z item 4, 2026-12-03T09:34:38Z,
2026-12-03T09:39:13Z item 2). Written before the commission."""
import hashlib, pathlib, re, subprocess, sys
M = pathlib.Path(__file__).resolve().parent.parent
P = M / "S0651-CODING-TEST-COMMISSION-DRAFT.md"
t = P.read_text(encoding="utf-8") if P.exists() else ""
R = []
def ck(c, ok, l): R.append((c, bool(ok), l))
sha = lambda n: hashlib.sha256((M / n).read_bytes()).hexdigest()
ck("A1", t and "2026-12-03T09:51:24Z" in t and "not authorised" in t and "Do not start" in t, "a draft for the Principal; the test not authorised; cites the commission")
bd, ba = sha("RULEBOOK-v1.6-S0651-TEST-BASELINE-DRAFT.md"), sha("RULEBOOK-v1.6-S0651-TEST-BASELINE-AMENDMENTS.md")
ck("A2", bd == "0fefdbe9fa7c360dd8b6fc3277383a5f13ac66c6c24dad00401b4b5294a57819" and bd in t and ba in t and "does not replace" in t,
   "the tested text is the frozen baseline, named by its sha256 values, which match; the fifth-round draft does not replace it")
ck("A3", all(k in t for k in ("V3-2", "V3-8", "V4-3", "V4-4", "not attributed to the coders")), "the four known defects disclosed; their effects not attributed to the coders")
ck("A4", "2026-12-03T09:34:38Z" in t and "§6.3" in t and "unavailable" in t, "the integration's E/E2 codes treated as unavailable, citing the decision")
ck("A5", all(k in t for k in ("confirmed finding", "after the settlement is committed", "A-03", "B-05", "H-01", "S0674 item 7", "random sample", "seed")),
   "population: confirmed findings, drawn after the settlement; the protocol's exclusions by ID; all items or a seeded random sample")
fields = ["class", "reconstruction-miss class", "location", "consequence", "responsibility", "aspects", "severity", "A6"]
ck("A6", all(f"**{f}**" in t or f in t for f in fields) and all(k in t for k in ("detected by", "Part B", "first detector")) and "untestable on this dataset" in t,
   "every baseline field named; detected by, Part B and first detector reported untestable on this dataset")
ck("A7", "S and O" in t and "grant" in t and "by name" in t and "untestable" in t, "S and O untestable unless the Principal grants named change-log records")
ck("A8", all(k in t for k in ("two separately commissioned coders", "blind", "fresh context", "never the Governance Engineer, the Professor or the integration reviewer")),
   "two separately commissioned, blind coders in fresh contexts, excluding the GE, the Professor and the integration reviewer")
ck("A9", all(k in t for k in ("raw agreement", "Cohen's kappa", "at least 20", "per value", "before")), "agreement as the baseline defines it, computed before reconciliation")
ck("A10", all(k in t for k in ("one reconciliation round", "unresolved", "no one decides")), "one reconciliation round; unresolved differences counted apart, decided by no one")
outs = ["Initial coder agreement", "Disagreements by field", "Reasons supplied or missing", "Reconciled codes", "Unresolved differences",
        "Known-defect effects", "Unavailable fields", "Limitations"]
ck("A11", all(o in t for o in outs), f"the required outputs named (missing: {[o for o in outs if o not in t]})")
ck("A12", not re.search(r"(kappa|agreement)\s*(of|≥|>=|>|at least)\s*0?\.\d", t, re.I) and "the Principal judges" in t,
   "no acceptance threshold invented; sufficiency is the Principal's judgement")
qs = re.findall(r"^\| (Q-A\d) \|", t, re.M)
ck("A13", len(qs) >= 4 and "Recommendation" in t, f"the decisions reserved to the Principal listed, each with a recommendation ({qs})")
# A14 does not test the book folder: the Professor's stage-2 edits run there in parallel (decision 2026-12-03T09:51:24Z, §6).
ck("A14", "one model family" in t and "not proof" in t, "limits stated (one model family; not proof of completeness or causation)")
for c, ok, l in R: print(("PASS" if ok else "FAIL"), c, l)
f = [c for c, ok, _ in R if not ok]
print("\nall checks pass" if not f else f"\n{len(f)} failing: {', '.join(f)}")
sys.exit(1 if f else 0)
