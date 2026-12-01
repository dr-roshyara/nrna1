#!/usr/bin/env python3
"""Qualifier check, Part A (D-4; the Principal, 2026-12-01, option (a); working instruction K12).

Lists every claim whose header carries a restrictive qualifier and flags the places that may have dropped it.
Read-only: writes nothing; prints one Markdown report. Flags are CANDIDATES, not findings: a reviewer disposes of
each (Part B is the reviewer's step on the claim's body, which this tool cannot judge).

Usage: qualifier_check.py [--root DIR] --section 08.151 [--section 08.152 …]
       qualifier_check.py [--root DIR] --all                 (every section file in every chapter)

What it does, per section in scope:
  1. Extract each claim header (a line starting "**Cn." … "**"). The trailing label parenthesis "(Src; …)" is
     dropped; the rest is split at top-level ";" into segments. A segment's qualifiers are the restrictive phrases
     it contains: in form · in direction · in part · only · conditionally · on condition · not shown · not adopted ·
     Int step · and "for X" after an agreement word (agreed / in form / in direction / in part / divergence /
     only / holds). Each qualifier is one KEY.
  2. Closing verdicts: the italic sentences (*…*) in the claim's bullets that are not review tags "(…)". Flag
     (H) a header key found in no closing verdict of the claim, and (V) a verdict key not in the header
     (information: the body may scope more narrowly than the header says).
  3. Restatements: the section's row in its chapter's NN.00-index.md, every THEORY-MAP.md line naming the
     section, every SUMMARIES/NN.SUMMARY.md line naming it, and every line elsewhere in the book that cites one of
     its claims ("§8.151 C1", "§8.151, C1"). A restatement line is compared with each qualified segment that it
     overlaps in topic (at least two shared content words of five or more letters, qualifier words excluded):
     flag (R) when it lacks a key of that segment. A claim-level citation of a qualified claim with no topical
     overlap is listed (C) for the reader to check by hand.
Kind C lists only citing lines that carry none of the claim's keys.
Limits: lexical only. A paraphrase of a qualifier ("agreed in shape" for "in form") is flagged as missing; a
restatement on another topic that shares two words may be flagged wrongly; a dropped qualifier in a claim's body
is not found (that is Part B). Section-only citations other than the index, map and summary rows are not read.
"""
import pathlib, re, sys

if '-h' in sys.argv[1:] or '--help' in sys.argv[1:]:
    print(__doc__); sys.exit(0)

a = sys.argv[1:]
root = pathlib.Path(a[a.index('--root') + 1]) if '--root' in a else pathlib.Path(__file__).resolve().parents[2]
secs = [a[i + 1] for i, x in enumerate(a) if x == '--section']
M = root / '06-theory' / 'manuscript'
MAP = root / '06-theory' / 'THEORY-MAP.md'


def file_key(p):
    m = re.match(r'(\d\d)\.(\d{2,3})(?!\d)', p.name)
    return (int(m.group(1)), int(m.group(2))) if m else (999, 999)


allfiles = sorted([p for p in M.glob('chapter_*/*.md') if re.match(r'\d\d\.\d{2,3}-', p.name)
                   and not re.match(r'\d\d\.(00|99)-', p.name)], key=file_key)
if '--all' in a:
    scope = allfiles
else:
    scope = []
    for s in secs:
        hit = [p for p in allfiles if p.name.startswith(s + '-')]
        assert len(hit) == 1, f'section file for {s}: {hit}'
        scope += hit

FIXED = [('in form', r'\bin form\b'), ('in direction', r'\bin direction\b'), ('in part', r'\bin part\b'),
         ('only', r'\bonly\b'), ('conditionally', r'\bconditionally\b'), ('on condition', r'\bon condition\b'),
         ('not shown', r'\bnot shown\b'), ('not adopted', r'\bnot adopted\b'), ('Int step', r'\bInt step\b')]
FOR = re.compile(r"\b(?:agreed|in form|in direction|in part|divergence|only|holds)\s+(?:\w+\s+){0,2}?for\s+"
                 r"((?:the |an? |its |each |every )?[\w'’§.\-]+(?:\s[\w'’§.\-]+)?)", re.I)
