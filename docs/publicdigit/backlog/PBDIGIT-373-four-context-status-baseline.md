# PBDIGIT-373: Four-context status baseline (Geography, Membership, Forum, Newsletter) and the Geography design gate

**Status:** **DONE 2026-11-16** (discovery item; acceptance met: Q-G-A → D-266, Q-22 → D-267, Q-23 → D-268, recorded; no implementation was in scope) · *history: DELIVERED, awaiting Principal review* · **Context:** cross-context (architecture) · **Kind:** discovery (no code)

## Deliverables

- `docs/publicdigit/architecture/reviews/2026-11-16-four-context-status-baseline.md`: current state (A), four-context status over the ratified map (B), critical-path finding, decisions, roadmap (F).
- `docs/publicdigit/architecture/reviews/2026-11-16-reference-geography-strategic-and-tactical-consolidation.md` §11: G-M2 against the ratified model (C/D: the existing consolidation stands; only the gap analysis is new).
- Guide `developer_guide/architecture/02_four_context_map_and_build_order.md`.

## Main finding

Forum (S5) and Newsletter (S6) depend on Governance S3 (AuthorityCheck by tenure, K-7, T-1) and Organisation S4 (K-4, T-2, T-4). **None of those contracts exists in `app/`** (searched 2026-11-16). The legacy newsletter follows a different model and is not a base for the new one.

## Acceptance

- The Principal answers **Q-G-A** (working order) and **Q-22** (Geography design gate closed); Q-23 optional.
- No implementation in this item.
