#!/usr/bin/env bash
# PBDIGIT-456 Rev 1.8 §17 (R13-04): why `git commit --only` was rejected: it refuses a NEW path that is not yet in the index.
# usage: bash commit-only-refusal.sh <empty scratch dir>
set -u; cd "$1" && git init -q r && cd r && git config user.email x@example.invalid && git config user.name x
echo v1 > observer.php && git add observer.php && git commit -qm base; git --version; echo "run: $(date -u +%Y-%m-%dT%H:%MZ)"
echo v2 > observer.php; echo t > newtest.php
echo "git commit --only -- observer.php newtest.php (newtest.php is new):"; git commit -q --only -m C2 -- observer.php newtest.php 2>&1 | sed 's/^/  /'; echo "  exit ${PIPESTATUS[0]}; HEAD: $(git log -1 --format=%s)"
echo "it works only after the new path is added to the SHARED index (exposing it to other sessions' commits):"; git add -N newtest.php; git commit -q --only -m C2 -- observer.php newtest.php; echo "  exit $?; HEAD: $(git log -1 --format=%s)"
