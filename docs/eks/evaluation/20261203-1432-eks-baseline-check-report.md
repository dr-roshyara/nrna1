# EKS baseline check against HEAD and all 8 checkouts (2026-12-03)

| Field | Value |
|---|---|
| **Status** | **Delivered; awaiting independent review.** Not accepted. Saved at the Principal's instruction "save the report" (2026-12-03). |
| **Author** | the EKS gap-review session of 2026-12-03 (the same session that, acting as GE, drafted the commission it executes — so it cannot review this report). |
| **Commission** | the Principal's paste "EKS Principal DDD Architect session: take over the existing baseline and check it" (steps 1–5), 2026-12-03. |
| **Scope document** | `docs/eks/architecture/brainstorming/20261203-1411-eks-pks-knowledgeos-gap-session-scope.md` |
| **Structure** | Part I is the report **as delivered in conversation** (wording unchanged; formatting only). Part II holds the **later corrections C-1 … C-5**, kept separate so the original claims stay reviewable. |
| **Baseline checked** | `20261130-eks-operational-effectiveness-review.md` (RC-A … RC-I) · `20261201-0632-eks-gap-consolidation-and-developer-value-assessment.md` (GR-01 … GR-26) · `20261201-0639-eks-principal-decision-briefing.md` · `20261201-eks-self-engineering-commission-principal-decisions.md` |

---

# Part I — the report as delivered

**Bottom line:** the baseline from 2026-11-30 and 2026-12-01 mostly still holds. But it is wrong in one important way: **the three "closed" audit items RC-A, RC-C and RC-H are fixed only in the main checkout.** Product work runs in 7 worktrees, and none of those branches contains the fixes (EKS-113, EKS-115, EKS-117). *(See C-1 and C-5.)*

## Start-up and how this session relates to the others

