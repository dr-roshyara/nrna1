#!/usr/bin/env python3
"""Correction-round checks for RULEBOOK-v1.6-DRAFT.md (decision addendum 2026-12-02T21:06:50Z: D1–D7, the accepted
proposals of RULEBOOK-v1.6-REVIEW-RESPONSE-MATRIX.md). Written before the corrections (RED first). Run from anywhere.
They test that each decision and accepted proposal is present, not that it is good method: the follow-up review
judges that. Exit 0 = all pass."""
import csv, hashlib, pathlib, re, subprocess, sys
M = pathlib.Path(__file__).resolve().parents[1]
REPO = M.parents[3]
DEC = '2026-12-02T21:06:50Z'
D = (M / 'RULEBOOK-v1.6-DRAFT.md').read_text(encoding='utf-8')
V15 = (M / 'RULEBOOK-v1.5.md').read_text(encoding='utf-8')
fails = []
def check(n, ok, why=''):
    print(('PASS ' if ok else 'FAIL ') + n + ('' if ok else f' — {why}'))
    if not ok: fails.append(n)
def sec(head_re, t=D):
    m = re.search(head_re, t, re.M)
    if not m: return ''
    nxt = re.search(r'^#{2,3} ', t[m.end():], re.M)
    return t[m.start(): m.end() + (nxt.start() if nxt else len(t))]
def has(t, *ks): return all(k in t for k in ks)
s2, s3, s4, s6, s10, s12, s12b, s13, s14 = (sec(r) for r in (r'^## 2\. ', r'^## 3\. ', r'^## 4\. ', r'^## 6\. ', r'^## 10\. ',
                                                         r'^## 12\. ', r'^### 12b\. ', r'^## 13\. ', r'^## 14\. '))
hdr = D.split('\n## 0.')[0]

check('K1 corrected draft: still DRAFT, not approved; cites the correction decision', has(hdr, 'DRAFT', 'not in force', DEC, 'not approved'))
check('K2 marks: marked text in force once v1.6 is; nested items covered; [open] covers its brackets only; [proposed] token restored',
      has(hdr, 'in force once', 'nested under it', 'its own brackets', '**[proposed]** marks the two elements'))
# --- RQ-01 / D1 -----------------------------------------------------------------------------------------------
ctl = s6[s6.find('**Settlement edits'):] if '**Settlement edits' in s6 else ''
ctl = ctl.split('\n   - severity')[0]
check('K3 settlement edit excludes verdict regrades (fidelity is not validity)', 'verdict regrade' in ctl and 'not a settlement edit' in ctl)
check('K4 control 1: pointer, why, by whom, origin of wording, lines read, phrase read, qualifier carried or why not, '
      'mandatory editor note, corrected or withdrawn before commit, reviewer wording a proposal, before/after in the change log',
      has(ctl, 'origin of the wording', 'phrase read', 'carried or why not', 'records its own consistency note',
          'corrected or withdrawn before the settlement commits', 'is a proposal', 'change log'))
TYPES = ['window settlement', 'consolidation settlement', 'theory-turn settlement', 'milestone review', 'planted-gap stage 2']
check('K5 control 2 before commit; verifier other than editor and author of adopted wording; faithful in part; R3 lines read; '
      'cited lines on the copy list; assignment per settlement type; §2 step 9 listing is not verification; nothing left [open]',
      has(ctl, 'before the settlement commits', 'other than the editor', 'author of any adopted wording', '*faithful in part*',
          'copy list', 'unaffected') and all(k in ctl for k in TYPES) and 'not the verification' in ctl and '[open' not in ctl,
      [k for k in TYPES if k not in ctl])
check('K6 X-2 note states that the next-window step-2 checks also failed', 'did not stop them' in s13)
check('K7 §10: standing measure of settlement-edit defects in text judged faithful; each finding tagged with the duty or '
      'check that detected it', has(s10, 'judged *faithful*', 'duty or check that detected it'))
