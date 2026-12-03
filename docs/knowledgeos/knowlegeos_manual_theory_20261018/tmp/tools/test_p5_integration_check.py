"""Tests for p5_integration_check.py. Run: python3 -I tmp/tools/test_p5_integration_check.py"""
import sys, pathlib, unittest
HERE = pathlib.Path(__file__).resolve().parent
sys.path.insert(0, str(HERE))
import p5_integration_check as c

FILES = {'8.12': '08.12-a.md', '8.13': '08.13-b.md', '1.10': '01.10-c.md', '9.8': '09.08-d.md'}
REG = {'CON-0001': 'VALIDATED', 'CON-0002': 'PROVISIONAL', 'CON-0003': 'INVALID'}


def prim(**kw):
    r = dict(primitive='History', bearer='the record', book_locations='§9.8', concept_ids='CON-0001',
             register_status='VALIDATED', independence='not tested', state='holds', notes='')
    r.update(kw)
    return r


class Map(unittest.TestCase):
    def rows(self):
        return [dict(section='§8.12', file='08.12-a.md', parts='III', basis='index row: provenance'),
                dict(section='8.13', file='08.13-b.md', parts='II, V', basis='index row')]

    def test_complete_map_passes(self):
        self.assertEqual(c.check_map(self.rows(), FILES), [])

    def test_unmapped_section_fails(self):
        self.assertTrue(any('§8.13 not mapped' in e for e in c.check_map(self.rows()[:1], FILES)))

    def test_bad_part_fails(self):
        r = self.rows(); r[0]['parts'] = 'VII'
        self.assertTrue(c.check_map(r, FILES))

    def test_empty_basis_fails(self):
        r = self.rows(); r[1]['basis'] = ' '
        self.assertTrue(c.check_map(r, FILES))

    def test_wrong_file_fails(self):
        r = self.rows(); r[0]['file'] = '08.12-x.md'
        self.assertTrue(c.check_map(r, FILES))

    def test_out_of_range_fails(self):
        r = self.rows() + [dict(section='§1.10', file='01.10-c.md', parts='II', basis='x')]
        self.assertTrue(c.check_map(r, FILES))


class Primitives(unittest.TestCase):
    def test_good_row_passes(self):
        self.assertEqual(c.check_primitives([prim()], REG, FILES, ['History']), [])

    def test_outline_candidate_without_row_fails(self):
        self.assertTrue(any('Trust' in e for e in c.check_primitives([prim()], REG, FILES, ['History', 'Trust'])))

    def test_status_differs_from_register_fails(self):
        self.assertTrue(c.check_primitives([prim(register_status='PROVISIONAL')], REG, FILES, []))

    def test_holds_without_validated_fails(self):
        r = prim(concept_ids='CON-0002', register_status='PROVISIONAL', state='holds')
        self.assertTrue(any('no upgrade' in e for e in c.check_primitives([r], REG, FILES, [])))

    def test_unknown_concept_fails(self):
        self.assertTrue(c.check_primitives([prim(concept_ids='CON-9999')], REG, FILES, []))

    def test_unresolved_section_fails(self):
        self.assertTrue(c.check_primitives([prim(book_locations='§7.4')], REG, FILES, []))

    def test_empty_independence_fails(self):
        self.assertTrue(c.check_primitives([prim(independence='')], REG, FILES, []))

    def test_invalid_concept_must_be_noted(self):
        r = prim(concept_ids='CON-0001; CON-0003', register_status='VALIDATED; INVALID')
        self.assertTrue(c.check_primitives([r], REG, FILES, []))
        r['notes'] = 'CON-0003 INVALID as stated'
        self.assertEqual(c.check_primitives([r], REG, FILES, []), [])

    def test_none_concepts_missing_state(self):
        r = prim(concept_ids='none', register_status='none', state='missing')
        self.assertEqual(c.check_primitives([r], REG, FILES, []), [])
        r['state'] = 'holds'
        self.assertTrue(c.check_primitives([r], REG, FILES, []))


class Real(unittest.TestCase):
    def test_register_loads(self):
        reg = c.load_register()
        self.assertGreater(len(reg), 270)
        self.assertTrue(set(reg.values()) <= c.STATUSES)

    def test_outline_names_found(self):
        names = c.outline_primitives()
        self.assertIn('History', names)
        self.assertIn('Authority', names)
        self.assertGreaterEqual(len(names), 10)

    def test_range_has_175_sections(self):
        # §8.12–§8.187 less §8.99, which is skipped by design (08.99 is the change log; §8.98 is followed by §8.100)
        r = c.chapter8_range(c.section_files())
        self.assertEqual(len(r), 175)
        self.assertNotIn('8.99', r)

    def test_outline_candidates_row_expanded(self):
        names = c.outline_primitives()
        self.assertIn('Visibility', names)
        self.assertIn('Standing', names)
        self.assertNotIn('Candidates added by the corpus', names)


if __name__ == '__main__':
    unittest.main()
