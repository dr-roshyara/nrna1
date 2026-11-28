"""Tests for tools/package_source.py. Run from the workspace folder: python3 -m unittest discover -s tools/tests
Temporary files are created inside the workspace (tools/tests/_tmp), never in /tmp.
"""
import hashlib
import os
import shutil
import sys
import tempfile
import unittest

sys.path.insert(0, os.path.dirname(os.path.dirname(os.path.abspath(__file__))))
import package_source as ps  # noqa: E402

TMP_ROOT = os.path.join(os.path.dirname(os.path.abspath(__file__)), "_tmp")


class PackageSourceTests(unittest.TestCase):
    def setUp(self):
        os.makedirs(TMP_ROOT, exist_ok=True)
        self.repo = tempfile.mkdtemp(dir=TMP_ROOT)
        self.rows = []
        for sid, path, n in [("S0042", "d/readme.md", 3), ("S0066", "d/guide.md", 5), ("S0001", "d/x.md", 2)]:
            full = os.path.join(self.repo, path)
            os.makedirs(os.path.dirname(full), exist_ok=True)
            data = ("\n".join(f"line {i}" for i in range(n)) + "\n").encode()
            with open(full, "wb") as fh:
                fh.write(data)
            self.rows.append({"source_id": sid, "path": path, "sha256": hashlib.sha256(data).hexdigest()})

    def tearDown(self):
        shutil.rmtree(self.repo, ignore_errors=True)

    def test_next_follows_list_order_not_id(self):
        row, pos = ps.choose(self.rows, set())
        self.assertEqual((row["source_id"], pos), ("S0042", 1))
        row, pos = ps.choose(self.rows, {"S0042", "S0066"})
        self.assertEqual((row["source_id"], pos), ("S0001", 3))

    def test_named_source(self):
        row, pos = ps.choose(self.rows, set(), "S0066")
        self.assertEqual((row["source_id"], pos), ("S0066", 2))

    def test_package_preserves_content_and_numbers_lines(self):
        text, n = ps.package(self.rows[0], repo=self.repo)
        self.assertEqual(n, 3)
        self.assertTrue(text.startswith("=== S0042 · d/readme.md · "))
        body = [l[7:] for l in text.split("\n")[1:] if l.startswith("L")]
        self.assertEqual(hashlib.sha256(("\n".join(body) + "\n").encode()).hexdigest(), self.rows[0]["sha256"])

    def test_drift_is_refused(self):
        self.rows[0]["sha256"] = "f" * 64
        with self.assertRaises(SystemExit):
            ps.package(self.rows[0], repo=self.repo)


if __name__ == "__main__":
    unittest.main()
