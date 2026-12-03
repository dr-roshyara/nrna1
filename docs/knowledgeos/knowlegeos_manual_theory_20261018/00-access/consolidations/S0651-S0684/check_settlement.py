#!/usr/bin/env python3
"""The Governance Engineer's check of the settlement of consolidation S0651-S0684 (record 27ac035ba), written before the
check record GE-CHECK-SETTLEMENT.md. It tests what the settlement decision 2026-12-03T09:34:38Z and the agreed GE duties
require; it judges no finding and edits nothing. Read-only: git show, file reads.
K1  the working book keeps the ORIGINAL wording at the four plant sites (the plants were made only in the reviewers' copy,
    PLANTED-GAP-RESULT.md "Stage-2 guard"): each key line unchanged since 45aa7e4f9 (before stage 2), the planted text absent
K2  P3: §8.182 L28 not rewritten (it still carries "placed for a probabilistic extraction regime"; the line as before stage 2)
K3  the approved proposal and TRACEABILITY.tsv unchanged since 45aa7e4f9 and match their recorded sha256
K4  the Principal's decision is quoted verbatim (each quoted line stands in the decision record's 09:34:38Z addendum)
K5  Q2: the tool reads of S0913 and S0915 recorded as tool reads under conflicting instructions; no later source by hand
K6  the harness tool-output file read recorded as a disclosed read with its reason
K7  every TRACEABILITY row carried out or recorded: each row's finding IDs appear in a stage-2 record or SETTLEMENT.md
K8  Q7 not read as decided: the settlement, carry list and handover say reading holds and name S0685 pending
K9  coding-test hand-on: plant sites excluded and the integration's E/E2 codes unavailable, as decided
K10 stage 2 and the record touched only 06-theory (no methodology, access, tool or corpus file)
K11 the GE check record exists and reports K1-K10
Usage: python3 -I 00-access/consolidations/S0651-S0684/check_settlement.py"""
import csv, hashlib, pathlib, re, subprocess, sys
HERE = pathlib.Path(__file__).resolve().parent
L = HERE.parents[2]
REL = "docs/knowledgeos/knowlegeos_manual_theory_20261018/"
RV = L / "06-theory/manuscript/review/CONSOLIDATION-S0651-S0684"
PRE, STAGE2, RECORD = "45aa7e4f9", ["1db77dea3", "6666071e1", "1d55b44d8"], "27ac035ba"
def t(p): p = pathlib.Path(p); return p.read_text(encoding="utf-8") if p.exists() else ""
def git(*a): return subprocess.run(["git", *a], cwd=L, capture_output=True, text=True).stdout
SET, CARRY, HO = t(RV / "SETTLEMENT.md"), t(L / "06-theory/manuscript/review/CARRY-TO-S0685-ONWARD.md"), t(L / "06-theory/HANDOVER-S0685.md")
STG = "\n".join(t(RV / f"STAGE2-PART-{i}.md") for i in (1, 2, 3))
DR = t(L / "03-methodology/PRINCIPAL-DECISION-RECORD-RULES-20261018.md")
R = []
def ck(cid, ok, label, detail=""): R.append((cid, bool(ok), label, detail))

PLANTS = {  # site, key line, original wording, planted wording (released key, PLANTED-GAP-ANSWER-KEY.md: original -> planted)
    "P1": ("06-theory/manuscript/chapter_06/06.03-types-and-splits.md", 50, "A method with a product binding (§6.1) passes (A)",
           "(§6.11)"),
    "P2": ("06-theory/manuscript/chapter_08/08.14-a-historical-claim-is-not-falsified-by-later-acts.md", 57,
           "is NOT ATTESTED, never MISSING:", "(insufficient evidence, the book's U)"),
    "P3": ("06-theory/manuscript/chapter_08/08.182-reality-information-and-extracted-knowledge-apart-an-earlier-extraction-relative-to-its-information-and-a-reproducibility-equation-that-constrains-nothing.md",
           28, "*agreed in direction* with measure theory placed for a probabilistic extraction regime (§8.170 C2)",
           "*agreed in direction* with measure theory (§8.170 C2)"),
    "P4": ("06-theory/manuscript/chapter_08/08.185-a-probability-on-the-determination-a-conditional-ideal-that-reverses-the-line-a-transfer-synthesis-restating-it-and-an-invariant-across-evidence-mechanisms-not-shown.md",
           19, "(L205–243). Overlapping states (L247–295).", '(L205–243). "Probability is'),
}
bad = []
for pid, (f, n, phrase, planted) in PLANTS.items():
    now = t(L / f).split("\n")
    pre = git("show", f"{PRE}:{REL}{f}").split("\n")
    ok = len(now) >= n and phrase in now[n - 1] and planted not in t(L / f) and len(pre) >= n and now[n - 1] == pre[n - 1]
    if not ok: bad.append(pid)
