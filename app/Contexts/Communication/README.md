# Communication (bounded context)

**Status:** skeleton only (PBDIGIT-446, slice C-0; D-548). No domain, application or infrastructure code yet; C-1 and later need their own GO.

**Owns:** newsletter series (a local operational record keyed by seriesRef), issues, send snapshots (no address), delivery records and per-series opt-outs.

**Will consume (intended; none admitted yet), only through Communication-owned ports implemented by adapters in `Infrastructure/`:**
- Organisation: `MembersOfScopeAsAt` (K-4), `OrganisationCalendarQuery` (`localDateAt`; `now()` after O-1), `PersonContactQuery` (the contact, read at delivery) — each admitted in C-2 after its A-3 listing;
- Governance: primitive-typed published entries for K-5 (`sendNewsletter`) and K-7, and the authority answer(s) for series operations, after G-1.

**Never:** a Membership type or table, the login-address model or table, or the legacy newsletter's service, models or tables. The exact lists live in `tests/Architecture/Support/CommunicationDependencyScan.php` (the inventory, the tables, the Domain function allowlist) and `tests/Architecture/CommunicationBoundaryTest.php` (the consumer allowlist, empty in C-1); the scan reads every file here (this one included), so they are not repeated in this folder. Another context's type may appear only in `Infrastructure/`, and only if it is in the consumer allowlist and in `published-language.json` (Shared excepted). Since C-1a (guide `developer_guide/communication/02_c1a_name_resolving_guard.md`).

**Decisions:** `docs/publicdigit/adr/ADR_20261210_1200_Communication_Context_And_Newsletter_R1_Boundaries.md`; plan `docs/plans/20261210-0815-s7-newsletter-r1-plan.md` Rev 2.4.1.
