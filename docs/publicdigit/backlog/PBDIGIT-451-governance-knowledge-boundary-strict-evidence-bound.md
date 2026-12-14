# PBDIGIT-451 — Governance: a strict upper bound on the evidence read after the knowledge-boundary close (backlog; NOT PLANNED, NOT AUTHORISED)

**Status:** PROPOSED · needs a Principal decision before any planning (its own status) *(status line normalised by PDGE, 2026-12-14, on the Principal's instruction "fix the status lines now"; the story's own text below is unchanged)*

- **Status:** backlog. Created 2026-12-11 by Session A from the PBDIGIT-450 plan Rev 1.2, §4.2a and Q-450-7 (b). Needs a Principal decision before any planning.
- **Finding (verified in code at `48f18afc8`):**
  - `KnowledgeBoundaryQuery::asKnownNow` closes, then reads `governanceClosedThrough`. The guarantee is **completeness**: nothing at or before the question's moment can still be recorded.
  - The evidence reads that follow are separate statements outside any transaction (`PostgresGovernanceKnowledge::closeThenRead` refuses an open transaction) and filter by organisation and id or kind only.
  - `gov_resolutions` has no recording-time column.
  - So an answer stamped `closedThrough = X` may include evidence recorded after X, in the window between the close and the read. This holds for K-5 (`FunctionalOfficeAuthorityCheck`), K-7, T-1 and every Governance query.
- **Why it matters:** an authority answer could rest on evidence recorded after its stated knowledge point. That is an audit-precision issue, not a revocation: D-357 keeps no history, and consumers store the answers they act on.
- **Possible directions (for a plan, not decided):**
  1. **No migration (recommended first; PBDIGIT-450 Q-450-7 (c)):** after its evidence reads, every closing query re-reads the decision-log head. If `last_recorded_at` is later than `closedThrough`, it answers Unknown or refused (`knowledge-moved-during-read`). This is sound under READ COMMITTED because a recording updates the head in the same transaction as its aggregates (`PostgresGovernanceStore.php:228-262`, inside `transaction()` at `:270` or `decide()` at `:151`). Newsletter R1 applies it in G-1a/G-1c; this story would apply it to K-5, K-7 and T-1.
  2. A recording time or decision-log sequence per resolution and part (**a migration**), with reads filtered by `≤ closedThrough`. *(No join through the decision log is possible today: no column links a resolution to its log entry.)*
  3. Read within one snapshot transaction together with the close. This conflicts with `closeThenRead`'s outside-transaction rule (the NOWAIT closing step), so it needs a design.
  4. Accept and document as the Governance-wide semantics.
- **Constraint:** a bound must apply at the **closer** — the query that closes once — so it covers every Governance read of that answer. Bounding one evaluation's reads alone would make a single-close composition mix bounded and unbounded reads. A closer-level head re-check in G-1a/G-1c (Q-450-7 (c)) satisfies this for those answers; this story extends it to every other closer (K-5, K-7, T-1). Organisation's reads are outside the Governance decision log in either case.
- **Origin:** `docs/plans/20261211-1549-pbdigit450-governance-newsletter-series-establishment-plan.md` §4.2a, Q-450-7 (Rev 1.3; the independent review of Rev 1.2, R12-2).
