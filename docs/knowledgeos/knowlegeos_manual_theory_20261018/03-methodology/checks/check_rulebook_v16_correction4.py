#!/usr/bin/env python3
"""Checks for the fourth correction round of Rulebook v1.6 (decision 2026-12-02T23:07:18Z, incorporating Decision 1
and the GE's three-point addition). Written before the corrections.

Strength (addition (a)): a script tests text. Each check below states what it can show:
  [exact]       the claim is a property of the text itself (a list complete, a phrase absent, a file byte-identical);
  [consistent]  the text agrees with the rule line it cites, by an authority table written by the GE; whether the
                table itself is right is for the verifier. A [consistent] claim is closed only when the verifier
                confirms it; otherwise it is reported as unverified.
Replaces, for this round, the weaker checks N3, N6, N8 and N12 of check_rulebook_v16_correction3.py.

Pinned (decision 2026-12-03T08:04:21Z, V4-6): the fifth round changes the draft, matrix, amendments and open issues, so these
checks read the files as verification 4 read them, at commit 8f346e6e5; check_rulebook_v16_correction5.py tests the live text.
Labels corrected on verification 4 (V4-6): P5 tests that each detector value is placed, not that the order is right, so it is
[consistent]; P14 passes on either of two conditions and does not test that A7 names the duty, so it is [consistent]; P16 admits
only existing check IDs. P3's "any role" test and P10's pattern are kept as verification 4 read them; verification 4 found both labels overstated
(V4-6), and verification 5 found the labels still uncorrected (V5-8); relabelled on the decision 2026-12-03T09:39:13Z, item 1. R16 and
R15 replace them for the live text.
"""
import csv
import hashlib
import pathlib
import re
import subprocess
import sys

M = pathlib.Path(__file__).resolve().parent.parent
DC4 = "2026-12-02T23:07:18Z"
BASE_DRAFT_SHA = "0fefdbe9fa7c360dd8b6fc3277383a5f13ac66c6c24dad00401b4b5294a57819"
BASE_AM_SHA = "ff1e3d6f4864c3664159e66ce05f6c8f367c60776ed7a5207df87ccf63e5c469"


V4_COMMIT = "8f346e6e5"


def rd(n):
    r = subprocess.run(["git", "show", f"{V4_COMMIT}:./{n}"], cwd=M, capture_output=True, text=True)
    return r.stdout if r.returncode == 0 else ""


D = rd("RULEBOOK-v1.6-DRAFT.md")
DL = D.split("\n")
DR = rd("PRINCIPAL-DECISION-RECORD-RULES-20261018.md")
AM = rd("RULEBOOK-v1.6-REVIEWER-INSTRUCTIONS-PROPOSED-AMENDMENTS.md")
OI = rd("RULEBOOK-v1.6-DRAFT-OPEN-ISSUES.md")
CM4 = rd("RULEBOOK-v1.6-CORRECTION-4-CLOSURE-MATRIX.md")
CR4 = rd("RULEBOOK-v1.6-CORRECTION-REPORT-4.md")
ROWS = list(csv.DictReader(rd("RULEBOOK-v1.6-TRACEABILITY.tsv").splitlines(), delimiter="\t"))
byid = {r["id"]: r for r in ROWS}
R = []


def ck(cid, ok, label):
    R.append((cid, bool(ok), label))


def line(prefix):
    return next((x for x in DL if x.lstrip().startswith(prefix)), "")


def split_items(s):
    out, depth, cur = [], 0, ""
    for ch in s:
        depth += (ch == "(") - (ch == ")")
        if ch == ";" and depth == 0:
            out.append(cur.strip())
            cur = ""
        else:
            cur += ch
    return [x for x in out + [cur.strip()] if x]


ctrl2 = line("2. **Independent fidelity verification**")
coded = line("- **coded measurements**")
detect = line("- **detected by**")
rmc = line("- **reconstruction-miss class**")

# P1 the decision
ck("P1", f"## Addendum {DC4}" in DR and all(k in DR for k in (
    "Principal Decision — Fourth Correction Round and Synchronisation Preparation",
    "# Principal Decision — Fourth v1.6 Correction Round",
    "(c) The S0651–S0684 review reports are on no copy list of this round.",
    "GE clarifications, before implementing")), "[exact] decision, Decision 1 and the addition recorded verbatim with clarifications")

# P2 frozen test baseline: byte-identical copies, never altered by this round
bd, ba = M / "RULEBOOK-v1.6-S0651-TEST-BASELINE-DRAFT.md", M / "RULEBOOK-v1.6-S0651-TEST-BASELINE-AMENDMENTS.md"
ck("P2", bd.exists() and ba.exists() and hashlib.sha256(bd.read_bytes()).hexdigest() == BASE_DRAFT_SHA
   and hashlib.sha256(ba.read_bytes()).hexdigest() == BASE_AM_SHA,
   "[exact] the S0651 test baseline: byte-identical copies of the third-round draft and amendments (sha256 as recorded)")

