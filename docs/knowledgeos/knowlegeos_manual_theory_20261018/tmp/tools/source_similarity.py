#!/usr/bin/env python3
"""Highest text similarity of a source to an earlier-read source (the Principal's instruction, 2026-11-28:
"From the next window, record for each source its highest text similarity to an earlier-read source (by a tool,
as a percentage, naming that source). Measurement only; reading and review are unchanged.")

Measure (fixed; stated so the distribution is comparable across windows):
  text      : the file, lower-cased, split into word tokens (Unicode \\w+).
  shingles  : the set of consecutive 5-token sequences.
  similarity: containment of the source in an earlier source = |S_src ∩ S_old| / |S_src|, as a percentage
              ("what share of this source's text also occurs in that earlier source"). Jaccard
              |∩| / |∪| is printed alongside for information. The recorded value is the containment.
Earlier-read sources: rows of READ-LOG-CHRONO-20261018.tsv with depth full, skim or topic-full, logged before
the source's own first full row (or all such rows, if it has none yet), excluding the source itself.
Access: every file opened is checked against CORPUS-ALLOWED.tsv (same id, same path) and a fixed deny list
before it is opened; a file that fails either check is skipped and named in the output, never opened.

Usage (from W):  python3 -I tmp/tools/source_similarity.py S0441 [S0442 …] [--record "C123"]
  --record appends one row per source to tmp/corpus-reading/SOURCE-SIMILARITY.tsv (outside the review folders).
"""
import csv, os, re, sys
from datetime import datetime, timezone

W = os.path.dirname(os.path.dirname(os.path.dirname(os.path.abspath(__file__))))
REPO = os.path.abspath(os.path.join(W, '..', '..', '..'))
ALLOWED = os.path.join(REPO, 'docs/knowledgeos/knowledgeos-s-series-theory/corpus-access/CORPUS-ALLOWED.tsv')
READLOG = os.path.join(W, 'tmp/corpus-reading/READ-LOG-CHRONO-20261018.tsv')
OUT = os.path.join(W, 'tmp/corpus-reading/SOURCE-SIMILARITY.tsv')
DENY_IDS = {'S0155', 'S0156', 'S0157', 'S0161', 'S0170', 'S0174', 'S0233', 'S0249', 'S2444', 'S0414', 'S0422', 'S0434'}
DENY_PATH = re.compile(r'chronological-read/|_batch_input|P3B|HOLDOUT|QUARANTINE|SEALED|knowledge_tranfer/|(^|/)\.env', re.I)
DEPTHS = {'full', 'skim', 'topic-full'}
K = 5


def allowed_map():
    m = {}
    with open(ALLOWED, newline='') as f:
        for r in csv.DictReader(f, delimiter='\t'):
            m[r['source_id']] = r['path']
    return m


def permitted(sid, path, amap):
    return sid not in DENY_IDS and not DENY_PATH.search(path) and amap.get(sid) == path


def shingles(path):
    with open(os.path.join(REPO, path), encoding='utf-8', errors='replace') as f:
        toks = re.findall(r'\w+', f.read().lower())
    return {tuple(toks[i:i + K]) for i in range(len(toks) - K + 1)}


def main(argv):
    rec = None
    if '--record' in argv:
        i = argv.index('--record'); rec = argv[i + 1]; argv = argv[:i] + argv[i + 2:]
    amap = allowed_map()
    with open(READLOG, newline='') as f:
        rows = [r for r in csv.DictReader(f, delimiter='\t')]
    cache = {}
    for sid in argv:
        path = amap.get(sid)
        if not path or not permitted(sid, path, amap):
            print(f'{sid}: not permitted or not on the allowed list; skipped, not opened'); continue
        first = next((k for k, r in enumerate(rows) if r['s_id'] == sid and r['depth'] in DEPTHS), len(rows))
        earlier, skipped = {}, []
        for r in rows[:first]:
            if r['depth'] in DEPTHS and r['s_id'] != sid and r['s_id'] not in earlier:
                (earlier.__setitem__(r['s_id'], r['path']) if permitted(r['s_id'], r['path'], amap) else skipped.append(r['s_id']))
        src = shingles(path)
        res = []
        for oid, opath in earlier.items():
            if oid not in cache:
                cache[oid] = shingles(opath) if os.path.exists(os.path.join(REPO, opath)) else None
            o = cache[oid]
            if not o or not src: continue
            inter = len(src & o)
            res.append((100 * inter / len(src), 100 * inter / len(src | o), oid))
        res.sort(reverse=True)
        best = res[0] if res else (0.0, 0.0, '—')
        second = res[1] if len(res) > 1 else (0.0, 0.0, '—')
        print(f'{sid}: highest containment {best[0]:.1f}% in {best[2]} (Jaccard {best[1]:.1f}%); '
              f'next {second[0]:.1f}% in {second[2]}; compared {len(res)} earlier sources; shingles {len(src)}'
              + (f'; skipped (not permitted) {sorted(set(skipped))}' if skipped else ''))
        if rec:
            new = not os.path.exists(OUT)
            with open(OUT, 'a') as f:
                if new:
                    f.write('logged_utc\ts_id\twindow\tbest_source\tcontainment_pct\tjaccard_pct\tsecond_source\tsecond_containment_pct\tcompared\tshingles\tmethod\n')
                f.write(f"{datetime.now(timezone.utc).strftime('%Y-%m-%dT%H:%M:%SZ')}\t{sid}\t{rec}\t{best[2]}\t{best[0]:.1f}\t{best[1]:.1f}\t"
                        f"{second[2]}\t{second[0]:.1f}\t{len(res)}\t{len(src)}\tword-5-shingle containment v1\n")


if __name__ == '__main__':
    main(sys.argv[1:])
