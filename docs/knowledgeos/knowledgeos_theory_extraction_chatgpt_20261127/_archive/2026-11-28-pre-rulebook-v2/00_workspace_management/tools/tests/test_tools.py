"""Tests for the extraction tools. Run: python3 -m unittest discover -s 00_workspace_management/tools/tests
Temporary files are created inside the workspace (tools/tests/_tmp), never in /tmp: the
workspace write boundary applies to tests too.
"""
import hashlib
import json
import os
import shutil
import sys
import tempfile
import unittest

TOOLS = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
sys.path.insert(0, TOOLS)
import build_batch  # noqa: E402
import verify_batch  # noqa: E402
from extraction_schema import quote_in_span, schema_errors  # noqa: E402

TMP_ROOT = os.path.join(os.path.dirname(os.path.abspath(__file__)), "_tmp")


def item(**over):
    base = {"id": "X-S0001-01", "source_id": "S0001", "lines": "L0002-L0003",
            "quote": "the kernel owns identity", "model": "theory", "kind": "claim", "arch_type": None,
            "statement": "s", "stance": "asserts", "premises": [], "alternatives": [], "relations": [],
            "reader_note": "", "evidential_status": "unexamined", "product_relevance": "boundary"}
    base.update(over)
    return base


BATCH = {
    "S0001": {"path": "a.md", "sha256": "0" * 64, "lines": ["# Title", "In short, the kernel", "owns identity and history.", "end"]},
    "S0002": {"path": "b.md", "sha256": "1" * 64, "lines": ["just a log line"]},
}


class SchemaTests(unittest.TestCase):
    def test_valid_item_has_no_errors(self):
        self.assertEqual(schema_errors(item()), [])

    def test_architecture_item_needs_kind_and_arch_type(self):
        self.assertEqual(schema_errors(item(model="architecture", kind="architecture_element", arch_type="port")), [])
        self.assertTrue(schema_errors(item(model="architecture", kind="port", arch_type="port")))
        self.assertTrue(schema_errors(item(model="architecture", kind="architecture_element", arch_type="widget")))

    def test_negative_item_rules(self):
        neg = item(model=None, kind="negative", product_relevance="none")
        self.assertEqual(schema_errors(neg), [])
        self.assertTrue(schema_errors(item(model="theory", kind="negative", product_relevance="none")))
        self.assertTrue(schema_errors(item(model=None, kind="negative", product_relevance="problem")))

    def test_quote_length_id_lines_and_status(self):
        self.assertTrue(schema_errors(item(quote=" ".join(["w"] * 26))))
        self.assertTrue(schema_errors(item(id="X-S0002-01")))           # id/source mismatch
        self.assertTrue(schema_errors(item(lines="L0005-L0003")))       # reversed
        self.assertTrue(schema_errors(item(evidential_status="supported")))
        self.assertTrue(schema_errors(item(reader_note="my view")))     # must start with Interpretation:
        self.assertTrue(schema_errors(item(relations=[{"type": "likes", "target": "S0001"}])))

    def test_quote_across_line_break_and_verbatim(self):
        span = ["In short, the kernel", "owns identity and history."]
        self.assertTrue(quote_in_span("the kernel owns identity", span))
        self.assertFalse(quote_in_span("the kernel owns trust", span))
        self.assertFalse(quote_in_span("The kernel owns identity", span))   # case is not normalised