# P3 (replaces N3) owners: every overlap item names a role the rules define; the four corrected owners match the
# authority table, and each cited rule line holds the authority words
ROLES = ["the Principal", "the GE", "the Professor", "the reviewer", "the integration review", "the editor", "the verifier",
         "first coder", "second coder", "the coders"]
bad_role = [(r["id"], i) for r in ROWS if r["kind"] != "carried" for i in split_items(r["overlaps"])
            if "owner" in i.lower() and not any(x in i for x in ROLES)]
AUTH = {  # corrected item fragment -> (expected owner words, rule passage that must hold the authority words)
    "X-1 measures": (["the Professor and the reviewer, time", "the coders, findings", "the GE, tokens"],
                     ("- **Measures per window:**", ["the Professor's harness time and the reviewer's"])),
    "§7 access": (["the Principal, granting"], ("- **Only files on the corpus allowed list are read**", ["the Principal's grant"])),
    "§12 development agenda": (["the Professor", "the integration review"],
                               # prefix without indent: line() strips it (check defect found at first GREEN run, fixed)
                               ("- **the development agenda**", ["the integration review lists", "the Professor identifies"])),
    "RULEBOOK-v1.6-EXPERIMENT-STATUS-EVIDENCE.md": (["the GE, keeping the record", "the statuses: the Principal"], None)}
auth_bad = []
for frag, (words, rule) in AUTH.items():
    items = [i for r in ROWS if r["kind"] != "carried" for i in split_items(r["overlaps"]) if i.startswith(frag)]
    if not items or any(not all(w in i for w in words) for i in items):
        auth_bad.append(frag)
    if rule and not all(w in line(rule[0]) for w in rule[1]):
        auth_bad.append(frag + " (rule line)")
ck("P3", not bad_role and not auth_bad and "(owner: the GE)" not in "".join(r["overlaps"] for r in ROWS if r["kind"] != "carried").replace("§12 test custody (owner: the GE)", ""),
   f"[consistent] owners: each owner group names at least one defined role; the four corrected owners match the cited rule lines (bad: {bad_role[:3]}, {auth_bad})")

# P4 NEW-6 / V3-7: the failure path of a revised reason
ck("P4", all(k in ctrl2 for k in ("revised to a new reason", "*supported* or *not supported*", "goes to the Principal",
                                  "never withdrawn", "no further reason")),
   "[exact] a revised reason is judged supported/not supported by the second verifier; if not supported, to the Principal; never withdrawn; no further reason")

# P5 (replaces N6) NEW-7 / V3-1: the first-detector order covers every detected-by value exactly once
vals_m = re.search(r"\):\s*(window step-2 review[^.]*?· other)\.", detect)
vals = [v.strip().split(" (")[0] for v in vals_m.group(1).split("·")] if vals_m else []  # compared by name
order_m = re.search(r"\*\*process order\*\*:(.*?)\. ", detect)
order = order_m.group(1) if order_m else ""
missing = [v for v in vals if order.count(v) < 1]  # the settlement verifier stands at two stages
ck("P5", len(vals) == 13 and not missing and "first detector take **several codes**" in coded,
   f"[consistent] the process order places each of the {len(vals)} detector values (missing: {missing}); first detector a several-code field")

# P6 NEW-7: where findings carry no detecting duty, the three fields are unavailable, not inferred
ck("P6", all(k in detect for k in ("does not record the duty", "not coded", "unavailable", "not inferred")),
   "[exact] findings without a recorded duty: detected by, Part B and first detector reported unavailable, never inferred")

# P7 V3-2: the reconstruction-miss locus
ck("P7", "in the claims, missing from the reconstruction" not in rmc and "missing from both" in rmc
   and "is not a reconstruction miss" in rmc,
   "[exact] the unpaired locus removed; 'missing from the reconstruction' means from both; an item in the claims only is not a miss")

# P8 (replaces N12) NEW-13 / V3-3: the per-window class has a source: a duty in §6.5's settlement list, used by §10
sett = D[D.find("5. **The settlement**"):D.find("6. **Minor access deviations**")]
duty = [x for x in sett.split("\n") if x.lstrip().startswith("- **the class of each confirmed finding**")]
ck("P8", len(duty) == 1 and "the Professor" in duty[0] and "SETTLEMENT.md" in duty[0]
   and "the Professor's class at the window settlement" in coded and "raising reviewer's class" not in D
   and "reported as unavailable" in coded,
   "[exact] a §6.5 settlement duty gives the per-window class; §10 uses it; where absent, the figure is unavailable")

# P9 V3-8: reconciliation fully stated
ck("P9", all(k in coded for k in ("the GE commissions the second coder", "sees, for its own disagreements only",
                                  "the first coder's codes stand", "headline figure")),
   "[exact] reconciliation: commissioner, visibility, the first coder's codes, the headline figure")

