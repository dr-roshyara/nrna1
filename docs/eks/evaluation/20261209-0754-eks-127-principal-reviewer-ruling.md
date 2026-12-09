# EKS-127 — Principal Reviewer: ruling on the two recording conflicts (verbatim)

Relayed by the Principal on 2026-12-09 after commit `578289c78` had already executed the Principal's own ruling ("Use EKS-127; treat as G-3 record (Q-7 interim location); decision = G-3 record §12; apply"). It matches that ruling; its two additional statements are recorded in G-3 decision record §12 (addendum). sha256 of the text below: `74677a274e4f72f929821c89c1635e1aa5f1a504287c51ae41fe738875ebb340`.

---


I agree with the proposal. **Both conflicts can be resolved without abandoning the decisions we previously agreed on.** I recommend proceeding with the recording under the following Principal decisions.

## **Principal ruling**

**1. Investigation identifier**

Approved

**EKS-127** is confirmed for this investigation.

EKS-124, EKS-125 and EKS-126 remain untouched. Recheck availability immediately before writing, because the allocation currently includes uncommitted work.

**2. Document placement**

Approved, interim

Treat this as a continuation of the EKS-118 G-3 value pilot. Use `docs/eks/evaluation/` under the existing G-3 Q-7 interim ruling.

**Important:** this does not resolve ADR:OQ-2 or establish a general cross-product research placement rule. Record that limitation explicitly.

**3. Principal decision location**

Approved

Record the decisions as **G-3 decision record §12**. EKS-127 identifies the investigation; §12 records the Principal's decisions. No new EKS decision-ID scheme is needed.

## **Accepted findings and operational decision**

I accept the corrected independent review findings, with the disclosed limitations. In particular, 0/12 is confirmed, but the causes overlap; the three relevant briefing items were delivered but not applied, and their counterfactual effect is unknown. The reviewer did not establish institutional independence and did not cover Step 9.&#x20;

Eingefügter Text (2)(20261209-064847).txt

Eingefügter Text (2)(20261209-064847).txt



I also approve:

- Suspending mandatory EKS briefing for **PublicDigit Session A only**.
- Retaining mandatory independent plan review before implementation.
- Retaining every existing GO, test-first, slice-review, acceptance, scope and production gate.
- T1 and T2 not pursued; T3 accepted conditionally; T4 remains a research hypothesis.
- No `eks:ack` implementation.
- G-3 remains paused. EKS is not abandoned.

## **Prompt for the EKS engineering session**

The next actor is the EKS curator/engineering session. It should perform the controlled recording and handover, not Session A.

# Execute Principal ruling — EKS-127 / G-3 §12

**Authority:** Principal Product Owner and Human ARB Chief\
**Date:** 2026-12-09\
**Mode:** Controlled repository recording and narrow EKS-85 governance amendment.

The Principal has resolved both conflicts and authorised the following work.

## 1. Confirmed decisions

1. Confirm **EKS-127** as the investigation identifier.
2. Treat the reverse knowledge-coverage investigation as a continuation of the EKS-118 G-3 value pilot.
3. Use `docs/eks/evaluation/` under the existing G-3 decision record §7 Q-7 interim placement ruling.
4. Record the Principal's decisions in **G-3 decision record §12**.
5. Suspend the mandatory EKS briefing for PublicDigit Session A only.
6. Retain mandatory independent plan review and all other Session A gates.
7. Keep G-3 paused and T4 as a research hypothesis only.

## 2. Pre-write checks

Immediately before writing:

- Recheck current HEAD, worktree and index.
- Recheck that EKS-127 is still unallocated, including untracked files and staged changes.
- Do not modify EKS-124, EKS-125 or EKS-126 or their index entries.
- Verify the existing Q-7 interim placement ruling and confirm that this investigation is a continuation of the G-3 value pilot.
- Record that `php scripts/doc-placement.php --scope=cross-product --maturity=research` remains PENDING under ADR:OQ-2. The interim G-3 ruling is a narrow exception, not a resolution of the general placement question.
- Inspect the actual source reports and verify their hashes before recording them.
- Confirm that the proposed EKS-85 insertion point and current wording still match the approved one-line amendment.

If any check fails or the repository has changed in a conflicting way, stop and report before writing.

## 3. Record the reports unchanged

Under `docs/eks/evaluation/`, record the following using EKS-127 filenames and suitable timestamps:

- Agent-path forensic report, verbatim.
- Reverse knowledge-coverage test report, verbatim.
- EKS-124 independent review, verbatim, preserving its source SHA-256 `9479fe2c…2aee` and verifying the complete source hash.
- Principal Reviewer's three texts, verbatim.

