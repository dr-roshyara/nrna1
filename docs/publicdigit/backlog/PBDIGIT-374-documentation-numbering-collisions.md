# PBDIGIT-374: Documentation numbering collisions (guide 38 twice; story ID PBDIGIT-355 twice)

**Status:** OPEN (found 2026-11-16 by Session A during PBDIGIT-373) · **Context:** documentation · **Kind:** hygiene · **Severity:** low

## Findings

- `developer_guide/reference_geography/` has two guides numbered 38: `38_g_m2_read_routes_and_frontend_contract.md` and `38_production_prerequisites_and_next_safe_point.md`. Both are indexed.
- `docs/publicdigit/backlog/` has two stories with ID PBDIGIT-355: `…-decision-creation-guard-misses-s2-facts.md` and `…-frontend-m1-reference-geography-explorer.md`.

## Why not fixed now

Handovers, commits and other documents cite these names and IDs. Renaming would break those references; a fix needs a decision on which one keeps the number.

## Acceptance

- One number per guide and one ID per story, with every reference updated, **or** a recorded decision to keep them with a disambiguating note.
