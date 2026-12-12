"""By-name comparison of two JUnit logs: python3 -I compare.py <baseline.xml> <after.xml>"""
import sys, collections
import xml.etree.ElementTree as ET


def statuses(path):
    out = {}
    for case in ET.parse(path).getroot().iter('testcase'):
        name = f"{case.get('class') or case.get('classname')}::{case.get('name')}"
        status = 'pass'
        for child in case:
            if child.tag in ('error', 'failure', 'skipped'):
                status = {'error': 'error', 'failure': 'failure', 'skipped': 'skipped'}[child.tag]
        out[name] = (status, ''.join(e.text or '' for e in case if e.tag in ('error', 'failure')))
    return out


base, after = statuses(sys.argv[1]), statuses(sys.argv[2])
print(f'baseline: {len(base)} tests {dict(collections.Counter(s for s, _ in base.values()))}')
print(f'after:    {len(after)} tests {dict(collections.Counter(s for s, _ in after.values()))}')
missing = sorted(set(base) - set(after))
new = sorted(set(after) - set(base))
changed = sorted(n for n in set(base) & set(after) if base[n][0] != after[n][0])
new_nonpass = [n for n in new if after[n][0] != 'pass']
print(f'missing after: {len(missing)}')
print(f'new tests: {len(new)} (non-pass among them: {len(new_nonpass)})')
print(f'status changes: {len(changed)}')
errs_b = sorted(n for n in base if base[n][0] == 'error')
errs_a = sorted(n for n in after if after[n][0] == 'error')
print(f'errors identical by name: {errs_b == errs_a}; fe_sendauth in every error: {all("fe_sendauth" in after[n][1] for n in errs_a)}')
print('\n== missing'); print('\n'.join(missing))
print('\n== status changes'); print('\n'.join(f'{n}: {base[n][0]} -> {after[n][0]}' for n in changed))
print('\n== new non-pass'); print('\n'.join(new_nonpass))
print('\n== new tests by class')
for cls, n in collections.Counter(x.split('::')[0] for x in new).items():
    print(f'{n}\t{cls}')
