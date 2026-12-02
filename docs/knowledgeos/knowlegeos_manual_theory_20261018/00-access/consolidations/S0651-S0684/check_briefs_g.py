#!/usr/bin/env python3
"""The Governance Engineer's mechanical part of G1-G8 (CONSOLIDATION-BRIEF-TEMPLATE.md §1.3) on the briefs of the
consolidation S0651-S0684 (commit 4f9c33c4a). Written before the judgement. G3 and G5 also need a reading;
this script tests only what text can show."""
import csv, pathlib, re, sys
L = pathlib.Path(__file__).resolve().parents[3]          # lane root
F = L / "06-theory/manuscript/review/CONSOLIDATION-S0651-S0684"
P = L / "06-theory/manuscript/review/CONSOLIDATION-S0622-S0647"
coms = sorted(F.glob("COMMISSION-*.md")) + [F / "INTEGRATION-COMMISSION.md"]
R = []
def ck(c, ok, lab): R.append((c, bool(ok), lab))
txt = {p.name: p.read_text(encoding="utf-8") for p in F.iterdir() if p.is_file()}
# G1
g1 = [p.name for p in coms if "## Files you may open" not in txt[p.name] or "00-access/" not in txt[p.name]]
ck("G1", not g1 and "working chapter files" in txt["REVIEWER-NOTE.md"], f"file list and 00-access ban in every commission; working book banned in the note (bad: {g1})")
# G2
hits = [(n, m.group(0)) for n, t in txt.items() for m in re.finditer(r"\b(tests?|keys?|plant\w*|planted|comparisons?|seeded)\b", t, re.I)]
ck("G2", not hits, f"no test, key, plant or comparison wording in the reviewers' folder (hits: {hits[:12]})")
# G4: every ../ path exists; every inventory SCOPE names is on a list
paths = sorted({m for t in txt.values() for m in re.findall(r"`(\.\./[^`\s]+)`", t)})
miss = [p for p in paths if not (F / p).exists()]
inv = re.findall(r"`review/(C\d+-[^/`]+)/`[^\n]*?", txt["SCOPE.md"])
need = [f"../{d}/STEP1-INVENTORY-W1.md" for d in ("C186-S0651-S0653", "C187-S0654-S0656", "C188-S0659", "C189-S0662-S0663")]
need2 = [f"../{d}/STEP1-INVENTORY-W1.md" for d in ("C190-S0666-S0672", "C191-S0673-S0677", "C192-S0678-S0682")] + ["../C193-S0683-S0684/STEP1-INVENTORY-W2.md"]
lst = lambda n: txt[n].split("## Files you may open")[1].split("\n## ")[0]
nl = [(n, x) for n in ("COMMISSION-D.md", "COMMISSION-D2.md") for x in need if x not in lst(n)] + \
     [(n, x) for n in ("COMMISSION-E.md", "COMMISSION-E2.md") for x in need2 if x not in lst(n)]
w1_193 = [n for n in txt if "C193-S0683-S0684/STEP1-INVENTORY-W1" in txt[n]]
ck("G4", not miss and not nl and not w1_193, f"{len(paths)} ../ paths exist (missing: {miss}); inventories listed (not: {nl}); no C193 W1 inventory offered ({w1_193})")
# G6
ck("G6", "--scope" in txt["REVIEWER-NOTE.md"] and "before** it is called an index error" in txt["REVIEWER-NOTE.md"], "R2 with --scope; the D3 check (note item 6)")
# G7: the note's fixed items equal the previous consolidation's, except the folder name and item 11
def fixed(t): return re.sub(r"S0\d{3}[-–]S0\d{3}", "X", t.split("11. ")[0])
ck("G7", fixed(txt["REVIEWER-NOTE.md"]) == fixed((P / "REVIEWER-NOTE.md").read_text(encoding="utf-8")), "REVIEWER-NOTE items 1-10 equal the previous consolidation's, apart from the folder name")
# G8: pairs differ only in their own name
def norm(t, a, b): return re.sub(rf"\b{b}\b", "@", re.sub(rf"\b{a}\b", "#", t)).replace("#", "X").replace("@", "X")
g8 = all(norm(txt[f"COMMISSION-{a}.md"], a, b) == norm(txt[f"COMMISSION-{b}.md"], b, a) for a, b in (("D", "D2"), ("E", "E2")))
ck("G8", g8, "D/D2 and E/E2 commissions identical apart from the reviewer names")
# G3 (mechanical part): every concept SCOPE lists for Ch. 6 has its first home in chapter_06, and none is missing
rows = list(csv.DictReader(open(L / "06-theory/CONCEPT-REGISTER.tsv", encoding="utf-8"), delimiter="\t"))
first = {r["concept_id"]: r["book_location"].split(";")[0].strip() for r in rows}
sc = txt["SCOPE.md"].split("## 2.2")[1].split("## 2.3")[0]
ch6 = sc.split("**Homed in Ch. 6**")[1].split("Second home")[0]
listed6 = {"CON-" + x for x in re.findall(r"(?:CON-)?(\d{4})", ch6)}
reg6 = {c for c, h in first.items() if h.startswith("chapter_06/")}
def sec(lo, hi):
    return {c for c, h in first.items() if (m := re.match(r"chapter_08/08\.(\d+)-", h)) and lo <= int(m.group(1)) <= hi}
out = {}
for lab, lo, hi in (("§8.00–§8.09", 0, 9), ("§8.10–§8.19", 10, 19), ("§8.20–§8.30", 20, 30)):
    part = sc.split(f"**Homed in Ch. 8 {lab}:**")[1].split("\n")[0]
    out[lab] = ({"CON-" + x for x in re.findall(r"(\d{4})", part)}, sec(lo, hi))
d = {"Ch. 6": (sorted(listed6 - reg6), sorted(reg6 - listed6))} | {k: (sorted(a - b), sorted(b - a)) for k, (a, b) in out.items()}
ck("G3", all(not a and not b for a, b in d.values()), f"concept lists equal the register's first homes (listed-not-homed, homed-not-listed): {d}")
for c, ok, lab in R: print(("PASS" if ok else "FAIL"), c, lab)
f = [c for c, ok, _ in R if not ok]
print("\nall pass" if not f else f"\n{len(f)} failing: {', '.join(f)}"); sys.exit(1 if f else 0)
