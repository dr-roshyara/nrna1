#!/usr/bin/env bash
# PBDIGIT-456 §3 step 4: plain `git rm` refuses a tracked file with local modifications; `git rm -f` removes it.
# usage: bash git-rm-refusal.sh <empty scratch dir>
set -u; cd "$1" && git init -q r && cd r && git config user.email x@example.invalid && git config user.name x
printf 'l1\n' > log.jsonl && git add log.jsonl && git commit -qm base && printf 'l2\n' >> log.jsonl
git --version; echo "plain git rm:"; git rm -q log.jsonl 2>&1 | sed 's/^/  /'; echo "  exit ${PIPESTATUS[0]}; file present: $(test -f log.jsonl && echo yes || echo no)"
cp log.jsonl ../copy.jsonl; echo "git rm -f after copy:"; git rm -q -f log.jsonl; echo "  exit $?; tracked: [$(git ls-files)]; copy kept: $(cmp -s ../copy.jsonl <(printf 'l1\nl2\n') && echo byte-identical)"
