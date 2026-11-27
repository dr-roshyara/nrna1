# Developer Guide — EKS Engineering Briefing

This area covers the **Engineering Briefing**: the EKS capability that gives an engineering agent, at planning time, the governing knowledge that applies to its task. That knowledge is decisions with verbatim extracts and provenance, by-reference items, conflicts, gaps and the package's own limitations. The briefing never claims authority it does not have.

- **Authority:**
  - DEC-1 §7 (approved);
  - S2 Knowledge Package contract v1 (accepted with conditions, EKS-80, `0f3d8ff48`);
  - S3 commission, decisions D-S3-1 … D-S3-6 (2026-11-27).
- **Backlog:** `docs/knowledgeos/backlog/EKS-81 … EKS-87` (S3.0 … S3.6). Each slice is authorised separately.
- **Code:** `scripts/knowledgeos/governance/engineering_path/` (Python, hexagonal, **product-independent**), with the same layering and guard tests as the engineering-path guides in `developer_guide/engineering_path/`.

> **Status: NOT WIRED.** Since S3.1, the briefing core exists and is tested. Nothing calls it yet:
> - the CLI is S3.2;
> - agent integration is S3.4, which needs separate authorisation.
>
> The only package it has been run against is the **non-authoritative** Membership pilot (a test fixture, D-S3-3).

| # | Guide | Covers | Story |
|---|-------|--------|-------|
| 01 | [Briefing core](01_briefing_core.md) | The scope request; deterministic scope resolution (contexts, paths through `code_path`, decision references); fail-closed refusals; the package model and reader; what a briefing carries unchanged (extracts, authority, K-1, gaps, dependencies); consumer notices; the Markdown/YAML package adapter | EKS-82 |
