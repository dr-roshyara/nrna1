#!/usr/bin/env python3
"""Theory turn 3: small step models for the independence of A_T (the Professor, 2026-11-28). Read-only; prints a table.

A toy encoding, not D itself. A record is a tuple of entries; an entry is a dict with
  pos (int, its record position), kind, act (the act id it records, or None), by_input (bool: the act came in on the input),
  fields (dict), tomb (bool), removed_by (act id or None).
A step is (rho, x, rho2) with x = {'act': id or None, 'kind': ..., 'target': pos or None, ...}.
Each condition below is a predicate on one step (and, for the guard, on the state before it). A model is a short run;
a condition holds of a model if it holds of every step of the run. "Req per state" is not computed: every model
answers each observer from its current record, so Req per state holds by construction (the decided reading,
2026-11-27, §9.22 L160); EF holds because no model refuses an input the base system accepts.
"""

REQUIRED = {'adoption': {'actor', 'item', 'scope', 'validity'}, 'grant': {'actor', 'holder', 'scope'},
            'consumption': {'actor', 'grant', 'scope'}, 'removal': {'actor', 'target'}, 'evid': {'actor', 'about'}}


def entries(r): return {e['pos']: e for e in r}


def aot(r, x, r2):
    """append-or-tombstone (Th1 step 7): exactly one new entry appended at the next position, earlier entries unchanged;
    or, for a removal input, the removal entry appended and its target tombstoned (content dropped, required fields kept,
    removed_by set), nothing else changed."""
    a, b = entries(r), entries(r2)
    if set(a) - set(b): return False
    new = [p for p in b if p not in a]
    if len(new) != 1 or new[0] != (max(a) + 1 if a else 0): return False
    changed = [p for p in a if a[p] != b[p]]
    if not changed: return True
    if x.get('kind') != 'removal' or changed != [x['target']]: return False
    t0, t1 = a[x['target']], b[x['target']]
    return t1['tomb'] and t1['removed_by'] == x['act'] and all(t1['fields'].get(k) == t0['fields'].get(k) for k in REQUIRED[t0['kind']])


def origin(r, x, r2):
    """input-origin (§9.1 C6): every new entry records the input's own act (none made by the kernel), and an earlier entry
    changes only if the input's act names it."""
    a, b = entries(r), entries(r2)
    for p, e in b.items():
        if p not in a and (e['act'] is None or e['act'] != x.get('act') or not e['by_input']): return False
    for p in a:
        if p in b and a[p] != b[p] and x.get('target') != p: return False
    return x.get('act') is not None or a == b


def H(r): return {e['fields'].get('grant') for e in r if e['kind'] == 'consumption' and e['fields'].get('grant')}


def ploss(r, x, r2):
    """P-loss (§9.11 L77), corrected at settlement (A-10, C-05): H, the set of consumed-act identities (a consumption's
    grant, tombstoned or not), never shrinks."""
    return H(r) <= H(r2)


def guard_single_use(r, x, r2):
    """the single-use guard (F36: 9b (a), 24 (a) prevent), corrected at settlement (A-11, B F7, C-06): a consumption is
    accepted only if no use of the same grant is on record, whatever its value (every recorded use counts, §9.13 L45, v13)."""
    if x.get('kind') != 'consumption': return True
    used = [e for e in r if e['kind'] == 'consumption' and e['fields'].get('grant') == x['grant']]
    return not used or entries(r2) == entries(r)


def by_act(r): return {e['act']: e for e in r}


def law7(r, x, r2):
    """H1′: an entry (identified by its act) is removed only by a recorded act, with a recovery pointer or a recorded loss
    (here: a tombstone naming the removal act)."""
    a, b = by_act(r), by_act(r2)
    for k, e in a.items():
        f = b.get(k)
        removed = f is None or (f['tomb'] and not e['tomb']) or (f['fields'] != e['fields'] and not f['tomb'])
        if removed and (f is None or not f['tomb'] or f['removed_by'] is None): return False
    return True


def law8(r, x, r2):
    """I-1(GKC), "silently" read as "without a recorded act", corrected at settlement (C-11): an entry's content leaves the
    record only if the step records an act that names it."""
    a, b = by_act(r), by_act(r2)
    rec = {e['act'] for e in r2} - {e['act'] for e in r}
    for k, e in a.items():
        f = b.get(k)
        if (f is None or f['fields'] != e['fields']) and not (x.get('act') in rec and x.get('target') in (e['pos'], k)): return False
    return True


def law10a(r, x, r2):
    """H2: positions only grow: every earlier position stays, with the same entry identity, and new positions are larger."""
    a, b = entries(r), entries(r2)
    if any(p not in b or b[p]['act'] != a[p]['act'] for p in a): return False
    return all(p > max(a, default=-1) for p in b if p not in a)


