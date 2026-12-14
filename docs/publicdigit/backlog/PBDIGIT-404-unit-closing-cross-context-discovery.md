# PBDIGIT-404: closing a unit across Organisation and Governance (discovery)

**Status:** PROPOSED · deferred: not in the first Forum release (its own status) *(status line normalised by PDGE, 2026-12-14, on the Principal's instruction "fix the status lines now"; the story's own text below is unchanged)*

**Status:** NEW (created 2026-11-21 by Session C) · **DEFERRED: not in the first Forum release** (P-7 = Option 1, [PA] Principal 2026-11-21; awaiting formal D-number). Discovery resumes for a later release · **Context:** Organisation (owns the unit) + Governance (owns the committee) · **D-266 phase:** S4 (if in scope) · **Not authorised.**

## Business problem
When a ward closes, its unit (Organisation) and its committee (Governance, D-145) must both end. The current proposal (Forum resolution package ARB-1 (5)(d′)) has three gaps:
- **it writes both in "one transaction"**, which is impossible without shared persistence;
- **it names no owner for the closing act**, and no authority act kind for it (`RecordingAct` has no close act [V]);
- **it has no recovery** if the second context refuses (e.g. Organisation's rule "no closing with active children", tactical model C-1 :1428).

A committee could end while its ward stays open, or the reverse.

## The Principal's answers already given ([PA], 2026-11-21; not yet D-numbers)
- no back-dated closing;
- a closed committee records no decisions;
- the decision alone does not close; a person performs the closing act.

## Still open (for the later release)
- ~~P-7~~ **Answered: not in the first Forum release** ([PA] 2026-11-21).
- **Who may perform the closing act.**
- **Future-dated closing.**
- **A blocking future-dated term:** wait, or allow withdrawing an unstarted term? Code: `Position.php:265-272` blocks a term that starts on or after the closing day, or a recorded end dated after it. A planned `until` does not block [V].
- **Correcting a closing made by mistake.**
- **ARB:** who owns the act (Organisation applies a Governance decision, or Governance acts after Organisation validates); order; refusal; recovery; the new contract (R5-1, R5-2, R5-19).

## Expected outcome (when in scope)
A ward and its committee end consistently, or neither ends, with an audit trail and a defined recovery.

## Acceptance criteria (proposed, for the later design)
- never a committee ended with its unit active, or the reverse, beyond a bounded, monitored window;
- a refused second step leaves a reported, recoverable state;
- the closing act is authorised by K-5;
- no shared tables.

## Priority
**Deferred (P2)** after P-7 = no. It becomes P0 for the release that introduces ward closing.

## Traceability
Audit AG-1, AG-2; revision 5 review R5-1 … R5-4, R5-19; Forum resolution package ARB-1 (5), P-11; register ORG-12.
