"""Tests for allowed_order.py and close_source.py's allowed-list rules (the Principal, 2026-10-25).
Run: python3 -I tmp/tools/test_allowed_order.py   (the --start test runs the real tool; a refused start writes nothing)"""
import sys, json, pathlib, subprocess, unittest
HERE = pathlib.Path(__file__).resolve().parent
W = HERE.parents[1]
sys.path.insert(0, str(HERE))
import allowed_order as ao

INDEX = [json.loads(l) for l in open(W / '02-FILES.jsonl', encoding='utf-8')]
POS = {r['source_id']: i for i, r in enumerate(INDEX)}
ALLOWED = ao.load_allowed(W.parent / 'knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv')
STARTS = W / 'tmp/corpus-reading/START-TIMES.tsv'


class AllowedOrder(unittest.TestCase):
    def test_s0155_to_s0157_not_allowed(self):
        for s in ('S0155', 'S0156', 'S0157'):
            self.assertNotIn(INDEX[POS[s]]['path'], ALLOWED, s)

    def test_next_after_s0154_skips_three(self):
        nxt, skipped = ao.next_allowed(INDEX, POS['S0154'], ALLOWED)
        self.assertEqual(nxt, 'S0158')
        self.assertEqual(skipped, ['S0155', 'S0156', 'S0157'])

    def test_next_after_allowed_is_plain(self):
        self.assertEqual(ao.next_allowed(INDEX, POS['S0151'], ALLOWED), ('S0152', []))

    def test_synthetic(self):
        idx = [{'source_id': f'S{i}', 'path': f'p{i}'} for i in range(5)]
        self.assertEqual(ao.next_allowed(idx, 0, {'p3'}), ('S3', ['S1', 'S2']))
        self.assertEqual(ao.next_allowed(idx, 3, {'p3'}), (None, ['S4']))

    def test_start_refuses_and_writes_nothing(self):
        before = STARTS.read_bytes() if STARTS.exists() else b''
        for s in ('S0155', 'S0156', 'S0157'):
            r = subprocess.run([sys.executable, '-I', str(HERE / 'close_source.py'), '--start', s],
                               capture_output=True, text=True)
            self.assertNotEqual(r.returncode, 0, s)
            self.assertIn('NOT on the allowed list', r.stderr + r.stdout)
        after = STARTS.read_bytes() if STARTS.exists() else b''
        self.assertEqual(before, after)


EXCL_TSV = W / 'EXCLUDED-CORPUS.tsv'
ALLOWED_TSV = W.parent / 'knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv'
KERNEL = ('docs/knowledgeos/reviews/kernel/session1/', 'docs/knowledgeos/reviews/kernel/session2/')
SYNTH = 'docs/knowledgeos/reviews/synthesis/'      # the Principal, addendum 2026-12-02T14:55:11Z


def read_ids():
    import csv
    rows = list(csv.reader(open(W / 'tmp/corpus-reading/READ-LOG-CHRONO-20261018.tsv', encoding='utf-8'), delimiter='\t'))
    return {r[1] for r in rows[1:] if len(r) > 1}


def read_in_order_ids():
    import csv
    rows = list(csv.reader(open(W / 'tmp/corpus-reading/READ-LOG-CHRONO-20261018.tsv', encoding='utf-8'), delimiter='\t'))
    return {r[1] for r in rows[1:] if len(r) > 5 and r[5] in ('full', 'skim')}


