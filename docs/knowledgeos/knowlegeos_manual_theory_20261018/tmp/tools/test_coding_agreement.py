"""Tests for coding_agreement.py and coding_leak_check.py (the S0651 coding test, package B; decision 2026-12-03T09:51:24Z).
Written before the tools. Synthetic data only: no finding text, no corpus text.
Run: python3 -I tmp/tools/test_coding_agreement.py"""
import sys, pathlib, unittest
HERE = pathlib.Path(__file__).resolve().parent
sys.path.insert(0, str(HERE))
import coding_agreement as ca
import coding_leak_check as lc


def sheet(rows):
    """rows: (item, field, code, reason) -> the sheet structure the tool reads."""
    return ca.parse_rows([dict(item=i, field=f, code=c, reason=r) for i, f, c, r in rows])


class Agreement(unittest.TestCase):
    def test_raw_agreement_counts_agreed_of_coded(self):
        a = sheet([("1", "class", "missed home", "r"), ("2", "class", "other", "r"), ("3", "class", "other", "r")])
        b = sheet([("1", "class", "missed home", "r"), ("2", "class", "other", "r"), ("3", "class", "missed home", "r")])
        res = ca.field_agreement(a, b, "class")
        self.assertEqual((res["agreed"], res["coded"]), (2, 3))

    def test_kappa_withheld_below_20_items(self):
        a = sheet([(str(i), "class", "other" if i % 2 else "missed home", "r") for i in range(10)])
        res = ca.field_agreement(a, a, "class")
        self.assertIsNone(res["kappa"])
        self.assertIn("fewer than 20", res["kappa_note"])

    def test_kappa_withheld_when_one_value_occurs(self):
        a = sheet([(str(i), "class", "other", "r") for i in range(25)])
        res = ca.field_agreement(a, a, "class")
        self.assertIsNone(res["kappa"])
        self.assertIn("one value", res["kappa_note"])

    def test_kappa_matches_hand_computation(self):
        # 20 items: both say X on 8, both Y on 8, A=X/B=Y on 2, A=Y/B=X on 2. po = 16/20 = .8; pe = .5*.5 + .5*.5 = .5; kappa = .6
        rows_a, rows_b = [], []
        for i in range(20):
            x, y = ("X", "X") if i < 8 else ("Y", "Y") if i < 16 else ("X", "Y") if i < 18 else ("Y", "X")
            rows_a.append((str(i), "class", x, "r")); rows_b.append((str(i), "class", y, "r"))
        res = ca.field_agreement(sheet(rows_a), sheet(rows_b), "class")
        self.assertAlmostEqual(res["kappa"], 0.6, places=6)

    def test_several_code_field_per_value(self):
        a = sheet([("1", "aspects", "SU; RA", "r"), ("2", "aspects", "DR", "r")])
        b = sheet([("1", "aspects", "SU", "r"), ("2", "aspects", "DR", "r")])
        res = ca.several_agreement(a, b, "aspects")
        self.assertEqual((res["SU"]["agreed"], res["SU"]["coded"]), (2, 2))
        self.assertEqual((res["RA"]["agreed"], res["RA"]["coded"]), (1, 2))
        self.assertNotIn("identity", res)  # never identity of the sets

    def test_unavailable_is_counted_apart_not_as_agreement(self):
        a = sheet([("1", "class", "unavailable", "r"), ("2", "class", "other", "r")])
        b = sheet([("1", "class", "unavailable", "r"), ("2", "class", "other", "r")])
        res = ca.field_agreement(a, b, "class")
        self.assertEqual((res["agreed"], res["coded"], res["unavailable"]), (1, 1, 1))

    def test_item_lists_must_match(self):
        a = sheet([("1", "class", "other", "r")])
        b = sheet([("2", "class", "other", "r")])
        with self.assertRaises(ca.SheetError):
            ca.field_agreement(a, b, "class")

    def test_untestable_field_refused(self):
        a = sheet([("1", "detected by", "paired reader", "r")])
        with self.assertRaises(ca.SheetError):
            ca.check_fields(a)

    def test_reasons_missing_counted_per_coder(self):
        a = sheet([("1", "class", "other", ""), ("2", "class", "other", "r")])
        self.assertEqual(ca.reasons_missing(a), 1)


class Reconciliation(unittest.TestCase):
    def test_reconciled_unresolved_and_each_coders_figure(self):
        a = sheet([("1", "class", "X", "r"), ("2", "class", "X", "r"), ("3", "class", "X", "r")])
        b = sheet([("1", "class", "X", "r"), ("2", "class", "Y", "r"), ("3", "class", "Y", "r")])
        ra = ca.parse_changes([dict(item="2", field="class", code="Y", reason="r")])   # A moves to B on item 2
        rb = ca.parse_changes([])
        out = ca.reconcile(a, b, ra, rb, "class")
        self.assertEqual(out["reconciled"], {"1": "X", "2": "Y"})
        self.assertEqual(out["unresolved"], ["3"])
        self.assertEqual(out["under_coder_a"], {"X": 2, "Y": 1})  # items 1,2 reconciled + 3 under A's code
        self.assertEqual(out["under_coder_b"], {"X": 1, "Y": 2})

    def test_a_coder_changes_once_and_only_its_own_disagreements(self):
        a = sheet([("1", "class", "X", "r"), ("2", "class", "X", "r")])
        b = sheet([("1", "class", "X", "r"), ("2", "class", "Y", "r")])
        with self.assertRaises(ca.SheetError):   # item 1 was agreed: no change allowed
            ca.reconcile(a, b, ca.parse_changes([dict(item="1", field="class", code="Y", reason="r")]), ca.parse_changes([]), "class")
        with self.assertRaises(ca.SheetError):   # two changes to one item
            ca.parse_changes([dict(item="2", field="class", code="Y", reason="r"), dict(item="2", field="class", code="Z", reason="r")])

    def test_no_threshold_or_verdict_in_the_report(self):
        a = sheet([(str(i), "class", "X" if i % 2 else "Y", "r") for i in range(20)])
        text = ca.report_markdown({"class": ca.field_agreement(a, a, "class")})
        for word in ("sufficient", "pass", "fail", "acceptable", "reliable"):
            self.assertNotIn(word, text.lower())


class LeakCheck(unittest.TestCase):
    def test_refuses_a_code_left_in_a_stripped_item(self):
        hits = lc.leaks([dict(item="1", text="the reviewer graded this high and called it a missed home")])
        self.assertTrue(any("high" in h for h in hits) and any("missed home" in h for h in hits))

    def test_passes_a_clean_item(self):
        self.assertEqual(lc.leaks([dict(item="1", text="the claim at L12 cites the source for a wider scope than it states")]), [])

    def test_word_boundaries(self):
        self.assertEqual(lc.leaks([dict(item="1", text="the highway section")]), [])


if __name__ == "__main__":
    unittest.main(verbosity=1)
