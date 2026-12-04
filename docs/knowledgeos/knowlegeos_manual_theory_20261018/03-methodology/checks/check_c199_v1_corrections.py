#!/usr/bin/env python3
"""The GE's string check on C199's corrections after V1 (VERIFIER-REPORT-V1.md, sha256 4a54c6c2…, 32699c082), before V2's commission.
An EVIDENCE check of exact strings against V1's stated fixes, NOT a fidelity judgement (V2 judges). Written after the corrections
were applied (they reached the GE applied); its expected strings are V1's, fixed in the committed report, except X-02 and X-15,
the Professor's own wording, which V2 judges and which go to the Principal if V2 does not accept them (standing default, 07:15:22Z).
C1 V1's fixes present where V1 names them   C2 replaced wordings absent   C3 SETTLEMENT head reads awaiting V2 / not committed
C4 every §10 row names its origin   C5 STAGE-EVENTS keeps its `read` row and has an appended `correct` row
Usage: python3 -I 03-methodology/checks/check_c199_v1_corrections.py"""
import pathlib, re, sys
L = pathlib.Path(__file__).resolve().parent.parent.parent; T = L / "06-theory"; C8 = T / "manuscript/chapter_08"
F = T / "manuscript/review/C199-S0719-S0720"; st = (F / "SETTLEMENT.md").read_text(encoding="utf-8")
sec = lambda n: st.split(f"## {n}.", 1)[1].split("\n## ", 1)[0] if f"## {n}." in st else ""
sf = next(C8.glob("08.193-*.md")).read_text(encoding="utf-8")
first = lambda p, pre: next((l for l in p.read_text(encoding="utf-8").splitlines() if l.startswith(pre)), "")
idx = first(C8 / "08.00-index.md", "| 8.193 |"); mp = first(T / "THEORY-MAP.md", "- **Window C199**")
log = "\n".join(l for l in (C8 / "08.99-change-log.md").read_text(encoding="utf-8").splitlines() if "C199" in l)
w10 = (F / "W10-DEPENDENCY.md").read_text(encoding="utf-8"); ev = (F / "STAGE-EVENTS.tsv").read_text(encoding="utf-8")
line = lambda pre: next((l for l in sf.splitlines() if l.startswith(pre)), "")
c1h, c2h, c3h = line("**C1."), line("**C2."), line("**C3."); across = line("- **Across the sources.**")
fix = [("X-01 Across", across, 'S0720\'s synthesis reports the texts themselves ("From the texts:", L23–34, L44–45)'),
       ("X-01 Across L439", across, '"the previous synthesis" (L439)'),
       ("X-02 Across (Professor)", across, "S0719 reports a document"),
       ("X-03 C1 header", c1h, "MORE OBSERVATIONS ≠ MORE COMPLETE KNOWLEDGE as L514 and L522"),
       ("X-04 C1 header", c1h, "the preorder by dimensions one of two candidate orderings (§8.190 C2 [Ded] (b)), not shown to be the order of completeness [Int]"),
       ("X-05 C1 body", sf, "the preorder by dimensions is one of two candidate orderings, not shown to be the order of completeness [Int]"),
       ("X-06 C2 body", sf, "a coverage percentage, as a ratio of counts, that has a value only for a finite relevant set (§8.189 C1 [Ded])"),
       ("X-07 C2 header", c2h, "a coverage percentage as a ratio of counts with a value only for a finite relevant set"),
       ("X-08 C3 header", c3h, 'its "an infinite set" (L1713) not said to be D*, and D* "may be unbounded" (L1988)'),
       ("X-09 C3 body", sf, 'its "it" is complete knowledge or, as the reply renders it, the knowledge space (L1469)'),
       ("X-10 C3 header", c3h, "(the Principal's, as the reply formulates it, L1986–1988)"),
       ("X-13 .5", sf, "The central hypothesis (the Principal's, as the reply formulates it, S0720 L1986–1988)"),
       ("X-14 C3 body", sf, "not, by that alone, as more complete knowledge (§8.190.6) [Int]"),
       ("X-15 .4 (Professor)", sf, "holds that it does not follow that a state is more complete whenever it knows more dimensions"),
       ("X-16 .4", sf, "by Ω and D* infinite, a reading (C1, C3)"),
       ("X-17 index", idx, "agreed in direction with E10's licence (CON-0083, provisional; within §5.4 C4's limits) and a contract universe (§5.4 C4, limit 3; §8.190 C2), E10's and limit 3's source S0721 not shown independent"),
       ("X-18 index", idx, "a coverage percentage, as a ratio of counts, with a value only for a finite relevant set, §8.189 C1 [Ded]"),
       ("X-19 index", idx, "new only as a kind of the unrepresented"),
       ("X-20 index", idx, "K_t ≠ K* for every finite t under D* infinite, a reading (§8.189 C1), and finite K_t [Ded, restated]"),
       ("X-21 map", mp, "needing no infinite premise [Int]"),
       ("X-22 map", mp, "E10's licence (CON-0083, provisional; within §5.4 C4's limits) and a contract universe (§5.4 C4, limit 3), their source S0721 not shown independent"),
       ("X-23 map", mp, "K_t ≠ K* for every finite t under D* infinite, a reading, and finite K_t [Ded, restated]"),
       ("X-24 change log", log, 'modes of knowing and meta-knowledge\'s "why" homed at §8.147 C1'),
       ("X-25 W10", w10, "that each source was read whole between its start and its close is the Professor's statement, not shown by the stamps"),
       ("X-27 §1 W1-01", sec(1), "one of two candidate orderings, not shown to be the order of completeness"),
       ("X-29 §3 E-2", sec(3), "§8.189 C1 would add a verdict"),
       ("X-30 §3 App. D", sec(3), "'Exhaust(ed/ion)' remains in the sources' wording"),
       ("X-31 §3 W1-15 (c)", sec(3), "that each source was read whole between them is the Professor's statement, not shown by the stamps"),
       ("X-32 §3 W1-02", sec(3), "T8-12, itself a development candidate naming S0719, takes it")]
