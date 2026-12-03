#!/usr/bin/env python3
"""Draw the S0651 coding test's item list from the settlement's TRACEABILITY.tsv (27ac035ba; decision 2026-12-03T10:47:44Z,
Q-A1: all items less the excluded). One item per confirmed finding; a merged pair ("E-01=E2 F8(a, part)") is one item;
ranges ("A-11-A-26") are expanded; a bare "F04" after "D2 F03" takes D2's prefix. Items are numbered in a random order drawn
with a fixed seed, so that the numbers do not carry the reviewer, the section or the integration's grouping.
Writes ITEM-LIST.tsv and SHA256-ITEM-LIST.txt beside this file. Deterministic: the same input and seed give the same list.
Usage: python3 -I draw_item_list.py"""
import csv, hashlib, pathlib, random, re
HERE = pathlib.Path(__file__).resolve().parent
TR = HERE.parents[1] / "06-theory/manuscript/review/CONSOLIDATION-S0651-S0684/TRACEABILITY.tsv"
SEED = 20261203
PLANTED = {"A3": "planted-gap protocol (A-03, plant P1)", "B3": "planted-gap protocol (B-05=H-01, plant P2)",
           "S17": "planted-gap protocol (E's coverage row on S0674 item 7, plant P4)"}
REJECTED = {"S57": "rejected at the settlement (the integration's reasons)"}
IN_QUESTION = {"S55": "no (in question at Q-A6: recorded, no edit; 08.99 is history)",
               "H2": "no (in question at Q-A6: a recommendation, not a correction)",
               "C6": "no (in question at Q-A6: a question answered by the Q2 ruling, no edit)"}
UNAVAILABLE = {"E-03", "E-05", "E-07", "E-08", "E-09", "E-10", "E-11", "E-12", "E-15",
               "E2 F1", "E2 F2", "E2 F10", "E2 F11", "E2 F12", "E2 F18", "E2 F15", "E2 F16"}   # proposal §6.3


def split_top(cell):
    out, depth, cur = [], 0, ""
    for ch in cell:
        depth += ch == "("; depth -= ch == ")"
        if ch in ";," and depth == 0:
            out.append(cur.strip()); cur = ""
        else:
            cur += ch
    return [p for p in out + [cur.strip()] if p]


def items_of(cell):
    cell = cell.replace("integration (hand-found)", "INT-S58")
    res, prefix = [], ""
    for p in split_top(cell):
        m = re.fullmatch(r"([ABCDGH])-(\d+)\s*-\s*\1-(\d+)", p)
        if m:
            w = len(m.group(2))
            res += [f"{m.group(1)}-{i:0{w}d}" for i in range(int(m.group(2)), int(m.group(3)) + 1)]
            continue
        if re.fullmatch(r"F\d+.*", p) and prefix:
            p = f"{prefix} {p}"
        m2 = re.search(r"\b(D2|E2) F", p)
        if m2:
            prefix = m2.group(1)
        res.append(p.replace("=", " = "))
    return res


def base(i):
    return re.sub(r"(\(.*|(?<=\d)[ab])$", "", i.strip())


rows = list(csv.DictReader(open(TR, encoding="utf-8"), delimiter="\t"))
lines = []
for r in rows:
    for it in items_of(r["reviewers"]):
        ids = [base(x) for x in it.split(" = ")]
        exc = PLANTED.get(r["id"]) or REJECTED.get(r["id"]) or IN_QUESTION.get(r["id"], "no")
        lines.append({"item": "", "reviewer_ids": it, "traceability_row": r["id"], "excluded": exc,
                      "unavailable_reference": "yes" if set(ids) & UNAVAILABLE else "no"})
numbered = [l for l in lines if l["excluded"].startswith("no")]
order = list(range(len(numbered)))
random.Random(SEED).shuffle(order)
for n, idx in enumerate(order, 1):
    numbered[idx]["item"] = str(n)
for l in lines:
    l["item"] = l["item"] or "—"
lines.sort(key=lambda l: (l["item"] == "—", int(l["item"]) if l["item"].isdigit() else 0))
out = HERE / "ITEM-LIST.tsv"
with open(out, "w", encoding="utf-8", newline="") as f:
    w = csv.DictWriter(f, ["item", "reviewer_ids", "traceability_row", "excluded", "unavailable_reference"], delimiter="\t",
                       lineterminator="\n")
    w.writeheader(); w.writerows(lines)
(HERE / "SHA256-ITEM-LIST.txt").write_text(f"{hashlib.sha256(out.read_bytes()).hexdigest()}  ITEM-LIST.tsv\n", encoding="utf-8")
print(f"{len(lines)} lines; {len(numbered)} numbered; "
      f"{sum(l['excluded'].startswith('planted') for l in lines)} planted-gap; {sum(l['excluded'].startswith('rejected') for l in lines)} rejected; "
      f"{sum('in question' in l['excluded'] for l in lines)} in question; {sum(l['unavailable_reference'] == 'yes' for l in lines)} reference unavailable")
