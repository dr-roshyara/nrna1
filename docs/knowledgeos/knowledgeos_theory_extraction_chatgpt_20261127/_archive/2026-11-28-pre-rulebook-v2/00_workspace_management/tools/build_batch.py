#!/usr/bin/env python3
"""Build one line-numbered extraction batch from the allowed list (design §B3, §B4, §D3).

Adapter around the allowed list and the corpus files. It:
  * reads only 00_workspace_management/CORPUS-ALLOWED.tsv and the files it lists;
  * selects whole files in source_id order, optionally within a path stratum and an ID range,
    skipping files already in an earlier batch (ledger);
  * refuses (skips and reports) any file whose disk sha256 differs from the list;
  * closes the batch before the line budget is exceeded (a single larger file gets a batch of its own);
  * writes batches/BATCHnnn.md (header per file, every line numbered "L0001| ") and appends one
    row to 02_reading_analyses/corpus/extraction_ledger.jsonl.

Usage:
  build_batch.py BATCH001 [--prefix docs/knowledgeos/reviews/ ...] [--min S0001] [--max S0452]
                 [--budget 3500] [--dry-run]
Known limit: "siblings of one conversation are not split" (design §B3) is not enforced, because
the only conversation metadata (MT/02-FILES.jsonl) carries pre-interpreted summaries the design
keeps out of the extraction (§A2.4).
"""
import argparse
import csv
import datetime
import hashlib
import json
import os
import sys

HERE = os.path.dirname(os.path.abspath(__file__))
WS = os.path.dirname(os.path.dirname(HERE))                    # the workspace folder
REPO = os.path.dirname(os.path.dirname(os.path.dirname(WS)))   # .../nrna1
sys.path.insert(0, HERE)
from extraction_schema import PROMPT_VERSION  # noqa: E402

ALLOWED = os.path.join(WS, "00_workspace_management", "CORPUS-ALLOWED.tsv")
BATCHES = os.path.join(WS, "batches")
LEDGER = os.path.join(WS, "02_reading_analyses", "corpus", "extraction_ledger.jsonl")


def load_allowed(path=ALLOWED):
    with open(path, encoding="utf-8") as f:
        rows = list(csv.DictReader(f, delimiter="\t"))
    return sorted(rows, key=lambda r: r["source_id"])


def load_ledger(path=LEDGER):
    if not os.path.exists(path):
        return []
    with open(path, encoding="utf-8") as f:
        return [json.loads(line) for line in f if line.strip()]


def file_lines(data):
    lines = data.decode("utf-8", errors="replace").split("\n")
    if lines and lines[-1] == "":
        lines = lines[:-1]
    return lines


def select(rows, used, prefixes, lo, hi, budget, repo=REPO):
    chosen, skipped, total = [], [], 0
    for r in rows:
        sid, path = r["source_id"], r["path"]
        if sid in used or (lo and sid < lo) or (hi and sid > hi):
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
            skipped.append({"source_id": sid, "path": path, "reason": "disk sha256 differs from CORPUS-ALLOWED (drift; needs a ruling)"})
            continue
        n = len(file_lines(data))
        if chosen and total + n > budget:
            break
        chosen.append({"source_id": sid, "path": path, "sha256": r["sha256"], "lines": n, "_data": data})
        total += n
        if total >= budget:
            break
    return chosen, skipped, total


def render(chosen):
    out = []
    for c in chosen:
        out.append(f"=== {c['source_id']} · {c['path']} · {c['sha256']} ===")
        out += [f"L{i:04d}| {line}" for i, line in enumerate(file_lines(c["_data"]), 1)]
        out.append("")
    return "\n".join(out) + "\n"


def main(argv=None):
    ap = argparse.ArgumentParser()
    ap.add_argument("batch_id")
    ap.add_argument("--prefix", action="append", default=[])
    ap.add_argument("--min")
    ap.add_argument("--max")
    ap.add_argument("--budget", type=int, default=3500)
    ap.add_argument("--dry-run", action="store_true")
    a = ap.parse_args(argv)
    if not (a.batch_id.startswith("BATCH") and a.batch_id[5:].isdigit() and len(a.batch_id) == 8):
        sys.exit("batch id must be BATCHnnn")
    ledger = load_ledger()
    if any(row["batch"] == a.batch_id for row in ledger):
        sys.exit(f"{a.batch_id} already in the ledger; batches are never rebuilt silently")
    used = {f["source_id"] for row in ledger for f in row["files"]}
    chosen, skipped, total = select(load_allowed(), used, a.prefix, a.min, a.max, a.budget)
    if not chosen:
        sys.exit("no file selected")
    text = render(chosen)
    digest = hashlib.sha256(text.encode("utf-8")).hexdigest()
    row = {
        "batch": a.batch_id,
        "created": datetime.datetime.now(datetime.timezone.utc).isoformat(timespec="seconds"),
        "prompt_version": PROMPT_VERSION,
        "selection": {"prefix": a.prefix, "min": a.min, "max": a.max, "budget": a.budget},
        "files": [{k: c[k] for k in ("source_id", "path", "sha256", "lines")} for c in chosen],
        "total_lines": total,
        "skipped": skipped,
        "pack_sha256": digest,
        "status": "built",
    }
    print(json.dumps({k: row[k] for k in ("batch", "total_lines", "pack_sha256")}, ensure_ascii=False))
    for c in chosen:
        print(f"  {c['source_id']}  {c['lines']:5d}  {c['path']}")
    for s in skipped:
        print(f"  SKIPPED {s['source_id']} {s['path']}: {s['reason']}")
    if a.dry_run:
        return 0
    os.makedirs(BATCHES, exist_ok=True)
    os.makedirs(os.path.dirname(LEDGER), exist_ok=True)
    with open(os.path.join(BATCHES, f"{a.batch_id}.md"), "w", encoding="utf-8") as f:
        f.write(text)
    with open(LEDGER, "a", encoding="utf-8") as f:
        f.write(json.dumps(row, ensure_ascii=False) + "\n")
    return 0


if __name__ == "__main__":
    sys.exit(main())
