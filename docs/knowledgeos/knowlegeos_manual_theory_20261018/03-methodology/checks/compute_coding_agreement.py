#!/usr/bin/env python3
"""Agreement between the two blind coders of the v1.6 coding validation (decision 2026-12-02T21:33:47Z, §4).

Arithmetic only: it parses the two saved coder reports and reports, per field and before any reconciliation,
raw agreement with counts, the category spread and the sample design, and Cohen's kappa where the rule allows
it (one-code field, at least 20 items coded, at least two values occurring). Several-code fields (aspects,
detected_by) are compared per value (present or absent). Normalisation is limited to case, spacing and
punctuation; codes are not re-interpreted.

Usage: python3 checks/compute_coding_agreement.py [--markdown]
"""
import collections
import pathlib
import re
import sys

M = pathlib.Path(__file__).resolve().parent.parent
SINGLE = ["class", "rm_class", "rm_locus", "location", "consequence", "responsibility", "first_detector", "severity"]
MULTI = ["aspects", "detected_by"]
COLS = ["ID", "class", "rm_class", "rm_locus", "location", "consequence", "responsibility", "aspects", "detected_by",
        "first_detector", "severity", "reason"]


# Abbreviations each coder declared in its own report's legend, expanded word for word (no re-interpretation).
LEGEND = {
    2: {"class": {"ot": "other", "dq": "dropped qualifier", "mh": "missed home", "hm": "home misapplied or source narrowed"},
        "location": {"cl": "claims", "rec": "reconstruction or coverage", "ro": "restatements only", "tail": "tail (.4-.6)",
                     "anch": "anchors or quotations", "recs": "records", "role": "role tags"},
        "consequence": {"sq": "scope or qualifier", "fid": "fidelity only", "ha": "home added or corrected",
                        "ca": "content added", "ls": "lineage or standing", "none": "none (record or tag)"},
        "detected_by": {"pr": "paired reader", "cr": "concordance reader", "ir": "integration review"},
        "severity": {"n": "normal", "h": "high"}},
    1: {},
}


def expand(coder, field, v):
    if field == "first_detector":  # format only: compare on the reviewer named (coder 1 wrote "duty (reviewer)")
        m1 = re.search(r"\(([^)]+)\)", v)
        if m1:
            return m1.group(1)
        return "integration" if "integration" in v.lower() else v
    m = LEGEND.get(coder, {}).get(field, {})
    if field == "detected_by":
        return ", ".join(m.get(x.strip().lower(), x.strip()) for x in v.split(","))
    return m.get(v.strip().lower(), v)


def norm(v):
    v = v.strip().strip("*").strip().lower()
    v = re.sub(r"\s+", " ", v)
    v = v.replace("–", "-").replace("—", "-")
    v = re.sub(r"^tail \(\.4-\.6\)$", "tail", v)  # the rule's value "tail (.4–.6)", written short by coder 1
    return "-" if v in ("", "-", "n/a", "none") else v


def resp(v):
    m = re.match(r"\s*\**([drsop])\b", v.strip().lower())
    return m.group(1).upper() if m else norm(v)


def parse(path, coder):
    rows = {}
    for line in path.read_text(encoding="utf-8").split("\n"):
        if not re.match(r"^\|\s*I\d+\s*\|", line):
            continue
        cells = [c.strip() for c in line.strip().strip("|").split("|")]
        if len(cells) < len(COLS) - 1:
            continue
        d = dict(zip(COLS, cells))
        d = {k: (expand(coder, k, x) if k not in ("ID", "reason") else x) for k, x in d.items()}
        rows[d["ID"]] = d
    return rows


def kappa(pairs):
    n = len(pairs)
    po = sum(a == b for a, b in pairs) / n
    ca, cb = collections.Counter(a for a, _ in pairs), collections.Counter(b for _, b in pairs)
    pe = sum(ca[k] * cb[k] for k in set(ca) | set(cb)) / (n * n)
    return None if pe == 1 else (po - pe) / (1 - pe)


# The changes each coder made in the reconciliation round (RULEBOOK-v1.6-CODING-VALIDATION-RECONCILIATION-CODER-n.md,
# rows marked CHANGE TO); applied only with --reconciled.
CHANGES = {1: [("I14", "aspects", "SU, DR, EV"), ("I33", "consequence", "scope or qualifier")],
           2: [("I1", "class", "overstated lineage"), ("I8", "class", "other"), ("I27", "aspects", "PI, SU"),
               ("I40", "consequence", "home added or corrected")]}


def main():
    a = parse(M / "RULEBOOK-v1.6-CODING-VALIDATION-CODER-1.md", 1)
    b = parse(M / "RULEBOOK-v1.6-CODING-VALIDATION-CODER-2.md", 2)
    if "--reconciled" in sys.argv:
        for rows, n in ((a, 1), (b, 2)):
            for i, f, v in CHANGES[n]:
                rows[i][f] = v
    ids = [f"I{i}" for i in range(1, 51)]
    missing = [i for i in ids if i not in a or i not in b]
    out = [f"Items: 50 (census); parsed coder 1 {len(a)}, coder 2 {len(b)}; missing in either: {missing or 'none'}", ""]
    out.append("| Field | Raw agreement (agreed of coded) | Kappa | Category spread (coder 1 / coder 2) |")
    out.append("|---|---|---|---|")
    dis = {}
    for f in SINGLE:
        conv = resp if f == "responsibility" else norm
        pairs = [(conv(a[i][f]), conv(b[i][f])) for i in ids if i in a and i in b]
        agree = sum(x == y for x, y in pairs)
        vals = {x for p in pairs for x in p}
        k = kappa(pairs) if len(pairs) >= 20 and len(vals) >= 2 else None
        sa = collections.Counter(x for x, _ in pairs)
        sb = collections.Counter(y for _, y in pairs)
        spread = "; ".join(f"{v} {sa[v]}/{sb[v]}" for v in sorted(vals))
        out.append(f"| {f} | {agree} of {len(pairs)} | {'n/a' if k is None else f'{k:.2f}'} | {spread} |")
        dis[f] = [i for i in ids if i in a and i in b and conv(a[i][f]) != conv(b[i][f])]
    for f in MULTI:
        sets = {i: ({norm(x) for x in re.split(r"[,;]", a[i][f]) if norm(x) != "-"},
                    {norm(x) for x in re.split(r"[,;]", b[i][f]) if norm(x) != "-"}) for i in ids if i in a and i in b}
        allv = sorted({v for s1, s2 in sets.values() for v in s1 | s2})
        ident = sum(s1 == s2 for s1, s2 in sets.values())
        out.append(f"| {f} (identical sets) | {ident} of {len(sets)} | — | per value below |")
        for v in allv:
            pairs = [(v in s1, v in s2) for s1, s2 in sets.values()]
            agree = sum(x == y for x, y in pairs)
            k = kappa(pairs) if len({x for p in pairs for x in p}) >= 2 else None
            n1, n2 = sum(x for x, _ in pairs), sum(y for _, y in pairs)
            out.append(f"| {f}: {v} | {agree} of {len(pairs)} | {'n/a' if k is None else f'{k:.2f}'} | present {n1}/{n2} |")
        dis[f] = [i for i, (s1, s2) in sets.items() if s1 != s2]
    out.append("")
    out.append("Disagreements by field (finding IDs):")
    for f in SINGLE + MULTI:
        out.append(f"- {f}: {', '.join(dis[f]) or 'none'}")
    print("\n".join(out))


if __name__ == "__main__":
    main()
