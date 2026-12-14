#!/usr/bin/env bash
# PBDIGIT-456 §16: six concurrent writers x 400 appends at 200, 10,000 and 70,000 bytes, in <dir>.
# usage: bash append-measure.sh <empty dir on the filesystem to measure>
set -u; here=$(cd "$(dirname "$0")" && pwd); d=$1
echo "run: $(date -u +%Y-%m-%dT%H:%MZ)"; echo "fs: $(findmnt -no FSTYPE -T "$d") · $(php -r 'echo PHP_VERSION;') · kernel $(uname -r)"
for size in 200 10000 70000; do f=$d/log-$size.jsonl; : > "$f"
  for w in 1 2 3 4 5 6; do php "$here/append-writer.php" "$f" $w 400 $size & done; wait
  python3 -I - "$f" "$size" <<'PY'
import sys, json, collections
bad = 0; c = collections.Counter(); n = 0
for l in open(sys.argv[1], encoding='utf-8', errors='replace'):
    n += 1
    try:
        o = json.loads(l); c[o['w']] += 1
        if set(o['pad']) != {chr(97 + int(o['w']) % 26)}: bad += 1
    except Exception: bad += 1
print(f"size {sys.argv[2]}: lines {n}, torn/invalid {bad}, per writer {sorted(c.values())}")
PY
  rm -f "$f"; done
if command -v strace >/dev/null; then strace -f -e trace=write -o "$d/st.txt" php "$here/append-writer.php" "$d/one.jsonl" 1 1 70000 >/dev/null 2>&1
  echo "write() calls carrying the 70,000-byte line: $(grep -c '"{\\"w\\"' "$d/st.txt") ($(grep -o '= [0-9]*$' "$d/st.txt" | grep -c '= 70025') of 70,025 bytes)"; rm -f "$d/st.txt" "$d/one.jsonl"; fi