class Excluded(unittest.TestCase):
    """The Principal, 2026-12-02 (addenda 14:21:39Z and 14:31:02Z): unread kernel session1/session2 entries are
    excluded from reading through EXCLUDED-CORPUS.tsv in the lane; CORPUS-ALLOWED.tsv is not edited."""

    def test_file_lists_exactly_the_unread_kernel_entries(self):
        excl = ao.load_excluded(EXCL_TSV)
        kernel = {r['path']: r['source_id'] for r in INDEX if r['path'].startswith(KERNEL)}
        unread = {p for p, s in kernel.items() if s not in read_ids()}
        self.assertEqual(len(kernel), 111)
        self.assertEqual(len(unread), 63)
        synth = {r['path'] for r in INDEX if r['path'].startswith(SYNTH)}
        self.assertEqual(len(synth), 305)
        self.assertEqual(excl, unread | synth)

    def test_rows_match_index_and_cite_the_decision(self):
        import csv
        rows = list(csv.DictReader(open(EXCL_TSV, encoding='utf-8'), delimiter='\t'))
        path_of = {r['source_id']: r['path'] for r in INDEX}
        for r in rows:
            self.assertEqual(path_of[r['source_id']], r['path'], r['source_id'])
            self.assertIn(r['path'], ALLOWED, r['source_id'])
            self.assertIn('14:55:11Z' if r['path'].startswith(SYNTH) else '14:21:39Z', r['decision'])

    def test_no_read_source_is_excluded(self):
        sid = {r['path']: r['source_id'] for r in INDEX}
        ex = {sid[p] for p in ao.load_excluded(EXCL_TSV)}
        self.assertFalse(ex & read_in_order_ids())
        self.assertEqual(ex & read_ids(), {'S1296'})   # consulted in BRANCH-01 only; excluded by decision 14:55:11Z

    def test_missing_file_excludes_nothing(self):
        self.assertEqual(ao.load_excluded(W / 'no-such-file.tsv'), set())

    def test_allowed_list_not_edited(self):
        r = subprocess.run(['git', 'diff', '--quiet', 'HEAD', '--', str(ALLOWED_TSV)], cwd=W)
        self.assertEqual(r.returncode, 0)

    # Fixed 2026-12-03 (decision record 2026-12-03T12:20:59Z): the first version hard-coded the live position of its day
    # (next S0651); the reading position has moved on, so the skip is tested at its own position through the function, and
    # the tool's live answer is checked against the function at whatever position it reports.
    def test_position_skips_excluded(self):
        ok = ALLOWED - ao.load_excluded(EXCL_TSV)
        self.assertEqual(ao.next_allowed(INDEX, POS['S0647'], ok), ('S0651', ['S0648', 'S0649', 'S0650']))

    def test_position_agrees_with_next_allowed(self):
        r = subprocess.run([sys.executable, '-I', str(HERE / 'close_source.py'), '--position'],
                           capture_output=True, text=True)
        pos = r.stdout.split('reading position: ', 1)[1].split(';', 1)[0].strip()
        nxt, _ = ao.next_allowed(INDEX, POS[pos], ALLOWED - ao.load_excluded(EXCL_TSV))
        self.assertIn(f'next in order: {nxt}', r.stdout)

    def test_start_refuses_excluded_and_writes_nothing(self):
        before = STARTS.read_bytes() if STARTS.exists() else b''
        r = subprocess.run([sys.executable, '-I', str(HERE / 'close_source.py'), '--start', 'S0648'],
                           capture_output=True, text=True)
        if r.returncode == 0:                  # not refused: undo the start row the real tool just wrote, then fail
            STARTS.write_bytes(before)
        self.assertNotEqual(r.returncode, 0)
        self.assertIn('EXCLUDED', r.stderr + r.stdout)
        self.assertEqual(before, STARTS.read_bytes() if STARTS.exists() else b'')

    def test_window_briefs_refuses_excluded(self):
        import tempfile
        with tempfile.TemporaryDirectory() as tmp:              # outside the repository; removed afterwards
            r = subprocess.run([sys.executable, '-I', str(HERE / 'window_briefs.py'), '--window', 'C999',
                                '--sources', 'S0648', '--section', '08.179', '--step', '1',
                                '--out-dir', tmp + '/out', '--review-dir', tmp], capture_output=True, text=True)
        self.assertNotEqual(r.returncode, 0)
        self.assertIn('EXCLUDED', r.stderr + r.stdout)


INCL_TSV = W / 'INCLUDED-CORPUS.tsv'
FLOG = W.parent / 'knowledgeos_theory_extraction_chatgpt_20261127/20261202_1700_F-series_starting-file.log'


class Included(unittest.TestCase):
    """The Principal, 2026-12-02 (addendum 16:11:00Z): INCLUDED-CORPUS.tsv lists the F-series files under their
    F-numbers; a record only, it changes no tool."""

    def rows(self):
        import csv
        return list(csv.DictReader(open(INCL_TSV, encoding='utf-8'), delimiter='\t'))

    def test_every_f_entry_once_with_its_path(self):
        import re
        want = {}
        for line in open(FLOG, encoding='utf-8'):
            m = re.match(r'(F\d{4})\t.*?(docs/\S.*)$', line.rstrip('\n'))
            if m:
                want[m.group(1)] = m.group(2).strip()
        rows = self.rows()
        self.assertEqual(len(want), 516)   # the list as saved 2026-12-02T16:08:12Z
        self.assertEqual([r['F_id'] for r in rows], sorted(want))
        self.assertEqual({r['F_id']: r['path'] for r in rows}, want)

    def test_s_number_is_the_index_entry_or_an_identical_copy(self):
        import hashlib
        sid = {r['path']: r['source_id'] for r in INDEX}
        path_of = {r['source_id']: r['path'] for r in INDEX}
        repo = W.parents[2]
        for r in self.rows():
            if r['path'] in sid:
                self.assertEqual(r['S_id'], sid[r['path']], r['F_id'])
                self.assertEqual(r['relation'], 'S-series source', r['F_id'])
            else:
                self.assertEqual(r['relation'], f"identical copy of {r['S_id']}", r['F_id'])
                self.assertEqual(hashlib.sha256((repo / r['path']).read_bytes()).digest(),
                                 hashlib.sha256((repo / path_of[r['S_id']]).read_bytes()).digest(), r['F_id'])

    def test_f0109_is_there_and_the_counts_hold(self):
        rows = {r['F_id']: r for r in self.rows()}
        self.assertEqual(rows['F0109']['S_id'], 'S0247')
        rel = [r['relation'] for r in rows.values()]
        self.assertEqual(sum(x == 'S-series source' for x in rel), 480)
        self.assertEqual(sum(x.startswith('identical copy') for x in rel), 36)
        self.assertEqual(sum(r['allowed'] == 'no (never-open)' for r in rows.values()), 8)

    def test_no_tool_reads_the_record(self):
        for t in ('close_source.py', 'window_briefs.py', 'allowed_order.py'):
            self.assertNotIn('INCLUDED-CORPUS', (HERE / t).read_text(), t)


if __name__ == '__main__':
    unittest.main(verbosity=1)
