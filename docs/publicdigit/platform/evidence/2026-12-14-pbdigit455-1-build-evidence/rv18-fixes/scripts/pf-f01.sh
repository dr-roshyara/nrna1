#!/usr/bin/env bash
# PBDIGIT-455 slice 455-1, RV-20261214-18 F-01: planted process reads in the real tooling, in a SCRATCH worktree
# (not the build worktree; F-04). Usage: pf-f01.sh <scratch-worktree> <build-vendor-autoload> <out-dir>
set -u
WT=$1; AUTOLOAD=$2; OUT=$3; cd "$WT" || exit 9
T=tests/Architecture/RecordsToolingIsolationTest.php; P=.claude/scripts/publicdigit-todo-sync.php; S=.claude/scripts/publicdigit-todo-sync.sh
anchor="const TODO_FILE = 'docs/publicdigit/TODO.md';"
plant() { php -r '$f=$argv[1]; $s=file_get_contents($f); $n=0; $s=str_replace($argv[2], $argv[2]."\n".$argv[3], $s, $n); if ($n!==1) { fwrite(STDERR,"PLANT FAILED\n"); exit(9);} file_put_contents($f,$s);' "$@"; }
run() { local name=$1; shift
  timeout 300 php "$(dirname "$AUTOLOAD")/bin/phpunit" --no-configuration --bootstrap "$AUTOLOAD" --no-coverage --filter test_ac19_the_records_tooling_reads_no_product_code_and_no_database "$T" > "$OUT/$name.txt" 2>&1
  echo "$name exit=$? $(grep -m1 -oE '[0-9]+: a (process|command) reads product content \([^)]*\)' "$OUT/$name.txt")"
  git checkout -q -- "$@"; [ -z "$(git status --porcelain)" ] || { echo "NOT CLEAN"; exit 1; }; }
run CONTROL-unplanted $P
plant $P "$anchor" "\$pf = shell_exec('cat app/Models/User.php');" && run PF-F01a-shell_exec-cat $P
plant $P "$anchor" "exec('head -5 config/app.php', \$pfOut);" && run PF-F01b-exec-head $P
plant $P "$anchor" "system('grep -rn Vote routes/');" && run PF-F01c-system-grep $P
plant $P "$anchor" "passthru('tail database/seeders/DatabaseSeeder.php');" && run PF-F01d-passthru-tail $P
plant $P "$anchor" "\$pfP = proc_open('cat app/Models/User.php', [], \$pfPipes);" && run PF-F01e-proc_open-cat $P
plant $P "$anchor" "\$pf = \`cat app/Models/User.php\`;" && run PF-F01f-backticks-cat $P
plant $P "$anchor" "\$pf = \$git('show HEAD:app/Models/User.php');" && run PF-F01g-git-wrapper-show $P
plant $S "set -u" "git show HEAD:app/Models/User.php >/dev/null" && run PF-F01h-shell-git-show $S
