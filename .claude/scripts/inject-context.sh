#!/usr/bin/env bash
# SessionStart hook (AST-002, CAP-01) — the ".claude project OS" bootstrap:
#   1. ensures the .claude structure exists (self-healing)
#   2. prints, WITHIN A BYTE BUDGET, an index of MEMORY.md / CONTEXT.md /
#      CONTEXT-publicdigit.md with pointers, their CURRENT sections, the
#      explicitly declared plan (or "none declared") and today's session log.
#
# EKS-119: full files are NOT injected. The harness keeps only a 2 KB preview
# of oversized hook output (measured 2026-12-01, Claude Code 2.1.333: 9,245 B
# delivered, 11,293 B truncated). Default budget 6,900 B = 25.4% margin;
# override with INJECT_CONTEXT_BUDGET. Design: docs/knowledgeos/brainstorming/
# 20261201-0715-sessionstart-injection-index-and-pointers-design-note.md (rev 2).
# Rules: only "## " headings containing "(CURRENT" are current (never when
# "superseded"); duplicates are surfaced, not chosen; a plan counts only when
# declared by a "Plan: <path>" line (docs/plans/ or .claude/plans/, no "..",
# no whitespace, no symlink) — never inferred from prose or file times; a
# failing part prints one reason line; the pointer block is always printed
# (even above the budget); the script always exits 0 and never modifies a
# source file.
set -u
export LC_ALL=C
exec 2>/dev/null
case "$0" in */*) here="${0%/*}" ;; *) here="." ;; esac
cd "$here/../.." || exit 0
mkdir -p .claude/sessions .claude/plans

BUDGET="${INJECT_CONTEXT_BUDGET:-6900}"
case "$BUDGET" in ''|*[!0-9]*) BUDGET=6900 ;; esac
SOURCES=".claude/MEMORY.md .claude/CONTEXT.md .claude/CONTEXT-publicdigit.md"
DAY=$(date +%F)
if [ -n "$DAY" ]; then TODAY=".claude/sessions/$DAY.md"; else TODAY=""; fi
ROUTER=".claude/scripts/context-router.py"
BANNER="=== AUTO-INJECTED BY SessionStart HOOK: index and pointers (budget ${BUDGET} B; EKS-119) ==="
NOTICE="Full files are NOT injected (the harness keeps only a 2 KB preview of large hook output). Read them by path when needed:"

# Without awk nothing can be budgeted: print the pointers only (builtins).
if ! command -v awk >/dev/null; then
  printf '%s\n%s\n' "$BANNER" "$NOTICE"
  for f in $SOURCES; do printf '  %s\n' "$f"; done
  printf '  %s\n' "${TODAY:-.claude/sessions/<today>.md} (today's session log)"
  printf '%s\n' "(index unavailable: awk not found)"
  exit 0
fi

size_of() { if [ -f "$1" ] && [ -r "$1" ]; then wc -c < "$1" | tr -d ' '; else echo "-"; fi; }

# cap BYTES POINTER [head|tail] — pass lines through while within BYTES;
# otherwise keep what fits (from the start, or from the end for "tail") and
# add one pointer line. Below 100 bytes an over-long part is dropped whole.
cap() {
  awk -v cap="$1" -v path="$2" -v mode="${3:-head}" '
    { line[NR] = $0; total += length($0) + 1 }
    END {
      if (total <= cap) { for (i = 1; i <= NR; i++) print line[i]; exit }
      if (cap < 100) exit
      lim = cap - 100; used = 0
      if (mode == "tail") {
        for (s = NR; s >= 1; s--) { l = length(line[s]) + 1; if (used + l > lim) break; used += l }
        printf "... earlier lines omitted (%d of %d bytes shown); read %s\n", used, total, path
        for (i = s + 1; i <= NR; i++) print line[i]
      } else {
        for (i = 1; i <= NR; i++) { l = length(line[i]) + 1; if (used + l > lim) break; print line[i]; used += l }
        printf "... truncated (%d of %d bytes shown); read %s\n", used, total, path
      }
    }'
}

# Index of one state file: its CURRENT sections (each capped), then headings.
index_of() { # FILE BYTES
  awk -v path="$1" -v cap="$2" '
    function utf8cut(s, n) {            # cut to n bytes without splitting a character
      if (length(s) <= n) return s
      s = substr(s, 1, n)
      if (s ~ /[\200-\377]$/) { sub(/[\200-\277]*$/, "", s); sub(/[\300-\377]$/, "", s) }
      return s
    }
    /^## / {
      h++; hl[h] = NR; ht[h] = $0; cur[h] = 0
      if (match($0, /\(CURRENT[^)]*\)/) && tolower($0) !~ /superseded/) {
        key[h] = substr($0, RSTART, RLENGTH); cur[h] = 1; ncur++
        if (seen[key[h]]++) dup[h] = 1; else nuniq++
      }
      next
    }
    h && cur[h] { body[h] = body[h] $0 "\n" }
    END {
      if (ncur == 0) printf "no CURRENT marker found in %s\n", path
      else {
        seccap = int(cap * 0.75 / (nuniq ? nuniq : 1))
        print "CURRENT sections:"
        for (i = 1; i <= h; i++) {
          if (!cur[i]) continue
          printf "%s [line %d]\n", ht[i], hl[i]
          if (dup[i]) { printf "  ! duplicate CURRENT markers for %s: verify in %s\n", key[i], path; continue }
          b = body[i]; m = length(b)
          if (m > seccap) {
            b = substr(b, 1, seccap); sub(/[^\n]*$/, "", b)
            printf "%s... truncated: %d of %d bytes; read %s from line %d\n", b, length(b), m, path, hl[i]
          } else printf "%s", b
        }
      }
      printf "Headings (file order; %d in total):\n", h
      for (i = 1; i <= h; i++) printf "%s [line %d]\n", utf8cut(ht[i], 110), hl[i]
    }' "$1"
}

file_part() { # FILE BYTES
  echo; echo "--- $1 ---"
  if [ ! -e "$1" ]; then echo "$1: unavailable (missing; create it per CLAUDE.md); source: $1"; return; fi
  if [ ! -f "$1" ] || [ ! -r "$1" ]; then echo "$1: unavailable (unreadable); source: $1"; return; fi
  if ! out=$(index_of "$1" "$2"); then echo "$1: unavailable (parse error); source: $1"; return; fi
  printf '%s\n' "$out" | cap "$2" "$1"
}

plan_part() { # BYTES
  echo; echo "--- active plan ---"
  decl=""
  if [ -f .claude/CONTEXT.md ] && [ -r .claude/CONTEXT.md ]; then
    decl=$(awk '/^Plan:[ \t]+[^ \t\r]/ { sub(/^Plan:[ \t]+/, ""); sub(/[ \t\r]+$/, ""); print; exit }' .claude/CONTEXT.md)
  fi
  if [ -z "$decl" ]; then
    echo 'active plan: none declared (add a "Plan: <path>" line to .claude/CONTEXT.md to declare one)'; return
  fi
  case "$decl" in
    *[[:space:]]*) echo "active plan: declared plan path not supported (contains whitespace): $decl"; return ;;
    *..*) echo "active plan: declared plan path not supported: $decl"; return ;;
    docs/plans/*.md|.claude/plans/*.md) ;;
    *) echo "active plan: declared plan path not supported: $decl"; return ;;
  esac
  if [ -L "$decl" ]; then echo "active plan: declared plan path not supported (symlink): $decl"; return; fi
  # EKS-120 N-1: resolve every directory component (builtins only) and require the result to lie in
  # the repository's own docs/plans/ or .claude/plans/. Catches symlinked subdirectories and plan dirs.
  if [ -d "${decl%/*}" ]; then
    rroot=$(pwd -P); rdir=$(cd -P -- "${decl%/*}" 2>/dev/null && pwd -P) || rdir=""
    case "$rdir/" in
      "$rroot"/docs/plans/*|"$rroot"/.claude/plans/*) ;;
      "$rroot"/*) echo "active plan: declared plan path not supported (resolves outside docs/plans/ and .claude/plans/): $decl"; return ;;
      *) echo "active plan: declared plan path not supported (outside the repository): $decl"; return ;;
    esac
  fi
  if [ -f "$decl" ] && [ -r "$decl" ]; then
    echo "active plan: $decl (declared in .claude/CONTEXT.md; first lines below)"
    head -n 40 "$decl" | cap "$1" "$decl"
  else
    echo "active plan: declared plan not found or unreadable: $decl"
  fi
}

log_part() { # BYTES
  if [ -z "$TODAY" ]; then echo; echo "--- today's session log ---"; echo "session log: unavailable (date not available); source: .claude/sessions/"; return; fi
  echo; echo "--- $TODAY (today's session log; append to it, don't recreate) ---"
  if [ ! -e "$TODAY" ]; then echo "session log: none yet for today"; return; fi
  if [ ! -f "$TODAY" ] || [ ! -r "$TODAY" ]; then echo "session log: unavailable (unreadable); source: $TODAY"; return; fi
  cap "$1" "$TODAY" tail < "$TODAY"
}

router_part() { # BYTES
  [ -f "$ROUTER" ] || return 0
  echo; echo "--- context router ---"
  if ! command -v python3 >/dev/null; then echo "context router: unavailable (python3 not found); source: $ROUTER"; return; fi
  if ! command -v timeout >/dev/null; then echo "context router: unavailable (no timeout tool; not run, to avoid hanging); source: $ROUTER"; return; fi
  out=$(timeout 5 python3 "$ROUTER"); rc=$?
  if [ "$rc" -ne 0 ]; then echo "context router: unavailable (exit $rc); source: $ROUTER"
  else printf '%s\n' "$out" | cap "$1" "$ROUTER"; fi
}

pointers() {
  echo "$BANNER"
  echo "$NOTICE"
  for f in $SOURCES; do echo "  $f ($(size_of "$f") B)"; done
  echo "  ${TODAY:-.claude/sessions/<today>.md} (today's session log; $(size_of "$TODAY") B)"
}

parts() { # BYTES available after the pointer block
  rest="$1"
  # Shares of the remaining budget; each part body also loses ~100 B to its header.
  part() { b=$(( rest * $1 / 100 - 100 )); [ "$b" -lt 0 ] && b=0; echo "$b"; }
  file_part .claude/MEMORY.md "$(part 18)"
  file_part .claude/CONTEXT.md "$(part 32)"
  file_part .claude/CONTEXT-publicdigit.md "$(part 12)"
  plan_part "$(part 14)"
  log_part "$(part 16)"
  router_part "$(part 8)"
}

# The pointer block is always printed in full (it is never dropped, even when
# it alone exceeds a tiny budget). The rest is hard-capped to what remains.
head_text=$(pointers)
printf '%s\n' "$head_text"
rest=$(( BUDGET - ${#head_text} - 1 ))
if [ "$rest" -gt 0 ]; then parts "$rest" | cap "$rest" ".claude/ (see the pointers above)"; fi
exit 0
