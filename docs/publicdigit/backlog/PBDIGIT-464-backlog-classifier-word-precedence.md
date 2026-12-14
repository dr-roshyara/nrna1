# PBDIGIT-464 · The backlog classifier reads "OPEN" inside a resolved story's historical note

**Status:** PROPOSED · prepared by PDGE as discovered work (D-656 (3); RV-20261214-18 F-07, referral R-3). Not authorised.

**Found by:** Session A during the 455-1 build (disclosure (g)); confirmed by the reviewer in RV-20261214-18 F-07.

## The fact
- `docs/publicdigit/backlog/PBDIGIT-222-*.md` line 10 is a status cell reading `RESOLVED 2026-10-06 … *(Was: OPEN, not authorised, …)*`. It has no "·" separator.
- The classifier in `.claude/scripts/lib/publicdigit-backlog.php` reads the open words anywhere before the first "·". So "OPEN" in the historical note wins, and **PBDIGIT-222 counts as open** although it is resolved.
- **Effect today:** TODO.md lists it, and the DEVELOPMENT-STATUS counts include it as open.
- Slice 455-1 did not cause this and left the rule unchanged (E-10 pinned).

## Proposed change (for planning; not authorised)
Make the leading status word decide, before any historical note, with a test for PBDIGIT-222's form. The class and status of every other story must stay unchanged, as in 455-1's 309-story comparison. Classify the tier at planning. The path is a library read by two Stop hooks, so it needs the Principal's explicit approval (D-617 (3)).

**Traceability:** PBDIGIT-455 slice 455-1; RV-20261214-18 F-07; D-656 (3).
