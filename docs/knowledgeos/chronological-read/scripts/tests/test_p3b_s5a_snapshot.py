"""Tests for p3b_s5a_snapshot.py (link 1). Temp directories only; the real seal is only asserted, never modified."""
import importlib.util
import json
import os
import tempfile
import unittest

HERE = os.path.dirname(os.path.abspath(__file__))
spec = importlib.util.spec_from_file_location("snap", os.path.join(HERE, "..", "p3b_s5a_snapshot.py"))
snap = importlib.util.module_from_spec(spec)
spec.loader.exec_module(snap)


def write(root, rel, lines):
    p = os.path.join(root, rel)
    os.makedirs(os.path.dirname(p), exist_ok=True)
    with open(p, "w") as f:
        f.write("".join(json.dumps(x) + "\n" for x in lines))


class Snapshot(unittest.TestCase):
    def setUp(self):
        self.t = tempfile.TemporaryDirectory()
        self.root = self.t.name
        write(self.root, "ledger-p3b-r2/OB0004-R2/objects.jsonl", [{"working_label": "a"}])
        write(self.root, "ledger-p3b-r2/OB0004-R2/register.jsonl", [{"rs_id": "x"}])
        write(self.root, "ledger-p3b-r2/OB0005-R2.2/objects.jsonl", [{"working_label": "b"}])

    def tearDown(self):
        self.t.cleanup()

    def acc(self, recs):
        write(self.root, "audit-p3b/S5-ACCEPTANCE.jsonl", recs)

    def test_only_accepted_primary_runs(self):
        self.acc([{"batch_id": "OB0004", "run_id": "OB0004-R2", "outcome": "ACCEPTED", "decided_by": "human"},
                  {"batch_id": "OB0005", "run_id": "OB0005-R2.2", "outcome": "ACCEPTED", "decided_by": "human"},
                  {"batch_id": "OB0006", "run_id": "OB0006-R2", "outcome": "NOT-ACCEPTED", "decided_by": "human"}])
        out = os.path.join(self.root, "snap.json")
        self.assertEqual(snap.main(["--pass", "OA0001", "--root", self.root, "--out", out]), 0)
        body = json.load(open(out))["body"]
        self.assertEqual([b["batch_id"] for b in body["accepted_batches"]], ["OB0004", "OB0005"])
        self.assertEqual(body["counts"]["files"], 3)
        self.assertEqual(snap.main(["--pass", "OA0001", "--root", self.root, "--out", out]), 2)   # written once

    def test_comparison_run_refused(self):
        self.acc([{"batch_id": "OB0004", "run_id": "OB0004-R2S", "outcome": "ACCEPTED", "decided_by": "human"}])
        with self.assertRaises(snap.c.S5Error):
            snap.build(self.root, "audit-p3b/S5-ACCEPTANCE.jsonl")

    def test_duplicate_batch_refused(self):
        self.acc([{"batch_id": "OB0004", "run_id": "OB0004-R2", "outcome": "ACCEPTED"},
                  {"batch_id": "OB0004", "run_id": "OB0004-R2", "outcome": "ACCEPTED"}])
        with self.assertRaises(snap.c.S5Error):
            snap.build(self.root, "audit-p3b/S5-ACCEPTANCE.jsonl")

    def test_bad_pass_id(self):
        self.assertEqual(snap.main(["--pass", "OB0001"]), 2)

    # S5A-COMPAT-1 (D-R1, 2026-10-17): revision 7 records `run_id = <B>-R7` (G-LOG-0106 (a)); the H-06 recorder writes
    # it (EG-9). The snapshot must admit the current R7 run and keep every other refusal. build() only; no seal access.
    def r7_files(self, run):
        for name in snap.FILES:
            write(self.root, f"ledger-p3b-r2/{run}/{name}.jsonl", [{"working_label": "c"}])

    def test_r7_current_run_accepted(self):
        self.r7_files("OB0007-R7")
        self.acc([{"batch_id": "OB0007", "run_id": "OB0007-R7", "outcome": "ACCEPTED", "decided_by": "human"}])
        out = snap.build(self.root, "audit-p3b/S5-ACCEPTANCE.jsonl")
        self.assertEqual([(b["batch_id"], b["run_id"]) for b in out], [("OB0007", "OB0007-R7")])

    def test_r2_and_r7_together_accepted(self):
        self.r7_files("OB0007-R7")
        self.acc([{"batch_id": "OB0004", "run_id": "OB0004-R2", "outcome": "ACCEPTED", "decided_by": "human"},
                  {"batch_id": "OB0007", "run_id": "OB0007-R7", "outcome": "ACCEPTED", "decided_by": "human"}])
        out = snap.build(self.root, "audit-p3b/S5-ACCEPTANCE.jsonl")
        self.assertEqual([b["run_id"] for b in out], ["OB0004-R2", "OB0007-R7"])

    def test_non_current_or_malformed_run_ids_refused(self):
        for run in ("OB0007-R7.A1", "OB0007-R5", "OB0007-R6", "OB0007-R7X", "OB0007-R7S", "OB007-R7"):
            self.r7_files(run)
            self.acc([{"batch_id": run.split("-")[0], "run_id": run, "outcome": "ACCEPTED", "decided_by": "human"}])
            with self.subTest(run=run), self.assertRaises(snap.c.S5Error):
                snap.build(self.root, "audit-p3b/S5-ACCEPTANCE.jsonl")

    def test_r7_duplicate_batch_refused(self):
        self.r7_files("OB0007-R7")
        self.acc([{"batch_id": "OB0007", "run_id": "OB0007-R7", "outcome": "ACCEPTED"},
                  {"batch_id": "OB0007", "run_id": "OB0007-R7", "outcome": "ACCEPTED"}])
        with self.assertRaises(snap.c.S5Error):
            snap.build(self.root, "audit-p3b/S5-ACCEPTANCE.jsonl")

    def test_r7_missing_objects_file_refused(self):
        self.acc([{"batch_id": "OB0008", "run_id": "OB0008-R7", "outcome": "ACCEPTED"}])
        with self.assertRaises(snap.c.S5Error):
            snap.build(self.root, "audit-p3b/S5-ACCEPTANCE.jsonl")


if __name__ == "__main__":
    unittest.main()
