# PBDIGIT-360: Platform Owner authority (P-1)

**Status:** OPEN (created 2026-11-16) · **waiting on a Principal decision** · **Context:** Platform (adapter); Reference Geography consumes the existing port · **Kind:** unresolved authority (accepted requirement)
**Found by:** the Reference Geography production-readiness assessment (`docs/publicdigit/architecture/reviews/2026-11-16-reference-geography-production-readiness.md` §3 P-1).

## Requirement (accepted)

D-84: "The platform owner appoints Geography stewards"; D-84a: the platform owner appoints matter reviewers. G-3 acceptance item 3: no production roster-writing authority until the authority is explicitly established.

## Current state

- **Port:** `App\Contexts\ReferenceGeography\Application\Ports\PlatformOwnerAuthority`.
- **Production adapter:** `UnestablishedPlatformOwnerAuthority` refuses everyone (fail-closed; `ProductionWiringTest`).
- **Not established:** who the Platform Owner is, and how that is recorded.

## Update 2026-11-18 (D-311)

The role model is decided: Owner, Administrator, Governance Engineer, hybrid. **Decided by D-313:** the Owner **is** D-84's platform owner, recorded by **option B** below (an append-only Platform record). **Still open:** who the initial Owner is, the bootstrap and its evidence, and succession. Implementation is not authorised yet. See `docs/publicdigit/architecture/reviews/2026-11-18-service-provider-roles-strategic-and-tactical-proposal.md`.

## Update 2026-11-18 (D-316 … D-319)

- Bootstrap by a Principal-signed authorisation, executed by an Administrator (D-316).
- Evidence-based succession and a vacancy-only fallback (D-316).
- Geography eligibility rules (D-317) and disputes (D-318).
- **The port `PlatformOwnerAuthority` becomes three-valued (D-319).**

Still open:
- the initial Owner;
- *(dispute resolution decided: D-324; the security design: D-325)*;
- *(a dispute about the Owner personally: decided, D-326)*;

*(E-5 and E-6 decided 2026-11-18: D-320, D-321.)*
- the security design S-1 … S-5;
- *(O-1 … O-5, O-7 and Owner continuity formally recorded 2026-11-18: D-322, D-323; O-6 deferred.)*

D-318's consequence (an open dispute suspends the affected authority) is confirmed as option A. Not authorised; not Done.

## Options (for the Principal)

- **A:** the Human Arb Chief's Identity person reference set in deployment configuration. Simple; no appointment history.
- **B (recommended):** a small append-only Platform record of the Platform Owner (who, from when, act, evidence; one at a time), bootstrapped once by an administrator command. Audited and reproducible. Needs a central migration, so it **depends on PBDIGIT-359**.
- **C:** a legacy global role. Not recommended (not person-evidenced; legacy tables).

## Scope when decided (test first)

- a Platform adapter implementing the existing port;
- **no change to Reference Geography's domain or application code;**
- tests:
  - only the recorded person passes;
  - an ended appointment no longer passes;
  - everyone else is refused;
  - the production wiring resolves the new adapter.

**Traceability:** D-84, D-84a, D-88, D-89 · G-3 acceptance item 3 · PBDIGIT-346 · PBDIGIT-359.
