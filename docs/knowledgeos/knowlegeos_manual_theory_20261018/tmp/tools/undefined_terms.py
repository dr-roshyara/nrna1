#!/usr/bin/env python3
"""Undefined-term candidate check, narrowed.

R2 of Rulebook v1.4 §2 step 8 (in force from 2026-10-24). Read-only: writes nothing.

Usage: undefined_terms.py [--root DIR] [--no-corpus] [--scope SPEC]
--scope SPEC (decision D2, the Principal, 2026-10-29): SPEC is a comma-separated list of chapters ("06"), sections
("08.27") or section ranges ("08.27-08.30"). The candidates that occur in a scoped section are printed FIRST, under
"# IN SCOPE", every tier, each to be judged by the reviewer; the whole-book list follows as background.
In scope means: tiers A and B, the token's FIRST use is in a scoped section (an undefined term is a defect where it
first appears); tier C, the section is scoped; tier D, the head or definition line is in a scoped section. Tokens of
tiers A and B used in scope but first used elsewhere are listed once more, for information, after the in-scope block.
Tokens: identifiers (e.g. RX-3, BC-7, OQ-5: [A-Z][A-Za-z]{0,6}-\\d+, or [A-Z]{2,}\\d+) and words ([a-z]{4,}, plural folded).
A token is DEFINED if the book, map or register shows a definition form for it: a bold or table-first-column entry
followed by a gloss (`**X**:` `**X** (` `**X** —` `| X |` `- **X**`), "X: " at a line start, "X means"/"X is the",
an expansion "X (Capitalised …)", or a register term containing it.
Families with a defining table are excluded (CON-, S-IDs, E-S…, F-forks in the map, T-/SEQ- to-dos, RC-, PS8-).
Tiers (output, most suspect first):
  A  undefined, and absent from every allowed corpus source: an identifier or word that nothing in the corpus or
     the book explains (planted or fabricated codes, invented terms);
  B  undefined identifier present in the corpus: a source code used without a book definition (first-use rule);
  C  undefined word present in the corpus, ranked: occurs in >= 3 sections, >= 8 times, never defined, and is
     marked as a term in the corpus (backticked or bold at least twice). Ranked by section count. Judgement needed.
  D  an ordinary word (hyphenated compounds included) used in a claim heading or a definition and defined nowhere in
     the book, kept if the corpus never uses it or marks it as a term at least twice (v1.4: "lane", "watermark",
     "seal-line"). Every location is listed, so a changed section's rows can be found by its number. Judgement needed.
Output: tier · token · book count · sections · corpus files · first location (tier D: all locations). Exit 0.
Limits: definition forms are heuristics (a gloss in running prose may be missed: a false positive; a bold word with
any colon counts as defined: a false negative). Tier C is a reading list, not a finding. Corpus scan reads the
allowed list only (CORPUS-ALLOWED.tsv), never sealed or hold-out files.
"""
import collections, csv, pathlib, re, sys
if '-h' in sys.argv[1:] or '--help' in sys.argv[1:]:
    print(__doc__); sys.exit(0)  # K8 (the Principal, 2026-11-30): --help prints usage and runs nothing

a = sys.argv[1:]
root = pathlib.Path(a[a.index('--root') + 1]) if '--root' in a else pathlib.Path(__file__).resolve().parents[2]
use_corpus = '--no-corpus' not in a
scope_spec = a[a.index('--scope') + 1] if '--scope' in a else None
T = root / '06-theory'
M = T / 'manuscript'
REPO = pathlib.Path(__file__).resolve().parents[5]
# Section numbers are NN.MM or NN.MMM (the Principal, 2026-11-03: §8.100 onward; NN.99 stays the change log).
# Parse with SECNO, compare and sort with sec_key: numerically, never as strings (08.100 after 08.99, not before 08.11).
SECNO = re.compile(r'(\d\d)\.(\d{2,3})(?!\d)')
secno = lambda name: (lambda m: f'{m.group(1)}.{m.group(2)}' if m else None)(SECNO.match(name))
sec_key = lambda sec: tuple(int(x) for x in sec.split('.')[:2])
secs = sorted((f for f in M.glob('chapter_*/*.md') if secno(f.name)), key=lambda f: sec_key(secno(f.name)))
aux = [p for p in (T / 'THEORY-MAP.md', T / 'CONCEPT-REGISTER.tsv') if p.exists()]
ID = re.compile(r'(?<![\w-])([A-Z][A-Za-z]{0,6}-\d+[a-z]?|[A-Z]{2,}\d+[a-z]?)(?![\w-])')
WD = re.compile(r'(?<![\w-])([a-z]{4,})(?![\w-])')
FAM = re.compile(r'^(CON|S\d|E|F\d|T\d|SEQ|RC|PS8|C\d|L\d|Q\d|EXT|PT|OE|TT)')
fold = lambda w: w[:-1] if w.endswith('s') and not w.endswith('ss') and len(w) > 4 else w

