# PBDIGIT-400: synchronise the project records with the committed code (decision record, status file, backlog labels)

**Status:** IN PROGRESS (created 2026-11-21 by Session C; status updated 2026-11-22 by Session C from Session A's report) · **first handover done by Session A:** D-337 … D-349 recorded and committed (`1dbd1c3a5`, with `789f57255`, `4ca6df83c`, `991d878f8`); **second handover (D-Q1, PG-1 … PG-4, PG-13, G-30, G-31, G-32, G-33, G-34, G-26a) pending: none of them has a D-number yet (verified 2026-11-26); the D-350 blocker is gone (D-350 … D-362 committed by `b7203441f`; the register shows "Next free: D-363")**; **not Done** (Principal acceptance outstanding) · **Context:** project governance (all contexts) · **Kind:** record maintenance · **D-266 phase:** independent, before the next implementation slice · **Owner:** Session A (it holds the files), with the Principal's go to commit.
**Found by:** gap audit `docs/publicdigit/architecture/reviews/2026-11-21-publicdigit-architecture-and-development-gap-audit.md` §6 (Records), verified again on 2026-11-21 (post-audit verification).

## Business problem
The records that tell every session what is decided and authorised no longer match the committed code. An implementation session could treat an accepted decision as open, or an unauthorised task as authorised.

## Verified inconsistencies (2026-11-21, HEAD `3f8109f24`)
1. **D-337 … D-340** exist only as an uncommitted edit of the decision record (+35 lines), while their code is committed (`cad0a001c`). D-340 is S3-1c's acceptance.
2. `DEVELOPMENT-STATUS.md`:
   - the **Identity** row says "I-3 not accepted", but D-327 accepted it;
   - the **Governance** rows (§C :70, §D :83) say the S3-1c plan is "awaiting approval", but D-340 accepted S3-1c.
3. **PBDIGIT-355** is labelled "DONE" while its code is uncommitted and the Principal's review is pending (rule: Done only after verification and acceptance).
4. **PBDIGIT-340** says "IMPLEMENTED (working tree, not committed)", but commit `754144edb` exists (register §5).
5. **Four independent-review files are untracked:**
   - `…/2026-11-20-forum-resolution-package-independent-review.md`;
   - `…/2026-11-21-forum-resolution-package-revision-3-independent-review.md`;
   - `…/2026-11-21-forum-resolution-package-revision-5-independent-review.md`;
   - `…/2026-11-21-governance-s3-1c-f01-follow-ups-independent-re-review.md`.
6. **The Forum blueprint** `docs/publicdigit/proposals/` is untracked, and its folder placement is unconfirmed.
7. **The Principal's 2026-11-21 answers** are recorded only as [PA] in the Forum resolution package, not in the decision record.

## Authorisation and numbering (2026-11-21)
- **The Principal authorised Session A to commit the records** ("Session A may commit the records").
- **New decision numbers are not assumed:** Session A allocates the next available identifiers after inspecting the current decision record and checking for conflicts with other sessions.
- **Only these are recorded** (IR-P-04 §13): Option A; Decisions 1–3; OQ-04-1; OQ-04-2; **and (added 2026-11-21) P-2, P-3a, P-7:**
  - **P-2 (Option C):** the Forum posting-authorisation query K-7 is built in Governance S3-1d. The rule itself is unchanged (D-161, D-168). Organisation-specific posting rules stay in S3-2.
  - **P-3a (Option 1):** the Identity I-4 plan (`docs/plans/20261118-2036-identity-i4-acting-reference-and-identity-bindings-plan.md`) is **approved for development and test**. It reads existing links only; no automatic link; no e-mail matching. **Implementation needs a separate explicit go; production stays under D-244.**
  - **P-7 (Option 1):** **no ward closing in the first Forum release.** Closing is later scope; the earlier closing answers ([PA] P-8, P-9, P-11 (1)–(3)) are kept for that release.
- **Amendments Session A should apply to its own documents** (Session C did not edit them, because Session A wrote them and holds uncommitted work in PBDIGIT-389 and register row ID-05):
  - **S3-1 plan** `docs/plans/20261117-1544-governance-s3-1-offices-appointments-tenure-plan.md`:
    - in §3 "Out" (line 47), replace "**K-7 participation rule** (S3-2, proposed next)" with "**recording written participation rules** (S3-2). **K-7 `ParticipationRuleAsAt` is in S3-1d (P-2)**";
    - in §5 S3-1d (line 71), add "`ParticipationRuleAsAt` (K-7), answering 'platform default (D-161)' when no written rule is recorded (D-168), refused beyond `governanceClosedThrough` (GQ-2)".

    This removes the contradiction (K-7 excluded, while GQ-2 and GQ-3 are required). The text matches the decision package Part C, option C.
  - **I-4 plan:** status line "PROPOSED, awaiting Principal approval" → "**APPROVED for development and test** (P-3a, 2026-11-21, D-nnn); implementation not yet authorised; production under D-244".
  - **PBDIGIT-389** (S3-1d scope): note P-2.
  - **PBDIGIT-349:** note P-3a.
  - **Register row ID-05:** "I-4 plan approved for development and test (P-3a); implementation not authorised".
- **Not recorded as decisions:** the proposed `SuppliedPlacementInformation` schema; the Organisation pending-request model; ARB recommendations; the unresolved import policies; the earlier Forum answers (P-11 etc.), unless the Principal confirms them.
- **This story's own status** is updated by Session C from Session A's report, so Session A need not edit Session C's file.

## Second handover to Session A (2026-11-22, extended 2026-11-23 and 2026-11-26): D-Q1, PG-1 … PG-4, PG-13, G-30, G-31, G-32, G-33, G-34 and G-26a

**Formalise with the next available decision numbers.** Inspect the decision record yourself: **no number is assumed by Session C** (an earlier reading showed "Next free: D-350", which may have changed). Source: the validation report `docs/publicdigit/architecture/reviews/2026-11-22-stakeholder-gap-validation-and-journey-analysis.md` §4.5 (wording) and §12.

**A. A previously accepted decision, still awaiting its number (not part of the PG set):**
- **D-Q1, Option B.** Decided by the Principal in an **earlier** instruction (2026-11-22, before the PG questions were asked): each organisation defines, by its own written rules, which of its decisions may be challenged and which competent body reviews them.

**B. The four Principal decisions of the later instruction (PG-1 … PG-4), each its own entry:**

- **B1. PG-1, Option B with Option C as the minimum notification:**
   - the organisation records its review arrangements (challengeable categories, the reviewing body for each, and categories it declares not challengeable);
   - **an organisation cannot complete onboarding until its review arrangements are recorded (onboarding is blocked)**;
   - if a named body ceases to exist, or a challenge falls outside the recorded arrangements, the challenge waits, the member is informed of the reason and the organisation is reminded;
   - PublicDigit appoints no reviewer, sets no categories and gains no review authority.
- **B2. PG-2, Option A:** a challenge is assessed under the rules in force when the original decision was made (consistent with D-12).
- **B3. PG-3, Option B:** a member may challenge a rule's legitimacy. The tribunal or arbitration body designated for this by the written rules reviews it; otherwise the rule-making body does.
- **B4. PG-4, Option B:** a body may review its own decision only where the written rules expressly permit it.

- **B5. PG-13, Option A (third instruction, 2026-11-22):** when a member challenges a rule's legitimacy, no tribunal is designated, and the written rules do not expressly permit the rule-making body to review its own rule, **the challenge waits**: the challenged rule stays in force; the member is informed that no authorised reviewer exists; the challenge waits until the organisation provides a competent reviewer. Principal's words: "My Principal decision for PG-13 is Option A — the challenge waits." Source: validation report §4.5, "PG-13 decided".
   - **Wording caution:** PG-13 A names the member's information only. Do **not** add an organisation reminder (G-28), a time limit or an escalation. Later reviewers are governed by B6 (G-30), not by PG-13.
- **B6. G-30, Option B (Principal, 2026-11-23):** a newly appointed, genuinely independent and competent reviewer may hear a challenge already waiting under PG-13; the member need not resubmit it; a rule-making body **cannot** acquire authority to review its own challenged rule by changing its rules after the challenge was submitted; the later appointment does not change the substantive rules applicable to the original decision (PG-2). PG-2, PG-3, PG-4, PG-13, D-53 and D-71 are unchanged. Source: validation report §4.6.
   - **Wording caution:** do **not** define "independent" (G-31 leaves it to the organisation). The scope is extended by B8 (G-32), not by B6 itself.
- **B7. G-31, Option C (Principal, 2026-11-23):** where the applicable organisation rules are silent about reviewer independence, the challenge **stays waiting** until the organisation's rules define the independence requirement. PublicDigit imposes no default test; a separate body, different membership or no member overlap does not by itself establish independence; PublicDigit never appoints, certifies or selects a reviewer. Source: validation report §4.7.
   - **Wording caution:** record it in the Principal's words. Its scope is set by **B9 (G-33)**: the waiting requirement applies to reviewers who become available after a challenge exists.
- **B8. G-32, Option A (Principal, 2026-11-23):** the later-reviewer principle applies to **all** waiting challenges, not only PG-13 rule challenges, including PG-1 C cases (outside the recorded arrangements; a named body that ceased to exist). The challenge proceeds without resubmission once a competent, authorised reviewer becomes available; any applicable independence requirement must be met (**G-32 does not override G-31**); D-167 is preserved. Source: validation report §4.7.
- **B9. G-33, Option B (Principal, 2026-11-23):** the special independence requirement of G-31 applies to reviewers who become available **after a challenge exists**. It imposes no additional independence-definition requirement on review bodies already recorded by the organisation at onboarding: such a competent body may hear a challenge even if the rules do not separately define reviewer independence. PG-4 is unchanged: a body may not review its own decision unless the applicable rules expressly permit it. Business reason: organisations can use review arrangements established in advance; the stronger safeguard stays for reviewers appointed after a dispute arises. Source: validation report §4.8.
   - **Wording caution:** being recorded at onboarding does **not** prove independence; B9 only removes the separate independence definition as a precondition for such a body. Do not apply the later-reviewer waiting requirement to onboarding bodies.
- **B10. G-34, Option A (Principal, 2026-11-23):** the prohibition on retrospective self-review (B6, G-30) applies to **every challenge category**. A body that made the challenged decision cannot obtain authority to review that challenge through a rule adopted after the challenge was submitted. A later-authorised reviewer from another body may hear it, subject to the competence and independence requirements of B6–B9. Business reason: an organisation cannot change its rules after a dispute has begun to make the challenged body the judge of its own decision. This is an accepted restriction on organisational autonomy beyond rule challenges. Source: validation report §4.8.
   - **Wording caution:** competence that existed under rules adopted **before** the challenge was submitted is not affected by B10 (PG-4 still requires express permission for self-review).
- **B11. G-26a, hybrid vocabulary (Principal, 2026-11-26):** the categories of decisions in an organisation's review arrangements come from a small standard PublicDigit vocabulary, to which the organisation may add its own categories. Candidate standard categories: admission, suspension, exclusion, placement, moderation act, election matter. Business reason: consistent words for members across organisations, while unusual statutes still fit. Source: validation report §4.9.
   - **Wording caution:** the vocabulary names categories only. **Which** categories are challengeable and **who** reviews them stays the organisation's rule (A, B1). A standard category is **not** a minimum review right. The final list wording and the representation are G-26b (ARB), not part of this decision.

**Ready-to-record text (Session C's proposal for the decision-record rows; Session A assigns the numbers):**

| # | Decision | Provenance |
|---|---|---|
| D-nnn | **(PG-13, Option A) A rule challenge with no competent reviewer waits.** When a member challenges a rule's legitimacy, no tribunal or other competent reviewer is designated, and the written rules do not expressly permit the rule-making body to review its own rule, the challenge is recorded and **waits**: the rule stays in force (D-71); the member is informed that no authorised reviewer exists; no automatic stay, escalation, deadline or fallback reviewer; PublicDigit appoints no reviewer (D-311). An organisation reminder is **not** part of this decision (G-28 open). | Principal, 2026-11-22 [PA], validation report §4.5 |
| D-nnn+1 | **(G-30, Option B) A later independent reviewer may hear a pending challenge; no retrospective self-review.** If the organisation later appoints a genuinely independent and competent reviewer, it may hear a challenge waiting under D-nnn without resubmission. A rule-making body cannot acquire authority to review its own challenged rule by a rule change made after the challenge was submitted. The substantive rules remain those at the original decision date (PG-2). "Independent" is defined by the organisation's rules (D-nnn+2); the scope is all waiting challenges (D-nnn+3). D-53 unchanged. | Principal, 2026-11-23 [PA], validation report §4.6 |
| D-nnn+2 | **(G-31, Option C) Independence is defined by the organisation.** Where the applicable rules are silent about reviewer independence, the challenge stays waiting until the organisation's rules define the requirement. PublicDigit imposes no default test of independence; a separate body, different membership or no member overlap does not by itself establish it; PublicDigit never appoints, certifies or selects a reviewer (D-311, D-166). Waiting may continue until the rules are clarified. Scope: reviewers who become available after a challenge exists (D-nnn+4, G-33). | Principal, 2026-11-23 [PA], validation report §4.7 |
| D-nnn+3 | **(G-32, Option A) Later reviewer availability applies to all waiting challenges.** D-nnn+1's later-reviewer principle covers every waiting challenge, including those outside the recorded arrangements or whose named reviewing body ceased to exist (PG-1 C). The challenge proceeds without resubmission when a competent, authorised reviewer becomes available; any applicable independence requirement must be met (D-nnn+2 is not overridden). Consistent with D-167. D-nnn+1's ban on retrospective self-review extends to these categories (D-nnn+5, G-34). | Principal, 2026-11-23 [PA], validation report §4.7 |
| D-nnn+4 | **(G-33, Option B) The independence waiting requirement applies to later reviewers only.** The special independence requirement of D-nnn+2 applies to reviewers who become available after a challenge exists. It imposes no additional independence-definition requirement on review bodies already recorded by the organisation at onboarding: such a competent body may hear a challenge even if the organisation's rules do not separately define reviewer independence. Recording at onboarding does not by itself establish independence. PG-4 is unchanged: a body may not review its own decision unless the applicable rules expressly permit it. Reason: organisations can use review arrangements established in advance; the stronger safeguard remains for reviewers appointed after a dispute arises. | Principal, 2026-11-23 [PA], validation report §4.8 |
| D-nnn+5 | **(G-34, Option A) No retrospective self-review in any challenge category.** The ban of D-nnn+1 applies to every challenge category: a body that made the challenged decision cannot obtain authority to review that challenge through a rule adopted after the challenge was submitted. A later-authorised reviewer from another body may hear the challenge, subject to D-nnn+1 … D-nnn+4. Reason: an organisation cannot change its rules after a dispute has begun to make the challenged body the judge of its own decision. Accepted as a restriction on organisational autonomy beyond rule challenges. PG-4 is unchanged for competence under rules adopted before submission. | Principal, 2026-11-23 [PA], validation report §4.8 |
| D-nnn+6 | **(G-26a, hybrid) Challengeable-category vocabulary.** The categories of decisions in an organisation's review arrangements (PG-1) come from a small standard PublicDigit vocabulary, to which the organisation may add its own categories. Candidate standard categories: admission, suspension, exclusion, placement, moderation act, election matter; final wording with G-26b. Which categories are challengeable and who reviews them remains the organisation's rule (D-Q1); a standard category is not a minimum review right (D-311). Reason: consistent member-facing words; unusual statutes still fit. | Principal, 2026-11-26 [PA], validation report §4.9 |

**Numbering observed by Session C on 2026-11-23 (not assumed), re-checked at the G-31 / G-32 step:**
- the committed decision record (`1dbd1c3a5`) ends with "Next free: D-350";
- the working tree adds **uncommitted** D-350 (Session A, PBDIGIT-399) and "Next free: D-351"; `DEVELOPMENT-STATUS.md` (also uncommitted) says the same;
- D-Q1 and PG-1 … PG-4 (A, B1–B4) are still unnumbered and come **before** B5–B10 in this handover.
- re-checked at the G-33 / G-34 step (2026-11-23, HEAD `25fa09330`): unchanged; D-350 still uncommitted.
- **re-checked at the G-26a step (2026-11-26, HEAD `e7611ef0a`): D-350 … D-362 are committed (`b7203441f`); the register shows "Next free: D-363"; none of A, B1 … B11 is in the register.**

**Formal numbering is no longer blocked by D-350.** Session A assigns the numbers (A, B1 … B11, in this order unless it finds a reason to change it) after inspecting the register itself. Session C did not edit the decision record.

**Do not resolve, and do not record as decided:**
- **PG-14:** whether and when organisations **already served** must record review arrangements (they are **neither exempt nor immediately blocked** by anything recorded);
- **PG-15:** whether D-53's moderator recusal survives D-167 as a separate rule;
- G-24, G-26b, G-27, G-28, G-29 (G-33, G-34 and G-26a are decided: B9, B10, B11);
- the related question whether recording **no** challengeable category satisfies the onboarding block (validation report §12a).

**Wording cautions:**
- **D-53 stays as it is; PG-4 does not override it.**
- A category the organisation records as **not challengeable** is **not** a missing arrangement (validation report §4.5, situations A and B).

**Notes for Session A's own documents (Session C does not edit them):**
- **PBDIGIT-395** (rule catalogue discovery): review competence (challengeable categories and reviewers) needs a representation (validation report G-01, G-26). Whether it is a sixth rule type is an ARB question.
- **PBDIGIT-345 / register PL-08** (founding application): the PG-1 onboarding block belongs to the founding requirements. Where it is enforced is an ARB question (G-27).

## Expected outcome
The decision record, the status file and the backlog labels say the same thing as the committed code and the Principal's decisions.

## Scope and exclusions
- **In:** commit the decision record; correct the stale status rows; correct the labels of PBDIGIT-355 and 340; decide whether to track the review files; enter the [PA] answers as D-numbers, if the Principal confirms them.
- **Out:** any code change; any change to the content of a decision.

## Acceptance criteria
- `git diff HEAD` shows no uncommitted lines in the decision record.
- The Identity and Governance status rows cite D-327 and D-340.
- The PBDIGIT-355 and 340 status lines match their commits and acceptance state.
- Each untracked review file is either committed or explicitly left untracked with a reason.
- Each [PA] answer is either a D-number or explicitly still pending.
- **(added 2026-11-23)** D-Q1, PG-1 … PG-4, PG-13, G-30, G-31 and G-32 each have a unique D-number in the committed decision record; the validation report, PBDIGIT-405 and this story cite those numbers instead of [PA].

## Tests
None (documentation). Verification is a `git status` / `git diff HEAD` check.

## Definition of done
All acceptance criteria are met and the Principal accepts.

## Priority
**Highest of the maintenance items.** It is cheap, and it removes the main risk the audit found.

## Traceability
Audit §1, §6; post-audit verification §3; register QA-13.
