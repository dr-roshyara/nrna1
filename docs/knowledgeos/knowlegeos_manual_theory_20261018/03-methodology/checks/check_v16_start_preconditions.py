#!/usr/bin/env python3
"""Start gate for the first span under Rulebook v1.6 (the Governance Engineer, 2026-12-03; decision 2026-12-03T08:04:21Z,
item 3; register §3 items 6-8). Written before approval and synchronisation (TDD): it must BLOCK until the Principal's
approval act, the synchronisation, the Principal's review of the S0651 coding test and the activation decision are
recorded, and PASS only then. It never starts anything; it reports the blocking conditions. It reads no book or corpus text.
Run from the lane root: python3 -I 03-methodology/checks/check_v16_start_preconditions.py"""
import pathlib, re, sys

LANE = pathlib.Path(__file__).resolve().parents[2]
M = LANE / '03-methodology'
REC = (M / 'PRINCIPAL-DECISION-RECORD-RULES-20261018.md').read_text(encoding='utf-8')
fails = []
def gate(name, ok, why=''):
    print(('PASS ' if ok else 'BLOCK ') + name + ('' if ok else f' — {why}'))
    if not ok: fails.append(name)
def txt(p):
    return p.read_text(encoding='utf-8') if p.exists() else ''

# G1 approval act (register §3 item 6)
gate('G1 approval act recorded', re.search(r'^## Addendum \S+Z: Rulebook v1\.6 approved', REC, re.M),
     'no addendum "Rulebook v1.6 approved"')
# G2 the approved text published
v16 = txt(M / 'RULEBOOK-v1.6.md')
gate('G2 RULEBOOK-v1.6.md present and marked approved', re.search(r'\| Status \| \*\*APPROVED\*\*', v16), 'no approved text')
# G3 synchronisation confirmed (register §3 item 7)
gate('G3 synchronisation confirmed', re.search(r'^## Addendum \S+Z: Rulebook v1\.6 synchronisation confirmed', REC, re.M),
     'no addendum "Rulebook v1.6 synchronisation confirmed"')
# G4 REVIEWER-INSTRUCTIONS synchronised (proposal RULEBOOK-v1.6-SYNC-REVIEWER-INSTRUCTIONS.md)
ri = txt(M / 'REVIEWER-INSTRUCTIONS.md')
gate('G4 REVIEWER-INSTRUCTIONS carries the v1.6 duties',
     all(k in ri for k in ('Settlement verification', 'found under', 'Coding findings', 'perspective claim'))
     and 'If experiment X-2 runs' not in ri, 'A7 duties S1-S11 not applied, or the X-2 task still there')
# G5 the brief template
tp = txt(M / 'CONSOLIDATION-BRIEF-TEMPLATE.md')
gate('G5 CONSOLIDATION-BRIEF-TEMPLATE cites v1.6 and holds the settlement-verifier commission',
     'RULEBOOK-v1.6.md' in tp and 'Settlement-verifier commission' in tp, 'template not synchronised')
# G6 the window-brief generator, and its tests pass
# The generator's test reads settled review windows, so this gate does not run it (it reads no book text); the
# synchronisation confirmation (G3) records its run. Here: both the generator and its test are on v1.6.
wb = txt(LANE / 'tmp' / 'tools' / 'window_briefs.py')
tw = txt(LANE / 'tmp' / 'tools' / 'test_window_briefs.py')
gate('G6 window_briefs and its test cite v1.6 only',
     all('RULEBOOK-v1.6.md' in x and 'RULEBOOK-v1.5.md' not in x for x in (wb, tw)), 'generator or its test not synchronised')
# G7 the Principal's review of the S0651 coding test results (decision 2026-12-02T23:07:18Z)
gate('G7 the Principal has reviewed the S0651 coding test results',
     re.search(r'^## Addendum \S+Z: .*S0651 coding test.*(reviewed|decided)', REC, re.M), 'no such addendum')
# G8 activation (register §3 item 8): a separate decision, at a span boundary after a settled consolidation
gate('G8 activation decision recorded (first span under v1.6)',
     re.search(r'^## Addendum \S+Z: .*Rulebook v1\.6 activation', REC, re.M), 'no activation addendum')
print('\nall preconditions met' if not fails else f'\n{len(fails)} blocking: {", ".join(fails)}')
sys.exit(1 if fails else 0)
