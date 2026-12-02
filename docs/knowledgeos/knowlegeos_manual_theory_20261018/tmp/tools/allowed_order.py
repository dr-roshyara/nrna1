"""Allowed-list order (the Principal, 2026-10-25, after the S0155 incident): a source not on the corpus allowed list is
never started and never "the next source in order"; reading order skips it. The index is not edited.

  load_allowed(path)            -> set of repository-relative paths on CORPUS-ALLOWED.tsv (parsed, exact match)
  load_excluded(path)           -> set of paths on the lane's EXCLUDED-CORPUS.tsv (the Principal, 2026-12-02)
  next_allowed(index, pos, ok)  -> (source id of the first allowed entry after position pos, [skipped source ids])"""
import csv


def load_allowed(tsv_path):
    with open(tsv_path, encoding='utf-8') as fh:
        return {r['path'] for r in csv.DictReader(fh, delimiter='\t') if r.get('path')}


def load_excluded(tsv_path):
    """Paths the Principal excluded from reading (EXCLUDED-CORPUS.tsv in the lane; the Principal, 2026-12-02,
    decision record addenda 14:21:39Z and 14:31:02Z). The allowed list itself is not edited; callers subtract
    this set from it. A missing file excludes nothing."""
    try:
        with open(tsv_path, encoding='utf-8') as fh:
            return {r['path'] for r in csv.DictReader(fh, delimiter='\t') if r.get('path')}
    except FileNotFoundError:
        return set()


def next_allowed(index, pos, allowed):
    skipped = []
    for r in index[pos + 1:]:
        if r['path'] in allowed:
            return r['source_id'], skipped
        skipped.append(r['source_id'])
    return None, skipped
