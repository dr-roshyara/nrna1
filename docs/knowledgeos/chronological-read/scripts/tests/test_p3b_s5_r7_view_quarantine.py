#!/usr/bin/env python3
"""R2b item 4 (G-LOG-0110; R2a finding, COVERAGE.md §4): the QUARANTINE scan of the materialized slice directory passes
the label context for the SLICE-VIEW `<label>.view.txt` exactly as it does for `<label>.json` (contract revision 7
only), so an allowed hold-out mention (§4 listed mention) is honoured consistently with S3 and W8. Hold-out LABEL names
stay strict; a non-allowed hold-out S-id, or an allowed one in ANOTHER label's slice, still fails.

G-01 is NOT changed (a human decision): `G-01 S-ids not in 02-FILES` still fails a batch whose records cite an allowed
hold-out S-id — documented by test_g01_still_fails_an_allowed_mention_in_a_permitted_write.

Synthetic batch OB9100 only (R2a generator; rh- labels, S90xx ids), through the REAL verifier (the R2a world()).
  cd scripts/tests && PYTHONPATH=.:.. python3 -m unittest test_p3b_s5_r7_view_quarantine
"""
import json
import os
import sys
import unittest

HERE = os.path.dirname(os.path.abspath(__file__))
sys.path.insert(0, HERE)
import test_p3b_s5_r7_rehearsal_batch as T          # noqa: E402  (the R2a world + execution + verify)

c, RB = T.c, T.RB
L1, L2 = T.L1, T.L2
ALLOWED = RB.ALLOWED_MENTION                        # S9098: an allowed mention of L1 only (synthetic)
NOT_ALLOWED = sorted(RB.HOLDOUT_HF - {ALLOWED})[0]  # S9099: a hold-out file id with no allowed mention
HOLDOUT_LABEL = sorted(RB.HOLDOUT_H)[0]             # a synthetic hold-out label name


def in_slice(lab, token):
    def m(st):
        rows = st["slices"][lab]["bundle"]["rows_verbatim"]
        r0 = json.loads(rows[0])
        r0["text"] += f" (compare {token})"
        rows[0] = c.canon(r0)
    return m


def tags(body):
    return sorted({x.split(" ", 1)[0] for x in body["failures"]})


def slice_dir_failure(body):
    return [x for x in body["failures"] if x.startswith("QUARANTINE") and "materialized slice-directory" in x]


class ViewScanLabelContext(unittest.TestCase):
    def test_allowed_mention_in_the_owning_slice_passes(self):
        """GREEN direction: the mention is in L1's slice and therefore in L1's SLICE-VIEW; both files are scanned with
        the label L1, whose allowed mention it is -> no QUARANTINE failure; the batch reaches BATCH-PASS."""
        b = T.verify(T.state(), in_slice(L1, ALLOWED))
        self.assertEqual(b["failures"], [], b["failures"][:6])
        self.assertEqual(b["result"], "BATCH-PASS")

    def test_allowed_mention_in_another_labels_slice_still_fails(self):
        """The mention is allowed for L1 only: in L2's slice (json + view, both scanned with L2) it still fails."""
        b = T.verify(T.state(), in_slice(L2, ALLOWED))
        f = slice_dir_failure(b)
        self.assertEqual(len(f), 1, b["failures"][:6])
        self.assertTrue(f[0].startswith("QUARANTINE 2 materialized slice-directory file(s) carry 0 hold-out label name(s)"
                                        " and 2 hold-out file id(s)"), f[0])
        self.assertEqual(T.batch_class(b["failures"]), "S")

    def test_non_allowed_holdout_id_still_fails_in_json_and_view(self):
        b = T.verify(T.state(), in_slice(L1, NOT_ALLOWED))
        f = slice_dir_failure(b)
        self.assertEqual(len(f), 1, b["failures"][:6])
        self.assertTrue(f[0].startswith("QUARANTINE 2 materialized slice-directory file(s) carry 0 hold-out label name(s)"
                                        " and 2 hold-out file id(s)"), f[0])
        self.assertEqual(T.batch_class(b["failures"]), "S")

    def test_holdout_label_name_stays_strict(self):
        """A hold-out LABEL name is never honoured by the label context (json and view both count it)."""
        b = T.verify(T.state(), in_slice(L1, HOLDOUT_LABEL))
        f = slice_dir_failure(b)
        self.assertEqual(len(f), 1, b["failures"][:6])
        self.assertTrue(f[0].startswith("QUARANTINE 2 materialized slice-directory file(s) carry 2 hold-out label name(s)"
                                        " and 0 hold-out file id(s)"), f[0])

    def test_an_unrelated_file_in_the_slice_directory_is_scanned_without_a_label(self):
        """A file that is neither <label>.json nor <label>.view.txt of a manifest label gets no label context."""
        def post(root, adir, info):
            d = os.path.join(root, T.SLICE_ROOT, T.OB)
            with open(os.path.join(d, f"{L1}.notes.txt"), "w", encoding="utf-8") as f:
                f.write(f"compare {ALLOWED}\n")

        def m(st):
            st["post"] = post
        b = T.verify(T.state(), m)
        f = slice_dir_failure(b)
        self.assertEqual(len(f), 1, b["failures"][:6])
        self.assertTrue(f[0].startswith("QUARANTINE 1 materialized slice-directory file(s) carry 0 hold-out label name(s)"
                                        " and 1 hold-out file id(s)"), f[0])


class G01Unchanged(unittest.TestCase):
    """Documents the REMAINING G-01 behaviour (not changed here; a human decision): files_meta() drops hold-out files,
    so an allowed hold-out S-id cited in an assembly record is never a 02-FILES discovery row."""

    def test_g01_still_fails_an_allowed_mention_in_a_permitted_write(self):
        def m(st):
            in_slice(L1, ALLOWED)(st)
            st["objects"][L1]["timeline"][1]["historical_position"] = f"after the S9001 draft (compare {ALLOWED})"
        b = T.verify(T.state(), m)
        self.assertEqual(b["result"], "BATCH-FAIL")
        self.assertEqual(tags(b), ["G-01"], b["failures"])
        self.assertTrue(any(x.startswith("G-01 S-ids not in 02-FILES (discovery rows)") for x in b["failures"]))
        self.assertFalse([x for x in b["failures"] if "SEAL" in x or x.startswith("QUARANTINE")])
        self.assertEqual(T.batch_class(b["failures"]), "A2")


if __name__ == "__main__":
    unittest.main()
