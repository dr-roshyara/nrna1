#!/usr/bin/env python3
"""The Governance Engineer's mechanical part of G1-G8 (CONSOLIDATION-BRIEF-TEMPLATE.md §1.3) on the briefs of the consolidation
S0724-S0754 (the Professor nrna1-81, commit 82144181b). Written by the GE (nrna1-bf) before its judgement, independently of the
Professor's own pre-check, in the form of S0685-S0723's check_briefs_g.py. G2, G3, G5 and G7 also need a reading; this script tests
what text can show and prints what the reading must judge. A planted-gap test runs at this consolidation (decision 07:39:54Z), so
G2's hits are printed in full.
Usage: python3 -I 00-access/consolidations/S0724-S0754/check_briefs_g.py"""
import csv, pathlib, re, subprocess, sys
L = pathlib.Path(__file__).resolve().parents[3]
F = L / "06-theory/manuscript/review/CONSOLIDATION-S0724-S0754"; P = L / "06-theory/manuscript/review/CONSOLIDATION-S0685-S0723"
txt = {p.name: p.read_text(encoding="utf-8") for p in F.iterdir() if p.is_file()}
coms = sorted(n for n in txt if n.startswith("COMMISSION-")) + ["INTEGRATION-COMMISSION.md"]
R = []
def ck(c, ok, lab): R.append((c, bool(ok), lab))
lst = lambda n: txt[n].split("## Files you may open", 1)[1].split("\n## ", 1)[0] if "## Files you may open" in txt[n] else ""
# G1
g1 = [n for n in coms if not lst(n) or "00-access/" not in lst(n)]
ck("G1", not g1 and "working chapter files" in txt["REVIEWER-NOTE.md"], f"file list with the 00-access ban in all {len(coms)} commissions; working book banned in the note (bad: {g1})")
# G2 (reading required: a test runs)
hits = [(n, m.group(0), t[max(0, m.start() - 50):m.end() + 30].replace("\n", " ")) for n, t in txt.items() for m in re.finditer(r"\b(tests?|keys?|plant\w*|comparisons?|seeded|answer key|planted)\b", t, re.I)]
bad = [h for h in hits if re.match(r"plant|seeded|answer key", h[1], re.I)]
ck("G2", not bad, f"no plant, seeded or answer-key wording; {len(hits)} test/key/comparison hits printed below for reading")
# G3: nothing first-homed in Ch. 10 or §8.195-§8.198; book outside the scope unchanged since S0685-S0723's settlement except as SCOPE says
rows = list(csv.DictReader(open(L / "06-theory/CONCEPT-REGISTER.tsv", encoding="utf-8"), delimiter="\t"))
first = {r["concept_id"]: r["book_location"].split(";")[0].strip() for r in rows}
h10 = sorted(c for c, h in first.items() if h.startswith("chapter_10/"))
hsp = sorted(c for c, h in first.items() if (m := re.match(r"chapter_08/08\.(\d+)-", h)) and 195 <= int(m.group(1)) <= 198)
ch = subprocess.run(["git", "-C", str(L), "diff", "--name-only", "20f32a948", "82144181b", "--", "06-theory/manuscript", "06-theory/THEORY-MAP.md", "06-theory/CONCEPT-REGISTER.tsv"], capture_output=True, text=True).stdout.split()
ch = [c.split("knowlegeos_manual_theory_20261018/", 1)[1] for c in ch]
expect = lambda c: "/review/" in c or re.search(r"chapter_08/08\.(19[5-8])-", c) or c.endswith(("08.00-index.md", "08.99-change-log.md", "chapter_08/TODO.md", "THEORY-MAP.md", "08.SUMMARY.md", "BOOK-OUTLINE.md"))
odd = [c for c in ch if not expect(c)]
ck("G3", not h10 and not hsp and not odd and "Ch. 10" in txt["SCOPE.md"], f"first-homed in Ch. 10 {h10}, in §8.195-§8.198 {hsp}; book files changed since 20f32a948 outside the expected set: {odd}")
# G4
paths = sorted({m for t in txt.values() for m in re.findall(r"`(\.\./[^`\s]+)`", t)})
miss = [p for p in paths if not (F / p).exists()]
wins = ["C201-S0724-S0730", "C202-S0731-S0736", "C203-S0737-S0745", "C204-S0746-S0754"]
inv = [f"{w}/STEP1-INVENTORY-W1.md" for w in wins]
notl = [(n, i) for n in ("COMMISSION-D.md", "COMMISSION-D2.md", "INTEGRATION-COMMISSION.md") for i in inv if i not in lst(n)]
need = ["SETTLEMENT.md", "WINDOW-NOTES.md", "STAGE-EVENTS.tsv", "REVIEW-REPORT-W1.md", "VERIFIER-REPORT-V1.md", "STEP1-INVENTORY-W1.md"]
absent = [f"{w}/{f}" for w in wins for f in need if not (F.parent / w / f).exists()]
other = [p for p in ("06-theory/manuscript/review/CONSOLIDATION-S0378-S0402/ROLE-CLASSIFICATION-PROPOSAL.md", "06-theory/manuscript/review/CARRY-TO-S0724-ONWARD.md", "06-theory/HANDOVER-S0755.md", "06-theory/HANDOVER-S0746.md") if not (L / p).exists()]
tsk = {n: [m for m in ("QUALIFIER-PART-A.txt", "C3-TERMS.tsv") if m in txt[n].split("## Files you may open", 1)[-1] and m not in lst(n)] for n in coms}
tsk = {k: v for k, v in tsk.items() if v}
ck("G4", not miss and not notl and not absent and not other and not tsk,
   f"{len(paths)} ../ paths exist (missing {miss}); inventories listed for D, D2, integration (not {notl}); window inputs present (absent {absent}); other inputs (absent {other}); files named in tasks but not listed ({tsk})")
