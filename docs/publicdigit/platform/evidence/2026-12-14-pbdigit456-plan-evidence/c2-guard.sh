#!/usr/bin/env bash
# PBDIGIT-456 Rev 1.8 §3 (R13-04, D-632 (4)): the C2 commit from a private index, published by a compare-and-swap ref update.
# usage: bash c2-guard.sh <empty scratch dir>
set -u; S=$1; cd "$S" && git init -q r && cd r && git config user.email x@example.invalid && git config user.name x
mkdir -p obs && printf 'l1\nl2\n' > obs/log.jsonl && echo v1 > observer.php && echo base > other.txt && echo 'vendor/' > .gitignore
git add -A && git commit -qm base && git branch -m work
# accepted build content, held outside the shared working tree (here: a side branch)
git checkout -q -b build && echo v2 > observer.php && printf 'vendor/\nobs/local/\n' > .gitignore && echo t > newtest.php && git add -A && git commit -qm build && A=$(git rev-parse HEAD) && git checkout -q work
printf 'obs/local/\nobs/log.jsonl\n' >> .git/info/exclude                # ignore before the copy
printf 'l3\n' >> obs/log.jsonl; mkdir -p obs/local; cp obs/log.jsonl obs/local/log.jsonl
echo "add -A dry run sees: [$(git add -A -n | tr '\n' ' ')] (local copy not among them)"
echo foreign >> other.txt && git add other.txt                          # another session's staged change
H1=$(git rev-parse HEAD); P=$S/c2.index
GIT_INDEX_FILE=$P git read-tree HEAD
git ls-tree $A -- observer.php .gitignore newtest.php | GIT_INDEX_FILE=$P git update-index --index-info
GIT_INDEX_FILE=$P git rm -q --cached obs/log.jsonl
C=$(git commit-tree $(GIT_INDEX_FILE=$P git write-tree) -p $H1 -m C2)
git update-ref -m C2 refs/heads/work $C $H1 && echo "CAS: ref moved H1 -> C2"
git reset -q -- observer.php .gitignore newtest.php obs/log.jsonl && git checkout $C -- observer.php .gitignore newtest.php
echo "C2 files: $(git diff-tree --no-commit-id --name-status -r $C | tr '\t\n' ' ,')"
echo "index vs HEAD: [$(git diff --cached --name-only | tr '\n' ' ')] (the foreign change only, still staged)"
echo "working tree = C2 for allowlist: $(git diff --quiet $C -- observer.php .gitignore newtest.php && echo yes)"
echo "old log kept on disk: $(wc -l < obs/log.jsonl) lines; untracked: [$(git ls-files obs)]"
C3=$(git commit-tree $(GIT_INDEX_FILE=$P git write-tree) -p $H1 -m stale)
git update-ref refs/heads/work $C3 $H1 2>/dev/null; echo "CAS against a moved branch: exit $? (refused), HEAD still $(git log -1 --format=%s)"
