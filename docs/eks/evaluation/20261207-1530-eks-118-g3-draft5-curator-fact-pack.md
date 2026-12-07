# EKS-118 G-3 — curator's fact pack for Draft 5 (facts only; not a draft, not a judgement)

| | |
|---|---|
| **Purpose** | The facts the Draft 5 author needs from the repository, verified at HEAD `8234e468d` (2026-12-07). Supplied under the G-3 decision record's Authorship rule ("the curator supplies facts only on request"). |
| **Author** | the EKS session (the curator). It writes no commission text, chooses no wording and answers none of Q-1…Q-7. |
| **Not** | Draft 5; a correction of Draft 4; a Principal decision. |

## 1. Sources and identities
| Item | Path | Commit / hash |
|---|---|---|
| Draft 4 (predecessor) | `docs/eks/architecture/brainstorming/20261207_1529_chatgpt_review.md` (untracked; Draft 4 is lines 52–352) | sha256 `811608ee589990fb4013d3ac281b94a986d8fa4e13a16a7a4bf127e79320fd92` |
| Governing review (C-1…C-16, Q-1…Q-7) | `docs/eks/evaluation/20261207-eks-118-g3-draft4-independent-review.md` ("Governing report"; the annex is superseded) | `eff392878` |
| Decision record | `docs/eks/evaluation/20261205-0753-eks-118-g3-principal-decisions.md` | `a8b89af7b` (unchanged at HEAD) |
| E-8 review | `docs/eks/evaluation/20261204-eks-118-e8-independent-review.md` | `a3d9c87fa` |
| G-3 diagnosis | `docs/eks/evaluation/20261204-0809-eks-118-g3-selection-diagnosis.md` | — |
| Organisation decision record (D-rows) | `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md` | owner: Session A |

## 2. Membership governance (quoted in substance, with line numbers in the decision record)
- **D-411** (l.2531): Rev 4 of the first-working-journey plan accepted as the single Phase 1 master execution plan; "Every slice still needs its own plan and go."
- **D-423** (l.2610): minimum target **Membership → Newsletter → a root-level knowledge-sharing Forum**; amends D-411's exclusion of the Forum (root-level only) and D-351's order; "This decision authorises no implementation."
- **D-442** (l.2748): order **GB-4 → S-3 → S-6e → S-5 → MEM-12 → S-7**; each keeps its own gate, plan, test-first build, review and acceptance.
- **D-491** (l.3042): MEM-12 plan Rev 2.4 (`ddbbabe4b`) approved; "**M-1 is NOT authorised:** it waits until S-5 Steps 5–9 are completed and accepted (D-442 Q-N1)".
- **D-503** (l.3116, latest row): S-5 Step 5 **slice 5.3 CLOSED**; slice 5.4 not authorised. Next free: D-504.

## 3. Session A charter (`.claude/CONTEXT-publicdigit.md` l.12–34; Principal, 2026-12-03)
- Scope: the D-411 plan as amended by D-423; order "S-5 to completion (PBDIGIT-433) → MEM-12 → S-7 (Newsletter R1) → the root-level Forum → Phase 5".
- **Out of scope:** "KnowledgeOS, EKS or methodology work" (and others).
- "**Other prompts are not acted on**" … "Scope is not authorisation. Every slice still needs its own plan and go."

## 4. Briefing code facts relevant to C-1 and C-14 terms
- `scripts/knowledgeos/governance/engineering_path/domain/briefing.py`: each item carries `critical: bool` (l.182); `criticality_depends_on` holds conditional criticality (l.212); `by_reference_items` are the items that are **not** critical (l.236–237). DEC-1 §7.2: deterministic, the task text is never interpreted (l.1–7).

## 5. Repository and placement facts (for Q-5)
- `docs/eks/architecture/g3/` does not exist.
- `php scripts/doc-placement.php --list` knows the domains `publicdigit`, `knowledgeos`, `pks`; no `eks`. `--scope=cross-product --maturity=research` → **PENDING (ADR:OQ-2)**.
- Branch `election-flow-updated`; working tree holds many other sessions' uncommitted changes. Each commit appends one line to `engineering/verification/observations/test-presence.jsonl` (a commit hook; that file is itself uncommitted).
- Nothing is pushed.

## 6. Prior launches and authorship (for F, Q-1, Q-6, Q-7)
- The Draft 4 review was performed by a subagent **launched by the curator at the Principal's direction**, not opened by the Principal (prompt `87517c347`, Part C `bd8ca8126`). The Draft 1 EFEF review likewise (`ac4dd55af`).
- Report locations in `docs/eks/evaluation/` were chosen by the curator; no Principal act confirms them (review Q-7).

*Traceability:* EKS-118, G-3. No commission text, package, decision or code changed by this file.

## Correction (2026-12-07, re-verification at HEAD `25bfa7b46`)
§2's last bullet was **wrong when written**: D-503 was not the latest row. **D-504** (l.3122; commit `5a07567f4`, 2026-12-07 15:47 +0100, already an ancestor of `8234e468d`) records the Principal's **GO for S-5 Step 5 slice 5.4: "Slice 5.4 ONLY is AUTHORISED", test-first** (plan Rev 1.4.1 §C.1, §C.5, §G, §H 5.4), with two plan gaps settled (G-1, G-2). Next free: **D-505**. Slices 5.5–5.9 and MEM-12 M-1 remain unauthorised (D-491 gate unchanged). **Cause:** the curator searched for D-503 by name and relied on the session log instead of reading the record's last rows.
All other facts re-verified unchanged between `8234e468d` and `25bfa7b46` (decision record, E-8, diagnosis, `briefing.py`, `.claude/CONTEXT-publicdigit.md`: no diff); Draft 4 baseline at `d420ba36e` still hashes `811608ee…fd92`.