FUNC = {'and', 'or', 'with', 'of', 'in', 'to', 'on', 'that', 'which', 'as', 'by', 'at', 'from', 'but', 'is', 'are', 'not', 'a', 'an', 'the'}
ARTS = {'the', 'a', 'an', 'its', 'each', 'every'}
QWORDS = {'form', 'direction', 'part', 'only', 'conditionally', 'condition', 'shown', 'adopted', 'agreed',
          'divergence', 'holds'}
STOP = {'which', 'their', 'there', 'where', 'these', 'those', 'about', 'other', 'within', 'without', 'under',
        'against', 'between', 'after', 'before', 'agreed', 'source', 'sources', 'record', 'estate', 'input',
        'counterpart', 'mapping', 'mappings', 'supporting', 'viewpoint', 'application', 'design', 'candidate',
        'candidates', 'adviser', 'report', 'reports', 'roles', 'review', 'restated', 'added', 'section'}


def keys(text):
    k = [name for name, rx in FIXED if re.search(rx, text, re.I)]
    for m in FOR.finditer(text):
        ws = m.group(1).strip().rstrip('.,').split()
        while ws and ws[-1].lower() in FUNC:
            ws.pop()
        if ws and ws[0].lower() not in ('example', 'instance') and any(w.lower() not in FUNC | ARTS for w in ws):
            k.append('for ' + ' '.join(ws))
    return list(dict.fromkeys(k))


def has_key(line, key):
    low = line.lower()
    if key.startswith('for '):
        words = [w for w in re.findall(r"[\w'’§.\-]+", key[4:].lower()) if w not in ('the', 'a', 'an', 'its', 'each', 'every')]
        return all(w in low for w in words)
    return re.search(dict(FIXED)[key], line, re.I) is not None


def content(text):
    return {w for w in re.findall(r'[a-zA-Z][a-zA-Z\-]{4,}', text.lower()) if w not in STOP and w not in QWORDS}


def split_top(text):
    out, depth, cur = [], 0, ''
    for ch in text:
        depth += ch in '([' ; depth -= ch in ')]'
        if ch == ';' and depth == 0:
            out.append(cur); cur = ''
        else:
            cur += ch
    return [s.strip() for s in out + [cur] if s.strip()]


def strip_labels(h):
    i = max(h.rfind(' (Src'), h.rfind(' (Ded'), h.rfind(' (Int'), h.rfind(' (Hyp'), h.rfind(' (Ext'))
    return h[:i] if i > 0 else h


def claims(path):
    lines = path.read_text(encoding='utf-8').split('\n')
    out, cur = [], None
    for n, l in enumerate(lines, 1):
        m = re.match(r'\*\*(C\d+[a-z]?)\.\s*(.*?)\*\*', l)
        if m:
            cur = {'id': m.group(1), 'line': n, 'header': strip_labels(m.group(2)), 'body': []}
            out.append(cur); continue
        if l.startswith('## ') or l.startswith('# '):
            cur = None; continue
        if cur is not None:
            cur['body'].append((n, l))
    for c in out:
        c['segments'] = [(s, keys(s)) for s in split_top(c['header'])]
        c['segments'] = [(s, k) for s, k in c['segments'] if k]
        v = []
        for n, l in c['body']:
            for it in re.findall(r'(?:^|(?<=[\s(\[]))\*(?!\*)([^*\n]{3,}?)(?<![\s*])\*(?=$|[\s.,;:)\]])', l):
                if not it.lstrip().startswith('('):
                    v.append((n, it))
        c['verdicts'] = v
    return out


def sec_id(path):
    """Section id as written in the book, and every form it is cited by: §8.06 and §8.6 both occur; the index
    writes "| 8.6 |" (unpadded), section files and most citations "§8.06"."""
    m = re.match(r'(\d\d)\.(\d{2,3})', path.name)
    padded = f'{int(m.group(1))}.{m.group(2)}'
    forms = [padded] + ([f'{int(m.group(1))}.{int(m.group(2))}'] if m.group(2).startswith('0') else [])
    return padded, forms, m.group(1)


