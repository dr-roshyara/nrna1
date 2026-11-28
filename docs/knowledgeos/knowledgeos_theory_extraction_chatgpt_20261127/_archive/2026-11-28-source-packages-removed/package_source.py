#!/usr/bin/env python3
"""Package ONE corpus source for study (Rules.md Rules 1, 17–20; index/decisions.md D-07).

One source at a time, following the source order (the Principal: "we must follow the source"):
  * the next source is the first row of batches/CORPUS-ALLOWED.tsv (the original source-ID list), in the list's own chronological order,
    that has not been packaged yet; or a named source ID;
  * refuses a source whose disk sha256 differs from the list (drift needs a ruling, Rule 18);
  * never modifies content. The package keeps the source's identity and line structure:
        === S0042 · <path> · <sha256> ===
        L0001| <original line 1>
  * writes batches/Sxxxx.md and appends one row to index/source-ledger.jsonl. A package is never rebuilt.

Usage: tools/package_source.py            # the next source in list order
       tools/package_source.py S0042      # a named source
       tools/package_source.py --dry-run
"""
import argparse
import csv
import datetime
import hashlib
import json
import os
import sys

WS = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))     # the workspace folder
REPO = os.path.dirname(os.path.dirname(os.path.dirname(WS)))          # .../nrna1
ALLOWED = os.path.join(WS, "batches", "CORPUS-ALLOWED.tsv")   # the original source-ID list (D-07)
LEDGER = os.path.join(WS, "index", "source-ledger.jsonl")
OUT = os.path.join(WS, "batches")


def load_allowed(path=ALLOWED):
    """Rows in file order (the list's chronological order). Deliberately not re-sorted by source ID."""
    with open(path, encoding="utf-8") as f:
        return list(csv.DictReader(f, delimiter="\t"))


def load_ledger(path=LEDGER):
    if not os.path.exists(path):
        return []
    with open(path, encoding="utf-8") as f:
        return [json.loads(line) for line in f if line.strip()]


def split_lines(data):
    lines = data.decode("utf-8", errors="replace").split("\n")
    return lines[:-1] if lines and lines[-1] == "" else lines


def choose(rows, packaged, sid=None):
    """The named source, or the first not-yet-packaged source in list order. Returns (row, position)."""
    for pos, r in enumerate(rows, 1):
        if (sid and r["source_id"] == sid) or (not sid and r["source_id"] not in packaged):
            return r, pos
    return None, None


def package(row, repo=REPO):
    full = os.path.join(repo, row["path"])
    if not os.path.isfile(full):
        raise SystemExit(f"{row['source_id']}: missing on disk; refused")
    with open(full, "rb") as fh:
        data = fh.read()
    if hashlib.sha256(data).hexdigest() != row["sha256"]:
        raise SystemExit(f"{row['source_id']}: disk sha256 differs from CORPUS-ALLOWED (drift); needs a ruling (Rule 18)")
    lines = split_lines(data)
    text = "\n".join([f"=== {row['source_id']} · {row['path']} · {row['sha256']} ==="]
                     + [f"L{i:04d}| {line}" for i, line in enumerate(lines, 1)]) + "\n"
    return text, len(lines)


def main(argv=None):
    ap = argparse.ArgumentParser()
    ap.add_argument("source_id", nargs="?")
    ap.add_argument("--dry-run", action="store_true")
    a = ap.parse_args(argv)
    ledger = load_ledger()
    packaged = {r["source_id"] for r in ledger}
    if a.source_id in packaged:
        sys.exit(f"{a.source_id} is already packaged; packages are never rebuilt")
    row, pos = choose(load_allowed(), packaged, a.source_id)
    if row is None:
        sys.exit("no source to package" if not a.source_id else f"{a.source_id} is not on the allowed list")
    text, n = package(row)
    rec = {"source_id": row["source_id"], "path": row["path"], "sha256": row["sha256"], "lines": n,
           "list_position": pos, "package": f"batches/{row['source_id']}.md",
           "package_sha256": hashlib.sha256(text.encode("utf-8")).hexdigest(),
           "created": datetime.datetime.now(datetime.timezone.utc).isoformat(timespec="seconds")}
    print(f"{row['source_id']} (list position {pos}): {n} lines, {row['path']}")
    if a.dry_run:
        return 0
    os.makedirs(OUT, exist_ok=True)
    with open(os.path.join(OUT, f"{row['source_id']}.md"), "w", encoding="utf-8") as f:
        f.write(text)
    with open(LEDGER, "a", encoding="utf-8") as f:
        f.write(json.dumps(rec, ensure_ascii=False) + "\n")
    return 0


if __name__ == "__main__":
    sys.exit(main())
