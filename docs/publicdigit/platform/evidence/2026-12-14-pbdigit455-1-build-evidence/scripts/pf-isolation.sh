#!/usr/bin/env bash
# PBDIGIT-455 slice 455-1: planted faults for RecordsToolingIsolationTest (plan §13.4 (5); §13.1 row 12 PF-16; PF-24).
# Run in the build worktree; every fault is reverted with git checkout (or moved back) before the next one.
set -u
OUT=$1
APP=app/Providers/AppServiceProvider.php
BLADE=resources/views/app.blade.php
VUE=resources/js/Components/ActionButton.vue
T=tests/Architecture/RecordsToolingIsolationTest.php
run() {  # name, files-to-revert...
  local name=$1; shift
  timeout 300 vendor/bin/phpunit --no-coverage --testdox --filter 'test_ac19' "$T" > "$OUT/$name.txt" 2>&1
  echo "$name exit=$? failing=$(grep -cE '^ *✘' "$OUT/$name.txt") :: $(grep -m1 -E '^\s*│\s+[a-zA-Z./].*:[0-9]+:' "$OUT/$name.txt" | sed 's/^ *│ *//' | cut -c1-150)"
  git checkout -q -- "$@"
  [ -z "$(git status --porcelain)" ] || { echo "NOT CLEAN after $name"; git status --porcelain; exit 1; }
}
php -r '$f=$argv[1]; file_put_contents($f, "\$x = file_get_contents(\$root . \x27/app/Models/User.php\x27);\n", FILE_APPEND);' .claude/scripts/publicdigit-todo-sync.php
run PF-16 .claude/scripts/publicdigit-todo-sync.php
printf "require '.claude/scripts/lib/publicdigit-backlog.php';\n" >> $APP; run PF-23 $APP
printf "publicdigit_backlog_items(base_path());\n" >> $APP; run PF-25 $APP
php -r '$f="composer.json"; $d=json_decode(file_get_contents($f), true); $d["autoload"]["files"][]=".claude/scripts/lib/publicdigit-backlog.php"; file_put_contents($f, json_encode($d, JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES)."\n");'; run PF-26 composer.json
php -r '$f="package.json"; $d=json_decode(file_get_contents($f), true); $d["scripts"]["records"]="php .claude/scripts/publicdigit-records-sync.php --check"; file_put_contents($f, json_encode($d, JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES)."\n");'; run PF-27 package.json
php -r '$f="config/app.php"; $s=file_get_contents($f); $n=0; $s=preg_replace("/^return \\[/m", "return [\n    \x27records_script\x27 => base_path(\x27.claude/scripts/x.php\x27),", $s, 1, $n); if ($n!==1) exit(9); file_put_contents($f,$s);' || echo "PF-28 plant failed"; run PF-28 config/app.php
printf '$s = <<<EOT\nrun .claude/scripts/lib/publicdigit-backlog.php now\nEOT;\n' >> $APP; run PF-34 $APP
printf '<p>.claude/scripts/publicdigit-records-sync.php</p>\n' >> $BLADE; run PF-35 $BLADE
printf "import x from '../../.claude/scripts/lib/publicdigit-backlog.php'\n" >> $VUE; run PF-36 $VUE
mv server.php "$OUT/server.php.aside"; timeout 300 vendor/bin/phpunit --no-coverage --testdox --filter 'test_ac19' "$T" > "$OUT/PF-37.txt" 2>&1; echo "PF-37 exit=$? failing=$(grep -cE '^ *✘' "$OUT/PF-37.txt") :: $(grep -m1 'missing' "$OUT/PF-37.txt" | sed 's/^ *│ *//' | cut -c1-150)"; mv "$OUT/server.php.aside" server.php
php -r '$f=$argv[1]; $s=file_get_contents($f); $n=0; $s=str_replace("        \x27.claude/scripts\x27,\n        \x27publicdigit-backlog\x27,", "        \x27.claude\x27,\n        \x27.claude/scripts\x27,\n        \x27publicdigit-backlog\x27,", $s, $n); if ($n!==1) exit(9); file_put_contents($f,$s);' $T || echo "PF-24 plant failed"; run PF-24 $T
git status --porcelain; echo done