def lines_of(p):
    return p.read_text(encoding='utf-8').split('\n') if p.exists() else []


report, total_flags, total_claims = [], 0, 0
for path in scope:
    sid, forms, ch = sec_id(path)
    alt = '|'.join(re.escape(f) for f in forms)
    cl = [c for c in claims(path) if c['segments']]
    if not cl:
        continue
    report += [f'## §{sid}', f'`{path.relative_to(root)}`', '']
    rest = []   # (where, line text, claim id or None)
    idx = path.parent / f'{ch}.00-index.md'
    for n, l in enumerate(lines_of(idx), 1):
        if any(l.startswith(f'| {f} |') for f in forms):
            rest.append((f'{idx.name}:{n}', l, None))
    for n, l in enumerate(lines_of(MAP), 1):
        if re.search(rf'§(?:{alt})(?![\d])', l):
            rest.append((f'THEORY-MAP.md:{n}', l, None))
    summ = M / 'SUMMARIES' / f'{ch}.SUMMARY.md'
    for n, l in enumerate(lines_of(summ), 1):
        if re.search(rf'§(?:{alt})(?![\d])', l):
            rest.append((f'SUMMARIES/{summ.name}:{n}', l, None))
    cite = re.compile(rf'§(?:{alt}),?\s+(C\d+[a-z]?)\b')
    for f in allfiles:
        if f == path:
            continue
        for n, l in enumerate(lines_of(f), 1):
            for m in cite.finditer(l):
                rest.append((f'{f.parent.name}/{f.name[:12]}…:{n}', l, m.group(1)))
    rows = []
    for c in cl:
        total_claims += 1
        hk = list(dict.fromkeys(k for _, ks in c['segments'] for k in ks))
        vtext = ' '.join(t for _, t in c['verdicts'])
        for k in hk:
            if c['verdicts'] and not has_key(vtext, k):
                rows.append(('H', c['id'], k, f'header L{c["line"]}', 'header qualifier in no closing verdict'))
        for n, t in c['verdicts']:
            for k in keys(t):
                if k not in hk and not any(has_key(s, k) for s, _ in c['segments']):
                    rows.append(('V', c['id'], k, f'L{n}', f'verdict "{t[:70]}" scopes beyond the header'))
        for where, l, cid in rest:
            if cid is not None and cid != c['id']:
                continue
            hit = False
            for s, ks in c['segments']:
                if len(content(s) & content(l)) >= 2:
                    hit = True
                    for k in ks:
                        if not has_key(l, k):
                            rows.append(('R', c['id'], k, where, f'segment "{s[:60]}…"'))
            if cid == c['id'] and not hit and not any(has_key(l, k) for k in hk):
                rows.append(('C', c['id'], ', '.join(hk), where, 'cites the qualified claim; no topical overlap found, check by hand'))
    seen, uniq = set(), []
    for r in rows:
        if r not in seen:
            seen.add(r); uniq.append(r)
    report += [f'Qualified claims: {", ".join(c["id"] for c in cl)}. Flags: {len(uniq)}.', '']
    if uniq:
        report += ['| Kind | Claim | Qualifier | Where | Note |', '|---|---|---|---|---|'] + \
                  [f'| {k} | {cid} | {q} | {w} | {note.replace("|", "/")} |' for k, cid, q, w, note in uniq]
    report.append('')
    total_flags += len(uniq)

print(f'# Qualifier check (Part A)\n\n*{len(scope)} section file(s) in scope; {total_claims} qualified claim(s); '
      f'{total_flags} flag(s). Kinds: H header qualifier in no closing verdict; V verdict qualifier not in the header '
      '(information); R restatement overlapping a qualified segment without its key; C claim-level citation to check '
      'by hand. Flags are candidates, not findings.*\n')
print('\n'.join(report))
print(f'QC: {total_claims} qualified claim(s), {total_flags} flag(s)')
