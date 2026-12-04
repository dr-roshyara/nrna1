#!/usr/bin/env python3
"""Copies check (Rulebook v1.7 §4, "One home per claim"; V17-08). Read-only: prints one Markdown report. An AID: its use changes
only by an amendment (§13) after an acceptance test with planted drops; Part B (§6.4) stays authoritative. Unused until v1.7 is
activated.

Usage: claim_copies_check.py [--root DIR] --section 08.188 [--section 08.189 …]

For every claim in scope it lists each copy and the qualifying words of the home that the copy lacks.
  Claims: every bold claim header at the start of a line, whatever its form: "**C1.", "**R2.", "**M3.", "**T4.", "**Result B1, …"
    (one or two capitals, one or two digits, an optional letter; "**L179 …" is a line reference, not a claim). The lesson of Part A at S0685-S0723 (only "**Cn." parsed) is not repeated.
  Qualifying words: the closed set of §4, from the claim's header (its trailing label parenthesis dropped): only · in form ·
    in direction · in part · conditionally · "for X" directly after an agreement word (agreed, in form, in direction, in part,
    divergence, only, holds); extension: on condition · not shown · not adopted · Int step. No other word is a key until an
    amendment lists it (§4).
  Copies (§4): the section title; status and header lines (between the title and the first "##"); the items of .1, .5 and .6 (by
    subsection number); the chapter index row (NN.00-index.md, the row naming the file or the section); THEORY-MAP.md lines naming
    the section; the chapter change-log rows naming it (NN.99-change-log.md; the third column, the text removed, is the "before"
    text and is not a copy); SUMMARIES/NN.SUMMARY.md lines naming it. .2 and .4 are neither home nor copy and are not read.
  A copy restates a claim when it shares at least two content words (five or more letters, qualifier and common words excluded) with
  the header, or names the claim's ID and has three content words of its own. A copy that names the claim and restates nothing is a
  pointer and is never flagged.
Limits: lexical only. A qualifier paraphrased ("in shape" for "in form") is flagged as missing; a copy on another topic sharing two
words may be flagged wrongly; a copy restating in other words is missed; qualifiers in the body but not the header are not keys
(Part B judges the body). Flags are candidates, not findings: each gets a disposition (confirmed / false alarm). The output is never
the verifier's inventory (§6.5).
Exit status: 1 if any flag is raised, 0 otherwise.
"""
import pathlib, re, sys

a = sys.argv[1:]
if not a or '-h' in a or '--help' in a:
    print(__doc__); sys.exit(0)
ROOT = pathlib.Path(a[a.index('--root') + 1]) if '--root' in a else pathlib.Path(__file__).resolve().parents[2]
SECS = [a[i + 1] for i, x in enumerate(a) if x == '--section']
MAN = ROOT / '06-theory' / 'manuscript'
MAP = ROOT / '06-theory' / 'THEORY-MAP.md'

FIXED = [('in form', r'\bin form\b'), ('in direction', r'\bin direction\b'), ('in part', r'\bin part\b'),
         ('only', r'\bonly\b'), ('conditionally', r'\bconditionally\b'), ('on condition', r'\bon condition\b'),
         ('not shown', r'\bnot shown\b'), ('not adopted', r'\bnot adopted\b'), ('Int step', r'\bInt step\b')]
FOR = re.compile(r"\b(?:agreed|in form|in direction|in part|divergence|only|holds)\s+(?:\w+\s+){0,2}?for\s+"
                 r"((?:the |an? |its |each |every )?[\w'’§\-]+(?:\s[\w'’§\-]+)?)", re.I)
ARTS = r'(?:the |an? |its |each |every )?'
QWORDS = {'form', 'direction', 'part', 'only', 'conditionally', 'condition', 'shown', 'adopted', 'agreed', 'divergence', 'holds'}
STOP = {'which', 'their', 'there', 'where', 'these', 'those', 'about', 'other', 'within', 'without', 'under', 'against', 'between',
        'after', 'before', 'source', 'sources', 'record', 'restated', 'section', 'settled', 'status', 'claim', 'claims'}
HEAD = re.compile(r'^\*\*(?:Result\s+)?([A-Z]{1,2}\d{1,2}[a-z]?)\b(.*?)\*\*')  # one or two digits: "**L179 …" is a line reference


