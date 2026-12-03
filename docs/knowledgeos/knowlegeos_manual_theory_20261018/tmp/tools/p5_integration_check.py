"""Acceptance checks for P5 (integration track), unit 01: the section map of §8.12–§8.187 and the Part II primitive table.

Written before the work (test-first; the Principal's authorisation of P5, 2026-12-03). The checks are mechanical;
judgement items (a primitive's bearer, its independence model) are the blind reviewer's.

Run:  python3 -I tmp/tools/p5_integration_check.py [--map PATH] [--primitives PATH]
Exit 0 when every check passes, 1 otherwise. Opens no corpus file.
"""
import argparse, csv, pathlib, re, sys

W = pathlib.Path(__file__).resolve().parents[2]          # the lane root
T = W / '06-theory'
M = T / 'manuscript'
UNIT = M / 'review/INTEGRATION-P5-01'
PARTS = {'I', 'II', 'III', 'IV', 'V', 'VI', 'A', 'B'}
STATES = {'holds', 'provisional', 'mostly refuted', 'missing'}
STATUSES = {'VALIDATED', 'PROVISIONAL', 'INVALID'}
MAP_COLS = ['section', 'file', 'parts', 'basis']
PRIM_COLS = ['primitive', 'bearer', 'book_locations', 'concept_ids', 'register_status', 'independence', 'state', 'notes']
SEC_RE = re.compile(r'§(\d+)\.(\d+)')


def read_tsv(path, cols):
    with open(path, encoding='utf-8', newline='') as f:
        rows = list(csv.reader(f, delimiter='\t'))
    if not rows or rows[0] != cols:
        return None, [f'{path.name}: header must be {cols}, got {rows[0] if rows else "nothing"}']
    out, errs = [], []
    for i, r in enumerate(rows[1:], 2):
        if len(r) != len(cols):
            errs.append(f'{path.name} L{i}: {len(r)} fields, expected {len(cols)}')
            continue
        out.append(dict(zip(cols, r)))
    return out, errs


def load_register(path=T / 'CONCEPT-REGISTER.tsv'):
    with open(path, encoding='utf-8', newline='') as f:
        rows = list(csv.reader(f, delimiter='\t'))
    h = rows[0]
    i, s = h.index('concept_id'), h.index('status')
    return {r[i]: r[s] for r in rows[1:] if len(r) > s}


def section_files(manuscript=M):
    """Map 'N.M' -> file name, for every section file of every chapter (NN.MM-*.md or NN.MMM-*.md)."""
    out = {}
    for p in manuscript.glob('chapter_*/*.md'):
        m = re.match(r'(\d\d)\.(\d+)[a-z]?-', p.name)
        if m and m.group(2) not in ('00', '99'):
            out[f'{int(m.group(1))}.{int(m.group(2))}'] = p.name
    return out


def chapter8_range(files, lo=12, hi=187):
    return {k: v for k, v in files.items() if k.startswith('8.') and lo <= int(k.split('.')[1]) <= hi}


def check_map(rows, files):
    errs = []
    want = chapter8_range(files)
    seen = {}
    for r in rows:
        sec = r['section'].lstrip('§')
        if sec in seen:
            errs.append(f'map: §{sec} listed twice')
        seen[sec] = r
        if sec not in want:
            errs.append(f'map: §{sec} is not a §8.12–§8.187 section file')
            continue
        if r['file'] != want[sec]:
            errs.append(f'map: §{sec} file {r["file"]!r} is not {want[sec]!r}')
        parts = [p.strip() for p in r['parts'].split(',') if p.strip()]
        if not parts or any(p not in PARTS for p in parts):
            errs.append(f'map: §{sec} parts {r["parts"]!r} not a non-empty subset of {sorted(PARTS)}')
        if not r['basis'].strip():
            errs.append(f'map: §{sec} has no basis')
    for sec in sorted(set(want) - set(seen), key=lambda s: int(s.split('.')[1])):
        errs.append(f'map: §{sec} not mapped')
    return errs


