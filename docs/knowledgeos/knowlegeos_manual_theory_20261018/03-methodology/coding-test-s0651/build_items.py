#!/usr/bin/env python3
"""Build the S0651 coding test's stripped items (readiness §3, step 1; decision 2026-12-03T10:47:44Z) from the reviewers' own
reports and the stage-2 records. It COPIES only these columns: the site, the finding, the evidence and the proposed
correction (by their header names), and from the stage-2 records the site and the edit made. Every code column is left out:
severity, class, role, X-3, R3, window/source/settlement/location columns, the integration's basis and verdict wording, and
the reviewer's name. A merged pair gives two accounts of one item; a part of a split finding says which part.
Words that the leak check still finds in the copied text are stripped by hand afterwards, or kept with a recorded reason
(LEAK-DISPOSITIONS.tsv); this script decides none of them.
Writes ITEMS-DRAFT.tsv (columns item, text) and prints what it could not find. Usage: python3 -I build_items.py"""
import csv, pathlib, re, sys
HERE = pathlib.Path(__file__).resolve().parent
RV = HERE.parents[1] / "06-theory/manuscript/review/CONSOLIDATION-S0651-S0684"
KEEP = {"site": ("ID-site", "Section", "§"), "finding": ("Finding",), "evidence": ("Evidence",), "correction": ("Correction",)}


def cells(line):
    # split on unescaped pipes only; a cell may hold "P(1·\\|H)"
    return [c.strip().replace("\\|", "|") for c in re.split(r"(?<!\\)\|", line.strip().strip("|"))]


def report_rows(letter):
    out, head = {}, None
    for line in (RV / f"REPORT-{letter}.md").read_text(encoding="utf-8").split("\n"):
        if not line.startswith("|"):
            head = None; continue
        c = cells(line)
        if c and c[0] == "ID" and "Finding" in c:
            head = c; continue
        if head is None or set(line) <= set("|-: "):
            continue
        m = re.match(r"\**(F\d+[ab]?|[A-H]-\d+)\b", c[0])
        if not m:
            continue
        key = (f"{letter} {m.group(1)}" if letter in ("D2", "E2") else m.group(1))
        row = dict(zip(head, c))
        out[key] = {k: next((row[h] for h in hs if h in row), "") for k, hs in KEEP.items()}
    return out


def gh_blocks(letter):
    t = (RV / f"REPORT-{letter}.md").read_text(encoding="utf-8")
    out = {}
    for m in re.finditer(rf"^\*\*({letter}-\d+)\b(.*?)\*\*\s*\n(.*?)(?=^\*\*[GH]-\d|^#|\Z)", t, re.M | re.S):
        head = m.group(2)
        if letter == "G":
            site = re.sub(r"^\.\s*", "", head).split(" T0")[0].strip(" .")
        else:
            parts = [p.strip(" `") for p in head.split("·")]
            site = parts[1] if len(parts) > 1 else head
        # drop the R3 and note-text bullets: R3 is a separate duty, and the note text names the finding ID
        body = re.sub(r"^- (?:\*\*)?(?:R3|Note text)\b.*?(?=^- |\Z)", "", m.group(3), flags=re.M | re.S)
        out[m.group(1)] = {"site": site, "finding": " ".join(body.split()), "evidence": "", "correction": ""}
    return out


REP = {}
for x in ("A", "B", "C", "D", "D2", "E", "E2"):
    REP.update(report_rows(x))
for x in ("G", "H"):
    REP.update(gh_blocks(x))

EDITS = {}
for p in (1, 2, 3):
    head = None
    for line in (RV / f"STAGE2-PART-{p}.md").read_text(encoding="utf-8").split("\n"):
        if not line.startswith("|"):
            head = None; continue
        c = cells(line)
        if c and c[0].startswith("ID") and "Edit" in c:
            head = c; continue
        if head is None or set(line) <= set("|-: "):
            continue
        row = dict(zip(head, c))
        first = c[0]
        for tok in re.findall(r"\b(?:S\d+|[A-H]-\d+|(?:D2|E2) F\d+[ab]?)\b", first):
            EDITS.setdefault(tok, []).append(f"{row.get('Site', '')}: {row.get('Edit', '')}")
        for a, b, cc in re.findall(r"\b([ABC])-(\d+)\s*[–-]\s*[ABC]-(\d+)", first):
            for i in range(int(b), int(cc) + 1):
                EDITS.setdefault(f"{a}-{i:02d}", []).append(f"{row.get('Site', '')}: {row.get('Edit', '')}")

