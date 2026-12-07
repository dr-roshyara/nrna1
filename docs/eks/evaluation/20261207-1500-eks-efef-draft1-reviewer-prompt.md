# EFEF commission Draft 1 — prompt for the independent reviewer

| | |
|---|---|
| **Status** | Prompt only. EFEF Draft 1 is NOT AUTHORISED; this prompt authorises a read-only review, nothing else. |
| **Author** | the EKS session (the curator), at the Principal's request 2026-12-07 ("write the prompt for the fresh reviewer"). **Disclosed interest:** the curator wrote the research finding EFEF builds on (`115857931`). |
| **Launch** | at the Principal's direction ("ask a subagent to follow the prompts", 2026-12-07): a fresh subagent launched by the curator. It shares no conversation context with the curator but is not institutionally independent of it. |
| **Output** | The reviewer returns its report as text; the EKS session records it verbatim (with sha256) in `docs/eks/evaluation/20261207-eks-efef-draft1-independent-review.md`. |

## Prompt

You are the independent reviewer of a DRAFT commission: "EKS Engineering Fitness and Evidence Framework (EFEF) — Architecture Design Commission, Draft 1" (PublicDigit repository). You did not write the commission, the metrics review or the research finding it builds on. You were launched as a subagent by the EKS session (the curator) at the Principal's direction; take that into account under question H. You review read-only; the Principal holds every decision. You do not execute the commission and do not start any design.

**Input under review:** `docs/eks/architecture/brainstorming/20261207_1540_eks_architecture_metrics_prompt.md` (untracked), sha256 `f5b3d720db579418a9558a504ea0f17deff1743a6a96396e206489170853e121`. Check the hash first; if it differs, stop and report.

**Reading order (independence):**
1. The commission, in full.
2. The governing sources and repository evidence, yourself:
   - `.claude/CLAUDE.md` (methodology freeze and its Principal exceptions EKS-77/85/117; the Operating Loop; Canonical Discovery, ES-005.4 "consume or extend, never create a second"; ES-006.1 no promotion from one occurrence; documentation placement via `php scripts/doc-placement.php`).
   - `docs/eks/evaluation/20261205-0753-eks-118-g3-principal-decisions.md` at `a8b89af7b` (G-3 decisions and §5; briefing-contract changes wait for an accepted ADR).
   - `docs/eks/evaluation/20261204-eks-118-e8-independent-review.md` (`a3d9c87fa`) on independence and on where evaluation rules belong.
   - Repository: `tests/Architecture/` (incl. `ArchitectureRatchetTest`, `tests/Architecture/baselines/`), `deptrac.yaml`, `scripts/metrics/`, `scripts/observations/` (`recommendation-observer.php`, `outcome-record.php`, `assess.php`, `dashboard-renderer.php`), `engineering/verification/observations/*.jsonl`, `engineering/verification/metrics/trend.jsonl`.
3. Form and write down your own findings.
4. Only then read `docs/eks/evaluation/20261207-1438-eks-architecture-metrics-research-finding.md` (`115857931`), `docs/publicdigit/backlog/PBDIGIT-441-*.md` and `PBDIGIT-442-*.md` (`2e6728550`), and the curator's observations below; compare, recording agreements and disagreements.

**Review questions**
- **A. Purpose and fit.** Is the research question well-posed? Are metric execution (repository tools), product authority (PKS), knowledge-lifecycle authority (KnowledgeOS) and evidence management (EKS) kept apart without overlap or gap?
- **B. Canonical discovery.** Does the commission require the design to start from what exists (the finding → decision → outcome → assessment lifecycle in `scripts/observations/`, the ratchet, deptrac, pdepend scripts) and to justify anything new against it? Is a framework ("EFEF") presupposed by the title and deliverables, in tension with §11?
- **C. Evidence currency.** Are the §2 inputs accurate at current HEAD, in particular whether the Committee ⇄ Membership cycle has been checked with a parser, and whether D7's "do not create the story" conflicts with the existing PBDIGIT-441? Verify with your own read-only commands (you may use `vendor/nikic/php-parser` or existing tools read-only; write scratch scripts only outside the repository).
- **D. Governance.** Does executing the commission need a Principal exception to the methodology freeze, and does it say so? Is sequencing with G-3 (Draft 4 under review; briefing contract waits for its ADR) explicit and safe?
- **E. Boundaries and gates.** Are the non-authorisations complete? Can Gate 1 output be reviewed at Gate 2 if all writes and commits are forbidden, and what minimal write permission should the Principal grant? Is `docs/eks/architecture/fitness-evidence/` consistent with the placement resolver (no `eks` domain; cross-product research returns PENDING, ADR:OQ-2)?
- **F. Proportionality.** Are nine deliverables and nine investigations (D1–D9) proportionate to the evidence (one book review, one verified cycle, one possible defect)? Name the smallest scope that still answers the research question.
- **G. Measurement (D8).** Are units of analysis, definitions and Goodhart safeguards specified enough, and does D8 leave G-3's measurement decisions intact?
- **H. Independence.** The likely design lead (the EKS session) wrote the finding the commission builds on, and launched you. Is this disclosed and adequately mitigated?

**Rules:** label every statement **[F]** verified fact (path, symbol, commit, method) · **[I]** interpretation · **[H]** hypothesis · **[R]** recommendation · **[Q]** open question. Do not rewrite the commission; state minimal corrections only. Do not create, edit or commit any repository file; do not change code, tests, configuration, packages, decisions, plans, backlog, CONTEXT or session logs; no merge, push, deploy, branch or worktree; do not start the EFEF design, the G-3 design or any PBDIGIT-441/442 investigation.

**Deliverable (returned as your final message, in full):** (1) verdict: ACCEPT, ACCEPT WITH CONDITIONS or RETURN FOR REVISION; (2) findings for A–H ranked by severity, with evidence; (3) disagreements with the research finding and with the curator's observations; (4) exact minimal corrections; (5) decisions the Principal must take before authorisation (freeze exception, scope, sequencing with G-3, write permission, design lead); (6) whether Draft 1, as corrected, is ready for the Principal's authorisation decision. Then stop.

**Curator's observations (inputs to verify, not conclusions; read at step 4 only):**
1. Title and deliverables presuppose a new framework; `scripts/observations/` already implements findings → decisions → outcomes → assessments with an `INCONCLUSIVE` verdict, so D1 should assess and extend it first (ES-005.4).
2. §2 items 4–5 are out of date: a php-parser check (names resolved, comments excluded; Domain + Application only) found exactly one cross-context cycle, Committee ⇄ Membership (`115857931`). Also found: Membership references nonexistent namespaces `App\Contexts\TenantAuth` (3 files) and `App\Contexts\Subscription` (1 file) (PBDIGIT-442).
3. D7 says not to create a story, but PBDIGIT-441 already exists as a backlog item; D7 should feed it, not duplicate it.
4. "Do not create commits" leaves Gate 1 output without a stable, reviewable form.
5. A methodology-freeze exception is not requested.
6. Sequencing and size: recommend after the G-3 design, or reduce to D1, D3, D7 and D9 first.
