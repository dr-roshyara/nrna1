# PBDIGIT-418: PL-13 P3b — Governance's `OrganisationDays` and the two-phase `UnitsAsAt` existence boundary (deferred)

**Status:** PROPOSED · deferred by D-425 and D-426; not in the minimum target (its own status) *(status line normalised by PDGE, 2026-12-14, on the Principal's instruction "fix the status lines now"; the story's own text below is unchanged)*

**Status:** NEW (created 2026-11-27 by Session A) · `PLANNED_NOT_AUTHORISED` · **Deferred by D-425 and D-426**: not part of the minimum target (D-423). It needs its own go. · **Contexts:** Governance (consumer of Organisation's published calendar) · **Kind:** story (split out of PBDIGIT-416)

## Business need
- **Governance acts that depend on an organisation's units** (establish organ, attach unit) must refuse days before the organisation's established existence (D-336, D-371). Without a recorded existence they must refuse with a named reason (D-417, D-419).
- **The minimum journey (Membership → Newsletter → root forum) does not need this** (audit `docs/publicdigit/architecture/reviews/2026-11-27-minimum-target-dependency-audit.md` §6). It protects Governance unit acts, not sending or posting.

## Scope (when authorised; the design is in the accepted PL-13 plan Rev 2.3 §3 P3b, D-420)
- **The port:** Governance `OrganisationDays` (`today`, `existenceStart`) and its adapter over `OrganisationCalendarQuery` (P2) and `GovernanceDays` (P3a).
- **The two-phase `UnitsAsAt`** (D-420): `prepare` before the decision lock, a pure `UnitsView::asAt` inside it; the extended contract test (D-336 (3)); the provenance guard (I-14).
- **The refusals:** `ExistenceNotEstablished`, `BeforeEstablishedExistence`; waiting only when undetermined (D-419).

## Preconditions and warning
- **Build it only together with, or after, the calendar-recording authority (D-416, with S-6, behind DB-4).** Otherwise `EstablishOrgan` and `AttachUnit` refuse everywhere once wired (plan R-6).
- **Until then:** D-336's restriction stays unenforced by the interim adapter, as D-336 (2) documents.

## Done when
- RED → GREEN in a worktree, with independent review, Principal acceptance, merge, and post-merge main-tree verification.
- Guide `developer_guide/governance/25_…`.

**Traceability:** D-336, D-339, D-356, D-371, D-417, D-419, D-420, D-421, D-423, D-425, D-426 · PBDIGIT-416 (parent).