check('K8 [P5] exception in §13: decided, rationale, series break, baselines kept, X-4/X-5 not before the second v1.6 span, '
      'at different consolidations, each by its own approval', has(s13, '[P5] exception', DEC, 'break', 'S0597–S0621',
      'S0622–S0647', 'second v1.6 span', 'different consolidations'))
# --- RQ-10 / D3 -----------------------------------------------------------------------------------------------
check('K9 D3: no "human" in the RQ-10 text; judgement independent of the tool; "aid, not a safeguard" kept; tool output never '
      'verifies itself; acceptance by amendment after recall and precision on planted drops',
      'human' not in (s2 + s6).lower() and has(s2, 'independent of the tool', 'aid, not a safeguard', 'never verifies',
                                                'recall and precision', 'amendment'))
# --- RQ-09 / D4 / D5 ------------------------------------------------------------------------------------------
codes = s10[s10.find('**coded measurements**'):] if '**Codes for findings**' in s10 else ''   # the agreement rules and the codes, RQ-09's two bullets
FIELDS = ['**class**', '**reconstruction-miss class**', '**location**', '**consequence**', '**responsibility**', '**aspects**']
check('K10 §10 codes: every coded field with its values and a boundary rule; agreement rules (raw counts, chance-corrected, '
      'blind second coder, census or random sample, one or several codes, single coder unreliable, X-3 restart); severity '
      'pointed to REVIEWER-INSTRUCTIONS, not defined here',
      all(f in codes for f in FIELDS) and codes.count('*Boundary:*') >= 6
      and has(codes, 'raw agreement', 'counts', "Cohen's kappa", 'blind to the first', 'random sample', 'one code',
              'several codes', 'unreliable', 'restarts', 'REVIEWER-INSTRUCTIONS.md') and 'critical:' not in codes,
      [f for f in FIELDS if f not in codes])
x3 = re.search(r'^- \*\*X-3[^\n]*', s13, re.M)
check('K11 X-3: classes stand in §10; its approved run ended; the Principal confirms; no continuation authorised',
      bool(x3) and has(x3.group(0), '§10', 'approved run', 'ended', 'continuation'))
x4 = (re.search(r'^- \*\*X-4[^\n]*', s13, re.M) or [''])[0]
x5 = (re.search(r'^- \*\*X-5[^\n]*', s13, re.M) or [''])[0]
check('K12 X-4: material defined and judged; incremental yield; decision question; approval-line content; blind comparison; '
      'separately commissioned; categories as views of the §10 codes',
      has(x4, '*Material:*', 'no other review of the span raised', '*Decision question:*', 'approval line states',
          'blind to which', 'separately commissioned', 'views of the §10 codes'))
# K13 superseded in part by the decision 2026-12-02T21:33:47Z §6 (X-5: disjoint groups by final verdict, a sample of
# claims without a home, the missed-home group not a yield group). The kept parts are unchanged.
check('K13 X-5: groups as decided 2026-12-02T21:33:47Z (refinement, restatement, no counterpart); separately commissioned; '
      'no B-01; propagation left to §2 step 8 and R3; coded with the §10 codes',
      has(x5, 'refinement', 'restatement', 'no counterpart', 'separately commissioned', '§2 step 8', 'R3', '§10 codes')
      and 'B-01' not in x5)
# --- urgent route, RQ-02, agenda, development, RQ-06, RQ-07 ---------------------------------------------------
urg = (re.search(r'^- \*\*Urgent questions\*\*[^\n]*', s3, re.M) or [''])[0]
check('K14 urgent route: a chain only on a critical finding confirmed by review or the Principal\'s ruling through stop (b), '
      'after stop-and-report; §12b carries the extended trigger', has(urg, 'confirmed by a review', 'stop (b)', 'report')
      and re.search(r'\(v1\.6: RQ-05\)[^\n]*stop \(b\)', s12b) is not None)
