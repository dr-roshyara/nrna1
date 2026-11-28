#!/usr/bin/env python3
"""Verify a reader's extraction reply against its batch (design §B4, gates G1-G3 and G6 of §D4).

It REPORTS and never repairs. Checks:
  G1  every quote occurs verbatim within its cited lines of the batch (whitespace runs normalised only);
  G2  every file in the batch has at least one item;
  G3  every item is valid against the schema of PROMPT-CORPUS-EXTRACTION-v0.3 (extraction_schema.py),
      its source_id belongs to the batch, its lines lie inside the file, relation targets exist
      in the batch, and item ids are unique;
  G6  novelty profile: items by model and kind, new items (no 'restates' relation), contradictions,
      refinements, relations, negative share, product_relevance distribution.
G4 (fidelity sample) and G5 (recall against MT/) are human or independent-reviewer gates, not here.

Usage: verify_batch.py batches/BATCHnnn.md REPLY.md [--report OUT.json]
Exit 0 when G1 >= 95 % and G2 and G3 are 100 %; exit 1 otherwise; exit 2 on unreadable input.
"""
import argparse
import collections
import hashlib
import json
import os
import re
import sys

HERE = os.path.dirname(os.path.abspath(__file__))
sys.path.insert(0, HERE)
from extraction_schema import PROMPT_VERSION, parse_lines, quote_in_span, schema_errors  # noqa: E402

HEADER = re.compile(r"^=== (S\d{4}) · (.+) · ([0-9a-f]{64}) ===$")
NUMBERED = re.compile(r"^L(\d{4})\| ?(.*)$")
G1_PASS = 0.95


def read_batch(path):
    files, cur = {}, None
    with open(path, encoding="utf-8") as f:
        for raw in f.read().split("\n"):
            h = HEADER.match(raw)
            if h:
                cur = h.group(1)
                files[cur] = {"path": h.group(2), "sha256": h.group(3), "lines": []}
                continue
            m = NUMBERED.match(raw)
            if m and cur:
                files[cur]["lines"].append(m.group(2))
    return files


def read_items(text):
    m = re.search(r"```jsonl\s*\n(.*?)```", text, re.S)
    body = m.group(1) if m else "\n".join(l for l in text.split("\n") if l.lstrip().startswith("{"))
    items, bad = [], []
    for n, line in enumerate(body.split("\n"), 1):
        if not line.strip():
            continue
        try:
            items.append(json.loads(line))
        except json.JSONDecodeError as e:
            bad.append({"line": n, "error": str(e), "text": line[:120]})
    return items, bad, bool(m)


def verify(batch, items, json_errors):
    rep = {"prompt_version": PROMPT_VERSION, "items": len(items), "json_errors": json_errors,
           "schema_errors": [], "quote_failures": [], "uncovered_files": []}
    ids = collections.Counter(i.get("id") for i in items)
    known = set(batch) | {i.get("id") for i in items}
    for item in items:
        errs = schema_errors(item)
        sid = item.get("source_id")
        if sid not in batch:
            errs.append(f"source_id '{sid}' is not in this batch")
        if ids[item.get("id")] > 1:
            errs.append(f"duplicate id '{item.get('id')}'")
        span = parse_lines(item.get("lines", ""))
        if sid in batch and span:
            n = len(batch[sid]["lines"])
            if span[1] > n:
                errs.append(f"lines {item['lines']} beyond the file's {n} lines")
            elif not quote_in_span(item.get("quote", ""), batch[sid]["lines"][span[0] - 1:span[1]]):
                rep["quote_failures"].append({"id": item.get("id"), "lines": item.get("lines"), "quote": item.get("quote")})
        for r in item.get("relations") or []:
            if isinstance(r, dict) and r.get("target") and r["target"] not in known:
                errs.append(f"relation target '{r['target']}' not in this batch")
        if errs:
            rep["schema_errors"].append({"id": item.get("id"), "errors": errs})
    covered = {i.get("source_id") for i in items}
    rep["uncovered_files"] = sorted(s for s in batch if s not in covered)

    checkable = len(items)
    g1 = 1 - len(rep["quote_failures"]) / checkable if checkable else 0.0
    rep["gates"] = {
        "G1_quote_pass_rate": round(g1, 4),
        "G1_pass": checkable > 0 and g1 >= G1_PASS,
        "G2_files_covered": f"{len(batch) - len(rep['uncovered_files'])}/{len(batch)}",
        "G2_pass": not rep["uncovered_files"],
        "G3_pass": not rep["schema_errors"] and not json_errors,
    }
    rels = [r for i in items for r in (i.get("relations") or []) if isinstance(r, dict)]
    rep["G6_novelty"] = {
        "by_model": dict(collections.Counter(str(i.get("model")) for i in items)),
        "by_kind": dict(collections.Counter(i.get("kind") for i in items)),
        "new_items": sum(1 for i in items if not any(isinstance(r, dict) and r.get("type") == "restates" for r in i.get("relations") or [])),
        "contradictions": sum(1 for i in items if i.get("kind") == "contradiction") + sum(1 for r in rels if r.get("type") == "contradicts"),
        "refinements": sum(1 for r in rels if r.get("type") == "refines"),
        "relations": len(rels),
        "negative_share": round(sum(1 for i in items if i.get("kind") == "negative") / len(items), 3) if items else 0,
        "product_relevance": dict(collections.Counter(i.get("product_relevance") for i in items)),
        "items_per_1000_lines": round(1000 * len(items) / max(1, sum(len(f["lines"]) for f in batch.values())), 2),
    }
    return rep


def main(argv=None):
    ap = argparse.ArgumentParser()
    ap.add_argument("batch")
    ap.add_argument("reply")
    ap.add_argument("--report")
    a = ap.parse_args(argv)
    try:
        batch = read_batch(a.batch)
        with open(a.reply, encoding="utf-8") as fh:
            reply = fh.read()
    except OSError as e:
        print(f"unreadable input: {e}", file=sys.stderr)
        return 2
    if not batch:
        print("no '=== Sxxxx · path · sha256 ===' headers found in the batch", file=sys.stderr)
        return 2
    items, json_errors, fenced = read_items(reply)
    rep = verify(batch, items, json_errors)
    rep["batch_file"] = os.path.basename(a.batch)
    with open(a.batch, "rb") as fh:
        rep["batch_sha256"] = hashlib.sha256(fh.read()).hexdigest()
    rep["reply_sha256"] = hashlib.sha256(reply.encode("utf-8")).hexdigest()
    rep["jsonl_fence_found"] = fenced
    out = json.dumps(rep, ensure_ascii=False, indent=2)
    print(out)
    if a.report:
        with open(a.report, "w", encoding="utf-8") as f:
            f.write(out + "\n")
    g = rep["gates"]
    return 0 if (g["G1_pass"] and g["G2_pass"] and g["G3_pass"]) else 1


if __name__ == "__main__":
    sys.exit(main())
