#!/usr/bin/env python3
"""The Governance Engineer's mechanical part of G1-G8 (CONSOLIDATION-BRIEF-TEMPLATE.md §1.3) on the briefs of the consolidation
S0685-S0723 (commit 00b11f64f). Written by the GE before its judgement, independently of the Professor's own pre-check. G3, G5 and G7
also need a reading; this script tests only what text can show, and prints the differences G7's reading must judge.
Usage: python3 -I 00-access/consolidations/S0685-S0723/check_briefs_g.py"""
import csv, pathlib, re, sys
L = pathlib.Path(__file__).resolve().parents[3]
F = L / "06-theory/manuscript/review/CONSOLIDATION-S0685-S0723"; P = L / "06-theory/manuscript/review/CONSOLIDATION-S0651-S0684"
txt = {p.name: p.read_text(encoding="utf-8") for p in F.iterdir() if p.is_file()}
coms = sorted(n for n in txt if n.startswith("COMMISSION-")) + ["INTEGRATION-COMMISSION.md"]
R = []
def ck(c, ok, lab): R.append((c, bool(ok), lab))
lst = lambda n: txt[n].split("## Files you may open", 1)[1].split("\n## ", 1)[0] if "## Files you may open" in txt[n] else ""
# G1
g1 = [n for n in coms if not lst(n) or "00-access/" not in lst(n)]
ck("G1", not g1 and "working chapter files" in txt["REVIEWER-NOTE.md"], f"file list with the 00-access ban in all {len(coms)} commissions; working book banned in the note (bad: {g1})")
# G2
hits = [(n, m.group(0)) for n, t in txt.items() for m in re.finditer(r"\b(tests?|keys?|plant\w*|comparisons?|seeded|answer key)\b", t, re.I)]
ck("G2", not hits, f"no test, key, plant or comparison wording in the folder (hits for reading: {hits[:15]})")
# G3: Ch. 9 first homes equal SCOPE §2.2; nothing first-homed in §8.188-§8.194
rows = list(csv.DictReader(open(L / "06-theory/CONCEPT-REGISTER.tsv", encoding="utf-8"), delimiter="\t"))
first = {r["concept_id"]: (r["book_location"].split(";")[0].strip(), r.get("status", "")) for r in rows}
sc = txt["SCOPE.md"].split("## 2.2", 1)[1].split("## 2.3", 1)[0]
ch9 = sc.split("**Homed in Ch. 9**", 1)[1].split("**Rule:**", 1)[0]
listed = {"CON-" + x for x in re.findall(r"\b0(\d{3})\b", ch9)}
listed = {"CON-0" + x[4:] for x in listed}
reg9 = {c for c, (h, _) in first.items() if h.startswith("chapter_09/")}
span = {c for c, (h, _) in first.items() if (m := re.match(r"chapter_08/08\.(\d+)-", h)) and 188 <= int(m.group(1)) <= 194}
ck("G3", listed == reg9 and not span, f"Ch. 9 first homes: register {len(reg9)}, SCOPE {len(listed)} (listed-not-homed {sorted(listed - reg9)}, homed-not-listed {sorted(reg9 - listed)}); first-homed in §8.188-§8.194: {sorted(span)}")
# G4: paths exist; promised files on the lists; integration inputs exist in every window folder
paths = sorted({m for t in txt.values() for m in re.findall(r"`(\.\./[^`\s]+)`", t)})
miss = [p for p in paths if not (F / p).exists()]
wins = ["C194-S0685-S0691", "C195-S0692-S0703", "C196-S0706", "C197-S0707-S0711", "C198-S0712-S0718", "C199-S0719-S0720", "C200-S0721-S0723"]
inv = [f"../{w}/STEP1-INVENTORY-W1.md" for w in wins]
notl = [(n, i) for n in ("COMMISSION-D.md", "COMMISSION-D2.md", "INTEGRATION-COMMISSION.md") for i in inv if i not in lst(n)]
need = ["SETTLEMENT.md", "WINDOW-NOTES.md", "STAGE-EVENTS.tsv", "REVIEW-REPORT-W1.md", "VERIFIER-REPORT-V1.md", "VERIFIER-REPORT-V2.md"]
absent = [f"{w}/{f}" for w in wins for f in need if not (F.parent / w / f).exists()]
other = [p for p in ("06-theory/manuscript/review/CONSOLIDATION-S0378-S0402/ROLE-CLASSIFICATION-PROPOSAL.md", "06-theory/manuscript/review/CARRY-TO-S0685-ONWARD.md", "06-theory/HANDOVER-S0724.md") if not (L / p).exists()]
tsk = {n: [m for m in ("QUALIFIER-PART-A.txt", "C3-TERMS.tsv") if m in txt[n].split("## Files you may open", 1)[-1] and m not in lst(n)] for n in coms}
tsk = {k: v for k, v in tsk.items() if v}
ck("G4", not miss and not notl and not absent and not other and not tsk,
   f"{len(paths)} ../ paths exist (missing {miss}); inventories listed for D, D2, integration (not {notl}); integration inputs present (absent {absent}); other inputs (absent {other}); files named in tasks but not listed ({tsk})")