check('K15 RQ-02: every MISSING or DISTORTED row disposed of; "no theory content" itself a recorded exclusion',
      has(s12, 'every coverage row that any reader marks MISSING or DISTORTED', 'no theory content')
      and 'where the item carries theory content' not in s12)
check('K16 agenda: cites TODO entries by ID; the Professor identifies theory-originated questions; priorities in the decision '
      'record; §12b readiness triggers stand', has(s12, 'by their IDs', 'the Professor identifies', 'decision record')
      and 'readiness triggers' in (s12 + s12b))
check('K17 development examination proportionate; never in the reconstruction', has(s2, 'proportionate', 'never in the reconstruction'))
check('K18 RQ-06 linked evidence: feasibility only; dependence on the book stated; no independent line',
      has(s4, 'feasibility only', 'dependence on the book', 'no independent line'))
role = s14[s14.find("**The Professor's research role**"):]
check('K19 RQ-07 operational: specialist result goes to the brief as the Professor\'s claim with its method record; not called '
      'verified or proved; GE verification named; inputs never constitute either control; stands without the ten-item list',
      has(role, "as the Professor's claim", 'method record', '"verified"', 'G1–G8', 'never constitute', 'ten responsibilities')
      and 'never reviews its own work' not in role)
check('K20 "expert-led understanding" defined by pointer', re.search(r'expert-led understanding \(what §2 steps 1a and 2 require', s12b) is not None)
check('K21 deferred line: paired blind readers continue unchanged', 'paired blind readers continue unchanged' in s13
      and 'review design of §12 continues unchanged' not in s13)
check('K22 stale lines corrected: experiments start by inclusion in "this rulebook"; the handover row; the review-record rows; '
      'the Structure line', 'inclusion in v1.5' not in D and 'inclusion in this rulebook' in s13
      and 'HANDOVER-S0597.md` | procedural | the current handover' not in D and 'this candidate was corrected against' not in D
      and re.search(r'^\| Structure \|.*v1\.6', D, re.M) is not None)
check('K23 RQ-13: the integration states in one line whether the developments reported were confirmed, contested or unreviewed',
      has(s10, 'confirmed, contested or unreviewed'))
# --- matrix ---------------------------------------------------------------------------------------------------
rows = list(csv.DictReader(open(M / 'RULEBOOK-v1.6-TRACEABILITY.tsv', encoding='utf-8'), delimiter='\t'))
by = {r['id']: r for r in rows}
v15rows = list(csv.DictReader(open(M / 'RULEBOOK-v1.5-TRACEABILITY.tsv', encoding='utf-8'), delimiter='\t'))
check('K24 matrix: overlaps column filled for every new rule; N-30 modified; kind "extended" for verbatim rows with adjacent '
      'text; N-18 raised to a rule; evidence qualifiers carried (X-2 interim; RQ-09 premise [I]; D-14 as counted)',
      rows and 'overlaps' in rows[0] and all(r['overlaps'] for r in rows if r['kind'] in ('binding', 'experiment'))
      and by.get('N-30', {}).get('kind') == 'modified' and any(r['kind'] == 'extended' for r in rows)
      and 'raised to a rule' in by.get('N-18', {}).get('change', '') and 'interim' in by.get('N6-01', {}).get('evidence', '')
      and '[I]' in by.get('N6-13', {}).get('evidence', '') and 'counted under' in by.get('D-14', {}).get('evidence', ''))
missing_anchor = [r['id'] for r in v15rows if r['anchor'] and by.get(r['id'], {}).get('kind') != 'modified'
                  and any(part.strip() not in D for part in r['anchor'].split(' || '))]   # multi-part anchors are joined by ' || '
