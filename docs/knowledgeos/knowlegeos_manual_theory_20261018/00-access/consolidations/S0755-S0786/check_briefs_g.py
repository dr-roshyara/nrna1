#!/usr/bin/env python3
"""The Governance Engineer's mechanical part of G1-G8 (CONSOLIDATION-BRIEF-TEMPLATE.md §1.3) on the briefs of the consolidation
S0755-S0786 (the Professor nrna1-67, commit ee01991cc). Written by the GE (nrna1-ba) before its judgement, independently of the
Professor's own pre-check, in the form of S0724-S0754's check_briefs_g.py. G2, G3, G5 and G7 also need a reading; this script tests
what text can show and prints what the reading must judge. No planted-gap test runs at this consolidation (commission §4; decision
2026-12-07T15:32:19Z), so any test, key, plant or comparison wording is printed for reading, and plant/seeded/answer-key wording fails.
The span's sections are read in two halves: D and D2 (§8.199-§8.201, C205-C207), E and E2 (§8.202-§8.204, C208-C210).
Usage: python3 -I 00-access/consolidations/S0755-S0786/check_briefs_g.py"""
import csv, pathlib, re, subprocess, sys
L = pathlib.Path(__file__).resolve().parents[3]
F = L / "06-theory/manuscript/review/CONSOLIDATION-S0755-S0786"; P = L / "06-theory/manuscript/review/CONSOLIDATION-S0724-S0754"
txt = {p.name: p.read_text(encoding="utf-8") for p in F.iterdir() if p.is_file()}
coms = sorted(n for n in txt if n.startswith("COMMISSION-")) + ["INTEGRATION-COMMISSION.md"]
R = []
def ck(c, ok, lab): R.append((c, bool(ok), lab))
lst = lambda n: txt[n].split("## Files you may open", 1)[1].split("\n## ", 1)[0] if "## Files you may open" in txt[n] else ""
# G1
g1 = [n for n in coms if not lst(n) or "00-access/" not in lst(n)]
ck("G1", len(coms) == 9 and not g1 and "working chapter files" in txt["REVIEWER-NOTE.md"],
   f"file list with the 00-access ban in all {len(coms)} commissions (expected 9); working book banned in the note (bad: {g1})")
# G2 (no test runs here)
hits = [(n, m.group(0), t[max(0, m.start() - 50):m.end() + 30].replace("\n", " ")) for n, t in txt.items()
        for m in re.finditer(r"\b(tests?|keys?|plant\w*|comparisons?|seeded|answer key|planted|compar\w+)\b", t, re.I)]
bad = [h for h in hits if re.match(r"plant|seeded|answer key", h[1], re.I)]
ck("G2", not bad, f"no plant, seeded or answer-key wording (bad: {bad}); {len(hits)} test/key/comparison hits printed below for reading")
# G3: concepts first-homed in Ch. 0-1 equal SCOPE §2.2's list; none first-homed in §8.199-§8.204; book changes since S0724-S0754's settlement
rows = list(csv.DictReader(open(L / "06-theory/CONCEPT-REGISTER.tsv", encoding="utf-8"), delimiter="\t"))
first = {r["concept_id"]: r["book_location"].split(";")[0].strip() for r in rows}
# first home in Ch. 0-1, written as a path or as "Ch. 0 §"/"Ch. 1 §" (corrected after the first run, which read the path form only);
# plus the rows with no home in the text yet that SCOPE §2.2 lists as recorded there
h01 = {c for c, h in first.items() if h.startswith(("chapter_00/", "chapter_01/")) or re.match(r"Ch\. [01] §", h)}
h01 |= {r["concept_id"] for r in rows if r["book_location"].startswith("none in the text yet") and "Ch. 1" in r["book_location"]}
hsp = sorted(c for c, h in first.items() if (m := re.match(r"chapter_08/08\.(\d+)-", h)) and 199 <= int(m.group(1)) <= 204)
s22 = txt["SCOPE.md"].split("## 2.2", 1)[1].split("## 2.3", 1)[0]
listed = set(re.findall(r"CON-\d{4}", s22.split("**Homed in §8.199", 1)[0]))
cited_only = {"CON-0033"}
ch = subprocess.run(["git", "-C", str(L), "diff", "--name-only", "eaad144c9", "ee01991cc", "--", "06-theory/manuscript", "06-theory/THEORY-MAP.md",
                     "06-theory/CONCEPT-REGISTER.tsv"], capture_output=True, text=True).stdout.split()
ch = [c.split("knowlegeos_manual_theory_20261018/", 1)[1] for c in ch]
expect = lambda c: "/review/" in c or re.search(r"chapter_08/08\.(199|20[0-4])-", c) or c.endswith(
    ("08.00-index.md", "08.99-change-log.md", "chapter_08/TODO.md", "THEORY-MAP.md", "08.SUMMARY.md", "BOOK-OUTLINE.md"))
odd = [c for c in ch if not expect(c)]
ck("G3", (listed - cited_only) == h01 and not hsp and not odd and "Ch. 0 and Ch. 1" in txt["SCOPE.md"],
   f"first-homed in Ch. 0-1: register {len(h01)}, SCOPE §2.2 {len(listed - cited_only)} (register only {sorted(h01 - listed)}, SCOPE only "
   f"{sorted(listed - cited_only - h01)}); first-homed in §8.199-§8.204 {hsp}; book files changed since eaad144c9 outside the expected set: {odd}")
