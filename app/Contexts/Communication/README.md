# Communication (bounded context)

**Status:** skeleton only (PBDIGIT-446, slice C-0; D-548). No domain, application or infrastructure code yet; C-1 and later need their own GO.

**Owns:** newsletter series (a local operational record keyed by seriesRef), issues, send snapshots (no address), delivery records and per-series opt-outs.

**Consumes, only through Communication-owned ports implemented by adapters in `Infrastructure/`:**
- Organisation: `MembersOfScopeAsAt` (K-4), `OrganisationCalendarQuery` (`localDateAt`; `now()` after O-1), `PersonContactQuery` (the contact, read at delivery);
- Governance: primitive-typed published entries for K-5 (`sendNewsletter`) and K-7, and the authority answer(s) for series operations, after G-1.

**Never:** a Membership type or table, the login-address model or table, or the legacy newsletter's service, models or tables. The exact list lives in `tests/Architecture/CommunicationBoundaryTest.php`, which scans every file here (this one included), so it is not repeated in this folder. Outside `Infrastructure/`, no file imports another context (Shared excepted).

**Decisions:** `docs/publicdigit/adr/ADR_20261210_1200_Communication_Context_And_Newsletter_R1_Boundaries.md`; plan `docs/plans/20261210-0815-s7-newsletter-r1-plan.md` Rev 2.4.1.
