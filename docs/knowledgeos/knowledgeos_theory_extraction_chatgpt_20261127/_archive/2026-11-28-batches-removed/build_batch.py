#!/usr/bin/env python3
"""Build one corpus batch under Rules.md Rule 1 (packaging and transport unit, not a research unit).

  * Reads only index/CORPUS-ALLOWED.tsv and the corpus files it lists.
  * Takes whole sources in the ALLOWED LIST'S OWN ORDER: chronological, by date and then source ID, as the
    list was generated. It never re-sorts by source ID: IDs are identifiers, not a sequence (index/decisions.md D-06).
    Sources already in an earlier batch are skipped.
  * Normal size: up to MAX_LINES (3,000). A source longer than MAX_LINES is never split: it forms a batch of its own.
  * Refuses (skips and reports) any source whose disk sha256 differs from the allowed list (drift needs a ruling).
  * Never modifies source content. Each source keeps its ID, path, sha256 and line structure:
        === S0001 · <path> · <sha256> ===
        L0001| <original line 1>
  * Writes batches/BATCHnnn.md and appends one row to index/batch-ledger.jsonl. An existing batch is never rebuilt.

Usage: tools/build_batch.py BATCH001 [--prefix docs/knowledgeos/x/] [--dry-run]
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
ALLOWED = os.path.join(WS, "index", "CORPUS-ALLOWED.tsv")
LEDGER = os.path.join(WS, "index", "batch-ledger.jsonl")
BATCHES = os.path.join(WS, "batches")
MAX_LINES = 3000


def load_allowed(path=ALLOWED):
    """Rows in file order (the list's chronological order). Deliberately not re-sorted."""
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


def select(rows, used, prefixes=(), max_lines=MAX_LINES, repo=REPO):
    chosen, skipped, total = [], [], 0
    for r in rows:
        sid, path = r["source_id"], r["path"]
        if sid in used:
            continue
        if prefixes and not any(path.startswith(p) for p in prefixes):
            continue
        full = os.path.join(repo, path)
        if not os.path.isfile(full):
            skipped.append({"source_id": sid, "path": path, "reason": "missing on disk"})
            continue
        with open(full, "rb") as fh:
            data = fh.read()
        if hashlib.sha256(data).hexdigest() != r["sha256"]:
            skipped.append({"source_id": sid, "path": path,
                            "reason": "disk sha256 differs from CORPUS-ALLOWED (drift; needs a ruling)"})
            continue
        n = len(split_lines(data))
        if n > max_lines:                       # oversized source: alone, never split
            if chosen:
                break                           # close the current batch; it starts the next one
            chosen.append({"source_id": sid, "path": path, "sha256": r["sha256"], "lines": n, "_data": data})
            total = n
            break
        if total + n > max_lines:
            break
        chosen.append({"source_id": sid, "path": path, "sha256": r["sha256"], "lines": n, "_data": data})
        total += n
    return chosen, skipped, total


def render(chosen):
    out = []
    for c in chosen:
        out.append(f"=== {c['source_id']} · {c['path']} · {c['sha256']} ===")
        out += [f"L{i:04d}| {line}" for i, line in enumerate(split_lines(c["_data"]), 1)]
        out.append("")
    return "\n".join(out) + "\n"


def main(argv=None):
    ap = argparse.ArgumentParser()
    ap.add_argument("batch_id")
    ap.add_argument("--prefix", action="append", default=[])
    ap.add_argument("--dry-run", action="store_true")
    a = ap.parse_args(argv)
    if not (len(a.batch_id) == 8 and a.batch_id.startswith("BATCH") and a.batch_id[5:].isdigit()):
        sys.exit("batch id must be BATCHnnn")
    ledger = load_ledger()
    if any(row["batch"] == a.batch_id for row in ledger):
        sys.exit(f"{a.batch_id} is already in the ledger; batches are never rebuilt")
    used = {f["source_id"] for row in ledger for f in row["sources"]}
    chosen, skipped, total = select(load_allowed(), used, a.prefix)
    if not chosen:
        sys.exit("no source selected")
    text = render(chosen)
    row = {
        "batch": a.batch_id,
        "created": datetime.datetime.now(datetime.timezone.utc).isoformat(timespec="seconds"),
        "rule": "Rules.md Rule 1 (max 3,000 lines; an oversized source alone); order: allowed-list order (Rule 19)",
        "selection": {"order": "allowed-list file order", "prefix": a.prefix},
        "sources": [{k: c[k] for k in ("source_id", "path", "sha256", "lines")} for c in chosen],
        "total_lines": total,
        "oversized_single_source": len(chosen) == 1 and total > MAX_LINES,
        "skipped": skipped,
        "batch_sha256": hashlib.sha256(text.encode("utf-8")).hexdigest(),
    }
    print(f"{a.batch_id}: {len(chosen)} sources, {total} lines, sha256 {row['batch_sha256'][:16]}")
    for c in chosen:
        print(f"  {c['source_id']}  {c['lines']:5d}  {c['path']}")
    for s in skipped:
        print(f"  SKIPPED {s['source_id']} {s['path']}: {s['reason']}")
    if a.dry_run:
        return 0
    os.makedirs(BATCHES, exist_ok=True)
    with open(os.path.join(BATCHES, f"{a.batch_id}.md"), "w", encoding="utf-8") as f:
        f.write(text)
    with open(LEDGER, "a", encoding="utf-8") as f:
        f.write(json.dumps(row, ensure_ascii=False) + "\n")
    return 0


if __name__ == "__main__":
    sys.exit(main())
