# Developer Guide — EKS Engineering Briefing

This area covers the **Engineering Briefing**: the EKS capability that gives an engineering agent, at planning time, the governing knowledge that applies to its task. That knowledge is decisions with verbatim extracts and provenance, by-reference items, conflicts, gaps and the package's own limitations. The briefing never claims authority it does not have.

- **Authority:**
  - DEC-1 §7 (approved);
  - S2 Knowledge Package contract v1 (accepted with conditions, EKS-80, `0f3d8ff48`);
  - S3 commission, decisions D-S3-1 … D-S3-6 (2026-11-27).
- **Backlog:** `docs/knowledgeos/backlog/EKS-81 … EKS-87` (S3.0 … S3.6). Each slice is authorised separately.
- **Code:** `scripts/knowledgeos/governance/engineering_path/` (Python, hexagonal, **product-independent**), with the same layering and guard tests as the engineering-path guides in `developer_guide/engineering_path/`.

> **Status: CALLABLE; INTEGRATED AT L1 (EKS-85, 2026-11-27).** Since S3.2 (EKS-83), `npm run eks:briefing` calls the core. Every **briefing and refusal** is recorded in `engineering/verification/observations/briefing.jsonl` as `event: "prepared"`. A failed output write adds `event: "output_failed"` (exit 2). Calls ending in a usage error, another boundary error (closed stdout, unencodable output, unwritable log) or an unexpected internal error (exit 2 and 3) are not recorded (*corrected by EKS-91 and EKS-93*).
> - **Agents are instructed to use it (L1, since 2026-11-27).** EKS-85 added an instruction to `.claude/CLAUDE.md` and a non-blocking plan-time reminder hook (guide 04). This is an instruction, not enforcement; nothing observes whether a briefing was read.
> - **No package is wired in by default:** the only package so far is the **non-authoritative** Membership pilot, a test fixture (D-S3-3).

| # | Guide | Covers | Story |
|---|-------|--------|-------|
| 01 | [Briefing core](01_briefing_core.md) | The scope request; deterministic scope resolution (contexts, paths through `code_path`, decision references); fail-closed refusals; the package model and reader; what a briefing carries unchanged (extracts, authority, K-1, gaps, dependencies); consumer notices; the Markdown/YAML package adapter | EKS-82 |
| 02 | [`briefing` command and observation](02_cli_and_observation.md) | `npm run eks:briefing`; arguments → `ScopeRequest`; exit codes 0/1/2/3; strict JSON output (NaN, inf, dates, sets, non-string keys described); Markdown; the delivery boundary and the observation record `eks.briefing.observation/v2` (`prepared`, plus `output_failed` when stdout fails; never claims receipt or agent use); **administrator instructions** (npm script, log location, failure signals, disable); **Markdown shows the verification references (`test_refs`), "listed, not run" (EKS-115)**; **Markdown ends with an EKS contribution record (EKS-117)** | EKS-83, EKS-91, EKS-92, EKS-93, EKS-94, EKS-115, EKS-117 |
| 04 | [Agent integration at L1](04_agent_integration.md) | The plan line `Engineering briefing: <id> …` / `skipped — <reason>`; the non-blocking `briefing-reminder` hook (missing, incomplete, unknown id, referenced refusal; always exit 0; `EKS_BRIEFING_HOOK=off`); dry run on the non-authoritative Membership pilot; **administrator instructions**; the **active** `.claude/CLAUDE.md` text (A′) and hook registration (live-verified Write route; ExitPlanMode best effort). No guide 03: reserved for EKS-84 (S3.3); **EKS contribution record copied into plan and handover (EKS-117)** | EKS-85, EKS-117 |
| 05 | [Per-clause provenance and the verbatim check](05_extract_verification.md) | An extract clause may quote the accepted text a decision points to, with its own `file:line@commit`. Every critical clause is checked verbatim against git before a briefing is issued (`EXTRACT_NOT_VERBATIM`, `SOURCE_UNAVAILABLE`; git not runnable → exit 2). Output shows a clause's own source. Motivating case: D-210's direction rule (EKS-108) | EKS-110 |
| 06 | [Pinned sources](06_pinned_sources.md) | One resolution commit per briefing: package and schema read from Git objects at HEAD (resolved once, first), never the working tree; `dirty_inputs` reported, not used; `SOURCE_UNAVAILABLE` for sources outside the repository or absent at the commit; no resolution commit → exit 2; Git hygiene (no inherited `GIT_*`, replacement off) | EKS-118 (G-3 slice 1) |