class VerifyTests(unittest.TestCase):
    def test_good_reply_passes_all_gates(self):
        items = [item(), item(id="X-S0002-01", source_id="S0002", lines="L0001", quote="just a log line",
                              model=None, kind="negative", product_relevance="none")]
        rep = verify_batch.verify(BATCH, items, [])
        self.assertTrue(rep["gates"]["G1_pass"] and rep["gates"]["G2_pass"] and rep["gates"]["G3_pass"], rep)
        self.assertEqual(rep["G6_novelty"]["new_items"], 2)

    def test_failures_are_reported_not_repaired(self):
        items = [item(quote="the kernel owns trust"),                       # G1
                 item(id="X-S0001-02", lines="L0009"),                       # beyond file
                 item(id="X-S0009-01", source_id="S0009"),                   # not in batch
                 item(id="X-S0001-03", relations=[{"type": "refines", "target": "X-S0042-01"}])]
        rep = verify_batch.verify(BATCH, items, [{"line": 5, "error": "bad"}])
        self.assertFalse(rep["gates"]["G1_pass"])
        self.assertEqual(rep["uncovered_files"], ["S0002"])                  # G2
        self.assertFalse(rep["gates"]["G3_pass"])
        self.assertEqual(items[0]["quote"], "the kernel owns trust")         # untouched

    def test_duplicate_ids(self):
        rep = verify_batch.verify(BATCH, [item(), item()], [])
        self.assertTrue(any("duplicate id" in e for s in rep["schema_errors"] for e in s["errors"]))

    def test_read_items_from_fenced_block(self):
        text = "Part 1\n```jsonl\n" + json.dumps(item()) + "\n{broken\n```\nPart 2"
        items, bad, fenced = verify_batch.read_items(text)
        self.assertTrue(fenced)
        self.assertEqual(len(items), 1)
        self.assertEqual(len(bad), 1)


class BuildTests(unittest.TestCase):
    def setUp(self):
        os.makedirs(TMP_ROOT, exist_ok=True)
        self.repo = tempfile.mkdtemp(dir=TMP_ROOT)
        self.rows = []
        for sid, path, n in [("S0001", "docs/x/a.md", 3), ("S0002", "docs/reviews/b.md", 2),
                             ("S0003", "docs/reviews/c.md", 4), ("S0004", "docs/x/d.md", 10)]:
            full = os.path.join(self.repo, path)
            os.makedirs(os.path.dirname(full), exist_ok=True)
            data = ("\n".join(f"line {i}" for i in range(n)) + "\n").encode()
            with open(full, "wb") as fh:
                fh.write(data)
            self.rows.append({"source_id": sid, "path": path, "sha256": hashlib.sha256(data).hexdigest()})

    def tearDown(self):
        shutil.rmtree(self.repo, ignore_errors=True)

    def test_budget_closes_batch_with_whole_files(self):
        chosen, skipped, total = build_batch.select(self.rows, set(), [], None, None, 6, repo=self.repo)
        self.assertEqual([c["source_id"] for c in chosen], ["S0001", "S0002"])
        self.assertEqual(total, 5)

    def test_single_large_file_gets_own_batch(self):
        chosen, _, total = build_batch.select(self.rows, set(), [], "S0004", None, 6, repo=self.repo)
        self.assertEqual([c["source_id"] for c in chosen], ["S0004"])
        self.assertEqual(total, 10)

    def test_prefix_range_and_used_exclusion(self):
        chosen, _, _ = build_batch.select(self.rows, {"S0002"}, ["docs/reviews/"], None, "S0003", 100, repo=self.repo)
        self.assertEqual([c["source_id"] for c in chosen], ["S0003"])

    def test_drifted_file_is_refused_and_reported(self):
        self.rows[0]["sha256"] = "f" * 64
        chosen, skipped, _ = build_batch.select(self.rows, set(), [], None, "S0002", 100, repo=self.repo)
        self.assertEqual([c["source_id"] for c in chosen], ["S0002"])
        self.assertEqual(skipped[0]["source_id"], "S0001")
        self.assertIn("drift", skipped[0]["reason"])

    def test_render_numbers_lines_and_round_trips_through_verifier(self):
        chosen, _, _ = build_batch.select(self.rows, set(), [], None, "S0002", 100, repo=self.repo)
        text = build_batch.render(chosen)
        self.assertIn("=== S0001 · docs/x/a.md · ", text)
        self.assertIn("L0001| line 0", text)
        path = os.path.join(self.repo, "B.md")
        with open(path, "w", encoding="utf-8") as fh:
            fh.write(text)
        batch = verify_batch.read_batch(path)
        self.assertEqual(batch["S0001"]["lines"], ["line 0", "line 1", "line 2"])
        self.assertEqual(len(batch["S0002"]["lines"]), 2)


if __name__ == "__main__":
    unittest.main()
