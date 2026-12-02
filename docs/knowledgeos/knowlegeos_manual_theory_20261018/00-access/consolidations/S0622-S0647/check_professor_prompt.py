#!/usr/bin/env python3
"""Check of the draft prompt opening consolidation S0622-S0647 (the Principal's request, 2026-12-02).
Written before the prompt (RED first). Exit 0 = all pass."""
import pathlib, re, sys

HERE = pathlib.Path(__file__).resolve().parent
F = HERE / 'PROFESSOR-PROMPT-OPEN-CONSOLIDATION.md'
T = F.read_text(encoding='utf-8') if F.exists() else ''
# The prompt proper: the fenced block the Principal sends; the rest is the GE's cover note.
m = re.search(r'```text\n(.*?)\n```', T, re.S)
P = m.group(1) if m else ''
fails = []
def check(n, ok):
    print(('PASS ' if ok else 'FAIL ') + n)
    if not ok: fails.append(n)

check('P1 cover: a draft for the Principal, not sent; sending it authorises the package',
      'Not sent' in T and 'authorises the findings package' in T)
check('P2 authority: decision 5 of the addendum 13:01:12Z', '13:01:12Z' in P and 'decision 5' in P)
check('P3 the four established findings with their sites and cause 2',
      all(k in P for k in ['B5', 'B7', 'C1', 'C4', '§8.159 .2 L20', '§8.159 .2 L22', '§8.161 .3 L39'])
      and P.count('established for this case') >= 1)
check('P4 B4 separate: probable, not an established finding',
      'B4' in P and 'probable' in P and 'not an established finding' in P)
held = re.findall(r'\b(B1|B2|B3|B6|B8|B9|B10|B11|B12|B13|B14|B15|B16|C2|C3|C5|D1|D2|E1)\b', P)
check('P5 no held-back case named in the prompt', not held)
x2 = [l for l in P.splitlines() if 'X-2' in l]
check('P6 X-2: every mention says unchanged; no new X-2 instruction', x2 and all('unchanged' in l for l in x2))
check('P7 next source after the consolidation is S0651; the exclusion file named',
      'S0651' in P and 'EXCLUDED-CORPUS.tsv' in P and 'S0648' in P)
check('P8 f73a14278: no history rewrite; the Principal deals with the other session',
      'f73a14278' in P and 'no history rewrite' in P.lower())
check('P9 nothing beyond scope: v1.6 and R-INT-01 only as not authorised',
      all('not authorised' in l.lower() for l in P.splitlines() if 'v1.6' in l or 'R-INT-01' in l))
check('P10 not a planted-gap consolidation: the copy equals the working book, built by the GE',
      'not a planted-gap' in P and 'equals the working book' in P)
check('P11 fork candidate, topic and L268 stay unopened and the Principal\'s',
      'L268' in P and 'not opened' in P)
check('P12 the findings enter under v1.5 §2 step 3 with R3, verified against source and home',
      '§2 step 3' in P and 'R3' in P and 'against the source' in P)
check('P13 the findings go to the settlement, not into reviewer briefs', 'not into the reviewers' in P)
check('P14 stop at the settlement; reading does not resume without the Principal',
      'Stop' in P and 'resume' in P)
check('P15 the synthesis exclusion named (addendum 14:55:11Z), S1296\'s consultation standing',
      'reviews/synthesis/' in P and '14:55:11Z' in P and 'S1296' in P)
PKG = (HERE.parent / 'S0597-S0621' / 'SPOT-CHECK' / 'FINDINGS-PACKAGE-FOR-S0622-S0647.md').read_text(encoding='utf-8')
check('P16 package authorised, all five (addendum 2026-12-02T15:01:59Z): prompt cover and package status say so; still not sent',
      'Authorised by the Principal' in T and '2026-12-02T15:01:59Z' in T and 'Not sent' in T
      and 'Authorised by the Principal' in PKG and '2026-12-02T15:01:59Z' in PKG)
print(f'\n{len(fails)} failing' if fails else '\nall passed')
sys.exit(1 if fails else 0)
