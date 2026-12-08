# EKS-118 G-3 Draft 5.9 — recording-status note

> Curator factual note — interested-party verification; not independent review or approval. Status statements are **as at HEAD `f90cc5d60a6bda3cc684bcaa9b4d8bb505dc404c`**, verified immediately before recording (2026-12-08 23:19 +0100).

## 1. Principal acts
**Wording approval and recording instruction (2026-12-08, the Principal's answer in the EKS session to the curator's question, option "Issue + original reviews (Recommended)").** The question put was: "Do you issue the approval and recording instruction for EKS-118 G-3 Draft 5.9 (SHA-256 55686ad7…8d6d)? It approves the wording and authorises recording of: the draft, the Q-6 commission, the Q-6 review report and the finalised recording note, at the proposed paths for this recording only. Allowed: save, stage only those files plus one session-log entry, and commit. Not allowed: push, any decision-record change, any design or implementation work." The selected option added: "Issue it as ChatGPT proposed (items 1–4), plus item 7: the original Principal Reviewer texts for Drafts 5.1–5.8, extracted word for word from this conversation's transcript, each with its own SHA-256, labelled as relayed ChatGPT texts (not curator summaries)."
"As ChatGPT proposed" refers to the Principal Reviewer's proposed instruction "EKS-118 G-3 Draft 5.9 — Principal approval and recording instruction" (sections 1–5: wording approval of the exact artifact; recording of four artifacts; permitted and not-permitted operations; recording safeguards; authority boundary), relayed by the Principal on 2026-12-08.
**Scope of the paths:** approved for this recording only. They follow the precedent of earlier G-3 records; they establish **no** permanent EKS directory convention and resolve neither ADR:OQ-2 (the placement resolver returns PENDING) nor Q-5 nor Q-7.

## 2. Recorded artifacts
| Artifact | Path | SHA-256 |
|---|---|---|
| Draft 5.9, unchanged (the content reviewed under Q-6 and approved) | `docs/eks/architecture/brainstorming/20261208_2319_g3_design_commission_draft5-9.md` | `55686ad7e65bfd48e98f16087e4fc26f871f26ebdec388afe0b1eec5179d8d6d` |
| Q-6 review commission, unchanged (Principal Reviewer's text plus two disclosed [CURATOR] additions) | `docs/eks/evaluation/20261208-2319-eks-118-g3-draft5-9-q6-review-commission.md` | `0cd2ccfa5087df4d6eb24d1400d87f9d920902fd15a746965e6e566b7d9b280a` |
| Q-6 independent review report, unchanged | `docs/eks/evaluation/20261208-2319-eks-118-g3-draft5-9-q6-independent-review.md` | `f1c4d0e875a607009c20a6dedfc134f6929bb04983741720a8587dae858c6058` |
| Original Principal Reviewer reviews of Drafts 5.1–5.8 (per-review hashes inside) | `docs/eks/evaluation/20261208-2319-eks-118-g3-draft5-x-review-rounds.md` | `7e13804ad1b60ad6dfd6040a6a84bddb6516cda7c72893e6a55cfb9a4d4d133f` |
| This note | `docs/eks/evaluation/20261208-2319-eks-118-g3-draft5-9-recording-note.md` | — |
Not recorded (by recommendation): the author's full report (repeats the draft; its matrices are self-assessment) and the Draft 5.8→5.9 diff (meaningful only beside the unrecorded Draft 5.8). The curator-written condensed review records used to brief the author are not recorded and are not equivalent to the original reviews.
The recording commit cannot name itself inside this file; it is reported in the session log line committed with it and in the curator's report to the Principal.

## 3. Actual sequence (review finding N-1)
1. The Principal decided Q-6: "YES, curator relays".
2. The curator launched a fresh read-only reviewer subagent with the Q-6 commission; the reviewer verified the repository at HEAD `87d8a517e70b3089fba40b811a38aa4d5e47d7cb`.
3. The review returned **ACCEPT WITH CONDITIONS, no blocking findings**; non-blocking N-1…N-4; editorial E-1…E-7.
4. The Principal Reviewer agreed and recommended no Draft 5.10; a read-only recording preflight followed (HEAD `e4b5b43dd`), which the Principal Reviewer accepted with conditions.
5. The Principal approved the wording, identifying Draft 5.9 by SHA-256 because no recording commit existed, and issued the recording instruction (§1).
So the independent review preceded wording approval and recording. Draft 5.9 §16 lists re-review as step 4, after recording, and its "Citation of this draft" line presumes a commit for any approval or review; both describe an order other than the one followed. This note records the order actually followed.

## 4. Reviewer identity and limits
Reviewer: Claude Opus 5.5 (`claude-opus-5-5`), a fresh read-only subagent, neither the author of Draft 5.9 nor the curator. Launcher: the curator, as the Principal authorised. Same model family as the author and the curator; the Principal Reviewer (ChatGPT) is a different family. A fresh context is not institutional independence.

## 5. Decision status as at HEAD `f90cc5d60` (review finding N-2)
| Decision | Session log | G-3 Principal decision record (`docs/eks/evaluation/20261205-0753-eks-118-g3-principal-decisions.md`, last commit `a8b89af7b`, no uncommitted change) |
|---|---|---|
| C-4 "Confirm curator reading" | `.claude/sessions/2026-12-08.md` l.124 at commit `25c1127a80417231d9269949ffa96faf6276233d` (ancestor of HEAD; l.124 at HEAD) | **not incorporated** |
| Q-6 "YES, curator relays" | `.claude/sessions/2026-12-08.md` l.130 at commit `87d8a517e70b3089fba40b811a38aa4d5e47d7cb` (ancestor of HEAD; l.130 at HEAD) | **not incorporated** |
Line numbers are valid only with their commit; the working-tree copy of the session log carries other sessions' uncommitted lines.
Draft 5.9's Q-6 entry ("AWAITING PRINCIPAL DECISION") is superseded by the Q-6 decision; its statement that incorporation of C-4 is outstanding remains true as at this HEAD. **Recording Draft 5.9 does not itself amend the G-3 Principal decision record**; incorporating C-4 and Q-6 is a separate Principal decision.
Other drift: Draft 5.9 §10.3 gives the Organisation decision record as a snapshot (last row D-519, next free D-520); as at HEAD `f90cc5d60` the next free number is D-521. §13.1 is a labelled historical snapshot.

## 6. Findings carried forward (not resolved by this note)
- **N-3** — whether the briefing output itself must disclose that the identifier remains independently searchable and that EKS is not an access-control mechanism: a separate Principal decision before the ADR settles the output contract (the Principal Reviewer and the curator recommend yes).
- **N-4** — C-4 restriction versus task-authority reporting: an ADR requirement. Principal Reviewer's recommended principle (2026-12-08): the authority channel may report the task's applicable authority statement, labelled as authority, with the source identity needed for provenance; the package channel must not deliver the other content of a mixed or unresolved record as package knowledge; the authority channel must not supply a link, path, URI or excerpt exposing prohibited package content; where a safe, adequately sourced authority statement cannot be separated through a PKS-governed representation, the work stops and returns to the Principal. EKS performs no ad hoc decomposition of PKS records.
- E-1…E-7 editorial, deferred.

## 7. Authority boundary
This is a recording only. It authorises no G-3 design execution, no implementation, no package curation, classification or promotion, no change to the briefing tool or selection algorithm, no validation run or Membership package pilot, no amendment of the G-3 Principal decision record or DEC-1, and no push. Q-1…Q-5, Q-7 and DQ-8 remain open; the ADR precedes design execution.

*Traceability:* EKS-118, G-3.