def keys(text):
    k = [(n, rx) for n, rx in FIXED if re.search(rx, text, re.I)]
    for m in FOR.finditer(text):
        x = m.group(1).strip(" .,;:'’")
        bare = re.sub(r'^(?:the|an?|its|each|every)\s+', '', x, flags=re.I)
        k.append((f'for {x}', rf'\bfor\s+{ARTS}{re.escape(bare)}\b'))
    return k


def words(text):
    return {w for w in re.findall(r'[a-z][a-z\-]{4,}', text.lower()) if w not in QWORDS and w not in STOP}


def read(p):
    return p.read_text(encoding='utf-8').split('\n') if p.exists() else []


def names_sec(line, num):
    return re.search(rf'§{re.escape(num)}(?![\d]|\.\d)', line) is not None


rows, summary = [], []
for s in SECS:
    chn = s.split('.')[0]
    d = MAN / f'chapter_{chn}'
    hit = sorted(d.glob(f'{s}-*.md')) if d.exists() else []
    if len(hit) != 1:
        print(f'section file for {s}: {len(hit)} found', file=sys.stderr); sys.exit(2)
    f = hit[0]; L = read(f)
    num = re.match(r'#\s+(\d+\.\d+)', L[0]).group(1) if L and re.match(r'#\s+\d+\.\d+', L[0]) else f'{int(chn)}.{int(s.split(".")[1])}'
    claims = []
    for ln in L:
        m = HEAD.match(ln)
        if m:
            h = re.sub(r'\s*\([^()]*\)\s*\.?\s*$', '', m.group(2))
            k = keys(h)
            if k: claims.append((m.group(1), h, k))
    summary.append(f'§{num}: ' + ('Qualified claims: ' + ', '.join(f"{c} ({'; '.join(n for n, _ in k)})" for c, _, k in claims)
                                  if claims else 'Qualified claims: none'))
    copies = []  # (site, file name, text)
    first_sub = next((i for i, x in enumerate(L) if x.startswith('## ')), len(L))
    if L and L[0].startswith('# '): copies.append(('title L1', f.name, L[0]))
    copies += [(f'status L{i + 1}', f.name, L[i]) for i in range(1, first_sub) if L[i].strip()]
    cur = None
    for i, x in enumerate(L):
        if x.startswith('## '):
            m = re.match(rf'##\s+{re.escape(num)}\.(\d+)\b', x); cur = m.group(1) if m else None; continue
        if cur in ('1', '5', '6') and x.strip(): copies.append((f'.{cur} L{i + 1}', f.name, x))
    for i, x in enumerate(read(d / f'{chn}.00-index.md')):
        if x.startswith('|') and (f.name in x or re.match(rf'\|\s*{re.escape(num)}\s*\|', x)): copies.append((f'index L{i + 1}', f'{chn}.00-index.md', x))
    for i, x in enumerate(read(MAP)):
        if names_sec(x, num): copies.append((f'map L{i + 1}', 'THEORY-MAP.md', x))
    for i, x in enumerate(read(d / f'{chn}.99-change-log.md')):
        if x.startswith('|') and names_sec(x, num):
            cells = x.strip().strip('|').split('|')
            t = ' '.join(cells[:2] + cells[3:]) if len(cells) >= 4 else x
            copies.append((f'change-log L{i + 1}', f'{chn}.99-change-log.md', t))
    for i, x in enumerate(read(MAN / 'SUMMARIES' / f'{chn}.SUMMARY.md')):
        if names_sec(x, num): copies.append((f'summary L{i + 1}', f'SUMMARIES/{chn}.SUMMARY.md', x))
    for cid, h, k in claims:
        hw = words(h)
        for site, fn, t in copies:
            own = re.sub(rf'§{re.escape(num)},?\s*', '', t)
            names_id = re.search(rf'\b{cid}\b', t) is not None
            restates = len(hw & words(own)) >= 2 or (names_id and len(words(re.sub(rf'\b{cid}\b', '', own))) >= 3)
            if not restates: continue
            lacks = [n for n, rx in k if not re.search(rx, t, re.I)]
            if lacks: rows.append((cid, site, fn, '; '.join(lacks)))

print(f'# Copies check (aid; Rulebook v1.7 §4)\n\n*{len(SECS)} section(s); {len(rows)} flag(s). Flags are candidates, not findings.*\n')
for x in summary: print(x)
if rows:
    print('\n| Claim | Site | File | Lacks |\n|---|---|---|---|')
    for r in rows: print('| ' + ' | '.join(r) + ' |')
sys.exit(1 if rows else 0)
