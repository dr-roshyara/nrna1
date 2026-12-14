#!/usr/bin/env bash
# PBDIGIT-456 Rev 2.1 §3 step 4 recovery (R), fail-closed (R16-01, D-643 (1)). Single-process experiment of the file
# operations only (no git): the old path O is re-created by a hook while the aside file A holds the moved log.
#   R1 rename O out to a numbered file Rn (atomic; a later hook re-creates O again, never writes into Rn's name)
#   R2 journal {Rn, size(A) = S0, sha256(A[0:S0]), sha256(Rn)} by write-to-temp + rename
#   R3 append Rn's bytes to A; verify A[0:S0] unchanged and A[S0:] == Rn's bytes ("aside after = aside before ⊎ Rn")
#   R4 mark Rn merged (rename Rn -> Rn.merged; journal cleared)
#   R5 put A back with `ln A O` (link(2) refuses if O exists: never overwrites); on refusal repeat from R1 (max 3, then STOP)
#   R6 late-write check: if Rn.merged grew beyond its merged size (an in-flight hook write that opened O before R1's rename),
#      append the new tail to O; if its merged bytes changed, STOP
# Resume after an interruption: a journal present -> if size(A) == S0 + size(Rn) and A[S0:] == Rn: go to R4;
#   if size(A) > S0 otherwise: truncate A to S0 (only R's own partial append lies beyond S0) and redo R3.
# usage: bash r-recovery.sh <empty scratch dir>
set -u; cd "$1"; echo "run: $(date -u +%Y-%m-%dT%H:%MZ)"
sha() { sha256sum "$1" | cut -c1-64; }
R1() { n=$(( $(cat local/R.count 2>/dev/null || echo 0) + 1 )); echo $n > local/R.count; mv O "local/R-$n.jsonl"; RN="local/R-$n.jsonl"; }
R2() { printf '%s %s %s %s\n' "$RN" "$(stat -c %s local/A)" "$(head -c "$(stat -c %s local/A)" local/A | sha256sum | cut -c1-64)" "$(sha "$RN")" > local/J.tmp && mv local/J.tmp local/J; }
R3() { read rn s0 hA hR < local/J; cat "$rn" >> local/A; [ "$(head -c "$s0" local/A | sha256sum | cut -c1-64)" = "$hA" ] && [ "$(tail -c +$((s0+1)) local/A | sha256sum | cut -c1-64)" = "$hR" ] && echo "    R3 verified: A[0:S0] unchanged, A[S0:] = $rn"; }
R4() { read rn s0 hA hR < local/J; echo "$(stat -c %s "$rn") $hR" > "$rn.merged.meta"; mv "$rn" "$rn.merged"; rm -f local/J; }
R5() { if ln local/A O 2>/dev/null; then rm -f local/A; echo "    R5 linked A back to O"; return 0; else echo "    R5 refused: O exists again"; return 1; fi; }
R6() { for m in local/R-*.jsonl.merged; do [ -e "$m" ] || continue; read sz want < "$m.meta"; if [ "$(head -c "$sz" "$m" | sha256sum | cut -c1-64)" != "$want" ]; then echo "    R6: $m changed within its merged bytes: STOP"; return 1; fi; if [ "$(stat -c %s "$m")" -gt "$sz" ]; then tail -c +$((sz+1)) "$m" >> O; echo "    R6: $m grew after the merge (late write); its tail appended to O"; fi; done; }
recover() { for try in 1 2 3; do R1; R2; ${MIDHOOK:-true}; R3; R4; ${BEFORELINK:-true}; R5 && return 0; MIDHOOK=true; BEFORELINK=true; done; echo "    STOP after 3 tries; all files kept"; return 1; }
setup() { mkdir -p "$1/local" && cd "$1" && printf 'c1\nc2\n' > local/A && printf 'x1\n' > O; }
echo "== R-a: plain recovery (aside c1 c2; re-created O holds x1)"; ( setup ra; recover; echo "  O: $(tr '\n' ' ' < O)" )
echo "== R-b (T13 (viii) variant): a second commit's hook re-creates O between R4 and R5"; ( setup rb; BEFORELINK="eval printf 'x2\n' >> O" recover; echo "  O: $(tr '\n' ' ' < O)| every line once: $(cat O | sort | uniq -d | wc -l) duplicates" )
echo "== R-b' (planted fault PF-15): R5 uses mv (overwrite) instead of ln"; ( setup rb2; R1; R2; R3; R4; printf 'x2\n' >> O; mv local/A O; echo "  O: $(tr '\n' ' ' < O)| x2 present: $(grep -c x2 O)" )
echo "== R-c: interrupted after R3's append, before R4; resume by the journal (no double append)"; ( setup rc; R1; R2; R3 >/dev/null; echo "  [interrupted]"; read rn s0 hA hR < local/J; if [ "$(stat -c %s local/A)" -eq $((s0 + $(stat -c %s "$rn"))) ] && [ "$(tail -c +$((s0+1)) local/A | sha256sum | cut -c1-64)" = "$hR" ]; then echo "  resume: append already complete -> R4"; else truncate -s "$s0" local/A; R3; fi; R4; R5; echo "  O: $(tr '\n' ' ' < O)| duplicates: $(sort O | uniq -d | wc -l)" )
echo "== R-c' (planted fault PF-16): resume by re-running R3 blindly"; ( setup rc2; R1; R2; R3 >/dev/null; R3 >/dev/null; echo "  A: $(tr '\n' ' ' < local/A)| duplicates: $(sort local/A | uniq -d | wc -l)" )
echo "== R-d: interrupted in the middle of R3's append (partial); resume truncates to S0 and re-appends"; ( setup rd; printf 'x1-long-line\n' > O; R1; R2; read rn s0 hA hR < local/J; head -c 4 "$rn" >> local/A; echo "  [partial append, A size $(stat -c %s local/A), S0 $s0]"; truncate -s "$s0" local/A; R3; R4; R5; echo "  O: $(tr '\n' ' ' < O)" )
echo "== R-e: an in-flight hook write lands in the renamed file after R3 read it (late write); R6 appends the tail"; ( setup re; R1; R2; R3 >/dev/null; R4; printf 'x9-late\n' >> local/R-1.jsonl.merged; R5; R6; echo "  O: $(tr '\n' ' ' < O)" )
