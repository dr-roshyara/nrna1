#!/usr/bin/env python3
"""The Governance Engineer's check of the M7 verifier commission (consolidation S0755-S0786; v1.7 fitness review), written before the
commission, under the Principal's decisions 2026-12-08T20:00:25Z (an independent verifier classifies the [I] columns from the records
only) and 20:25:35Z (seven conditions; the commission and this check shown before anything is sent). Read-only. A pass is evidence of the
commission's form and coverage, never of the verifier's independence in fact or of its results.
Commission: 03-methodology/M7-VERIFIER-COMMISSION-S0755-S0786.md, two units (A: decisions, rounds, process adequacy; B: controls,
findings), each for one fresh session, each with its own scope; the sheet is the source of what must be covered and of what must not leak.
C1 coverage: Unit A lists every decision time of the sheet's M7.3 and every round R1-R12 of M7.4 with each addendum time its Record cites;
   Unit B lists every control of M7.5 with its origin, and every finding of M7.6 with its record path (21 rows, a repeated ID told apart
   by its path)
C2 no GE interpretation: no GE [I] text of the sheet (Basis (GE), GE reading [I], Repeats, and the "[I]" reading of the Assignment
   basis, cells of 15 characters or more) occurs in the commission; no commission table row pairs a row's key with its GE value
   (decision time with its GE kind; "| Rn |" with its GE cause; a finding's path with its GE class; a control with its GE basis); the
   commission does not name the sheet or its check
C3 never-list: bars the sheet, its checks, .claude/, git, cd, loops, shell variables, globs, scratch scripts, regex searches, book chapter
   files, the corpus, and any file not listed
C4 duties: not established; read the whole assigned scope, not summaries, diffs, labels or selected excerpts, or report the limitation;
   readings kept beside another reading and not merged; [V], [I], [U]; explicit, interpretation, unassigned; named dependency; process
   adequacy covering R1, R2, R3, R4, R6 and R7; context
C5 scope: every lane path named exists; every line range "Ln-Lm" lies inside its file; each unit's listed bytes printed and at most
   320000 (one session's whole reading, by the third cause of M7.4)
C6 report form: the two report headings, a table per task, a reading statement ending "read everything listed" only if true, deviations,
   files opened
Usage: python3 -I 03-methodology/checks/check_m7_verifier_commission_s0755_s0786.py"""
import pathlib, re, sys
L = pathlib.Path(__file__).resolve().parents[2]; M = L / '03-methodology'
SHEET = M / 'MEASUREMENT-SHEET-X7-S0755-S0786-20261208.md'; COM = M / 'M7-VERIFIER-COMMISSION-S0755-S0786.md'
DREC = M / 'PRINCIPAL-DECISION-RECORD-RULES-20261018.md'
c = COM.read_text(encoding='utf-8') if COM.exists() else ''
sheet = SHEET.read_text(encoding='utf-8')
R = []
def ck(n, bad, lab): R.append((n, not bad, lab + ('' if not bad else f' ({str(bad)[:400]})')))
def table(head):
    lines = sheet.splitlines(); i = next(k for k, l in enumerate(lines) if l.startswith('| ' + head + ' |'))
    hdr = [x.strip() for x in lines[i].strip().strip('|').split('|')]; out = []
    for l in lines[i + 2:]:
        if not l.startswith('|'): break
        out.append(dict(zip(hdr, [x.strip() for x in l.strip().strip('|').split('|')])))
    return out
unit = lambda u: (re.search(rf'^## Unit {u}\b.*?(?=^## Unit |\Z)', c, re.M | re.S) or [''])[0]
ua, ub = unit('A'), unit('B')
dec, rnd, con, fnd = table('Decision'), table('Round'), table('Control'), table('Finding')
TIME = r'\d{4}-\d\d-\d\dT\d\d:\d\d:\d\dZ'
b1 = [f'A lacks {r["Decision"]}' for r in dec if r['Decision'] not in ua]
for r in rnd:
    row = next((l for l in ua.splitlines() if l.startswith(f'| {r["Round"]} |')), '')
    if not row: b1.append(f'A lacks {r["Round"]}'); continue
    b1 += [f'{r["Round"]} lacks {t}' for t in re.findall(TIME, r['Record']) if t not in row]
for r in con:
    row = next((l for l in ub.splitlines() if l.startswith(f'| {r["Control"]} |')), '')
    if not row or r['Origin'] not in row: b1.append(f'B lacks {r["Control"]} / {r["Origin"]}')
for r in fnd:
    p = r['Defined in'].strip('`')
    if not any(l.startswith(f'| {r["Finding"]} |') and p in l for l in ub.splitlines()): b1.append(f'B lacks {r["Finding"]} {p}')