DISP = {"APPLY": "applied", "APPLY-MODIFIED": "applied with a modification", "VERIFY, then APPLY": "verified, then applied",
        "VERIFY with S36": "verified, then applied", "CARRY": "carried to a later rotation, not edited now",
        "RECORD as unhomed coverage rows": "recorded as coverage rows (TODO), no text edit",
        "APPLY (ii); RECORD (iii)-(v)": "part (ii) applied; parts (iii)-(v) recorded as coverage rows",
        "NO CHANGE (record)": "no change (recorded)", "RECORD (recommendation)": "recorded, no edit",
        "QUESTION (Q2)": "answered by a ruling, no edit", "REJECTED (to confirm)": "applied (the earlier rejection reversed)"}
TR = {r["id"]: r for r in csv.DictReader(open(RV / "TRACEABILITY.tsv", encoding="utf-8"), delimiter="\t")}
IL = [r for r in csv.DictReader(open(HERE / "ITEM-LIST.tsv", encoding="utf-8"), delimiter="\t") if r["item"].isdigit()]


def key_of(rid):
    rid = rid.strip()
    m = re.match(r"((?:D2|E2) F\d+[ab]?|[A-H]-\d+|INT-S58)", rid)
    return m.group(1) if m else rid


def norm(k):
    m = re.match(r"(D2|E2) F(\d+)([ab]?)", k)
    if not m: return [k]
    return [f"{m.group(1)} F{int(m.group(2)):02d}{m.group(3)}", f"{m.group(1)} F{int(m.group(2))}{m.group(3)}"]


missing, out = [], []
for r in sorted(IL, key=lambda r: int(r["item"])):
    parts = [p.strip() for p in r["reviewer_ids"].split(" = ")]
    accts, site = [], []
    for p in parts:
        k = key_of(p)
        if k == "INT-S58":
            # the integration's own lines (INTEGRATION-REPORT.md L226 and L176), copied; its tool-scope remark left out
            accts.append(("", {"site": "08.SUMMARY block 13, L377", "finding": 'drops "relative to the regimes listed"',
                               "evidence": 'Lines that repeat the §8.178 topic phrase without "relative to the regimes listed" need the same change',
                               "correction": ""})); continue
        rec = next((REP[n] for n in norm(k) if n in REP), None)
        if rec is None:
            missing.append(f"item {r['item']}: {p} not found in its report"); continue
        pm = re.search(r"\(([^)]*)\)(?:-\(([^)]*)\))?$", p)
        accts.append((f"(this item concerns part {pm.group(0)} of the finding) " if pm and k.startswith(("D2", "E2")) else "", rec))
    if not accts:
        continue
    tr = TR[r["traceability_row"]]
    disp = DISP.get(tr["disposition"], tr["disposition"])
    ed = []
    for tok in ([r["traceability_row"]] if r["traceability_row"].startswith("S") else [key_of(p) for p in parts]):
        for n in norm(tok):
            ed += EDITS.get(n, [])
    if not ed:
        missing.append(f"item {r['item']}: no stage-2 edit row for {r['reviewer_ids']} ({r['traceability_row']})")
    many = len(accts) > 1
    segs = [f"Site: {' / '.join(dict.fromkeys(a['site'] for _, a in accts if a['site']))}"]
    for i, (pre, a) in enumerate(accts, 1):
        lab = f" (account {i})" if many else ""
        segs.append(f"Finding{lab}: {pre}{a['finding']}")
        if a["evidence"]: segs.append(f"Evidence{lab}: {a['evidence']}")
        if a["correction"]: segs.append(f"Correction proposed{lab}: {a['correction']}")
    segs.append(f"Settlement: {disp}" + (f". Edit made: {' || '.join(dict.fromkeys(ed))}" if ed else ""))
    out.append({"item": r["item"], "text": " ¶ ".join(s.replace("\t", " ") for s in segs)})

with open(HERE / "ITEMS-DRAFT.tsv", "w", encoding="utf-8", newline="") as f:
    w = csv.DictWriter(f, ["item", "text"], delimiter="\t", lineterminator="\n", quoting=csv.QUOTE_MINIMAL)
    w.writeheader(); w.writerows(out)
print(f"{len(out)} items written; {len(missing)} gaps")
print("\n".join(missing))
