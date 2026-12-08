#!/usr/bin/env python3
"""GE check of the §8.196 trial package (Stage A decisions 2026-12-08T21:38:28Z, §5), written before the package.
P1 the eleven package items, each a numbered heading "## 1." .. "## 11."
P2 the five sources: each in the index, on the allowed list, not excluded, disk "match", and its line count as stated in the package
P3 both commissions marked DRAFT and not sent; the verifier's sequence has the inventory frozen (sha256 committed) before disclosure
P4 the acceptance criteria table: every criterion of condition 3.5 (1-9) has a row with a threshold; raw counts required
P5 no claim of perfect blindness; residual routes listed; the base-state difference reported as an open point for the Principal
P6 the statement that no trial ran, no commission was sent, no pilot began and no hold was lifted
Revision (instruction 2026-12-08T21:46:43Z):
P7 both baselines compared: 20f32a948 and 6a8a08ff6, each with its check and manifest named; the choice left to the Principal
P8 AC table has five columns (criterion, threshold, what is counted, how checked, if not met); AC3 has the four dispositions; AC5 the
   five distinctions; the design signals marked provisional
P9 the correction-history fields; the access audit's four categories
P10 every outstanding approval gate listed
Revision (instruction 2026-12-08T21:53:45Z):
P11 verifier Stage 1 opens only the five sources: the Stage 1 block names no frozen copy, no BOOK-FROZEN path and no trial file as
    openable; Stage 2 receives the copy and the entries only after the inventory's commit and sha256; the integrity-check method stated
P12 the package claims no methodological validity from a mechanical check
Revision (instruction 2026-12-08T22:00:41Z):
P13 AC9 and §10 name the same four M7.11 categories exactly; no "split by tool target"
P14 AC3's meaning: coverage against the frozen inventory; not an infallible ground truth; complementary controls; residual uncertainty reported
P15 the integrity script reads bytes mechanically, distinct from a reviewer inspecting the copy's contents
Usage: python3 -I 03-methodology/checks/check_trial_8196_package.py"""
import csv, json, pathlib, re, sys
M = pathlib.Path(__file__).resolve().parent.parent; L = M.parent; REPO = L.parents[2]
f = M / "TRIAL-8196-PACKAGE-20261208.md"; t = f.read_text(encoding="utf-8") if f.is_file() else ""
p1 = [str(i) for i in range(1, 12) if not re.search(rf"^## {i}\. ", t, re.M)]
idx = {json.loads(l)["source_id"]: json.loads(l)["path"] for l in open(L / "02-FILES.jsonl", encoding="utf-8") if l.strip()}
al = {r["source_id"]: r for r in csv.DictReader(open(L.parent / "knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv", encoding="utf-8"), delimiter="\t")}
ex = {r["source_id"] for r in csv.DictReader(open(L / "EXCLUDED-CORPUS.tsv", encoding="utf-8"), delimiter="\t")}
p2 = []
for s in ("S0731", "S0733", "S0734", "S0735", "S0736"):
    if s not in idx or s not in al or s in ex or al[s]["disk"] != "match" or al[s]["path"] != idx[s]: p2.append(f"{s} status"); continue
    n = sum(1 for _ in open(REPO / idx[s], encoding="utf-8"))
    if not re.search(rf"\| {s} \| `{re.escape(idx[s])}` \| {n} \|", t): p2.append(f"{s} row ({n} lines)")