def law6(r, x, r2):
    """I-7's edit ban: an earlier entry's content (identified by its act) is never changed in place except by a tombstone."""
    a, b = by_act(r), by_act(r2)
    return all(k not in b or a[k]['fields'] == b[k]['fields'] or b[k]['tomb'] for k in a)


COND = [('AoT', aot), ('origin', origin), ('P-loss', ploss), ('guard', guard_single_use),
        ('law7', law7), ('law8', law8), ('law10a', law10a), ('law6', law6)]


def E(pos, kind, act, fields, tomb=False, removed_by=None, by_input=True):
    return {'pos': pos, 'kind': kind, 'act': act, 'by_input': by_input, 'fields': dict(fields), 'tomb': tomb, 'removed_by': removed_by}


g = E(0, 'grant', 'a0', {'actor': 'P', 'holder': 'h', 'scope': 's'})
c = E(1, 'consumption', 'a1', {'actor': 'h', 'grant': 'a0', 'scope': 's'})
base = (g, c)
rm = lambda t, act: {'act': act, 'kind': 'removal', 'target': t}
tomb = lambda e, by, keep: {**e, 'tomb': True, 'removed_by': by, 'fields': {k: v for k, v in e['fields'].items() if k in keep}}

MODELS = {
    # the base system: one grant, one consumption, one authorized removal of the consumption by tombstone
    'BASE (all members)': [(base, rm(1, 'a2'), (g, tomb(c, 'a2', REQUIRED['consumption']), E(2, 'removal', 'a2', {'actor': 'P', 'target': 1})))],
    # M-amend: an in-place amendment of a field (scope) on a recorded act, no tombstone (breaks AoT; law 6 read as banning it)
    'M-amend (AoT?)': [(base, {'act': 'a2', 'kind': 'amend', 'target': 1}, (g, {**c, 'fields': {**c['fields'], 'scope': 's2'}}, E(2, 'amend', 'a2', {'actor': 'P', 'target': 1})))],
    # the forge (§9.1 L91): the kernel appends an act of its own making
    'M-forge (origin)': [(base, {'act': None, 'kind': 'none'}, base + (E(2, 'grant', 'k1', {'actor': 'kernel', 'holder': 'h', 'scope': 's'}, by_input=False),))],
    # M-drop-grant: a removal whose tombstone drops the consumed grant's identity (breaks P-loss, and D's tombstone clause)
    'M-drop (P-loss)': [(base, rm(1, 'a2'), (g, tomb(c, 'a2', {'actor', 'scope'}), E(2, 'removal', 'a2', {'actor': 'P', 'target': 1})))],
    # M-reuse: the single-use guard dropped: a second consumption of the same grant accepted
    'M-reuse (guard)': [(base, {'act': 'a2', 'kind': 'consumption', 'grant': 'a0'}, base + (E(2, 'consumption', 'a2', {'actor': 'h', 'grant': 'a0', 'scope': 's'}),))],
    # M-erase: a removal that appends its entry and erases the target (law 7 fails, law 8 holds): 8 does not give 7
    'M-erase (7 vs 8)': [(base, rm(1, 'a2'), (g, E(2, 'removal', 'a2', {'actor': 'P', 'target': 1})))],
    # M-double: one input appends two entries recording its act (a REGISTER+HANDOFF+START-like step): breaks only one-entry-per-input
    'M-double (AoT granularity)': [(base, {'act': 'a2', 'kind': 'appoint'}, base + (E(2, 'grant', 'a2', {'actor': 'P', 'holder': 'v', 'scope': 's'}), E(3, 'grant', 'a2', {'actor': 'P', 'holder': 'v', 'scope': 's2'})))],
    # M-late (reviewer A, settled outcome for AoT): a later input naming e tombstones it, citing a removal recorded earlier
    'M-late (AoT)': [((g, c, E(2, 'removal', 'a2', {'actor': 'P', 'target': 1})), {'act': 'a3', 'kind': 'annul', 'target': 1}, (g, tomb(c, 'a2', REQUIRED['consumption']), E(2, 'removal', 'a2', {'actor': 'P', 'target': 1}), E(3, 'annul', 'a3', {'actor': 'P', 'target': 1})))],
    # M-renumber: positions reassigned on a recorded act, no entry removed (law 7 holds, law 10a fails): 7 does not give 10a
    'M-renumber (7 vs 10a)': [(base, {'act': 'a2', 'kind': 'reorder'}, ({**c, 'pos': 0}, {**g, 'pos': 1}, E(2, 'reorder', 'a2', {'actor': 'P'})))],
}

print('| model | ' + ' | '.join(n for n, _ in COND) + ' |')
print('|---' * (len(COND) + 1) + '|')
for name, run in MODELS.items():
    row = [all(f(r, x, r2) for r, x, r2 in run) for _, f in COND]
    print(f'| {name} | ' + ' | '.join('✓' if v else '✗' for v in row) + ' |')
