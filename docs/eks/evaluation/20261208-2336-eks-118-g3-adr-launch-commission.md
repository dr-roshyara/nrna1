# EKS-118 G-3 — ADR launch commission (as issued)

| | |
|---|---|
| **Principal decision** | 2026-12-08, the Principal's answers in the EKS session: "One bundle now (Recommended)", then, after the Principal Reviewer's consolidated proposal, "My bundle + bounded review (Recommended)". Recorded in the G-3 Principal decision record §7. |
| **Text below** | the Principal Reviewer's (ChatGPT's) "Consolidated Principal decision and ADR commission", recorded verbatim. **Where it conflicts with the Principal's decision, the Principal's decision governs:** (1) **Q-1:** the ADR is written by a **fresh subagent** that reads the repository, not by ChatGPT; the curator supplies facts only on request and neither authors nor reviews the ADR; (2) **outside review:** **ChatGPT (the Principal Reviewer)** reviews the ADR once — neither author nor curator, a different model family; (3) **Q-5:** the ADR author writes no repository file (text only); **the curator holds a standing permission to record texts the Principal accepts, under `docs/eks/evaluation/` (and `docs/eks/architecture/brainstorming/` for drafts), commit only, no push.** Everything else in the text applies as written (ADR-only authorisation, deferrals, Q-7 interim, requirements, bounded review: one review, at most one consolidated correction, then the Principal decides). |
| **Launcher** | the curator (the EKS session), at the Principal's direction. Disclosed: same model family as the author. |

---

# EKS-118 G-3 — Consolidated Principal decision and ADR commission

**Status: PROPOSED — awaiting the Principal's approval**

## 1. Governing source

The governing design commission is:

`docs/eks/architecture/brainstorming/20261208_2319_g3_design_commission_draft5-9.md`

Commit: `1518c43cd`

SHA-256:

`55686ad7e65bfd48e98f16087e4fc26f871f26ebdec388afe0b1eec5179d8d6d`

The G-3 Principal decision record, including §6, is also governing.

No accepted decision may be silently changed.

## 2. Consolidated decisions

### Q-1 — Design authorship

The Principal selects **ChatGPT as ADR author**.

Responsibilities:

- ChatGPT authors the ADR.
- The curator supplies repository facts and commit-pinned evidence only.
- The curator does not author or review the ADR.
- One outside reviewer, neither the author nor curator, independently reviews the completed ADR.
- The Principal makes the acceptance decision.
- Implementation remains a separate authority decision.

The ADR author must identify facts that cannot be independently verified from supplied repository evidence. The curator must not convert assessments into facts.

### Q-5 — Write rights

The Principal selects **Option A — text-only**.

The ADR author has no repository write permission.

The curator may provide read-only repository evidence. No file may be saved, staged, committed, pushed or merged without a separate, explicit Principal instruction.

Every future recording requires its own authorised path and permitted operations.

### Q-7 — Interim report locations

The Principal confirms the following as interim locations only:

- `docs/eks/evaluation/`
- `docs/eks/architecture/brainstorming/`

This confirmation applies to G-3 records pending ADR:OQ-2.

It does not:

- establish a permanent EKS directory convention;
- resolve ADR:OQ-2;
- authorise moving existing files;
- grant repository write permission;
- authorise recording the ADR without a separate recording instruction.

### Deferred questions

The Principal defers:

- Q-2: statistical parameters, to the validation protocol.
- Q-3: task granularity and eligible contexts, to the feasibility assessment and validation protocol.
- Q-4: Session A needs logging and briefing, until an actual validation task is identified.
- DQ-8.1: no second inferential test; the existing default remains.
- DQ-8.2: realistic Membership sample, to the feasibility assessment.
- DQ-8.3: cross-context eligibility, with Q-3.
- DQ-8.4: placement and write-boundary details, with Q-5 and ADR:OQ-2.

Deferral does not mean that these questions are decided substantively. They must be resolved at their specified later gates.

## 3. Authorisation

The Principal authorises **ADR drafting as the first G-3 design activity**, based on Draft 5.9.

This is not authorisation for the remaining G-3 design deliverables, validation, package curation, implementation, or production activity.

The ADR must be completed, independently reviewed and accepted by the Principal before any subsequent G-3 design deliverable begins.

## 4. ADR requirements

The ADR must translate the accepted G-3 decisions into a precise, deterministic and testable architecture contract.

It must preserve at least:

1. G3-Q1: task-ranked, nothing dropped; four explicit dispositions; no critical item excluded.
2. G3-Q2: three categories; task authority travels with the task and never derives from package presence.
3. G3-Q3: canonical path cited by authors; tool resolves repository, path and Git commit; no working-tree substitution.
4. G3-Q4: reviewed Membership package pilot with its own curation, review and authority gates.
5. C-4: mixed or unresolved records show only a bare opaque identifier and classification flag; no briefing-supplied retrieval locator.
6. N-3: every briefing showing such an identifier itself discloses that it is independently searchable by repository users and that EKS does not control access.
7. N-4: authority reporting cannot bypass the package-knowledge boundary. Any separation of mixed records is PKS-governed.
8. PKS retains authority to classify, separate and resolve its records.
9. EKS does not infer execution permission from package content.
10. Critical items cannot be silently dropped.
11. Deterministic relevance, ranking, disposition, ordering and tie-breaking rules.
12. Provenance, version pinning, failure behaviour and reproducibility.
13. Explicit treatment of unresolved, conflicting, unavailable and unclassified inputs.
14. Testable acceptance criteria and failure cases.

The ADR must define the exact N-3 disclosure wording, placement in the briefing and test requirements.

For N-4, it must distinguish the authority channel from the package-knowledge channel. A governed authority statement may be reported as authority; it must not expose the remainder of a mixed or unresolved record as ordinary package knowledge. EKS must not perform PKS's classification or decomposition.

If a proposed design would alter an accepted Principal decision, stop and return the conflict to the Principal.

## 5. Review and acceptance process

Use the following bounded process:

1. Produce one complete ADR draft.
2. Commission one outside review by a reviewer who is neither the author nor curator.
3. Disclose reviewer model, context, launcher and independence limitations.
4. Obtain one consolidated review report with blocking findings, non-blocking findings and recommendations clearly separated.
5. The author may make one consolidated correction if necessary.
6. The reviewer may verify those corrections only; do not restart an open-ended review cycle.
7. Return the final ADR and review report to the Principal for acceptance.

If a blocking defect remains after the correction, stop and return it to the Principal.

The reviewer must assess the actual ADR, not merely the author's explanation.

## 6. Exclusions

This authorisation does not permit:

- implementation or code changes;
- tests or changes to `briefing.py`;
- DEC-1 modification;
- PKS package changes;
- Membership package curation, review or promotion;
- validation execution or retrospective replay;
- Session A charter amendment;
- repository writes, staging, commits, pushes or merges;
- E-7, E-9, EKS-122 S4–S6 or EKS-123;
- EFEF or PBDIGIT-441/442.

No downstream G-3 deliverable is automatically authorised by ADR acceptance. The Principal will issue the next GO separately.

## 7. Deliverable

Return:

1. The complete ADR draft.
2. Its traceability to the accepted Principal decisions.
3. Explicit assumptions and unresolved questions.
4. Deterministic acceptance criteria.
5. The outside review report.
6. A concise response to every review finding.
7. The final ADR presented to the Principal for acceptance.

Keep the work text-only. Do not save or commit any artifact unless separately instructed by the Principal.

Stop after presenting the ADR and its review outcome. Await the Principal's acceptance.