Do not rewrite, summarise or silently correct source reports. The accepted corrections belong in G-3 decision record §12.

Do not invent a source path or hash. If a source cannot be recovered or its hash does not match, report that limitation instead of fabricating a copy.

## 4. Append G-3 decision record §12

Append §12 to:

`docs/eks/evaluation/20261205-0753-eks-118-g3-principal-decisions.md`

Record:

**D1 — Investigation identity:** EKS-127.

**D2 — Accepted findings:**

- 0/12 reproduced.
- The causes overlap and must not be summed: code-citation selection excluded 6/12; 7/12 postdated the package pin; branch topology contributed to 6/12.
- The decision register held all 12 decisions. The package format was not the fundamental limitation.
- Governing records contained the decision knowledge, but the original plan text misapplied or omitted some of it.
- D-103, D-418 and D-374 were delivered and not applied. Their counterfactual effect is unknown.
- B ∩ A: 10 critical plus 1 by-reference item.
- B-only relevant: 7 (3 on point, 4 supporting).
- Unrelated: 13.
- D-288 is marginal; G-3 and G-4 are relevant.
- The production-migration attribution is D-491 and D-454 → D-288, not D-512.
- H5 is narrowed: briefing use was not observed and no outcome is traceable to it.
- Preserve the reviewer's same-model-family, interested-party launch and Step 9 coverage limitations.

**D3 — Session A briefing suspension:**

- Suspend mandatory EKS briefing for PublicDigit Session A only.
- Keep independent plan review mandatory before implementation.
- Preserve all existing GO, test-first, slice-review, acceptance, scope and production gates.
- Do not change EKS-85 for other sessions or projects.

**D4 — EKS disposition:**

- T1 and T2 not pursued.
- T3 accepted for disciplined Session A decision knowledge, conditional on independent plan review.
- T4 remains a hypothesis, with no design or implementation authority. Reconsider only after a blind retrospective replay of at least three completed tasks, preferably across more than one context, demonstrates at least one catch missed or caught later by independent review, with false positives measured.
- `eks:ack` not authorised.
- G-3 remains paused.
- EKS is not abandoned.
- Retain the open questions: Step 9 coverage, missing briefing `--path` targets at the pinned tree, and D-499 package drift.
- State explicitly that §12 uses the existing G-3 decision record structure and does not create a new EKS decision-numbering system.

Do not alter §§1–11.

## 5. Amend EKS-85 narrowly

In `.claude/CLAUDE.md`, insert the following approved instruction after item 4:

5. **PublicDigit Session A only** (charter: `.claude/CONTEXT-publicdigit.md`): step 1 is **suspended** (Principal, 2026-12-09; EKS-127; G-3 decision record §12). Record `Engineering briefing: skipped — EKS-85 suspended for Session A (EKS-127 / G-3 decision record §12)`. **Independent review of every plan before implementation remains mandatory**, as do every GO, test-first, slice-review, acceptance, scope and production gate. Other sessions are unaffected.

Do not change the plan-time reminder hook unless an actual incompatibility is discovered. The approved amendment is limited to the Session A instruction.

## 6. Handover and state updates

Update only the necessary concise state references in:

- `.claude/CONTEXT.md`
- `.claude/CONTEXT-publicdigit.md`
- `.claude/sessions/2026-12-09.md` (append only)

Session A's handover must state that EKS-85 briefing is suspended for Session A under EKS-127 / G-3 §12. Its independent plan review remains mandatory.

Do not interrupt any currently running review or test harness.

Do not modify application code, tests, task plans, packages, ADRs or unrelated backlog items.

## 7. Commit and final report

Commit the authorised recording changes locally after all checks pass.

Do not push, merge, deploy or change another branch.

Return:

1. Confirmed EKS-127 allocation.
2. Confirmation that G-3 §12 was appended without changing earlier sections.
3. Source report paths and verified hashes.
4. Placement result and explicit ADR:OQ-2 limitation.
5. Exact EKS-85 diff.
6. CONTEXT and session-log changes.
7. Commit hash and confirmation that no push occurred.
8. Confirmation that Session A retains mandatory independent plan review and all other gates.
9. Any unresolved issue or deviation.

**STOP after recording and handover. Do not resume G-3 development, implement T4, or change any other Session A process without separate Principal authorisation.**

**My final recommendation:** proceed with this execution prompt. It resolves the two conflicts without overwriting the other session's backlog work or pretending that the general document-placement question has been settled.
