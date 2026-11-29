# EKS architecture evidence supplement (from the R-series)

| Field | Value |
|---|---|
| Kind | **Research evidence supplement. Not an architecture decision, discovery, context map or plan.** Decides nothing; changes nothing in DEC-1, Phase-02, rules or code |
| Prepared | 2026-11-29, by the RPA (Claude Code, Opus 5.5), at the Principal's instruction |
| Independence | **Not independent.** The same model family wrote the governed reports. What differs is the method: findings came from corpus study and were re-measured in the repository today |
| Compared with | [1730] foundational DDD discovery · [1800] requirements and DDD validation · [1830] implementation reality · [DEC-1] rev. 3, approved 2026-11-27 (all in `docs/eks/architecture/brainstorming/`), and [1700] for BC-7 |
| Routing | To the governed EKS track, for consideration within DEC-1's sequence (S1 → S2). Whether anything becomes a backlog item, risk or commission input is that track's decision |

**Decision status (from DEC-1):** D-2 is decided (P-3 and Amendment A: EKS product-independent). D-3 is decided (P-2: keep Phase-02, amend, not re-baseline; "Phase-02 details may still need amendment"). D-1 is partly decided: EKS and PKS are placed; **KnowledgeOS remains open** (§6, §18 Q5).

## Findings

| # | Finding (verified 2026-11-29) | Repository locator | R record | Coverage in governed reports | Bears on |
|---|---|---|---|---|---|
| **F1** | **The governance records are outside Git.** The work items and grants (BC-7's records) are gitignored, so they get no history, review or recovery through the repository. Whether another backup exists was not checked | `.gitignore` L26, L33 (`.claude/runtime/`); `.claude/runtime/workflow/*.json` (22 work items, 144 grants) | R0188 | **missing** (no mention in [1730], [1800], [1830], DEC-1; [1700] names "workflow records" without location) | FR-7 (verdicts with executable provenance); D-3 (a Phase-02 amendment candidate for BC-7 persistence); possibly a seventh root cause beside RC-1…6 |
| **F2** | **Authority records carry no time.** 2 of 274 transitions have a date (2 of 218 on 2026-08-21: none of the 56 since is dated); no grant has a validity, delegation or owner field. *What was authorised at time T?* cannot be answered | `.claude/runtime/workflow/*.json` (fields of grants and transitions) | R0188, R0203 | **missing** | FR-7, FR-12 (learn from outcomes needs dated outcomes); D-3 amendment candidate |
| **F3** | **Grant status does not follow work.** 142 AUTHORIZED, 1 REVOKED, 1 CONSUMED; 109 of the 110 grants on work items that reached COMPLETE still read AUTHORIZED. The meaning of the statuses is not established, so no transition is proposed here | same records; `.claude/scripts/workflow-state.php` (`GRANT_STATES`, L38) | R0188 | **missing** | D-3 (BC-7 authority semantics, if Phase-02 is amended) |
| **F4** | **BC-7 lives in the agent runtime folder.** The workflow engine (BC-7's mechanism) and its records sit under `.claude/`, which the platform's own descriptions treat as agent configuration | `.claude/scripts/workflow-state.php`; `.claude/runtime/` | R0098, R0187, R0191 | **partial** ([1700] maps BC-7 to "workflow records"; [1830] places `.claude/scripts/inject-context.sh` in BC-2; the location question is not raised) | D-2 (a product-independent capability housed in one tool's folder); D-1 anchoring |
| **F5** | **Several "cross-system" agreements share one origin.** `Verdict.php` (EKS code) states that it implements PKS's AD-1 (AP-8, AP-1); the same engine is counted for EKS and AIP. Agreement among EKS, PKS and AIP is consistency within one lineage, not independent convergence | `scripts/lib/EngineeringKnowledge/Shared/Domain/Verdict.php` L8–L17; AD-1 in `docs/knowledge_tranfer/20260729_1812_pks_progress.md` L11, L250 | R0203 | **missing** (none of the four discusses independence of evidence) | D-1 / §18 Q5 (KnowledgeOS's position: a kernel cannot be inferred from this agreement) |
| — | The observation runtime's learning loop ran once (10 recommendations, 1 outcome, 1 assessment, all 2026-08-04) | `engineering/verification/observations/*.jsonl` | R0191 | **covered** (RC-6 "1 outcome recorded"; [1830] "persist and deliver") | adds counts only; no new implication |

## Decision relevance

- **D-1:** F5 supports keeping KnowledgeOS **open**: agreement among the three systems is not evidence for a shared kernel. F4 is a question for anchoring BC-7.
- **D-2:** no challenge to the decision. F4 adds a placement risk: the capability declared product-independent depends on a Claude-specific folder.
- **D-3:** no challenge to "amend, not re-baseline". F1–F3 are **amendment candidates** for BC-7 (persistence, time, grant lifecycle), each to be decided only after its semantics are defined.
- **DEC-1 sequence:** nothing here requires interrupting S1 → S2.

## Non-goals

No new context map · no re-baseline · no reopening of DEC-1 · no new discovery or plan · no rule change · no implementation · no claim of independent verification.
