# EKS-118 G-3 — independent review of the Design Commission, Draft 4 (2026-12-07)

| | |
|---|---|
| **Reviewed text** | `docs/eks/architecture/brainstorming/20261207_1529_chatgpt_review.md` (untracked at review time), section "2. Revised commission — Draft 4"; sha256 `811608ee589990fb4013d3ac281b94a986d8fa4e13a16a7a4bf127e79320fd92`, verified before reading |
| **Commission** | the Principal Reviewer's reviewer prompt (same file, §3), with the curator's four facts and observations attached as inputs; run in a Claude Code session opened by the Principal |
| **Controlling sources** | decision record `docs/eks/evaluation/20261205-0753-eks-118-g3-principal-decisions.md` at `a8b89af7b` (unchanged since); diagnosis `docs/eks/evaluation/20261204-0809-eks-118-g3-selection-diagnosis.md`; E-8 `docs/eks/evaluation/20261204-eks-118-e8-independent-review.md` (`a3d9c87fa`), §1, §7–§9 |
| **Status** | evidence and recommendations only. Nothing here is a decision. The Principal decides authorisation |
| **Write permission** | the Principal, 2026-12-07 ("save it"): this one file only |

Labels: **[F]** fact, checked against a file or commit · **[I]** interpretation · **[R]** recommendation.

## 0. Verdict

**ACCEPT WITH CONDITIONS.** Draft 4 is faithful to the decisions in substance. One real conflict (DQ-5 against §5.5) and five smaller gaps need one short revision before authorisation. None changes direction.

## 1. Method and independence limits

- **[F] Facts verified:** decision record at `a8b89af7b`; E-8 at `a3d9c87fa`; D-411 = Phase 1 master plan rev 4; D-442 Q-N1 order GB-4 → S-3 → S-6e → S-5 → MEM-12 → S-7; `docs/eks/architecture/g3/` absent.
- **Limits:**
  - The same session assembled the reviewer prompt from the Principal Reviewer's §3 text and the curator's points, so it read the curator's four points before reviewing. They were treated as inputs to verify, not as findings.
  - This review shares a model family with the curator and the drafting chain.
  - E-8 §8 recommendation 4 is only partly met: the session was opened by the Principal, but not with a clean launch prompt. The launch prompt is the assembled text described above.

## 2. Decision-fidelity matrix

| Decision / clarification | Draft 4 | Note |
|---|---|---|
| Q1 "Task-ranked, nothing dropped" | ✅ | §2 Q1 and DQ-2 |
| Q2 "Three categories" | ✅ | stronger than the record (five authority failure cases) |
| Q3 "Path cited; hash pinned by tool" | ⚠️ minor | record §1: "**Code** and records cite"; Draft: "Authors and records". Code is where diagnosis finding 1 located the "Rev 2.3" problem |
| Q4 "Reviewed Membership package" | ⚠️ minor | the record's "commissions not written by the curator" for the pilot is missing |
| Authorship | ✅ | |
| Measurement | ❌ | DQ-5 conflicts with §5.5 (§4 below) |
| §5.1 dispositions | ✅ | `selected reference` undefined; acceptable if the ADR defines it (defect 6) |
| §5.2 Git identity terms | ✅ | |
| §5.3 authority not inferred | ✅ | |
| §5.4 Q4 scope | ✅ | |
| §5.5 measurement specification | ⚠️ | faithful in §2 Measurement, contradicted by DQ-5; tie rule open |
| §5.6 "Not authorised" cancels no earlier act | ❌ minor | absent |

## 3. Two-stage architecture (PKS / EKS)

**[I]** Sound. Draft 4 keeps the diagnosis's two stages separate: package scope is DQ-1 (PKS) and briefing selection is DQ-2 (EKS). It keeps ranking apart from authority: DQ-2 says no unresolved relevance call becomes exclusion, and Q2 says permission is never inferred. Both address the main risks.

## 4. Statistics and measurement

- **DQ-5 vs §5.5 (confirms curator point 1).**
  - **[F]** "Separate the effects of" the two stages needs one outcome per stage, so two tests. §5.5 fixes **one** paired directional outcome per task.
  - **[F]** With the record's two-sided exact sign test, 6 of 6 gives p = 0.03125. Two tests judged with any multiplicity correction (e.g. Bonferroni 0.025) **cannot reach significance at n = 6**; the minimum is 7 (p = 0.015625).
  - **[I]** DQ-5 as written would silently undo the decided threshold.
