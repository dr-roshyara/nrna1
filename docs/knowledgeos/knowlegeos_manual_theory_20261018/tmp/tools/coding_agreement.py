#!/usr/bin/env python3
"""Agreement, reconciliation and unresolved differences for the S0651 coding test (package B; decision
2026-12-03T09:51:24Z), as the frozen baseline's §10 defines them (RULEBOOK-v1.6-S0651-TEST-BASELINE-DRAFT.md):
raw agreement with counts, computed before reconciliation; the category spread; Cohen's kappa for a one-code field only
where at least 20 items are coded and at least two values occur; several-code fields per value (present or absent), never
identity of the sets; one reconciliation round, each coder changing only its own disagreements, once; unresolved items
counted apart with the figure under each coder's code. "unavailable" is counted apart, not as agreement.
It computes; it judges nothing: no threshold, no verdict on sufficiency (the Principal judges).
Sheets are TSV with columns item, field, code, reason (several codes separated by "; ").
Usage: python3 -I coding_agreement.py <coder-a.tsv> <coder-b.tsv> [<changes-a.tsv> <changes-b.tsv>]"""
import collections, csv, sys

ONE = ["class", "reconstruction-miss class", "locus", "location", "consequence", "responsibility", "severity"]
SEVERAL = ["aspects"]
UNTESTABLE = ["detected by", "Part B", "first detector"]   # Decision 1 §3: untestable on the S0651 set
UNAVAILABLE = "unavailable"


class SheetError(Exception):
    pass


def parse_rows(rows):
    s = {}
    for r in rows:
        k = (r["item"].strip(), r["field"].strip())
        if k in s:
            raise SheetError(f"item {k[0]} field {k[1]} coded twice")
        s[k] = (r["code"].strip(), r.get("reason", "").strip())
    return s


def parse_changes(rows):
    return parse_rows(rows)


def read_tsv(path):
    with open(path, encoding="utf-8") as f:
        return list(csv.DictReader(f, delimiter="\t"))


def check_fields(s):
    for _, field in s:
        if field in UNTESTABLE:
            raise SheetError(f"field {field!r} is untestable on this dataset and is not coded")
        if field not in ONE + SEVERAL:
            raise SheetError(f"unknown field {field!r}")


def _items(a, b, field):
    ia = {i for i, f in a if f == field}
    ib = {i for i, f in b if f == field}
    if ia != ib:
        raise SheetError(f"{field}: the coders' item lists differ ({sorted(ia ^ ib)[:5]})")
    return sorted(ia, key=lambda x: (len(x), x))


def kappa(pairs):
    n = len(pairs)
    values = {v for p in pairs for v in p}
    if n < 20:
        return None, f"withheld: fewer than 20 items coded ({n})"
    if len(values) < 2:
        return None, "withheld: only one value occurs"
    po = sum(x == y for x, y in pairs) / n
    ca_, cb = collections.Counter(x for x, _ in pairs), collections.Counter(y for _, y in pairs)
    pe = sum(ca_[v] * cb[v] for v in values) / (n * n)
    if pe == 1:
        return None, "withheld: chance agreement is 1"
    return (po - pe) / (1 - pe), "computed"


def field_agreement(a, b, field):
    items = _items(a, b, field)
    pairs, unavailable = [], 0
    for i in items:
        x, y = a[(i, field)][0], b[(i, field)][0]
        if UNAVAILABLE in (x, y):
            unavailable += 1
            continue
        pairs.append((x, y))
    k, note = kappa(pairs)
    return {"coded": len(pairs), "agreed": sum(x == y for x, y in pairs), "unavailable": unavailable,
            "spread_a": dict(collections.Counter(x for x, _ in pairs)), "spread_b": dict(collections.Counter(y for _, y in pairs)),
            "kappa": k, "kappa_note": note, "disagreements": [i for i in items
                                                             if UNAVAILABLE not in (a[(i, field)][0], b[(i, field)][0])
                                                             and a[(i, field)][0] != b[(i, field)][0]]}


