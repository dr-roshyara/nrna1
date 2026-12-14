# Pointer: engineering governance automation (outside the product)

**This is a pointer, not an architecture document.** It is placed here on the Principal's instruction (2026-12-14, verbatim: *"yes, add the pointer in architecture folder"*), so that readers of the product architecture can find it.

- **What it points to:** the responsibility map, flow and rules for the automation that keeps PublicDigit's project records: `docs/publicdigit/governance/2026-12-14-engineering-governance-automation-architecture-DRAFT.md` (PD-Architect). Its §3.2 and §3.6 hold the two Mermaid diagrams.
- **Its status:** DRAFT (Rev 1.1). The Principal adopted its responsibility-map framing and required the reverse-direction test; the ruling is recorded as **D-607** (2026-12-14). Final acceptance of the document remains with the Principal after independent review.
- **Why it is not in this folder, and not on `context-map.md`:** the automation is engineering harness **outside** the PublicDigit product. It is **not a fourteenth bounded context** (D-214: 13 contexts). Neither direction depends on the other: the tooling reads no product code or database, and no product code references the tooling.
- **Related:** the Project Change and State Synchronisation Protocol (`docs/publicdigit/governance/`, DRAFT, not in force); PBDIGIT-455, 456 and 452 (separate work items, D-579).

This pointer adds nothing to the product's architecture and decides nothing.
