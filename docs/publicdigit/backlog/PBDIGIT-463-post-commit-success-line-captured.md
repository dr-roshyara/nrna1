# PBDIGIT-463 · The post-commit hook no longer prints the observer's success line

**Status:** PROPOSED · prepared by PDGE as discovered work (D-649 (1)). Not authorised.

**Found by:** Session A while carrying out the D-648 follow-ups (finding N-1). PDGE confirmed it at `scripts/observations/git-hooks/post-commit:19`. Not part of RV-20261214-17.

## The fact
- PBDIGIT-456 (C2 `a7e806b40`) made the observer's failures visible. Line 19 of the wrapper reads:
  `err=$( { php scripts/observations/test-presence-observer.php HEAD~1..HEAD 2>&1 1>&3 3>&-; } 3>&1 ); rc=$?`
- `3>&1` sits **inside** the command substitution, so fd 3 is the capture pipe. The observer's **stdout** is captured as well and never printed.
- **Effect:** a successful commit no longer prints "observation appended → …". Before PBDIGIT-456, it did.
- **Failures still show correctly:** T4 passes, and the last line printed is the stderr message.
- **What is now inaccurate:** the hook's own comment ("The observer's stdout passes through") and guide 12 line 66.

## Why it matters
The behaviour changed silently, and both the comment and the guide misdescribe it. The commit gives the developer no positive confirmation that the observation was written.

## Proposed change (for planning; not authorised)
- Restore stdout pass-through. For example, move `3>&1` outside the substitution so that fd 3 is the terminal's stdout. Keep stderr captured for the failure message.
- **Test first:** a T4-style test showing a successful commit prints the success line (RED at C2), and that failures still print the FAILED line.
- Correct the comment and guide 12 line 66 in the same slice.
- **Tier:** classify at planning. The path is `scripts/observations/git-hooks/post-commit`, which is run by the hook, so it needs the Principal's explicit approval under D-603 (1) and D-617 (3).

**Traceability:** PBDIGIT-456; D-649 (1); RV-20261214-17 (not a finding there).
