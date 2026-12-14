# PBDIGIT-410: Governance StartTenure: apply the appointment-evidence checks when a term is recorded (follow-up to D-360)

**Status:** PROPOSED · planned, not authorised (its own status) *(status line normalised by PDGE, 2026-12-14, on the Principal's instruction "fix the status lines now"; the story's own text below is unchanged)*

**Status:** NEW (created 2026-11-23 by Session A) · `PLANNED_NOT_AUTHORISED` · **Not authorised.** · **Context:** Governance (Application) · **Kind:** follow-up (write-path validation)
**Found by:** independent review of S3-1d-2 (`docs/publicdigit/architecture/reviews/2026-11-23-s3-1d-2-independent-review.md`, F2 context); D-360 (3).

## What
When a term is recorded (`StartTenureHandler` → `BasisResolver`), any resolution part with worked-out or asserted competence is accepted as the basis, whatever its type and effective date. Since D-360, AuthorityCheck refuses such terms when it is asked (a part that is not designate-editor, or not yet in effect). The record can therefore still contain terms whose basis can never authorise.

## Business consequence
No wrong "authorised" answer is possible: AuthorityCheck applies the checks. But a registrar can record a term that will never work, without being told at recording time.

## Proposed scope (when authorised; may need a Principal decision)
- At recording, refuse a resolution-part basis for an editor term unless the part is designate-editor and in effect on the term's start.
- Whether the same holds for other office kinds (ordinary offices and `Appoint` parts) is a business decision, not assumed here.
- The D-360 question is decided (**D-361**: a designate-editor part names person, series and unit; resolutions are already checked when recorded). Remaining here: check, when a TERM is recorded, that its cited part is designate-editor, in effect on the term's start and names this holder, series and unit.

**Traceability:** D-360 · D-300 · D-358 · PBDIGIT-389.