if "S0732" not in t: p2.append("S0732 gap")
p3 = [s for s in ("DRAFT — NOT SENT: Professor commission", "DRAFT — NOT SENT: verifier commission", "INVENTORY.md", "sha256", "before the GE discloses") if s not in t]
crit = (re.search(r"^## 6\. .*?(?=^## 7\. )", t, re.M | re.S) or [""])[0]   # criteria in §6 after the revision of 21:46:43Z (were §9)
p4 = [str(i) for i in range(1, 10) if not re.search(rf"^\| AC{i} \| .+ \| .+ \|", crit, re.M)] + ([] if "raw counts" in crit else ["raw counts"])
p5 = [s for s in ("not perfectly blind", "Residual routes", "6a8a08ff6") if s not in t] + (["perfect-blindness claim"] if re.search(r"(fully|perfectly|completely) blind(?!ed comparison)", t.replace("not perfectly blind", "")) else [])
p6 = [s for s in ("no trial has been executed", "no commission has been sent", "no pilot has begun", "no hold has been lifted") if s not in t]
p7 = [s for s in ("20f32a948", "6a8a08ff6", "check_frozen_copy.py", "check_frozen_copy_b.py", "COPY-MANIFEST-B.sha256", "The Principal decides") if s not in t]
p8 = ([] if re.search(r"^\| # \| Criterion \| Threshold \| What is counted \| How it is checked \| If not met \|", crit, re.M) else ["columns"]) + [s for s in (
      "not an assessable claim", "omission requiring correction", "retained as unresolved", "confirmed source-fidelity error",
      "confirmed comparison error", "difference of interpretation", "insufficient evidence to decide", "unresolved disagreement", "provisional") if s not in crit]
p9 = [s for s in ("finding identifier", "verifier conclusion", "Professor's response", "supporting source references", "resulting disposition",
      "remains unresolved", "evidenced by the tool record", "prohibited accesses detected", "limitations of the available access record",
      "suspected or confirmed breach") if s not in t]
g = (re.search(r"^## 11\. .*", t, re.M | re.S) or [""])[0]
p10 = [s for s in ("baseline", "criteria", "package", "Professor commission", "verifier commission") if s not in g]
s1 = (re.search(r"\*\*Stage 1.*?(?=\*\*Stage 2)", t, re.S) or [""])[0]
s1open = (re.search(r"\*\*You may open only\*\*(.*?)(?=\n> - \*\*You)", s1, re.S) or ["", ""])[1]
p11 = ([] if s1 else ["no Stage 1 block"]) + [s for s in ("BOOK-FROZEN", "frozen copy", "TRIAL-ENTRIES") if s in s1open] + [s for s in (
       "only after the inventory", "INVENTORY.sha256", "integrity check", "without opening the copy") if s not in t]
p12 = [s for s in ("does not prove methodological validity",) if s not in t]
CATS = ("Reading, research and analysis", "Editing, copy maintenance and rework", "Conceptual verification", "Checks and administration")
s10 = (re.search(r"^## 10\. .*?(?=^## 11\. )", t, re.M | re.S) or [""])[0]; ac9 = (re.search(r"^\| AC9 \|.*$", crit, re.M) or [""])[0]
p13 = [f"AC9: {c}" for c in CATS if c not in ac9] + [f"§10: {c}" for c in CATS if c not in s10] + (["tool-target split"] if "split by tool target" in t else [])
ac3 = (re.search(r"^\*\*What AC3 shows\.\*\*.*$", crit, re.M) or [""])[0]
p14 = [s for s in ("frozen inventory", "not an infallible ground truth", "complementary", "residual uncertainty") if s not in ac3]
p15 = [s for s in ("reads the copy's bytes mechanically", "not a reviewer inspecting") if s not in t]
R = [("P1", p1, "eleven items"), ("P2", p2, "five sources"), ("P3", p3, "commissions"), ("P4", p4, "acceptance criteria"), ("P5", p5, "blindness"), ("P6", p6, "integrity"), ("P7", p7, "baselines"), ("P8", p8, "criteria"), ("P9", p9, "history, audit"), ("P10", p10, "gates"), ("P11", p11, "Stage 1 independence"), ("P12", p12, "no validity claim"), ("P13", p13, "effort categories"), ("P14", p14, "AC3 meaning"), ("P15", p15, "integrity check")]
for c, x, l in R: print(("PASS " if not x else "FAIL ") + c + " " + l + ("" if not x else f" ({x})"))
fl = [c for c, x, _ in R if x]; print("\nall checks pass" if not fl else f"\n{len(fl)} failing"); sys.exit(1 if fl else 0)
