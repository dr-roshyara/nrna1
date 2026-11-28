#!/usr/bin/env python3
"""Issue the next corpus source for study. Writes no copy of the source (index/decisions.md D-09).

The single source of IDs and file names is batches/CORPUS-ALLOWED.tsv (the Principal: "…/batches/CORPUS-ALLOWED.tsv
is the source of ids and file name"). Sources are issued one at a time, in that list's own order ("we must follow the
source"):
  * the next source is the first row not yet issued; or a named source ID;
  * the original file's sha256 is checked against the list. A mismatch is refused (drift needs a ruling, Rule 18);
  * the source is recorded in index/source-ledger.jsonl;
  * it prints what the Principal needs: the original file's path to upload to ChatGPT, and the source
    identification line to type in the chat.

Verification later reads the original file itself: line N of the file is LNNNN.

Usage: tools/next_source.py            # the next source in list order
       tools/next_source.py S0042      # a named source (already issued: shows it again, records nothing)
       tools/next_source.py --dry-run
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
ALLOWED = os.path.join(WS, "batches", "CORPUS-ALLOWED.tsv")          # source of IDs and file names (D-07, D-09)
LEDGER = os.path.join(WS, "index", "source-ledger.jsonl")
PRINCIPAL_REPO = "/home/nab-raj.roshyara@dg-nexolution.de/roshyara/personal/nrna1"   # the Principal's view of the repo


def load_allowed(path=ALLOWED):
    """Rows in file order (the list's chronological order). Deliberately not re-sorted by source ID."""
    with open(path, encoding="utf-8") as f:
        return list(csv.DictReader(f, delimiter="\t"))


def load_ledger(path=LEDGER):
    if not os.path.exists(path):
        return []
    with open(path, encoding="utf-8") as f:
        return [json.loads(line) for line in f if line.strip()]


def choose(rows, issued, sid=None):
    """The named source, or the first not-yet-issued source in list order. Returns (row, position)."""
    for pos, r in enumerate(rows, 1):
        if (sid and r["source_id"] == sid) or (not sid and r["source_id"] not in issued):
            return r, pos
    return None, None


def check(row, repo=REPO):
    """Return the line count if the original file matches the list's sha256; refuse otherwise."""
    full = os.path.join(repo, row["path"])
    if not os.path.isfile(full):
        raise SystemExit(f"{row['source_id']}: missing on disk; refused")
    with open(full, "rb") as fh:
        data = fh.read()
    if hashlib.sha256(data).hexdigest() != row["sha256"]:
        raise SystemExit(f"{row['source_id']}: disk sha256 differs from CORPUS-ALLOWED (drift); needs a ruling (Rule 18)")
    lines = data.decode("utf-8", errors="replace").split("\n")
    return len(lines) - 1 if lines and lines[-1] == "" else len(lines)


def id_line(row):
    return f"{row['source_id']} · {row['path']} · sha256 {row['sha256']}"


def main(argv=None):
    ap = argparse.ArgumentParser()
    ap.add_argument("source_id", nargs="?")
    ap.add_argument("--dry-run", action="store_true")
    a = ap.parse_args(argv)
    ledger = load_ledger()
    issued = {r["source_id"] for r in ledger}
    row, pos = choose(load_allowed(), issued, a.source_id)
    if row is None:
        sys.exit("no source left to issue" if not a.source_id else f"{a.source_id} is not on the source list")
    n = check(row)
    print(f"{row['source_id']} · list position {pos} · {n} lines")
    print(f"Upload to ChatGPT:  {os.path.join(PRINCIPAL_REPO, row['path'])}")
    print(f"Type in the chat:   {id_line(row)}")
    if a.dry_run or row["source_id"] in issued:
        if row["source_id"] in issued:
            print("(already issued; nothing recorded)")
        return 0
    rec = {"source_id": row["source_id"], "path": row["path"], "sha256": row["sha256"], "lines": n,
           "list_position": pos,
           "issued": datetime.datetime.now(datetime.timezone.utc).isoformat(timespec="seconds")}
    with open(LEDGER, "a", encoding="utf-8") as f:
        f.write(json.dumps(rec, ensure_ascii=False) + "\n")
    # D-11: the empty file the Principal saves ChatGPT's output in
    sid = row["source_id"]
    out = os.path.join(WS, "research", "R" + sid[1:], f"{sid}-chatgpt.md")
    os.makedirs(os.path.dirname(out), exist_ok=True)
    if not os.path.exists(out):
        open(out, "w", encoding="utf-8").close()
    print(f"Save ChatGPT's output in: {os.path.join(PRINCIPAL_REPO, os.path.relpath(out, REPO))}")
    return 0


if __name__ == "__main__":
    sys.exit(main())
