#!/usr/bin/env python3
"""Checks for the S0651 coding test's stripped items (readiness §3; decision 2026-12-03T10:47:44Z). Written before ITEMS.tsv.
T1  ITEMS.tsv holds exactly the numbered items of ITEM-LIST.tsv, once each, each with text
T2  coding_leak_check.py finds no recorded code, or every hit is in LEAK-DISPOSITIONS.tsv with a reason (kept as the
    finding's own wording); no disposition without a hit
T3  no code label or column survives: no severity/class/role/X-3/X-2/responsibility label, no "(high)"-style grade, unless
    LEAK-DISPOSITIONS.tsv keeps it ("label: <text>") with a reason
T4  no attribution: no report name, no "reviewer <letter>", no integration verdict wording ("accepted on reviewer evidence",
    "verified by the Professor", "integration:"), unless kept ("attribution: <text>") with a reason
T5  every item carries the finding, its site and the settlement's outcome (the material for "consequence")
T6  ITEMS.tsv recorded with its sha256; ITEM-LIST.tsv unchanged (its recorded sha256)
T7  the frozen baseline and amendments unchanged
Usage: python3 -I 03-methodology/checks/check_s0651_items.py"""
import csv, hashlib, pathlib, re, subprocess, sys
M = pathlib.Path(__file__).resolve().parent.parent
L = M.parent
CT = M / "coding-test-s0651"
def rows(p): return list(csv.DictReader(open(p, encoding="utf-8"), delimiter="\t")) if p.exists() else []
def sha(p): return hashlib.sha256(p.read_bytes()).hexdigest() if p.exists() else ""
IL, IT, LD = rows(CT / "ITEM-LIST.tsv"), rows(CT / "ITEMS.tsv"), rows(CT / "LEAK-DISPOSITIONS.tsv")
R = []
def ck(c, ok, l, d=""): R.append((c, bool(ok), l, d))
want = sorted(r["item"] for r in IL if r["item"].isdigit())
have = [r["item"] for r in IT]
ck("T1", IT and sorted(have) == want and len(set(have)) == len(have) and all(r["text"].strip() for r in IT),
   "ITEMS.tsv holds the numbered items once each, each with text", f"{len(have)} of {len(want)}")
out = subprocess.run([sys.executable, "-I", str(L / "tmp/tools/coding_leak_check.py"), str(CT / "ITEMS.tsv")],
                     capture_output=True, text=True).stdout if (CT / "ITEMS.tsv").exists() else "missing"
hits = {l.strip() for l in out.split("\n") if l.startswith("item ")}
# label: and attribution: rows are T3/T4's route for the finding's own wording (readiness §3 step 3), as T2's rows are
disp = {f"item {r['item']}: {r['code']}" for r in LD if r.get("reason", "").strip() and not r["code"].startswith(("label:", "attribution:"))}
kept = {(r["item"], r["code"]) for r in LD if r.get("reason", "").strip()}
ck("T2", (CT / "ITEMS.tsv").exists() and hits <= disp and disp <= hits, "leak check: every hit dispositioned with a reason, none extra",
   f"undisposed {sorted(hits - disp)[:6]}; extra {sorted(disp - hits)[:4]}")
LABEL = re.compile(r"\b(?:Sev\.?|Severity|Class|Role|X-3 class|S/D|R/C|Win\.?|Src|Settl\./draft|Subs\.)\s*:|"
                   r"\((?:critical|high|normal|low)\)|\bD/R/P\b", re.I)
lab = [f"{r['item']} {m.group(0)}" for r in IT for m in LABEL.finditer(r["text"]) if (r["item"], f"label: {m.group(0)}") not in kept]
ck("T3", IT and not lab, "no code label or grade survives", f"items {lab[:8]}")
ATT = re.compile(r"REPORT-[A-Z]|\breviewers? [A-H]2?\b|accepted on reviewer evidence|verified by the Professor|\bintegration:", re.I)
att = [f"{r['item']} {m.group(0)}" for r in IT for m in ATT.finditer(r["text"]) if (r["item"], f"attribution: {m.group(0)}") not in kept]
ck("T4", IT and not att, "no attribution or integration verdict wording", f"items {att[:8]}")
miss = [r["item"] for r in IT if not ("Site:" in r["text"] and "Settlement:" in r["text"]
                                      and re.search(r"Finding(?: \(account \d\))?:", r["text"]))]
ck("T5", IT and not miss, "every item has its site, finding and settlement outcome", f"items {miss[:8]}")
s1 = (CT / "SHA256-ITEMS.txt").read_text(encoding="utf-8").split() if (CT / "SHA256-ITEMS.txt").exists() else [""]
s2 = (CT / "SHA256-ITEM-LIST.txt").read_text(encoding="utf-8").split() if (CT / "SHA256-ITEM-LIST.txt").exists() else [""]
ck("T6", s1[0] and s1[0] == sha(CT / "ITEMS.tsv") and s2[0] == sha(CT / "ITEM-LIST.tsv"), "ITEMS.tsv sha256 recorded; ITEM-LIST.tsv unchanged")
B = {"RULEBOOK-v1.6-S0651-TEST-BASELINE-DRAFT.md": "0fefdbe9fa7c360dd8b6fc3277383a5f13ac66c6c24dad00401b4b5294a57819",
     "RULEBOOK-v1.6-S0651-TEST-BASELINE-AMENDMENTS.md": "ff1e3d6f4864c3664159e66ce05f6c8f367c60776ed7a5207df87ccf63e5c469"}
ck("T7", all(sha(M / f) == h for f, h in B.items()), "frozen baseline and amendments unchanged")
for c, ok, l, d in R:
    print(("PASS " if ok else "FAIL ") + c + " " + l + ("" if ok or not d else f" ({d})"))
f = [c for c, ok, *_ in R if not ok]
print("\nall checks pass" if not f else f"\n{len(f)} failing: {', '.join(f)}")
sys.exit(1 if f else 0)