check('K25 every v1.5 anchor present unless its row is declared modified', not missing_anchor, missing_anchor)
from collections import Counter
c15, cD = Counter(V15.splitlines()), Counter(D.splitlines())
kept = [l for l in V15.splitlines() if l.strip() and c15[l] == 1 and cD[l] == 1]   # unique lines only: repeated ones (table rules) carry no order
dl = D.splitlines(); pos = {}
for i, l in enumerate(dl): pos.setdefault(l, i)
order = [pos[l] for l in kept]
check('K26 kept v1.5 lines appear in their original order', order == sorted(order))
PROBES = ['inventory of relations', 'broken cross-part', 'performer axis', 'reader effect', 'model effect', 'workload cap']
hits = [(p, l[:50]) for l in dl for p in PROBES if p in l and 'Deferred requirements' not in l]
check('K27 deferred requirements not introduced by content (probes outside the deferred line)', not hits, hits)
# --- records -------------------------------------------------------------------------------------------------
cm = M / 'RULEBOOK-v1.6-CORRECTION-REPORT.md'
c = cm.read_text(encoding='utf-8') if cm.exists() else ''
ids = [f'{p}-{i}' for p in 'LT' for i in range(1, 29)]
st = {m.group(1): m.group(2) for m in re.finditer(r'^\| ([LT]-\d+) \|[^|]*\| (closed in part|closed|not implemented) \|', c, re.M)}
check('K28 correction report: closure status for all 56 findings; a reason for every one not fully closed',
      sorted(st) == sorted(ids) and all(re.search(rf'^\| {i} \|[^\n]*\| (closed in part|not implemented) \| [^|]{{10,}}', c, re.M)
                                        for i in ids if st.get(i) != 'closed'), sorted(set(ids) - set(st))[:8])
am = M / 'RULEBOOK-v1.6-REVIEWER-INSTRUCTIONS-PROPOSED-AMENDMENTS.md'
a = am.read_text(encoding='utf-8') if am.exists() else ''
check('K29 severity boundary rule as proposed amendment text for synchronisation; REVIEWER-INSTRUCTIONS.md not edited',
      has(a, 'proposed', 'synchronisation', 'severity') and
      # pinned at synchronisation (decision 2026-12-03T11:33:15Z): not edited up to 202d2323e, the last commit before it
      subprocess.run(['git', 'diff', '--quiet', '94daf9c60', '202d2323e', '--', 'REVIEWER-INSTRUCTIONS.md'], cwd=M).returncode == 0)
ag = (REPO / '.claude/agents/kos-lane-reviewer.md').read_text(encoding='utf-8')
check('K30 D7: the lane reviewer may open 00-access files explicitly named in an authorised commission, nothing else there',
      'explicitly named' in ag and DEC in ag and 'Never** open `00-access/`' not in ag)
ok = all(hashlib.sha256((M / f'RULEBOOK-v1.6-REVIEW-{n}.md').read_bytes()).hexdigest() in (M / f'SHA256-RULEBOOK-v1.6-REVIEW-{n}.txt').read_text()
         for n in ('LANE', 'THEORY'))
check('K31 v1.5 unchanged; the two original review reports unchanged', ok and
      subprocess.run(['git', 'diff', '--quiet', 'HEAD', '--', 'RULEBOOK-v1.5.md'], cwd=M).returncode == 0)
reg = (M / 'RULEBOOK-v1.6-REQUIREMENTS-AND-EVIDENCE.md').read_text(encoding='utf-8')
check('K32 register: §3 item 5 records the review and D1–D7, with a revision row', DEC in reg.split('## 3.')[1].split('## 4.')[0]
      and DEC in reg.split('## Revisions')[-1])
oi = (M / 'RULEBOOK-v1.6-DRAFT-OPEN-ISSUES.md').read_text(encoding='utf-8')
check('K33 open issues updated: correction round, window-verifier workload, X-3 status, model-family limitation',
      has(oi, DEC, 'verifier', 'X-3', 'model family'))
print(f'\n{len(fails)} failing' if fails else '\nall checks pass'); sys.exit(1 if fails else 0)