- **Eligible vs untied.**
  - **[F]** Ties drop out of a sign test. The record's arithmetic assumes "6 untied tasks"; Draft 4 says "six eligible tasks".
  - **[I]** With one tie among six eligible tasks, n = 5, and a two-sided 0.05 is unreachable. The protocol must say which count triggers the test.
- **Rule freeze.**
  - **[F]** Draft 4 fixes the protocol in advance and records the versions used. It does not require the **selection and ranking rule under test** to be frozen before the first task.
  - **[F]** Diagnosis §3 warns that the path-neighbourhood rule was fitted post hoc on PBDIGIT-430.

## 5. E-8 independence and governance

- **[F]** E-8 rec. 2 (rules in the protocol; the curator does not write commissions) is met for this commission and in DQ-5. It is not stated for the future relevance labeller's commission.
- **[F]** E-8 rec. 4 (opened by the Principal, or the launch prompt recorded) is absent from Draft 4 for the design session and the labeller.

## 6. Authority and repository boundaries

- **[F]** The "not authorised" list covers all nine items of the record, plus "do not create task authority".
- **[F]** §6 allows commits only under `docs/eks/architecture/g3/`. Repository rules (CLAUDE.md) require a session log, a plan under `docs/plans/` and a CONTEXT update in every session. **[I]** The design session must break one or the other.
- **[F]** `php scripts/doc-placement.php --list` shows no EKS domain, so the folder is not derived from the placement tool. **[R]** Record it as `PENDING`, or let the Principal fix it by decision.
- **[I]** The wording "work read-only during diagnosis and design" contradicts committing the deliverables. Read: "read-only outside the write boundary".

## 7. Defects, ranked

1. **High:** DQ-5's separation of effects conflicts with §5.5 (one outcome; six-task threshold).
2. **Medium:** it is undefined whether 6 *eligible* or 6 *untied* tasks trigger the test.
3. **Medium:** the ranking rule under test is not frozen before the first task.
4. **Medium:** six Membership tasks may be distant (confirms curator point 2).
   - **[F]** Under D-442 the only near-term Membership task is MEM-12 (tactical plan approved, D-491; implementation not authorised). S-5 is Organisation work and S-7 is Newsletter.
   - **[F]** Draft 4 also restricts candidates to the "*authorised* journey".
   - **[I]** Counting tasks from other contexts would widen Q4, so it is the Principal's decision. Draft 4 should route it to DQ-8, not let the design decide it.
5. **Medium:** the §6 write boundary conflicts with the repository's session-log, plan and CONTEXT obligations.
6. **Low:** Q3 "code" missing; the Q4 rule that the curator does not write commissions is missing; §5.6 missing; no launch-prompt rule; `selected reference` should be required to keep a critical item visible by ID.

## 8. Minimal corrections [R]

- **DQ-5:** replace "separates the effects of" with: "reports package-scope and briefing-selection results **descriptively**, scoring each candidate rule offline against the same needs log; the single pre-specified paired outcome is the only inferential test; any second inferential outcome is an open Principal decision (DQ-8)."
- **§2 Measurement:** add "the protocol states whether the threshold counts eligible or untied tasks" and "the selection/ranking rule under test is fixed and its version recorded before the first task".
- **DQ-6:** add "state when six eligible Membership tasks can be expected; whether tasks from other contexts with their own reviewed package may count is a Principal decision, recorded in DQ-8".
- **§6:** list the session-log line (and any plan or CONTEXT entry required) as permitted writes, or state that they are waived.
- **Small items:**
  - "Authors and records" → "Code and records".
  - Add "(commissions not written by the curator)" to the Q4 stages.
  - Add clarification §5.6.
  - Add the E-8 rec. 4 launch-prompt rule.
  - Require `selected reference` to keep a critical item visible by ID.

## 9. Readiness for authorisation

**Not yet; close.**
- After one revision covering §8, a short check against this list is enough; it does not need a full re-review.
- Before authorising, commit Draft 4 as a standalone file (curator point 4). Then the authorisation and the design session cite a fixed path and commit, not an untracked file that mixes the commission with commentary.

*Traceability:* EKS-118; gap G-3; decision record `a8b89af7b`; E-8 `a3d9c87fa`. Only this file was written.