texts = {f: f.read_text(encoding='utf-8') for f in secs}
alltext = '\n'.join(texts.values()) + '\n' + '\n'.join(p.read_text(encoding='utf-8') for p in aux)
reg_terms = ' '.join(r[1] for r in csv.reader(open(T / 'CONCEPT-REGISTER.tsv', encoding='utf-8'), delimiter='\t') if r and r[0].startswith('CON-')).lower()


DEFS = set()
for pat in (r'\*\*([^*\n]{1,60})\*\*\s*[:(—–=,]', r'^\s*[-*]\s*\*\*([^*\n]{1,60})\*\*', r'^\|\s*\**([^|*\n]{1,60})\**\s*\|',
            r'^\s*([A-Za-z][\w -]{0,40})\s*:\s', r'\b([\w-]+)\s+(?:means|denotes|is defined as)\b',
            r'(?<![\w-])([A-Z][A-Za-z]{0,6}-\d+[a-z]?|[A-Z]{2,}\d+[a-z]?)\s*\((?:the |a |an )?[A-Z][a-z]'):
    for m in re.finditer(pat, alltext, re.M):
        span = m.group(1).strip()
        # a definition names a term: a short span (at most four words), not a quotation or a sentence
        if len(span.split()) > 4 or re.search(r'["“”‘’…]', span) or span.endswith(('.', ':')):
            continue
        for w in re.findall(r'[A-Za-z][\w-]*', span):
            DEFS.add(w if re.search(r'\d', w) else fold(w.lower()))
REG = set(fold(w) for w in re.findall(r'[a-z][\w-]*', reg_terms)) | set(re.findall(r'[A-Z][A-Za-z]{0,6}-\d+[a-z]?', reg_terms.upper()))


def defined(tok):
    return tok in DEFS or tok in REG


ids, words = collections.Counter(), collections.Counter()
id_secs, w_secs, first = collections.defaultdict(set), collections.defaultdict(set), {}
for f, t in texts.items():
    for m in ID.finditer(t):
        x = m.group(1)
        if FAM.match(x):
            continue
        ids[x] += 1; id_secs[x].add(secno(f.name)); first.setdefault(x, f'{secno(f.name)} L{t[:m.start()].count(chr(10)) + 1}')
    for m in WD.finditer(t):
        x = fold(m.group(1))
        words[x] += 1; w_secs[x].add(secno(f.name)); first.setdefault(x, f'{secno(f.name)} L{t[:m.start()].count(chr(10)) + 1}')

cand_ids = [x for x in ids if not defined(x)]
cand_words = [x for x in words if not defined(x)]

# Tier D (Rulebook v1.4 §2 step 8): an ordinary word used in a claim heading or a definition and defined nowhere in
# the book. Scope lines: a markdown heading; a bold span at line start of three or more words (a claim or instance
# heading); a bold term of one or two words at line start with the rest of its line (a definition and its gloss).
# Spans led by an evidence or review label (Int, Src, Ded, Status, …) are not heads. Quotes, code, [anchors] and
# (parentheses) are removed first. Hyphenated compounds count as one word ("seal-line").
HEAD = re.compile(r'^\s*(?:[-*]\s*|\d+\.\s*)?\*\*([^*\n]{1,200})\*\*(.*)$')
DWORD = re.compile(r'(?<![\w-])([a-z]{4,}(?:-[a-z]+)*)(?![\w-])')
LABELS = set('int src ded hyp ext status scope classification limit limits recorded deduction corrected note '
             'observation premise attack lineage reason verdict'.split())