def _set(code):
    return {c.strip() for c in code.split(";") if c.strip()}


def several_agreement(a, b, field):
    items = _items(a, b, field)
    values = sorted(set().union(*[_set(a[(i, field)][0]) | _set(b[(i, field)][0]) for i in items]) - {UNAVAILABLE}) if items else []
    out = {}
    for v in values:
        pairs = [(v in _set(a[(i, field)][0]), v in _set(b[(i, field)][0])) for i in items]
        k, note = kappa(pairs)
        out[v] = {"coded": len(pairs), "agreed": sum(x == y for x, y in pairs), "kappa": k, "kappa_note": note}
    return out


def reasons_missing(s):
    return sum(1 for code, reason in s.values() if not reason)


def reconcile(a, b, ca_, cb, field):
    items = _items(a, b, field)
    dis = {i for i in items if a[(i, field)][0] != b[(i, field)][0]}
    for changes in (ca_, cb):
        for (i, f), _ in changes.items():
            if f == field and i not in dis:
                raise SheetError(f"item {i}: a coder may change only its own disagreements")
    rec, unresolved = {}, []
    for i in items:
        x = ca_.get((i, field), a[(i, field)])[0]
        y = cb.get((i, field), b[(i, field)])[0]
        if x == y:
            rec[i] = x
        else:
            unresolved.append(i)
    under_a = collections.Counter(rec.values()) + collections.Counter(ca_.get((i, field), a[(i, field)])[0] for i in unresolved)
    under_b = collections.Counter(rec.values()) + collections.Counter(cb.get((i, field), b[(i, field)])[0] for i in unresolved)
    return {"reconciled": rec, "unresolved": unresolved, "under_coder_a": dict(under_a), "under_coder_b": dict(under_b)}


def report_markdown(results):
    lines = ["| Field | Coded by both | Agreed | Raw agreement | Kappa | Unavailable |", "|---|---|---|---|---|---|"]
    for field, r in results.items():
        raw = f"{r['agreed']}/{r['coded']}" if r["coded"] else "—"
        k = f"{r['kappa']:.3f}" if r["kappa"] is not None else r["kappa_note"]
        lines.append(f"| {field} | {r['coded']} | {r['agreed']} | {raw} | {k} | {r.get('unavailable', 0)} |")
    return "\n".join(lines) + "\n\nInitial agreement, computed before reconciliation. Counts, not judgements.\n"


def main(argv):
    a, b = parse_rows(read_tsv(argv[1])), parse_rows(read_tsv(argv[2]))
    check_fields(a); check_fields(b)
    res = {f: field_agreement(a, b, f) for f in ONE if any(k[1] == f for k in a)}
    print(report_markdown(res))
    for f in SEVERAL:
        if any(k[1] == f for k in a):
            for v, r in several_agreement(a, b, f).items():
                kv = f"{r['kappa']:.3f}" if r['kappa'] is not None else r['kappa_note']
                print(f"{f} / {v}: {r['agreed']}/{r['coded']}, kappa {kv}")
    print(f"\nreasons missing: coder A {reasons_missing(a)}, coder B {reasons_missing(b)}")
    if len(argv) == 5:
        ca_, cb = parse_changes(read_tsv(argv[3])), parse_changes(read_tsv(argv[4]))
        for f in res:
            out = reconcile(a, b, ca_, cb, f)
            print(f"\n{f}: reconciled {len(out['reconciled'])}, unresolved {len(out['unresolved'])} {out['unresolved']}; "
                  f"under A {out['under_coder_a']}; under B {out['under_coder_b']}")


if __name__ == "__main__":
    if len(sys.argv) not in (3, 5) or "-h" in sys.argv or "--help" in sys.argv:
        print(__doc__); sys.exit(0 if "-h" in sys.argv or "--help" in sys.argv else 2)
    main(sys.argv)
