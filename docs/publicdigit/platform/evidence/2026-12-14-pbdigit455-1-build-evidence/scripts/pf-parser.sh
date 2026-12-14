#!/usr/bin/env bash
# PBDIGIT-455 slice 455-1: planted faults for PublicDigitBacklogParserTest (AC-1, AC-9 wrapper); each reverted by git checkout.
set -u
OUT=$1; T=tests/Unit/Tooling/PublicDigitBacklogParserTest.php; L=.claude/scripts/lib/publicdigit-backlog.php; W=.claude/scripts/development-status-sync.sh
mut() { php -r '$f=$argv[1]; $s=file_get_contents($f); $n=0; $s=str_replace($argv[2], $argv[3], $s, $n); if ($n<1) { fwrite(STDERR,"PLANT FAILED\n"); exit(9);} file_put_contents($f,$s);' "$@"; }
run() { local name=$1; shift
  timeout 300 vendor/bin/phpunit --no-coverage --testdox "$T" > "$OUT/$name.txt" 2>&1
  echo "$name exit=$? failing: $(grep -E '^ *✘' "$OUT/$name.txt" | sed 's/^ *✘ //' | tr '\n' ';')"
  git checkout -q -- "$@"; [ -z "$(git status --porcelain)" ] || { echo "NOT CLEAN"; exit 1; }; }
mut $W 'php .claude/scripts/development-status-sync.php' 'php .claude/scripts/development-status-sync.php 2>/dev/null || true' && run PF-P1-wrapper-swallows $W
mut $W 'exit 1
}' 'exit 2
}' && run PF-P2-wrapper-exit-2 $W
mut $L "'/^\s*(?:[-*+]\s+)?(?:\|\s*)?\*\*Status/i'," "'/^\s*(\|\s*)?\*\*Status/i'," && run PF-P3-no-bullet-form $L
mut $L "    '/^\s*\|\s*Status\s*\|/i',
" "" && run PF-P4-no-plain-cell $L
mut $L "        if (count(\$names) > 1) {" "        if (count(\$names) > 2) {" && run PF-P5-no-duplicates $L
mut $L "} elseif (\$item['class'] === 'other') {" "} elseif (false) {" && run PF-P6-unknown-state-silent $L
mut $L "    '/^\s*\|\s*Status\s*\|/i'," "    '/\|\s*Status\s*\|/i'," && run PF-P7-any-status-column $L