DSTOP = set('would could should might shall must also only this that with from into than then them they their there '
            'these those which while where when what will been were have more most such each other some very much '
            'many does done over under upon about after before same both every none'.split())


def head_text(line):
    if re.match(r'^#{1,6}\s', line):
        return line.lstrip('#')
    m = HEAD.match(line)
    if not m:
        return None
    span, rest = m.group(1), m.group(2)
    first_word = re.sub(r'\W', '', span.split()[0]).lower() if span.split() else ''
    if first_word in LABELS:
        return None
    return span if len(span.split()) >= 3 else span + ' ' + rest


d_locs, d_total = collections.defaultdict(list), collections.Counter()
for f, t in texts.items():
    for m in DWORD.finditer(t.lower()):
        d_total[fold(m.group(1))] += 1
    for i, line in enumerate(t.split('\n'), 1):
        s = head_text(line)
        if s is None:
            continue
        s = re.sub(r'"[^"]*"|“[^”]*”|`[^`]*`|\[[^\]]*\]|\([^)]*\)', '', s)
        for m in DWORD.finditer(s):
            w = fold(m.group(1))
            if w not in DSTOP and not defined(w):
                d_locs[w].append(f'{secno(f.name)} L{i}')
d_files, d_marked = collections.Counter(), collections.Counter()

corpus_files, corpus_term = collections.Counter(), collections.Counter()
if use_corpus:
    want_i = set(cand_ids)
    want_w = set(cand_words)
    want_d = set(d_locs)
    for r in csv.reader(open(REPO / 'docs/knowledgeos/knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv', encoding='utf-8'), delimiter='\t'):
        if len(r) < 3:
            continue
        try:
            t = (REPO / r[2]).read_text(encoding='utf-8', errors='ignore')
        except OSError:
            continue
        seen_i = set(m.group(1) for m in ID.finditer(t)) & want_i
        tl = t.lower()
        seen_w = set(fold(m.group(1)) for m in WD.finditer(tl)) & want_w
        for x in seen_i | seen_w:
            corpus_files[x] += 1
        for m in re.finditer(r'[`*]{1,2}([a-z]{4,})[`*]{1,2}', tl):
            if fold(m.group(1)) in want_w:
                corpus_term[fold(m.group(1))] += 1
        for x in set(fold(m.group(1)) for m in DWORD.finditer(tl)) & want_d:
            d_files[x] += 1
        for m in re.finditer(r'(`|\*\*)([a-z]{4,}(?:-[a-z]+)*)(`|\*\*)', tl):
            if fold(m.group(2)) in want_d:
                d_marked[fold(m.group(2))] += 1
everyid = set(ids)
fam = collections.Counter(re.match(r'[A-Za-z]+', x).group(0) for x in everyid)
MATH = re.compile(r'[≤≥∈∉⊆⊂⊇∧∨¬⟺⇔→⇒≔∅Σ∀∃]|\bR≤|\biff\b|:=|^\s*[-*]\s*\*\*[^*]+:\*\*|^\*\*[^*]+\.\*\*')
lines = [l for t in texts.values() for l in t.split('\n')]


def formal(x):
    pat = re.compile(r'(?<![\w-])' + re.escape(x) + r's?(?![\w-])', re.I)
    return any(MATH.search(l) for l in lines if pat.search(l))


# Tier A: undefined and absent from the allowed corpus; identifiers only if their prefix family has one member in the
# book (a code family the book cites from a source has several members); words only if used in a formal line.
rowsA = [('A', x, ids[x], len(id_secs[x])) for x in cand_ids if corpus_files[x] == 0 and fam[re.match(r'[A-Za-z]+', x).group(0)] <= 1] + \
        [('A', x, words[x], len(w_secs[x])) for x in cand_words if corpus_files[x] == 0 and use_corpus and formal(x)]
# Tier B: undefined identifiers that the corpus uses, and the book uses in >= 3 sections (a widely used code with no
# book definition: the first-use rule).
rowsB = [('B', x, ids[x], len(id_secs[x])) for x in cand_ids if corpus_files[x] > 0 and len(id_secs[x]) >= 3]
# Tier C (per section): an undefined word used >= 3 times in the section, used >= 5 times per cited source in the
# section's own cited sources (S-IDs), and marked as a term (backticked or bold) there at least once: a source's
# technical word carried into the book without a definition. A reading list per section; a person judges.
STOP = set('would could should might shall must also only this that with from into than then them they their there these those which while where when what will been were have more most such each other some very much many'.split())
paths = {}
if use_corpus:
    for r in csv.reader(open(REPO / 'docs/knowledgeos/knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv', encoding='utf-8'), delimiter='\t'):
        if len(r) > 2:
            paths[r[1]] = r[2]