# G5
allowed = {r["source_id"] for r in csv.DictReader(open("/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv", encoding="utf-8"), delimiter="\t")}
excl = {r["source_id"] for r in csv.DictReader(open(L / "EXCLUDED-CORPUS.tsv", encoding="utf-8"), delimiter="\t")}
rng = {f"S{i:04d}" for i in range(724, 755)}
def ids(s):
    out = set()
    for a, b in re.findall(r"S(\d{4})(?:[–-]S(\d{4}))?", s):
        out |= {f"S{i:04d}" for i in range(int(a), int(b or a) + 1)}
    return out
s24 = txt["SCOPE.md"].split("## 2.4", 1)[1].split("## 2.5", 1)[0]
never = ids(s24.split("**Never:**", 1)[1].split("S2444", 1)[0])
prev = ids((P / "SCOPE.md").read_text(encoding="utf-8").split("**Never:**", 1)[1].split("S2444", 1)[0])
nonallowed_rng = sorted(rng - allowed - excl)
want = prev | set(nonallowed_rng)
exl_scope = ids(s24.split("(S0750", 1)[0][-200:] + "(S0750" + s24.split("(S0750", 1)[1].split(")", 1)[0]) & rng if "(S0750" in s24 else set()
ck("G5", never == want and {"S0750", "S0751", "S0752", "S0753"} == (rng & excl),
   f"never-list = S0685-S0723's + span's non-allowed {nonallowed_rng} (extra {sorted(never - want)}, lacking {sorted(want - never)}); span's excluded per EXCLUDED-CORPUS {sorted(rng & excl)}")
# G6
ck("G6", "--scope" in txt["REVIEWER-NOTE.md"] and "before** it is called an index error" in txt["REVIEWER-NOTE.md"], "R2 with --scope; the D3 check (note item 7)")
# G7
def items(t):
    t = re.sub(r"S0\d{3}[-–]S0\d{3}", "X", t)
    return {m.group(1): m.group(2).strip() for m in re.finditer(r"^(\d+)\. (.*?)(?=^\d+\. |\Z)", t, re.M | re.S)}
a, b = items(txt["REVIEWER-NOTE.md"]), items((P / "REVIEWER-NOTE.md").read_text(encoding="utf-8"))
diff = [k for k in sorted(set(a) | set(b), key=int) if a.get(k) != b.get(k)]
ck("G7", True, f"(reading required) note items differing from S0685-S0723's: {diff}")
# G8
def norm(t, x, y): return re.sub(rf"\b{y}\b", "Z", re.sub(rf"\b{x}\b", "Z", t))
ck("G8", norm(txt["COMMISSION-D.md"], "D", "D2") == norm(txt["COMMISSION-D2.md"], "D2", "D") and "different model" in txt["COMMISSION-D.md"],
   "D and D2 identical apart from the names; a different model stated")
for c, ok, lab in R: print(("PASS" if ok else "FAIL"), c, lab)
print("\nG2 hits for reading:"); [print(" ", h) for h in hits]
f = [c for c, ok, _ in R if not ok]
print("\nall pass (G2, G3, G5, G7 need reading)" if not f else f"\n{len(f)} failing: {', '.join(f)}"); sys.exit(1 if f else 0)
