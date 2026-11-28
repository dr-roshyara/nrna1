"""Tests for tools/build_batch.py (Rules.md Rule 1). Run from the workspace folder:
    python3 -m unittest discover -s tools/tests
Temporary files are created inside the workspace (tools/tests/_tmp), never in /tmp.
"""
import hashlib
import os
import shutil
import sys
import tempfile
import unittest

sys.path.insert(0, os.path.dirname(os.path.dirname(os.path.abspath(__file__))))
import build_batch as bb  # noqa: E402

TMP_ROOT = os.path.join(os.path.dirname(os.path.abspath(__file__)), "_tmp")


class BuildBatchTests(unittest.TestCase):
    def setUp(self):
        os.makedirs(TMP_ROOT, exist_ok=True)
        self.repo = tempfile.mkdtemp(dir=TMP_ROOT)
        self.rows = []
        for sid, path, n in [("S0001", "d/a.md", 3), ("S0002", "d/r/b.md", 2), ("S0003", "d/r/c.md", 4),
                             ("S0004", "d/big.md", 12), ("S0005", "d/e.md", 1)]:
            full = os.path.join(self.repo, path)
            os.makedirs(os.path.dirname(full), exist_ok=True)
            data = ("\n".join(f"line {i}" for i in range(n)) + "\n").encode()
            with open(full, "wb") as fh:
                fh.write(data)
            self.rows.append({"source_id": sid, "path": path, "sha256": hashlib.sha256(data).hexdigest()})

    def tearDown(self):
        shutil.rmtree(self.repo, ignore_errors=True)

    def sel(self, **kw):
        kw.setdefault("repo", self.repo)
        return bb.select(self.rows, kw.pop("used", set()), **kw)

    def test_whole_sources_up_to_limit(self):
        chosen, _, total = self.sel(max_lines=6)
        self.assertEqual([c["source_id"] for c in chosen], ["S0001", "S0002"])
        self.assertEqual(total, 5)

    def test_oversized_source_closes_current_batch_then_stands_alone(self):
        chosen, _, _ = self.sel(max_lines=10)
        self.assertEqual([c["source_id"] for c in chosen], ["S0001", "S0002", "S0003"])   # 9 lines; S0004 (12) not added
        chosen, _, total = self.sel(max_lines=10, used={"S0001", "S0002", "S0003"})
        self.assertEqual([c["source_id"] for c in chosen], ["S0004"])                      # alone, unsplit
        self.assertEqual(total, 12)

    def test_used_and_prefix(self):
        chosen, _, _ = self.sel(used={"S0002"}, prefixes=["d/r/"])
        self.assertEqual([c["source_id"] for c in chosen], ["S0003"])

    def test_list_order_is_kept_not_resorted_by_id(self):
        rows = [self.rows[2], self.rows[0], self.rows[1]]            # S0003, S0001, S0002 in "list order"
        chosen, _, _ = bb.select(rows, set(), max_lines=100, repo=self.repo)
        self.assertEqual([c["source_id"] for c in chosen], ["S0003", "S0001", "S0002"])

    def test_drift_is_refused_and_reported(self):
        self.rows[0]["sha256"] = "f" * 64
        chosen, skipped, _ = bb.select(self.rows[:2], set(), repo=self.repo)
        self.assertEqual([c["source_id"] for c in chosen], ["S0002"])
        self.assertIn("drift", skipped[0]["reason"])

    def test_render_preserves_content_exactly(self):
        chosen, _, _ = bb.select(self.rows[:2], set(), repo=self.repo)
        text = bb.render(chosen)
        self.assertIn("=== S0001 · d/a.md · ", text)
        # strip the line prefixes and compare each source byte for byte with its sha256
        blocks = text.split("=== ")[1:]
        for c, block in zip(chosen, blocks):
            body = [l[7:] for l in block.split("\n")[1:] if l.startswith("L")]
            self.assertEqual(hashlib.sha256(("\n".join(body) + "\n").encode()).hexdigest(), c["sha256"])


if __name__ == "__main__":
    unittest.main()