# G5: never-open list = previous never-list + span's non-allowed; span's excluded = EXCLUDED-CORPUS rows in range
allowed = {r["source_id"] for r in csv.DictReader(open("/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv", encoding="utf-8"), delimiter="\t")}
excl = {r["source_id"] for r in csv.DictReader(open(L / "EXCLUDED-CORPUS.tsv", encoding="utf-8"), delimiter="\t")}
rng = {f"S{i:04d}" for i in range(685, 724)}
s24 = txt["SCOPE.md"].split("## 2.4", 1)[1].split("## 2.5", 1)[0]
def ids(s):
    out = set()
    for a, b in re.findall(r"S(\d{4})(?:[–-]S(\d{4}))?", s):
        out |= {f"S{i:04d}" for i in range(int(a), int(b or a) + 1)}
    return out
never = ids(s24.split("**Never:**", 1)[1].split("S2444", 1)[0])
exl_scope = ids(s24.split("`EXCLUDED-CORPUS.tsv` (", 1)[1].split(")", 1)[0])
nonallowed_rng = sorted(rng - allowed - excl)
prev = ids((P / "SCOPE.md").read_text(encoding="utf-8").split("**Never:**", 1)[1].split("S2444", 1)[0])
want_never = prev | set(nonallowed_rng)
ck("G5", never == want_never and exl_scope == (rng & excl),
   f"never-list = previous + span's non-allowed {nonallowed_rng} (extra {sorted(never - want_never)}, lacking {sorted(want_never - never)}); span's excluded {sorted(rng & excl)} vs SCOPE {sorted(exl_scope)}")
# G6
ck("G6", "--scope" in txt["REVIEWER-NOTE.md"] and "before** it is called an index error" in txt["REVIEWER-NOTE.md"], "R2 with --scope; the D3 check (note item 7)")
# G7: the note's items 1-9 against the previous consolidation's (folder name normalised); the differing items are printed for reading
def items(t):
    t = re.sub(r"S0\d{3}[-–]S0\d{3}", "X", t)
    return {m.group(1): m.group(2).strip() for m in re.finditer(r"^(\d+)\. (.*?)(?=^\d+\. |\Z)", t, re.M | re.S)}
a, b = items(txt["REVIEWER-NOTE.md"]), items((P / "REVIEWER-NOTE.md").read_text(encoding="utf-8"))
diff = [k for k in sorted(set(a) | set(b), key=int) if a.get(k) != b.get(k)]
ck("G7", True, f"(reading required) note items differing from S0651-S0684's: {diff}")
# G8
def norm(t, x, y): return re.sub(rf"\b{y}\b", "Z", re.sub(rf"\b{x}\b", "Z", t))
ck("G8", norm(txt["COMMISSION-D.md"], "D", "D2") == norm(txt["COMMISSION-D2.md"], "D2", "D") and "different model" in txt["COMMISSION-D.md"],
   "D and D2 identical apart from the names; a different model stated")
for c, ok, lab in R: print(("PASS" if ok else "FAIL"), c, lab)
f = [c for c, ok, _ in R if not ok]
print("\nall pass (G7 needs reading)" if not f else f"\n{len(f)} failing: {', '.join(f)}"); sys.exit(1 if f else 0)
