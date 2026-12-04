#!/usr/bin/env python3
"""Target check of Rulebook v1.7's synchronisation (the Principal's go 2026-12-04T16:50:09Z, record 61a3e5951; the approval
2026-12-04T12:26:51Z item 4; the draft's Synchronisation section; the one-verifier decision 14:48:21Z), written before any target
is changed. Each target must FAIL now and PASS when applied. Evidence of strings and of tool tests, never of fidelity.
Batch 1, shared documents:
 S1 REVIEWER-INSTRUCTIONS.md, Severity: A6 "Between high and normal" as drafted (amendments file §A6), with the added line as amended
    11:43:59Z, verbatim; in force from v1.7's activation; its test on the five S0651 disagreements an activation condition
 S2 REVIEWER-INSTRUCTIONS.md, Settlement verification: one verifier, on Sonnet, no second verifier, what it does not accept goes to
    the Principal (14:48:21Z); the second-verifier sentences gone
 S3 REVIEWER-INSTRUCTIONS.md: C-02, the verifier's exact wording passes the line check (line_ref_check.py) and the quote check
 S4 REVIEWER-INSTRUCTIONS.md: the role extract exists (EXTRACT-<role>.md, rulebook_extract.py), not in a live window before X-6
 S5 RULEBOOK-v1.7.md §6.5 control 2: "A corrected edit is checked once more by a second verifier" gone; one verifier, on Sonnet,
    14:48:21Z; to the Principal
 S6 O4: no "proposed A7" left (6 phrases) and "(A7, applied at v1.6's synchronisation)" six times; "within v1.6 spans" gone (2)
 S7 the stop list pointed to in the §13 row 10:33:02Z (00-access/, sealed, hold-out, git history)
 S8 CONSOLIDATION-BRIEF-TEMPLATE.md: applies under v1.7; SETTLEMENT §1 and §3 point to claims by ID (C-01, V17-08); one verifier
    per stage-2 Part, on Sonnet
Batch 2, tools and records (each test-first):
 S9  window_briefs.py: the window form under Rulebook v1.7, with the line check (line_ref_check.py) and the copies check
 S10 close_source.py: the window limits while X-7 runs (8 sources, about 6,000 lines; a series up to 10) and §3's standing limits
     otherwise; its test passes
 S11 window_checks.py runs line_ref_check.py; its test passes
 S12 rulebook_extract.py and window_status.py exist, each with a passing test; NARROWED by the decision 2026-12-04T17:10:54Z:
     both carried (recorded there) and not used by the brief template or the window briefs
 S13 the start-gate check checks/check_v17_start_gate.py exists
 S14 RULEBOOK-v1.7-TRACEABILITY.tsv: a row for every V17 change ID of the draft
Usage: python3 -I 03-methodology/checks/check_v17_sync_targets.py [--scratch DIR]"""
import pathlib, re, subprocess, sys
M = pathlib.Path(__file__).resolve().parent.parent; L = M.parent; TL = L / 'tmp/tools'
SCR = sys.argv[sys.argv.index('--scratch') + 1] if '--scratch' in sys.argv else '/tmp'
def t(p): p = pathlib.Path(p); return p.read_text(encoding='utf-8') if p.exists() else ''
def sec(text, head): return (re.search(rf'^## {head}.*?(?=^## |\Z)', text, re.M | re.S) or [''])[0]
def test(name):
    p = TL / f'test_{name}.py'
    return p.exists() and subprocess.run(['python3', '-I', str(p), SCR], capture_output=True, text=True).returncode == 0
RI, V, DR = t(M / 'REVIEWER-INSTRUCTIONS.md'), t(M / 'RULEBOOK-v1.7.md'), t(M / 'RULEBOOK-v1.7-DRAFT.md')
BT, WB = t(M / 'CONSOLIDATION-BRIEF-TEMPLATE.md'), t(TL / 'window_briefs.py')
R = []
def ck(c, ok, lab): R.append((c, bool(ok), lab))
ADDED = ("Among findings not critical, and subject to Rulebook §6.5's F4 rule, a finding in the reconstruction (.2), in the tail (§10: "
         ".4–.6) or in a record (§10 location records) is normal unless it is a material omission or a wrong concept status, or settling it "
         "changes a claim's verdict, scope, status or home.")
