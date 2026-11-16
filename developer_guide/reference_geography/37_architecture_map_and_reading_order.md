# 37: Reference Geography: architecture map and reading order (2026-11-16)

**What this is:** a guide to the existing design and code, so a developer knows **where the truth is** before changing anything. It adds no design. The consolidation it summarises: `docs/publicdigit/architecture/reviews/2026-11-16-reference-geography-strategic-and-tactical-consolidation.md`.

## Read in this order

1. **Business and boundaries:**
   - the consolidation §1–§2 (purpose; what Geography does **not** own: streets D-83, organisation areas D-82, committees and placement D-147);
   - the decisions D-82 … D-93 and D-224 … D-232 in `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md`.
2. **The governing design:** v3.11 (`docs/publicdigit/architecture/reviews/2026-11-09-reference-geography-tactical-design-baseline-v3.11.md`, ratified D-93). Where it differs from the next document, **v3.11 governs**.
3. **The implementation map:** the standalone tactical completion (`…/2026-11-13-reference-geography-standalone-tactical-completion.md`, D-226), §3 maps every v3.11 element to a class.
4. **The slice guides 01 … 36** in this folder: one per implemented step.
5. **The discovery package index** (consolidation §10, 2026-11-16): every strategic and tactical item with its source and status (existing, ratified, open, missing, blocked); actors and authority; address vs unit vs placement (D-79, D-81, D-83, D-114); integration needs (Organisation K-9 later; frontend G-M2 read routes); the open decisions P-1, P-3, G-M2.

## Where things live

| Layer | Path | Rule |
|---|---|---|
| Domain (pure PHP, no clock) | `app/Contexts/ReferenceGeography/Domain/` | aggregates `Revision`, `StewardRoster`, `Candidate`, `Objection`; claims are insert-only |
| Application (ports, DTOs) | `app/Contexts/ReferenceGeography/Application/` (+ `Ports/`) | `PublishRevision` is the **only** write path to published knowledge |
| Infrastructure (PostgreSQL, central) | `app/Contexts/ReferenceGeography/Infrastructure/` | `refgeo_*` tables; guard triggers; one publication lock |
| HTTP (read-only explorer) | `app/Http/Controllers/ReferenceGeography/` (`GeographyExplorerController`, `ExplorerPageData`); routes `routes/reference-geography.php` | published read model only (PBDIGIT-355). *Corrected 2026-11-16: an earlier version of this guide named a non-existent `app/Contexts/ReferenceGeography/Http/` folder.* |
| Legacy (do not touch) | `app/Contexts/Geography/` | 15 readers; cutover is Organisation integration, a later release |

## Guards that must stay green

- **Architecture:** `ReferenceGeographyDomainPurity`, `ReferenceGeographyNoBypass`, and the import bans on the legacy, Organisation, Membership, Governance and Identity internals.
- **Tests:** the Geography unit suite and the PostgreSQL concurrency matrix (guide 19).

## G-M2 read capability (implemented 2026-11-16; guide 38)

**G-M2** (PBDIGIT-369; D-263 … D-265): search, publication history, publication detail with approval status, and a place's publications (`publicationsConcerning`, D-264).
- **Contract:** `docs/publicdigit/architecture/reviews/2026-11-16-reference-geography-g-m2-read-contract-proposal.md`.
- **Same conventions as M1:** Inertia GET pages, knowledge pinned by `{position}`, `?date=`, published types only.

## Before you build anything

- **Production publication is fail-closed** until three things exist:
  - the **Platform Owner** authority (P-1);
  - an **enforced migration-approval** control (P-2);
  - **licensed source data** (P-3).

  See the consolidation §7.
- **A new consumer of the feed** must prove that its checkpoint is stored atomically with its effect (G-6c condition C3).

**Traceability:** PBDIGIT-346 · D-93 · D-226 · consolidation 2026-11-16.