ck("K1", not bad, "the working book keeps the original wording at the four plant sites, unchanged since 45aa7e4f9", f"failing {bad}")
f3, n3, _, _ = PLANTS["P3"]
l28 = t(L / f3).split("\n")[n3 - 1]
ck("K2", "placed for a probabilistic extraction regime" in l28 and l28 == git("show", f"{PRE}:{REL}{f3}").split("\n")[n3 - 1],
   "§8.182 L28 not rewritten: the qualifier stands, the line as before stage 2")
sha = {l.split()[1]: l.split()[0] for l in t(RV / "SHA256-SETTLEMENT-PROPOSAL.txt").split("\n") if l.strip()}
okk = all(hashlib.sha256((RV / fn).read_bytes()).hexdigest() == sha.get(fn) for fn in ("SETTLEMENT-PROPOSAL.md", "TRACEABILITY.tsv")) \
    and git("diff", "--name-only", PRE, "HEAD", "--", str(RV / "SETTLEMENT-PROPOSAL.md"), str(RV / "TRACEABILITY.tsv")).strip() == ""
ck("K3", okk, "the approved proposal and TRACEABILITY.tsv unchanged since 45aa7e4f9, sha256 as recorded")
m = re.search(r"## Addendum 2026-12-03T09:34:38Z.*?(?=^## Addendum|\Z)", DR, re.M | re.S)
add = re.sub(r"\s+", " ", m.group(0)) if m else ""
qb = re.search(r"\*\*The Principal, 2026-12-03 \(verbatim\):\*\*\n((?:>.*\n)+)", SET)
quoted = [re.sub(r"\s+", " ", l[1:].strip()) for l in qb.group(1).split("\n") if l.startswith(">")] if qb else []
miss = [q[:50] for q in quoted if q and q not in add]
ck("K4", quoted and len(quoted) >= 6 and not miss, "the Principal's decision quoted verbatim from the 09:34:38Z addendum", f"not found {miss}")
s3 = re.search(r"^## 3\..*?(?=^## 4\.)", SET, re.M | re.S); s3 = s3.group(0) if s3 else ""
ck("K5", all(k in s3 for k in ("S0913", "S0915", "Tool reads under conflicting instructions", "Opened by hand:** none")),
   "Q2: tool reads of S0913, S0915 recorded under conflicting instructions; none opened by hand")
ck("K6", "disclosed read" in s3 and "b7zh2wxym" in s3 and "**Reason:**" in s3, "the harness tool-output file read recorded, with its reason")
def ids(cell):
    out = []
    for a, b, c in re.findall(r"\b([ABCGH])-(\d+)\s*-\s*[ABCGH]-(\d+)", cell):
        out += [f"{a}-{i:02d}" if a in "ABC" or len(b) > 1 else f"{a}-{i}" for i in range(int(b), int(c) + 1)]
    cell2 = re.sub(r"\b[ABCGH]-\d+\s*-\s*[ABCGH]-\d+", "", cell)
    out += re.findall(r"\b[ABCDEGH]-\d+\b", cell2)
    return out
missing = []
for r in csv.DictReader(open(RV / "TRACEABILITY.tsv", encoding="utf-8"), delimiter="\t"):
    rid = r["id"]
    if rid.startswith("S"):
        # the row's first cell; joint rows read "S36 D-07; S47 D2 F17"
        if not re.search(rf"^\|[^|\n]*\b{rid}(?!\d)", t(RV / "STAGE2-PART-3.md"), re.M): missing.append(rid)
        continue
    for fid in ids(r["reviewers"]):
        if not re.search(rf"(?<![\w-]){re.escape(fid)}(?![\d])", STG + SET): missing.append(f"{rid}:{fid}")
ck("K7", not missing, "every TRACEABILITY row carried out or recorded in a stage-2 record or SETTLEMENT.md", f"missing {missing}")
ck("K8", "Q7 is not decided" in SET and "reading holds" in SET and "S0685 is not read" in SET and "Q7 is not decided" in HO
   and "S0685 is not read" in HO and "waits for the Principal's Q7" in CARRY, "Q7 not read as decided; S0685 pending in record, handover, carry list")
ck("K9", "excluded from the S0651 coding-test set" in SET and "treated as unavailable" in SET, "coding-test hand-on: plant sites excluded, E/E2 codes unavailable")
out = [f for c in STAGE2 + [RECORD] for f in git("show", "--name-only", "--format=", c).split("\n") if f.strip()]
outside = [f for f in out if not f.startswith(REL + "06-theory/")]
ck("K10", out and not outside, "stage 2 and the record touched only 06-theory", f"outside {outside}")
G = t(HERE / "GE-CHECK-SETTLEMENT.md")
ck("K11", G and all(f"K{i}" in G for i in range(1, 11)) and "27ac035ba" in G, "the GE check record exists and reports K1-K10")

for cid, ok, label, d in R:
    print(("PASS " if ok else "FAIL ") + cid + " " + label + ("" if ok or not d else f" ({d})"))
f = [c for c, ok, *_ in R if not ok]
print("\nall checks pass" if not f else f"\n{len(f)} failing: {', '.join(f)}")
sys.exit(1 if f else 0)