A6 = ["**Between high and normal.**", "A qualifier or label dropped from a claim whose scope it restricts leaves an unsupported generalisation, so it is high.",
      "settling it changes no claim's verdict, scope, status or home anywhere the text is used", "There is no default to either grade.",
      "a second coder codes it blind"]
ck('S1', all(x in RI for x in A6 + [ADDED]) and "v1.7's activation" in RI and 'five S0651 disagreements' in RI, 'RI: A6 with the amended line')
sv = sec(RI, 'Settlement verification')
ck('S2', all(k in sv for k in ('one verifier', 'Sonnet', 'no second verifier', 'Principal', '14:48:21Z')) and 'If you are the second verifier' not in sv
   and 'there is no third' not in sv, 'RI: one verifier, on Sonnet')
ck('S3', 'line_ref_check.py' in sv and 'exact wording' in sv and 'quote check' in sv, 'RI: C-02 exact wording passes the line and quote checks')
ck('S4', 'EXTRACT-<role>.md' in RI and 'rulebook_extract.py' in RI and 'X-6' in RI, 'RI: the role extract')
c2 = next((x for x in V.split('\n') if '**Independent fidelity verification**' in x), '')
ck('S5', c2 and 'A corrected edit is checked once more by a second verifier' not in c2 and all(k in c2 for k in ('one verifier', 'Sonnet', '14:48:21Z', 'Principal')),
   'v1.7 §6.5 control 2: one verifier')
ck('S6', 'proposed A7' not in V and V.count("(A7, applied at v1.6's synchronisation)") == 6 and 'within v1.6 spans' not in V, 'O4 reworded')
row = next((x for x in V.split('\n') if x.startswith('| 2026-12-04T10:33:02Z')), '')
ck('S7', all(k in row for k in ('stop list', '00-access/', 'sealed', 'hold-out', 'git history')), 'stop-list pointer')
ck('S8', 'Rulebook v1.7' in BT[:600] and 'point' in BT and 'by ID' in BT and 'V17-08' in BT and 'Sonnet' in BT, 'brief template under v1.7')
ck('S9', 'Rulebook v1.7' in WB and 'line_ref_check' in WB and 'claim_copies_check' in WB, 'window_briefs under v1.7')
cs = t(TL / 'close_source.py')
ck('S10', 'X-7' in cs and '6000' in cs.replace(',', '') and test('close_source_x7'), 'close_source X-7 limits, tested')
ck('S11', 'line_ref_check' in t(TL / 'window_checks.py') and test('window_checks'), 'window_checks runs line_ref_check, tested')
# S12 narrowed by the Principal's decision 2026-12-04T17:10:54Z (record 3b1628e5b): both tools carried, not targets for activation.
add = (re.search(r'^## Addendum 2026-12-04T17:10:54Z.*?(?=^## |\Z)', t(M / 'PRINCIPAL-DECISION-RECORD-RULES-20261018.md'), re.M | re.S) or [''])[0]
used = any(f'EXTRACT-' in x for x in (BT, WB)) or 'window_status.py' in WB
ck('S12', all(k in add for k in ('rulebook_extract.py', 'window_status.py', 'carried')) and not used, 'extract and status tools carried (17:10:54Z), not used')
ck('S13', (M / 'checks/check_v17_start_gate.py').exists(), 'start-gate check')
ids = sorted(set(re.findall(r'V17-\d+', DR))); tr = t(M / 'RULEBOOK-v1.7-TRACEABILITY.tsv')
ck('S14', ids and all(re.search(rf'^{i}\t', tr, re.M) for i in ids), f'traceability rows for {len(ids)} change IDs')
for c, ok, lab in R: print(('PASS ' if ok else 'FAIL ') + c + ' ' + lab)
f = [c for c, ok, _ in R if not ok]; print(f'\n{len(R) - len(f)} pass, {len(f)} fail'); sys.exit(1 if f else 0)