def outline_primitives(path=M / 'BOOK-OUTLINE.md'):
    """The candidate primitives of BOOK-OUTLINE §1 (first cell of each table row), stripped of marks."""
    text = open(path, encoding='utf-8').read()
    sect = text.split('## 1.', 1)[1].split('\n## ', 1)[0]
    names = []
    for line in sect.splitlines():
        if line.startswith('|') and not line.startswith('|---') and 'Candidate primitive' not in line:
            cell = line.split('|')[1].strip()
            cell = re.sub(r'\*\([^)]*\)\*', '', cell)          # drop italic notes like *(candidate, ...)*
            cell = re.sub(r'\([^)]*\)', '', cell)              # drop parenthetical labels like (F23)
            cell = cell.replace('*', '').strip()
            if cell.startswith('Candidates added by the corpus'):
                names += ['Visibility', 'Standing']   # the row's candidates: visibility §1.7, standing §1.2
            elif cell:
                names.append(cell)
    return names


def check_primitives(rows, register, files, outline_names):
    errs = []
    names = {r['primitive'].strip() for r in rows}
    for n in outline_names:
        if n not in names:
            errs.append(f'primitives: BOOK-OUTLINE §1 candidate {n!r} has no row')
    for r in rows:
        p = r['primitive'].strip() or '(blank)'
        if not r['bearer'].strip():
            errs.append(f'primitives: {p}: no bearer (write "open" with its fork if undecided)')
        if not r['independence'].strip():
            errs.append(f'primitives: {p}: independence empty (write the model, or "not tested")')
        refs = SEC_RE.findall(r['book_locations'])
        if not refs:
            errs.append(f'primitives: {p}: no § location')
        for a, b in refs:
            if f'{int(a)}.{int(b)}' not in files:
                errs.append(f'primitives: {p}: §{a}.{b} does not resolve to a section file')
        ids = [x.strip() for x in r['concept_ids'].split(';') if x.strip()]
        sts = [x.strip() for x in r['register_status'].split(';') if x.strip()]
        if ids == ['none']:
            ids, sts_expected = [], ['none']
            if sts != sts_expected:
                errs.append(f'primitives: {p}: concept_ids "none" needs register_status "none"')
        elif len(ids) != len(sts):
            errs.append(f'primitives: {p}: {len(ids)} concept IDs but {len(sts)} statuses')
        for cid, st in zip(ids, sts):
            if cid not in register:
                errs.append(f'primitives: {p}: {cid} not in the register')
            elif st != register[cid]:
                errs.append(f'primitives: {p}: {cid} status {st!r} differs from the register {register[cid]!r}')
        state = r['state'].strip()
        if state not in STATES:
            errs.append(f'primitives: {p}: state {state!r} not in {sorted(STATES)}')
        reg = [register.get(c) for c in ids]
        if state == 'holds' and 'VALIDATED' not in reg:
            errs.append(f'primitives: {p}: "holds" needs at least one VALIDATED concept (no upgrade)')
        if state == 'missing' and ids:
            errs.append(f'primitives: {p}: "missing" with concept IDs listed')
        if state != 'missing' and not ids and state != 'provisional':
            errs.append(f'primitives: {p}: no concept ID, so state can be only "missing" or "provisional"')
        if 'INVALID' in reg and 'INVALID' not in r['notes'] and 'invalid' not in r['notes']:
            errs.append(f'primitives: {p}: lists an INVALID concept without saying so in notes')
    return errs


def main(argv=None):
    ap = argparse.ArgumentParser()
    ap.add_argument('--map', default=str(UNIT / 'SECTION-MAP.tsv'))
    ap.add_argument('--primitives', default=str(UNIT / 'PRIMITIVES.tsv'))
    a = ap.parse_args(argv)
    files, register = section_files(), load_register()
    errs = []
    for path, cols, fn in ((pathlib.Path(a.map), MAP_COLS, lambda rows: check_map(rows, files)),
                           (pathlib.Path(a.primitives), PRIM_COLS,
                            lambda rows: check_primitives(rows, register, files, outline_primitives()))):
        if not path.exists():
            errs.append(f'{path.name}: missing')
            continue
        rows, e = read_tsv(path, cols)
        errs += e
        if rows is not None:
            errs += fn(rows)
    for e in errs:
        print('FAIL', e)
    print(f'p5_integration_check: {len(errs)} failure(s)')
    return 1 if errs else 0


if __name__ == '__main__':
    sys.exit(main())