ck('C1', b1 if c else ['no commission'], 'coverage of the sheet\'s rows')
ge = []
for r in dec: ge.append(r.get('Basis (GE)', ''))
for r in rnd: ge.append(r.get('Basis (GE)', ''))
for r in con: ge += [r.get('GE reading [I]', ''), r.get('Repeats', ''), r.get('Assignment basis (GE [I])', '')]
leak = sorted({g for g in ge if len(g) >= 15 and g in c})
for r in dec:
    leak += [f'{r["Decision"]}={r["Kind (GE [I])"]}' for l in c.splitlines() if l.startswith('|') and r['Decision'] in l and f'| {r["Kind (GE [I])"]} |' in l]
for r in rnd:
    leak += [f'{r["Round"]}={r["Cause (GE [I])"]}' for l in c.splitlines() if l.startswith(f'| {r["Round"]} |') and r['Cause (GE [I])'] in l]
for r in fnd:
    p = r['Defined in'].strip('`')
    leak += [f'{r["Finding"]}={r["Class"]}' for l in c.splitlines() if l.startswith(f'| {r["Finding"]} |') and p in l and f'| {r["Class"]} |' in l]
for r in con:
    gb = r.get('Assignment basis (GE [I])', '').split(':')[0]
    leak += [f'{r["Control"]}={gb}' for l in c.splitlines() if l.startswith(f'| {r["Control"]} |') and gb and gb != '—' and f'| {gb}' in l]
leak += [x for x in ('MEASUREMENT-SHEET', 'check_measurement_sheet') if x in c.split('## Never', 1)[0]]
ck('C2', leak if c else ['no commission'], 'no GE interpretation reaches the verifier')
nev = c.split('## Never', 1)[1].split('\n## ', 1)[0] if '## Never' in c else ''
ck('C3', [x for x in ('MEASUREMENT-SHEET', 'check_', '.claude/', '`git`', '`cd`', 'loop', 'shell variable', 'glob', 'scratch', 'regex',
                      'chapter_', 'corpus', 'not listed') if x not in nev], 'never-list')
ck('C4', [x for x in ('not established', 'whole', 'summaries', 'diffs', 'labels', 'selected excerpts', 'report the limitation', 'beside',
                      'not merged', '[V]', '[I]', '[U]', 'explicit', 'interpretation', 'unassigned', 'named dependency', 'process adequacy',
                      '| R1 |', '| R2 |', '| R3 |', '| R4 |', '| R6 |', '| R7 |', 'context') if x not in c], 'duties')
drec = DREC.read_text(encoding='utf-8')
adds = dict(re.findall(r'^## Addendum (' + TIME + r')(.*?)(?=^## |\Z)', drec, re.M | re.S))
b5, size = [], {}
for u, txt in (('A', ua), ('B', ub)):
    sc = txt.split('### Scope', 1)[1].split('\n### ', 1)[0] if '### Scope' in txt else ''
    n = 0
    for p, rng in re.findall(r'`((?:03-methodology|06-theory|00-access)/[^`\s]+)`((?: L\d+–L\d+(?:,)?)*)', sc):
        f = L / p
        if not f.is_file(): b5.append(f'{u}: missing {p}'); continue
        lines = f.read_text(encoding='utf-8').splitlines(keepends=True)
        rs = re.findall(r'L(\d+)–L(\d+)', rng)
        if p.endswith('PRINCIPAL-DECISION-RECORD-RULES-20261018.md') and not rs: continue
        if not rs: n += sum(len(x.encode()) for x in lines); continue
        for a, b in rs:
            if not 1 <= int(a) <= int(b) <= len(lines): b5.append(f'{u}: {p} L{a}–L{b}'); continue
            n += sum(len(x.encode()) for x in lines[int(a) - 1:int(b)])
    for t in set(re.findall(TIME, sc)):
        if t in adds: n += len(adds[t].encode())
        else: b5.append(f'{u}: no addendum {t}')
    size[u] = n
    if not sc: b5.append(f'{u}: no scope'); continue
    if n > 320000: b5.append(f'{u}: {n} bytes over 320000')
print(f'scope bytes: {size}')
ck('C5', b5, 'scope exists, ranges inside files, size per unit')
ck('C6', [x for x in ('S0755–S0786 M7 VERIFIER REPORT, UNIT A', 'S0755–S0786 M7 VERIFIER REPORT, UNIT B', 'Reading statement',
                      'read everything listed', 'Your own deviations', 'Files opened') if x not in c], 'report form')
for n, ok, lab in R: print(('PASS ' if ok else 'FAIL ') + n + ' ' + lab)
f = [n for n, ok, _ in R if not ok]; print('\nall pass' if not f else f'\n{len(f)} failing: {", ".join(f)}'); sys.exit(1 if f else 0)
