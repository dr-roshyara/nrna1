#!/usr/bin/env python3
"""Extract one source, unchanged, from a built batch, for giving to the researcher one source at a time.

The extract keeps the source's batch header and line numbers. Before writing, it checks that the content
(the lines with their 'Lnnnn| ' prefix removed) matches the sha256 in the header and in index/batch-ledger.jsonl.
Writes batches/BATCHnnn-Sxxxx.md. Refuses on any mismatch.

Usage: tools/extract_source.py BATCH001 S0042
"""
import hashlib
import json
import os
import re
import sys

WS = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
BATCHES = os.path.join(WS, "batches")
LEDGER = os.path.join(WS, "index", "batch-ledger.jsonl")
HEADER = re.compile(r"^=== (S\d{4}) · (.+) · ([0-9a-f]{64}) ===$")


def extract(batch_text, sid):
    lines = batch_text.split("\n")
    start = next((i for i, l in enumerate(lines) if l.startswith(f"=== {sid} · ")), None)
    if start is None:
        raise SystemExit(f"{sid} not in this batch")
    end = next((i for i in range(start + 1, len(lines)) if HEADER.match(lines[i])), len(lines))
    block = lines[start:end]
    while block and block[-1] == "":
        block.pop()
    h = HEADER.match(block[0])
    body = "\n".join(l.split("| ", 1)[1] if "| " in l else l[6:] for l in block[1:]) + "\n"
    if hashlib.sha256(body.encode("utf-8")).hexdigest() != h.group(3):
        raise SystemExit(f"{sid}: extracted content does not match the header sha256; refused")
    return block, h.group(3)


def main(argv=None):
    a = argv if argv is not None else sys.argv[1:]
    if len(a) != 2:
        sys.exit("usage: extract_source.py BATCHnnn Sxxxx")
    batch, sid = a
    with open(os.path.join(BATCHES, f"{batch}.md"), encoding="utf-8") as f:
        block, sha = extract(f.read(), sid)
    with open(LEDGER, encoding="utf-8") as f:
        row = next((json.loads(l) for l in f if l.strip() and json.loads(l)["batch"] == batch), None)
    src = next((s for s in (row or {}).get("sources", []) if s["source_id"] == sid), None)
    if not src or src["sha256"] != sha or src["lines"] != len(block) - 1:
        sys.exit(f"{sid}: does not match {batch}'s ledger row; refused")
    out = os.path.join(BATCHES, f"{batch}-{sid}.md")
    with open(out, "w", encoding="utf-8") as f:
        f.write("\n".join(block) + "\n")
    print(f"{batch}-{sid}.md: {len(block) - 1} lines; sha256 matches header and ledger")
    return 0


if __name__ == "__main__":
    sys.exit(main())
