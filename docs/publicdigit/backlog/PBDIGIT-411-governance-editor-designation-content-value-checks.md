# PBDIGIT-411: Governance: check an editor designation's values when a resolution is recorded (follow-up to D-361)

**Status:** PROPOSED · planned, not authorised (its own status) *(status line normalised by PDGE, 2026-12-14, on the Principal's instruction "fix the status lines now"; the story's own text below is unchanged)*

**Status:** NEW (created 2026-11-23 by Session A) · `PLANNED_NOT_AUTHORISED` · **Not authorised.** · **Context:** Governance (Domain) · **Kind:** follow-up (recording-time validation)
**Found by:** the supplementary review of D-361 (`docs/publicdigit/architecture/reviews/2026-11-23-s3-1d-2-d361-supplementary-independent-review.md`, findings 1, 2, 3 and 6).

## What
`Resolution::record` refuses a designate-editor part that has no person, series or unit (D-361). It does not check what those values are:
- **Unit:** any non-empty text is accepted: an uppercase UUID, a non-UUID, or another organisation's unit id.
- **Non-string values:** an int or a bool is cast to text. An array causes a PHP warning (a 500 under Laravel), not `editor_designation_incomplete`.
- **Whitespace:** the part's values are trimmed; the office's and the holder's are not.
- **Documentation:** the `EditorDesignation` docblock says "a unit id of the organisation". It overstates what is checked. A D-361 note in the `FunctionalOfficeAuthorityCheck` docblock sits under the wrong item.

## Business consequence
No wrong "authorised" answer is possible: AuthorityCheck compares the values exactly. But a registrar can record a designation that can never authorise. AuthorityCheck then gives the misleading reason "designates another appointment", or an error.

## Proposed scope (when authorised; the unit rule needs a Principal call)
- At recording, refuse non-string values (`editor_designation_incomplete`, or a new violation).
- Either check the unit as a unit of the resolution's organisation (a lower-case UUID, or a known unit), or document that it is not checked. **Principal decision.**
- Decide whether to trim (or refuse surrounding whitespace) consistently.
- Correct the two docblocks.
- Tests:
  - non-string values;
  - an uppercase or non-UUID unit;
  - a legacy part read back through the PostgreSQL decoder giving Unknown.

**Traceability:** D-361 · D-360 · PBDIGIT-389 · PBDIGIT-410.
