"""Consolidation gate (Rulebook v1.4 §12): once LIMIT sources have been read in index order (full/skim)
since the last settled consolidation or milestone review, the next full/skim source is refused until
that consolidation is settled.

A consolidation or milestone review counts as settled when its review folder carries a SETTLEMENT.md
(a stage-1 file, SETTLEMENT-STAGE1.md, does not count). The folder name gives the last source it covers:
  CONSOLIDATION-Snnnn-Smmmm   covers up to Smmmm
  WHOLE-BOOK-Smmmm            covers up to Smmmm
Folders without a source range (e.g. CONSOLIDATION-20261019) are ignored.

From S0755 (the Principal, 2026-12-05T18:22:52Z and 18:23:43Z, a recorded exception to Rulebook v1.7 §5): the limit of the span
after a settled consolidation is the figure the Professor records for it in <review>/CONSOLIDATION-INTERVAL.tsv (columns: after,
limit, chosen_utc, reason; "after" is the last source the settled consolidation covers), between 30 and 50. No figure, or one
outside 30-50, gives 30. Spans before S0755 keep 25."""
import csv, re, pathlib

LIMIT = 25
LOW, HIGH = 30, 50
FROM = 'S0754'                      # the range applies to spans after a consolidation covering S0754 or later
INTERVAL_FILE = 'CONSOLIDATION-INTERVAL.tsv'
FOLDER = re.compile(r'(?:CONSOLIDATION-S\d{4}-|WHOLE-BOOK-)(S\d{4})$')


def span_limit(review_dir, sid, order):
    """(limit, note) for the span after the settled consolidation ending at sid."""
    if sid is None or sid not in order or FROM not in order or order[sid] < order[FROM]:
        return LIMIT, 'Rulebook v1.7 §5'
    f = pathlib.Path(review_dir) / INTERVAL_FILE
    chosen = None
    if f.is_file():
        for r in csv.DictReader(open(f, encoding='utf-8'), delimiter='\t'):
            if (r.get('after') or '').strip() == sid:
                chosen = (r.get('limit') or '').strip()
    if chosen is None:
        return LOW, f'no figure recorded for the span after {sid} in {INTERVAL_FILE}: {LOW}'
    if not chosen.isdigit() or not LOW <= int(chosen) <= HIGH:
        return LOW, f'recorded figure {chosen!r} outside {LOW}–{HIGH}: {LOW}'
    return int(chosen), f'the Professor\'s figure for the span after {sid} ({INTERVAL_FILE})'


def last_settled(review_dir, order):
    """(source id, index position) of the furthest source covered by a settled consolidation or
    milestone review, or (None, -1)."""
    best = (None, -1)
    for d in pathlib.Path(review_dir).iterdir():
        m = FOLDER.fullmatch(d.name)
        if m and d.is_dir() and (d / 'SETTLEMENT.md').is_file() and m.group(1) in order:
            if order[m.group(1)] > best[1]:
                best = (m.group(1), order[m.group(1)])
    return best


def read_since(rows, last_restart, boundary, order):
    """Distinct sources read full/skim after the last RESTART whose index position lies after the boundary."""
    return sorted({r[1] for r in rows[last_restart + 1:]
                   if len(r) > 5 and r[5] in ('full', 'skim') and r[1] in order and order[r[1]] > boundary},
                  key=order.get)


def check(rows, last_restart, review_dir, order, limit=None):
    """(due, message). due is True when a consolidation must be settled before the next full/skim source."""
    sid, pos = last_settled(review_dir, order)
    since = read_since(rows, last_restart, pos, order)
    note = 'given'
    if limit is None:
        limit, note = span_limit(review_dir, sid, order)
    msg = f'{len(since)} of {limit} read in order since the last settled consolidation ({sid or "none"}; limit: {note})'
    return len(since) >= limit, msg