# G4
paths = sorted({m for t in txt.values() for m in re.findall(r"`(\.\./[^`\s]+)`", t)})
miss = [p for p in paths if not (F / p).exists()]
W1, W2 = ["C205-S0755-S0761", "C206-S0763-S0767", "C207-S0768-S0773"], ["C208-S0774-S0778", "C209-S0779-S0783", "C210-S0784-S0786"]
inv = lambda ws: [f"{w}/STEP1-INVENTORY-W1.md" for w in ws]
notl = [(n, i) for n, ws in (("COMMISSION-D.md", W1), ("COMMISSION-D2.md", W1), ("COMMISSION-E.md", W2), ("COMMISSION-E2.md", W2),
                             ("INTEGRATION-COMMISSION.md", W1 + W2)) for i in inv(ws) if i not in lst(n)]
cross = [(n, i) for n, ws in (("COMMISSION-D.md", W2), ("COMMISSION-D2.md", W2), ("COMMISSION-E.md", W1), ("COMMISSION-E2.md", W1)) for i in inv(ws) if i in lst(n)]
need = ["SETTLEMENT.md", "WINDOW-NOTES.md", "STAGE-EVENTS.tsv", "VERIFIER-REPORT-V1.md", "STEP1-INVENTORY-W1.md"]
absent = [f"{w}/{f}" for w in W1 + W2 for f in need if not (F.parent / w / f).exists()]
absent += [f"{w}/REVIEW(-REPORT)-W1.md" for w in W1 + W2 if not ((F.parent / w / "REVIEW-REPORT-W1.md").exists() or (F.parent / w / "REVIEW-W1.md").exists())]
other = [p for p in ("06-theory/manuscript/review/CONSOLIDATION-S0378-S0402/ROLE-CLASSIFICATION-PROPOSAL.md", "06-theory/manuscript/review/CARRY-TO-S0755-ONWARD.md",
                     "06-theory/manuscript/review/C210-S0784-S0786/HANDOVER-PROFESSOR-C210.md") if not (L / p).exists()]
tsk = {n: [m for m in ("QUALIFIER-PART-A.txt", "C3-TERMS.tsv") if m in txt[n].split("## Files you may open", 1)[-1] and m not in lst(n)] for n in coms}
tsk = {k: v for k, v in tsk.items() if v}
ck("G4", not miss and not notl and not cross and not absent and not other and not tsk,
   f"{len(paths)} ../ paths exist (missing {miss}); inventories listed for D/D2 (C205-C207), E/E2 (C208-C210), integration (all six) (not {notl}; "
   f"crossed {cross}); window inputs present (absent {absent}); other inputs (absent {other}); files named in tasks but not listed ({tsk})")
# G5
allowed = {r["source_id"] for r in csv.DictReader(open("/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1/docs/knowledgeos/knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv", encoding="utf-8"), delimiter="\t")}
excl = {r["source_id"] for r in csv.DictReader(open(L / "EXCLUDED-CORPUS.tsv", encoding="utf-8"), delimiter="\t")}
rng = {f"S{i:04d}" for i in range(755, 787)}
def ids(s):
    out = set()
    for a, b in re.findall(r"S(\d{4})(?:[–-]S(\d{4}))?", s):
        out |= {f"S{i:04d}" for i in range(int(a), int(b or a) + 1)}
    return out
never = ids(txt["SCOPE.md"].split("## 2.4", 1)[1].split("## 2.5", 1)[0].split("**Never:**", 1)[1].split("S2444", 1)[0])
prev = ids((P / "SCOPE.md").read_text(encoding="utf-8").split("**Never:**", 1)[1].split("S2444", 1)[0])
nonallowed_rng = sorted(rng - allowed - excl)
want = prev | set(nonallowed_rng)
ck("G5", never == want and not (rng & excl),
   f"never-list = S0724-S0754's + span's non-allowed {nonallowed_rng} (extra {sorted(never - want)}, lacking {sorted(want - never)}); "
   f"span's excluded per EXCLUDED-CORPUS {sorted(rng & excl)} (none expected; the list itself is named)")
# G6
ck("G6", "--scope" in txt["REVIEWER-NOTE.md"] and "before** it is called an index error" in txt["REVIEWER-NOTE.md"], "R2 with --scope; the D3 check (note item 7)")
# G7
def items(t):
    t = re.sub(r"S0\d{3}[-–]S0\d{3}", "X", t)
    return {m.group(1): m.group(2).strip() for m in re.finditer(r"^(\d+)\. (.*?)(?=^\d+\. |\Z)", t, re.M | re.S)}
a, b = items(txt["REVIEWER-NOTE.md"]), items((P / "REVIEWER-NOTE.md").read_text(encoding="utf-8"))
diff = [k for k in sorted(set(a) | set(b), key=int) if a.get(k) != b.get(k)]
ck("G7", True, f"(reading required) note items differing from S0724-S0754's: {diff}")
# G8
def norm(t, x, y): return re.sub(rf"\b{y}\b", "Z", re.sub(rf"\b{x}\b", "Z", t))
g8 = [(x, y) for x, y in (("D", "D2"), ("E", "E2")) if norm(txt[f"COMMISSION-{x}.md"], x, y) != norm(txt[f"COMMISSION-{y}.md"], y, x)
      or "different model" not in txt[f"COMMISSION-{x}.md"]]
ck("G8", not g8, f"D and D2, E and E2 identical apart from the names; a different model stated (bad: {g8})")
for c, ok, lab in R: print(("PASS" if ok else "FAIL"), c, lab)
print("\nG2 hits for reading:"); [print(" ", h) for h in hits]
f = [c for c, ok, _ in R if not ok]
print("\nall pass (G2, G3, G5, G7 need reading)" if not f else f"\n{len(f)} failing: {', '.join(f)}"); sys.exit(1 if f else 0)
