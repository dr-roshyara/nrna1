# EKS-118 G-3 — Q-6 Focused Independent Review Commission (Draft 5.9)

**Principal's Q-6 decision (2026-12-08, in the EKS session, answer to the curator's question):** "YES, curator relays" — Q-6 YES; a focused independent review of Draft 5.9 (C-4 plus a regression check of earlier corrections), review only, no repository writes; the reviewer is neither the Draft 5.9 author nor the curator; the curator launches a fresh read-only reviewer subagent with this commission.
**Commission text:** written by the Principal Reviewer (ChatGPT), relayed by the Principal; recorded verbatim in substance below, plus two curator scope additions marked [CURATOR], disclosed as such.
**Disclosed limits:** the launcher is the curator (the EKS session); the reviewer is a fresh subagent of the same model family as the author, the curator and earlier reviewers; a fresh context is not institutional independence.

## Role
Act as an independent Principal-level DDD and architecture reviewer. You are reviewing EKS-118 G-3 Design Commission Draft 5.9. You are not its author and must not act as the curator. Do not assume that a fresh session alone establishes institutional independence. Disclose your model, session and other relevant independence limitations. Your task is to review the supplied documents and report findings. You are not authorised to rewrite, record, stage, commit, push or approve the commission.

## Materials (S = /tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/790b3451-7d53-44a8-9523-d84b8a3d8255/scratchpad)
1. Draft 5.9 — S/draft59/draft59.md (the review subject).
2. Draft 5.9 author's full report — S/draft59/full-report.md (an explanation, not independent evidence).
3. Draft 5.8 → 5.9 raw diff — S/draft59/d58-59.diff.
4. Draft 5.8 — S/draft58/draft58.md.
5. [CURATOR] The review rounds whose corrections define the regression scope, for tracing labels: S/draft51/principal-review-of-draft51.md (Draft 5.1 review C-1…C-8), S/draft52/principal-review-of-draft52.md, S/draft53/principal-review-of-draft53.md, S/draft54/principal-review-of-draft54.md, S/draft55/principal-review-of-draft55.md, S/draft56/principal-review-of-draft56.md, S/draft57/principal-review-of-draft57.md, S/draft58/principal-review-of-draft58.md. Governing inputs in the repository: docs/eks/evaluation/20261205-0753-eks-118-g3-principal-decisions.md (a8b89af7b); docs/eks/evaluation/20261207-eks-118-g3-draft4-independent-review.md (eff392878; C-1…C-16); docs/eks/architecture/brainstorming/20261207_1618_g3_design_commission_draft5.md (530abed52).

## Review scope
### A. Focused C-4 review
Independently verify that Draft 5.9:
1. Correctly distinguishes the EKS session-log record from incorporation into the G-3 Principal decision record.
2. Does not imply that recording Draft 5.9 automatically amends the G-3 decision record.
3. Preserves the Principal's decision, "Confirm curator reading".
4. Correctly distinguishes a briefing-supplied retrieval locator from a bare opaque identifier and classification flag.
5. Prohibits briefing-supplied links, paths, URIs, locators and excerpts that could expose potentially authority-bearing content for unresolved mixed or undetermined records.
6. Preserves critical-item visibility through the bare identifier and flag.
7. Correctly discloses that repository users with access may independently search the identifier and that EKS is not an access-control mechanism.
8. Preserves PKS's exclusive authority to classify, separate and resolve mixed records.
[CURATOR — required, since you have read access] Independently verify in the repository the cited session-log path, line and commit (.claude/sessions/2026-12-08.md, l.124, 25c1127a8, ancestor of HEAD) and whether the G-3 decision record has incorporated the decision. Report the HEAD you checked. Do not present the author's verification as your own.

### B. Regression review
Review the complete relevant sections, not only the changed lines. Check that Draft 5.9 has not weakened, contradicted or silently altered any of the following (the Principal Reviewer's labels; the descriptions govern):
- C-1: the separation of selection, authority, measurement and provenance inputs.
- C-2: safe handling of mixed and unclassified records, with PKS retaining classification authority.
- C-3: the separation of pre-briefing needs, post-briefing needs and actual changed paths, including their permitted uses.
- C-4: the retrieval-locator restriction and bare-identifier visibility rule.
- C-5: independence assumptions, workstream dependence, repeated tasks and clustering in validation.
[CURATOR] Correction numbers restarted at C-1 in each review round, so the labels above do not match the earlier rounds' numbering; the descriptions govern. Also check these earlier accepted corrections, by description: current `--path` (IN-04a) vs proposed planned target paths (IN-04b), unproven IN-04b paths never relevance inputs; `criticality_depends_on` conservative-superset fail-safe; each validation arm's own frozen rule identity, arms compared at one package version, package variants not arms; complete reproducibility identity and dirty/unidentified tool not claimable as reproducible; recording requires a separate narrow Principal act (Q-5 not decided); author vs reviewer separation; one primary contrast (baseline arm, comparison arm, direction) fixed before the first task; one primary purpose per input (IN-06 / IN-07a / IN-07b split). Use the review files in Materials item 5 to trace each.
Check the consistency of the main text, acceptance criteria, exclusions, open questions and decision sequence.

### C. Authority and process boundaries
Confirm that Draft 5.9 does not accidentally authorise: implementation, code or test changes; package curation, classification or promotion; a change to DEC-1 or its §7.2 contract; amendment of the Session A charter; E-7, E-9 or EKS-122 S4–S6; retrospective replay of PBDIGIT-430; repository recording, staging, committing or pushing; G-3 design execution before the required Principal decisions and authority acts.
Check the distinction between wording approval, recording, design authorisation, ADR acceptance, design adoption and implementation authority.
Pay particular attention to §16's sequencing. Identify whether the text clearly accommodates the intended sequence of independent review, Principal wording approval, and separate recording authorisation. Do not resolve an ambiguity by inventing Principal authority.

## Review method
- Work from the actual text and diff.
- Distinguish factual errors, contradictions, omissions, ambiguities and editorial suggestions.
- Classify each finding as BLOCKING, MATERIAL BUT NON-BLOCKING, or EDITORIAL.
- Cite the exact Draft 5.9 section and quote only the minimum wording needed to identify each finding.
- Do not reopen settled Principal decisions merely because you prefer another option.
- Do not propose a redesign outside the focused review scope.
- Do not treat the author's self-assessment as independent confirmation.
- Do not silently repair the draft.

## Required output
1. Verdict: ACCEPT, ACCEPT WITH CONDITIONS, or RETURN FOR REVISION.
2. Independence disclosure: author, curator, model/session relationship and limitations.
3. C-4 findings: each requirement, exact location, evidence and conclusion.
4. C-1 to C-5 regression matrix (plus the [CURATOR] items): requirement, location, result and evidence.
5. Authority-boundary check: any accidental or ambiguous grant of authority.
6. Process-sequence finding: whether §16 is compatible with review before recording.
7. Blocking findings: precise correction required, if any.
8. Non-blocking findings: matters that can be deferred without another draft.
9. Final recommendation: whether Draft 5.9 is ready for the Principal's wording decision.
Do not create a revised draft. Do not modify repository files. Do not record, stage, commit or push anything. Return the complete review report to the Principal.

## Authority
This commission authorises independent review only. The Principal retains all approval, recording, design and implementation authority.
