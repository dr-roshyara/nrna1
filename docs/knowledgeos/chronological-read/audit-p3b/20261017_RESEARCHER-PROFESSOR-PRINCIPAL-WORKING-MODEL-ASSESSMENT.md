# Assessment: the proposed Researcher / Professor / Principal working model for the S-Series (2026-10-17)

> # ⛔ ASSESSMENT AND SUGGESTIONS — DECIDES NOTHING

| | |
|---|---|
| **Author** | Session A (researcher), the session that drafted verdict criteria v0–v1.8 and ran review rounds 1–13 |
| **Subject** | The pasted working agreement: Session A = researcher; Session B = professor / principal theory author, with its workspace at `docs/knowledgeos/knowledgeos-s-series-theory`; the human = Principal |
| **Audience** | The independent reviewer and the human ARB / Principal |
| **Labels** | **FACT** (cited record), **ASSESSMENT** (the researcher's judgement), **SUGGESTION** |

---

## 1. Short answer

**ASSESSMENT:** a good idea in principle, but **not as proposed and not with this timing.**

Separating investigation, exposition and decision is sound, and writing a manuscript early exposes gaps. As drafted, though, the agreement has five problems:
- it would give the professor theory chapters to write before any evidence exists;
- it creates a second set of records beside the governance log;
- it adds a concurrent session that would block the approved run-3 rehearsal;
- it presents same-model checking as review;
- it leaves the most important bottleneck untouched: evidence and pending decisions.

With the changes in §5 it becomes useful. The change with the most value is to make the professor's first deliverable a **Stage-1 Registered Report**: the pre-data methods manuscript, which an external, genuinely independent reviewer can assess.

## 2. Facts the decision must respect

- **No evidence yet.** 0 of 1,975 S5 labels are measured, and the theory is "unknown: neither supported nor disproved" (`.claude/S-SERIES-TODO.md`). The only reachable outcome today is `OPEN — INSUFFICIENT EVIDENCE` (verdict criteria v1.8 §7.5).
- **O1 is in force** (G-LOG-0125, GL l.2003-2014): "Theory recovery follows S5a/S5b … and G-LOG-0028 after S5b; **no early corpus reads**". The theory track (G-LOG-0138/0139) is a DRAFT; T-0 and T-1 are pending. **No session may read the corpus to build theory now.** That includes a professor session. The researcher's standing rule ("observe the corpus as brainstorming material and derive a robust theory") operates *inside* these gates, not around them.
- **Layer 5 is unreachable** without a governance act (ARCH v1.2 §3, RA-4). Canonical theory and implementation specifications come only after a verdict and a canonicalization act.
- **Quiet-period condition.** Run-3 (approved at G2, G-LOG-0117) requires that **every** Claude session, IDE, git client or loop on PROD and its worktrees be stopped before launch. Run-2 failed partly because a concurrent session breached this (G-LOG-0116).
- **Branch and location.**
  - The proposed folder is inside PROD. Both home paths resolve to the same directory (verified: same inode). The folder exists and is empty.
  - PROD is currently on `election-flow-updated`, whereas all S-Series research artifacts are on the worktree branch `s-series/s5-r7-v29-repair` and are not visible from PROD's branch.
  - S-Series state commits `f98a4d8fc` and `83a059f98` landed on `election-flow-updated` (disclosed in review round 13).
- **Same-model review.** In the last four drafting rounds the drafter's own additions introduced a new material defect each time. Every reviewer so far is the same model family (REVIEW rounds 10–13).
- **Project rule.** The repository CLAUDE.md records "THE METHODOLOGY IS FROZEN (2026-08-01)" with PublicDigit delivery as the primary focus. The S-Series has continued under explicit human acts. A new KnowledgeOS manuscript lane is a priority choice the Principal should make consciously.

## 3. What is good about the proposal (ASSESSMENT)

1. **The roles are separated correctly.** "You decide, the researcher investigates, the professor explains, independent review challenges" matches ARCH's separation of contexts and its control plane (RA-16).
2. **The status discipline is right:** established, provisional, hypothesis, conjecture, open. It matches RA-15's four epistemic statuses, which are "never collapsed".
3. **Writing exposes gaps.** A manuscript forces definitions, notation and dependencies to be explicit, and that has repeatedly been where defects surfaced (ARCH §4: four of five errors occurred at translation boundaries).
4. **The human-decision protocol** (question, why now, options, consequences, evidence, recommendation, uncertainty, approval boundary; "silence is not approval") is good and matches existing practice.
5. **It honestly limits session inheritance.** The agreement must be written down explicitly, because sessions do not inherit context.

## 4. Risks (ASSESSMENT, most serious first)

| # | Risk | Why it matters | Consequence if unaddressed |
|---|---|---|---|
| R1 | **Writing theory ahead of the evidence** | With no data, "theory chapters" can only be built from the corpus (prohibited by O1) or from imagination (construction before search, ACL-3) | A fluent narrative fixes a theory before the test, which is the post-hoc bias the pre-registration exists to prevent |
| R2 | **A second set of records** | `HUMAN-DECISIONS.md`, `OPEN-QUESTIONS.md` and `CLAIM-EVIDENCE-REGISTER.md` duplicate the governance log, the review record, v1.8 §22.3 and the TODO | Divergent records; a "decision" recorded outside the governance log could be mistaken for a human act |
| R3 | **Concurrency** | A professor session active on PROD blocks the run-3 quiet period and risks a run-2-style breach | The one approved evidence step is delayed or fails again |
| R4 | **The appearance of independent review** | The professor is the same model family; "the professor challenges the researcher" is a consistency check, not independent review | False assurance on decisive artifacts |
| R5 | **The bottleneck is not writing** | The critical path is the N-a/C-4 decision → V-1 → adoption, and run-3 → G3 → canary → S5. A manuscript moves none of these | More documents, more coordination, the same zero evidence |
| R6 | **Loops without limits** | The professor-to-researcher feedback loop has no work-in-progress limit or stopping rule; rounds 10–13 showed loops that do not converge on their own | Open-ended churn |
| R7 | **Branch and location** | A manuscript in PROD on a non-S-Series branch, citing artifacts on another branch | Broken citations; S-Series history mixed into an unrelated branch |

## 5. Suggestions

### For the human ARB / Principal (decisions, one at a time)

1. **Adopt the model conditionally, and define the professor's first deliverable as a Stage-1 Registered Report.**
   - **Contents:** the pre-data methods manuscript: the research question, the research architecture, the measurement design and its freezes, prereg_v2, the verdict criteria (as adopted, or as a labelled proposal), the analysis plan and the declared limitations.
   - **This is the established scientific format for exactly this situation:** methods reviewed before data, results added in Stage 2.
   - **No theory content until S5b and the recovery charter**, as O1 or the theory track rules.
2. **Get one genuinely independent review: the Stage-1 report reviewed by a human expert or a different model family.** This would add more assurance than further same-model rounds.
3. **Keep one source of truth.** Manuscript records **reference** the governance log, the review record, v1.8 §22.3 and the TODO; they never copy them. `HUMAN-DECISIONS.md` should be a link index into the governance log, or not exist at all. Only governance-log entries are human acts.
4. **Set the concurrency rule:** Session B does not run during the run-3 quiet period, and does not commit to PROD branches used by other lanes.
5. **Decide where the manuscript lives:** the S-Series worktree branch (consistent with the research artifacts, and this researcher's recommendation), or PROD on a named branch. Then fix the branch situation disclosed in round 13.
6. **Set loop limits:**
   - at most one review and one re-review per artifact;
   - then accept it with the remaining findings declared, or change the approach;
   - professor-to-researcher requests in a numbered queue, with a work-in-progress limit (e.g. 3 open).
7. **Keep the critical path first.** The professor lane must not consume Principal attention ahead of:
   - (a) N-a/C-4 (the researcher recommends option (b): accept it as a declared limitation with disclosure);
   - (b) naming the carried limitations and V-1;
   - (c) the run-3 launch conditions.
8. **Confirm the priority** of this KnowledgeOS lane against the repository's methodology-freeze note.

### For the reviewer (what to check in the professor's work)

1. **Status fidelity.** No sentence states a claim at a higher status than its source record carries (RA-15; "repetition never raises maturity"). A proposal is never written as adopted, and a hypothesis never as a finding.
2. **No evidence-free theory.** Before S5b, any substantive theoretical claim must be labelled conjecture, with its provenance, or be absent. Check that no corpus content was read (O1).
3. **Traceability.** Every substantive claim cites a hashed artifact (path + sha256) and its review status. Check citations against the actual files, not against summaries.
4. **No new records.** The manuscript must not create decisions, decision states or finding statuses that do not exist in the governance log or the review record.
5. **Terms.** Each term is defined once and consistently with the governing documents. No corpus term is reused with a new meaning (RA-9). Watch "bounded context", which is used at two scales.
6. **Frozen material.** Frozen documents (ARCH, P3b, ADD, B1, prereg_v2, Freeze 1/2) are described, never reinterpreted. Any perceived change goes back to the researcher as a question.
7. **Disclosure.** The declared limitations (v1.8 §22.3, U-1/U-2, same-model review) appear in the manuscript, not only in annexes.

## 6. Researcher's own position

The researcher supports the model with these changes. The researcher's preferred sequence:
1. The Principal decides N-a/C-4 and V-1.
2. The run-3 launch conditions are arranged.
3. Session B starts the Stage-1 Registered Report from the reviewed artifacts, through a researcher handoff index (artifact, status, path, sha256).
4. One independent review of the Stage-1 report.

**What this assessment does not do:**
- it creates no file in the professor's folder and starts no Session B;
- it records no governance act;
- it changes no frozen artifact or proposal.