miss = [k for k, t, s in fix if s not in t]
n_hyp = sf.count("(the Principal's, as the reply formulates it,")
if n_hyp < 4: miss.append(f"X-10–X-13 insertion in header, roles, body and .5 ({n_hyp} of 4)")
old = [("§8.193", sf, "both report a document"), ("§8.193", sf, "MORE COMPLETE KNOWLEDGE as L522"),
       ("§8.193", sf, "a coverage percentage with a value only for a finite relevant set"),
       ("§8.193", sf, "the preorder by dimensions a candidate ordering, not completeness"),
       ("index 208", idx, "a coverage percentage with a value only for a finite relevant set"),
       ("index 208", idx, "new as a kind of the unrepresented"),
       ("map 367", mp, "needing no infinite premise,"), ("change log", log, "modes of knowing and meta-knowledge homed"),
       ("SETTLEMENT §1", sec(1), "a candidate ordering, not completeness"),
       ("SETTLEMENT §3", sec(3), "a new candidate from one window is not warranted (§2 step 2)")]
hits = [f"{k}: {o}" for k, t, o in old if o in t]
head = next((l for l in st.splitlines() if l.startswith("**Status:")), "")
h3 = [x for x, ok in (("awaiting V2", "awaiting its second verifier" in head), ("not committed", "not committed" in head)) if not ok]
rows = [l for l in sec(10).splitlines() if re.match(r"^\| X-\d", l)]
noorig = [l.split("|")[1].strip() for l in rows if not l.rstrip().rstrip("|").split("|")[-1].strip()]
evrows = [l.split("\t")[0] for l in ev.splitlines() if l.strip()]
c5 = [x for x, ok in (("read row kept", "read" in evrows), ("correct row appended", any(r == "correct" for r in evrows))) if not ok]
R = [("C1", not miss, f"V1's fixes present ({len(fix) + 1})", miss), ("C2", not hits, "replaced wordings absent", hits),
     ("C3", not h3, "SETTLEMENT head", h3), ("C4", len(rows) >= 33 and not noorig, f"every X row names its origin ({len(rows)} rows)", noorig),
     ("C5", not c5, "STAGE-EVENTS", c5)]
for c, ok, l, dd in R: print(("PASS " if ok else "FAIL ") + c + " " + l + ("" if ok else f" ({dd})"))
f = [c for c, ok, *_ in R if not ok]; print("\nall checks pass" if not f else f"\n{len(f)} failing: {', '.join(f)}"); sys.exit(1 if f else 0)
