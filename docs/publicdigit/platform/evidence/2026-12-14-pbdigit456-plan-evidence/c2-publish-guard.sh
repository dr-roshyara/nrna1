#!/usr/bin/env bash
# PBDIGIT-456 §3 step 4 (Rev 2.0; R14-01 / D-636 (1), R15-01 / D-640 (1), R15-04). Single-process experiment.
# (a) move the old log aside; (b) publish C2 by compare-and-swap; (c) `read-tree -m -u H1 C2`, which refuses to
# overwrite any staged, unstaged or untracked change on a C2 path. On a refusal at (b) or (c) the aside file goes
# back ONLY IF the old path is absent; otherwise STOP and keep both files.
# usage: bash c2-publish-guard.sh <empty scratch dir>
set -u; S=$1; echo "run: $(date -u +%Y-%m-%dT%H:%MZ) · $(git --version)"
setup() { cd "$S" && git init -q $1 && cd $1 && git config user.email x@example.invalid && git config user.name x && mkdir -p obs && printf 'l1\n' > obs/log.jsonl && echo v1 > observer.php && echo base > other.txt && echo 'vendor/' > .gitignore && echo g1 > guide.md && git add -A && git commit -qm base && git branch -m work && git checkout -q -b build && echo v2 > observer.php && printf 'vendor/\nobs/local/\n' > .gitignore && echo t > newtest.php && echo g2 > guide.md && git add -A && git commit -qm build && A=$(git rev-parse HEAD) && git checkout -q work && printf 'obs/local/\nobs/log.jsonl\n' >> .git/info/exclude && mkdir -p obs/local && printf 'l2\n' >> obs/log.jsonl && H1=$(git rev-parse HEAD) && P=$S/$1.index && GIT_INDEX_FILE=$P git read-tree $H1 && git ls-tree $A -- observer.php .gitignore newtest.php guide.md | GIT_INDEX_FILE=$P git update-index --index-info && GIT_INDEX_FILE=$P git rm -q --cached obs/log.jsonl && C=$(git commit-tree $(GIT_INDEX_FILE=$P git write-tree) -p $H1 -m C2); }
putback() { if [ -e obs/log.jsonl ]; then echo "  old path re-created meanwhile: STOP, both files kept (aside: $(tr '\n' ' ' < obs/local/old-path-aside.jsonl)| old path: $(tr '\n' ' ' < obs/log.jsonl))"; else mv obs/local/old-path-aside.jsonl obs/log.jsonl && echo "  old log moved back ($(tr '\n' ' ' < obs/log.jsonl))"; fi; }
putback_unconditional() { mv obs/local/old-path-aside.jsonl obs/log.jsonl && echo "  PLANTED FAULT: unconditional mv back -> old path: $(tr '\n' ' ' < obs/log.jsonl)"; }
publish() {  # $1 = put-back function; WINDOW = a command run between (a) and (b)
  mv obs/log.jsonl obs/local/old-path-aside.jsonl; ${WINDOW:-true}
  if ! git update-ref refs/heads/work $C $H1 2>/dev/null; then echo "  (b) compare-and-swap REFUSED (branch moved: $(git log -1 --format=%s))"; $1; return; fi
  git read-tree -m -u $H1 $C 2>&1 | sed 's/^/    git: /'; rc=${PIPESTATUS[0]}; echo "  (c) read-tree exit $rc"
  if [ $rc -ne 0 ]; then git update-ref refs/heads/work $H1 $C && echo "  ref back to H1 by compare-and-swap"; $1; fi; }
st() { echo "  staged: [$(git diff --cached --name-only|tr '\n' ' ')] unstaged: [$(git diff --name-only|tr '\n' ' ')] tree=C2 for C2 paths: $(git diff --quiet $C -- observer.php .gitignore newtest.php guide.md && echo yes || echo no)"; }
echo "== A: clean C2 paths; another session has other.txt STAGED"; setup a; echo foreign >> other.txt; git add other.txt; publish putback; st
echo "== F: clean C2 paths; another session has an UNSTAGED change outside C2 (other.txt)"; setup f; echo unsaved >> other.txt; publish putback; st; echo "  other.txt last line: $(tail -1 other.txt)"
echo "== B: an uncommitted edit on a C2 path (guide.md)"; setup b; echo 'unsaved work' >> guide.md; publish putback; echo "  guide.md last line: $(tail -1 guide.md)"; st
echo "== C: a staged edit on a C2 path (.gitignore)"; setup c; echo 'x/' >> .gitignore; git add .gitignore; publish putback; echo "  .gitignore last line: $(tail -1 .gitignore)"
echo "== D: an untracked file where C2 adds a path (newtest.php)"; setup d; echo mine > newtest.php; publish putback; echo "  newtest.php: $(cat newtest.php)"
# G (R15-01): a commit lands between (a) and (b); its post-commit hook (still the OLD observer) re-creates the old path
hookcommit() { echo w >> other.txt && git commit -q -m 'foreign commit in the window' -- other.txt && printf 'l3-from-window-commit\n' >> obs/log.jsonl; }
echo "== G: a commit (with its hook line) between (a) and (b) -> (b) refused; put-back rule"; setup g; WINDOW=hookcommit publish putback
echo "== G': the same, with the Rev 1.9 unconditional mv (planted fault PF-14)"; setup g2; WINDOW=hookcommit publish putback_unconditional; echo "  line 'l3-from-window-commit' present anywhere: $(cat obs/log.jsonl obs/local/*.jsonl 2>/dev/null | grep -c l3-from-window-commit)"
echo "== E: (c) refused AND the old path re-created (constructed: in the real main tree only a commit re-creates the old path; a commit before (b) refuses (b) (case G), and a commit between (b) and (c) makes the rollback itself refused, the R16-02 state, so "rollback succeeds with a re-created old path" does not arise from a real hook)"; setup e; WINDOW="eval printf 'l3\n' >> obs/log.jsonl" publish putback