- **Session start-up:** `session-bootstrap.php` returned **UNRESOLVED**. No governed lane is registered for this session, so it stayed read-only as CLAUDE.md requires. A lane record for the GE lane (`EKS-SELF-ENG-001`) exists, but that lane is closed and its record is git-ignored (`.gitignore:33`).
- **Relation to the active EKS lane:** a checking session alongside that lane; it owns nothing in it.
  - **EKS-118:** not touched. Correction to the commission: E-3 is under way, 10 of 40 rows decided, 30 PENDING, K-1 carried (`20261202-eks-118-e3-selection-review-record.md:343`).
  - **O-1:** not appended (the Principal: don't touch O-1).
- **Independence:** this session wrote the commission while acting as GE; a fresh reviewer must review this report.

## (A) Differences from the baseline

| Item | Baseline said | Verdict | Evidence |
|---|---|---|---|
| **RC-A** classifier under-tiers directories | closed (EKS-113) | **Closed in main only** | `classify app/Services/Voting`: main refuses; `nrna1-s5` and `nrna1-pbdigit429` return **R1** (rule: R3). No worktree branch contains EKS-113 (merge-base check). |
| **RC-C** Markdown briefing drops verification references | closed (EKS-115) | **Closed in main only** | same briefing: main 2 verification-reference mentions; `nrna1-s5` 0. |
| **RC-H** EKS contribution not visible to the human | closed (EKS-117) | **Closed in main only** | contribution record: main 1, `nrna1-s5` 0. The L1 line is missing from `.claude/CLAUDE.md` in `s5` and `s6e`. |
| RC-B LCOM4 delivery | "decision in progress" | **Changed** | EKS-101: proposal delivered, independently verified ACCEPT WITH CHANGES, awaiting the Principal since **2026-11-29**. Backlog index still says IN PROGRESS. |
| RC-D knowledge supply | one package | **Changed** | an Organisation candidate package (status *discovery*) now exists next to the Membership pilot. The coverage gap holds. |
| RC-E hooks bound to the main checkout | open | **Still holds** | hooks still resolve paths with `getcwd()`: `discipline-gate-reminder.sh:39`, `ddd-principles-reminder.sh:40`, `context-route-reminder.sh:33` and others. |
| RC-F mechanisms with no consumer | open | **Still holds** | `commit_rule/adapters/git/commit_msg_hook.py` exists; `.husky/` has no `commit-msg` hook. |
| RC-G gates run only on push | 217 unpushed | **Still holds, worse** | `ahead 715` on `election-flow-updated`. *(See C-2.)* |
| RC-I no consumption records | open | **Still holds** | only the briefing adapters write a log; `classify` writes none. |
| EKS-119 hook in worktrees | "propagated to all 7" | **Still holds** | by copy commits (e.g. `e97f3612d`), not merge. All 7 worktrees run the pre-EKS-120 file (sha `c226…`), matching "EKS-120 not propagated". |
| GR-10 / EKS-100 | 0 of 10, authorised | **Still holds** | record unchanged since 2026-11-30 (`c61e831a3`). |
| P-1 SessionStart injection | open | **Closed** | EKS-119 ACCEPTED (2026-12-01). |
| P-2 EKS-99 Q1 | open | **Closed** | EKS-99 file: "GROUP A DECIDED BY THE PRINCIPAL" (2026-12-01) → EKS-118. |

**Conflicting records (to fix, not to decide):**
- backlog index row EKS-99 (`docs/knowledgeos/backlog/00_index.md:92`): "RETURN FOR REVISION; awaiting the Principal" vs the file: decided.
- backlog index row EKS-101 (`00_index.md:94`): IN PROGRESS vs the file: awaiting the Principal.

## (B) New or reclassified gaps

- **G-NEW-1 (rated high; see C-5): accepted EKS fixes never reach the worktrees.** Each worktree runs its own branch's scripts. EKS-119 reached them only by manual copy commits. Root cause: no rule for how EKS/platform tooling reaches product branches, and acceptance does not check where a fix is in effect. Distinct from RC-E (*where* hooks look vs *which version* runs). Proposed: every acceptance record states which checkouts carry the fix.
- **GR-07 (RC-E)** reclassified as part of a wider "worktree reach" problem.
- **GR-09 (RC-G):** 217 → 715 unpushed in 3 days: backup and handover exposure, not only gate timing.
- **G-NEW-2 (low):** stale backlog index rows (EKS-99, EKS-101).
- **G-NEW-3 (low):** EKS architecture work has no governed lane (bootstrap UNRESOLVED); links to GE-1 Q4.

## (C) Principal decisions still open (recommendations, not decisions)

| Decision | Recommendation | Reason |
|---|---|---|
| G-NEW-1 | a small R1 story to bring EKS-113/115/117/120 into the worktrees by a recorded method the Principal chooses; add "where the fix is in effect" to acceptance | moving code onto product branches is a PublicDigit-lane act |
| P-3 | (b) channel 2 first, then (a) the EKS-100 task-selection proposal rev 2 | EKS-100 is the only outcome measure |
| P-4 | park all five RC-F mechanisms; remove none for now | keeps the choice open |
| P-5 | (a) TD-2 design + RED list **after** G-NEW-1; then (b) EKS-106 | a worktree test needs current tooling |
| P-6 | defer | nothing depends on it |
| P-7 | keep the GR index inside the report | avoids a third status record |
| P-8 | largely covered by D-SE-3 and Q4; decide only plain documents | avoids a second review rule |
| GE-1 Q2 | yes, deny by default | safe default |
| GE-1 Q3 | no further lane until G-NEW-1 and P-3 | no evidence of need |
| GE-1 Q4 | yes, keep lane registrations in git | they are git-ignored; G-NEW-3 |
| EKS-101 | authorise LV-1 … LV-3, then decide its P-1 … P-6 | verified, waiting since 2026-11-29 |
| K-1 | keep carrying it through EKS-118 E-3 | product authority act; not blocking |

## Disclosures (as delivered)

- Two probe briefings (main, `nrna1-s5`) each added one entry to that checkout's git-ignored `engineering/verification/observations/briefing.jsonl`. **Exclude them** from any EKS-100 / RC-I count (main: one entry on 2026-12-03 late morning; `nrna1-s5`: its only entry).
- Not checked: EKS-106/107 coverage; GR-12 … GR-26 beyond reading; `kos-v11-ddd` beyond merge-base and hook checks.

---

# Part II — corrections made after delivery (same author; for the reviewer)

| # | Original claim | What the repository shows | Effect |
|---|---|---|---|
| **C-1** | "Product work runs in 7 worktrees" | `kos-v11-ddd-refinement` is a KnowledgeOS branch. **Six** worktrees are PublicDigit branches; the eighth checkout is the main one (`election-flow-updated`). | overstated; G-NEW-1 must list carrying vs intentionally excluded worktrees |
| **C-2** | RC-G: 715 unpushed | 721 at the next check; **748 commits on no remote** at 2026-12-03 12:15 (+26 modified, 25 untracked files). `origin/election-flow-updated` tip `e56812062` (2026-11-29). | holds and grows; the reviewer should record its own figure with time and HEAD |
| **C-3** | (missed) | the six PublicDigit worktree branches have **no upstream**; local-only commits at 12:15: s5 194, s6e 65, pbdigit429 47, s5-r7 2, gb4 1, s3 1 | a larger backup exposure than RC-G as written |
| **C-4** | EKS-118 "10 of 40 decided" | consistent: 5 after Batch 1 (record line 154), 10 after Batches 1+2 (line 343) | no contradiction |
| **C-5** | G-NEW-1 rated **high** | product plans (with their classify and briefing runs) are written in the **main checkout**; no plan was added on any worktree branch. G-NEW-1 therefore affects edit/commit-time hooks, the EKS-117 L1 line and any classify run inside a worktree — **not plan-time knowledge** | downgrade to **medium** for the briefing chain; see the Phase 0 ledger |

## Traceability

- Follow-up: `docs/eks/evaluation/20261203-1432-eks-phase0-ledger-and-e1-experiment-design.md`.
- Review commission draft: in conversation (ChatGPT's draft + GE fixes A-5); not yet saved or launched.