rowsC, undefined_w = [], set(cand_words)
for f, t in texts.items():
    cited = sorted(set(re.findall(r'S\d{4}', t)) & set(paths))
    if not cited:
        continue
    src = ' '.join((REPO / paths[x]).read_text(encoding='utf-8', errors='ignore').lower() for x in cited)
    cnt = collections.Counter(fold(m.group(1)) for m in WD.finditer(t))
    for w, n in cnt.items():
        if w in STOP or w not in undefined_w or n < 3:
            continue
        k = len(re.findall(r'\b' + w + r's?\b', src))
        mark = len(re.findall(r'[`*]{1,2}' + w + r's?[`*]{1,2}', src))
        if k >= 5 * len(cited) and mark >= 1:
            rowsC.append(('C', w, n, secno(f.name)))
rowsC.sort(key=lambda r: (sec_key(r[3]), -r[2]))
# Tier D kept: a word the allowed corpus never uses (invented in the book), or one the corpus marks as a term
# (backticked or bold) at least twice (a source's term carried into a head or definition undefined). Without the corpus
# (--no-corpus) every scope-line word undefined by the forms is listed.
rowsD = [x for x in d_locs if not use_corpus or d_files[x] == 0 or d_marked[x] >= 2]


def in_scope_sec(sec):
    # D2: sec is a section number "NN.MM"; the spec names chapters, sections or inclusive ranges
    for item in scope_spec.split(','):
        item = item.strip()
        if '-' in item:
            lo, hi = item.split('-', 1)
            if sec_key(lo.strip()) <= sec_key(sec) <= sec_key(hi.strip()):
                return True
        elif sec == item or (len(item) == 2 and sec.startswith(item + '.')):
            return True
    return False


def show(rows_a_b_c, rows_d, only_scope):
    for tier in rows_a_b_c:
        for t_, x, n, s in (sorted(tier, key=lambda r: (-r[3], -r[2])) if tier is not rowsC else tier):
            if tier is rowsC:
                if only_scope and not in_scope_sec(s):
                    continue
                print(f'C | {x} | in section {s}: {n} uses | corpus files {corpus_files[x]}')
            else:
                if only_scope and not in_scope_sec(first[x].split()[0]):
                    continue
                print(f'{t_} | {x} | book {n} | sections {s} | corpus files {corpus_files[x]} | first {first[x]}')
    for x in sorted(rows_d, key=lambda x: (d_total[x], x)):
        locs = [l for l in d_locs[x] if not only_scope or in_scope_sec(l.split()[0])]
        if not locs:
            continue
        print(f'D | {x} | book {d_total[x]} | heads/defs {len(d_locs[x])} | corpus files {d_files[x]} marked {d_marked[x]} '
              f'| at {"; ".join(locs)}')


if scope_spec:
    print(f'# IN SCOPE ({scope_spec}): judge every candidate below (decision D2)')
    show((rowsA, rowsB, rowsC), rowsD, True)
    nA = sum(1 for _, x, _, _ in rowsA if in_scope_sec(first[x].split()[0]))
    print(f'# in scope: tier A {nA}')
    also = [f'{t_} {x} (first {first[x]})' for tier in (rowsA, rowsB) for t_, x, _, _ in tier
            if not in_scope_sec(first[x].split()[0]) and any(in_scope_sec(z) for z in (id_secs[x] if x in id_secs else w_secs[x]))]
    print('# also used in scope, first used elsewhere (for information): ' + ('; '.join(also) if also else 'none'))
    print('# BACKGROUND: the whole book')
show((rowsA, rowsB, rowsC), rowsD, False)
print(f'# candidates: tier A {len(rowsA)} · tier B {len(rowsB)} · tier C {len(rowsC)} · tier D {len(rowsD)} '
      f'(from {len(ids)} identifiers and {len(words)} word types; {len(cand_ids)} ids and {len(cand_words)} words undefined by the forms)')