# P10 (replaces N8) every italic status mark in the draft is of a form the header defines
MARK = re.compile(r"\*\((?:v1\.6: RQ-\d\d(?:[;,][^)]*)?|corrected [0-9TZ:\-]+(?:[;,] [^)]*)?|decided [0-9TZ:\-]+[^)]*|added [0-9TZ:\-]+)\)\*")
BODY = "\n".join(DL[11:])  # the header table defines the forms with placeholders; the body uses them
allmarks = re.findall(r"\*\((?:v1\.6|corrected|decided|added)[^)]*\)\*", BODY)
undefined = [m for m in allmarks if not MARK.fullmatch(m)]
ck("P10", allmarks and not undefined, f"[consistent] all {len(allmarks)} status marks match the pattern of a mark form (undefined: {undefined[:3]})")

# P11 V3-4: §6.4 consistency
persp = line("- **perspective claims**")
after = DL[DL.index(line("- These reviewer duties are in `REVIEWER-INSTRUCTIONS.md`")) + 1] if line("- These reviewer duties are in `REVIEWER-INSTRUCTIONS.md`") in DL else ""
ck("P11", "(v1.6: RQ-07)" in persp and "synchronisation" in after and "not yet" in after,
   "[exact] the new §6.4 item carries its RQ mark; the next line states that the v1.6 items enter the reviewer instructions only at synchronisation")

# P12 V3-5: open issues brought up to date
ck("P12", "156" in OI and "12 extended" in OI and "11 extended" not in OI and "(157 rows)" not in OI
   and re.search(r"4\. \*\*The status of X-1, X-2 and X-3.*decided", OI) and "untested" in OI.split("## 2.")[0],
   "[exact] open issues: counts 156 and 12; X-1–X-3 status decided; the revised §10 stated untested")

# P13 V3-9 and Decision 1 §3: S0651 test limits recorded
ck("P13", all(k in OI for k in ("untestable on the S0651 set", "detected by", "Part B", "first detector",
                                "only with change-log records the Principal grants")),
   "[exact] the S0651 test's untestable fields and the S/O access condition are recorded")

# P14 A7: duties for the new §10 obligations
ck("P14", "class of each confirmed finding" in AM.split("## A7")[-1] or "the Professor codes" in D,
   "[consistent] the per-window class duty is homed (§6.5); either condition passes, and that A7 names it is not tested")

# P15 traceability: changed rows cite the fourth decision
ch4 = [r["id"] for r in ROWS if "corrected 4:" in r["change"]]
ck("P15", len(ch4) >= 5 and all(DC4 in byid[i]["provenance"] for i in ch4),
   f"[exact] every row changed in this round cites the decision ({len(ch4)} rows)")

# P16 closure matrix: each finding with its check and the check's strength
need = ["NEW-4", "NEW-6", "NEW-7", "NEW-13"] + [f"V3-{i}" for i in range(1, 10)]
rows = re.findall(r"^\| (NEW-\d+|V3-\d) \|.*\| (P\d+(?:, P\d+)*) \| (exact|consistent) \|", CM4, re.M)
ids_here = {c for c, _, _ in R} | {f"P{i}" for i in range(16, 19)}
ck("P16", {r[0] for r in rows} >= set(need) and all(c in ids_here for _, cs, _ in rows for c in cs.split(", ")),
   "[exact] closure matrix: every finding names its check and the check's strength")

# P17 preserved
shaok = all(hashlib.sha256((M / f).read_bytes()).hexdigest() == (M / f"SHA256-{f[:-3]}.txt").read_text().split()[0]
            for f in ("RULEBOOK-v1.6-VERIFICATION-2.md", "RULEBOOK-v1.6-VERIFICATION-3.md"))
# Pinned at synchronisation (decision 2026-12-03T11:33:15Z): REVIEWER-INSTRUCTIONS.md is now synchronised, so its
# "unchanged" is checked as the state at 202d2323e, the last commit before synchronisation; v1.5 stays a live check.
unchanged = subprocess.run(["git", "diff", "--quiet", "94daf9c60", "--", "RULEBOOK-v1.5.md"], cwd=M).returncode == 0
unchanged = unchanged and subprocess.run(["git", "diff", "--quiet", "94daf9c60", "202d2323e", "--", "REVIEWER-INSTRUCTIONS.md"], cwd=M).returncode == 0
old = subprocess.run(["git", "show", "2e5189244:./RULEBOOK-v1.6-DRAFT.md"], cwd=M, capture_output=True, text=True).stdout
ox = [x for x in old.split("\n") if x.startswith(("- **X-4", "- **X-5"))]
nx = [x for x in DL if x.startswith(("- **X-4", "- **X-5"))]
ck("P17", shaok and unchanged and len(ox) == 2 and ox == nx,
   "[exact] preserved: v1.5, reviewer instructions, verification reports 2 and 3, X-4 and X-5")

# P18 correction report 4
ck("P18", DC4 in CR4 and "not approval" in CR4 and "unverified" in CR4 and "baseline" in CR4,
   "[exact] correction report 4: cites the decision, approves nothing, states check strength and the frozen baseline")
for cid, ok, label in R:
    print(("PASS" if ok else "FAIL"), cid, label)
f = [c for c, ok, _ in R if not ok]
print("\nall checks pass" if not f else f"\n{len(f)} failing: {', '.join(f)}")
sys.exit(1 if f else 0)
